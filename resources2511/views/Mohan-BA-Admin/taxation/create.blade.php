@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
<style>
   .taxation-radio-tab{ float:left; margin-left:20%; width:80%; }
   .taxation-radio-tab li{ float:left; list-style: none;padding-left: 22px; font-size: 20px;}
   .renew-radio{ margin-top:6px; }
   .renew-radio label{ margin-right:6px; }
    .redius{height: 30px; text-align: center;  line-height: 30px; width: 30px; background: #1685cc; color: #fff ; padding:0px; border-radius: 50%; margin-top: 3px; float: left; margin-right: 5px;}
</style>
<div class="content-wrapper">
   <!-- Content Header (Page header) -->
   <section class="page-title content-header">
      <h1>Add New License Details</h1>
   </section>
   <!-- Main content -->
   <section class="content">
      <div class="row">
         <div class="col-md-12">
            <div class="box box-success">
               <div class="box-header">
                  <div class="box-tools pull-right">
                  </div>
               </div>
               <div class="col-md-12">
                  <form method="post" action="{{route('taxation.store')}}" class="form-horizontal" id="positionname" name="positionname" enctype="multipart/form-data">
                     {{csrf_field()}}
                     <div id="tabs">
                        <ul class="tabs taxation-radio-tab" style="display:none">
                     
                           <li id="tab-2"><label for="tab2"><input name="tab" id="tab2" type="radio" value="License" checked/> License</label></li>
                        </ul>
                        <div class="tab_container">
                        
                           <div id="wanted" class="tab_content" >
                              <div class="form-group">
                                 <label class="control-label col-md-3">Type of License :</label>
                                 <div class="col-lg-5 col-md-7">
                                   <select name="typeoflicense" type="text" id="currency" class="form-control" required>
                                          <option value="">Type of License</option>
                                              @foreach($currency as $cur)
                                                <option value="{{$cur->id}}">{{$cur->licensename}}</option>
                                              @endforeach
                                   </select>
                                 </div>
                                 <div class="col-lg-1 purchase_estimate_date-asteriskcurrency error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                 <div class="col-md-2">
                                     <a href="#" data-toggle="modal" data-target="#basicExampleModal" class="redius">
                                         <i class="fa fa-plus"></i></a>
                                     <a href="#" data-toggle="modal" data-target="#basicExampleModal3" class="redius"><i class="fa fa-minus"></i></a> 
                                 </div>
                              </div>
                            
                           <div class="form-group">
                                 <label class="control-label col-md-3">Type of Licenses :</label>
                                 <div class="col-lg-5 col-md-9">
                                      <select name="license" id="license" class="form-control fsc-input" required>
                                                      <option value=''>---Select License---</option>
                                                      @foreach($license as $cate)
                                                      <option value='{{$cate->id}}'>{{$cate->licensename}}</option>
                                                      @endforeach
                                                   </select>
                                                   
                                 </div>

                                 <div class="col-lg-1 purchase_estimate_date-asterisklicense error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                 
                              </div>
                          
                              <div class="form-group">
                                 <label class="control-label col-md-3">Jurisdiction Level :</label>
                                 <div class="col-lg-5 col-md-9">
                                    <select class="form-control fsc-input" name="typeofservice1" id="typeofservice1" required>
                                       <option value=""> ---Select--- </option>
                                       <option value="City">City</option>
                                       <option value="County">County</option>
                                       <option value="Local">Local</option>
                                       <option value="State">State</option>
                                       <option value="Federal">Federal</option>
                                    </select>
                                 </div>
                                 <div class="col-lg-1 purchase_estimate_date-asterisktypeofservice1 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                              </div>   <div class="form-group countyname" style="display:none">
                                 <label class="control-label col-md-3">State :</label>
                                 <div class="col-lg-5 col-md-9">
                                   <select class="form-control bfh-states" id="bfh-states" name="state" data-country="USA" data-state="">
                                        <option value=""> ---Select--- </option>
                                   </select>
                                 </div> 
                              </div>                            
                            
                              <div class="countyname" style="display:none">
                              <div class="form-group city" style="display:none">
                                 <label class="control-label col-md-3">City Name </label>
                                 <div class="col-lg-5 col-md-9">
                                    <input type="text" class="form-control" placeholder="City Name" id="cityname" name="cityname">
                                 </div> 
                              </div>
                              <div class="form-group city1" style="display:none">
                                 <label class="control-label col-md-3">County Name / Number</label>
                                 <div class="col-lg-5 col-md-9">
                                 <div class="row">
                                 <div class="col-md-6 col-xs-6">
                                    <select type="text" class="form-control" id="county" name="county">
                                        <option value="">Select</option>
                                        </select>
                                 </div>
                                  <div class="col-md-6 col-xs-6">
                                    <input type="text" class="form-control" placeholder="County Number" id="countynumber" name="countynumber">
                                 </div>
                              </div>
                              </div>
                              </div>
                               </div>
                                 <div class="form-group">
                                 <label class="control-label col-md-3">Authority Name :</label>
                                 <div class="col-lg-5 col-md-9">
                                    <input type="text" class="form-control" placeholder="Authority Name" id="authorityname" name="authorityname" required>
                                 </div>
                                 <div class="col-lg-1 purchase_estimate_date-asteriskauthorityname error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                              </div>
                             <div class="countyname" style="display:none">
                              <div class="form-group">
                                 <label class="control-label col-md-3">Website</label>
                                 <div class="col-lg-5 col-md-9">
                                    <input type="text" class="form-control" placeholder="Website" id="website" name="website">
                                 </div> 
                              </div>
                              <div class="form-group">
                                 <label class="control-label col-md-3">Telephone #</label>
                                 <div class="col-lg-5 col-md-9">
                                    <input type="text" class="form-control phone" data-format=" (ddd) ddd-dddd" placeholder="Telephone" id="telephone" name="telephone">
                                 </div> 
                              </div>
                              
                              <div class="form-group">
                                 <label class="control-label col-md-3">Fax #</label>
                                 <div class="col-lg-5 col-md-9">
                                    <input type="text" class="form-control phone" data-format=" (ddd) ddd-dddd"  placeholder="Fax" id="fax" name="fax">
                                 </div> 
                              </div>
                              <div class="form-group">
                                 <label class="control-label col-md-3">Renew</label>
                                 <div class="col-lg-5 col-md-9">
                                     <div class="renew-radio">
                                     <label for="yes"><input type="radio" name="renew" id="yes" value="Yes"> Yes</label>
                                     <label for="no"><input type="radio" name="renew" id="no" value="No"> No</label></div>
                                 </div> 
                              </div>
                               <div class="form-group" style="display:none" id="renewal4">
                                 <label class="control-label col-md-3">Renewal-Website:</label>
                                 <div class="col-lg-5 col-md-9">
                                   <input type="text" class="form-control" value="" placeholder="Renewal Website" id="renewalwebsite" name="renewalwebsite">
                                 </div> 
                              </div>
                              <div class="form-group" style="display:none" id="renewal1">
                                 <label class="control-label col-md-3">Renewal</label>
                                 <div class="col-lg-5 col-md-7">
                                    <select type="text" class="form-control" id="renewal" name="renewal">
                                        <option value="">--Select--</option> / 
                                        <option value="Universal">Universal</option>
                                        <option value="Individual">Individual</option>
                                        </select>
                                 </div> 
                              </div>
                              
                              
                                 <div class="form-group" style="display:none" id="renewal2">
                                 <label class="control-label col-md-3">License Expire Date</label>
                                 <div class="col-lg-5 col-md-9">
                                 <div class="row">
                                 <div class="col-md-2">
                                    <select type="text" class="form-control" id="duedate" name="duedate">
                                        <option value="">Month</option>
                                        <?php
            for ($i = 1; $i <= 12; $i++)
            {
                $month_name = date('F', mktime(0, 0, 0, $i, 1, 2011));
                echo '<option value="'.$month_name.'"'.$month_name.'>'.$month_name.'</option>';
            }
            ?>
                                    </select>
                                 </div>
                                
                                 <div class="col-md-2">
                                  <?php
            $date = '2003-09-01';
            $end = '2003-09-' . date('t', strtotime($date)); //get end date of month
            ?>
         <select type="text" class="form-control" id="duedate1" name="duedate1">
         <option value="">Date</option> 
         <?php while(strtotime($date) <= strtotime($end)) {
            $day_num = date('d', strtotime($date));
            $day_name = date('l', strtotime($date));
            $date = date("Y-m-d", strtotime("+1 day", strtotime($date)));
             // echo "<td>$day_num <br/> $day_name</td>";
            ?>
         <option value="<?php echo $day_num;?>"><?php echo $day_num;?></option> <?php
            }?>
         </select>
                                 </div>
                                 </div>
                                 </div>
                              </div>
                              <div class="form-group" style="display:none" id="renewal3">
                                 <label class="control-label col-md-3">Renewal Due Date</label>
                                 
                                 <div class="col-lg-5 col-md-9">
                                 <div class="row">
                                 <div class="col-md-6 col-xs-6">
                                    <select type="text" class="form-control" id="expiredate" name="expiredate">
                                        <option value="">Month</option>
                                        <?php
            for ($i = 1; $i <= 12; $i++)
            {
                $month_name = date('F', mktime(0, 0, 0, $i, 1, 2011));
                echo '<option value="'.$month_name.'"'.$month_name.'>'.$month_name.'</option>';
            }
            ?>
                                        </select>
                                 </div><?php
         $date = '2003-09-01';
         $end = '2003-09-' . date('t', strtotime($date)); //get end date of month
         ?>
                                 <div class="col-md-6 col-xs-6">
                                   <select type="text" class="form-control" id="expiredate2" name="expiredate2">
      <option value="">Date</option> 
      <?php while(strtotime($date) <= strtotime($end)) {
         $day_num = date('d', strtotime($date));
         $day_name = date('l', strtotime($date));
         $date = date("Y-m-d", strtotime("+1 day", strtotime($date)));
         // echo "<td>$day_num <br/> $day_name</td>";
         ?>
      <option value="<?php echo $day_num;?>" ><?php echo $day_num;?></option> <?php
         }?>
      </select>
                                 </div>
                              </div>
                              </div>
                              </div>
                              <div class="form-group">
            <label class="control-label col-md-3">Annual Fees</label>
            <div class="col-lg-5 col-md-9">
            <input type="text" class="form-control annualfees" value="" placeholder="Annual Fees" id="annualfees" name="annualfees">
            </div> 
            </div>
            
            <div class="form-group">
            <label class="control-label col-md-3">Processign Fees</label>
            <div class="col-lg-5 col-md-9">
            <input type="text" class="form-control processingfees"  value="" placeholder="Processig Fees" id="processingfees" name="processingfees">
            </div> 
            </div>
                               </div>
                              <div class="card-footer">
                                  <div class="col-md-3"></div>
                                 <div class="col-xs-2" style="width:155px;">
                                    <input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save">
                                 </div>
                                 <div class="col-xs-2" style="width:155px;">
                                    <a class="btn_new_cancel" href="{{url('fac-Bhavesh-0554/taxation')}}">Cancel</a> 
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
   </section>
</div>
<script>
   $.ajaxSetup({
           headers: {
               'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
           }
       });
      $(function () {
          
            $('.annualfees').on('blur',function(){ 
    var annualfees=$('.annualfees').val();
         var sign53 =parseFloat(Math.round(annualfees * 100) / 100).toFixed(2);
	    var annual = sign53.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        $(".annualfees").val(annual);
});   

$('.processingfees').on('blur',function(){ 
    var processingfees=$('.processingfees').val();
         var sign53 =parseFloat(Math.round(processingfees * 100) / 100).toFixed(2);
	    var annual = sign53.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        $(".processingfees").val(annual);
});   
         $('#addopt').click(function () { //alert();
             var newopt = $('#newopt').val();
             if (newopt == '') {
                 alert('Please enter something!');
                 return;
             }
            //check if the option value is already in the select box
             $('#currency option').each(function (index) {
                 if ($(this).val() == newopt) {
                     alert('Duplicate option, Please enter new!');
                 }
             })
            
            $('#basicExampleModal').modal('hide');
         });
     });
   $(document).ready(function () {
        $(document).on('click', '.delete', function(){
           var id = $(this).attr('id');
           if(confirm("Are you sure you want to Delete this data?"))
           {
               $.ajax({
                   url:"{{route('removelicense.removelicense1')}}",
                   mehtod:"get",
                   data:{id:id},
                   success:function(data)
                   {
                    // alert(data);
                      $('#cur_'+id).remove();
                      $("#currency").load(" #currency > *");
                   }
               })
           }
           else
           {
               return false;
           }
       }); 
       
       
   $('input[type=radio][name=tab]').on('change', function() {
       if (this.value == 'Taxation') { 
          $('#wanted').hide();
        $('#forsale').show();
      }
      else if (this.value == 'License') {
          $('#wanted').show();
        $('#forsale').hide();
      }
   });
   });
   
    $(document).ready(function () {
   $('#typeofservice').on('change', function() {
       if (this.value == 'Type of Business') { 
          
        $('#business_catagory_name_2').show();
      }
      else  {

        $('#business_catagory_name_2').hide();
      }
   });
   });
   
   $(document).ready(function(){
      $('#typeofservice1').on('change',function(){
          var id = this.value;
          if(id=='City')
          {
             $('.city').show();
             $('.city1').show();
             $('.countyname').show();
             $('.state').hide();
             $('.faderal').hide();
          }
          else if(id=='County')
          {
              $('.state').hide();
              $('.city1').show();
              $('.countyname').show();
              $('.city').hide();
              $('.faderal').hide();
          }
          else if(id=='Local')
          {
             $('.city').hide();
               $('.countyname').show();
             $('.state').hide();
             $('.city1').hide();
             $('.faderal').show();
          }
           else if(id=='State')
          {
              $('.city').hide();
               $('.countyname').show();
               $('.city1').hide();
             $('.state').show();
             $('.faderal').hide();
          }
           else if(id=='Federal')
          {
             // alert('federal');
              $('.city').hide();
               $('.countyname').show();
             $('.state').hide();
             $('.city1').hide();
             $('.faderal').show();
          }
          else
          {
               $('#city').hide();
             $('.countyname').hide();
             $('.state').hide();
              $('.faderal').hide();
          }
      });
   });
</script>

<script>
$(document).ready(function(){
    $(document).on('click','#yes',function(){
        var value = $(this).val();
        if(value=='Yes')
          {
               $('#renewal1').show();$('#renewal4').show(); 
              
            }
            else{
                $('#renewal1').hide();
            }
        
    });
});



$(document).ready(function(){
    $(document).on('click','#no',function(){
        
        var value = $(this).val();
        
        if(value=='No')
          {
               $('#renewal1').hide();   $('#renewal2').hide();
               $('#renewal3').hide(); $('#renewal4').hide(); 
              
            }
            else{
                $('#renewal2').hide();
            }
        
    });
});

$(document).ready(function(){
    $(document).on('change','#renewal',function(){
       var valu = $(this).val();
       if(valu=='Universal')
       {
         $('#renewal2').show();
               $('#renewal3').show();   
       }
       else{
        $('#renewal2').hide();
               $('#renewal3').hide(); 
       }
    });
    
})
$(document).ready(function(){
	$(document).on('change','#county', function()
	{
		var id = $(this).val();
		$.get('{!!URL::to('getcountycod')!!}?id='+id, function(data)
		{  
        $('#countynumber').empty();
           $.each(data, function(index, subcatobj)
		   {
           $('#countynumber').val(subcatobj.countycode);
		   })
		});
	});
});
</script>
<script>
$(document).ready(function(){
	$(document).on('change','#bfh-states', function()
	{        
		var id = $(this).val(); //`alert(id);
		$.get('{!!URL::to('getcountcount')!!}?id='+id+'&state=' + id, function(data)
		{  
            $('#county').empty();
            $('#county').append('<option value="">---Select---</option>');
           
           $.each(data, function(index, subcatobj)
		   {
		      
		            $('#county').append('<option value="'+subcatobj.county+'">'+subcatobj.county+'</option>');
		       
		   })
		});
	});
});
 $(document).ready(function(){
  /***phone number format***/
  $(".phone").keypress(function (e) {
    if (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57)) {
      return false;
    }
    var curchr = this.value.length;
    var curval = $(this).val();
    if (curchr == 3 && curval.indexOf("(") <= -1) {
      $(this).val("(" + curval + ")" + " ");
    } else if (curchr == 4 && curval.indexOf("(") > -1) {
      $(this).val(curval + ")-");
    } else if (curchr == 5 && curval.indexOf(")") > -1) {
      $(this).val(curval + "-");
    } else if (curchr == 9) {
      $(this).val(curval + "-");
      $(this).attr('maxlength', '14');
    }
  });
    $('#expiredate,#expiredate,#duedate').datepicker();
});

// $('.expiredate').datepicker({format: "dd.mm.yyyy"}); 
</script>
<script>
$(document).ready(function(){
	$(document).on('change','.category', function()
	{
		//console.log('htm');
		var id = $(this).val();
		$.get('{!!URL::to('getRequest')!!}?id='+id, function(data)
		{  $('#business_catagory_name').empty();
           $.each(data, function(index, subcatobj)
		   {
			   $('#business_catagory_name').append('<option value="'+subcatobj.id+'">'+subcatobj.business_cat_name+'</option>');
		   })

		});
			
	});
});

 $('.js-example-tags').select2({
       tags: true,
       tokenSeparators: [",", " "]
   });
   
</script>
<!-- Currency--->
<div class="modal fade" id="basicExampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Type of License </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <form action="" method="post" id="ajax">
            {{csrf_field()}}
            <div class="modal-body">
               <input type="text" id="newopt" name="newopt"  class="form-control" placeholder="Type of License"/>
            </div>
            <div class="modal-footer">
               <button type="button" id="addopt" class="btn btn-primary">Save</button>
               <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
         </form>
      </div>
   </div>
</div>

<div class="modal fade" id="basicExampleModal3" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog" role="document">
      <div class="modal-content">
         <div class="modal-header" style="background-color:#00c0ef !important;color:white;">
            <h5 class="modal-title" style="text-align:center;" id="exampleModalLabel">Licence / Registration
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button></h5>
         </div>
         <div class="modal-body" style="background-color:#ffff99 !important;">
            <ul class="curency curency_ref" id="div">
               @foreach($currency as $cur)
               <li id="cur_{{$cur->id}}" style="margin-bottom:10px;"><a class="delete"  id="{{$cur->id}}">{{$cur->licensename}} <span style="float:right;"><i class="fa fa-trash" style="color:red;"></i></span></a></li>
               @endforeach  
            </ul>
         </div>
         <div class="modal-footer">
            <button type="button" style="border:1px solid !important;" class="btn btn-secondary" data-dismiss="modal">Close</button>
         </div>
      </div>
   </div>
</div>
<script>
   $('#authorityname').keyup(function(e) {
      $('.purchase_estimate_date-asteriskauthorityname').hide();
   });
      $('#currency').change(function(e) {
      $('.purchase_estimate_date-asteriskcurrency').hide();
   });
      $('#license').change(function(e) {
      $('.purchase_estimate_date-asterisklicense').hide();
   });
      $('#typeofservice1').change(function(e) {
      $('.purchase_estimate_date-asterisktypeofservice1').hide();
   });

   </script>
@endsection()