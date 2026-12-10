<?php
/*
Template Name: Commercial Vaastu
Template Post Type: page
*/
if (!defined('ABSPATH')) {
  exit;
}

/*
 * Optional page custom fields:
 *   residential_vaastu_video             YouTube URL or direct .mp4/.webm URL
 *   residential_vaastu_video_title       Video title shown below the player
 *   residential_vaastu_video_description Short description beside the video heading
 */
$rr_rv_page_id = get_queried_object_id();
$rr_rv_video_url = trim((string) get_post_meta($rr_rv_page_id, 'residential_vaastu_video', true));
$rr_rv_video_title = trim((string) get_post_meta($rr_rv_page_id, 'residential_vaastu_video_title', true));
$rr_rv_video_description = trim((string) get_post_meta($rr_rv_page_id, 'residential_vaastu_video_description', true));
if ($rr_rv_video_url === '') {
  $rr_rv_video_url = 'https://youtu.be/KdKxlitTMsU';
}
if ($rr_rv_video_title === '') {
  $rr_rv_video_title = 'Dr. Ravi Rao on Vaastu';
}
$rr_rv_youtube_id = '';
if (preg_match('~(?:youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $rr_rv_video_url, $rr_rv_match)) {
  $rr_rv_youtube_id = $rr_rv_match[1];
}
$rr_rv_is_video_file = (bool) preg_match('~\.(mp4|webm)(\?.*)?$~i', $rr_rv_video_url);
$rr_commercial_image = static function ($file) {
  return get_theme_file_uri('/assets/images/commercial-vaastu/' . $file);
};

get_header();
?>
<div class="residential-vaastu rr-vaastu-template rr-vaastu-template--commercial commercial-vaastu-page">
  <section class="rr-hero rr-hero--full residential-vaastu__hero" aria-labelledby="commercial-vaastu-title">
    <div class="residential-vaastu__container residential-vaastu__hero-layout">
      <div class="residential-vaastu__hero-copy">
        <nav class="residential-vaastu__breadcrumb" aria-label="<?php esc_attr_e('Breadcrumb', 'ravirao-theme'); ?>">
          <a href="<?php echo esc_url(home_url('/services/')); ?>">Services</a>
          <span aria-hidden="true">/</span>
          <span aria-current="page">Commercial Vaastu</span>
        </nav>
        <p class="rr-eyebrow rr-eyebrow--light residential-vaastu__eyebrow">Specialized Vaastu Consultation / Commercial</p>
        <h1 class="rr-hero__title residential-vaastu__hero-title" id="commercial-vaastu-title">Commercial <em>Vaastu</em></h1>
        <p class="rr-hero__lead residential-vaastu__lead">Creating the Foundation for Prosperity, Stability &amp; Success</p>
        <p class="rr-hero__supporting-copy residential-vaastu__text residential-vaastu__text--hero">According to the principles of Vaastu Shastra, the design, orientation, and spatial arrangement of a commercial property play a vital role in its prosperity, stability, and long-term success.</p>
        <p class="rr-hero__supporting-copy residential-vaastu__text residential-vaastu__text--hero">Dr. Ravi Rao provides expert Commercial Vaastu consultation for hotels, shopping malls, office complexes, commercial townships, and large-scale real estate developments. His guidance helps developers, investors, and property owners establish a strong foundation for successful commercial ventures.</p>
        <a class="residential-vaastu__button residential-vaastu__button--large" href="#business-enquiry">Request a Consultation <span aria-hidden="true">→</span></a>
      </div>
      <div class="residential-vaastu__compass" role="img" aria-label="<?php esc_attr_e('Vaastu compass showing the cardinal directions', 'ravirao-theme'); ?>">
        <div class="residential-vaastu__compass-disc"></div>
        <div class="residential-vaastu__compass-photo"></div>
        <svg class="residential-vaastu__compass-svg" viewBox="0 0 500 500" aria-hidden="true" focusable="false">
          <defs>
            <linearGradient id="residential-vaastu-compass-sweep" gradientUnits="userSpaceOnUse" x1="250" y1="0" x2="150" y2="0">
              <stop offset="0" stop-color="#C93A2B" stop-opacity=".55" />
              <stop offset="1" stop-color="#C93A2B" stop-opacity="0" />
            </linearGradient>
          </defs>
          <g fill="none" stroke="#fff">
            <circle cx="250" cy="250" r="244" stroke-opacity=".6" />
            <circle cx="250" cy="250" r="224" stroke-opacity=".3" />
            <circle cx="250" cy="250" r="180" stroke-width="1.6" stroke-opacity=".9" />
          </g>
          <g class="residential-vaastu__compass-ticks">
            <path d="M250 26V6M272.7 19.1L273.9 7.2M295.3 22.5L297.6 10.7M317.3 28L320.8 16.5M335.7 43.1L343.4 24.6M359.4 45.4L365 34.8M378.9 57.1L385.6 47.1M397.2 70.7L404.8 61.4M408.4 91.6L422.5 77.5M429.3 102.8L438.6 95.2M442.9 121.1L452.9 114.4M454.6 140.6L465.2 135M456.9 164.3L475.4 156.6M472 182.7L483.5 179.2M477.5 204.7L489.3 202.4M480.9 227.3L492.8 226.1M474 250H494M480.9 272.7L492.8 273.9M477.5 295.3L489.3 297.6M472 317.3L483.5 320.8M456.9 335.7L475.4 343.4M454.6 359.4L465.2 365M442.9 378.9L452.9 385.6M429.3 397.2L438.6 404.8M408.4 408.4L422.5 422.5M397.2 429.3L404.8 438.6M378.9 442.9L385.6 452.9M359.4 454.6L365 465.2M335.7 456.9L343.4 475.4M317.3 472L320.8 483.5M295.3 477.5L297.6 489.3M272.7 480.9L273.9 492.8M250 474V494M227.3 480.9L226.1 492.8M204.7 477.5L202.4 489.3M182.7 472L179.2 483.5M164.3 456.9L156.6 475.4M140.6 454.6L135 465.2M121.1 442.9L114.4 452.9M102.8 429.3L95.2 438.6M91.6 408.4L77.5 422.5M70.7 397.2L61.4 404.8M57.1 378.9L47.1 385.6M45.4 359.4L34.8 365M43.1 335.7L24.6 343.4M28 317.3L16.5 320.8M22.5 295.3L10.7 297.6M19.1 272.7L7.2 273.9M26 250H6M19.1 227.3L7.2 226.1M22.5 204.7L10.7 202.4M28 182.7L16.5 179.2M43.1 164.3L24.6 156.6M45.4 140.6L34.8 135M57.1 121.1L47.1 114.4M70.7 102.8L61.4 95.2M91.6 91.6L77.5 77.5M102.8 70.7L95.2 61.4M121.1 57.1L114.4 47.1M140.6 45.4L135 34.8M164.3 43.1L156.6 24.6M182.7 28L179.2 16.5M204.7 22.5L202.4 10.7M227.3 19.1L226.1 7.2" fill="none" stroke="#fff" stroke-opacity=".6" />
          </g>
          <circle class="residential-vaastu__compass-dots" cx="250" cy="250" r="212" fill="none" stroke="#fff" stroke-opacity=".5" stroke-dasharray="2 9" />
          <circle class="residential-vaastu__compass-pulse" cx="250" cy="250" r="180" fill="none" stroke="#fff" stroke-width="1.5" />
          <path d="M250 68V30M319.6 81.9L334.2 46.7M378.7 121.3L405.6 94.4M418.1 180.4L453.3 165.8M432 250H470M418.1 319.6L453.3 334.2M378.7 378.7L405.6 405.6M319.6 418.1L334.2 453.3M250 432V470M180.4 418.1L165.8 453.3M121.3 378.7L94.4 405.6M81.9 319.6L46.7 334.2M68 250H30M81.9 180.4L46.7 165.8M121.3 121.3L94.4 94.4M180.4 81.9L165.8 46.7" fill="none" stroke="#fff" stroke-opacity=".4" />
          <path d="M250 2L240 24H260Z" fill="#C93A2B" />
          <g font-size="15" font-weight="700" text-anchor="middle" dominant-baseline="middle">
            <text class="residential-vaastu__compass-label residential-vaastu__compass-label--north" x="250" y="47" fill="#ff8a78">N</text>
            <text class="residential-vaastu__compass-label" x="393.5" y="106.5" fill="#fff">NE</text>
            <text class="residential-vaastu__compass-label" x="453" y="250" fill="#fff">E</text>
            <text class="residential-vaastu__compass-label" x="393.5" y="393.5" fill="#fff">SE</text>
            <text class="residential-vaastu__compass-label" x="250" y="453" fill="#fff">S</text>
            <text class="residential-vaastu__compass-label" x="106.5" y="393.5" fill="#fff">SW</text>
            <text class="residential-vaastu__compass-label" x="47" y="250" fill="#fff">W</text>
            <text class="residential-vaastu__compass-label" x="106.5" y="106.5" fill="#fff">NW</text>
          </g>
          <g class="residential-vaastu__compass-needle">
            <path d="M250 250V100A150 150 0 0 0 153.6 135.1Z" fill="url(#residential-vaastu-compass-sweep)" />
            <path d="M250 100L258 250L250 262L242 250Z" fill="#C93A2B" />
            <path d="M250 400L258 250L250 238L242 250Z" fill="#fff" fill-opacity=".85" />
          </g>
          <g>
            <circle cx="250" cy="250" r="7" fill="#fff" />
            <circle cx="250" cy="250" r="3" fill="#C93A2B" />
          </g>
        </svg>
      </div>
    </div>
  </section>

  <section class="residential-vaastu__highlights" aria-label="<?php esc_attr_e('Commercial consultation focus', 'ravirao-theme'); ?>">
    <div class="residential-vaastu__container residential-vaastu__highlight-grid">
      <div class="residential-vaastu__highlight">
        <svg class="residential-vaastu__icon residential-vaastu__icon--small" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 21V4h12v17M16 10h4v11M8 8h4M8 12h4M8 16h4"/></svg>
        <div><b>Hotels, Malls &amp; Offices</b><span>Consultation for hotels, shopping malls, office complexes and large-scale developments</span></div>
      </div>
      <div class="residential-vaastu__highlight">
        <svg class="residential-vaastu__icon residential-vaastu__icon--small" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="9" r="5"/><path d="M8.5 13.5 7 21l5-3 5 3-1.5-7.5"/></svg>
        <div><b>30+ Years of Experience</b><span>Major commercial, hotel and architectural projects</span></div>
      </div>
      <div class="residential-vaastu__highlight">
        <svg class="residential-vaastu__icon residential-vaastu__icon--small" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.6 2.6 4 5.6 4 9s-1.4 6.4-4 9c-2.6-2.6-4-5.6-4-9s1.4-6.4 4-9z"/></svg>
        <div><b>India &amp; International</b><span>Experience in Spain, Italy, England and South Africa</span></div>
      </div>
    </div>
  </section>

  <?php
  get_template_part('template-parts/sections/trusted-brands', null, [
      'id' => 'residential-vaastu-trusted-brands',
      'title' => 'Trusted by Leading Brands',
      'tagline' => 'Organizations across industries have placed their trust in Dr. Ravi Rao’s Vaastu expertise.',
      'soft' => true,
      'section_class' => 'residential-vaastu__trust',
      'heading_class' => 'residential-vaastu__trust-heading',
      'title_class' => 'residential-vaastu__trust-title',
      'tagline_class' => 'residential-vaastu__trust-tagline',
      'track_class' => 'residential-vaastu__trust-track',
  ]);
  ?>

  <?php get_template_part('template-parts/sections/vaastu-perspective', null, [
      'eyebrow' => '01 / Traditional Vaastu. International Experience.',
      'title' => 'Vaastu Expertise for <em>Commercial Developments</em>',
      'paragraphs' => [
          'In traditional Vaastu Shastra, a commercial building is more than a physical structure. Its location, orientation, proportions, entrances, and internal arrangement influence the balance of energies within the property.',
          'A well-planned, Vaastu-compliant commercial development creates favourable conditions for financial prosperity, business stability, harmonious relationships, and long-term growth.',
          'Conversely, Vaastu imbalances may lead to financial difficulties, construction delays, legal complications, obstacles in obtaining approvals, and unexpected disruptions. Proper Vaastu planning is also traditionally associated with protection from accidents and adverse influences during construction.',
          'With more than three decades of experience, Dr. Ravi Rao has contributed his Vaastu expertise to major commercial townships, hotel developments, and architectural projects in India and internationally.',
          'His experience includes projects in Spain, Italy, England, and South Africa, where he has collaborated with award-winning architects and development teams.',
          'By combining traditional Indian Vaastu wisdom with extensive practical experience, Dr. Rao provides guidance tailored to the architectural and commercial requirements of each project.',
      ],
      'image' => $rr_commercial_image('perspective.jpg'),
      'alt' => __('Architectural model of a commercial complex with a glazed atrium', 'ravirao-theme'),
      'width' => 1100,
      'height' => 825,
      'caption' => 'HOTELS <span aria-hidden="true">/</span> MALLS <span aria-hidden="true">/</span> OFFICES',
  ]); ?>

  <section class="residential-vaastu__section residential-vaastu__video-section" id="residential-video" aria-labelledby="residential-vaastu-video-title">
    <div class="residential-vaastu__container">
      <div class="residential-vaastu__section-heading residential-vaastu__section-heading--dark">
        <div>
          <p class="rr-eyebrow rr-eyebrow--light residential-vaastu__eyebrow">02 / Video</p>
          <h2 class="residential-vaastu__title" id="residential-vaastu-video-title">Dr. Ravi Rao on Vaastu</h2>
        </div>
        <p><?php echo esc_html($rr_rv_video_description ?: 'Watch Dr. Ravi Rao discuss the principles of Vaastu Shastra and their application to contemporary architecture and spatial planning.'); ?></p>
      </div>
      <?php if ($rr_rv_youtube_id) : ?>
        <div class="residential-vaastu__video">
          <iframe src="<?php echo esc_url('https://www.youtube-nocookie.com/embed/' . $rr_rv_youtube_id); ?>" title="<?php echo esc_attr($rr_rv_video_title ?: 'Commercial Vaastu consultation'); ?>" loading="lazy" allow="accelerometer; encrypted-media; picture-in-picture" allowfullscreen></iframe>
        </div>
      <?php elseif ($rr_rv_is_video_file) : ?>
        <div class="residential-vaastu__video">
          <video src="<?php echo esc_url($rr_rv_video_url); ?>" poster="<?php echo esc_url($rr_commercial_image('hero-section-commercial.jpg')); ?>" controls playsinline preload="metadata"></video>
        </div>
      <?php else : ?>
        <div class="residential-vaastu__video residential-vaastu__video--placeholder">
          <img src="<?php echo esc_url($rr_commercial_image('hero-section-commercial.jpg')); ?>" alt="" loading="lazy" width="1800" height="1200">
          <p><?php esc_html_e('Video coming soon', 'ravirao-theme'); ?></p>
        </div>
      <?php endif; ?>
      <?php if ($rr_rv_video_title) : ?><p class="residential-vaastu__video-caption"><?php echo esc_html($rr_rv_video_title); ?></p><?php endif; ?>
    </div>
  </section>

  <section class="residential-vaastu__section residential-vaastu__section--cream" id="residential-services" aria-labelledby="residential-vaastu-scope-title">
    <div class="residential-vaastu__container">
      <div class="residential-vaastu__section-heading">
        <div>
          <p class="rr-eyebrow residential-vaastu__eyebrow">03 / Our Commercial Vaastu Services</p>
          <h2 class="residential-vaastu__title" id="residential-vaastu-scope-title">Comprehensive Guidance at Every Stage of Development</h2>
        </div>
        <p>From selecting the right land to evaluating completed buildings, Dr. Ravi Rao provides specialised Vaastu consultation throughout the development process.</p>
      </div>
      <div class="residential-vaastu__service-grid">
        <article class="residential-vaastu__service-card">
          <svg class="residential-vaastu__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"></path><circle cx="12" cy="10" r="2.6"></circle></svg>
          <h3 class="residential-vaastu__service-title">Land Selection &amp; Site Evaluation</h3>
          <p class="residential-vaastu__service-description">Assessment of land orientation, shape, slope, surrounding roads, neighbouring structures, and natural features to determine the suitability of a site according to traditional Vaastu principles.</p>
        </article>
        <article class="residential-vaastu__service-card">
          <svg class="residential-vaastu__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3h18v18H3zM9 3v8M3 11h9M15 11v10M15 16h6"></path></svg>
          <h3 class="residential-vaastu__service-title">Architectural Planning &amp; Layout</h3>
          <p class="residential-vaastu__service-description">Integration of Vaastu principles into architectural design, including building orientation, entrances, proportions, circulation, and the placement of essential functional areas.</p>
        </article>
        <article class="residential-vaastu__service-card">
          <svg class="residential-vaastu__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 21V3M6 3l12 4M6 3 3 5M18 7v6M16.5 13h3v3h-3zM3 21h18"></path></svg>
          <h3 class="residential-vaastu__service-title">Guidance During Construction</h3>
          <p class="residential-vaastu__service-description">Review of construction plans and ongoing developments to identify Vaastu deviations and recommend appropriate corrections before project completion.</p>
        </article>
        <article class="residential-vaastu__service-card">
          <svg class="residential-vaastu__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 21V7l6-3 6 3v3M3 21h7M9 11h2M9 15h1"></path><circle cx="16" cy="16" r="3.2"></circle><path d="m18.4 18.4 3 3"></path></svg>
          <h3 class="residential-vaastu__service-title">Assessment of Existing Properties</h3>
          <p class="residential-vaastu__service-description">Detailed evaluation of operational commercial buildings to identify Vaastu imbalances and recommend suitable remedies and modifications.</p>
        </article>
        <article class="residential-vaastu__service-card">
          <svg class="residential-vaastu__icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><path d="m15.5 8.5-2 5-5 2 2-5z"></path></svg>
          <h3 class="residential-vaastu__service-title">Strategic Consultation for Developers</h3>
          <p class="residential-vaastu__service-description">Comprehensive Vaastu guidance for developers, investors, architects, and project teams involved in large-scale or multi-phase commercial developments.</p>
        </article>
      </div>
    </div>
  </section>

  <section class="residential-vaastu__section residential-vaastu__spaces" id="residential-spaces" aria-labelledby="residential-vaastu-spaces-title">
    <div class="residential-vaastu__container">
      <div class="residential-vaastu__section-heading">
        <div>
          <p class="rr-eyebrow residential-vaastu__eyebrow">04 / Properties</p>
          <h2 class="residential-vaastu__title" id="residential-vaastu-spaces-title">Commercial Properties We Consult For</h2>
        </div>
      </div>
      <?php
      $rr_commercial_properties = [
          [
              'image' => $rr_commercial_image('hotels-hospitality.jpg'),
              'alt' => __('Hotel lobby with a sweeping staircase', 'ravirao-theme'),
              'title' => 'Hotels & Hospitality Projects',
              'description' => 'Vaastu consultation for hotels, resorts, and hospitality developments, supporting prosperity, guest satisfaction, and harmonious operations.',
          ],
          [
              'image' => $rr_commercial_image('shopping-malls.jpg'),
              'alt' => __('Shopping mall escalators beneath a curved glass roof', 'ravirao-theme'),
              'title' => 'Shopping Malls & Retail Complexes',
              'description' => 'Vaastu planning for shopping centres, retail environments, and commercial complexes to encourage favourable business activity and financial growth.',
          ],
          [
              'image' => $rr_commercial_image('office-buildings.jpg'),
              'alt' => __('Glass-fronted commercial building with a covered walkway', 'ravirao-theme'),
              'title' => 'Office Buildings & Business Centres',
              'description' => 'Vaastu guidance for office complexes, corporate buildings, and business centres to support organisational stability, productivity, and harmonious professional relationships.',
          ],
          [
              'image' => get_theme_file_uri('/assets/images/township-vaastu/hero-section-township.webp'),
              'alt' => __('Aerial view of a planned neighbourhood with green spaces', 'ravirao-theme'),
              'width' => 4000,
              'height' => 2250,
              'title' => 'Commercial Townships & Mixed-Use Developments',
              'description' => 'Integrated Vaastu planning for large-scale developments, considering the relationship between buildings, roads, open spaces, and functional zones.',
          ],
          [
              'image' => $rr_commercial_image('commercial-real-estate.jpg'),
              'alt' => __('Hand resting on architectural plans for a commercial building', 'ravirao-theme'),
              'title' => 'Commercial Real Estate Projects',
              'description' => 'Vaastu consultation for new developments, property acquisitions, redevelopment projects, and commercial expansions.',
          ],
      ];
      ?>
      <div class="residential-vaastu__space-grid">
        <?php foreach ($rr_commercial_properties as $property) : ?>
          <article class="residential-vaastu__space-card">
            <img src="<?php echo esc_url($property['image']); ?>" alt="<?php echo esc_attr($property['alt']); ?>" loading="lazy" width="<?php echo esc_attr($property['width'] ?? 900); ?>" height="<?php echo esc_attr($property['height'] ?? 600); ?>">
            <div>
              <h3 class="residential-vaastu__space-title"><?php echo esc_html($property['title']); ?></h3>
              <p class="residential-vaastu__space-description"><?php echo esc_html($property['description']); ?></p>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="residential-vaastu__section residential-vaastu__section--cream" aria-labelledby="commercial-vaastu-projects-title">
    <div class="residential-vaastu__container">
      <div class="residential-vaastu__section-heading">
        <div>
          <p class="rr-eyebrow residential-vaastu__eyebrow">Selected Commercial Projects</p>
          <h2 class="residential-vaastu__title" id="commercial-vaastu-projects-title">Commercial Vaastu Projects</h2>
        </div>
      </div>
      <p class="residential-vaastu__text">Dr. Ravi Rao’s work encompasses hospitality developments, commercial complexes, townships, and architectural projects across India and international markets.</p>
      <p class="residential-vaastu__text">Each project reflects the application of traditional Vaastu principles to its unique architectural characteristics, location, and commercial purpose.</p>
    </div>
  </section>

  <section class="residential-vaastu__planning" aria-labelledby="residential-vaastu-planning-title">
    <div class="residential-vaastu__container residential-vaastu__planning-layout">
      <h2 class="residential-vaastu__title" id="residential-vaastu-planning-title">Plan Your Project with Expert Vaastu Guidance</h2>
      <div class="commercial-vaastu__cta-copy">
        <p>Whether you are developing a new commercial property, planning a major investment, or seeking Vaastu guidance for an existing building, the right decisions at the right stage can shape the future of your project.</p>
        <p>Drawing upon the wisdom of traditional Vaastu Shastra and more than three decades of international consulting experience, Dr. Ravi Rao provides personalised guidance to help create commercial spaces aligned with prosperity, stability, harmony, and lasting success.</p>
        <a class="residential-vaastu__button residential-vaastu__button--large commercial-vaastu__cta-button" href="#business-enquiry">Request a Commercial Vaastu Consultation <span aria-hidden="true">→</span></a>
      </div>
    </div>
  </section>

  <?php get_template_part('template-parts/sections/vaastu-approach', null, [
      'paragraphs' => [
          'Dr. Ravi Rao approaches each commercial project as a distinct property, considering its location, orientation, intended use and the relationship between its spaces.',
          'By combining traditional Indian Vaastu wisdom with extensive practical experience, Dr. Rao provides guidance tailored to the architectural and commercial requirements of each project.',
      ],
      'image' => $rr_commercial_image('approach.jpg'),
      'alt' => __('Hands marking up architectural plans with a pencil', 'ravirao-theme'),
      'width' => 900,
      'height' => 1125,
      'caption' => 'Guidance shaped by the needs of each project.',
      'steps' => [
          ['Understand the Project', 'Review the site, project vision, intended use and available plans.'],
          ['Assess the Property', 'Examine orientation, entrances, proportions, circulation and the placement of key functional areas.'],
          ['Develop Tailored Recommendations', 'Provide project-specific Vaastu guidance that can be coordinated with developers, architects and project teams.'],
      ],
      'expert' => 'More than three decades of Vaastu experience in India and internationally.',
  ]); ?>

  <?php get_template_part('template-parts/sections/industry-testimonials', null, [
      'id' => 'commercial-vaastu-testimonials-title',
      'section_id' => 'commercial-vaastu-testimonials',
      'eyebrow' => '06 / Testimonials',
      'title' => 'Clients & architects on working with Dr. Rao',
      'cta_label' => 'Request a Consultation',
  ]); ?>

  <?php get_template_part('template-parts/sections/vaastu-faq', null, [
      'eyebrow' => '07 / Questions',
      'items' => [
          ['When is the best stage to involve Vaastu in a commercial project?', 'Ideally at land selection or early architectural planning, before decisions on orientation, entrances and layout are finalised. Guidance is also available during construction and for completed buildings.'],
          ['Can Vaastu be applied to an existing or leased commercial building?', 'Yes. Operational buildings can be evaluated to identify Vaastu imbalances, with suitable remedies and modifications recommended where feasible.'],
          ['Does Vaastu consultation replace architectural services?', 'No. It provides specialised spatial guidance intended to work alongside architects, developers, engineers and project teams.'],
      ],
      'cta' => 'Request a Consultation',
  ]); ?>
</div>
<?php get_footer(); ?>
