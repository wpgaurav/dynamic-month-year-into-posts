<?php
/**
 * Live Countdown calculations.
 *
 * @package DMYIP
 */

declare(strict_types=1);

namespace DMYIP\Date;

/**
 * Builds the server-rendered state of a Live Countdown block.
 *
 * Keep the calculations aligned with src/blocks/countdown/date-utils.js, which
 * repeats them in the browser so cached pages stay correct.
 */
final class Countdown {

	/**
	 * Date engine.
	 *
	 * @var DateEngine
	 */
	private DateEngine $engine;

	/**
	 * Constructor.
	 *
	 * @param DateEngine|null $engine Date engine.
	 */
	public function __construct( ?DateEngine $engine = null ) {
		$this->engine = $engine ?? new DateEngine();
	}

	/**
	 * Build the Interactivity API context for a block.
	 *
	 * @param array<string, mixed> $attributes Block attributes.
	 * @return array<string, mixed>|null Null when the target date is invalid.
	 */
	public function context( array $attributes ): ?array {
		$date      = isset( $attributes['targetDate'] ) ? sanitize_text_field( (string) $attributes['targetDate'] ) : '';
		$recurring = ! empty( $attributes['recurring'] );
		$target    = $recurring ? $this->engine->next_occurrence( $date ) : $this->engine->parse_date( $date );

		if ( null === $target ) {
			return null;
		}

		$since   = ! $recurring && isset( $attributes['mode'] ) && 'since' === $attributes['mode'];
		$label   = isset( $attributes['label'] ) ? sanitize_text_field( (string) $attributes['label'] ) : 'days';
		$reached = isset( $attributes['whenReached'] ) ? (string) $attributes['whenReached'] : 'count';

		$context = [
			'mode'        => $since ? 'since' : 'until',
			// Always a full ISO date, because the browser does not parse other formats.
			'targetDate'  => $target->format( 'Y-m-d' ),
			'recurring'   => $recurring,
			'timezone'    => $this->engine->timezone()->getName(),
			'locale'      => str_replace( '_', '-', determine_locale() ),
			'label'       => $label,
			'autoLabel'   => 'days' === strtolower( trim( $label ) ),
			'showLabel'   => ! isset( $attributes['showLabel'] ) || (bool) $attributes['showLabel'],
			'showTime'    => ! empty( $attributes['showTime'] ),
			'whenReached' => in_array( $reached, [ 'message', 'hide' ], true ) ? $reached : 'count',
			'reachedText' => isset( $attributes['reachedText'] ) ? sanitize_text_field( (string) $attributes['reachedText'] ) : '',
			'units'       => [
				'day'    => [ $this->unit( 'day', 1 ), $this->unit( 'day', 2 ) ],
				'hour'   => [ $this->unit( 'hour', 1 ), $this->unit( 'hour', 2 ) ],
				'minute' => [ $this->unit( 'minute', 1 ), $this->unit( 'minute', 2 ) ],
			],
		];

		$today = $this->engine->today();
		$days  = max( 0, $since ? $this->engine->calendar_days( $target, $today ) : $this->engine->calendar_days( $today, $target ) );
		$done  = ! $since && 0 === $days;

		$context['isHidden']    = $done && 'hide' === $context['whenReached'];
		$context['displayText'] = $this->text( $context, $days, $done, $target->getTimestamp() );

		return $context;
	}

	/**
	 * Build the visible text.
	 *
	 * @param array<string, mixed> $context   Block context.
	 * @param int                  $days      Calendar days.
	 * @param bool                 $done      Whether the target date has arrived.
	 * @param int                  $timestamp Start of the target date.
	 * @return string
	 */
	private function text( array $context, int $days, bool $done, int $timestamp ): string {
		if ( $done && 'message' === $context['whenReached'] && '' !== $context['reachedText'] ) {
			return $context['reachedText'];
		}

		if ( $context['showTime'] ) {
			$seconds = $timestamp - $this->engine->now()->getTimestamp();
			$minutes = (int) max( 0, 'since' === $context['mode'] ? floor( -$seconds / 60 ) : ceil( $seconds / 60 ) );

			return $this->duration( $minutes );
		}

		if ( ! $context['showLabel'] || '' === $context['label'] ) {
			return (string) $days;
		}

		return $days . ' ' . ( $context['autoLabel'] ? $this->unit( 'day', $days ) : $context['label'] );
	}

	/**
	 * Format minutes as days, hours and minutes, without leading zero units.
	 *
	 * @param int $total Total minutes.
	 * @return string
	 */
	private function duration( int $total ): string {
		$days    = intdiv( $total, 1440 );
		$hours   = intdiv( $total % 1440, 60 );
		$minutes = $total % 60;
		$parts   = [];

		if ( $days > 0 ) {
			$parts[] = $days . ' ' . $this->unit( 'day', $days );
		}

		if ( $days > 0 || $hours > 0 ) {
			$parts[] = $hours . ' ' . $this->unit( 'hour', $hours );
		}

		$parts[] = $minutes . ' ' . $this->unit( 'minute', $minutes );

		return implode( ', ', $parts );
	}

	/**
	 * Get a translated unit name for a count.
	 *
	 * @param string $unit  day, hour, or minute.
	 * @param int    $count Count.
	 * @return string
	 */
	private function unit( string $unit, int $count ): string {
		switch ( $unit ) {
			case 'hour':
				return _n( 'hour', 'hours', $count, 'dynamic-month-year-into-posts' );
			case 'minute':
				return _n( 'minute', 'minutes', $count, 'dynamic-month-year-into-posts' );
			default:
				return _n( 'day', 'days', $count, 'dynamic-month-year-into-posts' );
		}
	}
}
