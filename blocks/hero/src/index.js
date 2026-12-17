import { registerBlockType } from '@wordpress/blocks';
import { InnerBlocks } from '@wordpress/block-editor';
import Edit from './edit';
import metadata from '../block.json';

registerBlockType( metadata.name, {
	edit: Edit,
	// Inner blocks (where the block has them) are saved; everything else renders in render.php.
	save: () => <InnerBlocks.Content />,
} );
