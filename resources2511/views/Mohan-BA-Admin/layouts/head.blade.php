	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="csrf-token" content="{{ csrf_token() }}" />
	<title>Admin | Do My Insurance</title>
	<link rel="icon" href="favicon.ico" type="image/x-icon" />	
   <link rel="apple-touch-icon" sizes="76x76" href="{{ s3_public_url('employee/img/favicon.png') }}"> 
   <link rel="icon" type="image/png" sizes="96x96" href="{{ s3_public_url('employee/img/favicon.png') }}">
 <link rel="stylesheet" href="{{ asset('public/admincss/css/bootstrap.min.css') }}">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ asset('public/admincss/css/font-awesome.min.css') }}">
  <!-- Ionicons -->
  @php
use Illuminate\Support\Facades\Auth;
@endphp

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/4.5.6/css/ionicons.min.css" integrity="sha512-0/rEDduZGrqo4riUlwqyuHDQzp2D1ZCgH/gFIfjMIL5az8so6ZiXyhf1Rg8i6xsjv+z/Ubc4tt1thLigEcu6Ug==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <!-- Theme style -->
  <link rel="stylesheet" href="{{ asset('public/admincss/css/AdminLTE.min.css') }}">

  <!-- AdminLTE Skins. Choose a skin from the css/skins
       folder instead of downloading all of them to reduce the load. -->
  <link rel="stylesheet" href="{{ asset('public/admincss/css/_all-skins.min.css') }}">
  <!-- Morris chart -->   
  <link rel="stylesheet" href="{{ asset('public/admincss/css/morris.css') }}">
  <!-- jvectormap --> 
  <link rel="stylesheet" href="{{ asset('public/admincss/css/jquery-jvectormap.css') }}">
   <link rel="stylesheet" href="{{ asset('public/admincss/css/dataTables.bootstrap.min.css') }}">

    <!-- <link rel="stylesheet" href="{{ asset('adminlte/maincustom.css') }}">  -->
   <!-- <link rel="stylesheet" type="text/css" href="{{ asset('adminlte/maincustom.php') }}"> -->
  <!-- Date Picker -->
<link rel="stylesheet" src="https://cdn.datatables.net/1.10.16/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="{{ asset('public/admincss/css/main.css') }}">

<script src="{{ asset('public/admincss/js/jquery.min.js') }}"></script>
<script src="{{ asset('public/admincss/js/jquery-ui.min.js') }}"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/css/select2.min.css" rel="stylesheet" />
  <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/js/select2.min.js"></script>

<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.js"></script>     
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.2/dist/additional-methods.js"></script>
<script src="{{ asset('public/admincss/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('public/admincss/js/adminlte.min.js') }}"></script>
<!-- Date Picker --> 
<link rel="stylesheet" href="{{ asset('public/adminlte/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css') }}">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="{{ asset('adminlte/bower_components/bootstrap-daterangepicker/daterangepicker.css') }}">
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.7.1/js/bootstrap-datepicker.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.7.1/locales/bootstrap-datepicker.es.min.js"></script>
<script src="{{ asset('public/admincss/ckeditor/ckeditor.js') }}"></script>

<script src="{{ asset('public/admincss/js/bootstrap-formhelpers.min.js') }}"></script>
<script src="{{ asset('public/admincss/js/jquery.dataTables.min.js') }}"></script>

<script src="{{ asset('public/admincss/js/dataTables.bootstrap.min.js') }}"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.print.min.js"></script>

<script type='text/javascript' src="{{ asset('public/admincss/js/jquery.maskedinput.js') }}"></script>

<script src="{{ asset('public/admincss/js/jquery.maskedinput.min.js') }}"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.10.6/moment.min.js"> </script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/moment-timezone/0.4.1/moment-timezone-with-data-2010-2020.min.js"> </script>

<style>
.form-control:not(select):active,.form-control:not(select):focus,.form-control:not(select):focus:active {background-color:rgb(255,250,205) !important;}
.panel-title > a {text-align: left;}
/*.modal-content{display: inline-block !important;}*/
.modal-body {display: inline-block;}
</style>
<script>
  $(function () {
    CKEDITOR.replace('editor1')
    $('#editor1').wysihtml5()
  })
  $(document).ready(function () {
  //called when key is pressed in textbox
  $(".quantity").keypress(function (e) {
     //if the letter is not digit then display error and don't type anything
     if (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57)) {
        //display error message
        $(".errmsg").html("Digits Only").show().fadeOut("slow");
               return false;
    }
   });
});
</script>
@extends('Mohan-BA-Admin.layouts.maincustom')
<style>
.card .card-footer {border-top: 1px solid #ddd;padding: 20px 0 0 0;margin-top: 10px;width: 100%;float: left;}
.card {display: inline-block;width: 100%;}
.dataTables_length {
    float: left;
}
</style>
@guest

@else


<?php 

$date= str_replace('/','-',Auth::User()->reset_date);
//echo "<pre>";print_r($date);die;
$remdays1=date_create($date);
//print_r($remdays1);die;
 $remdays = date("Y-m-d", strtotime($date));
$no1 = date('Y-m-d', strtotime('-3 days', strtotime($remdays)));
  $no2 = date('Y-m-d', strtotime('-2 days', strtotime($remdays)));
  $no3 = date('Y-m-d', strtotime('-1 days', strtotime($remdays)));
$no4 = date('Y-m-d', strtotime('-0 days', strtotime($remdays)));
$beforethreeday = strtotime($no1);
$enddate = strtotime($remdays);
$currentday = date('Y-m-d');
if($currentday==$no1 || $currentday==$no2 || $currentday==$no3) 
{
?>
<script type="text/javascript">
	$(document).ready(function(){
		//$("#myModal").modal('show');
	});
</script>
<div id="myModal" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Change Password</h4>
      </div>
      <div class="modal-body">
        <p><?php if($currentday==$no1){?>Please Change Your Password then Your Password Expired after 3 days<?php }?><?php if($currentday==$no2){?>Please Change Your Password then Your Password Expired after 2 days<?php }?><?php if($currentday==$no3){?>Please Change Your Password then Your Password Expired after 1 days<?php }?></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>
<?php 
}
elseif($currentday >= $no4)
{
?>
<style>
.modal-content {width: 700px;}
</style>

<script type="text/javascript">

</script>
<div id="myModal" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Change Password</h4>
      </div>
      <div class="modal-body">
 <form enctype='multipart/form-data' class="form-horizontal changepassword" 
action="{{route('profile.update', Auth::user()->id)}}" id="changepassword"  method="post">
                  {{csrf_field()}}  {{method_field('PATCH')}}
                  <div class="row">
                     <div class="col-md-12 col-sm-12 col-xs-12">
                        <div class="form-group {{ $errors->has('password') ? ' has-error' : '' }}">
                           <label class="control-label col-md-3">Old Password :</label>
                           <div class="col-md-8">
                              <input type="hidden" class="form-control" value="admin" id="admin" name="admin" > 
                              <input type="password" class="form-control" value="{{Auth::user()->newpassword}}" readonly id="password" name="password" > <input type="hidden" class="form-control" id="flag" value="@if(empty(Auth::user()->flag)) 1 @else {{Auth::user()->flag+1}} @endif" name="flag">	
                              @if ($errors->has('password'))
                              <span class="help-block">
                              <strong>{{ $errors->first('password') }}</strong>
                              </span>
                              @endif
                           </div>
                        </div>
                        <div class="form-group">
                           <label class="control-label col-md-3">New Password :</label>
                           <div class="col-md-8">
                              <input name="newpassword" type="password" id="newpassword" class="form-control" />
                              <div id="messages"></div>
  <div class="pwstrength_viewport_progress"></div>
                           </div>
                        </div>
                        <div class="form-group">
                           <label class="control-label col-md-3">Confirm Password :</label>
                           <div class="col-md-8">
                              <input name="cpassword" type="password" id="cpassword" class="form-control"/>
                           </div>
                        </div>
                        <div class="form-group  {{ $errors->has('resetdays') ? ' has-error' : '' }}">
                           <label class="control-label col-md-3">Reset Days :</label>
                           <div class="col-md-3">
                              <select name="resetdays" onchange="addday1(this)" id="resetdays" class="form-control">
                                 <option>Reset Days</option>                                    
                                 <option value="30" @if(Auth::user()->resetdays=='30') selected @endif>30</option>
                                 <option value="90" @if(Auth::user()->resetdays=='90') selected @endif>90</option>
                                 <option value="120" @if(Auth::user()->resetdays=='120') selected @endif>120</option>
                              </select>
                           
                           </div>
                           <label class="col-md-2">Reset Date :</label>
													<div class="col-md-3">
														<input type="text" name="reset_date" id="reset_date1" value="{{Auth::user()->reset_date}}" class="form-control reset_date" readonly="">
													</div>
                        </div>
                     </div>
                  </div>
                  <div class="card-footer">
                     <div class="row">
                       <center><div class="col-md-3"></div> <div class="col-md-6">
                           <button type="submit" class="btn btn-primary btn-success fsc-form-submit" style="">Save</button>
&nbsp&nbsp&nbsp&nbsp<a class="btn btn-danger icon-btn" href="{{url('Mohan-BA-Admin/profile')}}">Cancel</a> 
                        </div>
                    		<div class="col-md-3"></div> 
                		</center>
                     </div>
                  </div>
                  <br>
               </form>
      </div>
      
    </div>

  </div>
</div>

<script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-validator/0.4.5/js/bootstrapvalidator.min.js"></script>
<script>
   $.ajaxSetup({
       headers:
       {
           'X-CSRF-Token': $('input[name="_token"]').val()
       }
   });
   $(document).ready(function() {
   
   $('.changepassword').bootstrapValidator({        
           feedbackIcons: {
               valid: 'glyphicon glyphicon-ok',
               invalid: 'glyphicon glyphicon-remove',
               validating: 'glyphicon glyphicon-refresh'
           },
   		fields: {
   			newpassword: {
           	validators: {
               notEmpty: {
                   message: 'The password is required and cannot be empty'
               },
               regexp:
            	{
            
           	regexp: /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[$@$!%*?&])[A-Za-z\d$@$!%*?&]{8}/,
   
           	message: 'The password should contain Minimum 8 and Maximum 12 characters at least 1 Uppercase Alphabet, 1 Lowercase Alphabet, 1 Number and 1 Special Character:'
   	   		},
   	 
   				/*different: {
   					field: 'password',
   					message: 'The password cannot be the same as Current Password'
   				}*/

           	}
       	},
    			/*password: {
                   validators: {
                       notEmpty: {
                           message: 'Please Enter Your Current Password'
   					            },	
                       remote: {
                           message: 'The Password is not available',
                           
                           url: '{{ url('/getadminpassword1') }}',
                           data: {
                               type: 'password'
                           },
                           type: 'POST'
                       }																		
                   }
               },*/

               cpassword: {
                   validators: {  
   					notEmpty: {  
   						message: 'The confirm password is required and can\'t be empty'  
   					},  
   					identical: {  
   						field: 'newpassword',  
   						message: 'The password and its confirm are not the same'  
   					},  
   					/*different: {  
   						field: 'password',  
   						message: 'The password can\'t be the same as Old Password'  
   					}*/  
   				}  
               }
               }


           }).on('success.form.bv', function(e) {
               $('.changepassword').slideDown({ opacity: "show" }, "slow") // Do something ...
                   $('.changepassword').data('bootstrapValidator').resetForm();
               // Prevent form submission
               e.preventDefault();
               // Get the form instance
               var $form = $(e.target);
   
               // Get the BootstrapValidator instance
               var bv = $form.data('bootstrapValidator');
   
               // Use Ajax to submit form data
               $.post($form.attr('action'), $form.serialize(), function(result) {
                  // console.log(result);
               }, 'json');
           });
   });
</script>
<script> 
	function addday1(n) {

		if(n.value=='30'){
			var tt = 30;
		}
		else if(n.value=='90'){
			var tt = 90;
		}
		else if(n.value=='120'){
			var tt = 120;
		}

		var t = new Date(); 
		//var n = $("#resetdays").val(); 
		//alert(offset);
		t.setDate(t.getDate() + tt);
		var month = "0"+(t.getMonth()+1);
		var date = "0"+t.getDate();
		
		const monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "June","July", "Aug", "Sept", "Oct", "Nov", "Dec"];
		const d = new Date();
		
		month = month.slice(-2);
		date = date.slice(-2);
		//var date = date +"/"+month+"/"+t.getFullYear();
		var date = monthNames[t.getMonth()]+"-"+date+"-"+t.getFullYear();
		//alert(date);
		//show value to input box
		$("#reset_date1").val(date);
	}; 
</script>
<?php 
$date= Auth::User()->reset_date;

$remdays1=date_create($date);

if ($remdays1 !== false) {
    $remdays2 = $remdays1->format('d-m-Y H:i:s');
} else {
    $remdays2 = null; // or handle error
}

$remdays = date("Y-m-d", strtotime($remdays2));

$no1 = date('Y-m-d', strtotime('-3 days', strtotime($remdays)));
$no2 = date('Y-m-d', strtotime('-2 days', strtotime($remdays)));
$no3 = date('Y-m-d', strtotime('-1 days', strtotime($remdays)));
$no4 = date('Y-m-d', strtotime('-0 days', strtotime($remdays)));
$beforethreeday = strtotime($no1);
$enddate = strtotime($remdays);
$currentday = date('Y-m-d');
if($currentday==$no1 || $currentday==$no2 || $currentday==$no3) 
{
?>

<script>
//alert();
$(window).load(function(){        
   $('#myModal').modal('show');
}); 
</script>

<div id="myModal" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Change Password</h4>
      </div>
      <div class="modal-body">
        <p><?php if($currentday==$no1){?>Please Change Your Password then Your Password Expired after 3 days<?php }?><?php if($currentday==$no2){?>Please Change Your Password then Your Password Expired after 2 days<?php }?><?php if($currentday==$no3){?>Please Change Your Password then Your Password Expired after 1 days<?php }?></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>

<?php 
}
elseif($currentday >= $no4)
{
?>
<style>
.modal-content {width: 700px;}
</style>

<script type="text/javascript">

</script>
<div id="myModal" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Change Password</h4>
      </div>
      <div class="modal-body">
	   <form enctype='multipart/form-data' class="form-horizontal changepassword" 
action="{{route('profile.update', Auth::user()->id)}}" id="changepassword"  method="post">
                  {{csrf_field()}}  {{method_field('PATCH')}}
                  <div class="row">
                     <div class="col-md-12 col-sm-12 col-xs-12">
                        <div class="form-group {{ $errors->has('password') ? ' has-error' : '' }}">
                           <label class="control-label col-md-3">Old Password :</label>
                           <div class="col-md-6">
                              <input type="password" class="form-control" id="password" name="password"> <input type="hidden" class="form-control" id="flag" value="@if(empty(Auth::user()->flag)) 1 @else {{Auth::user()->flag+1}} @endif" name="flag">	
                              @if ($errors->has('password'))
                              <span class="help-block">
                              <strong>{{ $errors->first('password') }}</strong>
                              </span>
                              @endif
                           </div>
                        </div>
                        <div class="form-group">
                           <label class="control-label col-md-3">New Password :</label>
                           <div class="col-md-6">
                              <input name="newpassword" type="password" id="newpassword" class="form-control" />
                              <div id="messages"></div>
  <div class="pwstrength_viewport_progress"></div>
                           </div>
                        </div>
                        <div class="form-group">
                           <label class="control-label col-md-3">Confirm Password :</label>
                           <div class="col-md-6">
                              <input name="cpassword" type="password" id="cpassword" class="form-control"/>
                           </div>
                        </div>
                        <div class="form-group  {{ $errors->has('resetdays') ? ' has-error' : '' }}">
                           <label class="control-label col-md-3">Reset Days :</label>
                           <div class="col-md-3">
                              <select name="resetdays" value="" id="resetdays" class="form-control">
                                 <option>Reset Days</option>                             
                                 <option value="30" @if(Auth::user()->resetdays=='30') selected @endif>30</option>
                                 <option value="90" @if(Auth::user()->resetdays=='90') selected @endif>90</option>
                                 <option value="120" @if(Auth::user()->resetdays=='120') selected @endif>120</option>
                              </select>
                              @if ($errors->has('resetdays'))
                              <span class="help-block">
                              <strong>{{ $errors->first('resetdays') }}</strong>
                              </span>
                              @endif
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="card-footer">
                     <div class="row">
                       <center> <div class="col-md-9">
                           <button type="submit" class="btn btn-primary btn-success fsc-form-submit" style="">Save</button>
&nbsp&nbsp&nbsp&nbsp<a class="btn btn-danger icon-btn" href="{{url('Mohan-BA-Admin/profile')}}">Cancel</a> 
                        </div></center>
                     </div>
                  </div>
                  <br>
               </form>
      </div>
    </div>
  </div>
</div>
<script>
   $.ajaxSetup({
       headers:
       {
           'X-CSRF-Token': $('input[name="_token"]').val()
       }
   });
   $(document).ready(function() {
   $('.changepassword').bootstrapValidator({        
           feedbackIcons: {
               valid: 'glyphicon glyphicon-ok',
               invalid: 'glyphicon glyphicon-remove',
               validating: 'glyphicon glyphicon-refresh'
           },
   		fields: {
   			newpassword: {
           	validators: {
               notEmpty: {
                   message: 'The password is required and cannot be empty'
               },
               regexp:
            	{
           	regexp: /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[$@$!%*?&])[A-Za-z\d$@$!%*?&]{8}/,
           	message: 'The password should contain Minimum 8 and Maximum 12 characters at least 1 Uppercase Alphabet, 1 Lowercase Alphabet, 1 Number and 1 Special Character:'
   	   		},
   	 
   				/*different: {
   					field: 'password',
   					message: 'The password cannot be the same as Current Password'
   				}*/
           	}
       	},
    			/*password: {
                   validators: {
                       notEmpty: {
                           message: 'Please Enter Your Current Password'
   					},	
                       remote: {
                           message: 'The Password is not available',
                         
                           url: '{{ url('/admincheck') }}',
                           data: {
                               type: 'password'
                           },
                           type: 'POST'
                       }																		
                   }
               },*/
               cpassword: {
                   validators: {  
   					notEmpty: {  
   						message: 'The confirm password is required and can\'t be empty'  
   					},  
   					identical: {  
   						field: 'newpassword',  
   						message: 'The password and its confirm are not the same'  
   					},  
   					/*different: {  
   						field: 'password',  
   						message: 'The password can\'t be the same as Old Password'  
   					}*/  
   				}  
               }
               }
           }).on('success.form.bv', function(e) {
               $('.changepassword').slideDown({ opacity: "show" }, "slow") // Do something ...
                   $('.changepassword').data('bootstrapValidator').resetForm();
               // Prevent form submission
               e.preventDefault();
               // Get the form instance
               var $form = $(e.target);
               // Get the BootstrapValidator instance
               var bv = $form.data('bootstrapValidator');
               // Use Ajax to submit form data
               $.post($form.attr('action'), $form.serialize(), function(result) {
                  // console.log(result);
               }, 'json');
           });
   });
</script>
<?php 
}
?>
<?php 
}
?>
@endguest


<!-- Menu Active Script -->
<script type="text/javascript">
$(document).ready(function(){
	var url = window.location;

// for sidebar menu but not for treeview submenu
$('ul.nav a').filter(function() {
    return this.href == url;
}).parent().siblings().removeClass('active').end().addClass('active');

// for treeview which is like a submenu
$('ul.treeview-menu a').filter(function() {
    return this.href == url;
}).parentsUntil(".sidebar-menu > .treeview-menu").siblings().removeClass('active').end().addClass('active');
$('')

});

</script>