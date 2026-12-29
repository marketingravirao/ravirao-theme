<?php
/**
 * Google Analytics 4 with a cookie consent banner.
 *
 * Nothing is output until a GA4 Measurement ID is set. Add this line to
 * wp-config.php (above "That's all, stop editing!"):
 *
 *     define('RAVIRAO_GA4_ID', 'G-XXXXXXXXXX');
 *
 * Google's script is loaded only after the visitor presses "Accept". Before
 * that, no request goes to Google and no cookie is set.
 *
 * Events sent to GA4:
 *   generate_lead   GoHighLevel form submitted (form_id)
 *   whatsapp_click  link to wa.me / api.whatsapp.com (link_location)
 *   phone_click     tel: link (link_location)
 *   email_click     mailto: link (link_location)
 *   course_click    course button or link to onlineastrologyclasses.com (cta_id, link_url)
 *
 * Any link with href="#cookie-settings" (for example a custom link in the
 * footer menu) reopens the banner so visitors can change their choice.
 */

if (!defined('ABSPATH')) {
    exit;
}

function ravirao_ga4_id() {
    $id = defined('RAVIRAO_GA4_ID') ? trim((string) RAVIRAO_GA4_ID) : '';
    return preg_match('/^G-[A-Z0-9]+$/', $id) ? $id : '';
}

/** Logged-in editors and admins are not tracked, to keep the figures clean. */
function ravirao_ga4_enabled() {
    if (is_admin() || ravirao_ga4_id() === '') {
        return false;
    }
    return !(is_user_logged_in() && current_user_can('edit_posts'));
}

add_action('wp_footer', function () {
    if (!ravirao_ga4_enabled()) {
        return;
    }

    $privacy_url = get_privacy_policy_url();
    if (!$privacy_url) {
        $privacy_url = home_url('/privacy-policy/');
    }
    ?>
<div class="rr-consent" id="rr-consent" role="dialog" aria-live="polite" aria-labelledby="rr-consent-title" hidden>
  <p class="rr-consent__eyebrow"><?php esc_html_e('Cookies', 'ravirao-theme'); ?></p>
  <h2 class="rr-consent__title" id="rr-consent-title"><?php esc_html_e('Your privacy matters', 'ravirao-theme'); ?></h2>
  <p class="rr-consent__text">
    <?php esc_html_e('We would like to use analytics cookies to understand how visitors use this site. They are only set if you accept.', 'ravirao-theme'); ?>
    <a href="<?php echo esc_url($privacy_url); ?>"><?php esc_html_e('Privacy Policy', 'ravirao-theme'); ?></a>
  </p>
  <div class="rr-consent__actions">
    <button type="button" class="rr-consent__btn rr-consent__btn--secondary" data-rr-consent="denied"><?php esc_html_e('Decline', 'ravirao-theme'); ?></button>
    <button type="button" class="rr-consent__btn" data-rr-consent="granted"><?php esc_html_e('Accept', 'ravirao-theme'); ?></button>
  </div>
</div>
<style>
.rr-consent{position:fixed;left:24px;bottom:24px;z-index:99999;box-sizing:border-box;width:min(420px,calc(100vw - 48px));padding:26px 28px 24px;border-top:3px solid var(--rr-coral,#c93a2b);border-radius:6px;background:linear-gradient(110deg,#3a4f6b 0%,#22354e 55%,#0e2038 100%);color:rgba(246,240,228,.86);font-family:var(--font-body,"Satoshi",sans-serif);font-size:14px;line-height:1.6;box-shadow:0 18px 48px rgba(11,31,58,.35);animation:rr-consent-in .45s cubic-bezier(.2,.7,.2,1) both}
.rr-consent[hidden]{display:none}
.rr-consent__eyebrow{margin:0 0 6px;color:var(--rr-coral-light,#ffb2a7);font-size:11px;font-weight:700;letter-spacing:.16em;text-transform:uppercase}
.rr-consent .rr-consent__title{margin:0 0 10px;padding:0;border:0;color:#f6f0e4;font-family:var(--font-serif,"Instrument Serif",serif)!important;font-size:30px!important;font-weight:400;letter-spacing:-.02em;line-height:1.1}
.rr-consent__text{margin:0 0 20px}
.rr-consent__text a{color:var(--rr-coral-light,#ffb2a7);text-decoration:underline;text-underline-offset:2px}
.rr-consent__text a:hover{color:#fff}
.rr-consent__actions{display:flex;gap:10px;flex-wrap:wrap}
.rr-consent__btn{flex:1 1 0;display:inline-flex;align-items:center;justify-content:center;min-height:44px;margin:0;padding:12px 22px;border:1px solid var(--rr-coral,#c93a2b);border-radius:4px;background:var(--rr-coral,#c93a2b);color:#fff;font-family:inherit;font-size:12px;font-weight:800;letter-spacing:.06em;line-height:1.35;text-transform:uppercase;cursor:pointer;transition:transform .2s,background-color .2s,border-color .2s,color .2s}
.rr-consent__btn:hover{transform:translateY(-2px)}
.rr-consent__btn--secondary{border-color:rgba(246,240,228,.45);background:transparent;color:#f6f0e4}
.rr-consent__btn--secondary:hover{border-color:#f6f0e4;background:rgba(246,240,228,.08)}
.rr-consent__btn:focus-visible{outline:2px solid var(--rr-coral-light,#ffb2a7);outline-offset:3px}
@keyframes rr-consent-in{from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:none}}
@media (max-width:600px){.rr-consent{left:12px;right:12px;bottom:84px;width:auto;padding:22px 20px 20px}.rr-consent .rr-consent__title{font-size:26px!important}}
@media (prefers-reduced-motion:reduce){.rr-consent{animation:none}.rr-consent__btn{transition:none}.rr-consent__btn:hover{transform:none}}
</style>
<script>
(function () {
  var GA_ID = <?php echo wp_json_encode(ravirao_ga4_id()); ?>;
  var KEY = 'rr_consent';
  var MAX_AGE = 365 * 24 * 60 * 60 * 1000; // ask again after 12 months
  var banner = document.getElementById('rr-consent');
  var loaded = false;
  var queue = [];

  function readChoice() {
    try {
      var c = JSON.parse(localStorage.getItem(KEY) || 'null');
      if (c && (c.v === 'granted' || c.v === 'denied') && Date.now() - c.t < MAX_AGE) { return c.v; }
    } catch (e) {}
    return null;
  }

  function saveChoice(v) {
    try { localStorage.setItem(KEY, JSON.stringify({ v: v, t: Date.now() })); } catch (e) {}
  }

  function deleteGaCookies() {
    var host = location.hostname.replace(/^www\./, '');
    document.cookie.split(';').forEach(function (c) {
      var name = c.split('=')[0].trim();
      if (name === '_ga' || name.indexOf('_ga_') === 0) {
        ['', '; domain=.' + host, '; domain=' + location.hostname].forEach(function (d) {
          document.cookie = name + '=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/' + d;
        });
      }
    });
  }

  // Loads gtag.js once only, so a visit is never counted twice.
  function loadGa() {
    if (loaded || window.rrGaLoaded) { return; }
    loaded = window.rrGaLoaded = true;
    window.dataLayer = window.dataLayer || [];
    window.gtag = function () { window.dataLayer.push(arguments); };
    window['ga-disable-' + GA_ID] = false;
    gtag('js', new Date());
    gtag('config', GA_ID);
    var s = document.createElement('script');
    s.async = true;
    s.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(GA_ID);
    document.head.appendChild(s);
    queue.splice(0).forEach(function (e) { gtag('event', e[0], e[1]); });
  }

  function track(name, params) {
    if (readChoice() !== 'granted') { return; }
    if (loaded) { gtag('event', name, params || {}); } else { queue.push([name, params || {}]); }
  }

  function apply(choice) {
    if (choice === 'granted') {
      loadGa();
    } else {
      window['ga-disable-' + GA_ID] = true;
      deleteGaCookies();
    }
  }

  function showBanner() { banner.hidden = false; }

  banner.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-rr-consent]');
    if (!btn) { return; }
    var choice = btn.getAttribute('data-rr-consent');
    var before = readChoice();
    saveChoice(choice);
    banner.hidden = true;
    // Withdrawing consent after GA has loaded needs a reload to stop it fully.
    if (choice === 'denied' && before === 'granted' && loaded) { apply(choice); location.reload(); return; }
    apply(choice);
  });

  var current = readChoice();
  if (current) { apply(current); } else { showBanner(); }

  // ---- Event tracking ----
  function where(el) {
    if (el.closest('header, .site-header')) { return 'header'; }
    if (el.closest('footer, .site-footer')) { return 'footer'; }
    if (el.classList.contains('wa-float')) { return 'floating_button'; }
    return 'content';
  }

  document.addEventListener('click', function (e) {
    var a = e.target.closest('a[href]');
    if (!a) { return; }
    var href = a.getAttribute('href') || '';

    if (href === '#cookie-settings') {
      e.preventDefault();
      showBanner();
      return;
    }
    if (/^tel:/i.test(href)) {
      track('phone_click', { link_location: where(a) });
    } else if (/^mailto:/i.test(href)) {
      track('email_click', { link_location: where(a) });
    } else if (/(^|\/\/)(wa\.me|api\.whatsapp\.com|(www\.)?whatsapp\.com)\b/i.test(href)) {
      track('whatsapp_click', { link_location: where(a) });
    } else if (/onlineastrologyclasses\.com/i.test(href) || a.matches('.rr-education-button, .jyotisha-hero__cta')) {
      track('course_click', { cta_id: a.getAttribute('data-cta') || (a.textContent || '').trim().slice(0, 80), link_url: a.href });
    }
  }, true);

  // GoHighLevel forms run in an iframe and tell the page when they are sent.
  var lastLead = {};
  window.addEventListener('message', function (e) {
    if (!/(^|\.)(leadconnectorhq\.com|msgsndr\.com)$/i.test((e.origin || '').replace(/^https?:\/\//, ''))) { return; }
    var d = e.data;
    var submitted = (Array.isArray(d) && d[0] === 'set-sticky-contacts') ||
      (typeof d === 'string' && /form[-_ ]?submit/i.test(d)) ||
      (d && typeof d === 'object' && /form[-_ ]?submit/i.test(String(d.type || d.event || d.action || '')));
    if (!submitted) { return; }
    var formId = '';
    document.querySelectorAll('iframe[data-form-id]').forEach(function (f) {
      if (f.contentWindow === e.source) { formId = f.getAttribute('data-form-id'); }
    });
    var key = formId || 'unknown';
    if (lastLead[key] && Date.now() - lastLead[key] < 5000) { return; } // one event per submission
    lastLead[key] = Date.now();
    track('generate_lead', { form_id: key, page_path: location.pathname });
  });
})();
</script>
    <?php
}, 50);
