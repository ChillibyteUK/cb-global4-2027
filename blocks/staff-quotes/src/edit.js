import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import EditorBlockShell from '../../_shared/EditorBlockShell';
import SectionFields from '../../_shared/SectionFields';
import RepeaterField from '../../_shared/RepeaterField';

const TD = 'cb-global4-2027';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { quotes, photos } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-global4-2027-editor-block' } );

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title={ __( 'CB Staff testimonials', TD ) } textDomain={ TD }>
			<SectionFields attributes={ attributes } setAttributes={ setAttributes } tones={ [ 'grey', 'white', 'dark', 'match' ] } />
			<RepeaterField
				label={ __( 'Quotes (first is the light tile, second the dark tile)', TD ) }
				layout="column"
				value={ quotes }
				onChange={ ( rows ) => setAttributes( { quotes: rows.slice( 0, 2 ) } ) }
				emptyRow={ { quote: '', name: '', role: '', image: 0, imageUrl: '' } }
				fields={ [
					{ name: 'quote', label: __( 'Quote', TD ), type: 'textarea' },
					{ name: 'name', label: __( 'Name', TD ), type: 'text' },
					{ name: 'role', label: __( 'Role', TD ), type: 'text' },
					{ name: 'image', label: __( 'Photo (optional)', TD ), type: 'image' },
				] }
			/>
			<RepeaterField
				label={ __( 'Mosaic photos (six used)', TD ) }
				value={ photos }
				onChange={ ( rows ) => setAttributes( { photos: rows.slice( 0, 6 ) } ) }
				emptyRow={ { image: 0, imageUrl: '' } }
				fields={ [ { name: 'image', label: __( 'Image', TD ), type: 'image' } ] }
			/>
		</EditorBlockShell>
	);
}
