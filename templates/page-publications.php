<?php
/*
Template Name: Publications & Press
Template Post Type: page
*/
if (!defined('ABSPATH')) { exit; }

$publication_url = home_url('/about-us/page-publications/');
$author_url = home_url('/about-us/about-dr-ravi-rao/');
$author_id = $author_url . '#person';
$nation_book_image = get_theme_file_uri('/assets/images/homepage-design/book-nations-prophecy.jpg');
$sports_book_image = get_theme_file_uri('/assets/images/homepage-design/book-sports-astrology.jpg');
$vaastu_book_image = get_theme_file_uri('/assets/images/homepage-design/book-vaastu-everyone.jpg');

$publication_schema = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Book',
            '@id' => $publication_url . '#book-nations-prophecy',
            'name' => "A Nation's Prophecy",
            'alternativeHeadline' => 'Inclusive Methodology of Mundane Astrology',
            'author' => ['@id' => $author_id],
            'publisher' => ['@type' => 'Organization', 'name' => 'Star Publication House'],
            'numberOfPages' => 399,
            'inLanguage' => 'en',
            'bookFormat' => 'https://schema.org/Paperback',
            'bookEdition' => 'First edition',
            'isbn' => '8192304965',
            'image' => $nation_book_image,
            'url' => $publication_url . '#nations-prophecy',
            'sameAs' => 'https://www.amazon.in/Nations-Prophecy-Mundane-Astrology/dp/8192304965',
        ],
        [
            '@type' => 'Book',
            '@id' => $publication_url . '#book-sports-astrology',
            'name' => 'Sports Astrology',
            'alternativeHeadline' => 'The Inclusive Methodology of Game Analysis',
            'author' => ['@id' => $author_id],
            'publisher' => ['@type' => 'Organization', 'name' => 'Star Publication House'],
            'inLanguage' => 'en',
            'image' => $sports_book_image,
            'url' => $publication_url . '#sports-astrology',
            'sameAs' => 'https://www.amazon.in/Sports-Astrology-Inclusive-Methodology-Analysis/dp/B0DTY7TDTY',
        ],
        [
            '@type' => 'Book',
            '@id' => $publication_url . '#book-vaastu-for-everyone',
            'name' => 'Vaastu Shastra for Everyone',
            'author' => ['@id' => $author_id],
            'numberOfPages' => 155,
            'inLanguage' => 'en',
            'bookFormat' => 'https://schema.org/Paperback',
            'isbn' => '8196245521',
            'datePublished' => '2023-10-23',
            'image' => $vaastu_book_image,
            'url' => $publication_url . '#vaastu-for-everyone',
            'sameAs' => 'https://www.amazon.in/Vaastu-Shastra-Everyone-Ravi-Raos/dp/8196245521',
        ],
        [
            '@type' => 'Person',
            '@id' => $author_id,
            'name' => 'Dr. Ravi Rao',
            'url' => $author_url,
        ],
    ],
];

get_header();
?>
<div class="rr-pub-page rr-about-dr-page">
  <section class="ab-hero" id="top" aria-labelledby="rr-pub-title">
    <figure class="ab-hero-bg">
      <img src="<?php echo esc_url(get_theme_file_uri('/assets/images/homepage-design/books-author.jpg')); ?>" alt="Dr. Ravi Rao with his books A Nation's Prophecy and Sports Astrology" width="1280" height="853" fetchpriority="high">
    </figure>
    <div class="ab-hero-ornament" aria-hidden="true"></div>
    <div class="ab-wrap ab-hero-grid">
      <div class="ab-hero-copy">
        <nav class="rr-pub-crumbs" aria-label="Breadcrumb">
          <a href="<?php echo esc_url(home_url('/')); ?>">Home</a> <span aria-hidden="true">/</span> <a href="<?php echo esc_url(home_url('/about-us/')); ?>">About Us</a> <span aria-hidden="true">/</span> <span aria-current="page">Publications &amp; Press</span>
        </nav>
        <p class="eyebrow">About Us</p>
        <h1 id="rr-pub-title" class="serif rr-hero-worded">Publications &amp; Press</h1>
        <p class="ab-sub">Three books on Vaastu Shastra, mundane and sports astrology, and features in the press since 2003.</p>
        <p class="ab-lead">Dr. Ravi Rao writes both for practitioners and for readers new to the subject. His two books on astrology set out an inclusive methodology for reading the events of nations and the outcome of sports. His book on Vaastu Shastra brings the classical principles of space into everyday homes and workplaces.</p>
        <p>Alongside the books, his work has been featured in India's business and national press for more than two decades.</p>
      </div>
    </div>
  </section>

  <nav class="ab-explore" aria-label="On this page">
    <div class="ab-wrap">
      <b>Explore</b>
      <a href="#nations-prophecy"><span>01</span>A Nation's Prophecy</a>
      <a href="#sports-astrology"><span>02</span>Sports Astrology</a>
      <a href="#vaastu-for-everyone"><span>03</span>Vaastu Shastra for Everyone</a>
      <a href="#press"><span>04</span>In the Press</a>
    </div>
  </nav>

  <section class="ab-sec be" id="nations-prophecy" aria-labelledby="rr-pub-np-title">
    <div class="ab-wrap">
      <div class="ab-grid rr-pub-book">
        <div class="ab-tx rr-pub-book__tx rr-reveal rr-reveal-up">
          <p class="eyebrow">01 / Mundane Astrology</p>
          <h2 class="serif" id="rr-pub-np-title">A Nation's Prophecy</h2>
          <p class="rr-pub-sub">Inclusive Methodology of Mundane Astrology</p>
          <p class="rr-pub-lead">A comprehensive guide to predicting the events of nations, and a reference work for students and practitioners of mundane astrology.</p>
          <p>A nation is read not from one chart alone. The book's inclusive methodology combines the nation's birth and transit charts, the several "births" a nation goes through in its history, and the charts of its rulers. Case studies of leading nations, among them China, Germany, India, Russia, the United Kingdom and the United States, show the method at work on past events.</p>
          <p>Because most nations have no recorded time of birth, the book also explains how their charts are cast. The case studies make it as much a guide to recent world history as a book on astrology.</p>
          <figure class="rr-pub-quote">
            <blockquote><p>“A benchmark work in mundane astrology.”</p></blockquote>
            <figcaption>— from the foreword by Gayatri Devi Vasudev <span class="rr-pub-todo">[confirm the source of the quote]</span></figcaption>
          </figure>
          <p class="rr-pub-who"><strong>Who it is for:</strong> students with a basic knowledge of Jyotish, practising astrologers, and readers who follow world events.</p>
          <dl class="rr-pub-details">
            <div><dt>Publisher</dt><dd>Star Publication House</dd></div>
            <div><dt>Language</dt><dd>English</dd></div>
            <div><dt>Pages</dt><dd>399</dd></div>
            <div><dt>Edition</dt><dd>First edition, paperback</dd></div>
            <div><dt>ISBN-10</dt><dd>8192304965 <span class="rr-pub-todo">[confirm]</span></dd></div>
            <div><dt>Year</dt><dd><span class="rr-pub-todo">[confirm]</span></dd></div>
          </dl>
          <div class="rr-pub-actions">
            <a class="rr-pub-btn" href="https://www.amazon.in/Nations-Prophecy-Mundane-Astrology/dp/8192304965" target="_blank" rel="noopener" data-cta="book_nations_prophecy">Buy on Amazon.in <span aria-hidden="true">↗</span><span class="screen-reader-text"> (opens in a new tab)</span></a>
            <a class="rr-pub-btn rr-pub-btn--ghost" target="_blank" rel="noopener" data-cta="pub_intl_nations_prophecy">International orders <span aria-hidden="true">↗</span><span class="screen-reader-text"> (opens in a new tab)</span></a>
          </div>
          <p class="rr-pub-todo rr-pub-todo--block">[a store that ships worldwide, e.g. Exotic India: confirm]</p>
          <p class="rr-pub-related"><a class="rr-pub-link" href="<?php echo esc_url(home_url('/journal/')); ?>">Read Dr. Rao's articles on world events in the Journal <span aria-hidden="true">→</span></a></p>
        </div>
        <figure class="rr-pub-cover rr-reveal rr-reveal-right">
          <img src="<?php echo esc_url($nation_book_image); ?>" alt="Cover of A Nation's Prophecy" width="429" height="570" loading="lazy" decoding="async">
        </figure>
      </div>
    </div>
  </section>

  <section class="ab-sec nv rev" id="sports-astrology" aria-labelledby="rr-pub-sa-title">
    <div class="ab-wrap">
      <div class="ab-grid rr-pub-book">
        <div class="ab-tx rr-pub-book__tx rr-reveal rr-reveal-up">
          <p class="eyebrow">02 / Sports Astrology</p>
          <h2 class="serif" id="rr-pub-sa-title">Sports Astrology</h2>
          <p class="rr-pub-sub">The Inclusive Methodology of Game Analysis</p>
          <p class="rr-pub-lead">How to apply the principles of Jyotish to sports events, from the starting time of a match to the strength of each team.</p>
          <p>Game analysis treats the match itself as the point of action. The book explains how to fix the starting time, the ascendant of each team and the significations of each house in the game chart. The charts of nations then add the influence of the Moon and the ascendant of the nation or franchise on the result. These national charts are given in A Nation's Prophecy, so the two books work together.</p>
          <p>Twenty-one case studies from three formats of cricket, the World Cup, T20 and the IPL, show the method at work. They include matches played on consecutive days, when the planetary positions barely change and the methodology still separates the outcomes.</p>
          <p class="rr-pub-who"><strong>Who it is for:</strong> practising astrologers and students who already read charts and want to apply them to sport.</p>
          <dl class="rr-pub-details">
            <div><dt>Publisher</dt><dd>Star Publication House</dd></div>
            <div><dt>Language</dt><dd>English</dd></div>
            <div><dt>Pages</dt><dd><span class="rr-pub-todo">[confirm]</span></dd></div>
            <div><dt>Year</dt><dd><span class="rr-pub-todo">[confirm]</span></dd></div>
            <div><dt>ISBN</dt><dd><span class="rr-pub-todo">[confirm: the Amazon link uses ASIN B0DTY7TDTY, not an ISBN]</span></dd></div>
          </dl>
          <div class="rr-pub-actions">
            <a class="rr-pub-btn" href="https://www.amazon.in/Sports-Astrology-Inclusive-Methodology-Analysis/dp/B0DTY7TDTY" target="_blank" rel="noopener" data-cta="book_sports_astrology">Buy on Amazon.in <span aria-hidden="true">↗</span><span class="screen-reader-text"> (opens in a new tab)</span></a>
            <a class="rr-pub-btn rr-pub-btn--ghost" target="_blank" rel="noopener" data-cta="pub_intl_sports_astrology">International orders <span aria-hidden="true">↗</span><span class="screen-reader-text"> (opens in a new tab)</span></a>
          </div>
          <p class="rr-pub-todo rr-pub-todo--block">[e.g. Exotic India or Bagchee: confirm]</p>
          <p class="rr-pub-related"><a class="rr-pub-link" href="#nations-prophecy">See also A Nation's Prophecy <span aria-hidden="true">↑</span></a></p>
        </div>
        <figure class="rr-pub-cover rr-reveal rr-reveal-left">
          <img src="<?php echo esc_url($sports_book_image); ?>" alt="Cover of Sports Astrology" width="435" height="573" loading="lazy" decoding="async">
        </figure>
      </div>
    </div>
  </section>

  <section class="ab-sec be" id="vaastu-for-everyone" aria-labelledby="rr-pub-ve-title">
    <div class="ab-wrap">
      <div class="ab-grid rr-pub-book">
        <div class="ab-tx rr-pub-book__tx rr-reveal rr-reveal-up">
          <p class="eyebrow">03 / Vaastu Shastra</p>
          <h2 class="serif" id="rr-pub-ve-title">Vaastu Shastra for Everyone</h2>
          <p class="rr-pub-lead">The principles of Vaastu Shastra, written for every reader rather than for specialists.</p>
          <p>The book introduces the foundations of Vaastu Shastra and shows how to apply them in the homes and workplaces people actually live and work in. Instead of an ideal plan, it helps readers work with their own circumstances and bring Vaastu into the spaces they already have.</p>
          <p class="rr-pub-who"><strong>Who it is for:</strong> homeowners and families, anyone choosing or planning a new home or office, and readers taking their first step before a consultation or a course.</p>
          <dl class="rr-pub-details">
            <div><dt>Publisher</dt><dd><span class="rr-pub-todo">[confirm]</span></dd></div>
            <div><dt>Language</dt><dd>English</dd></div>
            <div><dt>Pages</dt><dd>155</dd></div>
            <div><dt>Published</dt><dd>23 October 2023 <span class="rr-pub-todo">[confirm]</span></dd></div>
            <div><dt>Format</dt><dd>Paperback</dd></div>
            <div><dt>ISBN-10</dt><dd>8196245521 <span class="rr-pub-todo">[confirm]</span></dd></div>
          </dl>
          <div class="rr-pub-actions">
            <a class="rr-pub-btn" href="https://www.amazon.in/Vaastu-Shastra-Everyone-Ravi-Raos/dp/8196245521" target="_blank" rel="noopener" data-cta="book_vaastu_everyone">Buy on Amazon.in <span aria-hidden="true">↗</span><span class="screen-reader-text"> (opens in a new tab)</span></a>
            <a class="rr-pub-btn rr-pub-btn--ghost" target="_blank" rel="noopener" data-cta="pub_intl_vaastu_everyone">International orders <span aria-hidden="true">↗</span><span class="screen-reader-text"> (opens in a new tab)</span></a>
          </div>
          <p class="rr-pub-todo rr-pub-todo--block">[confirm a store]</p>
          <ul class="rr-pub-related rr-pub-related--list">
            <li>New to the subject? Begin with <a class="rr-pub-link" href="<?php echo esc_url(home_url('/about-us/about-vaastu/')); ?>">About Vaastu <span aria-hidden="true">→</span></a></li>
            <li>Study Vaastu with Dr. Rao: <a class="rr-pub-link" href="<?php echo esc_url(home_url('/education/vaastu-courses/')); ?>">Vaastu Courses <span aria-hidden="true">→</span></a></li>
            <li>Planning a home or office? <a class="rr-pub-link" href="<?php echo esc_url(home_url('/#business-enquiry')); ?>">Request a consultation <span aria-hidden="true">→</span></a></li>
          </ul>
        </div>
        <figure class="rr-pub-cover rr-reveal rr-reveal-right">
          <img src="<?php echo esc_url($vaastu_book_image); ?>" alt="Cover of Vaastu Shastra for Everyone" width="435" height="552" loading="lazy" decoding="async">
        </figure>
      </div>
    </div>
  </section>

  <section class="ab-sec nv rr-pub-press" id="press" aria-labelledby="rr-pub-press-title">
    <div class="ab-wrap">
      <p class="eyebrow">04 / Press</p>
      <h2 class="serif" id="rr-pub-press-title">In the Press</h2>
      <p class="rr-pub-lead">Features and interviews in India's business and national press since 2003.</p>

      <div class="rr-pub-outlets rr-reveal rr-reveal-up">
        <b>As featured in</b>
        <ul>
          <li>Business Today</li>
          <li>India Today</li>
          <li>The Times of India</li>
          <li>The Week</li>
          <li>DNA</li>
          <li>Passion Vista</li>
        </ul>
        <span class="rr-pub-todo">[logo files needed]</span>
      </div>

      <ul class="rr-pub-press-grid">
        <li>
          <a class="rr-pub-press-card rr-reveal rr-reveal-up" href="<?php echo esc_url(home_url('/journal/passion-vista-cover-story/')); ?>" data-cta="pub_press_passion_vista">
            <span class="rr-pub-press-card__image"><img src="<?php echo esc_url(get_theme_file_uri('/assets/images/homepage-design/media-passion-cover.jpg')); ?>" alt="Passion Vista, December 2020" width="1000" height="978" loading="lazy" decoding="async"></span>
            <h3 class="rr-pub-press-card__title">Passion Vista</h3>
            <span class="rr-pub-press-card__meta">Collector's Edition, December 2020</span>
            <span class="rr-pub-press-card__excerpt">Cover story. Featured among The Most Admired Global Indians 2020.</span>
            <span class="rr-pub-press-card__more">Read the feature <span aria-hidden="true">→</span></span>
          </a>
        </li>
        <li>
          <div class="rr-pub-press-card rr-reveal rr-reveal-up">
            <span class="rr-pub-press-card__image"><img src="<?php echo esc_url(get_theme_file_uri('/assets/images/homepage-design/media-whoswho-book.jpg')); ?>" alt="Who's Who of the Industries" width="1000" height="958" loading="lazy" decoding="async"></span>
            <h3 class="rr-pub-press-card__title">Who's Who of the Industries</h3>
            <span class="rr-pub-press-card__excerpt">Featured in the coffee-table book of India's industry leaders.</span>
            <span class="rr-pub-todo">[feature page needed]</span>
          </div>
        </li>
        <li>
          <a class="rr-pub-press-card rr-reveal rr-reveal-up" href="<?php echo esc_url(home_url('/journal/the-cio-world-cover-story/')); ?>" data-cta="pub_press_cio_world">
            <span class="rr-pub-press-card__image"><img src="<?php echo esc_url(content_url('/uploads/2026/11/mag-cio.png')); ?>" alt="The CIO World, 2026" width="700" height="901" loading="lazy" decoding="async"></span>
            <h3 class="rr-pub-press-card__title">The CIO World</h3>
            <span class="rr-pub-press-card__excerpt">Cover story, The Impact Leaders 2026.</span>
            <span class="rr-pub-press-card__more">Read the feature <span aria-hidden="true">→</span></span>
          </a>
        </li>
        <li>
          <a class="rr-pub-press-card rr-reveal rr-reveal-up" href="<?php echo esc_url(home_url('/journal/television-interviews/')); ?>" data-cta="pub_press_television">
            <span class="rr-pub-press-card__image"><img src="<?php echo esc_url(content_url('/uploads/2026/11/tv.jpg')); ?>" alt="Television interviews" width="1280" height="853" loading="lazy" decoding="async"></span>
            <h3 class="rr-pub-press-card__title">Television Interviews</h3>
            <span class="rr-pub-press-card__excerpt">Interviews on <span class="rr-pub-todo">[channels, years]</span>. Opens the page with the videos.</span>
            <span class="rr-pub-press-card__more">Read the feature <span aria-hidden="true">→</span></span>
          </a>
        </li>
      </ul>

      <h3 class="serif rr-pub-archive-title" id="rr-pub-archive-title">Press archive, 2003–2016</h3>
      <table class="rr-pub-archive" role="table" aria-labelledby="rr-pub-archive-title">
        <thead role="rowgroup">
          <tr role="row"><th scope="col" role="columnheader">Year</th><th scope="col" role="columnheader">Publication</th><th scope="col" role="columnheader">Headline</th><th scope="col" role="columnheader">Scan</th></tr>
        </thead>
        <tbody role="rowgroup">
          <tr role="row"><td role="cell" data-label="Year">2005</td><td role="cell" data-label="Publication">Business Today</td><td role="cell" data-label="Headline">When Good Firms Don't Get The Right Logos</td><td role="cell" data-label="Scan"><span class="rr-pub-todo">[scan]</span></td></tr>
          <tr role="row"><td role="cell" data-label="Year">2016</td><td role="cell" data-label="Publication">Citizen</td><td role="cell" data-label="Headline">Logo is the soul of the Business</td><td role="cell" data-label="Scan"><span class="rr-pub-todo">[scan]</span></td></tr>
          <tr role="row"><td role="cell" data-label="Year"><span class="rr-pub-todo">[year]</span></td><td role="cell" data-label="Publication">India Today</td><td role="cell" data-label="Headline"><span class="rr-pub-todo">[headline]</span></td><td role="cell" data-label="Scan"><span class="rr-pub-todo">[scan]</span></td></tr>
          <tr role="row"><td role="cell" data-label="Year"><span class="rr-pub-todo">[year]</span></td><td role="cell" data-label="Publication">The Times of India</td><td role="cell" data-label="Headline"><span class="rr-pub-todo">[headline]</span></td><td role="cell" data-label="Scan"><span class="rr-pub-todo">[scan]</span></td></tr>
          <tr role="row"><td role="cell" data-label="Year"><span class="rr-pub-todo">[year]</span></td><td role="cell" data-label="Publication">The Week</td><td role="cell" data-label="Headline"><span class="rr-pub-todo">[headline]</span></td><td role="cell" data-label="Scan"><span class="rr-pub-todo">[scan]</span></td></tr>
          <tr role="row"><td role="cell" data-label="Year"><span class="rr-pub-todo">[year]</span></td><td role="cell" data-label="Publication">DNA Spaces</td><td role="cell" data-label="Headline"><span class="rr-pub-todo">[headline]</span></td><td role="cell" data-label="Scan"><span class="rr-pub-todo">[scan]</span></td></tr>
          <tr role="row"><td role="cell" data-label="Year"><span class="rr-pub-todo">[year]</span></td><td role="cell" data-label="Publication">Sunday Times</td><td role="cell" data-label="Headline"><span class="rr-pub-todo">[headline]</span></td><td role="cell" data-label="Scan"><span class="rr-pub-todo">[scan]</span></td></tr>
          <tr role="row" class="rr-pub-archive__pending"><td role="cell" colspan="4"><span class="rr-pub-todo">[the other ten rows come from the Media page of the old site]</span></td></tr>
        </tbody>
      </table>

      <p class="rr-pub-closing">For interviews and speaking invitations, write to <a class="rr-pub-link" href="mailto:office@ravirao.com">office@ravirao.com</a>.</p>
    </div>
  </section>

  <script type="application/ld+json"><?php
  echo wp_json_encode(
      $publication_schema,
      JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
  );
  ?></script>
</div>
<div class="ravirao-homepage rr-about-publications-page">
  <?php
  get_template_part('template-parts/sections/industry-testimonials', null, [
      'id' => 'rr-publications-testimonials-title',
      'reveal_heading' => true,
  ]);
  ?>
</div>
<?php get_footer(); ?>
