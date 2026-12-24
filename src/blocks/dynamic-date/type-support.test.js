import { getTypeChange, getTypeSupport } from './type-support';

describe( 'dynamic date type settings', () => {
	test( 'resets settings the new type does not show', () => {
		expect( getTypeChange( 'year', 'month' ) ).toMatchObject( {
			type: 'month',
			offset: 0,
			format: '',
			date: '',
		} );
		expect( getTypeChange( 'month', 'nmonth' ) ).toMatchObject( {
			offset: 0,
			rolloverDay: 0,
		} );
		expect( getTypeChange( 'date', 'age' ) ).toHaveProperty( 'format', '' );
		expect( getTypeChange( 'nextoccurrence', 'daysuntil' ) ).toHaveProperty(
			'rule',
			''
		);
	} );

	test( 'keeps settings both types share', () => {
		const monthChange = getTypeChange( 'month', 'monthyear' );
		expect( monthChange ).not.toHaveProperty( 'offset' );
		expect( monthChange ).not.toHaveProperty( 'rolloverDay' );

		expect( getTypeChange( 'date', 'blackfriday' ) ).not.toHaveProperty(
			'format'
		);
		expect( getTypeChange( 'daysuntil', 'dayssince' ) ).not.toHaveProperty(
			'date'
		);
	} );

	test( 'separates year and month offsets', () => {
		expect( getTypeSupport( 'year' ).offset ).toBe( 'year' );
		expect( getTypeSupport( 'monthyear' ).offset ).toBe( 'month' );
		expect( getTypeSupport( 'nmonth' ).offset ).toBeNull();
	} );
} );
