<?php
// Add meta box on Edit order page to assign toxicologist.
add_action( 'add_meta_boxes', 'sbi_add_toxicologist_feedback_meta_box' );
function sbi_add_toxicologist_feedback_meta_box(){

	add_meta_box(
		'woocommerce_toxicologist_feedback',
		__( 'Toxicologist Consult Report' ),
		'toxicologist_feedback_meta',
		'shop_order',
		'normal',
		'default'
	);

}

/**
 * Meta box callback - Add upload file fields
 */

function toxicologist_feedback_meta( $post ){
	$order_post_id = $post->ID;
	//$interested_toxicologist = get_post_meta( $post->ID, 'consult_interested_user', true ) ;
	//$assigned_toxicologist = get_post_meta( $post->ID, 'assigned_toxicologist', true ) ;
	
	$order = new WC_Order($order_post_id);
	if ( !if_virtual_product_order($order_post_id )  || wc_ninja_product_in_order( $order ) ) {
		echo '<h3>Toxicologist submitted the following consult report:</h3>';
			
				echo '<ul>';
				echo '<li>Was consult conducted? <b> '.get_post_meta($post->ID, 'tf_is_consult_conducted', true).' </b></li>';
				if ( !empty(get_post_meta($post->ID, 'tf_why_consult_not_conducted', true))) {
					echo '<li>If not, why? <em> ' .get_post_meta($post->ID, 'tf_why_consult_not_conducted', true). '</em></li>';
				}
				echo '<li>Time & date of call <b>'.get_post_meta($post->ID, 'tf_call_date_time', true).' </b></li>';
				echo '<li>Approximate length of call?  <b>'.get_post_meta($post->ID, 'tf_call_length', true).' </b></li>';
				echo '<li>State of mind of parent?  <b>'.get_post_meta($post->ID, 'tf_parent_state_of_mind', true).' </b></li>';
				echo '<li>Did parent/professional seem satisfied?   <b>'.get_post_meta($post->ID, 'tf_is_parent_satisfied', true).' </b></li>';
				echo '</ul>';
				
	}
	
}

