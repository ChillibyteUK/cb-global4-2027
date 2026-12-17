import { __ } from '@wordpress/i18n';
import { useBlockProps, useInnerBlocksProps } from '@wordpress/block-editor';
import { SelectControl, TextControl, TextareaControl, ToggleControl, RangeControl } from '@wordpress/components';
import EditorBlockShell from '../../_shared/EditorBlockShell';
import ImageField from '../../_shared/ImageField';
import SiteUrlInput from '../../_shared/SiteUrlInput';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { layout, breadcrumb, eyebrow, heading, lead, primaryLabel, primaryUrl, primaryBlank, secondaryLabel, secondaryUrl, secondaryBlank, bgImage, overlay, formShortcode } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-global4-2027-editor-block' } );
	const innerBlocksProps = useInnerBlocksProps(
		{ className: 'cb-global4-2027-editor-field__control cb-global4-2027-inner-content' },
		{
			allowedBlocks: [ 'core/paragraph', 'core/list', 'core/heading', 'core/shortcode', 'core/html', 'core/image' ],
			templateLock: false,
		}
	);
	const link = ( label, url, blank, key ) => (
		<div className="cb-global4-2027-editor-field">
			<TextControl label={ label } value={ attributes[ key + 'Label' ] || '' } onChange={ ( v ) => setAttributes( { [ key + 'Label' ]: v } ) } />
			<span className="cb-global4-2027-editor-field__label">{ __( 'Link', 'cb-global4-2027' ) }</span>
			<SiteUrlInput value={ attributes[ key + 'Url' ] || '' } onChange={ ( v ) => setAttributes( { [ key + 'Url' ]: v } ) } />
			<ToggleControl label={ __( 'Open in new tab', 'cb-global4-2027' ) } checked={ !! attributes[ key + 'Blank' ] } onChange={ ( v ) => setAttributes( { [ key + 'Blank' ]: v } ) } />
		</div>
	);
	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Hero" textDomain="cb-global4-2027">
			<SelectControl
				label={ __( 'Layout', 'cb-global4-2027' ) }
				value={ layout }
				options={ [
					{ label: __( 'Page header', 'cb-global4-2027' ), value: 'page' },
					{ label: __( 'Home (animated background, side visual)', 'cb-global4-2027' ), value: 'home' },
					{ label: __( 'Form (lead magnet)', 'cb-global4-2027' ), value: 'form' },
				] }
				onChange={ ( v ) => setAttributes( { layout: v } ) }
			/>
			<ToggleControl label={ __( 'Show breadcrumb above the heading', 'cb-global4-2027' ) } checked={ breadcrumb } onChange={ ( v ) => setAttributes( { breadcrumb: v } ) } />
			<TextControl label={ __( 'Eyebrow', 'cb-global4-2027' ) } value={ eyebrow } onChange={ ( v ) => setAttributes( { eyebrow: v } ) } />
			<TextControl label={ __( 'Heading (h1)', 'cb-global4-2027' ) } help={ __( 'Basic inline HTML such as <span> and <br> is allowed.', 'cb-global4-2027' ) } value={ heading } onChange={ ( v ) => setAttributes( { heading: v } ) } />
			<TextareaControl label={ __( 'Lead', 'cb-global4-2027' ) } help={ __( 'Blank line starts a new paragraph.', 'cb-global4-2027' ) } value={ lead } onChange={ ( v ) => setAttributes( { lead: v } ) } />
			{ link( __( 'Primary button label', 'cb-global4-2027' ), primaryUrl, primaryBlank, 'primary' ) }
			{ link( __( 'Secondary button label', 'cb-global4-2027' ), secondaryUrl, secondaryBlank, 'secondary' ) }
			<ImageField label={ __( 'Background image', 'cb-global4-2027' ) } attributes={ attributes } setAttributes={ setAttributes } idAttr="bgImage" />
			{ !! bgImage && <RangeControl label={ __( 'Overlay strength (%)', 'cb-global4-2027' ) } value={ overlay } min={ 0 } max={ 95 } onChange={ ( v ) => setAttributes( { overlay: v } ) } /> }
			{ 'form' !== layout && <ImageField label={ __( 'Side image', 'cb-global4-2027' ) } attributes={ attributes } setAttributes={ setAttributes } idAttr="sideImage" /> }
			{ 'form' === layout && (
				<>
					<TextControl label={ __( 'Form shortcode', 'cb-global4-2027' ) } help={ __( 'e.g. [gravityform id="3" title="false"]. Shown on the right. Inner blocks below are shown above it.', 'cb-global4-2027' ) } value={ formShortcode } onChange={ ( v ) => setAttributes( { formShortcode: v } ) } />
					<div>
						<span className="cb-global4-2027-editor-field__label">{ __( 'Right-hand content (optional)', 'cb-global4-2027' ) }</span>
						<div { ...innerBlocksProps } />
					</div>
				</>
			) }
		</EditorBlockShell>
	);
}
