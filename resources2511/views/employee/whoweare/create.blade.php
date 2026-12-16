@extends('employee.employeelayouts.app')
@section('main-content')
<style>
	.main-content {
		padding: 10px 0;
	}

	.btn-box > ul {
    display: flex
;
    justify-content: center;
    align-items: center;
    list-style: none;
    padding: 9px;
    margin: 0;
    column-gap: 15px;
    width: 100%;
}
</style>
<div class="main">

    <!-- MAIN CONTENT -->

	  <section class="content-header">
   <div class="row">
      <div class="pull-left" style="padding-left:15px;">
            <a href="{{ url('employee/empwhoweare') }}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;">Add Who We Are</h3>
      </div>
   </div>
</section>

<div class="main-content">

<div class="container-fluid">

	<div class="panel">

	<div class="panel-header">

		<div class="box-header">

			<div class="col-md-12" style="padding-top: 20px;">

             			<form method="post" action="{{route('empwhoweare.store')}}" class="form-horizontal" id="businessname" name="businessname" enctype="multipart/form-data">

						{{csrf_field()}}

						

						<div class="form-group {{ $errors->has('description') ? ' has-error' : '' }}">

							<label class="control-label col-md-2">Description:</label>

							<div class="col-md-8">

								<textarea style="text-transform: capitalize;" name="description" type="text" id="description" onkeyup="checkasterisk('description')" rows="10" cols="80" class="form-control" value="" ></textarea>

									@if ($errors->has('description'))

										<span class="help-block">

											<strong>{{ $errors->first('description') }}</strong>

										</span>

									@endif

							</div>
							
                           <div class="col-lg-1 businessasterisk error" style="color:red;padding: 0px;"> 
							<i class="fa fa-asterisk"></i> 
						</div>

						</div>
						</div>
						</div>			

						<div class="modal-footer" style="padding-bottom: 0;">						

							<div class="col-xs-12">
								<div class="btn-box">
									<ul>
										<li><input class="btn_new_save" type="submit" name="submit" value="save"></li>
										<a class="btn_new_cancel" href="{{url('employee/empwhoweare')}}" style="padding:-1px 0px !important; width: 78px !important; border-radius: 7px !important;">Cancel</a> 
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

<script>
	// Initialize CKEditor
	CKEDITOR.replace('description');

	// Function to check asterisk visibility
	function checkasterisk() {
		var description = CKEDITOR.instances.description.getData().trim();
		if (description.length > 0) {
			$('.businessasterisk').hide();
		} else {
			$('.businessasterisk').show();
		}
	}

	// Detect changes in CKEditor
	CKEDITOR.instances.description.on('change', function() {
		checkasterisk();
	});

	// Run check on page load (optional, if you need to check for pre-filled values)
	$(document).ready(function() {
		checkasterisk();
	});
	</script>	

@endsection()