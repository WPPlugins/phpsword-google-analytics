<?php
/**
 * Admin menu and tabbed settings page for Pk Google Analytics.
 *
 * @package Pk_Google_Analytics
 */

// Restrict direct access to the file.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'pkga_enqueue_admin_assets' ) ) {
	/**
	 * Enqueues "More Plugins" styles and interactive script strictly on the More Plugins tab.
	 *
	 * @param string $hook_suffix Current admin page hook suffix.
	 * @return void
	 */
	function pkga_enqueue_admin_assets( $hook_suffix ) {
		if ( 'toplevel_page_phpsw_analytics' !== $hook_suffix ) {
			return;
		}

		$tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! in_array( $tab, array( 'more-plugins', 'more' ), true ) ) {
			return;
		}

		wp_enqueue_style(
			'pkga-more-plugins-css',
			PK_GA_PLUGIN_URL . 'css/pkga-more-plugins.css',
			array(),
			PK_GA_VERSION
		);

		wp_enqueue_script(
			'pkga-more-plugins-js',
			PK_GA_PLUGIN_URL . 'js/pkga-more-plugins.js',
			array(),
			PK_GA_VERSION,
			true
		);
	}
}
add_action( 'admin_enqueue_scripts', 'pkga_enqueue_admin_assets' );

if ( ! function_exists( 'pkga_show_form_page' ) ) {
	/**
	 * Display the Pk Google Analytics admin settings page with tabs.
	 *
	 * @return void
	 */
	function pkga_show_form_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$sel_tab  = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$base_url = admin_url( 'admin.php?page=phpsw_analytics' );
		$is_more  = in_array( $sel_tab, array( 'more-plugins', 'more' ), true );
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Pk Google Analytics', 'phpsword-google-analytics' ); ?></h1>

			<nav class="nav-tab-wrapper" aria-label="<?php esc_attr_e( 'Plugin sections', 'phpsword-google-analytics' ); ?>">
				<a href="<?php echo esc_url( $base_url ); ?>" class="nav-tab <?php echo ! $is_more ? 'nav-tab-active' : ''; ?>">
					<?php esc_html_e( 'Plugin Settings', 'phpsword-google-analytics' ); ?>
				</a>
				<a href="<?php echo esc_url( add_query_arg( 'tab', 'more-plugins', $base_url ) ); ?>" class="nav-tab <?php echo $is_more ? 'nav-tab-active' : ''; ?>">
					<?php esc_html_e( 'More Plugins', 'phpsword-google-analytics' ); ?>
				</a>
			</nav>

			<div class="tab-content" style="margin-top: 20px;">
				<?php if ( $is_more ) : ?>
					<?php
					if ( function_exists( 'pkga_render_more_plugins_tab' ) ) {
						pkga_render_more_plugins_tab( 'Pk Google Analytics', 'pk-google-analytics' );
					}
					?>
				<?php else : ?>
					<p><?php esc_html_e( 'A simple, lightweight WordPress plugin to add Google Analytics or other tracking codes to your website header or footer.', 'phpsword-google-analytics' ); ?></p>
					<?php settings_errors(); ?>
					<form method="post" action="options.php">
						<?php
						settings_fields( 'phpsw_analytics_options' );
						do_settings_sections( 'phpsw_analytics' );
						submit_button( __( 'Save Changes', 'phpsword-google-analytics' ) );
						?>
					</form>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}
}

if ( ! function_exists( 'pkga_add_admin_menu' ) ) {
	/**
	 * Register the Pk Google Analytics admin menu item.
	 *
	 * @return void
	 */
	function pkga_add_admin_menu() {
		add_menu_page(
			__( 'Pk Google Analytics', 'phpsword-google-analytics' ),
			__( 'Pk Analytics', 'phpsword-google-analytics' ),
			'manage_options',
			'phpsw_analytics',
			'pkga_show_form_page',
			'dashicons-chart-line',
			null
		);
	}
}

add_action( 'admin_menu', 'pkga_add_admin_menu' );
