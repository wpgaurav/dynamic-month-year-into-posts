/**
 * Shared editor preview for the Published Date and Modified Date blocks.
 */

import { useEntityProp } from '@wordpress/core-data';
import { dateI18n, getDate, getSettings } from '@wordpress/date';

/**
 * Format a post date the way the frontend does.
 *
 * @param {Object} options          Options.
 * @param {string} options.postType Post type.
 * @param {number} options.postId   Post ID.
 * @param {string} options.property Post property: date or modified.
 * @param {string} options.format   PHP date format. Empty uses the site format.
 * @param {string} options.fallback Text to show when no post date is available.
 * @return {string} Preview text.
 */
export function usePostDateText( {
	postType,
	postId,
	property,
	format,
	fallback,
} ) {
	const [ value ] = useEntityProp( 'postType', postType, property, postId );

	if ( ! value ) {
		return fallback;
	}

	// Post dates have no timezone of their own. getDate() reads them as site time.
	return dateI18n( format || getSettings().formats.date, getDate( value ) );
}
