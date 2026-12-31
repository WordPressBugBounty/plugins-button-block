<?php
namespace BTNB\Admin;

if ( !defined( 'ABSPATH' ) ) { exit; }

/**
 * CPT class
 * Handles the 'button-block' custom post type registration, shortcode, and admin features.
 *
 * @package BTN\Admin
 */
class CPT{
	public $post_type = 'button-block';

	/**
	 * Constructor.
	 * Registers hooks for CPT, shortcode, admin columns, and row actions.
	 */
	public function __construct(){
		add_action( 'admin_enqueue_scripts', [$this, 'adminEnqueueScripts'] );
		add_action( 'init', [$this, 'onInit'] );
		add_shortcode( 'btn_block', [$this, 'onAddShortcode'] );
		add_filter( 'manage_button-block_posts_columns', [$this, 'manageBTNPostsColumns'], 10 );
		add_action( 'manage_button-block_posts_custom_column', [$this, 'manageBTNPostsCustomColumns'], 10, 2 );
		add_action( 'use_block_editor_for_post', [$this, 'useBlockEditorForPost'], 999, 2 );
		add_action( 'post_row_actions', [$this, 'postRowActions'], 10, 2 );
		add_action( 'admin_action_btnDuplicatePost', [$this, 'duplicatePost'] );
	}

	/**
	 * Enqueues admin styles and scripts for the post list and edit screens.
	 *
	 * @param string $hook The current admin page hook suffix.
	 * @return void
	 */
	function adminEnqueueScripts( $hook ){
		// Only on the Button Block list and edit screens, not those of every post type
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if( ( 'edit.php' === $hook || 'post.php' === $hook || 'post-new.php' === $hook ) && $screen && $this->post_type === $screen->post_type ){
			wp_enqueue_style( 'btn-admin-post', BTNB_DIR_URL . 'build/admin/post.css', [], BTNB_VERSION );
			wp_enqueue_script( 'btn-admin-post', BTNB_DIR_URL . 'build/admin/post.js', [], BTNB_VERSION, true );
			wp_set_script_translations( 'btn-admin-post', 'button-block', BTNB_DIR_PATH . 'languages' );
		}
	}

	/**
	 * Registers the 'button-block' custom post type on init.
	 *
	 * @return void
	 */
	function onInit(){
		$menuIcon = "<svg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 48 48' fill='#fff'><path d='M7 34Q5.75 34 4.875 33.125Q4 32.25 4 31V17Q4 15.75 4.875 14.875Q5.75 14 7 14H41Q42.25 14 43.125 14.875Q44 15.75 44 17V31Q44 32.25 43.125 33.125Q42.25 34 41 34H37.8V31H41Q41 31 41 31Q41 31 41 31V17Q41 17 41 17Q41 17 41 17H7Q7 17 7 17Q7 17 7 17V31Q7 31 7 31Q7 31 7 31H20.2V34ZM29 38 27.2 34 23.2 32.2 27.2 30.4 29 26.4 30.8 30.4 34.8 32.2 30.8 34ZM34 27.4 32.95 25.05 30.6 24 32.95 22.95 34 20.6 35.05 22.95 37.4 24 35.05 25.05Z'></path></svg>";

		register_post_type( $this->post_type, [
			'labels'			=> [
				'name'			=> __( 'Button Block', 'button-block' ),
				'singular_name'	=> __( 'Button Block', 'button-block' ),
				'add_new'		=> __( 'Add New', 'button-block' ),
				'add_new_item'	=> __( 'Add New Button', 'button-block' ),
				'edit_item'		=> __( 'Edit Button', 'button-block' ),
				'new_item'		=> __( 'New Button', 'button-block' ),
				'view_item'		=> __( 'View Button', 'button-block' ),
				'search_items'	=> __( 'Search Button', 'button-block' ),
				'not_found'		=> __( 'Sorry, we couldn\'t find any item you are looking for.', 'button-block' )
			],
			'public'				=> false,
			// "Hide from the admin menu" only hides the menu: the list and edit screens stay open for the links that point to them
			'show_ui'				=> true,
			'show_in_menu'			=> ! \BTNB\Options::hideAdminMenu(),
			'publicly_queryable'	=> false,
			'exclude_from_search'	=> false,
			'show_in_rest'			=> true,
			'menu_icon'				=> 'data:image/svg+xml;base64,' . base64_encode($menuIcon),	
			'has_archive'			=> false,
			'hierarchical'			=> false,
			'capability_type'		=> 'page',
			'rewrite'				=> [ 'slug' => 'button-block' ],
			'supports'				=> [ 'title', 'editor' ],
			// A new button starts with the Button block; any other block can be added too. The shortcode shows the Button block.
			'template'				=> [ ['btn/button'] ]
		]); // Register Post Type
	}

	/**
	 * Handles the [btn_block] shortcode output.
	 *
	 * Renders the button block content based on post status and user capabilities.
	 *
	 * @param array $atts Shortcode attributes. Accepts 'id' (int) for the post ID.
	 * @return string The rendered block HTML or empty string.
	 */
	function onAddShortcode( $atts ) {
		$atts = shortcode_atts( [ 'id' => 0 ], $atts, 'btn_block' );
		$post_id = absint( $atts['id'] );
		if ( ! $post_id ) {
			return '';
		}
		$post = get_post( $post_id );

		// Only saved buttons (the button-block post type), never the content of another post
		if ( !$post || $this->post_type !== $post->post_type ) {
			return '';
		}

		if ( post_password_required( $post ) ) {
			return get_the_password_form( $post );
		}

		switch ( $post->post_status ) {
			case 'publish':
				return $this->displayContent( $post );

			case 'private':
				if ( current_user_can( 'read_post', $post_id ) ) {
					return $this->displayContent( $post );
				}
				return '';

			case 'draft':
			case 'pending':
			case 'future':
				if ( current_user_can( 'edit_post', $post_id ) ) {
					return $this->displayContent( $post );
				}
				return '';

			default:
				return '';
		}
	}

	/**
	 * Renders the post's Button block (btn/button) through wp_kses; any other block in the post is not shown.
	 *
	 * @param \WP_Post $savedButton The saved button (button-block post) to render.
	 * @return string The sanitized rendered block HTML.
	 */
	function displayContent( $savedButton ){
		// A saved button is never rendered inside itself, however its own shortcode got into it
		static $rendering = [];
		if ( isset( $rendering[ $savedButton->ID ] ) ) {
			return '';
		}

		$button = null;
		foreach ( parse_blocks( $savedButton->post_content ) as $block ) {
			if ( 'btn/button' === ( $block['blockName'] ?? '' ) ) {
				$button = $block;
				break;
			}
		}

		if ( ! $button ) {
			return '';
		}

		// render.php prints the button's settings in a JSON script tag (type="application/json", class="btnbAttributes"),
		// which the view script needs. Only the tag is allowed back; its content is the encoded JSON render.php wrote.
		global $allowedposttags;
		$allowed_html = wp_parse_args( [
			'style'		=> [],
			'script'	=> [ 'type' => true, 'class' => true ],
		], $allowedposttags );

		// render.php checks what the author of the post holding the block may do (get_the_ID()). Here that is this saved
		// button, not the page the shortcode sits on, so the global post points at it while the button renders.
		global $post;
		$hostPost = $post;
		$post = $savedButton; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- put back below

		$rendering[ $savedButton->ID ] = true;
		$html = wp_kses( render_block( $button ), $allowed_html );
		unset( $rendering[ $savedButton->ID ] );

		$post = $hostPost; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- the page's own post again

		return $html;
	}

	/**
	 * Adds the 'ShortCode' column to the button-block post list table.
	 *
	 * @param array $defaults The existing column headers.
	 * @return array Modified column headers.
	 */
	function manageBTNPostsColumns( $defaults ) {
		unset( $defaults['date'] );
		$defaults['shortcode'] = __( 'ShortCode', 'button-block' );
		$defaults['date'] = __( 'Date', 'button-block' );
		return $defaults;
	}

	/**
	 * Renders the content for the custom 'ShortCode' column.
	 *
	 * @param string $column_name The column slug.
	 * @param int    $post_ID     The current post ID.
	 * @return void
	 */
	function manageBTNPostsCustomColumns( $column_name, $post_ID ) {
		if ( 'shortcode' === $column_name ) {
			echo '<div class="btnbAdminShortcode" id="btnbAdminShortcode-' . esc_attr( $post_ID ) . '">
				<input value="[btn_block id=' . esc_attr( $post_ID ) . ']" onclick="btnbCopyShortcode(\'' . esc_attr( $post_ID ) . '\')">
				<span class="tooltip">' . esc_html__( 'Copy To Clipboard', 'button-block' ) . '</span>
			</div>';
		}
	}

	/**
	 * Forces the block editor for button-block post type.
	 *
	 * @param bool     $use  Whether to use the block editor.
	 * @param \WP_Post $post The post object.
	 * @return bool True for button-block posts, original value otherwise.
	 */
	function useBlockEditorForPost($use, $post){
		if ( $this->post_type === $post->post_type ) {
			return true;
		}
		return $use;
	}

	/**
	 * Adds a 'Duplicate' action link to the post row actions for button-block posts.
	 *
	 * @param array    $actions The existing row actions.
	 * @param \WP_Post $post    The current post object.
	 * @return array Modified row actions.
	 */
	function postRowActions( $actions, $post ){
		if ( $this->post_type === $post->post_type ) {
			$actions['duplicate'] = '<a href="' . esc_url( admin_url( "admin.php?action=btnDuplicatePost&_wpnonce=" . wp_create_nonce( 'btnDuplicatePost_' . $post->ID ) . "&post={$post->ID}" ) ) . '">' . esc_html__( 'Duplicate', 'button-block' ) . '</a>';
		}

		return $actions;
	} // Duplicate Button Post Action

	/**
	 * Handles the post duplication admin action.
	 *
	 * Verifies the nonce (tied to the button) and capabilities, then creates a draft copy of a saved
	 * button and redirects to the editor.
	 *
	 * @return void Redirects on success, dies on failure.
	 */
	function duplicatePost(){
		$postId = isset( $_GET['post'] ) ? absint( wp_unslash( $_GET['post'] ) ) : 0;

		if (
			!$postId || !wp_verify_nonce(
				sanitize_text_field( wp_unslash( isset( $_GET['_wpnonce'] ) ? $_GET['_wpnonce'] : '' ) ),
				'btnDuplicatePost_' . $postId
			)
		) {
			wp_die( esc_html__( 'Invalid request.', 'button-block' ) );
		}

		if ( !current_user_can( 'edit_posts') ) {
			wp_die( esc_html__( 'Permission denied.', 'button-block' ) );
		}

		$post = get_post( $postId );

		// Only saved buttons can be duplicated here
		if ( !$post || $this->post_type !== $post->post_type ) {
			wp_die( esc_html__( 'Invalid post ID', 'button-block' ) );
		}

		if ( $post && !current_user_can( 'edit_post', $postId ) ) {
			wp_die( esc_html__( 'You do not have permission to duplicate this post.', 'button-block' ) );
		}

		$newPost = [
			/* translators: %s: Title of the post being duplicated. */
			'post_title' => sprintf( __( '%s (copy)', 'button-block' ), $post->post_title ),
			'post_content' => $post->post_content,
			'post_status' => 'draft', // the copy is reviewed before it is published
			'post_type' => $post->post_type,
		];

		// wp_insert_post() unslashes what it gets, so slash the copy first or the backslashes in the blocks are lost
		$newPostId = wp_insert_post( wp_slash( $newPost ) );
		wp_safe_redirect( admin_url( "post.php?action=edit&post={$newPostId}" ) );
		exit;
	} // Duplicate Button Post

}
new CPT();