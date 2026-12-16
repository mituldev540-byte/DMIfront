@extends('employee.employeelayouts.app')

@section('main-content')
@php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
@endphp
<style>

    .form-check{width: 50%;float: left;}

    #licensecopy2{

        display:none;

    }

	.error { 

		color:red;

	}

    input[type=checkbox] + label {

    background: url(icon_checkbox.png) no-repeat left top;

    padding-left: 10px;

    margin-top: 3px;

    height: 25px;

}

input[type=checkbox], input[type=radio]{

    width: 20px;

    height: 20px;

}

.form-check{

    display:flex;

}

.form-horizontal .control-label{

    padding-top:0px;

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

.fc-state-down, .fc-state-active {

    background-color: #9675ce !important;

    color: #FFF !important;

}

.star-required {

	color:red;

}

/* === */

.browse-btn {width: auto;margin-top: 10px;display: inline-block;}
.minus-btn {display: inline-block;}
.minus-btn > .btn {margin: 0 !important;padding: 3px 12px}
.browse-btn > label {width: 130px !important;}
.btn-box {margin: 15px 0;}
.file-name {margin: 5px 0;}

@media (max-width:991px) {
	.add-step{margin-top: 10px;}
	.final-step > label {text-align: left !important;width: auto;}
}

@media (min-width:1200px) and (max-width:1400px){
	.form-group > .col-lg-5.col-md-7 {width: 55%;}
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
            <div class="col-md-6 text-left">
                    <a href="{{url('employee/howtodos')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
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
	}	
	}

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

		  <!-- <div class="panel-heading">

              <h3 class="panel-title">Add How To Do</span></h3>

            </div> -->
			
            <div class="panel-body">

              <div class="panel-body-form">

                    <div class="col-md-12">

            				<div class="box box-success">

            			      <div class="box-header">

                          

                          <div class="box-tools pull-right">

                            

                          </div>

                        </div>

            				<div class="col-md-12">			

            					<form method="post" action="{{route('howtodos.store')}}" class="form-horizontal" id="register_form" enctype="multipart/form-data">

            					{{csrf_field()}}

								<div class="form-group">

											<label class="control-label col-lg-4 col-md-3">How To Do # :</label>

											<div class="col-lg-3 col-md-3">

												<input name="howtodoids" type="type" id="howtodoid" class="form-control" readonly autocomplete="off" value="{{$result}}">
								
											</div>

											<div class="col-lg-2 col-md-3">

												<input name="howtodoid" type="type" id="howtodoidnumber" class="form-control" autocomplete="off" value="{{$result1}}"><em style="display:none;color: red;" id="clientid2-error"
												class="clientid2-error existmessage" >ID already in use!</em>
								

											</div>
										

										</div>	


            						<div class="form-group">

            							<label class="control-label col-lg-4 col-md-3">Subject <span class="star-required"></span>:</label>

            							<div class="col-lg-5 col-md-7">

            								<input name="subject" type="type" id="subject" class="form-control" placeholder="Subject" required>

            							</div>

            							<div class="col-xs-1 purchase_estimate_date-asterisksubject error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

            						</div>	

            						
            						<div class="form-group">

            							<label class="control-label col-lg-4  col-md-3">Website :</label>

            							<div class="col-lg-5 col-md-7">

            									<input name="website" type="text" id="website" class="form-control" placeholder="Website" required>			

            							</div>

            							<div class="col-xs-1 purchase_estimate_date-asteriskwebsite error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

            						</div>

            						
            						<div class="form-group">

            							<label class="control-label col-lg-4  col-md-3">Software :</label>

            							<div class="col-lg-5 col-md-7">

            									<input name="software" type="text" id="software" class="form-control" placeholder="Software" required>			

            							</div>

            							<div class="col-xs-1 purchase_estimate_date-asterisksoftware error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

            						</div>

            						

            						<div class="form-group">

            							<label class="control-label  col-lg-4 col-md-3">Telephone :</label>

            							<div class="col-lg-5 col-md-7">
											<div class="row">
												<div class="col-md-9">
													<input name="telephone" type="text" id="telephone" class="form-control">
												</div>
												<div class="col-md-3">
													<a class="btn btn-primary add-step" id="add_step_btn" onclick="education_field_note();">Add Step</a>		
												</div>

											</div>

            							</div>


            						</div>
            					
            						<div class="input_fields_wrap_notes">
										
										<input name="stepid[]" value="" type="hidden" placeholder="" id="stepid" class="textonly form-control">

										<div class="form-group">

											<label class="control-label col-lg-4  col-md-3">Step 1:</label>

											<div class="col-lg-5 col-md-5">
												
													<textarea name="step[]" value="" rows="1" type="text" placeholder="Create Step" id="step" class="form-control" style="height: 80px !important;"></textarea>
											</div>
												<div class=" fsc-element-margin browse-btn" style="left: 670px;">
													<label class="file-upload btn btn-primary licensecopy2">
														Browse for file 
														<input name="photo[]" onchange="pressedfed_file()" style="opecity:0" placeholder="Upload Service Image" id="licensecopy2" type="file">
													</label>
												</div>										
												<div class="file-name">
													
													<span id="photo_file1"></span>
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

												<div class="col-md-3" >
													<div class="lic22 checkLeft" style="display: flex;">
														<input type="checkbox" id="filename" name="filename">
														<label style="white-space:nowrap;" for="filename">Record On File</label>
													</div>
												</div>

											
										</div>

            						</div>	

            						<div id="input_fields_wrap_notes"></div>

            						

            						<div class="form-group final-step">

            							<label class="control-label col-lg-4  col-md-3 col-xs-3">Final Step :</label>

            							<div class="col-lg-5 col-md-7 col-xs-7">

            								<div class="form-check">

													<input type="checkbox" class="form-check-input" id="finalCheck1" name="finalstep" value="1" onclick="finalstep1()">

													<label class="form-check-label" for="finalCheck1"></label>

												</div>

            							</div>

            						</div>

									<!-- <div class="form-group">

											<label class="control-label col-md-3">View Access :</label>

											<div class="col-md-8">

												<div class="form-check">

													<input type="checkbox" class="form-check-input" id="finalCheck2" name="view_access_ee_user" value="1">

													<label class="form-check-label" for="finalCheck2">DMI Employee / User</label>
													
												</div>

											</div>

											<div class="col-md-8">

												<div class="form-check">

													<input type="checkbox" class="form-check-input" id="access_for_client" name="access_for_client" value="1">

													<label class="form-check-label" for="access_for_client">Client</label>
													
												</div>

											</div>

											<div class="col-md-8">

												<div class="form-check">

													<input type="checkbox" class="form-check-input" id="access_for_client_employee" name="access_for_client_employee" value="1">

													<label class="form-check-label" for="access_for_client_employee">Client Employee</label>
													
												</div>

											</div>

										</div> -->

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
														<label style="white-space: nowrap;" class="form-check-label" for="access_for_client_employee">Client Employee</label>
													</div>
												</div>
											</div>
										</div>
										
            						
									<div class="card-footer">
										<div class="btn-box">
											<ul>
												<li><input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important;margin: 0px;"></li>
												<li><a class="btn_new_cancel" href="{{url('employee/howtodos')}}" style="margin: 0px;">Cancel</a></li>
											</ul>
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

var coun ='';

var z = room1 + coun; 

function education_field_note() {

room1++;

z++;

var objTo = document.getElementById('input_fields_wrap_notes')

var divtest = document.createElement("div");

divtest.setAttribute("class", "form-group removeclass"+z);

divtest.innerHTML = '<label class="control-label col-lg-4 col-md-3">Step '+ z +' :</label><div class="col-lg-7 col-md-8"><div class="col-lg-7 col-md-7" style="padding-left: 0;"><input name="stepid[]" value="" type="hidden" placeholder="" id="stepid" class=""><textarea name="step[]"  rows="1" type="text" style="height: 80px !important;" id="step" placeholder="Create Step" class="form-control"></textarea></div><div class="fsc-element-margin  browse-btn"><label class="file-upload btn btn-primary licensecopy2">Browse for file <input name="photo[]" onchange="pressedfed_file7('+z+')"  style="opecity:0;display:none;" placeholder="Upload Service Image" id="licensecopy2'+ z +'" type="file"></label></div><div class=" minus-btn" style="margin-top: 10px;"> <button class="btn btn-danger" type="button" onclick="remove_education_fields('+ z +');"  style="width: 50px;  margin-left: 8px;"><span class="glyphicon glyphicon-minus" aria-hidden="true"></span> </button></div> <div class="file-name"><span id="photo_file'+ z +'"></span></div>   </div></div></div></div>';

var rdiv = 'removeclass'+z;

var rdiv1 = 'Schoolname'+z;

objTo.appendChild(divtest)

}

window.pressedfed_file7 = function(count){

	var b = document.getElementById('photo'+count);

	if(b.value == "")

	{

		tax_fed_file12.innerHTML = "Choose file";

		$("#photo_file"+count).html('Choose file');

	}

	else

	{

		var theSplit = b.value.split('\\');

		$("#photo_file"+count).html(theSplit[theSplit.length-1]);

	}

};

function remove_education_fields(rid) {

$('.removeclass'+rid).remove();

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

	}

	else

	{

		$('#add_step_btn').show();

	}

}

window.pressedfed_file = function(){

	var b = document.getElementById('licensecopy2');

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

$(document).ready(function()

{

        $("#telephone").on("input", function(evt) {

		var self = $(this);

		self.val(self.val().replace(/[^\d].+/, ""));

		if ((evt.which < 48 || evt.which > 57)) 

		{

			evt.preventDefault();

		}});

        

		$("#register_form").validate(

		{

				rules: {

					subject: {

							required: true,

							minlength: 3

								},

					website: {

							minlength: 5,

							url:true

								},

					software: {

							minlength: 1

								},

				

								

				},



				messages:{

					subject: {

							required: "Please enter a subject",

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

$('#subject').keyup(function(e) {
		$('.purchase_estimate_date-asterisksubject').hide();
	});
$('#software').keyup(function(e) {
		$('.purchase_estimate_date-asterisksoftware').hide();
	});
$('#website').keyup(function(e) {
		$('.purchase_estimate_date-asteriskwebsite').hide();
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
                    url: "{{route('howtodo_add_formemp')}}",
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



