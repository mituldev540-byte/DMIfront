@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')

<style>

	.form-check{width: 50%;float: left;}

</style>

<div class="main">

	<!-- Content Header (Page header) -->


	<section class="page-title content-header">

        <span style="float:left;"><a style="color:#222 !important;font-size: 22px;font-weight : 600;margin:0;" class="" href="{{ route('ipaddress.index') }}">Index</a></span>
     		<h1>IP Address<span style="float:right;">View / Add</span></h1>

    </section>

	<!-- Main content -->

	<section class="main-content">

        <div class="container-fluid">

            <div class="panel">

                <div class="panel-body">

                    <div class="panel-body-form">

						<div class="col-md-12">				
						
						<form method="post" action="{{route('ipaddress.store')}}" class="form-horizontal" id="content" name="content" enctype="multipart/form-data">

							{{csrf_field()}}	

							<div class="form-group">
								<label class="control-label col-md-3">Name :<span style="color: red;"></span></label>
									<div class="col-lg-6 col-md-8">
										<input type="text" name="name" id="name" class="form-control" required/>
									</div>
							</div>

							<div class="form-group">
								<label class="control-label col-md-3">IP Address :<span style="color: red;"></span></label>
									<div class="col-lg-6 col-md-8">
										<input class="form-control" type="text" name="ip_address" id="ip_address" required>
								        <input class="form-control" type="hidden" name="status" value="1">
									</div>
							</div>
							
							<div class="card-footer">

								<div class="form-group">

									<label class="control-label col-md-5 hide_991"></label>

									<div class="col-md-12" style="display:flex;justify-content: center; gap: 12px;">

										<input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save" style="padding:0px 0px !important;color:#fff !important; width: 78px !important; border-radius: 7px !important;margin-right:20px;">
										<a class="btn_new_cancel" href="{{url('Ganesh-Admin/ipaddress')}}" style="padding:-1px 0px !important; width: 78px !important; border-radius: 7px !important;">Cancel</a> 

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

@endsection()