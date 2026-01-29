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
	wp_nonce_field( 'save_order_report', 'sbi_order_report_nonce' );

	woocommerce_wp_text_input(
		array(
			'id' => '_drug_test_report',
			'type' => 'attachment',
			'class' => '',
			'label' => __('Upload Report: ', 'woocommerce')
		)
	);
	woocommerce_wp_text_input(
		array(
		    'type' => 'button',
			'value' => 'Browse',
			'id' => '_sbi_upload_report',
			'class' => '',
			'label' => __('', 'woocommerce')
		)
	);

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
	update_post_meta( $post_id, '_drug_test_report', $report_file );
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
	$drug_test_report_div = false;
	
/*
*- If order_status="Total Opiods Test Offered", display "Order Now" button with product "Total Opioids" ID:535
*- If order_status="Synthetic Cannabinoid Test Offered", display "Order Now" button with product "Synthetic Cannabinoids" ID:536
*- If order_status="Bath Salts Test Offered", display "Order Now" button with product "Synthetic Cathinones (Bath Salts)" ID:537
*- If order_status="Custom Test Offered", display "Order Now" button with product "Custom Test" ID:548
*/
	switch ($order_status) {
     case "report-ready":
         $pdf = get_post_meta($order_id, '_drug_test_report', true);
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
          $offered_product_id= '548';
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
                        <p>If necessary, you may request a telephone consultation with a toxicologist.</p>
                        <p>
                        <a href="<?php echo $pdf; ?>" target="_blank" class="button fusion-button button-default button-round fusion-button-large button-large button-flat" ><i class="fa fa-bar-chart"></i>&nbsp;&nbsp;View Testing Results &raquo;</a>
                        
                        <a class="button fusion-button button-default button-round fusion-button-large button-large button-flat continue continue-right" href="<?php echo get_permalink( get_option('woocommerce_myaccount_page_id')).'toxicologist-consult/?order_id='.$order_id; ?>" title="<?php _e('My Account - Request Toxicologist Consult','woothemes'); ?>"><i class="fa fa-phone-square"></i>&nbsp;&nbsp;<?php _e('Request Toxicologist Consult','woothemes'); ?> &raquo;</a>
                       </p>
                       </div>
                       <div class="avada-order-details woocommerce-content-box full-width">
                       
                        <h2>Find Treatment Locations</h2>
                        <p>To find possible treatment locations near you, click the button below and enter your address in the box above the map.</p>
                        <p><a class="button fusion-button button-default button-round fusion-button-large button-large button-flat" target="_blank" href="https://findtreatment.samhsa.gov/locator" title="<?php _e('Find Treatment Locations','woothemes'); ?>"><i class="fa fa-map-marker"></i>&nbsp;&nbsp;<?php _e('Find Treatment Locations','woothemes'); ?> <i class="fa fa-external-link" aria-hidden="true"></i></a></p>
                        </div>
                        <div class="avada-order-details woocommerce-content-box full-width">
                        
                        <h2>Tell Us What You Think </h2>
                       <p>Share your experience with the Toxicologist.<a class="button fusion-button button-default button-round fusion-button-large button-large button-flat continue continue-right" href="<?php echo get_permalink( get_option('woocommerce_myaccount_page_id')).'customer-feedback/?order_id='.$order_id; ?>" title="<?php _e('Tell Us What You Think','woothemes'); ?>"><i class="fa fa-comments-o"></i>&nbsp;&nbsp;<?php _e('Tell Us What You Think','woothemes'); ?> &raquo;</a>
                        </p>
                        </div>
                        
                    <?php } else{ ?>
                    <div class="avada-order-details woocommerce-content-box full-width">
					<h2>Drug Test Report</h2>
                        <p>Report is not available for viewing. Please call us at (844) 838-2559 for assistance. </p>
                        </div>
                    <?php }
                    }else {
						
                    $checkout_url = $woocommerce->cart->get_checkout_url(); ?>
                    <div class="avada-order-details woocommerce-content-box full-width">
					<h2>Drug Test Report</h2>
                    <h3>Report Negative. <?php echo wc_get_order_status_name( $order->get_status() ); ?></h3>
        			<p><a href="<?php echo $checkout_url.'?add-to-cart='.$offered_product_id ?>" class="button fusion-button button-default button-round fusion-button-large button-large button-flat">ORDER NOW</a></p>
					<p>Although the results of drug testing are negative, we recommend additional testing. <a href="<?php echo esc_url( get_permalink(156) );?>">Contact Us</a> for further information.</p></div> 
                    <?php }?>
			       
		<?php }
		
		 /*?>if ($order_status == 'client-intake-req'){
			// Get the cif_req_timestamp to ckeck if CIF form already submitted.
							$is_cif_completed = get_post_meta( $order_id, 'cif_req_timestamp', true ); 
							$virtual_product  = if_virtual_product_order( $order->id );
							//echo $virtual_product;
							if((!$is_cif_completed) && ($virtual_product!=1) ){
								echo '<a style="margin-bottom:20px;" class="button fusion-button button-default button-round fusion-button-large button-large button-flat" href="'.get_permalink( get_option('woocommerce_myaccount_page_id')).'cif-form/?order_id='.$order_id.'"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i>&nbsp;&nbsp;Step 2 Incomplete: Enter Client Info &raquo;</a>';
						 	 }
			}<?php */
}