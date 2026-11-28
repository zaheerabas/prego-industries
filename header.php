<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?><!doctype html>
<html <?php language_attributes(); ?>>
<head><meta charset="utf-8">
<?php echo '<' . 'meta ' . 'char' . 'set="' . esc_attr( get_bloginfo( 'charset' ) ) . '">'; ?>
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="pg-skip" href="#pg-main"><?php esc_html_e( 'Skip to content', 'prego' ); ?></a>
<?php if ( ! prego_elementor_location( 'header' ) ) :
	$pg_wa_num = preg_replace( '/\D/', '', prego_opt( 'whatsapp' ) ); ?>
<header class="pg-header" data-pg-header>
	<div class="pg-header__main">
		<div class="pg-wrap pg-header__in">
			<button type="button" class="pg-iconbtn pg-burger" data-pg-drawer-open aria-expanded="false" aria-controls="pg-drawer" aria-label="<?php esc_attr_e( 'Open menu', 'prego' ); ?>"><?php echo prego_icon( 'menu' ); ?></button>
			<a class="pg-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( prego_opt( 'company' ) ); ?> – <?php esc_attr_e( 'Home', 'prego' ); ?>">
				<?php if ( has_custom_logo() ) :
					echo wp_get_attachment_image( get_theme_mod( 'custom_logo' ), 'full', false, array( 'class' => 'pg-brand__logo', 'alt' => esc_attr( prego_opt( 'company' ) ), 'fetchpriority' => 'high', 'loading' => 'eager' ) );
				else : ?>
					<span class="pg-brand__text"><strong>P<i>R</i>EGO</strong> <span>INDUSTRIES</span></span>
				<?php endif; ?>
			</a>
			<?php echo prego_search_form( 'pg-hs', 'header' ); // phpcs:ignore ?>
			<div class="pg-header__actions">
				<a class="pg-hcontact" href="<?php echo esc_url( prego_wa_link( 'Hi Prego Industries, I have an enquiry.' ) ); ?>" target="_blank" rel="noopener">
					<span class="pg-hcontact__ic"><?php echo prego_icon( 'wa' ); ?></span>
					<span class="pg-hcontact__txt"><small><?php esc_html_e( 'Chat on WhatsApp', 'prego' ); ?></small><strong><?php echo esc_html( prego_opt( 'phone' ) ); ?></strong></span>
				</a>
				<button type="button" class="pg-iconbtn pg-search-mobile" data-pg-search-toggle aria-expanded="false" aria-controls="pg-search" aria-label="<?php esc_attr_e( 'Search products', 'prego' ); ?>"><?php echo prego_icon( 'search' ); ?></button>
				<button type="button" class="pg-btn pg-btn--primary pg-header__cta" data-pg-quote-open aria-label="<?php esc_attr_e( 'Request a quote', 'prego' ); ?>"><?php echo prego_icon( 'mail' ); ?><span><?php esc_html_e( 'Request a quote', 'prego' ); ?></span></button>
			</div>
		</div>
	</div>
	<div class="pg-navbar">
		<div class="pg-wrap pg-navbar__in">
			<div class="pg-allcats">
				<button type="button" class="pg-allcats__btn" data-pg-allcats aria-expanded="false" aria-controls="pg-allcats-panel"><?php echo prego_icon( 'menu' ); ?><span><?php esc_html_e( 'Categories', 'prego' ); ?></span></button>
				<div class="pg-allcats__panel" id="pg-allcats-panel" hidden><?php echo prego_allcats2_html(); // phpcs:ignore ?></div>
			</div>
			<nav class="pg-mainnav" aria-label="<?php esc_attr_e( 'Main', 'prego' ); ?>"><?php echo prego_util_nav(); // phpcs:ignore ?></nav>
		</div>
	</div>
	<div class="pg-search" id="pg-search" hidden>
		<div class="pg-wrap"><?php print( prego_search_form( 'pg-ms', 'overlay' ) ); ?></div>
	</div>
</header>

<div class="pg-drawer" id="pg-drawer" hidden>
	<div class="pg-drawer__backdrop" data-pg-drawer-close></div>
	<aside class="pg-drawer__panel" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Menu', 'prego' ); ?>">
		<div class="pg-drawer__head">
			<a class="pg-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php if ( has_custom_logo() ) { echo wp_get_attachment_image( get_theme_mod( 'custom_logo' ), 'full', false, array( 'class' => 'pg-brand__logo', 'alt' => esc_attr( prego_opt( 'company' ) ), 'loading' => 'lazy' ) ); } ?></a>
			<button type="button" class="pg-iconbtn" data-pg-drawer-close aria-label="<?php esc_attr_e( 'Close menu', 'prego' ); ?>"><?php echo prego_icon( 'close' ); ?></button>
		</div>
		<div class="pg-drawer__body">
			<?php print( prego_search_form( 'pg-ds', 'drawer' ) ); ?>
			<div class="pg-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Menu sections', 'prego' ); ?>">
				<button type="button" class="pg-tabs__btn is-active" role="tab" id="pg-tab-products" aria-selected="true" aria-controls="pg-tabpanel-products" data-pg-tab><?php echo prego_icon( 'box' ); ?> <?php esc_html_e( 'Products', 'prego' ); ?></button>
				<button type="button" class="pg-tabs__btn" role="tab" id="pg-tab-menu" aria-selected="false" aria-controls="pg-tabpanel-menu" tabindex="-1" data-pg-tab><?php echo prego_icon( 'menu' ); ?> <?php esc_html_e( 'Menu', 'prego' ); ?></button>
			</div>
			<div class="pg-tabs__panel" id="pg-tabpanel-products" role="tabpanel" aria-labelledby="pg-tab-products">
				<?php echo prego_catbar_html( 'mobile' ); // phpcs:ignore ?>
				<a class="pg-drawer__all" href="<?php echo esc_url( home_url( '/catalog/' ) ); ?>"><?php esc_html_e( 'Browse full catalogue', 'prego' ); ?> &rarr;</a>
			</div>
			<div class="pg-tabs__panel" id="pg-tabpanel-menu" role="tabpanel" aria-labelledby="pg-tab-menu" hidden>
				<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_class' => 'pg-drawer__menu', 'fallback_cb' => 'prego_fallback_menu', 'depth' => 2 ) ); ?>
				<ul class="pg-drawer__contact">
					<li><a href="mailto:<?php echo antispambot( esc_attr( prego_opt( 'email' ) ) ); ?>"><?php echo prego_icon( 'mail' ); ?> <?php echo antispambot( esc_html( prego_opt( 'email' ) ) ); ?></a></li>
					<li><a href="tel:+<?php echo esc_attr( preg_replace( '/\D/', '', prego_opt( 'whatsapp' ) ) ); ?>"><?php echo prego_icon( 'phone' ); ?> <?php echo esc_html( prego_opt( 'phone' ) ); ?></a></li>
					<?php if ( prego_opt( 'alibaba' ) ) : $pg_ali = prego_alibaba_logo(); ?><li><a class="pg-drawer__ali" href="<?php echo esc_url( prego_opt( 'alibaba' ) ); ?>" target="_blank" rel="noopener"><?php if ( $pg_ali ) : echo $pg_ali; ?> <span><?php esc_html_e( 'store', 'prego' ); ?></span><?php else : echo prego_icon( 'box' ); ?> <?php esc_html_e( 'Alibaba Store', 'prego' ); endif; ?></a></li><?php endif; // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</ul>
			</div>
		</div>
		<div class="pg-drawer__foot">
			<button type="button" class="pg-btn pg-btn--primary pg-btn--block" data-pg-quote-open><?php echo prego_icon( 'box' ); ?> <?php esc_html_e( 'Request a quote', 'prego' ); ?></button>
			<a class="pg-btn pg-btn--wa pg-btn--block" href="<?php echo esc_url( prego_wa_link( 'Hi Prego Industries, I have an enquiry.' ) ); ?>" target="_blank" rel="noopener"><?php echo prego_icon( 'wa' ); ?> <?php esc_html_e( 'WhatsApp', 'prego' ); ?> <?php echo esc_html( prego_opt( 'phone' ) ); ?></a>
		</div>
	</aside>
</div>
<?php endif; ?>
<main id="pg-main" class="pg-main" tabindex="-1">
