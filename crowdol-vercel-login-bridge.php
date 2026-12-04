<?php
/**
 * Plugin Name: Crowdol Vercel Login Bridge
 * Description: Lets a Vercel-hosted site check whether a visitor is logged in to WordPress.
 * Version:     1.0.0
 *
 * Install as a must-use plugin: wp-content/mu-plugins/crowdol-vercel-login-bridge.php
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * GET /wp-json/crowdol/v1/session
 *
 * Reads the visitor's WordPress "logged in" cookie and says who they are.
 * It reveals nothing unless the request carries a valid login cookie.
 */
add_action( 'rest_api_init', function () {
	register_rest_route( 'crowdol/v1', '/session', array(
		'methods'             => 'GET',
		'permission_callback' => '__return_true',
		'callback'            => function () {
			nocache_headers();
			header( 'Cache-Control: private, no-store, max-age=0' );

			// The REST API ignores cookies without a nonce, so check the cookie directly.
			$user_id = wp_validate_auth_cookie( '', 'logged_in' );
			if ( ! $user_id ) {
				return new WP_REST_Response( array( 'loggedIn' => false ), 200 );
			}

			$user = get_userdata( $user_id );
			if ( ! $user ) {
				return new WP_REST_Response( array( 'loggedIn' => false ), 200 );
			}

			return new WP_REST_Response( array(
				'loggedIn' => true,
				'user'     => array(
					'id'    => (int) $user_id,
					'name'  => $user->display_name,
					'roles' => array_values( (array) $user->roles ),
				),
			), 200 );
		},
	) );
} );
