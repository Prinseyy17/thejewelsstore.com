/* 2026-11-16: viewport-width checks via media queries. window.innerWidth forces a full style+layout pass while the page is
   still loading; matchMedia gives the same answer (same width, scrollbar included) without forcing layout. */
window.__tjsMaxW = window.__tjsMaxW || function (n) { return window.matchMedia('(max-width: ' + n + 'px)').matches; };
(() => {
  if (window.__tjsPolishLoaded || document.documentElement.classList.contains("wp-admin")) return;
  window.__tjsPolishLoaded = true;

  const ready = (fn) => document.readyState === "loading"
    ? document.addEventListener("DOMContentLoaded", fn, { once: true })
    : fn();

  ready(() => {
    if (document.body.classList.contains("elementor-editor-active")) return;

    const reduced = window.matchMedia("(prefers-reduced-motion: reduce)");
    const style = document.createElement("style");
    style.id = "tjs-polish-styles";
    style.textContent = [
      "html{scroll-behavior:smooth}",
      "body.tjs-scrolled header,body.tjs-scrolled .site-header,body.tjs-scrolled .elementor-location-header{box-shadow:0 10px 30px rgba(4,59,53,.10)}",
      "header,.site-header,.elementor-location-header{transition:box-shadow .3s ease,background-color .3s ease}",
      ".tjs-reveal{opacity:0;transform:translateY(24px);transition:opacity .7s cubic-bezier(.2,.7,.2,1),transform .7s cubic-bezier(.2,.7,.2,1)}",
      ".tjs-reveal.tjs-visible{opacity:1;transform:none}",
      ".woocommerce ul.products li.product,.products .product{transition:transform .3s ease,box-shadow .3s ease}",
      ".woocommerce ul.products li.product img,.products .product img{transition:transform .45s cubic-bezier(.2,.7,.2,1)}",
      "a.button,button,.elementor-button{position:relative;overflow:hidden}",
      ".tjs-ripple{position:absolute;border-radius:50%;pointer-events:none;background:rgba(255,249,240,.34);transform:translate(-50%,-50%) scale(0);animation:tjsRipple .65s ease-out forwards}",
      "@keyframes tjsRipple{to{transform:translate(-50%,-50%) scale(1);opacity:0}}",
      "a:focus-visible,button:focus-visible,input:focus-visible,select:focus-visible,textarea:focus-visible{outline:2px solid #B8873C!important;outline-offset:3px}",
      "@media (prefers-reduced-motion:reduce){html{scroll-behavior:auto}.tjs-reveal{opacity:1;transform:none;transition:none}.woocommerce ul.products li.product,.products .product,.woocommerce ul.products li.product img,.products .product img{transition:none!important;transform:none!important}.tjs-ripple{display:none}}"
    ].join("");
    if (!document.getElementById(style.id)) document.head.appendChild(style);

    let ticking = false;
    const setScrollState = () => {
      document.body.classList.toggle("tjs-scrolled", window.scrollY > 18);
      ticking = false;
    };
    window.addEventListener("scroll", () => {
      if (!ticking) {
        ticking = true;
        requestAnimationFrame(setScrollState);
      }
    }, { passive: true });
    requestAnimationFrame(setScrollState); /* 2026-11-16: first read in the next frame instead of mid-parse (scrollY forces layout) */

    const sectionSelector = [
      ".elementor[data-elementor-type=\"wp-page\"] > .e-con",
      ".elementor[data-elementor-type=\"wp-page\"] > .elementor-top-section",
      "main > section",
      ".site-main > section"
    ].join(",");

    const sections = [...new Set(document.querySelectorAll(sectionSelector))]
      .filter((el) => el.getBoundingClientRect().height > 80);

    if (!reduced.matches && "IntersectionObserver" in window) {
      const observer = new IntersectionObserver((entries, io) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          entry.target.classList.add("tjs-visible");
          io.unobserve(entry.target);
        });
      }, { threshold: 0.01, rootMargin: "0px 0px -7% 0px" });

      sections.forEach((section, index) => {
        section.classList.add("tjs-reveal");
        section.style.transitionDelay = Math.min(index % 3, 2) * 70 + "ms";
        observer.observe(section);
      });
    } else {
      sections.forEach((section) => section.classList.add("tjs-visible"));
    }

    document.addEventListener("pointerdown", (event) => {
      if (reduced.matches) return;
      const target = event.target.closest("a.button,button,.elementor-button");
      if (!target || target.disabled) return;
      const rect = target.getBoundingClientRect();
      const size = Math.max(rect.width, rect.height) * 1.7;
      const ripple = document.createElement("span");
      ripple.className = "tjs-ripple";
      Object.assign(ripple.style, {
        width: size + "px",
        height: size + "px",
        left: event.clientX - rect.left + "px",
        top: event.clientY - rect.top + "px"
      });
      target.appendChild(ripple);
      ripple.addEventListener("animationend", () => ripple.remove(), { once: true });
    }, { passive: true });

    document.addEventListener("click", (event) => {
      const link = event.target.closest('a[href^="#"]:not([href="#"])');
      if (!link) return;
      const target = document.querySelector(link.getAttribute("href"));
      if (!target) return;
      event.preventDefault();
      target.scrollIntoView({ behavior: reduced.matches ? "auto" : "smooth", block: "start" });
    });
  });
})();

(() => {
  if (document.documentElement.classList.contains("wp-admin")) return;

  const setImportant = (element, property, value) => {
    if (element) element.style.setProperty(property, value, "important");
  };

  const styleUtilities = () => {
    const accessibility = document.getElementById("ea11y-root")
      ?.shadowRoot?.querySelector(".ea11y-widget-button");
    const cookies = document.getElementById("cookiez-banner")
      ?.shadowRoot?.querySelector(".cc-btn--reopen-icon");

    [accessibility, cookies].forEach((button) => {
      setImportant(button, "width", "44px");
      setImportant(button, "height", "44px");
      setImportant(button, "right", "16px");
      setImportant(button, "background-color", "#043B35");
      setImportant(button, "color", "#FFF9F0");
      setImportant(button, "box-shadow", "0 4px 14px rgba(7,61,54,.24)");
    });

    setImportant(accessibility, "bottom", "16px");
    setImportant(cookies, "bottom", "116px");
  };

  [0, 400, 1200, 3000].forEach((delay) => window.setTimeout(styleUtilities, delay));
  window.addEventListener("resize", styleUtilities, { passive: true });
})();


(() => {
  if (document.documentElement.classList.contains("wp-admin")) return;
  let cookieRetryPasses = 0;
  const cookieRetryTimer = window.setInterval(() => {
    const button = document.getElementById("cookiez-banner")
      ?.shadowRoot?.querySelector(".cc-btn--reopen-icon");
    cookieRetryPasses += 1;
    if (button) {
      button.style.setProperty("width", "44px", "important");
      button.style.setProperty("height", "44px", "important");
      button.style.setProperty("right", "16px", "important");
      button.style.setProperty("bottom", "116px", "important");
      button.style.setProperty("background-color", "#043B35", "important");
      button.style.setProperty("color", "#FFF9F0", "important");
      button.style.setProperty("box-shadow", "0 4px 14px rgba(7,61,54,.24)", "important");
      window.clearInterval(cookieRetryTimer);
    } else if (cookieRetryPasses >= 30) {
      window.clearInterval(cookieRetryTimer);
    }
  }, 500);
})();


/* TJS account icon in header utilities */
(() => {
  if (document.documentElement.classList.contains("wp-admin")) return;

  const accountUrl = "/my-account/";
  const accountIcon = '<svg viewBox="0 0 24 24" width="19" height="19" fill="none" aria-hidden="true"><circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="1.7"/><path d="M4.8 20c.7-4 3.1-6 7.2-6s6.5 2 7.2 6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>';

  const installAccountLinks = () => {
    document.querySelectorAll("#masthead .menu-icon-wrapper > .d-flex").forEach((utilities) => {
      if (utilities.querySelector(".tjs-account-link")) return;
      const link = document.createElement("a");
      link.className = "item-icon tjs-account-link";
      link.href = accountUrl;
      link.setAttribute("aria-label", "My Account");
      link.setAttribute("title", "My Account");
      link.innerHTML = accountIcon;
      const wishlist = utilities.querySelector(".header-wishlist-icon");
      if (wishlist) utilities.insertBefore(link, wishlist);
      else utilities.appendChild(link);
    });
  };

  const style = document.createElement("style");
  style.id = "tjs-account-link-styles";
  style.textContent = ".tjs-account-link{display:inline-flex!important;align-items:center;justify-content:center;width:40px;height:40px;flex:0 0 40px;border-radius:50%;color:#043B35!important;text-decoration:none!important;transition:background-color .2s ease,transform .2s ease}.tjs-account-link svg{display:block}.tjs-account-link:hover{background:rgba(11,102,90,.09);transform:translateY(-1px)}@media(max-width:767px){.tjs-account-link{width:36px;height:36px;flex-basis:36px}}";
  if (!document.getElementById(style.id)) document.head.appendChild(style);

  const ready = () => {
    installAccountLinks();
    const header = document.getElementById("masthead");
    if (header) new MutationObserver(installAccountLinks).observe(header, { childList: true, subtree: true });
  };

  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", ready, { once: true });
  else ready();
})();


/* TJS mobile Account link */
(() => {
  if (document.documentElement.classList.contains("wp-admin")) return;
  const showMobileAccount = () => {
    document.querySelectorAll('#rt-offcanvas-menu a[href*="/my-account/"]').forEach((link) => {
      const item = link.closest("li");
      if (item) item.style.setProperty("display", "block", "important");
    });
  };
  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", showMobileAccount, { once: true });
  else showMobileAccount();
  window.setTimeout(showMobileAccount, 500);
})();


/* TJS storefront essentials: trust, accessibility, social cleanup, hero loading */
(() => {
  if (document.documentElement.classList.contains("wp-admin")) return;

  const ready = (fn) => document.readyState === "loading"
    ? document.addEventListener("DOMContentLoaded", fn, { once: true })
    : fn();

  ready(() => {
    if (document.body.classList.contains("elementor-editor-active")) return;

    const nameControl = (element, label) => {
      if (!element) return;
      element.setAttribute("aria-label", label);
      if (!["A", "BUTTON", "INPUT"].includes(element.tagName)) {
        element.setAttribute("role", "button");
        element.setAttribute("tabindex", "0");
        if (!element.dataset.tjsKeyboardReady) {
          element.dataset.tjsKeyboardReady = "1";
          element.addEventListener("keydown", (event) => {
            if (event.key !== "Enter" && event.key !== " ") return;
            event.preventDefault();
            element.click();
          });
        }
      }
    };

    document.querySelectorAll("#masthead .rt-search").forEach((el) => nameControl(el, "Search"));
    document.querySelectorAll("#masthead .header-wishlist-icon a").forEach((el) => nameControl(el, "Wishlist"));
    document.querySelectorAll("#masthead .rt-cart-float-inner").forEach((el) => nameControl(el, "Shopping bag"));
    document.querySelectorAll(".rtsb-quick-view").forEach((el) => nameControl(el, "Quick view"));
    document.querySelectorAll(".rtsb-wishlist-btn").forEach((el) => nameControl(el, "Add to wishlist"));

    document.querySelectorAll('a[href="#"][target="_blank"]').forEach((link) => {
      const label = link.querySelector("svg[aria-label]")?.getAttribute("aria-label") || "";
      if (!/Facebook|Twitter|LinkedIn/i.test(label)) return;
      link.setAttribute("aria-hidden", "true");
      link.setAttribute("tabindex", "-1");
      link.style.display = "none";
    });

    const productCart = document.querySelector(".single-product .rtsb-product-add-to-cart");
    if (productCart && !document.querySelector(".tjs-product-assurance")) {
      const assurance = document.createElement("div");
      assurance.className = "tjs-product-assurance";
      assurance.innerHTML = '<div><strong>Free UAE delivery</strong><span>Carefully packed for secure delivery.</span></div><div><strong>5% VAT included</strong><span>Prices shown include 5% UAE VAT.</span></div><div><strong>Secure checkout</strong><span>Your payment and account details are protected.</span></div><div class="tjs-product-assurance__links"><a href="/products-returns/">Returns & repairs</a></div>';
      const whatsapp = document.querySelector('a[href*="wa.me"],a[href*="api.whatsapp.com"],a[href*="web.whatsapp.com"]');
      if (whatsapp) {
        const ask = document.createElement("a");
        ask.href = whatsapp.href;
        ask.textContent = "Ask on WhatsApp";
        ask.target = "_blank";
        ask.rel = "noopener";
        assurance.querySelector(".tjs-product-assurance__links").appendChild(ask);
      }
      productCart.insertAdjacentElement("afterend", assurance);
    }

    document.querySelectorAll('img[alt="The Jewels Store jewellery collection"]').forEach((img, index) => {
      img.loading = "eager";
      img.decoding = "async";
      if (index === 0) img.fetchPriority = "high";
    });

    if (!document.getElementById("tjs-storefront-essentials-styles")) {
      const style = document.createElement("style");
      style.id = "tjs-storefront-essentials-styles";
      style.textContent = ".tjs-product-assurance{margin:22px 0 0;padding:18px 20px;border:1px solid rgba(184,135,60,.30);background:#FFF9F0;display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;color:#14231F}.tjs-product-assurance>div{display:flex;flex-direction:column;gap:3px}.tjs-product-assurance strong{font:600 12px/1.4 Manrope,sans-serif;letter-spacing:.08em;text-transform:uppercase;color:#075047}.tjs-product-assurance span{font:400 13px/1.5 Manrope,sans-serif;color:#77746F}.tjs-product-assurance__links{grid-column:1/-1!important;display:flex!important;flex-direction:row!important;gap:18px!important;padding-top:12px;border-top:1px solid rgba(184,135,60,.22)}.tjs-product-assurance__links a{font:600 12px/1.4 Manrope,sans-serif;letter-spacing:.04em;color:#8C6228;text-decoration:underline;text-underline-offset:3px}body.home img[alt='The Jewels Store jewellery collection']{background:#075047;object-fit:cover}@media(max-width:767px){.tjs-product-assurance{grid-template-columns:1fr;padding:16px}.tjs-product-assurance__links{grid-column:1!important;flex-wrap:wrap}}";
      document.head.appendChild(style);
    }
  });
})();


(() => {
  if (window.__tjsBrandLogo202609) return;
  window.__tjsBrandLogo202609 = true;
  const headerLogo = "https://thejewelsstore.com/wp-content/uploads/2026/09/the-jewels-store-logo-primary.png";
  const footerLogo = "https://thejewelsstore.com/wp-content/uploads/2026/09/the-jewels-store-logo-footer.png";
  const applyTjsBrandLogo = () => {
    ["#rt-site-logo", "#rt-mobile-logo"].forEach((selector) => {
      const image = document.querySelector(selector);
      if (!image) return;
      image.alt = "The Jewels Store";
      image.width = 2172;
      image.height = 724;
      image.loading = "eager";
    });
    const oldWordmark = document.querySelector(".site-title .tjs-wordmark");
    if (oldWordmark) oldWordmark.setAttribute("aria-hidden", "true");
    const footerImage = document.querySelector("footer .elementor-element-4c59aad img, .site-footer .elementor-element-4c59aad img");
    if (footerImage) {
      footerImage.alt = "The Jewels Store";
      footerImage.width = 2143;
      footerImage.height = 734;
      footerImage.loading = "lazy";
    }
  };
  const style = document.createElement("style");
  style.id = "tjs-brand-logo-202609";
  style.textContent = [
    ".site-title a.has-mobile-logo{display:flex!important;align-items:center!important;min-width:0!important}",
    ".site-title .tjs-wordmark{display:none!important}",
    "#rt-site-logo,#rt-mobile-logo{object-fit:contain!important;object-position:left center!important}",
    "#rt-site-logo{width:286px!important;height:auto!important;max-height:58px!important}",
    "#rt-mobile-logo{width:218px!important;height:auto!important;max-height:52px!important}",
    "footer .elementor-element-4c59aad img,.site-footer .elementor-element-4c59aad img{width:min(100%,330px)!important;height:auto!important;max-height:112px!important;object-fit:contain!important;object-position:left center!important}",
    "@media(max-width:1024px){#rt-site-logo{width:240px!important;max-height:54px!important}footer .elementor-element-4c59aad img,.site-footer .elementor-element-4c59aad img{width:min(100%,290px)!important}}",
    "@media(max-width:767px){.site-title a.has-mobile-logo{max-width:min(62vw,230px)!important}#rt-mobile-logo{width:min(62vw,218px)!important;max-height:48px!important}footer .elementor-element-4c59aad img,.site-footer .elementor-element-4c59aad img{width:min(100%,260px)!important;object-position:center!important;margin-inline:auto!important}}"
  ].join("");
  document.head.appendChild(style);
  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", applyTjsBrandLogo, { once: true });
  else applyTjsBrandLogo();
  window.addEventListener("pageshow", applyTjsBrandLogo);
})();


(() => {
  const style = document.createElement("style");
  style.id = "tjs-brand-logo-sizing-202609";
  style.textContent = [
    ".site-header .site-branding{flex:0 0 200px!important;width:200px!important;max-width:200px!important}",
    ".site-header .site-title{width:200px!important;max-width:200px!important}",
    ".site-header .site-title a.has-mobile-logo{width:200px!important;max-width:200px!important}",
    "#rt-site-logo,#rt-mobile-logo{flex:0 0 auto!important;min-width:0!important;max-width:none!important;width:180px!important;height:auto!important;max-height:60px!important}",
    "@media(max-width:1024px){.site-header .site-branding,.site-header .site-title,.site-header .site-title a.has-mobile-logo{flex-basis:180px!important;width:180px!important;max-width:180px!important}#rt-site-logo,#rt-mobile-logo{width:170px!important;max-height:56px!important}}",
    "@media(max-width:767px){.site-header .site-branding,.site-header .site-title,.site-header .site-title a.has-mobile-logo{flex-basis:160px!important;width:160px!important;max-width:160px!important}#rt-site-logo,#rt-mobile-logo{width:152px!important;max-height:50px!important}}"
  ].join("");
  document.head.appendChild(style);
})();


(() => {
  const fitTjsLogo = () => {
    /* 24 Dec 2026, owner: "Enlarge logo". Same sizes in 5231, 5519 and 5520. Phones: as wide as the space between the buttons allows. */
    const width = window.__tjsMaxW(767) ? Math.max(152, Math.min(184, Math.round((window.innerWidth - 232) / 0.8))) : (window.__tjsMaxW(1024) ? 190 : 240);
    const maxHeight = Math.ceil(width / 3);
    const brandingWidth = width + 10;
    const branding = document.querySelector(".site-header .site-branding");
    const title = document.querySelector(".site-header .site-title");
    const link = document.querySelector(".site-header .site-title a.has-mobile-logo");
    [branding, title, link].forEach((el) => {
      if (!el) return;
      el.style.setProperty("width", brandingWidth + "px", "important");
      el.style.setProperty("max-width", brandingWidth + "px", "important");
      el.style.setProperty("flex-basis", brandingWidth + "px", "important");
    });
    ["#rt-site-logo", "#rt-mobile-logo"].forEach((selector) => {
      const image = document.querySelector(selector);
      if (!image) return;
      image.style.setProperty("width", width + "px", "important");
      image.style.setProperty("height", "auto", "important");
      image.style.setProperty("max-width", "none", "important");
      image.style.setProperty("max-height", maxHeight + "px", "important");
      image.style.setProperty("flex", "0 0 " + width + "px", "important");
      image.style.setProperty("object-fit", "contain", "important");
    });
  };
  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", fitTjsLogo, { once: true });
  else fitTjsLogo();
  setTimeout(fitTjsLogo, 500);
  window.addEventListener("resize", fitTjsLogo, { passive: true });
  window.addEventListener("pageshow", fitTjsLogo);
})();


(() => {
  const buildTjsFooterBrand = () => {
    const oldWidget = document.querySelector("footer .elementor-element-4c59aad, .site-footer .elementor-element-4c59aad");
    if (!oldWidget || document.querySelector(".tjs-final-footer-brand")) return;
    oldWidget.style.setProperty("display", "none", "important");
    const brand = document.createElement("a");
    brand.className = "tjs-final-footer-brand";
    brand.href = "https://thejewelsstore.com/";
    brand.setAttribute("aria-label", "The Jewels Store home");
    const mark = document.createElement("span");
    mark.className = "tjs-final-footer-mark";
    mark.setAttribute("aria-hidden", "true");
    const wordmark = document.createElement("span");
    wordmark.className = "tjs-final-footer-wordmark";
    wordmark.textContent = "THE JEWELS STORE";
    brand.append(mark, wordmark);
    oldWidget.insertAdjacentElement("afterend", brand);
    let style = document.querySelector("#tjs-final-footer-brand-styles");
    if (!style) {
      style = document.createElement("style");
      style.id = "tjs-final-footer-brand-styles";
      style.textContent = [
        ".tjs-final-footer-brand{display:flex!important;align-items:center!important;gap:18px!important;width:fit-content!important;max-width:100%!important;min-height:96px!important;color:#FFF9EE!important;text-decoration:none!important}",
        ".tjs-final-footer-mark{display:block!important;flex:0 0 56px!important;width:56px!important;height:82px!important;background-image:url(https://thejewelsstore.com/wp-content/uploads/2026/09/the-jewels-store-logo-primary-600x200.png)!important;background-repeat:no-repeat!important;background-position:left center!important;background-size:246px 82px!important;filter:brightness(0) invert(95%) sepia(16%) saturate(470%) hue-rotate(332deg) brightness(108%)!important}",
        ".tjs-final-footer-wordmark{display:block!important;padding-left:18px!important;border-left:1px solid rgba(231,185,63,.65)!important;color:#FFF9EE!important;font-family:Philosopher,serif!important;font-size:27px!important;font-weight:700!important;line-height:1.05!important;letter-spacing:.035em!important;white-space:nowrap!important}",
        ".tjs-final-footer-brand:hover{color:#F4C84A!important}",
        "@media(max-width:767px){.tjs-final-footer-brand{gap:12px!important;min-height:82px!important;margin-inline:auto!important}.tjs-final-footer-mark{flex-basis:47px!important;width:47px!important;height:68px!important;background-size:204px 68px!important}.tjs-final-footer-wordmark{padding-left:12px!important;font-size:21px!important}}"
      ].join("");
      document.head.appendChild(style);
    }
  };
  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", buildTjsFooterBrand, { once: true });
  else buildTjsFooterBrand();
  setTimeout(buildTjsFooterBrand, 1600);
  window.addEventListener("pageshow", buildTjsFooterBrand);
})();


/* TJS Warm Turquoise Retail Refresh — original TJS content */
(() => {
  const STYLE_ID = 'tjs-warm-turquoise-v1';
  const CSS = `
:root{
  --tjs-turquoise:#0A8F87;
  --tjs-turquoise-deep:#05645F;
  --tjs-turquoise-dark:#034D49;
  --tjs-yellow:#F4C84A;
  --tjs-yellow-soft:#FBE7A3;
  --tjs-warm-white:#FFF9EE;
  --tjs-cream:#F8EEDC;
  --tjs-white:#FFFFFF;
  --tjs-ink:#173E3A;
  --tjs-muted:#716E65;
}
body{background:var(--tjs-warm-white);color:var(--tjs-ink)}
.tjs-announcement{
  min-height:34px;padding:7px 24px;background:linear-gradient(90deg,var(--tjs-turquoise-dark),var(--tjs-turquoise));
  color:#fff;display:flex;align-items:center;justify-content:center;gap:28px;
  font:700 10px/1.4 Manrope,sans-serif;letter-spacing:.12em;text-transform:uppercase;position:relative;z-index:999;
}
.tjs-announcement span{display:inline-flex;align-items:center;gap:28px;white-space:nowrap}
.tjs-announcement span:not(:last-child)::after{content:'◆';font-size:6px;color:var(--tjs-yellow)}
#masthead.site-header{
  background:rgba(255,249,238,.97)!important;border-bottom:1px solid rgba(10,143,135,.16)!important;
  box-shadow:0 8px 24px rgba(3,77,73,.07)!important;backdrop-filter:blur(14px);
}
#masthead .main-navigation a,#masthead .menu a{color:var(--tjs-ink)!important}
#masthead .main-navigation a:hover,#masthead .menu a:hover{color:var(--tjs-turquoise)!important}
#masthead .header-icon-area a,#masthead button{border-color:rgba(10,143,135,.18)!important}
.tjs-gender-edit{max-width:1240px;margin:28px auto 34px;padding:52px 28px;background:var(--tjs-warm-white)}
.tjs-section-kicker{margin:0 0 9px;color:var(--tjs-turquoise);font:800 11px/1.2 Manrope,sans-serif;letter-spacing:.18em;text-transform:uppercase}
.tjs-gender-edit h2{margin:0 0 24px;color:var(--tjs-ink);font:600 clamp(34px,4vw,58px)/1.02 Philosopher,serif}
.tjs-gender-grid{display:grid;grid-template-columns:1fr 1fr;gap:18px}
.tjs-gender-card{position:relative;min-height:230px;border-radius:24px;overflow:hidden;background-size:cover;background-position:center;text-decoration:none!important;box-shadow:0 16px 34px rgba(3,77,73,.12);isolation:isolate}
.tjs-gender-card::before{content:'';position:absolute;inset:0;background:linear-gradient(90deg,rgba(3,53,50,.84),rgba(3,77,73,.16));z-index:-1}
.tjs-gender-copy{position:absolute;left:28px;bottom:26px;color:#fff}
.tjs-gender-copy small{display:block;margin-bottom:8px;color:var(--tjs-yellow-soft);font:700 10px Manrope,sans-serif;letter-spacing:.15em;text-transform:uppercase}
.tjs-gender-copy strong{display:block;font:600 36px/1 Philosopher,serif}
.tjs-gender-copy em{display:block;margin-top:12px;color:#fff;font:700 11px Manrope,sans-serif;letter-spacing:.1em;text-transform:uppercase;font-style:normal}
body.home .elementor-element-d8149df{
  max-width:1240px!important;min-height:620px!important;margin:26px auto 0!important;border-radius:28px!important;overflow:hidden!important;
  background:radial-gradient(circle at 80% 18%,rgba(244,200,74,.26),transparent 30rem),linear-gradient(120deg,#FFF7E7 0%,#F7E8C7 48%,#FFFDF7 100%)!important;
  border:1px solid rgba(244,200,74,.35)!important;box-shadow:0 22px 60px rgba(3,77,73,.11)!important;
}
body.home .elementor-element-d8149df>.e-con-inner{padding:54px 42px!important}
body.home .elementor-element-d8149df h1,body.home .elementor-element-d8149df h2{color:var(--tjs-ink)!important}
body.home .elementor-element-d8149df p,body.home .elementor-element-d8149df .rt-title-sub{color:#42635F!important}
body.home .elementor-element-d8149df img{border-radius:22px!important;box-shadow:0 18px 38px rgba(3,77,73,.14)}
body.home .elementor-element-d8149df a.elementor-button,body.home .elementor-element-d8149df .rt-button a{
  background:var(--tjs-yellow)!important;color:var(--tjs-ink)!important;border-color:var(--tjs-yellow)!important;border-radius:999px!important;
  box-shadow:0 10px 22px rgba(244,200,74,.25)!important
}
body.home .elementor-element-3aa0346{background:linear-gradient(180deg,var(--tjs-warm-white),#FFF4DE)!important;padding-top:86px!important;padding-bottom:90px!important}
body.home .elementor-element-cd1368b h2{color:var(--tjs-ink)!important}
body.home .elementor-element-0e5d108 .rtsb-row{
  display:grid!important;grid-template-columns:repeat(6,minmax(0,1fr))!important;gap:14px!important
}
body.home .elementor-element-0e5d108 .rtsb-category-grid{width:auto!important;max-width:none!important;padding:0!important}
body.home .elementor-element-0e5d108 .category-wrapper{border-radius:20px!important;overflow:hidden!important;background:#fff!important;box-shadow:0 12px 28px rgba(3,77,73,.09)!important}
body.home .elementor-element-0e5d108 figure,body.home .elementor-element-0e5d108 .rtsb-product-img{height:220px!important;margin:0!important}
body.home .elementor-element-0e5d108 img{width:100%!important;height:100%!important;object-fit:cover!important}
body.home .elementor-element-0e5d108 .category-title{
  position:absolute!important;left:0!important;right:0!important;bottom:0!important;margin:0!important;padding:13px 10px!important;
  background:linear-gradient(90deg,var(--tjs-turquoise-deep),var(--tjs-turquoise))!important;text-align:center!important
}
body.home .elementor-element-0e5d108 .category-title a{color:#fff!important;font:600 18px Philosopher,serif!important}
body.home .elementor-element-3028e62{
  background:radial-gradient(circle at 90% 0%,rgba(244,200,74,.18),transparent 25rem),linear-gradient(130deg,var(--tjs-turquoise-dark),var(--tjs-turquoise-deep))!important;
  padding-top:86px!important;padding-bottom:94px!important
}
body.home .elementor-element-3028e62 h2,body.home .elementor-element-3028e62 p{color:#fff!important}
body.home .elementor-element-3028e62 .rtsb-product{
  background:#fff!important;border-radius:20px!important;overflow:hidden!important;box-shadow:0 16px 34px rgba(1,43,40,.2)!important;transition:transform .25s ease,box-shadow .25s ease
}
body.home .elementor-element-3028e62 .rtsb-product h3 a{color:var(--tjs-ink)!important}
body.home .elementor-element-3028e62 .price{color:var(--tjs-turquoise-deep)!important;font-weight:800!important}
body.home .elementor-element-9795e41{background:linear-gradient(120deg,#FFF1CF,#FFF9EE)!important}
body.home .elementor-element-9795e41 h2{color:var(--tjs-ink)!important}
body.home .elementor-element-9795e41 .elementor-button{background:var(--tjs-yellow)!important;color:var(--tjs-ink)!important;border-radius:999px!important}
body.home .elementor-element-980fb45{background:linear-gradient(180deg,#FFF9EE,#F5F7ED)!important;padding-top:88px!important;padding-bottom:96px!important}
body.home .elementor-element-980fb45 .rtsb-product{border-radius:20px!important;overflow:hidden!important;background:#fff!important;box-shadow:0 12px 28px rgba(3,77,73,.09)!important}
body.home .elementor-element-defcf53{gap:14px!important;padding:14px!important;background:var(--tjs-warm-white)!important}
body.home .elementor-element-defcf53>.e-con{border-radius:22px!important;overflow:hidden!important}
body.home .elementor-element-92e94c0{
  max-width:1240px!important;margin:44px auto!important;border-radius:28px!important;
  background:radial-gradient(circle at 90% 0%,rgba(244,200,74,.22),transparent 24rem),linear-gradient(120deg,var(--tjs-turquoise-deep),var(--tjs-turquoise))!important;
  box-shadow:0 18px 42px rgba(3,77,73,.18)!important
}
body.home .elementor-element-92e94c0 h2,body.home .elementor-element-92e94c0 p{color:#fff!important}
body.home .elementor-element-92e94c0 .elementor-button{background:var(--tjs-yellow)!important;color:var(--tjs-ink)!important;border-radius:999px!important}
body.home .elementor-element-0fcf290{max-width:1240px!important;background:var(--tjs-warm-white)!important;padding-top:90px!important;padding-bottom:90px!important}
body.home .elementor-element-0fcf290 .rtsb-faq-item,body.home .elementor-element-0fcf290 .faq-item{
  background:#fff!important;border:1px solid rgba(10,143,135,.12)!important;border-radius:16px!important;box-shadow:0 10px 24px rgba(3,77,73,.06)!important
}
.site-footer,footer.site-footer{background:linear-gradient(135deg,var(--tjs-turquoise-dark),var(--tjs-turquoise-deep))!important}
.site-footer h1,.site-footer h2,.site-footer h3,.site-footer h4,.site-footer .widget-title{color:var(--tjs-yellow-soft)!important}
.site-footer a,.site-footer p,.site-footer li{color:#fff!important}
@media(max-width:1024px){
  .tjs-announcement{justify-content:flex-start;overflow:hidden}
  .tjs-announcement span:nth-child(n+4){display:none}
  body.home .elementor-element-0e5d108 .rtsb-row{grid-template-columns:repeat(3,minmax(0,1fr))!important}
  body.home .elementor-element-0e5d108 figure,body.home .elementor-element-0e5d108 .rtsb-product-img{height:240px!important}
}
@media(max-width:767px){
  .tjs-announcement{min-height:30px;padding:7px 12px;gap:18px;font-size:9px}
  .tjs-announcement span:nth-child(n+3){display:none}
  body.home .elementor-element-d8149df{margin:12px 12px 0!important;border-radius:22px!important;min-height:auto!important}
  body.home .elementor-element-d8149df>.e-con-inner{padding:34px 20px!important}
  .tjs-gender-edit{margin:12px auto 22px;padding:38px 14px}
  .tjs-gender-grid{grid-template-columns:1fr}
  .tjs-gender-card{min-height:190px}
  .tjs-gender-copy{left:22px;bottom:22px}
  .tjs-gender-copy strong{font-size:30px}
  body.home .elementor-element-3aa0346{padding-top:54px!important;padding-bottom:58px!important}
  body.home .elementor-element-0e5d108 .rtsb-row{
    display:flex!important;overflow-x:auto!important;gap:12px!important;padding:0 14px 14px!important;scroll-snap-type:x mandatory
  }
  body.home .elementor-element-0e5d108 .rtsb-category-grid{flex:0 0 72%!important;scroll-snap-align:start}
  body.home .elementor-element-0e5d108 figure,body.home .elementor-element-0e5d108 .rtsb-product-img{height:220px!important}
  body.home .elementor-element-3028e62,body.home .elementor-element-980fb45{padding-top:58px!important;padding-bottom:64px!important}
  body.home .elementor-element-92e94c0{margin:24px 12px!important;border-radius:22px!important}
  body.home .elementor-element-0fcf290{padding:58px 16px!important}
}
@media(prefers-reduced-motion:reduce){.tjs-gender-card,body.home .rtsb-product{transition:none!important}}
`;

  if (!document.getElementById(STYLE_ID)) {
    const style = document.createElement('style');
    style.id = STYLE_ID;
    style.textContent = CSS;
    document.head.appendChild(style);
  }

  const applyLayout = () => {
    const masthead = document.getElementById('masthead');
    if (masthead && !document.querySelector('.tjs-announcement')) {
      const bar = document.createElement('div');
      bar.className = 'tjs-announcement';
      bar.setAttribute('aria-label','Store highlights');
      bar.innerHTML = '<span>Fine gold jewellery</span><span>WhatsApp styling support</span><span>New pieces added regularly</span><span>Secure checkout</span>';
      masthead.parentNode.insertBefore(bar,masthead);
    }
    if (!document.body.classList.contains('home')) return;
    const hero = document.querySelector('.elementor-element-d8149df');
    const categories = document.querySelector('.elementor-element-3aa0346');
    const newIn = document.querySelector('.elementor-element-3028e62');
    if (hero && categories && !document.querySelector('.tjs-gender-edit')) {
      const catImage = slug => document.querySelector('.elementor-element-0e5d108 a[href*="'+slug+'"] img')?.currentSrc || '';
      const navLink = label => [...document.querySelectorAll('#masthead a')].find(a => a.textContent.trim().toLowerCase() === label)?.href || '#';
      const gender = document.createElement('section');
      gender.className = 'tjs-gender-edit';
      gender.innerHTML =
        '<p class="tjs-section-kicker">Choose your edit</p><h2>Made for your style.</h2>'+
        '<div class="tjs-gender-grid">'+
          '<a class="tjs-gender-card" href="'+navLink('women')+'" style="background-image:url(&quot;'+catImage('necklaces')+'&quot;)"><span class="tjs-gender-copy"><small>Rings · Necklaces · Earrings</small><strong>For Her</strong><em>Shop Women →</em></span></a>'+
          '<a class="tjs-gender-card" href="'+navLink('men')+'" style="background-image:url(&quot;'+catImage('mens-collection')+'&quot;)"><span class="tjs-gender-copy"><small>Chains · Bracelets · Pendants</small><strong>For Him</strong><em>Shop Men →</em></span></a>'+
        '</div>';
      hero.after(gender);
    }
    const gender = document.querySelector('.tjs-gender-edit');
    if (gender && categories) gender.after(categories);
    if (categories && newIn) categories.after(newIn);
    const catHeading = document.querySelector('.elementor-element-cd1368b h2');
    if (catHeading) catHeading.textContent = 'Find your piece.';
  };
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded',applyLayout,{once:true});
  else applyLayout();
})();

/* Final reference-layout cascade: loads after legacy homepage rules */
(() => {
  const finalizeReferenceLayout = () => {
    if (!document.body.classList.contains("home")) return;

    const hero = document.querySelector(".elementor-element-d8149df");
    if (hero) {
      hero.style.setProperty("background", "radial-gradient(circle at 82% 18%,rgba(244,200,74,.22),transparent 30rem),linear-gradient(120deg,#FFF7E7 0%,#F7E8C7 48%,#FFFDF7 100%)", "important");
    }

    const genderCards = document.querySelectorAll(".tjs-gender-card");
    if (genderCards[0]) genderCards[0].style.setProperty("background-image", "url(https://thejewelsstore.com/wp-content/uploads/2026/01/necklace-category.png)", "important");
    if (genderCards[1]) genderCards[1].style.setProperty("background-image", "url(https://thejewelsstore.com/wp-content/uploads/2026/08/mens-collection-jacob-vega-unsplash.jpg)", "important");

    const shopHref = [...document.querySelectorAll("#masthead a")].find(a => a.textContent.trim().toLowerCase() === "shop")?.href || "https://thejewelsstore.com/shop/";
    const newHref = [...document.querySelectorAll("#masthead a")].find(a => a.textContent.trim().toLowerCase() === "new in")?.href || shopHref;

    const addSectionLink = (section, label, href, cls) => {
      if (!section || section.querySelector("." + cls)) return;
      const link = document.createElement("a");
      link.className = "tjs-reference-section-link " + cls;
      link.href = href;
      link.textContent = label;
      section.appendChild(link);
    };

    addSectionLink(document.querySelector(".elementor-element-3aa0346"), "View all →", shopHref, "tjs-category-view-all");
    addSectionLink(document.querySelector(".elementor-element-3028e62"), "Shop New In →", newHref, "tjs-new-view-all");
    addSectionLink(document.querySelector(".elementor-element-980fb45"), "Shop all →", shopHref, "tjs-signature-view-all");

    const faqItems = [...document.querySelectorAll(".elementor-element-c1655f1 .rtsb-faq-list-item")];
    faqItems.forEach((item, index) => {
      if (index === 0 && !faqItems.some(x => x.classList.contains("tjs-open"))) item.classList.add("tjs-open");
      const title = item.querySelector(".rtsb-faq-title");
      if (!title || title.dataset.tjsAccordion === "1") return;
      title.dataset.tjsAccordion = "1";
      title.setAttribute("role", "button");
      title.setAttribute("tabindex", "0");
      title.setAttribute("aria-expanded", item.classList.contains("tjs-open") ? "true" : "false");
      const toggle = () => {
        const opening = !item.classList.contains("tjs-open");
        faqItems.forEach(other => {
          other.classList.remove("tjs-open");
          other.querySelector(".rtsb-faq-title")?.setAttribute("aria-expanded", "false");
        });
        if (opening) {
          item.classList.add("tjs-open");
          title.setAttribute("aria-expanded", "true");
        }
      };
      title.addEventListener("click", toggle);
      title.addEventListener("keydown", event => {
        if (event.key === "Enter" || event.key === " ") {
          event.preventDefault();
          toggle();
        }
      });
    });

    let style = document.querySelector("#tjs-final-cascade");
    if (!style) {
      style = document.createElement("style");
      style.id = "tjs-final-cascade";
      style.textContent = [
        "html body.home div.elementor-element.elementor-element-d8149df{background:radial-gradient(circle at 82% 18%,rgba(244,200,74,.22),transparent 30rem),linear-gradient(120deg,#FFF7E7 0%,#F7E8C7 48%,#FFFDF7 100%)!important}",
        "html body.home .elementor-element-d8149df h1,html body.home .elementor-element-d8149df h2,html body.home .elementor-element-d8149df .elementor-heading-title{color:#173E3A!important;text-shadow:none!important}",
        "html body.home .elementor-element-d8149df p,html body.home .elementor-element-d8149df .elementor-widget-text-editor{color:#42635F!important}",
        "html body.home .elementor-element-d8149df .elementor-button{background:#F4C84A!important;color:#173E3A!important;border-color:#F4C84A!important;border-radius:999px!important}",
        "html body.home .tjs-gender-card{background-color:#05645F!important;background-size:cover!important;background-position:center!important}",
        "html body.home .elementor-element-0e5d108 .rtsb-row{display:grid!important;grid-template-columns:repeat(6,minmax(0,1fr))!important;gap:14px!important}",
        "html body.home .elementor-element-0e5d108 .rtsb-category-grid{width:auto!important;max-width:none!important;padding:0!important}",
        "html body.home .elementor-element-0e5d108 .rtsb-product-img,html body.home .elementor-element-0e5d108 figure{height:220px!important}",
        "html body.home .elementor-element-0e5d108 .category-title{background:linear-gradient(90deg,#05645F,#0A8F87)!important;min-height:54px!important}",
        "html body.home .elementor-element-0e5d108 .category-title a{color:#fff!important}",
        "html body.home .elementor-element-3028e62{position:relative!important;background:linear-gradient(125deg,#034D49,#05645F 62%,#0A8F87)!important;border-radius:0!important;padding-top:94px!important;padding-bottom:94px!important}",
        "html body.home .elementor-element-3028e62 h2,html body.home .elementor-element-3028e62 .elementor-heading-title,html body.home .elementor-element-3028e62 p{color:#FFF9EE!important}",
        "html body.home .elementor-element-3028e62 li.product,html body.home .elementor-element-3028e62 .rtsb-col-grid{border-radius:20px!important;overflow:hidden!important;background:#fff!important;box-shadow:0 18px 38px rgba(0,0,0,.15)!important}",
        "html body.home .elementor-element-9795e41,html body.home .elementor-element-980fb45{background:linear-gradient(135deg,#FFF9EE,#F8EEDC)!important}",
        "html body.home .elementor-element-980fb45{position:relative!important;padding-top:90px!important;padding-bottom:96px!important}",
        "html body.home .elementor-element-defcf53{background:#FFF9EE!important;gap:14px!important;padding:16px!important}",
        "html body.home .elementor-element-defcf53>.e-con,html body.home .elementor-element-defcf53>.e-con-inner>.e-con{border-radius:22px!important;overflow:hidden!important}",
        "html body.home .elementor-element-92e94c0{max-width:1240px!important;min-height:0!important;margin:54px auto!important;padding:54px 48px!important;border-radius:26px!important;background:linear-gradient(105deg,#034D49,#0A8F87)!important;box-shadow:0 18px 44px rgba(3,77,73,.16)!important}",
        "html body.home .elementor-element-92e94c0 .elementor-button{border-radius:999px!important;background:#F4C84A!important;color:#173E3A!important;border-color:#F4C84A!important}",
        "html body.home .elementor-element-0fcf290{max-width:1240px!important;margin-inline:auto!important;padding:86px 24px!important;background:#FFF9EE!important}",
        "html body.home .elementor-element-c1655f1 .rtsb-faq-list{display:grid!important;grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:12px!important}",
        "html body.home .elementor-element-c1655f1 .rtsb-faq-list-item{background:#fff!important;border:1px solid rgba(10,143,135,.14)!important;border-radius:16px!important;box-shadow:0 10px 28px rgba(3,77,73,.06)!important;overflow:hidden!important}",
        "html body.home .elementor-element-c1655f1 .rtsb-faq-inner{display:grid!important;grid-template-columns:46px 1fr!important;gap:14px!important;align-items:start!important;padding:20px!important}",
        "html body.home .elementor-element-c1655f1 .rtsb-faq-title{position:relative!important;margin:2px 0 0!important;padding-right:34px!important;cursor:pointer!important;color:#173E3A!important;font:600 21px/1.2 Philosopher,serif!important}",
        "html body.home .elementor-element-c1655f1 .rtsb-faq-title::after{content:'+'!important;position:absolute!important;right:0!important;top:-3px!important;color:#0A8F87!important;font:500 27px/1 Manrope,sans-serif!important}",
        "html body.home .elementor-element-c1655f1 .tjs-open .rtsb-faq-title::after{content:'−'!important}",
        "html body.home .elementor-element-c1655f1 .rtsb-faq-desc{display:none!important;margin-top:12px!important;color:#716E65!important}",
        "html body.home .elementor-element-c1655f1 .tjs-open .rtsb-faq-desc{display:block!important}",
        "html body.home .tjs-reference-section-link{position:absolute!important;right:28px!important;top:44px!important;z-index:4!important;display:inline-flex!important;align-items:center!important;justify-content:center!important;padding:12px 18px!important;border-radius:999px!important;background:#fff!important;color:#05645F!important;text-decoration:none!important;font:800 11px/1 Manrope,sans-serif!important;letter-spacing:.06em!important;text-transform:uppercase!important;box-shadow:0 10px 24px rgba(3,77,73,.10)!important}",
        "html body.home .tjs-signature-view-all{background:#05645F!important;color:#fff!important}",
        "html body.home footer.site-footer{background:linear-gradient(130deg,#034D49,#05645F 70%,#0A8F87)!important}",
        "@media(max-width:1024px){html body.home .elementor-element-0e5d108 .rtsb-row{grid-template-columns:repeat(3,minmax(0,1fr))!important}html body.home .elementor-element-c1655f1 .rtsb-faq-list{grid-template-columns:1fr!important}}",
        "@media(max-width:767px){html body.home .elementor-element-d8149df{margin:12px!important;border-radius:22px!important}html body.home .tjs-gender-grid{grid-template-columns:1fr!important}html body.home .elementor-element-0e5d108 .rtsb-row{display:flex!important;overflow-x:auto!important;gap:12px!important;scroll-snap-type:x mandatory!important;padding-bottom:12px!important}html body.home .elementor-element-0e5d108 .rtsb-category-grid{flex:0 0 78%!important;scroll-snap-align:start!important}html body.home .elementor-element-92e94c0{margin:28px 12px!important;padding:38px 20px!important;border-radius:22px!important}html body.home .tjs-reference-section-link{position:static!important;margin:16px 18px 0 auto!important;width:max-content!important}html body.home .elementor-element-c1655f1 .rtsb-faq-inner{grid-template-columns:40px 1fr!important;padding:17px!important}.tjs-announcement{justify-content:flex-start!important;overflow-x:auto!important;padding-inline:16px!important}}"
      ].join("");
      document.head.appendChild(style);
    }
  };

  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", () => setTimeout(finalizeReferenceLayout, 900), { once: true });
  else setTimeout(finalizeReferenceLayout, 900);
  window.addEventListener("pageshow", () => setTimeout(finalizeReferenceLayout, 350));
})();


/* Last-mile inline fixes for late-loading legacy styles */
(() => {
  const applyLastReferenceFix = () => {
    if (!document.body.classList.contains("home")) return;
    const hero = document.querySelector(".elementor-element-d8149df");
    hero?.querySelectorAll("h1,h2,h3,.main-title,.elementor-heading-title").forEach(el => el.style.setProperty("color", "#173E3A", "important"));
    hero?.querySelectorAll("p,.elementor-widget-text-editor").forEach(el => el.style.setProperty("color", "#42635F", "important"));
    const heroDetail = [...(hero?.querySelectorAll("p") || [])].find(el => /VAT Included/i.test(el.textContent));
    if (heroDetail) heroDetail.textContent = "Free UAE Delivery · WhatsApp Styling Support · Secure Checkout";

    const whatsapp = document.querySelector(".elementor-element-92e94c0");
    const whatsappInner = whatsapp?.querySelector(":scope > .e-con-inner");
    if (whatsappInner) {
      whatsappInner.style.setProperty("padding-top", "0", "important");
      whatsappInner.style.setProperty("padding-bottom", "0", "important");
      whatsappInner.style.setProperty("min-height", "0", "important");
    }

    const vatItem = [...document.querySelectorAll(".elementor-element-c1655f1 .rtsb-faq-list-item")].find(item => /prices include VAT/i.test(item.textContent));
    const vatDesc = vatItem?.querySelector(".rtsb-faq-desc p");
    if (vatDesc) vatDesc.textContent = "Any applicable VAT is shown clearly during checkout.";

    let style = document.querySelector("#tjs-last-reference-fix");
    if (!style) {
      style = document.createElement("style");
      style.id = "tjs-last-reference-fix";
      style.textContent = [
        "html body.home .elementor-element-d8149df .main-title.middle{color:#173E3A!important}",
        "html body.home .elementor-element-92e94c0>.e-con-inner{padding-top:0!important;padding-bottom:0!important;min-height:0!important}",
        "html body.home .elementor-element-92e94c0{height:auto!important;min-height:0!important}"
      ].join("");
      document.head.appendChild(style);
    }
  };
  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", () => setTimeout(applyLastReferenceFix, 1500), { once: true });
  else setTimeout(applyLastReferenceFix, 1500);
  window.addEventListener("pageshow", () => setTimeout(applyLastReferenceFix, 500));
})();


/* Reference header reveal and hero contrast */
(() => {
  const applyReferenceHeaderAndHero = () => {
    if (!document.body.classList.contains("home")) return;
    const hero = document.querySelector(".elementor-element-d8149df");
    hero?.querySelectorAll(".top-sub-title,.description").forEach(el => el.style.setProperty("color", "#42635F", "important"));

    const masthead = document.querySelector("#masthead");
    const announcement = document.querySelector(".tjs-announcement");
    if (masthead && announcement) {
      const adminOffset = document.body.classList.contains("admin-bar") ? 32 : 0;
      const setHeaderTop = () => {
        const showAnnouncement = window.scrollY < 34;
        masthead.style.setProperty("top", (adminOffset + 0) + "px", "important");
      };
      if (!masthead.dataset.tjsAnnouncementScroll) {
        masthead.dataset.tjsAnnouncementScroll = "1";
        window.addEventListener("scroll", setHeaderTop, { passive: true });
        window.addEventListener("resize", setHeaderTop, { passive: true });
      }
      setHeaderTop();
    }

    let style = document.querySelector("#tjs-reference-contrast-bar");
    if (!style) {
      style = document.createElement("style");
      style.id = "tjs-reference-contrast-bar";
      style.textContent = [
        "html body.home .elementor-element-d8149df .top-sub-title{color:#8C6228!important}",
        "html body.home .elementor-element-d8149df .description{color:#42635F!important}",
        "html body.home .tjs-announcement{z-index:99998!important}",
        "html body.home .elementor-element-92e94c0{padding-top:40px!important;padding-bottom:40px!important}"
      ].join("");
      document.head.appendChild(style);
    }
  };
  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", () => setTimeout(applyReferenceHeaderAndHero, 1700), { once: true });
  else setTimeout(applyReferenceHeaderAndHero, 1700);
  window.addEventListener("pageshow", () => setTimeout(applyReferenceHeaderAndHero, 550));
})();


/* TJS Find Your Piece — enlarged turquoise image treatment */
(() => {
  const applyFindYourPiecePolish = () => {
    if (!document.body.classList.contains("home")) return;
    let style = document.querySelector("#tjs-find-piece-polish");
    if (!style) {
      style = document.createElement("style");
      style.id = "tjs-find-piece-polish";
      style.textContent = [
        "html body.home .elementor-element-3aa0346>.e-con-inner{max-width:1320px!important;padding-left:28px!important;padding-right:28px!important}",
        "html body.home .elementor-element-3aa0346 .elementor-element-0e5d108.elementor-element .category-wrapper{background:linear-gradient(145deg,#0A8F87 0%,#05645F 58%,#034D49 100%)!important}",
        "html body.home .elementor-element-3aa0346 .elementor-element-0e5d108.elementor-element .rtsb-product-img,html body.home .elementor-element-3aa0346 .elementor-element-0e5d108.elementor-element figure{height:252px!important;position:relative!important;overflow:hidden!important}",
        "html body.home .elementor-element-3aa0346 .elementor-element-0e5d108.elementor-element .rtsb-img-link{display:block!important;height:100%!important;position:relative!important;overflow:hidden!important}",
        "html body.home .elementor-element-3aa0346 .elementor-element-0e5d108.elementor-element .rtsb-img-link:after{content:'';position:absolute;inset:0;z-index:1;pointer-events:none;background:linear-gradient(155deg,rgba(10,143,135,.12) 0%,rgba(5,100,95,.24) 55%,rgba(3,77,73,.68) 100%)!important}",
        "html body.home .elementor-element-3aa0346 .elementor-element-0e5d108.elementor-element img{transform:scale(1.045);transition:transform .45s ease,filter .45s ease!important;filter:saturate(1.04) contrast(1.02)}",
        "html body.home .elementor-element-3aa0346 .elementor-element-0e5d108.elementor-element .category-wrapper:hover img{transform:scale(1.1)}",
        "html body.home .elementor-element-3aa0346 .elementor-element-0e5d108.elementor-element .category-title{z-index:3!important;background:linear-gradient(90deg,rgba(3,77,73,.98),rgba(10,143,135,.96))!important;min-height:56px!important;display:flex!important;align-items:center!important;justify-content:center!important;flex-direction:column!important;gap:2px!important}",
        "@media(max-width:1024px){html body.home .elementor-element-3aa0346 .elementor-element-0e5d108.elementor-element .rtsb-row{grid-template-columns:repeat(3,minmax(0,1fr))!important;gap:16px!important}html body.home .elementor-element-3aa0346 .elementor-element-0e5d108.elementor-element .rtsb-product-img,html body.home .elementor-element-3aa0346 .elementor-element-0e5d108.elementor-element figure{height:260px!important}}",
        "@media(max-width:767px){html body.home .elementor-element-3aa0346>.e-con-inner{padding-left:18px!important;padding-right:18px!important}html body.home .elementor-element-3aa0346 .elementor-element-0e5d108.elementor-element .rtsb-row{grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:12px!important}html body.home .elementor-element-3aa0346 .elementor-element-0e5d108.elementor-element .rtsb-product-img,html body.home .elementor-element-3aa0346 .elementor-element-0e5d108.elementor-element figure{height:220px!important}html body.home .elementor-element-3aa0346 .elementor-element-0e5d108.elementor-element .category-title{min-height:50px!important;padding:10px 7px!important}html body.home .elementor-element-3aa0346 .elementor-element-0e5d108.elementor-element .category-title a{font-size:16px!important}}",
        "@media(max-width:420px){html body.home .elementor-element-3aa0346 .elementor-element-0e5d108.elementor-element .rtsb-product-img,html body.home .elementor-element-3aa0346 .elementor-element-0e5d108.elementor-element figure{height:196px!important}}"
      ].join("");
      document.head.appendChild(style);
    }
  };
  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", applyFindYourPiecePolish, { once: true });
  else applyFindYourPiecePolish();
  window.addEventListener("pageshow", applyFindYourPiecePolish);
})();


/* TJS Find Your Piece — final sizing correction */
(() => {
  const applyFindPieceSizing = () => {
    if (!document.body.classList.contains("home")) return;
    const cardHeight = window.__tjsMaxW(420) ? 196 : window.__tjsMaxW(767) ? 220 : window.__tjsMaxW(1024) ? 260 : 252;
    document.querySelectorAll(".elementor-element-0e5d108 .category-wrapper").forEach(card => {
      card.style.setProperty("height", cardHeight + "px", "important");
      card.style.setProperty("min-height", cardHeight + "px", "important");
    });
    let style = document.querySelector("#tjs-find-piece-sizing");
    if (!style) {
      style = document.createElement("style");
      style.id = "tjs-find-piece-sizing";
      style.textContent = [
        "html body.home div.elementor-element-3aa0346 div.elementor-element-0e5d108.elementor-element .category-wrapper{height:252px!important;min-height:252px!important}",
        "html body.home div.elementor-element-3aa0346 div.elementor-element-0e5d108.elementor-element .category-title{height:78px!important;min-height:78px!important;line-height:1.1!important;padding:10px!important}",
        "@media(max-width:1024px){html body.home div.elementor-element-3aa0346 div.elementor-element-0e5d108.elementor-element .category-wrapper{height:260px!important;min-height:260px!important}}",
        "@media(max-width:767px){html body.home div.elementor-element-3aa0346 div.elementor-element-0e5d108.elementor-element .category-wrapper{height:220px!important;min-height:220px!important}}",
        "@media(max-width:420px){html body.home div.elementor-element-3aa0346 div.elementor-element-0e5d108.elementor-element .category-wrapper{height:196px!important;min-height:196px!important}}"
      ].join("");
      document.head.appendChild(style);
    }
  };
  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", applyFindPieceSizing, { once: true });
  else applyFindPieceSizing();
  window.addEventListener("pageshow", applyFindPieceSizing);
  window.addEventListener("resize", (() => { let band = null; return () => { const b = [420, 767, 1024].map(n => window.matchMedia("(max-width: " + n + "px)").matches ? 1 : 0).join(""); if (b === band) return; band = b; applyFindPieceSizing(); }; })(), { passive: true }); /* 2026-11-17: re-run only when the width band changes; phone URL-bar resizes no longer rewrite the card styles */
})();


/* TJS Find Your Piece — spacing correction */
(() => {
  const applyFindPieceSpacing = () => {
    if (!document.body.classList.contains("home")) return;
    let style = document.querySelector("#tjs-find-piece-spacing");
    if (!style) {
      style = document.createElement("style");
      style.id = "tjs-find-piece-spacing";
      style.textContent = [
        "html body.home div.elementor-element-3aa0346{padding:64px 10px!important}",
        "html body.home div.elementor-element-3aa0346>.e-con-inner{padding:0 28px!important;gap:20px!important}",
        "html body.home div.elementor-element-3aa0346 div.elementor-element-0e5d108.elementor-element{margin:0!important}",
        "html body.home div.elementor-element-3aa0346 div.elementor-element-0e5d108.elementor-element .rtsb-row{margin:0!important;width:100%!important}",
        "html body.home div.elementor-element-3aa0346 div.elementor-element-0e5d108.elementor-element .rtsb-category-grid{margin-bottom:0!important}",
        "@media(max-width:767px){html body.home div.elementor-element-3aa0346{padding:48px 0!important}html body.home div.elementor-element-3aa0346>.e-con-inner{padding:0 18px!important;gap:16px!important}}"
      ].join("");
      document.head.appendChild(style);
    }
  };
  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", applyFindPieceSpacing, { once: true });
  else applyFindPieceSpacing();
  window.addEventListener("pageshow", applyFindPieceSpacing);
})();


/* TJS Find Your Piece — portrait card correction */
(() => {
  const applyFindPiecePortrait = () => {
    if (!document.body.classList.contains("home")) return;
    const vw = window.innerWidth;
    const cardWidth = vw <= 420 ? 132 : vw <= 767 ? 144 : vw <= 1024 ? 180 : 145;
    const cardHeight = vw <= 420 ? 230 : vw <= 767 ? 250 : 300;
    const columns = vw <= 767 ? 2 : vw <= 1024 ? 3 : 5;
    const gap = vw <= 767 ? 16 : 24;
    const scope = document.querySelector(".elementor-element-0e5d108");
    if (!scope) return;
    const categoryItems = [...scope.querySelectorAll(".rtsb-category-grid")];
    const menCategoryCard = categoryItems.find(item => item.querySelector('a[href*="/mens-collection/"]'));
    if (menCategoryCard) menCategoryCard.style.setProperty("display", "none", "important");
    const visibleCategoryItems = categoryItems.filter(item => item !== menCategoryCard);
    visibleCategoryItems.forEach((item, index) => {
      const centerLastMobile = vw <= 767 && index === visibleCategoryItems.length - 1;
      item.style.setProperty("grid-column", centerLastMobile ? "1 / -1" : "auto", "important");
      item.style.setProperty("justify-self", centerLastMobile ? "center" : "auto", "important");
    });
    const row = scope.querySelector(".rtsb-row");
    if (row) {
      row.style.setProperty("grid-template-columns", "repeat(" + columns + ", " + cardWidth + "px)", "important");
      row.style.setProperty("justify-content", "center", "important");
      row.style.setProperty("gap", gap + "px", "important");
      row.style.setProperty("width", "100%", "important");
      row.style.setProperty("margin", "0", "important");
    }
    scope.querySelectorAll(".rtsb-category-grid").forEach(item => {
      item.style.setProperty("width", cardWidth + "px", "important");
      item.style.setProperty("max-width", cardWidth + "px", "important");
      item.style.setProperty("margin", "0", "important");
    });
    scope.querySelectorAll(".category-wrapper").forEach(card => {
      card.style.setProperty("width", cardWidth + "px", "important");
      card.style.setProperty("max-width", cardWidth + "px", "important");
      card.style.setProperty("height", cardHeight + "px", "important");
      card.style.setProperty("min-height", cardHeight + "px", "important");
      card.style.setProperty("aspect-ratio", "auto", "important");
      card.style.setProperty("overflow", "hidden", "important");
    });
    scope.querySelectorAll(".rtsb-product-img, figure").forEach(media => {
      media.style.setProperty("width", "100%", "important");
      media.style.setProperty("height", cardHeight + "px", "important");
    });
    scope.querySelectorAll("img").forEach(image => {
      image.style.setProperty("width", "100%", "important");
      image.style.setProperty("height", "100%", "important");
      image.style.setProperty("object-fit", "cover", "important");
      image.style.setProperty("object-position", "center", "important");
    });
  };
  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", applyFindPiecePortrait, { once: true });
  else applyFindPiecePortrait();
  window.addEventListener("pageshow", applyFindPiecePortrait);
  window.addEventListener("resize", (() => { let band = null; return () => { const b = [420, 767, 1024].map(n => window.matchMedia("(max-width: " + n + "px)").matches ? 1 : 0).join(""); if (b === band) return; band = b; applyFindPiecePortrait(); }; })(), { passive: true }); /* 2026-11-17: re-run only when the width band changes; phone URL-bar resizes no longer rewrite the card styles */
})();

/* TJS responsive floating-utility alignment */
(() => {
  if (document.documentElement.classList.contains("wp-admin")) return;

  const important = (element, property, value) => {
    if (element) element.style.setProperty(property, value, "important");
  };

  const alignUtilities = () => {
    const accessibility = document.getElementById("ea11y-root")
      ?.shadowRoot?.querySelector(".ea11y-widget-open-button, .ea11y-widget-button");
    const cookieRoot = document.getElementById("cookiez-banner")?.shadowRoot;
    const cookieWrapper = cookieRoot?.querySelector(".cc-reopen-wrapper");
    const cookieButton = cookieRoot?.querySelector(".cc-btn--reopen-icon");

    important(accessibility, "width", "44px");
    important(accessibility, "height", "44px");
    important(accessibility, "right", "16px");
    important(accessibility, "left", "auto");
    important(accessibility, "bottom", "16px");
    important(accessibility, "background-color", "#043B35");
    important(accessibility, "color", "#FFF9F0");
    important(accessibility, "box-shadow", "0 4px 14px rgba(7,61,54,.24)");

    important(cookieWrapper, "width", "44px");
    important(cookieWrapper, "height", "44px");
    important(cookieWrapper, "right", "128px");
    important(cookieWrapper, "left", "auto");
    important(cookieWrapper, "bottom", "16px");

    important(cookieButton, "width", "44px");
    important(cookieButton, "height", "44px");
    important(cookieButton, "background-color", "#043B35");
    important(cookieButton, "color", "#FFF9F0");
    important(cookieButton, "box-shadow", "0 4px 14px rgba(7,61,54,.24)");
  };

  [0, 400, 1000, 2000, 4000].forEach((delay) => window.setTimeout(alignUtilities, delay));
  let utilityPasses = 0;
  const utilityTimer = window.setInterval(() => {
    alignUtilities();
    utilityPasses += 1;
    if (utilityPasses >= 30) window.clearInterval(utilityTimer);
  }, 500);
  window.addEventListener("resize", alignUtilities, { passive: true });
})();
/* TJS responsive breakpoint motion and currency consistency */
(() => {
  if (document.documentElement.classList.contains("wp-admin")) return;
  const root = document.documentElement;
  const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
  const style = document.createElement("style");
  style.id = "tjs-responsive-motion-currency";
  style.textContent = "\n#wcuCurrencySwitcherSimpleClassic {\n  display: inline-flex !important;\n  align-items: center !important;\n  min-height: 42px !important;\n  padding: 3px !important;\n  border: 1px solid rgba(8,126,122,.24) !important;\n  border-radius: 10px !important;\n  background: #FFFDF8 !important;\n  box-shadow: 0 5px 16px rgba(3,77,73,.08) !important;\n  overflow: hidden !important;\n  transition: border-color .22s ease, box-shadow .22s ease, transform .22s ease !important;\n}\n#wcuCurrencySwitcherSimpleClassic ul {\n  display: flex !important;\n  align-items: center !important;\n  gap: 0 !important;\n  margin: 0 !important;\n  padding: 0 !important;\n  background: transparent !important;\n}\n#wcuCurrencySwitcherSimpleClassic li {\n  display: flex !important;\n  align-items: center !important;\n  justify-content: center !important;\n  min-width: 42px !important;\n  height: 36px !important;\n  margin: 0 !important;\n  padding: 0 8px !important;\n  border: 0 !important;\n  border-radius: 7px !important;\n  background: #FFF9F0 !important;\n  color: #043B35 !important;\n  font-family: Manrope, Arial, sans-serif !important;\n  font-size: 12px !important;\n  font-weight: 700 !important;\n  line-height: 1 !important;\n  letter-spacing: .02em !important;\n  cursor: pointer !important;\n  transition: background-color .22s ease, color .22s ease, transform .22s ease !important;\n}\n#wcuCurrencySwitcherSimpleClassic li.wcuCurrent {\n  background: #087E7A !important;\n  color: #FFF9F0 !important;\n  box-shadow: inset 0 0 0 1px rgba(255,255,255,.14) !important;\n}\n@media (hover:hover) {\n  #wcuCurrencySwitcherSimpleClassic:hover {\n    border-color: rgba(8,126,122,.42) !important;\n    box-shadow: 0 8px 22px rgba(3,77,73,.12) !important;\n  }\n  #wcuCurrencySwitcherSimpleClassic li:not(.wcuCurrent):hover {\n    background: #EAF8F6 !important;\n    color: #034D49 !important;\n  }\n}\n.woocommerce-Price-amount.amount {\n  white-space: nowrap !important;\n  font-variant-numeric: tabular-nums !important;\n}\n@keyframes tjsViewportSettle {\n  0% { opacity: .72; transform: translateY(12px) scale(.992); }\n  100% { opacity: 1; transform: none; }\n}\nhtml.tjs-breakpoint-animate #masthead,\nhtml.tjs-breakpoint-animate .site-content,\nhtml.tjs-breakpoint-animate .elementor-location-footer,\nhtml.tjs-breakpoint-animate .woocommerce-cart-form,\nhtml.tjs-breakpoint-animate .woocommerce-checkout,\nhtml.tjs-breakpoint-animate .woocommerce-account {\n  animation: tjsViewportSettle .46s cubic-bezier(.2,.72,.22,1) both !important;\n}\nhtml[data-tjs-viewport=\"tablet\"] .rtsb-products-container .rtsb-row,\nhtml[data-tjs-viewport=\"mobile\"] .rtsb-products-container .rtsb-row,\nhtml[data-tjs-viewport=\"tablet\"] .rtsb-categories-container .rtsb-row,\nhtml[data-tjs-viewport=\"mobile\"] .rtsb-categories-container .rtsb-row {\n  transition: gap .3s ease, padding .3s ease !important;\n}\n@media (max-width:767px) {\n  #wcuCurrencySwitcherSimpleClassic {\n    min-height: 40px !important;\n    padding: 3px !important;\n    border-radius: 9px !important;\n  }\n  #wcuCurrencySwitcherSimpleClassic li {\n    min-width: 36px !important;\n    height: 34px !important;\n    padding: 0 6px !important;\n    border-radius: 6px !important;\n    font-size: 11px !important;\n  }\n}\n@media (prefers-reduced-motion:reduce) {\n  html.tjs-breakpoint-animate #masthead,\n  html.tjs-breakpoint-animate .site-content,\n  html.tjs-breakpoint-animate .elementor-location-footer,\n  html.tjs-breakpoint-animate .woocommerce-cart-form,\n  html.tjs-breakpoint-animate .woocommerce-checkout,\n  html.tjs-breakpoint-animate .woocommerce-account,\n  #wcuCurrencySwitcherSimpleClassic,\n  #wcuCurrencySwitcherSimpleClassic li {\n    animation: none !important;\n    transition: none !important;\n    transform: none !important;\n  }\n}";
  if (!document.getElementById(style.id)) document.head.appendChild(style);

  const viewportTier = () => {
    if (window.__tjsMaxW(767)) return "mobile";
    if (window.__tjsMaxW(1024)) return "tablet";
    return "desktop";
  };

  let currentTier = viewportTier();
  let animationTimer;
  let resizeTimer;
  root.dataset.tjsViewport = currentTier;

  const replayBreakpointMotion = () => {
    if (reducedMotion.matches) return;
    root.classList.remove("tjs-breakpoint-animate");
    void root.offsetWidth;
    root.classList.add("tjs-breakpoint-animate");
    window.clearTimeout(animationTimer);
    animationTimer = window.setTimeout(() => root.classList.remove("tjs-breakpoint-animate"), 620);
  };

  if (currentTier !== "desktop") window.setTimeout(replayBreakpointMotion, 90);

  window.addEventListener("resize", () => {
    window.clearTimeout(resizeTimer);
    resizeTimer = window.setTimeout(() => {
      const nextTier = viewportTier();
      if (nextTier === currentTier) return;
      currentTier = nextTier;
      root.dataset.tjsViewport = currentTier;
      replayBreakpointMotion();
    }, 120);
  }, { passive: true });

  const enhanceCurrencySwitcher = () => {
    const switcher = document.getElementById("wcuCurrencySwitcherSimpleClassic");
    if (!switcher) return false;
    switcher.setAttribute("role", "group");
    switcher.setAttribute("aria-label", "Select display currency");
    switcher.querySelectorAll("li").forEach((option) => {
      option.setAttribute("role", "button");
      option.setAttribute("tabindex", "0");
      option.setAttribute("aria-label", "Display prices in " + option.textContent.trim());
      option.setAttribute("aria-pressed", option.classList.contains("wcuCurrent") ? "true" : "false");
      if (!option.dataset.tjsCurrencyKeyboard) {
        option.dataset.tjsCurrencyKeyboard = "true";
        option.addEventListener("keydown", (event) => {
          if (event.key !== "Enter" && event.key !== " ") return;
          event.preventDefault();
          option.click();
        });
      }
    });
    return true;
  };

  [0, 300, 900, 1800].forEach((delay) => window.setTimeout(enhanceCurrencySwitcher, delay));
})();

/* TJS accessibility fixed-position host correction */
(() => {
  if (document.documentElement.classList.contains("wp-admin")) return;
  const fixAccessibilityHost = () => {
    const root = document.getElementById("ea11y-root");
    if (!root) return false;
    root.style.setProperty("transform", "none", "important");
    root.style.setProperty("scale", "none", "important");
    return true;
  };
  [0, 300, 900, 1800, 3500].forEach((delay) => window.setTimeout(fixAccessibilityHost, delay));
  window.addEventListener("resize", fixAccessibilityHost, { passive: true });
})();

/* TJS mini-cart currency symbol synchronization */
(() => {
  if (document.documentElement.classList.contains("wp-admin")) return;

  const selectedCurrency = () => {
    const active = document.querySelector("#wcuCurrencySwitcherSimpleClassic li.wcuCurrent");
    const code = active?.textContent?.trim()?.toUpperCase();
    return code === "AED" ? "AED" : code === "USD" ? "USD" : "";
  };

  const syncMiniCartCurrency = () => {
    const currency = selectedCurrency();
    if (!currency) return false;

    const label = currency === "AED" ? "AED" : "$";
    const symbols = document.querySelectorAll(
      ".rtsb-minicart-drawer .woocommerce-Price-currencySymbol, " +
      ".woocommerce-mini-cart .woocommerce-Price-currencySymbol, " +
      ".mini-cart-bottom .woocommerce-Price-currencySymbol"
    );

    symbols.forEach((symbol) => {
      if (symbol.textContent.trim() !== label) symbol.textContent = label;
      symbol.setAttribute("dir", "ltr");
      symbol.style.setProperty("font-size", "inherit", "important");
    });

    return symbols.length > 0;
  };

  const connectMiniCartObserver = () => {
    const drawer = document.querySelector(".rtsb-minicart-drawer");
    if (!drawer || drawer.dataset.tjsCurrencyObserved) return;
    drawer.dataset.tjsCurrencyObserved = "true";
    const observer = new MutationObserver(syncMiniCartCurrency);
    observer.observe(drawer, { childList: true, subtree: true, characterData: true });
  };

  const refreshCurrencySurfaces = () => {
    syncMiniCartCurrency();
    connectMiniCartObserver();
  };

  [0, 250, 700, 1400, 2800].forEach((delay) => {
    window.setTimeout(refreshCurrencySurfaces, delay);
  });

  document.addEventListener("click", (event) => {
    if (!event.target.closest("#wcuCurrencySwitcherSimpleClassic li")) return;
    [80, 300, 800].forEach((delay) => window.setTimeout(refreshCurrencySurfaces, delay));
  });

  if (window.jQuery) {
    window.jQuery(document.body).on(
      "wc_fragments_loaded wc_fragments_refreshed added_to_cart removed_from_cart updated_wc_div",
      refreshCurrencySurfaces
    );
  }
})();

/* TJS site-wide visual polish helpers — 2026-09 */
(() => {
  if (document.documentElement.classList.contains("wp-admin")) return;

  const installUtilityDock = () => {
    if (!document.body || document.querySelector(".tjs-utility-dock-backdrop")) return; /* 2026-11-13: may run before <body> exists on a slow (cold-cache) load */
    const dock = document.createElement("div");
    dock.className = "tjs-utility-dock-backdrop";
    dock.setAttribute("aria-hidden", "true");
    document.body.appendChild(dock);
  };

  const addPriceOnRequestLabels = () => {
    const cards = document.querySelectorAll(
      ".rtsb-products-container .rtsb-product, " +
      ".woocommerce ul.products li.product"
    );

    cards.forEach((card) => {
      if (card.querySelector(".tjs-price-on-request")) return;
      const priceSurface = card.querySelector(".product-price, .price");
      if (priceSurface && priceSurface.textContent.trim()) return;
      if (!card.querySelector(".product-title, .woocommerce-loop-product__title")) return;

      const content = card.querySelector(".rtsb-product-content") || card;
      const label = document.createElement("div");
      label.className = "tjs-price-on-request";
      label.textContent = "Price on request";
      label.setAttribute("aria-label", "Price available on request");
      content.appendChild(label);
    });

    document.querySelectorAll("body.single-product .summary").forEach((summary) => {
      if (summary.querySelector(".price, .tjs-price-on-request")) return;
      const title = summary.querySelector(".product_title");
      if (!title) return;

      const label = document.createElement("p");
      label.className = "tjs-price-on-request";
      label.textContent = "Price on request";
      label.setAttribute("aria-label", "Price available on request");
      title.insertAdjacentElement("afterend", label);
    });
  };

  const refreshPolish = () => {
    installUtilityDock();
    addPriceOnRequestLabels();
  };

  [0, 250, 700, 1400, 2800].forEach((delay) => {
    window.setTimeout(refreshPolish, delay);
  });

  if (window.jQuery) {
    window.jQuery(document).on(
      "updated_wc_div wc_fragments_refreshed added_to_cart removed_from_cart",
      refreshPolish
    ); /* 2026-11-13: bind to document; document.body can be null this early */
  }
})();

/* TJS currency identity and transition system — 2026-09 */
(() => {
  const validCurrencies = new Set(["AED", "USD"]);
  let refreshQueued = false;

  const readCurrency = () => {
    const queryCurrency = new URLSearchParams(window.location.search)
      .get("currency")
      ?.trim()
      .toUpperCase();

    if (validCurrencies.has(queryCurrency)) {
      return queryCurrency;
    }

    const currentOption = document.querySelector(
      "#wcuCurrencySwitcherSimpleClassic li.wcuCurrent, #wcuCurrencySwitcherSimpleClassic li[aria-pressed='true']"
    );
    const optionText = currentOption?.textContent?.trim().toUpperCase();

    if (validCurrencies.has(optionText)) {
      return optionText;
    }

    const firstSymbol = document.querySelector(".woocommerce-Price-currencySymbol")
      ?.textContent
      ?.trim();

    if (firstSymbol === "$" || firstSymbol === "USD") {
      return "USD";
    }

    return "AED";
  };

  const normalizeSymbols = (currency) => {
    const label = currency === "USD" ? "$" : "AED";

    document.querySelectorAll(".woocommerce-Price-currencySymbol").forEach((symbol) => {
      if (symbol.textContent.trim() !== label) {
        symbol.textContent = label;
      }
      symbol.setAttribute("aria-hidden", "true");
    });

    document.querySelectorAll(".woocommerce-Price-amount.amount").forEach((amount) => {
      amount.dataset.currency = currency;
    });

    document.querySelectorAll(".price .screen-reader-text").forEach((labelElement) => {
      const normalizedLabel = labelElement.textContent.replace(
        /د\.?\s*إ\.?|AED|USD|\$/giu,
        () => label
      );

      if (labelElement.textContent !== normalizedLabel) {
        labelElement.textContent = normalizedLabel;
      }
    });
  };

  const updateSwitcherState = (currency) => {
    const switcher = document.querySelector("#wcuCurrencySwitcherSimpleClassic");
    if (!switcher) return;

    switcher.setAttribute("role", "group");
    switcher.setAttribute("aria-label", "Select currency");

    switcher.querySelectorAll("li").forEach((option) => {
      const optionCurrency = option.textContent.trim().toUpperCase();
      if (!validCurrencies.has(optionCurrency)) return;

      const isCurrent = optionCurrency === currency;
      option.setAttribute("role", "button");
      option.setAttribute("aria-pressed", String(isCurrent));
      option.setAttribute(
        "aria-label",
        isCurrent
          ? optionCurrency + " selected"
          : "Display prices in " + optionCurrency
      );
    });
  };

  const applyCurrencyIdentity = () => {
    const currency = readCurrency();
    document.body.classList.toggle("tjs-currency-aed", currency === "AED");
    document.body.classList.toggle("tjs-currency-usd", currency === "USD");
    document.body.dataset.tjsCurrency = currency;

    normalizeSymbols(currency);
    updateSwitcherState(currency);

    window.requestAnimationFrame(() => {
      document.body.classList.remove("tjs-currency-changing");
      document.body.classList.add("tjs-currency-ready");
    });
  };

  const scheduleRefresh = () => {
    if (refreshQueued) return;
    refreshQueued = true;

    window.requestAnimationFrame(() => {
      refreshQueued = false;
      applyCurrencyIdentity();
    });
  };

  document.addEventListener(
    "click",
    (event) => {
      const option = event.target.closest("#wcuCurrencySwitcherSimpleClassic li");
      if (!option) return;

      const requestedCurrency = option.textContent.trim().toUpperCase();
      if (!validCurrencies.has(requestedCurrency)) return;

      document.body.classList.remove("tjs-currency-ready");
      document.body.classList.add("tjs-currency-changing");
      option.setAttribute("aria-pressed", "true");

      window.setTimeout(scheduleRefresh, 1200);
    },
    true
  );

  [0, 120, 350, 800, 1600, 3000].forEach((delay) => {
    window.setTimeout(scheduleRefresh, delay);
  });

  const watchSwitcher = () => {
    const switcher = document.querySelector("#wcuCurrencySwitcherSimpleClassic");
    if (!switcher) return;

    const observer = new MutationObserver(scheduleRefresh);
    observer.observe(switcher, {
      subtree: true,
      childList: true,
      attributes: true,
      attributeFilter: ["class"]
    });
  };

  window.setTimeout(watchSwitcher, 250);
  window.addEventListener("popstate", scheduleRefresh);

  if (window.jQuery) {
    window.jQuery(document).on( /* 2026-11-25: bind to document; document.body is null this early */
      "updated_cart_totals updated_wc_div updated_checkout wc_fragments_loaded wc_fragments_refreshed added_to_cart removed_from_cart",
      scheduleRefresh
    );
  }
})();

/* TJS duplicate style cleanup — 2026-09 */
(() => {
  const duplicateStyleIds = [
    "tjs-homepage-final-pass",
    "tjs-mobile-brand-fix",
    "tjs-mobile-grid-final"
  ];

  const removeExactStyleDuplicates = () => {
    duplicateStyleIds.forEach((id) => {
      const styles = [...document.querySelectorAll("style#" + id)];
      if (styles.length < 2) return;

      const keep = styles[styles.length - 1];
      styles.slice(0, -1).forEach((style) => {
        if (style.textContent === keep.textContent) {
          style.remove();
        }
      });
    });
  };

  [0, 150, 450, 1000, 2200, 4000].forEach((delay) => {
    window.setTimeout(removeExactStyleDuplicates, delay);
  });

  if (document.head && "MutationObserver" in window) {
    const observer = new MutationObserver(removeExactStyleDuplicates);
    observer.observe(document.head, { childList: true });
    window.setTimeout(() => observer.disconnect(), 5000);
  }
})();

/* TJS storefront consolidation and copy cleanup — 2026-09 */
(() => {
  let consolidatingStyles = false;

  const consolidateStyleGroup = (id) => {
    const styles = [...document.querySelectorAll("style#" + id)];
    if (styles.length < 2 || consolidatingStyles) return;

    consolidatingStyles = true;
    const combined = document.createElement("style");
    combined.id = id;
    combined.dataset.tjsConsolidated = "true";
    combined.textContent = styles
      .map((style, index) => {
        const css = style.textContent || "";
        return index === 0 ? css : css.replace(/@import\s+[^;]+;/gi, "");
      })
      .join("\n");

    styles[0].before(combined);
    styles.forEach((style) => style.remove());
    consolidatingStyles = false;
  };

  const cleanStorefrontCopy = () => {
    consolidateStyleGroup("tjs-homepage-final-pass");

    const paymentHeading = document.querySelector(
      ".elementor-element-060d442 .elementor-heading-title"
    );
    if (paymentHeading) {
      paymentHeading.textContent = "Accepted payment methods";
    }

    const footer = document.querySelector("footer");
    if (footer) {
      const walker = document.createTreeWalker(
        footer,
        NodeFilter.SHOW_TEXT
      );
      let node;
      while ((node = walker.nextNode())) {
        if (node.nodeValue.includes("(+971) 50-651-3677")) {
          node.nodeValue = node.nodeValue.replace(
            "(+971) 50-651-3677",
            "+971 50 651 3677"
          );
        }
      }
    }
  };

  [0, 180, 500, 1100, 2400, 4200].forEach((delay) => {
    window.setTimeout(cleanStorefrontCopy, delay);
  });

  if (window.jQuery) {
    window.jQuery(document.body).on(
      "updated_wc_div updated_checkout wc_fragments_refreshed",
      cleanStorefrontCopy
    );
  }
})();


/* TJS visual QA fixes — 2026-09-03 */
(() => {
  if (window.__tjsVisualQa20260903 || document.documentElement.classList.contains("wp-admin")) return;
  window.__tjsVisualQa20260903 = true;

  const placeholderLogo = "https://thejewelsstore.com/wp-content/uploads/2026/09/the-jewels-store-logo-primary-600x200.png";

  const amountValue = (element) => {
    if (!element) return NaN;
    const normalized = element.textContent
      .replace(/[^0-9,.-]/g, "")
      .replace(/,/g, "");
    return Number.parseFloat(normalized);
  };

  const fixPlaceholderImages = () => {
    document.querySelectorAll(
      'img[src*="/plugins/shopbuilder/assets/images/demo.png"],' +
      'img[src*="/uploads/woocommerce-placeholder"],' +
      'img[alt="Default Image"]'
    ).forEach((image) => {
      image.src = placeholderLogo;
      image.removeAttribute("srcset");
      image.removeAttribute("sizes");
      image.alt = "The Jewels Store — image coming soon";
      image.classList.add("tjs-placeholder-image");
      image.loading = "lazy";
      image.decoding = "async";
    });
  };


  const refreshVisualQa = () => {
    fixPlaceholderImages();
  };

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", refreshVisualQa, { once: true });
  } else {
    refreshVisualQa();
  }

  [250, 800, 1800, 3500].forEach((delay) => window.setTimeout(refreshVisualQa, delay));

  if (window.jQuery) {
    window.jQuery(document.body).on(
      "updated_wc_div updated_checkout wc_fragments_loaded wc_fragments_refreshed added_to_cart removed_from_cart",
      refreshVisualQa
    );
  }
})();


/* TJS placeholder class normalization — 2026-09-03 */
(() => {
  if (window.__tjsPlaceholderClassFix || document.documentElement.classList.contains("wp-admin")) return;
  window.__tjsPlaceholderClassFix = true;
  const normalizePlaceholders = () => {
    document.querySelectorAll("img.tjs-placeholder-image").forEach((image) => {
      image.classList.remove("default-img");
      image.classList.add("img-responsive", "rtsb-product-image", "wp-post-image");
      image.width = 720;
      image.height = 800;
      image.loading = "eager";
    });
  };
  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", normalizePlaceholders, { once: true });
  } else {
    normalizePlaceholders();
  }
  [250, 800, 1800, 3500].forEach((delay) => window.setTimeout(normalizePlaceholders, delay));
})();


/* TJS contact page enhancement — 2026-09-03 */
(() => {
  if (window.__tjsContactQa20260903 || document.documentElement.classList.contains("wp-admin")) return;
  window.__tjsContactQa20260903 = true;


  const improveContactPage = () => {
    const messagePanel = document.querySelector(".elementor-element-875e0d1");
    if (messagePanel && !messagePanel.querySelector(".tjs-contact-actions")) {
      const actions = document.createElement("div");
      actions.className = "tjs-contact-actions";
      actions.innerHTML =
        '<p>Tell us what you are looking for and our jewellery team will help you personally.</p>' +
        '<div><a class="tjs-contact-primary" href="https://wa.me/971506513677" target="_blank" rel="noopener">Chat on WhatsApp</a>' +
        '<a class="tjs-contact-secondary" href="tel:+971506513677">Call +971 50 651 3677</a></div>';
      messagePanel.appendChild(actions);
    }


    if (!document.getElementById("tjs-contact-qa-styles")) {
      const style = document.createElement("style");
      style.id = "tjs-contact-qa-styles";
      style.textContent =
        ".tjs-contact-actions{margin-top:30px;padding:30px;border:1px solid rgba(184,135,60,.25);border-radius:18px;background:linear-gradient(145deg,#FFF9F0,#F7EFE3);box-shadow:0 14px 34px rgba(4,59,53,.08)}" +
        ".tjs-contact-actions p{max-width:520px;margin:0 0 22px;color:#42635F;font:400 15px/1.7 Manrope,sans-serif}" +
        ".tjs-contact-actions>div{display:flex;flex-wrap:wrap;gap:12px}" +
        ".tjs-contact-actions a{display:inline-flex;align-items:center;justify-content:center;min-height:48px;padding:12px 22px;border-radius:999px;font:700 12px/1.3 Manrope,sans-serif;letter-spacing:.04em;text-decoration:none!important;text-transform:uppercase;transition:transform .2s ease,box-shadow .2s ease}" +
        ".tjs-contact-primary{background:#087E7A;color:#fff!important;box-shadow:0 10px 22px rgba(8,126,122,.18)}" +
        ".tjs-contact-secondary{border:1px solid rgba(8,126,122,.35);background:#fff;color:#075047!important}" +
        ".tjs-contact-actions a:hover{transform:translateY(-2px)}" +
        "@media(max-width:767px){.tjs-contact-actions{padding:22px}.tjs-contact-actions a{width:100%}}";
      document.head.appendChild(style);
    }
  };

  const refreshContactQa = () => {
    improveContactPage();
  };

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", refreshContactQa, { once: true });
  } else {
    refreshContactQa();
  }
  [350, 1000, 2200].forEach((delay) => window.setTimeout(refreshContactQa, delay));
})();


/* TJS price-filter currency normalization — 2026-09-05 */
(() => {
  let queued = false;

  const activeCurrency = () => {
    if (document.body.classList.contains('tjs-currency-usd')) return 'USD';
    if (document.body.classList.contains('tjs-currency-aed')) return 'AED';
    const current = document.querySelector('#wcuCurrencySwitcherSimpleClassic li.wcuCurrent');
    return current && current.textContent.trim().toUpperCase() === 'USD' ? 'USD' : 'AED';
  };

  const stripExistingPrefix = (text, symbol) => {
    let value = String(text || '').trim();
    const sourceSymbol = String(symbol || '').trim();
    if (sourceSymbol && value.startsWith(sourceSymbol)) {
      value = value.slice(sourceSymbol.length).trim();
    } else {
      value = value.replace(/^(?:AED|USD|\$)\s*/i, '').trim();
    }
    return value;
  };

  const normalizePriceFilters = () => {
    const currency = activeCurrency();
    const label = currency === 'USD' ? '$' : 'AED ';

    document.querySelectorAll('.price-result').forEach((result) => {
      const sourceSymbol = result.dataset.symbol || '';
      result.querySelectorAll('.from, .to').forEach((amount) => {
        const value = stripExistingPrefix(amount.textContent, sourceSymbol);
        const next = label + value;
        if (amount.textContent !== next) amount.textContent = next;
      });
      result.dataset.symbol = currency === 'USD' ? '$' : 'AED';
      result.dataset.position = 'left';
      result.setAttribute('dir', 'ltr');
      result.setAttribute('aria-label', result.textContent.replace(/\s+/g, ' ').trim());
    });
  };

  const schedule = () => {
    if (queued) return;
    queued = true;
    window.requestAnimationFrame(() => {
      queued = false;
      normalizePriceFilters();
    });
  };

  [0, 120, 400, 900, 1800, 3200].forEach((delay) => window.setTimeout(schedule, delay));

  document.addEventListener('click', (event) => {
    if (event.target.closest('#wcuCurrencySwitcherSimpleClassic li')) {
      [80, 350, 900, 1600].forEach((delay) => window.setTimeout(schedule, delay));
    }
  }, true);

  window.addEventListener('load', schedule);

  if (window.jQuery) {
    window.jQuery(document.body).on(
      'updated_wc_div updated_checkout wc_fragments_loaded wc_fragments_refreshed',
      schedule
    );
  }

  const observer = new MutationObserver((mutations) => {
    if (mutations.some((mutation) =>
      mutation.target.nodeType === 1 &&
      (mutation.target.matches?.('.price-result, .price-result *') || mutation.target.querySelector?.('.price-result'))
    )) schedule();
  });
  const observeBody = () => {
    if (!document.body) return false;
    observer.observe(document.body, { childList: true, subtree: true });
    return true;
  };
  if (!observeBody()) document.addEventListener('DOMContentLoaded', observeBody, { once: true });
})();


/* TJS storefront functionality fixes — 2026-09-05 */
(() => {
  if (window.__tjsFunctionalityFixes) return;
  window.__tjsFunctionalityFixes = true;

  const normalizedText = (value) => String(value || '').replace(/\s+/g, ' ').trim().toUpperCase();

  /* 2026-11-13: only write an href when it differs. Writing it every run counted as a page change, re-triggered this
     script's observer and looped about 60 times a second on every page, forcing constant style recalculation. */
  const setHref = (link, path) => {
    if (link.getAttribute('href') !== path && link.href !== new URL(path, window.location.origin).href) link.href = path;
  };
  const repairLinks = () => {
    document.querySelectorAll('a').forEach((link) => {
      const text = normalizedText(link.textContent);
      if (link.closest('footer') && text === 'SETS') {
        setHref(link, '/product-category/combos/');
      }
      if (document.body.classList.contains('home')) {
        if (text === 'SHOP WOMEN') setHref(link, '/product-category/womens-collection/');
        if (text === 'VIEW ALL →' || text === 'VIEW ALL') setHref(link, '/shop/');
        if (text === 'SHOP ALL →' || text === 'SHOP ALL') setHref(link, '/shop/');
      }
    });
  };

  const cleanFooter = () => {
    const copyright = document.querySelector('footer [data-id="48979ca"] p');
    if (copyright && normalizedText(copyright.textContent) !== '© 2026 RAYD TRADING L.L.C · DUBAI TRADE LICENCE NO. 659500. ALL RIGHTS RESERVED.') {
      copyright.textContent = '© 2026 RAYD TRADING L.L.C · Dubai trade licence no. 659500. All rights reserved.';
    }
  };

  const contactForUnpriced = () => {
    document.querySelectorAll('.rtsb-product.product, li.product').forEach((card) => {
      const price = card.querySelector('p.price');
      if (!price || price.dataset.tjsContactPrice === 'true') return;
      const digits = (price.textContent || '').replace(/[^0-9.]/g, '');
      if (digits !== '0.00' && digits !== '0') return;
      const productLink = card.querySelector('a[href*="/product/"]');
      const title = card.querySelector('.rtsb-product-title, h2, h3')?.textContent?.trim() || 'this design';
      const message = encodeURIComponent('Hello, I would like to ask about ' + title + '.');
      price.dataset.tjsContactPrice = 'true';
      price.classList.add('tjs-contact-price');
      price.innerHTML = '<a href="https://wa.me/971506513677?text=' + message + '" target="_blank" rel="noopener">Contact for design</a>';
      if (productLink) price.dataset.productUrl = productLink.href;
    });
  };

  const normalizeCatalogCurrency = () => {
    const current = document.querySelector('#wcuCurrencySwitcherSimpleClassic li.wcuCurrent');
    const currency = current && current.textContent.trim().toUpperCase() === 'USD' ? 'USD' : 'AED';
    const label = currency === 'USD' ? '$' : 'AED';
    document.querySelectorAll('.rtsb-product.product .woocommerce-Price-currencySymbol').forEach((symbol) => {
      if (symbol.textContent.trim() !== label) symbol.textContent = label;
      if (symbol.getAttribute('translate') !== 'no') symbol.setAttribute('translate', 'no');
    });
  };


  const ensureStyle = () => {
    if (document.getElementById('tjs-functionality-fixes')) return;
    const style = document.createElement('style');
    style.id = 'tjs-functionality-fixes';
    style.textContent = 'footer [data-id="48979ca"] p::before{content:none!important}.tjs-contact-price a{color:#087e7a!important;font-weight:700;letter-spacing:.04em;text-transform:uppercase;text-decoration:none}.tjs-contact-price a:hover{color:#075047!important;text-decoration:underline}.rtsb-sale-filter{display:none!important}';
    document.head.appendChild(style);
  };

  let queued = false;
  const run = () => {
    queued = false;
    ensureStyle();
    repairLinks();
    cleanFooter();
    normalizeCatalogCurrency();
    contactForUnpriced();
  };
  const schedule = () => {
    if (queued) return;
    queued = true;
    window.requestAnimationFrame(run);
  };

  const ready = () => {
    run();
    const observer = new MutationObserver(schedule);
    observer.observe(document.body, { childList: true, subtree: true, attributes: true, attributeFilter: ['href'] });
  };

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', ready, { once: true });
  else ready();
  [250, 800, 1800, 3500].forEach((delay) => window.setTimeout(schedule, delay));
})();
	/* Give every product image link its real jewellery name. */(()=>{let queued=false;const fix=()=>{queued=false;document.querySelectorAll('a.rtsb-img-link[aria-label^="Image link for Product:"]').forEach(link=>{const card=link.closest('.rtsb-product,li.product,.product');const heading=card?card.querySelector('.rtsb-product-title a,h2 a,h3 a'):null;const title=heading?.textContent?.trim()||link.querySelector('img')?.alt?.trim();if(title)link.setAttribute('aria-label','View '+title);});};const schedule=()=>{if(!queued){queued=true;requestAnimationFrame(fix);}};if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',schedule,{once:true});else schedule();new MutationObserver(schedule).observe(document.documentElement,{childList:true,subtree:true});})();
