<?php /*?> // Customer: TeenDrugTest Evaluation/ Feedback Form<?php */?>
<form method="post">
<h2>Tell Us What You Think</h2>
<?php if( !empty($this->customer_feedback_msg)) { ?>
<p><?php echo $this->customer_feedback_msg; ?></p>
<?php } ?>
<div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
	<div class="form-group">
    Was the TDT representative who spoke to you friendly?
  	<div class="radio">
        <label class="radio-inline">
          <input type="radio" name="is_friendly" id="is_friendly1" value="yes">Yes    
        </label>
        <label class="radio-inline">
          <input type="radio" name="is_friendly" id="is_friendly2" value="no">No
        </label>
    </div>
    </div>

</div>
<div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
	<div class="form-group">
    Were they able to answer your questions?
    <div class="radio">
        <label class="radio-inline">
          <input type="radio" name="able_to_answer" id="able_to_answer1" value="yes">Yes    
        </label>
        <label class="radio-inline">
          <input type="radio" name="able_to_answer" id="able_to_answer2" value="no">No
        </label>
    </div>
    </div>
</div>
<div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
	<div class="form-group">
    Did you speak to the Toxicologist?
    <div class="radio">
        <label class="radio-inline">
          <input type="radio" name="speak_to_tox" id="speak_to_tox1" value="yes">Yes    
        </label>
        <label class="radio-inline">
          <input type="radio" name="speak_to_tox" id="speak_to_tox2" value="no">No
        </label>
    </div>
    </div>
</div>
<div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
	<div class="form-group">
        <label for="length_of_call">Approximate length of call?</label>
        <input type="text" class="form-control" name="length_of_call" id="length_of_call" placeholder="Approximate length of call?">
  	</div>
</div>
<div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
	<div class="form-group">
    Were your questions answered?
    <div class="radio">
        <label class="radio-inline">
          <input type="radio" name="questions_answered" id="questions_answered1" value="yes">Yes    
        </label>
        <label class="radio-inline">
          <input type="radio" name="questions_answered" id="questions_answered2" value="no">No
        </label>
    </div>
    </div>
</div>
<div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
	<div class="form-group">
    Was the Toxicologist sensitive to your situation? 
    <div class="radio">
        <label class="radio-inline">
          <input type="radio" name="tox_sensitive_to_stun" id="tox_sensitive_to_stun1" value="yes">Yes    
        </label>
        <label class="radio-inline">
          <input type="radio" name="tox_sensitive_to_stun" id="tox_sensitive_to_stun2" value="no">No
        </label>
    </div>
    </div>
</div>
<div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
	<div class="form-group">
    Was the Toxicologist helpful? If not, why?
    <div class="radio conditional_field">
        <label class="radio-inline">
          <input type="radio" name="tox_was_helpful" id="tox_was_helpful1" value="yes">Yes    
        </label>
        <label class="radio-inline">
          <input type="radio" name="tox_was_helpful" id="tox_was_helpful2" value="no">No
        </label>
    </div>
    <div class="form-group hide_by_default">
        <!--<label for="explain_why">Please explain why?</label>-->
        <input type="text" class="form-control" name="explain_why" id="explain_why" placeholder="Please explain why?">
  	</div>
    </div>
</div>
<div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
    <div class="form-group">
    <div class="form-group wpcf7-form">
    <label for="cust_comments">Comments</label>
    <textarea class="form-control" rows="3" name="cust_comments" id="cust_comments"></textarea>
    </div>
    </div>
</div>
<div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
	<div class="form-group">
    Would you recommend TDT to a friend, co-worker, school guidance counselor, religious leader or Physician?
	<div class="radio">
        <label class="radio-inline">
          <input type="radio" name="recommend_to_friend" id="recommend_to_friend1" value="yes">Yes    
        </label>
        <label class="radio-inline">
          <input type="radio" name="recommend_to_friend" id="recommend_to_friend2" value="no">No
        </label>
    </div>
    </div>
</div>
	<input hidden="order_id" name="order_id" value="<?php echo $_REQUEST['order_id']; ?>">
    <div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
        <button type="submit" name="update_customer_feedback" class="button fusion-button button-default button-round fusion-button-large button-large button-flat">Submit</button>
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