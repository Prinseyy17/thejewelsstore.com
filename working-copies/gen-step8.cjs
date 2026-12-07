// Builds lean-step8.php from late-styles.json (captured by site-checks/lib/cap8.mjs). Usage: node gen-step8.cjs <late-styles.json> <file hash>
const fs = require('fs'); const [J, HASH] = process.argv.slice(2); const css = JSON.parse(fs.readFileSync(J, 'utf8'));
const top = ['tjs-account-link-styles', 'tjs-brand-logo-202609', 'tjs-brand-logo-sizing-202609', 'tjs-warm-turquoise-v1', 'tjs-responsive-motion-currency'];
const ids = ['tjs-account-link-styles', 'tjs-brand-logo-202609', 'tjs-brand-logo-sizing-202609', 'tjs-warm-turquoise-v1', 'tjs-responsive-motion-currency', 'tjs-polish-styles', 'tjs-storefront-essentials-styles', 'tjs-final-footer-brand-styles', 'tjs-contact-qa-styles', 'tjs-functionality-fixes'];
const rows = ids.map(id => "\t\t'" + id + "' => array( '" + (top.includes(id) ? 'head' : 'body') + "', '" + Buffer.from(css[id], 'utf8').toString('base64') + "' ),").join('\n');
const fp = s => { let h = 0; for (let i = 0; i < s.length; i++) h = (h * 31 + s.charCodeAt(i)) >>> 0; return h; };
const L = '{' + ids.map(id => '"' + id + '":' + fp(css[id])).join(',') + '}';
const guard = '(function(){var L=' + L + ',P=HTMLHeadElement.prototype,N=Node.prototype;function f(s){for(var h=0,i=0;i<s.length;i++)h=(h*31+s.charCodeAt(i))>>>0;return h;}function d(n){return !!(n&&n.nodeName==="STYLE"&&n.id&&L.hasOwnProperty(n.id)&&document.getElementById(n.id)&&f(n.textContent)===L[n.id]);}P.appendChild=function(n){return d(n)?n:N.appendChild.call(this,n);};P.insertBefore=function(n,r){return d(n)?n:N.insertBefore.call(this,n,r);};})();';
const php = `
/* 7 Dec (owner: "Do all", Shop loading). Step 8: since step 7, the polish script (4891) runs after the page is parsed,
   and it then adds ten style blocks (22 KB) to <head> in two batches, after the page has started drawing. Each batch
   makes the phone re-match every CSS rule (about 5,000) against the whole page; on Shop that is a long freeze.
   For guests on the file version, those ten blocks are now printed with the page, in the same style order as
   before: the five its top-level code adds go just before the file's tag in <head> (where it put them); the five its
   "page ready" code adds landed at the very end of <head>, after Additional CSS and other scripts' styles, so they are
   printed as the last thing in <body> (wp_footer, last); 5374 moves them to the end of <head>, after the other moved
   styles, which is where the script used to add them. Exact same CSS (copied from what the script adds; base64 below so it stays byte-for-byte the same). A small guard
   (which knows the ten ids and a fingerprint of each one's CSS) makes the script's own later copy a no-op. Snippet 5374
   then treats these like our other blocks: the head ones go into its cached files (an empty placeholder keeps the id),
   and the body ones are moved to the end of <head>, after everything else moved there. TJS_PRE_STYLES_FOR is the 4891 file the copy was
   taken from: once 4891 is edited (new file name) the copies are no longer printed and the script adds its own as
   before, so an edit can never be hidden by an old copy. To refresh: node site-checks/lib/cap8.mjs, then
   node gen-step8.cjs. Undo: delete this block. */
if ( ! defined( 'TJS_PRE_STYLES_MODE' ) ) {
	define( 'TJS_PRE_STYLES_MODE', 'on' ); /* 7 Dec: on after the phone tests. 'test' = only with ?tjs_pre=1; 'on' = all guest pages on the file version (?tjs_no_pre=1 shows without) */
}
if ( ! defined( 'TJS_PRE_STYLES_FOR' ) ) {
	define( 'TJS_PRE_STYLES_FOR', '${HASH}' );
}
function tjs_pre_styles_4891() {
	return array(
${rows}
	);
}
function tjs_pre_styles_ok() {
	static $ok = null;
	if ( null === $ok ) {
		$u  = ( tjs_js_file_wanted() && ! empty( $GLOBALS['tjs_js_file_4891_pulled'] ) && ! isset( $_GET['tjs_no_pre'] ) && ( 'on' === TJS_PRE_STYLES_MODE || ( 'test' === TJS_PRE_STYLES_MODE && isset( $_GET['tjs_pre'] ) ) ) ) ? tjs_js_file_url_4891() : false;
		$ok = $u && false !== strpos( $u, '/4891-' . TJS_PRE_STYLES_FOR . '.js' );
	}
	return $ok;
}
function tjs_pre_styles_print( $where ) {
	foreach ( tjs_pre_styles_4891() as $id => $s ) {
		if ( $where === $s[0] ) {
			echo '<style id="' . esc_attr( $id ) . '" data-tjs-pre>' . base64_decode( $s[1] ) . '</style>' . PHP_EOL;
		}
	}
}
add_action( 'wp_head', function () {
	if ( tjs_pre_styles_ok() ) {
		echo '<script id="tjs-style-pre-guard">${guard}</script>' . PHP_EOL;
		tjs_pre_styles_print( 'head' );
	}
}, 98 );
add_action( 'wp_footer', function () {
	if ( tjs_pre_styles_ok() ) {
		tjs_pre_styles_print( 'body' );
	}
}, PHP_INT_MAX );
`;
fs.writeFileSync('lean-step8.php', php); console.log('lean-step8.php', php.length, 'chars');
