<?php
/**
 * Plugin shortcode registry and scoped renderer.
 *
 * @package DMYIP
 */

declare(strict_types=1);

namespace DMYIP\Shortcodes;

use DMYIP\Date\PostContext;

/**
 * Central list of plugin-owned shortcode tags.
 */
final class Registry {

	/**
	 * Plugin shortcode tags.
	 */
	public const TAGS = [
		'year',
		'nyear',
		'nnyear',
		'pyear',
		'ppyear',
		'month',
		'cmonth',
		'mon',
		'cmon',
		'mm',
		'mn',
		'nmonth',
		'cnmonth',
		'nmon',
		'cnmon',
		'pmonth',
		'cpmonth',
		'pmon',
		'cpmon',
		'date',
		'monthyear',
		'nmonthyear',
		'pmonthyear',
		'dt',
		'nd',
		'pd',
		'weekday',
		'wd',
		'blackfriday',
		'cybermonday',
		'daysuntil',
		'dayssince',
		'datepublished',
		'datemodified',
		'age',
		'season',
	];

	/**
	 * Render only this plugin's shortcodes inside arbitrary text.
	 *
	 * @param mixed $content Content value.
	 * @return mixed
	 */
	public static function render( $content ) {
		if ( ! is_string( $content ) || false === strpos( $content, '[' ) ) {
			return $content;
		}

		$pattern = '/' . get_shortcode_regex( self::TAGS ) . '/s';
		$result  = preg_replace_callback(
			$pattern,
			static function ( array $matches ): string {
				return do_shortcode( $matches[0] );
			},
			$content
		);

		return null === $result ? $content : $result;
	}

	/**
	 * Render shortcodes in text that belongs to a specific post.
	 *
	 * Suits filters that pass the post (or its ID) as their second argument.
	 *
	 * @param mixed $content Content value.
	 * @param mixed $post    Post object or ID, when the filter provides one.
	 * @return mixed
	 */
	public static function render_for_post( $content, $post = 0 ) {
		if ( ! self::has_shortcode( $content ) ) {
			return $content;
		}

		return PostContext::with(
			PostContext::resolve( $post ),
			static function () use ( $content ) {
				return self::render( $content );
			}
		);
	}

	/**
	 * Render shortcodes in every string of a nested array.
	 *
	 * @param mixed $data Data, usually SEO meta or structured data.
	 * @return mixed
	 */
	public static function render_deep( $data ) {
		if ( ! is_array( $data ) ) {
			return self::render( $data );
		}

		array_walk_recursive(
			$data,
			static function ( &$value ): void {
				$value = self::render( $value );
			}
		);

		return $data;
	}

	/**
	 * Check whether a value contains at least one plugin shortcode.
	 *
	 * @param mixed $content Content value.
	 * @return bool
	 */
	public static function has_shortcode( $content ): bool {
		return is_string( $content )
			&& false !== strpos( $content, '[' )
			&& 1 === preg_match( '/' . get_shortcode_regex( self::TAGS ) . '/s', $content );
	}

	/**
	 * Remove plugin shortcodes from text.
	 *
	 * @param string $content Text.
	 * @return string
	 */
	public static function strip( string $content ): string {
		$result = preg_replace( '/' . get_shortcode_regex( self::TAGS ) . '/s', ' ', $content );

		return null === $result ? $content : trim( (string) preg_replace( '/\s+/', ' ', $result ) );
	}

	/**
	 * Check whether a value contains exactly one plugin shortcode.
	 *
	 * @param string $value Shortcode text.
	 * @return bool
	 */
	public static function is_single_shortcode( string $value ): bool {
		$value   = trim( $value );
		$pattern = '/^' . get_shortcode_regex( self::TAGS ) . '$/s';

		return 1 === preg_match( $pattern, $value );
	}
}
