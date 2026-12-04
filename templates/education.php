<?php
/*
Template Name: Education
Template Post Type: page
*/
if (!defined('ABSPATH')) {
    exit;
}

$page_id = get_queried_object_id();
$overview_title = 'Two classical sciences, taught by one practitioner.';
$overview_description = 'Vaastu for the spaces we build and Jyotish for the time we live in. Choose a discipline to begin.';
$hero_cta_label = 'Choose a discipline';
$hero_cta_url = '#disciplines';
$workshops_title = 'Workshops and seminars';
$workshops_description = 'Single-day sessions for individuals, and seminars for teams and boards.';
$where_title = 'Where to find what';
$where_left_title = 'On ravirao.com';
$where_left_text = 'Overview of each discipline, the teacher, who the courses suit and upcoming sessions.';
$where_right_title = 'On the course sites';
$where_right_text = 'Full syllabus, schedule, fees, enrolment and student login.';
$teacher_title = 'Taught by Dr. Ravi Rao';
$teacher_text = 'Dr. Ravi Rao brings decades of practice, teaching and professional consulting to Jyotish and Vaastu education.';
$teacher_link_label = 'About Dr. Ravi Rao';
$teacher_link_url = home_url('/about-dr-ravi-rao/');

$education_entries = get_posts([
    'post_type' => 'education',
    'post_status' => 'publish',
    'posts_per_page' => -1,
    'orderby' => ['menu_order' => 'ASC', 'title' => 'ASC'],
    'meta_query' => [
        ['key' => '_education_template_kind', 'value' => 'subpage', 'compare' => '='],
    ],
]);

$education_by_kind = [];
foreach ($education_entries as $education_entry) {
    $slug = get_post_field('post_name', $education_entry);
    $education_by_kind[$slug] = $education_entry;
}

$jyotish = $education_by_kind['jyotish-courses'] ?? null;
$vaastu = $education_by_kind['vaastu-courses'] ?? null;
$workshops = $education_by_kind['workshops-seminars'] ?? null;
$workshop_preview_entries = ravirao_education_get_listing_entries('workshop', 'workshops-seminars');
$workshop_preview_entries = array_slice($workshop_preview_entries, 0, 3);

get_header();
?>
<main class="rr-education-page" id="main-content">
  <section class="rr-education-hero rr-education-hero--overview" aria-labelledby="rr-education-title">
    <div class="rr-education-hero__art" aria-hidden="true">
      <svg viewBox="0 0 620 500" fill="none">
        <g transform="translate(210 0) scale(2)"><rect x="1" y="1" width="198" height="198"/><path d="M1 1L199 199M199 1L1 199M100 1L199 100L100 199L1 100Z"/></g>
        <g class="rr-education-hero__art-secondary" transform="translate(0 230) scale(1.5)"><rect x="1" y="1" width="178" height="178"/><path d="M20 0V180M0 20H180M40 0V180M0 40H180M60 0V180M0 60H180M80 0V180M0 80H180M100 0V180M0 100H180M120 0V180M0 120H180M140 0V180M0 140H180M160 0V180"/><rect x="60" y="60" width="60" height="60"/></g>
      </svg>
    </div>
    <div class="rr-education-container rr-education-hero__inner">
      <div class="rr-education-hero__copy">
        <p class="rr-education-breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a><span>/</span><span aria-current="page">Education</span></p>
        <p class="rr-education-eyebrow rr-education-eyebrow--light">Education</p>
        <h1 id="rr-education-title"><?php echo esc_html($overview_title); ?></h1>
        <p class="rr-education-hero__lead"><?php echo esc_html($overview_description); ?></p>
        <a class="rr-education-button rr-education-button--light" href="<?php echo esc_url($hero_cta_url); ?>"><?php echo esc_html($hero_cta_label); ?> <span aria-hidden="true">→</span></a>
      </div>
    </div>
  </section>

  <section class="rr-education-disciplines" id="disciplines" aria-label="Education disciplines">
    <article class="rr-education-discipline rr-education-discipline--cream">
      <div>
        <p class="rr-education-eyebrow">Vedic astrology</p>
        <h2><?php echo esc_html($jyotish ? get_the_title($jyotish) : 'Jyotish Courses'); ?></h2>
        <p><?php echo esc_html($jyotish && get_the_excerpt($jyotish) ? get_the_excerpt($jyotish) : 'Vedic astrology from foundational chart reading to specialist topics and predictive methods, taught online.'); ?></p>
        <?php if ($jyotish) : ?>
          <a class="rr-education-button" href="<?php echo esc_url(get_permalink($jyotish)); ?>">Explore Jyotish courses <span aria-hidden="true">→</span></a>
        <?php endif; ?>
        <a class="rr-education-text-link" href="https://onlineastrologyclasses.com/" target="_blank" rel="noopener noreferrer">onlineastrologyclasses.com</a>
      </div>
    </article>
    <article class="rr-education-discipline rr-education-discipline--dark">
      <div>
        <p class="rr-education-eyebrow rr-education-eyebrow--light">Spatial science</p>
        <h2><?php echo esc_html($vaastu ? get_the_title($vaastu) : 'Vaastu Courses'); ?></h2>
        <p><?php echo esc_html($vaastu && get_the_excerpt($vaastu) ? get_the_excerpt($vaastu) : 'The architectural science of direction and space, applied to homes, offices and factories.'); ?></p>
        <?php if ($vaastu) : ?>
          <a class="rr-education-button rr-education-button--light" href="<?php echo esc_url(get_permalink($vaastu)); ?>">Explore Vaastu study resources <span aria-hidden="true">→</span></a>
        <?php endif; ?>
        <?php if ($vaastu) : ?>
          <span class="rr-education-platform-label">Vaastu learning resources</span>
        <?php endif; ?>
      </div>
    </article>
  </section>

  <section class="rr-education-section rr-education-workshops-preview" aria-labelledby="rr-education-workshops-title">
    <div class="rr-education-container rr-education-row">
      <div class="rr-education-row__intro">
        <p class="rr-education-eyebrow">Workshops &amp; Seminars</p>
        <h2 id="rr-education-workshops-title"><?php echo esc_html($workshops ? get_the_title($workshops) : $workshops_title); ?></h2>
        <p><?php echo esc_html($workshops && get_the_excerpt($workshops) ? get_the_excerpt($workshops) : $workshops_description); ?></p>
        <?php if ($workshops) : ?>
          <div class="rr-education-actions rr-education-actions--overview-workshops">
            <a class="rr-education-button" href="<?php echo esc_url(get_permalink($workshops) . '#request'); ?>">Request a workshop or course</a>
            <a class="rr-education-text-link" href="<?php echo esc_url(get_permalink($workshops)); ?>">See all sessions</a>
          </div>
        <?php endif; ?>
      </div>
      <div class="rr-education-row__content">
        <?php if ($workshop_preview_entries) : ?>
          <?php foreach ($workshop_preview_entries as $preview_entry) :
              $preview_date = ravirao_education_meta_value($preview_entry->ID, '_education_item_date', '');
              $preview_date = ravirao_education_format_date($preview_date);
              $preview_format = ravirao_education_meta_value($preview_entry->ID, '_education_item_format', '');
          ?>
            <article class="rr-education-list-row rr-education-list-row--session-preview">
              <?php if ($preview_date) : ?><h3><?php echo esc_html($preview_date); ?></h3><?php endif; ?>
              <p><a href="<?php echo esc_url(get_permalink($preview_entry)); ?>"><?php echo esc_html(get_the_title($preview_entry)); ?></a></p>
              <?php if ($preview_format) : ?><span><?php echo esc_html($preview_format); ?></span><?php endif; ?>
            </article>
          <?php endforeach; ?>
        <?php else : ?>
          <p>No upcoming workshops or seminars are listed at this time. Please check back for future sessions.</p>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <section class="rr-education-section rr-education-section--sand">
    <div class="rr-education-container rr-education-row">
      <div class="rr-education-row__intro"><p class="rr-education-eyebrow">Access</p><h2><?php echo esc_html($where_title); ?></h2></div>
      <div class="rr-education-row__content rr-education-two-column">
        <div><h3><?php echo esc_html($where_left_title); ?></h3><p><?php echo esc_html($where_left_text); ?></p></div>
        <div><h3><?php echo esc_html($where_right_title); ?></h3><p><?php echo esc_html($where_right_text); ?></p></div>
      </div>
    </div>
  </section>

  <section class="rr-education-section">
    <div class="rr-education-container rr-education-row">
      <div class="rr-education-row__intro"><p class="rr-education-eyebrow">About the teacher</p><h2><?php echo esc_html($teacher_title); ?></h2></div>
      <div class="rr-education-row__content">
        <p><?php echo esc_html($teacher_text); ?></p>
        <a class="rr-education-text-link" href="<?php echo esc_url($teacher_link_url); ?>"><?php echo esc_html($teacher_link_label); ?> <span aria-hidden="true">→</span></a>
      </div>
    </div>
  </section>
</main>
<?php get_footer(); ?>
