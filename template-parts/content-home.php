<?php
/**
 * Page content: Home.
 * Text lives here; links and payment buttons come from Appearance > Customize > AAF Heartland.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<main id="main">
    <!-- Hero -->
    <section class="hero dark" aria-labelledby="hero-title">
      <img class="hero-bg" src="<?php echo esc_url( aaf_asset( 'assets/photos/show-2023.jpg' ) ); ?>" alt="" width="1536" height="1024">
      <div class="wrap hero-grid">
        <div class="hero-copy rise">
          <h1 id="hero-title" class="display h1">The unifying voice for <span class="grad-text">advertising</span> in the Heartland.</h1>
          <p class="lead">We're the writers, designers, strategists, media pros and students behind the work in Southwest Missouri, Southeast Kansas and the Ozarks. We meet, we learn from each other, and every spring we celebrate the best work of the year.</p>
          <div class="btn-row">
            <a class="link-arrow link-down" href="#entries">2027 Ad Awards entries <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 4v12M5 11l5 5 5-5"/></svg></a>
            <a class="btn" href="#membership">Become a member</a>
          </div>
        </div>

        <aside class="ticket" data-press aria-label="Save the date: 2027 American Advertising Awards">
          <img class="ticket-art" src="<?php echo esc_url( aaf_asset( 'assets/photos/awards-2027-art.jpg' ) ); ?>" alt="Let's Make It Weird: 2027 American Advertising Awards" width="1600" height="500">
          <h2 class="visually-hidden">AAF Heartland American Advertising Awards 2027: Let's Make It Weird</h2>
          <p class="ticket-date"><span class="day">Saturday</span><span class="date">March 6, 2027</span></p>
          <dl class="schedule">
            <div><dt>Social hour</dt><dd>5:30–6:30 pm</dd></div>
            <div><dt>Dinner</dt><dd>6:30 pm</dd></div>
            <div><dt>Showtime</dt><dd>7:15 pm</dd></div>
          </dl>
          <p class="venue">
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M10 18s6-5.2 6-10a6 6 0 0 0-12 0c0 4.8 6 10 6 10z"/><circle cx="10" cy="8" r="2"/></svg>
            The Diamond Room, Springfield, MO
          </p>
          <p class="countdown" data-countdown="<?php echo esc_attr( aaf_opt( 'event_datetime' ) ); ?>"><strong>96</strong> days to showtime</p>
          <a class="ticket-link" href="<?php echo esc_url( aaf_page_url( 'awards' ) ); ?>"><span class="visually-hidden">See the 2027 Ad Awards</span></a>
        </aside>
      </div>
      <div class="colorbar" aria-hidden="true"><span></span><span></span><span></span><span></span><span></span></div>
    </section>

    <!-- Why join -->
    <section class="section bg-surface" aria-labelledby="why-title">
      <div class="wrap split">
        <div class="split-head">
          <h2 id="why-title" class="h2">Your people are already here.</h2>
          <p class="lead">If your work touches advertising, from the first sketch to the media buy, this is the room where the region's industry gets together.</p>
          <a class="link-arrow" href="<?php echo esc_url( aaf_page_url( 'about' ) ); ?>">More about the chapter
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 10h12M11 5l5 5-5 5"/></svg>
          </a>
        </div>
        <div class="pillars">
          <article class="pillar" style="--accent: var(--teal)">
            <h3 class="h3">Meet the people who make the work</h3>
            <p>Networking nights, studio tours and mentorship put you in the same room as creatives, account leads, media sellers and agency owners from across the Four States.</p>
          </article>
          <article class="pillar" style="--accent: var(--burgundy)">
            <h3 class="h3">Keep your skills sharp</h3>
            <p>Webinars, trainings and speaker events on the trends shaping creative, technology and marketing, plus member discounts on AAF national programs.</p>
          </article>
          <article class="pillar" style="--accent: var(--berry)">
            <h3 class="h3">Get recognized for great work</h3>
            <p>Members save on entries to the American Advertising Awards, the industry's largest creative competition, and our winners move on to district and national judging.</p>
          </article>
          <article class="pillar" style="--accent: var(--navy)">
            <h3 class="h3">Put your talent to work locally</h3>
            <p>Lend your skills to public service projects, mentor students starting their careers, and help raise the profile of our industry in the community.</p>
          </article>
        </div>
      </div>
    </section>

    <!-- Awards-night photos -->
    <section class="section-tight bg-surface" aria-label="Photos from the AAF Heartland awards show" style="padding-top: 0">
      <div class="wrap">
        <div class="photo-band">
          <figure class="photo">
            <img src="<?php echo esc_url( aaf_asset( 'assets/photos/show-2024-b.jpg' ) ); ?>" alt="AAF Heartland award winners posing together with their trophies at the 2024 show" width="1200" height="800" loading="lazy">
            <figcaption>Winners, 2024 awards show</figcaption>
          </figure>
          <figure class="photo">
            <img src="<?php echo esc_url( aaf_asset( 'assets/photos/show-2024-c.jpg' ) ); ?>" alt="Glowing star-shaped American Advertising Awards trophies on a table" width="1000" height="667" loading="lazy">
            <figcaption>The hardware</figcaption>
          </figure>
          <figure class="photo">
            <img src="<?php echo esc_url( aaf_asset( 'assets/photos/students-2019.jpg' ) ); ?>" alt="Students celebrating their wins at the Addy Awards" width="1000" height="667" loading="lazy">
            <figcaption>Student winners</figcaption>
          </figure>
        </div>
        <div class="band-foot">
          <p>Every spring the region's agencies, in-house teams and students gather to celebrate the year's best work.</p>
          <a class="link-arrow" href="<?php echo esc_url( aaf_opt( 'recap_flickr_url' ) ); ?>" target="_blank" rel="noopener">See the 2026 photos
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 10h12M11 5l5 5-5 5"/></svg>
          </a>
        </div>
      </div>
    </section>

    <!-- Membership -->
    <section id="membership" class="section bg-paper" aria-labelledby="membership-title">
      <div class="wrap">
        <div class="section-head">
          <h2 id="membership-title" class="h2">Pick a membership. Join in about two minutes.</h2>
          <p class="lead">Choose an option below to go straight to secure checkout. Teams save with a corporate membership, which covers several people at a lower price per person.</p>
        </div>

        <div class="tier-groups">
          <div class="tier-group">
            <h3 class="group-label">Individual</h3>
            <div class="tiers" style="--cols: 2">
              <article class="tier">
                <div class="tier-top"><p class="tier-name">Student</p></div>
                <p class="tier-price"><span class="amt">$35</span><span class="per">/ year</span></p>
                <p class="tier-desc">For students who want a head start on an advertising or marketing career.</p>
                <a class="btn btn-outline btn-block" <?php aaf_pay_attrs( 'student' ); ?>>Choose Student</a>
              </article>
              <article class="tier tier-featured">
                <div class="tier-top"><p class="tier-name">Professional</p><span class="badge">Popular</span></div>
                <p class="tier-price"><span class="amt">$75</span><span class="per">/ year</span></p>
                <p class="tier-desc">One full membership for anyone working in or alongside advertising.</p>
                <a class="btn btn-block" <?php aaf_pay_attrs( 'pro' ); ?>>Choose Pro</a>
              </article>
            </div>
          </div>

          <div class="tier-group">
            <h3 class="group-label">Corporate · for teams</h3>
            <div class="tiers" style="--cols: 3">
              <article class="tier">
                <div class="tier-top"><p class="tier-name">Bronze</p></div>
                <p class="tier-price"><span class="amt">$350</span><span class="per">/ year</span></p>
                <p class="tier-desc">5 memberships for your team.</p>
                <p class="tier-seat">$70 per person</p>
                <a class="btn btn-outline btn-block" <?php aaf_pay_attrs( 'bronze' ); ?>>Choose Bronze</a>
              </article>
              <article class="tier">
                <div class="tier-top"><p class="tier-name">Silver</p></div>
                <p class="tier-price"><span class="amt">$650</span><span class="per">/ year</span></p>
                <p class="tier-desc">10 memberships for your team.</p>
                <p class="tier-seat">$65 per person</p>
                <a class="btn btn-outline btn-block" <?php aaf_pay_attrs( 'silver' ); ?>>Choose Silver</a>
              </article>
              <article class="tier">
                <div class="tier-top"><p class="tier-name">Gold</p></div>
                <p class="tier-price"><span class="amt">$1,200</span><span class="per">/ year</span></p>
                <p class="tier-desc">20 memberships for your team.</p>
                <p class="tier-seat">$60 per person</p>
                <a class="btn btn-outline btn-block" <?php aaf_pay_attrs( 'gold' ); ?>>Choose Gold</a>
              </article>
            </div>
          </div>
        </div>

        <p class="tier-note">
          <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="10" cy="10" r="8"/><path d="M10 9v5M10 6.5v.01"/></svg>
          <span>Dues cover the full calendar year, whatever month you join. Questions about which membership fits? <a href="<?php echo esc_url( aaf_page_url( 'contact' ) ); ?>">Ask the board</a>.</span>
        </p>
      </div>
    </section>

    <!-- Awards band -->
    <section id="entries" class="section band-dark dark" aria-labelledby="awards-band-title">
      <div class="wrap band-grid">
        <div class="hero-copy">
<?php if ( aaf_entries_open() ) : ?>
          <h2 id="awards-band-title" class="h2">Entries are open. Bring your best work.</h2>
          <p class="lead">Professional and student entries for the 2027 American Advertising Awards are open now. Read the 2026–27 rules before you enter. This season includes new guidance on AI-generated content.</p>
          <div class="btn-row">
            <?php aaf_entry_buttons( 'btn', 'btn' ); ?>
            <a class="link-arrow" href="<?php echo esc_url( aaf_page_url( 'awards', 'rules' ) ); ?>">Rules and details <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 10h12M11 5l5 5-5 5"/></svg></a>
          </div>
<?php else : ?>
          <h2 id="awards-band-title" class="h2">Entries open soon. The rules are out now.</h2>
          <p class="lead">Read the 2026–27 rules before you build your entries. This season includes new guidance on AI-generated content.</p>
          <div class="btn-row">
            <a class="btn" href="<?php echo esc_url( aaf_page_url( 'awards' ) ); ?>">See awards details</a>
            <a class="link-arrow" href="<?php echo esc_url( aaf_opt( 'rules_pro_pdf' ) ); ?>" target="_blank" rel="noopener">Professional rules (PDF) <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 10h12M11 5l5 5-5 5"/></svg></a>
          </div>
<?php endif; ?>
        </div>
        <div>
          <ul class="link-list">
            <li><a href="<?php echo esc_url( aaf_opt( 'recap_book_url' ) ); ?>" target="_blank" rel="noopener">2026 Winners Book <span class="row-end"><span class="meta">Adobe</span><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 4H4v12h12v-4M11 4h5v5M16 4l-8 8"/></svg></span></a></li>
            <li><a href="<?php echo esc_url( aaf_opt( 'recap_photos_url' ) ); ?>" target="_blank" rel="noopener">Award show photos <span class="row-end"><span class="meta">Facebook</span><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 4H4v12h12v-4M11 4h5v5M16 4l-8 8"/></svg></span></a></li>
            <li><a href="<?php echo esc_url( aaf_opt( 'recap_flickr_url' ) ); ?>" target="_blank" rel="noopener">Full-resolution photos <span class="row-end"><span class="meta">Flickr</span><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 4H4v12h12v-4M11 4h5v5M16 4l-8 8"/></svg></span></a></li>
          </ul>
        </div>
      </div>
    </section>

    <!-- Sponsor CTA -->
    <section class="section-tight bg-paper" aria-labelledby="sponsor-cta-title">
      <div class="wrap">
        <div class="cta-strip cta-strip-plain">
          <div>
            <h2 id="sponsor-cta-title" class="h3" style="font-size: var(--step-2); color: var(--navy)">Put your brand in front of the region's creative community.</h2>
            <p style="color: var(--muted)">Awards sponsors get event tickets, logo placement on screen and online, and recognition throughout the night.</p>
          </div>
          <a class="btn btn-navy" href="<?php echo esc_url( aaf_page_url( 'awards', 'sponsor' ) ); ?>">See sponsorship levels</a>
        </div>
      </div>
    </section>
  </main>
