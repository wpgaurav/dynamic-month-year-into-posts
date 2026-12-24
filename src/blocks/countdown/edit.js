/**
 * Live Countdown block editor component.
 */

import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import {
	PanelBody,
	SelectControl,
	TextControl,
	ToggleControl,
} from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';

import metadata from './block.json';

/**
 * Edit component.
 *
 * @param {Object}   root0               Component props.
 * @param {Object}   root0.attributes    Block attributes.
 * @param {Function} root0.setAttributes Attribute updater.
 * @return {Element} Edit component.
 */
export default function Edit( { attributes, setAttributes } ) {
	const {
		mode,
		targetDate,
		label,
		showLabel,
		recurring,
		showTime,
		whenReached,
		reachedText,
	} = attributes;
	const blockProps = useBlockProps();

	// Keep the block visible in the editor when visitors would not see it.
	const previewAttributes =
		whenReached === 'hide'
			? { ...attributes, whenReached: 'count' }
			: attributes;

	return (
		<>
			<InspectorControls>
				<PanelBody
					title={ __(
						'Countdown Settings',
						'dynamic-month-year-into-posts'
					) }
				>
					<SelectControl
						label={ __( 'Mode', 'dynamic-month-year-into-posts' ) }
						value={ mode }
						options={ [
							{
								value: 'until',
								label: __(
									'Days Until',
									'dynamic-month-year-into-posts'
								),
							},
							{
								value: 'since',
								label: __(
									'Days Since',
									'dynamic-month-year-into-posts'
								),
							},
						] }
						onChange={ ( newMode ) =>
							setAttributes( {
								mode: newMode,
								recurring:
									newMode === 'since' ? false : recurring,
							} )
						}
					/>

					<TextControl
						label={ __(
							'Target Date',
							'dynamic-month-year-into-posts'
						) }
						value={ targetDate }
						onChange={ ( newDate ) =>
							setAttributes( { targetDate: newDate } )
						}
						type="date"
						help={ __(
							'The site timezone is used on the frontend.',
							'dynamic-month-year-into-posts'
						) }
					/>

					{ mode === 'until' && (
						<ToggleControl
							label={ __(
								'Repeat every year',
								'dynamic-month-year-into-posts'
							) }
							help={ __(
								'Uses the selected month and day, then rolls over after the event.',
								'dynamic-month-year-into-posts'
							) }
							checked={ recurring }
							onChange={ ( value ) =>
								setAttributes( { recurring: value } )
							}
						/>
					) }

					<ToggleControl
						label={ __(
							'Show hours and minutes',
							'dynamic-month-year-into-posts'
						) }
						help={ __(
							'Counts to the start of the target date, in the site timezone.',
							'dynamic-month-year-into-posts'
						) }
						checked={ showTime }
						onChange={ ( value ) =>
							setAttributes( { showTime: value } )
						}
					/>

					{ ! showTime && (
						<ToggleControl
							label={ __(
								'Show Label',
								'dynamic-month-year-into-posts'
							) }
							checked={ showLabel }
							onChange={ ( value ) =>
								setAttributes( { showLabel: value } )
							}
						/>
					) }

					{ ! showTime && showLabel && (
						<TextControl
							label={ __(
								'Label Text',
								'dynamic-month-year-into-posts'
							) }
							value={ label }
							onChange={ ( value ) =>
								setAttributes( { label: value } )
							}
						/>
					) }

					{ mode === 'until' && (
						<SelectControl
							label={ __(
								'When the date arrives',
								'dynamic-month-year-into-posts'
							) }
							value={ whenReached }
							options={ [
								{
									value: 'count',
									label: __(
										'Show zero',
										'dynamic-month-year-into-posts'
									),
								},
								{
									value: 'message',
									label: __(
										'Show a message',
										'dynamic-month-year-into-posts'
									),
								},
								{
									value: 'hide',
									label: __(
										'Hide the countdown',
										'dynamic-month-year-into-posts'
									),
								},
							] }
							help={
								whenReached === 'hide'
									? __(
											'Hidden for visitors only. It stays visible here so you can edit it.',
											'dynamic-month-year-into-posts'
									  )
									: undefined
							}
							onChange={ ( value ) =>
								setAttributes( { whenReached: value } )
							}
						/>
					) }

					{ mode === 'until' && whenReached === 'message' && (
						<TextControl
							label={ __(
								'Message',
								'dynamic-month-year-into-posts'
							) }
							value={ reachedText }
							onChange={ ( value ) =>
								setAttributes( { reachedText: value } )
							}
							placeholder={ __(
								'The sale is live!',
								'dynamic-month-year-into-posts'
							) }
						/>
					) }
				</PanelBody>
			</InspectorControls>

			<div { ...blockProps }>
				<ServerSideRender
					block={ metadata.name }
					skipBlockSupportAttributes
					attributes={ previewAttributes }
					EmptyResponsePlaceholder={ () =>
						__(
							'Set a valid target date.',
							'dynamic-month-year-into-posts'
						)
					}
				/>
			</div>
		</>
	);
}
