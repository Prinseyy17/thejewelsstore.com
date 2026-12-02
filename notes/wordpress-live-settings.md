# TheJewelsStore live WordPress changes — 15 September 2026

## Active changes

- WPCode snippet: `TJS Homepage Asset Cleanup` (snippet ID 5079)
- Scope: public homepage only
- Unused WPUF, upload, TinyMCE, link-modal, and editor assets are removed from the homepage
- Homepage logo wrapper changed from H1 to DIV
- Hero heading changed to the single homepage H1
- Social preview image changed to the marquise diamond ring landscape image
- SiteGround Speed Optimizer: **Defer Render-blocking JavaScript** enabled
- SiteGround cache purged after the updates

## Deliberately unchanged

- JavaScript minification and combination
- CSS combination
- Font-family and icon-library removal

These were left unchanged because they need broader device and plugin compatibility testing.

## Verified live

- One H1: `Jewelry for every version of you.`
- WPUF/editor script matches on the homepage: 0
- Deferred external scripts: 11
- Products and AED currency state rendered successfully
- Facebook/WhatsApp and X/Twitter metadata use the new landscape ring image
