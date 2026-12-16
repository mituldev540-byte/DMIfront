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

.error {

   color: #fb3b37;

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

		color:#fb3b37;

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

.star-required {

	color:red;

}
.select2-container .select2-selection--single {height: unset;}

@media (min-width:1200px) and (max-width:1400px) {
   .form-group > .col-lg-5.col-md-7 {width: 55%;}
}


@media (max-width:991px) {
   .form-horizontal .form-group {margin-right: 0;margin-left: 0;}
}

</style>
<?php
                $segments = request()->segments();
                $employeeID = Auth::user()->id;
                $userrights=DB::table('employees')->where('id',$employeeID)->first();
        
            ?>
      <div class="main">

         <!-- MAIN CONTENT -->

         <section class="content-header">
        <div class="row">
            <div class="col-md-6 text-left">
                    <a href="{{url('employee/messages')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
                </div>
            <div class="col-md-6 text-right">
                <h3 style="margin:0;">Add Message</h3>
            </div>
        </div>
    </section>

         <div class="main-content">

            <div class="container-fluid">

               <div class="panel">

                  <!-- <div class="panel-heading">

                     <h3 class="panel-title">Add New Message</h3>

                  </div> -->

                  <div class="panel-body">

                     <div class="panel-body-form">

                        <form method="post" action="{{route('messages.store')}}" class="form-horizontal" id="message_form" name="content" enctype="multipart/form-data">

                           {{csrf_field()}}

                           <div class="form-group">

                              <label class="control-label col-lg-4 col-md-3">Date :</label>

                              <div class="col-lg-5 col-md-7">
                                 <div class="row">
                                    <div class="col-xs-4">
                                       <input type="text" name="date" id="date" value="{{date('m/d/Y')}}" class="form-control" placeholder="Date" readonly>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <div class="form-group">
                              <label class="control-label col-lg-4 col-md-3">Day :</label>
                              <div class="col-lg-5 col-md-7">
                                 <div class="row">
                                    <div class="col-xs-4">
                                       <input type="text" name="day" id="day" class="form-control" value="{{date('l',strtotime(date('Y-m-d')))}}" placeholder="Day" readonly>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <div class="form-group">
                              <label class="control-label col-lg-4 col-md-3">Time :</label>
                              <div class="col-lg-5 col-md-7">
                                 <div class="row">
                                    <div class="col-xs-4">
                                       <input type="text" name="time" id="time" class="form-control" value="{{date('h:i A')}}" placeholder="Time" readonly>
                                    </div>
                                 </div>
                              </div>
                           </div>

                           <div class="form-group{{ $errors->has('type') ? ' has-error' : '' }}">

                           <label class="control-label col-lg-4 col-md-3">Message To : <span class="star-required"></span></label>

                                 <div class="col-lg-5 col-md-7">

                                 <select name="type" id="type" class="form-control fsc-input select2" required>

                                       <option value="">---Select---</option>

                                       <option value="employee">DMI Employee / User</option>

                                    </select>

                                 </div>

                                 <div class="col-xs-1 purchase_estimate_date-asterisktype error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                                 @if ($errors->has('type'))

                                 <span class="help-block">

                                 <strong>{{ $errors->first('type') }}</strong>

                                 </span>

                                 @endif	

                           </div>

                           <div id="employee_div" class="form-group{{ $errors->has('employee') ? ' has-error' : '' }}" style="display:none;">

                              <label class="control-label col-lg-4 col-md-3">DMI Employee / User : <span class="star-required"></span></label>

                              <div class="col-lg-5 col-md-7">
                              @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                 <div class="">

                                 <select name="employee[]" multiple id="employee" class="form-control fsc-input select2" required>

                                       <option value="">Select</option>

                                       @foreach($employees as $emp)

                                       <option value="{{$emp->id}}">{{$emp->fname}} {{$emp->lname}}</option>

                                       @endforeach

                                    </select>

                                 </div>
                                 @else
                                 <div class="">
                                 @foreach($employees as $emp)
                              @endforeach
                              <input type="hidden" name="employee" id="employee" class="form-control" value="{{$emp->id}}">
                                       
                                       

                                       <input type="text" class="form-control" value="{{$emp->fname.' '.$emp->mname.' '.$emp->lname}}" readonly>
                                 
                           </div>
                              @endif
                                 @if ($errors->has('employee'))

                                 <span class="help-block">

                                 <strong>{{ $errors->first('employee') }}</strong>

                                 </span>

                                 @endif	

                              </div>

                           </div>

                           <div class="form-group{{ $errors->has('subject') ? ' has-error' : '' }}">

                              <label class="control-label col-lg-4 col-md-3">Subject : <span class="star-required"></span></label>

                              <div class="col-lg-5 col-md-7">

                                    <input type="text" id="subject" name="subject" class="form-control" placeholder="Subject" required>

                                 </div>

                                 <div class="col-xs-1 purchase_estimate_date-asterisksubject error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                                 @if ($errors->has('subject'))

                                 <span class="help-block">

                                 <strong>{{ $errors->first('subject') }}</strong>

                                 </span>

                                 @endif	

                           </div>

                           <div class="form-group">

                              <label class="control-label col-lg-4 col-md-3">Message :</label>

                              <div class="col-lg-5 col-md-7">
                                 <textarea id="editor1" class="form-control" name="message" rows="4" cols="80" style="width: 100%;"></textarea>
                              </div>

                           </div>

                           <div class="form-group{{ $errors->has('priority') ? ' has-error' : '' }}">

                           <label class="control-label col-lg-4 col-md-3">Priority : <span class="star-required"></span></label>

                              <div class="col-lg-5 col-md-7">

                                 <select name="priority" id="priority" class="form-control fsc-input select2" required>

                                       <option value="">---Select---</option>

                                       <option value="regular">Regular</option>

                                       <option value="urgent">Urgent</option>

                                       <option value="very urgent">Very Urgent</option>

                                    </select>

                                 </div>

                                 <div class="col-xs-1 purchase_estimate_date-asteriskpriority error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                                 @if ($errors->has('priority'))

                                 <span class="help-block">

                                 <strong>{{ $errors->first('priority') }}</strong>

                                 </span>

                                 @endif	

                           </div>
                           <div class="form-tab">
                              <div class="btn-box">
                                 <ul>
                                    <li><button type="submit" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important">Save</button></li>   
                                    <li><a href="{{url('employee/messages')}}" class="btn_new_cancel" style="padding:0px !important; width: 78px !important; height:26px !important">Cancel</a></li>
                                 </ul>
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
               type: {
                     required: true
                        },
               employee1: {
                     required: true
                        },
               subject: {
                  required: true
                        },
                   
               priority: {  
                  required: true
                        }
            
                        
            },

            messages:{
               type: {
                     required: "Please Select Message To"
                        },
               employee1: {
                  required: "Please Select Employee"
                        },
               subject: {
                  required: "Please Enter Subject"
                        },
                                message: {
                  required: "Please Enter Message"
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

      if(id=='employee')
      {
         $('#employee_div').show();
      }
      else
      {
         $('#employee_div').hide();
      }
         
   });
});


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

 $('#priority').change(function(e) {
      $('.purchase_estimate_date-asteriskpriority').hide();
   });
   $('#type').change(function(e) {
      $('.purchase_estimate_date-asterisktype').hide();
   });
$('#employee1').change(function(e) {
      $('.purchase_estimate_date-asteriskemployee1').hide();
   });  
   $('#subject').keyup(function(e) {
      $('.purchase_estimate_date-asterisksubject').hide();
   });     
</script>



@endsection()

