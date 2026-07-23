<?php
/**
 * Plugin Name: Wellness Reminder
 * Plugin URI: https://wordpress.org/plugins/wellness-reminder
 * Description: Displays customizable wellness reminders that encourage visitors to stand up, drink water, and rest their eyes at regular intervals.
 * Version: 1.1.0
 * Requires at least: 5.6
 * Requires PHP: 7.0
 * Author: Mc Glenn Tangalin
 * Author URI: https://mcglenn07.github.io/portfolio/
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: wellness-reminder
 * Domain Path: /languages
 */

/*
 * Wellness Reminder is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 2 of the License, or
 * any later version.
 *
 * Wellness Reminder is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with Wellness Reminder. If not, see https://www.gnu.org/licenses/gpl-2.0.html.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

if( !class_exists( 'Wellness_Reminder' ) ){

    class Wellness_Reminder{

        public function __construct() {

            // Define constants used througout the plugin
            $this->define_constants(); 

            // Load text domain for translation
            // $this->load_textdomain();   

            // Register the admin menu for the plugin
            add_action( 'admin_menu', array( $this, 'add_admin_menu' ) ); 
            
            // Initialize the settings class
            require_once( WR_PLUGIN_DIR . 'includes/class-wr-settings.php' );
            $Wellness_Reminder_Settings = new Wellness_Reminder_Settings(); 

            /**
             * Enqueue front-end CSS/JS for the wellness reminder popup,
             * but only if the water reminder is actually enabled in settings.
             */
            add_action( 'wp_enqueue_scripts', function() {

                $wr_options = get_option( 'wr_settings' );

                $reminders = array();

                if ( ! empty( $wr_options['water']['enabled'] ) ) {
                    $reminders[] = array(
                        'key'     => 'water',
                        'message' => $wr_options['water']['message'],
                    );
                }

                if ( ! empty( $wr_options['stand']['enabled'] ) ) {
                    $reminders[] = array(
                        'key'     => 'stand',
                        'message' => $wr_options['stand']['message'],
                    );
                }

                if ( ! empty( $wr_options['eyes']['enabled'] ) ) {
                    $reminders[] = array(
                        'key'     => 'eyes',
                        'message' => $wr_options['eyes']['message'],
                    );
                }

                // Don't load anything if every reminder type is turned off.
                if ( empty( $reminders ) ) {
                    return;
                }

                wp_enqueue_style( 'wr-style', WR_PLUGIN_URL . 'assets/css/style.css', array(), WR_VERSION );
                wp_enqueue_script( 'wr-script', WR_PLUGIN_URL . 'assets/js/wellness-reminder.js', array(), WR_VERSION, true );

                wp_localize_script( 'wr-script', 'wrSettings', array(
                    'reminders'   => $reminders,
                    'intervalMin' => $wr_options['interval_min'],
                    'position'    => $wr_options['position'],
                ) );
            } );
        }

        /**
         * Define Constants
         */
        public function define_constants(){
            // Path/URL to root of this plugin, with trailing slash.
            define( 'WR_VERSION', '1.1.0' );          // bump this when you change CSS/JS, busts browser cache
            define( 'WR_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );  // filesystem path, for require/include
            define( 'WR_PLUGIN_URL', plugin_dir_url( __FILE__ ) );   // URL, for enqueueing CSS/JS
            define( 'WR_PLUGIN_FILE', __FILE__ );      // handy for register_activation_hook, get_plugin_data, etc.

        }   

        /**
         * Load plugin textdomain.
         */
        public function load_textdomain() {
            load_plugin_textdomain( 
                'wellness-reminder', 
                false, 
                dirname( plugin_basename( __FILE__ ) ) . '/languages/'
            );  
        }

        /**
         * Activate the plugin
         */
        public static function activate(){
            flush_rewrite_rules(); 
        }

        /**
         * Deactivate the plugin
         */
        public static function deactivate(){
            flush_rewrite_rules();
        }

        /**
         * Uninstall the plugin
         */
        public static function uninstall(){
            delete_option( 'wr_settings' );
        }


        /**
         * Add an admin menu page for the Wellness Reminder plugin
         *
         * @return void
         */
        public function add_admin_menu() {
            add_menu_page(
                esc_html__( 'Wellness Reminder Options', 'wellness-reminder' ), // Page title
                esc_html__( 'Wellness Reminder', 'wellness-reminder' ), // Menu title
                'manage_options', // Capability
                'wr-settings-admin', // Menu slug
                array( $this, 'wr_settings_page' ), // Callback function to display the page content
                'dashicons-heart' // Icon URL (you can use a Dashicon or a custom icon)
            );

        }

        /**
         * Display the settings page content for the Wellness Reminder plugin
         *
         * @return void
         */
        public function wr_settings_page() {

            if( ! current_user_can( 'manage_options' ) ) {
                return; // Exit if the user doesn't have the required capability
            }

            // Check if the settings have been updated and display a success message
            if ( isset( $_GET['settings-updated'] ) ) {
                add_settings_error( 'wr_settings', 'wr_settings_message', __( 'Settings Saved', 'wellness-reminder' ), 'updated' );
            }
            
            settings_errors( 'wr_settings' ); // Display any settings errors

            // Content for the admin page
           require( WR_PLUGIN_DIR . 'views/settings-page.php' );
        }

    }
}

if( class_exists( 'Wellness_Reminder' ) ){
    // Installation and uninstallation hooks
    register_activation_hook( __FILE__, array( 'Wellness_Reminder', 'activate'));
    register_deactivation_hook( __FILE__, array( 'Wellness_Reminder', 'deactivate'));
    register_uninstall_hook( __FILE__, array( 'Wellness_Reminder', 'uninstall' ) );

    $wellness_reminder = new Wellness_Reminder();
}