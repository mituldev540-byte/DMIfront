@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
<section class="content-header">
      <div class="caption">
        <i class="fa fa-users page-title-icon" aria-hidden="true"></i> Add Leave Application
    </div>
    </section>

<!-- MAIN -->
      <div class="content">
       <div class="row">
      <div class="col-md-12">
         <div class="box box-success">
             <div class="box-header">
            </div>
            <div class="card-body">
                <form method="post" action="{{route('leave.store')}}" class="form-horizontal">
                     {{csrf_field()}}
                     
                    <div class="form-tab{{ $errors->has('leavedate') ? ' has-error' : '' }}">
                                <label class="control-label col-md-3">Leave Date :</label>
                                <div class="col-md-5">
                                    <div class="">
                                        <input name="leavedate" type="text" id="leavedate" class="form-control" readonly>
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
                                 <div class="col-md-5">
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
                                <div class="col-md-5">
                                    <div class="">
                                        <input name="enddate" type="text" id="enddate" class="form-control" readonly>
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
                                 <div class="col-md-5">
							        <textarea id="editor1" name="reason" rows="10" cols="80"></textarea>
					            </div>
							    @if ($errors->has('reason'))
									<span class="help-block">
										<strong>{{ $errors->first('reason') }}</strong>
									</span>
								@endif	
						
                            </div>

                    
                    <div class="card-footer">
                        <div class="form-group">
                            <label class="control-label col-md-3"></label>
                            <div class="col-md-2">
                                <input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save">
                            </div>
                            <div class="col-md-2 row">
                                <a class="btn_new_cancel" href="{{url('/Ganesh-Admin/leave')}}">Cancel</a> 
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
    
    $('#leavedays').blur(function()
    {
        // var aa=$('#leavedate').val();
        // var tt=$('#leavedays').val();
        
//         var t=$('#leavedate').val();
//         var tt=$('#leavedays').val();
//         var t = new Date(); 
	
// 		t.setDate(t.getDate() + tt);
// 		var month = "0"+(t.getMonth()+1);
// 		var date = "0"+t.getDate();
	
// 		const monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "June","July", "Aug", "Sept", "Oct", "Nov", "Dec"];
// 		const d = new Date();
// 		//const d = $('#leavedate').val();

// 		month = month.slice(-2);
// 		date = date.slice(-2);
// 		alert(month);alert(date);
// 		//var date = date +"/"+month+"/"+t.getFullYear();
// 		var date = monthNames[t.getMonth()]+"-"+date+"-"+t.getFullYear();
		
		
		    // var arr = aa.split("/");
      //       var date = new Date(arr[0]+"-"+arr[1]+"-"+arr[2]);
      //       // var yy = date.setMonth(date.getMonth()+1);
      //       var yy = date.setDate(date.getDate()+tt);
      //       var d = date.getDate();
      //       //var d = date.getDate() + tt;
      //       var m = date.getMonth();
      //       var y = date.getFullYear();
      //       //var minDate = new Date(m +1, d,y);
      //       //$("#EndDate").datepicker('setDate', minDate);
      //       var id4='/';
      //       var makedate=m+id4+d+id4+y;
      //       $("#enddate").val(makedate);
		
		    //$("#enddate").val(date);
    });
    
    $(document).ready(function()
    {
        
                        
        // $('#leavedays').blur(function()
        // {
        //     var startdate=$('#leavedate').val();
        //     var totaldays=$('#leavedays').val();
        //     $.ajax
        //     ({
        //         type:"POST",
        //         url:"../showempdata.php",
        //         data:{
        //             startdate:startdate,totaldays:totaldays
                    
        //         },
        //         cache:false,
        //         success:function(html)
        //         {
        //             $("#end_date").val(html);
        //         }
        //     });
        // });
                    
        
    });
</script>

@endsection()