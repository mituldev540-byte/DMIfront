@extends('employee.employeelayouts.app')

@section('main-content')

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
            //   authority_name: "required",
            //   short_name: "required",
            //   //type_of_tax: "required",
            //   telephone: "required",
            //   address: "required",
            //   city: "required",
            //   state: "required",
            //  zip:"required",
            //  website: "required"
            //  website_link_name: "required",
            //  website_link: "required"
         },
         // Specify validation error messages
         messages: {
            //           authority_name: "Please add authority name.",
            //   short_name: "Please add short name.",
            //   //type_of_tax: "Please add type of tax.",
            //   telephone: "Please add telephone.",
            //   address: "Please add address.",
            //   city: "Please add city.",
            //   state: "Please add state.",
            //  zip:"Please add zip.",
            //  website: "Please add website."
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
                <h3 style="margin:0;">Edit State</h3>
            </div>
        </div>
    </section>
    <section class="main-content">

<div class="container-fluid">

    <div class="panel">

        <div class="panel-body">

            <div class="panel-body-form">

          <div class="col-md-12">
                     <form method="post" action="{{route('empstates.update',$state->id)}}" class="form-horizontal" id="businessname" name="businessname" enctype="multipart/form-data">
                        {{csrf_field()}}{{method_field('PATCH')}}
                        <div class="form-group {{ $errors->has('state_name') ? ' has-error' : '' }}">
                           <label class="control-label col-md-4">State Name : </label>
                           <div class="col-lg-5 col-md-8">
                              <select name="state_name" id="state_name" class="form-control fsc-input">
                                 <option value="">Select</option>
                                 <option value="AL" @if($state->state_name == 'AL') selected @endif>AL</option>
                                 <option value="AK" @if($state->state_name == 'AK') selected @endif>AK</option>
                                 <option value="AS" @if($state->state_name == 'AS') selected @endif>AS</option>
                                 <option value="AZ" @if($state->state_name == 'AZ') selected @endif>AZ</option>
                                 <option value="AR" @if($state->state_name == 'AR') selected @endif>AR</option>
                                 <option value="AF" @if($state->state_name == 'AF') selected @endif>AF</option>
                                 <option value="AA" @if($state->state_name == 'AA') selected @endif>AA</option>
                                 <option value="AC" @if($state->state_name == 'AC') selected @endif>AC</option>
                                 <option value="AE" @if($state->state_name == 'AE') selected @endif>AE</option>
                                 <option value="AM" @if($state->state_name == 'AM') selected @endif>AM</option>
                                 <option value="AP" @if($state->state_name == 'AP') selected @endif>AP</option>
                                 <option value="CA" @if($state->state_name == 'CA') selected @endif>CA</option>
                                 <option value="CO" @if($state->state_name == 'CO') selected @endif>CO</option>
                                 <option value="CT" @if($state->state_name == 'CT') selected @endif>CT</option>
                                 <option value="DE" @if($state->state_name == 'DE') selected @endif>DE</option>
                                 <option value="DC" @if($state->state_name == 'DC') selected @endif>DC</option>
                                 <option value="FM" @if($state->state_name == 'FM') selected @endif>FM</option>
                                 <option value="FL" @if($state->state_name == 'FL') selected @endif>FL</option>
                                 <option value="GA" @if($state->state_name == 'GA') selected @endif>GA</option>
                                 <option value="GU" @if($state->state_name == 'GU') selected @endif>GU</option>
                                 <option value="HI" @if($state->state_name == 'HI') selected @endif>HI</option>
                                 <option value="ID" @if($state->state_name == 'ID') selected @endif>ID</option>
                                 <option value="IL" @if($state->state_name == 'IL') selected @endif>IL</option>
                                 <option value="IN" @if($state->state_name == 'IN') selected @endif>IN</option>
                                 <option value="IA" @if($state->state_name == 'IA') selected @endif>IA</option>
                                 <option value="KS" @if($state->state_name == 'KS') selected @endif>KS</option>
                                 <option value="KY" @if($state->state_name == 'KY') selected @endif>KY</option>
                                 <option value="LA" @if($state->state_name == 'LA') selected @endif>LA</option>
                                 <option value="ME" @if($state->state_name == 'ME') selected @endif>ME</option>
                                 <option value="MH" @if($state->state_name == 'MH') selected @endif>MH</option>
                                 <option value="MD" @if($state->state_name == 'MD') selected @endif>MD</option>
                                 <option value="MA" @if($state->state_name == 'MA') selected @endif>MA</option>
                                 <option value="MI" @if($state->state_name == 'MI') selected @endif>MI</option>
                                 <option value="MN" @if($state->state_name == 'MN') selected @endif>MN</option>
                                 <option value="MS" @if($state->state_name == 'MS') selected @endif>MS</option>
                                 <option value="MO" @if($state->state_name == 'MO') selected @endif>MO</option>
                                 <option value="MT" @if($state->state_name == 'MT') selected @endif>MT</option>
                                 <option value="NE" @if($state->state_name == 'NE') selected @endif>NE</option>
                                 <option value="NV" @if($state->state_name == 'NV') selected @endif>NV</option>
                                 <option value="NH" @if($state->state_name == 'NH') selected @endif>NH</option>
                                 <option value="NJ" @if($state->state_name == 'NJ') selected @endif>NJ</option>
                                 <option value="NM" @if($state->state_name == 'NM') selected @endif>NM</option>
                                 <option value="NY" @if($state->state_name == 'NY') selected @endif>NY</option>
                                 <option value="NC" @if($state->state_name == 'NC') selected @endif>NC</option>
                                 <option value="ND" @if($state->state_name == 'ND') selected @endif>ND</option>
                                 <option value="MP" @if($state->state_name == 'MP') selected @endif>MP</option>
                                 <option value="OH" @if($state->state_name == 'OH') selected @endif>OH</option>
                                 <option value="OK" @if($state->state_name == 'OK') selected @endif>OK</option>
                                 <option value="OR" @if($state->state_name == 'OR') selected @endif>OR</option>
                                 <option value="PW" @if($state->state_name == 'PW') selected @endif>PW</option>
                                 <option value="PA" @if($state->state_name == 'PA') selected @endif>PA</option>
                                 <option value="PR" @if($state->state_name == 'PR') selected @endif>PR</option>
                                 <option value="RI" @if($state->state_name == 'RI') selected @endif>RI</option>
                                 <option value="SC" @if($state->state_name == 'SC') selected @endif>SC</option>
                                 <option value="SD" @if($state->state_name == 'SD') selected @endif>SD</option>
                                 <option value="TN" @if($state->state_name == 'TN') selected @endif>TN</option>
                                 <option value="TX" @if($state->state_name == 'TX') selected @endif>TX</option>
                                 <option value="UT" @if($state->state_name == 'UT') selected @endif>UT</option>
                                 <option value="VT" @if($state->state_name == 'VT') selected @endif>VT</option>
                                 <option value="VI" @if($state->state_name == 'VI') selected @endif>VI</option>
                                 <option value="VA" @if($state->state_name == 'VA') selected @endif>VA</option>
                                 <option value="WA" @if($state->state_name == 'WA') selected @endif>WA</option>
                                 <option value="WV" @if($state->state_name == 'WV') selected @endif>WV</option>
                                 <option value="WI" @if($state->state_name == 'WI') selected @endif>WI</option>
                                 <option value="WY" @if($state->state_name == 'WY') selected @endif>WY</option>
                              </select>
                              @if ($errors->has('state_name'))
                              <span class="help-block">
                                 <strong>{{ $errors->first('state_name') }}</strong>
                              </span>
                              @endif
                           </div>
                        </div>
                        <div class="form-group {{ $errors->has('authority_name') ? ' has-error' : '' }}">
                           <label class="control-label col-md-4">Name of The Tax Authority : </label>
                           <div class="col-lg-5 col-md-8">
                              <input type="text" name="authority_name" id="authority_name" class="form-control" placeholder="Name Of the Tax Authority" value="{{$state->authority_name}}" />
                              @if ($errors->has('authority_name'))
                              <span class="help-block">
                                 <strong>{{ $errors->first('authority_name') }}</strong>
                              </span>
                              @endif
                           </div>
                        </div>
                        <div class="form-group {{ $errors->has('short_name') ? ' has-error' : '' }}">
                           <label class="control-label col-md-4">Short Name : </label>
                           <div class="col-lg-5 col-md-8">
                              <input type="text" name="short_name" id="short_name" value="{{$state->short_name}}" class="form-control" placeholder="Short Name" />
                              @if ($errors->has('short_name'))
                              <span class="help-block">
                                 <strong>{{ $errors->first('short_name') }}</strong>
                              </span>
                              @endif
                           </div>
                        </div>
                        <div class="form-group {{ $errors->has('type_of_tax') ? ' has-error' : '' }}">
                           <label class="control-label col-md-4">Type of Tax : <span class="star-required"></span></label>
                           <div class="col-lg-5 col-md-8">
                              <input type="text" name="type_of_tax" id="type_of_tax" class="form-control" value="{{$state->type_of_tax}}" placeholder="Type Of Tax" />
                              @if ($errors->has('type_of_tax'))
                              <span class="help-block">
                                 <strong>{{ $errors->first('type_of_tax') }}</strong>
                              </span>
                              @endif
                           </div>
                        </div>
                        <div class="form-group {{ $errors->has('telephone') ? ' has-error' : '' }}">
                           <label class="control-label col-md-4">Telephone # : </label>
                           <div class="col-lg-5 col-md-8">
                              <input type="text" name="telephone" id="telephone" value="{{$state->telephone}}" class="form-control num" placeholder="(999) 999-9999" />
                              @if ($errors->has('telephone'))
                              <span class="help-block">
                                 <strong>{{ $errors->first('telephone') }}</strong>
                              </span>
                              @endif
                           </div>
                        </div>
                        <div class="form-group {{ $errors->has('address') ? ' has-error' : '' }}">
                           <label class="control-label col-md-4">Address : </label>
                           <div class="col-lg-5 col-md-8">
                              <input type="text" name="address" id="address" class="form-control" value="{{$state->address}}" placeholder="Address" />
                              @if ($errors->has('address'))
                              <span class="help-block">
                                 <strong>{{ $errors->first('address') }}</strong>
                              </span>
                              @endif
                           </div>
                        </div>
                        <div class="form-group {{ $errors->has('city') ? ' has-error' : '' }}">
                           <label class="control-label col-md-4">City / State / Zip : </label>
                           <div class="col-lg-5 col-md-8">
                              <div class="row">

                                 <div class="col-md-4 col-xs-4">
                                    <input type="text" name="city" id="city" class="form-control" value="{{$state->city}}" placeholder="city" />
                                    @if ($errors->has('city'))
                                    <span class="help-block">
                                       <strong>{{ $errors->first('city') }}</strong>
                                    </span>
                                    @endif
                                 </div>
                                 <div class="col-md-4 col-xs-4">
                                 <select name="state" id="state" class="form-control fsc-input">
                                       <option value="">State</option>
                                       <option value="AL" @if($state->state == 'AL') selected @endif>AL</option>
                                       <option value="AK" @if($state->state == 'AK') selected @endif>AK</option>
                                       <option value="AS" @if($state->state == 'AS') selected @endif>AS</option>
                                       <option value="AZ" @if($state->state == 'AZ') selected @endif>AZ</option>
                                       <option value="AR" @if($state->state == 'AR') selected @endif>AR</option>
                                       <option value="AF" @if($state->state == 'AF') selected @endif>AF</option>
                                       <option value="AA" @if($state->state == 'AA') selected @endif>AA</option>
                                       <option value="AC" @if($state->state == 'AC') selected @endif>AC</option>
                                       <option value="AE" @if($state->state == 'AE') selected @endif>AE</option>
                                       <option value="AM" @if($state->state == 'AM') selected @endif>AM</option>
                                       <option value="AP" @if($state->state == 'AP') selected @endif>AP</option>
                                       <option value="CA" @if($state->state == 'CA') selected @endif>CA</option>
                                       <option value="CO" @if($state->state == 'CO') selected @endif>CO</option>
                                       <option value="CT" @if($state->state == 'CT') selected @endif>CT</option>
                                       <option value="DE" @if($state->state == 'DE') selected @endif>DE</option>
                                       <option value="DC" @if($state->state == 'DC') selected @endif>DC</option>
                                       <option value="FM" @if($state->state == 'FM') selected @endif>FM</option>
                                       <option value="FL" @if($state->state == 'FL') selected @endif>FL</option>
                                       <option value="GA" @if($state->state == 'GA') selected @endif>GA</option>
                                       <option value="GU" @if($state->state == 'GU') selected @endif>GU</option>
                                       <option value="HI" @if($state->state == 'HI') selected @endif>HI</option>
                                       <option value="ID" @if($state->state == 'ID') selected @endif>ID</option>
                                       <option value="IL" @if($state->state == 'IL') selected @endif>IL</option>
                                       <option value="IN" @if($state->state == 'IN') selected @endif>IN</option>
                                       <option value="IA" @if($state->state == 'IA') selected @endif>IA</option>
                                       <option value="KS" @if($state->state == 'KS') selected @endif>KS</option>
                                       <option value="KY" @if($state->state == 'KY') selected @endif>KY</option>
                                       <option value="LA" @if($state->state == 'LA') selected @endif>LA</option>
                                       <option value="ME" @if($state->state == 'ME') selected @endif>ME</option>
                                       <option value="MH" @if($state->state == 'MH') selected @endif>MH</option>
                                       <option value="MD" @if($state->state == 'MD') selected @endif>MD</option>
                                       <option value="MA" @if($state->state == 'MA') selected @endif>MA</option>
                                       <option value="MI" @if($state->state == 'MI') selected @endif>MI</option>
                                       <option value="MN" @if($state->state == 'MN') selected @endif>MN</option>
                                       <option value="MS" @if($state->state == 'MS') selected @endif>MS</option>
                                       <option value="MO" @if($state->state == 'MO') selected @endif>MO</option>
                                       <option value="MT" @if($state->state == 'MT') selected @endif>MT</option>
                                       <option value="NE" @if($state->state == 'NE') selected @endif>NE</option>
                                       <option value="NV" @if($state->state == 'NV') selected @endif>NV</option>
                                       <option value="NH" @if($state->state == 'NH') selected @endif>NH</option>
                                       <option value="NJ" @if($state->state == 'NJ') selected @endif>NJ</option>
                                       <option value="NM" @if($state->state == 'NM') selected @endif>NM</option>
                                       <option value="NY" @if($state->state == 'NY') selected @endif>NY</option>
                                       <option value="NC" @if($state->state == 'NC') selected @endif>NC</option>
                                       <option value="ND" @if($state->state == 'ND') selected @endif>ND</option>
                                       <option value="MP" @if($state->state == 'MP') selected @endif>MP</option>
                                       <option value="OH" @if($state->state == 'OH') selected @endif>OH</option>
                                       <option value="OK" @if($state->state == 'OK') selected @endif>OK</option>
                                       <option value="OR" @if($state->state == 'OR') selected @endif>OR</option>
                                       <option value="PW" @if($state->state == 'PW') selected @endif>PW</option>
                                       <option value="PA" @if($state->state == 'PA') selected @endif>PA</option>
                                       <option value="PR" @if($state->state == 'PR') selected @endif>PR</option>
                                       <option value="RI" @if($state->state == 'RI') selected @endif>RI</option>
                                       <option value="SC" @if($state->state == 'SC') selected @endif>SC</option>
                                       <option value="SD" @if($state->state == 'SD') selected @endif>SD</option>
                                       <option value="TN" @if($state->state == 'TN') selected @endif>TN</option>
                                       <option value="TX" @if($state->state == 'TX') selected @endif>TX</option>
                                       <option value="UT" @if($state->state == 'UT') selected @endif>UT</option>
                                       <option value="VT" @if($state->state == 'VT') selected @endif>VT</option>
                                       <option value="VI" @if($state->state == 'VI') selected @endif>VI</option>
                                       <option value="VA" @if($state->state == 'VA') selected @endif>VA</option>
                                       <option value="WA" @if($state->state == 'WA') selected @endif>WA</option>
                                       <option value="WV" @if($state->state == 'WV') selected @endif>WV</option>
                                       <option value="WI" @if($state->state == 'WI') selected @endif>WI</option>
                                       <option value="WY" @if($state->state == 'WY') selected @endif>WY</option>
                                    </select>
                                    @if ($errors->has('state'))
                                    <span class="help-block">
                                       <strong>{{ $errors->first('') }}</strong>
                                    </span>
                                    @endif
                                 </div>
                                 <div class="col-md-4 col-xs-4">
                                    <input type="text" name="zip" id="zip" class="zip form-control num" value="{{$state->zip}}" placeholder="zip" minlength="5" maxlength="5" />
                                    @if ($errors->has('zip'))
                                    <span class="help-block">
                                       <strong>{{ $errors->first('zip') }}</strong>
                                    </span>
                                    @endif
                                 </div>
                              </div>
                           </div>
                        </div>



                        <div class="form-group {{ $errors->has('website') ? ' has-error' : '' }}">
                           <label class="control-label col-md-4">Website : </label>
                           <div class="col-lg-5 col-md-8">
                              <input type="text" name="website" id="website" class="form-control" value="{{$state->website}}" placeholder="website" />
                              @if ($errors->has('website'))
                              <span class="help-block">
                                 <strong>{{ $errors->first('website') }}</strong>
                              </span>
                              @endif
                           </div>
                        </div>


                        <div class="form-group {{ $errors->has('website_link_name') ? ' has-error' : '' }}">
                           <label class="control-label col-md-4">Website Link Name : </label>
                           <div class="col-lg-5 col-md-8">
                              <input type="text" name="website_link_name" id="website_link_name" value="{{$state->website_link_name}}" class="form-control " placeholder="website Link Name" />
                              @if ($errors->has('website_link_name'))
                              <span class="help-block">
                                 <strong>{{ $errors->first('website_link_name') }}</strong>
                              </span>
                              @endif
                           </div>
                        </div>
                        <div class="form-group {{ $errors->has('website_link') ? ' has-error' : '' }}">
                           <label class="control-label col-md-4">Website Link : </label>
                           <div class="col-lg-5 col-md-8">
                              <input type="text" name="website_link" id="website_link" class="form-control" value="{{$state->website_link}}" placeholder="website Link" />
                              @if ($errors->has('website_link'))
                              <span class="help-block">
                                 <strong>{{ $errors->first('website_link') }}</strong>
                              </span>
                              @endif
                           </div>
                        </div>
                        <div class="form-group {{ $errors->has('taxation_1') ? ' has-error' : '' }}">
                           <label class="control-label col-md-4">Type of Taxation / Period / Due Date : </label>
                           <div class="col-lg-5 col-md-8">
                              <div class="row">
                                 <div class="col-md-4 col-xs-4">
                                    <select name="taxation_1" id="taxation_1" class="form-control fsc-input">
                                       <option value="Sales Tax Reporting (STR)" @if($state->taxation_1 == "Sales Tax Reporting (STR)") selected @endif">Sales Tax Reporting (STR)</option>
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
                                       <option value="10" @if($state->service_period_1 == 10) selected @endif>Monthly</option>
                                       <option value="4" @if($state->service_period_1 == 4) selected @endif>Quarterly</option>
                                       <option value="5" @if($state->service_period_1 == 5) selected @endif>Half-Year</option>
                                       <option value="7" @if($state->service_period_1 == 7) selected @endif>Annually</option>
                                       <option value="9" @if($state->service_period_1 == 9) selected @endif>One Time</option>
                                       <option value="11" @if($state->service_period_1 == 11) selected @endif>Weekly Payroll Service</option>
                                       <option value="12" @if($state->service_period_1 == 12) selected @endif>Bi-Weekly Payroll Service</option>
                                       <option value="14" @if($state->service_period_1 == 14) selected @endif>Any payroll period</option>
                                       <option value="15" @if($state->service_period_1 == 15) selected @endif>On Request</option>
                                       <option value="20" @if($state->service_period_1 == 20) selected @endif>Semi-Monthly</option>
                                    </select>
                                    @if ($errors->has('state'))
                                    <span class="help-block">
                                       <strong>{{ $errors->first('') }}</strong>
                                    </span>
                                    @endif
                                 </div>
                                 <div class="col-md-4 col-xs-4">
                                    <input type="text" name="due_date_1" id="due_date_1" value="{{$state->due_date_1}}" class="form-control" placeholder="MM/DD/YYYY" />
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
                                       <option value="Tobacco (Excise) Tax Reporting (TETR)" @if($state->taxation_2 == "Tobacco (Excise) Tax Reporting (TETR)") selected @endif">Tobacco (Excise) Tax Reporting (TETR)</option>
                                    </select> <!-- @if ($errors->has('taxation_2'))
                                             <span class="help-block">
                                             <strong>{{ $errors->first('taxation_2') }}</strong>
                                             </span>
                                             @endif -->
                                 </div>
                                 <div class="col-md-4 col-xs-4">
                                    <select name="service_period_2" id="service_period_2" class="form-control fsc-input">
                                       <option value="">Service Period</option>
                                       <option value="10" @if($state->service_period_2 == 10) selected @endif>Monthly</option>
                                       <option value="4" @if($state->service_period_2 == 4) selected @endif>Quarterly</option>
                                       <option value="5" @if($state->service_period_2 == 5) selected @endif>Half-Year</option>
                                       <option value="7" @if($state->service_period_2 == 7) selected @endif>Annually</option>
                                       <option value="9" @if($state->service_period_2 == 9) selected @endif>One Time</option>
                                       <option value="11" @if($state->service_period_2 == 11) selected @endif>Weekly Payroll Service</option>
                                       <option value="12" @if($state->service_period_2 == 12) selected @endif>Bi-Weekly Payroll Service</option>
                                       <option value="14" @if($state->service_period_2 == 14) selected @endif>Any payroll period</option>
                                       <option value="15" @if($state->service_period_2 == 15) selected @endif>On Request</option>
                                       <option value="20" @if($state->service_period_2 == 20) selected @endif>Semi-Monthly</option>
                                    </select>
                                       <!-- @if ($errors->has('service_period_2'))
                                                   <span class="help-block">
                                                   <strong>{{ $errors->first('service_period_2') }}</strong>
                                                   </span>
                                                   @endif -->
                                 </div>
                                 <div class="col-md-4 col-xs-4">
                                    <input type="text" name="due_date_2" id="due_date_2" value="{{$state->due_date_2}}" class="form-control" placeholder="MM/DD/YYYY" />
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
                                       <option value="COAM Reporting (COAM)" @if($state->taxation_3 == "COAM Reporting (COAM)") selected @endif">COAM Reporting (COAM)</option>
                                    </select> <!-- @if ($errors->has('taxation_3'))
                                       <span class="help-block">
                                       <strong>{{ $errors->first('taxation_3') }}</strong>
                                       </span>
                                       @endif -->
                                 </div>
                                 <div class="col-md-4 col-xs-4">
                                    <select name="service_period_3" id="service_period_3" class="form-control fsc-input">
                                       <option value="">Service Period</option>
                                       <option value="10" @if($state->service_period_3 == 10) selected @endif>Monthly</option>
                                       <option value="4" @if($state->service_period_3 == 4) selected @endif>Quarterly</option>
                                       <option value="5" @if($state->service_period_3 == 5) selected @endif>Half-Year</option>
                                       <option value="7" @if($state->service_period_3 == 7) selected @endif>Annually</option>
                                       <option value="9" @if($state->service_period_3 == 9) selected @endif>One Time</option>
                                       <option value="11" @if($state->service_period_3 == 11) selected @endif>Weekly Payroll Service</option>
                                       <option value="12" @if($state->service_period_3 == 12) selected @endif>Bi-Weekly Payroll Service</option>
                                       <option value="14" @if($state->service_period_3 == 14) selected @endif>Any payroll period</option>
                                       <option value="15" @if($state->service_period_3 == 15) selected @endif>On Request</option>
                                       <option value="20" @if($state->service_period_3 == 20) selected @endif>Semi-Monthly</option>
                                    </select>
                                    <!-- @if ($errors->has('service_period_3'))
                                       <span class="help-block">
                                       <strong>{{ $errors->first('service_period_3') }}</strong>
                                       </span>
                                       @endif -->
                                 </div>
                                 <div class="col-md-4 col-xs-4">
                                    <input type="text" name="due_date_3" id="due_date_3" value="{{$state->due_date_3}}" class="form-control" placeholder="MM/DD/YYYY" />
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
                                       <li><input class="btn_new_save btn-primary1" type="submit" name="submit" value="save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li></li>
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
   </section>
</div>
<script type="text/javascript">
   $("#telephone").mask("(999) 999-9999");
   $("#zip").mask("99999");

   $(".opendate").datepicker({

      autoclose: true,

      format: "mm/dd/yyyy",

   });
</script>

@endsection()