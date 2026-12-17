import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import { TextControl } from '@wordpress/components';
import EditorBlockShell from '../../_shared/EditorBlockShell';
import RepeaterField from '../../_shared/RepeaterField';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { label, items } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-global4-2027-editor-block' } );
	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Sub-navigation pills" textDomain="cb-global4-2027">
			<TextControl label={ __( 'Label (e.g. Managed IT)', 'cb-global4-2027' ) } value={ label } onChange={ ( v ) => setAttributes( { label: v } ) } />
			<RepeaterField
				label={ __( 'Pills', 'cb-global4-2027' ) }
				value={ items }
				onChange={ ( rows ) => setAttributes( { items: rows } ) }
				fields={ [
					{ name: 'label', label: __( 'Label', 'cb-global4-2027' ), type: 'text' },
					{ name: 'url', label: __( 'Link', 'cb-global4-2027' ), type: 'link' },
				] }
				emptyRow={ { label: '', url: '' } }
			/>
			<p>{ __( 'The pill matching the current page is marked automatically.', 'cb-global4-2027' ) }</p>
		</EditorBlockShell>
	);
}
