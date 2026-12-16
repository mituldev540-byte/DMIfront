<!DOCTYPE html>
   @php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
@endphp
<html lang="en">

<head>

@include('employee.employeelayouts.head')

<style>

.pager{

    width: 93% !important;

}

textarea {

    height: 80px !important;

}

    .form-group p{ margin-bottom:0;}

    .form-group {margin-bottom: 6px;}

    label {font-weight: 500;}

    .has-feedback .form-control {padding-right: 0px;}

    input::placeholder { /* Chrome, Firefox, Opera, Safari 10.1+ */

      color: gray;

      opacity: 0.5; /* Firefox */

      }

      textarea::placeholder { /* Chrome, Firefox, Opera, Safari 10.1+ */

      color: gray;

      opacity: 0.5; /* Firefox */

      }

      .star-required {color:red}

      .pager li > a, .pager li > span {

    display: inline-block;

    padding: 5px 14px;

    background-color: #0472d0;

    border: 1px solid #ddd;

    border-radius: 15px;

    font-size: 14px;

    color: #fff;

}

.pager li > a:focus, .pager li > a:hover {

    text-decoration: none;

    background-color: #286db5;

}

.pager {

    padding-left: 0;

    margin: 20px 0;

    text-align: center;

    list-style: none;

    position: absolute;

    bottom: 24px;

    right: 39px;

}

.pager {

    top: auto;

    bottom: 4px;

    right: 25px;

    position: relative !important;

    display: table !important;

    float: right !important;

}

.nav-pills {

    background: #fff2b3;

    border: 2px solid #103b68;

    overflow:hidden !important;

}



.nav-pills>.active {

    color: #777;

}

.nav-pills>li.active>a, .nav-pills>li.active>a:focus, .nav-pills>li.active>a:hover{

    background: green;

}

.breadcrumb li a:after {

    content: " ";

    display: block;

    width: 0;

    height: 0;

    border-top: 50px solid transparent;

    border-bottom: 50px solid transparent;

    border-left: 30px solid #fff2b3;

    position: absolute;

    top: 50%;

    margin-top: -50px;

    left: 100%;

    z-index: 2;

}

.nav-pills>.active a:hover,.nav-pills>.active a:focus {

    background: green !important;

}

.nav-pills li {

    float: left;

    width: 31.6%;

    text-align: center;

    font-size: 15px;

    color: #103b68;

}

.nav-pills>li>a{

    color:#000;

}

.nav>li>a:focus, .nav>li>a:hover{

    background: #fff2b3 !important;

}

.nav-pills .active a:before {

    content: " ";

    display: block;

    width: 0;

    height: 0;

    border-top: 50px solid transparent;

    border-bottom: 50px solid transparent;

    border-left: 30px solid green;

    position: absolute;

    top: 50%;

    margin-top: -50px;

    margin-left: -3px;

    left: 100%;

    z-index: 1;

}



.nav-pills li a:before {

    content: " ";

    display: block;

    width: 0;

    height: 0;

    border-top: 50px solid transparent;

    border-bottom: 50px solid transparent;

    border-left: 30px solid #fff2b3;

    position: absolute;

    top: 50%;

    margin-top: -50px;

    margin-left: -3px;

    left: 100%;

    z-index: 1;

}

.nav-pills li:first-child a:after {

    border-left: 30px solid green ;

}

.nav-pills li a[aria-expanded="false"]:before{

  border-left: 30px solid green;

}

.nav-pills li a[aria-expanded="false"]{

    background-color:green !important;

    color:#fff !important;

}

.nav-pills li:first-child a,.nav-pills li:first-child a:hover {

    background: green !important;

    padding-left: 15px;

    width: 100%;

    color: #fff;

}

.Req_S {

    color: red;

}

body{

    font-size: 15px !important;

}

</style>

<script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-validator/0.4.5/js/bootstrapvalidator.min.js"></script>

<script  type="text/javascript" src="https://cdn.jsdelivr.net/bootstrap.wizard/1.3.2/jquery.bootstrap.wizard.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.16.0/jquery.validate.min.js"></script>



<script type="text/javascript">

   $.ajaxSetup({headers:{'X-CSRF-Token': $('input[name="_token"]').val()}});

   $(document).ready(function() {

   

                  $.validator.addMethod("email", function(value, element) {

                   return this.optional(element) || /^[a-zA-Z0-9._-]+@[a-zA-Z0-9-]+\.[a-zA-Z.]{2,5}$/i.test(value);

               }, "Email Address is invalid: Please enter a valid email address.");

     var $validator = $("#registrationForm").validate({

       rules: { 

               newpassword: {

           required: true,

          },

          cpassword: {

           required: true,

          },

         question1: {

           required: true,

         },

         answer1: {

           required: true,

          

          },

         

                  question2: {

           required: true,

          

         },

         

          answer2: {

           required: true,

           

          },

         question3

         : {

           required: true,

           

          },
          gender

         : {

         required: true,

         

         },
         marital

         : {

         required: true,

         

         },
          

          answer3: {

           required: true,

           

          },

          stateId: {

           required: true,

           

          },

          zip: {

           required: true,

           

          },

          city: {

           required: true,

           

          },

     firstName: {

           required: true,

           

          },

          lastName: {

           required: true,

           

          },

         address1: {

         required: true,

       }

       },

    messages: {

   credit_card: {

     required: "Please enter a valid credit card number",

     minlength: "Please enter a valid credit card number",

     maxlength: "Please enter a valid credit card number",

     digits: "Your credit card number cannot contain spaces.",

     

   },

   "bulletin[]": "Please select Bulletin",

   "employee[]": "Please select Employee Management",

   

       "due_date[]": "Please select Due Dates",

    taxation: "Please select Taxation",

   

   email: {

               required: "Please Enter Your Email Address",

               email: "Please Enter A Valid Email Address",

                    

           },

   address1: {

               required: "Please Enter Your Address 1",

           },

           city: {

               required: "Please Enter Your City",

           },

           stateId: {

               required: "Please Select Your State",

           },

           countryId: {

               required: "Please Select Your Country",

           },

   newpassword: {

               required: "Please Enter Your Password",

           },

   cpassword: {

               required: "Please Enter Your Confirm Password",

           },

       question1: {

               required: "Please Select Your Question 1",

           },

   question2: {

               required: "Please Select Your Question 2",

           },

          
           
   question3: {

               required: "Please Select Your Question 3",

           },
           gender: {

         required: "Please Select Gender",

         },
         marital: {

            required: "Please Select Marital",

            },

   answer1: {

               required: "Please Enter Your Answer 1",

           },

   answer2: {

              required: "Please Enter Your Answer 2",           

           },

   answer3: {

              required: "Please Enter Your Answer 3",            

           },

           firstName: {

               required: "Please Enter Your First Name",

           },

   lastName: {

               required: "Please Enter Your Last Name",

           },

   

   business_no: {

               required: "Please Select Your Telephone ",                     

           },

   

   telephone1: {

               required: "Please Select Your Telephone ",                     

           },

   

   

   zip: {

               required: "Please Enter Your Zip",

                         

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

                  $(element).parent().parent().find('.Req_S').show();

   				},

   				success: function ( label, element ) {

   					// Add the span element, if doesn't exists, and apply the icon classes to it.

                  $(element).parent().parent().find('.Req_S').hide();

   					if ( !$( element ).next( "span" )[ 0 ] ) {

   						$( "<span class='glyphicon glyphicon-ok form-control-feedback'></span>" ).insertAfter( $( element ) );

   					}

   				},

   				highlight: function ( element, errorClass, validClass ) {

   					 $(element).closest('.form-group, .has-feedback').removeClass('has-success').addClass('has-error')

   					$( element ).next( "span" ).addClass( "glyphicon-remove" ).removeClass( "glyphicon-ok" );

                  $(element).parent().parent().find('.Req_S').show();

   				},

   				unhighlight: function ( element, errorClass, validClass ) {

   					$(element).closest('.form-group, .has-feedback').removeClass('has-error').addClass('has-success');

   					$( element ).next( "span" ).addClass( "glyphicon-ok" ).removeClass( "glyphicon-remove" );

                  $(element).parent().parent().find('.Req_S').hide();

   				}

     });



     $('input').on('keyup',function() {

      var input = $(this).val();

      if(input)

      {

         $(this).parent().parent().find('.Req_S').hide();

      }

      else

      {

         $(this).parent().parent().find('.Req_S').show();

      }

   });

   $('select').on('change',function() {

      var input = $(this).val();

      if(input)

      {

         $(this).parent().parent().find('.Req_S').hide();

      }

      else

      {

         $(this).parent().parent().find('.Req_S').show();

      }

   });

   

     $('#smartwizard').bootstrapWizard({

       'tabClass': 'nav nav-pills',

       'onNext': function(tab, navigation, index) {

         var $valid = $("#registrationForm").valid();

   if(index > 1)

   {

   $(".ddd").addClass('active1');

   }

   if(index == 1)

   { //alert();

   $(".ddd").removeClass('active1');

   }

         if (!$valid) {

           $validator.focusInvalid();

           return false;

         }

       },

       'onTabClick': function(activeTab, navigation, currentIndex, nextIndex) {

         if (nextIndex <= currentIndex) {

           return;

         }

         var $valid = $("#registrationForm").valid();

         if (!$valid) {

           $validator.focusInvalid();

           return false;

         }

         if (nextIndex > currentIndex+1){

          return false;

         }

       }

     });

   });

</script>

<script>

   $(document).ready(function() {

   

   

   $('#newpassword').keyup(function() {

    var password = $('#newpassword').val();

    if (checkStrength(password) == false) {

            //  $('#sign-up').attr('disabled', true);

         }

      });

      

   function checkStrength(password) {

    var strength = 0;

 

 

          //If password contains both lower and uppercase characters, increase strength value.

          if (password.match(/([a-z].*[A-Z])|([A-Z].*[a-z])/)) {

            strength += 1;

            $('.low-upper-case').addClass('text-success');

            $('.low-upper-case i').removeClass('fa-times').addClass('fa-check');

            $('#popover-password-top').addClass('hide');

 

 

         } else {

            $('.low-upper-case').removeClass('text-success');

            $('.low-upper-case i').addClass('fa-times').removeClass('fa-check');

            $('#popover-password-top').removeClass('hide');

         }

 

          //If it has numbers and characters, increase strength value.

          if (password.match(/([a-zA-Z])/) && password.match(/([0-9])/)) {

            strength += 1;

            $('.one-number').addClass('text-success');

            $('.one-number i').removeClass('fa-times').addClass('fa-check');

            $('#popover-password-top').addClass('hide');

 

         } else {

            $('.one-number').removeClass('text-success');

            $('.one-number i').addClass('fa-times').removeClass('fa-check');

            $('#popover-password-top').removeClass('hide');

         }

 

          //If it has one special character, increase strength value.

          if (password.match(/([!,%,&,@,#,$,^,*,?,_,~])/)) {

            strength += 1;

            $('.one-special-char').addClass('text-success');

            $('.one-special-char i').removeClass('fa-times').addClass('fa-check');

            $('#popover-password-top').addClass('hide');

 

         } else {

            $('.one-special-char').removeClass('text-success');

            $('.one-special-char i').addClass('fa-times').removeClass('fa-check');

            $('#popover-password-top').removeClass('hide');

         }

 

         if (password.length > 7) {

            strength += 1;

            $('.eight-character').addClass('text-success');

            $('.eight-character i').removeClass('fa-times').addClass('fa-check');

            $('#popover-password-top').addClass('hide');

 

         } else {

            $('.eight-character').removeClass('text-success');

            $('.eight-character i').addClass('fa-times').removeClass('fa-check');

            $('#popover-password-top').removeClass('hide');

         }

          if (strength < 2) {

            $('#result').removeClass()

            $('#password-strength').addClass('progress-bar-danger');

            $('#result').addClass('text-danger').text('Very Week');

            $('#password-strength').css('width', '10%');

         } else if (strength == 2) {

            $('#result').addClass('good');

            $('#password-strength').removeClass('progress-bar-danger');

            $('#password-strength').addClass('progress-bar-warning');

            $('#result').addClass('text-warning').text('Week')

            $('#password-strength').css('width', '60%');

            return 'Week'

         } else if (strength == 4) {

            $('#result').removeClass()

            $('#result').addClass('strong');

            $('#password-strength').removeClass('progress-bar-warning');

            $('#password-strength').addClass('progress-bar-success');

            $('#result').addClass('text-success').text('Strength');

            $('#password-strength').css('width', '100%');

 

            return 'Strong'

         }

 

      }

      

   });

   </script>
   <script>

   $(document).ready(function() {

   

   

   $('#cpassword').keyup(function() {

    var password12 = $('#cpassword').val();

    if (checkStrengthcon(password12) == false) {

            //  $('#sign-up').attr('disabled', true);

         }

      });

      

   function checkStrengthcon(password12) {

    var strengthfrom = 0;

          //If password contains both lower and uppercase characters, increase strength value.

          if (password12.match(/([a-z].*[A-Z])|([A-Z].*[a-z])/)) {

            strengthfrom += 1;

            $('.low-upper-casecon').addClass('text-success');

            $('.low-upper-casecon i').removeClass('fa-times').addClass('fa-check');

            $('#popover-password-top').addClass('hide');


         } else {

            $('.low-upper-casecon').removeClass('text-success');

            $('.low-upper-casecon i').addClass('fa-times').removeClass('fa-check');

            $('#popover-password-top').removeClass('hide');

         }

 

          //If it has numbers and characters, increase strength value.

          if (password12.match(/([a-zA-Z])/) && password12.match(/([0-9])/)) {

            strengthfrom += 1;

            $('.one-numbercon').addClass('text-success');

            $('.one-numbercon i').removeClass('fa-times').addClass('fa-check');

            $('#popover-password-top').addClass('hide');

 

         } else {

            $('.one-numbercon').removeClass('text-success');

            $('.one-numbercon i').addClass('fa-times').removeClass('fa-check');

            $('#popover-password-top').removeClass('hide');

         }

 

          //If it has one special character, increase strength value.

          if (password12.match(/([!,%,&,@,#,$,^,*,?,_,~])/)) {

            strengthfrom += 1;

            $('.one-special-charcon').addClass('text-success');

            $('.one-special-charcon i').removeClass('fa-times').addClass('fa-check');

            $('#popover-password-top').addClass('hide');

 

         } else {

            $('.one-special-charcon').removeClass('text-success');

            $('.one-special-charcon i').addClass('fa-times').removeClass('fa-check');

            $('#popover-password-top').removeClass('hide');

         }

 

         if (password12.length > 7) {
           
            strengthfrom += 1;

            $('.eight-charactercon').addClass('text-success');

            $('.eight-charactercon i').removeClass('fa-times').addClass('fa-check');

            $('#popover-password-top').addClass('hide');

 

         } else {

            $('.eight-charactercon').removeClass('text-success');

            $('.eight-charactercon i').addClass('fa-times').removeClass('fa-check');

            $('#popover-password-top').removeClass('hide');

         }

       
         var password = $('#newpassword').val();
var password12 = $('#cpassword').val();

if (password12 === password) {

   
    $('.confirm-charactercon').addClass('text-success');
    $('.confirm-charactercon i').removeClass('fa-times').addClass('fa-check');
    $('#popover-password-top').addClass('hide');
} else {
    $('.confirm-charactercon').removeClass('text-success');
    $('.confirm-charactercon i').addClass('fa-times').removeClass('fa-check');
    $('#popover-password-top').removeClass('hide');
}

          if (strengthfrom < 2) {

            $('#result').removeClass()

            $('#password-strengthcon').addClass('progress-bar-danger');

 

            $('#result').addClass('text-danger').text('Very Week');

            $('#password-strengthcon').css('width', '10%');

         } else if (strengthfrom == 2) {

            $('#result').addClass('good');

            $('#password-strengthcon').removeClass('progress-bar-danger');

            $('#password-strengthcon').addClass('progress-bar-warning');

            $('#result').addClass('text-warning').text('Week')

            $('#password-strengthcon').css('width', '60%');

            return 'Week'

         } else if (strengthfrom == 4) {

            $('#result').removeClass()

            $('#result').addClass('strong');

            $('#password-strengthcon').removeClass('progress-bar-warning');

            $('#password-strengthcon').addClass('progress-bar-success');

            $('#result').addClass('text-success').text('Strength');

            $('#password-strengthcon').css('width', '100%');

 

            return 'Strong'

         }

 

      }

      

   });

   </script>
   

</head>

<body>

    <?php 

if(isset(Auth::user()->id)!='')

{

    $data= DB::table('employees')->where('id',Auth::user()->id)->first();

   //  print_r($data);exit;

    if(isset($data->first_login) && $data->first_login==0)

    {

?>

<div id="myModal" class="modal fade">



    <div class="modal-dialog" style="width:55%">

        <div class="modal-content">

            <div class="modal-header">

                <a href="{{ route('employee.logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();"><button type="button" class="close" >&times;</button></a>

                <h4 class="modal-title">{{Auth::user()->type}} Registration </h4>

            </div>

            <div class="modal-body" style="display:inline-block;width: 100%;">

    <form action="{{route('employeeprofile.updatedetails',Auth::user()->id)}}" method="post" id="registrationForm" enctype="multipart/form-data">

              		{{csrf_field()}}

									{{method_field('POST')}}

   <div id="smartwizard">

    <ul class="nav nav-pills">

        <li class="active"><a href="#step-1" data-toggle="tab">Login Information</a></li>

        <li><a href="#step-2" data-toggle="tab">General Information</a></li>

        <li><a href="#step-3"  data-toggle="tab">Personal Information</a></li>

    </ul>

                  <br>

                  <div class="tab-content">

                     <div class="tab-pane active" data-step="0" id="step-1">

                        <div id="form-step-0" role="form" data-toggle="validator">

                           <div class="form-group">

                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top:2%;">

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-row">

                                    <label class="fsc-form-label" for="newpassword">New Password: </label>

                                 </div>

                                 <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                    <input type="hidden" name="employeeregisterupdate" value="1"> 

                                    <input type="password" class="form-control fsc-input" name="newpassword" id="newpassword" placeholder="Enter Your New Password" required>

                                    <span toggle="#newpassword" class="fa fa-fw fa-eye field-icon toggle-password" style="position: absolute;top: 9px;right: 19px;"></span>

                                    <div id="popover-password">

                                       <ul class="list-unstyled passwordbox">

                                         <li class=""><span class="low-upper-case"><i class="fa fa-times" aria-hidden="true"></i></span>&nbsp; 1 lowercase &amp; 1 uppercase</li>

                                         <li class=""><span class="one-number"><i class="fa fa-times" aria-hidden="true"></i></span> &nbsp;1 number (0-9)</li>

                                         <li class=""><span class="one-special-char"><i class="fa fa-times" aria-hidden="true"></i></span> &nbsp;1 Special Character (!@#$%^&*).</li>

                                         <li class=""><span class="eight-character"><i class="fa fa-times" aria-hidden="true"></i></span>&nbsp; Atleast 8 Character</li>

                                      </ul>

                                   </div>

                                 </div>

                                 <div class="col-md-1"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                              </div>

                           </div>

                           <div class="form-group">

                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top:2%;">

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-row">

                                    <label class="fsc-form-label" for="cpassword">Confirm Password: </label>

                                 </div>

                                 <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                    <input type="password" class="form-control fsc-input" name="cpassword" id="cpassword" equalto="#newpassword" placeholder="Enter Your Confirm Password" required>                                   
                                    <span toggle="#cpassword" class="fa fa-fw fa-eye field-icon toggle-password" style="position: absolute;top: 9px;right: 19px;"></span>

                                    <div id="popover-passwordconf">

                                       <ul class="list-unstyled passwordbox">

                                        
                                         <li class=""><span class="confirm-charactercon"><i class="fa fa-times" aria-hidden="true"></i></span>&nbsp; Password Match</li>


                                       </ul>
                                          
                                    </div>

                                 </div>

                                

                                 <div class="col-md-1"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                              </div>

                           </div>

                           <div class="form-group">

                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top:2%;">

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-row">

                                    <label class="fsc-form-label" for="cpassword">Reset Days: </label>

                                 </div>

                                 <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                    <div class="row">

                                       <div class="col-md-6 col-xs-6">

                                          <select name="reset" id="reset_days1" class="form-control fsc-input" required>

                                             <option value="">--Select--</option>

                                             <option value="30">30 </option>

                                             <option value="60">60 </option>

                                             <option value="90" selected>90 </option>

                                             <option value="120">120 </option>

                                          </select>

                                       </div>

                                       <div class="col-md-6 col-xs-6">

                                       <input name="reset_date" id="reset_date1" class="form-control fsc-input" readonly="">

                                       </div>

                                    </div>

                                 </div>

                              </div>

                           </div>

                           <div class="form-group">

                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top:2%;">

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-row">

                                    <label class="fsc-form-label" for="question1">Question 1: </label>

                                 </div>

                                 <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                    <select name="question1" id="question1" class="form-control fsc-input" required>

                                       <option value="">---Select---</option>

                                       <option value="What was your favorite place to visit as a child?">What was your favorite place to visit as a child?</option>

                                       <option value="Who is your favorite actor, musician, or artist?">Who is your favorite actor, musician, or artist?</option>

                                       <option value="What is the name of your favorite pet?">What is the name of your favorite pet?</option>

                                       <option value="In what city were you born?">In what city were you born?</option>

                                       <option value="What is the name of your first school?">What is the name of your first school?</option>

                                    </select>

                                 </div>

                                 <div class="col-md-1"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                              </div>

                           </div>

                           <div class="form-group">

                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top:2%;">

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-row">

                                    <label class="fsc-form-label" for="answer1">Answer 1:</label>

                                 </div>

                                 <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                    <input name="answer1" value="" required type="text" id="answer1" class="form-control fsc-input">

                                 </div>

                                 <div class="col-md-1"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                              </div>

                           </div>

                           <div class="form-group">

                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top:2%;">

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-row">

                                    <label class="fsc-form-label" for="question2">Question 2:</label>

                                 </div>

                                 <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                    <select name="question2" id="question2" required class="form-control fsc-input">

                                       <option value="">---Select---</option>

                                       <option value="What is your favorite movie?">What is your favorite movie?</option>

                                       <option value="What was the make of your first car?">What was the make of your first car?</option>

                                       <option value="What is your favorite color?">What is your favorite color?</option>

                                       <option value="What is your father's middle name?">What is your father's middle name?</option>

                                       <option value="What is the name of your first grade teacher?">What is the name of your first grade teacher?</option>

                                    </select>

                                 </div>

                                 <div class="col-md-1"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                              </div>

                           </div>

                           <div class="form-group">

                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top:2%;">

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-row">

                                    <label class="fsc-form-label" for="answer2">Answer 2:</label>

                                 </div>

                                 <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                    <input name="answer2" value="" required type="text" id="answer2" class="form-control fsc-input">

                                 </div>

                                 <div class="col-md-1"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                              </div>

                           </div>

                           <div class="form-group">

                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top:2%;">

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-row">

                                    <label class="fsc-form-label" for="question3">Question 3: </label>

                                 </div>

                                 <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                    <select name="question3" id="question3" required class="form-control fsc-input">

                                       <option value="">---Select---</option>

                                       <option value="What was your high school mascot?">What was your high school mascot?</option>

                                       <option value="Which is your favorite web browser?">Which is your favorite web browser?</option>

                                       <option value="In what year was your father born?">In what year was your father born?</option>

                                       <option value="What is the name of your favorite childhood friend?">What is the name of your favorite childhood friend?</option>

                                       <option value="What was your favorite food as a child?">What was your favorite food as a child?</option>

                                    </select>

                                 </div>

                                 <div class="col-md-1"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                              </div>

                           </div>

                           <div class="form-group">

                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top:2%;">

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-row">

                                    <label class="fsc-form-label" for="answer3">Answer 3:</label>

                                 </div>

                                 <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                    <input name="answer3" value="" required type="text" id="answer3" class="form-control fsc-input">

                                 </div>

                                 <div class="col-md-1"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                              </div>

                           </div><br><br>

    <ul class="pager wizard" style="width:93%;">

        <li class="next last" style="display:none;"><a href="#">Last</a></li>

        <li class="next"><a href="#">Next <i class="fa fa-arrow-right"></i></a></li>

      </ul>

                        </div>

                     </div>

                     <div class="tab-pane" id="step-2" data-step="2">

                        <div id="form-step-2" role="form" data-toggle="validator">

                          

                           <div class="form-group">

                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top:2%;">

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-row">		

                                    <label class="fsc-form-label">{{Auth::user()->type}} ID : </label>

                                 </div>

                                 <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                    <input type="text" class="form-control fsc-input" value="{{$data->employee_id}}" id="employee_id" name="employee_id" placeholder="{{Auth::user()->type}} ID" readonly>

                                 </div>

                                 <div class="col-sm-1"></div>

                              </div>

                           </div>

                           

                           <div class="form-group">

                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top:2%;">

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-row">		

                                    <label class="fsc-form-label">Name : </label>

                                 </div>

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                    <input type="text" class="form-control fsc-input textonly" id="firstName" value="{{$data->fname}}" name="firstName" placeholder="First Name" required readonly>

                                 </div>

                                 <div class="col-lg-2 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                    <input type="text" class="form-control fsc-input textonly" id="middleName" maxlength="1" value="{{$data->mname}}" minlength="1" name="middleName" placeholder="M" readonly>

                                 </div>

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                    <input type="text" class="form-control fsc-input textonly" id="lastName" name="lastName" value="{{$data->lname}}" placeholder="Last Name" readonly>

                                 </div>

                                 <div class="col-sm-1"></div>

                              </div>

                           </div>

                           <div class="form-group">

                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top:2%;">

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-row">		

                                    <label class="fsc-form-label">Email : </label>

                                 </div>

                                 <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                    <input type="email" class="form-control fsc-input" value="{{$data->email}}" id="email" name="email" placeholder="abc@abc.com" readonly>

                                 </div>

                                 <div class="col-sm-1"></div>

                              </div>

                           </div>

                           <div class="form-group">

                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top:2%;">

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-row">		

                                    <label class="fsc-form-label">Address 1 :</label>

                                 </div>

                                 <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                    <input type="text" value="{{$data->address1}}" class="form-control fsc-input" id="address1" name="address1" placeholder="Enter Your Address" required>

                                 </div>

                                 <div class="col-md-1"><span class="Req_S" @if($data->address1 !== '') style="display:none" @endif><i class="fa fa-asterisk"></i></span></div>

                              </div>

                           </div>

                           <div class="form-group">

                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top:2%;">

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-row">		

                                    <label class="fsc-form-label">Address 2 : </label>

                                 </div>

                                 <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                    <input type="text" value="{{$data->address2}}" class="form-control fsc-input" id="address2" name="address2" placeholder="Enter Your Address">

                                 </div>

                              </div>

                           </div>

                           

                            <div class="form-group">

                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top:2%;">

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-row">		

                                    <label class="fsc-form-label">Country :</label>

                                 </div>

                                 <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                      <select name="countryId" id="countries_states1" data-country="{{ $data->country }}" class="form-control bfh-countries fsc-input countryId">

                                      <option value="">Select</option>    

                                      <option value="USA" @if($data->country == 'USA') selected @endif>USA</option>

                                          <option value="IND" @if($data->country == 'IND') selected @endif>IND</option>

                                      </select>

                                 </div>

                                 <div class="col-md-1"><span class="Req_S" @if($data->country !== '') style="display:none" @endif><i class="fa fa-asterisk"></i></span></div>

                              </div>

                           </div>

                           <div class="form-group">

                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top:2%;">

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-row">		

                                    <label class="fsc-form-label">City / State / Zip:</label>

                                 </div>

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                    <input type="text" value="{{$data->city}}" class="form-control fsc-input textonly" id="city" name="city" placeholder="City">

                                 </div>

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                     <?php 
                                     //print_r($data->state);
                                                        $allstate=DB::table('statemaster')->where('countrycode',$data->country)->get();

                                                    ?>
                                                       <select name="state" id="stateold"  data-state="{{ $data->state }}" class="form-control fsc-input bfh-statesdemo">
                                                        @foreach($allstate as $allstlist)
                                                            <option value="{{$allstlist->code}}" <?php if($allstlist->code == $data->state): ?> selected="selected"<?php endif; ?>>{{$allstlist->code}}</option>
                                                        @endforeach
                                                    </select>
                                                    <select id="statenew" name="state"
                                                        class="form-control  bfh-states1demo" 
                                                        data-state="{{ $data->state }}" style="display: none;">

                                                    </select>
                                    

                                 </div>

                                 <div class="col-lg-2 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                    <input type="text" value="{{$data->zip}}" class="form-control fsc-input zip income_number" maxlength="6" minlength="5"  id="zip" name="zip" placeholder="Postel Code">

                                 </div>

                                 <div class="col-md-1"><span class="Req_S" @if($data->zip !== '' && $data->city !== '' && $data->state !== '') style="display:none" @endif><i class="fa fa-asterisk"></i></span></div>

                              </div>

                           </div>

                          <div class="form-group">

                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top:2%;">

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-row">		

                                    <label class="fsc-form-label">Telephone 1 :</label>

                                 </div>

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                    <input type="text" value="{{$data->telephone1}}" class="form-control fsc-input" id="telephoneNo1" name="telephoneNo1" placeholder="Telephone 1" required>

                                 </div>

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                    <select name="telephoneNo1Type" id="telephoneNo1Type" class="form-control fsc-input">
                                    <option value="">Select</option>

                                      <option value="Mobile" @if($data->telephone_type1 == 'Mobile') selected @endif>Mobile</option>

                                      <option value="Home" @if($data->telephone_type1 == 'Home') selected @endif>Home</option>

                                      <option value="Office" @if($data->telephone_type1 == 'Office') selected @endif>Office</option>

                                      <option value="Other" @if($data->telephone_type1 == 'Other') selected @endif>Other</option>

                                    </select>

                                 </div>

                                 <div class="col-lg-2 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                    <input type="text" value="{{$data->ext1}}" class="form-control fsc-input ext income_number" id="ext1" maxlength="5" minlength="2" name="ext1" placeholder="Ext" readonly>

                                 </div>

                                 <div class="col-md-1"><span class="Req_S" @if($data->telephone1 !== '' && $data->telephone_type1 !== '') style="display:none" @endif><i class="fa fa-asterisk"></i></span></div>

                              </div>

                           </div>

                           <div class="form-group">

                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top:2%;">

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-row">		

                                    <label class="fsc-form-label">Telephone 2 :</label>

                                 </div>

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                    <input type="text" value="{{$data->telephone2}}" class="form-control fsc-input" id="telephoneNo2" name="telephoneNo2" placeholder="Telephone 2">

                                 </div>

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                    <select name="telephoneNo2Type" id="telephoneNo2Type" class="form-control fsc-input">
                                    <option value="">Select</option>

                                      <option value="Mobile" @if($data->telephone_type2 == 'Mobile') selected @endif>Mobile</option>

                                      <option value="Home" @if($data->telephone_type2 == 'Home') selected @endif>Home</option>

                                      <option value="Office" @if($data->telephone_type2 == 'Office') selected @endif>Office</option>

                                      <option value="Other" @if($data->telephone_type2 == 'Other') selected @endif>Other</option>

                                </select>

                                 </div>

                                 <div class="col-lg-2 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                    <input type="text" value="{{$data->ext2}}" class="form-control fsc-input ext" id="ext2" maxlength="5" minlength="2" name="ext2" placeholder="Ext" readonly>

                                 </div>

                              </div>

                           </div>

                           @if($data->photo)

                           @php

                              $array_photo = explode('/',$data->photo);

                              $photo_name = $array_photo['5'];

                           @endphp

                           <div class="form-group">

                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top:2%;">

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-row">		

                                    <label class="fsc-form-label">Uploaded Photo : </label>

                                 </div>

                                 <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                       <a href="{{$data->photo}}" target="_blank"><img src="{{ $data->photo }}" width="100" height="100">

                                       {{$photo_name}}</a>

                                 </div>

                                 <div class="col-sm-1"></div>

                              </div>

                           </div>

                           @endif

                           <div class="form-group">

                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top:2%;">

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-row">		

                                    <label class="fsc-form-label">Upload Photo : </label>

                                 </div>

                                 <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                    <input name="photo" placeholder="Upload Service Image" class="form-control fsc-input" id="photo" type="file">

<input name="photo1" placeholder="Upload Service Image" class="form-control fsc-input" id="photo1" type="hidden"> 

                                 </div>

                                 <div class="col-sm-1"></div>

                              </div>

                           </div>

<input type="hidden" class="form-control fsc-input" readonly="" id="active" value="1" name="active" placeholder="">								

                        </div>

     <ul class="pager wizard">

        <li class="previous first" style="display:none;"><a href="#">First</a></li>

        <li class="previous"><a href="#"><i class="fa fa-arrow-left"></i> Previous</a></li>

        <li class="next last" style="display:none;"><a href="#">Last</a></li>

        <li class="next"><a href="#">Next <i class="fa fa-arrow-right"></i></a></li>

      </ul>

                     </div>

                     <div class="tab-pane" id="step-3" data-step="3">

                     <div id="form-step-3" role="form" data-toggle="validator">

                           <div class="form-group">

                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top:2%;">

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-row">		

                                    <label class="fsc-form-label">Gender : </label>

                                 </div>

                                 <div class="col-lg-4 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                               <select name="gender" id="gender" class="form-control fsc-input">

                                   <option value="">---Select---</option>

                                  <option value="Male">Male</option>

                                  <option value="Female">Female</option>

                                </select>
                           
                                 </div>
                                 <div class="col-md-1"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                              </div>

                           </div>

                           <div class="form-group">

                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top:2%;">

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-row">		

                                    <label class="fsc-form-label">Marital Status :  </label>

                                 </div>

                                 <div class="col-lg-4 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                   <select name="marital" id="marital" class="form-control fsc-input">

                                  <option value="">---Select---</option>

                                  <option value="Married">Married</option>

                                  <option value="Single">Single</option>

                                </select>                                   

                                 </div>
                                 <div class="col-md-1"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                              </div>

                           </div>

                           <div class="form-group">

                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top:2%;">

                              <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-row">		

                                 <label class="fsc-form-label">Date of Birth : </label>

                              </div>

                              <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                              <input type="text" class="form-control fsc-input datepicker" name="dob" id="dob" placeholder="MM/DD/YYYY">

                              </div>

                             

                           </div>

                        </div>

                        <div class="form-group">

                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top:2%;">

                              <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-row">		

                                 <label class="fsc-form-label">ID Proof 1 : </label>

                              </div>

                              <div class="col-lg-4 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                 <select name="pf1" class="form-control fsc-input" id="pf1">

                                  <option value="">Select Proof</option>

                                  <option value="Voter Id">Voter Id</option>

                                  <option value="Driving Licence">Driving Licence</option>

                                  <option value="Pan Card">Pan Card</option>

                                  <option value="Pass Port">Pass Port</option>

                                </select>

                              </div>

                              <div class="col-lg-4 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                 <input name="pfid1" placeholder="Upload Service Image" class="form-control fsc-input" id="pfid1" type="file">

                              </div>                                                           

                           </div>

                        </div>

                        <div class="form-group">

                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top:2%;">

                              <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-row">		

                                 <label class="fsc-form-label">ID Proof 2 : </label>

                              </div>

                              <div class="col-lg-4 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                 <select name="pf2" class="form-control fsc-input" id="pf2">

                                  <option value="">Select Proof</option>

                                 <option value="Voter Id">Voter Id</option>

                                  <option value="Driving Licence">Driving Licence</option>

                                  <option value="Pan Card">Pan Card</option>

                                  <option value="Pass Port">Pass Port</option>

                                </select>                                

                              </div>

                              <div class="col-lg-4 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                <input name="pfid2" placeholder="Upload Service Image" class="form-control fsc-input" id="pfid2" type="file">

                              </div>                              

                           </div>

                        </div>



                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 fsc-reg-sub-header-div modal-header" style="margin: 20px 0;background:#fff2b3 !important">

                              <h4 class="modal-title">Emergency Contact Information</h3>

                           </div>



                           <div class="form-group">

                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top:2%;">

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-row">		

                                    <label class="fsc-form-label">Person Name : </label>

                                 </div>

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                    <input type="text" class="form-control fsc-input textonly" id="firstName_1" name="firstName_1" placeholder="First Name">

                                 </div>

                                 <div class="col-lg-2 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                    <input type="text" class="form-control fsc-input textonly" id="middleName_1" maxlength="1" minlength="1" name="middleName_1" placeholder="M">

                                 </div>

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                    <input type="text" class="form-control fsc-input textonly" id="lastName_1" name="lastName_1" placeholder="Last Name">

                                 </div>

                              </div>

                           </div>

                           <div class="form-group">

                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top:2%;">

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-row">		

                                    <label class="fsc-form-label">Relationship : </label>

                                 </div>

                                 <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                    <input type="text" class="form-control fsc-input" name="relation" id="relation" placeholder="Relationship">

                                 </div>

                              </div>

                           </div>

                           <div class="form-tab">

                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top:2%;">
                              <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-row">		

                                 

                                 </div>
                                 <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12">

                                       <input type="checkbox" @if(!empty($agent->physical_1)) checked @endif class="" id="billingphical" name="billingphical" onclick="FillContact(this.form)">  <label>Same As Basic Address</label>

                                 </div>

                              </div>

                           </div>

                           <div class="form-group">

                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top:2%;">

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-row">		

                                    <label class="fsc-form-label">Address 1 : </label>

                                 </div>

                                 <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                   <input type="text" placeholder="Address 1" class="form-control fsc-input" name="address11" id="address11"> 

                                 </div>

                              </div>

                           </div>

                           <div class="form-group">

                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top:2%;">

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-row">		

                                    <label class="fsc-form-label">City / State / Zip : </label>

                                 </div>

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                     <input type="text"  class="form-control fsc-input" id="ecity" name="ecity" placeholder="City">

                                 </div>

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                      
                                       <select name="estate" id="estatesffff" data-country="USA" class="form-control fsc-input bfh-statesdddsss">
                                                        @foreach($allstate as $allstlist)
                                                            <option value="{{$allstlist->code}}" <?php if($allstlist->code == $data->state): ?> selected="selected"<?php endif; ?>>{{$allstlist->code}}</option>
                                                        @endforeach
                                                    </select>
                                     

                                 </div>

                                 <div class="col-lg-2 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                    <input type="text" class="form-control fsc-input income_number" id="ezipcode" name="ezipcode" placeholder="Zip">

                                 </div>

                              </div>

                           </div>

                           <div class="form-group" id="test">

                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top:2%;">

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-row">		

                                    <label class="fsc-form-label">Telephone 1 : </label>

                                 </div>

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                    <input type="text" class="form-control fsc-input" data-country="USA" id="etelephone1" name="etelephone1" placeholder="(000) 0000000">

                                 </div>

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                       <select name="eteletype1" id="eteletype1" class="form-control fsc-input">
                                                <option value="">Select</option>
                                                   <option value="Mobile">Mobile</option>

                                                   <option value="Home">Home</option>

                                                   <option value="Office">Office</option>

                                                   <option value="Other">Other</option>

                                                   </select>

                                 </div>

                                 <div class="col-lg-2 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                    <input type="text" class="form-control fsc-input ext income_number" maxlength="5" readonly id="eext1" name="eext1"  placeholder="Ext">

                                 </div> 

                              </div>

                           </div>

                           <div class="form-group">

                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top:2%;">

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-row">		

                                    <label class="fsc-form-label">Telephone 2 : </label>

                                 </div>

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-row">

                                       <input type="text" class="form-control fsc-input " data-country="USA" id="etelephone2" name="etelephone2" placeholder="(000) 000 0000">

                                 </div>

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-row">

                                    <select name="eteletype2" id="eteletype2" class="form-control fsc-input">
                                    <option value="">Select</option>
                                       <option value="Mobile">Mobile</option>

                                       <option value="Home">Home</option>

                                       <option value="Office">Office</option>

                                       <option value="Other">Other</option>

                                    </select>

                                 </div>

                                 <div class="col-lg-2 col-md-12 col-sm-12 col-xs-12 fsc-form-row">

                                    <input type="text" class="form-control fsc-input ext income_number" maxlength="5" readonly id="eext2" name="eext2" placeholder="Ext">												</div> 

                                 </div> 										                                    

                              </div>

                           </div>

                           <div class="form-group">

                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top:2%;">

                                 <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-row">		

                                    <label class="fsc-form-label">Note For Emergency : </label>

                                 </div>

                                 <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">

                                     <textarea name="comments1" id="comments1" rows="1" class="form-control fsc-input"></textarea>

                                 </div>

                              </div>

                           </div>

                           <div class="form-group">

                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top:2%;margin-bottom:2%;">

                           <center><input type="submit" value="Save" class="btn btn-success" style="
    border: 0.6px solid #0F2A70;
    background: #1885f2 !important;
    display: block;
    border-radius: 11px !important;
    width: 100%;
    font-size: 16px;
    font-weight: bold;
    color: #fff;
    padding: 6px 0;
    margin-bottom: 20px;
    text-align: center;
width:78px !important; height:26px !important; padding:0px !important
"></center>

                           </div>

                           </div>

                           <ul class="pager wizard">

        <li class="previous first" style="display:none;"><a href="#">First</a></li>

        <li class="previous"><a href="#"><i class="fa fa-arrow-left"></i> Previous</a></li>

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



<?php

    }

}

if(!empty($data->country))
{
    $country=$data->country;
}else{
     $country='';
}
if(!empty($data->state))
{
    $state=$data->state;
}else
{
    $state='';
}
if(!empty($data->zip))
{
    $zip=$data->zip;
}else{
    $zip='';
}
if(!empty($data->telephone1))
{
    $telephone1=$data->telephone1;
}else{
     $telephone1='';
}
if(!empty($data->telephone2))
{
    $telephone2=$data->telephone2;
}else{
    $telephone2='';
}
if(!empty($data->telephone_type1))
{
    $telephone_type1=$data->telephone_type1;
}else{
    $telephone_type1='';
}
if(!empty($data->telephone_type2))
{
    $telephone_type2=$data->telephone_type2;
}else
{
    $telephone_type2='';
}
if(!empty($data->ext1))
{
    $ext1=$data->ext1;
}else
{
    $ext1='';
}
if(!empty($data->ext2))
{
    $ext2=$data->ext2;
}else{
    $ext2='';
}
?>




<script>

   function FillContact(f)

    {

        if (f.billingphical.checked == true) {

        f.address11.value = f.address1.value;

        f.ecity.value = f.city.value;

        //f.estate.value = f.stateId.value;

        f.ezipcode.value = f.zip.value;

        f.etelephone1.value = f.telephoneNo1.value;

        f.eteletype1.value = f.telephoneNo1Type.value;

        f.eext1.value = f.ext1.value;

        f.etelephone2.value = f.telephoneNo2.value;

        f.eteletype2.value = f.telephoneNo2Type.value;

        f.eext2.value = f.ext2.value;

        }

        else

        {

         f.address11.value = '';

        f.ecity.value = '';

        f.estate.value = '';

        f.ezipcode.value = '';

        f.etelephone1.value = '';

        f.eteletype1.value = '';

        f.eext1.value = '';

        f.etelephone2.value = '';

        f.eteletype2.value = '';

        f.eext2.value = '';

        }

    }

   $('#myModal').modal({

    backdrop: 'static',

    keyboard: false

});

$(document).ready(function() 

{    

   $(document).on('click', '.toggle-password', function() {

                $(this).toggleClass("fa-eye fa-eye-slash");

                var input = $("#newpassword ");

                input.attr('type') === 'password' ? input.attr('type', 'text') : input.attr('type',

                    'password')

            });
           

   $("#etelephone1").mask("(999) 999-9999");

   $('.datepicker').mask("99/99/9999");

         $("#etelephone2").mask("(999) 999-9999");

         $('#ezipcode').mask("99999");

         $('#eteletype1').on('change', function() {

            if (this.value == 'Office') {

                document.getElementById('eext1').removeAttribute('readonly');

            } else {

                document.getElementById('eext1').readOnly = true;

                $('#eext1').val('');

            }

        });

        $('#eteletype2').on('change', function() {

            if (this.value == 'Office') {

                document.getElementById('eext2').removeAttribute('readonly');

            } else {

                document.getElementById('eext2').readOnly = true;

                $('#eext2').val('');

            }

        });
     
        
              var id = "{{$country}}";
        

   if (id == 'USA') {

      $("#telephoneNo1").mask("(999) 999-9999");

      $("#telephoneNo2").mask("(999) 999-9999");

      $("#zip").mask("99999");

   } else if (id == 'IND') {

      $("#telephoneNo1").mask("99999 99999");

      $("#telephoneNo2").mask("99999 99999");

      $("#zip").mask("999999");

   }

   $('.datepicker').datepicker();

   $('#countries_states1').trigger('change');

   $('#state').val('{{$state}}');

   $('#zip').val('{{$zip}}');

   $("#telephoneNo1").val("{{$telephone1}}");

   $("#telephoneNo2").val("{{$telephone2}}");

   $("#telephoneNo1Type").val("{{$telephone_type1}}");

   $("#telephoneNo2Type").val("{{$telephone_type2}}");

   $("#ext1").val("{{$ext1}}");

   $("#ext2").val("{{$ext2}}");

    $(".income_number").on("input", function(evt) 

    {

		var self = $(this);

		self.val(self.val().replace(/[^\d].+/, ""));

		if ((evt.which < 48 || evt.which > 57)) 

		{

			evt.preventDefault();

		}

    });

});    



</script>

<script>

   

   $(document).ready(function() {

      var reset = parseInt($('#reset_days1').val());

      var date = new Date();

      var t = new Date();

      //var n = $("#resetdays").val(); 

      //alert(offset);

      t.setDate(t.getDate() + reset);

      var month = "0" + (t.getMonth() + 1);

      var date = "0" + t.getDate();



      const monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "June", "July", "Aug", "Sept", "Oct",

         "Nov", "Dec"

      ];

      const d = new Date();



      month = month.slice(-2);

      date = date.slice(-2);

      var date =  month+"/"+date+"/"+t.getFullYear();

      // var date = monthNames[t.getMonth()] + "-" + date + "-" + t.getFullYear();

      $('#reset_date1').val(date);

      $('#reset_days1').on('change', function() {

            var reset = parseInt($('#reset_days1').val());

            var date = new Date();

            var t = new Date();

            //var n = $("#resetdays").val(); 

            //alert(offset);

            t.setDate(t.getDate() + reset);

            var month = "0" + (t.getMonth() + 1);

            var date = "0" + t.getDate();



            const monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "June", "July", "Aug", "Sept", "Oct",

               "Nov", "Dec"

            ];

            const d = new Date();



            month = month.slice(-2);

            date = date.slice(-2);

            var date =  month+"/"+date+"/"+t.getFullYear();

            // var date = monthNames[t.getMonth()] + "-" + date + "-" + t.getFullYear();

            $('#reset_date1').val(date);

      });

   });
$(document).ready(function() {
   $('#countries_states1').on('change',function() {
        var countcode=$('#countries_states1').find(":selected").text();
          $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                type: "post",
                url: "{{ route('statulist') }}",
                data: {
                    countcode: countcode
                },
                success: function(response) {
                    $('#stateold').hide();
                    $('#statenew').show();
                   $('#statenew').html(response.result);
                }
               }); 
    });
});
</script>

<div style="background:url(<?php echo url('public/img/with_trn.png');?>) repeat left top; position:fixed; width:100%; height:100%; left:0px; top:0px; z-index:999999;display:none;" id="full_page_loader">
<div style="position:absolute; left:0px; top:0px; width:100%; height:100%; background:url(<?php echo url('public/img/load.gif');?>) no-repeat center center;"></div>
</div>

<div id="wrapper">

    @include('employee.employeelayouts.header')

    @include('employee.employeelayouts.sidebar')

        @section('main-content')

        @show

@include('employee.employeelayouts.footer')

</div>  
      

</body>

</html>