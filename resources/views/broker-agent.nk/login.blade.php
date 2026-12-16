@extends('broker-agent.layouts.app')

@section('main-content')



<style type="text/css">

.help-block strong { color:red; text-align:left !important; float:left; width:100%; margin:5px 0 10px; }

</style>



<div class="vertical-align-wrap">

	<div class="vertical-align-middle">

		<div class="auth-box ">

			<div class="left">

				<div class="content">

					<div class="header">

						<div class="logo text-center"><img src="{{URL::asset('public/agentlogin/img/logo-login.png')}}" alt=""></div>

					</div>

					<form class="form-auth-small" method="post" action="{{ route('broker-agent.login') }}" id="loginuser" novalidate="novalidate">

					{{csrf_field()}}

						<div class="form-group">

							<p class="login-title">Broker-Agent Login</p>

						</div>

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

							<span class="helper-text"> <i class="fa fa-lock"></i> <a href="{{ route('brokeragent.password.request') }}">Forgot password?</a></span>

						</div>

						<center>@if ( session()->has('success') )

						<div class="alert alert-success alert-dismissable" style="display: inline-block;">{{ session()->get('success') }}</div>

						@endif

						@if ( session()->has('error') )<br><br>

						<div class="alert alert-danger alert-dismissable" style="display: inline-block;">{{ session()->get('error') }}</div>

						@endif<div id="Register"></div></center>

					</form>

				</div>

			</div>

			<div class="right">

				<div class="login-img">

					<img src="{{URL::asset('adminlogin/img/login-bg.jpg')}}" alt="" />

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

@endsection()