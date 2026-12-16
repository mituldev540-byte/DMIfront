@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
<!-- MAIN -->
<style type="text/css">
      .form-control:active,.form-control:focus,.form-control:focus:active {background-color:rgb(255,250,205) !important;}

    .has-error .form-control {
        border-color: #fb3b37;
    }
    .has-error .help-block {
       color: #fb3b37;
    }
    .error{
        color: #fb3b37 !important;
        font-weight: 700 !important;
        text-align: left !important;
    }
    .error.form-control {
        border-color: #fb3b37;
    }
    .Req_S{
        color:red;
        }
</style>
    <section class="content-header">
      <h1>Add New Agent / Agency</h1>
    </section>
      <div class="main">
         <!-- MAIN CONTENT -->
         <div class="main-content">
            <div class="container-fluid">
               <div class="panel">
                  <div class="panel-body">
                     <div class="panel-body-form">
                        <form method="post" class="" id="saveAgent" action="{{route('agent.store')}}" enctype="multipart/form-data">
                           {{csrf_field()}} 
                           <div class="col-md-12">
                              
                              <div class="form-tab {{ $errors->has('agent_id') ? ' has-error' : '' }}">
                                 <label class="col-md-3">Role : <span class="star-required">&nbsp;&nbsp;</span></label>
                                 <div class="col-md-7">
                                    <div class="row">
                                       <div class="col-md-4">
                                          <label class="fancy-radio">
                                             <input  value="Agent" checked id="type" name="type" type="radio" onclick="show2();">
                                             <span><i></i>Agent</span>
                                          </label>
                                       </div>
                                       <div class="col-md-4">
                                          <label class="fancy-radio">
                                             <input value="Agency" id="type" name="type" type="radio" onclick="show1();">
                                             <span><i></i>Agency</span>
                                          </label>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              
                              <div class="form-tab {{ $errors->has('agent_id') ? ' has-error' : '' }}">
                                 <label class="col-md-3">
                           <span id="div1">Agent ID :</span>  <span id="div2" style="display:none"> Agency ID :</span> </label>
                                 <div class="col-md-7">
                                    <div class="row">
                                       <div class="div-flex">
                                          <div class="col-md-5">
                                             <input type="text" class="form-control" id="agent_id" name="agent_id" placeholder="DMI-AG-{{$next_agent_suggestion}}" value="DMI-AG-{{$next_agent_suggestion}}">
                                          </div>
                                          <div id="email_status"></div>
                                          @if ($errors->has('agent_id'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('agent_id') }}</strong>
                                          </span>
                                          @endif
                                          <div class="agentIDError col-md-7" role="alert" style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;"></div>
                                       </div>
                                    </div>
                                 </div>
                              </div>

                              
                              <div class="form-tab agent_fields">
                                 <label class="col-md-3">Name :</label>
                                 <div class="col-md-7">
                                    <div class="row">
                                        <div class="col-md-2">
													   
														<select name="typename" id="typename" class="form-control">
																<option value="mr">Mr.</option>
																<option value="mrs">Mrs.</option>
																<option value="miss">Miss.</option>
															</select>
											
													</div>
                                       <div class="col-md-4 {{ $errors->has('fname') ? ' has-error' : '' }}">
                                          <input type="text" name="fname" id="fname" class="form-control" placeholder="First Name">
                                          @if ($errors->has('fname'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('fname') }}</strong>
                                          </span>
                                          @endif
                                       </div>
                                       <div class="col-md-2 ">
                                          <input type="text" name="mname" id="mname" class="form-control" placeholder="M" maxlength="1">
                                         
                                       </div>
                                       <div class="col-md-4 {{ $errors->has('lname') ? ' has-error' : '' }}">
                                          <input type="text" name="lname" id="lname" class="form-control" placeholder="Last Name">
                                          @if ($errors->has('lname'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('lname') }}</strong>
                                          </span>
                                          @endif
                                       </div>
                                    </div>
                                 </div>
                                 <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                              </div>

                              <div class="form-tab agency_fields {{ $errors->has('company_name') ? ' has-error' : '' }}" style="display:none">
                                 <label class="col-md-3">Company Name : <small>(Legal Name)</small></label>
                                 <div class="col-md-7">
                                    <input type="text" class="form-control" name="company_name" placeholder="Company Name" required>
                                    @if ($errors->has('company_name'))
                                    <span class="help-block">
                                       <strong>{{ $errors->first('company_name') }}</strong>
                                    </span>
                                    @endif
                                 </div>
                                 <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                              </div>

                              <div class="form-tab agency_fields {{ $errors->has('agency_name') ? ' has-error' : '' }}" style="display:none">
                                 <label class="col-md-3">Business Name :<small>(DBA)</small></label>
                                 <div class="col-md-7">
                                    <input type="text"  class="form-control" name="agency_name" placeholder="Business Name" >
                                    @if ($errors->has('agency_name'))
                                    <span class="help-block">
                                       <strong>{{ $errors->first('agency_name') }}</strong>
                                    </span>
                                    @endif
                                 </div>
                              </div>
                              
                              <div class="form-tab {{ $errors->has('address1') ? ' has-error' : '' }}">
                                 <label class="col-md-3">Address 1 :</label>
                                 <div class="col-md-7">
                                    <textarea class="form-control" rows="1" id="address1" name="address1" placeholder="Address 1"></textarea>
                                       @if ($errors->has('address1'))
                                       <span class="help-block">
                                       <strong>{{ $errors->first('address1') }}</strong>
                                       </span>
                                       @endif
                                 </div>
                                 <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                              </div>
                              
                              <div class="form-tab">
                                 <label class="col-md-3">Address 2 : <span class="star-required">&nbsp;&nbsp;</span></label>
                                 <div class="col-md-7">
                                    <textarea class="form-control" rows="1" id="address2" name="address2" placeholder="Address 2"></textarea>
                                       @if ($errors->has('address2'))
                                       <span class="help-block">
                                       <strong>{{ $errors->first('address2') }}</strong>
                                       </span>
                                       @endif
                                 </div>
                              </div>
                              <div class="form-tab {{ $errors->has('country') ? ' has-error' : '' }}">
                                 <label class="col-md-3">Country :</label>
                                 <div class="col-md-7">
                                    <div class="row">
                                       <div class="col-md-4">
                                          <select name="country" id="countries_states1" data-country="USA"  class="form-control bfh-countries countryId" placeholder="Country">
                                            
                                          </select>
                                          @if ($errors->has('country'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('country') }}</strong>
                                          </span>
                                          @endif
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <div class="form-tab {{ $errors->has('city') ? ' has-error' : '' }}{{ $errors->has('state') ? ' has-error' : '' }}{{ $errors->has('zip') ? ' has-error' : '' }}">
                                 <label class="col-md-3">City / State / Zip :</label>
                                 <div class="col-md-7">
                                    <div class="row"> 
                                       <div class="col-md-4 {{ $errors->has('city') ? ' has-error' : '' }}">
                                          <input type="text" name="city" id="city" class="form-control" placeholder="City" >
                                          @if ($errors->has('city'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('city') }}</strong>
                                          </span>
                                          @endif
                                       </div>
                                       <div class="col-md-4">
                                       <select id="state" name="state"  class="form-control bfh-states" data-country="countries_states1">
                                            
                                          </select>
                                          @if ($errors->has('state'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('state') }}</strong>
                                          </span>
                                          @endif
                                       </div>

                                       <div class="col-md-4 {{ $errors->has('zip') ? ' has-error' : '' }}">
                                          <input type="text" id="zip" name='zip' class="form-control" placeholder="Zip" >
                                          @if ($errors->has('zip'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('zip') }}</strong>
                                          </span>
                                          @endif
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              
                              
                              
                              <div class="form-tab {{ $errors->has('telephone1') ? ' has-error' : '' }} {{ $errors->has('telephone_type1') ? ' has-error' : '' }}">
                                 <label class="col-md-3">Telephone  1 :</label>
                                 <div class="col-md-7">
                                    <div class="row">
                                       <div class="col-md-4">
                                          <input type="text" class="form-control" data-country="countries_states1" name="telephone1" id="telephone1" placeholder="Telephone No" onkeypress="return isNumberKey(event)">
                                          @if ($errors->has('telephone1'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('telephone1') }}</strong>
                                          </span>
                                          @endif
                                       </div>
                                       <div class="col-md-4">
                                          <select name="telephone_type1" id="telephone_type1" class="form-control" placeholder="">
                                                <option value='Mobile' selected>Mobile</option>
                                                <option value='Home'>Home</option>
                                                <option value='Work'>Work</option>
                                                <option value='Office'>Office</option>
                                                <option value='Other'>Other</option>
                                          </select>
                                          @if ($errors->has('telephone_type1'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('telephone_type1') }}</strong>
                                          </span>
                                          @endif
                                       </div>
                                       <div class="col-md-4">
                                          <input type="text" onkeypress="return isNumberKey(event)" class="form-control" id="ext1" readOnly  name='ext1' placeholder="Extension" >
                                       </div>
                                    </div>
                                 </div>
                                 <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                              </div>
                              
                              <div class="form-tab {{ $errors->has('telephone2') ? ' has-error' : '' }} {{ $errors->has('telephone_type2') ? ' has-error' : '' }}">
                                 <label class="col-md-3">Telephone 2 : <span class="star-required">&nbsp;&nbsp;</span></label>
                                 <div class="col-md-7">
                                    <div class="row">
                                       <div class="col-md-4">
                                          <input type="text" class="form-control" onkeypress="return isNumberKey(event)" data-country="countries_states1" name="telephone2" id="telephone2" placeholder="Telephone No" >
                                          @if ($errors->has('telephone2'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('telephone2') }}</strong>
                                          </span>
                                          @endif
                                       </div>
                                       <div class="col-md-4">
                                          <select name="telephone_type2" id="telephone_type2" class="form-control" placeholder="">
                                                <option value='Mobile'>Mobile</option>
                                                <option value='Home'>Home</option>
                                                <option value='Work'>Work</option>
                                                <option value='Office'>Office</option>
                                                <option value='Other'>Other</option>
                                          </select>
                                          @if ($errors->has('telephone_type2'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('telephone_type2') }}</strong>
                                          </span>
                                          @endif
                                       </div>
                                       <div class="col-md-4">
                                          <input type="text" onkeypress="return isNumberKey(event)" class="form-control" id="ext2" readOnly  name='ext2' placeholder="Extension" >
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              
                                  <div class="form-tab {{ $errors->has('fax') ? ' has-error' : '' }}">
                                 <label class="col-md-3">Fax : <span class="star-required">&nbsp;&nbsp;</span></label>
                                 <div class="col-md-7">
                                    <div class="row">
                                       <div class="col-md-4">
                                          <input type="text" class="form-control" data-country="countries_states1" name="fax" id="fax" placeholder="fax" onkeypress="return isNumberKey(event)">
                                          @if ($errors->has('fax'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('fax') }}</strong>
                                          </span>
                                          @endif
                                       </div>
                                      
                                    </div>
                                 </div>
                              </div>
                              
                              <div class="form-tab {{ $errors->has('email') ? ' has-error' : '' }}">
                                 <label class="col-md-3">Email :</label>
                                 <div class="col-md-7">
                                    <div class="row">
                                       <div class="col-md-8">
                                          <input type="text" class="form-control" id="email" name="email" placeholder="Email" >
                                          @if ($errors->has('email'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('email') }}</strong>
                                          </span>
                                          @endif
                                          <div class="emailError" role="alert" style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;"></div>
                                       </div>
                                       <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                                    </div>
                                 </div>
                              </div>
                              
                              <div class="form-tab">
                                	<div class="col-md-7 col-md-offset-3">
                                		<div class="row">
                                			<div class="col-md-3">
                                				<button type="submit" class="btn_new_save">Save</button>
                                			</div>
                                			<div class="col-md-3">
                                				<a href='{{url('/Ganesh-Admin/agent')}}' class="btn_new_cancel" > Cancel </a>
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


<script type="text/javascript">
function checkemail1()
{
 var email=document.getElementById("email").value;
   //alert(client_id);
 if(email)
 {
  $.ajax({
  type: 'get',
  url: '{!!URL::to('/getemail')!!}',
  data: {
   email:email,
  },
  success: function (response) {
   $( '#email_status1').html(response);
   if(response=="OK")   
   {
    return true;  
   }
   else
   {
    return false; 
   }
  }
  });
 }
 else
 {
  $( '#email_status1' ).html("");
  return false;
 }
}

function checkall1()
{
 var emailhtml=document.getElementById("email_status1").innerHTML;

 if((emailhtml)=="OK")
 {
  return true;
 }
 else
 {
  return false;
 }
}

</script>


<script>
   $('#agent_id').mask('DMI-AG-9999');
   $("#telephone1").mask("(999) 999-9999");
   $("#telephone2").mask("(999) 999-9999");
   $("#fax").mask("(999) 999-9999");
   $(".ext").mask("99999");
   $("#zip").mask("99999");
   $("#mobile_no").mask("(999) 999-9999");
</script>


<script>
var dat2 = $('#ext1').val();
$('#telephone_type1').on('change', function() {
if(this.value=='Office')
{
document.getElementById('ext1').removeAttribute('readonly');
$('#ext1').val();
}
else
{
document.getElementById('ext1').readOnly =true;
  $('#ext1').val('');
}
})
</script>
<script>
var dat2 = $('#ext2').val();
$('#telephone_type2').on('change', function() {
if(this.value=='Office')
{
document.getElementById('ext2').removeAttribute('readonly');
$('#ext2').val();
}
else
{
document.getElementById('ext2').readOnly =true;
  $('#ext2').val('');
}
})
</script>
      

<script>
function show1(){ 
   document.getElementById('div1').style.display ='none';
   document.getElementById('div2').style.display ='block';
   $('#agent_id').mask('DMI-AGC-9999');
   $('#agent_id').attr('placeholder','DMI-AGC-0000');
   $('.agency_fields').show();
   $('.agent_fields').hide();
}

function show2(){
  document.getElementById('div1').style.display = 'block';
  document.getElementById('div2').style.display ='none';
  $('#agent_id').mask('DMI-AG-9999');
  $('.agency_fields').hide();
  $('.agent_fields').show();
  $('#agent_id').attr('placeholder','DMI-AG-0000');
}
</script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.js"></script>     
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.2/dist/additional-methods.js"></script>
<script type="text/javascript">

$(document).ready(function()
{
    $('#countries_states1').val('USA');
    $('#countries_states1').trigger('change');
     $('#saveAgent').validate({ // initialize the plugin
        rules: {
            agent_id: {
                required: true,
                remote: function(){
                        var agent_id = $('#agent_id').val();
                        if(agent_id != ''){
                            $.ajaxSetup({
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                }
                            });
                            $.ajax({
                                type: "POST",
                                url: "{{route('agent.uniqueIDValidation')}}",
                                data: {
                                    agent_id:agent_id,
                                },
                                dataType: "json",
                                success: function (result, status, xhr) {
                                    if(result['agent_id'] == agent_id){
                                       var type = $('#type').val();
                                       
                                        $('.agentIDError').text('The '+type+' ID has already been taken.').show();  
                                        $(':button[type="submit"]').prop('disabled', true);
                                    }
                                    else{
                                        $('.agentIDError').text('').hide();  
                                        $(':button[type="submit"]').prop('disabled', false);
                                    }

                                },
                            });
                        }
                    },
            },
            fname: {
                required: true,
            },
            lname:{
                required : true,
            },
            address1:{
                required : true,
            },
            city:{
                required : true,
            },
            state:{
                required : true,
            },
            zip:{
                required : true,
            },
            telephone1:{
                required : true,
            },
            email:{
                required : true,
                email: true,
                remote: function(){
                        var email = $('#email').val();
                        if(email != ''){
                            $.ajaxSetup({
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                }
                            });
                            $.ajax({
                                type: "POST",
                                url: "{{route('agent.emailValidation')}}",
                                data: {
                                    email:email,
                                },
                                dataType: "json",
                                success: function (result, status, xhr) {
                                    if(result['email'] == email){
                                        $('.emailError').text('The email has already been taken.').show();  
                                        $(':button[type="submit"]').prop('disabled', true);
                                    }
                                    else{
                                        $('.emailError').text('').hide();  
                                        $(':button[type="submit"]').prop('disabled', false);
                                    }

                                },
                            });
                        }
                    },
            },
        },
        messages: {
            agent_id:{
                required : "This field is required.",
            },
            fname:{
                required : "This field is required.",
            },
            lname:{
                required : "This field is required.",
            },
            address1:{
                required : "This field is required.",
            },
            city:{
                required : "This field is required.",
            },
            state:{
                required : "This field is required.",
            },
            zip:{
                required : "This field is required.",
            },
            telephone1:{
                required : "This field is required.",
                pattern: "Please enter numbers only",
            },
            telephone2:{
                pattern: "Please enter numbers only",
            },
            fax:{
                pattern: "Please enter numbers only",
            },
            email:{
                required : "This field is required.",
            },
        },
        errorPlacement: function (error, element) {
            if(element.hasClass('select2') && element.next('.select2-container').length) {
               error.insertAfter(element.next('.select2-container'));
            } else if (element.parent('.input-group').length) {
               error.insertAfter(element.parent());
            }
            else if (element.prop('type') === 'radio' && element.parent('.radio-inline').length) {
               error.insertAfter(element.parent().parent());
            }
            else if (element.prop('type') === 'checkbox' || element.prop('type') === 'radio') {
               error.appendTo(element.parent().parent());
            }
            else {
               error.insertAfter(element);
            }
            $(element).parent().parent().find('.Req_S').show();
         }
    });

    $('input').on('keyup',function() {
      var input = $(this).val();
      var name = $(this).attr('name');
      // alert(name);
      if(input)
      {
         if(name == 'city' || name == 'state' || name == 'zip')
         {
            var city = $('#city').val();
            var state = $('#state').val();
            var zip = $('#zip').val();
            if(city !== '' && state !== '' && zip !== '')
            {
               $(this).parent().parent().parent().parent().find('.Req_S').hide();
            }
            else
            {
               $(this).parent().parent().parent().parent().find('.Req_S').show();
            }
         }
         else if(name == 'fname' || name == 'lname')
         {
            var fname = $('#fname').val();
            var lname = $('#lname').val();
            if(fname !== '' && lname !== '')
            {
               $(this).parent().parent().parent().parent().find('.Req_S').hide();
            }
            else
            {
               $(this).parent().parent().parent().parent().find('.Req_S').show();
            }
         }
         else if(name == 'telephone1')
         {
            var telephone1 = $('#telephone1').val();
            var telephone_type1 = $('#telephone_type1').val();
            if(telephone1 !== '' && telephone_type1 !== '')
            {
               $(this).parent().parent().parent().parent().find('.Req_S').hide();
            }
            else
            {
               $(this).parent().parent().parent().parent().find('.Req_S').show();
            }
         }
         else if(name == 'email')
         {
           var email = $('#email').val();
           if(email !== '')
           {
               $(this).parent().parent().parent().parent().find('.Req_S').hide();
           }
           else
            {
               $(this).parent().parent().parent().parent().find('.Req_S').show();
            }
         }
         else
         {
            $(this).parent().parent().find('.Req_S').hide();
         }
      }
      else
      {
         if(name == 'city' || name == 'state' || name == 'zip' || name == 'telephone1' || name == 'telephone_type1' || name == 'fname' || name == 'lname')
         {
            $(this).parent().parent().parent().parent().find('.Req_S').show();
         }
         else
         {
            $(this).parent().parent().find('.Req_S').show();
         }
      }
   });
   $('textarea').on('keyup',function() {
      var input = $(this).val();
      if(input)
      {
         $(this).parent().parent().find('.Req_S').hide();
      }
      else
      {
         $(this).parent().parent().find('.Req_S').show();
      }
   });
   $('#telephone1').on('change',function() {
      var telephone1 = $('#telephone1').val();
      var telephone_type1 = $('#telephone_type1').val();
      if(telephone1 !== '' && telephone_type1 !== '')
      {
         $(this).parent().parent().parent().parent().find('.Req_S').hide();
      }
      else
      {
         $(this).parent().parent().parent().parent().find('.Req_S').show();
      }
   });
   $('select').on('change',function() {
      var input = $(this).val();
      var name = $(this).attr('name');
      if(input)
      {
         if(name == 'state')
         {
            var city = $('#city').val();
            var state = $('#state').val();
            var zip = $('#zip').val();
            if(city !== '' && state !== '' && zip !== '')
            {
               $(this).parent().parent().parent().parent().find('.Req_S').hide();
            }
            else
            {
               $(this).parent().parent().parent().parent().find('.Req_S').show();
            }
         }
         else if(name == 'telephone_type1')
         {
            var telephone1 = $('#telephone1').val();
            var telephone_type1 = $('#telephone_type1').val();
            var ext1 = $('#ext1').val();
            // alert(telephone_type1);
            if(telephone_type1 == 'Office')
            {
               if(telephone1 !== '' && telephone_type1 !== '')
               {
                  $(this).parent().parent().parent().parent().find('.Req_S').hide();
               }
               else
               {
                  $(this).parent().parent().parent().parent().find('.Req_S').show();
               }
            }
            else
            {
               if(telephone1 !== '' && telephone_type1 !== '')
               {
                  $(this).parent().parent().parent().parent().find('.Req_S').hide();
               }
               else
               {
                  $(this).parent().parent().parent().parent().find('.Req_S').show();
               }
            }
         }
         else
         {
            $(this).parent().parent().find('.Req_S').hide();
         }
      }
      else
      {
         if(name == 'state' || name == 'telephone_type1')
         {
            $(this).parent().parent().parent().parent().find('.Req_S').show();
         }
         else
         {
            $(this).parent().parent().find('.Req_S').show();
         }
      }
   });
    
//    $(".telephone1").keyup(function(){
//        var text = $("#telephone1").val();
//        if(!$.isNumeric(text)){
//            $('.telError').text('Please enter numbers only.').show();  
//            $(':button[type="submit"]').prop('disabled', true);
//         }else{
//            $('.telError').text('').hide();  
//            $(':button[type="submit"]').prop('disabled', false);
//        }
//    });
   	$(document).on('change','.countryId', function()
   	{
       var id = $(this).val();
       if(id=='USA')
       {
            $(".phone").mask("(999)-999-9999");
       
            $("#telephone1").mask("(999)-999-9999");
            $("#telephone2").mask("(999)-999-9999");
       
            $("#fax").mask("(999)-999-9999");
            $("#zip").mask("99999");
         
       }
       else if(id=='IND')
       {
            $("#telephone1").mask("99999 99999");
            $("#telephone2").mask("99999 99999");
       
            $("#fax").mask("99999 99999");
            $("#zip").mask("999999");
       }
   });
 });
 $("input[name='telephone1']").keyup(function() {
    $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));
    });
    $("input[name='telephone2']").keyup(function() {
    $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));
    });
    $("input[name='fax']").keyup(function() {
    $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));
    });
</script>
@endsection()

