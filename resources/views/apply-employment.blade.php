@extends('front-section.app')
@section('main-content')
		<div class="web-inner-banner bg_services">
			<div class="inner-banner">
				<div class="container">
					<h1>EMPLOYMENT</h1>
				</div>
			</div>
		</div>
		<div class="contact-login-banner">
            <section class="contact-section">
            	<div class="col-md-6 col-md-offset-3">
	                <div class="contact-box">
	                    <form class="contact-form" method="post" action="{{route('apply-employment.store')}}" id="contact-form" novalidate="novalidate">
	                        @csrf
	                        <input class="form-control" type="hidden" name="postid" id="postid" value="{{$_REQUEST['postid']}}">
	                        <input class="form-control" type="hidden" name="position_name" id="position_name" value="{{$_REQUEST['position_name']}}">
	                        <div class="row">
	                        <div class="form-group">
	                            <label class="control-label col-md-3">{{ __('Name') }}</label>
	                            <div class="col-md-2">
	                                <select class="form-control" id="nametype" name="nametype">
											<option value="mr">Mr.</option>
											<option value="mrs">Mrs.</option>
											<option value="miss">Miss.</option>
									</select>
	                            </div>
	                             <div class="col-md-3">
	                            <input class="form-control" type="text" name="fname" id="fname" placeholder="First Name" autofocus="">
	                            </div>
	                            <div class="col-md-1">
	                                <div class="row">
	                            <input class="form-control" type="text" name="mname" id="mname" placeholder="M" maxlength="1" autofocus="">
	                            </div>
	                            </div>
	                            <div class="col-md-3">
	                            <input class="form-control" type="text" name="lname" id="lname" placeholder="Last Name" autofocus="">
	                            </div>
	                        </div>
                            </div>  
                              <div class="row">
	                        <div class="form-group">
	                            <label class="control-label col-md-3">{{ __('Address 1') }}</label>
	                            <div class="col-md-9">
	                                <input class="form-control" type="text" name="address1" id="address1" placeholder="Address 1" autofocus="">
	                            </div>     
	                        </div>
	                         </div> 
	                         <div class="row">
	                        <div class="form-group">
	                            <label class="control-label col-md-3">{{ __('Address 2') }}</label>
	                            <div class="col-md-9">
	                                <input class="form-control" type="text" name="address2" id="address2" placeholder="Address 2" autofocus="">
	                            </div>     
	                        </div>
	                         </div> 
	                         <div class="row">
	                        <div class="form-group">
	                            <label class="control-label col-md-3">{{ __('Country') }}</label>
	                            <div class="col-md-2">
	                                 <select class="form-control" id="countries_states1" data-country="USA" name="country">
											<option value="USA">USA</option>
											<option value="IND">IND</option>
									</select>
	                            </div>     
	                        </div>
	                        </div>
	                         <div class="row">
	                        <div class="form-group">
	                            <label class="control-label col-md-3">{{ __('City / State / Zip ') }}</label>
	                            
	                             <div class="col-md-4">
	                            <input class="form-control" type="text" name="city" id="city" placeholder="City" autofocus="">
	                            </div>
	                            <div class="col-md-3">
	                                <select class="form-control bfh-states" id="state" name="state" data-country="countries_states1">
									</select>
	                            </div>
	                            <div class="col-md-2">
	                            <input class="form-control" type="text" name="zip" id="zip" placeholder="Postal" autofocus="">
	                            </div>
	                        </div>
                            </div> 
                            <div class="row">
	                        <div class="form-group">
	                            <label class="control-label col-md-3">{{ __('Telephone 1') }}</label>
	                            <div class="col-md-4">
	                            <input class="form-control bfh-phone" data-country="countries_states1" data-format="  (999) 999-9999" type="text" name="telephone1" id="telephone1" placeholder="Telephone 1" autofocus="">
	                            </div>
	                            <div class="col-md-3">
	                                <select name="telephone1type" id="telephone1type" class="form-control">
	                                        <option value="">Type</option>
							                <option value="Mobile">Mobile</option>
							                <option value="Home">Home</option>
							                <option value="Work">Work</option>
							                <option value="Other">Other</option>
						            </select>
	                            </div>
	                            <div class="col-md-2">
	                            <input class="form-control" type="text" name="telephone1ext" id="telephone1ext" placeholder="Ext." autofocus="">
	                            </div>
	                        </div>
                            </div>  
                            <div class="row">
	                        <div class="form-group">
	                            <label class="control-label col-md-3">{{ __('Telephone 2') }}</label>
	                            <div class="col-md-4">
	                            <input class="form-control bfh-phone" data-country="countries_states1" data-format="  (999) 999-9999" type="text" name="telephone2" id="telephone2" placeholder="Telephone 2" autofocus="">
	                            </div>
	                            <div class="col-md-3">
	                                <select name="telephone2type" id="telephone2type" class="form-control">
	                                        <option value="">Type</option>
							                <option value="Mobile">Mobile</option>
							                <option value="Home">Home</option>
							                <option value="Work">Work</option>
							                <option value="Other">Other</option>
						            </select>
	                            </div>
	                            <div class="col-md-2">
	                            <input class="form-control" type="text" name="telephone2ext" id="telephone2ext" placeholder="Ext." autofocus="">
	                            </div>
	                        </div>
                            </div>  
	                        <div class="row">
	                        <div class="form-group">
	                            <label class="control-label col-md-3">{{ __('E-Mail') }}</label>
	                            <div class="col-md-9">
	                                <input class="form-control" type="text" name="email" id="email" placeholder="E-Mail" autofocus="">
	                            </div>     
	                        </div>
	                         </div>
                             <div class="row">
	                        <div class="form-group">
	                            <label class="control-label col-md-3">{{ __('Position') }}</label>
	                            <div class="col-md-4">
	                                <select id="position" name="position" class="form-control">
	                                    <option value="">Select Position You Are Applying For</option>
	                                    @foreach($position as $emp)
                                          <option value="{{$emp->id}}" @if($emp->position == $_REQUEST['position_name']) selected @endif>{{$emp->position}}</option>
                                          @endforeach
                                    </select>
	                            </div>     
	                        </div>
	                         </div>
	                          <div class="row">
	                        <div class="form-group">
	                            <label class="control-label col-md-3">{{ __('Resume') }}</label>
	                            <div class="col-md-4">
	                                <input type="file" class="form-control" id="resume" name="resume" placeholder="Select Document">
	                            </div>     
	                        </div>
	                         </div>
	                         <div class="row">
	                        <div class="form-group">
	                            <label class="control-label col-md-3"></label>
	                             <div class="col-md-4">
	                            <button type="submit"  class="btn btn-primary btn-block contact-btn">{{ __('Save') }}</button>
	                        </div> 
	                        </div> 
	                        </div>
	                    </form>
	                </div>
            	</div>

            
            </section>
        </div>  
		
<style>
.form-group {display: flex;}
.has-feedback .form-control {
    padding-right: 0;
}
</style>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.16.0/jquery.validate.min.js"></script>
<script type="text/javascript">

$(document).ready(function() {
    
    $("#telephone1").mask("(999) 999-9999");
    $("#telephone2").mask("(999) 999-9999");
    $("#fax").mask("(999) 999-9999");
    $("#zip").mask("99999");
    $("#telephone1ext").mask("99999");
    $("#telephone2ext").mask("99999");
            
    $(document).on('change','.countryId', function()
   	{
       var id = $(this).val();
       if(id=='USA')
       {
            $("#telephone1").mask("(999) 999-9999");
            $("#telephone2").mask("(999) 999-9999");
            $("#fax").mask("(999) 999-9999");
            $("#zip").mask("99999");
            $("#telephone1ext").mask("99999");
            $("#telephone2ext").mask("99999");
         
       }
       else if(id=='IND')
       {
            $("#telephone1").mask("99999 99999");
            $("#telephone2").mask("99999 99999");
            $("#fax").mask("99999 99999");
            $("#zip").mask("999999");
            $("#telephone1ext").mask("999999");
            $("#telephone2ext").mask("999999");
       }
   });    
    
$.ajaxSetup({headers:{'X-CSRF-Token': $('input[name="_token"]').val()}});
               $.validator.addMethod("email", function(value, element) {
                return this.optional(element) || /^[a-zA-Z0-9._-]+@[a-zA-Z0-9-]+\.[a-zA-Z.]{2,5}$/i.test(value);
            }, "Email Address is invalid: Please enter a valid email address.");
  var $validator = $("#contact-form").validate({
    rules: { 
        
         fname: {
        required: true,
       
       },
      
       lname: {
        required: true,
   
       },
      
      address1
      : {
        required: true,
        
       },
       country: {
        required: true,
        
       },
       state: {
        required: true,
        
       },
       zip: {
        required: true,
        
       },
       city: {
        required: true,
        
       },
       telephone1: {
        required: true,
       },
      
      email: {
        required: true,
        email: true,
/*remote: {
    url: "{{ URL::to('check_email') }}",
    type: "post"
   }*/
       
       }.
       resume: {
        required: true,
       },

    },
 messages: {

email: {
            required: "Please Enter Your Email Address",
            email: "Please Enter A Valid Email Address",
            remote: "Email already in use!"            
        },
        city: {
            required: "Please Enter Your City",
            //email: "Please Enter A Valid Email Address",            
        },
        state: {
            required: "Please Select Your State",
            //email: "Please Enter A Valid Email Address",            
        },
        country: {
            required: "Please Select Your Country",
            //email: "Please Enter A Valid Email Address",            
        },
         fname: {
            required: "Please Select Your First Name",
            pattern: "The Textbox string format is invalid",          
        },
lname: {
            required: "Please Select Your Last Name",
            pattern: "The Textbox string format is invalid",          
        },
address1: {
            required: "Please Select Your Business Address",
            //email: "Please Enter A Valid Email Address",            
        },
zip: {
            required: "Please Enter Your zip",
            //email: "Please Enter A Valid Email Address",            
        },

telephone1: {
            required: "Please Select Your Telephone ",                     
        },
        resume: {
            required: "Please Select File!",                     
        },
    },
errorElement: "em",
				errorPlacement: function ( error, element ) {
					// Add the `help-block` class to the error element
					error.addClass( "help-block" );
					// Add `has-feedback` class to the parent div.form-group
					// in order to add icons to inputs
					element.parents( ".form-group" ).addClass( "has-feedback" );
					if ( element.prop( "type" ) === "checkbox" ) {
						error.insertAfter( element.parent( "label" ) );
					} else {
						error.insertAfter( element );
					}
					// Add the span element, if doesn't exists, and apply the icon classes to it.
					if ( !element.next( "span" )[ 0 ] ) {
						$( "<span class='glyphicon glyphicon-remove form-control-feedback'></span>" ).insertAfter( element );
					}
				},
				success: function ( label, element ) {
					// Add the span element, if doesn't exists, and apply the icon classes to it.
					if ( !$( element ).next( "span" )[ 0 ] ) {
						$( "<span class='glyphicon glyphicon-ok form-control-feedback'></span>" ).insertAfter( $( element ) );
					}
				},
				highlight: function ( element, errorClass, validClass ) {
					 $(element).closest('.form-group, .has-feedback').removeClass('has-success').addClass('has-error')
					$( element ).next( "span" ).addClass( "glyphicon-remove" ).removeClass( "glyphicon-ok" );
				},
				unhighlight: function ( element, errorClass, validClass ) {
					$(element).closest('.form-group, .has-feedback').removeClass('has-error').addClass('has-success');
					$( element ).next( "span" ).addClass( "glyphicon-ok" ).removeClass( "glyphicon-remove" );
				}
  });

});
</script>
@endsection()