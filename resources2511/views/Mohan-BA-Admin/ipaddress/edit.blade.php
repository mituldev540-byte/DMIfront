@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')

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


</style> 

<div class="main">

	<!-- Content Header (Page header) -->

	
	<section class="page-title content-header">

        <span style="float:left;"><a style="color:#222 !important;font-size: 22px;font-weight : 600;margin:0;" class="" href="{{url('Ganesh-Admin/ipaddress')}}">Index</a></span>
     		<h1>IP Address <span style="float:right;">View / Edit</span></h1>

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
					
						<form method="post" action="{{route('ipaddress.update',$ipaddress->id)}}" class="form-horizontal" id="content" name="content" enctype="multipart/form-data">

							{{csrf_field()}} {{method_field('PATCH')}}

							<div class="form-group">
								<label class="control-label col-md-3">Name :<span style="color: red;"></span></label>
									<div class="col-lg-6 col-md-8">
									<input class="form-control" type="text" name="name" id="name" value="{{ $ipaddress->name }}">
									</div>
							</div>

							<div class="form-group">
								<label class="control-label col-md-3">IP Address :<span style="color: red;"></span></label>
									<div class="col-lg-6 col-md-8">
									<input type="text" class="form-control" name="ip_address" id="ip_address" value="{{ $ipaddress->ip_address }}">
									</div>
							</div>

							<div class="form-group">
								<label class="control-label col-md-3">Status :<span style="color: red;"></span></label>
									<div class="col-lg-6 col-md-8">
									<select type="text" class="form-control" name="status" id="status">
										<option value="">--Select--</option>
										<option value="1" @if($ipaddress->status == '1') selected @endif>
											Active
										</option>
										<option value="2" @if($ipaddress->status == '2') selected @endif>
											InActive
										</option>
									</select>
									</div>
							</div>

							
							<div class="card-footer">

								<div class="form-group">

									<label class="control-label col-md-5 hide_991"></label>

									<div class="col-md-4" style="display:flex; gap: 12px;">

										<input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save" style="padding:0px 0px !important;color:#fff !important; width: 78px !important; border-radius: 7px !important;margin-right:20px;">
										<a class="btn_new_cancel" href="{{url('Ganesh-Admin/ipaddress')}}" style="padding:-1px 0px !important; width: 78px !important; border-radius: 7px !important;">Cancel</a> 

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