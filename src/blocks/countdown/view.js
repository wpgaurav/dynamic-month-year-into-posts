/**
 * Live Countdown Interactivity API view module.
 */

import { store, getContext } from '@wordpress/interactivity';

import { getDisplayState } from './date-utils';

store( 'dmyip/countdown', {
	callbacks: {
		init() {
			const context = getContext();
			let timer;

			// Refresh just after each minute starts, so midnight is never missed.
			const refresh = () => {
				Object.assign( context, getDisplayState( context ) );
				timer = window.setTimeout(
					refresh,
					60050 - ( Date.now() % 60000 )
				);
			};

			refresh();

			// Runs when client-side navigation removes the block.
			return () => window.clearTimeout( timer );
		},
	},
} );
