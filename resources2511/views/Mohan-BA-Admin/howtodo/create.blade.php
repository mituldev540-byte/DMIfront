@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')
@php
use Illuminate\Support\Facades\DB;
@endphp
<style>
	.btn {
		-webkit-border-radius: 2px;
		-moz-border-radius: 2px;
		border-radius: 2px;
		-moz-box-shadow: 0px 1px 2px 0 rgba(0, 0, 0, 0.2);
		-webkit-box-shadow: 0px 1px 2px 0 rgba(0, 0, 0, 0.2);
		box-shadow: 0px 1px 2px 0 rgba(0, 0, 0, 0.2);
		padding: 3px 15px;
		margin-right: 10px;
	}
	label:has(> input[type="file"]) {
		color: #444 !important;
	}
	.form-check {
		width: 50%;
		float: left;
	}

	#licensecopy2 {

		display: none;

	}

	.error {

		color: red;

	}

	input[type=checkbox]+label {

		background: url(icon_checkbox.png) no-repeat left top;

		padding-left: 10px;

		margin-top: 3px;

		height: 25px;

	}

	input[type=checkbox],
	input[type=radio] {

		width: 20px;

		height: 20px;

	}

	.form-check {

		display: flex;

	}

	.form-horizontal .control-label {

		padding-top: 0px;

	}

	.fc-prev-button.fc-button {

		border: 2px solid #5120a7 !important;

		background-image: linear-gradient(to bottom, #c6acf1, #9675ce) !important;

		color: #ffffff !important;

		margin-right: 5px !important;

		border-radius: 3px !important;

	}

	th.fc-day-header.fc-widget-header {

		background: #9675ce;

		color: #ffffff;

		line-height: 30px;

	}

	.fc-myCustom1-button {

		background-image: none !important;

		border: 2px solid #5120a7 !important;

		margin-right: 4px !important;

	}

	.fc-next-button.fc-button {

		border: 2px solid #5120a7 !important;

		background-image: linear-gradient(to bottom, #c6acf1, #9675ce) !important;

		color: #ffffff !important;

		margin-left: 4px !important;

		border-radius: 3px !important;

	}

	.fc-state-down,
	.fc-state-active {

		background-color: #9675ce !important;

		color: #FFF !important;

	}
	.pull-left {
	padding-left: 10px;
}
#register_form > .form-group > .control-label.col-md-3 {
	margin-left: 20px;
}
	/* ========== */

	.btn-box>ul {
		display: flex;
		justify-content: center;
		padding: 0;
		list-style: none;
		width: 100%;
	}

	.add-step .browse-btn {
		padding: 0;

	}

	@media (max-width: 1199px) {
		.add-step .minus-btn {
			width: auto;
			padding: 0;
		}

		.col-md-2.add-btn {
			padding: 0;
		}
	}


	@media (max-width:991px) {
		.add-btn {
			padding-left: 15px !important;
			margin-top: 10px;
		}

		.box.box-success {
			padding-bottom: 15px;
		}

		.form-check {
			width: 100%;
		}

		.browse-btn {
			padding-left: 15px !important;
			margin-top: 10px;
		}

		.minus-btn {
			margin-top: 10px;
		}
	}
@media (max-width:1771px) {
	.newwrap{
		white-space: nowrap;
	}
}

.newpadd{
	padding-right: 14px !important; 
}

.newmar{
		padding-right: 5px !important;
	}

	input#filename {
    position: relative;
    top: 5px;
}
.minbutton{
		margin-top: 5px;
}

@media (max-width:1419px) {
	.responsivestyle{
		font-size:12px !important;
	}
	.minbutton{
	
    font-size: 12px !important;
	}
}
</style>



<link href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.9.0/fullcalendar.css" rel="stylesheet">

<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.13.1/jquery.validate.js"></script>

<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.13.1/additional-methods.js"></script>

<!-- MAIN -->

<div class="main">

	<!-- MAIN CONTENT -->

	<section class="content-header">
   <div class="row">
      <div class="pull-left">
            <a href="{{url('Ganesh-Admin/howtodo')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;">Add How To Do</h3>
      </div>
   </div>
</section>

<?php              
if (!function_exists('incrementStringNumber')) {
					 function incrementStringNumber($input) {
						// Use a regex to find the last sequence of digits in the string
						if (preg_match('/(\d+)$/', $input, $matches)) {
							// Extract the numeric part
							$number = $matches[1];
							// Calculate the new number by incrementing it
							$newNumber = (int)$number + 1;
							// Preserve the same number of digits (e.g., pad with zeros)
							$newNumberPadded = str_pad($newNumber, strlen($number), '0', STR_PAD_LEFT);
							// Replace the old number in the input string with the new number
							$output = preg_replace('/\d+$/', $newNumberPadded, $input);
							return $output;
						}
						// If no digits are found, return the input string unchanged
						return $input;
					}	 }
					
						/* $howtodoit=DB::table('howtodos')->orderBy('id', 'desc')->first();
					 if(isset($howtodoit->howtodoid))
					 {
							// Example usage
						$input = $howtodoit->howtodoid;
						$resudata=explode('DMI-HTD-',$input);

						$result = 'DMI-HTD-';
						$result1 = incrementStringNumber($resudata);
					 }else{

						$result ="DMI-HTD-";
						$result1 ="0001";
					 } */
					 $howtodoit = DB::table('howtodos')->orderBy('id', 'desc')->first();

					 if (isset($howtodoit->howtodoid)) {
						 $resudata = explode('DMI-HTD-', $howtodoit->howtodoid);
						 
						 if (isset($resudata[1]) && is_numeric($resudata[1])) {
							 $result = 'DMI-HTD-';
							 $result1 = incrementStringNumber($resudata[1]); 
						 } else {
							 $result = "DMI-HTD-";
							 $result1 = "0001";
						 }
					 } 
					?>	

	<div class="main-content">

		<div class="container-fluid">

			<div class="panel">

				<div class="panel-body" style="padding:0;">

					<div class="">



						<div class="col-md-12">

							<div class="" style="display: flex; flex-wrap:wrap;">
								<!-- <div class="box-header" style="width: 100%;">
									<div class="box-tools pull-right">
									</div>
								</div> -->
								<div class="col-md-12" style="width: 100%;">
									<form method="post" action="{{route('howtodo.store')}}" class="form-horizontal" id="register_form" enctype="multipart/form-data">
										{{csrf_field()}}

										<div class="form-group">

											<label class="control-label col-md-3">How To Do # :</label>

											<div class="col-lg-3 col-md-3">

											<input name="howtodoids" type="text" id="howtodoid" readonly class="form-control" autocomplete="off" value="{{$result}}">
								
											</div>

											<div class="col-lg-2 col-md-3">

												<input name="howtodoid" type="type" id="howtodoidnumber" class="form-control" autocomplete="off" value="{{$result1}}"><em style="display:none;color: red;" id="clientid2-error"
												class="clientid2-error existmessage" >ID already in use!</em>
								

											</div>
										

										</div>	
										<div class="form-group">

											<label class="control-label col-md-3">Subject:</label>

											<div class="col-lg-5 col-md-7">

												<input name="subject" type="type" id="subject" class="form-control" placeholder="Subject" required>

											</div>

											<div class="col-lg-1 purchase_estimate_date-asterisksubject error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk"></i> </div>

										</div>



										<div class="form-group">

											<label class="control-label col-md-3">Website :</label>

											<div class="col-lg-5 col-md-7">

												<input name="website" type="text" id="website" class="form-control" placeholder="Website" required>

											</div>

											<div class="col-lg-1 purchase_estimate_date-asteriskwebsite error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

										</div>



										<div class="form-group">

											<label class="control-label col-md-3">Software :</label>

											<div class="col-lg-5 col-md-7">

												<input name="software" type="text" id="software" class="form-control" placeholder="Software" required>

											</div>

											<div class="col-lg-1 purchase_estimate_date-asterisksoftware error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

										</div>



										<div class="form-group add-step">

											<label class="control-label col-md-3">Telephone :</label>
											<div class="col-lg-5 col-md-5">
												<div class="row">
													<div class="col-md-12">
														<input name="telephone" type="text" id="telephone" class="form-control">
													</div>
												</div>
											</div>
											<div class="col-md-2 add-btn browse-btn">
												<a class="btn btn-primary" id="add_step_btn" onclick="education_field_note();" style="min-width: 115px;">Add Step</a>
											</div>
										</div>

										<div class="input_fields_wrap_notes" style="margin-left:25px;">

											<input name="stepid[]" value="" type="hidden" placeholder="" id="stepid" class="textonly form-control">

											<div class="form-group  add-step">

												<label class="control-label col-md-3" style="margin-right: 1px;">Step 1:</label>

												<div class="col-lg-5 col-md-5 pr-0 newmar">

													<textarea name="step[]" value="" rows="1" type="text" placeholder="Create Step" id="step" class="form-control" style="height: 80px !important;"></textarea>

												</div>

												<div class="col-md-3 col-sm-12 col-xs-12 fsc-element-margin add-btn  browse-btn"style="margin-left: 10px;" >

													<label class="file-upload btn btn-primary licensecopy2 responsivestyle" style="">

														Browse for file <input name="photo[]" onchange="pressedfed_file()" style="opecity:0" placeholder="Upload Service Image" id="licensecopy2" type="file" style="display:none;">

													</label>

													<button type="button" class="btn btn-danger responsivestyle" onclick="clearFileInput(1) " style=""> Remove File</button>

													<span id="photo_file1" class="responsivestyle"></span>

												</div>
												<script type="text/javascript">
													window.pressed2 = function() {
														var a2 = document.getElementById('licensecopy2');
														if (a2.value == "") {
															fileLabel3.innerHTML = "Choose file";
														} else {
															var theSplit = a2.value.split('\\');
															fileLabel3.innerHTML = theSplit[theSplit.length - 1];
														}
													};
												</script>
												<style>
													@media (min-width: 992px) {
														.col-md-3 {
															width: 25%;
															
														}
													}
													</style>

												<div class="col-md-3">
													<div class="lic22 checkLeft">
														<input type="checkbox" id="filename" name="filename">
														<label for="filename">Record On File</label>
													</div>
												</div>

											</div>

										</div>

										<div id="input_fields_wrap_notes"></div>

										<div class="form-group">

											<label class="control-label col-md-3">Final Step :</label>

											<div class="col-md-8">

												<div class="form-check">

													<input type="checkbox" class="form-check-input" id="finalCheck1" name="finalstep" value="1" onclick="finalstep1()">

													<label class="form-check-label" for="finalCheck1"></label>

												</div>

											</div>

										</div>

										<div class="form-group">
											<label class="control-label col-md-3">View Access :</label>
											<div class="col-md-5">
												<div class="form-check">
													<input type="checkbox" class="form-check-input" id="finalCheck2" name="view_access_ee_user" value="1">
													<label class="form-check-label" for="finalCheck2">DMI Employee / User</label>
												</div>
												<div class="d-flex gap-3 mt-2">
													<div class="form-check">
														<input type="checkbox" class="form-check-input" id="access_for_client" name="access_for_client" value="1">
														<label class="form-check-label" for="access_for_client">Client</label>
													</div>
													<div class="form-check">
														<input type="checkbox" class="form-check-input" id="access_for_client_employee" name="access_for_client_employee" value="1">
														<label class="form-check-label newwrap" for="access_for_client_employee">Client Employee</label>
													</div>
												</div>
											</div>
										</div>

										<div class="card-footer">
											<div class="col-md-offset-3 col-md-5" style="margin-top: 20px;">

												<div class="btn-box">
													<ul>
														<li><input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important"></li>
														<li><a class="btn_new_cancel" href="{{url('Ganesh-Admin/howtodo')}}" style="padding:0px !important; width:78px !important; height:26px !important">Cancel</a> </li>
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

			</div>

		</div>

	</div>

</div>

<!-- Copy Fields -->

<script>
	$("#telephone").mask("(999) 999-9999");

	var room1 = 1;

	var coun = '';

	var z = room1 + coun;

	function education_field_note() {

		room1++;

		z++;

		var objTo = document.getElementById('input_fields_wrap_notes')

		var divtest = document.createElement("div");

		divtest.setAttribute("class", "form-group add-step removeclass" + z);

		divtest.innerHTML = '<label class="control-label col-md-3" style="margin-left: 20px;">Step ' + z + ' :</label><div class="col-lg-5 col-md-5 add-step newpadd"><input name="stepid[]" value="" type="hidden" placeholder="" id="stepid" class=""><textarea name="step[]"  rows="1" type="text" style="height: 80px !important;" id="step" placeholder="Create Step" class="form-control"></textarea></div><div class="col-md-3 col-sm-12 col-xs-12 fsc-element-margin add-btn  browse-btn"><label class="file-upload btn btn-primary licensecopy2 responsivestyle" style="margin-right: 15px;">Browse for file <input name="photo[]" onchange="pressedfed_file7(' + z + ')"  style="opecity:0;display:none;" placeholder="Upload Service Image" id="licensecopy2' + z + '" type="file"></label><button type="button" class="btn btn-danger add-b2 responsivestyle" onclick="clearFileInput('+ z +')" style="margin: 0px;"> Remove File</button><span id="photo_file' + z + '" class="responsivestyle"></span></div></div><div class="col-md-1"> <button class="btn btn-danger minbutton" type="button" onclick="remove_education_fields(' + z + ');"  style="width: 50px;  margin-left: 8px;"><span class="glyphicon glyphicon-minus" aria-hidden="true"></span> </button></div></div></div>';

		var rdiv = 'removeclass' + z;

		var rdiv1 = 'Schoolname' + z;

		objTo.appendChild(divtest)

	}

	window.pressedfed_file7 = function(count) {

		var b = document.getElementById('licensecopy2' + count);

		if (b.value == "")

		{

			tax_fed_file12.innerHTML = "Choose file";

			$("#photo_file" + count).html('Choose file');

		} else

		{

			var theSplit = b.value.split('\\');

			$("#photo_file" + count).html(theSplit[theSplit.length - 1]);

		}

	};

	function remove_education_fields(rid) {

		$('.removeclass' + rid).remove();

		z--;

		room1--;

	}
</script>

<script>
	    $('#licensecopy2, #filename').on('input change', function() {
        var licensecopy2 = $('#licensecopy2').val();
        var filename = $('#filename').is(':checked'); 

        if(filename != ''){
          $('.licensecopy2').hide();
        } else{
          $('.licensecopy2').show();
        }
        if(licensecopy2 != ''){
          $('.lic22').hide();
        } else {
          $('.lic22').show(); 
        }
    });
	</script>

<script>
	function finalstep1()

	{

		if ($('#finalCheck1').is(":checked"))

		{

			$('#add_step_btn').hide();

		} else

		{

			$('#add_step_btn').show();

		}

	}

	window.pressedfed_file = function() {

		var b = document.getElementById('licensecopy2');

		if (b.value == "")

		{

			tax_fed_file12.innerHTML = "Choose file";

			$("#photo_file1").html('Choose file');

		} else

		{

			var theSplit = b.value.split('\\');

			$("#photo_file1").html(theSplit[theSplit.length - 1]);

		}

	};

	$(document).ready(function()

		{

			$("#telephone").on("input", function(evt) {

				var self = $(this);

				self.val(self.val().replace(/[^\d].+/, ""));

				if ((evt.which < 48 || evt.which > 57))

				{

					evt.preventDefault();

				}
			});



			$("#register_form").validate(

				{

					rules: {

						

						website: {

							minlength: 5,

							url: true

						},

						software: {

							minlength: 1

						},

						subject: {
						
							minlength: 3

						},



					},



					messages: {

						subject: {

							//required: "Please enter a subject",

							minlength: "Please enter a atleast at 3 characters!"

						},

						website: {

							minlength: "Please enter a atleast at 5 characters!"

						},

						software: {

							minlength: "Please enter a atleast at 5 characters!"

						},



					},

				});
		});

		function clearFileInput(id){

$('#photo'+id).val('');

$('#photo_file'+id).html('Choose file');

}


$('#website').keyup(function(e) {
		$('.purchase_estimate_date-asteriskwebsite').hide();
	});
$('#software').keyup(function(e) {
		$('.purchase_estimate_date-asterisksoftware').hide();
	});
$('#subject').keyup(function(e) {
		$('.purchase_estimate_date-asterisksubject').hide();
	});

	$('#howtodoidnumber').keyup(function(e) {
		var id2='DMI-HTD-';
		var id1 = $("#howtodoidnumber").val();
		var fullid = id2.concat(id1);
		$.ajaxSetup({
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			}
		});
        $.ajax({
                    async: false,
                    type: "POST",
                    data: {
						filename: fullid,
						_token: $('meta[name="csrf-token"]').attr('content') // Add CSRF token
					},
                    url: "{{route('howtodo_add_form')}}",
                    dataType: "json",
                    success: function (data) {
                        if (data == 1) {
							$('.existmessage').show();
                        } else {
							$('.existmessage').hide();
                        }
                    }
                });
     });	
</script>



@endsection()