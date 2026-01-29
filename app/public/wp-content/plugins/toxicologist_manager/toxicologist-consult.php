<?php //Request Toxicologist Consult form page on my account page

class My_Custom_My_Account_Endpoint {

	/**
	 * Custom endpoint name.
	 *
	 * @var string
	 */
	public static $endpoint = 'toxicologist-consult';

	/**
	 * Plugin actions.
	 */
	public function __construct() {
		
		$this->time_format			= get_option('time_format');
		$this->date_format			= get_option('date_format');
		$this->datetime_format		= $this->date_format . " " . $this->time_format;
		
		// Actions used to insert a new endpoint in the WordPress.
		add_action( 'init', array( $this, 'add_endpoints' ) );
		add_filter( 'query_vars', array( $this, 'add_query_vars' ), 0 );

		// Change the My Accout page title.
		add_filter( 'the_title', array( $this, 'endpoint_title' ) );

		// Insering your new tab/page into the My Account page.
		//add_filter( 'woocommerce_account_menu_items', array( $this, 'new_menu_items' ) );
		add_action( 'woocommerce_account_' . self::$endpoint .  '_endpoint', array( $this, 'endpoint_content' ) );
		
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_form_scripts') );
		add_action('init', array( $this, 'toxicologist_consult_update_order_meta' ) );
	}
	
	function enqueue_form_scripts() {
		//Styles
    	wp_enqueue_style( 'jquery-ui-style', '//code.jquery.com/ui/1.11.0/themes/smoothness/jquery-ui.css' );
		wp_enqueue_style( 'timepicker-style',  plugins_url( '/form/libs/jquery-ui-timepicker-addon.css', __FILE__ ) );
	
		//Scripts
		//wp_enqueue_script('jquery');
		//wp_enqueue_script('jquery-ui-core');
		//wp_enqueue_script('jquery-ui-datepicker');
		/*wp_deregister_script( 'jquery' );
    	wp_enqueue_script( 'jquery', '//code.jquery.com/jquery-1.11.1.min.js', array(), '1.11.1' );*/
		wp_deregister_script( 'jquery-ui-core' );
		wp_enqueue_script( 'jquery-ui-core-script', '//code.jquery.com/ui/1.11.0/jquery-ui.min.js', array(), '1.11.1' );
		
		wp_register_script('jquery-ui-timepicker-addon', plugins_url( '/form/libs/jquery-ui-timepicker-addon.js', __FILE__ ), array(),'1.1', true);
		wp_enqueue_script('jquery-ui-timepicker-addon');
		
		wp_register_script('jquery-ui-timepicker-addon-i18n', plugins_url( '/form/libs/jquery-ui-timepicker-addon-i18n.min.js', __FILE__ ), array('jquery-ui-timepicker-addon'),'1.1', true);
		wp_enqueue_script('jquery-ui-timepicker-addon-i18n');

		wp_register_script('jquery-ui-sliderAccess', plugins_url( '/form/libs/jquery-ui-sliderAccess.js', __FILE__ ), array('jquery-ui-timepicker-addon-i18n'),'1.1', true);
		wp_enqueue_script('jquery-ui-sliderAccess');


	}
	
	// My custom function to save form data to the order
	function toxicologist_consult_update_order_meta() {
	
		if (  isset( $_POST['update_toxicologist_consult'] ) ) {
			$order_id = $_POST['order_id'] ;
			
			// save the timestamp
			$tox_consult_req_timestamp = current_time( 'timestamp' ); 
			update_post_meta( $order_id, 'tox_consult_req_timestamp', $tox_consult_req_timestamp );

			if (  isset( $_POST['timeslot_1range_start'] ) )
				update_post_meta( $order_id, 'timeslot_1range_start', $_POST['timeslot_1range_start'] );
			if (  isset( $_POST['timeslot_1range_end'] ) )
				update_post_meta( $order_id, 'timeslot_1range_end', $_POST['timeslot_1range_end'] );
			if (  isset( $_POST['timeslot_1_contact'] ) )
				update_post_meta( $order_id, 'timeslot_1_contact', $_POST['timeslot_1_contact'] );
			if (  isset( $_POST['timeslot_1_timezone'] ) )
				update_post_meta( $order_id, 'timeslot_1_timezone', $_POST['timeslot_1_timezone'] );
				
				
			if (  isset( $_POST['timeslot_2range_start'] ) )
				update_post_meta( $order_id, 'timeslot_2range_start', $_POST['timeslot_2range_start'] );
			if (  isset( $_POST['timeslot_2range_end'] ) )
				update_post_meta( $order_id, 'timeslot_2range_end', $_POST['timeslot_2range_end'] );
			if (  isset( $_POST['timeslot_2_contact'] ) )
				update_post_meta( $order_id, 'timeslot_2_contact', $_POST['timeslot_2_contact'] );
			if (  isset( $_POST['timeslot_2_timezone'] ) )
				update_post_meta( $order_id, 'timeslot_2_timezone', $_POST['timeslot_2_timezone'] );
				
			if (  isset( $_POST['timeslot_3range_start'] ) )
				update_post_meta( $order_id, 'timeslot_3range_start', $_POST['timeslot_3range_start'] );
			if (  isset( $_POST['timeslot_3range_end'] ) )
				update_post_meta( $order_id, 'timeslot_3range_end', $_POST['timeslot_3range_end'] );
			if (  isset( $_POST['timeslot_3_contact'] ) )
				update_post_meta( $order_id, 'timeslot_3_contact', $_POST['timeslot_3_contact'] );
			if (  isset( $_POST['timeslot_3_timezone'] ) )
				update_post_meta( $order_id, 'timeslot_3_timezone', $_POST['timeslot_3_timezone'] );
				
				
			$this->toxicologist_consult_form_msg = '<p class="woocommerce-message info">Your request for a Toxicologist Consultation has been received. We will notify you when a Toxicologist has been assigned to speak with you.</p>';	
			
			//Send info to the admin - Here we are using woocommerce email function for branded emails 
			global $woocommerce;
			$mailer = WC()->mailer();
			$subject_admin = 'Toxicologist Consult request received for Order #'.$order_id;
			$admin_message = 'A toxicologist consult request has been made for Order #'.$order_id.' on '.date( $this->datetime_format, $tox_consult_req_timestamp ) .' <br> No action is needed at this time. Toxicologists will be informed that a consult request has been made.- <table border="0">';
			
				for($i=1; $i<=3 ; $i++ ){
					
					$contact_number = $_POST['timeslot_'.$i.'_contact'];
					$timezone = $_POST['timeslot_'.$i.'_timezone'];
					
				$admin_message .='<tr><th style="background-color: #f2f2f2;">Consult Timeslot 1- </th></tr>';
				$admin_message .='<tr><td><b>From '.$_POST['timeslot_'.$i.'range_start'].' To '.$_POST['timeslot_'.$i.'range_end'].' '.$timezone.'</b></td></tr>';
				$admin_message .='<tr><td>Contact Phone #  <b>'.Toxicologist_Manager::format_phone_us($contact_number).' </td></tr>';
				$admin_message .='<tr><td>&nbsp;</td></tr>';
					
				}
				
				$admin_message .='</table>';
			
			$mailer->send( get_option( 'admin_email' ), $subject_admin, $mailer->wrap_message('Toxicologist Consult request received for Order #'.$order_id, $admin_message) );
			
			// Send email to all toxicologists
			$subject_toxicologist = 'Consultation Request from TeenDrugTest';
			
			
			$toxicologist_users = get_users( 'blog_id=1&orderby=ID&role=toxicologist' );
			// Array of WP_User objects.
			foreach ( $toxicologist_users as $toxicologist ) {
				//print_r($toxicologist);
				// generate a unique key for the user for the order 
				if( !get_user_meta( $toxicologist->ID, 'consult_odr_'.$order_id, true ) ){
							
						$hash_code = md5(uniqid(rand(), true));
						update_user_meta( $toxicologist->ID, 'consult_odr_'.$order_id, $hash_code );
				}else{
					$hash_code = get_user_meta( $toxicologist->ID, 'consult_odr_'.$order_id, true );	
				}
				
				$link = esc_url( get_permalink(682)).'?order_id='.$order_id.'&iu_id='.esc_html( $toxicologist->ID ).'&hcode='.$hash_code;
				$phrase = 'If you are interested in performing this consultation, please click the button';
				$button_txt = 'Yes, I am interested';
				$button_style = 'style="padding: 13px 29px; line-height: 17px;font-size: 14px; background: #e80707; color: #ffffff; text-decoration: none;"';
				
				$toxicologist_message = 'A consult request has been made for Order #'.$order_id.' on '.date( $this->datetime_format, $tox_consult_req_timestamp ) .' <br>Three possible time slots have been identified by the client. If you are interested in conducting the consult, please click the "Yes, I am interested" button. You will be notified via email if you are assigned to conduct the consult.- <table border="0">';
				for($i=1; $i<=3 ; $i++ ){
					
					$contact_number =$_POST['timeslot_'.$i.'_contact'];
					$timezone = $_POST['timeslot_'.$i.'_timezone'];
					
				$toxicologist_message .='<tr><th style="background-color: #f2f2f2;">Requested Consult Appointment Date/Time- </th></tr>';
				$toxicologist_message .='<tr><td><b>From '.$_POST['timeslot_'.$i.'range_start'].' To '.$_POST['timeslot_'.$i.'range_end'].' '.$timezone.'</b></td></tr>';
				$toxicologist_message .='<tr><td>Contact Phone #  <b>'.Toxicologist_Manager::format_phone_us($contact_number).'</b></td></tr>';
				//$toxicologist_message .='<tr><td>&nbsp;</td></tr>';
					
				}
				
				$toxicologist_message .='<tr><td>'.$phrase.'</td></tr>';
				$toxicologist_message .='<tr><td><a '.$button_style.' href="'.$link.'">'.$button_txt.'</a></td></tr>';
				
				$toxicologist_message .='</table>';
				
			
				$mailer->send( esc_html( $toxicologist->user_email ), $subject_toxicologist, $mailer->wrap_message('Consultation Request', $toxicologist_message) );
				
				
			}

		
		}
	}

	/**
	 * Register new endpoint to use inside My Account page.
	 *
	 * @see https://developer.wordpress.org/reference/functions/add_rewrite_endpoint/
	 */
	public function add_endpoints() {
		add_rewrite_endpoint( self::$endpoint, EP_ROOT | EP_PAGES );
	}

	/**
	 * Add new query var.
	 *
	 * @param array $vars
	 * @return array
	 */
	public function add_query_vars( $vars ) {
		$vars[] = self::$endpoint;

		return $vars;
	}

	/**
	 * Set endpoint title.
	 *
	 * @param string $title
	 * @return string
	 */
	public function endpoint_title( $title ) {
		global $wp_query;

		$is_endpoint = isset( $wp_query->query_vars[ self::$endpoint ] );

		if ( $is_endpoint && ! is_admin() && is_main_query() && in_the_loop() && is_account_page() ) {
			// New page title.
			$title = __( 'Request Toxicologist Consult', 'woocommerce' );

			remove_filter( 'the_title', array( $this, 'endpoint_title' ) );
		}

		return $title;
	}

	/**
	 * Insert the new endpoint into the My Account menu.
	 *
	 * @param array $items
	 * @return array
	 */
	public function new_menu_items( $items ) {
		// Remove the logout menu item.
		$logout = $items['customer-logout'];
		unset( $items['customer-logout'] );

		// Insert your custom endpoint.
		$items[ self::$endpoint ] = __( 'Request Toxicologist Consult', 'woocommerce' );

		// Insert back the logout item.
		$items['customer-logout'] = $logout;

		return $items;
	}

	/**
	 * Endpoint HTML content.
	 */
	public function endpoint_content() {
		
		// Buffer
		ob_start();

		include( 'form/toxicologist-consult-form.php' );		
		$show_form = ob_get_clean();

		echo $show_form;
	}

	/**
	 * Plugin install action.
	 * Flush rewrite rules to make our custom endpoint available.
	 */
	public static function install() {
		flush_rewrite_rules();
	}
}

new My_Custom_My_Account_Endpoint();

// Flush rewrite rules on plugin activation.
register_activation_hook( __FILE__, array( 'My_Custom_My_Account_Endpoint', 'install' ) );