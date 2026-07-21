<?php
/**
 * This is the main plugin class that bootstraps everything.
 *
 * @since 1.0.0
 *
 * @package Core
 * @version 1.0.0
 */
namespace Weather\Bootstrap;

/**
 * Bootstrap class.
 *
 * @since 1.0.0
 *
 */
final class Weather {
	/**
	 * @var Weather
	 */
	public static $instance;

	/**
	 * Returns the singleton instance of the Weather.
	 *
	 * @since 1.0.0
	 *
	 * @return Weather
	 */
	public static function instance(): self {
		if ( static::$instance === null ) {
			static::$instance = new static();
		}

		return static::$instance;
	}

	/**
	 * Weather constructor.
	 *
	 * @since 1.0.0
	 */
	private function __construct() {
		$this->init_hooks();
		$this->load_admin_classes();
	}

	/**
	 * Initializes hooks.
	 *
	 * @since 1.0.1
	 *
	 * @return void
	 */
	private function init_hooks() {
		add_action( 'init', [ new \Weather\Providers\Weather_Posttype(), 'register' ] );
		add_action( 'rest_api_init', [ new \Weather\Bootstrap\Routes(), 'register' ] );
		add_action( 'wp_enqueue_scripts', [ new \Weather\Bootstrap\Assets(), 'register_assets' ] );
		add_action( 'wp_enqueue_scripts', [ new \Weather\Bootstrap\Assets(), 'enqueue_css' ] );
		add_action( 'wp_footer', [ new \Weather\Bootstrap\Assets(), 'enqueue_js' ] );
		add_action( 'init', [ new \Weather\Blocks\BlocksProvider(), 'register' ] );
	}

	/**
	 * Loads the admin classes.
	 *
	 * @since 1.0.1
	 *
	 * @return void
	 */
	private function load_admin_classes() {
		new \Weather\Bootstrap\Admin();
	}
}
