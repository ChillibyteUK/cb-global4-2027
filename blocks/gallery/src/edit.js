import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import { SelectControl } from '@wordpress/components';
import EditorBlockShell from '../../_shared/EditorBlockShell';
import SectionFields from '../../_shared/SectionFields';
import RepeaterField from '../../_shared/RepeaterField';

const TD = 'cb-global4-2027';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { layout, columns, items } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-global4-2027-editor-block' } );

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title={ __( 'CB Gallery', TD ) } textDomain={ TD }>
			<SectionFields attributes={ attributes } setAttributes={ setAttributes } tones={ [ 'white', 'grey', 'dark', 'match' ] } />
			<SelectControl
				label={ __( 'Layout', TD ) }
				value={ layout }
				options={ [
					{ label: __( 'Even grid', TD ), value: 'grid' },
					{ label: __( 'Mosaic (varied tile sizes)', TD ), value: 'mosaic' },
				] }
				onChange={ ( value ) => setAttributes( { layout: value } ) }
			/>
			{ 'grid' === layout && (
				<SelectControl
					label={ __( 'Columns', TD ) }
					value={ columns }
					options={ [ '2', '3', '4' ].map( ( n ) => ( { label: n, value: n } ) ) }
					onChange={ ( value ) => setAttributes( { columns: value } ) }
				/>
			) }
			<RepeaterField
				label={ __( 'Images', TD ) }
				value={ items }
				onChange={ ( rows ) => setAttributes( { items: rows } ) }
				emptyRow={ { image: 0, imageUrl: '', caption: '' } }
				fields={ [
					{ name: 'image', label: __( 'Image', TD ), type: 'image' },
					{ name: 'caption', label: __( 'Caption (optional)', TD ), type: 'text' },
				] }
			/>
		</EditorBlockShell>
	);
}
