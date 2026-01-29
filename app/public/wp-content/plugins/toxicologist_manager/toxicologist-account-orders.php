<?php //Toxicologist My Consults page on my account 

echo '<h2 style="margin-top:20px;">My Consults </h2>	';	
if (!function_exists('get_post_id_by_meta_key_and_value')) {
	/**
	 * Get post id from meta key and value
	 * @param string $key
	 * @param mixed $value
	 * @return int|bool
	 * @author David M&aring;rtensson <david.martensson@gmail.com>
	 */
	function get_post_id_by_meta_key_and_value($key, $value) {
		global $wpdb;
		$sql = $wpdb->prepare(
			"SELECT * FROM {$wpdb->postmeta} WHERE meta_key='%s' AND meta_value='%s'",
			$key,
			$value
		);
		$meta = $wpdb->get_results($sql);
		return $meta;
		
		
	}
}
		$user = wp_get_current_user();
		$user_id =$user->ID;
		$meta_key = 'assigned_toxicologist';
		$meta_value =  $user_id;
		$assigned_toxicologist_orders = get_post_id_by_meta_key_and_value($meta_key, $meta_value);
		
		
		
		if(!empty ($assigned_toxicologist_orders)){
		?>
        
			<table class="shop_table shop_table_responsive my_account_orders">

                <thead>
                    <tr>
                        <th class="order-number"><span class="nobr"><?php _e( 'Order', 'woocommerce' ); ?></span></th>
                        <th class="order-date"><span class="nobr"><?php _e( 'Appointment Date/Time', 'woocommerce' ); ?></span></th>
                        <th class="order-date"><span class="nobr"><?php _e( 'Contact Number', 'woocommerce' ); ?></span></th>
                        <th class="order-actions">&nbsp;</th>
                    </tr>
                </thead>

				<tbody>
				<?php
				foreach($assigned_toxicologist_orders as $assigned_order){
					 //$meta = get_post_meta($assigned_order); 
					 global $woocommerce; 
					 // 1) Get the Order object
					 //
					 $order_id = $assigned_order->post_id;
					 //$order = new WC_Order( $order_id );
					 $order = get_metadata('post',$order_id );
					 
					 //Info required for Toxicologist email
					$secected_timeslot = get_user_meta( $user_id, 'selected_timeslot_odr_'.$order_id, true );
					$scheduled_time = get_post_meta( $order_id, 'timeslot_'.$secected_timeslot.'range_start', true ) ;
					$contact_number = get_post_meta( $order_id, 'timeslot_'.$secected_timeslot.'_contact', true ) ;
    
				?>
				<tr class="order">
					<td class="order-number" data-title="<?php esc_attr_e( 'Order', 'woocommerce' ); ?>">
						<a href="<?php echo get_permalink( get_option('woocommerce_myaccount_page_id') ).'consult-order/?order_id='.$order_id; ?>" title="<?php _e('View Details','woothemes'); ?>"><?php echo $order_id;?></a>
					</td>
					<td class="order-date" data-title="<?php esc_attr_e( 'Appointment Date/time', 'woocommerce' ); ?>">
						<?php /*?><time datetime="<?php echo $scheduled_time; ?>" title="<?php echo esc_attr( strtotime( $scheduled_time ) ); ?>">
						<?php echo $scheduled_time; ?></time><?php */?>
                        <?php 
							for($i=1; $i<=3 ; $i++ ){
								$slots = get_post_meta( $order_id, 'timeslot_'.$i.'range_start', true );
								$timezone = get_post_meta( $order_id, 'timeslot_'.$i.'_timezone', true );
								echo '<time datetime="'.$slots.'" title="'.strtotime($slots).'" >'.$slots.' '.$timezone.'</time>';
								if( $i != 3 )
									echo '<br>';
							}
						?>
					</td>
                    <td>
						<?php //echo $contact_number ;?>
                        <?php 
							for($i=1; $i<=3 ; $i++ ){
								$phone = Toxicologist_Manager::format_phone_us( get_post_meta( $order_id, 'timeslot_'.$i.'_contact', true )) ;
								echo '<a href="tel:'.$phone.'">'.$phone.'</a>';
								if( $i != 3 )
									echo '<br>';
							}
						?>
                    </td>
                    <td><a href="<?php echo get_permalink( get_option('woocommerce_myaccount_page_id') ).'consult-order/?order_id='.$order_id; ?>" title="<?php _e('View Details','woothemes'); ?>"><?php _e('View Details','woothemes'); ?></a>


                        </td>
                    </tr>
				<?php } //End foreach ?>
           		</tbody></table>
            	<?php
				
		}else { 
			echo 'No orders assigned!';
		} // end if