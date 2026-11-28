<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'customize_register', function ( $wp_customize ) {
	$wp_customize->add_section( 'prego_contact', array(
		'title'    => __( 'Prego: Company & Contact', 'prego' ),
		'priority' => 30,
	) );
	$fields = array(
		'company'     => array( __( 'Company name', 'prego' ), 'text' ),
		'tagline'     => array( __( 'Header tagline', 'prego' ), 'text' ),
		'email'       => array( __( 'Public email', 'prego' ), 'email' ),
		'quote_email' => array( __( 'Quote requests are emailed to', 'prego' ), 'email' ),
		'phone'       => array( __( 'Phone (display)', 'prego' ), 'text' ),
		'whatsapp'    => array( __( 'WhatsApp number (digits, with country code)', 'prego' ), 'text' ),
		'address'     => array( __( 'Factory address', 'prego' ), 'textarea' ),
		'hours'       => array( __( 'Business hours', 'prego' ), 'text' ),
		'alibaba'     => array( __( 'Alibaba store URL', 'prego' ), 'url' ),
		'facebook'    => array( __( 'Facebook URL', 'prego' ), 'url' ),
		'instagram'   => array( __( 'Instagram URL', 'prego' ), 'url' ),
		'linkedin'    => array( __( 'LinkedIn URL', 'prego' ), 'url' ),
	);
	foreach ( $fields as $key => $f ) {
		$wp_customize->add_setting( 'prego_' . $key, array(
			'default'           => prego_opt( $key ),
			'sanitize_callback' => 'email' === $f[1] ? 'sanitize_email' : ( 'url' === $f[1] ? 'esc_url_raw' : 'sanitize_textarea_field' ),
		) );
		$wp_customize->add_control( 'prego_' . $key, array( 'label' => $f[0], 'section' => 'prego_contact', 'type' => $f[1] ) );
	}
	$wp_customize->add_setting( 'prego_footer_logo', array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'prego_footer_logo', array(
		'label'     => __( 'Footer logo (light version for dark background)', 'prego' ),
		'section'   => 'title_tagline',
		'mime_type' => 'image',
		'priority'  => 9,
	) ) );
	$wp_customize->add_setting( 'prego_alibaba_logo', array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'prego_alibaba_logo', array(
		'label'       => __( 'Alibaba.com logo for "View on Alibaba" buttons', 'prego' ),
		'description' => __( 'Upload the official Alibaba.com logo (PNG with a transparent background). Leave empty to show the text button.', 'prego' ),
		'section'     => 'prego_contact',
		'mime_type'   => 'image',
	) ) );
	$wp_customize->add_setting( 'prego_rfq_mode', array( 'default' => 1, 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control( 'prego_rfq_mode', array(
		'label'       => __( 'Catalog mode: hide prices & cart, show "Request a Quote"', 'prego' ),
		'section'     => 'prego_contact',
		'type'        => 'checkbox',
	) );
} );
