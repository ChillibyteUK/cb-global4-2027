import { registerBlockType } from '@wordpress/blocks';
import Edit from './edit';
import metadata from '../block.json';

registerBlockType( metadata.name, {
	edit: Edit,
	// Inner blocks (where the block has them) are saved; everything else renders in render.php.
	save: () => null,
} );
