<?php
namespace BTNB;

if ( !defined( 'ABSPATH' ) ) { exit; }

/**
 * Options class
 * Everything the plugin stores lives in one option, btnbOptions, and is read and written here.
 *
 * @package BTN
 */
class Options {
	/**
	 * The option that holds all the plugin's settings.
	 */
	const OPTION = 'btnbOptions';

	/**
	 * Options of earlier versions: btn_options (delete_data_on_uninstall; its bfcm_2026_dismissed list of the ended sale is dropped) and
	 * button_block_option ('true' hid the admin menu, saved from Settings > General). They move into btnbOptions once and are then deleted.
	 */
	const LEGACY_OPTIONS = [ 'btn_options', 'button_block_option' ];

	/**
	 * Constructor.
	 * Registers options-related hooks.
	 */
	public function __construct() {
		add_action( 'wp_ajax_btnSaveUninstallOption', [ $this, 'saveUninstallOption' ] );
		add_action( 'wp_ajax_btnbSaveGoogleFonts', [ $this, 'saveGoogleFonts' ] );
		add_action( 'wp_ajax_btnbSaveAdminMenu', [ $this, 'saveAdminMenu' ] );
	}

	/**
	 * Default values.
	 *
	 * @return array
	 */
	public static function defaults() {
		return [
			'deleteDataOnUninstall'	=> false,
			// Whether a font chosen in a button's Typography settings loads from Google Fonts. Off until an administrator turns it on.
			'googleFonts'			=> false,
			// Whether the Button Block menu is hidden; the dashboard then sits under Tools.
			'hideAdminMenu'			=> false,
		];
	}

	/**
	 * Retrieves all plugin options, merged with defaults.
	 *
	 * @return array The plugin options.
	 */
	public static function getOptions() {
		$options = get_option( self::OPTION, false );

		if ( false === $options ) {
			$options = self::migrate();
		}

		return wp_parse_args( is_array( $options ) ? $options : [], self::defaults() );
	}

	/**
	 * Updates plugin options.
	 *
	 * @param array $new_options The options to update.
	 * @return bool True on success, false on failure.
	 */
	public static function updateOptions( $new_options ) {
		$options = self::getOptions();
		$updated_options = array_merge( $options, array_intersect_key( $new_options, self::defaults() ) );
		return update_option( self::OPTION, $updated_options );
	}

	/**
	 * Moves the options of earlier versions into btnbOptions and deletes them. It runs once: it always saves
	 * btnbOptions, also when there was nothing to move.
	 *
	 * @return array The saved options.
	 */
	private static function migrate() {
		$options	= self::defaults();
		$old		= get_option( 'btn_options', [] );
		$old		= is_array( $old ) ? $old : [];

		if ( isset( $old['delete_data_on_uninstall'] ) ) {
			$options['deleteDataOnUninstall'] = (bool) $old['delete_data_on_uninstall'];
		}

		$options['hideAdminMenu'] = 'true' === get_option( 'button_block_option', '' );

		update_option( self::OPTION, $options );

		// The old rows stay for now, so going back to an earlier version keeps these settings.
		// This version reads only btnbOptions; the uninstall cleanup deletes the old rows with the rest (uninstall.php in
		// Button Block, includes/Uninstall.php in Button Block Pro).

		return $options;
	}

	/**
	 * Whether data is deleted when the plugin is uninstalled ("Delete data on uninstall" on the Settings page).
	 *
	 * @return bool
	 */
	public static function deleteDataOnUninstall() {
		return (bool) self::getOptions()['deleteDataOnUninstall'];
	}

	/**
	 * Whether an administrator allowed fonts to load from Google Fonts ("Load Google Fonts" on the Settings page).
	 *
	 * @return bool
	 */
	public static function googleFonts() {
		return (bool) self::getOptions()['googleFonts'];
	}

	/**
	 * Whether the Button Block menu is hidden ("Hide Button Block from the admin menu" on the Settings page).
	 *
	 * @return bool
	 */
	public static function hideAdminMenu() {
		return (bool) self::getOptions()['hideAdminMenu'];
	}

	/**
	 * URL of a dashboard page, under the Button Block menu or, while that is hidden, under Tools.
	 *
	 * @param string $route Router path, e.g. 'settings'.
	 * @return string
	 */
	public static function dashboardUrl( $route = 'welcome' ) {
		$page = self::hideAdminMenu() ? 'tools.php?page=button-block' : 'edit.php?post_type=button-block&page=button-block';

		return admin_url( $page . '#/' . $route );
	}

	/**
	 * Reads the "enabled" toggle of a Settings page AJAX save after checking its nonce and the capability.
	 *
	 * @param string $action The nonce action.
	 * @return bool
	 */
	private function checkToggleRequest( $action ) {
		check_ajax_referer( $action, 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( __( 'Permission denied.', 'button-block' ), 403 );
		}

		return isset( $_POST['enabled'] ) && 'true' === sanitize_text_field( wp_unslash( $_POST['enabled'] ) );
	}

	/**
	 * Saves the "delete data on uninstall" option via AJAX.
	 *
	 * @return void
	 */
	public function saveUninstallOption() {
		$enabled = $this->checkToggleRequest( 'btnSaveUninstallOption' );

		self::updateOptions( [ 'deleteDataOnUninstall' => $enabled ] );

		wp_send_json_success( [
			'enabled' => $enabled,
			'message' => $enabled
				? __( 'All plugin data will be deleted when uninstalled.', 'button-block' )
				: __( 'Plugin data will be preserved when uninstalled.', 'button-block' )
		] );
	}

	/**
	 * Saves the "Load Google Fonts" option via AJAX.
	 *
	 * @return void
	 */
	public function saveGoogleFonts() {
		$enabled = $this->checkToggleRequest( 'btnbSaveGoogleFonts' );

		self::updateOptions( [ 'googleFonts' => $enabled ] );

		wp_send_json_success( [
			'enabled' => $enabled,
			'message' => $enabled
				? __( 'Google Fonts are on. Fonts chosen in the buttons now load from Google.', 'button-block' )
				: __( 'Google Fonts are off. Nothing is loaded from Google.', 'button-block' )
		] );
	}

	/**
	 * Saves the "Hide Button Block from the admin menu" option via AJAX.
	 *
	 * @return void
	 */
	public function saveAdminMenu() {
		$enabled = $this->checkToggleRequest( 'btnbSaveAdminMenu' );

		self::updateOptions( [ 'hideAdminMenu' => $enabled ] );

		wp_send_json_success( [
			'enabled'	=> $enabled,
			// The dashboard moves with the menu, so the page reloads at its new address
			'redirect'	=> self::dashboardUrl( 'settings' ),
			'message'	=> $enabled
				? __( 'The menu is hidden. Button Block is now under Tools.', 'button-block' )
				: __( 'The Button Block menu is shown again.', 'button-block' )
		] );
	}
}
new Options();
