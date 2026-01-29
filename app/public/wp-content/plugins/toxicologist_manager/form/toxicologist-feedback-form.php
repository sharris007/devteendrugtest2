<?php /*?> // Toxicologist: TeenDrugTest Feedback Form<?php */?>
<form method="post">
<h2>Consultation Notes</h2>
<?php if( !empty($this->toxicologist_feedback_msg)) { ?>
<p><?php echo $this->toxicologist_feedback_msg; ?></p>
<?php } ?>
<div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
	<div class="form-group">
    Was consult conducted? If not, why?
  	<div class="radio conditional_field">
        <label class="radio-inline">
          <input type="radio" name="tf_is_consult_conducted" id="tf_is_consult_conducted1" value="yes">Yes    
        </label>
        <label class="radio-inline">
          <input type="radio" name="tf_is_consult_conducted" id="tf_is_consult_conducted2" value="no">No
        </label>
    </div>
    </div>
    <div class="form-group hide_by_default">
        <?php /*?><label for="why_consult_not_conducted">Please explain why?</label><?php */?>
        <input type="text" class="form-control" name="tf_why_consult_not_conducted" id="tf_why_consult_not_conducted" placeholder="Please explain why?">
  	</div>

</div>
<div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
    
    <div class="form-group">
        <label for="call_date_time">Time & date of call</label>
        <input type="text" class="form-control" name="tf_call_date_time" id="tf_call_date_time" placeholder="Time & date of call">
    </div>
</div>
<div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
    <div class="form-group">
        <label for="call_length">Approximate length of call?</label>
        <input type="text" class="form-control" name="tf_call_length" id="tf_call_length" placeholder="Approximate length of call?">
    </div>
</div>
<div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
	<div class="form-group">
        <div class="form-group wpcf7-form">
        <label for="parent_state_of_mind">State of mind of parent?</label>
        <textarea class="form-control" rows="3" name="tf_parent_state_of_mind" id="tf_parent_state_of_mind" placeholder="Please explain"></textarea>
        </div>
  	</div>
</div>


<div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
    <div class="form-group">
    <div class="form-group wpcf7-form">
    <label for="is_parent_satisfied">Did parent/professional seem satisfied?</label>
    <textarea class="form-control" rows="3" name="tf_is_parent_satisfied" id="tf_is_parent_satisfied" placeholder="Please explain"></textarea>
    </div>
    </div>
</div>


<div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
	<div class="form-group">
	<input hidden="order_id" name="order_id" value="<?php echo $_REQUEST['order_id']; ?>">
        <div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
            <button type="submit" name="update_toxicologist_feedback" class="button fusion-button button-default button-round fusion-button-large button-large button-flat">Submit</button>
        </div>
    </div>
</div>
</form>
<script type="text/javascript">
jQuery= jQuery.noConflict();
jQuery(document).ready(function(){
	jQuery('.hide_by_default').hide();
});
jQuery(".conditional_field input[type=radio]").change(function(){
		if(this.value=="no"){
				jQuery('.hide_by_default').show();
			}
		else{
				jQuery('.hide_by_default').hide();
			}
	});
</script>