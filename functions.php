<?php
/**
 * Real Canvas theme setup.
 *
 * The rules this file enforces:
 * 1. Design lives in files (theme.json, templates, parts, patterns) — never only in the database.
 * 2. The shop owner edits CONTENT (text, images, products) — not layout, colours or fonts.
 *
 * @package realcanvas
 */

defined( 'ABSPATH' ) || exit;

define( 'REALCANVAS_VERSION', wp_get_theme()->get( 'Version' ) );

/* -------------------------------------------------------------------------
 * Theme supports
 * ---------------------------------------------------------------------- */
add_action( 'after_setup_theme', function () {
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/theme.css' );

	// Only show our own patterns — not the dozens that ship with WordPress.
	remove_theme_support( 'core-block-patterns' );
} );

// Don't pull pattern suggestions from the WordPress.org directory either.
add_filter( 'should_load_remote_block_patterns', '__return_false' );

/* -------------------------------------------------------------------------
 * Styles
 * ---------------------------------------------------------------------- */
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'realcanvas',
		get_theme_file_uri( 'assets/css/theme.css' ),
		array(),
		REALCANVAS_VERSION
	);
} );

/* -------------------------------------------------------------------------
 * Pattern category + block styles
 * ---------------------------------------------------------------------- */
add_action( 'init', function () {
	register_block_pattern_category( 'realcanvas', array( 'label' => __( 'Real Canvas sections', 'realcanvas' ) ) );

	// "Framed" turns any flat poster image into a matted, framed print.
	register_block_style( 'core/image', array( 'name' => 'framed', 'label' => __( 'Framed', 'realcanvas' ) ) );
	register_block_style( 'core/paragraph', array( 'name' => 'eyebrow', 'label' => __( 'Eyebrow label', 'realcanvas' ) ) );
	register_block_style( 'core/group', array( 'name' => 'placard', 'label' => __( 'Gallery placard', 'realcanvas' ) ) );
	// Footer logo on ink: inc/brand.php swaps in the reversed logo for this style.
	register_block_style( 'core/site-logo', array( 'name' => 'reversed', 'label' => __( 'Reversed (dark backgrounds)', 'realcanvas' ) ) );
} );

/* -------------------------------------------------------------------------
 * Brand assets (logo, reversed logo, site icon): Appearance → Brand,
 * defaults from assets/brand/, the footer's reversed-logo swap.
 * ---------------------------------------------------------------------- */
require_once get_theme_file_path( 'inc/brand.php' );

/* -------------------------------------------------------------------------
 * Custom blocks (hero slider), collection counts, font preloads
 * ---------------------------------------------------------------------- */
require_once get_theme_file_path( 'inc/blocks.php' );

/* -------------------------------------------------------------------------
 * WooCommerce product cards
 * ---------------------------------------------------------------------- */
require_once get_theme_file_path( 'inc/woocommerce.php' );

/* -------------------------------------------------------------------------
 * Theme updates from GitHub releases
 * ---------------------------------------------------------------------- */
require_once get_theme_file_path( 'inc/updater.php' );

/* -------------------------------------------------------------------------
 * Header navigation: mark the current page
 * The header links are custom URLs ("/shop/"), which core never marks as
 * current. Compare each link's path with the requested path and add the
 * same class + aria-current that core uses for page links.
 * ---------------------------------------------------------------------- */
add_filter( 'render_block_core/navigation-link', function ( $html, $block ) {
	$url = $block['attrs']['url'] ?? '';
	if ( '' === $url || false !== strpos( $url, '#' ) || is_admin() ) {
		return $html;
	}

	$link_host = wp_parse_url( $url, PHP_URL_HOST );
	if ( $link_host && wp_parse_url( home_url(), PHP_URL_HOST ) !== $link_host ) {
		return $html; // External link.
	}

	$normalise    = static fn( $path ) => '/' . trim( (string) $path, '/' );
	$link_path    = $normalise( wp_parse_url( $url, PHP_URL_PATH ) );
	$current_path = $normalise( wp_parse_url( esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ?? '/' ) ), PHP_URL_PATH ) );

	// "/shop/" stays current on "/shop/page/2/" and on product categories under it.
	$is_current = '/' === $link_path
		? '/' === $current_path
		: ( $current_path === $link_path || str_starts_with( $current_path, $link_path . '/' ) );

	if ( ! $is_current ) {
		return $html;
	}

	$tags = new WP_HTML_Tag_Processor( $html );
	if ( $tags->next_tag( 'li' ) ) {
		$tags->add_class( 'current-menu-item' );
		if ( $tags->next_tag( 'a' ) ) {
			$tags->set_attribute( 'aria-current', 'page' );
		}
	}
	return $tags->get_updated_html();
}, 10, 2 );

/* -------------------------------------------------------------------------
 * Editor guardrails
 * Administrators (you) keep every tool. Everyone else (the shop owner's
 * Shop Manager / Editor account) gets a calm, content-only editor.
 * ---------------------------------------------------------------------- */
add_filter( 'block_editor_settings_all', function ( $settings ) {
	// Nobody adds random fonts from the Font Library — the brand fonts are fixed.
	$settings['fontLibraryEnabled'] = false;

	// No Openverse stock images in the media inserter.
	$settings['enableOpenverseMediaCategory'] = false;

	if ( ! current_user_can( 'manage_options' ) ) {
		$settings['canLockBlocks']      = false; // Can't unlock the content-only patterns.
		$settings['codeEditingEnabled'] = false; // No "Code editor" view to break markup.
	}

	return $settings;
} );

// Non-administrators never see the Site Editor (templates, styles, header/footer).
add_action( 'admin_menu', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		remove_submenu_page( 'themes.php', 'site-editor.php' );
	}
}, 999 );

add_action( 'load-site-editor.php', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_safe_redirect( admin_url() );
		exit;
	}
} );

/* -------------------------------------------------------------------------
 * First-run setup: build a "Home" page from the section patterns and make it
 * the front page. The homepage is then edited like any other page (with
 * revisions), not inside the Site Editor.
 * ---------------------------------------------------------------------- */
function realcanvas_create_home_page() {
	if ( get_option( 'realcanvas_home_created' ) ) {
		return;
	}

	$sections = array( 'hero-slider', 'category-strip', 'collections', 'now-showing', 'studio', 'finishes', 'newsletter' );
	$registry = WP_Block_Patterns_Registry::get_instance();
	$content  = '';

	foreach ( $sections as $slug ) {
		$pattern = $registry->get_registered( 'realcanvas/' . $slug );
		if ( $pattern ) {
			$section  = 'hero-slider' === $slug ? realcanvas_import_hero_images( $pattern['content'] ) : $pattern['content'];
			$content .= $section . "\n\n";
		}
	}

	if ( '' === $content ) {
		return; // Patterns not registered yet — try again on the next admin load.
	}

	$page_id = wp_insert_post( array(
		'post_title'   => __( 'Home', 'realcanvas' ),
		'post_name'    => 'home',
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_content' => wp_slash( $content ),
		'page_template'=> 'page-canvas',
	) );

	if ( $page_id && ! is_wp_error( $page_id ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $page_id );
		update_option( 'realcanvas_home_created', $page_id );
	}
}
add_action( 'admin_init', function () {
	if ( current_user_can( 'manage_options' ) ) {
		realcanvas_create_home_page();
	}
} );
