# Prego Industries WordPress theme

[![Live](https://img.shields.io/badge/Live-pregoindustries.com-1F6FEB?style=flat-square&logo=googlechrome&logoColor=white)](https://pregoindustries.com) ![Type](https://img.shields.io/badge/Client%20project-555?style=flat-square) ![Status](https://img.shields.io/badge/Status-In%20development-F59E0B?style=flat-square) [![Built by](https://img.shields.io/badge/Built%20by-Zaheer%20Abbas-0A66C2?style=flat-square&logo=github&logoColor=white)](https://github.com/zaheerabas)

Custom WordPress + WooCommerce theme for **[pregoindustries.com](https://pregoindustries.com)**. Client project, developed by [Zaheer Abbas](https://github.com/zaheerabas).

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

1. Download **`prego.zip`** from the [latest release](https://github.com/zaheerabas/prego-industries/releases/latest) (not GitHub's green "Code → Download ZIP" button, whose folder name breaks updates).
2. WordPress → Appearance → Themes → **Add New** → **Upload Theme** → choose `prego.zip` → **Install Now** → **Activate**.
3. Install the recommended plugins: WooCommerce, Elementor and Yoast SEO.
4. Tools → **Prego Setup** → **Run setup** creates the pages, menus and catalog settings.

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
