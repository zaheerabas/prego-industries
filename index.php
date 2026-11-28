<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
if ( ! prego_elementor_location( 'archive' ) ) : ?>
<section class="pg-pagehead">
	<div class="pg-wrap">
		<?php prego_breadcrumbs(); ?>
		<h1 class="pg-pagehead__title"><?php
			if ( is_search() ) { printf( esc_html__( 'Search results for “%s”', 'prego' ), esc_html( get_search_query() ) ); }
			elseif ( is_archive() ) { echo wp_kses_post( get_the_archive_title() ); }
			elseif ( is_home() && ! is_front_page() ) { single_post_title(); }
			else { esc_html_e( 'News & insights', 'prego' ); }
		?></h1>
		<?php if ( is_archive() && get_the_archive_description() ) : ?><div class="pg-pagehead__lead"><?php echo wp_kses_post( get_the_archive_description() ); ?></div><?php endif; ?>
	</div>
</section>
<section class="pg-section pg-section--tight">
	<div class="pg-wrap">
		<?php if ( have_posts() ) : ?>
			<div class="pg-posts">
			<?php while ( have_posts() ) : the_post(); ?>
				<article <?php post_class( 'pg-post-card' ); ?>>
					<?php if ( has_post_thumbnail() ) : ?><a class="pg-post-card__img" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail( 'prego-card', array( 'loading' => 'lazy' ) ); ?></a><?php endif; ?>
					<div class="pg-post-card__body">
						<p class="pg-card__cat"><?php echo esc_html( get_the_date() ); ?></p>
						<h2 class="pg-post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<p><?php echo esc_html( get_the_excerpt() ); ?></p>
					</div>
				</article>
			<?php endwhile; ?>
			</div>
			<?php the_posts_pagination( array( 'class' => 'pg-pagination', 'mid_size' => 1 ) ); ?>
		<?php else : ?>
			<div class="pg-empty"><p><?php esc_html_e( 'Nothing found. Try another search or browse the catalog.', 'prego' ); ?></p><?php get_search_form(); ?></div>
		<?php endif; ?>
	</div>
</section>
<?php endif;
get_footer();
