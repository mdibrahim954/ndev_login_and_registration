<?php 

/*
Plugin Name: NdevShark Login and Registration
Plugin URI: https://ndevshark.com
Description: A simple login and registration plugin for WordPress.
Version: 1.0
Author: NdevShark
Author URI: https://ndevshark.com
License: GPL2
*/

// Define constants
define( 'CTP_PATH',    plugin_dir_path( __FILE__ ) );
define( 'CTP_URL',     plugin_dir_url( __FILE__ ) );
define( 'CTP_VERSION', '1.0.0' );

// Include functions
require_once CTP_PATH . 'lib/functions.php';

// Include template loader
require_once CTP_PATH . 'includes/template-loader.php';