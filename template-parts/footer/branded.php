<?php
if (!defined('ABSPATH')) { exit; }
$rr_is_temple_vaastu_page = is_page_template('templates/temple-vaastu.php');
$rr_is_education_page = is_page_template('templates/education.php') || is_singular('education');
$rr_privacy_policy_url = get_privacy_policy_url();
if (!$rr_privacy_policy_url) {
    $rr_privacy_policy_url = home_url('/privacy-policy/');
}
?>
<?php if (!$rr_is_education_page) : ?>
<section class="business-enquiry-section<?php echo $rr_is_temple_vaastu_page ? '' : ' business-enquiry-section--standard'; ?>" id="business-enquiry" aria-labelledby="business-enquiry-heading">
    <?php if ($rr_is_temple_vaastu_page) : ?>
      <div class="business-enquiry-section__heading rr-container">
        <p class="rr-eyebrow rr-eyebrow--light business-enquiry-section__eyebrow">11 / Start a conversation</p>
        <h2 class="rr-section-title" id="business-enquiry-heading">Let’s Discuss Your Temple Project</h2>
        <div class="business-enquiry-section__ornament" aria-hidden="true">
          <svg viewBox="0 0 260 30" role="presentation">
            <g fill="none" stroke="#ffd479" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
              <path d="M0 15H96M164 15H260" stroke-opacity=".75"/>
              <path d="M130 3C139 9 141 19 130 27C119 19 121 9 130 3Z"/>
              <path d="M130 27C122 26 113 21 109 11C118 11 126 17 130 27Z"/>
              <path d="M130 27C138 26 147 21 151 11C142 11 134 17 130 27Z"/>
              <path d="M130 27C119 28 107 25 100 18C111 15 123 19 130 27Z"/>
              <path d="M130 27C141 28 153 25 160 18C149 15 137 19 130 27Z"/>
            </g>
            <circle cx="90" cy="15" r="2.4" fill="#fff1c9"/>
            <circle cx="170" cy="15" r="2.4" fill="#fff1c9"/>
            <circle cx="130" cy="15" r="2.6" fill="#fff1c9"/>
          </svg>
        </div>
      </div>
    <?php else : ?>
      <div class="business-enquiry-section__heading business-enquiry-section__heading--standard rr-container">
        <p class="rr-eyebrow rr-eyebrow--light business-enquiry-section__eyebrow">Consultation</p>
        <h2 class="rr-section-title" id="business-enquiry-heading">Let’s discuss your next project</h2>
      </div>
    <?php endif; ?>
    <div class="business-enquiry-layout rr-container<?php echo $rr_is_temple_vaastu_page ? ' business-enquiry-layout--temple' : ' business-enquiry-layout--standard'; ?>">
      <div class="business-enquiry-copy rr-reveal rr-reveal-left">
        <?php if ($rr_is_temple_vaastu_page) : ?>
          <p class="business-enquiry-section__consultation-label">Request a consultation</p>
          <h3 class="business-enquiry-section__temple-title">Thoughtful guidance begins with understanding your sacred space</h3>
          <p class="business-enquiry-section__description">Whether you are planning a new temple, restoring an existing sacred structure or preparing for consecration, Dr. Ravi Rao provides personalized Astro-Vaastu guidance and sacred ritual expertise tailored to the requirements of your temple project.</p>
          <p class="business-enquiry-section__services">Temple Vaastu &middot; Sacred Muhurta &middot; Consecration &amp; Rituals</p>
        <?php else : ?>
          <p class="business-enquiry-section__description">Whether you are planning a new development, reviewing an existing facility or seeking personal Vaastu guidance, begin with a conversation about your requirements.</p>
          <p class="business-enquiry-section__services">Corporate &middot; Industrial &middot; Commercial &middot; Residential &middot; Institutional</p>
        <?php endif; ?>
        <ul class="business-enquiry-section__channels">
          <li>
            <a href="tel:+919099608886">
              <span class="business-enquiry-section__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg>
              </span>
              <span class="business-enquiry-section__contact">+91 90996 08886<small>Call the office</small></span>
            </a>
          </li>
          <li>
            <a href="https://wa.me/919099608886?text=Hello%20Dr.%20Ravi%20Rao%2C%20I%20would%20like%20to%20request%20a%20consultation."
              target="_blank" rel="noopener noreferrer">
              <span class="business-enquiry-section__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M4 20l1.3-4.2A8 8 0 1 1 8.4 19z"/><path d="M9 9.5c.3 2.2 2.3 4.2 4.5 4.5l1.3-1.3-2-1-.8.7a3 3 0 0 1-1.6-1.6l.7-.8-1-2z"/></svg>
              </span>
              <span class="business-enquiry-section__contact">Message on WhatsApp<small><?php echo $rr_is_temple_vaastu_page ? 'Share your project details or architectural plans' : 'Share a plan or a few details'; ?></small></span>
            </a>
          </li>
          <li>
            <a href="mailto:<?php echo esc_attr(antispambot(RAVIRAO_THEME_CONTACT_EMAIL)); ?>">
              <span class="business-enquiry-section__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>
              </span>
              <span class="business-enquiry-section__contact"><?php echo esc_html(antispambot(RAVIRAO_THEME_CONTACT_EMAIL)); ?><small>Write to the team</small></span>
            </a>
          </li>
        </ul>
        <?php if ($rr_is_temple_vaastu_page) : ?>
          <p class="business-enquiry-section__appointment">Consultations are held by appointment.</p>
          <div class="business-enquiry-section__emblem" aria-hidden="true">
            <span class="business-enquiry-section__emblem-halo"></span>
            <img class="business-enquiry-section__emblem-icon" src="<?php echo esc_url(get_theme_file_uri('/assets/images/temple-vaastu/contact-emblem.webp')); ?>" alt="" width="640" height="640">
            <span class="business-enquiry-section__emblem-ring"><i></i></span>
            <span class="business-enquiry-section__emblem-trishula"><i></i></span>
            <span class="business-enquiry-section__emblem-flare"></span>
          </div>
        <?php else : ?>
          <p class="business-enquiry-section__appointment">Consultations are held by appointment. Share a few details and the team will get back to you.</p>
        <?php endif; ?>
      </div>
      <div class="business-enquiry-form rr-reveal rr-reveal-right">
        <?php if (!$rr_is_temple_vaastu_page) : ?>
          <h3 class="business-enquiry-section__form-title"><?php esc_html_e('Request a Consultation', 'ravirao-theme'); ?></h3>
        <?php endif; ?>
        <?php get_template_part('template-parts/sections/consultation-form-embed'); ?>
      </div>
    </div>
  </section>
<?php endif; ?>
</main>
<?php if ($rr_is_temple_vaastu_page) : ?>
<footer class="main-footer-branded-v2">
  <div class="footer-content-v2 rr-container">
    <div class="footer-col-v2 about">
      <a class="rr-site-footer__logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?> home">
        <img src="<?php echo esc_url(get_theme_file_uri('/assets/images/homepage-design/ravirao-logo.webp')); ?>" alt="RAVIRAO" width="300" height="66">
      </a>
      <div class="footer-heading-v2"><span class="footer-bar-v2"></span> <span>About</span></div>
      <p>Dr. Ravi Rao is an established astrologer and Vaastu consultant with over 30 years of experience. He specializes in corporate Astro-Vaastu analysis, Vaastu for industries, and holistic guidance for organizations and individuals.</p>
    </div>
    <div class="footer-col-v2 links">
      <div class="footer-heading-v2"><span class="footer-bar-v2"></span> <span>Links</span></div>
      <ul>
        <li><a href="<?php echo esc_url(home_url('/')); ?>"><span class="footer-link-arrow">&#8250;</span> <span class="footer-link-label">Home</span></a></li>
        <li><a href="<?php echo esc_url(home_url('/about-us/')); ?>"><span class="footer-link-arrow">&#8250;</span> <span class="footer-link-label">About</span></a></li>
        <li><a href="<?php echo esc_url(home_url('/about-us/page-publications/')); ?>"><span class="footer-link-arrow">&#8250;</span> <span class="footer-link-label">Publications &amp; Press</span></a></li>
        <li><a href="<?php echo esc_url(home_url('/clients/')); ?>"><span class="footer-link-arrow">&#8250;</span> <span class="footer-link-label">Clients</span></a></li>
        <li><a href="<?php echo esc_url(home_url('/blogs/')); ?>"><span class="footer-link-arrow">&#8250;</span> <span class="footer-link-label">Blogs</span></a></li>
        <li><a href="<?php echo esc_url(home_url('/services/')); ?>"><span class="footer-link-arrow">&#8250;</span> <span class="footer-link-label">Services</span></a></li>
        <li><a href="<?php echo esc_url(home_url('/#business-enquiry')); ?>"><span class="footer-link-arrow">&#8250;</span> <span class="footer-link-label">Contact</span></a></li>
      </ul>
    </div>
    <div class="footer-col-v2 contact">
      <div class="footer-heading-v2"><span class="footer-bar-v2"></span> <span>Get in Touch With Us</span></div>
      <div class="footer-contact-block">
        <address>
          B-302, Balleshwar Square, Opp. ISKCON Temple,<br>
          S. G. Highway, Ahmedabad – 380015,<br>
          Gujarat (India)<br>
          <a href="tel:+919099608886">+91-9099608886</a><br>
          <a href="mailto:<?php echo esc_attr(antispambot(RAVIRAO_THEME_CONTACT_EMAIL)); ?>"><?php echo esc_html(antispambot(RAVIRAO_THEME_CONTACT_EMAIL)); ?></a>
        </address>
        <ul class="footer-social-links-v2">
          <li><a href="https://www.facebook.com/DrRaviRaoOfficial/" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
            <span class="footer-social-icons dashicons dashicons-facebook-alt" aria-hidden="true"></span> <span class="footer-link-label">Facebook</span></a>
          </li>
          <li><a href="https://x.com/DrRaviRao" target="_blank" rel="noopener noreferrer" aria-label="X">
            <svg class="footer-social-icons footer-x-icon" viewBox="0 0 24 24" aria-hidden="true">
              <path fill="currentColor" d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
            </svg> <span class="footer-link-label">X (Twitter)</span></a>
          </li>
          <li><a href="https://www.instagram.com/drravirao/" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
            <span class="footer-social-icons dashicons dashicons-instagram" aria-hidden="true"></span> <span class="footer-link-label">Instagram</span></a>
          </li>
          <li><a href="https://www.youtube.com/@DrRaoOfficialVaastuInsights" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
            <span class="footer-social-icons dashicons dashicons-youtube" aria-hidden="true"></span> <span class="footer-link-label">YouTube</span></a>
          </li>
          <li><a href="https://www.linkedin.com/in/dr-ravi-rao-a883021a8/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">
            <span class="footer-social-icons dashicons dashicons-linkedin" aria-hidden="true"></span> <span class="footer-link-label">LinkedIn</span></a>
          </li>
        </ul>
      </div>
    </div>
  </div>
  <div class="footer-bottom-v2 rr-container">
    <span>&copy; 2026 Dr. Ravi Rao. All Rights Reserved.</span>
    <a href="<?php echo esc_url($rr_privacy_policy_url); ?>"><?php esc_html_e('Privacy Policy', 'ravirao-theme'); ?></a>
  </div>
</footer>
<?php else : ?>
<footer class="rr-site-footer" id="site-footer">
  <div class="rr-site-footer__inner">
    <div class="rr-site-footer__grid<?php echo has_nav_menu('footer_consultations') ? '' : ' rr-site-footer__grid--no-consultations'; ?>">
      <div class="rr-site-footer__brand">
        <a class="rr-site-footer__logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?> home">
          <img src="<?php echo esc_url(get_theme_file_uri('/assets/images/homepage-design/ravirao-logo.webp')); ?>" alt="RAVIRAO" width="300" height="66">
        </a>
        <p class="rr-site-footer__description">Specialized Astro-Vaastu guidance for businesses, industries, institutions and individuals.</p>
        <div class="rr-site-footer__follow">
          <span class="rr-eyebrow rr-eyebrow--light rr-site-footer__eyebrow">Follow</span>
          <ul class="rr-site-footer__social">
            <li>
              <a href="https://www.facebook.com/DrRaviRaoOfficial/" target="_blank" rel="noopener noreferrer" aria-label="Facebook" title="Facebook">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M13.6 20v-7h2.3l.4-2.8h-2.7V8.6c0-.8.3-1.3 1.4-1.3h1.4V4.8c-.3 0-1.1-.1-2.1-.1-2.1 0-3.5 1.3-3.5 3.6v1.9H8.5V13h2.3v7z"/></svg>
              </a>
            </li>
            <li>
              <a href="https://x.com/DrRaviRao" target="_blank" rel="noopener noreferrer" aria-label="X" title="X">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4.5h3.5l10.5 15h-3.5zM18.7 4.5l-6.4 7.2m-7 7.8 6.4-7.2"/></svg>
              </a>
            </li>
            <li>
              <a href="https://www.instagram.com/drravirao/" target="_blank" rel="noopener noreferrer" aria-label="Instagram" title="Instagram">
                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="4.5"/><circle cx="12" cy="12" r="3.6"/><path d="M16.9 7.1v.01"/></svg>
              </a>
            </li>
            <li>
              <a href="https://www.youtube.com/@DrRaoOfficialVaastuInsights" target="_blank" rel="noopener noreferrer" aria-label="YouTube" title="YouTube">
                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="6.5" width="18" height="11" rx="3"/><path d="M10.4 9.6v4.8l4.1-2.4z"/></svg>
              </a>
            </li>
            <li>
              <a href="https://www.linkedin.com/in/dr-ravi-rao-a883021a8/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" title="LinkedIn">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.5 9.5V18M6.5 5.8v.2M10.5 18V9.5m0 3.5c0-2 1.5-3.5 3.3-3.5 2 0 3.2 1.2 3.2 3.5V18"/></svg>
              </a>
            </li>
          </ul>
        </div>
      </div>

      <?php if (has_nav_menu('footer_consultations')) : ?>
        <nav class="rr-site-footer__column" aria-label="<?php esc_attr_e('Consultations', 'ravirao-theme'); ?>">
          <h2 class="rr-site-footer__heading">Consultations</h2>
          <?php
          wp_nav_menu([
              'theme_location' => 'footer_consultations',
              'container' => false,
              'fallback_cb' => false,
              'depth' => 1,
              'menu_class' => 'rr-site-footer__menu',
          ]);
          ?>
        </nav>
      <?php endif; ?>

      <nav class="rr-site-footer__column" aria-label="<?php esc_attr_e('Explore', 'ravirao-theme'); ?>">
        <h2 class="rr-site-footer__heading">Explore</h2>
        <?php if (has_nav_menu('footer')) : ?>
          <?php
          wp_nav_menu([
              'theme_location' => 'footer',
              'container' => false,
              'fallback_cb' => false,
              'depth' => 1,
              'menu_class' => 'rr-site-footer__menu',
          ]);
          ?>
        <?php else : ?>
          <ul class="rr-site-footer__menu">
            <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
            <li><a href="<?php echo esc_url(home_url('/about-us/')); ?>">About</a></li>
            <li><a href="<?php echo esc_url(home_url('/clients/')); ?>">Clients</a></li>
            <li><a href="<?php echo esc_url(home_url('/blogs/')); ?>">Blogs</a></li>
            <li><a href="<?php echo esc_url(home_url('/services/')); ?>">Services</a></li>
            <li><a href="<?php echo esc_url(home_url('/#business-enquiry')); ?>">Contact</a></li>
          </ul>
        <?php endif; ?>
      </nav>

      <div class="rr-site-footer__column rr-site-footer__contact">
        <h2 class="rr-site-footer__heading">Contact</h2>
        <address>
          B-302, Balleshwar Square,<br>
          Opp. ISKCON Temple, S. G. Highway,<br>
          Ahmedabad &ndash; 380015, Gujarat, India
        </address>
        <ul class="rr-site-footer__menu rr-site-footer__menu--contact">
          <li>
            <a class="rr-site-footer__tel" href="tel:+919099608886">
              <span class="rr-site-footer__contact-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg>
              </span>
              <span class="rr-site-footer__contact-label">+91 90996 08886</span>
            </a>
          </li>
          <li>
            <a href="https://wa.me/919099608886?text=Hello%20Dr.%20Ravi%20Rao%2C%20I%20would%20like%20to%20request%20a%20consultation." target="_blank" rel="noopener noreferrer">
              <!-- WhatsApp icon by Zest Icons, via SVG Repo; MIT: https://github.com/32pixelsCo/zest-icons/blob/master/packages/zest-free/LICENSE.md -->
              <span class="rr-site-footer__contact-icon rr-site-footer__contact-icon--whatsapp" aria-hidden="true">
                <svg viewBox="0 0 24 24" focusable="false"><path fill-rule="evenodd" clip-rule="evenodd" d="M3.50002 12C3.50002 7.30558 7.3056 3.5 12 3.5C16.6944 3.5 20.5 7.30558 20.5 12C20.5 16.6944 16.6944 20.5 12 20.5C10.3278 20.5 8.77127 20.0182 7.45798 19.1861C7.21357 19.0313 6.91408 18.9899 6.63684 19.0726L3.75769 19.9319L4.84173 17.3953C4.96986 17.0955 4.94379 16.7521 4.77187 16.4751C3.9657 15.176 3.50002 13.6439 3.50002 12ZM12 1.5C6.20103 1.5 1.50002 6.20101 1.50002 12C1.50002 13.8381 1.97316 15.5683 2.80465 17.0727L1.08047 21.107C0.928048 21.4637 0.99561 21.8763 1.25382 22.1657C1.51203 22.4552 1.91432 22.5692 2.28599 22.4582L6.78541 21.1155C8.32245 21.9965 10.1037 22.5 12 22.5C17.799 22.5 22.5 17.799 22.5 12C22.5 6.20101 17.799 1.5 12 1.5Z"/><path d="M14.2925 14.1824L12.9783 15.1081C12.3628 14.7575 11.6823 14.2681 10.9997 13.5855C10.2901 12.8759 9.76402 12.1433 9.37612 11.4713L10.2113 10.7624C10.5697 10.4582 10.6678 9.94533 10.447 9.53028L9.38284 7.53028C9.23954 7.26097 8.98116 7.0718 8.68115 7.01654C8.38113 6.96129 8.07231 7.046 7.84247 7.24659L7.52696 7.52195C6.76823 8.18414 6.3195 9.2723 6.69141 10.3741C7.07698 11.5163 7.89983 13.314 9.58552 14.9997C11.3991 16.8133 13.2413 17.5275 14.3186 17.8049C15.1866 18.0283 16.008 17.7288 16.5868 17.2572L17.1783 16.7752C17.4313 16.5691 17.5678 16.2524 17.544 15.9269C17.5201 15.6014 17.3389 15.308 17.0585 15.1409L15.3802 14.1409C15.0412 13.939 14.6152 13.9552 14.2925 14.1824Z"/></svg>
              </span>
              <span class="rr-site-footer__contact-label">WhatsApp</span>
            </a>
          </li>
          <li>
            <a href="mailto:<?php echo esc_attr(antispambot(RAVIRAO_THEME_CONTACT_EMAIL)); ?>">
              <span class="rr-site-footer__contact-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
              </span>
              <span class="rr-site-footer__contact-label"><?php echo esc_html(antispambot(RAVIRAO_THEME_CONTACT_EMAIL)); ?></span>
            </a>
          </li>
        </ul>
        <p class="rr-site-footer__appointment">Consultations by appointment</p>
        <a class="rr-site-footer__map" href="https://www.google.com/maps/search/?api=1&amp;query=B-302+Balleshwar+Square+Opp+ISKCON+Temple+S+G+Highway+Ahmedabad+380015" target="_blank" rel="noopener noreferrer">Open in Google Maps &nearr;</a>
      </div>
    </div>

    <div class="rr-site-footer__bottom">
      <span>&copy; <?php echo esc_html(date_i18n('Y')); ?> Dr. Ravi Rao</span>
      <div class="rr-site-footer__legal">
        <?php if ($rr_privacy_policy_url) : ?>
          <a href="<?php echo esc_url($rr_privacy_policy_url); ?>">Privacy Policy</a>
        <?php endif; ?>
        <a href="#top">Back to top &uarr;</a>
      </div>
    </div>
  </div>
</footer>
<?php endif; ?>
