# Changelog

## 3.9.3
- Alibaba.com logo everywhere the site links to Alibaba: the header "Alibaba store" button, the mobile menu, the footer and the "View on Alibaba" buttons. Upload the official logo once under Appearance → Customize → Prego: Company & Contact; until then the links keep their text labels.

## 3.9.2
- Product page, Alibaba style: vertical thumbnail strip beside the main photo; three columns (photos | details | sticky action card) kept on medium screens; price and minimum order stacked where space is tight; compact action card with Send inquiry, Chat now and View on Alibaba side by side when the layout stacks.

## 3.9.1
- Product cards: browse every photo with previous/next arrows (desktop, on hover) or a sideways swipe (phones), without leaving the grid; photos load only when browsed.
- Simpler cards: photo, title and the Chat / Inquiry buttons only (category path, "Price on request" and minimum order removed).
- "View on Alibaba" button on product cards and on the product page; it opens the same product on Alibaba.com in a new tab. Upload the official Alibaba.com logo under Appearance → Customize → Prego: Company & Contact to show it in the button.
- Motion: cards rise into view on scroll, lift with a deeper shadow and slow photo zoom on hover; buttons, arrows and titles animate. Turned off for visitors who prefer reduced motion.
- Photo badge shows the position (for example 2/6); titles aligned to two lines; keyboard focus outline on card buttons.
- List view keeps the photo column with the new card media.
- Product photos: a plain light grey or off-white photo background is turned white, so photos no longer sit in a grey box on the white branded canvas. Main photos are rebuilt from the originals; gallery photos remember their Alibaba source and older ones can be rebuilt with the importer's redo mode.

## 3.9.0
- Updates from GitHub: the theme checks this repository's releases and shows "Update available" in WordPress like any WordPress.org theme (inc/updater.php).
- Release workflow builds `prego.zip` for every published release.
- Theme version now comes from `style.css` only.

## 3.8.0
- Product photo galleries: every Alibaba photo per product is added to the WooCommerce gallery in the branded template (Tools → Prego Setup → 4). Resumable; finished products are skipped.
- Product page thumbnails shown as a clean grid with an active outline.

## 3.7.0
- Shop layout switch by columns: desktop 2 or 3 per row, mobile 1 or 2 per row, plus list view. The choice is remembered per visitor.
- Sidebar categories open as a click dropdown (one at a time) with an "All …" link; the current line opens automatically.

## 3.6.0
- Shop toolbar: layout switch and 24 / 48 / 96 products per page.
- List view shows a short description for each product.

## 3.5.0
- Shop page: top-level category chips with counts, largest first.
- Result count and sorting share one toolbar; price and rating sorts removed in quote mode ("Featured", "Most popular", "Newest first").
- Denser product grid, flatter cards, static sidebar.
- Fixed the sidebar "Need a custom style?" card (text was invisible).
