@extends('broker-agent.layouts.app')

@section('main-content')

<style type="text/css">

.help-block strong { color:red; text-align:left !important; float:left; width:100%; margin:5px 0 10px; }

.auth-box .left {width: 100%;padding: 0 0;float: inherit;}

.auth-box{ height:auto;}

.form-group {text-align: left;}



.width97{width:97% !important}

.star-required {

        color: red;

        position: relative;

        right: -2px;

        font-size: 23px;

        top: 12px;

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

</style>

<div class="vertical-align-wrap">

	<div class="vertical-align-middle">

		<div class="auth-box ">

			<div class="left">

				<div class="content">

					<div class="header">

						<div class="logo text-center"><img src="{{URL::asset('public/agentlogin/img/logo-login.png')}}" alt=""></div>

					</div>

                    <div id="myWizard">

                        <form method="post" class="Agentregister" id="Agentregister" action="{{route('memberregistration.store')}}" enctype="multipart/form-data">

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

                           

                                <center><p class="login-title">Member Registration</p></center>

                                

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

                            <div class="tab-content">

                                <div class="tab-pane fade in active" id="step1">

                                    <div class="well">

                                        <div class="row">

                                            <div class="col-md-6">

                                                <div class="form-group">

                                                    <label class="control-label">Register as a</label>

                                                    <select name="agent" id="agent" class="form-control agent">

                                                        <option value="Personal" id="personal">Personal</option>

                                                        <option value="Business" id="business">Business</option>

                                                       

                                                    </select>

                                                </div>

                                            </div>



                                            <div class="col-md-6">

                                                <div class="form-group">

                                                    <label class="control-label">Position</label>

                                                    <select name="position" id="position" class="form-control agent">

                                                    <option value="">Position</option>

                                                                <option value="Manager">Manager</option>

                                                                <option value="CEO">CEO</option>

                                                       

                                                    </select>

                                                </div>

                                            </div>

                                          

                                            <!-- <input class="form-control" type="hidden" value="<?php echo "AGT".'-'.mt_rand(100,999); ?>" name="cus_id" id="cus_id" placeholder="ID"> -->

                                            </div>

                                           <div class="row">

                                                <div class="col-md-6 per" id="business_div">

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

                                                

                                                <div class="col-md-6 per" id="business_div">

                                                    <div class="form-group {{ $errors->has('business_name') ? ' has-error' : '' }}">

                                                        <label class="control-label">Business Name<span class="star-required">*</span></label>

                                                        <input class="form-control" type="text" name="business_name" id="agency_name" placeholder="Business Name">

                                                        @if ($errors->has('business_name'))

                                                        <span class="help-block">

                                                        <strong>{{ $errors->first('business_name') }}</strong>

                                                        </span>

                                                        @endif

                                                    </div>

                                                </div>

                                            </div>



                                            <div class="form-group">

											<label class="control-label">Name <span class="star-required">*</span></label>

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

                                          

                                                

                                            <div class="row">

                                                <div class="col-md-6 per">

                                                    <div class="form-group {{ $errors->has('basic_address1') ? ' has-error' : '' }}">

                                                        <label class="control-label"><span class="bus">Business </span>Address  :(Physical Address)<span class="star-required">*</span></label>

                                                        <input class="form-control"  placeholder="Business Address" id="basic_address1" name="business_address">

                                                        @if ($errors->has('basic_address1'))

                                                    <span class="help-block">

                                                    <strong>{{ $errors->first('basic_address1') }}</strong>

                                                    </span>

                                                    @endif

                                                    </div>

                                                </div>

                                                <div class="col-md-6 per" >

                                                    <div class="form-group">

                                                        <label class="control-label"><span class="bus">Business </span>Address 1 :(Physical Address)</label>

                                                        <input class="form-control"  placeholder="Business Address" id="basic_address2" name="business_address1"> 

                                                    </div>

                                                </div>

                                            </div>

                                            <div class="row">

                                                <div class="col-md-6 address">

                                                    <div class="form-group {{ $errors->has('basic_address1') ? ' has-error' : '' }}">

                                                        <label class="control-label"> Address  :(Physical Address)<span class="star-required">*</span></label>

                                                        <input class="form-control"  placeholder=" Address" id="basic_address1" name="basic_address1">

                                                        @if ($errors->has('basic_address1'))

                                                    <span class="help-block">

                                                    <strong>{{ $errors->first('basic_address1') }}</strong>

                                                    </span>

                                                    @endif

                                                    </div>

                                                </div>

                                                <div class="col-md-6  address">

                                                    <div class="form-group">

                                                        <label class="control-label"> Address 1 :(Physical Address)</label>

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

                                                        <input class="form-control " type="text" name="basic_zip" id="basic_zip1" maxlength="5" placeholder="Zip" data-format="ddddd">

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

                                                            <li class="pull-left"><a href="{{url('/')}}">Cancel</a></li>

                                                            <!-- <li class="st_next next" ><a href="javascript: void(0);">Next</a></li> -->

                                                            <li class="st_next next"><a href="javascript: void(0);">Next</a></li>

                                                            </ul>

                                                    </div>

                                                </div>

                                    </dvi>

                                 </div>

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

												@if(count($description))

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

			           

                            <li class="st_previous previous"><a href="javascript: void(0);">Previous</a></li>

			            <li class="pull-left"><a href="{{url('/')}}">Cancel</a></li>

			            <li class="pull-right">	<button type="submit" class="btn btn-default btn-success next">Create My Account </button></li>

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





<script type="text/javascript" src="https://cdn.jsdelivr.net/bootstrap.wizard/1.3.2/jquery.bootstrap.wizard.min.js"></script>

<script type="text/javascript" src="{{URL::asset('public/frontcss/js/bootstrap.validation.min.js')}}"></script>

<script type="text/javascript" src="{{URL::asset('public/frontcss/js/bootstrapvalidator.min.js')}}"></script>



<script>

    // $('.bus').hide();

    $('.per').hide();

    $('select[name=agent]').change(function () {

        if (this.value == 'Personal') {

            

            $('.per').hide();

            $('.address').show();

            

            // $('.bus').hide();

            $('.per1').show();

            $('#company_name').removeAttr('required');

            $('#business_name').removeAttr('required');

        } else if (this.value == 'Business') {

            $('.per1').hide();

            $('.bus').show();

            $('.per').show();

            $('.address').hide();

             $('#company_name').addAttr('required');

             $('#business_name').addAttr('required');

        }

    });





//     $(document).ready(function(){

	

// 	$("#business_div").hide();

// 		// $("#image_div").hide();

// 		// $("#desc_div").hide();





//    $("#personal").click(function(){

// 		// $("#image_div").show();

// 		// $("#personal_div").show();

// 		$("#business_div").hide();

// 	});

	

// 	$("#business").click(function(){

// 		$("#business_div").show();

// 		// $("#image_div").hide();

// 		// $("#desc_div").hide();

// 	});

// });

</script>

<script>

	   function checkemail() {

    	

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

                                url: "{{route('customers.emailValidation')}}",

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

            var zip = $('#basic_zip1').val();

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

         if(name == 'city' || name == 'basic_zip' || name == 'telephone1')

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

            var zip = $('#basic_zip1').val();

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

			

                basic_fax1: {

                    validators: {

                        notEmpty: {

                            message: 'The Fax is required'

                        }

                    }

                },

                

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

$("#basic_fax1").mask("(999) 999-9999");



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

    

</script>

@endsection