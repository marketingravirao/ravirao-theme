<?php
if (!defined('ABSPATH')) { exit; }

if (!function_exists('ravirao_journal_register_content_types')) {
    require_once get_template_directory() . '/inc/journal-content.php';
}
require_once get_template_directory() . '/inc/education-content.php';
require_once get_template_directory() . '/inc/analytics.php';

define('RAVIRAO_THEME_VERSION', wp_get_theme()->get('Version'));

add_action('after_setup_theme', function () {
    load_theme_textdomain('ravirao-theme', get_template_directory() . '/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
    add_theme_support('custom-logo', ['height' => 80, 'width' => 240, 'flex-height' => true, 'flex-width' => true]);
    register_nav_menus([
        'primary' => __('Main Menu', 'ravirao-theme'),
        'footer' => __('Footer Menu', 'ravirao-theme'),
        'footer_consultations' => __('Footer Consultations Menu', 'ravirao-theme'),
    ]);
});

if (!defined('RAVIRAO_THEME_CONTACT_EMAIL')) {
    // Override in wp-config.php if the public contact address differs.
    define('RAVIRAO_THEME_CONTACT_EMAIL', 'office@ravirao.com');
}

/** Cache-bust local theme assets after changes, falling back to the theme version. */
function ravirao_theme_asset_version($relative_path) {
    $file = get_theme_file_path($relative_path);
    if (file_exists($file)) {
        $modified = filemtime($file);
        if ($modified !== false) {
            return (string) $modified;
        }
    }

    return RAVIRAO_THEME_VERSION;
}

function ravirao_theme_style($handle, $relative, $deps = []) {
    if (file_exists(get_theme_file_path($relative))) {
        wp_enqueue_style($handle, get_theme_file_uri($relative), $deps, ravirao_theme_asset_version($relative));
    }
}

function ravirao_theme_script($handle, $relative, $deps = []) {
    if (file_exists(get_theme_file_path($relative))) {
        wp_enqueue_script($handle, get_theme_file_uri($relative), $deps, ravirao_theme_asset_version($relative), true);
    }
}

/** True when the current page uses any of the given page templates (paths relative to the theme). */
function ravirao_theme_is_template(array $templates) {
    foreach ($templates as $template) {
        if (is_page_template($template)) {
            return true;
        }
    }
    return false;
}

/** GSAP + ScrollTrigger from cdnjs. Returns the handle to depend on. */
function ravirao_theme_enqueue_gsap() {
    $version = '3.13.0';
    $base = 'https://cdnjs.cloudflare.com/ajax/libs/gsap/' . $version . '/';
    wp_enqueue_script('ravirao-gsap', $base . 'gsap.min.js', [], $version, true);
    wp_enqueue_script('ravirao-scrolltrigger', $base . 'ScrollTrigger.min.js', ['ravirao-gsap'], $version, true);
    return 'ravirao-scrolltrigger';
}

function ravirao_theme_enqueue_media_viewer() {
    ravirao_theme_style('ravirao-theme-media-viewer', '/assets/css/media-viewer.css', ['ravirao-theme-base']);
    ravirao_theme_script('ravirao-theme-media-viewer', '/assets/js/media-viewer.js');
}

/**
 * Reviews slider (template-parts/sections/industry-testimonials.php): Swiper from cdnjs
 * plus the theme's slider styles and init script. Safe to call more than once.
 */
function ravirao_theme_enqueue_reviews_slider() {
    $version = '11.1.14';
    $base = 'https://cdnjs.cloudflare.com/ajax/libs/Swiper/' . $version . '/';
    wp_enqueue_style('ravirao-swiper', $base . 'swiper-bundle.min.css', [], $version);
    wp_enqueue_script('ravirao-swiper', $base . 'swiper-bundle.min.js', [], $version, true);
    ravirao_theme_style('ravirao-theme-reviews-slider', '/assets/css/reviews-slider.css', ['ravirao-theme-base', 'ravirao-swiper']);
    ravirao_theme_script('ravirao-theme-reviews-slider', '/assets/js/reviews-slider.js', ['ravirao-swiper']);
}

add_action('wp_enqueue_scripts', function () {
    // Pages that show the reviews section load the slider in the <head> (no flash of unstyled slides).
    if (is_front_page() || is_page_template('front-page.php') || ravirao_theme_is_template([
        'templates/residential-vaastu.php',
        'templates/corporate-vaastu.php',
        'templates/commercial-vaastu.php',
        'templates/industrial-vaastu.php',
    ])) {
        ravirao_theme_enqueue_reviews_slider();
    }
}, 20);

add_action('wp_enqueue_scripts', function () {
    $about_subpages = [
        'templates/about-vaastu.php',
        'templates/about-dr-ravi-rao.php',
        'templates/about-publications.php',
        'templates/page-publications.php',
        'templates/about-academic-contribution.php',
        'templates/about-workshops-seminars.php',
    ];
    wp_enqueue_style('dashicons');
    ravirao_theme_style('ravirao-theme-base', '/assets/css/base.css');
    ravirao_theme_style('ravirao-theme-header', '/assets/css/header.css', ['ravirao-theme-base']);
    ravirao_theme_style('ravirao-theme-footer', '/assets/css/footer.css', ['ravirao-theme-base']);
    ravirao_theme_script('ravirao-theme-main', '/assets/js/main.js');

    // Enqueued by the footer or homepage template where the form is rendered.
    wp_register_script('leadconnector-form-embed', 'https://link.msgsndr.com/js/form_embed.js', [], null, true);

    if (is_front_page() || is_page_template('front-page.php')) {
        ravirao_theme_style('ravirao-theme-homepage', '/assets/css/homepage-design.css', ['ravirao-theme-base']);
        ravirao_theme_enqueue_media_viewer();
        wp_enqueue_style(
            'ravirao-videojs-global',
            'https://cdn.jsdelivr.net/npm/@videojs/cdn@10.7.1/global.css',
            [],
            '10.7.1'
        );
        ravirao_theme_style('ravirao-theme-travel-calendar', '/assets/css/travel-calendar.css', ['ravirao-theme-homepage']);
        ravirao_theme_script('ravirao-theme-travel-calendar', '/assets/js/travel-calendar.js');
        ravirao_theme_script('ravirao-theme-homepage', '/assets/js/homepage-design.js');
        wp_enqueue_script('leadconnector-form-embed');
    } elseif (is_page_template('templates/education.php') || is_singular('education')) {
        ravirao_theme_style('ravirao-theme-education', '/assets/css/education.css', ['ravirao-theme-base']);
        if (is_page_template('templates/education.php')) {
            ravirao_theme_style('ravirao-theme-education-hub', '/assets/css/education-hub.css', ['ravirao-theme-education']);
        }
        if (is_singular('education') && get_post_field('post_name', get_queried_object_id()) === 'jyotish-courses') {
            ravirao_theme_style('ravirao-theme-jyotisha-hero', '/assets/css/jyotisha-hero.css', ['ravirao-theme-education']);
        }
        ravirao_theme_script('ravirao-theme-education', '/assets/js/education.js');
    } elseif (
        is_post_type_archive(['journal', 'gallery']) ||
        is_singular(['journal', 'gallery']) ||
        is_tax('journal_type')
    ) {
        ravirao_theme_style('ravirao-theme-journal', '/assets/css/journal.css', ['ravirao-theme-base']);
        ravirao_theme_enqueue_media_viewer();
        if (is_post_type_archive('journal')) {
            ravirao_theme_style('ravirao-theme-travel-calendar', '/assets/css/travel-calendar.css', ['ravirao-theme-journal']);
        }
        ravirao_theme_script('ravirao-theme-journal', '/assets/js/journal.js');
    } elseif (is_home() || is_archive() || is_singular('post')) {
        ravirao_theme_style('ravirao-theme-blog', '/assets/css/blog.css', ['ravirao-theme-base']);
    } elseif (ravirao_theme_is_template($about_subpages)) {
        ravirao_theme_style('ravirao-theme-about-page', '/assets/css/about-page.css', ['ravirao-theme-base']);
        ravirao_theme_style('ravirao-theme-about-subpages', '/assets/css/about-subpages.css', ['ravirao-theme-base', 'ravirao-theme-about-page']);
        if (ravirao_theme_is_template([
            'templates/about-dr-ravi-rao.php',
            'templates/about-vaastu.php',
            'templates/about-publications.php',
            'templates/page-publications.php',
        ])) {
            ravirao_theme_style('ravirao-theme-about-components', '/assets/css/about-components.css', ['ravirao-theme-about-subpages']);
        }
        $is_publications = ravirao_theme_is_template(['templates/about-publications.php', 'templates/page-publications.php']);
        $is_profile = is_page_template('templates/about-dr-ravi-rao.php');
        if ($is_profile || $is_publications) {
            ravirao_theme_style('ravirao-theme-homepage', '/assets/css/homepage.css', ['ravirao-theme-base']);
            ravirao_theme_style(
                'ravirao-theme-about-profile-layout',
                '/assets/css/about-profile-layout.css',
                ['ravirao-theme-about-components', 'ravirao-theme-homepage']
            );
        }
        if ($is_profile) {
            ravirao_theme_style(
                'ravirao-theme-about-dr-ravi-rao',
                '/assets/css/about-dr-ravi-rao.css',
                ['ravirao-theme-about-profile-layout']
            );
        }
        if ($is_publications) {
            ravirao_theme_style(
                'ravirao-theme-publications',
                '/assets/css/publications.css',
                ['ravirao-theme-about-profile-layout', 'ravirao-theme-shared-typography']
            );
        }
        if (is_page_template('templates/about-vaastu.php')) {
            ravirao_theme_style(
                'ravirao-theme-about-vaastu',
                '/assets/css/about-vaastu-page.css',
                ['ravirao-theme-about-components']
            );
            ravirao_theme_script('ravirao-theme-about-vaastu', '/assets/js/about-vaastu.js');
        }
        $gsap = ravirao_theme_enqueue_gsap();
        ravirao_theme_script('ravirao-theme-generic-animations', '/assets/js/generic-animations.js', [$gsap]);
        if (is_page_template('templates/about-workshops-seminars.php')) {
            ravirao_theme_script('ravirao-about-workshops', '/assets/js/about-workshops.js');
        }
    } elseif (is_page_template('templates/client-page.php')) {
        ravirao_theme_style('ravirao-theme-client-page', '/assets/css/client-page.css', ['ravirao-theme-base']);
        ravirao_theme_script('ravirao-theme-generic-animations', '/assets/js/generic-animations.js', [ravirao_theme_enqueue_gsap()]);
        ravirao_theme_script('ravirao-theme-client-page', '/assets/js/client-page.js');
    } elseif (is_page_template('templates/industrial-vaastu.php')) {
        ravirao_theme_style('ravirao-theme-industrial-vaastu', '/assets/css/industrial-vaastu.css', ['ravirao-theme-base']);
        ravirao_theme_script('ravirao-theme-industrial-vaastu-interactions', '/assets/js/industrial-vaastu.js');
        ravirao_theme_script('ravirao-theme-generic-animations', '/assets/js/generic-animations.js', [ravirao_theme_enqueue_gsap()]);
    } elseif (is_page_template('templates/temple-vaastu.php')) {
        ravirao_theme_style(
            'ravirao-theme-temple-vaastu',
            '/assets/css/temple-vaastu.css',
            ['ravirao-theme-base']
        );
        ravirao_theme_script('ravirao-theme-temple-vaastu', '/assets/js/temple-vaastu.js');
    } elseif (ravirao_theme_is_template([
        'templates/residential-vaastu.php',
        'templates/corporate-vaastu.php',
        'templates/commercial-vaastu.php',
        'templates/township-public-vaastu.php',
    ])) {
        ravirao_theme_style('ravirao-theme-residential-vaastu', '/assets/css/residential-vaastu.css', ['ravirao-theme-base']);
        if (is_page_template('templates/commercial-vaastu.php')) {
            ravirao_theme_style('ravirao-theme-commercial-vaastu', '/assets/css/commercial-vaastu.css', ['ravirao-theme-residential-vaastu']);
        }
    } elseif (ravirao_theme_is_template(['templates/about-us.php', 'templates/services.php'])) {
        ravirao_theme_style('ravirao-theme-page-directory', '/assets/css/page-directory.css', ['ravirao-theme-base']);
    } elseif (is_page_template('templates/muhurat-calendar.php')) {
        ravirao_theme_style('ravirao-theme-muhurat-calendar', '/assets/css/muhurat-calendar.css', ['ravirao-theme-base']);
    }

    ravirao_theme_style('ravirao-theme-shared-typography', '/assets/css/shared-typography.css', ['ravirao-theme-base']);
});

add_action('wp_enqueue_scripts', function () {
    $post = get_queried_object();
    if (
        is_page_template('templates/muhurat-calendar.php') ||
        is_singular('mc-events') ||
        is_post_type_archive('mc-events') ||
        ($post instanceof WP_Post && has_shortcode($post->post_content, 'my_calendar'))
    ) {
        ravirao_theme_style('ravirao-theme-my-calendar', '/assets/css/my-calendar.css', ['ravirao-theme-base']);
    }
});

add_filter('body_class', function ($classes) {
    if (is_page_template('templates/muhurat-calendar.php')) { $classes[] = 'rr-muhurat-calendar-page'; }
    if (is_page_template('templates/education.php')) { $classes[] = 'rr-education-overview-page'; }
    if (is_singular('education')) { $classes[] = 'rr-education-subpage'; }
    // Adds the page scope for the Temple Vaastu enquiry-section treatment.
    if (is_page_template('templates/temple-vaastu.php')) { $classes[] = 'rr-temple-vaastu-page'; }
    if (is_page_template('templates/residential-vaastu.php')) { $classes[] = 'rr-residential-vaastu-page'; }
    if (is_page_template('templates/corporate-vaastu.php')) { $classes[] = 'rr-corporate-vaastu-page'; }
    if (is_page_template('templates/commercial-vaastu.php')) { $classes[] = 'rr-commercial-vaastu-page'; }
    if (is_page_template('templates/township-public-vaastu.php')) { $classes[] = 'rr-township-public-vaastu-page'; }
    if (is_post_type_archive(['journal', 'gallery']) || is_singular(['journal', 'gallery']) || is_tax('journal_type')) {
        $classes[] = 'rr-journal-page';
    }
    return $classes;
});

add_filter('wp_nav_menu_objects', function ($items, $args) {
    $publication_path = untrailingslashit((string) wp_parse_url(home_url('/about-us/page-publications/'), PHP_URL_PATH));
    $publication_alias_path = untrailingslashit((string) wp_parse_url(home_url('/about-us/publications/'), PHP_URL_PATH));
    $education_menu_urls = [
        'jyotish-courses' => home_url('/education/jyotish-courses/'),
        'vaastu-courses' => home_url('/education/vaastu-courses/'),
        'workshops-seminars' => home_url('/education/workshops-seminars/'),
    ];
    $filtered_items = [];

    foreach ($items as $item) {
        $item_path = untrailingslashit((string) wp_parse_url($item->url, PHP_URL_PATH));
        $theme_location = isset($args->theme_location) ? $args->theme_location : '';

        if ($theme_location === 'primary') {
            $item_title_slug = sanitize_title(html_entity_decode(wp_strip_all_tags($item->title), ENT_QUOTES, get_bloginfo('charset')));
            if ($item_title_slug === 'gallery' && (string) $item->menu_item_parent === '0') {
                continue;
            }
            if (isset($education_menu_urls[$item_title_slug])) {
                $item->url = $education_menu_urls[$item_title_slug];
            }
        }

        if ($item_path === $publication_path || $item_path === $publication_alias_path) {
            $item->title = __('Publications & Press', 'ravirao-theme');
            $item->url = home_url('/about-us/page-publications/');
        } elseif (
            $theme_location === 'footer' &&
            ($item_path === '/clients' || $item->title === 'Clients & Sectors')
        ) {
            $item->title = __('Clients', 'ravirao-theme');
        } elseif (
            in_array($theme_location, ['primary', 'footer_consultations'], true) &&
            $item_path === '/services/township-public-places-vaastu'
        ) {
            $item->title = __('Vaastu for Townships and Public Places', 'ravirao-theme');
        }

        $filtered_items[] = $item;
    }

    return $filtered_items;
}, 10, 2);

add_action('template_redirect', function () {
    $request_path = isset($_SERVER['REQUEST_URI'])
        ? untrailingslashit((string) wp_parse_url(wp_unslash($_SERVER['REQUEST_URI']), PHP_URL_PATH))
        : '';
    $publication_alias_path = untrailingslashit((string) wp_parse_url(home_url('/about-us/publications/'), PHP_URL_PATH));

    if ($request_path === $publication_alias_path) {
        wp_safe_redirect(home_url('/about-us/page-publications/'), 301);
        exit;
    }
}, 1);

/**
 * Redirect old addresses that Google still shows (added 29 December 2026).
 */
add_action('template_redirect', function () {
    $redirects = [
        '/industrial-vaastu' => ['/services/industrial-vaastu/', 301],
        '/commercial-vaastu' => ['/services/commercial-vaastu/', 301],
        '/vaastu-about-page' => ['/about-us/about-vaastu/', 301],
        '/academic-contribution' => ['/about-us/about-dr-ravi-rao/', 301],
        '/newclient' => ['/clients/', 301],
        '/sector' => ['/clients/', 301],
        '/media-page' => ['/about-us/press-and-publications/', 301],
        '/new-media-page' => ['/about-us/press-and-publications/', 301],
        '/about-dr-ravi-rao' => ['/about-us/about-dr-ravi-rao/', 301],
        '/about-vaastu' => ['/about-us/about-vaastu/', 301],
        '/new-muhurat' => ['/muhurat/', 301],
        '/accordion_tp/photo-gallery' => ['/gallery/', 301],
        '/accordion_tp/about-work' => ['/about-us/', 301],
        '/corporate-astro-vaastu' => ['/services/corporate-astro-vaastu/', 301],
        '/new-industrial-vaastu' => ['/services/industrial-vaastu/', 301],
        '/new-vaastu-about-page' => ['/about-us/about-vaastu/', 301],
        '/new-video-page' => ['/gallery/', 301],
        '/new-workshops-seminars' => ['/education/workshops-seminars/', 301],
        '/hidden-wealth-how-vastu-compliant-storage-can-boost-factory-output-and-harmony' => ['/journal/vaastu-compliant-storage-factory-output/', 301],
        '/not-your-home-not-a-problem-vastu-hacks-for-rented-spaces-that-actually-work' => ['/journal/vaastu-rented-spaces/', 301],
        '/from-soil-to-soul-the-untold-power-of-bhoomi-poojan-in-vastu-shastra' => ['/journal/bhoomi-poojan-in-vastu-shastra-from-soil-to-soul/', 301],
        // Temporary until the Logo & Brand Design page is published.
        '/logo-page' => ['/services/', 302],
        '/new-logo-page' => ['/services/', 302],
    ];
    $request_path = isset($_SERVER['REQUEST_URI'])
        ? untrailingslashit((string) wp_parse_url(wp_unslash($_SERVER['REQUEST_URI']), PHP_URL_PATH))
        : '';

    if (is_404() && isset($redirects[$request_path])) {
        wp_safe_redirect(home_url($redirects[$request_path][0]), $redirects[$request_path][1]);
        exit;
    }
}, 0);

/**
 * Send the old Jyotish course pages to the current course overview (added 29 December 2026).
 * The posts stay published in the admin; remove this block to show them again.
 */
add_action('template_redirect', function () {
    $old_courses = [
        'vedic-astrology-foundation', 'basic-astrology', 'advanced-astrology', 'panchanga-muhurtha',
        'tajika-system', 'medical-astrology', 'horary-astrology', 'marriage-matching', 'numerology',
        'jaimini-astrology', 'mundane-astrology', 'scientific-vedic-astrology-calculations', 'predictive-astrology',
    ];

    if (is_singular('education') && in_array(get_post_field('post_name', get_queried_object_id()), $old_courses, true)) {
        wp_safe_redirect(home_url('/education/jyotish-courses/'), 301);
        exit;
    }
}, 0);

/**
 * Load plugin files only on pages that use them (added 29 December 2026).
 */
function ravirao_theme_drop_unused_plugin_assets() {
    if (is_admin()) {
        return;
    }
    $post = get_queried_object();
    $content = $post instanceof WP_Post ? $post->post_content : '';
    $calendar = is_page_template('templates/muhurat-calendar.php') || is_singular('mc-events') || is_post_type_archive('mc-events')
        || (!is_front_page() && has_shortcode($content, 'my_calendar'));
    if (!$calendar) {
        foreach (['my-calendar-lists', 'my-calendar-reset', 'my-calendar-style', 'ravirao-theme-my-calendar'] as $handle) { wp_dequeue_style($handle); }
        foreach (['mc.mcjs', 'mc-modal'] as $handle) { wp_dequeue_script($handle); }
    }
    if (!$calendar && !is_user_logged_in()) {
        // The theme scripts do not use jQuery; it still loads when another script needs it.
        wp_dequeue_script('jquery');
    }
    if (!is_singular('dflip') && strpos($content, '[dflip') === false) {
        wp_dequeue_style('dflip-style');
        wp_dequeue_script('dflip-script');
    }
    if (strpos($content, 'portfolio') === false) {
        wp_dequeue_style('portfolio_style');
        foreach (['shuffle', 'images-loaded'] as $handle) { wp_dequeue_script($handle); }
    }
}
add_action('wp_enqueue_scripts', 'ravirao_theme_drop_unused_plugin_assets', 999);
add_action('wp_footer', 'ravirao_theme_drop_unused_plugin_assets', 19);

/**
 * Person, Service and Article data for search engines (added 29 December 2026).
 * Extends the Yoast SEO graph. Articles show no author on purpose.
 */
add_filter('wpseo_schema_graph', function ($graph) {
    if (!is_array($graph)) {
        return $graph;
    }
    $org_id = '';
    $page_key = null;
    foreach ($graph as $key => $piece) {
        $types = (array) ($piece['@type'] ?? []);
        if (in_array('Organization', $types, true)) { $org_id = $piece['@id'] ?? ''; }
        if (array_intersect(['WebPage', 'AboutPage', 'CollectionPage'], $types)) { $page_key = $key; }
    }
    $person_id = home_url('/#/schema/person/dr-ravi-rao');
    $about_url = home_url('/about-us/about-dr-ravi-rao/');
    $page_id = $page_key !== null ? ($graph[$page_key]['@id'] ?? '') : '';
    $post = get_queried_object();

    if (is_front_page() || is_page('about-dr-ravi-rao') || is_page_template('templates/services.php')) {
        $person = [
            '@type' => 'Person',
            '@id' => $person_id,
            'name' => 'Dr. Ravi Rao',
            'jobTitle' => 'Astro-Vaastu Consultant',
            'url' => $about_url,
            'image' => home_url('/wp-content/uploads/2026/12/share-about-dr-ravi-rao.jpg'),
            'knowsAbout' => ['Vaastu Shastra', 'Jyotisha', 'Astro-Vaastu'],
        ];
        if ($org_id) { $person['worksFor'] = ['@id' => $org_id]; }
        $graph[] = $person;
        if ($page_key !== null) { $graph[$page_key]['mainEntity'] = ['@id' => $person_id]; }
    }

    $services_page = get_page_by_path('services');
    if (is_page() && $post instanceof WP_Post && $services_page && (int) $post->post_parent === (int) $services_page->ID) {
        $service = [
            '@type' => 'Service',
            '@id' => get_permalink($post) . '#service',
            'name' => wp_strip_all_tags(get_the_title($post)),
            'serviceType' => 'Vaastu consultation',
            'url' => get_permalink($post),
        ];
        $description = get_post_meta($post->ID, '_yoast_wpseo_metadesc', true);
        if ($description) { $service['description'] = wp_strip_all_tags($description); }
        if ($org_id) { $service['provider'] = ['@id' => $org_id]; }
        $graph[] = $service;
        if ($page_key !== null) { $graph[$page_key]['mainEntity'] = ['@id' => $service['@id']]; }
    }

    if (is_singular('journal') && $post instanceof WP_Post && str_word_count(wp_strip_all_tags($post->post_content)) > 100) {
        $article = [
            '@type' => 'Article',
            '@id' => get_permalink($post) . '#article',
            'headline' => wp_strip_all_tags(get_the_title($post)),
            'datePublished' => get_post_time('c', true, $post),
            'dateModified' => get_post_modified_time('c', true, $post),
            'inLanguage' => 'en',
            'wordCount' => str_word_count(wp_strip_all_tags($post->post_content)),
        ];
        if ($page_id) { $article['mainEntityOfPage'] = ['@id' => $page_id]; }
        if ($org_id) { $article['publisher'] = ['@id' => $org_id]; }
        $image = get_the_post_thumbnail_url($post, 'full') ?: get_post_meta($post->ID, '_yoast_wpseo_opengraph-image', true);
        if ($image) { $article['image'] = $image; }
        $graph[] = $article;
    }

    return $graph;
}, 20);

/**
 * Slider and player styles belong to blocks far down the page, so they do not hold up the first screen.
 */
function ravirao_theme_async_styles($html, $handle) {
    if (is_admin() || !in_array($handle, ['ravirao-swiper', 'ravirao-videojs-global'], true)) {
        return $html;
    }
    $async = preg_replace('/media=([\'"])all\1/', 'media="print" onload="this.media=\'all\'"', $html, 1);
    return $async && $async !== $html ? $async . '<noscript>' . trim($html) . '</noscript>' . "\n" : $html;
}
add_filter('style_loader_tag', 'ravirao_theme_async_styles', 10, 2);

/**
 * My Calendar adds ?mc_id=, ?cid= and date parameters to any address. Google indexed hundreds of these
 * copies of the home page, so they go to the calendar or stay out of search (added 29 December 2026).
 */
function ravirao_theme_is_calendar_copy() {
    return !is_admin() && (isset($_GET['mc_id']) || isset($_GET['cid']) || isset($_GET['yr']) || isset($_GET['mcat']));
}
add_action('template_redirect', function () {
    if (is_front_page() && isset($_GET['mc_id'])) {
        wp_safe_redirect(home_url('/muhurat/'), 301);
        exit;
    }
    if (ravirao_theme_is_calendar_copy() && !headers_sent()) {
        header('X-Robots-Tag: noindex, follow');
    }
}, 0);
add_filter('wpseo_robots', function ($robots) {
    return ravirao_theme_is_calendar_copy() ? 'noindex, follow' : $robots;
}, 99);

/**
 * Google Analytics 4 for ravirao.com (added 29 December 2026). Logged-in users are not counted.
 * Visitors from the EEA, UK and Switzerland get no analytics cookies until a consent banner is added.
 */
add_action('wp_head', function () {
    if (is_user_logged_in() || is_preview()) {
        return;
    }
    ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=G-V53QC09G63"></script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('consent', 'default', {ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied', analytics_storage: 'denied', region: ['AT','BE','BG','HR','CY','CZ','DK','EE','FI','FR','DE','GR','HU','IE','IT','LV','LT','LU','MT','NL','PL','PT','RO','SK','SI','ES','SE','IS','LI','NO','GB','CH']});
gtag('consent', 'default', {ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied', analytics_storage: 'granted'});
gtag('js', new Date());
gtag('config', 'G-V53QC09G63');
document.addEventListener('click', function (e) {
  var a = e.target.closest ? e.target.closest('a[href]') : null;
  if (!a) { return; }
  var h = a.getAttribute('href');
  var name = /wa\.me|whatsapp/i.test(h) ? 'whatsapp_click' : (/^tel:/i.test(h) ? 'phone_click' : (/^mailto:/i.test(h) ? 'email_click' : ''));
  if (name) { gtag('event', name, {link_text: (a.textContent || a.getAttribute('aria-label') || '').trim().slice(0, 80)}); }
}, true);
</script>
    <?php
}, 1);
