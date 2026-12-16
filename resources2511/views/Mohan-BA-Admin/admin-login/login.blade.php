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
.help-block{
text-align: left;}
.login-title { font-size:18px; color:#FFF; background:#29abe2; border-radius:4px; padding:6px 0; }
#Register{background:#008000;color:#fff;}
</style>

		<div class="vertical-align-wrap">
			<div class="vertical-align-middle">
				<div class="auth-box ">
					<div class="left">
						<div class="content">
							<div class="header">
								<div class="logo text-center"><img src="{{URL::asset('public/adminlogin/img/logo-login.png')}}" alt=""></div>
							</div>
							<form class="form-auth-small" method="post" action="{{ route('login') }}" id="loginuser" novalidate="novalidate">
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
									<span class="helper-text"> <i class="fa fa-lock"></i> <a href="{{ route('password.request') }}">Forgot password?</a></span>
								</div>
									<div class="form-group">
								
									<span id="Register"></span>
								</div>

			<center><div id="Register"></div></center>

							</form>
						</div>
					</div>
					<div class="right">
						<div class="login-img">
							<img src="{{URL::asset('public/adminlogin/img/login-bg.jpg')}}" alt="" />
						</div>
						<div class="content text content-right-text">
							<h1 class="heading">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas efficitur tellus vitae dolor suscipit maximus.</h1>
							<p>by Vimbo</p>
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
    submitHandler: function(validator, form, submitButton) {
         $(".dvloader").show();
        $.ajax({
          type: "post",
          url: "{{ route('login') }}",
          data: $('#loginuser').serialize(),
          success: function(msg){
              $(".dvloader").hide();
              if(msg=='save1')
              {
                  $('#Register').html('<span class="alert alert-danger" >Your Username And Password Invalid !!!</span>');
             }
          else
          {
             $('#Register').html('<span class="alert alert-success" style="background:#008000;color:#fff;display: inline-block;">You are successfully login...</span>');
			location.href="/Ganesh/dashboard";
          }
          },
          error: function(){
             $('#Register').html('<span class="alert alert-danger"  style="display: inline-block;">Your Username And Password Invalid...</span>');
          }
        });//close ajax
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
    } // end field
});// bootstrapValidator


</script>

@endsection()