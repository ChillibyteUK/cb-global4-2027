import { __ } from '@wordpress/i18n';
import { MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';
import { Button } from '@wordpress/components';

/**
 * Single image picker. Stores the attachment ID in `idAttr` and a preview URL in
 * `urlAttr` (render.php only ever uses the ID, via wp_get_attachment_image()).
 *
 * @param {Object}   props
 * @param {string}   props.label
 * @param {Object}   props.attributes
 * @param {Function} props.setAttributes
 * @param {string}   [props.idAttr]  Default 'image'.
 * @param {string}   [props.urlAttr] Default `${idAttr}Url`.
 */
export default function ImageField( { label, attributes, setAttributes, idAttr = 'image', urlAttr } ) {
	const url = attributes[ urlAttr || `${ idAttr }Url` ];
	return (
		<div className="cb-global4-2027-editor-field">
			<span className="cb-global4-2027-editor-field__label">{ label }</span>
			<MediaUploadCheck>
				<MediaUpload
					allowedTypes={ [ 'image' ] }
					value={ attributes[ idAttr ] }
					onSelect={ ( media ) => setAttributes( { [ idAttr ]: media.id, [ urlAttr || `${ idAttr }Url` ]: media.url } ) }
					render={ ( { open } ) => (
						<div className="cb-global4-2027-repeater-field__image">
							{ url && <img src={ url } alt="" style={ { maxWidth: 160, height: 'auto' } } /> }
							<Button variant="secondary" onClick={ open }>
								{ url ? __( 'Replace image', 'cb-global4-2027' ) : __( 'Choose image', 'cb-global4-2027' ) }
							</Button>
							{ url && (
								<Button variant="link" isDestructive onClick={ () => setAttributes( { [ idAttr ]: 0, [ urlAttr || `${ idAttr }Url` ]: '' } ) }>
									{ __( 'Remove', 'cb-global4-2027' ) }
								</Button>
							) }
						</div>
					) }
				/>
			</MediaUploadCheck>
		</div>
	);
}
