<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main-content"><?php esc_html_e('Skip to content', 'ravirao-theme'); ?></a>
<div class="top-header-branded">
  <div class="header-left">
    <div class="header-contact">
      <span class="header-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M20 4H4C2.9 4 2 4.9 2 6v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/></svg></span>
      <a href="mailto:<?php echo esc_attr(antispambot(RAVIRAO_THEME_CONTACT_EMAIL)); ?>"><?php echo esc_html(antispambot(RAVIRAO_THEME_CONTACT_EMAIL)); ?></a>
    </div>
    <div class="header-contact">
      <span class="header-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.32.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.26.2 2.46.57 3.58a1 1 0 0 1-.25 1.01z"/></svg></span>
      <a href="tel:+919099608886">+91 90996 08886</a>
    </div>
  </div>
  <div class="header-right">
    <a class="header-social" href="https://www.facebook.com/DrRaviRaoOfficial/" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M13.5 21v-8h2.7l.4-3h-3.1V8.1c0-.9.3-1.5 1.6-1.5h1.7V3.9c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3V10H7.4v3h2.7v8z"/></svg>
    </a>
    <a class="header-social" href="https://x.com/DrRaviRao" target="_blank" rel="noopener noreferrer" aria-label="X">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
    </a>
    <a class="header-social" href="https://www.instagram.com/drravirao/" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" d="M7 2h10a5 5 0 0 1 5 5v10a5 5 0 0 1-5 5H7a5 5 0 0 1-5-5V7a5 5 0 0 1 5-5zm5 5a5 5 0 1 0 0 10 5 5 0 0 0 0-10zm5.5-2a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3z"/></svg>
    </a>
    <a class="header-social" href="https://www.youtube.com/@DrRaoOfficialVaastuInsights" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M23 7.1a3 3 0 0 0-2.1-2.1C19 4.5 12 4.5 12 4.5s-7 0-8.9.5A3 3 0 0 0 1 7.1 31 31 0 0 0 .5 12a31 31 0 0 0 .5 4.9A3 3 0 0 0 3.1 19c1.9.5 8.9.5 8.9.5s7 0 8.9-.5a3 3 0 0 0 2.1-2.1 31 31 0 0 0 .5-4.9 31 31 0 0 0-.5-4.9zM9.8 15.3V8.7l5.8 3.3z"/></svg>
    </a>
    <a class="header-social" href="https://www.linkedin.com/in/dr-ravi-rao-a883021a8/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M5.2 3.5a2 2 0 1 1 0 4 2 2 0 0 1 0-4zM3.5 9h3.4v11.5H3.5zm5.5 0h3.3v1.6h.1A3.6 3.6 0 0 1 15.7 8c3.5 0 4.2 2.3 4.2 5.2v7.3h-3.4V14c0-1.6 0-3.6-2.2-3.6s-2.5 1.7-2.5 3.5v6.6H9z"/></svg>
    </a>
  </div>
</div>
<div class="site-header-group">
<header class="site-header">
  <div class="container header-inner">
    <div class="site-brand">
      <a class="site-brand-logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?> home">
        <img src="<?php echo esc_url(get_theme_file_uri('/assets/images/homepage-design/ravirao-logo.webp')); ?>" alt="RAVIRAO" width="300" height="66">
      </a>
    </div>
    <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation">
      <span class="screen-reader-text"><?php esc_html_e('Toggle menu', 'ravirao-theme'); ?></span>
      <span class="menu-toggle-label" aria-hidden="true">Menu</span>
    </button>
    <nav id="primary-navigation" class="primary-navigation" aria-label="<?php esc_attr_e('Main navigation', 'ravirao-theme'); ?>">
      <?php wp_nav_menu(['theme_location' => 'primary', 'container' => false, 'fallback_cb' => false]); ?>
      <a class="header-consultation-cta" href="<?php echo esc_url(home_url('/#business-enquiry')); ?>">
        <span class="lg">Request a Consultation</span>
        <span class="sh">Consultation</span>
      </a>
    </nav>
  </div>
</header>
</div>
<main id="main-content" class="site-main" tabindex="-1">
