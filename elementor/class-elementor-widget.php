<?php
namespace TermSnap\Integrations;

use TermSnap\Core\Config;
use TermSnap\Frontend\Renderer;
use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

final class Elementor_Widget extends \Elementor\Widget_Base {
	use Term_Options;

	public function __construct( $data = array(), $args = null ) {
		// Map the previous comma-separated IDs into the matching taxonomy control.
		if ( ! empty( $data['settings']['ids'] ) ) {
			$key = 'terms_' . ( $data['settings']['taxonomy'] ?? 'category' );
			if ( ! isset( $data['settings'][ $key ] ) ) {
				$data['settings'][ $key ] = array_map( 'strval', wp_parse_id_list( $data['settings']['ids'] ) );
			}
			unset( $data['settings']['ids'] );
		}
		if ( method_exists( get_parent_class( $this ), '__construct' ) ) {
			parent::__construct( $data, $args );
		}
	}

	public function get_name() {
		return Config::SLUG . '-grid';
	}

	public function get_title() {
		return Config::NAME . ' ' . __( 'Grid', 'termsnap' );
	}

	public function get_icon() {
		return 'eicon-gallery-grid';
	}

	public function get_style_depends() {
		return array( Config::SLUG );
	}

	protected function register_controls() {
		$this->start_controls_section( 'grid', array( 'label' => $this->get_title() ) );
		$this->add_control( 'taxonomy', array(
			'label' => __( 'Taxonomy', 'termsnap' ),
			'type' => Controls_Manager::SELECT,
			'options' => Config::enabled(),
			'default' => 'category',
		) );
		foreach ( Config::enabled() as $taxonomy => $label ) {
			$this->add_control( 'terms_' . $taxonomy, array(
				'label'       => __( 'Terms', 'termsnap' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'label_block' => true,
				'options'     => $this->term_options( $taxonomy ),
				'condition'   => array( 'taxonomy' => $taxonomy ),
				'description' => __( 'Search and select terms. Leave empty for all terms.', 'termsnap' ),
				'default'     => array(),
			) );
		}
		$this->add_control( 'images_only', array(
			'label'        => __( 'Only terms with assigned images', 'termsnap' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => '',
		) );
		$this->add_control( 'link', array(
			'label'        => __( 'Link each term to its archive', 'termsnap' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
		) );
		foreach ( Renderer::labels() as $key => $label ) {
			list( $default, $min, $max ) = Renderer::CONTROLS[ $key ];
			$this->add_control( $key, array(
				'label' => $label,
				'type' => Controls_Manager::NUMBER,
				'default' => $default,
				'min' => $min,
				'max' => $max,
			) );
		}
		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$key      = 'terms_' . ( $settings['taxonomy'] ?? 'category' );
		$settings['ids'] = implode( ',', wp_parse_id_list( $settings[ $key ] ?? array() ) );

		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- The grid view escapes each dynamic value.
		echo Renderer::render( $settings );
	}
}
