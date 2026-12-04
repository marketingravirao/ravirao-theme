<?php
/**
 * Shortcode [rr_jyotisha_articles latest="2"]
 *
 * Prints the "Articles on Jyotisha" block of the courses page (ONE gold frame around both parts):
 *  - LEFT  : the newest Journal article with topic "jyotish" (cover, first two paragraphs, byline, button),
 *  - RIGHT : "Latest articles" = the newest Journal articles of any topic (without the featured one)
 *
 * Assumptions taken from the staging markup (please confirm with the developer):
 *  - post type: journal; taxonomies journal_type (term "article") and journal_topic (term "jyotish")
 *  - the byline "By Aditya Ji" is stored in a custom field; the key below is a GUESS
 *  - if an article has no featured image, assets/journal-sky.webp is used as the cover
 *  - the cover box is a standard 16:9 on every screen: set the featured image of the article as an ordinary 16:9 picture (1600 x 900 or larger);
 *    any other shape is cropped to the centre
 *
 * Put it in the theme's functions.php (or a small plugin), upload assets/journal-sky.webp and assets/lotus-ornament.webp and fix $fallback and $lotus.
 * Then replace the whole static <div class="jc-frame">...</div> block (the gold frame) in the page with the shortcode.
 * STATUS: syntax-checked only (php -l), not run inside WordPress.
 */
add_shortcode('rr_jyotisha_articles', function ($atts) {
    $a = shortcode_atts(['latest' => 2], $atts, 'rr_jyotisha_articles');
    $fallback = get_stylesheet_directory_uri() . '/assets/images/journal/journal-sky.webp'; // FIX the path
    $lotus    = get_stylesheet_directory_uri() . '/assets/images/journal/lotus-ornament.webp'; // FIX the path
    $type = ['taxonomy' => 'journal_type', 'field' => 'slug', 'terms' => 'article'];

    $feat = new WP_Query([
        'post_type' => 'journal', 'post_status' => 'publish', 'posts_per_page' => 1,
        'tax_query' => ['relation' => 'AND', $type, ['taxonomy' => 'journal_topic', 'field' => 'slug', 'terms' => 'jyotish']],
    ]);
    if (!$feat->have_posts()) {
        return '';
    }
    $feat->the_post();
    $fid   = get_the_ID();
    $url   = get_permalink();
    $cover = get_the_post_thumbnail_url($fid, 'large') ?: $fallback;
    $by    = get_post_meta($fid, 'journal_author', true); // GUESS: ask for the real key
    $html  = apply_filters('the_content', get_the_content());
    preg_match_all('/<p[^>]*>(.*?)<\/p>/s', $html, $pm);
    $clean = function ($x) { return trim(wp_strip_all_tags($x)); };
    // short excerpt for the list: cut after a full sentence (about 200 characters), never in the middle of a word
    $short = function ($x) {
        $t = trim(wp_strip_all_tags($x));
        if (mb_strlen($t) <= 200) { return $t; }
        $c = mb_substr($t, 0, 200);
        $p = max((int) mb_strrpos($c, '. '), (int) mb_strrpos($c, '! '), (int) mb_strrpos($c, '? '));
        return $p > 80 ? mb_substr($c, 0, $p + 1) : wp_trim_words($t, 28, '…');
    };
    $paras = array_slice(array_values(array_filter(array_map($clean, $pm[1]))), 0, 2);
    $title = get_the_title();
    $date  = get_the_date('F j, Y');
    $iso   = get_the_date('c');
    wp_reset_postdata();

    $latest = new WP_Query([
        'post_type' => 'journal', 'post_status' => 'publish', 'posts_per_page' => max(1, (int) $a['latest']),
        'post__not_in' => [$fid], 'tax_query' => [$type],
    ]);

    ob_start(); ?>
    <div class="jc-frame"><img class="jc-frame__lotus" src="<?php echo esc_url($lotus); ?>" alt="" aria-hidden="true" loading="lazy">
        <i class="jc-fc jc-fc--tl"></i><i class="jc-fc jc-fc--tr"></i><i class="jc-fc jc-fc--bl"></i><i class="jc-fc jc-fc--br"></i><i class="jc-fd"></i>
        <div class="jc-jin">
        <article class="jc-post rr-glass">
            <a class="jc-post__cover" href="<?php echo esc_url($url); ?>" tabindex="-1" aria-hidden="true">
                <img src="<?php echo esc_url($cover); ?>" width="1672" height="941" loading="lazy" alt="">
            </a>
            <div class="jc-post__body">
                <div class="jc-post__main">
                    <p class="jc-meta"><span class="jc-tag">Article</span><span>Jyotish</span>
                        <time datetime="<?php echo esc_attr($iso); ?>"><?php echo esc_html($date); ?></time></p>
                    <h3><a href="<?php echo esc_url($url); ?>"><?php echo esc_html($title); ?></a></h3>
                    <?php foreach ($paras as $p) : ?><p class="jc-post__ex"><?php echo esc_html($p); ?></p><?php endforeach; ?>
                    <div class="jc-post__foot">
                        <?php if ($by) : ?><p class="jc-by"><?php echo esc_html($by); ?></p><?php endif; ?>
                        <a class="rr-btn rr-btn--ghost" href="<?php echo esc_url($url); ?>" data-cta="journal_read">Read the article &rarr;</a>
                    </div>
                </div>
            </div>
        </article>
        <?php if ($latest->have_posts()) : ?>
        <aside class="jc-latest rr-glass"><p class="jc-inside__t">Latest articles</p>
            <?php while ($latest->have_posts()) : $latest->the_post();
                $topics = wp_get_post_terms(get_the_ID(), 'journal_topic', ['fields' => 'names']); ?>
            <a class="jc-row" href="<?php echo esc_url(get_permalink()); ?>">
                <span class="jc-row__d"><b><?php echo esc_html(get_the_date('j')); ?></b><?php echo esc_html(get_the_date('M Y')); ?></span>
                <span>
                    <span class="jc-meta"><span class="jc-tag">Article</span><span><?php echo esc_html(implode(' · ', $topics)); ?></span></span>
                    <strong><?php echo esc_html(get_the_title()); ?></strong>
                    <span class="jc-row__ex"><?php echo esc_html($short(get_the_excerpt())); ?></span>
                </span>
                <span class="jc-row__arr" aria-hidden="true">&rarr;</span>
            </a>
            <?php endwhile; wp_reset_postdata(); ?>
            <a class="rr-link" href="<?php echo esc_url(home_url('/journal-type/article/')); ?>">All articles &rarr;</a>
        </aside>
        <?php endif; ?>
        </div>
    </div>
    <?php
    return ob_get_clean();
});
