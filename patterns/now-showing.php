<?php
/**
 * Title: Now showing (latest products)
 * Slug: realcanvas/now-showing
 * Categories: realcanvas
 * Viewport Width: 1440
 * Description: The 8 newest products, shown framed. Updates by itself when products are added.
 */
$filters = array(
	'All'      => '/shop/',
	'Music'    => '/product-category/music/',
	'Anime'    => '/product-category/anime/',
	'Sports'   => '/product-category/sports/',
	'Quotes'   => '/product-category/quotes/',
	'Abstract' => '/product-category/abstract/',
);
?>
<!-- wp:group {"metadata":{"name":"Now showing"},"templateLock":"contentOnly","align":"full","className":"rc-now-showing","backgroundColor":"wall","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained","contentSize":"var(--wp--style--global--wide-size)"}} -->
<div class="wp-block-group alignfull rc-now-showing has-wall-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"className":"rc-section-head","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group rc-section-head"><!-- wp:group {"style":{"spacing":{"blockGap":"1.125rem"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow">02 — Now showing</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">New on the walls</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"rc-view-all","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.14em","fontWeight":"600"}},"fontSize":"label"} -->
<p class="rc-view-all has-label-font-size" style="font-weight:600;letter-spacing:0.14em;text-transform:uppercase"><a href="/shop/">View all works</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:list {"className":"rc-pills"} -->
<ul class="wp-block-list rc-pills"><?php foreach ( $filters as $label => $url ) : ?><!-- wp:list-item -->
<li><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a></li>
<!-- /wp:list-item --><?php endforeach; ?></ul>
<!-- /wp:list -->

<!-- wp:shortcode -->
[products limit="8" columns="4" orderby="date" order="DESC"]
<!-- /wp:shortcode --></div>
<!-- /wp:group -->
