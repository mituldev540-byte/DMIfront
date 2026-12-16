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

	section.content-header.page-title{

		margin-top: -14px !important;

	}

</style> 

<div class="main">
	<!-- Content Header (Page header) -->

	  <section class="content-header">
   <div class="row">
      <div class="col-md-6 text-left">
            <a href="{{url('Ganesh-Admin/startdate')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;">Edit Start Date</h3>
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

						<form method="post" action="{{route('startdate.update',$Referances->id)}}" class="form-horizontal" id="content" name="content" enctype="multipart/form-data">

							{{csrf_field()}} {{method_field('PATCH')}}

							<div class="form-group">

								<label class="control-label col-md-3">Service Name :</label>

								<div class="col-lg-6 col-md-8">

									<input name="servicename" type="type" id="servicename" value="{{$Referances->servicename}}" class="form-control">

								</div>

							</div>	

							<div class="form-group">
								<label class="control-label col-md-3">Period :</label>
								<div class="col-lg-6 col-md-8 Period">
									<select name="Period" type="text" id="Period" class="form-control" >
									<option value="">Select</option>
									<option value="Monthly" @if($Referances->Period=="Monthly") selected @endif>Monthly</option>
									<option value="Quarterly" @if($Referances->Period=="Quarterly") selected @endif>Quarterly</option>
									<option value="Half-Yearly" @if($Referances->Period=="Half-Yearly") selected @endif>Half-Yearly</option>
									<option value="Yearly" @if($Referances->Period=="Yearly") selected @endif>Yearly</option>
									<option value="One Time" @if($Referances->Period=="One Time") selected @endif>One Time</option>
									<option value="Annually" @if($Referances->Period=="Annually") selected @endif>Annually</option>
									</select>
								</div>
							</div>

							<div class="form-group">
								<label class="control-label col-md-3">Start Date :</label>
								<div class="col-lg-3 col-md-4 month">
									<select name="month" type="text" id="month" class="form-control" >
									<option value="">Select</option>
									<option value="Jan" @if($Referances->month=="Jan") selected @endif>Jan</option>
									<option value="Feb" @if($Referances->month=="Feb") selected @endif>Feb</option>
									<option value="Mar" @if($Referances->month=="Mar") selected @endif>Mar</option>
									<option value="Apr" @if($Referances->month=="Apr") selected @endif>Apr</option>
									<option value="May" @if($Referances->month=="May") selected @endif>May</option>
									<option value="Jun" @if($Referances->month=="Jun") selected @endif>Jun</option>
									<option value="Jul" @if($Referances->month=="Jul") selected @endif>Jul</option>
									<option value="Aug" @if($Referances->month=="Aug") selected @endif>Aug</option>
									<option value="Sep" @if($Referances->month=="Sep") selected @endif>Sep</option>
									<option value="Oct" @if($Referances->month=="Oct") selected @endif>Oct</option>
									<option value="Nov" @if($Referances->month=="Nov") selected @endif>Nov</option>
									<option value="Dec" @if($Referances->month=="Dec") selected @endif>Dec</option>
									</select>
								</div>
								<div class="col-lg-3 col-md-4">
									<input name="year" type="text" id="year" value="{{$Referances->year}}" class="form-control" >
								</div>
							</div>
							

							<div class="card-footer">

								<div class="form-group">
									<div class="col-lg-3 col-md-4 col-md-offset-3" >
										<div class="btn-box">
											<ul>
												<li><input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save" style="padding:0px 0px !important;color:#fff !important; width: 78px !important; border-radius: 7px !important;"></li>
												<li><a class="btn_new_cancel" href="{{url('Ganesh-Admin/rnd')}}" style="padding:0px 0px !important; width: 78px !important; border-radius: 7px !important;">Cancel</a> </li>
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
		$('#month').val('');
		$('#name').text('Year :');
	} else if(name == "Personal Property Tax (PPT)") {
		$('.month').hide();
		$('#month').val('');
		$('#name').text('Year :');
	}else if(name == "Personal Income Tax Return (PITR)") {
		$('.month').hide();
		$('#month').val('');
		$('#name').text('Year :');
	}  
	else if(name == "SOS") {
		$('.month').hide();
		$('#month').val('');
		$('#name').text('Year :');
	} else {
		$('.month').show();
		$('#name').text('Month / Year :');
	}
});

</script>
<script>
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
	}  
		else if(name == "SOS") {
		$('.month').hide();
		$('#name').text('Year :');
	} else {
		$('.month').show();
		$('#name').text('Month / Year :');
	}
</script>
@endsection()