@extends('employee.employeelayouts.app')

@section('main-content')
@php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
@endphp
<style>

	.form-check{width: 50%;float: left;}

</style>

<div class="main">

	<!-- Content Header (Page header) -->


	<section class="page-title content-header">

        <span style="float:left;"><a style="color:#222 !important;font-size: 22px;font-weight : 600;margin:0;" class="" href="https://domyinsurance.com/live/employee/empTimelogout">Index</a></span>
     		<h1>Timer Log out <span style="float:right;">View / Add</span></h1>

    </section>

	<!-- Main content -->

	<section class="main-content">

                  <div class="container-fluid">
          
                      <div class="panel">
          
                          <div class="panel-body">
          
                              <div class="panel-body-form">
          
                            <div class="col-md-12">			
						<?php 
							// Fetch all logout timer records
							$usedTypes = DB::table('Timer_Log_out')->pluck('type')->toArray(); // Assuming 'type' column exists

							// Define available options
							$options = [
								'Adminpanel' => 'Admin Panel',
								'Employee' => 'Employee Panel',
								'MemberPanel' => 'Member Panel',
								'AgentPanel' => 'Agent Panel',
							];

							// Filter options: remove already used types
							$availableOptions = array_diff_key($options, array_flip($usedTypes));
							?>
						<form method="post" action="{{route('empTimelogout.store')}}" class="form-horizontal" id="content" name="content" enctype="multipart/form-data">

							{{csrf_field()}}	

							<div class="form-group">
								<label class="control-label col-md-3">Type  :<span style="color: red;"></span></label>
									<div class="col-lg-6 col-md-8">
										<select name="type" id="how_to_do" class="form-control">
										<option value="">Select Type</option>
										<?php foreach ($availableOptions as $value => $label): ?>
											<option value="<?= htmlspecialchars($value) ?>"><?= htmlspecialchars($label) ?></option>
										<?php endforeach; ?>
									</select>
									</div>
							</div>
							<div class="form-group">
								<label class="control-label col-md-3">Time :<span style="color: red;"></span></label>
								<div class="col-lg-6 col-md-6">
								<input type="text" name="time" id="etime" class="form-control" value="" placeholder="Time" >
									
									</div>	
									<div class="col-lg-3 col-md-2">HH:MM:SS
									</div>
							<div class="card-footer">

								<div class="form-group">

									<label class="control-label col-md-5 hide_991"></label>

									<div class="col-md-12" style="display:flex;justify-content: center;">

										<input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save" style="padding:0px 0px !important;color:#fff !important; width: 78px !important; border-radius: 7px !important;margin-right:20px;">
										<a class="btn_new_cancel" href="{{url('employee/empTimelogout')}}" style="padding:-1px 0px !important; width: 78px !important; border-radius: 7px !important;">Cancel</a> 

									</div>

									<div class="col-xs-2" style="width:155px;">

										

									</div>

								</div>

							</div>



						</form>

					</div>

				</div>

			</div>

		</div>

	</section>

	<!--</div>-->

<script>

$('#etime').on('input', function () {
    var time = $(this).val().replace(/[^0-9]/g, ''); // Remove non-numeric characters

    if (time.length >= 5) {
        var rawHours = time.slice(0, -4); // Extract first part (hours)
        var rawMinutes = time.slice(-4, -2); // Extract next two digits (minutes)
        var rawSeconds = time.slice(-2); // Extract last two digits (seconds)

        var hours = parseInt(rawHours) || 0;
        var minutes = parseInt(rawMinutes) || 0;
        var seconds = parseInt(rawSeconds) || 0;

        // Convert overflow seconds into minutes
        if (seconds >= 60) {
            minutes += Math.floor(seconds / 60); 
            seconds = seconds % 60; 
        }

        // Convert overflow minutes into hours
        if (minutes >= 60) {
            hours += Math.floor(minutes / 60); 
            minutes = minutes % 60; 
        }

        // Ensure valid ranges
        if (hours > 23) hours = 23;
        if (minutes > 59) minutes = 59;
        if (seconds > 59) seconds = 59;

        // Format and set value
        $(this).val(
            hours.toString().padStart(2, '0') + ':' +
            minutes.toString().padStart(2, '0') + ':' +
            seconds.toString().padStart(2, '0')
        );
    }
});

/* $('#etime').on('input', function () {
	var time = $(this).val().replace(/[^0-9]/g, ''); // Remove non-numeric characters

	if (time.length >= 3) {
		var rawHours = time.slice(0, -2); // Extract first part (hours)
		var rawMinutes = time.slice(-2); // Extract last two digits (minutes)

		var hours = parseInt(rawHours) || 0;
		var minutes = parseInt(rawMinutes) || 0;

		// Convert overflow minutes into hours
		if (minutes >= 60) {
			hours += Math.floor(minutes / 60); // Add extra hours
			minutes = minutes % 60; // Keep remaining minutes
		}

		// Ensure valid ranges
		if (hours > 23) hours = 23; // Max 23 hours
		if (minutes > 59) minutes = 59; // Max 59 minutes

		// Format and set value
		$(this).val(hours.toString().padStart(2, '0') + ':' + minutes.toString().padStart(2, '0'));
	}
}); */

	$('#subject').keyup(function(e) {
        $('.namevalidation').hide();
    });
	$('#periodnewdata').change(function(e) {

        $('.run_timevalidation').hide();

		var daysToAdd = parseInt(this.value); // Get the selected value (e.g., 30, 45, etc.)
        var currentDate = new Date(); // Get today's date
        currentDate.setDate(currentDate.getDate() + daysToAdd); // Add the selected number of days

        // Format the date to YYYY-MM-DD for the date input field
        var year = currentDate.getFullYear();
        var month = String(currentDate.getMonth() + 1).padStart(2, '0'); // Month is 0-based
        var day = String(currentDate.getDate()).padStart(2, '0');

        // Set the value of the date input field
        document.getElementById('nextbackupdate').value = `${month}/${day}/${year}`;
    });

</script>
@endsection()