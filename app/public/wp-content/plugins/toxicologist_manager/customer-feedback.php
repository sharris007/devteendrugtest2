<?php 
// Ref - https://woocommerce.wordpress.com/2016/04/21/tabbed-my-account-pages-in-2-6/
// OR refer - https://gist.github.com/mclanecreative/0531fae62910a5a9343f
//Request Toxicologist Consult form page on my account page

class My_Custom_My_Account_customer_feedback_Endpoint {

	/**
	 * Custom endpoint name.
	 *
	 * @var string
	 */
	public static $endpoint = 'customer-feedback';
	public $customer_feedback_msg = "";
	/**
	 * Plugin actions.
	 */
	public function __construct() {
		// Actions used to insert a new endpoint in the WordPress.
		add_action( 'init', array( $this, 'add_endpoints' ) );
		add_filter( 'query_vars', array( $this, 'add_query_vars' ), 0 );
		
		add_action('init', array( $this, 'customer_feedback_update_order_meta' ) );
		// Change the My Accout page title.
		add_filter( 'the_title', array( $this, 'endpoint_title' ) );

		// Insering your new tab/page into the My Account page.
		//add_filter( 'woocommerce_account_menu_items', array( $this, 'new_menu_items' ) );
		add_action( 'woocommerce_account_' . self::$endpoint .  '_endpoint', array( $this, 'endpoint_content' ) );
	}
	// My custom function to save form data to the order
	function customer_feedback_update_order_meta() {
	
		if (  isset( $_POST['update_customer_feedback'] ) ) {
			$order_id = $_POST['order_id'] ;
			if (  isset( $_POST['is_friendly'] ) )
				update_post_meta( $order_id, 'is_friendly', $_POST['is_friendly'] );
				
			if (  isset( $_POST['able_to_answer'] ) )
				update_post_meta( $order_id, 'able_to_answer', $_POST['able_to_answer'] );
				
			if (  isset( $_POST['speak_to_tox'] ) )
				update_post_meta( $order_id, 'speak_to_tox', $_POST['speak_to_tox'] );

			if (  isset( $_POST['easy_to_access'] ) )
				update_post_meta( $order_id, 'easy_to_access', $_POST['easy_to_access'] );

			if (  isset( $_POST['access_video_direction'] ) )
				update_post_meta( $order_id, 'access_video_direction', $_POST['access_video_direction'] );

			if (  isset( $_POST['report_access'] ) )
				update_post_meta( $order_id, 'report_access', $_POST['report_access'] );

			if (  isset( $_POST['download_report'] ) )
				update_post_meta( $order_id, 'download_report', $_POST['download_report'] );

			if (  isset( $_POST['suggestion_to_improve'] ) )
				update_post_meta( $order_id, 'suggestion_to_improve', $_POST['suggestion_to_improve'] );

				
			if (  isset( $_POST['length_of_call'] ) )
				update_post_meta( $order_id, 'length_of_call', $_POST['length_of_call'] );
				
			if (  isset( $_POST['questions_answered'] ) )
				update_post_meta( $order_id, 'questions_answered', $_POST['questions_answered'] );
				
			if (  isset( $_POST['tox_sensitive_to_stun'] ) )
				update_post_meta( $order_id, 'tox_sensitive_to_stun', $_POST['tox_sensitive_to_stun'] );
				
			if (  isset( $_POST['tox_was_helpful'] ) )
				update_post_meta( $order_id, 'tox_was_helpful', $_POST['tox_was_helpful'] );
			if (  isset( $_POST['explain_why'] ) )
				update_post_meta( $order_id, 'explain_why', $_POST['explain_why'] );
				
				
			if (  isset( $_POST['cust_comments'] ) )
				update_post_meta( $order_id, 'cust_comments', $_POST['cust_comments'] );
				
			if (  isset( $_POST['recommend_to_friend'] ) )
				update_post_meta( $order_id, 'recommend_to_friend', $_POST['recommend_to_friend'] );
			
			$this->customer_feedback_msg = '<p class="woocommerce-message info">Thank you for your feedback!</p>';
			
			//Send info to the admin - Here we are using woocommerce email function for branded emails 
			global $woocommerce;
			$mailer = WC()->mailer();
			$subject_admin = 'Customer feedback received for Order #'.$order_id;
			$admin_message = 'Customer submitted the following feedback report: <ul>';
			
				$admin_message .='<li>Was the TDT representative who spoke to you friendly? <b> '.$_POST['is_friendly'].' </b></li>';
				$admin_message .='<li>Were they able to answer your questions?  <b>'.$_POST['able_to_answer'].' </b></li>';
				$admin_message .='<li>Was your personal portal easy to access?  <b>'.$_POST['easy_to_access'].' </b></li>';
				$admin_message .='<li>Did you use the portal to access the video and step by step directions on how to collect a urine specimen and prepare the specimen for shipping?  <b>'.$_POST['access_video_direction'].' </b></li>';
				$admin_message .='<li>Was the report easy to access?  <b>'.$_POST['report_access'].' </b></li>';
				$admin_message .='<li>Did you download the report?  <b>'.$_POST['download_report'].' </b></li>';
				$admin_message .='<li>Did you speak to the Toxicologist?  <b>'.$_POST['speak_to_tox'].' </b></li>';

				$admin_message .='<li>Approximate length of call?  <b>'.$_POST['length_of_call'].' </b></li>';
				$admin_message .='<li>Was the Toxicologist sensitive to your situation?   <b>'.$_POST['tox_sensitive_to_stun'].' </b></li>';
				$admin_message .='<li>Were your questions answered?  <b>'.$_POST['questions_answered'].' </b></li>';
				$admin_message .='<li>Was the Toxicologist helpful? If not, why?  <b>'.$_POST['tox_was_helpful'];
				if (!empty($_POST['explain_why'])) {
					$admin_message .='<em> - ' .$_POST['explain_why']. '</em>';
				}
				$admin_message .='</b></li>';
				$admin_message .='<li>Do you have any suggestions for how we could improve our service?  <b>'.$_POST['suggestion_to_improve'].' </b></li>';
				$admin_message .='<li>Comments    <b>'.$_POST['cust_comments'].' </b></li>';
				$admin_message .='<li>Would you recommend TDT to a friend, co-worker, school guidance counselor, religious leader or Physician?  <b> '.$_POST['recommend_to_friend'].' </b></li>';
				$admin_message .='</ul>';
			
			$mailer->send( get_option( 'admin_email' ), $subject_admin, $mailer->wrap_message('Customer Feedback', $admin_message) );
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
			$title = __( 'Tell Us What You Think', 'woocommerce' );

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
		$items[ self::$endpoint ] = __( 'Tell Us What You Think', 'woocommerce' );

		// Insert back the logout item.
		$items['customer-logout'] = $logout;

		return $items;
	}

	/**
	 * Endpoint HTML content.
	 */
	public function endpoint_content() {
		//echo '<p>Hello World from plugin!</p>';
		
		// Buffer
		ob_start();
		//global $customer_feedback_msg;
		include( 'form/customer-feedback-form.php' );		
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

new My_Custom_My_Account_customer_feedback_Endpoint();

// Flush rewrite rules on plugin activation.
register_activation_hook( __FILE__, array( 'My_Custom_My_Account_customer_feedback_Endpoint', 'install' ) );
