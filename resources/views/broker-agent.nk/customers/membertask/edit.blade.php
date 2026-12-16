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
<div class="main">
			<!-- MAIN CONTENT -->
			<div class="main-content">
				<div class="container-fluid">
<section class="content-header">

      <h1>Edit Task</h1>

    </section>

<script type="text/javascript" src="//code.jquery.com/jquery-1.11.3.js"></script>

<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.13.1/jquery.validate.js"></script>

<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.13.1/additional-methods.js"></script>

<!-- MAIN -->

      <div class="content">

       <div class="row">

      <div class="card-body col-md-12">

          <div class="box box-success">

              <div class="box-header">

             

            </div>

               <form method="post" action="{{route('membertask.update',$task->id)}}" id="register_form" class="form-horizontal"  enctype="multipart/form-data">

                  {{csrf_field()}} {{method_field('PATCH')}}

                   <div class="form-group">

                   <label class="control-label col-md-3">Date / Day / Time:</label>

                     <div class="col-md-8">

                         <div class="row">

                     <div class="col-md-4">

                        <div class="">

                           <input type="text" name="date" id="date" class="form-control" value="{{date('M-d Y',strtotime($task->created_at))}}" readonly placeholder="Date">

                        </div>

                     </div>

                      

                     <div class="col-md-4">

                        <div class="row">

                           <input type="text" name="day" id="day" class="form-control" placeholder="Day" readonly value="{{date('l',strtotime($task->created_at))}}">

                        </div>

                     </div>

                     <input type="hidden" name="state" readonly id="state" value="employee"  class="form-control">

                     <div class="col-md-4" >

                        <div class="">

                           <input type="text" name="time" id="time" class="form-control" readonly value="{{date('g:i a',strtotime($task->created_at))}}" placeholder="Time">

                        </div>

                     </div>

                     </div></div>

                  </div>

                  

                    <div class="form-group{{ $errors->has('employee') ? ' has-error' : '' }}">

                     <label class="control-label col-md-3">Employee  :</label>

                     <div class="col-md-8">

                        <div class="">

                           <select name="employee" id="employee" class="form-control fsc-input">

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

                  

                  <!--   <div class="form-group{{ $errors->has('whone') ? ' has-error' : '' }}">-->

                  <!--   <label class="control-label col-md-3">For Whom :</label>-->

                  <!--   <div class="col-md-4" style="width:35.5%">-->

                  <!--      <div class="">-->

                  <!--         <select name="whone" id="whone" class="form-control fsc-input">-->

                  <!--            <option value="">Select</option>-->

                  <!--            <option value='Client' @if($task->whone=='Client') selected @endif>Client</option>-->

                  <!--            <option value='Other' @if($task->whone=='Other') selected @endif>Other</option>-->

                  <!--         </select>-->

                  <!--      </div>-->

                        	

                  <!--   </div>-->

                  <!--</div>-->

                  

                  

                  <!-- <div class="form-group{{ $errors->has('client') ? ' has-error' : '' }}" style="display:none;"  id="clients">-->

                  <!--   <label class="control-label col-md-3">Client :</label>-->

                  <!--   <div class="col-md-4" style="width:35.5%">-->

                  <!--      <div class="">-->

                  <!--         <select name="client" id="client" class="form-control fsc-input">-->

                  <!--            <option value="">Select</option>-->

                            

                  <!--         </select>-->

                  <!--      </div>-->

                        	

                  <!--   </div>-->

                  <!--</div>-->

                  

                   <div class="form-group{{ $errors->has('other') ? ' has-error' : '' }}" style="display:none;"  id="client1">

                     <label class="control-label col-md-3">Other :</label>

                     <div class="col-md-4" style="width:35.5%">

                        <div class="">

                            <input type="text" name="othername" id="othername" class="form-control" value="{{$task->othername}}">

                        </div>

                        	

                     </div>

                  </div>

                  <div class="form-group{{ $errors->has('title') ? ' has-error' : '' }}">

                     <label class="control-label col-md-3">Subject :</label>

                     <div class="col-md-8">

                        <div class="">

                           <input type="text" value="{{$task->title}}" name="title" id="title" class="form-control fsc-input">

                            <input type="hidden" value="{{$task->admin_id}}" name="admin_id" id="admin_id" class="form-control fsc-input">

                        </div>

                     </div>

                  </div>

                   <div class="form-group">

                     <label class="control-label col-md-3">Priority :</label>

                     <div class="col-md-8">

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

                     <div class="col-md-8">

                        <div class="">

                           <input type="text" name="duedate" id="duedate" value="{{$task->duedate}}" class="form-control fsc-input" readonly>

                        </div>

                     

                     </div>

                  </div>

                  <div class="form-group{{ $errors->has('description') ? ' has-error' : '' }}">

                     <label class="control-label col-md-3">Description :</label>

                     <div class="col-md-8">

                        <div class="">

                           <textarea id="editor1" name="description" rows="10" cols="80">{!!$task->content!!}</textarea>

                        </div>

                        @if ($errors->has('description'))

                        <span class="help-block">

                        <strong>{{ $errors->first('description') }}</strong>

                        </span>

                        @endif	

                     </div>

                  </div>



                  <div class="form-group{{ $errors->has('work_status') ? ' has-error' : '' }}">

                     <label class="control-label col-md-3">Status:</label>

                     <div class="col-md-8">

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

                     <label class="control-label col-md-3"></label>

                     <div class="col-md-8">

                        <div class="row">

                           <div class="card-footer">

                      <div class="col-md-2" style="margin-left: 27% !important;">

									<input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important">

									</div>

									<div class="col-md-2 row" style="margin-left: -5% !important;">

									<a class="btn_new_cancel" href="{{url('customers/membertask')}}" style="padding:0px !important; width:78px !important; height:26px !important">Cancel</a> 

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

<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6/css/select2.min.css" rel="stylesheet" />

<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6/js/select2.min.js"></script>

<script>

$("#client").select2({

})

</script>

<style>

    .select2 {width:100% !important;}

    .select2-container .select2-selection--single {

   

    border: 2px solid #00468F;

}.select2-container .select2-selection--single{ height:36px;}

</style

@endsection()