<?php
if ( !defined( 'ABSPATH' ) ) { exit; }

if ( ! function_exists( 'btnb_fs' ) ) {
	/**
	 * Initializes and returns the Freemius Lite SDK instance for the free version.
	 *
	 * @return \FSLite The Freemius Lite SDK instance.
	 */
	function btnb_fs() {
		global $btnb_fs;

		if ( !isset( $btnb_fs ) ) {
			require_once BTNB_DIR_PATH . '/vendor/freemius-lite/start.php';

			$disableAdminMenu = \BTNB\Options::hideAdminMenu();

			$btnb_fs = fs_lite_dynamic_init( [
				'id'					=> '13491',
				'slug'					=> 'button-block',
				'__FILE__'				=> BTNB_DIR_PATH . 'index.php',
				'premium_slug'			=> 'button-block-pro',
				'type'					=> 'plugin',
				'public_key'			=> 'pk_8fb5be7805414bb29e5b06c24566a',
				'is_premium'			=> false,
				'menu'					=> [
					'slug'			=> $disableAdminMenu ? 'button-block' : 'edit.php?post_type=button-block',
					'first-path'	=> $disableAdminMenu ? 'tools.php?page=button-block' : 'edit.php?post_type=button-block&page=button-block',
					'parent'		=> $disableAdminMenu ? [
						'slug'	=> 'tools.php'
					] : null
				]
			] );

			// When another plugin has loaded the full Freemius SDK, Freemius Lite hands over to it, and
			// the full SDK would deactivate this plugin when Button Block Pro is activated. Both stay active.
			if ( method_exists( $btnb_fs, 'add_filter' ) ) {
				$btnb_fs->add_filter( 'deactivate_on_activation', '__return_false' );
			}
		}

		return $btnb_fs;
	}

	btnb_fs();

	/*
	 * Close button of the SDK's "confirm your email" notice. WordPress adds the button when the page loads, before the
	 * SDK draws the notice, so it goes missing. Ask WordPress to add it again once the notice is there; the SDK then
	 * remembers the click, so the notice stays closed.
	 */
	add_action( 'admin_enqueue_scripts', static function () {
		$accounts = get_option( 'fs_lite_accounts' );
		if ( empty( $accounts['admin_notices']['button-block']['activation_pending'] ) || ! current_user_can( 'manage_options' ) ) {
			return;
		}

		wp_add_inline_script(
			'common',
			'document.addEventListener( "DOMContentLoaded", function() {
				var notice = document.getElementById( "button-blockFsLiteNotice" );
				var addButton = function() {
					var isDrawn = !! notice.querySelector( "p" );
					isDrawn && jQuery( document ).trigger( "wp-updates-notice-added" );
					return isDrawn;
				};

				if ( notice && ! addButton() ) {
					new MutationObserver( function( list, observer ) {
						addButton() && observer.disconnect();
					} ).observe( notice, { childList: true } );
				}
			} );'
		);
	} );

	do_action( 'btnb_fs_loaded' );
}
