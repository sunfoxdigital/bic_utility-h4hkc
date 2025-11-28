<?php
/**
 * Plugin Name: Blue Ivory Utility
 * Description: Coding utility for Custom Post Types, Custom Fields, and more!
 * Version:     1.0
 * Author:      Team Starfox
 * Author URI:  https://starfoxcreative.com
 * License:     GPLv2 or later
 * License URI: http://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 * Text Domain: starfox-utility
 * Domain Path: /languages
 * Requires at least: 4.9
 * Requires PHP: 5.2.4
 * 
 * This plugin is for DEVELOPMENT only.  It is meant to be a place to add utility based code for creating custom post types, custom fields, and other custom functionality as basic features are requested.
 **/

include_once('post-types/events/events.php');
include_once('post-types/programs/programs.php');

// Theme Hacks

function bic_styles() {
    wp_enqueue_style('bic-custom-styles', plugin_dir_url(__FILE__) . 'theme/css/global.css');
}
add_action('wp_enqueue_scripts', 'bic_styles', 20);
