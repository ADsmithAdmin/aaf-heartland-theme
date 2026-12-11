<?php
/**
 * Template Name: AAF Contact
 * Description: The custom-designed Contact page.
 *
 * @package AAF_Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

aaf_view( 'contact' );
get_header();
get_template_part( 'template-parts/content', 'contact' );
get_footer();
