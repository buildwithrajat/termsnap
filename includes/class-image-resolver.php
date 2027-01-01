<?php
namespace TermSnap\Core;

defined( 'ABSPATH' ) || exit;

final class Image_Resolver {
	public static function native( $taxonomy ) {
		return 'product_cat' === $taxonomy && class_exists( 'WooCommerce', false )
			&& taxonomy_exists( 'product_cat' );
	}

	public static function key( $taxonomy ) {
		return self::native( $taxonomy ) ? Config::WC_META_KEY : Config::META_KEY;
	}

	public static function valid( $id, $kb ) {
		if ( ! $id || ! wp_attachment_is_image( $id ) ) {
			return false;
		}
		if ( ! $kb ) {
			return true;
		}
		$data = wp_get_attachment_metadata( $id );
		$file = get_attached_file( $id );
		$size = $data['filesize'] ?? ( $file && is_file( $file ) ? wp_filesize( $file ) : 0 );
		return $size > 0 && $size <= $kb * KB_IN_BYTES;
	}

	public static function get( $term, $fallback = 0 ) {
		$id = absint( get_term_meta( $term->term_id, self::key( $term->taxonomy ), true ) );
		return wp_attachment_is_image( $id ) ? $id : $fallback;
	}
}