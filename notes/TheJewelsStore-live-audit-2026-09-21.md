# TheJewelsStore live-site audit changes — 21 September 2026

This file records the changes applied to the live WordPress site during the production audit.

## Brand and structured-data cleanup

- Corrected the AIOSEO organization name to **The Jewels Store**.
- Replaced the legacy Goldage organization logo reference with the current The Jewels Store logo.
- Removed the legacy Elementesse Instagram profile from AIOSEO social profiles.
- Removed the obsolete `[your Gmail]` contact widget from the Contact Us page.
- Deleted the obsolete `[your Gmail]` widget from the live Elementor footer and published the footer update.
- Cleared the live theme social placeholders that pointed to `#`.
- Corrected the footer menu title from **About Goldage** to **About The Jewels Store**.

## SEO and accessibility

- Added `FAQPage` JSON-LD for the visible homepage FAQ.
- Added the payment-method image alternative text: **Accepted payment methods**.
- Preserved the corrected homepage heading hierarchy and social-preview image overrides.

## Homepage behavior and interface

- Kept the WhatsApp floating contact in its original position.
- Moved the cookie and accessibility controls to a separate left-side utility rail.
- Replaced the fragile Elementor-generated Style Finder anchor with a text-based anchor lookup.
- Replaced repeated timer initialization with a MutationObserver-based initializer.
- Removed old JavaScript that hid invalid sale prices after page load.

## WooCommerce integrity

- Cleared WooCommerce product transients.
- Regenerated the product lookup table.
- Added a late server-side safeguard that treats a simple product as on sale only when it has a numeric sale price lower than its regular price.
- The safeguard prevents equal-price strike-through markup and stale sale classes before the homepage HTML is rendered.

## Cache and verification

- Purged SiteGround cache after the main configuration changes.
- Verified the live organization schema no longer contains Goldage or Elementesse references.
- Verified the Style Finder, FAQ schema, social-link cleanup, and floating-control layout on the public homepage.
- Verified on a fresh uncached homepage that there are **zero** sale-class product cards and **zero** equal-price strike-throughs.
- Verified the public payment-method image now exposes the alt text **Accepted payment methods**.
- Verified the WhatsApp contact remains active at `https://wa.me/971506513677` on the right side.

## Final legacy-email check

- The obsolete footer contact widget is no longer rendered or visible.
- The same address still appears only inside the embedded account configuration for Elementor's cookie-consent and accessibility services. It is not customer-facing footer content. Changing that account identity would be a separate plugin-account migration and was not performed.
