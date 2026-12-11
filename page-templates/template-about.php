<?php
/**
 * Template Name: AAF About
 * Description: The custom-designed About page.
 *
 * @package AAF_Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

aaf_view( 'about' );
get_header();
get_template_part( 'template-parts/content', 'about' );
get_footer();
