jQuery(document).ready(function () {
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
        jQuery("#ssn_errmsg").html("Digits Only").show().fadeOut(2000);
               return false;
    }
   });
});