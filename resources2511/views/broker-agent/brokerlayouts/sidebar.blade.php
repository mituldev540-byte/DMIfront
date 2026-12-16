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
        font-size: 16px;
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
</style>

<?php
$segments = request()->segments();
$employeeID = Auth::user()->id;
$userrights = DB::table('employees')->where('id', $employeeID)->first();

?>
<div id="sidebar-nav" class="sidebar">
    <div class="sidebar-scroll skin-blue">
        <nav>
            <ul class="sidebar-menu tree">
                <li class="nav-sidebar"><a href="{{route('broker-agent.agentdashboard')}}"> <i class="fa-bak fa fa-home"></i><span>Dashboard</span></a></li>
                <li class="nav-sidebar"><a href="{{url('broker-agent/agentprofile')}}"> <i class="fa-bak fa fa-user-circle-o"></i><span> Profile</span></a></li>
               @if(Auth::user()->usertype=='Agency')
				<li class="nav-sidebar"><a href="{{url('broker-agent/Agencyagent')}}"> <i class="fa fa-bak fa-users"></i><span>Agent/Employee/User</span></a></li>
                @endif
				<!-- <li class="nav-sidebar"><a href="{{url('broker-agent/customeragent')}}"> <i class="fa fa-bak fa-building"></i><span> Member</span></a></li> -->
                <li class="nav-sidebar"><a href="#"><i class="fa fa-bak fa-tasks"></i><span>Lead</span></a></li>
				<!-- <li class="nav-sidebar"><a href="{{url('broker-agent/agentemployee')}}"><i class="fa fa-bak fa-users"></i>EE / User -- Add / Edit</a></li>
                <li class="nav-sidebar"><a href="{{url('broker-agent/agentcompany')}}"><i class="fa fa-bak fa-building"></i><span>Insurance Company</span></a></li> -->
            
                <li class="treeview {{ request()->is('/broker-agent/agentquote*') || request()->is('broker-agent/editquote/*') || request()->is('/broker-agent/agentpolicy*') ? 'menu-open' : '' }}"> 
                    <a href="#insurance_policy" data-toggle="collapse" class="{{ request()->is('broker-agent/agentquote*') || request()->is('broker-agent/editquote/*') || request()->is('broker-agent/agentpolicy*') ? 'collapsed' : '' }}">
                        <i class="fa fa-quote-left fa-bak"></i><span>Quote / Policy</span><i class="icon-submenu fa fa-angle-double-left"></i>
                    </a>
                    <div id="insurance_policy" class="collapse {{ request()->is('broker-agent/agentquote*') || request()->is('broker-agent/editquote/*') || request()->is('broker-agent/agentpolicy*') ? 'show' : '' }}">
                        <ul class=" treeview-menu nav sub_nav" style="{{ request()->is('broker-agent/agentquote*') || request()->is('broker-agent/agentpolicy*') ? 'display:block;' : '' }}">
                            <li class="{{ request()->is('broker-agent/agentquote*') || request()->is('broker-agent/editquote/*') ? 'active' : '' }}"><a href="{{url('/broker-agent/agentquote')}}" class=""><i class="fa fa-circle-o"></i>Insurance Quote</a></li>
                            <li class="{{ request()->is('broker-agent/agentpolicy*') ? 'active' : '' }}"><a href="{{url('/broker-agent/agentpolicy')}}" class=""><i class="fa fa-circle-o"></i>Insurance Policy</a></li>
                        </ul>
                    </div>
                </li>

				<li class="treeview {{ request()->is('/broker-agent/agenttask*') || request()->is('broker-agent/appointmentss/create*') || request()->is('broker-agent/appointmentss/*') ? 'menu-open' : '' }}"> 
                    <a href="#task" data-toggle="collapse" class="{{ request()->is('broker-agent/agenttask*') || request()->is('broker-agent/appointmentss/create*') || request()->is('broker-agent/appointmentss/*') ? 'collapsed' : '' }}">
                        <i class="fa fa-quote-left fa-bak"></i><span>Task</span><i class="icon-submenu fa fa-angle-double-left"></i>
                    </a>
                    <div id="task" class="collapse {{ request()->is('broker-agent/agenttask*') || request()->is('broker-agent/appointmentss/create*') || request()->is('broker-agent/appointmentss/*') ? 'show' : '' }}">
                        <ul class="treeview-menu nav sub_nav" style="{{ request()->is('broker-agent/agenttask*') || request()->is('broker-agent/appointmentss/create*') || request()->is('broker-agent/appointmentss/*') ? 'display:block;' : '' }}">
                            <li class="{{ request()->is('broker-agent/agenttask*') ? 'active' : '' }}"><a href="{{url('/broker-agent/agenttask')}}" class=""><i class="fa fa-circle-o"></i>Task -- Add/Edit</a></li> 
                            <li class="{{ request()->is('broker-agent/appointmentss/create*') || request()->is('broker-agent/appointmentss/*') ? 'active' : '' }}"><a href="{{url('/broker-agent/appointmentss/create')}}" class=""><i class="fa fa-circle-o"></i>Appointment</a></li> 
                        </ul>
                    </div>
                </li>

                <li><a href="{{url('broker-agent/agentadvertise')}}"> <i class="fa fa-inbox fa-bak"></i><span> Advertisement</span></a></li> 

						<li class="treeview {{ request()->is('/broker-agent/howtodos*') || request()->is('broker-agent/howtodoedit/*') ? 'menu-open' : '' }}">
							<a href="#info" data-toggle="collapse" class="{{ request()->is('broker-agent/howtodos*') || request()->is('broker-agent/howtodoedit/*') ? 'collapsed' : '' }}"><i class="fa fa-quote-left fa-bak"></i><span>Info</span><i class="icon-submenu fa fa-angle-double-left"></i></a>
							<div id="info" class="collapse {{ request()->is('broker-agent/howtodos*') || request()->is('broker-agent/howtodoedit/*') ? 'show' : '' }}">
								<ul class="treeview-menu nav sub_nav" style="{{ request()->is('broker-agent/howtodos*') || request()->is('broker-agent/howtodoedit/*') ? 'display:block;' : '' }}">
									<li class="{{ request()->is('broker-agent/howtodos*') || request()->is('broker-agent/howtodoedit/*') ? 'active' : '' }}"><a href="{{url('broker-agent/howtodos')}}" class=""><i class="fa fa-circle-o"></i>How - To - Do</a></li>
								</ul>
							</div>
						</li>

						<li class="treeview {{ request()->is('broker-agent/agentrefrence*') || request()->is('broker-agent/agentrefrence/create*') || request()->is('broker-agent/agentrnd*') ? 'menu-open' : '' }}">
                        <a href="#other" data-toggle="collapse" class="{{ request()->is('broker-agent/agentrefrence*') || request()->is('broker-agent/agentrnd*') ? 'collapsed' : '' }}">
                            <i class="fa fa-quote-left fa-bak"></i>
                            <span>Other</span>
                            <i class="icon-submenu fa fa-angle-double-left"></i>
                        </a>
                        <div id="other" class="collapse {{ request()->is('broker-agent/agentrefrence*') || request()->is('broker-agent/agentrefrence/create*') || request()->is('broker-agent/agentrnd*') ? 'show' : '' }}">
                            <ul class=" treeview-menu nav sub_nav" style="{{ request()->is('broker-agent/agentrefrence*') || request()->is('broker-agent/agentrnd*') ? 'display:block;' : '' }}">
								<li class="{{ request()->is('broker-agent/agentrefrence*') || request()->is('broker-agent/agentrefrence/create*') ? 'active' : '' }}">
									<a href="{{ url('/broker-agent/agentrefrence') }}" class=""><i class="fa fa-genderless"></i> Reference</a>
								</li>
								<li class="{{ request()->is('broker-agent/agentrnd*') ? 'active' : '' }}">
									<a href="{{ url('/broker-agent/agentrnd') }}" class=""><i class="fa fa-genderless"></i> R & D</a>
								</li>
                            </ul>
                        </div>
                    </li>
				       
						<li><a href="{{ route('broker-agent.logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();"><i class="fa-bak fa fa-sign-out"></i><span>Logout</span></a></li>
                       <form id="logout-form" action="{{ route('broker-agent.logout') }}" method="POST" style="display: none;">
                    {{ csrf_field() }}
                    </form>
                </li>

            </ul>
        </nav>
    </div>
</div>
<script>
    var selector = '.nav li';
    var url = window.location;
    $('ul.sidebar-menu a').filter(function() {
        return this.href == url;
    }).addClass('active');
</script>
@php
    $timer = DB::table('Timer_Log_out')->where('type', 'AgentPanel')->value('time'); 
    list($h,$m) = explode(":", $timer);
    $totalMilliseconds = (($h*3600)+($m*60))*1000;
@endphp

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
        window.location.href = "{{ route('broker-agents.logout') }}";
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

<div class="content-wrapper">