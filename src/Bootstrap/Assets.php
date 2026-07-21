<?php
/**
 * Defines and enqueues the assets and localized JS variables.
 *
 * @since 1.0.0
 *
 * @package Core
 */
namespace Weather\Bootstrap;

/**
 * Assets class.
 *
 * @since 1.0.0
 */
class Assets {
	/**
	 * Registers assets.
	 *
	 * @since 1.0.1
	 *
	 * @return void
	 */
	public function register_assets() {
		$this->register_weather_css();
		$this->register_weather_js();
	}

	/**
	 * Enqueues css.
	 *
	 * @since 1.0.1
	 *
	 * @return void
	 */
	public function enqueue_css() {
		$this->enqueue_weather_css();
	}

	/**
	 * Enqueues js.
	 *
	 * @since 1.0.1
	 *
	 * @return void
	 */
	public function enqueue_js() {
		$this->enqueue_weather_js();
	}

	/**
	 * Registers weather CSS.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	protected function register_weather_css() {
		wp_register_style( 'weather-style', plugin_dir_url( WEATHER_FILE ) . 'assets/css/style.css' );
	}

	/**
	 * Enqueues weather CSS.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	protected function enqueue_weather_css() {
		wp_enqueue_style( 'weather-style' );
	}

	/**
	 * Registers weather JS.
	 *
	 * @since 1.0.1
	 *
	 * @return void
	 */
	protected function register_weather_js() {
		wp_register_script( 'weather-js', plugin_dir_url( WEATHER_FILE ) . 'assets/js/weather.js', array( 'jquery' ), null, true );
	}

	/**
	 * Enqueues weather JS and localizes variables.
	 *
	 * @since 1.0.1
	 *
	 * @return void
	 */
	protected function enqueue_weather_js() {
		wp_enqueue_script( 'weather-js' );

		$save_weather_endpoint = rest_url( 'weather/v1/save' );
		$get_weather_endpoint  = rest_url( 'weather/v1/get' );

		wp_localize_script(
			'weather-js',
			'weather',
			array(
				'saveWeatherEndpoint' 	=> $save_weather_endpoint,
				'getWeatherEndpoint'  	=> $get_weather_endpoint,
				'nonce'					=> wp_create_nonce( 'wp_rest' ),
			)
		);
	}
}
