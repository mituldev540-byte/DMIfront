@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')
@php
use Illuminate\Support\Facades\DB;

@endphp
<style>

	.form-check{width: 50%;float: left;}

	.add_rowbtn a {

		display: inline-block;

		float: right;

		font-size: 14px;

		color: #FFF;

		background: #e67300;

		padding: 4px 15px 6px;

		border: 1px solid #333;

	}

	/* section.content-header.page-title{

		margin-top: -14px !important;

	} */

</style> 

<div class="main">

	<!-- Content Header (Page header) -->

	
	<section class="page-title content-header">

        <span style="float:left;"><a style="color:#222 !important;font-size: 22px;font-weight : 600;margin:0;" class="" href="{{ url('Ganesh-Admin/Timelogout') }}">Index</a></span>
     		<h1>Timer Log out <span style="float:right;">View / Edit</span></h1>

    </section>

	<!-- Main content -->

	<section class="main-content">

        <div class="container-fluid">

            <div class="panel">

                <div class="panel-body">

                    <div class="panel-body-form">

			<div class="col-md-12">

				

					@if ( session()->has('success') )
						<div class="box box-success">

							<div class="alert alert-success alert-dismissable">{{ session()->get('success') }}</div>
						</div>				
							@endif

							@if ( session()->has('error') )

							<div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>

							
					@endif  

					<div class="col-md-12">		
						
						<form method="post" action="{{route('Timelogout.update',$Referances->id)}}" class="form-horizontal" id="content" name="content" enctype="multipart/form-data">

							{{csrf_field()}} {{method_field('PATCH')}}

							<div class="form-group">
								<label class="control-label col-md-3">Type  :<span style="color: red;"></span></label>
									<div class="col-lg-6 col-md-8">
									<select id="type" class="form-control" readyonly style="pointer-events:none; appearance:none;">
										<option value="">Select Type</option>
										<option value="Adminpanel" @if($Referances->type=='Adminpanel') selected @endif>Admin Panel</option>
										<option value="Employee" @if($Referances->type=='Employee') selected @endif>Employee Panel</option>
										<option value="MemberPanel" @if($Referances->type=='MemberPanel') selected @endif>Member Panel</option>
										<option value="AgentPanel" @if($Referances->type=='AgentPanel') selected @endif>Agent Panel</option>
									</select>
									</div>
							</div>

							<div class="form-group{{ $errors->has('subject') ? ' has-error' : '' }}">

								<label class="control-label col-md-3">Time :</label>

								<div class="col-lg-6 col-md-6">

								<input type="text" name="time" id="etime" class="form-control" value="{{$Referances->time}}" placeholder="Time" >						

								</div>
								<div class="col-lg-3 col-md-2">HH:MM:SS
                            </div>

							</div>	
							
							<div class="card-footer">

								<div class="form-group">

									<label class="control-label col-md-5 hide_991"></label>

									<div class="col-md-4" style="display:flex; gap: 7px;">

										<input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save" style="padding:0px 0px !important;color:#fff !important; width: 78px !important; border-radius: 7px !important;margin-right:20px;">
										<a class="btn_new_cancel" href="{{url('Ganesh-Admin/Timelogout')}}" style="padding:-1px 0px !important; width: 78px !important; border-radius: 7px !important;">Cancel</a> 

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


	$('#periodnewdata').change(function(e) {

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
