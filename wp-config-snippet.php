<?php
/**
 * Crowdol / Vercel login bridge: settings for wp-config.php on the WordPress origin.
 *
 * Paste ABOVE the line "/* That's all, stop editing! Happy publishing. *\/".
 * Public site: https://crowdol.vercel.app (change it here if you later add a custom domain).
 */

// 1. WordPress should present itself under the public Vercel address.
define( 'WP_HOME',    'https://crowdol.vercel.app' );
define( 'WP_SITEURL', 'https://crowdol.vercel.app' );

// 2. Same cookie names whether a request arrives through Vercel or directly.
define( 'COOKIEHASH', md5( 'https://crowdol.vercel.app' ) );

// 3. Always use HTTPS for login and admin.
define( 'FORCE_SSL_ADMIN', true );

// 4. Trust the forwarded host and protocol, but only for your own domains,
//    so a stranger cannot spoof them by calling the origin directly.
$crowdol_public_hosts = array( 'crowdol.vercel.app' );
if ( ! empty( $_SERVER['HTTP_X_FORWARDED_HOST'] ) ) {
	$crowdol_forwarded = strtolower( trim( explode( ',', $_SERVER['HTTP_X_FORWARDED_HOST'] )[0] ) );
	if ( in_array( $crowdol_forwarded, $crowdol_public_hosts, true ) ) {
		$_SERVER['HTTP_HOST'] = $crowdol_forwarded;
		if ( isset( $_SERVER['HTTP_X_FORWARDED_PROTO'] ) && false !== strpos( $_SERVER['HTTP_X_FORWARDED_PROTO'], 'https' ) ) {
			$_SERVER['HTTPS'] = 'on';
		}
	}
}
