<?php
// Removed from WPCode snippet 5231 "TJS Site Consistency & Search Repair" on 2026-11-11.
// Why: the selector has nested double quotes ([data-tjs-search-restored="1"] inside a "..." string), so the browser
// threw "SyntaxError: missing ) after argument list" on every inner page and this script never ran.
// The next block in the same snippet (tjs-desktop-header-search-native-click-20261105) is its corrected copy and still runs.
// Location: it sat between the "}, 1407 );" block (tjs-desktop-header-search-runtime) and the native-click block,
// separated by blank lines. Rollback: paste the line below back between those two blocks and click Update.

/* tjs-desktop-header-search-theme-delegated-20261105 */ add_action( 'wp_footer', function () { echo '<script id="tjs-desktop-header-search-theme-delegated">(function(){if(document.body.classList.contains("home")||!window.matchMedia("(min-width:1024px)").matches)return;var old=document.querySelector("#masthead .header-top-content .rt-shop-icons .item-icon.rt-search[data-tjs-search-restored="1"]");if(!old)return;var fresh=old.cloneNode(true);fresh.removeAttribute("style");fresh.setAttribute("data-tjs-search-restored","1");old.parentNode.replaceChild(fresh,old);fresh.addEventListener("keydown",function(e){if(e.key==="Enter"||e.key===" "){e.preventDefault();fresh.click();}});})();</script>'; }, 1408 );
