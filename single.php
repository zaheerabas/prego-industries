<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) : the_post();
	if ( prego_elementor_location( 'single' ) ) { continue; }
	if ( prego_is_elementor() ) : ?>
		<div class="pg-elementor"><?php the_content(); ?></div>
	<?php else : ?>
	<section class="pg-pagehead">
		<div class="pg-wrap">
			<?php prego_breadcrumbs(); ?>
			<h1 class="pg-pagehead__title"><?php the_title(); ?></h1>
			<p class="pg-pagehead__meta"><?php echo esc_html( get_the_date() ); ?></p>
		</div>
	</section>
	<article <?php post_class( 'pg-section pg-section--tight' ); ?>>
		<div class="pg-wrap pg-prose">
			<?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'large', array( 'class' => 'pg-prose__hero' ) ); } ?>
			<?php the_content(); wp_link_pages(); ?>
			<?php the_post_navigation(); ?>
			<?php if ( comments_open() || get_comments_number() ) { comments_template(); } ?>
		</div>
	</article>
	<?php endif;
endwhile;
get_footer();
