/**
 * TJS Search Relevance — 2026-11-24
 * Product searches match whole words in the piece name, its jewellery types
 * (categories), its purity/colour/shape/origin and its tags (job-number tags
 * ignored) — not stray words in long descriptions. Every typed word must match.
 * "rings" = "ring" (simple plurals), "18ct"/"18kt" = "18K", "colour" = "color",
 * and generic words such as "jewelry"/"jewellery" are ignored (so "jewelry"
 * lists everything and "gold jewelry" = "gold"). Best matches (name hits) first.
 * Applies to the normal search page and to ShopBuilder's filter updates on it.
 */
if (!defined('TJS_SEARCH_RELEVANCE_LIVE')) define('TJS_SEARCH_RELEVANCE_LIVE', true);

function tjs_sr_enabled() {
	if (TJS_SEARCH_RELEVANCE_LIVE) return true;
	if (!function_exists('current_user_can') || !current_user_can('manage_options')) return false;
	if (isset($_GET['tjs_sr'])) return true;
	$ref = isset($_SERVER['HTTP_REFERER']) ? (string) $_SERVER['HTTP_REFERER'] : '';
	return wp_doing_ajax() && strpos($ref, 'tjs_sr=') !== false;
}

function tjs_sr_front_ajax() {
	if (!wp_doing_ajax()) return false;
	$a = isset($_REQUEST['action']) ? (string) $_REQUEST['action'] : '';
	return strpos($a, 'rtsb_') === 0;
}

function tjs_sr_norm($w) {
	$w = trim($w, '.');
	if ($w === '') return '';
	if (preg_match('/^(9|10|14|18|21|22|24)(k|kt|ct|karat|carat)$/', $w, $m)) return $m[1] . 'k';
	static $map = array('colour' => 'color', 'colours' => 'color', 'grey' => 'gray', 'earing' => 'earring', 'earings' => 'earring', 'neckless' => 'necklace', 'him' => 'men', 'mens' => 'men', 'man' => 'men', 'labgrown' => 'lab', 'huggies' => 'huggie');
	if (isset($map[$w])) return $map[$w];
	$l = strlen($w);
	if ($l > 4 && preg_match('/(ches|shes|xes)$/', $w)) return substr($w, 0, -2);
	if ($l > 3 && substr($w, -1) === 's' && substr($w, -2) !== 'ss' && !ctype_digit(substr($w, -2, 1))) return substr($w, 0, -1);
	return $w;
}

function tjs_sr_tokens($s) {
	$s = html_entity_decode(wp_strip_all_tags((string) $s), ENT_QUOTES, 'UTF-8');
	$s = strtolower(remove_accents($s));
	$s = str_replace(array("'", '’'), '', $s);
	$out = array();
	foreach (preg_split('/[^a-z0-9.]+/', $s, -1, PREG_SPLIT_NO_EMPTY) as $p) {
		$p = tjs_sr_norm($p);
		if ($p === '' || (strlen($p) < 2 && !ctype_digit($p))) continue;
		$out[$p] = true;
	}
	return array_keys($out);
}

function tjs_sr_stop() {
	return array_flip(array('jewellery', 'jewelry', 'jewelery', 'jewelleries', 'jewel', 'jewels', 'the', 'and', 'for', 'with', 'in', 'of', 'an', 'on', 'my', 'item', 'piece', 'women', 'woman', 'womens', 'ladies', 'lady', 'shop', 'buy', 'online', 'uae', 'dubai'));
}

function tjs_sr_index() {
	static $idx = null;
	if ($idx !== null) return $idx;
	$idx = get_transient('tjs_sr_index_v1');
	if (is_array($idx)) return $idx;
	$skip = array_flip(array('new-arrivals', 'gold', 'kt-gold', 'diamonds', 'womens-collection', 'diamond-shapes', 'diamond-origin', 'uncategorized'));
	$attr_tax = function_exists('wc_get_attribute_taxonomy_names') ? wc_get_attribute_taxonomy_names() : array();
	$ids = get_posts(array('post_type' => 'product', 'post_status' => 'publish', 'numberposts' => -1, 'fields' => 'ids', 'suppress_filters' => true, 'no_found_rows' => true));
	$idx = array();
	foreach ($ids as $id) {
		$other = array();
		$terms = get_the_terms($id, 'product_cat');
		if (is_array($terms)) {
			foreach ($terms as $t) {
				$chain = array_merge(array($t->term_id), get_ancestors($t->term_id, 'product_cat', 'taxonomy'));
				foreach ($chain as $tid) {
					$tt = get_term($tid, 'product_cat');
					if ($tt && !is_wp_error($tt) && !isset($skip[$tt->slug])) $other[] = $tt->name;
				}
			}
		}
		foreach ($attr_tax as $tax) {
			$at = get_the_terms($id, $tax);
			if (is_array($at)) foreach ($at as $t) $other[] = $t->name;
		}
		$tags = get_the_terms($id, 'product_tag');
		if (is_array($tags)) foreach ($tags as $t) { if (!preg_match('/^\s*job\b/i', $t->name)) $other[] = $t->name; }
		$sku = get_post_meta($id, '_sku', true);
		if ($sku) $other[] = $sku;
		$title = tjs_sr_tokens(get_post_field('post_title', $id));
		$idx[$id] = array(
			't' => implode(' ', $title),
			'o' => implode(' ', array_diff(tjs_sr_tokens(implode(' ', $other)), $title)),
			'd' => (int) get_post_time('U', true, $id),
		);
	}
	set_transient('tjs_sr_index_v1', $idx, 12 * HOUR_IN_SECONDS);
	return $idx;
}

function tjs_sr_flush() { delete_transient('tjs_sr_index_v1'); }
add_action('save_post_product', 'tjs_sr_flush');
add_action('deleted_post', 'tjs_sr_flush');
add_action('set_object_terms', 'tjs_sr_flush');
add_action('edited_product_cat', 'tjs_sr_flush');
add_action('created_product_cat', 'tjs_sr_flush');
add_action('delete_product_cat', 'tjs_sr_flush');

/** @return int[]|null  matching product ids, best first; null = no real words (no restriction) */
function tjs_sr_match($s) {
	static $memo = array();
	$key = strtolower(trim((string) $s));
	if (array_key_exists($key, $memo)) return $memo[$key];
	$stop = tjs_sr_stop();
	$q = array_values(array_filter(tjs_sr_tokens($s), function ($t) use ($stop) { return !isset($stop[$t]); }));
	if (!$q) return $memo[$key] = null;
	$idx = tjs_sr_index();
	$scored = array();
	foreach (array(false, true) as $loose) {
		foreach ($idx as $id => $r) {
			$tw = $r['t'] === '' ? array() : array_flip(explode(' ', $r['t']));
			$ow = $r['o'] === '' ? array() : array_flip(explode(' ', $r['o']));
			$all = $r['t'] . ' ' . $r['o'];
			$score = 0;
			foreach ($q as $x) {
				if (isset($tw[$x])) { $score += 3; continue; }
				if (isset($ow[$x])) { $score += 1; continue; }
				if (strlen($x) >= 5 && preg_match('/(^| )' . preg_quote($x, '/') . '/', $all)) { $score += 0.5; continue; }
				if ($loose && strlen($x) >= 3 && strpos($all, $x) !== false) { $score += 0.25; continue; }
				$score = 0;
				break;
			}
			if ($score > 0) $scored[$id] = array($score, $r['d']);
		}
		if ($scored) break;
	}
	uksort($scored, function ($a, $b) use ($scored) {
		if ($scored[$a][0] != $scored[$b][0]) return $scored[$a][0] < $scored[$b][0] ? 1 : -1;
		return $scored[$b][1] - $scored[$a][1];
	});
	return $memo[$key] = array_map('intval', array_keys($scored));
}

function tjs_sr_applies($q) {
	if (!tjs_sr_enabled()) return false;
	if (is_admin() && !tjs_sr_front_ajax()) return false;
	$s = $q->get('s');
	if (!is_string($s) || trim($s) === '') return false;
	$pt = $q->get('post_type');
	if (is_array($pt)) $pt = count($pt) === 1 ? reset($pt) : '';
	return $pt === 'product';
}

add_filter('posts_search', function ($search, $q) {
	if (!tjs_sr_applies($q)) return $search;
	global $wpdb;
	$ids = tjs_sr_match($q->get('s'));
	if ($ids === null) { $q->tjs_sr_ids = null; return ''; }
	$q->tjs_sr_ids = $ids;
	return $ids ? " AND {$wpdb->posts}.ID IN (" . implode(',', $ids) . ') ' : ' AND 1=0 ';
}, 20, 2);

add_filter('posts_search_orderby', function ($orderby, $q) {
	if (empty($q->tjs_sr_ids) || !tjs_sr_applies($q)) return $orderby;
	global $wpdb;
	return "FIELD({$wpdb->posts}.ID," . implode(',', $q->tjs_sr_ids) . ')';
}, 20, 2);
