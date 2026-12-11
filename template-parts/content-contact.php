<?php
/**
 * Page content: Contact.
 * Text lives here; links and payment buttons come from Appearance > Customize > AAF Heartland.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<main id="main">
    <section class="hero page-hero dark" aria-labelledby="page-title">
      <img class="hero-bg" src="<?php echo esc_url( aaf_asset( 'assets/photos/show-2024-a.jpg' ) ); ?>" alt="" width="1000" height="667">
      <div class="wrap hero-grid" style="grid-template-columns: minmax(0, 1fr)">
        <div class="hero-copy rise" style="max-width: 860px">
          <h1 id="page-title" class="display h1-page">Let's <span class="grad-text">talk.</span></h1>
          <p class="lead">Questions about membership, the awards or sponsoring? Send a note and a board member will get back to you.</p>
        </div>
      </div>
      <div class="colorbar" aria-hidden="true"><span></span><span></span><span></span><span></span><span></span></div>
    </section>

    <section class="section bg-paper" aria-label="Contact options">
      <div class="wrap contact-grid">
        <?php
        /*
         * If a form plugin shortcode is set in Customize > AAF Heartland > Contact & social
         * (WPForms, Contact Form 7, Gravity Forms...), that form is shown here and sends
         * messages straight to the board. Otherwise the built-in form opens the visitor's
         * email app with the message filled in.
         */
        $aaf_form_shortcode = trim( (string) aaf_opt( 'contact_form_shortcode' ) );
        if ( '' !== $aaf_form_shortcode ) :
            ?>
        <div class="form-card form-card-plugin">
          <div style="display: grid; gap: 0.5rem">
            <h2 class="h3" style="font-size: var(--step-2); color: var(--navy)">Send us a message</h2>
          </div>
          <?php echo do_shortcode( $aaf_form_shortcode ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
        </div>
        <?php else : ?>
        <form id="contact-form" class="form-card" data-to="<?php echo esc_attr( aaf_email() ); ?>" novalidate>
          <div style="display: grid; gap: 0.5rem">
            <h2 class="h3" style="font-size: var(--step-2); color: var(--navy)">Send us a message</h2>
            <p style="color: var(--muted)">All fields are required unless marked optional.</p>
          </div>

          <p class="form-note"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2.5" y="4.5" width="15" height="11" rx="2"/><path d="m3.5 6 6.5 5 6.5-5"/></svg><span>Clicking <strong>Send message</strong> opens your email app with your message ready to go. Just press send there. No email app? Write to us at <a href="mailto:<?php echo esc_attr( aaf_email() ); ?>"><?php echo esc_html( aaf_email() ); ?></a>.</span></p>

          <div class="form-grid">
            <div class="field">
              <label for="cf-name">Name</label>
              <input id="cf-name" name="name" type="text" autocomplete="name" required>
            </div>
            <div class="field">
              <label for="cf-email">Email</label>
              <input id="cf-email" name="email" type="email" autocomplete="email" required>
            </div>
            <div class="field">
              <label for="cf-org">Company or school <span class="opt">(optional)</span></label>
              <input id="cf-org" name="org" type="text" autocomplete="organization">
            </div>
            <div class="field">
              <label for="cf-topic">Topic</label>
              <select id="cf-topic" name="topic" required>
                <option value="Membership">Membership</option>
                <option value="Ad Awards">Ad Awards and entries</option>
                <option value="Sponsorship">Sponsorship</option>
                <option value="Board / committee">Joining the board or a committee</option>
                <option value="General">Something else</option>
              </select>
            </div>
            <div class="field field-full">
              <label for="cf-message">Message</label>
              <textarea id="cf-message" name="message" required></textarea>
            </div>
            <div class="hp" aria-hidden="true">
              <label for="cf-website">Leave this field empty</label>
              <input id="cf-website" name="website" type="text" tabindex="-1" autocomplete="off">
            </div>
          </div>

          <p class="form-status" role="status" aria-live="polite"></p>

          <div class="form-foot">
            <small>We reply within a few business days.</small>
            <button class="btn" type="submit">Send message
              <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 10h12M11 5l5 5-5 5"/></svg>
            </button>
          </div>
        </form>
        <?php endif; ?>

        <div class="aside">
          <div class="aside-card">
            <h2 class="h3">Email the board</h2>
            <p>Prefer your own inbox? Write to us directly.</p>
            <div class="email-chip">
              <code><?php echo esc_html( antispambot( aaf_email() ) ); ?></code>
              <button class="copy-btn" type="button" data-copy="<?php echo esc_attr( aaf_email() ); ?>">Copy</button>
            </div>
          </div>

          <div class="aside-card">
            <h2 class="h3">Quick links</h2>
            <ul class="link-list link-list-light">
              <li><a href="<?php echo esc_url( home_url( '/#membership' ) ); ?>">Join AAF Heartland <span class="row-end"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 10h12M11 5l5 5-5 5"/></svg></span></a></li>
              <li><a href="<?php echo esc_url( aaf_page_url( 'about', 'board' ) ); ?>">Meet the board <span class="row-end"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 10h12M11 5l5 5-5 5"/></svg></span></a></li>
              <li><a href="<?php echo esc_url( aaf_page_url( 'awards', 'rules' ) ); ?>">2026–27 award rules <span class="row-end"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 10h12M11 5l5 5-5 5"/></svg></span></a></li>
            </ul>
          </div>

          <?php if ( aaf_opt( 'facebook_url' ) || aaf_opt( 'linkedin_url' ) || aaf_opt( 'x_url' ) ) : ?>
          <div class="aside-card">
            <h2 class="h3">Follow along</h2>
            <p>Event announcements, award news and member updates.</p>
            <ul class="social">
              <?php if ( aaf_opt( 'facebook_url' ) ) : ?>
              <li><a href="<?php echo esc_url( aaf_opt( 'facebook_url' ) ); ?>" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 8h3V4h-3c-2.8 0-4.5 1.8-4.5 4.6V11H7v4h2.5v9h4v-9H17l.5-4h-4V8.9c0-.6.4-.9 1-.9z"/></svg>Facebook</a></li>
              <?php endif; ?>
              <?php if ( aaf_opt( 'linkedin_url' ) ) : ?>
              <li><a href="<?php echo esc_url( aaf_opt( 'linkedin_url' ) ); ?>" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M4.5 3.5a2 2 0 1 1 0 4 2 2 0 0 1 0-4zM3 9h3v12H3zM9 9h2.9v1.7c.5-.9 1.7-1.9 3.6-1.9 3.4 0 4.5 2 4.5 5.2V21h-3v-6.3c0-1.6-.3-3-2.1-3-1.9 0-2.4 1.4-2.4 3V21H9z"/></svg>LinkedIn</a></li>
              <?php endif; ?>
              <?php if ( aaf_opt( 'x_url' ) ) : ?>
              <li><a href="<?php echo esc_url( aaf_opt( 'x_url' ) ); ?>" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.8 3h3.1l-6.8 7.8L22 21h-6.2l-4.9-6.4L5.3 21H2.2l7.3-8.3L2 3h6.3l4.4 5.9zm-1.1 16.2h1.7L7.4 4.7H5.6z"/></svg>X</a></li>
              <?php endif; ?>
            </ul>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <section class="section bg-surface" aria-labelledby="faq-title">
      <div class="wrap split">
        <div class="split-head">
          <h2 id="faq-title" class="h2">You might find your answer here.</h2>
        </div>
        <div class="faq">
          <details>
            <summary>When does my membership renew?</summary>
            <p>Memberships run for the calendar year, January through December, no matter what month you join. Renew each year from the <a href="<?php echo esc_url( home_url( '/#membership' ) ); ?>">membership options</a>.</p>
          </details>
          <details>
            <summary>Can one company pay for several people?</summary>
            <p>Yes. Corporate memberships cover 5, 10 or 20 people at a lower price per person. Choose Bronze, Silver or Gold on the <a href="<?php echo esc_url( home_url( '/#membership' ) ); ?>">membership options</a>, then tell us who should be included.</p>
          </details>
          <details>
            <summary>When can I enter the American Advertising Awards?</summary>
<?php if ( aaf_entries_open() ) : ?>
            <?php
            $aaf_entry_links = array();
            foreach ( array( 'pro' => 'professional', 'student' => 'student' ) as $aaf_who => $aaf_label ) {
              if ( '' !== aaf_entry_url( $aaf_who ) ) {
                $aaf_entry_links[] = '<a href="' . esc_url( aaf_entry_url( $aaf_who ) ) . '" target="_blank" rel="noopener">' . $aaf_label . '</a>';
              }
            }
            ?>
            <p>Entries for the 2026–27 season are open now. Read the <a href="<?php echo esc_url( aaf_page_url( 'awards', 'rules' ) ); ?>">professional and student rules</a>, then enter your <?php echo implode( ' or ', $aaf_entry_links ); // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts above ?> work on the American Advertising Awards entry site. The show is Saturday, March 6, 2027.</p>
<?php else : ?>
            <p>Entries for the 2026–27 season open soon. The <a href="<?php echo esc_url( aaf_page_url( 'awards', 'rules' ) ); ?>">professional and student rules</a> are already posted, so you can start preparing now. The show is Saturday, March 6, 2027.</p>
<?php endif; ?>
          </details>
          <details>
            <summary>How do I order a Silver forward or a duplicate award?</summary>
            <p>Head to the <a href="<?php echo esc_url( aaf_page_url( 'awards' ) ); ?>">awards page</a> and choose the item you need. Each one goes through our secure checkout.</p>
          </details>
        </div>
      </div>
    </section>
  </main>
