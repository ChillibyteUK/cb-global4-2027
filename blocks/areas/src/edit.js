import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import { TextControl, TextareaControl } from '@wordpress/components';
import EditorBlockShell from '../../_shared/EditorBlockShell';
import SectionFields from '../../_shared/SectionFields';
import RepeaterField from '../../_shared/RepeaterField';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { officeLabel, officeTitle, officeText, locations } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-global4-2027-editor-block' } );
	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Areas we cover" textDomain="cb-global4-2027">
			<SectionFields attributes={ attributes } setAttributes={ setAttributes } tones={ [ 'white', 'grey', 'dark', 'match' ] } />
			<TextControl label={ __( 'Head office label', 'cb-global4-2027' ) } value={ officeLabel } onChange={ ( v ) => setAttributes( { officeLabel: v } ) } />
			<TextControl label={ __( 'Head office title (leave empty to hide the card)', 'cb-global4-2027' ) } value={ officeTitle } onChange={ ( v ) => setAttributes( { officeTitle: v } ) } />
			<TextareaControl label={ __( 'Head office description', 'cb-global4-2027' ) } value={ officeText } onChange={ ( v ) => setAttributes( { officeText: v } ) } />
			<RepeaterField
				label={ __( 'Locations', 'cb-global4-2027' ) }
				value={ locations }
				onChange={ ( rows ) => setAttributes( { locations: rows } ) }
				fields={ [
					{ name: 'label', label: __( 'Town / city', 'cb-global4-2027' ), type: 'text' },
					{ name: 'region', label: __( 'County / region', 'cb-global4-2027' ), type: 'text' },
					{ name: 'url', label: __( 'Page', 'cb-global4-2027' ), type: 'link' },
				] }
				emptyRow={ { label: '', region: '', url: '' } }
			/>
		</EditorBlockShell>
	);
}
