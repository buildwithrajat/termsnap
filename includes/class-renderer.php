<?php
namespace TermSnap\Frontend;

use TermSnap\Core\Config;
use TermSnap\Core\Image_Resolver;

defined( 'ABSPATH' ) || exit;

final class Renderer {
	public const CONTROLS = array(
		'columns' => array( 3, 1, 6 ),
		'gap' => array( 20, 0, 80 ),
		'radius' => array( 12, 0, 100 ),
		'limit' => array( 12, 1, 100 ),
	);

	public static function labels() {
		return array(
			'columns' => __( 'Columns', 'termsnap' ),
			'gap' => __( 'Gap (px)', 'termsnap' ),
			'radius' => __( 'Corner radius (px)', 'termsnap' ),
			'limit' => __( 'Maximum terms', 'termsnap' ),
		);
	}

	public static function render( $attributes, $content = null, $context = null ) {
		$tax = $attributes['taxonomy'] ?? 'category';
		if ( ! is_string( $tax ) || ! isset( Config::enabled()[ $tax ] ) ) {
			return '';
		}
		$values = array(
			'class'      => Shortcode::classes( $attributes['class'] ?? '' ),
			'show_title' => filter_var( $attributes['show_title'] ?? $attributes['title'] ?? true, FILTER_VALIDATE_BOOLEAN ),
			'link' => filter_var( $attributes['link'] ?? true, FILTER_VALIDATE_BOOLEAN ),
		);
		foreach ( self::CONTROLS as $key => list( $default, $min, $max ) ) {
			$values[ $key ] = min( $max, max( $min, (int) ( $attributes[ $key ] ?? $default ) ) );
		}
		$raw_ids = trim( (string) ( $attributes['ids'] ?? '' ) );
		$ids     = array();
		if ( '' !== $raw_ids ) {
			foreach ( preg_split( '/[\s,]+/', $raw_ids ) as $token ) {
				if ( preg_match( '/^[0-9]+$/D', $token ) && (int) $token > 0 ) {
					$ids[] = (int) $token;
				}
			}
			if ( ! $ids ) {
				return '';
			}
		}

		$values['ids']         = array_values( array_unique( $ids ) );
		$values['images_only'] = filter_var( $attributes['images_only'] ?? false, FILTER_VALIDATE_BOOLEAN );
		$items = self::items( $tax, $values );
		if ( ! $items ) {
			return '';
		}
		wp_enqueue_style( Config::SLUG );
		$style = sprintf( '--ts-cols:%d;--ts-gap:%dpx;--ts-radius:%dpx', $values['columns'], $values['gap'], $values['radius'] );

		return self::view( $items, $style, $values, Config::SHORTCODE === $context, $attributes['template'] ?? '' );
	}

	private static function items( $tax, $values ) {
		$query = array(
			'taxonomy'     => $tax,
			'include'      => $values['ids'],
			'orderby'      => $values['ids'] ? 'include' : 'name',
			'order'        => 'ASC',
			'hide_empty'   => false,
			'hierarchical' => false,
			'number'       => $values['limit'],
			'offset'       => 0,
		);
		// WordPress primes term metadata per batch. Avoid a metadata join for sparse grids.
		if ( $values['images_only'] ) {
			$query['number'] = max( 100, $values['limit'] );
		}

		$fallback = Config::settings()['fallback'];
		$items    = array();
		// A deleted attachment can leave its ID in term meta. Fill those gaps in batches.
		do {
			$terms = get_terms( $query );
			if ( is_wp_error( $terms ) || ! $terms ) {
				break;
			}
			foreach ( $terms as $term ) {
				$image_id = Image_Resolver::get( $term );
				if ( ! $image_id || ! wp_get_attachment_image_src( $image_id, 'medium_large' ) ) {
					if ( $values['images_only'] ) {
						continue;
					}
					$image_id = $fallback && wp_get_attachment_image_src( $fallback, 'medium_large' ) ? $fallback : 0;
				}
				$link = $values['link'] ? get_term_link( $term ) : '';
				$items[] = array(
					'term'     => $term,
					'url'      => is_wp_error( $link ) ? '' : esc_url_raw( $link ),
					'image_id' => $image_id,
				);
				if ( count( $items ) >= $values['limit'] ) {
					return $items;
				}
			}
			$query['offset'] += $query['number'];
		} while ( count( $terms ) === $query['number'] );

		return $items;
	}


	private static function view( $items, $style, $values, $shortcode, $variant ) {
		$templates = array( Config::SLUG . '/grid.php' );
		if ( $shortcode ) {
			array_unshift( $templates, Config::SLUG . '/shortcode-grid.php' );
			// Only simple layout names may select a theme file.
			if ( is_string( $variant ) && preg_match( '/^[a-z0-9][a-z0-9_-]{0,63}$/D', $variant ) ) {
				array_unshift( $templates, Config::SLUG . '/grid-' . $variant . '.php' );
			}
		}
		$template = locate_template( $templates );
		if ( ! $template || ! is_readable( $template ) ) {
			$template = Config::path( 'views/grid.php' );
		}

		ob_start();
		try {
			require $template;
			return ob_get_contents();
		} finally {
			ob_end_clean();
		}
	}
}
