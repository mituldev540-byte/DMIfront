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

<section class="content-header">
   <div class="row">
      <div class="col-md-6 text-left">
            <a href="{{url('employee/empbackup')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;">Add Backup</h3>
      </div>
   </div>
</section>

	<!-- Main content -->

	<section class="main-content">

<div class="container-fluid">

	<div class="panel">

		<div class="panel-body">

			<div class="panel-body-form">

					<?php 
						$getallhowtodo=DB::table('howtodos')->select('howtodoid')->get();
						?>

					<div class="col-md-12">			

						<form method="post" action="{{route('empbackup.store')}}" class="form-horizontal" id="content" name="content" enctype="multipart/form-data">

							{{csrf_field()}}

							<div class="form-group">
								<label class="control-label col-md-3">How To Do #  :<span style="color: red;"></span></label>
									<div class="col-lg-6 col-md-8">
											<select name="how_to_do" id="how_to_do" class="form-control">
											<option value="">Select How To Do ID  </option>
											@foreach ($getallhowtodo as $getallho)
												<option value="{{$getallho->howtodoid}}">{{$getallho->howtodoid}}</option>
											@endforeach
											</select>
									</div>
							</div>
							
							<div class="form-group">
							<label class="control-label col-md-3">Subject :<span style="color: red;"></span></label>
							<div class="col-lg-6 col-md-8">
								<input name="subject" type="text" id="subject" class="form-control" autocomplete="off" required><span class="text-danger" style="position: absolute;margin-left: 615px;margin-top: -17px;color: red;"></span>
							</div>
							 <div class="col-lg-1  namevalidation error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
						</div>	

						<div class="form-group">

							<label class="control-label col-md-3">Period :</label>

							<div class="col-lg-6 col-md-8">
								<select name="periodbackup" id="periodnewdata" class="form-control" required>
									<option value="">Select Period </option>
									<option value="30">30 Days</option>
									<option value="45">45 Days</option>
									<option value="60">60 Days</option>
									<option value="90">90 Days</option>
									<option value="120">120 Days</option>
									<option value="180">180 Days</option>
									<option value="365">365 Days</option>
								</select>
	

							</div>
							 <div class="col-lg-1 run_timevalidation error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

						</div>

						<div class="form-group">

							<label class="control-label col-md-3">Next Backup Date :</label>

							<div class="col-lg-6 col-md-8">

								<input name="nextbackupdate" type="text" id="nextbackupdate" class="form-control" autocomplete="off">			

							</div>
							 

						</div>

						
							
							<div class="card-footer">

								<div class="form-group">

									<label class="control-label col-md-5 hide_991"></label>

									<div class="col-md-12" style="display:flex;justify-content: center;">

										<input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save" style="padding:0px 0px !important;color:#fff !important; width: 78px !important; border-radius: 7px !important;margin-right:20px;">
										<a class="btn_new_cancel" href="{{url('employee/empbackup')}}" style="padding:0px 0px !important; width: 78px !important; border-radius: 7px !important;">Cancel</a> 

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