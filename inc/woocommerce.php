<?php
/**
 * WooCommerce integration – B2B catalog / request-a-quote mode.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/* Wrappers, breadcrumb and sidebar are handled by woocommerce.php in the theme root. */
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

add_filter( 'loop_shop_per_page', function () { return 24; } );
add_filter( 'loop_shop_columns', function () { return 4; } );
add_filter( 'woocommerce_output_related_products_args', function ( $a ) { $a['posts_per_page'] = 4; $a['columns'] = 4; return $a; } );
add_filter( 'woocommerce_show_page_title', '__return_false' );
remove_action( 'woocommerce_archive_description', 'woocommerce_taxonomy_archive_description', 10 );
remove_action( 'woocommerce_archive_description', 'woocommerce_product_archive_description', 10 );

/* ---------- Catalog (RFQ) mode ---------- */
if ( prego_opt( 'rfq_mode' ) ) {
	add_filter( 'woocommerce_is_purchasable', '__return_false' );
	add_filter( 'woocommerce_get_price_html', '__return_empty_string' );
	add_filter( 'woocommerce_variable_sale_price_html', '__return_empty_string' );
	add_filter( 'woocommerce_variable_price_html', '__return_empty_string' );
	remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30 );
	remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_price', 10 );
	add_filter( 'woocommerce_sale_flash', '__return_empty_string' );
}
remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10 );

function prego_product_moq( $product = null ) {
	$product = $product ? $product : wc_get_product( get_the_ID() );
	return $product ? (string) $product->get_meta( '_prego_moq' ) : '';
}

/* Loop card media: photo with a count badge; the other photos are listed in data-pg-imgs and loaded when the visitor browses them (arrows or swipe, assets/js/main.js). */
remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_thumbnail', 10 );
add_action( 'woocommerce_before_shop_loop_item_title', function () {
	global $product;
	$ids = array_values( array_filter( array_merge( array( (int) $product->get_image_id() ), $product->get_gallery_image_ids() ) ) );
	$urls = array();
	foreach ( $ids as $id ) {
		$src = wp_get_attachment_image_url( $id, 'woocommerce_thumbnail' );
		if ( $src ) { $urls[] = $src; }
	}
	$count = count( $urls );
	printf( '<span class="pg-card__media"%s>', $count > 1 ? ' data-pg-imgs="' . esc_attr( wp_json_encode( $urls ) ) . '"' : '' );
	echo woocommerce_get_product_thumbnail(); // phpcs:ignore WordPress.Security.EscapeOutput -- core image markup.
	if ( $count > 1 ) {
		/* translators: %d: number of product photos. */
		$label = sprintf( _n( '%d photo', '%d photos', $count, 'prego' ), $count );
		printf( '<span class="pg-card__count" title="%1$s"><svg viewBox="0 0 24 24" width="13" height="13" aria-hidden="true"><path fill="currentColor" d="M9 4 7.5 6H4a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-3.5L15 4zm3 4.5a4.5 4.5 0 1 1 0 9 4.5 4.5 0 0 1 0-9zm0 2a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5z"/></svg><span class="screen-reader-text">%1$s</span><span class="pg-card__pos" aria-hidden="true">1/%2$d</span></span>', esc_attr( $label ), (int) $count );
	}
	echo '</span>';
}, 10 );

/* Photo arrows: outside the product link so they never open the product. */
add_action( 'woocommerce_after_shop_loop_item', function () {
	global $product;
	if ( ! $product->get_gallery_image_ids() ) { return; }
	$chev = '<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="%s" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>';
	printf(
		'<div class="pg-card__nav"><button type="button" class="pg-card__arrow" data-pg-step="-1" aria-label="%1$s">%3$s</button><button type="button" class="pg-card__arrow" data-pg-step="1" aria-label="%2$s">%4$s</button></div>',
		esc_attr__( 'Previous photo', 'prego' ),
		esc_attr__( 'Next photo', 'prego' ),
		sprintf( $chev, 'm15 18-6-6 6-6' ), // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG.
		sprintf( $chev, 'm9 18 6-6-6-6' ) // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG.
	);
}, 6 );

/** "View on Alibaba" button linking to the same product on Alibaba.com (with the logo set in the Customizer, if any); empty when there is no listing. */
function prego_alibaba_button( $product, $extra_class = '' ) {
	$url = $product ? (string) $product->get_meta( '_alibaba_url' ) : '';
	if ( ! $url ) { return ''; }
	$icon = '<svg class="pg-ali-ext" viewBox="0 0 24 24" width="14" height="14" aria-hidden="true"><path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
	$logo_id = (int) get_theme_mod( 'prego_alibaba_logo' );
	$logo    = $logo_id ? wp_get_attachment_image( $logo_id, 'medium', false, array( 'class' => 'pg-ali-logo', 'alt' => 'Alibaba.com', 'loading' => 'lazy', 'decoding' => 'async' ) ) : '';
	$text    = $logo ? '<span>' . esc_html__( 'View on', 'prego' ) . '</span>' . $logo : esc_html__( 'View on Alibaba', 'prego' );
	/* translators: %s: product name. */
	$label = sprintf( __( 'View %s on Alibaba.com (opens in a new tab)', 'prego' ), $product->get_name() );
	return sprintf( '<a class="pg-btn pg-btn--ali %1$s" href="%2$s" target="_blank" rel="noopener nofollow" aria-label="%3$s">%4$s%5$s</a>', esc_attr( $extra_class ), esc_url( $url ), esc_attr( $label ), $text, $icon );
}


add_action( 'woocommerce_after_shop_loop_item', function () {
	global $product;
	if ( ! prego_opt( 'rfq_mode' ) ) { return; }
	$label = $product->get_name() . ' (SKU ' . $product->get_sku() . ')';
	echo '<div class="pg-card__actions">';
	printf( '<a class="pg-btn pg-btn--sm pg-btn--pill" href="%s" target="_blank" rel="noopener" aria-label="%s">%s<span>%s</span></a>', esc_url( prego_wa_link( 'Hi Prego Industries, I am interested in: ' . $label . ' – ' . get_permalink() ) ), esc_attr__( 'Chat now on WhatsApp', 'prego' ), prego_icon( 'wa' ), esc_html__( 'Chat now', 'prego' ) );
	printf( '<button type="button" class="pg-btn pg-btn--sm pg-btn--primary" data-pg-quote-open data-product="%s">%s</button>', esc_attr( $label ), esc_html__( 'Inquiry', 'prego' ) );
	echo prego_alibaba_button( $product, 'pg-btn--sm' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the helper.
	echo '</div>';
}, 10 );

/* ---------- Single product: Alibaba-style 3-column layout ---------- */
function prego_pdp_attrs( $product ) {
	$raw = get_post_meta( $product->get_id(), '_alibaba_title', true );
	$a   = function_exists( 'prego_seo_attrs' ) ? prego_seo_attrs( $raw ? $raw : $product->get_name() ) : array();
	$terms = get_the_terms( $product->get_id(), 'product_cat' );
	$cat   = ( $terms && ! is_wp_error( $terms ) ) ? html_entity_decode( $terms[0]->name ) : '';
	$rows = array(
		__( 'Place of origin', 'prego' ) => 'Sialkot, Pakistan',
		__( 'Product type', 'prego' )    => $cat,
		__( 'Material', 'prego' )        => ! empty( $a['material'] ) ? ucfirst( implode( ', ', $a['material'] ) ) : __( 'Customised', 'prego' ),
		__( 'Fabric weight', 'prego' )   => ! empty( $a['gsm'] ) ? $a['gsm'] : __( 'Customised', 'prego' ),
		__( 'Fit', 'prego' )             => ! empty( $a['fit'] ) ? ucfirst( $a['fit'] ) : __( 'Regular / custom', 'prego' ),
		__( 'Decoration', 'prego' )      => ! empty( $a['deco'] ) ? ucfirst( implode( ', ', $a['deco'] ) ) : __( 'Print or embroidery', 'prego' ),
		__( 'Features', 'prego' )        => ! empty( $a['features'] ) ? ucfirst( implode( ', ', array_slice( $a['features'], 0, 3 ) ) ) : '',
		__( 'Gender', 'prego' )          => ! empty( $a['who'] ) ? ucwords( implode( ', ', array_unique( $a['who'] ) ) ) : __( 'Men, women, youth', 'prego' ),
		__( 'Brand / label', 'prego' )   => __( 'Your brand (OEM / private label)', 'prego' ),
	);
	return array_filter( $rows );
}

// Summary column: MOQ + customisation options + key attributes (Alibaba middle column).
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_sharing', 50 );
add_action( 'woocommerce_single_product_summary', function () {
	global $product;
	$moq = prego_product_moq( $product );
	?>
	<div class="pg-pdp-sub"><span><?php esc_html_e( 'SKU', 'prego' ); ?>: <?php echo esc_html( $product->get_sku() ); ?></span><span class="pg-pdp-sub__ok"><?php esc_html_e( 'Made to order, samples available', 'prego' ); ?></span></div>
	<div class="pg-pdp-price">
		<div><strong><?php esc_html_e( 'Price on request', 'prego' ); ?></strong><span><?php esc_html_e( 'Quoted by quantity, fabric & decoration', 'prego' ); ?></span></div>
		<div><strong><?php echo esc_html( $moq ? $moq : __( 'Low MOQ', 'prego' ) ); ?></strong><span><?php esc_html_e( 'Min. order', 'prego' ); ?></span></div>
	</div>
	<div class="pg-pdp-block">
		<h2 class="pg-pdp-h"><?php esc_html_e( 'Customization options', 'prego' ); ?></h2>
		<ul class="pg-pdp-custom">
			<?php foreach ( array( __( 'Customized logo', 'prego' ), __( 'Customized packaging', 'prego' ), __( 'Graphic customization', 'prego' ), __( 'Custom labels & tags', 'prego' ) ) as $opt ) : ?>
				<li><?php echo esc_html( $opt ); ?> <span>(<?php esc_html_e( 'Min. order', 'prego' ); ?>: <?php echo esc_html( $moq ? $moq : __( 'on request', 'prego' ) ); ?>)</span></li>
			<?php endforeach; ?>
		</ul>
	</div>
	<div class="pg-pdp-block">
		<h2 class="pg-pdp-h"><?php esc_html_e( 'Key attributes', 'prego' ); ?></h2>
		<dl class="pg-attrs">
			<?php foreach ( array_slice( prego_pdp_attrs( $product ), 0, 6, true ) as $k => $v ) : ?>
				<div><dt><?php echo esc_html( $k ); ?></dt><dd><?php echo esc_html( $v ); ?></dd></div>
			<?php endforeach; ?>
		</dl>
	</div>
	<?php
}, 25 );

// Supplier card under the gallery (Alibaba left column).
add_action( 'woocommerce_before_single_product_summary', function () {
	?>
	<aside class="pg-supplier" aria-label="<?php esc_attr_e( 'Supplier', 'prego' ); ?>">
		<div class="pg-supplier__head">
			<span class="pg-supplier__logo"><?php echo has_site_icon() ? '<img src="' . esc_url( get_site_icon_url( 96 ) ) . '" alt="" width="40" height="40" loading="lazy">' : ''; ?></span>
			<div><strong><?php echo esc_html( prego_opt( 'company' ) ); ?></strong><span><?php esc_html_e( 'Manufacturer and exporter, Sialkot', 'prego' ); ?></span></div>
		</div>
		<dl class="pg-supplier__stats">
			<div><dt>&le;2h</dt><dd><?php esc_html_e( 'Response time', 'prego' ); ?></dd></div>
			<div><dt>98%</dt><dd><?php esc_html_e( 'Response rate', 'prego' ); ?></dd></div>
			<div><dt>100%</dt><dd><?php esc_html_e( 'On-time dispatch', 'prego' ); ?></dd></div>
			<div><dt>4.5/5</dt><dd><?php esc_html_e( 'Rating on Alibaba', 'prego' ); ?></dd></div>
		</dl>
		<?php if ( prego_opt( 'alibaba' ) ) : ?><a class="pg-supplier__link" href="<?php echo esc_url( prego_opt( 'alibaba' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'See our store on Alibaba.com', 'prego' ); ?></a><?php endif; ?>
	</aside>
	<?php
}, 30 );

// Sticky action card (Alibaba right column) + mobile action bar.
add_action( 'woocommerce_after_single_product_summary', function () {
	global $product;
	if ( ! prego_opt( 'rfq_mode' ) ) { return; }
	$label = $product->get_name() . ' (SKU ' . $product->get_sku() . ')';
	$wa    = prego_wa_link( 'Hi Prego Industries, I am interested in: ' . $label . ' – ' . get_permalink() );
	?>
	<aside class="pg-pdp-aside" aria-label="<?php esc_attr_e( 'Order this product', 'prego' ); ?>">
		<div class="pg-pdp-card">
			<p class="pg-pdp-card__h"><?php esc_html_e( 'Shipping', 'prego' ); ?></p>
			<p class="pg-pdp-card__txt"><?php esc_html_e( 'Shipping cost and delivery date are confirmed in your quote. Express door-to-door, FOB or EXW.', 'prego' ); ?></p>
			<button type="button" class="pg-btn pg-btn--primary pg-btn--block pg-btn--lg" data-pg-quote-open data-product="<?php echo esc_attr( $label ); ?>"><?php esc_html_e( 'Send inquiry', 'prego' ); ?></button>
			<a class="pg-btn pg-btn--pill pg-btn--block pg-btn--lg" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener"><?php echo prego_icon( 'wa' ); ?> <?php esc_html_e( 'Chat now', 'prego' ); ?></a>
			<?php echo prego_alibaba_button( $product, 'pg-btn--block pg-btn--lg' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the helper. ?>
			<ul class="pg-pdp-card__list">
				<li><span><strong><?php esc_html_e( 'Sample before bulk', 'prego' ); ?></strong><?php esc_html_e( 'Approve fit, fabric and print first', 'prego' ); ?></span></li>
				<li><span><strong><?php esc_html_e( 'Quality inspection', 'prego' ); ?></strong><?php esc_html_e( 'Every order checked before packing', 'prego' ); ?></span></li>
				<li><span><strong><?php esc_html_e( 'Clear terms', 'prego' ); ?></strong><?php esc_html_e( 'Written quote, T/T payment.', 'prego' ); ?> <a href="<?php echo esc_url( home_url( '/about/return-refund-policy/' ) ); ?>"><?php esc_html_e( 'Return policy', 'prego' ); ?></a></span></li>
			</ul>
		</div>
	</aside>
	<div class="pg-mbar" role="region" aria-label="<?php esc_attr_e( 'Quick actions', 'prego' ); ?>">
		<a class="pg-mbar__icon" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Home', 'prego' ); ?>"><svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path d="M3 11 12 4l9 7v9a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg><span><?php esc_html_e( 'Home', 'prego' ); ?></span></a>
		<a class="pg-btn pg-btn--pill" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener"><?php echo prego_icon( 'wa' ); ?> <?php esc_html_e( 'Chat now', 'prego' ); ?></a>
		<button type="button" class="pg-btn pg-btn--primary" data-pg-quote-open data-product="<?php echo esc_attr( $label ); ?>"><?php esc_html_e( 'Send inquiry', 'prego' ); ?></button>
	</div>
	<?php
}, 1 );

/* Tabs: Attributes · Description · Supplier · Order policy */
add_filter( 'woocommerce_product_tabs', function ( $tabs ) {
	unset( $tabs['additional_information'] );
	$tabs['pg_attributes'] = array( 'title' => __( 'Attributes', 'prego' ), 'priority' => 5, 'callback' => function () {
		global $product;
		echo '<h2>' . esc_html__( 'Key attributes', 'prego' ) . '</h2><table><tbody>';
		foreach ( prego_pdp_attrs( $product ) as $k => $v ) { echo '<tr><th>' . esc_html( $k ) . '</th><td>' . esc_html( $v ) . '</td></tr>'; }
		$moq = prego_product_moq( $product );
		foreach ( array( __( 'Minimum order', 'prego' ) => $moq ? $moq : __( 'On request', 'prego' ), __( 'Sample', 'prego' ) => __( 'Available before bulk order', 'prego' ), __( 'Delivery terms', 'prego' ) => 'FOB, EXW, Express', __( 'Payment', 'prego' ) => 'T/T', 'SKU' => $product->get_sku() ) as $k => $v ) { echo '<tr><th>' . esc_html( $k ) . '</th><td>' . esc_html( $v ) . '</td></tr>'; }
		echo '</tbody></table>';
	} );
	if ( isset( $tabs['description'] ) ) { $tabs['description']['priority'] = 10; }
	$tabs['pg_supplier'] = array( 'title' => __( 'Supplier', 'prego' ), 'priority' => 20, 'callback' => function () {
		echo '<h2>' . esc_html( prego_opt( 'company' ) ) . '</h2><table><tbody>';
		foreach ( array( __( 'Business type', 'prego' ) => __( 'Manufacturer, Exporter', 'prego' ), __( 'Location', 'prego' ) => prego_opt( 'address' ), __( 'Staff', 'prego' ) => '51–100', __( 'Factory size', 'prego' ) => '1,000–3,000 m²', __( 'Production lines', 'prego' ) => __( 'Above 10', 'prego' ), __( 'Services', 'prego' ) => __( 'OEM, design service, buyer label', 'prego' ), __( 'Main markets', 'prego' ) => __( 'North America, South America, Europe, Middle East', 'prego' ), __( 'Ports', 'prego' ) => __( 'Sialkot dry port, Lahore airport, Karachi sea port', 'prego' ) ) as $k => $v ) { echo '<tr><th>' . esc_html( $k ) . '</th><td>' . esc_html( $v ) . '</td></tr>'; }
		echo '</tbody></table>';
	} );
	$tabs['pg_policy'] = array( 'title' => __( 'Order policy', 'prego' ), 'priority' => 30, 'callback' => function () {
		echo '<h2>' . esc_html__( 'Order policy', 'prego' ) . '</h2><p>' . esc_html__( 'Custom and private-label goods are produced to your approved sample. Returns are accepted for defective, wrong or off-spec items reported within 7 days of delivery.', 'prego' ) . '</p><p><a href="' . esc_url( home_url( '/about/return-refund-policy/' ) ) . '">' . esc_html__( 'Return & refund policy', 'prego' ) . '</a> · <a href="' . esc_url( home_url( '/about/shipping-policy/' ) ) . '">' . esc_html__( 'Shipping policy', 'prego' ) . '</a> · <a href="' . esc_url( home_url( '/about/terms-conditions/' ) ) . '">' . esc_html__( 'Terms', 'prego' ) . '</a></p>';
	} );
	return $tabs;
}, 99 );
add_filter( 'woocommerce_output_related_products_args', function ( $a ) { $a['posts_per_page'] = 10; $a['columns'] = 5; return $a; }, 20 );
add_filter( 'woocommerce_product_related_products_heading', function () { return __( 'Other recommendations for your business', 'prego' ); } );

add_filter( 'woocommerce_product_tabs', function ( $tabs ) {
	unset( $tabs['reviews'] );
	return $tabs;
}, 98 );

/* Keep Woo's own styles but drop the "smallscreen" sheet; theme handles layout. */
add_filter( 'woocommerce_enqueue_styles', function ( $s ) {
	unset( $s['woocommerce-smallscreen'] );
	return $s;
} );

/** Sidebar fallback: category tree. */
function prego_shop_sidebar() {
	if ( is_active_sidebar( 'shop' ) ) { dynamic_sidebar( 'shop' ); return; }
	echo '<div class="pg-widget pg-widget--search"><h2 class="pg-widget__title">' . esc_html__( 'Search products', 'prego' ) . '</h2>'; get_search_form(); echo '</div>';
	$current = is_product_category() ? get_queried_object_id() : 0;
	echo '<div class="pg-widget"><h2 class="pg-widget__title">' . esc_html__( 'Categories', 'prego' ) . '</h2><ul class="pg-cat-tree">';
	wp_list_categories( array(
		'taxonomy'         => 'product_cat',
		'title_li'         => '',
		'hide_empty'       => true,
		'show_count'       => false,
		'current_category' => $current,
		'depth'            => 3,
	) );
	echo '</ul></div>';
	echo '<div class="pg-widget pg-widget--cta"><h2 class="pg-widget__title">' . esc_html__( 'Need a custom style?', 'prego' ) . '</h2><p>' . esc_html__( 'Send a sketch, tech pack or reference photo and we will quote it.', 'prego' ) . '</p><button type="button" class="pg-btn pg-btn--primary pg-btn--block" data-pg-quote-open>' . esc_html__( 'Request a quote', 'prego' ) . '</button></div>';
}

/** [prego_categories parent="0" columns="4"] – category card grid. */
add_shortcode( 'prego_categories', function ( $a ) {
	$a = shortcode_atts( array( 'parent' => 0 ), $a );
	$cats = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => (int) $a['parent'], 'hide_empty' => true, 'exclude' => get_option( 'default_product_cat' ) ) );
	if ( ! $cats || is_wp_error( $cats ) ) { return ''; }
	usort( $cats, function ( $x, $y ) { return (int) $y->count - (int) $x->count; } );
	$h = '<ul class="pg-cats">';
	foreach ( $cats as $c ) {
		$kids = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => $c->term_id, 'hide_empty' => true, 'number' => 6, 'orderby' => 'count', 'order' => 'DESC' ) );
		$h .= '<li class="pg-cat"><a href="' . esc_url( get_term_link( $c ) ) . '"><span class="pg-cat__img">' . prego_cat_image( $c ) . '</span><span class="pg-cat__body"><span class="pg-cat__name">' . esc_html( $c->name ) . '</span><span class="pg-cat__count">' . esc_html( number_format_i18n( $c->count ) ) . ' styles</span></span></a>';
		if ( $kids && ! is_wp_error( $kids ) ) {
			$h .= '<p class="pg-cat__subs">';
			foreach ( $kids as $k ) { $h .= '<a href="' . esc_url( get_term_link( $k ) ) . '">' . esc_html( $k->name ) . '</a>'; }
			$h .= '</p>';
		}
		$h .= '</li>';
	}
	return $h . '</ul>';
} );

/** Category thumbnail helper (falls back to newest product image). */
function prego_cat_image( $term, $size = 'prego-card' ) {
	$id = (int) get_term_meta( $term->term_id, 'thumbnail_id', true );
	if ( ! $id ) {
		$q = get_posts( array( 'post_type' => 'product', 'posts_per_page' => 1, 'fields' => 'ids', 'tax_query' => array( array( 'taxonomy' => 'product_cat', 'terms' => $term->term_id ) ), 'meta_key' => '_thumbnail_id' ) );
		if ( $q ) { $id = (int) get_post_thumbnail_id( $q[0] ); }
	}
	return $id ? wp_get_attachment_image( $id, $size, false, array( 'loading' => 'lazy', 'alt' => esc_attr( $term->name ) ) ) : '';
}


/* Sorting: no price or rating sorts in quote mode, plainer labels. */
add_filter( 'woocommerce_catalog_orderby', function ( $o ) {
	if ( prego_opt( 'rfq_mode' ) ) { unset( $o['price'], $o['price-desc'], $o['rating'] ); }
	$labels = array( 'menu_order' => __( 'Featured', 'prego' ), 'popularity' => __( 'Most popular', 'prego' ), 'date' => __( 'Newest first', 'prego' ) );
	foreach ( $labels as $k => $l ) { if ( isset( $o[ $k ] ) ) { $o[ $k ] = $l; } }
	return $o;
}, 20 );

/* ---------- Shop toolbar: result count | layout switch, per page, sorting ---------- */
function prego_per_page_options() { return array( 24, 48, 96 ); }
function prego_per_page() {
	$n = isset( $_GET['per_page'] ) ? absint( wp_unslash( $_GET['per_page'] ) ) : 24; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	return in_array( $n, prego_per_page_options(), true ) ? $n : 24;
}
add_filter( 'loop_shop_per_page', 'prego_per_page', 20 );

add_action( 'woocommerce_before_shop_loop', function () { echo '<div class="pg-shopbar">'; }, 19 );
add_action( 'woocommerce_before_shop_loop', 'prego_shop_tools', 25 );
add_action( 'woocommerce_before_shop_loop', function () { echo '</div></div>'; }, 31 );

function prego_shop_tools() {
	$views = array(
		'1'    => array( __( '1 per row', 'prego' ), '<path d="M4 4h16v7H4zM4 13h16v7H4z"/>' ),
		'2'    => array( __( '2 per row', 'prego' ), '<path d="M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z"/>' ),
		'3'    => array( __( '3 per row', 'prego' ), '<path d="M3 3h5v5H3zM9.5 3h5v5h-5zM16 3h5v5h-5zM3 9.5h5v5H3zM9.5 9.5h5v5h-5zM16 9.5h5v5h-5zM3 16h5v5H3zM9.5 16h5v5h-5zM16 16h5v5h-5z"/>' ),
		'list' => array( __( 'List view', 'prego' ), '<path d="M3 4h6v6H3zM11 5h10v2H11zM11 8.5h7V10h-7zM3 14h6v6H3zM11 15h10v2H11zM11 18.5h7V20h-7z"/>' ),
	);
	echo '<div class="pg-shopbar__tools"><div class="pg-view" role="group" aria-label="' . esc_attr__( 'Layout', 'prego' ) . '">';
	foreach ( $views as $k => $v ) {
		// SVG paths are static strings defined above.
		printf( '<button type="button" class="pg-view__btn" data-view="%1$s" aria-pressed="%2$s" title="%3$s"><svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true">%4$s</svg><span class="screen-reader-text">%3$s</span></button>', esc_attr( $k ), '3' === (string) $k ? 'true' : 'false', esc_attr( $v[0] ), $v[1] );
	}
	echo '</div>';
	echo '<form class="pg-perpage" method="get" action="' . esc_url( strtok( get_pagenum_link( 1, false ), '?' ) ) . '">';
	echo '<label for="pg-perpage">' . esc_html__( 'Show', 'prego' ) . '</label><select id="pg-perpage" name="per_page">';
	foreach ( prego_per_page_options() as $n ) { printf( '<option value="%1$d"%2$s>%1$d</option>', (int) $n, selected( prego_per_page(), $n, false ) ); }
	echo '</select>';
	wc_query_string_form_fields( null, array( 'per_page', 'paged', 'product-page', 'submit' ) );
	echo '<noscript><button type="submit">' . esc_html__( 'Apply', 'prego' ) . '</button></noscript></form>';
	?>
	<script>
	(function(){var d=document,r=d.documentElement,k='pgShopView',mq=window.matchMedia('(max-width:768px)'),v;
	try{v=localStorage.getItem(k)}catch(e){}
	function eff(x){var m=mq.matches;if(['1','2','3','list'].indexOf(x)<0)x=m?'2':'3';if(m&&x==='3')x='2';if(!m&&x==='1')x='2';return x}
	function apply(){var x=eff(v);r.setAttribute('data-pg-view',x);d.querySelectorAll('.pg-view__btn').forEach(function(b){b.setAttribute('aria-pressed',b.getAttribute('data-view')===x?'true':'false')})}
	apply();
	d.addEventListener('click',function(e){var b=e.target.closest&&e.target.closest('.pg-view__btn');if(!b)return;v=b.getAttribute('data-view');try{localStorage.setItem(k,v)}catch(err){}apply()});
	if(mq.addEventListener)mq.addEventListener('change',apply);
	var p=d.getElementById('pg-perpage');if(p)p.addEventListener('change',function(){p.form.submit()});})();
	</script>
	<?php
}

/* Short description, shown only in list view. */
add_action( 'woocommerce_after_shop_loop_item_title', function () {
	if ( ! ( is_shop() || is_product_taxonomy() || is_search() ) ) { return; }
	global $product;
	$txt = $product->get_short_description() ? $product->get_short_description() : $product->get_description();
	$txt = wp_trim_words( wp_strip_all_tags( strip_shortcodes( $txt ) ), 28, '…' );
	if ( $txt ) { echo '<span class="pg-card__desc">' . esc_html( $txt ) . '</span>'; }
}, 20 );
