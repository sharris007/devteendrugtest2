<?php /*?> // Customer: TeenDrugTest Client Intake Form<?php */?>
<form method="post" id="cif_form" >
<!--<h2>Client Information</h2>-->
<div class="avada-order-details woocommerce-content-box full-width"  style="background-color: antiquewhite;"><h2>Order Process </h2>
<p><i style="border-color:#333333;border-width:1px;background-color:#333333;height:60px;width:60px;line-height:60px;border-radius:50%;color:#ffffff;font-size:30px;" class="fa fontawesome-icon fa-exclamation-triangle circle-yes"></i> Your order will not be processed until you complete the Client Information form below.</p>
<h2>Step 2: Client Information</h2></div>
<?php

 if( !empty($this->customer_cif_error_msg)) { 
 	
	echo '<ul class="woocommerce-error info">';
		foreach ($this->customer_cif_error_msg as $error){
	 		echo '<li>'.$error.'</li>' ; 
		}
	echo '</ul>';
 }
 if( !empty($this->customer_cif_success_msg)) { 
 ?>
	<p class="woocommerce-message info"><?php echo $this->customer_cif_success_msg ; ?>
    <br /> If you would like to review instructions for administering the test, please click the button below.<br />
    <a class="button fusion-button button-default button-round fusion-button-large button-large button-flat" href="<?php echo get_permalink(115); ?>"><i class="fa fa-pencil-square-o" aria-hidden="true"></i>&nbsp;&nbsp;Instructions for test administration &raquo;</a></p>
<?php }

//$cif_treatment_professional_phone = ( isset( $_POST['cif_treatment_professional_phone'] ) ) ? $_POST['cif_treatment_professional_phone']: ''; 
		
?>


<div class="cif_form_fields">
	
    <?php /*?>General Information<?php */?>
    <div id="cif-general-info"><h2>General Information</h2>
    	<div class="fusion-row">
            <div class="fusion-one-half fusion-layout-column fusion-spacing-yes">
                <div class="form-group">
                <label for="cif_parent_first_name">Parent First Name <abbr class="required" title="required">*</abbr></label>
                <input type="text" class="form-control" name="cif_parent_first_name" id="cif_parent_first_name"  value="<?php echo $this->cif_parent_first_name ;?>"  required="required" />
                </div>
            </div>
            
            <div class="fusion-one-half fusion-layout-column fusion-column-last fusion-spacing-yes">
                <div class="form-group">
                <label for="cif_parent_middle_name">Parent Middle Name</label>
                <input type="text" class="form-control" name="cif_parent_middle_name" id="cif_parent_middle_name"  value="<?php echo $this->cif_parent_middle_name ;?>" />
                </div>
            </div>
         </div>
        
        <div class="fusion-row">
            <div class="fusion-one-half fusion-layout-column fusion-spacing-yes">
                <div class="form-group">
                <label for="cif_parent_last_name">Parent Last Name <abbr class="required" title="required">*</abbr></label>
                <input type="text" class="form-control" name="cif_parent_last_name" id="cif_parent_last_name"  value="<?php echo $this->cif_parent_last_name ;?>" required="required" />
                </div>
            </div>
            
            <div class="fusion-one-half fusion-layout-column fusion-column-last fusion-spacing-yes">
        
        		<div class="form-group">
                <label for="cif_age_of_subject">Age of Subject <abbr class="required" title="required">*</abbr></label>
                <input type="text" class="form-control" name="cif_age_of_subject" id="cif_age_of_subject"  value="<?php echo $this->cif_age_of_subject ;?>"  required="required" />
                </div>
        	</div>
        </div>
        
         <h2>Client Identification Number</h2>
        
        <div class="fusion-row">
        
            <div class="fusion-one-third fusion-layout-column fusion-spacing-yes">
            <div class="form-group">
            <label for="cif_sub_first_name">First 2 characters of Subject's First Name <abbr class="required" title="required">*</abbr></label>
            <input type="text" class="form-control upper_case" style="text-transform:uppercase" name="cif_sub_first_name" id="cif_sub_first_name"  value="<?php echo $this->cif_sub_first_name ;?>"   required="required" />
            </div>
            </div>
            
            <div class="fusion-one-third fusion-layout-column fusion-spacing-yes">
            <div class="form-group">
            <label for="cif_sub_last_name">First character of Subject's Last Name <abbr class="required" title="required">*</abbr></label>
            <input type="text" class="form-control upper_case" style="text-transform:uppercase" name="cif_sub_last_name" id="cif_sub_last_name"  value="<?php echo $this->cif_sub_last_name ;?>"  required="required" />
            </div>
            </div>
            
            <div class="fusion-one-third fusion-layout-column fusion-column-last fusion-spacing-yes">
            <div class="form-group">
            <label for="cif_parent_ssn">Last 4 digits of Parent Social Security Number <abbr class="required" title="required">*</abbr></label>
            <input type="text" class="form-control" name="cif_parent_ssn" id="cif_parent_ssn"  value="<?php echo $this->cif_parent_ssn ;?>"  required="required" />
            </div>
            </div>
        </div>
			
    </div> 
    <?php /*?>Medications<?php */?>
    <div id="cif-general-info"><h2>Medications</h2>
        <div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
            <div class="form-group wpcf7-form">
            <label for="cif_prescribed_medications">Known Prescribed Medications <abbr class="required" title="required">*</abbr></label>
            <textarea class="form-control" rows="3" name="cif_prescribed_medications" id="cif_prescribed_medications" required="required" ><?php echo $this->cif_prescribed_medications ;?></textarea>
            </div>
        </div>
        
        <div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
            <div class="form-group wpcf7-form">
            <label for="cif_other_medications">Over the Counter and/or Herbal Medications <abbr class="required" title="required">*</abbr></label>
            <textarea class="form-control" rows="3" name="cif_other_medications" id="cif_other_medications" required="required"><?php echo $this->cif_other_medications ;?></textarea>
            </div>
        </div>
        
        <div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
            <div class="form-group wpcf7-form">
            <label for="cif_family_members_medications">Family Member&#39;s Medications in House <abbr class="required" title="required">*</abbr></label>
            <textarea class="form-control" rows="3" name="cif_family_members_medications" id="cif_family_members_medications" required="required"><?php echo $this->cif_family_members_medications ;?></textarea>
            </div>
        </div>
		
    </div>
    <?php /*?>History<?php */?>
    <div id="cif-general-info"><h2>History</h2>
    	<div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
            <div class="form-group wpcf7-form">
            <label for="cif_history">History of drug and/or alcohol abuse <abbr class="required" title="required">*</abbr></label>
            <textarea class="form-control" rows="3" name="cif_history" id="cif_history" required="required"><?php echo $this->cif_history ;?></textarea>
            </div>
        </div>
    </div> 
    <?php /*?>Observations<?php */?>
    <div id="cif-general-info"><h2>Observations</h2>
    	<div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
    	<div class="form-group" id="cif_if_observed_extra_field">
        Changes in behavior <abbr class="required" title="required">*</abbr>
        <div class="radio conditional_field">
            <label class="radio-inline">
              <input type="radio" name="cif_if_observed_extra" id="cif_if_observed_extra_y" value="y" checked="checked">Yes    
            </label>
            <label class="radio-inline">
              <input type="radio" name="cif_if_observed_extra" id="cif_if_observed_extra_n" value="n">No
            </label>
        </div>
        </div>
        <div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes" id="cif_if_changes_in_behavior_field">
        <div class="form-group" >
            <label for="cif_if_changes_in_behavior">Please explain <abbr class="required" title="required">*</abbr></label>
            <input type="text" class="form-control" name="cif_if_changes_in_behavior" id="cif_if_changes_in_behavior" value="<?php echo $this->cif_if_changes_in_behavior ;?>" required="required">
            <span class="description">(e.g. mood swings; growling; nervousness; extreme happiness; lethargy)</span>
        </div>
        </div>
        </div>
        <div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes" id="cif_if_observed_field">
            <div class="form-group wpcf7-form">
            <label for="cif_if_observed">If observed, how often and when <abbr class="required" title="required">*</abbr></label>
            <textarea class="form-control" rows="3" name="cif_if_observed" id="cif_if_observed" required="required"><?php echo $this->cif_if_observed ;?></textarea>
            <span class="description">(e.g. morning, afternoon, nighttime)</span>
            </div>
        </div>
        <div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
            <div class="form-group wpcf7-form">
            <label for="cif_changes_in_physical_appearance">Changes in physical appearance <abbr class="required" title="required">*</abbr></label>
            <textarea class="form-control" rows="3" name="cif_changes_in_physical_appearance" id="cif_changes_in_physical_appearance" required="required"><?php echo $this->cif_changes_in_physical_appearance ;?></textarea>
            <span class="description">(e.g. sweating, over-heating, taking off clothes to cool down; uncleanliness, track marks, weight loss)</span>
            </div>
        </div>
        <div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
            <div class="form-group wpcf7-form">
            <label for="cif_changes_in_speech_pattern">Changes in speech pattern <abbr class="required" title="required">*</abbr></label>
            <textarea class="form-control" rows="3" name="cif_changes_in_speech_pattern" id="cif_changes_in_speech_pattern" required="required"><?php echo $this->cif_changes_in_speech_pattern ;?></textarea><span class="description">(e.g. slower than usual; rapid talking)</span>
            </div>
        </div>
        <div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
            <div class="form-group wpcf7-form">
            <label for="cif_changes_in_sleep_pattern">Changes in sleep pattern <abbr class="required" title="required">*</abbr></label>
            <textarea class="form-control" rows="3" name="cif_changes_in_sleep_pattern" id="cif_changes_in_sleep_pattern" required="required"><?php echo $this->cif_changes_in_sleep_pattern ;?></textarea>
            </div>
        </div>
        
        <div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
    	<div class="form-group">
        Pupil Size <abbr class="required" title="required">*</abbr>
        <div class="radio btn-group">
        
            <label class="radio-inline">
              <input type="radio" name="cif_pupil_size" id="cif_pupil_size_large" value="Large" required 
			  <?php echo $this->cif_pupil_size == 'Large' ? 'checked' : '' ?>>Large (Dilated)    
            </label>
            <label class="radio-inline">
              <input type="radio" name="cif_pupil_size" id="cif_pupil_size_small" value="Small" required <?php echo $this->cif_pupil_size == 'Small' ? 'checked' : '' ?>>Small (Constricted)
            </label>
            <label class="radio-inline">
              <input type="radio" name="cif_pupil_size" id="cif_pupil_size_normal" value="Normal" required <?php echo $this->cif_pupil_size == 'Normal' ? 'checked' : '' ?>>Normal
            </label>
        </div>
        </div>
        </div>
        
        <div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
            <div class="form-group wpcf7-form">
            <label for="cif_possible_clues_of_drug_use">Possible clues of drug use <abbr class="required" title="required">*</abbr></label>
            <textarea class="form-control" rows="3" name="cif_possible_clues_of_drug_use" id="cif_possible_clues_of_drug_use" required="required"><?php echo $this->cif_possible_clues_of_drug_use ;?></textarea><span class="description">(e.g. rolling papers; ashes; orange, red or brownish minced plant material; plastic or paper wrappers or pouches; syringes; rolled up dollar bills or wax paper envelopes, etc.)</span>
            </div>
        </div>
    </div> 
	<?php /*?>Treatment Professional<?php */?>
    <div id="cif-general-info"><h2>Treatment Professional</h2>
    	<div class="fusion-row">
            <div class="fusion-one-half fusion-layout-column fusion-spacing-yes">
            <div class="form-group">
            <label for="cif_treatment_professional_phone">Treatment Professional&#39;s Phone</label>
            <input type="text" class="form-control" name="cif_treatment_professional_phone" id="cif_treatment_professional_phone" value="<?php echo $this->cif_treatment_professional_phone ;?>" >
            </div>
            </div>
            
            <div class="fusion-one-half fusion-layout-column fusion-column-last fusion-spacing-yes">
            <div class="form-group">
            <label for="cif_treatment_professional_email">Treatment Professional&#39;s Email</label>
            <input type="text" class="form-control" name="cif_treatment_professional_email" id="cif_treatment_professional_email" value="<?php echo $this->cif_treatment_professional_email ;?>">
            </div>
            </div>
        </div>
        
        <div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
        <div class="form-group">
        "I, Parent/Responsible Party hereby give <strong><span style="color: #000000;">TEEN</span><span style="color: #c60001;">DRUG</span><span style="color: #000000;">TEST</span></strong> permission to notify the therapist in addition to you, the Parent/Responsible Party to view the report when the report is ready, and will allow <strong><span style="color: #000000;">TEEN</span><span style="color: #c60001;">DRUG</span><span style="color: #000000;">TEST</span></strong> to provide the parent with the Client ID to log on to view the report. I also give permission to the therapist to speak to a Toxicologist regarding the report results."
        <div class="radio">
            <label class="radio-inline">
              <input type="radio" name="cif_agree" id="cif_agree_yes" value="yes">Yes    
            </label>
            <label class="radio-inline">
              <input type="radio" name="cif_agree" id="cif_agree_no" value="no">No
            </label>
        </div>
    	</div> 
    	</div>
    </div>	
</div>
	<input hidden="order_id" name="order_id" value="<?php echo $_REQUEST['order_id']; ?>">
    <div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
        <button onclick="needToConfirm = true;" type="submit" name="cif_form" class="button fusion-button button-default button-round fusion-button-large button-large button-flat">Submit</button>
    </div>
</form>    

<script type="text/javascript">
jQuery= jQuery.noConflict();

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
	jQuery('.hide_by_default').hide();
});*/

	
jQuery(document).ready(function () {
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
		var age_of_subject =this.value;
		var regularExpression1 = /(1[0-9]|2[0-5])/;

  	if (!age_of_subject.match(regularExpression1)){
          jQuery("#age_errmsg").html('<abbr class="required"><small>Age of Subject should be numeric and between 10-25</small></abbr>').show();
          return false;
      }else{jQuery("#age_errmsg").hide();}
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
    jQuery('.upper_case').keyup(function() {
        this.value = this.value.toUpperCase();
    });
});	
// check if form saved before leaving
var needToConfirm = false;
jQuery('#cif_form').data('serialize',jQuery('#cif_form').serialize()); // On load save form current state

jQuery(window).bind('beforeunload', function(e){
    if((jQuery('#cif_form').serialize()!=jQuery('#cif_form').data('serialize')) && needToConfirm == false)return true;
    else e=null; // i.e; if form state change show warning box, else don't show it.
});	




</script>