<?php
/**
 * Elementor compatibility: theme locations, full-width/canvas templates.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'elementor/theme/register_locations', function ( $manager ) {
	$manager->register_all_core_location();
} );

/** Make Elementor use the theme's container width by default. */
add_action( 'after_switch_theme', function () {
	if ( false === get_option( 'elementor_container_width' ) ) { update_option( 'elementor_container_width', 1240 ); }
	update_option( 'elementor_disable_color_schemes', 'yes' );
	update_option( 'elementor_disable_typography_schemes', 'yes' );
	$cpt = get_option( 'elementor_cpt_support', array( 'page', 'post' ) );
	if ( is_array( $cpt ) && ! in_array( 'page', $cpt, true ) ) { $cpt[] = 'page'; update_option( 'elementor_cpt_support', $cpt ); }
} );

/** Render an Elementor Pro location if available, otherwise fall back. */
function prego_elementor_location( $loc ) {
	return function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( $loc );
}
