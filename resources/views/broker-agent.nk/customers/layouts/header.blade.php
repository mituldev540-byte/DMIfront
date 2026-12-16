<?php
date_default_timezone_set('Asia/Calcutta'); 
$ip_address=$_SERVER['REMOTE_ADDR'];
$geopluginURL='http://www.geoplugin.net/php.gp?ip='.$ip_address;
$addrDetailsArr = unserialize(file_get_contents($geopluginURL));


$ccountry1 = $addrDetailsArr['geoplugin_timezone'];

if($ccountry1 !=''){
$ccountry = $addrDetailsArr['geoplugin_timezone'];
}else{
   $ccountry = "America/New_York";
}
date_default_timezone_set($ccountry);
$time =date_default_timezone_get();

if($addrDetailsArr['geoplugin_currencyCode'] == 'INR'){
   $ctimezone = '(IND-IST)';
}else if($addrDetailsArr['geoplugin_currencyCode'] == 'USD'){
   $ctimezone = '(US-EST)';
}else{
   $ctimezone = '(US-EST)';
}

?>
<script>
   function changeTimezone(date, ianatz) {
     var invdate = new Date(date.toLocaleString('en-US', {
       timeZone: ianatz
    }));
     var diff = date.getTime() - invdate.getTime();
   return new Date(date.getTime() - diff); // needs to substract
}
function display_ct6() { 
   var here = new Date();
   var there = changeTimezone(here, "<?php echo $time;?>");
   var x = there
   //alert($(x.getMinutes()).length);
   var ampm = x.getHours( ) >= 12 ? ' PM' : ' AM';
   hours = x.getHours( ) % 12;
   hours = hours ? hours : 12;
   var countmin=x.getMinutes();
   var countsec=x.getSeconds();
   if(countsec>9)
   {
      second=x.getSeconds();
   }
   else
   {
      second='0'+x.getSeconds(); 
   }
   if(countmin>9)
   {
      minute=x.getMinutes();
   }
   else
   {
      minute='0'+x.getMinutes(); 
   }
   if(hours>9)
   {
      hour=hours;
   }
   else
   {
      hour='0'+hours; 
   }
   x1 = hour + ":" +  minute + ":" +  second + " " + ampm;
   document.getElementById('divUsa').innerHTML = x1;
   display_c6();
}
function display_c6(){
   var refresh=5; // Refresh rate in milli seconds
   mytime=setTimeout('display_ct6()',refresh)
}
display_c6()
</script>
<style>
.carousel-inner>.item>a>img, .carousel-inner>.item>img, .img-responsive, .thumbnail a>img, .thumbnail>img {
    display: block;
    max-width: 100%;
    height: auto;
}
.panel .panel-heading .panel-title{
    color: #6c757d!important;
}
.panel .panel-body{
    padding: 5px!important;
}
    .dashboardname {
    background: #fff;
    border-radius: 5px;
    text-align: center;
    margin-top: 14px;
    /* font-size: 30px; */
    font-weight: bold;
    padding: 3px 0px 10px;
}
.panel{
    background-color: #e7e7e7 !important;
}
.logo1 {
    width: 80%;
    padding: 0 !important;
}
.logo1 {
    background: #fff;
    display: inline-block;
    padding: 10px;
    margin-top: 14px;
}
#navbar-menu{
    display:flex;
}
</style>
<style>
.modal-header{
        padding: 5px !important;
}
@media only screen and (max-width: 420px){
    .navbar-static-top{
        Height:100%;
    }
    .main-header .sidebar-toggle{
        float:inherit !important;
    }
    .col-md-1{
        width:100% !important;
    }
    .div_1{
        padding-right:15px !important;
    }
    .main-sidebar {
    padding-top: 328px !important;
}
.panel-body {
    margin-top: 220px !important;
}
}


@media only screen and (min-width: 421px) and (max-width: 768px){
    .navbar-static-top{
        Height:100%;
    }
    .main-header .sidebar-toggle{
        float:inherit !important;
    }
    .col-md-1{
        width:100% !important;
    }
    .div_1{
        padding-right:15px !important;
    }
.panel-body {
    margin-top: 140px !important;
}
}
@media only screen and (min-width: 769px) and (max-width: 1024px){
.div_tog{
    display:none;
}
.div_custom_menu{
        width: 41.5% !important;
}
.md-card-header{
    width:55% !important;
}
.box-title{
     width:100% !important;
     font-size: 15px !important;
}
.main-header .navbar-custom-menu, .main-header .navbar-right{
    float: right !important;
}
}
.main-header .navbar-custom-menu, .main-header .navbar-right{
    float: inherit !important;
}
.navbar-custom-menu{
width:100% !Important;
    
}


	#searchName{
		border-radius:15px 0px 0px 15px;
	}
	.btn-action-header{
		border-radius:0 15px 15px 0px;
		width:30% !important;
	}
.dropdown-menu{
		box-shadow:0 0 20px 0 rgb(0 0 0 / 64%);
	}
	.navbar-nav .dropdown-menu{
		border-top:none !important;
	}
	.box_crd{
		background:#e0f3ff;
	}
	.crd{
		border:none !important;
	}
	.crd:hover {
		background: #fff !important;
	}
    .user-dropdown{
        padding: 0 !important;
    }
    .dashboardname {
    background: #fff;
    border-radius: 5px;
    text-align: center;
    margin-top: 14px;
    /* font-size: 30px; */
    font-weight: bold;
    padding: 3px 0px 10px;
}
#searchList {
    margin: 80px 0px 0px -150px;
    padding: 0px 0px;
    list-style-type: none;
    max-height: 200px;
    overflow: auto;
    position: absolute;
    width: 435px;
    top: 0;
    z-index: 9999999;
}
.form-control {
    color: #000000;
    font-size: 14px;
    height: 34px !important;
    padding-left: 7px !important;
}
.btn-action-header{
    width: 60%;
    margin-left: 1px !important;
}
.searchboxmain{
    display: flex;
    float: left;
    justify-content: space-between;
    align-items: center;
}
    .top_date_time{
        background: #fff;
    border-radius: 5px;
    margin: 10px 10px;
    color: #000; padding:5px!important;
    width: 20% !important;
    }
    .top_date span, .top_time span, .top_day span {
    font-size: 13px;
    color: #000;
    vertical-align: top;
   font-family: 'Lato', sans-serif;
}
.top_date, .top_time, .top_day{padding:0!important;}
.top_company.top-company-name-bg {
    background: #fff;
    border-radius: 5px;
    margin: 20px 0;
    padding: 0;
    width: 100% !important;
}
.top_company {
    float: left;
    margin: 34px 0 0 0;
}
.top_company {
    display: block;
}
.top_company.top-company-name-bg{margin-right:10px;}
.top_company.top-company-name-bg h3 {
    margin: 0;
    color: #fff;
    background: #12186b;
    padding: 10px;
    border-radius: 5px 5px 0 0px;
    font-size: 18px;
    min-width: 230px;
    text-align: center;
}
.top_company.top-company-name-bg p {
    color: #000;
    padding-left: 0;
    padding: 10px;
    text-align: center;
    display: block;
    font-size: 18px;
}
.adminlinks{margin:7px 10px; width:100%; text-align:center; display:block;}
.skin-blue .main-header .navbar .nav>li>a:hover, .skin-blue .main-header .navbar .nav>li>a:active, .skin-blue .main-header .navbar .nav>li>a:focus, .skin-blue .main-header .navbar .nav .open>a, .skin-blue .main-header .navbar .nav .open>a:hover, .skin-blue .main-header .navbar .nav .open>a:focus, .skin-blue .main-header .navbar .nav>.active>a{
    background:none!important; color:#000!important;
}
.skin-blue .content-header {
    background: #dae8f9!important;
    border-top: 2px solid #fff;
    text-align: center; color:#222!important;
    color: #fff;
}
.navbar-static-top{
    /*display: flex;*/
    /*align-items: center;*/    
}
.main-header .sidebar-toggle{
    margin-top: 0px;
}
.logo1{
    width: 80%;
    padding: 0 !important;
    
}
#fat-menu{
    padding: 0px !important;
}
#fat-menu .user-dropdown:hover{
          background: #367fa9 !important;
    color: #f6f6f6 !important;
   
}
.navbar-nav > li > a > span{
        font-size: 17px !important;
}
.navbar-nav > li > a > i{
    font-size: 15px!important;
}
#fat-menu .user-dropdown{
    padding-top: 5px !important;
    padding-bottom: 10px !important;
    color: white !important;
    margin-top: 5px;
    background: #329bd7;
    margin-bottom: 5px;
    padding-left: 10px !important;
    padding-right: 10px !important;
}
.crd {
    text-align: center !important;
    height: 75px;
    padding: 9px 5px !important;
    font-size: 10px !important;
    color: #000 !important;
    border: 1px solid #a0bed0;
}
.box_crd {
    width: 302px;
    height: auto;
    margin: 0px !important;
    padding: 0px !important;
    background: #f1faff;
}
.nav-ul-list{
    /*display: flex;*/
    /*align-items: center;*/
}
.top_date_time{
    padding: 5px 15px !important;
}
/*.bell-icon-bg{
    background: transparent;
        border-radius: 5px;
    border: 1px solid white;
}*/
.bell-icon-bg{
    padding: 10px 10px !important;
}
#searchList li {
    border-bottom: 2px solid #025b90;
    background: #ff8c40;
    cursor: pointer;
}
#searchList li:hover {
    background: #dc6d23;
}
#searchList li a span.bgcolors {
    background: linear-gradient(to bottom, #b3dced 0%,#29b8e5 50%,#bce0ee 100%) !important;
    padding: 6px 0px;
    text-align: center;
    display: block;
    font-size: 20px;
    font-weight: bold;
    float: left;
    width: 60px;
    height: 75px;
}
#searchList li a span.clientalign {
    /* display: flex; */
    display: block;
    width: 130px;
    float: left;
    line-height: 15px;
    padding: 4px 0px;
    flex-direction: row;
    justify-content: flex-start;
    align-items: center;
    align-content: center;
    min-height: 75px;
    background: #038ee0;
    margin-left: 0;
    padding-left: 5px;
}
#searchList li a span.entityname {
    /* display: flex; */
    display: contents;
    float: left;
    line-height: 15px;
    padding: 4px 0px;
    font-size: 13.5px;
    flex-direction: row;
    justify-content: flex-start;
    align-items: center;
    align-content: center;
    min-height: 38px;
    margin-left: 10px;
}
#searchList li a {
    padding: 0px 10px 0px 0px;
    display: block;
    color: #fff!important;
    min-height: 40px;
}
.entityname p{
    margin: 0;
    padding: 5px 0 5px 196px;
}
span#modal_center {
    margin: 0px;
}
 .modal-header {
    border-bottom-color: #caa335 !important;
    background: #ffe97d !important;
    color: #000 !important;
    border-bottom: 2px solid #062492!important;
}
.modal-title{
    text-align: center!important;
}
.navbar-nav{
    margin: 0px 0px !important;
}
.top_date i, .top_time i, .top_day i{
    color:#000 !important;
}
/*.main-header .navbar-custom-menu, .main-header .navbar-right{
    float: none !important;
}*/
.top_date_time{
    background:#fff !important;
}
.table>thead:first-child>tr:first-child>th {
        background-color: #ffff99 !important;
        font-size: 16px;
    }

    .table>tbody>tr>td, .table>tfoot>tr>td, .table>thead>tr>td {
        font-size: 15px;
        padding: 5px;
    }
    .modal-body {
        display: inline-block !important;
    }
    .navbar-nav>li>a{
        width:100% !important;
    }
    #fat-menu .user-dropdown {
    padding-top: 10px !important;
    padding-bottom: 10px !important;
    color: white !important;
    margin-top: 5px;
    background: #329bd7;
    margin-bottom: 5px;
    padding-left: 10px !important;
    padding-right: 10px !important;
}
#wrapper #sidebar-nav, #wrapper .main {
    padding-top: 65px !important;
}
.main-content{
    padding:0px !important;
}
.container-fluid{
    padding:0px !important;
}
.panel .panel-heading{
    background: #fafbfc!important;
    color: #6c757d!important;
    padding: 11px!important;
   
}
.nav-tabs {
    padding: 4px 12px 10px 12px;
    border: 1px solid #3598dc;
    background: #e0f1fd;
}
.nav-tabs > li > a:first-child {
    margin: 4px 2px 0 2px;
    background: #FFF;
}
.nav-tabs > li.active > a, .nav-tabs > li.active > a:hover, .nav-tabs > li.active > a:focus {
    background-color: #075387;
}
.tab-content{
    margin: 0px 0 0 0 !Important;
}
.tab-pane{
    background:#fff !important;
    padding: 10px 10px 10px 10px
}
.form-tab-title {
    width: 75% !important;
    margin-left: 12% !important;
    margin-bottom: 15px!important;
}
.form-control, .form-control-insu {
    border: 2px solid #29abe2;
    color: #000;
    -moz-box-shadow: 0px 1px 2px 0 rgba(0, 0, 0, 0.1);
    -webkit-box-shadow: 0px 1px 2px 0 rgb(0 0 0 / 10%);
    box-shadow: 0px 1px 2px 0 rgb(0 0 0 / 10%);
    border-color: #29abe2;
    background-color: #FFF;
    font-size: 16px;
    height: 36px;
    padding: 0px 12px;
    border-radius: 0;
}
.form-tab{
    margin-bottom: 5px!important;
}
.form-tab label {
    padding: 5px 0 !important;
}
h1, h2, h3, h4, h5, h6, .h1, .h2, .h3, .h4, .h5, .h6 {
    font-family: 'Source Sans Pro',sans-serif!important;
}
.form-tab-title h4 {
    font-size: 20px;
    color: #103b68;
    padding: 5px 0;
    margin: 0;
    text-align: center;
    border: 2px solid #103b68;
    font-weight: 600;
}
.btn-success{
    border-radius: 0px !important;
    font-size: 16px;
    font-weight: bold;
    color: #111;
    background: #14b3ff !important;
    margin-bottom: 20px;
    text-align: center;
    border-top: 1px solid #03876b !important;
    border-left: 1px solid #03876b !important;
    border-right: 1px solid #03876b !important;
    border-bottom: 2px solid #03876b !important;
}
.btn-danger{
    border-radius: 0px !important;
    font-size: 16px;
    font-weight: bold;
    color: #111;
    background: #e77e22 !important;
    margin-bottom: 20px;
    text-align: center;
    border-top: 1px solid #be5d09 !important;
    border-left: 1px solid #be5d09 !important;
    border-right: 1px solid #be5d09 !important;
    border-bottom: 2px solid #be5d09 !important;
}
.panel .panel-heading .panel-title{
    text-align:center;
}
</style>
<?php 
//        $taskall = DB::table('tasks')->where('status', '!=',3)->where('checked', '=',0)->orderBy('created_at','desc')->get(); 
//        echo"<pre>";print_r($taskall);die;
        $task = DB::table('tasks')->orderBy('priority','desc')->get(); 
        $emp1= DB::table('employees')->where('fname','!=','')->get();
    
     ?>
		<nav class="navbar navbar-default navbar-fixed-top">
			<div class="brand">
				<a href='{{url('/employee/employeedashboard')}}'><img src="{{URL::asset('public/employee/img/logo.png')}}" alt="" class="img-responsive logo"></a>
			</div>
			<div class="container-fluid">
				<div class="navbar-btn">
					<button type="button" class="btn-toggle-fullwidth"><i class="lnr lnr-menu"></i></button>
				</div>
				
				<div id="navbar-menu">
					<div class="col-md-4 col-sm-5">
			        <div class="dashboardname" style="display:none;">
			        <a href="http://dmi.localhost/live/Ganesh/dashboard" class="logo1"><img src="https://domyinsurance.com/live/public/admincss/img/DoMy-Insurance-02.png" alt="" class="img-responsive"></a>
			    </div>
			        <div class="top_company top-company-name-bg" style="margin: 7px 0;">
			            <h3>{{Auth::user()->businesstype}}</h3>
			            <p style="margin-bottom: 0px;padding: 5px;">@if(Auth::user()->typename)<?php echo e(ucfirst(Auth::user()->typename)); ?> @endif<?php echo e(Auth::user()->fname); ?> <?php echo e(Auth::user()->lname); ?></p>
		           </div>
			    
			    
			</div>
			        	<div class="col-md-3  col-sm-3 col-xs-12 div_1" style="padding-right:0px;">
					        <ul class="nav navbar-nav navbar-right" style="
    width: 100%;
">
						<li style="margin-right:16px;width: 90%;">
							<a href="#" class="top_date_time">
							<span class="top_date"><i class="fa fa-calendar"></i> <span>{{ date('M. d, Y')}}</span></span>
							<span class="top_day"><i class="fa fa-calendar-o"></i></i> <span><?php echo date('l'); ?> </span></span>
							<span class="top_time"><i class="fa fa-clock-o"></i> <span id="divUsa"> </span> <span> <?=$ctimezone?> </span></span>
							</a>
							
						</li>

					</ul>
					    </div>
					    	<div class="col-md-6 col-sm-6 div_custom_menu">
					    	    <div class="col-sm-12" style="padding:0px !important;">
					    	    <div class="col-sm-2" style="padding:0px !important;">
					    	         <ul class="nav navbar-nav navbar-right" style="width:100% !important;">
					    	    <li  class="dropdown" style="border:1px solid #fff;border-radius:5px;padding: 5px 12px;margin-top: 20px;margin-left:0px;height:25px"> 
			        
			        		<a href="#" class="dropdown-toggle bell-icon-bg" id="drop3" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false" style="top:-14px"><i class="fa fa-bell" style="margin:0px;" aria-hidden="true"></i></a>
			        		<ul class="dropdown-menu box_crd" aria-labelledby="drop3"> 
			        		    <div class="form-inline">
			        		        <a href="#">
			        		            <div class="col-sm-4 crd" data-toggle="modal" data-target="#myModalcustomershseet">
			        		            <img style="height: 90%;width: 70px;" src="https://financialservicecenter.net/public/frontcss/images/Conversation.png">
			        		            </div>
			        		        </a>
			        		        <a href="#"><div class="col-sm-4 crd" data-toggle="modal" data-target="#myModalnotes">
			        		           <img style="height: 100%;width: 70px;" src="https://financialservicecenter.net/public/frontcss/images/Note.png">
			        		        </div> </a>
			        		        <a href="#"><div class="col-sm-4 crd" data-toggle="modal" data-target="#mytask1">
			        		            <img style="height: 100%;width: 70px;" src="https://financialservicecenter.net/public/frontcss/images/Task.png">
			        		        </div></a>
                    		        <a href="#"><div class="col-sm-4 crd" data-toggle="modal" data-target="#">
                    		            <img style="height: 100%;width: 70px;" src="{{url('/public/MessageImages/Message-DMI-Header-Icon.png')}}">
                    		        </div></a>
                                    <a href="{{route('memberfaq.index')}}"><div class="col-sm-4 crd" data-toggle="modal" data-target="#">
                    		            <img style="height: 100%;width: 70px;" src="https://financialservicecenter.net/public/frontcss/images/FAQ.png">
                    		        </div></a>
                    		         <!--<a href="https://domyinsurance.com/live/employee/howtodos">
                                    <div class="col-sm-4 crd">
			                              <img style="height: 100%;" src="https://financialservicecenter.net/public/frontcss/images/Howtodo.png">
        			                </div> </a>
        			                <a href="#"><div class="col-sm-4 crd">
        			                    <img style="height: 100%;" src="https://financialservicecenter.net/public/frontcss/images/Complaint.png">
        			                </div></a>
        			                <a href="#"><div class="col-sm-4 crd">
        			                    <img style="height: 100%;" src="https://financialservicecenter.net/public/frontcss/images/Email-Access.png">
        			                </div></a>
                                    <a href="#"><div class="col-sm-4 crd">
        			                    <img style="height: 100%;" src="https://financialservicecenter.net/public/frontcss/images/Appointment.png">
        			                </div></a>-->
        			        	</div>
			        		</ul> 
			     		</li>
                         <li id="fat-menu" class="dropdown" style="border:1px solid #fff;border-radius:5px;padding: 0px 15px 0 5px !important;overflow:visible;height: 31px;top: 10px;"> 
                        <a href="#" class="dropdown-toggle" style="width: 100%;margin-left: auto;margin-right: auto;border-radius: 5px;padding: 0px !important;margin-top:5px;color:#fff !important;" id="drop3" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"> Request  <span class="caret" style="position:absolute;top:8px"></span> </a>
                        <ul class="dropdown-menu" aria-labelledby="drop3"> 
                            <li><a href="{{url('customers/customersrequest')}}?tab=in"><i class="fa fa-user"></i> <span>Request Rec'd (In)</span></a></li>
                            <li><a href="{{url('customers/customersrequest')}}?tab=out"><i class="fa fa-sign-out"></i><span>Request Sent (Out)</span></a></li>
                        </ul> 
                    </li>
</ul>
					    	    </div>
					    	    <div class="col-sm-10" >
					    	        <ul class="nav navbar-nav navbar-right">
					    	    
						<li id="fat-menu" class="top_name dropdown" style="text-align:center !important;float:initial !important;">
							<a href="#" style="width: 70% !important;margin-left: auto;margin-right: auto;" class="dropdown-toggle user-dropdown" data-toggle="dropdown"><i class="fa fa-user"></i> <span> <?php echo e(Auth::user()->fname); ?> <?php echo e(Auth::user()->lname); ?> </span> <i class="caret"></i></a>
							<ul class="dropdown-menu">
								<li><a href="#"><i class="fa fa-user"></i> <span>My Profile</span></a></li>
								<!--<li><a href="#"><i class="fa fa-commenting"></i> <span>Message</span></a></li>
								<li><a href="#"><i class="fa fa-cog"></i> <span>Settings</span></a></li>-->
								<li><a href="{{ route('customers.logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();"><i class="fa fa-sign-out"></i><span>Logout</span></a></li>
         
         <form id="logout-form" action="{{ route('customers.logout') }}" method="POST" style="display: none;">
         {{ csrf_field() }}</form></li>
							</ul>
							
						</li>
						<li>
						    <div class="searchboxmain">
						        <select class="form-control" name="search_types" id="search_types" required="" style="border-radius: 38px;">
                  <option>Select</option>
                  @if(Auth::user()->insurance_cmp_view_access == 1) 
                    <option value="Insurance Company">Insurance Company</option>
                  @endif
               </select>
                                                    <input type="text" class="form-control typeahead" id="searchName" name="keyword" placeholder="Search ..." value="">
                                                    <a class="btn-action btn-action-header btn-view-edit btn-primary" style="background:#367fa9 !important;padding: 5px 17px;margin-left: 7px;" id="reset"><i class="fa fa-search"></i></a>
                                                    <ul id="searchList"></ul>
                                                </div>
						</li>
					</ul>
					    	    </div>
					    	    </div>
					    	    
					    	    
					    	    </div>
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
		You are logged in!
</div>
<div id="newmyModal" class="modal close-modal fade in" role="dialog" style="display: none;">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content" style=" padding: 0 !important;">
      <div class="modal-header icon-header" style="background:#ffff99;border-bottom:5px solid green !important;">
        <button type="button" class="close close-btn" data-dismiss="modal">×</button>
        <h4 class="modal-title" id="headings">
            <span class="pull-right" id="modal_pull_right">
                <span></span>
            </span>
            <span class="pull-left" id="modal_pull_left">
                <span></span>
            </span>
            <span class="center" id="modal_center">
                <span></span>
            </span>
        </h4>
      </div>
      <div class="modal-body">
       <div class="col-md-12">
            <div class="row form-group ceid" id="idsss">
               <label class="control-label col-md-3 text-left">ID:</label>
               <div class="col-md-9">
                   <input class="form-control" type="text" id="modal_entityids" readonly="" style="width:150px;">
               </div>
            </div>
            <div class="row form-group">
               <label class="control-label col-md-3 text-left">Name:</label>
               <div class="col-md-9">
                   <input class="form-control" type="text" id="modal_names" readonly="">
               </div>
           </div>
           
           <div class="companyphone" style="">
            <div class="row form-group">
               <label class="control-label col-md-3 text-left">Telephone 1:</label>
               <div class="col-md-4">
                   <input class="form-control modal_telephones" id="modal_telephones" type="text" id="" readonly="">
               </div>
               <div class="col-md-3">
                   <input class="form-control modal_teltype" id="modal_teltype" type="text" id="" readonly="">
               </div>
               <div class="col-md-2">
                   <input class="form-control modal_exts" id="modal_exts" type="text" placeholder="Ext" readonly="">
               </div>
           </div>
           
           <div class="row form-group">
               <label class="control-label col-md-3 text-left">Telephone 2:</label>
               <div class="col-md-4">
                   <input class="form-control modal_telephonesNo2" type="text" id="modal_telephonesNo2" readonly="">
               </div>
               <div class="col-md-3">
                   <input class="form-control modal_teltype2" type="text" id="modal_teltype2" readonly="">
               </div>
               <div class="col-md-2">
                   <input class="form-control modal_extss" type="text" id="modal_extss" placeholder="Ext" readonly="">
               </div>
           </div>
           </div>
           <div class="personalemail" style="">
            <div class="row form-group">
               <label class="control-label col-md-3 text-left"> Email:</label>
               <div class="col-md-9">
                  <input class="form-control modal_emails" type="text" id="modal_emails" readonly="">
               </div>
           </div>
           
           <!-- <div class="row form-group">-->
           <!--    <label class="control-label col-md-3 text-right">FSC Email</label>-->
           <!--    <div class="col-md-7">-->
           <!--       <input class="form-control fscemail" type="text" id="" readonly/>-->
           <!--    </div>-->
           <!--</div>-->
           </div>
           
           <div class="row">
               
               <div class="col-md-12 ">
                   

               </div>
               
               
           </div>
           <div class="clear"></div>
       </div>
       <div class="clear"></div>
      </div>
      <div class="clear"></div>
      <div class="modal-footer" style="text-align:center;">
       <span class="ahref" id="modalEdit"><a href class="btn btn-primary modalEdit" style="border:1px solid #3c8dbc !important;background:#3c8dbc !important;color:#fff!important;width:13%;">Go</a></span>&nbsp;&nbsp;<button type="button" class="btn btn-default close-btn" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>
 <!-- Task Modal Start-->
 <div id="mytask1" class="modal fade" role="dialog">
  <div class="modal-dialog" style="width:850px;">
    <form method="post" action="" class="form-horizontal" enctype="multipart/form-data">
                 
    <!-- Modal content-->
    <div class="modal-content" style=" padding: 0 !important;">
      <div class="modal-header icon-header" style="background: #ffff99 !important;">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"> Task</h4>
      </div>
        <div class="modal-body" style="display: block!important">
            <div >
               <div class="table-responsive">
						<table class="table table-hover table-bordered" id="sampleTable2"  style="margin-bottom: 0;">
							<thead>
								<tr>
                                    <th>Task Date</th>
                                    <th>Priority</th>
                                    <th>Assign By</th>
                                    <th>Assign To</th>
                                    <th>Subject</th>
                                    <th>Task Status</th>
                                    <th>Action</th>
								</tr>
							</thead>
							 <tbody> 
                                <?php
// echo "<pre>";print_r($taskall);exit;
                                ?>
                                <?php $task = $task->sortByDesc('created_at'); ?>
                             @foreach($task as $com)
                             <?php
                           $class= 'bregular';
                           ?>
                           @if($com->priority == 'Urgent')
                           <?php
                           $class= 'burgent';
                           ?>
                           @endif
                           @if($com->priority == 'Very Urgent')
                           <?php
                           $class= 'bvurgent';
                           ?>
							@endif
                                <tr>
                                    
                                    <td style="text-align:center;">{{date('m/d/Y',strtotime($com->created_at))}}</td>
                                    <td class="{{$class}}">{{$com->priority}}</td>
                                    <td>@if($com->admin_id) Admin @endif</td>
                                    <td>@foreach($emp1 as $com2) @if($com->employeeid==$com2->id) {{ucwords($com2->fname)}} {{ucwords($com2->mname)}} {{ucwords($com2->lname)}} @endif @endforeach</td>
                                    <td>{{$com->title}}</td>
                                    <td>{{$com->work_status}}</td>
                                    <td style="text-align:center;"><a class="btn-action btn-view-edit" style="background:white;" href="{{route('membertask.edit',$com->id)}}"><i class="fa fa-edit" style="color:#3b98c8"></i></a></td>
                                </tr>
                                @endforeach
							    <!-- @foreach($task as $com)
			
							
								<tr>
								    
									<td style="width:10%">{{date('M-d-Y',strtotime($com->created_at))}}</td>
									
							
									<td style="width:15%">@foreach($emp1 as $com2) @if($com->employeeid==$com2->id) {{ucwords($com2->fname)}} {{ucwords($com2->mname)}} {{ucwords($com2->lname)}} @endif @endforeach</td>
								
									<td style="width:15%">{{$com->title}}</td>
								    <td>@if($com->status==2) In Progress @endif @if($com->status==0) Wait @endif  @if($com->status==1) Start @endif @if($com->status==3) End @endif</td>
                                    <td><a class="btn-action btn-view-edit" href="{{route('admintask.edit',$com->id)}}"><i class="fa fa-edit"></i></a></td>
								</tr>
								@endforeach -->
							</tbody> 
						</table>
            </div>
        </div>
       
      </div>
      <div class="modal-footer">
          <div class="col-md-12 pull-right" style="padding-left:6px; margin-top:3px; padding-right:0px; text-align:center;">
              <div style="">
               <a href="{{url('customers/membertask/create')}}" class="btn btn-warning">New Task</a>&nbsp;&nbsp;&nbsp; 
               <a href="{{url('customers/membertask')}}" class="btn btn-" style="background-color: #204d74 !important;color: #fff !important;padding: 7px !important;/* border: 1px solid #000; */">Task List</a>&nbsp;&nbsp;&nbsp; 
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
           </div>
           </div>
      </div>
    </div>

    </form>
  </div>
</div>
<!-- Task Modal End-->

<!--Add plus Conversation Value Model Start-->
<div class="modal fade" id="basicExampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="z-index: 1051;">
   <div class="modal-dialog" role="document" style="width:800px;">
      <div class="modal-content" style="width:800px; padding: 0 !important;">
         <div class="modal-header icon-header" style="background:#038ee0 !important;">
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
            <h4 class="modal-title" id="exampleModalLabel" style="color:#fff">Related to Coversation</h4>
           
         </div>
         <form action="" method="post" id="ajax1">
            {{csrf_field()}}
            <div class="modal-body" style="width:800px;">
               <input type="text" id="newrelatednames" name="newopt"  class="form-control" placeholder="Related Name"/>
               <div class="form-tab-button" style="padding:0;margin:15px 0 0 0;">
                    <div class="col-md-12 col-md-offset-4" style="margin-left:32.333333%">
                        <div class="row">
                            <div class="col-md-2" style="padding-left:0px;width:19%;">
                                <button type="button" id="addrelatedname" class="btn btn_new_save">Save</button>
                            </div>
                            <div class="col-md-2" style="padding-left:0px;width:19%;">
                                <button type="button" class="btn btn-danger btn_new_cancel" style="width:100%" data-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
               
               
            </div>
         </form>
      </div>
   </div>
</div>
 <!--Add plus value Model End-->

 <!--Minus Convesation value Model Start-->
 <div class="modal fade" id="basicExampleModal3" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="z-index: 1051;">
  <div class="modal-dialog" role="document" style="width:800px;">
    <div class="modal-content" style="width:800px; padding: 0 !important;">
      <div class="modal-header icon-header" style="background:#038ee0 !important;">
        <h4 class="modal-title" id="exampleModalLabel" style="text-align:center;color:#fff;">Related to Convesation<button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button></h4>
        
      </div>
      <div class="modal-body" id="minus-converation-model-body" style="background:#ffff99;padding:0px !important; width:800px;">
          
      </div>
      <div class="modal-footer" style="text-align:center;">
        <button type="button" style="margin-top:10px;border:1px solid;" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
 
<!--MinusConvesation value Model End-->

<!--Add plus Notes Value Model Start-->
<div class="modal fade" id="basicExampleModalNotes" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="z-index: 1051;">
   <div class="modal-dialog" role="document" style="width:800px;">
      <div class="modal-content" style="width:800px; padding: 0 !important;">
         <div class="modal-header icon-header" style="background:#038ee0 !important;">
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
            <h4 class="modal-title" id="exampleModalLabel" style="color:#fff">Related to Notes</h4>
           
         </div>
         <form action="" method="post" id="ajax2">
            {{csrf_field()}}
            <div class="modal-body" style="width:800px;">
               <input type="text" id="newnotesrelated" name="newopt2"  class="form-control" placeholder="Related Name"/>
               <div class="form-tab-button" style="padding:0;margin:15px 0 0 0;">
                    <div class="col-md-12 col-md-offset-4" style="margin-left:32.333333%">
                        <div class="row">
                            <div class="col-md-2" style="padding-left:0px;width:19%;">
                                <button type="button" id="notesrelated" class="btn btn_new_save">Save</button>
                            </div>
                            <div class="col-md-2" style="padding-left:0px;width:19%;">
                                <button type="button" class="btn btn-danger btn_new_cancel" style="width:100%" data-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
         </form>
      </div>
   </div>
</div>
 <!--Add plus value Model End-->
 
 <!--Minus Notes value Model Start-->
 <div class="modal fade" id="basicExampleModal4" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="z-index: 1051;">
  <div class="modal-dialog" role="document" style="width:800px;">
    <div class="modal-content" style="width:800px; padding: 0 !important;">
      <div class="modal-header icon-header" style="background:#038ee0 !important;">
        <h4 class="modal-title" id="exampleModalLabel" style="text-align:center;color:#fff;">Related to Notes<button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button></h4>
        
      </div>
      <div class="modal-body" id="minus-notes-model-body" style="background:#ffff99;padding:0px !important; width:800px;">
          
      </div>
      <div class="modal-footer" style="text-align:center;">
        <button type="button" style="margin-top:10px;border:1px solid;width:17%;color:black;" class="btn btn-danger btn_new_cancel" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
<!--Minus Notes value Model End-->
<script>
   
        
        $.ajaxSetup({
           headers: {
               'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
           }
        });
       
        $(function()
        {
           
                $('#notesrelated').click(function () { //alert();
             var newopt2 = $('#newnotesrelated').val();
             
             if (newopt2 == '') {
                 alert('Please enter something!');
                 return;
             }
             var i = 0;
            //check if the option value is already in the select box
             $('#notesrelatedname option').each(function (index) {
                 if ($(this).val() == newopt2) {
                    i = i + 1;
                     alert('Duplicate option, Please enter new!');
                 }
             });
             if(i == 0)
             {
                $.ajax({
                type: "post",
                url: "{{route('notesrelated.notesrelateds')}}",
                dataType: "json",
                data: $('#ajax2').serialize(),
                success: function(data){
                    alert('Successfully Added');
                    $('#notesrelatedname').append(`<option value="${newopt2}">
                                        ${newopt2}
                                    </option>`);
                    $('#note_relatedname_edit').append(`<option value="${newopt2}">
                                        ${newopt2}
                                    </option>`);
                    $('#vendor_product').append('<option value=' + newopt2 + '>' + newopt2 + '</option>');
                    $("#div").load(" #div > *");
                    $("#newnotesrelated").val('');
    //                  location.reload();
                },
                error: function(data){
                    alert("Already Exists!")
                }
                });  
             }
              $('#basicExampleModalNotes').modal('hide');
         });    
         
            
        });

        $(function () {

$('#addrelatedname').click(function () { //alert();
    var newopt = $('#newrelatednames').val();
    
    if (newopt == '') {
        alert('Please enter something!');
        return;
    }

   //check if the option value is already in the select box
    $('#vendor_product option').each(function (index) {
        if ($(this).val() == newopt) {
            alert('Duplicate option, Please enter new!');
        }
    })
    $.ajax({
      type: "post",
      url: "{{route('relatednames')}}",
      dataType: "json",
      data: $('#ajax1').serialize(),
      success: function(data){
         alert('Successfully Added');
         $('#conrelatedname').append(`<option value="${newopt}">
                              ${newopt}
                         </option>`);
         $('#conrelatednames').append(`<option value="${newopt}">
                              ${newopt}
                         </option>`);
         $('#conrelatedname_edit_conversation').append(`<option value="${newopt}">
                              ${newopt}
                         </option>`);
         $('#vendor_product').append('<option value=' + newopt + '>' + newopt + '</option>');
         $("#div").load(" #div > *");
         $("#newrelatednames").val('');
      },
      error: function(data){
         alert("Already Exists!");
      }
      });

   
     $('#basicExampleModal').modal('hide');
});
});

       
       
</script>
<script>
        function load_unseen_notification(){
		$.ajax({
			url:"{{ url('Ganesh-Admin/ajax_fetch_notification_data') }}",
			method:"get",
			dataType:"json",
			success:function(data){
				data.forEach(function(element) {
		            if(element.push_notification_count > 0){
		            	const showNotification = () => {
			                // create a new notification
			                $('#audio')[0].play();
			                const notification = new Notification(element.subject, {
			                	body: element.body,
			                	icon: 'https://domyinsurance.com/live/public/admincss/img/logo.png',
			                	vibrate: true
			                });

			                notification.onclick = () => window.open(element.url);
			            }

			            // check notification permission
			            if (Notification.permission === 'granted') {
			                showNotification();
			            } else if (Notification.permission !== 'denied') {
			                Notification.requestPermission(function (permission) {
					          	if (permission === "granted") {
					            	showNotification();
					          	}
					        });
			            }
		            }
		            if(element.totalunseen_notification > 0){
		            	$('#total_count').text(element.totalunseen_notification);
                        $('#total_count').show();
		            }
                    else {
                        $('#total_count').fadeOut();
                    }
		            
		            if(element.unseen_msg_notification > 0){
						$('#msgcount').text(element.unseen_msg_notification);
                        $('#msgcount').show();
					}
                    else {
                        $('#msgcount').fadeOut();
                    }
		        });
			}
		});
	}




   $(document).ready(function () {
    $('#CloseNoteModal').on('click',function() {
        $('#notetype_user').val('');
        $('#notetype_user').removeAttr('readonly');
        $('#notetype_user').removeAttr('style');
        $('#noteinsurancecompany').removeAttr('style');
        $('#noteinsurancecompanyid').hide();
        $('#notecustomername').removeAttr('style');
        $('#notecustomerid').hide();
        $('.NoteTitleLeft').html('');
        $('.NoteTitleRight').html('');
        $('#moduletoredirect_note').val('');
    });
    setInterval(function(){
		load_unseen_notification();
	}, 10000);



       $('.modalsubjects').click(function(){
  
            $.ajax({
                url:  "{{ route('member.minus-notes') }}",
                type: 'get',
                dataType: "html",
                success: function(response){ 
                    
//                    console.log(response);
                    // Add response in Modal body
                    $('#minus-notes-model-body').html(response);

                    // Display Modal
                    $('#basicExampleModal4').modal('show'); 
                }
            });
        });
        
        $('.modalConveration').click(function(){
  
            $.ajax({
                url:  "{{ route('member.minus-converation') }}",
                type: 'get',
                dataType: "html",
                success: function(response){ 
                    
//                    console.log(response);
                    // Add response in Modal body
                    $('#minus-converation-model-body').html(response);

                    // Display Modal
                    $('#basicExampleModal3').modal('show'); 
                }
            });
        });
    });
           
   </script>
    
<script>
    $(document).ready(function() {
        $('#searchName').keyup(function()
        {       
                var html_add="";
                var query = $(this).val();
                var search_types = $('#search_types').val();
                $('#searchList').empty();
                //alert(query);
                if(query!='')
                { 
                    $.ajax({
                        type: "get",
                        url: "{{ route('autocomplete') }}",
                        data: {'query':query,'search_types':search_types},
                        success: function(data)
                        {
                            $('#searchList').empty();
//                            console.log(data);return;
                            $('#searchList').fadeIn();
                            if(data!='')
                            {
                                $.each(data, function(key,value) {
//                                    console.log(value['recordMatch']);
                                if(!$.trim(value['name'])){
                                    value['name'] = ' ';
                                }
                                if(!$.trim(value['mname'])){
                                    value['mname'] = ' ';
                                }
                                if(!$.trim(value['lname'])){
                                    value['lname'] = ' ';
                                }
//                                console.log(value['mname']);
//                                console.log(value['lname']);return;
                                html_add += '<li style="text-align:left;">'+
                                        '<a onclick="myfun('+value["id"]+', \''+value["type"]+'\')">';
                                        if(value["type"] == 'Employee'){
                                            html_add += '<span class="bgcolors" style="line-height: 65px;">' + 'e'.toUpperCase() + '</span>'+
                                                    '<span class="clientalign" style="line-height: 65px;">' + value["unique_id"] + '</span>'+
                                                    '<span class="entityname"><p>' + value["name"] +' '+ value["mname"] +' '+ value["lname"] + '</p><p>' + value["email"] + '</p><p>' + value["telephone1"] + '</p></span>';
                                        }
                                        if(value["type"] == 'User'){
                                            html_add += '<span class="bgcolors" style="line-height: 65px;">' + 'u'.toUpperCase() + '</span>'+
                                                    '<span class="clientalign" style="line-height: 65px;">' + value["unique_id"] + '</span>'+
                                                    '<span class="entityname"><p>' + value["name"] +' '+ value["mname"] +' '+ value["lname"] + '</p><p>' + value["email"] + '</p><p>' + value["telephone1"] + '</p></span>';
                                        }
                                        if(value["type"] == 'Insurance Company' || value["type"] == 'Insurance Company Broker' || value["type"] == 'Insurance Company Wholesaler'){
                                            if(value["email"]  == null)
                                            {
                                                value["email"] = '<br>';
                                            }
                                            html_add += '<span class="bgcolors" style="line-height: 65px;">' + 'ins'.toUpperCase() + '</span>'+
                                                '<span class="clientalign" style="line-height: 65px;">' + value["unique_id"] + '</span>'+
                                                '<span class="entityname"><p>' + value["name"] + '</p><p>' + value["email"] + '</p><p>' + value["telephone1"] + '</p></span>';
                                        }
                                        if(value["type"] == 'Agent'){
                                            html_add += '<span class="bgcolors" style="line-height: 65px;">' + 'a/a'.toUpperCase() + '</span>'+
                                            '<span class="clientalign" style="line-height: 65px;">' + value["unique_id"] + '</span>'+
                                            '<span class="entityname"><p>' + value["name"] +' '+ value["mname"] +' '+ value["lname"] + '</p><p>' + value["basic_email"] + '</p><p>' + value["basic_telephone1"] + '</p></span>';
                                        }
                                        if(value["type"] == 'Agency'){
                                            html_add += '<span class="bgcolors" style="line-height: 65px;">' + 'a/a'.toUpperCase() + '</span>'+
                                            '<span class="clientalign" style="line-height: 65px;">' + value["unique_id"] + '</span>'+
                                            '<span class="entityname"><p>' + value["company_name"] +'</p><p>' + value["basic_email"] + '</p><p>' + value["basic_telephone1"] + '</p></span>';
                                        }
                                        if(value["type"] == 'Customer'){
                                            html_add += '<span class="bgcolors" style="line-height: 65px;">' + 'c'.toUpperCase() + '</span>'+
                                            '<span class="clientalign" style="line-height: 65px;">' + value["unique_id"] + '</span>'+
                                            '<span class="entityname"><p>' + value["name"] +' '+ value["mname"] +' '+ value["lname"] + '</p><p>' + value["email"] + '</p><p>' + value["telephone1"] + '</p></span>';
                                        }
                                        if(value["type"] == 'Commercial' || value["type"] == 'Residential'){
                                            if(value["email"]  == null)
                                            {
                                                value["email"] = '<br>';
                                            }
                                            var nametype = value["nametype"].charAt(0).toUpperCase() + value["nametype"].slice(1);
                                            html_add += '<span class="bgcolors" style="line-height: 65px;">' + 'q'.toUpperCase() + '</span>'+
                                            '<span class="clientalign" style="line-height: 65px;">' + value["unique_id"] + '</span>'+
                                            '<span class="entityname"><p>' + nametype + ' ' + value["fname"] + ' ' + value["lname"] +'</p><p>' + value["email"] + '</p><p>' + value["cont_telephone_number1"] + '</p></span>';
                                        }
                                        if(value["type"] == 'Bank') {
                                            html_add += '<span class="bgcolors" style="line-height: 65px;">' + 'b'.toUpperCase() + '</span>'+
                                            '<span class="clientalign" style="line-height: 65px;">' + value["routingnumber"] + '</span>'+
                                            '<span class="entityname"><p>' + value["bankname"] +'</p><p>' + value["bankwebsite"] + '</p><p>' + value["contactnumber"] + '</p></span>';
                                        }
                                    html_add += '</a></li>';
                                });
//                                console.log(html_add);return;
                                $("#searchList").append(html_add);
                            }else{
                                $('#searchList').empty();
                            }
                        }
                    });
                }else{
                    $('#searchList').empty();
                }
        });
    });
    </script>
    <script>
    function myfun(id,type){
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
            $.ajax({
               type: "post",
               url: "{{ route('search') }}",
               dataType: "json",
               data: {
                   id: id,
                   type: type,
               },
               success: function(data){
                  $('#searchList').hide();
                  $("#newmyModal").show();
                  if(data.fname === null){
                      data.fname = '';
                  }
                  if(data.mname === null){
                      data.mname = '';
                  }
                  if(data.lname === null){
                      data.lname = '';
                  }
                  if(data.type == 'Insurance Company' || data.type == 'Insurance Company Broker' || data.type == 'Insurance Company Wholesaler')
                  {
                    document.getElementById("modal_entityids").value = data.fname;
                    document.getElementById("modal_names").value = data.unique_id;
                  }
                  else if(data.type == 'Commercial' || data.type == 'Residential')
                  {
                    document.getElementById("modal_entityids").value = data.unique_id;
                    var nametype = data.nametype.charAt(0).toUpperCase() + data.nametype.slice(1);
                    document.getElementById("modal_names").value = nametype +" "+ data.fname +" "+ data.mname +" "+ data.lname;
                  }
                  else if(data.usertype == 'Agency'){
                    document.getElementById("modal_entityids").value = data.unique_id;
                    document.getElementById("modal_names").value = data.company_name;
                  }
                  else{
                    document.getElementById("modal_entityids").value = data.unique_id;
                    document.getElementById("modal_names").value = data.fname +" "+ data.mname +" "+ data.lname;
                  }
                  document.getElementById("modal_telephones").value = data.telephone1;
                  document.getElementById("modal_teltype").value = data.telephone1type;
                  document.getElementById("modal_exts").value = data.telephone1ext;
                  document.getElementById("modal_telephonesNo2").value = data.telephone2;
                  document.getElementById("modal_teltype2").value = data.telephone2ext;
                  document.getElementById("modal_extss").value = data.telephone2ext;
                  document.getElementById("modal_emails").value = data.email;
                  $("#modal_pull_right").text(data.type);
                  if(data.type == 'Insurance Company' || data.type == 'Insurance Company Broker' || data.type == 'Insurance Company Wholesaler')
                  {
                    $("#modal_pull_left").text(data.unique_id);
                    $("#modal_center").text(data.fname+" "+data.lname);
                  }
                  if(data.type == 'Commercial' || data.type == 'Residential')
                  {
                    $("#modal_pull_right").text('Quote');
                    $("#modal_pull_left").text(data.unique_id);
                    var nametype = data.nametype.charAt(0).toUpperCase() + data.nametype.slice(1);
                    $("#modal_center").text(nametype + " " +data.fname +" "+ data.mname +" "+ data.lname);
                    $('#modal_center').attr('style','margin:0px');
                  }
                  if(data.usertype == 'Agency'){
                    $("#modal_pull_right").text(data.usertype);
                    $("#modal_pull_left").text(data.unique_id);
                    $("#modal_center").text(data.company_name);
                    document.getElementById("modal_telephones").value = data.basic_telephone1;
                    document.getElementById("modal_teltype").value = data.basic_telephone_type1;
                    document.getElementById("modal_exts").value = data.basic_ext1;
                    document.getElementById("modal_telephonesNo2").value = data.basic_telephone2;
                    document.getElementById("modal_teltype2").value = data.basic_telephone_type2;
                    document.getElementById("modal_extss").value = data.basic_ext2;
                    document.getElementById("modal_emails").value = data.basic_email;
                  }
                  if(data.usertype == 'Agent'){
                    $("#modal_pull_right").text(data.usertype);
                    $("#modal_pull_left").text(data.unique_id);
                    $("#modal_center").text(data.fname+" "+data.lname);
                    document.getElementById("modal_telephones").value = data.basic_telephone1;
                    document.getElementById("modal_teltype").value = data.basic_telephone_type1;
                    document.getElementById("modal_exts").value = data.basic_ext1;
                    document.getElementById("modal_telephonesNo2").value = data.basic_telephone2;
                    document.getElementById("modal_teltype2").value = data.basic_telephone_type2;
                    document.getElementById("modal_extss").value = data.basic_ext2;
                    document.getElementById("modal_emails").value = data.basic_email;
                  }
                  if(data.type == 'Employee'){
                    $("#modal_pull_left").text(data.unique_id);
                    $("#modal_center").text(data.fname +" "+ data.mname +" "+ data.lname);
                    document.getElementById("modal_telephones").value = data.telephone1;
                    document.getElementById("modal_teltype").value = data.telephone1type;
                    document.getElementById("modal_exts").value = data.telephone1ext;
                    document.getElementById("modal_telephonesNo2").value = data.telephone2;
                    document.getElementById("modal_teltype2").value = data.telephone2type;
                    document.getElementById("modal_extss").value = data.telephone2ext;
                    document.getElementById("modal_emails").value = data.email;
                  }
                  if(data.type == 'Customer')
                  {
                    $("#modal_pull_left").text(data.unique_id);
                    $("#modal_center").text(data.fname+" "+data.lname);
                  }
                  if(data.type == 'Employee' || data.type == 'User'){
                    var url = '{{route("employee.edit",":id")}}';
                    url = url.replace(':id', data.id);
                    $(".modalEdit").attr("href", url);
                    $('#myTab a[href="#home"]').tab('show');

                  }
                  if(data.type == 'Customer'){
                    var url = '{{route("customer.edit",":id")}}';
                    url = url.replace(':id', data.id);
                    $(".modalEdit").attr("href", url);
                  }
                  if(data.usertype == 'Agent' || data.usertype == 'Agency'){
                    var url = '{{route("agent.edit",":id")}}';
                    url = url.replace(':id', data.id);
                    $(".modalEdit").attr("href", url);
                  }
                  if(data.type == 'Insurance Company' || data.type == 'Insurance Company Broker' || data.type == 'Insurance Company Wholesaler'){
                    var url = '{{route("insurancecompany.edit",":id")}}';
                    url = url.replace(':id', data.id);
                    $(".modalEdit").attr("href", url);
                  }
                  if(data.type == 'Commercial' || data.type == 'Residential')
                  {
                    var url = '{{route("quote.edit",":id")}}';
                    url = url.replace(':id', data.id);
                    $(".modalEdit").attr("href", url);
                  }
                  if(data.type == 'Bank')
                  {
                    var url = '{{route("bank.edit",":id")}}';
                    url = url.replace(':id', data.id);
                    $(".modalEdit").attr("href", url);
                    $("#modal_pull_right").text('Bank');
                    $("#modal_pull_left").text(data.routingnumber);
                    $('#modal_center').text(data.bankname);
                    $('#newmyModal .modal-body').html(data.bankhtml);
                  }
                  $('#searchList').empty();
                  $('#searchName').val('');
//                  document.getElementById("modal_pull_right").text = data.type;
//                  document.getElementById("modal_pull_left").text = data.id;
//                  document.getElementById("modal_center").text = data.fname +" "+ data.mname +" "+ data.lname;
               }
            });
    }
    $('.close-btn').click(function(e) {
    
    location.reload();
});

$('#reset').click(function(e) {
    
    $('#searchName').val('');
    $('#searchList').empty();
});
    </script>
    <script>
     $(document).on('click', '.deleterelated', function()
        {
            var id = $(this).attr('id');
            var name = $(this).attr('data-name');
            if(confirm("Are you sure you want to Delete this data?"))
            {
                $.ajax({
                    url:"{{route('removerelated.removerelated1')}}",
                    mehtod:"get",
                    data:{id:id},
                    success:function(data)
                    {
                        alert(data);
                        if(data == 'Data Deleted')
                        {
                            $('#basicExampleModal3').modal('hide');
                            $("#conrelatednames option[value='"+name+"']").detach();
                            $("#conrelatedname_edit_conversation option[value='"+name+"']").detach();
                        }
                        
                    }
                })
            }
            else
            {
                return false;
            }
        }); 
        
        $(document).on('click', '.deletenotes', function()
        {
            var id = $(this).attr('id');//alert();
            var name = $(this).attr('data-name');
            if(confirm("Are you sure you want to Delete this data?"))
            {
                $.ajax({
                    url:"{{route('removenote.removenotes1')}}",
                    mehtod:"get",
                    data:{id:id},
                    success:function(data)
                    {
                        alert(data);
                        if(data == 'Data Deleted')
                        {
                            $('#basicExampleModal4').modal('hide');
                        $("#notesrelatedname option[value='"+name+"']").detach();
                        $("#note_relatedname_edit option[value='"+name+"']").detach();
                        }
                        
                    }
                })
            }
            else
            {
                return false;
            }
        }); 

    $(document).ready(function()
    {
        $('#notetype_user').on('change', function()
        {   
             //otherid,insurancecompanyid,employeeuserid,vendorid
             //Client,EE-User,Vendor,Other
             var thisss=$('#notetype_user').val();
             if(thisss =='Insurance Company')
             {
                 $('#noteinsurancecompanyid').show();
                 $('#noteemployeeuserid').hide();
                 $('#noteagentbrokerid').hide();
                 $('#notecustomerid').hide();
             }
             else if(thisss =='EE-User')
             {
                 $('#noteinsurancecompanyid').hide();
                 $('#noteemployeeuserid').show();
                 $('#noteagentbrokerid').hide();
                 $('#notecustomerid').hide();
             }
             else if(thisss =='Agent/Agency')
             {
                 $('#noteinsurancecompanyid').hide();
                 $('#noteemployeeuserid').hide();
                 $('#noteagentbrokerid').show();
                 $('#notecustomerid').hide();
             }
             else if(thisss =='Customer')
             {
                 $('#noteinsurancecompanyid').hide();
                 $('#noteemployeeuserid').hide();
                 $('#noteagentbrokerid').hide();
                 $('#notecustomerid').show();
             }
        });
        
        $('#type_user').on('change', function()
        {   
             //otherid,insurancecompanyid,employeeuserid,vendorid
             //Client,EE-User,Vendor,Other
             var thisss=$('#type_user').val();
             if(thisss =='Insurance Company')
             {
                 $('#insurancecompanyid').show();
                 $('#employeeuserid').hide();
                 $('#agentbrokerid').hide();
                 $('#customerid').hide();
             }
             else if(thisss =='EE-User')
             {
                 $('#insurancecompanyid').hide();
                 $('#employeeuserid').show();
                 $('#agentbrokerid').hide();
                 $('#customerid').hide();
             }
             else if(thisss =='Agent/Agency')
             {
                 $('#insurancecompanyid').hide();
                 $('#employeeuserid').hide();
                 $('#agentbrokerid').show();
                 $('#customerid').hide();
             }
             else if(thisss =='Customer')
             {
                 $('#insurancecompanyid').hide();
                 $('#employeeuserid').hide();
                 $('#agentbrokerid').hide();
                 $('#customerid').show();
             }
        });
    });
</script>