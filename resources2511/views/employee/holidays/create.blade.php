@extends('employee.employeelayouts.app')
@section('main-content')
@php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
@endphp
<style>
    .main-content {
        padding: 10px 0;
    }
    input#customize_date {
        width: 20px;
        height: 20px;
        position: absolute;
    }
</style>
<div class="main">
    <!-- MAIN CONTENT -->
    <!-- <section class="content-header">
              <h1></h1>
      </section> -->

      <section class="content-header">
   <div class="row">
      <div class="pull-left" style="padding-left:15px;">
            <a href="{{ url('employee/empholidays') }}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;">Add Holidays</h3>
      </div>
   </div>
</section>
    <div class="main-content">
    <div class="main-content">

<div class="container-fluid">

    <div class="panel">

        <div class="panel-body">

            <div class="panel-body-form">

          <div class="col-md-12">
               <form method="post" action="{{route('empholidays.store')}}" class="form-horizontal" id="businessname" name="businessname" enctype="multipart/form-data">
                  {{csrf_field()}}
                  <div class="form-body">
                                    <div id="error"></div>
                                   
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="focusedinput" class="control-label  col-md-4">Country :<span class="required"></span></label>
                                                    <div class="col-md-4">
                                                        <SELECT CLASS="form-control" name="holiday_type" id="empholidays">
                                                            <option value="">Selected</option>
                                                            <option value="1">USA</option>
                                                            <option value="2">India</option>
                                                            <option value="3">World</option>
                                                        </SELECT>
                                                    </div>
                                                    <div class="col-lg-1 purchase_estimate_date-asteriskholidays error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                                </div>
                                            </div>
                                        </div>
                                       <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="control-label  col-md-4">Holiday Name : <span class="required">  </span></label>
                                                    <div class="col-md-4">
                                                        <input type="text" class="form-control" id="holiday_name"  name="holiday_name" placeholder="Holiday Name" >
                                                            <p style="color:#000 !important; margin-bottom:0 !important;"></p>
                                                        <div class="row">
                                                            <div class="col-md-12"></div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1 purchase_estimate_date-asteriskholiday_name error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="control-label  col-md-4">Customize Holiday Dates :</label>
                                                    <div class="col-md-4">
                                                        <input type="checkbox" id="customize_date" name="customize_date" value="1" >
                                                        <label for="customize_date"style="padding-top: 3px;margin-left: 30px;"> Customize Date</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                                        
                                        <div class="row">

                     <div class="col-md-12">

                        <div class="form-group">

                              <label class="control-label  col-md-4" style="text-align:right;">Holiday Date : <span class="required">  </span></label>

                              <div class="col-md-4">

                                  <input type="text" class="form-control txtOnly fsc-input datepicker opendate"  style="text-align:left"  id='holiday_date' name='holiday_date' placeholder="MM/DD/YYYY"> 

                              </div>
                              <div class="col-lg-1 purchase_estimate_date-asteriskholiday_date error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                        </div>

                     </div>

                  </div>
                                        
                                       
                                </div>
                  
	         
                  <div class="card-footer">
                     <div class="row">

                        <div class="col-xs-12">
                            <div class="btn-box">
                                <ul>
                                    <li><input class="btn_new_save" type="submit" name="submit" value="save"></li>
                                    <a class="btn_new_cancel" href="{{url('employee/empholidays')}}" style="padding:-1px 0px !important; width: 78px !important; border-radius: 7px !important;">Cancel</a> 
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
</div>
<script>
$('#empholidays').change(function(e) {
        $('.purchase_estimate_date-asteriskholidays').hide();
    });
$('#holiday_date').keyup(function(e) {
        $('.purchase_estimate_date-asteriskholiday_date').hide();
    });
$('#holiday_name').change(function(e) {
        $('.purchase_estimate_date-asteriskholiday_name').hide();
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
    document.getElementById('holiday_date').addEventListener('input', function (e) {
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
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.2/dist/additional-methods.js"></script>
<script>
     $(document).ready(function() {
        $("#holiday_date").datepicker({
       autoclose: true,
       format: "mm/dd/yyyy",
   });
    });
</script>    

@endsection() 
<style>
    input.btn.btn-primary.icon-btn {
    border: 0.6px solid #0F2A70 !important;border-radius: 11px !important;
    background: linear-gradient(180deg, #9DD7FF 0%, #426BB3 100%) !important;
}
    .btn-primary { border: 0.6px solid #0F2A70;background: linear-gradient(180deg, #9DD7FF 0%, #426BB3 100%); }
    </style>

