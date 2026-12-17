import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import EditorBlockShell from '../../_shared/EditorBlockShell';
import SectionFields from '../../_shared/SectionFields';
import RepeaterField from '../../_shared/RepeaterField';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const blockProps = useBlockProps( { className: 'container cb-global4-2027-editor-block' } );

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Tabs" textDomain="cb-global4-2027">
			<SectionFields attributes={ attributes } setAttributes={ setAttributes } />
			<RepeaterField
				label={ __( 'Tabs', 'cb-global4-2027' ) }
				value={ attributes.items }
				onChange={ ( rows ) => setAttributes( { items: rows } ) }
				layout="column"
				fields={ [
					{ name: 'title', label: __( 'Tab title', 'cb-global4-2027' ), type: 'text' },
					{
						name: 'content',
						label: __( 'Content', 'cb-global4-2027' ),
						type: 'textarea',
						help: __( 'Plain text or simple HTML (links, bold, lists).', 'cb-global4-2027' ),
					},
					{ name: 'image', label: __( 'Image (optional)', 'cb-global4-2027' ), type: 'image' },
				] }
				emptyRow={ { title: '', content: '', image: 0, imageUrl: '' } }
			/>
		</EditorBlockShell>
	);
}
