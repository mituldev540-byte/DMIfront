@extends('employee.employeelayouts.app')

@section('main-content')

<style>
.main-content {
	padding: 10px 0;
}
label.upload-box {
	background-color: #0f5387;
	padding: 7px !important;
	color: #fff !important;
	border-radius: 4px;
	cursor: pointer;
	position: relative;
}
label:has(> input[type="file"]) {
	color: #fff !important;
}
.upload-box:has(> input) {
	position: relative;
	width: 150px;
	margin-bottom: 0;
	margin-right: 10px;
	height: 32px;
	text-align: left !important;
	display: flex;
	align-items: center;
}
label.upload-box > input[type="file"] {
	position: absolute;
	top: 0;
	left: 0;
	width: 100%;
	height: 100%;
	z-index: 1;
	opacity: 0;
}
label.upload-box > input[type="file"] {
	position: absolute;
	top: 0;
	left: 0;
	width: 100%;
	height: 100%;
	z-index: 1;
	opacity: 0;
}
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


	/* === */

	.file-upload.btn.btn-primary.upload-btn {
		position: relative;
		width: 160px;
	}

	.file-upload.btn.btn-primary.upload-btn input {
		position: absolute;
		top: 0;
		left: 0;
		visibility: hidden;
		height: 100%;
		width: 100%;
	}
	@media (max-width:992px) {
	.form-group.file-group {
		display: flex;
	}
	}

</style> 

<div class="main">
	<!-- Content Header (Page header) -->


	  <section class="content-header">
   <div class="row">
      <div class="col-md-6 text-left">
            <a href="{{url('employee/empcomplaint')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;">Edit Complaint</h3>
      </div>
   </div>
</section>
	

	<!-- Main content -->

	<section class="main-content">

        <div class="container-fluid">

            <div class="">

                <div class="box box-success">

                    <div class="box-header">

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

						<form method="post" action="{{route('empcomplaint.update',$Referances->id)}}" class="form-horizontal" id="content" name="content" enctype="multipart/form-data">

							{{csrf_field()}} {{method_field('PATCH')}}

                            <div class="form-group">
							<label class="control-label col-md-4"> Date / Time :</label>
							<div class="col-md-3">
								<input name="date" type="text" id="date" class="form-control" readonly  value="{{date('M d-Y', strtotime($Referances->create_at))}}" />                                                           
							</div>
								<div class="col-md-2">
								<input name="date" type="text" id="date" class="form-control" readonly value="{{date('g:i a ', strtotime($Referances->create_at))}}" />                                                           
							</div>
						</div>

							<div class="form-group{{ $errors->has('subject') ? ' has-error' : '' }}">

								<label class="control-label col-md-4">Name :</label>

								<div class="col-lg-5 col-md-8">

									<input name="complain_from" type="type" id="complain_from" value="{{$Referances->complain_from}}" class="form-control" readonly autocomplete="off">

									@if ($errors->has('complain_from'))

									<span class="help-block">

										<strong>{{ $errors->first('complain_from') }}</strong>

									</span>

									@endif							

								</div>

							</div>	

							<div class="form-group{{ $errors->has('subject') ? ' has-error' : '' }}">

								<label class="control-label col-md-4">Subject :</label>

								<div class="col-lg-5 col-md-8">

									<input name="subject" type="text" id="subject"  value="{{$Referances->subject}}" class="form-control" readonly autocomplete="off">			

								</div>

							</div>
							
						<div class="form-group{{ $errors->has('note') ? ' has-error' : '' }}">

							<label class="control-label col-md-4">Status :</label>

							<div class="col-lg-5 col-md-8">

                           <select name="status" id="status" class="form-control">
                            <option value="">Select Status</option>
                            <option value="1" {{ $Referances->status == '1' ? 'selected' : '' }}>In Process</option>
                            <option value="2" {{ $Referances->status == '2' ? 'selected' : '' }}>Work Allocate</option>
                                                
                            </select>
							</div>

							</div>

							<div class="card-footer">

								<div class="form-group sc-btn">
									<div class="col-lg-6 col-md-8 col-md-offset-3" style="margin-top: 10px;">
										<div class="btn-box">
											<ul>
												<li><input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save" style="padding:0px 0px !important;color:#fff !important; width: 78px !important; border-radius: 7px !important;"></li>
												<li><a class="btn_new_cancel" href="{{url('employee/empcomplaint')}}" style="padding:0px 0px !important; width: 78px !important; border-radius: 7px !important;">Cancel</a></li>
											</ul>
										</div>
									</div>
								</div>
							</div>
						</form>

					</div>

				</div>

			</div>

		</div>

	</section>

	@endsection()
