<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
</main>
<?php if ( ! prego_elementor_location( 'footer' ) ) : ?>
<footer class="pg-footer">
	<div class="pg-wrap">
		<div class="pg-footer__card">
			<div class="pg-footer__grid">
				<div class="pg-footer__about">
					<a class="pg-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php
						if ( has_custom_logo() ) { echo wp_get_attachment_image( get_theme_mod( 'custom_logo' ), 'full', false, array( 'class' => 'pg-brand__logo', 'alt' => esc_attr( prego_opt( 'company' ) ), 'loading' => 'lazy' ) ); }
						else { echo '<span class="pg-brand__text"><strong>P<i>R</i>EGO</strong> <span>INDUSTRIES</span></span>'; } ?></a>
					<p><?php esc_html_e( 'Prego Industries is a manufacturer and exporter of sportswear, team uniforms, streetwear, fitness wear, leather garments and accessories — made to order in Sialkot with your logo, labels and packaging.', 'prego' ); ?></p>
					<ul class="pg-social">
						<li><a href="<?php echo esc_url( prego_wa_link() ); ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><?php echo prego_icon( 'wa' ); ?></a></li>
						<li><a href="mailto:<?php echo antispambot( esc_attr( prego_opt( 'email' ) ) ); ?>" aria-label="Email"><?php echo prego_icon( 'mail' ); ?></a></li>
						<?php foreach ( array( 'alibaba' => 'Alibaba', 'facebook' => 'Facebook', 'instagram' => 'Instagram', 'linkedin' => 'LinkedIn' ) as $k => $label ) : if ( prego_opt( $k ) ) : ?>
							<?php $pg_ali = 'alibaba' === $k ? prego_alibaba_logo() : ''; ?>
							<li><a class="pg-social__txt<?php echo $pg_ali ? ' pg-social__ali' : ''; ?>" href="<?php echo esc_url( prego_opt( $k ) ); ?>" target="_blank" rel="noopener"<?php echo $pg_ali ? ' aria-label="' . esc_attr__( 'Our store on Alibaba.com', 'prego' ) . '"' : ''; ?>><?php echo $pg_ali ? $pg_ali : esc_html( $label ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a></li>
						<?php endif; endforeach; ?>
					</ul>
				</div>
				<div>
					<h2 class="pg-footer__h"><?php esc_html_e( 'Helpful Links', 'prego' ); ?></h2>
					<?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'menu_class' => 'pg-footer__list', 'depth' => 1, 'fallback_cb' => false ) ); ?>
				</div>
				<div>
					<h2 class="pg-footer__h"><?php esc_html_e( 'Our Categories', 'prego' ); ?></h2>
					<ul class="pg-footer__list">
						<?php if ( taxonomy_exists( 'product_cat' ) ) {
							$cats = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => 0, 'hide_empty' => true, 'exclude' => get_option( 'default_product_cat' ) ) );
							if ( ! is_wp_error( $cats ) ) {
								usort( $cats, function ( $x, $y ) { return (int) $y->count - (int) $x->count; } );
								foreach ( array_slice( $cats, 0, 8 ) as $c ) { printf( '<li><a href="%s">%s</a></li>', esc_url( get_term_link( $c ) ), esc_html( html_entity_decode( $c->name ) ) ); }
							}
						} ?>
					</ul>
				</div>
				<div>
					<h2 class="pg-footer__h"><?php esc_html_e( 'Our Policy', 'prego' ); ?></h2>
					<?php wp_nav_menu( array( 'theme_location' => 'legal', 'container' => false, 'menu_class' => 'pg-footer__list', 'depth' => 1, 'fallback_cb' => false ) ); ?>
				</div>
			</div>
			<div class="pg-footer__bar">
				<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( prego_opt( 'company' ) ); ?>. <?php esc_html_e( 'All rights reserved.', 'prego' ); ?></p>
				<p class="pg-footer__contact"><a href="mailto:<?php echo antispambot( esc_attr( prego_opt( 'email' ) ) ); ?>"><?php echo antispambot( esc_html( prego_opt( 'email' ) ) ); ?></a><a href="<?php echo esc_url( prego_wa_link() ); ?>" target="_blank" rel="noopener"><?php echo esc_html( prego_opt( 'phone' ) ); ?></a><span><?php esc_html_e( 'Sialkot, Pakistan', 'prego' ); ?></span></p>
			</div>
		</div>
		<p class="pg-footer__mark" aria-hidden="true">PREGOINDUSTRIES</p>
	</div>
</footer>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
