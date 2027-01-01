<?php
/**
 * Brand assets: logo, reversed logo and site icon.
 *
 * - Appearance → Brand (administrators only), built on the Settings API.
 * - The light logo IS core's `site_logo` option and the icon IS core's
 *   `site_icon` option, so the Site Logo block, Site Identity and
 *   wp_site_icon() all stay in sync. The reversed logo is the theme option
 *   `realcanvas_logo_reversed` (attachment ID).
 * - Until something is uploaded, the theme's own files in assets/brand/ are
 *   used. "Restore theme defaults" imports them into the Media Library.
 * - SVG uploads stay disabled. Only the theme's bundled SVG is used, as a
 *   front-end default.
 *
 * @package realcanvas
 */

defined( 'ABSPATH' ) || exit;

const REALCANVAS_BRAND_PAGE     = 'realcanvas-brand';
const REALCANVAS_BRAND_GROUP    = 'realcanvas_brand';
const REALCANVAS_BRAND_META     = '_realcanvas_brand_default';
const REALCANVAS_ICON_MIN       = 512;
const REALCANVAS_BRAND_DEFAULTS = array(
	'site_logo'                => 'logo-colour.png',
	'realcanvas_logo_reversed' => 'logo-reversed.png',
	'site_icon'                => 'site-icon-512.png',
);

/**
 * URL of a file in assets/brand/.
 */
function realcanvas_brand_file_url( $file ) {
	return get_theme_file_uri( 'assets/brand/' . $file );
}

/**
 * The attachment ID stored in an option, if it is still a usable image.
 */
function realcanvas_brand_image_id( $option ) {
	$id = absint( get_option( $option ) );
	return ( $id && wp_attachment_is_image( $id ) ) ? $id : 0;
}

/* -------------------------------------------------------------------------
 * Theme support: lets Site Identity show (and edit) the same site_logo.
 * ---------------------------------------------------------------------- */
add_action( 'after_setup_theme', function () {
	add_theme_support( 'custom-logo', array(
		'height'      => 188,
		'width'       => 960,
		'flex-height' => true,
		'flex-width'  => true,
	) );
} );

/* =========================================================================
 * Front end
 * ====================================================================== */

/**
 * core/site-logo:
 * - `is-style-reversed` (footer): show the reversed logo, or the theme's
 *   logo-reversed.png when none is set.
 * - otherwise (header): when site_logo is empty, show the theme's
 *   logo-colour.svg instead of nothing.
 */
add_filter( 'render_block_core/site-logo', function ( $html, $block ) {
	$attrs     = $block['attrs'] ?? array();
	$class     = $attrs['className'] ?? '';
	$reversed  = in_array( 'is-style-reversed', preg_split( '/\s+/', $class ), true );
	$site_name = get_bloginfo( 'name' );

	if ( $reversed ) {
		$width = isset( $attrs['width'] ) ? absint( $attrs['width'] ) : 0;
		$id    = realcanvas_brand_image_id( 'realcanvas_logo_reversed' );
		$img_attrs = array(
			'class'    => 'custom-logo',
			'alt'      => $site_name,
			'loading'  => 'lazy',
			'decoding' => 'async',
		);

		if ( $id ) {
			$meta = wp_get_attachment_metadata( $id );
			if ( $width && ! empty( $meta['width'] ) && ! empty( $meta['height'] ) ) {
				$img_attrs['width']  = $width;
				$img_attrs['height'] = (int) round( $width * $meta['height'] / $meta['width'] );
			}
			$img = wp_get_attachment_image( $id, 'full', false, $img_attrs );
		} else {
			$img = realcanvas_brand_img_tag( realcanvas_brand_file_url( 'logo-reversed.png' ), 960, 188, $img_attrs, $width );
		}
		return realcanvas_brand_logo_wrapper( $img, $attrs );
	}

	if ( '' !== trim( $html ) ) {
		return $html; // A logo is set: core's output, untouched.
	}

	// Header default: the bundled colour SVG. Not lazy: it is above the fold.
	$img = realcanvas_brand_img_tag(
		realcanvas_brand_file_url( 'logo-colour.svg' ),
		240,
		47,
		array( 'class' => 'custom-logo', 'alt' => $site_name, 'decoding' => 'async' ),
		isset( $attrs['width'] ) ? absint( $attrs['width'] ) : 0
	);
	return realcanvas_brand_logo_wrapper( $img, $attrs );
}, 10, 2 );

/**
 * An <img> for a bundled theme file. $width scales it like the block's
 * width setting does.
 */
function realcanvas_brand_img_tag( $src, $w, $h, $attrs, $width = 0 ) {
	if ( $width ) {
		$h = (int) round( $width * $h / $w );
		$w = $width;
	}
	$out = sprintf( '<img src="%s" width="%d" height="%d"', esc_url( $src ), $w, $h );
	foreach ( $attrs as $name => $value ) {
		$out .= sprintf( ' %s="%s"', esc_attr( $name ), esc_attr( $value ) );
	}
	return $out . ' />';
}

/**
 * Wrap a logo image the way core/site-logo does (wrapper div, home link),
 * keeping the block's classes so the theme CSS still applies.
 */
function realcanvas_brand_logo_wrapper( $img, $attrs ) {
	$classes = array( 'wp-block-site-logo' );
	if ( empty( $attrs['width'] ) ) {
		$classes[] = 'is-default-size';
	}
	if ( ! empty( $attrs['className'] ) ) {
		$classes[] = $attrs['className'];
	}

	$is_link = $attrs['isLink'] ?? true;
	if ( $is_link ) {
		$img = sprintf(
			'<a href="%1$s" class="custom-logo-link" rel="home"%2$s>%3$s</a>',
			esc_url( home_url( '/' ) ),
			is_front_page() && ! is_paged() ? ' aria-current="page"' : '',
			$img
		);
	}

	return sprintf( '<div class="%s">%s</div>', esc_attr( implode( ' ', $classes ) ), $img );
}

/**
 * Favicon default. Only when no site_icon is set. Otherwise core's
 * wp_site_icon() prints every size and we print nothing.
 */
function realcanvas_brand_default_icon() {
	if ( has_site_icon() ) {
		return;
	}
	$url = realcanvas_brand_file_url( 'site-icon-512.png' );
	printf( '<link rel="icon" href="%s" sizes="512x512" type="image/png" />' . "\n", esc_url( $url ) );
	printf( '<link rel="apple-touch-icon" href="%s" />' . "\n", esc_url( $url ) );
}
add_action( 'wp_head', 'realcanvas_brand_default_icon', 99 );
add_action( 'admin_head', 'realcanvas_brand_default_icon', 99 );
add_action( 'login_head', 'realcanvas_brand_default_icon', 99 );

/* =========================================================================
 * Admin: Appearance → Brand
 * ====================================================================== */

add_action( 'admin_menu', function () {
	$hook = add_theme_page(
		__( 'Brand', 'realcanvas' ),
		__( 'Brand', 'realcanvas' ),
		'manage_options',
		REALCANVAS_BRAND_PAGE,
		'realcanvas_brand_render_page'
	);

	add_action( 'admin_enqueue_scripts', function ( $current ) use ( $hook ) {
		if ( $current !== $hook ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_style( 'realcanvas-brand-admin', get_theme_file_uri( 'assets/css/brand-admin.css' ), array(), REALCANVAS_VERSION );

		// Preview backgrounds come from the theme palette, not hard-coded hex.
		$palette = array();
		foreach ( wp_get_global_settings( array( 'color', 'palette', 'theme' ) ) as $color ) {
			$palette[ $color['slug'] ] = $color['color'];
		}
		wp_add_inline_style( 'realcanvas-brand-admin', sprintf(
			':root{--rc-paper:%s;--rc-ink:%s;--rc-line:%s;}',
			esc_attr( $palette['paper'] ?? '#fff' ),
			esc_attr( $palette['ink'] ?? '#000' ),
			esc_attr( $palette['line'] ?? '#ddd' )
		) );

		wp_enqueue_script( 'realcanvas-brand-admin', get_theme_file_uri( 'assets/js/brand-admin.js' ), array( 'jquery' ), REALCANVAS_VERSION, true );
		wp_localize_script( 'realcanvas-brand-admin', 'realcanvasBrand', array(
			'select'       => __( 'Select', 'realcanvas' ),
			'replace'      => __( 'Replace', 'realcanvas' ),
			'use'          => __( 'Use this image', 'realcanvas' ),
			'notSquare'    => __( 'This image is not square. It will be rejected when you save.', 'realcanvas' ),
			'tooSmall'     => __( 'This image is smaller than 512 × 512px. It will be rejected when you save.', 'realcanvas' ),
			'confirmReset' => __( 'Replace the current logos and site icon with the theme defaults?', 'realcanvas' ),
		) );
	} );
} );

// The Settings API saves through options.php, which checks this capability.
add_filter( 'option_page_capability_' . REALCANVAS_BRAND_GROUP, function () {
	return 'manage_options';
} );

add_action( 'admin_init', function () {
	register_setting( REALCANVAS_BRAND_GROUP, 'realcanvas_logo_reversed', array(
		'type'              => 'integer',
		'default'           => 0,
		'show_in_rest'      => false,
		'sanitize_callback' => 'realcanvas_brand_sanitize_reversed',
	) );

	add_settings_section( 'realcanvas_brand_main', '', '__return_false', REALCANVAS_BRAND_PAGE );

	$logo_help = __( 'PNG or WebP with a transparent background, at least 480px wide, no empty space around it.', 'realcanvas' );

	add_settings_field( 'site_logo', __( 'Logo — light backgrounds', 'realcanvas' ), 'realcanvas_brand_render_field', REALCANVAS_BRAND_PAGE, 'realcanvas_brand_main', array(
		'option'   => 'site_logo',
		'kind'     => 'logo',
		'surface'  => 'paper',
		'default'  => realcanvas_brand_file_url( 'logo-colour.svg' ),
		'help'     => $logo_help,
		'label_for' => 'realcanvas-site_logo-button',
	) );
	add_settings_field( 'realcanvas_logo_reversed', __( 'Logo — reversed, for dark backgrounds', 'realcanvas' ), 'realcanvas_brand_render_field', REALCANVAS_BRAND_PAGE, 'realcanvas_brand_main', array(
		'option'   => 'realcanvas_logo_reversed',
		'kind'     => 'logo',
		'surface'  => 'ink',
		'default'  => realcanvas_brand_file_url( 'logo-reversed.png' ),
		'help'     => $logo_help,
		'label_for' => 'realcanvas-realcanvas_logo_reversed-button',
	) );
	add_settings_field( 'site_icon', __( 'Site icon (favicon)', 'realcanvas' ), 'realcanvas_brand_render_field', REALCANVAS_BRAND_PAGE, 'realcanvas_brand_main', array(
		'option'   => 'site_icon',
		'kind'     => 'icon',
		'surface'  => 'paper',
		'default'  => realcanvas_brand_file_url( 'site-icon-512.png' ),
		'help'     => __( 'Square PNG, at least 512 × 512px.', 'realcanvas' ),
		'label_for' => 'realcanvas-site_icon-button',
	) );
} );

/*
 * site_logo and site_icon are core options, already registered by core. We
 * don't re-register them (that would replace core's REST schema); we only
 * allow this page's form to save them and validate them on the way in.
 */
add_filter( 'allowed_options', function ( $allowed ) {
	$allowed[ REALCANVAS_BRAND_GROUP ] = array( 'site_logo', 'realcanvas_logo_reversed', 'site_icon' );
	return $allowed;
} );

/**
 * True while options.php is saving the Brand page (nonce and capability have
 * already been checked by options.php at that point).
 */
function realcanvas_brand_is_saving() {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- options.php verified the nonce.
	return isset( $_POST['option_page'] ) && REALCANVAS_BRAND_GROUP === sanitize_key( wp_unslash( $_POST['option_page'] ) );
}

add_filter( 'sanitize_option_site_logo', function ( $value, $option, $original ) {
	if ( ! realcanvas_brand_is_saving() ) {
		return $value;
	}
	return realcanvas_brand_validate_logo( $value, $option, __( 'Logo', 'realcanvas' ) );
}, 10, 3 );

add_filter( 'sanitize_option_site_icon', function ( $value, $option ) {
	if ( ! realcanvas_brand_is_saving() ) {
		return $value;
	}
	return realcanvas_brand_validate_icon( $value );
}, 10, 2 );

function realcanvas_brand_sanitize_reversed( $value ) {
	return realcanvas_brand_validate_logo( $value, 'realcanvas_logo_reversed', __( 'Reversed logo', 'realcanvas' ) );
}

/**
 * Add a settings error once (sanitize callbacks can run twice on first save).
 */
function realcanvas_brand_error( $code, $message ) {
	foreach ( get_settings_errors( REALCANVAS_BRAND_GROUP ) as $error ) {
		if ( $error['code'] === $code ) {
			return;
		}
	}
	add_settings_error( REALCANVAS_BRAND_GROUP, $code, $message, 'error' );
}

/**
 * Logo: 0 (remove) or an image attachment. Anything else keeps the old value.
 */
function realcanvas_brand_validate_logo( $value, $option, $label ) {
	$id = absint( $value );
	if ( 0 === $id || wp_attachment_is_image( $id ) ) {
		return $id;
	}
	/* translators: %s: field name. */
	realcanvas_brand_error( $option . '_invalid', sprintf( __( '%s not saved: the selected file is not an image.', 'realcanvas' ), $label ) );
	return absint( get_option( $option ) );
}

/**
 * Site icon: 0 (remove) or a square image of at least 512 × 512px.
 */
function realcanvas_brand_validate_icon( $value ) {
	$id  = absint( $value );
	$old = absint( get_option( 'site_icon' ) );
	if ( 0 === $id || $id === $old ) {
		return $id;
	}

	if ( ! wp_attachment_is_image( $id ) ) {
		realcanvas_brand_error( 'site_icon_invalid', __( 'Site icon not saved: the selected file is not an image.', 'realcanvas' ) );
		return $old;
	}

	list( $w, $h ) = realcanvas_brand_original_size( $id );
	if ( $w !== $h ) {
		/* translators: 1: width, 2: height. */
		realcanvas_brand_error( 'site_icon_square', sprintf( __( 'Site icon not saved: it must be square, and the selected image is %1$d × %2$dpx.', 'realcanvas' ), $w, $h ) );
		return $old;
	}
	if ( $w < REALCANVAS_ICON_MIN ) {
		/* translators: 1: width, 2: height, 3: minimum size. */
		realcanvas_brand_error( 'site_icon_small', sprintf( __( 'Site icon not saved: it is %1$d × %2$dpx, and it must be at least %3$d × %3$dpx.', 'realcanvas' ), $w, $h, REALCANVAS_ICON_MIN ) );
		return $old;
	}

	realcanvas_brand_make_icon_sizes( $id );
	return $id;
}

/**
 * Pixel size of the uploaded original (before any "big image" scaling).
 */
function realcanvas_brand_original_size( $id ) {
	$file = wp_get_original_image_path( $id );
	$size = $file ? wp_getimagesize( $file ) : false;
	if ( $size ) {
		return array( (int) $size[0], (int) $size[1] );
	}
	$meta = wp_get_attachment_metadata( $id );
	return array( (int) ( $meta['width'] ?? 0 ), (int) ( $meta['height'] ?? 0 ) );
}

/**
 * Generate core's site-icon sizes (32, 180, 192, 270) for an attachment, the
 * way the Customizer does, so wp_site_icon() can serve each size.
 */
function realcanvas_brand_make_icon_sizes( $id ) {
	$meta = wp_get_attachment_metadata( $id );
	if ( ! empty( $meta['sizes']['site_icon-32'] ) ) {
		return;
	}
	$file = get_attached_file( $id );
	if ( ! $file || ! file_exists( $file ) ) {
		return;
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/class-wp-site-icon.php';
	$site_icon = new WP_Site_Icon();
	add_filter( 'intermediate_image_sizes_advanced', array( $site_icon, 'additional_sizes' ) );
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $file ) );
	remove_filter( 'intermediate_image_sizes_advanced', array( $site_icon, 'additional_sizes' ) );
}

/* -------------------------------------------------------------------------
 * Restore theme defaults
 * ---------------------------------------------------------------------- */

/**
 * Attachment ID for a bundled default file. Reuses the attachment from an
 * earlier import (matched by meta key), so clicking twice never duplicates.
 *
 * @return int|WP_Error
 */
function realcanvas_brand_default_attachment( $file ) {
	$existing = get_posts( array(
		'post_type'      => 'attachment',
		'post_status'    => 'inherit',
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'no_found_rows'  => true,
		'meta_key'       => REALCANVAS_BRAND_META, // phpcs:ignore WordPress.DB.SlowDBQuery
		'meta_value'     => $file, // phpcs:ignore WordPress.DB.SlowDBQuery
	) );
	if ( $existing ) {
		$path = get_attached_file( $existing[0] );
		if ( $path && file_exists( $path ) ) {
			return (int) $existing[0];
		}
		wp_delete_attachment( $existing[0], true ); // Its file is gone; import a fresh copy.
	}

	$source = get_theme_file_path( 'assets/brand/' . $file );
	if ( ! is_readable( $source ) ) {
		/* translators: %s: file name. */
		return new WP_Error( 'realcanvas_brand_missing', sprintf( __( 'Theme file assets/brand/%s is missing.', 'realcanvas' ), $file ) );
	}

	$upload = wp_upload_bits( $file, null, file_get_contents( $source ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( ! empty( $upload['error'] ) ) {
		return new WP_Error( 'realcanvas_brand_upload', $upload['error'] );
	}

	$type = wp_check_filetype( $upload['file'] );
	$id   = wp_insert_attachment( array(
		'post_mime_type' => $type['type'],
		'post_title'     => sprintf( '%s — %s', get_bloginfo( 'name' ), pathinfo( $file, PATHINFO_FILENAME ) ),
		'post_content'   => '',
		'post_status'    => 'inherit',
	), $upload['file'], 0, true );
	if ( is_wp_error( $id ) ) {
		return $id;
	}

	require_once ABSPATH . 'wp-admin/includes/image.php';
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
	update_post_meta( $id, REALCANVAS_BRAND_META, $file );
	update_post_meta( $id, '_wp_attachment_image_alt', get_bloginfo( 'name' ) );
	return (int) $id;
}

add_action( 'admin_post_realcanvas_brand_restore', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to change the brand assets.', 'realcanvas' ), 403 );
	}
	check_admin_referer( 'realcanvas_brand_restore' );

	$failed = array();
	foreach ( REALCANVAS_BRAND_DEFAULTS as $option => $file ) {
		$id = realcanvas_brand_default_attachment( $file );
		if ( is_wp_error( $id ) ) {
			$failed[] = $id->get_error_message();
			continue;
		}
		if ( 'site_icon' === $option ) {
			realcanvas_brand_make_icon_sizes( $id );
		}
		update_option( $option, $id );
	}

	if ( $failed ) {
		add_settings_error( REALCANVAS_BRAND_GROUP, 'restore_failed', implode( ' ', $failed ), 'error' );
	} else {
		add_settings_error( REALCANVAS_BRAND_GROUP, 'restored', __( 'Theme defaults restored: logo, reversed logo and site icon.', 'realcanvas' ), 'success' );
	}
	set_transient( 'settings_errors', get_settings_errors(), 30 );

	wp_safe_redirect( add_query_arg( array( 'page' => REALCANVAS_BRAND_PAGE, 'settings-updated' => 'true' ), admin_url( 'themes.php' ) ) );
	exit;
} );

/* -------------------------------------------------------------------------
 * Page + fields
 * ---------------------------------------------------------------------- */

function realcanvas_brand_render_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap rc-brand">
		<h1><?php esc_html_e( 'Brand', 'realcanvas' ); ?></h1>
		<p class="description"><?php esc_html_e( 'The logo and site icon used across the site. The light logo and the site icon are the same ones shown in Site Identity and the Site Logo block.', 'realcanvas' ); ?></p>
		<?php
		settings_errors( REALCANVAS_BRAND_GROUP );
		settings_errors( 'general' ); // options.php's "Settings saved." confirmation.
		?>

		<form action="<?php echo esc_url( admin_url( 'options.php' ) ); ?>" method="post">
			<?php
			settings_fields( REALCANVAS_BRAND_GROUP );
			do_settings_sections( REALCANVAS_BRAND_PAGE );
			submit_button( __( 'Save brand', 'realcanvas' ) );
			?>
		</form>

		<hr />
		<h2><?php esc_html_e( 'Theme defaults', 'realcanvas' ); ?></h2>
		<p class="description"><?php esc_html_e( 'Adds the logo, reversed logo and site icon from the theme to the Media Library (once) and uses them. Your other uploads are not deleted.', 'realcanvas' ); ?></p>
		<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" class="rc-brand-restore">
			<input type="hidden" name="action" value="realcanvas_brand_restore" />
			<?php wp_nonce_field( 'realcanvas_brand_restore' ); ?>
			<?php submit_button( __( 'Restore theme defaults', 'realcanvas' ), 'secondary', 'submit', false ); ?>
		</form>
	</div>
	<?php
}

/**
 * One media field: hidden ID input, preview, Select/Replace + Remove.
 */
function realcanvas_brand_render_field( $args ) {
	$option  = $args['option'];
	$id      = realcanvas_brand_image_id( $option );
	$src     = $id ? wp_get_attachment_image_url( $id, 'full' ) : '';
	$is_icon = 'icon' === $args['kind'];
	$input   = 'realcanvas-' . $option;
	?>
	<div class="rc-brand-field" data-kind="<?php echo esc_attr( $args['kind'] ); ?>" data-default-src="<?php echo esc_url( $args['default'] ); ?>">
		<input type="hidden" id="<?php echo esc_attr( $input ); ?>" name="<?php echo esc_attr( $option ); ?>" value="<?php echo esc_attr( (string) $id ); ?>" />

		<div class="rc-brand-preview rc-brand-preview--<?php echo esc_attr( $args['surface'] ); ?><?php echo $is_icon ? ' rc-brand-preview--icon' : ''; ?>">
			<img class="rc-brand-img" src="<?php echo esc_url( $src ? $src : $args['default'] ); ?>" alt="" />
			<?php if ( $is_icon ) : ?>
				<span class="rc-brand-small">
					<img class="rc-brand-img rc-brand-img--32" src="<?php echo esc_url( $src ? $src : $args['default'] ); ?>" alt="" width="32" height="32" />
					<span><?php esc_html_e( '32px', 'realcanvas' ); ?></span>
				</span>
			<?php endif; ?>
		</div>

		<p class="rc-brand-status" aria-live="polite">
			<span class="rc-brand-is-default"<?php echo $id ? ' hidden' : ''; ?>><?php esc_html_e( 'Using the theme default.', 'realcanvas' ); ?></span>
			<span class="rc-brand-warning" hidden></span>
		</p>

		<p class="rc-brand-actions">
			<button type="button" id="<?php echo esc_attr( $input ); ?>-button" class="button rc-brand-select" aria-describedby="<?php echo esc_attr( $input ); ?>-help"><?php echo $id ? esc_html__( 'Replace', 'realcanvas' ) : esc_html__( 'Select', 'realcanvas' ); ?></button>
			<button type="button" class="button-link button-link-delete rc-brand-remove"<?php echo $id ? '' : ' hidden'; ?>><?php esc_html_e( 'Remove', 'realcanvas' ); ?></button>
		</p>
		<p class="description" id="<?php echo esc_attr( $input ); ?>-help"><?php echo esc_html( $args['help'] ); ?></p>
	</div>
	<?php
}
