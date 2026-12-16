<!doctype html>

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

  <body>

      





<div class="vertical-align-wrap">

			<div class="vertical-align-middle">

				<div class="auth-box ">

				    

				    <div class="left">

				        <div class="login-img">

							<img src="{{URL::asset('public/adminlogin/img/login-bg.jpg')}}" alt="">

						</div>

						

						<div class="content text content-right-text">

							<h1 class="heading">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas efficitur tellus vitae dolor suscipit maximus.</h1>

							<p>by Vimbo</p>

						</div>

						

					</div>

				    

					<div class="right">

						<div class="content">

							<div class="header">

								<div class="logo text-center"><img src="https://domyinsurance.com/demo/public/agentlogin/img/logo-login.png" alt=""></div>

							</div>

							@if ( session()->has('success') )

                                    <div class="alert alert-danger alert-dismissable">{{session()->get('success') }}</div>

                                @endif

								@if ( session()->has('error') )<br><br>

									<div class="alert alert-danger alert-dismissable" style="display: inline-block;">{{ session()->get('error') }}</div>

								@endif

							<form class="form-auth-small" method="post" action="{{route('customers.login')}}" id="loginuser" novalidate="novalidate">

							<!--<form class="form-auth-small" method="post" action="https://domyinsurance.com/customer/login" id="loginuser" novalidate="novalidate">-->

								{{csrf_field()}}

								

								

								

								<div class="form-group">

									<p class="login-title">Member Login</p>

								</div>

								

								<div class="form-group">

    					            <a href="https://domyinsurance.com/" class="btn">Back</a>

    					            

    			        		</div>



								<div class="form-group">

									<div class="input-group">

									<div class="input-group-addon">

	                                    <span class="glyphicon glyphicon-envelope"></span> 

                                    </div>

									

										<input type="email" class="form-control new-input" name="email" id="email" value"{{ old('email') }}" placeholder="Email" autofocus="">

									@if ($errors->has('email'))

		                                <span class="help-block">

		                                    <strong>{{ $errors->first('email') }}</strong>

		                                </span>

		                            @endif

																	</div>

</div>



								<div class="form-group">

									<div class="input-group">

									<div class="input-group-addon">

	<span class="glyphicon glyphicon-lock"></span> 

   </div>

   <input type="password" class="form-control  new-input" name="password" id="password" placeholder="Password">

									@if ($errors->has('password'))

		                                <span class="help-block">

		                                    <strong>{{ $errors->first('password') }}</strong>

		                                </span>

		                            @endif

									

																		<div style="font-size:14px; color:#cc0000; margin-top:10px"></div>

																		</div>

								</div>



							



								



								<button type="submit" class="btn btn-primary btn-lg btn-block">LOGIN </button>

								

								<div class="form-group clearfix pull-left">

									<label class="fancy-checkbox element-left">

										<input type="checkbox">

										<span>Remember me</span>

									</label>

								</div>

								

								

								<div class="pull-right">

									<span class="helper-text element-right"> 

										<a href="https://domyinsurance.com/password/reset"> Forgot Password ?</a> </span>

								</div>

<div class="pull-right">

									<span class="helper-text element-right"> 

										<a href="https://domyinsurance.com/customers/customerregister"> Customer Registration</a> </span>

								</div>



							</form>



													</div>

					</div>

					

					<div class="clearfix"></div>

				</div>

			</div>

		</div>



<style>

    

    .vertical-align-wrap { position:absolute; width:100%; height:100%; display:table; }

.vertical-align-middle { display:table-cell; vertical-align:middle; background:url({{URL::asset('public/images/login-form-bg.jpg')}}) center/cover; }



/*****AUTHENTICATION_FORMS_PAGE*****/

.auth-box { -moz-box-shadow: 1px 2px 10px 0 rgba(0, 0, 0, 0.1); -webkit-box-shadow: 1px 2px 10px 0 rgba(0, 0, 0, 0.1);

box-shadow: 1px 2px 10px 0 rgba(0, 0, 0, 0.1); -webkit-border-radius: 5px; -moz-border-radius: 5px; border-radius: 5px;

width: 70%; height: 450px; margin: 0 auto; background-color: #fff; }

.auth-box:before { display: inline-block; vertical-align: middle; *vertical-align: auto; *zoom: 1; *display: inline; content: ' '; vertical-align: middle; height: 100%; }

.auth-box .content { display: inline-block; vertical-align: middle; *vertical-align: auto; *zoom: 1; *display: inline; width: 96%; vertical-align: middle; padding:0; }

.content-right-text { background:rgba(99, 156, 185, 0.92); }

.auth-box .right { float:left; width:42%; height:100%; padding:0 30px; text-align:center; border:1px solid #075387; border-left:0;  }

.auth-box .right:before { display: inline-block; vertical-align: middle; *vertical-align: auto; *zoom: 1; *display: inline; content: ' '; vertical-align: middle; height: 100%; }

.auth-box .right form .form-group p.login-title{ margin: 0 0 10px; text-align: left;font-size: 18px;color: #075387;   font-weight: bold; }

.auth-box .right .new-input{ border:0; border-bottom:1px solid #605c5d; padding-left: 0; }

.auth-box .right .input-group .input-group-addon{ border:0; border-bottom:1px solid #605c5d;padding-left: 0; }





.auth-box .left { float:left; width:58%; height:100%; position:relative; border:1px solid #075387; }

.login-img { width:100%; float:left; }

.login-img img { width:100%; height:448px; }

.auth-box .left:before { display: inline-block; vertical-align: middle; *vertical-align: auto; *zoom: 1; *display: inline;

content: ' '; vertical-align: middle; height: 100%; }

.auth-box .left .text { position:absolute; width:100%; padding:14px 30px; color:#fff; bottom:0; left:0; min-height:auto; }

.auth-box .left .heading { margin-top:0; margin-bottom:5px; font-size:21px; font-weight:normal; line-height:28px; }

.auth-box .left p { margin: 0; font-size:16px; font-weight:normal; }

.auth-box .left .overlay { position: absolute; top: 0; display: block; width: 100%; height: 100%; background: rgba(99, 156, 185, 0.92); }

.auth-box .header { margin-bottom: 30px; }

.auth-box .lead { margin-top: 5px; font-size: 18px; text-align: center; }

.auth-box .form-auth-small .btn { margin-top: 20px; border-radius:20px; background:#075387; margin-bottom:15px; }

.auth-box .form-auth-small .element-left { float: left; color:#605c5d; }

.auth-box .form-auth-small .element-left input[type=checkbox]{ height:18px; width:18px; float: left; margin-right: 10px;}

.auth-box .form-auth-small .element-left span{ line-height:25px; }

.auth-box .form-auth-small .element-right a{ float: right; color:red; text-decoration:underline; }

.auth-box .form-auth-small .bottom { margin-top: 20px; text-align: center; }

.auth-box.lockscreen { width: 50%; padding: 40px 60px; }

.auth-box.lockscreen .logo { margin-bottom: 30px; }

.auth-box.lockscreen .user { margin-bottom: 30px; }

.auth-box.lockscreen .user .name { font-size: 18px; margin-top: 10px; }

    

</style>



    </body>

    </html>