import { __ } from '@wordpress/i18n';
import { useBlockProps, useInnerBlocksProps } from '@wordpress/block-editor';
import { SelectControl, ToggleControl, TextControl } from '@wordpress/components';
import EditorBlockShell from '../../_shared/EditorBlockShell';
import SectionFields from '../../_shared/SectionFields';
import ImageField from '../../_shared/ImageField';
import RepeaterField from '../../_shared/RepeaterField';

const TD = 'cb-global4-2027';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { layout, imageSide, split, imageStyle, blend, points, buttons, finePrint } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-global4-2027-editor-block' } );
	const innerBlocksProps = useInnerBlocksProps(
		{ className: 'cb-global4-2027-editor-field__control cb-global4-2027-inner-content' },
		{
			allowedBlocks: [ 'core/paragraph', 'core/list', 'core/heading', 'core/spacer' ],
			template: [ [ 'core/paragraph' ] ],
			templateLock: false,
		}
	);

	const showImage = 'text-points' !== layout;
	const showPoints = 'text-image' !== layout;

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title={ __( 'CB Split', TD ) } textDomain={ TD }>
			<SectionFields attributes={ attributes } setAttributes={ setAttributes } tones={ [ 'white', 'grey', 'dark', 'match' ] } />
			<SelectControl
				label={ __( 'Layout', TD ) }
				value={ layout }
				options={ [
					{ label: __( 'Text + image', TD ), value: 'text-image' },
					{ label: __( 'Text + points (icon rows on the other side)', TD ), value: 'text-points' },
					{ label: __( 'Feature grid + portrait image', TD ), value: 'feature-grid' },
				] }
				onChange={ ( value ) => setAttributes( { layout: value, ...( 'feature-grid' === value ? { imageStyle: 'portrait' } : {} ) } ) }
			/>
			<SelectControl
				label={ 'text-points' === layout ? __( 'Points side', TD ) : __( 'Image side', TD ) }
				value={ imageSide }
				options={ [
					{ label: __( 'Right', TD ), value: 'right' },
					{ label: __( 'Left', TD ), value: 'left' },
				] }
				onChange={ ( value ) => setAttributes( { imageSide: value } ) }
			/>
			<SelectControl
				label={ __( 'Column split (text / other side)', TD ) }
				value={ split }
				options={ [
					{ label: '50 / 50', value: '50-50' },
					{ label: '60 / 40', value: '60-40' },
					{ label: '40 / 60', value: '40-60' },
				] }
				onChange={ ( value ) => setAttributes( { split: value } ) }
			/>
			<ImageField label={ __( 'Logo above heading (optional)', TD ) } attributes={ attributes } setAttributes={ setAttributes } idAttr="logo" />
			<div className="cb-global4-2027-editor-field">
				<span className="cb-global4-2027-editor-field__label">{ __( 'Body copy', TD ) }</span>
				<div { ...innerBlocksProps } />
				<p className="cb-global4-2027-editor-field__help">{ __( 'Use the list block\'s "Ticks" style for a tick list.', TD ) }</p>
			</div>
			{ showImage && (
				<>
					<ImageField label={ __( 'Image', TD ) } attributes={ attributes } setAttributes={ setAttributes } />
					<SelectControl
						label={ __( 'Image treatment', TD ) }
						value={ imageStyle }
						options={ [
							{ label: __( 'Photo, 3:2 crop', TD ), value: 'photo' },
							{ label: __( 'Photo, 16:9 crop', TD ), value: 'wide' },
							{ label: __( 'Photo, original shape', TD ), value: 'native' },
							{ label: __( 'Portrait 4:5', TD ), value: 'portrait' },
							{ label: __( 'On grey panel (product / screenshot)', TD ), value: 'panel' },
						] }
						onChange={ ( value ) => setAttributes( { imageStyle: value } ) }
					/>
					{ 'panel' === imageStyle && (
						<ToggleControl
							label={ __( 'Blend image into panel (multiply; hides a white background)', TD ) }
							checked={ !! blend }
							onChange={ ( value ) => setAttributes( { blend: value } ) }
						/>
					) }
					<ImageField label={ __( 'Overlay logo on image (optional)', TD ) } attributes={ attributes } setAttributes={ setAttributes } idAttr="overlayLogo" />
				</>
			) }
			{ showPoints && (
				<RepeaterField
					label={ __( 'Points', TD ) }
					layout="column"
					value={ points }
					onChange={ ( rows ) => setAttributes( { points: rows } ) }
					emptyRow={ { title: '', text: '', icon: '' } }
					fields={ [
						{ name: 'title', label: __( 'Title', TD ), type: 'text' },
						{ name: 'text', label: __( 'Text', TD ), type: 'textarea' },
						{ name: 'icon', label: __( 'Icon (optional)', TD ), type: 'text', help: __( 'Slug of a file in img/icons, e.g. shield-check, phone, lock.', TD ) },
					] }
				/>
			) }
			<RepeaterField
				label={ __( 'Buttons (first is the main button)', TD ) }
				layout="column"
				value={ buttons }
				onChange={ ( rows ) => setAttributes( { buttons: rows } ) }
				emptyRow={ { link: '', linkText: '', linkTarget: false } }
				fields={ [ { name: 'link', label: __( 'Button', TD ), type: 'link', linkTarget: true } ] }
			/>
			<TextControl label={ __( 'Fine print under the buttons', TD ) } value={ finePrint } onChange={ ( value ) => setAttributes( { finePrint: value } ) } />
		</EditorBlockShell>
	);
}
