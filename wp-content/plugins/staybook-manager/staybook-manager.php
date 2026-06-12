<?php
/**
 * Plugin Name: StayBook Manager
 * Plugin URI: https://example.com/staybook
 * Description: He thong booking khach san va homestay cho WordPress.
 * Version: 1.1.0
 * Author: OpenAI Codex
 * Text Domain: staybook-manager
 */

if (! defined('ABSPATH')) {
    exit;
}

define('SBM_VERSION', '1.1.0');
define('SBM_PLUGIN_FILE', __FILE__);
define('SBM_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('SBM_PLUGIN_URL', plugin_dir_url(__FILE__));
define('SBM_OPTION_KEY', 'sbm_settings');

require_once SBM_PLUGIN_DIR . 'includes/helpers.php';
require_once SBM_PLUGIN_DIR . 'includes/class-sbm-install.php';
require_once SBM_PLUGIN_DIR . 'includes/class-sbm-post-types.php';
require_once SBM_PLUGIN_DIR . 'includes/class-sbm-booking-service.php';
require_once SBM_PLUGIN_DIR . 'includes/class-sbm-assets.php';
require_once SBM_PLUGIN_DIR . 'includes/class-sbm-admin.php';
require_once SBM_PLUGIN_DIR . 'includes/class-sbm-shortcodes.php';
require_once SBM_PLUGIN_DIR . 'includes/class-sbm-core.php';

register_activation_hook(__FILE__, array('SBM_Install', 'activate'));
register_deactivation_hook(__FILE__, array('SBM_Install', 'deactivate'));

add_action('plugins_loaded', array('SBM_Core', 'instance'));
