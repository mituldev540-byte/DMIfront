@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
<style>
    .main-content {
        padding: 10px 0;
    }
</style>
<div class="main">
	<!-- MAIN CONTENT -->

	<section class="content-header">
   	<div class="row">
      <div class="pull-left" style="padding-left:15px;">
            <a href="{{url('Ganesh-Admin/position')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;">Add Position</h3>
      </div>
   </div>
</section>
	<div class="main-content">
		<div class="container-fluid">

			<div class="panel">

				<div class="panel-heading">
					<div class="box-header">
						<div class="col-md-12">

							<form method="post" action="{{route('position.store')}}" class="form-horizontal" id="positionname" name="positionname" enctype="multipart/form-data">
								{{csrf_field()}}

								<div class="form-group {{ $errors->has('position') ? ' has-error' : '' }}">
									<label class="control-label col-md-4">Position Name :</label>
									<div class="col-md-4">
										<input name="position" type="text" id="position" class="form-control" value="" /> @if ($errors->has('position'))
										<span class="help-block">
											<strong>{{ $errors->first('position') }}</strong>
										</span>
										@endif
									</div>
									<div class="col-lg-1 purchase_estimate_date-asteriskposition error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
								</div>
								</div>
								</div>
								<div class="modal-footer"style="padding-bottom:0;">
									<div class="col-xs-12">
										<div class="btn-box">
											<ul>
												<li><input class="btn_new_save" type="submit" name="submit" value="Add"></li>
												<li><a class="btn_new_cancel" href="{{url('Ganesh-Admin/position')}}" style="padding:0px 0px !important; width: 78px !important; border-radius: 7px !important;">Cancel</a> </li>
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
<script>
	$('#position').keyup(function(e) {
		$('.purchase_estimate_date-asteriskposition').hide();
	});
    
</script>
@endsection()
<style>
	input.btn.btn-primary.icon-btn {
		border: 0.6px solid #0F2A70 !important;
		border-radius: 11px !important;
		background: linear-gradient(180deg, #9DD7FF 0%, #426BB3 100%) !important;
	}

	.btn-primary {
		border: 0.6px solid #0F2A70;
		background: linear-gradient(180deg, #9DD7FF 0%, #426BB3 100%);
	}
</style>