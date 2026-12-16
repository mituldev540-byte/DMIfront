@extends('front-section.app')

@section('main-content')

@php
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\DB;
@endphp
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<style type="text/css">

.help-block strong { color:#a94442; font-size:15px; font-weight:normal; margin-left:28px; }

.help-block { color:#a94442; }

#residential-error { position:absolute; top:-18px; }

.navbar.slider-from-navbar { opacity:0; pointer-events:none; min-height:auto; }

.step-box { border-top:0;     margin-bottom: 60px !important;}

.slider-from { margin: 20px 0 60px; }

.slider-from-tab { float:left; width:100%; padding:0px;border: 2px solid #f2f2f2; }

.resi { display: none;} 

.commmerical { display:none;}

.plus { font-size:25px !important; padding: 3px 0 0 10px !important; }

.create_my { margin:0 auto; width:100%; float:left; text-align:center; }

.create_my_btn { 



    z-index: 1000;

       margin-top: 10px;
    margin-left: 50%;

    position: relative;

    padding: 7px 12px;}

    .description {

  padding-left: 15px;

  border-left: 2px solid #000;

}

ul.breadcrumbs {

  padding: 0px;

  font-size: 0px;

  line-height: 0px;

  display: inline-block;

  width:100%;

  height: 40px;

}

ul.breadcrumbs li {

  position: relative;

    margin: 0px 0px;

    padding: 0px;

    list-style: none;

    list-style-image: none;

    display: inline-block;

    width: 33.2%;

    text-align: center;

    transition: 0.3s ease;

}

ul.breadcrumbs li.active:before {

  border-left: 10px solid #f1b306;

}

ul.breadcrumbs li:before {

  content: "";

  position: absolute;

  right: -9px;

  top: -1px;

  z-index: 20;

  border-left: 10px solid #fff;

  border-top: 22px solid transparent;

  border-bottom: 22px solid transparent;

  transition: 0.3s ease;

}

ul.breadcrumbs li:after {

  content: "";

  position: absolute;

  right: -10px;

  top: -1px;

  z-index: 10;

  border-left: 10px solid #ccc;

  border-top: 22px solid transparent;

  border-bottom: 22px solid transparent;

}

ul.breadcrumbs li.active a {

  color: #ffffff;

  background: #f1b306;

}

ul.breadcrumbs li.first {

  border-left: none;

}

ul.breadcrumbs li.first a {

  

  padding-left: 20px;

  border-radius: 5px 0px 0px 5px;

}

ul.breadcrumbs li.last:before {

  display: none;

}

ul.breadcrumbs li.last:after {

  display: none;

}

ul.breadcrumbs li.last a {

  padding-right: 20px;

  border-radius: 0px 5px 5px 0px;

}

ul.breadcrumbs li a {

  display: block;

  font-size: 18px;

  line-height: 40px;

  color: #757575;

  padding: 0px 15px 0px 25px;

  text-decoration: none;

  background: #fff;

  border: 1px solid #ddd;

  white-space: nowrap;

  overflow: hidden;

  transition: 0.3s ease;

}

.login-heading h4{

    color:#ffffff;

}

@media (max-width: 1600px){

    /* .web-home-banner{

        height:710px;

    } */

}
@media (max-width: 991px){

.form-group-login label {
    padding-left: 15px;
}

.footer-col.footer-about img {
    margin: auto;
}


}


/* ===========================
        FOOTER STYLES
    =========================== */
    :root {
        --primary-blue: #0d6efd;
        --transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    }

    #site-footer {
        background: #1e3a5f;
        color: #fff;
        font-size: 0.88rem;
        padding-left: 0px;
        margin-left: 0px;
        position: relative;
    }
    
    .footer-wave-wrapper {
        position: absolute;
        top: -98px;
        left: 0;
        width: 100%;
        overflow: hidden;
        line-height: 0;
    }
    
    .footer-wave {
        display: block;
        width: calc(100% + 1.3px);
        height: 100px;
    }

    .footer-top {
        padding: 30px 5% 30px;
        border-bottom: 1px solid rgba(255,255,255,0.07);
    }
    
    .footer-grid { 
        display: grid; 
        grid-template-columns: 300px 1fr; 
        gap: 60px; 
        max-width: 1400px; 
        margin: 0 auto; 
    }
    
    .footer-about p {
        color: rgba(255,255,255,0.7);
        font-size: 13px;
        line-height: 1.6;
        margin-bottom: 20px;
        margin-top: 15px;
    }
    
    .social-icons a {
        width: 32px;
        height: 32px;
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        margin-right: 8px;
        transition: 0.3s;
    }
    
    .social-icons a:hover {
        background: var(--primary-blue);
        border-color: var(--primary-blue);
    }

    .quick-links-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
    .quick-links ul { padding: 0; margin: 0; list-style: none; }
    
    .footer-col h4 {
        font-size: 16px; color: #fff; font-weight: bold; margin-bottom: 20px;
        padding-bottom: 12px; border-bottom: 1px solid rgba(255,255,255,0.1); text-align: left;
    }
    .footer-col ul li { margin-bottom: 12px; }
    .footer-col ul li a { color: rgba(255,255,255,0.8); display: flex; align-items: center; gap: 8px; transition: var(--transition); font-size: 13px; text-decoration: none;}
    .footer-col ul li a i { font-size: 0.7rem; color: #fff; }
    .footer-col ul li a:hover { color: #fff; padding-left: 4px; }

    /* Footer Bottom */
    .footer-bottom { padding: 20px 0px; background: #1e3a5f; }
    .footer-bottom-inner { max-width: 1415px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; padding: 0px 20px; }
    .footer-bottom p { font-size: 13px; color: rgba(255,255,255,0.6); margin:0;}
    .footer-bottom-links a { color: rgba(255,255,255,0.6); text-decoration: none; font-size: 13px; margin: 0 5px; transition: 0.3s;}
    .footer-bottom-links a:hover { color: #fff; }

    .footer-col.footer-about {
         border-right: 2px solid #ffffff12 !important;
         padding-right: 32px !important;
    }

    .footer-col.quick-links {
        margin-top: auto;
        margin-bottom: auto;
        margin-left: auto;
        margin-right: auto;
    }

    @media (max-width: 1100px) { 
        .footer-grid { grid-template-columns: 1fr; gap: 40px; text-align: center; } 
        .footer-col h4 { text-align: center; }
        .footer-col ul li a { justify-content: center; }
        .social-icons { justify-content: center; display: flex; }
        .footer-col.footer-about { border-right: none !important; padding-right: 0 !important; }
    }
    @media (max-width: 768px) {
        .quick-links-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 600px) {
        .quick-links-grid { grid-template-columns: 1fr; }
        .footer-top { padding: 40px 5%; }
        .footer-bottom-inner { flex-direction: column; text-align: center; justify-content: center;}
    }


    div#step_one .well.slider-from-tab {
        border-top-left-radius: 20px !important;
        border-top-right-radius: 20px;
        border: 0;
    }
    div#step_one .well.slider-from-tab h3.login-heading.text-center {
        margin-top: 0;
        border-top-left-radius: 20px !important;
        border-top-right-radius: 20px;
    }
    .form-group-login input[type=text], .form-group-login input[type=email], .form-group-login input[type=password], .form-group-login select {
        border-radius: 10px !important;
        border: 1px solid #e0e0e0 !important;
        background: #fff !important;
    }
</style>

<script src='https://www.google.com/recaptcha/api.js'></script>

<div class="web-home-banner">

			<div class="home-banner">

			    @if ( session()->has('success') )

				<div class="col-md-12 alert alert-success alert-dismissable">{{session()->get('success') }}</div>

				@endif

				@if ( session()->has('error') )

				<div class="col-md-12 alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>

				@endif

				<div class="container">

					<div class="step-box">

						<form method="post" class="Customerregister" id="Customerregister" action="{{route('customerthank.store')}}" enctype="multipart/form-data">

                        {{csrf_field()}} 

					

					<div class="smartwizard" id="smartwizard">		

						<div class="navbar slider-from-navbar">

							<div class="navbar-inner">

								<ul class="nav nav-pills nav-justified">

									<li class="active"><a href="#step_one" data-toggle="tab" data-step="1">Insurance Quote</a></li>

									<li><a href="#step_two" data-toggle="tab" data-step="2">Bond</a></li>

									<li><a href="#step_three" data-toggle="tab" data-step="3">Applicant Information</a></li>

									<li><a href="#step_four" data-toggle="tab" data-step="4">xyz</a></li>

									<li><a href="#step_five" data-toggle="tab" data-step="5">xyz1</a></li>

								</ul>

							</div>

						</div>



						<div class="tab-content slider-from" style="padding: 0;border-top-left-radius: 20px !important;border-top-right-radius: 20px;">

							<div class="tab-pane fade in active" id="step_one">

							    <!--<div class="">-->

							        <div class="well slider-from-tab">

    							<form action="" method="post" id="autoajax1">

                                {{csrf_field()}}

                                        

                                       <input type="hidden" name="insurance_type" id="insurance_type" class="insurance_type" value="{{ request('get_type') }}">

                                        <input type="hidden" name="residential" class="residential" value="{{ request('get_instype') }}">

    									<!--<h3 class="login-head auto-ins-tit "> <span class="pull-center" >Email Confirmation</span></h3>-->

    									<h3 class="login-heading text-center" style="margin-top:0px;">Email Confirmation</h3>

    									<div class="form-group-login per_type">

                                            <label class="col-md-4 control-label">Name  :  <span style="color:red;font-size: 30px;vertical-align: middle;"> * </span></label>

                                            <div class="col-md-8">

                                                <div class="row" style="margin-bottom:0px !important;">

                                                    <div class="col-sm-6 col-md-6 col-xs-6">

                                                        <input type="text" class="form-control fname_ai fnme ent ent1" name="fname_ai" id="fname_ai" value="" placeholder="First Name"  aria-required="true" aria-invalid="false">

                                                    </div>

                                                    <div class="col-md-6 col-sm-6 col-xs-6" style="padding-left:0px;">

                                                        <input type="text" class="form-control lname_ainone lname_ai lnme ent ent1" name="lname_ai" id="lname_ai"  value="" placeholder="Last Name"  aria-required="true" aria-invalid="false">

                                                    </div>

                                                </div>

                                            </div>

                                            <div class="clear"></div>

                                        </div>

                                        

                                        <div class="form-group-login commer_type" style="display:none;">

                                            <label class="col-md-4 control-label">Company Name  :  <span style="color:red;font-size: 30px;vertical-align: middle;"> * </span></label>

                                            <div class="col-md-8">

                                                <div class="row" style="margin-bottom:0px !important;">

                                                    <div class="col-sm-12 col-md-12 col-xs-12">

                                                        <input type="text" class="form-control company_name_ainone company_name_ai ent ent1" name="company_name_ai" id="company_name_ai" placeholder="Company Name"  aria-required="true" aria-invalid="false">

                                                    </div>

                                                </div>

                                            </div>

                                            <div class="clear"></div>

                                        </div>

                                        <div class="form-group-login">

                                            <label class="col-md-4 control-label">Email  :  <span style="color:red;font-size: 30px;vertical-align: middle;"> * </span></label>

                                            <div class="col-md-8">

                                                <div class="row" style="margin-bottom:0px !important;">

                                                    <div class="col-sm-12 col-md-12 col-xs-12">

                                                        <input type="email" class="form-control email_ainone email_ai email_check ent ent1"  name="email_ai" id="email_ai" value="" placeholder="Youe Emal ID">

                                                        <p class="email_mesage1" style="display:none;color:red;"><small>This email already in use!</small></p>

                                                    </div>

                                                </div>

                                            </div>

                                            <div class="clear"></div>

                                        </div>

                                        <div class="form-group-login">

                                            <label class="col-md-4 control-label">Telephone  :  <span style="color:red;font-size: 30px;vertical-align: middle;"> * </span></label>

                                            <div class="col-md-8">

                                                <div class="row">

    												<div class="col-sm-6 col-md-6 col-xs-6">

    													<input class="form-control cont_telephone_number_ainone cont_telephone_number_ai con_num ent ent1" type="text" name="cont_telephone_number_ai" id="cont_telephone_number_ai" placeholder="Telephone" aria-required="true" aria-invalid="false">

    													<!--<input class="form-control ent1" type="text" placeholder="Telephone" aria-required="true" aria-invalid="false">-->

    												</div>

    												<div class="col-sm-6 col-md-6 col-xs-6">

    													<select class="form-control cont_telephone_type_ai" name="cont_telephone_type_ai" id="cont_telephone_type_ai">

    													  <!--<option value="">Select</option>-->

    													  <option value="Mobile">Mobile</option>

                                                          <option value="Home">Home</option>

                                                          <option value="Work">Work</option>

                                                          <option value="Office">Office</option>

                                                          <option value="Other">Other</option>

    													</select>

    												</div>

    											</div>

                                            </div>

                                            <div class="clear"></div>

                                        </div>

                                        <div class="form-group-login">

                                            <label class="col-md-4 control-label codecheckshow1" style="visibility:hidden;">Verification Code  :  <span style="color:red;font-size: 30px;vertical-align: middle;"> * </span></label>

                                            <div class="col-md-8">

                                                <div class="row" style="margin-bottom:0px !important;">

                                                    <div class="col-sm-12 col-md-12 col-xs-12">

                                                        <input type="text" class="form-control codecheckshows1 ent1 ent code_get" id="codecheck" name="code_ai" minlength="8" maxlength="8" style="display:none;width:120px; float:left;margin-right:10px;">

                                                        <button type="button" class="btn btn-primary emailnone emailalready autoadd1" id="autoadd1" style="background: #278ddb !important; border-color: #278ddb !important; ">Get Code</button>

                                                        <p style="color:red;display:none;margin:0px;line-height:20px;" class="showmessage1"><small>Please check your email an enter the code from email</small></p>

                                                        <p style="color:red;display:none;line-height:20px;" class="showmessage2"><small>If you do not receive email click get code again</small></p>

                                                    </div>

                                                </div>

                                            </div>

                                            <div class="clear"></div>

                                        </div>

                                        <div class="form-group-login">

                                        <label class="col-md-4 control-label codecheckshow1">ReCaptcha  :  <span style="color:red;font-size: 30px;vertical-align: middle;"> * </span></label>

                                            <div class="col-md-8">

                                            <div class="row" style="margin-bottom:0px !important;">

                                            <div class="col-sm-12 col-md-12 col-xs-12">

                                                <div class="g-recaptcha" data-sitekey="{{ env('GOOGLE_RECAPTCHA_KEY') }}"></div>

                                                @if ($errors->has('g-recaptcha-response'))

                                                    <span class="text-danger">{{ $errors->first('g-recaptcha-response') }}</span>

                                                @endif

</div>

                                            </div>  

                                            </div>

                                            <div class="clear"></div>
                                            
                                            <!--<button type="submit" class="btn btn-default btn-success create_my_btn" name="submit">Create Account </button>-->

                                        </div>

                                        <div class="form-group-login-checkbox " style="display: contents;">

        								    <input type="hidden" class="aaaa">

        								    <input type="hidden" class="bbbb">

        								    <a class="btn btn-default" href='{{url('/quotation')}}' style="margin-bottom: -79px;margin-left: 0px;padding: 7px 15px;color: #fff;background-color: #ff9933;border-color: #ff9933;"> <i class='fas fa-long-arrow-alt-left'></i> Previous </a>

        							    </div>

                                        <!--<button type="submit" class="btn btn-default btn-success create_my_btn pull-right" name="submit">Create Account </button>-->

                                        

                                </form>

                                

    							</div>

							</div>

							<div class="tab-pane fade" id="step_two">

								<div class="well slider-from-tab">

								    <ul class="breadcrumbs">

                                        <li class="first active"><a href="#" >Step 1</a></li>

                                        <li><a href="#">Step 2</a></li>

                                        <li class="last"><a href="#">Step 3</a></li>

                                    </ul>

									<h3 class="login-heading text-center">Applicant Information</h3>

			                        

			                        <input type="hidden" name="id"  class="insu_id">						

									<div class="form-group-login commer_type" style="display:none;">

										<label class="col-md-3 control-label">Company Name :<span style="color:red;font-size: 30px;vertical-align: middle;"> * </span></label>

										<div class="col-md-9">

											<div class="row">

												<div class="col-md-12">

													<input class="form-control companyname11" type="text" id="company_name" name="company_name" placeholder="Company Name">

												</div>

			

											</div>

										</div>

									</div>

	

									<div class="form-group-login">

										<label class="col-md-3 control-label">Applicant Name :<span style="color:red;font-size: 30px;vertical-align: middle;"> * </span></label>

										<div class="col-md-9">

											<div class="row">

											    <div class="col-md-2">

													<select class="form-control" name="nametype">

													    <option value="mr">Mr.</option>

														<option value="mrs">Mrs.</option>

														<option value="miss">Miss.</option>

													</select>

												</div>

												<div class="col-md-4">

													<input class="form-control fname11" type="text" id="fname" name="fname" placeholder="Full Name">

												</div>

												<div class="col-md-2">

													<input class="form-control" type="text" id="mname" name="mname" placeholder="M" minlength="1" maxlength="1">

												</div>

												<div class="col-md-4">

													<input class="form-control lname11" type="text" id="lname" name="lname" placeholder="Last Name">

												</div>

											</div>

										</div>

									</div>

									

									<div class="form-group-login">

										<label class="col-md-3 control-label">Address :<span style="color:red;font-size: 30px;vertical-align: middle;"> * </span></label>

										<div class="col-md-9">

											<textarea rows="1" placeholder="Address" class="addressent2" name="cont_address" id="cont_address"></textarea>

										</div>

									</div>

									

									<div class="form-group-login">

										<label class="col-md-3 col-sm-3 col-xs-12 control-label">City / State / Zip :<span style="color:red;font-size: 30px;vertical-align: middle;"> * </span></label>

										<div class="col-md-9">

											<div class="row">

												<div class="col-md-4">

                                                   <input type="text" name="cont_city" id="cont_city" class="form-control ent2 cityent2" placeholder="City" >

                                                </div>

												<div class="col-md-4">

												<select id="cont_state" name="cont_state" class="form-control ent2 stateent2" placeholder="State">

                                                      <option value="">State</option>

                                                      <option value="GA">GA</option>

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

												</div>

												<div class="col-md-4">

													<input type="text" id="cont_zip" name='cont_zip' class="form-control ent2 zipent2" placeholder="Zip" >

												</div>

											</div>

										</div>

									</div>

									

									<div class="form-group-login">

										<label class="col-md-3 col-sm-3 col-xs-12 control-label">Telephone 1 :<span style="color:red;font-size: 30px;vertical-align: middle;"> * </span></label>

										<div class="col-md-9">

											<div class="row">

												<div class="col-md-4">

													<input class="form-control cont_telephone_number111 ent2 content2" type="text" name="cont_telephone_number1" id="cont_telephone_number1" placeholder="Telephone">

												</div>

												<div class="col-md-4">

													<select class="form-control cont_telephone_type111" name="cont_telephone_type1" id="cont_telephone_type1">

													   <option value="">Select</option>

													  <option value='Mobile'>Mobile</option>

                                                      <option value='Home'>Home</option>

                                                      <option value='Work'>Work</option>

                                                      <option value='Office'>Office</option>

                                                      <option value='Other'>Other</option>

													</select>

												</div>

												<div class="col-md-4">

													<input type="text" class="form-control" id="cont_telephone_ext1" readOnly  name='cont_telephone_ext1' placeholder="Extension" >

												</div>

											</div>

										</div>

									</div>

									

									<div class="form-group-login">

										<label class="col-md-3 col-sm-3 col-xs-12 control-label">Telephone 2 :</label>

										<div class="col-md-9">

											<div class="row">

												<div class="col-md-4">

													<input class="form-control" type="text" name="cont_telephone_number2" id="cont_telephone_number2" placeholder="Telephone" >

												</div>

												<div class="col-md-4">

													<select name="cont_telephone_type2" id="cont_telephone_type2" class="form-control" placeholder="">

                                                      <option value="">Select</option>

                                                      <option value='Mobile'>Mobile</option>

                                                      <option value='Home'>Home</option>

                                                      <option value='Work'>Work</option>

                                                      <option value='Office'>Office</option>

                                                      <option value='Other'>Other</option>

                                                   </select>

												</div>

												<div class="col-md-4">

                                                   <input type="text" class="form-control" id="cont_telephone_ext2" readOnly  name='cont_telephone_ext2' placeholder="Extension" >

                                                </div>

											</div>

										</div>

									</div>



									<div class="form-group-login">

                                          <label class="col-md-3">Email / User Name :<span style="color:red;font-size: 30px;vertical-align: middle;"> * </span></label>

                                          <div class="col-md-6">

                                             

                                                   <input type="email" class="form-control email11 ent2" id="email" name="email" placeholder="Email" readonly>

                                             

                                          </div>

                                       </div>

									

									

									<!--<div class="form-group-login">-->

									<!--	<label class="col-md-3 col-sm-3 col-xs-12 control-label"></label>-->

									<!--	<div class="col-md-9 col-sm-9 col-xs-12">-->

											

									<!--		<label class="">-->

									<!--			<input type="checkbox" class="" name="billingtoo" onclick="FillBilling(this.form)">  &nbsp; Same As Email</label>-->

									<!--	</div>-->

									<!--</div>-->

									

									<!--<div class="form-group-login">-->

									<!--	<label class="col-md-3 col-sm-3 col-xs-12 control-label">Password :</label>-->

									<!--	<div class="col-md-9 col-sm-9 col-xs-12">-->

									<!--		<input class="form-control" type="password" name="password" id="password" placeholder="Password">-->

									<!--		<div id="messages"></div>-->

									<!--		<div class="pwstrength_viewport_progress"></div>-->

										

									<!--	</div>-->

									<!--</div>-->

										

									<!--<div class="form-group-login">-->

									<!--	<label class="col-md-3">Confirm  Password :</label>-->

									<!--		<div class="col-md-6">-->

									<!--			<input type="password" name="cpassword" id="cpassword" class="form-control">-->

									<!--		</div>-->

									<!--</div>-->

									

									<div class="form-group-login">

									    <div class="col-md-3" style="padding:0px">

									        <label class="control-label pull-right">Password :<span style="color:red;font-size: 30px;vertical-align: middle;"> * </span></label><br>

									        <label class="control-label pull-right" style="margin-top:12px;">Confirm Password :<span style="color:red;font-size: 30px;vertical-align: middle;"> * </span></label>

									    </div>

										<!--<label class="col-md-3 col-sm-3 col-xs-12 control-label">Password :<span style="color:red;font-size: 30px;vertical-align: middle;"> * </span></label>-->

										<div class="col-md-3 col-sm-3 col-xs-12" >

											<!--<input class="form-control" type="password" name="password" id="password" placeholder="Password">-->

											<input id="password" type="password" name="password" placeholder="New Password" class="form-control input-md ent2 passent2" data-placement="bottom" data-toggle="popover" data-container="body" type="button" data-html="true">

										    <input type="password" name="cpassword" id="cpassword" class="form-control ent2 cpassent2" style="margin-top:12px;" placeholder="Confirm Password">

										</div>

										<div class="col-md-6 col-sm-6 col-xs-12" >

											<div id="popover-password" >

                                                    <ul class="list-unstyled passwordbox">

                                                        <li class=""><span class="low-upper-case"><i class="fa fa-times" aria-hidden="true"></i></span>&nbsp; 1 lowercase &amp; 1 uppercase</li>

                                                        <li class=""><span class="one-number"><i class="fa fa-times" aria-hidden="true"></i></span> &nbsp;1 number (0-9)</li>

                                                        <li class=""><span class="one-special-char"><i class="fa fa-times" aria-hidden="true"></i></span> &nbsp;1 Special Character (!@#$%^&*).</li>

                                                        <li class=""><span class="eight-character"><i class="fa fa-times" aria-hidden="true"></i></span>&nbsp; Atleast 8 Character</li>

                                                        <li class=""><span class="password-match"><i class="fa fa-times" aria-hidden="true"></i></span>&nbsp; Both Passwords are Same</li>

                                                    </ul>

                                                </div>

										</div>

									</div>

										

									<!--<div class="form-group-login">-->

									<!--	<label class="col-md-3">Confirm Password :<span style="color:red;font-size: 30px;vertical-align: middle;"> * </span></label>-->

									<!--		<div class="col-md-3">-->

									<!--			<input type="password" name="cpassword" id="cpassword" class="form-control ent2 cpassent2" placeholder="Confirm Password">-->

									<!--		</div>-->

									<!--</div>-->

									

									<!--<div class="form-group-login">-->

									<!--	<label class="control-label">-->

									<!--	<input type="checkbox" name="term" id="term" value="1" class="form-group-checkbox ent2 terment2" > I Agree All Terms and Conditions & Create my account-->

									<!--	</label>-->

									<!--</div>-->

									

									<div class="row">

										<div class="create_my">

											<button type="submit" class="btn btn-default btn-success create_my_btn" name="submit">Create My Account </button>

										</div>

									</div>

								</div>

							</div>

							<!--<div class="tab-pane fade" id="step_four">-->

							    

							    

							<!--		<h3 class="login-head bond-ins-tit">Apply for Bond</h3>-->

									

							<!--		<div class="form-group-login">-->

							<!--			<label class="col-md-4 control-label">Type of Bond :  <span style="color:red;font-size: 30px;vertical-align: middle;"> * </span></label>-->

							<!--			<div class="col-md-3">-->

							<!--				<select name="bond_category" id="bond_category" class="form-control">-->

							<!--				    <option value="">Select</option>-->

							<!--				    @foreach($bondtype as $bondtype)-->

							<!--				       <option value="{{$bondtype->id}}">{{$bondtype->productname}}</option>-->

							<!--				    @endforeach-->

       <!--                                     </select>-->

							<!--			</div>-->

							<!--		</div>-->

									

							<!--		<div class="form-group-login">-->

							<!--			<label class="col-md-4 control-label">Type of Bond Subcategory :  <span style="color:red;font-size: 30px;vertical-align: middle;"> * </span></label>-->

							<!--			<div class="col-md-3">-->

							<!--				<select name="bond_subcategory" id="bond_subcategory" class="form-control">-->

       <!--                                     </select>-->

							<!--			</div>-->

							<!--		</div>-->

							<!--		<div class="form-group-login">-->

							<!--			<label class="col-md-4 control-label">State : <span style="color:red;font-size: 30px;vertical-align: middle;"> * </span></label>-->

							<!--			<div class="col-md-3">-->

							<!--				<select name="state" id="state" class="form-control category" placeholder="State" >-->

							<!--					<option value="GA">GA</option>-->

							<!--					<option value="AK">AK</option>-->

							<!--					<option value="AS">AS</option>-->

							<!--					<option value="AZ">AZ</option>-->

							<!--					<option value="AR">AR</option>-->

							<!--					<option value="CA">CA</option>-->

							<!--					<option value="CO">CO</option>-->

							<!--					<option value="CT">CT</option>-->

							<!--					<option value="DE">DE</option>-->

							<!--					<option value="DC">DC</option>-->

							<!--					<option value="FM">FM</option>-->

							<!--					<option value="FL">FL</option>-->

							<!--					<option value="GA">GA</option>-->

							<!--					<option value="GU">GU</option>-->

							<!--					<option value="HI">HI</option>-->

							<!--					<option value="ID">ID</option>-->

							<!--					<option value="IL">IL</option>-->

							<!--					<option value="IN">IN</option>-->

							<!--					<option value="IA">IA</option>-->

							<!--					<option value="KS">KS</option>-->

							<!--					<option value="KY">KY</option>-->

							<!--					<option value="LA">LA</option>-->

							<!--					<option value="ME">ME</option>-->

							<!--					<option value="MH">MH</option>-->

							<!--					<option value="MD">MD</option>-->

							<!--					<option value="MA">MA</option>-->

							<!--					<option value="MI">MI</option>-->

							<!--					<option value="MN">MN</option>-->

							<!--					<option value="MS">MS</option>-->

							<!--					<option value="MO">MO</option>-->

							<!--					<option value="MT">MT</option>-->

							<!--					<option value="NE">NE</option>-->

							<!--					<option value="NV">NV</option>-->

							<!--					<option value="NH">NH</option>-->

							<!--					<option value="NJ">NJ</option>-->

							<!--					<option value="NM">NM</option>-->

							<!--					<option value="NY">NY</option>-->

							<!--					<option value="NC">NC</option>-->

							<!--					<option value="ND">ND</option>-->

							<!--					<option value="MP">MP</option>-->

							<!--					<option value="OH">OH</option>-->

							<!--					<option value="OK">OK</option>-->

							<!--					<option value="OR">OR</option>-->

							<!--					<option value="PW">PW</option>-->

							<!--					<option value="PA">PA</option>-->

							<!--					<option value="PR">PR</option>-->

							<!--					<option value="RI">RI</option>-->

							<!--					<option value="SC">SC</option>-->

							<!--					<option value="SD">SD</option>-->

							<!--					<option value="TN">TN</option>-->

							<!--					<option value="TX">TX</option>-->

							<!--					<option value="UT">UT</option>-->

							<!--					<option value="VT">VT</option>-->

							<!--					<option value="VI">VI</option>-->

							<!--					<option value="VA">VA</option>-->

							<!--					<option value="WA">WA</option>-->

							<!--					<option value="WV">WV</option>-->

							<!--					<option value="WI">WI</option>-->

							<!--					<option value="WY">WY</option>-->

							<!--				</select>-->

							<!--			</div>-->

							<!--		</div>-->

							<!--		<div class="form-group-login">-->

							<!--			<label class="col-md-4 control-label">Type of Bond Needed :  <span style="color:red;font-size: 30px;vertical-align: middle;"> * </span></label>-->

							<!--			<div class="col-md-3">-->

							<!--				<select name="type_of_bond" id="type_of_bond" class="form-control">-->

       <!--                                     </select>-->

							<!--			</div>-->

							<!--		</div>-->

							<!--		<div class="form-group-login">-->

							<!--			<label class="col-md-4 control-label">Bond Amount :  <span style="color:red;font-size: 30px;vertical-align: middle;"> * </span></label>-->

							<!--			<div class="col-md-3">-->

							<!--				<input class="form-control numeric1" name="amount" id="amount" type="text" placeholder="Bond Amount" >-->

							<!--			</div>-->

							<!--		</div>-->



							<!--		<div class="form-group form-group-login">-->

							<!--			<label class="col-md-4 control-label">Effective Date :  <span style="color:red;font-size: 30px;vertical-align: middle;"> * </span></label>-->

							<!--			<div class="col-md-3 date">-->

							<!--				<div class="input-group input-append date" id="datePicker">-->

							<!--				<input class="form-control input-group input-append date" type="text" name="effective_date" id="effective_date" placeholder="Effective Date" >-->

							<!--				<span class="input-group-addon add-on"><span class="glyphicon glyphicon-calendar"></span></span>-->

       <!--                                     </div>-->

							<!--			</div>-->

							<!--		</div>-->

							<!--		<div class="form-group-login">-->

							<!--			<label class="col-md-4 control-label">For Whom you need Bond to : <span class="small-text">(Obilgee)</span>  <span style="color:red;font-size: 30px;vertical-align: middle;"> * </span></label>-->

							<!--			<div class="col-md-8">-->

							<!--			<input class="form-control" type="text" name="obilgee" id="obilgee" placeholder="Obilgee" >-->

							<!--			</div>-->

							<!--		</div>-->

							<!--		<div class="form-group-login">-->

							<!--			<label class="col-md-4 control-label">Obilgee's Address :  <span style="color:red;font-size: 30px;vertical-align: middle;"> * </span></label>-->

							<!--			<div class="col-md-8">-->

							<!--				<input class="form-control" type="text" name="obilgee_address" id="obilgee_address" placeholder="Address" >-->

							<!--			</div>-->

							<!--		</div>-->

									

							<!--		<div class="form-group-login">-->

							<!--			<label class="col-md-4 control-label">Obilgee's City / State / Zip :  <span style="color:red;font-size: 30px;vertical-align: middle;"> * </span></label>-->

							<!--			<div class="col-md-8">-->

							<!--				<div class="row">-->

							<!--					<div class="col-md-4">-->

							<!--					<input type="text" name="obilgee_city" id="obilgee_city" class="form-control" placeholder="City" >-->

							<!--					</div>-->

							<!--					<div class="col-md-4">-->

							<!--						<select id="obilgee_state" name="obilgee_state" class="form-control" placeholder="State">-->

							<!--							@foreach($bond as $state1)-->

							<!--								<option value="{{$state1->state1}}">{{$state1->state1}}</option>-->

       <!--                                         		@endforeach-->

       <!--                                               <option value="">State</option>-->

       <!--                                               <option value="GA">GA</option>-->

       <!--                                               <option value="AK">AK</option>-->

       <!--                                               <option value="AS">AS</option>-->

       <!--                                               <option value="AZ">AZ</option>-->

       <!--                                               <option value="AR">AR</option>-->

       <!--                                               <option value="CA">CA</option>-->

       <!--                                               <option value="CO">CO</option>-->

       <!--                                               <option value="CT">CT</option>-->

       <!--                                               <option value="DE">DE</option>-->

       <!--                                               <option value="DC">DC</option>-->

       <!--                                               <option value="FM">FM</option>-->

       <!--                                               <option value="FL">FL</option>-->

       <!--                                               <option value="GA">GA</option>-->

       <!--                                               <option value="GU">GU</option>-->

       <!--                                               <option value="HI">HI</option>-->

       <!--                                               <option value="ID">ID</option>-->

       <!--                                               <option value="IL">IL</option>-->

       <!--                                               <option value="IN">IN</option>-->

       <!--                                               <option value="IA">IA</option>-->

       <!--                                               <option value="KS">KS</option>-->

       <!--                                               <option value="KY">KY</option>-->

       <!--                                               <option value="LA">LA</option>-->

       <!--                                               <option value="ME">ME</option>-->

       <!--                                               <option value="MH">MH</option>-->

       <!--                                               <option value="MD">MD</option>-->

       <!--                                               <option value="MA">MA</option>-->

       <!--                                               <option value="MI">MI</option>-->

       <!--                                               <option value="MN">MN</option>-->

       <!--                                               <option value="MS">MS</option>-->

       <!--                                               <option value="MO">MO</option>-->

       <!--                                               <option value="MT">MT</option>-->

       <!--                                               <option value="NE">NE</option>-->

       <!--                                               <option value="NV">NV</option>-->

       <!--                                               <option value="NH">NH</option>-->

       <!--                                               <option value="NJ">NJ</option>-->

       <!--                                               <option value="NM">NM</option>-->

       <!--                                               <option value="NY">NY</option>-->

       <!--                                               <option value="NC">NC</option>-->

       <!--                                               <option value="ND">ND</option>-->

       <!--                                               <option value="MP">MP</option>-->

       <!--                                               <option value="OH">OH</option>-->

       <!--                                               <option value="OK">OK</option>-->

       <!--                                               <option value="OR">OR</option>-->

       <!--                                               <option value="PW">PW</option>-->

       <!--                                               <option value="PA">PA</option>-->

       <!--                                               <option value="PR">PR</option>-->

       <!--                                               <option value="RI">RI</option>-->

       <!--                                               <option value="SC">SC</option>-->

       <!--                                               <option value="SD">SD</option>-->

       <!--                                               <option value="TN">TN</option>-->

       <!--                                               <option value="TX">TX</option>-->

       <!--                                               <option value="UT">UT</option>-->

       <!--                                               <option value="VT">VT</option>-->

       <!--                                               <option value="VI">VI</option>-->

       <!--                                               <option value="VA">VA</option>-->

       <!--                                               <option value="WA">WA</option>-->

       <!--                                               <option value="WV">WV</option>-->

       <!--                                               <option value="WI">WI</option>-->

       <!--                                               <option value="WY">WY</option>-->

       <!--                                            </select>-->

							<!--					</div>-->

							<!--					<div class="col-md-4">-->

							<!--						<input class="form-control" type="text" name="obilgee_zip" id="obilgee_zip" placeholder="Enter zip code" >-->

							<!--					</div>-->

							<!--				</div>-->

							<!--			</div>-->

							<!--		</div>-->

									

				

							    

							<!--</div>-->

						    <div class="tab-pane fade" id="step_three">

						        <div class="well slider-from-tab">

						            <ul class="breadcrumbs">

                                        <li class="first "><a href="#">Step 1</a></li>

                                        <li class="active"><a href="#">Step 2</a></li>

                                        <li class="last"><a href="#">Step 3</a></li>

                                    </ul>

									<h3 class="login-heading text-center">Product Information</h3>



									<input type="text" name="product_name"  class="ent3 productnameent3">

									

								</div>

						    </div>

						    <div class="tab-pane fade" id="step_five">

						        <div class="well slider-from-tab">

						            <ul class="breadcrumbs">

                                        <li class="first "><a href="#" >Step 1</a></li>

                                        <li><a href="#">Step 2</a></li>

                                        <li class="last active"><a href="#">Step 3</a></li>

                                    </ul>

									<h3 class="login-heading text-center">Payment and Agreement Information</h3>

									<div class="form-group-login">

										<label class="control-label checkboxterms" style="pointer-events: none;">

										<input type="checkbox" name="term" id="term" value="1" class="form-group-checkbox" required> 

										</label>

                                        I Agree All 

                                        <a   onclick="sendemailtoclient()">Terms and Conditions</a>



                                         & Create my account

									</div>

								</div>

						        

						        

						    </div>
                            <button type="submit" style="background: #278ddb;border-color: #278ddb;" class="btn btn-default btn-success create_my_btn pull-right" name="submit" style="">Create Account </button>
							    

							<ul class="pager wizard">

					            <!--<li class="st_previous previous"><a href="javascript: void(0);">Previous</a></li>-->

					            <!--<li class="st_next next" id="nextshow"><a href="javascript: void(0);" >Next</a></li>-->

					            <li class="st_next next nexthide" id="nextshow"><a href="javascript: void(0);" >Next</a></li>

					            <!--<li class="st_next next nexthide" id="nextshow"><a href="javascript: void(0);" style="pointer-events:none;">Next</a></li>-->

			        		</ul>

			        	</div>

			        	</div>

						</form>

					</div>

				</div>

			</div>

		</div>

        <div id="termsModal" class="modal fade" role="dialog" >

              <div class="modal-dialog" style="width:1120px;">



                <!-- Modal content-->

                <div class="modal-content">

                  <div class="modal-header">

                    <button type="button" class="close" data-dismiss="modal">&times;</button>

                    <h4 class="modal-title"><img src="https://financialservicecenter.net/public/dashboard/images/fsc_logo.png" alt="" class="img-responsive" 

                        style="width:70px; margin:0px auto;"/> 

                      



</h4>

</div>

<div class="modal-body" style="height:400px; overflow:auto">



   <div  id='printMe'>

       <style>

           @media print{

               .logoprintbox{display:block;}

           }

       </style>

    <h5 style="font-size:18px; text-align:center">Terms & Agreement</h5>

    <div class="bindterms"></div>

</div>

</div>

<div class="modal-footer">

    <button type="button" class="btn btn-default btnpopclose" data-dismiss="modal" onclick='closemodalpopup()'>Close</button>

</div>

</div>



</div>

</div>



<script type="text/javascript">

	     function sendemailtoclient(id) {

            $('.bindterms').append('');

            $('.checkboxterms').css("pointer-events","");

            $('.create_my_btn').css("pointer-events","");

            var cont_state=$('#cont_state').val();

       $('#full_page_loader').show();

      $.ajax({

         type: "GET",

         data: 'cont_state='+cont_state,

         url: "{{route('gettermsagreement')}}",

         success: function (data) {

            $('#full_page_loader').hide();

            $('.bindterms').empty().empty().append(data);

            $("#termsModal").modal("show");

         }

      });

   }



$(document).ready(function()

{

	var insutype=$('#insurance_type').val();

	//alert(insutype);

	if(insutype=='Commercial')

	{

	    $('.commer_type').show();

	    $('.per_type').hide();

	    $(".ent").keyup(function()

        {

            if($('.company_name_ainone').val() =='' || $('.email_ainone').val() =='' || $('.cont_telephone_number_ainone').val() =='') {

                $('.emailnone').css('opacity','0.7');

                    $('.emailnone').css("pointer-events", "none");

            }

            else{

                $('.emailnone').css('opacity','1');

                    $('.emailnone').css("pointer-events", "");

            }

        });

        

            $(".ent2").keyup(function(){

                if($('.addressent2').val() =='' || $('.cityent2').val() =='' || $('.stateent2').val() =='' || $('.zipent2').val() =='' ||  

                        $('.content2').val() =='' || $('.passent2').val() =='' || $('.cpassent2').val() =='' || $('.terment2').val() =='') 

                {

                    //$('.st_next').css("display","none");

                }

                else{

                    $('.st_next').css("display","block");

                }

            });

    

            $(".ent3").keyup(function(){

                if($('.productnameent3').val() =='') 

                {

                    //$('.st_next').css("display","none");

                }

                else{

                    $('.st_next').css("display","block");

                }

            });

    

            $(".ent4").keyup(function(){

                if($('.paytypeent4').val() =='') 

                {

                    //$('.st_next').css("display","none");

                }

                else{

                    $('.st_next').css("display","block");

                }

            });

         

	}

	else

	{

	    $('.commer_type').hide();

	    $('.per_type').show();

	    $(".ent").keyup(function()

        {

        if($('.fname_ainone').val() =='' || $('.lname_ainone').val() =='' || $('.email_ainone').val() =='' || $('.cont_telephone_number_ainone').val() =='') {

            $('.emailnone').css('opacity','0.7');

                $('.emailnone').css("pointer-events", "none");

        }

        else{

            $('.emailnone').css('opacity','1');

                $('.emailnone').css("pointer-events", "");

        }

    

        $(".ent2").keyup(function(){

            if($('.addressent2').val() =='' || $('.cityent2').val() =='' || $('.stateent2').val() =='' || $('.zipent2').val() =='' ||  

                    $('.content2').val() =='' || $('.passent2').val() =='' || $('.cpassent2').val() =='' || $('.terment2').val() =='') 

            {

                //$('.st_next').css("display","none");

            }

            else{

                $('.st_next').css("display","block");

            }

        });



        $(".ent3").keyup(function(){

            if($('.productnameent3').val() =='') 

            {

                //$('.st_next').css("display","none");

            }

            else{

                $('.st_next').css("display","block");

            }

        });



        $(".ent4").keyup(function(){

            if($('.paytypeent4').val() =='') 

            {

                //$('.st_next').css("display","none");

            }

            else{

                $('.st_next').css("display","block");

            }

        });

    });

	}

    

    

    



});



</script>		

<script>



    $.ajaxSetup({

           headers: {

               'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')

           }

       });

       

    $(function ()

    {

        $('#autoadd1').click(function () {

             var insurance_type = $('.insurance_type').val();

             

             var company_name_ai = $('.company_name_ai').val();

             var fname_ai = $('.fname_ai').val();

             var lname_ai = $('.lname_ai').val();

             var email_ai = $('.email_ai').val();

             var cont_telephone_number_ai = $('.cont_telephone_number_ai').val();

             var cont_telephone_type_ai = $('.cont_telephone_type_ai').val();

            //  if (fname_ai == '' | lname_ai=='' || email_ai=='' || cont_telephone_number_ai=='' || cont_telephone_type_ai=='')

            //  {

            //      alert('Please select product type!');

            //      return false;

            //  }

             

             $.ajax({

                   type: "post",

                   url: "{!!route('service.servicesadd')!!}",

                   dataType: "json",

                   data: {"_token": "{{ csrf_token() }}",'insurance_type':insurance_type,'company_name_ai':company_name_ai,'fname_ai':fname_ai,'lname_ai':lname_ai,'email_ai':email_ai,'cont_telephone_number_ai':cont_telephone_number_ai,'cont_telephone_type_ai':cont_telephone_type_ai},

                   success: function(data){

                            //alert('Successfully Add');

                            //window.location.reload();

                            $('.showmessage1').show();

                            $('.showmessage2').show();

                            $('.nexthide').hide();

                            //$('.codecheckshow1').show();

                            $('.codecheckshow1').css("visibility","visible");

                            $('.codecheckshows1').show();

                            

                            $(document).ready(function()

                            {

                        	    var emal=$('.email_ai').val();

                        	    var fname_ai11 = $('.fname_ai').val();

                                var lname_ai11 = $('.lname_ai').val();

                                var email_ai11 = $('.email_ai').val();

                                var cont_telephone_number_ai11 = $('.cont_telephone_number_ai').val();

                                var cont_telephone_type_ai11 = $('.cont_telephone_type_ai').val();

                            });

                        },

                        error: function(data){

                          alert("Error")

                        }

                   });

                $('#exampleModal').modal('hide');

         });

    });

    

    

    $(document).on('blur','#codecheck', function()

    {

        

        var aa=$(this).val();

        var emal=$('.email_ai').val();

        $.get('{!!URL::to('/getquote')!!}?email='+emal, function(data)

	    {

	        //console.log(data.verfi_code);exit;

	        if(data.verfi_code==aa)

	        {

	           $('#nextshow').show();

	           $('.showmessage1').hide();

	           $('.showmessage2').hide();

	           

	            var company_name_ai11 = $('.company_name_ai').val();

	            var fname_ai11 = $('.fname_ai').val();

                var lname_ai11 = $('.lname_ai').val();

                var email_ai11 = $('.email_ai').val();

                var cont_telephone_number_ai11 = $('.cont_telephone_number_ai').val();

                var cont_telephone_type_ai11 = $('.cont_telephone_type_ai').val();

                $('.insu_id').val(data.id);

                $('.companyname11').val(company_name_ai11);

                $('.fname11').val(fname_ai11);

                $('.lname11').val(lname_ai11);

                $('.email11').val(email_ai11);

                $('.cont_telephone_number111').val(cont_telephone_number_ai11);

                $('.cont_telephone_type111').val(cont_telephone_type_ai11);

	        }

	        else

	        {

	           $('.nexthide').hide();

	           $('.showmessage1').show();

	           $('.showmessage2').show();

	        }

	    });

    });

    $('.st_next').css('visibility','hidden');

        $(".ent").keyup(function()

        {

            if($('.fname_ai').val() =='' || $('.lname_ai').val() =='' || $('.email_ai').val() =='' || $('.cont_telephone_number_ai').val() =='' || $('.code_get').val() =='') {

                $('.st_next').css('visibility','hidden');

            }

            else{

                $('.st_next').css('visibility','visible');

            }

        });



    $(document).on('blur','.email_check', function()

    {

        

        var emal=$(this).val();

        $.get('{!!URL::to('/checkquoteemail')!!}?email='+emal, function(data)

	    {

	        if(data.email==emal && data.status==3)

	        {

	           //$('#nextshow').hide();

	           //$('.email_mesage1').show();

	           $('.email_mesage1').hide();

	           $('.emailalready').show();

	        }

	        else if(data.email==emal && data.status==1)

	        {

	           $('#nextshow').hide();

	           $('.email_mesage1').show();

	           $('.emailalready').hide();

	           

	        }

	        else

	        {

	           $('.nexthide').show();

	           $('.email_mesage1').hide();

	           $('.emailalready').show();

	        }

	    });

    });

    

    

    $(document).ready(function() {

  



    $('#password').keyup(function() {

            var password = $('#password').val();

            if (checkStrength(password) == false) {

              //  $('#sign-up').attr('disabled', true);

            }

        });

        

        function checkStrength(password) {

            var strength = 0;





            //If password contains both lower and uppercase characters, increase strength value.

            if (password.match(/([a-z].*[A-Z])|([A-Z].*[a-z])/)) {

                strength += 1;

                $('.low-upper-case').addClass('text-success');

                $('.low-upper-case i').removeClass('fa-times').addClass('fa-check');

                $('#popover-password-top').addClass('hide');





            } else {

                $('.low-upper-case').removeClass('text-success');

                $('.low-upper-case i').addClass('fa-times').removeClass('fa-check');

                $('#popover-password-top').removeClass('hide');

            }



            //If it has numbers and characters, increase strength value.

            if (password.match(/([a-zA-Z])/) && password.match(/([0-9])/)) {

                strength += 1;

                $('.one-number').addClass('text-success');

                $('.one-number i').removeClass('fa-times').addClass('fa-check');

                $('#popover-password-top').addClass('hide');



            } else {

                $('.one-number').removeClass('text-success');

                $('.one-number i').addClass('fa-times').removeClass('fa-check');

                $('#popover-password-top').removeClass('hide');

            }



            //If it has one special character, increase strength value.

            if (password.match(/([!,%,&,@,#,$,^,*,?,_,~])/)) {

                strength += 1;

                $('.one-special-char').addClass('text-success');

                $('.one-special-char i').removeClass('fa-times').addClass('fa-check');

                $('#popover-password-top').addClass('hide');



            } else {

                $('.one-special-char').removeClass('text-success');

                $('.one-special-char i').addClass('fa-times').removeClass('fa-check');

                $('#popover-password-top').removeClass('hide');

            }



            if (password.length > 7) {

                strength += 1;

                $('.eight-character').addClass('text-success');

                $('.eight-character i').removeClass('fa-times').addClass('fa-check');

                $('#popover-password-top').addClass('hide');



            } else {

                $('.eight-character').removeClass('text-success');

                $('.eight-character i').addClass('fa-times').removeClass('fa-check');

                $('#popover-password-top').removeClass('hide');

            }

        $("#cpassword").keyup(function()   { 

            if ($('#password').val() == $('#cpassword').val()) {

                strength += 1;

                $('.password-match').addClass('text-success');

                $('.password-match i').removeClass('fa-times').addClass('fa-check');

                $('#popover-password-top').addClass('hide');



            } else {

                $('.password-match').removeClass('text-success');

                $('.password-match i').addClass('fa-times').removeClass('fa-check');

                $('#popover-password-top').removeClass('hide');

            }

        });









            // If value is less than 2



            if (strength < 2) {

                $('#result').removeClass()

                $('#password-strength').addClass('progress-bar-danger');



                $('#result').addClass('text-danger').text('Very Week');

                $('#password-strength').css('width', '10%');

            } else if (strength == 2) {

                $('#result').addClass('good');

                $('#password-strength').removeClass('progress-bar-danger');

                $('#password-strength').addClass('progress-bar-warning');

                $('#result').addClass('text-warning').text('Week')

                $('#password-strength').css('width', '60%');

                return 'Week'

            } else if (strength == 4) {

                $('#result').removeClass()

                $('#result').addClass('strong');

                $('#password-strength').removeClass('progress-bar-warning');

                $('#password-strength').addClass('progress-bar-success');

                $('#result').addClass('text-success').text('Strength');

                $('#password-strength').css('width', '100%');



                return 'Strong'

            }



        }

        

 });

 document.addEventListener('DOMContentLoaded', function () {
    const phoneInput = document.getElementById('cont_telephone_number_ai');

    phoneInput.addEventListener('input', function (e) {
        let x = e.target.value.replace(/\D/g, '').match(/(\d{0,3})(\d{0,3})(\d{0,4})/);
        e.target.value = !x[2] 
            ? x[1] 
            : '(' + x[1] + ') ' + x[2] + (x[3] ? '-' + x[3] : '');
    });
});

    

    

</script>


<!-- ======= FOOTER ======= -->
<footer id="site-footer">
    
    <!-- SVG Footer Wave Container -->
    <!-- <div class="footer-wave-wrapper">
        <svg class="footer-wave" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 30 C240 90 480 95 720 60 C960 25 1200 20 1440 45 V100 H0Z" fill="#57b8f2" opacity=".9"></path>
            <path d="M0 50 C240 100 480 105 720 72 C960 40 1200 35 1440 60 V100 H0Z" fill="#1e3a5f"></path>
        </svg>
    </div> -->

    <div class="footer-top">
        <div class="footer-grid">
            
            <!-- Company Intro & Logo -->
            <div class="footer-col footer-about">
                <img src="https://domyinsurance.com/images/Footer_Logo.svg"  alt="Do My Insurance" style="max-width: 180px !important;">
                <p>Your trusted partner for reliable insurance solutions. We are committed to providing the protection and peace of mind you deserve.</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="footer-col quick-links">
               <div class="quick-links-grid">
                <ul>
                    <h4>Quick Links</h4>
                    <li><a href="{{url('/')}}"><i class="fas fa-angle-right"></i>Home</a></li>
                    <li><a href="{{url('/contact')}}"><i class="fas fa-angle-right"></i>Contact Us</a></li>
                    <li><a href="{{url('/complaints')}}"><i class="fas fa-angle-right"></i>Complaint</a></li>
                </ul>
                <ul>
                    <h4>Members</h4>
                    <li><a href="{{route('customers.login') }}"><i class="fas fa-angle-right"></i>Member Login</a></li>
                    <li><a href="{{route('customers.memberinquiry') }}"><i class="fas fa-angle-right"></i>Member Inquiry</a></li>
                    <li><a href="{{ url('/customers/customerregister') }}"><i class="fas fa-angle-right"></i>Member Registration</a></li>
                </ul>
                <ul>
                    <h4>Agent / Agency</h4>
                    <li><a href="{{route('broker-agent.login') }}"><i class="fas fa-angle-right"></i>Agent / Agency Login</a></li>
                    <li><a href="{{route('broker-agent.inquiry') }}"><i class="fas fa-angle-right"></i>Agent / Agency Inquiry</a></li>
                    <li><a href="{{ url('broker-agent/registration') }}"><i class="fas fa-angle-right"></i>Agent / Agency Registration</a></li>
                </ul>
                <ul>
                    <h4>More Info</h4>
                    <li><a href="{{ url('/employee/login') }}"><i class="fas fa-angle-right"></i>Employee</a></li>
                    <li><a href="{{ url('/employment') }}"><i class="fas fa-angle-right"></i>Employment</a></li>
                    <li><a href="" data-toggle="modal" data-target="#product_modal"><i class="fas fa-angle-right"></i>Industries</a></li>
                </ul>
            </div>
            
            <!-- Modal -->
            <div class="modal fade" id="product_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
               <div class="modal-dialog" role="document">
                  <div class="modal-content">
                     <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Industries List</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                     </div>
                     <div class="modal-body" style="height:430px; font-size: 14px;">
                         <ul id="ul" style="margin-left: 10px;">
                             <?php 
                             $industries_list=DB::table('industries_master')->orderBy('name', 'ASC')->get();
                             ?>
                             @foreach($industries_list as $cate)
                             <li class="col-sm-6" style="padding-right: 0px;">{{ucwords($cate->name)}}</li>
                             @endforeach
                         </ul>
                     </div>
                  </div>
               </div>
            </div>
            
        </div>
    </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="footer-bottom-inner">
            <p>&copy; 2026 <strong>DO MY INSURANCE</strong>. All rights reserved.</p>
            <div class="footer-bottom-links">
                <a href="#">Privacy Policy</a> | <a href="#">Terms of Use</a> | <a href="#">Sitemap</a>
            </div>
        </div>
    </div>
</footer>
		

		

		


		

		

@endsection