(() => {
  const categories = [
    ['Shop All', '/shop/'], ['Rings', '/product-category/rings/'],
    ['Engagement Rings', '/product-category/rings/engagement-rings/'], ['Wedding Bands', '/product-category/rings/wedding-bands/'],
    ['Earrings', '/product-category/earrings/'], ['Pendants', '/product-category/pendants/'],
    ['Necklaces', '/product-category/necklaces/'], ['Bracelets', '/product-category/bracelets/'],
    ['Bangles', '/product-category/bangles/'], ['Sets', '/product-category/combos/'], ['For Her', '/product-category/womens-collection/'],
    ['For Him', '/product-category/mens-collection/']
  ];
  const addStyles = () => {
    if (document.getElementById('tjs-category-filter-fallback-style')) return;
    const style = document.createElement('style');
    style.id = 'tjs-category-filter-fallback-style';
    style.textContent = '.tjs-cat-filter-list{display:grid;gap:7px;padding:14px 0 2px}.tjs-cat-filter-list a{display:flex;align-items:center;justify-content:space-between;min-height:42px;padding:9px 12px;border:1px solid rgba(20,35,31,.10);border-radius:10px;background:#fffaf2;color:#17352f!important;font:700 12px/1.25 Manrope,Arial,sans-serif;letter-spacing:.035em;text-decoration:none!important;transition:background .2s ease,border-color .2s ease,color .2s ease,transform .2s ease}.tjs-cat-filter-list a::after{content:"→";color:#b8873c;font-size:15px}.tjs-cat-filter-list a:hover,.tjs-cat-filter-list a:focus-visible{background:#0b665a;color:#fff!important;border-color:#0b665a;transform:translateX(2px)}.tjs-cat-filter-list a:hover::after,.tjs-cat-filter-list a:focus-visible::after{color:#e7d4ae}@media(max-width:767px){.tjs-cat-filter-list{grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}.tjs-cat-filter-list a{min-height:40px;padding:8px 10px;font-size:11px}}';
    document.head.appendChild(style);
  };
  const render = () => {
    document.querySelectorAll('.rtsb-product-filters.rtsb-categories .filter-content').forEach((target) => {
      if (target.querySelector('a, input, button') || target.dataset.tjsCategoryFallback === '1') return;
      target.dataset.tjsCategoryFallback = '1';
      const nav = document.createElement('nav');
      nav.className = 'tjs-cat-filter-list';
      nav.setAttribute('aria-label', 'Shop by category');
      categories.forEach(([label, href]) => {
        const link = document.createElement('a'); link.href = href; link.textContent = label; nav.appendChild(link);
      });
      target.appendChild(nav);
    });
  };
  const start = () => { addStyles(); render(); let checks = 0; const timer = window.setInterval(() => { render(); if (++checks >= 12) window.clearInterval(timer); }, 500); };
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, { once: true }); else start();
})();