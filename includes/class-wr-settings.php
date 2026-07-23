<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

if ( ! class_exists( 'Wellness_Reminder_Settings' ) ) {
    class Wellness_Reminder_Settings {

        /**
         * Static property to hold the plugin settings
         */
        public static $options;

        /**
         * Constructor to initialize the settings class
         */
        public function __construct() {
          self::$options = get_option( 'wr_settings' ); // Load the plugin settings from the database
          add_action( 'admin_init', array( $this, 'admin_init' ) ); // Register the settings
        }

        /**
         * Register the settings, sections, and fields for the plugin
         *
         * @return void
         */
        public function admin_init() {

            // Register the settings for the plugin
            register_setting(
                'wr_settings_group', // Option group
                'wr_settings', // Option name
                array( $this, 'wr_settings_validate' ) // Sanitize callback
            );

            // Field: popup position
            add_settings_field(
                'wr_position',
                esc_html__( 'Popup Position', 'wellness-reminder' ),
                array( $this, 'wr_position_callback' ),
                'wr_settings_page',
                'wr_global_section',
                array( 'label_for' => 'wr_position' )
            );

             // Field: reminder interval
            add_settings_field(
                'wr_interval',
                esc_html__( 'Remind Every (minutes)', 'wellness-reminder' ),
                array( $this, 'wr_interval_callback' ),
                'wr_settings_page',
                'wr_global_section',
                array( 'label_for' => 'wr_interval' )
            );

            add_settings_section(
                'wr_global_section',
                esc_html__( 'General Settings', 'wellness-reminder' ),
                null,
                'wr_settings_page'
            );
         
            // Section for the Water reminder
            add_settings_section(
                'wr_water_section',
                esc_html__( 'Water Reminder', 'wellness-reminder' ),
                null,
                'wr_settings_page'
            );

            // Field: enable water reminder
            add_settings_field(
                'wr_water_enabled',
                esc_html__( 'Enable Water', 'wellness-reminder' ),
                array( $this, 'wr_water_enabled_callback' ),
                'wr_settings_page',
                'wr_water_section',
                array( 'label_for' => 'wr_water_enabled' )
            );

            // Field: water reminder message
            add_settings_field(
                'wr_water_message',
                esc_html__( 'Message', 'wellness-reminder' ),
                array( $this, 'wr_water_message_callback' ),
                'wr_settings_page',
                'wr_water_section',
                array( 'label_for' => 'wr_water_message' )
            );

            // Section for the Stand reminder
            add_settings_section(
                'wr_stand_section',
                esc_html__( 'Stand Reminder', 'wellness-reminder' ),
                null,
                'wr_settings_page'
            );

            // Field: enable stand reminder
            add_settings_field(
                'wr_stand_enabled',
                esc_html__( 'Enable Stand', 'wellness-reminder' ),
                array( $this, 'wr_stand_enabled_callback' ),
                'wr_settings_page',
                'wr_stand_section',
                array( 'label_for' => 'wr_stand_enabled' )
            );

            // Field: stand reminder message
            add_settings_field(
                'wr_stand_message',
                esc_html__( 'Message', 'wellness-reminder' ),
                array( $this, 'wr_stand_message_callback' ),
                'wr_settings_page',
                'wr_stand_section',
                array( 'label_for' => 'wr_stand_message' )
            );

            // Section for the Eyes reminder
            add_settings_section(
                'wr_eyes_section',
                esc_html__( 'Eye Rest Reminder', 'wellness-reminder' ),
                null,
                'wr_settings_page'
            );

            // Field: enable eyes reminder
            add_settings_field(
                'wr_eyes_enabled',
                esc_html__( 'Enable Eyes', 'wellness-reminder' ),
                array( $this, 'wr_eyes_enabled_callback' ),
                'wr_settings_page',
                'wr_eyes_section',
                array( 'label_for' => 'wr_eyes_enabled' )
            );

            // Field: eyes reminder message
            add_settings_field(
                'wr_eyes_message',
                esc_html__( 'Message', 'wellness-reminder' ),
                array( $this, 'wr_eyes_message_callback' ),
                'wr_settings_page',
                'wr_eyes_section',
                array( 'label_for' => 'wr_eyes_message' )
            );
        }

        /**
         * Callback function that creates a checkbox field for the "Enable Water" option in the plugin settings.
         *
         * @return void
         */
         public function wr_water_enabled_callback( $args ) {
            ?>
            <input 
                type="checkbox" 
                name="wr_settings[water][enabled]" 
                id="wr_water_enabled"
                value="1" 
                <?php 
                if ( isset( self::$options['water']['enabled'] ) ) {
                    checked( 1, self::$options['water']['enabled'], true );
                }
                ?>>
            <label for="wr_water_enabled"><?php _e( 'Whether to display water reminders.', 'wellness-reminder' ); ?></label>
            <?php 
        }

        /**
         * Callback function to render the message field.
         *
         * @return void
         */
        public function wr_water_message_callback( $args ) {
            ?>
            <input 
                type="text" 
                name="wr_settings[water][message]" 
                id="wr_water_message"
                value="<?php echo isset( self::$options['water']['message'] ) ? esc_attr( self::$options['water']['message'] ) : ''; ?>" 
                />
            <?php 
        }

        /**
         * Callback function that creates a checkbox field for the "Enable Stand" option in the plugin settings.
         *
         * @return void
         */
         public function wr_stand_enabled_callback( $args ) {
            ?>
            <input 
                type="checkbox" 
                name="wr_settings[stand][enabled]" 
                id="wr_stand_enabled"
                value="1" 
                <?php 
                if ( isset( self::$options['stand']['enabled'] ) ) {
                    checked( 1, self::$options['stand']['enabled'], true );
                }
                ?>>
            <label for="wr_stand_enabled"><?php _e( 'Whether to display stand reminders.', 'wellness-reminder' ); ?></label>
            <?php 
        }

        /**
         * Callback function to render the message field.
         *
         * @return void
         */
        public function wr_stand_message_callback( $args ) {
            ?>
            <input 
                type="text" 
                name="wr_settings[stand][message]" 
                id="wr_stand_message"
                value="<?php echo isset( self::$options['stand']['message'] ) ? esc_attr( self::$options['stand']['message'] ) : ''; ?>" 
                />
            <?php 
        }

        /**
         * Callback function that creates a checkbox field for the "Enable Eyes" option in the plugin settings.
         *
         * @return void
         */
         public function wr_eyes_enabled_callback( $args ) {
            ?>
            <input 
                type="checkbox" 
                name="wr_settings[eyes][enabled]" 
                id="wr_eyes_enabled"
                value="1" 
                <?php 
                if ( isset( self::$options['eyes']['enabled'] ) ) {
                    checked( 1, self::$options['eyes']['enabled'], true );
                }
                ?>>
            <label for="wr_eyes_enabled"><?php _e( 'Whether to display eye rest reminders.', 'wellness-reminder' ); ?></label>
            <?php 
        }

        /**
         * Callback function to render the message field.
         *
         * @return void
         */
        public function wr_eyes_message_callback( $args ) {
            ?>
            <input 
                type="text" 
                name="wr_settings[eyes][message]" 
                id="wr_eyes_message"
                value="<?php echo isset( self::$options['eyes']['message'] ) ? esc_attr( self::$options['eyes']['message'] ) : ''; ?>" 
                />
            <?php 
        }

         /**
         * Callback function to render the interval in minutes field.
         *
         * @return void
         */
        public function wr_interval_callback( $args ) {
            ?>
            <input 
                type="number" 
                name="wr_settings[interval_min]" 
                id="wr_interval"
                value="<?php echo isset( self::$options['interval_min'] ) ? esc_attr( self::$options['interval_min'] ) : ''; ?>" 
                />
            <?php 
        }

        /**
         * Callback function to render the position field.
         *
         * @return void
         */
        public function wr_position_callback() {
            ?>
            <select 
                name="wr_settings[position]" 
                id="wr_position"
            >
                <option value="top-left" <?php selected( 'top-left', isset( self::$options['position'] ) ? self::$options['position'] : '' ); ?>>Top Left</option>
                <option value="top-right" <?php selected( 'top-right', isset( self::$options['position'] ) ? self::$options['position'] : '' ); ?>>Top Right</option>
                <option value="bottom-left" <?php selected( 'bottom-left', isset( self::$options['position'] ) ? self::$options['position'] : '' ); ?>>Bottom Left</option>
                <option value="bottom-right" <?php selected( 'bottom-right', isset( self::$options['position'] ) ? self::$options['position'] : '' ); ?>>Bottom Right</option>
            </select>
            <?php 
        }

        /**
         * Validate and sanitize the plugin settings before saving them to the database.
         *
         * @param array $input The input values from the settings form.
         * @return array The validated and sanitized input values.
         */
        public function wr_settings_validate( $input ) {
            $validated_input = get_option( 'wr_settings' );

            // --- Water reminder ---
            if ( isset( $input['water'] ) ) {

                // Message
                if ( ! empty( $input['water']['message'] ) ) {
                    $validated_input['water']['message'] = sanitize_text_field( $input['water']['message'] );
                } else {
                    add_settings_error(
                        'wr_settings',
                        'wr_settings_water_message_error',
                        esc_html__( 'Message cannot be empty', 'wellness-reminder' ),
                        'error'
                    );
                    $validated_input['water']['message'] = esc_html__( 'Please drink water.', 'wellness-reminder' );
                }

                // Enabled checkbox — unchecked boxes aren't submitted at all, so isset() tells us if it was checked.
                $validated_input['water']['enabled'] = isset( $input['water']['enabled'] ) ? 1 : 0;

            }// --- Water reminder ---
             else {
                $validated_input['water']['enabled'] = 0;
            }

            // --- Stand Reminder ---
            if ( isset( $input['stand'] ) ) {

                // Message
                if ( ! empty( $input['stand']['message'] ) ) {
                    $validated_input['stand']['message'] = sanitize_text_field( $input['stand']['message'] );
                } else {
                    add_settings_error(
                        'wr_settings',
                        'wr_settings_stand_message_error',
                        esc_html__( 'Message cannot be empty', 'wellness-reminder' ),
                        'error'
                    );
                    $validated_input['stand']['message'] = esc_html__( 'Please stand up and stretch.', 'wellness-reminder' );
                }

                // Enabled checkbox — unchecked boxes aren't submitted at all, so isset() tells us if it was checked.
                $validated_input['stand']['enabled'] = isset( $input['stand']['enabled'] ) ? 1 : 0;

            }
            else {
                $validated_input['stand']['enabled'] = 0;
            }

            // --- Eyes Reminder
            if ( isset( $input['eyes'] ) ) {

                // Message
                if ( ! empty( $input['eyes']['message'] ) ) {
                    $validated_input['eyes']['message'] = sanitize_text_field( $input['eyes']['message'] );
                } else {
                    add_settings_error(
                        'wr_settings',
                        'wr_settings_eyes_message_error',
                        esc_html__( 'Message cannot be empty', 'wellness-reminder' ),
                        'error'
                    );
                    $validated_input['eyes']['message'] = esc_html__( 'Look away and rest your eyes for 20 seconds.', 'wellness-reminder' );
                }

                // Enabled checkbox — unchecked boxes aren't submitted at all, so isset() tells us if it was checked.
                $validated_input['eyes']['enabled'] = isset( $input['eyes']['enabled'] ) ? 1 : 0;

            }
            else {
                $validated_input['eyes']['enabled'] = 0;
            }


            // --- Global position setting ---
            $validated_input['position'] = isset( $input['position'] )
                ? sanitize_text_field( $input['position'] )
                : 'bottom-right';

            $validated_input['interval_min'] = isset( $input['interval_min'] )
                ? absint( $input['interval_min'] )
                : 20;

            return $validated_input;
        }
    }
}

