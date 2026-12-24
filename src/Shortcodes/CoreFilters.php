<?php
/**
 * Core WordPress filters for shortcode processing.
 *
 * @package DMYIP
 */

declare(strict_types=1);

namespace DMYIP\Shortcodes;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * WordPress core filters to enable shortcodes in various contexts.
 */
class CoreFilters {

	/**
	 * Register filters.
	 *
	 * @return void
	 */
	public function register(): void {
		add_action( 'init', [ $this, 'register_core_filters' ] );

		// Always register — not context-sensitive.
		add_filter( 'strip_shortcodes_tagnames', [ $this, 'preserve_shortcodes' ] );
		add_filter(
			'plugin_action_links_' . plugin_basename( DMYIP_PLUGIN_FILE ),
			[ $this, 'add_action_links' ]
		);
	}

	/**
	 * Register core filters for shortcode processing.
	 *
	 * Deferred to `init` so themes can filter via `dmyip_core_filters`.
	 *
	 * @return void
	 */
	public function register_core_filters(): void {
		$enabled_filters = apply_filters(
			'dmyip_core_filters',
			[
				'the_title'             => true,
				'single_post_title'     => true,
				'wp_title'              => true,
				'the_excerpt'           => true,
				'get_the_excerpt'       => true,
				'get_the_archive_title' => true,
				'single_term_title'     => true,
				'term_description'      => true,
			]
		);

		if ( ! is_array( $enabled_filters ) ) {
			return;
		}

		if ( ! empty( $enabled_filters['the_title'] ) ) {
			add_filter( 'the_title', [ Registry::class, 'render_for_post' ], 10, 2 );
		}
		if ( ! empty( $enabled_filters['single_post_title'] ) ) {
			add_filter( 'single_post_title', [ Registry::class, 'render_for_post' ], 10, 2 );
		}
		if ( ! empty( $enabled_filters['wp_title'] ) ) {
			add_filter( 'wp_title', [ Registry::class, 'render' ] );
		}
		if ( ! empty( $enabled_filters['the_excerpt'] ) ) {
			add_filter( 'the_excerpt', [ Registry::class, 'render' ] );
		}
		if ( ! empty( $enabled_filters['get_the_excerpt'] ) ) {
			add_filter( 'get_the_excerpt', [ Registry::class, 'render_for_post' ], 10, 2 );
		}
		if ( ! empty( $enabled_filters['get_the_archive_title'] ) ) {
			add_filter( 'get_the_archive_title', [ $this, 'archive_title_shortcodes' ] );
		}
		if ( ! empty( $enabled_filters['single_term_title'] ) ) {
			add_filter( 'single_cat_title', [ Registry::class, 'render' ] );
			add_filter( 'single_tag_title', [ Registry::class, 'render' ] );
			add_filter( 'single_term_title', [ Registry::class, 'render' ] );
		}
		if ( ! empty( $enabled_filters['term_description'] ) ) {
			add_filter( 'term_description', [ Registry::class, 'render' ] );
		}
	}

	/**
	 * Prevent plugin shortcodes from being stripped.
	 *
	 * @param array<string> $tags_to_remove Tags to remove.
	 * @return array<string>
	 */
	public function preserve_shortcodes( array $tags_to_remove ): array {
		return array_diff( $tags_to_remove, Registry::TAGS );
	}

	/**
	 * Enable shortcodes in archive titles.
	 *
	 * @param mixed $title Archive title.
	 * @return mixed
	 */
	public function archive_title_shortcodes( $title ) {
		return is_archive() ? Registry::render( $title ) : $title;
	}

	/**
	 * Add plugin action links.
	 *
	 * @param array<string> $links Existing links.
	 * @return array<string>
	 */
	public function add_action_links( array $links ): array {
		$links[] = '<a href="https://gauravtiwari.org/snippet/dynamic-month-year/#shortcodes">' .
			esc_html__( 'List of Shortcodes', 'dynamic-month-year-into-posts' ) .
			'</a>';
		return $links;
	}
}
