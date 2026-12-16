@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')

<style>

	.form-check{width: 50%;float: left;}

</style>
<div class="main">

	<!-- Content Header (Page header) -->
	<section class="content-header">
   <div class="row">
      <div class="col-md-6 text-left">
            <a href="{{url('Ganesh-Admin/startdate')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;">Start Date</h3>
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


						<form method="post" action="{{route('startdate.store')}}" class="form-horizontal" id="content" name="content" enctype="multipart/form-data">

							{{csrf_field()}}

							<div class="form-group">
							<label class="control-label col-md-3">Service Name : </label>
							<div class="col-lg-6 col-md-8">
								<input name="servicename" type="text" id="servicename" class="form-control" >
								</div>
							</div>	

							<div class="form-group">
								<label class="control-label col-md-3">Period :</label>
								<div class="col-lg-6 col-md-8 Period">
									<select name="Period" type="text" id="Period" class="form-control" >
									<option value="">Select</option>
									<option value="Monthly">Monthly</option>
									<option value="Quarterly">Quarterly</option>
									<option value="Half-Yearly">Half-Yearly</option>
									<option value="Yearly">Yearly</option>
									<option value="One Time">One Time</option>
									<option value="Annually">Annually</option>
									</select>
								</div>
							</div>
							<div class="form-group">
								<label class="control-label col-md-3">Start Date :</label>
								<div class="col-lg-3 col-md-4 month">
									<select name="month" type="text" id="month" class="form-control" >
									<option value="">Select</option>
									<option value="Jan">Jan</option>
									<option value="Feb">Feb</option>
									<option value="Mar">Mar</option>
									<option value="Apr">Apr</option>
									<option value="May">May</option>
									<option value="Jun">Jun</option>
									<option value="Jul">Jul</option>
									<option value="Aug">Aug</option>
									<option value="Sep">Sep</option>
									<option value="Oct">Oct</option>
									<option value="Nov">Nov</option>
									<option value="Dec">Dec</option>
									</select>
								</div>
								<div class="col-lg-3 col-md-4">
									<input name="year" type="text" id="year" class="form-control" Placeholder="Year">
								</div>
							</div>	
					
							

							<div class="card-footer">

								<div class="form-group">
									<div class="col-lg-6 col-md-8 col-md-offset-3" >
										<div class="btn-box">
											<ul>
												<li><input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save" style="padding:0px 0px !important;color:#fff !important; width: 78px !important; border-radius: 7px !important;"></li>
												<li><a class="btn_new_cancel" href="{{url('Ganesh-Admin/startdate')}}" style="padding:0px 0px !important; width: 78px !important; border-radius: 7px !important;">Cancel</a> </li>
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

	<!--</div>-->

	<script>
	$('#servicename').on('change', function() {
		var name = $('#servicename').val();

		if(name == "Business Income Tax Return (BITR)"){
			$('.month').hide();
			$('#name').text('Year :');
		} else if(name == "Personal Property Tax (PPT)") {
		    $('.month').hide();
			$('#name').text('Year :');
		}else if(name == "Personal Income Tax Return (PITR)") {
		    $('.month').hide();
			$('#name').text('Year :');
		} else if(name == "SOS") {
		    $('.month').hide();
			$('#name').text('Year :');
		} else {
		    $('.month').show();
			$('#name').text('Month / Year :');
		}
	});

	</script>
@endsection()