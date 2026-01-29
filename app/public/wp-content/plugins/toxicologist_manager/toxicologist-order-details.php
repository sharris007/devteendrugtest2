<?php 
$order_id = $_REQUEST['order_id'];

//Shravan
$order = new WC_Order($order_id);
foreach( $order->get_items() as $item ){ //there always will be one product in cart.
	$item_id = $item->get_id();
}
	
$parent_order_id = wc_get_order_item_meta( $item_id, 'Test Order #', true ); // I hope there always will be one Parent Order 

if( empty( $parent_order_id ) ){
	$parent_order_id = $order_id; //to get the previous functionality	
}
//end Shravan
$pdf = get_post_meta($parent_order_id, '_drug_test_report', true);
$user_id = get_current_user_id();
//Info required for Toxicologist Consult 
$secected_timeslot = get_user_meta( $user_id, 'selected_timeslot_odr_'.$order_id, true );
$scheduled_time = get_post_meta( $order_id, 'timeslot_'.$secected_timeslot.'range_start', true ) ;
$contact_number = get_post_meta( $order_id, 'timeslot_'.$secected_timeslot.'_contact', true ) ;
			
?>
<h2>Consult Order# <?php echo $order_id; ?> Details 
	<a class="button fusion-button button-default button-round fusion-button-large button-large button-flat continue" 
    	href="<?php echo get_permalink( get_option('woocommerce_myaccount_page_id') ).'toxicologist-feedback/?order_id='.$order_id; ?>" 
        title="<?php _e('Add Feedback','woothemes'); ?>"><i class="fa fa-comments-o"></i>&nbsp;&nbsp;
		<?php _e('Enter Consult Notes','woothemes'); ?> &raquo;</a></h2>
<table class="shop_table_responsive">
<?php if (!empty($pdf)){?>
<tr>
	<th><?php _e( 'Test Report:', 'woocommerce' ); ?></th>
    <td><a href="<?php echo $pdf; ?>" target="_blank" class="button fusion-button button-default button-round fusion-button-large button-large button-flat" ><i class="fa fa-bar-chart"></i>&nbsp;&nbsp;VIEW REPORT OF TESTING RESULTS &raquo;</a></td>
</tr>
<?php }?>

<?php /*?><?php if (!empty($secected_timeslot)){?>
<tr class="order">
	<th><?php _e( 'Appointment Date/time:', 'woocommerce' ); ?></th>				
    <td class="order-date" data-title="<?php esc_attr_e( 'Appointment Date/time', 'woocommerce' ); ?>">
						<time datetime="<?php echo $scheduled_time; ?>" title="<?php echo esc_attr( strtotime( $scheduled_time ) ); ?>">
						<?php echo $scheduled_time; ?></time>
					</td>
                    </tr>
                    <th><?php _e( 'Contact Number:', 'woocommerce' ); ?></th>
                    <td><?php echo $contact_number ;?></td>
                    
</tr>
<?php }?><?php */?>
<tr class="order">
	<th><?php _e( 'Appointment Daytime Time Slot 1:', 'woocommerce' ); ?></th>
	<td class="order-date" data-title="<?php esc_attr_e( 'Appointment Daytime Time Slot 1', 'woocommerce' ); ?>">
    	<?php 
			$slots = get_post_meta( $order_id, 'timeslot_1range_start', true );
			$phone = Toxicologist_Manager::format_phone_us( get_post_meta( $order_id, 'timeslot_1_contact', true )) ;
			$timezone = get_post_meta( $order_id, 'timeslot_1_timezone', true );
			echo '<time datetime="'.$slots.'" title="'.strtotime($slots).'" >'.$slots.' '.$timezone.'</time>';
			echo '<br><i class="fa fa-phone"></i> <a href="tel:'.$phone.'">'.$phone.'</a>';
		?>
    </td>  
</tr>
<tr class="order">
	<th><?php _e( 'Appointment Daytime Time Slot 2:', 'woocommerce' ); ?></th>
	<td class="order-date" data-title="<?php esc_attr_e( 'Appointment Daytime Time Slot 2', 'woocommerce' ); ?>">
    	<?php 
			$slots = get_post_meta( $order_id, 'timeslot_2range_start', true );
			$phone = Toxicologist_Manager::format_phone_us( get_post_meta( $order_id, 'timeslot_2_contact', true )) ;
			$timezone = get_post_meta( $order_id, 'timeslot_2_timezone', true );
			echo '<time datetime="'.$slots.'" title="'.strtotime($slots).'" >'.$slots.' '.$timezone.'</time>';
			echo '<br><i class="fa fa-phone"></i> <a href="tel:'.$phone.'">'.$phone.'</a>';
		?>
    </td>  
</tr>
<tr class="order">
	<th><?php _e( 'Appointment Evening Time Slot:', 'woocommerce' ); ?></th>
	<td class="order-date" data-title="<?php esc_attr_e( 'Appointment Evening Time Slot', 'woocommerce' ); ?>">
    	<?php 
			$slots = get_post_meta( $order_id, 'timeslot_3range_start', true );
			$phone = Toxicologist_Manager::format_phone_us( get_post_meta( $order_id, 'timeslot_3_contact', true )) ;
			$timezone = get_post_meta( $order_id, 'timeslot_3_timezone', true );
			echo '<time datetime="'.$slots.'" title="'.strtotime($slots).'" >'.$slots.' '.$timezone.'</time>';
			echo '<br><i class="fa fa-phone"></i> <a href="tel:'.$phone.'">'.$phone.'</a>';
		?>
    </td>  
</tr>

	<tr><th colspan="2"><h3>General Information</h3></th></tr>		
            <tr>
                <th><?php _e( 'Parent First Name:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($parent_order_id, 'cif_parent_first_name', true); ?></td>
            </tr>
    
            <?php /*?><tr>
                <th><?php _e( 'Parent Middle Name:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($order_id, 'cif_parent_middle_name', true); ?></td>
            </tr><?php */?>
    
            <tr>
                <th><?php _e( 'Parent Last Name:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($parent_order_id, 'cif_parent_last_name', true); ?></td>
            </tr>
            <tr>
                <th><?php _e( 'Client Identification Number:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($parent_order_id, 'cif_identification_order', true); ?></td>
            </tr>
        	
           <?php /*?> <tr>
                <th><?php _e( 'Last 4 digits of Parent Social Security Number:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($order_id, 'cif_parent_ssn', true); ?></td>
            </tr><?php */?>
            
            <tr>
                <th><?php _e( 'Age of Subject:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($parent_order_id, 'cif_age_of_subject', true); ?></td>
            </tr>
    <tr><th colspan="2"><h3>Medications</h3></th></tr>		
            <tr>
                <th><?php _e( 'Known Prescribed Medications:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($parent_order_id, 'cif_prescribed_medications', true); ?></td>
            </tr>
            
            <tr>
                <th><?php _e( 'Over the Counter and/or Herbal Medications:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($parent_order_id, 'cif_other_medications', true); ?></td>
            </tr>
            
            <tr>
                <th><?php _e( 'Family Member&#39;s Medications in House:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($parent_order_id, 'cif_family_members_medications', true); ?></td>
            </tr>
    <tr><th colspan="2"><h3>History</h3></th></tr>		
            <tr>
                <th><?php _e( 'History of drug and/or alcohol abuse:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($parent_order_id, 'cif_history', true); ?></td>
            </tr>
    <tr><th colspan="2"><h3>Observations</h3></th></tr>		
            <tr>
                <th><?php _e( 'Changes in behavior:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($parent_order_id, 'cif_if_changes_in_behavior', true); ?></td>
            </tr>
            
            <tr>
                <th><?php _e( 'If observed, how often and when:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($parent_order_id, 'cif_if_observed', true); ?></td>
            </tr>
            
            <tr>
                <th><?php _e( 'Changes in physical appearance:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($parent_order_id, 'cif_changes_in_physical_appearance', true); ?></td>
            </tr>
            
            <tr>
                <th><?php _e( 'Changes in speech pattern:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($parent_order_id, 'cif_changes_in_speech_pattern', true); ?></td>
            </tr>
            
            <tr>
                <th><?php _e( 'Changes in sleep pattern:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($parent_order_id, 'cif_changes_in_sleep_pattern', true); ?></td>
            </tr>
            <tr>
                <th><?php _e( 'Pupils Dilated:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($parent_order_id, 'cif_pupil_size', true); ?></td>
            </tr>
            
            <tr>
                <th><?php _e( 'Possible clues of drug use:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($parent_order_id, 'cif_possible_clues_of_drug_use', true); ?></td>
            </tr>
	<?php /*?><tr><th colspan="2"><h3>FedEx Pick-up or Drop-off</h3></th></tr>	
			<tr>
                <th><?php _e( 'Sample Pick-up Location:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($order_id, 'fedex_pickup_info_radio_fields', true); ?></td>
            </tr>
			<tr>
                <th><?php _e( 'Address 1:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($order_id, 'fedex_pickup_info_address_one', true); ?></td>
            </tr>
			<tr>
                <th><?php _e( 'Address 2:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($order_id, 'fedex_pickup_info_address_two', true); ?></td>
            </tr>
			<tr>
                <th><?php _e( 'Town/City:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($order_id, 'fedex_pickup_info_city', true); ?></td>
            </tr>
			<tr>
                <th><?php _e( 'State:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($order_id, 'fedex_pickup_info_state', true); ?></td>
            </tr>
			<tr>
                <th><?php _e( 'Zip:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($order_id, 'fedex_pickup_info_zip', true); ?></td>
            </tr><?php */?>
			<tr><th colspan="2"><h3>Treatment Professional Info</h3></th></tr>
	       <?php /*?> <tr>
                <th><?php _e( 'Where would you want the test kit to be mailed to you?:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($order_id, 'cif_additional', true); ?></td>
            </tr><?php */?>
            <tr>
                <th><?php _e( 'Is Subject in Treatment?:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($parent_order_id, 'cif_subject_in_treatment', true); ?></td>
            </tr>
            <tr>
                <th><?php _e( 'Professionals Name:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($parent_order_id, 'cif_treatment_professional_name', true); ?></td>
            </tr>
			<tr>
                <th><?php _e( 'Professionals Phone:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($parent_order_id, 'cif_treatment_professional_phone', true); ?></td>
            </tr>
			
			<tr>
                <th><?php _e( 'Professionals Email:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($parent_order_id, 'cif_treatment_professional_email', true); ?></td>
            </tr>
            
            <tr>
                <th><?php _e( 'Permission to notify the therapist:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($parent_order_id, 'cif_agree', true); ?></td>
            </tr>
    </table>