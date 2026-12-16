<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$prizma_lpc_base = plugin_dir_url( __FILE__ );
$prizma_lpc_html = file_get_contents( plugin_dir_path( __FILE__ ) . 'landing.html' );

// Caminhos relativos da página estática -> URLs do plugin.
$prizma_lpc_html = str_replace(
	array( '"assets/', '"fonts/', 'url(fonts/' ),
	array( '"' . $prizma_lpc_base . 'assets/', '"' . $prizma_lpc_base . 'fonts/', 'url(' . $prizma_lpc_base . 'fonts/' ),
	$prizma_lpc_html
);

$prizma_lpc_whatsapp = get_option( 'prizma_lpc_whatsapp' );
if ( $prizma_lpc_whatsapp ) {
	$prizma_lpc_html = str_replace( 'const WHATSAPP = "5500000000000";', 'const WHATSAPP = "' . esc_js( $prizma_lpc_whatsapp ) . '";', $prizma_lpc_html );
}

if ( get_option( 'prizma_lpc_wp_hooks' ) ) {
	ob_start();
	wp_head();
	$prizma_lpc_head = ob_get_clean();
	ob_start();
	wp_footer();
	$prizma_lpc_footer = ob_get_clean();
	$prizma_lpc_html = str_replace( '</head>', $prizma_lpc_head . '</head>', $prizma_lpc_html );
	$prizma_lpc_html = str_replace( '</body>', $prizma_lpc_footer . '</body>', $prizma_lpc_html );
}

echo $prizma_lpc_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML estático do próprio plugin.
