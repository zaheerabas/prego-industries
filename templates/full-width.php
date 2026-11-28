<?php
/**
 * Template Name: Full width (Elementor)
 * Template Post Type: page, post, product
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) : the_post(); ?>
	<div class="pg-elementor pg-elementor--full"><?php the_content(); ?></div>
<?php endwhile;
get_footer();
