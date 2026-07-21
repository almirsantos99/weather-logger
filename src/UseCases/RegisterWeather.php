<?php
/**
 * This class is responsible for registering the weather data in the database.
 * 
 * @since 1.0.1
 * 
 * @package UseCases
 */
namespace Weather\UseCases;

class RegisterWeather {
	/**
	 * Execute
	 *
	 * @since 1.0.1
	 *
	 * @param array<string> $request_params
	 *
	 * @return array<mixed>
	*/
    public function execute( array $request_params ): array {
		// Validate required parameters
		if ( empty( $request_params['date'] ) || empty( $request_params['location'] ) || empty( $request_params['weather'] ) ) {
			return [ 'code' => 'missing_params', 'message' => 'Missing required parameters.', 'data' => [ 'status' => '400' ]  ];
		}

        $params = $this->prepare( $request_params );

		// Validate weather type against a predefined list of acceptable values
		$weather_list = [ 'hail', 'hurricane', 'overcast', 'rain', 'snow', 'sunny', 'thunderstorm', 'tornado' ];
		if ( ! in_array( strtolower( $params['weather'] ), $weather_list, true ) ) {
			return [ 'code' => 'invalid_weather', 'message' => 'Invalid weather type provided.', 'data' => [ 'status' => '400' ] ];
		}

		$response_data = $this->save( $params );

		return $response_data;
	}
	
	/**
	 * Create or update weather data
	 * 
	 * @since 1.0.1
	 * 
	 * @param array<string> $params
	 * 
	 * @return array<mixed>
	 */
	private function save( array $params ): array {
		$date     = $params['date'];
		$location = $params['location'];
		$weather  = $params['weather'];

		// Verify if a post with the same date and location already exists to prevent duplicates
		$existing_posts = new \WP_Query( [
			'post_type'  => 'weather',
			'post_status' => 'publish',
			'meta_query' => [
				'relation' => 'AND',
				[
					'key'     => '_weather_date',
					'value'   => $date,
					'compare' => '=',
				],
				[
					'key'     => '_weather_location',
					'value'   => $location,
					'compare' => '=',
				],
			],
		] );

		// If a post already exists, update it instead of creating a new one
		if ( $existing_posts->have_posts() ) {
			$post_id = $existing_posts->posts[0]->ID; // Get the ID of the existing post

			wp_update_post( [
				'ID'         => $post_id,
				'post_title' => "$location - $date",
				'meta_input' => [
					'_weather_date'     => $date,
					'_weather_location' => $location,
					'_weather_type'     => $weather,
				],
			] );

			$response_data = [ 
				'code' => 'weather_updated', 
				'message' => 'Weather data updated successfully', 
				'data' => [ 
					'status' => '200', 
					'date' => $date,
					'location' => ucfirst($location),
					'weather' => ucfirst($weather),
				] 
			];

			return $response_data;
		}

		// Create a new post of type 'weather'
		$post_id = wp_insert_post( [
			'post_type'   => 'weather',
			'post_status' => 'publish',
			'post_title'  => "$location - $date",
			'meta_input'  => [
				'_weather_date'     => $date,
				'_weather_location' => $location,
				'_weather_type'     => $weather,
			],
		] );

		$response_data = [ 
			'code' => 'weather_created', 
			'message' => 'Weather data created successfully', 
			'data' => [ 
				'status' => '200', 
				'date' => $date, 
				'location' => ucfirst($location), 
				'weather' => ucfirst($weather) 
			] 
		];

        return $response_data;
    }
    
    /**
     * Prepare query arguments
     * 
     * @since 1.0.1
     * 
     * @param array<string> $request_params
     * 
     * @return array<mixed>
     */
    private function prepare( array $request_params ): array {
        // sanitize_text_field and esc_sql can be used here to sanitize the input data before saving to the database
		$date     = esc_sql( sanitize_text_field( $request_params['date'] ) );
		$location = esc_sql( sanitize_text_field( $request_params['location'] ) );
		$weather  = esc_sql( sanitize_text_field( $request_params['weather'] ) );

		// Convert date to a standard format if needed, for example, to 'Y-m-d'
		$date = new \DateTime( $date );
		$date = $date->format( 'Y-m-d' );

        return [
            'date'     => $date,
            'location' => $location,
            'weather'  => $weather,
        ];
    }
}