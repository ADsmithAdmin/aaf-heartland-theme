<?php
/**
 * Template Name: AAF Awards 2027
 * Description: The custom-designed Awards 2027 page.
 *
 * @package AAF_Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

aaf_view( 'awards' );
get_header();
get_template_part( 'template-parts/content', 'awards' );
get_footer();
