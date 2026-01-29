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
		  echo '<div id="print-report">';
			echo "<strong>Report Download Date and User</strong><br>";
			echo "<ol>";
			foreach ($downloads as $key => $download ) {
				$arr = explode(":", $download );
				$user = get_userdata($arr[1]);
//				echo "<li>User ". $user->first_name.' '.$user->last_name. " has downloaded report file ".basename($report). " At ", date('F j, Y g:i a', $arr[0]). "</li>";
// TODO DCI: update below, previous line above
        $postID = get_post()->ID;

        $order = wc_get_order( $post->ID );

        if ( $ip_address = $order->get_customer_ip_address() ) {

        }else{
          $ip_address = '[IP Not Available]';
        }


				echo "<li>Order #". $postID . "'s report file:".basename($report)." was downloaded by the authenticated user on ", date('F j, Y g:i a', $arr[0]). ". <br/>User initially authenticated on IP Address: ". $ip_address ."</li>";

			}
			echo "</ol>";
			echo "</div>";

			echo '<input type="button" class="print-btn" value="Print Downloaded Report Data" onclick="printDiv()">';
      $stringJS = "
			<script> 
        function printDiv() { 
            var divContents = document.getElementById('print-report').innerHTML; 
            var a = window.open('', '', 'height=1000, width=1000'); 
            a.document.write('<html>'); 
            a.document.write('<body>'); 
            a.document.write(divContents); 
            a.document.write('</body></html>'); 
            a.document.close(); 
            a.print(); 
        } 
    </script> 
    <style>
      .print-btn{
      border:solid 1px #ccc;
      background:none;
      padding:5px 15px;
      text-align:center;
      }
    </style>
			";

      echo $stringJS;

      // TODO: DCI: end update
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
function my_custom_checkout_field_display_admin_order_meta($order_id) {
	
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
	
	if( empty( $parent_order_id ) ) { //Additional Tox consult is offered

		$parent_order_id = $order_id; 
		$pdf = get_post_meta($parent_order_id, '_drug_test_report', true);
		$pdf_upload_date = strtotime(get_post_meta($parent_order_id, '_drug_test_report_date', true));
		$expire_date = strtotime("+60 days", $pdf_upload_date);	
	}

	$pdf = get_post_meta($parent_order_id, '_drug_test_report', true);
	$pdf_upload_date = strtotime(get_post_meta($order_id, '_drug_test_report_date', true));
	$expire_date = strtotime("+60 days", $pdf_upload_date);
	 
	$free_consult = get_post_meta($order_id, '_free_tox_consult_count', true);
	if( $free_consult > 0 ) {
		$product_id = 699; 
	}else {
		$product_id = '';
	}

	//Show Report Section only when order status is in 
	//Report Ready, Tox Consult Requested, Tox Consult Assigned, Tox Consult Completed
	if( in_array($order_status, ['report-ready', 'tox-consult-req', 'tox-consult-assig', 'tox-consult-compl'] )) {

		if(!empty($pdf)) { //check whether report is uploaded or not ?>

			<div class="avada-order-details woocommerce-content-box full-width">
				<h2>Drug Test Report</h2>
                <p>
                	<strong>
                		<span style="color: #000000;">TEEN</span><!--
						--><span style="color: #c60001;">DRUG</span><!--
						--><span style="color: #000000;">TEST</span>
                	</strong> 
                	recommends you share the test results of your report with your child's physician.
                </p>
                
                <p>It is advised to download your report now and print out a copy for yourself. If you have questions  pertaining to the report, please request a toxicologist consult to schedule a telephone consultation.</p>
                       
                <p>
                	<a href="<?php echo get_permalink( get_option('woocommerce_myaccount_page_id')).'download-report/'.$order_id.'/';  ?>" target="_blank" class="button fusion-button button-default 
                        	button-round fusion-button-large button-large button-flat" >
                        	<i class="fa fa-bar-chart"></i>&nbsp;&nbsp;Download Test Results Now &raquo;
                    </a>
                      <?php // TODO DCI: Update this line below ?>
                    <a target="_blank" class="button fusion-button button-default button-round fusion-button-large button-large button-flat continue continue-right" href="<?php echo get_permalink( get_option('woocommerce_myaccount_page_id')).'toxicologist-consult/?order_id='.$order_id; ?>"
                          title="<?php _e('My Account - Request Toxicologist Consult','woothemes'); ?>" >
                        <i class="fa fa-phone-square"></i>&nbsp;&nbsp; Request Toxicologist Consult &raquo;
                    </a>                         
                </p>
                
                <p>
                	Your test result report was uploaded on 
                	<span style="background-color: #ddd;"> <?php echo date('m-d-Y', $pdf_upload_date); ?></span>. 
                	<br /> Access to this report will expire on 
                	<span style="background-color: #ddd;"> <?php echo date( 'm-d-Y', $expire_date ); ?> </span> .
                </p>
            </div>

		<?php } else{ //report is not uploaded ?>

			<div class="avada-order-details woocommerce-content-box full-width">
				<h2>Drug Test Report</h2>
                <p>Report is not available for viewing. Please call us at (844) 838-2559 for assistance. </p>
            </div>

		<?php }

	} //end of report section

	if (in_array($order_status, ['report-ready', 'tox-consult-req', 'tox-consult-assig', 'tox-consult-compl', 'report-expired', 'completed' ] )) {
		
		# Show Location Box if order status is in
		# Report Ready, Tox Consult Requested, Tox Consult Assigned, Tox Consult Completed, Report Expired, Completed ?>

		<div class="avada-order-details woocommerce-content-box full-width">                       
            
            <h2>Find Treatment Locations</h2>
            <p>To find treatment locations near you, click the button below and enter your address in the box above the map.</p>
            <p>
            	<a class="button fusion-button button-default button-round fusion-button-large button-large button-flat" target="_blank" href="https://findtreatment.samhsa.gov/locator" title="<?php _e('Find Treatment Locations','woothemes'); ?>">
            		<i class="fa fa-map-marker"></i>&nbsp;&nbsp;Find Treatment Locations
            		<i class="fa fa-external-link" aria-hidden="true"></i>
            	</a>
            </p>
            <p>The facilities listed are for your convenience and are for informational purposes only and are not affiliated with nor recommended by 
            	<strong>
            		<span style="color: #000000;">TEEN</span><!--
					--><span style="color: #c60001;">DRUG</span><!--
					--><span style="color: #000000;">TEST</span><!--
					--></strong>.
            </p>	
		</div>

	<?php }  #end of location section

	if(in_array($order_status, ['custom-test-offer'] )) { //check if Cutome Test is offered
		$checkout_url =	wc_get_checkout_url();
		$product_id = get_post_meta($order_id, '_tdt_custom_test_number', true);
        $product = new WC_Product($product_id); ?>

        <div class="avada-order-details woocommerce-content-box full-width">
			<h2>Drug Test Report</h2>
            
            <h3>
            	The following custom test is recommended: 
            	<span style="border-bottom: 2px solid #e80707"><?php echo $product->get_title(); ?></span>
            </h3>
    		
    		<p>
    			<a href="<?php echo $checkout_url.'?add-to-cart='.$offered_product_id.'&parent_order='.$order_id ?>" class="button fusion-button button-default button-round fusion-button-large button-large button-flat">ORDER NOW</a>

    			<a href="?no-thanks=true" class="button fusion-button button-default button-round fusion-button-large button-large button-flat pull-right">NO THANKS</a>
    		</p>

			<p>Although the results of drug testing are negative, we recommend additional testing. <a href="<?php echo esc_url( get_permalink(156) );?>">Contact Us</a> for further information.</p>
		</div> 

	<?php } #end of custom test
	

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