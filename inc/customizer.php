<?php
/**
 * Appearance > Customize > AAF Heartland: payment links, documents, contact and social.
 *
 * @package AAF_Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sanitize a checkbox.
 *
 * @param mixed $value Raw value.
 * @return bool
 */
function aaf_sanitize_checkbox( $value ) {
	return ! empty( $value );
}

/**
 * Sanitize the event date (ISO 8601, e.g. 2027-03-06T19:15:00-06:00).
 *
 * @param string $value Raw value.
 * @return string
 */
function aaf_sanitize_datetime( $value ) {
	$value = trim( (string) $value );
	return ( '' === $value || false !== strtotime( $value ) ) ? $value : aaf_defaults()['event_datetime'];
}

add_action(
	'customize_register',
	function ( $wp_customize ) {
		$defaults = aaf_defaults();

		$wp_customize->add_panel(
			'aaf_panel',
			array(
				'title'       => __( 'AAF Heartland', 'aaf-heartland' ),
				'description' => __( 'Links used across the Home, About, Awards, Directory and Contact pages.', 'aaf-heartland' ),
				'priority'    => 30,
			)
		);

		$sections = array(
			'aaf_payments' => array(
				__( 'Payment links (Intuit)', 'aaf-heartland' ),
				__( 'Paste the Intuit / QuickBooks payment link for each item. While a link is empty, its button sends people to the Contact page instead.', 'aaf-heartland' ),
			),
			'aaf_event'    => array(
				__( 'Awards show & documents', 'aaf-heartland' ),
				__( 'Date used by the "days to showtime" countdowns, the entry sites, plus the rules and sponsorship PDFs. Upload new PDFs in Media and paste their links here. While both entry links are empty, the pages say entries open soon.', 'aaf-heartland' ),
			),
			'aaf_contact'  => array(
				__( 'Contact & social', 'aaf-heartland' ),
				'',
			),
			'aaf_recap'    => array(
				__( 'Last year\'s show', 'aaf-heartland' ),
				__( 'Links in the "Look back" lists on the Home and Awards pages.', 'aaf-heartland' ),
			),
		);
		foreach ( $sections as $id => $s ) {
			$wp_customize->add_section(
				$id,
				array(
					'title'       => $s[0],
					'description' => $s[1],
					'panel'       => 'aaf_panel',
				)
			);
		}

		$fields = array(
			// key => array( section, label, type, sanitize ).
			'pay_student'            => array( 'aaf_payments', 'Student membership ($35)', 'url' ),
			'pay_pro'                => array( 'aaf_payments', 'Professional membership ($75)', 'url' ),
			'pay_bronze'             => array( 'aaf_payments', 'Corporate Bronze, 5 people ($350)', 'url' ),
			'pay_silver'             => array( 'aaf_payments', 'Corporate Silver, 10 people ($650)', 'url' ),
			'pay_gold'               => array( 'aaf_payments', 'Corporate Gold, 20 people ($1,200)', 'url' ),
			'pay_pro_forward'        => array( 'aaf_payments', 'Professional Silver forward ($60)', 'url' ),
			'pay_student_forward'    => array( 'aaf_payments', 'Student Silver forward ($30)', 'url' ),
			'pay_silver_dup'         => array( 'aaf_payments', 'Silver award duplicate ($50)', 'url' ),
			'pay_gold_dup'           => array( 'aaf_payments', 'Gold award duplicate ($60)', 'url' ),
			'pay_new_tab'            => array( 'aaf_payments', 'Open payment links in a new tab', 'checkbox' ),

			'event_datetime'         => array( 'aaf_event', 'Showtime (e.g. 2027-03-06T19:15:00-06:00)', 'datetime' ),
			'enter_pro_url'          => array( 'aaf_event', 'Professional entry site', 'url' ),
			'enter_student_url'      => array( 'aaf_event', 'Student entry site', 'url' ),
			'rules_pro_pdf'          => array( 'aaf_event', 'Professional rules PDF', 'url' ),
			'rules_student_pdf'      => array( 'aaf_event', 'Student rules PDF', 'url' ),
			'sponsor_packet_pdf'     => array( 'aaf_event', 'Sponsorship packet PDF', 'url' ),

			'board_email'            => array( 'aaf_contact', 'Board email', 'email' ),
			'contact_form_shortcode' => array( 'aaf_contact', 'Contact form shortcode (optional, e.g. [wpforms id="123"])', 'text' ),
			'directory_url'          => array( 'aaf_contact', 'Member directory link (leave empty to use the Member Directory page)', 'url' ),
			'facebook_url'           => array( 'aaf_contact', 'Facebook', 'url' ),
			'linkedin_url'           => array( 'aaf_contact', 'LinkedIn', 'url' ),
			'x_url'                  => array( 'aaf_contact', 'X (Twitter)', 'url' ),

			'recap_book_url'         => array( 'aaf_recap', 'Winners book', 'url' ),
			'recap_photos_url'       => array( 'aaf_recap', 'Award show photos (social)', 'url' ),
			'recap_flickr_url'       => array( 'aaf_recap', 'Full-resolution photos', 'url' ),
		);

		$sanitizers = array(
			'url'      => 'esc_url_raw',
			'checkbox' => 'aaf_sanitize_checkbox',
			'datetime' => 'aaf_sanitize_datetime',
			'email'    => 'sanitize_email',
			'text'     => 'sanitize_text_field',
		);

		foreach ( $fields as $key => $f ) {
			list( $section, $label, $type ) = $f;
			$wp_customize->add_setting(
				'aaf_' . $key,
				array(
					'default'           => $defaults[ $key ],
					'sanitize_callback' => $sanitizers[ $type ],
					'transport'         => 'refresh',
				)
			);
			$wp_customize->add_control(
				'aaf_' . $key,
				array(
					'label'   => $label,
					'section' => $section,
					'type'    => in_array( $type, array( 'datetime', 'text' ), true ) ? 'text' : $type,
				)
			);
		}
	}
);
