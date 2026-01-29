<?php
 
/**
 * Plugin Name: TDT Custom Print Labels
 * Plugin URI: http://teendrugtest.net
 * Description: Custom print labels
 * Version: 1.0.0
 * Author: Shravan Sharma
 * Author URI: shravanjbp@gmail.com
 * License: GPL-3.0+
 * License URI: http://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain: tdt
 */
 
if ( ! defined( 'WPINC' ) ) {
    die; 
}
 
/*
 * Check if WooCommerce is active
 */
if ( in_array( 'woocommerce/woocommerce.php', apply_filters( 'active_plugins', get_option( 'active_plugins' ) ) ) 
		&& in_array( 'fedex-woocommerce-shipping/fedex-woocommerce-shipping.php', apply_filters( 'active_plugins', get_option( 'active_plugins' ) ) )
	) {
		
		 include dirname(__FILE__)."/admin.php";
		 function tdt_shipping_method() {
			 
        	if ( ! class_exists( 'TDT_Shipping_Method' ) ) {
            	class TDT_Shipping_Method extends WC_Shipping_Method {
					
					/**
					 * Constructor for your shipping class
					 *
					 * @access public
					 * @return void
					 */
				 
					public function __construct() {
			
						$this->id                 = 'tdt'; 
						$this->method_title       = __( 'TDT Shipping', 'tdt' );  
						$this->method_description = __( 'Custom Shipping Method for TDT', 'tdt' ); 
	 
						$this->init();
						$this->title = isset( $this->settings['title'] ) ? $this->settings['title'] : __( 'Custom Shipping', 'tdt' );
					}
					
					 /**
					 * Init your settings
					 *
					 * @access public
					 * @return void
					 */
					function init() {
						
						$this->init_form_fields(); 
                    	$this->init_settings(); 
                    	
						// Save settings in admin if you have any defined
                    	add_action( 'woocommerce_update_options_shipping_' . $this->id, array( $this, 'process_admin_options' ) );
					}
					
					/**
                 * Define settings field for this shipping
                 * @return void 
                 */
                function init_form_fields() {
					
					$this->form_fields = array(
						'title' => array(
							'title' 		=> __( 'Title', 'tdt' ),
							'type' 			=> 'text',
							'description' 	=> __( 'Title to be display on checkout page.', 'tdt' ),
							'default' 		=> __( 'Custom Shipping', 'tdt' ),
							'desc_tip'		=>true
						),
						
						'address' => array(
							'title' 		=> __( 'Lab Address', 'tdt' ),
							'type' 			=> 'title',
							'description' 	=> __( 'Enter the lab address', 'tdt' )
						),
						
						'lab_postcode' => array(
							'title'       	=> __( 'Lab Postcode', 'tdt' ),
							'type'        	=> 'text',
							'desc_tip'    	=> true,
							'description'	=> __( 'Enter postcode for the <strong>Lab</strong>.', 'tdt' ),
							'default'     	=> ''
						),
						'lab_person_name' => array(
								'title'       	=> __( 'Lab Person Name', 'wf-shipping-fedex' ),
								'type'        	=> 'text',
								'default'     	=> '',
								'desc_tip'    	=> true,
								'description'	=> 'Required for label Printing'			
						),	
						'lab_company_name' => array(
								'title'       => __( 'Lab Company Name', 'wf-shipping-fedex' ),
								'type'        => 'text',
								'default'     => ''	,
								'desc_tip'    => true,
								'description' => 'Required for label Printing'
						),	
						'lab_phone_number' => array(
								'title'         => __( 'Lab Phone Number', 'wf-shipping-fedex' ),
								'type'          => 'text',
								'default'       => ''	,
								'desc_tip'    	=> true,
								'description'	=> 'Required for label Printing'
						),
						'lab_email'	=> array(
								'title'         => __( 'Lab Email', 'wf-shipping-fedex' ),
								'type'          => 'text',
								'default'       => ''	,
								'desc_tip'    	=> true,
								'description'	=> 'Required for sending email notification'
						),
					
						//freight_shipper_street
						'frt_lab_street' => array(
							'title'         => __( 'Lab Street Address', 'wf-shipping-fedex' ),
							'type'          => 'text',
							'default'       => '',
							'desc_tip'    	=> true,
							'description' 	=> 'Required for label Printing. And should be filled if LTL Freight is enabled.'
						),
						'lab_street_2' => array(
							'title'         => __( 'Lab Street Address 2', 'wf-shipping-fedex' ),
							'type'          => 'text',
							'default'       => '',
							'desc_tip'    	=> true,
							'description'	=> 'Required for label Printing. And should be filled if LTL Freight is enabled.'
						),
						'freight_lab_city' => array(
							'title'         => __( 'Lab City', 'wf-shipping-fedex' ),
							'type'          => 'text',
							'default'       => '',
							'desc_tip'    	=> true,
							'description'	=> 'Required for label Printing. And should be filled if LTL Freight is enabled.'
						),
						'freight_lab_state' => array(
							'title'         => __( 'Lab State Code', 'wf-shipping-fedex' ),
							'type'          => 'text',
							'default'       => '',
							'desc_tip'    	=> true,
							'description'	=> 'Required for label Printing. And should be filled if LTL Freight is enabled.'
						));
 
                	}
				
				}
			}
			
		}
		//add this form to generate settings page
		add_action( 'woocommerce_shipping_init', 'tdt_shipping_method' );
		
		function add_tdt_shipping_method( $methods ) {
			$methods[] = 'TDT_Shipping_Method';
			return $methods;
		}
		add_filter( 'woocommerce_shipping_methods', 'add_tdt_shipping_method' );
	}