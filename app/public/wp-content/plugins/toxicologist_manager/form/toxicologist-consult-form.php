<?php 
//http://www.spiceforms.com/blog/how-to-disable-dates-in-jquery-datepicker-a-short-guide/
//http://trentrichardson.com/examples/timepicker/
?>

		
<form method="post">
<h2>Request Toxicologist Consult</h2>
<?php if( !empty($this->toxicologist_consult_form_msg)) { ?>
<p><?php echo $this->toxicologist_consult_form_msg; ?></p>
<?php } ?>
<div id="toxicologist_consult_form">
<p>Please specify THREE (3) possible 2-hour time slots for your consultation.</p>
<small>All fields are required.</small>	
<fieldset><legend>Daytime Time Slot (Eastern Time): </legend>
    <div class="form-group">
        <div class="fusion-one-half fusion-layout-column fusion-spacing-yes">
        <label for="timeslot_1range_start">Select Start Time</label>
        <input type="text" class="datepicker" name="timeslot_1range_start" id="timeslot_1range_start" value=""  required />
        </div>
        
        <div class="fusion-one-half fusion-layout-column fusion-column-last fusion-spacing-yes">
        <label for="timeslot_1range_end">End Time</label>
        <input type="text" class="datepicker" name="timeslot_1range_end" id="timeslot_1range_end" value=""  required />
        </div>
    </div>
    <div class="form-group">
    <div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
            <label for="length_of_call">Contact Phone #</label>
            <input type="text" class="form-control" name="timeslot_1_contact" id="timeslot_1_contact" placeholder="Contact Phone #"  required>
    </div></div>
</fieldset>
<fieldset><legend>Evening Time Slot (Eastern Time): </legend>
    <div class="form-group">
    	<div class="fusion-one-half fusion-layout-column fusion-spacing-yes">
        <label for="timeslot_2range_start">Select Start Time</label>
        <input type="text" class="datepicker" name="timeslot_2range_start" id="timeslot_2range_start" value=""  required /></div>
        <div class="fusion-one-half fusion-layout-column fusion-column-last fusion-spacing-yes">
        <label for="timeslot_2range_end">End Time</label>
        <input type="text" class="datepicker" name="timeslot_2range_end" id="timeslot_2range_end" value=""  required /></div>
    </div>
    <div class="form-group">
    <div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
            <label for="length_of_call">Contact Phone #</label>
            <input type="text" class="form-control" name="timeslot_2_contact" id="timeslot_2_contact" placeholder="Contact Phone #"  required>
    </div></div>
</fieldset>
<fieldset><legend>Day/Evening Time Slot (Eastern Time): </legend>
    <div class="form-group">
    <div class="fusion-one-half fusion-layout-column fusion-spacing-yes">
        <label for="timeslot_3range_start">Select Start Time</label>
        <input type="text" class="datepicker" name="timeslot_3range_start" id="timeslot_3range_start" value=""  required /></div>
        <div class="fusion-one-half fusion-layout-column fusion-column-last fusion-spacing-yes">
        <label for="timeslot_3range_end">End Time</label>
        <input type="text" class="datepicker" name="timeslot_3range_end" id="timeslot_3range_end" value=""  required /></div>
    </div>
    <div class="form-group">
    <div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
            <label for="length_of_call">Contact Phone #</label>
            <input type="text" class="form-control" name="timeslot_3_contact" id="timeslot_3_contact" placeholder="Contact Phone #"  required>
    </div></div>
</fieldset>
<input hidden="order_id" name="order_id" value="<?php echo $_REQUEST['order_id']; ?>">
    <div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">
        <button type="submit" name="update_toxicologist_consult" class="button fusion-button button-default button-round fusion-button-large button-large button-flat">Submit</button>
    </div>
</div>

		<?php /*?><script type="text/javascript" src="http://code.jquery.com/jquery-1.11.1.min.js"></script>
		<script type="text/javascript" src="http://code.jquery.com/ui/1.11.0/jquery-ui.min.js"></script>
		<script type="text/javascript" src="libs/jquery-ui-timepicker-addon.js"></script>
		<script type="text/javascript" src="libs/jquery-ui-timepicker-addon-i18n.min.js"></script>
		<script type="text/javascript" src="libs/jquery-ui-sliderAccess.js"></script><?php */?>

		<script type="text/javascript">
			
		jQuery(function(){
						
			var Timeslot_1_start = jQuery('#timeslot_1range_start');
			var Timeslot_1_end = jQuery('#timeslot_1range_end');
			
			var Timeslot_2_start = jQuery('#timeslot_2range_start');
			var Timeslot_2_end = jQuery('#timeslot_2range_end');
			
			var Timeslot_3_start = jQuery('#timeslot_3range_start');
			var Timeslot_3_end = jQuery('#timeslot_3range_end');
			
			jQuery.timepicker.datetimeRange(
				Timeslot_1_start,
				Timeslot_1_end,
				{
					minInterval: (2000*60*60), // 2hr
					maxInterval: (2000*60*60), // 2hr
					dateFormat: 'M dd, yy', 
					timeFormat: "h:mm tt",
					controlType: 'select',
					oneLine: true,
					start: {}, // start picker options
					end: {}, // end picker options	
					//addSliderAccess: true,
					//sliderAccessArgs: { touchonly: false },
					hourMin: 8,
					hourMax: 18,
					stepMinute: 15,
					minDate: 2, 
					maxDate: "+7d",
				}
			);
			
			jQuery.timepicker.datetimeRange(
				
				Timeslot_2_start,
				Timeslot_2_end,
				{
					minInterval: (2000*60*60), // 2hr
					maxInterval: (2000*60*60), // 2hr
					dateFormat: 'M dd, yy', 
					timeFormat: "h:mm tt",
					controlType: 'select',
					oneLine: true,
					start: {}, // start picker options
					end: {}, // end picker options	
					//addSliderAccess: true,
					//sliderAccessArgs: { touchonly: false },
					hourMin: 17,
					hourMax: 23,
					stepMinute: 15,
					minDate: 2, 
					maxDate: "+7d",
				}
			);
			
			jQuery.timepicker.datetimeRange(
				Timeslot_3_start,
				Timeslot_3_end,
				{
					minInterval: (2000*60*60), // 2hr
					maxInterval: (2000*60*60), // 2hr
					dateFormat: 'M dd, yy', 
					timeFormat: "h:mm tt",
					controlType: 'select',
					oneLine: true,
					start: {}, // start picker options
					end: {}, // end picker options	
					//addSliderAccess: true,
					//sliderAccessArgs: { touchonly: false },
					hourMin: 8,
					hourMax: 23,
					stepMinute: 15,
					minDate: 2, 
					maxDate: "+7d",
				}
			);
		
		});
			
		</script>