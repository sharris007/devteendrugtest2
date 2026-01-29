<?php
/*
 * Handle bundled products by Woocommerce on cart and order page while calculate shipping and generate label 
 */

// Skip the bundled products while generating the packages on order page

if( !function_exists('wf_fedex_skip_bundled_product_on_generate_pacakge') )
{
	function wf_fedex_skip_bundled_product_on_generate_pacakge( $package )
	{
		foreach( $package['contents'] as $key => $pack)
		{	
			//get_type is not available in older WC versions
			$product_type = method_exists($pack['data'],'get_type') ? $pack['data']->get_type() : $pack['data']->product_type;
			if( $product_type == 'bundle' )
			{
				unset($package['contents'][$key]);
			}
		}
		return $package;
	}
}

add_filter( 'wf_customize_package_on_generate_label', 'wf_fedex_skip_bundled_product_on_generate_pacakge');

//End of skip bundled products while generating the packages


// Customize or break package if package contains bundled product on cart and checkout page
if( !function_exists('wf_fedex_break_bundled_products_to_individual_product_packages') )
{
	function wf_fedex_break_bundled_products_to_individual_product_packages( $package )
	{
		foreach($package['contents'] as $key => $product)
		{
			if( isset($product['stamp']) )	    //Set only in bundled product
			{
				foreach( $product['stamp'] as $stamps)
				{
					$pid 				= !empty($stamps['variation_id']) ? $stamps['variation_id'] : $stamps['product_id'] ;
					$quantity[ $pid ] 	= $stamps['quantity'];
				}

				$quantity[ $product['product_id'] ]	= $product['quantity'];

				//Create packages for bundled products by seperating to individual products
				foreach( $product['stamp'] as $stamp )
				{
					$pid = ! empty($stamp['variation_id']) ? $stamp['variation_id'] : $stamp['product_id'];
					$bundle_product_item = wc_get_product($pid);
					// If bundle product is already added in cart or order and then admin added some new iten in that bundle product then the new item doesn't reflect
					// in existing added bundled product in that case it will be empty.
					if( ! empty($bundle_product_item) && is_object($bundle_product_item) ) {
						$package['contents'][ $pid ] = array(
									'key'			=>	$pid,
									'product_id'	=>	$pid,
									'variation_id'	=>	isset($pid) ? $pid : 0,
									'quantity'		=>	$quantity[ $pid ] * $quantity[ $product['product_id'] ],
									'data'			=>	$bundle_product_item
						);
					}
				}
				unset( $package['contents'][$key]);
			}
		}
		return $package;
	}
}

add_filter( 'wf_customize_package_on_cart_and_checkout', 'wf_fedex_break_bundled_products_to_individual_product_packages' );

// End of customize or break package if package contains bundled product on cart and checkout page