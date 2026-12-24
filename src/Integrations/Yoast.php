<?php
/**
 * Yoast SEO integration.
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
 * Yoast SEO plugin integration.
 */
class Yoast {

	/**
	 * Register filters.
	 *
	 * @return void
	 */
	public function register(): void {
		add_filter( 'wpseo_title', [ Registry::class, 'render' ] );
		add_filter( 'wpseo_metadesc', [ Registry::class, 'render' ] );
		add_filter( 'wpseo_opengraph_title', [ Registry::class, 'render' ] );
		add_filter( 'wpseo_opengraph_desc', [ Registry::class, 'render' ] );
		add_filter( 'wpseo_twitter_title', [ Registry::class, 'render' ] );
		add_filter( 'wpseo_twitter_description', [ Registry::class, 'render' ] );

		// Breadcrumbs use raw post titles that Yoast stores in its own table.
		add_filter( 'wpseo_breadcrumb_links', [ Registry::class, 'render_deep' ] );

		// Schema.
		add_filter( 'wpseo_schema_webpage', [ Registry::class, 'render_deep' ] );
		add_filter( 'wpseo_schema_article', [ Registry::class, 'render_deep' ] );
	}
}
