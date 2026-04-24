<?php
/*
Plugin Name: Student Manager
Description: Quan ly thong tin sinh vien bang Custom Post Type.
Version: 1.0
Author: Duc Nguyen
*/

if (!defined('ABSPATH')) {
    exit;
}

require_once plugin_dir_path(__FILE__) . 'includes/cpt-student.php';
require_once plugin_dir_path(__FILE__) . 'includes/meta-box-student.php';
require_once plugin_dir_path(__FILE__) . 'includes/shortcode-student.php';
