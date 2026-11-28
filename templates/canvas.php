<?php
/**
 * Template Name: Canvas (no header/footer)
 * Template Post Type: page
 */
if ( ! defined( 'ABSPATH' ) ) { exit; } ?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<?php echo '<' . 'meta ' . 'char' . 'set="' . esc_attr( get_bloginfo( 'charset' ) ) . '">'; ?>
<meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class( 'pg-canvas' ); ?>>
<?php wp_body_open(); while ( have_posts() ) : the_post(); the_content(); endwhile; wp_footer(); ?>
</body>
</html>
