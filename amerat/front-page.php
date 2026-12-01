<?php if (!defined('ABSPATH')) { exit; } get_header(); $b = amerat_biz(); ?>
<section class="band"><div class="wrap hero">
<div class="txt">
<p class="ar" lang="ar"><?php echo esc_html($b['ar']); ?></p>
<h1>Visa, Tasheel and document clearing in Ras Al Khaimah</h1>
<p class="lead">Amerat Centre handles your visas, residency, Emirates ID and government paperwork from start to finish, so you don't have to queue, guess or chase. Serving residents of Ras Al Khaimah and clients across all Emirates.</p>
<div class="acts">
<?php echo amerat_wa_link('Hi, I saw your services on the website. Can we discuss now?', 'btn btn-wa', 'Chat on WhatsApp'); ?>
<a class="btn btn-line" href="tel:<?php echo esc_attr($b['tel']); ?>"><?php echo amerat_icon('i-ph'); ?><?php echo esc_html($b['phone']); ?></a>
</div>
<div class="facts">
<div><b>24-hour</b><span>online response</span></div>
<div><b>All Emirates</b><span>visa and immigration</span></div>
<div><b>Al Nakheel, RAK</b><span>opposite Union Medical Center</span></div>
</div>
</div>
<div class="photo">
<div class="arch"><img src="<?php echo esc_url(amerat_img('reception.webp')); ?>" width="1024" height="768" alt="Amerat Centre reception desk in Al Nakheel, Ras Al Khaimah" fetchpriority="high"></div>
<img class="seal" src="<?php echo esc_url(amerat_img('logo.webp')); ?>" width="128" height="128" alt="">
<div class="tag"><span class="dot"></span><span><b>Walk-in office</b>Al Hudaiba Street, Al Nakheel</span></div>
</div>
</div></section>

<div class="strip" aria-hidden="true"><div class="strip-in">
<?php for ($k = 0; $k < 2; $k++) { foreach (amerat_services() as $sv) { echo '<span>' . esc_html($sv['name']) . '</span>'; } } ?>
</div></div>

<section class="band stone" id="services"><div class="wrap">
<div class="head">
<div class="rv"><span class="kick">Our services</span><h2>Choose the service you need</h2></div>
<p class="rv" style="--d:.1s">From a new employment visa to a ban removal or a vehicle approval, our team prepares, submits and follows up on every application for you.</p>
</div>
<?php $cards = amerat_services(); include get_template_directory() . '/parts/cards.php'; ?>
</div></section>

<section class="band about" id="about"><div class="wrap ab">
<div class="rv rv-l">
<span class="kick">About Amerat Centre</span>
<h2>A trusted visa and immigration agent in Ras Al Khaimah</h2>
<p>Amerat Typing Center offers comprehensive UAE visa services, including Tasheel services, immigration applications, visa renewals, family visas, Emirates ID processing and document handling for individuals and businesses across all Emirates.</p>
<p>From the first consultation to the final approval, we keep every step clear and get it done right the first time.</p>
<div class="acts"><a class="btn btn-gold" href="<?php echo esc_url(amerat_url('about-us')); ?>">More about us<?php echo amerat_icon('i-arrow'); ?></a></div>
</div>
<div class="ben">
<div class="rv"><?php echo amerat_icon('i-clock'); ?><b>Fast visa processing</b><span>Applications prepared and submitted without delays.</span></div>
<div class="rv" style="--d:.1s"><?php echo amerat_icon('i-wa'); ?><b>24-hour online response</b><span>Message us any time and get an answer on WhatsApp.</span></div>
<div class="rv" style="--d:.2s"><?php echo amerat_icon('i-compass'); ?><b>The best guidance</b><span>Clear advice on which visa or permit fits your case.</span></div>
<div class="rv" style="--d:.3s"><?php echo amerat_icon('i-users'); ?><b>Experienced team</b><span>Staff who know GDRFA, Tasheel and immigration procedures.</span></div>
</div>
</div></section>

<section class="band" id="process"><div class="wrap">
<div class="head">
<div class="rv"><span class="kick">How we work</span><h2>Delivering excellence every step of the way</h2></div>
<p class="rv" style="--d:.1s">Four simple steps, and we keep you updated in real time until your documents are ready.</p>
</div>
<?php include get_template_directory() . '/parts/steps.php'; ?>
</div></section>

<section class="band stone" id="contact"><div class="wrap ct">
<div class="panel rv rv-l">
<span class="kick">Visa application</span>
<h2>Looking for a visa application? Send us your request</h2>
<?php $form_id = 'home'; include get_template_directory() . '/parts/form.php'; ?>
</div>
<div class="panel rv rv-r">
<h3>Visit or contact us</h3>
<?php include get_template_directory() . '/parts/contact-info.php'; ?>
</div>
</div></section>
<?php get_footer();
