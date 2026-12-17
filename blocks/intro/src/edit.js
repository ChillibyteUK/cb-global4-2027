import { __ } from '@wordpress/i18n';
import { useBlockProps, useInnerBlocksProps } from '@wordpress/block-editor';
import { SelectControl } from '@wordpress/components';
import EditorBlockShell from '../../_shared/EditorBlockShell';
import SectionFields from '../../_shared/SectionFields';
import RepeaterField from '../../_shared/RepeaterField';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { layout, buttons } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-global4-2027-editor-block' } );
	const innerBlocksProps = useInnerBlocksProps(
		{ className: 'cb-global4-2027-editor-field__control cb-global4-2027-inner-content' },
		{
			allowedBlocks: [ 'core/paragraph', 'core/list', 'core/heading' ],
			templateLock: false,
		}
	);
	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Intro text" textDomain="cb-global4-2027">
			<SelectControl
				label={ __( 'Layout', 'cb-global4-2027' ) }
				value={ layout }
				options={ [
					{ label: __( 'Stacked', 'cb-global4-2027' ), value: 'stack' },
					{ label: __( 'Split (heading left, text right)', 'cb-global4-2027' ), value: 'split' },
				] }
				onChange={ ( v ) => setAttributes( { layout: v } ) }
			/>
			<SectionFields attributes={ attributes } setAttributes={ setAttributes } tones={ [ 'white', 'grey', 'dark', 'match' ] } />
			<div>
				<span className="cb-global4-2027-editor-field__label">{ __( 'Content (optional)', 'cb-global4-2027' ) }</span>
				<div { ...innerBlocksProps } />
			</div>
			<RepeaterField
				label={ __( 'Buttons', 'cb-global4-2027' ) }
				value={ buttons }
				onChange={ ( rows ) => setAttributes( { buttons: rows } ) }
				fields={ [
					{ name: 'label', label: __( 'Label', 'cb-global4-2027' ), type: 'text' },
					{ name: 'url', label: __( 'Link', 'cb-global4-2027' ), type: 'link' },
				] }
				emptyRow={ { label: '', url: '' } }
			/>
		</EditorBlockShell>
	);
}
