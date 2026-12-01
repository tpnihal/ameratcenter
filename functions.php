<?php
/**
 * Amerat Centre theme functions.
 */
if (!defined('ABSPATH')) { exit; }

define('AMERAT_VER', '1.0.1');
define('AMERAT_GTM', 'GTM-TFSLB6NP');

/* ---------- Data ---------- */
function amerat_services() {
	static $s = null;
	if ($s === null) {
		$s = json_decode(file_get_contents(get_template_directory() . '/data/services.json'), true);
		if (!is_array($s)) { $s = array(); }
	}
	return $s;
}
function amerat_service($slug) {
	foreach (amerat_services() as $s) { if ($s['slug'] === $slug) { return $s; } }
	return null;
}
function amerat_biz() {
	return array(
		'name'    => 'Amerat Centre',
		'legal'   => 'Al Amerat Typing & Documents Clearing',
		'ar'      => 'العامرات للطباعة وتخليص المعاملات',
		'phone'   => '+971 55 242 5852',
		'tel'     => '+971552425852',
		'wa'      => '971552425852',
		'email'   => 'ameratcenter@gmail.com',
		'street'  => 'Al Hudaiba Street, opposite Union Medical Center',
		'area'    => 'Al Nakheel',
		'city'    => 'Ras Al Khaimah',
		'lat'     => 25.797231851402753,
		'lng'     => 55.97025722582694,
		'ig'      => 'https://www.instagram.com/amerat_centre/',
		'maps'    => 'https://www.google.com/maps/search/?api=1&query=25.797231851402753,55.97025722582694',
		'embed'   => 'https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d2540.0634779584466!2d55.97025722582694!3d25.797231851402753!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ef67707504caceb%3A0x6b5395e781f3a6d!2sAmerat%20typing%20and%20Documetns%20clearing!5e0!3m2!1sen!2sae!4v1728989830655!5m2!1sen!2sae',
	);
}

/* Fixed pages created by the theme: slug => [title, seo title, meta description] */
function amerat_fixed_pages() {
	return array(
		'about-us'   => array('About Us', 'About Amerat Centre | Typing & Documents Clearing in Ras Al Khaimah', 'Amerat Centre is a trusted typing, visa and documents clearing centre in Al Nakheel, Ras Al Khaimah, serving individuals and businesses across all Emirates.'),
		'services'   => array('Services', 'Visa, Tasheel & Documents Clearing Services in RAK | Amerat Centre', 'All Amerat Centre services: UAE visas, family visa, company formation, GDRFA, Tasheel, Emirates ID, ban removal, out pass and documents clearing in Ras Al Khaimah.'),
		'contact-us' => array('Contact Us', 'Contact Amerat Centre | Al Nakheel, Ras Al Khaimah | +971 55 242 5852', 'Call or WhatsApp Amerat Centre on +971 55 242 5852, email ameratcenter@gmail.com, or visit us opposite Union Medical Center, Al Nakheel, Ras Al Khaimah.'),
	);
}
function amerat_home_seo() {
	return array('Amerat Centre | Visa, Tasheel & Documents Clearing in Ras Al Khaimah', 'Amerat Centre in Al Nakheel, Ras Al Khaimah handles UAE visas, family visas, Emirates ID, Tasheel, GDRFA, company formation and documents clearing. Call +971 55 242 5852.');
}

/* ---------- URL helpers ---------- */
function amerat_url($key = '') {
	if ($key === '' || $key === 'home') { return home_url('/'); }
	if (isset(amerat_fixed_pages()[$key])) { return home_url('/' . $key . '/'); }
	return home_url('/services/' . $key . '/');
}
function amerat_wa($text) {
	return 'https://wa.me/' . amerat_biz()['wa'] . '?text=' . rawurlencode($text);
}
function amerat_wa_link($text, $class, $label, $icon = true) {
	$i = $icon ? amerat_icon('i-wa') : '';
	return '<a class="' . esc_attr($class) . '" href="' . esc_url(amerat_wa($text)) . '" target="_blank" rel="noopener">' . $i . esc_html($label) . '</a>';
}
function amerat_icon($id) {
	return '<svg aria-hidden="true"><use href="#' . esc_attr($id) . '"/></svg>';
}
function amerat_img($file) {
	return get_template_directory_uri() . '/assets/img/' . $file;
}

/* Which Amerat view is being shown: ['type' => home|fixed|service|generic, 'slug' => ...] */
function amerat_route() {
	if (isset($GLOBALS['AMERAT_FORCE_ROUTE'])) { return $GLOBALS['AMERAT_FORCE_ROUTE']; }
	if (is_front_page()) { return array('type' => 'home', 'slug' => ''); }
	if (is_page()) {
		$p = get_queried_object();
		if ($p && isset($p->post_name)) {
			if (isset(amerat_fixed_pages()[$p->post_name]) && !$p->post_parent) { return array('type' => 'fixed', 'slug' => $p->post_name); }
			if ($p->post_parent) {
				$parent = get_post($p->post_parent);
				if ($parent && $parent->post_name === 'services' && amerat_service($p->post_name)) { return array('type' => 'service', 'slug' => $p->post_name); }
			}
		}
	}
	return array('type' => 'generic', 'slug' => '');
}

/* ---------- Theme setup ---------- */
add_action('after_setup_theme', function () {
	add_theme_support('title-tag');
	add_theme_support('html5', array('search-form', 'gallery', 'caption', 'script', 'style'));
	add_theme_support('post-thumbnails');
	register_nav_menus(array('footer' => 'Footer links'));
});

add_action('wp_enqueue_scripts', function () {
	wp_enqueue_style('amerat-fonts', 'https://fonts.googleapis.com/css2?family=Marcellus&family=Manrope:wght@400;500;600;700&family=Tajawal:wght@500;700&display=swap', array(), null);
	wp_enqueue_style('amerat', get_template_directory_uri() . '/assets/css/site.css', array(), AMERAT_VER);
	wp_enqueue_script('amerat', get_template_directory_uri() . '/assets/js/site.js', array(), AMERAT_VER, array('in_footer' => true, 'strategy' => 'defer'));
});

add_action('wp_head', function () {
	echo "<script>document.documentElement.classList.add('js')</script>\n";
	echo '<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
	echo '<meta name="theme-color" content="#5b3b19">' . "\n";
	if (!has_site_icon()) {
		echo '<link rel="icon" href="' . esc_url(amerat_img('logo-512.png')) . '">' . "\n";
		echo '<link rel="apple-touch-icon" href="' . esc_url(amerat_img('logo-512.png')) . '">' . "\n";
	}
}, 1);

// Lighter front end
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');
add_action('wp_enqueue_scripts', function () {
	if (!is_singular('post')) { wp_dequeue_style('wp-block-library'); wp_dequeue_style('global-styles'); wp_dequeue_style('classic-theme-styles'); }
}, 100);

/* ---------- SEO ---------- */
function amerat_seo_for_route($r) {
	if ($r['type'] === 'home') { return amerat_home_seo(); }
	if ($r['type'] === 'fixed') { $f = amerat_fixed_pages()[$r['slug']]; return array($f[1], $f[2]); }
	if ($r['type'] === 'service') { $s = amerat_service($r['slug']); return array($s['title'], $s['desc']); }
	return null;
}
// Fallback title/description when Yoast SEO is not active
add_filter('pre_get_document_title', function ($t) {
	if (defined('WPSEO_VERSION')) { return $t; }
	$seo = amerat_seo_for_route(amerat_route());
	return $seo ? $seo[0] : $t;
});
add_action('wp_head', function () {
	if (defined('WPSEO_VERSION')) { return; }
	$seo = amerat_seo_for_route(amerat_route());
	if ($seo) {
		echo '<meta name="description" content="' . esc_attr($seo[1]) . '">' . "\n";
		echo '<meta property="og:title" content="' . esc_attr($seo[0]) . '">' . "\n";
		echo '<meta property="og:description" content="' . esc_attr($seo[1]) . '">' . "\n";
		echo '<meta property="og:image" content="' . esc_url(amerat_img('og.jpg')) . '">' . "\n";
	}
}, 2);
// Default social image for Yoast
add_action('wpseo_add_opengraph_images', function ($images) {
	if (is_object($images) && method_exists($images, 'has_images') && !$images->has_images()) { $images->add_image(amerat_img('og.jpg')); }
});

// Structured data: LocalBusiness everywhere, Service + FAQPage on service pages
add_action('wp_head', function () {
	$b = amerat_biz();
	$biz = array(
		'@context' => 'https://schema.org',
		'@type' => 'LocalBusiness',
		'@id' => home_url('/#business'),
		'name' => $b['name'],
		'alternateName' => array($b['legal'], $b['ar'], 'Amerat Typing Center'),
		'url' => home_url('/'),
		'logo' => amerat_img('logo-512.png'),
		'image' => amerat_img('reception.jpg'),
		'telephone' => $b['tel'],
		'email' => $b['email'],
		'address' => array('@type' => 'PostalAddress', 'streetAddress' => $b['street'], 'addressLocality' => $b['area'] . ', ' . $b['city'], 'addressRegion' => $b['city'], 'addressCountry' => 'AE'),
		'geo' => array('@type' => 'GeoCoordinates', 'latitude' => $b['lat'], 'longitude' => $b['lng']),
		'hasMap' => $b['maps'],
		'areaServed' => array('Ras Al Khaimah', 'United Arab Emirates'),
		'sameAs' => array($b['ig']),
		'knowsAbout' => array_map(function ($s) { return $s['name']; }, amerat_services()),
	);
	$graph = array($biz);
	$r = amerat_route();
	if ($r['type'] === 'service') {
		$s = amerat_service($r['slug']);
		$graph[] = array('@context' => 'https://schema.org', '@type' => 'Service', 'name' => $s['name'], 'description' => $s['desc'], 'serviceType' => $s['name'], 'url' => amerat_url($s['slug']), 'provider' => array('@id' => home_url('/#business')), 'areaServed' => array('Ras Al Khaimah', 'United Arab Emirates'));
		$q = array();
		foreach ($s['faqs'] as $f) { $q[] = array('@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => array('@type' => 'Answer', 'text' => $f[1])); }
		$graph[] = array('@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $q);
	}
	foreach ($graph as $g) {
		echo '<script type="application/ld+json">' . wp_json_encode($g, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
	}
}, 20);

/* ---------- One-time install: create pages and SEO fields ---------- */
function amerat_ensure_page($slug, $title, $parent = 0, $excerpt = '') {
	$path = $parent ? get_post_field('post_name', $parent) . '/' . $slug : $slug;
	$p = get_page_by_path($path, OBJECT, 'page');
	if ($p) {
		if ($p->post_status !== 'publish') { wp_update_post(array('ID' => $p->ID, 'post_status' => 'publish')); }
		return $p->ID;
	}
	return wp_insert_post(array(
		'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $title, 'post_name' => $slug,
		'post_parent' => $parent, 'post_content' => $excerpt, 'comment_status' => 'closed',
	));
}
function amerat_set_seo($id, $title, $desc) {
	if (!$id || is_wp_error($id)) { return; }
	update_post_meta($id, '_yoast_wpseo_title', $title);
	update_post_meta($id, '_yoast_wpseo_metadesc', $desc);
}
function amerat_install() {
	$ids = array();
	foreach (amerat_fixed_pages() as $slug => $f) {
		$ids[$slug] = amerat_ensure_page($slug, $f[0], 0, $f[2]);
		amerat_set_seo($ids[$slug], $f[1], $f[2]);
	}
	foreach (amerat_services() as $i => $s) {
		$id = amerat_ensure_page($s['slug'], $s['name'], $ids['services'], $s['desc']);
		if ($id && !is_wp_error($id)) { wp_update_post(array('ID' => $id, 'menu_order' => $i)); }
		amerat_set_seo($id, $s['title'], $s['desc']);
	}
	$home = amerat_home_seo();
	if (get_option('show_on_front') === 'page' && get_option('page_on_front')) {
		amerat_set_seo((int) get_option('page_on_front'), $home[0], $home[1]);
	} else {
		$t = get_option('wpseo_titles');
		if (is_array($t)) { $t['title-home-wpseo'] = $home[0]; $t['metadesc-home-wpseo'] = $home[1]; update_option('wpseo_titles', $t); }
	}
	update_option('amerat_installed', AMERAT_VER);
	if (function_exists('do_action')) { do_action('litespeed_purge_all'); }
}
add_action('after_switch_theme', 'amerat_install');
add_action('init', function () {
	if (get_option('amerat_installed') !== AMERAT_VER) { amerat_install(); }
}, 20);

/* ---------- Google Tag Manager ---------- */
add_action('wp_head', function () {
	if (!AMERAT_GTM || is_user_logged_in()) { return; }
	echo "<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','" . esc_js(AMERAT_GTM) . "');</script>\n";
}, 0);
add_action('wp_body_open', function () {
	if (!AMERAT_GTM || is_user_logged_in()) { return; }
	echo '<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=' . esc_attr(AMERAT_GTM) . '" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>' . "\n";
});
