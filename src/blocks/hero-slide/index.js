import { registerBlockType } from '@wordpress/blocks';
import Edit from './edit';
import metadata from './block.json';

registerBlockType( metadata.name, {
	edit: Edit,
	save: () => null, // Rendered by render.php.
	// Names each slide in the List View, which makes reordering easier.
	__experimentalLabel: ( { headline, emphasis, headlineEnd } ) =>
		[ headline, emphasis, headlineEnd ].filter( Boolean ).join( ' ' ) ||
		metadata.title,
} );
