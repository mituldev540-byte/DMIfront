<!-- LEFT SIDEBAR -->
		<div id="sidebar-nav" class="sidebar">
			<div class="sidebar-scroll">
				<nav>
					<ul class="nav">
						<li><a href="{{route('customer.customerdashboard')}}" class="active"> <i class="fa fa-home"></i><span>Dashboard</span></a></li>
						<li><a href="{{url('customers/memberprofile')}}"> <i class="fa fa-user-circle-o"></i><span> Profile</span></a></li>
						<!--<li><a href="#"> <i class="fa fa-building"></i><span> Client</span></a></li>
						<li><a href="#"><i class="fa fa-tasks"></i><span>Lead</span></a></li>-->
						<li><a href="#"> <i class="fa fa-quote-left"></i><span> Quote</span></a></li>
						<li><a href="#"><i class="fa fa-info-circle"></i><span>Policy</span></a></li>
                        <li><a href="{{url('customers/membertask')}}"> <i class="fa fa-tasks"></i><span> Task</span></a></li>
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

                    <p style="text-align: center;">
                        For your security, this session will expire in <strong>0:05</strong> due to inactivity.
                        If you want to extend your session, please select the 'Continue' button.
                        If you select the 'Log Out' button or do not respond, your session will automatically close.
                    </p>
                </div>
                <div class="modal-footer" style=" display: flex; flex-wrap: wrap; justify-content: center;">
                   <a href="{{url('/customers/dashboard')}}"> <button type="button" class="btn btn-primary" data-dismiss="modal">Continue</button></a>
                    <a href="{{url('/customers/login')}}"><button type="button" class="btn btn-danger" style="height: 33px;background-color: #d9534f !important;color: white;font-size: 14px;border-radius: 5px !important;" >Log Out</button></a>
                </div>
            </div>
        </div>
    </div>

    <script>
        var sessionLifetime = {{ $sessionLifetime }};
        var warningTime = 20; // 20 seconds warning

        setTimeout(function() {
            $('#sessionExpiryModal').modal('show');
        }, (sessionLifetime - warningTime) * 1000);

        function logout() {
            // Add your logout logic here
            alert('Logging out...'); // Replace this with your actual logout logic
        }
    </script>
@endif