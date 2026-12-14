# AAF Heartland WordPress theme

A complete WordPress theme for aafheartland.com. It contains the Home, About, Contact,
Member Directory and "Let's Make It Weird" 2027 Awards designs with all of their
animations, artwork and fonts.
It needs no Elementor and no WooCommerce. Payment buttons use your Intuit links.

It is a standalone theme, not a child theme. The design replaces the header, footer and
every style on the page, so a parent theme would only add CSS to fight against. Your
posts, pages, media, users and plugins are untouched. To go back, reactivate your
current theme.

---

## Before you start

1. **Back up the site**, files and database. Your host's backup tool or a plugin such as
   UpdraftPlus works.
2. If your host offers a **staging copy**, do the steps below there first, check it, then
   repeat them on the live site.
3. Have your **Intuit payment links** ready, one for each of the 9 items listed in step 6.

## 1. Upload the theme

1. In WordPress, go to **Appearance > Themes > Add New Theme > Upload Theme**.
2. Choose `aaf-heartland.zip` and click **Install Now**. Upload the zip as it is. If your
   computer unzipped it, zip the `aaf-heartland` folder again.
3. Click **Live Preview** to look around before switching, or **Activate** to switch now.

If the upload fails with "The link you followed has expired", the zip (about 3 MB) is
over your host's upload limit. Ask the host to raise it, or upload the unzipped
`aaf-heartland` folder to `wp-content/themes/` by SFTP. Then activate it under
Appearance > Themes.

## 2. Set up the Home page

1. Go to **Settings > Reading**.
2. Set **Your homepage displays** to **A static page**, and pick your Home page. Any page
   works; the theme shows the Home design on whichever page is the homepage.
3. Click **Save Changes**.

## 3. Set up About, Awards and Contact

For each of the three pages, either edit the existing page or create a new one with
**Pages > Add New Page**. Then:

1. In the page settings sidebar, open **Template** and choose:
   - **AAF About** for About
   - **AAF Awards 2027** for Awards
   - **AAF Contact** for Contact
2. Leave the page content empty. The design comes from the theme, so anything typed in the
   editor is not shown on these pages.
3. Click **Update** (or **Publish**).

Shortcut: a page whose URL slug is `about`, `awards` or `contact` gets its design
automatically, even with no template chosen. This also holds when an old page is still
set to an Elementor template.

If your Awards page uses another slug, such as `/addys/`, choosing the template is
enough. Every link in the theme finds the page by its template.

## 4. Member directory

The directory is no longer a plugin. Each member is an entry under **Directory** in the
WordPress menu (left side, under Pages), and the Member Directory page lists them with
search and level filters.

**Set it up once**

1. Open your existing **Member Directory** page, or create one with the slug
   `member-directory`. Choose the **AAF Member Directory** template and leave the content
   empty. A page with that slug gets the design even without the template.
2. Go to **Directory** in the WordPress menu. Click **Import 21 listings** in the blue
   box at the top. This copies every listing from the old directory: profiles, contacts,
   websites, phone numbers, addresses and logos. Logos are reused from your Media
   Library, and anything missing is downloaded. Clicking it twice won't create
   duplicates.
3. Check the page, then deactivate the **Business Directory** plugin. Old listing
   links such as `/business-directory/755/jumpsix-marketing/` then redirect to the new
   page and jump straight to that member.

The old "Bronze Members" are now **Corporate · Bronze**, "Individual Members" are
**Professional**, and "Student Members" stay **Student**, matching the membership
levels on the Home page.

**Add or change a member**

1. Go to **Directory > Add member**, or click a member's name to edit them.
2. **Title**: the member or company name.
3. **Big text box**: their profile. Keep it to a short paragraph or two; the page shows the
   first five lines and a "Read more" link.
4. **Listing details** (below the profile):
   - **Membership level**: Corporate, Professional or Student.
   - **Corporate tier**: Gold, Silver or Bronze. Corporate members only.
   - **Company or school**: for people, where they work or study. Shown under their name.
   - **Website**, **Phone**, **Address** (one line per line).
   - **Contacts**: one person per line, written `Name - email@example.com`. A line with
     just an email shows as the listing's email.
   - **Social links**: one link per line. LinkedIn, Instagram, Facebook and X get
     their own icons.
5. **Logo or photo** (right side): click **Set logo or photo** and pick or upload a
   square image, at least 300 × 300 pixels. Members without one get their initials.
6. Click **Publish** (or **Update**).

To hide someone for a while, switch them to **Draft**. To remove them, use **Move to
Trash**. The page orders members for you: Corporate Gold, Silver, then Bronze, then
Professional, then Student, A to Z within each. Anyone who can edit pages (Editors
and Administrators) can edit the directory.

**Board members (About page)**

The board on the About page is edited under **Board** in the WordPress menu (left side,
just below Directory). Until anyone is added there, the About page shows the board built
into the theme.

1. The first time, go to **Board** and click **Import the current board (6 people)** in
   the blue box. That copies today's board in, photos included, numbered 10, 20, 30 and
   so on. The About page looks exactly the same afterwards; it just comes from here now.
2. To change someone, click their name. To add someone, click **Add board member**.
   - **Title**: their full name.
   - **Board details**: **Board role** (President, Treasurer, Board member... start
     typing for suggestions), **Job title and company**, a **Short bio**, and a **Link**
     (LinkedIn or a website). **Link text** is optional: LinkedIn links say "LinkedIn",
     anything else shows the website's address unless you type something.
   - **Photo** (right side): a square headshot, at least 400 x 400 pixels. People
     without one show their initials.
   - **Board order** (right side): where they sit on the page, lowest number first. A
     new person starts at the end; to slot someone between 20 and 30, use 25.
3. Click **Publish** (or **Update**).

To take someone off the page, switch them to **Draft** or **Move to Trash**. The **Order**
column on the Board list shows the current running order.

## 5. Menu (optional)

The header already shows About, Awards, Directory and Contact, plus the Join AAF button.
There is no Home link; the AAF logo goes to the home page. To control the links yourself:

1. Go to **Appearance > Menus** and create a menu with the pages you want.
2. Under **Menu Settings**, tick **Main navigation**, then save.

Only top-level menu items are shown; the header has no dropdowns.

## 6. Payment links and other settings

Go to **Appearance > Customize > AAF Heartland**. There are four sections. Click
**Publish** when you are done.

**Payment links (Intuit).** Paste the Intuit / QuickBooks payment link for each item.

| Setting                            | Button                                   |
| ---------------------------------- | ---------------------------------------- |
| Student membership ($35)           | Home > Pick a membership > Student       |
| Professional membership ($75)      | Home > Pick a membership > Pro           |
| Corporate Bronze, 5 people ($350)  | Home > Pick a membership > Bronze        |
| Corporate Silver, 10 people ($650) | Home > Pick a membership > Silver        |
| Corporate Gold, 20 people ($1,200) | Home > Pick a membership > Gold          |
| Professional Silver forward ($60)  | Awards > "Winning is just the beginning" |
| Student Silver forward ($30)       | Awards > "Winning is just the beginning" |
| Silver award duplicate ($50)       | Awards > "Winning is just the beginning" |
| Gold award duplicate ($60)         | Awards > "Winning is just the beginning" |

- A button with no link sends visitors to the Contact page until you add one.
- **Open payment links in a new tab** is on by default.

**Awards show & documents**
- **Showtime** drives the "days to showtime" countdowns. The format is
  `2027-03-06T19:15:00-06:00` (date, T, time, then `-06:00` for Central time).
- **Professional rules PDF**, **Student rules PDF** and **Sponsorship packet PDF** come
  filled in with your current files. To change one, upload the new PDF under **Media**
  and paste its link here.
- **Professional entry site** and **Student entry site** come filled in with this
  season's entry links. While either is set, the Home, Awards and Contact pages say
  entries are open and show "Enter professional work" / "Enter student work" buttons
  (in the Awards hero, under the rules, and in the Home page's awards band). When
  entries close, empty both fields: the pages go back to "Entries open soon", and the
  Awards hero shows "Sponsor the show" again. Paste next season's links when it opens.

**Contact & social**
- **Board email** is used on the Contact page and in the footer.
- **Contact form shortcode** is optional. Without it, the Contact form opens the
  visitor's email app addressed to the board. If you prefer a form plugin (WPForms,
  Contact Form 7, Fluent Forms, etc.), build the form there and paste its shortcode, for
  example `[wpforms id="123"]`. The theme styles it to match.
- **Member directory link**: leave it empty to link to `/member-directory/` when that
  page exists, or to hide the link when it doesn't.
- **Facebook, LinkedIn, X**: clear a field to hide that link.

**Last year's show.** These are the Winners Book and photo links in the "Look back"
lists.

## 7. Finishing touches

1. **Site icon**: Appearance > Customize > Site Identity > Site Icon. Until one is set,
   the theme shows its own AAF icon.
2. **Privacy policy**: Settings > Privacy. Choose the page and the footer links to it.
3. **Elementor Pro Theme Builder**: if Elementor Pro is installed and has a Header or
   Footer template set to show on the entire site, it replaces the theme's header and
   footer. Go to **Templates > Theme Builder** and remove those display conditions, or
   deactivate Elementor Pro.
4. **Elementor**: it can stay active for other pages you built with it. Those pages show
   their Elementor content full width between the new header and footer. If nothing else
   uses it, deactivate it to speed up the site.
5. **WooCommerce**: no longer used by the theme. Before deactivating it, check that
   nothing else depends on it (past orders, member accounts). Deactivating keeps its
   data; deleting does not. The same goes for the **Business Directory** plugin once
   the import in step 4 is done.
6. **Caching and speed plugins** (WP Rocket, LiteSpeed Cache, Autoptimize, SiteGround
   Optimizer, etc.): clear the cache after switching. If animations or the parallax only
   start after a click or a scroll, exclude `aaf-heartland/js/main.js` and
   `aaf-heartland/js/awards.js` from **Delay JavaScript execution**.
7. **SEO plugins** (Yoast, Rank Math, AIOSEO, SEOPress) keep control of titles and
   descriptions. Without one, the theme adds simple descriptions and share tags itself.

## Updates

The theme updates itself from GitHub, like themes from the WordPress directory do.
The code lives at https://github.com/ADsmithAdmin/aaf-heartland-theme; its main
branch always holds the newest finished version.

- WordPress checks a few times a day. When a newer version is out, **Dashboard >
  Updates** and **Appearance > Themes** show "Update available": click **Update now**.
  To see a brand-new version straight away, click **Check again** on Dashboard > Updates.
- Updating keeps all Customizer settings, menus and members, the same as uploading
  the zip by hand.
- Optional: on Appearance > Themes, open the theme and choose **Enable auto-updates**
  to have WordPress install new versions on its own.
- Every version stays in the repository's history (**Commits**), so an earlier one
  can always be put back as a new update.
- To turn update checks off, add `define( 'AAF_UPDATE_REPO', '' );` to wp-config.php.

## Speed

The theme already does its part:

- **Plugin files are left off the designed pages.** WooCommerce, Constant Contact (and
  its Google reCAPTCHA), Event Tickets, The Events Calendar, Business Directory and
  Elementor load their own styles and scripts on every page. Home, About, Awards,
  Contact and Member Directory don't use them, so the theme drops them there; every
  other page keeps them. The Contact page keeps everything when a contact form
  shortcode is set. To keep one plugin's files anyway, add this to a small plugin or
  your child theme (the example keeps Constant Contact):

  ```php
  add_filter( 'aaf_skip_plugin_assets', function ( $patterns ) {
      return array_diff( $patterns, array( '/plugins/constant-contact-forms/' ) );
  } );
  ```

  Return an empty array from the filter to turn this off.
- **Animations rest when they're off screen** and resume just before they scroll back
  into view. The moving effects run on the graphics card where they can.
- **Images load as they come into view**, sized for the largest screen that shows them.

What only the site can do:

1. **Page cache.** On WP Engine, pages are cached for 10 minutes by default; an
   uncached visit has to start WordPress and every active plugin. In wp-admin, go to
   **WP Engine > Caching** and raise the cache length for pages (a day or more suits
   pages that rarely change), then **Clear all caches** after edits. Other hosts and
   cache plugins have a similar setting.
2. **Deactivate plugins you no longer use.** Every active plugin is loaded on every
   uncached visit, even where its files are left off. WooCommerce (with its add-ons),
   Business Directory (after the import), Event Tickets, The Events Calendar and
   Elementor are the usual candidates. See step 7 above before deactivating.

## 8. Check the pages

Open each page logged out, or in a private window, on a phone and a computer:

- **Home**: the hero card has its glass effect, the countdown shows a number, and the
  membership buttons go to Intuit.
- **About**: the board section and its links work.
- **Awards**: the marquee scrolls, the ticket tears as you scroll, the record spins,
  artwork moves with the mouse and on scroll, and the Order buttons go to Intuit.
- **Contact**: the form sends (or opens email), and Copy copies the board email.
- **Member Directory**: every member shows; search ("photography", "Joplin") and the
  level buttons filter the list, and "Read more" opens long profiles.

The liquid-glass bend on the Home hero card shows in Chrome and Edge. Safari and Firefox
show a frosted-glass version instead. Animations are reduced for visitors whose devices
are set to reduce motion.

---

## Editing the pages later

Members are edited under **Directory** and the board under **Board** (step 4). Text on
the other designed pages lives in the theme files, not in the page editor:

| Page    | File                                  |
| ------- | ------------------------------------- |
| Home    | `template-parts/content-home.php`     |
| About   | `template-parts/content-about.php`    |
| Awards  | `template-parts/content-awards.php`   |
| Contact | `template-parts/content-contact.php`  |
| Member Directory intro and button text | `template-parts/content-directory.php` |

- Edit these files by SFTP, or under **Appearance > Theme File Editor**. Copy the file
  first; a typo in PHP can take a page down until it is fixed.
- Links, dates and payment links are in the Customizer (step 6), so most updates need no
  file edits.
- Other pages (blog posts, the privacy page) keep using the normal WordPress editor and
  appear in the theme's standard page layout.
- To install an updated version of the theme, upload the new zip the same way as in
  step 1 and choose **Replace current with uploaded**. Customizer settings are kept.

## Fonts

The Awards page uses Divine Rhapsody, Fibra One Alt and Gotham Medium, included in
`fonts/` as web files cut down to the characters the page uses. Make sure AAF Heartland
holds a web licence for each. Gotham in particular needs a webfont licence from
Hoefler&Co. / Typography.com. The rest of the site uses Big Shoulders Display, Hanken
Grotesk and DM Mono from Google Fonts, which are free.

## What's in the theme

```
aaf-heartland/
  style.css                  theme name and version
  functions.php              styles, scripts, page routing
  inc/helpers.php            settings and link helpers
  inc/customizer.php         Appearance > Customize > AAF Heartland
  inc/directory.php          the Directory screen, its import, and old-link redirects
  inc/directory-seed.php     the old directory's listings, used once by the import
  header.php, footer.php     site header and footer
  front-page.php             Home
  page-templates/            AAF About, AAF Awards 2027, AAF Contact, AAF Member Directory
  page-about.php, page-awards.php, page-contact.php, page-member-directory.php
                             apply designs by slug
  page.php, index.php, 404.php   every other page, posts, not found
  template-parts/            page content (edit text here)
  css/  js/  fonts/  assets/ styles, scripts, fonts, artwork
```

Requires WordPress 6.3 or newer and PHP 7.4 or newer.
