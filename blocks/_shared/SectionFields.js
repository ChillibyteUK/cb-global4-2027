import { __ } from '@wordpress/i18n';
import { SelectControl, TextControl, TextareaControl } from '@wordpress/components';

/**
 * The section chrome every block shares: tone, eyebrow, heading, intro.
 * block.json must declare the four matching attributes (copy them from
 * any existing block): tone (string, default "white"), eyebrow, heading, intro (strings).
 * render.php outputs them with cb_section_open() / cb_section_head().
 *
 * @param {Object}   props
 * @param {Object}   props.attributes
 * @param {Function} props.setAttributes
 * @param {boolean}  [props.noHead]  Hide eyebrow/heading/intro (blocks with their own).
 * @param {string[]} [props.tones]   Allowed tones; default white, grey, dark.
 */
export default function SectionFields( { attributes, setAttributes, noHead = false, tones = [ 'white', 'grey', 'dark' ] } ) {
	const labels = { white: 'White', grey: 'Grey band', dark: 'Dark band', match: 'Match previous section' };
	return (
		<>
			<SelectControl
				label={ __( 'Background', 'cb-global4-2027' ) }
				value={ attributes.tone || 'white' }
				options={ tones.map( ( t ) => ( { label: labels[ t ] || t, value: t } ) ) }
				onChange={ ( tone ) => setAttributes( { tone } ) }
			/>
			{ ! noHead && (
				<>
					<TextControl label={ __( 'Eyebrow', 'cb-global4-2027' ) } value={ attributes.eyebrow || '' } onChange={ ( eyebrow ) => setAttributes( { eyebrow } ) } />
					<TextControl label={ __( 'Heading', 'cb-global4-2027' ) } value={ attributes.heading || '' } onChange={ ( heading ) => setAttributes( { heading } ) } />
					<TextareaControl label={ __( 'Intro', 'cb-global4-2027' ) } value={ attributes.intro || '' } onChange={ ( intro ) => setAttributes( { intro } ) } />
				</>
			) }
		</>
	);
}
