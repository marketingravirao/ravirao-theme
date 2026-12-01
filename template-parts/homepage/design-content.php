<?php
if (!defined('ABSPATH')) {
    exit;
}
$homepage_design_assets = get_theme_file_uri('/assets/images/homepage-design');
$homepage_gallery_query = new WP_Query([
    'post_type' => 'gallery',
    'post_status' => 'publish',
    'posts_per_page' => 4,
    'no_found_rows' => true,
    'meta_query' => [
        [
            'key' => 'gallery_featured',
            'value' => '1',
            'compare' => '=',
        ],
        [
            'key' => '_thumbnail_id',
            'compare' => 'EXISTS',
        ],
    ],
    'orderby' => [
        'menu_order' => 'ASC',
        'date' => 'DESC',
    ],
]);
?>
<div class="ravirao-homepage">
    <header class="hero hero--full-background" id="top">
        <div aria-hidden="true" class="hero-background-layer">
            <div class="hc-scene"><img alt="" width="1672" height="941" fetchpriority="high" decoding="async"
                    src="<?php echo esc_url($homepage_design_assets . '/hero-compass-plans.jpg'); ?>" /><span
                    class="hc-fx hc-plan"><i></i></span><span class="hc-fx hc-cityA"><i></i></span><span
                    class="hc-fx hc-cityB"><i></i></span><span class="hc-fx hc-cityG"><i></i></span><span
                    class="hc-fx hc-rim"><i></i></span><span class="hc-fx hc-glass"><i></i></span></div>
        </div>
        <div aria-hidden="true" class="hero-overlay-layer"></div>
        <div class="wrap hero-grid">
            <div class="hero-copy">
                <div class="eyebrow">DR. RAVI RAO</div>
                <h1 class="serif">Strategic Astro-Vaastu Consulting for Business &amp; Industry</h1>
                <p>With over 35 years of experience, Dr. Ravi Rao provides specialized Astro-Vaastu guidance for
                    corporate offices, industrial facilities, commercial developments, temples, townships, and business
                    leaders.</p>
                <div class="hero-actions"><a class="btn" href="#business-enquiry" data-cta="hero_primary">Request a
                        Consultation</a><a class="hero-text-link" href="#services" data-cta="hero_services">Explore
                        Services</a></div>
            </div>
        </div>
    </header>
    <?php get_template_part('template-parts/sections/trusted-brands', null, ['variant' => 'homepage-design']); ?>
    <section class="section about" id="about">
        <div class="wrap about-grid">
            <div class="about-visual"><img alt="Dr. Ravi Rao, Astro-Vaastu expert and Vedic astrologer" width="1000"
                    height="1000" loading="lazy"
                    src="<?php echo esc_url($homepage_design_assets . '/ravi-rao-portrait-2.jpg'); ?>" /><span
                    class="portrait-name">Dr. Ravi Rao</span></div>
            <div>
                <div class="eyebrow">01 / THE EXPERT</div>
                <h2 class="serif">Dr. Ravi Rao — <em>A Legacy of Wisdom, Vision &amp; Astro-Vaastu Excellence</em></h2>
                <p class="lead">Over 35 Years of Expertise in Corporate and Industrial Astro-Vaastu, Vedic Astrology,
                    and Strategic Business Consulting.</p>
                <p class="lead">Dr. Ravi Rao is a distinguished Indian Astro-Vaastu expert, Vedic astrologer, author,
                    and founder of Astro-Vaastu Research Centre. For more than 35 years, he has advised corporate
                    leaders, industrialists, entrepreneurs, and private clients, bringing the traditional wisdom of
                    Vaastu Shastra and Jyotisha into the context of contemporary life and business.</p>
                <div class="facts">
                    <div><b>35+</b><span>years of practice</span></div>
                    <div><b>Founder</b><span>Astro-Vaastu Research Centre</span></div>
                    <div><b>Author</b><span>Vaastu Shastra &amp; Jyotisha</span></div>
                </div>
                <div class="about-links"><a class="text-link"
                        href="<?php echo esc_url(home_url('/about-us/about-dr-ravi-rao')); ?>" data-cta="about_profile">Read
                        About Dr. Ravi Rao →</a></div>
            </div>
        </div>
    </section>
    <section class="section philosophy">
        <div class="wrap philosophy-grid">
            <div>
                <div class="eyebrow">02 / The philosophy</div>
                <h2 class="serif">The timeless wisdom of Vaastu Shastra</h2>
                <p class="lead">Vaastu Shastra considers the relationship between the built environment, natural
                    elements and the organization of space. Its traditional principles offer a framework for planning
                    spaces with greater awareness and harmony.</p>
                <div class="elements">
                    <div class="element el-fire"><svg class="el-ic" viewBox="0 0 64 64" aria-hidden="true">
                            <g class="f-out">
                                <path
                                    d="M32 5c2 9 13 14 13 30a13 13 0 0 1-26 0c0-7 4-11 7-16 1 4 3 6 5 7 1-7 0-14 1-21z" />
                            </g>
                            <g class="f-in">
                                <path class="fl" d="M32 33c2 4 6 6 6 11a6 6 0 0 1-12 0c0-3 2-5 3-8 1 2 2 3 3 3z" />
                            </g>
                            <circle class="sp sp1" cx="19" cy="22" r="1.7" />
                            <circle class="sp sp2" cx="47" cy="26" r="1.5" />
                            <circle class="sp sp3" cx="40" cy="12" r="1.3" />
                        </svg><b>Fire</b><small>Agni · SE</small></div>
                    <div class="element el-air"><svg class="el-ic" viewBox="0 0 64 64" aria-hidden="true">
                            <g class="a-base">
                                <path pathLength="100" d="M6 22h30a6 6 0 1 0-6-6" />
                                <path pathLength="100" d="M6 34h40a7 7 0 1 1-7 7" />
                                <path pathLength="100" d="M6 46h20a5 5 0 1 1-5 5" />
                            </g>
                            <path class="a-fl a1" pathLength="100" d="M6 22h30a6 6 0 1 0-6-6" />
                            <path class="a-fl a2" pathLength="100" d="M6 34h40a7 7 0 1 1-7 7" />
                            <path class="a-fl a3" pathLength="100" d="M6 46h20a5 5 0 1 1-5 5" />
                        </svg><b>Air</b><small>Vayu · NW</small></div>
                    <div class="element el-earth"><svg class="el-ic" viewBox="0 0 64 64" aria-hidden="true">
                            <rect class="e-base" x="11" y="11" width="42" height="42" rx="3" />
                            <rect class="e-trace" pathLength="100" x="11" y="11" width="42" height="42" rx="3" />
                            <path d="M11 43l11-12 8 8 9-14 14 18" />
                            <circle class="e-sun" cx="44" cy="22" r="3.4" />
                        </svg><b>Earth</b><small>Prithvi · SW</small></div>
                    <div class="element el-water"><svg class="el-ic" viewBox="0 0 64 64" aria-hidden="true">
                            <defs>
                                <clipPath id="el-wclip">
                                    <circle cx="32" cy="32" r="20" />
                                </clipPath>
                            </defs>
                            <circle cx="32" cy="32" r="21" />
                            <circle class="w-ring" cx="32" cy="32" r="21" />
                            <g clip-path="url(#el-wclip)">
                                <path class="wv wv1" d="M-32 33q8-7 16 0t16 0t16 0t16 0t16 0t16 0t16 0t16 0" />
                                <path class="wv wv2" d="M-32 42q8-7 16 0t16 0t16 0t16 0t16 0t16 0t16 0t16 0" />
                            </g>
                        </svg><b>Water</b><small>Jala · NE</small></div>
                    <div class="element el-space"><svg class="el-ic" viewBox="0 0 64 64" aria-hidden="true">
                            <circle class="sp-r" cx="32" cy="32" r="22" />
                            <circle class="sp-r" cx="32" cy="32" r="14" />
                            <circle class="s-ping" cx="32" cy="32" r="8" />
                            <g class="orb orb1">
                                <circle cx="32" cy="10" r="2.8" />
                            </g>
                            <g class="orb orb2">
                                <circle cx="32" cy="18" r="2.2" />
                            </g>
                            <path class="star" d="M32 24l2.6 5.4L40 32l-5.4 2.6L32 40l-2.6-5.4L24 32l5.4-2.6z" />
                        </svg><b>Space</b><small>Akasha · Centre</small></div>
                </div>
                <p class="elements-note">Each of the five elements is traditionally linked to a direction of the compass
                    — the logic behind every plan reviewed in a consultation.</p><a class="text-link"
                    href="<?php echo esc_url(home_url('/about-vaastu/')); ?>" data-cta="philosophy_vaastu">Explore About
                    Vaastu →</a>
            </div>
            <div class="vp-art" role="img" aria-label="Animated Vaastu compass over a home floor plan">
                <div class="ring" role="img" aria-label="Animated Vaastu compass over a floor plan">
                    <div class="ring__disk"></div>
                    <div class="ring__photo"></div><svg viewBox="0 0 500 500" aria-hidden="true">
                        <defs>
                            <linearGradient id="sweepGrad" gradientUnits="userSpaceOnUse" x1="250" y1="0" x2="150"
                                y2="0">
                                <stop offset="0" stop-color="#e44535" stop-opacity=".55" />
                                <stop offset="1" stop-color="#e44535" stop-opacity="0" />
                            </linearGradient>
                        </defs>
                        <g id="layer-rings" fill="none" stroke="#fff">
                            <circle cx="250" cy="250" r="244" stroke-opacity=".6" />
                            <circle cx="250" cy="250" r="224" stroke-opacity=".3" />
                            <circle cx="250" cy="250" r="180" stroke-width="1.6" stroke-opacity=".9" />
                        </g>
                        <g id="layer-ticks" class="rt">
                            <path
                                d="M250.0 26.0L250.0 6.0M272.7 19.1L273.9 7.2M295.3 22.5L297.6 10.7M317.3 28.0L320.8 16.5M335.7 43.1L343.4 24.6M359.4 45.4L365.0 34.8M378.9 57.1L385.6 47.1M397.2 70.7L404.8 61.4M408.4 91.6L422.5 77.5M429.3 102.8L438.6 95.2M442.9 121.1L452.9 114.4M454.6 140.6L465.2 135.0M456.9 164.3L475.4 156.6M472.0 182.7L483.5 179.2M477.5 204.7L489.3 202.4M480.9 227.3L492.8 226.1M474.0 250.0L494.0 250.0M480.9 272.7L492.8 273.9M477.5 295.3L489.3 297.6M472.0 317.3L483.5 320.8M456.9 335.7L475.4 343.4M454.6 359.4L465.2 365.0M442.9 378.9L452.9 385.6M429.3 397.2L438.6 404.8M408.4 408.4L422.5 422.5M397.2 429.3L404.8 438.6M378.9 442.9L385.6 452.9M359.4 454.6L365.0 465.2M335.7 456.9L343.4 475.4M317.3 472.0L320.8 483.5M295.3 477.5L297.6 489.3M272.7 480.9L273.9 492.8M250.0 474.0L250.0 494.0M227.3 480.9L226.1 492.8M204.7 477.5L202.4 489.3M182.7 472.0L179.2 483.5M164.3 456.9L156.6 475.4M140.6 454.6L135.0 465.2M121.1 442.9L114.4 452.9M102.8 429.3L95.2 438.6M91.6 408.4L77.5 422.5M70.7 397.2L61.4 404.8M57.1 378.9L47.1 385.6M45.4 359.4L34.8 365.0M43.1 335.7L24.6 343.4M28.0 317.3L16.5 320.8M22.5 295.3L10.7 297.6M19.1 272.7L7.2 273.9M26.0 250.0L6.0 250.0M19.1 227.3L7.2 226.1M22.5 204.7L10.7 202.4M28.0 182.7L16.5 179.2M43.1 164.3L24.6 156.6M45.4 140.6L34.8 135.0M57.1 121.1L47.1 114.4M70.7 102.8L61.4 95.2M91.6 91.6L77.5 77.5M102.8 70.7L95.2 61.4M121.1 57.1L114.4 47.1M140.6 45.4L135.0 34.8M164.3 43.1L156.6 24.6M182.7 28.0L179.2 16.5M204.7 22.5L202.4 10.7M227.3 19.1L226.1 7.2"
                                fill="none" stroke="#fff" stroke-opacity=".6" />
                        </g>
                        <circle id="layer-dotted-ring" class="rc" cx="250" cy="250" r="212" fill="none" stroke="#fff"
                            stroke-opacity=".5" stroke-dasharray="2 9" />
                        <circle id="layer-ping" class="pg" cx="250" cy="250" r="180" fill="none" stroke="#fff"
                            stroke-width="1.5" />
                        <path id="layer-spokes"
                            d="M250.0 68.0L250.0 30.0M319.6 81.9L334.2 46.7M378.7 121.3L405.6 94.4M418.1 180.4L453.3 165.8M432.0 250.0L470.0 250.0M418.1 319.6L453.3 334.2M378.7 378.7L405.6 405.6M319.6 418.1L334.2 453.3M250.0 432.0L250.0 470.0M180.4 418.1L165.8 453.3M121.3 378.7L94.4 405.6M81.9 319.6L46.7 334.2M68.0 250.0L30.0 250.0M81.9 180.4L46.7 165.8M121.3 121.3L94.4 94.4M180.4 81.9L165.8 46.7"
                            fill="none" stroke="#fff" stroke-opacity=".4" />
                        <path id="layer-north-marker" d="M250 2L240 24L260 24Z" fill="#e44535" />
                        <g id="layer-labels" font-family="DM Sans,Arial,sans-serif" font-size="15" font-weight="700"
                            text-anchor="middle" dominant-baseline="middle"><text class="lbn"
                                style="animation-delay:-.8s" x="250.0" y="47.0" fill="#ff8a78">N</text><text class="lb"
                                style="animation-delay:1.2s" x="393.5" y="106.5" fill="#fff">NE</text><text class="lb"
                                style="animation-delay:3.2s" x="453.0" y="250.0" fill="#fff">E</text><text class="lb"
                                style="animation-delay:5.2s" x="393.5" y="393.5" fill="#fff">SE</text><text class="lb"
                                style="animation-delay:7.2s" x="250.0" y="453.0" fill="#fff">S</text><text class="lb"
                                style="animation-delay:9.2s" x="106.5" y="393.5" fill="#fff">SW</text><text class="lb"
                                style="animation-delay:11.2s" x="47.0" y="250.0" fill="#fff">W</text><text class="lb"
                                style="animation-delay:13.2s" x="106.5" y="106.5" fill="#fff">NW</text></g>
                        <g id="layer-needle" class="nd">
                            <path d="M250 250L250 100A150 150 0 0 0 153.6 135.1Z" fill="url(#sweepGrad)" />
                            <path d="M250 100L258 250L250 262L242 250Z" fill="#e44535" />
                            <path d="M250 400L258 250L250 238L242 250Z" fill="#fff" fill-opacity=".85" />
                        </g>
                        <g id="layer-hub">
                            <circle cx="250" cy="250" r="7" fill="#fff" />
                            <circle cx="250" cy="250" r="3" fill="#e44535" />
                        </g>
                    </svg>
                </div><span class="vp-tag">PLAN · COMPASS · ELEMENTS</span>
            </div>
        </div>
    </section>
    <section class="section" id="services">
        <div class="wrap">
            <div class="section-heading">
                <div>
                    <div class="eyebrow">03 / Our expertise</div>
                    <h2 class="serif">Vaastu consultation<br />for every scale of vision</h2>
                </div>
                <p class="lead">Distinct areas of expertise, united by a thoughtful application of traditional Vaastu
                    principles.</p>
            </div>
            <div class="services-grid">
                <article class="service service--uniform service--featured">
                    <div class="pic"><img alt="Corporate office" decoding="async" loading="lazy"
                            src="<?php echo esc_url($homepage_design_assets . '/svc-corporate-img.jpg'); ?>" /></div>
                    <div class="service-content">
                        <div class="eyebrow">Featured specialization</div>
                        <h3>Corporate Astro-Vaastu</h3>
                        <p>Strategic consultation for offices, business environments, organizational expansion and
                            complex corporate decisions.</p><a href="<?php echo esc_url(home_url('/services/')); ?>"
                            data-cta="svc_corporate">Explore service →</a>
                    </div>
                </article>
                <article class="service service--uniform">
                    <div class="pic"><img alt="Industrial facility" decoding="async" loading="lazy"
                            src="<?php echo esc_url($homepage_design_assets . '/svc-industrial.jpg'); ?>" /></div>
                    <div class="service-content">
                        <h3>Industrial Vaastu</h3>
                        <p>Factories, plant layouts, machinery, utilities and industrial expansion.</p><a
                            href="<?php echo esc_url(home_url('/industrial-vaastu/')); ?>"
                            data-cta="svc_industrial">Explore service →</a>
                    </div>
                </article>
                <article class="service service--uniform">
                    <div class="pic"><img alt="Commercial architecture" decoding="async" loading="lazy"
                            src="<?php echo esc_url($homepage_design_assets . '/svc-commercial.jpg'); ?>" /></div>
                    <div class="service-content">
                        <h3>Commercial Vaastu</h3>
                        <p>Commercial complexes, hospitality, real estate and mixed-use developments.</p><a
                            href="<?php echo esc_url(home_url('/services/')); ?>" data-cta="svc_commercial">Explore
                            service →</a>
                    </div>
                </article>
                <article class="service service--uniform">
                    <div class="pic"><img alt="Modern residence" decoding="async" loading="lazy"
                            src="<?php echo esc_url($homepage_design_assets . '/svc-residential.jpg'); ?>" /></div>
                    <div class="service-content">
                        <h3>Residential Vaastu</h3>
                        <p>Homes, apartments, villas, residential plots and existing properties.</p><a
                            href="<?php echo esc_url(home_url('/residential-vaastu/')); ?>"
                            data-cta="svc_residential">Explore service →</a>
                    </div>
                </article>
                <article class="service service--uniform">
                    <div class="pic"><img alt="Large-scale architecture" decoding="async" loading="lazy"
                            src="<?php echo esc_url($homepage_design_assets . '/svc-townships.jpg'); ?>" /></div>
                    <div class="service-content">
                        <h3>Townships &amp; Master Planning</h3>
                        <p>Large-scale developments, site planning, community infrastructure and public facilities.</p>
                        <a href="<?php echo esc_url(home_url('/services/')); ?>" data-cta="svc_townships">Explore
                            service →</a>
                    </div>
                </article>
                <article class="service service--uniform">
                    <div class="pic"><img alt="Illustrative temple architecture" decoding="async" loading="lazy"
                            src="<?php echo esc_url($homepage_design_assets . '/temple-space-card.JPG'); ?>" /></div>
                    <div class="service-content">
                        <h3>Temples &amp; Spiritual Spaces</h3>
                        <p>Vaastu and Jyotisha guidance for Hindu temples and sacred complexes, from the choice of land
                            to the consecration of the deity. It covers site and orientation, the sanctum, shrines,
                            Mandapas and courtyards, the review of existing temples, and the auspicious Muhurta for each
                            stage.</p>
                        <p> Dr. Ravi Rao works with architects, sthapatis and temple committees, and conducts the
                            rituals together with his team of Brahmin priests.
                        </p><a href="<?php echo esc_url(home_url('/temple-vaastu/')); ?>" data-cta="svc_temples">Explore
                            service →</a>
                    </div>
                </article>
            </div>
        </div>
    </section>
    <section class="red-statement">
        <div class="wrap red-statement-inner">
            <h2>Every project deserves a thoughtful beginning</h2>
            <div>
                <p>From the first site plan to the final layout, explore Vaastu guidance tailored to the nature and
                    scale of your development.</p>
                <p class="rs-help">Not sure which consultation fits your project? <a class="rs-link"
                        href="#business-enquiry" data-cta="band_consult">Describe it in a few lines</a> and the team
                    will guide you to the right starting point.</p>
            </div>
        </div>
    </section>
    <section class="section method">
        <div class="wrap method-grid">
            <div>
                <div class="eyebrow">04 / Our approach</div>
                <h2 class="serif">From first plans to thoughtful recommendations</h2>
                <p class="lead">An individual assessment that respects the realities of architecture, operations and
                    project planning.</p>
                <div class="steps">
                    <div class="step"><b>01</b>
                        <div>
                            <h3>Understand the project</h3>
                            <p>Review the site, objectives, available plans and practical requirements.</p>
                        </div>
                    </div>
                    <div class="step"><b>02</b>
                        <div>
                            <h3>Evaluate the space</h3>
                            <p>Assess orientation, spatial arrangement and relevant Vaastu considerations.</p>
                        </div>
                    </div>
                    <div class="step"><b>03</b>
                        <div>
                            <h3>Guide implementation</h3>
                            <p>Communicate recommendations to owners, architects and project teams.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="method-image"><img alt="Dr. Ravi Rao reviewing site plans with a client" width="1600"
                    height="1052" decoding="async" loading="lazy"
                    src="<?php echo esc_url($homepage_design_assets . '/approach-consultation.jpg'); ?>" /><span
                    class="mi-tag">Reviewing plans with a client</span></div>
        </div>
    </section>
    <section aria-labelledby="video-title" class="video-feature" id="featured-video">
        <div class="wrap">
            <div class="video-heading">
                <div class="eyebrow">THE RAVI RAO PERSPECTIVE</div>
                <h2 id="video-title">Experience the Approach Behind the Vision</h2>
                <p>A closer look at the principles, experience and perspective behind Dr. Ravi Rao’s Astro-Vaastu
                    consultations.</p>
            </div>
            <div class="video-frame" data-youtube-id="KdKxlitTMsU"><button class="vf-poster" id="play-ravi-video"
                    type="button" aria-label="Play video: the Ravi Rao perspective"><span class="vf-play"><svg
                            viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M8 5v14l11-7z" />
                        </svg></span><span class="vf-label">Watch the video</span></button></div>
            <p class="video-alt">Embedded player not loading? <a href="https://www.youtube.com/watch?v=KdKxlitTMsU"
                    rel="noopener noreferrer" target="_blank">Watch on YouTube</a></p>
        </div>
    </section>
    <section class="section sectors" id="sectors">
        <div class="wrap">
            <div class="section-heading">
                <div>
                    <div class="eyebrow">05 / Sectors</div>
                    <h2 class="serif">Vaastu for complex<br />business environments</h2>
                </div>
                <p class="lead">Focused guidance for the spaces where organizations work, build and serve their
                    customers.</p>
            </div>
            <div class="sector-grid"><a class="sector" href="<?php echo esc_url(home_url('/industrial-vaastu/')); ?>"
                    data-cta="sector_industrial"><svg class="sc-ic" viewBox="0 0 48 48" aria-hidden="true">
                        <path d="M5 41V19l10 6v-6l10 6v-6l10 6V9h8v32z" />
                        <path d="M11 34h4M21 34h4M31 34h4" />
                        <circle class="smk smk1" cx="39" cy="5" r="2" />
                        <circle class="smk smk2" cx="39" cy="5" r="1.6" />
                    </svg>
                    <h3>Manufacturing &amp; Industrial Plants</h3><span>Explore →</span>
                </a><a class="sector" href="<?php echo esc_url(home_url('/services/')); ?>"
                    data-cta="sector_corporate"><svg class="sc-ic" viewBox="0 0 48 48" aria-hidden="true">
                        <rect x="5" y="8" width="38" height="25" rx="3" />
                        <path d="M24 33v7M16 40h16" />
                        <path class="bar b1" d="M15 28v-6" />
                        <path class="bar b2" d="M22 28V16" />
                        <path class="bar b3" d="M29 28v-8" />
                        <path class="bar b4" d="M36 28V14" />
                    </svg>
                    <h3>Corporate Offices &amp; IT Companies</h3><span>Explore →</span>
                </a><a class="sector" href="<?php echo esc_url(home_url('/services/')); ?>"
                    data-cta="sector_realestate"><svg class="sc-ic" viewBox="0 0 48 48" aria-hidden="true">
                        <rect x="12" y="5" width="24" height="37" rx="1.5" />
                        <path class="win w1" d="M18 13h3" />
                        <path class="win w2" d="M27 13h3" />
                        <path class="win w3" d="M18 21h3" />
                        <path class="win w4" d="M27 21h3" />
                        <path class="win w5" d="M18 29h3" />
                        <path class="win w6" d="M27 29h3" />
                        <path d="M21 42v-7h6v7" />
                    </svg>
                    <h3>Real Estate &amp; Construction</h3><span>Explore →</span>
                </a><a class="sector" href="<?php echo esc_url(home_url('/services/')); ?>"
                    data-cta="sector_hospitality"><svg class="sc-ic" viewBox="0 0 48 48" aria-hidden="true">
                        <path d="M8 19l3-11h26l3 11z" />
                        <path d="M8 19a4 4 0 0 0 8 0 4 4 0 0 0 8 0 4 4 0 0 0 8 0 4 4 0 0 0 8 0" />
                        <path d="M10 23v18h28V23" />
                        <path d="M20 41V30h8v11" />
                        <circle class="tw" cx="24" cy="26.5" r="1.7" />
                    </svg>
                    <h3>Hospitality &amp; Retail</h3><span>Explore →</span>
                </a></div>
        </div>
    </section>

    <?php if ($homepage_gallery_query->have_posts()) : ?>
        <section class="section home-gallery" id="gallery" aria-labelledby="home-gallery-title">
            <div class="wrap">
                <div class="section-heading home-gallery__heading">
                    <div>
                        <div class="eyebrow">06 / Gallery</div>
                        <h2 class="serif" id="home-gallery-title">Moments from our work</h2>
                    </div>
                    <p class="lead">Selected projects, gatherings and milestones from Dr. Ravi Rao’s journey.</p>
                </div>
                <div class="home-gallery__grid">
                    <?php while ($homepage_gallery_query->have_posts()) : $homepage_gallery_query->the_post(); ?>
                        <?php
                        $homepage_gallery_types = get_the_terms(get_the_ID(), 'journal_type');
                        $homepage_gallery_type = is_array($homepage_gallery_types) && !empty($homepage_gallery_types)
                            ? $homepage_gallery_types[0]->name
                            : __('Featured', 'ravirao-theme');
                        ?>
                        <a class="home-gallery__card" href="<?php echo esc_url(get_permalink()); ?>">
                            <span class="home-gallery__media">
                                <?php echo get_the_post_thumbnail(get_the_ID(), 'large', [
                                    'class' => 'home-gallery__image',
                                    'alt' => get_the_title(),
                                    'loading' => 'lazy',
                                    'decoding' => 'async',
                                ]); ?>
                            </span>
                            <span class="home-gallery__copy">
                                <span class="home-gallery__type"><?php echo esc_html($homepage_gallery_type); ?></span>
                                <span class="home-gallery__title"><?php echo esc_html(get_the_title()); ?></span>
                                <span class="home-gallery__arrow" aria-hidden="true">↗</span>
                            </span>
                        </a>
                    <?php endwhile; ?>
                </div>
                <div class="home-gallery__footer">
                    <a class="home-gallery__link" href="<?php echo esc_url(get_post_type_archive_link('gallery')); ?>">
                        Explore the full gallery <span aria-hidden="true">→</span>
                    </a>
                </div>
            </div>
        </section>
        <?php wp_reset_postdata(); ?>
    <?php endif; ?>

    <?php get_template_part('template-parts/sections/industry-testimonials', null, ['variant' => 'homepage-design']); ?>

    <section class="section books" id="books">
        <div class="wrap">
            <div class="section-heading">
                <div>
                    <div class="eyebrow">08 / Books</div>
                    <h2 class="serif">Books by Dr. Ravi Rao</h2>
                </div>
                <p class="lead">Works on mundane astrology, sports analysis and Vaastu Shastra, available on Amazon.in.
                </p>
            </div>
            <div class="books-grid">
                <figure class="books-photo"><img
                        src="<?php echo esc_url($homepage_design_assets . '/books-author.jpg'); ?>"
                        alt="Dr. Ravi Rao with his books A Nation's Prophecy and Sports Astrology" width="1280"
                        height="853" loading="lazy" decoding="async" /></figure>
                <ul class="book-list">
                    <li><a class="book" href="https://www.amazon.in/Nations-Prophecy-Mundane-Astrology/dp/8192304965"
                            target="_blank" rel="noopener noreferrer" data-cta="book_nations_prophecy"><span
                                class="cover"><img
                                    src="<?php echo esc_url($homepage_design_assets . '/book-nations-prophecy.jpg'); ?>"
                                    alt="Cover of A Nation's Prophecy" width="429" height="570" loading="lazy"
                                    decoding="async" /></span><span class="bk-tx"><b>A Nation’s
                                    Prophecy</b><em>Inclusive Methodology of Mundane Astrology</em><span>A method for
                                    reading the astrology of nations and world events.</span><u>Buy on Amazon.in
                                    →</u></span></a></li>
                    <li><a class="book"
                            href="https://www.amazon.in/Sports-Astrology-Inclusive-Methodology-Analysis/dp/B0DTY7TDTY"
                            target="_blank" rel="noopener noreferrer" data-cta="book_sports_astrology"><span
                                class="cover"><img
                                    src="<?php echo esc_url($homepage_design_assets . '/book-sports-astrology.jpg'); ?>"
                                    alt="Cover of Sports Astrology" width="435" height="573" loading="lazy"
                                    decoding="async" /></span><span class="bk-tx"><b>Sports Astrology</b><em>The
                                    Inclusive Methodology of Game Analysis</em><span>An astrological approach to
                                    analysing games and tournaments such as the World Cup, T-20 and IPL.</span><u>Buy on
                                    Amazon.in →</u></span></a></li>
                    <li><a class="book" href="https://www.amazon.in/Vaastu-Shastra-Everyone-Ravi-Raos/dp/8196245521"
                            target="_blank" rel="noopener noreferrer" data-cta="book_vaastu_everyone"><span
                                class="cover"><img
                                    src="<?php echo esc_url($homepage_design_assets . '/book-vaastu-everyone.jpg'); ?>"
                                    alt="Cover of Vaastu Shastra for Everyone" width="435" height="552" loading="lazy"
                                    decoding="async" /></span><span class="bk-tx"><b>Vaastu Shastra for
                                    Everyone</b><em>Dr. Ravi Rao’s</em><span>Vaastu Shastra presented for every reader,
                                    not only for specialists.</span><u>Buy on Amazon.in →</u></span></a></li>
                </ul>
            </div>
        </div>
    </section>
    <section class="section" id="media">
        <div class="wrap">
            <div class="section-heading">
                <div>
                    <div class="eyebrow">09 / In the public eye</div>
                    <h2 class="serif">Conversations &amp; perspectives</h2>
                </div>
                <p class="lead">Selected interviews, features and public appearances.</p>
            </div>
            <div class="media-feature-layout">
                <div class="media-collage" aria-label="Dr. Ravi Rao in the press">
                    <figure class="mc mc-cover"><img
                            src="<?php echo esc_url($homepage_design_assets . '/media-passion-cover.jpg'); ?>"
                            alt="Passion Vista, Collector's Edition, December 2020: Dr. Ravi Rao on the cover"
                            width="1000" height="978" loading="lazy" decoding="async" />
                        <figcaption>Passion Vista · Cover story</figcaption>
                    </figure>
                    <figure class="mc mc-spread"><img
                            src="<?php echo esc_url($homepage_design_assets . '/media-passion-spread.jpg'); ?>"
                            alt="Passion Vista feature spread: The Most Admired Global Indians 2020" width="1000"
                            height="800" loading="lazy" decoding="async" />
                        <figcaption>The Most Admired Global Indians 2020</figcaption>
                    </figure>
                    <figure class="mc mc-book"><img
                            src="<?php echo esc_url($homepage_design_assets . '/media-whoswho-book.jpg'); ?>"
                            alt="Who's Who of the Industries coffee-table book featuring Dr. Ravi Rao" width="1000"
                            height="958" loading="lazy" decoding="async" />
                        <figcaption>Who’s Who of the Industries</figcaption>
                    </figure>
                </div>
                <div class="media-feature-copy">
                    <div>
                        <div class="eyebrow">FEATURE STORY / PASSION VISTA</div>
                        <h3 class="serif">A perspective shaped by experience</h3>
                    </div>
                    <div>
                        <p>Featured in <em>Passion Vista</em>, Dr. Ravi Rao shares reflections on his professional
                            journey, the value of traditional knowledge and its place in contemporary life.</p>
                        <p>His work brings together Vaastu Shastra, Vedic astrology and consulting, with a focus on
                            thoughtful decisions for people, places and businesses.</p><a class="text-link"
                            href="<?php echo esc_url(home_url('/about-dr-ravi-rao/')); ?>" data-cta="media_about">More
                            about Dr. Ravi Rao →</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="section journal" id="journal">
        <div class="wrap">
            <div class="section-heading">
                <div class="eyebrow">10 / Blog</div>
            </div>
            <div class="blog-feature">
                <div class="blog-feature-photo"><img
                        alt="Original photograph of a prepared Bhoomi Poojan foundation pit" loading="lazy"
                        src="<?php echo esc_url($homepage_design_assets . '/blog-bhoomi-poojan.jpg'); ?>"
                        style="width:100%;height:100%;object-fit:contain;display:block;background:#eae6df" /></div>
                <div class="blog-feature-body">
                    <div class="blog-kicker">FEATURED ARTICLE</div>
                    <h2 class="serif">From Soil to Soul: The Untold Power of Bhoomi Poojan in Vastu Shastra</h2>
                    <p>Bhoomi Poojan is a traditional ceremony performed before construction begins — an expression of
                        gratitude to the Earth and an auspicious beginning for the spaces we build.</p>
                    <p>Dr. Ravi Rao explores the significance of choosing a suitable muhurta, invoking Lord Ganesha, and
                        honouring the five elements — Earth, Water, Fire, Air and Space — as part of the
                        foundation-laying ritual.</p><a class="blog-read"
                        href="<?php echo esc_url(home_url('/from-soil-to-soul-the-untold-power-of-bhoomi-poojan-in-vastu-shastra/')); ?>"
                        rel="noopener noreferrer" target="_blank">Read the Article →</a>
                </div>
            </div>
        </div>
    </section>
    <section class="section muhurat" id="muhurat">
        <div class="wrap muhurat-grid">
            <figure class="mh-photo"><img src="<?php echo esc_url($homepage_design_assets . '/muhurat-havan.jpg'); ?>"
                    alt="Muhurat symbols: a prepared havan kund with a sacred fire" width="909" height="672"
                    loading="lazy" decoding="async" /><span class="mh-glow" aria-hidden="true"></span>
                <figcaption>Muhurat · auspicious timing</figcaption>
            </figure>
            <div class="mh-copy">
                <div class="eyebrow">11 / Muhurat Calendar</div>
                <h2 class="serif">Explore the Full Muhurat Calendar</h2>
                <p class="lead">Auspicious dates and timings for important beginnings, from foundation laying and
                    housewarming to new ventures.</p><a class="btn" href="<?php echo esc_url(home_url('/muhurat/')); ?>"
                    data-cta="muhurat_calendar">View the Full Calendar →</a>
            </div>
        </div>
    </section>
    <section class="section travel" id="travel">
        <div class="wrap">
            <div class="section-heading">
                <div>
                    <div class="eyebrow">12 / Travel Calendar</div>
                    <h2 class="serif">Travel Calendar of Dr. Ravi Rao</h2>
                </div>
                <p class="lead">Where Dr. Ravi Rao will be: public engagements and visits in India and abroad.</p>
            </div>
            <?php get_template_part('template-parts/travel-calendar', null, ['anchor' => 'travel']); ?>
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
