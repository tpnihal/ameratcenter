# Amerat Centre website theme

Custom WordPress theme for [ameratcenter.com](https://ameratcenter.com/) (Amerat Centre, Al Nakheel, Ras Al Khaimah).

- `amerat/` is the theme. Copy it to `wp-content/themes/amerat` and activate it.
- On activation it creates (or reuses) the pages About Us, Services, Contact Us and one child page under Services for every entry in `amerat/data/services.json`, and fills the Yoast SEO title and description for each.
- Service content lives in `amerat/data/services.json`. Edit it and the cards, menus, service pages, FAQs and schema all update.
- `tools/preview.php` renders the theme to static HTML with stubbed WordPress functions: `php tools/preview.php /path/to/outdir`, then copy `amerat/assets` next to the output.

To roll back, activate the previous theme (Hello Elementor) in Appearance > Themes. The old Elementor homepage is left untouched.
