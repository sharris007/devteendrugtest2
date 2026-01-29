jQuery( document ).ready(function() {
   // hide element initially
      //jQuery('#cif_if_observed_field').hide();
      //jQuery('#cif_if_changes_in_behavior_field').hide();
      //jQuery( '#cif_if_changes_in_behavior' ).val('N/A');
      //jQuery( '#cif_if_observed' ).val('N/A');
	  jQuery('#cif_additional_fedex_instructions_field').hide();
   
});
jQuery(document).on('click','#cif_if_observed_extra_field input[type=radio]',function(e){
	
	if(jQuery('#cif_if_observed_extra_n').is(':checked')){

		jQuery('#cif_if_observed_field').hide();
		jQuery('#cif_if_changes_in_behavior_field').hide();
		jQuery( '#cif_if_changes_in_behavior' ).val('N/A');
		jQuery( '#cif_if_observed' ).val('N/A');
	}else{
		jQuery( '#cif_if_changes_in_behavior' ).val('');
		jQuery( '#cif_if_observed' ).val('');
		jQuery('#cif_if_observed_field').show();
		jQuery('#cif_if_changes_in_behavior_field').show();

		
		 //jQuery('input').prop('required',false);

	}

   
   
});

jQuery("#cif_additional").change(function(){
		var $selected_option_value =jQuery("#cif_additional option:selected").val();
		//console.log($selected_option_value);
		if($selected_option_value == 'HoldatFedExLocation'){
				jQuery('#cif_additional_fedex_instructions_field').show();
			}
		else{
				jQuery('#cif_additional_fedex_instructions_field').hide();
			}
	});