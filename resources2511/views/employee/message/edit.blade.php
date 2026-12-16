@extends('employee.employeelayouts.app')

@section('main-content')
@php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
@endphp
<!-- MAIN -->

<style type="text/css">

.has-error .form-control {

    border-color: #fb3b37;

}

.has-error .help-block {

   color: #fb3b37;

}

.select2-container { width:100% !important;}

</style>

<style>

    .form-check{width: 50%;float: left;}

    #photo1{

        display:none;

    }

	.error { 

		color:red;

	}

    input[type=checkbox] + label {

    background: url(icon_checkbox.png) no-repeat left top;

    padding-left: 10px;

    margin-top: 3px;

    height: 25px;

}

input[type=checkbox], input[type=radio]{

    width: 20px;

    height: 20px;

}

.form-check{

    display:flex;

}

.form-horizontal .control-label{

    padding-top:0px;

}

.fc-prev-button.fc-button {

    border: 2px solid #5120a7 !important;

    background-image: linear-gradient(to bottom, #c6acf1, #9675ce) !important;

    color: #ffffff !important;

    margin-right: 5px !important;

    border-radius: 3px !important;

}

th.fc-day-header.fc-widget-header {

    background: #9675ce;

    color: #ffffff;

    line-height: 30px;

}

.fc-myCustom1-button {

    background-image: none !important;

    border: 2px solid #5120a7 !important;

    margin-right: 4px !important;

}

.fc-next-button.fc-button {

    border: 2px solid #5120a7 !important;

    background-image: linear-gradient(to bottom, #c6acf1, #9675ce) !important;

    color: #ffffff !important;

    margin-left: 4px !important;

    border-radius: 3px !important;

}

.fc-state-down, .fc-state-active {

    background-color: #9675ce !important;

    color: #FFF !important;

}
.panel {
	background-color: #fafafa !important;
	display: flex ;
}
.btn-box {margin-bottom: 15px;}

.select2-container .select2-selection--single {height: unset;}

@media (min-width:1200px) and (max-width:1400px) {
   .form-group > .col-lg-5.col-md-8 {width: 55%;}
}
@media (max-width: 1135px) {
 
}

@media (max-width:991px) {
   .form-horizontal .form-group {margin-right: 0;margin-left: 0;}
}
</style>

<div class="main">

    <!-- Main content -->

         <section class="content-header">
        <div class="row">
            <div class="col-md-6 text-left">
                    <a href="{{url('employee/messages')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
                </div>
            <div class="col-md-6 text-right">
                <h3 style="margin:0;">Edit Message</h3>
            </div>
        </div>
    </section>

    <div class="main-content">	

      <div class="container-fluid">

         <div class="panel">

         <!-- <div class="panel-heading">

              <h3 class="panel-title">Edit Message</h3>

            </div> -->

            <div class="panel-body-form">

               <form method="post" action="{{route('messages.update',$message->id)}}" class="form-horizontal" id="content" name="content" enctype="multipart/form-data">

                  {{csrf_field()}} {{method_field('PATCH')}}

                  <div class="form-group">

                     <label class="control-label col-lg-4 col-md-3">Date :</label>

                     <div class="col-lg-5 col-md-8">
                        <div class="row">
                           <div class="col-xs-4">
                              <input type="text" readonly class="form-control" placeholer="Date" value="{{date('m/d/Y',strtotime($message->date))}}">
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="form-group">
                  <label class="control-label col-lg-4 col-md-3">Day :</label>

                     <div class="col-lg-5 col-md-8">
                        <div class="row">
                           <div class="col-xs-4">
                              <input type="text" name="day" readonly id="day" class="form-control" placeholer="Day" value="{{$message->day}}">

                           </div>
                        </div>
                       
                     </div>
                  </div>
                  <div class="form-group">

                     <label class="control-label col-lg-4 col-md-3">Time :</label>
                     <div class="col-lg-5 col-md-8">
                        <div class="row">
                           <div class="col-xs-4">
                              <input type="text" name="time" readonly id="time" class="form-control" placeholer="Time" value="{{$message->time}}">

                           </div>
                        </div>
                     </div>

                  </div>

                  <div class="form-group{{ $errors->has('type') ? ' has-error' : '' }}">

                     <label class="control-label col-lg-4 col-md-3">Message To :</label>

                     <div class="col-lg-5 col-md-8">
                           <input type="text" class="form-control fsc-input" value="DMI Employee / User" readonly>
                        @if ($errors->has('type'))

                        <span class="help-block">

                        <strong>{{ $errors->first('type') }}</strong>

                        </span>

                        @endif	

                     </div>

                  </div>

                  <div id="employee_div" class="form-group{{ $errors->has('employee') ? ' has-error' : '' }}" @if($message->message_to=='employee') style="display:block;" @else style="display:none" @endif>

                     <label class="control-label col-lg-4 col-md-3">DMI Employee / User :</label>

                     <div class="col-lg-5 col-md-8">
                        <input type="text" class="form-control fsc-input" value="{{Auth::user()->fname}} {{Auth::user()->lname}}" readonly>              

                        @if ($errors->has('employee'))

                        <span class="help-block">

                        <strong>{{ $errors->first('employee') }}</strong>

                        </span>

                        @endif	

                     </div>

                  </div>

                  <div class="form-group{{ $errors->has('subject') ? ' has-error' : '' }}">

                     <label class="control-label col-lg-4 col-md-3">Subject :</label>

                     <div class="col-lg-5 col-md-8">
                           <input type="text" value="{{$message->subject}}" id="subject" name="subject" class="form-control" placeholder="Subject">
                    

                        @if ($errors->has('subject'))

                        <span class="help-block">

                        <strong>{{ $errors->first('subject') }}</strong>

                        </span>

                        @endif	

                     </div>

                  </div>

                  <div class="form-group{{ $errors->has('message') ? ' has-error' : '' }}">

                     <label class="control-label col-lg-4 col-md-3">Message :</label>

                     <div class="col-lg-5 col-md-8">
                           <textarea id="editor1" name="message" rows="10" cols="65">{{$message->message}}</textarea>
                        @if ($errors->has('message'))

                        <span class="help-block">

                        <strong>{{ $errors->first('message') }}</strong>

                        </span>

                        @endif	

                     </div>

                  </div>

                  <div class="form-group{{ $errors->has('priority') ? ' has-error' : '' }}">

                     <label class="control-label col-lg-4 col-md-3">Priority :</label>

                     <div class="col-lg-5 col-md-8">                 

                          <select name="priority" id="priority" class="form-control fsc-input select2">

                              <option value="">---Select---</option>

                              <option value="regular" @if($message->priority == 'regular') selected @endif>Regular</option>

                              <option value="urgent" @if($message->priority == 'urgent') selected @endif>Urgent</option>

                              <option value="very urgent" @if($message->priority == 'very urgent') selected @endif>Very Urgent</option>

                           </select>                

                        @if ($errors->has('priority'))

                        <span class="help-block">

                        <strong>{{ $errors->first('priority') }}</strong>

                        </span>

                        @endif	

                     </div>

                  </div>


                  <div class="card-footer">
                     <div class="btn-box col-xs-12" >
                        <ul>
                           <li>
                              <input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important;margin: 0;">   
                           </li>
                           <li>
                              <a class="btn_new_cancel" href="{{url('employee/messages')}}" style="padding:0px !important; width: 78px !important; height:26px !important;margin: 0;" >Cancel</a>    
                           </li>
                        </ul>
                     </div>
                  </div>

               </form>

            </div>

         </div>

      </div>

   </div>

</div>

<script>

$(document).ready(function(){

   CKEDITOR.replace('editor1')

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