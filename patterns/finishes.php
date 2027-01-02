<?php
/**
 * Title: Frame finishes
 * Slug: realcanvas/finishes
 * Categories: realcanvas
 * Viewport Width: 1440
 * Description: The five frame finishes and the sizes, with a custom-framing button.
 */
$finishes = array(
	array( 'Black Oak', 'black-oak', 'Included' ),
	array( 'Natural Ash', 'natural-ash', '+$10' ),
	array( 'Walnut', 'walnut', '+$15' ),
	array( 'Gallery White', 'gallery-white', '+$10' ),
	array( 'Brushed Brass', 'brushed-brass', '+$25' ),
);
?>
<!-- wp:group {"metadata":{"name":"Frame finishes"},"templateLock":"contentOnly","align":"full","backgroundColor":"paper","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"var(--wp--style--global--wide-size)"}} -->
<div class="wp-block-group alignfull has-paper-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"verticalAlignment":"center","className":"rc-finishes"} -->
<div class="wp-block-columns are-vertically-aligned-center rc-finishes"><!-- wp:column {"verticalAlignment":"center","width":"41.34%","className":"rc-stack"} -->
<div class="wp-block-column is-vertically-aligned-center rc-stack" style="flex-basis:41.34%"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow">04 — Make it yours</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Choose your finish</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"rc-finishes__intro","textColor":"ink-muted"} -->
<p class="rc-finishes__intro has-ink-muted-color has-text-color">Every poster can be framed in any finish and size. Have your own artwork? We’ll frame that too.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/custom-framing/">Start a custom frame</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:columns {"isStackedOnMobile":false,"className":"rc-swatches","style":{"spacing":{"blockGap":{"left":"1.25rem"}}}} -->
<div class="wp-block-columns is-not-stacked-on-mobile rc-swatches"><?php foreach ( $finishes as $f ) : ?><!-- wp:column {"style":{"spacing":{"blockGap":"0.125rem"}}} -->
<div class="wp-block-column"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"rc-swatch"} -->
<figure class="wp-block-image size-full rc-swatch"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/finish-' . $f[1] . '.png' ) ); ?>" alt="<?php echo esc_attr( $f[0] ); ?> frame finish"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"0.75rem"}}}} -->
<p style="margin-top:0.75rem"><?php echo esc_html( $f[0] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"ink-muted","fontSize":"small"} -->
<p class="has-ink-muted-color has-text-color has-small-font-size"><?php echo esc_html( $f[2] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --><?php endforeach; ?></div>
<!-- /wp:columns -->

<!-- wp:paragraph {"className":"rc-only-mobile","textColor":"ink-muted","fontSize":"small"} -->
<p class="rc-only-mobile has-ink-muted-color has-text-color has-small-font-size"><strong>Black Oak</strong> · included · 4 more finishes</p>
<!-- /wp:paragraph -->

<!-- wp:group {"metadata":{"name":"Sizes"},"className":"rc-sizes","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group rc-sizes"><!-- wp:paragraph {"className":"rc-hide-mobile","textColor":"ink-muted","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.14em","fontWeight":"600"}},"fontSize":"label"} -->
<p class="rc-hide-mobile has-ink-muted-color has-text-color has-label-font-size" style="font-weight:600;letter-spacing:0.14em;text-transform:uppercase">Sizes</p>
<!-- /wp:paragraph -->

<!-- wp:list -->
<ul class="wp-block-list"><?php foreach ( array( 'A4', 'A3', 'A2', 'A1', '50 × 70 cm' ) as $size ) : ?><!-- wp:list-item -->
<li><?php echo esc_html( $size ); ?></li>
<!-- /wp:list-item --><?php endforeach; ?></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
