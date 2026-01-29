<?php

// Add meta box on Edit order page to assign toxicologist.
add_action( 'add_meta_boxes', 'tdt_custom_test_offered' );
function tdt_custom_test_offered(){

	add_meta_box(
		'tdt-custom-test-offered',
		__( 'Custom Test Offered' ),
		'tdt_custom_test_offered_cb',
		'shop_order',
		'side',
		'default'
	);

}

function tdt_custom_test_offered_cb($post) {

	wp_nonce_field( 'save_custom_test_offered', 'tdt_custom_test_offered_nonce' );
	$args = array(
	  'post_type' => 'product' ,
	  'posts_per_page' => -1,
	  'product_cat'  => 'custom-test-offered',
	  'post_status' => 'publish'
	); 

	$ctn = get_post_meta( $post->ID, '_tdt_custom_test_number', true );

	$products = get_posts($args);
	echo '<strong>Please select a product if order status is CUSTOM TEST OFFERED <span style="color:red;font-weight:bold">*</span></strong>';
	echo '<select name="_tdt_offered_test">';
	echo '<option value="">--Please Select--</option>';
	foreach ($products as $key => $product) {
		echo '<option value="'.$product->ID.'" '.selected($ctn, $product->ID).'>'.$product->post_title.'</option>';
	}
	echo '</select>';
	echo '<input type="hidden" name="_tdt_custom_test_offered_date" value="'.date('Y-m-d').'" />';
}

add_action( 'save_post', 'save_custom_test_offered' );
function save_custom_test_offered( $post_id ) {
	
	// Check if nonce is set
	if ( ! isset( $_POST['tdt_custom_test_offered_nonce'] ) ) {
		return $post_id;
	}

	if ( ! wp_verify_nonce( $_POST['tdt_custom_test_offered_nonce'], 'save_custom_test_offered' ) ) {
		return $post_id;
	}

	// Check that the logged in user has permission to edit this post
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return $post_id;
	}

	if( isset($_POST['_tdt_offered_test'])) {
		$ctn = sanitize_text_field( $_POST['_tdt_offered_test'] );
		update_post_meta( $post_id, '_tdt_custom_test_number', $ctn );
		update_post_meta( $post_id, '_tdt_custom_test_offered_date', $_POST['_tdt_custom_test_offered_date'] );
	}

	if(isset($_POST['order_status']) && $_POST['order_status'] == 'wc-custom-test-offer' && empty($_POST['_tdt_offered_test']) ) {

		add_filter( 'redirect_post_location', 'add_notice_query_var', 99 );
	}
}

add_action( 'admin_notices', 'admin_notices' );
function admin_notices() {
   if ( ! isset( $_GET['cto'] ) ) {
     return;
   }
   ?>
   <div class="updated error">
      <p><?php esc_html_e( 'Please select custom offered test.', 'text-domain' ); ?></p>
   </div>
   <?php
}

function add_notice_query_var( $location ) {
   remove_filter( 'redirect_post_location', 'add_notice_query_var', 99 );
   return add_query_arg( array( 'cto' => md5('ID') ), $location );
}