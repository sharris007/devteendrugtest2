<?php
/*
Plugin Name: CIF Checkout Fields 
Plugin URI: http://sagebridgedigital.com
Description: Client Intake form for checkout.
Version: 1.0.0
Author: Sagebridge
Author URI: http://sagebridgedigital.com
Text Domain: cif-checkout-fields
License: GPL-2.0+
License URI: http://www.gnu.org/licenses/gpl-2.0.txt
Domain Path: /languages/
*/
/**
 * Add the Client Intake Form('cif') fields to the checkout
 */
/* -----------------------------------------------------------------------------------------------------  */
// Add additional fields into checkout page 
/* -----------------------------------------------------------------------------------------------------  */

// FedEx Pick-up or Drop-off
add_filter( 'woocommerce_checkout_fields', 'fedex_pickup_info_checkout_fields' );
function fedex_pickup_info_checkout_fields($fields){
    
	$fields['fedex_pickup_info'] = array( 
	
	       'fedex_pickup_info_radio_fields' => array( 
				'name'          => __( 'fedex-radio', 'woocommerce' ),
				'label'         => '',
				'required' => true,
                'description'   => __( 'Please select any one from above and fill the address below for Test Sample Pick-up Location', 'woocommerce' ),
				'class'         => array('form-row-wide','sample-pickup-lbl'),
                'type'          => 'radio',
                'default'       => 'FedEx Pick-up at Residence',
                'options'       => array( 'FedEx Pick-up at Residence' => 'FedEx Pick-up at Residence', 
										  'FedEx Pick-up at Place of Business' => 'FedEx Pick-up at Place of Business',
										  'Dropoff at Fedex World Service Center' => 'Dropoff at Fedex World Service Center' )
                ),
			'fedex_pickup_info_address_one' => array(
                'type' => 'text',
				'class' => array('form-row-wide'),
				'required' => true,
                'label' => __( 'Address 1' )
                ),         
			'fedex_pickup_info_address_two' => array(
                'type' => 'text',
				'class' => array('form-row-wide'),
				'required' => false,
                'label' => __( 'Address 2' )
                ), 
			'fedex_pickup_info_city' => array(
                'type' => 'text',
				'class' => array('form-row-wide'),
				'required' => true,
                'label' => __( 'Town/City' )
                ), 	
			'fedex_pickup_info_state' => array(
                'type'        => 'state',
				'label'       => __( 'State', 'woocommerce' ),
				'required'    => true,
				'class'       => array( 'form-row-first', 'address-field' ),
				'validate'    => array( 'state' )
                ), 	
			'fedex_pickup_info_zip' => array(
                'type' => 'text',
				'class' => array('form-row-wide'),
				'required' => true,
                'label' => __( 'Zip' )
                ), 		
				);
    return $fields;
}

// Field for : Where would you want the test kit to be mailed to you?
add_filter( 'woocommerce_checkout_fields', 'cif_treatment_professionals_checkout_fields_kit_sent' );
function cif_treatment_professionals_checkout_fields_kit_sent($fields){
    
	$fields['cif_additional_fields_kit_sent'] = array(  
            'cif_additional' => array(
                'type' => 'select',
				'class' => array('form-row-wide'),
				'required' => false,
                'label' => __( 'Where would you want the test kit to be mailed to you?' ),
				'options'   => array('MyHome' => __('My Home', 'woocommerce'), 
				                     'MyBusiness' => __('My Business', 'woocommerce'), 
									 'TreatmentProfessional' => __('Treatment Professional', 'woocommerce'),
									 'HoldatFedExLocation' => __('Hold at FedEx Location', 'woocommerce')),
				'description' => ('(at your home or business or sent to the professional involved with treatment of the client?)
				You may find Fedex location here - http://www.fedex.com/locate')
									 
                ),
				//FedEx Instructions
				'cif_additional_fedex_instructions' => array(
                'type' => 'textarea',
				'class' => array('form-row-wide'),
				'required' => false,
                'label' => __( 'FedEx Instructions' )
                ),  
	);
    return $fields;
}

//Treatment Professional
add_filter( 'woocommerce_checkout_fields', 'cif_treatment_professionals_checkout_fields' );
function cif_treatment_professionals_checkout_fields($fields){
    
	$fields['cif_additional_fields'] = array(  
			'cif_treatment_professional_phone' => array(
                'type' => 'text',
				'class' => array('form-row-wide'),
				'required' => false,
                'label' => __( 'Treatment Professional&#39;s Phone' )
                ),          
			'cif_treatment_professional_email' => array(
                'type' => 'email',
				'class' => array('form-row-wide'),
				'required' => false,
                'label' => __( 'Treatment Professional&#39;s Email' )
                ),       
				
			'cif_agree' => array( 
				'name'          => __( 'radio', 'woocommerce' ),
				'label'         =>('"I, Parent/Responsible Party hereby give TEENDRUGTEST permission to notify the therapist in addition to you, the Parent/Responsible Party to view the report when the report is ready, and will allow TEENDRUGTEST to provide the parent with the Client ID to log on to view the report. I also give permission to the therapist to speak to a Toxicologist regarding the report results."'),
				'class'         => array('form-row-wide,cif_agree'),
                'type'          => 'radio',
                'default'       => 'yes',
				'description'   => (''),
                'options'       => array( 'yes' => 'YES', 'no' => 'NO' )
                ),         		
            );
    return $fields;
}

//General Information
add_filter( 'woocommerce_checkout_fields', 'cif_form_general_info_checkout_fields' );
function cif_form_general_info_checkout_fields($fields){
    
	$fields['cif_form_general_info'] = array(  

			'cif_parent_first_name' => array(
                'type' => 'text',
				'class' => array('form-row-wide'),
				'required' => true,
                'label' => __( 'Parent First Name' )
                ),          
			'cif_parent_middle_name' => array(
                'type' => 'text',
				'class' => array('form-row-wide'),
				'required' => false,
                'label' => __( 'Parent Middle Name' )
                ), 
			'cif_parent_last_name' => array(
                'type' => 'text',
				'class' => array('form-row-wide'),
				'required' => true,
                'label' => __( 'Parent Last Name' )
                ),
			'cif_age_of_subject' => array(
                'type' => 'text',
				'class' => array('form-row-wide'),
				'required' => true,
                'label' => __( 'Age of Subject' )
                ), 
			'cif_parent_ssn' => array(
                'type' => 'text',
				'class' => array('form-row-wide'),
				'required' => true,
                'label' => __( 'Last 4 digits of Parent Social Security Number' ),
				'maxlength' => 4
                ), 			 			
            );
    return $fields;
}

//Medications
add_filter( 'woocommerce_checkout_fields', 'cif_form_medications_info_checkout_fields' );
function cif_form_medications_info_checkout_fields($fields){
    
	$fields['cif_form_medications_info'] = array(  

			'cif_prescribed_medications' => array(
                'type' => 'textarea',
				'class' => array('form-row-wide'),
				'required' => true,
                'label' => __( 'Known Prescribed Medications' )
                ),          
			'cif_other_medications' => array(
                'type' => 'textarea',
				'class' => array('form-row-wide'),
				'required' => true,
                'label' => __( 'Over the Counter and/or Herbal Medications' )
                ), 
			'cif_family_members_medications' => array(
                'type' => 'textarea',
				'class' => array('form-row-wide'),
				'required' => true,
                'label' => __( 'Family Member&#39;s Medications in House' )
                ), 		
            );
    return $fields;
}

//History
add_filter( 'woocommerce_checkout_fields', 'cif_form_history_info_checkout_fields' );
function cif_form_history_info_checkout_fields($fields){
    
	$fields['cif_form_history_info'] = array(  

			'cif_history' => array(
                'type' => 'textarea',
				'class' => array('form-row-wide'),
				'required' => true,
                'label' => __( 'History of drug and/or alcohol abuse' )
                ),          		
            );
    return $fields;
}

//Observations
add_filter( 'woocommerce_checkout_fields', 'cif_form_observations_info_checkout_fields' );
function cif_form_observations_info_checkout_fields($fields){
    
	$fields['cif_form_observations_info'] = array( 
	
	       'cif_if_observed_extra' => array( 
				'name'          => __( 'radio', 'woocommerce' ),
				'label'         => 'Changes in behavior',
				'required' => true,
				'class'         => array('form-row-wide'),
                'type'          => 'radio',
                'default'       => 'y',
                'options'       => array( 'y' => 'Yes', 'n' => 'No' )
                ),
				
			'cif_if_changes_in_behavior' => array(
                'type' => 'textarea',
				'class' => array('form-row-wide'),
				'required' => true,
                'label' => __( 'Please explain' ),
				'description' => ('(e.g. mood swings; growling; nervousness; extreme happiness; lethargy)') 
                ),
              
			'cif_if_observed' => array(
                'type' => 'textarea',
				'class' => array('form-row-wide'),
				'required' => true,
                'label' => __( 'If observed, how often and when' ),
				'description' => '(e.g. morning, afternoon, nighttime)'
                ), 
			'cif_changes_in_physical_appearance' => array(
                'type' => 'textarea',
				'class' => array('form-row-wide'),
				'required' => true,
                'label' => __( 'Changes in physical appearance' ),
				'description' => '(e.g. sweating, over-heating, taking off clothes to cool down; uncleanliness, track marks, weight loss)'
                ), 
			'cif_changes_in_speech_pattern' => array(
                'type' => 'textarea',
				'class' => array('form-row-wide'),
				'required' => true,
                'label' => __( 'Changes in speech pattern ' ),
				'description' => __('(e.g. slower than usual; rapid talking)')
                ), 	
			'cif_changes_in_sleep_pattern' => array(
                'type' => 'textarea',
				'class' => array('form-row-wide'),
				'required' => true,
                'label' => __( 'Changes in sleep pattern' )
                ), 	
			'cif_possible_clues_of_drug_use' => array(
                'type' => 'textarea',
				'class' => array('form-row-wide'),
				'required' => true,
                'label' => __( 'Possible clues of drug use' ),
				'description' => __('(e.g. rolling papers; ashes; orange, red or brownish minced plant material; plastic or paper wrappers or pouches; syringes; rolled up dollar bills or wax paper envelopes, etc.)')
                ), 		
            );
    return $fields;
}


// catalog-visibility-hidden is the the Category Slug and this category products should not have any CIF fields in the checkout form
// Update - Now we are not using this function to contorl CIF fields. Using virtual product condition instead.
function catalog_visibility_hidden_product_category_is_in_the_cart() {

global $woocommerce;
			// Add your special category slugs here
			$category = array( 'catalog-visibility-hidden' );
		 
			// Products currently in the cart
			$cart_ids = array();
		 
			// Categories currently in the cart
			$cart_category = array();
		 
			// Find each product in the cart and add it to the $cart_ids array
			foreach( WC()->cart->get_cart() as $cart_item_key => $values ) {
				$cart_product = $values['data'];		
				$cart_ids[]   = $cart_product->id;
			}
		 
			// Connect the products in the cart w/ their categories
			foreach( $cart_ids as $id ) {
				$product_categories = get_the_terms( $id, 'product_cat' );
				
				// Loop through each product category and add it to our $cart_categories array
				foreach ( $product_categories as $product_category ) {
					$cart_category[] = $product_category->slug;
				}
			}
			//print_r(array_intersect( $category, $cart_category ));
			$is_category_in_the_cart = array_intersect( $category, $cart_category ); 
			 if ( ! empty( $is_category_in_the_cart ) ) {
					return true;
			 } else {
					return false;
			 }
		}
/**
 * Check if the cart contains virtual product
 *
 * @return bool
*/
function woo_cart_has_virtual_product() {
  
  global $woocommerce;
  
  // By default, no virtual product
  $has_virtual_products = false;
  
  // Default virtual products number
  $virtual_products = 0;
  
  // Get all products in cart
  $products = $woocommerce->cart->get_cart();
  
  // Loop through cart products
  foreach( $products as $product ) {
	  
	  // Get product ID and '_virtual' post meta
	  $product_id = $product['product_id'];
	  $is_virtual = get_post_meta( $product_id, '_virtual', true );
	  
	  // Update $has_virtual_product if product is virtual
	  if( $is_virtual == 'yes' )
  		$virtual_products += 1;
  }
  
  if( count($products) == $virtual_products )
  	$has_virtual_products = true;
  
  return $has_virtual_products;

}		
// Remove CIF form fields if catalog-visibility-hidden (Virtual) category product is in cart.
add_filter( 'woocommerce_checkout_fields' , 'remove_cif_checkout_field' );
function remove_cif_checkout_field( $fields ) {
	if ( woo_cart_has_virtual_product() == true ) {
	//if (catalog_visibility_hidden_product_category_is_in_the_cart()) {
				//FedEx Pick-up or Drop-off
				unset( $fields['fedex_pickup_info']['fedex_pickup_info_radio_fields'] );
				unset( $fields['fedex_pickup_info']['fedex_pickup_info_address_one'] );
				unset( $fields['fedex_pickup_info']['fedex_pickup_info_address_two'] );
				unset( $fields['fedex_pickup_info']['fedex_pickup_info_city'] );
				unset( $fields['fedex_pickup_info']['fedex_pickup_info_state'] );
				unset( $fields['fedex_pickup_info']['fedex_pickup_info_zip'] );
				//Where would you want the test kit to be mailed to you?
				unset( $fields['cif_additional_fields_kit_sent']['cif_additional'] );
				unset( $fields['cif_additional_fields_kit_sent']['cif_additional_fedex_instructions'] );
				//Treatment Professional
				unset( $fields['cif_additional_fields']['cif_treatment_professional_phone'] );
				unset( $fields['cif_additional_fields']['cif_treatment_professional_email'] );
				unset( $fields['cif_additional_fields']['cif_agree'] );
				//General Information
				unset( $fields['cif_form_general_info']['cif_parent_first_name'] );
				unset( $fields['cif_form_general_info']['cif_parent_middle_name'] );
				unset( $fields['cif_form_general_info']['cif_parent_last_name'] );
				unset( $fields['cif_form_general_info']['cif_parent_ssn'] );
				unset( $fields['cif_form_general_info']['cif_age_of_subject'] );
				//Medications
				unset( $fields['cif_form_medications_info']['cif_prescribed_medications'] );
				unset( $fields['cif_form_medications_info']['cif_other_medications'] );
				unset( $fields['cif_form_medications_info']['cif_family_members_medications'] );
				//History
				unset( $fields['cif_form_history_info']['cif_history'] );
				//Observations
				unset( $fields['cif_form_observations_info']['cif_if_changes_in_behavior'] );
				unset( $fields['cif_form_observations_info']['cif_if_observed'] );
				unset( $fields['cif_form_observations_info']['cif_changes_in_physical_appearance'] );
				unset( $fields['cif_form_observations_info']['cif_changes_in_speech_pattern'] );
				unset( $fields['cif_form_observations_info']['cif_changes_in_sleep_pattern'] );
				unset( $fields['cif_form_observations_info']['cif_possible_clues_of_drug_use'] );
				unset( $fields['cif_form_observations_info']['cif_if_observed_extra'] );
			}
		return $fields;
		}

// Show FedEx Pick-up or Drop-off fields
add_action('init', 'add_fedex_fields');
function add_fedex_fields(){ 
	if ( is_user_logged_in() )
		add_action( 'woocommerce_after_checkout_billing_form', 'add_fedex_pickup_info_fields' );
	else
		add_action( 'woocommerce_after_checkout_registration_form', 'add_fedex_pickup_info_fields' );
	}	
		


/*add_action('init', 'add_fedex_fields');
function add_fedex_fields(){ 
		add_action( 'woocommerce_before_checkout_form', 'add_fedex_pickup_info_fields' );
}*/	
function add_fedex_pickup_info_fields( $checkout ) { 
   //print_r ($checkout);
	if ( $checkout->checkout_fields['fedex_pickup_info'] ) {
		echo '<div class="fedex_pickup_info_fields">';
			echo '<div id="fedex-billing-info"><h2>' . __( 'FedEx Pick-up or Drop-off' ) . '</h2>';
			foreach ( $checkout->checkout_fields['fedex_pickup_info'] as $key => $field ) :
				woocommerce_form_field( $key, $field, $checkout->get_value($key) ); 
			endforeach;
			echo '</div>'; 
		echo '</div>';
	}
	
}		
		
// Show Field for : "Where would you want the test kit to be mailed to you?" before Shipping form	
add_action( 'woocommerce_before_checkout_shipping_form', 'professional_fields');
function professional_fields($checkout){
	if ( $checkout->checkout_fields['cif_additional_fields_kit_sent'] ) {
		echo '<div class="cif_form_fields">';
			echo '<div id="cif-general-info"><h2>' . __('') . '</h2>';
			foreach ( $checkout->checkout_fields['cif_additional_fields_kit_sent'] as $key => $field ) :
				woocommerce_form_field( $key, $field, $checkout->get_value($key) ); 
			endforeach;
			echo '</div>';
		echo '</div>';
	}
}

// Show CIF form fields
add_action( 'woocommerce_before_order_notes', 'add_cif_form_fields' );
function add_cif_form_fields($checkout){ 
     
    echo '<div class="cif_form_fields">';
		//Treatment Professional
		if ($checkout->checkout_fields['cif_additional_fields']) {
			echo '<div id="cif-general-info"><h2>' . __('Treatment Professional') . '</h2>';
			foreach ( $checkout->checkout_fields['cif_additional_fields'] as $key => $field ) : 
				 woocommerce_form_field( $key, $field, $checkout->get_value($key) ); 
			endforeach;
			echo '</div>'; 
		}
		//General Information
		if ($checkout->checkout_fields['cif_form_general_info']) {
			echo '<div id="cif-general-info"><h2>' . __('General Information') . '</h2>';
			foreach ($checkout->checkout_fields['cif_form_general_info'] as $key => $field ) : 
				woocommerce_form_field( $key, $field, $checkout->get_value($key) );
			endforeach;
			echo '</div>'; 
        }
		//Medications
		if ($checkout->checkout_fields['cif_form_medications_info']) {
			echo '<div id="cif-general-info"><h2>' . __('Medications') . '</h2>';
			foreach ($checkout->checkout_fields['cif_form_medications_info'] as $key => $field ) : 
				woocommerce_form_field( $key, $field, $checkout->get_value($key) ); 
	 		endforeach;
			echo '</div>';
		}
		//History
		if ($checkout->checkout_fields['cif_form_history_info']) {
			echo '<div id="cif-general-info"><h2>' . __('History') . '</h2>';
			foreach ($checkout->checkout_fields['cif_form_history_info'] as $key => $field ) : 
				 woocommerce_form_field( $key, $field, $checkout->get_value($key) ); 
		 	endforeach;
			echo '</div>'; 
		}
		//Observations
		if ($checkout->checkout_fields['cif_form_observations_info']) {
			echo '<div id="cif-general-info"><h2>' . __('Observations') . '</h2>';
			foreach ($checkout->checkout_fields['cif_form_observations_info'] as $key => $field ) : 
				 woocommerce_form_field( $key, $field, $checkout->get_value($key) ); 
		 	endforeach;
			echo '</div>'; 
		}
		
	echo '</div>';
}

/**
 * Update the order meta with Client Intake form fields values
 */
add_action( 'woocommerce_checkout_update_order_meta', 'cif_form_checkout_field_update_order_meta' );

function cif_form_checkout_field_update_order_meta( $order_id ) {
	//FedEx Pick-up or Drop-off
    if ( ! empty( $_POST['fedex_pickup_info_radio_fields'] ) ) {
        update_post_meta( $order_id, 'fedex_pickup_info_radio_fields', sanitize_text_field( $_POST['fedex_pickup_info_radio_fields'] ) );
    }
	if ( ! empty( $_POST['fedex_pickup_info_address_one'] ) ) {
        update_post_meta( $order_id, 'fedex_pickup_info_address_one', sanitize_text_field( $_POST['fedex_pickup_info_address_one'] ) );
    }
	if ( ! empty( $_POST['fedex_pickup_info_address_two'] ) ) {
        update_post_meta( $order_id, 'fedex_pickup_info_address_two', sanitize_text_field( $_POST['fedex_pickup_info_address_two'] ) );
    }
	if ( ! empty( $_POST['fedex_pickup_info_city'] ) ) {
        update_post_meta( $order_id, 'fedex_pickup_info_city', sanitize_text_field( $_POST['fedex_pickup_info_city'] ) );
    }
	if ( ! empty( $_POST['fedex_pickup_info_state'] ) ) {
        update_post_meta( $order_id, 'fedex_pickup_info_state', sanitize_text_field( $_POST['fedex_pickup_info_state'] ) );
    }
	if ( ! empty( $_POST['fedex_pickup_info_zip'] ) ) {
        update_post_meta( $order_id, 'fedex_pickup_info_zip', sanitize_text_field( $_POST['fedex_pickup_info_zip'] ) );
    }
    //Where would you want the test kit to be mailed to you?
	if ( ! empty( $_POST['cif_additional'] ) ) {
        update_post_meta( $order_id, 'cif_additional', sanitize_text_field( $_POST['cif_additional'] ) );
    }
	if ( ! empty( $_POST['cif_additional_fedex_instructions'] ) ) {
        update_post_meta( $order_id, 'cif_additional_fedex_instructions', sanitize_text_field( $_POST['cif_additional_fedex_instructions'] ) );
    }
	
	//Treatment Professional
	if ( ! empty( $_POST['cif_treatment_professional_phone'] ) ) {
        update_post_meta( $order_id, 'cif_treatment_professional_phone', sanitize_text_field( $_POST['cif_treatment_professional_phone'] ) );
    }
	if ( ! empty( $_POST['cif_treatment_professional_email'] ) ) {
        update_post_meta( $order_id, 'cif_treatment_professional_email', sanitize_text_field( $_POST['cif_treatment_professional_email'] ) );
    }
	if ( ! empty( $_POST['cif_agree'] ) ) {
        update_post_meta( $order_id, 'cif_agree', sanitize_text_field( $_POST['cif_agree'] ) );
    }
    //General Information
    if ( ! empty( $_POST['cif_parent_first_name'] ) ) {
        update_post_meta( $order_id, 'cif_parent_first_name', sanitize_text_field( $_POST['cif_parent_first_name'] ) );
    }
	if ( ! empty( $_POST['cif_parent_middle_name'] ) ) {
        update_post_meta( $order_id, 'cif_parent_middle_name', sanitize_text_field( $_POST['cif_parent_middle_name'] ) );
    }
	if ( ! empty( $_POST['cif_parent_last_name'] ) ) {
        update_post_meta( $order_id, 'cif_parent_last_name', sanitize_text_field( $_POST['cif_parent_last_name'] ) );
    }
	if ( ! empty( $_POST['cif_parent_ssn'] ) ) {
        update_post_meta( $order_id, 'cif_parent_ssn', sanitize_text_field( $_POST['cif_parent_ssn'] ) );
    }
	if ( ! empty( $_POST['cif_age_of_subject'] ) ) {
        update_post_meta( $order_id, 'cif_age_of_subject', sanitize_text_field( $_POST['cif_age_of_subject'] ) );
    }
	//Medications
	if ( ! empty( $_POST['cif_prescribed_medications'] ) ) {
        update_post_meta( $order_id, 'cif_prescribed_medications', sanitize_text_field( $_POST['cif_prescribed_medications'] ) );
    }
	if ( ! empty( $_POST['cif_other_medications'] ) ) {
        update_post_meta( $order_id, 'cif_other_medications', sanitize_text_field( $_POST['cif_other_medications'] ) );
    }
	if ( ! empty( $_POST['cif_family_members_medications'] ) ) {
        update_post_meta( $order_id, 'cif_family_members_medications', sanitize_text_field( $_POST['cif_family_members_medications'] ) );
    }
	//History
	if ( ! empty( $_POST['cif_history'] ) ) {
        update_post_meta( $order_id, 'cif_history', sanitize_text_field( $_POST['cif_history'] ) );
    }
	//Observations
	if ( ! empty( $_POST['cif_if_changes_in_behavior'] ) ) {
        update_post_meta( $order_id, 'cif_if_changes_in_behavior', sanitize_text_field( $_POST['cif_if_changes_in_behavior'] ) );
    }
	if ( ! empty( $_POST['cif_if_observed'] ) ) {
        update_post_meta( $order_id, 'cif_if_observed', sanitize_text_field( $_POST['cif_if_observed'] ) );
    }
	if ( ! empty( $_POST['cif_changes_in_physical_appearance'] ) ) {
        update_post_meta( $order_id, 'cif_changes_in_physical_appearance', sanitize_text_field( $_POST['cif_changes_in_physical_appearance'] ) );
    }
	if ( ! empty( $_POST['cif_changes_in_speech_pattern'] ) ) {
        update_post_meta( $order_id, 'cif_changes_in_speech_pattern', sanitize_text_field( $_POST['cif_changes_in_speech_pattern'] ) );
    }
	if ( ! empty( $_POST['cif_changes_in_sleep_pattern'] ) ) {
        update_post_meta( $order_id, 'cif_changes_in_sleep_pattern', sanitize_text_field( $_POST['cif_changes_in_sleep_pattern'] ) );
    }
	if ( ! empty( $_POST['cif_possible_clues_of_drug_use'] ) ) {
        update_post_meta( $order_id, 'cif_possible_clues_of_drug_use', sanitize_text_field( $_POST['cif_possible_clues_of_drug_use'] ) );
    }
}


/**
 * Validate the checkout with Client Intake form fields
 */
add_action('woocommerce_checkout_process', 'my_custom_checkout_field_process');
function my_custom_checkout_field_process() {
    // Check if set, if its not set add an error.
	if( ! preg_match('/^[0-9]{4}$/', $_POST['cif_parent_ssn']) && !empty( $_POST['cif_parent_ssn'] ) )
		wc_add_notice( __( '<strong>SOCIAL SECURITY NUMBER</strong> should be 4 digits.' ), 'error' );
		
   
	if( !empty( $_POST['cif_age_of_subject'] ) && ( $_POST['cif_age_of_subject'] < 10 || $_POST['cif_age_of_subject'] > 25 ) )
		wc_add_notice( __( '<strong>Age of Subject</strong> should be numeric and between 10-25.' ), 'error' );
}


add_action( 'wp_enqueue_scripts', 'cif_enqueue_scripts' );
function cif_enqueue_scripts() {
    
	//wp_enqueue_media();
    wp_enqueue_script( 'cif_form_observations_info', plugin_dir_url( __FILE__ ) . 'js/radio.js','', array( 'jquery' ), '1.0.0',true );
	wp_enqueue_script( 'cif_age_of_subject_field', plugin_dir_url( __FILE__ ) . 'js/numeric.js','', array( 'jquery' ), '1.0.0',true );
 
}

/*Add client identification number*/
add_action('woocommerce_thankyou','client_identification_key');
function client_identification_key($order_id){
		
	global $woocommerce; 
	$order = new WC_Order( $order_id );
	$items = $order->get_items();
	foreach ($items as $item) {
		$product_id = $item['product_id'];
		$is_virtual = get_post_meta( $product_id, '_virtual', true );
	  }
	//  Do not show CIF fileds for virtual product.
	if ($is_virtual != 'yes'){
	$firstname = get_post_meta($order_id, 'cif_parent_first_name', true);
	$lastname =  get_post_meta($order_id, 'cif_parent_last_name', true);
	$ssn =  get_post_meta($order_id, 'cif_parent_ssn', true);
	$cin_user_key = strtoupper(substr($firstname, 0, 2));
	$cin_user_key .= strtoupper(substr($lastname, 0,1));
	$cin_user_key .= $ssn;
	
	$order_number = $order->get_order_number();
	$user_id = get_current_user_id();
	// Save cif_identification in user meta for future orders
	update_user_meta( $user_id, 'cif_identification', $cin_user_key );
	
	// Build unique Order Indentification number
	$order_key = $user_id.$cin_user_key.$order_number;
	update_post_meta( $order_id, 'cif_identification_order', $order_key );
	} else {
		$user_id = get_current_user_id();
		$cin = get_user_meta($user_id, 'cif_identification', true);
		$order_number = $order->get_order_number();
		$order_key = $user_id.$cin.$order_number;
		update_post_meta( $order_id, 'cif_identification_order', $order_key );
	}
	
}


/*Display Client Identification Number*/
add_action( 'woocommerce_order_details_after_customer_details', 'client_identification');
function client_identification($order){
	$client_key = get_post_meta($order->id, 'cif_identification_order', true);
	?>
	<div class="avada-customer-details cif-details-box full-width">
		<strong><?php _e( 'Client Identification Number:'); ?></strong> <?php echo $client_key ?>
	</div>
	<?php
}

function if_virtual_product_order($order_post_id){
	global $woocommerce; 
	$order = new WC_Order( $order_post_id );
	$items = $order->get_items();
	foreach ($items as $item) {
		$product_id = $item['product_id'];
		$is_virtual = get_post_meta( $product_id, '_virtual', true );
	  }
	//  Do not show CIF fileds for virtual product.
	if ($is_virtual != 'yes'){
		return true;
	}else
		return false;
	}

/**
 * Display Client Intake form fields values on the order edit page
 */
add_action( 'woocommerce_order_details_after_customer_details', 'cif_symptoms');

function cif_symptoms($order){
	
	global $woocommerce; 
	$order_post_id = ( $order->id );
	
	//  Do not show CIF fileds for virtual product.
	if ( if_virtual_product_order( $order_post_id ) ) {
	?>
    <div class="avada-customer-details cif-details-box full-width">
        <table class="shop_table_responsive">

    <tr><th colspan="2"><h3>Treatment Professional Info</h3></th></tr>
	        <tr>
                <th><?php _e( 'Where would you want the test kit to be mailed to you?:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($order->id, 'cif_additional', true); ?></td>
            </tr>
			<tr>
                <th><?php _e( 'Professionals Phone:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($order->id, 'cif_treatment_professional_phone', true); ?></td>
            </tr>
			
			<tr>
                <th><?php _e( 'Professionals Email:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($order->id, 'cif_treatment_professional_email', true); ?></td>
            </tr>
            
            <tr>
                <th><?php _e( 'Permission to notify the therapist:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($order->id, 'cif_agree', true); ?></td>
            </tr>


	<tr><th colspan="2"><h3>General Information</h3></th></tr>		
            <tr>
                <th><?php _e( 'Parent First Name:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($order->id, 'cif_parent_first_name', true); ?></td>
            </tr>
    
            <tr>
                <th><?php _e( 'Parent Middle Name:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($order->id, 'cif_parent_middle_name', true); ?></td>
            </tr>
    
            <tr>
                <th><?php _e( 'Parent Last Name:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($order->id, 'cif_parent_last_name', true); ?></td>
            </tr>
        
            <tr>
                <th><?php _e( 'Last 4 digits of Parent Social Security Number:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($order->id, 'cif_parent_ssn', true); ?></td>
            </tr>
            
            <tr>
                <th><?php _e( 'Age of Subject:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($order->id, 'cif_age_of_subject', true); ?></td>
            </tr>
    <tr><th colspan="2"><h3>Medications</h3></th></tr>		
            <tr>
                <th><?php _e( 'Known Prescribed Medications:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($order->id, 'cif_prescribed_medications', true); ?></td>
            </tr>
            
            <tr>
                <th><?php _e( 'Over the Counter and/or Herbal Medications:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($order->id, 'cif_other_medications', true); ?></td>
            </tr>
            
            <tr>
                <th><?php _e( 'Family Member&#39;s Medications in House:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($order->id, 'cif_family_members_medications', true); ?></td>
            </tr>
    <tr><th colspan="2"><h3>History</h3></th></tr>		
            <tr>
                <th><?php _e( 'History of drug and/or alcohol abuse:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($order->id, 'cif_history', true); ?></td>
            </tr>
    <tr><th colspan="2"><h3>Observations</h3></th></tr>		
            <tr>
                <th><?php _e( 'Changes in behavior:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($order->id, 'cif_if_changes_in_behavior', true); ?></td>
            </tr>
            
            <tr>
                <th><?php _e( 'If observed, how often and when:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($order->id, 'cif_if_observed', true); ?></td>
            </tr>
            
            <tr>
                <th><?php _e( 'Changes in physical appearance:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($order->id, 'cif_changes_in_physical_appearance', true); ?></td>
            </tr>
            
            <tr>
                <th><?php _e( 'Changes in speech pattern:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($order->id, 'cif_changes_in_speech_pattern', true); ?></td>
            </tr>
            
            <tr>
                <th><?php _e( 'Changes in sleep pattern:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($order->id, 'cif_changes_in_sleep_pattern', true); ?></td>
            </tr>
            
            <tr>
                <th><?php _e( 'Possible clues of drug use:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($order->id, 'cif_possible_clues_of_drug_use', true); ?></td>
            </tr>
	<tr><th colspan="2"><h3>FedEx Pick-up or Drop-off</h3></th></tr>	
			<tr>
                <th><?php _e( 'Sample Pick-up Location:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($order->id, 'fedex_pickup_info_radio_fields', true); ?></td>
            </tr>
			<tr>
                <th><?php _e( 'Address 1:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($order->id, 'fedex_pickup_info_address_one', true); ?></td>
            </tr>
			<tr>
                <th><?php _e( 'Address 2:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($order->id, 'fedex_pickup_info_address_two', true); ?></td>
            </tr>
			<tr>
                <th><?php _e( 'Town/City:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($order->id, 'fedex_pickup_info_city', true); ?></td>
            </tr>
			<tr>
                <th><?php _e( 'State:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($order->id, 'fedex_pickup_info_state', true); ?></td>
            </tr>
			<tr>
                <th><?php _e( 'Zip:', 'woocommerce' ); ?></th>
                <td><?php echo get_post_meta($order->id, 'fedex_pickup_info_zip', true); ?></td>
            </tr>
			
    </table>
    </div>
	<?php 
	}
	
}



/*Display Client Identification Number in admin order*/
add_action( 'woocommerce_admin_order_data_after_billing_address', 'cif_form_checkout_field_display_admin_order_meta', 10, 1 );

function cif_form_checkout_field_display_admin_order_meta($order){
    echo '<p><strong>'.__('Client Identification Number:').'</strong> ' . get_post_meta( $order->id, 'cif_identification_order', true ) . '</p>';
} 



// Add meta box on admin Edit order page

add_action( 'add_meta_boxes', 'client_intake_form_meta_box' );
function client_intake_form_meta_box(){
	add_meta_box(
		'woocommerce-client-intake-form',
		__( 'Client Intake while order' ),
		'client_intake_form_info',
		'shop_order',
		'normal',
		'default'
	);
}

// Add form values in admin meta box
function client_intake_form_info($post){
	$order_post_id = $post->ID;
	
	if ( if_virtual_product_order($order_post_id ) ) {
	wp_nonce_field( 'save_general_shipping', 'general_shipping_nonce' );
	echo '<div class="admin-data">';
		echo '<h3>Treatment Professional</h3>';
			echo '<p><strong>'.__('Where would you want the test kit to be mailed to you?').':</strong> ' . get_post_meta($post->ID, 'cif_additional', true).'</p>';
			echo '<p><strong>'.__('Professionals Phone').':</strong> ' . get_post_meta($post->ID, 'cif_treatment_professional_phone', true).'</p>';
			echo '<p><strong>'.__('Professionals Email').':</strong> ' . get_post_meta($post->ID, 'cif_treatment_professional_email', true).'</p>';
			echo '<p><strong>'.__('Permission to notify the Therapist').':</strong> ' . get_post_meta($post->ID, 'cif_agree', true).'</p>';
		
		echo '<h3>General Information</h3>'; 
			echo '<p><strong>'.__('Parent First Name').':</strong> ' . get_post_meta($post->ID, 'cif_parent_first_name', true).'</p>';
			echo '<p><strong>'.__('Parent Middle Name').':</strong> ' . get_post_meta($post->ID, 'cif_parent_middle_name', true).'</p>';
			echo '<p><strong>'.__('Parent Last Name').':</strong> ' . get_post_meta($post->ID, 'cif_parent_last_name', true).'</p>';
			echo '<p><strong>'.__('Parent Social Security Number').':</strong> ' . get_post_meta($post->ID, 'cif_parent_ssn', true).'</p>';
			echo '<p><strong>'.__('Age of Subject').':</strong> ' . get_post_meta($post->ID, 'cif_age_of_subject', true).'</p>';
				
		echo '<h3>Medications</h3>';
			echo '<p><strong>'.__('Prescribed Medications').':</strong> ' . get_post_meta($post->ID, 'cif_prescribed_medications', true).'</p>';
			echo '<p><strong>'.__('Over the Counter and/or Herbal Medications').':</strong> ' . get_post_meta($post->ID, 'cif_other_medications', true).'</p>';
			echo '<p><strong>'.__('Family Members Medications in House ').':</strong> ' . get_post_meta($post->ID, 'cif_family_members_medications', true).'</p>';
		
		echo '<h3>History</h3>'; 
			echo '<p><strong>'.__('History of drug and/or alcohol abuse').':</strong> ' . get_post_meta($post->ID, 'cif_history', true).'</p>';
		
		echo '<h3>Observations</h3>'; 
			echo '<p><strong>'.__('Changes in behavior').':</strong> ' . get_post_meta($post->ID, 'cif_if_changes_in_behavior', true).'</p>';
			echo '<p><strong>'.__('If observed, how often and when').':</strong> ' . get_post_meta($post->ID, 'cif_if_observed', true).'</p>';
			echo '<p><strong>'.__('Changes in physical appearance').':</strong> ' . get_post_meta($post->ID, 'cif_changes_in_physical_appearance', true).'</p>';
			echo '<p><strong>'.__('Changes in speech pattern').':</strong> ' . get_post_meta($post->ID, 'cif_changes_in_speech_pattern', true).'</p>';
			echo '<p><strong>'.__('Changes in sleep pattern').':</strong> ' . get_post_meta($post->ID, 'cif_changes_in_sleep_pattern', true).'</p>';
			echo '<p><strong>'.__('Possible clues of drug use').':</strong> ' . get_post_meta($post->ID, 'cif_possible_clues_of_drug_use', true).'</p>';
		
		echo '<h3>FedEx Pick-up or Drop-off</h3>'; 
			echo '<p><strong>'.__('Sample Pick-up Location').':</strong> ' . get_post_meta($post->ID, 'fedex_pickup_info_radio_fields', true).'</p>';
			echo '<p><strong>'.__('Address 1').':</strong> ' . get_post_meta($post->ID, 'fedex_pickup_info_address_one', true).'</p>';
			echo '<p><strong>'.__('Address 2').':</strong> ' . get_post_meta($post->ID, 'fedex_pickup_info_address_two', true).'</p>';
			echo '<p><strong>'.__('Town/City').':</strong> ' . get_post_meta($post->ID, 'fedex_pickup_info_city', true).'</p>';
			echo '<p><strong>'.__('State').':</strong> ' . get_post_meta($post->ID, 'fedex_pickup_info_state', true).'</p>';
			echo '<p><strong>'.__('Zip').':</strong> ' . get_post_meta($post->ID, 'fedex_pickup_info_zip', true).'</p>';
	echo '</div>';
	}
}