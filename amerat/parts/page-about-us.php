<?php if (!defined('ABSPATH')) { exit; } $b = amerat_biz(); ?>
<section class="band phero"><div class="wrap">
<div>
<ol class="crumbs" aria-label="Breadcrumb"><li><a href="<?php echo esc_url(amerat_url()); ?>">Home</a></li><li aria-current="page">About Us</li></ol>
<h1 class="rv">About Amerat Centre</h1>
<p class="lead rv" style="--d:.08s">A trusted typing, visa and documents clearing centre in Al Nakheel, Ras Al Khaimah, helping individuals, families and businesses across all Emirates.</p>
</div>
<div class="bigseal" aria-hidden="true"><img src="<?php echo esc_url(amerat_img('logo.webp')); ?>" width="200" height="200" alt=""></div>
</div></section>

<section class="band"><div class="wrap hero">
<div class="prose rv rv-l">
<span class="kick">Who we are</span>
<h2>We are a trusted visa and immigration agent</h2>
<p>Amerat Typing Center offers comprehensive UAE visa services, including Tasheel services, immigration applications, visa renewals, family visas, Emirates ID processing and document handling for individuals and businesses across all Emirates.</p>
<p>Our office on Al Hudaiba Street, opposite Union Medical Center, is a calm and welcoming place where our team takes the time to understand your case. From the first consultation to the final approval, we keep every step clear and get it done right the first time.</p>
<p>Many of our clients come back to us for every visa, renewal and document, and recommend us to their friends and colleagues. That trust is what we work for every day.</p>
<div class="acts"><?php echo amerat_wa_link('Hi, I would like to speak with your team.', 'btn btn-wa', 'Talk to our team'); ?><a class="btn btn-line" href="<?php echo esc_url(amerat_url('services')); ?>">Our services</a></div>
</div>
<div class="photo rv rv-r">
<div class="arch"><img src="<?php echo esc_url(amerat_img('reception.webp')); ?>" width="1024" height="768" alt="Reception at Amerat Centre, Al Nakheel, Ras Al Khaimah" loading="lazy"></div>
<img class="seal" src="<?php echo esc_url(amerat_img('logo.webp')); ?>" width="128" height="128" alt="">
</div>
</div></section>

<section class="band about"><div class="wrap">
<div class="head"><div class="rv"><span class="kick">Why choose Amerat</span><h2>Exceptional service you can trust</h2></div><p class="rv" style="color:var(--brownSoft)">Our clients choose us for quick processing, honest advice and a team that answers when they need it.</p></div>
<div class="ben" style="grid-template-columns:repeat(auto-fit,minmax(220px,1fr))">
<div class="rv"><?php echo amerat_icon('i-clock'); ?><b>Fast visa processing</b><span>Applications prepared and submitted without delays.</span></div>
<div class="rv" style="--d:.1s"><?php echo amerat_icon('i-wa'); ?><b>24-hour online response</b><span>Message us any time and get an answer on WhatsApp.</span></div>
<div class="rv" style="--d:.2s"><?php echo amerat_icon('i-compass'); ?><b>The best guidance</b><span>Clear advice on which visa or permit fits your case.</span></div>
<div class="rv" style="--d:.3s"><?php echo amerat_icon('i-shield'); ?><b>Legal immigration success</b><span>Every application done the correct, legal way.</span></div>
</div>
</div></section>

<section class="band"><div class="wrap">
<div class="head"><div class="rv"><span class="kick">How we work</span><h2>Delivering excellence every step of the way</h2></div><p class="rv">From consultation to delivery, you always know what happens next.</p></div>
<?php include get_template_directory() . '/parts/steps.php'; ?>
</div></section>
<?php include get_template_directory() . '/parts/cta.php';
