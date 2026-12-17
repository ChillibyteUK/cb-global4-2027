import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import { TextControl } from '@wordpress/components';
import EditorBlockShell from '../../_shared/EditorBlockShell';
import SectionFields from '../../_shared/SectionFields';
import RepeaterField from '../../_shared/RepeaterField';
import SiteUrlInput from '../../_shared/SiteUrlInput';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { columns, rows, firstColumn, buttonLabel, buttonUrl } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-global4-2027-editor-block' } );

	// One text sub-field per column header; row cells are stored as c0, c1, ...
	const cellFields = ( columns || [] ).map( ( col, i ) => ( {
		name: `c${ i }`,
		label: col.label || `${ __( 'Column', 'cb-global4-2027' ) } ${ i + 1 }`,
		type: 'text',
	} ) );
	const emptyRow = { label: '' };
	( columns || [] ).forEach( ( col, i ) => {
		emptyRow[ `c${ i }` ] = '';
	} );

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Table" textDomain="cb-global4-2027">
			<SectionFields attributes={ attributes } setAttributes={ setAttributes } />
			<TextControl label={ __( 'Button label (optional)', 'cb-global4-2027' ) } value={ buttonLabel || '' } onChange={ ( value ) => setAttributes( { buttonLabel: value } ) } />
			<div className="cb-global4-2027-editor-field">
				<label className="cb-global4-2027-editor-field__label">{ __( 'Button link', 'cb-global4-2027' ) }</label>
				<SiteUrlInput value={ buttonUrl || '' } onChange={ ( value ) => setAttributes( { buttonUrl: value } ) } />
			</div>
			<TextControl
				label={ __( 'First column header', 'cb-global4-2027' ) }
				value={ firstColumn || '' }
				onChange={ ( value ) => setAttributes( { firstColumn: value } ) }
			/>
			<RepeaterField
				label={ __( 'Other column headers (in order)', 'cb-global4-2027' ) }
				value={ columns }
				onChange={ ( value ) => setAttributes( { columns: value } ) }
				fields={ [ { name: 'label', label: __( 'Header', 'cb-global4-2027' ), type: 'text' } ] }
				emptyRow={ { label: '' } }
			/>
			<RepeaterField
				label={ __( 'Rows', 'cb-global4-2027' ) }
				value={ rows }
				onChange={ ( value ) => setAttributes( { rows: value } ) }
				fields={ [ { name: 'label', label: firstColumn || __( 'Row label', 'cb-global4-2027' ), type: 'text' }, ...cellFields ] }
				emptyRow={ emptyRow }
			/>
			<p className="components-base-control__help">
				{ __( 'In a cell, type "yes" for a tick, "no" for a cross, or any text.', 'cb-global4-2027' ) }
			</p>
		</EditorBlockShell>
	);
}
