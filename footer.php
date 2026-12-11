<?php
/**
 * Site footer.
 *
 * @package AAF_Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$aaf_social = array(
	'Facebook'    => aaf_opt( 'facebook_url' ),
	'LinkedIn'    => aaf_opt( 'linkedin_url' ),
	'X (Twitter)' => aaf_opt( 'x_url' ),
);
?>
	<footer class="site-footer">
		<div class="colorbar" aria-hidden="true"><span></span><span></span><span></span><span></span><span></span></div>
		<div class="wrap footer-grid">
			<div class="footer-brand">
				<span class="logo logo-full" role="img" aria-label="<?php esc_attr_e( 'AAF Heartland, American Advertising Federation', 'aaf-heartland' ); ?>"></span>
				<p>The unifying voice for advertising in Southwest Missouri, Southeast Kansas and the Ozarks. A local federation of the American Advertising Federation.</p>
			</div>
			<div class="footer-col">
				<h2>Explore</h2>
				<ul>
					<li><a href="<?php echo esc_url( aaf_page_url( 'about' ) ); ?>">About</a></li>
					<li><a href="<?php echo esc_url( aaf_page_url( 'about', 'board' ) ); ?>">Board</a></li>
					<?php if ( aaf_directory_url() ) : ?>
					<li><a href="<?php echo esc_url( aaf_directory_url() ); ?>">Member directory</a></li>
					<?php endif; ?>
					<li><a href="<?php echo esc_url( aaf_page_url( 'awards' ) ); ?>">Ad Awards</a></li>
					<li><a href="<?php echo esc_url( aaf_page_url( 'contact' ) ); ?>">Contact</a></li>
				</ul>
			</div>
			<div class="footer-col">
				<h2>Get involved</h2>
				<ul>
					<li><a href="<?php echo esc_url( home_url( '/#membership' ) ); ?>">Become a member</a></li>
					<li><a href="<?php echo esc_url( aaf_page_url( 'awards', 'sponsor' ) ); ?>">Sponsor the awards</a></li>
				</ul>
			</div>
			<div class="footer-col">
				<h2>Contact</h2>
				<ul>
					<li><a href="<?php echo esc_attr( 'mailto:' . antispambot( aaf_email() ) ); ?>"><?php echo esc_html( antispambot( aaf_email() ) ); ?></a></li>
					<?php foreach ( $aaf_social as $aaf_label => $aaf_url ) : ?>
						<?php if ( $aaf_url ) : ?>
					<li><a href="<?php echo esc_url( $aaf_url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $aaf_label ); ?></a></li>
						<?php endif; ?>
					<?php endforeach; ?>
					<li><a href="https://www.aaf.org/" target="_blank" rel="noopener">AAF National</a></li>
				</ul>
			</div>
		</div>
		<div class="wrap footer-bottom">
			<p>&copy; <span data-year><?php echo esc_html( gmdate( 'Y' ) ); ?></span> American Advertising Federation Heartland. All rights reserved.</p>
			<p><a href="<?php echo esc_url( aaf_privacy_url() ); ?>">Privacy policy</a></p>
		</div>
	</footer>
<?php wp_footer(); ?>
</body>
</html>
