<?php
namespace TermSnap\Integrations;

defined( 'ABSPATH' ) || exit;

trait Term_Options {
	private function term_options( $taxonomy ) {
		if ( ! is_admin() && ! did_action( 'elementor/editor/init' ) && ! did_action( 'elementor/preview/init' ) ) {
			return array();
		}
		$terms = get_terms( array(
			'taxonomy'               => $taxonomy,
			'hide_empty'             => false,
			'update_term_meta_cache' => false,
		) );
		if ( is_wp_error( $terms ) ) {
			return array();
		}
		$options = array();
		foreach ( $terms as $term ) {
			$options[ $term->term_id ] = $term->name . ' (' . $term->slug . ')';
		}
		return $options;
	}
}
