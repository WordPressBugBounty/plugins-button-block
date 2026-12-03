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
		add_action( 'admin_notices', [$this, 'renderBFCMBannerNotice'] );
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
		if( 'edit.php' === $hook || 'post.php' === $hook ){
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
			'show_ui'				=> 'true' !== get_option( 'button_block_option', '' ),
			'publicly_queryable'	=> false,
			'exclude_from_search'	=> false,
			'show_in_rest'			=> true,
			'menu_position'			=> 14,
			'menu_icon'				=> 'data:image/svg+xml;base64,' . base64_encode($menuIcon),	
			'has_archive'			=> false,
			'hierarchical'			=> false,
			'capability_type'		=> 'page',
			'rewrite'				=> [ 'slug' => 'button-block' ],
			'supports'				=> [ 'title', 'editor' ],
			'template'				=> [ ['btn/button'] ],
			'template_lock'			=> 'all'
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

		if ( !$post ) {
			return '';
		}

		if ( post_password_required( $post ) ) {
			return get_the_password_form( $post );
		}

		switch ( $post->post_status ) {
			case 'publish':
				return $this->displayContent( $post );

			case 'private':
				if (current_user_can('read_private_posts')) {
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
	 * Renders the first block from a post's content through wp_kses.
	 *
	 * @param \WP_Post $post The post object to render.
	 * @return string The sanitized rendered block HTML.
	 */
	function displayContent( $post ){
		$blocks = parse_blocks( $post->post_content );

		global $allowedposttags;
		$allowed_html = wp_parse_args( ['style' => [] ], $allowedposttags );

		return wp_kses( render_block( $blocks[0] ), $allowed_html );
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
			echo '<div class="bPlAdminShortcode" id="bPlAdminShortcode-' . esc_attr( $post_ID ) . '">
				<input value="[btn_block id=' . esc_attr( $post_ID ) . ']" onclick="copyBPlAdminShortcode(\'' . esc_attr( $post_ID ) . '\')">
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
			$actions['duplicate'] = '<a href="' . admin_url( "admin.php?action=btnDuplicatePost&_wpnonce=" . wp_create_nonce( 'btnDuplicatePost' ) . "&post={$post->ID}" ) . '">' . esc_html__( 'Duplicate', 'button-block' ) . '</a>';
		}

		return $actions;
	} // Duplicate Button Post Action

	/**
	 * Handles the post duplication admin action.
	 *
	 * Verifies nonce and capabilities, then creates a copy of the post and redirects to the editor.
	 *
	 * @return void Redirects on success, dies on failure.
	 */
	function duplicatePost(){
		if (
			!wp_verify_nonce(
				sanitize_text_field( wp_unslash( isset( $_GET['_wpnonce'] ) ? $_GET['_wpnonce'] : null ) ),
				'btnDuplicatePost'
			)
		) {
			wp_die( esc_html__( 'Invalid request.', 'button-block' ) );
		}

		if ( !isset( $_GET['post'] ) || !current_user_can( 'edit_posts') ) {
			wp_die( esc_html__( 'Permission denied.', 'button-block' ) );
		}

		$postId = absint( wp_unslash( $_GET['post'] ) );
		$post = get_post( $postId );

		if ( !$post ) {
			wp_die( esc_html__( 'Invalid post ID', 'button-block' ) );
		}

		if ( $post && !current_user_can( 'edit_post', $postId ) ) {
			wp_die( esc_html__( 'You do not have permission to duplicate this post.', 'button-block' ) );
		}

		$newPost = [
			/* translators: %s: Title of the post being duplicated. */
			'post_title' => sprintf( __( '%s (copy)', 'button-block' ), $post->post_title ),
			'post_content' => $post->post_content,
			'post_status' => $post->post_status,
			'post_type' => $post->post_type,
		];

		$newPostId = wp_insert_post( $newPost );
		wp_safe_redirect( admin_url( "post.php?action=edit&post={$newPostId}" ) );
		exit;
	} // Duplicate Button Post

	/**
	 * Renders the BFCM promotional banner on the CPT list table screen (edit.php?post_type=button-block).
	 *
	 * @return void
	 */
	public function renderBFCMBannerNotice() {
		$screen = get_current_screen();
		if ( ! $screen || 'button-block' !== $screen->post_type || 'edit' !== $screen->base ) {
			return;
		}

		// Ends with the sale and hides on Pro sites, like every other promotion (Deal)
		if ( ! Deal::isActive() ) {
			return;
		}

		if ( class_exists( '\BTNBPlugin' ) && \BTNBPlugin::isBFCMPromotionDismissed() ) {
			return;
		}

		$nonce = wp_create_nonce( 'btn_dismiss_bfcm' );
		?>
		<div class="bPlBFCMBanner btn-cpt-bfcm-banner" id="btnBFCMBanner" data-nonce="<?php echo esc_attr( $nonce ); ?>" style="margin: 16px 20px 16px 0;">
			<div class="bPlBFCMBrand" style="background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); border-right: 1px solid #bfdbfe;">
				<img src="https://ps.w.org/button-block/assets/icon-256x256.png" alt="BUTTON BLOCK" class="bPlBFCMBrandLogo" />
				<span class="bPlBFCMBrandTitle" style="color: #1d4ed8;">BUTTON BLOCK</span>
			</div>
			<div class="bPlBFCMContent">
				<div class="bPlBFCMHeadingRow">
					<h3 class="bPlBFCMHeading"><?php esc_html_e( 'Black Friday Sale: Upgrade to Button Block Pro', 'button-block' ); ?></h3>
					<span class="bPlBFCMBadge">
						<?php
						/* translators: %s: The discount, e.g. "45%" or "up to 60%". */
						echo esc_html( sprintf( __( 'Save %s', 'button-block' ), Deal::offText() ) );
						?>
					</span>
				</div>
				<p class="bPlBFCMDescription">
					<?php
					/* translators: %s: The discount, e.g. "45%" or "up to 60%". */
					echo wp_kses( sprintf( __( 'Get %s off on Button Block Pro this Black Friday!<br />Unlock popup triggers, password & email protection, email lead collection, and more.', 'button-block' ), esc_html( Deal::offText() ) ), [ 'br' => [] ] );
					?>
				</p>
				<ul class="bPlBFCMFeatures">
					<li class="bPlBFCMFeatureItem">
						<span class="bPlBFCMCheck">
							<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" width="14" height="14" fill="#16a34a"><path d="M382-240 154-468l57-57 171 171 367-367 57 57-424 424Z"/></svg>
						</span>
						<span><?php esc_html_e( 'Popup Content (Video, Audio & Docs)', 'button-block' ); ?></span>
					</li>
					<li class="bPlBFCMFeatureItem">
						<span class="bPlBFCMCheck">
							<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" width="14" height="14" fill="#16a34a"><path d="M382-240 154-468l57-57 171 171 367-367 57 57-424 424Z"/></svg>
						</span>
						<span><?php esc_html_e( 'Password & Email Protection', 'button-block' ); ?></span>
					</li>
					<li class="bPlBFCMFeatureItem">
						<span class="bPlBFCMCheck">
							<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" width="14" height="14" fill="#16a34a"><path d="M382-240 154-468l57-57 171 171 367-367 57 57-424 424Z"/></svg>
						</span>
						<span><?php esc_html_e( 'Email Lead Generation', 'button-block' ); ?></span>
					</li>
					<li class="bPlBFCMFeatureItem">
						<span class="bPlBFCMCheck">
							<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" width="14" height="14" fill="#16a34a"><path d="M382-240 154-468l57-57 171 171 367-367 57 57-424 424Z"/></svg>
						</span>
						<span><?php esc_html_e( 'Custom Download File Name', 'button-block' ); ?></span>
					</li>
				</ul>
			</div>
			<div class="bPlBFCMActions">
				<a href="<?php echo esc_url( Deal::url() ); ?>" class="bPlBFCMCtaButton">
					<?php esc_html_e( 'Unlock PRO Features →', 'button-block' ); ?>
				</a>
			</div>
			<button type="button" class="bPlBFCMDismiss" id="btnBFCMDismissBtn" aria-label="<?php esc_attr_e( 'Dismiss BFCM offer', 'button-block' ); ?>" title="<?php esc_attr_e( 'Dismiss', 'button-block' ); ?>">
				<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" width="16" height="16" fill="currentColor"><path d="M480-424 284-228q-11 11-28 11t-28-11q-11-11-11-28t11-28l196-196-196-196q-11-11-11-28t11-28q11-11 28-11t28 11l196 196 196-196q11-11 28-11t28 11q11 11 11 28t-11 28L536-480l196 196q11 11 11 28t-11 28q-11 11-28 11t-28-11L480-424Z"/></svg>
			</button>
		</div>
		<?php
	}
}
new CPT();