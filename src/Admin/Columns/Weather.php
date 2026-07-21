<?php
/**
 * Defines custom columns for the weather post type in the admin list table.
 *
 * @since 1.0.1
 *
 * @package Admin\Columns
 */
namespace Weather\Admin\Columns;

/**
 * Weather Columns class.
 *
 * @since 1.0.1
 */
class Weather {
	/**
	 * Class constructor.
	 *
	 * @since 1.0.1
	 *
	 * @return void
	 */
	public function __construct() {
        $this->init_hooks();
	}

    /**
     * Initializes hooks.
     *
     * @since 1.0.1
     *
     * @return void
     */
    private function init_hooks() {
        add_filter('manage_weather_posts_columns', [$this, 'add_custom_columns'], 10, 1);
        add_action('manage_weather_posts_custom_column', [$this, 'render_custom_columns'], 10, 2);
    }
    
    /**
     * Adds custom columns to the weather post type list table.
     *
     * @since 1.0.1
     *
     * @param array<string> $columns The existing columns.
     *
     * @return array<string> The modified columns.
     */
    public function add_custom_columns(array $columns): array {
        $columns['weather'] = __('Weather', 'weather');
        return $columns;
    }

    /**
     * Renders custom column content for the weather post type list table.
     *
     * @since 1.0.1
     *
     * @param string $column The column name.
     * @param int    $post_id The current post ID.
     *
     * @return void
     */
    public function render_custom_columns($column, $post_id) {
        if ($column === 'weather') {
            echo esc_html(get_post_meta($post_id, '_weather_type', true));
        }
    }
}
