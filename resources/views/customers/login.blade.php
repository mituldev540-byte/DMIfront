<!doctype html>

@php
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\DB;
@endphp

<html lang="en">

  <head>

    <meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="csrf-token" content="{{ csrf_token() }}" />
	<title>Member | Do My Insurance</title>
	<link rel="icon" href="favicon.ico" type="image/x-icon" />
 <link rel="stylesheet" href="{{URL::asset('public/admincss/css/bootstrap.min.css')}}">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{URL::asset('public/admincss/css/font-awesome.min.css')}}">
  <!-- Ionicons -->
  <link rel="stylesheet" href="{{URL::asset('public/admincss/css/ionicons.min.css')}}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{URL::asset('public/admincss/css/AdminLTE.min.css')}}">

  </head>

  <style>
    /* ══════════════════════════════
       GLOBAL & LAYOUT FIXES
    ══════════════════════════════ */
    html, body {
      height: 100%;
      margin: 0;
      padding: 0;
      font-family: sans-serif;
    }
    
    body {
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      background: url({{s3_public_url('images/login-form-bg.jpg')}}) no-repeat center center fixed;
      -webkit-background-size: cover;
      -moz-background-size: cover;
      -o-background-size: cover;
      background-size: cover;
    }

    /* ══════════════════════════════
       HEADER
    ══════════════════════════════ */
    .site-header {
      width: 100%;
      background: #fff;
      padding: 0 40px;
      height: 60px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-shrink: 0;
      z-index: 100;
      box-shadow: 0 2px 16px rgba(11,31,58,.25);
    }

    .header-logo {
      display: flex;
      align-items: center;
      gap: 12px;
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
  padding: 8px 20px 24px; 
}

    /* ══════════════════════════════
       MAIN CONTENT & AUTH BOX
    ══════════════════════════════ */
    .vertical-align-wrap {
      width: 100%;
      flex: 1 0 auto;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 30px 15px;
    }

    .vertical-align-middle {
      width: 100%;
      display: flex;
      justify-content: center;
    }

    .auth-box {
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
      border-radius: 8px;
      width: 100%;
      max-width: 960px;
      min-height: 500px;
      background-color: #fff;
      display: flex;
      overflow: hidden;
      margin: auto;
    }

    .auth-box .left {
      width: 55%;
      position: relative;
      background: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .login-img {
      width: 100%;
      height: 100%;
    }

    .login-img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    .auth-box .right {
      width: 45%;
      padding: 30px 25px;
      background-color: #f5efe6;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .auth-box .content {
      width: 100%;
    }

    .auth-box .header {
      margin-bottom: 20px;
      text-align: center;
    }

    .auth-box .header img {
      max-width: 100%;
      height: auto;
    }

    /* Field styling */
    .field-label {
      display: block;
      font-size: 11px;
      font-weight: 600;
      letter-spacing: .09em;
      text-transform: uppercase;
      color: #605c5d;
      margin-bottom: 6px;
      text-align: left;
    }

    .auth-box .right .input-group {
      border: 1px solid #ccc;
      border-radius: 8px;
      overflow: hidden;
      background: #fff;
      display: flex;
      align-items: center;
      width: 100%;
    }

    .auth-box .right .input-group-addon {
      border: 0 !important;
      background: #fff;
      padding: 0 12px;
      display: flex;
      align-items: center;
      margin-right: 12px;
    }

    .auth-box .right .new-input {
      border: 0 !important;
      padding-left: 5px;
      background: #fff;
      height: 40px;
      box-shadow: none !important;
    }

    .auth-box .right .input-group:focus-within {
      border-color: #075387;
      box-shadow: 0 0 0 3px rgba(7, 83, 135, 0.1);
    }

    .auth-box .form-auth-small .btn, .btn-primary {
      margin-top: 15px;
      border-radius: 20px;
      background: #278ddb;
      border: none;
      padding: 10px;
      font-weight: bold;
      border-radius: 5px;
    }

    .auth-box .form-auth-small .element-left {
      float: left;
      color: #605c5d;
    }

    .auth-box .form-auth-small .element-left input[type=checkbox] {
      height: 16px;
      width: 16px;
      float: left;
      margin-right: 8px;
      margin-top: 4px;
    }

    .auth-box .form-auth-small .element-left span {
      line-height: 22px;
      font-size: 13px;
    }

    .auth-box .form-auth-small .element-right a {
      color: red;
      text-decoration: underline;
      font-size: 13px;
    }

    /* Links Alignment Container */
    .links-container {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 10px;
      margin-top: 10px;
    }

    /* ══════════════════════════════
       RESPONSIVE BREAKPOINTS
    ══════════════════════════════ */
    @media (max-width: 991px) {
      .auth-box {
        max-width: 720px;
      }
      .auth-box .left {
        width: 50%;
      }
      .auth-box .right {
        width: 50%;
      }
    }

    @media (max-width: 767px) {
      .site-header {
        padding: 0 15px;
      }
      .header-divider, .btn-help {
        display: none;
      }
      .auth-box {
        flex-direction: column;
        max-width: 450px;
        min-height: auto;
      }
      .auth-box .left {
        width: 100%;
        max-height: 200px;
      }
      .login-img img {
        height: 200px;
      }
      .auth-box .right {
        width: 100%;
        padding: 25px 20px;
      }
    }

    @media (max-width: 480px) {
      .auth-box .left {
        display: none; /* Mobile screen ma image hidden for clean view */
      }
      .service-label .s-title {
        font-size: 9px;
      }
      .service-label .s-number {
        font-size: 13px;
      }
    }
    div#termsconditionModal .modal-dialog {
        margin: 200px auto 0px !important;
    }
  </style>

  <body>

  <header class="site-header">
    <!-- Logo (left) -->
    <a class="header-logo" href="https://domyinsurance.com/live">
      <div class="header-logo-icon" >
        <img src="https://domyinsurance.com/images/Header_logo.svg" style="max-width: 142px !important;" alt="">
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
		    <?php $customer_screen=DB::table('customer_screen')->first(); ?>
    	    <div class="left">
				<div class="login-img">
					<img src="{{ s3_public_url('images/login_leftside_img.png') }}" alt="" />
				</div>
			</div>
			<div class="right">
				<div class="content">
					<div class="header">
						<div class="logo text-center">
						   <img src="https://domyinsurance.com/images/Header_logo.svg" style="max-width: 250px !important;" alt="">
					    </div>
					</div>
					@if ( session()->has('success') )
                        <div class="alert alert-danger alert-dismissable">{{session()->get('success') }}</div>
                    @endif

					@if ( session()->has('error') )<br><br>
						<div class="alert alert-danger alert-dismissable" style="display: inline-block;">{{ session()->get('error') }}</div>
					@endif

					<form class="form-auth-small" method="post" action="{{ route('customersnew.login') }}" id="loginuser" novalidate="novalidate">
						@csrf

						<!-- Email -->
						<div class="form-group">
						    <label class="field-label" for="email">Email</label>
						    <div class="input-group">
						        <div class="input-group-addon">
						            <span class="glyphicon glyphicon-envelope" style="color:#075387;"></span>
						        </div>
						        <input type="email" class="form-control new-input" name="email" id="email" value="{{ old('email') }}" placeholder="you@example.com" autofocus="">
						    </div>
						    @if ($errors->has('email'))
						        <span class="help-block"><strong>{{ $errors->first('email') }}</strong></span>
						    @endif
						</div>

						<!-- Member ID -->
						<div class="form-group">
						    <label class="field-label" for="mid">Member ID</label>
						    <div class="input-group">
						        <div class="input-group-addon">
						            <span class="glyphicon glyphicon-user" style="color:#075387;"></span>
						        </div>
						        <input type="text" class="form-control new-input" name="mid" id="mid" placeholder="Member Id">
						    </div>
						    @if ($errors->has('memberid'))
						        <span class="help-block"><strong>{{ $errors->first('memberid') }}</strong></span>
						    @endif
						</div>

						<!-- Password -->
						<div class="form-group">
						    <label class="field-label" for="password">Password</label>
						    <div class="input-group">
						        <div class="input-group-addon">
						            <span class="glyphicon glyphicon-lock" style="color:#075387;"></span>
						        </div>
						        <input type="password" class="form-control new-input" name="password" id="password" placeholder="Enter your password">
						    </div>
						    @if ($errors->has('password'))
						        <span class="help-block"><strong>{{ $errors->first('password') }}</strong></span>
						    @endif
						</div>

						<div class="form-group clearfix">
							<label class="fancy-checkbox element-left">
								<input type="checkbox" name="termcondition" id="termcondition">
								<span>I Agree to the Terms & Conditions</span>
								@if ($errors->has('termcondition'))
									<span class="help-block" style="color:red;">
										<strong>{{ $errors->first('termcondition') }}</strong>
									</span>
								@endif
							</label>
						</div>

						<button type="submit" class="btn btn-primary btn-lg btn-block">LOGIN</button>

						<div class="links-container">
							<div class="rememberme">
								<label class="fancy-checkbox element-left" style="margin: 0;">
									<input type="checkbox">
									<span>Remember me</span>
								</label>
							</div>

							<div style="display: flex; gap: 10px; flex-wrap: wrap;">
								<span class="helper-text element-right"> 
									<a href="{{ url('/customers/customerregister') }}">Member Registration</a> 
								</span>
								<span class="helper-text element-right"> 
									<a href="{{ route('customers.forgotpassword')}}">Forgot Password ?</a> 
								</span>
							</div>
						</div>

					</form>
				</div>
			</div>
		</div>
	</div>
</div>

<?php $termscondition =  DB::table('terms_agreement_master')->where('title','Member')->first(); ?>
<div class="modal fade" id="termsconditionModal" tabindex="-1" role="dialog" aria-labelledby="termsconditionModalLabel" aria-hidden="true" style="opacity:1;">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="termsconditionModalLabel" >Terms & Conditions</h5>
      </div>
      <div class="modal-body">
        <p>{{$termscondition->description ?? ''}}</p>
      </div>
     <div class="modal-footer">
		<button type="button" class="btn btn-primary" onclick="acceptTerms()">Accept</button>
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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    $(document).ready(function () {
        $('#termcondition').on('change', function () {
            if (this.checked) {
                $('#termsconditionModal').modal('show');
            }
        });
    });

	function acceptTerms() {
        $('#termcondition').prop('checked', true);
        $('#termsconditionModal').modal('hide');
    }
</script>

  </body>
</html>