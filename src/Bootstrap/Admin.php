<?php
/**
 * This class is responsible for loading the admin classes.
 * 
 * @since 1.0.1
 * 
 * @package Admin
 */
namespace Weather\Bootstrap;

class Admin {
    /**
     * Class constructor.
     * @since 1.0.1
     * @return void
     */
    public function __construct() {
        $this->load_admin_classes();
    }

    /**
     * Loads the admin classes.
     * @since 1.0.1
     * @return void
     */
    public function load_admin_classes() {
        new \Weather\Admin\Columns();
        new \Weather\Admin\Post_Types();
    }
}
