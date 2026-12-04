# Yoast: Publications & Press

Page: /about-us/page-publications/ (keep the address)

| Field | Value |
|---|---|
| SEO title (39 characters) | Books and Press Features - Dr. Ravi Rao |
| Meta description (154 characters) | Books by Dr. Ravi Rao on Vaastu Shastra, mundane and sports astrology, with features in Business Today, India Today, The Times of India and Passion Vista. |
| Focus keyphrase | Dr. Ravi Rao books |
| Slug | page-publications (unchanged) |
| Page title / breadcrumb title | Publications & Press |
| Breadcrumbs | Home › About Us › Publications & Press |

## Schema

**Page.** Yoast's default page graph (WebPage, BreadcrumbList, WebSite, Organization) stays as it is. Schema tab: Page type "Web Page", no Article type.

**Books.** Yoast does not add Book data on its own. The Book JSON-LD is at the end of `index.html` (one `@graph` with three `Book` nodes and the author `Person`), so it is printed with the page. Fields per the doc:
- `name`, `author`, `publisher`, `numberOfPages`, `inLanguage`, `bookFormat`, `isbn`, `datePublished`.
- `image`: the cover.
- The Amazon link, as `sameAs`. An `Offer` would need a price.

Values still marked [confirm] in the Copy doc are left out of the JSON for now, or included and flagged:

| Book | In the JSON, to confirm | Missing, add when known |
|---|---|---|
| A Nation's Prophecy | `isbn` 8192304965 | `datePublished` |
| Sports Astrology | (none) | `numberOfPages`, `isbn` (the Amazon ID B0DTY7TDTY is an ASIN, not an ISBN), `datePublished` |
| Vaastu Shastra for Everyone | `isbn` 8196245521, `datePublished` 2023-10-23 | `publisher` |

**Author: the same Person as About Dr. Ravi Rao.** The staging About Dr. Ravi Rao page has no Person node yet (its graph has only WebPage, BreadcrumbList, WebSite and Organization). The books point to:

```json
{
  "@type": "Person",
  "@id": "https://ravirao.com/about-us/about-dr-ravi-rao/#person",
  "name": "Dr. Ravi Rao",
  "url": "https://ravirao.com/about-us/about-dr-ravi-rao/"
}
```

- The same node is in this page's JSON-LD, so the books are complete on their own.
- Add the same node, with the same `@id`, to About Dr. Ravi Rao, for example via `wpseo_schema_graph` or a JSON-LD block in that template. Search engines then join them into one person.
- Do not switch Yoast's site representation to "Person": the site stays an Organization.

If you would rather keep all schema inside Yoast's graph, move the three Book nodes into a `wpseo_schema_graph` filter for this page and delete the `<script type="application/ld+json">` block from index.html. Use one or the other, not both.

The URLs in the JSON-LD are the production ones (https://ravirao.com/…), so they point to production even on staging.
