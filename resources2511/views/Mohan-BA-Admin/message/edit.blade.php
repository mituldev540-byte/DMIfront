@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')
@php

use Illuminate\Support\Facades\URL;

@endphp
<!-- MAIN -->

<style type="text/css">
.select2-container--default .select2-selection--multiple .select2-selection__choice {
    background-color: #e4e4e4;
    border-color: #aaa;
    padding: 1px 10px;
    color: black;
}
.has-error .form-control {

    border-color: #fb3b37;

}

.has-error .help-block {

   color: #fb3b37;

}

.error { 

		color:#fb3b37;

	}

.select2-container { width:100% !important;}

 .Req_S {

    color: red;

}
.select2-container--default .select2-selection--single {
	background-color: #fff;
	border: 2px solid #29abe2;
	border-radius: 0;
}
.select2-container .select2-selection--single {
	height: 32px;
}
@media (max-width:991px) {
   #message_form .form-group .col-md-1{padding-left: 15px !important;margin-top: 10px;}
   #message_form .form-group {margin-left: 0; margin-right: 0;}
}

</style>

<div class="main">

  

      <!-- Content Header (Page header) -->



    <section class="content-header">
   <div class="row">
      <div class="col-md-6 text-left">
            <a href="{{url('Ganesh-Admin/message')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;">Edit Message</h3>
      </div>
   </div>
</section>


    <!-- Main content -->

    <div class="main-content">	

      <div class="container-fluid">

         <div class="panel">

            <div class="panel-body" style="padding:0;">

               <div class="">

                  <form method="post" action="{{route('message.update',$message->id)}}" class="form-horizontal" id="message_form" name="content" enctype="multipart/form-data">

                  {{csrf_field()}} {{method_field('PATCH')}}

                  <div class="form-group">
                     <label class="control-label col-md-3">Date :</label>
                     <div class="col-lg-6 col-md-8">
                        <div class="row">
                           <div class="col-lg-4 col-md-4">
                              <div class="">
                                 <input type="text" name="date" id="date" class="form-control" readonly placeholer="Date" value="{{date('m/d/Y',strtotime($message->date))}}">
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-xs-6">
                              <div class="">
                                 <input type="text" name="day" id="day" class="form-control" readonly placeholer="Day" value="{{$message->day}}">
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-xs-6">
                              <div class="">
                                 <input type="text" name="time" id="time" class="form-control" readonly placeholer="Time" value="{{$message->time}}">
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                   <div class="form-group{{ $errors->has('type') ? ' has-error' : '' }}">
                   <label class="control-label col-md-3">Message To :</label>
                     <div class="col-lg-6 col-md-8">

                        <div class="">

                           <input type="text" @if($message->message_to == 'employee') value="DMI Employee / User" @endif class="form-control fsc-input" readonly>

                          <select name="type" id="type" class="form-control fsc-input" style="display:none;">

                              <option value="">---Select---</option>

                              <option value="employee" @if($message->message_to=='employee') selected @endif>Employee</option>

                           </select>

                        </div>

                        @if ($errors->has('type'))

                        <span class="help-block">

                        <strong>{{ $errors->first('type') }}</strong>

                        </span>

                        @endif	

                     </div>

                  </div>

                  <div id="employee_div" class="form-group{{ $errors->has('employee') ? ' has-error' : '' }}" @if($message->message_to=='employee') style="display:block;" @else style="display:none" @endif>

                     <label class="control-label col-md-3">DMI Employee / User : <span class="star-required"></span></label>

                     <div class="col-lg-6 col-md-8">

                        <div class="">

                        @foreach($employees as $emp)

                        @if($emp->id == $message->employee_id)

                        <input type="text" value="{{$emp->fname}} {{$emp->lname}}" class="form-control fsc-input" readonly>

                        @endif

                        @endforeach

                          <select name="employee" id="employee" class="form-control fsc-input" style="display:none;">

                              <option value="">Select</option>

                              @foreach($employees as $emp)

                              <option value="{{$emp->id}}" @if($emp->id == $message->employee_id) selected @endif>{{$emp->fname}} {{$emp->lname}}</option>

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

                  <div class="form-group{{ $errors->has('subject') ? ' has-error' : '' }}">

                     <label class="control-label col-md-3">Subject :</label>

                     <div class="col-lg-6 col-md-8">

                        <div class="">

                           <input type="text" value="{{$message->subject}}" id="subject" name="subject" class="form-control" placeholder="Subject">

                        </div>

                        @if ($errors->has('subject'))

                        <span class="help-block">

                        <strong>{{ $errors->first('subject') }}</strong>

                        </span>

                        @endif	

                     </div>

                  </div>

                  <div class="form-group{{ $errors->has('message') ? ' has-error' : '' }}">

                     <label class="control-label col-md-3">Message :</label>

                     <div class="col-lg-6 col-md-8">

                        <div class="">

                           <textarea id="editor1" name="message" rows="10" cols="80">{{$message->message}}</textarea>

                        </div>

                        @if ($errors->has('message'))

                        <span class="help-block">

                        <strong>{{ $errors->first('message') }}</strong>

                        </span>

                        @endif	

                     </div>

                  </div>

                  <div class="form-group{{ $errors->has('priority') ? ' has-error' : '' }}">

                   <label class="control-label col-md-3">Priority :</label>

                     <div class="col-lg-6 col-md-8">

                        <div class="">

                          <select name="priority" id="priority" class="form-control fsc-input select2">

                              <option value="">---Select---</option>

                              <option value="regular" @if($message->priority == 'regular') selected @endif>Regular</option>

                              <option value="urgent" @if($message->priority == 'urgent') selected @endif>Urgent</option>

                              <option value="very urgent" @if($message->priority == 'very urgent') selected @endif>Very Urgent</option>

                           </select>

                        </div>

                        @if ($errors->has('priority'))

                        <span class="help-block">

                        <strong>{{ $errors->first('priority') }}</strong>

                        </span>

                        @endif	

                     </div>

                  </div>

                  <div class="card-footer">

                     <div class="col-xs-12">
                        <div class="btn-box">
                           <ul>
                              <li><input class="btn_new_save" type="submit" name="submit" value="Save"></li>
                              <li><a class="btn_new_cancel" href="{{url('Ganesh-Admin/message')}}">Cancel</a> </li>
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

<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.13.1/jquery.validate.js"></script>

<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.13.1/additional-methods.js"></script>



<script>

$(document).ready(function(){

   $("#message_form").validate(

		{

				rules: {

					subject: {

                  required: true

								},

					priority: {

                  required: true

								}	

				},



				messages:{

					subject: {

                  required: "Please Enter Subject"

								},

					priority: {

                  required: "Please Select Priority"

								}

			},

         errorPlacement: function (error, element) {

            

            if(element.hasClass('select2') && element.next('.select2-container').length) {

               error.insertAfter(element.next('.select2-container'));

            }

            else {

               error.insertAfter(element);

            }

         }



		});

   $('.select2').select2();

	$(document).on('change','#type', function()

	{

		var id = $(this).val();



if(id=='Other Person')

{

    $('.client').show();

    $('.client1').show();

    document.getElementById('busname').removeAttribute('readonly');

    document.getElementById('clientname').removeAttribute('readonly');

    document.getElementById('clientfile').removeAttribute('readonly');

    document.getElementById('clientno').removeAttribute('readonly');

}



		$.get('{!!URL::to('/clientid')!!}?id='+id, function(data)

		{  

            $('#employee').empty();

          //  $('#clientname').empty();

           // $('.client').hide(); 

           // $('#clientname').append('<option value="">---Select---</option>');

           $.each(data, function(index, subcatobj)

		   {

		       

	       

//$('#employee1').val(subcatobj.firstName);

if(id=='employee')

{

    // $('.client').show();

  $('#employee').append('<option value="' + subcatobj.id + '">' + subcatobj.firstName + ' ' + subcatobj.middleName + ' ' + subcatobj.lastName + '</option>');  

 // $('#clientname').val(subcatobj.firstName + ' ' + subcatobj.middleName + ' ' + subcatobj.lastName);  

}

if(id=='Approval')

{

     //$('.client').show();

 $('#employee').append('<option value="' + subcatobj.id + '">' + subcatobj.first_name + ' ' + subcatobj.middle_name + ' ' + subcatobj.last_name + '</option>');

// $('#clientname').append('<option value="' + subcatobj.id + '">' + subcatobj.first_name + ' ' + subcatobj.middle_name + ' ' + subcatobj.last_name + '</option>');



}	

		   })



		});

			

	});

});





</script>

<script>

$(document).ready(function(){

	$(document).on('change','#employee', function()

	{

	    var selectedCountry = $("#type option:selected").val();

		var id = $(this).val(); //alert(selectedCountry);

		$.get('{!!URL::to('/clientid')!!}?id='+id+'&state=' + selectedCountry, function(data)

		{  

           $('#clientname').empty();

           $('#clientname').empty();

           $('#clientno').empty();

           $('#busname').empty();

           $('#clientfile').empty();

           $.each(data, function(index, subcatobj)

		   {

            document.getElementById('busname').readOnly =true;

            document.getElementById('clientname').readOnly =true;

            document.getElementById('clientfile').readOnly =true;

            document.getElementById('clientno').readOnly =true;	

        //   alert(subcatobj.type);

if('employee'==subcatobj.type)

{

$('.client').show();

$('.client1').show();

$('#clientname').val(subcatobj.firstName);

$('#clientno').val(subcatobj.telephoneNo1);

$('#busname').val(subcatobj.business_name);

$('#clientfile').val(subcatobj.employee_id); 

}

if('Approval'==subcatobj.status)

{

     $('.client').show();

      $('.client1').show();

$('#clientname').val(subcatobj.first_name);

$('#clientno').val(subcatobj.business_no);

$('#busname').val(subcatobj.business_name);

$('#clientfile').val(subcatobj.filename);

}	

	})

	});

	});

});

</script>

 <script type="text/javascript">

 $( "#date" ).datepicker({

    'dateFormat':'yy-mm-dd',

    onSelect: function(dateText){ alert();

        var seldate = $(this).datepicker('getDate');

        seldate = seldate.toDateString();

        seldate = seldate.split(' ');

        var weekday=new Array();

            weekday['Mon']="Monday";

            weekday['Tue']="Tuesday";

            weekday['Wed']="Wednesday";

            weekday['Thu']="Thursday";

            weekday['Fri']="Friday";

            weekday['Sat']="Saturday";

            weekday['Sun']="Sunday";

        var dayOfWeek = weekday[seldate[0]];

        $('#day').val(dayOfWeek);

    }

});



  $(document).ready(function() {

    $("#date").change(function() {

      var startdate= $("#date").val();

      var monthNames = [

        "Jan", "Feb", "Mar",

        "Apr", "May", "Jun", "Jul",

        "Aug", "Sep", "Oct",

        "Nov", "Dec"

      ];

    var weekday = ["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"];

      var durtion=$('#duration').val();

      var  date = new Date(startdate);

      var day = weekday[date.getDay()];

      var monthly=30;

      var weekly=7;

      var bimonthly=15;

      var biweekly=14;

      var monthss=monthNames[(date.getMonth())];

      var yearss=date.getFullYear();

      var yyy=yearss % 4 ;

      //if(yyy)

      //{

      //alert('true');

      //}

      //else

      //{

      //alert('false');

      //}

      if(durtion == "Weekly")

      {

        var totaldays=6;

      }

      else if(durtion == "Monthly")

      {

        if(monthss == 'Jan' || monthss == 'Mar' || monthss == 'May' || monthss == 'Jul' || monthss == 'Aug' || monthss == 'Oct' || monthss == 'Dec')

        {

          var totaldays=30;

        }

        else if(monthss == 'Feb')

        {

          //if(years / 4 = 0)

          if(yyy ==0)

          {

            var totaldays=28;

          }

          else if(yyy ==1)

          {

            var totaldays=27;

          }

        }

        else if(monthss == 'Apr' || monthss == 'Jun' || monthss == 'Sep' || monthss == 'Nov' )

        {

          var totaldays=29;

        }

      }

      else if(durtion == "Bi-Weekly")

      {

        var totaldays=13;

      }

      else if(durtion == "Bi-Monthly")

      {

        var totaldays=14;

      }

    // var vv = day + totaldays;

      

    date.setDate(date.getDate() + totaldays);// alert(vv);

      var date1 = ("0" + (date.getMonth() + 1)).slice(-2)  + "/" + ("0" + date.getDate()).slice(-2) + "/" + date.getFullYear();// alert(date.getDate())

     // alert(date1);

      var newdate = new Date(date1);

        var day1 = weekday[newdate.getDay()];

       //alert(newdate);

      var date2=monthNames[(date.getMonth())] + "/" + date.getDate() + "/" + date.getFullYear() ;

     // $('#sch_end_date').val(date1);

      $('#day').val(day);

      $('#sch_end_day').val(day1);

      //document.write(date2);

    });

    $("#duration").change(function() {

      $('#sch_end_date').val('');

      $('#sch_start_date').val('');

    });

  });

</script>

@endsection()