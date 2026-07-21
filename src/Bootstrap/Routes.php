<?php
/**
 * Registers REST routes for weather data.
 * 
 * @since 1.0.1
 * 
 * @package Bootstrap
 */
namespace Weather\Bootstrap;

class Routes {
    /**
     * Registers REST routes.
     *
     * @since 1.0.1
     *
     * @return void
     */
	public function register() {
		register_rest_route(
			'weather/v1',
			'/get',
			[
				'methods'  => 'GET',
				'callback' => [ new \Weather\Controllers\WeatherController, 'fetch' ],
				'permission_callback' => '__return_true'
			]
		);

		register_rest_route(
			'weather/v1',
			'/save',
			[
				'methods'  => 'POST',
				'callback' => [ new \Weather\Controllers\WeatherController, 'save' ],
				'permission_callback' => [ $this, 'permission_callback' ]
			]
		);
	}

	/**
	 * Permission callback for REST endpoints.
	 *
	 * @since 1.0.0
	 *
	 * @return bool
	 */
	public function permission_callback() {
        // I could separate the permission callbacks in a middleware
        // but since it's a extremely simple validation, I'm creating it here.
		return current_user_can( 'edit_posts' );
	}
}
