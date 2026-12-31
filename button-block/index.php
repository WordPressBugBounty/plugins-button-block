<?php
/**
 * Plugin Name: Button Block
 * Description: Implement multi-functional button
 * Version: 1.3.1
 * Author: bPlugins
 * Author URI: https://bplugins.com/
 * License: GPLv3 or later
 * License URI: https://www.gnu.org/licenses/gpl-3.0.txt
 * Text Domain: button-block
 * Requires at least: 6.5
 * Requires PHP: 7.4
 */

// ABS PATH
if ( !defined( 'ABSPATH' ) ) { exit; }

/*
 * Button Block Pro contains everything this plugin does. While Pro is active this plugin stays idle,
 * so the block and its settings are never loaded twice. It never deactivates Pro, or itself: the
 * administrator decides which plugin to keep. Pro usually loads first and defines btnb_fs(); the
 * active-plugins check covers the cases where this plugin loads first (for example when it is
 * network-activated). The check is a function without a name, so a second copy can never clash.
 */
$btnb_pro_is_active = static function () {
	$plugins = wp_get_active_and_valid_plugins();
	if ( is_multisite() ) {
		$plugins = array_merge( $plugins, wp_get_active_network_plugins() );
	}

	foreach ( $plugins as $plugin ) {
		if ( 0 === strpos( plugin_basename( $plugin ), 'button-block-pro/' ) ) {
			return true;
		}
	}

	return false;
};

if ( ! function_exists( 'btnb_fs' ) && ! $btnb_pro_is_active() ) {
	define( 'BTNB_VERSION', '1.3.1' );
	define( 'BTNB_DIR_URL', plugin_dir_url( __FILE__ ) );
	define( 'BTNB_DIR_PATH', plugin_dir_path( __FILE__ ) );

	// Before the Freemius Lite config, which reads the admin menu setting
	require_once BTNB_DIR_PATH . 'includes/Options.php';

	require_once BTNB_DIR_PATH . 'includes/fs-lite.php';

	require_once BTNB_DIR_PATH . 'includes/admin/CPT.php';
	require_once BTNB_DIR_PATH . 'includes/admin/AdminMenu.php';
	require_once BTNB_DIR_PATH . 'includes/admin/SubMenu.php';
	require_once BTNB_DIR_PATH . 'includes/Functions.php';

	// The early return above keeps this file from loading twice, so the class needs no class_exists() check
	/**
	 * Main plugin class responsible for initialization, enqueuing assets, and registering block types.
	 *
	 * @package BTN
	 */
	class BTNBPlugin{
		/**
		 * Constructor.
		 * Registers hooks for plugin initialization, asset enqueuing, and AJAX handlers.
		 */
		function __construct(){
			add_action( 'init', [$this, 'onInit'] );
			add_action( 'admin_enqueue_scripts', [$this, 'adminEnqueueScripts'] );
			add_action( 'enqueue_block_editor_assets', [$this, 'enqueueBlockEditorAssets'] );
			add_action( 'enqueue_block_assets', [$this, 'enqueueBlockAssets'] );

			add_filter( 'plugin_action_links', [$this, 'pluginActionLinks'], 10, 2 );
			add_filter( 'default_title', [$this, 'defaultTitle'], 10, 2 );
			add_filter( 'default_content', [$this, 'defaultContent'], 10, 2 );
		}
		
		/**
		 * Filters the default post title for new pages created via the dashboard "Start Now" link.
		 *
		 * @param string	$title	The default post title.
		 * @param \WP_Post	$post	The post object.
		 * @return string	The filtered post title.
		 */
		function defaultTitle( $title, $post ) {
			if ( 'page' === $post->post_type && isset( $_GET['title'] ) ) {
				$nonce = isset( $_GET['nonce'] ) ? sanitize_text_field( wp_unslash( $_GET['nonce'] ) ) : '';

				if ( wp_verify_nonce( $nonce, 'btnCreatePage' ) ) {
					return sanitize_text_field( wp_unslash( $_GET['title'] ) );
				}
			}
			return $title;
		}

		/**
		 * Filters the default post content for new pages created via the dashboard "Start Now" link.
		 *
		 * @param string	$content	The default post content.
		 * @param \WP_Post	$post		The post object.
		 * @return string	The filtered post content.
		 */
		function defaultContent( $content, $post ) {
			if ( 'page' === $post->post_type && isset( $_GET['content'] ) ) {
				$nonce = isset( $_GET['nonce'] ) ? sanitize_text_field( wp_unslash( $_GET['nonce'] ) ) : '';

				if ( wp_verify_nonce( $nonce, 'btnCreatePage' ) ) {
					return wp_kses_post( wp_unslash( $_GET['content'] ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				}
			}
			return $content;
		}

		/**
		 * Adds custom action links to the plugin entry on the Plugins page.
		 *
		 * @param array		$links	The existing action links.
		 * @param string	$file	The plugin file path.
		 * @return array	Modified action links.
		 */
		function pluginActionLinks( $links, $file ) {
			if( plugin_basename( __FILE__ ) === $file ) {
				$helpDemosLink = \BTNB\Options::dashboardUrl( 'welcome' );

				$links['help-and-demos'] = sprintf( '<a href="%s" style="%s">%s</a>', esc_url( $helpDemosLink ), 'color:#FF7A00;font-weight:bold', esc_html__( 'Help & Demos', 'button-block' ) );
			}

			return $links;
		}

		/**
		 * Initializes the plugin by registering the block type.
		 *
		 * @return void
		 */
		function onInit() {
			register_block_type( __DIR__ . '/build' );

			// Whether a font chosen in a button's Typography may load from Google Fonts: off until an administrator turns on
			// "Load Google Fonts" (Settings page). Printed before the editor and view scripts; `var`, so a page with both declares it twice safely.
			$googleFonts = 'var btnbgooglefonts = ' . wp_json_encode( \BTNB\Options::googleFonts() ) . ';';
			wp_add_inline_script( 'btn-button-editor-script', $googleFonts, 'before' );
			wp_add_inline_script( 'btn-button-view-script', $googleFonts, 'before' );

			// Core registers block.json scripts without a path, so local JSONs need this explicitly
			wp_set_script_translations( 'btn-button-editor-script', 'button-block', BTNB_DIR_PATH . 'languages' );
			wp_set_script_translations( 'btn-button-view-script', 'button-block', BTNB_DIR_PATH . 'languages' );
		}

		/**
		 * Enqueues scripts and styles for the admin dashboard pages.
		 *
		 * @param string $hook The current admin page hook suffix.
		 * @return void
		 */
		function adminEnqueueScripts( $hook ) {
			if( false !== strpos( $hook, 'button-block' ) ){
				wp_enqueue_style( 'btn-admin-dashboard', BTNB_DIR_URL . 'build/admin/dashboard.css', [], BTNB_VERSION );

				$asset_file = include BTNB_DIR_PATH . 'build/admin/dashboard.asset.php';
				wp_enqueue_script( 'btn-admin-dashboard', BTNB_DIR_URL . 'build/admin/dashboard.js', array_merge( $asset_file['dependencies'], [ 'wp-util' ] ), BTNB_VERSION, true );
				wp_set_script_translations( 'btn-admin-dashboard', 'button-block', BTNB_DIR_PATH . 'languages' );
			}
		}

		/**
		 * Enqueues inline scripts for the block editor with premium status and pricing URL.
		 *
		 * @return void
		 */
		function enqueueBlockEditorAssets(){
			$pricing_url = \BTNB\Options::dashboardUrl( 'pricing' );

			wp_add_inline_script( 'btn-button-editor-script',
				'const btnpricingurl = ' . wp_json_encode( $pricing_url ) . ';',
				'before'
			);

			// Where an administrator can turn Google Fonts on, shown by the Typography control while they are off
			$fonts_url = ! \BTNB\Options::googleFonts() && current_user_can( 'manage_options' ) ? \BTNB\Options::dashboardUrl( 'settings' ) : '';
			wp_add_inline_script( 'btn-button-editor-script', 'var btnbgooglefontsurl = ' . wp_json_encode( $fonts_url ) . ';', 'before' );
		}

		/**
		 * Registers shared block assets (Font Awesome, AOS) for both editor and frontend.
		 *
		 * @return void
		 */
		function enqueueBlockAssets(){
			wp_register_style( 'btnb-font-awesome', BTNB_DIR_URL . 'public/css/font-awesome.min.css', [], '7.3.1' );
			wp_register_style( 'btnb-aos', BTNB_DIR_URL . 'public/css/aos.css', [], '2.3.4' );
			wp_register_script( 'btnb-aos', BTNB_DIR_URL . 'public/js/aos.js', [], '2.3.4', true );
		}

		/**
		 * Renders the dashboard container div with plugin info as a data attribute.
		 *
		 * @return void
		 */
		static function renderDashboard(){ ?>
			<div
				id='btnDashboard'
				data-info='<?php echo esc_attr( wp_json_encode( [
					'version' => BTNB_VERSION,
					'adminUrl' => admin_url(),
					'currentUser' => [
						'name' => wp_get_current_user()->display_name,
					],
					'startUrl' => admin_url( 'post-new.php?post_type=page&title=' . rawurlencode( __( 'Button Block', 'button-block' ) ) . '&content=' . rawurlencode( '<!-- wp:btn/button /-->' ) . '&nonce=' . wp_create_nonce( 'btnCreatePage' ) ),
					// Settings page: each saved value and the nonce of its AJAX save
					'deleteDataOnUninstall' => \BTNB\Options::deleteDataOnUninstall(),
					'uninstallNonce' => wp_create_nonce( 'btnSaveUninstallOption' ),
					'googleFonts' => \BTNB\Options::googleFonts(),
					'googleFontsNonce' => wp_create_nonce( 'btnbSaveGoogleFonts' ),
					'hideAdminMenu' => \BTNB\Options::hideAdminMenu(),
					'adminMenuNonce' => wp_create_nonce( 'btnbSaveAdminMenu' )
				], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ) ); ?>'
			></div>
		<?php }
	}
	new BTNBPlugin;
}