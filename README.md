# Prego Industries WordPress theme

[![Live](https://img.shields.io/badge/Live-pregoindustries.com-1F6FEB?style=flat-square&logo=googlechrome&logoColor=white)](https://pregoindustries.com) ![Type](https://img.shields.io/badge/Client%20project-555?style=flat-square) ![Status](https://img.shields.io/badge/Status-In%20development-F59E0B?style=flat-square) [![Built by](https://img.shields.io/badge/Built%20by-Zaheer%20Abbas-0A66C2?style=flat-square&logo=github&logoColor=white)](https://github.com/zaheerabas)

Custom WordPress + WooCommerce theme for **[pregoindustries.com](https://pregoindustries.com)**. Client project, developed by [Zaheer Abbas](https://github.com/zaheerabas).

[![Download prego.zip](https://img.shields.io/github/v/release/zaheerabas/prego-industries?label=Download%20prego.zip&style=for-the-badge&logo=wordpress&logoColor=white&color=0B2A5C)](https://github.com/zaheerabas/prego-industries/releases/latest/download/prego.zip)

**Quick install:** download [`prego.zip`](https://github.com/zaheerabas/prego-industries/releases/latest/download/prego.zip) → WordPress → Appearance → Themes → Add New → Upload Theme → Install Now → Activate. Updates then arrive in your WordPress dashboard automatically.

## Scope

- **Custom theme from scratch**: no page-builder theme underneath; Elementor-ready for page layouts.
- **WooCommerce product catalog**: categories, product pages and filters.
- **Request for Quote (RFQ)**: buyers request a quote instead of checking out; no public prices.
- **SEO**: Yoast SEO compatible, clean markup, schema-friendly product pages.
- **Performance**: lightweight CSS/JS, no unnecessary plugins.

## Stack

WordPress · WooCommerce · Elementor · Yoast SEO · PHP · vanilla JS/CSS

## Theme structure

```
style.css, functions.php     theme header + bootstrap (PREGO_VER)
header.php, footer.php       site chrome
front-page.php, page.php,    templates
single.php, index.php, 404.php
woocommerce.php              shop / category wrapper (category chips, sidebar)
templates/                   canvas and full-width page templates
inc/woocommerce.php          RFQ catalog, shop toolbar, layouts, product page
inc/importer.php             Tools → Prego Setup: setup, Alibaba import, photo galleries
inc/brand-images.php         branded product image template
inc/seo*.php                 Yoast integration and SEO content
inc/*.php                    setup, helpers, customizer, search, quote, redirects
assets/css/main.css          all styles
assets/js/main.js            front-end scripts
```

See [CHANGELOG.md](CHANGELOG.md) for recent changes.

## Install

**Requirements:** WordPress 6.4+, PHP 7.4+. Recommended plugins: WooCommerce, Elementor, Yoast SEO.

Always use **`prego.zip`** from the [latest release](https://github.com/zaheerabas/prego-industries/releases/latest), not GitHub's green "Code → Download ZIP" button: that zip's folder is named `prego-industries-main`, and automatic updates need the folder to be `prego`.

### Option 1: Upload in WordPress (easiest)

1. Download [`prego.zip`](https://github.com/zaheerabas/prego-industries/releases/latest/download/prego.zip).
2. WordPress → **Appearance → Themes → Add New → Upload Theme**.
3. Choose `prego.zip` → **Install Now** → **Activate**.

Already have an older copy installed? Upload the new zip the same way and choose **Replace current with uploaded**.

### Option 2: WP-CLI

```bash
wp theme install https://github.com/zaheerabas/prego-industries/releases/latest/download/prego.zip --activate
wp plugin install woocommerce elementor wordpress-seo --activate
```

### Option 3: FTP / file manager

1. Download and unzip `prego.zip`; you get a folder named `prego`.
2. Upload that folder to `wp-content/themes/` (so you have `wp-content/themes/prego/style.css`).
3. WordPress → **Appearance → Themes** → **Activate** "Prego Industries".

### After activating

1. Install and activate WooCommerce, Elementor and Yoast SEO (WordPress → Plugins → Add New).
2. **Tools → Prego Setup → Run setup** creates the pages, menus and catalog settings.

## Updates

The theme updates itself from this repository's GitHub releases, the same way WordPress.org themes do:

- WordPress checks GitHub every few hours (or immediately via Dashboard → Updates → **Check again**).
- When a newer release exists, **Update available** appears under Dashboard → Updates and Appearance → Themes. Click **Update now**, or turn on **Enable auto-updates** for the theme.
- No account, licence key or plugin is needed.

## Releasing a new version (maintainer)

1. Raise `Version:` in `style.css` (for example `3.9.1`) and add a CHANGELOG entry.
2. On GitHub: **Releases → Draft a new release** → tag `v3.9.1` (must match `style.css`) → **Publish release**.
3. The *Release theme zip* workflow builds `prego.zip` and attaches it to the release. Every site running the theme is offered the update.

## Status

In development.

---

**Live:** [pregoindustries.com](https://pregoindustries.com) · Developed by [Zaheer Abbas](https://github.com/zaheerabas) for Prego Industries · [LinkedIn](https://www.linkedin.com/in/iamzaheerabbas)
