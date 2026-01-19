<?php
/**
 * Plugin Name: Premium Framing Plugin
 * Description: Custom Frames post type with ACF fields.
 * Version: 1.0.0
 * Author: Azka Hassan
 */

if (!defined('ABSPATH')) {
    exit; // Security: no direct access
}

define('PFP_PATH', plugin_dir_path(__FILE__));

require_once PFP_PATH . 'includes/class-frames-cpt.php';
require_once PFP_PATH . 'includes/class-acf-fields.php';
require_once PFP_PATH . 'includes/class-admin-notice.php';

class Premium_Framing_Plugin {

    public function __construct() {
        new PFP_Frames_CPT();
        new PFP_ACF_Fields();
        new PFP_Admin_Notice();
    }
}

new Premium_Framing_Plugin();
