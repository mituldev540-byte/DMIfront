<?php
$ip = $_SERVER['REMOTE_ADDR'];
$geopluginURL='http://www.geoplugin.net/php.gp?ip='.$ip;
$addrDetailsArr = unserialize(file_get_contents($geopluginURL));
// print_r($addrDetailsArr);
$ccountry = $addrDetailsArr['geoplugin_countryCode'];
//print_r($ccountry);
?>

<header class="main-header">
    <!-- Logo -->
    <a href="{{ url('/Ganesh-Admin/dashboard') }}" class="logo"> <!-- mini logo for sidebar mini 50x50 pixels --> <img src="{{ s3_public_url('admincss/img/logo.png') }}" alt="" class="logo-mini"> <!-- logo for regular state and mobile devices --> <img src="{{ s3_public_url('admincss/img/logo.png') }}" alt="" class="logo-lg"> </a>
    <!-- Header Navbar: style can be found in header.less -->
    <nav class="navbar navbar-static-top">
      <!-- Sidebar toggle button-->
      <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
        <span class="sr-only">Toggle navigation</span>
      </a>
<a href='{{url('/Ganesh-Admin/dashboard')}}' class="logo1"><img src="{{ s3_public_url('admincss/img/DoMy-Insurance-02.png') }}" alt="" class="img-responsive"></a>
      <div class="navbar-custom-menu">
        <ul class="nav navbar-nav">
          <li><div class="top_date_time">
          <span class="top_date"><i class="fa fa-calendar"></i> <span>{{ date('F-d-Y')}}</span></span>
		  <span class="top_day"><i class="fa fa-calendar-o"></i> <span><?php echo date('l'); ?> </span></span>
		  <span class="top_time"><i class="fa fa-clock-o"></i> <span id="divUsa"><?php echo date('g:i A'); ?> </span></span>
          </div></li>
          
          <!-- User Account: style can be found in dropdown.less -->
          <li class="dropdown user user-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              <span class="hidden-xs"><?php echo e(Auth::user()->first_name); ?> <?php echo e(Auth::user()->last_name); ?></span>
            </a>
            <ul class="dropdown-menu">
              <li><a href="/Mohan-BA-Admin/profile"><i class="fa fa-user"></i> <span>My Profile</span></a></li>
								<li><a href="#"><i class="fa fa-commenting"></i> <span>Message</span></a></li>
								<li><a href="#"><i class="fa fa-cog"></i> <span>Settings</span></a></li>
								<li><a href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();"><i class="fa fa-sign-out"></i><span>Logout</span></a></li>
								<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">{{ csrf_field() }}</form></li>
            </ul>
          </li>
          
        </ul>
      </div>
    </nav>
  </header>
  

<div class="card-body">
@if (session('status'))
	<div class="alert alert-success">
		{{ session('status') }}
	</div>
@endif
</div>

