/*jQuery( document ).ready(function() {
   // hide element initially
  jQuery('#cif_if_observed_field').hide();
  jQuery('#cif_if_changes_in_behavior_field').hide();
  
  
});*/
jQuery(document).on('click','#cif_if_observed_extra_field input[type=radio]',function(e){

	if(jQuery('#cif_if_observed_extra_n').is(':checked')){

		jQuery('#cif_if_observed_field').hide();
		jQuery('#cif_if_changes_in_behavior_field').hide();
		 //jQuery('input').prop('required',true);
	}else{
		
		jQuery('#cif_if_observed_field').show();
		jQuery('#cif_if_changes_in_behavior_field').show();

		
		 //jQuery('input').prop('required',false);

	}

   
   
});