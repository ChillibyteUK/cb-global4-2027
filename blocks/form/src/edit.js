import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import { SelectControl, TextControl, TextareaControl, ToggleControl } from '@wordpress/components';
import EditorBlockShell from '../../_shared/EditorBlockShell';
import SectionFields from '../../_shared/SectionFields';
import { useEffect, useState } from '@wordpress/element';
import apiFetch from '@wordpress/api-fetch';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { layout, formId, cardTitle, showContact, contactTitle, contactText } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-global4-2027-editor-block' } );
	const split = 'card' !== layout;
	const [ forms, setForms ] = useState( null );
	useEffect( () => {
		apiFetch( { path: '/cb-global4-2027/v1/forms' } ).then( setForms ).catch( () => setForms( [] ) );
	}, [] );

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Form" textDomain="cb-global4-2027">
			<SelectControl
				label={ __( 'Layout', 'cb-global4-2027' ) }
				value={ layout || 'split' }
				options={ [
					{ label: __( 'Split: text left, form card right', 'cb-global4-2027' ), value: 'split' },
					{ label: __( 'Card: form card only, centred', 'cb-global4-2027' ), value: 'card' },
				] }
				onChange={ ( value ) => setAttributes( { layout: value } ) }
			/>
			<SectionFields attributes={ attributes } setAttributes={ setAttributes } />
			<SelectControl
				label={ __( 'Contact Form 7 form', 'cb-global4-2027' ) }
				value={ formId || 0 }
				options={ [
					{ label: null === forms ? __( 'Loading forms…', 'cb-global4-2027' ) : __( '— Select a form —', 'cb-global4-2027' ), value: 0 },
					...( forms || [] ).map( ( f ) => ( { label: f.title, value: f.id } ) ),
					...( formId && forms && ! forms.some( ( f ) => f.id === formId ) ? [ { label: `#${ formId }`, value: formId } ] : [] ),
				] }
				onChange={ ( id ) => setAttributes( { formId: Number( id ) } ) }
			/>
			<TextControl label={ __( 'Title inside the form card (optional)', 'cb-global4-2027' ) } value={ cardTitle || '' } onChange={ ( value ) => setAttributes( { cardTitle: value } ) } />
			{ split && (
				<>
					<ToggleControl
						label={ __( 'Show "contact us instead" call/email buttons (from Site-Wide Settings)', 'cb-global4-2027' ) }
						checked={ !! showContact }
						onChange={ ( value ) => setAttributes( { showContact: value } ) }
					/>
					{ showContact && (
						<>
							<TextControl label={ __( 'Contact title', 'cb-global4-2027' ) } value={ contactTitle || '' } help={ __( 'Optional heading above the call / email buttons.', 'cb-global4-2027' ) } onChange={ ( value ) => setAttributes( { contactTitle: value } ) } />
							<TextareaControl label={ __( 'Contact text', 'cb-global4-2027' ) } value={ contactText || '' } onChange={ ( value ) => setAttributes( { contactText: value } ) } />
						</>
					) }
				</>
			) }
		</EditorBlockShell>
	);
}
