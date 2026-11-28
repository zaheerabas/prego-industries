<?php
/**
 * Legacy URLs from the previous static pregoindustries.com catalog:
 *   /products/category.html?category=X
 *   /products/subcategory.html?category=X&subcategory=Y
 *   /products/tags.html?tag=Z
 *   /products/product.html?sku=PI-XX00-000
 * Each is 301-redirected to the closest WooCommerce category or product.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function prego_legacy_cat_alias() {
	return array(
		// old category / subcategory name => new product_cat name
		'casual wear' => 'Casual Wear', 'sports wear' => 'Sports Wear', 'fitness wear' => 'Fitness Wear',
		'leather goods' => 'Leather Products', 'jacket collection' => 'Jackets', 'martial arts' => 'Boxing MMA',
		'tactical wear' => 'Working Wear',
		'baseball' => 'Baseball Jersey', 'soccer' => 'Soccer Uniform', 'tennis' => 'Tennis Wear', 'basketball' => 'Basketball Uniform',
		'volleyball' => 'Volleyball Uniform', 'taekwondo' => 'Karate Uniform', 'karate' => 'Karate Uniform', 'boxing' => 'Boxing MMA',
		'tracksuit' => 'Tracksuits', 'lacrosse' => 'Sports Wear', 'rugby' => 'Rugby Uniform', 'hoodies' => 'Men Hoodies', 'mma' => 'MMA Shorts',
		'ice hockey' => 'Ice Hockey Uniform', 'polo shirt' => 'Polo Shirts', 'leather vests' => 'Men Leather Vest', 'leather jackets' => 'Leather Jackets',
		'jiu jitsu' => 'Jiu Jitsu Uniform', 'sports bra' => 'Sports Bra', 'american football' => 'American Football Uniform',
		'bubble jackets' => 'Puffer Jackets', 'tank top' => 'Men Tank Top', 'softball jackets' => 'Men Varsity Jackets', 'cargo pants' => 'Men Cargo Shorts',
		'muay thai' => 'MMA Shorts', 'brazilian suits' => 'Jiu Jitsu Uniform', 'judo suit' => 'Jiu Jitsu Uniform', 'leather skirts' => 'Leather Products',
		'shorts' => 'Men Compression Shorts', 'sweatshirt' => 'Sweat Shirt', 'leggings' => 'Leggings', 'rashguard' => 'Men Rash Guards',
		'men bottom' => 'Men Bottom', 'tactical shorts' => 'Working Wear', 'combat shirt' => 'Working Wear', 'combat shirts' => 'Working Wear',
		'tactical pants' => 'Working Wear', 'backpacks' => 'Bags', 'tactical jackets' => 'Jackets', 'tactical vests' => 'Work Vest',
		// old tags
		'unisex hoodie' => 'Men Hoodies', 'gym activewear' => 'Fitness Wear', 'custom apparel' => 'Casual Wear', 'luxury streetwear' => 'Casual Wear',
		'gym clothing' => 'Fitness Wear', 'rhinestone sweatshirt' => 'Sweat Shirt', 'puffer jacket' => 'Puffer Jackets', 'streetwear hoodie' => 'Men Hoodies',
		'fleece hoodie' => 'Pullover Hoodies', 'duty wear' => 'Working Wear', 'team baseball wear' => 'Baseball Jersey', 'oem sports apparel' => 'Sports Wear',
		'moisture wicking polo' => 'Polo Shirts', 'elite football wear' => 'American Football Uniform', 'thick cotton tshirt' => 'T-shirts',
		'oem baseball apparel manufacturer' => 'Baseball Jersey',
	);
}

/** Find a product_cat by (aliased) name; falls back to the best "contains" match. */
function prego_legacy_find_cat( $name ) {
	$name = trim( wp_strip_all_tags( (string) $name ) );
	if ( '' === $name ) { return null; }
	$alias = prego_legacy_cat_alias();
	$key   = strtolower( $name );
	$look  = isset( $alias[ $key ] ) ? $alias[ $key ] : $name;
	$t = get_term_by( 'name', $look, 'product_cat' );
	if ( $t ) { return $t; }
	$t = get_term_by( 'slug', sanitize_title( $look ), 'product_cat' );
	if ( $t ) { return $t; }
	$like = get_terms( array( 'taxonomy' => 'product_cat', 'name__like' => $look, 'hide_empty' => true, 'orderby' => 'count', 'order' => 'DESC', 'number' => 1 ) );
	return ( $like && ! is_wp_error( $like ) ) ? $like[0] : null;
}

/** Old SKU prefix → category (PI-CW03-005 etc). */
function prego_legacy_sku_cat( $sku ) {
	$map = array(
		'CW01' => 'Men Hoodies', 'CW02' => 'Tracksuits', 'CW03' => 'Sweat Shirt', 'CW' => 'Casual Wear',
		'SW01' => 'American Football Uniform', 'SW02' => 'Basketball Uniform', 'SW03' => 'Baseball Jersey', 'SW04' => 'Soccer Uniform', 'SW' => 'Sports Wear',
		'FW02' => 'Leggings', 'FW03' => 'Women Tank Top', 'FW06' => 'Men Rash Guards', 'FW' => 'Fitness Wear',
		'MA04' => 'Karate Uniform', 'MA06' => 'Boxing MMA', 'MA07' => 'MMA Shorts', 'MA' => 'Boxing MMA',
		'TW03' => 'Bags', 'TW' => 'Working Wear', 'LG01' => 'Men Leather Vest', 'LG' => 'Leather Products',
		'JC03' => 'Men Varsity Jackets', 'JC' => 'Jackets', '204' => 'T-shirts', '205' => 'Polo Shirts',
	);
	if ( preg_match( '/^PI-([A-Z]*\d*)/i', $sku, $m ) ) {
		$code = strtoupper( $m[1] );
		foreach ( array( $code, preg_replace( '/\d+$/', '', $code ) ) as $c ) {
			if ( $c && isset( $map[ $c ] ) ) { return prego_legacy_find_cat( $map[ $c ] ); }
		}
	}
	return null;
}

/** Known titles of indexed old products (from Google) → used to find the closest new product. */
function prego_legacy_sku_titles() {
	return array(
		'PI-CW03-005' => 'Acid Wash Vintage Sweatshirt', 'PI-204-012' => 'Graphic Print Streetwear T-Shirt', 'PI-205-015' => 'Long Sleeve Polo Shirt',
		'PI-CW03-006' => 'Rhinestone Sweatshirt', 'PI-SW03-001' => 'Baseball Uniform', 'PI-CW03-014' => 'Oversized Acid Wash Sweatshirt',
		'PI-SW02-005' => 'Basketball Uniform', 'PI-SW01-003' => 'American Football Uniform', 'PI-MA06-002' => 'Boxing Uniform',
		'PI-LG01-003' => 'Biker Leather Vest', 'PI-TW01-002' => 'Tactical Pants', 'PI-SW04-013' => 'Soccer Uniform',
		'PI-CW01-016' => 'Rhinestone Embroidered Hoodie', 'PI-FW06-005' => 'Compression Rashguard', 'PI-SW02-019' => 'Basketball Uniform',
		'PI-SW04-001' => 'Soccer Uniform', 'PI-MA04-001' => 'Taekwondo', 'PI-SW01-014' => 'American Football Jersey',
		'PI-FW02-008' => 'High Waist Leggings', 'PI-TW03-001' => 'Tactical Backpack', 'PI-FW03-034' => 'Yoga Tank Top',
		'PI-MA07-001' => 'Muay Thai Shorts', 'PI-CW02-011' => 'Acid Wash Tracksuit', 'PI-JC03-003' => 'Softball Jacket',
		'PI-SW03-012' => 'Baseball Uniform',
	);
}

function prego_legacy_find_product( $title, $term = null ) {
	$words = array_values( array_filter( preg_split( '/\s+/', strtolower( preg_replace( '/[^a-z0-9 ]/i', ' ', $title ) ) ) ) );
	while ( count( $words ) >= 2 ) {
		$qa = array( 'post_type' => 'product', 'post_status' => 'publish', 's' => implode( ' ', $words ), 'posts_per_page' => 1, 'fields' => 'ids', 'no_found_rows' => true );
		if ( $term ) { $qa['tax_query'] = array( array( 'taxonomy' => 'product_cat', 'terms' => $term->term_id, 'include_children' => true ) ); }
		$q = new WP_Query( $qa );
		if ( $q->posts ) { return (int) $q->posts[0]; }
		array_shift( $words );
	}
	return 0;
}

function prego_legacy_target( $type, $args ) {
	$shop = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
	switch ( $type ) {
		case 'category':
			$t = prego_legacy_find_cat( isset( $args['category'] ) ? $args['category'] : '' );
			return $t ? get_term_link( $t ) : $shop;
		case 'subcategory':
			$t = prego_legacy_find_cat( isset( $args['subcategory'] ) ? $args['subcategory'] : '' );
			if ( ! $t ) { $t = prego_legacy_find_cat( isset( $args['category'] ) ? $args['category'] : '' ); }
			return $t ? get_term_link( $t ) : $shop;
		case 'tags':
			$tag = isset( $args['tag'] ) ? sanitize_text_field( $args['tag'] ) : '';
			$t   = $tag ? prego_legacy_find_cat( $tag ) : null;
			if ( $t ) { return get_term_link( $t ); }
			return $tag ? add_query_arg( array( 's' => $tag, 'post_type' => 'product' ), home_url( '/' ) ) : $shop;
		case 'product':
			$sku = strtoupper( isset( $args['sku'] ) ? sanitize_text_field( $args['sku'] ) : '' );
			if ( ! $sku ) { return $shop; }
			$cache = get_option( 'prego_legacy_sku_map', array() );
			if ( ! empty( $cache[ $sku ] ) && get_post_status( $cache[ $sku ] ) === 'publish' ) { return get_permalink( $cache[ $sku ] ); }
			$titles = prego_legacy_sku_titles();
			$term   = prego_legacy_sku_cat( $sku );
			$pid    = isset( $titles[ $sku ] ) ? prego_legacy_find_product( $titles[ $sku ], $term ) : 0;
			if ( ! $pid && isset( $titles[ $sku ] ) ) { $pid = prego_legacy_find_product( $titles[ $sku ] ); }
			if ( $pid ) {
				$cache[ $sku ] = $pid;
				update_option( 'prego_legacy_sku_map', $cache, false );
				return get_permalink( $pid );
			}
			return $term ? get_term_link( $term ) : $shop;
	}
	return '';
}

add_action( 'template_redirect', function () {
	$req  = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '';
	$path = strtolower( trim( (string) wp_parse_url( $req, PHP_URL_PATH ), '/' ) );
	if ( ! preg_match( '#^products/(category|subcategory|tags|product)\.html$#', $path, $m ) ) { return; }
	$args = array();
	wp_parse_str( (string) wp_parse_url( $req, PHP_URL_QUERY ), $args );
	$to = prego_legacy_target( $m[1], $args );
	if ( $to && ! is_wp_error( $to ) ) {
		wp_safe_redirect( $to, 301, 'Prego legacy catalog' );
		exit;
	}
}, 0 );
