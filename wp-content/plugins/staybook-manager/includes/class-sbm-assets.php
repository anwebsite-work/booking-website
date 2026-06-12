<?php

if (! defined('ABSPATH')) {
    exit;
}

class SBM_Assets {
    public function __construct() {
        add_action('wp_enqueue_scripts', array($this, 'enqueue_frontend'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin'));
    }

    public function enqueue_frontend() {
        wp_enqueue_style('staybook-manager', SBM_PLUGIN_URL . 'assets/css/frontend.css', array(), SBM_VERSION);
        wp_enqueue_script('staybook-manager', SBM_PLUGIN_URL . 'assets/js/frontend.js', array(), SBM_VERSION, true);
    }

    public function enqueue_admin() {
        wp_enqueue_style('staybook-manager-admin', SBM_PLUGIN_URL . 'assets/css/admin.css', array(), SBM_VERSION);
    }
}

