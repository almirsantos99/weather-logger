<?php
/**
 * This class is responsible for loading the admin column classes.
 *
 * @since 1.0.1
 *
 * @package Admin
 */
namespace Weather\Admin;

/**
 * Columns class.
 *
 * @since 1.0.1
 */
class Columns {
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
    private function init_classes(): void {
        new Columns\Weather();
    }
}
