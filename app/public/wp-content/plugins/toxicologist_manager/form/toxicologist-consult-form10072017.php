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

<small>All fields are required.</small>	

<fieldset><legend>Consult Timeslot 1: </legend>

    <div class="form-group">

        <div class="fusion-one-half fusion-layout-column fusion-spacing-yes">

        <label for="timeslot_1range_start">From</label>

        <input type="text" class="datepicker" name="timeslot_1range_start" id="timeslot_1range_start" value=""  required />

        </div>

        

        <div class="fusion-one-half fusion-layout-column fusion-column-last fusion-spacing-yes">

        <label for="timeslot_1range_end">To</label>

        <input type="text" class="datepicker" name="timeslot_1range_end" id="timeslot_1range_end" value=""  required />

        </div>

    </div>

    <div class="form-group">

    <div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">

            <label for="length_of_call">Contact Phone #</label>

            <input type="text" class="form-control" name="timeslot_1_contact" id="timeslot_1_contact" placeholder="Contact Phone #"  required>

    </div></div>

</fieldset>

<fieldset><legend>Consult Timeslot 2: </legend>

    <div class="form-group">

    	<div class="fusion-one-half fusion-layout-column fusion-spacing-yes">

        <input type="text" class="datepicker" name="timeslot_2range_start" id="timeslot_2range_start" value=""  required /></div>

        <div class="fusion-one-half fusion-layout-column fusion-column-last fusion-spacing-yes">

        <input type="text" class="datepicker" name="timeslot_2range_end" id="timeslot_2range_end" value=""  required /></div>

    </div>

    <div class="form-group">

    <div class="fusion-one-full fusion-layout-column fusion-column-last fusion-spacing-yes">

            <label for="length_of_call">Contact Phone #</label>

            <input type="text" class="form-control" name="timeslot_2_contact" id="timeslot_2_contact" placeholder="Contact Phone #"  required>

    </div></div>

</fieldset>

<fieldset><legend>Consult Timeslot 3: </legend>

    <div class="form-group">

    <div class="fusion-one-half fusion-layout-column fusion-spacing-yes">

        <input type="text" class="datepicker" name="timeslot_3range_start" id="timeslot_3range_start" value=""  required /></div>

        <div class="fusion-one-half fusion-layout-column fusion-column-last fusion-spacing-yes">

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

					minInterval: (2000*60*60), // 1hr

					dateFormat: 'M dd, yy', 

					timeFormat: "h:mm tt",

					//showTimezone: true,

					/*timezoneList: [ 

									{ value: -300, label: 'Eastern Time'}, 

									{ value: -360, label: 'Central Time' }, 

									{ value: -420, label: 'Mountain Time' }, 

									{ value: -480, label: 'Pacific Time' } 

								],*/

					controlType: 'select',

					oneLine: true,

					start: {}, // start picker options

					end: {}, // end picker options	

					//addSliderAccess: true,

					//sliderAccessArgs: { touchonly: false },

					hourMin: 8,

					hourMax: 16,

					minDate: 1, 

					maxDate: "+2d",

				}

			);

			

			jQuery.timepicker.datetimeRange(

				

				Timeslot_2_start,

				Timeslot_2_end,

				{

					minInterval: (2000*60*60), // 1hr

					dateFormat: 'M dd, yy', 

					timeFormat: "h:mm tt",

					showTimezone: true,

					timezoneList: [ 

									{ value: -300, label: 'Eastern Time'}, 

									{ value: -360, label: 'Central Time' }, 

									{ value: -420, label: 'Mountain Time' }, 

									{ value: -480, label: 'Pacific Time' } 

								],

					controlType: 'select',

					oneLine: true,

					start: {}, // start picker options

					end: {}, // end picker options	

					//addSliderAccess: true,

					//sliderAccessArgs: { touchonly: false },

					hourMin: 8,

					hourMax: 16,

					minDate: 1, 

					maxDate: "+2d",

				}

			);

			

			jQuery.timepicker.datetimeRange(

				Timeslot_3_start,

				Timeslot_3_end,

				{

					minInterval: (2000*60*60), // 1hr

					dateFormat: 'M dd, yy', 

					timeFormat: "h:mm tt",

					showTimezone: true,

					timezoneList: [ 

									{ value: -300, label: 'Eastern Time'}, 

									{ value: -360, label: 'Central Time' }, 

									{ value: -420, label: 'Mountain Time' }, 

									{ value: -480, label: 'Pacific Time' } 

								],

					controlType: 'select',

					oneLine: true,

					start: {}, // start picker options

					end: {}, // end picker options	

					//addSliderAccess: true,

					//sliderAccessArgs: { touchonly: false },

					hourMin: 8,

					hourMax: 16,

					minDate: 1, 

					maxDate: "+2d",

				}

			);

		

		});

			

		</script>