@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')
<style>

	.form-check{width: 50%;float: left;}
/* == */

.form-group {
	margin-bottom: 15px;
}

.form-group label {
	text-align: right;
}
.form-group.file-group {
	display: flex;
	align-items: center;
}
.file-upload.btn.btn-primary {
	position: relative;
	width: 160px;
	text-align: left;
}
.file-upload.btn.btn-primary input {
	position: absolute;
	top: 0;
	left: 0;
	visibility: hidden;
	height: 100%;
	width: 100%;
}
.form-group.file-group .col-md-3.control-label{
	flex: 0 0 25%;
	width: 25%;
}

.form-group.file-group .col-lg-6.col-md-12.col-sm-12.col-xs-12.fsc-element-margin {
	flex: 0 0 50%;
    width: 50%;
}


@media (max-width:992px) {
	.form-group.file-group {
		display: flex;
	}
	.form-group.file-group .col-md-3.control-label,.form-group.file-group .col-lg-6.col-md-12.col-sm-12.col-xs-12.fsc-element-margin {
		flex: unset;
		width: auto;
		margin: 0 !important;
	}
	}
@media (max-width:767px) {
	
	.form-group {
		display: block;
	}
	.form-group label {
		text-align: left;
		width: auto;
		white-space: nowrap;
	}
	.file-group{
		display: flex;
	}
	.card-footer .form-group.file-group {
		justify-content: center;
		align-items: center;
	}
	.card-footer .form-group.file-group input, .card-footer .form-group.file-group a {
		margin: 0 !important;
	}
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

                    <div class="panel-body-form">

						<div class="col-md-12">


						<form method="post" action="{{route('Homepagedate.store')}}" class="form-horizontal" id="content" name="content" enctype="multipart/form-data">

							{{csrf_field()}}

							<div class="form-group{{ $errors->has('home_page_date') ? ' has-error' : '' }}">
							<label class="control-label col-md-3" for="home_page_date">Home Page Date : <span style="color: red;"></span></label>
							<div class="col-lg-6 col-md-8">
								<input name="home_page_date" type="text" id="home_page_date" class="form-control datepicker" autocomplete="off" required>
								@if ($errors->has('home_page_date'))
								<span class="help-block">
									<strong>{{ $errors->first('home_page_date') }}</strong>
								</span>
								@endif
							</div>
							<div class="col-lg-1 purchase_estimate_date-asteriskhome_page_date error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>			
						</div>	
						<div class="card-footer">

								<div class="form-group  file-group">

									<label class="control-label col-md-5 hide_991"></label>

									<div class="col-xs-2" style="width:90px;">

										<input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save" style="margin: 0;padding:0px 0px !important;color:#fff !important; width: 78px !important; border-radius: 7px !important;">

									</div>

									<div class="col-xs-2" style="width:155px;">

										<a class="btn_new_cancel" href="{{url('Mohan-BA-Admin/homepagedate')}}" style="margin: 0;padding:0px 0px !important; width: 78px !important; border-radius: 7px !important;">Cancel</a> 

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

	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
<script>
    $(document).ready(function() {
        $("#home_page_date").datepicker({
            dateFormat: 'mm/dd/yy', // Set the date format to "MM/dd/yyyy"
        });
    });
<script>
<script>
$(document).ready(function() {
$('#home_page_date').keyup(function(e) {
		$('.purchase_estimate_date-asteriskhome_page_date').hide();
	});
});

</script>

@endsection()