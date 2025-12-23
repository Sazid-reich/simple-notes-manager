<?php
/**
 * Plugin Name: Simple Notes Manager
 * Description: A simple notes management plugin.
 * Version: 1.0
 * Author: Sazid Saleem
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'SNM_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'SNM_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

require_once SNM_PLUGIN_PATH . 'includes/class-notes-db.php';
require_once SNM_PLUGIN_PATH . 'includes/class-notes-handler.php';
require_once SNM_PLUGIN_PATH . 'includes/class-notes-shortcode.php';
require_once SNM_PLUGIN_PATH . 'admin/class-notes-admin-menu.php';

register_activation_hook( __FILE__, array( 'SNM_DB', 'create_table' ) );
register_deactivation_hook( __FILE__, '__return_true' );

new SNM_Admin_Menu();
new SNM_Shortcode();
