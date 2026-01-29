<?php //Client Intake while order form my account order page

class My_Custom_Client_Intake_My_Account_Endpoint {

	/**
	 * Custom endpoint name.
	 *
	 * @var string
	 */
	public static $endpoint = 'cif-form';
	
	public $customer_cif_error = array();
	public $customer_cif_success_msg = '';
	public $customer_cif_error_msg = '';
	
	//Initialise all variable
				//Treatment Professional
				public $cif_treatment_professional_phone = '';
				public $cif_treatment_professional_email = '';
				public $cif_agree = '';
				//General Information
				public $cif_parent_first_name = '';
				public $cif_parent_middle_name = '';
				public $cif_parent_last_name = '';
				
				public $cif_sub_first_name = '';
				public $cif_sub_last_name = '';
				
				public $cif_parent_ssn = '';
				public $cif_age_of_subject = '';
				//Medications
				public $cif_prescribed_medications = '';
				public $cif_other_medications = '';
				public $cif_family_members_medications = '';
				//History
				public $cif_history = '';
				//Observations
				public $cif_if_changes_in_behavior = '';
				public $cif_if_observed = '';
				public $cif_changes_in_physical_appearance = '';
				public $cif_changes_in_speech_pattern = '';
				public $cif_changes_in_sleep_pattern = '';
				public $cif_possible_clues_of_drug_use = '';
				public $cif_if_observed_extra = '';
				public $cif_pupil_size = ''; //Pupil Size
	/**
	 * Plugin actions.
	 */
	public function __construct() {
		// Actions used to insert a new endpoint in the WordPress.
		add_action( 'init', array( $this, 'add_endpoints' ) );
		add_filter( 'query_vars', array( $this, 'add_query_vars' ), 0 );

		// Change the My Accout page title.
		add_filter( 'the_title', array( $this, 'endpoint_title' ) );

		// Insering your new tab/page into the My Account page.
		//add_filter( 'woocommerce_account_menu_items', array( $this, 'new_menu_items' ) );
		add_action( 'woocommerce_account_' . self::$endpoint .  '_endpoint', array( $this, 'endpoint_content' ) );
		
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_form_scripts') );
		add_action('init', array( $this, 'cif_form_update_order_meta' ) );
		
		// Get values of fields if already saved in DB.
		
		if (  isset( $_REQUEST['order_id'] ) ) {
			$post_id = $_REQUEST['order_id'];
			
			
				//Treatment Professional
				$this->cif_treatment_professional_phone = get_post_meta( $post_id, 'cif_treatment_professional_phone', true );
				$this->cif_treatment_professional_email = get_post_meta( $post_id, 'cif_treatment_professional_email', true );
				$this->cif_agree = get_post_meta( $post_id, 'cif_agree', true );
 				
				//General Information
				$this->cif_parent_first_name = get_post_meta( $post_id, 'cif_parent_first_name', true );
				$this->cif_parent_middle_name = get_post_meta( $post_id, 'cif_parent_middle_name', true );
				$this->cif_parent_last_name = get_post_meta( $post_id, 'cif_parent_last_name', true );
				
				$this->cif_sub_first_name = get_post_meta( $post_id, 'cif_sub_first_name', true );
				$this->cif_sub_last_name = get_post_meta( $post_id, 'cif_sub_last_name', true );
				
				$this->cif_parent_ssn = get_post_meta( $post_id, 'cif_parent_ssn', true );
				$this->cif_age_of_subject = get_post_meta( $post_id, 'cif_age_of_subject', true );
				
				//Medications
				$this->cif_prescribed_medications = get_post_meta( $post_id, 'cif_prescribed_medications', true );
				$this->cif_other_medications = get_post_meta( $post_id, 'cif_other_medications', true );
				$this->cif_family_members_medications = get_post_meta( $post_id, 'cif_family_members_medications', true );
				
				//History
				$this->cif_history = get_post_meta( $post_id, 'cif_history', true );

				//Observations
				$this->cif_if_changes_in_behavior = get_post_meta( $post_id, 'cif_if_changes_in_behavior', true );
				$this->cif_if_observed = get_post_meta( $post_id, 'cif_if_observed', true );
				$this->cif_changes_in_physical_appearance = get_post_meta( $post_id, 'cif_changes_in_physical_appearance', true );
				$this->cif_changes_in_speech_pattern = get_post_meta( $post_id, 'cif_changes_in_speech_pattern', true );
				$this->cif_changes_in_sleep_pattern = get_post_meta( $post_id, 'cif_changes_in_sleep_pattern', true );
				$this->cif_pupil_size = get_post_meta( $post_id, 'cif_pupil_size', true );
				$this->cif_possible_clues_of_drug_use = get_post_meta( $post_id, 'cif_possible_clues_of_drug_use', true );
				$this->cif_if_observed_extra = get_post_meta( $post_id, 'cif_if_observed_extra', true );
		}
				
	}
	
	function enqueue_form_scripts() {
		//Scripts
		wp_enqueue_script( 'cif_form_observations_info', plugin_dir_url( __FILE__ ) . 'js/radio.js','', array( 'jquery' ), '1.0.0',true );
		//wp_enqueue_script( 'cif_age_of_subject_field', plugin_dir_url( __FILE__ ) . 'js/numeric.js','', array( 'jquery' ), '1.0.0',true );
	}
	
	// My custom function to save form data to the order
	function cif_form_update_order_meta() {
	
		if (  isset( $_POST['cif_form'] ) ) {
			$order_id = $_POST['order_id'] ;
			
			// validate data, and if all ok save item to database
			$validate_data = $this->validate_data($_POST);
			if ($validate_data === true) {
				
				// Save the timestamp
				$cif_req_timestamp = current_time( 'timestamp' ); 
				update_post_meta( $order_id, 'cif_req_timestamp', $cif_req_timestamp );
				
				
				//Treatment Professional
				if ( !empty($_POST['cif_treatment_professional_phone'])){
					$this->cif_treatment_professional_phone = sanitize_text_field( $_POST['cif_treatment_professional_phone'] );
					update_post_meta( $order_id, 'cif_treatment_professional_phone', $this->cif_treatment_professional_phone );
				}
					
				
				if ( !empty($_POST['cif_treatment_professional_email'])){
					$this->cif_treatment_professional_email = sanitize_text_field( $_POST['cif_treatment_professional_email'] );
					update_post_meta( $order_id, 'cif_treatment_professional_email', $this->cif_treatment_professional_email );
				}
				
				
				if ( !empty($_POST['cif_agree'])){
					$this->cif_agree = sanitize_text_field( $_POST['cif_agree'] );
					update_post_meta( $order_id, 'cif_agree', $this->cif_agree );
				}
					
				//General Information
				$this->cif_parent_first_name = sanitize_text_field( $_POST['cif_parent_first_name'] );
					update_post_meta( $order_id, 'cif_parent_first_name', $this->cif_parent_first_name );
					
				
				if ( !empty($_POST['cif_parent_middle_name'])){
					$this->cif_parent_middle_name = sanitize_text_field( $_POST['cif_parent_middle_name'] );
					update_post_meta( $order_id, 'cif_parent_middle_name', $this->cif_parent_middle_name );
				}
					
				$this->cif_parent_last_name = sanitize_text_field( $_POST['cif_parent_last_name'] );
					update_post_meta( $order_id, 'cif_parent_last_name', $this->cif_parent_last_name );
					
				$this->cif_age_of_subject = sanitize_text_field( $_POST['cif_age_of_subject'] );
					update_post_meta( $order_id, 'cif_age_of_subject', $this->cif_age_of_subject );
					
				$this->cif_sub_first_name = sanitize_text_field( $_POST['cif_sub_first_name'] );
					update_post_meta( $order_id, 'cif_sub_first_name', $this->cif_sub_first_name );
				
				$this->cif_sub_last_name = sanitize_text_field( $_POST['cif_sub_last_name'] );
					update_post_meta( $order_id, 'cif_sub_last_name', $this->cif_sub_last_name );
					
				$this->cif_parent_ssn = sanitize_text_field( $_POST['cif_parent_ssn'] );
					update_post_meta( $order_id, 'cif_parent_ssn', $this->cif_parent_ssn );
					
					/*****************/
					//$cin_user_key = strtoupper( substr( $this->cif_parent_first_name, 0, 2 ) );
					//$cin_user_key .= strtoupper( substr( $this->cif_parent_last_name, 0, 1 ) );
					//$cin_user_key .= $this->cif_parent_ssn;
	
					// Do we need this?s
					//$user_id = get_post_meta( $order_id, '_customer_user', true );
					// Save cif_identification in user meta for future orders
					//update_user_meta( $user_id, 'cif_identification', $cin_user_key );
	
					// Build unique Order Indentification number
					/*
The rule according to the client is:
CIN = last 4 digits of Parent's SSN + First 2 characters of Subject's First Name + First character of Subject's Last Name
*/
$cin_user_key = $this->cif_parent_ssn;
$cin_user_key .= strtoupper( substr( $this->cif_sub_first_name, 0, 2 ) );
$cin_user_key .= strtoupper( substr( $this->cif_sub_last_name, 0, 1 ) );

					
					//$order_key = $user_id.$cin_user_key.$order_id;
					$order_key = $cin_user_key.$order_id;
					update_post_meta( $order_id, 'cif_identification_order', $order_key );
					/*****************/
					
					
				//Medications
				$this->cif_prescribed_medications = sanitize_text_field( $_POST['cif_prescribed_medications'] );
					update_post_meta( $order_id, 'cif_prescribed_medications', $this->cif_prescribed_medications );
				
				$this->cif_other_medications = sanitize_text_field( $_POST['cif_other_medications'] );
					update_post_meta( $order_id, 'cif_other_medications', $this->cif_other_medications );
				
				$this->cif_family_members_medications = sanitize_text_field( $_POST['cif_family_members_medications'] );
					update_post_meta( $order_id, 'cif_family_members_medications', $this->cif_family_members_medications );
				
				//History
				$this->cif_history = sanitize_text_field( $_POST['cif_history'] );
					update_post_meta( $order_id, 'cif_history', $this->cif_history );
				
				//Observations
				$this->cif_if_observed_extra = sanitize_text_field( $_POST['cif_if_observed_extra'] );
					update_post_meta( $order_id, 'cif_if_observed_extra', $this->cif_if_observed_extra );
				
				$this->cif_if_changes_in_behavior = sanitize_text_field( $_POST['cif_if_changes_in_behavior'] );
					update_post_meta( $order_id, 'cif_if_changes_in_behavior', $this->cif_if_changes_in_behavior );
				
				$this->cif_if_observed = sanitize_text_field( $_POST['cif_if_observed'] );
					update_post_meta( $order_id, 'cif_if_observed', $this->cif_if_observed );
				
				$this->cif_changes_in_physical_appearance = sanitize_text_field( $_POST['cif_changes_in_physical_appearance'] );
					update_post_meta( $order_id, 'cif_changes_in_physical_appearance', $this->cif_changes_in_physical_appearance );
				
				$this->cif_changes_in_speech_pattern = sanitize_text_field( $_POST['cif_changes_in_speech_pattern'] );
					update_post_meta( $order_id, 'cif_changes_in_speech_pattern', $this->cif_changes_in_speech_pattern );
				
				$this->cif_changes_in_sleep_pattern = sanitize_text_field( $_POST['cif_changes_in_sleep_pattern'] );
					update_post_meta( $order_id, 'cif_changes_in_sleep_pattern', $this->cif_changes_in_sleep_pattern );
					
					//cif_pupil_size
				$this->cif_pupil_size = sanitize_text_field( $_POST['cif_pupil_size'] );
					update_post_meta( $order_id, 'cif_pupil_size', $this->cif_pupil_size );
				
				$this->cif_possible_clues_of_drug_use = sanitize_text_field( $_POST['cif_possible_clues_of_drug_use'] );
					update_post_meta( $order_id, 'cif_possible_clues_of_drug_use', $this->cif_possible_clues_of_drug_use );
				
				// Show success message
				$this->customer_cif_success_msg = 'Thank you - Step 2 is now complete.<br> Your order has been submitted for processing. ';
 //Your <strong>Client Identification Number</strong> is - '.$order_key ;	
 				//update order status 
				$order = wc_get_order( $order_id );
				$order->update_status( 'awaiting-shipment' );
			}
			else {
				// if $validate_data not true it contains error message(s)
				$this->customer_cif_error_msg = $validate_data;
				}
		
			
			
			
			/*//Send info to the admin - Here we are using woocommerce email function for branded emails 
			global $woocommerce;
			$mailer = WC()->mailer();
			$subject_admin = 'Toxicologist Consult request received for Order #'.$order_id;
			$admin_message = 'A toxicologist consult request has been made for Order #'.$order_id.' on '.date( 'm-d-Y H:i', $tox_consult_req_timestamp ) .' <br> No action is needed at this time. Toxicologists will be informed that a consult request has been made.- <table border="0">';
			
				$admin_message .='<tr><th style="background-color: #f2f2f2;">Consult Timeslot 1- </th></tr>';
				$admin_message .='<tr><td><b>From '.$_POST['timeslot_1range_start'].' To '.$_POST['timeslot_1range_end'].' </b></td></tr>';
				$admin_message .='<tr><td>Contact Phone #  <b>'.$_POST['timeslot_1_contact'].' </td></tr>';
				$admin_message .='<tr><td>&nbsp;</td></tr>';
				
				$admin_message .='<tr><th style="background-color: #f2f2f2;">Consult Timeslot 2- </th></tr>';
				$admin_message .='<tr><td><b>From  '.$_POST['timeslot_2range_start'].' To '.$_POST['timeslot_2range_end'].' </b></td></tr>';
				$admin_message .='<tr><td>Contact Phone #  <b>'.$_POST['timeslot_2_contact'].' </b></td></tr>';
				$admin_message .='<tr><td>&nbsp;</td></tr>';
				
				$admin_message .='<tr><th style="background-color: #f2f2f2;">Consult Timeslot 3- </th></tr>';
				$admin_message .='<tr><td><b>From  '.$_POST['timeslot_3range_start'].' To '.$_POST['timeslot_3range_end'].' </b></td></tr>';
				$admin_message .='<tr><td>Contact Phone #  <b>'.$_POST['timeslot_3_contact'].' </b></td></tr>';
				$admin_message .='<tr><td>&nbsp;</td></tr>';
				
				$admin_message .='</table>';
			
			$mailer->send( get_option( 'admin_email' ), $subject_admin, $mailer->wrap_message('Toxicologist Consult request received for Order #'.$order_id, $admin_message) );*/
	}
		
		
	}
	
	
	function validate_data($data){
	
		// validate fields 
		
		//Treatment Professional
		//if ( empty( $data['cif_treatment_professional_phone'] ) ) { $this->customer_cif_error[] = ''; }
		//if ( empty( $data['cif_treatment_professional_email'] ) ) { $this->customer_cif_error[] = ''; }
		//if ( empty( $data['cif_agree'] ) ) {       $this->customer_cif_error[] = '';    }
		//General Information
		if ( empty( $data['cif_parent_first_name'] ) ) {$this->customer_cif_error[] = '"Parent First Name" is Required!'; }
		//if ( empty( $data['cif_parent_middle_name'] ) ) { $this->customer_cif_error[] = '';  }
		if ( empty( $data['cif_parent_last_name'] ) ) {$this->customer_cif_error[] = '"Parent Last Name" is Required!';    }
		
		if ( empty( $data['cif_sub_first_name'] )) {$this->customer_cif_error[] = '"First 2 characters of Subject\'s First Name" is Required!'; 
		}elseif( ! preg_match('/^[a-zA-Z]{2}$/', $data['cif_sub_first_name']) && !empty( $data['cif_sub_first_name'] ) )
			{
			$this->customer_cif_error[] = 'First 2 characters of Subject\'s First Name" is Required!';
			}
		if ( empty( $data['cif_sub_last_name'] ) ) {$this->customer_cif_error[] = '"First character of Subject\'s Last Name" is Required!';    
		}elseif( ! preg_match('/^[a-zA-Z]{1}$/', $data['cif_sub_last_name']) && !empty( $data['cif_sub_last_name'] ) )
			{
			$this->customer_cif_error[] = 'First character of Subject\'s Last Name" is Required!';
			}
		
		
		if ( empty( $data['cif_age_of_subject'] ) ) {
			$this->customer_cif_error[] = '"Age of Subject" is Required!';
		}elseif( !empty( $data['cif_age_of_subject'] ) && ( $data['cif_age_of_subject'] < 10 || $data['cif_age_of_subject'] > 25 ) )
			$this->customer_cif_error[] = '<strong>Age of Subject</strong> should be numeric and between 10-25.';
			
		if ( empty( $data['cif_parent_ssn'] ) ) {$this->customer_cif_error[] = '"Last 4 digits of Parent Social Security Number" is Required!';
		}elseif( ! preg_match('/^[0-9]{4}$/', $data['cif_parent_ssn']) && !empty( $data['cif_parent_ssn'] ) )
			{
			$this->customer_cif_error[] = '<strong>Parent Social Security Number</strong> should be 4 digits.';
			}
		
		//Medications
		if ( empty( $data['cif_prescribed_medications'] ) ) {
			$this->customer_cif_error[] = '"Known Prescribed Medications" is Required!';  
		}
		if ( empty( $data['cif_other_medications'] ) ) {
			$this->customer_cif_error[] = '"Over the Counter and/or Herbal Medications" is Required!';  
		}
		if ( empty( $data['cif_family_members_medications'] ) ) {
			$this->customer_cif_error[] = '"Family Member&#39;s Medications in House" is Required!';  
		}
		//History
		if ( empty( $data['cif_history'] ) ) {
			$this->customer_cif_error[] = '"History of drug and/or alcohol abuse" is Required!';  
		}
		//Observations
		
		if ( empty( $data['cif_if_observed_extra'] ) ) {
			$this->customer_cif_error[] = '"Changes in behavior" is Required!';  
		}
		if ( empty( $data['cif_if_changes_in_behavior'] ) ) {
			$this->customer_cif_error[] = '"Changes in behavior - Please explain" is Required!';  
		}
		if ( empty( $data['cif_if_observed'] ) ) {
		   $this->customer_cif_error[] = '"If observed, how often and when" is Required!';  
		}
		if ( empty( $data['cif_changes_in_physical_appearance'] ) ) {
			$this->customer_cif_error[] = '"Changes in physical appearance" is Required!';  
		}
		if ( empty( $data['cif_changes_in_speech_pattern'] ) ) {
			$this->customer_cif_error[] = '"Changes in speech pattern" is Required!';  
		}
		if ( empty( $data['cif_changes_in_sleep_pattern'] ) ) {
			$this->customer_cif_error[] = '"Changes in sleep pattern" is Required!';  
		}
		
		if ( empty( $data['cif_changes_in_sleep_pattern'] ) ) {
			$this->customer_cif_error[] = '"Changes in sleep pattern" is Required!';  
		}
		
		if ( empty( $data['cif_pupil_size'] ) ) {
			$this->customer_cif_error[] = '"Pupil Size" is Required!';  
		}	
		
		if (empty($this->customer_cif_error)) return true;
		return $this->customer_cif_error;		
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
			$title = __( 'Client Information', 'woocommerce' );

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
		$items[ self::$endpoint ] = __( 'Client Information', 'woocommerce' );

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

		include( 'form/client-intake-form.php' );		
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

new My_Custom_Client_Intake_My_Account_Endpoint();

// Flush rewrite rules on plugin activation.
register_activation_hook( __FILE__, array( 'My_Custom_Client_Intake_My_Account_Endpoint', 'install' ) );