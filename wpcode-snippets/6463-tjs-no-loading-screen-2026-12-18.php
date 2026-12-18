<?php
/*
 * TJS no loading screen — 2026-12-18 (owner: "Start the faster phone pages"). Run Everywhere. Undo: deactivate this snippet.
 * The Velvet theme covers every page with a full-screen white loading screen (#preloader, gold spinner) until its
 * scripts finish, then fades it out slowly. On a slow phone the page sat hidden behind it after it was ready to show.
 * This hides it from the first moment, so the page appears as soon as its styles have loaded. Nothing else changes;
 * the theme still removes the element as before.
 */
add_action( 'wp_head', function () {
	if ( is_admin() ) {
		return;
	}
	echo '<style id="tjs-no-loading-screen">#preloader{display:none!important}</style>' . "\n";
}, 1 );
