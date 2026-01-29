<?php
 // If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}


// Redefine user notification function
if ( !function_exists('wp_new_user_notification') ) {
    function wp_new_user_notification( $user_id, $deprecated = null, $notify = '' ) {
	global $woocommerce;
	$mailer = WC()->mailer();
	//$WC_Email = new WC_Email_Customer_New_Account();
						/*$WC_Email = new WC_Email_Customer_New_Account();
						$WC_Email->trigger( $item['ID'],$user_pass = '', $password_generated = true );
						
						
						$mailer = WC()->mailer();
						$res= $mailer->send( $to, $subject, $mailer->wrap_message($subject, $message) ); */
	
	//$WC_Email = new WC_Email();
    if ( $deprecated !== null ) {
        _deprecated_argument( __FUNCTION__, '4.3.1' );
    }
 
    global $wpdb, $wp_hasher;
    $user = get_userdata( $user_id );
 
    // The blogname option is escaped with esc_html on the way into the database in sanitize_option
    // we want to reverse this for the plain text arena of emails.
    $blogname = wp_specialchars_decode(get_option('blogname'), ENT_QUOTES);
 
    if ( 'user' !== $notify ) {
        $switched_locale = switch_to_locale( get_locale() );
        $message  = sprintf( __( 'New user registration on your site %s:' ), $blogname ) . "\r\n\r\n";
        $message .= sprintf( __( 'Username: %s' ), $user->user_login ) . "\r\n\r\n";
        $message .= sprintf( __( 'Email: %s' ), $user->user_email ) . "\r\n";
 
        //@wp_mail( get_option( 'admin_email' ), sprintf( __( '[%s] New User Registration' ), $blogname ), $message );
		$subject_admin = sprintf( __( '[%s] New User Registration' ), $blogname );
		//$WC_Email->send(get_option( 'admin_email' ), $subject_admin , $WC_Email->wrap_message($subject_admin, $message));
		$mailer->send( get_option( 'admin_email' ), $subject_admin, $mailer->wrap_message('New User Registration', $message) );
        
        if ( $switched_locale ) {
            restore_previous_locale();
        }
    }
 
    // `$deprecated was pre-4.3 `$plaintext_pass`. An empty `$plaintext_pass` didn't sent a user notification.
    if ( 'admin' === $notify || ( empty( $deprecated ) && empty( $notify ) ) ) {
        return;
    }
 
    // Generate something random for a password reset key.
    $key = wp_generate_password( 20, false );
 
    /** This action is documented in wp-login.php */
    do_action( 'retrieve_password_key', $user->user_login, $key );
 
    // Now insert the key, hashed, into the DB.
    if ( empty( $wp_hasher ) ) {
        $wp_hasher = new PasswordHash( 8, true );
    }
    $hashed = time() . ':' . $wp_hasher->HashPassword( $key );
    $wpdb->update( $wpdb->users, array( 'user_activation_key' => $hashed ), array( 'user_login' => $user->user_login ) );
 
    $switched_locale = switch_to_locale( get_user_locale( $user ) );
 
    $message = sprintf(__('Username: %s'), $user->user_login) . "\r\n\r\n";
    $message .= __('To set your password, visit the following address:') . "\r\n\r\n";
    $message .= __(site_url("wp-login.php?action=rp&key=$key&login=" . rawurlencode($user->user_login), 'login')) . "\r\n\r\n";
 
    $message .= wp_login_url() . "\r\n";
 
    //wp_mail($user->user_email, sprintf(__('[%s] Your username and password info'), $blogname), $message);
	$subject = sprintf(__('[%s] Your username and password info'), $blogname);
	//$WC_Email->send($user->user_email, $subject , $WC_Email->wrap_message($subject, $message),$headers = "Content-Type: text/html\r\n");
 	$res = $mailer->send( $user->user_email, $subject, $mailer->wrap_message('Your username and password info', $message) );
	
    if ( $switched_locale ) {
        restore_previous_locale();
    }
}
}