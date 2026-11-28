<?php
/**
 * Front page. If the page set as homepage is built with Elementor, render it instead.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();

$pg_front = (int) get_option( 'page_on_front' );
if ( $pg_front && prego_is_elementor( $pg_front ) ) {
	while ( have_posts() ) { the_post(); echo '<div class="pg-elementor">'; the_content(); echo '</div>'; }
	get_footer();
	return;
}

$pg_woo   = class_exists( 'WooCommerce' );
$pg_shop  = $pg_woo ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
$pg_total = $pg_woo ? (int) wp_count_posts( 'product' )->publish : 0;
$pg_cats  = $pg_woo ? get_terms( array( 'taxonomy' => 'product_cat', 'parent' => 0, 'hide_empty' => true, 'orderby' => 'count', 'order' => 'DESC', 'exclude' => get_option( 'default_product_cat' ) ) ) : array();
if ( is_wp_error( $pg_cats ) ) { $pg_cats = array(); }
usort( $pg_cats, function ( $x, $y ) { return (int) $y->count - (int) $x->count; } );
$pg_hero  = $pg_woo ? get_posts( array( 'post_type' => 'product', 'posts_per_page' => 4, 'orderby' => 'rand', 'meta_key' => '_thumbnail_id', 'fields' => 'ids' ) ) : array();
$pg_about = get_page_by_path( 'oem-private-label' );
?>

<section class="pg-hero">
	<div class="pg-wrap pg-hero__in">
		<div class="pg-hero__copy">
			<h1 class="pg-hero__title"><?php esc_html_e( 'Team uniforms, streetwear and leather apparel — made under your label.', 'prego' ); ?></h1>
			<p class="pg-lead"><?php esc_html_e( 'We cut, sew, print and finish in our own factory. Send a design or pick a style from the catalog; we sample it, then produce it in bulk with your logo, tags and packaging.', 'prego' ); ?></p>
			<div class="pg-hero__actions">
				<button type="button" class="pg-btn pg-btn--primary pg-btn--lg" data-pg-quote-open><?php esc_html_e( 'Request a quote', 'prego' ); ?></button>
				<a class="pg-btn pg-btn--ghost pg-btn--lg" href="<?php echo esc_url( $pg_shop ); ?>"><?php esc_html_e( 'Browse the catalog', 'prego' ); ?></a>
			</div>
			<ul class="pg-hero__ticks">
				<li><?php esc_html_e( 'Low MOQs — many styles from 2 pieces', 'prego' ); ?></li>
				<li><?php esc_html_e( 'Sample before bulk production', 'prego' ); ?></li>
				<li><?php esc_html_e( 'FOB, EXW or express door delivery', 'prego' ); ?></li>
			</ul>
		</div>
		<div class="pg-hero__media" aria-hidden="<?php echo $pg_hero ? 'false' : 'true'; ?>">
			<?php if ( $pg_hero ) : foreach ( $pg_hero as $i => $pid ) : ?>
				<a class="pg-hero__tile pg-hero__tile--<?php echo (int) $i; ?>" href="<?php echo esc_url( get_permalink( $pid ) ); ?>">
					<?php echo get_the_post_thumbnail( $pid, 'prego-card', array( 'loading' => $i ? 'lazy' : 'eager', 'fetchpriority' => $i ? 'auto' : 'high' ) ); ?>
				</a>
			<?php endforeach; else : ?>
				<div class="pg-hero__placeholder"><?php echo prego_icon( 'box' ); ?></div>
			<?php endif; ?>
		</div>
	</div>
	<div class="pg-wrap">
		<dl class="pg-stats">
			<div><dt><?php esc_html_e( 'Styles in catalog', 'prego' ); ?></dt><dd><?php echo $pg_total ? esc_html( number_format_i18n( floor( $pg_total / 50 ) * 50 ) ) . '+' : '1,700+'; ?></dd></div>
			<div><dt><?php esc_html_e( 'Production lines', 'prego' ); ?></dt><dd>10+</dd></div>
			<div><dt><?php esc_html_e( 'Factory floor', 'prego' ); ?></dt><dd>1,000–3,000 m²</dd></div>
			<div><dt><?php esc_html_e( 'Reply time on Alibaba', 'prego' ); ?></dt><dd>&le; 2 h</dd></div>
		</dl>
	</div>
</section>

<?php if ( $pg_cats ) : ?>
<section class="pg-section">
	<div class="pg-wrap">
		<div class="pg-sechead">
			<div>
				<h2 class="pg-h2"><?php echo wp_kses_post( __( 'What we make', 'prego' ) ); ?></h2>
			</div>
			<a class="pg-link" href="<?php echo esc_url( $pg_shop ); ?>"><?php esc_html_e( 'All products', 'prego' ); ?></a>
		</div>
		<ul class="pg-cats">
			<?php foreach ( array_slice( $pg_cats, 0, 12 ) as $c ) : ?>
			<li class="pg-cat">
				<a href="<?php echo esc_url( get_term_link( $c ) ); ?>">
					<span class="pg-cat__img"><?php echo prego_cat_image( $c ); // phpcs:ignore ?></span>
					<span class="pg-cat__body"><span class="pg-cat__name"><?php echo esc_html( $c->name ); ?></span><span class="pg-cat__count"><?php printf( esc_html( _n( '%s style', '%s styles', $c->count, 'prego' ) ), esc_html( number_format_i18n( $c->count ) ) ); ?></span></span>
				</a>
			</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
<?php endif; ?>

<?php if ( $pg_woo && $pg_cats ) :
	foreach ( array_slice( $pg_cats, 0, 3 ) as $pg_i => $pg_c ) :
		$pg_kids = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => $pg_c->term_id, 'hide_empty' => true, 'number' => 8, 'orderby' => 'count', 'order' => 'DESC' ) );
		$pg_words = explode( ' ', html_entity_decode( $pg_c->name ) );
		$pg_last  = array_pop( $pg_words );
		$pg_ids   = wc_get_products( array( 'limit' => 4, 'status' => 'publish', 'category' => array( $pg_c->slug ), 'orderby' => 'rand', 'return' => 'ids' ) );
		if ( ! $pg_ids ) { continue; } ?>
<section class="pg-section pg-line<?php echo $pg_i % 2 ? ' pg-section--alt' : ''; ?>">
	<div class="pg-wrap">
		<div class="pg-sechead">
			<div>
				<h2 class="pg-h2"><?php echo esc_html( implode( ' ', $pg_words ) ); ?> <?php echo esc_html( $pg_last ); ?></h2>
				<?php if ( $pg_kids && ! is_wp_error( $pg_kids ) ) : ?><ul class="pg-line__subs"><?php foreach ( $pg_kids as $pg_k ) : ?><li><a href="<?php echo esc_url( get_term_link( $pg_k ) ); ?>"><?php echo esc_html( html_entity_decode( $pg_k->name ) ); ?></a></li><?php endforeach; ?></ul><?php endif; ?>
			</div>
			<a class="pg-link" href="<?php echo esc_url( get_term_link( $pg_c ) ); ?>"><?php esc_html_e( 'View All', 'prego' ); ?></a>
		</div>
		<div class="woocommerce"><?php echo do_shortcode( '[products ids="' . esc_attr( implode( ',', $pg_ids ) ) . '" columns="4" orderby="post__in"]' ); ?></div>
	</div>
</section>
<?php endforeach; endif; ?>

<section class="pg-section pg-section--ink">
	<div class="pg-wrap pg-split">
		<div>
			<h2 class="pg-h2"><?php esc_html_e( 'Print and embellish it the way your brand needs', 'prego' ); ?></h2>
			<p class="pg-lead"><?php esc_html_e( 'Choose the finish per garment. We advise on the right method for your fabric, quantity and budget.', 'prego' ); ?></p>
		</div>
		<dl class="pg-methods">
			<?php foreach ( array(
				array( __( 'Sublimation', 'prego' ), __( 'All-over colour for jerseys and team kits that never cracks or fades.', 'prego' ) ),
				array( __( 'Embroidery & patches', 'prego' ), __( 'Flat, 3D and hand embroidery, chenille and woven badges.', 'prego' ) ),
				array( __( 'Screen & puff print', 'prego' ), __( 'Raised puff ink and classic screen print for streetwear.', 'prego' ) ),
				array( __( 'DTF & DTG', 'prego' ), __( 'Photo-detail prints, ideal for small runs and many colours.', 'prego' ) ),
				array( __( 'Rhinestone & distressing', 'prego' ), __( 'Rhinestone transfers, acid wash and distressed finishes.', 'prego' ) ),
				array( __( 'Private label', 'prego' ), __( 'Neck labels, hang tags, polybags and cartons with your branding.', 'prego' ) ),
			) as $m ) : ?>
			<div class="pg-method"><dt><?php echo esc_html( $m[0] ); ?></dt><dd><?php echo esc_html( $m[1] ); ?></dd></div>
			<?php endforeach; ?>
		</dl>
	</div>
</section>



<section class="pg-section pg-section--alt">
	<div class="pg-wrap">
		<div class="pg-sechead pg-sechead--center">
			<div>
				<h2 class="pg-h2"><?php echo wp_kses_post( __( 'From idea to delivered cartons in four steps', 'prego' ) ); ?></h2>
			</div>
		</div>
		<ol class="pg-steps">
			<li><h3><?php esc_html_e( 'Share your brief', 'prego' ); ?></h3><p><?php esc_html_e( 'Send a tech pack, sketch or catalog style with quantities, sizes and logo files.', 'prego' ); ?></p></li>
			<li><h3><?php esc_html_e( 'Quote & sample', 'prego' ); ?></h3><p><?php esc_html_e( 'You get a price per piece and lead time, then a physical sample to approve.', 'prego' ); ?></p></li>
			<li><h3><?php esc_html_e( 'Bulk production', 'prego' ); ?></h3><p><?php esc_html_e( 'Cutting, stitching and decoration run in-house with photo updates at each stage.', 'prego' ); ?></p></li>
			<li><h3><?php esc_html_e( 'QC & dispatch', 'prego' ); ?></h3><p><?php esc_html_e( 'Every order is checked, packed to your spec and shipped FOB, EXW or by express courier.', 'prego' ); ?></p></li>
		</ol>
	</div>
</section>



<section class="pg-section pg-section--alt pg-seo">
	<div class="pg-wrap pg-split">
		<div class="pg-prose">
			<h2 class="pg-h2"><?php esc_html_e( 'Custom apparel manufacturer in Sialkot for brands worldwide', 'prego' ); ?></h2>
			<?php $pg_l = function ( $n, $label ) { $t = function_exists( 'prego_legacy_find_cat' ) ? prego_legacy_find_cat( $n ) : null; return $t ? '<a href="' . esc_url( get_term_link( $t ) ) . '">' . esc_html( $label ) . '</a>' : esc_html( $label ); }; ?>
			<p><?php printf( wp_kses_post( __( 'Prego Industries is an OEM and private-label clothing manufacturer in Sialkot, Pakistan — the city known worldwide for sportswear and leather. We produce %1$s, %2$s, %3$s, %4$s and %5$s for clothing brands, sports clubs, gyms and retailers in North America, Latin America, Europe and the Middle East.', 'prego' ) ), $pg_l( 'Casual Wear', 'streetwear and hoodies' ), $pg_l( 'Sports Wear', 'team uniforms' ), $pg_l( 'Fitness Wear', 'gym and activewear' ), $pg_l( 'Jackets', 'varsity and puffer jackets' ), $pg_l( 'Leather Products', 'leather jackets' ) ); ?></p>
			<p><?php esc_html_e( 'Because cutting, stitching, sublimation, screen printing and embroidery all happen in our own factory, we control quality and lead time at every step. You get factory-direct pricing, low minimum order quantities, a physical sample before bulk production, and garments finished with your own labels, tags and packaging.', 'prego' ); ?></p>
			<p><?php printf( wp_kses_post( __( 'New to manufacturing? Read our %1$s or see %2$s.', 'prego' ) ), '<a href="' . esc_url( home_url( '/oem-private-label/' ) ) . '">' . esc_html__( 'OEM & private label guide', 'prego' ) . '</a>', '<a href="' . esc_url( home_url( '/faqs/' ) ) . '">' . esc_html__( 'answers to common questions', 'prego' ) . '</a>' ); ?></p>
		</div>
		<div>
			<h3 class="pg-seo__h"><?php esc_html_e( 'Popular product lines', 'prego' ); ?></h3>
			<ul class="pg-seo__links">
				<?php foreach ( array( 'Men Hoodies' => 'Custom hoodie manufacturer', 'Soccer Uniform' => 'Soccer uniform manufacturer', 'American Football Uniform' => 'American football uniforms', 'Basketball Uniform' => 'Basketball uniforms', 'Tracksuits' => 'Tracksuit manufacturer', 'Men Varsity Jackets' => 'Varsity jacket manufacturer', 'Puffer Jackets' => 'Puffer jacket manufacturer', 'Leather Jackets' => 'Leather jacket manufacturer', 'Leggings' => 'Leggings & gym wear', 'MMA Shorts' => 'MMA & fight shorts', 'Embroidery Patches/Badges' => 'Embroidered patches', 'Baseball Caps' => 'Custom caps & hats' ) as $pg_n => $pg_lab ) : ?>
					<li><?php echo $pg_l( $pg_n, $pg_lab ); // phpcs:ignore ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</section>

<section class="pg-section">
	<div class="pg-wrap pg-faqwrap">
		<div class="pg-sechead pg-sechead--center"><div><h2 class="pg-h2"><?php echo wp_kses_post( __( 'Questions buyers ask us', 'prego' ) ); ?></h2></div></div>
		<?php $pg_faq = array(
			array( __( 'What is your minimum order quantity?', 'prego' ), __( 'Many catalog styles start from 2 pieces; fully custom designs usually start from 30–50 pieces per design. The MOQ is shown on every product page.', 'prego' ) ),
			array( __( 'Can you make clothing with my own brand label?', 'prego' ), __( 'Yes. We are a private-label manufacturer: your logo, woven neck labels, care labels, hang tags, polybags and cartons.', 'prego' ) ),
			array( __( 'Do you make samples before bulk production?', 'prego' ), __( 'Yes. We make a physical sample for your approval, then start bulk production with progress photos.', 'prego' ) ),
			array( __( 'Which decoration methods do you offer?', 'prego' ), __( 'Sublimation, screen and puff print, DTF, DTG, flat and 3D embroidery, chenille and woven patches, rhinestones, acid wash and distressing.', 'prego' ) ),
			array( __( 'Do you ship to the USA, Canada and Europe?', 'prego' ), __( 'Yes, we ship worldwide by express courier (door to door) or FOB / EXW for bulk orders.', 'prego' ) ),
		); ?>
		<div class="pg-faqlist">
			<?php foreach ( $pg_faq as $q ) : ?><details class="pg-faq"><summary><?php echo esc_html( $q[0] ); ?></summary><div><p><?php echo esc_html( $q[1] ); ?></p></div></details><?php endforeach; ?>
			<p class="pg-faqlist__more"><a class="pg-link" href="<?php echo esc_url( home_url( '/faqs/' ) ); ?>"><?php esc_html_e( 'All FAQs', 'prego' ); ?></a></p>
		</div>
		<script type="application/ld+json"><?php echo wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map( function ( $q ) { return array( '@type' => 'Question', 'name' => $q[0], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $q[1] ) ); }, $pg_faq ) ) ); ?></script>
	</div>
</section>

<section class="pg-section pg-cta">
	<div class="pg-wrap pg-cta__in">
		<div class="pg-cta__copy">
			<h2 class="pg-h2"><?php esc_html_e( 'Tell us what you need. We reply within 24 hours.', 'prego' ); ?></h2>
			<ul class="pg-cta__contact">
				<li><?php echo prego_icon( 'wa' ); ?><a href="<?php echo esc_url( prego_wa_link() ); ?>" target="_blank" rel="noopener"><?php echo esc_html( prego_opt( 'phone' ) ); ?></a></li>
				<li><?php echo prego_icon( 'mail' ); ?><a href="mailto:<?php echo antispambot( esc_attr( prego_opt( 'email' ) ) ); ?>"><?php echo antispambot( esc_html( prego_opt( 'email' ) ) ); ?></a></li>
				<li><?php echo prego_icon( 'pin' ); ?><span><?php echo esc_html( prego_opt( 'address' ) ); ?></span></li>
			</ul>
		</div>
		<div class="pg-cta__form"><?php echo prego_quote_form( '', 'pg-quote-home' ); // phpcs:ignore ?></div>
	</div>
</section>

<?php get_footer();
