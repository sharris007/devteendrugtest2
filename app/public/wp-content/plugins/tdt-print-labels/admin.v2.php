<?php
if ( ! class_exists( 'TDT_Shipping_Method_Print_Label' ) ) {
 	class TDT_Shipping_Method_Print_Label {
		
		/**
		 * Constructor for your shipping print label class
		 *
		 * @access public
		 * @return void
		 */
					 
		public function __construct(){
			
			$this->settings = get_option('woocommerce_tdt_settings');
			
			$this->freight_shipper_person_name 	= $this->settings['lab_person_name'];
			$this->freight_shipper_company_name = $this->settings['lab_company_name'];
			$this->freight_shipper_phone_number	= $this->settings['lab_phone_number'];
			$this->frt_shipper_street			= $this->settings['frt_lab_street'];
			$this->freight_shipper_street_2		= $this->settings['lab_street_2'];
			$this->freight_shipper_city			= $this->settings['freight_lab_city'];
			$this->freight_shipper_state		= $this->settings['freight_lab_state'];
			$this->origin						= $this->settings['lab_postcode'];
			$this->origin_country				= 'US';
			
			//get data from fedex
			$this->api_key         	= $this->get_option( 'api_key' );
			$this->api_pass        	= $this->get_option( 'api_pass' );
			$this->account_number  	= $this->get_option( 'account_number' );
			$this->meter_number    	= $this->get_option( 'meter_number' );
			$this->output_format   	= $this->get_option( 'output_format' );
			$this->image_type		= $this->get_option( 'image_type' );
			
			//get data from woocommerce settings
			if($this->get_option( 'dimension_weight_unit' ) == 'LBS_IN'){
				$this->dimension_unit	=	'in';
				$this->weight_unit		=	'lbs';
				$this->labelapi_dimension_unit	=	'IN';
				$this->labelapi_weight_unit 	=	'LB';
			 }else{
				$this->dimension_unit	=	'cm';
				$this->weight_unit		=	'kg';
				$this->labelapi_dimension_unit	=	'CM';
				$this->labelapi_weight_unit 	=	'KG';
			 }	
			 
			 add_action( 'add_meta_boxes', [ $this, 'tdt_add_meta_box' ], 10, 2 );			 
			 add_action( 'admin_notices', [ $this, 'tdt_error_message' ] );	
			 
			 if( isset( $_GET['tdt_create_shipment'] ))
			 	add_action( 'admin_init', [ $this, 'tdt_create_shipment' ] );
				
			 if( isset( $_GET['tdt_print_label'] ))
			 	add_action( 'admin_init', [ $this, 'tdt_print_label' ] );
			
			 if( isset( $_GET['tdt_void_label'] ))
			 	add_action( 'admin_init', [ $this, 'tdt_void_shipment' ] );
				 
		}
		
		/**
		 * Get fedex shipping setting 
		 *
		 * @param key
		 * @access public
		 * @return settings key value
		 */
		public function get_option( $key, $empty_value = null ){
			$options = get_option("woocommerce_wf_fedex_woocommerce_shipping_settings");
			return $options[ $key ];
		}
		
		/**
		 * Add meta box to woocommerce order page
		 *
		 * @param post type and post
		 * @access public
		 * @return void
		 */
		public function tdt_add_meta_box( $post_type, $post ){
			add_meta_box( 'tdt-print-label', __( 'TDT Print Label for Shipment to Lab' ), [ $this, 'render_tdt_meta_box' ], 'shop_order', 'side', 'default' );	
		}
		
		/**
		 * Render metabox html 
		 *
		 * @param post
		 * @access public
		 * @return html
		 */
		public function render_tdt_meta_box( $post ){
			$shipping_id = get_post_meta( $post->ID, 'tdt_tracking_id', true );
			if( !empty( $shipping_id )){
				echo "<p><strong>Tracking ID # ".$shipping_id."</strong></p>";
				$url = admin_url('/post.php?post='.$post->ID.'&action=edit&tdt_print_label='.$post->ID);
				echo '<p><a class="button button-primary" href="'.$url.'">Generate Label for Shipment to Lab</a></p>';
				$void_data = base64_encode( join( '|', array( $post->ID, $shipping_id )));
				$void_url = admin_url('/post.php?post='.$post->ID.'&action=edit&tdt_void_label='.$void_data);
				echo '<p><a class="button" href="'.$void_url.'">Void Shipment</a></p>';
			}else{
				$url = admin_url('/post.php?post='.$post->ID.'&action=edit&tdt_create_shipment='.$post->ID);
				echo '<a class="button" href="'.$url.'">Create Shipment</a>';
			}
		}
		
		public function tdt_create_shipment(){
			$orderid = $_GET['tdt_create_shipment'];
			$order = new WC_Order( $orderid );
			if (!$order) 
				return;
			
			$package = $this->get_package_from_order( $order );
			$response = $this->get_fedex_response( $package );
					
			if( isset($response['success']) ){
				$shipping_id = $response['success']->CompletedShipmentDetail->CompletedPackageDetails->TrackingIds->TrackingNumber;
				$tracking_data = $response['success']->CompletedShipmentDetail->CompletedPackageDetails->TrackingIds;
				$label = $response['success']->CompletedShipmentDetail->CompletedPackageDetails->Label->Parts->Image;
				update_post_meta( $orderid, 'tdt_tracking_id', $shipping_id );
				update_post_meta( $orderid, 'tdt_tracking_complete_data', $tracking_data );
				update_post_meta( $orderid, 'tdt_print_label', base64_encode( $label ) );
				update_post_meta( $orderid, 'tdt_image_type', strtoupper($this->image_type) );
				//delete error meta key if exists
				delete_post_meta($orderid, 'tdt_printing_error');		
			}else{
				update_post_meta( $orderid, 'tdt_printing_error', $response['error'] );
			}
			
			wp_redirect(admin_url('/post.php?post='.$_GET['tdt_create_shipment'].'&action=edit'));
			exit;
		}
		
		/**
		 * Prints the label
		 *
		 * @access public
		 * @return void
		 */
		public function tdt_print_label(){
			
			if (isset( $_REQUEST[ 'tdt_print_label' ] )){
				$orderid = $_REQUEST[ 'tdt_print_label' ];
				
				$shipping_id = get_post_meta( $orderid, 'tdt_tracking_id', true );
				$label = get_post_meta( $orderid, 'tdt_print_label', true );
				$image_type = get_post_meta( $orderid, 'tdt_image_type', true );
						
				$label = base64_decode( $label );	
				header('Content-Type: application/'.$image_type);
				header('Content-disposition: attachment; filename="ShipmentArtifact-' . $shipping_id . '.'.$image_type.'"');
				print($label);		
				exit;
			}
			
		}
		
		public function tdt_void_shipment(){
			
			$void_params = explode('|', base64_decode($_GET['tdt_void_label']));
			
			if(empty($void_params) || !is_array($void_params) || count($void_params) != 2)
				return;
			
			$order_id = $void_params[0]; 
			$shipment_id =  $void_params[1];
			$tracking_data = get_post_meta( $order_id, 'tdt_tracking_complete_data', true );
			
			$request['WebAuthenticationDetail'] = array(
				'UserCredential' => array(
					'Key'      => $this->api_key,
					'Password' => $this->api_pass
				)
			);
			$request['ClientDetail'] = array(
				'AccountNumber' => $this->account_number,
				'MeterNumber'   => $this->meter_number
			);
			$request['TransactionDetail'] = array(
				'CustomerTransactionId'     => '*** Express Domestic Shipping Request using PHP ***'
			);
			$request['Version'] = array(
				'ServiceId'              => 'ship',
				'Major'                  => '19',
				'Intermediate'           => '0',
				'Minor'                  => '0'
			);	
			
			$request['ShipTimestamp'] = date('c');
			$request['TrackingId'] = $tracking_data;
			$request['DeletionControl'] = 'DELETE_ONE_PACKAGE';
			
			$client = $this->tdt_create_soap_client( plugin_dir_path( dirname(__FILE__) ) . 'tdt-print-labels/wsdl/ShipService_v19.wsdl' );
			
			try {
				
				$response = $client->deleteShipment($request);  // FedEx web service invocation
				if ($response->HighestSeverity != 'FAILURE' && $response->HighestSeverity != 'ERROR'){ 
					
					//add_post_meta($order_id, 'tdt_shipment_void', $shipment_id, false);
					delete_post_meta( $order_id, 'tdt_tracking_id' );
					delete_post_meta( $order_id, 'tdt_print_label' );
					delete_post_meta( $order_id, 'tdt_image_type' );
					delete_post_meta( $order_id, 'tdt_tracking_complete_data' );
					//delete error meta key if exists
					delete_post_meta($order_id, 'tdt_printing_error');	
					
				}else{	
					$output['error'] = "<p>";
					$output['error'] .= "TDT Void Shipping Error :";
					if( is_array($response->Notifications) ){
						foreach( $response->Notifications as $error ){
							$output['error'] .= "Severity: ".$error->Severity."<br />";
							$output['error'] .= "Source: ".$error->Source."<br />";
							$output['error'] .= "Code: ".$error->Code."<br />";
							$output['error'] .= "Message: ".$error->Message."<br />";
						}
					}else{
						$output['error'] .= "Severity: ".$response->Notifications->Severity."<br />";
						$output['error'] .= "Source: ".$response->Notifications->Source."<br />";
						$output['error'] .= "Code: ".$response->Notifications->Code."<br />";
						$output['error'] .= "Message: ".$response->Notifications->Message."<br />";
					}
					$output['error'] .= "</p>";
					update_post_meta( $orderid, 'tdt_printing_error', $output['error'] );
				}
				
			}catch( Exception $ex ){
				//$output['error'] = $ex;	
				$output['error'] = "<p> Fault Code: ".$ex->faultcode."<br />";	
				$output['error'] .= "Fault String: ".$ex->faultstring."</p>";	
				update_post_meta( $orderid, 'tdt_printing_error', $output['error'] );		
			}
			wp_redirect(admin_url('/post.php?post='.$order_id.'&action=edit'));
		  	exit;	
		}
		
		public function tdt_error_message(){
			$screen = get_current_screen();
			if( 'shop_order' == $screen->post_type && 'post' == $screen->base ){
				global $post;
				$error = get_post_meta( $post->ID, 'tdt_printing_error', true );
				if( !empty( $error )){
				?>
				<div class="notice notice-error is-dismissible">
				   <?php echo $error; ?>
				</div>
				<?php
				}
			}
		}
		/**
		 * Generate package for order
		 *
		 * @params $order 
		 * @access private
		 * @return void
		 */
		private function get_package_from_order( $order ){
			$order_id = $order->get_id();
			
			$orderItems = $order->get_items();
			foreach($orderItems as $orderItem){
				$product_data   = wc_get_product( $orderItem['variation_id'] ? $orderItem['variation_id'] : $orderItem['product_id'] );
				$items[] = array('data' => $product_data , 'quantity' => $orderItem['qty']);
			}
			$package['contents'] = $items;
			$package['destination']['country'] = $order->get_shipping_country();
			$package['destination']['first_name'] = $order->get_shipping_first_name();
			$package['destination']['last_name'] = $order->get_shipping_last_name();
			$package['destination']['company'] = $order->get_shipping_company();
			$package['destination']['phone'] = $order->get_billing_phone();
			$package['destination']['address_1'] = get_post_meta( $order_id, 'fedex_pickup_info_address_one', true ); 
			$package['destination']['address_2'] = get_post_meta( $order_id, 'fedex_pickup_info_address_two', true ); 
			$package['destination']['city'] = get_post_meta( $order_id, 'fedex_pickup_info_city', true ); 
			$package['destination']['state'] = get_post_meta( $order_id, 'fedex_pickup_info_state', true ); 
			$package['destination']['postcode'] = get_post_meta( $order_id, 'fedex_pickup_info_zip', true );
			
			return $package;
		}
		
		private function get_fedex_response( $package ){
			
			$client = $this->tdt_create_soap_client( plugin_dir_path( dirname(__FILE__) ) . 'tdt-print-labels/wsdl/ShipService_v19.wsdl' );
			$request['WebAuthenticationDetail'] = array(
				'ParentCredential' => array(
					'Key' => 'XXX', 
					'Password' => 'XXX'
				),
				'UserCredential' => array(
					'Key' => $this->api_key, 
					'Password' => $this->api_pass
				)
			);
			
			$request['ClientDetail'] = array(
				'AccountNumber' => $this->account_number, 
				'MeterNumber' =>$this->meter_number
			);
			$request['TransactionDetail'] = array('CustomerTransactionId' => '*** Express Domestic Shipping Request using PHP ***');
			$request['Version'] = array(
				'ServiceId' => 'ship', 
				'Major' => '19', 
				'Intermediate' => '0', 
				'Minor' => '0'
			);
			$request['RequestedShipment'] = array(
				'ShipTimestamp' => date('c'),
				'DropoffType' => 'REGULAR_PICKUP', // valid values REGULAR_PICKUP, REQUEST_COURIER, DROP_BOX, BUSINESS_SERVICE_CENTER and STATION
				'ServiceType' => 'PRIORITY_OVERNIGHT', // valid values STANDARD_OVERNIGHT, PRIORITY_OVERNIGHT, FEDEX_GROUND, ...
				'PackagingType' => 'YOUR_PACKAGING', // valid values FEDEX_BOX, FEDEX_PAK, FEDEX_TUBE, YOUR_PACKAGING, ...
				'TotalWeight' => array(
					'Value' => 50.0, 
					'Units' => $this->labelapi_weight_unit // valid values LB and KG
				), 
				'Shipper' => $this->toAddress( $package ),
				'Recipient' => $this->fromAddress(),
				'ShippingChargesPayment' => $this->addShippingChargesPayment(),
				'SpecialServicesRequested' => array(), //$this->addSpecialServices(),
				'LabelSpecification' => $this->addLabelSpecification(), 
				'PackageCount' => 1,
				'RequestedPackageLineItems' => array(
					'0' => $this->addPackageLineItem1()
				)
			);
			
			try {
				
				$response = $client->processShipment($request);  // FedEx web service invocation
				
				if ($response->HighestSeverity != 'FAILURE' && $response->HighestSeverity != 'ERROR'){ 
					
					 $output['success'] = $response;
					
				}else{	
					$output['error'] = "<p>";
					$output['error'] .= "TDT Generate Shipping Labale Error :";
					if( is_array($response->Notifications) ){
						foreach( $response->Notifications as $error ){
							$output['error'] .= "Severity: ".$error->Severity."<br />";
							$output['error'] .= "Source: ".$error->Source."<br />";
							$output['error'] .= "Code: ".$error->Code."<br />";
							$output['error'] .= "Message: ".$error->Message."<br />";
						}
					}else{
						$output['error'] .= "Severity: ".$response->Notifications->Severity."<br />";
						$output['error'] .= "Source: ".$response->Notifications->Source."<br />";
						$output['error'] .= "Code: ".$response->Notifications->Code."<br />";
						$output['error'] .= "Message: ".$response->Notifications->Message."<br />";
					}
					$output['error'] .= "</p>";
				}
				
			}catch( Exception $ex ){
				//$output['error'] = $ex;	
				$output['error'] = "<p> Fault Code: ".$ex->faultcode."<br />";	
				$output['error'] .= "Fault String: ".$ex->faultstring."</p>";			
			}
			return $output;
		}
		
		private function toAddress( $package ){
			$shipper = array(
				'Contact' => array(
					'PersonName' => $package['destination']['first_name'] . ' ' . $package['destination']['last_name'],
					'CompanyName' => $package['destination']['company'],
					'PhoneNumber' => $package['destination']['phone']
				),
				'Address' => array(
					'StreetLines' => array( $package['destination']['address_1'], $package['destination']['address_2']),
					'City' => strtoupper( $package['destination']['city'] ),
					'StateOrProvinceCode' => strlen( $package['destination']['state'] ) == 2 ? strtoupper( $package['destination']['state'] ) : '',
					'PostalCode' => str_replace( ' ', '', strtoupper( $package['destination']['postcode'] ) ),
					'CountryCode' => $package['destination']['country']
				)
			);
			return $shipper;
		}
		
		private function fromAddress(){
			$recipient = array(
				'Contact' => array(
					'PersonName' => $this->freight_shipper_person_name,
					'CompanyName' => $this->freight_shipper_company_name,
					'PhoneNumber' => $this->freight_shipper_phone_number
				),
				'Address' => array(
					'StreetLines' => array( strtoupper( $this->frt_shipper_street ), strtoupper( $this->freight_shipper_street_2 ) ),
					'City' => strtoupper( $this->freight_shipper_city ),
					'StateOrProvinceCode' => strtoupper( $this->freight_shipper_state ),
					'PostalCode' => strtoupper( $this->origin ),
					'CountryCode' => strtoupper( $this->origin_country ),
					'Residential' => true
				)
			);
			return $recipient;	                                    
		}
		
		private function addShippingChargesPayment(){
			$shippingChargesPayment = array('PaymentType' => 'SENDER',
				'Payor' => array(
				'ResponsibleParty' => array(
					'AccountNumber' => $this->account_number,
					'Contact' => null,
					'Address' => array(
						'CountryCode' => WC()->countries->get_base_country() )
					)
				)
			);
			return $shippingChargesPayment;
		}
		
		private function addLabelSpecification(){
			$labelSpecification = array(
				'LabelFormatType' => 'COMMON2D', // valid values COMMON2D, LABEL_DATA_ONLY
				'ImageType' => strtoupper($this->image_type),  // valid values DPL, EPL2, PDF, ZPLII and PNG
				'LabelStockType' => $this->output_format
			);
			return $labelSpecification;
		}
		
		private function addSpecialServices(){
			$specialServices = array(
				'SpecialServiceTypes' => array('COD'),
				'CodDetail' => array(
					'CodCollectionAmount' => array(
						'Currency' => 'USD', 
						'Amount' => 150
					),
					'CollectionType' => 'ANY' // ANY, GUARANTEED_FUNDS
				)
			);
			//$specialServices = array();
			return $specialServices; 
		}
		
		private function addPackageLineItem1(){
			$packageLineItem = array(
				'SequenceNumber'=>1,
				'GroupPackageCount'=>1,
				'Weight' => array(
					'Value' => 1.0,
					'Units' => $this->labelapi_weight_unit
				),
				'Dimensions' => array(
					'Length' => 12,
					'Width' => 6,
					'Height' => 6,
					'Units' => $this->labelapi_dimension_unit
				)
			);
			return $packageLineItem;
		}

		private function tdt_create_soap_client( $wsdl ){
			$soapclient = new SoapClient( $wsdl, 
				array(
					'trace' =>	1,
   					'cache_wsdl' => 0

				)
			);
			return $soapclient;
		}	
		
	}
	new TDT_Shipping_Method_Print_Label;	
}