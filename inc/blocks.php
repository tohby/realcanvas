<?php
/**
 * Custom blocks and their helpers.
 *
 * Source in src/blocks/, compiled to build/blocks/ with `npm run build`.
 * build/ is committed, so the theme deploys without a build step.
 *
 * @package realcanvas
 */

defined( 'ABSPATH' ) || exit;

const REALCANVAS_HERO_META = '_realcanvas_hero_default';

add_action( 'init', function () {
	register_block_type( get_theme_file_path( 'build/blocks/hero-slide' ) );
	register_block_type( get_theme_file_path( 'build/blocks/hero-slider' ), array(
		'skip_inner_blocks' => true, // render.php renders each slide itself, with its position.
	) );

	// Lets the editor show a slide's default photo until one is chosen.
	wp_add_inline_script(
		'realcanvas-hero-slide-editor-script',
		'window.realcanvasHero = ' . wp_json_encode( array( 'images' => get_theme_file_uri( 'assets/images/' ) ) ) . ';',
		'before'
	);

	// "48 works" on a collection card: always the real number of products.
	// Returns null for an empty or missing category, so the card shows the
	// text saved in the block instead ("Explore").
	register_block_bindings_source( 'realcanvas/collection-count', array(
		'label'              => __( 'Number of works in the collection', 'realcanvas' ),
		'get_value_callback' => function ( $args ) {
			$term = taxonomy_exists( 'product_cat' ) ? get_term_by( 'slug', $args['category'] ?? '', 'product_cat' ) : false;
			if ( ! $term || ! $term->count ) {
				return null;
			}
			/* translators: %s: number of products. */
			return sprintf( _n( '%s work', '%s works', $term->count, 'realcanvas' ), number_format_i18n( $term->count ) );
		},
	) );
} );

/* -------------------------------------------------------------------------
 * Preload the fonts used above the fold, so text doesn't shift when they load.
 * ---------------------------------------------------------------------- */
add_action( 'wp_head', function () {
	foreach ( array( 'bodoni-moda-latin-opsz-normal', 'bodoni-moda-latin-opsz-italic', 'instrument-sans-latin-wght-normal' ) as $font ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( get_theme_file_uri( "assets/fonts/$font.woff2" ) )
		);
	}
}, 2 );

/* -------------------------------------------------------------------------
 * Hero photos: put the theme's default photos in the Media Library, so they
 * get srcset sizes and the owner can replace them like any other image.
 * ---------------------------------------------------------------------- */

/**
 * Fill in imageId/imageUrl on hero slides that still use a theme photo.
 *
 * @param string $content Block markup of a hero slider.
 * @return string
 */
function realcanvas_import_hero_images( $content ) {
	$blocks = parse_blocks( trim( $content ) );
	foreach ( $blocks as &$slider ) {
		foreach ( $slider['innerBlocks'] as &$slide ) {
			$file = $slide['attrs']['defaultImage'] ?? '';
			if ( '' === $file || ! empty( $slide['attrs']['imageId'] ) ) {
				continue;
			}
			$id = realcanvas_hero_attachment( $file, $slide['attrs']['imageAlt'] ?? '' );
			if ( $id ) {
				$slide['attrs']['imageId']  = $id;
				$slide['attrs']['imageUrl'] = wp_get_attachment_image_url( $id, 'large' );
			}
		}
		unset( $slide );
	}
	unset( $slider );
	return serialize_blocks( $blocks );
}

/**
 * Attachment ID for a bundled hero photo; reuses an earlier import.
 *
 * @return int 0 when the import failed (the block then shows the theme file).
 */
function realcanvas_hero_attachment( $file, $alt ) {
	$existing = get_posts( array(
		'post_type'      => 'attachment',
		'post_status'    => 'inherit',
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'no_found_rows'  => true,
		'meta_key'       => REALCANVAS_HERO_META, // phpcs:ignore WordPress.DB.SlowDBQuery
		'meta_value'     => $file, // phpcs:ignore WordPress.DB.SlowDBQuery
	) );
	if ( $existing && file_exists( (string) get_attached_file( $existing[0] ) ) ) {
		return (int) $existing[0];
	}

	$source = get_theme_file_path( 'assets/images/' . basename( $file ) );
	if ( ! is_readable( $source ) ) {
		return 0;
	}
	$upload = wp_upload_bits( basename( $file ), null, file_get_contents( $source ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( ! empty( $upload['error'] ) ) {
		return 0;
	}
	$type = wp_check_filetype( $upload['file'] );
	$id   = wp_insert_attachment( array(
		'post_mime_type' => $type['type'],
		'post_title'     => $alt ? $alt : basename( $file ),
		'post_status'    => 'inherit',
	), $upload['file'] );
	if ( ! $id ) {
		return 0;
	}

	require_once ABSPATH . 'wp-admin/includes/image.php';
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
	update_post_meta( $id, REALCANVAS_HERO_META, $file );
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	return (int) $id;
}

/**
 * The first active MailPoet form, for the newsletter pattern. 0 when MailPoet
 * is off or has no form yet.
 */
function realcanvas_newsletter_form_id() {
	if ( ! WP_Block_Type_Registry::get_instance()->is_registered( 'mailpoet/subscription-form-block' ) ) {
		return 0;
	}
	global $wpdb;
	return (int) $wpdb->get_var( "SELECT id FROM {$wpdb->prefix}mailpoet_forms WHERE status = 'enabled' AND deleted_at IS NULL ORDER BY id LIMIT 1" ); // phpcs:ignore WordPress.DB
}
