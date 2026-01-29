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
<h3>Toxicologist Feedback of Client</h3>
  <table class="table">
    <thead>
    <tr>
      <th data-sort="string">Client ID</th>
      <th data-sort="string">Order #</th>
      <th data-sort="float">Review Text</th>
      <th data-sort="int">Toxicologist Name</th>
<!--      <th data-sort="string">--><?php //_e("Name", "woocommerce"); ?><!--</th>-->
<!--      <th data-sort="string">--><?php //_e("Email", "woocommerce"); ?><!--</th>-->
<!--      <th data-sort="float">--><?php //_e("Total spent", "woocommerce"); echo $currency; ?><!--</th>-->
<!--      <th data-sort="int">--><?php //_e("Orders placed", "woocommerce"); ?><!--</th>-->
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
        if(!tox_check_null($order->ID)){
          continue;
        } ?>

        <tr>
          <td><?php echo $customer_id; ?></td>
          <td><?php echo $order->ID ?></td>
          <td><?php tox_report($order->ID); ?></td>
          <td><?php get_toxicologist_name($order->ID) ?></td>
          <!--        <td>--><?php //echo $customer->display_name; ?><!--</td>-->
          <!--        <td>--><?php //echo $customer->user_email; ?><!--</td>-->
          <!--        <td>--><?php //echo wc_get_customer_total_spent($customer_id); ?><!--</td>-->
          <!--        <td>--><?php //echo wc_get_customer_order_count($customer_id); ?><!--</td>-->
        </tr> <?php
      }
    endforeach; ?>
    </tbody>
  </table>
<?php endif;


//tdt_toxicologist_get_client_meta();

  function tox_report( $postID ){ // takes Order ID as PostID
    $post = get_post( $postID );

    $order_post_id = $postID;

    //$interested_toxicologist = get_post_meta( $post->ID, 'consult_interested_user', true ) ;
    //$assigned_toxicologist = get_post_meta( $post->ID, 'assigned_toxicologist', true ) ;

    $order = new WC_Order($order_post_id);
    if ( !if_virtual_product_order($order_post_id )  || wc_ninja_product_in_order( $order ) ) {
      echo '<h4>Toxicologist submitted the following consult report:</h4>';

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

function tox_check_null( $postID ){ // takes Order ID as PostID
  $post = get_post( $postID );

  $order_post_id = $postID;

  $order = new WC_Order($order_post_id);
  if ( !if_virtual_product_order($order_post_id )  || wc_ninja_product_in_order( $order ) ) {

    $tox1 = get_post_meta($post->ID, 'tf_is_consult_conducted', true);
//    $tox2 = !empty(get_post_meta($post->ID, 'tf_why_consult_not_conducted', true));
    $tox3 = get_post_meta($post->ID, 'tf_why_consult_not_conducted', true);
    $tox4 = get_post_meta($post->ID, 'tf_call_date_time', true);
    $tox5 = get_post_meta($post->ID, 'tf_call_length', true);
    $tox6 = get_post_meta($post->ID, 'tf_parent_state_of_mind', true);
    $tox7 = get_post_meta($post->ID, 'tf_is_parent_satisfied', true);

    if(!empty($tox1) || !empty($tox3) || !empty($tox4) || !empty($tox5) || !empty($tox6) || !empty($tox7)){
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