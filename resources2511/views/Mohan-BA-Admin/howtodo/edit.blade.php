@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')
@php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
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
		font-size: 15px !important;
	}
	/* Ensure .lic22 is always visible unless hidden by JS */
.lic22 {
    display: block !important;  /* Override any inline display: none */
    margin-top: 5px;
    font-size: 14px;
    color: #333;
}

/* Default style for file upload button */
.licensecopy2 {
    display: inline-block;
    cursor: pointer;
    padding: 8px 12px;
    border: 1px solid #007bff;
    border-radius: 4px;
    background-color: #007bff;
    color: white;
    font-weight: bold;
    text-align: center;
    transition: background-color 0.3s ease;
}

.licensecopy2:hover {
    background-color: #0056b3;
}

/* Ensure hidden input is not visible */
input[type="file"] {
    display: none;
}

/* Checkbox alignment and spacing */
.checkLeft {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: 8px;
}

.checkLeft input[type="checkbox"] {
    cursor: pointer;
    width: 16px;
    height: 16px;
    accent-color: #007bff;  /* Modern checkbox color */
}

.checkLeft label {
    cursor: pointer;
    font-size: 14px;
    color: #333;
    font-weight: 500;
}

	.form-check {
		width: 50%;
	}
	label:has(> input[type="file"]) {
		color: #444 !important;
	}
	.btn-primary {

		background-color: #52b6ef !important;

		border-color: #52b6ef !important;

	}

	.buttons-copy {

		display: none;

	}

	.btn-view-edit,
	.btn-delete {

		background: transparent;

	}

	.fa-edit {

		color: #0f4cc5 !important;

	}

	.fa-trash {

		color: #ef1010 !important;

	}

	input[type=file] {

		display: none;

	}

	input[type=checkbox],
	input[type=radio] {

		width: 20px;

		height: 20px;

	}

	.form-horizontal .control-label {

		padding-top: 0px;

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
		width: auto;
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

	input[type=checkbox], input[type=radio] {
    top: 3px;
    position: relative;
}

	.newmar{
		padding-right: 3px !important;
	}

	@media (max-width:1419px) {
	.responsivebutton{
		    margin-top: 6px;
	}
}
</style>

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
         <h3 style="margin:0;">Edit How To Do</h3>
      </div>
   </div>
</section>

	<div class="main-content">

		<div class="container-fluid">

			<div class="panel">



				<div class="panel-body" style="padding:0;">

					<div class="">

						<!--<div class="col-md-12">-->

						<!--    <div class="wizard">-->





						<div class="col-md-12">

							<div class="" style="display: flex; flex-wrap:wrap;">

								<!-- <div class="box-header" style="width: 100%;">



									<div class="box-tools pull-right">



									</div>

								</div> -->

								<div class="col-md-12"  style="width: 100%;">

									<form method="post" action="{{route('howtodo.update',$homecontent->id)}}" id="register_form" class="form-horizontal" enctype="multipart/form-data">

										{{csrf_field()}} {{method_field('PATCH')}}

										<div class="form-group{{ $errors->has('howtodoid') ? ' has-error' : '' }}">

											<label class="control-label col-md-3">How To Do # :</label>

											<div class="col-lg-5 col-md-7">

												<input name="howtodoid" type="type" id="howtodoid" value="{{$homecontent->howtodoid}}" class="form-control" autocomplete="off" readonly>

												@if ($errors->has('howtodoid'))

												<span class="help-block">

													<strong>{{ $errors->first('howtodoid') }}</strong>

												</span>

												@endif							

											</div>

										</div>	

										<div class="form-group{{ $errors->has('subject') ? ' has-error' : '' }}">

											<label class="control-label col-md-3">Subject :</label>

											<div class="col-lg-5 col-md-7">

												<input name="subject" type="type" id="subject" value="{{$homecontent->subject}}" class="form-control">

												@if ($errors->has('subject'))

												<span class="help-block">

													<strong>{{ $errors->first('subject') }}</strong>

												</span>

												@endif

											</div>

										</div>

										<div class="form-group{{ $errors->has('website') ? ' has-error' : '' }}">

											<label class="control-label col-md-3">Website :</label>

											<div class="col-lg-5 col-md-7">

												<input name="website" type="text" id="website" value="{{$homecontent->website}}" class="form-control">

											</div>

										</div>

										<div class="form-group{{ $errors->has('software') ? ' has-error' : '' }}">

											<label class="control-label col-md-3">Software :</label>

											<div class="col-lg-5 col-md-7">

												<input name="software" type="text" id="software" value="{{$homecontent->software}}" class="form-control">

											</div>

										</div>

										<div class="form-group{{ $errors->has('telephone') ? ' has-error' : '' }} add-step">

											<label class="control-label col-md-3">Telephone :</label>

											<div class="col-lg-5 col-md-5">

												<input name="telephone" type="text" id="telephone" value="{{$homecontent->telephone}}" class="form-control">

												@if ($errors->has('telephone'))

												<span class="help-block">

													<strong>{{ $errors->first('telephone') }}</strong>

												</span>

												@endif

											</div>
											
											<!-- <div class="col-md-2 add-btn browse-btn">
												<a class="btn btn-primary" id="add_step_btn" onclick="education_field_note();" style="min-width: 115px;">Add Step</a>
											</div> -->

											<div class="col-md-2 add-btn browse-btn">

												<!-- <a class="btn btn-primary" 
													style="min-width: 110px; margin-right:0 !important;" 
													@if($homecontent->finalstep == 1) style="display:none;" @endif 
													id="add_step_btn" 
													onclick="education_field_note();">Add Step</a> -->
													<a onclick="education_field_note()" style="font-size:18px;" class="hideaddbtn"><span class="btn btn-success" style="padding: 5px 10px;height: 30px;line-height: 1.2;">Add Step</span></a>

											</div>

										</div>

										<div class="input_fields_wrap_notes" style="margin-left: 30px;">
													<?php $l = 1; $notecon = count($howtodo); ?>

													@if($notecon != null)
														@if($l == 1)
															<div class="col-md-12"></div>
														@endif

														<?php $pid = 1; ?>

														@foreach($howtodo as $notes)
															@if(empty($notes->noteid))
																<input name="noteid[]" value="" type="hidden" id="noteid">
																<input name="stepid[]" value="{{$notes->id}}" type="hidden" id="stepid" class="textonly form-control">
																<input type="hidden" name="photos2[]" value="{{$notes->photo}}">

																<div class="form-group add-step" >
																	<label class="control-label col-md-3" style="margin-left: -2px;">Step {{$l}}:</label>

																	<div class="col-lg-5 col-md-5 pr-0 newmar">
																		<textarea name="step[]" rows="1" placeholder="Create Step" id="step" class="form-control step" style="height: 80px !important;">{{$notes->steps}}</textarea>
																	</div>

																	<div class="col-lg-2 col-md-12 col-sm-12 col-xs-12 fsc-element-margin browse-btn hideaddbtn" style="margin-left: 10px;">
																		<label class="file-upload btn btn-primary licensecopy2 col-md-3" style=" width: 126px;">
																			Browse for file<input name="photo[]" onchange="pressedfed_file7({{$pid}})" id="licensecopy2{{$pid}}" type="file" style="display:none;">
																		</label>

																		<span id="photo_file{{$pid}}" style="margin-left: 18px;"></span>

																		@php
																			$ext = pathinfo($notes->photo, PATHINFO_EXTENSION);
																		@endphp

																		@if($notes->photo != '')
																			<div class="col-md-3" style="padding: 0; padding-left: 7px;">
																				<a data-toggle="modal" num="photo" data-id="{{$notes->id}}" class="btn btn-info btn-sm btn3d openBtncertificate Pro-btn" style="padding: 6px 10px;">
																					@if($ext == 'pdf')
																						<i class="fa fa-file-pdf-o" aria-hidden="true"></i>
																					@elseif($ext == 'docx')
																						<i class="fa fa-file-word-o" aria-hidden="true"></i>
																					@elseif($ext == 'xlsx' || $ext == 'csv')
																						<i class="fa fa-file-excel-o" aria-hidden="true"></i>
																					@else
																						<i class="fa fa-image" aria-hidden="true"></i>
																					@endif
																				</a>
																			</div>
																		@endif

																		<div class="col-md-1 ">
																			<a href="#myModalnote_{{$notes->id}}" role="button" class="btn btn-danger remove_note" title="Remove field" data-toggle="modal">
																				<span class="glyphicon glyphicon-minus" aria-hidden="true"></span>
																			</a>
																		</div>
																	</div>
																</div>

																<?php $pid++; $l++; ?>

																<div id="input_fields_wrap_notes{{$notes->id}}"></div>

																@foreach($howtodo1 as $notes1)
																	@if($notes1->noteid == $notes->id)
																		<input name="noteid[]" value="{{$notes1->noteid}}" type="hidden" id="noteid">
																		<input name="stepid[]" value="{{$notes1->id}}" type="hidden" id="stepid" class="textonly form-control">

																		<div class="form-group">
																			<label class="control-label col-md-3 col-sm-12 left_991">Step {{$l}}:</label>

																			<div class="col-lg-6 col-md-6 col-sm-8">
																				<textarea name="step[]" rows="1" placeholder="Create Note" id="step" class="form-control step" style="height: 80px !important;">{{$notes1->steps}}</textarea>
																			</div>

																			<div class="col-lg-1 col-sm-1 p_cmn_767 add_htd_btn" style="padding-left:0px;">
																				<a href="#myModalnote_{{$notes1->id}}" role="button" class="btn btn-danger remove_note" title="Remove field" data-toggle="modal">
																					<span class="glyphicon glyphicon-minus" aria-hidden="true"></span>
																				</a>
																			</div>
																		</div>

																		<div id="input_fields_wrap_notes{{$notes1->id}}"></div>
																		<?php $l++; ?>
																	@endif
																@endforeach
															@endif
														@endforeach
													@endif

													<div id="input_fields_wrap_notes"></div>
												</div>

												<?php $howtodos = DB::table('howtodos_steps')->where('howtodo_id', '=', $homecontent->id)->get();?>
											
												<div class="col-md-3" style="right: 66px;position: absolute;margin-top: -90px;">
													<div class="lic22 checkLeft">
													<input type="checkbox" id="filename" name="filename" value="on"
													@if(collect($howtodos)->contains('filename', 'on')) checked @endif>
													<label for="filename">Record On File</label>
													</div>
												</div>

												<script type="text/javascript">
													window.pressed2 = function() {
														var a2 = document.getElementById('licensecopy2');
														fileLabel3.innerHTML = a2.value ? a2.value.split('\\').pop() : "Choose file";
													};
												</script>

												<style>
													@media (min-width: 992px) {
														.col-md-3 {
															width: 25%;
														}
													}
												</style>

										<div class="form-group">

											<label class="control-label col-md-3" style="">Final Step :</label>

											<div class="col-md-8">

												<div class="form-check">

													<input type="checkbox" @if($homecontent->finalstep == 1) checked @endif class="form-check-input" id="finalCheck1" name="finalstep" value="1" onclick="finalstep1()">

													<label class="form-check-label" for="finalCheck1"></label>

												</div>

											</div>

										</div>

										<div class="form-group">

											<label class="control-label col-md-3">View Access :</label>

											<div class="col-md-8">

												<div class="form-check">

													<input type="checkbox" class="form-check-input" id="finalCheck2" @if($homecontent->view_access_ee_user == 1) checked @endif name="view_access_ee_user" value="1">

													<label class="form-check-label" for="finalCheck2" style="margin-left:10px;">DMI Employee / User</label>

												</div>

												<div class="form-check">

													<input type="checkbox" class="form-check-input" id="access_for_client" @if($homecontent->access_for_client == 1) checked @endif name="access_for_client" value="1">

													<label class="form-check-label" for="access_for_client" style="margin-left:10px;">Client</label>

												</div>

												<div class="form-check">

													<input type="checkbox" class="form-check-input" id="access_for_client_employee" @if($homecontent->access_for_client_employee == 1) checked @endif name="access_for_client_employee" value="1">

													<label class="form-check-label" for="access_for_client_employee" style="margin-left:10px;">Client Employee</label>

												</div>

											</div>

										</div>

										<div class="card-footer">
											<div class="btn-box">
												<ul>
													<li><input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important"></li>
													<li><a class="btn_new_cancel" href="{{url('Ganesh-Admin/howtodo')}}" style="padding:0px !important; width:78px !important; height:26px !important">Cancel</a> </li>
												</ul>
											</div>
										</div>
									</form>

								</div>

							</div>

						</div>

						<!--    </div>-->

						<!--</div>-->

					</div>

				</div>

			</div>

		</div>

		@foreach($howtodo1 as $notes)

		<div id="myModalnote_{{$notes->id}}" class="modal fade">

			<div class="modal-dialog">

				<div class="modal-content">

					<div class="modal-header">

						<button type="button" class="close close-btn" data-dismiss="modal" aria-hidden="true">&times;</button>

						<h4 class="modal-title">Confirmation</h4>

					</div>

					<div class="modal-body" style="width: 100%;">

						<p>Do you want to delete this record ?</p>

					</div>

					<div class="modal-footer">

						<a href="{{route('howtodo1.howtododelete',$notes->id) }}" class="btn btn-danger">Delete</a>

						<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

					</div>

				</div>

			</div>

		</div>

		@endforeach

		<!-- Copy Fields -->

		<script>
			$("#telephone").mask("(999) 999-9999");
		</script>

		<script>
			$('.openBtncertificate').on('click', function() {

				var num = $(this).data('id');

				$.get('{!!URL::to('
					gethowtododocument ')!!}?id=' + num,
					function(data) {

						// $('#myModalview').modal({show: true});

						// $('#viewmodelview').html('<embed src="https://www.domyinsurance.com/live/public/adminupload/' + data.photo + '" width="100%" height="300px">');

						var url = "{{ asset('/public/adminupload') }}/" + data.photo;

						window.open(url, "_blank");

					});

			});

			var room1 = <?php echo count($howtodo); ?>;

			var coun = '';

			var z = room1;

			function education_field_notes() {

				room1++;

				z++;

				var objTo = document.getElementById('input_fields_wrap_notes');

				var divtest = document.createElement("div");

				divtest.setAttribute("class", "form-group add-step removeclass" + z);

				//divtest.innerHTML = '<label class="control-label col-md-3">Step '+ z +' :</label><div class="col-md-6"><input name="noteid[]" value="" type="hidden" placeholder="" id="noteid" class=""><input name="stepid[]" value="" type="hidden" placeholder="" id="stepid" class=""><textarea name="step[]"  rows="1" type="text" id="step" placeholder="Create Step 000" class="form-control" ></textarea></div></div><div class="col-md-1"> <button class="btn btn-danger" type="button" onclick="remove_education_fields('+ z +');"><span class="glyphicon glyphicon-minus" aria-hidden="true"></span> </button></div></div></div>';

				divtest.innerHTML = '<label class="control-label col-md-3" style="margin-left: -2px;">Step ' + z + ' :</label><div class="col-lg-5 col-md-5 add-step .newmar"><input name="noteid[]" value="" type="hidden" placeholder="" id="noteid" class=""><input name="stepid[]" value="" type="hidden" placeholder="" id="stepid" class=""><textarea name="step[]"  rows="1" type="text" id="step" placeholder="Create Step" class="form-control step" style="height: 80px !important;"></textarea></div><div class="col-lg-2 col-md-12 col-sm-12 col-xs-12 fsc-element-margin browse-btn "><label class="file-upload btn btn-primary licensecopy2 col-md-3" style="width: 126px;">Browse for file <input name="photo[]" style="opecity:0 " placeholder="Upload Service Image" id="licensecopy2' + z + '" onchange="pressedfed_file7(' + z + ')" type="file" ></label><span style="margin-left: 18px;" id="photo_file' + z + '"></span></div></div><div class="col-md-1 minus-btn responsivebutton"> <button class="btn btn-danger" type="button" onclick="remove_education_fields(' + z + ');"  style="width: 50px;  margin-left: 8px;"><span class="glyphicon glyphicon-minus" aria-hidden="true"></span> </button></div></div></div>';

				var rdiv = 'removeclass' + z;

				var rdiv1 = 'Schoolname' + z;

				objTo.appendChild(divtest);

			}

			function remove_education_fields(rid) {

				$('.removeclass' + rid).remove();

				z--;

				room1--;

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
		</script>

		@foreach($howtodo1 as $notes)

		<div id="myModalnote_{{$notes->id}}" class="modal fade">

			<div class="modal-dialog">

				<div class="modal-content">

					<div class="modal-header">

						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>

						<h4 class="modal-title">Confirmation</h4>

					</div>

					<div class="modal-body">

						<p>Do you want to delete this record ?</p>

					</div>

					<div class="modal-footer">

						<a href="{{route('howtodo1.howtododelete',$notes->id) }}" class="btn btn-danger">Delete</a>

						<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

					</div>

				</div>

			</div>

		</div>

		<div id="myModalview" class="modal fade" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">

			<div class="modal-dialog" role="document">

				<div class="modal-content">

					<div class="modal-header">

						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>

						<h4 class="modal-title" id="myModalLabel">View Document</h4>

					</div>

					<div class="modal-body">

						<div id="viewmodelview"></div>

					</div>

					<div class="modal-footer"></div>

				</div>

			</div>

		</div>

		@endforeach

<!-- <script>
$(document).ready(function() {
    // Call this function when the page loads to ensure the correct button state
    finalstep1();
});

function finalstep1() {

    if ($('#finalCheck1').is(":checked")) {
        $('#add_step_btn').hide(); 
    } else {
        $('#add_step_btn').show(); 
    }
}
</script> -->

<script>

	$(document).ready(function(){
		if ($('#finalCheck1').is(":checked"))
		{
			$('.hideaddbtn').hide();
			$('.step').prop('readonly', true);
		}
		else
		{
			$('.hideaddbtn').show();
			$('.step').prop('readonly', false);
		}
	});

	function finalstep1()
	{
		if ($('#finalCheck1').is(":checked"))
		{
			$('.hideaddbtn').hide();
			$('.step').prop('readonly', true);
		}
		else
		{
			$('.hideaddbtn').show();
			$('.step').prop('readonly', false);
		}
	}
	window.pressedfed_file7 = function(pid){
		var b = document.getElementById('photo'+pid);
		if(b.value == "")
		{
			tax_fed_file12.innerHTML = "Choose file";
			$("#photo_file"+pid).html('Choose file');
		}
		else
		{
			var theSplit = b.value.split('\\');
			$("#photo_file"+pid).html(theSplit[theSplit.length-1]);
		}
	};
</script>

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

		divtest.innerHTML = '<label class="control-label col-md-3" style="margin-left: -2px;">Step ' + z + ' :</label><div class="col-lg-5 col-md-5 add-step newmar"><input name="stepid[]" value="" type="hidden" placeholder="" id="stepid" class=""><textarea name="step[]"  rows="1" type="text" style="height: 80px !important;" id="step" placeholder="Create Step" class="form-control step" ></textarea></div><div class="col-lg-2 col-md-12 col-sm-12 col-xs-12 fsc-element-margin browse-btn "><label class="file-upload btn btn-primary licensecopy2 col-md-3" style="width: 126px;">Browse for file <input name="photo[]" onchange="pressedfed_file7(' + z + ')"  style="opecity:0;display:none;" placeholder="Upload Service Image" id="licensecopy2' + z + '" type="file"></label><span style="margin-left: 18px;" id="photo_file' + z + '"></span></div></div><div class="col-md-1 minus-btn responsivebutton"> <button class="btn btn-danger" type="button" onclick="remove_education_fields(' + z + ');"  style="width: 50px;  margin-left: 8px;"><span class="glyphicon glyphicon-minus" aria-hidden="true"></span> </button></div></div></div>';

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


$('.openBtncertificate').on('click', function () {

	var num = $(this).data('id');

	$.get('{!!URL::to('gethowtododocument')!!}?id=' + num, function (data) {

		// $('#myModalview').modal({show: true});

		// $('#viewmodelview').html('<embed src="https://financialservicecenter.net/public/adminupload/' + data.photo + '" width="100%" height="300px">');

		var url = "{{ asset('/public/adminupload') }}/" + data.photo;

		window.open(url, "_blank");

	});

});

var room1 = <?php echo count($howtodo);?>;

var coun ='';

var z = room1; 

function education_field_note() {

	room1++;

	z++;

	var objTo = document.getElementById('input_fields_wrap_notes');

	var divtest = document.createElement("div");

	divtest.setAttribute("class", "form-group removeclass"+z);



	divtest.innerHTML = '<label class="control-label col-md-3" style="margin-left: -2px;">Step '+ z +' :</label><div class="col-lg-5 col-md-5 newmar"><input name="noteid[]" value="" type="hidden" placeholder="" id="noteid" class=""><input name="stepid[]" value="" type="hidden" placeholder="" id="stepid" class=""><textarea name="step[]" rows="1" type="text" id="step" placeholder="Create Step" class="form-control step" style="height: 80px !important;"></textarea></div><div class="new-add"><div class="col-lg-2 col-md-12 col-sm-12 col-xs-12 fsc-element-margin add-w2" style="padding:0;width: auto; margin-left: 10px;"><label class="file-upload btn btn-primary licensecopy2 col-md-3" style="width: 126px;">file upload<input name="photo[]" style="opecity:0" placeholder="Upload Service Image" onchange="pressedfed_file7('+ z +')" id="licensecopy2'+ z +'" type="file"></label><span style="margin-left: 18px;" id="photo_file'+ z +'"></span><button type="button" class="btn btn-danger add-m" style="margin: 0px;font-size: 15px !important;" onclick="clearFileInput('+ z +')"> Remove File</button></div><div class="col-md-1 responsivebutton"  style=""> <button class="btn btn-danger add-d" type="button" onclick="remove_education_fields('+ z +');"  ><span class="glyphicon glyphicon-minus" aria-hidden="true"></span> </button></div></div></div></div>';

	var rdiv = 'removeclass'+z;

	var rdiv1 = 'Schoolname'+z;

	objTo.appendChild(divtest);

}

function remove_education_fields(rid) {

	$('.removeclass'+rid).remove();

	z--;

	room1--;

}


</script>

<script>
    $(document).ready(function () {
    function toggleFields() {
        var licensecopy2 = $('#licensecopy2{{ $pid }}').val();
        var filename = $('#filename').is(':checked');

        // Hide "Browse for file" if filename checkbox is checked
        if (filename) {
            $('.licensecopy2').hide();
        } else {
            $('.licensecopy2').show();
        }

        // Hide "Record On File" checkbox if a file is uploaded
        if (licensecopy2 !== '') {
            $('.lic22').hide();
        } else {
            $('.lic22').show();
        }
    }

    // Initial state check
    toggleFields();

    // Event listeners
    $('#licensecopy2{{ $pid }}, #filename').on('input change', function () {
        toggleFields();
    });
});
</script>

@endsection()

<script type="text/javascript">

		function clearFileInput(id){

			$('#licensecopy2'+id).val('');

			$('#photo_file'+id).html('Choose file');





		}

	</script>