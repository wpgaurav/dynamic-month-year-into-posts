/**
 * Which settings each Dynamic Date type supports.
 */

const MONTH_TYPES = [ 'month', 'month_short', 'month_number', 'monthyear' ];

const ANNUAL_TYPES = [ 'nextoccurrence', 'daysuntilnext', 'occurrenceyear' ];

const DATE_INPUT_TYPES = [
	'daysuntil',
	'dayssince',
	'age',
	'age_ordinal',
	'age_ym',
	'age_ymd',
	...ANNUAL_TYPES,
];

const FORMAT_TYPES = [
	'date',
	'published',
	'modified',
	'blackfriday',
	'cybermonday',
	'next_blackfriday',
	'next_cybermonday',
	'nextoccurrence',
];

/**
 * Get the settings a date type supports.
 *
 * @param {string} type Date type.
 * @return {{ offset: string|null, rollover: boolean, date: boolean, rule: boolean, format: boolean }} Supported settings.
 */
export function getTypeSupport( type ) {
	const isMonth = MONTH_TYPES.includes( type );
	const monthOffset = isMonth ? 'month' : null;

	return {
		offset: type === 'year' ? 'year' : monthOffset,
		rollover: isMonth,
		date: DATE_INPUT_TYPES.includes( type ),
		rule: ANNUAL_TYPES.includes( type ),
		format: FORMAT_TYPES.includes( type ),
	};
}

/**
 * Get the attributes to set when the date type changes.
 *
 * Settings the new type does not show are reset. Otherwise a hidden offset or
 * format would keep changing the output.
 *
 * @param {string} from Current date type.
 * @param {string} to   New date type.
 * @return {Object} Attributes to update.
 */
export function getTypeChange( from, to ) {
	const previous = getTypeSupport( from );
	const next = getTypeSupport( to );
	const attributes = { type: to };

	if ( ! next.offset || next.offset !== previous.offset ) {
		attributes.offset = 0;
	}

	if ( ! next.rollover ) {
		attributes.rolloverDay = 0;
	}

	if ( ! next.format ) {
		attributes.format = '';
	}

	if ( ! next.date ) {
		attributes.date = '';
	}

	if ( ! next.rule ) {
		attributes.rule = '';
	}

	return attributes;
}
