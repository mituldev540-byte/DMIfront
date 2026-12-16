<style> 
    .skin-blue .sidebar-menu>li>a {
        border-left: 3px solid transparent;
        border-bottom: 1px solid #d5d5d5;   
    }
    .main-sidebar{
		background-color:#fff !important;
	}
	.skin-blue .sidebar a{
		color:#495057;
	}
	.skin-blue .sidebar-menu>li>a.active{
		background: #e0f3ff;
		color: #3f6ad8;
		font-weight:bold;
	}
    .treeview-menu > li:hover a{
        color:#fff !important;
    }
	.skin-blue .sidebar-menu>li>a:hover{
		background: #e0f3ff;
		color: #3f6ad8;
	}
	.skin-blue .sidebar-menu>li:hover>a, .skin-blue .sidebar-menu>li.active>a, .skin-blue .sidebar-menu>li.menu-open>a{
		background: #e0f3ff;
		color: #3f6ad8;
	}
	.fa-bak{
		background: #075387;
	}
	.skin-blue .sidebar-menu>li>.treeview-menu {
        margin: 0 0px 0 20px;
        background: #e0f3ff;
    }
    .skin-blue .sidebar-menu .treeview-menu>li>a {
		color: #3f6ad8;
	}
	.treeview-menu > li:hover{
	    background:#075387;
	}
	.skin-blue .content-header{
		background: #fafbfc!important;
		color: #6c757d!important;
	}
	.skin-blue .sidebar-menu .treeview-menu>li>a {
		color: #3f6ad8;
	}
	/* .skin-blue .content-header{
		border:none !important;
	} */
	.sidebar{
	    border-top:2px solid #075387;
	}
</style>

<aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
        <!-- Sidebar user panel -->
        <!-- sidebar menu: : style can be found in sidebar.less -->
        <ul class="sidebar-menu tree" data-widget="tree">
            <!-- <li class="header">MAIN NAVIGATION</li>-->
            <!-- <li class="nav-sidebar"><a href="{{url('/Ganesh-Admin/dashboard')}}"><i class="fa fa-bak fa-home"></i><span>Dashboard</span></a></li> -->
                        <?php
                $segment = request()->segment(2); 
            ?>
            <li>
                <a href="{{ url('/Ganesh-Admin/dashboard') }}" @if($segment == 'dashboard') class="active" @endif>
                    <i class="fa fa-bak fa-home"></i><span>Dashboard</span>
                </a>
            </li>

            <li class="treeview {{ request()->is('Ganesh-Admin/profile*') || request()->is('Ganesh-Admin/workstatus*') ? 'menu-open active' : '' }}">
                <a href="#">
                    <i class="fa fa-bak fa-user-circle-o"></i> 
                    <span>Profile</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu" style="{{ request()->is('Ganesh-Admin/profile*') || request()->is('Ganesh-Admin/workstatus*') ? 'display:block;' : '' }}">
                    <li class="{{ request()->is('Ganesh-Admin/profile*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/profile')}}" class="profile nav-link"><i class="fa fa-genderless"></i><span>Admin Profile</span></a></li>
                    <li class="{{ request()->is('Ganesh-Admin/workstatus*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/workstatus')}}" class="profile nav-link"><i class="fa fa-genderless"></i><span>Admin Work Status</span></a></li>
                </ul>
            </li>
            <li class="treeview {{ request()->is('Ganesh-Admin/hiring*') || request()->is('Ganesh-Admin/candidateapplication*') || request()->is('Ganesh-Admin/employee*') || request()->is('Ganesh-Admin/leave*') ? 'menu-open active' : '' }}">
                <a href="#">
                    <i class="fa fa-bak fa-users"></i>
                    <span>Employee / User</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu" style="{{ request()->is('Ganesh-Admin/hiring*') || request()->is('Ganesh-Admin/candidateapplication*') || request()->is('Ganesh-Admin/employee*') || request()->is('Ganesh-Admin/leave*') ? 'display:block;' : '' }}">
                    <li class="{{ request()->is('Ganesh-Admin/hiring*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/hiring/')}}"><i class="fa fa-circle-o"></i> Hiring</a></li>
                    <li class="{{ request()->is('Ganesh-Admin/candidateapplication*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/candidateapplication/')}}"><i class="fa fa-circle-o"></i> Application Rec'd</a></li>
                    <li class="{{ request()->is('Ganesh-Admin/applyemployee*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/applyemployee/')}}"><i class="fa fa-circle-o"></i> Candidate Data</a></li>
                    <li class="{{ request()->is('Ganesh-Admin/employee*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/employee')}}"><i class="fa fa-circle-o"></i>EE / User -- Add / Edit</a></li>
                    <li class="{{ request()->is('Ganesh-Admin/leave*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/leave')}}"><i class="fa fa-circle-o"></i>  Leave Application</a></li>

                </ul>
            </li>
            <?php
                $segments = request()->segments();
            ?>
            <li><a href="{{url('/Ganesh-Admin/insurance')}}"><i class="fa fa-bak fa-building"></i><span>Insurance Company</span></a></li>
            
            <li class="treeview {{ request()->is('Ganesh-Admin/agentinquiry*') || request()->is('Ganesh-Admin/agentleadprospact*') || request()->is('Ganesh-Admin/add-agentLeadprospact*') || request()->is('Ganesh-Admin/agentLeadprospactedit/*')|| request()->is('Ganesh-Admin/agent_agency_registration*') || request()->is('Ganesh-Admin/agent*') || request()->is('Ganesh-Admin/agent/*') ? 'menu-open active' : '' }}">
                <a href="#">
                    <i class="fa fa-bak fa-user-secret"></i>
                    <span> Agent / Agency</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu" style="{{ request()->is('Ganesh-Admin/agentinquiry*') || request()->is('Ganesh-Admin/agentleadprospact*') || request()->is('Ganesh-Admin/add-agentLeadprospact*') || request()->is('Ganesh-Admin/agentLeadprospactedit/*')|| request()->is('Ganesh-Admin/agent_agency_registration*') || request()->is('Ganesh-Admin/agent*') || request()->is('Ganesh-Admin/agent/*') ? 'display:block;' : '' }}">
                    <li class="{{ request()->is('Ganesh-Admin/agentinquiry') ? 'active' : '' }}">
                        <a href="{{url('/Ganesh-Admin/agentinquiry')}}" class=""><i class="fa fa-circle-o"></i>Agent / Agency -- Inquiry</a>
                    </li>
                    <li class="{{ request()->is('Ganesh-Admin/agentleadprospact*') || request()->is('Ganesh-Admin/add-agentLeadprospact*') || request()->is('Ganesh-Admin/agentLeadprospactedit/*') ? 'active' : '' }}">
                        <a href="{{url('/Ganesh-Admin/agentleadprospact')}}" class=""><i class="fa fa-circle-o"></i>Agent -- Lead / Prospect</a>
                    </li>
                    <li class="{{ request()->is('Ganesh-Admin/agent_agency_registration') ? 'active' : '' }}">
                        <a href="{{url('/Ganesh-Admin/agent_agency_registration')}}" class=""><i class="fa fa-circle-o"></i>Agent / Agency Registration</a>
                    </li> 
                    <li class="{{ request()->is('Ganesh-Admin/agent') || request()->is('Ganesh-Admin/agent/*') ? 'active' : '' }}">
                        <a href="{{url('/Ganesh-Admin/agent')}}"><i class="fa fa-circle-o"></i>Agent / Agency -- Add / Edit</a>
                    </li>
                </ul>
            </li>
           
             <li class="treeview {{ request()->is('Ganesh-Admin/customerinquiry*') || request()->is('Ganesh-Admin/leadprospact*') || request()->is('Ganesh-Admin/add-Leadprospact*') || request()->is('Ganesh-Admin/Leadprospactedit/*')|| request()->is('Ganesh-Admin/member_registration*') || request()->is('Ganesh-Admin/customer*') ? 'menu-open active' : '' }}">
				<a href="#"><i class="fa-bak fa fa-user"></i> <span style="font-size:16px !important;">Member</span> <span class="pull-right-container">
					<i class="fa fa-angle-left pull-right"></i>
				</span></a>
				<ul class="treeview-menu" style="{{ request()->is('Ganesh-Admin/customerinquiry*') || request()->is('Ganesh-Admin/leadprospact*') || request()->is('Ganesh-Admin/add-agentLeadprospact*') || request()->is('Ganesh-Admin/Leadprospactedit/*')|| request()->is('Ganesh-Admin/member_registration*') || request()->is('Ganesh-Admin/customer*') ? 'display:block;' : '' }}"> 
                    <li class="{{ request()->is('Ganesh-Admin/customerinquiry') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/customerinquiry')}}" class=""><i class="fa fa-circle-o"></i>Mem -- Inquiry</a></li>
					<li class="{{ request()->is('Ganesh-Admin/leadprospact')  || request()->is('Ganesh-Admin/add-Leadprospact')  || request()->is('Ganesh-Admin/Leadprospactedit/*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/leadprospact')}}" class=""><i class="fa fa-circle-o"></i>Mem -- Lead / Prospect</a></li>
					<li class="{{ request()->is('Ganesh-Admin/member_registration') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/member_registration')}}" class=""><i class="fa fa-circle-o"></i>Mem -- Registration</a></li>
					<li class="{{ request()->is('Ganesh-Admin/customer') || request()->is('Ganesh-Admin/customer/*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/customer')}}" class=""><i class="fa fa-circle-o"></i>Mem -- Add / Edit</a></li>
				</ul>
			</li>

            <li class="treeview {{ request()->is('Ganesh-Admin/admintask*') || request()->is('Ganesh-Admin/admintask/create*') || request()->is('Ganesh-Admin/admintask/*') || request()->is('Ganesh-Admin/adminappointment/create*') || request()->is('Ganesh-Admin/adminappointment/*') || request()->is('Ganesh-Admin/upload*') || request()->is('Ganesh-Admin/adminupload*') || request()->is('Ganesh-Admin/adminupload/create*') || request()->is('Ganesh-Admin/adminrequest?tab=in*') || request()->is('Ganesh-Admin/adminrequest?tab=out*') || request()->is('Ganesh-Admin/message*') || request()->is('Ganesh-Admin/messageout*') ? 'menu-open' : '' }}">                <a href="#">
                    <i class="fa-bak fa fa-user"></i> <span>Task</span>

                    <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>  
                    </span>
                </a>
                <ul class="treeview-menu" style="{{ request()->is('Ganesh-Admin/admintask*') || request()->is('Ganesh-Admin/admintask/create*') || request()->is('Ganesh-Admin/admintask/*') || request()->is('Ganesh-Admin/adminappointment/create') || request()->is('Ganesh-Admin/adminappointment/*') || request()->is('Ganesh-Admin/upload*') || request()->is('Ganesh-Admin/adminupload*') || request()->is('Ganesh-Admin/adminupload/create*') || request()->is('Ganesh-Admin/adminrequest?tab=in*') || request()->is('Ganesh-Admin/adminrequest?tab=out*') || request()->is('Ganesh-Admin/message*') || request()->is('Ganesh-Admin/messageout*') ? 'display:block;' : '' }}">                    <li class="{{ request()->is('Ganesh-Admin/admintask') || request()->is('Ganesh-Admin/admintask/create') || request()->is('Ganesh-Admin/admintask/*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/admintask')}}" class=""><i class="fa fa-circle-o"></i>Task -- Add / Edit</a></li>
                    <li class="{{ request()->is('Ganesh-Admin/adminappointment/create*') || request()->is('Ganesh-Admin/adminappointment/*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/adminappointment/create')}}" class=""><i class="fa fa-circle-o"></i> Appointment</a></li>
                    <li class="treeview {{ request()->is('Ganesh-Admin/message*') || request()->is('Ganesh-Admin/messageout*') ? 'display:block;' : '' }}">
                        <a href='#'><i class="fa fa-circle-o"></i> <span>Message</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu" style="{{ request()->is('Ganesh-Admin/message*') || request()->is('Ganesh-Admin/messageout*') ? 'display:block;' : '' }}">
                            <li class="{{ request()->is('Ganesh-Admin/message*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/message')}}" class=""><i class="fa fa-circle-o"></i> Message In</a></li>
                            <li class="{{ request()->is('Ganesh-Admin/messageout*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/messageout')}}" class=""><i class="fa fa-circle-o"></i> Message Out</a></li>
                        </ul>
                    </li>
                    <li class="treeview {{ request()->is('Ganesh-Admin/adminrequest?tab=in*') || request()->is('Ganesh-Admin/adminrequest?tab=out*') ? 'menu-open' : '' }}">
                        <a href='#'><i class="fa fa-circle-o"></i> <span>Requests</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu" style="{{ request()->is('Ganesh-Admin/adminrequest?tab=in*') || request()->is('Ganesh-Admin/adminrequest?tab=out*') ? 'display:block;' : '' }}">
                            <li class="{{ request()->is('Ganesh-Admin/adminrequest?tab=in*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/adminrequest?tab=in')}}" class=""><i class="fa fa-circle-o"></i> Request Rec'd (In)</a></li>
                            <li class="{{ request()->is('Ganesh-Admin/adminrequest?tab=out*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/adminrequest?tab=out')}}" class=""><i class="fa fa-circle-o"></i> Request Sent (Out)</a></li>
                        </ul>
                    </li> 
                    <li class="{{ request()->is('Ganesh-Admin/upload*') || request()->is('Ganesh-Admin/adminupload') || request()->is('Ganesh-Admin/adminupload/create') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/upload')}}" class=""><i class="fa fa-circle-o"></i> Upload </a></li>
                </ul>
            </li>


                <li class="treeview {{ request()->is('Ganesh-Admin/accountcode*') || request()->is('Ganesh-Admin/generalledger*') || request()->is('Ganesh-Admin/report*') ? 'menu-open' : '' }}">
                    <a href="#">
                        <i class="fa fa-inbox fa-bak"></i> <span>Accounting</span>

                    <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>
                    </span>
                    </a>
			        <ul class="treeview-menu" style="{{ request()->is('Ganesh-Admin/accountcode*') || request()->is('Ganesh-Admin/generalledger*') || request()->is('Ganesh-Admin/report*') ? 'display:block;' : '' }}">
                        <li class="treeview">
                        <a><i class="fa fa-circle-o"></i> <span>Accouting Task</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                          <li><a href="#" class=""><i class="fa fa-circle-o"></i> Payment</a></li>
                          <li><a href="#" class=""><i class="fa fa-circle-o"></i> Receipt</a></li>
                          <li><a href="#" class=""><i class="fa fa-circle-o"></i>Journal</a></li>
                        </ul>
                        </li>

                       

                        <li class="{{ request()->is('Ganesh-Admin/generalledger*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/generalledger')}}">
						<i class="fa fa-circle-o"></i>General Ledger</a></li>

                        <li class="{{ request()->is('Ganesh-Admin/report*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/report')}}">
						<i class="fa fa-circle-o"></i>Accouting Report</a></li>

                        <li class="{{ request()->is('Ganesh-Admin/accountcode*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/accountcode')}}">
						<i class="fa fa-circle-o"></i> Accounting Code</a></li>
			        </ul>
			    </li>

            <li class="treeview {{ request()->is('Ganesh-Admin/quote*') || request()->is('Ganesh-Admin/policy*') ? 'menu-open' : '' }}">
                <a href="#">
                    <i class="fa fa-inbox fa-bak"></i> <span>Quote / Policy</span>

                    <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu" style="{{ request()->is('Ganesh-Admin/quote*') || request()->is('Ganesh-Admin/policy*') ? 'display:block;' : '' }}">
                <li class="{{ request()->is('Ganesh-Admin/quote*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/quote')}}" class=""><i class="fa fa-circle-o"></i> Insurance Quote</a></li>
                    <li class="{{ request()->is('Ganesh-Admin/policy*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/policy')}}"><i class="fa fa-circle-o"></i> Insurance Policy</a></li>
                </ul>
            </li>
            <?php
    
            $segments = request()->segments(2);
            ?>
            <li>
                <a href="{{ url('/Ganesh-Admin/advertise') }}" 
                @if($segments== 'advertisement') class="active" @endif>
                    <i class="fa fa-inbox fa-bak"></i> Advertisement
                </a>
            </li>
            <li class="treeview {{ request()->is('Ganesh-Admin/whoweare*') || request()->is('Ganesh-Admin/pricingCommercial*') || request()->is('Ganesh-Admin/personalmembership*') || request()->is('Ganesh-Admin/bothcomandper*') || request()->is('Ganesh-Admin/Emailsenderinfo*') || request()->is('Ganesh-Admin/holidays*') || request()->is('Ganesh-Admin/branch*') || request()->is('Ganesh-Admin/position*') || request()->is('Ganesh-Admin/rules*') || request()->is('Ganesh-Admin/termsagreement*') || request()->is('Ganesh-Admin/bannedemail*') || request()->is('Ganesh-Admin/email/create*') || request()->is('Ganesh-Admin/taxfederals/*') || request()->is('/Ganesh-Admin/taxfederals/create*') || request()->is('Ganesh-Admin/states*') || request()->is('Ganesh-Admin/states/create*') || request()->is('Ganesh-Admin/taxations*') || request()->is('Ganesh-Admin/country/*') || request()->is('Ganesh-Admin/state*') || request()->is('Ganesh-Admin/taxstate*') || request()->is('Ganesh-Admin/product*') || request()->is('Ganesh-Admin/residentialLendor*') || request()->is('Ganesh-Admin/bank*') || request()->is('Ganesh-Admin/vendor*') || request()->is('Ganesh-Admin/employer*') || request()->is('Ganesh-Admin/setup*') || request()->is('Ganesh-Admin/admin*') || request()->is('Ganesh-Admin/broker*') || request()->is('Ganesh-Admin/customer-setup*') || request()->is('Ganesh-Admin/employee-setup*') || request()->is('Ganesh-Admin/agencyagent*') || request()->is('Ganesh-Admin/appointment_worktype*') || request()->is('Ganesh-Admin/rating*') || request()->is('Ganesh-Admin/forms*') || request()->is('Ganesh-Admin/form/Addforms*') || request()->is('Ganesh-Admin/Editforms*') || request()->is('Ganesh-Admin/schedulesetup*') || request()->is('Ganesh-Admin/generalsetting/2/edit*') || request()->is('Ganesh-Admin/servicetype*') || request()->is('Ganesh-Admin/wccode*') || request()->is('Ganesh-Admin/Timelogout*') || request()->is('Ganesh-Admin/Timelogout*') || request()->is('Ganesh-Admin/emailsenderinfo/create*') ? 'menu-open' : '' }}">
                <a href="#">
                    <i class="fa fa-inbox fa-bak"></i> <span>Setup</span>

                    <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu" style="{{ request()->is('Ganesh-Admin/whoweare*') || request()->is('Ganesh-Admin/pricingCommercial*') || request()->is('Ganesh-Admin/personalmembership*') || request()->is('Ganesh-Admin/bothcomandper*') || request()->is('Ganesh-Admin/Emailsenderinfo*') || request()->is('Ganesh-Admin/holidays*') || request()->is('Ganesh-Admin/branch*') || request()->is('Ganesh-Admin/position*') || request()->is('Ganesh-Admin/rules*') || request()->is('Ganesh-Admin/termsagreement*') || request()->is('Ganesh-Admin/bannedemail*') || request()->is('Ganesh-Admin/email/create*') || request()->is('Ganesh-Admin/taxfederals/*') || request()->is('/Ganesh-Admin/taxfederals/create*') || request()->is('Ganesh-Admin/states*') || request()->is('Ganesh-Admin/states/create*') || request()->is('Ganesh-Admin/taxations*') || request()->is('Ganesh-Admin/country/*') || request()->is('Ganesh-Admin/state*') || request()->is('Ganesh-Admin/taxstate*') || request()->is('Ganesh-Admin/product*') || request()->is('Ganesh-Admin/residentialLendor*') || request()->is('Ganesh-Admin/bank*') || request()->is('Ganesh-Admin/vendor*') || request()->is('Ganesh-Admin/employer*')|| request()->is('Ganesh-Admin/setup*') || request()->is('Ganesh-Admin/admin*') || request()->is('Ganesh-Admin/broker*') || request()->is('Ganesh-Admin/customer-setup*') || request()->is('Ganesh-Admin/employee-setup*') || request()->is('Ganesh-Admin/agencyagent*') || request()->is('Ganesh-Admin/appointment_worktype*') || request()->is('Ganesh-Admin/rating*') || request()->is('Ganesh-Admin/forms*') || request()->is('Ganesh-Admin/form/Addforms*') || request()->is('Ganesh-Admin/Editforms*') || request()->is('Ganesh-Admin/schedulesetup*') || request()->is('Ganesh-Admin/generalsetting/2/edit*') || request()->is('Ganesh-Admin/servicetype*') || request()->is('Ganesh-Admin/wccode*') || request()->is('Ganesh-Admin/Bendemailsetup*') || request()->is('Ganesh-Admin/Bendemailsetup*') || request()->is('Ganesh-Admin/emailsenderinfo/create*') ? 'display:block;' : '' }}">
                    <li class="treeview {{ request()->is('Ganesh-Admin/whoweare*') ? 'menu-open' : '' }}">
                        <a><i class="fa fa-circle-o"></i> <span>Home Page Setup</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu" style="{{ request()->is('Ganesh-Admin/whoweare*')  ? 'display:block;' : '' }}">
                          <li class="{{ request()->is('Ganesh-Admin/whoweare*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/whoweare')}}" class=""><i class="fa fa-circle-o"></i> Who We Are</a></li>
                        </ul>
                    </li>
                  <li class="treeview {{ request()->is('Ganesh-Admin/holidays*') || request()->is('Ganesh-Admin/branch*') || request()->is('Ganesh-Admin/position*') || request()->is('Ganesh-Admin/rules*') || request()->is('Ganesh-Admin/termsagreement*') || request()->is('Ganesh-Admin/bannedemail*') || request()->is('Ganesh-Admin/email/create*') || request()->is('Ganesh-Admin/emailsenderinfo/create*') || request()->is('Ganesh-Admin/Emailsenderinfo*') ? 'menu-open' : '' }}">
                        <a>
                            <i class="fa fa-circle-o"></i> <span>Office Setup</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                    <ul class="treeview-menu" style="{{ request()->is('Ganesh-Admin/holidays*') || request()->is('Ganesh-Admin/branch*') || request()->is('Ganesh-Admin/position*') || request()->is('Ganesh-Admin/rules*') || request()->is('Ganesh-Admin/termsagreement*') || request()->is('Ganesh-Admin/bannedemail*') || request()->is('Ganesh-Admin/email/create*') || request()->is('Ganesh-Admin/emailsenderinfo/create*') || request()->is('Ganesh-Admin/Emailsenderinfo*') ? 'display:block;' : '' }}">
                        <li class="treeview {{ request()->is('Ganesh-Admin/Timelogout*') || request()->is('Ganesh-Admin/Bendemailsetup*')  ? 'menu-open' : '' }}">
                            <a>
                                <i class="fa fa-circle-o"></i> <span>Email / Telephone</span>
                                <span class="pull-right-container">
                                    <i class="fa fa-angle-left pull-right"></i>
                                </span>
                            </a>
                            <ul class="treeview-menu" style="{{ request()->is('Ganesh-Admin/bannedemail*') || request()->is('Ganesh-Admin/email/create*') || request()->is('Ganesh-Admin/Emailsenderinfo*') || request()->is('Ganesh-Admin/emailsenderinfo/create*')  ? 'display:block;' : '' }}">  
                            <li class="{{ request()->is('Ganesh-Admin/bannedemail*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/bannedemail')}}" class=""><i class="fa fa-circle-o"></i> Banned Email Setup </a></li>
                            <li class="{{ request()->is('Ganesh-Admin/email/create*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/email')}}" class=""><i class="fa fa-circle-o"></i> Email / Tel Setup</a></li>
                            <li class="{{ request()->is('Ganesh-Admin/Emailsenderinfo*') || request()->is('Ganesh-Admin/emailsenderinfo/create*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/Emailsenderinfo')}}" class=""><i class="fa fa-circle-o"></i> Email Sender Info</a></li>
                            </ul>
                        </li>

                        <li class="{{ request()->is('Ganesh-Admin/holidays*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/holidays')}}" class=""><i class="fa fa-circle-o"></i> Holidays</a></li>
                        <li class="{{ request()->is('Ganesh-Admin/branch*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/branch')}}" class=""><i class="fa fa-circle-o"></i> Branch Setup</a></li>
                        <li class="{{ request()->is('Ganesh-Admin/position*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/position')}}" class=""><i class="fa fa-circle-o"></i> Position Setup</a></li>
                        <li class="{{ request()->is('Ganesh-Admin/rules*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/rules')}}" class=""><i class="fa fa-circle-o"></i> Rules / Responsibility </a></li>
                        <li class="{{ request()->is('Ganesh-Admin/termsagreement*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/termsagreement')}}" class=""><i class="fa fa-circle-o"></i> Terms & Cond / Agreement </a></li>
                    </ul>
                </li>

                <li class="treeview {{ request()->is('Ganesh-Admin/states*') || request()->is('Ganesh-Admin/states/create*') || request()->is('Ganesh-Admin/taxations*') || request()->is('Ganesh-Admin/taxfederals/*') || request()->is('/Ganesh-Admin/taxfederals/create*') ? 'menu-open' : '' }}">
                        <a><i class="fa fa-circle-o"></i> <span> Type Of Authority </span> 
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu" style="{{ request()->is('Ganesh-Admin/states*') || request()->is('Ganesh-Admin/states/create*') || request()->is('Ganesh-Admin/taxations*') || request()->is('Ganesh-Admin/taxfederals/*') || request()->is('Ganesh-Admin/Ganesh-Admin/taxfederals/create*') ? 'display:block;' : '' }}">
                        <li class="{{ request()->is('Ganesh-Admin/taxfederals*') || request()->is('Ganesh-Admin/taxfederals/create*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/taxfederals')}}" class=""><i class="fa fa-circle-o"></i>Federal</a></li>
                          <li class="{{ request()->is('Ganesh-Admin/states*') || request()->is('Ganesh-Admin/taxations*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/states')}}" class=""><i class="fa fa-circle-o"></i>State</a></li> 
                          <li class="{{ request()->is('Ganesh-Admin/county*') || request()->is('Ganesh-Admin/county*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/county')}}" class=""><i class="fa fa-circle-o"></i>County</a></li> 
                          <li class="{{ request()->is('Ganesh-Admin/country*') || request()->is('Ganesh-Admin/taxstate*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/country')}}" class=""><i class="fa fa-circle-o"></i> Country / State / County</a></li>
                        </ul>
                    </li>
                        
                        <li class="{{ request()->is('Ganesh-Admin/product*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/product')}}" class=""><i class="fa fa-circle-o"></i> Product</a></li>
                        
                         <li class="treeview {{ request()->is('Ganesh-Admin/pricingCommercial*') || request()->is('Ganesh-Admin/personalmembership*') || request()->is('Ganesh-Admin/bothcomandper*') ? 'menu-open' : '' }}">
                        <a><i class="fa fa-circle-o"></i> <span>Pricing </span> 
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu" style="{{ request()->is('Ganesh-Admin/pricingCommercial*') || request()->is('Ganesh-Admin/personalmembership*') || request()->is('Ganesh-Admin/bothcomandper*') ? 'display:block;' : '' }}">
                           <li class="{{ request()->is('Ganesh-Admin/pricingCommercial*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/pricingCommercial')}}" class=""><i class="fa fa-circle-o"></i>Commercial</a></li>
                           <li class="{{ request()->is('Ganesh-Admin/personalmembership*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/personalmembership')}}" class=""><i class="fa fa-circle-o"></i>Personal</a></li> 
                           <li class="{{ request()->is('Ganesh-Admin/bothcomandper*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/bothcomandper')}}" class=""><i class="fa fa-circle-o"></i>Both (Com & Per)</a></li> 
                    
                           
                         
                        
                        </ul>
                    </li>
                        <li class="{{ request()->is('Ganesh-Admin/residentialLendor*') || request()->is('Ganesh-Admin/vendor*') || request()->is('Ganesh-Admin/bank*') || request()->is('Ganesh-Admin/employer*') ? 'active' : '' }}"><a href="{{route('residentialLendor.index')}}" class=""><i class="fa fa-circle-o"></i>Bank / Vendor / Other</a></li>
                        <li class="{{ request()->is('Ganesh-Admin/setup*') || request()->is('Ganesh-Admin/admin*') || request()->is('Ganesh-Admin/broker*') || request()->is('Ganesh-Admin/customer-setup*') || request()->is('Ganesh-Admin/employee-setup*') || request()->is('Ganesh-Admin/agencyagent*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/setup')}}" class=""><i class="fa fa-circle-o"></i> Login Form Setup</a></li>
                        <li class="{{ request()->is('Ganesh-Admin/appointment_worktype*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/appointment_worktype')}}" class=""><i class="fa fa-circle-o"></i>Appointment Work Type</a></li>
                        <li class="{{ request()->is('Ganesh-Admin/rating*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/rating')}}" class=""><i class="fa fa-circle-o"></i>Rating Companies</a></li>
                        <li class="{{ request()->is('Ganesh-Admin/forms*') || request()->is('Ganesh-Admin/form/Addforms*') || request()->is('Ganesh-Admin/Editforms*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/forms')}}" class=""><i class="fa fa-circle-o"></i>Agreement / Form / Ltr</a></li>
                        <li class="{{ request()->is('Ganesh-Admin/schedulesetup*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/schedulesetup')}}" class=""><i class="fa fa-circle-o"></i>Schedule </a></li>
                        <li class="{{ request()->is('Ganesh-Admin/generalsetting/2/edit*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/generalsetting/2/edit')}}" class=""><i class="fa fa-circle-o"></i>Class Code Setting</a></li>
                        <li class="{{ request()->is('Ganesh-Admin/servicetype*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/servicetype')}}" class=""><i class="fa fa-circle-o"></i>Type of Servic</a></li>
                        <!-- <li class="{{ request()->is('Ganesh-Admin/Timelogout*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/Timelogout')}}" class=""><i class="fa fa-circle-o"></i>Timer Log Out</a></li>
                        <li class="{{ request()->is('Ganesh-Admin/Bendemailsetup*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/Bendemailsetup')}}" class=""><i class="fa fa-circle-o"></i>Bend Email Setup</a></li> -->

                        <li class="treeview {{ request()->is('Ganesh-Admin/Timelogout*') || request()->is('Ganesh-Admin/Bendemailsetup*') || request()->is('Ganesh-Admin/ipaddress*')  ? 'menu-open' : '' }}">
                            <a>
                                <i class="fa fa-circle-o"></i> <span>Admin Only</span>
                                <span class="pull-right-container">
                                    <i class="fa fa-angle-left pull-right"></i>
                                </span>
                            </a>
                            <ul class="treeview-menu" style="{{ request()->is('Ganesh-Admin/Timelogout*') || request()->is('Ganesh-Admin/Bendemailsetup*') || request()->is('Ganesh-Admin/ipaddress*') ? 'display:block;' : '' }}">
                            <li class="{{ request()->is('Ganesh-Admin/Timelogout*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/Timelogout')}}" class=""><i class="fa fa-circle-o"></i>Timer Log Out</a></li>
                            <li class="{{ request()->is('Ganesh-Admin/Bendemailsetup*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/Bendemailsetup')}}" class=""><i class="fa fa-circle-o"></i>Bend Email Setup</a></li>
                            <li class="{{ request()->is('Ganesh-Admin/ipaddress*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/ipaddress')}}" class=""><i class="fa fa-circle-o"></i>Add IP Address</a></li>
                            </ul>
                        </li>
                        <li class="treeview {{ request()->is('Ganesh-Admin/wccode*') ? 'menu-open' : '' }}">
                            <a>
                                <i class="fa fa-circle-o"></i> <span>Other</span>
                                <span class="pull-right-container">
                                    <i class="fa fa-angle-left pull-right"></i>
                                </span>
                            </a>
                            <ul class="treeview-menu" style="{{ request()->is('Ganesh-Admin/wccode*') ? 'display:block;' : '' }}">
                                <li class="{{ request()->is('Ganesh-Admin/wccode*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/wccode')}}" class=""><i class="fa fa-circle-o"></i>WC Code</a></li>
                            </ul>
                        </li>
                        
                    </ul>
                </li>



             <li class="treeview {{ request()->is('Ganesh-Admin/accountcode*') || request()->is('insurance-history') || request()->is('member-history') || request()->is('agent-history') || request()->is('Ganesh-Admin/insurancehistory*') || request()->is('Ganesh-Admin/agenthistory*') || request()->is('Ganesh-Admin/memberhistory*') || request()->is('Ganesh-Admin/generalledger*') || request()->is('Ganesh-Admin/report*') ? 'menu-open' : '' }}">
                    <a href="#">
                        <i class="fa fa-inbox fa-bak"></i> <span>Report</span>

                    <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>
                    </span>
                    </a>
			        <ul class="treeview-menu" style="{{ request()->is('Ganesh-Admin/accountcode*') || request()->is('insurance-history') || request()->is('member-history') || request()->is('agent-history') || request()->is('Ganesh-Admin/insurancehistory*') || request()->is('Ganesh-Admin/agenthistory*') || request()->is('Ganesh-Admin/memberhistory*') || request()->is('Ganesh-Admin/generalledger*') || request()->is('Ganesh-Admin/report*') ? 'display:block;' : '' }}">
                        

                        <li class="treeview {{ request()->is('Ganesh-Admin/accountcode*') || request()->is('insurance-history') || request()->is('member-history') || request()->is('agent-history') || request()->is('Ganesh-Admin/insurancehistory*') || request()->is('Ganesh-Admin/agenthistory*') || request()->is('Ganesh-Admin/memberhistory*') ? 'menu-open' : '' }}">
                        <a><i class="fa fa-circle-o"></i> <span>History</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu" style="{{ request()->is('Ganesh-Admin/insurancehistory*') || request()->is('insurance-history') || request()->is('member-history') || request()->is('agent-history') || request()->is('Ganesh-Admin/agenthistory*') || request()->is('Ganesh-Admin/memberhistory*')  ? 'display:block;' : '' }}">
                          <li class="{{ request()->is('Ganesh-Admin/insurancehistory*') || request()->is('insurance-history') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/insurancehistory')}}" class=""><i class="fa fa-circle-o"></i> Insurance Company History</a></li>
                          <li class="{{ request()->is('Ganesh-Admin/agenthistory*') || request()->is('agent-history') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/agenthistory')}}" class=""><i class="fa fa-circle-o"></i> Agent History</a></li>
                          <li class="{{ request()->is('Ganesh-Admin/memberhistory*') || request()->is('member-history') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/memberhistory')}}" class=""><i class="fa fa-circle-o"></i> Member History</a></li>
                        </ul>
                        </li>

                       
			        </ul>
			    </li>

            <li class="treeview ">
            <a href="#">
                <i class="fa-bak fa fa-user"></i> <span>Database</span>

                <span class="pull-right-container">
                    <i class="fa fa-angle-left pull-right"></i>
                </span>
            </a>
           
            </li>
            <li class="treeview {{ request()->is('Ganesh-Admin/contact*') || request()->is('Ganesh-Admin/complaint*') ? 'menu-open' : '' }}">
                <a href="#">
                    <i class="fa fa-inbox fa-bak"></i> <span>Inquiry / Support</span>

                    <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu" style="{{ request()->is('Ganesh-Admin/contact*') ? 'display:block;' : '' }}">
                    <li class="{{ request()->is('Ganesh-Admin/contact*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/contact')}}" class=""><i class="fa fa-circle-o"></i> Contact Us</a></li>
                    <li class="{{ request()->is('Ganesh-Admin/complaint*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/complaint')}}" class=""><i class="fa fa-circle-o"></i> Complaint </a></li>
                    <li><a href='#' class=""><i class="fa fa-circle-o"></i> Support</a></li>
                </ul>

            </li>
            <li class="treeview {{ request()->is('Ganesh-Admin/howtodo*') ? 'menu-open' : '' }}">
                <a href="#">
                    <i class="fa-bak fa fa-user"></i> <span>Info</span>

                    <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu" style="{{ request()->is('Ganesh-Admin/howtodo*') ? 'display:block;' : '' }}">
                  
                    <li class="{{ request()->is('Ganesh-Admin/howtodo*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/howtodo')}}" class=""><i class="fa fa-circle-o"></i>How - To - Do</a></li>
                    
                </ul>
            </li>
            <li class="treeview {{ request()->is('Ganesh-Admin/Homepagedate*') || request()->is('Ganesh-Admin/startdate*') || request()->is('Ganesh-Admin/rnd*')|| request()->is('Ganesh-Admin/Referance*') || request()->is('Ganesh-Admin/backup*') || request()->is('Ganesh-Admin/cronjob*') ? 'menu-open' : '' }}">
                <a href="#">
                    <i class="fa fa-inbox fa-bak"></i> <span>Other</span>

                    <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu" style="{{ request()->is('Ganesh-Admin/Homepagedate*') || request()->is('Ganesh-Admin/startdate*') || request()->is('Ganesh-Admin/rnd*') || request()->is('Ganesh-Admin/Referance*') || request()->is('Ganesh-Admin/backup*') || request()->is('Ganesh-Admin/cronjob*') ? 'display:block;' : '' }}">
                    <li class="{{ request()->is('Ganesh-Admin/Referance*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/Referance')}}" class=""><i class="fa fa-circle-o"></i>Referance</a></li>
                    <li class="{{ request()->is('Ganesh-Admin/rnd*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/rnd')}}" class=""><i class="fa fa-circle-o"></i>R & D</a></li>
                    <li  class="{{ request()->is('Ganesh-Admin/Homepagedate*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/Homepagedate')}}" class=""><i class="fa fa-genderless"></i>Home Page Date</a></li>
                    <li  class="{{ request()->is('Ganesh-Admin/startdate*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/startdate')}}" class=""><i class="fa fa-genderless"></i>System Date</a></li>
                    <li class="{{ request()->is('Ganesh-Admin/cronjob*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/cronjob')}}" class=""><i class="fa fa-circle-o"></i>Cron Job</a></li>
                    <li class="{{ request()->is('Ganesh-Admin/backup*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/backup')}}" class=""><i class="fa fa-circle-o"></i>Back Up</a></li>
                </ul>
            </li>

            <li class="treeview {{ request()->is('Ganesh-Admin/tempcomplaint*') || request()->is('Ganesh-Admin/tempcontact*') ? 'menu-open' : '' }}">
                <a href="#">
                    <i class="fa fa-inbox fa-bak"></i> <span>Temp Data</span>

                    <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu" style="{{ request()->is('Ganesh-Admin/tempcomplaint*') || request()->is('Ganesh-Admin/tempcontact*') ? 'display:block;' : '' }}">
                    <li class="{{ request()->is('Ganesh-Admin/tempcomplaint*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/tempcomplaint')}}" class=""><i class="fa fa-circle-o"></i>Complaint</a></li>
                    <li class="{{ request()->is('Ganesh-Admin/tempcontact*') ? 'active' : '' }}"><a href="{{url('/Ganesh-Admin/tempcontact')}}" class=""><i class="fa fa-circle-o"></i>Contact Us</a></li>
                    
                </ul>
            </li>

            <li><a href="{{url('/Ganesh-Admin/login')}}" onclick="event.preventDefault();document.getElementById('logout-form').submit();"><i class="fa fa-bak fa-sign-out"></i><span>Logout</span></a></li>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">{{ csrf_field() }}</form>
            </li>
        </ul>
    </section>
    <!-- /.sidebar -->
</aside>

<script>
    var selector = '.nav li';

    /*$(selector).on('click', function(){
     $(selector).removeClass('active');
     $(this).addClass('active');
     });*/
// for sidebar menu entirely but not cover treeview
    var url = window.location;
    $('ul.sidebar-menu a').filter(function () {
        return this.href == url;
    }).addClass('active');
</script>

<!-- @if(isset($sessionLifetime))
    <div id="sessionExpiryModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="sessionExpiryModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header" style="text-align: center;  position: relative;justify-content: unset;">
                    <span class="modal-icon">&#x1F6A8;</span> Replace this with your desired icon -->
                    <!-- <h4 class="modal-title" id="sessionExpiryModalLabel" style="margin: 0 auto;">Session Expiration Warning</h4>
                    <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close" >
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div> -->
                <!-- <div class="modal-body"> -->
                    <!-- <p style="text-align: center;">
                        For your security, this session will expire in <strong id="timer">{{ $sessionLifetime }}</strong> due to inactivity.
                        If you want to extend your session, please select the 'Continue' button.
                        If you select the 'Log Out' button or do not respond, your session will automatically close.
                    </p> -->
                <!-- </div> -->
                <!-- <div class="modal-footer" style=" display: flex; flex-wrap: wrap; justify-content: center;"> -->
                   <!-- <a href="{{url('/Ganesh-Admin/dashboard')}}"> <button type="button" class="btn btn-primary" id="continueButton" data-dismiss="modal" style="padding: 6px 6px !important;border-radius: 5px !important;margin-right: 10px !important;">Continue</button></a> -->
                    <!-- <a href="{{url('/Ganesh-Admin/login')}}"><button type="button" class="btn btn-danger" style="border-radius: 5px !important; height: 33px;display: flex; justify-content: center; align-items: center;" >Log Out</button></a> -->
                <!-- </div>
            </div>
        </div>
    </div> -->
@php
    $timer = DB::table('Timer_Log_out')->where('type', 'Adminpanel')->value('time'); 
    list($h,$m) = explode(":", $timer);
    $totalMilliseconds = (($h*3600)+($m*60))*1000;
@endphp

<!-- HTML modal + countdown -->
<div class="modal fade" id="newmyModals" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" style="margin-left: 386px;">Session Timeout Warning</h5>
        <button type="button" class="close" data-dismiss="modal" style="margin-left: auto;">&times;</button>
      </div>
      <div class="modal-body text-center">
        <div id="countdownDisplay" style="display:none; background-color:rgba(255,0,0,0.7); color:white; padding:10px; font-size:16px; border-radius:4px; width: 770px;">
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
        window.location.href = "{{ route('logout') }}";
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
<!-- @endif -->

<!-- END LEFT SIDEBAR -->
<div class="content-wrapper">