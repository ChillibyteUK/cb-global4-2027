import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import { SelectControl, TextControl, TextareaControl, ToggleControl } from '@wordpress/components';
import EditorBlockShell from '../../_shared/EditorBlockShell';
import SiteUrlInput from '../../_shared/SiteUrlInput';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { variant, eyebrow, heading, text, buttonLabel, buttonUrl, buttonBlank, showPhone, phone, note } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-global4-2027-editor-block' } );
	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Call to action" textDomain="cb-global4-2027">
			<SelectControl
				label={ __( 'Style', 'cb-global4-2027' ) }
				value={ variant }
				options={ [
					{ label: __( 'Panel (inset navy panel)', 'cb-global4-2027' ), value: 'panel' },
					{ label: __( 'Band (full-width inset band)', 'cb-global4-2027' ), value: 'band' },
				] }
				onChange={ ( v ) => setAttributes( { variant: v } ) }
			/>
			<TextControl label={ __( 'Eyebrow', 'cb-global4-2027' ) } value={ eyebrow } onChange={ ( v ) => setAttributes( { eyebrow: v } ) } />
			<TextControl label={ __( 'Heading', 'cb-global4-2027' ) } value={ heading } onChange={ ( v ) => setAttributes( { heading: v } ) } />
			<TextareaControl label={ __( 'Text', 'cb-global4-2027' ) } value={ text } onChange={ ( v ) => setAttributes( { text: v } ) } />
			<TextControl label={ __( 'Button label', 'cb-global4-2027' ) } value={ buttonLabel } onChange={ ( v ) => setAttributes( { buttonLabel: v } ) } />
			<div className="cb-global4-2027-editor-field">
				<span className="cb-global4-2027-editor-field__label">{ __( 'Button link', 'cb-global4-2027' ) }</span>
				<SiteUrlInput value={ buttonUrl } onChange={ ( v ) => setAttributes( { buttonUrl: v } ) } />
				<ToggleControl label={ __( 'Open in new tab', 'cb-global4-2027' ) } checked={ buttonBlank } onChange={ ( v ) => setAttributes( { buttonBlank: v } ) } />
			</div>
			<ToggleControl label={ __( 'Show phone line ("Or call us on ...")', 'cb-global4-2027' ) } checked={ showPhone } onChange={ ( v ) => setAttributes( { showPhone: v } ) } />
			{ showPhone && <TextControl label={ __( 'Phone number', 'cb-global4-2027' ) } help={ __( 'Leave blank to use the number in Site-Wide Settings.', 'cb-global4-2027' ) } value={ phone } onChange={ ( v ) => setAttributes( { phone: v } ) } /> }
			<TextControl label={ __( 'Reassurance line', 'cb-global4-2027' ) } help={ __( 'Small print under the button, e.g. "No obligation."', 'cb-global4-2027' ) } value={ note } onChange={ ( v ) => setAttributes( { note: v } ) } />
		</EditorBlockShell>
	);
}
