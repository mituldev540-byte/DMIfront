@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')
@php

use Illuminate\Support\Facades\Auth;

@endphp
<style>
   
   .bregular {

      background-color: #fef99b;

   }

   .burgent {

      background-color: #fd9800;

   }

   .bvurgent {

      background-color: #f55d1e;

   }

   .Req_S {

      color: red;

   }

   @media (max-width:991px) {
      .form-group .col-md-1 {
         padding-left: 15px !important;
         margin-top: 5px;
      }

      #register_form .form-group {
         margin-right: 0px;
         margin-left: 0px;
      }
   }
@media (max-width:767px) {
   .mtb-5{
      margin-top:5px;
      margin-bottom:5px;
   }
}
   @media (max-width: 550px) {
      .col-xs-4 {
         width: 100%;
         margin-bottom: 5px;
      }
      .mtb-5{
      margin-top:0px;
   }
   }
</style>



<section class="content-header">
   <div class="row">
      <div class="pull-left" style="margin-left:15px;">
            <a href="{{url('Ganesh-Admin/admintask')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;">Add Task</h3>
      </div>
   </div>
</section>



<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.13.1/jquery.validate.js"></script>

<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.13.1/additional-methods.js"></script>

<!-- MAIN -->

<div class="content">



   <div class="panel">

      <div class="panel-body" style="padding:0;">

         <div class="">





            <div class="row">

               <div class="card-body col-md-12">

                  <form method="post" action="{{route('admintask.store')}}" id="register_form" class="form-horizontal" enctype="multipart/form-data">

                     {{csrf_field()}}

                     <div class="form-group">

                        <label class="control-label col-md-3">Date / Day / Time:</label>

                        <div class="col-lg-6 col-md-8">

                           <div class="row">

                              <div class="col-md-4 col-xs-4">

                                 <input type="text" name="date" id="date" class="form-control" value="{{date('m/d/Y')}}" readonly placeholder="Date">

                              </div>



                              <div class="col-md-4 col-xs-4 mtb-5">

                                 <input type="text" name="day" id="day" class="form-control" placeholder="Day" readonly value="{{date('l')}}">

                              </div>

                              <input type="hidden" name="state" readonly id="state" value="employee" class="form-control">

                              <div class="col-md-4 col-xs-4">

                                 <input type="text" name="time" id="time" class="form-control" readonly value="{{date("g:i a")}}" placeholder="Time">

                              </div>

                           </div>

                        </div>

                     </div>



                     <div class="form-group{{ $errors->has('employee') ? ' has-error' : '' }}">

                        <label class="control-label col-md-3">Employee:</label>

                        <div class="col-lg-6 col-md-8">

                           <div class="">

                              <div class="">

                                 <select name="employee" id="employee" class="form-control fsc-input select2">

                                    <option value="">Select Employee</option>

                                    @foreach($emp1 as $em)

                                    <option value='{{$em->id}}'>{{$em->fname.' '.$em->mname.' '.$em->lname}}</option>

                                    @endforeach

                                 </select>

                              </div>

                              
                           </div>
                           
                           @if ($errors->has('employee'))
                           
                           <span class="help-block">
                              
                              <strong>{{ $errors->first('employee') }}</strong>
                              
                           </span>
                           
                           @endif
                        </div>
                        <div class="col-lg-1 purchase_estimate_date-asteriskemployee error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                     </div>

                     <div class="form-group{{ $errors->has('whone') ? ' has-error' : '' }}">

                     <label class="control-label col-md-3">For Whom :</label>

                     <div class="col-lg-6 col-md-8">

                        <div class="">

                           <div class="">

                              <select name="whone" id="whone" class="form-control fsc-input select2">

                                 <option value="">Select</option>

                                 <option value='Insurance Company'>Insurance Company</option>

                                 <option value='Agent / Agency'>Agent / Agency</option>

                                 <option value='Member'>Member</option>

                                 <option value='Other'>Other</option>

                              </select>

                           </div>

                        </div>

                     </div>

                     </div>

                     <div class="form-group{{ $errors->has('insurance_company') ? ' has-error' : '' }}" style="display:none;"  id="insurance_companys">
                       <label class="control-label col-md-3">Insurance Company :</label>
                       <div class="col-lg-6 col-md-8">

                        <div class="">

                           <div class="">
                             <select name="insurance_company" id="insurance_company" class="form-control fsc-input select2">
                                <option value="">Select</option>
                                @foreach($insurancecompany as $cust)

                              <option value='{{$cust->id}}'>{{$cust->company_name}} ({{$cust->insuranceid}})</option>

                              @endforeach
                             </select>
                          </div>
                          </div>
                       </div>
                     </div>

                     <div class="form-group{{ $errors->has('agent_agency') ? ' has-error' : '' }}" style="display:none;"  id="agent_agencys">
                       <label class="control-label col-md-3">Agent / Agency :</label>
                       <div class="col-lg-6 col-md-8">

                        <div class="">

                           <div class="">
                             <select name="agent_agency" id="agent_agency" class="form-control fsc-input select2">
                                <option value="">Select</option>
                                @foreach($agent as $cust)

                              <option value='{{$cust->id}}'>{{$cust->fname}} {{$cust->lname}} ({{$cust->agent_id}})</option>

                              @endforeach
                             </select>
                          </div>
                           </div>
                       </div>
                     </div>

                     <div class="form-group{{ $errors->has('member') ? ' has-error' : '' }}" style="display:none;"  id="members">
                       <label class="control-label col-md-3">Member :</label>
                       <div class="col-lg-6 col-md-8">

                        <div class="">

                           <div class="">
                             <select name="member" id="member" class="form-control fsc-input select2">
                                <option value="">Select</option>
                                @foreach($member as $cust)

                              <option value='{{$cust->id}}'>{{$cust->fname}} {{$cust->lname}} ({{$cust->filename}})</option>

                              @endforeach
                             </select>
                          </div>
                         </div>
                       </div>
                     </div>

                     <div class="form-group{{ $errors->has('other') ? ' has-error' : '' }}" style="display:none;"  id="client1">
                       <label class="control-label col-md-3">Other :</label>
                       <div class="col-lg-6 col-md-8">

                        <div class="">

                           <div class="">
                              <input type="text" name="othername" id="othername" class="form-control">
                          </div>
                       </div>
                       </div>
                     </div>

                     <div class="form-group{{ $errors->has('title') ? ' has-error' : '' }}">
                        <label class="control-label col-md-3">Subject:</label>
                        <div class="col-lg-6 col-md-8">
                           <div class="">
                              <div class="">
                                 <input type="text" name="title" id="title" placeholder="Subject" class="form-control fsc-input">
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-1 purchase_estimate_date-asterisktitle error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                     </div>

                     <div class="form-group">

                        <label class="control-label col-md-3">Priority:</label>

                        <div class="col-lg-6 col-md-8">

                           <div class="">

                              <div class="">

                                 <select name="priority" id="priority" class="form-control fsc-input bregular">

                                    <option value='Regular' class="bregular">Regular</option>

                                    <option value='Urgent' class="burgent">Urgent</option>

                                    <option value='Very Urgent' class="bvurgent">Very Urgent</option>



                                 </select>

                              </div>

                              <!-- <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div> -->

                           </div>



                        </div>



                     </div>



                     <div class="form-group">

                        <label class="control-label col-md-3">Due Date :</label>

                        <div class="col-lg-6 col-md-8">

                           <div class="">

                              <div class="">

                                 <input type="text" name="duedate" id="duedate" class="form-control fsc-input date_Picker opendate2">

                              </div>                              
                           </div>                           
                        </div>
                        <div class="col-lg-1 purchase_estimate_date-asteriskduedate error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                     </div>

                     <div class="form-group{{ $errors->has('description') ? ' has-error' : '' }}">

                        <label class="control-label col-md-3">Description :</label>

                        <div class="col-lg-6 col-md-8">

                           <div class="">

                              <textarea id="editor1" name="description" rows="10" cols="80"></textarea>

                           </div>

                           @if ($errors->has('description'))

                           <span class="help-block">

                              <strong>{{ $errors->first('description') }}</strong>

                           </span>

                           @endif

                        </div>

                     </div>



                     <!-- <div class="form-group{{ $errors->has('work_status') ? ' has-error' : '' }}">

                        <label class="control-label col-md-3">Status:</label>

                        <div class="col-lg-6 col-md-9">

                           <div class="">

                              <div class="">

                                 <select name="work_status" id="work_status" class="form-control fsc-input">

                                    <option value="Work Allocated">Work Allocated</option>

                                    <option value="Work Started">Work Started</option>

                                    <option value="Work Hold">Work Hold</option>

                                    <option value="Work Under Process">Work Under Process</option>

                                    <option value="Work Done">Work Done</option>

                                 </select>

                              </div>


                           </div>

                           @if ($errors->has('work_status'))

                           <span class="help-block">

                              <strong>{{ $errors->first('work_status') }}</strong>

                           </span>

                           @endif

                        </div>
                     </div> -->


                     <div class="form-group">

                        <label class="control-label col-md-3">Estimate Time :</label>

                        <div class="col-lg-2 col-md-8">
                           <input name="etime"  id="etime" class="form-control fsc-input">HH:MM
                        </div>

                     </div>



                     <div class="form-group">

                        <div class="col-xs-12">
                           <div class="btn-box">
                              <ul style="margin-bottom: 0;">
                                 <li><input class="btn_new_save" type="submit" name="submit" value="Send"></li>
                                 <li><a class="btn_new_cancel" href="{{url('Ganesh-Admin/admintask')}}">Cancel</a> </li>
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
   $(document).ready(function()

      {

         $('.select2').select2();

         $('#priority').on('change', function() {

            var priority = $(this).val();

            if (priority == 'Important')

            {

               $(this).addClass('bregular');

               $(this).removeClass('burgent');

               $(this).removeClass('bvurgent');

            } else if (priority == 'Urgent')

            {

               $(this).removeClass('bregular');

               $(this).addClass('burgent');

               $(this).removeClass('bvurgent');

            } else

            {

               $(this).removeClass('bregular');

               $(this).removeClass('burgent');

               $(this).addClass('bvurgent');

            }

         });

         $("#register_form").validate(

            {

               rules: {

                  employee: {

                     required: true,



                  },

                  // 	whone: {

                  // 			required: true,



                  // 				},

                  // 	othername: {

                  // 			required: true,



                  // 				},

                  title: {

                     required: true,



                  },

                  priority: {

                     required: true,



                  },

                  duedate: {

                     required: true,



                  },



               },



               messages: {

                  employee: {

                     required: "Please select an employee",

                     //minlength: "Please enter a atleast at 3 characters!"

                  },

                  // 	whone: {

                  // 			required: "Please select a whom",

                  // 			//minlength: "Please enter a atleast at 5 characters!"

                  // 				},

                  // 	othername: {

                  // 			required: "Please enter a contact number ",

                  // 			//minlength: "Please enter a atleast at 10 numbers!"

                  // 				},

                  title: {

                     required: "Please enter a subject",

                     // minlength: "Please enter a atleast at 5 characters!"

                  },

                  priority: {

                     required: "Please select a priority",

                     //minlength: "Please enter a atleast at 5 characters!"

                  },

                  duedate: {

                     required: "Please select a due date",

                     //minlength: "Please enter a atleast at 10 numbers!"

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

      });
</script>

<script>
   $(document).ready(function() {
  var dateInput = $('input[name="duedate"]'); 
  var container = $('.bootstrap-iso form').length > 0 ? $('.bootstrap-iso form').parent() : 'body';
  dateInput.datepicker({
    format: 'mm/dd/yyyy',
    container: container,
    todayHighlight: true,
    autoclose: true,
    startDate: truncateDate(new Date())
  });

  $('#duedate').datepicker('setStartDate', truncateDate(new Date())); 
});

function truncateDate(date) {
  return new Date(date.getFullYear(), date.getMonth(), date.getDate());
}

</script>

<script>
   $(function() {

      $('input').on('keyup', function() {

         var input = $(this).val();

         var name = $(this).attr('name');



         if (input)

         {

            $(this).parent().parent().find('.Req_S').hide();

         } else

         {

            $(this).parent().parent().find('.Req_S').show();

         }

      });

      $('input').on('change', function() {

         var input = $(this).val();

         var name = $(this).attr('name');



         if (input)

         {

            $(this).parent().parent().find('.Req_S').hide();

         } else

         {

            $(this).parent().parent().find('.Req_S').show();

         }

      });

      $('textarea').on('keyup', function() {

         var input = $(this).val();

         if (input)

         {

            $(this).parent().parent().find('.Req_S').hide();

         } else

         {

            $(this).parent().parent().find('.Req_S').show();

         }

      });

      $('select').on('change', function() {

         var input = $(this).val();

         var name = $(this).attr('name');

         if (input)

         {

            $(this).parent().parent().find('.Req_S').hide();

         } else

         {

            $(this).parent().parent().find('.Req_S').show();

         }

      });
       });
   </script>
   

<script>
   $(document).ready(function()

      {

         var tvalue = $('#whone').val();

         //alert(tvalue);

         if (tvalue == 'Insurance Company')

         {

            $('#insurance_companys').show();
            $('#agent_agencys').hide();
            $('#members').hide();
            $('#client1').hide();

         } else if (tvalue == 'Agent / Agency')

         {

            $('#insurance_companys').hide();
            $('#members').hide();
            $('#client1').hide();
            $('#agent_agencys').show();

         }
         
         else if (tvalue == 'Member')

         {

            $('#insurance_companys').hide();
            $('#agent_agencys').hide();
            $('#client1').hide();
            $('#members').show();

         }
         
         else if (tvalue == 'Other')

         {

            $('#insurance_companys').hide();
            $('#agent_agencys').hide();
            $('#members').hide();
            $('#client1').show();

         }else

         {

            $('#insurance_companys').hide();
            $('#agent_agencys').hide();
            $('#members').hide();
            $('#client1').hide();

         }



         $('#whone').on('change', function() {

            if (this.value == 'Insurance Company')

         {

            $('#insurance_companys').show();
            $('#agent_agencys').hide();
            $('#members').hide();
            $('#client1').hide();

         } else if (this.value == 'Agent / Agency')

         {

            $('#insurance_companys').hide();
            $('#members').hide();
            $('#client1').hide();
            $('#agent_agencys').show();

         }

         else if (this.value == 'Member')

         {

            $('#insurance_companys').hide();
            $('#agent_agencys').hide();
            $('#client1').hide();
            $('#members').show();

         }

         else if (this.value == 'Other')

         {

            $('#insurance_companys').hide();
            $('#agent_agencys').hide();
            $('#members').hide();
            $('#client1').show();

         }else

         {

            $('#insurance_companys').hide();
            $('#agent_agencys').hide();
            $('#members').hide();
            $('#client1').hide();

         }

         });

      });
</script>

<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6/css/select2.min.css" rel="stylesheet" />

<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6/js/select2.min.js"></script>

<script>
   $("#client").select2();

   $('#employee').change(function(e) {
      $('.purchase_estimate_date-asteriskemployee').hide();
   });
   $('#duedate').change(function(e) {
      $('.purchase_estimate_date-asteriskduedate').hide();
   });
   $('#title').keyup(function(e) {
      $('.purchase_estimate_date-asterisktitle').hide();
   });
</script>
<script>
   $(document).ready(function() {
    // Get the formation date from PHP
    var formationDate = "{{date('m/d/Y',strtotime(Auth::user()->date_of_formation))}}";
    
    // Listen for changes in the input field (assuming the calendar updates the input)
    $(".opendate2").on('change', function() {
        // Get the selected date
        var selectedDate = $(this).val();
       
        
      // Convert selectedDate and formationDate to Date objects
      var selectedDateObject = new Date(selectedDate);
      var formationDateObject = new Date(formationDate);

      // Compare the selected date with the formation date
      if (selectedDateObject.getTime() < formationDateObject.getTime()) {
         // Clear the input value
         $(this).val('');
         
         // Display an alert message
         alert("Cannot add before this date: {{date('m/d/Y',strtotime(Auth::user()->date_of_formation))}}");
      }
    });
});

//Add 
    document.getElementById('duedate').addEventListener('input', function (e) {
            var input = e.target.value.replace(/\D/g, ''); 
            var formattedDate = '';
            
            if (input.length > 8) {
                input = input.slice(0, 8); 
            }
            
            if (input.length <= 2) {
                formattedDate = input;
            } else if (input.length <= 4) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2);
            } else if (input.length <= 8) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2, 4) + '/' + input.slice(4);
            }

            e.target.value = formattedDate;
        });
       </script> 

<script>
   $('.select2-class').select2();

    $('#etime').on('input', function () {
        var time = $(this).val().replace(/[^0-9]/g, ''); // Remove non-numeric characters

        if (time.length >= 3) {
            var rawHours = time.slice(0, -2); // Extract first part (hours)
            var rawMinutes = time.slice(-2); // Extract last two digits (minutes)

            var hours = parseInt(rawHours) || 0;
            var minutes = parseInt(rawMinutes) || 0;

            // Convert overflow minutes into hours
            if (minutes >= 60) {
                hours += Math.floor(minutes / 60); // Add extra hours
                minutes = minutes % 60; // Keep remaining minutes
            }

            // Ensure valid ranges
            if (hours > 23) hours = 23; // Max 23 hours
            if (minutes > 59) minutes = 59; // Max 59 minutes

            // Format and set value
            $(this).val(hours.toString().padStart(2, '0') + ':' + minutes.toString().padStart(2, '0'));
        }
    });


</script>

<style>
   .select2 {
      width: 100% !important;
   }

   .select2-container .select2-selection--single {



      border: 2px solid #00468F;

   }

   .select2-container .select2-selection--single {
      height: 36px;
   }

</style
   
   @endsection()