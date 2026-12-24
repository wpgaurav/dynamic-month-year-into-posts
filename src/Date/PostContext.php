<?php
/**
 * Post context for post-date output.
 *
 * @package DMYIP
 */

declare(strict_types=1);

namespace DMYIP\Date;

use WP_Post;

/**
 * Tracks which post a filtered title or excerpt belongs to.
 *
 * WordPress filters such as `the_title` run for posts other than the global
 * post (menus, related posts, admin lists), so post dates need this context.
 */
final class PostContext {

	/**
	 * Stack of active post IDs.
	 *
	 * @var array<int, int>
	 */
	private static array $stack = [];

	/**
	 * Run a callback with a post as the active context.
	 *
	 * @param int      $post_id  Post ID. Zero keeps the current context.
	 * @param callable $callback Callback to run.
	 * @return mixed
	 */
	public static function with( int $post_id, callable $callback ) {
		if ( $post_id <= 0 ) {
			return $callback();
		}

		self::$stack[] = $post_id;

		try {
			return $callback();
		} finally {
			array_pop( self::$stack );
		}
	}

	/**
	 * Get the active post ID, falling back to the global post.
	 *
	 * @return int
	 */
	public static function current(): int {
		$post_id = end( self::$stack );

		return false === $post_id ? (int) get_the_ID() : $post_id;
	}

	/**
	 * Resolve the post a filter argument refers to.
	 *
	 * Menu items resolve to the post they link to. Values that do not identify a
	 * post resolve to zero so the global post keeps being used.
	 *
	 * @param mixed $post Post object, post ID, or anything a third party passed.
	 * @return int
	 */
	public static function resolve( $post ): int {
		if ( ! $post instanceof WP_Post && ! is_numeric( $post ) ) {
			return 0;
		}

		if ( is_numeric( $post ) && (int) $post <= 0 ) {
			return 0;
		}

		$post = get_post( $post instanceof WP_Post ? $post : (int) $post );

		if ( ! $post instanceof WP_Post ) {
			return 0;
		}

		if ( 'nav_menu_item' !== $post->post_type ) {
			return (int) $post->ID;
		}

		return 'post_type' === get_post_meta( $post->ID, '_menu_item_type', true )
			? (int) get_post_meta( $post->ID, '_menu_item_object_id', true )
			: 0;
	}
}
