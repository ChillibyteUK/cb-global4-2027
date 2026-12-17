import { registerBlockType, registerBlockStyle } from '@wordpress/blocks';
import { InnerBlocks } from '@wordpress/block-editor';
import Edit from './edit';
import metadata from '../block.json';

// Tick-list style for core/list, styled in src/blocks/split.css (.is-style-ticks).
registerBlockStyle( 'core/list', { name: 'ticks', label: 'Ticks' } );

registerBlockType( metadata.name, {
	edit: Edit,
	// The body copy is inner blocks; everything else renders in render.php.
	save: () => <InnerBlocks.Content />,
} );
