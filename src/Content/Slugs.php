<?php
/**
 * Automatic slug handling.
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
 * Leave shortcode names out of slugs that WordPress generates from titles.
 *
 * Only slugs being generated for the first time are affected. Existing slugs and
 * slugs typed by the author never change.
 */
class Slugs {

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public function register(): void {
		add_filter( 'wp_insert_post_data', [ $this, 'clean_generated_slug' ], 10, 2 );
		add_filter( 'get_sample_permalink', [ $this, 'clean_sample_slug' ], 10, 5 );
	}

	/**
	 * Clean the slug WordPress generated while saving a post.
	 *
	 * @param mixed $data    Slashed post data about to be saved.
	 * @param mixed $postarr Post data as submitted.
	 * @return mixed
	 */
	public function clean_generated_slug( $data, $postarr ) {
		if (
			! is_array( $data ) ||
			! is_array( $postarr ) ||
			! empty( $postarr['post_name'] ) ||
			empty( $data['post_name'] )
		) {
			return $data;
		}

		$slug = $this->slug_from_title(
			wp_unslash( (string) $data['post_title'] ),
			(int) ( $postarr['ID'] ?? 0 ),
			(string) $data['post_status'],
			(string) $data['post_type'],
			(int) $data['post_parent']
		);

		if ( '' !== $slug ) {
			$data['post_name'] = $slug;
		}

		return $data;
	}

	/**
	 * Show the same clean slug in the editor before the post is published.
	 *
	 * @param mixed $permalink Permalink template and slug.
	 * @param mixed $post_id   Post ID.
	 * @param mixed $title     Requested title.
	 * @param mixed $name      Requested slug.
	 * @param mixed $post      Post object.
	 * @return mixed
	 */
	public function clean_sample_slug( $permalink, $post_id, $title, $name, $post ) {
		if (
			! is_array( $permalink ) ||
			! isset( $permalink[1] ) ||
			! $post instanceof WP_Post ||
			'' !== $post->post_name ||
			! empty( $name )
		) {
			return $permalink;
		}

		$slug = $this->slug_from_title(
			(string) ( $title ? $title : $post->post_title ),
			(int) $post_id,
			$post->post_status,
			$post->post_type,
			(int) $post->post_parent
		);

		if ( '' !== $slug ) {
			$permalink[1] = $slug;
		}

		return $permalink;
	}

	/**
	 * Build a unique slug from a title without its shortcodes.
	 *
	 * @param string $title       Post title.
	 * @param int    $post_id     Post ID.
	 * @param string $post_status Post status.
	 * @param string $post_type   Post type.
	 * @param int    $post_parent Parent post ID.
	 * @return string Empty when the default slug should be kept.
	 */
	private function slug_from_title( string $title, int $post_id, string $post_status, string $post_type, int $post_parent ): string {
		if ( ! Registry::has_shortcode( $title ) || ! is_post_type_viewable( $post_type ) ) {
			return '';
		}

		/**
		 * Filters whether shortcode names are left out of generated slugs.
		 *
		 * @param bool $enabled Whether to clean the slug. Default true.
		 * @param int  $post_id Post ID, or zero for a new post.
		 */
		if ( ! apply_filters( 'dmyip_clean_slugs', true, $post_id ) ) {
			return '';
		}

		$slug = sanitize_title( Registry::strip( $title ) );

		return '' === $slug ? '' : wp_unique_post_slug( $slug, $post_id, $post_status, $post_type, $post_parent );
	}
}
