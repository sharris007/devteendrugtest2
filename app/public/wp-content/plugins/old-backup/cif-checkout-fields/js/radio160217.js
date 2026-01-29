jQuery( document ).ready(function() {
   // hide element initially
      //jQuery('#cif_if_observed_field').hide();
      //jQuery('#cif_if_changes_in_behavior_field').hide();
      //jQuery( '#cif_if_changes_in_behavior' ).val('N/A');
      //jQuery( '#cif_if_observed' ).val('N/A');
   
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

/*jQuery(document).ready(function(){
  jQuery('#cif_additional').on('change', function() {
      if ( this.value == 'TreatmentProfessional')
      {
        jQuery("#cif_treatment_professional_phone_field").show();
		jQuery("#cif_treatment_professional_email_field").show();
      }
      else
      {
        jQuery("#cif_treatment_professional_phone_field").hide();
		jQuery("#cif_treatment_professional_email_field").hide();
      }
    });
});*/