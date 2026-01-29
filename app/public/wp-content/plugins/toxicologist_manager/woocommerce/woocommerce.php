<?php

add_filter( 'woocommerce_payment_complete_order_status', 'tdt_update_order_status', 10, 2 );
 
function tdt_update_order_status( $order_status, $order_id ) {

	$order = new WC_Order( $order_id );
 
 	if ( 'processing' == $order_status && if_virtual_product_order( $order_id)  ) {
 
 		return 'completed'; 
 	}
 
 	return $order_status;
}


add_filter( 'woocommerce_add_cart_item_data', function ( $cartItemData, $productId, $variationId ) {
	if( isset( $_REQUEST['parent_order'] ) ) {
    	$cartItemData['parent-order'] = $_REQUEST['parent_order'];	
    	$cartItemData['customer-id'] = get_post_meta($_REQUEST['parent_order'], 'cif_identification_order', true);
	}
    return $cartItemData;
}, 10, 3 );

add_filter( 'woocommerce_get_cart_item_from_session', function ( $cartItemData, $cartItemSessionData, $cartItemKey ) {
    if ( isset( $cartItemSessionData['parent_order'] ) ) {
        $cartItemData['parent-order'] = $cartItemSessionData['parent-order'];
        $cartItemData['customer-id'] = $cartItemSessionData['customer-id'];
    }

    return $cartItemData;
}, 10, 3 );

add_filter( 'woocommerce_get_item_data', function ( $data, $cartItem ) {
    if ( isset( $cartItem['parent-order'] ) ) {
        $data[] = array(
            'name' => 'Parent Order #',
            'value' => $cartItem['parent-order']
        );
    }

    if ( isset( $cartItem['customer-id'] ) ) {
        $data[] = array(
            'name' => 'Customer ID',
            'value' => $cartItem['customer-id']
        );
    }

    return $data;
}, 10, 2 );

add_action( 'woocommerce_add_order_item_meta', function ( $itemId, $values, $key ) {
    if ( isset( $values['parent-order'] ) ) {
        wc_add_order_item_meta( $itemId, 'parent-order', $values['parent-order'] );
        wc_add_order_item_meta( $itemId, 'customer-id', $values['customer-id'] );
    }
}, 10, 3 );

function my_text_strings( $translated_text, $text, $domain ) {

	switch ( $translated_text ) {
		case 'Order #%1$s was placed on %2$s and is currently %3$s.' :
			$translated_text = __( 'Order #%1$s was placed on %2$s and the status is now: %3$s.', 'woocommerce' ); // TODO DCI: Update this line
		break;
	}
	return $translated_text;
}
add_filter( 'gettext', 'my_text_strings', 20, 3 );

add_filter( 'wc_add_to_cart_message_html', 'tdt_custom_add_to_cart_message', 99 );
 
function tdt_custom_add_to_cart_message( $input ) {
    
    $input = explode( '&ldquo;',$input );
    $title = explode( '&rdquo;',$input[1] );
    $title = $title[0];
    
    $return_to  = get_permalink(woocommerce_get_page_id('shop'));
    $message    = sprintf('<a href="%s" class="button wc-forward">%s</a> Thank you for adding the &ldquo;%s&rdquo; to your shopping cart. <br />Before going to checkout, please provide the following information.', $return_to, __('Continue Shopping', 'woocommerce'), $title );
    return $message;
}

remove_action( 'woocommerce_before_checkout_form', 'woocommerce_checkout_login_form', 10 );
add_action( 'tdt_before_checkout_form', 'woocommerce_checkout_login_form' );


function my_custom_product_filters( $post_type ) {

    $value = '';

    if( isset( $_GET['cif'] ) ) {
        $value = esc_attr( $_GET['cif'] );
    }

    // Check this is the products screen
    if( $post_type == 'shop_order' ) {

        // Add your filter input here. Make sure the input name matches the $_GET value you are checking above.
        echo '<input name="cif" value="'.$value.'" id="cif" placeholder="search by client identification number" style="border: 1px solid #ddd;">';

    }
}
add_action( 'restrict_manage_posts', 'my_custom_product_filters' );

function apply_my_custom_product_filters( $query ) {

    global $pagenow;

    // Ensure it is an edit.php admin page, the filter exists and has a value, and that it's the products page
    if ( $query->is_admin && $pagenow == 'edit.php' && isset( $_GET['cif'] ) && $_GET['cif'] != '' && $_GET['post_type'] == 'shop_order' ) {

      // Create meta query array and add to WP_Query
      $meta_key_query = array(
        array(
          'key'     => 'cif_identification_order',
          'value'   => esc_attr( $_GET['cif'] ),
          'compare' => 'LIKE'
        )
      );
      $query->set( 'meta_query', $meta_key_query );
      $query->set( 'post_status', 'published' );
    }
    return $query;
}

add_action( 'pre_get_posts', 'apply_my_custom_product_filters', 10 );


// Remove "Edit" links from My Account > Addresses
function tdt_remove_edit_account_links() {

	if( is_wc_endpoint_url( 'edit-address' ) ) {
	?>
		<script type="text/javascript">
	        jQuery(document).ready(function() {
	            jQuery( 'a.edit' ).remove();
	        });
	    </script>
	<?php    
	}
}
add_action( 'wp_footer', 'tdt_remove_edit_account_links' ); 

add_action( 'woocommerce_email_after_order_table', 'tdt_add_fedex_pickup_dropoff_address', 10, 2 );
function tdt_add_fedex_pickup_dropoff_address( $order, $is_admin_email ) { 
       $post_id = $order->get_id();
    ?>
    
    <table id="addresses" cellspacing="0" cellpadding="0" style="width: 100%; vertical-align: top; margin-bottom: 40px; padding:0;" border="0">
    <tr>
        <td style="text-align:<?php echo $text_align; ?>; font-family: 'Helvetica Neue', Helvetica, Roboto, Arial, sans-serif; border:0; padding:0;" valign="top" width="50%">
            <h2><?php _e( 'FedEx Pick-up/Drop-off address', 'woocommerce' ); ?></h2>

            <address class="address">
                <?php echo get_post_meta($post_id, 'fedex_pickup_info_radio_fields', true); ?>
                <br>
                <?php echo $order->shipping_first_name; ?>&nbsp;<?php echo $order->shipping_last_name; ?>
                <br>
                <?php echo get_post_meta($post_id, 'fedex_pickup_info_address_one', true); ?>
                <br>
                <?php $addr_2 = get_post_meta($post_id, 'fedex_pickup_info_address_two', true); ?>
                <?php if( $addr_2 ) { ?>
                    <?php echo $addr_2; ?>
                    <br>
                <?php } ?>
                <?php echo get_post_meta($post_id, 'fedex_pickup_info_city', true); ?>,&nbsp; 
                <?php echo get_post_meta($post_id, 'fedex_pickup_info_state', true); ?>,&nbsp;
                <?php echo get_post_meta($post_id, 'fedex_pickup_info_zip', true); ?>
            </address>
        </td>
        
    </tr>
</table>
<?php }

function tdt_send_tox_completed_notification($order_id, $checkout=null) {

    $order = new WC_Order( $order_id );

    if($order->status === 'tox-consult-compl' ) {
        // Create a mailer
        $mailer = WC()->mailer();

        $message_body = __( '<p>This is to confirm that your Toxicologist Consultation has been completed.</p>

        <p>To log-in to your portal, simply go to <a href="https://teendrugtest.net" target="_blank">teendrugtest.net</a>, click the "My Account" link at the top of the page, and log-in using the email address and the password you provided at checkout. Then click "My Account" again to go to your customer portal. From there you can click on ORDERS to review your order status.</p>' );

        $message = $mailer->wrap_message( 'Toxicologist Consultation Completed', $message_body );
        // Message head and message body.
        //sprintf( __( 'Order %s received' ), $order->get_order_number() ), $message_body );

        // Client email, email subject and message.
        $mailer->send( $order->billing_email, 'Toxicologist Consultation Completed', $message );
        $mailer->send( get_option('admin_email'), 'Toxicologist Consultation Completed', $message );
    }

}
add_action("woocommerce_order_status_changed", "tdt_send_tox_completed_notification");