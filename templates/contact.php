<?php
/*
Template Name: Contact
Template Post Type: page
*/
if (!defined('ABSPATH')) { exit; }

/*
 * The approved text goes in the page editor. The enquiry form is the site-wide
 * "Request a Consultation" form that the footer adds below this content
 * (#business-enquiry), so it is not repeated here: two copies of the same
 * GoHighLevel form on one page break its embed.
 */

ravirao_theme_style('ravirao-theme-info-pages', '/assets/css/info-pages.css', ['ravirao-theme-base']);

$rr_contact_map_url = 'https://www.google.com/maps/search/?api=1&query=B-302+Balleshwar+Square+Opp+ISKCON+Temple+S+G+Highway+Ahmedabad+380015';
$rr_contact_whatsapp_url = 'https://wa.me/919099608886?text=Hello%20Dr.%20Ravi%20Rao%2C%20I%20would%20like%20to%20request%20a%20consultation.';
$rr_contact_email = antispambot(RAVIRAO_THEME_CONTACT_EMAIL);

get_header();
while (have_posts()) :
    the_post();
    ?>
<div class="rr-info-page rr-info-page--contact">
  <header class="rr-info-hero">
    <div class="rr-container rr-info-hero__inner">
      <p class="rr-info-hero__eyebrow"><?php esc_html_e('Contact', 'ravirao-theme'); ?></p>
      <h1 class="rr-info-hero__title"><?php the_title(); ?></h1>
    </div>
  </header>

  <div class="rr-container rr-contact">
    <?php if (trim(get_the_content()) !== '') : ?>
      <div class="rr-info-prose rr-contact__intro">
        <?php the_content(); ?>
      </div>
    <?php endif; ?>

    <section class="rr-contact__details" aria-labelledby="rr-contact-details-title">
      <h2 class="rr-contact__heading" id="rr-contact-details-title"><?php esc_html_e('Visit or get in touch', 'ravirao-theme'); ?></h2>
      <div class="rr-contact__grid">
        <div class="rr-contact__card">
          <h3><?php esc_html_e('Office', 'ravirao-theme'); ?></h3>
          <address>
            B-302, Balleshwar Square,<br>
            Opp. ISKCON Temple, S. G. Highway,<br>
            Ahmedabad &ndash; 380015, Gujarat, India
          </address>
          <a class="rr-contact__link" href="<?php echo esc_url($rr_contact_map_url); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Open in Google Maps', 'ravirao-theme'); ?> <span aria-hidden="true">&rarr;</span></a>
        </div>
        <div class="rr-contact__card">
          <h3><?php esc_html_e('Phone and WhatsApp', 'ravirao-theme'); ?></h3>
          <p><a href="tel:+919099608886">+91 90996 08886</a></p>
          <a class="rr-contact__link" href="<?php echo esc_url($rr_contact_whatsapp_url); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Message on WhatsApp', 'ravirao-theme'); ?> <span aria-hidden="true">&rarr;</span></a>
        </div>
        <div class="rr-contact__card">
          <h3><?php esc_html_e('Email', 'ravirao-theme'); ?></h3>
          <p><a href="mailto:<?php echo esc_attr($rr_contact_email); ?>"><?php echo esc_html($rr_contact_email); ?></a></p>
          <p class="rr-contact__note"><?php esc_html_e('Consultations are held by appointment.', 'ravirao-theme'); ?></p>
        </div>
      </div>
      <p class="rr-contact__form-pointer"><a href="#business-enquiry"><?php esc_html_e('Send an enquiry using the form below', 'ravirao-theme'); ?> <span aria-hidden="true">&darr;</span></a></p>
    </section>
  </div>
</div>
    <?php
endwhile;
get_footer();
