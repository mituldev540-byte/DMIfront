@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')

<div class="main">

	<!-- Content Header (Page header) -->

	<section class="content-header">
   <div class="row">
      <div class="col-md-6 text-left">
            <a href="{{url('Ganesh-Admin/appointment_worktype')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;">Work Type</h3>
      </div>
   </div>
</section>

	<!-- Main content -->

	<div class="main-content">

	<div class="container-fluid">

		<div class="panel">

			<div class="panel-body">

				<div class="panel-body-form">

					<div class="col-md-12">	

							<form method="post" action="{{route('appointment_worktype.update',$worktype->id)}}" class="form-horizontal" id="businessname" name="businessname" enctype="multipart/form-data">

								{{csrf_field()}}{{method_field('PATCH')}}

								<div class="form-group">

									<label class="control-label col-md-4">Work Type:</label>

									<div class="col-lg-5 col-md-8">

										<input name="work_type" type="text" value="{{$worktype->worktype}}" id="work_type" class="form-control" value="" />

										@if ($errors->has('work_type'))

										<span class="help-block">

											<strong>{{ $errors->first('work_type') }}</strong>

										</span>

										@endif



									</div>

								</div>

								<div class="form-group">

									<label class="control-label col-md-4">Short Name :</label>

									<div class="col-lg-5 col-md-8">

										<input name="short_name" type="text" id="short_name" class="form-control" value="{{$worktype->short_name}}" />

									</div>

								</div>



								<div class="form-group {{ $errors->has('color') ? ' has-error' : '' }}">

									<label class="control-label col-md-4">Color :</label>

									<div class="col-md-2">

										<input type="color" id="myColor" value="{{$worktype->color}}" name="" class="form-control" onchange="myFunction()" style="padding:0px;border:1px solid;">

										<input type="hidden" id="colorText" name="color" value="{{$worktype->color}}" />

									</div>

									<div class="col-md-3">

										<h4 id="demo1"></h4>

									</div>

								</div>
								<div class="modal-footer">
									<div class="col-xs-12">
										<div class="btn-box">
											<ul>
												<li><input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important"></li>
												<li><a class="btn_new_cancel" href="{{url('Ganesh-Admin/appointment_worktype')}}" style="padding:0px !important; width:78px !important; height:26px !important">Cancel</a></li>
											</ul>
										</div>
									</div>
								</div>


								<!-- <div class="card-footer">
									<div class="col-md-offset-3 col-lg-5 col-md-8">
										<div class="btn-box">
											<ul>
												<li><input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important"></li>
												<li><a class="btn_new_cancel" href="{{url('Ganesh-Admin/appointment_worktype')}}" style="padding:0px !important; width:78px !important; height:26px !important">Cancel</a> </li>
											</ul>
										</div>
									</div>

									
								</div> -->

							</form>

						</div>

					</div>

				</div>

			</div>

		</div>

	</div>

	@endsection()