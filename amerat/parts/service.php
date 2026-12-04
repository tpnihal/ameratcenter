<?php if (!defined('ABSPATH')) { exit; } $b = amerat_biz();
$wa_text = "Hi, I'd like help with " . $s['name'] . '.'; ?>
<section class="band phero"><div class="wrap">
<div>
<ol class="crumbs" aria-label="Breadcrumb"><li><a href="<?php echo esc_url(amerat_url()); ?>">Home</a></li><li><a href="<?php echo esc_url(amerat_url('services')); ?>">Services</a></li><li aria-current="page"><?php echo esc_html($s['name']); ?></li></ol>
<h1 class="rv"><?php echo esc_html($s['h1']); ?></h1>
<p class="lead rv" style="--d:.08s"><?php echo esc_html($s['intro'][0]); ?></p>
<div class="acts rv" style="--d:.16s"><?php echo amerat_wa_link($wa_text, 'btn btn-wa', 'Ask on WhatsApp'); ?><a class="btn btn-line" href="tel:<?php echo esc_attr($b['tel']); ?>"><?php echo amerat_icon('i-ph'); ?>Call now</a></div>
</div>
<?php if (file_exists(get_template_directory() . '/assets/img/services/' . $s['slug'] . '.webp')) : ?>
<figure class="pphoto rv rv-r" style="--d:.12s"><img src="<?php echo esc_url(amerat_img('services/' . $s['slug'] . '.webp') . '?v=' . AMERAT_VER); ?>" width="720" height="900" alt="<?php echo esc_attr(isset($s['photo_alt']) ? $s['photo_alt'] : $s['name'] . ' in Ras Al Khaimah, UAE'); ?>" fetchpriority="high" decoding="async"></figure>
<?php else : ?>
<div class="bigseal" aria-hidden="true"><?php echo amerat_icon($s['icon']); ?></div>
<?php endif; ?>
</div></section>

<section class="band"><div class="wrap art">
<article class="prose">
<?php foreach (array_slice($s['intro'], 1) as $para) : ?><p class="rv"><?php echo esc_html($para); ?></p><?php endforeach; ?>
<h2 class="rv">What we handle</h2>
<ul class="checks">
<?php foreach ($s['handle'] as $i => $h) : ?><li class="rv" style="--d:<?php echo esc_attr(($i % 2) * 0.06); ?>s"><?php echo amerat_icon('i-check'); ?><?php echo esc_html($h); ?></li><?php endforeach; ?>
</ul>
<h2 class="rv">Documents usually needed</h2>
<ul class="docs">
<?php foreach ($s['docs'] as $d) : ?><li class="rv"><?php echo esc_html($d); ?></li><?php endforeach; ?>
</ul>
<p class="note">Requirements can change and some cases need extra papers. We confirm the exact list for your case before you start.</p>
<h2 class="rv">How it works</h2>
<?php include get_template_directory() . '/parts/steps.php'; ?>
<h2 class="rv">Frequently asked questions</h2>
<div class="faq">
<?php foreach ($s['faqs'] as $i => $f) : ?><details class="rv"<?php echo $i === 0 ? ' open' : ''; ?>><summary><?php echo esc_html($f[0]); ?></summary><p><?php echo esc_html($f[1]); ?></p></details><?php endforeach; ?>
</div>
</article>
<aside class="side">
<div class="card dark rv rv-r">
<h3>Start your <?php echo esc_html($s['name']); ?> application</h3>
<p>Send us a message and our team will tell you the next step.</p>
<?php echo amerat_wa_link($wa_text, 'btn btn-wa', 'WhatsApp us'); ?>
<a class="btn btn-light" href="tel:<?php echo esc_attr($b['tel']); ?>"><?php echo amerat_icon('i-ph'); ?><?php echo esc_html($b['phone']); ?></a>
</div>
<div class="card rv rv-r" style="--d:.1s">
<h3>All services</h3>
<ul class="slist">
<?php foreach (amerat_services() as $o) : ?><li><a href="<?php echo esc_url(amerat_url($o['slug'])); ?>"<?php echo $o['slug'] === $s['slug'] ? ' aria-current="page"' : ''; ?>><?php echo esc_html($o['name']); ?><?php echo amerat_icon('i-arrow'); ?></a></li><?php endforeach; ?>
</ul>
</div>
</aside>
</div></section>

<section class="band stone"><div class="wrap">
<div class="head"><div class="rv"><span class="kick">Related services</span><h2>You may also need</h2></div><p class="rv">Many of our clients combine these services. Ask us and we handle them together.</p></div>
<?php $cards = array_values(array_filter(array_map('amerat_service', $s['related']))); foreach ($cards as &$c) { $c['featured'] = 0; } unset($c); include get_template_directory() . '/parts/cards.php'; ?>
</div></section>

<section class="band"><div class="wrap ct">
<div class="panel rv rv-l">
<span class="kick">Send a request</span>
<h2>Get help with <?php echo esc_html($s['name']); ?></h2>
<?php $form_service = $s['name']; $form_id = 'svc'; include get_template_directory() . '/parts/form.php'; ?>
</div>
<div class="panel rv rv-r"><h3>Visit or contact us</h3><?php include get_template_directory() . '/parts/contact-info.php'; ?></div>
</div></section>
