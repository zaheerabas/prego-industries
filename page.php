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
		</div>
	</section>
	<section class="pg-section pg-section--tight">
		<div class="pg-wrap pg-prose">
			<?php the_content(); wp_link_pages(); ?>
		</div>
	</section>
	<?php endif;
endwhile;
get_footer();
