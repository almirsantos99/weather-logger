<?php
/**
 * Class GetWeather is responsible for fetching weather data based on the provided parameters.
 * It constructs a WP_Query to retrieve weather posts and formats the data for the response.
 * 
 * @since 1.0.1
 * 
 * @package UseCases
 */
namespace Weather\UseCases;

class GetWeather {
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
        $posts_per_page = 10; // Adjust as needed

        $query_args = $this->prepare( $request_params, $posts_per_page );

        $weather_posts = new \WP_Query( $query_args );

        if( ! $weather_posts->have_posts() ) {
            return [ 'code' => 'no_weather_data', 'message' => 'Sorry, no weather data found.', 'data' => [ 'status' => '404' ] ];
        }

        $data = [];
        foreach ( $weather_posts->posts as $post ) {
            $date     = get_post_meta( $post->ID, '_weather_date', true );
            $location = get_post_meta( $post->ID, '_weather_location', true );
            $weather  = get_post_meta( $post->ID, '_weather_type', true );

            $data['dates'][] = [
                'date'     => $date,
                'location' => ucfirst($location),
                'weather'  => ucfirst($weather),
            ];
        }

        $data['max_pages'] = $weather_posts->max_num_pages; // Include max pages for pagination
        $data['total_posts'] = $weather_posts->found_posts; // Include total posts for pagination
        $data['posts_per_page'] = $posts_per_page; // Include posts per page for pagination

        
        return $data;
    }
    
    /**
     * Prepare query arguments
     * 
     * @since 1.0.1
     * 
     * @param array<string> $request_params
     * @param int $posts_per_page
     * 
     * @return array<mixed>
     */
    private function prepare( array $request_params, int $posts_per_page ): array {
        $query_args = [
            'post_type'      => 'weather',
            'posts_per_page' => $posts_per_page, // Adjust as needed
            'post_status'    => 'publish',
            'meta_query'     => [
                'relation' => 'AND',
                'weather_date_clause' => [
                    'key'     => '_weather_date',
                    'compare' => 'EXISTS',
                ],
                'weather_location_clause' => [
                    'key'     => '_weather_location',
                    'compare' => 'EXISTS',
                ],
            ],
            'orderby' => [
                'weather_date_clause'     => 'DESC',
                'weather_location_clause' => 'ASC',
            ],
        ];

        if ( !empty( $request_params['date'] ) ) {
            $query_args['meta_query'][] = [
                'key'     => '_weather_date',
                'value'   => esc_sql( sanitize_text_field( $request_params['date'] ) ),
                'compare' => '=',
            ];
        }

        if ( !empty( $request_params['location'] ) ) {
            $query_args['meta_query'][] = [
                'key'     => '_weather_location',
                'value'   => esc_sql( sanitize_text_field( $request_params['location'] ) ),
                'compare' => 'LIKE',
            ];
        }

        if( !empty( $request_params['weather'] ) ) {
            $query_args['meta_query'][] = [
                'key'     => '_weather_type',
                'value'   => esc_sql( sanitize_text_field( $request_params['weather'] ) ),
                'compare' => 'LIKE',
            ];
        }

        if( !empty( $request_params['page'] ) ) {
            $query_args['paged'] = (int) $request_params['page'];
        }

        return $query_args;
    }
}