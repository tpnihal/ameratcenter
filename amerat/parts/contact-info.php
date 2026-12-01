<?php if (!defined('ABSPATH')) { exit; } $b = amerat_biz(); ?>
<div class="info">
<div><span class="ic"><?php echo amerat_icon('i-ph'); ?></span><span><b>Call or WhatsApp</b><a href="tel:<?php echo esc_attr($b['tel']); ?>"><?php echo esc_html($b['phone']); ?></a></span></div>
<div><span class="ic"><?php echo amerat_icon('i-mail'); ?></span><span><b>Email</b><a href="mailto:<?php echo esc_attr($b['email']); ?>"><?php echo esc_html($b['email']); ?></a></span></div>
<div><span class="ic"><?php echo amerat_icon('i-pin'); ?></span><span><b>Address</b><a href="<?php echo esc_url($b['maps']); ?>" target="_blank" rel="noopener"><?php echo esc_html($b['street'] . ', ' . $b['area'] . ', ' . $b['city']); ?></a></span></div>
<div><span class="ic"><?php echo amerat_icon('i-ig'); ?></span><span><b>Instagram</b><a href="<?php echo esc_url($b['ig']); ?>" target="_blank" rel="noopener">@amerat_centre</a></span></div>
</div>
<div class="map"><iframe src="<?php echo esc_url($b['embed']); ?>" title="Amerat Centre location on Google Maps" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe></div>
