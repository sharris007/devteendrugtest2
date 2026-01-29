<?php
// Add meta box on Edit order page to assign toxicologist.
add_action( 'add_meta_boxes', 'sbi_add_customer_feedback_meta_box' );
function sbi_add_customer_feedback_meta_box(){

	add_meta_box(
		'woocommerce_customer_feedback',
		__( 'Customer Feedback' ),
		'customer_feedback_meta',
		'shop_order',
		'normal',
		'default'
	);

}

/**
 * Meta box callback - Add upload file fields
 */

function customer_feedback_meta( $post ){
	$order_post_id = $post->ID;
	//$interested_toxicologist = get_post_meta( $post->ID, 'consult_interested_user', true ) ;
	//$assigned_toxicologist = get_post_meta( $post->ID, 'assigned_toxicologist', true ) ;
	
	$order = new WC_Order($order_post_id);
	if ( !if_virtual_product_order($order_post_id ) || wc_ninja_product_in_order( $order ) ) {
		echo '<h3>Customer submitted the following feedback report:-</h3>';
			
				echo '<p>Was the TDT representative who spoke to you friendly? <strong> '.get_post_meta($post->ID, 'is_friendly', true).' </strong></p>';
				echo '<p>Were they able to answer your questions?  <strong>'.get_post_meta($post->ID, 'able_to_answer', true).' </strong></p>';
				echo '<p>Did you speak to the Toxicologist?  <strong>'.get_post_meta($post->ID, 'speak_to_tox', true).' </strong></p>';

				echo '<p>Was your personal portal easy to access?  <strong>'.get_post_meta($post->ID, 'easy_to_access', true).' </strong></p>';
				echo '<p>Did you use the portal to access the video and step by step directions on how to collect a urine specimen and prepare the specimen for shipping?  <strong>'.get_post_meta($post->ID, 'access_video_direction', true).' </strong></p>';
				echo '<p>Was the report easy to access?  <strong>'.get_post_meta($post->ID, 'report_access', true).' </strong></p>';
				echo '<p>Did you download the report?  <strong>'.get_post_meta($post->ID, 'download_report', true).' </strong></p>';
				echo '<p>Do you have any suggestions for how we could improve our service?  <strong>'.get_post_meta($post->ID, 'suggestion_to_improve', true).' </strong></p>';

				
				echo '<p>Approximate length of call?  <strong>'.get_post_meta($post->ID, 'length_of_call', true).' </strong></p>';
				echo '<p>Were your questions answered?  <strong>'.get_post_meta($post->ID, 'questions_answered', true).' </strong></p>';
				echo '<p>Was the Toxicologist sensitive to your situation?   <strong>'.get_post_meta($post->ID, 'tox_sensitive_to_stun', true).' </strong></p>';
				echo '<p>Was the Toxicologist helpful? If not, why?  <strong>'.get_post_meta($post->ID, 'tox_was_helpful', true);
				if ((get_post_meta($post->ID, 'explain_why', true))) {
					echo '<p><em> - ' .get_post_meta($post->ID, 'explain_why', true). '</em></p>';
				}
				
				echo '<p>Comments <strong>'.get_post_meta($post->ID, 'cust_comments', true).' </strong></p>';
				echo '<p>Would you recommend TDT to a friend, co-worker, school guidance counselor, religious leader or Physician?  <strong> '.get_post_meta($post->ID, 'recommend_to_friend', true).' </strong></p>';
				
	}
	
	
	
}

