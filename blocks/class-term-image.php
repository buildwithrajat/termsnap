<?php
namespace TermSnap\Integrations;

use TermSnap\Core\Config;
use TermSnap\Frontend\Shortcode;
use TermSnap\Core\Image_Resolver;

defined( 'ABSPATH' ) || exit;

final class Term_Image {
	public static function register() {
		$name   = Config::SLUG . '/term-image';
		$handle = Config::SLUG . '-term-image';
		$api    = version_compare( get_bloginfo( 'version' ), '6.3', '>=' ) ? 3 : 2;
		$attrs  = array(
			'taxonomy'  => array( 'type' => 'string', 'default' => 'category' ),
			'termId'    => array( 'type' => 'integer', 'default' => 0 ),
			'showTitle' => array( 'type' => 'boolean', 'default' => true ),
			'link'      => array( 'type' => 'boolean', 'default' => true ),
			'size'      => array( 'type' => 'string', 'default' => 'medium' ),
		);

		$data = array(
			'name'       => $name,
			'apiVersion' => $api,
			'attributes' => $attrs,
			'path'       => '/' . Config::SLUG . '/v1/terms',
			'taxonomies' => Config::enabled(),
			'title'      => Config::NAME . ' ' . __( 'Term Image', 'termsnap' ),
			'taxonomy'   => __( 'Taxonomy', 'termsnap' ),
			'term'       => __( 'Search terms', 'termsnap' ),
			'showTitle'  => __( 'Show title', 'termsnap' ),
			'link'       => __( 'Link to term archive', 'termsnap' ),
			'size'       => __( 'Image size', 'termsnap' ),
			'sizes'      => self::sizes(),
			'choose'     => __( 'Choose a taxonomy and term in the block settings.', 'termsnap' ),
			'empty'      => __( 'Check the selected term and assign a term or fallback image.', 'termsnap' ),
			'error'      => __( 'Could not load terms. Check your permissions or try again.', 'termsnap' ),
		);
		wp_register_script( $handle, Config::asset_url( 'blocks/term-image.js' ), array( 'wp-api-fetch', 'wp-blocks', 'wp-element', 'wp-components', 'wp-block-editor', 'wp-server-side-render' ), Config::VERSION, true );
		wp_add_inline_script( $handle, 'window.termSnapImage=' . wp_json_encode( $data, JSON_HEX_TAG ) . ';', 'before' );
		register_block_type( $name, array(
			'api_version'     => $api,
			'attributes'      => $attrs,
			'editor_script'   => $handle,
			'editor_style'    => Config::SLUG,
			'render_callback' => array( self::class, 'render' ),
		) );
	}

	public static function sizes() {
		return array(
			'thumbnail' => __( 'Thumbnail', 'termsnap' ),
			'medium'    => __( 'Medium', 'termsnap' ),
			'large'     => __( 'Large', 'termsnap' ),
			'full'      => __( 'Full size', 'termsnap' ),
		);
	}

	public static function routes() {
		register_rest_route( Config::SLUG . '/v1', '/terms', array(
			'methods'             => \WP_REST_Server::READABLE,
			'permission_callback' => static function () {
				return current_user_can( 'edit_posts' ) || current_user_can( 'edit_pages' ) || current_user_can( 'edit_theme_options' );
			},
			'args'                => array(
				'taxonomy' => array( 'type' => 'string', 'required' => true ),
				'search'   => array( 'type' => 'string', 'default' => '' ),
				'include'  => array( 'type' => 'string', 'default' => '' ),
				'selected' => array( 'type' => 'integer', 'default' => 0 ),
			),
			'callback'            => array( self::class, 'terms' ),
		) );
	}

	public static function terms( $request ) {
		$tax = $request['taxonomy'];
		if ( ! isset( Config::enabled()[ $tax ] ) ) {
			return array();
		}
		$terms = get_terms( array(
			'taxonomy'               => $tax,
			'search'                 => sanitize_text_field( $request['search'] ),
			'hide_empty'             => false,
			'hierarchical'           => false,
			'number'                 => 30,
			'update_term_meta_cache' => false,
		) );
		if ( is_wp_error( $terms ) ) {
			return $terms;
		}
		if ( $request['selected'] ) {
			$terms[] = get_term( absint( $request['selected'] ), $tax );
		}
		// Keep selected labels available even when the current search excludes them.
		$selected = array_slice( wp_parse_id_list( $request['include'] ), 0, 100 );
		$missing  = array_diff( array_filter( $selected ), wp_list_pluck( $terms, 'term_id' ) );
		if ( $missing ) {
			$extra = get_terms( array(
				'taxonomy'               => $tax,
				'include'                => $missing,
				'hide_empty'             => false,
				'update_term_meta_cache' => false,
			) );
			if ( ! is_wp_error( $extra ) ) {
				$terms = array_merge( $terms, $extra );
			}
		}
		$options = array();
		foreach ( $terms as $term ) {
			if ( $term instanceof \WP_Term ) {
				$options[ $term->term_id ] = array(
					'value' => (string) $term->term_id,
					'label' => $term->name . ' (' . $term->slug . ')',
				);
			}
		}
		return array_values( $options );
	}

	public static function render( $attributes ) {
		$tax = $attributes['taxonomy'];
		if ( ! isset( Config::enabled()[ $tax ] ) || $attributes['termId'] < 1 ) {
			return '';
		}
		$term = get_term( $attributes['termId'], $tax );
		if ( ! ( $term instanceof \WP_Term ) ) {
			return '';
		}
		$id         = Image_Resolver::get( $term, Config::settings()['fallback'] );
		$size       = isset( self::sizes()[ $attributes['size'] ] ) ? $attributes['size'] : 'medium';
		$show_title = $attributes['showTitle'];
		$classes    = Shortcode::classes( $attributes['class'] ?? '' );
		$url        = $attributes['link'] ? get_term_link( $term ) : '';
		if ( is_wp_error( $url ) ) {
			$url = '';
		}
		if ( ! wp_get_attachment_image_src( $id, $size ) ) {
			return '';
		}
		wp_enqueue_style( Config::SLUG );
		$template = locate_template( Config::SLUG . '/term-image.php' );
		ob_start();
		try {
			require $template && is_readable( $template ) ? $template : Config::path( 'views/term-image.php' );
			return ob_get_contents();
		} finally {
			ob_end_clean();
		}
	}
}
