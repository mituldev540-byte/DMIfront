@extends('employee.employeelayouts.app')

@section('main-content')
@php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
@endphp

<style type="text/css">
   .error {color: red;float: left;}
   .main-header{max-height: unset;}
 
   @media (max-width:991px) {
      .form-horizontal .form-group {margin-left: 0;margin-right: 0;}
      .error {padding-left: 15px !important;margin-top: 5px;}  
   }

   @media (max-width:550px) {
      .col-xs-4, .col-xs-6{width: 100%;}
   }



</style>

<script type="text/javascript">
   $(document).ready(function() {
      $("#businessname").validate({
         rules: {
            state_name: "required",
            authority_name: "required",
            short_name: "required",
            // type_of_tax: "required",
            telephone: "required",
            address: "required",
            city: "required",
            state: "required",
           /*  zip: "required", */
            website: "required"
            //  website_link_name: "required",
            //  website_link: "required"
         },
         // Specify validation error messages
         messages: {
            state_name: "Please select state name.",
            authority_name: "Please add authority name.",
            short_name: "Please add short name.",
            // type_of_tax: "Please add type of tax.",
            telephone: "Please add telephone.",
            address: "Please add address.",
            city: "Please add city.",
            state: "Please add state.",
            /* zip: "Please add zip.", */
            website: "Please add website."
            //  website_link_name: "Please add website link name.",
            //  website_link: "Please add website link."
         },
         submitHandler: function(form) {
            form.submit();
         }
      });
   });
</script>
<div class="main">


   <section class="content-header">
        <div class="row">
            <div class="col-md-6 text-left">
                    <a href="https://domyinsurance.com/live/employee/empstates"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
                </div>
            <div class="col-md-6 text-right">
                <h3 style="margin:0;">Add State</h3>
            </div>
        </div>
    </section>
    <section class="main-content">

<div class="container-fluid">

    <div class="panel">

        <div class="panel-body">

            <div class="panel-body-form">

          <div class="col-md-12">
                     <form method="post" action="{{route('empstates.store')}}" class="form-horizontal" id="businessname" name="businessname" enctype="multipart/form-data">
                        {{csrf_field()}}
                        <div class="form-group {{ $errors->has('state_name') ? ' has-error' : '' }}">
                           <label class="control-label col-md-4">State Name : <span class="star-required"> </span></label>
                           <div class="col-lg-5 col-md-7 col-xs-11">
                              <select name="state_name" id="state_name" class="form-control fsc-input">
                                 <option value="">Select</option>
                                 <option value="AL">AL</option>
                                 <option value="AK">AK</option>
                                 <option value="AS">AS</option>
                                 <option value="AZ">AZ</option>
                                 <option value="AR">AR</option>
                                 <option value="AF">AF</option>
                                 <option value="AA">AA</option>
                                 <option value="AC">AC</option>
                                 <option value="AE">AE</option>
                                 <option value="AM">AM</option>
                                 <option value="AP">AP</option>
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
                              @if ($errors->has('state_name'))
                              <span class="help-block">
                                 <strong>{{ $errors->first('state_name') }}</strong>
                              </span>
                              @endif
                           </div>
                           <div class="col-lg-1 col-xs-1 purchase_estimate_date-asteriskstatename error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                        </div>
                        <div class="form-group {{ $errors->has('authority_name') ? ' has-error' : '' }}">
                           <label class="control-label col-md-4">Name of The Tax Authority : <span class="star-required"> </span></label>
                           <div class="col-lg-5 col-md-7 col-xs-11">
                              <input type="text" name="authority_name" id="authority_name" class="form-control" placeholder="Name Of the Tax Authority" />
                              @if ($errors->has('authority_name'))
                              <span class="help-block">
                                 <strong>{{ $errors->first('authority_name') }}</strong>
                              </span>
                              @endif
                           </div>
                           <div class="col-lg-1 purchase_estimate_date-asteriskname error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                        </div>
                        <div class="form-group {{ $errors->has('short_name') ? ' has-error' : '' }}">
                           <label class="control-label col-md-4">Short Name : <span class="star-required"> </span></label>
                           <div class="col-lg-5 col-md-7 col-xs-11">
                              <input type="text" name="short_name" id="short_name" class="form-control" placeholder="Short Name" />
                              @if ($errors->has('short_name'))
                              <span class="help-block">
                                 <strong>{{ $errors->first('short_name') }}</strong>
                              </span>
                              @endif
                           </div>
                           <div class="col-lg-1 col-xs-1 purchase_estimate_date-asterisksname error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                        </div>
                        <div class="form-group {{ $errors->has('type_of_tax') ? ' has-error' : '' }}">
                           <label class="control-label col-md-4">Type of Tax : <span class="star-required"></span></label>
                           <div class="col-lg-5 col-md-7 col-xs-11">
                              <input type="text" name="type_of_tax" id="type_of_tax" class="form-control " placeholder="Type Of Tax" />
                              @if ($errors->has('type_of_tax'))
                              <span class="help-block">
                                 <strong>{{ $errors->first('type_of_tax') }}</strong>
                              </span>
                              @endif
                           </div>
                        </div>
                        <div class="form-group {{ $errors->has('telephone') ? ' has-error' : '' }}">
                           <label class="control-label col-md-4">Telephone # : <span class="star-required"> </span></label>
                           <div class="col-lg-5 col-md-7 col-xs-11">
                              <input type="text" name="telephone" id="telephone" class="form-control num" placeholder="(999) 999-9999" />
                              @if ($errors->has('telephone'))
                              <span class="help-block">
                                 <strong>{{ $errors->first('telephone') }}</strong>
                              </span>
                              @endif
                           </div>
                           <div class="col-lg-1 col-xs-1 purchase_estimate_date-asterisktel error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                        </div>
                        <div class="form-group {{ $errors->has('address') ? ' has-error' : '' }}">
                           <label class="control-label col-md-4">Address : <span class="star-required"> </span></label>
                           <div class="col-lg-5 col-md-7 col-xs-11">
                              <input type="text" name="address" id="address" class="form-control " placeholder="Address" />
                              @if ($errors->has('address'))
                              <span class="help-block">
                                 <strong>{{ $errors->first('address') }}</strong>
                              </span>
                              @endif
                           </div>
                           <div class="col-lg-1 col-xs-1 purchase_estimate_date-asteriskadd error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                        </div>
                        <div class="form-group {{ $errors->has('city') ? ' has-error' : '' }}">
                           <label class="control-label col-md-4">City / State / Zip : <span class="star-required"> </span></label>
                           <div class="col-lg-5 col-md-7 col-xs-11">
                              <div class="row">
                                 <div class="col-md-4 col-xs-4">
                                    <input type="text" name="city" id="city" class="form-control" placeholder="city" onkeyup="checkasterisk('city');" />
                                    @if ($errors->has('city'))
                                    <span class="help-block">
                                       <strong>{{ $errors->first('city') }}</strong>
                                    </span>
                                    @endif
                                 </div>
                                 <div class="col-md-4 col-xs-4">
                                    <select name="state" id="state" class="form-control fsc-input" onchange="checkasterisk('state');">
                                       <option value="">State</option>
                                       <option value="AL">AL</option>
                                       <option value="AK">AK</option>
                                       <option value="AS">AS</option>
                                       <option value="AZ">AZ</option>
                                       <option value="AR">AR</option>
                                       <option value="AF">AF</option>
                                       <option value="AA">AA</option>
                                       <option value="AC">AC</option>
                                       <option value="AE">AE</option>
                                       <option value="AM">AM</option>
                                       <option value="AP">AP</option>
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
                                       <strong>{{ $errors->first('') }}</strong>
                                    </span>
                                    @endif
                                 </div>
                                 <div class="col-md-4 col-xs-4">
                                    <input type="text" name="zip" id="zip" class="zip form-control" placeholder="zip" minlength="5" maxlength="5" onkeyup="checkasterisk('zip');" />
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-1 col-xs-1 purchase_estimate_date-asteriskcity error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                        </div>

                        <div class="form-group {{ $errors->has('website') ? ' has-error' : '' }}">
                           <label class="control-label col-md-4">Website : <span class="star-required"> </span></label>
                           <div class="col-lg-5 col-md-7 col-xs-11">
                              <input type="text" name="website" id="website" class="form-control " placeholder="website" />
                              @if ($errors->has('website'))
                              <span class="help-block">
                                 <strong>{{ $errors->first('website') }}</strong>
                              </span>
                              @endif
                           </div>
                           <div class="col-lg-1 col-xs-1 purchase_estimate_date-asteriskweb error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                        </div>


                        <div class="form-group {{ $errors->has('website_link_name') ? ' has-error' : '' }}">
                           <label class="control-label col-md-4">Website Link Name : </label>
                           <div class="col-lg-5 col-md-8">
                              <input type="text" name="website_link_name" id="website_link_name" class="form-control " placeholder="website Link Name" />
                              @if ($errors->has('website_link_name'))
                              <span class="help-block">
                                 <strong>{{ $errors->first('website_link_name') }}</strong>
                              </span>
                              @endif
                           </div>
                           <!-- <div class="col-lg-1 purchase_estimate_date-asteriskwebname error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->
                        </div>
                        <div class="form-group {{ $errors->has('website_link') ? ' has-error' : '' }}">
                           <label class="control-label col-md-4">Website Link : </label>
                           <div class="col-lg-5 col-md-8">
                              <input type="text" name="website_link" id="website_link" class="form-control " placeholder="website Link" />
                              @if ($errors->has('website_link'))
                              <span class="help-block">
                                 <strong>{{ $errors->first('website_link') }}</strong>
                              </span>
                              @endif
                           </div>
                           <!-- <div class="col-lg-1 purchase_estimate_date-asteriskweblink error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->
                        </div>
                        <div class="form-group {{ $errors->has('taxation_1') ? ' has-error' : '' }}">
                           <label class="control-label col-md-4">Type of Taxation / Period / Due Date : <span class="star-required"> </span></label>
                           <div class="col-lg-5 col-md-8">
                              <div class="row">

                              
                                 <div class="col-md-4 col-xs-4">
                                    <select name="taxation_1" id="taxation_1" class="form-control fsc-input">
                                       <option value="Sales Tax Reporting (STR)">Sales Tax Reporting (STR)</option>
                                    </select>
                                    @if ($errors->has('taxation_1'))
                                    <span class="help-block">
                                       <strong>{{ $errors->first('taxation_1') }}</strong>
                                    </span>
                                    @endif
                                 </div>
                                 <div class="col-md-4 col-xs-4">
                                    <select name="service_period_1" id="service_period_1" class="form-control fsc-input">
                                       <option value="">Service Period</option>
                                       <option value="10">Monthly</option>
                                       <option value="4">Quarterly</option>
                                       <option value="5">Half-Year</option>
                                       <option value="7">Annually</option>
                                       <option value="9">One Time</option>
                                       <option value="11">Weekly Payroll Service</option>
                                       <option value="12">Bi-Weekly Payroll Service</option>
                                       <option value="14">Any payroll period</option>
                                       <option value="15">On Request</option>
                                       <option value="20">Semi-Monthly</option>
                                    </select>
                                    @if ($errors->has('state'))
                                    <span class="help-block">
                                       <strong>{{ $errors->first('') }}</strong>
                                    </span>
                                    @endif
                                 </div>
                                 <div class="col-md-4 col-xs-4">
                                    <input type="text" name="due_date_1" id="due_date_1" class="form-control" placeholder="MM/DD/YYYY" />
                                    @if ($errors->has('due_date_1'))
                                    <span class="help-block">
                                       <strong>{{ $errors->first('due_date_1') }}</strong>
                                    </span>
                                    @endif
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="form-group {{ $errors->has('taxation_2') ? ' has-error' : '' }}">
                           <label class="control-label col-md-4"></label>
                           <div class="col-lg-5 col-md-8">
                              <div class="row">
                              
                                 <div class="col-md-4 col-xs-4">
                                    <select name="taxation_2" id="taxation_2" class="form-control fsc-input">
                                       <option value="Tobacco (Excise) Tax Reporting (TETR)">Tobacco (Excise) Tax Reporting (TETR)</option>
                                    </select>
                                       <!-- @if ($errors->has('taxation_2'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('taxation_2') }}</strong>
                                          </span>
                                          @endif -->
                                 </div>
                                 <div class="col-md-4 col-xs-4">
                                    <select name="service_period_2" id="service_period_2" class="form-control fsc-input">
                                       <option value="">Service Period</option>
                                       <option value="10">Monthly</option>
                                       <option value="4">Quarterly</option>
                                       <option value="5">Half-Year</option>
                                       <option value="7">Annually</option>
                                       <option value="9">One Time</option>
                                       <option value="11">Weekly Payroll Service</option>
                                       <option value="12">Bi-Weekly Payroll Service</option>
                                       <option value="14">Any payroll period</option>
                                       <option value="15">On Request</option>
                                       <option value="20">Semi-Monthly</option>
                                    </select>
                                       <!-- @if ($errors->has('service_period_2'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('service_period_2') }}</strong>
                                          </span>
                                          @endif -->
                                 </div>
                                 <div class="col-md-4 col-xs-4">
                                    <input type="text" name="due_date_2" id="due_date_2" class="form-control" placeholder="MM/DD/YYYY" />
                                       <!-- @if ($errors->has('due_date_2'))
                                       <span class="help-block">
                                       <strong>{{ $errors->first('due_date_2') }}</strong>
                                       </span>
                                       @endif -->
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="form-group {{ $errors->has('taxation_3') ? ' has-error' : '' }}">
                           <label class="control-label col-md-4"></label>
                           <div class="col-lg-5 col-md-8">
                              <div class="row">
                                 <div class="col-md-4 col-xs-4">
                                    <select name="taxation_3" id="taxation_3" class="form-control fsc-input">
                                       <option value="COAM Reporting (COAM)">COAM Reporting (COAM)</option>
                                    </select>
                                       <!-- @if ($errors->has('taxation_3'))
                                       <span class="help-block">
                                       <strong>{{ $errors->first('taxation_3') }}</strong>
                                       </span>
                                       @endif -->
                                 </div>
                                 <div class="col-md-4 col-xs-4">
                                    <select name="service_period_3" id="service_period_3" class="form-control fsc-input">
                                       <option value="">Service Period</option>
                                       <option value="10">Monthly</option>
                                       <option value="4">Quarterly</option>
                                       <option value="5">Half-Year</option>
                                       <option value="7">Annually</option>
                                       <option value="9">One Time</option>
                                       <option value="11">Weekly Payroll Service</option>
                                       <option value="12">Bi-Weekly Payroll Service</option>
                                       <option value="14">Any payroll period</option>
                                       <option value="15">On Request</option>
                                       <option value="20">Semi-Monthly</option>
                                    </select>
                                       <!-- @if ($errors->has('service_period_3'))
                                       <span class="help-block">
                                       <strong>{{ $errors->first('service_period_3') }}</strong>
                                       </span>
                                       @endif -->
                                 </div>
                                 <div class="col-md-4 col-xs-4">
                                    <input type="text" name="due_date_3" id="due_date_3" class="form-control" placeholder="MM/DD/YYYY" />
                                       <!-- @if ($errors->has('due_date_3'))
                                       <span class="help-block">
                                       <strong>{{ $errors->first('due_date_3') }}</strong>
                                       </span>
                                       @endif -->
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="modal-footer">
                           <div class="col-xs-12">
                                 <div class="btn-box">
                                    <ul>
                                       <li><input class="btn_new_save btn-primary1" type="submit" name="submit" value="save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li>
                                       <li><a class="btn_new_cancel" href="https://domyinsurance.com/live/employee/empstates"style="width: 78px !important; padding:0px !important; height:26px !important; border-radius: 7px !important;">Cancel</a></li>
                                    </ul>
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
</section>
<script type="text/javascript">
   $("#telephone").mask("(999) 999-9999");
   $("#zip").mask("99999");

   $(".opendate").datepicker({

      autoclose: true,

      format: "mm/dd/yyyy",

   });
</script>
<script>
   $('#authority_name').keyup(function(e) {
      $('.purchase_estimate_date-asteriskname').hide();
   });
   $('#short_name').keyup(function(e) {
      $('.purchase_estimate_date-asterisksname').hide();
   });
   $('#telephone').keyup(function(e) {
      $('.purchase_estimate_date-asterisktel').hide();
   });
   $('#address').keyup(function(e) {
      $('.purchase_estimate_date-asteriskadd').hide();
   });
   $('#website').keyup(function(e) {
      $('.purchase_estimate_date-asteriskweb').hide();
   });
   $('#website_link_name').keyup(function(e) {
      $('.purchase_estimate_date-asteriskwebname').hide();
   });
   $('#website_link').keyup(function(e) {
      $('.purchase_estimate_date-asteriskweblink').hide();
   });
   $('#state_name').change(function(e) {
      $('.purchase_estimate_date-asteriskstatename').hide();
   });

   function checkasterisk(value) {

      if (value == "city" || value == "state" || value == "zip") {
         city = $('#city').val();

         if (city.length > 0) {
            $('.purchase_estimate_date-asteriskcity').hide();
         } else {
            $('.purchase_estimate_date-asteriskcity').show();
         }

      }
   }
</script>

@endsection()