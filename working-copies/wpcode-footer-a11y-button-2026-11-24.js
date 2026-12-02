/**
 * TheJewelsStore — WPCode global Footer scripts (WPCode > Code Snippets > Header & Footer > Footer) — change made 24 November 2026.
 * In positionUtilityButtons() ("utility rail V3" script) the accessibility-button block was replaced.
 * Why: on desktop the button sat bottom-left (lifted ~300 px while the cookie banner was open), on top of the shop filter list.
 * Footer box checksum before 3285124828 (23,632 chars) → after 2487446541 (23,855 chars). Header and Body boxes untouched.
 * Rollback: put the BEFORE block back in place of the AFTER block.
 */

/* ---- BEFORE ---- */
      if (accessButton) {
        if (phone) {
          var wa = shown(whatsapp);
          var base = wa ? Math.round(vh - wa.top) + 10 : (reserved > 0 ? reserved + 12 : 16);
          var width = accessButton.getBoundingClientRect().width || 44;
          moveTo(accessButton, vw - 14 - width, base);
        } else {
          moveTo(accessButton, left, reserved > 0 ? reserved + 12 : 24);
        }
      }

/* ---- AFTER ---- */
      if (accessButton) {
        /* TJS 2026-11-24: every screen size stacks the accessibility button bottom-right, above WhatsApp
           (and above the open cookie banner). On desktop it used to sit bottom-left, over the shop filter list. */
        var wa = shown(whatsapp);
        var width = accessButton.getBoundingClientRect().width || 44;
        var base = wa ? Math.round(vh - wa.top) + 10 : 16;
        if (reserved > 0) base = Math.max(base, reserved + 12);
        var x = phone ? vw - 14 - width : (wa ? Math.round(wa.left + (wa.width - width) / 2) : vw - 24 - width);
        moveTo(accessButton, x, base);
      }

/* ---- FOLLOW-UP, same day (footer box 2487446541 → 3885538492, 24,102 chars) ---- */
        var width = Math.max(44, accessButton.getBoundingClientRect().width || 44);
        var base = wa ? Math.round(vh - wa.top) + 10 : 16;
        if (phone && reserved > 0) base = Math.max(base, reserved + 12);
        var beside = !phone && reserved > 0 && banner;
        if (beside) base = 24;
        var x = beside ? Math.max(20, Math.round(banner.left) - width - 16) : phone ? vw - 14 - width : (wa ? Math.round(wa.left + (wa.width - width) / 2) : vw - 24 - width);

/* ---- FOLLOW-UP 2, same day (footer box 3885538492 → 606196013, 24,182 chars): only the x line changed ---- */
        var x = beside ? (vw >= 1200 && !document.querySelector('.rtsb-archive-filters-wrapper') ? 20 : Math.max(20, Math.round(banner.left) - width - 16)) : phone ? vw - 14 - width : (wa ? Math.round(wa.left + (wa.width - width) / 2) : vw - 24 - width);
