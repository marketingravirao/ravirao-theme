<?php
if (!defined('ABSPATH')) {
    exit;
}

$args = wp_parse_args($args ?? [], [
    'id' => 'featured-video',
    'heading_id' => 'video-title',
    'eyebrow' => '',
    'title' => 'Experience the Approach Behind the Vision',
    'description' => '',
    'youtube_id' => '',
    'play_label' => 'Watch the video',
    'poster_url' => '',
    'cta_label' => 'home_youtube_play',
    'section_class' => 'video-feature',
    'compact' => false,
    'caption' => '',
]);

if (!$args['youtube_id']) {
    return;
}

$poster_url = $args['poster_url'] ?: 'https://i.ytimg.com/vi/' . rawurlencode($args['youtube_id']) . '/maxresdefault.jpg';
?>
<section aria-labelledby="<?php echo esc_attr($args['heading_id']); ?>" class="<?php echo esc_attr($args['section_class']); ?>" id="<?php echo esc_attr($args['id']); ?>">
    <div class="wrap">
        <?php if ($args['eyebrow'] || $args['title'] || $args['description']) : ?>
            <div class="video-heading">
                <?php if ($args['eyebrow']) : ?><div class="rr-eyebrow eyebrow"><?php echo esc_html($args['eyebrow']); ?></div><?php endif; ?>
                <?php if ($args['title']) : ?>
                    <?php if ($args['compact']) : ?>
                        <h3 class="serif" id="<?php echo esc_attr($args['heading_id']); ?>"><?php echo esc_html($args['title']); ?></h3>
                    <?php else : ?>
                        <h2 class="serif" id="<?php echo esc_attr($args['heading_id']); ?>"><?php echo esc_html($args['title']); ?></h2>
                    <?php endif; ?>
                <?php endif; ?>
                <?php if ($args['description']) : ?>
                    <p><?php echo esc_html($args['description']); ?></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        <div class="video-frame" data-youtube-id="<?php echo esc_attr($args['youtube_id']); ?>">
            <button class="vf-poster" type="button"
                aria-label="Play video: <?php echo esc_attr($args['title']); ?>"
                data-cta="<?php echo esc_attr($args['cta_label']); ?>"
                style="background-image: linear-gradient(180deg, rgba(23,45,71,.25) 20%, rgba(11,31,58,.85)), url('<?php echo esc_url($poster_url); ?>')">
                <span class="vf-play"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"></path></svg></span>
                <span class="vf-label"><?php echo esc_html($args['play_label']); ?></span>
            </button>
        </div>
        <?php if ($args['caption']) : ?>
            <p class="video-caption"><?php echo esc_html($args['caption']); ?></p>
        <?php endif; ?>
    </div>
</section>
