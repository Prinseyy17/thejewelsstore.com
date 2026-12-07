// HTML rewrites that simulate the two proposed changes (used only in test browsers).
export const GALLERY = u => /^\/(shop\/|product\/|product-category\/|product-tag\/|wishlist\/)|[?&]post_type=product/.test(u);
export const LOADER = `<script id="tjs-delay-loader">(function(){var done=false,ev=['pointerdown','keydown','touchstart'];function go(){if(done)return;done=true;ev.forEach(function(e){removeEventListener(e,go,true)});var s=[].slice.call(document.querySelectorAll('script[data-tjs-delay-src]'));(function next(i){if(i>=s.length)return;var o=s[i],n=document.createElement('script');n.id=o.id;n.src=o.getAttribute('data-tjs-delay-src');if(o.getAttribute('referrerpolicy'))n.setAttribute('referrerpolicy',o.getAttribute('referrerpolicy'));n.async=false;n.onload=n.onerror=function(){next(i+1)};o.parentNode.replaceChild(n,o)})(0)}ev.forEach(function(e){addEventListener(e,go,true)});function idle(){('requestIdleCallback' in window)?requestIdleCallback(go,{timeout:2500}):setTimeout(go,1)}if(document.readyState==='complete')setTimeout(idle,1500);else addEventListener('load',function(){setTimeout(idle,1500)})})();</script>`;
export function lean5(h, u) {
  if (GALLERY(u)) return h;
  return h.replace(/<link[^>]+id='(rtwpvg|dashicons|swiper)-css'[^>]*>\n?/g, '').replace(/<script[^>]+id="(rtwpvg|swiper)-js"[^>]*><\/script>\n?/g, '');
}
export function allyDelay(h) {
  let o = h.replace(/<script defer id="(ea11y-widget-js|ea11y-remediation-module-chunk-lib-postcss-js|remediation-module-js)" src=/g, '<script type="text/plain" data-tjs-delay="1" id="$1" data-tjs-delay-src=');
  o = o.replace(/(<link rel='stylesheet' id='ea11y-widget-fonts-css' href='[^']+') media='all' \/>/, `$1 media='print' onload="this.media='all'" />`);
  return o.replace('</body>', LOADER + '\n</body>');
}
// Step 6 test: preload the first product-gallery photo (same srcset/sizes as the <img>, so no second download).
export function preloadMain(h) {
  const m = h.match(/<img[^>]*class="wp-post-image rtwpvg-post-image[^>]*>/); if (!m) return h;
  const a = n => (m[0].match(new RegExp(' ' + n + '="([^"]*)"')) || [])[1];
  const link = `<link rel="preload" as="image" href="${a('src')}"${a('srcset') ? ` imagesrcset="${a('srcset')}"` : ''}${a('sizes') ? ` imagesizes="${a('sizes')}"` : ''} fetchpriority="high">`;
  return h.replace(/(<meta charset[^>]*>)/i, `$1\n${link}`);
}
