@extends('front-section.app')
@section('main-content')
@php

use Illuminate\Support\Facades\URL;
@endphp
<style>
    .web-home-banner {
        margin-top:90px;
    }
    .alertmsg{
        /* color: #a94442;
    background-color: green;
    border-color: #ebccd1; */
    width: 40%;
    margin-top: 20px;
    margin-bottom: 5px;
    margin-left: 1.5%;
    height: 35px;
    font-size: 16px;
    line-height: 26px;
    padding: 5px 12px;
    }
 
    .star-required {
        color: red;
        position: relative;
        right: -2px;
        font-size: 28px;
        top: 12px;
    }
    .form-control{
        display: block;
    width: 100%;
    padding: 8px 12px;
    font-size: 16px;
    font-weight: normal;
    line-height: 1.44;
    color: #555 !important;
    background-color: #fff;
    background-image: none;
    border: 1px solid #ccc;
    transition: border-color ease-in-out 0.15s;
    height: 30px !important;
    font-size: 13px;
    line-height: 20px;
    }
    .padd0{ padding-left: 0px;
    }

    iframe {
    width: 125% !important;
    height: 100% !important;
}

.web-contact-section {
    margin: 130px 0 0 0;
}

form#MemberInquiry {
    background: white !important;
    padding: 20px;
    border-radius: 8px;
    width: 900px;
    margin: 20px auto;
}
.web-home-banner{
        height: 100vh !important;
}

    @media (max-width: 991px) {

        .web-home-banner {
            margin-top: 52px !important;
        }
        form#MemberInquiry{
                width: auto;
        }
    
    }
    @media (max-width: 1309px) {
        .web-home-banner{

         height: auto !important;
        }
}
.login-head{
    color:    #278ddb;
}

    </style>
    </style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.1/css/select2.min.css">
<div class="web-home-banner">
    <div class="home-banner">
      
        <div class="container">
            <form method="post" class="MemberInquiry" id="MemberInquiry" action="" enctype="multipart/form-data">
                {{csrf_field()}} 					
                <h3 class="login-head">Member Inquiry</h3>
                <div class="row">
                    @if ( session()->has('success') )
                    <div class="col-md-12 alert alert-success alert-dismissable alertmsg">{{session()->get('success') }}</div>
                    @endif
                    @if ( session()->has('error') )
                    <div class="col-md-12 alert alert-danger alert-dismissable alertmsg">{{ session()->get('error') }}</div>
                    @endif
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group {{ $errors->has('company_name') ? ' has-error' : '' }}">
                            <label class="control-label">Member Name<span class="star-required">*</span></label>
                            <input class="form-control" type="text" name="member_name" id="member_name" placeholder="Member Name">
                                @if ($errors->has('member_name'))
                                <span class="help-block">
                                <strong>{{ $errors->first('member_name') }}</strong>
                                </span>
                                @endif
                        </div>
                    </div>
                    <!-- <div class="col-md-6">
                        <div class="form-group {{ $errors->has('agency_name') ? ' has-error' : '' }}">
                            <label class="control-label">Agency Name</label>
                            <input class="form-control" type="text" name="agency_name" id="agency_name" placeholder="Agency Name">
                            @if ($errors->has('agency_name'))
                                <span class="help-block">
                                <strong>{{ $errors->first('agency_name') }}</strong>
                                </span>
                                @endif
                        </div>
                    </div> -->
                    <!-- <div class="clearfix"></div> -->
                    <div class="col-md-6">
                        <div class="form-group {{ $errors->has('email') ? ' has-error' : '' }}">
                            <label class="control-label">Email<span class="star-required">*</span></label>
                            <input class="form-control" type="text" name="email" id="email" placeholder="Email">
                            @if ($errors->has('email'))
                                <span class="help-block">
                                <strong>{{ $errors->first('email') }}</strong>
                                </span>
                                @endif
                        </div>
                    </div>
                    <div class="clearfix"></div>
                    <div class="col-md-6">
                        <div class="form-group {{ $errors->has('telephone') ? ' has-error' : '' }}">
                            <label class="control-label">Telephone<span class="star-required">*</span></label>
                            <input class="form-control" type="text" name="telephone" id="telephone" placeholder="Telephone">
                            @if ($errors->has('telephone'))
                                <span class="help-block">
                                <strong>{{ $errors->first('telephone') }}</strong>
                                </span>
                                @endif
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group {{ $errors->has('website') ? ' has-error' : '' }}">
                            <label class="control-label">Website</label>
                            <input class="form-control" type="url" name="website" id="website" placeholder="Website">
                            @if ($errors->has('website'))
                                <span class="help-block">
                                <strong>{{ $errors->first('website') }}</strong>
                                </span>
                                @endif
                        </div>
                    </div>
                    <div class="clearfix"></div>
                    <div class="col-md-12">
                        <div class="form-group {{ $errors->has('inquiry') ? ' has-error' : '' }}">
                            <label class="control-label">Inquiry About</label>
                            <textarea class="form-control" name="inquiry" id="inquiry" placeholder="Inquiry About" style="height:100px !important"></textarea>
                            @if ($errors->has('inquiry'))
                            <span class="help-block">
                            <strong>{{ $errors->first('inquiry') }}</strong>
                            </span>
                            @endif
                        </div>
                    </div>
                    <div class="clearfix"></div>
                    <div class="col-md-7">
                        <div class="form-group">
                            <div class="row" style="margin-bottom: 10px;">
                                <div class="col-md-2"> 
                                    <label class="fsc-form-label">Code:<span class="star-required">*</span></label>
                                    
                                </div>
                                <div class="col-md-5 col-xs-6 col-sm-3">
                                    <input class="thecode" name="code" id="code" type="text" >
                                    <input type="hidden" id="getthecode" name="gethecode">
                                </div>
                                <div class="ccol-md-4 col-xs-5 col-sm-3" style="">
                                    <a class="btn btn-success form-control getcode" style="font-size: 14px;font-family: auto;font-weight: bold;color: #fff !important;height: 30px;line-height: 14px;width: 150px;background: #278ddb;border-color: #278ddb;">Get The Code</a>                              
                                  </div>
                            </div>
                            <b><span class="verifycode" style="color: red ;padding:15%; display: none; " > Please chek your email.</span></b>
                            <meta name="csrf-token" content="{{ csrf_token() }}">
                        </div>
                    </div>
                    <div class="clearfix"></div>
                    <div class="col-md-6">
                        <div class="form-group"><div class="g-recaptcha" data-sitekey="6Le-wvkSAAAAAPBMRTvw0Q4Muexq9bi0DJwx_mJ-"></div></div><span id="showCaptchaError" style="color:red;display:none;">Please check the checkbox.</span><br>
                    </div>
                    <!-- <div class="col-md-6">
                        <div class="form-group"><div class="g-recaptcha" data-sitekey="6Le-wvkSAAAAAPBMRTvw0Q4Muexq9bi0DJwx_mJ-"></div></div><span id="showCaptchaError" style="color:red;display:none;">Please check the checkbox.</span><br>
                    </div> -->
                    <div class="clearfix"></div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <button type="submit" style="margin: auto;background: #278ddb;" name="submit" class="btn btn-primary btn-block contact-btn">{{ __('Submit') }}<i class="fa fa-sign-in fa-lg" style="margin-left:10px;"></i></button>
                        </div> 
                    </div>
                </div>
            </form>
	    </div>
    </div>
</div>
<script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCB0jTpR9kuRRdOc2iU45FwDc3D6S86jFU&callback=initMap"></script>
<script src='https://www.google.com/recaptcha/api.js'></script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.js"></script>     
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.2/dist/additional-methods.js"></script>
<script type="text/javascript">

$(document).on('click', '.getcode', function (e) {
    e.preventDefault();

    var email = $('#email').val().trim();
    var member_name = $('#member_name').val().trim();

    if (email === '') {
        alert('Please enter email first!');
        return;
    }

    $.ajax({
        url: "{{ URL::to('Membercode') }}",
        type: "GET",
        dataType: "json",
        data: {
            email: email,
            member_name: member_name
        },

        success: function (data) {
            if (data.success) {
                $('.verifycode').show();
                alert(data.message);
            } else {
                alert(data.message || 'Unable to send verification code.');
            }
        },

        error: function (xhr) {
            var message = 'Unable to send verification code. Please try again.';

            if (xhr.responseJSON && xhr.responseJSON.message) {
                message = xhr.responseJSON.message;
            }

            alert(message);
        }
    });
});

$(document).ready(function() {

    $('#MemberInquiry').on('submit', function(e) {
    if(grecaptcha.getResponse() == "") {
        e.preventDefault();
        $('#showCaptchaError').show();
    } else {
        $('#showCaptchaError').hide();
    }
    });

    $('#code').on('keyup',function() {
        $('.verifycode').hide();
    });
    $('#MemberInquiry').validate({
        rules: {
            member_name: {
                required: true,
            },
            email: {
                required: true,
                email: true,
            },
            telephone:{
                required : true,
            },
            code: {
                required: true,
                equalTo: "#getthecode"
            }
        },
        messages: {
            member_name:{
                required : "This field is required.",
            },
            email:{
                required : "This field is required.",
                email : "Please enter valid email.",
            },
            telephone:{
                required : "This field is required.",
            },
            code:{
                required : "This field is required.",
                equalTo : "Code is not valid."
            }
        },
        errorPlacement: function (error, element) {
            if(element.hasClass('select2') && element.next('.select2-container').length) {
               error.insertAfter(element.next('.select2-container'));
            } else if (element.parent('.input-group').length) {
               error.insertAfter(element.parent());
            }
            else if (element.prop('type') === 'radio' && element.parent('.radio-inline').length) {
               error.insertAfter(element.parent().parent());
            }
            else if (element.prop('type') === 'checkbox' || element.prop('type') === 'radio') {
               error.appendTo(element.parent().parent());
            }
            else {
               error.insertAfter(element);
            }
            $(element).parent().parent().find('.Req_S').show();
         }
    });
});

document.addEventListener('DOMContentLoaded', function () {
    const telephoneInput = document.getElementById('telephone');

    telephoneInput.addEventListener('input', function (e) {
        // ફક્ત નંબરો જ ફિલ્ટર કરવા માટે
        let x = e.target.value.replace(/\D/g, '').match(/(\d{0,3})(\d{0,3})(\d{0,4})/);
        
        // (XXX) XXX-XXXX ફોર્મેટ બનાવવું
        e.target.value = !x[2] 
            ? x[1] 
            : '(' + x[1] + ') ' + x[2] + (x[3] ? '-' + x[3] : '');
    });
});
</script>
@endsection