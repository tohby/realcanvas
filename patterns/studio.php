<?php
/**
 * Title: Studio story
 * Slug: realcanvas/studio
 * Categories: realcanvas
 * Viewport Width: 1440
 * Description: Dark section with the workshop photo and the three-step process.
 */
$steps = array(
	array( 'i.', 'Choose the art', 'Pick from our collections or send us your own design.' ),
	array( 'ii.', 'Pick your frame', 'Five finishes, four sizes, optional white mat.' ),
	array( 'iii.', 'Hang it up', 'Arrives wrapped, wired and ready for the wall.' ),
);
?>
<!-- wp:group {"metadata":{"name":"Studio story"},"templateLock":"contentOnly","align":"full","backgroundColor":"ink","textColor":"paper","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"var(--wp--style--global--wide-size)"}} -->
<div class="wp-block-group alignfull has-paper-color has-ink-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"verticalAlignment":"center","className":"rc-studio"} -->
<div class="wp-block-columns are-vertically-aligned-center rc-studio"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/studio.jpg' ) ); ?>" alt="Frame corner samples on the studio workbench"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","className":"rc-stack"} -->
<div class="wp-block-column is-vertically-aligned-center rc-stack"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"accent-on-dark"} -->
<p class="is-style-eyebrow has-accent-on-dark-color has-text-color">03 — The studio</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Framed by hand.<br>Built to outlast trends.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size">Every piece is printed on museum-grade paper, mounted and framed in our studio — never mass-produced, always checked twice.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"metadata":{"name":"Steps"},"className":"rc-steps","layout":{"type":"default"}} -->
<div class="wp-block-group rc-steps"><?php foreach ( $steps as $step ) : ?><!-- wp:group {"metadata":{"name":"Step"},"className":"rc-step","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group rc-step"><!-- wp:paragraph {"className":"rc-step__number","textColor":"accent-on-dark","fontFamily":"display"} -->
<p class="rc-step__number has-accent-on-dark-color has-text-color has-display-font-family"><?php echo esc_html( $step[0] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.25rem"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"fontSize":"display-s"} -->
<h3 class="wp-block-heading has-display-s-font-size"><?php echo esc_html( $step[1] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"rc-hide-mobile"} -->
<p class="rc-hide-mobile"><?php echo esc_html( $step[2] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><?php endforeach; ?></div>
<!-- /wp:group -->

<!-- wp:paragraph {"textColor":"accent-on-dark","className":"rc-hide-mobile","style":{"typography":{"letterSpacing":"0.14em","textTransform":"uppercase","fontWeight":"600"}},"fontSize":"label"} -->
<p class="rc-hide-mobile has-accent-on-dark-color has-text-color has-label-font-size" style="font-weight:600;letter-spacing:0.14em;text-transform:uppercase"><a href="/about/">Read about our process</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
