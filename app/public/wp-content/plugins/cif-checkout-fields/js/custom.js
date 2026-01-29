jQuery(document).ready(function () {
	
	if (jQuery.isFunction(jQuery.fn.select2)) {
			jQuery('.custom-state select').select2();
	}
	
	jQuery("#cif_age_of_subject").focus();
	jQuery("#cif_sub_first_name").after('<span id="sub_first_name_errmsg"></span>');
	jQuery("#cif_sub_last_name").after('<span id="sub_last_name_errmsg"></span>');
	
	jQuery("#cif_age_of_subject").after('<span id="age_errmsg"></span>');
	jQuery("#cif_parent_ssn").after('<span id="ssn_errmsg"></span>');
  //called when key is pressed in textbox
  jQuery("#cif_age_of_subject").keypress(function (e) {
     //if the letter is not digit then display error and don't type anything
     if (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57)) {
        //display error message
        jQuery("#age_errmsg").html("Digits Only").show().fadeOut(2000);
               return false;
    }
   });
  jQuery("#cif_parent_ssn").keypress(function (e) {
     //if the letter is not digit then display error and don't type anything
     if (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57)) {
        //display error message
        jQuery("#ssn_errmsg").html('<abbr class="required"><small>Digits Only</small></abbr>').show().fadeOut(2000);
               return false;
    }
   });
});	

jQuery("#cif_age_of_subject").change(function(){	
	
	if( parseInt(this.value) < 10 || parseInt(this.value) > 99 ){
    	jQuery("#age_errmsg").html('<abbr class="required"><small>Age of Subject should be numeric and between 10-99</small></abbr>').show();
    	return false;
    }else{
    	jQuery("#age_errmsg").hide();
    }
    //var regularExpression1 = /(1[0-9]|[0-9][0-9])/;
    //var age_of_subject =this.value;
  	//if (!age_of_subject.match(regularExpression1)){
    	//jQuery("#age_errmsg").html('<abbr class="required"><small>Age of Subject should be numeric and between 10-99</small></abbr>').show();
        //return false;
    //}else{jQuery("#age_errmsg").hide();}
});
	
jQuery("#cif_parent_ssn").change(function(){
		var parent_ssn =this.value;
		var regularExpression2 = /^[0-9]{4}$/;

  	if (!parent_ssn.match(regularExpression2)){
          jQuery("#ssn_errmsg").html('<abbr class="required"><small>Please provide Last <strong>4 digits</strong> of Parent Social Security Number</small></abbr>').show();
          return false;
      }else{jQuery("#ssn_errmsg").hide();}
	});

	

jQuery("#cif_sub_first_name").change(function(){
		var sub_first_name =this.value;
		var regularExpression3 = /^[a-zA-Z]{2}$/;

  	if (!sub_first_name.match(regularExpression3)){
          jQuery("#sub_first_name_errmsg").html('<abbr class="required"><small>Please provide First 2 characters of Subject\'s First Name</small></abbr>').show();
          return false;
      }else{jQuery("#sub_first_name_errmsg").hide();}
	});
jQuery("#cif_sub_last_name").change(function(){
		var sub_last_name =this.value;
		var regularExpression4 = /^[a-zA-Z]{1}$/;

  	if (!sub_last_name.match(regularExpression4)){
          jQuery("#sub_last_name_errmsg").html('<abbr class="required"><small>Please provide First character of Subject\'s Last Name</small></abbr>').show();
          return false;
      }else{jQuery("#sub_last_name_errmsg").hide();}
	});	
		
jQuery(function() {
    jQuery('.upper_case input').keyup(function() {
        this.value = this.value.toUpperCase();
    });
});	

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
	
jQuery('input[name="cif_subject_in_treatment"]').click(function(){
            
    if (jQuery(this).val() == 'Yes') {
        jQuery('#cif-treatment-info').fadeIn();
        jQuery('#cif-treatment-info input').val('');           
    } else {
        jQuery('#cif-treatment-info').fadeOut();
    }
     
});