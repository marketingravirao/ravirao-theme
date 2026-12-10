<?php
if (!defined('ABSPATH')) {
    exit;
}

$post_id = get_queried_object_id();
$education_overview_url = ravirao_education_overview_url();
$listing_slug = get_post_field('post_name', $post_id);
if ($listing_slug === 'jyotish-courses') {
    get_header();
    get_template_part('template-parts/education/jyotisha', null, [
        'education_overview_url' => $education_overview_url,
    ]);
    get_footer();
    return;
}

$education_parent_id = wp_get_post_parent_id($post_id);
if ($education_parent_id) {
    get_header();
    get_template_part('template-parts/education/entry', null, [
        'post_id' => $post_id,
        'parent_id' => $education_parent_id,
    ]);
    get_footer();
    return;
}

$kind = ravirao_education_meta_value($post_id, '_education_template_kind', 'subpage');
if ($kind === 'subpage') {
    $kind = $listing_slug;
}
if ($listing_slug === 'workshops-seminars') {
    $kind = 'workshops';
} elseif ($listing_slug === 'vaastu-courses') {
    $kind = 'vaastu';
}
$hero_eyebrow = ravirao_education_meta_value($post_id, '_education_hero_eyebrow', 'Education');
$hero_title = ravirao_education_meta_value($post_id, '_education_hero_title', get_the_title());
$hero_lead = ravirao_education_meta_value($post_id, '_education_hero_lead', '');
$hero_description = ravirao_education_meta_value($post_id, '_education_hero_description', '');
$primary_label = ravirao_education_meta_value($post_id, '_education_primary_cta_label', '');
$primary_url = ravirao_education_meta_value($post_id, '_education_primary_cta_url', '#guidance');
$secondary_label = ravirao_education_meta_value($post_id, '_education_secondary_cta_label', '');
$secondary_url = ravirao_education_meta_value($post_id, '_education_secondary_cta_url', '#guidance');
$highlights = ravirao_education_json_array($post_id, '_education_highlights_json');
$coverage_title = ravirao_education_meta_value($post_id, '_education_coverage_title', 'What the study covers');
$coverage_description = ravirao_education_meta_value($post_id, '_education_coverage_description', '');
$coverage_items = ravirao_education_json_array($post_id, '_education_coverage_items_json');
$guidance_title = ravirao_education_meta_value($post_id, '_education_guidance_title', '');
$guidance_description = ravirao_education_meta_value($post_id, '_education_guidance_description', '');
$guidance_form = ravirao_education_meta_value($post_id, '_education_guidance_form', 'none');
$guidance_submit = ravirao_education_meta_value($post_id, '_education_guidance_submit_label', 'Submit');
$external_url = ravirao_education_meta_value($post_id, '_education_external_url', '');
$external_label = ravirao_education_meta_value($post_id, '_education_external_label', 'Go to the course site');
$enrol_title = ravirao_education_meta_value($post_id, '_education_enrol_title', 'Ready to enrol?');
$enrol_description = ravirao_education_meta_value($post_id, '_education_enrol_description', 'Syllabus, fees, schedule and student login are on the course site.');
$enrol_cta_label = ravirao_education_meta_value($post_id, '_education_enrol_cta_label', 'Go to the course site');
$enrol_cta_url = ravirao_education_meta_value($post_id, '_education_enrol_cta_url', $external_url);
$teacher_title = ravirao_education_meta_value($post_id, '_education_teacher_title', 'Taught by Dr. Ravi Rao');
$teacher_text = ravirao_education_meta_value($post_id, '_education_teacher_text', '');
$teacher_paragraphs = [];
$teacher_link_label = ravirao_education_meta_value($post_id, '_education_teacher_link_label', 'About Dr. Ravi Rao');
$teacher_link_url = ravirao_education_meta_value($post_id, '_education_teacher_link_url', home_url('/about-dr-ravi-rao/'));

if ($kind === 'vaastu') {
    $hero_eyebrow = 'Vaastu Education';
    $hero_title = 'Study Vaastu through practice.';
    $hero_lead = 'Explore study resources based on published work about site planning, room placement and applied Vaastu.';
    $hero_description = 'These pages describe learning topics, not a confirmed current course or enrolment schedule.';
    $primary_label = 'Explore study resources';
    $primary_url = '#education-resources';
    $secondary_label = 'Visit course provider';
    $secondary_url = 'https://onlineastrologyclasses.com/';
    $highlights = [
        ['title' => 'Vaastu Purusha', 'description' => 'A foundational concept in the study of Vaastu Shastra.'],
        ['title' => 'Site and terrain', 'description' => 'Site assessment and planning considerations described in Dr. Ravi Rao’s publication.'],
        ['title' => 'Room placement', 'description' => 'Traditional room-placement principles explored through practical examples.'],
    ];
    $guidance_title = 'Interested in studying Vaastu?';
    $guidance_description = 'Tell us which topics interest you. This demonstration form only confirms your submission on this page; it does not send or store your details.';
    $guidance_form = 'vaastu';
    $guidance_submit = 'Submit interest';
    $enrol_title = 'Looking for a current course?';
    $enrol_description = 'Visit Online Astrology Classes to check whether a Vaastu course is currently available.';
    $enrol_cta_label = 'Visit course provider';
    $enrol_cta_url = 'https://onlineastrologyclasses.com/';
} elseif ($kind === 'jyotish') {
    $hero_eyebrow = 'Jyotisha · Vedic Astrology Education';
    $hero_title = 'The Ancient Wisdom of Jyotisha';
    $hero_lead = 'Study Classical Vedic Astrology Online';
    $hero_description = 'Four progressive levels of learning — from authentic foundations to professional horoscope interpretation, predictive techniques and advanced specialisation.';
    $primary_label = 'Explore Courses';
    $primary_url = 'https://onlineastrologyclasses.com';
    $secondary_label = 'Course guidance';
    $secondary_url = '#guidance';
    $highlights = [
        ['title' => 'Foundations of Jyotisha', 'description' => 'Study the astronomical foundations of Vedic astrology, Khagola Shastra, the nature and significance of Grahas, Rashis, Nakshatras and Bhavas, and the classical principles of horoscope construction and interpretation.'],
        ['title' => 'Predictive Systems and Timing', 'description' => 'Explore traditional methods of astrological prediction, including Vimshottari Dasha, planetary transits (Gochar), the Kakshya concept, Shadbala, Ashtakavarga, divisional charts, Jaimini Astrology and the Tajika system.'],
        ['title' => 'Specialised Branches of Astrology', 'description' => 'Discover the diverse branches and applications of astrological knowledge, including Panchanga, Muhurta, Horary Astrology (Prashna), Mundane Astrology, Medical Astrology, Magical Astrology, Numerology, Marriage Matching and traditional methods of determining longevity (Ayurdaya), including the study of Balarishta.'],
    ];
    $coverage_title = 'The Knowledge and Practice of Jyotisha';
    $coverage_description = 'Our educational programmes encompass the fundamental principles, classical predictive systems and specialised branches of Jyotisha, offering a comprehensive approach to the study and practical application of Vedic astrology.';
    $guidance_title = 'Find Your Path in Jyotisha';
    $guidance_description = 'Whether you are taking your first steps into Vedic astrology, expanding your existing knowledge or pursuing advanced professional studies, our educational programmes offer different opportunities to explore the depth of Jyotisha. Tell us about your current knowledge, areas of interest and educational goals. This demonstration form only confirms submission on this page; it does not send or store your details.';
    $guidance_form = 'jyotish';
    $guidance_submit = 'Request Course Guidance';
    $teacher_title = 'Dr. Ravi Rao — A Legacy of Knowledge and Teaching';
    $teacher_paragraphs = [
        'Dr. Ravi Rao is a Vedic astrologer, Astro-Vaastu consultant, author, educator and founder of the Astro-Vaastu Research Center.',
        'Trained by his Guruji, Shri Sachitananda Murthy, and guided by his grandfather, Shri K. Narasimham, Dr. Ravi Rao carries forward the traditional knowledge of Jyotisha, combining classical teachings with extensive research and practical experience.',
        'His educational programmes reflect the depth and diversity of the Jyotisha tradition, encompassing its fundamental principles, classical predictive systems and specialised branches.',
        'Through his teaching, Dr. Ravi Rao continues the transmission of traditional knowledge to a new generation of students and practising astrologers, preserving the authenticity of Jyotisha while embracing the possibilities of modern education.',
    ];
    $teacher_link_label = 'Read About Dr. Ravi Rao';
    $teacher_link_url = home_url('/about-us/about-dr-ravi-rao/');
    $enrol_title = 'Discover the Depth of Jyotisha';
    $enrol_description = 'Embark on a journey into the classical knowledge of Vedic astrology. Explore its fundamental principles, traditional predictive systems and specialised branches through the educational programmes of Dr. Ravi Rao. Visit our dedicated online learning platform to discover the complete curriculum, certification opportunities and enrolment details.';
    $enrol_cta_label = 'Explore Courses';
    $enrol_cta_url = 'https://onlineastrologyclasses.com';
} elseif ($kind === 'workshops') {
    $hero_eyebrow = 'Live Learning';
    $hero_title = 'Workshops and seminars.';
    $hero_lead = 'Single-day sessions for individuals and seminars for teams.';
    $hero_description = 'Each session is led by Dr. Ravi Rao.';
    $primary_label = 'Request a workshop or course';
    $primary_url = '#request';
    $guidance_title = 'Register for a session';
    $guidance_description = 'Select a session and share your details. This demonstration form confirms on this page only; it does not send or store information.';
    $guidance_form = 'workshop-register';
    $guidance_submit = 'Confirm interest';
    $teacher_title = 'Request a workshop or course';
    $teacher_text = 'Workshops, seminars for teams and boards, and courses for groups, online or on site and shaped around your sector.';
}
$workshop_entries = $kind === 'workshops'
    ? ravirao_education_get_listing_entries('workshop', $listing_slug)
    : [];
$listing_item_kind = $kind === 'vaastu' ? 'resource' : 'course';
$course_entries = in_array($kind, ['workshops', 'jyotish'], true)
    ? []
    : ravirao_education_get_listing_entries($listing_item_kind, $listing_slug);
$past_entries = $kind === 'workshops'
    ? ravirao_education_get_listing_entries('past-session', $listing_slug)
    : [];
$registration_sessions = [];
foreach ($workshop_entries as $workshop_entry) {
    $registration_sessions[] = [
        'date' => ravirao_education_format_date(ravirao_education_meta_value($workshop_entry->ID, '_education_item_date', '')),
        'title' => get_the_title($workshop_entry),
        'format' => ravirao_education_meta_value($workshop_entry->ID, '_education_item_format', ''),
    ];
}
$hero_size_class = $kind === 'workshops' ? 'rr-hero--compact' : 'rr-hero--full';
$hero_is_dark = in_array($kind, ['jyotish', 'workshops'], true);

get_header();
if ($kind === 'jyotish') {
    get_template_part('template-parts/education/jyotisha', null, [
        'education_overview_url' => $education_overview_url,
    ]);
    get_footer();
    return;
}
?>
<main class="rr-education-page rr-education-page--<?php echo esc_attr($kind); ?>" id="main-content">
  <section class="rr-hero rr-education-hero rr-education-hero--subpage <?php echo esc_attr($hero_size_class); ?> <?php echo $hero_is_dark ? 'rr-education-hero--dark' : 'rr-education-hero--cream'; ?>" aria-labelledby="rr-education-subpage-title">
    <div class="rr-education-hero__art" aria-hidden="true">
      <?php if ($kind === 'vaastu') : ?>
        <svg viewBox="0 0 180 180" fill="none"><g><rect x="1" y="1" width="178" height="178"/><path d="M20 0V180M0 20H180M40 0V180M0 40H180M60 0V180M0 60H180M80 0V180M0 80H180M100 0V180M0 100H180M120 0V180M0 120H180M140 0V180M0 140H180M160 0V180M0 160H180"/><rect x="60" y="60" width="60" height="60" stroke-width="2"/></g></svg>
      <?php elseif ($kind === 'jyotish') : ?>
        <svg viewBox="0 0 200 200" fill="none"><g><rect x="1" y="1" width="198" height="198"/><path d="M1 1L199 199M199 1L1 199M100 1L199 100L100 199L1 100Z"/></g></svg>
      <?php else : ?>
        <svg viewBox="0 0 620 500" fill="none"><g transform="translate(210 0) scale(2)"><rect x="1" y="1" width="198" height="198"/><path d="M1 1L199 199M199 1L1 199M100 1L199 100L100 199L1 100Z"/></g><g class="rr-education-hero__art-secondary" transform="translate(0 230) scale(1.5)"><rect x="1" y="1" width="178" height="178"/><path d="M20 0V180M0 20H180M40 0V180M0 40H180M60 0V180M0 60H180M80 0V180M0 80H180M100 0V180M0 100H180M120 0V180M0 120H180M140 0V180M0 140H180M160 0V180M0 160H180"/><rect x="60" y="60" width="60" height="60" stroke-width="2"/></g></svg>
      <?php endif; ?>
    </div>
    <div class="rr-education-container rr-education-hero__inner">
      <div class="rr-education-hero__copy">
        <p class="rr-education-breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a><span>/</span><a href="<?php echo esc_url($education_overview_url); ?>">Education</a><span>/</span><span aria-current="page"><?php echo esc_html(get_the_title()); ?></span></p>
        <p class="rr-eyebrow rr-education-eyebrow <?php echo $hero_is_dark ? 'rr-eyebrow--light' : ''; ?>"><?php echo esc_html($hero_eyebrow); ?></p>
        <h1 class="rr-hero__title" id="rr-education-subpage-title"><?php echo esc_html($hero_title); ?></h1>
        <?php if ($hero_lead) : ?><p class="rr-hero__lead rr-education-hero__lead"><?php echo esc_html($hero_lead); ?></p><?php endif; ?>
        <?php if ($hero_description) : ?><p class="rr-hero__supporting-copy rr-education-hero__description"><?php echo esc_html($hero_description); ?></p><?php endif; ?>
        <?php if ($primary_label) : ?>
          <div class="rr-education-actions">
            <a class="rr-education-button <?php echo $hero_is_dark ? 'rr-education-button--light' : ''; ?>" href="<?php echo esc_url($primary_url); ?>" <?php echo strpos($primary_url, 'http') === 0 ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo esc_html($primary_label); ?> <span aria-hidden="true">→</span></a>
            <?php if ($secondary_label) : ?><a class="rr-education-text-link" href="<?php echo esc_url($secondary_url); ?>"><?php echo esc_html($secondary_label); ?></a><?php endif; ?>
          </div>
        <?php endif; ?>
        <?php if ($kind === 'jyotish') : ?>
          <ul class="rr-education-hero-features" aria-label="Course features">
            <li>AI-Powered</li>
            <li>Multilingual</li>
            <li>Online Learning</li>
          </ul>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <?php if ($kind === 'workshops') : ?>
    <section class="rr-education-section rr-education-upcoming" id="upcoming" aria-labelledby="rr-education-upcoming-title">
      <div class="rr-education-container">
        <div class="rr-education-section-heading"><p class="rr-eyebrow rr-education-eyebrow">Sessions</p><h2 id="rr-education-upcoming-title">Upcoming</h2></div>
        <?php if ($workshop_entries) : ?>
          <div class="rr-education-filter" role="group" aria-label="Filter workshops">
            <button type="button" class="is-active" data-session-filter="all">All</button>
            <button type="button" data-session-filter="online">Online</button>
            <button type="button" data-session-filter="in-person">In person</button>
            <button type="button" data-session-filter="companies">For companies</button>
          </div>
        <?php endif; ?>
        <div class="rr-education-session-list">
          <?php
          if (!$workshop_entries) :
          ?>
            <p>No upcoming workshops or seminars are listed at this time. Please check back for future sessions.</p>
          <?php
          endif;
          foreach ($workshop_entries as $session_entry) :
              $session_date = ravirao_education_meta_value($session_entry->ID, '_education_item_date', '');
              $session_format = ravirao_education_meta_value($session_entry->ID, '_education_item_format', '');
              $session_time = ravirao_education_meta_value($session_entry->ID, '_education_item_time', '');
              $session_url = ravirao_education_meta_value($session_entry->ID, '_education_item_external_url', '');
              $session_filter = strtolower($session_format) === 'in person'
                  ? 'in-person'
                  : (strtolower($session_format) === 'for companies' ? 'companies' : sanitize_title($session_format));
          ?>
            <article class="rr-education-session-row" data-session-format="<?php echo esc_attr($session_filter); ?>">
              <?php $session_date = ravirao_education_format_date($session_date); ?>
              <?php $session_time = ravirao_education_format_time($session_time); ?>
              <?php if ($session_date) : ?><h3><?php echo esc_html($session_date); ?></h3><?php endif; ?>
              <h3><a href="<?php echo esc_url(get_permalink($session_entry)); ?>"><?php echo esc_html(get_the_title($session_entry)); ?></a></h3>
              <span><?php echo esc_html(trim($session_time . ' · ' . $session_format, ' ·')); ?></span>
              <?php if ($session_url) : ?>
                <a class="rr-education-text-link" href="<?php echo esc_url($session_url); ?>" target="_blank" rel="noopener noreferrer">Register</a>
              <?php else : ?>
                <a class="rr-education-text-link" href="<?php echo esc_url(get_permalink($session_entry)); ?>">Details</a>
              <?php endif; ?>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section class="rr-education-section rr-education-section--sand" id="register" aria-labelledby="rr-education-register-title">
      <div class="rr-education-container rr-education-row">
        <div class="rr-education-row__intro"><p class="rr-eyebrow rr-education-eyebrow">Registration</p><h2 id="rr-education-register-title"><?php echo esc_html($guidance_title); ?></h2><p><?php echo esc_html($guidance_description); ?></p></div>
        <div class="rr-education-row__content">
          <?php if ($registration_sessions) : ?>
            <?php get_template_part('template-parts/education/forms', null, ['form' => $guidance_form, 'submit_label' => $guidance_submit, 'sessions' => $registration_sessions]); ?>
          <?php else : ?>
            <p>Registration will open when the next session is announced.</p>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <section class="rr-education-request rr-education-request--dark" id="request" aria-labelledby="rr-education-request-title">
      <div class="rr-education-container rr-education-row">
        <div class="rr-education-row__intro"><p class="rr-eyebrow rr-eyebrow--light rr-education-eyebrow">Custom programme</p><h2 id="rr-education-request-title"><?php echo esc_html($teacher_title); ?></h2><p><?php echo esc_html($teacher_text); ?></p></div>
        <div class="rr-education-row__content">
          <?php get_template_part('template-parts/education/forms', null, ['form' => 'workshop-request', 'submit_label' => 'Submit request']); ?>
        </div>
      </div>
    </section>

    <?php if ($past_entries) : ?>
      <section class="rr-education-section" aria-labelledby="rr-education-past-title">
        <div class="rr-education-container rr-education-row">
          <div class="rr-education-row__intro"><p class="rr-eyebrow rr-education-eyebrow">Archive</p><h2 id="rr-education-past-title">Past sessions</h2></div>
          <div class="rr-education-row__content">
            <?php
            foreach ($past_entries as $past_entry) :
                $past_date = ravirao_education_meta_value($past_entry->ID, '_education_item_date', '');
                $past_date = ravirao_education_format_date($past_date);
                $past_title = get_the_title($past_entry);
                $past_description = get_the_excerpt($past_entry);
            ?>
              <article class="rr-education-list-row rr-education-list-row--archive"><?php if ($past_date) : ?><h3><?php echo esc_html($past_date); ?></h3><?php endif; ?><p><?php echo esc_html($past_title . ($past_description ? ' — ' . $past_description : '')); ?></p><a class="rr-education-text-link" href="<?php echo esc_url(get_permalink($past_entry)); ?>">Read archive</a></article>
            <?php endforeach; ?>
          </div>
        </div>
      </section>
    <?php endif; ?>
  <?php else : ?>
    <section class="rr-education-section" aria-labelledby="rr-education-coverage-title">
      <div class="rr-education-container rr-education-row">
        <div class="rr-education-row__intro"><p class="rr-eyebrow rr-education-eyebrow">Curriculum</p><h2 id="rr-education-coverage-title"><?php echo esc_html($coverage_title); ?></h2></div>
        <div class="rr-education-row__content">
          <?php if ($coverage_description) : ?><p class="rr-education-coverage-description"><?php echo esc_html($coverage_description); ?></p><?php endif; ?>
          <?php foreach ($highlights as $highlight) : ?>
            <article class="rr-education-list-row"><h3><?php echo esc_html($highlight['title'] ?? ''); ?></h3><p><?php echo esc_html($highlight['description'] ?? ''); ?></p></article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section class="rr-education-section rr-education-courses <?php echo $kind === 'jyotish' ? 'rr-education-section--sand' : 'rr-education-section--dark'; ?>" id="education-resources" aria-labelledby="rr-education-courses-title">
      <div class="rr-education-container">
        <div class="rr-education-section-heading">
          <p class="rr-eyebrow rr-education-eyebrow <?php echo $kind === 'jyotish' ? '' : 'rr-education-eyebrow--light'; ?>"><?php echo $kind === 'vaastu' ? 'Study resources' : ($kind === 'jyotish' ? 'Educational Programmes' : 'Course catalogue'); ?></p>
          <h2 id="rr-education-courses-title"><?php echo $kind === 'vaastu' ? 'Vaastu learning resources' : ($kind === 'jyotish' ? 'Four Programmes. One Tradition of Knowledge.' : 'Jyotish courses'); ?></h2>
          <?php if ($kind === 'jyotish') : ?>
            <p class="rr-education-programmes-intro">Explore four comprehensive six-month online programmes encompassing the fundamental principles, classical predictive systems and specialised branches of Vedic astrology.</p>
          <?php endif; ?>
        </div>
        <?php if ($kind === 'jyotish') : ?>
          <div class="rr-education-programme-stats" aria-label="Programme facts">
            <div><strong>4</strong><span>Programmes</span></div>
            <div><strong>52</strong><span>Video Lessons</span></div>
            <div><strong>6</strong><span>Months per Course</span></div>
            <div><strong>100%</strong><span>Online Learning</span></div>
          </div>
        <?php endif; ?>
        <div class="rr-education-course-list">
          <?php
          if (!$course_entries) :
          ?>
            <p><?php echo $kind === 'vaastu' ? 'No Vaastu study resources are listed here at this time.' : 'No courses are listed here at this time. Course details will be added when confirmed.'; ?></p>
          <?php
          endif;
          foreach ($course_entries as $item_entry) :
              $item_title = get_the_title($item_entry);
              $item_description = get_the_excerpt($item_entry);
              $item_duration = ravirao_education_meta_value($item_entry->ID, '_education_item_duration', '');
              $item_format = ravirao_education_meta_value($item_entry->ID, '_education_item_format', '');
          ?>
            <article class="rr-education-course-row <?php echo $kind === 'jyotish' ? 'rr-education-course-row--programme' : ''; ?>">
              <h3><?php echo esc_html($item_title); ?></h3>
              <p><?php echo esc_html($item_description); ?></p>
              <span><?php echo esc_html(trim($item_duration . ' · ' . $item_format, ' ·')); ?></span>
              <a class="rr-education-text-link" href="<?php echo esc_url(get_permalink($item_entry)); ?>"><?php echo $kind === 'jyotish' ? 'Explore Course' : 'Read details'; ?></a>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <?php if ($kind === 'jyotish') : ?>
      <section class="rr-education-section rr-education-learning" aria-labelledby="rr-education-learning-title">
        <div class="rr-education-container">
          <div class="rr-education-section-heading">
            <p class="rr-eyebrow rr-education-eyebrow">Our Educational Approach</p>
            <h2 id="rr-education-learning-title">Ancient Knowledge. Modern Learning.</h2>
            <p>Our educational platform brings the traditional knowledge of Jyotisha into a contemporary learning environment, combining classical astrological education with modern technology and making the study of Vedic astrology accessible to students worldwide.</p>
          </div>
          <div class="rr-education-learning-grid">
            <article><h3>Structured Education</h3><p>Comprehensive six-month programmes covering the fundamental principles, predictive systems and specialised branches of Jyotisha.</p></article>
            <article><h3>Flexible Online Learning</h3><p>Study at your own pace with recorded video lessons and structured educational materials, accessible from anywhere in the world.</p></article>
            <article><h3>Multilingual Learning</h3><p>Explore the knowledge of Jyotisha through a multilingual educational environment designed for an international community of students.</p></article>
            <article><h3>AI-Powered Education</h3><p>Experience a modern learning environment enhanced by artificial intelligence, bringing new educational possibilities to the study of traditional knowledge.</p></article>
            <article><h3>Mentorship &amp; Community</h3><p>Continue your educational journey with mentor support and a dedicated community of students and practitioners of Vedic astrology.</p></article>
            <article><h3>Certification &amp; Diploma Opportunities</h3><p>Explore certification and diploma opportunities through Jyotish Yoga Shastra University, subject to the requirements of the respective educational programmes.</p></article>
          </div>
        </div>
      </section>

      <section class="rr-education-section rr-education-teacher" aria-labelledby="rr-education-teacher-title">
        <div class="rr-education-container rr-education-row">
          <div class="rr-education-row__intro"><p class="rr-eyebrow rr-education-eyebrow">Rooted in Tradition</p><h2 id="rr-education-teacher-title"><?php echo esc_html($teacher_title); ?></h2></div>
          <div class="rr-education-row__content">
            <?php foreach ($teacher_paragraphs as $paragraph) : ?><p><?php echo esc_html($paragraph); ?></p><?php endforeach; ?>
            <a class="rr-education-button" href="<?php echo esc_url($teacher_link_url); ?>"><?php echo esc_html($teacher_link_label); ?></a>
          </div>
        </div>
      </section>
    <?php endif; ?>

    <section class="rr-education-section" id="guidance" aria-labelledby="rr-education-guidance-title">
      <div class="rr-education-container rr-education-row">
        <div class="rr-education-row__intro"><p class="rr-eyebrow rr-education-eyebrow"><?php echo $kind === 'jyotish' ? 'Your Educational Journey' : 'Course guidance'; ?></p><h2 id="rr-education-guidance-title"><?php echo esc_html($guidance_title); ?></h2><p><?php echo esc_html($guidance_description); ?></p></div>
        <div class="rr-education-row__content">
          <?php get_template_part('template-parts/education/forms', null, ['form' => $guidance_form, 'submit_label' => $guidance_submit]); ?>
        </div>
      </div>
    </section>

    <section class="rr-education-enrol <?php echo $kind === 'jyotish' ? 'rr-education-enrol--jyotish' : ''; ?>" aria-labelledby="rr-education-enrol-title">
      <div class="rr-education-container rr-education-row">
        <div class="rr-education-row__intro"><p class="rr-eyebrow rr-education-eyebrow"><?php echo $kind === 'jyotish' ? 'Online Astrology Classes' : 'Enrolment'; ?></p><h2 id="rr-education-enrol-title"><?php echo esc_html($enrol_title); ?></h2></div>
        <div class="rr-education-row__content">
          <p><?php echo esc_html($enrol_description); ?></p>
          <div class="rr-education-actions">
            <?php if ($enrol_cta_url) : ?><a class="rr-education-button" href="<?php echo esc_url($enrol_cta_url); ?>" <?php echo strpos($enrol_cta_url, 'http') === 0 ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo esc_html($enrol_cta_label); ?></a><?php endif; ?>
            <?php if ($kind !== 'jyotish') : ?><a class="rr-education-text-link" href="<?php echo esc_url(get_permalink($post_id) . '#guidance'); ?>">Request a course or workshop</a><?php endif; ?>
          </div>
        </div>
      </div>
    </section>
  <?php endif; ?>
</main>
<?php get_footer(); ?>
