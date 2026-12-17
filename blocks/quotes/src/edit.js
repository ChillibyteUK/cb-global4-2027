import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import { SelectControl, TextControl, TextareaControl, ToggleControl } from '@wordpress/components';
import EditorBlockShell from '../../_shared/EditorBlockShell';
import SectionFields from '../../_shared/SectionFields';
import ImageField from '../../_shared/ImageField';
import SiteUrlInput from '../../_shared/SiteUrlInput';

const TD = 'cb-global4-2027';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { style, quote, name, role, showRating, ratingHeadline, ctaText, ctaUrl, ctaBlank } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-global4-2027-editor-block' } );
	const hasQuote = 'rating' !== style;

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title={ __( 'CB Quote / testimonial', TD ) } textDomain={ TD }>
			<SelectControl
				label={ __( 'Style', TD ) }
				value={ style }
				options={ [
					{ label: __( 'Panel (white card on the band)', TD ), value: 'panel' },
					{ label: __( 'Dark quote card beside text', TD ), value: 'dark-quote' },
					{ label: __( 'Rating only (no quote)', TD ), value: 'rating' },
				] }
				onChange={ ( value ) => setAttributes( { style: value, ...( 'rating' === value ? { showRating: true } : {} ) } ) }
			/>
			<SectionFields attributes={ attributes } setAttributes={ setAttributes } tones={ [ 'white', 'grey', 'dark', 'match' ] } />
			{ hasQuote && (
				<>
					<TextareaControl label={ __( 'Quote', TD ) } value={ quote } onChange={ ( value ) => setAttributes( { quote: value } ) } />
					<TextControl label={ __( 'Name', TD ) } value={ name } onChange={ ( value ) => setAttributes( { name: value } ) } />
					<TextControl label={ __( 'Role / company', TD ) } value={ role } onChange={ ( value ) => setAttributes( { role: value } ) } />
					<ImageField label={ __( 'Avatar (optional)', TD ) } attributes={ attributes } setAttributes={ setAttributes } />
				</>
			) }
			{ 'rating' !== style && (
				<ToggleControl
					label={ __( 'Show review rating panel', TD ) }
					help={ __( 'Score, review count and link come from Site-Wide Settings.', TD ) }
					checked={ !! showRating }
					onChange={ ( value ) => setAttributes( { showRating: value } ) }
				/>
			) }
			{ ( showRating || 'rating' === style ) && (
				<TextControl label={ __( 'Rating headline', TD ) } value={ ratingHeadline } onChange={ ( value ) => setAttributes( { ratingHeadline: value } ) } />
			) }
			{ 'dark-quote' === style && (
				<>
					<TextControl label={ __( 'Button text', TD ) } value={ ctaText } onChange={ ( value ) => setAttributes( { ctaText: value } ) } />
					<div className="cb-global4-2027-editor-field">
						<label className="cb-global4-2027-editor-field__label">{ __( 'Button URL', TD ) }</label>
						<SiteUrlInput value={ ctaUrl || '' } onChange={ ( value ) => setAttributes( { ctaUrl: value } ) } />
					</div>
					<ToggleControl label={ __( 'Open button in a new tab', TD ) } checked={ !! ctaBlank } onChange={ ( value ) => setAttributes( { ctaBlank: value } ) } />
				</>
			) }
		</EditorBlockShell>
	);
}
