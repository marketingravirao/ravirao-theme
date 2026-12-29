<?php
if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('ravirao_journal_get_field_value')) {
    function ravirao_journal_get_field_value($field_name, $post_id, $legacy_meta_key = '') {
        $value = function_exists('get_field')
            ? get_field($field_name, $post_id)
            : get_post_meta($post_id, $field_name, true);
        if ($value !== null && $value !== false && $value !== '') {
            return $value;
        }

        return $legacy_meta_key ? get_post_meta($post_id, $legacy_meta_key, true) : $value;
    }
}

if (!function_exists('ravirao_journal_order_filter_terms')) {
    function ravirao_journal_order_filter_terms($terms, $preferred_order) {
        if (!is_array($terms)) {
            return $terms;
        }

        $positions = array_flip($preferred_order);
        usort($terms, function ($first, $second) use ($positions) {
            $first_position = isset($positions[$first->slug]) ? $positions[$first->slug] : PHP_INT_MAX;
            $second_position = isset($positions[$second->slug]) ? $positions[$second->slug] : PHP_INT_MAX;
            if ($first_position !== $second_position) {
                return $first_position < $second_position ? -1 : 1;
            }

            return strcasecmp($first->name, $second->name);
        });

        return $terms;
    }
}

if (!function_exists('ravirao_journal_filter_type_label')) {
    function ravirao_journal_filter_type_label($term) {
        $labels = [
            'article' => __('Articles', 'ravirao-theme'),
            'news' => __('News', 'ravirao-theme'),
            'press' => __('Press and interviews', 'ravirao-theme'),
            'video' => __('Videos', 'ravirao-theme'),
            'photo-album' => __('Photo albums', 'ravirao-theme'),
        ];

        return isset($labels[$term->slug]) ? $labels[$term->slug] : $term->name;
    }
}

if (!function_exists('ravirao_journal_type_slug')) {
    function ravirao_journal_type_slug($post_id) {
        $terms = get_the_terms($post_id, 'journal_type');
        return $terms && !is_wp_error($terms) ? $terms[0]->slug : '';
    }
}

if (!function_exists('ravirao_journal_type_label')) {
    function ravirao_journal_type_label($post_id) {
        $terms = get_the_terms($post_id, 'journal_type');
        return $terms && !is_wp_error($terms) ? $terms[0]->name : '';
    }
}

if (!function_exists('ravirao_journal_topics')) {
    function ravirao_journal_topics($post_id) {
        $terms = get_the_terms($post_id, 'journal_topic');
        if (!$terms || is_wp_error($terms)) {
            return '';
        }

        return implode(' · ', wp_list_pluck($terms, 'name'));
    }
}

if (!function_exists('ravirao_journal_get_video_embed')) {
    function ravirao_journal_get_video_embed($url) {
        $url = trim((string) $url);
        if (preg_match('~(?:youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $url, $matches)) {
            return 'https://www.youtube-nocookie.com/embed/' . rawurlencode($matches[1]);
        }

        if (preg_match('~(?:vimeo\.com/(?:video/)?)(\d+)~', $url, $matches)) {
            return 'https://player.vimeo.com/video/' . rawurlencode($matches[1]);
        }

        return '';
    }
}

if (!function_exists('ravirao_gallery_section')) {
    function ravirao_gallery_section($post_id) {
        $section = (string) get_post_meta($post_id, 'gallery_section', true);
        if (in_array($section, ['industry', 'temples', 'events', 'travels'], true)) {
            return $section;
        }
        if (has_term('industrial-vaastu', 'journal_topic', $post_id)) {
            return 'industry';
        }
        if (has_term('temple-vaastu', 'journal_topic', $post_id)) {
            return 'temples';
        }

        return 'events';
    }
}

if (!function_exists('ravirao_gallery_caption')) {
    function ravirao_gallery_caption($post_id) {
        $hidden = metadata_exists('post', $post_id, 'gallery_show_caption') && !get_post_meta($post_id, 'gallery_show_caption', true);

        return $hidden ? '' : get_the_title($post_id);
    }
}

if (!function_exists('ravirao_gallery_photo')) {
    function ravirao_gallery_photo($post_id, $class = '', $image_args = [], $group = 'gallery') {
        if (!has_post_thumbnail($post_id)) {
            return;
        }
        $caption = ravirao_gallery_caption($post_id);
        $alt = trim((string) get_post_meta(get_post_thumbnail_id($post_id), '_wp_attachment_image_alt', true));
        $alt = $alt !== '' ? $alt : get_the_title($post_id);
        $focus = get_post_meta($post_id, 'gallery_focus', true);
        $focus = is_numeric($focus) ? max(0, min(100, (int) $focus)) : 50;
        ?>
        <figure class="rrg-item <?php echo esc_attr($class); ?>">
          <button class="rrg-frame" type="button" data-rrj-image-popup="<?php echo esc_url(get_the_post_thumbnail_url($post_id, 'full')); ?>" data-rrj-image-alt="<?php echo esc_attr($alt); ?>" data-rrj-image-caption="<?php echo esc_attr($caption); ?>" data-rrj-image-group="<?php echo esc_attr($group); ?>" aria-label="<?php echo esc_attr(sprintf(__('View image: %s', 'ravirao-theme'), $alt)); ?>">
            <span class="rrg-photo" style="--rrg-focus: <?php echo esc_attr($focus); ?>%"><?php echo get_the_post_thumbnail($post_id, 'large', array_merge(['loading' => 'lazy', 'decoding' => 'async', 'alt' => $alt, 'sizes' => '(max-width: 760px) 92vw, 400px'], $image_args)); ?></span>
          </button>
          <?php if ($caption !== '') : ?><figcaption class="rrg-caption"><?php echo esc_html($caption); ?></figcaption><?php endif; ?>
        </figure>
        <?php
    }
}

if (!function_exists('ravirao_gallery_video')) {
    function ravirao_gallery_video($post_id, $with_title = true) {
        $url = ravirao_journal_get_field_value('gallery_video_url', $post_id, '_ravirao_gallery_video_url');
        $url = is_string($url) ? trim($url) : '';
        $embed = ravirao_journal_get_video_embed($url);
        $is_file = (bool) preg_match('~\.(mp4|webm)(?:[?#].*)?$~i', $url);
        $title = get_the_title($post_id);
        ?>
        <figure class="rrg-item rrg-item--film">
          <?php if ($embed || $is_file) : ?>
            <button class="rrg-frame" type="button" <?php echo $embed ? 'data-rrj-video-embed' : 'data-rrj-video-file'; ?>="<?php echo esc_url($embed ? $embed : $url); ?>" data-rrj-video-title="<?php echo esc_attr($title); ?>" aria-label="<?php echo esc_attr(sprintf(__('Play video: %s', 'ravirao-theme'), $title)); ?>">
              <span class="rrg-photo"><?php echo get_the_post_thumbnail($post_id, 'large', ['loading' => 'lazy', 'decoding' => 'async', 'alt' => '', 'sizes' => '(max-width: 760px) 92vw, 700px']); ?><span class="rrg-play" aria-hidden="true"></span></span>
            </button>
          <?php else : ?>
            <div class="rrg-frame rrg-frame--empty"><span class="rrg-photo"><span class="rrg-soon"><?php esc_html_e('Video link coming soon', 'ravirao-theme'); ?></span></span></div>
          <?php endif; ?>
          <?php if ($with_title) : ?><figcaption class="rrg-caption"><?php echo esc_html($title); ?></figcaption><?php endif; ?>
        </figure>
        <?php
    }
}

if (!function_exists('ravirao_gallery_query_ids')) {
    function ravirao_gallery_query_ids($type, $limit = -1) {
        return get_posts([
            'post_type' => 'gallery',
            'post_status' => 'publish',
            'posts_per_page' => $limit,
            'fields' => 'ids',
            'tax_query' => [['taxonomy' => 'journal_type', 'field' => 'slug', 'terms' => ['video'], 'operator' => $type === 'video' ? 'IN' : 'NOT IN']],
            'meta_query' => $type === 'video' ? [] : [['key' => '_thumbnail_id', 'compare' => 'EXISTS']],
            'orderby' => ['menu_order' => 'ASC', 'date' => 'DESC'],
        ]);
    }
}

if (!function_exists('ravirao_gallery_render_page')) {
    function ravirao_gallery_render_page() {
        $sections = [
            'industry' => ['Industry & Business', 'cream', 'grid'],
            'temples' => ['Temples & Rituals', 'red', 'feature'],
            'events' => ['Events & Recognition', 'navy', 'pair'],
            'travels' => ['Travels', 'cream', 'grid'],
        ];
        $lead = 0;
        $photos = [];
        foreach (ravirao_gallery_query_ids('photo') as $id) {
            if (!$lead && get_post_meta($id, 'gallery_featured', true) === '1') {
                $lead = $id;
                continue;
            }
            $photos[ravirao_gallery_section($id)][] = $id;
        }
        $films = ravirao_gallery_query_ids('video');
        $last_tone = 'navy';
        ?>
        <div class="rr-journal rrg-page">
          <section class="rrg-hero rrg-tone--navy<?php echo $lead ? ' rrg-hero--photo' : ''; ?>" aria-labelledby="rrj-gallery-title">
            <div class="rrg-wrap rrg-hero__inner">
              <div class="rrg-hero__copy">
                <p class="rrg-breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a> <span aria-hidden="true">/</span> <a href="<?php echo esc_url(get_post_type_archive_link('journal')); ?>">Journal</a> <span aria-hidden="true">/</span> <span>Gallery</span></p>
                <h1 id="rrj-gallery-title">The journey in <em>pictures and film</em></h1>
                <nav class="rrg-nav" aria-label="Gallery sections">
                  <?php foreach ($sections as $slug => $section) : if (!empty($photos[$slug])) : ?><a href="#<?php echo esc_attr($slug); ?>"><?php echo esc_html($section[0]); ?></a><?php endif; endforeach; ?>
                  <?php if ($films) : ?><a href="#films">Films</a><?php endif; ?>
                </nav>
              </div>
              <?php if ($lead) { ravirao_gallery_photo($lead, 'rrg-item--lead', ['loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(max-width: 900px) 92vw, 640px']); } ?>
            </div>
          </section>
          <?php foreach ($sections as $slug => $section) :
              if (empty($photos[$slug])) {
                  continue;
              }
              $ids = $photos[$slug];
              $last_tone = $section[1];
              $top = $section[2] === 'feature' && count($ids) >= 3 ? 3 : ($section[2] === 'pair' || count($ids) === 2 ? 2 : 0);
              ?>
            <section class="rrg-band rrg-tone--<?php echo esc_attr($section[1]); ?>" id="<?php echo esc_attr($slug); ?>">
              <div class="rrg-wrap">
                <div class="rrg-heading"><h2><?php echo esc_html($section[0]); ?></h2><?php if ($slug === 'travels') : ?><a href="<?php echo esc_url(get_post_type_archive_link('journal') . '#calendars'); ?>">See the Travel Calendar</a><?php endif; ?></div>
                <?php if ($top) : ?>
                  <div class="<?php echo $top === 3 ? 'rrg-feature' : 'rrg-grid rrg-grid--pair'; ?>"><?php foreach (array_slice($ids, 0, $top) as $id) { ravirao_gallery_photo($id, '', ['sizes' => '(max-width: 760px) 92vw, 700px']); } ?></div>
                <?php endif; ?>
                <?php if (count($ids) > $top) : ?>
                  <div class="rrg-grid"><?php foreach (array_slice($ids, $top) as $id) { ravirao_gallery_photo($id); } ?></div>
                <?php endif; ?>
              </div>
            </section>
          <?php endforeach; ?>
          <?php if ($films) : $first = array_shift($films); ?>
            <section class="rrg-films rrg-tone--<?php echo $last_tone === 'navy' ? 'cream' : 'navy'; ?>" id="films">
              <div class="rrg-wrap rrg-films__inner">
                <div class="rrg-films__copy">
                  <h2>Films</h2>
                  <p class="rrg-films__title"><?php echo esc_html(get_the_title($first)); ?></p>
                  <?php foreach ($films as $key => $id) :
                      if (trim((string) ravirao_journal_get_field_value('gallery_video_url', $id, '_ravirao_gallery_video_url')) !== '') {
                          continue;
                      }
                      unset($films[$key]);
                      ?>
                    <div class="rrg-films__next"><p><?php echo esc_html(get_the_title($id)); ?></p><span>Video link coming soon</span></div>
                  <?php endforeach; ?>
                </div>
                <?php ravirao_gallery_video($first, false); ?>
              </div>
              <?php if ($films) : ?><div class="rrg-wrap rrg-films__more"><?php foreach ($films as $id) { ravirao_gallery_video($id); } ?></div><?php endif; ?>
            </section>
          <?php endif; ?>
        </div>
        <?php
    }
}
