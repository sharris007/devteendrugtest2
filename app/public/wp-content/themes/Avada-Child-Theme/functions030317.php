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
 * Add Instructions page link on thank you page after checkout
 */
add_filter( 'woocommerce_thankyou_order_received_text', 'add_private_instruction_page_link_on_thankyou_page' );
function add_private_instruction_page_link_on_thankyou_page() {

	// Show default message
	echo __( 'Thank you. Your order has been received.', 'woocommerce' );
	
	// Show instructions page link | Instruction page id is 115
	if ( is_user_logged_in() ) { echo '<br><a class="button fusion-button button-default button-round fusion-button-large button-large button-flat" href="'.get_permalink(115).'">Start Here - Click here to see Instructions &raquo;</a>'; }
	
}

/**
 * Add Private pages links on My account page on the top
 */
add_action( 'woocommerce_before_my_account', 'add_private_pages_links');
function add_private_pages_links(){
	
	if ( is_user_logged_in() ) {
		echo '<div id="private-page-link">'; 
		echo '<a class="button fusion-button button-default button-round fusion-button-large button-large button-flat" href="'.get_permalink(115).'"><i class="fa fa-file-text-o"></i>&nbsp;&nbsp;VIEW INSTRUCTIONS &raquo;</a>';
		echo '<a class="button fusion-button button-default button-round fusion-button-large button-large button-flat continue continue-right" href="'.get_permalink(156).'"><i class="fa fa-comments-o"></i>&nbsp;&nbsp;Contact US &raquo;</a><br>'; 
		echo '</div>'; 
		}
	
}

/**
 * Check if user logged in to make sure if they have access of private page (Instruction page-115).
 */
//echo $_SERVER["REQUEST_URI"];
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

/*if ( (isset($_GET['action']) && $_GET['action'] != 'logout') || (isset($_POST['login_location']) && !empty($_POST['login_location'])) ) {
 add_filter('login_redirect', 'my_login_redirect', 10, 3);
 function my_login_redirect() {
 $location = $_SERVER['HTTP_REFERER'];
 wp_safe_redirect($location);
 exit();
 }
}*/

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
