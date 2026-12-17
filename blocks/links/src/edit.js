import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import { SelectControl, TextControl } from '@wordpress/components';
import EditorBlockShell from '../../_shared/EditorBlockShell';
import SectionFields from '../../_shared/SectionFields';
import RepeaterField from '../../_shared/RepeaterField';
import SiteUrlInput from '../../_shared/SiteUrlInput';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { style, columns, items, trailingLabel, trailingUrl } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-global4-2027-editor-block' } );
	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Link grid" textDomain="cb-global4-2027">
			<SectionFields attributes={ attributes } setAttributes={ setAttributes } tones={ [ 'white', 'grey', 'dark', 'match' ] } />
			<SelectControl
				label={ __( 'Style', 'cb-global4-2027' ) }
				value={ style }
				options={ [
					{ label: __( 'Tiles (label + arrow)', 'cb-global4-2027' ), value: 'tiles' },
					{ label: __( 'Chips (compact outlined)', 'cb-global4-2027' ), value: 'chips' },
					{ label: __( 'Pills', 'cb-global4-2027' ), value: 'pills' },
				] }
				onChange={ ( v ) => setAttributes( { style: v } ) }
			/>
			<SelectControl
				label={ __( 'Columns (desktop)', 'cb-global4-2027' ) }
				value={ String( columns ) }
				options={ [ '2', '3', '4' ].map( ( n ) => ( { label: n, value: n } ) ) }
				onChange={ ( v ) => setAttributes( { columns: parseInt( v, 10 ) } ) }
			/>
			<RepeaterField
				label={ __( 'Links', 'cb-global4-2027' ) }
				value={ items }
				onChange={ ( rows ) => setAttributes( { items: rows } ) }
				fields={ [
					{ name: 'label', label: __( 'Label', 'cb-global4-2027' ), type: 'text' },
					{ name: 'url', label: __( 'Link', 'cb-global4-2027' ), type: 'link' },
				] }
				emptyRow={ { label: '', url: '' } }
			/>
			<div className="cb-global4-2027-editor-field">
				<TextControl label={ __( 'Trailing outline tile label (optional, e.g. "All industries")', 'cb-global4-2027' ) } value={ trailingLabel } onChange={ ( v ) => setAttributes( { trailingLabel: v } ) } />
				<span className="cb-global4-2027-editor-field__label">{ __( 'Trailing tile link', 'cb-global4-2027' ) }</span>
				<SiteUrlInput value={ trailingUrl } onChange={ ( v ) => setAttributes( { trailingUrl: v } ) } />
			</div>
		</EditorBlockShell>
	);
}
