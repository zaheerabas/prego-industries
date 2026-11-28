<?php
/**
 * Prego Industries theme bootstrap.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'PREGO_VER', '3.8.0' );
define( 'PREGO_DIR', get_template_directory() );
define( 'PREGO_URI', get_template_directory_uri() );

require PREGO_DIR . '/inc/helpers.php';
require PREGO_DIR . '/inc/search.php';
require PREGO_DIR . '/inc/setup.php';
require PREGO_DIR . '/inc/customizer.php';
require PREGO_DIR . '/inc/quote.php';
require PREGO_DIR . '/inc/redirects.php';
require PREGO_DIR . '/inc/legacy.php';
require PREGO_DIR . '/inc/seo-content.php';
require PREGO_DIR . '/inc/seo-posts.php';
require PREGO_DIR . '/inc/brand-images.php';
require PREGO_DIR . '/inc/seo.php';
require PREGO_DIR . '/inc/elementor.php';
require PREGO_DIR . '/inc/onboarding.php';

if ( class_exists( 'WooCommerce' ) ) {
	require PREGO_DIR . '/inc/woocommerce.php';
}
if ( is_admin() ) {
	require PREGO_DIR . '/inc/importer.php';
}
