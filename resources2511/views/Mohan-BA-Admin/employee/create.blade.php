@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
@php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
@endphp
<!-- MAIN -->
<style type="text/css">
   .form-control:active,
   .form-control:focus,
   .form-control:focus:active {
      background-color: rgb(255, 250, 205) !important;
   }

   .has-error .form-control {
      border-color: #fb3b37;
   }

   .has-error .help-block {
      color: #fb3b37;
   }

   .error {
      color: #fb3b37 !important;
      font-weight: 700 !important;
      text-align: left !important;
   }

   .error.form-control {
      border-color: #fb3b37;
   }

   .Req_S {
      color: red;
   }

@media (max-width:991px) {
   .form-tab label {padding-left: 15px !important;}
   .form-tab .col-md-1{padding-left: 15px !important; margin-top: 5px;}
}
@media (max-width:420px) {
   .panel-body {
      /* margin-top: 220px !important; */
      margin-top: 0px !important;
      padding:0;
   }
}
   @media only screen and (min-width: 421px) and (max-width: 768px) {
   .panel-body {
      /* margin-top: 140px !important; */
      margin-top: 0px !important;
   }
}
@media only screen and (min-width: 481px) and (max-width: 991px) {
   .col-xs-12 {
      width: 100%;
      margin-bottom: 5px;
   }
}
@media (max-width:480px) {
   .col-xs-3,.col-xs-4,.col-xs-5,.col-xs-6{width: 100%;}
}

</style>

<section class="content-header">
   <div class="row">
      <div class="pull-left" style="padding-left: 15px;">
            <a href="{{url('/Ganesh-Admin/employee')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;">Add Employee / User</h3>
      </div>
   </div>
</section>
<div class="">
   <div class="main-content">
      <!-- MAIN CONTENT -->
      <div class="container-fluid">
         <div class="panel">
            <div class="panel-body" style="padding: 0;">
               <div class="">
                  <div class="">
                     <form method="post" id="saveEmployee" action="{{route('employee.store')}}" enctype="multipart/form-data">
                        {{csrf_field()}}
                        <div class="col-md-12">
                           <div class="form-tab">
                              <label class="col-md-4">Type : </label>
                              <div class="col-lg-5 col-md-8">
                                 <!-- <div class="row">
                                    <div class="col-md-6">
                                       <label class="fancy-radio">
                                          <input name="type" value="Employee" id="employee" type="radio" checked onclick="show2();">
                                          <span><i></i>Employee</span>
                                       </label>
                                    </div>
                                    <div class="col-md-4">
                                       <label class="fancy-radio">
                                          <input name="type" value="User" id="user" type="radio" onclick="show1();">
                                          <span><i></i>User</span>
                                       </label>
                                    </div>

                                 </div> -->
                                 <div class="row">
                                 <div class="col-md-6">
                                    <select id="userType" class="form-control" name="type" onchange="toggleUserType()">
                                          <option value="Employee" selected>Employee</option>
                                          <option value="User">User</option>
                                    </select>
                                 </div>
                                 </div>
                              </div>
                           </div>
                           <div class="form-tab">
                              <label class="col-md-4">
                                 <span id="div1">Employee ID : </span> <span id="div2" style="display:none"> User ID : </span> </label>
                              <div class="col-lg-5 col-md-8">
                                 <div class="row">
                                    <div class="col-md-4">
                                       <input type="text" class="form-control" placeholder="DMI-EE-{{$next_emp_suggestion}}" value="DMI-EE-{{$next_emp_suggestion}}" id="employee_id" name="employee_id">
                                    </div>
                                    <div class="col-md-8">
                                       <div id="email_status"></div>
                                       @if ($errors->has('employee_id'))
                                       <span class="help-block">
                                          <strong>{{ $errors->first('employee_id') }}</strong>
                                       </span>
                                       @endif
                                       <div class="employeeError" role="alert" style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;"></div>
                                    </div>
                                 </div>
                              </div>
                              <!-- <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div> -->
                           </div>


                           <div class="form-tab">
                              <label class="col-md-4">Name :</label>
                              <div class="col-lg-5 col-md-7 col-xs-11">
                                 <div class="row">
                                    <div class="col-md-2 col-xs-3">

                                       <select name="typename" id="typename" class="form-control">
                                          <option value="mr">Mr.</option>
                                          <option value="mrs">Mrs.</option>
                                          <option value="miss">Miss.</option>
                                       </select>

                                    </div>
                                    <div class="col-md-4 col-xs-3 {{ $errors->has('fname') ? ' has-error' : '' }}">
                                       <input type="text" name="fname" id="fname" class="form-control" placeholder="First Name">
                                       @if ($errors->has('fname'))
                                       <span class="help-block">
                                          <strong>{{ $errors->first('fname') }}</strong>
                                       </span>
                                       @endif
                                    </div>
                                    <div class="col-md-2 col-xs-3 ">
                                       <input type="text" name="mname" id="mname" data-inputmask-regex="[A-Za-z]{2}-[\w]{2}-\d{2}" maxlength="1" class="form-control" placeholder="M">

                                    </div>
                                    <div class="col-md-4 col-xs-3 {{ $errors->has('lname') ? ' has-error' : '' }}">
                                       <input type="text" name="lname" id="lname" class="form-control" placeholder="Last Name">
                                       @if ($errors->has('lname'))
                                       <span class="help-block">
                                          <strong>{{ $errors->first('lname') }}</strong>
                                       </span>
                                       @endif
                                    </div>
                                 </div>
                              </div>
                              <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                           </div>

                           <div class="form-tab {{ $errors->has('address1') ? ' has-error' : '' }}">
                              <label class="col-md-4">Address 1 :</label>
                              <div class="col-lg-5 col-md-7 col-xs-11">
                                 <input type="text" id="address1" name="address1" placeholder="Address 1" class="form-control">
                                 @if ($errors->has('address1'))
                                 <span class="help-block">
                                    <strong>{{ $errors->first('address1') }}</strong>
                                 </span>
                                 @endif
                                 <!--<textarea class="form-control" rows="1" id="address1" name="address1" placeholder="Address 1"></textarea>-->

                              </div>
                              <div class="col-md-1 col-xs-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                           </div>


                           <div class="form-tab">
                              <label class="col-md-4">Address 2 :</label>
                              <div class="col-lg-5 col-md-8">
                                 <input type="text" id="address2" name="address2" placeholder="Address 2" class="form-control">
                                 @if ($errors->has('address2'))
                                 <span class="help-block">
                                    <strong>{{ $errors->first('address2') }}</strong>
                                 </span>
                                 @endif
                                 <!--<textarea class="form-control" rows="1" id="address2" name="address2" placeholder="Address 2"> </textarea>-->

                              </div>
                           </div>
                           <div class="form-tab {{ $errors->has('country') ? ' has-error' : '' }}">
                              <label class="col-md-4">Country :</label>
                              <div class="col-lg-5 col-md-8">
                                 <div class="row">
                                    <div class="col-lg-5 col-md-4 col-sm-12 col-xs-12">
                                       <select name="country" id="countries_states1" data-country="USA" class="form-control bfh-countries countryId">
                                          <option value="">Select</option>
                                          <option value="USA">USA</option>
                                          <option value="India">India</option>
                                       </select>
                                       @if ($errors->has('country'))
                                       <span class="help-block">
                                          <strong>{{ $errors->first('country') }}</strong>
                                       </span>
                                       @endif
                                    </div>
                                 </div>
                              </div>
                              <!-- <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div> -->
                           </div>
                           <div class="form-tab {{ $errors->has('city') ? ' has-error' : '' }}{{ $errors->has('state') ? ' has-error' : '' }}{{ $errors->has('zip') ? ' has-error' : '' }}">
                              <label class="col-md-4">City / State / Zip :</label>
                              <div class="col-lg-5 col-md-7 col-xs-11">
                                 <div class="row">
                                    <div class="col-lg-5 col-md-4  col-xs-12  {{ $errors->has('city') ? ' has-error' : '' }}">
                                       <input type="text" name="city" id="city" class="form-control" placeholder="City">
                                       @if ($errors->has('city'))
                                       <span class="help-block">
                                          <strong>{{ $errors->first('city') }}</strong>
                                       </span>
                                       @endif
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-xs-6">
                                       <?php
                                       $allstate = DB::table('statemaster')->where('countrycode', 'USA')->get();

                                       ?>
                                       <select id="stateold" name="state" class="form-control  bfh-states1" data-country="countries_states1" data-state="">
                                          <option value="">Select</option>
                                          @foreach($allstate as $allstlist)
                                          <option value="{{$allstlist->code}}">{{$allstlist->code}}</option>
                                          @endforeach
                                       </select>
                                       <select name="state" id="stateId" class="form-control bfh-statesdello" placeholder="State" data-country="countries_states1" data-state="GA" style="display:none;">
                                       </select>
                                    </div>

                                    <div class="col-lg-4 col-md-4  col-xs-6  {{ $errors->has('zip') ? ' has-error' : '' }}">
                                       <input type="text" id="zip" name='zip' maxlength="6" class="form-control" placeholder="Zip">
                                       @if ($errors->has('zip'))
                                       <span class="help-block">
                                          <strong>{{ $errors->first('zip') }}</strong>
                                       </span>
                                       @endif
                                    </div>
                                 </div>
                              </div>
                              <div class="col-md-1 col-xs-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                           </div>



                           <div class="form-tab {{ $errors->has('telephone1') ? ' has-error' : '' }} {{ $errors->has('telephone_type1') ? ' has-error' : '' }}">
                              <label class="col-md-4">Telephone 1 :</label>
                              <div class="col-lg-5 col-md-7 col-xs-11">
                                 <div class="row">
                                    <div class="col-lg-5 col-md-4 col-xs-12">
                                       <input type="tel" class="form-control telephone1" id="telephone1" name="telephone1" maxlength="15" onkeypress="return isNumberKey(event)">
                                       @if ($errors->has('telephone1'))
                                       <span class="help-block">
                                          <strong>{{ $errors->first('telephone1') }}</strong>
                                       </span>
                                       @endif
                                       <div class="telError" role="alert" style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;"></div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-xs-6">
                                       <select name="telephone_type1" id="telephone_type1" class="form-control">
                                          <option value="">Select</option>
                                          <option value='Mobile'>Mobile</option>
                                          <option value='Home'>Home</option>
                                          <option value='Work'>Work</option>
                                          <option value='Office'>Office</option>
                                          <option value='Other'>Other</option>
                                          <option value='Direct'>Direct</option>
                                       </select>
                                       @if ($errors->has('telephone_type1'))
                                       <span class="help-block">
                                          <strong>{{ $errors->first('telephone_type1') }}</strong>
                                       </span>
                                       @endif
                                    </div>
                                    <div class="col-lg-4 col-md-4  col-xs-6">
                                       <input type="text" class="form-control" id="ext1" readOnly maxlength="5" name='ext1' placeholder="Extension">
                                    </div>
                                 </div>
                              </div>
                              <div class="col-md-1 col-xs-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                           </div>

                           <div class="form-tab">
                              <label class="col-md-4">Telephone 2 :</label>
                              <div class="col-lg-5 col-md-8">
                                 <div class="row">
                                    <div class="col-lg-5 col-md-4 col-xs-12">

                                       <input type="tel" class="form-control fsc-input" id="telephone2" name='telephone2' maxlength="15">

                                    </div>

                                    <div class="col-lg-3 col-md-4 col-xs-6">
                                       <select name="telephone_type2" id="telephone_type2" class="form-control">
                                          <option value="">Select</option>
                                          <option value='Mobile'>Mobile</option>
                                          <option value='Home'>Home</option>
                                          <option value='Work'>Work</option>
                                          <option value='Office'>Office</option>
                                          <option value='Other'>Other</option>
                                          <option value='Direct'>Direct</option>
                                       </select>
                                       @if ($errors->has('telephone_type2'))
                                       <span class="help-block">
                                          <strong>{{ $errors->first('telephone_type2') }}</strong>
                                       </span>
                                       @endif
                                    </div>
                                    <div class="col-lg-4 col-md-4  col-xs-6">
                                       <input type="text" class="form-control" id="ext2" readOnly maxlength="5" name='ext2' placeholder="Extension">
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <div class="form-tab {{ $errors->has('fax') ? ' has-error' : '' }} {{ $errors->has('telephone_type2') ? ' has-error' : '' }}">
                              <label class="col-md-4">Fax : </label>
                              <div class="col-lg-5 col-md-8">
                                 <div class="row">
                                    <div class="col-lg-5 col-md-4 col-sm-12 col-xs-12">

                                       <input type="tel" class="form-control fsc-input" id="fax" name="fax" maxlength="15">
                                       @if ($errors->has('fax'))
                                       <span class="help-block">
                                          <strong>{{ $errors->first('fax') }}</strong>
                                       </span>
                                       @endif
                                    </div>

                                 </div>
                              </div>
                           </div>

                           <div class="form-tab {{ $errors->has('personalemail') ? ' has-error' : '' }}">
                              <label class="col-md-4">Personal Email :</label>
                              <div class="col-lg-5 col-md-8">
                                 <div class="row">
                                    <div class="col-lg-12 col-md-10 col-sm-12 col-xs-12">
                                       <input type="text" class="form-control" id="personalemail" name="personalemail" placeholder="Personal email">                                       
                                    </div>
                                 </div>
                              </div>
                             
                           </div>

                           <div class="form-tab {{ $errors->has('email') ? ' has-error' : '' }}">
                              <label class="col-md-4">DMI Email :</label>
                              <div class="col-lg-5 col-md-7 col-xs-11">
                                 <div class="row">
                                    <div class="col-lg-12 col-md-10 col-sm-12 col-xs-12">
                                       <input type="text" class="form-control" id="email" name="email" placeholder="DMI Email">
                                       @if ($errors->has('email'))
                                       <span class="help-block">
                                          <strong>{{ $errors->first('email') }}</strong>
                                       </span>
                                       @endif
                                       <div class="emailError" role="alert" style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;"></div>
                                    </div>
                                 </div>
                              </div>
                              <div class="col-md-1 col-xs-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                           </div>

                           <div class="form-tab {{ $errors->has('photo') ? ' has-error' : '' }}">
                              <label class="col-md-4">Picture : </label>
                              <div class="col-lg-5 col-md-8">
                                 <div class="row">
                                    <div class="col-lg-5 col-md-3 col-sm-4 col-xs-6">
                                       <input type="file" class="form-control" id="photo" name="photo" placeholder="Photo">
                                       @if ($errors->has('photo'))
                                       <span class="help-block">
                                          <strong>{{ $errors->first('photo') }}</strong>
                                       </span>
                                       @endif
                                    </div>
                                 </div>
                              </div>
                           </div>

                           <div class="form-tab"style="margin-top: 10px;">

                              <div class="col-md-7 col-md-offset-3">
                                 <div class="btn-box">
                                    <ul>
                                       <li>
                                          <button type="submit" class="btn_new_save" >Save</button>   
                                       </li>
                                       <li>
                                          <a href='{{url('/Ganesh-Admin/employee')}}' class="btn_new_cancel"> Cancel </a>
                                       </li>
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
      </div>
   </div>
</div>

<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.2/dist/additional-methods.js"></script>
<script type="text/javascript">
   function isNumberKey(evt) {
      var charCode = (evt.which) ? evt.which : event.keyCode
      console.log(charCode);
      if (charCode == 46) {
         return true;
      }
      if (charCode > 31 && (charCode < 48 || charCode > 57))
         return false;
      return true;
   }
   $(document).ready(function() {
      $(".numbersonly").keyup(function() {
         var text = $(this).val();
         if (!$.isNumeric(text)) {
            $('.telError').text('Please enter numbers only.').show();
         } else {
            $('.telError').text('').hide();
         }
      });
      $('#saveEmployee').validate({ // initialize the plugin
         rules: {
            employee_id: {
               required: true,
               remote: function() {
                  var employee_id = $('#employee_id').val();
                  if (employee_id != '') {
                     $.ajaxSetup({
                        headers: {
                           'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                     });
                     $.ajax({
                        type: "POST",
                        url: "{{route('employee.uniqueIDValidation')}}",
                        data: {
                           employee_id: employee_id,
                        },
                        dataType: "json",
                        success: function(result, status, xhr) {
                           console.log(result['employee_id']);
                           if (result['employee_id'] == employee_id) {
                              $('.employeeError').text('Employee ID is already used').show();
                              $(':button[type="submit"]').prop('disabled', true);
                           } else {
                              $('.employeeError').text('').hide();
                              $(':button[type="submit"]').prop('disabled', false);
                           }

                        },
                     });
                  }
               },
            },
            fname: {
               required: true,
            },
            lname: {
               required: true,
            },
            address1: {
               required: true,
            },
            city: {
               required: true,
            },
            state: {
               required: true,
            },
            zip: {
               required: true,
            },
            telephone1: {
               required: true,
               pattern: /^[+]*[(]{0,9}[0-9]{0,9}[)]{0,9}[-\s\./0-9]*$/,
            },
            ext1: {
               number: true
            },
            ext2: {
               number: true
            },
            email: {
               required: true,
               email: true,
               remote: function() {
                  var email = $('#email').val();
                  if (email != '') {
                     $.ajaxSetup({
                        headers: {
                           'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                     });
                     $.ajax({
                        type: "POST",
                        url: "{{route('employee.emailValidation')}}",
                        data: {
                           email: email,
                        },
                        dataType: "json",
                        success: function(result, status, xhr) {
                           if (result['email'] == email) {
                              $('.emailError').text('The email has already been taken.').show();
                              $(':button[type="submit"]').prop('disabled', true);
                           } else {
                              $('.emailError').text('').hide();
                              $(':button[type="submit"]').prop('disabled', false);
                           }

                        },
                     });
                  }
               },
            },
            photo: {
               extension: "jpeg,png,jpg,gif,svg",
               //              livefilesize: 2097152,
            },
         },
         messages: {
            fname: {
               required: "The fname field is required.",
            },
            lname: {
               required: "The lname field is required.",
            },
            address1: {
               required: "The address1 field is required.",
            },
            city: {
               required: "The city field is required.",
            },
            state: {
               required: "The state field is required.",
            },
            zip: {
               required: "The zip field is required.",
            },
            telephone1: {
               required: "The telephone1 field is required.",
               pattern: "Please enter numbers only",
            },
            ext1: {
               number: "Please enter numbers only"
            },
            ext2: {
               number: "Please enter numbers only"
            },
            email: {
               required: "The email field is required.",
            },
            photo: {
               extension: "Only jpeg,png,jpg,gif,svg file is allowed!",
               //                livefilesize : "file size must be less than 2MB",
            },
         },
         errorPlacement: function(error, element) {
            if (element.hasClass('select2') && element.next('.select2-container').length) {
               error.insertAfter(element.next('.select2-container'));
            } else if (element.parent('.input-group').length) {
               error.insertAfter(element.parent());
            } else if (element.prop('type') === 'radio' && element.parent('.radio-inline').length) {
               error.insertAfter(element.parent().parent());
            } else if (element.prop('type') === 'checkbox' || element.prop('type') === 'radio') {
               error.appendTo(element.parent().parent());
            } else {
               error.insertAfter(element);
            }
            $(element).parent().parent().find('.Req_S').show();
         }
      });


      $('input').on('keyup', function() {
         var input = $(this).val();
         var name = $(this).attr('name');

         if (input) {
            if (name == 'city' || name == 'state' || name == 'zip') {
               var city = $('#city').val();
               var state = $('#state').val();
               var zip = $('#zip').val();
               if (city !== '' && state !== '' && zip !== '') {
                  $(this).parent().parent().parent().parent().find('.Req_S').hide();
               } else {
                  // $(this).parent().parent().parent().parent().find('.Req_S').show();
               }
            } else if (name == 'fname' || name == 'lname') {

               var fname = $('#fname').val();
               var lname = $('#lname').val();

               if (fname !== '' && lname !== '') {

                  $(this).parent().parent().parent().parent().find('.Req_S').hide();
               } else {
                  // $(this).parent().parent().parent().parent().find('.Req_S').show();
               }
            } else if (name == 'telephone1') {
               var telephone1 = $('#telephone1').val();
               var telephone_type1 = $('#telephone_type1').val();
               if (telephone_type1 == 'Office') {
                  if (telephone1 !== '' && telephone_type1 !== '') {
                     $(this).parent().parent().parent().parent().find('.Req_S').hide();
                  } else {
                     //$(this).parent().parent().parent().parent().find('.Req_S').show();
                  }
               } else {
                  if (telephone1 !== '' && telephone_type1 !== '') {
                     $(this).parent().parent().parent().parent().find('.Req_S').hide();
                  } else {
                     //$(this).parent().parent().parent().parent().find('.Req_S').show();
                  }
               }
            } else if (name == 'email') {
               var email = $('#email').val();
               if (email !== '') {
                  $(this).parent().parent().parent().parent().find('.Req_S').hide();
               } else {
                  //$(this).parent().parent().parent().parent().find('.Req_S').show();
               }
            } else {
               $(this).parent().parent().find('.Req_S').hide();
            }
         } else {
            if (name == 'city' || name == 'state' || name == 'zip' || name == 'telephone1' || name == 'telephone_type1' || fname !== '' || lname !== '') {
               $(this).parent().parent().parent().parent().find('.Req_S').show();
            } else {
               // $(this).parent().parent().find('.Req_S').show();
            }
         }
      });
      $('textarea').on('keyup', function() {
         var input = $(this).val();
         if (input) {
            $(this).parent().parent().find('.Req_S').hide();
         } else {
            //$(this).parent().parent().find('.Req_S').show();
         }
      });
      $('select').on('change', function() {
         var input = $(this).val();
         var name = $(this).attr('name');
         if (input) {
            if (name == 'state') {
               var city = $('#city').val();
               var state = $('#state').val();
               var zip = $('#zip').val();
               if (city !== '' && state !== '' && zip !== '') {
                  $(this).parent().parent().parent().parent().find('.Req_S').hide();
               } else {
                  //$(this).parent().parent().parent().parent().find('.Req_S').show();
               }
            } else if (name == 'telephone_type1') {
               var telephone1 = $('#telephone1').val();
               var telephone_type1 = $('#telephone_type1').val();
               // alert(telephone_type1);
               if (telephone_type1 == 'Office') {
                  if (telephone1 !== '' && telephone_type1 !== '') {
                     $(this).parent().parent().parent().parent().find('.Req_S').hide();
                  } else {
                     //$(this).parent().parent().parent().parent().find('.Req_S').show();
                  }
               } else {
                  if (telephone1 !== '' && telephone_type1 !== '') {
                     $(this).parent().parent().parent().parent().find('.Req_S').hide();
                  } else {
                     //$(this).parent().parent().parent().parent().find('.Req_S').show();
                  }
               }
            } else {
               $(this).parent().parent().find('.Req_S').hide();
            }
         } else {
            if (name == 'state' || name == 'telephone_type1') {
               $(this).parent().parent().parent().parent().find('.Req_S').show();
            } else {
               //$(this).parent().parent().find('.Req_S').show();
            }
         }
      });

      //    $(".telephone1").keyup(function(){
      //        var text = $("#telephone1").val();
      //        if(!$.isNumeric(text)){
      //            $('.telError').text('Please enter numbers only.').show();  
      //            $(':button[type="submit"]').prop('disabled', true);
      //         }else{
      //            $('.telError').text('').hide();  
      //            $(':button[type="submit"]').prop('disabled', false);
      //        }
      //    });
      $(".phone").mask("(999) 999-9999");

      $("#telephone1").mask("(999) 999-9999");
      $("#telephone2").mask("(999) 999-9999");

      $("#fax").mask("(999) 999-9999");
      $("#zip").mask("99999");
      $(document).on('change', '.countryId', function() {
         var id = $(this).val();
         if (id == 'USA') {
            $(".phone").mask("(999) 999-9999");

            $("#telephone1").mask("(999) 999-9999");
            $("#telephone2").mask("(999) 999-9999");

            $("#fax").mask("(999) 999-9999");
            $("#zip").mask("99999");

         } else if (id == 'IND') {
            $("#telephone1").mask("99999 99999");
            $("#telephone2").mask("99999 99999");

            $("#fax").mask("99999 99999");
            $("#zip").mask("999999");
         }
      });
   });


   $('#countries_states1').on('change', function() {
      var countcode = $('#countries_states1').find(":selected").text();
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
            $('#stateId').show();
            $('#stateId').html(response.result);
         }
      });
   });

   function checkemail1() {
      var email = document.getElementById("email").value;
      //alert(client_id);
      if (email) {
         $.ajax({
            type: 'get',
            url: '{!!URL::to(' / getemail ')!!}',
            data: {
               email: email,
            },
            success: function(response) {
               $('#email_status1').html(response);
               if (response == "OK") {
                  return true;
               } else {
                  return false;
               }
            }
         });
      } else {
         $('#email_status1').html("");
         return false;
      }
   }

   function checkall1() {
      var emailhtml = document.getElementById("email_status1").innerHTML;

      if ((emailhtml) == "OK") {
         return true;
      } else {
         return false;
      }
   }
</script>
<script>
   $('#employee_id').mask('DMI-EE-9999');
   //   $("#telephone1").mask("(999) 999-9999");
   //   $("#telephone2").mask("(999) 999-9999");
   //   $(".ext").mask("99999");
   //   $("#zip").mask("99999");
   //   $("#ext1").mask("99999");
   //   $("#ext2").mask("99999");
   //   $("#mobile_no").mask("(999) 999-9999");
   //   $(".usapfax").mask("(999) 999-9999");
</script>
<script>
   var dat2 = $('#ext1').val();
   $('#telephone_type1').on('change', function() {
      if (this.value == 'Office') {
         document.getElementById('ext1').removeAttribute('readonly');
         $('#ext1').val();
      } else {
         document.getElementById('ext1').readOnly = true;
         $('#ext1').val('');
      }
   })
</script>
<script>
   var dat2 = $('#ext2').val();
   $('#telephone_type2').on('change', function() {
      if (this.value == 'Office') {
         document.getElementById('ext2').removeAttribute('readonly');
         $('#ext2').val();
      } else {
         document.getElementById('ext2').readOnly = true;
         $('#ext2').val('');
      }
   })
</script>
<script>
   /* function show1() {
      document.getElementById('div1').style.display = 'none';
      document.getElementById('div2').style.display = 'block';
      $('#employee_id').mask('DMI-US-9999');
      $('#employee_id').attr('placeholder', 'DMI-US-0000');
      $('#employee_id').val('DMI-US-{{$next_user_suggestion}}');
   }

   function show2() {
      document.getElementById('div1').style.display = 'block';
      document.getElementById('div2').style.display = 'none';
      $('#employee_id').mask('DMI-EE-9999');
      $('#employee_id').attr('placeholder', 'DMI-EE-0000');
      $('#employee_id').val('DMI-EE-{{$next_emp_suggestion}}');
   } */
   function toggleUserType() {
     var type = document.getElementById('userType').value;
     if (type == 'User') {

      document.getElementById('div1').style.display = 'none';
      document.getElementById('div2').style.display = 'block';
      $('#employee_id').mask('DMI-US-9999');
      $('#employee_id').attr('placeholder', 'DMI-US-0000');
      $('#employee_id').val('DMI-US-{{$next_user_suggestion}}');

     } else if(type == 'Employee') {
        
      document.getElementById('div1').style.display = 'block';
      document.getElementById('div2').style.display = 'none';
      $('#employee_id').mask('DMI-EE-9999');
      $('#employee_id').attr('placeholder', 'DMI-EE-0000');
      $('#employee_id').val('DMI-EE-{{$next_emp_suggestion}}');
     }
   }

   $("input[name='telephone1']").keyup(function() {
      $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));
   });

   var fname = $('#fname').val();
   var lname = $('#lname').val();
   if (fname !== '' && lname !== '') {
      $(this).parent().parent().parent().parent().find('.Req_S').hide();
   } else {
      $(this).parent().parent().parent().parent().find('.Req_S').show();
   }
</script>
@endsection()