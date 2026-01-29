<?php /*?> // Customer: TeenDrugTest Evaluation/ Feedback Form<?php */?>

<form method="post">
  <h2>Tell Us What You Think</h2>
  <?php if( !empty($this->customer_feedback_msg)) { ?>
  <p><?php echo $this->customer_feedback_msg; ?></p>
  <?php } ?>
  <div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
    <div class="form-group"> Was the TDT representative who spoke to you friendly?
      <div class="radio">
        <label class="radio-inline">
          <input type="radio" name="is_friendly" id="is_friendly1" value="yes">
          Yes </label>
        <label class="radio-inline">
          <input type="radio" name="is_friendly" id="is_friendly2" value="no">
          No </label>
      </div>
    </div>
  </div>
  <div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
    <div class="form-group"> Were they able to answer your questions?
      <div class="radio">
        <label class="radio-inline">
          <input type="radio" name="able_to_answer" id="able_to_answer1" value="yes">
          Yes </label>
        <label class="radio-inline">
          <input type="radio" name="able_to_answer" id="able_to_answer2" value="no">
          No </label>
      </div>
    </div>
  </div>
  <div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
    <div class="form-group"> Was your personal portal easy to access?
      <div class="radio">
        <label class="radio-inline">
          <input type="radio" name="easy_to_access" id="easy_to_access1" value="yes">
          Yes </label>
        <label class="radio-inline">
          <input type="radio" name="easy_to_access" id="easy_to_access2" value="no">
          No </label>
      </div>
    </div>
  </div>
  <div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
    <div class="form-group"> Did you use the portal to access the video and step by step directions on how to collect a urine specimen and prepare the specimen for shipping?
      <div class="radio">
        <label class="radio-inline">
          <input type="radio" name="access_video_direction" id="access_video_direction1" value="yes">
          Yes </label>
        <label class="radio-inline">
          <input type="radio" name="access_video_direction" id="access_video_direction2" value="no">
          No </label>
      </div>
    </div>
  </div>
  <div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
    <div class="form-group"> Was the report easy to access?
      <div class="radio">
        <label class="radio-inline">
          <input type="radio" name="report_access" id="report_access1" value="yes">
          Yes </label>
        <label class="radio-inline">
          <input type="radio" name="report_access" id="report_access2" value="no">
          No </label>
      </div>
    </div>
  </div>
  <div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
    <div class="form-group">Did you download the report?
      <div class="radio">
        <label class="radio-inline">
          <input type="radio" name="download_report" id="download_report1" value="yes">
          Yes </label>
        <label class="radio-inline">
          <input type="radio" name="download_report" id="download_report2" value="no">
          No </label>
      </div>
    </div>
  </div>
  <div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
    <div class="form-group"> Did you speak to the Toxicologist?
      <div class="radio">
        <label class="radio-inline">
          <input type="radio" name="speak_to_tox" id="speak_to_tox1" value="yes">
          Yes </label>
        <label class="radio-inline">
          <input type="radio" name="speak_to_tox" id="speak_to_tox2" value="no">
          No </label>
      </div>
    </div>
  </div>
  <div>   
      <div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
        <div class="form-group">
          <label for="length_of_call">Approximate length of call?</label>
          <input type="text" class="form-control" name="length_of_call" id="length_of_call" placeholder="Approximate length of call?">
        </div>
      </div>      
      <div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
        <div class="form-group"> Was the Toxicologist sensitive to your situation?
          <div class="radio">
            <label class="radio-inline">
              <input type="radio" name="tox_sensitive_to_stun" id="tox_sensitive_to_stun1" value="yes">
              Yes </label>
            <label class="radio-inline">
              <input type="radio" name="tox_sensitive_to_stun" id="tox_sensitive_to_stun2" value="no">
              No </label>
          </div>
        </div>
      </div>
      <div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
        <div class="form-group"> Were your questions answered?
          <div class="radio">
            <label class="radio-inline">
              <input type="radio" name="questions_answered" id="questions_answered1" value="yes">
              Yes </label>
            <label class="radio-inline">
              <input type="radio" name="questions_answered" id="questions_answered2" value="no">
              No </label>
          </div>
        </div>
      </div>
      <div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
        <div class="form-group"> Was the Toxicologist helpful? If not, why?
          <div class="radio conditional_field">
            <label class="radio-inline">
              <input type="radio" name="tox_was_helpful" id="tox_was_helpful1" value="yes">
              Yes </label>
            <label class="radio-inline">
              <input type="radio" name="tox_was_helpful" id="tox_was_helpful2" value="no">
              No </label>
          </div>
          <div class="form-group hide_by_default"> 
            <!--<label for="explain_why">Please explain why?</label>-->
            <input type="text" class="form-control" name="explain_why" id="explain_why" placeholder="Please explain why?">
          </div>
        </div>
      </div>
      <div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
        <div class="form-group wpcf7-form">
          <label for="suggestion_to_improve">Do you have any suggestions for how we could improve our service?</label>
          <textarea class="form-control" rows="3" name="suggestion_to_improve" id="suggestion_to_improve"></textarea>
          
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
        <div class="form-group"> Would you recommend TDT to a friend, co-worker, school guidance counselor, religious leader or Physician?
          <div class="radio">
            <label class="radio-inline">
              <input type="radio" name="recommend_to_friend" id="recommend_to_friend1" value="yes">
              Yes </label>
            <label class="radio-inline">
              <input type="radio" name="recommend_to_friend" id="recommend_to_friend2" value="no">
              No </label>
          </div>
        </div>
      </div>
    </div>
  <input hidden="order_id" name="order_id" value="<?php echo $_REQUEST['order_id']; ?>">
  <div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
    <button type="submit" name="update_customer_feedback" class="button fusion-button button-default button-round fusion-button-large button-large button-flat">Submit</button>
  </div>
</form>
<script type="text/javascript">
jQuery(document).ready( function($) {
    $('.hide_by_default').hide();

    $('input[name="speak_to_tox"]').on('change', function() {
       if(this.value=="no") {
        $('#hide').hide('slow');
       }else {
         $('#hide').show('slow');
       }
    });

    $(".conditional_field input[type=radio]").change(function(){
        if(this.value=="no") {
            $('.hide_by_default').show();
        }
        else{
            $('.hide_by_default').hide();
        }
    });
});

</script>