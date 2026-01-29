<?php
// Add meta box on Edit order page to assign toxicologist.
add_action( 'add_meta_boxes', 'sbi_add_toxicologist_consult_form_meta_box' );
function sbi_add_toxicologist_consult_form_meta_box(){

	add_meta_box(
		'woocommerce_toxicologist_consult_form',
		__( 'Toxicologist Consult Form - Submitted by customer' ),
		'toxicologist_consult_form_meta',
		'shop_order',
		'normal',
		'default'
	);

}

/**
 * Meta box callback - Add upload file fields
 */

function toxicologist_consult_form_meta( $post ){
	$order_post_id = $post->ID;
	//$interested_toxicologist = get_post_meta( $post->ID, 'consult_interested_user', true ) ;
	$assigned_toxicologist = get_post_meta( $post->ID, 'assigned_toxicologist', true ) ;
	//Info required for Toxicologist email
	$secected_timeslot = get_user_meta( $assigned_toxicologist, 'selected_timeslot_odr_'.$post->ID, true );
	//$scheduled_time = get_post_meta( $post_id, 'timeslot_'.$secected_timeslot.'range_start', true ) ;
	
	$order = new WC_Order($order_post_id);
	if(  !if_virtual_product_order($order_post_id ) || wc_ninja_product_in_order( $order ) ){
		
		echo '<h3>Customer submitted following - </h3><table border="0">';
		for($i=1; $i<=3 ; $i++ ){
				
			$bgcolor ='background-color: #17a05e; color:#FFF;';
			$selected_by = 'Selected by Toxicologist';
				
			$timezone = get_post_meta( $post->ID, 'timeslot_'.$i.'_timezone', true );
			if( $i == 3 ){
				echo '<tr><th style="padding:5px;text-align:left; '. $bgcolor .'">Evening Time Slot - '. $i .'</th></tr>';
			}else{
				echo '<tr><th style="padding:5px;text-align:left; '. $bgcolor .'">Daytime Time Slot '.$i .'</th></tr>';
			}
				
			echo '<tr><td style="padding:5px;"><b>From '.get_post_meta($post->ID, 'timeslot_'.$i.'range_start', true).' 
				To '.get_post_meta($post->ID, 'timeslot_'.$i.'range_end', true).' '.$timezone.'</b></td></tr>';
			echo '<tr><td style="padding:5px;">Contact Phone #  <b>'.get_post_meta($post->ID, 'timeslot_'.$i.'_contact', true).' </td></tr>';
			echo '<tr><td>&nbsp;</td></tr>';
		}
		echo '</table>';

	}		
				
	/*if ( !if_virtual_product_order($order_post_id ) ) {
				
							
				echo '<h3>Customer submitted following - </h3><table border="0">';
			
			
			
			for($i=1; $i<=3 ; $i++ ){
				
				if($i==$secected_timeslot) {
					$bgcolor ='background-color: #17a05e; color:#FFF;';
					$selected_by = 'Selected by Toxicologist';
					}
				else {
					$bgcolor ='background-color: #f2f2f2;'; 
					$selected_by ='';
					}
				
				$timezone = get_post_meta( $post->ID, 'timeslot_'.$i.'_timezone', true );
				if( $i == 3 ){
					echo '<tr><th style="padding:5px;text-align:left; '. $bgcolor .'">Evening Time Slot - '. $selected_by .'</th></tr>';
				}else{
					echo '<tr><th style="padding:5px;text-align:left; '. $bgcolor .'">Daytime Time Slot '.$i .'- '. $selected_by .'</th></tr>';
				}
				
				echo '<tr><td style="padding:5px;"><b>From '.get_post_meta($post->ID, 'timeslot_'.$i.'range_start', true).' 
									To '.get_post_meta($post->ID, 'timeslot_'.$i.'range_end', true).' '.$timezone.'</b></td></tr>';
				echo '<tr><td style="padding:5px;">Contact Phone #  <b>'.get_post_meta($post->ID, 'timeslot_'.$i.'_contact', true).' </td></tr>';
				echo '<tr><td>&nbsp;</td></tr>';
			}
			
				
				echo '</table>';
				
	}*/
	
}

