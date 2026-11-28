<?php
/**
 * One-click site setup: pages, menus, reading/permalink, WooCommerce & Yoast defaults.
 * Safe to run more than once (pages are matched by path and not overwritten).
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function prego_page_content( $slug ) {
	$co    = esc_html( prego_opt( 'company' ) );
	$email = esc_html( prego_opt( 'email' ) );
	$phone = esc_html( prego_opt( 'phone' ) );
	$addr  = esc_html( prego_opt( 'address' ) );
	switch ( $slug ) {
		case 'about':
			return "<!-- wp:paragraph --><p class=\"pg-lead\">{$co} is a manufacturer and exporter of apparel and accessories based in Sialkot, Pakistan. We produce sportswear, team uniforms, streetwear, fitness wear, leather garments and accessories for brands, clubs and retailers worldwide.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>Our factory</h2><!-- /wp:heading -->
<!-- wp:list --><ul><li>1,000–3,000 m² production facility with more than 10 production lines</li><li>51–100 skilled staff across cutting, stitching, printing, embroidery and finishing</li><li>OEM, private label and design services</li><li>Main markets: North America, South America, Central America, Europe and the Middle East</li></ul><!-- /wp:list -->
<!-- wp:heading --><h2>What we make</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Hoodies, tracksuits, joggers and T-shirts; soccer, basketball, American football, rugby, volleyball, ice hockey and martial-arts uniforms; gym and yoga wear; leather jackets, vests and belts; puffer, varsity and windbreaker jackets; caps, beanies, socks, patches and other accessories.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>How we work</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Every order starts with your brief and a sample. Once you approve it, we produce in bulk, check every piece, pack to your specification and ship FOB, EXW or by express courier. Payment is by T/T.</p><!-- /wp:paragraph -->
<!-- wp:shortcode -->[prego_quote_form]<!-- /wp:shortcode -->";
		case 'oem-private-label':
			return "<!-- wp:paragraph --><p class=\"pg-lead\">Launch or grow your clothing line with {$co} as your production partner. We make your designs — or adapt ours — under your brand name.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>What you can customise</h2><!-- /wp:heading -->
<!-- wp:list --><ul><li><strong>Fabric &amp; weight</strong> – cotton fleece, French terry, polyester mesh, spandex blends, genuine leather and more</li><li><strong>Colours &amp; sizing</strong> – Pantone matching and your own size chart, from youth to plus sizes</li><li><strong>Decoration</strong> – sublimation, screen and puff print, DTF, DTG, embroidery, patches, rhinestones, acid wash and distressing</li><li><strong>Branding</strong> – woven or printed neck labels, care labels, hang tags, polybags and cartons</li></ul><!-- /wp:list -->
<!-- wp:heading --><h2>The process</h2><!-- /wp:heading -->
<!-- wp:list {\"ordered\":true} --><ol><li>Send your tech pack, sketch or reference photos with quantities and target price.</li><li>We confirm fabric, decoration and price per piece, then make a sample.</li><li>After your approval, bulk production starts with progress photos.</li><li>Final quality check, packing to your specification and dispatch.</li></ol><!-- /wp:list -->
<!-- wp:heading --><h2>Minimum order quantities</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Many catalog styles start from 2 pieces; custom team uniforms usually from 8–25 sets. The exact MOQ is shown on each product page.</p><!-- /wp:paragraph -->
<!-- wp:shortcode -->[prego_quote_form]<!-- /wp:shortcode -->";
		case 'faqs':
			return "<!-- wp:paragraph --><p class=\"pg-lead\">Find answers to frequently asked questions about {$co}, our apparel manufacturing process, customization options, samples, shipping and support.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>General</h2><!-- /wp:heading -->
<!-- wp:html --><details class=\"pg-faq\"><summary>What do you manufacture?</summary><div><p>We specialize in custom apparel manufacturing, including sportswear, streetwear, gym wear and tactical clothing — plus team uniforms, martial-arts uniforms, leather garments, jackets and accessories.</p></div></details>
<details class=\"pg-faq\"><summary>Do you provide fully customized products?</summary><div><p>Yes. We work as an OEM / ODM and private-label manufacturer: you choose the design, fabric, colours, sizes, branding and packaging, or start from one of our catalog styles.</p></div></details>
<details class=\"pg-faq\"><summary>Where is your factory?</summary><div><p>Our production facility is in Sialkot, Pakistan ({$addr}).</p></div></details><!-- /wp:html -->
<!-- wp:heading --><h2>Orders &amp; MOQ</h2><!-- /wp:heading -->
<!-- wp:html --><details class=\"pg-faq\"><summary>What is your minimum order quantity (MOQ)?</summary><div><p>For fully custom production our MOQ generally starts from 30–50 pieces per design. Many catalog styles are available from lower quantities — the MOQ is shown on each product page.</p></div></details>
<details class=\"pg-faq\"><summary>Do you accept small orders?</summary><div><p>Yes, we accept small and trial orders for new brands and teams. Tell us your quantity and we will suggest the most cost-effective option.</p></div></details>
<details class=\"pg-faq\"><summary>What is the production lead time?</summary><div><p>Lead time depends on the product, decoration and quantity and is confirmed in your quotation. Production starts after sample approval and deposit.</p></div></details><!-- /wp:html -->
<!-- wp:heading --><h2>Samples &amp; Prototypes</h2><!-- /wp:heading -->
<!-- wp:html --><details class=\"pg-faq\"><summary>Can I get a sample before the bulk order?</summary><div><p>Yes. Request sample garments before bulk orders so you can check fit, fabric, colours and print quality. Sample cost and timing are confirmed with your quote.</p></div></details><!-- /wp:html -->
<!-- wp:heading --><h2>Branding &amp; Customization</h2><!-- /wp:heading -->
<!-- wp:html --><details class=\"pg-faq\"><summary>Can I add my brand logo?</summary><div><p>Yes, we support embroidery, screen printing, puff print, sublimation, DTF and DTG printing, patches and rhinestone transfers.</p></div></details>
<details class=\"pg-faq\"><summary>Do you offer private-label options?</summary><div><p>Yes — woven or printed neck labels, care labels, hang tags, custom polybags and cartons with your branding.</p></div></details>
<details class=\"pg-faq\"><summary>Can you match my fabric and colours?</summary><div><p>We source the fabric weight and composition you specify and match colours to Pantone references.</p></div></details><!-- /wp:html -->
<!-- wp:heading --><h2>Shipping &amp; Payment</h2><!-- /wp:heading -->
<!-- wp:html --><details class=\"pg-faq\"><summary>Do you ship worldwide?</summary><div><p>Yes. We ship by express courier for samples and small orders, and FOB or EXW for bulk shipments via Sialkot, Lahore or Karachi.</p></div></details>
<details class=\"pg-faq\"><summary>Which payment methods do you accept?</summary><div><p>T/T bank transfer in USD. Terms are confirmed in your quotation.</p></div></details><!-- /wp:html -->
<!-- wp:heading --><h2>Support &amp; Contact</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Reach out for inquiries or assistance: email <a href=\"mailto:{$email}\">{$email}</a> or WhatsApp {$phone}. Start your custom order below.</p><!-- /wp:paragraph -->
<!-- wp:shortcode -->[prego_quote_form]<!-- /wp:shortcode -->";
		case 'catalog':
			return "<!-- wp:paragraph --><p class=\"pg-lead\">Browse our product catalogues by line. Every style can be produced with your logo, labels, fabric and colours.</p><!-- /wp:paragraph -->
<!-- wp:shortcode -->[prego_categories]<!-- /wp:shortcode -->
<!-- wp:heading --><h2>Need a PDF catalogue?</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Tell us which product lines you are interested in and we will send the latest catalogue with MOQs and price ranges.</p><!-- /wp:paragraph -->
<!-- wp:shortcode -->[prego_quote_form product=\"PDF catalogue request\"]<!-- /wp:shortcode -->";
		case 'careers':
			return "<!-- wp:paragraph --><p class=\"pg-lead\">Build your career in apparel manufacturing with {$co} in Sialkot. We are a growing team of 51–100 people across production, quality and export.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>Where you could work</h2><!-- /wp:heading -->
<!-- wp:list --><ul><li><strong>Production</strong> – cutting, stitching, finishing and packing</li><li><strong>Decoration</strong> – embroidery, screen printing, sublimation and heat transfer</li><li><strong>Quality control</strong> – inline and final inspection</li><li><strong>Merchandising &amp; export</strong> – buyer communication, sampling and shipping documents</li><li><strong>Design &amp; digital</strong> – tech packs, artwork and online marketing</li></ul><!-- /wp:list -->
<!-- wp:heading --><h2>How to apply</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Send your CV and the role you are interested in to <a href=\"mailto:{$email}\">{$email}</a> with the subject “Job application”, or visit us at {$addr}. We review every application and contact shortlisted candidates.</p><!-- /wp:paragraph -->";
		case 'contact':
			return "<!-- wp:paragraph --><p class=\"pg-lead\">Tell us what you need — product, quantity, sizes and artwork — and we will reply within 24 hours.</p><!-- /wp:paragraph -->
<!-- wp:list --><ul><li><strong>Email:</strong> <a href=\"mailto:{$email}\">{$email}</a></li><li><strong>WhatsApp / phone:</strong> {$phone}</li><li><strong>Factory:</strong> {$addr}</li></ul><!-- /wp:list -->
<!-- wp:shortcode -->[prego_quote_form]<!-- /wp:shortcode -->";
		case 'return-refund-policy':
			return "<!-- wp:paragraph --><p>This policy explains when products supplied by {$co} can be returned, replaced or refunded. Because most orders are made to the buyer's specification, it applies to the conditions below unless a different agreement was made in writing.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>1. When a claim is accepted</h2><!-- /wp:heading -->
<!-- wp:list --><ul><li>The goods arrived damaged or defective.</li><li>The wrong item, colour or size was shipped.</li><li>The goods do not match the approved sample or agreed specification.</li></ul><!-- /wp:list -->
<!-- wp:heading --><h2>2. How to make a claim</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Email {$email} within 7 days of delivery with your order number, photos or video of the issue and the quantity affected. We reply within 2 business days.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>3. What is not covered</h2><!-- /wp:heading -->
<!-- wp:list --><ul><li>Custom or private-label goods made to an approved sample, unless they are defective.</li><li>Damage from misuse, washing against the care label, or normal wear.</li><li>Minor colour differences caused by screens, dye lots or fabric batches within accepted tolerance.</li></ul><!-- /wp:list -->
<!-- wp:heading --><h2>4. Resolution</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Depending on the case we will remake or replace the affected pieces, credit them against your next order, or refund their value to the original payment method.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>5. Return shipping</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Unless the error was ours, the buyer pays return shipping, and original shipping fees are not refundable. Please use a tracked service.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>6. Contact</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>{$co} · {$addr} · {$email} · WhatsApp {$phone}</p><!-- /wp:paragraph -->";
		case 'privacy-policy':
			return "<!-- wp:paragraph --><p>{$co} respects your privacy. This page explains what we collect through this website and how we use it.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>What we collect</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>When you send a quote request or message we receive the details you enter: name, company, email, phone/WhatsApp, country and your requirements. Our server also records standard technical logs (IP address, browser, pages visited).</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>How we use it</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Only to reply to your enquiry, prepare quotations and samples, fulfil orders and keep business records. We do not sell your data. We share it only with service providers we need for these purposes, such as couriers and email hosting.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>Your choices</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Email {$email} to see, correct or delete the information we hold about you.</p><!-- /wp:paragraph -->";
		case 'terms-conditions':
			return "<!-- wp:paragraph --><p>These terms apply to quotations and orders placed with {$co}.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>Quotations</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Quotes are valid for 30 days and are based on the quantity, fabric, decoration and delivery terms stated in them. Product images on this website show styles we can produce; final details follow the approved sample.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>Samples and approval</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Bulk production starts after the buyer approves the sample and pays the agreed deposit.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>Payment and delivery</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Payment is by T/T in USD unless agreed otherwise. Delivery terms are FOB, EXW or express courier as stated in the quotation. Lead times run from sample approval and deposit receipt.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>Artwork and trademarks</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>The buyer confirms they have the right to use any logos or artwork supplied for production.</p><!-- /wp:paragraph -->";
		case 'shipping-policy':
			return "<!-- wp:paragraph --><p>{$co} ships worldwide from Sialkot, Pakistan.</p><!-- /wp:paragraph -->
<!-- wp:list --><ul><li><strong>Express courier</strong> (DHL, FedEx, UPS or similar) for samples and smaller orders, door to door.</li><li><strong>FOB</strong> via Sialkot dry port, Lahore airport or Karachi sea port for bulk shipments.</li><li><strong>EXW</strong> collection from our factory by your forwarder.</li></ul><!-- /wp:list -->
<!-- wp:paragraph --><p>Shipping cost and transit time are confirmed in your quotation. Import duties and taxes in the destination country are paid by the buyer unless agreed otherwise. Tracking details are shared as soon as goods are dispatched.</p><!-- /wp:paragraph -->";
	}
	return '';
}

function prego_ensure_page( $slug, $title, $parent = 0, $template = '' ) {
	$path = $parent ? get_post_field( 'post_name', $parent ) . '/' . $slug : $slug;
	$page = get_page_by_path( $path );
	if ( $page ) { return $page->ID; }
	$id = wp_insert_post( array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => $title,
		'post_name'    => $slug,
		'post_parent'  => $parent,
		'post_content' => prego_page_content( $slug ),
	) );
	if ( $template && ! is_wp_error( $id ) ) { update_post_meta( $id, '_wp_page_template', $template ); }
	return is_wp_error( $id ) ? 0 : $id;
}

function prego_build_menus() {
	$ids = array();
	foreach ( array( 'primary' => 'Primary', 'footer' => 'Footer company', 'legal' => 'Footer policies' ) as $loc => $name ) {
		$m = wp_get_nav_menu_object( 'Prego ' . $name );
		if ( $m ) { foreach ( (array) wp_get_nav_menu_items( $m->term_id ) as $it ) { wp_delete_post( $it->ID, true ); } $ids[ $loc ] = $m->term_id; }
		else { $ids[ $loc ] = wp_create_nav_menu( 'Prego ' . $name ); }
	}
	$page = function ( $path ) { $p = get_page_by_path( $path ); return $p ? $p->ID : 0; };
	$add_page = function ( $menu, $pid, $parent = 0, $title = '' ) {
		if ( ! $pid ) { return 0; }
		return wp_update_nav_menu_item( $menu, 0, array( 'menu-item-object' => 'page', 'menu-item-object-id' => $pid, 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish', 'menu-item-parent-id' => $parent, 'menu-item-title' => $title ) );
	};

	$p = $ids['primary'];
	$add_page( $p, $page( 'home' ), 0, 'Home' );
	$about = $add_page( $p, $page( 'about' ), 0, 'About' );
	$add_page( $p, $page( 'about' ), $about, 'Our Company' );
	$add_page( $p, $page( 'oem-private-label' ), $about, 'OEM & Private Label' );
	$add_page( $p, $page( 'careers' ), $about, 'Careers' );
	$add_page( $p, $page( 'contact' ), 0, 'Contact' );
	$add_page( $p, $page( 'catalog' ), 0, 'Catalog' );
	$add_page( $p, $page( 'news' ), 0, 'Blog' );
	$help = $add_page( $p, $page( 'faqs' ), 0, 'Help' );
	$add_page( $p, $page( 'faqs' ), $help, 'FAQs' );
	$add_page( $p, $page( 'about/shipping-policy' ), $help, 'Shipping Policy' );
	$add_page( $p, $page( 'about/return-refund-policy' ), $help, 'Return & Refund Policy' );
	$add_page( $p, $page( 'about/terms-conditions' ), $help, 'Terms & Conditions' );
	$add_page( $p, $page( 'about/privacy-policy' ), $help, 'Privacy Policy' );

	foreach ( array( 'about' => 'Our Company', 'catalog' => 'Catalogue', 'faqs' => 'FAQs', 'careers' => 'Careers', 'oem-private-label' => 'OEM & Private Label', 'contact' => 'Request For Quote', 'news' => 'Blogs & Articles' ) as $path => $t ) { $add_page( $ids['footer'], $page( $path ), 0, $t ); }
	foreach ( array( 'about/return-refund-policy' => 'Return & refund policy', 'about/shipping-policy' => 'Shipping policy', 'about/privacy-policy' => 'Privacy policy', 'about/terms-conditions' => 'Terms & conditions' ) as $path => $t ) { $add_page( $ids['legal'], $page( $path ), 0, $t ); }

	set_theme_mod( 'nav_menu_locations', $ids );
}

function prego_run_setup() {
	$log = array();
	$home  = prego_ensure_page( 'home', 'Home' );
	$about = prego_ensure_page( 'about', 'About Prego Industries' );
	foreach ( array( 'return-refund-policy' => 'Return & Refund Policy', 'privacy-policy' => 'Privacy Policy', 'terms-conditions' => 'Terms & Conditions', 'shipping-policy' => 'Shipping Policy' ) as $s => $t ) {
		prego_ensure_page( $s, $t, $about );
	}
	prego_ensure_page( 'oem-private-label', 'OEM & Private Label Clothing Manufacturing' );
	prego_ensure_page( 'contact', 'Contact Us' );
	$news = prego_ensure_page( 'news', 'News' );
	prego_ensure_page( 'faqs', 'Frequently Asked Questions' );
	prego_ensure_page( 'catalog', 'Our Product Catalogues' );
	prego_ensure_page( 'careers', 'Careers at Prego Industries' );
	$log[] = 'Pages ready';

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $home );
	update_option( 'page_for_posts', $news );
	update_option( 'wp_page_for_privacy_policy', (int) get_page_by_path( 'about/privacy-policy' )->ID );
	update_option( 'blogname', 'Prego Industries' );
	update_option( 'blogdescription', 'Apparel, Sportswear & Leather Manufacturer and Exporter' );
	update_option( 'default_comment_status', 'closed' );
	update_option( 'blog_public', 1 );
	update_option( 'timezone_string', 'Asia/Karachi' );

	// Remove install samples.
	$sample = get_page_by_path( 'sample-page' );
	if ( $sample ) { wp_trash_post( $sample->ID ); }
	$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
	if ( $hello ) { wp_trash_post( $hello->ID ); }

	global $wp_rewrite;
	$wp_rewrite->set_permalink_structure( '/%postname%/' );
	$log[] = 'Reading + permalinks set';

	if ( class_exists( 'WooCommerce' ) ) {
		update_option( 'woocommerce_coming_soon', 'no' );
		update_option( 'woocommerce_store_pages_only', 'no' );
		update_option( 'woocommerce_enable_reviews', 'no' );
		update_option( 'woocommerce_currency', 'USD' );
		update_option( 'woocommerce_default_country', 'PK:PB' );
		update_option( 'woocommerce_store_city', 'Sialkot' );
		update_option( 'woocommerce_store_address', 'Bheri Main Stop, Marakiwal' );
		update_option( 'woocommerce_manage_stock', 'no' );
		update_option( 'woocommerce_shop_page_display', '' );
		update_option( 'woocommerce_catalog_columns', 4 );
		update_option( 'woocommerce_thumbnail_cropping', '1:1' );
		update_option( 'woocommerce_allow_tracking', 'no' );
		update_option( 'woocommerce_show_marketplace_suggestions', 'no' );
		update_option( 'woocommerce_task_list_hidden', 'yes' );
		$shop_id = wc_get_page_id( 'shop' );
		if ( $shop_id > 0 ) { wp_update_post( array( 'ID' => $shop_id, 'post_title' => 'Products', 'post_name' => 'products' ) ); }
		$log[] = 'WooCommerce configured (catalog mode, store live)';
	}
	if ( defined( 'WPSEO_VERSION' ) ) {
		$t = get_option( 'wpseo_titles', array() );
		$t['breadcrumbs-enable']   = true;
		$t['company_or_person']    = 'company';
		$t['company_name']         = 'Prego Industries';
		$t['website_name']         = 'Prego Industries';
		$t['separator']            = 'sc-pipe';
		$t['noindex-prego_quote']  = true;
		$t['metadesc-product']            = '%%excerpt%%';
		$t['title-product']               = '%%title%% %%sep%% %%sitename%%';
		$t['metadesc-tax-product_cat']    = '%%term_description%%';
		$t['title-tax-product_cat']       = '%%term_title%% Manufacturer %%sep%% %%sitename%%';
		$t['metadesc-home-wpseo']         = 'Prego Industries manufactures custom sportswear, team uniforms, streetwear, leather jackets and accessories in Sialkot, Pakistan. OEM & private label, low MOQs, worldwide shipping.';
		$t['title-home-wpseo']            = 'Prego Industries %%sep%% Custom Apparel, Sportswear & Leather Manufacturer';
		$t['breadcrumbs-home']            = 'Home';
		$t['disable-attachment']          = true;
		$t['disable-author']              = true;
		$t['disable-date']                = true;
		$t['noindex-tax-product_tag']     = true;
		$t['noindex-tax-product_shipping_class'] = true;
		$t['noindex-ptarchive-prego_quote'] = true;
		$t['title-page']                  = '%%title%% %%sep%% %%sitename%%';
		$t['title-post']                  = '%%title%% %%sep%% %%sitename%%';
		$t['metadesc-post']               = '%%excerpt%%';
		$t['social-image-url-product']    = '';
		update_option( 'wpseo_titles', $t );
		// Titles/descriptions carried over from the previously indexed site.
		$legacy = array(
			'home'     => array( 'Prego Industries | Premium Apparel Manufacturer & Exporter', "Prego Industries is a trusted apparel manufacturer and exporter offering premium men's, women's, and children's clothing and fashion accessories worldwide." ),
			'faqs'     => array( 'FAQs | Apparel Manufacturer & Exporter', 'Find answers to frequently asked questions about Prego Industries, our apparel manufacturing process, customization options, MOQ, samples and shipping.' ),
			'catalog'  => array( 'Our Product Catalogues | Prego Industries', 'Browse Prego Industries product catalogues: casual wear, sportswear, fitness wear, jackets, leather goods, martial arts and accessories — OEM & private label.' ),
			'careers'  => array( 'Careers at Prego Industries | Industrial & Manufacturing Jobs', 'Join Prego Industries in Sialkot: careers in apparel production, decoration, quality control, merchandising and export.' ),
			'contact'  => array( 'Contact Us | Prego Industries', 'Contact Prego Industries for custom apparel quotes, samples and OEM / private-label orders. Email, WhatsApp and factory address.' ),
			'about'    => array( 'About Us | Prego Industries', 'OEM / ODM apparel manufacturer with flexible customization for brands and bulk buyers, reliable lead times and structured workflows for timely delivery.' ),
			'about/terms-conditions'     => array( 'Terms & Conditions | Prego Industries', '' ),
			'about/return-refund-policy' => array( 'Return & Refund Policy | Prego Industries', 'This Return and Refund Policy explains product return and refund conditions at Prego Industries.' ),
		);
		foreach ( $legacy as $path => $m ) {
			$pg = get_page_by_path( $path );
			if ( ! $pg ) { continue; }
			update_post_meta( $pg->ID, '_yoast_wpseo_title', $m[0] );
			if ( $m[1] ) { update_post_meta( $pg->ID, '_yoast_wpseo_metadesc', $m[1] ); }
		}
		$log[] = 'Yoast configured';
	}
	prego_build_menus();
	$log[] = 'Menus built';
	delete_option( 'prego_legacy_sku_map' );
	if ( function_exists( 'prego_flush_menu_cache' ) ) { prego_flush_menu_cache(); }
	flush_rewrite_rules();
	update_option( 'prego_setup_done', time() );
	return $log;
}
