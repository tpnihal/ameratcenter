<?php if (!defined('ABSPATH')) { exit; }
// Expects $cards (array of service arrays)
$i = 0; ?>
<div class="grid">
<?php foreach ($cards as $sv) : ?>
<a class="svc rv<?php echo !empty($sv['featured']) ? ' main' : ''; ?>" style="--d:<?php echo esc_attr(($i++ % 3) * 0.08); ?>s" href="<?php echo esc_url(amerat_url($sv['slug'])); ?>">
<span class="ic"><?php echo amerat_icon($sv['icon']); ?></span>
<h3><?php echo esc_html($sv['name']); ?></h3>
<p><?php echo esc_html($sv['short']); ?></p>
<span class="more">Learn more<?php echo amerat_icon('i-arrow'); ?></span>
</a>
<?php endforeach; ?>
</div>
