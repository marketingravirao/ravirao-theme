# Education hub: SEO settings for Yoast

Source: the "Education Page: Why Study Vaastu and Jyotish" document (page parameters, technical SEO, developer notes). Nothing here is added by the designer except where marked **check**.

## Page

| Field | Value |
|---|---|
| URL | `/education/` (**check**: on staging the page slug is currently `education-2`, Yoast shows `https://rrstaging.ravirao.com/education-2/`; set the slug to `education`) |
| H1 | Why Study Vaastu and Jyotish |
| SEO title (43 characters) | `Why Study Vaastu and Jyotish - Dr. Ravi Rao` (type the full title into the Yoast field; the site-wide template would otherwise end with the site name "RaviRao") |
| Meta description (155 characters) | `Why study Vaastu and Jyotish? Discover what each discipline offers for personal well-being, spiritual growth, career and business success. By Dr. Ravi Rao.` |
| Focus keyphrase | why study Vaastu and Jyotish |
| Related keyphrases | benefits of studying Jyotish; benefits of learning Vaastu Shastra; Vaastu Shastra education; Jyotish and spiritual growth; Jyotish and Sanatana Dharma |
| Language | English (en) |
| Title separator | ` - ` (the same Yoast separator as on every other page) |

## Indexing

| Field | Value |
|---|---|
| Canonical | `https://ravirao.com/education/` (**check**: confirm the production host, with or without www, before launch) |
| Robots | `index, follow` on the production domain only. Staging stays `noindex, nofollow` (it is already set there). |
| XML sitemap | Include |

## Social (Yoast, Social tab)

| Field | Value |
|---|---|
| Open Graph title | Why Study Vaastu and Jyotish - Dr. Ravi Rao |
| Open Graph description (142 characters) | Discover the ancient knowledge of Vaastu and Jyotish for personal well-being, spiritual growth, professional development and business success. |
| Open Graph type | article |
| Open Graph image | `og-education.jpg`, 1200 × 630 px. The document leaves the image "to be chosen"; this is a proposal built from the hero artwork of the page. Upload it to the media library and select it in the Social tab. Replace it if another image is chosen. |
| Twitter card | summary_large_image (as on the other pages) |

## Schema (Yoast, Schema tab)

- Page type: **Web page**. Article type: **Article**.
- Author of the Article: **Person Dr. Ravi Rao**, the same Person node as on the About Dr. Ravi Rao page.
- Breadcrumbs: **Home › Education** (BreadcrumbList from Yoast). The page already prints a plain "Home / Education" trail in the hero; if the theme uses `yoast_breadcrumb()` elsewhere, swap that in for the same place.
- Do **not** add Course schema: the page introduces pathways, not individual courses.
- Do **not** add a second Article block by hand, and no JSON-LD is included in `index.html`.

## Heading structure (as built)

| Level | Heading |
|---|---|
| H1 | Why Study Vaastu and Jyotish |
| H2 | Why People Study Vaastu and Jyotish |
| H2 | Why Study Jyotish? |
| H2 | Why Study Vaastu Shastra? |
| H2 | Two Independent Yet Complementary Disciplines |
| H2 | Who This Is For |
| H2 | Choose Your Path of Study |
| H3 | Jyotish Courses |
| H3 | Vaastu Courses |
| H3 | Workshops & Seminars |

The bold opening phrases in "Who This Is For" are `<strong>` text, not headings, and they are not links.

## Internal links (as built)

| Anchor text | Destination |
|---|---|
| By Dr. Ravi Rao (byline, `rel="author"`) | `/about-us/about-dr-ravi-rao/` |
| Astro-Vaastu consulting practice | `/services/` |
| Muhurat | `/muhurat/` |
| About Vaastu | `/about-us/about-vaastu/` |
| Explore Jyotish Courses | `/education/jyotish-courses/` |
| Explore Vaastu Courses | `/education/vaastu-courses/` |
| Explore Workshops & Seminars | `/education/workshops-seminars/` |
| About Dr. Ravi Rao (closing link) | `/about-us/about-dr-ravi-rao/` |
| Choose your path of study (hero button) | `#paths` (jumps to the three cards on the same page) |

All links are internal. There are no external educational platform buttons, prices, dates, curricula, forms or biographical sections, as the document requires.

## Check before launch

1. `/education/jyotish-courses/`, `/education/vaastu-courses/` and `/education/workshops-seminars/` open. The header menu currently links to `/?education_section=jyotish-courses` and similar; make sure both forms lead to the same place, or point the menu to the pretty URLs.
2. The page slug is `education` (see the URL row above).
3. Staging still prints `noindex, nofollow`; production prints `index, follow` and the canonical above.
4. The OG image is set and the page title in the browser tab is the 43-character SEO title.
