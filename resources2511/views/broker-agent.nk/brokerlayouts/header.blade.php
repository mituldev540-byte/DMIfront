<?php
date_default_timezone_set('Asia/Calcutta'); 
?>
<!-- NAVBAR -->
<nav class="navbar navbar-default navbar-fixed-top">
	<div class="brand">
		<a href='{{url('/broker-agent/dashboard')}}'><img src="{{URL::asset('agentlogin/img/logo.png')}}" alt="" class="img-responsive logo"></a>
	</div>
	<div class="container-fluid">
		<div class="navbar-btn">
			<button type="button" class="btn-toggle-fullwidth"><i class="lnr lnr-menu"></i></button>
		</div>
		
		<div id="navbar-menu">
			<p class="penal-title">DMI-Broker-Agent</p>
			<ul class="nav navbar-nav navbar-right">
				<li>
					<a href="#" class="top_date_time">
					<span class="top_date"><i class="fa fa-calendar"></i> <span>{{ date('F-d-Y')}}</span></span>
					<span class="top_day"><i class="fa fa-calendar-o"></i></i> <span><?php echo date('l'); ?> </span></span>
					<span class="top_time"><i class="fa fa-clock-o"></i> <span><?php echo date('g:i A'); ?> </span></span>
					</a>
				</li>
				<li class="top_name dropdown">
					<a href="#" class="dropdown-toggle" data-toggle="dropdown"><i class="fa fa-user-circle-o"></i> <span> Vijay Mistry </span> <i class="icon-submenu lnr lnr-chevron-down"></i></a>
					<ul class="dropdown-menu">
						<li><a href="#"><i class="fa fa-user"></i> <span>My Profile</span></a></li>
						<li><a href="#"><i class="fa fa-commenting"></i> <span>Message</span></a></li>
						<li><a href="#"><i class="fa fa-cog"></i> <span>Settings</span></a></li>
						<li><a href="{{ route('broker-agent.logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();"><i class="fa fa-sign-out"></i><span>Logout</span></a></li>
						<form id="logout-form" action="{{ route('broker-agent.logout') }}" method="POST" style="display: none;"> {{ csrf_field() }}</form>
					</ul>
				</li>
			</ul>
		</div>
	</div>
</nav>
<!-- END NAVBAR -->

<div class="card-body">
	@if (session('status'))
	<div class="alert alert-success">
		{{ session('status') }}
	</div>
	@endif
</div>

