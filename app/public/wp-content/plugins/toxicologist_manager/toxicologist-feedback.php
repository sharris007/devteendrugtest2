<?php 
// Ref - https://woocommerce.wordpress.com/2016/04/21/tabbed-my-account-pages-in-2-6/
// OR refer - https://gist.github.com/mclanecreative/0531fae62910a5a9343f
//Request Toxicologist Consult form page on my account page

class My_Custom_Toxicologist_My_Account_customer_feedback_Endpoint {

	/**
	 * Custom endpoint name.
	 *
	 * @var string
	 */
	public static $endpoint = 'toxicologist-feedback';
	public $toxicologist_feedback_msg = "";
	/**
	 * Plugin actions.
	 */
	public function __construct() {
		// Actions used to insert a new endpoint in the WordPress.
		add_action( 'init', array( $this, 'add_endpoints' ) );
		add_filter( 'query_vars', array( $this, 'add_query_vars' ), 0 );
		
		add_action('wp', array( $this, 'toxicologist_feedback_update_order_meta' ) );
		// Change the My Accout page title.
		add_filter( 'the_title', array( $this, 'endpoint_title' ) );

		// Insering your new tab/page into the My Account page.
		//add_filter( 'woocommerce_account_menu_items', array( $this, 'new_menu_items' ) );
		add_action( 'woocommerce_account_' . self::$endpoint .  '_endpoint', array( $this, 'endpoint_content' ) );
	}
	// My custom function to save form data to the order
	function toxicologist_feedback_update_order_meta() {
	
		if (  isset( $_POST['update_toxicologist_feedback'] ) ) {
			$order_id = $_POST['order_id'] ;
			if (  isset( $_POST['tf_is_consult_conducted'] ) )
				update_post_meta( $order_id, 'tf_is_consult_conducted', $_POST['tf_is_consult_conducted'] );
				
			if (  isset( $_POST['tf_why_consult_not_conducted'] ) )
				update_post_meta( $order_id, 'tf_why_consult_not_conducted', $_POST['tf_why_consult_not_conducted'] );
				
			if (  isset( $_POST['tf_call_date_time'] ) )
				update_post_meta( $order_id, 'tf_call_date_time', $_POST['tf_call_date_time'] );
				
			if (  isset( $_POST['tf_call_length'] ) )
				update_post_meta( $order_id, 'tf_call_length', $_POST['tf_call_length'] );
				
			if (  isset( $_POST['tf_parent_state_of_mind'] ) )
				update_post_meta( $order_id, 'tf_parent_state_of_mind', $_POST['tf_parent_state_of_mind'] );
				
			if (  isset( $_POST['tf_is_parent_satisfied'] ) )
				update_post_meta( $order_id, 'tf_is_parent_satisfied', $_POST['tf_is_parent_satisfied'] );
			
			$this->toxicologist_feedback_msg = '<p class="woocommerce-message info">Thank you for your feedback!</p>';
			
			//Send info to the admin - Here we are using woocommerce email function for branded emails 
			global $woocommerce;
			$mailer = WC()->mailer();
			$subject_admin = 'Toxicologist Consult Report received for Order #'.$order_id;
			$admin_message = 'Toxicologist submitted the following consult report: <ul>';
			
				$admin_message .='<li>Was consult conducted? <b> '.$_POST['tf_is_consult_conducted'].' </b></li>';
				if ( !empty($_POST['tf_why_consult_not_conducted'])) {
					$admin_message .='<li>If not, why? <em> ' .$_POST['tf_why_consult_not_conducted']. '</em></li>';
				}
				$admin_message .='<li>Time & date of call <b>'.$_POST['tf_call_date_time'].' </b></li>';
				$admin_message .='<li>Approximate length of call?  <b>'.$_POST['tf_call_length'].' </b></li>';
				$admin_message .='<li>State of mind of parent?  <b>'.$_POST['tf_parent_state_of_mind'].' </b></li>';
				$admin_message .='<li>Did parent/professional seem satisfied?   <b>'.$_POST['tf_is_parent_satisfied'].' </b></li>';
				$admin_message .='</ul>';
			
			$mailer->send( get_option( 'admin_email' ), $subject_admin, $mailer->wrap_message('Toxicologist Consult Report', $admin_message) ); 

			$wc_order = new WC_Order( $order_id );			
			$wc_order->update_status('wc-tox-consult-compl', 'Toxicologist Consult has been completed');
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
			$title = __( 'Toxicologist Feedback', 'woocommerce' );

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
		//$items[ self::$endpoint ] = __( 'Tell Us What You Think', 'woocommerce' );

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
		include( 'form/toxicologist-feedback-form.php' );		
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

new My_Custom_Toxicologist_My_Account_customer_feedback_Endpoint();

// Flush rewrite rules on plugin activation.
register_activation_hook( __FILE__, array( 'My_Custom_Toxicologist_My_Account_customer_feedback_Endpoint', 'install' ) );
