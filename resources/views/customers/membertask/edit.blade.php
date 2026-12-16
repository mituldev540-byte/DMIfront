@extends('customers.layouts.app')

@section('main-content')

<style>

   .bregular {

      background-color:#fef99b;

   }

   .burgent {

      background-color:#fd9800;

   }

   .bvurgent {

      background-color:#f55d1e;

   }

   .error {

      color:red;

   }.Req_S {

    color: red;

    display:none;

}

   </style>



<script type="text/javascript" src="//code.jquery.com/jquery-1.11.3.js"></script>

<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.13.1/jquery.validate.js"></script>

<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.13.1/additional-methods.js"></script>

<!-- MAIN -->
<div class="main">
     
      <section class="content-header">
        <div class="row" bis_skin_checked="1">
            <div class="col-md-6 text-left" bis_skin_checked="1">
                    <a href="{{url('/customers/membertask')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
                </div>
            <div class="col-md-6 text-right" bis_skin_checked="1">
                <h3 style="margin:0;">Edit Task</h3>
            </div>
        </div>
    </section>
    <div class="content">

       <div class="panel">

      <div class="panel-body" style="padding:0;">

          <div class="panel-body-form">

              <div class="">

            </div>

               <form method="post" action="{{route('membertask.update',$task->id)}}" id="register_form" class="form-horizontal"  enctype="multipart/form-data">

                  {{csrf_field()}} {{method_field('PATCH')}}

                   <div class="form-group">

                   <label class="control-label col-md-3">Date / Day / Time:</label>

                     <div class="col-md-8">

                         <div class="row">

                           <div class="col-md-3">

                              <div class="">

                                 <input type="text" name="date" id="date" class="form-control" value="{{date('m/d/Y',strtotime($task->created_at))}}" readonly placeholder="Date">

                              </div>

                           </div>

                     <div class="col-md-3">

                        <div class="row">

                           <input type="text" name="day" id="day" class="form-control" placeholder="Day" readonly value="{{date('l',strtotime($task->created_at))}}">

                        </div>

                     </div>

                     <input type="hidden" name="state" readonly id="state" value="employee"  class="form-control">

                     <div class="col-md-3" >

                        <div class="">

                           <input type="text" name="time" id="time" class="form-control" readonly value="{{date('g:i a',strtotime($task->created_at))}}" placeholder="Time">

                        </div>

                     </div>

                     </div></div>

                  </div>

                  

                    <div class="form-group{{ $errors->has('employee') ? ' has-error' : '' }}">

                     <label class="control-label col-md-3">Employee  :</label>

                     <div class="col-md-6">

                        <div class="">

                           <select name="employee" id="employee" class="form-control fsc-input select2">

                              <option value="">Select Employee</option>
                              
                              @foreach($emp1 as $em)

                               <option value='{{$em->id}}' @if($task->employeeid==$em->id) selected @endif>{{$em->fname.' '.$em->mname.' '.$em->lname}}</option>

                              @endforeach

                           </select>

                        </div>

                        @if ($errors->has('employee'))

                        <span class="help-block">

                        <strong>{{ $errors->first('employee') }}</strong>

                        </span>

                        @endif	

                     </div>

                  </div>

                  
                  <div class="form-group{{ $errors->has('whone') ? ' has-error' : '' }}">
                    <label class="control-label col-md-3">For Whom :</label>
                    <div class="col-lg-6 col-md-9">

                     <div class="">
                        <div class="">
                          <select name="whone" id="whone" class="form-control fsc-input select2">
                             <option value="">Select</option>
                             <option value='Insurance Company' @if($task->whone=='Insurance Company') selected @endif>Insurance Company</option>
                             <option value='Agent / Agency' @if($task->whone=='Agent / Agency') selected @endif>Agent / Agency</option>
                             <option value='Member' @if($task->whone=='Member') selected @endif>Member</option>
                             <option value='Other' @if($task->whone=='Other') selected @endif>Other</option>
                          </select>
                       </div>
                    </div>
                    </div>
                  </div>
                  
                     <div class="form-group{{ $errors->has('insurance_company') ? ' has-error' : '' }}" style="display:none;"  id="insurance_companys">
                       <label class="control-label col-md-3">Insurance Company :</label>
                       <div class="col-lg-6 col-md-9">

                        <div class="">
                           <div class="">
                             <select name="insurance_company" id="insurance_company" class="form-control fsc-input select2">
                                <option value="">Select</option>
                                @foreach($insurancecompany as $cust)

                              <option value='{{$cust->id}}' @if ($task->insurance_company == $cust->id) selected @endif> {{$cust->company_name}} ({{$cust->insuranceid}})</option>
                                      

                              @endforeach
                             </select>
                          </div>
                        </div>
                       </div>
                     </div>

                     <div class="form-group{{ $errors->has('agent_agency') ? ' has-error' : '' }}" style="display:none;"  id="agent_agencys">
                       <label class="control-label col-md-3">Agent / Agency :</label>
                       <div class="col-lg-6 col-md-9">

                           <div class="">
                              <div class="">
                             <select name="agent_agency" id="agent_agency" class="form-control fsc-input select2">
                                <option value="">Select</option>
                                 @foreach($agent as $cust)
                                 <option value='{{$cust->id}}' @if($task->insurance_company == $cust->id) selected @endif> {{$cust->company_name}} ({{$cust->agent_id}})</option>
                                 @endforeach
                             </select>
                          </div>
                           </div>
                       </div>
                     </div>

                     <div class="form-group{{ $errors->has('member') ? ' has-error' : '' }}" style="display:none;"  id="members">
                       <label class="control-label col-md-3">Member :</label>
                       <div class="col-lg-6 col-md-9">
                        <div class="">
                           <div class="">
                             <select name="member" id="member" class="form-control fsc-input select2">
                                <option value="">Select</option>
                                @foreach($member as $cust)

                              <option value='{{$cust->id}}' @if($task->insurance_company == $cust->id) selected @endif>{{$cust->fname}} {{$cust->lname}} ({{$cust->filename}})</option>

                              @endforeach
                             </select>
                          </div>
                           </div>
                       </div>
                     </div>

                  

                   <div class="form-group{{ $errors->has('other') ? ' has-error' : '' }}" style="display:none;"  id="client1">

                     <label class="control-label col-md-3">Other :</label>

                     <div class="col-lg-6 col-md-9">

                     <div class="">
                        <div class="">

                            <input type="text" name="othername" id="othername" class="form-control" value="{{$task->insurance_company}}">

                        </div>

                        	

                     </div>

                  </div>
                     </div>

                  <div class="form-group{{ $errors->has('title') ? ' has-error' : '' }}">

                     <label class="control-label col-md-3">Subject :</label>

                     <div class="col-md-6">

                        <div class="">

                           <input type="text" value="{{$task->title}}" name="title" id="title" class="form-control fsc-input">

                            <input type="hidden" value="{{$task->admin_id}}" name="admin_id" id="admin_id" class="form-control fsc-input">

                        </div>

                     </div>

                  </div>

                   <div class="form-group">

                     <label class="control-label col-md-3">Priority :</label>

                     <div class="col-md-6">

                        <div class="">

                           <?php

                           $class= 'bregular';

                           ?>

                           @if($task->priority == 'Urgent')

                           <?php

                           $class= 'burgent';

                           ?>

                           @endif

                           @if($task->priority == 'Very Urgent')

                           <?php

                           $class= 'bvurgent';

                           ?>

                           @endif



                           <select name="priority" id="priority" class="form-control fsc-input {{$class}}">

                              <option value='Regular' class="bregular" @if($task->priority=='Regular') selected @endif>Regular</option>

                             <option value='Urgent' class="burgent" @if($task->priority=='Urgent') selected @endif>Urgent</option>

                             <option value='Very Urgent' class="bvurgent" @if($task->priority=='Very Urgent') selected @endif>Very Urgent</option>

                             

                           </select>

                        </div>

                        

                     </div>

                  </div>

                  

                  <div class="form-group">

                     <label class="control-label col-md-3">Due Date :</label>

                     <div class="col-md-6">

                        <div class="">

                           <input type="text" name="duedate" id="duedate" value="{{$task->duedate}}" class="form-control fsc-input" readonly>

                        </div>

                     

                     </div>

                  </div>

                  <div class="form-group{{ $errors->has('description') ? ' has-error' : '' }}">

                     <label class="control-label col-md-3">Description :</label>

                     <div class="col-md-6">

                        <div class="">

                           <textarea id="editor1" name="description" rows="10" cols="80">{!! str_replace(['<p>', '</p>'], '', $task->content) !!}</textarea>

                        </div>
                        <script>
                           CKEDITOR.replace('editor1');
                        </script>

                        @if ($errors->has('description'))

                        <span class="help-block">

                        <strong>{{ $errors->first('description') }}</strong>

                        </span>

                        @endif	

                     </div>

                  </div>



                  <div class="form-group{{ $errors->has('work_status') ? ' has-error' : '' }}">

                     <label class="control-label col-md-3">Status:</label>

                     <div class="col-md-6">

                        <div class="">

                           <select name="work_status" id="work_status" class="form-control fsc-input">

                              <option value="Work Allocated" @if($task->work_status == 'Work Allocated') selected @endif>Work Allocated</option>

                              <option value="Work Started" @if($task->work_status == 'Work Started') selected @endif>Work Started</option>

                              <option value="Work Hold" @if($task->work_status == 'Work Hold') selected @endif>Work Hold</option>

                              <option value="Work Under Process" @if($task->work_status == 'Work Under Process') selected @endif>Work Under Process</option>

                              <option value="Work Done" @if($task->work_status == 'Work Done') selected @endif>Work Done</option>

                           </select>

                        </div>

                        @if ($errors->has('work_status'))

                        <span class="help-block">

                        <strong>{{ $errors->first('work_status') }}</strong>

                        </span>

                        @endif	

                     </div>

                     <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                  </div>
                  <div class="form-group">
                     
                     <label class="control-label col-md-3">Estimate Time :</label>

                     <div class="col-lg-1 col-md-8">
                        <input  name="etime"  class="form-control fsc-input" id="etime" value="{{$task->etime}}">HH:MM
                     </div>

                  </div>
                    

                   <div class="form-group">

                     <label class="control-label col-md-3"></label>

                     <div class="col-md-8">

                        <div class="row">

                           <div class="card-footer">

                      <div class="col-md-2" style="margin-left: 27% !important;">

									<input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important">

									</div>

									<div class="col-md-2 row" style="margin-left: -5% !important;">

									<a class="btn_new_cancel" href="{{url('customers/membertask')}}" style="padding: 5px 12px !important;line-height: 28px;">Cancel</a> 

									</div>

                  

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

<script>

    

$(document).ready(function()

{

   $('.select2').select2();

   $('#priority').on('change',function() {

         var priority = $(this).val();

         if(priority == 'Important')

         {

            $(this).addClass('bregular');

            $(this).removeClass('burgent');

            $(this).removeClass('bvurgent');

         }

         else if(priority == 'Urgent')

         {

            $(this).removeClass('bregular');

            $(this).addClass('burgent');

            $(this).removeClass('bvurgent');

         }

         else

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

					// whone: {

					// 		required: true,

						

					// 			},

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

						

								}		

							

				},



				messages:{

					employee: {

							required: "Please select an employee",

							//minlength: "Please enter a atleast at 3 characters!"

								},

					// whone: {

					// 		required: "Please select a whom",

					// 		//minlength: "Please enter a atleast at 5 characters!"

					// 			},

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

								}

			},

         errorPlacement: function (error, element) {

    		if(element.hasClass('select2') && element.next('.select2-container').length) {

        	error.insertAfter(element.next('.select2-container'));

        } else if (element.parent('.input-group').length) {

            error.insertAfter(element.parent());

        }

        else if (element.prop('type') === 'radio' && element.parent('.radio-inline').length) {

            error.insertAfter(element.parent().parent());

        }

        else if (element.prop('type') === 'checkbox' || element.prop('type') === 'radio') {

            error.appendTo(element.parent().parent());

        }

        else {

            error.insertAfter(element);

        }

        $(element).parent().parent().find('.Req_S').show();

    }

		});		

});	





</script>



<script>

   $(document).ready(function() {

      $('input').on('keyup',function() {

      var input = $(this).val();

      var name = $(this).attr('name');

      

      if(input)

      {

         $(this).parent().parent().find('.Req_S').hide();

      }

      else

      {

         $(this).parent().parent().find('.Req_S').show();

      }

   });

   $('input').on('change',function() {

      var input = $(this).val();

      var name = $(this).attr('name');

      

      if(input)

      {

         $(this).parent().parent().find('.Req_S').hide();

      }

      else

      {

         $(this).parent().parent().find('.Req_S').show();

      }

   });

   $('textarea').on('keyup',function() {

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

      var name = $(this).attr('name');

      if(input)

      {

         $(this).parent().parent().find('.Req_S').hide();

      }

      else

      {

         $(this).parent().parent().find('.Req_S').show();

      }

   });

  var dateInput = $('input[name="duedate"]'); 

  var container = $('.bootstrap-iso form').length > 0 ? $('.bootstrap-iso form').parent() : 'body';

  dateInput.datepicker({

    format: 'M-dd-yyyy',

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

$(document).ready(function()

{

    var tvalue=$('#whone').val();

    //alert(tvalue);

    if(tvalue=='Client')

      {

          $('#clients').show();

          $('#client1').hide();

      }

      else if(tvalue=='Other')

      {

          $('#clients').hide();

          $('#client1').show();

      }

      else

      {

          $('#clients').hide();

          $('#client1').hide();

      }

    

    $('#whone').on('change', function() {

  if(this.value=='Client')

  {

      $('#clients').show();

      $('#client1').hide();

  }

  else if(this.value=='Other'){

      $('#clients').hide();

      $('#client1').show();

      

  }

  else

  {

      $('#clients').hide();

      $('#client1').hide();

  }

});

    });

</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> 
<script>
$(document).ready(function() {
    function updateDropdownColor() {
        var selectedColor = $('#status').find(':selected').css('background-color');
        $('#status').css('background-color', selectedColor);
    }

    // Run the function on page load
    updateDropdownColor();

    // Run the function when dropdown changes
    $('#status').on('change', function() {
        updateDropdownColor();
    });
});

</script>
<script>
    $(document).ready(function() {
    var tvalue = $('#whone').val();

    if (tvalue == 'Insurance Company') {
        $('#insurance_companys').show();
        $('#agent_agencys').hide();
        $('#members').hide();
        $('#client1').hide();
    } else if (tvalue == 'Agent / Agency') { // Fixed typo here
        $('#insurance_companys').hide();
        $('#members').hide();
        $('#agent_agencys').show();
        $('#client1').hide();
    } else if (tvalue == 'Member') {
        $('#insurance_companys').hide();
        $('#agent_agencys').hide();
        $('#members').show();
        $('#client1').hide();
    } else if (tvalue == 'Other') {
        $('#insurance_companys').hide();
        $('#agent_agencys').hide();
        $('#members').hide();
        $('#client1').show();
    } else {
        $('#insurance_companys').hide();
        $('#agent_agencys').hide();
        $('#members').hide();
        $('#client1').hide();
    }

    // Also, listen for changes in the dropdown
    $('#whone').change(function() {
        var tvalue = $(this).val();
        
        if (tvalue == 'Insurance Company') {
            $('#insurance_companys').show();
            $('#agent_agencys').hide();
            $('#members').hide();
            $('#client1').hide();
        } else if (tvalue == 'Agent / Agency') { 
            $('#insurance_companys').hide();
            $('#members').hide();
            $('#agent_agencys').show();
            $('#client1').hide();
        } else if (tvalue == 'Member') {
            $('#insurance_companys').hide();
            $('#agent_agencys').hide();
            $('#members').show();
            $('#client1').hide();
        } else if (tvalue == 'Other') {
            $('#insurance_companys').hide();
            $('#agent_agencys').hide();
            $('#members').hide();
            $('#client1').show();
        } else {
            $('#insurance_companys').hide();
            $('#agent_agencys').hide();
            $('#members').hide();
            $('#client1').hide();
        }
    });
});


</script>


<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<script>


$(document).ready(function() {
    // Get the formation date from PHP
    var formationDate = "{{date('m/d/Y',strtotime(Auth::user()->date_of_formation))}}";
    
    // Listen for changes in the input field (assuming the calendar updates the input)
    $(".opendate").on('change', function() {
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

    .select2 {width:100% !important;}


    .select2-container .select2-selection--single, textarea {

    border: 2px solid #29abe2;

}
.select2-container .select2-selection--single{ height:36px;}

</style

@endsection()