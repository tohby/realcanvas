import { __, sprintf } from '@wordpress/i18n';
import { createBlock } from '@wordpress/blocks';
import {
	InnerBlocks,
	store as blockEditorStore,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';
import { useDispatch, useSelect } from '@wordpress/data';
import { useEffect } from '@wordpress/element';
import TEMPLATE from './template';

const SLIDE = 'realcanvas/hero-slide';
const MAX_SLIDES = 5;

export default function Edit( { clientId } ) {
	const count = useSelect(
		( select ) => select( blockEditorStore ).getBlockCount( clientId ),
		[ clientId ]
	);
	const { insertBlock } = useDispatch( blockEditorStore );
	const isFull = count >= MAX_SLIDES;

	// Never leave the homepage without a slide: removing the last one
	// brings back an empty one to fill in.
	useEffect( () => {
		if ( count === 0 ) {
			const timer = setTimeout(
				() => insertBlock( createBlock( SLIDE ), 0, clientId, false ),
				100 // Lets the default template go in first on a new block.
			);
			return () => clearTimeout( timer );
		}
	}, [ count, clientId, insertBlock ] );

	const blockProps = useBlockProps( { className: 'rc-hero-editor' } );
	const innerBlocksProps = useInnerBlocksProps(
		{ className: 'rc-hero-editor__slides' },
		{
			template: TEMPLATE,
			templateLock: false,
			allowedBlocks: isFull ? [] : [ SLIDE ],
			orientation: 'vertical',
			renderAppender: isFull ? false : InnerBlocks.ButtonBlockAppender,
		}
	);

	return (
		<div { ...blockProps }>
			<p className="rc-hero-editor__note">
				{ isFull
					? sprintf(
							/* translators: %d: maximum number of slides. */
							__(
								'Hero slider: %d slides, the maximum. Remove one to add another.',
								'realcanvas'
							),
							MAX_SLIDES
					  )
					: sprintf(
							/* translators: %d: maximum number of slides. */
							__(
								'Hero slider: visitors see one slide at a time. Use the arrows in the toolbar to reorder, + to add (up to %d).',
								'realcanvas'
							),
							MAX_SLIDES
					  ) }
			</p>
			<div { ...innerBlocksProps } />
		</div>
	);
}
