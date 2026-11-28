<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'prego', PREGO_DIR . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'custom-logo', array( 'height' => 80, 'width' => 260, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'yoast-seo-breadcrumbs' );
	add_theme_support( 'woocommerce', array(
		'thumbnail_image_width' => 600,
		'single_image_width'    => 900,
		'product_grid'          => array( 'default_rows' => 6, 'min_rows' => 2, 'default_columns' => 4, 'min_columns' => 2, 'max_columns' => 5 ),
	) );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
	add_image_size( 'prego-card', 600, 600, true );

	register_nav_menus( array(
		'primary' => __( 'Primary menu', 'prego' ),
		'footer'  => __( 'Footer – Company', 'prego' ),
		'legal'   => __( 'Footer – Policies', 'prego' ),
	) );
} );

add_action( 'widgets_init', function () {
	register_sidebar( array(
		'name'          => __( 'Shop sidebar', 'prego' ),
		'id'            => 'shop',
		'before_widget' => '<div id="%1$s" class="pg-widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h2 class="pg-widget__title">',
		'after_title'   => '</h2>',
	) );
	register_sidebar( array(
		'name'          => __( 'Blog sidebar', 'prego' ),
		'id'            => 'blog',
		'before_widget' => '<div id="%1$s" class="pg-widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h2 class="pg-widget__title">',
		'after_title'   => '</h2>',
	) );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'prego-fonts', 'https://fonts.googleapis.com/css2?family=Barlow:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Barlow+Condensed:wght@600;700;800&display=swap', array(), null );
	wp_enqueue_style( 'prego-main', PREGO_URI . '/assets/css/main.css', array( 'prego-fonts' ), PREGO_VER );
	wp_enqueue_script( 'prego-main', PREGO_URI . '/assets/js/main.js', array(), PREGO_VER, true );
	wp_localize_script( 'prego-main', 'PREGO', array(
		'ajax'  => admin_url( 'admin-ajax.php' ),
		'nonce' => wp_create_nonce( 'prego_quote' ),
		'i18n'  => array(
			'sending' => __( 'Sending…', 'prego' ),
			'error'   => __( 'Something went wrong. Please try again or message us on WhatsApp.', 'prego' ),
		),
	) );
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
	// WooCommerce block styles are not used by this theme.
	wp_dequeue_style( 'wc-blocks-style' );
}, 20 );

add_filter( 'wp_resource_hints', function ( $urls, $type ) {
	if ( 'preconnect' === $type ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}, 10, 2 );

/** Content width. */
$GLOBALS['content_width'] = 1240;

add_filter( 'body_class', function ( $c ) {
	if ( is_singular() && prego_is_elementor() ) { $c[] = 'pg-elementor-page'; }
	return $c;
} );

/** Excerpt length tuned for cards. */
add_filter( 'excerpt_length', function () { return 24; } );
add_filter( 'excerpt_more', function () { return '…'; } );

/** Fallback menu when none is assigned. */
function prego_fallback_menu() {
	$items = array( home_url( '/' ) => __( 'Home', 'prego' ) );
	if ( function_exists( 'wc_get_page_permalink' ) ) { $items[ wc_get_page_permalink( 'shop' ) ] = __( 'Products', 'prego' ); }
	foreach ( array( 'oem-private-label' => __( 'OEM & Private Label', 'prego' ), 'about' => __( 'About', 'prego' ), 'contact' => __( 'Contact', 'prego' ) ) as $slug => $label ) {
		$p = get_page_by_path( $slug );
		if ( $p ) { $items[ get_permalink( $p ) ] = $label; }
	}
	echo '<ul class="pg-nav__list">';
	foreach ( $items as $url => $label ) {
		printf( '<li class="menu-item"><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}
