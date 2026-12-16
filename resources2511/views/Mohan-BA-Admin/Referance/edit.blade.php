@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')

<style>
.main-content {
	padding: 10px 0;
}
label.upload-box {
	background-color: #0f5387;
	padding: 7px !important;
	color: #fff !important;
	border-radius: 4px;
	cursor: pointer;
	position: relative;
}
label:has(> input[type="file"]) {
	color: #fff !important;
}
.upload-box:has(> input) {
	position: relative;
	width: 150px;
	margin-bottom: 0;
	margin-right: 10px;
	height: 32px;
	text-align: left !important;
	display: flex;
	align-items: center;
}
label.upload-box > input[type="file"] {
	position: absolute;
	top: 0;
	left: 0;
	width: 100%;
	height: 100%;
	z-index: 1;
	opacity: 0;
}
label.upload-box > input[type="file"] {
	position: absolute;
	top: 0;
	left: 0;
	width: 100%;
	height: 100%;
	z-index: 1;
	opacity: 0;
}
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


	/* === */

	.file-upload.btn.btn-primary.upload-btn {
		position: relative;
		width: 160px;
	}

	.file-upload.btn.btn-primary.upload-btn input {
		position: absolute;
		top: 0;
		left: 0;
		visibility: hidden;
		height: 100%;
		width: 100%;
	}
	@media (max-width:992px) {
	.form-group.file-group {
		display: flex;
	}
	}

</style> 

<div class="main">
	<!-- Content Header (Page header) -->


	  <section class="content-header">
   <div class="row">
      <div class="col-md-6 text-left">
            <a href="{{url('Ganesh-Admin/Referance')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;">Edit Reference</h3>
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

						<form method="post" action="{{route('Referance.update',$Referances->id)}}" class="form-horizontal" id="content" name="content" enctype="multipart/form-data">

							{{csrf_field()}} {{method_field('PATCH')}}

							<div class="form-group{{ $errors->has('subject') ? ' has-error' : '' }}">

								<label class="control-label col-md-4">Name :</label>

								<div class="col-lg-5 col-md-8">

									<input name="Referance_name" type="type" id="Referance_name" value="{{$Referances->Referance_name}}" class="form-control" autocomplete="off">

									@if ($errors->has('Referance_name'))

									<span class="help-block">

										<strong>{{ $errors->first('Referance_name') }}</strong>

									</span>

									@endif							

								</div>

							</div>	

							<div class="form-group{{ $errors->has('regarding') ? ' has-error' : '' }}">

								<label class="control-label col-md-4">Regarding :</label>

								<div class="col-lg-5 col-md-8">

									<input name="regarding" type="text" id="regarding"  value="{{$Referances->regarding}}" class="form-control" autocomplete="off">			

								</div>

							</div>
							<div class="form-group{{ $errors->has('description') ? ' has-error' : '' }}">
							<label class="control-label col-md-4">Description :</label>
							<div class="col-lg-5 col-md-8">
								<textarea name="description" id="description" class="form-control" rows="4" autocomplete="off">{{$Referances->description}}</textarea>			
							</div>
						</div>
						<div class="form-group{{ $errors->has('note') ? ' has-error' : '' }}">

							<label class="control-label col-md-4">Note :</label>

							<div class="col-lg-5 col-md-8">

								<input name="note" type="text" id="note" value="{{$Referances->note}}" class="form-control" autocomplete="off">			

							</div>

							</div>
							<div class="form-group file-group">
                           <label class="control-label col-md-4">Picture : </label>
                           <div class="col-lg-5 col-md-8 fsc-element-margin ">
                              <label class="file-upload btn upload-btn upload-box">
                              Browse for file ... <input name="uplode" style="opecity:0" placeholder="Upload Service Image" id="uplode" type="file">
                              </label>
                                                         </div>
                        </div>

							<div class="card-footer">

								<div class="form-group sc-btn">
									<div class="col-lg-6 col-md-8 col-md-offset-3" style="margin-top: 10px;">
										<div class="btn-box">
											<ul>
												<li><input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save" style="padding:0px 0px !important;color:#fff !important; width: 78px !important; border-radius: 7px !important;"></li>
												<li><a class="btn_new_cancel" href="{{url('Ganesh-Admin/Referance')}}" style="padding:0px 0px !important; width: 78px !important; border-radius: 7px !important;">Cancel</a></li>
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

		$(document).ready(function(){



			if ($('#finalCheck1').is(":checked"))

			{

				$('.hideaddbtn').hide();

			}

			else

			{

				$('.hideaddbtn').show();

			}

		});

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

		$("#telephone").mask("(999) 999-9999");



	</script>

	<script>

	

		

		var coun ='';

		var z = room1; 

		function education_field_note() {

			room1++;

			z++;

			var objTo = document.getElementById('input_fields_wrap_notes');

			var divtest = document.createElement("div");

			divtest.setAttribute("class", "form-group removeclass"+z);



			divtest.innerHTML = '<label class="control-label col-md-3">Step '+ z +' :</label><div class="col-md-5"><input name="noteid[]" value="" type="hidden" placeholder="" id="noteid" class=""><input name="stepid[]" value="" type="hidden" placeholder="" id="stepid" class=""><textarea name="step[]" rows="1" type="text" id="step" placeholder="Create Step" class="form-control" style="height: 80px;"></textarea></div><div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-element-margin" style="padding:0px !important;"><label class="file-upload btn btn-primary">file upload<input name="photo[]" style="opecity:0" placeholder="Upload Service Image" onchange="pressedfed_file7('+ z +')" id="photo'+ z +'" type="file"></label><span id="photo_file'+ z +'"></span><button type="button" class="btn btn-danger" style="margin-left: 5%;" onclick="clearFileInput('+ z +')"> Remove File</button></div></div><div class="col-md-1" style="padding:0px"> <button class="btn btn-danger" type="button" onclick="remove_education_fields('+ z +');"  ><span class="glyphicon glyphicon-minus" aria-hidden="true"></span> </button></div></div></div>';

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

	

	

	@endsection()

	<script type="text/javascript">

		function clearFileInput(id){

			$('#photo'+id).val('');

			$('#photo_file'+id).html('Choose file');





		}

	</script>