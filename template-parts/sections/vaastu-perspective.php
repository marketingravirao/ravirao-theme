<?php if (!defined('ABSPATH')) { exit; } ?>
<section class="residential-vaastu__section residential-vaastu__perspective" aria-labelledby="residential-vaastu-perspective-title">
  <div class="residential-vaastu__container residential-vaastu__perspective-layout">
    <div class="residential-vaastu__perspective-copy">
      <p class="rr-eyebrow residential-vaastu__eyebrow"><?php echo esc_html($args['eyebrow'] ?? '01 / The perspective'); ?></p>
      <h2 class="residential-vaastu__title" id="residential-vaastu-perspective-title"><?php echo wp_kses($args['title'], ['em' => []]); ?></h2>
      <?php foreach ($args['paragraphs'] as $paragraph) : ?>
        <p class="residential-vaastu__text"><?php echo esc_html($paragraph); ?></p>
      <?php endforeach; ?>
    </div>
    <figure class="residential-vaastu__feature">
      <img src="<?php echo esc_url($args['image']); ?>" alt="<?php echo esc_attr($args['alt']); ?>" loading="lazy" width="<?php echo esc_attr($args['width']); ?>" height="<?php echo esc_attr($args['height']); ?>">
      <figcaption><?php echo wp_kses($args['caption'], ['span' => ['aria-hidden' => true]]); ?></figcaption>
    </figure>
  </div>
</section>
