<?php
/**
 * Plugin Name: Force HTTP on local
 * Description: Forces home_url, site_url, and checkout to http when host is localhost/.local/127.0.0.1 to avoid net::ERR_SSL_PROTOCOL_ERROR (including checkout).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return true when the current site URL host is local (localhost, .local, 127.0.0.1).
 */
function force_http_on_local_is_local() {
	$home = defined( 'WP_HOME' ) ? WP_HOME : get_option( 'home', '' );
	return (
		$home !== ''
		&& (
			strpos( $home, 'localhost' ) !== false
			|| strpos( $home, '.local' ) !== false
			|| strpos( $home, '127.0.0.1' ) !== false
		)
	);
}

/**
 * Replace https with http in URL when on local.
 */
function force_http_on_local_url( $url ) {
	if ( ! force_http_on_local_is_local() || ! is_string( $url ) ) {
		return $url;
	}
	return str_replace( 'https://', 'http://', $url );
}

add_filter( 'home_url', 'force_http_on_local_url', 1, 1 );
add_filter( 'site_url', 'force_http_on_local_url', 1, 1 );

// Disable WooCommerce "Force SSL checkout" on local so checkout URL is not forced to https.
add_filter( 'pre_option_woocommerce_force_ssl_checkout', 'force_http_on_local_no_ssl_checkout', 1, 1 );
function force_http_on_local_no_ssl_checkout( $value ) {
	if ( force_http_on_local_is_local() ) {
		return 'no';
	}
	return $value;
}

// Force checkout page permalink and checkout URL to http on local (WooCommerce may still force https via is_ssl() otherwise).
add_filter( 'woocommerce_get_checkout_page_permalink', 'force_http_on_local_url', 1, 1 );
add_filter( 'woocommerce_get_checkout_url', 'force_http_on_local_url', 1, 1 );
