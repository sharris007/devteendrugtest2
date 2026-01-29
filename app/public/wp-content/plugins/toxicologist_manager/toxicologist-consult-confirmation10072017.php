<?php
// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}

class Toxicologist_consult_interest{
	
	function __construct(){
	
		/*$this->options = get_option( 'wcleca_options' );		
		add_action( 'wp', [ $this, 'check_query_string' ] );*/
		add_shortcode( 'TOXICOLOGIST_CONSULT_CONFIRMATION', array( $this, 'display' ) );		
	}
	
	function display(){
	
		//check page has query string or not
		if( ( empty( $_REQUEST['order_id'] ) || empty( $_REQUEST['iu_id'] )||  empty( $_REQUEST['hcode'] )|| empty( $_REQUEST['ts'] ) ) ) {
			
			echo '<meta http-equiv="refresh" content="1; url='.home_url().'">';			
			return ob_get_clean();
		}
		
		$post_id = absint( $_REQUEST['order_id'] );
		$user_id = absint( $_REQUEST['iu_id'] );
		$hash_code = esc_attr( $_REQUEST['hcode'] );
		$timeslot = esc_attr( $_REQUEST['ts'] );
		
		$user_hash_code = get_user_meta( $user_id, 'consult_odr_'.$post_id, true );
		
		if( $user_hash_code ){
			
			if( $hash_code == $user_hash_code ){
				
				if( $value = get_post_meta( $post_id, 'consult_interested_user', true ) ){
					
					$value[] =  $user_id ;
					//add unique user
					$value = array_unique( $value );
					
					update_post_meta( $post_id, 'consult_interested_user', $value );
				}else{					
					add_post_meta( $post_id, 'consult_interested_user', array($user_id) );
				}	
				
				$saved_timeslot = get_user_meta( $user_id, 'selected_timeslot_odr_'.$post_id, true );
				if( !empty ( $saved_timeslot )){
					update_user_meta( $user_id, 'selected_timeslot_odr_'.$post_id, $timeslot );
				}else{					
					add_user_meta( $user_id, 'selected_timeslot_odr_'.$post_id, $timeslot );
				}	
				
				
				//once the user confirms the timeslot remove hash code from the user meta
				delete_user_meta( $user_id, 'consult_odr_'.$post_id );
				$html = "Thank you for indicating your interest in conducting this consult. We will notify you shortly if you have been assigned to the case.";
				
			}else{
				$html = "There is some error, Please contact Administrator.";
			}			
		}else{			
			$html = "You have already indicated your interest in ​conducting this consult. We will notify you shortly if you have been assigned to the case.";
		}
		
		return $html;	
	}

}
new Toxicologist_consult_interest();