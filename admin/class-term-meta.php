<?php
namespace TermSnap\Admin;

use TermSnap\Core\Config;
use TermSnap\Core\Image_Resolver;

defined( 'ABSPATH' ) || exit;

final class Term_Meta {
	public static function native( $tax ) {
		return Image_Resolver::native( $tax );
	}

	public static function register() {
		foreach ( Config::enabled() as $tax => $label ) {
			add_filter( "manage_edit-{$tax}_columns", array( self::class, 'shortcode_heading' ), 20 );
			add_filter( "manage_{$tax}_custom_column", array( self::class, 'shortcode_cell' ), 20, 3 );
			if ( self::native( $tax ) ) {
				continue;
			}
			add_action( $tax . '_add_form_fields', array( self::class, 'field' ) );
			add_action( $tax . '_edit_form_fields', array( self::class, 'field' ) );
			add_action( 'created_' . $tax, array( self::class, 'save' ) );
			add_action( 'edited_' . $tax, array( self::class, 'save' ) );
			add_filter( "manage_edit-{$tax}_columns", static function ( $columns ) {
				$columns[ Config::META_KEY ] = __( 'Image', 'termsnap' );
				return $columns;
			} );
			add_filter( "manage_{$tax}_custom_column", static function ( $html, $column, $id ) use ( $tax ) {
				if ( Config::META_KEY === $column ) {
					return wp_get_attachment_image( get_term_meta( $id, Image_Resolver::key( $tax ), true ), array( 48, 48 ) );
				}
				return $html;
			}, 10, 3 );
		}
	}

	public static function shortcode_heading( $columns ) {
		$columns[ Config::IMAGE_SHORTCODE ] = __( 'Image shortcode', 'termsnap' );
		return $columns;
	}

	public static function shortcode_cell( $html, $column, $id ) {
		if ( Config::IMAGE_SHORTCODE !== $column ) {
			return $html;
		}
		$term = get_term( $id );
		if ( ! ( $term instanceof \WP_Term ) || ! Image_Resolver::get( $term ) ) {
			return '&mdash;';
		}
		$code = sprintf( '[%s %d]', Config::SLUG, $term->term_id );
		ob_start();
		require Config::path( 'admin/views/shortcode-cell.php' );
		return ob_get_clean();
	}

	public static function field( $term ) {
		if ( ! current_user_can( 'upload_files' ) ) {
			return;
		}
		$edit = $term instanceof \WP_Term;
		$id = $edit ? Image_Resolver::get( $term ) : 0;
		require Config::path( 'admin/views/term-field.php' );
	}

	public static function picker( $name, $id ) {
		$field_name = (string) $name;
		$image_id   = absint( $id );
		$limit      = Config::settings()['limit'];
		require Config::path( 'admin/views/image-picker.php' );
	}

	public static function save( $id ) {
		if ( ! isset( $_POST[ Config::PREFIX . 'nonce' ], $_POST[ Config::META_KEY ] )
			|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ Config::PREFIX . 'nonce' ] ) ), Config::PREFIX . 'save_image' )
			|| ! current_user_can( 'edit_term', $id ) || ! current_user_can( 'upload_files' ) ) {
			return;
		}
		$image = absint( $_POST[ Config::META_KEY ] );
		$key = Image_Resolver::key( get_term( $id )->taxonomy );
		if ( ! $image ) {
			delete_term_meta( $id, $key );
		} elseif ( current_user_can( 'read_post', $image ) && Image_Resolver::valid( $image, Config::settings()['limit'] ) ) {
			update_term_meta( $id, $key, $image );
		} else {
			wp_die( esc_html__( 'Term saved but image rejected. Check image size and permissions.', 'termsnap' ) );
		}
	}
}
