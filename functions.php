<?php
if (!defined('ABSPATH')) { exit; }

if (!function_exists('ravirao_journal_register_content_types')) {
    require_once get_template_directory() . '/inc/journal-content.php';
}
require_once get_template_directory() . '/inc/education-content.php';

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
        'templates/about-publications.php',
        'templates/page-publications.php',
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
