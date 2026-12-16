<style>
    .sidebar-menu,
    .main-sidebar .user-panel,
    .sidebar-menu>li.header {
        white-space: nowrap;
        overflow: hidden;
    }

    .sidebar-menu>li {
        border-bottom: 1px solid #fff;
        position: relative;
        margin: 0;
        padding: 0;
    }

    .sidebar-menu,
    .main-sidebar .user-panel,
    .sidebar-menu>li.header {
        white-space: nowrap;
        overflow: hidden;
    }

    .sidebar-menu {
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .skin-blue .sidebar-menu>li>a.active {
        background: #e0f3ff;
        color: #3f6ad8;
        font-weight: bold;
    }

    .skin-blue .sidebar-menu>li>a {
        border-left: 3px solid transparent;
        border-bottom: 1px solid #d5d5d5;
    }

    .sidebar-menu li>a {
        position: relative;
    }

    .sidebar-menu>li>a {
        padding: 0;
        display: block;
    }

    .fa-bak {
        background: #075387;
    }

    .fa-bak {
        padding: 15px 0;
        width: 48px !important;
        color: #fff;
        margin-right: 15px;
        text-align: center;
    }

    .skin-blue .sidebar-menu>li:hover>a,
    .skin-blue .sidebar-menu>li.active>a,
    .skin-blue .sidebar-menu>li.menu-open>a {
        background: #e0f3ff;
        color: #3f6ad8;
    }

    a {
        background-color: transparent;
    }

    #wrapper .sidebar {
        background-color: #fff !important;
    }

    body {
        background: #DDD;
        font-size: 19px;
        font-family: 'Lato', sans-serif !important;
        color: #444;
    }

    .sidebar-menu>li {
        border-bottom: 1px solid #fff;
        position: relative;
        margin: 0;
        padding: 0;
    }

    .skin-blue .sidebar-menu>li>a {
        border-left: 3px solid transparent;
        border-bottom: 1px solid #d5d5d5;
    }

    .skin-blue .sidebar a {
        color: #495057;
    }

    .sidebar .nav {
        margin: 0 0px 0 20px;
        background: #e0f3ff;
    }

    .sidebar .nav>li>a {
        color: #3f6ad8 !important;
    }

    .sidebar .nav>li>a:hover i,
    .sidebar .nav>li>a:focus i,
    .sidebar .nav>li>a.active i {
        color: #FFF;
    }

    .sidebar .nav>li>a:hover,
    .sidebar .nav>li>a:focus,
    .sidebar .nav>li>a.active {
        color: #3f6ad8 !important;
    }

    .sidebar .nav>li>a:hover {
        background: #075387 !important;
        color: #fff !important;
    }

    .icon-submenu {
        position: absolute;
        right: 15px;
        top: 50%;
        margin-top: -7px;
    }

    .navbar-default .brand{
            padding: 8px 25px 7px !important;
    }
</style>

<?php
$segments = request()->segments();
$employeeID = Auth::user()->id;
$userrights = DB::table('employees')->where('id', $employeeID)->first();

?>
<div id="sidebar-nav" class="sidebar" >
    <div class="sidebar-scroll skin-blue">
        <nav>
            <ul class="sidebar-menu tree">
                <li class="nav-sidebar"><a href="{{url('customers/customerdashboard')}}"> <i class="fa-bak fa fa-home"></i><span>Dashboard</span></a></li>
                <li class="nav-sidebar"><a href="{{url('customers/memberprofile')}}"> <i class="fa-bak fa fa-user-circle-o"></i><span> Profile</span></a></li>
				<!-- <li class="nav-sidebar"><a href="{{url('customers/memberemployee')}}"> <i class="fa fa-bak fa-users"></i><span>EE / User -- Add / Edit</span></a></li>
				<li class="nav-sidebar"><a href="{{url('customers/memberagent')}}"> <i class="fa fa-bak fa-user-secret"></i><span> Agent / Agency</span></a></li>
                <li class="nav-sidebar"><a href="{{url('customers/membercompany')}}"><i class="fa fa-bak fa-building"></i><span>Insurance Company</span></a></li> -->
                <li class="nav-sidebar"><a href="{{url('customers/memberquote')}}"> <i class="fa fa-bak fa-quote-left"></i><span> Quote</span></a></li>
                <li class="nav-sidebar"><a href="{{url('customers/memberpolicy')}}"><i class="fa fa-bak fa-info-circle"></i><span>Policy</span></a></li>

				<li class="treeview {{ request()->is('/customers/membertask*') || request()->is('customers/appointment/create*') || request()->is('customers/appointment/*') ? 'menu-open' : '' }}"> 
                    <a href="#task" data-toggle="collapse" class="{{ request()->is('customers/membertask*') || request()->is('customers/appointment/create*') || request()->is('customers/appointment/*') ? 'collapsed' : '' }}">
                        <i class="fa fa-quote-left fa-bak"></i><span>Task</span><i class="icon-submenu fa fa-angle-double-left"></i>
                    </a>
                    <div id="task" class="collapse {{ request()->is('customers/membertask*') || request()->is('customers/appointment/create*') || request()->is('customers/appointment/*') ? 'show' : '' }}">
                        <ul class="treeview-menu nav sub_nav" style="{{ request()->is('customers/membertask*') || request()->is('customers/appointment/create*') || request()->is('customers/appointment/*') ? 'display:block;' : '' }}">
                            <li class="{{ request()->is('customers/membertask*') ? 'active' : '' }}"><a href="{{url('/customers/membertask')}}" class=""><i class="fa fa-circle-o"></i>Task -- Add/Edit</a></li> 
                            <li class="{{ request()->is('customers/appointment/create*') || request()->is('customers/appointment/*') ? 'active' : '' }}"><a href="{{url('/customers/appointment/create')}}" class=""><i class="fa fa-circle-o"></i>Appointment</a></li> 
                        </ul>
                    </div>
                </li>

                <!-- <li><a href="{{url('customers/memberadvertise')}}"> <i class="fa fa-inbox fa-bak"></i><span> Advertisement</span></a></li>  -->

						<li class="treeview {{ request()->is('/customers/memberhowtodo*') || request()->is('broker-agent/howtodoedit/*') ? 'menu-open' : '' }}">
							<a href="#info" data-toggle="collapse" class="{{ request()->is('customers/memberhowtodo*') || request()->is('broker-agent/howtodoedit/*') ? 'collapsed' : '' }}"><i class="fa fa-quote-left fa-bak"></i><span>Info</span><i class="icon-submenu fa fa-angle-double-left"></i></a>
							<div id="info" class="collapse {{ request()->is('customers/memberhowtodo*') || request()->is('broker-agent/howtodoedit/*') ? 'show' : '' }}">
								<ul class="treeview-menu nav sub_nav" style="{{ request()->is('customers/memberhowtodo*') || request()->is('broker-agent/howtodoedit/*') ? 'display:block;' : '' }}">
									<li class="{{ request()->is('customers/memberhowtodo*') || request()->is('broker-agent/howtodoedit/*') ? 'active' : '' }}"><a href="{{url('customers/memberhowtodo')}}" class=""><i class="fa fa-circle-o"></i>How - To - Do</a></li>
								</ul>
							</div>
						</li>

						<li class="treeview {{ request()->is('customers/memberrefrence*') || request()->is('customers/memberrefrence/create*') || request()->is('customers/memberrnd*') ? 'menu-open' : '' }}">
                        <a href="#other" data-toggle="collapse" class="{{ request()->is('customers/memberrefrence*') || request()->is('customers/memberrnd*') ? 'collapsed' : '' }}">
                            <i class="fa fa-quote-left fa-bak"></i>
                            <span>Other</span>
                            <i class="icon-submenu fa fa-angle-double-left"></i>
                        </a>
                        <div id="other" class="collapse {{ request()->is('customers/memberrefrence*') || request()->is('customers/memberrefrence/create*') || request()->is('customers/memberrnd*') ? 'show' : '' }}">
                            <ul class=" treeview-menu nav sub_nav" style="{{ request()->is('customers/memberrefrence*') || request()->is('customers/memberrnd*') ? 'display:block;' : '' }}">
								<li class="{{ request()->is('customers/memberrefrence*') || request()->is('customers/memberrefrence/create*') ? 'active' : '' }}">
									<a href="{{ url('/customers/memberrefrence') }}" class=""><i class="fa fa-genderless"></i> Reference</a>
								</li>
								<li class="{{ request()->is('customers/memberrnd*') ? 'active' : '' }}">
									<a href="{{ url('/customers/memberrnd') }}" class=""><i class="fa fa-genderless"></i> R & D</a>
								</li>
                            </ul>
                        </div>
                    </li>
				       
						<li><a href="{{ route('customers.logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();"><i class="fa-bak fa fa-sign-out"></i><span>Logout</span></a></li>
                       <form id="logout-form" action="{{ route('customers.logout') }}" method="POST" style="display: none;">
                    {{ csrf_field() }}
                    </form>
                </li>

            </ul>
        </nav>
    </div>
</div>
		@if(isset($sessionLifetime))
        <div id="sessionExpiryModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="sessionExpiryModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header" style="text-align: center;  position: relative;">
                        <span class="modal-icon">&#x1F6A8;</span> <!-- Replace this with your desired icon -->
                        <h5 class="modal-title" id="sessionExpiryModalLabel">Session Expiration Warning</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="position: absolute; top: 0; right: 8px;">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <!-- <p style="text-align: center;">
                                For your security, this session will expire in <strong id="timer">{{ $sessionLifetime }}</strong> due to inactivity.
                                If you want to extend your session, please select the 'Continue' button.
                                If you select the 'Log Out' button or do not respond, your session will automatically close.
                            </p> -->
                    </div>
                    <div class="modal-footer" style=" display: flex; flex-wrap: wrap; justify-content: center;">
                        <a href="{{url('/customers/customerdashboard')}}"> <button type="button" class="btn btn-primary" id="continueButton" data-dismiss="modal">Continue</button></a>
                        <a href="{{url('/customers/customerlogin')}}"><button type="button" class="btn btn-danger" style="height: 33px;background-color: #d9534f !important;color: white;font-size: 14px;border-radius: 5px !important;">Log Out</button></a>
                    </div>
                </div>
            </div>
        </div>

        @php
            $timer = DB::table('Timer_Log_out')->where('type', 'MemberPanel')->value('time'); 
            list($h,$m) = explode(":", $timer);
            $totalMilliseconds = (($h*3600)+($m*60))*1000;
        @endphp

        <!-- Logout Form -->
        <form id="logout-form" action="{{ route('customers.logout') }}" method="POST" style="display: none;">
            @csrf
        </form>

		<!-- HTML modal + countdown -->
<div class="modal fade" id="newmyModals" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" style="margin-left: 10px;">Session Timeout Warning</h5>
        <button type="button" class="close" data-dismiss="modal" style="margin-left: auto;">&times;</button>
      </div>
      <div class="modal-body text-center">
        <div id="countdownDisplay" style="display:none; background-color:rgba(255,0,0,0.7); color:white; padding:10px; font-size:16px; border-radius:4px;">
          Your session will expire in <span id="countdownTimer">05:00</span>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  var idleTime       = <?= $totalMilliseconds ?>;
  var sessionStart   = Date.now();
  var sessionEndDate = new Date(sessionStart + idleTime);

  $(function(){
    var countdownStarted = false,
        idleTimer;

    function resetIdleTimer(){
      clearTimeout(idleTimer);

      // how many ms until session end?
      var msToEnd = sessionEndDate.getTime() - Date.now();
      if (msToEnd < 0) msToEnd = 0;

      // schedule logout exactly at sessionEndDate
      idleTimer = setTimeout(function(){
        window.location.href = "{{ route('customer.logout') }}";
      }, msToEnd);

      // schedule countdown 5 minutes before end
      var msToWarning = msToEnd - 5*60*1000;
      if (msToWarning > 0 && !countdownStarted){
        setTimeout(startCountdown, msToWarning);
        countdownStarted = true;
      }
    }

    function startCountdown(){
      // show modal
      $('#newmyModals').modal('show');

      // show countdown box
      $('#countdownDisplay').show();

      var timeLeft = 5*60; // seconds
      var timerSpan = $('#countdownTimer');

      countdownTimer = setInterval(function(){
        var mm = Math.floor(timeLeft/60),
            ss = timeLeft % 60;
        if (ss<10) ss = '0'+ss;
        timerSpan.text(mm+':'+ss);

        if (timeLeft-- <= 0){
          clearInterval(countdownTimer);
        }
      }, 1000);
    }

    // reset on any activity
    $(document).on('mousemove keydown scroll', resetIdleTimer);

    // start first cycle
    resetIdleTimer();
  });
</script>
@endif
		<!-- END LEFT SIDEBAR -->