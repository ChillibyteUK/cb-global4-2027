import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import { SelectControl, ToggleControl } from '@wordpress/components';
import EditorBlockShell from '../../_shared/EditorBlockShell';
import SectionFields from '../../_shared/SectionFields';
import RepeaterField from '../../_shared/RepeaterField';

const TD = 'cb-global4-2027';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { style, columns, align, mono, logos } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-global4-2027-editor-block' } );

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title={ __( 'CB Logos', TD ) } textDomain={ TD }>
			<SelectControl
				label={ __( 'Style', TD ) }
				value={ style }
				options={ [
					{ label: __( 'Row (trusted-by strip with a label)', TD ), value: 'row' },
					{ label: __( 'Grid', TD ), value: 'grid' },
					{ label: __( 'Marquee (scrolling)', TD ), value: 'marquee' },
				] }
				onChange={ ( value ) => setAttributes( { style: value, ...( 'row' === value || 'marquee' === value ? { tone: 'dark' } : {} ) } ) }
			/>
			<SectionFields attributes={ attributes } setAttributes={ setAttributes } tones={ [ 'white', 'grey', 'dark', 'match' ] } />
			<p>{ __( 'In the Row and Marquee styles the Heading is shown as a small label, not a heading.', TD ) }</p>
			{ 'grid' === style && (
				<>
					<SelectControl
						label={ __( 'Columns', TD ) }
						value={ columns }
						options={ [ '3', '4', '5', '6' ].map( ( n ) => ( { label: n, value: n } ) ) }
						onChange={ ( value ) => setAttributes( { columns: value } ) }
					/>
					<SelectControl
						label={ __( 'Alignment', TD ) }
						value={ align }
						options={ [
							{ label: __( 'Centre', TD ), value: 'center' },
							{ label: __( 'Left', TD ), value: 'left' },
						] }
						onChange={ ( value ) => setAttributes( { align: value } ) }
					/>
				</>
			) }
			<ToggleControl
				label={ __( 'Show logos in one colour (white on dark, grey on light)', TD ) }
				checked={ !! mono }
				onChange={ ( value ) => setAttributes( { mono: value } ) }
			/>
			<RepeaterField
				label={ __( 'Logos', TD ) }
				value={ logos }
				onChange={ ( rows ) => setAttributes( { logos: rows } ) }
				emptyRow={ { image: 0, imageUrl: '', name: '', link: '', linkText: '' } }
				fields={ [
					{ name: 'image', label: __( 'Logo', TD ), type: 'image' },
					{ name: 'name', label: __( 'Name (alt text)', TD ), type: 'text' },
					{ name: 'link', label: __( 'Link (optional)', TD ), type: 'link' },
				] }
			/>
		</EditorBlockShell>
	);
}
