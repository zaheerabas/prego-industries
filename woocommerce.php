<?php
/**
 * WooCommerce wrapper template.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();

if ( is_product() ) :
	if ( ! prego_elementor_location( 'single' ) ) : ?>
	<div class="pg-wrap pg-product-wrap">
		<?php prego_breadcrumbs(); ?>
		<?php woocommerce_content(); ?>
	</div>
	<?php endif;
else :
	if ( ! prego_elementor_location( 'archive' ) ) : ?>
	<section class="pg-pagehead pg-pagehead--shop">
		<div class="pg-wrap">
			<?php prego_breadcrumbs(); ?>
			<h1 class="pg-pagehead__title"><?php woocommerce_page_title(); ?></h1>
			<?php $pg_parts = is_product_category() ? prego_term_desc_parts() : array( '', '' ); if ( is_product_category() && $pg_parts[0] ) : ?>
				<div class="pg-pagehead__lead"><?php echo wp_kses_post( $pg_parts[0] ); ?></div>
			<?php elseif ( is_shop() ) : ?>
				<p class="pg-pagehead__lead"><?php esc_html_e( 'Every style can be made with your logo, labels, fabric and colours. Ask for a quote on any product — or send us your own design.', 'prego' ); ?></p>
			<?php endif; ?>
			<?php
			if ( is_product_category() || is_shop() ) {
				$kids = is_shop()
					? get_terms( array( 'taxonomy' => 'product_cat', 'parent' => 0, 'hide_empty' => true, 'exclude' => array( (int) get_option( 'default_product_cat' ) ), 'orderby' => 'count', 'order' => 'DESC' ) )
					: get_terms( array( 'taxonomy' => 'product_cat', 'parent' => get_queried_object_id(), 'hide_empty' => true ) );
					if ( is_shop() && $kids && ! is_wp_error( $kids ) ) { usort( $kids, function ( $x, $y ) { return (int) $y->count - (int) $x->count; } ); }
				if ( $kids && ! is_wp_error( $kids ) ) {
					echo '<ul class="pg-chips">';
					foreach ( $kids as $k ) { printf( '<li><a class="pg-chip" href="%s">%s <span>%d</span></a></li>', esc_url( get_term_link( $k ) ), esc_html( $k->name ), (int) $k->count ); }
					echo '</ul>';
				}
			}
			?>
		</div>
	</section>
	<section class="pg-section pg-section--tight">
		<div class="pg-wrap pg-shop">
			<aside class="pg-shop__side" aria-label="<?php esc_attr_e( 'Product filters', 'prego' ); ?>">
				<details class="pg-shop__filters" open>
					<summary><?php esc_html_e( 'Categories', 'prego' ); ?></summary>
					<?php prego_shop_sidebar(); ?>
				</details>
			</aside>
			<div class="pg-shop__main">
				<?php woocommerce_content(); ?>
				<?php if ( ! empty( $pg_parts[1] ) && ! is_paged() ) : ?>
				<div class="pg-catcopy pg-prose"><?php echo wp_kses_post( $pg_parts[1] ); ?></div>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php endif;
endif;

get_footer();
