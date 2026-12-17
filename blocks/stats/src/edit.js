import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import { SelectControl, TextControl, ToggleControl } from '@wordpress/components';
import EditorBlockShell from '../../_shared/EditorBlockShell';
import SectionFields from '../../_shared/SectionFields';
import RepeaterField from '../../_shared/RepeaterField';
import SiteUrlInput from '../../_shared/SiteUrlInput';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { style, columns, flip, countUp, items, buttonLabel, buttonUrl, button2Label, button2Url } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-global4-2027-editor-block' } );
	const fields = [
		{ name: 'figure', label: __( 'Figure', 'cb-global4-2027' ), type: 'text', help: __( 'e.g. 1998, 85, 9, 17,834.69. Numbers count up.', 'cb-global4-2027' ) },
		{ name: 'prefix', label: __( 'Prefix', 'cb-global4-2027' ), type: 'text', help: __( 'e.g. "Up to " or £', 'cb-global4-2027' ) },
		{ name: 'suffix', label: __( 'Suffix', 'cb-global4-2027' ), type: 'text', help: __( 'e.g. %, " mins", +', 'cb-global4-2027' ) },
		{ name: 'caption', label: __( 'Caption', 'cb-global4-2027' ), type: 'text' },
	];
	if ( 'cards' === style || 'split' === style ) {
		fields.push( { name: 'text', label: __( 'Text', 'cb-global4-2027' ), type: 'textarea' } );
	}
	if ( 'cards' === style ) {
		fields.push( { name: 'source', label: __( 'Source line (optional)', 'cb-global4-2027' ), type: 'text' } );
		fields.push( { name: 'icon', label: __( 'Icon slug (optional, for rows with no figure)', 'cb-global4-2027' ), type: 'text', help: __( 'A file name from img/icons without .svg, e.g. clock, trophy, star.', 'cb-global4-2027' ) } );
	}

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Stats" textDomain="cb-global4-2027">
			<SectionFields attributes={ attributes } setAttributes={ setAttributes } />
			<SelectControl
				label={ __( 'Layout', 'cb-global4-2027' ) }
				value={ style }
				options={ [
					{ label: __( 'Band - figures with an accent rule', 'cb-global4-2027' ), value: 'band' },
					{ label: __( 'Cards - dark stat cards with text and source', 'cb-global4-2027' ), value: 'cards' },
					{ label: __( 'Split - text on one side, big counters on the other', 'cb-global4-2027' ), value: 'split' },
				] }
				onChange={ ( v ) => setAttributes( { style: v } ) }
			/>
			{ 'split' !== style && (
				<SelectControl
					label={ __( 'Columns', 'cb-global4-2027' ) }
					value={ String( columns ) }
					options={ [ { label: 'Automatic', value: '0' }, { label: '2', value: '2' }, { label: '3', value: '3' }, { label: '4', value: '4' } ] }
					onChange={ ( v ) => setAttributes( { columns: Number( v ) } ) }
				/>
			) }
			{ 'split' === style && (
				<ToggleControl label={ __( 'Counters on the left, text on the right', 'cb-global4-2027' ) } checked={ !! flip } onChange={ ( v ) => setAttributes( { flip: v } ) } />
			) }
			<ToggleControl label={ __( 'Count up when scrolled into view (numeric figures only)', 'cb-global4-2027' ) } checked={ !! countUp } onChange={ ( v ) => setAttributes( { countUp: v } ) } />
			<RepeaterField
				label={ __( 'Stats', 'cb-global4-2027' ) }
				value={ items }
				onChange={ ( rows ) => setAttributes( { items: rows } ) }
				layout="column"
				fields={ fields }
				emptyRow={ { figure: '', prefix: '', suffix: '', caption: '', text: '', source: '', icon: '' } }
			/>
			{ 'split' === style && (
				<>
					<TextControl label={ __( 'Button 1 label (optional)', 'cb-global4-2027' ) } value={ buttonLabel || '' } onChange={ ( v ) => setAttributes( { buttonLabel: v } ) } />
					<div className="cb-global4-2027-editor-field">
						<span className="cb-global4-2027-editor-field__label">{ __( 'Button 1 link', 'cb-global4-2027' ) }</span>
						<SiteUrlInput value={ buttonUrl || '' } onChange={ ( v ) => setAttributes( { buttonUrl: v } ) } />
					</div>
					<TextControl label={ __( 'Button 2 label (optional)', 'cb-global4-2027' ) } value={ button2Label || '' } onChange={ ( v ) => setAttributes( { button2Label: v } ) } />
					<div className="cb-global4-2027-editor-field">
						<span className="cb-global4-2027-editor-field__label">{ __( 'Button 2 link', 'cb-global4-2027' ) }</span>
						<SiteUrlInput value={ button2Url || '' } onChange={ ( v ) => setAttributes( { button2Url: v } ) } />
					</div>
				</>
			) }
		</EditorBlockShell>
	);
}
