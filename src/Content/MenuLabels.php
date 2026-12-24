<?php
/**
 * Navigation menu label handling.
 *
 * @package DMYIP
 */

declare(strict_types=1);

namespace DMYIP\Content;

use DMYIP\Shortcodes\Registry;
use WP_Post;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Keep menu labels linked to post titles that contain shortcodes.
 *
 * The menu editor shows the rendered title. WordPress compares it with the raw
 * title, sees a difference, and stores the rendered text as a custom label. That
 * would freeze "Best laptops in 2026" in the menu forever.
 */
class MenuLabels {

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public function register(): void {
		add_action( 'wp_update_nav_menu_item', [ $this, 'restore_dynamic_label' ], 10, 2 );
	}

	/**
	 * Clear a stored label that only repeats the rendered post title.
	 *
	 * @param mixed $menu_id Menu ID.
	 * @param mixed $item_id Menu item ID.
	 * @return void
	 */
	public function restore_dynamic_label( $menu_id, $item_id ): void {
		unset( $menu_id );

		$item = get_post( (int) $item_id );

		if (
			! $item instanceof WP_Post ||
			'' === $item->post_title ||
			'post_type' !== get_post_meta( $item->ID, '_menu_item_type', true )
		) {
			return;
		}

		$target = get_post( (int) get_post_meta( $item->ID, '_menu_item_object_id', true ) );

		if ( ! $target instanceof WP_Post || ! Registry::has_shortcode( $target->post_title ) ) {
			return;
		}

		$rendered = (string) apply_filters( 'the_title', $target->post_title, $target->ID ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Core filter.

		if ( $this->normalize( $rendered ) !== $this->normalize( $item->post_title ) ) {
			return;
		}

		// WordPress refuses fully empty posts, so it stores a space here as well.
		wp_update_post(
			[
				'ID'           => $item->ID,
				'post_title'   => '',
				'post_content' => '' === $item->post_content ? ' ' : wp_slash( $item->post_content ),
			]
		);
	}

	/**
	 * Decode entities so texturized and typed labels compare equally.
	 *
	 * @param string $label Label.
	 * @return string
	 */
	private function normalize( string $label ): string {
		return trim( html_entity_decode( $label, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
	}
}
