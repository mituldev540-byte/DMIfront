<!-- LEFT SIDEBAR -->
		<div id="sidebar-nav" class="sidebar">
			<div class="sidebar-scroll">
				<nav>
					<ul class="nav">
						<li><a href="{{route('broker-agent.agentdashboard')}}" class="active"> <i class="fa fa-home"></i><span>Dashboard</span></a></li>
						<li><a href="{{route('agentprofile.index')}}"> <i class="fa fa-user-circle-o"></i><span> Profile</span></a></li>
						<li>
							<a href="#employee_user" data-toggle="collapse" class="collapsed"><i class="fa fa-users"></i><span>Employee / User</span><i class="icon-submenu fa fa-angle-double-left"></i></a>
							<div id="employee_user" class="collapse">
								<ul class="nav sub_nav">
									<li><a href="add-employee-user.html">Add Employee / User</a></li>
									<li><a href="view-edit-employee.html">View/Edit Employee</a></li>
								</ul>
							</div>
						</li>

						<li>
							<a href="#customer" data-toggle="collapse" class="collapsed"><i class="fa fa-building"></i><span>Customer </span><i class="icon-submenu fa fa-angle-double-left"></i></a>
							<div id="customer" class="collapse">
								<ul class="nav sub_nav">
									<li><a href="new-ins-co.html" class="">New Customer</a></li>
									<li><a href="view-edit-ins-co.html" class="">View / Edit Customer</a></li>
								</ul>
							</div>
						</li>
						<li><a href="#"><i class="fa fa-tasks"></i><span>Lead</span></a></li>
						<li>
							<a href="#quote" data-toggle="collapse" class="collapsed"><i class="fa fa-quote-left"></i><span>Quote</span><i class="icon-submenu fa fa-angle-double-left"></i></a>
							<div id="quote" class="collapse">
								<ul class="nav sub_nav">
									<li><a href="new-quote.html" class="">New Quote</a></li>
									<li><a href="view-edit-quote.html" class="">View/Edit Quote</a></li>
								</ul>
							</div>
						</li>
						
						<li><a href="policy.html"><i class="fa fa-info-circle"></i><span>Policy</span></a></li>
						<li><a href="#"><i class="fa fa-list-ul"></i><span>Commission</span></a></li>
						<li><a href="report.html"><i class="fa fa-file-text"></i><span>Report</span></a></li>
						<li><a href="setup.html"><i class="fa fa-list-alt"></i><span>Setup</span></a></li>
						<li><a href="{{ route('broker-agent.logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();"><i class="fa fa-sign-out"></i><span>Logout</span></a></li>
         <form id="logout-form" action="{{ route('broker-agent.logout') }}" method="POST" style="display: none;">
         {{ csrf_field() }}</form></li>
					</ul>
				</nav>
			</div>
		</div>
		<!-- END LEFT SIDEBAR -->