import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import EditorBlockShell from '../../_shared/EditorBlockShell';
import SectionFields from '../../_shared/SectionFields';
import RepeaterField from '../../_shared/RepeaterField';

const TD = 'cb-global4-2027';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { items } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-global4-2027-editor-block' } );

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title={ __( 'CB Bento gallery', TD ) } textDomain={ TD }>
			<SectionFields attributes={ attributes } setAttributes={ setAttributes } tones={ [ 'white', 'grey', 'dark', 'match' ] } />
			<RepeaterField
				label={ __( 'Photos (the first eight are used, in layout order: large, tall, tall, small, small, wide, small, small)', TD ) }
				value={ items }
				onChange={ ( rows ) => setAttributes( { items: rows.slice( 0, 8 ) } ) }
				emptyRow={ { image: 0, imageUrl: '', focus: 'center' } }
				fields={ [
					{ name: 'image', label: __( 'Image', TD ), type: 'image' },
					{
						name: 'focus',
						label: __( 'Focal point', TD ),
						type: 'radio',
						options: [
							{ label: __( 'Top', TD ), value: 'top' },
							{ label: __( 'Upper', TD ), value: 'upper' },
							{ label: __( 'Centre', TD ), value: 'center' },
							{ label: __( 'Lower', TD ), value: 'lower' },
							{ label: __( 'Bottom', TD ), value: 'bottom' },
						],
					},
				] }
			/>
		</EditorBlockShell>
	);
}
