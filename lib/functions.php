<?php


/**
 * Assets enqueue functions for the plugin.
 */

function ndev_frontend_assets(){
    wp_enqueue_style('ndev-frontend', CTP_URL . 'assets/css/style.css', [], CTP_VERSION);
    wp_enqueue_style('ndev-merials-icon', 'https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined', [], CTP_VERSION);
    // wp_enqueue_script('ndev-frontend', CTP_URL . 'assets/js/frontend.js', ['jquery'], CTP_VERSION, true);
}

add_action('wp_enqueue_scripts', 'ndev_frontend_assets');


?>