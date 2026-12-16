@extends('broker-agent.layouts.app')

@section('main-content')

@php
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\DB;
@endphp

<style type="text/css">
/* ════════════════════════════════════════════════════════════════
   1. GLOBAL RESET & FLEXBOX LAYOUT (Footer ને તળિયે જ રાખવા માટે)
   ════════════════════════════════════════════════════════════════ */
html, body {
    /* height: 100% !important; */
    margin: 0 !important;
    padding: 0 !important;
}

body {
    background: url('{{ s3_public_url('images/bgimg.png') }}');
    background-repeat: no-repeat;
    background-size: cover;
    background-position: center;
    min-height: 100vh !important;
    display: flex !important;
    flex-direction: column !important;
    overflow-x: hidden;
}

#wrapper {
    display: flex !important;
    flex-direction: column !important;
    min-height: 100vh !important;
    width: 100% !important;
}

.help-block strong { 
    color: red; 
    text-align: left !important; 
    float: left; 
    width: 100%; 
    margin: 5px 0 10px; 
}

/* ════════════════════════════════════════════════════════════════
   2. CENTER FORM CONTAINER (સ્ક્રીનની વચ્ચે ફોર્મ ગોઠવવા)
   ════════════════════════════════════════════════════════════════ */
.vertical-align-wrap {	
    flex: 1 0 auto !important; /* આનાથી ફોર્મ બધી જગ્યા રોકે છે અને ફુટરને નીચે ધકેલે છે */
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    padding: 30px 15px !important;
    width: 100%;
}

.vertical-align-middle {
    width: 100%;
    max-width: 900px;
    margin: auto 0;
}

.auth-box {
    height: auto !important;
    min-height: auto;
    display: flex;
    flex-wrap: wrap;
    background: #fff;
    border-radius: 4px;
    width: 100%;
    overflow: hidden;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
}

.auth-box .left {
    flex: 1;
    min-width: 300px;
    padding: 20px;
}

.auth-box .right {
    flex: 1;
    min-width: 300px;
    position: relative;
    display: flex;
    flex-direction: column;
    height: auto;
}

.auth-box .right .login-img {
    height: 100%;
    width: 100%;
}

.auth-box .right .login-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.bottom {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 20px !important;
}

.helper-text a {
    font-size: 14px;
}

.auth-box .right:before {
    height: 0 !important;
}

.auth-box .right .heading {
    font-size: 20px !important;
}

.modal-dialog {
    width: 600px;
    margin: 180px auto 0px;
}

/* Mobile & Tablet Responsiveness */
@media (max-width: 767px) {
    .auth-box {
        flex-direction: column;
    }
    .auth-box .right {
        order: 2;
        width: 100%;
    }
    .auth-box .left {
        order: 1;
    }
    .bottom {
        justify-content: center;
        text-align: center;
    }
    .modal-dialog {
        width: fit-content;
    }
    div#termsconditionModal {
        padding: 20px;
    }
}

@media (max-width: 1023px) {
    .auth-box .form-auth-small .bottom {
        text-align: center;
    }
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
                padding: 0;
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

        button.btn.btn-primary.btn-lg.btn-block, .btn-primary {
    background: #278ddb !important;
    border-radius: 5px;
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

<div class="vertical-align-wrap" style="position: unset;">
    <div class="vertical-align-middle">
        <div class="auth-box">
            <div class="left">
                <div class="content">
                    <div class="header">
                        <div class="logo text-center">
                            <img src="https://domyinsurance.com/images/Header_logo.svg" alt="" style="max-width: 250px; height: auto;">
                        </div>
                    </div>

                    <form class="form-auth-small" method="post" action="{{ route('broker-agent.login') }}" id="loginuser" novalidate="novalidate">
                        {{csrf_field()}}

                        <div class="form-group">
                            <p class="login-title">Agent-Agency Login</p>
                        </div>
                        
                        <div class="form-group">
                            <label for="signin-email" class="control-label sr-only">Email</label>
                            <input type="email" class="form-control" name="email" id="email" value="{{ old('email') }}" placeholder="Email" autofocus="">
                            @if ($errors->has('email'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('email') }}</strong>
                                </span>
                            @endif
                        </div>
                        
                        <div class="form-group">
                            <label for="signin-id" class="control-label sr-only">Agent Id</label>
                            <input type="text" class="form-control" name="id" id="id" value="{{ old('id') }}" placeholder="Agent Id">
                            @if ($errors->has('id'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('id') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group">
                            <label for="signin-password" class="control-label sr-only">Password</label>
                            <input type="password" class="form-control" name="password" id="password" placeholder="Password">
                            @if ($errors->has('password'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('password') }}</strong>
                                </span>
                            @endif
                        </div>
                        
                        <div class="form-group clearfix pull-left" style="width: 100%;">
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

                        <div class="form-group clearfix" style="margin-top: 10px; margin-bottom: 0px;">
                            <label class="fancy-checkbox element-left">
                                <input type="checkbox">
                                <span>Remember me</span>
                            </label>
                        </div>

                        <div class="bottom">
                            <span class="helper-text"> <a href="#" style="text-decoration: underline;">Agent Registration</a></span>
                            <span class="helper-text"> 
                                <a href="{{ route('brokeragent.forgotpassword') }}" style="text-decoration: underline;">Forgot password?</a>
                            </span>
                        </div>

                        <center>
                            @if ( session()->has('success') )
                                <div class="alert alert-success alert-dismissable" style="display: inline-block;">{{ session()->get('success') }}</div>
                            @endif

                            @if ( session()->has('error') )<br><br>
                                <div class="alert alert-danger alert-dismissable" style="display: inline-block;">{{ session()->get('error') }}</div>
                            @endif
                            <div id="Register"></div>
                        </center>
                    </form>
                </div>
            </div>

            <div class="right">
                <?php $broker_screen = DB::table('broker_screen')->first(); ?>
                <div class="login-img">
                    <img src="{{ s3_public_url('brokerlogin/img/' . $broker_screen->photo) }}" alt="" />
                </div>
                <div class="content text content-right-text">
                    <h1 class="heading">Welcome to Do My Insurance Agent</h1>
                </div>
            </div>

            <div class="clearfix"></div>
        </div>
    </div>
</div>

<?php $termscondition = DB::table('terms_agreement_master')->where('title','Agent')->first(); ?>
<div class="modal fade" id="termsconditionModal" tabindex="-1" role="dialog" aria-labelledby="termsconditionModalLabel" aria-hidden="true" style="opacity:1;">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="termsconditionModalLabel">Terms & Conditions</h5>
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
@endsection()