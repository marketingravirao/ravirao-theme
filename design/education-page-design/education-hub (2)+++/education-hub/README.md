# Education hub (`/education/`)

The Education page rebuilt as a hub from the "Why Study Vaastu and Jyotish" article. It is drawn in the theme's own Education style (`rr-education-*` classes, the navy / sand / cream sections, the same header and footer). It does **not** use the Jyotisha courses page design.

## Files

| File | What it is |
|---|---|
| `index.html` | The page markup: one `<div class="rr-education-page">` block, placed inside the theme's own `<main id="main-content" class="site-main">`. No inline CSS, no scripts. |
| `education-hub.css` | Design source for the theme stylesheet at `assets/css/education-hub.css`, enqueued after `education.css` on the Education page. |
| `yoast.md` | SEO title, description, keyphrases, Open Graph, schema, internal links, launch checks. |
| `og-education.jpg` | Proposed Open Graph image, 1200 × 630. |
| `full-page.html` | Preview only: the page inside the staging header and footer, theme CSS inlined. Not for the site. |

## Theme integration

The hub design and article content are implemented in `templates/education.php`. Its wrapper stays inside the theme's existing main element, and its internal URLs use `home_url()`. The stylesheet is loaded only for the Education page, after `education.css`. No JavaScript is needed for the hub; `education.js` remains in place for the education subpages.

Yoast fields still need to be set in WordPress using `yoast.md`.

## What the page contains

1. **Hero** (navy, with the theme's line artwork): breadcrumb, H1, the subtitle, the byline "By Dr. Ravi Rao" linked to his profile, and a button that jumps to the three paths. On phones (up to 640 px) the artwork is set smaller and to the right, so the article starts sooner.
2. **Why People Study Vaastu and Jyotish** (cream): the first paragraph is set larger as a lead; the section title stays in view while the text scrolls on desktop.
3. **Why Study Jyotish? | Why Study Vaastu Shastra?** (sand and navy halves, the same pattern as the old discipline cards): the eight and six applications are set as hairline lists with small diamond markers. The text of both halves lines up with the 1140 px container used by the other sections. On phones the halves stack.
4. **Two Independent Yet Complementary Disciplines** (cream): with a small line diagram, a circle (Jyotish, time) and a square (Vaastu, space) overlapping in Astro-Vaastu. The diagram has a text alternative and carries no extra claims.
5. **Who This Is For** (sand): six rows, the bold phrase on the left and the description on the right.
6. **Choose Your Path of Study** (cream, `id="paths"`): three navy cards with the H3 titles, the texts and the "Explore …" buttons to the internal subpages, then the closing link "About Dr. Ravi Rao".

## Text

The article text is placed as written in the document: 55 of 55 paragraphs, headings, list items and buttons were compared programmatically. The only difference is typographic: in "Who This Is For" the description after each bold phrase begins with a capital letter ("Those who wish…") because it now stands in its own column; a hidden dash is kept for screen readers.

The small labels above each section title ("Introduction", "Vedic astrology", "Spatial science", "Together", "Audience", "Pathways") are decoration in the theme's eyebrow style, not article text. "Vedic astrology" and "Spatial science" are the labels the old Education page already used. They can be removed without affecting the layout.

## Removed from the old Education page

The session list with dates and the test workshop, the external `onlineastrologyclasses.com` link, the "Where to find what" block and the "About the teacher" section. The document excludes external platform buttons, dates and repeated biography.

## Notes for the developer

- Nested `<main>` fixed in `index.html`: the theme already prints `<main id="main-content" class="site-main">`, so the page wrapper is now `<div class="rr-education-page">` without an id. The skip link still lands on the theme's `#main-content`. No theme CSS targets `main.rr-education-page`, so the layout does not change. The Jyotish Courses and Vaastu Courses templates have the same nested `<main>` and need the same change.
- Click tracking: the four buttons carry `data-cta` labels in the same format as the home page (`hero_primary`, `svc_corporate` …): `edu_hero_paths` (hero button), `edu_jyotish`, `edu_vaastu`, `edu_workshops` (the three path cards). They only work if GA4 / GTM on the site reads `data-cta` clicks, as it should for the home page.
- `shared-typography.css` forces `min-height: 100svh` on every `section` whose class contains "hero". New classes in `education-hub.css` avoid that word on purpose.
- The coral eyebrow colour (`--rr-coral`) is the theme's own; its contrast on cream and sand is about 3:1. It is unchanged here to match the other pages.
- The preview uses the system Georgia and falls back from Satoshi to Inter or Arial, because the theme font files were not in the folder that was provided. On the site the theme loads Satoshi.
- Checked at 1692, 1280, 820, 390 and 320 px: no horizontal scroll, no duplicate ids, headings and links as listed in `yoast.md`.

## Before launch: done in WordPress, not in these files

1. **Page slug:** set it to `education`. On staging it is currently `education-2`.
2. **Header menu:** point the Education submenu to `/education/jyotish-courses/`, `/education/vaastu-courses/` and `/education/workshops-seminars/`. It currently links to `/?education_section=…`.
3. **Footer menu:** add "Education" (`/education/`) to the Explore column. The footer has no Education link at the moment.
4. **Yoast:** fill in the fields from `yoast.md` and upload `og-education.jpg` as the Open Graph image.
5. **Analytics:** make sure GA4 / GTM records clicks on `data-cta`, so the four labels on this page are counted.
6. **Jyotish Courses and Vaastu Courses templates:** apply the same nested `<main>` fix, and keep a link back to `/education/` at the bottom of each section page.
7. **Production:** `index, follow` and the canonical `https://ravirao.com/education/` (confirm the host, with or without www).

Left as it is on purpose:

- The coral eyebrow contrast: it is the theme's colour on every page, so a change belongs in the theme, not on this page alone.
- Illustrations: the page has only the line artwork. Illustrations, if added, will come from the team's own series.
