<?php
/**
 * Runtime check for a real WordPress site. Run it with: wp eval-file.
 *
 * It uses a fixed date, so the result does not depend on the day it runs.
 *
 * @package DMYIP
 */

$dmyip_fail = static function ( string $message ): void {
	WP_CLI::error( $message );
};

$dmyip_check = static function ( string $label, $expected, $actual ) use ( $dmyip_fail ): void {
	if ( $expected !== $actual ) {
		$dmyip_fail( sprintf( '%s: expected %s, got %s', $label, wp_json_encode( $expected ), wp_json_encode( $actual ) ) );
	}
};

$dmyip_block = static function ( string $name, array $attributes ): string {
	return trim( do_blocks( sprintf( '<!-- wp:dmyip/%s %s /-->', $name, wp_json_encode( $attributes ) ) ) );
};

// Filters only, so running this never changes the site's settings.
add_filter(
	'pre_option_timezone_string',
	static function (): string {
		return 'UTC';
	}
);
add_filter(
	'dmyip_current_datetime',
	static function (): DateTimeImmutable {
		return new DateTimeImmutable( '2026-12-24 12:00:00', new DateTimeZone( 'UTC' ) );
	}
);

foreach ( [ 'dynamic_date', 'nextoccurrence', 'daysuntilnext', 'occurrenceyear' ] as $dmyip_tag ) {
	$dmyip_check( "No public [{$dmyip_tag}] shortcode", false, shortcode_exists( $dmyip_tag ) );
}

foreach ( [ 'dynamic-date', 'countdown', 'published-date', 'modified-date' ] as $dmyip_name ) {
	$dmyip_check( "Block {$dmyip_name} is registered", true, WP_Block_Type_Registry::get_instance()->is_registered( "dmyip/{$dmyip_name}" ) );
}

$dmyip_check( 'Shortcodes', '2026|December|November 27', do_shortcode( '[year]|[month]|[blackfriday]' ) );
$dmyip_check( 'Next month block', 'January', wp_strip_all_tags( $dmyip_block( 'dynamic-date', [ 'type' => 'nmonth' ] ) ) );
$dmyip_check( 'Incomplete block', '', $dmyip_block( 'dynamic-date', [ 'type' => 'daysuntil' ] ) );
$dmyip_check(
	'Recurring countdown',
	'8 days',
	wp_strip_all_tags(
		$dmyip_block(
			'countdown',
			[
				'targetDate' => '2000-01-01',
				'recurring'  => true,
			]
		)
	)
);
$dmyip_check( 'Invalid countdown', '', $dmyip_block( 'countdown', [ 'targetDate' => 'not-a-date' ] ) );

WP_CLI::success( 'Runtime check passed on WordPress ' . get_bloginfo( 'version' ) . '.' );
