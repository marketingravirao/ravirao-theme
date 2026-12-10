<?php
/*
Template Name: Publications & Press
Template Post Type: page
*/
if (!defined('ABSPATH')) { exit; }

$publication_url = home_url('/about-us/page-publications/');
$author_url = home_url('/about-us/about-dr-ravi-rao/');
$author_id = $author_url . '#person';
$press_images = '/assets/images/press-publications/images/';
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
  <section class="rr-hero rr-hero--full ab-hero" id="top" aria-labelledby="rr-pub-title">
    <figure class="ab-hero-bg">
      <img src="<?php echo esc_url(get_theme_file_uri($press_images . 'hero-image-press-publications.webp')); ?>" alt="Collage of Dr. Ravi Rao at public talks, interviews and award ceremonies" width="2400" height="1132" fetchpriority="high">
    </figure>
    <div class="ab-hero-ornament" aria-hidden="true"></div>
    <div class="ab-wrap rr-hero__inner--fill ab-hero-grid">
      <div class="ab-hero-copy">
        <nav class="rr-pub-crumbs" aria-label="Breadcrumb">
          <a href="<?php echo esc_url(home_url('/')); ?>">Home</a> <span aria-hidden="true">/</span> <a href="<?php echo esc_url(home_url('/about-us/')); ?>">About Us</a> <span aria-hidden="true">/</span> <span aria-current="page">Publications &amp; Press</span>
        </nav>
        <p class="rr-eyebrow rr-eyebrow--light eyebrow">About Us</p>
        <h1 id="rr-pub-title" class="rr-hero__title serif rr-hero-worded">Publications &amp; Press</h1>
        <p class="rr-hero__lead ab-sub">Three books on Vaastu Shastra, mundane and sports astrology, and features in the press</p>
        <p class="rr-hero__supporting-copy ab-lead">Dr. Ravi Rao writes both for practitioners and for readers new to the subject. His two books on astrology set out an inclusive methodology for reading the events of nations and the outcome of sports. His book on Vaastu Shastra brings the classical principles of space into everyday homes and workplaces.</p>
        <p class="rr-hero__supporting-copy">Alongside the books, his work has been featured in India's business and national press.</p>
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
          <p class="rr-eyebrow eyebrow">01 / Mundane Astrology</p>
          <h2 class="serif" id="rr-pub-np-title">A Nation's Prophecy</h2>
          <p class="rr-pub-sub">Inclusive Methodology of Mundane Astrology</p>
          <p class="rr-pub-lead">A comprehensive guide to predicting the events of nations, and a reference work for students and practitioners of mundane astrology</p>
          <p>A nation is read not from one chart alone. The book's inclusive methodology combines the nation's birth and transit charts, the several "births" a nation goes through in its history, and the charts of its rulers. Case studies of leading nations, among them China, Germany, India, Russia, the United Kingdom and the United States, show the method at work on past events.</p>
          <p>Because most nations have no recorded time of birth, the book also explains how their charts are cast. The case studies make it as much a guide to recent world history as a book on astrology.</p>
          <figure class="rr-pub-quote">
            <blockquote><p>“A benchmark work in mundane astrology.”</p></blockquote>
            <figcaption>— from the foreword by Gayatri Devi Vasudev</figcaption>
          </figure>
          <p class="rr-pub-who"><strong>Who it is for:</strong> students with a basic knowledge of Jyotish, practising astrologers, and readers who follow world events.</p>
          <details class="rr-pub-more">
            <summary><span class="rr-pub-more__closed">Read more</span><span class="rr-pub-more__open">Show less</span></summary>
            <dl class="rr-pub-details">
              <div><dt>Publisher</dt><dd>Star Publication House</dd></div>
              <div><dt>Language</dt><dd>English</dd></div>
              <div><dt>Pages</dt><dd>399</dd></div>
            </dl>
          </details>
          <div class="rr-pub-actions">
            <a class="rr-pub-btn" href="https://www.amazon.in/Nations-Prophecy-Mundane-Astrology/dp/8192304965" target="_blank" rel="noopener" data-cta="book_nations_prophecy">Buy on Amazon.in <span aria-hidden="true">↗</span><span class="screen-reader-text"> (opens in a new tab)</span></a>
          </div>
          <p class="rr-pub-related"><a class="rr-pub-link" href="<?php echo esc_url(home_url('/journal/')); ?>">Read the Journal <span aria-hidden="true">→</span></a></p>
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
          <p class="rr-eyebrow rr-eyebrow--light eyebrow">02 / Sports Astrology</p>
          <h2 class="serif" id="rr-pub-sa-title">Sports Astrology</h2>
          <p class="rr-pub-sub">The Inclusive Methodology of Game Analysis</p>
          <p class="rr-pub-lead">How to apply the principles of Jyotish to sports events, from the starting time of a match to the strength of each team</p>
          <p>Game analysis treats the match itself as the point of action. The book explains how to fix the starting time, the ascendant of each team and the significations of each house in the game chart. The charts of nations then add the influence of the Moon and the ascendant of the nation or franchise on the result. These national charts are given in A Nation's Prophecy, so the two books work together.</p>
          <p>Twenty-one case studies from three formats of cricket, the World Cup, T20 and the IPL, show the method at work. They include matches played on consecutive days, when the planetary positions barely change and the methodology still separates the outcomes.</p>
          <p class="rr-pub-who"><strong>Who it is for:</strong> practising astrologers and students who already read charts and want to apply them to sport.</p>
          <details class="rr-pub-more">
            <summary><span class="rr-pub-more__closed">Read more</span><span class="rr-pub-more__open">Show less</span></summary>
            <dl class="rr-pub-details">
              <div><dt>Publisher</dt><dd>Star Publication House</dd></div>
              <div><dt>Language</dt><dd>English</dd></div>
            </dl>
          </details>
          <div class="rr-pub-actions">
            <a class="rr-pub-btn" href="https://www.amazon.in/Sports-Astrology-Inclusive-Methodology-Analysis/dp/B0DTY7TDTY" target="_blank" rel="noopener" data-cta="book_sports_astrology">Buy on Amazon.in <span aria-hidden="true">↗</span><span class="screen-reader-text"> (opens in a new tab)</span></a>
          </div>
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
          <p class="rr-eyebrow eyebrow">03 / Vaastu Shastra</p>
          <h2 class="serif" id="rr-pub-ve-title">Vaastu Shastra for Everyone</h2>
          <p class="rr-pub-lead">The principles of Vaastu Shastra, written for every reader rather than for specialists</p>
          <p>The book introduces the foundations of Vaastu Shastra and shows how to apply them in the homes and workplaces people actually live and work in. Instead of an ideal plan, it helps readers work with their own circumstances and bring Vaastu into the spaces they already have.</p>
          <p class="rr-pub-who"><strong>Who it is for:</strong> homeowners and families, anyone choosing or planning a new home or office, and readers taking their first step before a consultation or a course.</p>
          <details class="rr-pub-more">
            <summary><span class="rr-pub-more__closed">Read more</span><span class="rr-pub-more__open">Show less</span></summary>
            <dl class="rr-pub-details">
              <div><dt>Language</dt><dd>English</dd></div>
              <div><dt>Pages</dt><dd>155</dd></div>
              <div><dt>Format</dt><dd>Paperback</dd></div>
            </dl>
          </details>
          <div class="rr-pub-actions">
            <a class="rr-pub-btn" href="https://www.amazon.in/Vaastu-Shastra-Everyone-Ravi-Raos/dp/8196245521" target="_blank" rel="noopener" data-cta="book_vaastu_everyone">Buy on Amazon.in <span aria-hidden="true">↗</span><span class="screen-reader-text"> (opens in a new tab)</span></a>
          </div>
          <p class="rr-pub-related">New to the subject? Begin with <a class="rr-pub-link" href="<?php echo esc_url(home_url('/about-us/about-vaastu/')); ?>">About Vaastu <span aria-hidden="true">→</span></a></p>
        </div>
        <figure class="rr-pub-cover rr-reveal rr-reveal-right">
          <img src="<?php echo esc_url($vaastu_book_image); ?>" alt="Cover of Vaastu Shastra for Everyone" width="435" height="552" loading="lazy" decoding="async">
        </figure>
      </div>
    </div>
  </section>

  <section class="ab-sec nv rr-pub-press" id="press" aria-labelledby="rr-pub-press-title">
    <div class="ab-wrap">
      <p class="rr-eyebrow rr-eyebrow--light eyebrow">04 / Press</p>
      <h2 class="serif" id="rr-pub-press-title">In the Press</h2>
      <p class="rr-pub-lead">Selected cover stories and features</p>

      <?php
      $press_features = [
          [
              'title' => 'Passion Vista',
              'image' => 'press-passion-vista.jpg',
              'alt' => 'Passion Vista magazine cover, December 2020',
              'width' => 900,
              'height' => 1162,
              'edition' => "Collector's Edition, December 2020",
              'description' => 'Cover story, featured among The Most Admired Global Indians 2020',
              'url' => get_theme_file_uri('/assets/pdf/passion-vista-pdf/passion-vista-magazine.pdf'),
              'tracking' => 'pub_press_passion_vista',
          ],
          [
              'title' => 'The CIO World',
              'image' => 'press-cio-world.jpg',
              'alt' => 'The CIO World magazine cover, March 2026',
              'width' => 840,
              'height' => 1105,
              'edition' => 'The Impact Leaders 2026',
              'description' => 'Cover story',
              'url' => get_theme_file_uri('/assets/pdf/cio-pdf/' . rawurlencode('Ravi Rao pages- CIO Journal 2026.pdf')),
              'tracking' => 'pub_press_cio_world',
          ],
      ];
      ?>
      <ul class="rr-pub-press-grid">
        <?php foreach ($press_features as $feature) : ?>
          <li>
            <a class="rr-pub-press-card rr-reveal rr-reveal-up" href="<?php echo esc_url($feature['url']); ?>" data-cta="<?php echo esc_attr($feature['tracking']); ?>">
              <span class="rr-pub-press-card__cover">
                <img src="<?php echo esc_url(get_theme_file_uri($press_images . $feature['image'])); ?>" alt="<?php echo esc_attr($feature['alt']); ?>" width="<?php echo esc_attr($feature['width']); ?>" height="<?php echo esc_attr($feature['height']); ?>" loading="lazy" decoding="async">
              </span>
              <div class="rr-pub-press-card__body">
                <h3 class="rr-pub-press-card__title"><?php echo esc_html($feature['title']); ?></h3>
                <span class="rr-pub-press-card__meta"><?php echo esc_html($feature['edition']); ?></span>
                <span class="rr-pub-press-card__excerpt"><?php echo esc_html($feature['description']); ?></span>
                <span class="rr-pub-press-card__more">Read the feature <span aria-hidden="true">→</span></span>
              </div>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>

      <p class="rr-pub-closing">For interviews and speaking invitations, write to <a class="rr-pub-link" href="mailto:<?php echo esc_attr(antispambot(RAVIRAO_THEME_CONTACT_EMAIL)); ?>"><?php echo esc_html(antispambot(RAVIRAO_THEME_CONTACT_EMAIL)); ?></a>.</p>
    </div>
  </section>

  <section class="ab-sec be rr-pub-author" id="author" aria-labelledby="rr-pub-author-title">
    <div class="ab-wrap">
      <div class="rr-pub-author__grid">
        <figure class="rr-pub-author__photo rr-reveal rr-reveal-left">
          <img src="<?php echo esc_url(get_theme_file_uri($press_images . 'author-dr-ravi-rao.jpg')); ?>" alt="Dr. Ravi Rao" width="800" height="1066" loading="lazy" decoding="async">
        </figure>
        <div class="ab-tx rr-pub-author__tx rr-reveal rr-reveal-up">
          <p class="rr-eyebrow eyebrow">05 / The Author</p>
          <h2 class="serif" id="rr-pub-author-title">Dr. Ravi Rao</h2>
          <p class="rr-pub-lead">Vaastu and Jyotish consultant with more than three decades of experience in India and internationally</p>
          <p>His books draw on that practice: two on mundane and sports astrology, and one that brings Vaastu Shastra into everyday homes and workplaces.</p>
          <p class="rr-pub-related"><a class="rr-pub-link" href="<?php echo esc_url($author_url); ?>">About Dr. Rao <span aria-hidden="true">→</span></a></p>
        </div>
      </div>
    </div>
  </section>

  <section class="rr-pub-cta" aria-labelledby="rr-pub-cta-title">
    <div class="ab-wrap">
      <h2 class="serif" id="rr-pub-cta-title">Continue with Dr. Rao</h2>
      <p class="rr-pub-cta__text">Read the Journal, or plan your own space with a consultation</p>
      <div class="rr-pub-actions rr-pub-cta__actions">
        <a class="rr-pub-btn rr-pub-btn--light" href="<?php echo esc_url(home_url('/#business-enquiry')); ?>" data-cta="pub_cta_consultation">Request a Consultation</a>
        <a class="rr-pub-btn rr-pub-btn--outline" href="<?php echo esc_url(home_url('/journal/')); ?>" data-cta="pub_cta_journal">Read the Journal</a>
      </div>
    </div>
  </section>

  <script type="application/ld+json"><?php
  echo wp_json_encode(
      $publication_schema,
      JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
  );
  ?></script>
</div>
<?php get_footer(null, ['show_consultation' => false]); ?>
