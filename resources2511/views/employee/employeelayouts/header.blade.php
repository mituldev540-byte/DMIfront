@php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
@endphp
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

@media (min-width: 768px) {
    .modal-dialog {
        width: 654px;
        margin: 30px auto;
    }
}

.badge {
       background: #ff0000;
        color: #fff;
        font-weight: bold;
        border-radius: 5px;
        padding: 2px 5px 3px;
        font-size: 12px;
       left: 56px;
        position: absolute;
        top: 0px;
        z-index: 1;
}

@media screen and (min-width: 1500px) {
    .badge {
        background: #ff0000;
        color: #fff;
        font-weight: bold;
        border-radius: 5px;
        padding: 2px 5px 3px;
        font-size: 12px;
       left: 56px;
        position: absolute;
        top: 0px;
        z-index: 1;
    }
}

    .nav-tabs > li > a:hover {
    border-color: #075387;
    color: #075387;
    background-color: #0cd1f1 !important;
}
    a.paginate_button.current {
    z-index: 3;
    color: #fff;
    cursor: default;
    background-color: #337ab7;
    border-color: #337ab7;
}
    #basicExampleModal3 table#empexample tbody tr > td .btn-danger, #basicExampleModal4 table#example2 tbody tr > td .btn-danger {
    margin: 0;
    color: red !important;
    background: transparent !important;
    font-weight: 400;
    display: inline-block;
    /* width: auto !important; */
    border-radius: 3px !important;
    text-align: center !important;
    padding-top: 2px !important;
}
    a i.fa.fa-trash, button i.fa.fa-trash {
    color: #d00b0b !important;
    border: 1px solid #d00b0b !important;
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
    .dataTables_length > label > select {
    border: 2px solid #29abe2;
    height: 34px;
}
.dataTables_length, .dataTables_info {
    width: 25%;
    display: inline-block;
}
.dataTables_info {
    float: unset;
    margin-bottom: 20px;
    text-align: right;
}
.dataTables_paginate {
    width: 50%;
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
    background-color: #ff9933;
    border-color: #52b6ef !important;
    border-radius: 0 !important;
}
    .pll-0 {
        margin-left: -50px !important;
        margin-right:0 !important;
    }
    /* .dataTables_filter {
        width: auto;
        float: unset;
        display: inline-block;
        position: relative !important;
    } */
    .nav>li>a:focus,
    .nav>li>a:hover {
        background: none !important
    }

    .hovernone:hover {
        background: none !important
    }

    .carousel-inner>.item>a>img,
    .carousel-inner>.item>img,
    .img-responsive,
    .thumbnail a>img,
    .thumbnail>img {
        display: block;
        max-width: 100%;
        height: auto;
    }

    .panel .panel-heading .panel-title {
        color: #6c757d !important;
    }

    .panel .panel-body {
        padding: 5px !important;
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

    /* .panel {
        background-color: #e7e7e7 !important;
    } */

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

    #navbar-menu {
        display: flex;
        align-items: center;
    }
</style>
<style>
    section.content-header {
        background: #fafbfc!important;
        color: #6c757d!important;
    }
    section.content-header {
        margin-top: 0 !important;
    }
    section.content-header {
        margin-top: 0 !important;
    }
    section.content-header {
        display: inline-block;
        /* background: #dae8f9 !important; */
        border: 2px solid #075387 !important;
        border-left: none !important;
        border-right: none !important;
        text-align: center;
        /* margin-top: -10px !important; */
        color: #222!important;
        width: 100%;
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
            margin-top: 220px !important;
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
            margin-top: 140px !important;
        }
    }

    @media only screen and (min-width: 769px) and (max-width: 1024px) {
        .div_tog {
            display: none;
        }

        .div_custom_menu {
            width: 41.5% !important;
        }

        .md-card-header {
            width: 55% !important;
        }

        .box-title {
            width: 100% !important;
            font-size: 15px !important;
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

    .user-dropdown {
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

    /* #searchList {
        margin: 80px 0px 0px -150px;
        padding: 0px 0px;
        list-style-type: none;
        max-height: 200px;
        overflow: auto;
        position: absolute;
        width: 435px;
        top: 0;
        z-index: 9999999;
    } */

    .form-control {
        color: #000000;
        font-size: 14px;
        height: 34px;
        padding-left: 7px !important;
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
        min-width: 100%;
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
        margin-top: 0px;
    }

    .logo1 {
        width: 80%;
        padding: 0 !important;

    }

    #fat-menu {
        padding: 0px !important;
    }

    /* #fat-menu .user-dropdown:hover {
        background: #367fa9 !important;
        color: #f6f6f6 !important;

    } */

    .navbar-nav>li>a>span {
        font-size: 17px !important;
    }

    .navbar-nav>li>a>i {
        font-size: 15px !important;
    }

    #fat-menu .user-dropdown {
        /* padding-top: 5px !important;
        padding-bottom: 10px !important; */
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
            height: 81px;
            line-height: 45px;
        }

        #searchList li a span.clientalign {
            /* display: flex; */
            display: block;
            width: 166px;
            float: left;
            line-height: 15px;
            padding: 4px 0px;
            flex-direction: row;
            justify-content: flex-start;
            align-items: center;
            align-content: center;
            min-height: 80px;
            background: #038ee0;
            margin-left: 0;
            padding-left: 5px;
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
            padding: 0px 10px 0px 0px;
            display: block;
            color: #fff !important;
            /* min-height: 40px; */
        }

        .entityname p {
       /*  margin: 0; */
        padding: 0px 0 3px 218px;
        }

    .entityname p {
            margin: 13px; 
        }
    
        span#modal_center {
            margin: 0px;
        }

        .modal-header {
            border-bottom-color: #caa335 !important;
            background: #ffe97d !important;
            color: #000 !important;
            border-bottom: 2px solid #062492 !important;
        }

        .modal-title {
            text-align: center !important;
        }

        .navbar-nav {
            margin: 0px 0px !important;
        }

        .top_date i,
        .top_time i,
        .top_day i {
            color: #000 !important;
        }

        /*.main-header .navbar-custom-menu, .main-header .navbar-right{
        float: none !important;
    }*/
    .top_date_time {
        background: #fff !important;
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

    .navbar-nav>li>a {
        width: 100% !important;
    }

    #fat-menu .user-dropdown {
        /* padding-top: 10px !important; */
        padding-bottom: 10px !important;
        color: white !important;
        margin-top: 5px;
        background: #329bd7;
        /* margin-bottom: 5px; */
        padding-left: 10px !important;
        padding-right: 10px !important;
    }

    #wrapper #sidebar-nav,
    #wrapper .main {
        padding-top: 93px !important;
    }

    .main-content {
        padding: 0px !important;
    }

    /* .container-fluid {
        padding: 0px !important;
    } */

    .panel .panel-heading {
        background: #fafbfc !important;
        color: #6c757d !important;
        padding: 11px !important;

    }

    .nav-tabs {
        padding: 4px 12px 10px 12px;
        border: 1px solid #3598dc;
        background: #e0f1fd;
    }

    .nav-tabs>li>a:first-child {
        margin: 4px 2px 0 2px;
        background: #FFF;
    }

    .nav-tabs>li.active>a,
    .nav-tabs>li.active>a:hover,
    .nav-tabs>li.active>a:focus {
        background-color: #075387;
    }

    .tab-content {
        margin: 0px 0 0 0 !Important;
    }

    .tab-pane {
        background: #fff !important;
        padding: 10px 10px 10px 10px
    }

    .form-tab-title {
        width: 75% !important;
        margin-left: 12% !important;
        margin-bottom: 15px !important;
    }

    .form-control,
    .form-control-insu {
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

    .form-tab {
        margin-bottom: 5px !important;
    }

    .form-tab label {
        padding: 5px 0 !important;
    }

    h1,
    h2,
    h3,
    h4,
    h5,
    h6,
    .h1,
    .h2,
    .h3,
    .h4,
    .h5,
    .h6 {
        font-family: 'Source Sans Pro', sans-serif !important;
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

    .btn-success {
        border-radius: 0px ;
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

    .btn-danger {
        border-radius: 0px ;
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

    .panel .panel-heading .panel-title {
        text-align: center;
    }

    /* ==== */
    .time-box>a {
        display: block;
        width: 100% !important;
        margin: 0;
    }

    .crd-btn>a {
        color: #fff !important;
        border: 1px solid #fff;
        width: 40px;
        height: 40px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 5px;
        font-size: 18px;
        margin-top: 6px;
    }

    .crd:hover {
        background-color: transparent !important;
    }

    .col-md-6.col-sm-6.div_custom_menu {
        display: flex;
        align-items: center;
    }

    .bell-box {
        display: flex;
        float: none;
        width: max-content;
    }


    .bell-box>ul>li {
        display: block;
        float: none;
        height: auto;
        padding: 0 !important;
        margin: 0 !important;
    }

    .bell-box .bell-btn {
        padding: 0 !important;
        width: 90px !important;
        margin: 5px auto !important;
    }

    .faq-btn {
        padding: 0;
        width: auto;
        height: max-content;
    }

    #reset i {
        color: #fff !important;
    }

    #fat-menu .user-dropdown {
        background-color: transparent !important;
    }

    #reset {
        width: 100px !important;
        border-color: transparent !important;
        padding: 5px 10px !important;
        text-align: center;
        margin-left: 4px !important;
    }

    .main-header .navbar {
        transition: margin-left .3s ease-in-out;
        margin-bottom: 0;
        margin-left: 240px;
        border: none;
        min-height: 50px;
        border-radius: 0;
    }

    .layout-fullwidth .main-header .navbar {
        margin-left: 60px;
        transition: margin-left .3s ease-in-out;
    }

    .main-header .logo {
        /* -webkit-transition: width .3s ease-in-out;
        -o-transition: width .3s ease-in-out;
        transition: width .3s ease-in-out; */
        display: block;
        float: left;
        height: 50px;
        font-size: 20px;
        line-height: 50px;
        text-align: center;
        width: 240px;
        font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
        padding: 0 15px;
        font-weight: 300;
        overflow: hidden;
        background-color: #fff;
        color: #fff;
        border-bottom: 0 solid transparent;
        height: 93px;
        position: relative;
        z-index: 11;
    }

    #wrapper .sidebar {
        position: absolute !important;
    }

    #wrapper #sidebar-nav,
    #wrapper .main {
        padding-top: 0px !important;
    }

    .layout-fullwidth .logo {
        width: 60px;
    }

    .layout-fullwidth .logo img {
        max-width: unset !important;
    }

    .layout-fullwidth .main-content {
        margin-left: 60px;

    }

    .main-content {
        padding: 5px !important;
    }
    .panel {
        border-radius: 0px;
    }

    /* .panel .panel-body {
        padding: 0px !important;
    } */

    #wrapper .main {
        width: calc(100% - 240px) !important;
    }

    .layout-fullwidth #wrapper .main {
        width: 100% !important;
    }

    .navbar-btn button {
        padding: 5px;
        border: 1px solid #fff;
        border-radius: 5px;
    }

    .navbar-btn {
       
        margin-left: 35px !important;
    margin-right: 24px !important;
    padding-left:0 !important;
    padding-right:0 !important;
    }

    .modal-header {
        position: relative;
        padding-right: 10px !important;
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
        font-size: 20px;
        border: none;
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
    }

    #fat-menu.top_name.dropdown {
        width: fit-content;
    }

    .navbar-nav .open .dropdown-menu {
        top: 35px;
        left: 50%;
        transform: translateX(-50%);
    }

    .sidebar-menu {
        background-color: #ffffff !important;
    }

    .layout-fullwidth .sidebar-menu>li:hover>a>span {
        display: block !important;
        position: absolute;
        width: 180px;
        left: 52px;
        top: 0;
        margin-left: -3px;
        padding: 12px 5px 12px 20px;
        background-color: inherit;
    }

    .layout-fullwidth .sidebar-menu>li:hover>div {
        display: block;
        position: absolute;
        width: 280px;
        left: 30px;
        top: 30px;
        margin-left: 0px;
        padding: 12px 5px 12px 20px;
        background-color: inherit;
        z-index: 1;
    }

    .layout-fullwidth .sidebar-menu>li:hover>div>ul>li {
        text-align: left;
    }

    .layout-fullwidth .sidebar-menu>li {
        overflow: hidden;
        text-align: left;
    }

    .layout-fullwidth .sidebar-menu>li:hover {
        overflow: visible;
    }

    .layout-fullwidth #sidebar-nav:hover,
    .layout-fullwidth .slimScrollDiv:hover,
    .layout-fullwidth .sidebar-scroll.skin-blue:hover,
    .layout-fullwidth nav:hover,
    .layout-fullwidth .sidebar-menu:hover {
        overflow: visible !important;
    }

    #wrapper .sidebar {
        height: calc(100% - 93px);

    }

    .btn-box {
        display: flex;
    }

    .sidebar .nav {
        margin: 0 !important;
    }

    /* .searchboxmain .form-control {
        height: 30px !important;
    } */

    .up-btn {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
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


    .file-upload.btn.btn-primary {
        position: relative;
        width: 160px;
        text-align: left !important;
        padding: 5px 15px !important;
    }

    .file-upload.btn.btn-primary input {
        position: absolute;
        top: 0;
        left: 0;
        visibility: hidden;
        height: 100%;
        width: 100%;
    }

    .btn-box > ul {   display: flex;justify-content: center;align-items: center;list-style: none;padding: 0;margin: 0;column-gap: 15px; width: 100%;}
    .form-control, .form-control-insu{height: 34px;}
    label {font-weight: 700;}
    section.content-header { background: #fafbfc !important;color: #6c757d !important; position: relative; padding: 8px 15px 8px 15px;}
    section.content-header > h3 { margin: 0 !important;}
    .add-btns {position: absolute;right: 170px;top: 0;}
    .form-group {margin-bottom: 10px;}
    .table > tbody > tr > td, .table > tbody > tr > th, .table > tfoot > tr > td, .table > tfoot > tr > th, .table > thead > tr > td, .table > thead > tr > th {line-height: 1.42857143 !important;height: 15px !important;padding: 5px 8px 5px 8px !important;vertical-align: middle;}
    .d-flex {display: flex;}
    .d-flex > .error{margin-left: 5px;}
    .ws-n{white-space: nowrap;}
    .px-0{padding-left: 0; padding-right: 0;}
    textarea.form-control {height: auto !important;}
    .dt-button img {width: 25px !important;}
    /* section.content-header { background: #fafbfc !important;color: #6c757d !important; position: relative; padding: 8px 15px 8px 15px;  border: none !important;} */
    /* section.content-header > h3 { margin: 0 !important;} */
    a i.fa.fa-trash:hover, button i.fa.fa-trash:hover {
    background: #d00b0b !important;
    color: #fff !important;
}
    td .btn-view-edit,td .view-btn,td .btn-delete {background: none !important;display: inline-block;}
    td .btn-view-edit > i{border: 1px solid #367fa9;color: #3db0e1;height: 27px;width: 27px;line-height: 1.4;transition: all 0.2s;  border-radius: 3px;text-align: center;margin: 0;background:none;}
    td .view-btn > i{border: 1px solid #48b11b;color: #48b11b;height: 27px;width: 27px;line-height: 1.4;transition: all 0.2s;  border-radius: 3px;text-align: center;margin: 0; background:none;}
    td .btn-delete > i{border: 1px solid #da0206;color: #da0206;height: 27px;width: 27px;line-height: 1.4;transition: all 0.2s;  border-radius: 3px;text-align: center;margin: 0; background:none;}

    #basicExampleModal3 table#empexample tr > th:last-child , #basicExampleModal4 table#example2 tr > th:last-child{max-width: 100px;}
    #basicExampleModal3 table#empexample tbody tr > td:first-child input[type="text"], #basicExampleModal4 table#example2 tbody tr > td:first-child input[type="text"]{border: 2px solid #29abe2;border-top-color: rgb(41, 171, 226);border-right-color: rgb(41, 171, 226);border-bottom-color: rgb(41, 171, 226);border-left-color: rgb(41, 171, 226);color: #000;  -moz-box-shadow: 0px 1px 2px 0 rgba(0, 0, 0, 0.1);-webkit-box-shadow: 0px 1px 2px 0 rgb(0 0 0 / 10%);box-shadow: 0px 1px 2px 0 rgb(0 0 0 / 10%);border-color: #29abe2;background-color: #FFF;font-size: 16px;height: 34px;padding: 0px 12px;border-radius: 0;}
    #basicExampleModal3 table#empexample tbody tr > td:first-child input[type="submit"],#basicExampleModal4 table#example2 tbody tr > td:first-child input[type="submit"] {padding: 0px !important;width: 78px !important;height: 26px !important;border-radius: 7px !important;margin: 0;border: 0.6px solid #0F2A70;background: #1885f2;font-size: 16px;font-weight: bold;color: #fff;margin-bottom: 20px;text-align: center;margin-bottom: 0; display: inline-flex;}
    /* #basicExampleModal3 table#empexample tbody tr > td .btn-danger,#basicExampleModal4 table#example2 tbody tr > td .btn-danger {margin: 0;color: red !important;background: transparent !important;font-weight: 400;display: inline-block;width: auto !important;border-radius: 0px !important;} */
    #basicExampleModal3 table#empexample tbody tr > td .removeButton,#basicExampleModal4 table#example2 tbody tr > td .removeButton {display: inline-flex;justify-content: center;align-items: center;}
    #basicExampleModal3 div.dataTables_wrapper div.dataTables_filter input,#basicExampleModal4 div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
    #basicExampleModal3 div.dataTables_wrapper div.dataTables_filter label,#basicExampleModal4 div.dataTables_wrapper div.dataTables_filter label {display: flex;align-items: center;margin-top: 10px;}
    /* #myModalcustomershseet .form-horizontal .form-group {margin-left: -15px !important;margin-right: -15px !important;} */
    /* div.dataTables_wrapper div.dataTables_paginate {margin-top: 10px;} */
    #mytask1 div.dataTables_wrapper div.dataTables_filter label {display: flex;align-items: center;}
    #mytask1 div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
    #mytask1 .table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
    #mytask1 table.dataTable thead .sorting::after,
    #mytask1 table.dataTable thead .sorting_asc::after,
    #mytask1 table.dataTable thead .sorting_desc::after,
    #mytask1 table.dataTable thead .sorting_asc_disabled::after,
    #mytask1 table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}
    #mytask1 div.dataTables_wrapper div.dataTables_filter input:focus-visible {outline: none;}
    table .action-btn > .btn-view-edit {height: 30px !important;width: 30px !important;display: inline-flex;justify-content: center;align-items: center;}
    table .action-btn > .btn-view-edit > i{border: 1px solid #367fa9;height: 27px;width: 27px;line-height: 1.4;transition: all 0.2s;border-radius: 3px;text-align: center;margin: 0;}
    #myModalnotes .form-group label {padding-right: 0;}

    /* #searchList {margin: 0;padding: 0px 0px;list-style-type: none;max-height: 200px;overflow: auto;position: absolute;width: 435px;top: 40px;z-index: 9999999; right: 0;} */
    #searchList {
	margin: 40px 0px 0px -150px;
	padding: 0px 0px;
	list-style-type: none;
	max-height: 200px;
	overflow: auto;
	position: absolute;
	width: 460px;
	top: 0;
	z-index: 9999999;
	right: 0;
}
    @media (max-width:1526px) {
        .nav.navbar-nav.navbar-right.time-box {
            width: 190px !important;
        }
    }

    @media (max-width:1399px) {
        #navbar-menu.top-navbar {}

        #navbar-menu.top-navbar .col-md-2 {
            width: 20.667%;
        }

        #navbar-menu.top-navbar .col-md-6 {
            width: 47%;
        }
    }

    @media (max-width:1199px) {
        #navbar-menu.top-navbar {
            flex-wrap: wrap;
            padding: 5px 0;
        }

        #navbar-menu.top-navbar .col-md-6 {
            width: 100% !important;
        }

        .navbar.navbar-default {
            height: auto !important;
            min-height: auto !important;
        }

        #wrapper #sidebar-nav {
            margin-top: -95px;
        }

        #navbar-menu.top-navbar .col-md-2 {
            width: 30%;
        }

        #navbar-menu.top-navbar .col-md-4 {
            width: 58%;
        }
    }

    @media (max-width: 1024px) {
        .offcanvas-active #wrapper .main {
            left: 0px;
        }

        #wrapper .sidebar {
            left: 0px;
        }


    }

    @media (max-width:991px) {
        .error {padding-left: 15px !important;margin-top: 5px;}
        #myModalcustomershseet .text-right ,#myModalnotes .text-right {text-align: left !important;padding-left: 15px;}
        #myModalcustomershseet .modal-dialog ,#myModalnotes .modal-dialog {max-width: 600px !important;width: 95% !important;margin-left: auto;margin-right: auto;}
        #myModalcustomershseet .pm-btn,#myModalnotes .pm-btn {justify-content: start !important;margin-top: 10px;}
        #myModalcustomershseet #date, #myModalnotes #date {max-width: 100% !important;}
        #myModalnotes .pm-btn{text-align: left !important;}
        #myModalcustomershseet .d-flex ,#myModalnotes .d-flex {display: unset;}
        #myModalcustomershseet .d-flex > .error,#myModalnotes .d-flex > .error {margin-left: 0;padding-left: 0 !important;}
        #myModalnotes .modal-body > .row {margin-left: 0;margin-right: 0;}
        #newmyModal .form-group > label {text-align: left !important;}
        
    }

    @media (max-width: 800px) {
        .navbar-right {
            display: block;
        }

        .navbar-btn {
            float: left;
        }
    }

    @media (max-width: 767px) {

        #wrapper .sidebar {
            left: -100%;
        }

        #wrapper .main {
            width: 100% !important;
        }

        .panel .panel-body {
            margin-top: 0 !important;
        }

        #wrapper .navbar {
            margin-left: 0;
        }

        .main-header {
            display: flex;
            flex-wrap: wrap;
        }

        .main-header .logo {
            width: 100%;
        }

        .layout-fullwidth #wrapper #sidebar-nav {
            margin-top: -90px;
            width: 240px !important;
            text-align: left;
            transition: all 0.5s ease-in-out;
        }

        .layout-fullwidth .main-content {
            margin-left: 0;
        }

        .main-header .navbar .container-fluid {
            display: flex;
        }

        .main-header .navbar .container-fluid .navbar-btn {
            height: fit-content;
            padding: 0;
            margin-top: 18px;
            margin-left: 5px;
        }

        .navbar-nav>li>a span:not(.badge),
        .navbar-nav>li>a .icon-submenu {
            display: block;
        }

        .main-header .navbar-right #fat-menu .dropdown-toggle.user-dropdown {
            display: flex;
            align-items: center;
        }

        #navbar-menu.top-navbar .col-sm-9>ul {
            display: flex;
            flex-wrap: wrap;
            row-gap: 5px;
        }

        #navbar-menu.top-navbar .col-sm-9>ul>li:last-child {
            width: 100%;
        }

        #navbar-menu.top-navbar .col-md-2 {
            width: 38%;
        }

        .navbar-nav .open .dropdown-menu .form-inline {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
        }

        .main-header .navbar .container-fluid .navbar-btn {
            margin-top: 33px;
        }

        .navbar-nav .open .dropdown-menu {
            top: 50px;
        }

        .layout-fullwidth .sidebar-menu>li:hover>div {
            display: none;
            position: unset;
            width: auto;
            left: 30px;
            top: 30px;
            margin-left: 0;
            padding: 0;
            background-color: inherit;
        }

        .collapse.in {
            display: block !important;
        }
        .table-responsive{border: none !important;}
        #mytask1 .table-responsive { overflow-x: hidden;}
        #mytask1 .table-responsive table{ overflow-x: auto;display: block;}
        .modal > .modal-dialog {width: 95% !important;margin: auto;}
    }

    @media (max-width:550px) {
        .col-xs-1, .col-xs-10, .col-xs-11, .col-xs-12, .col-xs-2, .col-xs-3, .col-xs-4, .col-xs-5, .col-xs-6, .col-xs-7, .col-xs-8, .col-xs-9{width: 100%;}
        
      
    }

    @media (max-width: 480px) {
        #navbar-menu.top-navbar .col-md-2 {
            width: 100%;
            padding: 0 15px !important;
        }

        #navbar-menu.top-navbar .col-md-4 {
            width: 100%;
        }

        #navbar-menu.top-navbar .col-md-6 {
            width: 100% !important;
            flex-wrap: wrap;
        }

        #navbar-menu.top-navbar .col-md-6 .col-sm-9 {
            padding: 0;
        }

        .searchboxmain .form-control {
            margin-bottom: 0;
        }

        .main-header .navbar-right #fat-menu .dropdown-toggle.user-dropdown {
            margin: 0 auto !important;
        }

        .layout-fullwidth #wrapper #sidebar-nav {
            top: 278px;
        }

        .navbar-nav .open .dropdown-menu {
            top: 40px;
        }

        section.content-header>h1 {
            font-size: 20px;
        }
    }
</style>

<style>
    .navbar-nav > li > .dropdown-menu {
        padding: 0;
        min-width: 195px;
    }
    .navbar-nav .dropdown-menu > li > a span, .navbar-nav .dropdown-menu > li > a i {
        vertical-align: middle;
        font-size: 16px !important;
    }
    .navbar-nav .dropdown-menu > li > a span, .navbar-nav .dropdown-menu > li > a i {
        vertical-align: middle;
        font-size: 16px !important;
    }
    .pl-0 {
        padding-left: 0px;
    }
    .mr-20 {
        margin-right: 20px;
    }
    .navbar-btn {
        float: left;
        padding: 20px 40px;
    }
    @media (max-width:1495px) {
        #navbar-menu.top-navbar .col-md-2 {
            width: 200px !important;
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
td .btn-view-edit > i {
    border: 1px solid #3db0e1;
    color: #3db0e1;
    height: 27px;
    width: 27px;
    line-height: 1.5;
    transition: all 0.2s;
    border-radius: 3px;
    text-align: center;
    margin: 0;
    background: none;
    /* vertical-align: middle; */
}
a i.fa.fa-edit:hover, button i.fa.fa-edit:hover {
    background: #3db0e1 !important;
    color: #fff !important;
}
a i.fa.fa-trash:hover, button i.fa.fa-trash:hover {
    background: #d00b0b !important;
    color: #fff !important;
}

.select2-container--default .select2-selection--single .select2-selection__rendered {
    color: #444;
    line-height: 30px !important;
}
.select2-selection.select2-selection--single
 {
    padding: 0 !important;
  
}

#mytask1 .table > thead > tr > th {
    padding-right: 25px !important;
    white-space: nowrap;
}

#mytask1 td {
    white-space: nowrap;
}

div.dataTables_wrapper div.dataTables_info {
    padding-top: 7px !important;
        margin-bottom: 0px !important;
            text-align: left !important;
}

div#tasktable_info{
    width: 25% !important;
}

.card-footer {
    margin-bottom:10px;
}

.entityname p {
    margin: 0px !important;
    padding: 0px !important;
    font-size: 12px !important;
    line-height: 17px;
}

#mytask1 .dataTables_paginate a { font-size:16px !important; color:#3287B2 !important; padding:5px 10px !important; background:#FFF !important; margin-left: -1px !important; border-top:1px solid #ddd !important; border-bottom:1px solid #ddd !important; border-left:1px solid #ddd !important; cursor:pointer !important; }

#mytask1 .dataTables_paginate a:last-child { border-right:1px solid #ddd !important; }

#mytask1 .dataTables_paginate a:hover { background:#f2f2f2 !important; }
#mytask1 .modal-footer .btn {
    border: 1px solid #333 !important;
    font-size: 15px !important;
    font-weight: 700 !important;
    line-height: 0.428571 !important;
    padding: 9px 12px !important;
    margin-right: 0 !important;
}

 #myModalnotes .pll-0{
margin-left: -50px !important;
    margin-right: 0 !important;
 }

 #myModalcustomershseet .pll-0{
margin-left: -50px !important;
    margin-right: 0 !important;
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

#basicExampleModal3 #empexample td{
    white-space:nowrap;
}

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

.textarea-centered {
        resize: vertical; /* Only vertical resizing */
        overflow-y: auto;
    }

    .form-group.mygroup {
        overflow: visible; /* So the container doesn’t cut off resizing */
    }
#notesModaladdbank textarea.textarea-centered,
#notesModal textarea.textarea-centered,
#myModalnotes textarea.textarea-centered {
    border: 2px solid #29abe2 !important;
    color: #000 !important;
    -moz-box-shadow: 0px 1px 2px 0 rgba(0, 0, 0, 0.1);
    -webkit-box-shadow: 0px 1px 2px 0 rgba(0, 0, 0, 0.1);
    box-shadow: 0px 1px 2px 0 rgba(0, 0, 0, 0.1);
    border-color: #29abe2 !important;
    background-color: #FFF !important;
    font-size: 16px !important;
    padding: 0px 12px !important;
    border-radius: 0 !important;
}
</style>
<?php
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
?>
 <?php
                $segments = request()->segments();
                $employeeID = Auth::user()->id;
                $userrights=DB::table('employees')->where('id',$employeeID)->first();
            ?>
<header class="main-header">

    <a class="logo" href="{{url('/employee/employeedashboard')}}">
        <img src="{{s3_public_url('employee/img/logo.png')}}" alt="" class="img-responsive ">
    </a>

    <nav class="navbar navbar-default ">
        <div class="container-fluid" style="padding-left:0; padding-right:0;">
            <div class="navbar-btn">
                <button type="button" class="btn-toggle-fullwidth"><i class="lnr lnr-menu"></i></button>
            </div>

            <div id="navbar-menu" class="top-navbar">
                <div class="col-md-4 col-sm-5 mr-20 pl-0">
                    <div class="dashboardname" style="display:none;">
                        <a href="https://dmi.localhost/live/Ganesh/dashboard" class="logo1"><img src="{{s3_public_url('admincss/img/DoMy-Insurance-02.png')}}" alt="" class="img-responsive"></a>
                    </div>
                    <div class="top_company top-company-name-bg" style="margin: 7px 0;">
                        <h3>{{Auth::user()->type ?? ''}}</h3>
                        <p style="margin-bottom: 0px;padding: 5px;"><?php echo e(Auth::user()->fname ?? ''); ?> <?php echo e(Auth::user()->lname ?? ''); ?></p>
                    </div>


                </div>
                <div class="col-md-2 mr-20" style="padding:0px;">
                    <div class="nav navbar-nav navbar-right time-box" style="width: 100%;">

                        <a href="#" class="top_date_time">
                            <span class="top_date"><i class="fa fa-calendar"></i> <span>{{ date('M. d, Y')}}</span></span>
                            <span class="top_day"><i class="fa fa-calendar-o"></i></i> <span><?php echo date('l'); ?> </span></span>
                            <span class="top_time"><i class="fa fa-clock-o"></i> <span id="divUsa"> </span><span> <?= $ctimezone ?> </span></span>
                        </a>
                    </div>
                </div>
                <div class="col-md-6 col-sm-6 div_custom_menu">
                    <div class="col-sm-3 bell-box mr-20" style="padding:0px !important;padding-top: 5px !important;">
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
                            <li class="dropdown">

                                <a href="#" class="dropdown-toggle bell-icon-bg hovernonec bell-btn" id="drop3" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                                    <img src="{{ s3_public_url('images/bell_icon.png') }}" style="width:auto !important;">
                                </a>
                                <ul class="dropdown-menu box_crd" aria-labelledby="drop3">
                                    <div class="form-inline">
                                       <?php if($userrights->view_con_sheet===1){?>
                                        <a href="#">
                                            <div class="col-sm-4 crd" data-toggle="modal" data-target="#myModalcustomershseet">
                                                <img style="height: 100%;" src="{{ s3_public_url('forntcss/images/Conversation.png') }}">
                                            </div>
                                        </a>
                                         <?php } else { ?>
                                         
                                         <a href="#">
                                            <div class="col-sm-4 crd" data-toggle="modal" data-target="#UserrightsModal">
                                                <img style="height: 100%;" src="{{ s3_public_url('forntcss/images/Conversation.png') }}">
                                            </div>
                                        </a>
                                        <?php } ?>
                                        <?php if($userrights->view_notes===1){?>
                                        <a href="#">
                                            <div class="col-sm-4 crd" data-toggle="modal" data-target="#myModalnotes">
                                                <img style="height: 100%;" src="{{ s3_public_url('forntcss/images/Note.png') }}">
                                            </div>
                                        </a>
                                         <?php } else { ?>
                                        <a href="#">
                                            <div class="col-sm-4 crd" data-toggle="modal" data-target="#UserrightsModal">
                                                <img style="height: 100%;" src="{{ s3_public_url('forntcss/images/Note.png') }}">
                                            </div>
                                        </a>

                                           <?php } ?>
                                            <?php if($userrights->view_task===1){?>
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
                                            <img style="height: 100%;" src="{{ s3_public_url('forntcss/images/Task.png') }}">
                                        </div>
                                        </a>
                                        <?php } else { ?>

                                        <a>
                                        <div class="col-sm-4 crd" style="cursor:pointer" data-toggle="modal" data-target="#UserrightsModal">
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
                                        </a>
                                          <?php } ?>
                                        <!--<a>

                                            <div class="col-sm-4 crd" data-toggle="modal" data-target="#mytask1">
                                                <img style="height: 100%;" src="https://financialservicecenter.net/public/frontcss/images/Task.png">
                                            </div>
                                        </a>-->

                                        <?php if($userrights->view_Message_small===1){?>
                                        <a href="{{ url('employee/messages') }}">
                                            <div class="col-sm-4 crd">
                                                <img style="height: 100%;" src="{{s3_public_url('forntcss/images/Message-DMI-Header-Icon.png')}}">
                                            </div>
                                        </a>
                                        <?php } else { ?>
                                            <a href="#" >
                                            <div class="col-sm-4 crd"  data-toggle="modal" data-target="#UserrightsModal">
                                                <img style="height: 100%;" src="{{s3_public_url('forntcss/images/Message-DMI-Header-Icon.png')}}">
                                            </div>
                                        </a>
                                          <?php } ?>
                                       <?php if($userrights->view_how_to_do===1){?>
                                        <a href="{{url('/employee/howtodos')}}">
                                            <div class="col-sm-4 crd">
                                                <img style="height: 100%;" src="{{s3_public_url('forntcss/images/Howtodo.png')}}">
                                            </div>
                                        </a>
                                        <?php } else { ?>
                                        <a href="#">
                                            <div class="col-sm-4 crd"  data-toggle="modal" data-target="#UserrightsModal">
                                                <img style="height: 100%;" src="{{s3_public_url('forntcss/images/Howtodo.png')}}">
                                            </div>
                                        </a>
                                        <?php } ?>
                                         <?php if($userrights->view_how_to_do===1){?>
                                        <a href="#">
                                            <div class="col-sm-4 crd" data-toggle="modal" data-target="#modalComplaint">
                                                <img style="height: 100%;" src="{{s3_public_url('forntcss/images/Complaint.png')}}">
                                            </div>
                                        </a>
                                        <?php } else { ?>
                                        <a href="#">
                                            <div class="col-sm-4 crd" data-toggle="modal" data-target="#UserrightsModal">
                                                <img style="height: 100%;" src="{{s3_public_url('forntcss/images/Complaint.png')}}">
                                            </div>
                                        </a>
                                        <?php } ?>
                                        <?php if($userrights->view_Appointment===1){?>
                                        <a href="{{url('/employee/appointments')}}">
                                            <div class="col-sm-4 crd">
                                                <img style="height: 100%;" src="{{s3_public_url('forntcss/images/Appointment.png')}}">
                                            </div>
                                        </a>
                                        <?php } else { ?>
                                        <a href="#">
                                            <div class="col-sm-4 crd" data-toggle="modal" data-target="#UserrightsModal">
                                                <img style="height: 100%;" src="{{s3_public_url('forntcss/images/Appointment.png')}}">
                                            </div>
                                        </a>
                                           <?php } ?>
                                           <?php if($userrights->view_Appointment===1){?>
                                        <a href="{{url('/employee/empfaq')}}">
                                            <div class="col-sm-4 crd">
                                                <img style="height: 100%;" src="{{s3_public_url('forntcss/images/FAQ.png')}}">
                                            </div>
                                        </a>
                                        <?php } else { ?>
                                             <a href="#">
                                            <div class="col-sm-4 crd" data-toggle="modal" data-target="#UserrightsModal">
                                                <img style="height: 100%;" src="{{s3_public_url('forntcss/images/FAQ.png')}}">
                                            </div>
                                        </a>
                                        <?php } ?>
                                         <?php if($userrights->view_Appointment===1){?>
                                        <a href="{{url('/employee/employeequote')}}">
                                            <div class="col-sm-4 crd">
                                                <img style="height: 100%;" src="{{ s3_public_url('forntcss/images/Quote.png')}}">
                                            </div>
                                        </a>
                                        <?php } else { ?>
                                            <a href="#" >
                                            <div class="col-sm-4 crd" data-toggle="modal" data-target="#UserrightsModal">
                                                <img style="height: 100%;" src="{{ s3_public_url('forntcss/images/Quote.png')}}">
                                            </div>
                                        </a>
                                        <?php } ?>
                                    </a>
                                    </div>

                                </ul>
                            </li>
                            <li id="fat-menu" class="dropdown">
                                <a href="#" class="dropdown-toggle hovernone bell-btn" id="drop3" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"> <img src="{{ s3_public_url('/images/request.png') }}" style="width:auto !important;"> </a>
                                <ul class="dropdown-menu" aria-labelledby="drop3">
                                    <li><a href="{{url('employee/employeerequest')}}?tab=in"><i class="fa fa-user"></i> <span>Request Rec'd (In)</span></a></li>
                                    <li><a href="{{url('employee/employeerequest')}}?tab=out"><i class="fa fa-sign-out"></i><span>Request Sent (Out)</span></a></li>
                                </ul>
                            </li>
                        </ul>
                        <!-- <div class="col-sm-4 faq-btn crd-btn" data-toggle="modal" data-target="#myfaq">
                            <a href="#"><i class="fa fa-question" aria-hidden="true"></i> </a>
                        </div> -->
                    </div>

                    <div class="col-sm-9" style="padding-right: 0;">
                        <ul class="nav navbar-nav navbar-right">

                            <li id="fat-menu" class="top_name dropdown" style="text-align:center !important;float:initial !important; margin: 0 auto;position: relative;">
                                <a href="#" style="width: fit-content !important;margin-left: auto;margin-right: auto;" class="dropdown-toggle user-dropdown" data-toggle="dropdown"><i class="fa fa-user"></i> <span> <?php echo e(Auth::user()->fname ?? ''); ?> <?php echo e(Auth::user()->lname ?? ''); ?> </span> <i class="caret"></i></a>
                                <ul class="dropdown-menu">
                                    <li><a href="{{url('employee/employeeprofile')}}"><i class="fa fa-user"></i> <span>My Profile</span></a></li>
                                    <!--<li><a href="#"><i class="fa fa-commenting"></i> <span>Message</span></a></li>-->
                                    <li> <a href="{{url('employee/emailaccess')}}"><i class="fa fa-envelope"></i> <span>Email Access</span></a></li>
                                    <li><a href="{{ route('employee.logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();"><i class="fa fa-sign-out"></i><span>Logout</span></a></li>

                                    <form id="logout-form" action="{{ route('employee.logout') }}" method="POST" style="display: none;">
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
                                        <option value="Agent_Broker">Agent / Agency</option>
                                        <option value="Bank">Bank</option>
                                        <option value="Insurance Company">Insurance Company</option>
                                        <option value="Member" selected>Member</option>
                                        <option value="Vendor">Vendor</option>
                                        <option value="Other">Other Contacts</option>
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
</header>
<!-- END NAVBAR -->
<div class="card-body">
    @if (session('status'))
    <div class="alert alert-success">
        {{ session('status') }}
        You are logged in!
    </div>
    @endif
</div>
	


@if (session('alert'))
    <script>
        $(document).ready(function(){
            // Show the modal when the page is fully loaded
            $('#myModalsecurity').modal('show');
        });
    </script>
@endif

<!-- Modal structure -->
<div class="modal fade" id="myModalsecurity" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content -->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <p style="font-size: 18px;">Reset Day Set Your Profile</p>
            </div>
            <div class="modal-footer">
              <a href="{{url('employee/employeeprofile?tab=3')}}"><button type="button"  style="width:10px;" class="btn btn-info information-btn2">Go</button></a>    
        </div>
        </div>
    </div>
</div>


@if(session('warning'))
    <script>
        $(document).ready(function(){
            // Show the modal when the page is fully loaded
            $('#myModalrules').modal('show');
        });
    </script>
@endif
@if(isset(Auth::user()->c) && Auth::user()->c == '1')
@if (session()->has('warning')) 
    <script>
$(window).load(function(){ $('#myModalrules').modal('show');}); 
</script>
    <div id="myModalrules" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Rules Status</h4>
      </div>
      <div class="modal-body">
        <p>Please check the rules and check mark after reading.</p>
      </div>
      <div class="modal-footer">
          <a href="{{url('employee/employeeprofile')}}?tab=10" class="btn btn-default ru">Rules</a>
          <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
      </div>
    </div>

  </div>
</div>
@endif
@endif

<!-- <button data-toggle="modal" data-target="#newmyModal"> Test </button> -->

<div id="newmyModal" class="modal close-modal fade in" role="dialog" style="display: none;">
    <div class="modal-dialog"style="width: 800px;">
        <!-- Modal content-->
        <div class="modal-content" style=" padding: 0 !important;">
            <div class="modal-header icon-header">
                <button type="button" class="close close-btn" data-dismiss="modal">×</button>
                <h4 class="modal-title" id="headings" style="width:95%;">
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
                        <div class="col-md-3">
                            <input class="form-control" type="text" id="modal_entityids" readonly="">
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
                            <div class="col-md-3">
                                <input class="form-control modal_telephones" id="modal_telephones" type="text" id="" readonly="">
                            </div>
                            <div class="col-md-3 mtt-10">
                                <input class="form-control modal_teltype" id="modal_teltype" type="text" id="" readonly="">
                            </div>
                            <div class="col-md-3 mtt-10">
                                <input class="form-control modal_exts" id="modal_exts" type="text" placeholder="Ext" readonly="">
                            </div>
                        </div>

                        <div class="row form-group">
                            <label class="control-label col-md-3 text-left">Telephone 2:</label>
                            <div class="col-md-3">
                                <input class="form-control modal_telephonesNo2" type="text" id="modal_telephonesNo2" readonly="">
                            </div>
                            <div class="col-md-3 mtt-10">
                                <input class="form-control modal_teltype2" type="text" id="modal_teltype2" readonly="">
                            </div>
                            <div class="col-md-3 mtt-10">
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
                                <div class="col-md-6">
                                    <input class="form-control modal_status" type="text" id="personalstatus" readonly="">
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

            </div>
            <div class="modal-footer" style="text-align:center;">   
                <span class="ahref" id="modalEdit"><a href class="btn btn-primary modalEdit" style="border:6px solid #3c8dbc !important;background:#3c8dbc !important;color:#fff!important;">Go</a></span>
            </div>
        </div>
    </div>
</div>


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

                    <!-- <div class="form-tab-button" style="padding:0;margin:15px 0 0 0;">
                        <div class="col-md-12">
                            <div class="btn-box" style="justify-content: center;">
                                <button type="button" id="addrelatedname" class="btn btn_new_save">Save</button>
                                <button type="button" class="btn_new_cancel" style="width:100%; margin-left:15px !important; " data-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div> -->
                </div>
                
                <div class="modal-footer">
                    <div class="btn-box">
                        <ul style="margin-top: 0;">
                            <li><button type="button" id="addrelatedname" class="btn btn_new_save" style="margin: 0;border-radius: 7px !important;">Save</button></li>
                            <li><button type="button" class="btn_new_cancel" style="margin: 0;border-radius: 7px !important;" data-dismiss="modal">Cancel</button></li>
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
         <div class="modal-content">

            <!-- <div class="modal-header icon-header" style="">

                <span class="pull-left col-md-4" style="font-weight:700;">&nbsp;</span>

                <h4 class="modal-title col-md-4" style="text-align:center;">Subject to Conversation</h4>

                <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">&nbsp;</span>

                <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>

                </button>

            </div> -->

            <div class="modal-header icon-header" style="">
                <h4 class="modal-title" id="exampleModalLabel" style="">Subject to Conversation</h4>
                <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>

            </div>
            <div class="modal-body" id="minus-converation-model-body" style=" width:100%;">

            </div>
            <div class="modal-footer " >
                <div class="btn-box  col-xs-12">
                    <ul style="margin: 0;">
                        <li><button type="button" style="border-radius:7px !important;" class="btn_new_cancel" data-dismiss="modal">Cancel</button></li>
                    </ul>
                </div>
                
            </div>
        </div>
    </div>
</div>

<!--MinusConvesation value Model End-->

<!--Add plus Notes Value Model Start-->
<div class="modal fade" id="basicExampleModalNotes" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="z-index: 1051;">
    <div class="modal-dialog" role="document" style="width: 600px;">
        <div class="modal-content" style=" padding: 0 !important;">
            <div class="modal-header icon-header" style="">
                <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" id="exampleModalLabel" style="">Subject to Notes</h4>

            </div>
            <form action="" method="post" id="ajax2">
                {{csrf_field()}}
                <div class="modal-body" style="width:100%;">
                    <div class="form-group" style="display: flex;">
                        <div class="col-sm-11">
                            <input type="text" id="newnotesrelated" name="newopt2" class="form-control" placeholder="Related Name" />
                        </div>
                        <div class="col-xs-1 purchase_estimate_date-asterisknewnotesrelated error input-group" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                    </div>
                    <div class="form-group"style="display: flex;">
                        <div class="btn-box col-xs-12" >
                            <ul>
                                <li>
                                    <button type="button" id="notesrelated" class="btn btn_new_save" style="margin: 0;border-radius: 7px !important;">Save</button>
                                </li>
                                <li>
                                    <button type="button" class="btn_new_cancel" style="width:100%;margin: 0;border-radius: 7px !important;" data-dismiss="modal">Cancel</button>
                                </li>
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
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="padding: 0 !important;">
            <div class="modal-header icon-header" style="background:#038ee0;">
                <h4 class="modal-title" id="exampleModalLabels" style="text-align:center;">Subject to Notes
                </h4>
                <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">&times;</span></button>

            </div>
            <div class="modal-body" id="minus-notes-model-body" style="width:100%;">

            </div>
            <div class="modal-footer" style="display: flex;justify-content: center;">
                <div class="btn-box" style="margin-top: 0;">
                    <ul>
                        <li>
                            <button type="button" style="width: 78px !important; padding:0px !important; height:26px !important; border-radius: 7px !important; margin-bottom:0;" class="btn_new_cancel" data-dismiss="modal">Cancel</button>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!--Minus Notes value Model End-->
<!-- Modal Convesation Start-->
<div id="myModalcustomershseet" class="modal fade" role="dialog">
    <div class="modal-dialog" style="width:100%; max-width:800px;">
        <form method="post" id="saveConversation" action="{{route('employee.addcoversationsheet_ico')}}" class="form-horizontal" enctype="multipart/form-data">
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
                                        <option value="Agent/Agency">Agent/Agency</option>
                                        <option value="EE-User">EE-User</option>
                                        <option value="Insurance Company">Insurance Company</option>
                                        <option value="Member">Member</option>
                                        
                                    </select>
                                    <!-- <div class="col-xs-1 purchase_estimate_date-asterisktype_user error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->
                                </div>

                                @if($errors->has('type_user'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('type_user') }}</strong>
                                </span>
                                @endif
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
                            <div class="col-md-3 col-xs-12 pm-btn" style="display: flex;">
                                <a class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModal" class="redius"><i class="fa fa-plus"></i></a> &nbsp;&nbsp;&nbsp;
                                <a class="btn btn-primary modalConveration" data-toggle="modal" data-target="#basicExampleModal3" class="redius" style="margin-right: 0;"><i class="fa fa-minus"></i></a>
                            </div>
                        </div>

                        <div class="form-group pll-0" id="employeeuserid" style="display:none;">
                            <div class="">
                                <label class="control-label col-md-3 text-right" style="padding-right: 0;"><strong>EE-User :</strong></label>
                                <div class="col-md-8">
                                <select class="form-control filterwithwhom select2" id="filterwithwhom" name="employeeuserid">
                                    <option value="">Select</option>
                                    @foreach($listemployeeuser as $employee)
                                    <option value="{{$employee->id}}">{{$employee->fname}} {{$employee->mname}} {{$employee->lname}}</option>
                                    @endforeach
                                </select>
                                </div>
                                <div class="col-md-1" style="padding: 0;" bis_skin_checked="1">
                                
                                    <a href="{{ url('/employee/employeeprofile') }}" title="EE-User" target="_blank" style="display: inline-block;">
                                    <img src="{{ asset('storage/insuranceCompanylogo/Conv.png') }}" style="height: 20px;"></a>   
                                </div>
                            </div>
                        </div>

                        <div class="form-group pll-0" id="insurancecompanyid" style="display:none;">
                            
                            <label class="control-label col-md-3 col-xs-12 text-right ws-n px-0" ><strong>Insurance Company :</strong></label>
                            <div class="col-md-8">
                                <select class="form-control filterwithwhom select2" name="insurancecompanyid" id="empinsurancecompanyid">
                                    <option value="">Select</option>
                                    
                                    @foreach($insuranceCompany as $Company)
                                    <option value="{{$Company->id}}">{{$Company->company_name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-1" style="padding: 0;" bis_skin_checked="1">
                            
                                    <a href="{{ url('/employee/insurancecompany') }}" title="Insurance Company" target="_blank" style="display: inline-block;">
                                    <img src="{{ asset('storage/insuranceCompanylogo/Conv.png') }}" style="height: 20px;"></a>   
                                </div>
                            <!-- <div class="col-xs-1 purchase_estimate_date-asteriskinsurancecompanyid error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->
                            
                        </div>

                        <div class="form-group pll-0" id="customerid" style="display:none;">
                            
                            <label class="control-label col-md-3 col-xs-12 text-right ws-n px-0"><strong>Customer :</strong></label>
                            <div class="col-md-8">
                                <select class="form-control filterwithwhom select2" name="customerid" id="empcustomerid">
                                    <option value="">Select</option>
                                  @foreach($customers as $customer)
                                    @if($customer->businesstype == 'Personal')
                                        <option value="{{$customer->id}}">{{$customer->filename}} || {{$customer->fname}} {{$customer->mname}} {{$customer->lname}} || {{$customer->telephone1}}</option>
                                    @else
                                        <option value="{{$customer->id}}">{{$customer->filename}} || {{$customer->company_name}} || {{$customer->telephone1}}</option>
                                    @endif
                                @endforeach
                                </select>
                            </div>
                             <div class="col-md-1" style="padding: 0;" bis_skin_checked="1">
                             
                                    <a href="{{ url('/employee/employeecustomer') }}" title="Member" target="_blank" style="display: inline-block;">
                                    <img src="{{ asset('storage/insuranceCompanylogo/Conv.png') }}" style="height: 20px;"></a>   
                                </div>
                            <!-- <div class="col-xs-1 purchase_estimate_date-asteriskcustomerid error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->
                        <!--  -->
                        </div>

                        <div class="form-group pll-0" id="agentbrokerid" style="display:none;">
                          
                            <label class="control-label col-md-3 col-xs-12 text-right ws-n px-0" ><strong>Agent / Agency :</strong></label>
                            <div class="col-md-8">
                                <select class="form-control filterwithwhom select2" name="agentbrokerid" id="empagentbrokerid">
                                    <option value="">Select</option>
                                    @foreach($agentBroker as $agt)
                                    @if(!empty($agt->company_name))
                                            <option value="{{$agt->id}}">{{$agt->company_name}}</option>
                                            @endif
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-1" style="padding: 0;" bis_skin_checked="1">
                            
                                    <a href="{{ url('/employee/empagent') }}" title="Agent / Agency" target="_blank" style="display: inline-block;">
                                    <img src="{{ asset('storage/insuranceCompanylogo/Conv.png') }}" style="height: 20px;"></a>   
                                </div>
                            <!-- <div class="col-xs-1 purchase_estimate_date-asteriskagentbrokerid error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->
                        </div>
                        
                        <div class="form-group pll-0">
                            <label class="control-label col-md-3 col-xs-12 text-right ws-n px-0">
                                <strong>With Whom :</strong>
                            </label>
                            <div class="col-md-8">
                                <select class="form-control valid" name="withwhom" id="addwithwhomss" style="width: 100%;" aria-invalid="false">
                                    <option value="">Select</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                              <span id="mylinkjumps"></span>
                        </div>

                        <div class="form-group pll-0" id="othernamess" style="display: none;">
                            <label class="control-label col-md-3 col-xs-12 text-right ws-n px-0"><strong>Other Name :</strong></label>
                            <div class="col-md-9 ">
                                <input type="text" class="form-control" name="othername">
                            </div>
                        </div>

                        <div class="form-group pll-0">
                          
                            <label class="control-label col-md-3 col-xs-12 text-right ws-n px-0"><strong>Detail :</strong></label>
                            <div class="col-md-9">
                                <textarea rows="3" cols="12" class="form-control" name="connotes"> </textarea>
                            </div>
                           
                        </div>

                    </div>
                </div>
                <div class="modal-footer">
                    <div class="btn-box">
                        <ul style="margin-top: 0;">
                            <li><input class="btn_new_save" id="recInserts" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;margin: 0;"></li>
                            <li><a class="btn_new_cancel" data-dismiss="modal" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;margin: 0;">Cancel</a></li>
                        </ul>
                    </div>
                </div>
            </div>

        </form>
    </div>
</div>
<!--Modal Notes Start-->
<div id="myModalnotes" class="modal fade" role="dialog">
    <div class="modal-dialog" style="width:100%; max-width:800px;">
        <form method="post" id="addNotes" action="{{route('employee.addnotesrelated')}}" class="form-horizontal" enctype="multipart/form-data">
            {{csrf_field()}}
            <input type="hidden" id="moduletoredirect_note" name="moduletoredirect_note">

            <!-- Modal content-->
            <div class="modal-content" style=" padding: 0 !important; width:800px !important;">
                <div class="modal-header icon-header">
                    <span class="pull-left col-md-4 NoteTitleLeft" style="font-weight:700;"></span>
                    <h4 class="modal-title col-md-4" style="font-weight:700;">Add Note</h4>
                    <span class="pull-right col-md-4 NoteTitleRight" style="font-weight:700;text-align:right;"></span>
                    <button type="button" class="close close-btn" data-dismiss="modal" id="CloseNoteModal" style="position: absolute;float: right;right: 0;">×</button>
                </div>
                <div class="modal-body" style="width:100%;">

                    <div  class="row">
                        <div class="form-group pll-0" style="margin-left: -50px !important;margin-right: 0 !important;">
                            <label class="control-label col-md-3 col-xs-12 text-right ws-n px-0"><strong>Date :</strong></label>
                            <div class="col-md-3 col-xs-4">
                                <!--<input type="text" class="form-control effective_date2"/>-->
                                <input type="text" name="notedate" id="date" class="form-control" value="{{date('m/d/Y')}}" placeholder="Date" readonly style="">
                            </div>                        
                        
                            <label class="control-label col-md-1 col-xs-12 text-right px-0 ws-n" style="width: 57px;"><strong>Day :</strong></label>
                            <div class="col-md-2 col-xs-4" style="width: 155px;">
                                <input type="text" name="noteday" id="day2" class="form-control" placeholder="Day" value="{{date('l')}}" readonly style="">
                            </div>
                        
                            <label class="control-label col-md-1 col-xs-12 text-right px-0 ws-n" style="width: 57px;"><strong>Time :</strong></label>
                            <div class="col-md-2 col-xs-4" style="width: 155px;">
                                <input type="text" name="notetime" id="time2" class="form-control" value="{{date("g:i a")}}" placeholder="Time" readonly >
                            </div>
                            
                        </div>
                        <div class="form-group pll-0{{ $errors->has('notesrelated') ? ' has-error' : '' }} "" style="margin-top: 10px;">
                            <label class="control-label col-md-3 text-right"><strong>Select :</strong></label>
                            <div class="col-md-3">
                                <div class="d-flex">
                                    <select class="form-control fsc-input select2" name="notetype_user" id="notetype_user" required>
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
                                <label class="control-label col-md-3 p-0" style="margin-top: 5px;"><strong>Type of Note: <span class="star-required"></span></strong></label>
                                <div class="col-md-9 pr-0" style="">
                                    <select class="form-control not" name="notesrelatedcat" id="notesrelatedcat" required="" style="" aria-required="true">
                                        <option value="">Select</option>
                                        <option>Permenant Note</option>
                                        <option>Temporary Note</option>
                                    </select>
                                </div>
                                <!-- <div class="col-lg-1 purchase_estimate_date-asterisknot error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->
                            </div>
                        </div>
                        
                            <div class="form-group pll-0{{ $errors->has('notesrelated') ? ' has-error' : '' }} ">
                                <label class="control-label col-md-3  col-xs-12 text-right ws-n px-0"><strong>Subject :</strong> <span class="star-required"></span></label>
                                <div class="col-md-6">
                                    <div class="d-flex">
                                        <select class="form-control select2" name="noterelated" id="notesrelatedname" required>
                                            <option value="">Select</option>
                                            @foreach($notesRelated as $notesRelated)
                                            <option value="{{$notesRelated->notesrelated}}">{{$notesRelated->notesrelated}}</option>
                                            @endforeach
                                        </select>
                                        <!-- <div class="col-xs-1 purchase_estimate_date-asterisknotesrelatedname error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->
                                    </div>
                                        @if($errors->has('notesrelated'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('notesrelated') }}</strong>
                                        </span>
                                        @endif
                                </div>
                                
                                <div class="col-md-3 pm-btn col-xs-12 " style=" text-align:left;">
                                    <a href="#" class="btn btn-primary" style="margin: 0;" data-toggle="modal" data-target="#basicExampleModalNotes" class="redius"><i class="fa fa-plus"></i></a>&nbsp;&nbsp;&nbsp;
                                    <a href="#" class="btn btn-primary modalsubjects" data-toggle="modal" data-target="#basicExampleModal4" class="redius" style="margin-right: 0;"><i class="fa fa-minus"></i></a>
                                </div>
                            
                        </div>

                        <div class="form-group pll-0" id="noteemployeeuserid" style="display:none;">
                           
                                <label class="control-label col-md-3 col-xs-12 text-right ws-n px-0"><strong>EE-User :</strong> <span class="star-required"></span></label>
                                <div class="col-md-8">
                                    <select class="form-control filterwithwhomnote select2" name="noteemployeeuserid" id="empnoteemployeeuserid" style="pointer-events: none; appearance: none;">
                                        <option value="">Select</option>
                                        @foreach($listemployeeuser as $employee)
                                        <option value="{{$employee->id}}" <?php if($employee->id == Auth::user()->id) {  echo 'selected';  } ?>>{{$employee->fname}} {{$employee->mname}} {{$employee->lname}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-1" style="padding: 0;" bis_skin_checked="1">
                                
                                    <a href="{{ url('/employee/employeeprofile') }}" title="EE-User" target="_blank" style="display: inline-block;">
                                    <img src="{{ asset('storage/insuranceCompanylogo/Conv.png') }}" style="height: 20px;"></a>   
                                </div>
                                 <!-- <div class="col-xs-1 purchase_estimate_date-asterisknoteemployeeuserid error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>     -->
                            
                        </div>

                        <div class="form-group pll-0" id="noteinsurancecompanyid" style="display:none;">
                            
                                <label class="control-label col-md-3 col-xs-12 text-right ws-n px-0"><strong>Insurance Company :</strong> <span class="star-required"></span></label>
                                <div class="col-md-8">
                                    <select class="form-control filterwithwhomnote select2" name="noteinsurancecompanyid" id="noteinsurancecompany">
                                        <option value="">Select</option>
                                        @foreach($insuranceCompany as $Company)
                                        <option value="{{$Company->id}}">{{$Company->company_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-1" style="padding: 0;" bis_skin_checked="1">
                                    <a href="{{ url('/employee/insurancecompany') }}" title="Insurance Company" target="_blank" style="display: inline-block;">
                                    <img src="{{ asset('storage/insuranceCompanylogo/Conv.png') }}" style="height: 20px;"></a>   
                                </div>
                                 <!-- <div class="col-xs-1 purchase_estimate_date-asterisknoteinsurancecompany error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->
                          
                        </div>

                        <div class="form-group pll-0" id="notecustomerid" style="display:none;">
                           
                                <label class="control-label col-md-3 col-xs-12 text-right ws-n px-0"><strong>Customer :</strong> <span class="star-required"></span></label>
                                <div class="col-md-8">
                                    <select class="form-control filterwithwhomnote select2" name="notecustomerid" id="notecustomername">
                                        <option value="">Select</option>
                                        @foreach($customers as $customer)
                                        <option value="{{$customer->id}}">{{$customer->fname}} {{$customer->mname}} {{$customer->lname}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-1" style="padding: 0;" bis_skin_checked="1">
                                    <a href="{{ url('/employee/employeecustomer') }}" title="Member" target="_blank" style="display: inline-block;">
                                    <img src="{{ asset('storage/insuranceCompanylogo/Conv.png') }}" style="height: 20px;"></a>   
                                </div>
                                 <!-- <div class="col-xs-1 purchase_estimate_date-asterisknotecustomername error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->
                          
                        </div>

                        <div class="form-group pll-0" id="noteagentbrokerid" style="display:none;">
                   
                                <label class="control-label col-md-3 col-xs-12 text-right ws-n px-0  ws-n"><strong>Agent / Agency :</strong> <span class="star-required"></span></label>
                                <div class="col-md-8">
                                    <select class="form-control filterwithwhomnote select2" name="noteagentagency" id="noteagentagency">
                                        <option value="">Select</option>
                                        @foreach($agentBroker as $agt)
                                            @if(!empty($agt->company_name))
                                            <option value="{{$agt->id}}">{{$agt->company_name}}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-1" style="padding: 0;" bis_skin_checked="1">
                                    <a href="{{ url('/employee/empagent') }}" title="Agent / Agency" target="_blank" style="display: inline-block;">
                                    <img src="{{ asset('storage/insuranceCompanylogo/Conv.png') }}" style="height: 20px;"></a>   
                                </div>
                                 <!-- <div class="col-xs-1 purchase_estimate_date-asterisknoteagentagency error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->
                      
                        </div>

                        <!-- <div class="form-group pll-0">
                            
                                <label class="control-label col-md-3 col-xs-12 text-right ws-n px-0"><strong>Types of Note : <span class="star-required"></span></strong></label>
                                <div class="col-md-9">
                                    <select class="form-control" name="notesrelatedcat" id="notesrelatedcat" required>
                                        <option value="">Select</option>
                                        <option>Permenant Note</option>
                                        <option>Temporary Note</option>
                                    </select>
                                </div>
                                <div class="col-xs-1 purchase_estimate_date-asterisknotesrelatedcat error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                           
                        </div> -->

                        <div class="form-group pll-0">
                                    <label class="control-label col-md-3 col-xs-12 text-right ws-n px-0">
                                        <strong>With Whom :</strong>
                                    </label>
                                    <div class="col-md-8">
                                        <select class="form-control valid" name="withwhomnote" id="noteaddwithwhoms_edit" style="width: 100%;" aria-invalid="false">
                                            <option value="">Select</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>
                                    <span id="mylinkjumpsnote"></span>
                                </div>

                                <div class="form-group pll-0" id="noteothername_edit" style="display: none;">
                                    <label class="control-label col-md-3 col-xs-12 text-right ws-n px-0"><strong>Other Name :</strong></label>
                                    <div class="col-md-9">
                                        <input type="text" class="form-control" name="noteothername">
                                    </div>
                                </div>

                        <div class="form-group mygroup pll-0">
                            <label class="control-label col-md-3 col-xs-12 text-right ws-n px-0">
                                <strong>Note :</strong>
                            </label>
                            <div class="col-md-9">
                                <textarea rows="3" cols="12" class="form-control textarea-centered" style="width: 100%; padding-bottom: 5px !important;padding-top: 4px !important;" id="notesBox" name="notes"></textarea>
                            </div>
                        </div>  
                        
                        <script>
                            const textarea = document.getElementById("notesBox");

                            // Create a function to force height with !important via CSS
                            function forceImportantHeight(heightValue) {
                                // Remove existing dynamic style if any
                                const existing = document.getElementById("textareaImportantHeight");
                                if (existing) existing.remove();

                                // Inject new style with !important
                                const style = document.createElement("style");
                                style.id = "textareaImportantHeight";
                                style.innerHTML = `#myModalnotes .form-control#notesBox { height: ${heightValue} !important; }`;
                                document.head.appendChild(style);
                            }

                            // Observe style attribute changes (i.e., inline style)
                            const observer = new MutationObserver((mutations) => {
                                mutations.forEach((mutation) => {
                                    if (mutation.attributeName === "style") {
                                        const newHeight = textarea.style.height;
                                        if (newHeight) {
                                            forceImportantHeight(newHeight);
                                        }
                                    }
                                });
                            });

// Start observing the textarea for style changes
observer.observe(textarea, { attributes: true });
</script>
                    </div>
                </div>
                <div class="modal-footer"style="padding-top: 0;border: none;">
                    <div class="btn-box col-xs-12" style="margin-top: 0;" >
                        <ul style="margin-top: 0;">
                            <li>
                                <input class="btn_new_save" id="recInsert2" type="submit" name="submit" value="Save" style="padding: 0px !important;width:78px !important;height:26px !important;border: 0.6px solid #0F2A70;background: #1885f2;display: block;border-radius: 7px !important;width: 100%;font-size: 16px;font-weight: bold;color: #fff;padding: 6px 0;margin-bottom: 0px;text-align: center;">
                            </li>
                            <li>
                                <a class="btn_new_cancel" data-dismiss="modal" style="border: 0.6px solid #734848;background: #c10b29;display: block;border-radius: 7px !important;width: 100%;font-size: 16px;font-weight: bold;color: #fff;padding: 6px 0;margin-bottom: 0px;text-align: center;">Cancel</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!--FAQ popup-->
<!-- Task Modal Start-->
<div id="mytask1" class="modal fade" role="dialog">
    <div class="modal-dialog" style="max-width:1110px !important;width: 1110px !important;">
        <form method="post" action="" class="form-horizontal" enctype="multipart/form-data">

            <!-- Modal content-->
            <div class="modal-content" style="max-width:1110px !important;">
                <div class="modal-header icon-header" style="">
                    <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title"> Task</h4>
                </div>
                <div class="modal-body" style="display: block!important">
                    <div>
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered" id="tasktable" style="margin-bottom: 0;">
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

                                    <td>@if($com->created_at!='') {!! date('m/d/Y',strtotime($com->created_at)) !!} <br> {{$com->time}}@endif</td>
                                        <td style="background-color:{{$class}};" >{{$com->priority}}</td>
                                        <!-- <td>@if($com->admin_id) Admin @endif</td> -->
                                        <td>@foreach($empfsc as $com2) @if($com->employeeid==$com2->id) {{ucwords($com2->fname)}} {{ucwords($com2->mname)}} {{ucwords($com2->lname)}} @endif @endforeach</td>
                                        <?php $insurancecompany = DB::table('insurancecompany')->where('id', $com->insurance_company)->first();
                                            $agent = DB::table('agents')->where('id', $com->insurance_company)->first();
                                            $member = DB::table('customers')->where('id', $com->insurance_company)->first(); ?>
                                        <td>
                                            @if ($com->whone == 'Insurance Company') 
                                            @if (!is_null($insurancecompany))
                                                <a href="{{ url('employee/insurancecompany/' . $insurancecompany->id . '/edit') }}">
                                                    {{ $insurancecompany->insuranceid ?? '' }} <br> Insurance Company  <br>
                                                    ({{ $insurancecompany->company_name ?? '' }})
                                                </a>
                                            @endif

                                                @elseif ($com->whone == 'Agent / Agency')
                                                @if (!is_null($agent))
                                                <a href="{{ url('employee/emplAgentedit/' . $agent->id . '') }}">
                                                {{$agent->agent_id ?? ''}} <br> Agent <br>
                                                ({{$agent->fname ?? ''}} {{$agent->lname ?? ''}})
                                                </a>
                                                @endif

                                                @elseif ($com->whone == 'Member')
                                                @if (!is_null($member))
                                                <a href="{{ url('employee/emplcustomeredit/' . $member->id . '') }}">
                                                {{$member->filename ?? ''}} <br> Member <br>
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
                                     
                                        <td style="text-align:center;" class="action-btn"><a class="btn-action btn-view-edit" style="background:white;" href="{{route('tasks.edit',$com->id)}}"><i class="fa fa-edit" style="color:#3b98c8"></i></a></td>
                                    </tr>
                                    @endforeach
                                       
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <div class="col-xs-12">
                        <div class="btn-box">
                            <ul>
                            @if($userrights->add_task===1)
                                <li><a href="{{url('employee/tasks/create')}}" class="btn btn-warning">New Task</a></li>
                                @else
                                <li><a href="#"  data-toggle="modal" data-target="#UserrightsModal" class="btn btn-warning">New Task</a></li>
                                @endif
                                <li><button type="button" class="btn_new_cancel" data-dismiss="modal">Cancel</button></li>
                                @if($userrights->view_task===1)
                                <li><a href="{{url('employee/tasks')}}" class="btn btn-" style="background-color:  #204d74 !important;color: #fff !important;">Task List</a></li>
                                @else
                                   <li><a href=""  data-toggle="modal" data-target="#UserrightsModal" class="btn btn-" style="background-color:  #204d74 !important;color: #fff !important;">Task List</a></li>
                                @endif
                            </ul>
                        </div>
                    </div>
                    <!-- <div class="col-md-12 pull-right" style="padding-left:6px; margin-top:3px; padding-right:0px; text-align:center;">
                        <div style="">
                            <a href="{{url('employee/tasks/create')}}" class="btn btn-warning">New Task</a>&nbsp;&nbsp;&nbsp;
                            <a href="{{url('employee/tasks')}}" class="btn btn-" style="background-color: #204d74 !important;color: #fff !important;padding: 7px !important;/* border: 1px solid #000; */">Task List</a>&nbsp;&nbsp;&nbsp;
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                    </div> -->
                </div>
            </div>
        </form>
    </div>
</div>
<!-- Task Modal End-->
<!-- FAQ popup  -->

<div id="myfaq" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <form method="post" action="" class="form-horizontal" enctype="multipart/form-data" id="noteforms">
            {{csrf_field()}}
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header" style="">
                    <h3 class="modal-title"><b>Frequently Asked Questions</b> </h3>
                    <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body" style="width: 100%;">
                    <div class="form-group  col-md-12">
                        <div class="row note">
                            <label class="control-label col-md-2 text-right" style=""><strong>Search:</strong></label>
                            <div class="col-md-8" style="">
                                <input type="text" class="form-control" name="notes" id="Billing_id" style="height: auto;" placeholder="Notes">
                            </div>
                            <div class="col-md-1" style="">
                                <button type="button" id="okButton" class="btn btn-primary">OK</button>
                            </div>
                        </div>
                    </div>
                    <div class="form-group col-md-12">
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered" id="examplebilling">
                                <thead>
                                    <tr>
                                        <th>Question</th>
                                        <th>Answer</th>
                                    </tr>
                                </thead>
                                <tbody class="showstopclient">
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Task Modal Start-->

<div id="modalComplaint" class="modal fade" role="dialog">
   <div class="modal-dialog" style="max-width:700px; width:100%;">
      <form method="post" action="" class="form-horizontal" >
         <div class="modal-content">
            <div class="modal-header" style="">
               <h4 class="modal-title" style="font-weight:700;">Complaint</h4>
               <button type="button" class="close close-btn" data-dismiss="modal">×</button>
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
                        <a href="{{ url('employee/empcomplaint') }}" class="taskList">Complaint List</a>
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

<!-- Task Modal End-->



<script>
$(document).ready(function() {

});
</script>
<!-- note add -->
<script>
$('.filterwithwhomnote').on('change', function () {
 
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
     url: "{{ route('empgetwithwhomheadernote') }}",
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
                     iconUrl = `{{ url('employee/emplAgentedit') }}/${item.agent_id}?tab=2`;
                 }else if(type=="Insurance Company")
                 {
 
                    var fullName = (item.ins_name || "");
                     fullName = fullName.trim();
                 }
                 else if(type=="Member")
                 {
 
                    var fullName = (item.nametype || "") + " " + (item.first_name || "") + " " + (item.middle_name || "") + " " + (item.last_name || "");
                     fullName = fullName.trim();
                     iconUrl = `{{ url('employee/employeecustomer') }}/${item.customerid}edit?tab=3`;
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
                                    <img src="{{ asset('storage/insuranceCompanylogo/Conv.png') }}" style="height: 20px;">
                                </a>
                            </div>
                        `);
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

<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.js"></script>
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
                /* notesrelatedcat: {
                    required: true,
                } */
            },
            messages: {
                conrelatedname: {
                    required: "This field is required.",
                },
                type_user: {
                    required: "This field is required.",
                },
                insurancecompanyid: {
                    required: "This field is required.",
                },
                employeeuserid: {
                    required: "This field is required.",
                },
                customerid: {
                    required: "This field is required.",
                },
                agentbrokerid: {
                    required: "This field is required.",
                },
               /*  notesrelatedcat: {
                    required: "This field is required.",
                }, */
            },
        });
    });
</script>

<!--Minus Notes value Model End-->
<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
        }
    });




    $('#notesrelated').click(function() { //alert();
        var newopt2 = $('#newnotesrelated').val();

        if (newopt2 == '') {
            alert('Please enter something!');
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
                url: "{{route('notesrelated.notesrelateds')}}",
                dataType: "json",
                data: $('#ajax2').serialize(),
                success: function(data) {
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
                //error: function(data) {
                    //alert("Already Exists!")
                //}
            });
        }
        $('#basicExampleModalNotes').modal('hide');
    });





    $('#addrelatedname').click(function() {

        var newopt = $('#newrelatednames').val();

        if (newopt == '') {
            alert('Please enter something!');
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
            url: "{{route('relatednamesemp')}}",
            dataType: "json",
            data: {
                    '_token': $('input[name=_token]').val(),
                    'newopt': newopt
                },
            success: function(data) {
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
            //error: function(data) {
                //alert("Already Exists!");
            //}
        });


        $('#basicExampleModal').modal('hide');
    });
</script>
<script>
    /*function load_unseen_notification() {
        $.ajax({
            url: "{{ url('employee/ajax_fetch_notification_data1') }}",
            method: "get",
            dataType: "json",
            success: function(data) {
                data.forEach(function(element) {
                    if (element.push_notification_count > 0) {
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

    $('.close-btn').click(function(e) {

$('.close-modal').hide();
e.preventDefault();
});  */
    

$(document).on('click', '.modalsubjects', function() {
        $.ajax({
            url: "{{ route('employee.minus-notes') }}",
            type: 'get',
            dataType: "html",
            success: function(response) {
                $('#minus-notes-model-body').html(response);
                // Display Modal
                $('#basicExampleModal4').modal('show');
            }
        });
    });
    
    $(document).on('click', '.modalConveration', function() {
        $.ajax({
            url: "{{ route('employee.minus-converation') }}",
            type: 'get',
            dataType: "html",
            success: function(response) {
                // Add response in Modal body
                $('#minus-converation-model-body').html(response);

                // Display Modal
                $('#basicExampleModal3').modal('show');
            },
            error: function(xhr, status, error) {
                console.error("AJAX request failed:", status, error);
            }
        });
    }); 
</script>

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
</script>
<script>
    $(document).ready(function() {
        $('.select2').select2({
            placeholder: "Select a customer",
            allowClear: true // Allows the user to clear their selection
        });
    });
    </script>
<script>

    $('#notetype_user').on('change', function() {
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
    } else {
         var cid ='';
    }
    $.ajax({
        type: "POST",
        url: "{{ route('empgetwithwhomheader') }}",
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
                        iconUrl = `{{ url('employee/emplAgentedit') }}/${item.agent_id}?tab=2`;
                    }else if(type=="Insurance Company")
                    {
    
                       var fullName = (item.ins_name || "");
                        fullName = fullName.trim();
                    }
                    else if(type=="Member")
                    {
    
                       var fullName = (item.nametype || "") + " " + (item.first_name || "") + " " + (item.middle_name || "") + " " + (item.last_name || "");
                        fullName = fullName.trim();
                        iconUrl = `{{ url('employee/employeecustomer') }}/${item.customerid}?/edit?tab=3`;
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
                                    <img src="{{ asset('storage/insuranceCompanylogo/Conv.png') }}" style="height: 20px;">
                                </a>
                            </div>
                        `);
                    }
                });
            }
        }
    });
});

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
                if (data.type == 'Insurance Company' || data.type == 'Insurance Company Broker' || data.type == 'Insurance Company Wholesaler') {
                    document.getElementById("modal_entityids").value = data.fname;
                    document.getElementById("modal_names").value = data.unique_id;
                } else if (data.type == 'Commercial' || data.type == 'Residential') {
                    document.getElementById("modal_entityids").value = data.unique_id;
                    var nametype = data.nametype.charAt(0).toUpperCase() + data.nametype.slice(1);
                    document.getElementById("modal_names").value = nametype + " " + data.fname + " " + data.mname + " " + data.lname;
                } else if (data.usertype == 'Agency') {
                    document.getElementById("modal_entityids").value = data.unique_id;
                    document.getElementById("modal_names").value = data.company_name;
                } else {
                    document.getElementById("modal_entityids").value = data.unique_id;
                    document.getElementById("modal_names").value = data.fname + " " + data.mname + " " + data.lname;
                }
                document.getElementById("modal_telephones").value = data.telephone1;
                document.getElementById("modal_teltype").value = data.telephone1type;
                document.getElementById("modal_exts").value = data.telephone1ext;
                document.getElementById("modal_telephonesNo2").value = data.telephone2;
                document.getElementById("modal_teltype2").value = data.telephone2ext;
                document.getElementById("modal_extss").value = data.telephone2ext;
                document.getElementById("modal_emails").value = data.email;
                $("#modal_pull_right").text(data.type);
                if (data.type == 'Insurance Company' || data.type == 'Insurance Company Broker' || data.type == 'Insurance Company Wholesaler') {
                    $("#modal_pull_left").text(data.unique_id);
                    $("#modal_center").text(data.fname + " " + data.lname);
                }
                if (data.type == 'Commercial' || data.type == 'Residential') {
                    $("#modal_pull_right").text('Quote');
                    $("#modal_pull_left").text(data.unique_id);
                    var nametype = data.nametype.charAt(0).toUpperCase() + data.nametype.slice(1);
                    $("#modal_center").text(nametype + " " + data.fname + " " + data.mname + " " + data.lname);
                    $('#modal_center').attr('style', 'margin:0px');
                }
                if (data.usertype == 'Agency') {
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
                if (data.usertype == 'Agent') {
                    $("#modal_pull_right").text(data.usertype);
                    $("#modal_pull_left").text(data.unique_id);
                    $("#modal_center").text(data.fname + " " + data.lname);
                    document.getElementById("modal_telephones").value = data.basic_telephone1;
                    document.getElementById("modal_teltype").value = data.basic_telephone_type1;
                    document.getElementById("modal_exts").value = data.basic_ext1;
                    document.getElementById("modal_telephonesNo2").value = data.basic_telephone2;
                    document.getElementById("modal_teltype2").value = data.basic_telephone_type2;
                    document.getElementById("modal_extss").value = data.basic_ext2;
                    document.getElementById("modal_emails").value = data.basic_email;
                }
                if (data.type == 'Employee') {
                    $("#modal_pull_left").text(data.unique_id);
                    $("#modal_center").text(data.fname + " " + data.mname + " " + data.lname);
                    document.getElementById("modal_telephones").value = data.telephone1;
                    document.getElementById("modal_teltype").value = data.telephone1type;
                    document.getElementById("modal_exts").value = data.telephone1ext;
                    document.getElementById("modal_telephonesNo2").value = data.telephone2;
                    document.getElementById("modal_teltype2").value = data.telephone2type;
                    document.getElementById("modal_extss").value = data.telephone2ext;
                    document.getElementById("modal_emails").value = data.email;
                }
                if (data.type == 'Member') {
                    $("#modal_pull_left").text(data.unique_id);
                    $("#modal_center").text(data.fname + " " + data.lname);
                }
                if (data.type == 'Employee' || data.type == 'User') {
                    var url = '{{route("employee.edit",":id")}}';
                    url = url.replace(':id', data.id);
                    $(".modalEdit").attr("href", url);
                    $('#myTab a[href="#home"]').tab('show');

                }
                if (data.type == 'Member') {
                    var url = '{{route("empcustomeredit",":id")}}';
                    url = url.replace(':id', data.id);
                    $(".modalEdit").attr("href", url);
                }
                if (data.usertype == 'Agent' || data.usertype == 'Agency') {
                    var url = '{{route("emplAgentedit",":id")}}';
                    url = url.replace(':id', data.id);
                    $(".modalEdit").attr("href", url);
                }
                if (data.type == 'Insurance Company' || data.type == 'Insurance Company Broker' || data.type == 'Insurance Company Wholesaler') {
                    var url = '{{route("insurancecompany.edit",":id")}}';
                    url = url.replace(':id', data.id);
                    $(".modalEdit").attr("href", url);
                }
                if (data.type == 'Commercial' || data.type == 'Residential') {
                    var url = '{{route("quote.edit",":id")}}';
                    url = url.replace(':id', data.id);
                    $(".modalEdit").attr("href", url);
                }
                if (data.type == 'Bank') {
                    var url = '{{route("empbank.edit",":id")}}';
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
    
    $('#reset').click(function(e) {

        $('#searchName').val('');
        $('#searchList').empty();
    });
</script>
<script>
    $(document).on('click', '.deleterelated2', function() {
        var id = $(this).attr('id');
        var name = $(this).attr('data-name');
        if (confirm("Are you sure you want to Delete this data?")) {
            $.ajax({
                url: "{{route('removerelated.removerelated1')}}",
                mehtod: "get",
                data: {
                    id: id
                },
                success: function(data) {
                    alert(data);
                    if (data == 'Data Deleted') {
                        $('#basicExampleModal3').modal('hide');
                        $("#conrelatednames option[value='" + name + "']").detach();
                        $("#conrelatedname_edit_conversation option[value='" + name + "']").detach();
                    }

                }
            })
        } else {
            return false;
        }
    });

    $(document).on('click', '.deletenotes2', function() {
        var id = $(this).attr('id'); //alert();
        var name = $(this).attr('data-name');
        if (confirm("Are you sure you want to Delete this data?")) {
            $.ajax({
                url: "{{route('removenote.removenotes3')}}",
                mehtod: "get",
                data: {
                    id: id
                },
                success: function(data) {
                    alert(data);
                    if (data == 'Data Deleted') {
                        $('#basicExampleModal4').modal('hide');
                        $("#notesrelatedname option[value='" + name + "']").detach();
                        $("#note_relatedname_edit option[value='" + name + "']").detach();
                    }

                }
            })
        } else {
            return false;
        }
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
<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-Token': $('input[name="_token"]').val()
        }
    });
    $("#Billing_id").change(function() {
        var notes = $('#Billing_id').val();
        $.ajax({
            type: "post",
            url: "{!!route('getfaq')!!}",
            dataType: "json",
            data: 'notes=' + notes,
            success: function(response) {
                console.log(response);
                $('.showstopclient').html(response.result);
            }
        });
    });
    $('#checkallvalue').change(function() {

        var newrate = $('#checkallvalue').val();

        if (newrate != null) {
            $('.selectallvalue').filter(':checkbox').prop('checked', this.checked);
        }
    });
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
      $('#notesrelatedname').change(function(e) {
        $('.purchase_estimate_date-asterisknotesrelatedname').hide();
    });
       $('#noteemployeeuserid').change(function(e) {
        $('.purchase_estimate_date-asterisknoteemployeeuserid').hide();
    });
        $('#noteinsurancecompany').change(function(e) {
        $('.purchase_estimate_date-asterisknoteinsurancecompany').hide();
    });
         $('#notecustomername').change(function(e) {
        $('.purchase_estimate_date-asterisknotecustomername').hide();
    });
          $('#noteagentagency').change(function(e) {
        $('.purchase_estimate_date-asterisknoteagentagency').hide(); 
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
        var table = $('#tasktable').DataTable( {  
        dom: 'frtip',
        "oLanguage": { "sSearch": "Search" },
        "columnDefs": [ {
            "searchable": true,
            "orderable": true,
            "targets": [1,2,3,4]
        },
        {
            "searchable": false,
            "orderable": false,
            "targets": [0,5]
        }
     ],
        
    } );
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
                        $('#personalstatus').val('Appointed');
                        $('#personalstatus').css('background-color', '#00ff2a'); // Set background color to green
                        $('#personalstatus').css('color', 'white'); // Set text color to white for better readability
                    }else if (data.adminstatus == 'Otw_Appointed') {
                        $('#personalstatus').val('OTW Appointed');
                        $('#personalstatus').css('background-color', '#63dada'); // Set background color to light blue
                        $('#personalstatus').css('color', 'black'); // Set text color to black
                    } else if (data.adminstatus == 'Only Through Wholesaler') {
                        $('#personalstatus').val('Only Through Wholesaler');
                        $('#personalstatus').css('background-color', '#e6b6ff'); // Set background color to light blue
                        $('#personalstatus').css('color', 'black'); // Set text color to black
                    } else {
                        $('#personalstatus').val('Red');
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
                        $('#personalstatus').val('Appointed');
                        $('#personalstatus').css('background-color', '#00ff2a'); // Set background color to green
                        $('#personalstatus').css('color', 'black'); // Set text color to white for better readability
                    } else if (data.adminstatus == 'Only Through Wholesaler') {
                        $('#personalstatus').val('Only Through Wholesaler');
                        $('#personalstatus').css('background-color', '#e6b6ff'); // Set background color to light blue
                        $('#personalstatus').css('color', 'black'); // Set text color to black
                    }else if (data.adminstatus == 'Otw_Appointed') {
                        $('#personalstatus').val('OTW Appointed');
                        $('#personalstatus').css('background-color', '#63dada'); // Set background color to light blue
                        $('#personalstatus').css('color', 'black'); // Set text color to black
                    } else {
                        $('#personalstatus').val('Red');
                        $('#personalstatus').css('background-color', 'red'); // Default background color to red
                        $('#personalstatus').css('color', 'white'); // Text color for readability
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
                        $('#personalstatus').css('background-color', 'green'); // Set background color to green
                        $('#personalstatus').css('color', 'white'); // Set text color to white for better readability
                    } else {
                        $('#personalstatus').val('Inactive');
                        $('#personalstatus').css('background-color', 'red'); // Set background color to red
                        $('#personalstatus').css('color', 'white'); // Set text color to white for better readability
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
                    } 
                    else if (data.status == 2) {
                        $('#personalstatus').val('Hold');
                        $('#personalstatus').css('background-color', ' #7C7CFF'); // Set background color to green
                        $('#personalstatus').css('color', 'black'); // Set text color to white for better readability
                    }else {
                        $('#personalstatus').val('Inactive');
                        $('#personalstatus').css('background-color', 'red'); // Set background color to red
                        $('#personalstatus').css('color', 'white'); // Set text color to white for better readability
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
                    } 
                    else if (data.status == 2) {
                        $('#personalstatus').val('Hold');
                        $('#personalstatus').css('background-color', ' #7C7CFF'); // Set background color to green
                        $('#personalstatus').css('color', 'black'); // Set text color to white for better readability
                    }else {
                        $('#personalstatus').val('Inactive');
                        $('#personalstatus').css('background-color', 'red'); // Set background color to red
                        $('#personalstatus').css('color', 'white'); // Set text color to white for better readability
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
                        $('#personalstatus').css('color', 'white'); // Set text color to white for better readability
                    }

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
                        $('#personalstatus').css('color', 'white'); // Set text color to white for better readability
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
                        $('#personalstatus').css('background-color', '#00ff2a'); 
                        $('#personalstatus').css('color', 'black'); 
                    }
                     else {
                        $('#personalstatus').val('Inactive');
                        $('#personalstatus').css('background-color', 'red'); 
                        $('#personalstatus').css('color', 'white'); 
                    }
                }
                if (data.type == 'Customer') {
                    var url = '{{route("empcustomeredit",":id")}}';
                    url = url.replace(':id', data.id);
                    $(".modalEdit").attr("href", url);
                }
                if (data.usertype == 'Agent' || data.usertype == 'Agency') {
                    var url = '{{route("emplAgentedit",":id")}}';
                    url = url.replace(':id', data.id);
                    $(".modalEdit").attr("href", url);
                }
                if (data.type == 'Insurance Company' || data.type == 'Insurance Company Broker' || data.type == 'Insurance Company Wholesaler') {
                    var url = '{{route("insurancecompany.edit",":id")}}';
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
                        $('#personalstatus').val('Appointed');
                        $('#personalstatus').css('background-color', '#00ff2a'); // Set background color to green
                        $('#personalstatus').css('color', 'black'); // Set text color to white for better readability
                    } else if (data.adminstatus == 'Only Through Wholesaler') {
                        $('#personalstatus').val('Only Through Wholesaler');
                        $('#personalstatus').css('background-color', '#e6b6ff'); // Set background color to light blue
                        $('#personalstatus').css('color', 'black'); // Set text color to black
                    }else if (data.adminstatus == 'Otw_Appointed') {
                        $('#personalstatus').val('OTW Appointed');
                        $('#personalstatus').css('background-color', '#63dada'); // Set background color to light blue
                        $('#personalstatus').css('color', 'black'); // Set text color to black
                    } else {
                        $('#personalstatus').val('Red');
                        $('#personalstatus').css('background-color', 'red'); // Default background color to red
                        $('#personalstatus').css('color', 'white'); // Text color for readability
                    }
                }
                if (data.type == 'Commercial' || data.type == 'Residential') {
                    var url = '{{route("quote.edit",":id")}}';
                    url = url.replace(':id', data.id);
                    $(".modalEdit").attr("href", url);
                    $('.personalstatus').hide();
                }
                if (data.type == 'Bank') {
                    var url = '{{route("empbank.edit",":id")}}';
                    url = url.replace(':id', data.id);
                    $(".modalEdit").attr("href", url);
                    modal_pull_right = "Bank";
                    modal_pull_left = data.routingnumber;
                    modal_center = data.bankname;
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
