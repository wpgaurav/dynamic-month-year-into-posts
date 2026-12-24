<?php
/**
 * Bricks Builder integration.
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
 * Bricks Builder page builder integration.
 *
 * Processes shortcodes inside Bricks dynamic data output
 * so DMYIP shortcodes render correctly in Bricks elements.
 */
class Bricks {

	/**
	 * Register filters.
	 *
	 * @return void
	 */
	public function register(): void {
		add_filter( 'bricks/dynamic_data/render_content', [ Registry::class, 'render_for_post' ], 20, 2 );
	}
}
