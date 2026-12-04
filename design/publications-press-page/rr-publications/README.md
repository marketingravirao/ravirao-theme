# Publications & Press: /about-us/page-publications/

The page follows the About pages (About Dr. Ravi Rao, About Vaastu). Every block reuses the theme's own classes (`ab-hero`, `ab-explore`, `ab-sec be / nv rev`, `ab-wrap`, `ab-grid`, `ab-tx`, `eyebrow`, `serif`, `rr-reveal`). New rules exist only where the About pages have no block for the job. The text comes from the Copy doc ("Publications & Press"), as written, with its [bracketed] placeholders left visible. "Homepage Block: 06 / Recognition" is not used.

## Files

| File | What it is |
|---|---|
| `index.html` | The page markup only: `<div class="rr-pub-page">` and the Book JSON-LD. Root-relative links. No `<main>`, no styles, no scripts. |
| `publications.css` | All new rules. Every selector starts with `.rr-pub-page` and every new class is `rr-pub-*`. No existing rule is changed, and no new class name contains "hero". |
| `full-page.html` | **Preview only, not for the site.** The page inside the staging header, consultation block and footer, taken from the staging About Vaastu page (2 Dec 2026). `publications.css` is inlined. The theme CSS and JS are **linked** from rrstaging.ravirao.com, not inlined, because the theme files could not be read from here. Open it while online and it shows the real theme styles. |
| `yoast.md` | SEO title, meta description, keyphrase, breadcrumb title and schema notes. |

## Sections and the pattern each one reuses

1. **Top section** (`ab-hero`, as on About Dr. Ravi Rao): breadcrumbs, eyebrow "About Us", H1, `ab-sub`, `ab-lead`, paragraph 2. `books-author.jpg` sits in `ab-hero-bg`, which shows it on the right under the navy gradient, as the About photos are. Breadcrumbs: the About pages print none, so `rr-pub-crumbs` copies the Journal / Industrial markup (links, "/" separators, `aria-current`). If you want "›" instead, change the three `/` characters in index.html.
2. **Explore** (`ab-explore`): 01–04 → `#nations-prophecy`, `#sports-astrology`, `#vaastu-for-everyone`, `#press`.
3. **Books** (`ab-sec be`, `ab-sec nv rev`, `ab-sec be`, each with `ab-wrap` → `ab-grid` → `ab-tx` + cover). The order matches the About pages: text left / cover right, then cover left on the navy `rev` section.
   - The cover uses `rr-pub-cover` instead of `ab-vis`, so it keeps its own proportions and gets a soft shadow on one side. It stays in view while the text scrolls (sticky, desktop only).
   - Details: `rr-pub-details` (`dl`, label | value, hairlines).
   - Buttons: `rr-pub-btn` (coral, like the header CTA) and `rr-pub-btn--ghost`.
   - Text links: `rr-pub-link` (homepage text-link look).
4. **In the Press** (`ab-sec nv`):
   - `rr-pub-outlets`: "As featured in" text strip, with the outlet names until the logos arrive.
   - `rr-pub-press-card`: the Journal `rrj-press-card` look. journal.css is not loaded on About pages, so these rules are repeated here.
   - `rr-pub-archive`: the archive table. Below 680 px each row becomes a stacked card with labels.
   - The closing line with the e-mail link.
5. **End**: the theme's own consultation block (`#business-enquiry`) and footer. Nothing new.

## Putting it into the theme

1. **Template.** Add `templates/page-publications.php`, built like the About templates:
   ```php
   <?php
   /* Template Name: Publications & Press */
   get_header(); ?>
   <!-- paste index.html here -->
   <?php get_footer();
   ```
   On the About pages `<main id="main-content" class="site-main">` is opened before the page content and closed before the consultation block. If header.php opens it, as the staging markup suggests, the template outputs only the fragment. If your templates open it themselves, put the fragment inside that one `<main>`. Do not add a second `<main>`: the fragment's outer element is a `div` for this reason.
2. **Assign it** to the existing page (ID of /about-us/page-publications/). Keep the address.
3. **Styles and scripts.** Load the same files as the About templates, then `publications.css`:
   ```php
   add_action( 'wp_enqueue_scripts', function () {
       if ( ! is_page_template( 'templates/page-publications.php' ) ) return;
       $dir = get_template_directory_uri() . '/assets/css/';
       wp_enqueue_style( 'ravirao-theme-about-page', $dir . 'about-page.css' );
       wp_enqueue_style( 'ravirao-theme-about-subpages', $dir . 'about-subpages.css', [ 'ravirao-theme-about-page' ] );
       wp_enqueue_style( 'ravirao-theme-publications', $dir . 'publications.css',
           [ 'ravirao-theme-about-subpages', 'ravirao-theme-shared-typography' ],
           filemtime( get_template_directory() . '/assets/css/publications.css' ) );
       // rr-reveal and rr-hero-worded need the same scripts as the About pages:
       // GSAP + ScrollTrigger + generic-animations.js (handles ravirao-gsap, ravirao-scrolltrigger,
       // ravirao-theme-generic-animations). If they are enqueued per template, add this template there.
   }, 20 );
   ```
   If the About templates enqueue through a list of templates, add `page-publications.php` to that list instead. Check the handle names against functions.php: they are read from the staging page's `id` attributes.
4. **Menu, footer, breadcrumbs.** Rename "Page Publications" to "Publications & Press": the page title, the footer menu item (menu-item-8482) and the Yoast breadcrumb title.
5. **Images.** All of them are already on the server:
   - `assets/images/homepage-design/`: `books-author.jpg`, `book-nations-prophecy.jpg`, `book-sports-astrology.jpg`, `book-vaastu-everyone.jpg`, `media-passion-cover.jpg`, `media-whoswho-book.jpg`.
   - `/wp-content/uploads/2026/11/mag-cio.png` and `tv.jpg`.

   If WordPress is not at the domain root, change the `/wp-content/...` paths (or print them with `get_template_directory_uri()`).

## Notes and decisions

- **Theme CSS.** The theme CSS could not be read from here (staging blocks automated reading). The new rules lean only on the theme's classes and variables (`--rr-navy`, `--rr-navy-deep`, `--rr-coral`, `--rr-line`, `--rr-muted`, `--font-serif`); each `var()` has a near-colour fallback in case a variable is missing.
  - The `--rr-type-*` scale is not used because its exact names could not be checked. Sizes are written in rem, matched to the About screenshots.
  - The layout was checked with a stand-in for the theme at 1440, 1024, 768, 390 and 320 px: no horizontal scroll at any width.
  - Open `full-page.html` to check the result against the real theme.
- **Photo position.** If the books in `books-author.jpg` fall under the hero gradient, add `.rr-pub-page .ab-hero-bg img { object-position: 70% center; }` to publications.css and adjust the percentage.
- **International orders.** No store is confirmed yet, so the link has no `href`: it is shown dimmed and is not clickable, with the doc's placeholder under it. When the store is confirmed, add `href="…"` and remove the placeholder line. The link already has `target`, `rel="noopener"`, the hidden "(opens in a new tab)" and `data-cta="pub_intl_<book>"`.
- **Who's Who of the Industries** has no feature page, so its card is a plain `div` marked [feature page needed]. When the page exists, make it an `<a href="…" data-cta="pub_press_whos_who">` like the other three cards and replace the placeholder with `<span class="rr-pub-press-card__more">Read the feature <span aria-hidden="true">→</span></span>`.
- **Press card links** point to the current addresses (`/journal/passion-vista-cover-story/`, `/journal/the-cio-world-cover-story/`, `/journal/television-interviews/`). If the pages move to `/press/…`, update the three `href`s.
- **Press archive heading.** The doc's "(17 publications)" is left out of the heading while only 7 rows exist. Add it back when the archive is complete.
- **Book 3** has no subtitle, per the doc. "Dr. Ravi Rao's" on the cover is the author's name.
- **data-cta labels:**
  - Amazon buttons: `book_nations_prophecy`, `book_sports_astrology`, `book_vaastu_everyone`.
  - International links: `pub_intl_nations_prophecy`, `pub_intl_sports_astrology`, `pub_intl_vaastu_everyone`.
  - Press cards: `pub_press_passion_vista`, `pub_press_cio_world`, `pub_press_television`; `pub_press_whos_who` once its card has a link.
- **Accessibility.**
  - One H1, an H2 per section, H3 for card titles and the archive.
  - Focus states are visible (coral outline). The table keeps explicit roles so its semantics survive the stacked phone layout.
  - Placeholders are highlighted, not coloured text, so they stay readable.
- **Motion.** Reveals are the theme's `rr-reveal` and follow its reduced-motion handling. publications.css switches off its own hover transitions under `prefers-reduced-motion`. No JavaScript in the page; the JSON-LD block is data, not script.

## Outside this page (from the doc's Notes for the Developer)

- Homepage Books block: the cover and title link to the book's section here (`/about-us/page-publications/#nations-prophecy` etc.), and "Buy on Amazon" stays as the second link.
- Journal:
  - Remove the "Press and interviews" filter type, section "04 Press and interviews", the link "All press features →", and "Press" from "Articles · News · Gallery · Press".
  - Press entries stay type Press in the admin and appear only in `#press` here, left out of the Journal list, filter and search.
- The three feature pages get the breadcrumbs Home › About Us › Publications & Press › [title]. Move them from `/journal/…` to `/press/…` if possible; no redirects are needed.
- 301 the old site's Media page to `/about-us/page-publications/#press`.
- The Journal news item "Dr. Ravi Rao's books are now available on Amazon" should link to this page instead of Amazon.
- About Dr. Ravi Rao must output the same Person node (`@id` `https://ravirao.com/about-us/about-dr-ravi-rao/#person`): see yoast.md.

## Before launch

- [ ] Years and ISBNs of all three books; pages of Sports Astrology (it has an ASIN, not an ISBN); publisher of Vaastu Shastra for Everyone. Then update the details lists **and** the JSON-LD (add `datePublished`, `isbn`, `numberOfPages`, `publisher` where they are missing; check the ones marked [confirm]).
- [ ] Source of the quote from the foreword (book 1).
- [ ] International stores for the three books: add the `href`s and remove the placeholder lines.
- [ ] Full press archive of 17 entries (the other ten rows from the old Media page), with years, headlines and scans. Sort the rows by year. Add "(17 publications)" back to the heading if wanted.
- [ ] TV channels and years for the Television Interviews card.
- [ ] Logo files for "As featured in" (Business Today, India Today, The Times of India, The Week, DNA, Passion Vista). Replace the text list with the logos and keep the names as `alt`.
- [ ] A feature page for Who's Who of the Industries, or keep the card without a link and remove the placeholder.
- [ ] Remove every remaining `rr-pub-todo` placeholder (search index.html for `rr-pub-todo`).
- [ ] Rename "Page Publications" to "Publications & Press" in the menu, footer and breadcrumbs.
- [ ] Person node on About Dr. Ravi Rao with the same `@id`. Then test the page in the Rich Results Test / Schema validator.
- [ ] Check in the real theme at 1440, 1024, 768, 390 and 320 px (`full-page.html` or the staging page): container, section padding, eyebrow, headings and buttons as on the About pages.
- [ ] Journal changes, the 301 for the old Media page, and the homepage book links (section above).
