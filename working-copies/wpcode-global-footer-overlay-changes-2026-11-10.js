/**
 * TheJewelsStore — WPCode global Footer scripts (WPCode > Code Snippets > Header & Footer > Footer) — changes made 10 November 2026.
 *
 * 1. In the existing "utility rail V3" script, the function positionUtilityButtons() was replaced with the version below.
 *    Phones: the accessibility button sits bottom-right, stacked above WhatsApp, the sticky buy bar (.tjs-mobile-conversion)
 *    or the open cookie banner; WhatsApp is lifted above the banner while it is open. Desktop: bottom-left, lifted above the banner.
 * 2. The <script id="tjs-overlay-fixes-20261110"> block below was appended at the end of the Footer box:
 *    compact cookie banner on phones (one row of buttons; Elementor credit kept) and a footer "Cookie settings" link.
 *
 * Rollback: the complete original Footer box is saved as the INACTIVE WPCode snippet 5251
 * "BACKUP (inactive) — WPCode global Footer scripts before 2026-11-10 overlay fix". Copy its code back into the Footer box and save.
 * Related settings changed the same day: Cookiez > Design — title 20→16, body 14→13, button size Medium→Small, Revisit consent icon on→off.
 */

/* ---- 1. replacement positionUtilityButtons() ---- */
function positionUtilityButtons() {
      /* TJS 2026-11-10: phones stack the accessibility button bottom-right, above WhatsApp, the sticky buy bar
         or the open cookie banner, so it no longer covers text on the left. Desktop keeps it bottom-left,
         lifted above the cookie banner while that is open. The revisit-cookie icon is off (footer link instead). */
      var phone = window.matchMedia('(max-width: 767px)').matches;
      var left = window.matchMedia('(max-width: 600px)').matches ? 14 : 20;
      var vh = window.innerHeight;
      var vw = document.documentElement.clientWidth || window.innerWidth;
      var cookieHost = document.getElementById('cookiez-banner');
      var cookieRoot = cookieHost && cookieHost.shadowRoot ? cookieHost.shadowRoot : null;
      var cookieButton = cookieRoot ? cookieRoot.querySelector('button[aria-label="Cookies"]') : null;
      var cookieTarget = cookieButton ? (cookieButton.closest('.cc-reopen-wrapper') || cookieButton) : null;
      var accessHost = document.getElementById('ea11y-root');
      var accessButton = accessHost && accessHost.shadowRoot ? accessHost.shadowRoot.querySelector('button[aria-label="Accessibility Options"]') : null;
      var whatsapp = document.getElementById('tjsWhatsappFloat');
      var shown = function (el) {
        if (!el) return null;
        var s = getComputedStyle(el);
        var r = el.getBoundingClientRect();
        return (s.display !== 'none' && s.visibility !== 'hidden' && r.width > 0 && r.height > 0) ? r : null;
      };
      var reserved = 0;
      var banner = shown(cookieRoot ? cookieRoot.querySelector('.cc-dialog-container--box .cc-dialog-paper') : null);
      if (banner && banner.top < vh) reserved = Math.max(reserved, Math.round(vh - banner.top));
      var bar = shown(document.querySelector('.tjs-mobile-conversion'));
      if (phone && bar && bar.top < vh && bar.width > vw * 0.6) reserved = Math.max(reserved, Math.round(vh - bar.top));
      if (phone && whatsapp) {
        if (reserved > 0) setImportant(whatsapp, 'bottom', (reserved + 12) + 'px');
        else if (whatsapp.style.getPropertyValue('bottom')) whatsapp.style.removeProperty('bottom');
      }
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
      if (cookieTarget) moveTo(cookieTarget, left, 24);
      return Boolean(accessButton && cookieRoot);
    }

/* ---- 2. appended block (HTML) ----
<script id="tjs-overlay-fixes-20261110">
/* TJS 2026-11-10: compact cookie banner on phones (buttons in one row, tighter spacing; Elementor credit kept)
   and a footer "Cookie settings" link that reopens the consent preferences, replacing the floating cookie icon. */
(function () {
  'use strict';
  if (window.__tjsOverlayFixes) return;
  window.__tjsOverlayFixes = true;
  var BANNER_CSS = '@media (max-width:600px){' +
    '.cc-dialog-container--box .cc-dialog-header{padding-top:12px!important;padding-bottom:2px!important;min-height:0!important}' +
    '.cc-dialog-container--box .cc-dialog-content{padding:4px 16px 6px!important}' +
    '.cc-dialog-container--box .cc-dialog-content .cc-typography--body1{line-height:1.45!important;margin:0!important}' +
    '.cc-dialog-container--box .cc-dialog-actions{display:flex!important;flex-direction:row-reverse!important;flex-wrap:nowrap!important;gap:8px!important;padding:8px 16px 12px!important}' +
    '.cc-dialog-container--box .cc-dialog-actions .cc-btn{flex:1 1 0!important;width:auto!important;min-width:0!important;margin:0!important;padding-left:6px!important;padding-right:6px!important;white-space:nowrap!important}' +
    '.cc-dialog-container--box .cc-copyright{padding-top:6px!important;padding-bottom:8px!important;min-height:0!important}' +
    '}';
  function styleBanner() {
    var host = document.getElementById('cookiez-banner');
    var root = host && host.shadowRoot;
    if (!root) return false;
    if (!root.getElementById('tjs-cc-phone')) {
      var style = document.createElement('style');
      style.id = 'tjs-cc-phone';
      style.textContent = BANNER_CSS;
      root.appendChild(style);
    }
    if (!host.__tjsBannerObserver) {
      host.__tjsBannerObserver = new MutationObserver(function () {
        if (!root.getElementById('tjs-cc-phone')) styleBanner();
      });
      host.__tjsBannerObserver.observe(root, { childList: true });
    }
    return true;
  }
  function openCookieSettings(event) {
    var api = window.cookiezBanner && window.cookiezBanner.screenManager;
    if (!api || typeof api.openPreferences !== 'function') return;
    event.preventDefault();
    api.openPreferences();
  }
  function addFooterLink() {
    if (document.querySelector('.tjs-cookie-settings-link')) return true;
    if (!window.cookiezBanner) return false;
    var privacy = Array.prototype.find.call(document.querySelectorAll('footer.site-footer a'), function (a) {
      return /privacy policy/i.test(a.textContent);
    });
    var item = privacy && privacy.closest('li');
    if (!item) return false;
    var li = document.createElement('li');
    var link = document.createElement('a');
    link.href = '#cookie-settings';
    link.className = 'tjs-cookie-settings-link';
    link.textContent = 'Cookie settings';
    link.setAttribute('role', 'button');
    link.addEventListener('click', openCookieSettings);
    li.appendChild(link);
    item.parentNode.insertBefore(li, item.nextSibling);
    return true;
  }
  function start() {
    var tries = 0;
    var timer = window.setInterval(function () {
      tries += 1;
      var done = styleBanner() & addFooterLink();
      if (done || tries >= 40) window.clearInterval(timer);
    }, 250);
    styleBanner();
    addFooterLink();
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, { once: true });
  else start();
})();
</script>

*/
