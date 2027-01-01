import { __, sprintf } from '@wordpress/i18n';
import {
	LinkControl,
	MediaUpload,
	MediaUploadCheck,
	PlainText,
	store as blockEditorStore,
	useBlockProps,
} from '@wordpress/block-editor';
import { Button, Notice, Popover, TextControl } from '@wordpress/components';
import { useDispatch, useSelect } from '@wordpress/data';
import { store as editorStore } from '@wordpress/editor';
import { useEffect, useState } from '@wordpress/element';

// Drawn here: the editor canvas doesn't load Dashicons.
const linkIcon = (
	<svg viewBox="0 0 24 24" width="24" height="24" fill="none" aria-hidden="true">
		<path
			d="M10 8H8a4 4 0 0 0 0 8h2m4-8h2a4 4 0 0 1 0 8h-2m-5-4h6"
			stroke="currentColor"
			strokeWidth="1.5"
		/>
	</svg>
);

/* A button you type on, with a link icon that opens the link picker. */
function SlideButton( { text, url, isOutline, label, onText, onUrl } ) {
	const [ isOpen, setIsOpen ] = useState( false );
	const [ anchor, setAnchor ] = useState( null );

	return (
		<div
			ref={ setAnchor }
			className={
				'wp-block-button rc-slide-editor__button' +
				( isOutline ? ' is-style-outline' : '' )
			}
		>
			<div className="wp-block-button__link wp-element-button">
				<PlainText
					value={ text }
					onChange={ onText }
					placeholder={ label }
					aria-label={ label }
				/>
			</div>
			<Button
				className="rc-slide-editor__link"
				icon={ linkIcon }
				size="small"
				variant={ url ? 'secondary' : 'primary' }
				aria-expanded={ isOpen }
				label={
					url
						? /* translators: %s: link address. */
						  sprintf( __( 'Link: %s', 'realcanvas' ), url )
						: __( 'Add a link', 'realcanvas' )
				}
				onClick={ () => setIsOpen( ! isOpen ) }
			/>
			{ isOpen && (
				<Popover
					anchor={ anchor }
					placement="bottom-start"
					onClose={ () => setIsOpen( false ) }
				>
					<LinkControl
						value={ url ? { url } : undefined }
						settings={ [] }
						onChange={ ( next ) => {
							onUrl( next?.url || '' );
							setIsOpen( false );
						} }
						onRemove={ () => onUrl( '' ) }
					/>
				</Popover>
			) }
		</div>
	);
}

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { imageId, imageUrl, imageAlt, defaultImage } = attributes;

	const { index, total, themeImages } = useSelect(
		( select ) => {
			const { getBlockCount, getBlockIndex, getBlockRootClientId } =
				select( blockEditorStore );
			return {
				index: getBlockIndex( clientId ),
				total: getBlockCount( getBlockRootClientId( clientId ) ),
				themeImages: window.realcanvasHero?.images || '',
			};
		},
		[ clientId ]
	);

	const src = imageUrl || ( defaultImage ? themeImages + defaultImage : '' );
	const needsAlt = Boolean( src ) && ! imageAlt.trim();

	// Alt text is required: hold saving until it is filled in.
	const { lockPostSaving, unlockPostSaving } = useDispatch( editorStore );
	useEffect( () => {
		const lock = `realcanvas-hero-alt-${ clientId }`;
		if ( needsAlt ) {
			lockPostSaving( lock );
		}
		return () => unlockPostSaving( lock );
	}, [ needsAlt, clientId, lockPostSaving, unlockPostSaving ] );

	const field = ( name, label, className ) => (
		<PlainText
			className={ className }
			value={ attributes[ name ] }
			onChange={ ( value ) => setAttributes( { [ name ]: value } ) }
			placeholder={ label }
			aria-label={ label }
		/>
	);

	const button = ( name, label, isOutline ) => (
		<SlideButton
			label={ label }
			isOutline={ isOutline }
			text={ attributes[ `${ name }Text` ] }
			url={ attributes[ `${ name }Url` ] }
			onText={ ( value ) =>
				setAttributes( { [ `${ name }Text` ]: value } )
			}
			onUrl={ ( value ) => setAttributes( { [ `${ name }Url` ]: value } ) }
		/>
	);

	return (
		<div { ...useBlockProps( { className: 'rc-slide-editor' } ) }>
			<p className="rc-slide-editor__count">
				{ sprintf(
					/* translators: 1: slide number, 2: number of slides. */
					__( 'Slide %1$d of %2$d', 'realcanvas' ),
					index + 1,
					total
				) }
			</p>
			<div className="rc-slide">
				<div className="rc-slide__copy">
					<div className="rc-slide-editor__eyebrow">
						{ field(
							'eyebrow',
							__( 'Small label', 'realcanvas' )
						) }
					</div>
					<div className="rc-slide__headline">
						{ field(
							'headline',
							__( 'Headline', 'realcanvas' )
						) }
						{ field(
							'emphasis',
							__( 'emphasis word', 'realcanvas' ),
							'rc-slide-editor__emphasis'
						) }
						{ field(
							'headlineEnd',
							__( 'rest of headline', 'realcanvas' )
						) }
					</div>
					<div className="rc-slide__body">
						{ field(
							'body',
							__( 'One or two sentences', 'realcanvas' )
						) }
					</div>
					<div className="rc-slide__buttons">
						{ button(
							'primary',
							__( 'Main button', 'realcanvas' ),
							false
						) }
						{ button(
							'secondary',
							__( 'Second button', 'realcanvas' ),
							true
						) }
					</div>
				</div>
				<div>
					<div className="rc-slide__media">
						{ src && (
							<img
								className="rc-slide__img"
								src={ src }
								alt={ imageAlt }
							/>
						) }
						<MediaUploadCheck>
							<MediaUpload
								allowedTypes={ [ 'image' ] }
								value={ imageId }
								onSelect={ ( media ) =>
									setAttributes( {
										imageId: media.id,
										imageUrl:
											media.sizes?.large?.url ||
											media.url,
										imageAlt: media.alt || '',
									} )
								}
								render={ ( { open } ) => (
									<Button
										className="rc-slide-editor__photo"
										variant="primary"
										onClick={ open }
									>
										{ src
											? __(
													'Replace photo',
													'realcanvas'
											  )
											: __(
													'Choose photo',
													'realcanvas'
											  ) }
									</Button>
								) }
							/>
						</MediaUploadCheck>
						<div className="rc-slide__placard">
							{ field(
								'placardNumber',
								__( 'No. 000', 'realcanvas' ),
								'rc-slide__number'
							) }
							{ field(
								'placardTitle',
								__( 'Title, year', 'realcanvas' ),
								'rc-slide__title'
							) }
							{ field(
								'placardMeta',
								__( 'Print · frame · size', 'realcanvas' ),
								'rc-slide__meta'
							) }
						</div>
					</div>
					<div className="rc-slide-editor__alt">
						<TextControl
							__nextHasNoMarginBottom
							__next40pxDefaultSize
							label={ __(
								'Photo description (alt text, required)',
								'realcanvas'
							) }
							help={ __(
								'Say what the photo shows, for people who can’t see it.',
								'realcanvas'
							) }
							value={ imageAlt }
							onChange={ ( value ) =>
								setAttributes( { imageAlt: value } )
							}
						/>
						{ needsAlt && (
							<Notice status="warning" isDismissible={ false }>
								{ __(
									'Add a photo description to save this page.',
									'realcanvas'
								) }
							</Notice>
						) }
					</div>
				</div>
			</div>
		</div>
	);
}
