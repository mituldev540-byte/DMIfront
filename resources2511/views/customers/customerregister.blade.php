@php
use Illuminate\Support\Facades\URL;
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="csrf-token" content="5x5lnzRIRzZp8gh2DTVgeSZT0KUGVGIJwzK2QTJD" />
	<title>Do My Insurance</title>
	<link rel="icon" href="favicon.ico" type="image/x-icon" />
    <link rel="icon" type="image/png" sizes="96x96" href="{{ s3_public_url('employee/img/favicon.png') }}">

    <link href="https://fonts.googleapis.com/css?family=Roboto" rel="stylesheet"> 
    <link href="https://fonts.googleapis.com/css?family=Proza+Libre" rel="stylesheet" />
    <link rel="stylesheet" type="text/css" href="{{ asset('public/frontcss/css/bootstrap.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('public/frontcss/css/main.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('public/frontcss/css/style.css') }}" />
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />

    <script type="text/javascript" src="{{ asset('public/frontcss/js/jquery.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('public/frontcss/js/bootstrap.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('public/admincss/js/jquery.maskedinput.js') }}"></script>
    <script src="{{ asset('public/admincss/js/jquery.maskedinput.min.js') }}"></script>

    <script type="text/javascript" src="{{ asset('public/frontcss/js/stepform.js') }}"></script>
    <script type="text/javascript" src="{{ asset('public/admincss/js/passwordst.js') }}"></script>
    <script src="{{ asset('public/frontcss/js/bootstrap-formhelpers.min.js') }}"></script>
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
    html, body {
      min-height: 100%;
      margin: 0;
      padding: 0;
    }

    .web-size {
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }
    body {
        background: url("{{ s3_public_url('images/login_bgimg_3.png') }}") center/cover no-repeat;
    }
/* ══════════════════════════════
       HEADER
    ══════════════════════════════ */
    .site-header {
      width: 100%;
      background: #fff;
      padding: 10px 20px;
      min-height: 60px;
      height: auto;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 10px;
      z-index: 100;
      box-shadow: 0 2px 16px rgba(11,31,58,.25);
    }

    .header-logo {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .header-logo img {
      max-width: 140px;
      height: auto;
    }

    .header-service {
      display: flex;
      align-items: center;
      gap: 14px;
    }

    .service-label {
      text-align: right;
      line-height: 1.25;
    }

    .service-label .s-title {
      font-size: 10px; font-weight: 600;
      letter-spacing: .1em; text-transform: uppercase;
      color: #3498db;
    }

    .service-label .s-number {
      font-size: 15px; font-weight: 600;
      color: #075387;
      letter-spacing: .02em;
    }

    .service-icon {
      width: 36px; height: 36px;
      background: rgba(63, 156, 199, 0.12);
      border: 1px solid rgba(63,156,199,0.25);
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      flex-shrink: 0;
    }

    .service-icon svg {
      width: 16px; height: 16px;
      stroke: #3498db; fill: none;
      stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round;
    }

    .header-divider {
      width: 1px; height: 28px;
      background: rgba(0,0,0,.1);
      margin: 0 4px;
    }

    /* ══════════════════════════════
       FOOTER
    ══════════════════════════════ */
        .footer { 
            position: relative; 
            margin-top: auto; 
            color: #c8e4ff; 
            text-align: center; 
            font-size: 13px; 
        }
        .footer-wave { 
            display: block; 
            width: 100%; 
            height: clamp(50px, 7vw, 100px); 
            margin-bottom: -1px; 
        }
        .footer-bar { 
            background: linear-gradient(110deg, #063c75, #07569b 55%, #06427f); 
            color: white !important;
            padding: 8px 20px 24px; 
        }
        .footer-bar span {
            color: white;
        }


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
    margin-bottom: 0px;
    z-index: 1000;
    margin-top: 15px;
    margin-right: 0px;
    position: relative;
    padding: 7px 12px;
}
.description {
  padding-left: 15px;
  border-left: 2px solid #000;
}
ul.breadcrumbs {
  padding: 0px;
  font-size: 0px;
  line-height: 0px;
  display: flex;
  width: 100%;
  height: auto;
  flex-wrap: wrap;
  margin-bottom: 20px;
}
ul.breadcrumbs li {
  position: relative;
  margin: 0px;
  padding: 0px;
  list-style: none;
  flex: 1 1 25%;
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
  padding-left: 15px;
  border-radius: 5px 0px 0px 5px;
}
ul.breadcrumbs li.last:before {
  display: none;
}
ul.breadcrumbs li.last:after {
  display: none;
}
ul.breadcrumbs li.last a {
  padding-right: 15px;
  border-radius: 0px 5px 5px 0px;
}
ul.breadcrumbs li a {
  display: block;
  font-size: 14px;
  line-height: 40px;
  color: #757575; 
  padding: 0px 10px;
  text-decoration: none;
  background: #fff;
  border: 1px solid #ddd;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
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
.slider-from, .step-box {
    width: 100% !important;
    max-width: 920px;
    margin: 20px auto;
    box-sizing: border-box;
}
.auth-box, .home-banner, .container {
    width: 100%;
    max-width: 960px;
    margin: 0 auto;
    padding: 0 10px;
}
.form-control, textarea {
    width: 100%;
    background: #ffffff !important;
}
.form-group-login {
    margin-bottom: 15px;
    display: inline-block;
    width: 100%;
}

.vertical-align-wrap { 
    position: relative; 
    width: 100%; 
    flex: 1 0 auto; 
    display: flex; 
    align-items: center; 
    justify-content: center; 
}

.vertical-align-middle { 
    width: 100%;
    min-height: calc(100vh - 100px);
    display: flex; 
    align-items: center; 
    justify-content: center; 
    padding: 30px 15px;

}

@media (max-width: 991px) {
    div#smartwizard label.col-md-3.col-sm-3.col-xs-12.control-label{
            text-align: left;
    }
    input[type=text] {
        margin-top: 3px !important;
        margin-bottom: 3px !important;
    }
}

@media (max-width: 768px) {
    .site-header {
        justify-content: center;
        text-align: center;
    }
    
    .service-label .s-number {
        font-size: 13px;
    }

    ul.breadcrumbs li {
        flex: 1 1 50%;
        margin-bottom: 5px;
    }

    ul.breadcrumbs li:before, ul.breadcrumbs li:after {
        display: none;
    }

    .col-md-3, .col-md-4, .col-md-6, .col-md-7, .col-md-8, .col-md-9 {
        width: 100% !important;
        margin-bottom: 8px;
    }

    .control-label {
        text-align: left !important;
        padding-left: 0 !important;
    }

    .create_my_btn {
        width: 100%;
    }

    .col-md-2.col-sm-2.col-xs-6.Sel {
        width: 100%;
        margin-bottom: 8px;
    }

    .col-md-4.col-sm-4.col-xs-6.Sel input#fname{
        margin: 0px !important;
    }
    .col-md-2.col-sm-2.col-xs-6.Sel input#mname{
        margin: 0px !important;
    }
    .col-md-4.col-sm-4.col-xs-6.Sel input#lname{
        margin: 0px !important;
    }
}
</style>
</head>
<body>
<div class="web-size">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.1/css/select2.min.css">

    <header class="site-header">
      <!-- Logo (left) -->
      <a class="header-logo" href="https://domyinsurance.com/live">
        <div class="header-logo-icon" >
          <img src="https://domyinsurance.com/images/Header_logo.svg" style="max-width: 200px !important;" alt="Logo">
        </div>
      </a>

      <!-- Service Desk (right) -->
      <div class="header-service">
        <div class="service-icon">
          <svg viewBox="0 0 24 24">
            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.45 2 2 0 0 1 3.59 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.56a16 16 0 0 0 6.29 6.29l1.62-1.62a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>
          </svg>
        </div>
        <div class="service-label">
          <div class="s-title">Service Desk</div>
          <div class="s-number">770-869-2531</div>
        </div>
        <div class="header-divider"></div>
      </div>
    </header>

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
                                            
                                            <input type="hidden" name="id" class="agent_id">						
                                            
                                            <div class="form-tab">
                                                <label class="col-md-3"></label>
                                                <div class="col-md-7">
                                                  <div class="row">
                                                    <div class="col-md-4 col-sm-2 col-xs-6">
                                                      <label class="fancy-radio">
                                                        <input name="businesstype" value="Personal" checked type="radio" class="selectradio">
                                                        <span><i></i>Personal</span>
                                                      </label>
                                                    </div>
                                                    <div class="col-md-4 col-sm-2 col-xs-6">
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
                                                <div class="col-md-9 col-sm-12">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <input class="form-control" type="text" id="company_name" name="company_name" placeholder="Company Name">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group-login commer_type" style="display:none;">
                                                <label class="col-md-3 control-label">Business Name :<span style="color:red;font-size: 30px;vertical-align: middle;"> * </span></label>
                                                <div class="col-md-9 col-sm-12">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <input class="form-control" type="text" id="business_name" name="business_name" placeholder="Business Name">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
            
                                            <div class="form-group-login">
                                                <label class="col-md-3 control-label">Applicant Name :<span style="color:red;font-size: 30px;vertical-align: middle;"> * </span></label>
                                                <div class="col-md-9 col-sm-12">
                                                    <div class="row">
                                                        <div class="col-md-2 col-sm-2 col-xs-6 Sel">
                                                            <select class="form-control nametype_ai ent nametype_1" name="nametype">
                                                                <option value="">Sel.</option>
                                                                <option value="mr">Mr.</option>
                                                                <option value="mrs">Mrs.</option>
                                                                <option value="miss">Miss.</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-4 col-sm-4 col-xs-6 Sel">
                                                            <input class="form-control fname11 fname_ai ent fname_1" type="text" id="fname" name="fname" placeholder="Full Name">
                                                        </div>
                                                        <div class="col-md-2 col-sm-2 col-xs-6 Sel">
                                                            <input class="form-control mname_ai ent mname_1" type="text" id="mname" name="mname" placeholder="M" minlength="1" maxlength="1">
                                                        </div>
                                                        <div class="col-md-4 col-sm-4 col-xs-6  Sel">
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
                                                <div class="col-md-9 col-sm-12">
                                                    <div class="row">
                                                        <div class="col-md-4 col-sm-4">
                                                           <input type="text" name="cont_city" id="cont_city" class="form-control ent2 cityent2 cont_city_ai ent city_1" placeholder="City" >
                                                        </div>
                                                        <div class="col-md-4 col-sm-4">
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
                                                        <div class="col-md-4 col-sm-4">
                                                            <input type="text" id="cont_zip" name='cont_zip' class="form-control ent2 zipent2 cont_zip_ai ent zip_1" placeholder="Zip" >
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="form-group-login">
                                                <label class="col-md-3 col-sm-3 col-xs-12 control-label">Telephone 1 :<span style="color:red;font-size: 30px;vertical-align: middle;"> * </span></label>
                                                <div class="col-md-9 col-sm-12">
                                                    <div class="row">
                                                        <div class="col-md-4 col-sm-4">
                                                            <input class="form-control cont_telephone_number111 ent2 content2 cont_telephone_number1_ai ent tel_1" type="text" name="cont_telephone_number1" id="cont_telephone_number1" placeholder="Telephone">
                                                        </div>
                                                        <div class="col-md-4 col-sm-4">
                                                            <select class="form-control cont_telephone_type111 cont_telephone_type1_ai mobiletype_1 ent teltype_1" name="cont_telephone_type1" id="cont_telephone_type1">
                                                              <option value="">Select</option>
                                                              <option value='Mobile'>Mobile</option>
                                                              <option value='Home'>Home</option>
                                                              <option value='Work'>Work</option>
                                                              <option value='Office'>Office</option>
                                                              <option value='Other'>Other</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-4 col-sm-4">
                                                            <input type="text" class="form-control cont_telephone_ext1_ai ext_1" id="cont_telephone_ext1" readonly name='cont_telephone_ext1' placeholder="Extension" >
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="form-group-login">
                                                <label class="col-md-3 col-sm-3 col-xs-12 control-label" style="padding: 4px 20px;">Telephone 2 :</label>
                                                <div class="col-md-9 col-sm-12">
                                                    <div class="row">
                                                        <div class="col-md-4 col-sm-4">
                                                            <input class="form-control cont_telephone_number2_ai" type="text" name="cont_telephone_number2" id="cont_telephone_number2" placeholder="Telephone" >
                                                        </div>
                                                        <div class="col-md-4 col-sm-4">
                                                            <select name="cont_telephone_type2" id="cont_telephone_type2" class="form-control mobiletype_2 cont_telephone_type2_ai mobiletype_2" placeholder="">
                                                              <option value="">Select</option>
                                                              <option value='Mobile'>Mobile</option>
                                                              <option value='Home'>Home</option>
                                                              <option value='Work'>Work</option>
                                                              <option value='Office'>Office</option>
                                                              <option value='Other'>Other</option>
                                                           </select>
                                                        </div>
                                                        <div class="col-md-4 col-sm-4">
                                                           <input type="text" class="form-control cont_telephone_ext2_ai ext_2" id="cont_telephone_ext2" readOnly name='cont_telephone_ext2' placeholder="Extension" >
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
                                                            <button type="button" class="btn btn-primary emailnone emailalready autoadd1" id="autoadd1" style="background: #278ddb;border-color: #278ddb;">Get Code</button>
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
                                            <input type="text" name="product_name" class="ent3 productnameent3">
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
                                                    <input type="text" name="product_name" class="payments">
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
                                                      @if(!empty($description) && isset($description->description))
                                                        <p>{!! $description->description !!}</p>
                                                    @endif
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
                                        <li class="st_next next" id="nextshow"><a href="javascript: void(0);">Next</a></li>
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

<footer class="footer">
  <svg class="footer-wave" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
    <path d="M0 30 C240 90 480 95 720 60 C960 25 1200 20 1440 45 V100 H0Z" fill="#57b8f2" opacity=".9"/>
    <path d="M0 50 C240 100 480 105 720 72 C960 40 1200 35 1440 60 V100 H0Z" fill="#07569b"/>
  </svg>
  <div class="footer-bar">Copyright © 2018–<span id="year">2026</span>. All Rights Reserved.</div>
</footer>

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

function topFunction() {
    document.body.scrollTop = 0;
    document.documentElement.scrollTop = 0;
}
</script>
<script>
var currentTab = 0;
showTab(currentTab);

function showTab(n) {
  var x = document.getElementsByClassName("tab");
  if(x.length > 0) {
      x[n].style.display = "block";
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
      fixStepIndicator(n);
  }
}

function fixStepIndicator(n) {
  var i, x = document.getElementsByClassName("step");
  for (i = 0; i < x.length; i++) {
    x[i].className = x[i].className.replace(" active", "");
  }
  if(x.length > 0) {
      x[n].className += " active";
  }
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

<script type="text/javascript">
$(document).ready(function () {

    $('#autoadd1').on('click', function (e) {
        e.preventDefault();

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
    url: "{{ route('memservice.memservicesadd') }}",
    type: "POST",
    headers: {
        'Accept': 'application/json'
    },
    data: {
        nametype_ai: nametype_ai,
        fname_ai: fname_ai,
        mname_ai: mname_ai,
        lname_ai: lname_ai,
        cont_city_ai: cont_city_ai,
        cont_state_ai: cont_state_ai,
        cont_zip_ai: cont_zip_ai,
        cont_telephone_number1_ai: cont_telephone_number1_ai,
        cont_telephone_type1_ai: cont_telephone_type1_ai,
        cont_telephone_ext1_ai: cont_telephone_ext1_ai,
        cont_telephone_number2_ai: cont_telephone_number2_ai,
        cont_telephone_type2_ai: cont_telephone_type2_ai,
        cont_telephone_ext2_ai: cont_telephone_ext2_ai,
        email_ai: email_ai,
        _token: "{{ csrf_token() }}"
    },
    dataType: "json",

success: function (data) {

    if (data.status === 'success') {

        alert(data.message || 'Verification code sent successfully. Please check your email.');

        $('.showmessage1').show();
        $('.showmessage2').show();
        $('.nexthide').hide();
        $('.codecheckshow1').css('visibility', 'visible');
        $('.codecheckshows1').show();

        $('#exampleModal').modal('hide');

    } else {

        alert(data.message || 'Unable to process request.');

    }
},

error: function (xhr) {

    console.error('HTTP Status:', xhr.status);
    console.error('Response:', xhr.responseText);

    var message = 'Error processing request. Please try again.';

    if (xhr.responseJSON && xhr.responseJSON.message) {
        message = xhr.responseJSON.message;

    } else if (xhr.status === 419) {
        message = 'Session expired. Please refresh the page and try again.';

    } else if (xhr.status === 429) {
        message = 'Maximum OTP requests reached. Please try again later.';
    }

    alert(message);
}
});
    });

});

    
    $(document).on('blur','#codecheck', function()
    {
        var aa=$(this).val();
        var emal=$('.email_ai').val();
        $.get("{{ url('getquotemember') }}?email=" + emal, function(data)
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
        $.get("{{ url('checkquoteemail') }}?email=" + emal, function(data)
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
	           $('.email_mesage1').hide();
	           $('.emailalready').show();
	        }
	    });
    });
</script>

<script type="text/javascript" src="https://cdn.jsdelivr.net/bootstrap.wizard/1.3.2/jquery.bootstrap.wizard.min.js"></script>
<link rel="stylesheet" type="text/css" href="{{ asset('public/frontcss/js/bootstrap.validation.min.js') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('public/frontcss/js/bootstrapvalidator.min.js') }}" />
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

	var $validator = $("#Customerregister").validate({
	    rules: {  
	   		effective_date: { required: true },
	      	residential: { required: true },
	      	bond_state: { required: true },
	      	type_of_bond: { required: true },
	      	fname_ai: { required: true },
	      	lname_ai: { required: true },
	      	company_name_ai: { required: true },
	      	email_ai: { required: true },
	      	cont_telephone_number_ai: { required: true },
	      	amount: { required: true },
	       	obilgee: { required: true },
	       	country: { required: true },
	       	obilgee_city: { required: true },
	       	obilgee_state: { required: true },
	       	obilgee_zip : { required: true },
	       	fname: { required: true },
	       	lname: { required: true },
	       	cont_address: { required: true },
	       	cont_city: { required: true },
	       	cont_state: { required: true },
	       	cont_zip: { required: true },
	       	cont_telephone_number1: { required: true },
	        term: { required: true },
	 		email: { required: true },
			password: {
	        	required: true,
	        	regex: /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[$@$!%*?&])[A-Za-z\d$@$!%*?&]{8}/
	        },
			cpassword: {
				required: true,       
				equalTo: "#password"
			}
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
	    }
	});
});

function myFunction() {
  var checkBox = document.getElementById("security_que");
  var text = document.getElementById("show_que");
  if (checkBox.checked == true){
    text.style.display = "block";
  } else {
    text.style.display = "none";
  }
}
</script>
</body>
</html>