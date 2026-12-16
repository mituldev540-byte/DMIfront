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



<style>



div#sampleTable2_wrapper div#sampleTable2_info {

    text-align: right !important;

    padding-top: 0;


    float: unset;

}



div.dataTables_wrapper div.dataTables_info {

    text-align: right !important;

    padding-top: 0;


    float: unset;

}



    .m-15 {

        margin-top: -15px !important;

    }

    .navbar-default .navbar-nav > .open > a, .navbar-default .navbar-nav > .open > a:hover, .navbar-default .navbar-nav > .open > a:focus {

        background-color: transparent;

    }

    .dataTables_info {

        float: unset;

        margin-bottom: 0;

    }

    div.dataTables_wrapper div.dataTables_paginate {

        margin: 10px 0;

        white-space: nowrap;

        text-align: right;

    }

    .btn_new_save {

        border: 0.6px solid #0F2A70;

        background: #1885f2 !important;

        display: block;

        border-radius: 11px !important;

        width: 100%;

        font-size: 16px;

        font-weight: bold;

        color: #fff;

        padding: 6px 0;

        margin-bottom: 10px;

        text-align: center;

    }

    .btn_new_save {

        margin-bottom: 0;

    }

    .btn-box > ul {

        display: flex;

        justify-content: center;

        padding: 0;

        list-style: none;

        width: 100%;

        column-gap: var(--col-gap) !important;

    }

    .ol, ul {

        margin-bottom: 0px;

    }

    .btn_new_cancel {

        cursor: pointer;

        margin: 0 !important;

        margin-left: 15px !important;

    }

    .btn_new_cancel {

        border: 0.6px solid #734848;

        background: #c10b29 !important;

        display: block;

        border-radius: 11px !important;

        width: 100%;

        font-size: 16px;

        font-weight: bold;

        color: #fff;

        padding: 6px 0;

        margin-bottom: 20px;

        text-align: center;

        /* margin: 0 auto auto !important; */

        display: inline-block;

    }

    a {

        font-size: var(--font16) !important;

    }

    .pr-0 {

        padding-right: 0;

    }

    .p-0 {

        padding: 0;

    }

    .px-0 {

        padding-left: 0;

    }

    body {

        background: #ecf0f5 !important;

        font-size: 16px;

        font-family: 'Lato', sans-serif !important;

        color: #444;

    }

    #wrapper .main {

        -webkit-transition: all 0.3s ease-in-out;

        -moz-transition: all 0.3s ease-in-out;

        -ms-transition: all 0.3s ease-in-out;

        -o-transition: all 0.3s ease-in-out;

        transition: all 0.3s ease-in-out;

        width: calc(100% - 240px);

        left: 0;

        position: relative;

        float: right;

        background-color: #ecf0f5;

    }

    .top_company.top-company-name-bg .top_date, .top_time, .top_day {

        padding: 3px 0;

        width: 100%;

    }


    .navbar-nav > li > a img {

        width: 50px;

        margin-right: 0px;

    }

 

    .navbar-nav > li > .dropdown-menu {

        padding: 5px 0 5px 0;

        min-width: 185px;

    }

    .dropdown-menu .divider {

        margin: 5px 0;

    }

    .navbar-nav .dropdown-menu > li > a {

        padding: 4px 15px;

    }

    .navbar-right .dropdown-menu {

        right: -40px;

        left: auto;

    }

    .navbar-right .menu1 {

        right: 120px;

    }

    .t-12 {

        top: -12px;

    }

    .t-3 {

        top: 3px;

    }

    @media (max-width:1435px) {

        .pl-0 {

            padding-left: 0;

        }

        .pl-10 {

            padding-left: 30px;

        }

    }

    /* @media (max-width:1153px) {

        .pl-10 {

            padding-left: 30px;

            padding-right: 0;

        }

    } */

    @media (max-width: 1199px) {

        .col-md-4.col-lg-4.col-sm-6.col-xs-12.user-box {

            width: 60%;

        }

        #navbar-menu {

            display: flex;

            flex-wrap: wrap;

        }
        .navbar-default .brand {
            float: left;
            padding: 34px 20px 35px;
            background-color: #fff;
        }

        .d-flex {

            display: flex;

        }

        .t-3 {

            top: 0px;

        }

        .t-12 {

            top: 0px;

        }

        .w-100 {

            width: 100%;

        }

        .w-60 {

            width: 60%;

        }

        .col-md-3.col-sm-3.col-xs-12.div_1.pl-0 {

            width: 38%;

        }

        .navbar-fixed-bottom, .navbar-fixed-top {

            position: relative;

            height: auto;

        }

        #wrapper #sidebar-nav, #wrapper .main {

            padding-top: 0 !important;

        }

        #wrapper .sidebar {

            position: absolute;

        }

    }

    @media (max-width:1085px) {

        .w-60 {

            width: 100%;

        }

        #fat-menu .user-dropdown {  

            margin-right: 0 !important;

        }

    }

    @media (max-width:991px) {

        .t-12 {

            top: -12px;

        }

        .d-flex {

            display: block;

        }

        #fat-menu .user-dropdown {

            margin-right: auto !important;

        }

    }

    @media (max-width: 800px) {

        .navbar-right {

            display: block;

        }

        .navbar-btn {

            float: left;

        }

        .col-md-3.col-sm-3.col-xs-12.div_1.pl-0 {

            width: 42%;

        }

        .col-md-4.col-lg-4.col-sm-6.col-xs-12.user-box {

            width: 58%;

        }

    }

    @media (max-width: 767px) {

        .navbar-nav > li > a span:not(.badge), .navbar-nav > li > a .icon-submenu {

            display: block;

        }

        .navbar-nav > li {

            text-align: left;

        }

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

</style>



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

    /* .div_custom_menu{

            width: 41.5% !important;

    } */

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

        margin: 40px 0px 0px -150px;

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

        margin: 8px 10px 10px 10px;

        color: #000; padding:5px!important;

        width: 20% !important;

        }

        .top_date span, .top_time span, .top_day span {

        font-size: 13px;

        color: #000;

        vertical-align: top;

    font-family: 'Lato', sans-serif;

    }

    .top_date, .top_time, .top_day{padding:0!important;margin-top: 0 !important;}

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

        font-size: 14px !important;

        margin: 3px 0;

    }

    .navbar-nav > li > a > i{

        font-size: 15px!important;

    }

    #fat-menu .user-dropdown{

        padding-top: 5px !important;

        padding-bottom: 10px !important;

        color: white !important;

        margin-top: 5px;

        /* background: #329bd7; */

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

        /* background: #329bd7; */

        margin-bottom: 5px;

        padding-left: 10px !important;

        padding-right: 10px !important;

    }

    #wrapper #sidebar-nav, #wrapper .main {

        padding-top: 93px ;

    }

    .main {

        padding-top: 93px !important;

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

    .close-btn{

          top: 5% !important;  

    }

span#select2-type_user-container, span#select2-conrelatedname-container, span#select2-notesrelatednames-container, span#select2-notetype_user-container {
    line-height: 20px !important;
}

@media (max-width: 991px) {
    .form-horizontal .control-label {
        text-align: left !important;
        padding-left: 15px !important;
    }
    .pr-0{
            padding: 0px 15px !important;
    }
}
div#sampleTable2_length {
    width: 22%;
}
div#sampleTable2_info {
    width: 33% !important;
    position: absolute;
    bottom: 20px;
    left: 27%;
}
div#sampleTable2_paginate {
    position: absolute;
    bottom: 4px;
    right: 15px;
}

@media (max-width: 1199px) {
    .w-60 {
        width: 24%;
    }
}

</style>

<?php 

        $taskall = DB::table('tasks')->orderBy('priority', 'desc')->get();

        $task = DB::table('tasks')->orderBy('priority','desc')->get(); 

        $emp1= DB::table('employees')->where('fname','!=','')->get();

        $customers = DB::table('customers')->get();

        $agentBroker = DB::table('agents')->get();

        $relatedNames = DB::table('relatednames')->get();

       $listemployeeuser = DB::table('employees')->where('fname', '!=', '')->where('lname', '!=', '')->orderBy('fname', 'ASC')->get();

       $insuranceCompany = DB::table('insurancecompany')->where('status','2')->get();

       $empfsc = DB::table('employees')->where('fname', '!=', '')->get();

       $notesRelated = DB::table('notesrelateds')->get();

       $notesRelated1 = DB::table('notesrelateds')->get();

     ?>

		<nav class="navbar navbar-default navbar-fixed-top">

			<div class="brand">

				<a href="{{url('/broker-agent/agentdashboard')}}"><img src="{{s3_public_url('employee/img/logo.png')}}" alt="" class="img-responsive logo"></a>

			</div>

			<div class="container-fluid">

				<div class="navbar-btn">

					<button type="button" class="btn-toggle-fullwidth"><i class="lnr lnr-menu"></i></button>

				</div>

				

				<div id="navbar-menu">

					<div class="col-md-4 col-lg-4 col-sm-6 col-xs-12 user-box">

			        <div class="dashboardname" style="display:none;">

			        <a href="http://dmi.localhost/live/Ganesh/dashboard" class="logo1"><img src="{{ s3_public_url('admincss/img/DoMy-Insurance-02.png') }}" alt="" class="img-responsive"></a>

			    </div>

               

			        <div class="top_company top-company-name-bg" style="margin: 7px 0;">

			            <h3>{{Auth::user()->usertype}}</h3>

			            <p style="margin-bottom: 0px;padding: 5px;"><?php echo e(ucfirst(Auth::user()->type)); ?> <?php echo e(Auth::user()->company_name); ?> <?php /* echo e(Auth::user()->lname); */ ?></p>

		           </div>

			    

			   </div>

			        	<div class="col-md-3  col-sm-3 col-xs-12 div_1 pl-0" style="padding-right:0px;">

					        <ul class="nav navbar-nav navbar-right" style="width: 100%;">

						<li style="margin-right:16px;width: 90%;">

							<a href="#" class="top_date_time">

							<span class="top_date"><i class="fa fa-calendar"></i> <span>{{ date('M. d, Y')}}</span></span>

							<span class="top_day"><i class="fa fa-calendar-o"></i></i> <span><?php echo date('l'); ?> </span></span>

							<span class="top_time"><i class="fa fa-clock-o"></i> <span id="divUsa"></span><span> <?=$ctimezone?> </span></span>

							</a> 

							

						</li>



					</ul>

					    </div>

					    	<div class="col-md-6 col-sm-6 div_custom_menu pl-0 w-100">

					    	    <div class="col-sm-12" style="padding:0px !important;">

					    	    <div class="col-sm-2" style="padding:0px !important;">

					    	         <ul class="nav navbar-nav navbar-right d-flex" style="width:100% !important;">



                                        <li id="fat-menu" class="dropdown" style=""> 

                    

                                            <a href="#" class="dropdown-toggle bell-icon-bg t-3" id="drop3" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false" style=""><img src="{{ s3_public_url('images/bell_icon.png') }}" style="width:auto !important;"></a>

                                            <ul class="dropdown-menu box_crd" aria-labelledby="drop3"> 

                                                <div class="form-inline">

                                                    <a style="cursor:pointer">

                                                        <div class="col-sm-4 crd" data-toggle="modal" data-target="#myModalcustomershseet">

                                                                        

                                                        <img style="height: 100%;" src="{{ s3_public_url('forntcss/images/Conversation.png') }}">

                                                        </div>

                                                    </a>

                                                    <a style="cursor:pointer">

                                                                    <div class="col-sm-4 crd" data-toggle="modal" data-target="#myModalnotes">

                                                                        

                                                        <img style="height: 100%;" src="{{ s3_public_url('forntcss/images/Note.png') }}">

                                                    </div> 

                                                                </a>

                                                    <a style="cursor:pointer" href="{{url('broker-agent/agentquote')}}"> 

                                                                    <div class="col-sm-4 crd" data-toggle="modal" data-target="#">

                                                                        

                                                        <img style="height: 100%;" src="{{ s3_public_url('forntcss/images/Quote.png')}}">

                                                    </div> 

                                                    </a>

                                                   

                                                    <a href="{{url('broker-agent/appointmentss/create')}}"><div class="col-sm-4 crd">

                                                        

                                                        <img style="height: 100%;" src="{{ s3_public_url('forntcss/images/Appointment.png') }}">

                                                    </div> </a>



                                                    <a ><div class="col-sm-4 crd" data-toggle="modal" data-target="#modalComplaint">

                                                    <img style="height: 100%;" src="{{ s3_public_url('forntcss/images/Complaint.png') }}">

                                                        </div></a>

                                                  

                                                    <a>

                                                        <div class="col-sm-4 crd" style="cursor:pointer" data-toggle="modal" data-target="#mytask1">

                                                            <span style="float: right; background: red; color: #fff; font-weight: bold; border-radius: 5px; padding: 0px 7px; position: absolute; right: 0; font-size: 12px; top: 0;">

                                                                <?php $counttask = count($taskall); 

                                                                ?>

                                                                <span class="badgebox">

                                                                    <span class="bloinkcss"><?php echo $counttask; ?></span>

                                                                </span>

                                                                <?php  

                                                                ?>

                                                            </span>

                                                            <img style="height: 100%;" src="{{ s3_public_url('forntcss/images/Task.png') }}">

                                                        </div>

                                                    </a>

                                                    

                                                    <a href="{{url('broker-agent/howtodos')}}"><div class="col-sm-4 crd">

                                                        

                                                        <img style="height: 100%;" src="{{ s3_public_url('forntcss/images/Howtodo.png') }}">

                                                    </div> </a>

                                                    

                                                    <a href="{{url('broker-agent/messagess')}}">

                                                        <div class="col-sm-4 crd" data-toggle="modal" data-target="#">

                                                        <span style="float: right; background: red; color: #fff; font-weight: bold; border-radius: 5px; padding: 0px 7px; position: absolute; right: 0; font-size: 12px; top: 0;">

                                                                            <span class="badgebox">

                                                                                <span class="bloinkcss" id="msgcount"></span>

                                                                            </span>

                                                                            <?php //} ?>

                                                                        </span>

                                                        <img style="height: 100%;" src="{{s3_public_url('MessageImages/Message-DMI-Header-Icon.png')}}">

                                                    </div></a>

                                                        

                                                    <a href="{{url('broker-agent/agentfaq')}}">

                                                        <div class="col-sm-4 crd" data-toggle="modal" data-target="#">

                                                        <span style="float: right; background: red; color: #fff; font-weight: bold; border-radius: 5px; padding: 0px 7px; position: absolute; right: 0; font-size: 12px; top: 0;">

                                                                            <span class="badgebox">

                                                                                <span class="bloinkcss" id="msgcount"></span>

                                                                            </span>

                                                                            <?php //} ?>

                                                                        </span>

                                                        <img style="height: 100%;" src="{{ s3_public_url('forntcss/images/FAQ.png') }}">

                                                    </div></a>

                                                    

                                                </div>

                                            </ul> 

                                            </li>

					    	    

                                         <li id="fat-menu" class="dropdown" style=""> 

                                        <a href="#" class="dropdown-toggle bell-icon-bg t-12" style="z-index: 99;" id="drop3" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">

                                            <!-- <span class="caret" style="position:absolute;top:8px"></span> --> 

                                            <img src="{{ s3_public_url('admincss/img/request.png')}}" alt="" style="width:auto !important;">

                                        </a>

                                            <ul class="dropdown-menu m-15" aria-labelledby="drop3"> 



                                                <li><a href="{{url('broker-agent/agentrequest')}}?tab=in"><i class="fa fa-user"></i> <span>Request Rec'd (In)</span></a></li>

                                                <li role="separator" class="divider"></li>

                                                <li><a href="{{url('broker-agent/agentrequest')}}?tab=out"><i class="fa fa-sign-out"></i><span>Request Sent (Out)</span></a></li>

                                            </ul> 

                                        </li>

                                </ul>

					    	    </div>

					    	    <div class="col-sm-10 pl-10" >

					    	        <ul class="nav navbar-nav navbar-right d-flex">

					    	    

						<li id="fat-menu" class="top_name dropdown w-60" style="text-align:center !important;float:initial !important;">

							<a href="#" style="width: 70% !important;margin-left: auto;margin-right: auto;" class="dropdown-toggle user-dropdown" data-toggle="dropdown"><i class="fa fa-user"></i> <span> <?php echo e(Auth::user()->company_name); ?> <?php /* echo e(Auth::user()->lname); */ ?> </span> <i class="caret"></i></a>

							<ul class="dropdown-menu menu1">

								<li><a href="{{ url('broker-agent/agentprofile') }}"><i class="fa fa-user"></i> <span>My Profile</span></a></li>

                                <li role="separator" class="divider"></li>

                                <li> <a href="{{url('broker-agent/agentemailaccess')}}"><i class="fa fa-envelope"></i> <span>Email Access</span></a></li>

                                <li role="separator" class="divider"></li>

								<li><a href="{{ route('broker-agent.logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();"><i class="fa fa-sign-out"></i><span>Logout</span></a></li>

         

         <form id="logout-form" action="{{ route('broker-agent.logout') }}" method="POST" style="display: none;">

         {{ csrf_field() }}</form></li>

							</ul>

							

						</li>

						<li class="search-li">

                            <form autocomplete="off" role="form" id="saveForm" action="#" method="GET">

                                <div class="searchboxmain">

                                    <select class="form-control" name="search_types" id="search_types" required="" style="border-radius: 38px;">

                                        <option>Select</option>

                                        <option value="Agent_Broker" selected>Agent / Agency</option>

                                       <!--  <option value="Bank">Bank</option>

                                        <option value="Employee">Employee / User</option>

                                        <option value="Insurance Company">Insurance Company</option>

                                        <option value="Member">Member</option> -->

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

			</div>

		</nav>

		<!-- END NAVBAR -->

<div class="card-body">

    @if (session('status'))

        <div class="alert alert-success">

            {{ session('status') }}

        </div>

    @endif

		<!-- You are logged in! -->

</div>

<div id="newmyModal" class="modal close-modal fade in" role="dialog" style="display: none;">

  <div class="modal-dialog">



    <!-- Modal content-->

    <div class="modal-content" style=" padding: 0 !important;">

      <div class="modal-header icon-header" style="background:#ffff99;">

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

               <label class="control-label col-md-3 text-right">ID:</label>

               <div class="col-md-9">

                   <input class="form-control" type="text" id="modal_entityids" readonly="" style="width:150px;">

               </div>

            </div>

            <div class="row form-group">

               <label class="control-label col-md-3 text-right">Name:</label>

               <div class="col-md-9">

                   <input class="form-control" type="text" id="modal_names" readonly="">

               </div>

           </div>

           

           <div class="companyphone" style="">

            <div class="row form-group">

               <label class="control-label col-md-3 text-right">Telephone 1:</label>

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

               <label class="control-label col-md-3 text-right">Telephone 2:</label>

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

               <label class="control-label col-md-3 text-right"> Email:</label>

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

      <div class="modal-footer" style="text-align:center; border:none;">

       <span class="ahref" id="modalEdit"><a href class="btn btn-primary modalEdit" style="border:1px solid #3c8dbc !important;background:#3c8dbc !important;color:#fff!important;width:13%;">Go</a>

    </span>&nbsp;&nbsp;<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>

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

                                                <!-- <a href="{{ url('customers/memberprofile') }}"> -->

                                                {{$member->filename ?? ''}} <br> Member

                                                ({{$member->fname ?? ''}} {{$member->lname ?? ''}})

                                                <!-- </a> -->

                                                @endif

                                                @else

                                                Other

                                                ({{$com->insurance_company ?? ''}})



                                                @endif

                                        

                                                

                                            </td>

                                    <td style="text-align:center;">

                                        <a href="#" class="worktasksubject" data-id="{{$com->title}}"><i class="fa fa-eye" style="color: #2869e0;height: 26px;width: 27px;line-height: 1.4;border: 1px solid #2869e0;border-radius: 3px;background: transparent;background-color: transparent;"></i></a>

                                        </td>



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

                                    <td style="text-align:center;"><a class="btn-action btn-view-edit" style="background:white;" href="{{route('agenttask.edit',$com->id)}}"><i class="fa fa-edit" style="color:#3b98c8"></i></a></td>

                                </tr>

                                @endforeach

							    

							</tbody> 

						</table>

            </div>

        </div>

       

      </div>

      <div class="modal-footer">

          <div class="col-md-12 pull-right" style="padding-left:6px; margin-top:3px; padding-right:0px; text-align:center;">

              <div style="">

               <a href="{{url('broker-agent/agenttask/create')}}" class="btn btn-warning">New Task</a>&nbsp;&nbsp;&nbsp; 

               <a href="{{url('broker-agent/agenttask')}}" class="btn btn-" style="background-color: #204d74 !important;color: #fff !important;padding: 7px !important;/* border: 1px solid #000; */">Task List</a>&nbsp;&nbsp;&nbsp; 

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

    <div class="modal-dialog" role="document" style="max-width:600px;">

        <div class="modal-content" style=" padding: 0 !important;">

            <div class="modal-header icon-header">

                <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">

                    <span aria-hidden="true">&times;</span>

                </button>

                <h4 class="modal-title" id="exampleModalLabel">Subject to Conversation</h4>

            </div>

            <form action="" method="post" id="ajax1">

                {{csrf_field()}}

                <div class="modal-body" style="width:100%;padding-top: 5px;">

                    <div class="form-group">

                        <div class="col-xs-11">



                            <input type="text" id="newrelatednames" name="newopt" class="form-control" placeholder="Related Name" />

                        </div>



                        <div class="col-xs-1 purchase_estimate_date-asterisknewrelatednames input-group" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                    </div>

                </div>

                <div class="modal-footer" style="border: none;padding-top: 0;">

                    <div class="col-xs-12">

                        <div class="btn-box">

                            <ul>

                                <li><button type="button" id="agentrelatedname" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Save</button></li>

                                <li><button type="button" class="btn_new_cancel" data-dismiss="modal" style="width: 78px !important; padding:0px !important; height:26px !important; border-radius: 7px !important;">Cancel</button></li>

                            </ul>

                        </div>

                    </div>

                </div>

            </form>

        </div>

    </div>

</div>

 <!--Add plus value Model End-->



 <!--Minus Conversation value Model Start-->

 <div class="modal fade" id="basicExampleModal3" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="z-index: 1051;">

  <div class="modal-dialog" role="document" style="width:800px;">

    <div class="modal-content" style="">

      <div class="modal-header icon-header" style="">

        <h4 class="modal-title" id="exampleModalLabel" style="">Subject to Conversation<button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">

          <span aria-hidden="true">&times;</span>

        </button></h4>

        

      </div>

      <div class="modal-body" id="minus-converation-model-body" style="">

          

      </div>

      <div class="modal-footer" style="text-align:center;border: none;justify-content: center;display: flex;">

        <button type="button" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;margin-left: 0 !important;" class="btn_new_cancel" data-dismiss="modal">Cancel</button>

      </div>

    </div>

  </div>

</div>

 

<!--Conversation value Model End-->



<!--Add plus Notes Value Model Start-->

<div class="modal fade" id="basicExampleModalNotes" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="z-index: 1051;">

    <div class="modal-dialog" role="document"style="width: 600px;">

        <div class="modal-content" style=" padding: 0 !important;">

            <div class="modal-header icon-header" style="">

                <h4 class="modal-title" id="exampleModalLabel" style="">Subject to Notes</h4>

                <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close" style="position: absolute;right: 11px;">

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

                        <li><button type="button" id="notesrelatedss" class="btn btn_new_save" style="margin: 0; border-radius: 7px !important;">Save</button></li>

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

  <div class="modal-dialog" role="document" style="width:800px;">

    <div class="modal-content" style="">

      <div class="modal-header icon-header" style="">

        <h4 class="modal-title" id="exampleModalLabel" style="">Related to Notes<button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">

          <span aria-hidden="true">&times;</span>

        </button></h4>

        

      </div>

      <div class="modal-body" id="minus-notes-model-body" style="">

          

      </div>

      <div class="modal-footer" style="border-top: none; margin-top:20px;">

        <div class="btn-box">

            <ul>

                <li><a class="btn_new_cancel" data-dismiss="modal" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Cancel</a></li>

            </ul>

        </div>

    </div>

    </div>

  </div>

</div>

<!--Minus Notes value Model End-->



<!-- Modal Conversation Start-->

<div id="myModalcustomershseet" class="modal fade" role="dialog" style="overflow-y: auto !important;">

    <div class="modal-dialog" style="max-width: 800px !IMPORTANT;WIDTH: 800PX !IMPORTANT;">

        <form method="post" id="saveConversation" action="{{route('addcoversationsheetsbrokeragent')}}" class="form-horizontal" enctype="multipart/form-data">

            {{csrf_field()}}



            <!-- Modal content-->

            <div class="modal-content">

                <div class="modal-header icon-header">

                    <h4 class="modal-title"  style="font-weight:700;">Conversation Sheet</h4>

                    <button type="button" class="close close-btn" data-dismiss="modal" style="POSITION: ABSOLUTE;RIGHT: 9px;top: 10px !important;">&times;</button>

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

                                        <option value="Agent/Agency">Agent/Agency</option>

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

                                <select class="form-control filterwithwhom select2" name="customerid" id="empcustomerid">

                                    <option value="">Select</option>

                                    @foreach($customers as $customer)

                                    <option value="{{$customer->id}}">{{$customer->fname}} {{$customer->mname}} {{$customer->lname}}</option>

                                    @endforeach

                                </select>

                                </div>

                            </div>

                        </div>



                        <div class="form-group pll-0" id="agentbrokerid" style="display:none;">

                            <label class="control-label col-md-3 col-xs-12 text-right ws-n px-0" ><strong>Agent / Agency :</strong></label>

                            <div class="col-md-6 pr-0" >

                                <div class="d-flex">

                                <select class="form-control filterwithwhom select2" name="agentbrokerid" id="empagentbrokerid">

                                    <option value="">Select</option>

                                    @foreach($agentBroker as $agt)

                                   @if(!empty($agt->company_name))

                                                <option value="{{$agt->id}}" {{ Auth::user()->id == $agt->id ? 'selected' : '' }}>{{$agt->company_name}}</option>

                                            @endif

                                    @endforeach

                                </select>

                                </div>

                            </div>

                            <div class="col-md-1">

                                <a href="{{ url('broker-agent/agentprofile')}}" target="_blank">

                                    <img src="{{ s3_public_url('storage/insuranceCompanylogo/Conv.png')}}" style="height: 20px;">

                                </a>

                            </div>                            

                        </div>



                        <div class="form-group pll-0">

                        <label class="control-label col-md-3 col-xs-12 text-right ws-n px-0"><strong>Subject :</strong></label>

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



<!-- Modal Conversation End-->





<!--Modal Notes Start-->



<div id="myModalnotes" class="modal fade" role="dialog" style="    overflow-y: auto !important;">



  <div class="modal-dialog" style="width:850px;">



    <form method="post" id="addNotes" action="{{route('agentaddnotesrelateds')}}" class="form-horizontal" enctype="multipart/form-data">

    {{csrf_field()}}

    <!-- Modal content-->

    <div class="modal-content">

      <div class="modal-header">

        

        <h4 class="modal-title"> Note</h4>

        <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;right: 10px;top: 10px !important;">&times;</button>

      </div>

      <div class="modal-body">

          <div style="">

            <div class="form-group mt-3">

                            

                <label class="control-label col-md-3 col-xs-12 text-right ws-n"><strong>Date :</strong></label>

                <div class="col-md-2 col-xs-4">

                    <!--<input type="text" class="form-control effective_date2"/>-->

                    <input type="text" name="date" id="date" class="form-control valid" value="{{date('m/d/Y')}}" placeholder="Date" readonly="" aria-invalid="false">

                </div>

                

                <label class="control-label col-md-1 col-xs-12 text-right px-0 ws-n"><strong>Day :</strong></label>

                <div class="col-md-2 col-xs-4 ">

                <input type="text" name="day" id="day" class="form-control" placeholder="Day" value="{{ date('l') }}" readonly="">

                </div>

                

                <label class="control-label col-md-1 col-xs-12 text-right px-0 ws-n"><strong>Time :</strong></label>

                <div class="col-md-2 col-xs-4 ">

                <input type="text" name="time" id="time" class="form-control" value="{{ date('g:i a') }}" placeholder="Time" readonly="">

                </div>

            </div>

            

            <div class="form-group pll-0{{ $errors->has('notesrelateds') ? ' has-error' : '' }} " style="margin-top: 10px;">

                <label class="control-label col-md-3 text-right"><strong>Select :</strong></label>

                <div class="col-md-3">

                    <div class="d-flex">

                        <select class="form-control fsc-input select2" name="notetype_user" id="notetype_user" required>

                            <option value="Select">Select</option>

                            <option>Agent/Agency</option>

                        </select>

                    </div>

                </div>

                <div class="col-md-6">

                    <label class="control-label col-md-3 p-0" ><strong>Type of Note : <span class="star-required"></span></strong></label>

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

                    <div class="col-md-9">

                        <select class="form-control filterwithwhomnote notecustomerid select2" name="notecustomerid" id="notecustomername">

                            <option value="">Select</option>

                            @foreach($customers as $customer)

                            <option value="{{$customer->id}}">{{$customer->fname}} {{$customer->mname}} {{$customer->lname}}</option>

                            @endforeach

                        </select>

                    </div>

                

            </div>



            <div class="form-group pll-0" id="noteagentbrokerid" style="display:none;">

        

                    <label class="control-label col-md-3 col-xs-12 text-right ws-n px-0  ws-n"><strong>Agent / Agency :</strong> <span class="star-required"></span></label>

                    <div class="col-md-8">

                        <select class="form-control filterwithwhomnote noteagentagency select2" name="noteagentagency" id="noteagentagency">

                            <option value="">Select</option>

                            @foreach($agentBroker as $agt)

                               @if(!empty($agt->company_name))

                                        <option value="{{$agt->id}}">{{$agt->company_name}}</option>

                                    @endif

                            @endforeach

                        </select>

                    </div>

                    <div class="col-md-1">

                        <a href="{{ url('broker-agent/agentprofile')}}" target="_blank">

                            <img src="{{ s3_public_url('storage/insuranceCompanylogo/Conv.png')}}" style="height: 20px;">

                        </a>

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



        <div class="modal-footer">



            <div class="btn-box">

                <ul>

                    <li><input class="btn_new_save " id="recInserts" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li>

                    <li><a class="btn_new_cancel" data-dismiss="modal" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Cancel</a></li>

                </ul>

            </div>



        <!-- <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>-->



        </div>



        </div> 

    </form>



  </div>



</div> 

<!-- Complaint Modal Start-->



<div id="modalComplaint" class="modal fade" role="dialog">

   <div class="modal-dialog" style="max-width:700px; width:100%;">

      <form method="post" action="" class="form-horizontal" >

         <div class="modal-content">

            <div class="modal-header" style="">

               <h4 class="modal-title" style="font-weight:700;">Complaint</h4>

               <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;right: 9px;">×</button>

            </div>

            <div class="modal-body" style="width: 100%;">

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

                        <a href="{{ url('broker-agent/agentcomplaint')}}" class="taskList">Complaint List</a>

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

<div class="modal fade" id="myworktasksubjectModal" role="dialog">



   <div class="modal-dialog" >



      <!-- Modal content-->



      <div class="modal-content">



         <div class="modal-header">



         



            <h4 class="modal-title">

            <span class="pull-center">

                  </span>

                  Task Subject

                     <span class="pull-right" style="margin-right: 15px;">

                     

                  </span></h4>

            <button type="button" class="close" data-dismiss="modal" style="position: absolute;right: 8px;top: 10px;">&times;</button>

            



         </div>



         <div class="modal-body">



            <div class="row">



               <div class="col-md-12 showworktasksubject" style="text-align:center;">



               </div>







            </div>







         </div>



         <div class="modal-footer">


                    <button type="button" class="btn btn-default btn_new_cancel" style="margin-bottom:0;padding: 0;margin: auto !important;" data-dismiss="modal">Cancel</button>


         </div>



      </div>



   </div>



</div>



<!-- Complaint Modal End-->

<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.js"></script>

<script>

$(".worktasksubject").click(function () {



    var ids = $(this).attr('data-id');



    $('.showworktasksubject').html(ids);



    $('#myworktasksubjectModal').modal('show');



  });</script>

<script>

    $(function() {

        $('#addNotes').validate({ 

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

                noteagentagency: {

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

                noteagentagency: {

                    required: "This field is required.",

                },

                notesrelatedcat: {

                    required: "This field is required.",

                },

            },

        });

    });

</script>



<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/jquery.validate.min.js"></script>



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



<script>

   

        

        $.ajaxSetup({

           headers: {

               'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')

           }

        });

       

        $(function()

        {

           

                $('#notesrelatedss').click(function () { //alert();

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

                url: "{{route('notrelatednamesagent')}}",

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

                    alert("Successfully Added")

                }

                });  

             }

              $('#basicExampleModalNotes').modal('hide');

         });    

         

            

        });



        $(function () {



$('#agentrelatedname').click(function () { //alert();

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

      url: "{{route('relatednamesagent')}}",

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

         alert("Successfully Added");

      }

      });



   

     $('#basicExampleModal').modal('hide');

});

});



       

       

</script>

<script>

       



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

  

       $('.modalsubjects').click(function(){

  

            $.ajax({

                url:  "{{ route('agent.minus-notes') }}",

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

                url:  "{{ route('agent.minus-converation') }}",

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

                    var url = '{{route("agentemployee.edit",":id")}}';

                    url = url.replace(':id', data.id);

                    $(".modalEdit").attr("href", url);

                    $('#myTab a[href="#home"]').tab('show');



                  }

                  if(data.type == 'Customer'){

                    var url = '{{route("customeragent.edit",":id")}}';

                    url = url.replace(':id', data.id);

                    $(".modalEdit").attr("href", url);

                  }

                  if(data.usertype == 'Agent' || data.usertype == 'Agency'){

                    var url = '{{url("broker-agent/agentprofile")}}';

                    url = url.replace(':id', data.id);

                    $(".modalEdit").attr("href", url);

                  }

                  if(data.type == 'Insurance Company' || data.type == 'Insurance Company Broker' || data.type == 'Insurance Company Wholesaler'){

                    var url = '{{route("agentcompany.edit",":id")}}';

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



$('.close-modal').hide();

e.preventDefault();

});

$('#reset').click(function(e) {

    

    $('#searchName').val('');

    $('#searchList').empty();

});

    </script>

    <script>

     $(document).on('click', '.deleterelated1', function()

        {

            var id = $(this).attr('id');

            //alert(id);

            var name = $(this).attr('data-name');

            if(confirm("Are you sure you want to Delete this data?"))

            {

                $.ajax({

                    url:"{{route('removerelated.removerelated3')}}",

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

        

        $(document).on('click', '.deletenotes1', function()

        {

            var id = $(this).attr('id');//alert();

            var name = $(this).attr('data-name');

            if(confirm("Are you sure you want to Delete this data?"))

            {

                $.ajax({

                    url:"{{route('removenote.removenotes2')}}",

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

             else if(thisss =='Member')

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

             else if(thisss =='Member')

             {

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

        url: "{{ route('brokergetwithwhomheader') }}",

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

        url: "{{ route('getwithwhomheadernote') }}",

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

$('#notesrelatedname').change(function(e) {

        $('.purchase_estimate_date-asterisknotesrelatedname').hide();

    });

    $('#newrelatednames').keyup(function(e) {

        $('.purchase_estimate_date-asterisknewrelatednames').hide();

    });

$('#newnotesrelated').keyup(function(e) {

 $('.purchase_estimate_date-asterisknewnotesrelated').hide();

    }); 

    $('#noteemployeeuserid').change(function(e) {

        $('.purchase_estimate_date-asterisknoteemployeeuserid').hide();

    });

    $('#noteinsurancecompanyid').change(function(e) {

        $('.purchase_estimate_date-asterisknoteinsurancecompanyid').hide();

    });

$('#notesrelatedcat').change(function(e) {

 $('.purchase_estimate_date-asterisknotesrelatedcat').hide();

    }); 

    $('#notecustomername').change(function(e) {

 $('.purchase_estimate_date-asterisknotecustomername').hide();

    }); 

   </script> 

   <script>

        $(document).ready(function() {

            var table = $('#sampleTable2').DataTable({

                dom: 'frtlip', // Removed 'B' from 'Bfrtlip'

                "columnDefs": [{

                    "searchable": true,

                    "orderable": true,

                    "targets": 0

                }],

                "order": [[0, 'asc']],

            });

        });

   </script> 

   <div id="UserrightsModaldelete" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="UserrightsModaldelete" aria-hidden="true">

	<div class="modal-dialog" role="document" style="width: 500px;">

		<div class="modal-content">

			<div class="modal-header" style="text-align: center;position: relative;display: block;">

				<h5 class="modal-title" id="sessionExpiryModalLabel">Delete Option</h5>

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

