<?php if (!defined('ABSPATH')) { exit; }
$sel = isset($form_service) ? $form_service : ''; $fid = isset($form_id) ? $form_id : 'f'; ?>
<form class="req" action="<?php echo esc_url(amerat_wa('Hi, I saw your services on the website.')); ?>" method="get">
<div class="row">
<label for="<?php echo esc_attr($fid); ?>-name">Your name<input id="<?php echo esc_attr($fid); ?>-name" name="name" autocomplete="name" placeholder="Full name" required></label>
<label for="<?php echo esc_attr($fid); ?>-svc">Service<select id="<?php echo esc_attr($fid); ?>-svc" name="svc">
<?php foreach (amerat_services() as $sv) : ?><option<?php echo $sv['name'] === $sel ? ' selected' : ''; ?>><?php echo esc_html($sv['name']); ?></option><?php endforeach; ?>
<option>Something else</option>
</select></label>
</div>
<label for="<?php echo esc_attr($fid); ?>-msg">Details<textarea id="<?php echo esc_attr($fid); ?>-msg" name="msg" placeholder="For example: family visa for my wife and two children"></textarea></label>
<div><button class="btn btn-wa" type="submit"><?php echo amerat_icon('i-wa'); ?>Send on WhatsApp</button></div>
<p class="note">Your request opens in WhatsApp, ready to send to <?php echo esc_html(amerat_biz()['phone']); ?>.</p>
</form>
