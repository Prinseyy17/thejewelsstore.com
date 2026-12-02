<?php
/**
 * TJS WebP Backfill — 2026-11-11
 *
 * SiteGround Speed Optimizer (WebP on) serves "photo.png.webp" in place of "photo.png" to browsers that accept WebP.
 * Some uploads never got a WebP copy, so product pages sent 2+ MB PNGs. This snippet creates the missing copies
 * next to the files (originals are never changed). It covers WordPress sizes and the theme's on-demand crops (e.g. 720x800),
 * checks new uploads two minutes after they are added, and runs a daily check for crops the theme makes later.
 *
 * WPCode: PHP snippet, Auto Insert, Run Everywhere. (Omit the opening PHP tag when pasting.)
 * Admin tools, admin-ajax only, administrators only:
 *   GET  action=tjs_webp_nonce                                  -> nonce
 *   POST action=tjs_webp_backfill&nonce=…&mode=scan&offset=0&limit=300  -> attachments with missing copies
 *   POST action=tjs_webp_backfill&nonce=…&mode=convert&ids=1,2,3        -> create missing copies (max 10 IDs a call)
 *   POST action=tjs_webp_backfill&nonce=…&mode=remove                   -> delete every copy this snippet created
 * Undo: run mode=remove, then deactivate the snippet. Created files are listed in the option tjs_webp_backfill_created.
 * After deactivating, the daily event "tjs_webp_backfill_daily" stays scheduled but does nothing; WP Crontrol can delete it.
 */
if ( ! defined( 'ABSPATH' ) ) {
	return;
}

if ( ! function_exists( 'tjs_webp_files' ) ) {
	/** Full-size file plus every generated size of an attachment that exists on disk (PNG and JPEG only). */
	function tjs_webp_files( $id ) {
		$file = get_attached_file( $id );
		if ( ! $file ) {
			return array();
		}
		$dir   = dirname( $file );
		$files = array( $file );
		$meta  = wp_get_attachment_metadata( $id );
		if ( is_array( $meta ) && ! empty( $meta['sizes'] ) && is_array( $meta['sizes'] ) ) {
			foreach ( $meta['sizes'] as $size ) {
				if ( ! empty( $size['file'] ) ) {
					$files[] = $dir . '/' . $size['file'];
				}
			}
		}
		// Theme and ShopBuilder crops (for example 720x800) are made on demand and are not listed in the metadata.
		$info = pathinfo( $file );
		if ( ! empty( $info['extension'] ) ) {
			$names = array_unique( array( $info['filename'], preg_replace( '/-scaled$/', '', $info['filename'] ) ) );
			foreach ( $names as $name ) {
				$pattern = '/^' . preg_quote( $name, '/' ) . '-\d+x\d+\.' . preg_quote( $info['extension'], '/' ) . '$/i';
				foreach ( (array) glob( $dir . '/' . $name . '-*x*.' . $info['extension'] ) as $g ) {
					if ( $g && preg_match( $pattern, basename( $g ) ) ) {
						$files[] = $g;
					}
				}
			}
		}
		$out = array();
		foreach ( array_unique( $files ) as $f ) {
			if ( preg_match( '/\.(png|jpe?g)$/i', $f ) && file_exists( $f ) ) {
				$out[] = $f;
			}
		}
		return $out;
	}

	function tjs_webp_missing( $id ) {
		return array_values( array_filter( tjs_webp_files( $id ), function ( $f ) {
			return ! file_exists( $f . '.webp' );
		} ) );
	}

	/** Create the missing "file.ext.webp" copies for one attachment. Keeps a copy only if it is smaller than the source. */
	function tjs_webp_convert( $id, $quality = 85 ) {
		$res = array( 'id' => (int) $id, 'made' => 0, 'larger' => 0, 'errors' => array(), 'before' => 0, 'after' => 0 );
		if ( ! wp_image_editor_supports( array( 'mime_type' => 'image/webp' ) ) ) {
			$res['errors'][] = 'This server cannot write WebP.';
			return $res;
		}
		$created = get_option( 'tjs_webp_backfill_created', array() );
		if ( ! is_array( $created ) ) {
			$created = array();
		}
		$base = trailingslashit( wp_get_upload_dir()['basedir'] );
		foreach ( tjs_webp_missing( $id ) as $src ) {
			$target = $src . '.webp';
			$editor = wp_get_image_editor( $src );
			if ( is_wp_error( $editor ) ) {
				$res['errors'][] = basename( $src ) . ': ' . $editor->get_error_message();
				continue;
			}
			$editor->set_quality( $quality );
			$saved = $editor->save( $target, 'image/webp' );
			if ( is_wp_error( $saved ) ) {
				$res['errors'][] = basename( $src ) . ': ' . $saved->get_error_message();
				continue;
			}
			if ( empty( $saved['path'] ) || $saved['path'] !== $target || 'image/webp' !== $saved['mime-type'] ) {
				if ( ! empty( $saved['path'] ) && $saved['path'] !== $src && file_exists( $saved['path'] ) ) {
					wp_delete_file( $saved['path'] );
				}
				$res['errors'][] = basename( $src ) . ': unexpected output';
				continue;
			}
			clearstatcache();
			$a = filesize( $src );
			$b = filesize( $target );
			if ( $b >= $a ) {
				wp_delete_file( $target );
				$res['larger']++;
				continue;
			}
			$res['made']++;
			$res['before'] += $a;
			$res['after']  += $b;
			$created[]      = str_replace( $base, '', $target );
		}
		update_option( 'tjs_webp_backfill_created', array_values( array_unique( $created ) ), false );
		return $res;
	}
}

// New uploads: check two minutes later (after all sizes exist) and create any copies Speed Optimizer did not.
add_filter( 'wp_update_attachment_metadata', function ( $data, $id ) {
	$id = (int) $id;
	if ( $id && preg_match( '#^image/(png|jpeg)$#', (string) get_post_mime_type( $id ) ) && ! wp_next_scheduled( 'tjs_webp_backfill_one', array( $id ) ) ) {
		wp_schedule_single_event( time() + 120, 'tjs_webp_backfill_one', array( $id ) );
	}
	return $data;
}, 99, 2 );

add_action( 'tjs_webp_backfill_one', function ( $id ) {
	if ( function_exists( 'tjs_webp_convert' ) && tjs_webp_missing( (int) $id ) ) {
		tjs_webp_convert( (int) $id );
	}
} );

// Daily: catch crops the theme makes later (when a product is first shown). At most 25 images or 40 seconds a run.
add_action( 'init', function () {
	if ( ! wp_next_scheduled( 'tjs_webp_backfill_daily' ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'tjs_webp_backfill_daily' );
	}
} );

add_action( 'tjs_webp_backfill_daily', function () {
	if ( ! function_exists( 'tjs_webp_convert' ) ) {
		return;
	}
	$ids   = get_posts( array(
		'post_type'      => 'attachment',
		'post_status'    => 'inherit',
		'post_mime_type' => array( 'image/png', 'image/jpeg' ),
		'fields'         => 'ids',
		'posts_per_page' => -1,
		'orderby'        => 'ID',
		'order'          => 'DESC',
		'no_found_rows'  => true,
	) );
	$start = time();
	$done  = 0;
	foreach ( $ids as $id ) {
		if ( $done >= 25 || time() - $start > 40 ) {
			break;
		}
		if ( tjs_webp_missing( $id ) ) {
			tjs_webp_convert( $id );
			$done++;
		}
	}
} );

add_action( 'wp_ajax_tjs_webp_nonce', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( 'forbidden', 403 );
	}
	wp_send_json_success( wp_create_nonce( 'tjs_webp_backfill' ) );
} );

add_action( 'wp_ajax_tjs_webp_backfill', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( 'forbidden', 403 );
	}
	check_ajax_referer( 'tjs_webp_backfill', 'nonce' );
	$mode = isset( $_POST['mode'] ) ? sanitize_key( wp_unslash( $_POST['mode'] ) ) : 'scan';

	if ( 'scan' === $mode ) {
		$offset = isset( $_POST['offset'] ) ? absint( $_POST['offset'] ) : 0;
		$limit  = isset( $_POST['limit'] ) ? min( 500, max( 1, absint( $_POST['limit'] ) ) ) : 300;
		$ids    = get_posts( array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'post_mime_type' => array( 'image/png', 'image/jpeg' ),
			'fields'         => 'ids',
			'posts_per_page' => $limit,
			'offset'         => $offset,
			'orderby'        => 'ID',
			'order'          => 'ASC',
			'no_found_rows'  => true,
		) );
		$missing = array();
		foreach ( $ids as $id ) {
			$m = tjs_webp_missing( $id );
			if ( ! $m ) {
				continue;
			}
			$bytes = 0;
			foreach ( $m as $f ) {
				$bytes += (int) filesize( $f );
			}
			$sg = array();
			foreach ( (array) get_post_meta( $id ) as $k => $v ) {
				if ( 0 === strpos( $k, 'siteground_optimizer' ) ) {
					$sg[ $k ] = $v[0];
				}
			}
			$missing[] = array(
				'id'      => $id,
				'file'    => _wp_relative_upload_path( get_attached_file( $id ) ),
				'missing' => count( $m ),
				'of'      => count( tjs_webp_files( $id ) ),
				'bytes'   => $bytes,
				'parent'  => wp_get_post_parent_id( $id ),
				'sg'      => $sg,
			);
		}
		wp_send_json_success( array( 'scanned' => count( $ids ), 'missing' => $missing ) );
	}

	if ( 'convert' === $mode ) {
		$raw = isset( $_POST['ids'] ) ? sanitize_text_field( wp_unslash( $_POST['ids'] ) ) : '';
		$ids = array_slice( array_filter( array_map( 'absint', explode( ',', $raw ) ) ), 0, 10 );
		$out = array();
		foreach ( $ids as $id ) {
			$out[] = tjs_webp_convert( $id );
		}
		wp_send_json_success( $out );
	}

	if ( 'remove' === $mode ) {
		$base    = trailingslashit( wp_get_upload_dir()['basedir'] );
		$created = (array) get_option( 'tjs_webp_backfill_created', array() );
		$removed = 0;
		foreach ( $created as $rel ) {
			$path = $base . ltrim( (string) $rel, '/' );
			if ( '.webp' === substr( $path, -5 ) && file_exists( $path ) ) {
				wp_delete_file( $path );
				$removed++;
			}
		}
		update_option( 'tjs_webp_backfill_created', array(), false );
		wp_send_json_success( array( 'removed' => $removed ) );
	}

	wp_send_json_error( 'unknown mode' );
} );
