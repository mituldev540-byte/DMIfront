@extends('Mohan-BA-Admin.admin-login.layouts.app')

@section('main-content')

<style type="text/css">
.help-block strong {
    color: red;
    text-align: left !important;
    float: left;
    width: 100%;
    margin: 5px 0 10px;
}

.Enterbtn {
    margin-top: 24.5%;
    position: absolute;
    cursor: pointer;
    margin-left: 24.3%;
    height: 36% !important;
    width: 26% !important;
}

.help-block {
    text-align: left;
}

.login-title { 
    font-size: 18px; 
    color: #FFF; 
    background: #29abe2; 
    border-radius: 4px; 
    padding: 6px 0; 
}

#Register {
    background: #008000;
    color: #fff;
}

.pass-icon {
    position: relative;
    display: inline-block;
    width: 100%;
}

.pass-icon > i {
    position: absolute;
    top: 50%;
    right: 12px;
    transform: translateY(-50%);
    cursor: pointer;
}

.pass-icon > input {
    margin-bottom: 0px;
}

/* Base Responsive Styling */
.vertical-align-wrap {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 15px;
    background: url(https://dmiproject.s3.amazonaws.com/public_main/images/bgimgone.png) no-repeat center center / cover !important;
}

.vertical-align-middle {
    width: 100%;
    display: flex;
    justify-content: center;
}

.auth-box {
    display: flex;
    flex-wrap: wrap;
    width: 100%;
    max-width: fit-content;
    background: #ffffff;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.15);
}

.auth-box .left {
    width: 50%;
    padding: 30px 20px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.auth-box .right {
    width: 50%;
    position: relative;
    background-color: #f8f9fa;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
}

.auth-box .right .login-img {
    position: relative;
    width: 100%;
    height: 100%;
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
    background: rgba(0, 0, 0, 0.4);
    color: #ffffff;
    padding: 10px 15px;
    text-align: center;
}

.auth-box .right .content-right-text h1 {
    font-size: 16px;
    margin: 0;
    color: #ffffff;
}

/* Hide right side on screens 991px or below */
@media screen and (max-width: 991px) {
    .auth-box .right {
        display: none !important;
    }
    .auth-box .left {
        width: 100% !important;
        max-width: 500px;
        margin: 0 auto;
    }
}

@media screen and (max-width: 480px) {
    .auth-box .left {
        padding: 20px 15px;
    }
}

.auth-box .right:before {
    height: 0px !important;
}
</style>

<div class="vertical-align-wrap">
    <div class="vertical-align-middle">
        <div class="auth-box">
            <div class="left">
                <div class="content">
                    <div class="header">
                        <div class="logo text-center">
                            <img src="{{ s3_public_url('adminlogin/img/logo-login.png') }}" alt="" style="max-width: 100%; height: auto;">
                        </div>
                    </div>
                    <form class="form-auth-small" method="post" action="{{ route('login12') }}" id="loginuser" novalidate="novalidate">
                        <div class="form-group">
                            <p class="login-title text-center">Admin Login</p>
                        </div>
                        {{csrf_field()}}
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
                            <label for="signin-password" class="control-label sr-only">Password</label>
                            <div class="pass-icon">
                                <input type="password" class="form-control" name="password" id="passwordField" placeholder="Password">
                                <i class="fa fa-fw field-icon toggle-password fa-eye-slash" id="togglePassword"></i>
                            </div>
                            @if ($errors->has('password'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('password') }}</strong>
                                </span>
                            @endif
                        </div>
                        <div class="form-group clearfix">
                            <label class="fancy-checkbox element-left">
                                <input type="checkbox">
                                <span>Remember me</span>
                            </label>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg btn-block">LOGIN</button>
                        <div class="bottom"></div>
                        <div class="form-group">
                            <span id=""></span>
                        </div>
                        <center><div id="Register"></div></center>
                    </form>
                </div>
            </div>
            <div class="right">
                <div class="login-img">
                    <img src="{{ s3_private_url('adminscreen/' . $admin->photo) }}" alt="" />
                    <a href="{{ route('admin.forgotpassword') }}" style="color:red;position: absolute;left: 221px;top: 138px;width: 80px;height: 75px;">&nbsp;&nbsp;&nbsp;&nbsp;</a>
                </div>
                <div class="content text content-right-text">
                    <h1 class="heading">{!! $admin->details !!}</h1>
                </div>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-2.1.4.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-validator/0.4.5/js/bootstrapvalidator.min.js"></script>

<script>
    $.ajaxSetup({headers:{'X-CSRF-Token': $('input[name="_token"]').val()}});

    $('#loginuser').bootstrapValidator({
        message: 'This value is not valid',
        live: 'disabled',
        feedbackIcons: {
            valid: 'glyphicon glyphicon-ok',
            invalid: 'glyphicon glyphicon-remove',
            validating: 'glyphicon glyphicon-refresh'
        },
        fields: {
            email: {              
                validators: {
                    notEmpty: {
                        message: 'Please Enter Your Email !!!'
                    },
                    emailAddress: {
                        message: 'Please Enter Your Valid Email Address'
                    }					
                }
            },
            password: {
                validators: {
                    notEmpty: {
                        message: 'Please Enter Your Password !!!'
                    }
                }
            },
        }
    });
</script>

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