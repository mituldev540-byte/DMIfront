@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
<!-- MAIN -->
<style type="text/css">
.has-error .form-control {
    border-color: #fb3b37;
}
.has-error .help-block {
   color: #fb3b37;
}

</style>
 <section class="content-header">
      <h1>Add Employee / User</h1>
    </section>
      <div class="content">
         <!-- MAIN CONTENT -->
         <div class="">
   
               <div class="panel">
                 
                  <div class="panel-body">
                     <div class="panel-body-form">
                        <form method="post" class="" id="" action="{{route('employee.store')}}" enctype="multipart/form-data">
                           {{csrf_field()}} 
                           <div class="col-md-12">
                              
                              <div class="form-tab {{ $errors->has('employee_id') ? ' has-error' : '' }}">
                                 <label class="col-md-3">Role :</label>
                                 <div class="col-md-7">
									<div class="row">
										<div class="col-md-4">
											<label class="fancy-radio">
												<input name="type" value="employee" id="employee" type="radio" onclick="show2();">
												<span><i></i>Employee</span>
											</label>
										</div>
										<div class="col-md-4">
											<label class="fancy-radio">
												<input name="type" value="User" id="user" type="radio" onclick="show1();">
												<span><i></i>User</span>
											</label>
										</div>
									</div>
                                 </div>
                              </div>
                              
                              <div class="form-tab {{ $errors->has('employee_id') ? ' has-error' : '' }}">
                                 <label class="col-md-3">
                           <span id="div1">Employee ID :</span>  <span id="div2" style="display:none"> User ID :</span> </label>
                                 <div class="col-md-7">
                                    <div class="row">
                                       <div class="col-md-4">
                                          <input type="text" class="form-control" placeholder="ID" id="employee_id" name="employee_id">
                                          <div id="email_status"></div>
                                          @if ($errors->has('employee_id'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('employee_id') }}</strong>
                                          </span>
                                          @endif
                                       </div>
                                    </div>
                                 </div>
                              </div>

                              <!--<div class="form-tab {{ $errors->has('employee_id') ? ' has-error' : '' }}" id="div1" style="display:none">
                                 <label class="col-md-3">Employee ID :</label>
                                 <div class="col-md-7">
                                    <div class="row">
                                       <div class="col-md-4">
                                          <input type="text" class="form-control" placeholder="Employee ID" id="employee_id" name="employee_id">
                                          <div id="email_status"></div>
                                          @if ($errors->has('employee_id'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('employee_id') }}</strong>
                                          </span>
                                          @endif
                                       </div>
                                    </div>
                                 </div>
                              </div>-->
                              
                              <div class="form-tab">
                                 <label class="col-md-3">Name :</label>
                                 <div class="col-md-7">
                                    <div class="row">
                                       <div class="col-md-4 {{ $errors->has('fname') ? ' has-error' : '' }}">
                                          <input type="text" name="fname" class="form-control" placeholder="First Name">
                                          @if ($errors->has('fname'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('fname') }}</strong>
                                          </span>
                                          @endif
                                       </div>
                                       <div class="col-md-4 {{ $errors->has('mname') ? ' has-error' : '' }}">
                                          <input type="text" name="mname" class="form-control" placeholder="Middle">
                                          @if ($errors->has('mname'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('mname') }}</strong>
                                          </span>
                                          @endif
                                       </div>
                                       <div class="col-md-4 {{ $errors->has('lname') ? ' has-error' : '' }}">
                                          <input type="text" name="lname" class="form-control" placeholder="Last Name">
                                          @if ($errors->has('lname'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('lname') }}</strong>
                                          </span>
                                          @endif
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              
                              <div class="form-tab {{ $errors->has('address1') ? ' has-error' : '' }}">
                                 <label class="col-md-3">Address 1 :</label>
                                 <div class="col-md-7">
                                    <textarea class="form-control" rows="1" id="address1" name="address1" placeholder="Address 1"> </textarea>
                                       @if ($errors->has('address1'))
                                       <span class="help-block">
                                       <strong>{{ $errors->first('address1') }}</strong>
                                       </span>
                                       @endif
                                 </div>
                              </div>
                              
                              <div class="form-tab">
                                 <label class="col-md-3">Address 2 :</label>
                                 <div class="col-md-7">
                                    <textarea class="form-control" rows="1" id="address2" name="address2" placeholder="Address 2"> </textarea>
                                       @if ($errors->has('address2'))
                                       <span class="help-block">
                                       <strong>{{ $errors->first('address2') }}</strong>
                                       </span>
                                       @endif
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
                                       <select id="state" name="state" class="form-control" >
                                             <option value="">State</option>
                                             <option value="AK">AK</option>
                                             <option value="AS">AS</option>
                                             <option value="AZ">AZ</option>
                                             <option value="AR">AR</option>
                                             <option value="CA">CA</option>
                                             <option value="CO">CO</option>
                                             <option value="CT">CT</option>
                                             <option value="DE">DE</option>
                                             <option value="DC">DC</option>
                                             <option value="FM">FM</option>
                                             <option value="FL">FL</option>
                                             <option value="GA">GA</option>
                                             <option value="GU">GU</option>
                                             <option value="HI">HI</option>
                                             <option value="ID">ID</option>
                                             <option value="IL">IL</option>
                                             <option value="IN">IN</option>
                                             <option value="IA">IA</option>
                                             <option value="KS">KS</option>
                                             <option value="KY">KY</option>
                                             <option value="LA">LA</option>
                                             <option value="ME">ME</option>
                                             <option value="MH">MH</option>
                                             <option value="MD">MD</option>
                                             <option value="MA">MA</option>
                                             <option value="MI">MI</option>
                                             <option value="MN">MN</option>
                                             <option value="MS">MS</option>
                                             <option value="MO">MO</option>
                                             <option value="MT">MT</option>
                                             <option value="NE">NE</option>
                                             <option value="NV">NV</option>
                                             <option value="NH">NH</option>
                                             <option value="NJ">NJ</option>
                                             <option value="NM">NM</option>
                                             <option value="NY">NY</option>
                                             <option value="NC">NC</option>
                                             <option value="ND">ND</option>
                                             <option value="MP">MP</option>
                                             <option value="OH">OH</option>
                                             <option value="OK">OK</option>
                                             <option value="OR">OR</option>
                                             <option value="PW">PW</option>
                                             <option value="PA">PA</option>
                                             <option value="PR">PR</option>
                                             <option value="RI">RI</option>
                                             <option value="SC">SC</option>
                                             <option value="SD">SD</option>
                                             <option value="TN">TN</option>
                                             <option value="TX">TX</option>
                                             <option value="UT">UT</option>
                                             <option value="VT">VT</option>
                                             <option value="VI">VI</option>
                                             <option value="VA">VA</option>
                                             <option value="WA">WA</option>
                                             <option value="WV">WV</option>
                                             <option value="WI">WI</option>
                                             <option value="WY">WY</option>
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
                              
                              <div class="form-tab {{ $errors->has('country') ? ' has-error' : '' }}">
                                 <label class="col-md-3">Country :</label>
                                 <div class="col-md-7">
                                    <div class="row">
                                       <div class="col-md-4">
                                          <select name="country" id="country" class="form-control" placeholder="State">
                                             <option value="">Country</option>
                                             <option value="USA">USA</option>
                                             <option value="India">India</option>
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
                              
                              <div class="form-tab {{ $errors->has('telephone1') ? ' has-error' : '' }} {{ $errors->has('telephone_type1') ? ' has-error' : '' }}">
                                 <label class="col-md-3">Telephone Number 1 :</label>
                                 <div class="col-md-7">
                                    <div class="row">
                                       <div class="col-md-4">
                                          <input type="text" class="form-control" name="telephone1" id="telephone1" placeholder="Telephone No">
                                          @if ($errors->has('telephone1'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('telephone1') }}</strong>
                                          </span>
                                          @endif
                                       </div>
                                       <div class="col-md-4">
                                          <select name="telephone_type1" id="telephone_type1" class="form-control" placeholder="">
                                                <option value='Mobile'>Mobile</option>
                                                <option value='Home'>Home</option>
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
                                          <input type="text" class="form-control" id="ext1" readOnly  name='ext1' placeholder="Extension" >
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              
                              <div class="form-tab {{ $errors->has('telephone2') ? ' has-error' : '' }} {{ $errors->has('telephone_type2') ? ' has-error' : '' }}">
                                 <label class="col-md-3">Telephone Number 2 :</label>
                                 <div class="col-md-7">
                                    <div class="row">
                                       <div class="col-md-4">
                                          <input type="text" class="form-control" name="telephone2" id="telephone2" placeholder="Telephone No" >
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
                                          <input type="text" class="form-control" id="ext2" readOnly  name='ext2' placeholder="Extension" >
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
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              
                              <div class="form-tab {{ $errors->has('photo') ? ' has-error' : '' }}">
                                 <label class="col-md-3">New Photo :</label>
                                 <div class="col-md-7">
                                    <div class="row">
                                       <div class="col-md-8">
                                          <input type="file" class="form-control" id="photo" name="photo" placeholder="Photo" >
                                          @if ($errors->has('photo'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('photo') }}</strong>
                                          </span>
                                          @endif
                                       </div>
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
                            				<button type="submit" class="btn_new_cancel">Cancel</button>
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
   $("#telephone1").mask("(999) 999-9999");
   $("#telephone2").mask("(999) 999-9999");
   $(".ext").mask("99999");
   $("#zip").mask("99999");
   $("#ext1").mask("99999");
   $("#ext2").mask("99999");
   $("#mobile_no").mask("(999) 999-9999");
   $(".usapfax").mask("(999) 999-9999");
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
}

function show2(){
  document.getElementById('div1').style.display = 'block';
  document.getElementById('div2').style.display ='none';
}
</script>

@endsection()

