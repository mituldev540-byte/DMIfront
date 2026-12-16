@extends('employee.layouts.app')

@section('main-content')
@php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
@endphp
<style type="text/css">

.help-block {text-align: left;}
.help-block strong {color: red;text-align: left !important;width: 100%;margin: 5px 0 10px;}

/* ===== RESPONSIVE & SCROLL FIX CSS STYLES ===== */

html, body {
    height: 100%;
    margin: 0;
    padding: 0;
}

body {
    background: url('{{ s3_public_url('images/bgimgone.png') }}');
    background-repeat: no-repeat;
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    /* min-height: 100vh; */
}

#wrapper {
    width: 100%;
    /* min-height: 100vh; */
    /* display: flex;
    align-items: center;
    justify-content: center; */
    /* padding: 30px 15px; */
    box-sizing: border-box;
}

.vertical-align-wrap {
    width: 100%;
    max-width: 1000px;
        margin: auto !important;
    position: unset;
}

.vertical-align-middle {
    width: 100%;
}

.auth-box {
    width: 100%;
    min-height: 480px;
    height: auto;
    display: flex;
    flex-wrap: wrap;
    background: #ffffff;
    box-shadow: 0 0 20px rgba(0,0,0,0.15);
    border-radius: 8px;
    overflow: hidden;
            margin-top: 20px;
        margin-bottom: 20px;
}

/* Left Section (Form) */
.auth-box .left {
    flex: 1 1 450px;
    max-width: 100%;
    padding: 30px 40px;
    box-sizing: border-box;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.auth-box .left .logo img {
    max-width: 250px;
    height: auto;
    width: 100%;
}

/* Right Section (Image & Banner) */
.auth-box .right {
    flex: 1 1 450px;
    max-width: 100%;
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    background-color: #f8f9fa;
    overflow: hidden;
    height: auto !important;
}

.auth-box .right:before {
    height: 0px;
}

.auth-box .right .login-img {
    width: 100%;
    height: 100%;
    min-height: 250px;
}

.auth-box .right .login-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.auth-box .right .content-right-text {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: rgba(99, 156, 185, 0.92);
    padding: 15px;
    color: #ffffff;
    text-align: center;
}

.auth-box .right .content-right-text .heading {
    font-size: 18px;
    margin: 0;
    color: #ffffff;
}

/* Password eye icon alignment */
.pass-box { position: relative; }
.pass-box > .input-group-append {
    position: absolute;
    top: 50%;
    right: 10px;
    transform: translateY(-50%);
    cursor: pointer;
    z-index: 10;
}
.pass-box > #passwordField { padding-right: 40px; }

.clearfix::after {
    content: "";
    clear: both;
    display: table;
}

/* Media Queries for Mobile Screens & Zoom Fixes */
@media (max-width: 768px) {

    .auth-box {
        flex-direction: column;
		        width: 95%;
    }
    .auth-box .left {
        padding: 20px;
        flex: 1 1 100%;
    }
    .auth-box .right {
        flex: 1 1 100%;
        min-height: 200px;
    }
    .auth-box .left .logo img {
        max-width: 200px;
    }
}

@media (max-width: 480px) {
    .auth-box .left {
        padding: 15px;
    }
    .auth-box .left .logo img {
        max-width: 170px;
    }
}

@media (max-width: 991px) {
	.auth-box .right {
    	display: none;
	}
	/* #wrapper {
        align-items: flex-start;
        padding: 20px 10px;
    } */
	.auth-box {
		width: 95%;
        margin-top: 20px;
        margin-bottom: 20px;
    }
    body{
        height: auto !important; 
    }
}

.auth-box .right {
    height: auto !important;
}
.auth-box .right:before {
    height: 0px;
}
.auth-box .content{
	width: 100%;
}


/* ════════════════════════════════════════════════════════════════
   3. HEADER STYLES
   ════════════════════════════════════════════════════════════════ */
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
    flex-shrink: 0 !important;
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
    font-size: 10px; 
    font-weight: 600;
    letter-spacing: .1em; 
    text-transform: uppercase;
    color: #3498db;
}

.service-label .s-number {
    font-size: 15px; 
    font-weight: 600;
    color: #075387;
    letter-spacing: .02em;
}

.service-icon {
    width: 36px; 
    height: 36px;
    background: rgba(63, 156, 199, 0.12);
    border: 1px solid rgba(63,156,199,0.25);
    border-radius: 50%;
    display: flex; 
    align-items: center; 
    justify-content: center;
    flex-shrink: 0;
}

.service-icon svg {
    width: 16px; 
    height: 16px;
    stroke: #3498db; 
    fill: none;
    stroke-width: 1.8; 
    stroke-linecap: round; 
    stroke-linejoin: round;
}

.header-divider {
    width: 1px; 
    height: 28px;
    background: rgba(0,0,0,.1);
    margin: 0 4px;
}

        .footer { 
            position: relative; 
            margin-top: auto; 
            color: #c8e4ff; 
            text-align: center; 
            font-size: 13px; 
            padding: 0px !important;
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

        .btn-primary{
                background: #278ddb !important;
                border-color: #278ddb;
        }
        .btn-primary:hover, .btn-primary:focus{
                background: #278ddb !important;
                border-color: #278ddb;
        }
</style>

<header class="site-header">
    <!-- Logo (left) -->
    <a class="header-logo" href="https://domyinsurance.com/live">
        <div class="header-logo-icon">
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


	<!-- WRAPPER -->

	<div id="wrapper">

		<div class="vertical-align-wrap">

			<div class="vertical-align-middle">

				<div class="auth-box ">

					<div class="left">

						<div class="content">

							<div class="header">

								<div class="logo text-center"><img src="https://domyinsurance.com/images/Header_logo.svg" style="max-width: 200px !important;" alt=""></div>

							</div>

							<form class="form-auth-small" method="post" action="{{ route('employee.login') }}" id="loginuser" novalidate="novalidate" >

								{{csrf_field()}}

								<div class="form-group">

									<p class="login-title">Employee / User Login</p>

								</div>



								<div class="form-group">

									<label class="control-label control-label sr-only">Email</label>

									<input class="form-control" type="text" name="email" id="email" value="{{ old('email') }}" placeholder="Email" autofocus="">

									@if ($errors->has('email'))

		                                <span class="help-block">

		                                    <strong>{{ $errors->first('email') }}</strong>

		                                </span>

		                            @endif

								</div>

                                <div class="form-group">

							        <label for="signin-id" class="control-label sr-only">Employee Id</label>

							        <input type="text" class="form-control" name="id" id="id" value="{{ old('id') }}" placeholder="Employee Id" autofocus="">

							        @if ($errors->has('id'))

							            <span class="help-block">

							                <strong>{{ $errors->first('id') }}</strong>

							            </span>

							        @endif

						        </div>

								<div class="form-group">

									<label class="control-label control-label sr-only">Password</label>

									<div class="pass-box">
										<input class="form-control" type="password" name="password" id="passwordField" placeholder="Password">
										<div class="input-group-append">
											<span class="input-group-text toggle-password" id="togglePassword">
												<i class="fa fa-fw field-icon fa-eye-slash"></i>
											</span>
										</div>
									</div>
									@if ($errors->has('password'))

		                                <span class="help-block">

		                                    <strong>{{ $errors->first('password') }}</strong>

		                                </span>

		                            @endif

									<div style="font-size:14px; color:#cc0000; margin-top:10px"></div>

								</div>



								<div class="form-group clearfix">

									<label class="fancy-checkbox element-left">

										<input type="checkbox">

										<span style="font-size: 16px;">Remember me</span>

									</label>

								</div>



								<button type="submit" class="btn btn-primary btn-lg btn-block">LOGIN </button>

								<div class="bottom">

									<span class="helper-text">
									    <i class="fa fa-lock"></i> 
									<a href="{{ route('employee.forgotpassword')}}" style="text-decoration: underline;"> Forgot Password ?</a> </span>

								</div>

								

			<center>@if ( session()->has('success') )

            <div class="alert alert-success alert-dismissable" style="display: inline-block;">{{ session()->get('success') }}</div>

            @endif

            @if ( session()->has('error') )<br><br>

            <div class="alert alert-danger alert-dismissable" style="display: inline-block;">{{ session()->get('error') }}</div>

            @endif<div id="Register"></div></center>



							</form>



							@if (session('status'))

		                        <div class="alert alert-success">

		                            {{ session('status') }}

		                        </div>

		                    @endif

						</div>

					</div>

					<div class="right">

						<div class="login-img">

							<img src="{{ s3_private_url('employeescreen/' . $employee->photo) }}" alt="" />

						</div>

						<div class="content text content-right-text">

							<h1 class="heading">Welcome to Do My Insurance Employee</h1>

						</div>

					</div>

					<div class="clearfix"></div>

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

	<script>
   document.getElementById("togglePassword").addEventListener("click", function() {
    var passwordField = document.getElementById("passwordField");
    if (passwordField.type === "password") {
        passwordField.type = "text";
    } else {
        passwordField.type = "password";
    }
});
</script>

@endsection()