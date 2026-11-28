<?php
if ( !defined( 'ABSPATH' ) ) { exit; }

$id = wp_unique_id( 'lpbLottiePlayer-' );

$attributes = is_array( $attributes ?? null ) ? $attributes : [];

// The link becomes the player's href, so only allow safe schemes (drops javascript:, data:, vbscript:, ...).
if ( isset( $attributes['link'] ) ) {
	$attributes['link'] = is_string( $attributes['link'] ) ? esc_url_raw( trim( $attributes['link'] ), [ 'http', 'https', 'mailto', 'tel' ] ) : '';
}

// Hex-encode markup characters so entity-encoded payloads can't decode inside the HTML attribute.
$attributesJSON = wp_json_encode( $attributes, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT );
?>
<div
	<?php echo get_block_wrapper_attributes(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped internally by get_block_wrapper_attributes(). ?>
	id='<?php echo esc_attr( $id ); ?>'
	data-attributes='<?php echo esc_attr( $attributesJSON ); ?>'
></div>