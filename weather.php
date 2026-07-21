<?php
/**
 * Plugin Name: Weather Logger
 * Plugin URI: https://github.com/almirsantos99/weather-logger
 * Description: A WordPress plugin for logging weather data with OOP architecture, REST API endpoints, and Gutenberg blocks.
 * Version: 1.0.1
 * Author: Almir Santos
 * Author URI: https://almirsantos99.com/
 * Text Domain: weather
 * Namespace: Weather
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'WEATHER_FILE' ) ) {
	define( 'WEATHER_FILE', __FILE__ );
}

require_once __DIR__ . '/vendor/autoload.php';

// Load Weather Logger Plugin.
function weather_activate() {
	Weather\Bootstrap\Weather::instance();
}
add_action( 'plugins_loaded', 'weather_activate' );
