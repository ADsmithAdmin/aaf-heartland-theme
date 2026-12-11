<?php
/**
 * Fallback for posts, archives and search.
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
				<h1 id="page-title" class="display h1-page">
					<?php
					if ( is_home() ) {
						echo esc_html( get_the_title( (int) get_option( 'page_for_posts' ) ) ?: __( 'News', 'aaf-heartland' ) );
					} elseif ( is_search() ) {
						/* translators: %s: search terms */
						printf( esc_html__( 'Search: %s', 'aaf-heartland' ), esc_html( get_search_query() ) );
					} elseif ( is_archive() ) {
						echo wp_kses_post( get_the_archive_title() );
					} else {
						single_post_title();
					}
					?>
				</h1>
			</div>
			<div class="colorbar" aria-hidden="true"><span></span><span></span><span></span><span></span><span></span></div>
		</section>
		<section class="section bg-paper">
			<div class="wrap">
			<?php if ( is_singular() ) : ?>
				<?php
				while ( have_posts() ) :
					the_post();
					?>
				<article <?php post_class( 'entry-content' ); ?>>
					<p class="entry-meta"><?php echo esc_html( get_the_date() ); ?></p>
					<?php the_content(); ?>
				</article>
				<?php endwhile; ?>
			<?php elseif ( have_posts() ) : ?>
				<div class="post-list">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article <?php post_class( 'post-card' ); ?>>
						<p class="entry-meta"><?php echo esc_html( get_the_date() ); ?></p>
						<h2 class="h3"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<?php the_excerpt(); ?>
					</article>
				<?php endwhile; ?>
				</div>
				<?php the_posts_pagination(); ?>
			<?php else : ?>
				<p><?php esc_html_e( 'Nothing here yet.', 'aaf-heartland' ); ?></p>
			<?php endif; ?>
			</div>
		</section>
	</main>
<?php
get_footer();
