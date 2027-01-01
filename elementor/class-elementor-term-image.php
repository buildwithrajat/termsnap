<?php
namespace TermSnap\Integrations;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Css_Filter;
use Elementor\Group_Control_Typography;
use TermSnap\Core\Config;

defined( 'ABSPATH' ) || exit;

final class Elementor_Term_Image extends \Elementor\Widget_Base {
	use Term_Options;

	public function get_name() {
		return Config::SLUG . '-term-image';
	}

	public function get_title() {
		return Config::NAME . ' ' . __( 'Term Image', 'termsnap' );
	}

	public function get_icon() {
		return 'eicon-image';
	}

	public function get_style_depends() {
		return array( Config::SLUG );
	}

	protected function register_controls() {
		$taxonomies = Config::enabled();
		$this->start_controls_section( 'content_settings', array( 'label' => $this->get_title() ) );
		$this->add_control( 'taxonomy', array(
			'label'   => __( 'Taxonomy', 'termsnap' ),
			'type'    => Controls_Manager::SELECT2,
			'options' => $taxonomies,
			'default' => isset( $taxonomies['category'] ) ? 'category' : array_key_first( $taxonomies ),
		) );
		foreach ( $taxonomies as $taxonomy => $label ) {
			$this->add_control( 'term_' . $taxonomy, array(
				'label'       => __( 'Term', 'termsnap' ),
				'type'        => Controls_Manager::SELECT2,
				'label_block' => true,
				'options'     => $this->term_options( $taxonomy ),
				'condition'   => array( 'taxonomy' => $taxonomy ),
			) );
		}
		$this->add_control( 'image_size', array(
			'label'   => __( 'Image size', 'termsnap' ),
			'type'    => Controls_Manager::SELECT,
			'options' => Term_Image::sizes(),
			'default' => 'medium',
		) );
		$this->add_control( 'show_title', array(
			'label'   => __( 'Show title', 'termsnap' ),
			'type'    => Controls_Manager::SWITCHER,
			'default' => 'yes',
		) );
		$this->add_control( 'link', array(
			'label'   => __( 'Link to term archive', 'termsnap' ),
			'type'    => Controls_Manager::SWITCHER,
			'default' => 'yes',
		) );
		$this->end_controls_section();
		$this->style_controls();
	}

	private function dimensions( $name, $label, $selector, $property ) {
		$this->add_responsive_control( $name, array(
			'label'      => $label,
			'type'       => Controls_Manager::DIMENSIONS,
			'size_units' => array( 'px', '%', 'em' ),
			'selectors'  => array( $selector => $property . ': {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
		) );
	}

	private function slider( $name, $label, $selector, $property ) {
		$this->add_responsive_control( $name, array(
			'label'      => $label,
			'type'       => Controls_Manager::SLIDER,
			'size_units' => array( 'px', '%', 'em', 'vw' ),
			'range'      => array( 'px' => array( 'min' => 0, 'max' => 1200 ) ),
			'selectors'  => array( $selector => $property . ': {{SIZE}}{{UNIT}};' ),
		) );
	}

	private function style_controls() {
		$box   = '{{WRAPPER}} .termsnap-image';
		$image = $box . ' img';
		$title = $box . ' span';
		$this->start_controls_section( 'layout_style', array(
			'label' => __( 'Layout', 'termsnap' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		) );
		$this->add_responsive_control( 'alignment', array(
			'label'     => __( 'Alignment', 'termsnap' ),
			'type'      => Controls_Manager::CHOOSE,
			'options'   => array(
				'left'   => array( 'title' => __( 'Left', 'termsnap' ), 'icon' => 'eicon-text-align-left' ),
				'center' => array( 'title' => __( 'Center', 'termsnap' ), 'icon' => 'eicon-text-align-center' ),
				'right'  => array( 'title' => __( 'Right', 'termsnap' ), 'icon' => 'eicon-text-align-right' ),
			),
			'selectors' => array( $box => 'text-align: {{VALUE}};' ),
		) );
		$this->dimensions( 'box_padding', __( 'Padding', 'termsnap' ), $box, 'padding' );
		$this->dimensions( 'box_margin', __( 'Margin', 'termsnap' ), $box, 'margin' );
		$this->add_group_control( Group_Control_Background::get_type(), array( 'name' => 'card_background', 'selector' => $box ) );
		$this->end_controls_section();

		$this->start_controls_section( 'image_style', array(
			'label' => __( 'Image', 'termsnap' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		) );
		$this->slider( 'image_width', __( 'Width', 'termsnap' ), $image, 'width' );
		$this->slider( 'image_max_width', __( 'Maximum width', 'termsnap' ), $image, 'max-width' );
		$this->slider( 'image_height', __( 'Height', 'termsnap' ), $image, 'height' );
		$this->add_responsive_control( 'image_fit', array(
			'label'     => __( 'Object fit', 'termsnap' ),
			'type'      => Controls_Manager::SELECT,
			'options'   => array(
				'cover'   => __( 'Cover', 'termsnap' ),
				'contain' => __( 'Contain', 'termsnap' ),
				'fill'    => __( 'Fill', 'termsnap' ),
				'none'    => __( 'None', 'termsnap' ),
			),
			'selectors' => array( $image => 'object-fit: {{VALUE}};' ),
		) );
		$this->add_group_control( Group_Control_Border::get_type(), array( 'name' => 'image_border', 'selector' => $image ) );
		$this->dimensions( 'image_radius', __( 'Corner radius', 'termsnap' ), $image, 'border-radius' );
		$this->add_group_control( Group_Control_Box_Shadow::get_type(), array( 'name' => 'image_shadow', 'selector' => $image ) );
		$this->start_controls_tabs( 'image_states' );
		foreach ( array( 'normal' => __( 'Normal', 'termsnap' ), 'hover' => __( 'Hover', 'termsnap' ) ) as $state => $label ) {
			$selector = 'hover' === $state ? $box . ':hover img' : $image;
			$this->start_controls_tab( 'image_' . $state, array( 'label' => $label ) );
			$this->add_control( 'opacity_' . $state, array(
				'label'     => __( 'Opacity', 'termsnap' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => array( 'px' => array( 'min' => 0, 'max' => 1, 'step' => 0.01 ) ),
				'selectors' => array( $selector => 'opacity: {{SIZE}};' ),
			) );
			$this->add_group_control( Group_Control_Css_Filter::get_type(), array( 'name' => 'filters_' . $state, 'selector' => $selector ) );
			$this->end_controls_tab();
		}
		$this->end_controls_tabs();
		$this->end_controls_section();

		$this->start_controls_section( 'title_style', array(
			'label'     => __( 'Title', 'termsnap' ),
			'tab'       => Controls_Manager::TAB_STYLE,
			'condition' => array( 'show_title' => 'yes' ),
		) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'term_typography', 'selector' => $title ) );
		$this->add_control( 'title_color', array(
			'label'     => __( 'Color', 'termsnap' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => array( $title => 'color: {{VALUE}};' ),
		) );
		$this->add_control( 'title_hover', array(
			'label'     => __( 'Hover color', 'termsnap' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => array( $box . ':hover span' => 'color: {{VALUE}};' ),
		) );
		$this->slider( 'title_spacing', __( 'Spacing', 'termsnap' ), $title, 'margin-top' );
		$this->dimensions( 'title_padding', __( 'Padding', 'termsnap' ), $title, 'padding' );
		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$taxonomy = $settings['taxonomy'] ?? '';
		$html = Term_Image::render( array(
			'taxonomy'  => $taxonomy,
			'termId'    => absint( $settings[ 'term_' . $taxonomy ] ?? 0 ),
			'size'      => $settings['image_size'] ?? 'medium',
			'showTitle' => 'yes' === ( $settings['show_title'] ?? 'yes' ),
			'link'      => 'yes' === ( $settings['link'] ?? 'yes' ),
		) );
		if ( ! $html && \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
			esc_html_e( 'Choose a term with an image or set a fallback image in TermSnap settings.', 'termsnap' );
			return;
		}
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the shared term image template.
		echo $html;
	}
}
