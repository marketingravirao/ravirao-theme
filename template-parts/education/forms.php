<?php
if (!defined('ABSPATH')) {
    exit;
}

$form = isset($args['form']) ? sanitize_key($args['form']) : 'none';

if ($form === 'none') {
    return;
}

// "Register interest" form from GoHighLevel (form name: RR Register interest - courses and workshops).
// When the courses and workshops site is live, replace the markup below with a link to it.
$ghl_form_id = 'dBJyeZUNlZldWPOQE1Ik';
$ghl_interest = [
    'vaastu'           => 'Vaastu course',
    'workshop-request' => 'Seminar for a company or organisation',
];
$ghl_url = 'https://api.leadconnectorhq.com/widget/form/' . $ghl_form_id;
if (isset($ghl_interest[$form])) {
    $ghl_url = add_query_arg('interest', rawurlencode($ghl_interest[$form]), $ghl_url);
}
$ghl_frame_id = 'inline-' . $ghl_form_id . '-' . $form;

wp_enqueue_script('leadconnector-form-embed');
?>
<div class="business-enquiry-form">
  <iframe src="<?php echo esc_url($ghl_url); ?>" id="<?php echo esc_attr($ghl_frame_id); ?>" data-layout="{'id':'INLINE'}" data-trigger-type="alwaysShow" data-trigger-value="" data-activation-type="alwaysActivated" data-activation-value="" data-deactivation-type="neverDeactivate" data-deactivation-value="" data-form-name="RR Register interest - courses and workshops" data-height="459" data-layout-iframe-id="<?php echo esc_attr($ghl_frame_id); ?>" data-form-id="<?php echo esc_attr($ghl_form_id); ?>" title="Register interest form"></iframe>
</div>
