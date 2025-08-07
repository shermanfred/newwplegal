<?php
/**
 * Plugin Name: WP Legal Eagle
 * Description: A plugin to create and manage legal pages for your WordPress site.
 * Version: 6.0.0
 * Author: Your Name
 */

if (! defined('ABSPATH') ) { exit;
}

require_once dirname( __FILE__ ) . '/legalPages.php';

register_activation_hook( __FILE__, array( 'legalPages', 'install' ) );
register_deactivation_hook( __FILE__, array( 'legalPages', 'deactivate' ) );

new legalPages();
