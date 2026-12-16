@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')
@php
use Illuminate\Support\Facades\URL;
@endphp
<style>

	/* ==== */
	.btn-box > ul { display: flex;justify-content: center;padding: 0;list-style: none;width: 100%;}
/* 	input[type="checkbox"] {opacity: 0 !important;} */

	@media (max-width:991px) {
		section.content-header.page-title h1 {text-align: center;width: 100%;}
		.error{padding-left: 15px !important; margin-top: 5px;}
	}

</style>

<div class="main">
   <!-- Content Header (Page header) -->
    <section class="page-title content-header">
     		<h1>Add New Email / Telephone Extension</h1>
    </section>
    <!-- Main content -->
    <!-- <section class="content">
	<div class="row">
		<div class="col-xs-12">
			<div class="box box-success">
			      <div class="box-header">
              <div class="box-tools pull-right">
              </div>
            </div>
				<div class="col-xs-12" style="padding-bottom: 15px;">	 -->
	<section class="main-content">

<div class="container-fluid">

    <div class="panel">

        <div class="panel-body">

            <div class="panel-body-form">

                            <div class="col-md-12"> 		
					<form method="post" action="{{route('email.store')}}" class="form-horizontal" id="create_email_access" name="content" enctype="multipart/form-data">
				{{csrf_field()}}
						<div class="form-group {{ $errors->has('for_whom') ? ' has-error' : '' }}">
							<label class="control-label col-lg-4 col-md-3">For Whom :</label>
							<div class="col-lg-5 col-md-7">
							<select name="for_whom" id="for_whom" class="form-control fsc-input">
                              <option value="">---Select---</option>
							@foreach($emp1 as $e)
								@php
									$shouldHide = false;
									foreach ($email as $e1) {
										if ($e->id == $e1->for_whom) {
											$shouldHide = true;
											break;
										}
									}
								@endphp

								@if(!empty($e->firstName_1))
									<option value="{{ $e->id }}">
										{{ ucwords($e->firstName_1 . ' ' . $e->middleName_1 . ' ' . $e->lastName_1) }}
										(
										@if($e->type == 'Employee') EE
										@elseif($e->type == 'clientemployee') Client EE
										@elseif($e->type == 'User') User
										@endif
										)
									</option>
							@endif
							@endforeach

                               <option value="Other">Other</option>
                           </select>
								@if ($errors->has('for_whom'))
										<span class="help-block">
											<strong>{{ $errors->first('for_whom') }}</strong>
										</span>
									@endif							
							</div>
							<div class="col-lg-1 purchase_estimate_date-asteriskfor_whom error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
						</div>
						
						<div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
							<label class="control-label control-label col-lg-4 col-md-3">Email  Address :</label>
							<div class="col-lg-5 col-md-7">
								<input name="email" type="text" id="email" class="form-control" value="" onchange="myFunction()" />	
								@if ($errors->has('email'))
										<span class="help-block">
											<strong>{{ $errors->first('email') }}</strong>
										</span>
									@endif							
							</div>
							<div class="col-lg-1 purchase_estimate_date-asteriskemail error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
						</div>						
						<div class="form-group {{ $errors->has('access_address') ? ' has-error' : '' }}">
							<label class="control-label col-lg-4 col-md-3">Access Address :</label>
							<div class="col-lg-5 col-md-7">
								<div class="">
									<input name="access_address" type="text" id="access_address" class="form-control">
								</div>
								@if ($errors->has('access_address'))
										<span class="help-block">
											<strong>{{ $errors->first('access_address') }}</strong>
										</span>
									@endif	
							</div>
							<div class="col-lg-1 purchase_estimate_date-asteriskaccess_address error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
						</div>
						<div class="form-group">
						    <label class="control-label col-lg-4 col-md-3">Telephone : </label>
						    <div class="col-lg-5 col-md-7">
								<input name="telephone" type="text" id="telephone" class="form-control" value="" />	
							</div>
						</div>
						<div class="form-group">
							<label class="control-label col-lg-4 col-md-3">Ext. :</label>
							<div class="col-lg-5 col-md-7">
							<div class="">
								  <input name="ext" type="text" id="ext" class="form-control">
						        </div>
							</div>
						</div>
						<div class="form-group showhidelocation">
							<label class="control-label col-lg-4 col-md-3">Location :</label>
							<div class="col-lg-5 col-md-7">
							<div class="">
								  <input name="location" type="text" id="location" class="form-control">
						        </div>
							</div>
						</div>
						<div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">
							<label class="control-label col-lg-4 col-md-3">Password  :</label>
							<div class="col-lg-5 col-md-7">
							<div class="">
								  <input name="password" type="password" id="myInput" class="form-control" autocomplete="new-password">  
								  
						  </div>
								@if ($errors->has('password'))
										<span class="help-block">
											<strong>{{ $errors->first('password') }}</strong>
										</span>
									@endif	
							</div>
							<div class="col-md-3 col-md-offset-3 col-lg-offset-0" style="margin-top: 10px;">
							    <input type="checkbox" id="ans1" onclick="myFunctionone1()" style="height: 16px; width: 22px;"> <label class="fsc-form-label" for="ans1">Show Password </label>
						    </div>
						</div>
						<div class="card-footer">
							<div class="col-xs-12">
								<div class="btn-box">
									<ul>
										<li><input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save" style="margin: 0;"></li>
										<li><a class="btn_new_cancel" href="{{url('Ganesh-Admin/email')}}"style="margin: 0;">Cancel</a> </li>
									</ul>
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/jquery.validate.min.js"></script>

<script>

function myFunctionone1() {
       var x = document.getElementById("myInput");
  if (x.type === "password") {
    x.type = "text";
  } else {
    x.type = "password";
  }}
</script>
<script>
$(document).ready(function(){
    $("#telephone").mask("(999) 999-9999");
    $("#ext").mask("9999");
    $('#for_whom').on('change',function(){
	    var selectedval = $('#for_whom').find(":selected").val();
	    if(selectedval == "Other"){
	        $('.showhidelocation').hide();
	    }else{
	        $('.showhidelocation').show();
	    }
	});
	$(document).on('change','.category', function()
	{
		var id = $(this).val();//alert(id);
		$.get('{!!URL::to('/gemails')!!}?id='+id, function(data)
		{  $('#email').empty(); //alert();
           $.each(data, function(index, subcatobj)
		   {
			   $('#email').val(subcatobj.email);
		   })
		});
		
	});
	
	    $("#create_email_access").validate({
           rules: {
               email: {
                   required: true,
                   email:true
               },
               for_whom: {
                   required: true,
               },
               password: {
                   required: true,
               },
               access_address: {
                   required: true,
               }
           },
           messages: {
               email: {
                   required: "Please Select Priority",
                   email: "Please enter correct email format ex. aa@aa.com"
               },
               for_whom: {
                   required: "Please Select Types",
               },
               password: {
                   required: "Please Enter Client Name Or Search Client Name",
               },
               access_address: {
                   required: "Please Enter Access Address",
               }
           },
           highlight: function(e) {
               $(e).closest('.form-group').removeClass('has-info').addClass('has-error');
               $(e).closest('.form-tab').removeClass('has-info').addClass('has-error');
           },
       
           success: function(e) {
               $(e).closest('.form-group').removeClass('has-error');
               $(e).closest('.form-tab').removeClass('has-error'); //.addClass('has-info');
               $(e).remove();
           },
           submitHandler: function(form) {
               form.submit();
               
           }
       });
	
	
});
</script>
<script>
		$('#for_whom').change(function(e) {
		$('.purchase_estimate_date-asteriskfor_whom').hide();
	});
		$('#email').keyup(function(e) {
		$('.purchase_estimate_date-asteriskemail').hide();
	});

    $('#access_address').keyup(function(e) {
		$('.purchase_estimate_date-asteriskaccess_address').hide();
	});
		
</script>
@endsection()