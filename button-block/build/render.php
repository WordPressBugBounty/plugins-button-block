<?php
if ( !defined( 'ABSPATH' ) ) { exit; }

$btnbId = wp_unique_id( 'btnButton-' );

// Block attributes live in the block comment, where KSES never sees them, and are
// handed to the front-end script below. Clean every one of them here so a Contributor
// can't store markup that runs on the page: the icon SVG, the popup content and URLs,
// the text and the style values. The JSON below is also hex-encoded so stored HTML
// entities can't decode back into tags.
$btnbPostId = isset( $block->context['postId'] ) ? (int) $block->context['postId'] : (int) get_the_ID();

// Popups are a Pro feature this plugin never shows, so a button saved with Pro keeps its popup to itself: its content
// is neither rendered nor printed
unset( $attributes['popup'] );
$btnbAttributes = BTNB\Functions::sanitizeAttributes( $attributes, $btnbPostId );

// Extract attributes with defaults
$btnbIcon = $btnbAttributes['icon'] ?? [];
$btnbAnimationType = isset( $btnbAttributes['animationType'] ) ? sanitize_text_field( $btnbAttributes['animationType'] ) : '';
$btnbUrl = isset( $btnbAttributes['url'] ) ? esc_url_raw( $btnbAttributes['url'] ) : '';

if( isset( $btnbIcon['class'] ) && !empty( $btnbIcon['class'] ) ){
	wp_enqueue_style( 'btnb-font-awesome' );
}
if( !empty( $btnbAnimationType ) ){
	wp_enqueue_script( 'btnb-aos' );
	wp_enqueue_style( 'btnb-aos' );
}

// esc_url_raw() above already allows only safe protocols. The address goes into JSON for the view script, which sets it
// as the link itself, so it stays raw: esc_url() would turn every "&" into "&#038;" and break links with a query string.
$btnbAttributes['url'] = $btnbUrl;

// A button protected with Button Block Pro (password, email or login) keeps its destination private here too
if ( 'none' !== ( $btnbAttributes['security'] ?? 'none' ) ) {
	unset( $btnbAttributes['url'] );
}
unset( $btnbAttributes['securityPassword'] );

// The settings go in a script tag right inside the block, never in an attribute: WordPress removes script tags from
// the HTML of authors without unfiltered_html, so the view script knows only this block wrote them. Any author can type
// a div with this block's class and their own data-* attributes, but not this script.
// "[" is escaped inside the strings, so WordPress doesn't run shortcodes in the finished JSON. With JSON_HEX_QUOT every
// second part between quotes is the inside of a string.
$btnbJson = explode( '"', (string) wp_json_encode( $btnbAttributes, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ) );
foreach ( $btnbJson as $btnbIndex => $btnbPart ) {
	if ( 1 === $btnbIndex % 2 ) {
		$btnbJson[ $btnbIndex ] = str_replace( '[', '\u005b', $btnbPart );
	}
}
?>
<div
	<?php // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() is properly escaped ?>
	<?php echo get_block_wrapper_attributes(); ?>
	id='<?php echo esc_attr( $btnbId ); ?>'
><?php wp_print_inline_script_tag( implode( '"', $btnbJson ), [ 'type' => 'application/json', 'class' => 'btnbAttributes' ] ); ?></div>
