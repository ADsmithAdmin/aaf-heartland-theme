<?php
/**
 * Template Name: AAF Member Directory
 * Description: The Member Directory. Members are added and edited under Directory.
 *
 * @package AAF_Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

aaf_view( 'directory' );
get_header();
get_template_part( 'template-parts/content', 'directory' );
get_footer();
