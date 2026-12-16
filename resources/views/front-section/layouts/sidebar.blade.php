<aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
      <!-- Sidebar user panel -->
      <!-- sidebar menu: : style can be found in sidebar.less -->
      <ul class="sidebar-menu" data-widget="tree">
       <!-- <li class="header">MAIN NAVIGATION</li>-->
        <li><a href='{{url('/Ganesh-Admin/dashboard')}}' class="dashboard"><i class="fa fa-bak fa-home"></i><span>Dashboard</span></a></li>
        <li class=""><a href='{{url('/Ganesh-Admin/profile')}}' class="profile"><i class="fa fa-bak fa-user-circle-o"></i><span>Admin Profile</span></a></li>
        <li class="treeview">
          <a href="#">
            <i class="fa fa-bak fa-users"></i>
            <span>Employee / User</span>
            
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="{{url('/Ganesh-Admin/hiring/')}}"><i class="fa fa-circle-o"></i> Hiring</a></li>
            <li><a href="{{url('/Ganesh-Admin/applyemployee/')}}"><i class="fa fa-circle-o"></i> Employment</a></li>
            <li><a href="{{url('/Ganesh-Admin/employee/create')}}"><i class="fa fa-circle-o"></i> Add Employee / User</a></li>
            <li><a href="{{url('/Ganesh-Admin/employee')}}"><i class="fa fa-circle-o"></i> View/Edit Employee</a></li>
            
          </ul>
        </li>
      
        <li class="treeview">
          <a href="#">
            <i class="fa fa-bak fa-building"></i>
            <span>Insurance Company</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
           <li><a href='{{url('/Ganesh-Admin/insurance/create')}}' class=""><i class="fa fa-circle-o"></i> Add Insurance Co</a></li>
           <li><a href='{{url('/Ganesh-Admin/insurance')}}' class=""><i class="fa fa-circle-o"></i> View / Edit Insurance Co</a></li>
          </ul>
        </li>
        <li class="treeview">
          <a href="#">
            <i class="fa fa-bak fa-user-secret"></i>
            <span> Agent / Broker</span>
            
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href='{{url('/Ganesh-Admin/agent/create')}}' class=""><i class="fa fa-circle-o"></i> Add New Agent / Broker</a></li>
			<li><a href='{{url('/Ganesh-Admin/agent')}}' class=""><i class="fa fa-circle-o"></i> View / Edit Agent / Broker</a></li>
          </ul>
        </li>
        
        <li class="treeview">
          <a href="#">
            <i class="fa-bak fa fa-user"></i> <span>Customer</span>
            
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href='{{url('/Ganesh-Admin/customer/create')}}' class=""><i class="fa fa-circle-o"></i> Add Customer</a></li>
            <li><a href='{{url('/Ganesh-Admin/customer')}}' class=""><i class="fa fa-circle-o"></i> View / Edit Customer</a></li>
            <li><a href='#' class=""><i class="fa fa-circle-o"></i> Customer History</a></li>
          </ul>
        </li>
        
        <li class="treeview">
          <a href="#">
            <i class="fa-bak fa fa-user"></i> <span>Task</span>
            
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href='{{url('/Ganesh-Admin/admintask/create')}}' class=""><i class="fa fa-circle-o"></i> Add Task</a></li>
            <li><a href='{{url('/Ganesh-Admin/admintask')}}' class=""><i class="fa fa-circle-o"></i> View / Edit Task</a></li>
          </ul>
        </li>
        
        <li class="treeview">
          <a href="#">
            <i class="fa-bak fa fa-user"></i> <span>Info</span>
            
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href='{{url('/Ganesh-Admin/howtodo/create')}}' class=""><i class="fa fa-circle-o"></i> Add</a></li>
            <li><a href='{{url('/Ganesh-Admin/howtodo')}}' class=""><i class="fa fa-circle-o"></i> View / Edit</a></li>
          </ul>
        </li>
        
        <li class="treeview">
          <a href="#">
            <i class="fa fa-quote-left fa-bak"></i> <span>Insurance Policy</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
              			  <li><a href='{{url('/Ganesh-Admin/quote')}}' class=""><i class="fa fa-circle-o"></i> Insurance Quote</a></li>
              <li><a href="#"><i class="fa fa-circle-o"></i> Insurance Policy</a></li>

          </ul>
        </li>
       
         <li class="treeview">
          <a href="#">
            <i class="fa fa-inbox fa-bak"></i> <span>Marketing Tools</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href='{{url('/Ganesh-Admin/advertise/create')}}' class=""><i class="fa fa-circle-o"></i> Add Advertisement</a></li>
            <li><a href='{{url('/Ganesh-Admin/advertise')}}' class=""><i class="fa fa-circle-o"></i> View / Edit Advertisement</a></li>
          </ul>
        </li>
       
        <li class="treeview">
          <a href="#">
            <i class="fa fa-inbox fa-bak"></i> <span>Setup</span>
            
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
        <!--<li><a href='{{url('/VARR-Admin/otherpage')}}' class=""> Position Setup </a></li>
									<li><a href='{{url('/VARR-Admin/control')}}' class="">Control Number</a></li>-->
									<li><a href='{{url('/Ganesh-Admin/setup')}}' class=""><i class="fa fa-circle-o"></i> Login Form Setup</a></li>
                                    
                                    <li class="treeview">
          <a href="#">
           <i class="fa fa-circle-o"></i> <span>Product</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href='{{url('/Ganesh-Admin/product')}}' class=""><i class="fa fa-circle-o"></i> New Insurance Product</a></li>
          </ul>
        </li>
                                   
                                   
                                    <li><a href='{{url('/Ganesh-Admin/message')}}' class=""><i class="fa fa-circle-o"></i> Message</a></li>
                                    
                                    <li><a href='{{url('/Ganesh-Admin/taxstate')}}' class=""><i class="fa fa-circle-o"></i> State / County Setup </a></li>
                                    <!--<li><a href='{{url('/VARR-Admin/adminupload')}}' class=""> Upload </a></li>-->
                                    
                                    <li><a href='{{url('/Ganesh-Admin/task')}}' class=""><i class="fa fa-circle-o"></i> Task</a></li>
                                    <li><a href='{{url('/Ganesh-Admin/taxfederal')}}' class=""><i class="fa fa-circle-o"></i> Taxation Setup</a></li>
                                    <li><a href='{{url('/Ganesh-Admin/rules')}}' class=""><i class="fa fa-circle-o"></i> Rules / Responisibilty </a></li>
                                     <li><a href='{{url('/Ganesh-Admin/upload')}}' class=""><i class="fa fa-circle-o"></i> Upload </a></li>
                                     <li><a href='{{url('/Ganesh-Admin/whoweare')}}' class=""><i class="fa fa-circle-o"></i> Who We Are</a></li>
          </ul>
          
           
        </li>
       
        <li><a href="#"><i class="fa fa-bak fa-pie-chart"></i><span>Report</span></a></li>
         <li class="treeview">
          <a href="#">
            <i class="fa fa-inbox fa-bak"></i> <span>Inquiry / Support</span>
            
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href='{{url('/Ganesh-Admin/contact')}}' class=""><i class="fa fa-circle-o"></i> Contact Us</a></li>
            <li><a href='{{url('/Ganesh-Admin/contact')}}' class=""><i class="fa fa-circle-o"></i> Support</a></li>
          </ul>
        </li>
       <li><a href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();"><i class="fa fa-bak fa-sign-out"></i><span>Logout</span></a></li>
         <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">{{ csrf_field() }}</form>
						</li>
      </ul>
    </section>
    <!-- /.sidebar -->
  </aside>

		<!-- END LEFT SIDEBAR -->
		<div class="content-wrapper">