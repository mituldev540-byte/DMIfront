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
.help-block{
text-align: left;}
.login-title { font-size:18px; color:#FFF; background:#29abe2; border-radius:4px; padding:6px 0; }
#Register{background:#008000;color:#fff;}

</style>

		<div class="vertical-align-wrap" >
			<div class="vertical-align-middle">
				<div class="auth-box ">
					<div class="left">
						<div class ="content">
							<div class="header">
								<div class="logo text-center"><img src="{{ s3_public_url('adminlogin/img/logo-login.png') }}" alt=""></div>
							</div>
							<form class="form-auth-small" method="post" action="{{ route('login12') }}" id="loginuser" novalidate="novalidate">
								<div class="form-group">
									<p class="login-title">Admin Login</p>
								
								</div>
						   		{{csrf_field()}}
								<div class="form-group">
									<label for="signin-email" class="control-label sr-only">Email</label>
									<input type="email" class="form-control" name="email" id="email" value"{{ old('email') }}" placeholder="Email" autofocus="">
									@if ($errors->has('email'))
		                                <span class="help-block">
		                                    <strong>{{ $errors->first('email') }}</strong>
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
								<div class="form-group clearfix">
									<label class="fancy-checkbox element-left">
										<input type="checkbox">
										<span>Remember me</span>
									</label>
								</div>
								<button type="submit" class="btn btn-primary btn-lg btn-block">LOGIN</button>
								<div class="bottom">
								</div>
									<div class="form-group">
									<span id=""></span>
								</div>

			<center><div id="Register"></div></center>

							</form>
						</div>
					</div>
					<div class="right">
						<div class="login-img">
							<img src="{{ s3_public_url('adminscreen/' . $admin->photo) }}" alt="" />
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
		

<script src="https://financialservicecenter.net/public/dashboard/js/jquery-2.1.4.min.js"></script>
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
                        message: 'Please Enter Your  cValid Email Address'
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
    } // end field
});// bootstrapValidator


</script>

@endsection()