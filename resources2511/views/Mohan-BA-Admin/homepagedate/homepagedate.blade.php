@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')
@php
use Illuminate\Support\Facades\URL;
 
@endphp
<style>
	.main-content {
		padding: 10px 0;
	}
</style>
<div class="main">

	<!-- Content Header (Page header) -->

	<section class="content-header">

		<h1 class="panel-title">Home Page Date</h1>

	</section>

	<!-- Main content -->

	<section class="main-content">

        <div class="container-fluid">

            <div class="panel">

                <div class="panel-body">

                    <div class="">

						<div class="col-md-12">


						<form method="post" action="{{route('Homepagedate.store')}}" class="form-horizontal" id="content" name="content" enctype="multipart/form-data">

							{{csrf_field()}}

							    <div class="form-tab">

									<label class="col-md-5 control-label"> Home page date:</label>

									<div class="col-md-2" style="min-width: 150px;">

										<input class="form-control datepicker" value="{{$Referance->home_page_date ?? ''}}" placeholder="Home page date" name="home_page_date" id="home_page_date" style="text-align:center;">

										@if ($errors->has('home_page_date'))

											<span class="help-block">

											<strong>{{ $errors->first('home_page_date') }}</strong>

											</span>

										@endif

									</div>

								</div>						
						    <div class="card-footer">

								<div class="form-group  file-group">

									<label class="control-label col-md-5 hide_991"></label>

									<div class="col-xs-2" style="width:90px;">
									
										<input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save" style="margin: 0;padding:0px 0px !important;color:#fff !important; width: 78px !important; border-radius: 7px !important;margin-top: 10px !important;">

									</div>

									<div class="col-xs-2" style="width:155px;">

										<a class="btn_new_cancel" href="{{url('Mohan-BA-Admin/homepagedate')}}" style="margin: 0;padding:0px 0px !important; width: 78px !important; border-radius: 7px !important;margin-top: 10px !important;">Cancel</a> 

									</div>

								</div>

							</div>
						
						</form>

					</div>

				</div>

			</div>

		</div>

	</section>

	<!--</div>-->.

<script type="text/javascript" src="https://cdn.jsdelivr.net/bootstrap.wizard/1.3.2/jquery.bootstrap.wizard.min.js"></script>

      <script type="text/javascript" src="{{URL::asset('public/frontcss/js/bootstrap.validation.min.js')}}"></script>

<script type="text/javascript" src="{{URL::asset('public/frontcss/js/bootstrapvalidator.min.js')}}"></script>


<script type="text/javascript">

   


      $(document).on('focus', '.datepicker', function() {

         $(this).datepicker({

            format: 'mm/dd/yyyy',

            todayHighlight :true,

            autoclose: true

        });
		}); 
</script>

<script>
	document.getElementById('home_page_date').addEventListener('input', function (e) { 
    const input = e.target;
    let value = input.value.replace(/\D/g, ''); // Remove non-digit characters
    
    // Format value based on length
    if (value.length >= 3 && value.length <= 4) {
        value = value.slice(0, 2) + '/' + value.slice(2); // Format as MM/DD
    } else if (value.length > 4) {
        value = value.slice(0, 2) + '/' + value.slice(2, 4) + '/' + value.slice(4); // Format as MM/DD/YYYY
    }

    // Handle 2-digit year to 4-digit year conversion
    if (value.length === 8) { // MM/DD/YY format
        const twoDigitYear = parseInt(value.slice(-2)); // Extract the last 2 digits (YY)
        
        // Always append 20 to years after 2000
        const fullYear = 2000 + twoDigitYear;

        value = value.slice(0, 6) + fullYear; // Update to MM/DD/YYYY
    }

    input.value = value.substring(0, 10); // Limit to 10 characters
});
</script>

@endsection()