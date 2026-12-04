<?php
if (!defined('ABSPATH')) {
    exit;
}

function ravirao_education_register_cpt() {
    register_post_type('education', [
        'labels' => [
            'name' => __('Education', 'ravirao-theme'),
            'singular_name' => __('Education Page', 'ravirao-theme'),
            'add_new_item' => __('Add Education Subpage', 'ravirao-theme'),
            'edit_item' => __('Edit Education Subpage', 'ravirao-theme'),
            'view_item' => __('View Education Subpage', 'ravirao-theme'),
            'search_items' => __('Search Education', 'ravirao-theme'),
            'not_found' => __('No Education subpages found.', 'ravirao-theme'),
            'all_items' => __('All Education Subpages', 'ravirao-theme'),
            'menu_name' => __('Education', 'ravirao-theme'),
        ],
        'public' => true,
        'hierarchical' => true,
        'show_in_rest' => true,
        'has_archive' => false,
        'rewrite' => ['slug' => 'education', 'with_front' => false, 'hierarchical' => true],
        'menu_icon' => 'dashicons-welcome-learn-more',
        'supports' => ['title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions', 'custom-fields'],
    ]);
}
add_action('init', 'ravirao_education_register_cpt', 0);

function ravirao_education_get_overview_page() {
    $overview_pages = get_posts([
        'post_type' => 'page',
        'post_status' => 'publish',
        'posts_per_page' => 1,
        'meta_key' => '_wp_page_template',
        'meta_value' => 'templates/education.php',
    ]);

    if ($overview_pages) {
        return $overview_pages[0];
    }

    $overview_page = get_page_by_path('education', OBJECT, 'page');
    return $overview_page && $overview_page->post_status === 'publish' ? $overview_page : null;
}

function ravirao_education_ensure_overview_page() {
    $overview_page = ravirao_education_get_overview_page();
    if (!$overview_page) {
        $overview_page_id = wp_insert_post([
            'post_type' => 'page',
            'post_status' => 'publish',
            'post_title' => 'Education',
            'post_name' => 'education',
        ], true);

        if (is_wp_error($overview_page_id)) {
            error_log('Education overview page could not be created: ' . $overview_page_id->get_error_message());
            return false;
        }
        if (!$overview_page_id) {
            error_log('Education overview page could not be created: wp_insert_post returned no page ID.');
            return false;
        }

        $overview_page = get_post($overview_page_id);
    }

    if (!$overview_page) {
        error_log('Education overview page could not be loaded after creation.');
        return false;
    }

    update_post_meta($overview_page->ID, '_wp_page_template', 'templates/education.php');
    return $overview_page;
}

function ravirao_education_overview_url() {
    return home_url('/education/');
}

function ravirao_education_register_overview_route() {
    add_rewrite_rule('^education/?$', 'index.php?ravirao_education_overview=1', 'top');
}
add_action('init', 'ravirao_education_register_overview_route', 2);

function ravirao_education_query_vars($query_vars) {
    $query_vars[] = 'ravirao_education_overview';
    return $query_vars;
}
add_filter('query_vars', 'ravirao_education_query_vars');

function ravirao_education_resolve_overview_route($query_vars) {
    if (empty($query_vars['ravirao_education_overview'])) {
        return $query_vars;
    }

    $overview_page = ravirao_education_ensure_overview_page();
    if ($overview_page) {
        $query_vars['page_id'] = $overview_page->ID;
    } else {
        $query_vars['error'] = '404';
    }

    return $query_vars;
}
add_filter('request', 'ravirao_education_resolve_overview_route');

function ravirao_education_preserve_overview_route($redirect_url, $requested_url) {
    if (get_query_var('ravirao_education_overview')) {
        return false;
    }

    return $redirect_url;
}
add_filter('redirect_canonical', 'ravirao_education_preserve_overview_route', 10, 2);

function ravirao_education_register_taxonomy() {
    register_taxonomy('education_section', 'education', [
        'labels' => [
            'name' => __('Education Sections', 'ravirao-theme'),
            'singular_name' => __('Education Section', 'ravirao-theme'),
            'menu_name' => __('Education Sections', 'ravirao-theme'),
            'add_new_item' => __('Add Education Section', 'ravirao-theme'),
        ],
        'public' => true,
        'show_in_rest' => true,
        'hierarchical' => true,
        'show_admin_column' => true,
        'rewrite' => false,
    ]);
}
add_action('init', 'ravirao_education_register_taxonomy', 1);

function ravirao_education_redirect_section_archives() {
    if (!is_tax('education_section')) {
        return;
    }

    $term = get_queried_object();
    if (!($term instanceof WP_Term)) {
        return;
    }

    $section_page = get_page_by_path($term->slug, OBJECT, 'education');
    if (!$section_page || $section_page->post_status !== 'publish' || (int) $section_page->post_parent !== 0) {
        return;
    }

    $section_url = get_permalink($section_page);
    if (!$section_url || is_wp_error($section_url)) {
        return;
    }

    wp_safe_redirect($section_url, 301);
    exit;
}
add_action('template_redirect', 'ravirao_education_redirect_section_archives', 1);

function ravirao_education_seed_sections() {
    $sections = [
        'jyotish-courses' => 'Jyotish Courses',
        'vaastu-courses' => 'Vaastu Courses',
        'workshops-seminars' => 'Workshops & Seminars',
    ];
    foreach ($sections as $slug => $name) {
        if (!term_exists($slug, 'education_section')) {
            wp_insert_term($name, 'education_section', ['slug' => $slug]);
        }
    }
}
add_action('init', 'ravirao_education_seed_sections', 11);

function ravirao_education_register_meta() {
    $meta_keys = [
        '_education_template_kind',
        '_education_item_kind',
        '_education_parent_slug',
        '_education_item_date',
        '_education_item_format',
        '_education_item_duration',
        '_education_item_time',
        '_education_item_external_url',
        '_education_source_url',
        '_education_hero_eyebrow',
        '_education_hero_title',
        '_education_hero_lead',
        '_education_hero_description',
        '_education_primary_cta_label',
        '_education_primary_cta_url',
        '_education_secondary_cta_label',
        '_education_secondary_cta_url',
        '_education_external_url',
        '_education_external_label',
        '_education_highlights_json',
        '_education_coverage_title',
        '_education_coverage_description',
        '_education_coverage_items_json',
        '_education_guidance_title',
        '_education_guidance_description',
        '_education_guidance_form',
        '_education_guidance_submit_label',
        '_education_enrol_title',
        '_education_enrol_description',
        '_education_enrol_cta_label',
        '_education_enrol_cta_url',
        '_education_teacher_title',
        '_education_teacher_text',
        '_education_teacher_link_label',
        '_education_teacher_link_url',
        '_education_overview_title',
        '_education_overview_description',
        '_education_overview_workshops_title',
        '_education_overview_workshops_description',
        '_education_overview_where_title',
        '_education_overview_where_left_title',
        '_education_overview_where_left_text',
        '_education_overview_where_right_title',
        '_education_overview_where_right_text',
    ];

    foreach ($meta_keys as $meta_key) {
        register_post_meta('education', $meta_key, [
            'type' => 'string',
            'single' => true,
            'show_in_rest' => true,
            'sanitize_callback' => function ($value, $key) {
                if (substr($key, -5) === '_json') {
                    return sanitize_textarea_field((string) $value);
                }
                if ($key === '_education_item_date') {
                    $normalized = ravirao_education_normalize_picker_value($value, 'date');
                    if (!is_string($value) || (trim($value) !== '' && $normalized === '')) {
                        error_log('Education metadata rejected an invalid session date.');
                    }
                    return $normalized;
                }
                if ($key === '_education_item_time') {
                    $normalized = ravirao_education_normalize_picker_value($value, 'time');
                    if (!is_string($value) || (trim($value) !== '' && $normalized === '')) {
                        error_log('Education metadata rejected an invalid session time.');
                    }
                    return $normalized;
                }
                if (strpos($key, 'url') !== false) {
                    return esc_url_raw((string) $value);
                }
                return wp_kses_post((string) $value);
            },
        ]);
    }

    if (function_exists('ravirao_education_overview_field_list')) {
        foreach (array_keys(ravirao_education_overview_field_list()) as $meta_key) {
            register_post_meta('page', $meta_key, [
                'type' => 'string',
                'single' => true,
                'show_in_rest' => true,
                'sanitize_callback' => function ($value) {
                    return wp_kses_post((string) $value);
                },
            ]);
        }
    }
}
add_action('init', 'ravirao_education_register_meta');

function ravirao_education_flush_rewrite_rules() {
    ravirao_education_register_cpt();
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'ravirao_education_flush_rewrite_rules');

function ravirao_education_add_meta_box() {
    add_meta_box(
        'ravirao-education-cpt-content',
        __('Education Subpage Content', 'ravirao-theme'),
        'ravirao_education_render_meta_box',
        'education',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes_education', 'ravirao_education_add_meta_box');

function ravirao_education_meta_field_list() {
    return [
        '_education_template_kind' => ['label' => 'Education entry type', 'type' => 'select'],
        '_education_item_kind' => ['label' => 'CPT listing type', 'type' => 'select'],
        '_education_item_date' => ['label' => 'Session date', 'type' => 'date'],
        '_education_item_format' => ['label' => 'Format', 'type' => 'text'],
        '_education_item_duration' => ['label' => 'Duration', 'type' => 'text'],
        '_education_item_time' => ['label' => 'Session time', 'type' => 'time'],
        '_education_item_external_url' => ['label' => 'External course/session URL', 'type' => 'url'],
        '_education_source_url' => ['label' => 'Source URL', 'type' => 'url'],
    ];
}

function ravirao_education_normalize_picker_value($value, $type) {
    if (!is_string($value)) {
        return '';
    }

    $value = trim(sanitize_text_field($value));
    if ($value === '') {
        return '';
    }

    if ($type === 'date') {
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            $parts = explode('-', $value);
            return checkdate((int) $parts[1], (int) $parts[2], (int) $parts[0]) ? $value : '';
        }

        foreach (['!j F Y', '!F j, Y', '!Y/m/d'] as $format) {
            $date = DateTimeImmutable::createFromFormat($format, $value, wp_timezone());
            if ($date && $date->format(substr($format, 1)) === $value) {
                return $date->format('Y-m-d');
            }
        }

        return '';
    }

    if ($type === 'time') {
        if (preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $value)) {
            return $value;
        }

        foreach (['!g:i A', '!g:i a', '!H:i:s'] as $format) {
            $time = DateTimeImmutable::createFromFormat($format, $value, wp_timezone());
            if ($time && $time->format(substr($format, 1)) === $value) {
                return $time->format('H:i');
            }
        }
    }

    return '';
}

function ravirao_education_format_date($value) {
    $picker_value = ravirao_education_normalize_picker_value($value, 'date');
    if ($picker_value === '') {
        return $value;
    }

    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $picker_value, wp_timezone());
    return $date ? $date->format('j F Y') : $value;
}

function ravirao_education_format_time($value) {
    $picker_value = ravirao_education_normalize_picker_value($value, 'time');
    if ($picker_value === '') {
        return $value;
    }

    $time = DateTimeImmutable::createFromFormat('!H:i', $picker_value, wp_timezone());
    return $time ? $time->format('g:i A') : $value;
}

function ravirao_education_listing_section_for_kind($item_kind) {
    $sections = [
        'course' => 'jyotish-courses',
        'resource' => 'vaastu-courses',
        'workshop' => 'workshops-seminars',
        'past-session' => 'workshops-seminars',
    ];

    return isset($sections[$item_kind]) ? $sections[$item_kind] : '';
}

function ravirao_education_sync_listing_entry($post_id) {
    $item_kind = get_post_meta($post_id, '_education_item_kind', true);
    $section_slug = ravirao_education_listing_section_for_kind($item_kind);
    if ($section_slug === '') {
        return true;
    }

    $section_page = get_page_by_path($section_slug, OBJECT, 'education');
    if (!$section_page || $section_page->post_status !== 'publish') {
        error_log(sprintf('Education listing %d has no published parent for section "%s".', $post_id, $section_slug));
        return false;
    }

    $term_result = wp_set_object_terms($post_id, $section_slug, 'education_section', false);
    if (is_wp_error($term_result)) {
        error_log(sprintf('Education listing %d could not be assigned to section "%s".', $post_id, $section_slug));
        return false;
    }

    update_post_meta($post_id, '_education_template_kind', 'listing');
    update_post_meta($post_id, '_education_parent_slug', $section_slug);

    if ((int) get_post_field('post_parent', $post_id) !== (int) $section_page->ID) {
        $updated_post_id = wp_update_post([
            'ID' => $post_id,
            'post_parent' => $section_page->ID,
        ], true);
        if (is_wp_error($updated_post_id)) {
            error_log(sprintf('Education listing %d could not be parented to section "%s".', $post_id, $section_slug));
            return false;
        }
    }

    return true;
}

function ravirao_education_render_meta_box($post) {
    wp_nonce_field('ravirao_education_save_meta', 'ravirao_education_meta_nonce');
    echo '<div class="ravirao-education-meta-grid">';
    foreach (ravirao_education_meta_field_list() as $key => $field) {
        $value = get_post_meta($post->ID, $key, true);
        if ($field['type'] === 'date' || $field['type'] === 'time') {
            $value = ravirao_education_normalize_picker_value($value, $field['type']);
        }
        echo '<p><label for="' . esc_attr(ltrim($key, '_')) . '"><strong>' . esc_html($field['label']) . '</strong></label>';
        $id = esc_attr(ltrim($key, '_'));
        if ($field['type'] === 'textarea') {
            echo '<textarea class="widefat" rows="5" id="' . $id . '" name="' . esc_attr($key) . '">' . esc_textarea($value) . '</textarea>';
        } elseif ($field['type'] === 'select') {
            echo '<select class="widefat" id="' . $id . '" name="' . esc_attr($key) . '">';
            if ($key === '_education_template_kind') {
                $options = ['subpage' => 'Education subpage', 'listing' => 'CPT listing item'];
            } elseif ($key === '_education_item_kind') {
                $options = [
                    '' => 'Select listing type',
                    'course' => 'Course',
                    'resource' => 'Study resource',
                    'workshop' => 'Workshop/Seminar',
                    'past-session' => 'Past session',
                ];
            } else {
                $options = ['none' => 'No guidance form', 'vaastu' => 'Vaastu guidance form', 'jyotish' => 'Jyotish guidance form', 'workshop-register' => 'Workshop registration form', 'workshop-request' => 'Workshop/course request form'];
            }
            foreach ($options as $option_value => $option_label) {
                echo '<option value="' . esc_attr($option_value) . '" ' . selected($value, $option_value, false) . '>' . esc_html($option_label) . '</option>';
            }
            echo '</select>';
        } else {
            echo '<input class="widefat" type="' . esc_attr($field['type']) . '" id="' . $id . '" name="' . esc_attr($key) . '" value="' . esc_attr($value) . '">';
        }
        echo '</p>';
    }
    echo '</div>';
}

function ravirao_education_save_meta($post_id) {
    static $saving_meta = false;
    if ($saving_meta) {
        return;
    }
    if (!isset($_POST['ravirao_education_meta_nonce']) || !wp_verify_nonce(wp_unslash($_POST['ravirao_education_meta_nonce']), 'ravirao_education_save_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $saving_meta = true;
    foreach (ravirao_education_meta_field_list() as $key => $field) {
        if (!array_key_exists($key, $_POST)) {
            continue;
        }
        $value = wp_unslash($_POST[$key]);
        if ($field['type'] === 'date' || $field['type'] === 'time') {
            if (!is_string($value)) {
                error_log(sprintf('Education metadata rejected a non-string value for %s.', $key));
                continue;
            }
            $raw_value = trim(sanitize_text_field($value));
            $value = ravirao_education_normalize_picker_value($raw_value, $field['type']);
            if ($value === '' && $raw_value !== '') {
                error_log(sprintf('Education metadata rejected an invalid value for %s.', $key));
                continue;
            }
        } elseif ($field['type'] === 'textarea' && substr($key, -5) === '_json') {
            $value = sanitize_textarea_field($value);
        } elseif ($field['type'] === 'url') {
            $value = esc_url_raw($value);
        } else {
            $value = $field['type'] === 'textarea' ? wp_kses_post($value) : sanitize_text_field($value);
        }
        update_post_meta($post_id, $key, $value);
    }

    ravirao_education_sync_listing_entry($post_id);
    $saving_meta = false;
}
add_action('save_post_education', 'ravirao_education_save_meta');

function ravirao_education_migrate_listing_entries_once() {
    if (!current_user_can('manage_options')) {
        return;
    }

    $migration_option = 'ravirao_education_listing_associations_migrated_v1';
    if (get_option($migration_option)) {
        return;
    }

    $listing_ids = get_posts([
        'post_type' => 'education',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'fields' => 'ids',
        'meta_key' => '_education_item_kind',
    ]);

    $migration_complete = true;
    foreach ($listing_ids as $listing_id) {
        if (!ravirao_education_sync_listing_entry($listing_id)) {
            $migration_complete = false;
        }
    }

    if ($migration_complete) {
        update_option($migration_option, '1', false);
    }
}
add_action('admin_init', 'ravirao_education_migrate_listing_entries_once', 30);

function ravirao_education_meta_value($post_id, $key, $fallback = '') {
    $value = get_post_meta($post_id, $key, true);
    return $value !== '' ? $value : $fallback;
}

function ravirao_education_json_array($post_id, $key) {
    $value = get_post_meta($post_id, $key, true);
    $decoded = is_string($value) ? json_decode($value, true) : [];
    return is_array($decoded) ? $decoded : [];
}

function ravirao_education_get_listing_entries($item_kind, $parent_slug = '') {
    $meta_query = [
        ['key' => '_education_item_kind', 'value' => $item_kind, 'compare' => '='],
    ];
    $args = [
        'post_type' => 'education',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' => ['menu_order' => 'ASC', 'date' => 'ASC'],
        'meta_query' => $meta_query,
    ];
    if ($parent_slug !== '') {
        $args['tax_query'] = [
            [
                'taxonomy' => 'education_section',
                'field' => 'slug',
                'terms' => $parent_slug,
            ],
        ];
    }
    return get_posts($args);
}

function ravirao_education_seed_post($slug, $title, $template_kind, $meta) {
    $existing = get_page_by_path($slug, OBJECT, 'education');
    $post_id = $existing ? $existing->ID : 0;
    if (!$post_id) {
        $post_id = wp_insert_post([
            'post_type' => 'education',
            'post_status' => 'publish',
            'post_title' => $title,
            'post_name' => $slug,
        ]);
    }
    if (!$post_id || is_wp_error($post_id)) {
        return;
    }
    if (!isset($meta['_education_template_kind'])) {
        $meta['_education_template_kind'] = $template_kind;
    }
    if (isset($meta['post_excerpt'])) {
        $current_excerpt = get_the_excerpt($post_id);
        $previous_default_excerpt = 'Vedic astrology from the foundations of the birth chart to professional consulting. Four courses, taught online.';
        if ($current_excerpt === '' || $current_excerpt === $previous_default_excerpt) {
            wp_update_post(['ID' => $post_id, 'post_excerpt' => sanitize_text_field($meta['post_excerpt'])]);
        }
        unset($meta['post_excerpt']);
    }
    foreach ($meta as $key => $value) {
        if (get_post_meta($post_id, $key, true) === '') {
            update_post_meta($post_id, $key, $value);
        }
    }
    wp_set_object_terms($post_id, $slug, 'education_section', false);
    return $post_id;
}

function ravirao_education_seed_child_post($parent_slug, $slug, $title, $excerpt, $content, $item_kind, $meta = []) {
    $parent = get_page_by_path($parent_slug, OBJECT, 'education');
    if (!$parent) {
        return false;
    }

    $existing = get_page_by_path($parent_slug . '/' . $slug, OBJECT, 'education');
    if ($existing) {
        $post_id = $existing->ID;
        if ((int) $existing->post_parent !== (int) $parent->ID) {
            wp_update_post(['ID' => $post_id, 'post_parent' => $parent->ID]);
        }
    } else {
        $post_id = wp_insert_post([
            'post_type' => 'education',
            'post_status' => 'publish',
            'post_parent' => $parent->ID,
            'post_title' => $title,
            'post_name' => $slug,
            'post_excerpt' => $excerpt,
            'post_content' => $content,
        ], true);
    }

    if (!$post_id || is_wp_error($post_id)) {
        error_log(sprintf('Education child page "%s" could not be created.', $slug));
        return false;
    }

    $meta['_education_template_kind'] = 'listing';
    $meta['_education_item_kind'] = $item_kind;
    $meta['_education_parent_slug'] = $parent_slug;
    foreach ($meta as $key => $value) {
        if (get_post_meta($post_id, $key, true) === '' && $value !== '') {
            update_post_meta($post_id, $key, $value);
        }
    }

    $term_result = wp_set_object_terms($post_id, $parent_slug, 'education_section', false);
    if (is_wp_error($term_result)) {
        error_log(sprintf('Education child page "%s" could not be assigned to its section.', $slug));
        return false;
    }

    return $post_id;
}

function ravirao_education_seed_researched_children_once() {
    $seed_option = 'ravirao_education_researched_children_seeded_v1';
    if (get_option($seed_option) || !current_user_can('manage_options')) {
        return;
    }

    $course_catalog_url = 'https://onlineastrologyclasses.com/our-courses/';
    $jyotish_courses = [
        [
            'vedic-astrology-foundation',
            'Vedic Astrology Foundation',
            'An introductory programme covering the basic Jyotish framework, from signs, planets and houses to nakshatras and chart reading.',
            '<p>This beginner course introduces the building blocks used in Vedic astrology and develops a foundation for reading a birth chart. The provider currently describes a six-month access period and 14 video lessons, with learning resources and an assessment.</p><p>Confirm current access, certification and enrolment terms directly with Online Astrology Classes.</p>',
            'https://onlineastrologyclasses.com/vedic-astrology-foundation-1/',
            'Six-month access',
        ],
        [
            'basic-astrology',
            'Basic Astrology',
            'A next step in chart study, with attention to chart structure, planetary strengths, aspects and introductory prediction.',
            '<p>The provider presents Basic Astrology as an intermediate learning track. Its published course overview describes structured chart analysis, planetary strengths, aspects and fundamental predictive methods.</p><p>Check the provider site for the current syllabus, schedule and enrolment details.</p>',
            $course_catalog_url,
            '',
        ],
        [
            'advanced-astrology',
            'Advanced Astrology',
            'An advanced study track focused on predictive synthesis through dashas, divisional charts and transits.',
            '<p>The provider positions this track for learners progressing beyond introductory chart work. Published topics include Dasha interpretation, divisional charts and transits, brought together for predictive analysis.</p><p>Check the provider site for current prerequisites and enrolment details.</p>',
            $course_catalog_url,
            '',
        ],
        [
            'panchanga-muhurtha',
            'Panchanga & Muhurtha',
            'A study of the five Panchanga elements and how traditional Muhurtha principles are used to assess timing.',
            '<p>This course covers Tithi, Vaara, Nakshatra, Yoga and Karana, then applies these concepts to the traditional selection of times for activities such as ceremonies, travel and business openings.</p><p>The provider currently lists three focused video lessons and six-month access. Confirm current course terms before enrolling.</p>',
            'https://onlineastrologyclasses.com/panchanga-muhurtha/',
            'Six-month access',
        ],
        [
            'tajika-system',
            'Tajika System',
            'An introduction to annual chart interpretation using Solar Return, Muntha and Tajika combinations.',
            '<p>The provider describes this course as a study of annual prediction. Its published outline highlights Solar Return charts, Muntha and Tajika yogas as tools used in that tradition.</p><p>Visit the provider for the current syllabus and enrolment information.</p>',
            'https://onlineastrologyclasses.com/tajika-system-1/',
            '',
        ],
        [
            'medical-astrology',
            'Medical Astrology',
            'A Jyotish study of traditional chart factors associated with health themes, planetary periods and recovery.',
            '<p>The provider presents this subject through the traditional astrological interpretation of planets, houses and dashas in relation to health themes.</p><p>This is educational content, not medical advice or a substitute for diagnosis or treatment by a qualified health professional.</p>',
            'https://onlineastrologyclasses.com/medical-astrology-1/',
            '',
        ],
        [
            'horary-astrology',
            'Horary Astrology',
            'An introduction to Prashna chart interpretation for questions considered within the horary tradition.',
            '<p>This course focuses on the traditional Prashna approach: framing a question, examining the corresponding chart and interpreting its astrological factors.</p><p>Visit the provider for the current syllabus and enrolment information.</p>',
            'https://onlineastrologyclasses.com/horary-astrology-1/',
            '',
        ],
        [
            'marriage-matching',
            'Marriage Matching',
            'A study of traditional Vedic compatibility methods, including Ashtakoota matching and Manglik considerations.',
            '<p>The provider outlines traditional matching concepts such as Ashtakoota and Manglik considerations. These methods are presented as part of Jyotish study and should not be treated as guarantees about a relationship.</p><p>Visit the provider for the current syllabus and enrolment information.</p>',
            'https://onlineastrologyclasses.com/marriage-matching/',
            '',
        ],
        [
            'numerology',
            'Numerology',
            'An introduction to number-based interpretation, including names, core number patterns and personal cycles.',
            '<p>The provider describes this programme as a self-paced study of number patterns, name analysis and predictive cycles, supported by guided learning materials.</p><p>Visit the provider for the current syllabus and enrolment information.</p>',
            'https://onlineastrologyclasses.com/numerology-1/',
            '',
        ],
        [
            'jaimini-astrology',
            'Jaimini Astrology',
            'A structured introduction to Jaimini principles, including Karakas, Chara Dashas and sign-based interpretation.',
            '<p>The provider describes this course through the Jaimini tradition, with topics including Karakas, Chara Dashas and sign-based methods of chart interpretation.</p><p>Visit the provider for the current syllabus and enrolment information.</p>',
            'https://onlineastrologyclasses.com/jaimini-astrology-1/',
            '',
        ],
        [
            'mundane-astrology',
            'Mundane Astrology',
            'An introduction to applying Jyotish frameworks to collective, national and world events.',
            '<p>The provider presents Mundane Astrology as the study of collective and national themes. Its course overview refers to interpreting broader social, economic and geopolitical developments through astrological frameworks.</p><p>Visit the provider for the current syllabus and enrolment information.</p>',
            'https://onlineastrologyclasses.com/mundane-astrology-1/',
            '',
        ],
        [
            'scientific-vedic-astrology-calculations',
            'Scientific Vedic Astrology Calculation Methods',
            'A course on the calculation methods used in chart construction and the assessment of planetary strength.',
            '<p>The provider describes this programme as a study of the mathematical methods behind chart casting, planetary strength and longevity calculations. The word “scientific” reflects the provider’s course title and should not be read as a claim of scientific consensus about astrology.</p><p>Visit the provider for the current syllabus and enrolment information.</p>',
            'https://onlineastrologyclasses.com/scientific-vedic-astrology-1/',
            '',
        ],
        [
            'predictive-astrology',
            'Predictive Astrology',
            'A deeper study of predictive synthesis, combining house interpretation, planetary strength, dashas and transits.',
            '<p>This course develops traditional predictive techniques by considering houses and planets alongside timing methods such as dashas and transits. The provider currently lists nine video lessons and six-month access.</p><p>Confirm current access and enrolment terms directly with Online Astrology Classes.</p>',
            'https://onlineastrologyclasses.com/predictive-astrology-1/',
            'Six-month access',
        ],
    ];

    $seed_complete = true;
    foreach ($jyotish_courses as [$slug, $title, $excerpt, $content, $url, $duration]) {
        if (!ravirao_education_seed_child_post('jyotish-courses', $slug, $title, $excerpt, $content, 'course', [
            '_education_item_duration' => $duration,
            '_education_item_format' => 'Online',
            '_education_item_external_url' => $url,
            '_education_source_url' => $url,
        ])) {
            $seed_complete = false;
        }
    }

    $vaastu_resources = [
        [
            'vaastu-purusha-and-site-context',
            'Vaastu Purusha and Site Context',
            'Explore the Vaastu Purusha concept and the relationship between a site’s natural setting and its planning.',
            '<p>Online Astrology Classes describes Dr. Ravi Rao’s book <em>Vaastu Shastra for Everyone</em> as covering the significance of Vaastu Purusha and the assessment of a site. This study page introduces those themes as learning topics; it does not represent a separately advertised course.</p>',
        ],
        [
            'terrain-selection-and-site-planning',
            'Terrain Selection and Site Planning',
            'An overview of terrain selection and the early site-planning considerations described in Dr. Ravi Rao’s Vaastu publication.',
            '<p>The published description of <em>Vaastu Shastra for Everyone</em> includes terrain selection and site planning. This page outlines those areas as subjects for study before design decisions are finalized; it is not a claim about a current course schedule.</p>',
        ],
        [
            'room-placement-and-case-studies',
            'Room Placement and Practical Case Studies',
            'Review room-placement principles and the use of practical case studies in the study of Vaastu Shastra.',
            '<p>Room placement and practical case studies are among the topics identified in the publisher’s description of Dr. Ravi Rao’s book <em>Vaastu Shastra for Everyone</em>. Use this page as a guide to the subject matter and contact the provider to confirm any current course offering.</p>',
        ],
    ];
    foreach ($vaastu_resources as [$slug, $title, $excerpt, $content]) {
        if (!ravirao_education_seed_child_post('vaastu-courses', $slug, $title, $excerpt, $content, 'resource', [
            '_education_item_format' => 'Study resource',
            '_education_item_external_url' => 'https://onlineastrologyclasses.com/',
            '_education_source_url' => 'https://onlineastrologyclasses.com/',
        ])) {
            $seed_complete = false;
        }
    }

    if (!ravirao_education_seed_child_post(
        'workshops-seminars',
        'wisdoms-of-vaastu-industrial-workshop-2023',
        'Wisdoms of Vaastu: Industrial Workshop (Archive)',
        'An archived two-day industrial Vaastu workshop listed for 24 June 2023 in Ahmedabad, focused on site and machinery planning.',
        '<p>The archived workshop page describes a two-day programme held on 24 June 2023 on S. G. Highway, Ahmedabad. Its published topics include industrial site selection, entrance direction, placement of heavy machinery and water boring, alongside lighting concepts and practical assignments.</p><p>This is a past event. No upcoming date or registration is implied.</p>',
        'past-session',
        [
            '_education_item_date' => '24 June 2023',
            '_education_item_format' => 'Past workshop',
            '_education_source_url' => 'https://raviraoworkshops.myriadsolutionz.com/',
        ]
    )) {
        $seed_complete = false;
    }

    if ($seed_complete) {
        update_option($seed_option, '1', false);
    }
}

function ravirao_education_trash_non_section_posts_once() {
    $cleanup_option = 'ravirao_education_non_section_posts_trashed';
    if (get_option($cleanup_option) || !current_user_can('manage_options')) {
        return;
    }

    $section_slugs = ['vaastu-courses', 'jyotish-courses', 'workshops-seminars'];
    $education_posts = get_posts([
        'post_type' => 'education',
        'post_status' => 'any',
        'posts_per_page' => -1,
        'fields' => 'ids',
    ]);

    $cleanup_complete = true;
    foreach ($education_posts as $education_post_id) {
        $post_slug = get_post_field('post_name', $education_post_id);
        if (in_array($post_slug, $section_slugs, true)) {
            continue;
        }

        if (!wp_trash_post($education_post_id)) {
            error_log(sprintf('Education cleanup could not trash post ID %d.', $education_post_id));
            $cleanup_complete = false;
        }
    }

    if ($cleanup_complete) {
        update_option($cleanup_option, '1', false);
    }
}

function ravirao_education_seed_content_once() {
    if (!current_user_can('manage_options')) {
        return;
    }

    ravirao_education_seed_post('vaastu-courses', 'Vaastu Courses', 'vaastu', [
        '_education_template_kind' => 'subpage',
        'post_excerpt' => 'The architectural science of direction and space, applied to homes, offices and factories.',
    ]);
    ravirao_education_seed_post('jyotish-courses', 'Jyotish Courses', 'jyotish', [
        '_education_template_kind' => 'subpage',
        'post_excerpt' => 'Vedic astrology from foundational chart reading to specialist topics and predictive methods, taught online.',
    ]);
    ravirao_education_seed_post('workshops-seminars', 'Workshops & Seminars', 'workshops', [
        '_education_template_kind' => 'subpage',
        'post_excerpt' => 'Single-day sessions for individuals, and seminars for teams and boards.',
    ]);

    ravirao_education_trash_non_section_posts_once();
    ravirao_education_seed_researched_children_once();

    $rewrite_option = 'ravirao_education_hierarchical_rewrites_flushed';
    if (!get_option($rewrite_option)) {
        flush_rewrite_rules(false);
        update_option($rewrite_option, '1', false);
    }

    ravirao_education_ensure_overview_page();

    $overview_rewrite_option = 'ravirao_education_overview_rewrite_flushed';
    if (!get_option($overview_rewrite_option)) {
        flush_rewrite_rules(false);
        update_option($overview_rewrite_option, '1', false);
    }

    update_option('ravirao_education_initial_content_seeded', '1', false);
}
add_action('admin_init', 'ravirao_education_seed_content_once', 20);

function ravirao_education_overview_field_list() {
    return [
        '_education_overview_title' => ['label' => 'Overview title', 'type' => 'text'],
        '_education_overview_description' => ['label' => 'Overview description', 'type' => 'textarea'],
        '_education_primary_cta_label' => ['label' => 'Hero CTA label', 'type' => 'text'],
        '_education_primary_cta_url' => ['label' => 'Hero CTA URL', 'type' => 'text'],
        '_education_overview_workshops_title' => ['label' => 'Workshops section title', 'type' => 'text'],
        '_education_overview_workshops_description' => ['label' => 'Workshops section description', 'type' => 'textarea'],
        '_education_overview_where_title' => ['label' => 'Where to find what title', 'type' => 'text'],
        '_education_overview_where_left_title' => ['label' => 'On ravirao.com title', 'type' => 'text'],
        '_education_overview_where_left_text' => ['label' => 'On ravirao.com text', 'type' => 'textarea'],
        '_education_overview_where_right_title' => ['label' => 'Course site title', 'type' => 'text'],
        '_education_overview_where_right_text' => ['label' => 'Course site text', 'type' => 'textarea'],
        '_education_teacher_title' => ['label' => 'Teacher section title', 'type' => 'text'],
        '_education_teacher_text' => ['label' => 'Teacher section text', 'type' => 'textarea'],
        '_education_teacher_link_label' => ['label' => 'Teacher link label', 'type' => 'text'],
        '_education_teacher_link_url' => ['label' => 'Teacher link URL', 'type' => 'url'],
    ];
}

function ravirao_education_add_overview_meta_box() {
    $screen = get_current_screen();
    if (!$screen || $screen->post_type !== 'page') {
        return;
    }
    $post_id = isset($_GET['post']) ? absint($_GET['post']) : 0;
    if (!$post_id) {
        return;
    }
    if (get_page_template_slug($post_id) !== 'templates/education.php') {
        return;
    }
    add_meta_box(
        'ravirao-education-overview-content',
        __('Education Overview Content', 'ravirao-theme'),
        'ravirao_education_render_overview_meta_box',
        'page',
        'normal',
        'high'
    );
}

function ravirao_education_render_overview_meta_box($post) {
    wp_nonce_field('ravirao_education_save_overview_meta', 'ravirao_education_overview_meta_nonce');
    echo '<div class="ravirao-education-meta-grid">';
    foreach (ravirao_education_overview_field_list() as $key => $field) {
        $value = get_post_meta($post->ID, $key, true);
        $id = esc_attr(ltrim($key, '_'));
        echo '<p><label for="' . $id . '"><strong>' . esc_html($field['label']) . '</strong></label>';
        if ($field['type'] === 'textarea') {
            echo '<textarea class="widefat" rows="4" id="' . $id . '" name="' . esc_attr($key) . '">' . esc_textarea($value) . '</textarea>';
        } else {
            echo '<input class="widefat" type="' . esc_attr($field['type']) . '" id="' . $id . '" name="' . esc_attr($key) . '" value="' . esc_attr($value) . '">';
        }
        echo '</p>';
    }
    echo '</div>';
}

function ravirao_education_save_overview_meta($post_id) {
    if (!isset($_POST['ravirao_education_overview_meta_nonce']) || !wp_verify_nonce(wp_unslash($_POST['ravirao_education_overview_meta_nonce']), 'ravirao_education_save_overview_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE || !current_user_can('edit_post', $post_id)) {
        return;
    }
    foreach (ravirao_education_overview_field_list() as $key => $field) {
        if (!array_key_exists($key, $_POST)) {
            continue;
        }
        $value = wp_unslash($_POST[$key]);
        $value = $field['type'] === 'textarea' ? wp_kses_post($value) : ($field['type'] === 'url' ? esc_url_raw($value) : sanitize_text_field($value));
        update_post_meta($post_id, $key, $value);
    }
}
add_action('save_post_page', 'ravirao_education_save_overview_meta');

function ravirao_education_nav_active_classes($classes, $item) {
    if (!is_singular('education') && !is_page_template('templates/education.php')) {
        return $classes;
    }
    $url = isset($item->url) ? (string) $item->url : '';
    if (preg_match('~/(education/?|education-[^/]*/?)$~', untrailingslashit($url))) {
        $classes[] = 'current-menu-ancestor';
        $classes[] = 'current-menu-parent';
    }
    return array_unique($classes);
}
add_filter('nav_menu_css_class', 'ravirao_education_nav_active_classes', 10, 2);

