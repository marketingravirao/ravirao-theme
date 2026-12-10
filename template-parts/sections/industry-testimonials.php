<?php
if (!defined('ABSPATH')) {
    exit;
}

$section_args = wp_parse_args($args ?? [], [
    'variant' => 'default',
    'id' => 'rr-industry-testimonials',
    'section_id' => '',
    'title' => 'What Industry Leaders Say About Dr. Rao’s Vaastu Expertise',
    'eyebrow' => '',
    'reveal_heading' => false,
    'cta_label' => '',
    'cta_tracking' => '',
    'exclude_reviewers' => [],
]);

$is_homepage = $section_args['variant'] === 'homepage-design';
if ($is_homepage) {
    $section_args['id'] = 'testimonials-heading';
    $section_args['section_id'] = 'testimonials';
    $section_args['title'] = 'Clients & architects on working with Dr. Rao';
    $section_args['eyebrow'] = '06 / Testimonials';
    $section_args['cta_label'] = 'Request a Private Consultation';
    $section_args['cta_tracking'] = 'home_testimonials_cta';
}

$testimonials = $is_homepage
    ? [
        [
            'title' => 'Results after Vaastu correction',
            'quote' => 'Before coming into contact with Dr. Rao our office had few clients and lesser inquiries. After we changed our office as per Dr. Rao’s instructions, we started getting more clients and lots of phone inquiries.',
            'name' => 'Manufacturer of Footwear',
            'role' => 'Industry client',
        ],
        [
            'title' => 'Business growth through branding',
            'quote' => 'When Dr. Rao saw our logo he felt there was a serious mismatch between our line of business and the colors and balance within the logo. After we adopted his suggestions, this change became very significant to our business fortunes.',
            'name' => 'Owner, Office Furniture Systems Design & Manufacturing',
            'role' => 'Client',
        ],
        [
            'title' => 'Expert guidance & clarity',
            'quote' => 'The best part of Dr. Rao, if I may say so, is three characteristics. The first is clarity in explaining Vaastu, the second is his convincing ability, and finally, his patient listening to our expectations.',
            'name' => 'Business Owner, BPO',
            'role' => 'Corporate client',
        ],
        [
            'title' => 'Architectural integrity with Astro-Vaastu',
            'quote' => 'As an architect, I have always appreciated how spatial planning impacts human well-being, and working alongside Dr. Ravi Rao in Ahmedabad in 2003 was a truly rewarding chapter in my career. Together, we collaborated on a wide spectrum of residential and large-scale industrial projects, including prestigious assignments for elite clients. Dr. Rao possesses a rare command over Astro-Vaastu, translating complex principles into practical, harmonious spatial solutions without compromising architectural integrity. Even over two decades later, I deeply value our association and wholeheartedly recommend him to anyone seeking authentic, insightful Vaastu consultation.',
            'name' => 'Mudassar Shaikh',
            'role' => 'Senior Healthcare Architect, INI Design Studio, Ahmedabad',
        ],
        [
            'title' => 'Clear, practical Vaastu guidance',
            'quote' => 'We had a wonderful experience with Dr. Rao while getting a Vaastu consultation done for both our house and office. He has a deep understanding. His guidance was clear, practical and thoughtful. What impressed us most was the confidence he gives through his advice. We are extremely satisfied with our entire experience. Thank you, Dr. Rao, for your valuable guidance and support! 🙏',
            'name' => 'Mrs. Jyoti Kediya',
            'role' => 'Residential and Office Client',
        ],
        [
            'title' => 'A kind-hearted, positive approach',
            'quote' => 'Excellent approach, a kind-hearted person, and very friendly staff. Despite being a very busy person, Dr. Rao always maintains such a positive approach. I personally thank him and his entire office team.',
            'name' => 'Mr. Nilesh Rajanikant Desai',
            'role' => 'Director and Honorary Joint Secretary, Managing Committee, Karnavati Club, Ahmedabad',
        ],
    ]
    : [
        [
            'title' => 'Results After Vaastu Correction',
            'quote' => '“Before coming into contact with Dr. Rao our office had few clients and lesser inquiries. After we changed our office as per Dr. Rao’s instructions, we started getting more clients and lots of phone inquiries.”',
            'name' => 'Manufacturer of Footwear',
            'role' => 'Industry Client',
        ],
        [
            'title' => 'Business Growth Through Branding',
            'quote' => '“When Dr. Rao saw our logo he felt there was a serious mismatch between our line of business and the colors and balance within the logo. After we adopted his suggestions, this change became very significant to our business fortunes.”',
            'name' => 'Owner of Office Furniture Systems',
            'role' => 'Design/Manufacturing Client',
        ],
        [
            'title' => 'Expert Guidance & Clarity',
            'quote' => '“The best part of Dr. Rao, if I may say so, is three characteristics. The first is clarity in explaining Vaastu, the second is his convincing ability, and finally, his patient listening to our expectations.”',
            'name' => 'Business Owner of BPO',
            'role' => 'Corporate Client',
        ],
        [
            'title' => 'Architectural Integrity With Astro-Vaastu',
            'quote' => '“As an architect, I have always appreciated how spatial planning impacts human well-being, and working alongside Dr. Ravi Rao in Ahmedabad in 2003 was a truly rewarding chapter in my career. Together, we collaborated on a wide spectrum of residential and large-scale industrial projects, including prestigious assignments for elite clients. Dr. Rao possesses a rare command over Astro-Vaastu, translating complex principles into practical, harmonious spatial solutions without compromising architectural integrity. Even over two decades later, I deeply value our association and wholeheartedly recommend him to anyone seeking authentic, insightful Vaastu consultation.”',
            'name' => 'Mudassar Shaikh',
            'role' => 'Senior Healthcare Architect, INI Design Studio, Ahmedabad',
        ],
        [
            'title' => 'Clear, Practical Vaastu Guidance',
            'quote' => '“We had a wonderful experience with Dr. Rao while getting a Vaastu consultation done for both our house and office. He has a deep understanding. His guidance was clear, practical and thoughtful. What impressed us most was the confidence he gives through his advice. We are extremely satisfied with our entire experience. Thank you, Dr. Rao, for your valuable guidance and support! 🙏”',
            'name' => 'Mrs. Jyoti Kediya',
            'role' => 'Residential and Office Client',
        ],
        [
            'title' => 'A Kind-Hearted, Positive Approach',
            'quote' => '“Excellent approach, a kind-hearted person, and very friendly staff. Despite being a very busy person, Dr. Rao always maintains such a positive approach. I personally thank him and his entire office team.”',
            'name' => 'Mr. Nilesh Rajanikant Desai',
            'role' => 'Director and Honorary Joint Secretary, Managing Committee, Karnavati Club, Ahmedabad',
        ],
    ];

if ($section_args['exclude_reviewers']) {
    $testimonials = array_filter($testimonials, static function ($testimonial) use ($section_args) {
        return !in_array($testimonial['name'], $section_args['exclude_reviewers'], true);
    });
}

// Reviews are shown in a Swiper slider (see ravirao_theme_enqueue_reviews_slider() in functions.php).
ravirao_theme_enqueue_reviews_slider();

?>
<section class="rr-reviews"<?php if ($section_args['section_id']) : ?> id="<?php echo esc_attr($section_args['section_id']); ?>"<?php endif; ?>
  aria-labelledby="<?php echo esc_attr($section_args['id']); ?>">
  <div class="rr-reviews__inner">
    <header class="rr-reviews__heading"<?php if ($section_args['reveal_heading']) : ?> data-reveal<?php endif; ?>>
      <?php if ($section_args['eyebrow']) : ?>
        <p class="rr-eyebrow rr-eyebrow--light"><?php echo esc_html($section_args['eyebrow']); ?></p>
      <?php endif; ?>
      <h2 class="rr-reviews__title serif" id="<?php echo esc_attr($section_args['id']); ?>"><?php echo esc_html($section_args['title']); ?></h2>
    </header>

    <div class="rr-reviews-slider" data-rr-reviews-slider>
      <div class="swiper rr-reviews-slider__viewport">
        <div class="swiper-wrapper">
          <?php foreach ($testimonials as $testimonial) : ?>
            <article class="rr-reviews__card swiper-slide">
              <span class="rr-reviews__mark" aria-hidden="true">“</span>
              <p class="rr-reviews__card-title"><?php echo esc_html($testimonial['title']); ?></p>
              <blockquote class="rr-reviews__quote">
                <span data-review-quote><?php echo esc_html($testimonial['quote']); ?></span>
                <button class="rr-review-read-more" type="button" aria-expanded="false" hidden><?php esc_html_e('Read more', 'ravirao-theme'); ?></button>
              </blockquote>
              <div class="rr-reviews__byline">
                <strong class="rr-reviews__name"><?php echo esc_html($testimonial['name']); ?></strong>
                <span class="rr-reviews__role"><?php echo esc_html($testimonial['role']); ?></span>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="rr-reviews-slider__controls">
        <button class="rr-reviews-slider__arrow rr-reviews-slider__prev" type="button" aria-label="<?php esc_attr_e('Previous review', 'ravirao-theme'); ?>">
          <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M15 5l-7 7 7 7" /></svg>
        </button>
        <div class="rr-reviews-slider__pagination"></div>
        <button class="rr-reviews-slider__arrow rr-reviews-slider__next" type="button" aria-label="<?php esc_attr_e('Next review', 'ravirao-theme'); ?>">
          <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M9 5l7 7-7 7" /></svg>
        </button>
      </div>
    </div>

    <?php if ($section_args['cta_label']) : ?>
      <div class="rr-reviews__actions">
        <a class="rr-reviews__cta" href="#business-enquiry"<?php if ($section_args['cta_tracking']) : ?> data-cta="<?php echo esc_attr($section_args['cta_tracking']); ?>"<?php endif; ?>>
          <?php echo esc_html($section_args['cta_label']); ?> <span aria-hidden="true">→</span>
        </a>
      </div>
    <?php endif; ?>
  </div>
</section>
