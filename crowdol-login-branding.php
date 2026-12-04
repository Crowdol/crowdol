<?php
/**
 * Plugin Name: Crowdol Login Branding
 * Description: Styles the WordPress login page for Crowdol and links the logo to the public site.
 * Version:     1.0.0
 *
 * Install as a must-use plugin, together with crowdol-login-logo.png, in wp-content/mu-plugins/.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'login_enqueue_scripts', function () {
	wp_enqueue_style(
		'crowdol-login-fonts',
		'https://fonts.googleapis.com/css2?family=Fraunces:wght@400;600;700&display=swap',
		array(),
		null
	);
	$logo = esc_url( WPMU_PLUGIN_URL . '/crowdol-login-logo.png' );
	?>
	<style>
		body.login { background: #F5F7FD; font-family: 'Fraunces', Georgia, serif; color: #0E1A4A; }
		#login h1 a { background-image: url(<?php echo $logo; ?>); background-size: contain; background-repeat: no-repeat; background-position: center; width: 260px; height: 70px; }
		.login form { border: 1px solid #C9D3F0; border-radius: 14px; box-shadow: none; padding: 26px 24px; }
		.login label { font-weight: 500; color: #0E1A4A; }
		.wp-core-ui .button-primary { background: #1836B2; border-color: #1836B2; border-radius: 999px; font-family: inherit; font-weight: 600; text-shadow: none; box-shadow: none; }
		.wp-core-ui .button-primary:hover, .wp-core-ui .button-primary:focus { background: #0E1A4A; border-color: #0E1A4A; }
		.login #nav a, .login #backtoblog a { color: #1836B2; }
		.login #login_error, .login .message { border-left-color: #1836B2; }
		#login::after { content: 'Shaping Your Influence'; display: block; text-align: center; margin-top: 18px; color: #4A5578; font-size: 14px; }
	</style>
	<?php
} );

add_filter( 'login_headerurl', function () {
	return home_url( '/' );
} );

add_filter( 'login_headertext', function () {
	return 'Crowdol';
} );
