<?php
// Add meta box on Edit order page to assign toxicologist.
add_action( 'add_meta_boxes', 'sbi_add_assign_toxicologist_meta_box' );
function sbi_add_assign_toxicologist_meta_box(){

	add_meta_box(
		'woocommerce-assign-toxicologist',
		__( 'Assign Toxicologist' ),
		'assign_toxicologist',
		'shop_order',
		'side',
		'default'
	);

}

/**
 * Meta box callback - Add upload file fields
 */

function assign_toxicologist( $post ){
	wp_nonce_field( 'save_assigned_toxicologist', 'tdt_assign_toxicologist_nonce' );
	$interested_toxicologist = get_post_meta( $post->ID, 'consult_interested_user', true ) ;
	$assigned_toxicologist = get_post_meta( $post->ID, 'assigned_toxicologist', true ) ;
	//echo $assigned_toxicologist;
	$selected ='';
	
	
	if($interested_toxicologist){
		echo '<p>The following Toxicologists have expressed interest in accepting the consultation.</p>';
		//echo'<pre>';print_r($interested_toxicologist);
		foreach($interested_toxicologist as $toxicologist){
			
		$user_info = get_userdata($toxicologist);
		//echo'<pre>';print_r($user_info);
			if ($user_info){
			$user_first_name = get_user_meta( $toxicologist, 'first_name', true );
			$user_last_name = get_user_meta( $toxicologist, 'last_name', true );
		
			?>
            
            <p class="form-field product_field_type">
            <div class="radio">
                    <label class="radio-inline">
                      <input type="radio" name="_interested_toxicologist" id="<?php echo '_interested_toxicologist'.$toxicologist ?>" value="<?php echo $toxicologist ?>" <?php echo $assigned_toxicologist == $toxicologist ? 'checked' : ''; ?>>
                      <?php echo $user_first_name.' '.$user_last_name. ' <small>('.$user_info->user_email.')</small> ';?>    
                    </label>
                </div>
            </p>
			<?php
			}
		}
	}else echo '<p>No one expressed interest in accepting the consultation.</p>';
}

/**
 * Save upload file
 */
add_action( 'save_post', 'save_assigned_toxicologist' );
function save_assigned_toxicologist( $post_id ) {
	
	// Check if nonce is set
	if ( ! isset( $_POST['tdt_assign_toxicologist_nonce'] ) ) {
		return $post_id;
	}

	if ( ! wp_verify_nonce( $_POST['tdt_assign_toxicologist_nonce'], 'save_assigned_toxicologist' ) ) {
		return $post_id;
	}

	// Check that the logged in user has permission to edit this post
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return $post_id;
	}

	$assigned_toxicologist = sanitize_text_field( $_POST['_interested_toxicologist'] );
	update_post_meta( $post_id, 'assigned_toxicologist', $assigned_toxicologist );
	
	$toxicologist_assigned_mail_sent = get_post_meta($post_id,'toxicologist_assigned_mail_sent',true);
	if ( isset( $_POST['_interested_toxicologist'] ) && empty($toxicologist_assigned_mail_sent)  ) {
	
	//Send email to Toxicologist and admin for the assignment.
	
			global $woocommerce;
			$mailer = WC()->mailer();
			
			//Info required for admin email
			$assigned_toxicologist_data = get_userdata($assigned_toxicologist);
			$toxicologist_first_name = get_user_meta( $assigned_toxicologist, 'first_name', true );
			$toxicologist_last_name = get_user_meta( $assigned_toxicologist, 'last_name', true );
			$toxicologist_phone = get_user_meta( $assigned_toxicologist, 'toxicologist_phone', true );
			
			//Info required for Toxicologist email
			$secected_timeslot = get_user_meta( $assigned_toxicologist, 'selected_timeslot_odr_'.$post_id, true );
			$scheduled_time = get_post_meta( $post_id, 'timeslot_'.$secected_timeslot.'range_start', true ) ;
			//$contact_number = get_post_meta( $post_id, 'timeslot_'.$secected_timeslot.'_contact', true ) ;
			$contact_number = get_post_meta( $post_id, 'timeslot_1_contact', true ) ;
			
			//Info required for customer email
			$customer_user_id = get_post_meta( $post_id, '_customer_user', true );
			$customer_billing_email = get_post_meta( $post_id, '_billing_email', true );
			
			//Admin email
			$subject_admin = 'Toxicologist Assigned for Order #'.$post_id;
			$admin_message = 'This is confirmation that a toxicologist has been assigned for a consult on Order #'.$post_id.' - <table border="0" width="100%" style="border:1px solid #f2f2f2">';
			
				$admin_message .='<tr><th style="background-color: #f2f2f2;">Assigned Toxicologist Details</th></tr>';
				$admin_message .='<tr><td><b>Name- </b>'.$toxicologist_first_name.' '.$toxicologist_last_name. '</td></tr>';
				$admin_message .='<tr><td><b>Email- </b>'.$assigned_toxicologist_data->user_email.' </td></tr>';
				$admin_message .='<tr><td><b>Phone- </b>'.$toxicologist_phone.' </td></tr>';
				$admin_message .='<tr><td>&nbsp;</td></tr>';
				$admin_message .='<tr><th style="background-color: #f2f2f2;">Consultation Appointment Details</th></tr>';
				//$admin_message .='<tr><td><b>Selected Time- </b>'.$scheduled_time.'</td></tr>';
				
				for($i=1; $i<=3 ; $i++ ){
					if( $i == 3 ){
						$time_slot_text = 'Evening Time Slot';
					}else{
						$time_slot_text = 'Daytime Time Slot '.$i;
					}
					
					$slots = get_post_meta( $post_id, 'timeslot_'.$i.'range_start', true );	
					$timezone = get_post_meta( $post_id, 'timeslot_'.$i.'_timezone', true );	
					$admin_message .='<tr><td>';		
					$admin_message .='<div><span style="color:#cc0000;font-weight:bold;">'.$time_slot_text.': </span>'.$slots.' '.$timezone.'</div>';
					$admin_message .='</td></tr>';
					
					$phone = Toxicologist_Manager::format_phone_us( get_post_meta( $post_id, 'timeslot_'.$i.'_contact', true ) ) ;
					$admin_message .='<tr><td><b>Customer\'s Contact Number - </b>'.Toxicologist_Manager::format_phone_us($phone).' </td></tr>';
				}
				
				$admin_message .='</table>';
			
			$mailer->send( get_option( 'admin_email' ), $subject_admin, $mailer->wrap_message('Toxicologist Assigned', $admin_message) );
			
			//Toxicologist email
			$assigned_toxicologist_subject = 'Consultation Assigned for Order #'.$post_id;
			
				$assigned_toxicologist_message = 'Thank you for your interest in consulting on Order #'.$post_id.' You have been assigned to perform a telephone consultation on this case. You will need to communicate with the customer to confirm the specific time slot. - <table border="0" width="100%" style="border:1px solid #f2f2f2">';
				
				$assigned_toxicologist_message .='<tr><th style="background-color: #f2f2f2;">Consultation Appointment Details</th></tr>';
				//$assigned_toxicologist_message .='<tr><td><b>Selected Time- </b>'.$scheduled_time.'</td></tr>';
				
				for($i=1; $i<=3 ; $i++ ){
					if( $i == 3 ){
						$time_slot_text = 'Evening Time Slot';
					}else{
						$time_slot_text = 'Daytime Time Slot '.$i;
					}
					
					$slots = get_post_meta( $post_id, 'timeslot_'.$i.'range_start', true );	
					$timezone = get_post_meta( $post_id, 'timeslot_'.$i.'_timezone', true );
					$assigned_toxicologist_message .='<tr><td>';			
					$assigned_toxicologist_message .='<div><span style="color:#cc0000;font-weight:bold;">'.$time_slot_text.': </span>'.$slots.' '.$timezone.'</div>';
					$assigned_toxicologist_message .='</td></tr>';
					$phone = Toxicologist_Manager::format_phone_us( get_post_meta( $post_id, 'timeslot_'.$i.'_contact', true ) ) ;
					$assigned_toxicologist_message .='<tr><td><b>Customer\'s Contact Number - </b>'.Toxicologist_Manager::format_phone_us($phone).' </td></tr>';
				}
				
				$assigned_toxicologist_message .='<tr><td>Please login into your account page to get more details.'.
				 get_permalink( get_option('woocommerce_myaccount_page_id')).'consult-order/?order_id='.$post_id.'</td></tr>';
				$assigned_toxicologist_message .='<tr><td>Please be sure to complete the Toxicologist Feedback form after you\'ve completed the consult. You\'ll be able to access it from account page</td></tr></table>';
			
			$mailer->send( $assigned_toxicologist_data->user_email, $assigned_toxicologist_subject, $mailer->wrap_message('Consultation request assigned to you', $assigned_toxicologist_message) );
			
			//customer email
			$customer_subject = 'Toxicologist consultation request approved and assigned for Order #'.$post_id;
			
				$customer_message = 'Thank you for requesting a consultation with a toxicologist. We are pleased to inform you that a toxicologist has been assigned and will be contacting you';
				$customer_message = '<table border="0" width="100%" style="border:1px solid #f2f2f2">';
				//$customer_message .='<tr><th style="background-color: #f2f2f2;">Assigned Toxicologist Details</th></tr>';
				//$customer_message .='<tr><td><b>Name- </b>'.$toxicologist_first_name.' '.$toxicologist_last_name. '</td></tr>';
				//$customer_message .='<tr><td><b>Email- </b>'.$assigned_toxicologist_data->user_email.' </td></tr>';
				//$customer_message .='<tr><td>&nbsp;</td></tr>';
				$customer_message .='<tr><th style="background-color: #f2f2f2;">Consultation Appointment Date/Time</th></tr>';
				//$customer_message .='<tr><td><b>Selected Time- </b>'.$scheduled_time.'</td></tr>';
				$customer_message .='<tr><td>';
				for($i=1; $i<=3 ; $i++ ){
					if( $i == 3 ){
						$time_slot_text = 'Evening Time Slot';
					}else{
						$time_slot_text = 'Daytime Time Slot '.$i;
					}
					
					$slots = get_post_meta( $post_id, 'timeslot_'.$i.'range_start', true );	
					$timezone = get_post_meta( $post_id, 'timeslot_'.$i.'_timezone', true );			
					$customer_message .='<div><span style="color:#cc0000;font-weight:bold;">'.$time_slot_text.': </span>'.$slots.' '.$timezone.'</div>';
				}
				$customer_message .='</td></tr>';
				//$customer_message .='<tr><td><b>Your contact # - </b>'.$contact_number.' </td></tr>';
				$customer_message .='</table>';
			
			$mailer->send( $customer_billing_email, $customer_subject, $mailer->wrap_message('Toxicologist Consultation Scheduled', $customer_message) );
			//update_post_meta( $post_id, 'toxicologist_assigned_mail_sent', true );
			
	}
}