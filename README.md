# Harvest Poultry — WordPress Theme

[![WordPress](https://img.shields.io/badge/WordPress-5.4%2B-21759B?logo=wordpress&logoColor=white)](https://wordpress.org/)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![ACF Pro](https://img.shields.io/badge/ACF-Pro-0073AA)](https://www.advancedcustomfields.com/pro/)
[![Polylang](https://img.shields.io/badge/Polylang-multilingual-1E8CBE)](https://polylang.pro/)
[![License](https://img.shields.io/badge/License-GPL--2.0--or--later-blue.svg)](LICENSE)

Custom WordPress theme for a poultry / food-production brand. ACF-driven Gutenberg block library, two custom post types (`product`, `store`), Polylang multilingual support (UK + EN), GSAP + ScrollTrigger animations, AJAX-paginated listings, Swiper sliders, and Contact Form 7 integration.

This is a portfolio version of a real client project — brand identifiers, marketing copy, images, and contact data have been replaced with neutral placeholders. See [Anonymization notes](#anonymization-notes) below.

---

## Highlights

- **12 ACF Gutenberg blocks** (`blocks/`): hero, brand slider, numbers/counters, product CTA, why-us, about hero, quality, products grid, popular products, vacancies hero, cooperation, stores map — registered in [`inc/blocks.php`](inc/blocks.php) with preview examples for the Gutenberg inserter.
- **Custom post types**: `product` (with `product_cat` taxonomy) and `store` (with `store_region` taxonomy) — [`inc/cpt.php`](inc/cpt.php).
- **ACF field groups** registered both via PHP ([`inc/acf-fields.php`](inc/acf-fields.php)) and via JSON sync in [`acf-json/`](acf-json/) — 16 field groups covering all blocks, CPTs, and site-wide options.
- **Single-page.php architecture**: one template (`page.php`) renders ACF Blocks for all pages; only the news archive has a dedicated template.
- **Polylang integration** (`pll__()`, `pll_register_string`, `pll_current_language()`, `pll_get_term()`), including per-language logo fallback in `header.php` and AJAX-aware language context in product/news filters.
- **AJAX endpoints**: paginated load-more for products (with category ordering preserved) and news, with per-language `lang` parameter to survive Polylang context loss in `admin-ajax.php`.
- **GSAP + ScrollTrigger** with an inline hash-restore script in `<head>` so `/#anchor` navigation survives ScrollTrigger's snap pinning.
- **Swiper** for product and testimonials sliders.
- **Contact Form 7** custom JS validation (CF7 skips custom dropdowns; theme injects validation for `direction` field).
- **Custom CSS build**: `build-css.php` inlines `@import` rules from `main.css` into a single `bundle.css`.
- **Helper layer in `functions.php`**: `harvest_poultry_heading()`, `harvest_poultry_asset()`, `harvest_poultry_inline_svg()`, `harvest_poultry_get_product_card_labels()`.
- **WPCS linting** via `phpcs` + `phpcs.xml.dist`.

## Project structure

```
harvest-poultry-wp-theme/
├── blocks/                       # 12 ACF Gutenberg block templates
│   ├── hero.php
│   ├── brand-slider.php
│   ├── numbers.php
│   ├── product-cta.php
│   ├── why-us.php
│   ├── about-hero.php
│   ├── quality.php
│   ├── products-grid.php
│   ├── popular-products.php
│   ├── vacancies-hero.php
│   ├── cooperation.php
│   └── stores-map.php
├── acf-json/                     # ACF field groups (JSON sync)
├── inc/
│   ├── blocks.php                # ACF block registration + block category
│   ├── cpt.php                   # CPTs: product, store
│   ├── acf-fields.php            # ACF field groups (PHP-registered)
│   ├── customizer.php
│   ├── custom-header.php
│   ├── template-functions.php
│   ├── template-tags.php
│   └── jetpack.php
├── template-parts/
│   ├── product-card.php          # Shared flip-card (popular, grid, AJAX)
│   ├── news-item.php
│   └── social-links.php
├── page-templates/
│   └── template-news.php         # News archive with pagination
├── assets/
│   ├── css/                      # Component CSS + bundle.css
│   ├── images/                   # SVG icons (logos, social, decorative)
│   └── js/
│       ├── script.js             # Main theme JS
│       ├── gsap.min.js
│       ├── ScrollTrigger.min.js
│       └── swiper-bundle.min.js
├── languages/
│   └── harvest-poultry.pot
├── functions.php
├── page.php                      # Single template for all content pages
├── single.php
├── header.php / footer.php
├── style.css
└── build-css.php                 # Simple @import → bundle inliner
```

## Requirements

- PHP **7.4+**
- WordPress **5.4+** (Gutenberg)
- [ACF Pro](https://www.advancedcustomfields.com/pro/) — required for blocks, field groups, and Options Page
- [Polylang](https://polylang.pro/) — required for multilingual support (UK + EN)
- [Contact Form 7](https://wordpress.org/plugins/contact-form-7/) — required for the cooperation form

## Installation

```sh
# 1. Drop the theme into your WordPress install
git clone https://github.com/Hadomdev/harvest-poultry-wp-theme.git wp-content/themes/harvest-poultry-wp-theme

# 2. (Optional) Install PHP dev dependencies for linting
cd wp-content/themes/harvest-poultry-wp-theme
composer install

# 3. Rebuild the CSS bundle if you edit component styles
php build-css.php
```

Activate **Harvest Poultry** in *Appearance → Themes*. Install and activate the required plugins above.

## Available scripts

```sh
composer lint:wpcs          # WordPress Coding Standards check
composer lint:php           # Parallel PHP syntax lint
composer make-pot           # Regenerate languages/harvest-poultry.pot
php build-css.php           # Bundle component CSS into assets/css/bundle.css
php optimize-images.php     # Batch-optimize images in assets/images/
php get-keys.php            # Print the structure of all ACF field groups
```

## Anonymization notes

This repository is a **public portfolio version** of a real client project. The following changes were made before publication:

- Brand identifiers (theme name, function prefixes `chicken_`, text domain, `@package`, block category slug, wordmark SVG logo) were replaced with `Harvest Poultry` / `harvest-poultry` / `harvest_poultry_`.
- All photographic assets (JPG/PNG/WebP) under `assets/images/` were removed. They contained client product photography (food items, the wordmark logo, hero shots, and team photos). Only generic SVG icons and the new Harvest Poultry wordmark logo remain. CSS `background-image` rules that referenced removed photos were switched to a neutral solid colour.
- The WordPress theme `screenshot.png` (which was the client brand logo) was removed.
- Static HTML mockups under `front/` (used as a front-end prototype layer before WP integration) were excluded — they contained client copy.
- Client marketing copy and localised content in Ukrainian (product descriptions, slogans, region names, contact names/phones, Google Maps embed ID, legacy redirect URLs) were cleared from:
  - PHP fallback values in `blocks/*.php`
  - Block preview example data in `inc/blocks.php`
  - `default_value` entries in `inc/acf-fields.php` and `acf-json/*.json`
  - `instructions` hints in `acf-json/*.json`
- Project-level metadata referencing client hosting (server IP, SSH user, DB credentials, real admin usernames) never appeared in the theme code itself, so no changes were needed there.
- Generic Ukrainian UI labels for CPTs and Polylang-registered strings were kept — they show the i18n architecture without leaking the brand.

The PHP architecture, block registration, AJAX handlers, CSS build pipeline, and template hierarchy are unchanged.

## License

GPL-2.0-or-later. Based on [Automattic/_s](https://github.com/Automattic/_s) (also GPL-2.0-or-later).
