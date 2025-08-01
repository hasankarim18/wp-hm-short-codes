<?php

/**
 * Plugin Name: HM Short Codes
 * Plugin URI: https://example.com/
 * Description: Collections of short codes for HM
 *  
 * Version: 1.0.0
 * Author: Your Name
 * Author URI: https://yourwebsite.com/
 * License: GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain: hm-textdomain
 * Domain Path: /languages
 */

// Exit if accessed directly.
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('HMSC_PATH', plugin_dir_path(__FILE__));
define('$HMSC_URL', plugin_dir_url(__FILE__));

class SHC_short_codes
{
    public function __construct()
    {
        add_action('plugins_loaded', [$this, 'load_dependencies']);
        add_action('init', [$this, 'init']);
        // admin assets


    }

    public function load_dependencies()
    {
        // Load includes or helpers
        if (file_exists(HMSC_PATH . 'admin-page.php')) {
            require_once HMSC_PATH . 'admin-page.php';

        }

        // loading shortcodes

        if (file_exists(HMSC_PATH . 'short-codes/class-hello-world.php')) {
            require_once HMSC_PATH . 'short-codes/class-hello-world.php';
        }
    }

    public function init()
    {
        // Register blocks, post types, etc.
        //])
        load_plugin_textdomain('hm-textdomain', false, HMSC_PATH . '/languages');
    }


    // admin assets



}

new SHC_short_codes();

/**
 * Plugin Activation Hook
 */
function SHC_activate_plugin_function()
{
    // Activation code
}
register_activation_hook(__FILE__, 'SHC_activate_plugin_function');

/**
 * Plugin Deactivation Hook
 */
function SHC_deactivate_plugin_function()
{
    // Deactivation code
}
register_deactivation_hook(__FILE__, 'SHC_deactivate_plugin_function');

/**
 * Plugin Uninstall Hook
 */
function SHC_uninstall_plugin_function()
{
    // Uninstall code
}
register_uninstall_hook(__FILE__, 'SHC_uninstall_plugin_function');