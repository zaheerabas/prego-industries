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

1. Download the theme zip (or zip this repo's theme folder).
2. WordPress → Appearance → Themes → **Add New** → **Upload Theme**.
3. Activate, then install WooCommerce, Elementor and Yoast SEO.

## Status

In development.

---

**Live:** [pregoindustries.com](https://pregoindustries.com) · Developed by [Zaheer Abbas](https://github.com/zaheerabas) for Prego Industries · [LinkedIn](https://www.linkedin.com/in/iamzaheerabbas)
