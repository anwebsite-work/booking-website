<?php

if (! defined('ABSPATH')) {
    exit;
}

class SBM_Core {
    protected static $instance = null;

    public $booking_service;
    public $admin;
    public $shortcodes;
    public $assets;

    public static function instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    private function __construct() {
        $this->booking_service = new SBM_Booking_Service();
        $this->assets          = new SBM_Assets();
        $this->admin           = new SBM_Admin($this->booking_service);
        $this->shortcodes      = new SBM_Shortcodes($this->booking_service);

        add_action('init', array('SBM_Post_Types', 'register'));
        add_action('init', array('SBM_Install', 'maybe_upgrade'), 20);
        add_action('add_meta_boxes', array('SBM_Post_Types', 'register_meta_boxes'));
        add_action('save_post_sbm_property', array('SBM_Post_Types', 'save_property_meta'));
    }
}
