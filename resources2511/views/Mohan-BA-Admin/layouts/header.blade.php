<?php
    
    $addrDetailsArr = '';
    $ccountry = "America/New_York";
    date_default_timezone_set($ccountry);

    $time = date_default_timezone_get();

    $ctimezone = '(US-EST)';
    use Illuminate\Support\Facades\Auth;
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
    .btn_edit {
        background: #00ff2a !important;
        color: black !important;
    }
    .navbar-nav .dropdown-menu > li > a {
	padding: 5px 20px;
}
    .badge {
        background: red;
        color: #fff;
        font-weight: bold;
        border-radius: 5px;
        padding: 0px 5px;
        font-size: 12px;
        left: 82px;
        position: absolute;
        top: 0px;
        z-index: 1;
    }
    .pr-0{
        padding-right:0;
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
        border-radius: 0 !important;
    }
    .select2-container .select2-selection--single {
        height: 34px;
    }
    .btn{margin-right:0;}
    .modal-footer .btn {
        border: 1px solid #333;
        font-size: 15px !important;
        font-weight: 700;
        line-height: 1.42857143;
        padding: 6px 12px;
    }
    .panel {
        padding-bottom: 10px !important;
        padding-top: 10px;
    }
    .button-box > ul, .btn-box > ul {
        margin-top: 0px;
    }
    .mt-3 {
        margin-top: 10px !important;
    }
    a i.fa.fa-edit, button i.fa.fa-edit {
        color: #3db0e1 !important;
        border: 1px solid #3db0e1 !important;
        height: 27px;
        width: 27px;
        line-height: 1.4;
        transition: all 0.2s;
        border-radius: 3px;
        display: flex;
        justify-content: center;
        align-items: center;
        cursor: pointer;
    }
    td > span {
	float: left;
}
    .plll-0 {
        margin-left: -15px;
    }
    .pll-0 {
        margin-left: -50px !important;
    }
    #sampleTable2_filter {
	margin-bottom: 10px;
}
.btn-danger:hover {
	color: #fff;
	background-color: #c10b29;
	border-color: #ac2925;
}
/* ===================================== */
.btn-primary {
	background-color: #ff9933;
	border-color: #52b6ef !important;
	border-radius: 0 !important;
}
:root{

    /* font-size */
    --font16: 16px;

    /* popup heading font size */
    --font18: 18px;
    
    /* save cancel btn gap */
    --col-gap: 20px;

    /* Font color */
    --font-color: #444;

}


#admintable_filter, #notestable_filter {
	margin-bottom: 10px;
}

/* ===================================== */


    .form-tab-button {
	width: 100%;
	float: unset;
	margin: 15px 0;
	padding: 0 15px;
}
    .pagination {
        display: inline-block;
        padding-left: 0;
        margin: 20px 0;
        border-radius: 4px;
        width: 100%;
        text-align: right;
    }
    div.dataTables_wrapper div.dataTables_info {
        padding-top: 0px;
        white-space: nowrap;
    }
    .dataTables_paginate {
        float: right;
    }
    /* .pagination { */
        /* display: inline-block; */
        /* padding-left: auto;
        margin: 0;
        border-radius: 4px;
        width: 100%;
        align-items: center;
    } */
    .dataTables_info {
        float: unset;
        margin-bottom: 0px;
        text-align: right;
    }
    .dataTables_length {
        text-align: left;
    }
    .dataTables_length, .dataTables_info {
        width: 30% !important;
        display: inline-block;
    }
    .dt-buttons {
        float: right;
        margin-bottom: 0px;
    }
    .dataTables_filter {
        width: 40%;
        float: left;
        margin-top: 0px;
    }
    .btn-success, .btn-primary {
        color: #444 !important;
        font-weight: 600 !important;
        background: linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;
        padding: 3px 10px !important;
        font-size: 13px !important;
    }
    .modal-dialog {
        width: 800px !important;
        margin: 30px auto;
    }
    .d-flex {
	display: flex;
}
.px-0 {
	padding-left: 0;
	padding-right: 0;
}
.ws-n {
	white-space: nowrap;
}
.p-0 {
	padding: 0;
}

    .table>tbody>tr>td,
    .table>tfoot>tr>td {
        line-height: 15px !important;
        height: 15px !important;
        padding: 5px 5px !important;
        vertical-align: inherit;
    }

    .fa-trash {
        color: #ef1010 !important;
        padding: 5px;
    }

    .modal-header {
        padding: 5px !important;
    }

    @media only screen and (max-width: 420px) {
        .navbar-static-top {
            Height: 100%;
        }

        .main-header .sidebar-toggle {
            float: inherit !important;
        }

        .col-md-1 {
            width: 100% !important;
        }

        .div_1 {
            padding-right: 15px !important;
        }

        .main-sidebar {
            padding-top: 328px !important;
        }

        .panel-body {
            /* margin-top: 220px !important; */
            margin-top: 20px !important
        }
    }

    @media screen and (max-width: 600px) {
        .panel {
            display: inline-block;
            margin-top: 10px;
            width: 100%;
        }
    }

    @media only screen and (min-width: 421px) and (max-width: 768px) {
        .navbar-static-top {
            Height: 100%;
        }

        .main-header .sidebar-toggle {
            float: inherit !important;
        }

        .col-md-1 {
            width: 100% !important;
        }

        .div_1 {
            padding-right: 15px !important;
        }

        .panel-body {
            /* margin-top: 140px !important; */
            margin-top: 14px !important;
        }
    }
    @media (max-width:500px) {
        .dataTables_length, .dataTables_info {
            width: 100% !important;
            display: inline-block;
        }
    }
    @media only screen and (min-width: 769px) and (max-width: 1024px) {
        .div_tog {
            display: none;
        }

        .md-card-header {
            width: 55% !important;
        }

        .box-title {
            width: 100% !important;
        }

        .main-header .navbar-custom-menu,
        .main-header .navbar-right {
            float: right !important;
        }
    }

    .main-header .navbar-custom-menu,
    .main-header .navbar-right {
        float: inherit !important;
    }

    .navbar-custom-menu {
        width: 100% !Important;

    }


    #searchName {
        border-radius: 15px 0px 0px 15px;
    }

    .btn-action-header {
        border-radius: 0 15px 15px 0px;
        width: 30% !important;
    }

    .btn-action-header i {
        color: #fff;
    }

    .dropdown-menu {
        box-shadow: 0 0 20px 0 rgb(0 0 0 / 64%);
    }

    .navbar-nav .dropdown-menu {
        border-top: none !important;
    }

    .box_crd {
        background: #e0f3ff;
    }

    .crd {
        border: none !important;
    }

    .crd:hover {
        background: #fff !important;
    }

    .user-dropdown {
        padding: 0 !important;
    }

    .dashboardname {
        background: #fff;
        border-radius: 5px;
        text-align: center;
        /*margin-top: 14px;*/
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
	width: 484px;
	top: 0;
	z-index: 9999999;
	right: 0;
}

    .form-control {
        color: #000000;
        font-size: 14px;
        height: 34px !important;
        padding-left: 7px !important;
    }

    textarea {
        height: 80px !important;
    }

    .btn-action-header {
        width: 60%;
        margin-left: 1px !important;
    }

    .searchboxmain {
        display: flex;
        float: left;
        justify-content: space-between;
        align-items: center;
        position: relative;
    }

    .top_date_time {
        background: #fff;
        border-radius: 5px;
        margin: 10px 10px;
        color: #000;
        padding: 5px !important;
        width: 20% !important;
    }

    .top_date span,
    .top_time span,
    .top_day span {
        font-size: 13px;
        color: #000;
        vertical-align: top;
        font-family: 'Lato', sans-serif;
    }

    .top_date,
    .top_time,
    .top_day {
        padding: 0 !important;
    }

    .top_company.top-company-name-bg {
        background: #fff;
        border-radius: 5px;
        margin: 0 !important;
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

    .top_company.top-company-name-bg {
        margin-right: 10px;
    }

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

    .btn_new_save {
        margin-bottom: 0;
    }

    .btn_new_cancel {
        cursor: pointer;
        margin: 0 !important;
        /* margin-left: 15px !important; */
    }

    .adminlinks {
        margin: 7px 10px;
        width: 100%;
        text-align: center;
        display: block;
    }

    .skin-blue .main-header .navbar .nav>li>a:hover,
    .skin-blue .main-header .navbar .nav>li>a:active,
    .skin-blue .main-header .navbar .nav>li>a:focus,
    .skin-blue .main-header .navbar .nav .open>a,
    .skin-blue .main-header .navbar .nav .open>a:hover,
    .skin-blue .main-header .navbar .nav .open>a:focus,
    .skin-blue .main-header .navbar .nav>.active>a {
        background: none !important;
        color: #000 !important;
    }

    .skin-blue .content-header {
        background: #dae8f9 !important;
        border-top: 2px solid #fff;
        text-align: center;
        color: #222 !important;
        color: #fff;
    }

    .navbar-static-top {
        /*display: flex;*/
        /*align-items: center;*/
    }

    .main-header .sidebar-toggle {
        border: 1px solid #ffffff;
        padding: 9px 13px;
        margin-left: 45px;
        margin-top: 0px;
        margin-right: 25px;
    }
    .time-box {
        padding-left: 30px !important;
        padding: 0;
        /* padding-bottom: 0; */
    }

    .logo1 {
        width: 80%;
        padding: 0 !important;

    }

    #fat-menu .user-dropdown:hover {
        background: #158dd3 !important;
        color: #f6f6f6 !important;

    }

    #fat-menu .user-dropdown {
        padding-top: 5px !important;
        padding-bottom: 7px !important;
        color: white !important;
        margin-top: 5px;
        margin-bottom: 5px;
        padding-left: 0px !important;
        padding-right: 0px !important;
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

    .nav-ul-list {
        /*display: flex;*/
        /*align-items: center;*/
    }

    .top_date_time {
        padding: 5px 15px !important;
    }

    /*.bell-icon-bg{
    background: transparent;
        border-radius: 5px;
    border: 1px solid white;
}*/
    .bell-icon-bg {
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
        background: linear-gradient(to bottom, #b3dced 0%, #29b8e5 50%, #bce0ee 100%) !important;
        padding: 6px 0px;
        text-align: center;
        display: block;
        font-size: 20px;
        font-weight: bold;
        float: left;
        width: 60px;
            line-height: 45px;
        height: 94px;
    }

    #searchList li a span.clientalign {
        /* display: flex; */
        display: block;
        width: 145px;
        float: left;
        text-wrap: nowrap;
        overflow: hidden;
        line-height: 15px;
        padding: 4px 0px;
        flex-direction: row;
        justify-content: flex-start;
        align-items: center;
        align-content: center;
        min-height: 75px;
        background: #038ee0;
        margin-left: 0;
        padding-left: 10px;
        font-size: 14px;

    }

#searchList li a span.entityname {
    display: block;

    line-height: 8px;
    padding: 4px 8px;
    font-size: 12.5px;
    flex-direction: row;
    justify-content: flex-start;
  
    align-content: center;
    min-height: 57px;
    margin-left: 10px;
    height: 38px;
}

    #searchList li a {
        padding: -1px 10px 0px 0px;
        display: block;
        color: #fff !important;
        /* min-height: 40px; */
    }

    .entityname p {
       /*  margin: 0; */
        padding: 0px 0 3px 200px;
    }

.entityname p {
         margin: 13px; 
    }
    span#modal_center {
        /* margin: 80px; */
    }

    .modal-header {
        border-bottom-color: #caa335;
        background: #ffe97d;
        color: #000;
        border-bottom: 2px solid #062492 !important;
    }

    .modal-title {
        text-align: center !important;
    }

    .navbar-nav {
        margin: 0px 20px !important;
    }

    .main-header .navbar-custom-menu,
    .main-header .navbar-right {
        float: none !important;
    }

    .table>thead:first-child>tr:first-child>th {
        background-color: #ffff99 !important;
        font-size: 16px;
    }

    .table>tbody>tr>td,
    .table>tfoot>tr>td,
    .table>thead>tr>td {
        font-size: 15px;
        padding: 5px;
    }

    .modal-body {
        display: inline-block !important;
    }

    .modal {
        overflow: auto;
    }

        .minus-converation-model-body input.updateaprofileagent.btn.btn-success {
    padding: 0px 5px !important;
    margin-bottom: 0px;
    font-size: 17px !important;
    position: relative;
    top: -2px;
}
    
</style>
<style>
    .bregular {
        background-color: #fef99b;
    }

    .burgent {
        background-color: #fd9800;
    }

    .bvurgent {
        background-color: #f55d1e;
    }

    .error {
        color: red;
    }

    /* == */
    .skin-blue .main-header .navbar {
        display: flex;
        align-items: center;
    }

    .main-header .navbar-custom-menu {
        display: flex;
    }

    .main-header .navbar-custom-menu .col-md-2,
    .main-header .navbar-custom-menu .col-md-10 {
        float: none;
        padding: 0 !important;
    }

    .main-header .navbar-custom-menu .col-md-10 {
        padding-left: 15px !important;
    }

    .main-header .col-md-10 {
        margin-left: 15px;
    }

    .main-header {
        max-height: 100%;
    }

    .skin-blue .content-header {
        margin-top: 0 !important;
    }

    .modal-header {
        position: relative;
        padding-right: 30px !important;
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        row-gap: 5px;
    }

    .close-btn {
        position: absolute;
        top: 50%;
        right: 5px !important;
        transform: translateY(-50%);
        color: #000 !important;
        opacity: 1 !important;
        font-size: 25px;
        /* border: 1px solid #000 !important; */
        width: 25px;
        height: 25px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 5px;
        cursor: pointer;
        margin-top: 0 !important;
    }

    .modal-dialog .modal-content {
        width: 100% !important;
        max-width: 800px;
        margin: auto;
    }

    .modal-body label {
        text-align: right !important;
        /* width: 100%; */
    }

    .searchboxmain #reset i {
        color: #fff !important;
    }

    .div_custom_menu .navbar-custom-menu .col-md-10 .nav {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }

    .skin-blue .sidebar-menu>li>.treeview-menu {
       margin-left: 0 !important;
    }

    .mx-0{margin-left: 0;margin-right: 0;    }
    .plusMinus {	padding: 0;	margin: 0;	list-style: none;	display: flex;	column-gap: 10px;}
  
    #mytask1 .table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
    #mytask1 table.dataTable thead .sorting::after, #mytask1 table.dataTable thead .sorting_asc::after, #mytask1 table.dataTable thead .sorting_desc::after, #mytask1 table.dataTable thead .sorting_asc_disabled::after, #mytask1 table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}
    div.dataTables_wrapper div.dataTables_filter label {display: flex;align-items: baseline;}
    .searchboxmain > #reset {text-align: center;display: inline-block;cursor: pointer;}
    .time-box {min-width: 230px !important;}
    .p-menu {
        margin-top: 3px;
        margin-bottom: 5px;
    }
    .box_crd {width: 302px !important;}
    .navbar-nav > li > .dropdown-menu {padding: 0;min-width: 170px;}

    .main-header .navbar-custom-menu .navbar-right > .p-menu .dropdown-menu .active > a,
    .main-header .navbar-custom-menu .navbar-right > .p-menu .dropdown-menu .active > a:focus, 
    .main-header .navbar-custom-menu .navbar-right > .p-menu .dropdown-menu .active > a:hover {background-color: #00AAFF !important;   color: #fff !important;}

    /* all page css */
    .add-button {padding: 5px 10px !important;}
    label{ font-size: var(--font16) !important; color: var(--font-color) !important}
    label:has( > input[type="file"]) { color:#fff !important;}
    p { font-size: var(--font16) !important;}
    a { font-size: var(--font16) !important;}
    .form-control {font-size: var(--font16) !important;}
    .btn{font-size: var(--font16) !important;}    
    .modal-heading{font-size: var(--font18) !important;} 
    .table > thead > tr > th {font-size: var(--font16) !important;} 
    .table > tbody > tr > td {font-size: var(--font16) !important;} 
    div.dataTables_wrapper div.dataTables_filter label {margin-bottom: 0;}
    .btn_new_save, .btn_new_cancel {padding:0px !important; width: 78px !important; height:26px !important;border-radius: 7px !important;}

    .btn-action {display: inline-block; font-size: var(--font16);}
    .btn-action > i {border: 1px solid;padding: 3px 5px;border-radius: 5px;height: 27px;width: 27px;display: flex;align-items: center;justify-content: center;}
    /* .action-btn.edit-btn > i {color: #3c8dbc; border-color: #3c8dbc;} */
    .btn-action.delete-btn > i {color: #da0206; border-color: #da0206;}
    /* .action-btn.view-btn > i {color: #5a6268; border-color: #5a6268;} */
    /* .btn-action:hover > i{color: #fff;} */
    /* .action-btn.edit-btn:hover > i {background-color: #3c8dbc; border-color: #3c8dbc;} */
    .btn-action.delete-btn:hover > i {background-color: #da0206; border-color: #da0206;}
    /* .action-btn.view-btn:hover > i {background-color: #5a6268; border-color: #5a6268;} */

    @media screen and (min-width: 1500px) {
        .badge {
            background: red;
            color: #fff;
            font-weight: bold;
            border-radius: 5px;
            padding: 2px 5px 3px;
            font-size: 12px;
            left: 86px;
            position: absolute;
            top: 0px;
            z-index: 1;
        }
        .main-header .sidebar-toggle {
            margin-top: 0px;
            margin-right: 30px;
            margin-left: 45px;
        }
        .dashboardname {margin-top: 0px;}
        .header-logo {width: 40%;}
        .logo1 {width: 70%;}
        .time-box {
            padding-left: 30px !important;
            padding: 0;
            /* padding-bottom: 0; */
        }
        .navbar-right {
            margin-left: 20px;
        }
        .main-header .col-md-10 {
            margin-left: 15px;
            /* margin-right: 15px; */
        }
        .searchboxmain {width: 100%;}
        .search-li {width: 95%;}
        .searchboxmain > #search_types {padding-left: 12px !important;}
    }

    @media (min-width:768px) {
        .sidebar-mini.sidebar-collapse .main-header .logo {width: 50px;padding: 0 5px;display: flex;justify-content: center;align-items: center;}
        .sidebar-mini.sidebar-collapse .main-header .logo > .logo-mini{width: 100%;}
    }

    @media (max-width:1300px) {
        .main-header .sidebar-toggle {
            margin-left: 35px;
            margin-right: 15px;
        }
        .time-box {
            min-width: 220px !important;
        }
        .time-box {
            padding-left: 20px !important;
            padding: 0;
        }
        .main-header .navbar-custom-menu .col-md-10 {
            padding-left: 25px !important;
        }
    }
    @media (max-width:1200px) {
        .col-md-2.col-lg-3.col-sm-6.col-xs-12.div_1 {
            width: 45%;
        }

        .div_custom_menu .navbar-custom-menu .col-md-2 {
            width: 29%;
        }
    }

    @media (max-width:1200px) {
        .badge {
            left: 155px;
            top: 3px;
        }
        .skin-blue .main-header .navbar {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            height: auto !important;
            row-gap: 10px;
            padding: 10px 0;
        }

        .navbar-custom-menu .col-md-2 .navbar-nav>li {
            float: none;
        }
        .col-md-4.col-lg-3.col-sm-6.col-xs-12.header-logo {
            width: 60%;
        }
        .col-sm-6 {
            width: 26%;
        }
        .nav.navbar-nav.navbar-right {
            padding-left: 70px;
        }
        .navbar-right .dropdown-menu {right: auto;left: 0;}

    }
    @media (max-width:1060px) {
        .col-md-4.col-lg-3.col-sm-6.col-xs-12.header-logo {
            width: 55%;
        }
    }
    @media (max-width: 991px) {
        .col-md-4.col-lg-3.col-sm-6.col-xs-12.header-logo {
            width: 45%;
        }
        .pr-0 {
            padding-right: 15px;
        }
        .plll-0 {
            margin-left: 0px;
        }
        .pll-0 {
            margin-left: 0px !important;
        }
        textarea.form-control {
            width: 100% !important;
        }
        .pm-btn {
            margin-top: 5px;
        }
        .mtt-10{
            margin-top:10px;
        }
        .col-md-3.pm-btn {
            justify-content: start !important;
            margin-top: 5px !important;
        }
        .px-0 {
            padding-left: 15px;
            padding-right: 0;
        }
        .modal-body label {
            text-align: left !important;
        }

        #myModalcustomershseet .form-group {	margin-left: 0;	margin-right: 0;	padding-left: 15px;	padding-right: 15px;}
        #myModalcustomershseet .relatedto .one_line {	display: flex;	align-items: center;	margin-top: 10px;}
        #myModalcustomershseet .sele-box {	margin-left: -15px;	margin-right: -15px;}
        #myModalcustomershseet .date-box > div {	padding: 0;}
        #myModalnotes .text-right {	text-align: left;}
        .form-group.related-box .col-md-9 {padding-right: 0;}
        #myModalcustomershseet .pm-btn {padding-left: 15px !important;}
        .error {padding-left: 15px !important;margin-top: 5px;}
    }
    @media (max-width:835px) {
        .main-header .sidebar-toggle {
            margin-left: 25px;
            margin-right: 15px;
        }
        .nav.navbar-nav.navbar-right {
            padding-left: 0px;
        }
        .badge {
            left: 90px;
            top: 3px;
        }
    }
    @media (max-width: 800px) {
        .navbar-right {
            display: block;
        }
    }
    @media (max-width: 767px) {
        .modal .modal-dialog {
            width: 95% !important;
            margin-left: auto;
            margin-right: auto;
        }
        }
@media screen and (max-width: 767px) {
  div.dataTables_wrapper div.dataTables_length, div.dataTables_wrapper div.dataTables_filter, div.dataTables_wrapper div.dataTables_info, div.dataTables_wrapper div.dataTables_paginate {
    text-align: center;
    width: 100%;
  }
}
    @media (max-width: 767px) {
        .col-xs-4 {
            width: 100%;
        }
        .navbar-custom-menu .navbar-nav>li {
            float: left;
            width: 100%;
        }

        .searchboxmain {
            width: 90%;
        }
        .col-md-4.col-lg-3.col-sm-6.col-xs-12.header-logo {
            width: 59%;
        }
        .main-header .navbar-custom-menu .col-md-10 {
            width: 100%;
        }

        .navbar-custom-menu .col-md-2 .navbar-nav>li {
            display: flex;
        }

        .skin-blue .main-header .navbar .dropdown-menu li a {
            color: inherit;
        }

        .main-sidebar {
            margin-top: 175px;
            z-index: 99999999;
            padding-top: 0 !important;
            min-height: calc(100% - 175px);
        }

        .sidebar-open .content-wrapper,
        .sidebar-open .main-footer {
            transform: translate(0, 0);
        }
        .table-responsive{border: none;}

        .col-sm-4 {	width: 33.33333333%;}
        .box_crd > .form-inline {display: flex;flex-wrap: wrap;justify-content: center;}
        .main-header .navbar-right > li.dropdown.p-menu.open {position: relative !important;}
        .main-header .navbar-right > li.dropdown.p-menu.open > .dropdown-menu {max-width: 190px;left: 50%;transform: translateX(-50%);}
        .skin-blue .main-header .navbar .dropdown-menu li a:hover {	background: #367fa9;color: #fff;}
        
    }

    @media (max-width: 680px) {
        #mytask1 .table-responsive{overflow: hidden;}
        #mytask1 .table {display: block; overflow-x: auto;}
    }

    @media (max-width: 490px) {
        /* .main-sidebar {
            padding-top: 273px;
        } */
    }

    @media (max-width:487px) {
        /* .main-sidebar {
            padding-top: 345px !important;
        } */
    }

    @media (max-width:480px) {
        .main-header .navbar-custom-menu .col-md-10 {
            padding-left: 0px !important;
        }
        .main-header .navbar-custom-menu {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .main-header .col-md-10 {
            margin-left: 0;
        }

        .searchboxmain .form-control,.searchboxmain > #reset {
            margin-bottom: 0;
        }

        .col-md-2.col-lg-3.col-sm-6.col-xs-12.div_1 {
            width: 100%;
        }

        .col-md-4.col-lg-3.col-sm-6.col-xs-12 {
            width: 82%;
        }

        /* .main-sidebar {
            padding-top: 394px !important;
        } */

        .div_custom_menu .navbar-custom-menu .col-md-2 {
            width: auto;
        }

        .div_custom_menu .navbar-custom-menu .col-md-2 .nav {
            display: flex !important;
            justify-content: center !important;
            align-items: center !important;
        }

        .div_custom_menu .navbar-custom-menu .col-md-2 .nav>span {
            left: 80px !important;
        }
        .navbar-right .dropdown-menu {right: auto;left: 50%;transform: translateX(-50%);}
    }

    @media (min-width:992px) {
        /* #myModalnotes .col-md-3:has(> .d-flex > #notesrelatedname) {width: calc(25% + 56px);} */
        #myModalnotes .col-md-2.pm-btn:has(> .btn > .fa-plus) {width: calc(16.66666667% - 60px);}
    }

    
    
.entityname p {
    margin: 0px !important;
    padding: 0px !important;
    font-size: 12px !important;
    line-height: 17px;
}

#mytask1 td {
    white-space: nowrap;
}

#myModalnotes .select2-container--default .select2-selection--single .select2-selection__rendered {
    color: #000000 !important;
    line-height: 20px !important;
    padding-left:12px !important;
        margin-top: -1px !important;
}

div#notestable_filter label input {
    margin-bottom: 0 !important;
}

#admintable_filter label input {
    margin-bottom: 0 !important;
}

#sampleTable2_filter label input {
    margin-bottom: 0 !important;
}

#myModalcustomershseet .select2-container--default .select2-selection--single .select2-selection__rendered {
    color: #000000 !important;
    line-height: 33px !important;
    padding-left:3px !important;
        margin-top: -1px !important;
}

.modal-header {
        flex-wrap: nowrap !important;
}

.modal-title {
    font-size: 18px !important;
}

#myModalcustomershseetAdd .form-control, #myModalcustomershseetAdd .form-control-insu, #myModalcustomershseet .form-control, #myModalcustomershseet .form-control-insu, #conversationModal .form-control-insu, #conversationModal .form-control{
    border: 2px solid #29abe2 !important;
    color: #000 !important;
    -moz-box-shadow: 0px 1px 2px 0 rgba(0, 0, 0, 0.1);
    -webkit-box-shadow: 0px 1px 2px 0 rgba(0, 0, 0, 0.1);
    box-shadow: 0px 1px 2px 0 rgba(0, 0, 0, 0.1);
    border-color: #29abe2 !important;
    background-color: #FFF !important;
    font-size: 16px !important;
    height: 34px !important;
    padding: 0px 12px !important;
    border-radius: 0 !important;
}

#myModalcustomershseetAdd .select2-container--default .select2-selection--single, #myModalcustomershseet .select2-container--default .select2-selection--single, #conversationModal .select2-container--default .select2-selection--single {
  border: 2px solid #29abe2 !important;
    color: #000 !important;
    -moz-box-shadow: 0px 1px 2px 0 rgba(0, 0, 0, 0.1);
    -webkit-box-shadow: 0px 1px 2px 0 rgba(0, 0, 0, 0.1);
    box-shadow: 0px 1px 2px 0 rgba(0, 0, 0, 0.1);
    border-color: #29abe2 !important;
    background-color: #FFF !important;
    font-size: 16px !important;
    height: 34px !important;
    padding: 0px 12px !important;
    border-radius: 0 !important;
}

#conversationModal .select2-container--default .select2-selection--single .select2-selection__rendered {
    color: #444;
    line-height: 38px !important;
}

#basicExampleModal3 #empexample a span i {
    margin-left: 0 !important ;
}
#basicExampleModal3 #empexample a i.fa.fa-trash.btn.btn-danger{
    padding: 2px !important;
}
    /* @media (max-width: 420px) {
        .row.rela-box {	display: block !important;}
    } */
#notesModaladdbank .form-control, #notesModaladdbank .form-control-insu, #notesModal .form-control, #notesModal .form-control-insu, #myModalnotes .form-control-insu, #myModalnotes .form-control{
    border: 2px solid #29abe2 !important;
    color: #000 !important;
    -moz-box-shadow: 0px 1px 2px 0 rgba(0, 0, 0, 0.1);
    -webkit-box-shadow: 0px 1px 2px 0 rgba(0, 0, 0, 0.1);
    box-shadow: 0px 1px 2px 0 rgba(0, 0, 0, 0.1);
    border-color: #29abe2 !important;
    background-color: #FFF !important;
    font-size: 16px !important;
    height: 34px !important;
    padding: 0px 12px !important;
    border-radius: 0 !important;
}

#notesModaladdbank .select2-container--default .select2-selection--single, #notesModal .select2-container--default .select2-selection--single, #myModalnotes .select2-container--default .select2-selection--single {
  border: 2px solid #29abe2 !important;
    color: #000 !important;
    -moz-box-shadow: 0px 1px 2px 0 rgba(0, 0, 0, 0.1);
    -webkit-box-shadow: 0px 1px 2px 0 rgba(0, 0, 0, 0.1);
    box-shadow: 0px 1px 2px 0 rgba(0, 0, 0, 0.1);
    border-color: #29abe2 !important;
    background-color: #FFF !important;
    font-size: 16px !important;
    height: 34px !important;
    padding: 0px 12px !important;
    border-radius: 0 !important;
}

    </style>
    <div>
<header class="main-header">
    <!-- Logo -->
    <a href="{{ url('/Ganesh-Admin/dashboard') }}" class="logo"> <!-- mini logo for sidebar mini 50x50 pixels --> <img src="{{ s3_public_url('admincss/img/logo.png') }}" alt="" class="logo-mini"> <!-- logo for regular state and mobile devices --> <img src="{{ s3_public_url('admincss/img/logo.png') }}" alt="" class="logo-lg"> </a>
    <?php
    
    use Illuminate\Support\Facades\DB;
        //        $taskall = DB::table('tasks')->where('status', '!=',3)->where('checked', '=',0)->orderBy('created_at','desc')->get(); 
        //        echo"<pre>";print_r($taskall);die;
        $taskall = DB::table('tasks')->orderBy('priority', 'desc')->get();
        $conversationall = DB::table('conversation_sheet')->orderBy('created_at', 'desc')->get();
        $noteall = DB::table('notes_sheet')->orderBy('created_at', 'desc')->get();
        $empfsc = DB::table('employees')->where('fname', '!=', '')->get();
        $relatedNames = DB::table('relatednames')->get();
        $relatedNames1 = DB::table('relatednames')->get();
        $notesRelated = DB::table('notesrelateds')->get();
        $notesRelated1 = DB::table('notesrelateds')->get();
        $insuranceCompany = DB::table('insurancecompany')->where('status','2')->get();
        $customers = DB::table('customers')->get();
        $agentBroker = DB::table('agents')->get();
        $listemployeeuser = DB::table('employees')->where('fname', '!=', '')->where('lname', '!=', '')->orderBy('fname', 'ASC')->get();
        $insurancecompany1 = DB::table('insurancecompany')->where('type', '=', 'Insurance Company')->count();
        $insurancecompany = DB::table('insurancecompany')->where('type', '=', 'Insurance Company Broker')->count();
        $notifications_msg = DB::table('notification')->where('read_status', 0)->where('table_name', 'message')->get();
        $agent_id = isset($agent->id) ? $agent->id : null;
        //print_r($agent_id);
        $whomwith = DB::table('agent_contact_info')->where('agent_id',$agent_id)->get();
    ?>
    <!-- Header Navbar: style can be found in header.less -->
    <nav class="navbar navbar-static-top">
        <!-- <div class="col-md-1  col-sm-1 div_tog" style="padding:15px !important;width:5%;"> -->
        <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button"> <span class="sr-only">Toggle navigation</span>
        </a>
        <!-- </div> -->
        <div class="col-md-4 col-lg-3 col-sm-6 col-xs-12 header-logo"> 
            <div class="dashboardname">
                <a href='{{url('/Ganesh-Admin/dashboard')}}' class="logo1">
                <img src="{{ s3_public_url('admincss/img/DoMy-Insurance-02.png') }}" alt="" class="img-responsive">
            </a>
            </div>
        </div>
        <div class="col-md-2 col-lg-2 col-sm-6 col-xs-12 div_1 time-box">
            <div class="top_date_section top_company top-company-name-bg col-md-10" style="padding: 3px 15px; margin-top: 12px;">
                <div>
                    <div class="top_date_section" style="color:#000;">
                        <div class="top_date">
                            <i class="fa fa-calendar"></i> <span>{{ date('M. d, Y')}}</span>
                        </div>
                        <div class="top_day">
                            <i class="fa fa-calendar-o"></i> <span><?php echo date('l'); ?> </span>
                        </div>
                        <span class="top_time"><i class="fa fa-clock-o"></i> <span id="divUsa"> </span> <span> <?=$ctimezone?> </span></span>
                        <!--<div class="top_time">
                            <i class="fa fa-clock-o"></i> <span id="divUsa"></span><span> <?= $ctimezone ?> </span>
                        </div>-->
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-12 col-lg-6 col-sm-12 col-xs-12 div_custom_menu">
            <div class="navbar-custom-menu" style="padding-left:0px;">
                <div class="col-md-2">
                    <ul class="nav navbar-nav navbar-right">
                        <span class="badge">
                            <?php $countAll = count($taskall) + count($notifications_msg); //if($counttask !='0'){
                            ?>
                            <span class="badgebox">
                                <span class="bloinkcss" id="total_count"><?php echo $countAll; ?></span>
                            </span>
                            <?php //} 
                            ?>
                        </span>
                        <li id="fat-menu" class="dropdown" style="">

                            <a href="#" class="dropdown-toggle bell-icon-bg" id="drop3" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false" style="top: -2px;">
                                <img src="{{ s3_public_url('images/bell_icon.png') }}" style="width:auto !important;">
                            </a>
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
                                    <a style="cursor:pointer" href="{{url('Ganesh-Admin/quote')}}">
                                        <div class="col-sm-4 crd" data-toggle="modal" data-target="#">

                                            <img style="height: 100%;" src="{{ s3_public_url('forntcss/images/Quote.png') }}">
                                        </div>
                                    </a>
                                    
                                    <a href="{{url('/Ganesh-Admin/adminappointment/create')}}">
                                        <div class="col-sm-4 crd">
                                            <img style="height: 100%;" src="{{ s3_public_url('forntcss/images/Appointment.png') }}">
                                        </div>
                                    </a>
                                    <a href="#">
                                      
                                        <div class="col-sm-4 crd" data-toggle="modal" data-target="#modalComplaint">
                                            <img style="height: 100%;" src="{{ s3_public_url('forntcss/images/Complaint.png') }}">
                                        </div>
                                    </a>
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
                                        <img style="height: 100%;" src="{{ s3_public_url('forntcss/images/Task.png') }}">
                                    </div>
                                    

                                    <a href="{{url('/Ganesh-Admin/howtodo')}}">
                                        <div class="col-sm-4 crd">

                                            <img style="height: 100%;" src="{{ s3_public_url('forntcss/images/Howtodo.png') }}">
                                        </div>
                                    </a>
                                    <a href="{{url('/Ganesh-Admin/message')}}">
                                        <div class="col-sm-4 crd" data-toggle="modal" data-target="#">
                                            <span style="float: right; background: red; color: #fff; font-weight: bold; border-radius: 5px; padding: 0px 7px; position: absolute; right: 0; font-size: 12px; top: 0;">
                                                <?php $msgcount = count($notifications_msg); //if($msgcount !='0'){
                                                ?>
                                                <span class="badgebox">
                                                    <span class="bloinkcss" id="msgcount"><?php echo $msgcount; ?></span>
                                                </span>
                                                <?php //} 
                                                ?>
                                            </span>

                                            <img style="height: 100%;" src="{{ s3_public_url('forntcss/images/Message-DMI-Header-Icon.png') }}">
                                        </div>           
                                    </a>
                                    <a href="{{url('/Ganesh-Admin/faq')}}">
                                        <div class="col-sm-4 crd">
                                            <img style="height: 100%;" src="{{ s3_public_url('forntcss/images/FAQ.png') }}">
                                        </div>
                                    </a>
                                </div>
                            </ul>
                        </li>
                        <li id="fat-menu" class="dropdown" style="">
                            <a href="#" class="dropdown-toggle bell-icon-bg" style="padding-top :0px !important;padding-bottom:0px !important; margin-top: -7px;" id="drop3" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                                <img src="{{ s3_public_url('images/request.png') }}" style="width:auto !important;">
                                
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="drop3">
                                <li><a class="btn" href="{{url('Ganesh-Admin/adminrequest')}}?tab=in" style="margin: 5px;border: 1px solid #898989;text-align: left;"><i class="fa fa-user"></i> <span>Request Rec'd (In)</span></a></li>
                                <li><a class="btn" href="{{url('Ganesh-Admin/adminrequest')}}?tab=out"  style="margin: 5px;border: 1px solid #898989;text-align: left;"><i class="fa fa-sign-out"></i><span>Request Sent (Out)</span></a></li>
                            </ul>
                        </li>
                    </ul>

                </div>
                <div class="col-md-10">
                    <ul class="nav navbar-nav navbar-right" style="margin: 0px 30px;">
                        <li id="fat-menu " class="dropdown p-menu" style="text-align:center !important;">
                            <a href="#" class="dropdown-toggle user-dropdown" style="border-radius: 5px; width: fit-content;margin: 0 auto;margin-bottom: 0px;padding-left: 10px !important;padding-right: 10px !important;margin-bottom: 5px !important;color: #fff !important;" id="drop3" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                                <i class="fa fa-user" aria-hidden="true"></i> &nbsp;&nbsp;&nbsp;
                                <?php if (isset(Auth::user()->first_name)) {
                                    echo Auth::user()->first_name;
                                } ?>
                                <?php if (isset(Auth::user()->last_name)) {
                                    echo Auth::user()->last_name;
                                } ?> <span class="caret"></span>
                            </a>

                            <ul class="dropdown-menu" aria-labelledby="drop3">
                                <li><a class="btn"  style="margin: 5px;border: 1px solid #898989;text-align: left;" href="/live/Ganesh-Admin/profile"><i class="fa fa-user"></i> <span>My Profile</span></a></li>
                                <li><a class="btn"  style="margin: 5px;border: 1px solid #898989;text-align: left;" href="{{url('/Ganesh-Admin/email')}}"><i class="fa fa-envelope" style="color: inherit !important;border: none !important;width:  inherit !important;height: inherit !important;line-height: inherit !important;display: unset !important;border-radius: 0 !important;margin-top: 0;"></i><span>Email Access</span></a></li>

                                <!--<li><a href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();"><i class="fa fa-sign-out"></i><span>Logout</span></a></li>-->
                                <!--<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">{{ csrf_field() }}</form></li>-->
                                <li><a class="btn" style="margin: 5px;border: 1px solid #898989;text-align: left;" href="{{ route('logout') }}"><i class="fa fa-sign-out"></i><span>Logout</span></a></li>
                            </ul>
                        </li>
                        <li class="search-li">
                            <form autocomplete="off" role="form" id="saveForm" action="#" method="GET">
                                <div class="searchboxmain">
                                    <select class="form-control" name="search_types" id="search_types" required="" style="border-radius: 38px;min-width: 175px;">
                                        <option>Select</option>
                                        <option value="Agent_Broker">Agent / Agency</option>
                                        <option value="Bank">Bank</option>
                                        <option value="Employee">Employee / User</option>
                                        <option value="Insurance Company">Insurance Company</option>
                                        <option value="Member" selected>Member</option>
                                        <!-- <option value="Employer">Client Employee</option> -->
                                        <option value="Vendor">Vendor</option>
                                        <option value="Other">Other Contacts</option>
                                        <!--<option value="Policy">Policy</option>-->
                                    </select>
                                    <input type="text" class="form-control typeahead" id="searchName" name="keyword" placeholder="Search ..." value="{{old('keyword')}}">
                                    <a class="btn-action btn-action-header btn-view-edit btn-primary" style="background:#367fa9 !important;padding: 0px 0px !important;margin-left: 7px;display: flex;justify-content: center;align-items: center;min-height: 30px;" id="reset"><i class="fa fa-search" style="height: auto;width: auto;border: none;"></i></a>
                                    <ul id="searchList"></ul>
                                </div>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>     
        <audio controls id="audio" src="{{ asset('public/notification_sound/notification.mp3') }}" style="display:none;"></audio>
        <?php if ($countAll != 0) { ?>
            <script type="text/javascript">
                $(document).ready(function() {
                    // $('#audio')[0].play();
                });
            </script>

        <?php } ?>
    </nav>
</header>
<!-- Modal Convesation Start-->
<div id="myModalcustomershseet" class="modal fade" role="dialog" style="padding-right: 0 !important;">
    <div class="modal-dialog" style="max-width:800px !important; width:100%">
        <form method="post" id="saveConversation" action="{{route('addcoversationsheet')}}" class="form-horizontal" enctype="multipart/form-data">
            {{csrf_field()}}

            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header icon-header" style=" padding-right: 5px !important;">
                    <h4 class="modal-title">Conversation Sheet </h4>
                    <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body" style="width:100%; padding-right: 70px;">
                    <div >
                        <div class="form-group pll-0">
                            
                            <label class="control-label col-md-3 col-xs-12 text-right ws-n"><strong>Date :</strong></label>
                            <div class="col-md-3 col-xs-4">
                                <!--<input type="text" class="form-control effective_date2"/>-->
                                <input type="text" name="date" id="date" class="form-control" value="{{date('m/d/Y')}}" placeholder="Date"  style="" readonly>
                            </div>
                            
                            <label class="control-label col-md-1 col-xs-12 text-right px-0 ws-n plll-0"><strong>Day :</strong></label>
                            <div class="col-md-2 col-xs-4 pr-0">
                                <input type="text" name="day" id="day" class="form-control" placeholder="Day" value="{{date('l')}}" readonly>
                            </div>
                            
                            <label class="control-label col-md-1 col-xs-12 text-right px-0 ws-n "><strong>Time :</strong></label>
                            <div class="col-md-2 col-xs-4 pr-0">
                                <input type="text" name="time" id="time" class="form-control" value="{{date("g:i a")}}" placeholder="Time" readonly>
                            </div>
                            
                        </div>
                        <!-- <div class="form-group">
                            <div class="row" style="margin-top:20px;">
                    
                                <label class="control-label col-md-4" ><strong>Date:</strong></label>
                                <div class="col-md-7">
                                    <input type="text" name="date" id="date" class="form-control" value="{{date('m/d/Y')}}" placeholder="Date" readonly>
                                </div>
                            
                            </div>
                        </div>
        
                        <div class="form-group">
                            <div class="row">
                                <label class="control-label col-md-4" ><strong>Day:</strong></label>
                                <div class="col-md-7">
                                    <input type="text" name="day" id="day" class="form-control" placeholder="Day" value="{{date('l')}}" readonly>
                                </div>
                            </div>
                        </div>
                
            
                        <div class="form-group">
                            <div class="row">
                                <label class="control-label col-md-4"><strong>Time:</strong></label>
                                <div class="col-md-7" >
                                    <input type="text" name="time" id="time" class="form-control" value="{{date("g:i a")}}" placeholder="Time" readonly>
                                </div>
                            </div>
                        </div> -->
               
                
                        <div class="form-group pll-0 " style="margin-top: 10px;">
                            <label class="control-label col-md-3 text-right"><strong>Select :</strong></label>
                            <div class="col-md-6">
                                <div class="d-flex">
                                    <select class="form-control fsc-input select select1" name="type_user" id="type_user" required>
                                        <option value="">Select</option>
                                        <option value="Agent/Agency" >Agent/Agency</option>
                                        <option value="EE-User">EE-User</option>
                                        <option value="Insurance Company">Insurance Company</option>
                                        <option value="Member" >Member</option>
                                        
                                    </select>
                                </div>
                            </div>
                           
                            <div class="">
                                
                            </div>
                        </div>
                    </div>

                        <div class="form-group pll-0">
                            <label class="control-label col-md-3 text-right"><strong>Subject :</strong></label>
                            <div class="col-md-6">
                                <div class="d-flex">
                                    <select class="form-control related" name="conrelatedname" id="conrelatedname" required="" aria-required="true">
                                    <option value="">Select</option>
                                    @foreach($relatedNames1 as $relatedNames)
                                    <option value="{{$relatedNames->relatednames}}">{{$relatedNames->relatednames}}</option>
                                    @endforeach
                                    </select>
                                <!-- <div class="col-xs-1 purchase_estimate_date-asteriskconrelatedname error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->
                                </div>
                            </div>
                            <div class="col-md-3 pm-btn" style="text-align: left;">
                                <a class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModal" class="redius" style="margin-right: 0;"><i class="fa fa-plus"></i></a> &nbsp;&nbsp;&nbsp;
                                <a class="btn btn-primary modalConveration" data-toggle="modal" data-target="#basicExampleModal3" class="redius"><i class="fa fa-minus"></i></a>
                            </div>
                        </div>

                        <div class="form-group pll-0" id="employeeuserid" style="display:none;">
                            <div class="">
                                <label class="control-label col-md-3 text-right "><strong>EE-User :</strong></label>
                                <div class="col-md-8" >
                                    <select class="form-control select2 filterwithwhoms" id="filterwithwhoms" name="employeeuserid" style="">
                                        <option value="">Select</option>
                                        @foreach($listemployeeuser as $employee)
                                        <option value="{{$employee->id}}">{{$employee->fname}} {{$employee->mname}} {{$employee->lname}}</option>
                                        @endforeach
                                    </select>
                                </div>
                               <div class="col-md-1" style="padding: 0;" bis_skin_checked="1">
                                    <a href="{{ url('Ganesh-Admin/employee') }}" title="EE-User" target="_blank" style="display: inline-block;">
                                    <img src="{{ s3_public_url('insuranceCompanylogo/Conv.png') }}" style="height: 20px;">
                                </div>
                            </div>
                        </div>
                        <div class="form-group pll-0" id="insurancecompanyid" style="display:none;">
                            <div class="">
                                <label class="control-label col-md-3 text-right"><strong>Insurance Company :</strong></label>
                                <div class="col-md-8">
                                    <select class="form-control select2 customerid filterwithwhoms" id="admininsurancecompany" name="insurancecompanyid" style="">
                                        <option value="">Select</option>
                                        @foreach($insuranceCompany as $Company)
                                        <option value="{{$Company->id}}">{{$Company->company_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                 <div class="col-md-1" style="padding: 0;" bis_skin_checked="1">
                                    <a href="{{ url('Ganesh-Admin/insurance') }}" title="Insurance Company" target="_blank" style="display: inline-block;">
                                    <img src="{{ s3_public_url('insuranceCompanylogo/Conv.png') }}" style="height: 20px;">
                                </a>   
                                </div>
                            </div>
                        </div>

                        <div class="form-group pll-0" id="customerid" style="display:none;">
                            <div class="">
                                <label class="control-label col-md-3 text-right"><strong>Member :</strong></label>
                                <div class="col-md-8">
                                    <select class="form-control select5 select2 customerid filterwithwhoms" id="admincustomer" name="customerid" style="" >
                                        <option value="">Select</option>
                                        @foreach($customers as $customer)
                                        <?php 
                                            if($customer->businesstype=='Personal')
                                            { ?>
                                                 <option value="{{$customer->id}}">{{$customer->filename}} || {{$customer->fname}} {{$customer->mname}} {{$customer->lname}} || {{$customer->telephone1}}</option>
                                            <?php }else{ ?>
                                                     <option value="{{$customer->id}}">{{$customer->filename}} || {{$customer->company_name}} || {{$customer->telephone1}}</option>
                                            <?php  }
                                        ?>
                                       
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-1" style="padding: 0;" bis_skin_checked="1">
                                    <a href="{{ url('Ganesh-Admin/customer') }}" title="Member" target="_blank" style="display: inline-block;">
                                  
                                    <img src="{{ s3_public_url('insuranceCompanylogo/Conv.png') }}" style="height: 20px;">
                                </a>   
                                </div>
                            </div>
                        </div>

                        <div class="form-group pll-0" id="agentbrokerid" style="display:none;">
                            <div class="">
                                <label class="control-label col-md-3 text-right" ><strong>Agent / Agency :</strong></label>
                                <div class="col-md-8">
                                    <select class="form-control select2 filterwithwhoms" name="agentbrokerid" id="agent_brokerid" style="">
                                        <option value="">Select</option>
                                        @foreach($agentBroker as $agt)
                                        
                                            @if(!empty($agt->company_name))
                                                <option value="{{$agt->id}}">{{$agt->company_name}}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                                 <div class="col-md-1" style="padding: 0;" bis_skin_checked="1">
                                    <a href="{{ url('Ganesh-Admin/agent') }}" title="Agent / Agency" target="_blank" style="display: inline-block;">
                                    <img src="{{ s3_public_url('insuranceCompanylogo/Conv.png') }}" style="height: 20px;"></a>   
                                </div>
                            </div>
                        </div>
                        
                                <div class="form-group pll-0">
                                    <label class="control-label col-md-3 text-right">
                                        <strong>With Whom :</strong>
                                    </label>
                                    <div class="col-md-8 ">
                                        <select class="form-control valid" name="withwhom" id="addwithwhomss" style="width: 100%;" aria-invalid="false">
                                            <option value="">Select</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>
                                    <span id="mylinkjumps"></span>
                                </div>

                                <div class="form-group pll-0" id="othernamess" style="display: none;">
                                    <label class="control-label col-md-3 text-right"><strong>Other Name :</strong></label>
                                    <div class="col-md-9 ">
                                        <input type="text" class="form-control" name="othername">
                                    </div>
                                </div>

                                <div class="form-group pll-0">
                            <div class="">
                                <label class="control-label col-md-3 text-right" ><strong>Detail :</strong></label>
                                <div class="col-md-9">
                                    <textarea rows="3" cols="12" class="form-control" name="connotes" style=""> </textarea>
                                </div>
                            </div>
                            </div>
                     </div>
                        
                        <div class="modal-footer" style="border: none;padding-top:0;">

                            <div class="btn-box">
                                <ul>
                                    <li><input class="btn_new_save " id="recInserts" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li>
                                    <li><a class="btn_new_cancel" data-dismiss="modal" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;margin-left: 0 !important;">Cancel</a></li>
                                </ul>
                            </div>

                        </div>
                </div>            
            </div>

        </form>
    </div>
</div>
<!-- Modal Convesation End-->

<!--Modal Notes Start-->
<div id="myModalnotes" class="modal fade" role="dialog" style="padding-right: 0 !important;">
    <div class="modal-dialog" style="max-width: 800px !important;">
        <form method="post" id="addNotes" action="{{route('addnotesrelated')}}" class="form-horizontal" enctype="multipart/form-data">
            {{csrf_field()}}
            <input type="hidden" id="moduletoredirect_note" name="moduletoredirect_note">

            <!-- Modal content-->
            <div class="modal-content" style=" padding: 0 !important; width: 100% !important;">
                <div class="modal-header icon-header" style=" padding-right: 5px !important;">
                    <span class="pull-left col-md-4 NoteTitleLeft" style="font-weight:700;"></span>
                    <h4 class="modal-title col-md-4" style="font-weight:700;">Add Note</h4>
                    <span class="pull-right col-md-4 NoteTitleRight" style="font-weight:700;text-align:right;"></span>
                    <button type="button" class="close close-btn" data-dismiss="modal" id="CloseNoteModal" style="position: absolute;float: right;right: 0;">×</button>
                </div>
                <div class="modal-body" style="max-width:800px; width:100%; padding-bottom:5px; padding-right: 70px;">
                    <div class="form-group pll-0">
                        <label class="control-label col-md-3 col-xs-12 text-right ws-n" style="padding-right: 0 !important;"><strong>Date :</strong></label>
                        <div class="col-md-3 col-xs-4">
                            <!--<input type="text" class="form-control effective_date2"/>-->
                            <input type="text" name="notedate" id="date" class="form-control" value="{{date('m/d/Y')}}" placeholder="Date" readonly style="padding:0 5px !important;">
                        </div>
                        
                        <label class="control-label col-md-1 col-xs-12 text-right px-0 ws-n plll-0" style="padding-right: 0 !important;"><strong>Day :</strong></label>
                        <div class="col-md-2 col-xs-4 pr-0">
                            <input type="text" name="noteday" id="day2" class="form-control" placeholder="Day" value="{{date('l')}}" readonly>
                        </div>
                        
                        <label class="control-label col-md-1 col-xs-12 text-right px-0 ws-n" style="padding-right: 0 !important;"><strong>Time :</strong></label>
                        <div class="col-md-2 col-xs-4 pr-0">
                            <input type="text" name="notetime" id="time2" class="form-control" value="{{date("g:i a")}}" placeholder="Time" readonly>
                        </div>
                    </div>
                    <div class="form-group  pll-0" style="margin-top: 10px;">
                        <label class="control-label col-md-3 text-right" style="padding-right: 0 !important;"><strong>Select :</strong></label>
                        <div class="col-md-3">
                            <div class="d-flex">
                                <select class="form-control fsc-input select" name="notetype_user" id="notetype_user" required>
                                    <option value="">Select</option>
                                    <option>Agent/Agency</option>
                                    <option>EE-User</option>
                                    <option>Insurance Company</option>
                                    <option>Member</option>
                                    
                                </select>
                                <!-- <div class="col-xs-1 purchase_estimate_date-asterisktype_user error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label  class="control-label col-md-4 p-0" style="width: 27%; white-space: nowrap;"><strong>Type of Note : <span class="star-required"></span></strong></label>
                            <div class="col-md-8 pr-0" style="width: 73%;">
                                <select class="form-control not" name="notesrelatedcat" id="notesrelatedcat" required style="">
                                    <option value="">Select</option>
                                    <option>Permenant Note</option>
                                    <option>Temporary Note</option>
                                </select>
                            </div>
                            <!-- <div class="col-lg-1 purchase_estimate_date-asterisknot error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->
                        </div>
                    </div>

                    <div class="form-group pll-0">
                        <label class="control-label col-md-3 text-right" style="padding-right: 0 !important;"><strong>Subject :</strong></label>
                        <div class="col-md-6">
                            <div class="d-flex">
                                <select class="form-control related " name="noterelated" id="notesrelatedname" required>
                                    <option value="">Select</option>
                                    @foreach($notesRelated as $notesRelated)
                                    <option value="{{$notesRelated->notesrelated}}">{{$notesRelated->notesrelated}}</option>
                                    @endforeach
                                </select>
                                @if($errors->has('notesrelated'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('notesrelated') }}</strong>
                                </span>
                                @endif
                                <!-- <div class="col-xs-1 purchase_estimate_date-asteriskconrelatedname error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->
                            </div>
                        </div>
                        <div class="col-md-2 pm-btn" style="display: flex;">
                            <a class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModalNotes" style="margin-right: 0;"><i class="fa fa-plus"></i></a> &nbsp;&nbsp;&nbsp;
                            <a class="btn btn-primary modalsubjects" data-toggle="modal" data-target="#basicExampleModal4"><i class="fa fa-minus"></i></a>
                        </div>
                    </div>

                    <div class="form-group pll-0" id="noteemployeeuserid" style="display:none;">
                        <label class="control-label col-md-3" style="padding-right: 0 !important;"><strong>EE-User :</strong> <span class="star-required"></span></label>
                        <div class="col-md-8" style="">
                            <select class="form-control euser filterwithwhom select2" name="noteemployeeuserid">
                                <option value="">Select</option>
                                @foreach($listemployeeuser as $employee)
                                <option value="{{$employee->id}}">{{$employee->fname}} {{$employee->mname}} {{$employee->lname}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-1" style="padding: 0;" bis_skin_checked="1">
                            <a href="{{url('/Ganesh-Admin/employee')}}" title="EE-User" target="_blank" style="display: inline-block;">
                           <img src="{{ s3_public_url('insuranceCompanylogo/Conv.png') }}" style="height: 20px;"></a>   
                        </div>
                    </div>

                    <div class="form-group pll-0" id="noteinsurancecompanyid" style="display:none;">
                        <label class="control-label col-md-3" style="padding-right: 0 !important;"><strong>Insurance Company :</strong> <span class="star-required"></span></label>
                        <div class="col-md-8" style="">
                            <select class="form-control insurance filterwithwhom select2" name="noteinsurancecompanyid" id="noteinsurancecompany">
                                <option value="">Select</option>
                                @foreach($insuranceCompany as $Company)
                                <option value="{{$Company->id}}">{{$Company->company_name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-1" style="padding: 0;" bis_skin_checked="1">  
                            <a href="{{url('/Ganesh-Admin/insurance')}}" title="Insurance Company" target="_blank" style="display: inline-block;">
                            <img src="{{ s3_public_url('insuranceCompanylogo/Conv.png') }}" style="height: 20px;"></a>   
                        </div>
                    </div>

                    <div class="form-group pll-0" id="notecustomerid" style="display:none;">
                        <label class="control-label col-md-3" style="padding-right: 0 !important;"><strong>Customer :</strong> <span class="star-required"></span></label>
                        <div class="col-md-8" style="">
                            <select class="form-control customer filterwithwhom select2" name="notecustomerid" id="notecustomername">
                                <option value="">Select</option>
                                @foreach($customers as $customer)
                                <option value="{{$customer->id}}">{{$customer->fname}} {{$customer->mname}} {{$customer->lname}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-1" style="padding: 0;" bis_skin_checked="1">
                            <a href="{{url('/Ganesh-Admin/customer')}}" title="Member" target="_blank" style="display: inline-block;">
                            <img src="{{ s3_public_url('insuranceCompanylogo/Conv.png') }}" style="height: 20px;"></a>   
                        </div>
                    </div>

                    <div class="form-group pll-0" id="noteagentbrokerid" style="display:none;">
                        
                        <label class="control-label col-md-3" style="padding-right: 0 !important;"><strong>Agent / Agency :</strong> <span class="star-required"></span></label>
                      
                        <div class="col-md-8" style="">
                            <select class="form-control agent filterwithwhom select2" name="noteagentagency" id="noteagentagency">
                                <option value="">Select</option>
                                @foreach($agentBroker as $agt)
                                    @if(!empty($agt->company_name))
                                        <option value="{{$agt->id}}">{{$agt->company_name}}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-1" style="padding: 0;" bis_skin_checked="1">
                       
                            <a href="{{url('/Ganesh-Admin/agent')}}" title="Agent / Agency" target="_blank" style="display: inline-block;">
                            <img src="{{ s3_public_url('insuranceCompanylogo/Conv.png') }}" style="height: 20px;"></a>   
                        </div>
                    </div>
                   
                    <div class="form-group pll-0">
                        <label class="control-label col-md-3 text-right" style="padding-right: 0 !important;">
                            <strong>With Whom :</strong>
                        </label>
                        <div class="col-md-8 ">
                            <select class="form-control valid" name="withwhomnote" id="noteaddwithwhoms_edit" style="width: 100%;" aria-invalid="false">
                                <option value="">Select</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <span id="mylinkjumpsnote"></span>
                    </div>

                    <div class="form-group pll-0" id="noteothername_edit" style="display: none;">
                        <label class="control-label col-md-3 text-right" style="padding-right: 0 !important;"><strong>Other Name :</strong></label>
                        <div class="col-md-9 ">
                            <input type="text" class="form-control" name="noteothername">
                        </div>
                    </div>
                    <div class="form-group pll-0">                        
                        <label class="control-label col-md-3" style="padding-right: 0 !important;"><strong>Note :</strong></label>                        
                        <div class="col-md-9" style="">
                            <textarea rows="3" cols="12" class="form-control" name="notes" style=""></textarea>
                        </div>
                    </div>

                </div>
                <div class="modal-footer" style="border: none;padding-top: 5px;">
                    <div class="col-xs-12">
                        <div class="btn-box">
                            <ul>
                                <li> <input class="btn_new_save" id="recInsert2" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li>
                                <li><a class="btn_new_cancel" data-dismiss="modal" style="width: 78px !important; padding:0px !important; height:26px !important; border-radius: 7px !important;">Cancel</a></li>
                            </ul>
                        </div>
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

<script>
    $(function() {
        $('#saveConversation').validate({ // initialize the plugin
            rules: {
                conrelatedname: {
                    required: true,
                },
                type_user: {
                    required: true,
                },
                insurancecompanyid: {
                    required: function() {
                        if ($('#type_user').val() == 'Insurance Company') {
                            return true;
                        } else {
                            return false;
                        }
                    }
                },
                employeeuserid: {
                    required: function() {
                        if ($('#type_user').val() == 'EE-User') {
                            return true;
                        } else {
                            return false;
                        }
                    }
                },
                customerid: {
                    required: function() {
                        if ($('#type_user').val() == 'Member') {
                            return true;
                        } else {
                            return false;
                        }
                    }
                },
                agentbrokerid: {
                    required: function() {
                        if ($('#type_user').val() == 'Agent/Agency') {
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
                conrelatedname: {
                    required: "This field is required.",
                },
                type_user: {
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

<!-- Task Modal Start-->
<div id="mytask1" class="modal fade" role="dialog">
    <div class="modal-dialog" style="max-width:900px !important;width: 100% !important;">
        <form method="post" action="" class="form-horizontal" enctype="multipart/form-data">

            <!-- Modal content-->
            <div class="modal-content" style="max-width:900px !important;" >
                <div class="modal-header icon-header" style="padding-right: 5px !important;">
                    <h4 class="modal-title">Task</h4>
                    <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body" style="display: block!important">
                    <div>
                        <div class="table-responsive" style="overflow:auto !important;">
                            <table class="table table-hover table-bordered" id="sampleTable2" style="margin-bottom: 0;">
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
                                    // echo "<pre>";print_r($taskall);exit;
                                    ?>
                                    <?php /* $taskall = $taskall->sortByDesc('created_at'); */
                 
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

                                        <td>@if($com->created_at!='') {!! date('m/d/Y',strtotime($com->created_at)) !!}<br>{{$com->time}}@endif</td>
                                        <td style="background-color:{{$class}};">{{$com->priority}}</td>
                                        <!-- <td>@if($com->admin_id) Admin @endif</td> -->
                                        <td>@foreach($empfsc as $com2) @if($com->employeeid==$com2->id) {{ucwords($com2->fname)}} {{ucwords($com2->mname)}} {{ucwords($com2->lname)}} @endif @endforeach</td>
                                        <?php $insurancecompany = DB::table('insurancecompany')->where('id', $com->insurance_company)->first();
                                            $agent = DB::table('agents')->where('id', $com->insurance_company)->first();
                                            $member = DB::table('customers')->where('id', $com->insurance_company)->first(); ?>
                                        <td>
                                            @if ($com->whone == 'Insurance Company') 

                                            @if (!is_null($insurancecompany))
                                                <a href="{{ url('Ganesh-Admin/insurance/' . $insurancecompany->id . '/edit') }}">
                                                    {{ $insurancecompany->insuranceid ?? '' }} <br> Insurance Company  <br>
                                                    ({{ $insurancecompany->company_name ?? '' }})
                                                </a>
                                            @endif

                                                @elseif ($com->whone == 'Agent / Agency')
                                                @if (!is_null($agent))
                                                <a href="{{ url('Ganesh-Admin/agent/' . $agent->id . '/edit') }}">
                                                {{$agent->agent_id ?? ''}} <br> Agent  <br>
                                                ({{$agent->fname ?? ''}} {{$agent->lname ?? ''}})
                                                </a>
                                                @endif

                                                @elseif ($com->whone == 'Member')
                                                @if (!is_null($member))
                                                <a href="{{ url('Ganesh-Admin/customer/' . $member->id . '/edit') }}">
                                                {{$member->filename ?? ''}} <br> Member  <br>
                                                ({{$member->fname ?? ''}} {{$member->lname ?? ''}})
                                                </a>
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
                                        <td style="text-align:center;"><a class="btn-action btn-view-edit" style="background: transparent !important;" href="{{route('admintask.edit',$com->id)}}"><i class="fa fa-edit" style="color:#3b98c8"></i></a></td>
                                    </tr>
                                    @endforeach
                                   
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <div class="btn-box">
                        <ul>
                            <li><a href="{{url('Ganesh-Admin/admintask/create')}}" class="btn btn-warning">New Task</a></li>
                            <li><button type="button" class="btn_new_cancel" data-dismiss="modal">Cancel</button></li>
                            <li><a href="{{url('Ganesh-Admin/admintask')}}" class="btn btn-" style="background-color:  #204d74 !important;color: #fff !important;">Task List</a></li>
                        </ul>
                    </div>
                    <!-- <div class="col-md-12 pull-right" style="padding-left:6px; margin-top:3px; padding-right:0px; text-align:center;">
                        <div style="">
                            &nbsp;&nbsp;&nbsp;
                            &nbsp;&nbsp;&nbsp;
                            
                        </div>
                    </div> -->
                    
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
            <div class="modal-header icon-header" style="padding-right: 5px !important;">
                <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" id="exampleModalLabel">Subject to Conversation</h4>

            </div>
            <form action="" method="post" id="ajax1">
                {{csrf_field()}}
                <div class="modal-body" style="width:100%;padding-top: 5px; padding-left: 30px;">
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
                                <li><button type="button" id="addrelatedname" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Save</button></li>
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

<!--Minus Convesation value Model Start-->
<div class="modal fade" id="basicExampleModal3"  style="z-index: 1052;" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog" role="document">

        <div class="modal-content" >

            <div class="modal-header icon-header" style="padding-right:5px !important;">

                <span class="pull-left col-md-4" style="font-weight:700;">&nbsp;</span>

                <h4 class="modal-title col-md-4" style="text-align:center;">Subject to Conversation</h4>

                <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">&nbsp;</span>

                <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>

                </button>

            </div>


            <div class="modal-body" id="minus-converation-model-body" style=" width:100%;">            </div>

             <div class="modal-footer"style="border:none;padding-top: 0;">
                <div class="col-xs-12">
                    
                </div>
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

                  <table class="table table-bordered" style="display: table;    ">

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
                     <li style="background: #1885f2 !important;border-radius: 7px;">
                        <a href="{{ url('Ganesh-Admin/complaint') }}" class="taskList" style="color: white !important;line-height: 28px;padding: 7px 6px;">Complaint List</a>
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
    <div class="modal-dialog" role="document" style="max-width: 600px;width: 100%;">
        <div class="modal-content" style=" padding: 0 !important;">
            <div class="modal-header icon-header" style=" padding-right: 5px !important;">
                <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" id="exampleModalLabel">Subject to Notes</h4>

            </div>
            <form action="" method="post" id="ajax2">
                {{csrf_field()}}
                <div class="modal-body" style="width:100%;padding-top: 5px; padding-left: 30px;">
                    <div class="form-group">
                        <div class="col-xs-11">
                            <input type="text" id="newnotesrelated" name="newopt2" class="form-control" placeholder="Related Name" />
                        </div>
                        <div class="col-xs-1 purchase_estimate_date-asterisknewnotesrelated input-group" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                    </div>
                </div>
                
                <div class="modal-footer" style="border: none;padding-top: 0;">
                    <div class="col-xs-12">
                        <div class="btn-box">
                            <ul>
                                <li><button type="button" id="notesrelated" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Save</button></li>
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

<!--Minus Notes value Model Start-->
<div class="modal fade" id="basicExampleModal4" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="z-index: 1051;">
    <div class="modal-dialog" role="document" style="">
        <div class="modal-content" style="padding: 0 !important;">
            <div class="modal-header icon-header" style="padding-right:5px !important;">
                <h4 class="modal-title" id="exampleModalLabel" style="">Subject to Notes
                </h4>
                <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">&times;</span></button>

            </div>
            <div class="modal-body" id="minus-notes-model-body" style=" width:100%;padding-bottom: 0;">

            </div>
          
            <div class="modal-footer" style="border:none;padding-top: 0;">
                <div class="col-xs-12">
                    
                </div>
            </div>
        </div>
    </div>
</div>
<!--Minus Notes value Model End-->

<div class="card-body">
    @if (session('status'))
    <div class="alert alert-success">
        {{ session('status') }}
    </div>
    @endif
</div>

<div id="newmyModal" class="modal close-modal fade in" role="dialog" style="display: none;">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content" style=" padding: 0 !important;">
            <div class="modal-header icon-header">
                <button type="button" class="close close-btn" data-dismiss="modal">×</button>
                <h4 class="modal-title" id="headings" style="width:100%;">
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
            <div class="modal-body" style="width:100%;display: inline-block !important;">
                <div class="col-md-12" id="modal_body">
                    <div class="row form-group ceid" id="idsss">
                        <label class="control-label col-md-3 text-left memberrr" >ID:</label>
                        <div class="col-md-9">
                            <input class="form-control" type="text" id="modal_entityids" readonly="" style="width:150px;">
                        </div>
                    </div>
                    <div class="row form-group" id="companyname1">
                        <label class="control-label col-md-3 text-left" for="company_name_field">Company Name</label>
                            <div class="col-md-9" bis_skin_checked="1">
                        <input type="text" id="company_name_field" name="company_name" class="form-control" placeholder="Company Name" readonly="">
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
                            <div class="col-md-3 mtt-10">
                                <input class="form-control modal_teltype" id="modal_teltype" type="text" id="" readonly="">
                            </div>
                            <div class="col-md-2 mtt-10">
                                <input class="form-control modal_exts" id="modal_exts" type="text" placeholder="Ext" readonly="">
                            </div>
                        </div>

                        <div class="row form-group">
                            <label class="control-label col-md-3 text-left">Telephone 2:</label>
                            <div class="col-md-4">
                                <input class="form-control modal_telephonesNo2" type="text" id="modal_telephonesNo2" readonly="">
                            </div>
                            <div class="col-md-3 mtt-10">
                                <input class="form-control modal_teltype2" type="text" id="modal_teltype2" readonly="">
                            </div>
                            <div class="col-md-2 mtt-10">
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
                        <div class="personalstatus" style="">
                            <div class="row form-group">
                                <label class="control-label col-md-3 text-left"> Status:</label>
                                <div class="col-md-9">
                                    <input class="form-control modal_status" type="text" id="personalstatus" readonly="">
                                </div>
                            </div>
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

            </div>
            <div class="modal-footer" style="text-align:center;">
                <span class="ahref" id="modalEdit"><a href class="btn btn-primary modalEdit" style="border:1px solid #3c8dbc !important;background:#3c8dbc !important;color:#fff!important;width:13%;">Go</a></span>
                <!-- <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">Close</button> -->
            </div>
        </div>
    </div>
</div>

<!-- <script>
    $('#agent_brokerid').on('change', function () {
    var cid = $("#agent_brokerid").val();
    var type = $("#type_user").val();

    $.ajax({
        type: "POST",
        url: "{{ route('getwithwhomagentheader') }}",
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
                    var fullName = (item.nametype || "") + " " + (item.fname || "") + " " + (item.mname || "") + " " + (item.lname || "");
                    fullName = fullName.trim();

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

        
        $('#addwithwhomss').on('change', function () {
        if ($(this).val() === 'Other') {
            $('#othernamess').show();
        } else {
            $('#othernamess').hide();
        }
    });
</script> -->
<!-- conversation with whom -->
<script>
$(document).ready(function () {
    $('.filterwithwhoms').on('change', function () {
            var type = $("#type_user").val();

           if(type=="Agent/Agency")
    {
        var cid = $("#agent_brokerid").val();

    }else if(type=="Insurance Company")
    {
        var cid = $("#admininsurancecompany").val();
    }else if(type=="Member")
    {
        var cid = $("#admincustomer").val();
    }else if(type=="EE-User")
    {
        var cid = $("#filterwithwhoms").val();
    } else {
         var cid ='';
    }
    $.ajax({
        type: "POST",
        url: "{{ route('getwithwhomagentheader') }}",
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
                        var fullName = (item.nametype || "") + " " + (item.fname || "") + " " + (item.lname || "");
                        fullName = fullName.trim();
                        iconUrl = `{{ url('Ganesh-Admin/agent') }}/${item.agent_id}/edit?tab=2`;
                    }else if(type=="Insurance Company")
                    {
    
                       var fullName = (item.ins_name || "");
                        fullName = fullName.trim();
                    }
                    else if(type=="Member")
                    {
    
                       var fullName = (item.nametype || "") + " " + (item.first_name || "") + " " + (item.last_name || "");
                        fullName = fullName.trim();
                        iconUrl = `{{ url('Ganesh-Admin/customer') }}/${item.customerid}/edit?tab=3`;
                    }
                    else if(type=="EE-User")
                    {
                        fullName ='';
                    }
                  
                    if (fullName) {
                        $('#addwithwhomss').append(
                            `<option value="${fullName}">${fullName}</option>`
                        );

                        $('#mylinkjumps').empty();

                         $('#mylinkjumps').append(`
                            <div class="col-md-1" style="top: 0; right: 15px;">
                                <a href="${iconUrl}" target="_blank">
                                    <img src="{{ s3_public_url('insuranceCompanylogo/Conv.png') }}" style="height: 20px;">
                                </a>
                            </div>
                        `);
                    }
                });
            }
        }
    });
});

$('#addwithwhomss').on('change', function () {
    if ($(this).val() === 'Other') {
        $('#othernamess').show();
    } else {
        $('#othernamess').hide();
    }
});
});
</script>
<!-- note add -->
<script>
$(document).ready(function () {
    $('.filterwithwhom').on('change', function () { 
    var type = $("#notetype_user").val();
    
    if(type=="Agent/Agency")
    {
        var cid = $("#noteagentagency").val();
    }else if(type=="Insurance Company")
    {
        var cid = $("#noteinsurancecompany").val();
    }else if(type=="Member")
    {
        var cid = $("#notecustomername").val();
    }else if(type=="EE-User")
    {
        var cid = $(".euser").val();
    } else {
         var cid ='';
    }
    $.ajax({
        type: "POST",
        url: "{{ route('getwithwhomagentheadernote') }}",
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
                        iconUrl = `{{ url('Ganesh-Admin/agent') }}/${item.agent_id}/edit?tab=2`;
                    }else if(type=="Insurance Company")
                    {
    
                       var fullName = (item.ins_name || "");
                        fullName = fullName.trim();
                    }
                    else if(type=="Member")
                    {
    
                       var fullName = (item.nametype || "") + " " + (item.first_name || "") + " " + (item.middle_name || "") + " " + (item.last_name || "");
                        fullName = fullName.trim();
                        iconUrl =  `{{ url('/Ganesh-Admin/customer') }}/${item.customerid}/edit?tab=3`;
                    }
                    else if(type=="EE-User")
                    {
                        fullName ='';
                    }
                    

                    if (fullName) {
                        $('#noteaddwithwhoms_edit').append(
                            `<option value="${fullName}">${fullName}</option>`
                        );

                        $('#mylinkjumpsnote').empty();

                         $('#mylinkjumpsnote').append(`
                            <div class="col-md-1" style="top: 0; right: 15px;">
                                <a href="${iconUrl}" target="_blank">
                                    <img src="{{ s3_public_url('insuranceCompanylogo/Conv.png') }}" style="height: 20px;">
                                </a>
                            </div>
                        `);
                    }
                });
            }
        }
    });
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-3-typeahead/4.0.1/bootstrap3-typeahead.min.js"></script>
  
<script>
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
        //alert(query);
        if (query != '') {
            $.ajax({
                type: "get",
                url: "{{ route('autocomplete') }}",
                data: {
                    'query': query,
                    'search_types': search_types
                },
                success: function(data) {
                
                    $('#searchList').empty();
                    //                            console.log(data);return;
                    $('#searchList').fadeIn();
                    if (data != '') {
                        $.each(data, function(key, value) {
                            //                                    console.log(value['recordMatch']);
                            if (!$.trim(value['name'])) {
                                value['name'] = ' ';
                            }
                            if (!$.trim(value['mname'])) {
                                value['mname'] = ' ';
                            }
                            if (!$.trim(value['lname'])) {
                                value['lname'] = ' ';
                            }
                            //                                console.log(value['mname']);
                            //                                console.log(value['lname']);return;
                            html_add += '<li style="text-align:left;">' +
                                '<a onclick="myfun(' + value["id"] + ', \'' + value["type"] + '\')">';
                            if (value["type"] == 'Employee') {
                                html_add += '<span class="bgcolors" style="height:57px !important;">E</span>' +
                                    '<span class="clientalign" style="min-height:57px !important;width: 185px;">' + value["unique_id"] + '</span>' +
                                    '<span class="entityname">' +
                                        '<p>' + value["name"] + ' ' + value["mname"] + ' ' + value["lname"] + '</p>' +
                                        '<p>' + value["email"] + '</p>' +
                                        '<p>' + value["telephone1"] + '</p>' +
                                    '</span>';
                            }
                            if (value["type"] == 'Vendor') {
                             html_add += '<span class="bgcolors" style="height:57px !important;">V</span>' +
                                '<span class="clientalign" style="min-height:57px !important;width: 185px;">' + value["name"] + '</span>' +
                                '<span class="entityname">' +
                                    '<p>' + value["name"] + ' ' + value["mname"] + ' ' + value["lname"] + '</p>' +
                                    '<p>' + value["email"] + '</p>' +
                                    '<p>' + value["telephone1"] + '</p>' +
                                '</span>';
                            }

                            if (value["type"] == 'User') {
                                html_add += '<span class="bgcolors" style="height:57px !important;">U</span>' +
                                '<span class="clientalign" style="min-height:57px !important;width: 185px;">' + value["unique_id"] + '</span>' +
                                '<span class="entityname">' +
                                    '<p>' + value["name"] + ' ' + value["mname"] + ' ' + value["lname"] + '</p>' +
                                    '<p>' + value["email"] + '</p>' +
                                    '<p>' + value["telephone1"] + '</p>' +
                                '</span>';
                            }
                            if (value["type"] == 'Insurance Company' || value["type"] == 'Insurance Company Broker' || value["type"] == 'Insurance Company Wholesaler') {
                                if (value["email"] == null) {
                                    value["email"] = '';
                                }
                                const email = value["email"] ? value["email"] : '<span></span>';
                                html_add += '<span class="bgcolors" style="height:57px !important;">' + 'ins'.toUpperCase() + '</span>' +
                                '<span class="clientalign" style="min-height:57px !important;width: 186px;">' + value["unique_id"] + '</span>' +
                                '<span class="entityname">' +
                                    '<p>' + value["name"] + '</p>' +
                                    '<p>' + email + '</p>' +
                                    '<p>' + value["telephone1"] + '</p>' +
                                '</span>';

                                        
                            }
                            if (value["type"] == 'Agent') {
                                html_add += '<span class="bgcolors" style="height:57px !important;">' + 'a/a'.toUpperCase() + '</span>' +
                                    '<span class="clientalign" style="min-height:57px !important;width: 185px;">' + value["unique_id"] + '</span>' +
                                    '<span class="entityname">' +
                                        '<p>' + value["name"] + ' ' + value["mname"] + ' ' + value["lname"] + '</p>' +
                                        '<p>' + value["basic_email"] + '</p>' +
                                        '<p>' + value["basic_telephone1"] + '</p>' +
                                    '</span>';
                            }
                            if (value["type"] == 'Agency') {
                                html_add += '<span class="bgcolors" style="height:57px !important;">' + 'a/a'.toUpperCase() + '</span>' +
                                '<span class="clientalign" style="min-height:57px !important;width: 185px;">' + value["unique_id"] + '</span>' +
                                '<span class="entityname">' +
                                    '<p>' + value["company_name"] + '</p>' +
                                    '<p>' + value["basic_email"] + '</p>' +
                                    '<p>' + value["basic_telephone1"] + '</p>' +
                                '</span>';
                            }

                            if (value["type"] == 'other') {
                                html_add += '<span class="bgcolors" style="height:57px !important;">' + 'o'.toUpperCase() + '</span>' +
                                    '<span class="clientalign" style="min-height:57px !important;width: 185px;">' + value["name"] + ' ' + value["lname"] + '</span>' +
                                    '<span class="entityname">' +
                                        '<p>' + value["name"] + ' ' + value["lname"] + '</p>' +
                                        '<p>' + value["email"] + '</p>' +
                                        '<p>' + value["business_no"] + '</p>' +
                                    '</span>';

                            }

                            if (value["businesstype"] == 'Business') {
                                const businessName = value["business_name"] ? value["business_name"] : '<span></span>';
                                html_add += '<span class="bgcolors" style="height:57px !important;">' + 'm'.toUpperCase() + '</span>' +
                                    '<span class="clientalign" style="min-height:57px !important;width: 185px;">' + value["unique_id"] + '</span>' +
                                    '<span class="entityname">' +
                                        '<p>' + value["company_name"] + '</p>' +
                                        '<p>' + businessName + '</p>' +
                                        '<p>' + value["telephone1"] + '</p>' +
                                    '</span>';
                            }
                            else if (value["businesstype"] == 'Personal') {
                                html_add += '<span class="bgcolors" style="height:57px !important;">' + 'ct'.toUpperCase() + '</span>' +
                                '<span class="clientalign" style="min-height:57px !important;width: 185px;">' + value["name"] + '</span>' +
                                '<span class="entityname">' +
                                    '<p>' + value["name"] + ' ' + value["lname"] + ' ' + value["email"] + '</p>' +
                                    '<p>' + value["business_no"] + '</p>' +
                                '</span>';

                            }
                            if (value["type"] == 'Commercial' || value["type"] == 'Residential') {
                                if (value["email"] == null) {
                                    value["email"] = '';
                                }
                                var nametype = value["nametype"].charAt(0).toUpperCase() + value["nametype"].slice(1);
                               html_add += '<span class="bgcolors" style="height:57px !important;">' + 'q'.toUpperCase() + '</span>' +
                                    '<span class="clientalign" style="min-height:57px !important;width: 185px;">' + value["unique_id"] + '</span>' +
                                    '<span class="entityname">' +
                                        '<p>' + nametype + ' ' + value["fname"] + ' ' + value["lname"] + '</p>' +
                                        '<p>' + value["email"] + '</p>' +
                                        '<p>' + value["cont_telephone_number1"] + '</p>' +
                                    '</span>';
                            }
                            if (value["type"] == 'Bank') {
                                 html_add += '<span class="bgcolors" style="height:57px !important;">' + 'b'.toUpperCase() + '</span>' +
                                    '<span class="clientalign" style="min-height:57px !important;width: 185px;">' + value["routingnumber"] + '</span>' +
                                    '<span class="entityname">' +
                                        '<p>' + value["bankname"] + '</p>' +
                                        '<p>' + value["bankwebsite"] + '</p>' +
                                        '<p>' + value["contactnumber"] + '</p>' +
                                    '</span>';
                            }
                            
                           
                            html_add += '</a></li>';
                        });
                        //console.log(html_add);return;
                        $("#searchList").html(html_add);
                    } else {
                        $('#searchList').empty();
                    }
                }
            });
        } else {
            $('#searchList').empty();
        }

 $('.close-btn').click(function(e) {

$('.close-modal').hide();
e.preventDefault();
});
    });

$(document).ready(function () {


    $(function() {

        $('#addrelatedname').click(function() { //alert();
            var newopt = $('#newrelatednames').val();

            if (newopt == '') {
                alert('Please enter somethings!');
                return;
            }

            //check if the option value is already in the select box
            $('#vendor_product option').each(function(index) {
                if ($(this).val() == newopt) {
                    alert('Duplicate option, Please enter new!');
                }
            })

            $.ajax({
            type: "post",
            url: "{{route('relatednames')}}",
            dataType: "json",
            data: $('#ajax1').serialize(),
            success: function() {
                alert('Successfully Added');
                $('#conrelatedname').append(`<option value="${newopt}">${newopt}</option>`);
                $('#conrelatednames').append(`<option value="${newopt}">${newopt}</option>`);
                $('#conrelatedname_edit_conversation').append(`<option value="${newopt}">${newopt}</option>`);
                $('#vendor_product').append('<option value=' + newopt + '>' + newopt + '</option>');
                $("#div").load(" #div > *");
                $("#newrelatednames").val('');
            }
        });


        $('#basicExampleModal').modal('hide');
    });
            
    });
});
</script>


<script>
$('#newrelatednames').keyup(function(e) {
		$('.purchase_estimate_date-asterisknewrelatednames').hide();
	});
		$('#newnotesrelated').keyup(function(e) {
		$('.purchase_estimate_date-asterisknewnotesrelated').hide();
	});
</script>  
<script>
    function load_unseen_notification() {
        $.ajax({
            url: "{{ url('Ganesh-Admin/ajax_fetch_notification_data') }}",
            method: "get",
            dataType: "json",
            success: function(data) {
                data.forEach(function(element) {
                    if (element.push_notification_count > 0) {
                        const showNotification = () => {
                            // create a new notification
                            $('#audio')[0].play();
                           const notification = new Notification(element.subject, { body: element.body, icon: '{{ s3_public_url("admincss/img/logo.png") }}', vibrate: true });

                            notification.onclick = () => window.open(element.url);
                        }

                        // check notification permission
                        if (Notification.permission === 'granted') {
                            showNotification();
                        } else if (Notification.permission !== 'denied') {
                            Notification.requestPermission(function(permission) {
                                if (permission === "granted") {
                                    showNotification();
                                }
                            });
                        }
                    }
                    if (element.totalunseen_notification > 0) {
                        $('#total_count').text(element.totalunseen_notification);
                        $('#total_count').show();
                    } else {
                        $('#total_count').fadeOut();
                    }

                    if (element.unseen_msg_notification > 0) {
                        $('#msgcount').text(element.unseen_msg_notification);
                        $('#msgcount').show();
                    } else {
                        $('#msgcount').fadeOut();
                    }
                });
            }
        });
    }




    $(document).ready(function() {
        $('#CloseNoteModal').on('click', function() {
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
        setInterval(function() {
            load_unseen_notification();
        }, 10000);



        $('.modalsubjects').click(function() {

            $.ajax({
                url: "{{ route('minus-notes') }}",
                type: 'get',
                dataType: "html",
                success: function(response) {

                    //                    console.log(response);
                    // Add response in Modal body
                    $('#minus-notes-model-body').html(response);

                    // Display Modal
                    $('#basicExampleModal4').modal('show');
                }
            });
        });

        $('.modalConveration').click(function() {

            $.ajax({
                url: "{{ route('minus-converation') }}",
                type: 'get',
                dataType: "html",
                success: function(response) {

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
   function myfun(id, type) {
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
            success: function(data) {
                $('#searchList').hide();
                $("#newmyModal").show();
                if (data.fname === null) {
                    data.fname = '';
                }
                if (data.mname === null) {
                    data.mname = '';
                }
                if (data.lname === null) {
                    data.lname = '';
                }
                var modal_pull_right = data.type;
                var modal_pull_left = data.unique_id;
                var modal_center = '';

                if (data.type == 'Insurance Company' || data.type == 'Insurance Company Broker' || data.type == 'Insurance Company Wholesaler') {
                    $('.memberrr').text('DMI Ins Co. ID');
                    document.getElementById("modal_entityids").value = data.fname;
                    document.getElementById("modal_names").value = data.unique_id;
                    if (data.adminstatus == 'database') {
                        $('#personalstatus').val('Database');
                        $('#personalstatus').css('background-color', 'white'); // Set background color to white
                        $('#personalstatus').css('color', 'black'); // Set text color to black for better readability
                    } else if (data.adminstatus == 'To Apply') {
                        $('#personalstatus').val('To Apply');
                        $('#personalstatus').css('background-color', 'aqua'); // Set background color to aqua
                        $('#personalstatus').css('color', 'white'); // Set text color to white for better readability
                    } else if (data.adminstatus == 'Application under process') {
                        $('#personalstatus').val('Application under process');
                        $('#personalstatus').css('background-color', 'orange'); // Set background color to orange
                        $('#personalstatus').css('color', 'white'); // Set text color to white for better readability
                    } else if (data.adminstatus == 'Submitted') {
                        $('#personalstatus').val('Submitted');
                        $('#personalstatus').css('background-color', '#ffff00'); // Set background color to light yellow
                        $('#personalstatus').css('color', 'black'); // Set text color to black
                    } else if (data.adminstatus == 'Waiting for Reply') {
                        $('#personalstatus').val('Waiting for Reply');
                        $('#personalstatus').css('background-color', '#ffc600'); // Set background color to light orange
                        $('#personalstatus').css('color', 'black'); // Set text color to black
                    } else if (data.adminstatus == 'Hold By DMI') {
                        $('#personalstatus').val('Hold By DMI');
                        $('#personalstatus').css('background-color', '#fef99b'); // Set background color to #fef99b
                        $('#personalstatus').css('color', 'black'); // Set text color to black
                    } else if (data.adminstatus == 'Hold by Ins Co') {
                        $('#personalstatus').val('Hold by Ins Co');
                        $('#personalstatus').css('background-color', '#c6ff00'); // Set background color to yellow
                        $('#personalstatus').css('color', 'black'); // Set text color to black
                    } else if (data.adminstatus == 'Accepted') {
                        $('#personalstatus').val('Accepted');
                        $('#personalstatus').css('background-color', 'green'); // Set background color to green
                        $('#personalstatus').css('color', 'white'); // Set text color to white for better readability
                    } else if (data.adminstatus == 'Only Through Wholesaler') {
                        $('#personalstatus').val('Only Through Wholesaler');
                        $('#personalstatus').css('background-color', '#e6b6ff'); // Set background color to light blue
                        $('#personalstatus').css('color', 'black'); // Set text color to black
                    } else if (data.adminstatus == 'Otw_Appointed') {
                        $('#personalstatus').val('OTW Appointed');
                        $('#personalstatus').css('background-color', '#63dada'); // Set background color to light blue
                        $('#personalstatus').css('color', 'black'); // Set text color to black
                    } else {
                        $('#personalstatus').val('Inactive');
                        $('#personalstatus').css('background-color', 'red'); // Default background color to red
                        $('#personalstatus').css('color', 'white'); // Text color for readability
                    }
                    
                } else if (data.type == 'Commercial' || data.type == 'Residential') {
                    document.getElementById("modal_entityids").value = data.unique_id;
                    var nametype = data.nametype.charAt(0).toUpperCase() + data.nametype.slice(1);
                    document.getElementById("modal_names").value = nametype + " " + data.fname + " " + data.mname + " " + data.lname;
                } else if (data.usertype == 'Agency' || data.usertype == 'Agent') {
                    $('.memberrr').text('Agent / Agency ID ');
                    document.getElementById("modal_entityids").value = data.unique_id;
                    document.getElementById("modal_names").value = data.company_name;
                } else {
                    document.getElementById("modal_entityids").value = data.unique_id;
                    document.getElementById("modal_names").value = data.fname + " " + data.mname + " " + data.lname;
                }
                document.getElementById("modal_telephones").value = data.telephone1;
                document.getElementById("modal_teltype").value = data.telephone1type;
                document.getElementById("modal_exts").value = data.telephone1ext;
               
                //document.getElementById("modal_itype").value = data.itype;
               
                document.getElementById("modal_emails").value = data.email;

                if (data.type == 'Insurance Company' || data.type == 'Insurance Company Broker' || data.type == 'Insurance Company Wholesaler') {
                    modal_center = data.fname + " " + data.lname;
                    $('.memberrr').text('DMI Ins Co. ID');
                    $("#companyname1").hide();
                    
                    if (data.adminstatus == 'database') {
                        $('#personalstatus').val('database');
                        $('#personalstatus').css('background-color', 'white'); // Set background color to white
                        $('#personalstatus').css('color', 'black'); // Set text color to black for better readability
                    } else if (data.adminstatus == 'To Apply') {
                        $('#personalstatus').val('To Apply');
                        $('#personalstatus').css('background-color', 'aqua'); // Set background color to aqua
                        $('#personalstatus').css('color', 'white'); // Set text color to white for better readability
                    } else if (data.adminstatus == 'Application under process') {
                        $('#personalstatus').val('Application under process');
                        $('#personalstatus').css('background-color', 'orange'); // Set background color to orange
                        $('#personalstatus').css('color', 'white'); // Set text color to white for better readability
                    } else if (data.adminstatus == 'Submitted') {
                        $('#personalstatus').val('Submitted');
                        $('#personalstatus').css('background-color', '#ffff00'); // Set background color to light yellow
                        $('#personalstatus').css('color', 'black'); // Set text color to black
                    } else if (data.adminstatus == 'Waiting for Reply') {
                        $('#personalstatus').val('Waiting for Reply');
                        $('#personalstatus').css('background-color', '#ffc600'); // Set background color to light orange
                        $('#personalstatus').css('color', 'black'); // Set text color to black
                    } else if (data.adminstatus == 'Hold By DMI') {
                        $('#personalstatus').val('Hold By DMI');
                        $('#personalstatus').css('background-color', '#fef99b'); // Set background color to #fef99b
                        $('#personalstatus').css('color', 'black'); // Set text color to black
                    } else if (data.adminstatus == 'Hold by Ins Co') {
                        $('#personalstatus').val('Hold by Ins Co');
                        $('#personalstatus').css('background-color', '#c6ff00'); // Set background color to yellow
                        $('#personalstatus').css('color', 'black'); // Set text color to black
                    } else if (data.adminstatus == 'Accepted') {
                        $('#personalstatus').val('Accepted');
                        $('#personalstatus').css('background-color', 'green'); // Set background color to green
                        $('#personalstatus').css('color', 'white'); // Set text color to white for better readability
                    } else if (data.adminstatus == 'Only Through Wholesaler') {
                        $('#personalstatus').val('Only Through Wholesaler');
                        $('#personalstatus').css('background-color', '#e6b6ff'); // Set background color to light blue
                        $('#personalstatus').css('color', 'black'); // Set text color to black
                    } else if (data.adminstatus == 'Otw_Appointed') {
                        $('#personalstatus').val('OTW Appointed');
                        $('#personalstatus').css('background-color', '#63dada'); // Set background color to light blue
                        $('#personalstatus').css('color', 'black'); // Set text color to black
                    } else {
                        $('#personalstatus').val('Inactive');
                        $('#personalstatus').css('background-color', 'red'); // Default background color to red
                        $('#personalstatus').css('color', 'black'); // Text color for readability
                    }

                }
                if (data.type == 'Commercial' || data.type == 'Residential') {
                    modal_pull_right = "Quote";
                    var nametype = data.nametype.charAt(0).toUpperCase() + data.nametype.slice(1);
                    modal_center = nametype + " " + data.fname + " " + data.mname + " " + data.lname;
                    $('#modal_center').attr('style', 'margin:0px');
                    $('.personalstatus').hide();
                    $("#companyname1").hide();
                    if (data.status == 1) {
                        $('#personalstatus').val('Active');
                        $('#personalstatus').css('background-color', '#00ff2a'); // Set background color to green
                        $('#personalstatus').css('color', 'black'); // Set text color to white for better readability
                    } else {
                        $('#personalstatus').val('Inactive');
                        $('#personalstatus').css('background-color', 'red'); // Set background color to red
                        $('#personalstatus').css('color', 'black'); // Set text color to white for better readability
                    }
                }
                if (data.usertype == 'Agency') {

                    modal_center = data.company_name;
                    modal_pull_right = data.usertype;
                    $('.memberrr').text('Agent / Agency ID ');
                    document.getElementById("modal_telephones").value = data.basic_telephone1;
                    document.getElementById("modal_teltype").value = data.basic_telephone_type1;
                    document.getElementById("modal_exts").value = data.basic_ext1;
                    document.getElementById("modal_telephonesNo2").value = data.basic_telephone2;
                    document.getElementById("modal_teltype2").value = data.basic_telephone_type2;
                    document.getElementById("modal_extss").value = data.basic_ext2;
                    document.getElementById("modal_emails").value = data.basic_email;
                    $("#companyname1").hide();
                    if (data.status == 1) {
                        $('#personalstatus').val('Active');
                        $('#personalstatus').css('background-color', '#00ff2a'); // Set background color to green
                        $('#personalstatus').css('color', 'black'); // Set text color to white for better readability
                    } else {
                        $('#personalstatus').val('Inactive');
                        $('#personalstatus').css('background-color', 'red'); // Set background color to red
                        $('#personalstatus').css('color', 'black'); // Set text color to white for better readability
                    }
                    $('.personalstatus').show();
                }

                if (data.usertype == 'Agent') {
                    modal_center = data.fname + " " + data.lname;
                    modal_pull_right = data.usertype
                    document.getElementById("modal_telephones").value = data.basic_telephone1;
                    document.getElementById("modal_teltype").value = data.basic_telephone_type1;
                    document.getElementById("modal_exts").value = data.basic_ext1;
                    document.getElementById("modal_telephonesNo2").value = data.basic_telephone2;
                    document.getElementById("modal_teltype2").value = data.basic_telephone_type2;
                    document.getElementById("modal_extss").value = data.basic_ext2;
                    document.getElementById("modal_emails").value = data.basic_email;
                    $("#companyname1").hide();
                    if (data.status == 1) {
                        $('#personalstatus').val('Active');
                        $('#personalstatus').css('background-color', '#00ff2a'); // Set background color to green
                        $('#personalstatus').css('color', 'black'); // Set text color to white for better readability
                    } else {
                        $('#personalstatus').val('Inactive');
                        $('#personalstatus').css('background-color', 'red'); // Set background color to red
                        $('#personalstatus').css('color', 'black'); // Set text color to white for better readability
                    }
                    $('.personalstatus').show();
                    
                }
                if (data.type == 'Employee') {
                    modal_center = data.fname + " " + data.mname + " " + data.lname;
                    document.getElementById("modal_telephones").value = data.telephone1;
                    document.getElementById("modal_teltype").value = data.telephone1type;
                    document.getElementById("modal_exts").value = data.telephone1ext;
                    document.getElementById("modal_telephonesNo2").value = data.telephone2;
                    document.getElementById("modal_teltype2").value = data.telephone2type;
                    document.getElementById("modal_extss").value = data.telephone2ext;
                    document.getElementById("modal_emails").value = data.email;
                    $("#companyname1").hide();
                    if (data.adminstatus == 1) {
                        $('#personalstatus').val('Active');
                        $('#personalstatus').css('background-color', '#00ff2a'); // Set background color to green
                        $('#personalstatus').css('color', 'black'); // Set text color to white for better readability
                    } else {
                        $('#personalstatus').val('Inactive');
                        $('#personalstatus').css('background-color', 'red'); // Set background color to red
                        $('#personalstatus').css('color', 'black'); // Set text color to white for better readability
                    }

                    $('.personalstatus').show();
                }

                if (data.type == 'Vendor') {
                    modal_center = data.name + " " + data.mname + " " + data.lname;
                    document.getElementById("modal_telephones").value = data.telephone1;
                    document.getElementById("modal_teltype").value = data.telephone1type;
                    document.getElementById("modal_exts").value = data.telephone1ext;
                    document.getElementById("modal_telephonesNo2").value = data.telephone2;
                    document.getElementById("modal_teltype2").value = data.telephone2type;
                    document.getElementById("modal_extss").value = data.telephone2ext;
                    document.getElementById("modal_emails").value = data.email;
                    $("#companyname1").hide();
                   
                    $('.personalstatus').show();
                }

                if (data.type == 'Customer') {    
                   
                    if (data.businesstype === 'Business') {
                        $("#companyname1").show();
                        
                    }else{

                          $("#companyname1").hide();
                    }
                    modal_pull_right = "Member";
                    document.getElementById("company_name_field").value = data.company_name;
                    modal_center = data.fname + " " + data.lname;
                    $('.memberrr').text('DMI Member ID');
                    $('.personalstatus').show();
                    if (data.adminstatus == 1) {
                        $('#personalstatus').val('Active');
                        $('#personalstatus').css('background-color', '#00ff2a'); // Set background color to green
                        $('#personalstatus').css('color', 'black'); // Set text color to white for better readability
                    } else {
                        $('#personalstatus').val('Inactive');
                        $('#personalstatus').css('background-color', 'red'); // Set background color to red
                        $('#personalstatus').css('color', 'black'); // Set text color to white for better readability
                    }
                    
                }
                if (data.type == 'Employee' || data.type == 'User') {
                    var url = '{{route("employee.edit",":id")}}';
                    url = url.replace(':id', data.id);
                    $(".modalEdit").attr("href", url);
                    $('#myTab a[href="#home"]').tab('show');
                    $('.personalstatus').show();
                    $("#companyname1").hide();
                    if (data.adminstatus == 1) {
                        $('#personalstatus').val('Active');
                        $('#personalstatus').css('background-color', '#00ff2a'); // Set background color to green
                        $('#personalstatus').css('color', 'black'); // Set text color to white for better readability
                    } else {
                        $('#personalstatus').val('Inactive');
                        $('#personalstatus').css('background-color', 'red'); // Set background color to red
                        $('#personalstatus').css('color', 'black'); // Set text color to white for better readability
                    }
                }

                /* if (data.type == 'Vendor') {
                    var url = '{{route("vendor.edit",":id")}}';
                    url = url.replace(':id', data.id);
                    $(".modalEdit").attr("href", url);
                    $('#myTab a[href="#home"]').tab('show');
                    $('.personalstatus').show();
                    $("#companyname1").hide();
                } */

                if (data.type == 'Customer') {
                    var url = '{{route("customer.edit",":id")}}';
                    url = url.replace(':id', data.id);
                    $(".modalEdit").attr("href", url);
                }
                if (data.usertype == 'Agent' || data.usertype == 'Agency') {
                    var url = '{{route("agent.edit",":id")}}';
                    url = url.replace(':id', data.id);
                    $(".modalEdit").attr("href", url);
                }
                if (data.type == 'Insurance Company' || data.type == 'Insurance Company Broker' || data.type == 'Insurance Company Wholesaler') {
                    var url = '{{route("insurance.edit",":id")}}';
                    url = url.replace(':id', data.id);
                    $(".modalEdit").attr("href", url);
                    $('.personalstatus').show();
                  
                    if (data.adminstatus == 'database') {
                        $('#personalstatus').val('database');
                        $('#personalstatus').css('background-color', 'white'); // Set background color to white
                        $('#personalstatus').css('color', 'black'); // Set text color to black for better readability
                    } else if (data.adminstatus == 'To Apply') {
                        $('#personalstatus').val('To Apply');
                        $('#personalstatus').css('background-color', 'aqua'); // Set background color to aqua
                        $('#personalstatus').css('color', 'white'); // Set text color to white for better readability
                    } else if (data.adminstatus == 'Application under process') {
                        $('#personalstatus').val('Application under process');
                        $('#personalstatus').css('background-color', 'orange'); // Set background color to orange
                        $('#personalstatus').css('color', 'white'); // Set text color to white for better readability
                    } else if (data.adminstatus == 'Submitted') {
                        $('#personalstatus').val('Submitted');
                        $('#personalstatus').css('background-color', 'lightyellow'); // Set background color to light yellow
                        $('#personalstatus').css('color', 'black'); // Set text color to black
                    } else if (data.adminstatus == 'Waiting for Reply') {
                        $('#personalstatus').val('Waiting for Reply');
                        $('#personalstatus').css('background-color', '#ffc600'); // Set background color to light orange
                        $('#personalstatus').css('color', 'black'); // Set text color to black
                    } else if (data.adminstatus == 'Hold By DMI') {
                        $('#personalstatus').val('Hold By DMI');
                        $('#personalstatus').css('background-color', '#fef99b'); // Set background color to #fef99b
                        $('#personalstatus').css('color', 'black'); // Set text color to black
                    } else if (data.adminstatus == 'Hold by Ins Co') {
                        $('#personalstatus').val('Hold by Ins Co');
                        $('#personalstatus').css('background-color', '#c6ff00'); // Set background color to yellow
                        $('#personalstatus').css('color', 'black'); // Set text color to black
                    } else if (data.adminstatus == 'Accepted') {
                        $('#personalstatus').val('Appointed');
                        $('#personalstatus').css('background-color', '#00ff2a'); // Set background color to green
                        $('#personalstatus').css('color', 'black'); // Set text color to white for better readability
                    } else if (data.adminstatus == 'Only Through Wholesaler') {
                        $('#personalstatus').val('Only Through Wholesaler');
                        $('#personalstatus').css('background-color', '#e6b6ff'); // Set background color to light blue
                        $('#personalstatus').css('color', 'black'); // Set text color to black
                    } else if (data.adminstatus == 'Otw_Appointed') {
                        $('#personalstatus').val('OTW Appointed');
                        $('#personalstatus').css('background-color', '#63dada'); // Set background color to light blue
                        $('#personalstatus').css('color', 'black'); // Set text color to black
                    } else {
                        $('#personalstatus').val('Inactive');
                        $('#personalstatus').css('background-color', 'red'); // Default background color to red
                        $('#personalstatus').css('color', 'black'); // Text color for readability
                    }
                }
                if (data.type == 'Commercial' || data.type == 'Residential') {
                    var url = '{{route("quote.edit",":id")}}';
                    url = url.replace(':id', data.id);
                    $(".modalEdit").attr("href", url);
                    $('.personalstatus').hide();
                }
                if (data.type == 'Bank') {
                    var url = '{{route("bank.edit",":id")}}';
                    url = url.replace(':id', data.id);
                    $(".modalEdit").attr("href", url);
                    modal_pull_right = "Bank";
                    modal_pull_left = data.routingnumber;
                    modal_center = data.bankname;
                    $('#newmyModal .modal-body').html(data.bankhtml);
                    $('.personalstatus').hide();
                }

                if (data.type == 'Vendor') {
                    var url = '{{route("vendor.edit",":id")}}';
                    url = url.replace(':id', data.id);
                    $(".modalEdit").attr("href", url);
                    modal_pull_right = "Vendor";
                    modal_pull_left = data.telephone1;
                    modal_center = data.business_name;
                    $('#newmyModal .modal-body').html(data.bankhtml);
                    $('.personalstatus').hide();
                }

                if (data.type == 'other') {
                    var url = '{{route("residentialLendor.edit",":id")}}';
                    url = url.replace(':id', data.id);
                    $(".modalEdit").attr("href", url);
                    modal_pull_right = "other";
                    modal_pull_left = data.business_no;
                    modal_center = data.name;
                    $('#newmyModal .modal-body').html(data.bankhtml);
                    $('.personalstatus').hide();
                }

                $('#searchList').empty();
                $('#searchName').val('');
                console.log(modal_pull_left);
                console.log(modal_center);
                console.log(modal_pull_right);
                $("#modal_pull_right").text(modal_pull_right);
                $("#modal_pull_left").text(modal_pull_left);
                $("#modal_center").text(modal_center);

            }
        });
    }
    
    $('#reset').click(function(e) {

        $('#searchName').val('');
        $('#searchList').empty();
    });
</script>

<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
        }
    });
$(document).ready(function () {

    $(function() {

        $('#notesrelated').click(function() { //alert();
            var newopt2 = $('#newnotesrelated').val();

            if (newopt2 == '') {
                alert('Please enter somethings!');
                return;
            }
            var i = 0;
            //check if the option value is already in the select box
            $('#notesrelatedname option').each(function(index) {
                if ($(this).val() == newopt2) {
                    i = i + 1;
                    alert('Duplicate option, Please enter new!');
                }
            });
            if (i == 0) {
                $.ajax({
                    type: "post",
                    url: "{{route('notesrelateds')}}",
                    dataType: "json",
                    data: $('#ajax2').serialize(),
                    success: function(data) {
                        alert('Successfully Added');
                        $('#notesrelatedname').append(`<option value="${newopt2}">
                                        ${newopt2}
                                    </option>`);
                        $('#vendor_product').append('<option value=' + newopt2 + '>' + newopt2 + '</option>');
                        $("#div").load(" #div > *");
                        $("#newnotesrelated").val('');
                        //location.reload();
                    },
                    error: function(data) {
                        alert("Already Exists!")
                    }
                });
            }
            $('#basicExampleModalNotes').modal('hide');
        });


    });
});
</script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.js"></script>

<script>
$(document).ready(function () {

    $(document).on('click', '.deleterelated', function() {
        var id = $(this).attr('id');
        var name = $(this).attr('data-name');
        if (confirm("Are you sure you want to Delete this data?")) {
            $.ajax({
                url: "{{route('removerelated')}}",
                mehtod: "get",
                data: {
                    id: id
                },
                success: function() {
                      
                    $('#basicExampleModal3').modal('hide');
                    $("#conrelatedname option[value='" + name + "']").remove();
                    $("#conrelatednames option[value='" + name + "']").remove();
                }
            })
        } else {
            return false;
        }
    });

    $(document).on('click', '.deletenotes', function() {
        var id = $(this).attr('id'); //alert();
        var name = $(this).attr('data-name');
        if (confirm("Are you sure you want to Delete this data?")) {
            $.ajax({
                url: "{{route('removenotes')}}",
                mehtod: "get",
                data: {
                    id: id
                },
                success: function(data) {
                    $('#basicExampleModal4').modal('hide');
                    $("#notesrelatedname option[value='" + name + "']").remove();
                }
            })
        } else {
            return false;
        }
    });

});
       
    $(document).ready(function() {
        $('#notetype_user').on('change', function() {
            //otherid,insurancecompanyid,employeeuserid,vendorid
            //Client,EE-User,Vendor,Other
            var thisss = $('#notetype_user').val();
            if (thisss == 'Insurance Company') {
                $('#noteinsurancecompanyid').show();
                $('#noteemployeeuserid').hide();
                $('#noteagentbrokerid').hide();
                $('#notecustomerid').hide();
            } else if (thisss == 'EE-User') {
                $('#noteinsurancecompanyid').hide();
                $('#noteemployeeuserid').show();
                $('#noteagentbrokerid').hide();
                $('#notecustomerid').hide();
            } else if (thisss == 'Agent/Agency') {
                $('#noteinsurancecompanyid').hide();
                $('#noteemployeeuserid').hide();
                $('#noteagentbrokerid').show();
                $('#notecustomerid').hide();
            } else if (thisss == 'Member') {
                $('#noteinsurancecompanyid').hide();
                $('#noteemployeeuserid').hide();
                $('#noteagentbrokerid').hide();
                $('#notecustomerid').show();
            }
        });

        $('#type_user').on('change', function() {
            //otherid,insurancecompanyid,employeeuserid,vendorid
            //Client,EE-User,Vendor,Other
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
    });
</script>
<script>
    $('.select').change(function(e) {
    $('.purchase_estimate_date-asteriskselect').hide();
});
$('.related').change(function(e) {
    $('.purchase_estimate_date-asteriskrelated').hide();
});
$('.euser').change(function(e) {
    $('.purchase_estimate_date-asteriskeuser').hide();
});
$('.insurance').change(function(e) {
    $('.purchase_estimate_date-asteriskinsurance').hide();
});
$('.customer').change(function(e) {
    $('.purchase_estimate_date-asteriskcustomer').hide();
});
$('.agent').change(function(e) {
    $('.purchase_estimate_date-asteriskagent').hide();
});
$('.not').change(function(e) {
    $('.purchase_estimate_date-asterisknot').hide();
});
$('.select1').change(function(e) {
    $('.purchase_estimate_date-asteriskselect1').hide();
});
$('.select2').change(function(e) {
    $('.purchase_estimate_date-asteriskselect2').hide();
});
$('.select3').change(function(e) {
    $('.purchase_estimate_date-asteriskselect3').hide();
});
$('.select4').change(function(e) {
    $('.purchase_estimate_date-asteriskselect4').hide();
});
$('.select5').change(function(e) {
    $('.purchase_estimate_date-asteriskselect5').hide();
});
$('.select6').change(function(e) {
    $('.purchase_estimate_date-asteriskselect6').hide();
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
<script>
    $(document).ready(function() {
        $('.select2').select2({
            placeholder: "Select a customer",
            allowClear: true // Allows the user to clear their selection
        });
    });

    /* /* $('.customerid').on('change', function () {
         var cid = $(".customerid").val();
         var type = $("#type_user").val();
            $.ajax({
               type: "POST",
               data: {
                  _token: '{{ csrf_token() }}', // Ensure CSRF token is included
                  id: cid,
                  type: type,
               },
               url: "{{route('getwithwhom')}}",
               dataType: "json",
               success: function (data) {

                  $('#addwithwhom').find("option:not([value=''],[value='Other'])").remove();
                  if (type === "Insurance Company") {
                data.withwhoms.forEach(function (item) {
                    var name = item.ins_name || ""; // Use only nametype for Insurance Company

                    if (name) {
                        $('#addwithwhom').append(
                            `<option value="${name}">${name}</option>`
                        );
                    }
                });
            } else {

                  data.withwhoms.forEach(function (item) {
                  var fullName = (item.nametype || "") + " " + (item.first_name || "") + " " + (item.middle_name || "") + " " + (item.last_name || "");
                  fullName = fullName.trim();

                  if (fullName) {
                     $('#addwithwhom').append(
                           `<option value="${fullName}">${fullName}</option>`
                     );
                  }
               });
               }
            }
            });
      });

      $('#addwithwhom').change(function() {
    if ($(this).val() === 'Other') {
        $('#othername').show();
    } else {
        $('#othername').hide();
    } 
}); */

$(".dropdown").click(function () {
 
         $('#searchName').val('');
         $('#searchList').hide();
 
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
<style>
   #myModalcustomershseet .modal-dialog .modal-content {
    width: 100% !important;
    max-width: 900px;
    margin: auto;
}

.table{
    display: table !important;
}


    .table-responsive {
        overflow-x: auto !important;
    }
    </style>
