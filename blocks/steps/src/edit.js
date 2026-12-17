import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import { SelectControl, TextControl } from '@wordpress/components';
import EditorBlockShell from '../../_shared/EditorBlockShell';
import SectionFields from '../../_shared/SectionFields';
import RepeaterField from '../../_shared/RepeaterField';
import SiteUrlInput from '../../_shared/SiteUrlInput';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { style, steps, buttonLabel, buttonUrl, note } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-global4-2027-editor-block' } );

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Steps" textDomain="cb-global4-2027">
			<SectionFields attributes={ attributes } setAttributes={ setAttributes } />
			<SelectControl
				label={ __( 'Layout', 'cb-global4-2027' ) }
				value={ style }
				options={ [
					{ label: __( 'Row - numbered circles joined by a line (3 to 4 steps)', 'cb-global4-2027' ), value: 'row' },
					{ label: __( 'List - intro on the left, numbered list on the right', 'cb-global4-2027' ), value: 'list' },
				] }
				onChange={ ( v ) => setAttributes( { style: v } ) }
			/>
			<RepeaterField
				label={ __( 'Steps (numbered automatically)', 'cb-global4-2027' ) }
				value={ steps }
				onChange={ ( rows ) => setAttributes( { steps: rows } ) }
				layout="column"
				fields={ [
					{ name: 'title', label: __( 'Title', 'cb-global4-2027' ), type: 'text' },
					{ name: 'text', label: __( 'Text', 'cb-global4-2027' ), type: 'textarea', help: __( 'Plain text or simple HTML.', 'cb-global4-2027' ) },
				] }
				emptyRow={ { title: '', text: '' } }
			/>
			{ 'list' === style && (
				<>
					<TextControl label={ __( 'Button label (optional)', 'cb-global4-2027' ) } value={ buttonLabel || '' } onChange={ ( v ) => setAttributes( { buttonLabel: v } ) } />
					<div className="cb-global4-2027-editor-field">
						<span className="cb-global4-2027-editor-field__label">{ __( 'Button link', 'cb-global4-2027' ) }</span>
						<SiteUrlInput value={ buttonUrl || '' } onChange={ ( v ) => setAttributes( { buttonUrl: v } ) } />
					</div>
					<TextControl label={ __( 'Small note under the button (optional)', 'cb-global4-2027' ) } value={ note || '' } onChange={ ( v ) => setAttributes( { note: v } ) } />
				</>
			) }
		</EditorBlockShell>
	);
}
