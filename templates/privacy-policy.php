<?php
/*
Template Name: Privacy Policy
Template Post Type: page
*/
if (!defined('ABSPATH')) { exit; }

/*
 * The approved policy text goes in the page editor. Also choose this page in
 * Settings → Privacy so the footer and form links point to it.
 */

ravirao_theme_style('ravirao-theme-info-pages', '/assets/css/info-pages.css', ['ravirao-theme-base']);

// The cookie settings button only appears once Google Analytics is switched on.
$rr_show_cookie_settings = function_exists('ravirao_ga4_enabled') && ravirao_ga4_enabled();

get_header();
while (have_posts()) :
    the_post();
    ?>
<div class="rr-info-page rr-info-page--legal">
  <header class="rr-info-hero">
    <div class="rr-container rr-info-hero__inner">
      <p class="rr-info-hero__eyebrow"><?php esc_html_e('Legal', 'ravirao-theme'); ?></p>
      <h1 class="rr-info-hero__title"><?php the_title(); ?></h1>
      <p class="rr-info-hero__meta">
        <?php
        printf(
            /* translators: %s: date the page was last changed */
            esc_html__('Last updated: %s', 'ravirao-theme'),
            '<time datetime="' . esc_attr(get_the_modified_date(DATE_W3C)) . '">' . esc_html(get_the_modified_date('j F Y')) . '</time>'
        );
        ?>
      </p>
    </div>
  </header>

  <div class="rr-container">
    <article class="rr-info-prose rr-legal">
      <?php the_content(); ?>

      <?php if ($rr_show_cookie_settings) : ?>
        <p class="rr-legal__cookie-settings">
          <a class="rr-legal__button" href="#cookie-settings"><?php esc_html_e('Change cookie settings', 'ravirao-theme'); ?></a>
        </p>
      <?php endif; ?>
    </article>
  </div>
</div>
    <?php
endwhile;
get_footer(null, ['show_consultation' => false]);
