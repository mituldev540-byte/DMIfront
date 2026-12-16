
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="csrf-token" content="5x5lnzRIRzZp8gh2DTVgeSZT0KUGVGIJwzK2QTJD" />
	<title>Do My Insurance</title>
	<link rel="icon" href="favicon.ico" type="image/x-icon" />
<link rel="apple-touch-icon" sizes="76x76" href="{{ s3_public_url('assets/img/apple-icon.png') }}"> 
	<link rel="icon" type="image/png" sizes="96x96" href="{{ s3_public_url('assets/img/favicon.png') }}">
	
	<link href="https://fonts.googleapis.com/css?family=Roboto" rel="stylesheet"> 
	<link href="https://fonts.googleapis.com/css?family=Proza+Libre" rel="stylesheet" />
	<link rel="stylesheet" type="text/css" href="https://domyinsurance.com/live/public/frontcss/css/bootstrap.css" />
	<link rel="stylesheet" type="text/css" href="https://domyinsurance.com/live/public/frontcss/css/main.css" />
	<link rel="stylesheet" type="text/css" href="https://domyinsurance.com/live/public/frontcss/css/style.css" />
	<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
	<script type="text/javascript" src="https://domyinsurance.com/live/public/frontcss/js/jquery.min.js"></script>
	<script type="text/javascript" src="https://domyinsurance.com/live/public/frontcss/js/bootstrap.min.js"></script>
	<script type='text/javascript' src="https://domyinsurance.com/live/public/admincss/js/jquery.maskedinput.js"></script>
	<script src="https://domyinsurance.com/live/public/admincss/js/jquery.maskedinput.min.js"></script>
    <!--<script type='text/javascript' src="https://domyinsurance.com/live/public/public/frontcss/js/bootstrap-formhelpers-phone.format.js"></script>
	<script type='text/javascript' src="https://domyinsurance.com/live/public/frontcss/js/bootstrap-formhelpers-phone.js"></script>-->
    <script type="text/javascript" src="https://domyinsurance.com/live/public/frontcss/js/stepform.js"></script>
    <script type="text/javascript" src="https://domyinsurance.com/live/public/admincss/js/passwordst.js"></script>
	<script src="https://domyinsurance.com/live/public/frontcss/js/bootstrap-formhelpers.min.js"></script>
	<script type="text/javascript">
		function startTime() {
			var today = new Date();
			var dd = today.getDate();
			var h = today.getHours();
			var m = today.getMinutes();
			var s = today.getSeconds();
			m = checkTime(m);
			s = checkTime(s);
			var mm = today.getMonth()+1;
			var yyyy = today.getFullYear();
			if(dd<10) {
				dd = '0'+dd
			}
			if(mm<10) {
				mm = '0'+mm
			}
			document.getElementById('txt').innerHTML = monthNames[mm]+" "+dd+" "+yyyy+" "+h + ":" + m + ":" + s;
			var t = setTimeout(startTime, 500);
		}
		var monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
		function checkTime(i) {
			if (i < 10) {i = "0" + i};
			return i;
		}
	</script>
	<script type="text/javascript">
		$(document).ready(function(){
			var url = window.location;

		// for sidebar menu but not for treeview submenu
		$('ul.fsc-menu li a').filter(function() {
			return this.href == url;
		}).parent().siblings().removeClass('active').end().addClass('active');

		// for treeview which is like a submenu
		$('ul.submenu li a').filter(function() {
			return this.href == url;
		}).parentsUntil(".submenu").siblings().removeClass('active').end().addClass('active');
		$('')
		});
	</script>
	 <style type="text/css">
.help-block strong { color:#a94442; font-size:15px; font-weight:normal; margin-left:28px; }
.help-block { color:#a94442; }
#residential-error { position:absolute; top:-18px; }
.navbar.slider-from-navbar { opacity:0; pointer-events:none; min-height:auto; }
.step-box { border-top:0; }
.slider-from { margin: 20px 0 60px; }
.slider-from-tab { float:left; width:100%; padding:14px 10px 10px 10px; }
.resi { display: none;} 
.commmerical { display:none;}
.plus { font-size:25px !important; padding: 3px 0 0 10px !important; }
.create_my { margin:0 auto; width:100%; float:left; text-align:center; }
.create_my_btn { 
        margin-bottom: -57px;
    z-index: 1000;
    margin-top: 0px;
    margin-right: 0px;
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
    width: 24.8%;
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
 .input-group {
    position: relative;
    display: table;
    border-collapse: separate;
    width: 100%;
}   
.slider-from,.step-box {
    width: 920px;
}
.form-control,textarea {
    background: #ffffff !important;
}
    .vertical-align-wrap { position:absolute; width:100%; height:100%; display:table; }
.vertical-align-middle { display:table-cell; vertical-align:middle; background:url({{URL::asset('public/images/login-form-bg.jpg')}}) center/cover; }
</style>
	</head>
<body>
<div class="web-size">
    
		
       
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.1/css/select2.min.css">
<div class="vertical-align-wrap">
			<div class="vertical-align-middle">
<div class="auth-box">

			<div class="home-banner">
				<div class="container">
					<div class="step-box">
                        <form method="post" class="Customerregister" id="Customerregister" action="{{route('memadd.registermember')}}" enctype="multipart/form-data">
                        {{csrf_field()}} 
					
					<div class="smartwizard" id="smartwizard">		
						<div class="navbar slider-from-navbar">
							<div class="navbar-inner">
								<ul class="nav nav-pills nav-justified">
									<li class="active"><a href="#step_one" data-toggle="tab" data-step="1">one</a></li>
									<li><a href="#step_two" data-toggle="tab" data-step="2">two</a></li>
									<li><a href="#step_three" data-toggle="tab" data-step="3">three</a></li>
									<li><a href="#step_four" data-toggle="tab" data-step="4">four</a></li>
								</ul>
							</div>
						</div>

						<div class="tab-content slider-from">
						
							<div class="tab-pane fade in active" id="step_one">
								
								<div class="well slider-from-tab">
								    <ul class="breadcrumbs">
                                        <li class="first active"><a href="#" >Basic Info</a></li>
                                        <li><a href="#">Product Info</a></li>
                                        <li><a href="#">Pricing Info</a></li>
                                        <li class="last"><a href="#">Security</a></li>
                                    </ul>
									<h3 class="login-heading text-center">Applicant Information</h3>
			                        
			                        <input type="hidden" name="id"  class="agent_id">						
			                        
			                        <div class="form-tab">
                                        <label class="col-md-3"></label>
                                        <div class="col-md-7">
                                          <div class="row">
                                            <div class="col-md-4">
                                              <label class="fancy-radio">
                                                <input name="businesstype" value="Personal" checked type="radio" class="selectradio">
                                                <span><i></i>Personal</span>
                                              </label>
                                            </div>
                                            <div class="col-md-4">
                                              <label class="fancy-radio">
                                                <input name="businesstype" value="Business" type="radio" class="selectradio">
                                                <span><i></i>Business</span>
                                              </label>
                                            </div>
                                          </div>
                                        </div>
                                      </div>
			                        
									<div class="form-group-login commer_type" style="display:none;">
										<label class="col-md-3 control-label">Company Name :<span style="color:red;font-size: 30px;vertical-align: middle;"> * </span></label>
										<div class="col-md-9">
											<div class="row">
												<div class="col-md-12">
													<input class="form-control" type="text" id="company_name" name="company_name" placeholder="Company Name">
												</div>
			
											</div>
										</div>
									</div>
									<div class="form-group-login commer_type" style="display:none;">
										<label class="col-md-3 control-label">Business Name :<span style="color:red;font-size: 30px;vertical-align: middle;"> * </span></label>
										<div class="col-md-9">
											<div class="row">
												<div class="col-md-12">
													<input class="form-control" type="text" id="business_name" name="business_name" placeholder="Business Name">
												</div>
			
											</div>
										</div>
									</div>
	
									<div class="form-group-login">
										<label class="col-md-3 control-label">Applicant Name :<span style="color:red;font-size: 30px;vertical-align: middle;"> * </span></label>
										<div class="col-md-9">
											<div class="row">
											    <div class="col-md-2">
													<select class="form-control nametype_ai ent nametype_1" name="nametype">
													    <option value="">Sel.</option>
													    <option value="mr">Mr.</option>
														<option value="mrs">Mrs.</option>
														<option value="miss">Miss.</option>
													</select>
												</div>
												<div class="col-md-4">
													<input class="form-control fname11 fname_ai ent fname_1" type="text" id="fname" name="fname" placeholder="Full Name">
												</div>
												<div class="col-md-2">
													<input class="form-control mname_ai ent mname_1" type="text" id="mname" name="mname" placeholder="M" minlength="1" maxlength="1">
												</div>
												<div class="col-md-4">
													<input class="form-control lname11 lname_ai ent lname_1" type="text" id="lname" name="lname" placeholder="Last Name">
												</div>
											</div>
										</div>
									</div>
									
									<div class="form-group-login">
										<label class="col-md-3 control-label">Address :<span style="color:red;font-size: 30px;vertical-align: middle;"> * </span></label>
										<div class="col-md-9">
											<textarea rows="1" placeholder="Address" class="addressent2 cont_address_ai ent address_1" name="cont_address" id="cont_address"></textarea>
										</div>
									</div>
									
									<div class="form-group-login">
                                        <label class="col-md-3 control-label">Country :<span style="color:red;font-size: 30px;vertical-align: middle;"> * </span></label>
                                        <div class="col-md-7">
                                          <div class="row">
                                            <div class="col-md-4 {{ $errors->has('country') ? ' has-error' : '' }}">
                                              <select name="country" class="form-control countryId ent country_1">
                                                <option value="">Select</option>
                                                <option value="USA">USA</option>
                                                <option value="IND">IND</option>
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
									
									<div class="form-group-login">
										<label class="col-md-3 col-sm-3 col-xs-12 control-label">City / State / Zip :<span style="color:red;font-size: 30px;vertical-align: middle;"> * </span></label>
										<div class="col-md-9">
											<div class="row">
												<div class="col-md-4">
                                                   <input type="text" name="cont_city" id="cont_city" class="form-control ent2 cityent2 cont_city_ai ent city_1" placeholder="City" >
                                                </div>
												<div class="col-md-4">
												<select id="cont_state" name="cont_state" class="form-control ent2 stateent2 cont_state_ai ent state_1">
                                                      <option value="">Select</option>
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
													<input type="text" id="cont_zip" name='cont_zip' class="form-control ent2 zipent2 cont_zip_ai ent zip_1" placeholder="Zip" >
												</div>
											</div>
										</div>
									</div>
									
									<div class="form-group-login">
										<label class="col-md-3 col-sm-3 col-xs-12 control-label">Telephone 1 :<span style="color:red;font-size: 30px;vertical-align: middle;"> * </span></label>
										<div class="col-md-9">
											<div class="row">
												<div class="col-md-4">
													<input class="form-control cont_telephone_number111 ent2 content2 cont_telephone_number1_ai ent tel_1" type="text" name="cont_telephone_number1" id="cont_telephone_number1" placeholder="Telephone">
												</div>
												<div class="col-md-4">
													<select class="form-control cont_telephone_type111 cont_telephone_type1_ai mobiletype_1 ent teltype_1" name="cont_telephone_type1" id="cont_telephone_type1">
													  <option value="">Select</option>
													  <option value='Mobile'>Mobile</option>
                                                      <option value='Home'>Home</option>
                                                      <option value='Work'>Work</option>
                                                      <option value='Office'>Office</option>
                                                      <option value='Other'>Other</option>
													</select>
												</div>
												<div class="col-md-4">
													<input type="text" class="form-control cont_telephone_ext1_ai ext_1" id="cont_telephone_ext1" readonly  name='cont_telephone_ext1' placeholder="Extension" >
												</div>
											</div>
										</div>
									</div>
									
									<div class="form-group-login">
										<label class="col-md-3 col-sm-3 col-xs-12 control-label">Telephone 2 :</label>
										<div class="col-md-9">
											<div class="row">
												<div class="col-md-4">
													<input class="form-control cont_telephone_number2_ai" type="text" name="cont_telephone_number2" id="cont_telephone_number2" placeholder="Telephone" >
												</div>
												<div class="col-md-4">
													<select name="cont_telephone_type2" id="cont_telephone_type2" class="form-control mobiletype_2 cont_telephone_type2_ai mobiletype_2" placeholder="">
                                                      <option value="">Select</option>
                                                      <option value='Mobile'>Mobile</option>
                                                      <option value='Home'>Home</option>
                                                      <option value='Work'>Work</option>
                                                      <option value='Office'>Office</option>
                                                      <option value='Other'>Other</option>
                                                   </select>
												</div>
												<div class="col-md-4">
                                                   <input type="text" class="form-control cont_telephone_ext2_ai ext_2" id="cont_telephone_ext2" readOnly  name='cont_telephone_ext2' placeholder="Extension" >
                                                </div>
											</div>
										</div>
									</div>
									
                                    <div class="form-group-login">
                                        <label class="col-md-3">Email / User Name :<span style="color:red;font-size: 30px;vertical-align: middle;"> * </span></label>
                                        <div class="col-md-6">
                                            <input type="email" class="form-control email11 ent2 email_ai ent email_1 emailvalidation" id="email" name="email" placeholder="Email">
                                            <p class="email_mesage1" style="display:none;color:red;">
                                                <span style="color:red">This email alredy in used</span>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="form-group-login">
                                        <label class="col-md-3" style="display:none;">Verification Code :<span style="color:red;font-size: 30px;vertical-align: middle;"> * </span></label>
                                        <label class="col-md-3"></label>
                                        <div class="col-md-8">
                                            <div class="row" style="margin-bottom:0px !important;">
                                                <div class="col-sm-12 col-md-12 col-xs-12">
                                                    <input type="text" class="form-control codecheckshows1 ent1 codecheck" id="codecheck" name="code_ai" minlength="8" maxlength="8" style="display:none;width:120px;float:left;margin-right:10px;">
                                                    <button type="button" class="btn btn-primary emailnone emailalready autoadd1" id="autoadd1">Get Code</button>
                                                    <p style="color:red;display:none;margin:0px;line-height:20px;" class="showmessage1"><small>Please check your email an enter the code from email</small></p>
                                                    <p style="color:red;display:none;line-height:20px;" class="showmessage2"><small>If you do not receive email click get code again</small></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
									
								</div>
							</div>
							
						    <div class="tab-pane fade" id="step_two">
						        <div class="well slider-from-tab">
                                    <ul class="breadcrumbs">
                                        <li class="first"><a href="#" >Basic Info</a></li>
                                        <li class="active"><a href="#">Product Info</a></li>
                                        <li><a href="#">Pricing Info</a></li>
                                        <li class="last"><a href="#">Security</a></li>
                                    </ul>
									<h3 class="login-heading text-center">Product Information</h3>
									<input type="text" name="product_name"  class="ent3 productnameent3">
								</div>
						    </div>
						    <div class="tab-pane fade" id="step_three">
						        <div class="well slider-from-tab">
						            <ul class="breadcrumbs">
                                        <li class="first" ><a href="#" >Basic Info</a></li>
                                        <li ><a href="#">Product Info</a></li>
                                        <li class="active"><a href="#">Pricing Info</a></li>
                                        <li class="last"><a href="#">Security</a></li>
                                    </ul>
									<h3 class="login-heading text-center">Payment and Agreement Information</h3>
									
									<div class="form-group-login">
											<input type="text" name="product_name"  class="payments">
									</div>
								</div>
						    </div>
						    <div class="tab-pane fade" id="step_four">
						        <div class="well slider-from-tab">
						            <ul class="breadcrumbs">
                                        <li class="first"><a href="#" >Basic Info</a></li>
                                        <li><a href="#">Product Info</a></li>
                                        <li><a href="#">Pricing Info</a></li>
                                        <li class="last active"><a href="#">Security</a></li>
                                    </ul>
									<h3 class="login-heading text-center">Security Information</h3>
									<div class="form-group-login">
                                        <label class="col-md-3">Email / User Name :<span style="color:red;font-size: 30px;vertical-align: middle;"> * </span></label>
                                        <div class="col-md-6">
                                            <input type="email" class="form-control email11 ent2" id="email" name="email" placeholder="Email" readonly>
                                        </div>
                                        <div class="col-md-3">
                                            <input type="checkbox" name="" id="security_que" onclick="myFunction()" class="form-group-checkbox"> Show
                                        </div>
                                    </div>
									<div class="form-group-login">
									    <div class="col-md-3" style="padding:0px">
									        <label class="control-label pull-right">Password :<span style="color:red;font-size: 30px;vertical-align: middle;"> * </span></label><br>
									        <div class="clear clearfix"></div>
									        <label class="control-label pull-right" style="margin-top:12px;">Confirm Password :<span style="color:red;font-size: 30px;vertical-align: middle;"> * </span></label>
									    </div>
								
										<div class="col-md-3 col-sm-3 col-xs-12" >
											<input id="password" type="password" name="password" placeholder="New Password" class="form-control input-md ent2 passent2" data-placement="bottom" data-toggle="popover" data-container="body" type="button" data-html="true" onKeyUp="passwordStrength(this.value)">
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
									<div id="show_que" style="display:none;">
									    <div class="form-group-login">
									        <label class="col-md-3">Question 1 :</label>
									        <div class="col-md-6">
									            <select name="question1" id="question1" class="form-control" name="question1" readonly>
                                                    <option value="">Select</option>
                                                    <option value="What was your favorite place to visit as a child?" >What was your favorite place to visit as a child?</option>
                                                    <option value="Who is your favorite actor, musician, or artist?">Who is your favorite actor, musician, or artist?</option>
                                                    <option value="What is the name of your favorite pet?">What is the name of your favorite pet?</option>
                                                    <option value="In what city were you born?">In what city were you born?</option>
                                                    <option value="What is the name of your first school?">What is the name of your first school?</option>  
                                                </select>
								            </div>
								        </div>
								        <div class="form-group-login">
									        <label class="col-md-3">Answer 1 :</label>
									        <div class="col-md-6">
									            <input name="answer1" type="text" id="answer1" class="form-control">
								            </div>
								        </div>
								        <div class="form-group-login">
									        <label class="col-md-3">Question 2 :</label>
									        <div class="col-md-6">
									            <select name="question2" id="question2" class="form-control" name="question2" readonly>
                                                    <option value="">Select</option>
                                                    <option value="What is your favorite movie?">What is your favorite movie?</option>
                                                    <option value="What was the make of your first car?">What was the make of your first car?</option>
                                                    <option value="What is your favorite color?">What is your favorite color?</option>
                                                    <option value="What is your fathers middle name?">What is your fathers middle name?</option>
                                                    <option value="What is the name of your first grade teacher?">What is the name of your first grade teacher?</option>
                                                </select>
								            </div>
								        </div>
								        <div class="form-group-login">
									        <label class="col-md-3">Answer 2 :</label>
									        <div class="col-md-6">
									            <input name="answer2" type="text" id="answer2" class="form-control">
								            </div>
								        </div>
								        <div class="form-group-login">
									        <label class="col-md-3">Question 3 :</label>
									        <div class="col-md-6">
									            <select name="question3" id="question3" class="form-control" name="question3" readonly>
                                                <option value="">Select</option>
                                                <option value="What was your high school mascot?">What was your high school mascot?</option>
                                                <option value="Which is your favorite web browser?">Which is your favorite web browser?</option>
                                                <option value="In what year was your father born?">In what year was your father born?</option>
                                                <option value="What is the name of your favorite childhood friend?">What is the name of your favorite childhood friend?</option>
                                                <option value="What was your favorite food as a child?">What was your favorite food as a child?</option>
                                          </select>
								            </div>
								        </div>
								        <div class="form-group-login">
									        <label class="col-md-3">Answer 3 :</label>
									        <div class="col-md-6">
									            <input name="answer3" type="text" id="answer3" class="form-control">
								            </div>
								        </div>
								    </div>
									<div class="form-group-login">
									    <div class="col-md-3"></div>
										<label class="control-label col-md-9" style="text-align:left;padding: 0px 15px;">
										<input type="checkbox" name="term" id="term" value="1" class="form-group-checkbox"> I Agree All 
										<a href="#" data-toggle="modal" data-target="#termsModal">Terms and Conditions</a>
										 & Create my account
										</label>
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
                                               <p>{!!$description->description!!}</p>
                                            </div>
                                            <div class="modal-footer">
                                               <button type="button" id="add_opt_bname" class="btn btn-primary">Save</button>
                                               <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                            </div>
                                         
                                      </div>
                                   </div>
                                </div>
                        
						        <button type="submit" class="btn btn-default btn-success create_my_btn pull-right" name="submit">Create Account </button>
						    </div>
							    
							<ul class="pager wizard">
					            <li class="st_previous previous"><a href="javascript: void(0);">Previous</a></li>
					            <li class="st_next next"  id="nextshow"><a href="javascript: void(0);">Next</a></li>
					            <!--<li class="st_next next nexthide" id="nextshow" ><a href="javascript: void(0);">Next</a></li>-->
			        		</ul>
			        	</div>
			        	</div>
						</form>
					</div>
				</div>
			</div>
		</div>
		


</div>
</div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.1/js/select2.min.js"></script>
<script>


$('.selectradio').change(function(){
    var value = $( this ).val();
    if(value=='Business')
    {
    	$('.commer_type').show();
    }else{
    	$('.commer_type').hide();
    }
});

$('#nextshow').css("display","block");
$('.nexthide').css("display","block");
window.onscroll = function() {scrollFunction()};

function scrollFunction() {
    if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
        document.getElementById("one").style.display = "block";
    } else {
        document.getElementById("one").style.display = "none";
    }
}
// When the user clicks on the button, scroll to the top of the document
function topFunction() {
    document.body.scrollTop = 0;
    document.documentElement.scrollTop = 0;
}

function topFunction2() {
    document.body.scrollTop = 0;
    document.documentElement.scrollTop = 0;
}

function topFunction3() {
    document.body.scrollTop = 0;
    document.documentElement.scrollTop = 0;
}

function topFunction4() {
    document.body.scrollTop = 0;
    document.documentElement.scrollTop = 0;
}

function topFunction5() {
    document.body.scrollTop = 0;
    document.documentElement.scrollTop = 0;
}

function topFunction6() {
    document.body.scrollTop = 0;
    document.documentElement.scrollTop = 0;
}

function topFunction7() {
    document.body.scrollTop = 0;
    document.documentElement.scrollTop = 0;
}

function topFunction8() {
    document.body.scrollTop = 0;
    document.documentElement.scrollTop = 0;
}

function topFunction9() {
    document.body.scrollTop = 0;
    document.documentElement.scrollTop = 0;
}

function topFunction10() {
    document.body.scrollTop = 0;
    document.documentElement.scrollTop = 0;
}
</script>
<script>

var currentTab = 0; // Current tab is set to be the first tab (0)
showTab(currentTab); // Display the current tab

function showTab(n) {
  // This function will display the specified tab of the form...
  var x = document.getElementsByClassName("tab");

  x[n].style.display = "block";
  //... and fix the Previous/Next buttons:
  
  if (n == 0) {
    document.getElementById("prevBtn").style.display = "none";
  } else {
    document.getElementById("prevBtn").style.display = "inline";
  }
  if (n == (x.length - 1)) {
    document.getElementById("nextBtn").innerHTML = "Submit";
    $("#nextBtn").click(function(){
         $('#modal_submitquote').modal('show');
    });
  } else {
    document.getElementById("nextBtn").innerHTML = "Next";
  }
  //... and run a function that will display the correct step indicator:
  fixStepIndicator(n)
}

function nextPrev(n) {
  // This function will figure out which tab to display
  var x = document.getElementsByClassName("tab");
  // Exit the function if any field in the current tab is invalid:
  if (n == 1 && !validateForm()) return false;
  // Hide the current tab:
  x[currentTab].style.display = "none";
  // Increase or decrease the current tab by 1:
  currentTab = currentTab + n;
  // if you have reached the end of the form...
  if (currentTab >= x.length) {
    // ... the form gets submitted:
    document.getElementById("regForm").submit();
    return false;
  }
  // Otherwise, display the correct tab:
  showTab(currentTab);
}

function validateForm() {
  // This function deals with validation of the form fields
  var x, y, i, valid = true;
  
  // If the valid status is true, mark the step as finished and valid:
  if (valid) {
    document.getElementsByClassName("step")[currentTab].className += " finish";
  }
  return valid; // return the valid status
}

function fixStepIndicator(n) {
  // This function removes the "active" class of all steps...
  var i, x = document.getElementsByClassName("step");
  for (i = 0; i < x.length; i++) {
    x[i].className = x[i].className.replace(" active", "");
  }
  //... and adds the "active" class on the current step:
  x[n].className += " active";
}

$("#tel1").mask("(999) 999-9999");
$("#tel2").mask("(999) 999-9999");
$("#empzipcode").mask("99999");
</script>


<script>
$(document).ready(function(){


    $(".ent").keyup(function()
    {
        if($('.nametype_1').val() =='' && $('.fname_1').val() =='' && $('.lname_1').val() =='' && $('.address_1').val() =='' && $('.country_1').val() =='' && $('.city_1').val() =='' 
        && $('.city_1').val() =='' && $('.state_1').val() =='' && $('.zip_1 ').val() =='' && $('.tel_1').val() =='' && $('.teltype_1').val() =='' && $('.email_1 ').val() =='')
        {
            $('.emailnone').css('opacity','0.7');
            $('.emailnone').css("pointer-events", "none");
            //$('.st_next').css("display","block");
            $('.st_next').css("display","none");
        }
        else
        {
            $('.emailnone').css('opacity','1');
            $('.emailnone').css("pointer-events", "");
            $('.st_next').css("display","none");
        }
    });
    $('.st_next').css("display","none");
    $(".ent1").keyup(function()
    {
        if($('.codecheck').val() =='') 
        {
            $('.st_next').css("display","none");
        }
        else{
            $('.st_next').css("display","block");
        }
    });
    $(".payments").keyup(function()
    {
        if($('.codecheck').val() =='') 
        {
            $('.st_next').css("display","none");
        }
        else{
            $('.st_next').css("display","block");
        }
    });
    
    
    $("body").on("click",".st_next",function(){ 
        $(this).css("display","none");
    });
    $("body").on("click",".st_previous",function(){ 
        $('.st_next').css("display","block");
    });
    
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
             //var company_name_ai = $('.company_name_ai').val();
             var nametype_ai = $('.nametype_ai').val();
             var fname_ai = $('.fname_ai').val();
             var mname_ai = $('.mname_ai').val();
             var lname_ai = $('.lname_ai').val();
             
             var cont_city_ai = $('.cont_city_ai').val();
             var cont_state_ai = $('.cont_state_ai').val();
             var cont_zip_ai = $('.cont_zip_ai').val();
             
             var cont_telephone_number1_ai = $('.cont_telephone_number1_ai').val();
             var cont_telephone_type1_ai = $('.cont_telephone_type1_ai').val();
             var cont_telephone_ext1_ai = $('.cont_telephone_ext1_ai').val();
             
             var cont_telephone_number2_ai = $('.cont_telephone_number2_ai').val();
             var cont_telephone_type2_ai = $('.cont_telephone_type2_ai').val();
             var cont_telephone_ext2_ai = $('.cont_telephone_ext2_ai').val();
             
             var email_ai = $('.email_ai').val();
             
             $.ajax({
                   type: "post",
                   url: "{!!route('memservice.memservicesadd')!!}",
                   dataType: "json",
                   data: {"_token": "{{ csrf_token() }}",'nametype_ai':nametype_ai,'fname_ai':fname_ai,'mname_ai':mname_ai,'lname_ai':lname_ai,
                                    'cont_city_ai':cont_city_ai,'cont_state_ai':cont_state_ai,'cont_zip_ai':cont_zip_ai,'cont_telephone_number1_ai':cont_telephone_number1_ai,
                                    'cont_telephone_type1_ai':cont_telephone_type1_ai,'cont_telephone_ext1_ai':cont_telephone_ext1_ai,
                                    'cont_telephone_number2_ai':cont_telephone_number2_ai,'cont_telephone_type2_ai':cont_telephone_type2_ai,
                                    'cont_telephone_ext2_ai':cont_telephone_ext2_ai,'email_ai':email_ai},
                   success: function(data){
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
                                var cont_telephone_type_ai11 = $('.cont_telephone_type1_ai').val();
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
        $.get('https://domyinsurance.com/live/getquotemember?email='+emal, function(data)
	    {
	        if(data.verfi_code==aa)
	        {
	           $('#nextshow').show();
	           $('.showmessage1').hide();
	           $('.showmessage2').hide();
	           
	            var company_name_ai11 = $('.company_name_ai').val();
	            var fname_ai11 = $('.fname_ai').val();
                var lname_ai11 = $('.lname_ai').val();
                var email_ai11 = $('.email_ai').val();
                var cont_telephone_number_ai11 = $('.cont_telephone_number1_ai').val();
                var cont_telephone_type_ai11 = $('.cont_telephone_type1_ai').val();
                $('.agent_id').val(data.id);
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
    

    $(document).on('blur','.email_check', function()
    {
        
        var emal=$(this).val();
        $.get('https://domyinsurance.com/live/checkquoteemail?email='+emal, function(data)
	    {
	        if(data.email==emal && data.status==3)
	        {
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
	             $('#nextshow').hide();
	           //$('.nexthide').show();
	           $('.email_mesage1').hide();
	           $('.emailalready').show();
	        }
	    });
    });
    
    
    $(document).ready(function() {
  $('.nexthide').show();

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
    
    
</script>

</div>

<script type="text/javascript" src="https://cdn.jsdelivr.net/bootstrap.wizard/1.3.2/jquery.bootstrap.wizard.min.js"></script>
<script type="text/javascript" src="https://domyinsurance.com/live/public/frontcss/js/bootstrap.validation.min.js"></script>
<script type="text/javascript" src="https://domyinsurance.com/live/public/frontcss/js/bootstrapvalidator.min.js"></script>
<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.3.0/css/datepicker.min.css" />
<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.3.0/css/datepicker3.min.css" />
<script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.3.0/js/bootstrap-datepicker.min.js"></script>
<script>
   $('#nextshow').show();
$(document).ready(function() 
{
    $("#obilgee_zip").mask("99999");
      $("#cont_zip").mask("99999");
      $("#cont_telephone_number1").mask("(999) 999-9999");
      $("#cont_telephone_number2").mask("(999) 999-9999");
      $("#cont_telephone_ext1").mask("99999");
      $("#cont_telephone_ext2").mask("99999");
       
      $("#cont_telephone_number_ai").mask("(999) 999-9999");

    

    $(document).on('change','.countryId', function()
    {
       var id = $(this).val();
       if(id=='USA')
       {
              $("#obilgee_zip").mask("99999");
              $("#cont_zip").mask("99999");
              $("#cont_telephone_number1").mask("(999) 999-9999");
              $("#cont_telephone_number2").mask("(999) 999-9999");
              $("#cont_telephone_ext1").mask("99999");
              $("#cont_telephone_ext2").mask("99999");
               
              $("#cont_telephone_number_ai").mask("(999) 999-9999");

       }
       else if(id=='IND')
       {
            $("#obilgee_zip").mask("999999");
              $("#cont_zip").mask("999999");
              $("#cont_telephone_number1").mask("99999 99999");
              $("#cont_telephone_number2").mask("99999 99999");
              $("#cont_telephone_ext1").mask("999999");
              $("#cont_telephone_ext2").mask("999999");
               
              $("#cont_telephone_number_ai").mask("99999 99999");
       }
   });
});



</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.16.0/jquery.validate.min.js"></script>
<script type="text/javascript">
$.ajaxSetup({
	headers:{'X-CSRF-Token': $('input[name="_token"]').val()}
});

$(document).ready(function()
{
    $('.mobiletype_1').on('change', function() 
    {
        
        if(this.value=='Office')
        {
            $(".ext_1").prop("readonly", false);
            $('.ext_1').val();
        }
        else
        {
            $(".ext_1").prop("readonly", true);
            $('.ext_1').val('');
        }
    });
    
    $('.mobiletype_2').on('change', function() 
    {
        
        if(this.value=='Office')
        {
            $(".ext_2").prop("readonly", false);
            $('.ext_2').val();
        }
        else
        {
            $(".ext_2").prop("readonly", true);
            $('.ext_2').val('');
        }
    });    
    
    $(document).on("blur", "#email", function()
	{
		var email = $(this).val();
		$.get('{!!URL::to('/checkmemberemail')!!}?email='+email, function(data)
		{  
		    if(data.email==email && data.status==3)
	        {
	           $('.email_mesage1').hide();
	           $('.emailalready').show();
	        }
	        else if(data.email==email && data.status==1)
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
    
    
 	$('#datePicker').datepicker({
        format: 'mm/dd/yyyy',
        todayHighlight :true,
        startDate: "today",
        autoclose: true
    })

    .on('changeDate', function(e) {
        // Revalidate the date field
        $('#Agentregister').formValidation('revalidateField', 'effective_date');
    });

   	$.validator.addMethod("regex", function(value, element, regexpr) {          
     	return regexpr.test(value);
   	}, "The password should contain Minimum 8 and Maximum 12 characters at least 1 Uppercase Alphabet, 1 Lowercase Alphabet, 1 Number and 1 Special Character");  
 $.validator.addMethod("email", function(value, element) {
                return this.optional(element) || /^[a-zA-Z0-9._-]+@[a-zA-Z0-9-]+\.[a-zA-Z.]{2,5}$/i.test(value);
            }, "Email Address is invalid: Please enter a valid email address.");
	var $validator = $("#Customerregister").validate({
	    rules: {  
	   		effective_date: {
		    	required: true,
		  	},
	      	residential: {
	        	required: true,
	      	},
	      	bond_state: {
	      		required: true,
	      	},
	      	type_of_bond: {
		        required: true,
	      	},
	      	fname_ai: {
		        required: true,
	      	},
	      	lname_ai: {
		        required: true,
	      	},
	      	company_name_ai: {
		        required: true,
	      	},
	      	email_ai: {
	        	required: true,
	        },
	      	
	      	cont_telephone_number_ai: {
		        required: true,
	      	},
	      	amount: {
	        	required: true,
	      	},
	       	obilgee: {
	        	required: true,
	       	},
	       	country: {
	        	required: true,
	       	},
	       	obilgee_city: {
	        	required: true,
	       	},
	       	obilgee_state: {
	        	required: true,  
	       	},
	       	obilgee_zip : {
	        	required: true,  
	       	},
	       	fname: {
	        	required: true,
	       	},
	       	lname: {
	        	required: true,
	       	},
	       	cont_address: {
	        	required: true,
	       	},
	       	cont_city: {
	       	 	required: true,
	       	},
	       	cont_state: {
	       	 	required: true,
	       	},
	       	cont_zip: {
	       	 	required: true,
	       	},
	       	cont_telephone_number1: {
	       	 	required: true,
	       	},
	        term: {
		       	required: true,
		    },
	 		email: {
	        	required: true,
	       	},
			password: {
	        	required: true,
	        	regex: /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[$@$!%*?&])[A-Za-z\d$@$!%*?&]{8}/
	        },
			cpassword: {
				required: true,       
				equalTo: "#password"
			}
	    },
	 	messages: {
			/*c_email: {
	            required: "Please Enter Your Email Address",
	            email: "Please Enter A Valid Email Address",
	            remote: "Email already in use!"            
	        },*/
			bond_state: {
	            required: "Please Select Your state",
	        },
			type_of_bond: {
	            required: "Please Select Your Type of Bond",
	            
	        },
			fname_ai: {
	            required: "This Field is required",
	            
	        },
	        lname_ai: {
	            required: "This Field is required",
	        },
	        company_name_ai: {
	            required: "This Field is required",
	        },
	      	email_ai: {
		        required: "This Field is required",
			},
	      	cont_telephone_number_ai: {
		         required: "This Field is required",
	      	},
			amount: {
	            required: "Please enter Amount",
	            
	        },
			obilgee: {
	            required: "Please enter Your Obilgee Name",
	            
	        },
	        country: {
	            required: "Please select Country",
	            
	        },
			obilgee_city: {
	            required: "Please enter City",
	            
	        },
			obilgee_state: {
	            required: "Please Select State",
	            
	        },
			obilgee_zip: {
	            required: "Please enter Zip Code",
	            
	        },

			fname: {
	            required: "Please enter Your First Name ",
	            
	        },
			lname: {
	            required: "Please enter Your Last Name",
	            
	        },
			cont_address: {
	            required: "Please enter Your Address",
	            
	        },
			cont_city: {
	        	required: "Please enter City",
	            
			},
			cont_state: {
	        	required: "Please Select State",
	            
			},
			cont_zip: {
	            required: "Please enter Zip Code",
	            
	        },
			cont_telephone_number1: {
	        	required: "Please enter Your Telephone Number",
			},
			term:  {
	        	required: "Please Select Terms & Condition",
	            
			},
			email: {
	        	required: "Please enter Your email",
	            
			},
// 			passwrord: {
            password: {
	           // required: "Please enter Your Password",
				//minlength: "The password should contain Minimum 8 and Maximum 12 characters at least 1 Uppercase Alphabet, 1 Lowercase Alphabet, 1 Number and 1 Special Character",
	           // regex: "The password should contain Minimum 8 and Maximum 12 characters at least 1 Uppercase Alphabet, 1 Lowercase Alphabet, 1 Number and 1 Special Character",             
	        },
			//cpasswrord: {
			cpassword: {
	            required: "Please enter Your Confirm Password",
	            cpassword: "Enter Confirm Password Same as Password"
	        },
	    }
	});

	$('#smartwizard').bootstrapWizard({
	    'tabClass': 'nav nav-pills',
	    'onNext': function(tab, navigation, index) {
	      	var $valid = $("#Customerregister").valid();

	      	if (!$valid) {
	        	$validator.focusInvalid();
	        	return false;
	      	}
	    },
	    'onTabClick': function(activeTab, navigation, currentIndex, nextIndex) {
	    	if (nextIndex <= currentIndex) {
	    		return;
	    	}
	    	var $valid = $("#Customerregister").valid();
	    	if (!$valid) {
	    		$validator.focusInvalid();
	    		return false;
	    	}
	    	if (nextIndex > currentIndex+1){
	    		return false;
	    	}
	    }
	});
});
</script>

<script>

        function myFunction() {
  // Get the checkbox
  var checkBox = document.getElementById("security_que");
  // Get the output text
  var text = document.getElementById("show_que");

  // If the checkbox is checked, display the output text
  if (checkBox.checked == true){
    text.style.display = "block";
  } else {
    text.style.display = "none";
  }
}
    </script>
<script>

    
        	$(".emailvalidation").on('keyup', function postinput(){
        
         var token="{{ csrf_token() }}";
				$.ajax({
				type:'get',
				async:false,
					url:"{{ route('check-email-unique') }}",
				data:{
						"email":$("#email").val(),
						"_token":token
					},
				success:function(response) {
				
					if(response=='yes')
					{
					console.log('sssssssssss');
						$('.email_mesage1').show();

					}
				}
				});
                

        });

      
</script>
        
</body>
</html>
