# The Jewels Store — site files backup

A private backup of what's needed to rebuild or restore **thejewelsstore.com** (WordPress + WooCommerce on SiteGround), taken on 2 December 2026.

## What's in here

| Folder | What it is |
|---|---|
| `media/` | The **original** of every file in the WordPress media library (661 items: product photos, banners, logos, icons), in WordPress's own `YEAR/MONTH/` layout, exactly as on the server under `wp-content/uploads/`. `media/manifest.json` lists each file with its media ID, type and size. |
| `wpcode-snippets/` | All 55 active **WPCode** snippets: every custom change made to the store (header, menu, product pages, pricing, checkout, speed fixes and more). One file per snippet, named `ID-title.ext`. `index.json` records each snippet's title, type (PHP/CSS/JS/HTML), where it runs, priority and last change. |
| `working-copies/` | The local working copies used while building those snippets (dated). The live code is in `wpcode-snippets/`; these are kept for history. |
| `notes/` | The audit notes: what was changed on the site, when, why, how it was checked, and how to undo each change. |

## What's deliberately not in here

- **Resized image copies** (about 6,000 files). WordPress recreates them from the originals: *Tools › Regenerate Thumbnails* (free plugin) or `wp media regenerate`.
- **The theme (Velvet) and plugins.** They're paid or public software; reinstall them from their makers.
- **The database, order data, customer data, logs, invoices and `wp-config.php`.** These hold personal data and passwords and belong in SiteGround's own backups, not in Git.
- **Caches** (Elementor, ShopBuilder, SiteGround, `tjs-css`). They rebuild themselves.

## Restoring

1. **Media:** copy `media/YEAR/MONTH/*` back into `wp-content/uploads/YEAR/MONTH/` (SiteGround File Manager or SFTP), then regenerate thumbnails. The media library entries themselves live in the database.
2. **Snippets:** in WordPress › Code Snippets (WPCode) › Add Snippet › Add Your Custom Code, paste each file's contents, choose the type from `index.json` (PHP / CSS / JS / HTML), set *Auto Insert* to the listed location, and activate. Snippets that depend on each other say so in their header comments.
3. **Settings and page designs** (Elementor templates, ShopBuilder templates, WooCommerce settings) live in the database; restore those from a SiteGround backup.

## Notes

- Files were downloaded through the live site with WebP conversion turned off for the request, so `.png` / `.jpg` files are the true originals (some are smaller than WordPress's recorded size because SiteGround's image compression shrank them in place after upload).
- Media that isn't public (images attached to unpublished products, old theme demo images) is included too.
