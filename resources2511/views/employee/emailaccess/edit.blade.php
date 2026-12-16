@extends('employee.employeelayouts.app')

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
                    <a href="{{url('employee/emailaccess')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
                </div>
            <div class="col-md-6 text-right">
                <h3 style="margin:0;">Email / Telephone Setup</h3>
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
					  
					@if ( session()->has('success') )
						<div class="box box-success">

							<div class="alert alert-success alert-dismissable">{{ session()->get('success') }}</div>
						</div>				
							@endif

							@if ( session()->has('error') )

							<div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>

					@endif  

					<div class="col-md-12">	
					
						<form method="post" action="{{route('emailaccess.update',$emailtelephone->id)}}" class="form-horizontal" id="content" name="content" enctype="multipart/form-data">

							{{csrf_field()}} {{method_field('PATCH')}}

							<div class="form-group{{ $errors->has('subject') ? ' has-error' : '' }}">

								<label class="control-label col-md-3">Name :</label>

								<div class="col-lg-6 col-md-8">

									<input name="name" type="type" id="name" value="{{$emailtelephone->name}}" class="form-control" autocomplete="off">

									@if ($errors->has('name'))

									<span class="help-block">

										<strong>{{ $errors->first('name') }}</strong>

									</span>

									@endif							

								</div>

							</div>	

							<div class="form-group{{ $errors->has('main_email') ? ' has-error' : '' }}">

								<label class="control-label col-md-3">Email :</label>

								<div class="col-lg-6 col-md-8">

									<input name="main_email" type="text" id="main_email"  value="{{$emailtelephone->main_email}}" class="form-control" autocomplete="off">			

								</div>

							</div>

							<div class="form-group{{ $errors->has('main_email') ? ' has-error' : '' }}">

								<label class="control-label col-md-3">Address :</label>

								<div class="col-lg-6 col-md-8">

									<input name="address" type="text" id="address"  value="{{$emailtelephone->address}}" class="form-control" autocomplete="off">			

								</div>

							</div>

							<div class="form-group{{ $errors->has('main_telephone') ? ' has-error' : '' }}">

								<label class="control-label col-md-3">Telephone :</label>

								<div class="col-lg-6 col-md-8">

									<input name="main_telephone" type="text" id="main_telephone" maxlength="10" value="{{$emailtelephone->main_telephone}}" class="form-control" autocomplete="off" placeholder="9999999999">			

								</div>

							</div>

							<div class="form-group{{ $errors->has('main_fax') ? ' has-error' : '' }}">

								<label class="control-label col-md-3">Fax :</label>

								<div class="col-lg-6 col-md-8">

									<input name="main_fax" type="text" id="main_fax"  value="{{$emailtelephone->main_fax}}" class="form-control" autocomplete="off">			

								</div>

							</div>
							
						</div>
						
							<div class="card-footer">

								<div class="form-group sc-btn">
									<div class="col-lg-6 col-md-8 col-md-offset-3" style="margin-top: 10px;">
										<div class="btn-box">
											<ul>
												<li><input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save" style="padding:0px 0px !important;color:#fff !important; width: 78px !important; border-radius: 7px !important;"></li>
												<li><a class="btn_new_cancel" href="{{url('employee/emailaccess')}}" style="padding:0px 0px !important; width: 78px !important; border-radius: 7px !important;">Cancel</a></li>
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



