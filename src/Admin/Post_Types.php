<?php
/**
 * This class is responsible for loading the admin post types classes.
 *
 * @since 1.0.1
 *
 * @package Admin
 */
namespace Weather\Admin;

/**
 * Post_Types class.
 *
 * @since 1.0.1
 */
class Post_Types {
    /**
     * Class constructor.
     * @since 1.0.1
     * @return void
     */
    public function __construct() {
        $this->init_classes();
    }

    /**
     * Initializes the column classes.
     * @since 1.0.1
     * @return void
     */
    private function init_classes() {
        new Post_Types\Weather();
    }
}
