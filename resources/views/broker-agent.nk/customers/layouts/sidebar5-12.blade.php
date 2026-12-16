<!-- LEFT SIDEBAR -->
		<div id="sidebar-nav" class="sidebar">
			<div class="sidebar-scroll">
				<nav>
					<ul class="nav">
						<li><a href="{{route('customer.customerdashboard')}}" class="active"> <i class="fa fa-home"></i><span>Dashboard</span></a></li>
						<li><a href="#"> <i class="fa fa-user-circle-o"></i><span> Profile</span></a></li>
						<!--<li><a href="#"> <i class="fa fa-building"></i><span> Client</span></a></li>
						<li><a href="#"><i class="fa fa-tasks"></i><span>Lead</span></a></li>-->
						<li><a href="#"> <i class="fa fa-quote-left"></i><span> Quote</span></a></li>
						<li><a href="#"><i class="fa fa-info-circle"></i><span>Policy</span></a></li>
						<!--<li><a href="#"><i class="fa fa-list-ul"></i><span>Commission</span></a></li>-->
						<!--<li><a href="#"><i class="fa fa-list-alt"></i><span>Setup</span></a></li>-->
						<li><a href="{{ route('customers.logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();"><i class="fa fa-sign-out"></i><span>Logout</span></a></li>
         <form id="logout-form" action="{{ route('customers.logout') }}" method="POST" style="display: none;">
         {{ csrf_field() }}</form></li>
					</ul>
				</nav>
			</div>
		</div>
		<!-- END LEFT SIDEBAR -->