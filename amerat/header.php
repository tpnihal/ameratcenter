<?php if (!defined('ABSPATH')) { exit; }
$b = amerat_biz(); $r = amerat_route();
$cur = function ($k) use ($r) { return (($r['type'] === 'fixed' && $r['slug'] === $k) || ($k === 'home' && $r['type'] === 'home')) ? ' aria-current="page"' : ''; };
$svcOn = ($r['type'] === 'service' || ($r['type'] === 'fixed' && $r['slug'] === 'services'));
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php echo file_get_contents(get_template_directory() . '/parts/sprite.svg'); ?>
<a class="skip" href="#main">Skip to content</a>
<header class="site-head">
<div class="wrap hd">
<a class="brand" href="<?php echo esc_url(amerat_url()); ?>" aria-label="Amerat Centre home"><img src="<?php echo esc_url(amerat_img('logo.webp')); ?>" width="54" height="54" alt="Amerat Centre logo"><span><b>AMERAT</b><small>Typing &amp; Documents Clearing</small></span></a>
<nav class="nav" aria-label="Main">
<a href="<?php echo esc_url(amerat_url()); ?>"<?php echo $cur('home'); ?>>Home</a>
<a href="<?php echo esc_url(amerat_url('about-us')); ?>"<?php echo $cur('about-us'); ?>>About Us</a>
<div class="dd<?php echo $svcOn ? ' on' : ''; ?>">
<button type="button" aria-expanded="false" aria-controls="dd-svc">Services<?php echo amerat_icon('i-down'); ?></button>
<div class="dd-panel" id="dd-svc">
<?php foreach (amerat_services() as $sv) : ?>
<a href="<?php echo esc_url(amerat_url($sv['slug'])); ?>"><span class="ic"><?php echo amerat_icon($sv['icon']); ?></span><?php echo esc_html($sv['name']); ?></a>
<?php endforeach; ?>
<a class="all" href="<?php echo esc_url(amerat_url('services')); ?>">View all services</a>
</div>
</div>
<a href="<?php echo esc_url(amerat_url('contact-us')); ?>"<?php echo $cur('contact-us'); ?>>Contact Us</a>
</nav>
<?php echo amerat_wa_link('Hi, I saw your services on the website. Can we discuss now?', 'btn btn-wa', 'WhatsApp us'); ?>
<button class="menu-btn" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="mnav"><?php echo amerat_icon('i-menu'); ?></button>
</div>
</header>
<div class="mnav" id="mnav" aria-hidden="true">
<div class="mnav-top">
<a class="brand" href="<?php echo esc_url(amerat_url()); ?>"><img src="<?php echo esc_url(amerat_img('logo.webp')); ?>" width="44" height="44" alt=""><span><b>AMERAT</b><small>Typing &amp; Documents Clearing</small></span></a>
<button class="menu-btn mnav-close" type="button" aria-label="Close menu"><?php echo amerat_icon('i-x'); ?></button>
</div>
<a class="l1" href="<?php echo esc_url(amerat_url()); ?>">Home</a>
<a class="l1" href="<?php echo esc_url(amerat_url('about-us')); ?>">About Us</a>
<a class="l1" href="<?php echo esc_url(amerat_url('services')); ?>">Services</a>
<a class="l1" href="<?php echo esc_url(amerat_url('contact-us')); ?>">Contact Us</a>
<h4>Our services</h4>
<div class="msvc">
<?php foreach (amerat_services() as $sv) : ?><a href="<?php echo esc_url(amerat_url($sv['slug'])); ?>"><?php echo esc_html($sv['name']); ?></a><?php endforeach; ?>
</div>
<div class="acts">
<a class="btn btn-line" href="tel:<?php echo esc_attr($b['tel']); ?>"><?php echo amerat_icon('i-ph'); ?>Call</a>
<?php echo amerat_wa_link('Hi, I saw your services on the website. Can we discuss now?', 'btn btn-wa', 'WhatsApp'); ?>
</div>
</div>
<main id="main">
