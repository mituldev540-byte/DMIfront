@extends('employee.employeelayouts.app')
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
        <div class="row">
            <div class="col-md-6 text-left">
                    <a href="{{url('employee/empReferance')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
                </div>
            <div class="col-md-6 text-right">
                <h3 style="margin:0;">Reference</h3>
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


						<form method="post" action="{{route('empReferance.store')}}" class="form-horizontal" id="content" name="content" enctype="multipart/form-data">

							{{csrf_field()}}

							<div class="form-group{{ $errors->has('Referance_name') ? ' has-error' : '' }}">
							<label class="control-label col-md-3" for="Referance_name">Name : <span style="color: red;"></span></label>
							<div class="col-lg-6 col-md-8">
								<input name="Referance_name" type="text" id="Referance_name" class="form-control" autocomplete="off" required>
								<!-- <span class="text-danger" style="position: absolute;margin-left: 615px;margin-top: -17px;color: red;">*</span> -->
								@if ($errors->has('Referance_name'))
								<span class="help-block">
									<strong>{{ $errors->first('Referance_name') }}</strong>
								</span>
								@endif
							</div>
							<div class="col-lg-1 purchase_estimate_date-asteriskReferance_name error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>			
						</div>	

							<div class="form-group{{ $errors->has('regarding') ? ' has-error' : '' }}">

								<label class="control-label col-md-3">Regarding :</label>

								<div class="col-lg-6 col-md-8">

									<input name="regarding" type="text" id="website" class="form-control" autocomplete="off" required>			

								</div>

								<div class="col-lg-1 purchase_estimate_date-asteriskwebsite error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>	

							</div>
							<div class="form-group{{ $errors->has('description') ? ' has-error' : '' }}">
							<label class="control-label col-md-3">Description:</label>
							<div class="col-lg-6 col-md-8">
								<textarea name="description" id="description" class="form-control" rows="4" autocomplete="off"></textarea>			
							</div>
						</div>
						<div class="form-group{{ $errors->has('note') ? ' has-error' : '' }}">

								<label class="control-label col-md-3">Note :</label>

								<div class="col-lg-6 col-md-8">

									<input name="note" type="text" id="note" class="form-control" autocomplete="off">			

								</div>

							</div>
							<div class="form-group file-group ">
								<label class="col-md-3 control-label">Picture : </label>
								<div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 fsc-element-margin">
									<label class="file-upload btn btn-primary upload-btn">
										Browse for file ... <input name="uplode" style="opacity: 0" placeholder="Upload Service Image" id="uplode" type="file" onchange="displayFileName()">
									</label>
									<span id="file-name"></span>
							</div>
						</div>
							

							<div class="card-footer">

								<div class="form-group  file-group">

									<label class="control-label col-md-5 hide_991"></label>

									<div class="col-xs-2" style="width:90px;">

										<input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save" style="margin: 0;padding:0px 0px !important;color:#fff !important; width: 78px !important; border-radius: 7px !important;">

									</div>

									<div class="col-xs-2" style="width:155px;">

										<a class="btn_new_cancel" href="{{url('employee/empReferance')}}" style="margin: 0;padding:0px 0px !important; width: 78px !important; border-radius: 7px !important;">Cancel</a> 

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



		function finalstep1()

		{

			if ($('#finalCheck1').is(":checked"))

			{

				$('.hideaddbtn').hide();

			}

			else

			{

				$('.hideaddbtn').show();

			}

		}

				window.pressedfed_file = function(){

				var b = document.getElementById('photo1');

				if(b.value == "")

				{

					tax_fed_file12.innerHTML = "Choose file";

					$("#photo_file1").html('Choose file');

				}

				else

				{

					var theSplit = b.value.split('\\');

					$("#photo_file1").html(theSplit[theSplit.length-1]);

				}

			};



		$("#telephone").mask("(999) 999-9999");

		var room1 = 1;

		var coun ='';

		var z = room1 + coun; 

		function education_field_note() {

			room1++;

			z++;

			var objTo = document.getElementById('input_fields_wrap_notes')

			var divtest = document.createElement("div");

			divtest.setAttribute("class", "form-group removeclass"+z);

			divtest.innerHTML = '<label class="control-label col-md-3 col-sm-12 left_991">Step '+ z +' :</label><div class="col-lg-6 col-md-6 col-sm-8"><input name="stepid[]" value="" type="hidden" placeholder="" id="stepid" class=""><textarea name="step[]" rows="1" type="text" id="step" placeholder="Create Step" class="form-control" style="height: 80px;"></textarea></div><div class="col-lg-2 col-md-2 col-sm-3 fsc-element-margin p_cmn_767 add_htd_btn" style="padding-left:0px; width: 12%;"><label class="file-upload btn btn-primary">Browse for file<input name="photo[]" onchange="pressedfed_file7()" style="opecity:0" placeholder="Upload Service Image" id="photo'+ z +'" type="file"></label><span id="photo_file'+ z +'"></span><button type="button" class="btn btn-danger" onclick="clearFileInput('+ z +')"> Remove File</button></div></div><div class="col-lg-1 col-sm-1 p_cmn_767 add_htd_btn" style="padding-left:0px;"> <button class="btn btn-danger" type="button" onclick="remove_education_fields('+ z +');" ><span class="glyphicon glyphicon-minus" aria-hidden="true"></span> </button></div></div></div>';

			var rdiv = 'removeclass'+z;

			var rdiv1 = 'Schoolname'+z;

			objTo.appendChild(divtest)

			window.pressedfed_file7 = function(){

				var b = document.getElementById('photo'+z);

				if(b.value == "")

				{

					tax_fed_file12.innerHTML = "Choose file";

					$("#photo_file"+z).html('Choose file');

				}

				else

				{

					var theSplit = b.value.split('\\');

					$("#photo_file"+z).html(theSplit[theSplit.length-1]);

				}

			};

		}



		function remove_education_fields(rid) {

			$('.removeclass'+rid).remove();

//z--;

room1--;

}



function clearFileInput(id){

	$('#photo'+id).val('');

	$('#photo_file'+id).html('Choose file');
}
</script>
<script>
$('#Referance_name').keyup(function(e) {
		$('.purchase_estimate_date-asteriskReferance_name').hide();
	});

    $('#website').keyup(function(e) {
		$('.purchase_estimate_date-asteriskwebsite').hide();
	});
</script>
<!-- <script>
    function displayFileName() {
        var input = document.getElementById('uplode');
        var fileName = input.files[0].name;
        document.getElementById('file-name').innerHTML = fileName;
    }
</script> -->
@endsection()