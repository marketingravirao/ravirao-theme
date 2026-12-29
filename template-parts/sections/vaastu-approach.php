<?php if (!defined('ABSPATH')) { exit; } ?>
<section class="residential-vaastu__section residential-vaastu__section--cream residential-vaastu__approach" aria-labelledby="residential-vaastu-approach-title">
  <div class="residential-vaastu__container residential-vaastu__approach-layout">
    <div>
      <p class="rr-eyebrow residential-vaastu__eyebrow">05 / The expert behind the consultation</p>
      <h2 class="residential-vaastu__title" id="residential-vaastu-approach-title">Dr. Ravi Rao’s Approach</h2>
      <?php foreach ($args['paragraphs'] as $paragraph) : ?>
        <p class="residential-vaastu__text"><?php echo esc_html($paragraph); ?></p>
      <?php endforeach; ?>
      <ol class="residential-vaastu__steps">
        <?php foreach ($args['steps'] as $index => [$title, $description]) : ?>
          <li><b class="residential-vaastu__step-number"><?php echo esc_html(sprintf('%02d', $index + 1)); ?></b><div><strong class="residential-vaastu__step-title"><?php echo esc_html($title); ?></strong><span class="residential-vaastu__step-description"><?php echo esc_html($description); ?></span></div></li>
        <?php endforeach; ?>
      </ol>
      <div class="residential-vaastu__expert">
        <img src="<?php echo esc_url(get_theme_file_uri('/assets/images/homepage-design/dr-ravi-rao.webp')); ?>" alt="<?php esc_attr_e('Dr. Ravi Rao', 'ravirao-theme'); ?>" loading="lazy" width="1000" height="1000">
        <span><?php echo esc_html($args['expert']); ?> <a href="<?php echo esc_url($args['expert_url'] ?? home_url('/about-us/about-dr-ravi-rao/')); ?>"><?php echo esc_html($args['expert_link_label'] ?? 'About Dr. Rao'); ?></a></span>
      </div>
    </div>
    <figure class="residential-vaastu__approach-visual">
      <img src="<?php echo esc_url($args['image']); ?>" alt="<?php echo esc_attr($args['alt']); ?>" loading="lazy" width="<?php echo esc_attr($args['width']); ?>" height="<?php echo esc_attr($args['height']); ?>">
      <figcaption><?php echo esc_html($args['caption']); ?></figcaption>
    </figure>
  </div>
</section>
