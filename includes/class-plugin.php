<?php
namespace TermSnap\Core;

use TermSnap\Admin\Settings_Page;
use TermSnap\Admin\Term_Meta;
use TermSnap\Frontend\Shortcode;
use TermSnap\Integrations\Gutenberg_Block;
use TermSnap\Integrations\Term_Image;
use TermSnap\Integrations\Elementor_Widget;
use TermSnap\Integrations\Elementor_Term_Image;

defined( 'ABSPATH' ) || exit;

final class Plugin {
	private static $instance;

	public static function boot() {
		if ( ! self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( 'init', array( $this, 'register' ), 99 );
		add_action( 'rest_api_init', array( Term_Image::class, 'routes' ) );
		if ( is_admin() ) {
			new Settings_Page();
			add_action( 'admin_init', array( Term_Meta::class, 'register' ) );
		}
		if ( did_action( 'elementor/loaded' ) ) {
			$this->connect_elementor();
		} else {
			add_action( 'elementor/loaded', array( $this, 'connect_elementor' ) );
		}
	}

	public function connect_elementor() {
		add_action( 'elementor/widgets/register', array( $this, 'register_widget' ) );
	}

	public function register_widget( $manager ) {
		if ( ! did_action( 'elementor/loaded' ) || ! is_object( $manager )
			|| ! is_callable( array( $manager, 'register' ) )
			|| ! class_exists( '\Elementor\Widget_Base' )
			|| ! class_exists( '\Elementor\Controls_Manager' ) ) {
			return;
		}
		require_once Config::path( 'elementor/trait-term-options.php' );
		require_once Config::path( 'elementor/class-elementor-widget.php' );
		require_once Config::path( 'elementor/class-elementor-term-image.php' );
		$manager->register( new Elementor_Term_Image() );
		$manager->register( new Elementor_Widget() );
	}

	public function register() {
		wp_register_style( Config::SLUG, Config::asset_url( 'assets/css/frontend.css' ), array(), Config::VERSION );
		Shortcode::register();
		Gutenberg_Block::register();
		Term_Image::register();
	}
}
