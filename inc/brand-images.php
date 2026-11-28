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
	imagecopyresampled( $c, $img, (int) ( ( $S - $nw ) / 2 ), (int) ( ( $S - $nh ) / 2 ), 0, 0, $nw, $nh, $w, $h );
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
