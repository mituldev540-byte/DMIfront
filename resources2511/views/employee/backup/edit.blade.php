@extends('employee.employeelayouts.app')

@section('main-content')
@php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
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

	section.content-header.page-title{

		margin-top: -14px !important;

	}

</style> 

<div class="main">
	<!-- Content Header (Page header) -->


	  <section class="content-header">
   <div class="row">
      <div class="col-md-6 text-left">
            <a href="{{url('employee/empbackup')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;">Edit Backup</h3>
      </div>
   </div>
</section>


	<!-- Main content -->

	<section class="main-content">

   <div class="container-fluid">

       <div class="panel">

           <div class="panel-body">

               <div class="panel-body-form">

          @if ( session()->has('success') )
             <div class="box box-success">

                <div class="alert alert-success alert-dismissable">{{ session()->get('success') }}</div>
             </div>				
                @endif

                @if ( session()->has('error') )

                <div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>
          @endif  
          <div class="col-md-12">			
					<?php 
						$getallhowtodo=DB::table('howtodos')->select('howtodoid')->get();
						?>
						<form method="post" action="{{route('empbackup.update',$Referances->id)}}" class="form-horizontal" id="content" name="content" enctype="multipart/form-data">

							{{csrf_field()}} {{method_field('PATCH')}}

							<div class="form-group">
								<label class="control-label col-md-3">How To Do #  :<span style="color: red;"></span></label>
									<div class="col-lg-6 col-md-8">
											<select name="how_to_do" id="how_to_do" class="form-control">
											<option value="">Select How To Do ID  </option>
											@foreach ($getallhowtodo as $getallho)
												<option value="{{$getallho->howtodoid}}" @if($Referances->how_to_do==$getallho->howtodoid) selected @endif>{{$getallho->howtodoid}}</option>
											@endforeach
											</select>
									</div>
							</div>

							<div class="form-group{{ $errors->has('subject') ? ' has-error' : '' }}">

								<label class="control-label col-md-3">Subject :</label>

								<div class="col-lg-6 col-md-8">

									<input name="subject" type="type" id="subject" value="{{$Referances->subject}}" class="form-control" autocomplete="off">

									@if ($errors->has('subject'))

									<span class="help-block">

										<strong>{{ $errors->first('subject') }}</strong>

									</span>

									@endif							

								</div>

							</div>	

							<div class="form-group{{ $errors->has('regarding') ? ' has-error' : '' }}">

								<label class="control-label col-md-3">Period :</label>

								<div class="col-lg-6 col-md-8">

										<select name="periodbackup" id="periodnewdata" class="form-control" required>
											<option value="">Select Period </option>
											<option value="30" @if($Referances->period=='30') selected @endif>30 Days</option>
											<option value="45" @if($Referances->period=='45') selected @endif>45 Days</option>
											<option value="60" @if($Referances->period=='60') selected @endif>60 Days</option>
											<option value="90" @if($Referances->period=='90') selected @endif>90 Days</option>
											<option value="120" @if($Referances->period=='120') selected @endif>120 Days</option>
											<option value="180" @if($Referances->period=='180') selected @endif>180 Days</option>
											<option value="365" @if($Referances->period=='365') selected @endif>365 Days</option>
										</select>	

								</div>

							</div>
							<div class="form-group{{ $errors->has('description') ? ' has-error' : '' }}">
								<label class="control-label col-md-3">Next Backup Date:</label>
								<div class="col-lg-6 col-md-8">
										
									<input name="nextbackupdate" type="text" id="nextbackupdate" value="<?php 
										$date = new DateTime($Referances->nextbackupdate);
											echo $date->format('m/d/Y');
										?>" class="form-control" autocomplete="off">			
								</div>
							</div>
						
						
							<div class="card-footer">

								<div class="form-group">

									<label class="control-label col-md-5 hide_991"></label>

									<div class="col-md-4" style="display:flex;">

										<input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save" style="padding:0px 0px !important;color:#fff !important; width: 78px !important; border-radius: 7px !important;margin-right:20px;">
										<a class="btn_new_cancel" href="{{url('employee/empbackup')}}" style="padding:0px 0px !important; width: 78px !important; border-radius: 7px !important;">Cancel</a> 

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
