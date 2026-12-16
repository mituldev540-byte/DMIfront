@extends('employee.layouts.app')
@section('main-content')
<style type="text/css">
.help-block strong {
    color: red;
    text-align: left !important;
    float: left;
    width: 100%;
    margin: 5px 0 10px;
}
</style>
	<!-- WRAPPER -->
	<div id="wrapper">
		<div class="vertical-align-wrap">
			<div class="vertical-align-middle">
				<div class="auth-box ">
					<div class="left">
						<div class="content">
							<div class="header">
								<div class="logo text-center"><img src="{{s3_public_url('agentlogin/img/logo-login.png')}}" alt=""></div>
							</div>
							<form class="form-auth-small" method="post" action="{{ route('brokeragent.unlock') }}" id="unlockuser" novalidate="novalidate" >
								{{csrf_field()}}
								<div class="form-group">
									<p class="login-title">Agent / Agency Unlock Account</p>
								</div>

								<div class="form-group">
									<label class="control-label control-label sr-only">Email</label>
									<input class="form-control" type="text" name="email" id="email" value"{{ old('email') }}" placeholder="Email" autofocus="">
									@if ($errors->has('email'))
		                                <span class="help-block">
		                                    <strong>{{ $errors->first('email') }}</strong>
		                                </span>
		                            @endif
								</div>

								<div class="form-group">
									<label class="control-label control-label sr-only">Verification Code</label>
									<input class="form-control" type="text" name="vcode" id="vcode" placeholder="Verification Code">
									@if ($errors->has('vcode'))
		                                <span class="help-block">
		                                    <strong>{{ $errors->first('vcode') }}</strong>
		                                </span>
		                            @endif
									<div style="font-size:14px; color:#cc0000; margin-top:10px"></div>
								</div>

								<button type="submit" class="btn btn-primary btn-lg btn-block">Unlock</button>
								
								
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
						<div class="overlay"></div>
						<div class="content text">
							<h1 class="heading">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas efficitur tellus vitae dolor suscipit maximus.</h1>
							<p>by Vimbo</p>
						</div>
					</div>
					<div class="clearfix"></div>
				</div>
			</div>
		</div>
	</div>
	<!-- END WRAPPER -->

@endsection()