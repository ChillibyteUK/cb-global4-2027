/**
 * Core Spacer defaults to 100px, hard-coded in the block. Register a default
 * variation so a newly inserted Spacer is 3rem instead. Existing spacers keep
 * the height stored in their own markup. See also the block_type_metadata
 * filter in inc/editor.php, which covers the registered default.
 */
wp.domReady( function () {
	wp.blocks.registerBlockVariation( 'core/spacer', {
		name: 'cb-default',
		title: 'Spacer',
		isDefault: true,
		attributes: { height: '3rem' },
	} );
} );
