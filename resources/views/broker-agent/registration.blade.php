@extends('broker-agent.layouts.app')



@section('main-content')

@php



use Illuminate\Support\Facades\URL;

@endphp





<style type="text/css">



.help-block strong { color:red; text-align:left !important; float:left; width:100%; margin:5px 0 10px; }



.auth-box .left {width: 100%;padding: 0 0;float: inherit;}



.auth-box{ height:auto;     margin-top: 20px;
    margin-bottom: 20px;}



.form-group {text-align: left;}







.width97{width:97% !important}

label.control-label {

    position: relative;

}

.star-required {

        color: red;

        position: absolute;

    font-size: 23px;

    top: -8px;



    }







    .alertmsg{



        /* color: #a94442;



    background-color: green;



    border-color: #ebccd1; */



    width: 90%;



    margin-top: 20px;



    margin-bottom: 5px;



    margin-left: 1.5%;



    height: 35px;



    font-size: 16px;



    line-height: 25px;



    padding: 5px 12px;



    } 



    .has-feedback label~.form-control-feedback{

        top: 30px !important;

    }

     .form-control-feedback{

        right:10px !important;

    }

    .tab-pane {

        padding:0px;

    }

    ul.pager.wizard{
        padding: 0px 20px;
        margin: 0px 0 20px; 
    }
    .pager li>a, .pager li>span{
        background: #337ab7 !important;
        padding: 4px 14px !important;
        border: 1px solid #337ab7 !important;
        color: white;
    }
    @media screen and (max-width: 992px) {

        .auth-box {
            width: 90%;
            margin-top:10px;
        }
        .has-feedback .form-control {
            margin-top: 3px;
        }
    }

    .vertical-align-middle {
        background: url(https://dmiproject.s3.amazonaws.com/public_main/forntcss/images/homepage-banner1.jpg) no-repeat;
        background-size: cover;
    }
    .nav-pills>li.active>a, .nav-pills>li.active>a:focus, .nav-pills>li.active>a:hover{
            background-color: #278ddb;
    }



</style>



<div class="vertical-align-wrap">



	<div class="vertical-align-middle">



		<div class="auth-box ">



			<div class="left">



				<div class="content">



					<div class="header">



						<div class="logo text-center" style="padding-top: 10px;"><img src="https://domyinsurance.com/images/Header_logo.svg" style="max-width: 200px !important;" alt=""></div>



					</div>



			<div id="myWizard">



				



				<!--<div class="progress">



					<div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="1" aria-valuemin="1" aria-valuemax="3" style="width:33%;">Step 1 of 3</div>



				</div>-->



				



			<form method="post" class="Agentregister" id="Agentregister" action="{{route('registration.store')}}" enctype="multipart/form-data">



                        {{csrf_field()}}



                        <div class="row">



                    @if ( session()->has('success') )



                    <div class="col-md-12 alert alert-success alert-dismissable alertmsg width97">{{session()->get('success') }}</div>



                    @endif



                    @if ( session()->has('error') )



                    <div class="col-md-12 alert alert-danger alert-dismissable alertmsg width97">{{ session()->get('error') }}</div>



                    @endif



                </div>



                        <div class="form-group">



							<center><p class="login-title">Broker-Agent Registration</p></center>



						</div>



				<div class="navbar">



					<div class="navbar-inner">



						<ul class="nav nav-pills nav-justified">



							<li class="active"><a href="#step1" data-toggle="tab" data-step="1">Basic Information</a></li>



							<!-- <li><a href="#step2" data-toggle="tab" data-step="2">Contact Information</a></li> -->



							<li><a href="#step3" data-toggle="tab" data-step="3">Login / Agreement</a></li>



						</ul>



					</div>



				</div>



				



				<div class="tab-content" style="margin-bottom: 25px;">



					<div class="tab-pane fade in active" id="step1">



						<div class="well">



							<div class="row">



								<div class="col-md-6">



									<div class="form-group">



										<label class="control-label">Register as a</label>



										<select name="agent" id="agent" class="form-control agent">



										    <option value="Agent">Agent</option>



											<option value="Agency">Agency</option>



										</select>



									</div>



								</div>



										<input class="form-control" type="hidden" value="<?php echo "DMI-REG-AG".'-'.$next_agent_suggestion; ?>" name="agent_id" id="agent_id" placeholder="ID">



							</div>



							<div class="row showagency" style="display:none;">



								<div class="col-md-6">



									<div class="form-group {{ $errors->has('company_name') ? ' has-error' : '' }}">



										<label class="control-label">Company Name (Legal Name)<span class="star-required">*</span></label>



										<input class="form-control" type="text" name="company_name" id="company_name" placeholder="Company Name">



										  @if ($errors->has('company_name'))



						                                          <span class="help-block">



						                                          <strong>{{ $errors->first('company_name') }}</strong>



						                                          </span>



						                                          @endif



									</div>



								</div>



								<div class="col-md-6">



									<div class="form-group {{ $errors->has('agency_name') ? ' has-error' : '' }}">



										<label class="control-label">Agency Name ( DBA Name)<span class="star-required">*</span></label>



										<input class="form-control" type="text" name="agency_name" id="agency_name" placeholder="Agency Name">



										@if ($errors->has('agency_name'))



						                                          <span class="help-block">



						                                          <strong>{{ $errors->first('agency_name') }}</strong>



						                                          </span>



						                                          @endif



									</div>



								</div>



							</div>

							<div class="row showagency1">

								<div class="col-md-12" style="margin-bottom: 15px;">

									<div class="form-group {{ $errors->has('fname') ? ' has-error' : '' }}">

					                                        <div class="col-md-1" style="padding-left: 1px;padding-top: 7px;">	

					                                        	<label class="control-label">Name <span class="star-required">*</span></label>

										</div>

										<div class="col-md-2">

											<select name="typename" id="typename1" class="form-control">

												<option value="">Select</option>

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

					                                       <div class="col-md-1">

					                                          <input type="text" name="mname" id="mname" class="form-control" placeholder="M" maxlength="1" style="padding: 6px 10px 6px 10px;">

					                                         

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

					                </div>



							<div class="row">



								<div class="col-md-6">



									<div class="form-group {{ $errors->has('basic_address1') ? ' has-error' : '' }}">



										<label class="control-label">Address 1<span class="star-required">*</span></label>



										<input class="form-control"  placeholder="Address" id="basic_address1" name="basic_address1">



										@if ($errors->has('basic_address1'))



                                       <span class="help-block">



                                       <strong>{{ $errors->first('basic_address1') }}</strong>



                                       </span>



                                       @endif



									</div>



								</div>



								<div class="col-md-6">



									<div class="form-group">



										<label class="control-label">Address 2</label>



										<input class="form-control"  placeholder="Address" id="basic_address2" name="basic_address2"> 



									</div>



								</div>



							</div>



							<div class="row">



								<div class="col-md-3">



									<div class="form-group {{ $errors->has('basic_country') ? ' has-error' : '' }}">



										<label class="control-label">Country</label>



										<select name="basic_country" id="countries_states1" data-country="USA"  class="form-control bfh-countries countryId" placeholder="State">



                                          



                                        </select>



                                          @if ($errors->has('basic_country'))



                                          <span class="help-block">



                                          <strong>{{ $errors->first('basic_country') }}</strong>



                                          </span>



                                          @endif



									</div>



								</div>



								<div class="col-md-3">



									<div class="form-group {{ $errors->has('basic_city') ? ' has-error' : '' }}">



										<label class="control-label">City<span class="star-required">*</span></label>



										<input class="form-control" type="text" name="basic_city" id="basic_city" placeholder="City">



										 @if ($errors->has('basic_city'))



                                          <span class="help-block">



                                          <strong>{{ $errors->first('basic_city') }}</strong>



                                          </span>



                                          @endif



									</div>



								</div>



								<div class="col-md-3">



									<div class="form-group {{ $errors->has('basic_state') ? ' has-error' : '' }}">



										<label class="control-label">State<span class="star-required">*</span></label>



										<select id="basic_state" name="basic_state" class="form-control bfh-states" data-country="countries_states1">



                                             <option value="">State</option>



                                             



                                          </select>



                                          @if ($errors->has('basic_state'))



                                          <span class="help-block">



                                          <strong>{{ $errors->first('basic_state') }}</strong>



                                          </span>



                                          @endif



									</div>



								</div>



								<div class="col-md-3">



									<div class="form-group {{ $errors->has('basic_zip') ? ' has-error' : '' }}">



										<label class="control-label">Zip<span class="star-required">*</span></label>



										<input class="form-control " type="text" name="basic_zip" id="basic_zip1" maxlength="6" placeholder="Zip" data-format="ddddd">



										@if ($errors->has('basic_zip'))



                                          <span class="help-block">



                                          <strong>{{ $errors->first('basic_zip') }}</strong>



                                          </span>



                                          @endif



									</div>



								</div>



							</div>



							<div class="row {{ $errors->has('basic_telephone1') ? ' has-error' : '' }} {{ $errors->has('basic_telephone_type1') ? ' has-error' : '' }}">



								<div class="col-md-4">



									<div class="form-group">



										<label class="control-label">Telephone 1<span class="star-required">*</span></label>



										<input class="form-control " country="countries_states1"  type="text" name="basic_telephone1" id="basic_telephone1" placeholder="Telephone" data-format=" (ddd) ddd-dddd">



										@if ($errors->has('basic_telephone1'))



                                          <span class="help-block">



                                          <strong>{{ $errors->first('basic_telephone1') }}</strong>



                                          </span>



                                          @endif



									</div>



								</div>



								<div class="col-md-4">



									<div class="form-group">



										<label class="control-label">Type<span class="star-required">*</span></label>



										<select class="form-control" id="basic_telephone_type1" name="basic_telephone_type1">



											<option value="">Type</option>



											<option value="Office">Office</option>



											<option value="Mobile">Mobile</option>



											<option value="Resid">Res</option>



										</select>



										@if ($errors->has('basic_telephone_type1'))



                                          <span class="help-block">



                                          <strong>{{ $errors->first('basic_telephone_type1') }}</strong>



                                          </span>



                                          @endif



									</div>



								</div>



								<div class="col-md-4">



									<div class="form-group">



									<label class="control-label">Extension</label>



									<input type="tel" class="form-control " country="countries_states1"  id="basic_ext1" readOnly  name='basic_ext1' placeholder="Extension" data-format="ddddd">



									</div>



								</div>



							</div>



							<div class="row">



								<div class="col-md-4">



									<div class="form-group">



										<label class="control-label">Telephone 2</label>



										<input class="form-control " type="tel" country="countries_states1"   name="basic_telephone2" id="basic_telephone2" placeholder="Telephone" data-format=" (ddd) ddd-dddd">



									</div>



								</div>



								<div class="col-md-4">



									<div class="form-group">



										<label class="control-label">Type</label>



										<select class="form-control" id="basic_telephone_type2" name="basic_telephone_type2">



											<option value="">Type</option>



											<option value="Office">Office</option>



											<option value="Mobile">Mobile</option>



											<option value="Resid">Res</option>



										</select>



									</div>



								</div>



								<div class="col-md-4">



									<div class="form-group">



										<label class="control-label">Extension</label>



										<input type="text" class="form-control input-medium bfh-phone" id="basic_ext2" readOnly  name='basic_ext2'  placeholder="Extension" data-format="ddddd">



									</div>



								</div>



							</div>



							<div class="row">



								<div class="col-md-6">



									<div class="form-group {{ $errors->has('basic_email') ? ' has-error' : '' }}">



										<label class="control-label">Email ID<span class="star-required">*</span></label>



										<input class="form-control" type="text" name="basic_email" id="basic_email" placeholder="Email ID" onblur="checkemail()">



										@if ($errors->has('basic_email'))



                                          <span class="help-block">



                                          <strong>{{ $errors->first('basic_email') }}</strong>



                                          </span>



                                          @endif



										  <div class="emailError" role="alert" style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;"></div>



									</div>



									<div class="" id="email_status"> </div>



								</div>



								<div class="col-md-6">



									<div class="form-group {{ $errors->has('basic_fax') ? ' has-error' : '' }}">



										<label class="control-label">FAX</label>



										<input class="form-control" type="text" name="basic_fax" id="basic_fax1" placeholder="FAX" data-format=" (ddd) ddd-dddd">



										@if ($errors->has('basic_fax'))



                                          <span class="help-block">



                                          <strong>{{ $errors->first('basic_fax') }}</strong>



                                          </span>



                                          @endif



									</div>



								</div>



							</div>



						</div>



						<div class="row">



						    <div class="col-md-12">



						       <ul class="pager wizard">



			            <li class="pull-left" ><a href="{{url('/')}}" style="background: #278ddb !important;">Cancel</a></li>



			            <!-- <li class="st_next next" ><a href="javascript: void(0);">Next</a></li> -->



                        <li class="st_next next" ><a href="javascript: void(0);" style="background: #278ddb !important;">Next</a></li>



			        </ul>



						</div>



							</div>



					</div>



					



                    <!-- <div class="row">



									<div class="col-md-3 {{ $errors->has('country') ? ' has-error' : '' }}">



										<div class="form-group">



											<label class="control-label">Country<span class="star-required">*</span></label>



											<select name="country" id="country" class="form-control"  placeholder="State">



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



									</div> -->



					<!-- <div class="tab-pane fade" id="step2">



						<div class="well">



							<div class="row">



									<div class="col-md-12">



										<div class="form-group">



											<label class="control-label">Conact Person Name ( Agency Owner/Principal)<span class="star-required">*</span></label>



											<div class="row">



												<div class="col-md-5 {{ $errors->has('fname') ? ' has-error' : '' }}">



													<input class="form-control" type="text" name="fname" id="fname" placeholder="First Name">



													@if ($errors->has('fname'))



			                                          <span class="help-block">



			                                          <strong>{{ $errors->first('fname') }}</strong>



			                                          </span>



			                                          @endif



												</div>



												<div class="col-md-2 {{ $errors->has('mname') ? ' has-error' : '' }}">



													<input class="form-control" type="text" name="mname" id="mname" placeholder="M">



													@if ($errors->has('mname'))



			                                          <span class="help-block">



			                                          <strong>{{ $errors->first('mname') }}</strong>



			                                          </span>



			                                          @endif



												</div>



												<div class="col-md-5 {{ $errors->has('lname') ? ' has-error' : '' }}">



													<input class="form-control" type="text" name="lname" id="lname" placeholder="Last Name">



													@if ($errors->has('lname'))



			                                          <span class="help-block">



			                                          <strong>{{ $errors->first('lname') }}</strong>



			                                          </span>



			                                          @endif



												</div>



											</div>



										</div>



									</div>



								</div>



								<div class="row">



									<div class="col-md-6 {{ $errors->has('address1') ? ' has-error' : '' }}">



										<div class="form-group">



											<label class="control-label">Address 1<span class="star-required">*</span></label>



											<input class="form-control" placeholder="Address" id="address1" name="address1">



											@if ($errors->has('address1'))



	                                       <span class="help-block">



	                                       <strong>{{ $errors->first('address1') }}</strong>



	                                       </span>



	                                       @endif



										</div>



									</div>



									<div class="col-md-6">



										<div class="form-group">



											<label class="control-label">Address 2</label>



											<input class="form-control" placeholder="Address" id="address2" name="address2">



										</div>



									</div>



								</div>



								







									<div class="row">



								    <div class="col-md-3">



									<div class="form-group {{ $errors->has('basic_country') ? ' has-error' : '' }}">



										<label class="control-label">Country</label>



										<select name="basic_country" id="countries_states1" data-country="USA"  class="form-control bfh-countries countryId" placeholder="State">



                                          



                                        </select>



                                          @if ($errors->has('basic_country'))



                                          <span class="help-block">



                                          <strong>{{ $errors->first('basic_country') }}</strong>



                                          </span>



                                          @endif



									</div>



								</div>



									<div class="col-md-3 {{ $errors->has('city') ? ' has-error' : '' }}">



										<div class="form-group">



											<label class="control-label">City<span class="star-required">*</span></label>



											<input class="form-control" type="text" name="city" id="" placeholder="City">



											@if ($errors->has('city'))



	                                          <span class="help-block">



	                                          <strong>{{ $errors->first('city') }}</strong>



	                                          </span>



	                                          @endif



										</div>



									</div>



									<div class="col-md-3">



										<div class="form-group">



											<label class="control-label">State<span class="star-required">*</span></label>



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



									</div>



									<div class="col-md-3 {{ $errors->has('zip') ? ' has-error' : '' }}">



										<div class="form-group">



											<label class="control-label">Zip<span class="star-required">*</span></label>



											<input class="form-control" type="text" name="zip" id="zip" placeholder="Zip" data-format="ddddd">



											@if ($errors->has('zip'))



                                          <span class="help-block">



                                          <strong>{{ $errors->first('zip') }}</strong>



                                          </span>



                                          @endif



										</div>



									</div>



								</div>



								<div class="row {{ $errors->has('telephone1') ? ' has-error' : '' }} {{ $errors->has('telephone_type1') ? ' has-error' : '' }}">



									<div class="col-md-4">



										<div class="form-group">



											<label class="control-label">Telephone 1<span class="star-required">*</span></label>



											<input class="form-control input-medium bfh-phone" data-country="countries_states1" type="text" name="telephone1" id="telephone1" placeholder="Telephone" data-format=" (ddd) ddd-dddd">



											@if ($errors->has('telephone1'))



                                          <span class="help-block">



                                          <strong>{{ $errors->first('telephone1') }}</strong>



                                          </span>



                                          @endif



										</div>



									</div>



									<div class="col-md-4">



										<div class="form-group">



											<label class="control-label">Type<span class="star-required">*</span></label>



											<select class="form-control" id="telephone_type1" name="telephone_type1">



												<option value="">Type</option>



												<option value="Office">Office</option>



												<option value="Mobile">Mobile</option>



												<option value="Resid">Res</option>



											</select>



											@if ($errors->has('telephone_type1'))



                                          <span class="help-block">



                                          <strong>{{ $errors->first('telephone_type1') }}</strong>



                                          </span>



                                          @endif



										</div>



									</div>



									<div class="col-md-4">



										<div class="form-group">



											<label class="control-label">Extension</label>



											<input type="text" class="form-control input-medium bfh-phone" id="ext1" readOnly  name='ext1' placeholder="Extension" data-format="ddddd">



										</div>



									</div>



								</div>



								<div class="row">



									<div class="col-md-4">



										<div class="form-group">



											<label class="control-label">Telephone 2</label>



											<input class="form-control input-medium bfh-phone" data-country="countries_states1" type="text" name="telephone2" id="telephone2" placeholder="Telephone" data-format=" (ddd) ddd-dddd">



										</div>



									</div>



									<div class="col-md-4">



										<div class="form-group">



											<label class="control-label">Type</label>



											<select class="form-control" id="telephone_type2" name="telephone_type2">



												<option value="">Type</option>



												<option value="Office">Office</option>



												<option value="Mobile">Mobile</option>



												<option value="Resid">Res</option>



											</select>



										</div>



									</div>



									<div class="col-md-4">



										<div class="form-group">



											<label class="control-label">Extension</label>



											<input type="text" class="form-control input-medium bfh-phone" id="ext2" readOnly  name='ext2' placeholder="Extension" data-format="ddddd">



										</div>



									</div>



								</div>



								<div class="row">



									<div class="col-md-6 {{ $errors->has('email') ? ' has-error' : '' }}">



										<div class="form-group">



											<label class="control-label">Email ID<span class="star-required">*</span></label>



											<input class="form-control" type="text" name="email" id="email" placeholder="Email ID" autofocus="" onblur="checkcontactemail()">



											 @if ($errors->has('email'))



	                                          <span class="help-block">



	                                          <strong>{{ $errors->first('email') }}</strong>



	                                          </span>



	                                          @endif



                                              <div class="emailError1" role="alert" style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;"></div>



										</div>



									</div>



									<div class="col-md-6 {{ $errors->has('fax') ? ' has-error' : '' }}">



										<div class="form-group">



											<label class="control-label">FAX<span class="star-required">*</span></label>



											<input class="form-control input-medium bfh-phone" type="text" name="fax" id="fax" placeholder="FAX" data-format=" (ddd) ddd-dddd">



											@if ($errors->has('fax'))



	                                          <span class="help-block">



	                                          <strong>{{ $errors->first('fax') }}</strong>



	                                          </span>



	                                          @endif



										</div>



									</div>



								</div>



						</div>



!-->



                     <!-- <div class="row">



							<div class="col-md-12">



					   <ul class="pager wizard">



			            <li class="st_previous previous"><a href="javascript: void(0);">Previous</a></li>



			            <li class="pull-left"><a href="https://www.domyinsurance.com">Cancel</a></li>



			            <li class="st_next next"><a href="javascript: void(0);">Next</a></li>



			        </ul>



							</div>



						</div>



					</div>  -->



					



					<div class="tab-pane fade" id="step3">



						<div class="well">



							<div class="row">



								<div class="col-md-6">



									<div class="form-group {{ $errors->has('username') ? ' has-error' : '' }}">



										<label class="control-label">Username<span class="star-required">*</span></label>



										<input class="form-control" type="text" name="username" id="username" placeholder="Username" onblur="checkusername()">



											@if ($errors->has('username'))



	                                          <span class="help-block">



	                                          <strong>{{ $errors->first('username') }}</strong>



	                                          </span>



	                                          @endif



                                              <div class="userError" role="alert" style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;"></div>



									</div>



									



								</div>



								<div class="col-md-6">



									<div class="form-group {{ $errors->has('password') ? ' has-error' : '' }}">



										<label class="control-label">Password<span class="star-required">*</span></label>



										<input class="form-control" type="password" name="password" id="password" placeholder="Password">



										@if ($errors->has('password'))



	                                          <span class="help-block">



	                                          <strong>{{ $errors->first('password') }}</strong>



	                                          </span>



	                                          @endif



									</div>



								</div>



							</div>



							<div class="form-group">



								<input type="checkbox" placeholder="" id="primaryemail" name="primaryemail" onclick="FillBilling(this.form)" class="form-group-checkbox">



								<label>Same as your primary Email</label>



							</div>



							<div class="row">



								<div class="col-md-8">



									<div class="form-group">



										<label class="control-label">Security Q-1 :</label>



										<select name="que1" id="que1" class="form-control">



											<option value="What was your favorite place to visit as a child?">What was your favorite place to visit as a child?</option>



											<option value="Who is your favorite actor, musician, or artist?">Who is your favorite actor, musician, or artist?</option>



											<option value="What is the name of your favorite pet?">What is the name of your favorite pet?</option>



											<option value="In what city were you born?">In what city were you born?</option>



											<option selected="" value="What is the name of your first school?">What is the name of your first school?</option>



										</select>



										  @if ($errors->has('que1'))



                                          <span class="help-block">



                                          <strong>{{ $errors->first('que1') }}</strong>



                                          </span>



                                          @endif



									</div>



								</div>



								<div class="col-md-4">



									<div class="form-group">



										<label class="control-label">Answer Q-1 :</label>



										<input type="text" class="form-control" placeholder="" name="ans1">



										@if ($errors->has('ans1'))



                                          <span class="help-block">



                                          <strong>{{ $errors->first('ans1') }}</strong>



                                          </span>



                                          @endif



									</div>



								</div>



							</div>



							



							<div class="row">



								<div class="col-md-8">



									<div class="form-group">



										<label class="control-label">Security Q-2 :</label>



										<select name="que2" id="que2" class="form-control">



											<option value="What is your favorite movie?">What is your favorite movie?</option>



											<option value="What was the make of your first car?">What was the make of your first car?</option>



											<option value="What is your favorite color?" selected="">What is your favorite color?</option>



											<option value="What is your father middle name?">What is your father's middle name?</option>



											<option value="What is the name of your first grade teacher?">What is the name of your first grade teacher?</option>



										</select>



										  @if ($errors->has('que2'))



                                          <span class="help-block">



                                          <strong>{{ $errors->first('que2') }}</strong>



                                          </span>



                                          @endif



									</div>



								</div>



								<div class="col-md-4">



									<div class="form-group">



										<label class="control-label">Answer Q-2 :</label>



										<input type="text" class="form-control" placeholder="" name="ans2" >



										@if ($errors->has('ans2'))



                                          <span class="help-block">



                                          <strong>{{ $errors->first('ans2') }}</strong>



                                          </span>



                                          @endif



									</div>



								</div>



							</div>



							



							<div class="row">



								<div class="col-md-8">



									<div class="form-group">



										<label class="control-label">Security Q-3 :</label>



										<select name="que3" id="que3" class="form-control">



											<option value="What was your high school mascot?">What was your high school mascot?</option>



											<option value="Which is your favorite web browser?" selected="">Which is your favorite web browser?</option>



											<option value="In what year was your father born?">In what year was your father born?</option>



											<option value="What is the name of your favorite childhood friend?">What is the name of your favorite childhood friend?</option>



											<option value="What was your favorite food as a child?">What was your favorite food as a child?</option>



										</select>



										  @if ($errors->has('que3'))



                                          <span class="help-block">



                                          <strong>{{ $errors->first('que3') }}</strong>



                                          </span>



                                          @endif



									</div>



								</div>



								<div class="col-md-4">



									<div class="form-group">



										<label class="control-label">Answer Q-3 :</label>



										<input type="text" class="form-control" placeholder="" name="ans3" >



										@if ($errors->has('ans3'))



                                          <span class="help-block">



                                          <strong>{{ $errors->first('ans3') }}</strong>



                                          </span>



                                          @endif



									</div>



								</div>



							</div>



							<div class="row">



								<div class="col-md-12">



									<div class="form-group {{ $errors->has('term') ? ' has-error' : '' }}">



										<input type="checkbox" name="term" value="1" id="term" class="form-group-checkbox" >



										<label class="control-label">I Agree All 



										<a href="#" data-toggle="modal" data-target="#termsModal">Terms and Conditions</a><span class="star-required">*</span></label>



										@if ($errors->has('term'))



                                          <span class="help-block">



                                          <strong>{{ $errors->first('term') }}</strong>



                                          </span>



                                          @endif



									</div>



								</div>



							</div>



							<div class="modal fade" id="termsModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">



                                   <div class="modal-dialog" role="document">



                                      <div class="modal-content">



                                         <div class="modal-header">



                                            <h5 class="modal-title" id="exampleModalLabel" style="display: inline">Terms and Condition</h5>



                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">



                                            <span aria-hidden="true">&times;</span>



                                            </button>



                                         </div>



                                         



                                            {{csrf_field()}}



                                            <div class="modal-body">



												@if(isset($description))



                                               <p>{{$description->description}}</p>



											   @endif



                                            </div>



                                            <div class="modal-footer">



                                               <button type="button" id="add_opt_bname" class="btn btn-primary">Save</button>



                                               <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>



                                            </div>



                                         



                                      </div>



                                   </div>



                                </div>



						</div>



                  



						<div class="row">



						    <div class="col-md-12">



						    <ul class="pager wizard">



			           



                            <li class="st_previous previous"><a href="javascript: void(0);"  style=" background: #278ddb !important;">Previous</a></li>



			            <li class="pull-left" ><a href="{{url('/')}}"  style=" background: #278ddb !important;    margin-left: 5px;">Cancel</a></li>



			            <li class="pull-right">	<button type="submit" style=" background: #278ddb !important;" class="btn btn-default btn-success next">Create My Account </button></li>



			        </ul>



						</div>



					</div>



                    <!-- <div class="row">



							<div class="col-md-12">



					   <ul class="pager wizard">



			          



			            <li class="st_next next"><a href="javascript: void(0);">Next</a></li>



			        </ul>



							</div>



						</div> -->



					</div>



				</div>



				</form>



			</div>



				</div>



			</div>



			<div class="clearfix"></div>



		</div>



	</div>



</div>











<script type="text/javascript" src="https://cdn.jsdelivr.net/bootstrap.wizard/1.3.2/jquery.bootstrap.wizard.min.js"></script>



<!--<script src="//cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap-wizard/1.2/jquery.bootstrap.wizard.min.js"></script>-->



<script type="text/javascript" src="{{URL::asset('public/frontcss/js/bootstrap.validation.min.js')}}"></script>



<script type="text/javascript" src="{{URL::asset('public/frontcss/js/bootstrapvalidator.min.js')}}"></script>

<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js" type="text/javascript"></script>



<script>

$("#agent").change(function(){



	var status = this.value;



	if(status=="Agent")

	{

		$('.showagency1').show();

		$('.showagency').hide();

	}else{

		$('.showagency1').hide();

		$('.showagency').show();

	}



	});

	   function checkemail() {



    	// var basic_email = $('#basic_email').val();



    	//      var _token = $('input[name="_token"]').val();



        //  $.ajax({



        //     // url:"{{URL::to('/broker-agent/check_email11')}}",



		// 	url: "{{route('broker-agent.emailValidation')}}",



        //     method:"GET",



        //     data:{basic_email:basic_email, _token:_token},



        //     success:function(data1){



        //     	//alert(data1);



        //     	if(data1==0)



        //     	{



            		



        //     		$('#basic_email').val('');







        //     	}



               



               



        //         //  $("#lbl_title").empty();



        //         // for(var i =0;i<json.length;i++){



        //         //     $('.client1').show(); 



        //         //     $('#clientno').val(json[i]['filename']);



        //         // }



        //         // $('#countryList').empty();



        //     }



        //  });



		var basic_email = $('#basic_email').val();



                        if(basic_email != ''){



                            $.ajaxSetup({



                                headers: {



                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')



                                }



                            });



                            $.ajax({



								// alert(dsefwdr);



                                type: "GET",



                                url: "{{route('broker-agent.emailValidation')}}",



                                data: {



                                    basic_email:basic_email,



                                },



                                dataType: "json",



								// alert(result);



                                success: function (result, status, xhr) {



                                    if(result['basic_email'] === basic_email){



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



     



    }











    // function checkcontactemail() {



    	



	// 	var email = $('#email').val();



    //                     if(email != ''){



    //                         $.ajaxSetup({



    //                             headers: {



    //                                 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')



    //                             }



    //                         });



    //                         $.ajax({



	// 							// alert(dsefwdr);



    //                             type: "GET",



    //                             url: "{{route('broker-agent.contactemailValidation')}}",



    //                             data: {



    //                                 email:email,



    //                             },



    //                             dataType: "json",



	// 							// alert(result);



    //                             success: function (result, status, xhr) {



    //                                 if(result['email'] === email){



    //                                     $('.emailError1').text('The email has already been taken.').show();  



    //                                     $(':button[type="submit"]').prop('disabled', true);



    //                                 }



    //                                 else{



    //                                     $('.emailError1').text('').hide();  



    //                                     $(':button[type="submit"]').prop('disabled', false);



    //                                 }







    //                             },



    //                         });



    //                     }



     



    // }







    function checkusername() {



    	



		var username = $('#username').val();



                        if(username != ''){



                            $.ajaxSetup({



                                headers: {



                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')



                                }



                            });



                            $.ajax({



								// alert(dsefwdr);



                                type: "GET",



                                url: "{{route('broker-agent.checkusername')}}",



                                data: {



                                    username:username,



                                },



                                dataType: "json",



								// alert(result);



                                success: function (result, status, xhr) {



                                    if(result['username'] === username){



                                        $('.userError').text('The Username has already been taken.').show();  



                                        $(':button[type="submit"]').prop('disabled', true);



                                    }



                                    else{



                                        $('.userError').text('').hide();  



                                        $(':button[type="submit"]').prop('disabled', false);



                                    }







                                },



                            });



                        }



     



    }



$(document).ready(function() {



$.ajaxSetup({



	headers:{'X-CSRF-Token': $('input[name="_token"]').val()}



});







    // You don't need to care about this function



    // It is for the specific demo



    function adjustIframeHeight() {



        var $body   = $('body'),



                $iframe = $body.data('iframe.fv');



        if ($iframe) {



            // Adjust the height of iframe



            $iframe.height($body.height());



        }



    }







	$('input').on('keyup',function() {



      var input = $(this).val();



      var name = $(this).attr('name');



      if(input)



      {



         if(name == 'city' || name == 'zip')



         {



            var city = $('#city').val();



            var state = $('#state1').val();



            var zip = $('#zip1').val();



            if(city !== '' && state !== '' && zip !== '')



            {



               



               $(this).parent().parent().parent().parent().find('.Req_S').hide();



            }



            else



            {



              



               $(this).parent().parent().parent().parent().find('.Req_S').show();



            }



         }



         else if(name == 'basic_telephone1')



         {



            var telephone1 = $('#basic_telephone1').val();



            var telephone_type1 = $('#telephone_type1').val();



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



         if(name == 'city' || name == 'zip' || name == 'telephone1')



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



   $('select').on('change',function() {



      var input = $(this).val();



      var name = $(this).attr('name');



      if(input)



      {



         if(name == 'state')



         {



            var city = $('#city').val();



            var state = $('#state1').val();



            var zip = $('#zip1').val();



            if(city !== '' && state !== '' && zip !== '')



            {



               $(this).parent().parent().parent().parent().find('.Req_S').hide();



            }



         }



         else if(name == 'telephone_type1')



         {



            var telephone1 = $('#telephone1').val();



            var telephone_type1 = $('#basic_telephone_type1').val();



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



         if(name == 'state' || name == 'basic_telephone_type1')



         {



            $(this).parent().parent().parent().parent().find('.Req_S').show();



         }



         else



         {



            $(this).parent().parent().find('.Req_S').show();



         }



      }



   });



   







    $('#Agentregister').formValidation({



            framework: 'bootstrap',



            icon: {



                valid: 'glyphicon glyphicon-ok',



                invalid: 'glyphicon glyphicon-remove',



                validating: 'glyphicon glyphicon-refresh'



            },



            // This option will not ignore invisible fields which belong to inactive panels



            



            fields: {



            	



                company_name: {



                    validators: {



                        notEmpty: {



                            message: 'The Company Name is required'



                        }



                    }



                },



                agency_name: {



                    validators: {



                        notEmpty: {



                            message: 'The Agency Name is required'



                        }



                    }



                },



                basic_address1: {



                    validators: {



                        notEmpty: {



                            message: 'The Address1 is required'



                        }



                    }



                },



                basic_country: {



                    validators: {



                        notEmpty: {



                            message: 'The Country is required'



                        }



                    }



                },



                basic_city: {



                    validators: {



                        notEmpty: {



                            message: 'The City is required'



                        }



                    }



                },



                basic_state: {



                    validators: {



                        notEmpty: {



                            message: 'The State is required'



                        }



                    }



                },



                basic_zip1: {



                    validators: {



                        notEmpty: {



                            message: 'The Zip is required'



                        }



                    }



                },



                basic_telephone1: {



                    validators: {



						required : true,



                        pattern: /^[+]*[(]{0,9}[0-9]{0,9}[)]{0,9}[-\s\./0-9]*$/,



                        notEmpty: {



                            message: 'The Telephone1 is required'



                        }



                    }



                },



                basic_telephone_type1: {



                    validators: {



                        notEmpty: {



                            message: 'The Telephone Type is required'



                        }



                    }



                },



                



                basic_email: {



                	validators: {



                        notEmpty: {



                            message: 'The email address is required'



                        },



                        emailAddress: {



                            message: 'The email address is not valid'



                        },



                      



                      



                    }



                



                },



			// 	basic_email:{



			// 		basic_email: true,



            //     remote: function (){



            //             var basic_email = $('#basic_email').val();



            //             if(basic_email != ''){



            //                 $.ajaxSetup({



            //                     headers: {



            //                         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')



            //                     }



            //                 });



            //                 $.ajax({



			// 					// alert(dsefwdr);



            //                     type: "POST",



            //                     url: "{{route('broker-agent.emailValidation')}}",



            //                     data: {



            //                         basic_email:basic_email,



            //                     },



            //                     dataType: "json",



			// 					// alert(result);



            //                     success: function (result, status, xhr) {



            //                         if(result['basic_email'] === basic_email){



            //                             $('.emailError').text('The email has already been taken.').show();  



            //                             $(':button[type="submit"]').prop('disabled', true);



            //                         }



            //                         else{



            //                             $('.emailError').text('').hide();  



            //                             $(':button[type="submit"]').prop('disabled', false);



            //                         }







            //                     },



            //                 });



            //             }



            //         },



            // },



                basic_fax1: {



                    validators: {



                        notEmpty: {



                            message: 'The Fax is required'



                        }



                    }



                },



                // fname: {



                //     validators: {



                //         notEmpty: {



                //             message: 'The First Name is required'



                //         }



                //     }



                // },



                // mname: {



                //     validators: {



                //         notEmpty: {



                //             message: 'The Middle Name is required'



                //         }



                //     }



                // },



                // lname: {



                //     validators: {



                //         notEmpty: {



                //             message: 'The Last Name is required'



                //         }



                //     }



                // },



                // address1: {



                //     validators: {



                //         notEmpty: {



                //             message: 'The Address 1 is required'



                //         }



                //     }



                // },



                // country: {



                //     validators: {



                //         notEmpty: {



                //             message: 'The Country is required'



                //         }



                //     }



                // },



                // city: {



                //     validators: {



                //         notEmpty: {



                //             message: 'The City is required'



                //         }



                //     }



                // },



                // state: {



                //     validators: {



                //         notEmpty: {



                //             message: 'The State is required'



                //         }



                //     }



                // },



                // zip: {



                //     validators: {



                //         notEmpty: {



                //             message: 'The Zip is required'



                //         }



                //     }



                // },



                // telephone1: {



                //     validators: {



                //         notEmpty: {



                //             message: 'The Telephone1 is required'



                //         }



                //     }



                // },



                // telephone_type1: {



                //     validators: {



                //         notEmpty: {



                //             message: 'The Telephone Type is required'



                //         }



                //     }



                // },



                // email: {



                //     validators: {



                //         notEmpty: {



                //             message: 'The email address is required'



                //         },



                //         emailAddress: {



                //             message: 'The email address is not valid'



                //         }



                //     }



                // },



				



                // fax: {



                //     validators: {



                //         notEmpty: {



                //             message: 'The Fax is required'



                //         }



                //     }



                // },



                username: {



                    validators: {



                        notEmpty: {



                            message: 'The Username is required'



                        }



                    }



                },



                password: {



                    validators: {



                        notEmpty: {



                            message: 'The Password is required'



                        }



                    }



                },



                term: {



                    validators: {



                        notEmpty: {



                            message: 'Terms and Conditions is required'



                        }



                    }



                }



                



            }



        })



        .bootstrapWizard({



            tabClass: 'nav nav-pills',



            onTabClick: function(tab, navigation, index) {



                return validateTab(index);



            },



            onNext: function(tab, navigation, index) {



                var numTabs    = $('#Agentregister').find('.tab-pane').length,



                    isValidTab = validateTab(index - 1);



                if (!isValidTab) {



                    return false;



                }







                if (index === numTabs) {



                    // We are at the last tab







                    // Uncomment the following line to submit the form using the defaultSubmit() method



                    // $('#Agentregister').formValidation('defaultSubmit');







                    // For testing purpose



                    $('#completeModal').modal();



                }







                return true;



            },



            onPrevious: function(tab, navigation, index) {



                return validateTab(index + 1);



            },



            onTabShow: function(tab, navigation, index) {



                // Update the label of Next button when we are at the last tab



                var numTabs = $('#Agentregister').find('.tab-pane').length;



                $('#Agentregister')



                    .find('.next')



                        .removeClass('disabled')    // Enable the Next button



                        .find('a')



                        .html(index === numTabs - 1 ? 'Install' : 'Next');







                // You don't need to care about it



                // It is for the specific demo



                adjustIframeHeight();



            }



        });







    function validateTab(index) {



        var fv   = $('#Agentregister').data('formValidation'), // FormValidation instance



            // The current tab



            $tab = $('#Agentregister').find('.tab-pane').eq(index);







        // Validate the container



        fv.validateContainer($tab);







        var isValidStep = fv.isValidContainer($tab);



        if (isValidStep === false || isValidStep === null) {



            // Do not jump to the target tab



            return false;



        }







        return true;



    }



	$(document).on('change','.countryId', function()



   	{



       var id = $(this).val();



       if(id=='USA')



       {



            $(".phone").mask("(999) 999-9999");



       



            $("#basic_telephone1").mask("(999) 999-9999");



            $("#basic_telephone2").mask("(999) 999-9999");



            $("#basic_fax1").mask("(999) 999-9999");



            $("#basic_zip1").mask("99999");



            



         



       }



       else if(id=='IND')



       {



            $("#basic_telephone1").mask("99999 99999");



            $("#basic_telephone2").mask("99999 99999");



            $("#basic_fax1").mask("99999 99999");



            $("#basic_zip1").mask("999999");



			



       }



   });







	



});



</script>



<script>



$("#basic_telephone1").mask("(999) 999-9999");



$("#basic_telephone2").mask("(999) 999-9999");



$("#basic_fax1").mask("(999)-999-9999");



</script>



<script>



var dat2 = $('#basic_ext1').val();



$('#basic_telephone_type1').on('change', function() {



if(this.value=='Office')



{



document.getElementById('basic_ext1').removeAttribute('readonly');



$('#basic_ext1').val();



}



else



{



document.getElementById('basic_ext1').readOnly =true;



  $('#basic_ext1').val('');



}



})



</script>



<script>



var dat2 = $('#basic_ext2').val();



$('#basic_telephone_type2').on('change', function() {



if(this.value=='Office')



{



document.getElementById('basic_ext2').removeAttribute('readonly');



$('#basic_ext2').val();



}



else



{



document.getElementById('basic_ext2').readOnly =true;



  $('#basic_ext2').val('');



}



})



</script>



<script> 



	function FillBilling(f) { 



		if(f.primaryemail.checked == true) { f.username.value = f.basic_email.value;  } } 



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



@endsection()



<script type="text/javascript">



    $(document).ready(function(){



        $("#button").click(function(){



            location.reload(true);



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




document.addEventListener('DOMContentLoaded', function () {
    const basicPhoneInput = document.getElementById('basic_telephone1');

    basicPhoneInput.addEventListener('input', function (e) {

        let x = e.target.value.replace(/\D/g, '').match(/(\d{0,3})(\d{0,3})(\d{0,4})/);
        

        e.target.value = !x[2] 
            ? x[1] 
            : '(' + x[1] + ') ' + x[2] + (x[3] ? '-' + x[3] : '');
    });
});

document.addEventListener('DOMContentLoaded', function () {
    const basicPhone2Input = document.getElementById('basic_telephone2');

    basicPhone2Input.addEventListener('input', function (e) {
        let x = e.target.value.replace(/\D/g, '').match(/(\d{0,3})(\d{0,3})(\d{0,4})/);
        

        e.target.value = !x[2] 
            ? x[1] 
            : '(' + x[1] + ') ' + x[2] + (x[3] ? '-' + x[3] : '');
    });
});

 

</script>



