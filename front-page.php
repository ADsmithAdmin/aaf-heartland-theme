<?php
/**
 * Home page (the site's front page).
 *
 * @package AAF_Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

aaf_view( 'home' );
get_header();
get_template_part( 'template-parts/content', 'home' );
get_footer();
