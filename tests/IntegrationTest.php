<?php
/**
 * Real WordPress integration tests.
 *
 * @package DMYIP
 */

declare(strict_types=1);

namespace DMYIP\Tests;

use DMYIP\Cache\DailyRefresh;
use DMYIP\CLI\Commands;
use DMYIP\Shortcodes\Registry;

if ( ! class_exists( '\WP_UnitTestCase' ) ) {
	return;
}

/**
 * Verify runtime registration and scoped rendering inside WordPress.
 */
class IntegrationTest extends \WP_UnitTestCase {

	/**
	 * Use a fixed date, so results never depend on the day the tests run.
	 */
	public function set_up(): void {
		parent::set_up();
		$this->set_clock( '2026-12-24 12:00:00' );
	}

	/**
	 * Set the date the plugin treats as now.
	 *
	 * @param string $now Date and time.
	 */
	private function set_clock( string $now ): void {
		remove_all_filters( 'dmyip_current_datetime' );
		add_filter(
			'dmyip_current_datetime',
			static function () use ( $now ): \DateTimeImmutable {
				return new \DateTimeImmutable( $now, wp_timezone() );
			}
		);
	}

	/**
	 * Render one of the plugin's blocks.
	 *
	 * @param string               $name       Block name without namespace.
	 * @param array<string, mixed> $attributes Block attributes.
	 */
	private function render( string $name, array $attributes ): string {
		return trim( do_blocks( sprintf( '<!-- wp:dmyip/%s %s /-->', $name, wp_json_encode( $attributes ) ) ) );
	}

	/**
	 * Request a single date from the REST API.
	 *
	 * @param string               $type  Date type.
	 * @param array<string, mixed> $query Query parameters.
	 */
	private function rest_date( string $type, array $query = [] ): \WP_REST_Response {
		$request = new \WP_REST_Request( 'GET', '/dmyip/v1/date/' . $type );
		$request->set_query_params( $query );

		return rest_do_request( $request );
	}

	/**
	 * Verify all block types register on the supported WordPress floor.
	 */
	public function test_blocks_are_registered(): void {
		$registry = \WP_Block_Type_Registry::get_instance();

		$this->assertTrue( $registry->is_registered( 'dmyip/dynamic-date' ) );
		$this->assertTrue( $registry->is_registered( 'dmyip/countdown' ) );
		$this->assertTrue( $registry->is_registered( 'dmyip/published-date' ) );
		$this->assertTrue( $registry->is_registered( 'dmyip/modified-date' ) );
	}

	/**
	 * Verify unrelated shortcodes are not executed by scoped integrations.
	 */
	public function test_scoped_renderer_leaves_unrelated_shortcodes_untouched(): void {
		add_shortcode(
			'dmyip_test_side_effect',
			static function (): string {
				return 'executed';
			}
		);

		$output = Registry::render( '[year] [dmyip_test_side_effect]' );

		$this->assertStringContainsString( '2026', (string) $output );
		$this->assertStringContainsString( '[dmyip_test_side_effect]', (string) $output );
		$this->assertStringNotContainsString( 'executed', (string) $output );
	}

	/**
	 * Verify REST and WP-CLI hooks register in a real installation.
	 */
	public function test_public_api_and_shortcodes_are_registered(): void {
		$this->assertTrue( shortcode_exists( 'year' ) );
		$this->assertTrue( shortcode_exists( 'daysuntil' ) );
		$this->assertFalse( shortcode_exists( 'dynamic_date' ) );
		$this->assertFalse( shortcode_exists( 'nextoccurrence' ) );
		$this->assertFalse( shortcode_exists( 'daysuntilnext' ) );
		$this->assertFalse( shortcode_exists( 'occurrenceyear' ) );

		do_action( 'rest_api_init' );
		$routes = rest_get_server()->get_routes();
		$this->assertArrayHasKey( '/dmyip/v1/date/(?P<type>[a-z_]+)', $routes );
	}

	/**
	 * Verify the Countdown block retains a readable server fallback.
	 */
	public function test_countdown_has_server_rendered_fallback_text(): void {
		$blocks = parse_blocks(
			'<!-- wp:dmyip/countdown {"targetDate":"2000-01-01","recurring":true} /-->'
		);
		$output = render_block( $blocks[0] );

		$this->assertStringContainsString( 'data-wp-text="context.displayText"', $output );
		$this->assertStringContainsString( '>8 days</p>', $output );
	}

	/**
	 * Invalid countdown dates do not claim that zero days remain.
	 */
	public function test_invalid_countdown_date_renders_nothing(): void {
		$blocks = parse_blocks(
			'<!-- wp:dmyip/countdown {"targetDate":"not-a-date"} /-->'
		);

		$this->assertSame( '', render_block( $blocks[0] ) );
	}

	/**
	 * The default countdown label uses singular grammar when one day remains.
	 */
	public function test_countdown_uses_singular_default_label(): void {
		$this->assertStringContainsString( '>1 day</p>', $this->render( 'countdown', [ 'targetDate' => '2026-12-25' ] ) );
	}

	/**
	 * WP-CLI accepts both documented shortcode input and renderer types.
	 */
	public function test_cli_accepts_shortcode_and_type_input(): void {
		$commands = new Commands();

		$this->assertSame( '2026', $commands->resolve_value( [ '[year]' ], [] ) );
		$this->assertSame( '2026', $commands->resolve_value( [ 'year' ], [] ) );
		$this->assertSame( '', $commands->resolve_value( [ '[gallery]' ], [] ) );
	}

	/**
	 * Next and previous month types work where an offset is always sent.
	 */
	public function test_next_and_previous_month_everywhere(): void {
		$commands = new Commands();

		foreach ( [ 'nmonth' => 'January', 'pmonth' => 'November' ] as $type => $expected ) {
			$this->assertSame( $expected, wp_strip_all_tags( $this->render( 'dynamic-date', [ 'type' => $type ] ) ) );
			$this->assertSame( $expected, $this->rest_date( $type )->get_data()['value'] );
			$this->assertSame( $expected, $commands->resolve_value( [ $type ], [] ) );
			$this->assertSame( $expected, do_shortcode( "[{$type}]" ) );
		}
	}

	/**
	 * A block without its required date renders nothing.
	 */
	public function test_incomplete_dynamic_date_renders_nothing(): void {
		$this->assertSame( '', $this->render( 'dynamic-date', [ 'type' => 'daysuntil' ] ) );
	}

	/**
	 * An age block ignores a date format left over from another type.
	 */
	public function test_age_block_ignores_leftover_date_format(): void {
		$output = $this->render( 'dynamic-date', [ 'type' => 'age', 'date' => '1990-05-15', 'format' => 'F j, Y' ] );

		$this->assertSame( '36', wp_strip_all_tags( $output ) );
	}

	/**
	 * The countdown can show a message or hide when its date arrives.
	 */
	public function test_countdown_when_date_arrives(): void {
		$message = $this->render( 'countdown', [ 'targetDate' => '2026-12-24', 'whenReached' => 'message', 'reachedText' => 'It is <b>live</b>!' ] );
		$this->assertSame( 'It is live!', wp_strip_all_tags( $message ) );

		$hidden = new \WP_HTML_Tag_Processor( $this->render( 'countdown', [ 'targetDate' => '2026-12-01', 'whenReached' => 'hide' ] ) );
		$this->assertTrue( $hidden->next_tag( 'p' ) );
		$this->assertTrue( $hidden->get_attribute( 'hidden' ) );

		$visible = new \WP_HTML_Tag_Processor( $this->render( 'countdown', [ 'targetDate' => '2026-12-25', 'whenReached' => 'hide' ] ) );
		$this->assertTrue( $visible->next_tag( 'p' ) );
		$this->assertNull( $visible->get_attribute( 'hidden' ) );
	}

	/**
	 * Post dates in a title belong to that post, not to the global post.
	 */
	public function test_title_uses_dates_of_its_own_post(): void {
		$other = self::factory()->post->create_and_get( [ 'post_date' => '2020-01-02 03:04:05' ] );
		$post  = self::factory()->post->create( [ 'post_title' => 'From [datepublished]', 'post_date' => '2023-06-07 03:04:05' ] );

		$GLOBALS['post'] = $other;
		$this->assertSame( 'From June 7, 2023', get_the_title( $post ) );
		$this->assertSame( 'January 2, 2020', do_shortcode( '[datepublished]' ) );
	}

	/**
	 * Saving a menu keeps the label linked to a title with shortcodes.
	 */
	public function test_saving_a_menu_keeps_the_label_dynamic(): void {
		$post = self::factory()->post->create( [ 'post_title' => "What's new in [year]" ] );
		$menu = wp_create_nav_menu( 'Main' );
		$args = [
			'menu-item-type'      => 'post_type',
			'menu-item-object'    => 'post',
			'menu-item-object-id' => $post,
			'menu-item-status'    => 'publish',
		];
		$item = wp_update_nav_menu_item( $menu, 0, $args + [ 'menu-item-title' => "What's new in [year]" ] );

		// The menu screen shows, and submits, the rendered title.
		$shown = html_entity_decode( wp_setup_nav_menu_item( get_post( $item ) )->title, ENT_QUOTES, 'UTF-8' );
		$this->assertStringContainsString( '2026', $shown );
		wp_update_nav_menu_item( $menu, $item, $args + [ 'menu-item-title' => wp_slash( $shown ) ] );

		$this->set_clock( '2027-02-01 12:00:00' );
		$this->assertStringContainsString( '2027', wp_setup_nav_menu_item( get_post( $item ) )->title );

		// A label the author typed stays exactly as it is.
		wp_update_nav_menu_item( $menu, $item, $args + [ 'menu-item-title' => 'News' ] );
		$this->assertSame( 'News', wp_setup_nav_menu_item( get_post( $item ) )->title );
	}

	/**
	 * Generated slugs leave shortcode names out. Chosen slugs do not change.
	 */
	public function test_generated_slugs_leave_shortcodes_out(): void {
		$generated = self::factory()->post->create( [ 'post_title' => 'Best laptops [year n="1"] guide' ] );
		$this->assertSame( 'best-laptops-guide', get_post( $generated )->post_name );

		$chosen = self::factory()->post->create( [ 'post_title' => 'Best phones [year]', 'post_name' => 'best-phones-year' ] );
		wp_update_post( [ 'ID' => $chosen, 'post_title' => 'Best new phones [year]' ] );
		$this->assertSame( 'best-phones-year', get_post( $chosen )->post_name );

		$plain = self::factory()->post->create( [ 'post_title' => 'Plain title' ] );
		$this->assertSame( 'plain-title', get_post( $plain )->post_name );

		$only = self::factory()->post->create( [ 'post_title' => '[year]' ] );
		$this->assertSame( 'year', get_post( $only )->post_name );
	}

	/**
	 * REST post dates need a post the visitor may see.
	 */
	public function test_rest_post_dates(): void {
		$public  = self::factory()->post->create( [ 'post_date' => '2023-06-07 03:04:05' ] );
		$private = self::factory()->post->create( [ 'post_date' => '2023-06-07 03:04:05', 'post_status' => 'private' ] );

		$this->assertSame( 400, $this->rest_date( 'published' )->get_status() );
		$this->assertSame( 'June 7, 2023', $this->rest_date( 'published', [ 'post_id' => $public ] )->get_data()['value'] );
		$this->assertSame( 404, $this->rest_date( 'published', [ 'post_id' => $private ] )->get_status() );
		$this->assertSame( 404, $this->rest_date( 'published', [ 'post_id' => 999999 ] )->get_status() );

		wp_set_current_user( self::factory()->user->create( [ 'role' => 'editor' ] ) );
		$this->assertSame( 200, $this->rest_date( 'published', [ 'post_id' => $private ] )->get_status() );
	}

	/**
	 * The public API refuses long formats, which could multiply into huge responses.
	 */
	public function test_rest_format_length_is_limited(): void {
		$this->assertSame( str_repeat( 'Thursday', 100 ), $this->rest_date( 'date', [ 'format' => str_repeat( 'l', 100 ) ] )->get_data()['value'] );
		$this->assertSame( 400, $this->rest_date( 'date', [ 'format' => str_repeat( 'l', 101 ) ] )->get_status() );
		$this->assertSame( 400, $this->rest_date( 'date', [ 'format' => [ 'Y' ] ] )->get_status() );
		$this->assertSame( '2026年12月24日', $this->rest_date( 'date', [ 'format' => 'Y年n月j日' ] )->get_data()['value'] );
	}

	/**
	 * A format that ends in a lone backslash renders without a PHP warning.
	 */
	public function test_format_with_trailing_backslash(): void {
		$this->assertSame( '2026', $this->rest_date( 'date', [ 'format' => 'Y\\' ] )->get_data()['value'] );
		$this->assertSame( '2026\\', $this->rest_date( 'date', [ 'format' => 'Y\\\\' ] )->get_data()['value'] );
	}

	/**
	 * Category titles and descriptions render shortcodes.
	 */
	public function test_term_titles_and_descriptions(): void {
		$term = self::factory()->category->create( [ 'name' => 'Deals [year]', 'description' => 'All [month] deals' ] );
		$this->go_to( get_term_link( $term ) );

		$this->assertStringContainsString( 'Deals 2026', wp_get_document_title() );
		$this->assertStringContainsString( 'All December deals', term_description( $term ) );
		$this->assertSame( 'Deals [year]', get_term( $term )->name );
	}

	/**
	 * SEO plugin filters render titles and pass other values through untouched.
	 */
	public function test_seo_filters(): void {
		$filters = [
			'rank_math/opengraph/twitter/twitter_title',
			'rank_math/opengraph/twitter/twitter_description',
			'wpseo_twitter_title',
			'wpseo_twitter_description',
			'seopress_social_og_title',
			'seopress_social_twitter_card_desc',
			'surerank_final_title',
		];

		foreach ( $filters as $filter ) {
			$this->assertSame( 'Best of 2026', apply_filters( $filter, 'Best of [year]' ), $filter );
			$this->assertNull( apply_filters( $filter, null ), $filter );
		}

		foreach ( [ 'rank_math/json_ld', 'wpseo_breadcrumb_links', 'surerank_set_meta' ] as $filter ) {
			$this->assertSame(
				[ 'a' => [ 'text' => 'Best of 2026', 'id' => 7 ] ],
				apply_filters( $filter, [ 'a' => [ 'text' => 'Best of [year]', 'id' => 7 ] ] ),
				$filter
			);
			$this->assertNull( apply_filters( $filter, null ), $filter );
		}

		$this->assertSame( [ 'x' ], apply_filters( 'bricks/dynamic_data/render_content', [ 'x' ], null, 'image' ) );
	}

	/**
	 * A binding without a value keeps the text already in the block.
	 */
	public function test_empty_binding_keeps_existing_text(): void {
		$markup = '<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"dmyip/date","args":{"type":"%s"}}}}} --><p>Fallback</p><!-- /wp:paragraph -->';

		$this->assertStringContainsString( 'Fallback', do_blocks( sprintf( $markup, 'unknown' ) ) );
		$this->assertStringContainsString( 'January', do_blocks( sprintf( $markup, 'nmonth' ) ) );
	}

	/**
	 * The cache refresh stays off, and stores nothing, until a site turns it on.
	 */
	public function test_cache_refresh_is_opt_in(): void {
		$refresh = new DailyRefresh();
		$runs    = [];
		$log     = static function ( string $today, string $previous ) use ( &$runs ): void {
			$runs[] = "{$previous} > {$today}";
		};
		add_action( 'dmyip_cache_refreshed', $log, 10, 2 );

		$refresh->schedule();
		$refresh->run( '2026-11-30' );
		$this->assertFalse( wp_next_scheduled( DailyRefresh::HOOK, [ '2026-12-24' ] ) );
		$this->assertSame( [], $runs );

		$monthly = static function (): string {
			return 'month';
		};
		add_filter( 'dmyip_cache_refresh', $monthly );
		$refresh->schedule();
		$this->assertSame( strtotime( '2026-12-25 00:00:00 UTC' ), wp_next_scheduled( DailyRefresh::HOOK, [ '2026-12-24' ] ) );
		$refresh->run( '2026-12-23' );
		$this->assertSame( [], $runs );
		$refresh->run( '2026-11-30' );
		$this->assertSame( [ '2026-11-30 > 2026-12-24' ], $runs );

		remove_filter( 'dmyip_cache_refresh', $monthly );
		add_filter(
			'dmyip_cache_refresh',
			static function (): string {
				return 'day';
			}
		);
		$refresh->run( '2026-12-23' );
		$this->assertCount( 2, $runs );
	}
}
