@extends('fac-Bhavesh-0554.layouts.app')

@section('main-content')

<style>

	.form-check{width: 50%;float: left;}

</style>

<div class="content-wrapper">

	<!-- Content Header (Page header) -->


	<section class="page-title content-header">

        <span style="float:left;"><a style="color:#222 !important;font-size: 22px;font-weight : 600;margin:0;" class="" href="https://financialservicecenter.net/fac-Bhavesh-0554/cronjob">Index</a></span>
     		<h1>Cron Job <span style="float:right;">View / Add</span></h1>

    </section>

	<!-- Main content -->

	<section class="content">

		<div class="row">

			<div class="col-md-12">

				<div class="box box-success">

					<div class="box-header">



						<div class="box-tools pull-right">



						</div>

					</div>

					<div class="col-md-12">			

						<form method="post" action="{{route('cronjob.store')}}" class="form-horizontal" id="content" name="content" enctype="multipart/form-data">

							{{csrf_field()}}

							<div class="form-group">
							<label class="control-label col-md-3">Name :<span style="color: red;"></span></label>
							<div class="col-lg-6 col-md-8">
								<input name="name" type="text" id="name" class="form-control" autocomplete="off" required><span class="text-danger" style="position: absolute;margin-left: 615px;margin-top: -17px;color: red;"></span>
							</div>
							 <div class="col-lg-1  namevalidation error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
						</div>	

						<div class="form-group">

							<label class="control-label col-md-3">Run Time :</label>

							<div class="col-lg-6 col-md-8">

								<input name="run_time" type="text" id="run_time" class="form-control" autocomplete="off" required>			

							</div>
							 <div class="col-lg-1 run_timevalidation error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

						</div>

						<div class="form-group">

							<label class="control-label col-md-3">Command :</label>

							<div class="col-lg-6 col-md-8">

								<input name="path" type="text" id="path" class="form-control" autocomplete="off" required>			

							</div>
							 <div class="col-lg-1 Commandvalidation error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

						</div>

						<div class="form-group">

							<label class="control-label col-md-3">Regarding :</label>

							<div class="col-lg-6 col-md-8">
								<textarea name="regarding" id="regarding" class="form-control" rows="4" autocomplete="off"></textarea>
							
							</div>

						</div>
							
							<div class="card-footer">

								<div class="form-group">

									<label class="control-label col-md-5 hide_991"></label>

									<div class="col-md-12" style="display:flex;justify-content: center;">

										<input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save" style="padding:0px 0px !important;color:#fff !important; width: 78px !important; border-radius: 7px !important;margin-right:20px;">
										<a class="btn_new_cancel" href="{{url('fac-Bhavesh-0554/cronjob')}}" style="padding:0px 0px !important; width: 78px !important; border-radius: 7px !important;">Cancel</a> 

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
    function displayFileName() {
        var input = document.getElementById('uplode');
        var fileName = input.files[0].name;
        document.getElementById('file-name').innerHTML = fileName;
    }
</script>
<script>
	$('#name').keyup(function(e) {
        $('.namevalidation').hide();
    });
	$('#run_time').keyup(function(e) {
        $('.run_timevalidation').hide();
    });
	$('#path').keyup(function(e) {
        $('.Commandvalidation').hide();
    });
</script>
@endsection()