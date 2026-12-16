@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
@php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Auth;
@endphp
<style>
label{float:right}
.ui-timepicker-container{ z-index:999999 !important}
.dd {
    border:transparent;

}
#sch_pay_date,#sch_start_date,#sch_end_date,#schedule_in_time,#schedule_out_time{ text-align:center;}
</style>
<div class="content-wrapper" style="margin: 0px !important;">
     <!-- Content Header (Page header) -->


    <section class="content-header">
   <div class="row">
      <div class="col-md-6 text-left">
            <a href="{{url('Ganesh-Admin/schedulesetup')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;">Edit Schedule Formula Setup</h3>
      </div>
   </div>
</section>
    <!-- Main content -->
   
 
    <div class="container-fluid">

            <div class="panel">

                <div class="panel-body">

                    <div class="panel-body-form">

						<div class="col-md-12">		
               <form method="post" action="{{route('schedulesetup.update',$schedule->id)}}" class="form-horizontal" id="content" name="content" enctype="multipart/form-data">
                  {{csrf_field()}}  {{method_field('PATCH')}}
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 {{ $errors->has('duration') ? ' has-error' : '' }}" style="margin-top: 1%;">
                        <label class="control-label col-md-4">Duration : <span class="star-required"></span></label>
                        <div class="col-lg-7 col-md-8 col-sm-12 col-xs-12 fsc-element-margin">
                        <div class="row">
                     <div class="col-lg-9 col-md-12 col-sm-12 col-xs-12 fsc-element-margin">
                        <select  class="ttt form-control fsc-input" name='duration'  id="duration">
                            <option value="">---Select Duration---</option>
                            <option value="Weekly" @if($schedule->duration=='Weekly') selected @endif>Weekly</option>
                            <option value="Bi-Weekly" @if($schedule->duration=='Bi-Weekly') selected @endif>Bi-Weekly</option>
                            <option value="Semi-Monthly" @if($schedule->duration=='Semi-Monthly') selected @endif>Semi-Monthly</option>
                            <option value="Monthly" @if($schedule->duration=='Monthly') selected @endif>Monthly</option>
                        </select>
                     </div>
                   
                  </div>
                  </div>
                  </div>
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 {{ $errors->has('sch_start_date') ? ' has-error' : '' }}" style="margin-top: 1%;">
                        <label class="control-label col-md-4">Schedule Start Date / Day: <span class="star-required"></span></label>
                  <div class="col-lg-7 col-md-8 col-sm-12 col-xs-12 fsc-element-margin">
                    <div class="row">
                     <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 fsc-form-col fsc-element-margin">
                      <input type="text" class="form-control txtOnly fsc-input startdate opendate" value="{{$schedule->sch_start_date}}" id='sch_start_date' name='sch_start_date' placeholder="Start Date">
                        @if ($errors->has('sch_start_date'))
                        <span class="help-block">
                        <strong>{{ $errors->first('sch_start_date') }}</strong>
                        </span>
                        @endif
                     </div>
                      <div class="col-lg-5 col-md-6 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">
                      <select  class="ttt form-control fsc-input" name='sch_start_day'  id="sch_start_day">
                        <option value="">---Select---</option>
                       <option value="Sunday" @if($schedule->sch_start_day=='Sunday') selected @endif>Sunday</option>
                        <option value="Monday" @if($schedule->sch_start_day=='Monday') selected @endif>Monday</option>
                        <option value="Tuesday" @if($schedule->sch_start_day=='Tuesday') selected @endif>Tuesday</option>
                        <option value="Wednesday" @if($schedule->sch_start_day=='Wednesday') selected @endif>Wednesday</option>
                        <option value="Thursday" @if($schedule->sch_start_day=='Thursday') selected @endif>Thursday</option>
                        <option value="Friday" @if($schedule->sch_start_day=='Friday') selected @endif>Friday</option>
                        <option value="Saturday" @if($schedule->sch_start_day=='Saturday') selected @endif>Saturday</option>
                     </select>
                     </div>
                    
                  </div>
                   <p><b>Note : </b>Do not Change Date because It reflect Schedule time.</p>
             </div>
                  </div>
                      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 {{ $errors->has('sch_end_date') ? ' has-error' : '' }}" style="margin-top: 1%;">
                        <label class="control-label col-md-4">Schedule End Date  / Day : <span class="star-required">&nbsp;&nbsp;</span></label>
                      <div class="col-lg-7 col-md-8 col-sm-12 col-xs-12 fsc-element-margin">
                      <div class="row">
                     <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 fsc-form-col fsc-element-margin">
                      <input type="text" class="form-control txtOnly fsc-input" readonly id="sch_end_date" value="{{$schedule->sch_end_date}}" name='sch_end_date' placeholder="End Date">
                        @if ($errors->has('sch_end_date'))
                        <span class="help-block">
                        <strong>{{ $errors->first('sch_end_date') }}</strong>
                        </span>
                        @endif
                     </div>
                     <div class="col-lg-5 col-md-6 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">
                      <select  class="ttt form-control fsc-input" name='sch_end_day'  id="sch_end_day">
                        <option value="">---Select---</option>
                        <option value="Sunday" @if($schedule->sch_end_day=='Sunday') selected @endif>Sunday</option>
                        <option value="Monday" @if($schedule->sch_end_day=='Monday') selected @endif>Monday</option>
                        <option value="Tuesday" @if($schedule->sch_end_day=='Tuesday') selected @endif>Tuesday</option>
                        <option value="Wednesday" @if($schedule->sch_end_day=='Wednesday') selected @endif>Wednesday</option>
                        <option value="Thursday" @if($schedule->sch_end_day=='Thursday') selected @endif>Thursday</option>
                        <option value="Friday" @if($schedule->sch_end_day=='Friday') selected @endif>Friday</option>
                        <option value="Saturday" @if($schedule->sch_end_day=='Saturday') selected @endif>Saturday</option>
                     </select>
                       
                     </div>
                  </div>
</div>
                  </div>
                   <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 {{ $errors->has('sch_pay_date') ? ' has-error' : '' }}" style="margin-top: 1%;">
                        <label class="control-label col-md-4">Pay Date  / Day : <span class="star-required">&nbsp;&nbsp;</span></label>
<div class="col-lg-7 col-md-8 col-sm-12 col-xs-12 fsc-element-margin">
                                       <div class="row">
                     <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 fsc-form-col fsc-element-margin">
                      <input type="text" class="form-control txtOnly fsc-input opendate" id="sch_pay_date" value="{{$schedule->sch_pay_date}}" name='sch_pay_date' placeholder="Pay Date">
                        @if ($errors->has('sch_pay_date'))
                        <span class="help-block">
                        <strong>{{ $errors->first('sch_pay_date') }}</strong>
                        </span>
                        @endif
                     </div>
                     <div class="col-lg-5 col-md-6 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">
                      <select  class="ttt form-control fsc-input" name='sch_pay_day'  id="sch_pay_day">
                        <option value="">---Select---</option>
                       <option value="Sunday" @if($schedule->sch_pay_day=='Sunday') selected @endif>Sunday</option>
                        <option value="Monday" @if($schedule->sch_pay_day=='Monday') selected @endif>Monday</option>
                        <option value="Tuesday" @if($schedule->sch_pay_day=='Tuesday') selected @endif>Tuesday</option>
                        <option value="Wednesday" @if($schedule->sch_pay_day=='Wednesday') selected @endif>Wednesday</option>
                        <option value="Thursday" @if($schedule->sch_pay_day=='Thursday') selected @endif>Thursday</option>
                        <option value="Friday" @if($schedule->sch_pay_day=='Friday') selected @endif>Friday</option>
                        <option value="Saturday" @if($schedule->sch_pay_day=='Saturday') selected @endif>Saturday</option>
                     </select>
                       
                     </div>
                  </div>
</div>
                  </div>
                  <div class="field_wrapper">
                      <div>
                
                     
                     <?php $count = count($notes);?>
                     @if(empty($count))
                       <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top: 1%;">
                        <label class="control-label col-md-4">Note : <span class="star-required">&nbsp;&nbsp;</span></label>
                     <div class="col-lg-7 col-md-8 col-sm-12 col-xs-12 fsc-element-margin">
                        <div class="row">
                        <div class="col-lg-9 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">
                          <input type="text" class="form-control txtOnly fsc-input" id="note" name='note[]' placeholder="Note">
                          <input type="hidden" class="form-control txtOnly fsc-input" id="noteid" name="noteid[]" placeholder="Note">
                        </div>
                  </div></div>
                    </div>@else
                     @foreach($notes as $note)
                     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top: 1%;">
                        <label class="control-label col-md-4">Note : <span class="star-required">&nbsp;&nbsp;</span></label>
                         <div class="col-lg-7 col-md-8 col-sm-12 col-xs-12 fsc-element-margin">
                                       <div class="row">
                     <div class="col-lg-9 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">
                      <input type="text" class="form-control txtOnly fsc-input" value="{{$note->note}}" id="note"  name='note[]' placeholder="Note">
                      <input type="hidden" class="form-control txtOnly fsc-input" value="{{$note->id}}" id="noteid"  name="noteid[]" placeholder="Note">
                     </div>
                     <!-- <div class="col-md-1 btn-action btn-delete"><a href="#" class="remove_button"><i class="fa fa-trash"></i></a></div> -->
                  </div>
                  </div>
                </div>
                @endforeach
                @endif
                  
                   
                    </div>
                    
                    </div></div>
                    <div class="modal-footer">
                      <div class="col-xs-12" style="margin-top: 20px;">
                          <div class="btn-box">
                              <ul>
                                  <li><input class="btn_new_save btn-primary1" style="" type="submit" name="submit" value="Save"></li>
                                  <li><a class="btn_new_cancel" href="{{url('Ganesh-Admin/schedulesetup')}}">Cancel</a></li>
                                  <li><a href="javascript:void(0);"  class="add_button btn_new_cancel" title="Add field">Note</a></li>
                              </ul>
                          </div>
                      </div>
                  </div>
                    <!-- <div class="card-footer">
                        <div class="col-md-12" style="margin-top:1%;">
                        <div class="col-md-3"></div>
					    <div class="col-md-9">
					        <div class="row">
					            <div class="col-xs-2" style="width:140px;">
									<input class="btn_new_save btn-primary1" style="width: 100px;float: left;" type="submit" name="submit" value="Save">
								</div>
								<div class="col-xs-2" style="width:140px;">
									<a class="btn_new_cancel" href="{{url('Ganesh-Admin/schedulesetup')}}">Cancel</a> 
								</div>
								<div class="col-xs-2" style="width:140px;">
								    <a href="javascript:void(0);"  class="add_button btn_new_cancel" title="Add field">Note</a>
								</div>
    						</div>
						</div>
				    </div>
				    </div> -->
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" >
                     <div class="" id="Register"></div>
                  </div>
               </form>
            
               </div>
                  </div>
               </div>
                  
            </div>
         </div>
      </div>
 <script type="text/javascript">
$( "#schedule_in_time" ).timepicker();
$( "#schedule_out_time" ).timepicker();
</script>
<script>
   $(document).ready(function(){
   	$(document).on('change','.category', function()
   	{
        var id = $(this).val();
        $.get('{!!URL::to('getschedule')!!}?id='+id, function(data)
   	{            // $('#emp_name').append('<option value="">---Select Employee---</option>');
   	
           $('#emp_name').empty();
           $('#emp_name').append('<option value="">---Select Employee---</option>');
           $.each(data, function(index, subcatobj)
             {
  		$('#emp_name').append('<option value="'+subcatobj.id+'">'+subcatobj.firstName+'</option>');
   	   })
           });   			
   	});
   });
     $(document).ready(function(){ 
$("#sch_pay_date").datepicker({
format: "mm/dd/yyyy"});
});
</script>
 <script type="text/javascript">
  $(document).ready(function() {
    $("#sch_start_date").change(function() {
      var startdate= $("#sch_start_date").val();
      var monthNames = [
        "Jan", "Feb", "Mar",
        "Apr", "May", "Jun", "Jul",
        "Aug", "Sep", "Oct",
        "Nov", "Dec"
      ];
    var weekday = ["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"];
      var durtion=$('#duration').val();
      var  date = new Date(startdate);//alert(date);
      var day = weekday[date.getDay()];
      var monthly=30;
      var weekly=7;
      var bimonthly=15;
      var biweekly=14;
      var monthss=monthNames[(date.getMonth())];
      var yearss = date.getFullYear();
      var yyy=yearss % 4 ;
      if(yyy)
      {
   // alert(yyy);
      }
      else
      {
    //  alert('false');
      }
      if(durtion == "Weekly")
      {
        var totaldays=6;
       var totalday1=4;
      }
      else if(durtion == "Monthly")
      { 
        if(monthss == 'Jan' || monthss == 'Mar' || monthss == 'May' || monthss == 'Jul' || monthss == 'Aug' || monthss == 'Oct' || monthss == 'Dec')
        {
          var totaldays=30;
          var totalday1=5;
        }
        else if(monthss == 'Feb')
        {  
            var totaldays=27;//alert();
            var totalday1=5;
          
        }
        else if(monthss == 'Apr' || monthss == 'Jun' || monthss == 'Sep' || monthss == 'Nov' )
        {
          var totaldays=29;
          var totalday1=5;
        }
      }
      else if(durtion == "Bi-Weekly")
      {
        var totaldays=13;
        var totalday1=4;
      }
      else if(durtion == "Semi-Monthly")
      {
        var totaldays=14;
       var totalday1=4;
      }
     var vad = date.setDate(date.getDate() + totaldays);
    
      var date1 = ("0" + (date.getMonth() + 1)).slice(-2)  + "/" + ("0" + date.getDate()).slice(-2) + "/" + date.getFullYear();
      var vad1 = date.setDate(date.getDate() + totalday1);
    // alert(vad1);
     var date3 = ("0" + (date.getMonth() + 1)).slice(-2)  + "/" + ("0" + (date.getDate())).slice(-2) + "/" + date.getFullYear();
     // alert(date3);
      var newdate = new Date(date1);
        var day1 = weekday[newdate.getDay()];
        var newdate1 = new Date(date3);
        var day2 = weekday[newdate1.getDay()];
       //alert(newdate);
      var date2=monthNames[(date.getMonth())] + "/" + date.getDate() + "/" + date.getFullYear() ;
      $('#sch_end_date').val(date1);
      $('#sch_pay_date').val(date3);
       $('#sch_pay_day').val(day2);
      $('#sch_start_day').val(day);
      $('#sch_end_day').val(day1);
      //document.write(date2);
    });
    
    $("#duration").change(function() {
      $('#sch_end_date').val('');
      $('#sch_start_date').val('');
       $('#sch_pay_date').val('');
    });
  });
</script>
<script>
   $(document).ready(function(){
   	$(document).on('change','.emp', function()
   	{
   		//console.log('htm');
   		var id = $(this).val();//alert(id);

   		$.get('{!!URL::to('getduration')!!}?id='+id, function(data)
   		{  
               $('#duration').empty();
    
              $.each(data, function(index, subcatobj)
   		   {        
                    $('#duration').val(subcatobj.pay_frequency);
                          
   		   })
   
   		});
   			
   	});
   });
</script>

<script>
  $(document).ready(function(){ 

$("#sch_start_date").datepicker({
format: "mm/dd/yyyy"});

  
});

</script>
<script type="text/javascript">
$(document).ready(function(){
    var maxField = 10; //Input fields increment limitation
    var addButton = $('.add_button'); //Add button selector
    var wrapper = $('.field_wrapper'); //Input field wrapper
    var fieldHTML = '<div class="dd"><div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top: 2%;"><div class=""><label class="control-label col-md-4">Note : <span class="star-required">&nbsp;&nbsp;</span></label></div><div class="col-lg-7 col-md-8 col-sm-12 col-xs-12 fsc-element-margin"><div class="row"><div class="col-lg-9 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin"><input type="hidden" class="form-control txtOnly fsc-input"  id="noteid"  name="noteid[]" placeholder="Note"><input type="text" class="form-control txtOnly fsc-input"  id="note"  name="note[]" placeholder="Note"></div><div class="col-md-3"></div></div></div></div><a href="javascript:void(0);" class="remove_button"><i class="fa fa-trash"></i></a></div>'; //New input field html 
    var x = 1; //Initial field counter is 1
    
    //Once add button is clicked
    $(addButton).click(function(){
        //Check maximum number of input fields
        if(x < maxField){ 
            x++; //Increment field counter
            $(wrapper).append(fieldHTML); //Add field html
        }
    });
    
    //Once remove button is clicked
    $(wrapper).on('click', '.remove_button', function(e){ //alert();
        e.preventDefault();
        $(this).parent('.dd').remove(); //Remove field html
        x--; //Decrement field counter
    });
});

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
    document.getElementById('sch_pay_date').addEventListener('input', function (e) {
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

        document.getElementById('sch_start_date').addEventListener('input', function (e) {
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
<style>
  .dd {

    border: transparent;
    position: relative;
    top: -13px;
    width: 100%;
    float: left;
    height: 54px;

  }

  .remove_button {
    float: left;
    position: relative;
    top: -29px;
    right: -76%;
  }
  @media (max-width:1200px) {
    .remove_button {
      float: left;
      position: relative;
      top: -29px;
      right: -97%;
    }
  }
  @media (max-width:991px) {
    .remove_button {
      float: left;
      position: relative;
      top: -29px;
      right: -94%;
    }
</style>
@endsection()

