<?php if (!defined('ABSPATH')) { exit; } ?>
<section class="residential-vaastu__section residential-vaastu__faq-section" aria-labelledby="residential-vaastu-faq-title">
  <div class="residential-vaastu__container residential-vaastu__faq">
    <p class="rr-eyebrow residential-vaastu__eyebrow"><?php echo esc_html($args['eyebrow'] ?? '06 / Questions'); ?></p>
    <h2 class="residential-vaastu__title" id="residential-vaastu-faq-title">Before you get in touch</h2>
    <?php foreach ($args['items'] as [$question, $answer]) : ?>
      <details class="residential-vaastu__faq-item">
        <summary class="residential-vaastu__faq-question"><?php echo esc_html($question); ?></summary>
        <p class="residential-vaastu__faq-answer"><?php echo esc_html($answer); ?></p>
      </details>
    <?php endforeach; ?>
    <p class="residential-vaastu__faq-cta"><a class="residential-vaastu__button" href="#business-enquiry"><?php echo esc_html($args['cta']); ?> <span aria-hidden="true">→</span></a></p>
  </div>
</section>
