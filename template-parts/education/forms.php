<?php
if (!defined('ABSPATH')) {
    exit;
}

$form = isset($args['form']) ? sanitize_key($args['form']) : 'none';
$submit_label = isset($args['submit_label']) ? sanitize_text_field($args['submit_label']) : 'Submit';
$sessions = isset($args['sessions']) && is_array($args['sessions']) ? $args['sessions'] : [];

if ($form === 'none') {
    return;
}

$form_id = 'rr-education-' . $form . '-form';
?>
<form class="rr-education-form" id="<?php echo esc_attr($form_id); ?>">
  <?php if ($form === 'vaastu') : ?>
    <div class="rr-education-form-field"><label for="rr-va-n">Name *</label><input id="rr-va-n" name="name" type="text" required autocomplete="name"></div>
    <div class="rr-education-form-field"><label for="rr-va-e">E-mail *</label><input id="rr-va-e" name="email" type="email" required autocomplete="email"></div>
    <div class="rr-education-form-field"><label for="rr-va-w">WhatsApp (optional)</label><input id="rr-va-w" name="whatsapp" type="tel" autocomplete="tel"></div>
    <div class="rr-education-form-field"><label for="rr-va-r">I am a *</label><select id="rr-va-r" name="role" required><option value="" disabled selected>Select</option><option>Homeowner</option><option>Architect, engineer or builder</option><option>Business or factory owner</option><option>Aspiring Vaastu consultant</option></select></div>
    <div class="rr-education-form-field rr-education-form-field--full"><label for="rr-va-i">Interested in</label><select id="rr-va-i" name="interest"><option value="" disabled selected>Select</option><option>Vaastu foundations and principles</option><option>Applying Vaastu in practice</option><option>Vaastu for buildings and industry</option><option>Not sure yet</option></select></div>
  <?php elseif ($form === 'jyotish') : ?>
    <div class="rr-education-form-field"><label for="rr-jy-n">Name *</label><input id="rr-jy-n" name="name" type="text" required autocomplete="name"></div>
    <div class="rr-education-form-field"><label for="rr-jy-e">E-mail *</label><input id="rr-jy-e" name="email" type="email" required autocomplete="email"></div>
    <div class="rr-education-form-field"><label for="rr-jy-w">WhatsApp (optional)</label><input id="rr-jy-w" name="whatsapp" type="tel" autocomplete="tel"></div>
    <div class="rr-education-form-field"><label for="rr-jy-x">Your experience *</label><select id="rr-jy-x" name="experience" required><option value="" disabled selected>Select</option><option>I am new to Jyotish</option><option>I know the basics</option><option>I practise astrology</option></select></div>
    <div class="rr-education-form-field rr-education-form-field--full"><label for="rr-jy-g">Your goal *</label><select id="rr-jy-g" name="goal" required><option value="" disabled selected>Select</option><option>For myself</option><option>To practise professionally</option><option>To teach</option></select></div>
  <?php elseif ($form === 'workshop-register') : ?>
    <div class="rr-education-form-field rr-education-form-field--full"><label for="rr-wr-s">Session *</label><select id="rr-wr-s" name="session" required><option value="" disabled selected>Select</option><?php foreach ($sessions as $session) : ?><option><?php echo esc_html(($session['date'] ?? '') . ' · ' . ($session['title'] ?? '') . ' · ' . ($session['format'] ?? '')); ?></option><?php endforeach; ?></select></div>
    <div class="rr-education-form-field"><label for="rr-wr-n">Name *</label><input id="rr-wr-n" name="name" type="text" required autocomplete="name"></div>
    <div class="rr-education-form-field"><label for="rr-wr-e">E-mail *</label><input id="rr-wr-e" name="email" type="email" required autocomplete="email"></div>
    <div class="rr-education-form-field rr-education-form-field--full"><label for="rr-wr-w">WhatsApp (optional)</label><input id="rr-wr-w" name="whatsapp" type="tel" autocomplete="tel"></div>
  <?php elseif ($form === 'workshop-request') : ?>
    <div class="rr-education-form-field"><label for="rr-wq-t">I would like to request *</label><select id="rr-wq-t" name="type" required><option value="" disabled selected>Select</option><option>A workshop</option><option>A seminar for my organisation</option><option>A course</option></select></div>
    <div class="rr-education-form-field"><label for="rr-wq-s">Subject *</label><select id="rr-wq-s" name="subject" required><option value="" disabled selected>Select</option><option>Vaastu</option><option>Jyotish</option><option>Other</option></select></div>
    <div class="rr-education-form-field"><label for="rr-wq-n">Name *</label><input id="rr-wq-n" name="name" type="text" required autocomplete="name"></div>
    <div class="rr-education-form-field"><label for="rr-wq-e">E-mail *</label><input id="rr-wq-e" name="email" type="email" required autocomplete="email"></div>
    <div class="rr-education-form-field"><label for="rr-wq-w">WhatsApp (optional)</label><input id="rr-wq-w" name="whatsapp" type="tel" autocomplete="tel"></div>
    <div class="rr-education-form-field"><label for="rr-wq-o">Organisation (optional)</label><input id="rr-wq-o" name="organisation" type="text" autocomplete="organization"></div>
    <div class="rr-education-form-field"><label for="rr-wq-c">City or online *</label><input id="rr-wq-c" name="city" type="text" required></div>
    <div class="rr-education-form-field"><label for="rr-wq-g">Group size</label><select id="rr-wq-g" name="group"><option value="" disabled selected>Select</option><option>Up to 10</option><option>10–30</option><option>30 or more</option></select></div>
    <div class="rr-education-form-field rr-education-form-field--full"><label for="rr-wq-m">Preferred dates and details</label><textarea id="rr-wq-m" name="message" rows="5"></textarea></div>
  <?php endif; ?>
  <label class="rr-education-form-consent rr-education-form-field--full"><input type="checkbox" name="consent" required>
    <span>I understand this demonstration form only shows an on-page confirmation; my details are not sent or stored.</span>
  </label>
  <noscript><p class="rr-education-form-field--full">JavaScript is required to use this demonstration form. No submission will be sent.</p></noscript>
  <div class="rr-education-form-submit rr-education-form-field--full"><button class="rr-education-button" type="submit" disabled><?php echo esc_html($submit_label); ?></button></div>
  <p class="rr-education-form-success rr-education-form-field--full" role="status" aria-live="polite" hidden>Thank you. Your submission is confirmed on this page only; no details were sent or stored.</p>
</form>
