<?php
/**
 * Product cards in WooCommerce grids, matching Figma "Product Card" (1:98)
 * and "Product Card / Compact" (7:343). Looks are in theme.css.
 *
 * @package realcanvas
 */

defined( 'ABSPATH' ) || exit;

// Keep posters whole. WooCommerce crops grid images to a square by default.
add_filter( 'woocommerce_get_image_size_thumbnail', function () {
	return array(
		'width'  => 600,
		'height' => '',
		'crop'   => 0,
	);
} );

// The wall behind each print: wraps the sale flash + image (both at 10).
add_action( 'woocommerce_before_shop_loop_item_title', function () {
	echo '<span class="rc-product-stage">';
}, 5 );
add_action( 'woocommerce_before_shop_loop_item_title', function () {
	echo '</span>';
}, 20 );

// "Abstract · from A3" and the finish dots, from the product's own data:
// its first category and its Size and Finish attributes. Missing = not shown.
add_action( 'woocommerce_after_shop_loop_item_title', function () {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}

	$parts = array();
	$terms = get_the_terms( $product->get_id(), 'product_cat' );
	if ( is_array( $terms ) && (int) get_option( 'default_product_cat' ) !== $terms[0]->term_id ) {
		$parts[] = $terms[0]->name;
	}
	$sizes = realcanvas_product_options( $product, 'size' );
	if ( $sizes ) {
		/* translators: %s: the smallest size, e.g. A3. */
		$parts[] = sprintf( __( 'from %s', 'realcanvas' ), $sizes[0] );
	}
	if ( $parts ) {
		echo '<span class="rc-product-meta">' . esc_html( implode( ' · ', $parts ) ) . '</span>';
	}

	$dots = '';
	foreach ( realcanvas_product_options( $product, 'finish' ) as $finish ) {
		$dots .= '<span class="rc-finish-dot rc-finish-dot--' . esc_attr( sanitize_title( $finish ) ) . '"></span>';
	}
	if ( $dots ) {
		echo '<span class="rc-product-finishes" aria-hidden="true">' . $dots . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
	}
}, 20 );

/**
 * Option names of a product attribute, in the order set on the product.
 * Works for shop-wide ("pa_size") and per-product ("Size") attributes.
 *
 * @return string[]
 */
function realcanvas_product_options( WC_Product $product, $name ) {
	$attributes = $product->get_attributes();
	$attribute  = $attributes[ 'pa_' . $name ] ?? $attributes[ $name ] ?? null;
	if ( ! $attribute instanceof WC_Product_Attribute ) {
		return array();
	}
	return $attribute->is_taxonomy()
		? wc_get_product_terms( $product->get_id(), $attribute->get_name(), array( 'fields' => 'names' ) )
		: $attribute->get_options();
}
