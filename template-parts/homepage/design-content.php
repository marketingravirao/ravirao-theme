<?php
if (!defined('ABSPATH')) {
    exit;
}
$homepage_design_assets = get_theme_file_uri('/assets/images/homepage-design');
$homepage_publications_url = home_url('/about-us/page-publications/');
$cio_story = get_page_by_path('the-cio-world-cover-story', OBJECT, 'journal');
$cio_story_url = $cio_story ? get_permalink($cio_story) : home_url('/journal/the-cio-world-cover-story/');
$homepage_gallery_query = new WP_Query([
    'post_type' => 'gallery',
    'post_status' => 'publish',
    'posts_per_page' => 6,
    'no_found_rows' => true,
    'tax_query' => [
        [
            'taxonomy' => 'journal_type',
            'field' => 'slug',
            'terms' => ['photo-album'],
        ],
    ],
    'meta_query' => [
        [
            'key' => '_thumbnail_id',
            'compare' => 'EXISTS',
        ],
    ],
    'orderby' => 'date',
    'order' => 'DESC',
]);
$homepage_journal_query = new WP_Query([
    'post_type' => 'journal',
    'post_status' => 'publish',
    'posts_per_page' => 4,
    'no_found_rows' => true,
    'ignore_sticky_posts' => true,
    'tax_query' => [
        [
            'taxonomy' => 'journal_type',
            'field' => 'slug',
            'terms' => ['article'],
        ],
        [
            'taxonomy' => 'journal_type',
            'field' => 'slug',
            'terms' => ['press'],
            'operator' => 'NOT IN',
        ],
    ],
    'orderby' => 'date',
    'order' => 'DESC',
]);
$homepage_journal_excerpt = static function ($post_id, $word_count = 22) {
    $excerpt = get_the_excerpt($post_id);
    if ($excerpt === '') {
        $excerpt = wp_trim_words(
            wp_strip_all_tags(strip_shortcodes(get_post_field('post_content', $post_id))),
            $word_count
        );
    }

    return $excerpt;
};
$homepage_upcoming_events = get_posts([
    'post_type' => 'education',
    'post_status' => 'publish',
    'posts_per_page' => 4,
    'no_found_rows' => true,
    'meta_key' => '_education_item_date',
    'orderby' => 'meta_value',
    'order' => 'ASC',
    'meta_query' => [
        [
            'key' => '_education_item_kind',
            'value' => 'workshop',
            'compare' => '=',
        ],
        [
            'key' => '_education_item_date',
            'value' => current_time('Y-m-d'),
            'compare' => '>=',
            'type' => 'DATE',
        ],
    ],
    'tax_query' => [
        [
            'taxonomy' => 'education_section',
            'field' => 'slug',
            'terms' => ['workshops-seminars'],
        ],
    ],
]);
?>
<div class="ravirao-homepage">
    <header class="rr-hero rr-hero--full hero hero--full-background" id="top">
        <div aria-hidden="true" class="hero-background-layer">
            <div class="hc-scene"><img alt="" width="1672" height="941" fetchpriority="high" decoding="async"
                    src="<?php echo esc_url($homepage_design_assets . '/hero-compass-plans.jpg'); ?>" /><span
                    class="hc-fx hc-plan"><i></i></span><span class="hc-fx hc-cityA"><i></i></span><span
                    class="hc-fx hc-cityB"><i></i></span><span class="hc-fx hc-cityG"><i></i></span><span
                    class="hc-fx hc-rim"><i></i></span><span class="hc-fx hc-glass"><i></i></span></div>
        </div>
        <div aria-hidden="true" class="hero-overlay-layer"></div>
        <div class="wrap rr-hero__inner--fill hero-grid">
            <div class="hero-copy">
                <div class="rr-eyebrow rr-eyebrow--light eyebrow">DR. RAVI RAO </div>
                <h1 class="rr-hero__title serif">Strategic Astro-Vaastu for Enterprises, Developers and Leaders Worldwide</h1>
                <p class="rr-hero__lead hero-intro">For over 35 years, Dr. Ravi Rao has advised industrial groups, developers, entrepreneurs and business families across the globe on site, layout and timing — combining Vaastu Shastra and Jyotisha, India's classical sciences of space and time. The result: stability, profitability and lasting growth.</p>
                <p class="rr-hero__supporting-copy hero-regions">Advising clients in India, the UAE, the UK, the USA, Canada, Australia, Africa
                    and South-East Asia.</p>
                <div class="hero-actions">
                    <a class="btn btn--consultation" href="#business-enquiry" data-cta="hero_primary">Request a Private Consultation</a>
                    <a class="hero-text-link" href="#method" data-cta="hero_method">See How We Work <span aria-hidden="true">&rarr;</span></a>
                </div>
                <p class="hero-assurance">Confidential &middot; On site or remote &middot; Works alongside your architects</p>
            </div>
        </div>
    </header>
    <?php get_template_part('template-parts/sections/trusted-brands', null, ['variant' => 'homepage-design']); ?>
    <section class="home-film" id="home-film" aria-labelledby="home-film-title">
        <div class="wrap">
            <div class="home-film__heading">
                <p class="rr-eyebrow rr-eyebrow--light eyebrow">THE FILM</p>
                <h2 class="serif" id="home-film-title">The Work, Principles and Vision</h2>
            </div>
            <div class="home-film__frame" data-playback-id="8c2ZWhMPD8YIniVI3A100f3Wf1cw9PiRiFndFgiNtlmA">
                <img class="home-film__cover" src="<?php echo esc_url(get_theme_file_uri('/assets/images/main-video-cover.webp')); ?>" alt="" aria-hidden="true" loading="lazy" decoding="async">
                <button class="home-film__play" type="button" aria-label="Watch the film" data-cta="home_film_play" disabled>
                    <span class="home-film__play-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"></path></svg></span>
                    <span class="home-film__label">Watch the film</span>
                </button>
            </div>
            <div class="home-film__action">
                <a class="btn btn--consultation" href="#business-enquiry" data-cta="home_film_consult">Request a Private Consultation</a>
            </div>
        </div>
    </section>
    <section class="section about" id="about">
        <div class="wrap about-grid">
            <div class="about-visual"><img alt="Dr. Ravi Rao, Astro-Vaastu expert and Vedic astrologer" width="1000"
                    height="1000" loading="lazy"
                    src="<?php echo esc_url($homepage_design_assets . '/ravi-rao-portrait-2.jpg'); ?>" /><span
                    class="portrait-name">Dr. Ravi Rao</span></div>
            <div>
                <div class="rr-eyebrow eyebrow">01 / DR. RAVI RAO</div>
                <h2 class="serif">A legacy of wisdom, vision &amp; Astro-Vaastu excellence</h2>
                <p class="lead">Dr. Ravi Rao advises corporate leaders, industrialists, entrepreneurs and private
                    clients in India and abroad on Astro-Vaastu, Vedic astrology and strategic decisions. He founded
                    the Astro-Vaastu Research Centre in Ahmedabad, has written three books on Vaastu Shastra and
                    Jyotisha, and teaches both disciplines to students and professionals.</p>
                <div class="facts">
                    <div><b>35+</b><span>years of practice</span></div>
                    <div><b>Founder</b><span>Astro-Vaastu Research Centre</span></div>
                    <div><b>3 books</b><span>on Vaastu Shastra and Jyotisha</span></div>
                </div>
                <div class="about-links"><a class="text-link"
                        href="<?php echo esc_url(home_url('/about-us/about-dr-ravi-rao/')); ?>" data-cta="about_profile">Read
                        About Dr. Ravi Rao →</a></div>
            </div>
        </div>
    </section>
    <section class="section" id="services">
        <div class="wrap">
            <div class="section-heading">
                <div>
                    <div class="rr-eyebrow eyebrow">02 / Advisory</div>
                    <h2 class="serif">Advisory for every scale of decision</h2>
                </div>
                <p class="lead">From an executive office to an industrial campus or a township master plan, each
                    engagement is scoped to your site, your timeline and your team.</p>
            </div>
            <div class="services-grid">
                <a class="service" href="<?php echo esc_url(home_url('/services/corporate-astro-vaastu/')); ?>"
                    aria-label="Corporate Astro-Vaastu for corporations" data-cta="svc_corporate">
                    <div class="pic"><img alt="Corporate office" decoding="async" loading="lazy"
                            src="<?php echo esc_url($homepage_design_assets . '/svc-corporate-img.jpg'); ?>"></div>
                    <div class="service-content">
                        <span class="service-audience">For corporations</span>
                        <h3 class="serif">Corporate Astro-Vaastu</h3>
                        <p>Headquarters, executive floors, expansion and brand identity — aligned in space and in
                            time.</p>
                        <span class="service-link">Corporate Astro-Vaastu →</span>
                    </div>
                </a>
                <a class="service" href="<?php echo esc_url(home_url('/services/industrial-vaastu/')); ?>"
                    aria-label="Industrial Vaastu for manufacturers" data-cta="svc_industrial">
                    <div class="pic"><img alt="Industrial facility" decoding="async" loading="lazy"
                            src="<?php echo esc_url($homepage_design_assets . '/svc-industrial.jpg'); ?>"></div>
                    <div class="service-content">
                        <span class="service-audience">For manufacturers</span>
                        <h3 class="serif">Industrial Vaastu</h3>
                        <p>Site selection, plant layout, machinery and utilities, planned with your engineers from
                            master plan to commissioning.</p>
                        <span class="service-link">Industrial Vaastu →</span>
                    </div>
                </a>
                <a class="service" href="<?php echo esc_url(home_url('/services/township-public-places-vaastu/')); ?>"
                    aria-label="Vaastu for Townships and Public Places for developers" data-cta="svc_townships">
                    <div class="pic"><img alt="Large-scale architecture" decoding="async" loading="lazy"
                            src="<?php echo esc_url($homepage_design_assets . '/svc-townships.jpg'); ?>"></div>
                    <div class="service-content">
                        <span class="service-audience">For developers</span>
                        <h3 class="serif">Real Estate &amp; Townships</h3>
                        <p>Land evaluation, master planning and launch timing for developers and public projects.</p>
                        <span class="service-link">Vaastu for Townships &amp; Public Places →</span>
                    </div>
                </a>
                <a class="service" href="<?php echo esc_url(home_url('/services/commercial-vaastu/')); ?>"
                    aria-label="Commercial Vaastu for retail and hotels" data-cta="svc_commercial">
                    <div class="pic"><img alt="Commercial architecture" decoding="async" loading="lazy"
                            src="<?php echo esc_url($homepage_design_assets . '/svc-commercial.jpg'); ?>"></div>
                    <div class="service-content">
                        <span class="service-audience">For retail &amp; hotels</span>
                        <h3 class="serif">Commercial &amp; Hospitality</h3>
                        <p>Retail, hospitality and mixed-use developments, planned around orientation and the flow of
                            people.</p>
                        <span class="service-link">Commercial Vaastu →</span>
                    </div>
                </a>
                <a class="service" href="<?php echo esc_url(home_url('/services/residential-vaastu/')); ?>"
                    aria-label="Residential Vaastu for families" data-cta="svc_residential">
                    <div class="pic"><img alt="Modern residence" decoding="async" loading="lazy"
                            src="<?php echo esc_url($homepage_design_assets . '/svc-residential.jpg'); ?>"></div>
                    <div class="service-content">
                        <span class="service-audience">For families</span>
                        <h3 class="serif">Private Clients</h3>
                        <p>Homes, villas and family offices: site, layout and the timing of the move, handled with
                            complete discretion.</p>
                        <span class="service-link">Residential Vaastu →</span>
                    </div>
                </a>
                <a class="service" href="<?php echo esc_url(home_url('/services/temple-vaastu/')); ?>"
                    aria-label="Vaastu for Temples for temple trusts" data-cta="svc_temples">
                    <div class="pic"><img alt="Illustrative temple architecture" decoding="async" loading="lazy"
                            src="<?php echo esc_url($homepage_design_assets . '/temple-space-card.JPG'); ?>"></div>
                    <div class="service-content">
                        <span class="service-audience">For temple trusts</span>
                        <h3 class="serif">Temples &amp; Institutions</h3>
                        <p>Temples and sacred complexes, from land selection to consecration, with architects and
                            sthapatis.</p>
                        <span class="service-link">Vaastu for Temples →</span>
                    </div>
                </a>
            </div>
            <div class="services-sectors">
                <strong>Sectors served:</strong>
                <ul class="services-sectors__list">
                    <li>Manufacturing</li>
                    <li>Power</li>
                    <li>Textiles</li>
                    <li>Chemicals</li>
                    <li>Pharmaceuticals</li>
                    <li>Construction &amp; Real Estate</li>
                    <li>Hospitality &amp; Retail</li>
                    <li>IT &amp; Finance</li>
                    <li>Logistics</li>
                </ul>
            </div>
        </div>
    </section>
    <section class="section method" id="method">
        <div class="wrap method-grid">
            <div>
                <div class="rr-eyebrow eyebrow">03 / Method</div>
                <h2 class="serif">Space and timing, in one advisory process</h2>
                <p class="lead">Vaastu Shastra addresses where and how a space is planned. Jyotisha (Vedic astrology)
                    addresses when key steps are taken. Dr. Rao brings both together in one practical plan.</p>
                <div class="steps">
                    <div class="step"><b>01</b>
                        <div>
                            <h3 class="serif">Brief</h3>
                            <p>Share plans, site coordinates, key dates and business objectives — on site or remotely.</p>
                        </div>
                    </div>
                    <div class="step"><b>02</b>
                        <div>
                            <h3 class="serif">Analysis</h3>
                            <p>Orientation, zoning and flows are reviewed against Vaastu principles; key dates are
                                assessed through Jyotisha.</p>
                        </div>
                    </div>
                    <div class="step"><b>03</b>
                        <div>
                            <h3 class="serif">Recommendations</h3>
                            <p>A prioritised, written set of recommendations that works within your architecture,
                                engineering and budget.</p>
                        </div>
                    </div>
                    <div class="step"><b>04</b>
                        <div>
                            <h3 class="serif">Implementation &amp; timing</h3>
                            <p>Coordination with your architects and project team, with auspicious timing (Muhurat)
                                for groundbreaking, launches and moves.</p>
                        </div>
                    </div>
                </div>
                <p class="method-confidentiality">Every engagement is confidential. <span>NDA available on request.</span></p>
            </div>
            <div class="method-image"><img alt="Dr. Ravi Rao reviewing site plans with a client" width="1600"
                    height="1052" decoding="async" loading="lazy"
                    src="<?php echo esc_url($homepage_design_assets . '/approach-consultation.jpg'); ?>" /><span
                    class="mi-tag">Reviewing plans with a client</span></div>
        </div>
    </section>
    <section class="section philosophy" id="philosophy">
        <div class="wrap philosophy-grid">
            <div>
                <div class="rr-eyebrow eyebrow">04 / Philosophy</div>
                <h2 class="serif">The five elements at the heart of Vaastu</h2>
                <p class="lead">Vaastu Shastra governs the relationship between a building, the five elements and the
                    directions of space. A plan that follows its principles brings stability, prosperity and harmony
                    to everyone who lives or works in it.</p>
                <div class="elements">
                    <div class="element el-earth">
                        <svg class="el-ic" viewBox="0 0 64 64" aria-hidden="true">
                            <rect class="e-base" x="11" y="11" width="42" height="42" rx="3" /><rect class="e-trace" pathLength="100" x="11" y="11" width="42" height="42" rx="3" />
                            <path d="M11 43l11-12 8 8 9-14 14 18" /><circle class="e-sun" cx="44" cy="22" r="3.4" />
                        </svg>
                        <b>Earth</b><small>Prithvi · SW</small>
                    </div>
                    <div class="element el-water">
                        <svg class="el-ic" viewBox="0 0 64 64" aria-hidden="true">
                            <defs><clipPath id="el-wclip"><circle cx="32" cy="32" r="20" /></clipPath></defs>
                            <circle cx="32" cy="32" r="21" /><circle class="w-ring" cx="32" cy="32" r="21" />
                            <g clip-path="url(#el-wclip)"><path class="wv wv1" d="M-32 33q8-7 16 0t16 0t16 0t16 0t16 0t16 0t16 0t16 0" /><path class="wv wv2" d="M-32 42q8-7 16 0t16 0t16 0t16 0t16 0t16 0t16 0t16 0" /></g>
                        </svg>
                        <b>Water</b><small>Jala · NE</small>
                    </div>
                    <div class="element el-fire">
                        <svg class="el-ic" viewBox="0 0 64 64" aria-hidden="true">
                            <g class="f-out"><path d="M32 5c2 9 13 14 13 30a13 13 0 0 1-26 0c0-7 4-11 7-16 1 4 3 6 5 7 1-7 0-14 1-21z" /></g>
                            <g class="f-in"><path class="fl" d="M32 33c2 4 6 6 6 11a6 6 0 0 1-12 0c0-3 2-5 3-8 1 2 2 3 3 3z" /></g>
                            <circle class="sp sp1" cx="19" cy="22" r="1.7" /><circle class="sp sp2" cx="47" cy="26" r="1.5" /><circle class="sp sp3" cx="40" cy="12" r="1.3" />
                        </svg>
                        <b>Fire</b><small>Agni · SE</small>
                    </div>
                    <div class="element el-air">
                        <svg class="el-ic" viewBox="0 0 64 64" aria-hidden="true">
                            <g class="a-base"><path pathLength="100" d="M6 22h30a6 6 0 1 0-6-6" /><path pathLength="100" d="M6 34h40a7 7 0 1 1-7 7" /><path pathLength="100" d="M6 46h20a5 5 0 1 1-5 5" /></g>
                            <path class="a-fl a1" pathLength="100" d="M6 22h30a6 6 0 1 0-6-6" /><path class="a-fl a2" pathLength="100" d="M6 34h40a7 7 0 1 1-7 7" /><path class="a-fl a3" pathLength="100" d="M6 46h20a5 5 0 1 1-5 5" />
                        </svg>
                        <b>Air</b><small>Vayu · NW</small>
                    </div>
                    <div class="element el-space">
                        <svg class="el-ic" viewBox="0 0 64 64" aria-hidden="true">
                            <circle class="sp-r" cx="32" cy="32" r="22" /><circle class="sp-r" cx="32" cy="32" r="14" /><circle class="s-ping" cx="32" cy="32" r="8" />
                            <g class="orb orb1"><circle cx="32" cy="10" r="2.8" /></g><g class="orb orb2"><circle cx="32" cy="18" r="2.2" /></g>
                            <path class="star" d="M32 24l2.6 5.4L40 32l-5.4 2.6L32 40l-2.6-5.4L24 32l5.4-2.6z" />
                        </svg>
                        <b>Space</b><small>Akasha · Centre</small>
                    </div>
                </div>
                <p class="elements-note">Each of the five elements governs a direction of the compass: the logic
                    behind every plan Dr. Rao reviews.</p>
                <a class="text-link" href="<?php echo esc_url(home_url('/about-us/about-vaastu/')); ?>"
                    data-cta="philosophy_vaastu">Explore About Vaastu →</a>
            </div>
            <div class="vp-art" role="img" aria-label="Animated Vaastu compass over a home floor plan">
                <div class="ring" role="img" aria-label="Animated Vaastu compass over a floor plan">
                    <div class="ring__disk"></div>
                    <div class="ring__photo"></div>
                    <svg viewBox="0 0 500 500" aria-hidden="true">
                        <g class="rt" fill="none" stroke="#fff">
                            <circle cx="250" cy="250" r="244" stroke-opacity=".6" />
                            <circle cx="250" cy="250" r="224" stroke-opacity=".3" />
                            <path d="M250 6v40M250 454v40M6 250h40M454 250h40M78 78l28 28M394 394l28 28M422 78l-28 28M106 394l-28 28" stroke-opacity=".6" />
                            <path d="M250 68v-38M319 82l15-35M379 121l27-27M418 180l35-14M432 250h38M418 320l35 14M379 379l27 27M320 418l14 35M250 432v38M180 418l-14 35M121 379l-27 27M82 320l-35 14M68 250H30M82 180l-35-14M121 121 94 94M180 82l-14-35" stroke-opacity=".4" />
                        </g>
                        <circle class="rc" cx="250" cy="250" r="212" fill="none" stroke="#fff" stroke-opacity=".5" stroke-dasharray="2 9" />
                        <circle class="pg" cx="250" cy="250" r="180" fill="none" stroke="#fff" stroke-width="1.5" />
                        <g font-family="Satoshi,sans-serif" font-size="15" font-weight="700" text-anchor="middle" dominant-baseline="middle">
                            <text class="lbn" x="250" y="47" fill="#ff8a78">N</text>
                            <text class="lb" x="393" y="107" fill="#fff">NE</text>
                            <text class="lb" x="453" y="250" fill="#fff">E</text>
                            <text class="lb" x="393" y="393" fill="#fff">SE</text>
                            <text class="lb" x="250" y="453" fill="#fff">S</text>
                            <text class="lb" x="107" y="393" fill="#fff">SW</text>
                            <text class="lb" x="47" y="250" fill="#fff">W</text>
                            <text class="lb" x="107" y="107" fill="#fff">NW</text>
                        </g>
                        <g class="nd">
                            <path d="M250 250V100l8 150-8 12-8-12z" fill="#C93A2B" />
                            <path d="M250 400l8-150-8-12-8 12z" fill="#fff" fill-opacity=".85" />
                        </g>
                        <g><circle cx="250" cy="250" r="7" fill="#fff" /><circle cx="250" cy="250" r="3" fill="#C93A2B" /></g>
                    </svg>
                </div>
                <span class="vp-tag">PLAN · COMPASS · ELEMENTS</span>
            </div>
        </div>
    </section>
    <section class="red-statement">
        <div class="wrap red-statement-inner">
            <h2 class="serif">Every project deserves a thoughtful beginning</h2>
            <div>
                <p>From the first site plan to the final layout, Dr. Rao's guidance is fitted to the nature and scale
                    of your development.</p>
                <p class="rs-help">Not sure which consultation fits? Describe your project in a few lines, and the
                    team will suggest the right starting point.</p>
                <a class="btn red-statement__button" href="#business-enquiry" data-cta="home_band_describe">
                    Describe your project <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>
    </section>

    <?php if ($homepage_gallery_query->have_posts()) : ?>
        <section class="section home-gallery" id="selected-engagements" aria-labelledby="selected-engagements-title">
            <div class="wrap">
                <div class="section-heading home-gallery__heading">
                    <div>
                        <div class="rr-eyebrow rr-eyebrow--light eyebrow">03 / Gallery</div>
                        <h2 class="rr-heading-accent serif" id="selected-engagements-title">The journey in <em>pictures and film</em></h2>
                    </div>
                    <p class="lead">Recent moments from Dr. Rao's work, travels and life.</p>
                </div>
                <div class="home-gallery__grid">
                    <?php while ($homepage_gallery_query->have_posts()) : $homepage_gallery_query->the_post(); ?>
                        <button class="home-gallery__card" type="button"
                            data-rrj-image-popup="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>"
                            data-rrj-image-alt="<?php echo esc_attr(get_the_title()); ?>"
                            aria-label="<?php echo esc_attr(sprintf(__('View image: %s', 'ravirao-theme'), get_the_title())); ?>">
                            <span class="home-gallery__media">
                                <?php echo get_the_post_thumbnail(get_the_ID(), 'large', [
                                    'class' => 'home-gallery__image',
                                    'alt' => '',
                                    'loading' => 'lazy',
                                    'decoding' => 'async',
                                ]); ?>
                            </span>
                            <span class="home-gallery__copy">
                                <span class="home-gallery__title"><?php echo esc_html(get_the_title()); ?></span>
                                <span class="home-gallery__date"><?php echo esc_html(get_the_date('F Y')); ?></span>
                            </span>
                        </button>
                    <?php endwhile; ?>
                </div>
                <div class="home-gallery__footer">
                    <a class="home-gallery__link" href="<?php echo esc_url(home_url('/gallery/')); ?>"
                        data-cta="home_gallery_all">View the gallery <span aria-hidden="true">→</span></a>
                </div>
            </div>
        </section>
        <?php wp_reset_postdata(); ?>
    <?php endif; ?>

    <?php get_template_part('template-parts/sections/industry-testimonials', null, ['variant' => 'homepage-design']); ?>

    <section class="section books" id="recognition">
        <div class="wrap">
            <div class="section-heading">
                <div>
                    <div class="rr-eyebrow eyebrow">07 / Recognition</div>
                    <h2 class="serif">Author and a voice in the press</h2>
                </div>
                <p class="lead">Three books on Vaastu Shastra, mundane and sports astrology, and features in leading
                    Indian business and news publications.
                </p>
            </div>
            <ul class="books-grid book-list">
                <li>
                    <article class="book">
                        <div class="book-cover-panel">
                            <a class="cover" href="<?php echo esc_url($homepage_publications_url . '#nations-prophecy'); ?>"
                                aria-label="About the book: A Nation’s Prophecy"><img
                                src="<?php echo esc_url($homepage_design_assets . '/book-nations-prophecy.jpg'); ?>"
                                alt="Cover of A Nation's Prophecy" width="429" height="570" loading="lazy"
                                decoding="async" /></a>
                        </div>
                        <div class="bk-tx">
                            <div class="book-heading">
                                <h3 class="book-title serif"><a href="<?php echo esc_url($homepage_publications_url . '#nations-prophecy'); ?>">A Nation’s Prophecy</a></h3>
                                <p class="book-subtitle">Inclusive Methodology of Mundane Astrology</p>
                            </div>
                            <p class="book-description">A method for reading the astrology of nations and world events.</p>
                            <div class="book-actions">
                                <a class="book-action book-action--about" href="<?php echo esc_url($homepage_publications_url . '#nations-prophecy'); ?>">About the book <span aria-hidden="true">→</span></a>
                                <a class="book-action book-action--amazon" href="https://www.amazon.in/dp/8192304965"
                                    target="_blank" rel="noopener noreferrer" data-cta="book_nations_prophecy">Buy on Amazon <span aria-hidden="true">↗</span></a>
                            </div>
                        </div>
                    </article>
                </li>
                <li>
                    <article class="book">
                        <div class="book-cover-panel">
                            <a class="cover" href="<?php echo esc_url($homepage_publications_url . '#sports-astrology'); ?>"
                                aria-label="About the book: Sports Astrology"><img
                                src="<?php echo esc_url($homepage_design_assets . '/book-sports-astrology.jpg'); ?>"
                                alt="Cover of Sports Astrology" width="435" height="573" loading="lazy"
                                decoding="async" /></a>
                        </div>
                        <div class="bk-tx">
                            <div class="book-heading">
                                <h3 class="book-title serif"><a href="<?php echo esc_url($homepage_publications_url . '#sports-astrology'); ?>">Sports Astrology</a></h3>
                                <p class="book-subtitle">The Inclusive Methodology of Game Analysis</p>
                            </div>
                            <p class="book-description">An astrological approach to analysing games and tournaments such as the World Cup, T-20 and IPL.</p>
                            <div class="book-actions">
                                <a class="book-action book-action--about" href="<?php echo esc_url($homepage_publications_url . '#sports-astrology'); ?>">About the book <span aria-hidden="true">→</span></a>
                                <a class="book-action book-action--amazon" href="https://www.amazon.in/dp/B0DTY7TDTY"
                                    target="_blank" rel="noopener noreferrer" data-cta="book_sports_astrology">Buy on Amazon <span aria-hidden="true">↗</span></a>
                            </div>
                        </div>
                    </article>
                </li>
                <li>
                    <article class="book">
                        <div class="book-cover-panel">
                            <a class="cover" href="<?php echo esc_url($homepage_publications_url . '#vaastu-for-everyone'); ?>"
                                aria-label="About the book: Vaastu Shastra for Everyone"><img
                                src="<?php echo esc_url($homepage_design_assets . '/book-vaastu-everyone.jpg'); ?>"
                                alt="Cover of Vaastu Shastra for Everyone" width="435" height="552" loading="lazy"
                                decoding="async" /></a>
                        </div>
                        <div class="bk-tx">
                            <div class="book-heading">
                                <h3 class="book-title serif"><a href="<?php echo esc_url($homepage_publications_url . '#vaastu-for-everyone'); ?>">Vaastu Shastra for Everyone</a></h3>
                            </div>
                            <p class="book-description">Vaastu Shastra presented for every reader, not only for specialists.</p>
                            <div class="book-actions">
                                <a class="book-action book-action--about" href="<?php echo esc_url($homepage_publications_url . '#vaastu-for-everyone'); ?>">About the book <span aria-hidden="true">→</span></a>
                                <a class="book-action book-action--amazon" href="https://www.amazon.in/dp/8196245521"
                                    target="_blank" rel="noopener noreferrer" data-cta="book_vaastu_everyone">Buy on Amazon <span aria-hidden="true">↗</span></a>
                            </div>
                        </div>
                    </article>
                </li>
            </ul>
        </div>
    </section>
    <section class="recognition-press" id="media">
        <div class="wrap">
            <header class="section-heading cio-section-heading" aria-labelledby="cio-section-title">
                <p class="rr-eyebrow rr-eyebrow--light eyebrow">Press &amp; Publications</p>
                <h2 class="serif" id="cio-section-title">In the Media</h2>
            </header>
            <article class="cio-card">
                <div class="cio-card__visual">
                    <a class="cio-card__cover" href="<?php echo esc_url($cio_story_url); ?>"
                        data-cta="home_cio_cover">
                        <img src="<?php echo esc_url(get_theme_file_uri('/assets/images/homepage-design/cio-cover-photo.png')); ?>"
                            alt="The CIO World, The Impact Leaders 2026, March issue 09, featuring Dr. Ravi Rao on the cover"
                            width="840" height="1105" loading="lazy" decoding="async" />
                    </a>
                </div>
                <div class="cio-card__content">
                    <div class="rr-eyebrow rr-eyebrow--light eyebrow cio-card__eyebrow">Cover Feature</div>
                    <p class="cio-card__issue">The Impact Leaders 2026</p>
                    <div class="cio-card__meta">THE CIO WORLD · MARCH 2026 · ISSUE 09</div>
                    <h2 class="serif">Dr. Ravi Rao: The Cosmic Architect</h2>
                    <p class="cio-card__description">Featured on the cover of The CIO World’s March 2026 edition, highlighting his professional journey, work in Astro-Vaastu and vision for the future of traditional knowledge.</p>
                    <button class="cio-card__button" id="cio-cover-story-button" type="button"
                        data-cta="home_cio_read">Read the Cover Story <span aria-hidden="true">→</span></button>
                    <dialog class="cio-story-dialog" id="cio-cover-story-dialog" aria-label="The CIO World cover story">
                        <div class="cio-story-dialog__panel">
                            <button class="cio-story-dialog__close" type="button" aria-label="Close cover story">&times;</button>
                            <iframe
                                src="https://magazine.thecioworldmedia.com/2026/the-impact-leaders-2026-march2026/"
                                title="The Impact Leaders 2026, March 2026"
                                width="400" height="300" frameborder="0" scrolling="no"
                                marginwidth="0" marginheight="0" allowfullscreen loading="lazy"></iframe>
                        </div>
                    </dialog>
                </div>
            </article>
            <div class="cio-card__all">
                <a href="<?php echo esc_url($homepage_publications_url); ?>"
                    data-cta="home_press_all">Explore press &amp; publications <span aria-hidden="true">→</span></a>
            </div>
        </div>
        <?php get_template_part('template-parts/sections/youtube-video', null, [
            'id' => 'featured-video',
            'heading_id' => 'video-title',
            'eyebrow' => '',
            'title' => 'Conversations & talks',
            'description' => '',
            'youtube_id' => 'KdKxlitTMsU',
            'play_label' => 'Watch the interview',
            'poster_url' => '',
            'cta_label' => 'home_youtube_play',
            'section_class' => 'video-feature video-feature--compact',
            'compact' => true,
            'caption' => 'India’s industrial growth and Vaastu · Dr. Ravi Rao – Vaastu Consultant, 2024.',
        ]); ?>
    </section>
    <section class="section research" id="research" aria-labelledby="research-title">
        <div class="wrap research__wrap">
            <header class="research__heading">
                <div class="research__heading-copy">
                    <p class="rr-eyebrow eyebrow">08 / Research &amp; Teaching</p>
                    <h2 class="serif" id="research-title">A practice that also trains the next generation</h2>
                </div>
                <p class="research__lead">Dr. Rao teaches the methodology behind his consultations to students, architects and designers worldwide.</p>
            </header>
            <div class="research-grid">
                <article class="research-card research-card--featured">
                    <h3 class="serif">Vaastu Courses</h3>
                    <p>For architects, designers, developers and homeowners who want to apply Vaastu principles with rigour.</p>
                    <a class="research-card__link" href="<?php echo esc_url(home_url('/education/')); ?>" data-cta="home_edu_vaastu">Register your interest <span aria-hidden="true">→</span></a>
                </article>
                <article class="research-card research-card--featured">
                    <h3 class="serif">Jyotish Courses</h3>
                    <p>Structured, multilingual programmes in Vedic astrology, from foundations to predictive methods.</p>
                    <a class="research-card__link" href="<?php echo esc_url(home_url('/education/jyotish-courses/')); ?>" data-cta="home_edu_jyotish">Explore Jyotish Courses <span aria-hidden="true">→</span></a>
                </article>
                <article class="research-card research-card--featured">
                    <h3 class="serif">Workshops &amp; Seminars</h3>
                    <p>Focused workshops on Jyotish and Vaastu, led by Dr. Rao. Tell us what you would like to learn, and we will let you know when the next one opens.</p>
                    <a class="research-card__link" href="<?php echo esc_url(home_url('/education/')); ?>" data-cta="home_edu_workshops">Suggest a topic <span aria-hidden="true">→</span></a>
                </article>
            </div>
            <p class="research__article"><a href="<?php echo esc_url(home_url('/education/#disciplines')); ?>" data-cta="home_edu_article">Why study Vaastu and Jyotish <span aria-hidden="true">→</span></a></p>
        </div>
    </section>
    <section class="section journal" id="journal" aria-labelledby="journal-title">
        <div class="wrap">
            <div class="section-heading">
                <div>
                    <div class="rr-eyebrow eyebrow">09 / Journal</div>
                    <h2 class="serif" id="journal-title"><?php echo !empty($homepage_upcoming_events) ? esc_html__('Latest articles & upcoming events', 'ravirao-theme') : esc_html__('Latest articles', 'ravirao-theme'); ?></h2>
                </div>
            </div>
            <?php $homepage_journal_has_more = $homepage_journal_query->post_count > 1; ?>
            <?php if ($homepage_journal_query->post_count > 0) : ?>
                <?php $homepage_journal_query->the_post(); ?>
                <?php $homepage_featured_journal_id = get_the_ID(); ?>
                <article class="blog-feature<?php echo has_post_thumbnail($homepage_featured_journal_id) ? '' : ' blog-feature--no-image'; ?>">
                    <?php if (has_post_thumbnail($homepage_featured_journal_id)) : ?>
                        <a class="blog-feature-photo" href="<?php echo esc_url(get_permalink($homepage_featured_journal_id)); ?>">
                            <?php the_post_thumbnail('large', [
                                'alt' => get_the_title($homepage_featured_journal_id),
                                'loading' => 'lazy',
                                'decoding' => 'async',
                            ]); ?>
                        </a>
                    <?php endif; ?>
                    <div class="blog-feature-body">
                        <div class="blog-kicker">Featured article</div>
                        <h3 class="serif"><a href="<?php echo esc_url(get_permalink($homepage_featured_journal_id)); ?>"><?php echo esc_html(get_the_title($homepage_featured_journal_id)); ?></a></h3>
                        <p><?php echo esc_html($homepage_journal_excerpt($homepage_featured_journal_id, 48)); ?></p>
                        <a class="blog-read" href="<?php echo esc_url(get_permalink($homepage_featured_journal_id)); ?>">Read the article <span aria-hidden="true">→</span></a>
                    </div>
                </article>
            <?php else : ?>
                <p class="journal-empty">No journal articles are available yet.</p>
            <?php endif; ?>
            <?php if ($homepage_journal_has_more || !empty($homepage_upcoming_events)) : ?>
                <div class="journal-lower<?php echo $homepage_journal_has_more ? '' : ' journal-lower--events-only'; ?>">
                    <?php if ($homepage_journal_has_more) : ?>
                        <div class="journal-more">
                            <h3 class="journal-subheading serif">More articles</h3>
                            <div class="journal-more-grid journal-more-grid--<?php echo esc_attr((string) min(3, $homepage_journal_query->post_count - 1)); ?>">
                                <?php while ($homepage_journal_query->have_posts()) : $homepage_journal_query->the_post(); ?>
                                    <?php
                                    $journal_post_id = get_the_ID();
                                    $journal_excerpt = $homepage_journal_excerpt($journal_post_id, 18);
                                    ?>
                                    <article class="journal-card">
                                        <?php if (has_post_thumbnail($journal_post_id)) : ?>
                                            <a class="journal-card__image" href="<?php echo esc_url(get_permalink($journal_post_id)); ?>">
                                                <?php the_post_thumbnail('medium_large', [
                                                    'alt' => get_the_title($journal_post_id),
                                                    'loading' => 'lazy',
                                                    'decoding' => 'async',
                                                ]); ?>
                                            </a>
                                        <?php endif; ?>
                                        <div class="journal-card__content">
                                            <time datetime="<?php echo esc_attr(get_the_date(DATE_W3C, $journal_post_id)); ?>"><?php echo esc_html(get_the_date('j F Y', $journal_post_id)); ?></time>
                                            <h4><a href="<?php echo esc_url(get_permalink($journal_post_id)); ?>"><?php echo esc_html(get_the_title($journal_post_id)); ?></a></h4>
                                            <?php if ($journal_excerpt !== '') : ?><p><?php echo esc_html($journal_excerpt); ?></p><?php endif; ?>
                                            <a class="journal-card__link" href="<?php echo esc_url(get_permalink($journal_post_id)); ?>">Read the article <span aria-hidden="true">→</span></a>
                                        </div>
                                    </article>
                                <?php endwhile; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($homepage_upcoming_events)) : ?>
                        <aside class="journal-events" aria-labelledby="journal-events-title">
                            <h3 class="journal-subheading serif" id="journal-events-title">Upcoming events</h3>
                            <ul>
                                <?php foreach ($homepage_upcoming_events as $event) :
                                    $event_date = get_post_meta($event->ID, '_education_item_date', true);
                                ?>
                                    <li>
                                        <time datetime="<?php echo esc_attr($event_date); ?>"><?php echo esc_html(ravirao_education_format_date($event_date)); ?></time>
                                        <a href="<?php echo esc_url(get_permalink($event)); ?>"><?php echo esc_html(get_the_title($event)); ?></a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </aside>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            <?php wp_reset_postdata(); ?>
        </div>
    </section>

    <section class="section travel" id="travel-calendar" aria-labelledby="travel-calendar-title">
        <div class="wrap">
            <div class="section-heading">
                <div>
                    <div class="rr-eyebrow eyebrow">10 / Travel Calendar</div>
                    <h2 class="serif" id="travel-calendar-title">Travel Calendar</h2>
                </div>
            </div>
            <?php get_template_part('template-parts/travel-calendar', null, ['anchor' => 'travel-calendar']); ?>
        </div>
    </section>

    <a class="wa-float"
        href="https://wa.me/919099608886?text=Hello%20Dr.%20Ravi%20Rao%2C%20I%20would%20like%20to%20request%20a%20consultation."
        target="_blank" rel="noopener noreferrer" aria-label="Message Dr. Ravi Rao's office on WhatsApp"
        data-cta="float_whatsapp"><svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M4 20l1.3-4.2A8 8 0 1 1 8.4 19z" />
            <path d="M9 9.5c.3 2.2 2.3 4.2 4.5 4.5l1.3-1.3-2-1-.8.7a3 3 0 0 1-1.6-1.6l.7-.8-1-2z" />
        </svg></a>
</div>
