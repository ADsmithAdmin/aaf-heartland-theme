<?php
/**
 * Page not found.
 *
 * @package AAF_Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

aaf_view( 'page' );
get_header();
?>
	<main id="main">
		<section class="hero page-hero dark wp-page-hero" aria-labelledby="page-title">
			<div class="wrap">
				<h1 id="page-title" class="display h1-page"><?php esc_html_e( 'Page not found', 'aaf-heartland' ); ?></h1>
				<p class="lead" style="margin-top: 1rem"><?php esc_html_e( "That page may have moved. Try the menu above, or head home.", 'aaf-heartland' ); ?></p>
				<div class="btn-row" style="margin-top: 1.5rem"><a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'aaf-heartland' ); ?></a></div>
			</div>
			<div class="colorbar" aria-hidden="true"><span></span><span></span><span></span><span></span><span></span></div>
		</section>
	</main>
<?php
get_footer();
