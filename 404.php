<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header(); ?>
<section class="pg-section pg-404">
	<div class="pg-wrap pg-404__in">
		<h1 class="pg-h1"><?php esc_html_e( 'This page has moved or no longer exists', 'prego' ); ?></h1>
		<p class="pg-lead"><?php esc_html_e( 'Search the catalog or go straight to our product categories.', 'prego' ); ?></p>
		<?php get_search_form(); ?>
		<p class="pg-404__links">
			<a class="pg-btn pg-btn--primary" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ); ?>"><?php esc_html_e( 'Browse all products', 'prego' ); ?></a>
			<a class="pg-btn pg-btn--ghost" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'prego' ); ?></a>
		</p>
	</div>
</section>
<?php get_footer();
