<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CTP_Template_Loader {

    private static $templates = [];

    public static function init() {
        // Register the custom templates
        self::$templates = [
            'templates/page-registration.php' => 'Registration Page',
        ];

        // Hook into template list
        add_filter( 'theme_page_templates',  [ __CLASS__, 'add_template_to_list' ] );
        add_filter( 'page_template',          [ __CLASS__, 'load_template' ] );
    }

    // Add template to WordPress dropdown
    public static function add_template_to_list( $templates ) {
        return array_merge( $templates, self::$templates );
    }

    // Load our plugin template instead of theme template
    public static function load_template( $template ) {
        global $post;

        if ( ! $post ) return $template;

        $selected = get_post_meta( $post->ID, '_wp_page_template', true );

        if ( ! isset( self::$templates[ $selected ] ) ) {
            return $template;
        }

        $plugin_template = CTP_PATH . $selected;

        if ( file_exists( $plugin_template ) ) {
            return $plugin_template;
        }

        return $template;
    }
}

CTP_Template_Loader::init();