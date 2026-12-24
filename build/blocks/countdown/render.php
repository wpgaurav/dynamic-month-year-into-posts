<?php
/**
 * Live Countdown block server-side render.
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Block default content.
 * @var WP_Block $block      Block instance.
 *
 * @package DMYIP
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$dmyip_context = ( new \DMYIP\Date\Countdown() )->context( $attributes );

if ( null === $dmyip_context ) {
	return;
}

printf(
	'<span %s data-wp-interactive="dmyip/countdown" %s data-wp-init="callbacks.init" data-wp-text="context.displayText" data-wp-bind--hidden="context.isHidden"%s>%s</span>',
	wp_kses_data( get_block_wrapper_attributes() ),
	wp_kses_data( wp_interactivity_data_wp_context( $dmyip_context ) ),
	$dmyip_context['isHidden'] ? ' hidden' : '',
	esc_html( $dmyip_context['displayText'] )
);
