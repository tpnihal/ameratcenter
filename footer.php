<?php if (!defined('ABSPATH')) { exit; } $b = amerat_biz(); ?>
</main>
<footer class="site-foot band">
<div class="wrap">
<div class="ft">
<div>
<a class="brand" href="<?php echo esc_url(amerat_url()); ?>"><img src="<?php echo esc_url(amerat_img('logo.webp')); ?>" width="54" height="54" alt="" loading="lazy"><span><b>AMERAT</b><small>Typing &amp; Documents Clearing</small></span></a>
<p class="ar" lang="ar"><?php echo esc_html($b['ar']); ?></p>
<p>Comprehensive UAE visa services, including Tasheel services, immigration applications, visa renewals, family visas, Emirates ID processing and more.</p>
<div class="soc">
<a href="<?php echo esc_url($b['ig']); ?>" target="_blank" rel="noopener" aria-label="Instagram"><?php echo amerat_icon('i-ig'); ?></a>
<a href="<?php echo esc_url(amerat_wa('Hi, I saw your services on the website.')); ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><?php echo amerat_icon('i-wa'); ?></a>
<a href="tel:<?php echo esc_attr($b['tel']); ?>" aria-label="Call"><?php echo amerat_icon('i-ph'); ?></a>
<a href="mailto:<?php echo esc_attr($b['email']); ?>" aria-label="Email"><?php echo amerat_icon('i-mail'); ?></a>
</div>
</div>
<div><h4>Quick links</h4><ul>
<li><a href="<?php echo esc_url(amerat_url()); ?>">Home</a></li>
<li><a href="<?php echo esc_url(amerat_url('about-us')); ?>">About Us</a></li>
<li><a href="<?php echo esc_url(amerat_url('services')); ?>">Services</a></li>
<li><a href="<?php echo esc_url(amerat_url('contact-us')); ?>">Contact Us</a></li>
<li><a href="<?php echo esc_url($b['maps']); ?>" target="_blank" rel="noopener">Get directions</a></li>
</ul></div>
<div><h4>Services</h4><ul>
<?php foreach (array_slice(amerat_services(), 0, 7) as $sv) : ?><li><a href="<?php echo esc_url(amerat_url($sv['slug'])); ?>"><?php echo esc_html($sv['name']); ?></a></li><?php endforeach; ?>
</ul></div>
<div><h4>Contact</h4><ul>
<li><a href="tel:<?php echo esc_attr($b['tel']); ?>"><?php echo esc_html($b['phone']); ?></a></li>
<li><a href="mailto:<?php echo esc_attr($b['email']); ?>"><?php echo esc_html($b['email']); ?></a></li>
<li><?php echo esc_html($b['street']); ?>, <?php echo esc_html($b['area']); ?>, <?php echo esc_html($b['city']); ?></li>
</ul></div>
</div>
<div class="copy"><span>&copy; <?php echo esc_html(date('Y')); ?> Amerat Centre. All rights reserved.</span><span>Design by <a href="https://tpnihal.com" target="_blank" rel="noopener">Codefize Technologies</a></span></div>
</div>
</footer>
<a class="fab" href="<?php echo esc_url(amerat_wa('Hi, I saw your services on the website. Can we discuss now?')); ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"><?php echo amerat_icon('i-wa'); ?></a>
<div class="mbar"><a class="btn btn-line" href="tel:<?php echo esc_attr($b['tel']); ?>"><?php echo amerat_icon('i-ph'); ?>Call</a><?php echo amerat_wa_link('Hi, I saw your services on the website. Can we discuss now?', 'btn btn-wa', 'WhatsApp'); ?></div>
<?php wp_footer(); ?>
</body>
</html>
