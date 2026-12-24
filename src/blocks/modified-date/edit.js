/**
 * Modified Date block editor component.
 */

import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl } from '@wordpress/components';

import { usePostDateText } from '../utils/use-post-date-text';

/**
 * Edit component.
 *
 * @param {Object}   root0               Component props.
 * @param {Object}   root0.attributes    Block attributes.
 * @param {Function} root0.setAttributes Attribute updater.
 * @param {Object}   root0.context       Block context.
 * @return {Element} Edit component.
 */
export default function Edit( { attributes, setAttributes, context } ) {
	const { format, prefix, suffix } = attributes;
	const { postId, postType } = context;
	const blockProps = useBlockProps();

	const previewText = usePostDateText( {
		postType,
		postId,
		property: 'modified',
		format,
		fallback: __( '(Modified date)', 'dynamic-month-year-into-posts' ),
	} );
	const displayText = `${ prefix }${ previewText }${ suffix }`;

	return (
		<>
			<InspectorControls>
				<PanelBody
					title={ __(
						'Date Settings',
						'dynamic-month-year-into-posts'
					) }
				>
					<TextControl
						label={ __(
							'Date Format',
							'dynamic-month-year-into-posts'
						) }
						value={ format }
						onChange={ ( newFormat ) =>
							setAttributes( { format: newFormat } )
						}
						placeholder="F j, Y"
						help={ __(
							'PHP date format. Leave empty for WordPress default.',
							'dynamic-month-year-into-posts'
						) }
					/>
					<TextControl
						label={ __(
							'Prefix',
							'dynamic-month-year-into-posts'
						) }
						value={ prefix }
						onChange={ ( newPrefix ) =>
							setAttributes( { prefix: newPrefix } )
						}
						placeholder="e.g., Last updated "
					/>
					<TextControl
						label={ __(
							'Suffix',
							'dynamic-month-year-into-posts'
						) }
						value={ suffix }
						onChange={ ( newSuffix ) =>
							setAttributes( { suffix: newSuffix } )
						}
						placeholder="e.g., by Editor"
					/>
				</PanelBody>
			</InspectorControls>

			<p { ...blockProps }>{ displayText }</p>
		</>
	);
}
