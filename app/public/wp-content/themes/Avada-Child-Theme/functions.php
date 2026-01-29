<?php

function theme_enqueue_styles() {
    //wp_enqueue_style( 'avada-parent-stylesheet', get_template_directory_uri() . '/style.css' );
	//wp_enqueue_style( 'avada-parent-stylesheet', '//teendrugtest.net/wp-content/themes/Avada/style.css' );
	wp_enqueue_style( 'child-style', get_stylesheet_directory_uri() . '/style.css', array( 'avada-stylesheet' ) );
	wp_enqueue_style( 'fontawesome', '//maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css' );
}
add_action( 'wp_enqueue_scripts', 'theme_enqueue_styles' );

function avada_lang_setup() {
	$lang = get_stylesheet_directory() . '/languages';
	load_child_theme_textdomain( 'Avada', $lang );
}
add_action( 'after_setup_theme', 'avada_lang_setup' );

// Added by deepti to skip cart page
add_filter ('woocommerce_add_to_cart_redirect', 'woo_redirect_to_checkout');
function woo_redirect_to_checkout() {

	$checkout_url = WC()->cart->get_checkout_url();
	return $checkout_url;
}
/*add_action( 'woocommerce_before_checkout_form', 'checkout_warning_text', 10, 1 );
function checkout_warning_text() {
	 echo "<span style='color:red;'>".'Fields marked with an * require a response. Enter N/A if not applicable.'."</span>";
}*/
/**
 * Change the add to cart text on single product pages
 */

add_filter('woocommerce_product_single_add_to_cart_text', 'woo_custom_cart_button_text');
function woo_custom_cart_button_text() {
	
	foreach( WC()->cart->get_cart() as $cart_item_key => $values ) {
		$_product = $values['data'];
		if( get_the_ID() == $_product->id ) {
			return __('Already in cart', 'woocommerce');
		}
	}

	return __('Order a Test', 'woocommerce');
}

/**
 * Change the add to cart text on product archives
 */

add_filter( 'woocommerce_product_add_to_cart_text', 'woo_archive_custom_cart_button_text' );
function woo_archive_custom_cart_button_text() {
	
	foreach( WC()->cart->get_cart() as $cart_item_key => $values ) {
		$_product = $values['data'];
		if( get_the_ID() == $_product->id ) {
			return __('Already in cart', 'woocommerce');
		}
	}

	return __('Order a Test', 'woocommerce');
}


/**
 * Add Private pages links on My account page on the top
 */

add_action( 'woocommerce_before_my_account', 'add_private_pages_links');
function add_private_pages_links(){

	$user = wp_get_current_user();
	if ( in_array( 'customer', (array) $user->roles ) ) {
    //The user has the "Customer" role

		echo '<div class="fusion-alert alert alert-info" style="padding: 10px;font-size: 15px;border-color: #dda34a;"><span class="alert-icon"><i class="fa fa-lg fa-info-circle"></i></span> You will be receiving status updates and other communications from TeenDrugTest via email. If you do not receive your order confirmation email, please check your junk mail folder. To ensure proper delivery, you should make sure you identify <a href="mailto:admin@teendrugtest.net">admin@teendrugtest.net</a> as a safe sender in your email system.</div>';

		echo '<div id="private-page-link">'; 

                echo 'Welcome to your customer portal. Here you will find helpful hints and detailed instructions on how to take a urine sample from your child and how to prepare the kit for shipping to the lab.<br><br>';

		echo '<a class="button fusion-button button-default button-round fusion-button-large button-large button-flat" href="'.get_permalink(115).'"><i class="fa fa-file-text-o"></i>&nbsp;&nbsp;VIEW INSTRUCTIONS &raquo;</a>';

		echo '<a class="button fusion-button button-default button-round fusion-button-large button-large button-flat continue continue-right" href="'.get_permalink(156).'"><i class="fa fa-comments-o"></i>&nbsp;&nbsp;Contact US &raquo;</a><br>'; 

		echo '</div>'; 
		
		}elseif ( in_array( 'toxicologist', (array) $user->roles ) ) {
		//echo sprintf( esc_attr__( 'From your account dashboard you can view your assigned consultations and %1$sedit your password and account details.%2$s', 'woocommerce' ), '<a href="' . esc_url( wc_get_endpoint_url( 'edit-account' ) ) . '">', '</a>' );

		echo sprintf( 'From your account dashboard you can view your assigned consultations and edit your password and account details.');
		$file = "/toxicologist_manager/toxicologist-account-orders.php";

		$page_url = WP_PLUGIN_DIR.$file;

		require_once ($page_url);
		}
}

add_action( 'woocommerce_before_account_navigation', 'custom_my_account_title',11);

function custom_my_account_title(){

	//for title on Toxicologist Account

	$user = wp_get_current_user();

	if ( in_array( 'toxicologist', (array) $user->roles ) ) {

		echo'<h2 class="no_margin">Toxicologist Portal</h2>';

	}

}

/**
/**
 * Check if user logged in to make sure if they have access of private page (Instruction page-115).
 */
add_action( 'template_redirect', function() {
  if ( is_user_logged_in() || ! is_page() ) return;

  $restricted = array( 115,156,3815,86); // all your restricted pages
  //$this_page_id = get_query_var('page_id');

  $this_page = site_url($_SERVER["REQUEST_URI"]);
  // Get woocommerece myaccout page link it would redirect user to the login page
  $location = get_permalink( get_option('woocommerce_myaccount_page_id') );

  if ( in_array( get_queried_object_id(), $restricted ) ) {
    wp_redirect( $location.'?redirect_to='.$this_page, 301 );
	//wp_safe_redirect( wp_login_url( get_permalink() ) );
    exit();
  }
});

/*
 Remove Company name from checkout
*/

add_filter( 'woocommerce_checkout_fields' , 'custom_override_checkout_fields' );
function custom_override_checkout_fields( $fields ) {
    unset($fields['billing']['billing_company']);
	unset($fields['shipping']['shipping_company']);
    return $fields;
}

/**

 * Hide products on shop page
 */
add_action( 'pre_get_posts', 'custom_pre_get_posts_query_for_exclude_category' );
function custom_pre_get_posts_query_for_exclude_category( $q ) {
	if ( ! $q->is_main_query() ) return;
	if ( ! $q->is_post_type_archive() ) return;
	if ( ! is_admin() && is_shop() ) {

		$q->set( 'tax_query', array(array(
			'taxonomy' => 'product_cat',
			'field' => 'slug',
			'terms' => array( 'catalog-visibility-hidden' ), // Don't display products in the 'catalog-visibility-hidden' category on the shop page
			'operator' => 'NOT IN'
		)));
	}

	remove_action( 'pre_get_posts', 'custom_pre_get_posts_query_for_exclude_category' );
}

add_action( 'avada_after_main_container', 'mycustom_footer_avada_after_main_container' );

function mycustom_footer_avada_after_main_container(){

	if ( is_active_sidebar( 'avada-custom-sidebar-disclaimer' ) ) :
    echo '<div id="business-disclaimer">';
    echo '<footer class="fusion-footer-widget-area fusion-widget-area">';
    echo '<div class="fusion-row">';
            dynamic_sidebar( 'avada-custom-sidebar-disclaimer' );
    echo '</div>';
    echo '</footer>';
    echo '</div>';
    endif;
}

add_action( 'woocommerce_review_order_before_payment', function(){
	echo '<div id="refund-text"><strong>Note</strong>: Charges <strong><em>may be refunded </em></strong>for full amount of purchase less $100 administrative fee if a request for refund is made within 30 days of order <strong>AND</strong> the test kit has not been shipped to the laboratory. Charges are 100% non-refundable once the completed testing kit is en route to the laboratory.</div>';
});

/**
 * Add Instructions page link on thank you page after checkout
 */

/*
Remove this filter as per Steve's email on Apri 4, 2019

add_filter( 'woocommerce_thankyou_order_received_text', 'add_private_instruction_page_link_on_thankyou_page', 10,2 );
function add_private_instruction_page_link_on_thankyou_page($text, $order) {
	if($order){
	$order_id = $order->get_order_number();
		if (! if_virtual_product_order( $order_id )){
		// Show default message
		echo __( 'Thank you. Your order has been received. Your test kit should arrive in about 3 business days.', 'woocommerce' );
		
		// Show instructions page link | Instruction page id is 115
			if ( is_user_logged_in() ) { 

                echo '<br><br>Please click the button below for helpful hints and detailed instructions on how to take a urine sample from your child and how to prepare the kit for shipping to the lab.<br>';
				echo '<br><a class="button fusion-button button-default button-round fusion-button-large button-large button-flat" href="'.get_permalink(115).'">Start Here - Click here to see Instructions &raquo;</a>'; 
			}
		}
	}
}

*/

/**
 * Adds a logo to the hosted SIM payment page.
 *
 * @param string[] $params form parameters in name => value format
 * @param \WC_Order $order order object
 * @param \WC_Gateway_Authorize_Net_SIM $gateway class instance
 * @return string[] updated params
 */
function sv_wc_authnet_sim_add_logo( $params, $order, $gateway ) {
	//$image_type = 'gif';
	//$gateway_id = '1918830';
	$image_type = 'jpg';
	$gateway_id = '1918830_01';
	$params['x_logo_URL'] = "https://secure.authorize.net/mgraphics/logo_{$gateway_id}.{$image_type}";
	return $params;
}
add_filter( 'wc_authorize_net_sim_hosted_payment_form_params', 'sv_wc_authnet_sim_add_logo', 10, 3 );

/************************************************************************************************************************************/
/*
* Based on free or paid consultaion add product on cart, show cosult form on checkout, and send custom email 
* other functionality based on free or paid product
*/
/************************************************************************************************************************************/

add_filter( 'woocommerce_add_cart_item_data', function ( $cartItemData, $productId, $variationId ) {
	if( isset( $_REQUEST['order'] ) ) {
    	$cartItemData['parent_order'] = $_REQUEST['order'];
		$_SESSION[ 'parent_order_no' ] = $_REQUEST['order']; //use this session value to decrease free tox consultation
	}
    return $cartItemData;
}, 10, 3 );

add_filter( 'woocommerce_get_cart_item_from_session', function ( $cartItemData, $cartItemSessionData, $cartItemKey ) {
    if ( isset( $cartItemSessionData['parent_order'] ) ) {
        $cartItemData['parent_order'] = $cartItemSessionData['parent_order'];
    }

    return $cartItemData;
}, 10, 3 );

add_filter( 'woocommerce_get_item_data', function ( $data, $cartItem ) {
    if ( isset( $cartItem['parent_order'] ) ) {
        $data[] = array(
            'name' => 'Test Order #',
            'value' => $cartItem['parent_order']
        );
    }

    return $data;
}, 10, 2 );

add_action( 'woocommerce_add_order_item_meta', function ( $itemId, $values, $key ) {
    if ( isset( $values['parent_order'] ) ) {
        wc_add_order_item_meta( $itemId, 'Test Order #', $values['parent_order'] );
    }
}, 10, 3 );

//shravan add tox consult form

	
function tdt_tox_consult_fields( $fields ){
	if( wc_ninja_product_is_in_the_cart() ){
		$fields['tox_consult_field_1'] = [
			'timeslot_1_range_start' => [
				'type' => 'text',
				'class' => array('form-row form-row-wide fusion-one-third'),
				'required' => true,
				'label' => __( 'From' ),
			 ],
			 'timeslot_1_range_end' => [
				'type' => 'text',
				'class' => array('form-row form-row-wide fusion-one-third'),
				'required' => true,
				'label' => __( 'To' ),
			 ],
			 'timeslot_1_timezone' => [
				'type' => 'select',
				'class' => array('form-row form-row-wide fusion-one-third last'),
				'required' => true,
				'label' => __( 'Time Zone' ),
				'options' => [	
					'Eastern Time' => 'Eastern Time', 
					'Central Time' => 'Central Time',
					'Mountain Time' => 'Mountain Time',
					'Pacific Time' => 'Pacific Time',
					'Alaska Time' => 'Alaska Time',
					'Hawaii Time' => 'Hawaii Time'
				],
			 ],
			 'timeslot_1_contact' => [
				'type' => 'text',
				'class' => array('form-row form-row-wide'),
				'required' => true,
				'label' => __( 'Contact Phone #' ),
			 ],
		]; 
		
		$fields['tox_consult_field_2'] = [
			'timeslot_2_range_start' => [
				'type' => 'text',
				'class' => array('form-row form-row-wide fusion-one-third'),
				'required' => true,
				'label' => __( 'From' ),
			 ],
			 'timeslot_2_range_end' => [
				'type' => 'text',
				'class' => array('form-row form-row-wide fusion-one-third'),
				'required' => true,
				'label' => __( 'To' ),
			 ],
			 'timeslot_2_timezone' => [
				'type' => 'select',
				'class' => array('form-row form-row-wide fusion-one-third last'),
				'required' => true,
				'label' => __( 'Time Zone' ),
				'options' => [	
					'Eastern Time' => 'Eastern Time', 
					'Central Time' => 'Central Time',
					'Mountain Time' => 'Mountain Time',
					'Pacific Time' => 'Pacific Time',
					'Alaska Time' => 'Alaska Time',
					'Hawaii Time' => 'Hawaii Time'
				],
			 ],
			 'timeslot_2_contact' => [
				'type' => 'text',
				'class' => array('form-row form-row-wide'),
				'required' => true,
				'label' => __( 'Contact Phone #' ),
			 ],
		]; 
		
		$fields['tox_consult_field_3'] = [
			'timeslot_3_range_start' => [
				'type' => 'text',
				'class' => array('form-row form-row-wide fusion-one-third'),
				'required' => true,
				'label' => __( 'From' ),
			 ],
			 'timeslot_3_range_end' => [
				'type' => 'text',
				'class' => array('form-row form-row-wide fusion-one-third'),
				'required' => true,
				'label' => __( 'To' ),
			 ],
			 'timeslot_3_timezone' => [
				'type' => 'select',
				'class' => array('form-row form-row-wide fusion-one-third last'),
				'required' => true,
				'label' => __( 'Time Zone' ),
				'options' => [	
					'Eastern Time' => 'Eastern Time', 
					'Central Time' => 'Central Time',
					'Mountain Time' => 'Mountain Time',
					'Pacific Time' => 'Pacific Time',
					'Alaska Time' => 'Alaska Time',
					'Hawaii Time' => 'Hawaii Time'
				],
			 ],
			 'timeslot_3_contact' => [
				'type' => 'text',
				'class' => array('form-row form-row-wide'),
				'required' => true,
				'label' => __( 'Contact Phone #' ),
			 ],
		]; 
	}
	return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'tdt_tox_consult_fields' );

function add_tox_consult_fields( $checkout ) { 
   //print_r ($checkout);
   if( woo_cart_has_virtual_product() ){ //only add to virtual product
	   
		if ( $checkout->checkout_fields['tox_consult_field_1'] || $checkout->checkout_fields['tox_consult_field_2'] ) {
			//echo '<hr class="tdt_separator">';
			echo '<style type="text/css">.woocommerce-additional-fields h3:not(.tt){display:none}</style>';
			echo '<div class="fedex_pickup_info_fields">';
				echo '<div id="toxicologist_consult_form"><h3 class="tt">Request Toxicologist Consult</h3>';
					echo '<fieldset>';
						echo '<legend>Daytime Time Slot 1: </legend>';
						foreach ( $checkout->checkout_fields['tox_consult_field_1'] as $key => $field ) :
							woocommerce_form_field( $key, $field, $checkout->get_value($key) ); 
						endforeach;
					echo '</fieldset>';
					echo '<fieldset>';
						echo '<legend>Daytime Time Slot 2: </legend>';
						foreach ( $checkout->checkout_fields['tox_consult_field_2'] as $key => $field ) :
							woocommerce_form_field( $key, $field, $checkout->get_value($key) ); 
						endforeach;
					echo '</fieldset>';
					echo '<fieldset>';
						echo '<legend>Evening Time Slot: </legend>';
						foreach ( $checkout->checkout_fields['tox_consult_field_3'] as $key => $field ) :
							woocommerce_form_field( $key, $field, $checkout->get_value($key) ); 
						endforeach;
					echo '</fieldset>';
				echo '</div>';
			echo '</div>';	
		}
   }
}
add_action( 'woocommerce_after_order_notes', 'add_tox_consult_fields' );

function tdt_add_tox_consult_form_data( $order_id ){
	//Time Slot 1
	if ( ! empty( $_POST['timeslot_1_range_start'] ) ) {
		update_post_meta( $order_id, 'timeslot_1range_start', $_POST['timeslot_1_range_start'] );
	}
	if ( ! empty( $_POST['timeslot_1_range_end'] ) ) {
		update_post_meta( $order_id, 'timeslot_1range_end', $_POST['timeslot_1_range_end'] );
	}
	if ( ! empty( $_POST['timeslot_1_timezone'] ) ) {
		 update_post_meta( $order_id, 'timeslot_1_timezone', $_POST['timeslot_1_timezone'] );
	}
	if ( ! empty( $_POST['timeslot_1_contact'] ) ) {
		 update_post_meta( $order_id, 'timeslot_1_contact', $_POST['timeslot_1_contact'] );
	}
	//Time Slot 2
	if ( ! empty( $_POST['timeslot_2_range_start'] ) ) {
		update_post_meta( $order_id, 'timeslot_2range_start', $_POST['timeslot_2_range_start'] );
	}
	if ( ! empty( $_POST['timeslot_2_range_end'] ) ) {
		update_post_meta( $order_id, 'timeslot_2range_end', $_POST['timeslot_2_range_end'] );
	}
	if ( ! empty( $_POST['timeslot_2_timezone'] ) ) {
		 update_post_meta( $order_id, 'timeslot_2_timezone', $_POST['timeslot_2_timezone'] );
	}
	if ( ! empty( $_POST['timeslot_2_contact'] ) ) {
		 update_post_meta( $order_id, 'timeslot_2_contact', $_POST['timeslot_2_contact'] );
	}
	//Time Slot 3
	if ( ! empty( $_POST['timeslot_3_range_start'] ) ) {
		update_post_meta( $order_id, 'timeslot_3range_start', $_POST['timeslot_3_range_start'] );
	}
	if ( ! empty( $_POST['timeslot_3_range_end'] ) ) {
		update_post_meta( $order_id, 'timeslot_3range_end', $_POST['timeslot_3_range_end'] );
	}
	if ( ! empty( $_POST['timeslot_3_timezone'] ) ) {
		 update_post_meta( $order_id, 'timeslot_3_timezone', $_POST['timeslot_3_timezone'] );
	}
	if ( ! empty( $_POST['timeslot_3_contact'] ) ) {
		 update_post_meta( $order_id, 'timeslot_3_contact', $_POST['timeslot_3_contact'] );
	}
}
add_action('woocommerce_checkout_update_order_meta', 'tdt_add_tox_consult_form_data' );

//change thank you page text if spacial product is checked out
add_filter('woocommerce_thankyou_order_received_text', 'tdt_change_order_received_text', 10, 2 );
function tdt_change_order_received_text( $str, $order ) {
	
	if( wc_ninja_product_in_order($order) )
    	$str = 'Your request for a Toxicologist Consultation has been received. We will notify you when a Toxicologist has been assigned to speak with you.';
    return $str;
}

//send custom email on spacial product checked out
function send_custom_email($order_id) {
	global $woocommerce; 
	$order = new WC_Order( $order_id );
	if( wc_ninja_product_in_order( $order ) ) {
		
		$tox_consult_req_timestamp = current_time( 'timestamp' ); 
		$datetime_format =get_option('date_format') . " " . get_option('time_format');
		
		$mailer = WC()->mailer();
		$subject_admin = 'Toxicologist Consult request received for Order #'.$order_id;
		$admin_message = 'A toxicologist consult request has been made for Order #'.$order_id.' on '.date( $datetime_format, $tox_consult_req_timestamp ) .' <br> No action is needed at this time. Toxicologists will be informed that a consult request has been made.- <table border="0">';
			
		for($i=1; $i<=3 ; $i++ ){
			$contact_number = get_post_meta( $order_id, 'timeslot_'.$i.'_contact', true );
			$timezone =get_post_meta( $order_id, 'timeslot_'.$i.'_timezone', true );
			$start = get_post_meta( $order_id, 'timeslot_'.$i.'range_start', true );
			$end = get_post_meta( $order_id, 'timeslot_'.$i.'range_end', true );		
			
			$admin_message .='<tr><th style="background-color: #f2f2f2;">Consult Timeslot 1- </th></tr>';
			$admin_message .='<tr><td><b>From '.$start.' To '.$end.' '.$timezone.'</b></td></tr>';
			$admin_message .='<tr><td>Contact Phone #  <b>'.Toxicologist_Manager::format_phone_us($contact_number).' </td></tr>';
			$admin_message .='<tr><td>&nbsp;</td></tr>';
		}
				
		$admin_message .='</table>';
			
		$mailer->send( get_option( 'admin_email' ), $subject_admin, $mailer->wrap_message($subject_admin, $admin_message) );
		
		//send email to Toxycologist
		$subject_toxicologist = 'Consultation Request from TeenDrugTest';
		
		$toxicologist_users = get_users( 'blog_id=1&orderby=ID&role=toxicologist' );
		// Array of WP_User objects.
		foreach ( $toxicologist_users as $toxicologist ) {
		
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
				
			$toxicologist_message = 'A consult request has been made for Order #'.$order_id.' on '.date( $datetime_format, $tox_consult_req_timestamp ) .' <br>Three possible time slots have been identified by the client. If you are interested in conducting the consult, please click the "Yes, I am interested" button. You will be notified via email if you are assigned to conduct the consult.- <table border="0">';
			for($i=1; $i<=3 ; $i++ ){
					
				$contact_number = get_post_meta( $order_id, 'timeslot_'.$i.'_contact', true );
				$timezone =get_post_meta( $order_id, 'timeslot_'.$i.'_timezone', true );
				$start = get_post_meta( $order_id, 'timeslot_'.$i.'range_start', true );
				$end = get_post_meta( $order_id, 'timeslot_'.$i.'range_end', true );	
					
				$toxicologist_message .='<tr><th style="background-color: #f2f2f2;">Requested Consult Appointment Date/Time- </th></tr>';
				$toxicologist_message .='<tr><td><b>From '.$start.' To '.$end.' '.$timezone.'</b></td></tr>';
				$toxicologist_message .='<tr><td>Contact Phone #  <b>'.Toxicologist_Manager::format_phone_us($contact_number).'</b></td></tr>';
					
			}
				
			$toxicologist_message .='<tr><td>'.$phrase.'</td></tr>';
			$toxicologist_message .='<tr><td><a '.$button_style.' href="'.$link.'">'.$button_txt.'</a></td></tr>';
			$toxicologist_message .='</table>';
			
			$mailer->send( esc_html( $toxicologist->user_email ), $subject_toxicologist, $mailer->wrap_message('Consultation Request', $toxicologist_message) );
		}
		
	}
}
add_action('woocommerce_thankyou','send_custom_email');

function wc_ninja_product_in_order($order) {
	
	$ids = [ '851', '858' ];
	$product_ids = [];
	
	$items = $order->get_items();
	foreach ($items as $item) {
		$product_ids[] = $item['product_id'];
		
	}
	if ( ! empty( array_intersect( $ids, $product_ids ) ) ) {
		return true;
	} else {
		return false;
	}
}
function wc_ninja_product_is_in_the_cart() {
	
	// Add your special product IDs here
	$ids = [ '851', '858' ];

	// Products currently in the cart
	$cart_ids = [];

	// Find each product in the cart and add it to the $cart_ids array
	foreach( WC()->cart->get_cart() as $cart_item_key => $values ) {
		$cart_product = $values['data'];
		$cart_ids[]   = $cart_product->id;
	}

	// If one of the special products are in the cart, return true.
	if ( ! empty( array_intersect( $ids, $cart_ids ) ) ) {
		return true;
	} else {
		return false;
	}
}

function add_js_for_feedback_form(){
	
	if ( function_exists( 'is_checkout' ) &&  !is_checkout() ){
		return;
	}

	if( is_checkout() &&  !wc_ninja_product_is_in_the_cart() )
		return;
	
	?>
    <script type="text/javascript">
			
		jQuery(function(){
						
			var Timeslot_1_start = jQuery('#timeslot_1_range_start');
			var Timeslot_1_end = jQuery('#timeslot_1_range_end');
			
			var Timeslot_2_start = jQuery('#timeslot_2_range_start');
			var Timeslot_2_end = jQuery('#timeslot_2_range_end');
			
			var Timeslot_3_start = jQuery('#timeslot_3_range_start');
			var Timeslot_3_end = jQuery('#timeslot_3_range_end');
			
			jQuery.timepicker.datetimeRange(
				Timeslot_1_start,
				Timeslot_1_end,
				{
					minInterval: (2000*60*60), // 1hr
					dateFormat: 'M dd, yy', 
					timeFormat: "h:mm tt",
					//showTimezone: true,
					timezoneList: [ 
									{ value: -300, label: 'Eastern Time'}, 
									{ value: -360, label: 'Central Time' }, 
									{ value: -420, label: 'Mountain Time' }, 
									{ value: -480, label: 'Pacific Time' } 
								],
					controlType: 'select',
					oneLine: true,
					start: {}, // start picker options
					end: {}, // end picker options	
					//addSliderAccess: true,
					//sliderAccessArgs: { touchonly: false },
					hourMin: 8,
					hourMax: 17,
					minDate: 1, 
					maxDate: "+14d",
				}
			);
			
			jQuery.timepicker.datetimeRange(
				
				Timeslot_2_start,
				Timeslot_2_end,
				{
					minInterval: (2000*60*60), // 1hr
					dateFormat: 'M dd, yy', 
					timeFormat: "h:mm tt",
					//showTimezone: true,
					timezoneList: [ 
									{ value: -300, label: 'Eastern Time'}, 
									{ value: -360, label: 'Central Time' }, 
									{ value: -420, label: 'Mountain Time' }, 
									{ value: -480, label: 'Pacific Time' } 
								],
					controlType: 'select',
					oneLine: true,
					start: {}, // start picker options
					end: {}, // end picker options	
					//addSliderAccess: true,
					//sliderAccessArgs: { touchonly: false },
					hourMin: 8,
					hourMax: 17,
					minDate: 1, 
					maxDate: "+14d",
				}
			);
			
			jQuery.timepicker.datetimeRange(
				Timeslot_3_start,
				Timeslot_3_end,
				{
					minInterval: (2000*60*60), // 1hr
					dateFormat: 'M dd, yy', 
					timeFormat: "h:mm tt",
					//showTimezone: true,
					timezoneList: [ 
									{ value: -300, label: 'Eastern Time'}, 
									{ value: -360, label: 'Central Time' }, 
									{ value: -420, label: 'Mountain Time' }, 
									{ value: -480, label: 'Pacific Time' } 
								],
					controlType: 'select',
					oneLine: true,
					start: {}, // start picker options
					end: {}, // end picker options	
					//addSliderAccess: true,
					//sliderAccessArgs: { touchonly: false },
					hourMin: 18,
					hourMax: 23,
					minDate: 1, 
					maxDate: "+14d",
				}
			);
		
		});
			
		</script>
    <?php
}
add_action( 'wp_footer', 'add_js_for_feedback_form' );


add_action('woocommerce_email_footer', 'add_whitelisting_instructions');
function add_whitelisting_instructions($email) {
	if ( $email->id == 'customer_new_account' ) {
		echo '<p style="font-size:11px">You will be receiving status updates and other communications from TeenDrugTest via email. If you do not receive your order confirmation email, please check your junk mail folder. To ensure proper delivery, you should make sure you identify admin@teendrugtest.net as a safe sender in your email system.</p>';
	}
}

/************************************************************************************************************************************/
/*
* Based on free or paid consultaion add product on cart, show cosult form on checkout, and send custom email 
* other functionality based on free or paid product
*/
/************************************************************************************************************************************/

/*********************************************************************/
/*
*Change Email update notification 
*
/********************************************************************/
add_filter( 'email_change_email', 'tsj_email_change_email', 10, 3 );
function tsj_email_change_email( $email_change, $user, $userdata ) {

	$new_message_txt = __( 'Hi ###USERNAME###,

This notice confirms that your email address on ###SITENAME### was changed to ###NEW_EMAIL###.

If you did not change your email, please contact the Site Administrator at
###ADMIN_EMAIL###

If you do not know your password you can use password support on the login page.

This email has been sent to ###EMAIL###

Regards,
###SITENAME###
###SITEURL###' );
	
	$email_change[ 'message' ] = $new_message_txt;

    return $email_change;
}

function tdt_show_required_message() { ?>
	<div class="" style="background-color:#f2dede;color:#a64242;padding: 10px;font-size: 15px;">
		<div class="fusion-alert-content-wrapper">
			<span class="alert-icon"><i class="fa-lg fa fa-info-circle"></i></span>
			<span class="fusion-alert-content">Fields marked with an * require a response. Enter N/A if not applicable.</span>
		</div>
	</div>
<?php }
add_action('woocommerce_before_checkout_form', 'tdt_show_required_message');




add_action('woocommerce_before_checkout_form', 'custom_tdt_add_to_cart');


// when adding items to cart, remove all but the latest item.
//add_action('woocommerce_add_to_cart', 'custom_tdt_add_to_cart');
function custom_tdt_add_to_cart() {
  global $woocommerce;
  $cartContents = WC()->cart->get_cart();

  // if array
  if(count($cartContents) < 1 || count($cartContents) != 0){
    // remove all but last product
    $lastCartItem = array_slice($cartContents, -1, 1);

    // get product ID
    $cartProductID = $lastCartItem[key($lastCartItem)]['product_id'];

        // delete cart
    WC()->cart->empty_cart();

    // add item
    try {
      WC()->cart->add_to_cart($cartProductID);
    }catch (exception $e) {
    }
  }



  // if cart has more than 0 or 1 products...
//  if( sizeof( WC()->cart->get_cart() ) > 1 ) {
//    // get cart array
////    $cartContents = WC()->cart->get_cart();
////    $wc = WooCommerce::instance();
////    $wc->cart->persistent_cart_destroy();
//
////    $newCartContents = array_slice($cartContents, -1, 1);
////    WC()->cart->set_cart_contents($newCartContents);
//
//
//
////    $lastCartItem = array_slice($cartContents, -1, 1);
////    $pID = $lastCartItem['product_id'];
//
//
////    echo '<pre>';
////    var_dump($lastCartItem[key($lastCartItem)]['product_id']);
////    echo'</pre>';
//
//
//    // count cart array
////    $cartCount = count($cartContents);
//
////    // loop through to get cart items
////    foreach($cartContents as $cartItem){
////      // If you don't have 0 or 1 items, remove an item
////      if($cartCount < 1){
////        // get product ID
////        $pID = $cartItem['product_id'];
////
////        // get Item Key from Product ID
////        $cart_item_key = WC()->cart->find_product_in_cart( $pID );
////        if ( $cart_item_key ){ // Item Key exists
////          // remove product from cart by item key
////          WC()->cart->remove_cart_item( $cart_item_key );
////          WC()->cart->remove_cart_item( $pID );
////          WC()->cart->set_quantity($cart_item_key, 0);
////
////          // remove persistent cart
//////          $wc = WooCommerce::instance();
//////          $wc->cart->persistent_cart_destroy();
////          WC()->cart->persistent_cart_destroy();
////        }
////
////        // only 1 item left
////      }else if($cartCount < 0){
////        // save cart item ID
////        $pID = $cartItem['product_id'];
////
////        // delete cart
////        WC()->cart->empty_cart();
////        echo 'testing';
////
////        // add item
////        try {
////          WC()->cart->add_to_cart($pID);
////        }catch (exception $e) {
////          //code to handle the exception
////        }
////
////      }
////
////    } // end foreach
//
//    // delete removed cart
////    WC()->cart->set_removed_cart_contents( array() );
//
//
//
//  } // end if

}// end function