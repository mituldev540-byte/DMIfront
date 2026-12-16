@extends('employee.employeelayouts.app')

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
            <a href="{{url('employee/empcronjob')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;">Edit Cronjob</h3>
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
						<form method="post" action="{{route('empcronjob.update',$cronjob->id)}}" class="form-horizontal" id="content" name="content" enctype="multipart/form-data">

							{{csrf_field()}} {{method_field('PATCH')}}

							<div class="form-group{{ $errors->has('subject') ? ' has-error' : '' }}">

								<label class="control-label col-md-3">Name :</label>

								<div class="col-lg-6 col-md-8">

									<input name="name" type="type" id="name" value="{{$cronjob->name}}" class="form-control" autocomplete="off">

								</div>

							</div>	

							<div class="form-group">

								<label class="control-label col-md-3">Run Time :</label>

								<div class="col-lg-6 col-md-8">

									<input name="run_time" type="text" id="run_time"  value="@if(isset($cronjob->run_time)){{$cronjob->run_time}}@endif" class="form-control" autocomplete="off">			

								</div>

							</div>
						
							<div class="form-group">

								<label class="control-label col-md-3">Command :</label>

								<div class="col-lg-6 col-md-8">

									<input name="path" type="text" id="path" value="{{$cronjob->path}}" class="form-control" autocomplete="off">			

								</div>

							</div>
							<div class="form-group">
								<label class="control-label col-md-3">Regarding :</label>
								<div class="col-lg-6 col-md-8">
									<textarea name="regarding" id="regarding" class="form-control" rows="4" autocomplete="off">@if(isset($cronjob->regarding)){{$cronjob->regarding}}@endif</textarea>			
								</div>
							</div>
						 
							<div class="card-footer">

								<div class="form-group">

									<label class="control-label col-md-5 hide_991"></label>

									<div class="col-md-4" style="display:flex;">

										<input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save" style="padding:0px 0px !important;color:#fff !important; width: 78px !important; border-radius: 7px !important;margin-right:20px;">
										<a class="btn_new_cancel" href="{{url('employee/empcronjob')}}" style="padding:0px 0px !important; width: 78px !important; border-radius: 7px !important;">Cancel</a> 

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