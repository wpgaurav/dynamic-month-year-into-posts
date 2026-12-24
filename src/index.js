/**
 * Dynamic Month & Year into Posts editor integration.
 */

import { registerBlockBindingsSource } from '@wordpress/blocks';
import { RichTextToolbarButton } from '@wordpress/block-editor';
import { Button, Popover, SearchControl } from '@wordpress/components';
import { useState } from '@wordpress/element';
import { __, _n, sprintf } from '@wordpress/i18n';
import { store as coreStore } from '@wordpress/core-data';
import { dateI18n, getDate, getSettings } from '@wordpress/date';
import { calendar } from '@wordpress/icons';
import {
	applyFormat,
	create,
	insert,
	registerFormatType,
	useAnchor,
} from '@wordpress/rich-text';

import './editor.css';

const FORMAT_TYPE = 'dmyip/shortcode';
const FORMAT_ELEMENT = { tagName: 'span', className: 'dmyip-shortcode' };
const editorData = window.dmyipEditorData || { bindingValues: {} };

const SHORTCODE_CATEGORIES = [
	{
		label: __( 'Years', 'dynamic-month-year-into-posts' ),
		shortcodes: [
			{
				code: '[year]',
				desc: __( 'Current year', 'dynamic-month-year-into-posts' ),
			},
			{
				code: '[year n="5"]',
				desc: __(
					'Year with an offset',
					'dynamic-month-year-into-posts'
				),
			},
			{
				code: '[nyear]',
				desc: __( 'Next year', 'dynamic-month-year-into-posts' ),
			},
			{
				code: '[nnyear]',
				desc: __( 'Year after next', 'dynamic-month-year-into-posts' ),
			},
			{
				code: '[pyear]',
				desc: __( 'Previous year', 'dynamic-month-year-into-posts' ),
			},
			{
				code: '[ppyear]',
				desc: __( 'Two years ago', 'dynamic-month-year-into-posts' ),
			},
		],
	},
	{
		label: __( 'Months', 'dynamic-month-year-into-posts' ),
		shortcodes: [
			{
				code: '[month]',
				desc: __( 'Current month', 'dynamic-month-year-into-posts' ),
			},
			{
				code: '[cmonth]',
				desc: __(
					'Capitalized current month',
					'dynamic-month-year-into-posts'
				),
			},
			{
				code: '[mon]',
				desc: __( 'Short month', 'dynamic-month-year-into-posts' ),
			},
			{
				code: '[cmon]',
				desc: __(
					'Capitalized short month',
					'dynamic-month-year-into-posts'
				),
			},
			{
				code: '[mm]',
				desc: __(
					'Zero-padded month number',
					'dynamic-month-year-into-posts'
				),
			},
			{
				code: '[mn]',
				desc: __( 'Month number', 'dynamic-month-year-into-posts' ),
			},
			{
				code: '[nmonth]',
				desc: __( 'Next month', 'dynamic-month-year-into-posts' ),
			},
			{
				code: '[cnmonth]',
				desc: __(
					'Capitalized next month',
					'dynamic-month-year-into-posts'
				),
			},
			{
				code: '[nmon]',
				desc: __( 'Short next month', 'dynamic-month-year-into-posts' ),
			},
			{
				code: '[cnmon]',
				desc: __(
					'Capitalized short next month',
					'dynamic-month-year-into-posts'
				),
			},
			{
				code: '[pmonth]',
				desc: __( 'Previous month', 'dynamic-month-year-into-posts' ),
			},
			{
				code: '[cpmonth]',
				desc: __(
					'Capitalized previous month',
					'dynamic-month-year-into-posts'
				),
			},
			{
				code: '[pmon]',
				desc: __(
					'Short previous month',
					'dynamic-month-year-into-posts'
				),
			},
			{
				code: '[cpmon]',
				desc: __(
					'Capitalized short previous month',
					'dynamic-month-year-into-posts'
				),
			},
		],
	},
	{
		label: __( 'Dates and Days', 'dynamic-month-year-into-posts' ),
		shortcodes: [
			{
				code: '[monthyear]',
				desc: __( 'Month and year', 'dynamic-month-year-into-posts' ),
			},
			{
				code: '[nmonthyear]',
				desc: __(
					'Next month and year',
					'dynamic-month-year-into-posts'
				),
			},
			{
				code: '[pmonthyear]',
				desc: __(
					'Previous month and year',
					'dynamic-month-year-into-posts'
				),
			},
			{
				code: '[date]',
				desc: __( "Today's date", 'dynamic-month-year-into-posts' ),
			},
			{
				code: '[dt]',
				desc: __(
					'Current day number',
					'dynamic-month-year-into-posts'
				),
			},
			{
				code: '[nd]',
				desc: __( 'Next day number', 'dynamic-month-year-into-posts' ),
			},
			{
				code: '[pd]',
				desc: __(
					'Previous day number',
					'dynamic-month-year-into-posts'
				),
			},
			{
				code: '[weekday]',
				desc: __( 'Weekday', 'dynamic-month-year-into-posts' ),
			},
			{
				code: '[wd]',
				desc: __( 'Short weekday', 'dynamic-month-year-into-posts' ),
			},
		],
	},
	{
		label: __( 'Post Dates', 'dynamic-month-year-into-posts' ),
		shortcodes: [
			{
				code: '[datepublished]',
				desc: __( 'Publication date', 'dynamic-month-year-into-posts' ),
			},
			{
				code: '[datemodified]',
				desc: __( 'Modified date', 'dynamic-month-year-into-posts' ),
			},
		],
	},
	{
		label: __( 'Countdown and Age', 'dynamic-month-year-into-posts' ),
		shortcodes: [
			{
				code: '[daysuntil date="YYYY-MM-DD"]',
				desc: __( 'Days until date', 'dynamic-month-year-into-posts' ),
			},
			{
				code: '[dayssince date="YYYY-MM-DD"]',
				desc: __( 'Days since date', 'dynamic-month-year-into-posts' ),
			},
			{
				code: '[age date="YYYY-MM-DD"]',
				desc: __( 'Age in years', 'dynamic-month-year-into-posts' ),
			},
			{
				code: '[age date="YYYY-MM-DD" format="ymd"]',
				desc: __( 'Full age', 'dynamic-month-year-into-posts' ),
			},
		],
	},
	{
		label: __( 'Events and Seasons', 'dynamic-month-year-into-posts' ),
		shortcodes: [
			{
				code: '[blackfriday]',
				desc: __( 'Black Friday', 'dynamic-month-year-into-posts' ),
			},
			{
				code: '[cybermonday]',
				desc: __( 'Cyber Monday', 'dynamic-month-year-into-posts' ),
			},
			{
				code: '[season]',
				desc: __( 'Season (north)', 'dynamic-month-year-into-posts' ),
			},
			{
				code: '[season region="south"]',
				desc: __( 'Season (south)', 'dynamic-month-year-into-posts' ),
			},
		],
	},
];

/**
 * Searchable list of shortcodes, opened next to the text cursor.
 *
 * @param {Object}   props            Component props.
 * @param {Object}   props.contentRef Ref to the text being edited.
 * @param {Function} props.onInsert   Called with the chosen shortcode.
 * @param {Function} props.onClose    Called when the picker should close.
 * @return {Element} Popover component.
 */
function ShortcodePicker( { contentRef, onInsert, onClose } ) {
	const [ query, setQuery ] = useState( '' );
	const anchor = useAnchor( {
		editableContentElement: contentRef?.current ?? null,
		settings: FORMAT_ELEMENT,
	} );
	const normalizedQuery = query.trim().toLocaleLowerCase();
	const filteredCategories = SHORTCODE_CATEGORIES.map( ( category ) => ( {
		...category,
		shortcodes: category.shortcodes.filter( ( item ) =>
			`${ category.label } ${ item.code } ${ item.desc }`
				.toLocaleLowerCase()
				.includes( normalizedQuery )
		),
	} ) ).filter( ( category ) => category.shortcodes.length > 0 );
	const resultCount = filteredCategories.reduce(
		( total, category ) => total + category.shortcodes.length,
		0
	);

	return (
		<Popover
			anchor={ anchor }
			placement="bottom-start"
			offset={ 8 }
			onClose={ onClose }
			focusOnMount="firstElement"
			shift
		>
			<div
				className="dmyip-shortcode-picker"
				role="dialog"
				aria-label={ __(
					'Insert Dynamic Date',
					'dynamic-month-year-into-posts'
				) }
			>
				<div className="dmyip-shortcode-picker__controls">
					<h2 className="dmyip-shortcode-picker__title">
						{ __(
							'Insert Dynamic Date',
							'dynamic-month-year-into-posts'
						) }
					</h2>
					<SearchControl
						className="dmyip-shortcode-picker__search"
						label={ __(
							'Search shortcodes',
							'dynamic-month-year-into-posts'
						) }
						placeholder={ __(
							'Search by name or shortcode',
							'dynamic-month-year-into-posts'
						) }
						value={ query }
						onChange={ setQuery }
					/>
					<p
						className="dmyip-shortcode-picker__results"
						aria-live="polite"
					>
						{ sprintf(
							/* translators: %d: number of matching shortcodes. */
							_n(
								'%d shortcode found',
								'%d shortcodes found',
								resultCount,
								'dynamic-month-year-into-posts'
							),
							resultCount
						) }
					</p>
				</div>
				{ filteredCategories.map( ( category ) => (
					<section
						className="dmyip-shortcode-picker__group"
						key={ category.label }
					>
						<h3 className="dmyip-shortcode-picker__heading">
							{ category.label }
						</h3>
						{ category.shortcodes.map( ( item ) => (
							<Button
								className="dmyip-shortcode-picker__item"
								key={ item.code }
								variant="tertiary"
								onClick={ () => onInsert( item.code ) }
							>
								<code>{ item.code }</code>
								<span>{ item.desc }</span>
							</Button>
						) ) }
					</section>
				) ) }
				{ resultCount === 0 && (
					<div className="dmyip-shortcode-picker__empty">
						<p>
							{ __(
								'No matching shortcodes.',
								'dynamic-month-year-into-posts'
							) }
						</p>
						<Button
							variant="secondary"
							onClick={ () => setQuery( '' ) }
						>
							{ __(
								'Clear search',
								'dynamic-month-year-into-posts'
							) }
						</Button>
					</div>
				) }
			</div>
		</Popover>
	);
}

/**
 * Toolbar button that inserts highlighted shortcode tokens.
 *
 * @param {Object}   props            Component props.
 * @param {Object}   props.value      RichText value.
 * @param {Function} props.onChange   RichText change handler.
 * @param {Function} props.onFocus    Returns focus to the text.
 * @param {Object}   props.contentRef Ref to the text being edited.
 * @return {Element} Toolbar component.
 */
function DynamicDateFormatEdit( { value, onChange, onFocus, contentRef } ) {
	const [ isOpen, setIsOpen ] = useState( false );

	const insertShortcode = ( shortcode ) => {
		const start = value.start ?? 0;
		const inserted = insert( value, create( { text: shortcode } ) );
		const highlighted = applyFormat(
			inserted,
			{ type: FORMAT_TYPE },
			start,
			start + shortcode.length
		);

		// Keep text typed after the shortcode out of the highlight.
		onChange( {
			...highlighted,
			activeFormats: inserted.activeFormats ?? [],
		} );
		setIsOpen( false );
		onFocus?.();
	};

	return (
		<>
			<RichTextToolbarButton
				icon={ calendar }
				title={ __(
					'Insert Dynamic Date',
					'dynamic-month-year-into-posts'
				) }
				onClick={ () => setIsOpen( ! isOpen ) }
				isActive={ isOpen }
			/>
			{ isOpen && (
				<ShortcodePicker
					contentRef={ contentRef }
					onInsert={ insertShortcode }
					onClose={ () => setIsOpen( false ) }
				/>
			) }
		</>
	);
}

registerFormatType( FORMAT_TYPE, {
	title: __( 'Dynamic Date', 'dynamic-month-year-into-posts' ),
	...FORMAT_ELEMENT,
	edit: DynamicDateFormatEdit,
} );

const BINDING_FIELDS = [
	[ 'year', __( 'Current Year', 'dynamic-month-year-into-posts' ) ],
	[ 'nyear', __( 'Next Year', 'dynamic-month-year-into-posts' ) ],
	[ 'month', __( 'Current Month', 'dynamic-month-year-into-posts' ) ],
	[ 'nmonth', __( 'Next Month', 'dynamic-month-year-into-posts' ) ],
	[ 'pmonth', __( 'Previous Month', 'dynamic-month-year-into-posts' ) ],
	[ 'monthyear', __( 'Month and Year', 'dynamic-month-year-into-posts' ) ],
	[ 'date', __( 'Current Date', 'dynamic-month-year-into-posts' ) ],
	[ 'weekday', __( 'Weekday', 'dynamic-month-year-into-posts' ) ],
	[ 'published', __( 'Published Date', 'dynamic-month-year-into-posts' ) ],
	[ 'modified', __( 'Modified Date', 'dynamic-month-year-into-posts' ) ],
	[ 'season', __( 'Season (North)', 'dynamic-month-year-into-posts' ) ],
	[ 'season_south', __( 'Season (South)', 'dynamic-month-year-into-posts' ) ],
	[ 'blackfriday', __( 'Black Friday', 'dynamic-month-year-into-posts' ) ],
	[
		'next_blackfriday',
		__( 'Next Black Friday', 'dynamic-month-year-into-posts' ),
	],
];

/**
 * Get the editor preview for one binding.
 *
 * Bindings with extra arguments show a placeholder, because their value is only
 * calculated on the server.
 *
 * @param {Object}   args    Binding arguments.
 * @param {Function} select  Data store selector.
 * @param {Object}   context Block context.
 * @return {string} Preview text.
 */
function getBindingPreview( args, select, context ) {
	const { type = 'year', ...options } = args || {};

	if ( type === 'published' || type === 'modified' ) {
		const post =
			context?.postType && context?.postId
				? select( coreStore ).getEditedEntityRecord(
						'postType',
						context.postType,
						context.postId
				  )
				: null;
		const value = type === 'published' ? post?.date : post?.modified;

		if ( value ) {
			return dateI18n(
				options.format || getSettings().formats.date,
				getDate( value )
			);
		}
	} else if (
		Object.keys( options ).length === 0 &&
		editorData.bindingValues[ type ]
	) {
		return editorData.bindingValues[ type ];
	}

	const field = BINDING_FIELDS.find( ( [ name ] ) => name === type );

	return field
		? field[ 1 ]
		: __( 'Dynamic Date', 'dynamic-month-year-into-posts' );
}

/**
 * Register presets in the native Block Bindings UI on WordPress 6.9+.
 *
 * WordPress 6.7 and 6.8 still use getValues for manually bound blocks.
 */
if ( typeof registerBlockBindingsSource === 'function' ) {
	registerBlockBindingsSource( {
		name: 'dmyip/date',
		usesContext: [ 'postId', 'postType' ],
		getFieldsList() {
			return BINDING_FIELDS.map( ( [ type, label ] ) => ( {
				label,
				type: 'string',
				args: { type },
			} ) );
		},
		getValues( { bindings, select, context } ) {
			return Object.fromEntries(
				Object.entries( bindings ).map( ( [ attribute, binding ] ) => [
					attribute,
					getBindingPreview( binding.args, select, context ),
				] )
			);
		},
		canUserEditValue() {
			return false;
		},
	} );
}
