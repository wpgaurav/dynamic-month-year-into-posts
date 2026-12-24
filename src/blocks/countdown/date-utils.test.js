import {
	calculateDays,
	calculateMinutes,
	formatDuration,
	formatUnit,
	getCalendarDate,
	getDisplayState,
	parseCalendarDate,
	resolveRecurringTarget,
	startOfCalendarDate,
} from './date-utils';

describe( 'countdown calendar-date helpers', () => {
	test( 'strictly parses valid ISO dates', () => {
		expect( parseCalendarDate( '2028-02-29' ) ).toEqual( {
			year: 2028,
			month: 2,
			day: 29,
		} );
		expect( parseCalendarDate( '2027-02-29' ) ).toBeNull();
		expect( parseCalendarDate( 'March 1, 2027' ) ).toBeNull();
	} );

	test( 'uses IANA and fixed-offset calendar dates', () => {
		const instant = new Date( '2027-01-01T02:00:00Z' );

		expect( getCalendarDate( 'America/Los_Angeles', instant ) ).toEqual( {
			year: 2026,
			month: 12,
			day: 31,
		} );
		expect( getCalendarDate( '+05:30', instant ) ).toEqual( {
			year: 2027,
			month: 1,
			day: 1,
		} );
	} );

	test( 'counts calendar days across daylight-saving changes', () => {
		const context = {
			targetDate: '2027-03-15',
			timezone: 'America/New_York',
			mode: 'until',
			recurring: false,
		};

		expect(
			calculateDays( context, new Date( '2027-03-13T17:00:00Z' ) )
		).toBe( 2 );
	} );

	test( 'rolls recurring events into the next year', () => {
		const context = {
			targetDate: '2020-01-01',
			timezone: 'UTC',
			mode: 'until',
			recurring: true,
		};

		expect(
			calculateDays( context, new Date( '2027-12-31T12:00:00Z' ) )
		).toBe( 1 );
	} );

	test( 'keeps recurring leap days aligned with the server', () => {
		expect(
			resolveRecurringTarget(
				{ year: 2020, month: 2, day: 29 },
				{ year: 2026, month: 7, day: 20 }
			)
		).toEqual( { year: 2028, month: 2, day: 29 } );

		const context = {
			targetDate: '2020-02-29',
			timezone: 'UTC',
			mode: 'until',
			recurring: true,
		};

		expect(
			calculateDays( context, new Date( '2026-07-20T12:00:00Z' ) )
		).toBe( 589 );
	} );

	test( 'distinguishes invalid targets from a same-day countdown', () => {
		expect(
			calculateDays(
				{
					targetDate: 'not-a-date',
					timezone: 'UTC',
					mode: 'until',
					recurring: false,
				},
				new Date( '2026-07-20T12:00:00Z' )
			)
		).toBeNull();

		expect(
			calculateDays(
				{
					targetDate: '2026-07-20',
					timezone: 'UTC',
					mode: 'until',
					recurring: false,
				},
				new Date( '2026-07-20T12:00:00Z' )
			)
		).toBe( 0 );
	} );
} );

describe( 'countdown display', () => {
	const units = {
		day: [ 'day', 'days' ],
		hour: [ 'hour', 'hours' ],
		minute: [ 'minute', 'minutes' ],
	};
	const base = {
		targetDate: '2026-12-31',
		timezone: 'UTC',
		locale: 'en-US',
		mode: 'until',
		recurring: false,
		label: 'days',
		autoLabel: true,
		showLabel: true,
		showTime: false,
		whenReached: 'count',
		reachedText: '',
		units,
	};
	const text = ( overrides, instant ) =>
		getDisplayState( { ...base, ...overrides }, new Date( instant ) );

	test( 'finds the start of a day, including days without a midnight', () => {
		const start = ( year, month, day, timezone ) =>
			new Date(
				startOfCalendarDate( { year, month, day }, timezone )
			).toISOString();

		expect( start( 2026, 12, 31, 'America/New_York' ) ).toBe(
			'2026-12-31T05:00:00.000Z'
		);
		expect( start( 2026, 12, 31, '+05:30' ) ).toBe(
			'2026-12-30T18:30:00.000Z'
		);
		// Cairo moves its clocks from 00:00 to 01:00 on this date.
		expect( start( 2026, 4, 24, 'Africa/Cairo' ) ).toBe(
			'2026-04-23T22:00:00.000Z'
		);
	} );

	test( 'counts days with singular and plural labels', () => {
		expect( text( {}, '2026-12-24T12:00:00Z' ).displayText ).toBe(
			'7 days'
		);
		expect( text( {}, '2026-12-30T12:00:00Z' ).displayText ).toBe(
			'1 day'
		);
		expect(
			text( { showLabel: false }, '2026-12-24T12:00:00Z' ).displayText
		).toBe( '7' );
		expect(
			text(
				{ label: 'days to go', autoLabel: false },
				'2026-12-24T12:00:00Z'
			).displayText
		).toBe( '7 days to go' );
	} );

	test( 'shows hours and minutes without leading zero units', () => {
		expect(
			text( { showTime: true }, '2026-12-24T11:30:00Z' ).displayText
		).toBe( '6 days, 12 hours, 30 minutes' );
		expect(
			text( { showTime: true }, '2026-12-30T22:59:00Z' ).displayText
		).toBe( '1 hour, 1 minute' );
		expect(
			text(
				{ showTime: true, mode: 'since', targetDate: '2026-12-23' },
				'2026-12-24T01:05:30Z'
			).displayText
		).toBe( '1 day, 1 hour, 5 minutes' );
		expect( formatDuration( 0, base ) ).toBe( '0 minutes' );
		expect(
			calculateMinutes( { ...base, targetDate: 'not-a-date' } )
		).toBeNull();
	} );

	test( 'shows a message or hides once the date arrives', () => {
		const message = { whenReached: 'message', reachedText: 'It is live!' };

		expect( text( message, '2026-12-30T23:59:00Z' ).displayText ).toBe(
			'1 day'
		);
		expect( text( message, '2026-12-31T00:00:00Z' ).displayText ).toBe(
			'It is live!'
		);
		expect(
			text( { whenReached: 'hide' }, '2026-12-30T23:59:00Z' ).isHidden
		).toBe( false );
		expect(
			text( { whenReached: 'hide' }, '2027-01-05T00:00:00Z' ).isHidden
		).toBe( true );
		// A yearly event comes back the next day.
		expect(
			text(
				{ whenReached: 'hide', recurring: true },
				'2027-01-01T00:00:00Z'
			)
		).toEqual( { displayText: '364 days', isHidden: false } );
	} );

	test( 'still works on pages cached before 1.9.0', () => {
		const cached = {
			mode: 'until',
			targetDate: '2026-12-31',
			label: 'days',
			autoLabel: true,
			singularLabel: 'Tag',
			pluralLabel: 'Tage',
			showLabel: true,
			recurring: false,
			timezone: 'UTC',
			days: 7,
			displayText: '7 Tage',
		};

		expect(
			getDisplayState( cached, new Date( '2026-12-28T12:00:00Z' ) )
		).toEqual( { displayText: '3 Tage', isHidden: false } );
		expect(
			getDisplayState( cached, new Date( '2026-12-30T12:00:00Z' ) )
				.displayText
		).toBe( '1 Tag' );
	} );

	test( 'uses every plural form of languages that have more than two', () => {
		const russian = {
			...base,
			locale: 'ru-RU',
			units: { ...units, day: [ 'день', 'дня' ] },
		};

		expect( formatUnit( 1, 'day', russian ) ).toMatch( /^1.день$/ );
		expect( formatUnit( 3, 'day', russian ) ).toMatch( /^3.дня$/ );
		expect( formatUnit( 5, 'day', russian ) ).toMatch( /^5.дней$/ );
	} );
} );
