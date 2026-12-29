<?php
if (!defined('ABSPATH')) {
    exit;
}

$education_overview_url = $args['education_overview_url'];
$assets_url = get_template_directory_uri() . '/assets/images/jyotisha/';
$course_tags = '?utm_source=ravirao.com&utm_medium=referral&utm_campaign=jyotish_courses';
$course_url = 'https://onlineastrologyclasses.com/' . $course_tags;
$programmes = [
    [
        'title' => 'Predictive Astrologer',
        'description' => 'Study the fundamental principles of Jyotisha as part of a broader understanding of astrological knowledge and its applications.',
        'image' => 'course-1.webp',
        'alt' => 'A baby gazes up at the rising constellation of Sagittarius, the symbol of the Ascendant',
        'lessons' => '13 Video Lessons',
        'curriculum' => [
            '27 Nakshatras',
            'Characteristics of the Rashis',
            'Planetary significations',
            'Ascendants and ruling planets',
            'Numerology',
            'Horary Astrology',
            'Magical Astrology',
        ],
    ],
    [
        'title' => 'Professional Astrologer',
        'description' => 'Explore the astronomical foundations of Jyotisha and develop your understanding of classical horoscope judgement.',
        'image' => 'course-2.webp',
        'alt' => 'A young man reaches toward the Moon and the planets arching across the night sky',
        'lessons' => '11 Video Lessons',
        'curriculum' => [
            'Khagola Shastra',
            'History and chronology',
            'Structure of the solar system',
            'The twelve Bhavas',
            'Horoscope judgement',
            'Marriage Matching',
            'Longevity (Ayurdaya)',
            'Balarishta',
        ],
    ],
    [
        'title' => 'Master of Astrology',
        'description' => 'Deepen your knowledge of Jyotisha through the study of principles, calculations and advanced techniques.',
        'image' => 'course-3.webp',
        'alt' => 'A man looks up at a cosmic clock whose face is a spiral galaxy, with an hourglass beside him',
        'lessons' => '16 Video Lessons',
        'curriculum' => [
            'Panchanga',
            'Muhurta (Electional Astrology)',
            'Indo-Western foundations',
            'Horoscope construction',
            'Planetary positions',
            'Vimshottari Dasha',
            'Shadbala',
            'Mundane Astrology',
            'Tajika system',
        ],
    ],
    [
        'title' => 'Guru of Astrology',
        'description' => 'Explore advanced systems of Jyotisha, from planetary transits to the specialised principles of Jaimini Astrology.',
        'image' => 'course-4.webp',
        'alt' => 'An elderly sage sits in the lotus pose before a golden Jupiter halo and blesses the viewer',
        'lessons' => '11 Video Lessons',
        'curriculum' => [
            'Planetary transits (Gochar)',
            'Kakshya concept',
            'Divisional charts (Vargas)',
            'Ashtakavarga',
            'Medical Astrology',
            'Jaimini Astrology',
            'Chara Dasha',
            'Jaimini Yogas',
        ],
    ],
];

$journal_query = [
    'post_type' => 'journal',
    'post_status' => 'publish',
    'posts_per_page' => 3,
    'orderby' => 'date',
    'order' => 'DESC',
    'tax_query' => [
        'relation' => 'AND',
        [
            'taxonomy' => 'journal_type',
            'field' => 'slug',
            'terms' => 'article',
        ],
        [
            'taxonomy' => 'journal_topic',
            'field' => 'slug',
            'terms' => 'jyotish',
        ],
    ],
];
$jyotisha_articles = get_posts($journal_query);
$featured_article = $jyotisha_articles ? array_shift($jyotisha_articles) : null;
$latest_articles = get_posts([
    'post_type' => 'journal',
    'post_status' => 'publish',
    'posts_per_page' => 2,
    'orderby' => 'date',
    'order' => 'DESC',
    'tax_query' => [
        [
            'taxonomy' => 'journal_type',
            'field' => 'slug',
            'terms' => 'article',
        ],
    ],
    'post__not_in' => $featured_article ? [$featured_article->ID] : [],
]);
$latest_article_fallbacks = [
    [
        'day' => '27',
        'date' => 'Nov 2026',
        'datetime' => '2026-11-27T14:48:16+05:30',
        'topic' => 'Vaastu',
        'title' => 'Bhoomi Poojan in Vaastu Shastra: From Soil to Soul',
        'excerpt' => 'Long before blueprints were drafted or cement was poured, ancient Indian builders began every project the same way: by pausing. They walked the land. They sat on it.',
        'url' => home_url('/journal/bhoomi-poojan-in-vastu-shastra-from-soil-to-soul/'),
    ],
    [
        'day' => '27',
        'date' => 'Nov 2026',
        'datetime' => '2026-11-27T14:48:16+05:30',
        'topic' => 'Temple Vaastu · Vaastu',
        'title' => 'Prana Pratishtha: How a Temple Is Brought to Life',
        'excerpt' => 'A Hindu temple is not merely a magnificent architectural structure. It is a sacred space where the divine becomes accessible through worship, devotion and spiritual practice.',
        'url' => home_url('/journal/prana-pratishtha-temple-consecration/'),
    ],
];
?>
<div class="rr-education-page rr-education-page--jyotish rr-jyotisha">
  <section class="rr-hero rr-hero--full jyotisha-hero" aria-labelledby="jyotisha-hero-title">
    <?php get_template_part('template-parts/education/jyotisha-hero-art'); ?>
    <div class="jyotisha-hero__inner">
      <div class="jyotisha-hero__copy">
        <p class="jyotisha-hero__crumbs"><a href="<?php echo esc_url($education_overview_url); ?>">Education</a> / Vedic Astrology</p>
        <p class="rr-eyebrow rr-eyebrow--light jyotisha-hero__eyebrow">Jyotisha &middot; Vedic Astrology Education</p>
        <h1 class="rr-hero__title jyotisha-hero__title" id="jyotisha-hero-title">The Ancient Wisdom of <em>Jyotisha</em></h1>
        <p class="rr-hero__lead jyotisha-hero__sub">Study Classical Vedic Astrology Online</p>
        <p class="rr-hero__supporting-copy jyotisha-hero__lead">Four progressive levels of learning &mdash; from authentic foundations to professional horoscope interpretation, predictive techniques and advanced specialisation.</p>
        <ul class="jyotisha-hero__tags" aria-label="Course features">
          <li>AI-Powered</li>
          <li>Multilingual</li>
          <li>Online Learning</li>
        </ul>
        <a class="jyotisha-hero__cta" href="<?php echo esc_url($course_url); ?>" target="_blank" rel="noopener noreferrer" data-cta="jyotisha_hero_primary">Explore Courses <span aria-hidden="true">&rarr;</span></a>
      </div>
    </div>
  </section>

  <section class="rr-jyotisha__section rr-jyotisha__teacher" aria-labelledby="rr-jyotisha-teacher-title">
    <div class="rr-education-container rr-jyotisha__teacher-layout">
      <header class="rr-jyotisha__teacher-head">
        <p class="rr-eyebrow rr-eyebrow--light rr-jyotisha__eyebrow">Rooted in Tradition</p>
        <h2 id="rr-jyotisha-teacher-title">Dr. Ravi Rao &mdash; A Legacy of Knowledge and Teaching</h2>
      </header>
      <figure class="rr-jyotisha__teacher-photo">
        <img src="<?php echo esc_url($assets_url . 'dr-ravi-rao.webp'); ?>" width="683" height="854" alt="Dr. Ravi Rao" loading="lazy">
      </figure>
      <div class="rr-jyotisha__glass-card rr-jyotisha__teacher-panel">
        <p>Dr. Ravi Rao is a Vedic astrologer, Astro-Vaastu consultant, author, educator and founder of the Astro-Vaastu Research Centre.</p>
        <div class="rr-jyotisha__teacher-more">
          <p>Trained by his Guruji, Shri Sachitananda Murthy, and guided by his grandfather, Shri K. Narasimham, Dr. Ravi Rao carries forward the traditional knowledge of Jyotisha, combining classical teachings with extensive research and practical experience.</p>
          <p>His educational programmes reflect the depth and diversity of the Jyotisha tradition, encompassing its fundamental principles, classical predictive systems and specialised branches.</p>
          <p>Through his teaching, Dr. Ravi Rao continues the transmission of traditional knowledge to a new generation of students and practising astrologers, preserving the authenticity of Jyotisha while embracing the possibilities of modern education.</p>
        </div>
        <button class="rr-jyotisha__teacher-readmore" type="button" aria-expanded="false" hidden>Read more &darr;</button>
        <a class="rr-education-button rr-jyotisha__teacher-cta" href="<?php echo esc_url(home_url('/about-us/about-dr-ravi-rao/')); ?>" data-cta="teacher_about">Read About Dr. Ravi Rao</a>
      </div>
    </div>
  </section>

  <section class="rr-jyotisha__section rr-jyotisha__study" aria-labelledby="rr-jyotisha-study-title">
    <span class="rr-jyotisha__study-moon" aria-hidden="true"><img src="<?php echo esc_url($assets_url . 'study-moon.webp'); ?>" width="720" height="815" alt=""></span>
    <div class="rr-education-container rr-jyotisha__study-content">
      <p class="rr-eyebrow rr-eyebrow--light rr-jyotisha__eyebrow">What the Study Covers</p>
      <h2 id="rr-jyotisha-study-title">The Knowledge and Practice of Jyotisha</h2>
      <p class="rr-jyotisha__section-lead">Our <a href="<?php echo esc_url($education_overview_url); ?>" data-cta="covers_education">educational programmes</a> encompass the fundamental principles, classical predictive systems and specialised branches of Jyotisha, offering a comprehensive approach to the study and practical application of Vedic astrology.</p>
      <div class="rr-jyotisha__study-grid">
        <article class="rr-jyotisha__glass-card rr-jyotisha__study-card">
          <h3>Foundations of Jyotisha</h3>
          <p>Study the astronomical foundations of Vedic astrology, Khagola Shastra, the nature and significance of Grahas, Rashis, Nakshatras and Bhavas, and the classical principles of horoscope construction and interpretation.</p>
        </article>
        <article class="rr-jyotisha__glass-card rr-jyotisha__study-card">
          <h3>Predictive Systems and Timing</h3>
          <p>Explore traditional methods of astrological prediction, including Vimshottari Dasha, planetary transits (Gochar), the Kakshya concept, Shadbala, Ashtakavarga, divisional charts, Jaimini Astrology and the Tajika system.</p>
        </article>
        <article class="rr-jyotisha__glass-card rr-jyotisha__study-card">
          <h3>Specialised Branches of Astrology</h3>
          <p>Discover the diverse branches and applications of astrological knowledge, including Panchanga, Muhurta, Horary Astrology (Prashna), Mundane Astrology, Medical Astrology, Magical Astrology, Numerology, Marriage Matching and traditional methods of determining longevity (Ayurdaya), including the study of Balarishta.</p>
        </article>
      </div>
    </div>
  </section>

  <section class="rr-jyotisha__section rr-jyotisha__video-section" id="video" aria-labelledby="rr-jyotisha-video-title">
    <div class="rr-education-container rr-jyotisha__video-layout">
      <p class="rr-eyebrow rr-eyebrow--light rr-jyotisha__eyebrow">Video Presentation</p>
      <h2 id="rr-jyotisha-video-title">The Ancient Science of Jyotisha</h2>
      <p class="rr-jyotisha__section-lead">A short introduction to the programmes of Dr. Ravi Rao: the four levels of learning, what you will study and how the online format works.</p>
      <div class="rr-jyotisha__video-frame">
        <img class="rr-jyotisha__video-lotus" src="<?php echo esc_url($assets_url . 'lotus-ornament.webp'); ?>" alt="" aria-hidden="true" loading="lazy">
        <span class="rr-jyotisha__frame-corner rr-jyotisha__frame-corner--top-left" aria-hidden="true"></span>
        <span class="rr-jyotisha__frame-corner rr-jyotisha__frame-corner--top-right" aria-hidden="true"></span>
        <span class="rr-jyotisha__frame-corner rr-jyotisha__frame-corner--bottom-left" aria-hidden="true"></span>
        <span class="rr-jyotisha__frame-corner rr-jyotisha__frame-corner--bottom-right" aria-hidden="true"></span>
        <span class="rr-jyotisha__frame-divider" aria-hidden="true"></span>
        <div class="rr-jyotisha__video-player">
          <video controls playsinline preload="none" width="1920" height="1080" poster="<?php echo esc_url($assets_url . 'jyotisha-presentation-poster.webp'); ?>">
            <source src="<?php echo esc_url($assets_url . 'jyotisha-presentation.mp4'); ?>" type="video/mp4">
            <a href="<?php echo esc_url($assets_url . 'jyotisha-presentation.mp4'); ?>">Download the video presentation (MP4)</a>
          </video>
          <button class="rr-jyotisha__video-play" type="button" aria-label="Play video: The Ancient Science of Jyotisha" hidden>
            <span class="rr-jyotisha__video-play-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M7 4.5v15l13-7.5z"></path></svg></span>
          </button>
          <p class="rr-jyotisha__video-status" role="status" hidden>Playback did not start. Use the video controls to try again.</p>
        </div>
      </div>
      <p class="rr-jyotisha__video-meta"><span>Video presentation</span><span>1 min 3 sec</span><span>Presented by Dr. Ravi Rao</span></p>
    </div>
  </section>

  <section class="rr-jyotisha__section rr-jyotisha__programmes" id="courses" aria-labelledby="rr-jyotisha-programmes-title">
    <div class="rr-education-container">
      <div class="rr-jyotisha__section-heading">
        <p class="rr-eyebrow rr-eyebrow--light rr-jyotisha__eyebrow">Educational Programmes</p>
        <h2 id="rr-jyotisha-programmes-title">Four Programmes. One Tradition of Knowledge.</h2>
        <p>Explore four comprehensive six-month online programmes encompassing the fundamental principles, classical predictive systems and specialised branches of Vedic astrology.</p>
      </div>
      <div class="rr-jyotisha__stats" aria-label="Programme overview">
        <div class="rr-jyotisha__stat"><strong>4</strong><span>Programmes</span></div>
        <div class="rr-jyotisha__stat"><strong>51</strong><span>Video Lessons</span></div>
        <div class="rr-jyotisha__stat"><strong>6</strong><span>Months per Course</span></div>
        <div class="rr-jyotisha__stat"><strong>100%</strong><span>Online Learning</span></div>
      </div>
      <div class="rr-jyotisha__programme-grid">
        <?php foreach ($programmes as $index => $programme) : ?>
          <article class="rr-jyotisha__glass-card rr-jyotisha__programme-card">
            <img class="rr-jyotisha__programme-image" src="<?php echo esc_url($assets_url . $programme['image']); ?>" width="1200" height="675" alt="<?php echo esc_attr($programme['alt']); ?>" loading="lazy">
            <div class="rr-jyotisha__programme-copy">
              <span class="rr-jyotisha__programme-number"><?php echo esc_html(sprintf('%02d', $index + 1)); ?></span>
              <h3><?php echo esc_html($programme['title']); ?></h3>
              <p><?php echo esc_html($programme['description']); ?></p>
              <p class="rr-jyotisha__included-title">Included</p>
              <ul class="rr-jyotisha__included-list">
                <?php foreach ($programme['curriculum'] as $item) : ?>
                  <li><?php echo esc_html($item); ?></li>
                <?php endforeach; ?>
              </ul>
              <div class="rr-jyotisha__programme-tags"><span>6 Months</span><span>Online</span><span><?php echo esc_html($programme['lessons']); ?></span></div>
              <a class="rr-education-button rr-education-button--outline rr-jyotisha__programme-cta" href="<?php echo esc_url('https://onlineastrologyclasses.com/courses/' . sanitize_title($programme['title']) . '/' . $course_tags); ?>" target="_blank" rel="noopener noreferrer" data-cta="course_<?php echo esc_attr(str_replace('-', '_', sanitize_title($programme['title']))); ?>">Explore Course</a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="rr-jyotisha__section rr-jyotisha__approach" aria-labelledby="rr-jyotisha-approach-title">
    <div class="rr-education-container">
      <div class="rr-jyotisha__approach-layout">
        <div class="rr-jyotisha__section-heading">
          <p class="rr-eyebrow rr-eyebrow--light rr-jyotisha__eyebrow">Our Educational Approach</p>
          <h2 id="rr-jyotisha-approach-title">Ancient Knowledge. Modern Learning.</h2>
          <p>Our educational platform brings the traditional knowledge of Jyotisha into a contemporary learning environment, combining classical astrological education with modern technology and making the study of Vedic astrology accessible to students worldwide.</p>
        </div>
        <figure class="rr-jyotisha__arch" aria-hidden="true">
          <div class="rr-jyotisha__arch-head">
            <img src="<?php echo esc_url($assets_url . 'arch-top.webp'); ?>" width="702" height="520" alt="">
            <img class="rr-jyotisha__arch-sun-moon" src="<?php echo esc_url($assets_url . 'arch-sun-moon.webp'); ?>" width="760" height="817" alt="">
          </div>
          <div class="rr-jyotisha__arch-mid"><img src="<?php echo esc_url($assets_url . 'arch-mid.webp'); ?>" width="702" height="12" alt=""></div>
          <img class="rr-jyotisha__arch-base" src="<?php echo esc_url($assets_url . 'arch-base.webp'); ?>" width="702" height="119" alt="">
        </figure>
        <div class="rr-jyotisha__approach-grid">
          <article class="rr-jyotisha__glass-card rr-jyotisha__approach-card"><h3>Structured Education</h3><p>Comprehensive six-month programmes covering the fundamental principles, predictive systems and specialised branches of Jyotisha.</p></article>
          <article class="rr-jyotisha__glass-card rr-jyotisha__approach-card"><h3>Flexible Online Learning</h3><p>Study at your own pace with recorded video lessons and structured educational materials, accessible from anywhere in the world.</p></article>
          <article class="rr-jyotisha__glass-card rr-jyotisha__approach-card"><h3>Multilingual Learning</h3><p>Explore the knowledge of Jyotisha through a multilingual educational environment designed for an international community of students.</p></article>
          <article class="rr-jyotisha__glass-card rr-jyotisha__approach-card"><h3>AI-Powered Education</h3><p>Experience a modern learning environment enhanced by artificial intelligence, bringing new educational possibilities to the study of traditional knowledge.</p></article>
          <article class="rr-jyotisha__glass-card rr-jyotisha__approach-card"><h3>Mentorship &amp; Community</h3><p>Continue your educational journey with mentor support and a dedicated community of students and practitioners of Vedic astrology.</p></article>
          <article class="rr-jyotisha__glass-card rr-jyotisha__approach-card"><h3>Certification &amp; Diploma Opportunities</h3><p>Explore certification and diploma opportunities through Jyotish Yoga Shastra University, subject to the requirements of the respective educational programmes.</p></article>
        </div>
      </div>
    </div>
  </section>

  <section class="rr-jyotisha__section rr-jyotisha__journal" aria-labelledby="rr-jyotisha-journal-title">
    <div class="rr-education-container">
      <div class="rr-jyotisha__journal-heading">
        <div>
          <p class="rr-eyebrow rr-eyebrow--light rr-jyotisha__eyebrow">From the Journal</p>
          <h2 id="rr-jyotisha-journal-title">Articles on Jyotisha</h2>
        </div>
        <a class="rr-jyotisha__text-link" href="<?php echo esc_url(home_url('/journal/?j_type=article&j_topic=jyotish')); ?>" data-cta="journal_all">See all Jyotisha articles <span aria-hidden="true">&rarr;</span></a>
      </div>
      <div class="rr-jyotisha__journal-frame">
        <img class="rr-jyotisha__journal-lotus" src="<?php echo esc_url($assets_url . 'lotus-ornament.webp'); ?>" alt="" aria-hidden="true" loading="lazy">
        <span class="rr-jyotisha__frame-corner rr-jyotisha__frame-corner--top-left" aria-hidden="true"></span>
        <span class="rr-jyotisha__frame-corner rr-jyotisha__frame-corner--top-right" aria-hidden="true"></span>
        <span class="rr-jyotisha__frame-corner rr-jyotisha__frame-corner--bottom-left" aria-hidden="true"></span>
        <span class="rr-jyotisha__frame-corner rr-jyotisha__frame-corner--bottom-right" aria-hidden="true"></span>
        <span class="rr-jyotisha__frame-divider" aria-hidden="true"></span>
        <div class="rr-jyotisha__journal-grid">
          <?php if ($featured_article) :
              $featured_image = get_the_post_thumbnail($featured_article, 'large', ['loading' => 'lazy']);
              $featured_topics = get_the_terms($featured_article->ID, 'journal_topic');
              $featured_topic = is_array($featured_topics) && $featured_topics ? $featured_topics[0]->name : 'Jyotish';
          ?>
            <article class="rr-jyotisha__glass-card rr-jyotisha__article-card rr-jyotisha__article-card--featured">
              <a class="rr-jyotisha__article-cover" href="<?php echo esc_url(get_permalink($featured_article)); ?>" tabindex="-1" aria-hidden="true">
                <?php if ($featured_image) : ?>
                  <?php echo wp_kses_post($featured_image); ?>
                <?php else : ?>
                  <img src="<?php echo esc_url($assets_url . 'journal-sky.webp'); ?>" alt="" loading="lazy">
                <?php endif; ?>
              </a>
              <div class="rr-jyotisha__article-copy">
                <p class="rr-jyotisha__article-meta"><span>Article</span><span><?php echo esc_html($featured_topic); ?></span><time datetime="<?php echo esc_attr(get_the_date(DATE_W3C, $featured_article)); ?>"><?php echo esc_html(get_the_date('F j, Y', $featured_article)); ?></time></p>
                <h3><a href="<?php echo esc_url(get_permalink($featured_article)); ?>"><?php echo esc_html(get_the_title($featured_article)); ?></a></h3>
                <p><?php echo esc_html(get_the_excerpt($featured_article)); ?></p>
                <a class="rr-education-button rr-education-button--outline" href="<?php echo esc_url(get_permalink($featured_article)); ?>" data-cta="journal_read">Read the article <span aria-hidden="true">&rarr;</span></a>
              </div>
            </article>
          <?php else : ?>
            <article class="rr-jyotisha__glass-card rr-jyotisha__article-card rr-jyotisha__article-card--featured">
              <a class="rr-jyotisha__article-cover" href="<?php echo esc_url(home_url('/journal/jyotish-light-in-the-darkness/')); ?>" tabindex="-1" aria-hidden="true">
                <img src="<?php echo esc_url($assets_url . 'journal-sky.webp'); ?>" width="1672" height="941" alt="" loading="lazy">
              </a>
              <div class="rr-jyotisha__article-copy">
                <p class="rr-jyotisha__article-meta"><span>Article</span><span>Jyotish</span><time datetime="2026-11-27">November 27, 2026</time></p>
                <h3><a href="<?php echo esc_url(home_url('/journal/jyotish-light-in-the-darkness/')); ?>">Jyotish: Light in the Darkness</a></h3>
                <p>Our science has a Western name: astrology. In India, however, we call it something else: Jyotish. At the root of this word lies jyoti (Sanskrit: ज्योति) &lsquo;light&rsquo;. This one word holds the whole meaning of what I do.</p>
                <p>You need light when you are in darkness. That is the traditional meaning of our science, and it has lost none of its relevance. In this article, I want to explain why Jyotish is light, what place it holds in the history of knowledge, and why it is returning to people&rsquo;s lives today.</p>
                <a class="rr-education-button rr-education-button--outline" href="<?php echo esc_url(home_url('/journal/jyotish-light-in-the-darkness/')); ?>" data-cta="journal_read">Read the article <span aria-hidden="true">&rarr;</span></a>
              </div>
            </article>
          <?php endif; ?>
          <aside class="rr-jyotisha__latest">
            <p class="rr-jyotisha__latest-heading">Latest articles</p>
            <?php if ($latest_articles) : ?>
              <?php foreach ($latest_articles as $index => $article) :
                  $article_topics = get_the_terms($article->ID, 'journal_topic');
                  $article_topic = is_array($article_topics) && $article_topics ? $article_topics[0]->name : '';
              ?>
                <a class="rr-jyotisha__latest-row" href="<?php echo esc_url(get_permalink($article)); ?>" data-cta="journal_latest_<?php echo esc_attr($index + 1); ?>">
                  <time class="rr-jyotisha__latest-date" datetime="<?php echo esc_attr(get_the_date(DATE_W3C, $article)); ?>"><strong><?php echo esc_html(get_the_date('j', $article)); ?></strong><?php echo esc_html(get_the_date('M Y', $article)); ?></time>
                  <span class="rr-jyotisha__latest-copy">
                    <span class="rr-jyotisha__article-meta"><span>Article</span><?php if ($article_topic) : ?><span><?php echo esc_html($article_topic); ?></span><?php endif; ?></span>
                    <strong><?php echo esc_html(get_the_title($article)); ?></strong>
                    <span><?php echo esc_html(wp_trim_words(get_the_excerpt($article), 24, '...')); ?></span>
                  </span>
                  <span class="rr-jyotisha__latest-arrow" aria-hidden="true">&rarr;</span>
                </a>
              <?php endforeach; ?>
            <?php else : ?>
              <?php foreach ($latest_article_fallbacks as $index => $article) : ?>
                <a class="rr-jyotisha__latest-row" href="<?php echo esc_url($article['url']); ?>" data-cta="journal_latest_<?php echo esc_attr($index + 1); ?>">
                  <time class="rr-jyotisha__latest-date" datetime="<?php echo esc_attr($article['datetime']); ?>"><strong><?php echo esc_html($article['day']); ?></strong><?php echo esc_html($article['date']); ?></time>
                  <span class="rr-jyotisha__latest-copy">
                    <span class="rr-jyotisha__article-meta"><span>Article</span><span><?php echo esc_html($article['topic']); ?></span></span>
                    <strong><?php echo esc_html($article['title']); ?></strong>
                    <span><?php echo esc_html($article['excerpt']); ?></span>
                  </span>
                  <span class="rr-jyotisha__latest-arrow" aria-hidden="true">&rarr;</span>
                </a>
              <?php endforeach; ?>
            <?php endif; ?>
            <a class="rr-jyotisha__text-link" href="<?php echo esc_url(home_url('/journal-type/article/')); ?>" data-cta="journal_all_articles">All articles <span aria-hidden="true">&rarr;</span></a>
          </aside>
        </div>
      </div>
    </div>
  </section>

  <section class="rr-jyotisha__section rr-jyotisha__guidance" id="guidance" aria-labelledby="rr-jyotisha-guidance-title">
    <div class="rr-education-container rr-jyotisha__guidance-layout">
      <div>
        <p class="rr-eyebrow rr-eyebrow--light rr-jyotisha__eyebrow">Your Educational Journey</p>
        <h2 id="rr-jyotisha-guidance-title">Find Your Path in Jyotisha</h2>
        <p class="rr-jyotisha__section-lead">Whether you are taking your first steps into Vedic astrology, expanding your existing knowledge or pursuing advanced professional studies, our educational programmes offer different opportunities to explore the depth of Jyotisha.</p>
        <p class="rr-jyotisha__guidance-prompt">Tell us about your current knowledge, areas of interest and educational goals.</p>
      </div>
      <div class="rr-jyotisha__guidance-panel">
        <a class="rr-education-button" href="<?php echo esc_url('https://onlineastrologyclasses.com/contact-us/' . $course_tags); ?>" target="_blank" rel="noopener noreferrer" data-cta="course_guidance">Get Course Guidance</a>
      </div>
    </div>
  </section>

  <section class="rr-jyotisha__section rr-jyotisha__final" aria-labelledby="rr-jyotisha-final-title">
    <img class="rr-jyotisha__star rr-jyotisha__star--one" src="<?php echo esc_url($assets_url . 'star-1.webp'); ?>" width="321" height="321" alt="" aria-hidden="true" loading="lazy">
    <img class="rr-jyotisha__star rr-jyotisha__star--two" src="<?php echo esc_url($assets_url . 'star-2.webp'); ?>" width="321" height="321" alt="" aria-hidden="true" loading="lazy">
    <img class="rr-jyotisha__star rr-jyotisha__star--three" src="<?php echo esc_url($assets_url . 'star-3.webp'); ?>" width="321" height="321" alt="" aria-hidden="true" loading="lazy">
    <div class="rr-education-container rr-jyotisha__final-content">
      <p class="rr-eyebrow rr-eyebrow--light rr-jyotisha__eyebrow">Online Astrology Classes</p>
      <h2 id="rr-jyotisha-final-title">Discover the Depth of Jyotisha</h2>
      <p>Embark on a journey into the classical knowledge of Vedic astrology. Explore its fundamental principles, traditional predictive systems and specialised branches through the educational programmes of Dr. Ravi Rao.</p>
      <p>Visit our dedicated online learning platform to discover the complete curriculum, certification opportunities and enrolment details.</p>
      <div class="rr-jyotisha__final-actions">
        <a class="rr-education-button" href="<?php echo esc_url($course_url); ?>" target="_blank" rel="noopener noreferrer" data-cta="final_explore">Explore Courses</a>
        <a class="rr-jyotisha__text-link" href="<?php echo esc_url(home_url('/education/workshops-seminars/')); ?>" data-cta="final_workshops">Workshops &amp; Seminars</a>
      </div>
    </div>
  </section>
</div>
