<?php
/*
 * TJS blog tidy — 2026-12-21 (owner: "Publish the blog drafts"). Run Everywhere; prints only on the blog,
 * category/tag archives and single posts.
 * - Hides the author line ("by <name>") in post lists, single posts and related posts: the guides speak for the store.
 * - Hides "Comments: 0" and the empty "Tags" row on single posts (comments are closed on the guides).
 * - Hides the "Recent Comments" box ("No comments to show") and the blog page's second search box.
 * - On wider screens keeps long titles clear of the category label in the top-right corner of each blog card.
 * - 28 Dec: on phones the category label sits above the title, inside the card (it covered part of every title).
 * Undo: deactivate this snippet.
 */
add_action( 'wp_head', function () {
	if ( ! ( is_home() || is_category() || is_tag() || is_singular( 'post' ) ) ) {
		return;
	}
	echo '<style id="tjs-blog-tidy">'
		. '.velvet-post-card .entry-meta li.author,.rt-related-post .entry-meta li.author,.single-post .entry-meta li.comment,.single-post .entry-footer .post-tags{display:none!important}'
		. '.widget:has(.wp-block-latest-comments){display:none!important}'
		. '.blog .widget_velvet_search,.category .widget_velvet_search{display:none!important}'
		. '@media (min-width:768px){.blog .velvet-post-card .entry-title,.category .velvet-post-card .entry-title,.tag .velvet-post-card .entry-title{padding-right:230px}}'
		. '@media (max-width:767px){.velvet-post-card .not-thumbnail .title-above-meta{top:22px;left:25px;right:auto}.velvet-post-card .not-thumbnail .entry-wrapper{padding-top:66px}}'
		. '</style>';
}, 99 );
