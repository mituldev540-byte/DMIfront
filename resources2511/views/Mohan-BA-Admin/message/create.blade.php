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
   .select2-container--default.select2-container--focus .select2-selection--multiple {
      border-color: #29abe2;
   }
   .select2-container--default .select2-selection--multiple {
      background-color: white;
      border: 2px solid #29abe2;
      border-radius: 0px;
      cursor: text;
   }
.has-error .form-control {
    border-color: #fb3b37;
}
.has-error .help-block {
   color: #fb3b37;
}
.error {
   color: #fb3b37;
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
/* ==== */

.btn-box > ul { display: flex;justify-content: center;padding: 0;list-style: none;width: 100%;}

@media (max-width:991px) {
   .error {padding-left: 15px !important;margin-top: 10px;}
   #message_form .form-group {margin-left: 0; margin-right: 0;}
}
@media (max-width:991px) {
   .col-xs-6 {
	   width: 50%;
      margin-top: 5px;
   }
}
@media (max-width:400px) {
   .col-xs-6 {
      width: 100%;
   }
}

</style>
      <div class="main">
         <!-- MAIN CONTENT -->
                  <section class="content-header">
   <div class="row">
      <div class="col-md-6 text-left">
            <a href="{{url('Ganesh-Admin/message')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;">New Message</h3>
      </div>
   </div>
</section>
         <div class="main-content">
            <div class="container-fluid">
               <div class="panel">
                  <div class="panel-body" style="padding:0;">
                     <div class="">
                         <form method="post" action="{{route('message.store')}}" class="form-horizontal" id="message_form" name="content" enctype="multipart/form-data">
                  {{csrf_field()}}

                  <div class="form-group">
                     <label class="control-label col-md-3">Date / Day / Time:</label>
                     <div class="col-lg-6 col-md-8">
                        <div class="row">
                           <div class="col-lg-4 col-md-4">
                              <div class="">
                                 <input type="text" name="date" id="date" value="{{date('m/d/Y')}}" class="form-control" placeholder="Date" readonly>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-xs-6">
                              <div class="">
                                 <input type="text" name="day" id="day" class="form-control" value="{{date('l',strtotime(date('Y-m-d')))}}" placeholder="Day" readonly>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-xs-6">
                              <div class="">
                                 <input type="text" name="time" id="time" class="form-control" value="{{date('h:i A')}}" placeholder="Time" readonly>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                   <!-- <div class="form-group">
                     <label class="control-label col-md-3">Date :</label>
                     <div class="col-md-2">
                        <div class="">
                           <input type="text" name="date" id="date" value="{{date('m/d/Y')}}" class="form-control" placeholder="Date" readonly>
                        </div>
                     </div>
                     <label class="control-label col-md-1">Day :</label>
                      <div class="col-md-2">
                        <div class="">
                           <input type="text" name="day" id="day" class="form-control" value="{{date('l',strtotime(date('Y-m-d')))}}" placeholder="Day" readonly>
                        </div>
                     </div>
                      <label class="control-label col-md-1">Time :</label>
                     <div class="col-md-2">
                        <div class="">
                           <input type="text" name="time" id="time" class="form-control" value="{{date('h:i A')}}" placeholder="Time" readonly>
                        </div>
                     </div>
                  </div> -->
                  <div class="form-group{{ $errors->has('type') ? ' has-error' : '' }}">
                     <label class="control-label col-md-3">Message To :</label>
                     <div class="col-lg-6 col-md-8">
                        <div class="">
                           <div class="">
                              <select name="type" id="type" class="form-control fsc-input select2" required>
                                 <option value="">---Select---</option>
                                 <option value="employee">DMI Employee / User</option>
                              </select>
                              @if ($errors->has('type'))
                              <span class="help-block">
                              <strong>{{ $errors->first('type') }}</strong>
                              </span>
                              @endif	
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-1 purchase_estimate_date-asterisktype error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                  </div>
                  <div id="employee_div" class="form-group{{ $errors->has('employee') ? ' has-error' : '' }}" style="display:none;">
                     <label class="control-label col-md-3">DMI Employee / User :</label>
                     <div class="col-lg-6 col-md-8">
                        <div class="">
                           <div class="">
                              <select name="employee[]" multiple id="employee1" class="form-control fsc-input select2" required>
                                 <option value="">Select</option>
                                 @foreach($employees as $emp)
                                 <option value="{{$emp->id}}">{{$emp->fname}} {{$emp->lname}}</option>
                                 @endforeach
                              </select>
                              
                              @if ($errors->has('employee'))
                              <span class="help-block">
                              <strong>{{ $errors->first('employee') }}</strong>
                              </span>
                              @endif
                           </div>	
                        </div>
                     </div>
                     <div class="col-lg-1 purchase_estimate_date-asteriskemployee1 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                  </div>
                  <div class="form-group{{ $errors->has('subject') ? ' has-error' : '' }}">
                     <label class="control-label col-md-3">Subject :</label>
                     <div class="col-lg-6 col-md-8">
                        <div class="">
                           <div class="">
                              <input type="text" id="subject" name="subject" class="form-control" placeholder="Subject" required>
                              @if ($errors->has('subject'))
                              <span class="help-block">
                              <strong>{{ $errors->first('subject') }}</strong>
                              </span>
                              @endif
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-1 purchase_estimate_date-asterisksubject error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                  </div>
                  <!-- <div class="form-group{{ $errors->has('message') ? ' has-error' : '' }}">
                     <label class="control-label col-md-3">Message :</label>
                     <div class="col-md-8">
                        <div class="">
                           <textarea id="editor1" required name="message" rows="10" cols="80"></textarea>
                        </div>
                        @if ($errors->has('message'))
                        <span class="help-block">
                        <strong>{{ $errors->first('message') }}</strong>
                        </span>
                        @endif	
                     </div>
                  </div> -->
                  <div class="form-group{{ $errors->has('message') ? ' has-error' : '' }}">
                     <label class="control-label col-md-3">Message :</label>
                     <div class="col-lg-6 col-md-8">
                        <div class="">
                           <div class="">
                              <textarea id="editor1" name="message" rows="10" cols="80"></textarea>
                              @if ($errors->has('message'))
                              <span class="help-block">
                              <strong>{{ $errors->first('message') }}</strong>
                              </span>
                              @endif
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="form-group{{ $errors->has('priority') ? ' has-error' : '' }}">
                   <label class="control-label col-md-3">Priority :</label>
                   <div class="col-lg-6 col-md-8">
                        <div class="">
                           <div class="">
                              <select name="priority" id="priority" class="form-control fsc-input select2" required>
                                 <option value="">---Select---</option>
                                 <option value="regular">Regular</option>
                                 <option value="urgent">Urgent</option>
                                 <option value="very urgent">Very Urgent</option>
                              </select>
                              @if ($errors->has('priority'))
                              <span class="help-block">
                              <strong>{{ $errors->first('priority') }}</strong>
                              </span>
                              @endif	
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-1 purchase_estimate_date-asteriskpriority error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                  </div>
                  <div class="card-footer">
                     <div class="btn-box">
                        <ul>
                           <li><input class="btn_new_save" type="submit" name="submit" value="Send"></li>
                           <li><a class="btn_new_cancel" href="{{url('Ganesh-Admin/message')}}">Cancel</a> </li>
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
                    message: {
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
