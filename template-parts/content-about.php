<?php
/**
 * Page content: About.
 * Text lives here; links and payment buttons come from Appearance > Customize > AAF Heartland.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<main id="main">
    <section class="hero page-hero dark" aria-labelledby="page-title">
      <img class="hero-bg" src="<?php echo esc_url( aaf_asset( 'assets/photos/show-2024-d.jpg' ) ); ?>" alt="" width="1200" height="800">
      <div class="wrap hero-grid" style="grid-template-columns: minmax(0, 1fr)">
        <div class="hero-copy rise" style="max-width: 900px">
          <h1 id="page-title" class="display h1-page">A local chapter with a national voice.</h1>
          <p class="lead">We help the advertising community in Southwest Missouri, Southeast Kansas and the Ozarks grow its skills, celebrate its best work, and make sure the region's many voices show up in that work.</p>
        </div>
      </div>
      <div class="colorbar" aria-hidden="true"><span></span><span></span><span></span><span></span><span></span></div>
    </section>

    <!-- Mission -->
    <section class="section bg-surface" aria-labelledby="mission-title">
      <div class="wrap split">
        <div class="split-head">
          <h2 id="mission-title" class="h2">Elevate the business of creativity.</h2>
          <figure class="figure">
            <img src="<?php echo esc_url( aaf_asset( 'assets/photos/students-2019.jpg' ) ); ?>" alt="Students celebrating their wins at the AAF Heartland awards show" width="1000" height="667" loading="lazy">
            <figcaption>Student winners at the AAF Heartland awards</figcaption>
          </figure>
        </div>
        <div class="prose">
          <p><strong>AAF Heartland exists to elevate the business of creativity.</strong> We support marketing agencies, creators, students and cultural influencers with broad professional perspectives, and we work to make sure diverse voices and cultures are reflected in the work our members make.</p>
          <p>We celebrate the talent of individuals, of teams, and of the creative community as a whole. Our goal is simple: help members grow professionally, and recognize and reward excellent advertising.</p>
          <p>Our members are writers, designers, producers, creative directors, account managers, media buyers and sellers, agency owners, data analysts, students, newcomers and retirees. If your business touches advertising, you belong here.</p>
        </div>
      </div>
    </section>

    <!-- National AAF -->
    <section class="section bg-paper" aria-labelledby="national-title">
      <div class="wrap">
        <div class="section-head">
          <h2 id="national-title" class="h2">Backed by the nation's oldest advertising trade association.</h2>
          <p class="lead">Headquartered in Washington, D.C., the AAF is the only association that represents every part of the advertising industry. It protects and promotes advertising through a national grassroots network of advertisers, agencies, media companies, local clubs and college chapters.</p>
        </div>
        <!-- The network in numbers. Each counts up from zero when it scrolls into view
             (main.js); the real figures are in the markup. -->
        <div class="stats">
          <div class="stat"><span class="num" data-count>~200</span><span class="label">local federations nationwide, including ours</span></div>
          <div class="stat"><span class="num" data-count>40,000</span><span class="label">advertising professionals in the local network</span></div>
          <div class="stat"><span class="num" data-count>~100</span><span class="label">corporate members: leading advertisers, agencies and media companies</span></div>
          <div class="stat"><span class="num" data-count>200+</span><span class="label">AAF college chapters</span></div>
          <div class="stat"><span class="num" data-count>6,500+</span><span class="label">student members</span></div>
          <div class="stat"><span class="num" data-count>15</span><span class="label">regional districts</span></div>
        </div>
        <p class="tier-note">
          <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="10" cy="10" r="8"/><path d="M10 9v5M10 6.5v.01"/></svg>
          <span>National programs include the Advertising Hall of Fame, the American Advertising Awards, the National Student Advertising Competition, the Mosaic Center on Multiculturalism, and summer Ad Camps for high school students.</span>
        </p>
      </div>
    </section>

    <!-- What we do -->
    <section class="section bg-surface" aria-labelledby="do-title">
      <div class="wrap split">
        <div class="split-head">
          <h2 id="do-title" class="h2">Eight ways we show up for the industry.</h2>
        </div>
        <ul class="checklist">
          <li>Brings members together to find creative business solutions.</li>
          <li>Protects and promotes advertising at every level of government through grassroots advocacy.</li>
          <li>Teaches members the latest in technology, creativity and marketing.</li>
          <li>Supports the volunteers who lead local clubs like ours.</li>
          <li>Introduces the industry to its future leaders.</li>
          <li>Honors excellent advertising.</li>
          <li>Promotes diversity by recruiting people from many cultures into the industry.</li>
          <li>Puts members' communication skills to work on community concerns.</li>
        </ul>
      </div>
    </section>

    <!-- Board -->
    <section id="board" class="section bg-paper" aria-labelledby="board-title">
      <div class="wrap">
        <div class="section-head">
          <h2 id="board-title" class="h2">The volunteers who run the chapter.</h2>
          <p class="lead">Our board plans the events, runs the American Advertising Awards, and keeps the chapter moving. Each one is an expert in the industry, and together they bring decades of combined experience.</p>
        </div>

        <?php /* The board comes from the Board screen in WordPress (inc/board.php). */ ?>
        <div class="board">
          <?php foreach ( aaf_board_members() as $aaf_m ) : ?>
          <article class="member">
            <div class="member-photo"><?php
            if ( $aaf_m['photo'] ) {
              echo $aaf_m['photo']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built by wp_get_attachment_image() or escaped in aaf_board_members().
            } else {
              echo '<span class="member-initials" aria-hidden="true">' . esc_html( aaf_initials( $aaf_m['name'] ) ) . '</span>';
            }
            ?></div>
            <div class="member-head">
              <?php if ( $aaf_m['role'] ) : ?>
              <span class="member-role"><?php echo esc_html( $aaf_m['role'] ); ?></span>
              <?php endif; ?>
              <h3 class="member-name"><?php echo esc_html( $aaf_m['name'] ); ?></h3>
              <?php if ( $aaf_m['org'] ) : ?>
              <span class="member-org"><?php echo esc_html( $aaf_m['org'] ); ?></span>
              <?php endif; ?>
            </div>
            <?php if ( $aaf_m['bio'] ) : ?>
            <p class="bio"><?php echo esc_html( $aaf_m['bio'] ); ?></p>
            <?php endif; ?>
            <?php if ( $aaf_m['link'] ) : ?>
            <a class="link-arrow" href="<?php echo esc_url( $aaf_m['link'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $aaf_m['link_label'] ); ?> <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 10h12M11 5l5 5-5 5"/></svg></a>
            <?php endif; ?>
          </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section class="section-tight bg-paper" aria-labelledby="involved-title" style="padding-top: 0">
      <div class="wrap">
        <div class="cta-strip">
          <div>
            <h2 id="involved-title" class="h3" style="font-size: var(--step-2); color: var(--navy)">Want a seat at the table?</h2>
            <p style="color: var(--muted)">We're always looking for people to join the board or the awards committee. Send a note to <a href="<?php echo esc_attr( 'mailto:' . antispambot( aaf_email() ) ); ?>"><?php echo esc_html( antispambot( aaf_email() ) ); ?></a> and tell us a little about yourself.</p>
          </div>
          <a class="btn btn-navy" href="<?php echo esc_url( aaf_page_url( 'contact' ) ); ?>">Contact the board</a>
        </div>
      </div>
    </section>
  </main>
