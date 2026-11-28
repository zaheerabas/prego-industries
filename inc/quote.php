<?php
/**
 * Request-a-Quote: stored as private "Quote requests" + emailed.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'init', function () {
	register_post_type( 'prego_quote', array(
		'labels'          => array(
			'name'          => __( 'Quote requests', 'prego' ),
			'singular_name' => __( 'Quote request', 'prego' ),
			'menu_name'     => __( 'Quote requests', 'prego' ),
		),
		'public'          => false,
		'show_ui'         => true,
		'menu_icon'       => 'dashicons-email-alt',
		'menu_position'   => 56,
		'supports'        => array( 'title', 'editor' ),
		'capability_type' => 'post',
		'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap'    => true,
	) );
} );

/** Render the quote form. $product = product name to prefill. */
function prego_quote_form( $product = '', $id = 'pg-quote-form' ) {
	ob_start(); ?>
	<form class="pg-form" id="<?php echo esc_attr( $id ); ?>" data-pg-quote novalidate>
		<div class="pg-form__grid">
			<p class="pg-field"><label for="<?php echo esc_attr( $id ); ?>-name"><?php esc_html_e( 'Full name', 'prego' ); ?> <span aria-hidden="true">*</span></label>
				<input id="<?php echo esc_attr( $id ); ?>-name" name="name" type="text" autocomplete="name" required></p>
			<p class="pg-field"><label for="<?php echo esc_attr( $id ); ?>-company"><?php esc_html_e( 'Company / brand', 'prego' ); ?></label>
				<input id="<?php echo esc_attr( $id ); ?>-company" name="company" type="text" autocomplete="organization"></p>
			<p class="pg-field"><label for="<?php echo esc_attr( $id ); ?>-email"><?php esc_html_e( 'Email', 'prego' ); ?> <span aria-hidden="true">*</span></label>
				<input id="<?php echo esc_attr( $id ); ?>-email" name="email" type="email" autocomplete="email" required></p>
			<p class="pg-field"><label for="<?php echo esc_attr( $id ); ?>-wa"><?php esc_html_e( 'WhatsApp / phone', 'prego' ); ?></label>
				<input id="<?php echo esc_attr( $id ); ?>-wa" name="whatsapp" type="tel" autocomplete="tel"></p>
			<p class="pg-field"><label for="<?php echo esc_attr( $id ); ?>-country"><?php esc_html_e( 'Country', 'prego' ); ?></label>
				<input id="<?php echo esc_attr( $id ); ?>-country" name="country" type="text" autocomplete="country-name"></p>
			<p class="pg-field"><label for="<?php echo esc_attr( $id ); ?>-qty"><?php esc_html_e( 'Quantity', 'prego' ); ?></label>
				<input id="<?php echo esc_attr( $id ); ?>-qty" name="qty" type="text" inputmode="numeric" placeholder="<?php esc_attr_e( 'e.g. 200 pcs', 'prego' ); ?>"></p>
			<p class="pg-field pg-field--full"><label for="<?php echo esc_attr( $id ); ?>-product"><?php esc_html_e( 'Product(s)', 'prego' ); ?></label>
				<input id="<?php echo esc_attr( $id ); ?>-product" name="product" type="text" value="<?php echo esc_attr( $product ); ?>" data-pg-product></p>
			<p class="pg-field pg-field--full"><label for="<?php echo esc_attr( $id ); ?>-msg"><?php esc_html_e( 'Requirements', 'prego' ); ?> <span aria-hidden="true">*</span></label>
				<textarea id="<?php echo esc_attr( $id ); ?>-msg" name="message" rows="4" required placeholder="<?php esc_attr_e( 'Fabric, colours, sizes, logo / print method, target delivery date…', 'prego' ); ?>"></textarea></p>
			<p class="pg-hp" aria-hidden="true"><label>Website <input name="website" type="text" tabindex="-1" autocomplete="off"></label></p>
		</div>
		<div class="pg-form__foot">
			<button type="submit" class="pg-btn pg-btn--primary"><?php esc_html_e( 'Send quote request', 'prego' ); ?></button>
			<a class="pg-btn pg-btn--ghost" href="<?php echo esc_url( prego_wa_link( $product ? 'Hi Prego Industries, I would like a quote for: ' . $product : 'Hi Prego Industries, I would like a quote.' ) ); ?>" target="_blank" rel="noopener"><?php echo prego_icon( 'wa' ); ?> <?php esc_html_e( 'WhatsApp instead', 'prego' ); ?></a>
		</div>
		<p class="pg-form__status" role="status" aria-live="polite"></p>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'prego_quote_form', function ( $atts ) {
	$atts = shortcode_atts( array( 'product' => '' ), $atts );
	return prego_quote_form( $atts['product'], 'pg-quote-sc-' . wp_rand( 100, 999 ) );
} );

/** Modal printed once in the footer. */
add_action( 'wp_footer', function () { ?>
	<div class="pg-modal" id="pg-quote-modal" hidden>
		<div class="pg-modal__backdrop" data-pg-close></div>
		<div class="pg-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="pg-modal-title">
			<button class="pg-modal__close" type="button" data-pg-close aria-label="<?php esc_attr_e( 'Close', 'prego' ); ?>"><?php echo prego_icon( 'close' ); ?></button>
			<h2 id="pg-modal-title" class="pg-modal__title"><?php esc_html_e( 'Request a quote', 'prego' ); ?></h2>
			<p class="pg-modal__sub"><?php esc_html_e( 'Tell us the style, quantity and sizes. We reply within 24 hours.', 'prego' ); ?></p>
			<?php echo prego_quote_form( '', 'pg-quote-modal-form' ); // phpcs:ignore ?>
		</div>
	</div>
	<nav class="pg-rail" aria-label="<?php esc_attr_e( 'Contact', 'prego' ); ?>">
		<button type="button" class="pg-rail__item" data-pg-quote-open><?php echo prego_icon( 'mail' ); ?><span><?php esc_html_e( 'Contact Supplier', 'prego' ); ?></span></button>
		<a class="pg-rail__item pg-rail__item--wa" href="<?php echo esc_url( prego_wa_link( 'Hi Prego Industries, I have an enquiry.' ) ); ?>" target="_blank" rel="noopener"><?php echo prego_icon( 'wa' ); ?><span><?php esc_html_e( 'Chat Now', 'prego' ); ?></span></a>
		<button type="button" class="pg-rail__item pg-rail__top" data-pg-top aria-label="<?php esc_attr_e( 'Back to top', 'prego' ); ?>"><svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="M12 19V5m-6 6 6-6 6 6M5 3h14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg><span><?php esc_html_e( 'Top', 'prego' ); ?></span></button>
	</nav>
	<a class="pg-wa-float" href="<?php echo esc_url( prego_wa_link( 'Hi Prego Industries, I have an enquiry.' ) ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Chat on WhatsApp', 'prego' ); ?>"><?php echo prego_icon( 'wa' ); ?></a>
<?php }, 5 );

function prego_handle_quote() {
	check_ajax_referer( 'prego_quote', 'nonce' );
	if ( ! empty( $_POST['website'] ) ) { wp_send_json_success( array( 'message' => __( 'Thank you.', 'prego' ) ) ); }

	$f = array();
	foreach ( array( 'name', 'company', 'email', 'whatsapp', 'country', 'qty', 'product', 'page' ) as $k ) {
		$f[ $k ] = isset( $_POST[ $k ] ) ? sanitize_text_field( wp_unslash( $_POST[ $k ] ) ) : '';
	}
	$f['message'] = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
	$f['email']   = sanitize_email( $f['email'] );

	if ( '' === $f['name'] || ! is_email( $f['email'] ) || '' === $f['message'] ) {
		wp_send_json_error( array( 'message' => __( 'Please add your name, a valid email and your requirements.', 'prego' ) ), 422 );
	}
	// Simple rate limit: 5 per IP per hour.
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '0';
	$key = 'pg_q_' . md5( $ip );
	$n   = (int) get_transient( $key );
	if ( $n >= 5 ) { wp_send_json_error( array( 'message' => __( 'Too many requests. Please message us on WhatsApp.', 'prego' ) ), 429 ); }
	set_transient( $key, $n + 1, HOUR_IN_SECONDS );

	$lines = array(
		'Name: ' . $f['name'], 'Company: ' . $f['company'], 'Email: ' . $f['email'], 'WhatsApp/phone: ' . $f['whatsapp'],
		'Country: ' . $f['country'], 'Product: ' . $f['product'], 'Quantity: ' . $f['qty'], 'Page: ' . $f['page'], '', $f['message'],
	);
	$body  = implode( "\n", $lines );
	$title = sprintf( '%s – %s', $f['name'], $f['product'] ? $f['product'] : __( 'General enquiry', 'prego' ) );

	wp_insert_post( array( 'post_type' => 'prego_quote', 'post_status' => 'private', 'post_title' => wp_strip_all_tags( $title ), 'post_content' => $body ) );

	$headers = array( 'Reply-To: ' . $f['name'] . ' <' . $f['email'] . '>' );
	wp_mail( prego_opt( 'quote_email' ), '[Quote request] ' . $title, $body, $headers );

	wp_send_json_success( array( 'message' => __( 'Thank you — your request has been received. We reply within 24 hours.', 'prego' ) ) );
}
add_action( 'wp_ajax_prego_quote', 'prego_handle_quote' );
add_action( 'wp_ajax_nopriv_prego_quote', 'prego_handle_quote' );
