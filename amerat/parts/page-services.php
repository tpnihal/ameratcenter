<?php if (!defined('ABSPATH')) { exit; } ?>
<section class="band phero"><div class="wrap">
<div>
<ol class="crumbs" aria-label="Breadcrumb"><li><a href="<?php echo esc_url(amerat_url()); ?>">Home</a></li><li aria-current="page">Services</li></ol>
<h1 class="rv">Visa, Tasheel and documents clearing services</h1>
<p class="lead rv" style="--d:.08s">Everything you need for UAE residency, work and business paperwork, handled by one experienced team in Ras Al Khaimah.</p>
<div class="acts rv" style="--d:.16s"><?php echo amerat_wa_link('Hi, which service do I need for my case?', 'btn btn-wa', 'Not sure? Ask us'); ?></div>
</div>
<div class="bigseal" aria-hidden="true"><?php echo amerat_icon('i-pass'); ?></div>
</div></section>
<section class="band"><div class="wrap">
<?php $cards = amerat_services(); include get_template_directory() . '/parts/cards.php'; ?>
</div></section>
<section class="band stone"><div class="wrap">
<div class="head"><div class="rv"><span class="kick">How we work</span><h2>Four simple steps</h2></div><p class="rv">We keep you updated in real time until your documents are ready.</p></div>
<?php include get_template_directory() . '/parts/steps.php'; ?>
</div></section>
<?php include get_template_directory() . '/parts/cta.php';
