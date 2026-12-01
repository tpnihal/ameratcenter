<?php if (!defined('ABSPATH')) { exit; } $b = amerat_biz();
$cta_title = isset($cta_title) ? $cta_title : 'Need help with a visa or document?';
$cta_text = isset($cta_text) ? $cta_text : 'Message us now. We usually reply within minutes during office hours, and within 24 hours online.';
$cta_wa = isset($cta_wa) ? $cta_wa : 'Hi, I saw your services on the website. Can we discuss now?'; ?>
<section class="band tight"><div class="wrap">
<div class="cta rv rv-z">
<div><h2><?php echo esc_html($cta_title); ?></h2><p><?php echo esc_html($cta_text); ?></p></div>
<div class="acts"><?php echo amerat_wa_link($cta_wa, 'btn btn-wa', 'Chat on WhatsApp'); ?><a class="btn btn-light" href="tel:<?php echo esc_attr($b['tel']); ?>"><?php echo amerat_icon('i-ph'); ?><?php echo esc_html($b['phone']); ?></a></div>
</div>
</div></section>
