<?php
/**
 * One hero slide. Matches Figma 29:703 (desktop) and 7:368 (mobile).
 * --i is the element's place in the staggered entrance (style.scss).
 *
 * @var array    $attributes
 * @var WP_Block $block
 * @package realcanvas
 */

defined( 'ABSPATH' ) || exit;

$rc_first = 0 === (int) ( $block->context['realcanvas/slideIndex'] ?? 0 );
$rc_tag   = $rc_first ? 'h1' : 'h2';
$rc_text  = static fn( $key ) => trim( wp_strip_all_tags( $attributes[ $key ] ?? '' ) );

// The photo is 48.3334% of the wide size, or about 41vw until that is reached.
$rc_wide      = wp_get_global_settings( array( 'layout', 'wideSize' ) );
$rc_img_attrs = array(
	'class'   => 'rc-slide__img',
	'alt'     => $rc_text( 'imageAlt' ),
	'sizes'   => "(max-width: 1023px) calc(100vw - 40px), min(41vw, calc({$rc_wide} * 0.483334))",
	'loading' => $rc_first ? 'eager' : 'lazy',
);
if ( $rc_first ) {
	$rc_img_attrs['fetchpriority'] = 'high';
}

$rc_image = $attributes['imageId'] ? wp_get_attachment_image( $attributes['imageId'], 'full', false, $rc_img_attrs ) : '';
if ( '' === $rc_image && preg_match( '/^hero-[1-3]\.jpg$/', $attributes['defaultImage'] ) ) {
	// Nothing chosen yet: the theme's own photo for this slide.
	$rc_image = sprintf(
		'<img class="rc-slide__img" src="%s" width="1024" height="1280" alt="%s" decoding="async" %s>',
		esc_url( get_theme_file_uri( 'assets/images/' . $attributes['defaultImage'] ) ),
		esc_attr( $rc_img_attrs['alt'] ),
		$rc_first ? 'loading="eager" fetchpriority="high"' : 'loading="lazy"'
	);
}

$rc_headline = '';
foreach ( array( 'headline' => 'span', 'emphasis' => 'em', 'headlineEnd' => 'span' ) as $rc_key => $rc_el ) {
	if ( '' !== $rc_text( $rc_key ) ) {
		$rc_headline .= sprintf( '<%1$s>%2$s</%1$s> ', $rc_el, esc_html( $rc_text( $rc_key ) ) );
	}
}

$rc_buttons = '';
foreach ( array( 'primary' => '', 'secondary' => ' is-style-outline' ) as $rc_key => $rc_class ) {
	if ( '' !== $rc_text( $rc_key . 'Text' ) && '' !== $attributes[ $rc_key . 'Url' ] ) {
		$rc_buttons .= sprintf(
			'<div class="wp-block-button%s"><a class="wp-block-button__link wp-element-button" href="%s">%s</a></div>',
			$rc_class,
			esc_url( $attributes[ $rc_key . 'Url' ] ),
			esc_html( $rc_text( $rc_key . 'Text' ) )
		);
	}
}
?>
<li class="splide__slide rc-slide<?php echo $rc_first ? ' is-active' : ''; ?>">
	<div class="rc-slide__copy">
		<?php if ( '' !== $rc_text( 'eyebrow' ) ) : ?>
			<p class="rc-slide__item is-style-eyebrow" style="--i:0"><?php echo esc_html( $rc_text( 'eyebrow' ) ); ?></p>
		<?php endif; ?>
		<?php if ( '' !== $rc_headline ) : ?>
			<<?php echo $rc_tag; // phpcs:ignore WordPress.Security.EscapeOutput -- h1 or h2. ?> class="rc-slide__item rc-slide__headline" style="--i:1"><?php echo trim( $rc_headline ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above. ?></<?php echo $rc_tag; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
		<?php endif; ?>
		<?php if ( '' !== $rc_text( 'body' ) ) : ?>
			<p class="rc-slide__item rc-slide__body" style="--i:2"><?php echo esc_html( $rc_text( 'body' ) ); ?></p>
		<?php endif; ?>
		<?php if ( '' !== $rc_buttons ) : ?>
			<div class="rc-slide__item rc-slide__buttons" style="--i:3"><?php echo $rc_buttons; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above. ?></div>
		<?php endif; ?>
	</div>
	<div class="rc-slide__media">
		<?php echo $rc_image; // phpcs:ignore WordPress.Security.EscapeOutput -- built above or by core. ?>
		<?php if ( '' !== $rc_text( 'placardTitle' ) ) : ?>
			<div class="rc-slide__item rc-slide__placard" style="--i:4">
				<p class="rc-slide__number"><?php echo esc_html( $rc_text( 'placardNumber' ) ); ?></p>
				<p class="rc-slide__title"><?php echo esc_html( $rc_text( 'placardTitle' ) ); ?></p>
				<p class="rc-slide__meta"><?php echo esc_html( $rc_text( 'placardMeta' ) ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</li>
