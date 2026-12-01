<?php if (!defined('ABSPATH')) { exit; } get_header(); ?>
<section class="band phero"><div class="wrap"><div>
<span class="kick">Page not found</span>
<h1>We couldn't find that page</h1>
<p class="lead">The page may have moved. Try one of our services below, or message us and we'll help you directly.</p>
<div class="acts"><a class="btn btn-gold" href="<?php echo esc_url(amerat_url()); ?>">Go to home</a><?php echo amerat_wa_link('Hi, I need help.', 'btn btn-wa', 'WhatsApp us'); ?></div>
</div></div></section>
<section class="band"><div class="wrap"><?php $cards = amerat_services(); include get_template_directory() . '/parts/cards.php'; ?></div></section>
<?php get_footer();
