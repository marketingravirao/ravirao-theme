# Jyotisha Courses page v19: /education/jyotish-courses/

Content: from "Jyotisha Courses - Final Page Content" (docx). Hero: approved animated hero (unchanged, outside the `.jc` wrapper).

## Files
- `index.html` - WordPress fragment (style + page). Paste into the page's HTML block / template. Images are in `assets/`; upload them to the theme or media library and fix the paths.
- `full-page.html` - the complete page in one file: the real site header (red contact bar, logo, menu) and footer copied from the staging theme, our page in between, images inline. The header and footer styles are loaded from staging, so open it with internet access. In WordPress you still paste only `index.html`; the theme adds the header and footer itself.
- `assets/` - `jyotisha-lights.webp`, `jyotisha-moon.png` (hero layers); `arch-top.webp`, `arch-mid.webp`, `arch-base.webp` (the arch frame in three layers: the middle one stretches, so the arch stands on the bottom edge of the block at any height) and `arch-sun-moon.webp` (the gold Sun and the supplied silver crescent Moon on transparent background, laid over the arch); `study-moon.webp` (the supplied silver crescent Moon, cropped, behind the "What the Study Covers" block); `dr-ravi-rao.webp` (teacher photo, not retouched); `course-1..4.webp` (programme covers); `journal-sky.webp` (night sky for the article cover); `lotus-gold.webp` (the supplied lotus with the dotted halo, recoloured to the page's metallic gold on a transparent background; kept as the master); `lotus-ornament.webp` (the same lotus with slightly heavier lines, used on the article frame); `star-1..3.webp` (silver star glints for the final block).
- `journal-block.php` - shortcode `[rr_jyotisha_articles latest="2"]` for the Articles block (newest Jyotish article on the left and latest articles on the right, both inside one gold frame). Syntax-checked only, not run in WordPress; the byline field key is a guess.
- `yoast.md` - SEO title, description, schema.

## Sections (order)
Hero · About the Teacher · What the Study Covers (crescent Moon) · Educational Programmes (4 courses) · Ancient Knowledge. Modern Learning. · Articles on Jyotisha · Course Guidance (form) · Final CTA (dusk, silver stars).

## Colour system (v8)
One family, 60 / 30 / 10: about 60% blue and indigo backgrounds (night blue `#16226f` to `#1b2c86`, lighter dusk blue `#1f3190` to `#2d3b9c`, sapphire for the Articles block, violet-blue for the form), about 30% violet-blue glass cards (one gradient for every card; no alternating pink cards), about 10% gold accents (`#d7b95e`, light `#f6e8b0`, deep `#b08d38`: eyebrows, numerals, drop caps, tags, frame, links). Pink and violet appear as soft gradient washes (corners of sections, card edges, cover horizons) and as the original dusk sunset in the final block, echoing the hero horizon. All colours are in the block "v8 palette" at the end of the page CSS. Text contrast was measured on the rendered page (desktop and phone): body text 4.5:1 or better, large text 3:1 or better.
Buttons: violet for primary actions, gold for the one conversion button (Request Course Guidance), outlined for secondary.

## What is new in v19
- Programme covers: four new illustrations in one series, painted in the Pichwai manner: one person grows through the four levels. 01 Predictive Astrologer: a baby looks up at the rising constellation of Sagittarius (the Ascendant). 02 Professional Astrologer: a young man reaches toward the Moon and the planets. 03 Master of Astrology: a man before a cosmic clock whose face is a spiral galaxy (time: Panchanga, Muhurta, Dasha, Tajika). 04 Guru of Astrology: an elderly sage in front of a golden Jupiter halo. Same frame on all four: the silver arch with the golden Sun and silver Moon, the embroidered cushion and the carpet.
- Teacher photo: replaced with the new photo of Dr. Rao at his desk, cropped to a 4:5 portrait (683 x 854, WebP, not retouched). Same file name `dr-ravi-rao.webp`, same size as before, so nothing else changes.
- The covers are 16:9 (1200 x 675, WebP, 165-210 KB each) at every screen width; the old covers were 2:1 and 5:4 on phones. To replace one, use any 16:9 picture under the same file name (`course-1..4.webp`); other shapes are cropped to the centre. The alt texts were rewritten for the new pictures.

## Earlier: v18
- Article cover: the picture above the article is now a standard 16:9 on every screen (before: a narrow strip of about 4:1 on desktop, 16:10 on phones). Any ordinary 16:9 illustration fits without cropping (recommended 1600 x 900 or larger); other shapes are cropped to the centre. The card is taller as a result, so the "Latest articles" list is spaced evenly to the same height, and the shortcode now shows 3 latest articles by default (`latest="2"`).

## Earlier: v17 (the full page file and the cleanup came in v16)
- Video presentation: a new block between "What the Study Covers" and "Educational Programmes" (gold frame, poster, play button). It plays the file `assets/jyotisha-presentation.mp4` (11.6 MB, 1 min 3 sec, 1080p, web-ready) and is ready for YouTube too: see "Video: your own site or YouTube" below. Heading and one-line intro are a draft, edit as you like.
- Complete page: `full-page.html` has the real site header (red contact bar, logo, menu with Education > Jyotish Courses as the current page) and the real footer, copied from the latest staging page, with our page in between. Styles of header and footer come from staging, so open it with internet access. In WordPress nothing changes: paste `index.html`, the theme adds header and footer. Old versions are removed; this is the only package.
- Learning block (1280px and wider): the arch now continues down to the bottom edge of the block, it no longer hangs in the air. It is built from layers (top, stretchable shaft, base), so it follows the height of the six cards. Inside the arch only the gold Sun and the silver crescent Moon (the supplied image) on plain dark navy: no stars, no orbit rings. Below 1280px the arch sits above the cards.
- "What the Study Covers": the drawn crescent is replaced by the supplied silver ornate Moon, placed large as the backdrop of the whole block: its rim and lotus pass under the third card (the glass cards soften it, so the text stays readable), text and cards sit above it. On tablets it moves further right, on phones it is a softer arc behind the top of the block.
- Programme cards: after the short description a new "Included" label and the disciplines as a list with small silver stars (two columns on desktop, one on phones). The names come from the course texts of the docx; the long descriptions are shortened to one sentence each so the facts are not said twice. Chips and button stay on one line across the cards.
- Hero: scales with the screen width like the reference screenshot (about 850px high at 1692px wide, title about 83px, kundli about 505px wide, readout text enlarged with it, text column about 43% of the width, side padding 5vw). Below 1100px it is unchanged.
- Unchanged from v14: one gold frame around the article and the latest-articles list, smaller type in the journal and learning cards, dusk with silver stars in the closing block.

## To do on the site
1. Course Guidance form: embed the existing GoHighLevel form in the slot marked `data-ghl-form="course-guidance"`. Fields: Full Name*, Email Address*, WhatsApp Number (optional), Your Current Level*, Your Educational Goal*, Programme of Interest, consent checkbox, button "Request Course Guidance". Inputs and button styles are in `.jc-field` / `.jc-form` in the CSS.
2. Thank-you message in GoHighLevel: "Thank you for your interest in our Jyotisha educational programmes. Visit our dedicated online learning platform to explore the courses, detailed curricula and educational opportunities." with the button "Explore Courses" -> https://onlineastrologyclasses.com
3. SEO: see `yoast.md` (it also has a ready VideoObject snippet for the video).
4. Hero height: matched to the supplied reference screenshot (proportional to the screen width); if the Temple Vaastu hero is meant instead, send its size.

## Changes to the source text
- Typo fixed: "th75e Jyotisha tradition" -> "the Jyotisha tradition" (teacher block, paragraph 3). The four programme descriptions are condensed to one sentence; the disciplines they named are now in the "Included" lists. Nothing else is changed or added.

## Video: your own site or YouTube
The block works in both ways; nothing else on the page changes.
- Own site (default): upload `assets/jyotisha-presentation.mp4` and `assets/jyotisha-presentation-poster.webp` together with the other assets and keep the paths in `index.html`. The file is small enough (11.6 MB) to play without a video plugin; the browser loads it only when the visitor presses play.
- YouTube: upload the video to the channel (public or unlisted), then in `index.html` find `<div class="jc-vid" data-youtube="" ...>` and put the video ID or the full link into `data-youtube="..."`. The file is then not loaded at all. The player starts only on click and uses youtube-nocookie.com (no tracking cookies before play).
- Recommendation: YouTube for reach, automatic captions and speed on slow connections; the own file for a clean look without YouTube logo and suggested videos. Both are in the page, so you can switch any time.
- The video itself shows Online Astrology Classes branding, bundle discounts (15% / 20% / 30%) and contact details: check they are current before publishing. The first frame has a mouse cursor drawn over the logo; this is inside the video.
- There are no subtitles in the file. For accessibility add a captions file (`<track kind="captions" src="..." srclang="en" label="English" default>` inside `<video>`) or use YouTube captions.

## Hero animation
One knob: `--jh-lap` (Moon lap, default 18s). `prefers-reduced-motion` shows a static state.
