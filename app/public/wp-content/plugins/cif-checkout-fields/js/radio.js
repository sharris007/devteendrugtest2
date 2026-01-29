jQuery( document ).ready(function() {
   // hide element initially
      jQuery('#cif_additional_fedex_instructions_field').hide();
   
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