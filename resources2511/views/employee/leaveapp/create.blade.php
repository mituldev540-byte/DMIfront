@extends('employee.employeelayouts.app')
@section('main-content')
@php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
@endphp
<style>
.input-group { margin:0; }
.ft_checkbox { margin-bottom:10px; }
.ft_checkbox label.checkbox { display:inline-block; text-align:left; padding:6px 10px; }
.quote-sub-head { font-size:20px; color:#075387; margin:0 0 10px 0; padding:0 0 5px 0; border-bottom:1px solid #DDD;}
.help-block strong {
    color: #a94442;
}
.error {
    color: #a94442 !important;
}
</style> 
    
 <div class="main" style="padding: 0 !important;">
         <!-- MAIN CONTENT -->
        <section class="content-header">
            <div class="row">
                <div class="col-md-6 col-xs-6 text-left">
                    <a href="{{url('employee/leaveapp')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
                </div>
                 <div class="col-md-6 col-xs-6 text-right">
                    <h3 style="margin:0;">Add Leave Application</h3>
                </div>
             </div>
        </section>

         <div class="main-content">
            <div class="container-fluid" style="padding:0px;">
                   <div class="panel">

                  <div class="panel-body">
                      <div class="tab-content mt-0">
                     <div class="panel-body-form">
                        <form method="post" action="{{route('leaveapp.store')}}" id="register_form" class="form-horizontal" enctype="multipart/form-data">
                           {{csrf_field()}}
                           <div class="col-md-12">
                              
                  
                            <div class="form-tab{{ $errors->has('leavedate') ? ' has-error' : '' }}">
                                <label class="control-label col-md-3">Leave Date :</label>
                                <div class="col-md-7">
                                    <div class="">
                                        <input name="text" type="text" id="leavedate" class="form-control opendate">
                                    </div>
                                    @if ($errors->has('leavedate'))
            								<span class="help-block">
            									<strong>{{ $errors->first('leavedate') }}</strong>
            								</span>
            						@endif	
                                </div>
                            </div>
                    
                            <div class="form-tab{{ $errors->has('leavedays') ? ' has-error' : '' }}">
                                 <label class="control-label col-md-3">Total Days :</label>
                                 <div class="col-md-7">
                                    <input name="leavedays" type="text" id="leavedays" class="form-control leavedaysnum">
								    @if ($errors->has('leavedays'))
										<span class="help-block">
											<strong>{{ $errors->first('leavedays') }}</strong>
										</span>
									@endif							
                                 </div>
                            </div>
                  
                            <div class="form-tab{{ $errors->has('enddate') ? ' has-error' : '' }}">
                                <label class="control-label col-md-3">End Date :</label>
                                <div class="col-md-7">
                                    <div class="">
                                        <input name="enddate" type="text" id="enddate" class="form-control">
                                    </div>
                                    @if ($errors->has('enddate'))
            								<span class="help-block">
            									<strong>{{ $errors->first('enddate') }}</strong>
            								</span>
            						@endif	
                                </div>
                            </div>
                  
                            <div class="form-tab{{ $errors->has('reason') ? ' has-error' : '' }}">
                                 <label class="control-label col-md-3">Leave Reason :</label>
                                 <div class="col-md-7">
							        <textarea id="editor1" name="reason" rows="10" cols="65"></textarea>
					            </div>
							    @if ($errors->has('reason'))
									<span class="help-block">
										<strong>{{ $errors->first('reason') }}</strong>
									</span>
								@endif	
						
                            </div>
                  
                        
                    
                            <div class="form-tab">
                     <label class="control-label col-md-3"></label>
                     <div class="col-md-8">
                        <div class="">
                           <div class="card-footer d-flex">
								<input class="btn btn-success btn_new_save btn-primary1" type="submit" name="submit" value="Send">
								<a class=" btn_new_cancel" href="{{url('employee/leaveapp')}}">Cancel</a> 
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
       $(document).ready(function() {
  var dateInput = $('input[name="leavedate"]'); 
  var container = $('.bootstrap-iso form').length > 0 ? $('.bootstrap-iso form').parent() : 'body';
  dateInput.datepicker({
    format: 'M-dd-yyyy',
    container: container,
    todayHighlight: true,
    autoclose: true,
    startDate: truncateDate(new Date())
  });

  $('#leavedate').datepicker('setStartDate', truncateDate(new Date())); 



});
        $("#leavedays").on("keyup", function(){
          var dateInput = $('#leavedate').val();
         // var day = ;
          var dd22 =  $('#leavedays').val();
          var dd221 = dd22-1; //alert(dd221);
          var  month= ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
          var  daym = ['01', '02', '03', '04', '05', '06', '07', '07', '08', '09', '10','11','12','13','14','15','16','17','18','19','20','21','22','23','24','25','26','27','28','29','30','31'];
          
          var dd1 = dateInput.split('-');
          dateMonth = dd1[0],
          dateDay = dd1[1],
          dateYear = dd1[2];
          var dateInput1 = dateDay + '/' + dateMonth + '/' + dateYear;
          var date = new Date(dateInput1);
          var newdate = new Date(date);//alert(days);
           newdate.setDate(newdate.getDate() + parseInt(dd221));
           var dd = newdate.getDate();
           var d1 = parseInt(dd);
           var mm = newdate.getMonth();
           var mo = month[mm];
           var y = newdate.getFullYear();
           var someFormattedDate = mo + '-' + dd + '-' + y;
           document.getElementById('enddate').value = someFormattedDate;
     });
   function truncateDate(date) {
  return new Date(date.getFullYear(), date.getMonth(), date.getDate());
}    
    // $("#leavedate").datepicker({
    //     // dateFormat: "M-dd-yy"
    //    dateFormat: "mm/dd/yy"
    // });
    
    $(".leavedaysnum").on("input", function(evt)
    {
        var self = $(this);
        self.val(self.val().replace(/[^\d].+/, ""));
        if ((evt.which < 48 || evt.which > 57)) 
        {
            evt.preventDefault();
        }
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
    document.getElementById('leavedate').addEventListener('input', function (e) {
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

        document.getElementById('enddate').addEventListener('input', function (e) {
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
   .d-flex {
    display: flex;
    margin-left: 210px;
}
    </style>
@endsection()