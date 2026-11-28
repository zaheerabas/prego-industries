<?php
/**
 * SEO content engine: clean product names, unique descriptions, Yoast meta,
 * category copy, schema enrichment. Runs in batches from Tools → Prego Setup.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
require_once PREGO_DIR . '/inc/seo-library.php';

/* ------------------------------------------------------------------ helpers */
function prego_seo_trim( $s, $max ) {
	$s = trim( preg_replace( '/\s+/', ' ', $s ) );
	if ( mb_strlen( $s ) <= $max ) { return $s; }
	$cut = mb_substr( $s, 0, $max + 1 );
	$cut = mb_substr( $cut, 0, (int) mb_strrpos( $cut, ' ' ) );
	return rtrim( $cut, " ,;:-–|&" );
}
function prego_seo_strip_tail( $s ) {
	$stop = '(with|for|and|&|in|of|the|a|an|to|on|by|or|plus|-|–)';
	return trim( preg_replace( '/(\s+' . $stop . ')+$/i', '', trim( $s ) ) );
}

function prego_seo_clean_name( $raw ) {
	$t = prego_clean_title( $raw );
	$t = preg_replace( '/\b(19|20)\d{2}\b/', ' ', $t );
	$junk = array( '(reasonable|best|low|good|competitive|factory) prices?', 'price', 'made in pakistan', 'new arrivals?', 'hot sal(e|ing)', 'best sell(ing|er)', 'high[- ]quality', 'top quality', 'good quality', 'premium quality', 'latest designs?', 'new (style|design)s?', 'factory (price|direct|outlet|wholesale)', 'free shipping', 'ready to ship', 'in stock', 'low moq', 'most popular', 'own logo', 'your logo', 'custom(ized|ised)? logo', 'with logo', 'oem\s*/?\s*odm', 'oem', 'odm', 'wholesale', 'factory', 'cheap', 'latest', 'newest', 'trendy', 'fashionable', 'popular', 'prego industries', 'prego', 'pakistan', 'sialkot', 'supplier', 'manufacturers?', 'customi[sz]able', 'customi[sz]ed', 'custom made', 'personali[sz]ed', 'custom', 'new', 'hot', 'sale', 'service', 'brand', 'logo' );
	foreach ( $junk as $j ) { $x = preg_replace( '#\b' . $j . '\b#iu', ' ', $t ); if ( null !== $x ) { $t = $x; } }
	$t = preg_replace( '/[|,;\/–—_]+/u', ' ', $t );
	$t = preg_replace( '/\s-\s|\s-$|^-\s/', ' ', $t );
	$t = preg_replace( '/\(\s*\)/', ' ', $t );
	$words = preg_split( '/\s+/', trim( $t ) );
	$seen = array(); $out = array();
	foreach ( $words as $w ) {
		if ( '' === $w ) { continue; }
		$k = strtolower( trim( $w, '()&.' ) );
		if ( strlen( $k ) > 2 && isset( $seen[ $k ] ) ) { continue; }
		$seen[ $k ] = 1;
		$out[] = ( $w === strtolower( $w ) ) ? ucfirst( $w ) : $w;
	}
	$t = preg_replace( '/^(with|for|and|&|in|of|the|a|an|to)\s+/i', '', implode( ' ', $out ) );
	$t = prego_seo_strip_tail( prego_seo_trim( $t, 58 ) );
	$t = prego_seo_strip_tail( $t );
	if ( mb_strlen( $t ) < 8 ) { $t = prego_seo_strip_tail( prego_seo_trim( prego_clean_title( $raw ), 58 ) ); }
	return 'Custom ' . $t;
}

function prego_seo_attrs( $raw ) {
	$s = strtolower( $raw );
	$a = array( 'material' => array(), 'features' => array(), 'deco' => array(), 'fit' => '', 'who' => array(), 'gsm' => '' );
	$mat = array( 'genuine leather' => 'genuine leather', 'cowhide' => 'cowhide leather', 'sheepskin' => 'sheepskin leather', 'goatskin' => 'goatskin leather', 'suede' => 'suede', 'pu leather' => 'PU leather', '100% cotton' => '100% cotton', 'cotton' => 'cotton', 'french terry' => 'French terry', 'fleece' => 'fleece', 'polyester' => 'polyester', 'spandex' => 'spandex stretch', 'elastane' => 'elastane stretch', 'lycra' => 'Lycra', 'nylon' => 'nylon', 'denim' => 'denim', 'velvet' => 'velvet', 'satin' => 'satin', 'silk' => 'silk', 'mesh' => 'mesh', 'neoprene' => 'neoprene', 'canvas' => 'canvas', 'wool' => 'wool', 'bamboo' => 'bamboo', 'leather' => 'leather' );
	foreach ( $mat as $k => $v ) {
		if ( false !== strpos( $s, $k ) ) {
			if ( 'leather' === $k && preg_grep( '/leather/', $a['material'] ) ) { continue; }
			if ( 'cotton' === $k && in_array( '100% cotton', $a['material'], true ) ) { continue; }
			$a['material'][] = $v;
		}
	}
	$a['material'] = array_slice( array_unique( $a['material'] ), 0, 3 );
	if ( preg_match( '/(\d{3})\s?gsm/', $s, $m ) ) { $a['gsm'] = $m[1] . ' gsm'; }
	$feat = array( 'breathable' => 'breathable', 'quick dry' => 'quick-dry', 'quick-dry' => 'quick-dry', 'moisture wicking' => 'moisture-wicking', 'sweat' => 'sweat-absorbent', 'waterproof' => 'waterproof', 'windproof' => 'windproof', 'anti-pilling' => 'anti-pilling', 'anti pilling' => 'anti-pilling', 'anti-bacterial' => 'anti-bacterial', 'lightweight' => 'lightweight', 'heavyweight' => 'heavyweight', 'stretch' => 'stretch', 'eco-friendly' => 'eco-friendly', 'upf' => 'UPF sun protection', 'reflective' => 'reflective', 'padded' => 'padded', 'insulated' => 'insulated', 'warm' => 'warm', 'durable' => 'durable', 'soft' => 'soft-touch', 'compression' => 'compression fit', 'seamless' => 'seamless', 'high waist' => 'high-waisted', 'squat proof' => 'squat-proof', 'washed' => 'washed finish', 'vintage' => 'vintage look' );
	foreach ( $feat as $k => $v ) { if ( false !== strpos( $s, $k ) ) { $a['features'][] = $v; } }
	$a['features'] = array_slice( array_values( array_unique( $a['features'] ) ), 0, 5 );
	$deco = array( 'sublimat' => 'sublimation printing', 'embroider' => 'embroidery', 'puff print' => 'puff print', 'screen print' => 'screen printing', 'dtf' => 'DTF printing', 'dtg' => 'DTG printing', 'rhinestone' => 'rhinestones', 'heat transfer' => 'heat transfer', 'digital print' => 'digital printing', 'acid wash' => 'acid wash', 'distress' => 'distressed finish', 'chenille' => 'chenille patches', 'tackle twill' => 'tackle twill', 'patch' => 'patches', 'print' => 'printing' );
	foreach ( $deco as $k => $v ) {
		if ( false !== strpos( $s, $k ) ) {
			if ( 'printing' === $v && count( $a['deco'] ) ) { continue; }
			$a['deco'][] = $v;
		}
	}
	$a['deco'] = array_slice( array_values( array_unique( $a['deco'] ) ), 0, 3 );
	foreach ( array( 'oversize' => 'oversized fit', 'boxy' => 'boxy fit', 'slim fit' => 'slim fit', 'regular fit' => 'regular fit', 'loose' => 'relaxed fit', 'cropped' => 'cropped fit', 'crop' => 'cropped fit' ) as $k => $v ) {
		if ( false !== strpos( $s, $k ) ) { $a['fit'] = $v; break; }
	}
	if ( preg_match( '/\bunisex\b/', $s ) ) { $a['who'][] = 'unisex'; }
	if ( preg_match( '/\b(women|womens|women\'s|ladies|female)\b/', $s ) ) { $a['who'][] = 'women'; }
	if ( preg_match( '/\b(men|mens|men\'s|male)\b/', $s ) ) { $a['who'][] = 'men'; }
	if ( preg_match( '/\b(kids|youth|children|boys|girls)\b/', $s ) ) { $a['who'][] = 'youth'; }
	if ( false !== strpos( $s, 'plus size' ) ) { $a['who'][] = 'plus sizes'; }
	return $a;
}

function prego_seo_join( $arr ) {
	$arr = array_values( array_filter( $arr ) );
	if ( count( $arr ) < 2 ) { return implode( '', $arr ); }
	$last = array_pop( $arr );
	return implode( ', ', $arr ) . ' and ' . $last;
}

/* -------------------------------------------------------------- products */
function prego_seo_build_product( $product ) {
	$pid  = $product->get_id();
	$raw  = get_post_meta( $pid, '_alibaba_title', true );
	if ( ! $raw ) { $raw = $product->get_name(); update_post_meta( $pid, '_alibaba_title', $raw ); }
	$name = prego_seo_clean_name( $raw );
	$a    = prego_seo_attrs( $raw );
	$moq  = (string) $product->get_meta( '_prego_moq' );
	$terms = get_the_terms( $pid, 'product_cat' );
	$term  = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0] : null;
	list( $line, $top ) = $term ? prego_seo_line_for_term( $term ) : array( null, null );
	if ( $term ) {
		$noun = trim( preg_replace( '/^(men|women|mens|womens|men\'s|women\'s|kids|unisex|plain)\s+/i', '', html_entity_decode( $term->name, ENT_QUOTES ) ) );
		$hit  = false;
		foreach ( preg_split( '/\s+/', strtolower( $noun ) ) as $w ) {
			$w = rtrim( $w, 's' );
			if ( strlen( $w ) > 3 && false !== stripos( $name, $w ) ) { $hit = true; break; }
		}
		if ( ! $hit && $noun ) {
			$sing = preg_match( '/(shorts|pants|jeans|leggings|socks|gloves|bibs|hosen|set|sets|wear|regalia products|products|badges)$/i', $noun ) ? $noun : preg_replace( '/(?<!s)s$/i', '', $noun );
			$sing = ucwords( $sing );
			$rest = preg_replace( '/^Custom\s+/', '', $name );
			$name = 'Custom ' . $sing . ' – ' . prego_seo_strip_tail( prego_seo_trim( $rest, max( 20, 62 - mb_strlen( $sing ) - 10 ) ) );
		}
	}
	$cat   = $term ? html_entity_decode( $term->name ) : 'apparel';
	$catl  = strtolower( $cat );
	$aud   = $line ? $line['aud'] : 'brands and bulk buyers';

	// Sentences
	$mat  = $a['material'] ? prego_seo_join( $a['material'] ) : ( $line ? explode( ',', $line['fab'] )[0] : 'quality fabric' );
	$s1   = sprintf( '%s, manufactured to order by Prego Industries in Sialkot, Pakistan for %s.', $name, $aud );
	$s2   = sprintf( 'Made from %s%s%s.', $mat, $a['gsm'] ? ' (' . $a['gsm'] . ')' : '', $a['features'] ? ' with a ' . prego_seo_join( array_slice( $a['features'], 0, 3 ) ) . ' build' : '' );
	$s3   = $a['deco'] ? sprintf( 'Branding options include %s, and we can match any Pantone colour.', prego_seo_join( $a['deco'] ) ) : sprintf( 'Add your logo with %s.', $line ? $line['deco'] : 'embroidery or printing' );

	$bul = array();
	$bul[] = '<strong>Material:</strong> ' . esc_html( ucfirst( $mat ) . ( $a['gsm'] ? ', ' . $a['gsm'] : '' ) );
	if ( $a['fit'] ) { $bul[] = '<strong>Fit:</strong> ' . esc_html( ucfirst( $a['fit'] ) ); }
	if ( $a['features'] ) { $bul[] = '<strong>Performance:</strong> ' . esc_html( ucfirst( prego_seo_join( $a['features'] ) ) ); }
	$bul[] = '<strong>Decoration:</strong> ' . esc_html( ucfirst( $a['deco'] ? prego_seo_join( $a['deco'] ) : ( $line ? $line['deco'] : 'embroidery and printing' ) ) );
	$who = $a['who'] ? prego_seo_join( array_map( 'ucfirst', array_unique( $a['who'] ) ) ) : 'Men, women and youth';
	$bul[] = '<strong>Sizes:</strong> ' . esc_html( $who . ( in_array( 'plus sizes', $a['who'], true ) ? ' — XS to 5XL' : ' — XS to 3XL or your own size chart' ) );
	$bul[] = '<strong>Branding:</strong> your logo, woven or printed neck labels, hang tags and polybags';

	$link_cat = $term ? '<a href="' . esc_url( get_term_link( $term ) ) . '">' . esc_html( $cat ) . '</a>' : esc_html( $cat );
	$oem = get_page_by_path( 'oem-private-label' );
	$link_oem = $oem ? '<a href="' . esc_url( get_permalink( $oem ) ) . '">OEM &amp; private label service</a>' : 'OEM & private label service';

	$rows = array(
		'Minimum order' => $moq ? $moq : 'On request',
		'Product line'  => $cat,
		'Fabric'        => $line ? $line['fab'] : $mat,
		'Customisation' => 'Logo, colours, fabric, sizes, labels, packaging',
		'Samples'       => 'Available before bulk production',
		'Delivery'      => 'FOB, EXW or express courier, worldwide',
		'Payment'       => 'T/T',
		'SKU'           => $product->get_sku(),
	);
	$html  = '<p>' . esc_html( $s1 . ' ' . $s2 . ' ' . $s3 ) . '</p>';
	$html .= '<h2>Product highlights</h2><ul><li>' . implode( '</li><li>', $bul ) . '</li></ul>';
	$html .= '<h2>Made for your brand</h2><p>' . sprintf( 'Like every style in our %s range, this piece can be adapted to your design: change the fabric (%s), colours, trims and size range, and finish it with %s. Ask for a sample first, then order in bulk through our %s.', $link_cat, esc_html( $line ? $line['fab'] : 'cotton, polyester and blends' ), esc_html( $line ? $line['deco'] : 'embroidery or printing' ), $link_oem ) . '</p>';
	$html .= '<h2>Order details</h2><table><tbody>';
	foreach ( $rows as $k => $v ) { if ( $v ) { $html .= '<tr><th>' . esc_html( $k ) . '</th><td>' . esc_html( $v ) . '</td></tr>'; } }
	$html .= '</tbody></table>';
	$html .= '<p>Send your quantity, size breakdown and artwork with <strong>Request a quote</strong> — we reply within 24 hours.</p>';

	$short = sprintf( '%s. %s MOQ %s · OEM & private label · samples available.', $name, $a['features'] ? ucfirst( prego_seo_join( array_slice( $a['features'], 0, 3 ) ) ) . '.' : '', $moq ? $moq : 'on request' );
	$short = preg_replace( '/\s+/', ' ', $short );

	if ( mb_strlen( $name . ' | Prego Industries' ) <= 65 ) { $stitle = $name . ' | Prego Industries'; }
	elseif ( mb_strlen( $name . ' | Prego' ) <= 66 ) { $stitle = $name . ' | Prego'; }
	else { $stitle = prego_seo_strip_tail( prego_seo_trim( $name, 58 ) ) . ' | Prego'; }
	$meta   = prego_seo_trim( sprintf( '%s made to order in Sialkot. %sYour logo & labels, MOQ %s. OEM / private label, samples, worldwide shipping.', $name, $a['features'] ? ucfirst( prego_seo_join( array_slice( $a['features'], 0, 2 ) ) ) . '. ' : '', $moq ? $moq : 'on request' ), 156 );
	$focus  = 'custom ' . $catl;

	return compact( 'name', 'html', 'short', 'stitle', 'meta', 'focus' );
}

function prego_seo_apply_product( $pid ) {
	$product = wc_get_product( $pid );
	if ( ! $product ) { return false; }
	$d = prego_seo_build_product( $product );
	update_post_meta( $pid, '_yoast_wpseo_title', $d['stitle'] );
	update_post_meta( $pid, '_yoast_wpseo_metadesc', $d['meta'] );
	update_post_meta( $pid, '_yoast_wpseo_focuskw', $d['focus'] );
	$product->set_name( $d['name'] );
	$product->set_description( $d['html'] );
	$product->set_short_description( $d['short'] );
	$product->save();
	clean_post_cache( $pid );
	do_action( 'wpseo_save_indexable_for_post', $pid );
	$img = get_post_thumbnail_id( $pid );
	if ( $img ) {
		update_post_meta( $img, '_wp_attachment_image_alt', $d['name'] . ' – Prego Industries' );
		wp_update_post( array( 'ID' => $img, 'post_title' => $d['name'] ) );
	}
	return true;
}

/* ------------------------------------------------------------- categories */
function prego_seo_term_moq_min( $term ) {
	global $wpdb;
	$ids = get_objects_in_term( array_merge( array( $term->term_id ), (array) get_term_children( $term->term_id, 'product_cat' ) ), 'product_cat' );
	if ( ! $ids || is_wp_error( $ids ) ) { return ''; }
	$ids = array_map( 'intval', array_slice( (array) $ids, 0, 2000 ) );
	$vals = $wpdb->get_col( "SELECT meta_value FROM {$wpdb->postmeta} WHERE meta_key='_prego_moq' AND post_id IN (" . implode( ',', $ids ) . ')' ); // phpcs:ignore
	$best = null; $label = '';
	foreach ( $vals as $v ) {
		if ( preg_match( '/(\d+)\s*(\w+)/', $v, $m ) && ( null === $best || (int) $m[1] < $best ) ) { $best = (int) $m[1]; $label = $m[1] . ' ' . $m[2]; }
	}
	return $label;
}

function prego_seo_build_term( $term ) {
	$name  = html_entity_decode( $term->name );
	$lname = strtolower( $name );
	list( $line, $top ) = prego_seo_line_for_term( $term );
	$count = (int) get_term_meta( $term->term_id, 'product_count_product_cat', true );
	$count = $count ? $count : (int) $term->count;
	$moq   = prego_seo_term_moq_min( $term );
	$aud   = $line ? $line['aud'] : 'brands, teams and retailers';
	$fab   = $line ? $line['fab'] : 'cotton, polyester and performance blends';
	$deco  = $line ? $line['deco'] : 'embroidery, printing and custom labels';
	$kids  = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => $term->term_id, 'hide_empty' => true ) );
	$sibs  = $term->parent ? get_terms( array( 'taxonomy' => 'product_cat', 'parent' => $term->parent, 'hide_empty' => true, 'exclude' => array( $term->term_id ), 'number' => 8 ) ) : array();
	$links = function ( $list ) {
		if ( ! $list || is_wp_error( $list ) ) { return ''; }
		$o = array();
		foreach ( $list as $k ) { $o[] = '<a href="' . esc_url( get_term_link( $k ) ) . '">' . esc_html( html_entity_decode( $k->name ) ) . '</a>'; }
		return implode( ' · ', $o );
	};
	$is_top = ! $term->parent && $line;

	if ( $is_top ) {
		$intro = $line['intro'];
		$body  = '<h2>' . esc_html( $name ) . ' made to order</h2><p>' . esc_html( $line['body'] ) . '</p>';
	} else {
		$v = $term->term_id % 3;
		$open = array(
			sprintf( 'Custom %s manufactured by Prego Industries for %s.', $lname, $aud ),
			sprintf( 'Prego Industries makes %s to order for %s.', $lname, $aud ),
			sprintf( 'Source custom %s directly from our factory in Sialkot, Pakistan.', $lname ),
		);
		$intro = $open[ $v ] . sprintf( ' Browse %d %s below — every one can be produced in your colours with your logo and labels%s.', $count, 1 === $count ? 'style' : 'styles', $moq ? ', from ' . $moq : '' );
		$p = array(
			sprintf( 'Our %1$s are produced in %2$s and finished with %3$s. Choose a catalog style as your starting point or send your own design, and we will match fabric weight, fit and colours before making a sample.', $lname, $fab, $deco ),
			sprintf( 'Whether you need a small first run or a full-season programme, we make %1$s in %2$s with %3$s. You approve a sample, then we cut, sew, decorate and pack your order to specification.', $lname, $fab, $deco ),
			sprintf( 'Each %1$s order starts with your brief: fabric (%2$s), colours, sizes and branding (%3$s). We sample it, refine it with you and then run bulk production in-house.', rtrim( $lname, 's' ), $fab, $deco ),
		);
		$body = '<h2>Custom ' . esc_html( $name ) . ' for your brand</h2><p>' . esc_html( $p[ $v ] ) . '</p>';
	}
	$body .= '<h2>Why source ' . esc_html( $lname ) . ' from Prego Industries</h2><ul>'
		. '<li><strong>Factory direct:</strong> cutting, stitching, printing and embroidery under one roof in Sialkot</li>'
		. '<li><strong>Low minimums:</strong> ' . esc_html( $moq ? 'orders from ' . $moq : 'small first orders welcome' ) . ', with samples before bulk</li>'
		. '<li><strong>Full customisation:</strong> fabric, colours, sizing, logos, labels and packaging</li>'
		. '<li><strong>Worldwide delivery:</strong> FOB, EXW or express courier to North America, Europe and beyond</li></ul>';
	if ( $kids && ! is_wp_error( $kids ) ) { $body .= '<h3>Browse ' . esc_html( $lname ) . ' by type</h3><p>' . $links( $kids ) . '</p>'; }
	if ( $sibs && ! is_wp_error( $sibs ) ) { $body .= '<h3>Related product lines</h3><p>' . $links( $sibs ) . '</p>'; }

	$title = 'Custom ' . $name . ' Manufacturer | Prego Industries';
	if ( mb_strlen( $title ) > 65 ) { $title = $name . ' Manufacturer | Prego Industries'; }
	if ( mb_strlen( $title ) > 65 ) { $title = $name . ' | Prego Industries'; }
	$meta = prego_seo_trim( sprintf( '%s manufacturer in Sialkot, Pakistan: %d+ styles made with your logo & labels%s. OEM / private label for %s. Get a quote in 24h.', $name, $count, $moq ? ', MOQ from ' . $moq : '', $aud ), 156 );

	return array( 'desc' => '<p>' . esc_html( $intro ) . '</p><!--more-->' . $body, 'title' => $title, 'meta' => $meta, 'focus' => 'custom ' . $lname . ' manufacturer' );
}

function prego_seo_apply_term( $term ) {
	$d = prego_seo_build_term( $term );
	$opt = get_option( 'wpseo_taxonomy_meta', array() );
	if ( ! is_array( $opt ) ) { $opt = array(); }
	$opt['product_cat'][ $term->term_id ] = array_merge( isset( $opt['product_cat'][ $term->term_id ] ) ? (array) $opt['product_cat'][ $term->term_id ] : array(), array(
		'wpseo_title' => $d['title'], 'wpseo_desc' => $d['meta'], 'wpseo_focuskw' => $d['focus'],
	) );
	update_option( 'wpseo_taxonomy_meta', $opt );
	wp_update_term( $term->term_id, 'product_cat', array( 'description' => $d['desc'] ) );
	clean_term_cache( $term->term_id, 'product_cat' );
	do_action( 'edited_term', $term->term_id, $term->term_taxonomy_id, 'product_cat', array() );
}

/** Term description split: intro (top) / body (below the product grid). */
function prego_term_desc_parts( $term_id = 0 ) {
	$d = term_description( $term_id ? $term_id : get_queried_object_id() );
	$parts = preg_split( '/<!--more-->/', (string) $d, 2 );
	return array( isset( $parts[0] ) ? $parts[0] : '', isset( $parts[1] ) ? $parts[1] : '' );
}

/* -------------------------------------------------------------- schema */
add_filter( 'wpseo_schema_organization', function ( $data ) {
	$data['email']       = prego_opt( 'email' );
	$data['telephone']   = prego_opt( 'phone' );
	$data['address']     = array( '@type' => 'PostalAddress', 'streetAddress' => 'Bheri Main Stop, Marakiwal', 'addressLocality' => 'Sialkot', 'addressRegion' => 'Punjab', 'addressCountry' => 'PK' );
	$data['contactPoint'] = array( array( '@type' => 'ContactPoint', 'contactType' => 'sales', 'telephone' => prego_opt( 'phone' ), 'email' => prego_opt( 'email' ), 'availableLanguage' => array( 'English', 'Urdu' ), 'areaServed' => 'Worldwide' ) );
	$data['foundingDate'] = '2025';
	$data['numberOfEmployees'] = array( '@type' => 'QuantitativeValue', 'minValue' => 51, 'maxValue' => 100 );
	$data['knowsAbout'] = array( 'Custom apparel manufacturing', 'Sportswear', 'Team uniforms', 'Streetwear', 'Leather jackets', 'Private label clothing', 'Sublimation printing', 'Embroidery' );
	$same = isset( $data['sameAs'] ) ? (array) $data['sameAs'] : array();
	foreach ( array( 'alibaba', 'facebook', 'instagram', 'linkedin' ) as $k ) { if ( prego_opt( $k ) ) { $same[] = prego_opt( $k ); } }
	$data['sameAs'] = array_values( array_unique( $same ) );
	return $data;
} );

/* -------------------------------------------------------------- ajax */
add_action( 'wp_ajax_prego_seo_products', function () {
	prego_admin_guard();
	$off = isset( $_POST['offset'] ) ? absint( $_POST['offset'] ) : 0;
	$lim = isset( $_POST['limit'] ) ? min( 60, absint( $_POST['limit'] ) ) : 30;
	$ids = get_posts( array( 'post_type' => 'product', 'post_status' => 'publish', 'posts_per_page' => $lim, 'offset' => $off, 'orderby' => 'ID', 'order' => 'ASC', 'fields' => 'ids' ) );
	wp_defer_term_counting( true );
	$n = 0; $sample = '';
	foreach ( $ids as $id ) { if ( prego_seo_apply_product( $id ) ) { $n++; if ( ! $sample ) { $sample = get_the_title( $id ); } } }
	wp_defer_term_counting( false );
	wp_send_json_success( array( 'done' => $n, 'next' => $off + count( $ids ), 'more' => count( $ids ) === $lim, 'sample' => $sample ) );
} );

add_action( 'wp_ajax_prego_seo_test', function () {
	$p = prego_admin_guard();
	$out = array();
	foreach ( (array) $p['titles'] as $t ) { $out[] = prego_seo_clean_name( $t ); }
	wp_send_json_success( $out );
} );

add_action( 'wp_ajax_prego_seo_terms', function () {
	prego_admin_guard();
	$terms = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => true ) );
	$n = 0;
	foreach ( $terms as $t ) { prego_seo_apply_term( $t ); $n++; }
	wp_send_json_success( array( 'terms' => $n ) );
} );
