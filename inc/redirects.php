<?php
/**
 * 301s for URLs indexed from the previous pregoindustries.com site.
 * Extra rules: Tools → Prego Setup → Redirects (one "old-path new-path" per line).
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function prego_norm_path( $p ) {
	$p = strtolower( rawurldecode( (string) $p ) );
	$p = preg_replace( '#\.(html?|php)$#', '', trim( $p, '/' ) );
	return trim( $p, '/' );
}

function prego_redirect_map() {
	$map = array(
		'about/return-&-refund-policy'  => '/about/return-refund-policy/',
		'about/return-and-refund-policy'=> '/about/return-refund-policy/',
		'about/refund-policy'           => '/about/return-refund-policy/',
		'about/return-policy'           => '/about/return-refund-policy/',
		'about/privacy-policy'          => '/about/privacy-policy/',
		'about/terms-&-conditions'      => '/about/terms-conditions/',
		'about/terms-and-conditions'    => '/about/terms-conditions/',
		'about/terms-of-service'        => '/about/terms-conditions/',
		'about/shipping-policy'         => '/about/shipping-policy/',
		'about/shipping-&-delivery'     => '/about/shipping-policy/',
		'about-us'                      => '/about/',
		'index'                         => '/',
		'home'                          => '/',
		'contact-us'                    => '/contact/',
		'shop'                          => '/products/',
		'catalogue'                     => '/catalog/',
		'faq'                           => '/faqs/',
		'career'                        => '/careers/',
	);
	$custom = (string) get_option( 'prego_redirects', '' );
	foreach ( preg_split( '/\r\n|\r|\n/', $custom ) as $line ) {
		$parts = preg_split( '/\s+/', trim( $line ) );
		if ( count( $parts ) >= 2 && '#' !== $parts[0][0] ) {
			$map[ prego_norm_path( wp_parse_url( $parts[0], PHP_URL_PATH ) ) ] = $parts[1];
		}
	}
	return $map;
}

add_action( 'template_redirect', function () {
	if ( ! is_404() ) { return; }
	$req  = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '';
	$path = prego_norm_path( wp_parse_url( $req, PHP_URL_PATH ) );
	if ( '' === $path ) { return; }
	$map = prego_redirect_map();
	$to  = isset( $map[ $path ] ) ? $map[ $path ] : '';

	if ( ! $to ) {
		$last = sanitize_title( str_replace( '&', 'and', basename( $path ) ) );
		// Old /about/<anything> → matching child page of About, else About.
		if ( 0 === strpos( $path, 'about/' ) ) {
			$p  = get_page_by_path( 'about/' . $last );
			$p  = $p ? $p : get_page_by_path( 'about/' . str_replace( '-and-', '-', $last ) );
			$to = $p ? get_permalink( $p ) : '/about/';
		} elseif ( $last ) {
			$p = get_page_by_path( $last );
			if ( $p ) {
				$to = get_permalink( $p );
			} elseif ( taxonomy_exists( 'product_cat' ) && ( $t = get_term_by( 'slug', $last, 'product_cat' ) ) ) {
				$to = get_term_link( $t );
			} elseif ( post_type_exists( 'product' ) && ( $pr = get_page_by_path( $last, OBJECT, 'product' ) ) ) {
				$to = get_permalink( $pr );
			}
		}
	}
	if ( $to && ! is_wp_error( $to ) ) {
		if ( 0 === strpos( $to, '/' ) ) { $to = home_url( $to ); }
		if ( untrailingslashit( $to ) !== untrailingslashit( home_url( $req ) ) ) {
			wp_safe_redirect( $to, 301, 'Prego legacy' );
			exit;
		}
	}
}, 1 );
