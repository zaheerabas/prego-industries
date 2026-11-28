<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Theme option with default (stored as theme_mod). */
function prego_opt( $key ) {
	$defaults = array(
		'company'    => 'Prego Industries',
		'tagline'    => 'Apparel, Sportswear & Leather Manufacturer',
		'email'      => 'info@pregoindustries.com',
		'quote_email'=> get_option( 'admin_email' ),
		'phone'      => '+92 319 2225981',
		'whatsapp'   => '923192225981',
		'address'    => 'Bheri Main Stop, Marakiwal, Sialkot, Punjab, Pakistan',
		'alibaba'    => 'https://pregoindustries.trustpass.alibaba.com/',
		'facebook'   => '',
		'instagram'  => '',
		'linkedin'   => '',
		'hours'      => 'Mon–Sat, 9:00–18:00 (PKT)',
		'rfq_mode'   => 1,
	);
	$val = get_theme_mod( 'prego_' . $key, null );
	if ( null === $val || '' === $val ) {
		return isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	}
	return $val;
}

function prego_wa_link( $text = '' ) {
	$num = preg_replace( '/\D+/', '', prego_opt( 'whatsapp' ) );
	$url = 'https://wa.me/' . $num;
	if ( $text ) { $url .= '?text=' . rawurlencode( $text ); }
	return $url;
}

/** Inline SVG icons (no external deps). */
function prego_icon( $name ) {
	$i = array(
		'wa'     => '<path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4.2-.4.7-1.4.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a.9.9 0 0 0-.7.3 2.8 2.8 0 0 0-.9 2.1 4.9 4.9 0 0 0 1 2.6 11.2 11.2 0 0 0 4.3 3.8c1.6.7 2.2.7 3 .6a2.6 2.6 0 0 0 1.7-1.2 2.1 2.1 0 0 0 .2-1.2c-.1-.1-.3-.2-.5-.3z" fill="currentColor"/>',
		'search' => '<circle cx="11" cy="11" r="7" fill="none" stroke="currentColor" stroke-width="2"/><path d="m20 20-4-4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>',
		'menu'   => '<path d="M3 6h18M3 12h18M3 18h18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>',
		'close'  => '<path d="M6 6l12 12M18 6 6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>',
		'arrow'  => '<path d="M5 12h14m-6-6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>',
		'mail'   => '<rect x="3" y="5" width="18" height="14" rx="2" fill="none" stroke="currentColor" stroke-width="2"/><path d="m3 7 9 6 9-6" fill="none" stroke="currentColor" stroke-width="2"/>',
		'phone'  => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>',
		'pin'    => '<path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="10" r="2.5" fill="none" stroke="currentColor" stroke-width="2"/>',
		'check'  => '<path d="m5 12 5 5 9-10" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>',
		'box'    => '<path d="M3 7.5 12 3l9 4.5v9L12 21l-9-4.5z M3 7.5 12 12l9-4.5M12 12v9" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>',
	);
	if ( ! isset( $i[ $name ] ) ) { return ''; }
	return '<svg class="pg-icon pg-icon--' . esc_attr( $name ) . '" viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false">' . $i[ $name ] . '</svg>';
}

/** True when the current singular post is built with Elementor. */
function prego_is_elementor( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	if ( ! $post_id || ! did_action( 'elementor/loaded' ) ) { return false; }
	$doc = \Elementor\Plugin::$instance->documents->get( $post_id );
	return $doc && $doc->is_built_with_elementor();
}

/** Top-level product categories sorted by size (cached per request). */
function prego_top_cats() {
	static $cats = null;
	if ( null !== $cats ) { return $cats; }
	$cats = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => 0, 'hide_empty' => true, 'exclude' => get_option( 'default_product_cat' ) ) );
	if ( ! $cats || is_wp_error( $cats ) ) { $cats = array(); return $cats; }
	usort( $cats, function ( $x, $y ) { return (int) $y->count - (int) $x->count; } );
	return $cats;
}
function prego_kids( $term, $n = 0 ) {
	$k = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => $term->term_id, 'hide_empty' => true ) );
	if ( ! $k || is_wp_error( $k ) ) { return array(); }
	usort( $k, function ( $x, $y ) { return (int) $y->count - (int) $x->count; } );
	return $n ? array_slice( $k, 0, $n ) : $k;
}
function prego_term_name( $t ) { return html_entity_decode( $t->name, ENT_QUOTES ); }
function prego_term_count( $t ) {
	$n = (int) get_term_meta( $t->term_id, 'product_count_product_cat', true );
	return $n ? $n : (int) $t->count;
}
function prego_term_thumb( $t, $size = 'woocommerce_thumbnail' ) {
	$id = (int) get_term_meta( $t->term_id, 'thumbnail_id', true );
	return $id ? wp_get_attachment_image( $id, $size, false, array( 'loading' => 'lazy', 'alt' => esc_attr( prego_term_name( $t ) ) ) ) : '';
}

/** Navbar categories (desktop dropdowns with image) or mobile accordion. Cached for an hour. */
function prego_catbar_html( $mode = 'bar' ) {
	if ( ! taxonomy_exists( 'product_cat' ) ) { return ''; }
	$key  = 'prego_catbar4_' . $mode;
	$html = get_transient( $key );
	if ( false !== $html ) { return $html; }
	$cats = prego_top_cats();
	if ( ! $cats ) { return ''; }
	$chev = '<svg class="pg-chev" viewBox="0 0 24 24" width="12" height="12" aria-hidden="true"><path d="m6 9 6 6 6-6" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>';
	if ( 'mobile' === $mode ) {
		$html = '<ul class="pg-acc">';
		foreach ( $cats as $i => $c ) {
			$kids = prego_kids( $c );
			$id   = 'pg-acc-' . $c->term_id;
			$html .= '<li class="pg-acc__item"><div class="pg-acc__row"><a href="' . esc_url( get_term_link( $c ) ) . '">' . esc_html( prego_term_name( $c ) ) . ' <small>' . (int) prego_term_count( $c ) . '</small></a>';
			if ( $kids ) {
				$html .= '<button type="button" class="pg-acc__btn" aria-expanded="false" aria-controls="' . esc_attr( $id ) . '" aria-label="' . esc_attr( sprintf( __( 'Show %s types', 'prego' ), prego_term_name( $c ) ) ) . '">' . $chev . '</button></div><ul class="pg-acc__sub" id="' . esc_attr( $id ) . '" hidden>';
				foreach ( $kids as $k ) { $html .= '<li><a href="' . esc_url( get_term_link( $k ) ) . '">' . esc_html( prego_term_name( $k ) ) . '</a></li>'; }
				$html .= '</ul>';
			} else { $html .= '</div>'; }
			$html .= '</li>';
		}
		$html .= '</ul>';
	} else {
		$html = '<ul class="pg-catbar__list">';
		foreach ( array_slice( $cats, 0, 10 ) as $i => $c ) {
			$kids = prego_kids( $c, 14 );
			$html .= '<li class="pg-catbar__item' . ( $kids ? ' has-kids' : '' ) . '"><a href="' . esc_url( get_term_link( $c ) ) . '"' . ( $kids ? ' aria-haspopup="true"' : '' ) . '>' . esc_html( prego_term_name( $c ) ) . ( $kids ? $chev : '' ) . '</a>';
			if ( $kids ) {
				$html .= '<div class="pg-mega' . ( $i > 4 ? ' pg-mega--right' : '' ) . '"><div class="pg-mega__cols"><div><p class="pg-mega__h">' . esc_html( prego_term_name( $c ) ) . '</p><ul class="pg-mega__list">';
				foreach ( $kids as $k ) { $html .= '<li><a href="' . esc_url( get_term_link( $k ) ) . '">' . esc_html( prego_term_name( $k ) ) . '</a></li>'; }
				$html .= '</ul></div><a class="pg-mega__media" href="' . esc_url( get_term_link( $c ) ) . '">' . prego_term_thumb( $c ) . '<span><strong>' . esc_html( number_format_i18n( prego_term_count( $c ) ) ) . '+ ' . esc_html__( 'styles', 'prego' ) . '</strong>' . esc_html__( 'View all', 'prego' ) . '</span></a></div></div>';
			}
			$html .= '</li>';
		}
		$html .= '</ul>';
	}
	set_transient( $key, $html, HOUR_IN_SECONDS );
	return $html;
}

/** "All Categories" panel: every product line with its top sub-categories. */
function prego_allcats_html() {
	$html = get_transient( 'prego_allcats3' );
	if ( false !== $html ) { return $html; }
	$html = '<div class="pg-wrap"><div class="pg-allcats__grid">';
	foreach ( prego_top_cats() as $c ) {
		$html .= '<div class="pg-allcats__col"><a class="pg-allcats__top" href="' . esc_url( get_term_link( $c ) ) . '"><span class="pg-allcats__img">' . prego_term_thumb( $c, 'thumbnail' ) . '</span><span>' . esc_html( prego_term_name( $c ) ) . '<small>' . esc_html( number_format_i18n( prego_term_count( $c ) ) ) . ' ' . esc_html__( 'styles', 'prego' ) . '</small></span></a>';
		$kids = prego_kids( $c, 5 );
		if ( $kids ) {
			$html .= '<ul>';
			foreach ( $kids as $k ) { $html .= '<li><a href="' . esc_url( get_term_link( $k ) ) . '">' . esc_html( prego_term_name( $k ) ) . '</a></li>'; }
			$html .= '</ul>';
		}
		$html .= '</div>';
	}
	$html .= '</div><p class="pg-allcats__foot"><a href="' . esc_url( home_url( '/catalog/' ) ) . '">' . esc_html__( 'Browse the full catalogue', 'prego' ) . '</a> <a href="' . esc_url( home_url( '/oem-private-label/' ) ) . '">' . esc_html__( 'Have your own design? OEM & private label', 'prego' ) . '</a></p></div>';
	set_transient( 'prego_allcats3', $html, HOUR_IN_SECONDS );
	return $html;
}
function prego_flush_menu_cache() { foreach ( array( 'prego_catbar3_bar', 'prego_catbar3_mobile', 'prego_catbar4_bar', 'prego_catbar4_mobile', 'prego_navbar5', 'prego_allcats5', 'prego_allcats3', 'prego_catbar_bar', 'prego_catbar_mobile' ) as $k ) { delete_transient( $k ); } }
add_action( 'edited_product_cat', 'prego_flush_menu_cache' );
add_action( 'created_product_cat', 'prego_flush_menu_cache' );
add_action( 'delete_product_cat', 'prego_flush_menu_cache' );
add_action( 'after_switch_theme', 'prego_flush_menu_cache' );

/** Company links for the top bar (utility navigation). */
function prego_util_nav() {
	$cur   = untrailingslashit( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/', PHP_URL_PATH ) );
	$items = array( 'about' => __( 'About', 'prego' ), 'oem-private-label' => __( 'OEM & private label', 'prego' ), 'faqs' => __( 'FAQs', 'prego' ), 'news' => __( 'Blog', 'prego' ), 'contact' => __( 'Contact', 'prego' ) );
	$out   = '<ul class="pg-util__list">';
	foreach ( $items as $path => $label ) {
		$p = get_page_by_path( $path );
		if ( ! $p ) { continue; }
		$url  = get_permalink( $p );
		$here = untrailingslashit( (string) wp_parse_url( $url, PHP_URL_PATH ) ) === $cur;
		$out .= '<li><a href="' . esc_url( $url ) . '"' . ( $here ? ' aria-current="page"' : '' ) . '>' . esc_html( $label ) . '</a></li>';
	}
	if ( prego_opt( 'alibaba' ) ) {
		$logo  = prego_alibaba_logo();
		$label = $logo ? $logo . '<span>' . esc_html__( 'store', 'prego' ) . '</span>' : esc_html__( 'Alibaba store', 'prego' );
		$out  .= '<li><a class="pg-alibaba" href="' . esc_url( prego_opt( 'alibaba' ) ) . '" target="_blank" rel="noopener" aria-label="' . esc_attr__( 'Our store on Alibaba.com (opens in a new tab)', 'prego' ) . '">' . $label . '</a></li>';
	}
	return $out . '</ul>';
}

/** The Alibaba.com logo uploaded in the Customizer as an <img>, or '' when none is set. */
function prego_alibaba_logo( $class = 'pg-ali-logo' ) {
	$id = (int) get_theme_mod( 'prego_alibaba_logo' );
	return $id ? wp_get_attachment_image( $id, 'medium', false, array( 'class' => $class, 'alt' => 'Alibaba.com', 'loading' => 'lazy', 'decoding' => 'async' ) ) : '';
}

/** Clean Alibaba-style product titles. */
function prego_clean_title( $t ) {
	$t = html_entity_decode( wp_strip_all_tags( $t ), ENT_QUOTES, 'UTF-8' );
	$t = preg_replace( '/\s*PREGO\s+INDUSTRIES\s*$/i', '', $t );
	$t = preg_replace( '/\s*[-–]?\s*Pakistan\s+Made\b/i', '', $t );
	$t = str_replace( array( ' | ', '|' ), array( ' – ', ' – ' ), $t );
	$t = preg_replace( '/\s{2,}/', ' ', $t );
	return trim( $t, " -–" );
}

/* ------------------------------------------------------------------
 * Mega menus v5: picture tiles per sub-line (images load on first open).
 * ---------------------------------------------------------------- */
function prego_styles_label( $n ) {
	/* translators: %s: number of styles */
	return sprintf( _n( '%s style', '%s styles', $n, 'prego' ), number_format_i18n( $n ) );
}

function prego_defer_img( $img ) {
	return $img ? str_replace( array( ' src=', ' srcset=', ' sizes=' ), array( ' data-src=', ' data-srcset=', ' data-sizes=' ), $img ) : '';
}

function prego_mega_tiles( $term, $limit = 12 ) {
	$kids = prego_kids( $term, $limit );
	if ( ! $kids ) {
		return '';
	}
	$out = '<ul class="pg-tiles">';
	foreach ( $kids as $k ) {
		$n    = prego_term_count( $k );
		$out .= '<li><a href="' . esc_url( get_term_link( $k ) ) . '"><span class="pg-tiles__img">' . prego_defer_img( prego_term_thumb( $k, 'thumbnail' ) ) . '</span><span class="pg-tiles__name">' . esc_html( prego_term_name( $k ) ) . '</span>' . ( $n ? '<span class="pg-tiles__n">' . esc_html( prego_styles_label( $n ) ) . '</span>' : '' ) . '</a></li>';
	}
	return $out . '</ul>';
}

function prego_mega_head( $c ) {
	$n   = prego_term_count( $c );
	$url = esc_url( get_term_link( $c ) );
	return '<div class="pg-mhead"><p class="pg-mhead__t"><a href="' . $url . '">' . esc_html( prego_term_name( $c ) ) . '</a></p>' . ( $n ? '<span class="pg-mhead__n">' . esc_html( prego_styles_label( $n ) ) . '</span>' : '' ) . '<a class="pg-mhead__all" href="' . $url . '">' . esc_html__( 'View all', 'prego' ) . '</a></div>';
}

function prego_mega_aside() {
	$wa = prego_wa_link();
	return '<div class="pg-maside"><p class="pg-maside__t">' . esc_html__( 'Made under your label', 'prego' ) . '</p><p>' . esc_html__( 'Send a sketch, tech pack or reference photo. We make a sample before bulk production.', 'prego' ) . '</p><button type="button" class="pg-btn pg-btn--primary" data-pg-quote-open>' . esc_html__( 'Request a quote', 'prego' ) . '</button>' . ( $wa ? '<a class="pg-maside__wa" href="' . esc_url( $wa ) . '" target="_blank" rel="noopener">' . esc_html__( 'Chat on WhatsApp', 'prego' ) . '</a>' : '' ) . '</div>';
}

/** Navy product bar: first 10 lines, each with a full-width tile panel. */
function prego_navbar_html() {
	$html = get_transient( 'prego_navbar5' );
	if ( false !== $html ) {
		return $html;
	}
	$chev = '<svg class="pg-chev" viewBox="0 0 24 24" width="12" height="12" aria-hidden="true"><path d="m6 9 6 6 6-6" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>';
	$html = '<ul class="pg-catbar__list">';
	foreach ( array_slice( prego_top_cats(), 0, 10 ) as $c ) {
		$tiles = prego_mega_tiles( $c, 12 );
		$html .= '<li class="pg-catbar__item' . ( $tiles ? ' has-kids' : '' ) . '"><a href="' . esc_url( get_term_link( $c ) ) . '"' . ( $tiles ? ' aria-haspopup="true"' : '' ) . '>' . esc_html( prego_term_name( $c ) ) . ( $tiles ? $chev : '' ) . '</a>';
		if ( $tiles ) {
			$html .= '<div class="pg-mega pg-mega--wide"><div class="pg-mega__main">' . prego_mega_head( $c ) . $tiles . '</div>' . prego_mega_aside() . '</div>';
		}
		$html .= '</li>';
	}
	$html .= '</ul>';
	set_transient( 'prego_navbar5', $html, DAY_IN_SECONDS );
	return $html;
}

/** All Categories: line list on the left, the hovered line's sub-lines on the right. */
function prego_allcats2_html() {
	$html = get_transient( 'prego_allcats5' );
	if ( false !== $html ) {
		return $html;
	}
	$nav   = '';
	$panes = '';
	foreach ( array_values( prego_top_cats() ) as $i => $c ) {
		$n      = prego_term_count( $c );
		$url    = esc_url( get_term_link( $c ) );
		$nav   .= '<li><a class="pg-ac__cat' . ( 0 === $i ? ' is-active' : '' ) . '" href="' . $url . '" data-pg-ac="' . $i . '"><span class="pg-ac__img">' . prego_defer_img( prego_term_thumb( $c, 'thumbnail' ) ) . '</span><span class="pg-ac__name">' . esc_html( prego_term_name( $c ) ) . '</span>' . ( $n ? '<span class="pg-ac__n">' . esc_html( number_format_i18n( $n ) ) . '</span>' : '' ) . '</a></li>';
		$tiles  = prego_mega_tiles( $c, 20 );
		$panes .= '<div class="pg-ac__pane" data-pg-ac-pane="' . $i . '"' . ( 0 === $i ? '' : ' hidden' ) . '>' . prego_mega_head( $c ) . ( $tiles ? $tiles : '<p class="pg-ac__empty"><a href="' . $url . '">' . esc_html( sprintf( __( 'See all %1$s in %2$s', 'prego' ), prego_styles_label( $n ), prego_term_name( $c ) ) ) . '</a></p>' ) . '</div>';
	}
	$html = '<div class="pg-wrap"><div class="pg-ac"><ul class="pg-ac__nav">' . $nav . '</ul><div class="pg-ac__panes">' . $panes . '</div>' . prego_mega_aside() . '</div></div>';
	set_transient( 'prego_allcats5', $html, DAY_IN_SECONDS );
	return $html;
}
