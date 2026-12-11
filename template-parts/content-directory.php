<?php
/**
 * Member Directory page content. Members are edited under Directory in WordPress.
 *
 * @package AAF_Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$aaf_groups = aaf_directory_members();
$aaf_levels = aaf_member_levels();
$aaf_tiers  = aaf_member_tiers();
$aaf_total  = array_sum( array_map( 'count', $aaf_groups ) );
$aaf_update = 'mailto:' . antispambot( aaf_email() ) . '?subject=' . rawurlencode( 'Directory listing update' );
?>
<main id="main">
	<section class="hero page-hero dark" aria-labelledby="page-title">
		<img class="hero-bg" src="<?php echo esc_url( aaf_asset( 'assets/photos/show-2024-b.jpg' ) ); ?>" alt="" width="1200" height="800">
		<div class="wrap hero-grid" style="grid-template-columns: minmax(0, 1fr)">
			<div class="hero-copy rise" style="max-width: 860px">
				<h1 id="page-title" class="display h1-page">Member <span class="grad-text">directory.</span></h1>
				<p class="lead">The agencies, studios, freelancers and students behind the work in Southwest Missouri, Southeast Kansas and the Ozarks. Find a partner, hire local talent or just say hello.</p>
				<?php if ( $aaf_total ) : ?>
				<ul class="dir-tally" aria-label="Members by level">
					<?php foreach ( $aaf_levels as $aaf_slug => $aaf_level ) : ?>
						<?php if ( $aaf_groups[ $aaf_slug ] ) : ?>
					<li><strong><?php echo esc_html( count( $aaf_groups[ $aaf_slug ] ) ); ?></strong> <?php echo esc_html( strtolower( $aaf_level['label'] ) ); ?></li>
						<?php endif; ?>
					<?php endforeach; ?>
				</ul>
				<?php endif; ?>
			</div>
		</div>
		<div class="colorbar" aria-hidden="true"><span></span><span></span><span></span><span></span><span></span></div>
	</section>

	<section class="section bg-paper dir" aria-label="Directory">
		<div class="wrap">
			<?php if ( $aaf_total ) : ?>
			<div class="dir-tools" data-dir-tools>
				<div class="dir-search" role="search">
					<label class="visually-hidden" for="dir-q">Search the directory</label>
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
					<input id="dir-q" type="search" placeholder="Search names, skills or towns" autocomplete="off" spellcheck="false" data-dir-q>
				</div>
				<div class="dir-filters" role="group" aria-label="Show members by level">
					<button class="dir-chip" type="button" data-level="all" aria-pressed="true">All <span><?php echo esc_html( $aaf_total ); ?></span></button>
					<?php foreach ( $aaf_levels as $aaf_slug => $aaf_level ) : ?>
						<?php if ( $aaf_groups[ $aaf_slug ] ) : ?>
					<button class="dir-chip" type="button" data-level="<?php echo esc_attr( $aaf_slug ); ?>" aria-pressed="false"><?php echo esc_html( $aaf_level['label'] ); ?> <span><?php echo esc_html( count( $aaf_groups[ $aaf_slug ] ) ); ?></span></button>
						<?php endif; ?>
					<?php endforeach; ?>
				</div>
				<p class="dir-count" aria-live="polite" data-dir-count></p>
			</div>

			<?php foreach ( $aaf_levels as $aaf_slug => $aaf_level ) : ?>
				<?php
				if ( ! $aaf_groups[ $aaf_slug ] ) {
					continue;
				}
				?>
			<section class="dir-group" data-group="<?php echo esc_attr( $aaf_slug ); ?>" aria-labelledby="dir-h-<?php echo esc_attr( $aaf_slug ); ?>">
				<h2 class="group-label" id="dir-h-<?php echo esc_attr( $aaf_slug ); ?>"><?php echo esc_html( $aaf_level['heading'] ); ?></h2>
				<ul class="dir-grid" role="list">
					<?php foreach ( $aaf_groups[ $aaf_slug ] as $aaf_m ) : ?>
						<?php
						if ( 'corporate' === $aaf_m['level'] ) {
							$aaf_sub = $aaf_m['tier'] ? $aaf_tiers[ $aaf_m['tier'] ] . ' member' : 'Corporate member';
						} else {
							$aaf_sub = $aaf_m['org'];
						}
						?>
					<li class="dir-card<?php echo $aaf_m['tier'] ? ' tier-' . esc_attr( $aaf_m['tier'] ) : ''; ?>" id="<?php echo esc_attr( $aaf_m['anchor'] ); ?>" data-level="<?php echo esc_attr( $aaf_m['level'] ); ?>">
						<div class="dir-head">
							<span class="dir-avatar<?php echo $aaf_m['image'] ? '' : ' is-initials'; ?>" aria-hidden="true">
								<?php
								if ( $aaf_m['image'] ) {
									echo $aaf_m['image']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- from wp_get_attachment_image().
								} else {
									echo esc_html( aaf_initials( $aaf_m['name'] ) );
								}
								?>
							</span>
							<div class="dir-title">
								<h3 class="dir-name"><?php echo esc_html( $aaf_m['name'] ); ?></h3>
								<?php if ( $aaf_sub ) : ?>
								<p class="dir-sub"><?php if ( $aaf_m['tier'] ) : ?><span class="dir-dot" aria-hidden="true"></span><?php endif; ?><?php echo esc_html( $aaf_sub ); ?></p>
								<?php endif; ?>
							</div>
						</div>

						<?php if ( trim( wp_strip_all_tags( $aaf_m['profile'] ) ) ) : ?>
						<div class="dir-profile" data-dir-profile><?php echo wp_kses_post( $aaf_m['profile'] ); ?></div>
						<button class="dir-more" type="button" aria-expanded="false" hidden>Read more</button>
						<?php endif; ?>

						<?php
						$aaf_people = array_filter(
							$aaf_m['contacts'],
							function ( $c ) {
								return '' !== $c['name'];
							}
						);
						$aaf_emails = array_filter(
							$aaf_m['contacts'],
							function ( $c ) {
								return '' === $c['name'] && '' !== $c['email'];
							}
						);
						?>
						<?php if ( $aaf_people ) : ?>
						<ul class="dir-contacts" aria-label="Contacts">
							<?php foreach ( $aaf_people as $aaf_c ) : ?>
							<li>
								<?php if ( $aaf_c['name'] ) : ?><span class="dir-person"><?php echo esc_html( $aaf_c['name'] ); ?></span><?php endif; ?>
								<?php if ( $aaf_c['email'] ) : ?><a href="<?php echo esc_attr( 'mailto:' . antispambot( $aaf_c['email'] ) ); ?>"><?php echo esc_html( antispambot( $aaf_c['email'] ) ); ?></a><?php endif; ?>
							</li>
							<?php endforeach; ?>
						</ul>
						<?php endif; ?>

						<?php if ( $aaf_m['website'] || $aaf_emails || $aaf_m['phone'] || $aaf_m['address'] ) : ?>
						<ul class="dir-facts">
							<?php if ( $aaf_m['website'] ) : ?>
							<li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.7 3.8 5.7 3.8 9s-1.3 6.3-3.8 9c-2.5-2.7-3.8-5.7-3.8-9S9.5 5.7 12 3z"/></svg><a href="<?php echo esc_url( $aaf_m['website'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( 'LinkedIn' === aaf_url_label( $aaf_m['website'] ) ? 'LinkedIn profile' : aaf_url_label( $aaf_m['website'] ) ); ?></a></li>
							<?php endif; ?>
							<?php foreach ( $aaf_emails as $aaf_c ) : ?>
							<li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg><a href="<?php echo esc_attr( 'mailto:' . antispambot( $aaf_c['email'] ) ); ?>"><?php echo esc_html( antispambot( $aaf_c['email'] ) ); ?></a></li>
							<?php endforeach; ?>
							<?php if ( $aaf_m['phone'] ) : ?>
							<li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg><a href="<?php echo esc_attr( 'tel:' . preg_replace( '/[^0-9+]/', '', $aaf_m['phone'] ) ); ?>"><?php echo esc_html( $aaf_m['phone'] ); ?></a></li>
							<?php endif; ?>
							<?php if ( $aaf_m['address'] ) : ?>
							<li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg><span><?php echo implode( '<br>', array_map( 'esc_html', $aaf_m['address'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- each line escaped. ?></span></li>
							<?php endif; ?>
						</ul>
						<?php endif; ?>

						<?php if ( $aaf_m['links'] ) : ?>
						<ul class="social dir-links">
							<?php foreach ( $aaf_m['links'] as $aaf_url ) : ?>
								<?php $aaf_label = aaf_url_label( $aaf_url ); ?>
							<li><a href="<?php echo esc_url( $aaf_url ); ?>" target="_blank" rel="noopener"><?php echo aaf_link_icon( $aaf_label ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><?php echo esc_html( $aaf_label ); ?></a></li>
							<?php endforeach; ?>
						</ul>
						<?php endif; ?>
					</li>
					<?php endforeach; ?>
				</ul>
			</section>
			<?php endforeach; ?>

			<div class="dir-empty" data-dir-empty hidden>
				<p class="h3">No members match that search.</p>
				<p>Try a shorter word, or <button class="dir-reset" type="button" data-dir-reset>show everyone</button>.</p>
			</div>
			<?php else : ?>
			<div class="dir-empty">
				<p class="h3">The directory is being updated.</p>
				<p>Check back soon, or <a href="<?php echo esc_url( aaf_page_url( 'contact' ) ); ?>">get in touch</a>.</p>
			</div>
			<?php endif; ?>

			<div class="cta-strip dir-cta">
				<div>
					<h2 class="h2" style="font-size: var(--step-2); line-height: 1.05">Want your name in here?</h2>
					<p style="color: var(--muted)">Join AAF Heartland, then send the board your logo or headshot, a short profile and how people should reach you. Already listed? Send us any changes.</p>
				</div>
				<div class="btn-row">
					<a class="btn" href="<?php echo esc_url( home_url( '/#membership' ) ); ?>">Become a member <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
					<a class="btn btn-outline" href="<?php echo esc_attr( $aaf_update ); ?>">Update my listing</a>
				</div>
			</div>
		</div>
	</section>
</main>
