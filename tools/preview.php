<?php
// Renders the theme to static HTML with stubbed WordPress functions, for local preview and testing.
// Usage: php tools/preview.php <outdir>
define('ABSPATH', __DIR__);
$THEME = realpath(__DIR__ . '/../amerat');
$OUT = $argv[1];
$GLOBALS['HOOKS'] = array();
function add_action($h, $f, $p = 10) { $GLOBALS['HOOKS'][$h][$p][] = $f; }
function add_filter($h, $f, $p = 10) { add_action($h, $f, $p); }
function remove_action() {}
function do_action($h) { if (empty($GLOBALS['HOOKS'][$h])) return; ksort($GLOBALS['HOOKS'][$h]); foreach ($GLOBALS['HOOKS'][$h] as $fs) foreach ($fs as $f) if (is_callable($f)) $f(); }
function add_theme_support() {} function register_nav_menus() {}
function wp_enqueue_style() {} function wp_enqueue_script() {} function wp_dequeue_style() {}
function is_user_logged_in() { return true; }
function get_template_directory() { return $GLOBALS['THEME']; }
function get_template_directory_uri() { return 'assets/..'; }
function home_url($p = '/') { $p = trim($p, '/'); return $p === '' ? 'index.html' : str_replace('/', '--', $p) . '.html'; }
function esc_html($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
function esc_attr($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
function esc_url($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
function wp_json_encode($d, $o = 0) { return json_encode($d, $o); }
function language_attributes() { echo 'lang="en-US"'; }
function bloginfo($k) { echo 'UTF-8'; }
function body_class() { echo 'class="amerat"'; }
function wp_body_open() {}
function has_site_icon() { return false; }
function is_singular() { return false; } function is_search() { return false; }
function wp_get_document_title() { return ''; }
function get_header() { include $GLOBALS['THEME'] . '/header.php'; }
function get_footer() { include $GLOBALS['THEME'] . '/footer.php'; }
function wp_head() {
  $seo = amerat_seo_for_route(amerat_route());
  echo '<title>' . esc_html($seo ? $seo[0] : 'Amerat') . "</title>\n";
  if ($seo) echo '<meta name="description" content="' . esc_attr($seo[1]) . "\">\n";
  echo '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Marcellus&family=Manrope:wght@400;500;600;700&family=Tajawal:wght@500;700&display=swap">' . "\n";
  echo '<link rel="stylesheet" href="assets/css/site.css">' . "\n";
  do_action('wp_head');
}
function wp_footer() { echo '<script src="assets/js/site.js" defer></script>' . "\n"; }
function is_front_page() { return false; }
require $THEME . '/functions.php';
// Strip WP-only hooks the stub can't run
unset($GLOBALS['HOOKS']['init'], $GLOBALS['HOOKS']['after_setup_theme'], $GLOBALS['HOOKS']['wp_enqueue_scripts'], $GLOBALS['HOOKS']['pre_get_document_title'], $GLOBALS['HOOKS']['wpseo_add_opengraph_images'], $GLOBALS['HOOKS']['after_switch_theme']);
define('WPSEO_VERSION', 'stub'); // so theme's own fallback meta doesn't double up with the stub's
$routes = array(array('home', '', 'front-page.php', 'index.html'));
foreach (array_keys(amerat_fixed_pages()) as $k) $routes[] = array('fixed', $k, 'page.php', $k . '.html');
foreach (amerat_services() as $s) $routes[] = array('service', $s['slug'], 'page.php', 'services--' . $s['slug'] . '.html');
$routes[] = array('generic', '', '404.php', '404.html');
foreach ($routes as $RT) {
  $GLOBALS['AMERAT_FORCE_ROUTE'] = array("type" => $RT[0], "slug" => $RT[1]);
  ob_start(); include $THEME . "/" . $RT[2]; $html = ob_get_clean();
  file_put_contents($OUT . "/" . $RT[3], $html);
  echo $RT[3], ' ', strlen($html), "\n";
}
