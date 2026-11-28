<?php
/**
 * Product search: ranked suggestions (REST) + better result pages + the search form.
 *
 * @package Prego
 */

defined( 'ABSPATH' ) || exit;

/** Normalise a query into lowercase search words (light plural stemming, a few synonyms). */
function prego_search_words( $q ) {
	$q   = strtolower( wp_strip_all_tags( (string) $q ) );
	$q   = str_replace( array( 't shirt', 'tshirt', 't-shirts', 'tees', 'tee ' ), array( 't-shirt', 't-shirt', 't-shirt', 't-shirt', 't-shirt ' ), $q . ' ' );
	$q   = preg_replace( '/[^a-z0-9\-\s]/', ' ', $q );
	$syn = array( 'hoody' => 'hoodie', 'hoodys' => 'hoodie', 'trouser' => 'pant', 'trousers' => 'pant', 'sweatshirt' => 'sweat shirt', 'singlet' => 'tank' );
	$out = array();
	foreach ( preg_split( '/\s+/', trim( $q ) ) as $w ) {
		if ( '' === $w || in_array( $w, array( 'custom', 'for', 'and', 'the', 'with', 'of', 'a', 'in' ), true ) ) {
			continue;
		}
		$w = isset( $syn[ $w ] ) ? $syn[ $w ] : $w;
		if ( strlen( $w ) > 3 && 's' === substr( $w, -1 ) && 'ss' !== substr( $w, -2 ) ) {
			$w = substr( $w, 0, -1 );
		}
		foreach ( explode( ' ', $w ) as $p ) {
			$out[] = $p;
		}
	}
	return array_values( array_unique( $out ) );
}

/** Score a title against the words: whole-word hits beat partial hits; a full phrase hit wins. */
function prego_search_score( $title, $words, $phrase ) {
	$t = strtolower( $title );
	$s = 0;
	foreach ( $words as $w ) {
		if ( preg_match( '/\b' . preg_quote( $w, '/' ) . '/', $t ) ) {
			$s += 10;
		} elseif ( false !== strpos( $t, $w ) ) {
			$s += 3;
		}
	}
	if ( $phrase && false !== strpos( $t, $phrase ) ) {
		$s += 15;
	}
	return $s - strlen( $t ) / 60;
}

function prego_search_suggest( WP_REST_Request $req ) {
	$raw   = substr( (string) $req->get_param( 'q' ), 0, 80 );
	$words = prego_search_words( $raw );
	if ( ! $words ) {
		return array( 'q' => $raw, 'total' => 0, 'cats' => array(), 'products' => array() );
	}
	$ck = 'prego_sq2_' . md5( implode( ' ', $words ) );
	$hit = get_transient( $ck );
	if ( false !== $hit ) {
		return $hit;
	}
	global $wpdb;
	$phrase = implode( ' ', $words );
	$like   = array();
	foreach ( $words as $w ) {
		$like[] = $wpdb->prepare( 'post_title LIKE %s', '%' . $wpdb->esc_like( $w ) . '%' );
	}
	$base = "SELECT ID, post_title FROM {$wpdb->posts} WHERE post_type = 'product' AND post_status = 'publish' AND ";
	$rows = $wpdb->get_results( $base . '(' . implode( ' AND ', $like ) . ') LIMIT 400' ); // phpcs:ignore
	$total = count( $rows );
	foreach ( $rows as $r ) {
		$r->score = prego_search_score( $r->post_title, $words, $phrase );
	}
	usort( $rows, function ( $a, $b ) { return $b->score <=> $a->score; } );

	$products = array();
	foreach ( array_slice( $rows, 0, 6 ) as $r ) {
		$cats       = wp_get_post_terms( $r->ID, 'product_cat', array( 'fields' => 'names' ) );
		$products[] = array(
			'title' => preg_replace( '/^custom\s+/i', '', function_exists( 'prego_clean_title' ) ? prego_clean_title( $r->post_title ) : $r->post_title ),
			'url'   => get_permalink( $r->ID ),
			'img'   => (string) get_the_post_thumbnail_url( $r->ID, 'thumbnail' ),
			'cat'   => is_array( $cats ) && $cats ? end( $cats ) : '',
		);
	}

	$cats  = array();
	$terms = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => true ) );
	foreach ( is_array( $terms ) ? $terms : array() as $t ) {
		$name = strtolower( $t->name );
		$all  = true;
		foreach ( $words as $w ) {
			if ( false === strpos( $name, $w ) ) { $all = false; break; }
		}
		if ( ! $all || 'uncategorized' === $t->slug ) {
			continue;
		}
		$img = '';
		if ( preg_match( '/src="([^"]+)"/', (string) prego_term_thumb( $t, 'thumbnail' ), $m ) ) {
			$img = html_entity_decode( $m[1] );
		}
		$parent = $t->parent ? get_term( $t->parent, 'product_cat' ) : null;
		$cats[] = array(
			'name'   => prego_term_name( $t ),
			'url'    => get_term_link( $t ),
			'img'    => $img,
			'count'  => prego_term_count( $t ),
			'parent' => $parent && ! is_wp_error( $parent ) ? prego_term_name( $parent ) : '',
			'score'  => prego_search_score( $t->name, $words, $phrase ) + prego_term_count( $t ) / 100,
		);
	}
	usort( $cats, function ( $a, $b ) { return $b['score'] <=> $a['score']; } );
	$cats = array_map( function ( $c ) { unset( $c['score'] ); return $c; }, array_slice( $cats, 0, 4 ) );

	$res = array( 'q' => $raw, 'total' => $total, 'cats' => $cats, 'products' => $products );
	set_transient( $ck, $res, HOUR_IN_SECONDS );
	return $res;
}

add_action( 'rest_api_init', function () {
	register_rest_route( 'prego/v1', '/search', array(
		'methods'             => 'GET',
		'callback'            => 'prego_search_suggest',
		'permission_callback' => '__return_true',
		'args'                => array( 'q' => array( 'type' => 'string', 'required' => true ) ),
	) );
} );

/** Full results page: same word handling, titles and excerpts only. */
add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() || ! $q->is_main_query() || ! $q->is_search() ) {
		return;
	}
	$pt = $q->get( 'post_type' );
	if ( 'product' !== $pt && ! ( is_array( $pt ) && in_array( 'product', $pt, true ) ) ) {
		return;
	}
	$GLOBALS['prego_raw_s'] = (string) $q->get( 's' );
	$words = prego_search_words( $q->get( 's' ) );
	if ( $words ) {
		$q->set( 's', implode( ' ', $words ) );
		$q->set( 'search_columns', array( 'post_title', 'post_excerpt' ) );
	}
} );

/** Popular lines for the empty state: the biggest sub-lines across the catalog. */
function prego_search_popular() {
	$pop = get_transient( 'prego_search_pop' );
	if ( false !== $pop ) {
		return $pop;
	}
	$pop   = array();
	$terms = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => true, 'parent__not_in' => array( 0 ) ) );
	$terms = is_array( $terms ) ? array_filter( $terms, function ( $t ) { return $t->parent > 0; } ) : array();
	usort( $terms, function ( $a, $b ) { return prego_term_count( $b ) <=> prego_term_count( $a ); } );
	foreach ( array_slice( $terms, 0, 8 ) as $t ) {
		$pop[] = array( 'name' => prego_term_name( $t ), 'url' => get_term_link( $t ) );
	}
	set_transient( 'prego_search_pop', $pop, DAY_IN_SECONDS );
	return $pop;
}

/** The search form (header, mobile overlay, drawer). */
function prego_search_form( $id = 'pg-hs', $variant = 'header' ) {
	$ph = 'header' === $variant ? __( 'Search 1,700+ styles: hoodies, jerseys, leather jackets…', 'prego' ) : __( 'Search hoodies, jerseys, jackets…', 'prego' );
	$x  = '<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>';
	return '<form role="search" method="get" class="pg-sb pg-sb--' . esc_attr( $variant ) . '" action="' . esc_url( home_url( '/' ) ) . '" data-pg-search2 data-api="' . esc_url( rest_url( 'prego/v1/search' ) ) . '" data-pop="' . esc_attr( wp_json_encode( prego_search_popular() ) ) . '">'
		. '<label class="screen-reader-text" for="' . esc_attr( $id ) . '">' . esc_html__( 'Search products', 'prego' ) . '</label>'
		. '<div class="pg-sb__field">' . prego_icon( 'search' )
		. '<input id="' . esc_attr( $id ) . '" class="pg-sb__input" type="search" name="s" value="' . esc_attr( isset( $GLOBALS['prego_raw_s'] ) ? wp_unslash( $GLOBALS['prego_raw_s'] ) : get_search_query() ) . '" placeholder="' . esc_attr( $ph ) . '" autocomplete="off" autocapitalize="off" spellcheck="false" enterkeyhint="search" role="combobox" aria-autocomplete="list" aria-expanded="false" aria-controls="' . esc_attr( $id ) . '-list">'
		. '<button type="button" class="pg-sb__clear" aria-label="' . esc_attr__( 'Clear search', 'prego' ) . '" hidden>' . $x . '</button></div>'
		. '<input type="hidden" name="post_type" value="product">'
		. '<button type="submit" class="pg-sb__go">' . prego_icon( 'search' ) . '<span>' . esc_html__( 'Search', 'prego' ) . '</span></button>'
		. '<div class="pg-sb__panel" id="' . esc_attr( $id ) . '-list" role="listbox" aria-label="' . esc_attr__( 'Search suggestions', 'prego' ) . '" hidden></div>'
		. '<p class="screen-reader-text" aria-live="polite" data-pg-sb-status></p>'
		. '</form>';
}
