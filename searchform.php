<?php if ( ! defined( 'ABSPATH' ) ) { exit; } $pg_sid = 'pg-s-' . wp_rand( 10, 9999 ); ?>
<form role="search" method="get" class="pg-searchform" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $pg_sid ); ?>"><?php esc_html_e( 'Search products', 'prego' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $pg_sid ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search hoodies, jerseys, leather jackets…', 'prego' ); ?>">
	<?php if ( class_exists( 'WooCommerce' ) ) : ?><input type="hidden" name="post_type" value="product"><?php endif; ?>
	<button type="submit" class="pg-btn pg-btn--primary"><?php echo prego_icon( 'search' ); ?><span><?php esc_html_e( 'Search', 'prego' ); ?></span></button>
</form>
