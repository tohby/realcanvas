<?php
/**
 * Title: Collections
 * Slug: realcanvas/collections
 * Categories: realcanvas
 * Viewport Width: 1440
 * Description: Four collection "rooms", each with a framed print, a link and the number of works.
 */
$rooms = array(
	array( 'Music', 'music', 'art-music.png' ),
	array( 'Anime', 'anime', 'art-anime.png' ),
	array( 'Sports', 'sports', 'art-sports.png' ),
	array( 'Quotes', 'quotes', 'art-quotes.png' ),
);
?>
<!-- wp:group {"metadata":{"name":"Collections"},"templateLock":"contentOnly","align":"full","anchor":"collections","backgroundColor":"paper","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained","contentSize":"var(--wp--style--global--wide-size)"}} -->
<div id="collections" class="wp-block-group alignfull has-paper-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"className":"rc-section-head","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group rc-section-head"><!-- wp:group {"style":{"spacing":{"blockGap":"1.125rem"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow">01 — Collections</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Browse the rooms</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"layout":{"selfStretch":"fixed","flexSize":"340px"}},"textColor":"ink-muted"} -->
<p class="has-ink-muted-color has-text-color">Four galleries, one obsession: art that says something about the person who hung it.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:columns {"isStackedOnMobile":false,"className":"rc-collections","style":{"spacing":{"blockGap":{"left":"1.5rem"}}}} -->
<div class="wp-block-columns is-not-stacked-on-mobile rc-collections"><?php foreach ( $rooms as $room ) : ?><!-- wp:column {"style":{"spacing":{"blockGap":"0"}}} -->
<div class="wp-block-column"><!-- wp:group {"className":"rc-room","backgroundColor":"wall-deep","style":{"spacing":{"padding":{"top":"3rem","bottom":"3rem"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group rc-room has-wall-deep-background-color has-background" style="padding-top:3rem;padding-bottom:3rem"><!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"is-style-framed"} -->
<figure class="wp-block-image size-full is-style-framed"><a href="/product-category/<?php echo esc_attr( $room[1] ); ?>/"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/' . $room[2] ) ); ?>" alt="<?php echo esc_attr( $room[0] ); ?> collection"/></a></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"1.25rem","bottom":"1.25rem"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group" style="padding-top:1.25rem;padding-bottom:1.25rem"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="/product-category/<?php echo esc_attr( $room[1] ); ?>/"><?php echo esc_html( $room[0] ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"realcanvas/collection-count","args":{"category":"<?php echo esc_attr( $room[1] ); ?>"}}}},"textColor":"ink-muted","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.14em","fontWeight":"600"}},"fontSize":"label"} -->
<p class="has-ink-muted-color has-text-color has-label-font-size" style="font-weight:600;letter-spacing:0.14em;text-transform:uppercase">Explore</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --><?php endforeach; ?></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
