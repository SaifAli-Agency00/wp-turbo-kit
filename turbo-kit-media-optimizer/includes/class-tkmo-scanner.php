<?php
/**
 * Unused image scanner.
 *
 * Errs on the side of keeping images: an attachment is only reported as
 * unused when neither its ID nor any of its file names can be found in
 * post content, post meta (serialized or JSON), term meta, options,
 * theme mods, widgets or image-related user meta.
 *
 * @package TurboKitMediaOptimizer
 */

if ( ! defined( 'ABSPATH' ) ) exit;

class TKMO_Scanner {

	const CHUNK = 500;

	/** IDs found anywhere in the site's data. */
	private static $ids = array();

	/** Lower-case file stems (name without extension) found anywhere. */
	private static $stems = array();

	/**
	 * Return the IDs of image attachments that look unused.
	 *
	 * @return int[]
	 */
	public static function find_unused() {
		global $wpdb;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- one-off admin scan over core tables.
		$all = array_map( 'intval', (array) $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type='attachment' AND post_mime_type LIKE 'image/%'" ) );
		if ( empty( $all ) ) {
			return array();
		}

		self::$ids   = array();
		self::$stems = array();
		self::collect();

		$unused = array();
		foreach ( $all as $id ) {
			if ( self::is_used( $id ) ) {
				continue;
			}
			/**
			 * Lets other code mark an image as in use, so it is never listed for deletion.
			 *
			 * @param bool $in_use Whether the image is in use. Default false.
			 * @param int  $id     Attachment ID.
			 */
			if ( apply_filters( 'tkmo_attachment_in_use', false, $id ) ) {
				continue;
			}
			$unused[] = $id;
		}
		return $unused;
	}

	/**
	 * Read every place an image can be referenced and record IDs and file names.
	 */
	private static function collect() {
		global $wpdb;

		// Images attached to a post (post_parent set).
		// phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- one-off admin scan over core tables.
		foreach ( (array) $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type='attachment' AND post_parent>0 AND post_mime_type LIKE 'image/%'" ) as $id ) {
			self::$ids[ (int) $id ] = true;
		}

		// Site icon, custom logo and other core image options.
		foreach ( array( 'site_icon', 'site_logo' ) as $opt ) {
			$v = get_option( $opt );
			if ( is_numeric( $v ) ) {
				self::$ids[ (int) $v ] = true;
			}
		}

		// Post content and excerpts (all post types except attachments).
		self::scan_table(
			"SELECT ID, CONCAT(post_content, ' ', post_excerpt) AS v FROM {$wpdb->posts}
			 WHERE post_type<>'attachment' AND post_status NOT IN('auto-draft') AND ID > %d ORDER BY ID LIMIT %d",
			'ID'
		);

		// Post meta, skipping each attachment's own file records.
		self::scan_table(
			"SELECT m.meta_id, m.meta_value AS v FROM {$wpdb->postmeta} m
			 LEFT JOIN {$wpdb->posts} p ON p.ID=m.post_id
			 WHERE m.meta_id > %d
			   AND NOT ( p.post_type='attachment' AND ( m.meta_key IN('_wp_attached_file','_wp_attachment_metadata','_wp_attachment_backup_sizes') OR m.meta_key LIKE '\\_tkmo\\_%' ) )
			 ORDER BY m.meta_id LIMIT %d",
			'meta_id'
		);

		// Term meta (category images, WooCommerce category thumbnails...).
		self::scan_table(
			"SELECT meta_id, meta_value AS v FROM {$wpdb->termmeta} WHERE meta_id > %d ORDER BY meta_id LIMIT %d",
			'meta_id'
		);

		// Options: theme mods, widgets, page builder and plugin settings. Transients are skipped.
		self::scan_table(
			"SELECT option_id, option_value AS v FROM {$wpdb->options}
			 WHERE option_id > %d AND option_name NOT LIKE '\\_transient\\_%' AND option_name NOT LIKE '\\_site\\_transient\\_%' AND option_name<>'tkmo_settings'
			 ORDER BY option_id LIMIT %d",
			'option_id'
		);

		// Image-related user meta (profile pictures).
		self::scan_table(
			"SELECT umeta_id, meta_value AS v FROM {$wpdb->usermeta}
			 WHERE umeta_id > %d AND ( meta_key LIKE '%%avatar%%' OR meta_key LIKE '%%image%%' OR meta_key LIKE '%%photo%%' OR meta_key LIKE '%%picture%%' )
			 ORDER BY umeta_id LIMIT %d",
			'umeta_id'
		);
		// phpcs:enable
	}

	/**
	 * Walk a table in chunks and pass each value to self::extract().
	 *
	 * @param string $sql    Query with two placeholders: last seen key, chunk size.
	 * @param string $keycol Name of the key column.
	 */
	private static function scan_table( $sql, $keycol ) {
		global $wpdb;
		$last = 0;
		do {
			// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- table names come from $wpdb; values are prepared here.
			$rows = $wpdb->get_results( $wpdb->prepare( $sql, $last, self::CHUNK ), ARRAY_A );
			foreach ( (array) $rows as $row ) {
				$last = (int) $row[ $keycol ];
				self::extract( (string) $row['v'] );
			}
		} while ( is_array( $rows ) && count( $rows ) === self::CHUNK );
	}

	/**
	 * Record every possible attachment ID and image file name in a value.
	 *
	 * Plain numbers and number lists always count, because fields such as
	 * ACF image fields store a bare ID under any key. Inside serialized or
	 * JSON data, numbers count when their key looks image related (id,
	 * image, logo, gallery...). Text is searched for wp-image-N classes,
	 * shortcode IDs and image file names.
	 *
	 * @param string $v Raw value from the database.
	 */
	private static function extract( $v ) {
		if ( '' === $v ) {
			return;
		}
		if ( self::add_numbers( $v ) ) {
			return;
		}
		$data = null;
		if ( is_serialized( $v ) ) {
			$data = @unserialize( trim( $v ), array( 'allowed_classes' => false ) ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.serialize_unserialize, WordPress.PHP.NoSilencedErrors.Discouraged -- read-only scan; objects are not instantiated.
		} elseif ( preg_match( '/^\s*[\[{]/', $v ) ) {
			$data = json_decode( $v, true );
		}
		if ( is_array( $data ) || is_object( $data ) ) {
			self::walk( $data, false, 0 );
		}
		self::scan_text( $v );
	}

	/**
	 * Record a value that is a number or a comma list of numbers.
	 *
	 * @param mixed $v Value.
	 * @return bool True when the value was a number list.
	 */
	private static function add_numbers( $v ) {
		if ( is_int( $v ) ) {
			self::$ids[ $v ] = true;
			return true;
		}
		if ( is_string( $v ) && preg_match( '/^\s*\d+(\s*,\s*\d+)*\s*$/', $v ) ) {
			foreach ( preg_split( '/\s*,\s*/', trim( $v ) ) as $n ) {
				self::$ids[ (int) $n ] = true;
			}
			return true;
		}
		return false;
	}

	/**
	 * Walk decoded serialized or JSON data.
	 *
	 * @param array|object $data       Data.
	 * @param bool         $image_key  Whether the parent key looks image related.
	 * @param int          $depth      Nesting depth.
	 */
	private static function walk( $data, $image_key, $depth ) {
		if ( $depth > 40 ) {
			return;
		}
		foreach ( (array) $data as $key => $val ) {
			$is_image = self::image_key( $key ) || ( is_int( $key ) && $image_key );
			if ( is_array( $val ) || is_object( $val ) ) {
				self::walk( $val, $is_image, $depth + 1 );
			} elseif ( is_string( $val ) ) {
				if ( $is_image ) {
					self::add_numbers( $val );
				}
				if ( strlen( $val ) > 3 ) {
					if ( preg_match( '/^\s*[\[{]/', $val ) ) {
						$inner = json_decode( $val, true );
						if ( is_array( $inner ) ) {
							self::walk( $inner, false, $depth + 1 );
						}
					}
					self::scan_text( $val );
				}
			} elseif ( $is_image && ( is_int( $val ) || ( is_float( $val ) && floor( $val ) === $val ) ) ) {
				self::$ids[ (int) $val ] = true;
			}
		}
	}

	/**
	 * Whether an array key looks like it holds an image or attachment ID.
	 *
	 * @param int|string $key Key.
	 * @return bool
	 */
	private static function image_key( $key ) {
		if ( ! is_string( $key ) ) {
			return false;
		}
		return (bool) preg_match( '/(^|[_\-\s]|[a-z](?=[A-Z]))(id|ids|image|images|img|imgs|photo|photos|logo|icon|thumb|thumbnail|thumbnails|gallery|media|attachment|attachments|background|bg|avatar|banner|picture|poster|cover|slide|slides|file|src)($|[_\-\s]|[A-Z])/i', $key )
			|| (bool) preg_match( '/^(id|ids|image|images|img|photo|logo|icon|thumb|thumbnail|gallery|media|attachment|background|avatar|banner|picture|poster|cover|file|src)$/i', $key );
	}

	/**
	 * Search text for editor classes, shortcode IDs and image file names.
	 *
	 * @param string $v Text.
	 */
	private static function scan_text( $v ) {
		$patterns = array(
			'/wp-image-(\d+)/',                                                  // Block and classic editor images.
			'/"(?:id|ID|image_id|attachment_id|imageId|mediaId|media_id|thumbnail_id|ids)"\s*:\s*"?(\d+(?:,\d+)*)/', // JSON in block comments and builder data.
			'/\b(?:id|ids|image|attachment|media)=(?:\\\\)?["\']?(\d+(?:,\d+)*)/',    // Shortcodes such as [gallery ids="1,2"].
		);
		foreach ( $patterns as $re ) {
			if ( preg_match_all( $re, $v, $m ) ) {
				foreach ( $m[1] as $list ) {
					foreach ( explode( ',', $list ) as $n ) {
						self::$ids[ (int) $n ] = true;
					}
				}
			}
		}

		// File names, including URL-encoded and JSON-escaped forms.
		$text = str_replace( '\\/', '/', rawurldecode( $v ) );
		if ( preg_match_all( '/([A-Za-z0-9_\-.%@+]+)\.(?:jpe?g|png|gif|webp|avif|tiff?|bmp|svg|heic)\b/i', $text, $m ) ) {
			foreach ( $m[1] as $stem ) {
				$stem = strtolower( $stem );
				self::$stems[ $stem ] = true;
				// Also record the base name without size, scaled and rotated suffixes.
				self::$stems[ self::base_stem( $stem ) ] = true;
			}
		}
	}

	/**
	 * Strip WordPress size, scaled, rotated and edited suffixes from a stem.
	 *
	 * @param string $stem File name without extension.
	 * @return string
	 */
	private static function base_stem( $stem ) {
		return preg_replace( '/(-\d+x\d+|-scaled|-rotated|-e\d{10,})+$/', '', $stem );
	}

	/**
	 * Whether an attachment's ID or any of its files was seen.
	 *
	 * @param int $id Attachment ID.
	 * @return bool
	 */
	private static function is_used( $id ) {
		if ( isset( self::$ids[ $id ] ) ) {
			return true;
		}
		foreach ( self::stems_for( $id ) as $stem ) {
			if ( isset( self::$stems[ $stem ] ) ) {
				return true;
			}
		}
		return false;
	}

	/**
	 * File stems of an attachment: main file, original upload and every size.
	 *
	 * @param int $id Attachment ID.
	 * @return string[]
	 */
	private static function stems_for( $id ) {
		$names = array();
		$file  = get_post_meta( $id, '_wp_attached_file', true );
		if ( $file ) {
			$names[] = basename( $file );
		}
		$source = get_post_meta( $id, '_tkmo_source_file', true );
		if ( $source ) {
			$names[] = basename( $source );
		}
		$meta = wp_get_attachment_metadata( $id );
		if ( is_array( $meta ) ) {
			if ( ! empty( $meta['file'] ) ) {
				$names[] = basename( $meta['file'] );
			}
			if ( ! empty( $meta['original_image'] ) ) {
				$names[] = basename( $meta['original_image'] );
			}
			if ( ! empty( $meta['sizes'] ) && is_array( $meta['sizes'] ) ) {
				foreach ( $meta['sizes'] as $size ) {
					if ( ! empty( $size['file'] ) ) {
						$names[] = basename( $size['file'] );
					}
				}
			}
		}
		$stems = array();
		foreach ( $names as $n ) {
			$stem = strtolower( pathinfo( $n, PATHINFO_FILENAME ) );
			if ( '' !== $stem ) {
				$stems[] = $stem;
				$stems[] = self::base_stem( $stem );
			}
		}
		return array_unique( $stems );
	}
}
