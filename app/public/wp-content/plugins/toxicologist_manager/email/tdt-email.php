<?php

 // If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}

// Redefine user notification function
if ( !function_exists('wp_new_tox_notification') ) {
    function wp_new_tox_notification( $user_id ) {
        $user = new WP_User($user_id);
 		$mailer = WC()->mailer();
 		
		$blogname = wp_specialchars_decode(get_option('blogname'), ENT_QUOTES);


		$first_name = get_user_meta($user_id, 'first_name', true); 
		$last_name = get_user_meta($user_id, 'last_name', true); 
		$toxicologist_phone = get_user_meta($user_id, 'toxicologist_phone', true); 
		$toxicologist_phone_ext = get_user_meta($user_id, 'toxicologist_phone_extension', true); 
		$toxicologist_phone_pin = get_user_meta($user_id, 'toxicologist_phone_pin', true); 
		$toxicologist_phone_password = get_user_meta($user_id, 'toxicologist_phone_password', true);

		$message  = sprintf( __( 'A new toxicologist has been registered on %s:' ), $blogname ) . "\r\n\r\n";
        $message .= sprintf( __( 'Username: %s' ), $user->user_login ) . "\r\n\r\n";
        //$message .= sprintf( __( 'Email: %s' ), $user->user_email ) . "\r\n";
		$message .= sprintf( __( 'First Name: %s' ), $first_name ) . "\r\n";
		$message .= sprintf( __( 'Last Name: %s' ), $last_name ) . "\r\n";
		$message .= sprintf( __( 'Email: %s' ), $user->user_email ) . "\r\n";
		$message .= sprintf( __( 'Phone Number: %s' ), $toxicologist_phone ) . "\r\n";
		$message .= sprintf( __( 'TDT Phone extension: %s' ), $toxicologist_phone_ext ) . "\r\n";
		$message .= sprintf( __( 'TDT Phone PIN #: %s' ), $toxicologist_phone_pin ) . "\r\n";
		$message .= sprintf( __( 'TDT Phone Password: %s' ), $toxicologist_phone_password ) . "\r\n";
		$subject_admin = sprintf( __( 'A new Toxicologist is registered on %s' ), $blogname );
		

		$mailer->send( get_option( 'admin_email' ), $subject_admin, $mailer->wrap_message('New Toxicologist Registration', $message) );

		$message = sprintf(__(' You have been registered as a Toxicologist for  %s'), $blogname) . "\r\n\r\n";


		$message .= sprintf( __( 'First Name: %s' ), $first_name ) . "\r\n";
		$message .= sprintf( __( 'Last Name: %s' ), $last_name ) . "\r\n";
		$message .= sprintf( __( 'Email: %s' ), $user->user_email ) . "\r\n";
		$message .= sprintf( __( 'Phone Number: %s' ), $toxicologist_phone ) . "\r\n";
		$message .= sprintf( __( 'TDT Phone extension: %s' ), $toxicologist_phone_ext ) . "\r\n";
		$message .= sprintf( __( 'TDT Phone PIN #: %s' ), $toxicologist_phone_pin ) . "\r\n";
		$message .= sprintf( __( 'TDT Phone Password: %s' ), $toxicologist_phone_password ) . "\r\n";
		$message .= sprintf(__('Username: %s'), $user->user_login) . "\r\n\r\n";
    	$message .= __('Please set up your password by clicking the link below:') . "\r\n\r\n";
    	$message .= __(site_url("wp-login.php?action=rp&key=$key&login=" . rawurlencode($user->user_login), 'login')) . "\r\n\r\n";

    	$subject = sprintf(__('You have been registered on %s'), $blogname);

    	$mailer->send( $user->user_email, $subject, $mailer->wrap_message('Your username and password info', $message) );

		
    }
}