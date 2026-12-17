import { __ } from '@wordpress/i18n';
import { MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';
import { Button, SelectControl, TextControl, TextareaControl, ToggleControl } from '@wordpress/components';
import SiteUrlInput from '../../_shared/SiteUrlInput';
import useRowMotion from '../../_shared/useRowMotion';
import icons from './icons';

const iconOptions = [ { label: __( '(no icon)', 'cb-global4-2027' ), value: '' } ].concat(
	icons.map( ( slug ) => ( {
		label: slug.replace( /[-_]/g, ' ' ).replace( /\b\w/g, ( c ) => c.toUpperCase() ),
		value: slug,
	} ) )
);

/**
 * Which row fields each card style uses.
 */
const FIELDS = {
	light: [ 'icon', 'image', 'title', 'text', 'link' ],
	dark: [ 'icon', 'image', 'title', 'text', 'link' ],
	plain: [ 'icon', 'image', 'title', 'text', 'link' ],
	service: [ 'icon', 'image', 'title', 'text', 'link' ],
	contact: [ 'icon', 'title', 'text', 'phone', 'ext', 'email' ],
	download: [ 'image', 'title', 'file', 'size' ],
	logo: [ 'image', 'title', 'label', 'text' ],
};

function MediaButton( { label, value, url, name, allowedTypes, onSelect, onRemove } ) {
	return (
		<div className="cb-global4-2027-editor-field">
			<span className="cb-global4-2027-editor-field__label">{ label }</span>
			<MediaUploadCheck>
				<MediaUpload
					allowedTypes={ allowedTypes }
					value={ value }
					onSelect={ onSelect }
					render={ ( { open } ) => (
						<div className="cb-global4-2027-repeater-field__image">
							{ url && allowedTypes[ 0 ] === 'image' && <img src={ url } alt="" /> }
							{ name && <span className="cb-global4-2027-repeater-field__file-name">{ name }</span> }
							<Button variant="secondary" size="small" onClick={ open }>
								{ value ? __( 'Replace', 'cb-global4-2027' ) : __( 'Select', 'cb-global4-2027' ) }
							</Button>
							{ value ? (
								<Button variant="link" isDestructive onClick={ onRemove }>
									{ __( 'Remove', 'cb-global4-2027' ) }
								</Button>
							) : null }
						</div>
					) }
				/>
			</MediaUploadCheck>
		</div>
	);
}

/**
 * Repeater of cards. Own component (not RepeaterField) because each row needs
 * an icon dropdown and the visible fields depend on the block's style.
 */
export default function CardRows( { value, onChange, style } ) {
	const rows = value || [];
	const show = FIELDS[ style ] || FIELDS.light;
	const { keys, setRowRef, movedKey, addRow, moveRow, removeRow } = useRowMotion( rows, onChange );

	function updateRow( index, patch ) {
		const next = rows.slice();
		next[ index ] = { ...next[ index ], ...patch };
		onChange( next );
	}

	return (
		<div className="cb-global4-2027-repeater-field cb-global4-2027-repeater-field--column">
			<label className="cb-global4-2027-editor-field__label">{ __( 'Cards', 'cb-global4-2027' ) }</label>
			<div className="cb-global4-2027-repeater-field__rows">
				{ rows.map( ( row, index ) => (
					<div
						className={ 'cb-global4-2027-repeater-field__row' + ( keys[ index ] === movedKey ? ' is-moved' : '' ) }
						key={ keys[ index ] }
						ref={ setRowRef( keys[ index ] ) }
					>
						<span className="cb-global4-2027-repeater-field__number">{ index + 1 }</span>
						{ show.includes( 'icon' ) && (
							<SelectControl
								label={ __( 'Icon', 'cb-global4-2027' ) }
								value={ row.icon || '' }
								options={ iconOptions }
								onChange={ ( v ) => updateRow( index, { icon: v } ) }
							/>
						) }
						{ show.includes( 'image' ) && (
							<MediaButton
								label={ 'download' === style ? __( 'Cover image (optional)', 'cb-global4-2027' ) : __( 'Image', 'cb-global4-2027' ) }
								value={ row.image }
								url={ row.imageUrl }
								allowedTypes={ [ 'image' ] }
								onSelect={ ( m ) => updateRow( index, { image: m.id, imageUrl: m.url } ) }
								onRemove={ () => updateRow( index, { image: 0, imageUrl: '' } ) }
							/>
						) }
						<TextControl label={ __( 'Title', 'cb-global4-2027' ) } value={ row.title || '' } onChange={ ( v ) => updateRow( index, { title: v } ) } />
						{ show.includes( 'label' ) && (
							<TextControl
								label={ __( 'Year / label (optional)', 'cb-global4-2027' ) }
								help={ __( 'Shown under the title, or above it on the featured tile (e.g. "Winner 2026").', 'cb-global4-2027' ) }
								value={ row.label || '' }
								onChange={ ( v ) => updateRow( index, { label: v } ) }
							/>
						) }
						{ show.includes( 'text' ) && (
							<TextareaControl
								label={ __( 'Text', 'cb-global4-2027' ) }
								help={ __( 'Plain text or simple HTML.', 'cb-global4-2027' ) }
								value={ row.text || '' }
								onChange={ ( v ) => updateRow( index, { text: v } ) }
							/>
						) }
						{ show.includes( 'phone' ) && (
							<TextControl label={ __( 'Phone', 'cb-global4-2027' ) } value={ row.phone || '' } onChange={ ( v ) => updateRow( index, { phone: v } ) } />
						) }
						{ show.includes( 'ext' ) && (
							<TextControl label={ __( 'Phone option / extension', 'cb-global4-2027' ) } value={ row.ext || '' } onChange={ ( v ) => updateRow( index, { ext: v } ) } />
						) }
						{ show.includes( 'email' ) && (
							<TextControl type="email" label={ __( 'Email', 'cb-global4-2027' ) } value={ row.email || '' } onChange={ ( v ) => updateRow( index, { email: v } ) } />
						) }
						{ show.includes( 'file' ) && (
							<MediaButton
								label={ __( 'File', 'cb-global4-2027' ) }
								value={ row.file }
								name={ row.fileName }
								allowedTypes={ [] }
								onSelect={ ( m ) => updateRow( index, { file: m.id, fileName: m.filename || m.title || '' } ) }
								onRemove={ () => updateRow( index, { file: 0, fileName: '' } ) }
							/>
						) }
						{ show.includes( 'size' ) && (
							<TextControl
								label={ __( 'File size (optional)', 'cb-global4-2027' ) }
								help={ __( 'Worked out from the file when left empty, e.g. "2 MB".', 'cb-global4-2027' ) }
								value={ row.size || '' }
								onChange={ ( v ) => updateRow( index, { size: v } ) }
							/>
						) }
						{ show.includes( 'link' ) && (
							<>
								<TextControl label={ __( 'Link label', 'cb-global4-2027' ) } value={ row.linkText || '' } onChange={ ( v ) => updateRow( index, { linkText: v } ) } />
								<div className="cb-global4-2027-editor-field">
									<span className="cb-global4-2027-editor-field__label">{ __( 'Link URL (leave empty for no link)', 'cb-global4-2027' ) }</span>
									<SiteUrlInput value={ row.link || '' } onChange={ ( v ) => updateRow( index, { link: v } ) } />
								</div>
								<ToggleControl
									label={ __( 'Open link in a new tab', 'cb-global4-2027' ) }
									checked={ !! row.linkTarget }
									onChange={ ( v ) => updateRow( index, { linkTarget: v } ) }
								/>
							</>
						) }
						<div className="cb-global4-2027-repeater-field__row-actions">
							<Button size="small" data-move="up" label={ __( 'Move up', 'cb-global4-2027' ) } onClick={ () => moveRow( index, -1 ) } disabled={ 0 === index }>
								&#9650;
							</Button>
							<Button size="small" data-move="down" label={ __( 'Move down', 'cb-global4-2027' ) } onClick={ () => moveRow( index, 1 ) } disabled={ index === rows.length - 1 }>
								&#9660;
							</Button>
							<Button
								size="small"
								isDestructive
								label={ __( 'Remove', 'cb-global4-2027' ) }
								onClick={ () => {
									// eslint-disable-next-line no-alert
									if ( window.confirm( __( 'Remove this card?', 'cb-global4-2027' ) ) ) {
										removeRow( index );
									}
								} }
							>
								&times;
							</Button>
						</div>
					</div>
				) ) }
			</div>
			<Button variant="primary" onClick={ () => addRow( { icon: '', image: 0, imageUrl: '', title: '', text: '', link: '', linkText: '', linkTarget: false, phone: '', ext: '', email: '', file: 0, fileName: '', size: '' } ) }>
				{ __( 'Add card', 'cb-global4-2027' ) }
			</Button>
		</div>
	);
}
