
/* 7 Dec (owner: "Do all", lighter pages step 7). For visitors who are not signed in, the 90 KB script from WPCode snippet
   4891 ("TJS polished motion interactions") is no longer printed inline in every page's <head>. It loads from a file
   (uploads/tjs-js/<content hash>.js, made from the snippet's own code, so an edit to 4891 makes a new file) with
   "defer": it no longer holds up the first paint, and browsers keep it between pages. Almost all of it already waited
   for the page to be ready. Signed-in users, wp-admin and the Elementor editor keep the inline copy.
   TJS_JS_FILE_MODE: 'test' = only with ?tjs_js_file=1; 'on' = all guest pages (?tjs_js_inline=1 shows the old way).
   If the file can't be written, the inline copy stays. Undo: delete this block. */
if ( ! defined( 'TJS_JS_FILE_MODE' ) ) {
	define( 'TJS_JS_FILE_MODE', 'on' ); /* 7 Dec: on after the phone tests */
}
function tjs_js_file_wanted() {
	static $on = null;
	if ( null !== $on ) {
		return $on;
	}
	$on = false;
	if ( is_admin() || is_user_logged_in() || wp_doing_ajax() || isset( $_GET['elementor-preview'] ) || isset( $_GET['tjs_js_inline'] ) || is_feed() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return $on;
	}
	$on = ( 'on' === TJS_JS_FILE_MODE ) || ( 'test' === TJS_JS_FILE_MODE && isset( $_GET['tjs_js_file'] ) );
	return $on;
}
function tjs_js_file_url_4891() {
	static $url = null;
	if ( null !== $url ) {
		return $url;
	}
	$url = false;
	$code = get_post_field( 'post_content', 4891, 'raw' );
	if ( ! is_string( $code ) || strlen( $code ) < 1000 || 'publish' !== get_post_status( 4891 ) ) {
		return $url;
	}
	/* While the script's own top-level code runs, it sees the page as still loading (as it did inline in <head>), so
	   its "when ready" parts wait for DOMContentLoaded as before; those go into the queue of the small placeholder
	   printed where the inline copy was, which registered first, so they run in the same turn as before. Style blocks
	   it adds at that moment go where the inline copy put them (just before this file's tag), keeping the same style
	   order. All three are undone right after. */
	$code = "(function(){var d=document,h=d.head,a=d.getElementById('tjs-polish-file'),o=h.appendChild,ae=d.addEventListener;"
		. "try{Object.defineProperty(d,'readyState',{configurable:true,get:function(){return 'loading';}});}catch(e){}"
		. "if(a&&a.parentNode===h){h.appendChild=function(n){return n&&n.nodeName==='STYLE'?h.insertBefore(n,a):o.call(h,n);};}"
		. "d.addEventListener=function(t,f,x){if(t==='DOMContentLoaded'&&window.__tjsPolishQ&&typeof f==='function'){window.__tjsPolishQ.push(f);return;}return ae.call(d,t,f,x);};"
		. "window.__tjsPolishDone=function(){try{delete d.readyState;}catch(e){}try{delete h.appendChild;}catch(e){}try{delete d.addEventListener;}catch(e){}};})();\ntry{\n"
		. $code . "\n}finally{window.__tjsPolishDone&&window.__tjsPolishDone();}\n";
	$up = wp_get_upload_dir();
	if ( ! empty( $up['error'] ) ) {
		return $url;
	}
	$dir  = trailingslashit( $up['basedir'] ) . 'tjs-js';
	$name = '4891-' . substr( md5( $code ), 0, 16 ) . '.js';
	$file = $dir . '/' . $name;
	if ( ! file_exists( $file ) ) {
		if ( ! ( is_dir( $dir ) || wp_mkdir_p( $dir ) ) ) {
			return $url;
		}
		$tmp = $file . '.' . wp_generate_password( 8, false, false ) . '.tmp';
		if ( false === @file_put_contents( $tmp, $code, LOCK_EX ) || ! @rename( $tmp, $file ) ) {
			@unlink( $tmp );
			return $url;
		}
	}
	$url = set_url_scheme( trailingslashit( $up['baseurl'] ) . 'tjs-js/' . $name, 'https' );
	return $url;
}
add_filter( 'wpcode_get_snippets_for_location', function ( $snippets, $location = '' ) {
	if ( ! tjs_js_file_wanted() || ! is_array( $snippets ) || ! tjs_js_file_url_4891() ) {
		return $snippets;
	}
	foreach ( $snippets as $k => $s ) {
		if ( is_object( $s ) && method_exists( $s, 'get_id' ) && 4891 === (int) $s->get_id() ) {
			unset( $snippets[ $k ] );
			$GLOBALS['tjs_js_file_4891_pulled'] = true;
		}
	}
	return $snippets;
}, 20, 2 );
add_action( 'wp_head', function () {
	if ( tjs_js_file_wanted() && ! empty( $GLOBALS['tjs_js_file_4891_pulled'] ) && ( $u = tjs_js_file_url_4891() ) ) {
		echo '<script id="tjs-polish-queue">window.__tjsPolishQ=[];document.addEventListener("DOMContentLoaded",function(e){var q=window.__tjsPolishQ||[];window.__tjsPolishQ=null;for(var i=0;i<q.length;i++){try{q[i].call(document,e);}catch(x){(function(x){setTimeout(function(){throw x;});})(x);}}});</script>' . "\n";
		echo '<script src="' . esc_url( $u ) . '" defer id="tjs-polish-file"></script>' . "\n";
	}
}, 99 );
