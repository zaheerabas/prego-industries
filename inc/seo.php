<?php
/**
 * SEO helpers. Yoast SEO owns titles, meta, OG and schema when active;
 * the theme only adds fallbacks when it is not.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function prego_has_seo_plugin() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' );
}

add_action( 'wp_head', function () {
	if ( prego_has_seo_plugin() ) { return; }
	$desc = '';
	if ( is_singular() ) {
		$desc = has_excerpt() ? get_the_excerpt() : wp_trim_words( wp_strip_all_tags( get_post_field( 'post_content', get_the_ID() ) ), 30, '' );
	} elseif ( is_tax() || is_category() ) {
		$desc = wp_strip_all_tags( term_description() );
	}
	if ( ! $desc ) { $desc = get_bloginfo( 'description' ); }
	if ( $desc ) { printf( "<meta name=\"description\" content=\"%s\">\n", esc_attr( wp_trim_words( $desc, 30, '' ) ) ); }

	$org = array(
		'@context' => 'https://schema.org',
		'@type'    => 'Organization',
		'name'     => prego_opt( 'company' ),
		'url'      => home_url( '/' ),
		'email'    => prego_opt( 'email' ),
		'telephone'=> prego_opt( 'phone' ),
		'address'  => array( '@type' => 'PostalAddress', 'streetAddress' => prego_opt( 'address' ), 'addressLocality' => 'Sialkot', 'addressCountry' => 'PK' ),
		'sameAs'   => array_values( array_filter( array( prego_opt( 'alibaba' ), prego_opt( 'facebook' ), prego_opt( 'instagram' ), prego_opt( 'linkedin' ) ) ) ),
	);
	if ( is_front_page() ) { echo '<script type="application/ld+json">' . wp_json_encode( $org ) . "</script>\n"; }
}, 2 );

/** Breadcrumbs: Yoast if enabled, else WooCommerce, else simple. */
function prego_breadcrumbs() {
	if ( is_front_page() ) { return; }
	if ( function_exists( 'yoast_breadcrumb' ) ) {
		$opts = get_option( 'wpseo_titles' );
		if ( ! empty( $opts['breadcrumbs-enable'] ) ) {
			yoast_breadcrumb( '<nav class="pg-crumbs" aria-label="Breadcrumb">', '</nav>' );
			return;
		}
	}
	if ( function_exists( 'woocommerce_breadcrumb' ) ) {
		woocommerce_breadcrumb( array(
			'wrap_before' => '<nav class="pg-crumbs" aria-label="Breadcrumb">',
			'wrap_after'  => '</nav>',
			'delimiter'   => '<span class="pg-crumbs__sep" aria-hidden="true">/</span>',
		) );
		return;
	}
	echo '<nav class="pg-crumbs" aria-label="Breadcrumb"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'prego' ) . '</a><span class="pg-crumbs__sep" aria-hidden="true">/</span><span>' . esc_html( wp_get_document_title() ) . '</span></nav>';
}

/** Product schema: avoid empty-offer warnings in catalog mode by dropping offers. */
add_filter( 'woocommerce_structured_data_product', function ( $markup, $product ) {
	// Without price/reviews Google flags Product markup as invalid; Yoast's WebPage/ImageObject/Breadcrumb graph covers these pages.
	return prego_opt( 'rfq_mode' ) ? array() : $markup;
}, 10, 2 );

/** Favicon set lives in the site root (favicon.ico + exact-size PNGs + manifest). */
function prego_icon_tags() {
	if ( ! file_exists( ABSPATH . 'favicon-32x32.png' ) ) { return array(); }
	$v = '?v=' . (int) filemtime( ABSPATH . 'favicon-32x32.png' );
	$u = function ( $f ) use ( $v ) { return esc_url( home_url( '/' . $f ) . $v ); };
	return array(
		'<link rel="icon" href="' . $u( 'favicon.ico' ) . '" sizes="48x48">',
		'<link rel="icon" type="image/png" sizes="32x32" href="' . $u( 'favicon-32x32.png' ) . '">',
		'<link rel="icon" type="image/png" sizes="16x16" href="' . $u( 'favicon-16x16.png' ) . '">',
		'<link rel="icon" type="image/png" sizes="96x96" href="' . $u( 'favicon-96x96.png' ) . '">',
		'<link rel="icon" type="image/png" sizes="192x192" href="' . $u( 'android-chrome-192x192.png' ) . '">',
		'<link rel="apple-touch-icon" sizes="180x180" href="' . $u( 'apple-touch-icon.png' ) . '">',
		'<link rel="manifest" href="' . $u( 'site.webmanifest' ) . '">',
		'<meta name="theme-color" content="#d7141c">',
		'<meta name="msapplication-TileImage" content="' . $u( 'android-chrome-192x192.png' ) . '">',
	);
}
add_filter( 'site_icon_meta_tags', function ( $tags ) {
	$ours = prego_icon_tags();
	return $ours ? $ours : $tags;
} );
/** Output even if no Site Icon is set in Customizer. */
add_action( 'wp_head', function () {
	if ( has_site_icon() ) { return; }
	echo implode( "\n", prego_icon_tags() ) . "\n"; // phpcs:ignore
}, 99 );
