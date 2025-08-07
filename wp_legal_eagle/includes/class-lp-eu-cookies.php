<?php

if (! defined('ABSPATH') ) { exit;
}

class LP_EU_Cookies {

    public function __construct() {
        add_action('wp_footer', array($this, 'show_eu_cookie_message'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
    }

    public function enqueue_scripts() {
        wp_enqueue_script('jquery-cookie',  plugin_dir_url( dirname( __FILE__ ) ) . 'js/jquery.cookie.js', array('jquery'));
    }

    public function show_eu_cookie_message() {
        load_template( dirname( dirname( __FILE__ ) ) . '/templates/wp_legalpages_show_eu_cookie_message.php' );
    }

    public static function settings_page() {
        include_once dirname( dirname( __FILE__ ) ) . '/updateEUCookies.php';
    }
}
