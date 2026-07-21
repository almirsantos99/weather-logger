<?php
/**
 * This class is responsible for registering the REST routes.
 * 
 * @since 1.0.1
 * 
 * @package Controllers
 */
namespace Weather\Controllers;

class WeatherController {
	/**
	 * Fetch weather data.
	 *
	 * @since 1.0.1
	 *
	 * @param \WP_REST_Request $request
	 *
	 * @return \WP_REST_Response
	 */
	public function fetch( \WP_REST_Request $request ): \WP_REST_Response {
		try {
			$request_params = $request->get_params();

			$response = ( new \Weather\UseCases\GetWeather() )->execute( $request_params );

			return new \WP_REST_Response( $response, $response['data']['status'] ?? 200 );
		} catch ( \Exception $e ) {
			return new \WP_REST_Response( [ 'code' => 'weather_fetch_error', 'message' => 'Error fetching weather data', 'data' => [ 'status' => '500' ] ], 500 );
		}
	}

	/**
	 * Save weather data.
	 *
	 * @since 1.0.1
	 *
	 * @param \WP_REST_Request $request
	 *
	 * @return \WP_REST_Response
	 */
	public function save( \WP_REST_Request $request ): \WP_REST_Response {
        try {
			$request_params = $request->get_params();

			$response = ( new \Weather\UseCases\RegisterWeather() )->execute( $request_params );

			return new \WP_REST_Response( $response, $response['data']['status'] );
		} catch ( \Exception $e ) {
			return new \WP_REST_Response( [ 'code' => 'weather_save_error', 'message' => 'Error saving weather data', 'data' => [ 'status' => '500' ] ], 500 );
		}
	}
}
