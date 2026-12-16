@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')

<!-- MAIN -->

<style type="text/css">

    .has-error .form-control {

        border-color: #fb3b37;

    }

    .has-error .help-block {

       color: #fb3b37;

    }

    .error{

        color: #fb3b37 !important;

        font-weight: 700 !important;

        text-align: left !important;

    }

    .error.form-control {

        border-color: #fb3b37;

    }
    .main-content {
        padding: 10px 0;
    }
</style>




    <section class="content-header">
   <div class="row">
      <div class="pull-left" style="padding-left:15px;">
            <a href="{{url('Ganesh-Admin/bannedemail')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;">Edit Email Extention</h3>
      </div>
   </div>
</section>

<div class="main">

	<div class="main-content">

		<div class="container-fluid">

			<div class="panel">

				<div class="panel-heading">

					<div class="box-header">			

						<form method="post" action="{{route('bannedemail.update',$banned_email->id)}}" class="form-horizontal" id="content" name="content" enctype="multipart/form-data">

							{{csrf_field()}} {{method_field('PATCH')}}

							<div class="form-group{{ $errors->has('extention') ? ' has-error' : '' }}">

								<label class="control-label col-md-3">Extention : <span class="star-required"></span></label>

								<div class="col-lg-5 col-md-8">

									<input name="extention" type="type" id="extention" value="{{$banned_email->extention}}" class="form-control">

									@if ($errors->has('extention'))

									<span class="help-block">

										<strong>{{ $errors->first('extention') }}</strong>

									</span>

									@endif							

								</div>

							</div>	</div>  

							<div class="modal-footer" >
								<div class="col-xs-12">
                                    <div class="btn-box">
                                        <ul>
                                            <li><input class="btn_new_save" type="submit" name="submit" value="Save"></li>
                                            <li><a class="btn_new_cancel" href="{{url('Ganesh-Admin/bannedemail')}}">Cancel</a></li>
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

@endsection()