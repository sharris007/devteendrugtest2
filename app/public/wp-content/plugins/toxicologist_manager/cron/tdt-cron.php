<?php
// If this file is called directly, abort.

if ( ! defined( 'ABSPATH' ) ) {
	die;
}

class TDT_Cron{
	
	public function __construct(){
		
		add_action('wp', [ $this, 'tdt_cron_activation' ] );
		
		add_action('tdt_send_feedback_reminder', [ $this, 'send_reminder' ] );
		add_action('tdt_send_report_uploaded_reminder', [ $this, 'send_report_uploaded_reminder' ] );
		add_action('tdt_update_order_status_to_report_expired', [ $this, 'update_status' ] );
		add_action('tdt_send_customer_feedback_request_notification', [$this, 'send_customer_feedback_request_notification']);
		add_action('tdt_send_custom_test_offered_customer_take_no_action', [$this, 'send_custom_test_offered_notification']);
	}
	
	public function tdt_cron_activation(){
		
		foreach( $this->get_cron_tasks() as $hook_name => $frequency ) {		
			if (!wp_next_scheduled( $hook_name )) {				
				wp_schedule_event( time(), $frequency, $hook_name ); // hourly, daily, twicedaily, three_minutes
			}
		}		
	}
	
	public function get_cron_tasks(){
		$cron_tasks = [
				'tdt_send_feedback_reminder' => 'daily',
				'tdt_send_report_uploaded_reminder' => 'daily',
				'tdt_update_order_status_to_report_expired' => 'daily',
				'tdt_send_customer_feedback_request_notification' => 'daily',
				'tdt_send_custom_test_offered_customer_take_no_action' => 'daily'
			];
		return $cron_tasks;
	}
	
	public function send_report_uploaded_reminder(){
		
		$args = array(
			'post_type'   => 'shop_order',
			'post_status' => 'wc-report-ready', 
			'posts_per_page' => -1,
			'meta_key'    => '_drug_test_report_date',
			'meta_query' => array(
				'relation' => 'OR',
				array(
					'key' => '_drug_test_report_date',
					'value' => date( 'Y-m-d', strtotime("-30 days", strtotime(date('Y-m-d')))),
					'compare' => '='
				),
				array(
					'key' => '_drug_test_report_date',
					'value' => date( 'Y-m-d', strtotime("-45 days", strtotime(date('Y-m-d')))),
					'compare' => '='
				)
			)
		);
		
		// Get all customer orders
		$orders = get_posts( $args );
		if( !empty($orders) ){	
			$mailer = WC()->mailer();
			foreach( $orders as $order ){
				$upload_date = strtotime( get_post_meta( $order->ID, '_drug_test_report_date', true ) );
				$expire_date = strtotime("+60 days", $upload_date);
				$cid = get_post_meta( $order->ID, '_customer_user', true );
				$customer = get_userdata( $cid );
				
				
				$subject = 'Reminder email';
				$message = '<p>This is a friendly reminder that a test result report was uploaded on '.date( 'm-d-Y', $upload_date).'. Access to this report will expire on '.date( 'm-d-Y', $expire_date).'. You may log-in to your portal to view the report.</p>
							<p>To log-in to your portal, simply go to <a href="'.site_url().'">'.site_url().'</a>, click the "My Account" link at the top of the page, and log-in using the email address and the password you provided at checkout. Then click "My Account" again to go to your customer portal.</p>';
				$mailer->send( $customer->user_email, $subject, $mailer->wrap_message( $subject, $message ) );
				
				
			}
		}
		
	}
	
	
	public function update_status(){
		
		$args = array(
			'post_type'   => 'shop_order',
			'post_status' => 'wc-report-ready', 
			'posts_per_page' => -1,
			'meta_key'    => '_drug_test_report_date',
			'meta_query' => array(
				array(
					'key' => '_drug_test_report_date',
					'value' => date( 'Y-m-d', strtotime("-60 days", strtotime(date('Y-m-d')))),
					'compare' => '='
				)
			)
		);
		
		// Get all customer orders
		$orders = get_posts( $args );
		if( !empty($orders) ){	
			$mailer = WC()->mailer();
			foreach( $orders as $order ){
				
				//update order status to report expired
				$wc_order = new WC_Order( $order->ID );
				$wc_order->update_status('wc-report-expired', 'report is expired after 60 days of uploading report');	
				$pdf_upload_date = get_post_meta($order->ID, '_drug_test_report_date', true);
				$expire_date = strtotime("+60 days", strtotime($pdf_upload_date));
	
				$user_id = get_post_meta( $order->ID, '_customer_user', true);
				$customer = get_userdata( $user_id );
				
				$to = $customer->user_email;
				$subject = 'Teen Drug Test Update: Report Expired';
				$message = 'Please be advised that the test result report uploaded on '.date( 'm-d-Y', $expire_date ).' is no longer available for viewing on your customer portal.';
				$mailer->send( $to, $subject, $mailer->wrap_message( 'Report Is Expired', $message ) );

				//delete some custom order meta as now report is expired
				delete_post_meta( $order->ID, '_drug_test_report' );
				delete_post_meta( $order->ID, '_drug_test_report_date' );

				update_post_meta( $order->ID, '_drug_test_report_expire_date', date('Y-m-d'));
			}
		}
	}
	
	public function send_reminder(){
		
		$today = date("Y-m-d", current_time("timestamp") );
		
		$orders = $this->get_orders();
		if( !empty($orders) ){
			foreach( $orders as $order ){
				
				$timeslot_no = get_post_meta( $order->ID, 'selected_timeslot_odr_'.$order->ID, true);
				$key = 'timeslot_'.$timeslot_no.'range_start';
				$timeslot = get_post_meta( $order->ID, $key, true );
				$timeslot = date("Y-m-d h:i", strtotime($timeslot));
				
				$hours = $this->calculate_hours( $timeslot, $today );
				$flag = get_post_meta( $order->ID, 'feedback_reminder_email_sent', true );
				
				if( $hours > 36 && empty( $flag ) ){
					
					$cid = get_post_meta( $order->ID, '_customer_user', true );
					$customer = get_userdata( $cid );
					$this->send_customer_reminder( $customer->user_email );
					
					$tid = get_post_meta( $order->ID, '_customer_user', true );
					$toxocologist = get_userdata( $cid );
					$this->send_toxicologist_reminder( $toxocologist->user_email );
					
					$this->send_admin_reminder();
					
					update_post_meta( $order->ID, 'feedback_reminder_email_sent', true );
					
				}
				
			}
		}
	}

	public function send_customer_feedback_request_notification()
	{
		$args = array(
			'post_type'   => 'shop_order',
			'post_status' => 'wc-report-ready', 
			'posts_per_page' => -1,
			'meta_key'    => '_drug_test_report_date',
			'meta_query' => array(
				array(
					'key' => '_drug_test_report_date',
					'value' => date( 'Y-m-d', strtotime("-10 days", strtotime(date('Y-m-d')))),
					'compare' => '='
				)
			)
		);

		$orders = get_posts( $args );
		if( !empty($orders) ) {	
			$mailer = WC()->mailer();
			foreach( $orders as $order ) {
				$user_id = get_post_meta( $order->ID, '_customer_user', true);
				$customer = get_userdata( $user_id );
				
				$to = $customer->user_email;
				
				$subject = "We'd love your feedback";
				$message = '<p>We hope that your experience with Teen Drug Test met all your expectations.  Please click <a href="'.get_permalink( get_option('woocommerce_myaccount_page_id')).'customer-feedback/?order_id='.$order->ID.'">here</a> to complete a short survey which will help us continue to improve our services.</p>';
				$mailer->send( $to, $subject, $mailer->wrap_message( "We'd love your feedback", $message ) );
			}
		}
	}

	public function send_custom_test_offered_notification()
	{
		$args = array(
			'post_type'   => 'shop_order',
			'post_status' => 'wc-custom-test-offer', 
			'posts_per_page' => -1,
			//'meta_key'    => '_tdt_customer_order_custom_test',
			'meta_query' => array(
				'relation' => 'AND',
				array(
					'key' => '_drug_test_report_date',
					'value' => date( 'Y-m-d', strtotime("-1 day", strtotime(date('Y-m-d')))),
					'compare' => '='
				),
				array(
					'key' => '_tdt_customer_order_custom_test',
				    'compare' => 'NOT EXISTS', 
				    'value' => '' // This is ignored, but is necessary...
				),
			)
		);

		$orders = get_posts( $args );
		if(!empty($orders)) {
			$mailer = WC()->mailer();
			foreach ($orders as $key => $order) {
				
				$user_id = get_post_meta( $order->ID, '_customer_user', true);
				$customer = get_userdata( $user_id );
				
				$to = $customer->user_email;
				$subject = 'Teen Drug Test Update: Second Notice Additional Testing Recommended';
				$message = '<p>Based on the test results, we recommend that further testing should be performed. Please log-in to your account for additional details.</p>';
				$mailer->send( $to, $subject, $mailer->wrap_message( 'Additional Testing Is Recommended (Tier IV)', $message ) );

				//$admin_to = get_option('admin_email');
				//$admin_subject = '';
				//$admin_message = '';
				//$mailer->send( $admin_to, $subject, $mailer->wrap_message( 'Report Is Expired', $message ) );
			}
		}
		
	}
	
	private function send_customer_reminder( $to ){
		
		$subject = "Feedback Reminder Subject";
		$message = "Feedback Reminder Message";
		$mailer = WC()->mailer();
		
		$mailer->send( $to, $subject, $mailer->wrap_message( $subject, $message ) );
	}
	
	private function send_toxicologist_reminder( $to ){
		
		$subject = "Feedback Reminder Subject"; 
		$message = "Feedback Reminder Message";
		$mailer = WC()->mailer();
		
		$mailer->send( $to, $subject, $mailer->wrap_message( $subject, $message ) );
	}
	
	private function send_admin_reminder(){
		$to = get_option('admin_email');
		$subject = "Feedback Reminder Subject";
		$message = "Feedback Reminder Message";
		$mailer = WC()->mailer();
		
		$mailer->send( $to, $subject, $mailer->wrap_message( $subject, $message ) );
	}
	
	private function get_orders(){
		$args = [
			'posts_per_page'	=> -1,
			'meta_key'    		=> 'assigned_texocologist',
			'post_type'   		=> 'shop_order',
			'post_status' 		=> array_keys( wc_get_order_statuses() ),
		];
		$orders = get_posts( $args );	
		return $orders;
	}
	
	private function calculate_hours( $start_date, $end_date ){
		
		$date1 = new DateTime( $start_date );
		$date2 = new DateTime( $end_date );
			
		$diff = $date2->diff($date1);
			
		$hours = $diff->h;
		$hours = $hours + ($diff->days*24);	
		
		return $hours;
	}
	
}
new TDT_Cron;

add_action('wp', function(){

	/*$args = array(
		'post_type'   => 'shop_order',
		'post_status' => 'wc-report-expired', 
		'posts_per_page' => -1,
		'meta_key'    => '_drug_test_report_expire_date',
		'meta_query' => array(
			array(
				'key' => '_drug_test_report_expire_date',
				'value' => date( 'Y-m-d', strtotime("15 days", strtotime(date('Y-m-d')))),
				'compare' => '='
			)
		)
	);

	$p = new WP_Query($args);
	echo $p->request;
	echo get_post_meta(1249, '_drug_test_report_expire_date', true);

	$orders = get_posts( $args );*/
	//var_dump($orders);
	//foreach ($orders as $key => $order) {
		//echo get_post_meta($order->ID, '_drug_test_report_expire_date', true)." --- ". $order->ID."<br>";
	//}
	//$myvals = get_post_meta(1249);
	//foreach($myvals as $key=>$val)
	//{
    	//echo $key . ' : ' . $val[0] . '<br/>';
	//}
});