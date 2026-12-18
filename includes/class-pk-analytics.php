<?php
/**
 * Core plugin class for Pk Google Analytics.
 *
 * @package Pk_Google_Analytics
 */

// Restrict direct access to the file.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Pk_Google_Analytics' ) ) {

	/**
	 * Main Pk Google Analytics class.
	 */
	class Pk_Google_Analytics {

		/**
		 * Option name in the WordPress database.
		 *
		 * @var string
		 */
		const OPTION_NAME = 'phpsw_analytics_options';

		/**
		 * Attribute to hold option values.
		 *
		 * @var array
		 */
		public $api_options = array();

		/**
		 * Constructor method.
		 */
		public function __construct() {
			$options           = get_option( self::OPTION_NAME, array() );
			$this->api_options = is_array( $options ) ? $options : array();

			if ( is_admin() ) {
				// Register settings & fields only in the admin area.
				add_action( 'admin_init', array( $this, 'register_settings_and_fields' ) );
				return;
			}

			// Only hook frontend output when analytics is enabled and code is non-empty.
			if (
				isset( $this->api_options['phpsw_analytics_option'], $this->api_options['analytics_code'] ) &&
				'Enabled' === $this->api_options['phpsw_analytics_option'] &&
				'' !== trim( (string) $this->api_options['analytics_code'] )
			) {
				$position = ( isset( $this->api_options['phpsw_analytics_position'] ) && 'header' === $this->api_options['phpsw_analytics_position'] )
					? 'header'
					: 'footer';

				$hook = ( 'header' === $position ) ? 'wp_head' : 'wp_footer';
				add_action( $hook, array( $this, 'display_pk_analytics' ) );
			}
		}

		/**
		 * Register plugin settings, section, and fields.
		 *
		 * @return void
		 */
		public function register_settings_and_fields() {
			register_setting(
				self::OPTION_NAME,
				self::OPTION_NAME,
				array(
					'type'              => 'array',
					'sanitize_callback' => array( $this, 'phpsw_sanitize_callback' ),
					'default'           => array(
						'analytics_code'           => '',
						'phpsw_analytics_position' => 'footer',
						'phpsw_analytics_option'   => 'Disabled',
					),
				)
			);

			add_settings_section(
				'phpsw_main_section',
				esc_html__( 'Pk Google Analytics', 'phpsword-google-analytics' ),
				array( $this, 'phpsw_main_section_cb' ),
				'phpsw_analytics'
			);

			add_settings_field(
				'phpsw_analytics_code',
				esc_html__( 'Analytics Code:', 'phpsword-google-analytics' ),
				array( $this, 'phpsw_analytics_code_field' ),
				'phpsw_analytics',
				'phpsw_main_section',
				array( 'label_for' => 'phpsw_analytics_code_input' )
			);

			add_settings_field(
				'phpsw_analytics_position',
				esc_html__( 'Enter Analytics Code:', 'phpsword-google-analytics' ),
				array( $this, 'phpsw_analytics_position_field' ),
				'phpsw_analytics',
				'phpsw_main_section'
			);

			add_settings_field(
				'phpsw_analytics_option',
				esc_html__( 'Enable/Disable Analytics Code:', 'phpsword-google-analytics' ),
				array( $this, 'phpsw_analytics_option_field' ),
				'phpsw_analytics',
				'phpsw_main_section',
				array( 'label_for' => 'phpsw_analytics_option_select' )
			);
		}

		/**
		 * Sanitize callback for plugin settings.
		 *
		 * @param mixed $input Raw settings input.
		 * @return array Sanitized settings array.
		 */
		public function phpsw_sanitize_callback( $input ) {
			$new_input = array(
				'analytics_code'           => '',
				'phpsw_analytics_position' => 'footer',
				'phpsw_analytics_option'   => 'Disabled',
			);

			if ( ! is_array( $input ) ) {
				return $new_input;
			}

			if ( isset( $input['analytics_code'] ) && is_string( $input['analytics_code'] ) ) {
				if ( current_user_can( 'unfiltered_html' ) ) {
					$new_input['analytics_code'] = trim( $input['analytics_code'] );
				} else {
					// Preserve existing code if the current user is not permitted to save unfiltered HTML/scripts.
					$new_input['analytics_code'] = isset( $this->api_options['analytics_code'] ) && is_string( $this->api_options['analytics_code'] )
						? $this->api_options['analytics_code']
						: '';
				}
			}

			if ( isset( $input['phpsw_analytics_position'] ) && is_string( $input['phpsw_analytics_position'] ) ) {
				$allowed_positions                     = array( 'header', 'footer' );
				$new_input['phpsw_analytics_position'] = in_array( $input['phpsw_analytics_position'], $allowed_positions, true )
					? $input['phpsw_analytics_position']
					: 'footer';
			}

			if ( isset( $input['phpsw_analytics_option'] ) && is_string( $input['phpsw_analytics_option'] ) ) {
				$new_input['phpsw_analytics_option'] = ( 'Enabled' === $input['phpsw_analytics_option'] ) ? 'Enabled' : 'Disabled';
			}

			return $new_input;
		}

		/**
		 * Render main section callback.
		 *
		 * @return void
		 */
		public function phpsw_main_section_cb() {
			// Intentionally left blank.
		}

		/**
		 * Display Analytics code textarea field.
		 *
		 * @return void
		 */
		public function phpsw_analytics_code_field() {
			$analytics_code = ( isset( $this->api_options['analytics_code'] ) && is_string( $this->api_options['analytics_code'] ) )
				? $this->api_options['analytics_code']
				: '';

			echo '<p class="description">' . esc_html__( 'Insert your Google Analytics or tracking code in the box below.', 'phpsword-google-analytics' ) . '</p>';
			echo '<textarea id="phpsw_analytics_code_input" name="' . esc_attr( self::OPTION_NAME ) . '[analytics_code]" class="large-text code" rows="10" cols="50">';
			echo esc_textarea( $analytics_code );
			echo '</textarea>';
		}

		/**
		 * Display Header/Footer placement radio buttons.
		 *
		 * @return void
		 */
		public function phpsw_analytics_position_field() {
			$selected_position = ( isset( $this->api_options['phpsw_analytics_position'] ) && 'header' === $this->api_options['phpsw_analytics_position'] )
				? 'header'
				: 'footer';

			echo '<fieldset>';
			echo '<legend class="screen-reader-text"><span>' . esc_html__( 'Enter Analytics Code', 'phpsword-google-analytics' ) . '</span></legend>';
			echo '<label for="phpsw_analytics_position_header" style="margin-right: 16px;">';
			echo '<input type="radio" id="phpsw_analytics_position_header" name="' . esc_attr( self::OPTION_NAME ) . '[phpsw_analytics_position]" value="header"' . checked( $selected_position, 'header', false ) . ' /> ';
			echo esc_html__( 'Inside Header', 'phpsword-google-analytics' );
			echo '</label>';
			echo '<label for="phpsw_analytics_position_footer">';
			echo '<input type="radio" id="phpsw_analytics_position_footer" name="' . esc_attr( self::OPTION_NAME ) . '[phpsw_analytics_position]" value="footer"' . checked( $selected_position, 'footer', false ) . ' /> ';
			echo esc_html__( 'Inside Footer', 'phpsword-google-analytics' );
			echo '</label>';
			echo '</fieldset>';
		}

		/**
		 * Display Enable/Disable select field.
		 *
		 * @return void
		 */
		public function phpsw_analytics_option_field() {
			$selected_opt = ( isset( $this->api_options['phpsw_analytics_option'] ) && 'Enabled' === $this->api_options['phpsw_analytics_option'] )
				? 'Enabled'
				: 'Disabled';

			echo '<select id="phpsw_analytics_option_select" name="' . esc_attr( self::OPTION_NAME ) . '[phpsw_analytics_option]">';
			echo '<option value="Enabled"' . selected( $selected_opt, 'Enabled', false ) . '>' . esc_html__( 'Enable', 'phpsword-google-analytics' ) . '</option>';
			echo '<option value="Disabled"' . selected( $selected_opt, 'Disabled', false ) . '>' . esc_html__( 'Disable', 'phpsword-google-analytics' ) . '</option>';
			echo '</select>';
		}

		/**
		 * Output analytics code in the selected location (header or footer).
		 *
		 * @return void
		 */
		public function display_pk_analytics() {
			if (
				empty( $this->api_options ) ||
				! isset( $this->api_options['phpsw_analytics_option'], $this->api_options['analytics_code'] ) ||
				'Enabled' !== $this->api_options['phpsw_analytics_option']
			) {
				return;
			}

			$analytics_code = trim( (string) $this->api_options['analytics_code'] );
			if ( '' === $analytics_code ) {
				return;
			}

			// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Intentionally outputs administrator-configured analytics script.
			echo "\n" . $analytics_code . "\n";
		}
	}
}

// Initialize the class.
$phpsw_analytics = new Pk_Google_Analytics();
