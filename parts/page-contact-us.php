<?php if (!defined('ABSPATH')) { exit; } $b = amerat_biz(); ?>
<section class="band phero"><div class="wrap">
<div>
<ol class="crumbs" aria-label="Breadcrumb"><li><a href="<?php echo esc_url(amerat_url()); ?>">Home</a></li><li aria-current="page">Contact Us</li></ol>
<h1 class="rv">Contact Amerat Centre</h1>
<p class="lead rv" style="--d:.08s">Call, WhatsApp or visit our office opposite Union Medical Center in Al Nakheel, Ras Al Khaimah. We reply online within 24 hours.</p>
<div class="acts rv" style="--d:.16s"><?php echo amerat_wa_link('Hi, I saw your services on the website. Can we discuss now?', 'btn btn-wa', 'Chat on WhatsApp'); ?><a class="btn btn-line" href="tel:<?php echo esc_attr($b['tel']); ?>"><?php echo amerat_icon('i-ph'); ?><?php echo esc_html($b['phone']); ?></a></div>
</div>
<div class="bigseal" aria-hidden="true"><?php echo amerat_icon('i-pin'); ?></div>
</div></section>
<section class="band"><div class="wrap ct">
<div class="panel rv rv-l">
<span class="kick">Visa application</span>
<h2>Send us your request</h2>
<?php $form_id = 'contact'; include get_template_directory() . '/parts/form.php'; ?>
</div>
<div class="panel rv rv-r"><h3>Visit or contact us</h3><?php include get_template_directory() . '/parts/contact-info.php'; ?></div>
</div></section>
