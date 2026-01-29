<?php
/*
Plugin Name: Sage Woo Upload Report 
Plugin URI: http://sagebridgedigital.com
Description: This plugin would allow admin to upload file from woocommerce order. 
Version: 1.0.0
Author: Sagebridge
Author URI: http://sagebridgedigital.com
Text Domain: sage-woo-upload-report
License: GPL-2.0+
License URI: http://www.gnu.org/licenses/gpl-2.0.txt
Domain Path: /languages/
*/
// Add meta box on Edit order page
add_action( 'add_meta_boxes', 'sbi_add_report_meta_box' );
function sbi_add_report_meta_box(){

	add_meta_box(
		'woocommerce-order-report',
		__( 'Add Report' ),
		'order_report',
		'shop_order',
		'side',
		'default'
	);

}

/**
 * Meta box callback - Add upload file fields
 */

function order_report( $post ){
	
	$upload_date = get_post_meta( $post->ID, '_drug_test_report_date', true );
	wp_nonce_field( 'save_order_report', 'sbi_order_report_nonce' );

	$report = get_post_meta( $post->ID, '_drug_test_report', true );

	woocommerce_wp_text_input(
		array(
			'id' => '_drug_test_report_',
			'type' => 'text',
			'value' => basename($report),
			'label' => __('Upload Report: ', 'woocommerce')
		)
	);

	woocommerce_wp_text_input(
		array(
			'id' => '_drug_test_report',
			'type' => 'hidden',
			//'class' => '',
			//'label' => __('Upload Report: ', 'woocommerce')
		)
	);
	woocommerce_wp_text_input(
		array(
		    'type' => 'button',
			'value' => 'Browse',
			'id' => '_sbi_upload_report',
			'class' => 'button button-primary',
			'label' => __('', 'woocommerce')
		)
	);
	
	woocommerce_wp_hidden_input(
		array(
			'id' => '_drug_test_report_date',
			'value' => !empty( $upload_date ) ? $upload_date : date('Y-m-d'),
		)
	);

	if( $report ) {
		echo '<p><a href="'.$report.'" target="_blank">View Report</a></p>';
	

		$downloads = get_post_meta($post->ID, '_tdt_report_download_time');
		if($downloads) {
			echo "<strong>Report Download Date and User</strong><br>";
			echo "<ol>";
			foreach ($downloads as $key => $download ) {
				$arr = explode(":", $download );
				$user = get_userdata($arr[1]);
				echo "<li>User ". $user->first_name.' '.$user->last_name. " has downloaded report file ".basename($report). " At ", date('F j, Y g:i a', $arr[0]). "</li>";
			}	
			echo "</ol>";
		}

	}

}

/**
 * Save upload file
 */
add_action( 'save_post', 'save_order_report' );
function save_order_report( $post_id ) {
	

	// Check if nonce is set
	if ( ! isset( $_POST['sbi_order_report_nonce'] ) ) {
		return $post_id;
	}

	if ( ! wp_verify_nonce( $_POST['sbi_order_report_nonce'], 'save_order_report' ) ) {
		return $post_id;
	}

	// Check that the logged in user has permission to edit this post
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return $post_id;
	}

	$report_file = sanitize_text_field( $_POST['_drug_test_report'] );
	
	if( !empty( $report_file ) ){ //only set meta value if pdf is uploaded
		update_post_meta( $post_id, '_drug_test_report', $report_file );
		
		if( empty(get_post_meta( $post_id, '_drug_test_report_date', true )) ) //only update for first time
			update_post_meta( $post_id, '_drug_test_report_date', $_POST['_drug_test_report_date'] );
	}
}

// Call the wordpress uploader
add_action( 'admin_enqueue_scripts', 'enqueue_scripts' );
function enqueue_scripts() {
    
	wp_enqueue_media();
    wp_enqueue_script('sbi_add_report_meta_box', plugin_dir_url( __FILE__ ) . 'js/file-upload.js','', array( 'jquery' ), '1.0.0',true );
 
}

/**
 * Show uploaded file/ Status to the Customer with order
 */
add_action( 'woocommerce_view_order', 'my_custom_checkout_field_display_admin_order_meta');
//add_action( 'woocommerce_order_details_after_customer_details', 'my_custom_checkout_field_display_admin_order_meta');
function my_custom_checkout_field_display_admin_order_meta($order_id){
	
	global $woocommerce;
	$order = new WC_Order($order_id);
	$order_status = $order->get_status();
	$items = $order->get_items();
	$drug_test_report_div = false;
	foreach ( $items as $item ) {        
   		$product_id = $item['product_id'];
		$term_list = wp_get_post_terms($product_id, 'product_cat', array('fields' => 'ids'));
		$item_id = $item->get_id();
	}
	
	$parent_order_id = wc_get_order_item_meta( $item_id, 'Test Order #', true );
	
	if( empty( $parent_order_id ) ){
		$parent_order_id = $order_id; //to get the previous functionality	
	}
/*
*- If order_status="Total Opiods Test Offered", display "Order Now" button with product "Total Opioids" ID:535
*- If order_status="Synthetic Cannabinoid Test Offered", display "Order Now" button with product "Synthetic Cannabinoids" ID:536
*- If order_status="Bath Salts Test Offered", display "Order Now" button with product "Synthetic Cathinones (Bath Salts)" ID:537
*- If order_status="Custom Test Offered", display "Order Now" button with product "Custom Test" ID:548
*/
	switch ($order_status) {
     case "report-ready":
         $pdf = get_post_meta($parent_order_id, '_drug_test_report', true);
		 $pdf_upload_date = strtotime(get_post_meta($order_id, '_drug_test_report_date', true));
		 $expire_date = strtotime("+60 days", $pdf_upload_date);
		 
		$free_consult = get_post_meta($order_id, '_free_tox_consult_count', true);
		if( $free_consult > 0 ){
			$product_id = 699; 
		}else{
			$product_id = '';
		}		 
		
		$drug_test_report_div = true; 
         break;
     case "total-opioids-tes":
          $offered_product_id= '535';
		  $drug_test_report_div = true;
		  break;
     case "synthetic-cannabi":
          $offered_product_id= '536';
		  $drug_test_report_div = true;
         break;
	 case "bath-salts-test-o":
          $offered_product_id= '537';
		  $drug_test_report_div = true;
         break;
	 case "custom-test-offer":
          //$offered_product_id= '548';
	 		$offered_product_id = get_post_meta( $order_id, '_tdt_custom_test_number', true );
		  	$drug_test_report_div = true;
         break;
     default:
     	
	 	$drug_test_report_div = false;
         //do nothing;
		  break;
}
		
		if ( ( true == $drug_test_report_div ) ) { ?>
			
                	<?php if ( 'report-ready' == $order_status ) {
					
                    if (!empty($pdf)){?>
                    <div class="avada-order-details woocommerce-content-box full-width">
						<h2>Drug Test Report</h2>
                        <p><strong><span style="color: #000000;">TEEN</span><span style="color: #c60001;">DRUG</span><span style="color: #000000;">TEST</span></strong> recommends you share the test results of your report with your child's physician.</p>
                       <p>It is advised to download your report now and print out a copy for yourself. If you have questions  pertaining to the report, please request a toxicologist consult to schedule a telephone consultation.</p>
                       
                        <p>                       
                        <a href="<?php echo get_permalink( get_option('woocommerce_myaccount_page_id')).'download-report/'.$order_id.'/';  ?>" target="_blank" class="button fusion-button button-default 
                        	button-round fusion-button-large button-large button-flat" ><i class="fa fa-bar-chart"></i>&nbsp;&nbsp;Download Test Results Now &raquo;</a>
                       <?php // TODO DCI: Update line below ?>
                         <a target="_blank" class="button fusion-button button-default button-round fusion-button-large button-large button-flat continue continue-right"
                         	<?php /*?>href="<?php echo site_url('?add-to-cart='.$product_id.'&order='.$order_id); ?>"<?php */?>
                          href="<?php echo get_permalink( get_option('woocommerce_myaccount_page_id')).'toxicologist-consult/?order_id='.$order_id; ?>" 
                          title="<?php _e('My Account - Request Toxicologist Consult','woothemes'); ?>">
                                <i class="fa fa-phone-square"></i>&nbsp;&nbsp;<?php _e('Request Toxicologist Consult','woothemes'); ?> &raquo;</a>
                         
                       </p>
                        <p>Your test result report was uploaded on <span style="background-color: #ddd;"> <?php echo date('m-d-Y', $pdf_upload_date); ?></span>. <br />Access to this report will expire on <span style="background-color: #ddd;"> <?php echo date( 'm-d-Y', $expire_date ); ?> </span> .</p>
                       </div>
                       <div class="avada-order-details woocommerce-content-box full-width">
                       
                        <h2>Find Treatment Locations</h2>
                        <p>To find treatment locations near you, click the button below and enter your address in the box above the map.</p>
                        <p><a class="button fusion-button button-default button-round fusion-button-large button-large button-flat" target="_blank" href="https://findtreatment.samhsa.gov/locator" title="<?php _e('Find Treatment Locations','woothemes'); ?>"><i class="fa fa-map-marker"></i>&nbsp;&nbsp;<?php _e('Find Treatment Locations','woothemes'); ?> <i class="fa fa-external-link" aria-hidden="true"></i></a></p>
                        <p>The facilities listed are for your convenience and are for informational purposes only and are not affiliated with nor recommended by <strong>
                    		<span style="color: #000000;">TEEN</span><span style="color: #c60001;">DRUG</span><span style="color: #000000;">TEST</span>
                    	</strong>.</p>	
                        </div>
                        <?php /*
                        <div class="avada-order-details woocommerce-content-box full-width">
                        	
                        	<h2>Tell Us What You Think </h2>
                       		<p>Share your experience with the Toxicologist.<a class="button fusion-button button-default button-round fusion-button-large button-large button-flat continue continue-right" href="<?php echo get_permalink( get_option('woocommerce_myaccount_page_id')).'customer-feedback/?order_id='.$order_id; ?>" title="<?php _e('Tell Us What You Think','woothemes'); ?>"><i class="fa fa-comments-o"></i>&nbsp;&nbsp;<?php _e('Tell Us What You Think','woothemes'); ?> &raquo;</a>
                        	</p>                         
                        </div>
                        */ ?>
                        
                    <?php } else{ ?>
                    <div class="avada-order-details woocommerce-content-box full-width">
					<h2>Drug Test Report</h2>
                        <p>Report is not available for viewing. Please call us at (844) 838-2559 for assistance. </p>
                        </div>
                    <?php }
                    }else {
						
                    $checkout_url = $woocommerce->cart->get_checkout_url(); 
                    $product_id = get_post_meta($order_id, '_tdt_custom_test_number', true);
                    $product = new WC_Product($product_id);
                    
                    ?>
                    <div class="avada-order-details woocommerce-content-box full-width">
					<h2>Drug Test Report</h2>
                    <h3>The fallowing custom test is recommended : <span style="border-bottom: 2px solid #e80707"><?php echo $product->get_title(); //echo wc_get_order_status_name( $order->get_status() ); ?></h3>
        			<p>
        				<a href="<?php echo $checkout_url.'?add-to-cart='.$offered_product_id.'&parent_order='.$order_id ?>" class="button fusion-button button-default button-round fusion-button-large button-large button-flat">ORDER NOW</a>

        				<a href="?no-thanks=true" class="button fusion-button button-default button-round fusion-button-large button-large button-flat pull-right">NO THANKS</a>

        			</p>

					<p>Although the results of drug testing are negative, we recommend additional testing. <a href="<?php echo esc_url( get_permalink(156) );?>">Contact Us</a> for further information.</p></div> 
                    <?php }?>
			       
		<?php }
		if( wc_ninja_product_in_order( $order ) ){

			$pdf = get_post_meta($parent_order_id, '_drug_test_report', true);
		 	$pdf_upload_date = strtotime(get_post_meta($parent_order_id, '_drug_test_report_date', true));
		 	$expire_date = strtotime("+60 days", $pdf_upload_date);
		 	if(!empty($pdf)){
		 	?>
		 		<div class="avada-order-details woocommerce-content-box full-width">
					<h2>Drug Test Report</h2>
                    <p>
                    	<strong>
                    		<span style="color: #000000;">TEEN</span><span style="color: #c60001;">DRUG</span><span style="color: #000000;">TEST</span>
                    	</strong> recommends you share the test results of your report with your child's physician.
                	</p>
                     <p>It is advised to download your report now and print out a copy for yourself. If you have questions  pertaining to the report, please request a toxicologist consult to schedule a telephone consultation.</p>
                   	<p>
                        <a href="<?php echo $pdf; ?>" target="_blank" 
                        	class="button fusion-button button-default button-round fusion-button-large button-large button-flat" >
                        	<i class="fa fa-bar-chart"></i>&nbsp;&nbsp;Download Test Results Now &raquo;
                        </a>
                    </p>

                    <p>Your test result report was uploaded on <span style="background-color: #ddd;"> <?php echo date('m-d-Y', $pdf_upload_date); ?></span>. <br />Access to this report will expire on <span style="background-color: #ddd;"> <?php echo date( 'm-d-Y', $expire_date ); ?> </span> .</p>
                </div>

                <div class="avada-order-details woocommerce-content-box full-width">
                    <h2>Find Treatment Locations</h2>
                    <p>To find treatment locations near you, click the button below and enter your address in the box above the map.</p>
                    <p>
                    	<a class="button fusion-button button-default button-round fusion-button-large button-large button-flat" 
                    		target="_blank" href="https://findtreatment.samhsa.gov/locator" 
                    		title="<?php _e('Find Treatment Locations','woothemes'); ?>">
                    	<i class="fa fa-map-marker"></i>&nbsp;&nbsp;<?php _e('Find Treatment Locations','woothemes'); ?> 
                    	<i class="fa fa-external-link" aria-hidden="true"></i>
                    	</a>
                    </p>
                    <p>The facilities listed are for your convenience and are for informational purposes only and are not affiliated with nor recommended by <strong>
                    		<span style="color: #000000;">TEEN</span><span style="color: #c60001;">DRUG</span><span style="color: #000000;">TEST</span>
                    	</strong>.</p>
                </div>
                <?php /* 
                <div class="avada-order-details woocommerce-content-box full-width">
                	
                    <h2>Tell Us What You Think </h2>
                    <p>Share your experience with the Toxicologist.
                    	<a class="button fusion-button button-default button-round fusion-button-large button-large button-flat continue continue-right" href="<?php echo get_permalink( get_option('woocommerce_myaccount_page_id')).'customer-feedback/?order_id='.$order_id; ?>" title="<?php _e('Tell Us What You Think','woothemes'); ?>"><i class="fa fa-comments-o"></i>&nbsp;&nbsp;<?php _e('Tell Us What You Think','woothemes'); ?> &raquo;</a>
					
                    </p>
                </div>
                */ ?>
		 	<?php
		 	}
		} 
}


add_action( 'woocommerce_view_order', 'tdt_custom_test_declined');
function tdt_custom_test_declined( $order_id ) {

	if(isset($_REQUEST['no-thanks'])) {

		$mailer = WC()->mailer();
		$user_id = get_post_meta( $order_id, '_customer_user', true);
		$customer = get_userdata( $user_id );
				
		$name = $customer->user_email;
		$to = get_option('admin_email');
		$subject = 'Custom Test Declined for Order #'.$order_id;
		$message = '<p>Hello Admin,</p>';
		$message .= '<p>Customer '.$customer->first_name.' '.$customer->last_name.' Order # '.$order_id.'</p>';
		$message .= '<p>Suggested custom test was declined.</p>';
		$mailer->send( $to, $subject, $mailer->wrap_message( $subject, $message ) );
	}
}