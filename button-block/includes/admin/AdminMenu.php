<?php
namespace BTNB\Admin;

if ( !defined( 'ABSPATH' ) ) { exit; }

/**
 * AdminMenu class
 * Adds the dashboard submenu page under the Button Block menu.
 *
 * @package BTN\Admin
 */
class AdminMenu {
	public $post_type = 'button-block';

	/**
	 * Constructor.
	 * Registers the admin menu hook. "Hide Button Block from the admin menu" is on the dashboard's Settings page (btnbOptions['hideAdminMenu']).
	 */
	public function __construct() {
		add_action( 'admin_menu', [ $this, 'adminMenu' ] );
	}

	/**
	 * Adds the 'Help & Demos' submenu page under the button-block CPT menu.
	 *
	 * @return void
	 */
	function adminMenu() {
		add_submenu_page(
			'edit.php?post_type=' . $this->post_type,
			__( 'Help & Demos - Button Block', 'button-block' ),
			__( 'Help & Demos', 'button-block' ),
			'manage_options',
			'button-block',
			[ \BTNBPlugin::class, 'renderDashboard' ]
		);
	}
}
new AdminMenu();