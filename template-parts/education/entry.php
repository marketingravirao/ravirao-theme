<?php
if (!defined('ABSPATH')) {
    exit;
}

$post_id = isset($args['post_id']) ? absint($args['post_id']) : get_queried_object_id();
$parent_id = isset($args['parent_id']) ? absint($args['parent_id']) : wp_get_post_parent_id($post_id);
$entry = get_post($post_id);
$parent = $parent_id ? get_post($parent_id) : null;

if (!$entry || !$parent) {
    return;
}

$parent_slug = get_post_field('post_name', $parent_id);
$education_overview_url = ravirao_education_overview_url();
$item_kind = ravirao_education_meta_value($post_id, '_education_item_kind', 'resource');
$item_labels = [
    'course' => 'Jyotish course',
    'resource' => 'Vaastu study resource',
    'past-session' => 'Past workshop',
    'workshop' => 'Workshop or seminar',
];
$entry_label = $item_labels[$item_kind] ?? 'Education';
$external_url = ravirao_education_meta_value($post_id, '_education_item_external_url', '');
$source_url = ravirao_education_meta_value($post_id, '_education_source_url', '');
$excerpt = get_the_excerpt($post_id);
$hero_theme = $parent_slug === 'jyotish-courses' ? 'rr-education-hero--dark' : 'rr-education-hero--cream';
$external_label = $item_kind === 'past-session'
    ? 'View event archive'
    : ($item_kind === 'resource' ? 'Visit learning provider' : 'View course with provider');
?>
<main class="rr-education-page rr-education-page--entry" id="main-content">
  <section class="rr-hero rr-hero--compact rr-education-hero rr-education-hero--subpage <?php echo esc_attr($hero_theme); ?>" aria-labelledby="rr-education-entry-title">
    <div class="rr-education-hero__art" aria-hidden="true">
      <svg viewBox="0 0 620 500" fill="none"><g><rect x="1" y="1" width="198" height="198"/><path d="M1 1L199 199M199 1L1 199M100 1L199 100L100 199L1 100Z"/></g><g class="rr-education-hero__art-secondary"><rect x="1" y="1" width="178" height="178"/><path d="M20 0V180M0 20H180M40 0V180M0 40H180M60 0V180M0 60H180M80 0V180M0 80H180M100 0V180M0 100H180M120 0V180M0 120H180M140 0V180M0 140H180M160 0V180"/></g></svg>
    </div>
    <div class="rr-education-container rr-education-hero__inner">
      <div class="rr-education-hero__copy">
        <p class="rr-education-breadcrumb">
          <a href="<?php echo esc_url(home_url('/')); ?>">Home</a><span>/</span>
          <a href="<?php echo esc_url($education_overview_url); ?>">Education</a><span>/</span>
          <a href="<?php echo esc_url(get_permalink($parent_id)); ?>"><?php echo esc_html(get_the_title($parent_id)); ?></a><span>/</span>
          <span aria-current="page"><?php echo esc_html(get_the_title($post_id)); ?></span>
        </p>
        <p class="rr-eyebrow rr-education-eyebrow <?php echo $parent_slug === 'jyotish-courses' ? 'rr-education-eyebrow--light' : ''; ?>"><?php echo esc_html($entry_label); ?></p>
        <h1 class="rr-hero__title" id="rr-education-entry-title"><?php echo esc_html(get_the_title($post_id)); ?></h1>
        <?php if ($excerpt) : ?><p class="rr-hero__lead rr-education-hero__lead"><?php echo esc_html($excerpt); ?></p><?php endif; ?>
        <div class="rr-education-actions">
          <a class="rr-education-text-link" href="<?php echo esc_url(get_permalink($parent_id)); ?>">Back to <?php echo esc_html(get_the_title($parent_id)); ?></a>
          <?php if ($external_url) : ?>
            <a class="rr-education-button <?php echo $parent_slug === 'jyotish-courses' ? 'rr-education-button--light' : ''; ?>" href="<?php echo esc_url($external_url); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html($external_label); ?> <span aria-hidden="true">↗</span></a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>

  <section class="rr-education-section" aria-labelledby="rr-education-entry-content-title">
    <div class="rr-education-container rr-education-row">
      <div class="rr-education-row__intro">
        <p class="rr-eyebrow rr-education-eyebrow">Details</p>
        <h2 id="rr-education-entry-content-title"><?php echo esc_html($item_kind === 'past-session' ? 'Event archive' : 'About this ' . strtolower($entry_label)); ?></h2>
      </div>
      <div class="rr-education-row__content">
        <?php echo apply_filters('the_content', $entry->post_content); ?>
        <?php if ($source_url && $source_url !== $external_url) : ?>
          <p><a class="rr-education-text-link" href="<?php echo esc_url($source_url); ?>" target="_blank" rel="noopener noreferrer">View source</a></p>
        <?php endif; ?>
      </div>
    </div>
  </section>
</main>
