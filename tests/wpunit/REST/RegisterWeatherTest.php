<?php

use Weather\Tests\WeatherTestCase;

class RegisterWeatherTest extends WeatherTestCase {
    public function create_user() {
		$user_id = wp_create_user('testuser2', 'password2', 'test2@example.com');
		$user = get_user_by('id', $user_id);
		$user->set_role('administrator');

		wp_set_current_user($user_id);
	}

	public function test_save_route_is_registered() {
		$route = '/weather/v1/save';
		$request = new \WP_REST_Request( 'POST', $route );

		$request->set_body_params([
			'location' => 'Austin, TX',
			'date'     => '2024-06-01',
			'weather'  => 'Sunny',
		]);

		$response = rest_do_request( $request );

		$this->assertNotEquals( 404, $response->get_status() );
	}

	public function test_save_route_needs_authentication() {
		$route = '/weather/v1/save';
		$request = new \WP_REST_Request( 'POST', $route );

		$request->set_body_params([
			'location' => 'Austin, TX',
			'date'     => '2024-06-02',
			'weather'  => 'Sunny',
		]);

		$response = rest_do_request( $request );

		$this->assertEquals( 401, $response->get_status() );
	}

	public function test_save_route_returns_correct_create_response() {
		$this->create_user();

		$route = '/weather/v1/save';
		$request = new \WP_REST_Request( 'POST', $route );

		$request->set_body_params([
			'location' => 'Austin, TX',
			'date'     => '2024-06-02',
			'weather'  => 'Sunny',
		]);

		$response = rest_do_request( $request );

		// expected response
		// {
		// 	"code": "weather_created",
		// 	"message": "Weather data created successfully",
		// 	"data": {
		// 		"status": "200",
		// 		"date": "2024-06-02",
		// 		"location": "Austin, TX",
		// 		"weather": "Sunny"
		// 	}
		// }

		$response_data = rest_get_server()->response_to_data( $response, false );

		$this->assertEquals( 200, $response->get_status() );
		$this->assertEquals( 'weather_created', $response_data['code'] );
		$this->assertEquals( 'Weather data created successfully', $response_data['message'] );
		$this->assertEquals( '200', $response_data['data']['status'] );
		$this->assertEquals( '2024-06-02', $response_data['data']['date'] );
		$this->assertEquals( 'Austin, TX', $response_data['data']['location'] );
		$this->assertEquals( 'Sunny', $response_data['data']['weather'] );
	}

	public function test_save_route_returns_correct_update_response() {
		$route = '/weather/v1/save';
		$request = new \WP_REST_Request( 'POST', $route );

		$request->set_body_params([
			'location' => 'Austin, TX',
			'date'     => '2024-06-02',
			'weather'  => 'Sunny',
		]);

		$response = rest_do_request( $request );

		// expected response
		// {
		// 	"code": "weather_updated",
		// 	"message": "Weather data updated successfully",
		// 	"data": {
		// 		"status": "200",
		// 		"date": "2024-06-02",
		// 		"location": "Austin, TX",
		// 		"weather": "Sunny"
		// 	}
		// }

		$response_data = rest_get_server()->response_to_data( $response, false );

		$this->assertEquals( 200, $response->get_status() );
		$this->assertEquals( 'weather_updated', $response_data['code'] );
		$this->assertEquals( 'Weather data updated successfully', $response_data['message'] );
		$this->assertEquals( '200', $response_data['data']['status'] );
		$this->assertEquals( '2024-06-02', $response_data['data']['date'] );
		$this->assertEquals( 'Austin, TX', $response_data['data']['location'] );
		$this->assertEquals( 'Sunny', $response_data['data']['weather'] );
	}

	public function test_save_route_missing_params() {
		$route = '/weather/v1/save';
		$request = new \WP_REST_Request( 'POST', $route );

		$request->set_body_params([
			'location' => 'Austin, TX',
			// date is missing
			'weather'  => 'Sunny',
		]);

		$response = rest_do_request( $request );

		$this->assertEquals( 400, $response->get_status() );
	}

	public function test_save_route_wrong_weather() {
		$route = '/weather/v1/save';
		$request = new \WP_REST_Request( 'POST', $route );

		$request->set_body_params([
			'location' => 'Austin, TX',
			'date'     => '2024-06-02',
			'weather' => 'This should cause an error',
		]);

		$response = rest_do_request( $request );

		$this->assertEquals( 400, $response->get_status() );
	}
}
