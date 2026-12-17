import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import { SelectControl, TextControl, ToggleControl } from '@wordpress/components';
import EditorBlockShell from '../../_shared/EditorBlockShell';
import SectionFields from '../../_shared/SectionFields';
import SiteUrlInput from '../../_shared/SiteUrlInput';
import CardRows from './CardRows';

const STYLES = [
	{ label: __( 'Light - white bordered cards', 'cb-global4-2027' ), value: 'light' },
	{ label: __( 'Dark - navy cards', 'cb-global4-2027' ), value: 'dark' },
	{ label: __( 'Plain - icon and text, no card', 'cb-global4-2027' ), value: 'plain' },
	{ label: __( 'Service - footer row with arrow', 'cb-global4-2027' ), value: 'service' },
	{ label: __( 'Contact - phone and email', 'cb-global4-2027' ), value: 'contact' },
	{ label: __( 'Download - brochures and files', 'cb-global4-2027' ), value: 'download' },
	{ label: __( 'Logo - accreditation / award badges', 'cb-global4-2027' ), value: 'logo' },
];

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { style, columns, align, imageMode, linkMode, linkLabel, lastDark, overlap, buttonLabel, buttonUrl, buttonBlank, featureFirst, cards } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-global4-2027-editor-block' } );
	const hasLinks = [ 'light', 'dark', 'plain', 'service' ].includes( style );

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Cards" textDomain="cb-global4-2027">
			<SectionFields attributes={ attributes } setAttributes={ setAttributes } />
			<SelectControl label={ __( 'Card style', 'cb-global4-2027' ) } value={ style } options={ STYLES } onChange={ ( v ) => setAttributes( { style: v } ) } />
			<SelectControl
				label={ __( 'Columns', 'cb-global4-2027' ) }
				value={ String( columns ) }
				options={ [ '2', '3', '4' ].map( ( n ) => ( { label: n, value: n } ) ) }
				onChange={ ( v ) => setAttributes( { columns: Number( v ) } ) }
			/>
			{ [ 'light', 'dark', 'plain', 'service' ].includes( style ) && (
				<>
					<SelectControl
						label={ __( 'Text alignment', 'cb-global4-2027' ) }
						value={ align }
						options={ [ { label: 'Left', value: 'left' }, { label: 'Centre', value: 'center' } ] }
						onChange={ ( v ) => setAttributes( { align: v } ) }
					/>
					<SelectControl
						label={ __( 'Image shows as', 'cb-global4-2027' ) }
						value={ imageMode }
						options={ [ { label: 'Small icon', value: 'icon' }, { label: 'Photo across the top of the card', value: 'photo' } ] }
						onChange={ ( v ) => setAttributes( { imageMode: v } ) }
					/>
					<ToggleControl
						label={ __( 'Make the last card a dark highlight', 'cb-global4-2027' ) }
						checked={ !! lastDark }
						onChange={ ( v ) => setAttributes( { lastDark: v } ) }
					/>
				</>
			) }
			{ hasLinks && (
				<>
					<SelectControl
						label={ __( 'Card links', 'cb-global4-2027' ) }
						value={ linkMode }
						options={ [ { label: 'Whole card is the link', value: 'card' }, { label: 'Separate button', value: 'button' } ] }
						onChange={ ( v ) => setAttributes( { linkMode: v } ) }
					/>
					<TextControl
						label={ __( 'Default link label', 'cb-global4-2027' ) }
						help={ __( 'Used when a card has a link but no label. Empty: "Find out more" (service) or "Learn more".', 'cb-global4-2027' ) }
						value={ linkLabel || '' }
						onChange={ ( v ) => setAttributes( { linkLabel: v } ) }
					/>
				</>
			) }
			{ 'logo' === style && Number( columns ) >= 3 && (
				<ToggleControl
					label={ __( 'Feature the first badge (wide dark tile)', 'cb-global4-2027' ) }
					help={ __( 'The first row becomes a large tile across all but one column, showing its text.', 'cb-global4-2027' ) }
					checked={ !! featureFirst }
					onChange={ ( v ) => setAttributes( { featureFirst: v } ) }
				/>
			) }
			{ 'contact' === style && (
				<ToggleControl
					label={ __( 'Overlap the previous section (pull the cards up)', 'cb-global4-2027' ) }
					checked={ !! overlap }
					onChange={ ( v ) => setAttributes( { overlap: v } ) }
				/>
			) }
			<CardRows value={ cards } onChange={ ( rows ) => setAttributes( { cards: rows } ) } style={ style } />
			<TextControl label={ __( 'Section button label (optional)', 'cb-global4-2027' ) } value={ buttonLabel || '' } onChange={ ( v ) => setAttributes( { buttonLabel: v } ) } />
			<div className="cb-global4-2027-editor-field">
				<span className="cb-global4-2027-editor-field__label">{ __( 'Section button link', 'cb-global4-2027' ) }</span>
				<SiteUrlInput value={ buttonUrl || '' } onChange={ ( v ) => setAttributes( { buttonUrl: v } ) } />
			</div>
			<ToggleControl label={ __( 'Open section button in a new tab', 'cb-global4-2027' ) } checked={ !! buttonBlank } onChange={ ( v ) => setAttributes( { buttonBlank: v } ) } />
		</EditorBlockShell>
	);
}
