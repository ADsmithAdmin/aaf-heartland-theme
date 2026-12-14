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
          <h1 id="page-title" class="display h1-page">A local chapter with a <span class="grad-text">national voice.</span></h1>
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
        <!-- The network in numbers: one lead figure, the rest as a ledger. Each counts up
             from zero when it scrolls into view (main.js); the real figures are in the markup. -->
        <div class="tally">
          <p class="tally-hero"><span class="num" data-count>40,000</span> <span class="label">advertising professionals in the local network</span></p>
          <ul class="tally-list">
            <li><span class="num" data-count>~200</span> <span class="label">local federations nationwide, including ours</span></li>
            <li><span class="num" data-count>~100</span> <span class="label">corporate members: leading advertisers, agencies and media companies</span></li>
            <li><span class="num" data-count>200+</span> <span class="label">AAF college chapters</span></li>
            <li><span class="num" data-count>6,500+</span> <span class="label">student members</span></li>
            <li><span class="num" data-count>15</span> <span class="label">regional districts</span></li>
          </ul>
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
          <p class="lead">Our board plans the events, runs the American Advertising Awards, and keeps the chapter moving. Every one of them also has a day job in the industry.</p>
        </div>

        <div class="board">
          <article class="member">
            <div class="member-photo"><img src="<?php echo esc_url( aaf_asset( 'assets/board/lori-fritz.jpg' ) ); ?>" alt="Lori Fritz" width="400" height="400" loading="lazy"></div>
            <div class="member-head">
              <span class="member-role">President</span>
              <h3 class="member-name">Lori Fritz</h3>
              <span class="member-org">Sr. Director of Operations, Marlin Connections</span>
            </div>
            <p class="bio">Nearly 30 years in project and production management across print, digital, video, trade shows and events. Lori keeps her eye on the big picture and still finds the small details that make everything run smoother.</p>
            <a class="link-arrow" href="https://www.linkedin.com/in/lori-m-fritz-3768288/" target="_blank" rel="noopener">LinkedIn <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 10h12M11 5l5 5-5 5"/></svg></a>
          </article>

          <article class="member">
            <div class="member-photo"><img src="<?php echo esc_url( aaf_asset( 'assets/board/ken-taylor.jpg' ) ); ?>" alt="Ken Taylor" width="400" height="409" loading="lazy"></div>
            <div class="member-head">
              <span class="member-role">Vice President</span>
              <h3 class="member-name">Ken Taylor</h3>
              <span class="member-org">President, ADsmith Marketing &amp; Advertising</span>
            </div>
            <p class="bio">A marketing veteran of more than 20 years and four agencies, including a long run at Noble &amp; Associates. Ken is active in the Rotary Club of Springfield Southeast and a longtime supporter of the Down Syndrome Group of the Ozarks.</p>
            <a class="link-arrow" href="https://www.linkedin.com/in/ken-taylor-07a34614" target="_blank" rel="noopener">LinkedIn <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 10h12M11 5l5 5-5 5"/></svg></a>
          </article>

          <article class="member">
            <div class="member-photo"><img src="<?php echo esc_url( aaf_asset( 'assets/board/amy-rinne.jpg' ) ); ?>" alt="Amy Rinne" width="225" height="225" loading="lazy"></div>
            <div class="member-head">
              <span class="member-role">Treasurer</span>
              <h3 class="member-name">Amy Rinne</h3>
              <span class="member-org">Vice President of Operations</span>
            </div>
            <p class="bio">An operations leader with a Master's in Accountancy, known for being organized, efficient and dependable. Off the clock, Amy is usually courtside or on the sidelines cheering on her two kids.</p>
            <a class="link-arrow" href="https://www.linkedin.com/in/amy-rinne-5a85066/" target="_blank" rel="noopener">LinkedIn <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 10h12M11 5l5 5-5 5"/></svg></a>
          </article>

          <article class="member">
            <div class="member-photo"><img src="<?php echo esc_url( aaf_asset( 'assets/board/amy-hietter.jpg' ) ); ?>" alt="Amy Hietter" width="400" height="410" loading="lazy"></div>
            <div class="member-head">
              <span class="member-role">Board member</span>
              <h3 class="member-name">Amy Hietter</h3>
              <span class="member-org">Director of Client Strategy, ADsmith Marketing &amp; Advertising</span>
            </div>
            <p class="bio">Sixteen years in marketing, from in-house director, designer and copywriter to agency strategy for local, regional and national brands. A Missouri State grad and Springfield native, Amy loves a good brainstorm and serves several local nonprofits.</p>
            <a class="link-arrow" href="https://www.linkedin.com/in/amyhietter/" target="_blank" rel="noopener">LinkedIn <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 10h12M11 5l5 5-5 5"/></svg></a>
          </article>

          <article class="member">
            <div class="member-photo"><img src="<?php echo esc_url( aaf_asset( 'assets/board/diana-tyndall.jpg' ) ); ?>" alt="Diana Tyndall" width="400" height="400" loading="lazy"></div>
            <div class="member-head">
              <span class="member-role">Board member</span>
              <h3 class="member-name">Diana Tyndall</h3>
              <span class="member-org">Owner, Modern Day Marketing</span>
            </div>
            <p class="bio">Diana runs a full-service Springfield agency built on 12+ years in media and seven years as marketing director for the Springfield-Greene County Park Board. She serves on the Leadership Springfield board and the GYN Cancer Alliance.</p>
            <a class="link-arrow" href="https://www.moderndaymarketingllc.com/" target="_blank" rel="noopener">Modern Day Marketing <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 10h12M11 5l5 5-5 5"/></svg></a>
          </article>

          <article class="member">
            <div class="member-photo"><img src="<?php echo esc_url( aaf_asset( 'assets/board/megan-shiver.jpg' ) ); ?>" alt="Megan Shiver" width="400" height="400" loading="lazy"></div>
            <div class="member-head">
              <span class="member-role">Board member</span>
              <h3 class="member-name">Megan Shiver</h3>
              <span class="member-org">Associate Creative Director, Marlin Connections</span>
            </div>
            <p class="bio">Graphic designer, animator and illustrator. Megan also runs her own small business making soap.</p>
            <a class="link-arrow" href="https://www.linkedin.com/in/meganshiver/" target="_blank" rel="noopener">LinkedIn <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 10h12M11 5l5 5-5 5"/></svg></a>
          </article>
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
