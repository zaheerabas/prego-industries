<?php
/**
 * Branded product images: white 1000×1000 canvas, product centred,
 * logo watermark multiplied "behind" the product, red corner lines on top.
 * Originals are kept; a new attachment becomes the product image.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function prego_bi_load( $file ) {
	$info = @getimagesize( $file ); // phpcs:ignore
	if ( ! $info ) { return null; }
	switch ( $info[2] ) {
		case IMAGETYPE_JPEG: return @imagecreatefromjpeg( $file ); // phpcs:ignore
		case IMAGETYPE_PNG:  return @imagecreatefrompng( $file ); // phpcs:ignore
		case IMAGETYPE_WEBP: return function_exists( 'imagecreatefromwebp' ) ? @imagecreatefromwebp( $file ) : null; // phpcs:ignore
		case IMAGETYPE_GIF:  return @imagecreatefromgif( $file ); // phpcs:ignore
	}
	return null;
}

/**
 * Turn a plain light photo background (grey studio sweep, off-white) white so the
 * photo blends into the white branded canvas. Works on GD only.
 *
 * Returns true when the background was whitened, false when the photo was left
 * alone (already white, dark or busy background, or the product fills the edges).
 */
function prego_bi_whiten_bg( $img ) {
	$w = imagesx( $img );
	$h = imagesy( $img );
	if ( $w < 8 || $h < 8 ) { return false; }

	// 1. Small copy to find the background and build a mask quickly.
	$k  = min( 1, 220 / max( $w, $h ) );
	$sw = max( 8, (int) round( $w * $k ) );
	$sh = max( 8, (int) round( $h * $k ) );
	$s  = imagecreatetruecolor( $sw, $sh );
	imagecopyresampled( $s, $img, 0, 0, 0, 0, $sw, $sh, $w, $h );
	$px = array();
	for ( $y = 0; $y < $sh; $y++ ) {
		for ( $x = 0; $x < $sw; $x++ ) { $px[] = imagecolorat( $s, $x, $y ) & 0xFFFFFF; }
	}
	imagedestroy( $s );

	// 2. Background colour = per-channel median of the border pixels.
	$edge = array();
	for ( $x = 0; $x < $sw; $x++ ) { $edge[] = $x; $edge[] = ( $sh - 1 ) * $sw + $x; }
	for ( $y = 1; $y < $sh - 1; $y++ ) { $edge[] = $y * $sw; $edge[] = $y * $sw + $sw - 1; }
	$r = $g = $b = array();
	foreach ( $edge as $i ) { $c = $px[ $i ]; $r[] = ( $c >> 16 ) & 255; $g[] = ( $c >> 8 ) & 255; $b[] = $c & 255; }
	sort( $r ); sort( $g ); sort( $b );
	$m  = (int) ( count( $r ) / 2 );
	$br = $r[ $m ]; $bgc = $g[ $m ]; $bb = $b[ $m ];
	if ( min( $br, $bgc, $bb ) >= 250 ) { return false; }                                   // already white
	if ( ( $br + $bgc + $bb ) / 3 < 165 || max( $br, $bgc, $bb ) - min( $br, $bgc, $bb ) > 45 ) { return false; } // not light and neutral

	$tol  = 48;
	$dist = function ( $c ) use ( $br, $bgc, $bb ) {
		$dr = ( ( $c >> 16 ) & 255 ) - $br; $dg = ( ( $c >> 8 ) & 255 ) - $bgc; $db = ( $c & 255 ) - $bb;
		return sqrt( $dr * $dr + $dg * $dg + $db * $db );
	};
	$near = 0;
	foreach ( $edge as $i ) { if ( $dist( $px[ $i ] ) <= $tol ) { $near++; } }
	if ( $near < 0.6 * count( $edge ) ) { return false; }                                     // busy edge or product fills the frame

	// 3. Flood fill from the border through pixels close to the background colour,
	//    stepping only between similar neighbours so light parts of the product stay.
	$mask = array_fill( 0, $sw * $sh, 0 );
	$q    = array();
	foreach ( $edge as $i ) { if ( ! $mask[ $i ] && $dist( $px[ $i ] ) <= $tol ) { $mask[ $i ] = 1; $q[] = $i; } }
	$step = function ( $a, $c ) {
		$dr = ( ( $a >> 16 ) & 255 ) - ( ( $c >> 16 ) & 255 ); $dg = ( ( $a >> 8 ) & 255 ) - ( ( $c >> 8 ) & 255 ); $db = ( $a & 255 ) - ( $c & 255 );
		return $dr * $dr + $dg * $dg + $db * $db;
	};
	for ( $qi = 0; $qi < count( $q ); $qi++ ) {
		$i = $q[ $qi ]; $x = $i % $sw; $y = (int) ( $i / $sw );
		foreach ( array( $x > 0 ? $i - 1 : -1, $x < $sw - 1 ? $i + 1 : -1, $y > 0 ? $i - $sw : -1, $y < $sh - 1 ? $i + $sw : -1 ) as $n ) {
			if ( $n < 0 || $mask[ $n ] ) { continue; }
			if ( $dist( $px[ $n ] ) <= $tol && $step( $px[ $i ], $px[ $n ] ) <= 400 ) { $mask[ $n ] = 1; $q[] = $n; }
		}
	}

	// 4. Grow the mask by one cell so the product's outline is reached at full size.
	$zone = $mask;
	for ( $i = 0, $n = $sw * $sh; $i < $n; $i++ ) {
		if ( ! $mask[ $i ] ) { continue; }
		$x = $i % $sw; $y = (int) ( $i / $sw );
		if ( $x > 0 ) { $zone[ $i - 1 ] = 1; } if ( $x < $sw - 1 ) { $zone[ $i + 1 ] = 1; }
		if ( $y > 0 ) { $zone[ $i - $sw ] = 1; } if ( $y < $sh - 1 ) { $zone[ $i + $sw ] = 1; }
	}

	// 5. Full size: background pixels become white, the outline fades towards white.
	imagealphablending( $img, false );
	$fx = $sw / $w; $fy = $sh / $h;
	for ( $y = 0; $y < $h; $y++ ) {
		$row = min( $sh - 1, (int) ( $y * $fy ) ) * $sw;
		for ( $x = 0; $x < $w; $x++ ) {
			if ( ! $zone[ $row + min( $sw - 1, (int) ( $x * $fx ) ) ] ) { continue; }
			$c = imagecolorat( $img, $x, $y ) & 0xFFFFFF;
			$d = $dist( $c );
			if ( $d <= $tol ) {
				imagesetpixel( $img, $x, $y, 0xFFFFFF );
			} elseif ( $d < 2 * $tol ) {
				$t  = ( 2 * $tol - $d ) / $tol;
				$cr = ( $c >> 16 ) & 255; $cg = ( $c >> 8 ) & 255; $cb = $c & 255;
				imagesetpixel( $img, $x, $y, ( (int) ( $cr + ( 255 - $cr ) * $t ) << 16 ) | ( (int) ( $cg + ( 255 - $cg ) * $t ) << 8 ) | (int) ( $cb + ( 255 - $cb ) * $t ) );
			}
		}
	}
	imagealphablending( $img, true );
	return true;
}

function prego_bi_make( $src_file, $dest_file ) {
	$S   = 1000;
	$wm  = get_attached_file( (int) get_option( 'prego_bi_watermark' ) );
	$ln  = get_attached_file( (int) get_option( 'prego_bi_lines' ) );
	$img = prego_bi_load( $src_file );
	if ( ! $img || ! $wm || ! $ln ) { return new WP_Error( 'load', 'Could not load image or template' ); }
	$w = imagesx( $img ); $h = imagesy( $img );
	$box = 880; $k = min( $box / $w, $box / $h );
	$nw = (int) round( $w * $k ); $nh = (int) round( $h * $k );
	$c = imagecreatetruecolor( $S, $S );
	imagefill( $c, 0, 0, imagecolorallocate( $c, 255, 255, 255 ) );
	imagealphablending( $c, true );
	// Scale the photo into the box first, then turn a plain light background white.
	$p = imagecreatetruecolor( $nw, $nh );
	imagefill( $p, 0, 0, 0xFFFFFF );
	imagecopyresampled( $p, $img, 0, 0, 0, 0, $nw, $nh, $w, $h );
	prego_bi_whiten_bg( $p );
	imagecopy( $c, $p, (int) ( ( $S - $nw ) / 2 ), (int) ( ( $S - $nh ) / 2 ), 0, 0, $nw, $nh );
	imagedestroy( $p );
	imagedestroy( $img );
	// Watermark: multiply → visible on white background, invisible on the garment.
	$wmi = imagecreatefrompng( $wm );
	if ( defined( 'IMG_EFFECT_MULTIPLY' ) ) { imagelayereffect( $c, IMG_EFFECT_MULTIPLY ); }
	imagecopy( $c, $wmi, 0, 0, 0, 0, $S, $S );
	imagelayereffect( $c, IMG_EFFECT_ALPHABLEND );
	imagedestroy( $wmi );
	// Decorative lines on top.
	$lni = imagecreatefrompng( $ln );
	imagealphablending( $lni, true );
	imagecopy( $c, $lni, 0, 0, 0, 0, $S, $S );
	imagedestroy( $lni );
	$ok = function_exists( 'imagewebp' ) ? imagewebp( $c, $dest_file, 86 ) : imagejpeg( $c, $dest_file, 88 );
	imagedestroy( $c );
	return $ok ? true : new WP_Error( 'save', 'Could not save image' );
}

function prego_bi_product( $pid ) {
	$cur = (int) get_post_thumbnail_id( $pid );
	if ( ! $cur ) { return 'no-image'; }
	$orig = (int) get_post_meta( $pid, '_prego_orig_img', true );
	if ( ! $orig ) { $orig = $cur; update_post_meta( $pid, '_prego_orig_img', $orig ); }
	$src = get_attached_file( $orig );
	if ( ! $src || ! file_exists( $src ) ) { return 'missing'; }
	$up   = wp_upload_dir();
	$ext  = function_exists( 'imagewebp' ) ? 'webp' : 'jpg';
	$slug = get_post_field( 'post_name', $pid );
	$dest = trailingslashit( $up['path'] ) . wp_unique_filename( $up['path'], $slug . '-prego.' . $ext );
	$r = prego_bi_make( $src, $dest );
	if ( is_wp_error( $r ) ) { return $r->get_error_message(); }
	$name = get_the_title( $pid );
	$att  = wp_insert_attachment( array( 'post_mime_type' => 'image/' . ( 'jpg' === $ext ? 'jpeg' : 'webp' ), 'post_title' => $name, 'post_status' => 'inherit' ), $dest, $pid );
	if ( is_wp_error( $att ) ) { return 'attach'; }
	require_once ABSPATH . 'wp-admin/includes/image.php';
	wp_update_attachment_metadata( $att, wp_generate_attachment_metadata( $att, $dest ) );
	update_post_meta( $att, '_wp_attachment_image_alt', $name . ' – Prego Industries' );
	update_post_meta( $att, '_prego_branded', 1 );
	set_post_thumbnail( $pid, $att );
	// Remove a previous branded version (re-runs), never the original.
	if ( $cur !== $orig && get_post_meta( $cur, '_prego_branded', true ) ) { wp_delete_attachment( $cur, true ); }
	return 'ok';
}

add_action( 'wp_ajax_prego_bi_info', function () {
	prego_admin_guard();
	$g = function_exists( 'gd_info' ) ? gd_info() : array();
	wp_send_json_success( array( 'gd' => isset( $g['GD Version'] ) ? $g['GD Version'] : 'none', 'webp' => function_exists( 'imagewebp' ), 'webp_read' => function_exists( 'imagecreatefromwebp' ), 'multiply' => defined( 'IMG_EFFECT_MULTIPLY' ), 'php' => PHP_VERSION ) );
} );

add_action( 'wp_ajax_prego_bi_template', function () {
	$p = prego_admin_guard();
	update_option( 'prego_bi_watermark', absint( $p['watermark'] ) );
	update_option( 'prego_bi_lines', absint( $p['lines'] ) );
	wp_send_json_success( 'saved' );
} );

add_action( 'wp_ajax_prego_bi_batch', function () {
	prego_admin_guard();
	@set_time_limit( 300 ); // phpcs:ignore
	$off = isset( $_POST['offset'] ) ? absint( $_POST['offset'] ) : 0;
	$lim = isset( $_POST['limit'] ) ? min( 20, absint( $_POST['limit'] ) ) : 8;
	$ids = isset( $_POST['ids'] ) ? array_map( 'absint', explode( ',', sanitize_text_field( wp_unslash( $_POST['ids'] ) ) ) ) : get_posts( array( 'post_type' => 'product', 'post_status' => 'publish', 'posts_per_page' => $lim, 'offset' => $off, 'orderby' => 'ID', 'order' => 'ASC', 'fields' => 'ids' ) );
	$res = array();
	foreach ( array_filter( $ids ) as $id ) { $res[ $id ] = prego_bi_product( $id ); }
	wp_send_json_success( array( 'res' => $res, 'next' => $off + count( $ids ), 'more' => ! isset( $_POST['ids'] ) && count( $ids ) === $lim ) );
} );

/** After the run: point category thumbnails at the branded images. */
add_action( 'wp_ajax_prego_bi_terms', function () {
	prego_admin_guard();
	$n = 0;
	foreach ( get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => true ) ) as $t ) {
		$q = get_posts( array( 'post_type' => 'product', 'posts_per_page' => 1, 'fields' => 'ids', 'meta_key' => '_thumbnail_id', 'tax_query' => array( array( 'taxonomy' => 'product_cat', 'terms' => $t->term_id ) ) ) );
		if ( $q ) { update_term_meta( $t->term_id, 'thumbnail_id', get_post_thumbnail_id( $q[0] ) ); $n++; }
	}
	wp_send_json_success( $n );
} );
