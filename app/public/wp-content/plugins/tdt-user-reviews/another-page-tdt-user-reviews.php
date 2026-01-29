<?php
global $wpdb;
$customer_ids = $wpdb->get_col("SELECT DISTINCT meta_value  FROM $wpdb->postmeta
    WHERE meta_key = '_customer_user' AND meta_value > 0");

//foreach ($customer_ids as $customer_id){
//  $customer_orders = get_posts( array(
//      'numberposts' => -1,
//      'meta_key'    => '_customer_user',
//      'meta_value'  => $customer_id,
//      'post_type'   => wc_get_order_types(),
//      'post_status' => array_keys( wc_get_order_statuses() ),
//  ) );
//
//  echo '<pre>';
//  var_dump($customer_orders);
//  echo'</pre>';
//  die;
//}

//echo '<pre>';
//var_dump($customer_ids);
//echo'</pre>';

$currency = ' (' . get_option('woocommerce_currency') . ')';
if (sizeof($customer_ids) > 0) : ?>
<h3>Client Feedback of Toxicologist</h3>
  <table class="table">
    <thead>
    <tr>
      <th data-sort="string">Client ID</th>
      <th data-sort="string">Order #</th>
      <th data-sort="float">Review Text</th>
      <th data-sort="int">Toxicologist Name</th>
    </tr>
    </thead>
    <tbody> <?php

    // loop by customer ID...
    foreach ($customer_ids as $customer_id):
      // get customer
      $customer = new WP_User($customer_id);

      // get customer orders from customer ID
      $customer_orders = get_posts( array(
          'numberposts' => -1,
          'meta_key'    => '_customer_user',
          'meta_value'  => $customer_id,
          'post_type'   => wc_get_order_types(),
          'post_status' => array_keys( wc_get_order_statuses() ),
      ) );

      // now we're looking at each customer's order, let's print stuff!
      foreach($customer_orders as $order){

        // if nothing was written by tox (if all fields empty), let's skip it entirely
        if(!client_check_null($order->ID)){
          continue;
        } ?>

        <tr>
          <td><?php echo $customer_id; ?></td>
          <td><?php echo $order->ID ?></td>
          <td><?php client_report($order->ID); ?></td>
          <td><?php get_toxicologist_name($order->ID) ?></td>
        </tr> <?php
      }
    endforeach; ?>
    </tbody>
  </table>
<?php endif;


//tdt_toxicologist_get_client_meta();

function client_report( $postID ){ // takes Order ID as PostID
  $post = get_post( $postID );

  $order_post_id = $postID;

  //$interested_toxicologist = get_post_meta( $post->ID, 'consult_interested_user', true ) ;
  //$assigned_toxicologist = get_post_meta( $post->ID, 'assigned_toxicologist', true ) ;

  $order = new WC_Order($order_post_id);
  if ( !if_virtual_product_order($order_post_id )  || wc_ninja_product_in_order( $order ) ) {

    echo '<h4>Customer submitted the following feedback report:-</h4>';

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

function client_check_null( $postID ){ // takes Order ID as PostID
  $post = get_post( $postID );

  $order_post_id = $postID;

  $order = new WC_Order($order_post_id);
  if ( !if_virtual_product_order($order_post_id )  || wc_ninja_product_in_order( $order ) ) {

    $tox1 = get_post_meta($post->ID, 'is_friendly', true);
    $tox2 = get_post_meta($post->ID, 'able_to_answer', true);
    $tox3 = get_post_meta($post->ID, 'speak_to_tox', true);
    $tox4 = get_post_meta($post->ID, 'easy_to_access', true);
    $tox5 = get_post_meta($post->ID, 'access_video_direction', true);
    $tox6 = get_post_meta($post->ID, 'report_access', true);
    $tox7 = get_post_meta($post->ID, 'download_report', true);
    $tox8 = get_post_meta($post->ID, 'suggestion_to_improve', true);
    $tox9 = get_post_meta($post->ID, 'length_of_call', true);
    $tox10 = get_post_meta($post->ID, 'questions_answered', true);
    $tox11 = get_post_meta($post->ID, 'tox_sensitive_to_stun', true);
    $tox12 = get_post_meta($post->ID, 'tox_was_helpful', true);
    $tox13 = get_post_meta($post->ID, 'tox_was_helpful', true);

    if(
        !empty($tox1) || !empty($tox2) || !empty($tox3) || !empty($tox4) || !empty($tox5) || !empty($tox6) || !empty($tox7) ||
        !empty($tox8) || !empty($tox9) || !empty($tox10) || !empty($tox11) || !empty($tox12) || !empty($tox13)
    ){
      return true;
    }

  }
  return false;
}

function get_toxicologist_name( $postID ){ //takes order ID as Post ID
  $post = get_post( $postID );

  $order_post_id = $postID;

  $order = new WC_Order($order_post_id);
  if ( !if_virtual_product_order($order_post_id )  || wc_ninja_product_in_order( $order ) ) {

    $toxID = get_post_meta($post->ID, 'assigned_toxicologist', true);

    if(!empty($toxID)){
      $user = get_user_by( 'id', $toxID );
      echo $user->first_name . ' ' . $user->last_name;
    }

  }

} ?>