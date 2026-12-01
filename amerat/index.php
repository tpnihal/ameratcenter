<?php if (!defined('ABSPATH')) { exit; }
$r = amerat_route();
get_header();
if ($r['type'] === 'service') { $s = amerat_service($r['slug']); include get_template_directory() . '/parts/service.php'; }
elseif ($r['type'] === 'fixed') { include get_template_directory() . '/parts/page-' . $r['slug'] . '.php'; }
else { include get_template_directory() . '/parts/generic.php'; }
get_footer();
