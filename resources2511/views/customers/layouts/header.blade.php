<?php

$addrDetailsArr = '';

$ccountry = "America/New_York";

date_default_timezone_set($ccountry);



$time = date_default_timezone_get();



$ctimezone = '(US-EST)';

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

</script>

<style>



div.dataTables_wrapper div.dataTables_info {

    padding-top: 8px;

    margin-left: 300px;

    white-space: nowrap;

}



.bregular {

        background-color: #fef99b;

    }



    .burgent {

        background-color: #fd9800;

    }



    .bvurgent {

        background-color: #f55d1e;

    }

    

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

        width: 100% !important;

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

    min-width: fit-content;

    text-align: center;

        white-space: nowrap;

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



element.style {

    top: -21px;

    right: 9px;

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

.nav>li>a:focus, .nav>li>a:hover{

    background: unset !important;

}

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

    color: black !important;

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

    color: white !important;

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



.searchboxmain #reset i {

    color: #e7e2e2 !important;

}



.modal-dialog .modal-content {

    width: 147% !important;

    max-width: 859px;

    margin: auto;

}



.modal-footer .btn {

        border: 1px solid #333;

        font-size: 15px !important;

        font-weight: 700;

        line-height: 1.42857143;

        padding: 6px 12px;

    }

    .p-0 {

        padding: 0 !important;

    }

    .pr-0{padding-right:0;}

    .btn {

    border-radius: 0;

}

.btn-primary {
    background: linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;
    border-color: #52b6ef !important;
    color: black;
        box-shadow: 0px 1px 2px 0 rgba(0, 0, 0, 0.2);
}

    .pll-0 {

        margin-left: -50px !important;

        margin-right:0 !important;

    }



    .select2.select2-container.select2-container--default.select2-container--below {

        width: 100% !important;

    }

    .select2.select2-container.select2-container--default {

        width: 100% !important;

    }

    .select2.select2-container.select2-container--default.select2-container--below.select2-container--open {

        width: 100% !important;

    }

    .select2.select2-container.select2-container--default.select2-container--focus {

        width: 100% !important;

    }

    .select2-container--default .select2-selection--single, .select2-selection .select2-selection--single {

        padding: 6px 0px;

    }

    .select2-container--default .select2-selection--single {

        background-color: #fff;

        border: 2px solid #29abe2;

        border-radius: 0;

    }

    .select2-container .select2-selection--single {

        height: 34px;

    }

    nav.navbar.navbar-default.navbar-fixed-top .container-fluid {
        height: 94px !important;
    }
    .time-box {
        height: fit-content;
    }
    .header-name {
        height: fit-content;
    }
    .div_custom_menu {
    height: fit-content;
     width: 41%;
}
    
@media (max-width: 1200px) {
        #navbar-menu{
            display: flex;
            align-items: center;
            height: auto !important;
            row-gap: 10px;
            padding: 2px 0;
                    justify-content: center;

        }
        nav.navbar.navbar-default.navbar-fixed-top .container-fluid{
            height: auto !important;
        }
}
    .time-box ul.nav.navbar-nav.navbar-right {
        display: flex;
        justify-content: center;
    }
        .navbar-right {
            float: left !important;
        }
        .div_custom_menu .col-sm-3.bell-box.mr-20 {
        display: flex;
        justify-content: center;
    }
    .div_custom_menu ul.nav.navbar-nav.navbar-right{
            display: flex;
        flex-direction: column;
        align-items: center;
    }
@media (max-width:1025px) {
    .time-box ul.nav.navbar-nav.navbar-right {
        display: flex;
        justify-content: flex-start;
    }
}

@media (max-width: 991px) {
    #navbar-menu{
        flex-wrap: wrap;
    }

}
</style>

<?php $taskall = DB::table('tasks')->orderBy('priority', 'desc')->get();

$conversationall = DB::table('conversation_sheet')->orderBy('created_at', 'desc')->get();

$task = DB::table('tasks')->orderBy('priority','desc')->get(); 

$emp1= DB::table('employees')->where('fname','!=','')->get();

        $customers = DB::table('customers')->get();

        $agentBroker = DB::table('agents')->get();

       $listemployeeuser = DB::table('employees')->where('fname', '!=', '')->where('lname', '!=', '')->orderBy('fname', 'ASC')->get();

       $insuranceCompany = DB::table('insurancecompany')->where('status','2')->get();

    $noteall = DB::table('notes_sheet')->orderBy('created_at', 'desc')->get();

    $empfsc = DB::table('employees')->where('fname', '!=', '')->get();

    $relatedNames = DB::table('relatednames')->get();

    $relatedNames1 = DB::table('relatednames')->get();

    $notesRelated = DB::table('notesrelateds')->get();

    $notesRelated1 = DB::table('notesrelateds')->get();

    $customers = DB::table('customers')->get();

    $agentBroker = DB::table('agents')->get();

    $listemployeeuser = DB::table('employees')->where('fname', '!=', '')->where('lname', '!=', '')->orderBy('fname', 'ASC')->get();

    $insurancecompany1 = DB::table('insurancecompany')->where('type', '=', 'Insurance Company')->count();

    $insurancecompany = DB::table('insurancecompany')->where('type', '=', 'Insurance Company Broker')->count();

    $notifications_msg = DB::table('notification')->where('read_status', 0)->where('table_name', 'message')->get();

?>

		<nav class="navbar navbar-default navbar-fixed-top">

			<div class="brand">

				<a href="{{url('/customers/customerdashboard')}}"><img src="{{s3_public_url('employee/img/logo.png')}}" alt="" class="img-responsive logo"></a>

			</div>

			<div class="container-fluid">

				<div class="navbar-btn">

					<button type="button" class="btn-toggle-fullwidth"><i class="lnr lnr-menu"></i></button>

				</div>

				

				<div id="navbar-menu">

					<div class="col-md-4 col-lg-3 col-sm-6 col-xs-12 header-name " style="padding-right: 0 !important;">

			        <div class="dashboardname" style="display:none;">

			        <a href="http://dmi.localhost/live/Ganesh/dashboard" class="logo1"><img src="{{ s3_public_url('admincss/img/DoMy-Insurance-02.png') }}" alt="" class="img-responsive"></a>

			    </div>

			        <div class="top_company top-company-name-bg" style="margin: 7px 0;">

			            <h3>{{Auth::user()->businesstype}}</h3>

                        <p style="margin-bottom: 0px;padding: 5px;"><?php echo e(Auth::user()->fname);?> <?php echo e(Auth::user()->lname); ?></p>

		           </div>

			    

			    

			</div>

			        	<div class="col-md-3 col-lg-3 col-sm-6 col-xs-12 div_1 time-box" style="padding-right:0px;width: 28% !important;">

					        <ul class="nav navbar-nav navbar-right" style="

                            width: 100%;">

						<li style="margin-right:16px;">

							<a href="#" class="top_date_time" style="margin: 11px 0px;white-space: nowrap;">

							<span class="top_date"><i class="fa fa-calendar"></i> <span>{{ date('M. d, Y')}}</span></span>

							<span class="top_day"><i class="fa fa-calendar-o"></i></i> <span><?php echo date('l'); ?> </span></span>

							<span class="top_time"><i class="fa fa-clock-o"></i> <span id="divUsa"> </span> <span> <?=$ctimezone?> </span></span>

							</a>

							

						</li>



					</ul>

					    </div>

                        <div class="col-md-5 col-lg-6 col-sm-12 col-xs-12 div_custom_menu">

                        <div class="col-sm-3 bell-box mr-20" style="padding:0px !important;padding-top: 5px !important;">

                        <ul class="nav navbar-nav navbar-right">

                            <li class="dropdown">



                                <a href="#" class="dropdown-toggle bell-icon-bg hovernonec bell-btn" style="padding: 0 !important;margin-bottom: 7px;margin-top: 6px;" id="drop3" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">

                                    <img src="{{ s3_public_url('images/bell_icon.png') }}" style="width:auto !important;">

                                </a>

                                <ul class="dropdown-menu box_crd" aria-labelledby="drop3">

                                    <div class="form-inline">

                                        <a href="#">

                                            <div class="col-sm-4 crd" data-toggle="modal" data-target="#myModalcustomershseet">

                                                <img style="height: 100%;" src="{{ s3_public_url('frontcss/images/Conversation.png') }}">

                                            </div>

                                        </a>

                                        <a href="#">

                                            <div class="col-sm-4 crd" data-toggle="modal" data-target="#myModalnotes">

                                                <img style="height: 100%;" src="{{ s3_public_url('frontcss/images/Note.png') }}">

                                            </div>

                                        </a>



                                        <a href="{{url('customers/memberquote')}}">

                                            <div class="col-sm-4 crd">

                                                <img style="height: 100%;" src="{{ s3_public_url('frontcss/images/Quote.png')}}">

                                            </div>

                                        </a>



                                        <a href="{{url('customers/appointment/create')}}">

                                            <div class="col-sm-4 crd">

                                                <img style="height: 100%;" src="{{ s3_public_url('frontcss/images/Appointment.png') }}">

                                            </div>

                                        </a>

                                        

                                        <a href="#">

                                            <div class="col-sm-4 crd" data-toggle="modal" data-target="#modalComplaint">

                                                <img style="height: 100%;" src="{{ s3_public_url('frontcss/images/Complaint.png') }}">

                                            </div>

                                        </a>



                                        <a>

                                        <div class="col-sm-4 crd" style="cursor:pointer" data-toggle="modal" data-target="#mytask1">

                                            <span style="float: right; background: red; color: #fff; font-weight: bold; border-radius: 5px; padding: 0px 7px; position: absolute; right: 0; font-size: 12px; top: 0;">

                                                <?php $counttask = count($taskall); //if($counttask !='0'){

                                                ?>

                                                <span class="badgebox">

                                                    <span class="bloinkcss"><?php echo $counttask; ?></span>

                                                </span>

                                                <?php //} 

                                                ?>

                                            </span>

                                            <img style="height: 100%;" src="{{ s3_public_url('frontcss/images/Task.png') }}">

                                        </div>

                                        </a>

                                        

                                        <a href="{{url('customers/memberhowtodo')}}">

                                            <div class="col-sm-4 crd">

                                                <img style="height: 100%;" src="{{ s3_public_url('frontcss/images/Howtodo.png') }}">

                                            </div>

                                        </a>

                                        

                                        <a href="{{url('/customers/membermessage')}}">

                                            <div class="col-sm-4 crd">

                                                <img style="height: 100%;" src="{{s3_public_url('MessageImages/Message-DMI-Header-Icon.png')}}">

                                            </div>

                                        </a>

                                        

                                        <a href="{{url('/customers/memberfaq')}}">

                                            <div class="col-sm-4 crd">

                                                <img style="height: 100%;" src="{{ s3_public_url('frontcss/images/FAQ.png') }}">

                                            </div>

                                        </a>

                                        

                                    </a>

                                    </div>



                                </ul>

                            </li>

                            <li id="fat-menu" class="dropdown" >

                                <a href="#" class="dropdown-toggle hovernone bell-btn" style="padding: 0;" id="drop3" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"> <img src="{{ s3_public_url('images/request.png') }}" style="width:auto !important;"> </a>

                                <ul class="dropdown-menu" aria-labelledby="drop3">

                                    <li><a href="{{url('customers/customersrequest')}}?tab=in"><i class="fa fa-user"></i> <span>Request Rec'd (In)</span></a></li>

                                    <li><a href="{{url('customers/customersrequest')}}?tab=out"><i class="fa fa-sign-out"></i><span>Request Sent (Out)</span></a></li>

                                </ul>

                            </li>

                        </ul>

                        

                    </div>



                    <div class="col-sm-9" style="padding-right: 0;">

                        <ul class="nav navbar-nav navbar-right">



                            <li id="fat-menu" class="top_name dropdown" style="text-align:center !important;float:initial !important; margin: 0 auto;position: relative;">

                                <a href="#" style="width: fit-content !important;margin-left: auto;margin-right: auto;" class="dropdown-toggle user-dropdown" data-toggle="dropdown"><i class="fa fa-user"></i> <span> <?php echo e(Auth::user()->fname ?? ''); ?> <?php echo e(Auth::user()->lname ?? ''); ?> </span> <i class="caret"></i></a>

                                <ul class="dropdown-menu">

                                    <li><a href="{{url('customers/memberprofile')}}"><i class="fa fa-user"></i> <span>My Profile</span></a></li>

                                    <li> <a href="{{url('customers/customersemailaccess')}}"><i class="fa fa-envelope"></i> <span>Email Access</span></a></li>

                                    <li><a href="{{ route('customers.logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();"><i class="fa fa-sign-out"></i><span>Logout</span></a></li>



                                    <form id="logout-form" action="{{ route('customers.logout') }}" method="POST" style="display: none;">

                                        {{ csrf_field() }}

                                    </form>

                            </li>

                        </ul>



                        </li>

                        <li class="search-li">

                            <form autocomplete="off" role="form" id="saveForm" action="#" method="GET">

                                <div class="searchboxmain">

                                    <select class="form-control" name="search_types" id="search_types" required="" style="border-radius: 38px;">

                                        <option>Select</option>

                                        <option value="Member" selected>Member</option>

                                    </select>

                                    <input type="text" class="form-control typeahead" id="searchName" name="keyword" placeholder="Search ..." value="{{old('keyword')}}">

                                    <a class="btn-action btn-action-header btn-view-edit btn-primary" style="background:#367fa9 !important;padding: 5px 17px;margin-left: 7px;" id="reset"><i class="fa fa-search"></i></a>

                                    <ul id="searchList"></ul>

                                </div>

                            </form>

                        </li>

                        </ul>

                    </div>

                </div>

				</div>

			</div>

		</nav>

		<!-- END NAVBAR -->



        <!-- Modal Convesation Start-->

<div id="myModalcustomershseet" class="modal fade" role="dialog">

    <div class="modal-dialog" style="max-width:680px;">

        <form method="post" id="saveConversation" action="{{route('addcoversationsheetscustomers')}}" class="form-horizontal" enctype="multipart/form-data">

            {{csrf_field()}}



            <!-- Modal content-->

            <div class="modal-content">

                <div class="modal-header icon-header">

                    <h4 class="modal-title"  style="font-weight:700;">Conversation Sheet</h4>

                    <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>

                </div>

                <div class="modal-body" style="width:100%;">

                    <div>

                        <div class="form-group pll-0">

                            <label class="control-label col-md-3 col-xs-12 text-right ws-n px-0"><strong>Date :</strong></label>

                            <div class="col-md-3 col-xs-4">

                                <!--<input type="text" class="form-control effective_date2"/>-->

                                <input type="text" name="date" id="date" class="form-control" value="{{date('m/d/Y')}}" placeholder="Date" readonly style="">

                            </div>

                            

                            <label class="control-label col-md-1 col-xs-12 text-right px-0 ws-n plll-0"><strong>Day :</strong></label>

                            <div class="col-md-2 col-xs-4 pr-0">

                            <input type="text" name="day" id="day" class="form-control" placeholder="Day" value="{{date('l')}}" readonly style="padding-right: 0;">

                            </div>

                            

                            <label class="control-label col-md-1 col-xs-12 text-right px-0 ws-n "><strong>Time :</strong></label>

                            <div class="col-md-2 col-xs-4">

                            <input type="text" name="time" id="time" class="form-control" value="{{date('g:i a')}}" placeholder="Time" readonly style="">

                            </div>

                            

                        </div>

                        

                        <div class="form-group pll-0{{ $errors->has('type_user') ? ' has-error' : '' }}  "  style="margin-top: 10px;">

                            

                            <label class="control-label col-md-3 col-xs-12 text-right ws-n px-0"><strong>Select :</strong></label>

                            <div class="col-md-6 pr-0" >

                                <div class="d-flex">

                                    <select class="form-control fsc-input select2" name="type_user" id="type_user" required>

                                        <option value="">Select</option>

                                        <option value="Member">Member</option>

                                    </select>

                                </div>



                                @if($errors->has('type_user'))

                                <span class="help-block">

                                    <strong>{{ $errors->first('type_user') }}</strong>

                                </span>

                                @endif

                            </div>

                        </div>

                        

                        <div class="form-group pll-0" id="employeeuserid" style="display:none;">

                            <div class="">

                                <label class="control-label col-md-3 text-right"><strong>EE-User :</strong></label>

                                <div class="col-md-6 pr-0" >

                            <div class="d-flex">

                                <select class="form-control filterwithwhom select2" id="filterwithwhom" name="employeeuserid">

                                    <option value="">Select</option>

                                    @foreach($listemployeeuser as $employee)

                                    <option value="{{$employee->id}}">{{$employee->fname}} {{$employee->mname}} {{$employee->lname}}</option>

                                    @endforeach

                                </select>

                                </div>

                                </div>

                            </div>

                        </div>



                        <div class="form-group pll-0" id="insurancecompanyid" style="display:none;">

                            

                            <label class="control-label col-md-3 col-xs-12 text-right ws-n px-0" ><strong>Insurance Company :</strong></label>

                            <div class="col-md-6 pr-0" >

                            <div class="d-flex">

                                <select class="form-control filterwithwhom select2" name="insurancecompanyid" id="empinsurancecompanyid">

                                    <option value="">Select</option>

                                    

                                    @foreach($insuranceCompany as $Company)

                                    <option value="{{$Company->id}}">{{$Company->company_name}}</option>

                                    @endforeach

                                </select>

                            </div>

                            </div>

                        </div>



                        <div class="form-group pll-0" id="customerid" style="display:none;">

                            <label class="control-label col-md-3 col-xs-12 text-right ws-n px-0"><strong>Customer :</strong></label>

                            <div class="col-md-6 pr-0" >

                                <div class="d-flex">

                                <select class="form-control filterwithwhom select2" name="customerid" id="empcustomerid" readonly style="pointer-events:none;appreaces:none;">

                                    <option value="">Select</option>

                                    @foreach($customers as $customer)

                                    <option value="{{$customer->id}}" <?php if($customer->id == Auth::user()->id) { echo 'selected'; } ?>>{{$customer->filename}} || {{$customer->company_name}} || {{$customer->telephone1}}</option>

                                    @endforeach

                                </select>

                                </div>

                            </div>

                            <div class="col-md-1" style="top: 0; right: -20px;">

                                <a href="{{ url('customers/memberprofile') }}" target="_blank">

                                    <img src="{{ s3_public_url('storage/insuranceCompanylogo/Conv.png') }}" style="height: 20px;">

                                </a>

                            </div>

                        </div>



                        <div class="form-group pll-0" id="agentbrokerid" style="display:none;">

                            <label class="control-label col-md-3 col-xs-12 text-right ws-n px-0" ><strong>Agent / Agency :</strong></label>

                            <div class="col-md-6 pr-0" >

                                <div class="d-flex">

                                <select class="form-control filterwithwhom select2" name="agentbrokerid" id="empagentbrokerid">

                                    <option value="">Select</option>

                                    @foreach($agentBroker as $agt)

                                    @if(!empty($agt->fname) || !empty($agt->lname))

                                            <option value="{{$agt->id}}">{{$agt->fname}} {{$agt->mname}} {{$agt->lname}}</option>

                                            @endif

                                    @endforeach

                                </select>

                                </div>

                            </div>                            

                        </div>



                        <div class="form-group pll-0">

                        <label class="control-label col-md-3 col-xs-12 text-right ws-n px-0"><strong>Subject to :</strong></label>

                            <div class="col-md-6 pr-0" >

                                <div class="d-flex">

                            <select class="form-control select2" name="conrelatedname" id="conrelatedname" required>

                                <option value="">Select</option>

                                @foreach($relatedNames as $relatedNames)

                                <option value="{{$relatedNames->relatednames}}">{{$relatedNames->relatednames}}</option>

                                @endforeach

                            </select>

                            </div>

                            @if($errors->has('conrelatedname'))

                                <span class="help-block">

                                    <strong>{{ $errors->first('conrelatedname') }}</strong>

                                </span>

                                @endif

                            </div>

                            <div class="col-md-3 col-xs-12 pm-btn" style="">

                                <a class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModal" class="redius"><i class="fa fa-plus"></i></a> &nbsp;&nbsp;&nbsp;

                                <a class="btn btn-primary modalConveration" data-toggle="modal" data-target="#basicExampleModal3" class="redius" style="margin-left: -18px;"><i class="fa fa-minus"></i></a>

                            </div>

                        </div>



                        <div class="form-group pll-0">

                            <label class="control-label col-md-3 col-xs-12 text-right ws-n px-0">

                                <strong>With Whom :</strong>

                            </label>

                            <div class="col-md-6 pr-0" >

                            <div class="d-flex">

                                <select class="form-control valid" name="withwhom" id="addwithwhomss" style="width: 100%;" aria-invalid="false">

                                    <option value="">Select</option>

                                    <option value="Other">Other</option>

                                </select>

                            </div>

                            </div>

                        </div>



                        <div class="form-group pll-0" id="othernamess" style="display: none;">

                            <label class="control-label col-md-3 col-xs-12 text-right ws-n px-0"><strong>Other Name :</strong></label>

                            <div class="col-md-6 pr-0" >

                            <div class="d-flex">

                                <input type="text" class="form-control" name="othernamess">

                            </div>

                            </div>

                        </div>



                        <div class="form-group pll-0">

                          

                            <label class="control-label col-md-3 col-xs-12 text-right ws-n px-0"><strong>Detail :</strong></label>

                            <div class="col-md-6 pr-0" >

                            <div class="d-flex">

                                <textarea rows="3" cols="12" class="form-control" name="connotes"> </textarea>

                            </div>

                            </div>

                        </div>



                    </div>

                </div>

                <div class="modal-footer" style="text-align: center;">

                    <div class="btn-box">

                        <ul style="margin-top: 0; display: inline-flex; gap: 10px; list-style: none; padding: 0;">

                            <li><input class="btn_new_save" id="recInserts" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;margin: 0;"></li>

                            <li><a class="btn_new_cancel" data-dismiss="modal" style="cursor: pointer; padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;margin: 0; display: flex; align-items: center; justify-content: center;">Cancel</a></li>

                        </ul>

                    </div>

                </div>

            </div>

        </form>

    </div>

</div>

<!-- Modal Convesation End-->



<!--Modal Notes Start-->

<div id="myModalnotes" class="modal fade" role="dialog">

    <div class="modal-dialog">

        <form method="post" id="addNotes" action="{{route('customeraddnotesrelateds')}}" class="form-horizontal" enctype="multipart/form-data">

            {{csrf_field()}}

            <input type="hidden" id="moduletoredirect_note" name="moduletoredirect_note">



            <!-- Modal content-->

            <div class="modal-content" style=" padding: 0 !important;">

                <div class="modal-header icon-header">

                    <span class="pull-left col-md-4 NoteTitleLeft" style="font-weight:700;"></span>

                    <h4 class="modal-title col-md-4" style="font-weight:700;">Add Note</h4>

                    <span class="pull-right col-md-4 NoteTitleRight" style="font-weight:700;text-align:right;"></span>

                    <button type="button" class="close close-btn" data-dismiss="modal" id="CloseNoteModal" style="position: absolute;float: right;right: 0;">×</button>

                </div>

                <div class="modal-body" style="width:100%;">



                    <div  class="row">

                        <div class="form-group pll-0">

                            <label class="control-label col-md-3 col-xs-12 text-right ws-n px-0"><strong>Date :</strong></label>

                            <div class="col-md-3 col-xs-4">

                                <!--<input type="text" class="form-control effective_date2"/>-->

                                <input type="text" name="notedate" id="date" class="form-control" value="{{date('m/d/Y')}}" placeholder="Date" readonly style="">

                            </div>                        

                        

                            <label class="control-label col-md-1 col-xs-12 text-right px-0 ws-n" style="width: 57px;"><strong>Day :</strong></label>

                            <div class="col-md-2 col-xs-4" style="width: 155px;">

                                <input type="text" name="noteday" id="day2" class="form-control" placeholder="Day" value="{{date('l')}}" readonly style="">

                            </div>

                        

                            <label class="control-label col-md-1 col-xs-12 text-right px-0 ws-n"><strong>Time :</strong></label>

                            <div class="col-md-2 col-xs-4">

                                <input type="text" name="notetime" id="time2" class="form-control" value="{{date("g:i a")}}" placeholder="Time" readonly style="">

                            </div>

                            

                        </div>

                        <div class="form-group pll-0{{ $errors->has('notesrelateds') ? ' has-error' : '' }} " style="margin-top: 10px;">

                            <label class="control-label col-md-3 text-right"><strong>Select :</strong></label>

                            <div class="col-md-3">

                                <div class="d-flex">

                                    <select class="form-control fsc-input select2" name="notetype_user" id="notetype_user" required>

                                        <option value="Select">Select</option>

                                        <option>Member</option>

                                    </select>

                                </div>

                            </div>

                            <div class="col-md-6">

                                <label class="control-label col-md-3 p-0" style="margin-top: 5px;"><strong>Type of Note: <span class="star-required"></span></strong></label>

                                <div class="col-md-9 pr-0" style="">

                                    <select class="form-control not" name="notesrelatedcat" id="notesrelatedcat" required="" style="" aria-required="true">

                                        <option value="">Select</option>

                                        <option>Permenant Note</option>

                                        <option>Temporary Note</option>

                                    </select>

                                </div>

                            </div>

                        </div>

                       

                            <div class="form-group pll-0{{ $errors->has('notesrelated') ? ' has-error' : '' }} ">

                                <label class="control-label col-md-3  col-xs-12 text-right ws-n px-0"><strong>Subject :</strong> <span class="star-required"></span></label>

                                <div class="col-md-6">

                                    <div class="d-flex">

                                        <select class="form-control select2" name="noterelated" id="notesrelatednames" required>

                                            <option value="">Select</option>

                                            @foreach($notesRelated as $notesRelated)

                                            <option value="{{$notesRelated->notesrelated}}">{{$notesRelated->notesrelated}}</option>

                                            @endforeach

                                        </select>

                                    </div>

                                        @if($errors->has('notesrelated'))0

                                        <span class="help-block">

                                            <strong>{{ $errors->first('notesrelated') }}</strong>

                                        </span>

                                        @endif

                                </div>

                                

                                <div class="col-md-3 pm-btn col-xs-12 " style="">

                                    <a href="#" class="btn btn-primary" style="margin: 0;" data-toggle="modal" data-target="#basicExampleModalNotes" class="redius"><i class="fa fa-plus"></i></a>&nbsp;&nbsp;&nbsp;

                                    <a href="#" class="btn btn-primary modalsubjects" data-toggle="modal" data-target="#basicExampleModal4" class="redius" style="margin-right: 0;"><i class="fa fa-minus"></i></a>

                                </div>

                            

                        </div>





                        <div class="form-group pll-0" id="noteemployeeuserid" style="display:none;">

                           

                                <label class="control-label col-md-3 col-xs-12 text-right ws-n px-0"><strong>EE-User :</strong> <span class="star-required"></span></label>

                                <div class="col-md-9">

                                    <select class="form-control filterwithwhomnote select2" name="noteemployeeuserid" id="empnoteemployeeuserid">

                                        <option value="">Select</option>

                                        @foreach($listemployeeuser as $employee)

                                        <option value="{{$employee->id}}">{{$employee->fname}} {{$employee->mname}} {{$employee->lname}}</option>

                                        @endforeach

                                    </select>

                                </div>

                            

                        </div>



                        <div class="form-group pll-0" id="noteinsurancecompanyid" style="display:none;">

                            

                                <label class="control-label col-md-3 col-xs-12 text-right ws-n px-0"><strong>Insurance Company :</strong> <span class="star-required"></span></label>

                                <div class="col-md-9">

                                    <select class="form-control filterwithwhomnote select2" name="noteinsurancecompanyid" id="noteinsurancecompany">

                                        <option value="">Select</option>

                                        @foreach($insuranceCompany as $Company)

                                        <option value="{{$Company->id}}">{{$Company->company_name}}</option>

                                        @endforeach

                                    </select>

                                </div>

                          

                        </div>



                        <div class="form-group pll-0" id="notecustomerid" style="display:none;">

                            <label class="control-label col-md-3 col-xs-12 text-right ws-n px-0"><strong>Customer :</strong> <span class="star-required"></span></label>

                            <div class="col-md-8">

                                <select class="form-control filterwithwhomnote notecustomerid select2" name="notecustomerid" id="notecustomername" style="pointer-events:none;appreaces:none;">

                                    <option value="">Select</option>

                                    @foreach($customers as $customer)

                                    <option value="{{$customer->id}}" <?php if($customer->id == Auth::user()->id) { echo 'selected'; } ?>>{{$customer->fname}} {{$customer->mname}} {{$customer->lname}}</option>

                                    @endforeach

                                </select>

                            </div>

                            <div class="col-md-1" style="top: 0; right: 15px;">

                                <a href="{{ url('customers/memberprofile') }}" target="_blank">

                                    <img src="{{ s3_public_url('storage/insuranceCompanylogo/Conv.png')}}" style="height: 20px;">

                                </a>

                            </div>

                        </div>



                        <div class="form-group pll-0" id="noteagentbrokerid" style="display:none;">

                   

                                <label class="control-label col-md-3 col-xs-12 text-right ws-n px-0  ws-n"><strong>Agent / Agency :</strong> <span class="star-required"></span></label>

                                <div class="col-md-9">

                                    <select class="form-control filterwithwhomnote noteagentagency select2" name="noteagentagency" id="noteagentagency">

                                        <option value="">Select</option>

                                        @foreach($agentBroker as $agt)

                                            @if(!empty($agt->fname) || !empty($agt->lname))

                                            <option value="{{$agt->id}}">{{$agt->fname}} {{$agt->mname}} {{$agt->lname}}</option>

                                            @endif

                                        @endforeach

                                    </select>

                                </div>

                      

                        </div>

                       

                        <div class="form-group pll-0">

                                    <label class="control-label col-md-3 col-xs-12 text-right ws-n px-0">

                                        <strong>With Whom :</strong>

                                    </label>

                                    <div class="col-md-9">

                                        <select class="form-control valid" name="withwhomnote" id="noteaddwithwhoms_edit" style="width: 100%;" aria-invalid="false">

                                            <option value="">Select</option>

                                            <option value="Other">Other</option>

                                        </select>

                                    </div>

                                </div>



                                <div class="form-group pll-0" id="noteothername_edit" style="display: none;">

                                    <label class="control-label col-md-3 col-xs-12 text-right ws-n px-0"><strong>Other Name :</strong></label>

                                    <div class="col-md-9">

                                        <input type="text" class="form-control" name="noteothername">

                                    </div>

                                </div>



                        <div class="form-group pll-0">

                        

                            <label class="control-label col-md-3 col-xs-12 text-right ws-n px-0"><strong>Note :</strong></label>

                            <div class="col-md-9">

                                <textarea rows="3" cols="12" class="form-control" name="notes"> </textarea>

                            </div>

                           

                        </div>                        

                    </div>

                </div>

                

                <div class="modal-footer" style="text-align: center;">

                    <div class="btn-box">

                        <ul style="margin-top: 0; display: inline-flex; gap: 10px; list-style: none; padding: 0;">

                            <li><input class="btn_new_save" id="recInsert2" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;margin: 0;"></li>

                            <li><a class="btn_new_cancel" data-dismiss="modal" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;margin: 0; display: flex; align-items: center; justify-content: center;">Cancel</a></li>

                        </ul>

                    </div>

                </div>



            </div>



        </form>

    </div>

</div>

<!--Modal Notes End-->

<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.js"></script>

<script>

    $(function() {

        $('#addNotes').validate({ // initialize the plugin

            rules: {

                noterelated: {

                    required: true,

                },

                notetype_user: {

                    required: true,

                },

                noteinsurancecompanyid: {

                    required: function() {

                        if ($('#notetype_user').val() == 'Insurance Company') {

                            return true;

                        } else {

                            return false;

                        }

                    }

                },

                noteemployeeuserid: {

                    required: function() {

                        if ($('#notetype_user').val() == 'EE-User') {

                            return true;

                        } else {

                            return false;

                        }

                    }

                },

                notecustomerid: {

                    required: function() {

                        if ($('#notetype_user').val() == 'Member') {

                            return true;

                        } else {

                            return false;

                        }

                    }

                },

                noteagentbrokerid: {

                    required: function() {

                        if ($('#notetype_user').val() == 'Agent/Agency') {

                            return true;

                        } else {

                            return false;

                        }

                    }

                },

                notesrelatedcat: {

                    required: true,

                }

            },

            messages: {

                noterelated: {

                    required: "This field is required.",

                },

                notetype_user: {

                    required: "This field is required.",

                },

                noteinsurancecompanyid: {

                    required: "This field is required.",

                },

                noteemployeeuserid: {

                    required: "This field is required.",

                },

                notecustomerid: {

                    required: "This field is required.",

                },

                noteagentbrokerid: {

                    required: "This field is required.",

                },

                notesrelatedcat: {

                    required: "This field is required.",

                },

            },

        });

    });

</script>



<script>

    $(function() {

        $('#saveConversation').validate({ // initialize the plugin

            rules: {

                type_user: {

                    required: true, 

                },

                 conrelatedname: {

                    required: true, 

                },

                 employeeuserid: {

                    required: true, 

                },

                 insurancecompanyid: {

                    required: true, 

                },

                 customerid: {

                    required: true, 

                },

                 agentbrokerid: {

                    required: true, 

                },

            },

            messages: {

                type_user:{

                    required : "This field is required.",

                },

                 conrelatedname:{

                    required : "This field is required.",

                },

                employeeuserid:{

                    required : "This field is required.",

                },

                 insurancecompanyid:{

                    required : "This field is required.",

                },

                customerid:{

                    required : "This field is required.",

                },

                 agentbrokerid:{

                    required : "This field is required.",

                },

            },

        });

    });

</script>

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

       <span class="ahref" id="modalEdit"><a href class="btn btn-primary modalEdit" style="border:1px solid #3c8dbc !important;background:#3c8dbc !important;color:#fff!important;width:13%;">Go</a></span>&nbsp;&nbsp;<button type="button" class="btn btn-default close-btn" data-dismiss="modal">Cancel</button>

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

                                <th>Employee / User</th>

                                <th>For Whom</th>

                                <th>Subject</th>

                                <th>Status</th>

                                <th>Send By</th>

                                <th>Action</th>

								</tr>

							</thead>

							 <tbody> 

                                <?php

                                ?>

                             

                                <?php 

                                    $task= DB::table('tasks')->orderBy('created_at', 'DESC')->get();

                                    $emp = DB::table('employees')->get();

                                    $clients =DB::table('commonregisters')->get();

                                    ?>

                             @foreach($task as $com)

                                <?php 

                                $color = DB::table('general_settings')->first();

                                $class = '';

                                if($com->priority == "Regular") {

                                    $class = $color->Regular;

                                } else if($com->priority == "Very Urgent") {

                                    $class = $color->veryurgent;

                                } else if($com->priority == "Urgent") {

                                    $class = $color->Urgent;

                                }?>

                                <tr>

                                    

                                <td>@if($com->created_at!='') {!! date('m/d/Y',strtotime($com->created_at)) !!}----{{$com->time}}@endif</td>

                                    <td style="background-color:{{$class}};">{{$com->priority}}</td>

                                    <td>@foreach($empfsc as $com2) @if($com->employeeid==$com2->id) {{ucwords($com2->fname)}} {{ucwords($com2->mname)}} {{ucwords($com2->lname)}} @endif @endforeach</td>

                                        <?php $insurancecompany = DB::table('insurancecompany')->where('id', $com->insurance_company)->first();

                                            $agent = DB::table('agents')->where('id', $com->insurance_company)->first();

                                            $member = DB::table('customers')->where('id', $com->insurance_company)->first(); ?>

                                        <td>

                                            @if ($com->whone == 'Insurance Company') 



                                            @if (!is_null($insurancecompany))

                                                <!-- <a href="{{ url('customers/membercompany/' . $insurancecompany->id . '/edit') }}"> -->

                                                    {{ $insurancecompany->insuranceid ?? '' }} <br> Insurance Company  

                                                    ({{ $insurancecompany->company_name ?? '' }})

                                               <!--  </a> -->

                                            @endif



                                                @elseif ($com->whone == 'Agent / Agency')

                                                @if (!is_null($agent))

                                              <!--   <a href="{{ url('customers/memberagent/' . $agent->id . '/edit') }}"> -->

                                                {{$agent->agent_id ?? ''}} <br> Agent

                                                ({{$agent->fname ?? ''}} {{$agent->lname ?? ''}})

                                                <!-- </a> -->

                                                @endif



                                                @elseif ($com->whone == 'Member')

                                                @if (!is_null($member))

                                              <!--   <a href="{{ url('customers/memberprofile') }}"> -->

                                                {{$member->filename ?? ''}} <br> Member

                                                ({{$member->fname ?? ''}} {{$member->lname ?? ''}})

                                              <!--   </a> -->

                                                @endif

                                                @else

                                                Other

                                                ({{$com->insurance_company ?? ''}})



                                                @endif

                                        

                                                

                                            </td>

                                    <td>{{$com->title}}</td>



                                        @php

                              $color = DB::table('general_settings')->first();

                              $todaywork = DB::table('todays_work')->where('emp_id',$com->employeeid)->where('clientid',$com->insurance_company)->where('type',$com->title)->orderby('id','desc')->first();

                                 $status = "";

                                 if(isset($todaywork)) {

                                          if($todaywork->work_status == null) {

                                             $status = "Work Started";

                                             $colorcode = ' #FFFF00 !important;';

                                          } else if($todaywork->work_status == 'Work Under Process') {

                                             $status = "Work Under Process";

                                             $colorcode = '#5b67a4 !important;';

                                          } elseif($todaywork->work_status == 'Work Hold') {

                                             $status = "Work Hold";

                                             $colorcode = '#5b67a4 !important;';

                                          } elseif($todaywork->work_status == 'Discussion') {

                                             $status = "Discussion";

                                             $colorcode = '#5b67a4 !important;';

                                          } elseif($todaywork->work_status == 'Ready for Cheked') {

                                             $status = "Done";

                                             $colorcode = $color->Work_Status_done;

                                          }else{

                                             $status = '';

                                             $colorcode='';

                                          }

                                          

                                 } else {

                                       if($com->status == 1) {

                                          $status = "Send";

                                          $colorcode = $color->Work_Status_ColorPlaningsend;

                                       } elseif($com->status == 2) {

                                          $status = "Received";

                                          $colorcode = $color->Work_Status_ColorPlaningreceived;

                                       } elseif($com->status == 3) {

                                          $status = "On Hold";

                                          $colorcode = $color->Work_Status_ColorWork_Hold;

                                       } elseif($com->status == 4) {

                                          $status = "Under Process";

                                          $colorcode = $color->Work_Status_ColorPlaningunder_process;

                                       } elseif($com->status == 5) {

                                          $status = "Waiting";

                                          $colorcode = $color->Work_Status_ColorPlaningwaiting;

                                       } elseif($com->status == 6) {

                                          $status = "Done";

                                          $colorcode = $color->Work_Status_ColorPlaningwaitingdone	;

                                       }else{

                                          $colorcode='';

                                       }

                                 }

                              @endphp



                               <td style='background:{{$colorcode}} !important;width:14%;'>{{$status}}</td>



                               <?php $users = DB::table('users')->where('id', $com->admin_id)->first();

                                            $employee = DB::table('employees')->where('id', $com->sendby)->first(); ?>

                                            <td>

                                        @if($com->admin_id)

                                        {{ $users->mr ?? '' }} {{ $users->first_name ?? '' }} {{ $users->last_name ?? ''}}

                                            @else 

                                            {{ $employee->nametype ?? '' }} {{ $employee->fname ?? '' }} {{ $employee->lname ?? ''}}

                                        @endif

                                        </td>



                                        @foreach($emp as $com1)

                                            @if(isset($com1->name)){{ ucwords($com1->name) }}@endif

                                            

                                        @endforeach

                                        </td>



                                    <td style="text-align:center;"><a class="btn-action btn-view-edit" style="background:white;" href="{{route('membertask.edit',$com->id)}}"><i class="fa fa-edit" style="color:#3b98c8"></i></a></td>

                                </tr>

                                @endforeach

							    <!-- @foreach($task as $com)

			

							

								<tr>

								    

									<td style="width:10%">{{date('M/d/Y',strtotime($com->created_at))}}</td>

									

							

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

            <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>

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

    <div class="modal-dialog" role="document"style="width: 600px;">

        <div class="modal-content" style=" padding: 0 !important;">

            <div class="modal-header icon-header" style="">

                <h4 class="modal-title" id="exampleModalLabel" style="">Subject to Conversation</h4>

                <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">

                    <span aria-hidden="true">&times;</span>

                </button>



            </div>

            <form action="" method="post" id="ajax1">

                {{csrf_field()}}

                <div class="modal-body" style="width:100%;">



                <div class="form-group">

                    <div class="col-xs-11">

                        <input type="text" id="newrelatednames" name="newopt" class="form-control" placeholder="Related Name" />

                    </div>

                    <div class="col-xs-1 purchase_estimate_date-asterisknewrelatednames error input-group" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                </div>



                </div>

                

                <div class="modal-footer" style="justify-content: center;">

                <div class="btn-box">

                    <ul style="margin-top: 0; padding: 0; display: flex; gap: 10px; list-style: none; justify-content: center;">

                        <li><button type="button" id="addrelatednamess" class="btn btn_new_save" style="margin: 0; border-radius: 7px !important;">Save</button></li>

                        <li><button type="button" class="btn_new_cancel" style="margin: 0; border-radius: 7px !important;" data-dismiss="modal">Cancel</button></li>

                    </ul>

                </div>

            </div>





            </form>

        </div>

    </div>

</div>

 <!--Add plus value Model End-->



 <!--Minus Convesation value Model Start-->

 <div class="modal fade" id="basicExampleModal3" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="z-index: 1051;">

  <div class="modal-dialog" role="document">

    <div class="modal-content" style="width:800px; padding: 0 !important;">

      <div class="modal-header icon-header">

        <h4 class="modal-title" id="exampleModalLabel" style="text-align:center;color:#000;">Subject to Convesation<button type="button" class="close" data-dismiss="modal" aria-label="Close">

          <span aria-hidden="true">&times;</span>

        </button></h4>

        

      </div>

      <div class="modal-body" id="minus-converation-model-body" style="padding:0px !important; width:800px;">

          

      </div>

      <div class="modal-footer" style="text-align:center;">

        <button type="button" style="margin-top:10px;border:1px solid;" class="btn btn-secondary" data-dismiss="modal">Cancel</button>

      </div>

    </div>

  </div>

</div>

 

<!--MinusConvesation value Model End-->



<!-- Complaint Start -->



<div id="modalComplaint" class="modal fade" role="dialog">



   <div class="modal-dialog" style="width:850px;">



      <form method="post" action="" class="form-horizontal" enctype="multipart/form-data">



         <div class="modal-content">



            <div class="modal-header" style="border-bottom: 2px solid #397a10 !important; padding-right: 5px !important;">



               <h3 class="modal-title"><b>Complaint</b> </h3>



               <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>



            </div>



            <div class="modal-body" style="display: block !important;">



               <div class="table-responsive">



                  <table class="table table-bordered">



                     <thead>



                        <tr>



                           <th>No</th>



                           <th>Date</th>



                           <th>Subject</th>



                           <th>Complaint From</th>



                           <th>Status</th>



                        </tr>



                     </thead>



                     <tbody>

                         <?php

                                $getcomplaint=DB::table('complaint')->get();

                                $comi=1;                    

                                foreach($getcomplaint as $getcompl)

                                {



                            ?>

                        <tr>



                           <td>{{$comi}}</td>



                           <td><?php 

                                    $date = new DateTime($getcompl->create_at);

                                        echo $date->format('m/d/Y');

                                    ?></td>



                           <td>{{$getcompl->subject}}</td>



                           <td>{{$getcompl->complain_from}}</td>



                           <td><?php 

                                       if($getcompl->status=='1')

                                       {

                                         echo "In Process";

                                       }

                                       elseif($getcompl->status=='2')

                                       {

                                            echo 'Work Allocate';

                                       }

                                       ?></td>



                        </tr>

                           <?php

                            $comi++;

                            } ?>

                     </tbody>



                  </table>



               </div>



            </div>



            <div class="modal-footer">

               <div class="btn-box">

                  <ul>

                     <li>

                        <a href="{{ url('customers/memcomplaint')}}" class="taskList">Complaint List</a>

                     </li>

                     <li><button type="button" class="btn_new_cancel" style=" padding: 0px !important;height: 26px !important; width: 78px !important; border-radius: 7px !important;margin-bottom: 0;" data-dismiss="modal">Cancel</button></li>

                  </ul>

               </div>



               <!-- <button type="button" class="btn btn-default" data-dismiss="modal">Close</button> -->



            </div>



         </div>



      </form>



   </div>



</div>



<!-- Compolaint modal end -->



<!--Add plus Notes Value Model Start-->

<div class="modal fade" id="basicExampleModalNotes" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="z-index: 1051;">

    <div class="modal-dialog" role="document"style="width: 600px;">

        <div class="modal-content" style=" padding: 0 !important;">

            <div class="modal-header icon-header" style="">

                <h4 class="modal-title" id="exampleModalLabel" style="">Subject to Notes</h4>

                <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">

                    <span aria-hidden="true">&times;</span>

                </button>



            </div>

            <form action="" method="post" id="ajax2">

                {{csrf_field()}}

                <div class="modal-body" style="width:100%;">



                <div class="form-group">

                    <div class="col-xs-11">

                        <input type="text" id="newnotesrelated" name="newopt2" class="form-control" placeholder="Related Name" />

                    </div>

                    <div class="col-xs-1 purchase_estimate_date-asterisknewnotesrelated error input-group" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                </div>



                </div>

                

                <div class="modal-footer" style="justify-content: center;">

                <div class="btn-box">

                    <ul style="margin-top: 0; padding: 0; display: flex; gap: 10px; list-style: none; justify-content: center;">

                        <li><button type="button" id="notesrelateds" class="btn btn_new_save" style="margin: 0; border-radius: 7px !important;">Save</button></li>

                        <li><button type="button" class="btn_new_cancel" style="margin: 0; border-radius: 7px !important;" data-dismiss="modal">Cancel</button></li>

                    </ul>

                </div>

            </div>





            </form>

        </div>

    </div>

</div>

 <!--Add plus value Model End-->

 

 <!--Minus Notes value Model Start-->

 <div class="modal fade" id="basicExampleModal4" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="z-index: 1051;">

  <div class="modal-dialog" role="document" >

    <div class="modal-content" style="width:800px; padding: 0 !important;">

      <div class="modal-header icon-header" style="">

        <h4 class="modal-title" id="exampleModalLabel" style="text-align:center;color:#000;">Subject to Notes<button type="button" class="close" data-dismiss="modal" aria-label="Close">

          <span aria-hidden="true">&times;</span>

        </button></h4>

        

      </div>

      <div class="modal-body" id="minus-notes-model-body" style="background:#ffff99;padding:0px !important; width:800px;">

          

      </div>

      <div class="modal-footer" style="text-align:center;">

        <button type="button" style="margin-top:10px;border:1px solid; background-color: red;" class="btn btn-primary" data-dismiss="modal">Cancel</button>

      </div>

    </div>

  </div>

</div>

<!--Minus Notes value Model End-->

<div id="UserrightsModaldelete" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="UserrightsModaldelete" aria-hidden="true">

	<div class="modal-dialog" role="document" style="width: 500px;">

		<div class="modal-content">

			<div class="modal-header" style="text-align: center;position: relative;display: block;">

				<h5 class="modal-title" id="sessionExpiryModalLabel">Data In Use</h5>

				<button type="button" class="close" data-dismiss="modal" aria-label="Close" style="position: absolute; top: 0; right: 8px;">

					<span aria-hidden="true">&times;</span>

				</button>

			</div>

			<div class="modal-body">

				<p style="margin-left: 146px;text-align: center;">

					This data is already being used elsewhere. Please remove it from there first before deleting this item

				</p>

			</div>

		</div>

	</div>

</div>

<script>

   

        

        $.ajaxSetup({

           headers: {

               'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')

           }

        });

       

        $(function()

        {

           

                $('#notesrelateds').click(function () { //alert();

             var newopt2 = $('#newnotesrelated').val();

             

             if (newopt2 == '') {

                 alert('Please enter something!');

                 return;

             }

             var i = 0;

            //check if the option value is already in the select box

             $('#notesrelatednames option').each(function (index) {

                 if ($(this).val() == newopt2) {

                    i = i + 1;

                     alert('Duplicate option, Please enter new!');

                 }

             });

             if(i == 0)

             {

                $.ajax({

                type: "post",

                url: "{{route('notrelatednamescustomer')}}",

                dataType: "json",

                data: $('#ajax2').serialize(),

                success: function(data){

                    alert('Successfully Added');

                    $('#notesrelatednames').append(`<option value="${newopt2}">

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

                /* error: function(data){

                    alert("Successfully Added")

                } */

                });  

             }

              $('#basicExampleModalNotes').modal('hide');

         });    

         

         $('.close-btn').click(function(e) {



            $('.close-modal').hide();

            e.preventDefault();

            });



        });

</script>

<script>

    $('#addrelatednamess').click(function (e) { 

        e.preventDefault(); 



        var newopt = $('#newrelatednames').val().trim(); 



        if (newopt === '') {

            alert('Please enter something!');

            return;

        }



        // Check if the option already exists in the select box

        var duplicate = false;

        $('#vendor_product option').each(function () {

            if ($(this).val() === newopt) {

                alert('Duplicate option, Please enter a new one!');

                duplicate = true;

                return false; // Exit loop

            }

        });



        if (duplicate) return; // Stop execution if duplicate found



        $.ajax({

            type: "POST",

            url: "{{ route('memberrelatedname') }}",

            dataType: "json",

            data: $('#ajax1').serialize(),

            success: function (data) {

                alert('Successfully Added');



                // Append new option to all relevant dropdowns

                let option = `<option value="${newopt}">${newopt}</option>`;

                $('#conrelatedname, #conrelatednames, #conrelatedname_edit_conversation, #vendor_product').append(option);



                // Refresh specific div if needed

                $("#div").load(" #div > *");



                // Clear input field

                $("#newrelatednames").val('');



                // Hide modal after successful AJAX response

                $('#basicExampleModal').modal('hide');

            },

          

        });

    });

    </script>

<script>

        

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

                    

                    // console.log(response);

                    // Add response in Modal body

                    $('#minus-converation-model-body').html(response);



                    // Display Modal

                    $('#basicExampleModal3').modal('show'); 

                }

            });

        });



           

   </script>

    

<script>

    /* $(document).ready(function() {

        $('#searchName').keyup(function()

        {       

                var html_add="";

                var query = $(this).val();

                var search_types = $('#search_types').val();

                $('#searchList').empty();

                //alert(query); */



                $('#search_types').change(function () {



                $('#searchName').val(''); 



                $('#searchList').hide();



                });

                var path = "{{ route('autocomplete') }}";

                $('#searchName').keyup(function() {

                var html_add = "";

                var query = $(this).val();

                var search_types = $('#search_types').val();

                $('#searchList').empty();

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

                           html_add += '<li style="text-align:left;">' +

                                '<a onclick="myfun(' + value["id"] + ', \'' + value["type"] + '\')">';

                            if (value["type"] == 'Employee') {

                                html_add += '<span class="bgcolors" style="line-height: 65px;">' + 'e'.toUpperCase() + '</span>' +

                                    '<span class="clientalign" style="line-height: 65px;">' + value["unique_id"] + '</span>' +

                                    '<span class="entityname"><p>' + value["name"] + ' ' + value["mname"] + ' ' + value["lname"] + '</p><p>' + value["email"] + '</p><p>' + value["telephone1"] + '</p></span>';

                            }

                            if (value["type"] == 'User') {

                                html_add += '<span class="bgcolors" style="line-height: 65px;">' + 'u'.toUpperCase() + '</span>' +

                                    '<span class="clientalign" style="line-height: 65px;">' + value["unique_id"] + '</span>' +

                                    '<span class="entityname"><p>' + value["name"] + ' ' + value["mname"] + ' ' + value["lname"] + '</p><p>' + value["email"] + '</p><p>' + value["telephone1"] + '</p></span>';

                            }

                            if (value["type"] == 'Insurance Company' || value["type"] == 'Insurance Company Broker' || value["type"] == 'Insurance Company Wholesaler') {

                                if (value["email"] == null) {

                                    value["email"] = 'Email id not applicable';

                                }

                                html_add += '<span class="bgcolors" style="line-height: 65px;">' + 'ins'.toUpperCase() + '</span>' +

                                    '<span class="clientalign" style="line-height: 25px;">' + value["unique_id"] + '</span>' +

                                    '<span class="entityname"><p>' + value["name"] + '</p><p>' + value["email"] + '</p><p>' + value["telephone1"] + '</p></span>';

                            }

                            if (value["type"] == 'Agent') {

                                html_add += '<span class="bgcolors" style="line-height: 65px;">' + 'a/a'.toUpperCase() + '</span>' +

                                    '<span class="clientalign" style="line-height: 65px;">' + value["unique_id"] + '</span>' +

                                    '<span class="entityname"><p>' + value["name"] + ' ' + value["mname"] + ' ' + value["lname"] + '</p><p>' + value["basic_email"] + '</p><p>' + value["basic_telephone1"] + '</p></span>';

                            }

                            if (value["type"] == 'Agency') {

                                html_add += '<span class="bgcolors" style="line-height: 65px;">' + 'a/a'.toUpperCase() + '</span>' +

                                    '<span class="clientalign" style="line-height: 65px;">' + value["unique_id"] + '</span>' +

                                    '<span class="entityname"><p>' + value["company_name"] + '</p><p>' + value["basic_email"] + '</p><p>' + value["basic_telephone1"] + '</p></span>';

                            }

                            if (value["businesstype"] === 'Business') {

                                html_add += '<span class="bgcolors" style="line-height: 65px;">' + 'c'.toUpperCase() + '</span>' +

                                    '<span class="clientalign" style="line-height: 65px;">' + value["unique_id"] + '</span>' +

                                    '<span class="entityname"><p>' + value["company_name"] + '</p><p>' + value["fname"] + ' ' + value["mname"] + ' ' + value["lname"] + '</p><p>' + value["telephone1"] + '</p></span>';

                            }

                            else if (value["businesstype"] === 'Personal') {

                                html_add += '<span class="bgcolors" style="line-height: 65px;">' + 'c'.toUpperCase() + '</span>' +

                                    '<span class="clientalign" style="line-height: 65px;">' + value["unique_id"] + '</span>' +

                                    '<span class="entityname"><p>' + value["fname"] + ' ' + value["mname"] + ' ' + value["lname"] + '</p><p>' + value["telephone1"] + '</p><p>&nbsp;</p></span>';

                            }

                            if (value["type"] == 'Commercial' || value["type"] == 'Residential') {

                                if (value["email"] == null) {

                                    value["email"] = 'Email id not applicable';

                                }

                                var nametype = value["nametype"].charAt(0).toUpperCase() + value["nametype"].slice(1);

                                html_add += '<span class="bgcolors" style="line-height: 65px;">' + 'q'.toUpperCase() + '</span>' +

                                    '<span class="clientalign" style="line-height: 65px;">' + value["unique_id"] + '</span>' +

                                    '<span class="entityname"><p>' + nametype + ' ' + value["fname"] + ' ' + value["lname"] + '</p><p>' + value["email"] + '</p><p>' + value["cont_telephone_number1"] + '</p></span>';

                            }

                            if (value["type"] == 'Bank') {

                                html_add += '<span class="bgcolors" style="line-height: 65px;">' + 'b'.toUpperCase() + '</span>' +

                                    '<span class="clientalign" style="line-height: 65px;">' + value["routingnumber"] + '</span>' +

                                    '<span class="entityname"><p>' + value["bankname"] + '</p><p>' + value["bankwebsite"] + '</p><p>' + value["contactnumber"] + '</p></span>';

                            }

                            html_add += '</a></li>';

                        });

                                //console.log(html_add);return;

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

    

    </script>

    <script>

    $(document).ready(function() {

        $('.select2').select2({

            placeholder: "Select data",

            allowClear: true // Allows the user to clear their selection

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

                    var url = '{{route("memberemployee.edit",":id")}}';

                    url = url.replace(':id', data.id);

                    $(".modalEdit").attr("href", url);

                    $('#myTab a[href="#home"]').tab('show');



                  }

                  if(data.type == 'Customer'){

                    var url = '{{url("customers/memberprofile")}}';

                    url = url.replace(':id', data.id);

                    $(".modalEdit").attr("href", url);

                  }

                  if(data.usertype == 'Agent' || data.usertype == 'Agency'){

                    var url = '{{route("memberagent.edit",":id")}}';

                    url = url.replace(':id', data.id);

                    $(".modalEdit").attr("href", url);

                  }

                  if(data.type == 'Insurance Company' || data.type == 'Insurance Company Broker' || data.type == 'Insurance Company Wholesaler'){

                    var url = '{{route("membercompany.edit",":id")}}';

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

               }

            });

    }

  

$('#reset').click(function(e) {

    

    $('#searchName').val('');

    $('#searchList').empty();

});

    </script>

    <script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.js"></script>

     <script>

    $(document).on('click', '.deleterelated1', function() {

        var id = $(this).attr('id');

        var name = $(this).attr('data-name');

        if (confirm("Are you sure you want to Delete this data?")) {

            $.ajax({

                url: "{{route('removerelated.removerelated2')}}",

                mehtod: "get",

                data: {

                    id: id

                },

                 success:function(data)

                    {

                        alert(data);

                        if(data == 'Data Deleted')

                        {



                    $('#basicExampleModal3').modal('hide');

                    $("#conrelatedname option[value='" + name + "']").remove();

                    $("#conrelatednames option[value='" + name + "']").remove();

                }

            }



            })

        } else {

            return false;

        }

    });

        

        $(document).on('click', '.deletenotes1', function()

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

                        $("#notesrelatednames option[value='"+name+"']").detach();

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

             else if(thisss =='Member')

             {

                 $('#noteinsurancecompanyid').hide();

                 $('#noteemployeeuserid').hide();

                 $('#noteagentbrokerid').hide();

                 $('#notecustomerid').show();

             }

        });

        

        $('#type_user').on('change', function() {

            var thisss = $('#type_user').val();

            if (thisss == 'Insurance Company') {

                $('#insurancecompanyid').show();

                $('#employeeuserid').hide();

                $('#agentbrokerid').hide();

                $('#customerid').hide();

            } else if (thisss == 'EE-User') {

                $('#insurancecompanyid').hide();

                $('#employeeuserid').show();

                $('#agentbrokerid').hide();

                $('#customerid').hide();

            } else if (thisss == 'Agent/Agency') {

                $('#insurancecompanyid').hide();

                $('#employeeuserid').hide();

                $('#agentbrokerid').show();

                $('#customerid').hide();

            } else if (thisss == 'Member') {

                $('#insurancecompanyid').hide();

                $('#employeeuserid').hide();

                $('#agentbrokerid').hide();

                $('#customerid').show();

            }

        });



        $('.filterwithwhom').on('change', function () {

            var type = $("#type_user").val();



           if(type=="Agent/Agency")

    {

        var cid = $("#empagentbrokerid").val();



    }else if(type=="Insurance Company")

    {

        var cid = $("#empinsurancecompanyid").val();

    }else if(type=="Member")

    {

        var cid = $("#empcustomerid").val();

    }else if(type=="EE-User")

    {

        var cid = $("#filterwithwhom").val();

        //alert(cid);

    } else {

         var cid ='';

    }

    $.ajax({

        type: "POST",

        url: "{{ route('membergetwithwhomheader') }}",

        data: {

            _token: '{{ csrf_token() }}', 

            id: cid,

            type: type

        },

        dataType: "json",

        success: function (data) {

            $('#addwithwhomss').find("option:not([value=''],[value='Other'])").remove();



            if (data.withwhoms.length > 0) {

                data.withwhoms.forEach(function (item) {

                    if(type=="Agent/Agency")

                    {   

                        var fullName = (item.nametype || "") + " " + (item.fname || "") + " " + (item.mname || "") + " " + (item.lname || "");

                        fullName = fullName.trim();

                    }else if(type=="Insurance Company")

                    {

    

                       var fullName = (item.ins_name || "");

                        fullName = fullName.trim();

                    }

                    else if(type=="Member")

                    {

    

                       var fullName = (item.nametype || "") + " " + (item.first_name || "") + " " + (item.middle_name || "") + " " + (item.last_name || "");

                        fullName = fullName.trim();

                    }

                    else if(type=="EE-User")

                    {

                        fullName ='';

                    }

                  

                    if (fullName) {

                        $('#addwithwhomss').append(

                            `<option value="${fullName}">${fullName}</option>`

                        );

                    }

                });

            }

        }

    });

});

    });

</script>

<script>     

    $('#addwithwhomss').on('change', function () {

    if ($(this).val() === 'Other') {

        $('#othernamess').show();

    } else {

        $('#othernamess').hide();

    }

    });

</script>



<!-- note add -->

<script>

    $('.filterwithwhomnote').on('change', function () { 

    var type = $("#notetype_user").val();

    if(type=="Agent/Agency")

    {

        var cid = $(".noteagentagency").val();

    }else if(type=="Insurance Company")

    {

        var cid = $("#noteinsurancecompany").val();

    }else if(type=="Member")

    {

        var cid = $("#notecustomername").val();

    }else if(type=="EE-User")

    {

        var cid = $("#empnoteemployeeuserid").val();

    } else {

         var cid ='';

    }

    $.ajax({

        type: "POST",

        url: "{{ route('membergetwithwhomheadernote') }}",

        data: {

            _token: '{{ csrf_token() }}', 

            id: cid,

            type: type

        },

        dataType: "json",

        success: function (data) {

            $('#noteaddwithwhoms_edit').find("option:not([value=''],[value='Other'])").remove();



            if (data.withwhoms.length > 0) {

                data.withwhoms.forEach(function (item) {

                    if(type=="Agent/Agency")

                    {   

                        var fullName = (item.nametype || "") + " " + (item.fname || "") + " " + (item.mname || "") + " " + (item.lname || "");

                        fullName = fullName.trim();

                    }else if(type=="Insurance Company")

                    {

    

                       var fullName = (item.ins_name || "");

                        fullName = fullName.trim();

                    }

                    else if(type=="Member")

                    {

    

                       var fullName = (item.nametype || "") + " " + (item.first_name || "") + " " + (item.middle_name || "") + " " + (item.last_name || "");

                        fullName = fullName.trim();

                    }

                    else if(type=="EE-User")

                    {

                        fullName ='';

                    }

                    



                    if (fullName) {

                        $('#noteaddwithwhoms_edit').append(

                            `<option value="${fullName}">${fullName}</option>`

                        );

                    }

                });

            }

        }

    });

    });

        

        $('#noteaddwithwhoms_edit').on('change', function () {

        if ($(this).val() === 'Other') {

            $('#noteothername_edit').show();

        } else {

            $('#noteothername_edit').hide();

        }

    });

</script>



<script>

$('#type_user').change(function(e) {

        $('.purchase_estimate_date-asterisktype_user').hide();

    });

$('#conrelatedname').change(function(e) {

        $('.purchase_estimate_date-asteriskconrelatedname').hide();

    });

$('#employeeuserid').change(function(e) {

        $('.purchase_estimate_date-asteriskemployeeuserid').hide();

    });

$('#insurancecompanyid').change(function(e) {

        $('.purchase_estimate_date-asteriskinsurancecompanyid').hide();

    });

$('#customerid').change(function(e) {

        $('.purchase_estimate_date-asteriskcustomerid').hide();

    });

$('#agentbrokerid').change(function(e) {

        $('.purchase_estimate_date-asteriskagentbrokerid').hide();

    });

$('#notetype_user').change(function(e) {

        $('.purchase_estimate_date-asterisknotetype_user').hide();

    });

$('#notesrelatednames').change(function(e) {

        $('.purchase_estimate_date-asterisknotesrelatedname').hide();

    });

$('#noteemployeeuserid').change(function(e) {

        $('.purchase_estimate_date-asterisknoteemployeeuserid').hide();

    });

$('#noteinsurancecompanyid').change(function(e) {

        $('.purchase_estimate_date-asterisknoteinsurancecompanyid').hide();

    });

$('#notecustomerid').change(function(e) {

        $('.purchase_estimate_date-asterisknotecustomerid').hide();

    });

$('#noteagentbrokerid').change(function(e) {

        $('.purchase_estimate_date-asterisknoteagentbrokerid').hide();

    });

$('#notesrelatedcat').change(function(e) {

        $('.purchase_estimate_date-asterisknotesrelatedcat').hide();

    });

    $('#newrelatednames').keyup(function(e) {

        $('.purchase_estimate_date-asterisknewrelatednames').hide();

    });

$('#newnotesrelated').keyup(function(e) {

        $('.purchase_estimate_date-asterisknewnotesrelated').hide();

    }); 

</script>

<script>

$(document).ready(function() {

            var table = $('#sampleTable2').DataTable({

                dom: 'frtlip', 

                "columnDefs": [{

                    "searchable": true,

                    "orderable": true,

                    "targets": 0

                }],

                "order": [[0, 'asc']],

            });

        });

  </script>  

