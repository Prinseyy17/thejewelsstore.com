/**
 * TheJewelsStore — WPCode global Footer scripts (WPCode > Code Snippets > Header & Footer > Footer) — changes made 9 December 2026.
 * In positionUtilityButtons() ("utility rail V3" script) the accessibility button's horizontal position and its place while the cookie banner is open.
 * Why: owner asked "Move the accessibility button so it doesn't cover titles". It covered product titles and prices on phones (14 px from the edge),
 * and on tablet/desktop Shop pages (above WhatsApp, or left of the open cookie banner, over the grid).
 * Now it is docked flush with the right edge on every screen size (snippet 5663 item 7 makes it a 24 x 44 px tab), above WhatsApp,
 * or above the cookie banner while that is open.
 * Footer box checksum 3962902515 (24,183 chars) -> 2183458876 (phones only, first step) -> 2561277574 (24,180 chars). Header and Body boxes untouched.
 * Rollback: put each BEFORE line back in place of its AFTER line (first step: 'phone ? vw - 14 - width :' was the phone part of the x line).
 */

/* ---- change 1 BEFORE ---- */
var x = beside ? (vw >= 1200 && !document.querySelector('.rtsb-archive-filters-wrapper') ? 20 : Math.max(20, Math.round(banner.left) - width - 16)) : phone ? vw - Math.round(accessButton.getBoundingClientRect().width || 44) : (wa ? Math.round(wa.left + (wa.width - width) / 2) : vw - 24 - width);
/* ---- change 1 AFTER ---- */
/* TJS 2026-12-09: on every screen size a slim tab flush with the right edge (shaped by snippet 5663), in the page margin, so it no longer covers titles. */
 var x = vw - Math.round(accessButton.getBoundingClientRect().width || 44);

/* ---- change 2 BEFORE ---- */
if (beside) base = 24;
/* ---- change 2 AFTER ---- */
if (beside) base = reserved + 12;
