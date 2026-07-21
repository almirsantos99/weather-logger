<?php

namespace Weather\Tests\REST;

use Weather\Tests\WeatherTestCase;

class WeatherTest extends WeatherTestCase {
	public function create_user() {
		$user_id = wp_create_user('testuser', 'password', 'test@example.com');
		$user = get_user_by('id', $user_id);
		$user->set_role('administrator');

		wp_set_current_user($user_id);
	}

	public function test_fetch_route_is_registered() {
		$route = '/weather/v1/get';
		$request = new \WP_REST_Request( 'GET', $route );
		$response = rest_do_request( $request );

		$this->assertNotEmpty(rest_get_server()->response_to_data( $response, false ));
	}

	public function test_fetch_route_returns_weather_data() {
		$route = '/weather/v1/get';
		$request = new \WP_REST_Request( 'GET', $route );
		$response = rest_do_request( $request );

		$response_data = rest_get_server()->response_to_data( $response, false );

		$this->assertArrayHasKey( 'dates', $response_data );
		$this->assertArrayHasKey( 'max_pages', $response_data );
		$this->assertArrayHasKey( 'total_posts', $response_data );
		$this->assertArrayHasKey( 'posts_per_page', $response_data );
	}

	public function test_fetch_route_returns_weather_data_with_pagination() {
		$route = '/weather/v1/get';
		$request = new \WP_REST_Request( 'GET', $route );
		$request->set_query_params( [ 'page' => 1, 'per_page' => 5 ] );
		$response = rest_do_request( $request );

		$response_data = rest_get_server()->response_to_data( $response, false );

		$this->assertArrayHasKey( 'dates', $response_data );
		$this->assertArrayHasKey( 'max_pages', $response_data );
		$this->assertArrayHasKey( 'total_posts', $response_data );
		$this->assertArrayHasKey( 'posts_per_page', $response_data );
	}

	public function test_fetch_route_filters_by_location() {
		$route = '/weather/v1/get';
		$request = new \WP_REST_Request( 'GET', $route );
		$request->set_query_params( [ 'location' => 'Austin, TX' ] );
		$response = rest_do_request( $request );

		$response_data = rest_get_server()->response_to_data( $response, false );

		foreach ( $response_data['dates'] as $weather_entry ) {
			$this->assertEquals( 'Austin, TX', $weather_entry['location'] );
		}
	}

	public function test_fetch_route_returns_no_data() {
		// First, we need to delete all weather posts to ensure the response is empty
		$weather_posts = get_posts( [
			'post_type' => 'weather',
			'numberposts' => -1,
			'post_status' => 'any',
		] );

		foreach ( $weather_posts as $post ) {
			wp_delete_post( $post->ID, true );
		}

		$route = '/weather/v1/get';
		$request = new \WP_REST_Request( 'GET', $route );
		$response = rest_do_request( $request );

		$response_data = rest_get_server()->response_to_data( $response, false );

		$this->assertEquals( 'no_weather_data', $response_data['code'] );
	}
}

