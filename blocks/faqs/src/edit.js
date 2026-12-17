import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import { TextControl, ToggleControl } from '@wordpress/components';
import EditorBlockShell from '../../_shared/EditorBlockShell';
import SectionFields from '../../_shared/SectionFields';
import RepeaterField from '../../_shared/RepeaterField';
import SiteUrlInput from '../../_shared/SiteUrlInput';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { items, showPhone, openFirst, buttonLabel, buttonUrl } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-global4-2027-editor-block' } );

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB FAQs" textDomain="cb-global4-2027">
			<SectionFields attributes={ attributes } setAttributes={ setAttributes } />
			<ToggleControl
				label={ __( "Add \"Can't find your answer? Call us\" line (phone from Site-Wide Settings)", 'cb-global4-2027' ) }
				checked={ !! showPhone }
				onChange={ ( value ) => setAttributes( { showPhone: value } ) }
			/>
			<ToggleControl
				label={ __( 'Open the first question by default', 'cb-global4-2027' ) }
				checked={ !! openFirst }
				onChange={ ( value ) => setAttributes( { openFirst: value } ) }
			/>
			<RepeaterField
				label={ __( 'Questions', 'cb-global4-2027' ) }
				value={ items }
				onChange={ ( rows ) => setAttributes( { items: rows } ) }
				layout="column"
				fields={ [
					{ name: 'question', label: __( 'Question', 'cb-global4-2027' ), type: 'text' },
					{
						name: 'answer',
						label: __( 'Answer', 'cb-global4-2027' ),
						type: 'textarea',
						help: __( 'Plain text or simple HTML (links, bold, lists).', 'cb-global4-2027' ),
					},
				] }
				emptyRow={ { question: '', answer: '' } }
			/>
			<TextControl label={ __( 'Button label (optional)', 'cb-global4-2027' ) } value={ buttonLabel || '' } onChange={ ( value ) => setAttributes( { buttonLabel: value } ) } />
			<div className="cb-global4-2027-editor-field">
				<label className="cb-global4-2027-editor-field__label">{ __( 'Button link', 'cb-global4-2027' ) }</label>
				<SiteUrlInput value={ buttonUrl || '' } onChange={ ( value ) => setAttributes( { buttonUrl: value } ) } />
			</div>
		</EditorBlockShell>
	);
}
