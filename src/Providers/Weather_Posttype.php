<?php
/**
 * This register the post type to store weather information.
 *
 * @since 1.0.0
 *
 * @package Weather
 */
namespace Weather\Providers;

/**
 * Post Type class.
 *
 * @since 1.0.0
 */
class Weather_Posttype {
	/**
	 * Registers the post type.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public function register() {
		$args = [
			'label'  => 'Weather',
			'description' => 'A post type to store weather information.',
			'author' => true,
			'publicly_queryable' => true,
			'show_in_rest' => true,
			'show_ui' => true,
			'supports' => [ 'title', 'editor', 'custom-fields' ],
		];
		register_post_type( 'weather', $args );
	}
}
