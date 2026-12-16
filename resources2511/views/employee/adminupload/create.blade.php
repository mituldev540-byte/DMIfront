@extends('employee.employeelayouts.app')
@section('main-content')
@php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
@endphp
<style type="text/css">
	.form-control::placeholder {
		color: #777;
	}

	.sub_label {
		display: block;
		font-size: 13px;
		padding: 2px 5px 0 0;
		color: #000;
		margin: 15px 0;
	}

	@media (max-width:991px) {
		.form-tab label {
			padding-left: 15px;
		}
	}

	@media (max-width: 480px) {
		.form-tab {
			margin-bottom: 0px;
		}
	}
</style>

<div class="main">
	<!-- MAIN CONTENT -->

	<section class="content-header">
   <div class="row">
      <div class="col-md-6 text-left">
            <a href="{{url('/employee/empadminupload')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;">Add Upload</h3>
      </div>
   </div>
</section>

	<div class="main-content">
		<div class="container-fluid">

			<div class="panel">
				<div class="panel-body">
					<div class="panel-body-form">
						<div class="col-md-12">

							<form method="post" action="{{route('empadminupload.store')}}" class="form-horizontal" id="businessname" name="businessname" enctype="multipart/form-data">
								{{csrf_field()}}
								<div class="form-tab {{ $errors->has('user_type') ? ' has-error' : '' }}">
									<label class="col-md-3">User Type :</label>
									<div class="col-lg-6 col-md-8">
										<select name="user_type" type="text" id="user_type" class="form-control">
											<option value=""> Select</option>
											<option value="Customer">Customer</option>
											<option value="Agent">Agent</option>
											<option value="Employee">Employee</option>
											<option value="Admin">Admin</option>
										</select>
										@if ($errors->has('user_type'))
										<span class="help-block">
											<strong>{{ $errors->first('user_type') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<div class="form-tab {{ $errors->has('upload_name') ? ' has-error' : '' }}">
									<label class="col-md-3">Upload Name :</label>
									<div class="col-lg-6 col-md-8">
										<select name="upload_name" type="text" id="upload_name" class="form-control" value="">
											<option value=""> Select</option>
											<option value="SOS Certificate"> SOS Certificate</option>
											<option value="SOS-AOI"> SOS-AOI</option>

											<option value="CERTIFICATE OF ORGANIZATION"> CERTIFICATE OF ORGANIZATION</option>
											<option value="ARTICLES OF ORGANIZATION">ARTICLES OF ORGANIZATION</option>
											<option value="{{ Auth::user()->id}}">Business License {{ Auth::user()->business_license_jurisdiction}} {{ Auth::user()->business_license}} </option>
											@foreach($admin_professional as $admin_pr)
											<option value="{{$admin_pr->pro_id}}">Professional License {{$admin_pr->profession}} {{$admin_pr->profession_state}} </option>
											@endforeach
										</select>
										@if ($errors->has('upload_name'))
										<span class="help-block">
											<strong>{{ $errors->first('upload_name') }}</strong>
										</span>
										@endif
									</div>
								</div>


								<div class="form-tab {{ $errors->has('upload') ? ' has-error' : '' }}">
									<label class="col-md-3">Upload :</label>
									<div class="col-lg-6 col-md-8">
										<input type="file" name="upload" id="upload" class="form-control" />

										@if ($errors->has('upload'))
										<span class="help-block">
											<strong>{{ $errors->first('upload') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<div class="form-tab {{ $errors->has('licence_period') ? ' has-error' : '' }}">
									<label class="col-md-3">Renewal :</label>
									<div class="col-lg-6 col-md-8">
										<div class="row">
											<div class="col-md-4">
												<input type="text" name="licence_period" id="licence_period" class="form-control quantity" value="" placeholder="Renewal Year" />
												@if ($errors->has('licence_period'))
												<span class="help-block">
													<strong>{{ $errors->first('licence_period') }}</strong>
												</span>
												@endif

											</div>
										</div>
									</div>
									<!-- <div class="col-md-2">
										<div class="row">
											<span style="margin-top: 6px;display: inline-block;">Year</span>
										</div>
									</div> -->
								</div>
								<div class="form-tab {{ $errors->has('expired_date') ? ' has-error' : '' }}" id="sandbox">
									<label class="col-md-3">Renewal Date :</label>
									<div class="col-lg-6 col-md-8">
										<div class="row">
											<div class="col-md-4">
												<input type="text" name="expired_date" id="expired_date" class="form-control" value="" placeholder="Expired Date" />
												@if ($errors->has('expired_date'))
												<span class="help-block">
													<strong>{{ $errors->first('expired_date') }}</strong>
												</span>
												@endif
											</div>
										</div>
									</div>
								</div>
								<div class="form-tab {{ $errors->has('reminder') ? ' has-error' : '' }}">
									<label class="col-md-3" style="margin-top: 16px;">Days :</label>
									<div class="col-lg-6 col-md-8">
										<div class="row">

											<div class="col-md-4">
												<span>Reminder</span>
												<input type="text" name="reminder" id="reminder" class="form-control quantity" />
												@if ($errors->has('reminder'))
												<span class="help-block">
													<strong>{{ $errors->first('reminder') }}</strong>
												</span>
												@endif
											</div>
											<div class="col-md-4">
												<span>Notification</span>
												<input type="text" name="notification" id="notification" class="form-control quantity" />
												@if ($errors->has('notification'))
												<span class="help-block">
													<strong>{{ $errors->first('notification') }}</strong>
												</span>
												@endif
											</div>
											<div class="col-md-4">
												<span>Warning</span>
												<input type="text" name="warning" id="warning" class="form-control quantity" />
												@if ($errors->has('warning'))
												<span class="help-block">
													<strong>{{ $errors->first('warning') }}</strong>
												</span>
												@endif
											</div>

										</div>
									</div>

								</div>
								<div class="form-tab">
									<label class="col-md-3">Website Link :</label>
									<div class="col-lg-6 col-md-8">
										<input type="text" name="website_link" id="website_link" class="form-control" value="" placeholder="Website Link" />
										<p><span class="sub_label">This is for Renewal Website Link:</span></p>
									</div>

								</div>
								<div class="form-tab" style="margin-top:10px">
									<label class="col-md-3">Name :</label>
									<div class="col-lg-6 col-md-8">
										<input type="text" name="name" id="name" class="form-control" value="" placeholder="Name" />
									</div>
								</div>
								<div class="form-tab">
									<label class="col-md-3">Main Website :</label>
									<div class="col-lg-6 col-md-8">
										<input type="text" name="main_website" id="main_website" class="form-control" value="" placeholder="Main Website" />
									</div>
								</div>
								<div class="form-tab">
									<label class="col-md-3">Telephone :</label>
									<div class="col-lg-6 col-md-8">
										<div class="row">
											<div class="col-md-4">
												<input type="text" name="telephone" id="telephone" class="form-control" value="" placeholder="Telephone" />
											</div>
										</div>
									</div>
								</div>
								<div class="form-tab-button">
									<div class="col-xs-12">
										<div class="btn-box">
											<ul>
												<li><button type="submit" class="btn_new_save" name="submit">Save</button></li>
												<li><a href="{{url('/employee/empadminupload')}}" class="btn_new_cancel"> Cancel </a></li>
											</ul>
										</div>
									</div>
								</div>

							</form>
						</div>
					</div>
				</div>
			</div>

		</div>
	</div>
</div>


<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/css/bootstrap-datepicker3.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/js/bootstrap-datepicker.min.js"></script>

<script>
	$("#telephone").mask("(999) 999-9999");
	var date = new Date();
	var today = new Date(date.getFullYear(), date.getMonth(), date.getDate());

	var optSimple = {
		format: 'dd-M',
		todayHighlight: true,
		orientation: 'bottom right',
		autoclose: true,
		container: '#sandbox'
	};

	var optComponent = {
		format: 'dd-M',
		container: '#datePicker',
		orientation: 'auto top',
		todayHighlight: true,
		autoclose: true
	};

	// SIMPLE
	$('#expired_date').datepicker(optSimple);

	// COMPONENT
	$('#datePicker').datepicker(optComponent);

	// ===================================

	$('#datepicker1').datepicker({
		format: "mm : dd : yyyy",
		todayHighlight: true,
		autoclose: true,
		container: '#box1',
		orientation: 'top right'
	});

	$('#datepicker2').datepicker({
		format: 'mm \\ dd \\ yyyy',
		todayHighlight: true,
		autoclose: true,
		container: '#box2',
		orientation: 'top right'
	});

	$('#datepicker1, #datepicker2, #simple, #datePicker').datepicker('setDate', today);
</script>

@endsection()