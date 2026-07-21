<?php
/**
 * This it's a block provider for the weather blocks.
 * 
 * @since 1.0.1
 * 
 * @package Weather\Blocks
 */

namespace Weather\Blocks;

/**
 * Block provider class.
 *
 * @since 1.0.1
 */
class BlocksProvider {
    /**
     * Registers the blocks.
     *
     * @since 1.0.1
     *
     * @return void
     */
    public function register() {    
        register_block_type( plugin_dir_path(WEATHER_FILE) . '/build/form-insert-weather' );
		register_block_type( plugin_dir_path(WEATHER_FILE) . '/build/weather-display' );
    }
}
