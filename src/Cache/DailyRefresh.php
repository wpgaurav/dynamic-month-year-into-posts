<?php
/**
 * Optional page-cache refresh when the date changes.
 *
 * @package DMYIP
 */

declare(strict_types=1);

namespace DMYIP\Cache;

use DMYIP\Date\DateEngine;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Clears supported page caches at the start of a new day or month.
 *
 * Off by default, because it needs a WP-Cron event and the plugin otherwise
 * stores nothing. Turn it on with the `dmyip_cache_refresh` filter.
 */
class DailyRefresh {

	/**
	 * WP-Cron hook name.
	 */
	public const HOOK = 'dmyip_daily_refresh';

	/**
	 * Date engine.
	 *
	 * @var DateEngine
	 */
	private DateEngine $engine;

	/**
	 * Constructor.
	 *
	 * @param DateEngine|null $engine Date engine.
	 */
	public function __construct( ?DateEngine $engine = null ) {
		$this->engine = $engine ?? new DateEngine();
	}

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public function register(): void {
		add_action( 'init', [ $this, 'schedule' ] );
		add_action( self::HOOK, [ $this, 'run' ] );
	}

	/**
	 * Schedule the next check for the coming site-local midnight.
	 *
	 * The event carries the date it was scheduled on. A late WP-Cron run can then
	 * still tell whether a month passed, without storing anything else.
	 *
	 * @return void
	 */
	public function schedule(): void {
		if ( 'off' === $this->mode() ) {
			return;
		}

		$today = $this->engine->today();
		$args  = [ $today->format( 'Y-m-d' ) ];

		if ( false === wp_next_scheduled( self::HOOK, $args ) ) {
			wp_schedule_single_event( $today->modify( '+1 day' )->getTimestamp(), self::HOOK, $args );
		}
	}

	/**
	 * Clear caches if the date changed in a way the site asked for.
	 *
	 * @param mixed $previous Date the event was scheduled on, as YYYY-MM-DD.
	 * @return void
	 */
	public function run( $previous = '' ): void {
		$mode     = $this->mode();
		$previous = is_string( $previous ) ? $previous : '';
		$today    = $this->engine->today()->format( 'Y-m-d' );

		if ( 'off' === $mode || '' === $previous || $previous === $today ) {
			return;
		}

		$month_changed = substr( $previous, 0, 7 ) !== substr( $today, 0, 7 );

		if ( 'month' === $mode && ! $month_changed ) {
			return;
		}

		$this->purge();

		/**
		 * Fires after the supported page caches were asked to clear.
		 *
		 * Use it to clear a host or CDN cache the plugin does not know about.
		 *
		 * @param string $today         Current site date, as YYYY-MM-DD.
		 * @param string $previous      Date of the previous check, as YYYY-MM-DD.
		 * @param bool   $month_changed Whether a new month started.
		 */
		do_action( 'dmyip_cache_refreshed', $today, $previous, $month_changed );
	}

	/**
	 * Get the refresh mode.
	 *
	 * @return string off, month, or day.
	 */
	private function mode(): string {
		/**
		 * Filters when page caches are cleared for new dates.
		 *
		 * @param string $mode "off" (default), "month", or "day".
		 */
		$mode = apply_filters( 'dmyip_cache_refresh', 'off' );

		return in_array( $mode, [ 'month', 'day' ], true ) ? $mode : 'off';
	}

	/**
	 * Clear every supported page cache that is active.
	 *
	 * @return void
	 */
	private function purge(): void {
		/**
		 * Purge functions of other plugins, which may not be installed.
		 *
		 * @var array<int, string> $functions
		 */
		$functions = [
			'rocket_clean_domain',        // WP Rocket.
			'w3tc_flush_posts',           // W3 Total Cache.
			'wp_cache_clear_cache',       // WP Super Cache.
			'wpfc_clear_all_cache',       // WP Fastest Cache.
			'sg_cachepress_purge_cache',  // SiteGround Speed Optimizer.
		];

		foreach ( $functions as $function ) {
			if ( is_callable( $function ) ) {
				$function();
			}
		}

		// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Public purge hooks of other plugins.
		do_action( 'litespeed_purge_all' );
		do_action( 'cache_enabler_clear_complete_cache' );
		do_action( 'breeze_clear_all_cache' );
		do_action( 'rt_nginx_helper_purge_all' );
		// phpcs:enable
	}
}
