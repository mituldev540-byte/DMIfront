@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')
<!-- <div class="content-wrapper"> -->
	<!-- Content Header (Page header) -->


	<section class="content-header">
   <div class="row">
      <div class="col-md-6 text-left">
            <a href="{{url('Ganesh-Admin/servicetype')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;">New Service Type</h3>
      </div>
   </div>
</section>
	<!-- Main content -->
	<section class="main-content">

        <div class="container-fluid">

            <div class="panel">

                <div class="panel-body">

                    <div class="panel-body-form">

						<div class="col-md-12">		
						<form method="post" action="{{route('servicetype.store')}}" class="form-horizontal" id="businessname" name="businessname" enctype="multipart/form-data">
							{{csrf_field()}}
							<div class="form-group {{ $errors->has('servicetype') ? ' has-error' : '' }}">
								<label class="control-label col-md-4">Service Type :</label>
								<div class="col-lg-4 col-md-7">
									<select name="servicetype" class="form-control" id="servicetype">
										<option value="">Select</option>
										@foreach($service as $ser)
										<option value="{{$ser->id}}">{{$ser->service_name}}</option>
										@endforeach

									</select>
									@if ($errors->has('servicetype'))
									<span class="help-block">
										<strong>{{ $errors->first('servicetype') }}</strong>
									</span>
									@endif
								</div>
								<div class="col-lg-1 col-xs-1 purchase_estimate_date-asteriskservicetype error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
							</div>


							<div class="form-group {{ $errors->has('servicename') ? ' has-error' : '' }}">
								<label class="control-label col-md-4">Service Name :</label>
								<div class="col-lg-4 col-md-7">
									<input name="servicename" type="text" id="servicename" class="form-control" value="" />
									@if ($errors->has('servicename'))
									<span class="help-block">
										<strong>{{ $errors->first('servicename') }}</strong>
									</span>
									@endif
								</div>
								<div class="col-lg-1 col-xs-1 purchase_estimate_date-asteriskservicename error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
							</div>
						

						<div class="modal-footer">
							<div class="col-xs-12">
								<div class="btn-box">
									<ul>
										<li><input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save" style=""></li>
										<li><a class="btn_new_cancel" href="{{url('Ganesh-Admin/servicetype')}}" style="">Cancel</a></li>
									</ul>
								</div>
							</div>
						</div>

							<!-- <div class="card-footer">
								<div class="form-group">

									<div class="col-lg-5 col-md-8 col-md-offset-3"> 
										<div class="btn-box">
											<ul>
												<li><input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save" style="min-width: 60px;"></li>
												<li><a class="btn_new_cancel" href="{{url('Ganesh-Admin/servicetype')}}" style="min-width: 60px;">Cancel</a></li>
											</ul>
										</div>
									</div>									
								</div>
							</div> -->

						</form>
					</div>
				</div>
			</div>
		</div>
	</section>
      <script>
      	$('#servicetype').change(function(e) {
		$('.purchase_estimate_date-asteriskservicetype').hide();
	});
      	$('#servicename').keyup(function(e) {
		$('.purchase_estimate_date-asteriskservicename').hide();
	});
      </script>
	@endsection()