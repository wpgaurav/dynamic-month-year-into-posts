<?php
/**
 * Block editor assets.
 *
 * @package DMYIP
 */

declare(strict_types=1);

namespace DMYIP\BlockEditor;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use DMYIP\Plugin;
use DMYIP\Date\DateRenderer;

/**
 * Block editor asset management.
 */
class Assets {

	/**
	 * Date types previewed for Block Bindings. None of them need arguments.
	 */
	private const BINDING_TYPES = [
		'year',
		'nyear',
		'nnyear',
		'pyear',
		'ppyear',
		'month',
		'month_short',
		'month_number',
		'month_number_zero',
		'nmonth',
		'pmonth',
		'date',
		'monthyear',
		'nmonthyear',
		'pmonthyear',
		'day',
		'weekday',
		'weekday_short',
		'blackfriday',
		'cybermonday',
		'next_blackfriday',
		'next_cybermonday',
		'season',
		'season_south',
	];

	/**
	 * Plugin directory path.
	 *
	 * @var string
	 */
	private string $plugin_dir;

	/**
	 * Plugin directory URL.
	 *
	 * @var string
	 */
	private string $plugin_url;

	/**
	 * Constructor.
	 *
	 * @param string $plugin_dir Plugin directory path.
	 * @param string $plugin_url Plugin directory URL.
	 */
	public function __construct( string $plugin_dir, string $plugin_url ) {
		$this->plugin_dir = $plugin_dir;
		$this->plugin_url = $plugin_url;
	}

	/**
	 * Register assets.
	 *
	 * @return void
	 */
	public function register(): void {
		add_action( 'enqueue_block_editor_assets', [ $this, 'enqueue_editor_assets' ] );
		add_action( 'enqueue_block_assets', [ $this, 'enqueue_canvas_styles' ] );
	}

	/**
	 * Load the shortcode highlight inside the iframed editor canvas.
	 *
	 * Only styles from `enqueue_block_assets` reach the iframe. That hook also runs
	 * on the frontend, which does not need them.
	 *
	 * @return void
	 */
	public function enqueue_canvas_styles(): void {
		if ( is_admin() ) {
			$this->enqueue_styles( $this->asset()['version'] );
		}
	}

	/**
	 * Enqueue the editor stylesheet.
	 *
	 * @param string $version Asset version.
	 * @return void
	 */
	private function enqueue_styles( string $version ): void {
		if ( file_exists( $this->plugin_dir . 'build/index.css' ) ) {
			wp_enqueue_style( 'dmyip-editor', $this->plugin_url . 'build/index.css', [], $version );
		}
	}

	/**
	 * Get the generated script dependencies and version.
	 *
	 * @return array{dependencies: array<int, string>, version: string}
	 */
	private function asset(): array {
		$asset_file = $this->plugin_dir . 'build/index.asset.php';

		if ( file_exists( $asset_file ) ) {
			return require $asset_file;
		}

		return [
			'dependencies' => [
				'wp-blocks',
				'wp-element',
				'wp-components',
				'wp-core-data',
				'wp-date',
				'wp-rich-text',
				'wp-block-editor',
				'wp-i18n',
			],
			'version'      => Plugin::VERSION,
		];
	}

	/**
	 * Enqueue block editor assets.
	 *
	 * @return void
	 */
	public function enqueue_editor_assets(): void {
		$asset = $this->asset();

		if ( ! file_exists( $this->plugin_dir . 'build/index.js' ) ) {
			return;
		}

		wp_enqueue_script(
			'dmyip-editor',
			$this->plugin_url . 'build/index.js',
			$asset['dependencies'],
			$asset['version'],
			true
		);

		wp_set_script_translations( 'dmyip-editor', 'dynamic-month-year-into-posts' );

		$this->enqueue_styles( $asset['version'] );

		$renderer = new DateRenderer();
		$values   = [];

		foreach ( self::BINDING_TYPES as $type ) {
			$values[ $type ] = $renderer->render( $type );
		}

		// Pass current server-rendered values to the Block Bindings editor source.
		wp_localize_script(
			'dmyip-editor',
			'dmyipEditorData',
			[
				'bindingValues' => $values,
			]
		);
	}
}
