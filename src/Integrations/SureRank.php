<?php
/**
 * SureRank integration.
 *
 * @package DMYIP
 */

declare(strict_types=1);

namespace DMYIP\Integrations;

use DMYIP\Shortcodes\Registry;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * SureRank plugin integration.
 */
class SureRank {

	/**
	 * Register filters.
	 *
	 * @return void
	 */
	public function register(): void {
		// Search, Facebook and X/Twitter meta values, after SureRank collects them.
		add_filter( 'surerank_set_meta', [ Registry::class, 'render_deep' ], PHP_INT_MAX );
		add_filter( 'surerank_final_title', [ Registry::class, 'render' ] );
	}
}
