<?php
/**
 * Hero slider (parent). Each slide is rendered here with its position, so
 * only slide 1 gets the <h1> and the eager image.
 *
 * Progress and arrows need JavaScript; style.scss hides them without it.
 *
 * @var WP_Block $block
 * @package realcanvas
 */

defined( 'ABSPATH' ) || exit;

$rc_slides = array_slice( iterator_to_array( $block->inner_blocks ), 0, 5 );
$rc_total  = count( $rc_slides );
if ( ! $rc_total ) {
	return;
}

$rc_html = '';
foreach ( $rc_slides as $rc_index => $rc_slide ) {
	$rc_html .= ( new WP_Block(
		$rc_slide->parsed_block,
		array( 'realcanvas/slideIndex' => $rc_index )
	) )->render();
}

// Strings for Splide (view.js). %s are the slide number and the total.
$rc_i18n = array(
	/* translators: 1: slide number, 2: number of slides. */
	'slideLabel' => __( 'Slide %s of %s', 'realcanvas' ), // phpcs:ignore WordPress.WP.I18n.UnorderedPlaceholdersText -- Splide fills these in order.
	'carousel'   => __( 'carousel', 'realcanvas' ),
	'slide'      => __( 'slide', 'realcanvas' ),
);
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'rc-hero splide alignfull' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?> aria-label="<?php esc_attr_e( 'Featured', 'realcanvas' ); ?>" data-i18n="<?php echo esc_attr( wp_json_encode( $rc_i18n ) ); ?>">
	<div class="rc-hero__inner">
		<div class="splide__track">
			<ul class="splide__list">
				<?php echo $rc_html; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in hero-slide/render.php. ?>
			</ul>
		</div>
		<?php if ( $rc_total > 1 ) : ?>
		<div class="rc-hero__controls">
			<div class="rc-hero__progress">
				<p class="rc-hero__counter" aria-hidden="true"><span class="rc-hero__current">01</span> / <?php echo esc_html( sprintf( '%02d', $rc_total ) ); ?></p>
				<div class="rc-hero__bars">
					<?php for ( $rc_i = 0; $rc_i < $rc_total; $rc_i++ ) : ?>
					<button type="button" class="rc-hero__bar" data-slide="<?php echo (int) $rc_i; ?>"<?php echo 0 === $rc_i ? ' aria-current="true"' : ''; ?> aria-label="<?php
						/* translators: 1: slide number, 2: number of slides. */
						echo esc_attr( sprintf( __( 'Go to slide %1$d of %2$d', 'realcanvas' ), $rc_i + 1, $rc_total ) );
					?>"><span class="rc-hero__fill"></span></button>
					<?php endfor; ?>
				</div>
			</div>
			<div class="rc-hero__arrows">
				<button type="button" class="rc-hero__arrow rc-hero__arrow--prev" aria-label="<?php esc_attr_e( 'Previous slide', 'realcanvas' ); ?>"></button>
				<button type="button" class="rc-hero__arrow rc-hero__arrow--next" aria-label="<?php esc_attr_e( 'Next slide', 'realcanvas' ); ?>"></button>
			</div>
		</div>
		<?php endif; ?>
	</div>
</section>
