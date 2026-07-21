<?php
/**
 * This defines the post type fields to admin.
 *
 * @since 1.0.1
 *
 * @package Admin
 */
namespace Weather\Admin\Post_Types;

/**
 * Weather Post class.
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
        add_action('add_meta_boxes', [$this, 'register_meta_boxes']);
        add_action('save_post_weather', [$this, 'save_meta_box_data']);
    }

    /**
     * Registers meta boxes for the weather post type.
     *
     * @since 1.0.1
     *
     * @return void
     */
    public function register_meta_boxes() {
        add_meta_box(
            'weather_details',
            'Weather Details',
            [$this, 'render_weather_meta_box'],
            'weather',
            'normal',
            'default'
        );
    }

    /**
     * Renders the meta box for weather details.
     *
     * @since 1.0.1
     *
     * @param \WP_Post $post The current post object.
     *
     * @return void
     */
    public function render_weather_meta_box( \WP_Post $post) {
        $weather  = get_post_meta($post->ID, '_weather_type', true);
        $date     = get_post_meta($post->ID, '_weather_date', true);
        $location = get_post_meta($post->ID, '_weather_location', true);

        wp_nonce_field('save_weather_meta', 'weather_meta_nonce'); ?>
        
        <div style="display: flex; gap: 20px;">
            <p>
                <label><strong><?php _e('Location', 'weather'); ?></strong></label><br>
                <input type="text" name="weather_location" value="<?php echo esc_attr($location); ?>" style="width: 250px;">
            </p>

            <p>
                <label><strong><?php _e('Weather', 'weather'); ?></strong></label><br>
                <input type="text" name="weather_type" value="<?php echo esc_attr($weather); ?>" style="width: 250px;">
            </p>
    
            <p>
                <label><strong><?php _e('Date', 'weather'); ?></strong></label><br>
                <input type="date" name="weather_date" value="<?php echo esc_attr($date); ?>" style="width: 250px;">
            </p>
        </div>

        <?php
    }

    /**
     * Saves the meta box data when the post is saved.
     * 
     * @since 1.0.1
     * 
     * @param int $post_id The ID of the post being saved.
     * @return void
     */
    public function save_meta_box_data(int $post_id) {
        // Prevent autosave
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

        // Validate nonce
        if (!isset($_POST['weather_meta_nonce']) ||
            !wp_verify_nonce($_POST['weather_meta_nonce'], 'save_weather_meta')) {
            return;
        }

        // Permission
        if (!current_user_can('edit_post', $post_id)) return;

        update_post_meta($post_id, '_weather_type', sanitize_text_field($_POST['weather_type'] ?? ''));
        update_post_meta($post_id,'_weather_date',sanitize_text_field($_POST['weather_date'] ?? ''));
        update_post_meta($post_id,'_weather_location',sanitize_text_field($_POST['weather_location'] ?? ''));
    }
}
