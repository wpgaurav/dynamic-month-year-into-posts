/**
 * Calendar-date helpers for the live countdown block.
 */

const DAY_IN_MILLISECONDS = 24 * 60 * 60 * 1000;

/**
 * Parse an ISO calendar date without invoking browser UTC parsing.
 *
 * @param {string} value Date in YYYY-MM-DD format.
 * @return {{ year: number, month: number, day: number }|null} Date parts.
 */
export function parseCalendarDate( value ) {
	const match = /^(\d{4})-(\d{2})-(\d{2})$/.exec( value || '' );

	if ( ! match ) {
		return null;
	}

	const parts = {
		year: Number( match[ 1 ] ),
		month: Number( match[ 2 ] ),
		day: Number( match[ 3 ] ),
	};
	if ( ! isValidCalendarDate( parts ) ) {
		return null;
	}

	return parts;
}

/**
 * Check calendar parts without allowing Date.UTC() to normalize invalid dates.
 *
 * @param {{ year: number, month: number, day: number }} parts Date parts.
 * @return {boolean} Whether the parts identify a real calendar date.
 */
export function isValidCalendarDate( parts ) {
	const probe = new Date(
		Date.UTC( parts.year, parts.month - 1, parts.day )
	);

	return (
		probe.getUTCFullYear() === parts.year &&
		probe.getUTCMonth() + 1 === parts.month &&
		probe.getUTCDate() === parts.day
	);
}

/**
 * Get calendar parts in an IANA or fixed-offset timezone.
 *
 * @param {string} timezone WordPress timezone name.
 * @param {Date}   instant  Instant to convert.
 * @return {{ year: number, month: number, day: number }} Date parts.
 */
export function getCalendarDate( timezone, instant = new Date() ) {
	const offsetMatch = /^([+-])(\d{2}):(\d{2})$/.exec( timezone || '' );

	if ( offsetMatch ) {
		const direction = offsetMatch[ 1 ] === '-' ? -1 : 1;
		const offsetMinutes =
			direction *
			( Number( offsetMatch[ 2 ] ) * 60 + Number( offsetMatch[ 3 ] ) );
		const shifted = new Date( instant.getTime() + offsetMinutes * 60000 );

		return {
			year: shifted.getUTCFullYear(),
			month: shifted.getUTCMonth() + 1,
			day: shifted.getUTCDate(),
		};
	}

	try {
		const parts = new Intl.DateTimeFormat( 'en-US', {
			timeZone: timezone || 'UTC',
			year: 'numeric',
			month: 'numeric',
			day: 'numeric',
		} ).formatToParts( instant );
		const values = Object.fromEntries(
			parts.map( ( part ) => [ part.type, part.value ] )
		);

		return {
			year: Number( values.year ),
			month: Number( values.month ),
			day: Number( values.day ),
		};
	} catch {
		return {
			year: instant.getUTCFullYear(),
			month: instant.getUTCMonth() + 1,
			day: instant.getUTCDate(),
		};
	}
}

/**
 * Convert calendar parts to a stable day index.
 *
 * @param {{ year: number, month: number, day: number }} parts Date parts.
 * @return {number} UTC-backed calendar day index.
 */
export function calendarDayIndex( parts ) {
	return Math.floor(
		Date.UTC( parts.year, parts.month - 1, parts.day ) / DAY_IN_MILLISECONDS
	);
}

/**
 * Find the next valid annual occurrence, including leap-day recurrences.
 *
 * Keep this search window aligned with DateEngine::next_occurrence().
 *
 * @param {{ year: number, month: number, day: number }} target Target date parts.
 * @param {{ year: number, month: number, day: number }} today  Current site date.
 * @return {{ year: number, month: number, day: number }|null} Next occurrence.
 */
export function resolveRecurringTarget( target, today ) {
	const todayIndex = calendarDayIndex( today );

	for ( let yearOffset = 0; yearOffset <= 8; yearOffset++ ) {
		const candidate = { ...target, year: today.year + yearOffset };

		if (
			isValidCalendarDate( candidate ) &&
			calendarDayIndex( candidate ) >= todayIndex
		) {
			return candidate;
		}
	}

	return null;
}

/**
 * Calculate countdown days.
 *
 * @param {Object} context Interactivity context.
 * @param {Date}   instant Instant used as "now".
 * @return {number|null} Non-negative day count, or null for an invalid target.
 */
export function calculateDays( context, instant = new Date() ) {
	const target = parseCalendarDate( context.targetDate );

	if ( ! target ) {
		return null;
	}

	const today = getCalendarDate( context.timezone, instant );
	let effectiveTarget = target;

	if ( context.recurring ) {
		effectiveTarget = resolveRecurringTarget( target, today );

		if ( ! effectiveTarget ) {
			return null;
		}
	}

	const difference =
		context.mode === 'since' && ! context.recurring
			? calendarDayIndex( today ) - calendarDayIndex( effectiveTarget )
			: calendarDayIndex( effectiveTarget ) - calendarDayIndex( today );

	return Math.max( 0, difference );
}

const MINUTE_IN_MILLISECONDS = 60 * 1000;

/**
 * Get how far a timezone is ahead of UTC at an instant.
 *
 * @param {string} timezone  WordPress timezone name.
 * @param {number} timestamp Instant in milliseconds.
 * @return {number} Offset in milliseconds.
 */
function getTimezoneOffset( timezone, timestamp ) {
	const offsetMatch = /^([+-])(\d{2}):(\d{2})$/.exec( timezone || '' );

	if ( offsetMatch ) {
		const minutes =
			Number( offsetMatch[ 2 ] ) * 60 + Number( offsetMatch[ 3 ] );

		return (
			( offsetMatch[ 1 ] === '-' ? -1 : 1 ) *
			minutes *
			MINUTE_IN_MILLISECONDS
		);
	}

	try {
		const values = Object.fromEntries(
			new Intl.DateTimeFormat( 'en-US', {
				timeZone: timezone || 'UTC',
				hourCycle: 'h23',
				year: 'numeric',
				month: 'numeric',
				day: 'numeric',
				hour: 'numeric',
				minute: 'numeric',
				second: 'numeric',
			} )
				.formatToParts( new Date( timestamp ) )
				.map( ( part ) => [ part.type, Number( part.value ) ] )
		);
		const local = Date.UTC(
			values.year,
			values.month - 1,
			values.day,
			values.hour,
			values.minute,
			values.second
		);

		return local - Math.floor( timestamp / 1000 ) * 1000;
	} catch {
		return 0;
	}
}

/**
 * Get the instant a calendar date starts in a timezone.
 *
 * The second pass settles dates next to a clock change, including days that
 * start at 01:00 because the clocks change at midnight.
 *
 * @param {{ year: number, month: number, day: number }} parts    Date parts.
 * @param {string}                                       timezone WordPress timezone name.
 * @return {number} Timestamp in milliseconds.
 */
export function startOfCalendarDate( parts, timezone ) {
	const utc = Date.UTC( parts.year, parts.month - 1, parts.day );
	const estimate = utc - getTimezoneOffset( timezone, utc );

	return utc - getTimezoneOffset( timezone, estimate );
}

/**
 * Calculate the minutes left until, or passed since, the start of the target date.
 *
 * @param {Object} context Interactivity context.
 * @param {Date}   instant Instant used as "now".
 * @return {number|null} Non-negative minutes, or null for an invalid target.
 */
export function calculateMinutes( context, instant = new Date() ) {
	const parsed = parseCalendarDate( context.targetDate );
	const target =
		parsed && context.recurring
			? resolveRecurringTarget(
					parsed,
					getCalendarDate( context.timezone, instant )
			  )
			: parsed;

	if ( ! target ) {
		return null;
	}

	const minutes =
		( startOfCalendarDate( target, context.timezone ) -
			instant.getTime() ) /
		MINUTE_IN_MILLISECONDS;

	return Math.max(
		0,
		context.mode === 'since' && ! context.recurring
			? Math.floor( -minutes )
			: Math.ceil( minutes )
	);
}

/**
 * Format a count with its unit name.
 *
 * The server sends one singular and one plural form. Languages with more forms,
 * such as Polish or Russian, use the browser's own unit names instead.
 *
 * @param {number} count   Count.
 * @param {string} unit    day, hour, or minute.
 * @param {Object} context Interactivity context.
 * @return {string} Formatted count.
 */
export function formatUnit( count, unit, context ) {
	// Pages cached before 1.9.0 have no `units`, only labels for days.
	const [ singular, plural ] = context.units?.[ unit ] || [
		context.singularLabel || unit,
		context.pluralLabel || `${ unit }s`,
	];

	if ( plural !== `${ unit }s` ) {
		try {
			const { pluralCategories } = new Intl.PluralRules(
				context.locale
			).resolvedOptions();

			if ( pluralCategories.length > 2 ) {
				return new Intl.NumberFormat( context.locale, {
					style: 'unit',
					unit,
					unitDisplay: 'long',
					useGrouping: false,
				} ).format( count );
			}
		} catch {
			// Fall through to the two server-provided forms.
		}
	}

	return `${ count } ${ count === 1 ? singular : plural }`;
}

/**
 * Format minutes as days, hours and minutes, without leading zero units.
 *
 * @param {number} total   Total minutes.
 * @param {Object} context Interactivity context.
 * @return {string} Formatted duration.
 */
export function formatDuration( total, context ) {
	const days = Math.floor( total / 1440 );
	const hours = Math.floor( ( total % 1440 ) / 60 );
	const parts = [];

	if ( days > 0 ) {
		parts.push( formatUnit( days, 'day', context ) );
	}

	if ( days > 0 || hours > 0 ) {
		parts.push( formatUnit( hours, 'hour', context ) );
	}

	parts.push( formatUnit( total % 60, 'minute', context ) );

	return parts.join( ', ' );
}

/**
 * Build what the block shows at an instant.
 *
 * Keep this aligned with the PHP class DMYIP\Date\Countdown.
 *
 * @param {Object} context Interactivity context.
 * @param {Date}   instant Instant used as "now".
 * @return {{ displayText: string, isHidden: boolean }} Visible state.
 */
export function getDisplayState( context, instant = new Date() ) {
	const days = calculateDays( context, instant );

	if ( days === null ) {
		return { displayText: '', isHidden: true };
	}

	const isSince = context.mode === 'since' && ! context.recurring;
	const isReached = ! isSince && days === 0;
	const isHidden = isReached && context.whenReached === 'hide';

	if (
		isReached &&
		context.whenReached === 'message' &&
		context.reachedText
	) {
		return { displayText: context.reachedText, isHidden };
	}

	if ( context.showTime ) {
		return {
			displayText: formatDuration(
				calculateMinutes( context, instant ),
				context
			),
			isHidden,
		};
	}

	if ( ! context.showLabel || ! context.label ) {
		return { displayText: String( days ), isHidden };
	}

	return {
		displayText: context.autoLabel
			? formatUnit( days, 'day', context )
			: `${ days } ${ context.label }`,
		isHidden,
	};
}
