<?php
/**
 * Any other page (privacy policy, member directory...). Pages built with Elementor
 * render full width; everything else gets a page title band and readable text.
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
	<?php
	while ( have_posts() ) :
		the_post();
		$aaf_builder = 'builder' === get_post_meta( get_the_ID(), '_elementor_edit_mode', true );
		if ( $aaf_builder ) :
			the_content();
		else :
			?>
		<section class="hero page-hero dark wp-page-hero" aria-labelledby="page-title">
			<div class="wrap">
				<h1 id="page-title" class="display h1-page"><?php the_title(); ?></h1>
			</div>
			<div class="colorbar" aria-hidden="true"><span></span><span></span><span></span><span></span><span></span></div>
		</section>
		<section class="section bg-paper">
			<div class="wrap">
				<div class="entry-content">
					<?php
					the_content();
					wp_link_pages();
					?>
				</div>
			</div>
		</section>
			<?php
		endif;
	endwhile;
	?>
	</main>
<?php
get_footer();
