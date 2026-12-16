@extends('employee.employeelayouts.app')

@section('main-content')
@php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
@endphp
<style>

.modal-footer .btn {
    border: 1px solid #333;
    font-size: 15px !important;
    font-weight: 700;
    line-height: 0.428571;
    padding: 6px 12px;
}

.panel-title > a {
    display: block;
    font-size: 18px;
    color: #000000;
    padding: 15px;
    text-decoration: none;
    /* margin-right: 780px; */
    text-align: left;
}

#accordion .panel .panel-heading .panel-title {
    background: #ffffff;
    border: 1px solid #29abe2;
}

    /* Centering everything */
.start-btns,.starts-btn,.btn_stop {width: 78px;    height: 26px;    line-height: 1;    border-radius: 7px;    padding: 5px 0;}
.hover-effect:hover {
    color: #dd4b39 !important;
}
.box1 h3, .box2 h3 {
	font-size: 16px !important;
}
.modal-header .modal-title {
	text-align: center !important;
	padding: 0 10px;
}
.hover-effect {
    color: #dd4b39 !important;
}
.afternone:after{display: none !important}
div#sos_table_filter {
   margin-top: -34px !important;
   margin-left: 1000px !important;
   
}
.select2-container{
    width: 423px !important;
}
#sos_reminder_table_filter {
	/* display: none !important; */
	padding-top: 0;
	padding-left: 0;
	float: right;
	position: unset !important;
	margin-top: -35px;
	margin-left: 0 !important;
	margin-right: 85px;
}
/* .dataTables_filter{

    position: absolute!important;

    margin-top: -50PX!important;

    margin-left: -90%!important;

 } */
 #sos_notifivation_table_filter.dataTables_filter {
	padding-top: 0 !important;
	padding-left: 0 !important;
	float: right;
	position: unset !important;
	margin-top: -35px !important;
	margin-left: 0 !important;
	margin-right: 85px;
}
    .warningmonth {background: #0b83f4;  line-height: 33px;  padding: 2px 11px;  border-radius: 6px;  color: #fff !important;}
      .warningAnnually {    background: #0d4680;    line-height: 33px;  padding: 2px 11px;  border-radius: 6px; color: #fff !important;}
    /* #fat-menu {background: #0380c9 !important;
} */
.modal-header .close {
	margin-top: 0% !important;
	float: right;
	opacity: 1;
    margin-right: 0px;
}
.reponsive form {
	display: flex;
	flex-direction: row;
	justify-content: space-between;
}
.reponsive form #employeeid {
	max-width: 220px;
	margin-right: 5px;
}
.reponsive form .btn.btn-primary.fsc-form-submit {
	padding: 4px !important;
}
#sos_notifivation_table_info {
	text-align: left !important;
}
.accordion__answer{

    background:#fff;

}

.box1 h3{

    font-size: 16px !important;

}



    .alphabet {

        background: #269ef3;

        color: #fff;

        padding: 2px 7px;

        font-weight: bold;

    }

    .gif{width: 50px;position: absolute;top: -14px;left: 7px;}

    .modal-body{width: 100%;}



    #mytask1 .panel.panel-default .panel-heading h4 {

        font-size: 16px!important;

        padding: 5px 5px 3px 5px !important;

        border: 2px solid #269ef3!important;

        background: #ffffff;

        color: #005ed2;

    }

    .ac_name_first {

        width: 100% !important;

        padding: 8px 10px;

        font-weight: bold;

    }

    #mytask1 i.more-less {

        float: right;

        padding: 8px;

        color: #005ed2;

    }

    .countbox {

        background: none!important;

        border: 1px solid #ffffff!important;

        /* float: left!important; */

        color: #ffffff !important;

    }
    .d-flexAll {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        align-items: center;
    }
    div.dataTables_wrapper div.dataTables_filter input {
        margin-left: 7px;
        display: inline-block;
        width: 80%;
    }
    div.dt-buttons {
        float: right;
    }
    #example39_filter.dataTables_filter,
    #sos_table_filter.dataTables_filter {
        padding-top: 0 !important;
        padding-left: 0 !important;
        float: right;
        position: unset !important;
        margin-top: -35px !important;
        margin-left: 0 !important;
        margin-right: 85px;
    }
    #sos_table_info {
        text-align: left !important;
        display: inline-block;
    }
    #example39_info {
        display: inline-block;
    }
    #sos_reminder_table_info {
        display: inline-block;
    }
    div.dataTables_wrapper div.dataTables_paginate {
        float: right;
    }
    .panel-title a.collapsed .glyphicon-minus {

        display: none;

    }

    .panel-title a .glyphicon-minus {

        display: block;

    }

    .panel-title a.collapsed .glyphicon-plus {

        display: block;

    }

    .panel-title a .glyphicon-plus {

        display: none;

    }

    .Branch {width: 100%;margin: 0px 0 20px 0;text-align: center;background: #428bca;border-top-left-radius: 5px;border-top-right-radius: 5px;padding: 5px;}

    .Branch h1{padding: 0px;margin: 0px 0 0 0;color: #fff;font-size: 24px;}



    @charset "utf-8";

    .lunch-clock-time-head {width: 100%;float: left;background: #286DB5;}   

    .btn.focus, .btn:focus, .btn:hover {color: #1a1a1a;text-decoration: none;transition: 0.3s;}

    .lunch-clock-time {

       width: 100%;

       float: left;

       background: #4a95e4;

       padding: 10px 10px;

       text-align: center;

   }

   .btn-danger{

       border:1px solid #222;

   }

   .btn-danger {
    border-radius: 0px;
    font-size: 16px;
    font-weight: bold;
    color: #111;
    background:rgb(214, 10, 10) !important;
    margin-bottom: 4px;
    text-align: center;
    border-top: 1px solid #be5d09 !important;
    border-left: 1px solid #be5d09 !important;
    border-right: 1px solid #be5d09 !important;
    border-bottom: 2px solid #be5d09 !important;
}

   .btn-success{

    border:1px solid #222;

}
.col-md-1.cs1 label {
	margin-right: 0 !important;
}
center {
	display: flex;
	justify-content: center;
	flex-wrap: wrap;
}
.input-group {

    position: relative;

    display: inline;

    border-collapse: separate;

}

.page-title{

 box-shadow: 0 1px 2px rgba(0,0,0,.1) !important;

}

.lunch-clock-time-head h2 {

   font-size: 18px;

   color: #fff;

   box-shadow: -1px 4px 8px rgba(0, 0, 0, 0.1);

   margin: 0;

   padding: 12px 0;

   text-align: center;

}

.lunch-clock-time-text {

   width: 100%;

   float: left;

}

.lunch-clock-schedule {

   width: 100%;

   float: left;

   background: #FFF;

   padding: 6px 10px;

   margin: 14px 0;

}
.select2-selection.select2-selection--single {
    padding: 0;
    padding-left: 10px;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
	color: #444;
	line-height: 32px;
}
.lunch-clock-schedule h3 {

   font-size: 16px;

   color: #4b77be;

   line-height: 24px;

   margin: 5px 0 10px 0;

   text-align: center;

}

.lunch-clock-schedule-left {

   width: 50%;

   float: left;

}

.info-box{

   border-radius: 10px;

}
.modal-title {
	position: relative;
}
/* .modal-content {
	width: 80%;
	margin: 0 auto;
} */

.lunch-clock-time p {

   font-size: 15px;

   line-height: 28px;

   text-align: center;

   margin: 4px 0;

}

.lunch-clock-schedule-right {

   width: 50%;

   float: left;

}

.lunch-clock-time-buttons {

   width: 100%;

   float: left;

}

.lunch-clock-time-buttons {

   width: 100%;

   float: left;

}

.lunch-clock-time-buttons button:disabled {

   display: none;

}

.lunch-clock-time-buttons button {

   width: 150px;

   margin: 0 10px 0 0;

   padding: 6px 0 !important;

   font-size: 15px;

   color: #fff;

   text-transform: uppercase;

}

.lunch-clock-time-buttons button.lun-btn-out {

   background: #e61212;

}

.lunch-clock-time-buttons button.note-btn {

   background: #e4914a;

   margin: 10px 0;

}

.lunch-clock-time-buttons button {

   width: 150px;

   margin: 0 10px 0 0;

   padding: 6px 0 !important;

   font-size: 15px;

   color: #fff;

   text-transform: uppercase;

}

.lunch-clock-time-buttons button {

   width: 132px;

   margin: 0 10px 0 0;

   padding: 6px 0 !important;

   font-size: 15px;

   color: #fff;

   text-transform: uppercase;

}

.lunch-clock-time-buttons button.lun-btn-in {

   background: #0ba20b;

}

.icon-btn {

   width: 100%;

}

.week{ display:none}

.info-box-content{

    color:#fff !important;

}

.table-bordered {
    border: 1px solid #ddd;
}
.panel .panel-body {

    padding-top: 7px !important;

    padding-bottom: 7px !important;

}

    .gif{width: 70px;position: absolute;top: -14px;}

    .main{padding-top:68px!important;}

    .dashbaordheader{padding:5px 11px 5px!important; background:#d2ebf5!important;}

    .dashbaordheader h1{margin:0px!important; text-align:center; width:72%;}

    .content-header a {

    border: 2px solid #2fa6f2!important;

}

.modal-header {

    background: #96cbea;

    color: #000;

    border-bottom: 2px solid #062492!important;

}

.modal-header .modal-title {

    text-align: center!important;

}

.modal-title {

    margin: 0;

    line-height: 1.42857143;

}

textarea.form-control {

    height: auto;

    padding: 4px 10px;

}

/* .btn_new_save {

    display: block;

    width: 100%;

    font-size: 16px;

    font-weight: bold;

    color: #FFF;

    padding: 8px 0;

    background: linear-gradient(-180deg, #a3dff3, #286db5);

    margin-bottom: 20px;

    text-align: center;

    border-top: 1px solid #286db5;

    border-left: 1px solid #286db5;

    border-right: 1px solid #286db5;

    border-bottom: 2px solid #286db5;

} */

/* .btn_new_cancel {

    display: block;

    width: 100%;

    font-size: 16px;

    font-weight: bold;

    color: #FFF;

    padding: 8px 0;

    background: linear-gradient(-180deg, #e78585, #b38e08);

    margin-bottom: 20px;

    text-align: center;

    border-top: 1px solid #545454;

    border-left: 1px solid #545454;

    border-right: 1px solid #545454;

    border-bottom: 2px solid #545454;

} */

.content-header>h1 {

    margin: 0;

    font-size: 24px;

}

h1, h2, h3, h4, h5, h6, .h1, .h2, .h3, .h4, .h5, .h6 {

    font-family: 'Source Sans Pro',sans-serif;

}

.content-header {

    background: #fafbfc!important;

    color: #6c757d!important;

        padding-top: 10px !important;

    padding-bottom: 10px !important;

    text-align: center !important;

}

.dashbaordheader h1{

    width:100% !important;

}

.mt-60px {

    margin-top: 35px;

}

.color1 {

    background: #fff;

}

.metric .icon {

    margin: 0px;

    padding: 10px;

}

.metric .icon {

    display: block;

    width: 100%;

    margin: 0px auto;

    text-align: center;

}

.md-g {

    background: #13ad3a;

    BORDER: 1px solid #d5d5d5;

}

.md-card-header {

    margin: -45px 0px 0;

    padding: 5px;

    border-radius: 5px;

}

.box-title {

    color: #fff;

    font-weight: bold;

    font-size: 15px;

    padding: 0;

    text-align: center;

}



element.style {

}

.metric li a span.number {

    width: 40px;

}

.metric li a span.number {

    display: inline-block;

    width: 30px;

    font-size: 16px;

    color: #FFF;

    background: rgba(0, 0, 0, 0.50);

    text-align: center;

    padding: 4px 0;

    margin-right: 5px;

}

.metric li a span.number {

    display: inline-block;

    width: 40px;

    font-size: 16px;

    color: #FFF;

    background: rgba(0, 0, 0, 0.50);

    text-align: center;

    padding: 4px 0;

    margin-right: 10px;

}

.color1 .number {

    background: #16ad68 !important;

}

.bg_card_g {

    background: #fff;

    clear: both;

    margin-bottom:0px !Important;

}

.metric li a {

    margin: 0px !important;

    background: none !important;

    border: 1px solid #e5e5e5;

}

.title {

    color: #999 !important;

}

.color2 {

    background: #66b5d6;

}

.md-b {

    background: #35659b;

    BORDER: 1px solid #d5d5d5;

}

.md-card-header {

    margin: -45px 0px 0;

    padding: 5px;

    border-radius: 5px;

}

.metric .icon img {

    width: 60px;

    display: inline-block;

    background: #FFF;

    border-radius: 50px;

}

.md-r {

    background: #006368;

    BORDER: 1px solid #d5d5d5;

}



.md-card-header {

    margin: -45px 0px 0;

    padding: 5px;

    border-radius: 5px;

}

.md-y {

    background: #ffca24de;

    BORDER: 1px solid #d5d5d5;

}

.md-card-header {

    margin: -45px 0px 0;

    padding: 5px;

    border-radius: 5px;

}

.bg_card_b {

    background: #fff;

    clear: both;

     margin-bottom:0px !Important;

}

.bg_card_c {

    background: #fff;

    clear: both;

     margin-bottom:0px !Important;

}

.bg_card_d {

    background: #fff;

    clear: both;

     margin-bottom:0px !Important;

}

.color2 .number {

    background: rgb(33 110 197) !important;

}

.color3 .number {

    background: rgb(24 135 141) !important;

}

.color4 .number {

    background: rgb(219 177 48) !important;

}

.panel .panel-body{min-height: 0px;}

.panel .panel-heading {
    background: #ffffff !important;
    color: #6c757d !important;
    padding: 11px !important;
}

.panel {margin-bottom: 10px !important;}
.panel .panel-body {padding: 10px !important;background-color: #fff;}
.panel .panel-heading .panel-title{color: #ffffff !important;}
.btn-info .images-img {width: 60px;}
.work-box .main-box > div > a {display: flex;align-items: center;}

.table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}
#accordion.panel-group {margin-bottom: 0px;}

div.dataTables_wrapper div.dataTables_length {display: inline-block;vertical-align: middle;padding-top: 0px;width: 25%;float: left; text-align: left;}
div.dataTables_wrapper div.dataTables_info {
    display: inline-block;
    vertical-align: middle;
    padding-top: 0px;
    width: 100%;
    text-align: center;
    margin-bottom: -39px;
}
div.dataTables_wrapper div.dataTables_paginate {margin-top: 0px;white-space: nowrap;text-align: right;}    
div.dataTables_wrapper div.dataTables_filter label { display: flex;align-items: center;}
div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
.dataTables_paginate a{display: inline-block;}
.copyright {
    margin-bottom: 0;
    text-align: right;
    font-size: 13px;
    display: none;
}


@media (max-width:1400px) {
    .metric .icon img{width: 50px;}

}

@media (max-width:1200px) {
    .panel-body.top-icon > .row > div {margin-bottom: 15px;}
    .work-box  .panel .panel-body > .row > div:not(:last-child){margin-bottom: 15px;}
}

@media (max-width: 991px) {
    div.dataTables_wrapper div.dataTables_length,div.dataTables_wrapper div.dataTables_info{width: 50%;margin-bottom: 10px;}
}


@media (max-width: 767px) {
  .modal .modal-dialog {width: 95% !important;margin-left: auto;margin-right: auto;}
}

@media (max-width:550px) {
    .work-box .main-box > div > a > div > .row:last-child {display: flex;align-items: center;}
    .work-box .main-box > div > a > .col-xs-3 {width: 25%;}
    .work-box .main-box > div > a > .col-xs-9{width: 75%;}
    .btn-info .images-img {width: 50px;}
    .md-card-header.col-xs-4 {width: 33.33333333%;}
}

@media (min-width:1200px) and (max-width: 1280px) {
    .panel-body.top-icon > .row > div {width: 50%; margin-bottom: 15px;}
}
@media (min-width: 421px) and (max-width: 768px) {
  .panel-body {margin-top: 0 !important;}
}

    @media (max-width: 1303px) {

        .panel .panel-heading h3.panel-title.panel_new2 {
            font-size: 19px !important;
        }

    }
    


.InsuranceReport {
    display: flex !important;
    flex-wrap: wrap !important;
        row-gap: 4px;
}
ul.nav.nav-tabs.nav-justified.InsuranceReport li a {
    padding: 3px 3px !important;
}

ul.nav.nav-tabs.nav-justified.InsuranceReport li {
    width: fit-content;
}

div#todays_work_info {
    position: absolute;
    width: 20%;
}

div#todays_work_paginate {
    width: 25%;
}
</style>
<!-- MAIN -->

		<div class="main">

		    <section class="content-header  dashbaordheader">

     <h1>Dashboard</h1>

    </section>
    

			<!-- MAIN CONTENT -->

			<div class="main-content">
				<div class="container-fluid">
					<!-- OVERVIEW -->
					<div class="panel-headline">
						
                        <div class="panel" style="border: 1px solid #29abe2 !important;">
                            <div class="panel-body top-icon">
                                <div class="row">

                                    <div class="col-lg-3 col-md-6 col-xs-12  mt-60px">

                                        <div class="metric color1">

                                            <span class="icon col-sm-12 form-inline" style="background:rgb(2 131 35) !important;border:1px solid #fff;">

                                        <div class="md-card-header md-g col-sm-4 col-xs-4">	

                                            <img src="{{ s3_public_url('admincss/img/DoMy-Insurance-iCON-03.png') }}" alt="">

                                        </div>

                                        

                                        <a href="{{url('/employee/employeecustomer/')}}">
                                            <div class="box-title col-sm-8">

                                            Member

                                        </div> </a>

                                        </span>
                                        <?php
                                        $comericialCount = DB::table('cust_commricial_ind')->get();
                                        $activeCountcomm = 0; 
                                        foreach ($comericialCount as $pro) {
                                            $commer = DB::table('commercial_industry')->where('comm_id',$pro->id)->orderby('id','desc')->first();
                                            $today = new \DateTime(date('m/d/Y'));
                                            $expiryDateTime = null;
                                            $diffDays = null;
                                            
                                            if (isset($commer) && is_object($commer) && !empty($commer->expiry_date)) {
                                                $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $commer->expiry_date);
                                            }
                                            
                                            // Ensure $expiryDateTime is valid before calculations
                                            if ($expiryDateTime instanceof \DateTime) {
                                                $diffDays = $today->diff($expiryDateTime)->days;
                                                $isPast = $expiryDateTime < $today;
                                            } else {
                                                $isPast = false; // Default value to prevent errors
                                            }
                                            if(isset($commer->policystatus) && $commer->policystatus == 'Cancel'){
                                                $status = 'Cancel';
                                                $color  = 'blue';
                                            } else {
                                                if(isset($expiryDateTime)){
                                                $status = $expiryDateTime < $today ? 'Expire' : 'Active';
                                                $color  = $expiryDateTime < $today ? 'red' : 'green';
                                                } else {
                                                $status = '';
                                                $color  = '';
                                                } 
                                            }
                                            if ($status === 'Active') {
                                                $activeCountcomm++;
                                            }
                                        }
                                        $bondCount = DB::table('cust_commricial_bond')->get();
                                        $activeCountbond = 0; 
                                        foreach ($bondCount as $pro) {
                                            $commer = DB::table('commercial_bond')->where('comm_id',$pro->id)->orderby('id','desc')->first();
                                            $today = new \DateTime(date('m/d/Y'));
                                            $expiryDateTime = null;
                                            $diffDays = null;
                                            
                                            if (isset($commer) && is_object($commer) && !empty($commer->expiry_date)) {
                                                $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $commer->expiry_date);
                                            }
                                            
                                            // Ensure $expiryDateTime is valid before calculations
                                            if ($expiryDateTime instanceof \DateTime) {
                                                $diffDays = $today->diff($expiryDateTime)->days;
                                                $isPast = $expiryDateTime < $today;
                                            } else {
                                                $isPast = false; // Default value to prevent errors
                                            }
                                            if(isset($commer->policystatus) && $commer->policystatus == 'Cancel'){
                                                $status = 'Cancel';
                                                $color  = 'blue';
                                            } else {
                                                if(isset($expiryDateTime)){
                                                $status = $expiryDateTime < $today ? 'Expire' : 'Active';
                                                $color  = $expiryDateTime < $today ? 'red' : 'green';
                                                } else {
                                                $status = '';
                                                $color  = '';
                                                } 
                                            }
                                            if ($status === 'Active') {
                                                $activeCountbond++;
                                            }
                                        }
                                        $healthCount = DB::table('cust_commricial_health')->get();
                                        $activeCounthealth = 0; 
                                        foreach ($healthCount as $pro) {
                                            $commer = DB::table('commercial_health')->where('comm_id',$pro->id)->orderby('id','desc')->first();
                                            $today = new \DateTime(date('m/d/Y'));
                                            $expiryDateTime = null;
                                            $diffDays = null;
                                            
                                            if (isset($commer) && is_object($commer) && !empty($commer->expiry_date)) {
                                                $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $commer->expiry_date);
                                            }
                                            
                                            // Ensure $expiryDateTime is valid before calculations
                                            if ($expiryDateTime instanceof \DateTime) {
                                                $diffDays = $today->diff($expiryDateTime)->days;
                                                $isPast = $expiryDateTime < $today;
                                            } else {
                                                $isPast = false; // Default value to prevent errors
                                            }
                                            if(isset($commer->policystatus) && $commer->policystatus == 'Cancel'){
                                                $status = 'Cancel';
                                                $color  = 'blue';
                                            } else {
                                                if(isset($expiryDateTime)){
                                                $status = $expiryDateTime < $today ? 'Expire' : 'Active';
                                                $color  = $expiryDateTime < $today ? 'red' : 'green';
                                                } else {
                                                $status = '';
                                                $color  = '';
                                                } 
                                            }
                                            if ($status === 'Active') {
                                                $activeCounthealth++;
                                            }
                                        }
                                        $lifeCount = DB::table('cust_commricial_life')->get();
                                        $activeCountlife = 0; 
                                        foreach ($lifeCount as $pro) {
                                            $commer = DB::table('commercial_life')->where('comm_id',$pro->id)->orderby('id','desc')->first();
                                            $today = new \DateTime(date('m/d/Y'));
                                            $expiryDateTime = null;
                                            $diffDays = null;
                                            
                                            if (isset($commer) && is_object($commer) && !empty($commer->expiry_date)) {
                                                $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $commer->expiry_date);
                                            }
                                            
                                            // Ensure $expiryDateTime is valid before calculations
                                            if ($expiryDateTime instanceof \DateTime) {
                                                $diffDays = $today->diff($expiryDateTime)->days;
                                                $isPast = $expiryDateTime < $today;
                                            } else {
                                                $isPast = false; // Default value to prevent errors
                                            }
                                            if(isset($commer->policystatus) && $commer->policystatus == 'Cancel'){
                                                $status = 'Cancel';
                                                $color  = 'blue';
                                            } else {
                                                if(isset($expiryDateTime)){
                                                $status = $expiryDateTime < $today ? 'Expire' : 'Active';
                                                $color  = $expiryDateTime < $today ? 'red' : 'green';
                                                } else {
                                                $status = '';
                                                $color  = '';
                                                } 
                                            }
                                            if ($status === 'Active') {
                                                $activeCountlife++;
                                            }
                                        }
                                        $annuityCount = DB::table('cust_commricial_annuity')->get();
                                        $activeCountannuity = 0; 
                                        foreach ($annuityCount as $pro) {
                                            $commer = DB::table('commercial_anuity')->where('comm_id',$pro->id)->orderby('id','desc')->first();
                                            $today = new \DateTime(date('m/d/Y'));
                                            $expiryDateTime = null;
                                            $diffDays = null;
                                            
                                            if (isset($commer) && is_object($commer) && !empty($commer->expiry_date)) {
                                                $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $commer->expiry_date);
                                            }
                                            
                                            // Ensure $expiryDateTime is valid before calculations
                                            if ($expiryDateTime instanceof \DateTime) {
                                                $diffDays = $today->diff($expiryDateTime)->days;
                                                $isPast = $expiryDateTime < $today;
                                            } else {
                                                $isPast = false; // Default value to prevent errors
                                            }
                                            if(isset($commer->policystatus) && $commer->policystatus == 'Cancel'){
                                                $status = 'Cancel';
                                                $color  = 'blue';
                                            } else {
                                                if(isset($expiryDateTime)){
                                                $status = $expiryDateTime < $today ? 'Expire' : 'Active';
                                                $color  = $expiryDateTime < $today ? 'red' : 'green';
                                                } else {
                                                $status = '';
                                                $color  = '';
                                                } 
                                            }
                                            if ($status === 'Active') {
                                                $activeCountannuity++;
                                            }
                                        }

                                        $insurance_policy = $activeCountcomm + $activeCountbond + $activeCounthealth + $activeCountlife + $activeCountannuity + 3;
                                
                              
                                        $customersnew = DB::table('customers')->where('new_member','1')->get()->count();  
                                        $customersmem = DB::table('customers')->where('businesstype','!=', 'Null')->get()->count();  
                                        $Agency = DB::table('agents')->where('usertype','Agency') ->get()->count();  
                                        $Agent = DB::table('agents')->where('usertype','Agent') ->get()->count(); 
                                        $memberinquiry = DB::table('tbl_member_inquiry')->get()->count(); 
                                        
                                        $inquiry = DB::table('agent_agency_inquiry')->get()->count();
                                        
                                            $contactus = DB::table('contact_inquiry')->where('verify', '1')->get();

                                            $filteredContacts = $contactus->filter(function ($contact) {
                                                return DB::table('banned_emails')->where('email', $contact->email)->count() === 0;
                                            });

                                            $bannedemail = 0; 
                                            $allowedContactCount = $filteredContacts->count();

                                        ?>
                                        <ul class="bg_card_g">

                                            @if(empty($customersnew))
                                                <li><a href="{{url('/employee/employeecustomernewmember')}}"><span class="number">0</span> <span class="title">New Member</span></a></li>
                                                @else
                                                <li><a href="{{url('/employee/employeecustomernewmember')}}"><span class="number">{{$customersnew}}</span> <span class="title">New Member</span></a></li>
                                            @endif

                                            @if(empty($memberinquiry))
                                                <li><a href="{{ url ('/employee/employeecustomerinquiry')}}"><span class="number">{{$memberinquiry}}</span> <span class="title">Member Inquiry</span></a></li>
                                                @else
                                                <li><a href="{{ url ('/employee/employeecustomerinquiry')}}"><span class="number">{{$memberinquiry}}</span> <span class="title">Member Inquiry</span></a></li>
                                            @endif

                                            @if(empty($customersmem))
                                            <li><a href="{{url('/employee/employeecustomer/')}}"><span class="number">0</span> <span class="title">Member</span></a></li>
                                            @else
                                            <li><a href="{{url('/employee/employeecustomer/')}}"><span class="number">{{$customersmem}}</span> <span class="title">Member</span></a></li>
                                            @endif

                                            @if(empty($quote_admin))
                                            <li><a href="{{url('/employee/employeequote')}}"><span class="number">0</span> <span class="title">Quote</span></a></li>
                                            @else
                                            <li><a href="{{url('/employee/employeequote/')}}"><span class="number">{{$quote_admin}}</span> <span class="title">Quote</span></a></li>
                                            @endif
                                                
                                           
                                                <li><a href="{{url ('/employee/employeepolicy')}}"><span class="number">{{$insurance_policy }}</span> <span class="title">Policy</span></a></li>
                                           

                                            @if($allowedContactCount == 0)
                                                @if(empty($policy))    
                                                    <li><a href="{{ url('/employee/employeepolicy') }}"><span class="number">0</span> <span class="title">Contact Us</span></a></li>
                                                @else
                                                    <li><a href="{{ url('/employee/contacts') }}"><span class="number">0</span> <span class="title">Contact Us</span></a></li>
                                                @endif
                                            @else
                                                <li><a href="{{ url('/employee/contacts') }}"><span class="number">{{ $allowedContactCount }}</span> <span class="title">Contact Us</span></a></li>
                                            @endif
                                                
                                        </ul>

                                        </div>

                                    </div>

                                    <div class="col-lg-3 col-md-6 col-xs-12  mt-60px">

                                        <div class="metric color2">

                                            <span class="icon col-sm-12 form-inline" style="background:#0d4e68;border:1px solid #fff;">

                                        <div class="md-card-header md-b col-sm-4 col-xs-4">	

                                            <img src="{{ s3_public_url('admincss/img/dash_icon2.png') }}" alt="">

                                        </div>
                                            <a href="{{url('/employee/empagent')}}">
                                        <div class="box-title col-sm-8">

                                            Agent / Agency

                                        </div>
                                        </a>

                                            </span>
                                
                                                <ul class="bg_card_b">
                                                    @if(empty($inquiry))
                                                    <li><a href="{{url('/employee/employeeagentinquiry')}}"><span class="number">0</span> <span class="title">Agent/Agency Inquiry</span></a></li>
                                                    @else
                                                    <li><a href="{{url('/employee/employeeagentinquiry')}}"><span class="number">{{$inquiry}}</span> <span class="title">Agent/Agency Inquiry</span></a></li>
                                                    @endif

                                                    @if(empty($Agent))
                                                        <li><a href="{{url('/employee/empagent')}}"><span class="number">0</span> <span class="title">DMI Agent</span></a></li>
                                                        @else
                                                        <li><a href="{{url('/employee/empagent/')}}"><span class="number">{{$Agent}}</span> <span class="title">DMI Agent</span></a></li>
                                                        @endif

                                                        @if(empty($Agency))
                                                        <li><a href="{{url('/employee/empagent')}}"><span class="number">0</span> <span class="title">DMI Agency</span></a></li>
                                                        @else
                                                        <li><a href="{{url('/employee/empagent/')}}"><span class="number">{{$Agency}}</span> <span class="title">DMI Agency</span></a></li>
                                                        @endif
                                                
                                                        <li><a href="#"><span class="number">00</span> <span class="title"></span></a></li>
                                                        <li><a href="#"><span class="number">00</span> <span class="title"></span></a></li>
                                                        <li><a href="#"><span class="number">00</span> <span class="title"></span></a></li>
                                                </ul>

                                        </div>

                                    </div>

                                    <div class="col-lg-3 col-md-6 col-xs-12  mt-60px">

                                        <a href="{{url('employee/insurancecompany')}}">

                                            <div class="metric color3">

                                                <span class="icon col-sm-12 form-inline" style="background:#00656a;border:1px solid #fff;">

                                            <div class="md-card-header md-r col-sm-4 col-xs-4">	

                                                <img src="{{ s3_public_url('admincss/img/dash_icon3.png') }}" alt="">

                                            </div>

                                            <div class="box-title col-sm-8">

                                                Insurance

                                            </div>

                                        </a>

                                        </span>

                                            

                                            <ul class="bg_card_c">
                                        <?php 
                                        $pandc='Property-Casualty';
                                        $totalcountpandc=DB::table('insurancecompany')->whereRaw("FIND_IN_SET(?, type_of_insurance_company) > 0", [$pandc])->get()->count();

                                        $likeandhe='Life-Health';
                                        $totalcountlandh=DB::table('insurancecompany')->whereRaw("FIND_IN_SET(?, type_of_insurance_company) > 0", [$likeandhe])->get()->count();  

                                        $bond='Bond';
                                        $totalcountbond=DB::table('insurancecompany')->whereRaw("FIND_IN_SET(?, type_of_insurance_company) > 0", [$bond])->get()->count();  

                                        $Annuity='Annuity';
                                        $totalcountannuity=DB::table('insurancecompany')->whereRaw("FIND_IN_SET(?, type_of_insurance_company) > 0", [$Annuity])->get()->count();  
                                        $Insurance='Insurance Company Wholesaler'; 
                                    $insurancecompany=DB::table('insurancecompany')->whereRaw("FIND_IN_SET(?, type) > 0", [$Insurance])->get()->count();

                                    $Insurance2='Insurance Company Broker';
                                    $insurancecompany2=DB::table('insurancecompany')->whereRaw("FIND_IN_SET(?, type) > 0", [$Insurance2])->get()->count();


                                        ?>

                                        @if(empty($totalcountpandc))

                                        <li><a href="{{url('/employee/insurancecompany/?type=1')}}"><span class="number">0</span> <span class="title">Insurance Co. (P & C)</span></a></li>

                                        @else

                                        <li><a href="{{url('/employee/insurancecompany/?type=1')}}"><span class="number">{{$totalcountpandc}}</span> <span class="title">Insurance Co. (P & C)</span></a></li>

                                        @endif

                                        @if(empty($totalcountlandh))

                                        <li><a href="{{url('/employee/insurancecompany/?type=2')}}"><span class="number">0</span> <span class="title">Insurance Co. (L & H)</span></a></li>

                                        @else

                                        <li><a href="{{url('/employee/insurancecompany/?type=2')}}"><span class="number">{{$totalcountlandh}}</span> <span class="title">Insurance Co. (L & H)</span></a></li>

                                        @endif

                                        @if(empty($totalcountannuity))

                                        <li><a href="{{url('/employee/insurancecompany/?type=3')}}"><span class="number">0</span> <span class="title">Insurance Co. (Annuity)</span></a></li>

                                        @else

                                        <li><a href="{{url('/employee/insurancecompany/?type=3')}}"><span class="number">{{$totalcountannuity}}</span> <span class="title">Insurance Co. (Annuity)</span></a></li>

                                        @endif

                                        @if(empty($totalcountbond))

                                        <li><a href="{{url('/employee/insurancecompany/?type=4')}}"><span class="number">0</span> <span class="title">Insurance Co. (Bond)</span></a></li>

                                        @else

                                        <li><a href="{{url('/employee/insurancecompany/?type=4')}}"><span class="number">{{$totalcountbond}}</span> <span class="title">Insurance Co. (Bond)</span></a></li>

                                        @endif
                                    @if(empty($insurancecompany))
                                    <li><a href="{{url('/employee/insurancecompany/?type=5')}}"><span class="number">0</span> <span class="title">Insurance Co. Wholesaler</span></a></li>
                                    @else
                                    <li><a href="{{url('/employee/insurancecompany/?type=5')}}"><span class="number">{{$insurancecompany}}</span> <span class="title">Insurance Co. Wholesaler</span></a></li>
                                    @endif

                                    @if(empty($insurancecompany2))
                                    <li><a href="{{url('/employee/insurancecompany/?type=6')}}"><span class="number">0</span> <span class="title">Insurance Co. Broker</span></a></li>
                                    @else
                                    <li><a href="{{url('/employee/insurancecompany/?type=6')}}"><span class="number">{{$insurancecompany2}}</span> <span class="title">Insurance Co. Broker</span></a></li>
                                    @endif
                                            </ul>

                                        </div>

                                    </div>

                                    <div class="col-lg-3 col-md-6 col-xs-12  mt-60px">

                                        <a href="{{url('/employee/tasks')}}">

                                            <div class="metric color4">

                                                <span class="icon col-sm-12 form-inline" style="background:#d19610;border:1px solid #fff;">

                                            <div class="md-card-header md-y col-sm-4 col-xs-4">	

                                                <img src="{{ s3_public_url('admincss/img/dash_icon4.png') }}" alt="">

                                            </div>
    
                                            <div class="box-title col-sm-8">

                                                My Work

                                            </div>

                                        </a>

                                    </span>

                                        

                                        <ul class="bg_card_d">

                                            <li><a href="{{url('/employee/tasks')}}"><span class="number">{{$taskcount}}</span> <span class="title">Task</span></a></li>
                                            <li><a href="{{url('/employee/tasks')}}"><span class="number">0</span> <span class="title"></span></a></li>
                                            <li><a href="{{url('/employee/tasks')}}"><span class="number">0</span> <span class="title"></span></a></li>
                                            <li><a href="{{url('/employee/tasks')}}"><span class="number">0</span> <span class="title"></span></a></li>
                                            <li><a href="{{url('/employee/tasks')}}"><span class="number">0</span> <span class="title"></span></a></li>
                                            <li><a href="{{url('/employee/tasks')}}"><span class="number">0</span> <span class="title"></span></a></li>	
                                        </ul>

                                        </div>
                                        

                                    </div>

                                </div>
                                <?php 
                                $today = date('m/d/Y'); 
                    
                                $warningrecordbond = DB::table('warning_productrenewal')->where('type','Bond')->get();
                                $warningrecordhealth = DB::table('warning_productrenewal')->where('type','Health')->get();

                                $warningrecord = DB::table('warning_productrenewal')
                                ->whereIn('type', ['Commercial', 'Personal'])
                                ->get();

                            $allIds = [];
                            $filteredWarningRecords = $warningrecord->filter(function ($record) use (&$allIds) {
                                $allIds[] = $record->mem_id;

                                $businessstatus = DB::table('product_customerinfo')
                                    ->where('c_id', $record->mem_id)
                                    ->first();

                                if (!$businessstatus) {
                                    return false;
                                }

                                if ($businessstatus->business_status == 1) {
                                    return true;
                                }

                                if (in_array($businessstatus->business_status, [2, 3])) {
                                    $businessYear = !empty($businessstatus->business_date)
                                        ? date('Y', strtotime($businessstatus->business_date))
                                        : null;

                                    $recordYear = !empty($record->date)
                                        ? date('Y', strtotime($record->date))
                                        : null;

                                    return $businessYear !== $recordYear;
                                }

                                return false;
                            });

                            $filteredWarningCount = $filteredWarningRecords->count();
                                $warningCount = 0; // counter

                                foreach($warningrecordbond as $record){
                                $commer = DB::table('commercial_bond')
                                            ->where('comm_id', $record->ins_id)
                                            ->where('member_id', $record->mem_id)
                                            ->orderBy('id','desc')
                                            ->first();

                                $businessstatus = DB::table('product_customerinfo')->where('c_id', $record->mem_id)->first();
                                if ($businessstatus && $businessstatus->business_status == 1) {
                                $today = new \DateTime(date('m/d/Y'));
                                $expiryDateTime = null;
                                $diffDays = null;

                                
                                if (!empty($commer) && !empty($commer->expiry_date)) {
                                    $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $commer->expiry_date);
                                }

                                if ($expiryDateTime instanceof \DateTime) {
                                    $diffDays = $today->diff($expiryDateTime)->days;
                                    $isPast = $expiryDateTime < $today;
                                } else {
                                    $isPast = false;
                                }

                                if (isset($commer->policystatus) && $commer->policystatus == 'Cancel') {
                                    $status = 'Status<b>:</b> Cancel';
                                    $excitstatus = ' ' . ($commer->canceldate ?? '');
                                } else {
                                    if ($expiryDateTime instanceof \DateTime) {
                                        $status = $expiryDateTime < $today ? 'Status<b>:</b> Expire' : 'Status<b>:</b> Active';
                                        $excitstatus = ' ' . $commer->expiry_date;
                                    } else {
                                        $status = '';
                                    }
                                }

                                if ($expiryDateTime instanceof \DateTime) {
                                    if ($isPast || $diffDays <= 2) {
                                        $warningCount++;
                                    }
                                }
                            }
                            elseif ($businessstatus && in_array($businessstatus->business_status, [2,3])) {
                                $businessYear = !empty($businessstatus->business_date) ? date('Y', strtotime($businessstatus->business_date)) : null;
                                $recordYear   = !empty($record->date) ? date('Y', strtotime($record->date)) : null;

                                if ($businessYear !== null && $recordYear !== null) {
                                    if ($businessYear !== $recordYear) {
                                        $warningCount++;
                                    }
                                }
                            }
                            }

                            $filteredWarningCountbond = $warningCount;

                                $today = \Carbon\Carbon::now();
                                $date10DaysLater = \Carbon\Carbon::today()->addDays(10);

                                /* $notificationrecord = DB::table('notification_productrenewal')
                                    ->whereBetween(
                                        DB::raw('STR_TO_DATE(date, "%m/%d/%Y")'),
                                        [
                                            $today->format('Y-m-d'),
                                            $date10DaysLater->format('Y-m-d')
                                        ]
                                    )
                                    ->get(); */
                                    $notificationrecord = DB::table('notification_productrenewal as n')
                                        ->join('product_customerinfo as p', 'p.c_id', '=', 'n.member_id')
                                        ->whereBetween(
                                            DB::raw('STR_TO_DATE(n.date, "%m/%d/%Y")'),
                                            [
                                                $today->format('Y-m-d'),
                                                $date10DaysLater->format('Y-m-d')
                                            ]
                                        )
                                        ->where('p.business_status', 1) 
                                        ->select('n.*', 'p.business_status') 
                                        ->get();

                                        $notificationrecordbond = DB::table('notification_productrenewal as n')
                            ->join('product_customerinfo as p', 'p.c_id', '=', 'n.member_id')
                            ->whereBetween(
                                DB::raw('STR_TO_DATE(n.date, "%m/%d/%Y")'),
                                [
                                    $today->format('Y-m-d'),
                                    $date10DaysLater->format('Y-m-d')
                                ]
                            )
                            ->select('n.*', 'p.business_status', 'p.business_date')
                            ->get();

                        // Apply same filter logic as Health
                        $filteredNotificationRecords = $notificationrecordbond->filter(function ($record) {
                            // business_status = 1 → always include
                            if ($record->business_status == 1) {
                                return true;
                            }

                            // business_status = 2 or 3 → check year mismatch
                            if (in_array($record->business_status, [2, 3])) {
                                $businessYear = !empty($record->business_date) 
                                    ? date('Y', strtotime($record->business_date)) 
                                    : null;

                                $recordYear = !empty($record->date) 
                                    ? date('Y', strtotime($record->date)) 
                                    : null;

                                return $businessYear !== $recordYear;
                            }

                            return false;
                        });

                        $count = $filteredNotificationRecords->count();
                                    
                                $date30DaysLater = date('m/d/Y', strtotime('+30 days')); // 30 days from today

                                $reminderrecord = DB::table('reminder_productrenewal')
                                ->whereBetween(
                                    DB::raw('STR_TO_DATE(date, "%m/%d/%Y")'), // Converting date format to a comparable format
                                    [date('Y-m-d', strtotime($today)), date('Y-m-d', strtotime($date30DaysLater))] // Convert to Y-m-d for comparison
                                )->where('type','Commercial')
                                ->get();
                                 /* $reminderrecordbond = DB::table('reminder_productrenewal')->whereBetween(
                                    DB::raw('STR_TO_DATE(date, "%m/%d/%Y")'), // Converting date format to a comparable format
                                    [date('Y-m-d', strtotime($today)), date('Y-m-d', strtotime($date30DaysLater))] // Convert to Y-m-d for comparison
                                )->where('type','Bond')->get(); */
                                $reminderrecordbond = DB::table('reminder_productrenewal as r')
                                        ->join('product_customerinfo as p', 'p.c_id', '=', 'r.member_id')
                                        ->whereBetween(
                                            DB::raw('STR_TO_DATE(r.date, "%m/%d/%Y")'),
                                            [date('Y-m-d', strtotime($today)), date('Y-m-d', strtotime($date30DaysLater))]
                                        )
                                        ->where('r.type', 'Bond')
                                        ->select('r.*', 'p.business_status', 'p.business_date')
                                        ->get();

                                    // Apply filtering based on business_status and business_date
                                    $filteredReminderRecordBond = $reminderrecordbond->filter(function ($record) {
                                        // If business_status = 1 → always include
                                        if ($record->business_status == 1) {
                                            return true;
                                        }

                                        // If business_status = 2 or 3 → include only if year mismatch
                                        if (in_array($record->business_status, [2, 3])) {
                                            $businessYear = !empty($record->business_date)
                                                ? date('Y', strtotime($record->business_date))
                                                : null;

                                            $recordYear = !empty($record->date)
                                                ? date('Y', strtotime($record->date))
                                                : null;

                                            return $businessYear !== $recordYear;
                                        }

                                        return false;
                                    });

                                    // Final count
                                    $filteredReminderBondCount = $filteredReminderRecordBond->count();
                                    
                                $e_and_o_ins = DB::table('e_and_o_ins')->get(); 
                                $e_and_o_inscountw = 0; 
                                $e_and_o_inscountn = 0; 
                                $e_and_o_inscountr = 0; 
                                foreach($e_and_o_ins as $ins){
                                $today = new \DateTime(date('m/d/Y'));
                                $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $ins->policy_end_date);

                                $isPast = $expiryDateTime < $today;
                                $diffDays = $today->diff($expiryDateTime)->days;

                                if ($isPast || $diffDays <= 2) { 
                                    $e_and_o_inscountw++;
                                } elseif ($diffDays > 2 && $diffDays <= 10) {
                                    $e_and_o_inscountn++;
                                } elseif ($diffDays > 10 && $diffDays <= 30) {
                                    $e_and_o_inscountr++;
                                }
                                }

                                    $total_reminder_count = count($adminEmployee['reminder']['EmployeeLogin']) + count ($adminEmployeeReview['reminder']['EmployeeReviewInfo']) + $e_and_o_inscountr + count($reminderrecord) + $filteredReminderBondCount; 
                                    $total_notification_count = count($adminProfile['notification']['AdminLogin']) + count($adminAgent['notification']['AgentLogin']) + count($adminClient['notification']['ClientLogin']) + count($adminEmployee['notification']['EmployeeLogin']) + count($adminEmployeeReview['notification']['EmployeeReviewInfo'])  + count($adminBusinesslicense['notification']['Businesslicense']) + count($admin_licensebusinessandpro['notification']['businessandpro']) +count($adminInsurancelice['notification']['Insurancelicense']) + $notificationrecord->count() + $notificationrecordbond->count() + $e_and_o_inscountn;
                                    //$total_notification_count = count($adminAgent['notification']['AgentLogin']) + count($adminClient['notification']['ClientLogin']) + count($adminEmployee['notification']['EmployeeLogin']) + count($adminEmployeeReview['notification']['EmployeeReviewInfo'])+ $notificationrecord->count() + count($adminInsurancelice['reminder']['Insurancelicense']) + $e_and_o_inscountn;
                                    $total_warning_count = count($adminAgent['warning']['AgentLogin']) + count($adminClient['warning']['ClientLogin']) + count($adminEmployee['warning']['EmployeeLogin']) + count($adminEmployeeReview['warning']['EmployeeReviewInfo']) + $filteredWarningCount + $filteredWarningCountbond + $e_and_o_inscountw;
                                ?>
                                <div class="row" style="margin-top: 10px;">
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                        <div class="main-box">
                                            <div class="box2" style="margin-bottom: 2px;">
                                                <a data-toggle="modal" data-target="#exampleModal" class="btn btn-info information-btn3" style="background-color: #00c0ef !important;padding: 0 20px; width:100%;border-radius:0px;"><h4 style="font-size: 24px;line-height: 24px;float: left;">{{$total_reminder_count}}</h4><h3 style="font-size: 15px;float: right;margin: 0;line-height: 41px;"><span class="big-font" style="font-size: 24px;">R</span>eminder<span style="margin-left:8px;">( 30 Days )</span></h3></a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                        <div class="main-box">
                                            <div class="box3" style="margin-bottom: 2px;background:#fa3e3e">
                                                <a data-toggle="modal" data-target="#exampleModal1" class="btn btn-info information-btn3" style="background-color: #f39c12 !important;padding: 0 20px; width:100%;border-radius:0px;"><h4 style="font-size: 24px;line-height: 24px;float: left;">{{$total_notification_count}}</h4><h3 style="font-size: 15px;float: right;margin: 0;line-height: 41px;"><span class="big-font" style="font-size: 24px;">N</span>otification<span style="margin-left:8px;">( 10 Days )</span></h3></a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                        <div class="main-box">
                                            <div class="box" style="border-top: none;margin-bottom: 2px;background-color: #f39c12 !important;">
                                                <a data-toggle="modal" data-target="#exampleModal2" class="btn btn-info information-btn" style="background-color: #dd4b39 !important;padding: 0 20px; width:100%;border-radius:0px;"><h4 style="font-size: 24px;line-height: 24px;float: left;">{{$total_warning_count}}</h4><h3 style="font-size: 15px;float: right;margin: 0;line-height: 41px;"><span class="big-font" style="font-size: 24px;">W</span>arning<span style="margin-left:8px;">( 2 Days )</span></h3></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <!-- To-Do List -->
                            <div class="col-md-7">
                                <div class="panel" style="border: 1px solid #29abe2 !important;">
                                    <div class="panel-heading">
                                        <h3 class="panel-title panel_new">To-Do List</h3>
                                    </div>
                                    <div class="panel-body">
                                        <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
                                            <!-- Item 1 -->
                                            <div class="panel panel-default">
                                                <div class="panel-heading" role="tab" id="headingOne">
                                                    <h4 class="panel-title">
                                                        <a role="button" data-toggle="collapse" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                                            1
                                                        </a>
                                                    </h4>
                                                </div>
                                                <div id="collapseOne" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                                                    <div class="panel-body">Item 1</div>
                                                </div>
                                            </div>

                                            <!-- Item 2 -->
                                            <div class="panel panel-default">
                                                <div class="panel-heading" role="tab" id="headingTwo">
                                                    <h4 class="panel-title">
                                                        <a class="collapsed" role="button" data-toggle="collapse" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                                            2
                                                        </a>
                                                    </h4>
                                                </div>
                                                <div id="collapseTwo" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo">
                                                    <div class="panel-body">Item 2</div>
                                                </div>
                                            </div>

                                            <!-- Item 3 -->
                                            <div class="panel panel-default">
                                                <div class="panel-heading" role="tab" id="headingThree">
                                                    <h4 class="panel-title">
                                                        <a class="collapsed" role="button" data-toggle="collapse" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                                            3
                                                        </a>
                                                    </h4>
                                                </div>
                                                <div id="collapseThree" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingThree">
                                                    <div class="panel-body">Item 3</div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Insurance Report Today Date -->
                            <div class="col-md-5">
                                <div class="panel" style="border: 1px solid #29abe2 !important;">
                                    <div class="panel-heading">
                                      <h3 class="panel-title panel_new2">Insurance Report <br> Today Date : <span style=""><?php echo date('m/d/Y') . ' || ' . date('l'); ?></span> </h3>
                                    </div>
                                    <div class="panel-body">
                                       @php
                                        $activeTab = (int) request('tab', 1);

                                        // Allow only tabs 1 to 5
                                        if ($activeTab < 1 || $activeTab > 5) {
                                            $activeTab = 1;
                                        }

                                        for ($i = 1; $i <= 5; $i++) {
                                            ${'active' . $i} = ($activeTab == $i) ? 'active' : '';
                                        }
                                    @endphp
                                        <ul class="nav nav-tabs nav-justified InsuranceReport" role="tablist" >
                                            <li role="presentation" class="{{$active1}}">
                                                <a href="#step1" data-toggle="tab" aria-controls="step1" role="tab" title="Step 1">Commercial</a>
                                            </li>
                                            <li role="presentation" class="{{$active2}}">
                                                <a href="#step2" data-toggle="tab" aria-controls="step2" role="tab" title="Step 2">Bond</a>
                                            </li>
                                            <li role="presentation" class="{{$active3}}">
                                                <a href="#step3" data-toggle="tab" aria-controls="step3" role="tab" title="Step 3">Health</a>
                                            </li>
                                            <li role="presentation" class="{{$active4}}">
                                                <a href="#step4" data-toggle="tab" aria-controls="step4" role="tab" title="Step 4">Life</a>
                                            </li>
                                            <li role="presentation" class="{{$active5}}">
                                                <a href="#step5" data-toggle="tab" aria-controls="step5" role="tab" title="Step 5">Annuity</a>
                                            </li>
                                        </ul>
                                        <div class="tab-pane {{$active1}}" role="tabpanel" id="step1">
                                            <?php
                                            $productCounts = [];

                                            $comericiallines = DB::table('cust_commricial_ind')->get();

                                            foreach ($comericiallines as $product) {
                                            
                                                $customer = DB::table('customers')
                                                    ->where('id', $product->customer_id)
                                                    ->first();

                                                if ($customer) {
                                                    $indName = $product->ind_name;

                                                    if (!isset($productCounts[$indName])) {
                                                        $productCounts[$indName] = [
                                                            'ind_name' => $indName,
                                                            'active' => 0,
                                                            'inactive' => 0,
                                                            'expired' => 0,
                                                        ];
                                                    }
                                                
                                                    $commer = DB::table('commercial_industry')->where('comm_id',$product->id)->where('member_id',$product->customer_id)->orderby('id','desc')->first(); 
                                                    $today = new \DateTime(date('m/d/Y'));
                                                    $expiryDateTime = null;
                                                    if (isset($commer) && is_object($commer) && !empty($commer->expiry_date)) {
                                                        $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $commer->expiry_date);
                                                    }
                                                    if(isset($expiryDateTime)){
                                                        $status = $expiryDateTime < $today ? 'Expire' : 'Active';
                                                        } else {
                                                        $status = '';
                                                        } 

                                                    if ($status == 'Active') {
                                                        $productCounts[$indName]['active'] += 1;
                                                    } elseif ($status == 'Cancel') {
                                                        $productCounts[$indName]['inactive'] += 1;
                                                    } elseif ($status == 'Expire') {
                                                        $productCounts[$indName]['expired'] += 1;
                                                    }
                                                }
                                            }

                                    
                                            $productCounts = array_values($productCounts);
                                            ?>

                                            <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
                                                @foreach($productCounts as $index => $product)
                                                @if($product['active'] != 0)
                                                    <div class="panel panel-default">
                                                        <div class="panel-heading" role="tab" id="heading{{ $index }}">
                                                            <h4 class="panel-title">
                                                                <a role="button"
                                                                data-toggle="collapse"
                                                                data-parent="#accordion"
                                                                href="#collapse{{ $index }}"
                                                                aria-expanded="false"
                                                                aria-controls="collapse{{ $index }}"
                                                                class="collapsed"
                                                                style="cursor: pointer;">
                                                                    {{ $product['ind_name'] }}<span style="float: right;">{{ $product['active'] }}</span>
                                                                </a>
                                                            </h4>
                                                        </div>
                                                        <?php $color = DB::table('general_settings')->first(); ?>
                                                        <div id="collapse{{ $index }}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading{{ $index }}">
                                                            <div class="panel-body">
                                                                <p style="width: 100%; display: flex; justify-content: space-between; margin: 0;">
                                                                    <strong style="color: {{ $color->activecolorbutton ?? '#000' }};">Active:</strong> 
                                                                    <span style="color: {{ $color->activecolorbutton ?? '#000' }};">{{ $product['active'] }}</span>&nbsp; | &nbsp;
                                                                    <strong style="color: {{ $color->inactivecolorbutton ?? '#000' }};">Inactive:</strong>  
                                                                    <span style="color: {{ $color->inactivecolorbutton ?? '#000' }};">{{ $product['inactive'] }}</span>&nbsp; | &nbsp;
                                                                    <strong style="color: {{ $color->workexpired ?? '#000' }};">Expired:</strong>
                                                                    <span style="color: {{ $color->workexpired ?? '#000' }};">{{ $product['expired'] }}</span>
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                                @endforeach
                                            </div>
                                        </div>
                                        <div class="tab-pane {{$active2}}" role="tabpanel" id="step2">
                                            <?php
                                                $productCounts = [];

                                                $comericiallines = DB::table('cust_commricial_bond')->get();

                                                foreach ($comericiallines as $product) {
                                                    $customer = DB::table('customers')
                                                        ->where('id', $product->customer_id)
                                                        ->first();

                                                    if ($customer) {
                                                        $indName = $product->ind_name;

                                                        if (!isset($productCounts[$indName])) {
                                                            $productCounts[$indName] = [
                                                                'ind_name' => $indName,
                                                                'active' => 0,
                                                                'inactive' => 0,
                                                                'expired' => 0,
                                                            ];
                                                        }

                                                        $commer = DB::table('commercial_bond')->where('comm_id',$product->id)->where('member_id',$product->customer_id)->orderby('id','desc')->first(); 
                                                        $today = new \DateTime(date('m/d/Y'));
                                                        $expiryDateTime = null;
                                                        if (isset($commer) && is_object($commer) && !empty($commer->expiry_date)) {
                                                            $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $commer->expiry_date);
                                                        }
                                                        if(isset($expiryDateTime)){
                                                        $status = $expiryDateTime < $today ? 'Expire' : 'Active';
                                                        } else {
                                                        $status = '';
                                                        } 

                                                        if ($status == 'Active') {
                                                            $productCounts[$indName]['active'] += 1;
                                                        } elseif ($status == 'Cancel') {
                                                            $productCounts[$indName]['inactive'] += 1;
                                                        } elseif ($status == 'Expire') {
                                                            $productCounts[$indName]['expired'] += 1;
                                                        }
                                                    }
                                                }

                                                $productCounts = array_values($productCounts);
                                            ?>
                                            <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
                                                @foreach($productCounts as $index => $product)
                                                @if($product['active'] != 0)
                                                    <div class="panel panel-default">
                                                        <div class="panel-heading" role="tab" id="heading{{ $index }}">
                                                            <h4 class="panel-title">
                                                                <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapsebond{{ $index }}" aria-expanded="false" aria-controls="collapse{{ $index }}" class="collapsed">
                                                                    {{ $product['ind_name'] }}<span style="float: right;">{{ $product['active'] }}</span>
                                                                </a>
                                                            </h4>
                                                        </div>
                                                        <?php $color = DB::table('general_settings')->first(); ?>
                                                        <div id="collapsebond{{ $index }}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading{{ $index }}">
                                                            <div class="panel-body">
                                                                <p style="width: 100%; display: flex; justify-content: space-between; margin: 0;">
                                                                    <strong style="color: {{ $color->activecolorbutton ?? '#000' }};">Active:</strong> 
                                                                    <span style="color: {{ $color->activecolorbutton ?? '#000' }};">{{ $product['active'] }}</span>&nbsp; | &nbsp;
                                                                    <strong style="color: {{ $color->inactivecolorbutton ?? '#000' }};">Inactive:</strong>  
                                                                    <span style="color: {{ $color->inactivecolorbutton ?? '#000' }};">{{ $product['inactive'] }}</span>&nbsp; | &nbsp;
                                                                    <strong style="color: {{ $color->workexpired ?? '#000' }};">Expired:</strong>
                                                                    <span style="color: {{ $color->workexpired ?? '#000' }};">{{ $product['expired'] }}</span>
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                                @endforeach
                                            </div>
                                        </div>
                                        <div class="tab-pane {{$active3}}" role="tabpanel" id="step3">
                                            <?php
                                                $productCounts = [];

                                                $comericiallines = DB::table('cust_commricial_health')->get();

                                                foreach ($comericiallines as $product) {
                                                    $customer = DB::table('customers')
                                                        ->where('id', $product->customer_id)
                                                        ->first();

                                                    if ($customer) {
                                                        $indName = $product->ind_name;

                                                        if (!isset($productCounts[$indName])) {
                                                            $productCounts[$indName] = [
                                                                'ind_name' => $indName,
                                                                'active' => 0,
                                                                'inactive' => 0,
                                                                'expired' => 0,
                                                            ];
                                                        }

                                                        $commer = DB::table('commercial_health')->where('comm_id',$product->id)->where('member_id',$product->customer_id)->orderby('id','desc')->first(); 
                                                        $today = new \DateTime(date('m/d/Y'));
                                                        $expiryDateTime = null;
                                                        if (isset($commer) && is_object($commer) && !empty($commer->expiry_date)) {
                                                            $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $commer->expiry_date);
                                                        }
                                                        if(isset($expiryDateTime)){
                                                            $status = $expiryDateTime < $today ? 'Expire' : 'Active';
                                                            } else {
                                                            $status = '';
                                                            }

                                                        if ($status == 'Active') {
                                                            $productCounts[$indName]['active'] += 1;
                                                        } elseif ($status == 'Cancel') {
                                                            $productCounts[$indName]['inactive'] += 1;
                                                        } elseif ($status == 'Expire') {
                                                            $productCounts[$indName]['expired'] += 1;
                                                        }
                                                    }
                                                }

                                                $productCounts = array_values($productCounts);
                                            ?>
                                            <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
                                                @foreach($productCounts as $index => $product)
                                                @if($product['active'] != 0)
                                                    <div class="panel panel-default">
                                                        <div class="panel-heading" role="tab" id="heading{{ $index }}">
                                                            <h4 class="panel-title">
                                                                <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapsehealth{{ $index }}" aria-expanded="false" aria-controls="collapse{{ $index }}" class="collapsed">
                                                                    {{ $product['ind_name'] }}<span style="float: right;">{{ $product['active'] }}</span>
                                                                </a>
                                                            </h4>
                                                        </div>
                                                        <?php $color = DB::table('general_settings')->first(); ?>
                                                        <div id="collapsehealth{{ $index }}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading{{ $index }}">
                                                            <div class="panel-body">
                                                                <p style="width: 100%; display: flex; justify-content: space-between; margin: 0;">
                                                                    <strong style="color: {{ $color->activecolorbutton ?? '#000' }};">Active:</strong> 
                                                                    <span style="color: {{ $color->activecolorbutton ?? '#000' }};">{{ $product['active'] }}</span>&nbsp; | &nbsp;
                                                                    <strong style="color: {{ $color->inactivecolorbutton ?? '#000' }};">Inactive:</strong>  
                                                                    <span style="color: {{ $color->inactivecolorbutton ?? '#000' }};">{{ $product['inactive'] }}</span>&nbsp; | &nbsp;
                                                                    <strong style="color: {{ $color->workexpired ?? '#000' }};">Expired:</strong>
                                                                    <span style="color: {{ $color->workexpired ?? '#000' }};">{{ $product['expired'] }}</span>
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                                @endforeach
                                            </div>
                                        </div>
                                        <div class="tab-pane {{$active4}}" role="tabpanel" id="step4">
                                            <?php
                                                $productCounts = [];

                                                $comericiallines = DB::table('cust_commricial_life')->get();

                                                foreach ($comericiallines as $product) {
                                                    $customer = DB::table('customers')
                                                        ->where('id', $product->customer_id)
                                                        ->first();

                                                    if ($customer) {
                                                        $indName = $product->ind_name;

                                                        if (!isset($productCounts[$indName])) {
                                                            $productCounts[$indName] = [
                                                                'ind_name' => $indName,
                                                                'active' => 0,
                                                                'inactive' => 0,
                                                                'expired' => 0,
                                                            ];
                                                        }

                                                        $commer = DB::table('commercial_life')->where('comm_id',$product->id)->where('member_id',$product->customer_id)->orderby('id','desc')->first(); 
                                                        $today = new \DateTime(date('m/d/Y'));
                                                        $expiryDateTime = null;
                                                        if (isset($commer) && is_object($commer) && !empty($commer->expiry_date)) {
                                                            $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $commer->expiry_date);
                                                        }
                                                        if(isset($expiryDateTime)){
                                                            $status = $expiryDateTime < $today ? 'Expire' : 'Active';
                                                            } else {
                                                            $status = '';
                                                            } 

                                                        if ($status == 'Active') {
                                                            $productCounts[$indName]['active'] += 1;
                                                        } elseif ($status == 'Cancel') {
                                                            $productCounts[$indName]['inactive'] += 1;
                                                        } elseif ($status == 'Expire') {
                                                            $productCounts[$indName]['expired'] += 1;
                                                        }
                                                    }
                                                }

                                                $productCounts = array_values($productCounts);
                                            ?>
                                            <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
                                                @foreach($productCounts as $index => $product)
                                                @if($product['active'] != 0)
                                                    <div class="panel panel-default">
                                                        <div class="panel-heading" role="tab" id="heading{{ $index }}">
                                                            <h4 class="panel-title">
                                                                <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapselife{{ $index }}" aria-expanded="false" aria-controls="collapse{{ $index }}" class="collapsed">
                                                                    {{ $product['ind_name'] }}<span style="float: right;">{{ $product['active'] }}</span>
                                                                </a>
                                                            </h4>
                                                        </div>
                                                        <?php $color = DB::table('general_settings')->first(); ?>
                                                        <div id="collapselife{{ $index }}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading{{ $index }}">
                                                            <div class="panel-body">
                                                                <p style="width: 100%; display: flex; justify-content: space-between; margin: 0;">
                                                                    <strong style="color: {{ $color->activecolorbutton ?? '#000' }};">Active:</strong> 
                                                                    <span style="color: {{ $color->activecolorbutton ?? '#000' }};">{{ $product['active'] }}</span>&nbsp; | &nbsp;
                                                                    <strong style="color: {{ $color->inactivecolorbutton ?? '#000' }};">Inactive:</strong>  
                                                                    <span style="color: {{ $color->inactivecolorbutton ?? '#000' }};">{{ $product['inactive'] }}</span>&nbsp; | &nbsp;
                                                                    <strong style="color: {{ $color->workexpired ?? '#000' }};">Expired:</strong>
                                                                    <span style="color: {{ $color->workexpired ?? '#000' }};">{{ $product['expired'] }}</span>
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                                @endforeach
                                            </div>
                                        </div>
                                        <div class="tab-pane {{$active5}}" role="tabpanel" id="step5">
                                           
                                        </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
					</div>
				</div>

                <?php 
                    $today = date('m/d/Y');
                    $my_new_usertask = DB::table('rules as rules')->select('rules.*',"t3.firstName_1","t3.lastName_1") ->leftJoin('employees as t3', function($join){ $join->on('t3.id', '=', 'rules.employee_id');})->where('rules.type','=','Resposibilty')->where('rules.employee_id', Auth::user()->id)->where(function ($query) use ($today) {
                                $query->where('rules.date', '=', $today)
                                    ->orWhere('rules.respon_type', '=', 'Daily');
                            })->get();

                    $mytask=DB::table('tasks')->where('tasks.employeeid',Auth::user()->id)->orderby('id','asc')->get();

                    $myworkgiven=DB::table('appointment')->where('employee',Auth::user()->id)->get();
                   
                    $totaltodaywokr= count($my_new_usertask)+ count($mytask)+count($myworkgiven);

                  ?>


                <div class="table-responsive" style="margin: 20px;">

                        <table class="table table-striped table-bordered customers paddingzero simple-tree-table" id="todays_work" style="width:100%">

                            <thead>

                                <tr>

                                    <th width="1%">No</th>
                                    <th width="10%">Priority</th>
                                    <th width="10%">ID</th>
                                    <th width="13%">Name</th>
                                    <th width="10%">Type Of Work</th>
                                    <th width="10%">Subject</th>
                                    <th width="6%">Est.Time</th>
                                    <th width="4%">Period</th>
                                    <th width="6%">Due Date</th>
                                    <th width="6%">Status</th>
                                    <th width="5%">Action</th>

                                </tr>

                            </thead>

                            <tbody>

                                <?php
                                $getalldatangeneral=DB::table('general_settings')->first();
                                $et1 = 1;
                                foreach ($my_new_usertask as $key) { 
                                    $record = DB::table('todays_work')->where('emp_id',Auth::user()->id)->where('status',0)->where('todaywork_id',$et1)->where('work_status','Ready for Cheked')->count();
                                    $howmanytimes = DB::table('todays_work')->where('emp_id',Auth::user()->id)->where('status',0)->where('type','Resposibilty')->where('subject',$key->title)->get();
                                    $lastRecord = DB::table('todays_work')->where('emp_id',Auth::user()->id)->where('status',0)->where('type','Resposibilty')->where('subject',$key->title)->orderby('id','desc')->first();
                                    if(isset($lastRecord)){
                                    $interval = 8 / $key->howmany_time;
                                    $showDuration = \Carbon\Carbon::parse($lastRecord->created_at)->addHours($interval);
                                    $current = \Carbon\Carbon::now('Asia/Kolkata');
                                    }
                                    $show = true;
                                    if ($lastRecord) {
                                        if ($showDuration->greaterThan($current)) {
                                            $show = false;
                                        }
                                    }
                                    ?>
                                    <?php if ($show) { ?>
                                    <tr <?php if ($key->howmany_time == count($howmanytimes)){ ?>  style="display:none;" <?php }  ?> 
                                    <?php if($record == 1){ ?> style="display:none;" <?php } ?>> 
                                
                                        <td style="text-align: center;width: 2%!important"><?php echo $et1;?></td>
                                        
                                        <td style="background:<?php ?> !important;text-align: center;" ><?php echo $key->respon_type; ?></br>Rules</td>
                                    
                                            <?php $emps = DB::table('employees')->where('id', $key->employee_id)->first(); ?>

                                            
                                        <td><a href="{{ url('employee/employeeprofile') }}">
                                        <?php echo $emps->employee_id ?? ''; ?></a>
                                        </td>
                                        <td><a href="{{ url('employee/employeeprofile') }}"><?php echo $emps->fname ?? ''; ?></a></td>
                                        <td style="text-align: center;"><?php echo $key->type; ?></td>
                                        <td> <?php echo $key->title; ?></td>

                                        <td style="text-align: center;">
                                        <?php
                                            $choose_time=explode(',',$key->choose_time);
                                            $choose_sec=explode(',',$key->choose_sec);
                                            $totaltime=array_sum($choose_sec);      
                                            $hours = floor($totaltime / 60);
                                            $minutes = $totaltime % 60;
                                            $formatted_time = sprintf('%02d.%02d', $hours, $minutes);
                                            echo $formatted_time;
                                          ?>
                                        <br/>
                                        </td>
                                        <td style="width: 10% !important;text-align: center;">
                                            <?php if($key->respon_type =="Monthly"){
                                                $originalDate = new DateTime($key->date);
                                                $originalDate->modify('+1 month');
                                                
                                                // Get the due date formatted as m/d/Y
                                                $due_date = $originalDate->format('m/d/Y');
                                                echo $due_date;
                                            } else if($key->respon_type =="Weekly"){
                                                $originalDate = new DateTime($key->date);

                                                // Subtract one week
                                                $originalDate->modify('+1 week');

                                                // Get the due date formatted as m/d/Y
                                                $due_date = $originalDate->format('m/d/Y');
                                                echo $due_date;
                                            } else if($key->respon_type =="Quarterly"){
                                                $originalDate = new DateTime($key->date);

                                                // Subtract three months
                                                $originalDate->modify('+3 months');

                                                // Store the original day to check later
                                                $due_date = $originalDate->format('m/d/Y');
                                                echo $due_date;
                                            } else if($key->respon_type =="Daily"){
                                                $originalDate = new DateTime($key->date);

                                                // Subtract one day
                                                $originalDate->modify('+1 day');

                                                // Get the due date formatted as m/d/Y
                                                $due_date = $originalDate->format('m/d/Y');
                                                echo $due_date;
                                            } else if($key->respon_type =="Regular"){
                                                $originalDate = new DateTime($key->date);

                                                // Subtract one day
                                                $originalDate->modify('+1 day');

                                                // Get the due date formatted as m/d/Y
                                                $due_date = $originalDate->format('m/d/Y');
                                                echo $due_date;
                                            } else { ?>--<? } ?>
                                        </td>
                                        <?php $record = DB::table('todays_work')->where('emp_id',Auth::user()->id)->where('todaywork_id',$et1)->where('type','Resposibilty')->where('subject',$key->title)->orderby('id','desc')->first(); 
                                              $today = date('m/d/Y');
                                        ?>
                                        <td><?php if($key->respon_type == "Daily"){
                                                        if(isset($record)) {
                                                         if($record->time == $today){
                                                            echo $today;
                                                         } else {
                                                            $newDate = new DateTime($record->time);
                                                            echo $newDate->modify('+1 day')->format('m/d/Y');
                                                         }
                                                        } else {
                                                            echo $due_date;
                                                        }
                                                    } else { ?>
                                                    {{$due_date}}
                                            <?php } ?>
                                        </td>
                                        <?php 
                                             $user_id = Auth::user()->id;
                                            $todayworkCount = DB::table('todays_work')->where('emp_id', $user_id)->where('todaywork_id', $et1)->where('status', '1')->count();
                                              $todayworkCountold = DB::table('todays_work')->where('emp_id', $user_id)->where('todaywork_id', $et1)->where('status', '0')->wherenotNull('work_status')->orderby('id','desc')->first();
                                              $todayworkCountols = DB::table('todays_work')->where('emp_id', $user_id)->where('todaywork_id', $et1)->where('status', '0')->wherenotNull('work_status')->count(); ?>
                                        <?php $status = "";
                                            $color = DB::table('general_settings')->first();
                                            if($todayworkCount == 1){
                                                    $status = "Work Started";
                                                    $colorcode = $color->Work_Status_ColorPlaning;
                                            } else if($todayworkCountols == 1 || $todayworkCountols > 1) {

                                                    $status = $todayworkCountold->work_status;
                                                    $colorcode = $color->Work_Status_ColorWork_U_P;
                                            } else {
                                                
                                                $todayworkCountold = DB::table('todays_work')->where('todaywork_id', $et1)->where('status', '0')->wherenotNull('work_status')->orderby('id','desc')->first();
                                                $todayworkCountols = DB::table('todays_work')->where('todaywork_id', $et1)->where('status', '0')->wherenotNull('work_status')->count();
                                                if($todayworkCountols == 1 || $todayworkCountols > 1) {
                                                $status = "Discussion";
                                                $colorcode = $color->Work_Status_ColorWork_U_P;
                                                } else {
                                                if($mtask->status == 1) {
                                                    $status = "New";
                                                    $colorcode = $color->Work_Status_ColorPlaningsend;
                                                } elseif($mtask->status == 2) {
                                                    $status = "Received";
                                                    $colorcode = $color->Work_Status_ColorPlaningreceived;
                                                } elseif($mtask->status == 3) {
                                                    $status = "On Hold";
                                                    $colorcode = $color->Work_Status_ColorOn_Hold;
                                                } elseif($mtask->status == 4) {
                                                    $status = "Under Process";
                                                    $colorcode = $color->Work_Status_ColorWork_U_P;
                                                } elseif($mtask->status == 5) {
                                                    $status = "Waiting";
                                                    $colorcode = $color->Work_Status_ColorPlaningwaiting;
                                                } elseif($mtask->status == 6) {
                                                    $status = "Done";
                                                    $colorcode = $color->Work_Status_ColorPlaningwaitingdone;
                                                }
                                                }
                                            }
                                           
                                           ?>

                                        <td style="background:!important;text-align: center; width:10% !important">
                                        <?php if($status == "New"){ ?>
                                            <img src="{{s3_public_url('dashboard/images/newimage.gif')}}" alt="" class="img-responsive">
                                            <?php } ?>
                                            {{$status}}
                                        </td>
                                        <td style="text-align: center;">
                                        <?php 
                                        $user_id = Auth::user()->id;
                                        $todayworkCount = DB::table('todays_work')->where('emp_id', $user_id)->where('todaywork_id', $et1)->count();
                                    
                                        ?>
                                        
                                        <!-- <button class="btn btn-primary start-btns" id="start-{{ $et1 }}" type="button" onclick="startAction({{ $et1 }}, this)" data-types="{{$key->type}}" data-id="{{$key->id}}" data-type="Rules">
                                                Start
                                            </button>
                                        
                                            <button class="btn btn-danger btn_stop stop-btns" id="stop-{{ $et1  }}" type="button" onclick="stopAction({{ $et1 }})" data-recordid="{{$et1}}" data-types="{{$key->type}}" data-subject="{{$key->title}}" data-esttime="{{$formatted_time}}" data-date="{{$due_date}}" data-toggle="modal" data-work="{{$key->type}}" data-type="{{$key->title}}" data-target="#myModaltaskdetails" style="display: none;">
                                                Stop
                                            </button> -->

                                            <button class="btn btn-primary start-btns" id="start-{{ $et1 }}" type="button" onclick="startAction({{ $et1 }}, this)" data-id="{{$key->id}}" data-daily="<?= $key->respon_type; ?>" data-types="{{$key->type}}" data-subject="{{$key->title}}"  data-type="Rules">
                                                Start
                                            </button>
                                        
                                            <button class="btn btn-danger btn_stop stop-btns" id="stop-{{ $et1  }}" type="button" onclick="stopAction({{ $et1 }})" data-recordid="{{$et1}}"  data-types="{{$key->type}}" data-subject="{{$key->title}}" data-esttime="{{$formatted_time}}" data-date="{{$due_date}}" data-toggle="modal" data-work="{{$key->type}}" data-type="{{$key->title}}" data-target="#myModaltaskdetails" style="display: none;">
                                                Stop
                                            </button>
                                        </td>
                                    </tr>
                                    <?php } ?>

                                <?php $et1++;
                                 } ?>
                                 
                                <?php foreach ($mytask as $mtask) {

                                    $record = DB::table('todays_work')->where('emp_id',Auth::user()->id)->where('status',0)->where('todaywork_id',$et1)->where('work_status','Ready for Cheked')->count();
                                  
                                    if($mtask->priority=="Immediate")
                                    {
                                        $colorcode= $getalldatangeneral->Immediate;
                                    }elseif($mtask->priority=="Daily")
                                    {
                                            $colorcode= $getalldatangeneral->Daily;
                                    }
                                    elseif($mtask->priority=="Regular")
                                    {
                                            $colorcode= $getalldatangeneral->Regular;
                                    }elseif($mtask->priority=="Very Urgent")
                                    {
                                        $colorcode= $getalldatangeneral->veryurgent;
                                    }elseif($mtask->priority=="Urgent")
                                    {
                                        $colorcode= $getalldatangeneral->Urgent;
                                    }
                                    else{
                                        $colorcode= '#fff';
                                    }   
                                    ?>
                                    <tr>
                                    
                                        <td style="text-align: center;width: 2%!important"><?php echo $et1; ?></td>
                                        <td style="background:<?php echo $colorcode;?> !important;text-align: center;">{{$mtask->priority}}</td>
                                         <td style="text-align: center;">
                                         @if($mtask->whone=='Other')
                                            Other
                                         @else
                                            <?php
                                             if($mtask->whone == 'Member'){
                                             $customername = DB::table('customers')->where('id',$mtask->insurance_company)->first();
                                             }elseif($mtask->whone == 'Agent / Agency'){
                                             $agentname = DB::table('agents')->where('id',$mtask->insurance_company)->first();
                                             }elseif($mtask->whone == 'Insurance Company'){
                                             $companyname = DB::table('insurancecompany')->where('id',$mtask->insurance_company)->first();
                                             }
                                            ?>
                                                <a href="{{ url('employee/emplcustomeredit/' . $mtask->insurance_company) }}">{{ $customername->filename ?? '' }}</a>
                                                <a href="{{ url('employee/emplAgentedit/' . $mtask->insurance_company) }}">{{ $agentname->agent_id ?? '' }}</a>
                                            <a href="{{('employee/insurancecompany/' . $mtask->insurance_company . '/edit') }}">{{ $companyname->insuranceid ?? '' }}</a>

                                         @endif 
                                         </td>
                                         <td>
                                         @if($mtask->whone == 'Other')
                                            @else
                                                @if(isset($customername))
                                                    @if($customername->businesstype == 'Personal')
                                                    <a href="{{ url('employee/emplcustomeredit/' . $mtask->insurance_company . '') }}">{{ $customername->firstname }} {{ $customername->middlename }} {{ $customername->lastname }}</a>
                                                    @else
                                                    <a href="{{ url('employee/emplcustomeredit/' . $mtask->insurance_company . '') }}">{{ $customername->company_name }}</a>
                                                    @endif
                                                @elseif(isset($agentname))
                                                    @if($agentname->usertype == 'Agent')
                                                    <a href="{{ url('employee/emplAgentedit/' . $mtask->insurance_company) }}">{{ $agentname->fname }} {{ $agentname->mname }} {{ $agentname->lname }}</a>
                                                    @else
                                                    <a href="{{ url('employee/emplAgentedit/' . $mtask->insurance_company) }}">{{ $agentname->company_name }}</a>
                                                    @endif
                                                @elseif(isset($companyname))
                                                    @if($companyname->product_type == 'Personal')
                                                    <a href="{{('employee/insurancecompany/' . $mtask->insurance_company . '/edit') }}">{{ $companyname->fname }} {{ $companyname->mname }} {{ $companyname->lname }}</a>
                                                    @else
                                                    <a href="{{('employee/insurancecompany/' . $mtask->insurance_company . '/edit') }}">{{ $companyname->company_name }}</a>
                                                    @endif
                                                @endif
                                            @endif

                                         </td>
                                        
                                        <td>{{$mtask->title}}</td>
                                       

                                        <td>{!! $mtask->content !!}
                                      
                                        </td>

                                        <td style="text-align: center;">
                                            {{$mtask->etime}}    
                                        </td>
                                        <td style="width: 10% !important;text-align: center;">
                                        <?php 
                                    
                                         $due_datetask = date('m/d/Y', strtotime($mtask->duedate));
                                        ?>
                                            {{$due_datetask}}
                                        </td>
                                        <td><?php 
                                                $newDate = date('m/d/Y', strtotime($mtask->duedate . ' +25 days'));
                                            ?>
                                            {{ $newDate }}</td>

                                            <?php 
                                             $user_id = Auth::user()->id;
                                            $todayworkCount = DB::table('todays_work')->where('emp_id', $user_id)->where('todaywork_id', $et1)->where('status', '1')->count();
                                              $todayworkCountold = DB::table('todays_work')->where('emp_id', $user_id)->where('todaywork_id', $et1)->where('status', '0')->wherenotNull('work_status')->orderby('id','desc')->first();
                                              $todayworkCountols = DB::table('todays_work')->where('emp_id', $user_id)->where('todaywork_id', $et1)->where('status', '0')->wherenotNull('work_status')->count(); ?>
                                        
                                           <?php
                                        
                                            /* $status = "";
                                            $color = DB::table('general_settings')->first();
                                            
                                                if($mtask->status == 1) {
                                                    $status = "New";
                                                    $colorcode = $color->Work_Status_ColorPlaningsend;
                                                } elseif($mtask->status == 2) {
                                                    $status = "Received";
                                                    $colorcode = $color->Work_Status_ColorPlaningreceived;
                                                } elseif($mtask->status == 3) {
                                                    $status = "On Hold";
                                                    $colorcode = $color->Work_Status_ColorOn_Hold;
                                                } elseif($mtask->status == 4) {
                                                    $status = "Under Process";
                                                    $colorcode = $color->Work_Status_ColorWork_U_P;
                                                } elseif($mtask->status == 5) {
                                                    $status = "Waiting";
                                                    $colorcode = $color->Work_Status_ColorPlaningwaiting;
                                                } elseif($mtask->status == 6) {
                                                    $status = "Done";
                                                    $colorcode = $color->Work_Status_ColorPlaningwaitingdone;
                                                } */

                                            $status = "";
                                            $color = DB::table('general_settings')->first();
                                            if($todayworkCount == 1){

                                                    $status = "Work Started";
                                                    $colorcode = $color->Work_Status_ColorPlaning;
                                            } else if($todayworkCountols == 1 || $todayworkCountols > 1) {

                                                    $status = $todayworkCountold->work_status;
                                                    $colorcode = $color->Work_Status_ColorWork_U_P;
                                            } else {
                                                
                                                $todayworkCountold = DB::table('todays_work')->where('todaywork_id', $et1)->where('status', '0')->wherenotNull('work_status')->orderby('id','desc')->first();
                                                $todayworkCountols = DB::table('todays_work')->where('todaywork_id', $et1)->where('status', '0')->wherenotNull('work_status')->count();
                                                if($todayworkCountols == 1 || $todayworkCountols > 1) {
                                                $status = "Discussion";
                                                $colorcode = $color->Work_Status_ColorWork_U_P;
                                                } else {
                                                if($mtask->status == 1) {
                                                    $status = "New";
                                                    $colorcode = $color->Work_Status_ColorPlaningsend;
                                                } elseif($mtask->status == 2) {
                                                    $status = "Received";
                                                    $colorcode = $color->Work_Status_ColorPlaningreceived;
                                                } elseif($mtask->status == 3) {
                                                    $status = "On Hold";
                                                    $colorcode = $color->Work_Status_ColorOn_Hold;
                                                } elseif($mtask->status == 4) {
                                                    $status = "Under Process";
                                                    $colorcode = $color->Work_Status_ColorWork_U_P;
                                                } elseif($mtask->status == 5) {
                                                    $status = "Waiting";
                                                    $colorcode = $color->Work_Status_ColorPlaningwaiting;
                                                } elseif($mtask->status == 6) {
                                                    $status = "Done";
                                                    $colorcode = $color->Work_Status_ColorPlaningwaitingdone;
                                                }
                                                }
                                            }
                                           
                                           ?>

                                        <td style="background:!important;text-align: center; width:10% !important">
                                        <?php if($status == "New"){ ?>
                                            <img src="{{s3_public_url('dashboard/images/newimage.gif')}}" alt="" class="img-responsive">
                                            <?php } ?>
                                            {{$status}}
                                        </td>
                                             
                                        <!-- <td style="text-align: center;">

                                       
                                        $user_id = Auth::user()->id;
                                        $todayworkCount = DB::table('todays_work')->where('emp_id', $user_id)->where('todaywork_id', $et1)->count();
                                        ?>
                                            <button class="btn btn-primary start-btns" id="start-{{ $et1 }}" type="button" onclick="startAction({{ $et1 }}, this)" style="margin-left: 10px;" data-id="{{$mtask->id}}" data-types="{{$mtask->title}}" data-subject="{{$mtask->content}}" data-clientid="{{ $mtask->insurance_company }}" data-type="Task">
                                                Start
                                            </button>
                                            <button class="btn btn-danger stop-btns" id="stop-{{ $et1 }}" type="button" onclick="stopAction({{ $et1 }})" data-date="{{$due_datetask}}"  data-types="{{$mtask->title}}" data-subject="{{$mtask->content}}" data-clientid="{{$mtask->insurance_company}}" data-recordid="{{$et1}}" data-toggle="modal" data-work="{{$mtask->title}}" data-type="{{$mtask->content}}" data-esttime="@if(isset($mtask->etime)){{$mtask->etime}}@endif" data-target="#myModaltaskdetails" style="margin-left: 10px; display: none;">
                                                Stop
                                            </button>
                                        </td> -->

                                        <td style="text-align: center;">
                                            <button class="btn btn-primary start-btns" id="start-{{ $et1 }}" type="button" onclick="startAction({{ $et1 }}, this)" style="margin-left: 10px;" data-id="{{$mtask->id}}" data-types="{{$mtask->title}}" data-subject="{{$mtask->content}}" data-clientid="{{$mtask->insurance_company}}" data-type="Task">
                                                Start
                                            </button>
                                            <button class="btn btn-danger stop-btns" id="stop-{{ $et1 }}" type="button" onclick="stopAction({{ $et1 }})" data-date="{{$due_datetask}}"  data-types="{{$mtask->title}}" data-subject="{{$mtask->content}}" data-clientid="{{$mtask->insurance_company}}" data-recordid="{{$et1}}" data-toggle="modal" data-work="{{$mtask->title}}" data-type="{{$mtask->content}}" data-esttime="@if(isset($mtask->etime)){{$mtask->etime}}@endif" data-target="#myModaltaskdetails" style="margin-left: 10px; display: none;">
                                                Stop
                                            </button>
                                        </td>
                                        
                                    </tr>

                                <? $et1++;
                                }  

                                 foreach ($myworkgiven as $myworkgi) {

                                    $record = DB::table('todays_work')->where('emp_id',Auth::user()->id)->where('status',0)->where('todaywork_id',$et1)->where('work_status','Ready for Cheked')->count(); 

                                    $sos_duedate= $myworkgi->startdate;
                                        $today = date('Y-m-d');
                                        $reminder_date = date('Y-m-d', strtotime("-30 days",strtotime($sos_duedate)));
                                        $warningexp_date = date('Y-m-d', strtotime("-2 days", strtotime($sos_duedate)));
                                        $notification_date=date('Y-m-d',strtotime("-10 days",strtotime($sos_duedate)));

                                        $match_today=strtotime($today);
                                        $reminder_str_dates=strtotime($reminder_date);
                                        $warningexp_str_dates = strtotime($warningexp_date);
                                        $notification_str_date=strtotime($notification_date);

                                        if ($match_today > $reminder_str_dates) {
                                            $status = "New";
                                            $status = "Immediate";
                                            $status_class = "Immediate";
                                        } elseif ($match_today > $warningexp_str_dates || $match_today > $notification_str_date) {
                                            $status = "Urgent";
                                            $status_class = "Urgent";
                                        } elseif ($match_today < $reminder_str_dates) {
                                            $status = "Regular";
                                            $status_class = "Regular";
                                        } else {
                                            $status = '';
                                            $status_class = '';
                                        }

                                 if($status=="0")
                                {
                                    $colorcode= $getalldatangeneral->Immediate;

                                }elseif($status=="1")
                                {
                                        $colorcode= $getalldatangeneral->Daily;
                                }
                                elseif($status=="2")
                                {
                                        $colorcode= $getalldatangeneral->Regular;
                                }elseif($status=="3")
                                {
                                    $colorcode= $getalldatangeneral->veryurgent;
                                }elseif($status=="4")
                                {
                                    $colorcode= $getalldatangeneral->Urgent;
                                }
                                else{
                                    $colorcode= '#fff';
                                }      
                                ?>
                                
                                    <tr>

                                    <?php
                                    $customername = $companyname = $agentname = null;

                                    if ($myworkgi->client_type == 'member') {
                                        $customername = DB::table('customers')->where('id', $myworkgi->client_id_no)->first();
                                    } elseif ($myworkgi->client_type == 'agent_broker') {
                                        $agentname = DB::table('agents')->where('id', $myworkgi->client_id_no)->first();
                                    } elseif ($myworkgi->client_type == 'insurance_company') {
                                        $companyname = DB::table('insurancecompany')->where('id', $myworkgi->client_id_no)->first();
                                    }
                                    ?>
                                   
                                        <td style="text-align: center;width: 2%!important"><?php echo $et1; ?></td>
                                        
                                        <td style="background:<?php echo $colorcode;?> !important;text-align: center;" >
                                            <?= $status; ?>
                                            </td>
                                         <td style="text-align: center;">
                                        
                                         <?php if(isset($customername)){ ?>
                                            <a href="{{ url('employee/emplcustomeredit/' . $myworkgi->client_id_no) }}">{{ $customername->filename ?? '' }}</a>
                                           <?php } elseif(isset($agentname)){ 
                                            //dd($agentname);?>
                                            <a href="{{ url('employee/emplAgentedit/' . $myworkgi->client_id_no)}}">{{ $agentname->agent_id ?? '' }}</a>
                                            <?php } elseif(isset($companyname)){ 
                                                ?>
                                            <a href="{{ url('employee/insurancecompany/' . $myworkgi->client_id_no . '/edit') }}">{{ $companyname->insuranceid ?? '' }}</a>
                                                <?php }?>
                                         </td>
                                         <td>
                                         <?php if($myworkgi->client_type == 'Other'){ }else{
                                                if(isset($customername)){
                                                    if($customername->businesstype == 'Personal'){?>
                                                    <a href="{{ url('employee/emplcustomeredit/' . $myworkgi->client_id_no) }}">{{ $customername->fname }} {{ $customername->mname }} {{ $customername->lname }}</a>
                                                   <?php }else{ ?>
                                                    <a href="{{ url('employee/emplcustomeredit/' . $myworkgi->client_id_no) }}">{{ $customername->company_name }}</a>
                                                    <?php } 
                                                } else if(isset($agentname)){
                                                    //print_r($agentname);
                                                     
                                                    if($agentname->usertype == 'Agent'){ ?>
                                                    <a href="{{ url('employee/emplAgentedit/' . $myworkgi->client_id_no)}}">{{ $agentname->fname }} {{ $agentname->mname }} {{ $agentname->lname }}</a>
                                                    <?php }else{ ?>
                                                    <a href="{{ url('employee/emplAgentedit/' . $myworkgi->client_id_no)}}">{{ $agentname->company_name }}</a>
                                                    <?php } 
                                               } else if(isset($companyname)){ 
                                                //print_r($companyname);
                                                //exit();?>
                                                    <a href="{{ url('employee/insurancecompany/' . $myworkgi->client_id_no . '/edit') }}">{{ $companyname->company_name }}</a>
                                                   
                                              <?php }  
                                            }  ?>
                                           
                                        
                                         </td>
                                        
                                        <td>{{ 'Appointment' }}</td>
                                       

                                        <td>
                                        @php
                                            $allowedValues = ["Admin", "Agent/Broker", "Member"];
                                        @endphp

                                        @if(in_array($myworkgi->appointment_by, $allowedValues))
                                        {{$myworkgi->details}}
                                        @else
                                        <?php 
                                         /* $no = DB::table('tbl_requirements')->where('id',$myworkgi->typeid)->first();
                                        echo $myworkgi->regard_short . " - " . ($no->account_no ?? ''); */
                                        ?>
                                        @endif
                                      
                                        </td>

                                        <td style="text-align: center;">
                                            <?php 
                                           /*  $totaltme=DB::table('client_worknew')->where('typeid',$myworkgi->typeid)->first(); */
                                            ?>
                                            @php
                                            $allowedValues = ["Admin", "Agent/Broker", "Member"];
                                        @endphp

                                        @if(in_array($myworkgi->appointment_by, $allowedValues))
                                        {{ \Carbon\Carbon::parse($myworkgi->created_at)->format('i:s') }}

                                            @else
                                           
                                            @endif
                                                
                                        </td>   
                                        <td style="width: 10% !important;text-align: center;">
                                        
                                        <?php 
                                    
                                         $receivedate = date('m/d/Y', strtotime($myworkgi->startdate));
                                        ?>
                                            {{$receivedate}}
                                        </td>
                                        <td><?php 
                                                $newDate = date('m/d/Y', strtotime($myworkgi->startdate . ' +25 days'));
                                            ?>
                                            {{ $newDate }}</td>
                                            <?php 
                                             $user_id = Auth::user()->id;
                                        $todayworkCount = DB::table('todays_work')->where('emp_id', $user_id)->where('todaywork_id', $et1)->where('status', '1')->count();
                                        $todayworkCountold = DB::table('todays_work')->where('emp_id', $user_id)->where('todaywork_id', $et1)->where('status', '0')->wherenotNull('work_status')->orderby('id','desc')->first();
                                        $todayworkCountols = DB::table('todays_work')->where('emp_id', $user_id)->where('todaywork_id', $et1)->where('status', '0')->wherenotNull('work_status')->count(); 
                                        $colorcode='';
                                         if($myworkgi->status=='0')
                                         {                                            
                                            $colorcode=' #fef99b !important;';
                                         }elseif($myworkgi->status=='1')
                                         {
                                           $colorcode=' #9db92c !important;';
                                         }elseif($myworkgi->status=='2')
                                         {
                                            $colorcode=' #fd9800 !important;';
                                         }elseif($myworkgi->status=='3')
                                         {
                                            $colorcode=' #ffff00 !important;';
                                         }elseif($myworkgi->status=='4')
                                         {
                                            $colorcode=' #00ff2a !important;';
                                         }
                                        ?>
                                        <td style="text-align: center; width:10% !important;background-color:<?php echo $colorcode;?>">
                                        @if($todayworkCount == '1')
                                        Work Started
                                        @elseif($todayworkCountols == '1' || $todayworkCountols > '1')
                                        {{$todayworkCountold->work_status}}
                                        @else
                                        
                                            @if($myworkgi->status=='0')
                                            Work Allocate
                                            @elseif($myworkgi->status=='1')
                                            work Start
                                            @elseif($myworkgi->status=='2')
                                            Work Hold
                                            @elseif($myworkgi->status=='3')
                                            Work Under Process 
                                            @elseif($myworkgi->status=='4')
                                            Work Done
                                            @endif
                                        @endif
                                        </td>
                                             
                                        <!-- <td style="text-align: center;">
                                            
                                            @if(isset($myworkgi) && $myworkgi->appointment_attend == "No")
                                            <button class="btn btn-primary starts-btn" onclick="showAlert()" style="margin-left: 10px;" data-type="Mywork">
                                                Start
                                            </button>
                                            <script>
                                                function showAlert() {
                                                    alert("You need to go to the Appointment edit page and select 'Yes' for appointment attendance before starting the task.");
                                                }
                                            </script>
                                            @else
                                            <button class="btn btn-primary start-btns" id="start-{{ $et1 }}" type="button" onclick="startAction({{ $et1 }}, this)" style="margin-left: 10px;" data-id="{{$myworkgi->id}}" data-no="{{$no->account_no ?? ''}}" data-types="@if(isset($myworkgi->types)){{$myworkgi->types}}@endif" data-subject="@if(isset($myworkgi->services)){{$myworkgi->services}}@endif" data-clientid="{{$myworkgi->client_id_no}}" data-type="Mywork">

                                                Start
                                            </button>
                                            @endif
                                            
                                            <button class="btn btn-danger stop-btns" id="stop-{{ $et1 }}" onclick="stopAction({{ $et1 }})" data-date="{{$receivedate}}" data-recordid="{{$et1}}"  data-no="{{$no->account_no ?? ''}}" data-types="@if(isset($myworkgi->appointment_by)){{$myworkgi->appointment_by}}@endif" data-subject="@if(isset($myworkgi->services)){{$myworkgi->services}}@endif" data-clientid="{{$myworkgi->client_id_no}}" data-esttime="@if(isset($totaltme->work_estimatetime)){{$totaltme->work_estimatetime}}@else {{$myworkgi->startdate}}@endif" data-work="@if(isset($myworkgi->appointment_by)){{$myworkgi->appointment_by}}@endif" data-type="@if(isset($myworkgi->services)){{$myworkgi->services}}@endif" type="button"  data-toggle="modal" data-target="#myModaltaskdetails" style="margin-left: 10px; display: none;">
                                                Stop
                                            </button>
                                        </td> -->

                                        <td style="text-align: center;">
                                            <?php $app = DB::table('appointment')->where('id',$myworkgi->work_type_id)->first(); 
                                           /*  $app = DB::table('appointment')->where('id',$myworkgi->work_type_id)->first();  */

                                            ?>
                                            @if(isset($app) && $app->appointment_attend == "No")
                                            <button class="btn btn-primary starts-btn" onclick="showAlert()" style="margin-left: 10px;" data-type="Mywork">
                                                Start
                                            </button>
                                            <script>
                                                function showAlert() {
                                                    alert("You need to go to the Appointment edit page and select 'Yes' for appointment attendance before starting the task.");
                                                }
                                            </script>
                                            @else
                                            <button class="btn btn-primary start-btns" id="start-{{ $et1 }}" type="button" onclick="startAction({{ $et1 }}, this)" style="margin-left: 10px;" data-id="{{$myworkgi->id}}" data-no="{{$no->account_no ?? ''}}" data-types="@if(isset($myworkgi->types)){{$myworkgi->types}}@endif" data-subject="@if(isset($myworkgi->services)){{$myworkgi->services}}@endif" data-clientid="{{$myworkgi->client_id_no}}" data-type="Mywork">
                                                Start
                                            </button>
                                            @endif
                                            
                                            <button class="btn btn-danger stop-btns" id="stop-{{ $et1 }}" onclick="stopAction({{ $et1 }})" data-date="{{$receivedate}}" data-recordid="{{$et1}}"  data-no="{{$no->account_no ?? ''}}" data-types="@if(isset($myworkgi->types)){{$myworkgi->types}}@endif" data-subject="@if(isset($myworkgi->services)){{$myworkgi->services}}@endif" data-clientid="{{$myworkgi->client_id_no}}" data-esttime="@if(isset($totaltme->work_estimatetime)){{$totaltme->work_estimatetime}}@else {{$myworkgi->starttime}}@endif" data-work="@if(isset($myworkgi->types)){{$myworkgi->types}}@endif" data-type="@if(isset($myworkgi->services)){{$myworkgi->services}}@endif" type="button"  data-toggle="modal" data-target="#myModaltaskdetails" style="margin-left: 10px; display: none;">
                                                Stop
                                            </button>
                                        </td>

                                        
                                    </tr>

                                <? $et1++;
                                } 
                                 ?>
                                 
                            </tbody>

                        </table>

                    </div>
			</div>

            <script type="text/javascript">
        $(document).ready(function() {
            var table = $('#todays_work').DataTable({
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
           
    <script type="text/javascript">  
    $(document).ready(function() {

        var table = $('#neeuser').DataTable( {
        dom: 'frtlip',
                "columnDefs": [
                    {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1, 2]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0, 3]
                    }
                ],
            });

        var table = $('#remainder1').DataTable( {
        dom: 'frtlip',
                "columnDefs": [
                    {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1, 2]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0, 3]
                    }
                ],
            });

        var table = $('#remainders').DataTable( {
        dom: 'frtlip',
                "columnDefs": [
                    {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1, 2]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0, 3]
                    }
                ],
            });

            var table = $('#warning11').DataTable( {
        dom: 'frtlip',
                "columnDefs": [
                    {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1, 2]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0, 3]
                    }
                ],
                //"order": [[0, 'asc']],
            });
            
            var table = $('#remainder8').DataTable( {
                dom: 'frtlip',
                "columnDefs": [
                    {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1, 2]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0, 3]
                    }
                ],
            });

            var table = $('#warning12').DataTable( {
                dom: 'frtlip',
                "columnDefs": [
                    {
                        "searchable": true,
                        "orderable": true,
                        "targets": 0
                    },
                   
                ],
            });

            var table = $('#warning13').DataTable( {
                dom: 'frtlip',
                "columnDefs": [
                    {
                        "searchable": true,
                        "orderable": true,
                        "targets": 0
                    },
                   
                ],
            });
            var table = $('#warning14').DataTable( {
                dom: 'frtlip',
                "columnDefs": [
                    {
                        "searchable": true,
                        "orderable": true,
                        "targets": 0
                    },
                   
                ],
            });
            table.on('order.dt search.dt', function () {
                table.column(0, { search: 'applied', order: 'applied' })
                    .nodes()
                    .each(function (cell, i) {
                        cell.innerHTML = i + 1;
                    });
            }).draw();
            var table = $('#warning15').DataTable( {
                dom: 'frtlip',
                "columnDefs": [
                    {
                        "searchable": true,
                        "orderable": true,
                        "targets": 0
                    },
                   
                ],
            });

            var table = $('#pnoti1').DataTable( {  
                dom: 'frtlip',
                "columnDefs": [
                    {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1, 2]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0, 3]
                    }
                ],
            });

            var table = $('#notii11').DataTable( {  
                dom: 'frtlip',
                "columnDefs": [
                    {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1, 2]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0, 3]
                    }
                ],
            });

        var table = $('#remainder9').DataTable( {
        dom: 'frtlip',
                "columnDefs": [
                    {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1, 2]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0, 3]
                    }
                ],
        });

       
            var table = $('#remainder3').DataTable( {
        dom: 'frtlip',
                "columnDefs": [
                    {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1, 2]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0, 3]
                    }
                ],
            });
            var table = $('#remainderagent').DataTable( {
        dom: 'frtlip',
                "columnDefs": [
                    {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1, 2, 3]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0, 4]
                    }
                ],
            });
            
            var table = $('#remainder6').DataTable( {
        dom: 'frtlip',
                "columnDefs": [
                    {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1, 2]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0, 3]
                    }
                ],
            });
            var table = $('#remainder7').DataTable( {
        dom: 'frtlip',
                "columnDefs": [
                    {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1, 2]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0, 3]
                    }
                ],
            });
            var table = $('#wcustomer').DataTable( {
        dom: 'frtlip',
                "columnDefs": [
                    {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1, 2]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0, 3]
                    }
                ],
            });
        
            var table = $('#notificationtable').DataTable( {
        dom: 'frtlip',
                "columnDefs": [
                    {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1, 2]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0, 3]
                    }
                ],
            });

        });
</script>

		<div class="clearfix"></div>

        <!-- Modal Convesation Start-->

<div id="myModalcustomershseet" class="modal fade" role="dialog">

  <div class="modal-dialog" style="width:900px;">

    <form method="post" action="{{route('addcoversationsheets')}}" class="form-horizontal" enctype="multipart/form-data">

                  {{csrf_field()}}

    

    <!-- Modal content-->

    <div class="modal-content"  style="width:900px;">

      <div class="modal-header">

        <button type="button" class="close" data-dismiss="modal">&times;</button>

        <h4 class="modal-title">Conversation Sheet</h4>

      </div>

      <div class="modal-body"  style="width:900px;">

          <div style="max-width:700px; margin:0px auto;">

       <div class="row mt-3" style="margin-top:20px;">

           <div class="col-md-4">

               <div class="form-group">

               <div class="row">

                   <label class="control-label col-md-5 text-right" style="padding-right:28px!important;"><strong>Date:</strong></label>

                   <div class="col-md-5" style="padding-left:2px!important; padding-right:0px!important">

                    <!--<input type="text" class="form-control effective_date2"/>-->

                    <input type="text" name="date" id="date" class="form-control" value="{{date('m/d/Y')}}" placeholder="Date" readonly>

                   </div>

               </div>

               </div>

           </div>

            <div class="col-md-3">

                <div class="form-group">

                <div class="row">

               <label class="control-label col-md-3 text-right" style="padding-left: 0px; padding-right: 25px!important;" ><strong>Day:</strong></label>

               <div class="col-md-7" style="padding-right: 0px!important; padding-left: 0px;">

               <input type="text" name="day" id="day" class="form-control" placeholder="Day" value="{{date('l')}}" readonly>

               </div>

               </div>

               </div>

           </div>

            <div class="col-md-4">

                <div class="form-group">

                <div class="row">

                   <label class="control-label col-md-3"><strong>Time:</strong></label>

                   <div class="col-md-8" style="width: 174px;">

                        <input type="text" name="time" id="time" class="form-control" value="{{date("g:i a")}}" placeholder="Time" readonly>

                   </div>

               </div>

               </div>

           </div>

       </div>

       <div class="row">

       <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-5">

            <div class="row">

            <label class="control-label col-md-3 text-right" style="width:100px;"><strong>Select:</strong></label>

                <div class="col-md-8">

                    <div class="">

                    <select class="form-control fsc-input" name="type_user" id="type_user" required>
                        <option>Select</option>
                        <option>EE-User</option>
                        <option>Insurance Company</option>
                        <option>Member</option>
                        <option>Agent/Agency</option>
                    </select>

                    </div>

                    @if($errors->has('type_user'))

                        <span class="help-block">

                        <strong>{{ $errors->first('type_user') }}</strong>

                        </span>

                    @endif

                </div>

              

            </div>

       </div>

       

         <div class="form-group{{ $errors->has('conrelatedname') ? ' has-error' : '' }} col-md-7">

           <div class="row">

                <label class="control-label col-md-4" style=" text-align:right; width:122px;"><strong>Related to:</strong></label>

                   <div class="col-md-4">

                       <div class="">

                        <select class="form-control" name="conrelatedname" id="conrelatedname" required>

                              <option>Select</option>

                              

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

                   <div class="col-md-4" style="padding-left:6px; margin-top:3px;display:flex;">

                       <a href="#" class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModal" class="redius"><i class="fa fa-plus"></i></a>

                       <a href="#" class="btn btn-primary modalConveration" data-toggle="modal" data-target="#basicExampleModal3" class="redius"><i class="fa fa-minus"></i></a> 

                   </div>

           </div>

       </div>

       </div>

       <div class="form-group" id="employeeuserid" style="display:none;">

            <div class="row">

            <label class="control-label col-md-3 text-right" style="width:100px;"><strong>Employee/User:</strong></label>

                <div class="col-md-5">

                    <select class="form-control" name="employeeuserid" >

                        <option>Select</option>

                         @foreach($listemployeeuser as $employee)

                            <option value="{{$employee->id}}">{{$employee->fname}} {{$employee->mname}} {{$employee->lname}}</option>

                        @endforeach           

                    </select>

                </div>

               

            </div>

       </div>
       <div class="form-group" id="insurancecompanyid" style="display:none;">
            <div class="row">
            <label class="control-label col-md-3 text-right" style="width:100px;"><strong>Insurance Company :</strong></label>
                <div class="col-md-5">
                    <select class="form-control" name="insurancecompanyid">
                        <option value="">Select</option>
                        @foreach($insuranceCompany as $Company)
                            <option value="{{$Company->id}}">{{$Company->company_name}}</option>
                        @endforeach
                    </select>
                </div>
               
            </div>
       </div>
       
       <div class="form-group" id="customerid" style="display:none;">
            <div class="row">
            <label class="control-label col-md-3 text-right" style="width:100px;"><strong>Customer:</strong></label>
                <div class="col-md-5">
                    <select class="form-control" name="customerid" >
                        <option value="">Select</option>
                        @foreach($customers as $customer)
                            <option value="{{$customer->id}}">{{$customer->fname}} {{$customer->mname}} {{$customer->lname}}</option>
                        @endforeach                      
                    </select>
                </div>
               
            </div>
       </div>
       
       <div class="form-group" id="agentbrokerid" style="display:none;">
            <div class="row">
            <label class="control-label col-md-3 text-right" style="width:100px;"><strong>Agent / Agency:</strong></label>
                <div class="col-md-5">
                    <select class="form-control" name="agentbrokerid" >
                        <option value="">Select</option>
                        @foreach($agentBroker as $agt)
                            <option value="{{$agt->id}}">{{$agt->fname}} {{$agt->mname}} {{$agt->lname}}</option>
                        @endforeach                      
                    </select>
                </div>
               
            </div>
       </div>

       

        <!--<div class="form-group" id="vendorid" style="display:none;">-->

       <!--     <div class="row">-->

       <!--     <label class="control-label col-md-3 text-right" style="width:100px;"><strong>Vendor:</strong></label>-->

       <!--         <div class="col-md-5">-->

       <!--             <select class="form-control" name="vendorid">-->

       <!--                 <option>Select</option>-->

                        

       <!--             </select>-->

       <!--         </div>-->

               

       <!--     </div>-->

       <!--</div>-->

       

        <!-- <div class="form-group" id="otherid" style="display:none;">-->

       <!--    <div class="row">-->

       <!--         <label class="control-label col-md-3" style="width:100px; text-align:right; padding-left:0px!important;"><strong>Other :</strong></label>-->

       <!--            <div class="col-md-5">-->

       <!--                 <input type="text" class="form-control" name="otherid">-->

       <!--            </div>-->

                   

       <!--    </div>-->

       <!--</div>-->

       

        <div class="form-group">

            <div class="row">

                <label class="control-label col-md-3" style="width:100px; text-align:right; padding-left:0px!important;"><strong>Conversation:</strong></label>

                <div class="col-md-9">

                    <textarea rows="3" cols="12" class="form-control" name="condescription"> </textarea>

               </div>

            </div>

       </div>

       

        <div class="form-group">

           <div class="row">

                <label class="control-label col-md-3" style="width:100px; text-align:right; padding-left:0px!important;"><strong>Note:</strong></label>

                   <div class="col-md-9">

                  <textarea rows="3" cols="12" class="form-control" name="connotes"> </textarea>

                   </div>

           </div>

       </div>

       

        <div class="form-group">

            <div class="row" style="margin-left: 170px;">

            <label class="control-label col-md-3" style="width:100px; text-align:right; padding-left:0px!important;"><strong>&nbsp;</strong></label>

                <div class="col-md-2">

                    <input class="btn_new_save btn-primary1" id="recInsert" type="submit" name="submit" value="Save" style="
                            padding: 0px !important;
                            width:78px !important;
                            height:26px !important;
                            border: 0.6px solid #0F2A70;
                            background: #1885f2;
                            display: block;
                            border-radius: 11px !important;
                            width: 100%;
                            font-size: 16px;
                            font-weight: bold;
                            color: #fff;
                            padding: 6px 0;
                            margin-bottom: 20px;
                            text-align: center;
                        ">

			    </div>

				<div class="col-md-2">

					<a class="btn_new_cancel" data-dismiss="modal" style="
                            border: 0.6px solid #734848;
                            background: #c10b29;
                            display: block;
                            border-radius: 11px !important;
                            width: 100%;
                            font-size: 16px;
                            font-weight: bold;
                            color: #fff;
                            padding: 6px 0;
                            margin-bottom: 20px;
                            text-align: center;
                        ">Cancel</a>

               </div>

            </div>

       </div>

       

       

       </div>

      </div>

      <div class="modal-footer">

       <!-- <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>-->

      </div>

    </div>



    </form>

  </div>

</div> 

<!-- Modal Convesation End-->



<!--Modal Notes Start-->

<div id="myModalnotes" class="modal fade" role="dialog">

  <div class="modal-dialog" style="width:850px;">

    <form method="post" action="{{route('addnotesrelateds')}}" class="form-horizontal" enctype="multipart/form-data">

                  {{csrf_field()}}

                  

    

    <!-- Modal content-->

    <div class="modal-content">

      <div class="modal-header">

        <button type="button" class="close" data-dismiss="modal">&times;</button>

        <h4 class="modal-title"> Note</h4>

      </div>

      <div class="">

          <div style="max-width:750px; margin:0px auto;">

       <div class="row mt-3" style="margin-top:20px;">

           <div class="col-md-4">

               <div class="form-group">

               <div class="row">

                   <label class="control-label col-md-5 text-right"  style="padding-right:28px!important;" ><strong>Date:</strong></label>

                   <div class="col-md-6" style="padding-left:12px!important; padding-right:0px!important;">

                    <!--<input type="text" class="form-control effective_date2"/>-->

                    <input type="text" name="notedate" id="date2" class="form-control" value="{{date('m/d/Y')}}" placeholder="Date" readonly>

                   </div>

               </div>

               </div>

           </div>

            <div class="col-md-4">

                <div class="form-group">

                <div class="row">

               <label class="control-label col-md-4 text-right" style="padding-right:15px;"><strong>Day:</strong></label>

               <div class="col-md-6" style=" padding-right:0px!important; padding-left:0px!important;">

               <input type="text" name="noteday" id="day2" class="form-control" placeholder="Day" value="{{date('l')}}" readonly>

               </div>

               </div>

               </div>

           </div>

            <div class="col-md-4">

                <div class="form-group">

                <div class="row">

                   <label class="control-label col-md-3"><strong>Time:</strong></label>

                   <div class="col-md-5" style="padding-right:0px!important;">

                        <input type="text" name="notetime" id="time2" class="form-control" value="{{date("g:i a")}}" placeholder="Time" readonly>

                   </div>

               </div>

               </div>

           </div>

       </div>

            

    <div class="row">   

       <div class="form-group col-md-5">

            <div class="row">

            <label class="control-label col-md-3 text-right" style="width:110px;"><strong>Select:</strong></label>

                <div class="col-md-8" style="width: 193px; padding-right: 0px;">

                    <div class="">

                    <select class="form-control fsc-input" name="notetype_user" id="notetype_user" required>
                        <option value="">Select</option>
                        <option>EE-User</option>
                        <option>Insurance Company</option>
                        <option>Member</option>
                        <option>Agent/Agency</option>
                    </select>
                    

                    </div>

                </div>

              

            </div>

       </div>

       <div class="form-group{{ $errors->has('notesrelated') ? ' has-error' : '' }}  col-md-7">

           <div class="row">

                <label class="control-label col-md-4 text-right"><strong>Related to :</strong></label>

                   <div class="col-md-4">

                       <div class="">

                        <select class="form-control" name="noterelated" id="notesrelatedname" required>

                              <option>Select</option>

                              @foreach($notesRelated as $notesRelated)

                              <option value="{{$notesRelated->id}}">{{$notesRelated->notesrelated}}</option>

                              @endforeach

                        </select>

                        </div>

                        @if($errors->has('notesrelated'))

                            <span class="help-block">

                            <strong>{{ $errors->first('notesrelated') }}</strong>

                            </span>

                        @endif

                   </div>

                   <div class="col-md-4" style="padding-left:6px; margin-top:3px; padding-right:0px; text-align:right;">

                       <a href="#" class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModalNotes" class="redius"><i class="fa fa-plus"></i></a> 

                       <a href="#" class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModal4" class="redius"><i class="fa fa-minus"></i></a>

                   </div>

           </div>

       </div>

       

       </div>

       

       

       <!-- <div class="form-group" id="noteclientid" style="display:none;">-->

       <!--     <div class="row">-->

       <!--     <label class="control-label col-md-3 text-right" style="width:100px;"><strong>Client :</strong></label>-->

       <!--         <div class="col-md-5">-->

       <!--             <select class="form-control" name="noteclientid">-->

       <!--                 <option>Select</option>-->

                        

       <!--             </select>-->

       <!--         </div>-->

               

       <!--     </div>-->

       <!--</div>-->

       

       <div class="form-group" id="noteemployeeuserid" style="display:none;">

            <div class="row">

            <label class="control-label col-md-3 text-right" style="width:100px;"><strong>Employee/User:</strong></label>

                <div class="col-md-5">

                    <select class="form-control" name="noteemployeeuserid" >

                        <option>Select</option>

                        @foreach($listemployeeuser as $employee)

                            <option value="{{$employee->id}}">{{$employee->fname}} {{$employee->mname}} {{$employee->lname}}</option>

                        @endforeach      

                    </select>

                </div>

               

            </div>

       </div>
       <div class="form-group" id="noteinsurancecompanyid" style="display:none;">
            <div class="row">
            <label class="control-label col-md-3" style="width:120px; text-align:right; padding-left:0px!important;"><strong>Insurance Company :</strong> <span class="star-required">*</span></label>
                <div class="col-md-5">
                    <select class="form-control" name="noteinsurancecompanyid" id="noteinsurancecompany">
                        <option value="">Select</option>
                        @foreach($insuranceCompany as $Company)
                            <option value="{{$Company->id}}">{{$Company->company_name}}</option>
                        @endforeach
                    </select>
                </div>
               
            </div>
       </div>
       
       <div class="form-group" id="notecustomerid" style="display:none;">
            <div class="row">
            <label class="control-label col-md-3" style="width:120px; text-align:right; padding-left:0px!important;"><strong>Customer:</strong> <span class="star-required">*</span></label>
                <div class="col-md-5">
                    <select class="form-control" name="notecustomerid" id="notecustomername">
                        <option value="">Select</option>
                        @foreach($customers as $customer)
                            <option value="{{$customer->id}}">{{$customer->fname}} {{$customer->mname}} {{$customer->lname}}</option>
                        @endforeach                      
                    </select>
                </div>
               
            </div>
       </div>
       
       <div class="form-group" id="noteagentbrokerid" style="display:none;">
            <div class="row">
            <label class="control-label col-md-3" style="width:120px; text-align:right; padding-left:0px!important;"><strong>Agent / Agency:</strong> <span class="star-required">*</span></label>
                <div class="col-md-5">
                    <select class="form-control" name="noteagentagency" id="noteagentagency">
                        <option value="">Select</option>
                        @foreach($agentBroker as $agt)
                            <option value="{{$agt->id}}">{{$agt->fname}} {{$agt->mname}} {{$agt->lname}}</option>
                        @endforeach                      
                    </select>
                </div>
               
            </div>
       </div>

       

       <!--<div class="form-group" id="notevendorid" style="display:none;">-->

       <!--     <div class="row">-->

            

       <!--     <label class="control-label col-md-3 text-right" style="width:110px;"><strong>Vendor :</strong></label>-->

       <!--         <div class="col-md-5">-->

       <!--             <select class="form-control" name="notevendorid">-->

       <!--                 <option>Select</option>-->

                        

       <!--             </select>-->

       <!--         </div>-->

               

       <!--     </div>-->

       <!--</div>-->

       

       <!--<div class="form-group" id="noteotherid" style="display:none;">-->

       <!--    <div class="row">-->

                

       <!--         <label class="control-label col-md-3 text-right" style="width:110px;"><strong>Other :</strong></label>-->

       <!--            <div class="col-md-5">-->

       <!--                 <input type="text" class="form-control" name="noteotherid">-->

       <!--            </div>-->

                   

       <!--    </div>-->

       <!--</div>-->

       

       



       

        <div class="form-group">

            <div class="row">

                <label class="control-label col-md-3" style="width:110px; text-align:right; padding-left:0px!important; white-space:nowrap"><strong>Types of Note:</strong></label>

                <div class="col-md-5">

                    <select class="form-control" name="notesrelatedcat" id="notesrelatedcat" required>

                        <option>Permenant Note</option>

                        <option>Temporary  Note</option>

                    </select>

               </div>

            </div>

       </div>

       

        <div class="form-group">

           <div class="row">

                <label class="control-label col-md-3" style="width:110px; text-align:right; padding-left:0px!important;"><strong>Note:</strong></label>

                   <div class="col-md-9" style="padding-right:10px;">

                  <textarea rows="3" cols="12" class="form-control" name="notes"> </textarea>

                   </div>

           </div>

       </div>

       

        <div class="form-group">

            <div class="row" style="margin-left: 170px;">

            <label class="control-label col-md-3" style="width:110px; text-align:right; padding-left:0px!important;"><strong>&nbsp;</strong></label>

                <div class="col-md-2">

                    <input class="btn_new_save btn-primary1" id="recInsert2" type="submit" name="submit" value="Save" style="
                            padding: 0px !important;
                            width:78px !important;
                            height:26px !important;
                            border: 0.6px solid #0F2A70;
                            background: #1885f2;
                            display: block;
                            border-radius: 11px !important;
                            width: 100%;
                            font-size: 16px;
                            font-weight: bold;
                            color: #fff;
                            padding: 6px 0;
                            margin-bottom: 20px;
                            text-align: center;
                        ">

			    </div>

				<div class="col-md-2">

					<a class="btn_new_cancel" data-dismiss="modal" style="
                            border: 0.6px solid #734848;
                            background: #c10b29;
                            display: block;
                            border-radius: 11px !important;
                            width: 100%;
                            font-size: 16px;
                            font-weight: bold;
                            color: #fff;
                            padding: 6px 0;
                            margin-bottom: 20px;
                            text-align: center;
                        ">Cancel</a>

               </div>

            </div>

       </div>
    
       </div>

      </div>

      <div class="modal-footer">

       <!-- <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>-->

      </div>

    </div>

    </form>

  </div>

</div> 

<!--Modal Notes End-->

    

 <!--Add plus Notes Value Model Start-->

    <div class="modal fade" id="basicExampleModalNotes" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

   <div class="modal-dialog" role="document">

      <div class="modal-content">

         <div class="modal-header">

              <button type="button" class="close" data-dismiss="modal" aria-label="Close">

            <span aria-hidden="true">&times;</span>

            </button>

            <h4 class="modal-title" id="exampleModalLabel">Related to Notes</h4>

         </div>

         <form action="" method="post" id="ajax2">

            {{csrf_field()}}

            <div class="modal-body">

               <input type="text" id="newnotesrelated" name="newopt2"  class="form-control" placeholder="Related Name"/>

            </div>

            <div class="modal-footer">

               <button type="button" id="notesrelated" class="btn btn-primary">Save</button>

               <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>

            </div>

         </form>

      </div>

   </div>

</div>

@if (session()->has('warning'))
<script>
    $(document).ready(function () {
        $('#myModalruleeee').modal('show');
        //alert("ghj");
    });
</script>
@endif


<?php
$today = date('m/d/Y');
$todayrules = DB::table('rules as rules')->select('rules.*',"t3.firstName_1","t3.lastName_1") ->leftJoin('employees as t3', function($join){ $join->on('t3.id', '=', 'rules.employee_id');})
->where('rules.type','=','Resposibilty')
->where('rules.employee_id', Auth::user()->id)->where(function ($query) use ($today) {
    $query->where('rules.date', '=', $today)
        ->orWhere('rules.respon_type', '=', 'Daily');
})->get();
$todaycount = count($todayrules);
?>

<?php if($todaycount != 0) { ?>
    <div class="modal fade" id="myModalruleeee" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" style="max-width: 750px;">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title w-100 text-center">Daily Responsibility</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body p-3">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped mb-0" id="pnoti1">
                        <thead class="thead-dark">
                            <tr class="text-center">
                            <th>No.</th>
                            <th>Priority</th>
                            <th>Type</th>
                            <th>Subject / Title</th>
                            <th>Est. Time</th>
                            <th>Due Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                       <?php $rulecounter = 1; ?>
                        @foreach($todayrules as $rule)
                    <?php
                    $howmanytimes = DB::table('todays_work')->where('emp_id',Auth::user()->id)->where('status',0)->where('type','Resposibilty')->where('subject',$key->title)->get();
                    $lastRecord = DB::table('todays_work')->where('emp_id',Auth::user()->id)->where('status',0)->where('type','Resposibilty')->where('subject',$key->title)->orderby('id','desc')->first();
                    if(isset($lastRecord)){
                    $interval = 8 / $key->howmany_time;
                    $showDuration = \Carbon\Carbon::parse($lastRecord->created_at)->addHours($interval);
                    $current = \Carbon\Carbon::now('Asia/Kolkata');
                    }
                    $show = true;
                    if ($lastRecord) {
                        if ($showDuration->greaterThan($current)) {
                            $show = false;
                        }
                    }
                    ?>
                    <?php if ($show) { ?>
                        <tr <?php if ($rule->howmany_time == count($howmanytimes)){ ?>  style="display:none;" <?php }  ?>>
                        <td>{{ $rulecounter }}</td>
                        <td>{{ $rule->respon_type }}</td>
                        <td>{{ $rule->type }}</td>
                        <td>{{ $rule->title }}</td>
                        <?php
                        $choose_time=explode(',',$rule->choose_time);
                        $choose_sec=explode(',',$rule->choose_sec);
                        $totaltime=array_sum($choose_sec);      
                        $hours = floor($totaltime / 60);
                        $minutes = $totaltime % 60;
                        $formatted_time = sprintf('%02d:%02d', $hours, $minutes);
                        ?>
                        <td>{{ $formatted_time }}</td>
                        <?php $record = DB::table('todays_work')->where('emp_id',Auth::user()->user_id)->where('type','Resposibilty')->where('subject',$rule->title)->orderby('id','desc')->first(); 
                              $today = date('m/d/Y');
                        ?>
                        <td><?php if($rule->respon_type =="Monthly"){
                                $originalDate = new DateTime($rule->date);
                                $originalDate->modify('+1 month');
                                
                                // Get the due date formatted as m/d/Y
                                $due_date = $originalDate->format('m/d/Y');
                            } else if($rule->respon_type =="Weekly"){
                                $originalDate = new DateTime($rule->date);

                                // Subtract one week
                                $originalDate->modify('+1 week');

                                // Get the due date formatted as m/d/Y
                                $due_date = $originalDate->format('m/d/Y');
                            } else if($rule->respon_type =="Quarterly"){
                                $originalDate = new DateTime($rule->date);

                                // Subtract three months
                                $originalDate->modify('+3 months');

                                // Store the original day to check later
                                $due_date = $originalDate->format('m/d/Y');
                            } else if($rule->respon_type =="Daily"){
                                $originalDate = new DateTime($rule->date);

                                // Subtract one day
                                $originalDate->modify('+1 day');

                                // Get the due date formatted as m/d/Y
                                $due_date = $originalDate->format('m/d/Y');
                            } else if($rule->respon_type =="Regular"){
                                $originalDate = new DateTime($rule->date);

                                // Subtract one day
                                $originalDate->modify('+1 day');

                                // Get the due date formatted as m/d/Y
                                $due_date = $originalDate->format('m/d/Y');
                            } else { ?>--<? } ?>
                            <?php if($rule->respon_type == "Daily"){
                                        if(isset($record)) {
                                            if($record->time == $today){
                                            echo $today;
                                            } else {
                                            $newDate = new DateTime($record->time);
                                            echo $newDate->modify('+1 day')->format('m/d/Y');
                                            }
                                        } else {
                                            echo $due_date;
                                        }
                                    } else { ?>
                                    {{$due_date}}
                            <?php } ?></td>
                        <td><a href="#" data-dismiss="modal" onclick="scrollToWork()">
                        <img src="{{ s3_public_url('storage/insuranceCompanylogo/Conv.png') }}" style="height: 20px; width:20px; object-fit:contain;">
                            </a></td>
                    </tr>
                    <?php } ?>
                    <?php $rulecounter++; ?>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php } ?>

<script>
function scrollToWork() {
    setTimeout(() => {
        const el = document.getElementById('todays_work');
        if (el) el.scrollIntoView({ behavior: 'smooth' });
    }, 500);
}
</script>

 <!--Add plus value Model End-->

     <?php 

     if (!function_exists('time_to_decimal')) {
    function time_to_decimal($time)

     {

         $timeArr = explode(':', $time);

         $decTime = (($timeArr[0]*60) + ($timeArr[1]) + ($timeArr[2]/60))/60;

         return $decTime;

     }
     }
     $sum = 0;

     foreach($decimal1 as $del)

     {

         $total = date("H:i:s",strtotime($del->total));

         if($del->breaktime==NULL)

         {

             $breaktime = '00:00:00';

         }

         else

         {

             $breaktime = date("H:i:s",strtotime($del->breaktime));

         }



         if($del->breaktime1==NULL)

         {

             $breaktime1 = '00:00:00';

         }

         else

         {

             $breaktime1 = date("H:i:s",strtotime($del->breaktime1));

         }

         $all = time_to_decimal($total) - (time_to_decimal($breaktime) + time_to_decimal($breaktime1));

         $all;

         $sum += $all;

     }

     if(empty($emp_schedule->emp_out))

     {

        $currenttime = 0; // Default value
        $sum1 = $sum + $currenttime;

     }

     else

     {

         $sum1 = $sum;    

     }?>

     <span style="float:right;padding-right:10px">Total Hours <?php echo round($sum1, 2);?></span></h2>

 </div>

    <!-- <div class="lunch-clock-time-text">

     <div class="lunch-clock-schedule">
    

        <h3><span>Schedule Time :</span> @if(empty($empschedule->clockin))<span>00:00 PM To 00:00 PM</span>@else <span>{{$empschedule->clockin}} To {{$empschedule->clockout}}</span> @endif</h3>

        <div class="week">Today is Week day. If you Time start then Contact Your Administration</div>

        <div class="lunch-clock-schedule-left">

           <p><span>Time In : @if(empty($emp_schedule->emp_in)) 00:00 @else {{date("h:i A",strtotime($emp_schedule->emp_in))}} @endif</span></p>

           @if(empty($emp_schedule->launch_in)) @else

           <p><span>Break In : {{date("h:i A",strtotime($emp_schedule->launch_in))}} </span></p>

           @endif

           @if(empty($emp_schedule->launch_in_second)) @else

           <p><span>Break In Second: {{date("h:i A",strtotime($emp_schedule->launch_in_second))}} </span></p>

           @endif

       </div>

       <div class="lunch-clock-schedule-right">

           <p><span>Time Out : @if(empty($emp_schedule->emp_out)) 00:00 @else {{date("h:i A",strtotime($emp_schedule->emp_out))}} @endif</span></p>

           @if(empty($emp_schedule->launch_out)) @else

           <p><span>Break Out : {{date("h:i A",strtotime($emp_schedule->launch_out))}} </span></p>

           @endif

           @if(empty($emp_schedule->launch_out_second)) @else

           <p><span>Break Out Second: {{date("h:i A",strtotime($emp_schedule->launch_out_second))}} </span></p>

           @endif

       </div> 

   </div>

</div> -->

<?php //echo "<pre>";print_r($timers);?>

<?php if(isset($timers)){ ?>

<div class="lunch-clock-time-buttons">

 <div class="lunch-clock-time-buttons">

    @if(empty($emp_schedule->emp_in))

    @if(empty($empschedule->clockin))

    @else

                        <?php //echo date('h:i A');

                        $newtime = strtotime(date('h:i A'));

                        $starttime = strtotime($empschedule->clockin)-(15 *60);

                        $date = date('h:i A',$starttime);

                        $st = strtotime($date); 

                        $starttime1 = strtotime($empschedule->clockin)+(15 *60);

                        $date1 = date('h:i A',$starttime1);

                        $st1 = strtotime($date1); 

                        ?>

                        @endif

                        <div class="col-md-6">

                           <form method="post" action="{{route('home.store')}}" class="" id="businessname" name="businessname" enctype="multipart/form-data">

                              {{csrf_field()}}

                              <input type="hidden" name="emp_in_date" value="{{date('Y-m-d')}}">

                              <input type="hidden" name="emp_in" value="{{date('Y-m-d H:i:m')}}">

                              <input type="hidden" name="employee_id" value="{{Auth::user()->user_id}}">

                              @if(empty($empschedule->clockin))

                              <a class="btn lun-btn-out btn-success icon-btn" href="#" data-toggle="modal" data-target="#myModal4">Start</a>

                              @else

                              @if($st < $newtime)
                                        @if($st1 < $newtime)
                                                                
                                                    @if(!empty($timer->after_code))

                                                    <input class="btn btn-success icon-btn" type="submit" name="submit" value="Start">       

                                                    @else 
                                                               
                                                            @if($schedule->is_schedule_rule == 0)

                                                            <input class="btn btn-success icon-btn" type="submit" name="submit" value="Start">

                                                            @else

                                                            <a class="btn lun-btn-out btn-success icon-btn addaftercheck" href="#" data-toggle="modal" data-target="#myModal2">Start</a>

                                                            @endif

                                                    @endif

                                        @else

                              <input class="btn btn-success icon-btn" type="submit" name="submit" value="Start"> 

                              @endif



                              @else

                              @if(! empty($timer->after_code))

                              <input class="btn btn-success icon-btn" type="submit" name="submit" value="Start">       

                              @else 
                                <?php 
                               if($employee->types==1)
                               {    ?>
                                <input class="btn btn-success icon-btn" type="submit" name="submit" value="Start">
                               <?php }else{ ?>
                                        @if($schedule->is_schedule_rule == 0)

                                        <input class="btn btn-success icon-btn" type="submit" name="submit" value="Start">

                                        @else

                                        <a class="btn lun-btn-out btn-success icon-btn addaftercheck" href="#" data-toggle="modal" data-target="#myModal2">Start</a>

                                        @endif            
                                <?php 
                               }
                               ?>
                              

                              @endif

                              @endif

                              @endif

                          </form>

                      </div>

                      @else

                      @if(empty($emp_schedule->launch_in))

                      <?php if(isset($timers) && $timers->allowbreakcount>0){ ?>

                      <div class="col-md-6">

                       <form method="post" action="{{route('home.update',$emp_schedule->id)}}" class="gg" enctype="multipart/form-data">

                          {{csrf_field()}}{{method_field('PATCH')}}

                          <input type="hidden" name="launch_in" value="{{date('Y-m-d H:i:s')}}">

                          <input class="btn btn-success icon-btn" type="submit" name="submit" value="LUNCH IN">

                      </form>

                  </div>

              <?php } ?>

                  @else

                  @if($emp_schedule->launch_out)

                  @if($emp_schedule->launch_in_second)



                  @if($emp_schedule->launch_out_second)



                  @else

                  <?php if(isset($timers) && $timers->allowbreakcount>1){ ?>

                  <div class="col-md-6">

                   <form method="post" action="{{route('home.update',$emp_schedule->id)}}" class="" enctype="multipart/form-data">

                      {{csrf_field()}}{{method_field('PATCH')}}

                      <input type="hidden" name="launch_in" value="{{$emp_schedule->launch_in}}">

                      <input type="hidden" name="launch_out" value="{{$emp_schedule->launch_out}}">

                      <input type="hidden" name="launch_in_second" value="{{$emp_schedule->launch_in_second}}">

                      <input type="hidden" name="launch_out_second" value="{{date('Y-m-d H:i:s')}}">

                      <input class="btn btn-success icon-btn" type="submit" name="submit" value="LUNCH OUT SECOND">

                  </form>

              </div>

          <?php } ?>

              @endif

              @else

              @if(empty($emp_schedule->emp_out))

              <?php if(isset($timers) && $timers->allowbreakcount>1){ ?>

              <div class="col-md-6">

               <form method="post" action="{{route('home.update',$emp_schedule->id)}}" class="" enctype="multipart/form-data">

                  {{csrf_field()}}{{method_field('PATCH')}}

                  <input type="hidden" name="launch_in" value="{{$emp_schedule->launch_in}}">

                  <input type="hidden" name="launch_out" value="{{$emp_schedule->launch_out}}">

                  <input type="hidden" name="launch_in_second" value="{{date('Y-m-d H:i:s')}}">

                  <input class="btn btn-success icon-btn" type="submit" name="submit" value="LUNCH IN SECOND">

              </form>

          </div>

      <?php } ?>

          @endif @endif



          @else

          <?php if(isset($timers) && $timers->allowbreakcount>0){ ?>

          <div class="col-md-6">

           <form method="post" action="{{route('home.update',$emp_schedule->id)}}" class="" enctype="multipart/form-data">

              {{csrf_field()}}{{method_field('PATCH')}}

              <input type="hidden" name="launch_in" value="{{$emp_schedule->launch_in}}">

              <input type="hidden" name="launch_out" value="{{date('Y-m-d H:i:s')}}">

              <input class="btn btn-success icon-btn" type="submit" name="submit" value="LUNCH OUT">

          </form>

      </div>

  <?php } ?>

      @endif

      @endif

      @endif

      @if(empty($emp_schedule->emp_out))

      <div class="col-md-6">

       @if(empty($emp_schedule->launch_in))

       @if(empty($emp_schedule->emp_in))

       <a class="btn lun-btn-out btn-danger icon-btn " href="#" data-toggle="modal" data-target="#myModal">Clock Out / Day Out</a>

       @else

       <?php $newtime = strtotime(date('h:i A'));

       $starttime2 = strtotime($empschedule->clockout)-(15 *60);

       $date2 = date('h:i A',$starttime2);

       $st2 = strtotime($date2); 

       $starttime3 = strtotime($empschedule->clockout)+(15 *60);

       $date3 = date('h:i A',$starttime3);

       $st3 = strtotime($date3); 

       ?>

       @if($st2 < $newtime)

       @if($st3 < $newtime)

       @if(! empty($timer->before_code))

       <a class="btn lun-btn-out btn-danger icon-btn " href="#" data-toggle="modal" data-target="#myModal">Clock Out / Day Out</a>       

       @else 

       <a class="btn lun-btn-out btn-danger icon-btn" href="#" data-toggle="modal" data-target="#myModalbefore">Clock Out / Day Out</a>

       @endif

       @else

       <a class="btn lun-btn-out btn-danger icon-btn" href="#" data-toggle="modal" data-target="#myModal">Clock Out / Day Out</a>

       @endif

       @else

       @if(! empty($timer->before_code))

       <a class="btn lun-btn-out btn-danger icon-btn " href="#" data-toggle="modal" data-target="#myModal">Clock Out / Day Out</a>      

       @else 

       <a class="btn lun-btn-out btn-danger icon-btn" href="#" data-toggle="modal" data-target="#myModalbefore">Clock Out / Day Out</a>

       @endif

       @endif

       @endif

       @else

       @if($emp_schedule->launch_out)

       <?php $newtime = strtotime(date('h:i A'));

       $starttime2 = strtotime($empschedule->clockout)-(15 *60);

       $date2 = date('h:i A',$starttime2);

       $st2 = strtotime($date2); 

       $starttime3 = strtotime($empschedule->clockout)+(15 *60);

       $date3 = date('h:i A',$starttime3);

       $st3 = strtotime($date3); 

       ?>

       @if($st2 < $newtime)

       @if($st3 < $newtime)

       @if(! empty($timer->before_code))

       <a class="btn lun-btn-out btn-danger icon-btn " href="#" data-toggle="modal" data-target="#myModal">Clock Out / Day Out</a>       

       @else 

       <a class="btn lun-btn-out btn-danger icon-btn" href="#" data-toggle="modal" data-target="#myModalbefore">Clock Out / Day Out</a>

       @endif

       @else

       <a class="btn lun-btn-out btn-danger icon-btn " href="#" data-toggle="modal" data-target="#myModal">Clock Out / Day Out</a>

       @endif

       @else

       @if(! empty($timer->before_code))

       <a class="btn lun-btn-out btn-danger icon-btn " href="#" data-toggle="modal" data-target="#myModal">Clock Out / Day Out</a>      

       @else 


        <?php if(isset($emp_schedule->launch_out) && $emp_schedule->launch_out !=''){?>

       <a class="btn lun-btn-out btn-danger icon-btn " href="#" data-toggle="modal" data-target="#myModal">Clock Out / Day Out</a> 

       <?}?>

       @endif

       @endif

       @else

        <?php if( isset($emp_schedule->launch_out_second) && $emp_schedule->launch_out_second !=''){?>

       <a class="btn lun-btn-out btn-danger icon-btn " href="#" data-toggle="modal" data-target="#myModal3">Clock Out / Day Out</a>

       <?}?>

       @endif

       @endif

   </div>

   <?php if( isset($emp_schedule->launch_out) && $emp_schedule->launch_out ==''){?>

       <label>Note : If you want to clock out, please break out first.</label>

       <?}?>

       <?php if(isset($emp_schedule->launch_out_second) && $emp_schedule->launch_out_second ==''){?>

       <label>Note : If you want to clock out, please break out first.</label>

       <?}?>

   @else

   <style>

       .gg{display:none;}

   </style>

   @endif

   @if(empty($emp_schedule->launch_out))

   <div class="col-md-12" style="padding:15px;">

    @else

    <div class="col-md-6">

        @endif

        <a class="btn note-btn btn-primary" href="#" data-toggle="modal" style="width: 100%;border: 1px solid #222;background:#ffcc00;color:#222;" data-target="#myModal1">Note</a>

    </div>

</div>

</div>

</div>

<?php  }/*else {

    echo "Please set schedule and total break minutes.";

} */ ?>

</div>


</div>

</div>

</section>

</div>

@if(empty($emp_schedule->emp_in))

@else 

<div class="modal fade" id="myModal" role="dialog">

   <div class="modal-dialog">


      <div class="modal-content">

         <div class="modal-header">

             <h4 class="modal-title">Clock Out</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>


        </div>

        <div class="modal-body">

            <form method="post" action="{{route('home.update',$emp_schedule->id)}}" class="" id="businessname" name="businessname" enctype="multipart/form-data">

               {{csrf_field()}}{{method_field('PATCH')}}

               <input type="hidden" name="launch_in" value="{{$emp_schedule->launch_in}}">

               <input type="hidden" name="launch_out" value="{{$emp_schedule->launch_out}}">

               <input type="hidden" name="emp_out" value="{{date('Y-m-d H:i:s')}}">

               <div class="form-group">

                  <label for="exampleInputEmail1">Employee Code :</label>

                  <input type="text" class="form-control" value="{{$employee->employee_id}}">  

              </div>

              <div class="form-group">

                  <label for="exampleInputEmail1">Work</label>

                  <textarea class="form-control" required name="work"></textarea>

              </div>



              <input class="btn btn-success icon-btn" type="submit" name="submit" value="End">

          </form>

      </div>

  </div>

</div>

</div>

@endif

<div class="modal fade" id="myModal1" role="dialog">

   <div class="modal-dialog">

      <div class="modal-content">

         <div class="modal-header">

             <h4 class="modal-title">Note</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>


        </div>

        <div class="modal-body">

            <form method="post" action="@if(empty($emp_schedule->emp_in)) {{route('home.store')}} @else {{route('home.update',$emp_schedule->id)}} @endif" class="" id="businessname" name="businessname" enctype="multipart/form-data">

               {{csrf_field()}}

               @if(empty($emp_schedule->emp_in))

               <input type="hidden" name="emp_in_date" value="{{date('m/d/Y')}}">

               <input type="hidden" class="form-control" value="{{Auth::user()->user_id}}" name="employee_id">

               @else 

               {{method_field('PATCH')}}

               <input type="hidden" name="launch_in" value="{{$emp_schedule->launch_in}}">

               <input type="hidden" name="launch_out" value="{{$emp_schedule->launch_out}}">

               @endif

               <div class="form-group">

                  <label for="exampleInputEmail1">Employee Code :</label>

                  <input type="text" class="form-control" value="{{$employee->employee_id}}">  

              </div>

              <div class="form-group">

                  <label for="exampleInputPassword1">Note</label>

                  <textarea class="form-control" id="txtEditor" cols="55" name="note"></textarea>

                  <input type="hidden" class="form-control" value="note1" name="note1">

              </div>

              <input class="btn btn-success icon-btn"  type="submit" name="submit" value="Note">

          </form>

      </div>

  </div>

</div>

</div>



<div class="modal fade" id="myModal2" role="dialog">

   <div class="modal-dialog">

      <div class="modal-content">

         <div class="modal-header">

             <h4 class="modal-title">Start Timer</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>


        </div>

        <form action="@if(empty($timer->id)){{route('home.store')}} @else {{route('home.update',$timer->id)}} @endif" method="post" id="superid">

         <div class="modal-body">

            <p id="sk" style="background-color: #F36A5A !important; padding:10px; width:100%;color:#fff">You can clock in 15 minute before your schedule time. You are early .You can log in your schedule time Or You can contact Your Supervisor.</p>





            <div class="col-md-12">

                <div class="col-md-12">



                    {{ csrf_field() }} @if(empty($timer->id)) @else {{method_field('PATCH')}} @endif

                    <div class="form-group has-feedback">

                        <label for="password"  class="col-md-4 control-label">

                          Supervisor Name:

                      </label>

                      <div class="col-md-8  inputGroupContainer mb-15">

                        <div class="input-group"> 

                            <select name="supervisorname" id="supervisorname" class="form-control fsc-input">

                                <option value="">--- Select---</option> 

                                @foreach($emp22 as $ep)

                                 

                                @endforeach

                            </select>



                            <span class="glyphicon form-control-feedback"></span>

                            <span class="help-block with-errors"></span>

                        </div>

                    </div>

                </div>

                <br>

                <br>

                <div class="form-group has-feedback">

                    <label for="confirmPassword"  class="col-md-4 control-label">

                       Supervisor Code

                   </label>

                   <div class="col-md-8  inputGroupContainer mb-15">

                    <div class="input-group">

                        <input type="password" class="form-control aftercodes" required name="code" placeholder="Please Enter Your Code">

                        <span class="glyphicon form-control-feedback"></span>

                        <span class="help-block with-errors"></span>

                    </div>

                </div>

            </div>

            <br>

            <div class="form-group has-feedback">

                    <label for="confirmPassword"  class="col-md-4 control-label">

                       Reason

                   </label>

                   <div class="col-md-8  inputGroupContainer mb-15">

                    <div class="input-group">

                        <input type="text" class="form-control" required name="reason" placeholder="Please Enter Your reason">

                        <span class="glyphicon form-control-feedback"></span>

                        <span class="help-block with-errors"></span>

                    </div>

                </div>

            </div>



            <br>



        </div> </div>

    </div>

    <div class="modal-footer">
        <div class="button-box">
            <ul>
                <li>
                    <input type="submit" value="Supervisor" class="btn_new_save btn-primary1">
                </li>
                <li>
                    <button type="button" class="btn_new_cancel" data-dismiss="modal">Cancel</button>
                </li>
            </ul>
        </div>
    </div>

</form>

</div>

</div>

</div>



<div class="modal fade" id="myModalbefore" role="dialog">

   <div class="modal-dialog">


      <div class="modal-content">

         <div class="modal-header">

             <h4 class="modal-title">End Timer</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>


        </div>

        <form action="@if(empty($timer->id)){{route('home.store')}} @else {{route('home.update',$timer->id)}} @endif" method="post" id="superid1">

         <div class="modal-body">

            <p id="skbefore" style="background-color: #F36A5A !important; padding:10px; width:100%;color:#fff">You can clock in 15 minute before your schedule time. You are early .You can log in your schedule time Or You can contact Your Supervisor.</p>





            <div class="col-md-12" >

               <div class="col-md-12">



                {{ csrf_field() }} @if(empty($timer->id)) @else {{method_field('PATCH')}} @endif

                <div class="form-group has-feedback">

                    <label for="password"  class="col-md-4 control-label">

                      Supervisor Name:

                  </label>

                  <div class="col-md-8  inputGroupContainer mb-15">

                    <div class="input-group"> 

                        <select name="supervisorname" id="supervisorname" class="form-control fsc-input">

                            <option value="">--- Select---</option> 

                            @foreach($emp22 as $ep)


                            @endforeach

                        </select>



                        <span class="glyphicon form-control-feedback"></span>

                        <span class="help-block with-errors"></span>

                    </div>

                </div>

            </div>

            <div class="form-group has-feedback">

                <label for="confirmPassword"  class="col-md-4 control-label">

                   Supervisor Code

               </label>

               <div class="col-md-8  inputGroupContainer mb-15">

                <div class="input-group">

                    <input type="password" class="form-control" required name="code1" placeholder="Please Enter Your Code">

                    <span class="glyphicon form-control-feedback"></span>

                    <span class="help-block with-errors"></span>

                </div>

            </div>

        </div>

        <br>

        <div class="form-group has-feedback">

                <label for="confirmPassword"  class="col-md-4 control-label">

                  Reason

               </label>

               <div class="col-md-8  inputGroupContainer mb-15">

                <div class="input-group">

                    <input type="text" class="form-control" required name="reason" placeholder="Please Enter Your reason">

                    <span class="glyphicon form-control-feedback"></span>

                    <span class="help-block with-errors"></span>

                </div>

            </div>

        </div>

        <br>



        <br>



    </div> </div>

</div>
<br/>

    <div class="modal-footer">
        <div class="button-box">
            <ul>
                <li>
                    <input type="submit" value="Supervisor" class="btn_new_save btn-primary1">
                </li>
                <li>
                    <button type="button" class="btn_new_cancel" data-dismiss="modal">Cancel</button>
                </li>
            </ul>
        </div>
    </div>

</form>

</div>

</div>

</div>




<div class="modal fade" id="myModal3" role="dialog">

   <div class="modal-dialog">


      <div class="modal-content">

         <div class="modal-header">

            <button type="button" class="close" data-dismiss="modal">&times;</button>

            <h4 class="modal-title">Lunch Out</h4>

        </div>

        <div class="modal-body">

            <p style="background-color: #F36A5A !important; padding:10px; width:100%;color:#fff">Before end you must have to Lunch out</p>

        </div>

    </div>

</div>

</div>

<div class="modal fade" id="myModal4" role="dialog">

   <div class="modal-dialog">


      <div class="modal-content">

         <div class="modal-header">

            <button type="button" class="close" data-dismiss="modal">&times;</button>

            <h4 class="modal-title">Lunch Out</h4>

        </div>

        <div class="modal-body">

            <p style="background-color: #F36A5A !important; padding:10px; width:100%;color:#fff">Please Schedule Set</p>

        </div>

    </div>

</div>

</div>



<script>


</script>

<script>

 $(document).ready(function() {  

    $('.btnpopclose').click(function(){

           // alert();

           $('.modal').removeClass('in');

           $('.modal').hide();

       })



    $('#country_name').keyup(function(){ 

        var query = $(this).val();

        //alert(query);

        if(query != '')

        { 

         var _token = $('input[name="_token"]').val();

         $.ajax({

          url:"{{ route('employee.fetch11') }}",

          method:"POST",

          data:{query:query, _token:_token},

          success:function(data){

           $('#countryList').fadeIn();

           $('#countryList').html(data);







       }

   });

     }

 });

    $(document).on('click', '.delete', function(){

        var id = $(this).attr('id');//alert();

        if(confirm("Are you sure you want to Delete this data?"))

        {

            $.ajax({

               

                mehtod:"get",

                data:{id:id},

                success:function(data)

                {

                 location.reload(true);

             }

         })

        }

        else

        {

            return false;

        }

    }); 

}); 



</script>





@if(Auth::user()->active==1 )

<script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-validator/0.4.5/js/bootstrapvalidator.min.js"></script>

@endif

<script>

    $.ajaxSetup({

        headers:

        {

            'X-CSRF-Token': $('input[name="_token"]').val()

        }

    });

    $(document).ready(function() {

        $('#superid').bootstrapValidator({

        // To use feedback icons, ensure that you use Bootstrap v3.1.0 or later

        feedbackIcons: {

            valid: 'glyphicon glyphicon-ok',

            invalid: 'glyphicon glyphicon-remove',

            validating: 'glyphicon glyphicon-refresh'

        },

        fields: {

            code: {

                validators: {



                    notEmpty: {

                        message: 'Please Enter Supervisor Code'

                    },

                    remote: {

                        type: 'POST',

                     

                        message: 'The  Supervisor Code not available',

                        delay: 2000





                    }     





                }

            },



            

            

        }

    })

    .on('success.form.bv', function(e) {



        $('#success_message').slideDown({ opacity: "show" }, "slow") // Do something public.

        $('#superid').data('bootstrapValidator').resetForm();



        // Prevent form submission

        e.preventDefault();



        // Get the form instance

        var $form = $(e.target);



        // Get the BootstrapValidator instance

        var bv = $form.data('bootstrapValidator');



        // Use Ajax to submit form data

        $.post($form.attr('action'), $form.serialize(), function(result) {



            console.log(result);

        }, 'json');

    });

});







$(document).ready(function() {

    $('#superid1').bootstrapValidator({

        // To use feedback icons, ensure that you use Bootstrap v3.1.0 or later

        feedbackIcons: {

            valid: 'glyphicon glyphicon-ok',

            invalid: 'glyphicon glyphicon-remove',

            validating: 'glyphicon glyphicon-refresh'

        },

        fields: {

            code1: {

                validators: {



                    notEmpty: {

                        message: 'Please Enter Supervisor Code'

                    },

                    remote: {

                        type: 'POST',


                        message: 'The  Supervisor Code not available',

                        delay: 2000





                    }     





                }

            },



            

            

        }

    })

    .on('success.form.bv', function(e) {

        $('#success_message').slideDown({ opacity: "show" }, "slow") // Do something public.

        $('#superid1').data('bootstrapValidator').resetForm();



        // Prevent form submission

        e.preventDefault();



        // Get the form instance

        var $form = $(e.target);



        // Get the BootstrapValidator instance

        var bv = $form.data('bootstrapValidator');



        // Use Ajax to submit form data

        $.post($form.attr('action'), $form.serialize(), function(result) {

            console.log(result);

        }, 'json');

    });

});



</script>



<?php 

if(empty($remainder->emp_out))

{

   if($employee->type !='user')

   {

    if(isset($remainder->remainder_date))

    {

        $remday = $remainder->remainder_date;

        $rem3 = date('Y-m-d', strtotime('-3 days', strtotime($remday)));

        $rem2 = date('Y-m-d', strtotime('-2 days', strtotime($remday)));

        $rem1 = date('Y-m-d', strtotime('-1 days', strtotime($remday)));

        $rem4 = date('Y-m-d', strtotime('-0 days', strtotime($remday)));

        $beforethreeday = strtotime($rem3);

        $enddate = strtotime($remday);

        $current = date('Y-m-d');

        if($current==$rem3 || $current==$rem2 || $current==$rem1) 

        { 

            ?>

            @if (session()->has('success')) 

            <script>

                $(window).load(function(){        

                   $('#myModalremainder').modal('show');

               }); 

           </script>

           @endif

           <div id="myModalremainder" class="modal fade" role="dialog">

              <div class="modal-dialog">

                <div class="modal-content">

                  <div class="modal-header">

                      <h4 class="modal-title">Clock Out Remainder </h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>

                </div>

                <div class="modal-body">

                 <p>You did not clock out previously <br> Please contact your Admin to clock out then after you can clock in.</p>

             </div>

             <div class="modal-footer">

                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

            </div>

        </div>



    </div>

</div>

<?php 

} else { ?>



    <script type="text/javascript">

        $(document).ready(function(){

            $("#myModalremainder").modal({

                backdrop:'static',

                keyword:'false',

                show: true,

            });


        }); 

    </script>

    <div id="myModalremainder" class="modal fade" role="dialog">

      <div class="modal-dialog">


        <div class="modal-content">

          <div class="modal-header">



            <h4 class="modal-title">Clock Out Remainder</h4>

        </div>

        <div class="modal-body">

            <p>You did not clock out previously <br> Please contact your Admin to clock out then after you can clock in.</p>

        </div>

        <div class="modal-footer">

            <a href="{{ route('employee.logout') }}" onclick="event.preventDefault();  document.getElementById('logout-form').submit();" class="btn btn-default"><i class="fa fa-sign-out sidebar-icon"></i><span>Log Out</span></a>

            <form id="logout-form" action="{{ route('employee.logout') }}" method="POST" style="display: none;">

                {{ csrf_field() }}

            </form>

        </div>

    </div>



</div>

</div>

<?php }}}}?> -->



 <!--Add plus Conversation Value Model Start-->

    <div class="modal fade" id="basicExampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

   <div class="modal-dialog" role="document">

      <div class="modal-content">

         <div class="modal-header">

              <button type="button" class="close" data-dismiss="modal" aria-label="Close">

            <span aria-hidden="true">&times;</span>

            </button>

            <h4 class="modal-title" id="exampleModalLabel">Related to Coversation</h4>

           

         </div>

         <form action="" method="post" id="ajax1">

            {{csrf_field()}}

            <div class="modal-body">

               <input type="text" id="newrelatednames" name="newopt"  class="form-control" placeholder="Related Name"/>

            </div>

            <div class="modal-footer">

               <button type="button" id="addrelatedname" class="btn btn-primary">Save</button>

               <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>

            </div>

         </form>

      </div>

   </div>

</div>

 <!--Add plus value Model End-->

 

 

 <!--Minus Convesation value Model Start-->

 <div class="modal fade" id="basicExampleModal3" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

  <div class="modal-dialog" role="document">

    <div class="modal-content">

      <div class="modal-header" style="background:#038ee0;">

        <h4 class="modal-title" id="exampleModalLabel" style="text-align:center;color:#fff;">Related to Convesation<button type="button" class="close" data-dismiss="modal" aria-label="Close">

          <span aria-hidden="true">&times;</span>

        </button></h4>

        

      </div>

      <div class="modal-body" style="background:#ffff99;padding:0px !important;">

          <div class="curency curency_ref" id="div">

         @foreach($relatedNames1 as $cur)

          <div id="cur_{{$cur->id}}" class="col-md-12" style="border:1px solid;background:#ffff99;">

              <div class="col-md-12" style="margin-top: 7px;margin-bottom:5px;">

                  

              <a class="deleterelated" style="color:#000;" id="{{$cur->id}}">{{$cur->relatednames}}

              

              <span class="pull-right"><i class="fa fa-trash btn btn-danger" style="padding:6px!important;"></i></span></a>

              </div>

          </div>

          @endforeach  

          </div>

      </div>

      <div class="modal-footer" style="text-align:center;">

        <button type="button" style="margin-top:10px;border:1px solid;" class="btn btn-secondary" data-dismiss="modal">Close</button>

      </div>

    </div>

  </div>

</div>

<!--MinusConvesation value Model End-->



<!--Minus Notes value Model Start-->

 <div class="modal fade" id="basicExampleModal4" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

  <div class="modal-dialog" role="document">

    <div class="modal-content">

      <div class="modal-header" style="background:#038ee0;">

        <h4 class="modal-title" id="exampleModalLabel" style="text-align:center;color:#fff;">Related to Notes1<button type="button" class="close" data-dismiss="modal" aria-label="Close">

          <span aria-hidden="true">&times;</span>

        </button></h4>

        

      </div>

      <div class="modal-body" style="background:#ffff99;padding:0px !important;">

          <div class="curency curency_ref" id="div">

         @foreach($notesRelated1 as $cur)

          <div id="cur_{{$cur->id}}" class="col-md-12" style="border:1px solid;background:#ffff99;">

              <div class="col-md-12" style="margin-top: 7px;margin-bottom:5px;">
                  
              <a class="deletenotes" style="color:#000;" id="{{$cur->id}}">{{$cur->notesrelated}}
              
              <span class="pull-right"><i class="fa fa-trash btn btn-danger" style="padding:6px!important;"></i></span></a>

              </div>

          </div>

          @endforeach  

          </div>

      </div>

      <div class="modal-footer" style="text-align:center;">

        <button type="button" style="margin-top:10px;border:1px solid;" class="btn btn-secondary" data-dismiss="modal">Close</button>

      </div>

    </div>

  </div>

</div>

<!--Minus Notes value Model End-->

<!-- Task Modal Start-->

 <div id="mytask1" class="modal fade" role="dialog">

  <div class="modal-dialog" style="width:850px;">

    <form method="post" action="" class="form-horizontal" enctype="multipart/form-data">
                 
    <!-- Modal content-->

    <div class="modal-content">

      <div class="modal-header">

        <button type="button" class="close" data-dismiss="modal">&times;</button>

        <h4 class="modal-title"> Task</h4>

      </div>

      <div class="modal-body" style="width:100%;">

            <div >

               <div class="table-responsive">

						<table class="table table-hover table-bordered" id="sampleTable2" >

							<thead>

								<tr>

									<th style="width:15%">Task Date</th>

									<th style="width:20%">Assign To</th>

									<th style="width:20%">Subject</th>

								    <th style="width:25%">Task Status</th>

                                    <th style="width:20%" class="noExport">Action</th>

								</tr>

							</thead>

							<tbody>

							    @foreach($taskall as $com)

								<tr>

									<td style="width:10%">{{date('M/d/Y',strtotime($com->created_at))}}</td>

									<td style="width:15%">@foreach($empfsc as $com2) @if($com->employeeid==$com2->id) {{ucwords($com2->fname)}} {{ucwords($com2->mname)}} {{ucwords($com2->lname)}} @endif @endforeach</td>

									<td style="width:15%">{{$com->title}}</td>

								    <td>@if($com->status==2) In Progress @endif @if($com->status==0) Wait @endif  @if($com->status==1) Start @endif @if($com->status==3) End @endif</td>

                                    <td><a class="btn-action" href="{{route('tasks.edit',$com->id)}}" title="Profile-Pay" class="new-box" style="background: transparent !important;border: none !important;"> 
                                    <img src="{{ s3_public_url('storage/insuranceCompanylogo/Conv.png') }}" class="go-img" style="height:20px; width:20px; object-fit:contain;"></a></td>
                                    
								</tr>

								@endforeach

							</tbody>

						</table>

            </div>

        </div>

       

      </div>

      <div class="modal-footer">

          <div class="col-md-5 pull-right" style="padding-left:6px; margin-top:3px; padding-right:0px; text-align:right;">

                       <a href="{{url('employee/tasks/create')}}" class="btn btn-primary"  class="redius">New Task</a>&nbsp;&nbsp;&nbsp; 

                       <a href="{{url('employee/tasks')}}" class="btn btn-primary"  class="redius">Task List</a>

                   </div>

      </div>

    </div>



    </form>

  </div>

</div>


            <!-- emp 2 --> 

            <div class="modal fade" id="myModaltaskdetails" role="dialog">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Task Detail</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <form method="post" action="#" enctype="multipart/form-data">
                            <div class="modal-body">
                                <div class="form-group">
                                    <div>
                                        <div class="form-group row">
                                            <!--<div class="menutaskname col-md-6 text-right">Menu Task Name</div>
                                            <div class="subtaskname col-md-6">Sub Task Name</div>-->
                                        </div>
                                        <input type="hidden" id="RecordId" name="RecordId"  class="task-input" />
                                        <input type="hidden" id="ClientId" name="ClientId"  class="task-input" />
                                        <input type="hidden" id="Date" name="Date"  class="task-input" />
                                        <input type="hidden" id="Type" name="Type"  class="task-input" />
                                        <input type="hidden" id="Subject" name="Subject"  class="task-input" />         
                                        <input type="hidden" id="Time" name="Time"  class="task-input" />
                                        <input type="hidden" id="No" name="No"  class="task-input" />
                                        <div class="form-group row">
                                            <label for="start-datetime" class="task-label control-label col-lg-4 col-md-4 text-right">Start Date / Time :</label>
                                            <div class="col-lg-6 col-md-7">
                                                <input type="text" id="start-datetime" name="start-datetime"  class="task-input form-control" disabled />
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="total-estimate-time" class="task-label control-label col-lg-4 col-md-4 text-right">Total Estimate Time :</label>
                                            <div class="col-lg-6 col-md-7">
                                                <input type="text" id="total-estimate-time" name="total-estimate-time"  class="task-input form-control" disabled />
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="actual-total-time" class="task-label control-label col-lg-4 col-md-4 text-right">Actual Total Time :</label>
                                            <div class="col-lg-6 col-md-7">
                                                <input type="text" id="actual-total-time" name="actual-total-time" class="task-input form-control" disabled />
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="todays-work-time" class="task-label control-label col-lg-4 col-md-4 text-right">Today's Work Time :</label>
                                            <div class="col-lg-6 col-md-7">
                                                <input type="text" id="todays-work-time" name="todays-work-time"  class="task-input form-control" disabled />
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="status" class="task-label control-label col-lg-4 col-md-4 text-right">Status :</label>
                                            <div class="col-lg-6 col-md-7">
                                                <select type="text" id="status" name="status" class="task-input form-control">
                                                    <option value="">Select</option>
                                                    <option value="Discussion">Discussion</option>
                                                    <option value="Work Under Process">Work Under Process</option>
                                                    <option value="Work Hold">Work Hold</option>
                                                    <option value="Done">Done</option>
                                                    <option value="Ready for Cheked">Ready for Cheked</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row" id="reason" style="display:none;">
                                            <label for="status" class="task-label control-label col-lg-4 col-md-4 text-right">Reason for late :</label>
                                            <div class="col-lg-6 col-md-7">
                                                <textarea type="text" id="addreason" name="addreason" class="task-input form-control"></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row" id="endingbal" style="display:none;">
                                            <label for="status" class="task-label control-label col-lg-4 col-md-4 text-right">Ending Balance :</label>
                                            <div class="col-lg-6 col-md-7">
                                                <input type="text" id="endingbalance" data-type='currency' name="endingbalance" class="task-input form-control">
                                            </div>
                                        </div>
                                        <div class="form-group row" id="note" style="display:none;">
                                            <label for="status" class="task-label control-label col-lg-4 col-md-4 text-right">Note :</label>
                                            <div class="col-lg-6 col-md-7">
                                                <textarea type="text" id="notess" name="note" class="task-input form-control"></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row" id="donetimedate" style="display:none;">
                                            <label for="status" class="task-label control-label col-lg-4 col-md-4 text-right">Work Done Date :</label>
                                            <div class="col-lg-4 col-md-7">
                                                <input type="text" id="donedate" name="donedate" value="{{ \Carbon\Carbon::now()->format('m/d/Y') }}" class="task-input form-control opendate">
                                            </div>
                                            <div class="col-lg-2 col-md-7">
                                                <input type="text" id="donetime"  name="donetime" value="{{ \Carbon\Carbon::now()->format('h:i A') }}" class="task-input form-control opentime">
                                            </div>
                                        </div>
                                        <div class="form-group row" id="discussionwith" style="display:none;">
                                            <label for="status" class="task-label control-label col-lg-4 col-md-4 text-right">Discussion With :</label>
                                            <div class="col-lg-6 col-md-7">
                                                <select type="text" id="discussionwiths" name="discussionwiths" class="task-input form-control">
                                                    <option value="">Select</option>
                                                    <option value="Insurance Company">Insurance Company</option>
                                                    <option value="Agent/Agency">Agent/Agency</option>
                                                    <option value="Member">Member</option>
                                                    <!-- <option value="Supervisor">Supervisor</option> -->
                                                    <option value="Employee">Employee</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-group row" id="clientwithwhom" style="display:none;">
                                            <label for="status" class="task-label control-label col-lg-4 col-md-4 text-right">With Whom:</label>
                                            <div class="col-lg-6 col-md-7">
                                                <select id="clientwithwhoms" name="clientwithwhom[]" multiple class="form-control select2">
                                                    <option value="">Select</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-group row" id="agentwithwhom" style="display:none;">
                                            <label for="status" class="task-label control-label col-lg-4 col-md-4 text-right">With Whom:</label>
                                            <div class="col-lg-6 col-md-7">
                                                <select id="agentwithwhoms" name="agentwithwhom[]" multiple class="form-control select2">
                                                    <option value="">Select</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-group row" id="memberwithwhom" style="display:none;">
                                            <label for="status" class="task-label control-label col-lg-4 col-md-4 text-right">With Whom:</label>
                                            <div class="col-lg-6 col-md-7">
                                                <select id="memberwithwhoms" name="memberwithwhom[]" multiple class="form-control select2">
                                                    <option value="">Select</option>
                                                </select>
                                            </div>
                                        </div>


                                        <div class="form-group row" id="superwithwhom" style="display:none;">
                                            <label for="status" class="task-label control-label col-lg-4 col-md-4 text-right">With Whom:</label>
                                            <div class="col-lg-6 col-md-7">
                                                <select type="text" id="superwithwhoms"  name="superwithwhom" class="task-input form-control">
                                                    
                                                </select>
                                            </div>
                                        </div>
                                        <?php $employees=DB::table('employees')->where('type','!=','clientemployee')->where('id','!=',Auth::user()->id)->where('type','!=','Vendor')->where('status','=','1')->where('fname','!=','')->orderby('fname')->get();
                                        //dd(Auth::user()->id);
                                       
                                         ?>
                                        <div class="form-group row" id="empwithwhom" style="display:none;">
                                            <label for="status" class="task-label control-label col-lg-4 col-md-4 text-right">With Whom:</label>
                                            <div class="col-lg-6 col-md-7">
                                                <select type="text" id="empwithwhoms" name="empwithwhom[]" multiple class="task-input form-control select2">
                                                    <option value="">Select</option>
                                                    @foreach($employees as $employe)
                                                    <option value="{{$employe->fname}} {{$employe->lname}}">{{$employe->fname}} {{$employe->lname}}</option>  
                                                    @endforeach  
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row" id="description" style="display:none;">
                                            <label for="status" class="task-label control-label col-lg-4 col-md-4 text-right">Description :</label>
                                            <div class="col-lg-6 col-md-7">
                                                <textarea type="text" id="descriptionss" name="description" class="task-input form-control"></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row" id="workholdnote" style="display:none;">
                                            <label for="status" class="task-label control-label col-lg-4 col-md-4 text-right">Note :</label>
                                            <div class="col-lg-6 col-md-7">
                                                <textarea type="text" id="workholdnotes" name="workholdnote" class="task-input form-control"></textarea>
                                            </div>
                                        </div>
                                    </div>                               
                                </div>
                           </div>
                            <!-- <div class="modal-footer">
                                <div class="col-md-12 col-sm-12 col-xs-12">
                                    <div class="btn-box">
                                        <ul style="margin-top: 0;">
                                            <li><button class="btn btn-danger btn_stop end-btn" id="end-{{ $et1  }}" type="button" onclick="endAction()" style="margin-left: 10px;"> Stop </button></li>
                                            <li><button class="btn_new_cancel btn-default" data-dismiss="modal" type="button"> Cancel</button></li>
                                        </ul>
                                    </div>
                                </div>
                            </div> -->
                            <div class="modal-footer">
                                <div class="col-md-12 col-sm-12 col-xs-12">
                                    <div class="btn-box text-center"> <!-- Added text-center class -->
                                        <ul style="margin-top: 0; display: inline-block; padding: 0; list-style: none;">
                                            <li style="display: inline-block; margin-right: 10px;">
                                                <button class="btn btn-danger btn_stop end-btn" id="end-{{ $et1 }}" type="button" onclick="endAction()">Stop</button>
                                            </li>
                                            <li style="display: inline-block;">
                                                <button class="btn_new_cancel" data-dismiss="modal" type="button">Cancel</button>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>


<!-- Task Modal End-->    

<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document" style="width:100%; max-width: 800px;">
            <div class="modal-content">
                <div class="modal-header" style="background:#00c0ef !important;color:white !important;text-align:center;">
                    <h3 class="modal-title" id="exampleModalLabel"style="width: 100%;"><span class=" countbox" style="border:none !important;">Count :</span><span class="btn btn-primary countbox" style="float:left;color:white !important;">{{$total_reminder_count}}</span>Reminder ( 30 Days )
                    </h3>
                <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                </div>
                <div class="modal-body">
                
                    
                @if(!empty($adminEmployee['reminder']['EmployeeLogin']))
                    <div class="panel-group" id="accordion" role="tablist">
                        <div class="panel panel-default">

                            <div class="panel-heading" role="tab" id="headingtwo" style="padding: 0 !important;">
                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">
                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#employeecollapsr_1" aria-expanded="false" style="display:inline-flex;width:100%">
                                        <span class="count_acc">{{count($adminEmployee['reminder']['EmployeeLogin'])}}</span><span class="ac_name_first">EE / User Login Password </span>
                                        <i class="more-less glyphicon glyphicon-plus"></i>
                                        <i class="more-less glyphicon glyphicon-minus"></i>
                                    </a>
                                </h4>
                            </div>
                            <div style="clear:both;"></div>

                            <div id="employeecollapsr_1" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">

                                <div class="panel-body accordion-body" style="padding-top:15px;background: #fff;">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered" id="remainder1">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Name</th>
                                                    <th>Regarding</th>
                                                    <th>Next Review Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                  <!--   @foreach($adminEmployee['warning']['EmployeeLogin'] as $adminupload1)
                                    <tr>
                                    <td style="text-align:center;">{{$loop->index+1}} </td>
                                        <td>{{$adminupload1['name']}}</td>
                                        <td>{{$adminupload1['regarding']}}</td>
                                        <td style="text-align:center;">{{date('m/d/Y',strtotime($adminupload1['resetdate']))}}</td>
                                    </tr>
                                @endforeach -->

                                @foreach($adminEmployee['reminder']['EmployeeLogin'] as $adminupload1)
                                    <tr>
                                    <td style="text-align:center;">{{$loop->index+1}} </td>
                                        <td>{{$adminupload1['name']}}</td>
                                        <td>{{$adminupload1['regarding']}}</td>
                                        <td style="text-align:center;">{{date('m/d/Y',strtotime($adminupload1['resetdate']))}}</td>
                                    </tr>
                                @endforeach

                                <!-- @foreach($adminEmployee['notification']['EmployeeLogin'] as $adminupload1)
                                    <tr>
                                    <td style="text-align:center;">{{$loop->index+1}} </td>
                                        <td>{{$adminupload1['name']}}</td>
                                        <td>{{$adminupload1['regarding']}}</td>
                                        <td style="text-align:center;">{{date('m/d/Y',strtotime($adminupload1['resetdate']))}}</td>
                                    </tr>
                                @endforeach -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    @if(!empty($adminEmployeeReview['reminder']['EmployeeReviewInfo']))
                    <div class="panel-group" id="accordion" role="tablist">
                        <div class="panel panel-default">

                            <div class="panel-heading" role="tab" id="headingtwo" style="padding: 0 !important;">
                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">
                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#employeereviewcollapsr_1" aria-expanded="false" style="display:inline-flex;width:100%">
                                        <span class="count_acc">{{count($adminEmployeeReview['warning']['EmployeeReviewInfo'])}}</span><span class="ac_name_first">Employee Review Info </span>
                                        <i class="more-less glyphicon glyphicon-plus"></i>
                                        <i class="more-less glyphicon glyphicon-minus"></i>
                                    </a>
                                </h4>
                            </div>
                            <div style="clear:both;"></div>

                            <div id="employeereviewcollapsr_1" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">

                                <div class="panel-body accordion-body" style="padding-top:15px;background: #fff;">
                                    <div class="table-responsive">
                                    <table class="table" id="empreview">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Admin ID</th>
                                        <th>Name</th>
                                        <th>Regarding</th>
                                        <th>Next Review Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                  
                                @foreach($adminEmployeeReview['reminder']['EmployeeReviewInfo'] as $adminupload1)
                                    <tr>
                                        <td style="text-align:center;">{{ $loop->index + 1 }}</td>
                                <td style="text-align:center;">{{ $adminupload1['admin_id'] }}</td>
                                <td>{{ $adminupload1['name'] }}</td>
                                <td style="text-align:left;">{{ $adminupload1['regarding'] }}</td>
                                <td style="text-align:center;">{{ date('m/d/Y', strtotime($adminupload1['next_rev_date'])) }}</td>
                                <td style="text-align:center;"> 
                                <a class="btn-action" href="{{ url('employee/employeeprofile?tab=7') }}" title="Profile-Pay" class="new-box" style="background: transparent !important;border: none !important;"> 
                                    <img src="{{ s3_public_url('storage/insuranceCompanylogo/Conv.png') }}" class="go-img" style="height:20px; width:20px; object-fit:contain;"></a>
                                </a>
                                </td>
                                    </tr>
                                @endforeach
                                    
                                    @if(empty($adminEmployeeReview['reminder']['EmployeeReviewInfo']))
                                        <tr>
                                            <td colspan="6" style="text-align:center;">No data available.</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                  @endif
                  
                    @if(!empty($adminAgent['reminder']['AgentLogin']))
                    <div class="panel-group" id="accordion" role="tablist">
                        <div class="panel panel-default">
                            <div class="panel-heading" role="tab" id="headingtwo" style="padding: 0 !important;">
                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">
                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#agentcollapsr_1" aria-expanded="false" style="display:inline-flex;width:100%">
                                        <span class="count_acc">{{count($adminAgent['warning']['AgentLogin'])}}</span><span class="ac_name_first">Agent / Broker Login Password </span>
                                        <i class="more-less glyphicon glyphicon-plus"></i>
                                        <i class="more-less glyphicon glyphicon-minus"></i>
                                    </a>
                                </h4>
                            </div>
                            <div style="clear:both;"></div>

                            <div id="agentcollapsr_1" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">

                                <div class="panel-body accordion-body" style="padding-top:15px;background: #fff;">
                                    <div class="table-responsive">
                                    <table class="table" id="remainderagent">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Name</th>
                                                <th>Regarding</th>
                                                <th>Reset Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($adminAgent['warning']['AgentLogin'] as $agent)
                                                <tr>
                                                    <td style="text-align:center;">{{ $loop->index + 1 }}</td>
                                                    <td>{{ $agent['name'] }}</td>
                                                    <td>{{ $agent['regarding'] }}</td>
                                                    <td style="text-align:center;">{{ date('m/d/Y', strtotime($agent['resetdate'])) }}</td>
                                                </tr>
                                            @endforeach

                                            @foreach($adminAgent['notification']['AgentLogin'] as $agent)
                                                <tr>
                                                    <td style="text-align:center;">{{ $loop->index + 1 }}</td>
                                                    <td>{{ $agent['name'] }}</td>
                                                    <td>{{ $agent['regarding'] }}</td>
                                                    <td style="text-align:center;">{{ date('m/d/Y', strtotime($agent['resetdate'])) }}</td>
                                                </tr>
                                            @endforeach

                                            @foreach($adminAgent['reminder']['AgentLogin'] as $agent)
                                                <tr>
                                                    <td style="text-align:center;">{{ $loop->index + 1 }}</td>
                                                    <td>{{ $agent['name'] }}</td>
                                                    <td>{{ $agent['regarding'] }}</td>
                                                    <td style="text-align:center;">{{ date('m/d/Y', strtotime($agent['resetdate'])) }}</td>
                                                </tr>
                                            @endforeach

                                            @if(empty($adminAgent['warning']['AgentLogin']) && empty($adminAgent['notification']['AgentLogin']) && empty($adminAgent['reminder']['AgentLogin']))
                                                <tr>
                                                    <td colspan="4" style="text-align:center;">No data available.</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> 
                @endif
                
                @if($reminderrecord->isNotEmpty())
                
    <div class="panel-group" id="accordion" role="tablist" style="">

        <div class="panel panel-default padd-b">
            <div class="panel-heading" role="tab" id="headingreminder">
                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">
                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#agentcollapsr_16r" aria-expanded="false" style="display:inline-flex;width:100%">
                        <span class="count_acc">{{ count($reminderrecord) }}</span><span class="ac_name_first">Policy Renewal </span>
                        <i class="more-less glyphicon glyphicon-plus"></i>
                        <i class="more-less glyphicon glyphicon-minus"></i>
                    </a>
                </h4>
            </div>
            <div style="clear:both;"></div>
            <div id="agentcollapsr_16r" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingreminder" aria-expanded="false" style="height: 0px;">
                <div class="panel-body accordion-body"  >
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered" id="notii11">
                            <thead>
                                <tr>
                                    <th style="min-width: 14px;">#</th>
                                    <th style="min-width: 140px;">Member #</th>
                                    <th style="min-width: 190px;">Member Name</th>
                                    <th style="min-width: 140px;">Product</th>
                                    <th>Expire Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach($reminderrecord as $record)
                                    <tr>
                                        <td style="text-align:center;">{{ $loop->index + 1 }}</td>
                                        <td  style="text-align:center">
                                            <?php 
                                            $name2 = DB::table('customers')->where('id', $record->member_id)->first(); 
                                            ?> 
                                            {{ $name2->filename ?? 'N/A' }}
                                        </td>
                                        <td>
                                            <?php 
                                           // $name2 = DB::table('customers')->where('id', $record->member_id)->first(); 
                                            ?> 
                                            {{ $name2->company_name ?? 'N/A' }}
                                        </td>
                                        <td>
                                            <?php 
                                            $product2 = DB::table('cust_commricial_ind')->where('id', $record->ins_id)->first(); 
                                            ?> 
                                            {{ $product2->ind_name ?? 'N/A' }}
                                        </td>
                                        <td style="text-align:center">{{ $record->date }}</td>
                                        <td style="text-align:center"><a class="" href="{{ url('employee/emplcustomeredit/' . $record->member_id . '?tab=6&active=1') }}" title="Member-Commercial">
                                                                    <img src="{{ s3_public_url('images/Jump_Icon.png') }}" class="shareIcon" style="width: 25px; height: 25px; object-fit:contain;"><span class="redirectText"></span>
                                                                </a></td>
                                    </tr>
                                    
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

@else
   
@endif

@if( $reminderrecordbond->isNotEmpty())
    <div class="panel-group" id="accordion" role="tablist" style="">

        <div class="panel panel-default padd-b">
            <div class="panel-heading" role="tab" id="headingreminder">
                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">
                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#agentcollapsr_16rbond" aria-expanded="false" style="display:inline-flex;width:100%">
                        <span class="count_acc">{{ ($filteredReminderBondCount) }}</span><span class="ac_name_first">Bond Policy Renewal </span>
                        <i class="more-less glyphicon glyphicon-plus"></i>
                        <i class="more-less glyphicon glyphicon-minus"></i>
                    </a>
                </h4>
            </div>
            <div style="clear:both;"></div>
            <div id="agentcollapsr_16rbond" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingreminder" aria-expanded="false" style="height: 0px;">
                <div class="panel-body accordion-body"  >
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered" id="notii11">
                            <thead>
                                <tr>
                                    <th style="min-width: 14px;">#</th>
                                    <th style="min-width: 140px;">Member #</th>
                                    <th style="min-width: 190px;">Member Name</th>
                                    <th style="min-width: 140px;">Product</th>
                                    <th>Expire Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($reminderrecordbond as $record)
                                @php 
                                    $name2 = DB::table('product_customerinfo')->where('c_id', $record->member_id)->first();
                                    $name1 = DB::table('customers')->where('id', $record->member_id)->first();
                                    $product2 = DB::table('cust_commricial_bond')->where('id', $record->ins_id)->first(); 
                                @endphp

                                @if($name2) 
                                    @if($name2->business_status == 1)
                                        <tr>
                                            <td style="text-align:center;">{{ $loop->index + 1 }}</td>
                                            <td style="text-align:center">{{ $name1->filename ?? '' }}</td>
                                            <td>{{ $name1->company_name ?? '' }}</td>
                                            <td>{{ $product2->ind_name ?? '' }}</td>
                                            <td style="text-align:center">{{ $record->date }}</td>
                                            <td style="text-align:center">
                                                <a href="{{ url('employee/emplcustomeredit/' . $record->member_id . '/edit?tab=13&active=1') }}" title="Member-Commercial">
                                                    <img src="{{ s3_public_url('images/Jump_Icon.png') }}" class="shareIcon" style="width:25px; height:25px; object-fit:contain;">
                                                </a>
                                            </td>
                                        </tr>
                                    @elseif(in_array($name2->business_status, [2,3]))
                                        @php
                                            $businessYear = $name2->business_date ? date('Y', strtotime($name2->business_date)) : null;
                                            $recordYear   = $record->date ? date('Y', strtotime($record->date)) : null;
                                        @endphp

                                        @if($businessYear && $recordYear && $businessYear != $recordYear)
                                            <tr>
                                                <td style="text-align:center;">{{ $loop->index + 1 }}</td>
                                                <td style="text-align:center">{{ $name1->filename ?? '' }}</td>
                                                <td>{{ $name1->company_name ?? '' }}</td>
                                                <td>{{ $product2->ind_name ?? '' }}</td>
                                                <td style="text-align:center">{{ $record->date }}</td>
                                                <td style="text-align:center">
                                                    <a class="" href="{{ url('employee/emplcustomeredit/' . $record->member_id . '?tab=6&active=1') }}" title="Member-Commercial">
                                                        <img src="{{ s3_public_url('images/Jump_Icon.png') }}" class="shareIcon" style="width: 25px; height: 25px; object-fit:contain;"><span class="redirectText"></span>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endif
                                    @endif
                                @endif
                            @endforeach

                        </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

@else
   
@endif

                        <?php 
                        $e_and_o_insr = DB::table('e_and_o_ins')->get(); 
                        $e_and_o_inscountr = 0; 
                        foreach($e_and_o_insr as $ins){
                            $today = new \DateTime(date('m/d/Y'));
                            $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $ins->policy_end_date);

                            $isPast = $expiryDateTime < $today;
                            $diffDays = $today->diff($expiryDateTime)->days;
                            

                            if (!$isPast && $diffDays > 10 && $diffDays <= 30) {
                                // Incrementing $e_and_o_inscount as assumed
                                $e_and_o_inscountr++;
                            }
                        }
                        ?>
                        @if($e_and_o_inscountr > 0)
                        <div class="panel-group" id="accordion" role="tablist" style="margin-top:0px;width: 103%;margin-left: -12px;">
                            <div class="panel panel-default padd-b">
                                <div class="panel-heading" role="tab" id="headingtwo">
                                    <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">
                                        <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#eoinsrcollapsr_13" aria-expanded="false" style="display:inline-flex;width:100%">
                                            <span class="count_acc"><?php echo $e_and_o_inscountr; ?></span>
                                            <span class="ac_name_first">E & O Ins.</span>
                                            <i class="more-less glyphicon glyphicon-plus"></i>
                                            <i class="more-less glyphicon glyphicon-minus"></i>
                                        </a>
                                    </h4>
                                </div>
                                <div style="clear:both;"></div>
                                <div id="eoinsrcollapsr_13" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">
                                    <div class="panel-body accordion-body">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered" id="warning12">
                                                <thead>
                                                    <tr>
                                                        <th style="min-width: 16px;">#</th>
                                                        <th style="min-width: 130px;">Agent #</th>
                                                        <th style="min-width: 190px;">Agent Name</th>
                                                        <th style="min-width: 126px;">Coverage Amount</th>
                                                        <th style="min-width: 150px;">Company Name</th>
                                                        <th style="min-width: 120px;">Expire Date</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                <?php 
                                                $index = 1;
                                                foreach($e_and_o_insr as $ins){
                                                    $today = new \DateTime(date('m/d/Y'));
                                                    $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $ins->policy_end_date);

                                                    $isPast = $expiryDateTime < $today;
                                                    $diffDays = $today->diff($expiryDateTime)->days;

                                                    if (!$isPast && $diffDays > 10 && $diffDays <= 30) {
                                                ?>
                                                    <tr>
                                                        <td><?php echo $index; ?></td>
                                                        <?php $agent = DB::table('agents')->where('id',$ins->agent_id)->first(); ?>
                                                        <td>{{$agent->agent_id ?? ''}}</td>
                                                        <td>{{$agent->company_name ?? ''}}</td>
                                                        <td style="text-align:right;"><?php echo $ins->coverage_amount; ?></td>
                                                        <td><?php echo $ins->company_name; ?></td>
                                                        <td style="text-align:center;"><?php echo $ins->policy_end_date; ?></td>
                                                        <td>
                                                        <a class="" href="{{ url('employee/emplAgentedit/' . $ins->agent_id . '?tab=18') }}" title="Agent -- E & O Ins.">
                                                            <img src="{{ s3_public_url('images/Jump_Icon.png') }}" class="shareIcon" style="width: 20px; margin-left: 12px; height: 20px; object-fit:contain;"><span class="redirectText"></span>
                                                        </a></td>
                                                    </tr>
                                                    <?php $index++; ?>
                                                    <?php 
                                                        }
                                                    } 
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                <!-- <div class="modal-footer"></div> -->
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="exampleModal1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document" style="width:100%; max-width: 800px;">
        <div class="modal-content">
            <div class="modal-header" style="background:#f39c12 !important; color:white !important; text-align:center;">
                <h3 class="modal-title" id="exampleModalLabel" style="width: 100%;"><span class=" countbox" style="border:none !important;">Count :</span><span class="btn btn-primary countbox" style="float:left;color: white !important;!i;!;">{{$total_notification_count}}</span>Notification ( 10 Days )</h3>
                <button type="button" class=" close close-btn" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
            </div>
            <div class="modal-body">
                    
                    @if(!empty($adminInsurancelice['notification']['Insurancelicense']))

                    <div class="panel-group" id="accordion" role="tablist">

                        <div class="panel panel-default">



                            <div class="panel-heading" role="tab" id="headingtwo">

                                <h4 class="panel-title" style="margin-bottom:10px;padding:0px;">

                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#agentcollapsr_insu2" aria-expanded="false" style="display:inline-flex;width:100%">

                                        <span class="count_acc">{{count($adminInsurancelice['notification']['Insurancelicense'])}}</span><span class="ac_name_first">Agent / Agency Insurance License Expire</span>

                                        <i class="more-less glyphicon glyphicon-plus"></i>

                                        <i class="more-less glyphicon glyphicon-minus"></i>

                                    </a>

                                </h4>

                            </div>

                            <div style="clear:both;"></div>



                            <div id="agentcollapsr_insu2" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">



                                <div class="panel-body accordion-body"  >
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered" id="table1">

                                        <thead>

                                            <tr>

                                                <th style="width: 10px;">#</th>

                                                <th style="width: 40px;">Name</th>

                                                <th style="width: 60px;">Type of license</th>

                                                <th style="width: 50px;">License</th>

                                                <th style="width: 110px;">Regarding</th>

                                                <th style="width: 30px;">Expire Date</th>

                                            </tr>

                                        </thead>

                                        <tbody>



                                            @foreach($adminInsurancelice['notification']['Insurancelicense'] as $Insurance) 
                                             <?php 
                                                $agentdetails=DB::table('agents')->where('id',$Insurance['agent_id'])->first();
                                                
                                                ?>
                                            <tr>

                                                <td style="text-align:center;">{{$loop->index+1}} </td>

                                                <td>@if(isset($agentdetails->company_name)){{$agentdetails->company_name}}@endif</td>

                                                <td>{{$Insurance['typeoflicense']}}</td>
                                                <td style="text-align:center;">{{$Insurance['license']}}</td>

                                                <td><a class="" href="{{route('empagent.edit',$agentdetails->id ?? '')}}?tab=6&active=2">{{$Insurance['regarding']}} / {{$Insurance['state']}}</a></td>

                                                <td style="text-align:center">{{date('m/d/Y',strtotime($Insurance['resetdate']))}}</td>



                                            </tr>

                                            @endforeach



                                        </tbody>



                                    </table>

                                </div>
                                </div>

                            </div>

                        </div>

                    </div>

                    @endif

                    @if(!empty($adminEmployee['notification']['EmployeeLogin']))
                    <div class="panel-group" id="accordion" role="tablist" >
                        <div class="panel panel-default">

                            <div class="panel-heading" role="tab" id="headingtwo">
                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">
                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#employeecollapsr_2" aria-expanded="false" style="display:inline-flex;width:100%">
                                        <span class="count_acc">{{count($adminEmployee['notification']['EmployeeLogin'])}}</span><span class="ac_name_first">EE / User Login Password </span>
                                        <i class="more-less glyphicon glyphicon-plus"></i>
                                        <i class="more-less glyphicon glyphicon-minus"></i>
                                    </a>
                                </h4>
                            </div>
                            <div style="clear:both;"></div>

                            <div id="employeecollapsr_2" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">

                                <div class="panel-body accordion-body" style="padding-top:15px;background: #fff;">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered" id="neeuser">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Name</th>
                                                    <th>Regarding</th>
                                                    <th>Expire Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($adminEmployee['notification']['EmployeeLogin'] as $adminupload1) 
                                                <tr>
                                                    <td style="text-align:center;">{{$loop->index+1}} </td>
                                                    <td>{{$adminupload1['name']}}</td>
                                                    <td>{{$adminupload1['regarding']}}</td>
                                                    <td style="text-align:center">{{date("m/d/Y",strtotime($adminupload1['resetdate']))}}</td>
                                                       
                                                </tr>
                                                @endforeach

                                            </tbody>

                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if(!empty($adminEmployeeReview['notification']['EmployeeReviewInfo']))
                    <div class="panel-group" id="accordion" role="tablist" >
                        <div class="panel panel-default">

                            <div class="panel-heading" role="tab" id="headingtwo">
                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">
                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#employeereviewcollapsr_2" aria-expanded="false" style="display:inline-flex;width:100%">
                                        <span class="count_acc">{{count($adminEmployeeReview['notification']['EmployeeReviewInfo'])}}</span><span class="ac_name_first">Employee Review Info </span>
                                        <i class="more-less glyphicon glyphicon-plus"></i>
                                        <i class="more-less glyphicon glyphicon-minus"></i>
                                    </a>
                                </h4>
                            </div>
                            <div style="clear:both;"></div>

                            <div id="employeereviewcollapsr_2" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">

                                <div class="panel-body accordion-body" style="padding-top:15px;background: #fff;">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered" id="remainder6">
                                            <thead>
                                                <tr>
                                                    <th style="text-align:center;">#</th>
                                                    <th>Name</th>
                                                    <th style="text-align:center;">Regarding</th>
                                                    <th>Next Review Date</th>
                                                    <th style="text-align:center;">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($adminEmployeeReview['notification']['EmployeeReviewInfo'] as $adminupload1) 
                                                <tr>
                                                    <td style="text-align:center;">{{$loop->index+1}} </td>
                                                    <td>{{$adminupload1['name']}}</td>
                                                    <td style="text-align:center;">{{$adminupload1['regarding']}}</td>
                                                    <td style="text-align:center">{{date("m/d/Y",strtotime($adminupload1['next_rev_date']))}}</td>
                                                <td style="text-align:center;">
                                                <a class="btn-action" href="{{ url('employee/employeeprofile?tab=7') }}" title="Profile-Pay" class="new-box" style="background: transparent !important;border: none !important;"> 
                                                    <img src="{{ s3_public_url('storage/insuranceCompanylogo/Conv.png') }}" class="go-img" style="height:20px; width:20px; object-fit:contain;"></a>
                                                </a>
                                                    </td>
                                                </tr>
                                                @endforeach

                                            </tbody>

                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if(!empty($adminClient['notification']['ClientLogin']))
                    <div class="panel-group" id="accordion" role="tablist" >
                        <div class="panel panel-default">

                            <div class="panel-heading" role="tab" id="headingtwo">
                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">
                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#clientcollapsr_2" aria-expanded="false" style="display:inline-flex;width:100%">
                                        <span class="count_acc">{{count($adminClient['notification']['ClientLogin'])}}</span><span class="ac_name_first">Customer Login Password </span>
                                        <i class="more-less glyphicon glyphicon-plus"></i>
                                        <i class="more-less glyphicon glyphicon-minus"></i>
                                    </a>
                                </h4>
                            </div>
                            <div style="clear:both;"></div>

                            <div id="clientcollapsr_2" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">

                                <div class="panel-body accordion-body" style="padding-top:15px;background: #fff;">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered" id="remainder7">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Name</th>
                                                    <th>Regarding</th>
                                                    <th>Expire Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                
                                                @foreach($adminClient['warning']['ClientLogin'] as $client) 
                                                <tr>
                                                    <td style="text-align:center;">{{$loop->index+1}} </td>
                                                    <td>{{$client['name']}}</td>
                                                    <td>{{$client['regarding']}}</td>
                                                    <td>{{ date('d-m-Y',strtotime($client['resetdate'] ))}}</td>
                                                    
                                                </tr>
                                                @endforeach

                                            </tbody>

                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    @if(!empty($adminAgent['notification']['AgentLogin']))
                    <div class="panel-group" id="accordion" role="tablist" >
                        <div class="panel panel-default">

                            <div class="panel-heading" role="tab" id="headingtwo">
                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">
                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#agentcollapsr_2" aria-expanded="false" style="display:inline-flex;width:100%">
                                        <span class="count_acc">{{count($adminAgent['notification']['AgentLogin'])}}</span><span class="ac_name_first">Agent / Broker Login Password </span>
                                        <i class="more-less glyphicon glyphicon-plus"></i>
                                        <i class="more-less glyphicon glyphicon-minus"></i>
                                    </a>
                                </h4>
                            </div>
                            <div style="clear:both;"></div>

                            <div id="agentcollapsr_2" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">

                                <div class="panel-body accordion-body" style="padding-top:15px;background: #fff;">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered" id="notificationtable">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Name</th>
                                                    <th>Regarding</th>
                                                    <th>Expire Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                @foreach($adminAgent['notification']['AgentLogin'] as $agent) 
                                                <tr>
                                                    <td style="text-align:center;">{{$loop->index+1}} </td>
                                                    <td>{{$agent['name']}}</td>
                                                    <td>{{$agent['regarding']}}</td>
                                                    <td style="text-align:center">{{date("m/d/Y",strtotime($agent['resetdate']))}}</td>
                                                </tr>
                                                @endforeach

                                            </tbody>

                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                
                    
                </div>       
                @if($notificationrecord->isNotEmpty())

                    <div class="panel-group" id="accordion" role="tablist" style="margin-top:0px;padding-bottom: 1px;">

                        <div class="panel panel-default">



                            <div class="panel-heading" role="tab" id="headingnoti">

                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">

                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#agentcollapsr_16n" aria-expanded="false" style="display:inline-flex;width:100%">

                                        <span class="count_acc">{{count($notificationrecord)}}</span><span class="ac_name_first">Policy Renewal </span>

                                        <i class="more-less glyphicon glyphicon-plus"></i>

                                        <i class="more-less glyphicon glyphicon-minus"></i>

                                    </a>

                                </h4>

                            </div>

                            <div style="clear:both;"></div>



                            <div id="agentcollapsr_16n" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingnoti" aria-expanded="false" style="height: 0px;">



                                <div class="panel-body accordion-body"  >
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered" id="notii11">

                                        <thead>

                                            <tr>

                                                <th style="min-width: 14px;">#</th>
                                                <th style="min-width: 140px;">Member #</th>
                                                <th style="min-width: 190px;">Member Name</th>

                                                <th style="min-width: 140px;">Product</th>

                                                <th>Expire Date</th>

                                                <th>Action</th>

                                            </tr>

                                        </thead>

                                        <tbody>



                                            @foreach($notificationrecord as $record) 
                                           

                                            <tr>

                                                <td style="text-align:center;">{{$loop->index+1}} </td>

                                                <td style="text-align:center;white-space:nowrap;"><?php $name1 = DB::table('customers')->where('id',$record->member_id)->first();?> {{$name1->filename}}</td>

                                                <td> {{$name1->company_name}}</td>

                                                <td><?php $product1 = DB::table('cust_commricial_ind')->where('id',$record->ins_id)->first();?> {{$product1->ind_name ?? ''}}</td>

                                                <td style="text-align:center">{{$record->date}}</td>
                                                
                                                 <td style="text-align:center"><a class="" href="{{ url('employee/emplcustomeredit/' . $record->member_id . '?tab=6&active=1') }}" title="Member-Commercial">
                                                                    <img src="{{ s3_public_url('images/Jump_Icon.png') }}" class="shareIcon" style="width: 20px;height: 20px;object-fit:contain;"><span class="redirectText"></span>
                                                                </a></td>
                                                

                                            </tr>
                               

                                            @endforeach

                                        </tbody>
                                    </table>

                                </div>
                                </div>

                            </div>

                        </div>

                    </div>
                    @else

                @endif

                @if($notificationrecord->isNotEmpty())

                    <div class="panel-group" id="accordion" role="tablist" style="margin-top:0px;padding-bottom: 1px;">

                        <div class="panel panel-default">



                            <div class="panel-heading" role="tab" id="headingnoti">

                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">

                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#agentcollapsr_16n" aria-expanded="false" style="display:inline-flex;width:100%">

                                        <span class="count_acc">{{($notificationrecordbond)}}</span><span class="ac_name_first">Bond Policy Renewal </span>

                                        <i class="more-less glyphicon glyphicon-plus"></i>

                                        <i class="more-less glyphicon glyphicon-minus"></i>

                                    </a>

                                </h4>

                            </div>

                            <div style="clear:both;"></div>



                            <div id="agentcollapsr_16n" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingnoti" aria-expanded="false" style="height: 0px;">



                                <div class="panel-body accordion-body"  >
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered" id="notii11">

                                        <thead>

                                            <tr>

                                                <th style="min-width: 14px;">#</th>
                                                <th style="min-width: 140px;">Member #</th>
                                                <th style="min-width: 190px;">Member Name</th>

                                                <th style="min-width: 140px;">Product</th>

                                                <th>Expire Date</th>

                                                <th>Action</th>

                                            </tr>

                                        </thead>

                                     

                                        <tbody>
                                            @foreach($filteredNotificationRecords as $record) 
                                            <tr>
                                                <td style="text-align:center;">{{$loop->index+1}}</td>

                                                <td style="text-align:center;white-space:nowrap;">
                                                    <?php $name1 = DB::table('customers')->where('id',$record->member_id)->first(); ?>
                                                    {{$name1->filename ?? 'N/A'}}
                                                </td>

                                                <td>
                                                    {{$name1->company_name ?? ($name1->fname.' '.$name1->lname)}}
                                                </td>

                                                <td>
                                                    <?php $product1 = DB::table('cust_commricial_ind')->where('id',$record->ins_id)->first(); ?>
                                                    {{$product1->ind_name ?? ''}}
                                                </td>

                                                <td style="text-align:center">{{$record->date}}</td>

                                                <td style="text-align:center">
                                                    <a href="{{ url('employee/customer/' . $record->member_id . '/edit?tab=6&active=1') }}" 
                                                    title="Member-Commercial">
                                                        <img src="{{ s3_public_url('images/Jump_Icon.png') }}" 
                                                            class="shareIcon" 
                                                            style="width: 20px;height: 20px;object-fit:contain;">
                                                        <span class="redirectText"></span>
                                                    </a>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>

                                    </table>

                                </div>
                                </div>

                            </div>

                        </div>

                    </div>
                    @else

                @endif

                <?php 
                $e_and_o_insn = DB::table('e_and_o_ins')->get(); 
                $e_and_o_inscountn = 0; 
                foreach($e_and_o_insn as $ins){
                    $today = new \DateTime(date('m/d/Y'));
                    $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $ins->policy_end_date);

                    $isPast = $expiryDateTime < $today;
                    $diffDays = $today->diff($expiryDateTime)->days;

                    if (!$isPast && $diffDays > 2 && $diffDays <= 10) {
                        // Incrementing $e_and_o_inscount as assumed
                        $e_and_o_inscountn++;
                    }
                }
                ?>
                @if($e_and_o_inscountn > 0)
                <div class="panel-group" id="accordion" role="tablist" style="margin-top:0px;">
                    <div class="panel panel-default padd-b">
                        <div class="panel-heading" role="tab" id="headingtwo">
                            <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">
                                <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#eoinsncollapsr_13" aria-expanded="false" style="display:inline-flex;width:100%">
                                    <span class="count_acc"><?php echo $e_and_o_inscountn; ?></span>
                                    <span class="ac_name_first">E & O Ins.</span>
                                    <i class="more-less glyphicon glyphicon-plus"></i>
                                    <i class="more-less glyphicon glyphicon-minus"></i>
                                </a>
                            </h4>
                        </div>
                        <div style="clear:both;"></div>
                        <div id="eoinsncollapsr_13" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">
                            <div class="panel-body accordion-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered" id="warning13">
                                        <thead>
                                            <tr>
                                                <th style="min-width: 16px;">#</th>
                                                <th style="min-width: 112px;">Agent #</th>
                                                <th style="min-width: 162px;">Agent Name</th>
                                                <th style="min-width: 112px;">Coverage Amount</th>
                                                <th style="min-width: 120px;">Company Name</th>
                                                <th style="min-width: 96px;">Expire Date</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php 
                                        $index = 1;
                                        foreach($e_and_o_insn as $ins){
                                            $today = new \DateTime(date('m/d/Y'));
                                            $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $ins->policy_end_date);

                                            $isPast = $expiryDateTime < $today;
                                            $diffDays = $today->diff($expiryDateTime)->days;

                                            if (!$isPast && $diffDays > 2 && $diffDays <= 10) {
                                        ?>
                                            <tr>
                                                <td><?php echo $index; ?></td>
                                                <?php $agent = DB::table('agents')->where('id',$ins->agent_id)->first(); ?>
                                                <td>{{$agent->agent_id ?? ''}}</td>
                                                <td>{{$agent->company_name ?? ''}}</td>
                                                <td style="text-align:right;"><?php echo $ins->coverage_amount; ?></td>
                                                <td><?php echo $ins->company_name; ?></td>
                                                <td style="text-align:center;"><?php echo $ins->policy_end_date; ?></td>
                                                <td>
                                                <a class="" href="{{ url('employee/emplAgentedit/' . $ins->agent_id . '?tab=18') }}" title="Agent -- E & O Ins.">
                                                    <img src="{{ s3_public_url('images/Jump_Icon.png') }}" class="shareIcon" style="width: 20px; margin-left: 12px; height: 20px; object-fit:contain;"><span class="redirectText"></span>
                                                </a></td>
                                            </tr>
                                            <?php $index++; ?>
                                            <?php 
                                                }
                                            } 
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            <!-- <div class="modal-footer"></div> -->
        </div>
    </div>
</div>
<div class="modal fade" id="exampleModal2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document" style="width:100%; max-width: 800px;">
        <div class="modal-content">
            <div class="modal-header" style="background:#dd4b39  !important;color:white;text-align:center;">
                <h3 class="modal-title" id="exampleModalLabel" style="color:#fff !important; width:100%;"><span class=" countbox" style="border:none !important;">Count :</span><span class="btn btn-primary countbox" style="float:left;color:white !important;">{{$total_warning_count}}</span>Warning ( 2 Days ) 
                <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </h3>
            </div>
            <div class="modal-body">
               
                
                @if(!empty($adminEmployee['warning']['EmployeeLogin']))
                    <div class="panel-group" id="accordion" role="tablist">
                        <div class="panel panel-default">

                            <div class="panel-heading" role="tab" id="headingtwo" style="padding: 0 !important;">
                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">
                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#employeecollapsr_3" aria-expanded="false" style="display:inline-flex;width:100%">
                                        <span class="count_acc">{{count($adminEmployee['warning']['EmployeeLogin'])}}</span><span class="ac_name_first">EE / User Login Password </span>
                                        <i class="more-less glyphicon glyphicon-plus"></i>
                                        <i class="more-less glyphicon glyphicon-minus"></i>
                                    </a>
                                </h4>
                            </div>
                            <div style="clear:both;"></div>

                            <div id="employeecollapsr_3" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">

                                <div class="panel-body accordion-body" style="padding-top:15px;background: #fff;">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered" id="remainder8">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Name</th>
                                                    <th>Regarding</th>
                                                    <th>Expire Date</th>
                                                    <!--<th>Action</th>-->
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($adminEmployee['warning']['EmployeeLogin'] as $adminupload1) 
                                                <tr>
                                                    <td style="text-align:center;">{{$loop->index+1}} </td>
                                                    <td>{{$adminupload1['name']}}</td>
                                                    <td>{{$adminupload1['regarding']}}</td>
                                                    <td style="text-align:center">{{date("m/d/Y",strtotime($adminupload1['resetdate'])) ?: '-'}}</td>
                                                        <!--                                                <td>
                                                        <a class="btn-action btn-view-edit" href="{{route('employee.edit',$adminupload1['id'])}}"><i class="fa fa-edit"></i></a>
                                                    </td>-->
                                                </tr>
                                                @endforeach

                                            </tbody>

                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                @if(!empty($adminEmployeeReview['warning']['EmployeeReviewInfo']))
                    <div class="panel-group" id="accordion" role="tablist">
                        <div class="panel panel-default">

                            <div class="panel-heading" role="tab" id="headingtwo" style="padding: 0 !important;">
                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">
                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#employeereviewcollapsr_3" aria-expanded="false" style="display:inline-flex;width:100%">
                                        <span class="count_acc">{{count($adminEmployeeReview['warning']['EmployeeReviewInfo'])}}</span><span class="ac_name_first">Employee Review Info </span>
                                        <i class="more-less glyphicon glyphicon-plus"></i>
                                        <i class="more-less glyphicon glyphicon-minus"></i>
                                    </a>
                                </h4>
                            </div>
                            <div style="clear:both;"></div>

                            <div id="employeereviewcollapsr_3" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">

                                <div class="panel-body accordion-body" style="padding-top:15px;background: #fff;">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered" id="remainder9">
                                            <thead>
                                                <tr>
                                                    <th style="width: 30px;">#</th>
                                                    <th style="width: 350px;">Name</th>
                                                    <th style="width: 140px;">Regarding</th>
                                                    <th style="width: 120px;">Expire Date</th>
                                                    <th style="width: 90px;">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($adminEmployeeReview['warning']['EmployeeReviewInfo'] as $adminupload1) 
                                                <tr>
                                                    <td style="text-align:center;">{{$loop->index+1}} </td>
                                                    <td>{{$adminupload1['name']}}</td>
                                                    <td>{{$adminupload1['regarding']}}</td>
                                                    <td style="text-align:center">{{date('m/d/Y',strtotime($adminupload1['next_rev_date']))}}</td>
                                                    <td style="text-align:center;">
                                                        <a class="btn-action" href="{{ url('employee/employeeprofile?tab=7') }}" title="Profile-Pay" class="new-box" style="background: transparent !important;border: none !important;"> 
                                                        <img src="{{ s3_public_url('storage/insuranceCompanylogo/Conv.png') }}" class="go-img" style="height:20px; width:20px; object-fit:contain;"></a>
                                                    </td>
                                                </tr>
                                                @endforeach

                                            </tbody>

                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
               
                    <!-- <div class="panel-group" id="accordion" role="tablist">
                        <div class="panel panel-default">

                            <div class="panel-heading" role="tab" id="headingtwo" style="padding: 0 !important;">
                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">
                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#clientcollapsr_3" aria-expanded="false" style="display:inline-flex;width:100%">
                                        <span class="count_acc">{{count($adminClient['warning']['ClientLogin'])}}</span><span class="ac_name_first">Customer Login Password </span>
                                        <i class="more-less glyphicon glyphicon-plus"></i>
                                        <i class="more-less glyphicon glyphicon-minus"></i>
                                    </a>
                                </h4>
                            </div>
                            <div style="clear:both;"></div>

                            <div id="clientcollapsr_3" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">

                                <div class="panel-body accordion-body" style="padding-top:15px;background: #fff;">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered" id="wcustomer">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Name</th>
                                                    <th>Regarding</th>
                                                    <th>Expire Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                
                                                @foreach($adminClient['warning']['ClientLogin'] as $client) 
                                                <tr>
                                                    <td style="text-align:center;">{{$loop->index+1}} </td>
                                                    <td>{{$client['name']}}</td>
                                                    <td>{{$client['regarding']}}</td>
                                                    <td>{{date("m/d/Y",strtotime($client['resetdate'])) ?: '-'}}</td>
                                                </tr>
                                                @endforeach

                                            </tbody>

                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> -->
              
                
                @if(!empty($adminAgent['warning']['AgentLogin']))
                    <div class="panel-group" id="accordion" role="tablist">
                        <div class="panel panel-default">

                            <div class="panel-heading" role="tab" id="headingtwo" style="padding: 0 !important;">
                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">
                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#agentcollapsr_3" aria-expanded="false" style="display:inline-flex;width:100%">
                                        <span class="count_acc">{{count($adminAgent['warning']['AgentLogin'])}}</span><span class="ac_name_first">Agent / Broker Login Password </span>
                                        <i class="more-less glyphicon glyphicon-plus"></i>
                                        <i class="more-less glyphicon glyphicon-minus"></i>
                                    </a>
                                </h4>
                            </div>
                            <div style="clear:both;"></div>

                            <div id="agentcollapsr_3" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">

                                <div class="panel-body accordion-body" style="padding-top:15px;background: #fff;">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered" id="remainders">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Name</th>
                                                    <th>Regarding</th>
                                                    <th>Expire Date</th>
                                                    <!--<th>Action</th>-->
                                                </tr>
                                            </thead>
                                            <tbody>

                                                @foreach($adminAgent['warning']['AgentLogin'] as $agent) 
                                                <tr>
                                                    <td style="text-align:center;">{{$loop->index+1}} </td>
                                                    <td>{{$agent['name']}}</td>
                                                    <td>{{$agent['regarding']}}</td>
                                                    <td style="text-align:center">{{date("m/d/Y",strtotime($agent['resetdate'])) ?: '-'}}</td>
                                                    <!--                                                <td>
                                                        <a class="btn-action btn-view-edit" href="{{route('agent.edit',$agent['id'])}}"><i class="fa fa-edit"></i></a>
                                                    </td>-->
                                                </tr>
                                                @endforeach

                                            </tbody>

                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                @if($warningrecord->isNotEmpty())
    <div class="panel-group" id="accordion" role="tablist" style="margin-top:0px;">
        <div class="panel panel-default">
        <div class="panel-heading" role="tab" id="headingtwo" style="padding: 0 !important;">
        <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">
                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#agentcollapsr_11" aria-expanded="false" style="display:inline-flex;width:100%">
                        <span class="count_acc">{{ $filteredWarningCount }}</span>
                        <span class="ac_name_first">Policy Renewal</span>
                        <i class="more-less glyphicon glyphicon-plus"></i>
                        <i class="more-less glyphicon glyphicon-minus"></i>
                    </a>
                </h4>
            </div>
            <div style="clear:both;"></div>
            <div id="agentcollapsr_11" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">
                <div class="panel-body accordion-body"  >
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered" id="warning11">
                            <thead>
                                <tr>
                                    <th style="min-width: 14px;">#</th>
                                    <th style="min-width: 140px;">Member #</th>
                                    <th style="min-width: 190px;">Member Name</th>
                                    <th style="min-width: 140px;">Product</th>
                                    <th> Type </th>
                                    <th>Expire Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $index = 1; ?>
                                @foreach($warningrecord as $record)
                                    <?php
                                    $customer = DB::table('customers')->where('id', $record->mem_id)->first();
                                    $businessstatus = DB::table('product_customerinfo')->where('c_id', $record->mem_id)->first();

                                    $showRecord = false;

                                    if ($businessstatus) {
                                        if ($businessstatus->business_status == 1) {
                                            $showRecord = true;
                                        } 
                                        elseif (in_array($businessstatus->business_status, [2,3])) {
                                            $businessYear = !empty($businessstatus->business_date) ? date('Y', strtotime($businessstatus->business_date)) : null;
                                            $recordYear   = !empty($record->date) ? date('Y', strtotime($record->date)) : null;

                                            if ($businessYear !== $recordYear) {
                                                $showRecord = true;
                                            }
                                        }
                                    }
                                    ?>

                                    @if($showRecord)
                                    <tr>
                                        <td style="text-align:center;">{{ $index }}</td>
                                        <td style="text-align:center;">
                                            {{ DB::table('customers')->where('id', $record->mem_id)->value('filename') ?? 'N/A' }}
                                        </td>
                                        <td>
                                            {{ DB::table('customers')->where('id', $record->mem_id)->value('company_name') 
                                                ?: (DB::table('customers')->where('id', $record->mem_id)->value('fname') . ' ' . DB::table('customers')->where('id', $record->mem_id)->value('lname')) }}
                                        </td>
                                        <td>
                                            {{ DB::table('cust_commricial_ind')->where('id', $record->ins_id)->value('ind_name') ?? 'N/A' }}
                                        </td>
                                        <td style="text-align:center;">{{ $record->type }}</td>
                                        <td style="text-align:center;">{{ $record->date }}</td>
                                        <td style="text-align:center"><a class="" href="{{ url('employee/emplcustomeredit/' . $record->mem_id . '?tab=6&active=1') }}" title="Member-Commercial">
                                            <img src="{{ s3_public_url('images/Jump_Icon.png') }}" class="shareIcon" style="width: 20px; height: 20px; object-fit:contain;"><span class="redirectText"></span>
                                        </a></td>
                                    </tr>
                                    <?php 
                                    $index++; ?>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@else
    
@endif
                
@if($warningrecordbond->isNotEmpty())
    <div class="panel-group" id="accordion" role="tablist" style="margin-top:0px;width: 103%;margin-left: -12px;">
        <div class="panel panel-default padd-b">
            <div class="panel-heading" role="tab" id="headingtwo">
                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">
                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#agentcollapsr_12" aria-expanded="false" style="display:inline-flex;width:100%">
                        <span class="count_acc">{{ $filteredWarningCountbond }}</span>
                        <span class="ac_name_first">Bond Policy Renewal</span>
                        <i class="more-less glyphicon glyphicon-plus"></i>
                        <i class="more-less glyphicon glyphicon-minus"></i>
                    </a>
                </h4>
            </div>
            <div style="clear:both;"></div>
            <div id="agentcollapsr_12" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">
                <div class="panel-body accordion-body"  >
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered" id="warning14">
                            <thead>
                                <tr>
                                    <th style="min-width: 14px;">#</th>
                                    <th style="min-width: 140px;">Member #</th>
                                    <th style="min-width: 190px;">Member Name</th>
                                    <th style="min-width: 140px;">Product</th>
                                    <th>Expire Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $index = 1; ?>
                                @foreach($warningrecordbond as $record)
                                <?php $completeyear = (int) date('Y', strtotime($record->date));

                                $shouldShow = true;
                                $commer = DB::table('commercial_bond')->where('comm_id',$record->ins_id)->where('member_id',$record->mem_id)->orderby('id','desc')->first();
                                $businessstatus = DB::table('product_customerinfo')->where('c_id', $record->mem_id)->first();
                                
                                    if ($businessstatus->business_status == 1) {
                                        $today = new \DateTime(date('m/d/Y'));
                                        $expiryDateTime = null;
                                        $diffDays = null;
                                        
                                        if (isset($commer) && is_object($commer) && !empty($commer->expiry_date)) {
                                            $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $commer->expiry_date);
                                        }
                                        
                                        if ($expiryDateTime instanceof \DateTime) {
                                            $diffDays = $today->diff($expiryDateTime)->days;
                                            $isPast = $expiryDateTime < $today;
                                        } else {
                                            $isPast = false; 
                                        }

                                        if(isset($commer->policystatus) && $commer->policystatus == 'Cancel'){
                                            $status = 'Status<b>:</b> Cancel';
                                            $excitstatus = ' ' . $commer->canceldate ?? '';
                                        } else {
                                            if(isset($expiryDateTime)){
                                                $status = $expiryDateTime < $today ? 'Status<b>:</b> Expire' : 'Status<b>:</b> Active';
                                                $excitstatus = ' ' . $commer->expiry_date;
                                            } else {
                                                $status = '';
                                            }
                                        }

                                        if ($expiryDateTime instanceof \DateTime) {
                                            if ($isPast || $diffDays <= 2) { 
                                                ?>
                                                <tr>
                                                    <td style="text-align:center;"></td>
                                                    <td  style="text-align:center">
                                                        {{ DB::table('customers')->where('id', $record->mem_id)->value('filename') ?? 'N/A' }}
                                                    </td>
                                                    <?php  $customer = DB::table('customers')->where('id', $record->mem_id)->first(); ?>
                                                    <td>
                                                        {{ $customer->company_name ?? $customer->fname . ' ' . $customer->lname }}
                                                    </td>
                                                    <td>
                                                        {{ DB::table('cust_commricial_bond')->where('id', $record->ins_id)->value('ind_name') ?? 'N/A' }}
                                                    </td>
                                                    <td style="text-align:center;">{{ $record->date }} </td>
                                                    <td style="text-align:center">
                                                        <a class="" href="{{ url('employee/emplcustomeredit/' . $record->mem_id . '?tab=13&active=1') }}" title="Member-Commercial">
                                                            <img src="{{ s3_public_url('images/Jump_Icon.png') }}" class="shareIcon" style="width: 20px; height: 20px; object-fit:contain;">
                                                            <span class="redirectText"></span>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <?php 
                                            }
                                        }

                                    } elseif (in_array($businessstatus->business_status, [2,3])) {
                                        $businessYear = !empty($businessstatus->business_date) ? date('Y', strtotime($businessstatus->business_date)) : null;
                                        $recordYear   = !empty($record->date) ? date('Y', strtotime($record->date)) : null;

                                        if ($businessYear === $recordYear) {
                                        } else {
                                            ?>
                                            <tr>
                                                <td style="text-align:center;"></td>
                                                <td  style="text-align:center">
                                                    {{ DB::table('customers')->where('id', $record->mem_id)->value('filename') ?? 'N/A' }}
                                                </td>
                                                <?php  $customer = DB::table('customers')->where('id', $record->mem_id)->first(); ?>
                                                <td>
                                                    {{ $customer->company_name ?? $customer->fname . ' ' . $customer->lname }}
                                                </td>
                                                <td>
                                                    {{ DB::table('cust_commricial_bond')->where('id', $record->ins_id)->value('ind_name') ?? 'N/A' }}
                                                </td>
                                                <td style="text-align:center;">{{ $record->date }} </td>
                                                <td style="text-align:center">
                                                    <a class="" href="{{ url('employee/emplcustomeredit/' . $record->mem_id . '?tab=13&active=1') }}" title="Member-Commercial">
                                                        <img src="{{ s3_public_url('images/Jump_Icon.png') }}" class="shareIcon" style="width: 20px; height: 20px; object-fit:contain;">
                                                        <span class="redirectText"></span>
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    }
                                    ?>

                                    <?php $index++; ?>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@else
    
@endif

                        <?php 
                        $e_and_o_ins = DB::table('e_and_o_ins')->get(); 
                        $e_and_o_inscount = 0; 
                    
                        foreach($e_and_o_ins as $ins){
                            $today = new \DateTime(date('m/d/Y'));
                            $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $ins->policy_end_date);

                            $isPast = $expiryDateTime < $today;
                            $diffDays = $today->diff($expiryDateTime)->days;

                            if ($isPast || $diffDays <= 2) { 
                                // Incrementing $e_and_o_inscount as assumed
                                $e_and_o_inscount++;

                                }
                            }
                            ?>
                        @if($e_and_o_inscount > 0)
                        <div class="panel-group" id="accordion" role="tablist" style="margin-top:0px;width: 103%;margin-left:-13px;">
                            <div class="panel panel-default padd-b">
                                <div class="panel-heading" role="tab" id="headingtwo">
                                    <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">
                                        <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#eoinscollapsr_13" aria-expanded="false" style="display:inline-flex;width:100%">
                                            <span class="count_acc"><?php echo $e_and_o_inscount; ?></span>
                                            <span class="ac_name_first">E & O Ins.</span>
                                            <i class="more-less glyphicon glyphicon-plus"></i>
                                            <i class="more-less glyphicon glyphicon-minus"></i>
                                        </a>
                                    </h4>
                                </div>
                                <div style="clear:both;"></div>
                                <div id="eoinscollapsr_13" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">
                                    <div class="panel-body accordion-body">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered" id="warning15">
                                                <thead>
                                                    <tr>
                                                        <th style="min-width: 14px;">#</th>
                                                        <th style="min-width: 124px;">Agent #</th>
                                                        <th style="min-width: 182px;">Agent Name</th>
                                                        <th style="min-width: 100px;">Coverage Amount</th>
                                                        <th style="min-width: 144px;">Company Name</th>
                                                        <th style="min-width: 100px;">Expire Date</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                <?php 
                                                $index = 1;
                                                foreach($e_and_o_ins as $ins){
                                                        $today = new \DateTime(date('m/d/Y'));
                                                        $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $ins->policy_end_date);

                                                        $isPast = $expiryDateTime < $today;
                                                        $diffDays = $today->diff($expiryDateTime)->days;

                                                        if ($isPast || $diffDays <= 2) { 
                                                        
                                                ?>
                                                    <tr>
                                                        <td><?php echo $index; ?></td>
                                                        <?php $agent = DB::table('agents')->where('id',$ins->agent_id)->first(); ?>
                                                        <td>{{$agent->agent_id ?? ''}}</td>
                                                        <td>{{$agent->company_name ?? ''}}</td>
                                                        <td style="text-align:right;"><?php echo $ins->coverage_amount; ?></td>
                                                        <td><?php echo $ins->company_name; ?></td>
                                                        <td style="text-align:center;"><?php echo $ins->policy_end_date; ?></td>
                                                        <td>
                                                        <a class="" href="{{ url('employee/emplAgentedit/' . $ins->agent_id . '?tab=18') }}" title="Agent -- E & O Ins.">
                                                            <img src="{{ s3_public_url('images/Jump_Icon.png') }}" class="shareIcon" style="width: 20px; margin-left: 12px; height: 20px; object-fit:contain;"><span class="redirectText"></span>
                                                        </a></td>
                                                    </tr>
                                                    <?php $index++; ?>
                                                    <?php 
                                                        }
                                                    } 
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                        
               
                </div>       
            <!-- <div class="modal-footer"></div> -->
        </div>
    </div>
</div>
</div>


<link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
<!-- In your layout.blade.php -->

<script>
    function startAction(recordId, element) {
    var currentDate = new Date();
    var formattedDate = currentDate.toLocaleString('en-GB'); // This will return the date in 'DD/MM/YYYY, HH:MM:SS' format.
    var Id = $(element).data('id');
    var Type = $(element).data('type');
    var Types = $(element).data('types');
    var Subject = $(element).data('subject');
    var Clientid = $(element).data('clientid');  // ✅ Corrected
        // Now you can pass the recordId and the current date/time to your backend
    $.ajax({
        url: "{{ route('insertstartrecord') }}",  // Replace with your backend route
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}',  
            recordId: recordId,  
            startTime: formattedDate,  
            Id: Id,
            Type: Type,
            Types: Types,
            Subject: Subject,
            Clientid: Clientid,
        },
        success: function(response) {
        
            console.log('Record started at ' + formattedDate);
            

            // Hide all Start buttons and show only the End button for the selected record
            // Find all Start buttons and hide them
            document.querySelectorAll('.start-btns').forEach(function(button) {
                button.style.display = 'none';
            });

            // Show the End button for the current record
            var endButton = document.getElementById('stop-' + recordId);
            endButton.style.display = 'inline-block';
            endButton.style.backgroundColor = 'red';  // Set the End button's background color to red
            location.reload();
            
            // Optional: You can add any other logic you want to update the record's status in the UI (like updating the row).
        },
        error: function(err) {
            // Handle any errors
            console.log('Error while starting the record');
        }
    });

    }

    $(document).ready(function() {
        
        var recordId = $(this).data('record-id'); // You can use a data attribute or fetch it dynamically
        var user_id = {{ Auth::user()->id }}; // Fetch the user ID from backend
        var status = 1; // Set the status

         function fetchStartRecord() {
        $.ajax({
            url: "{{ route('getstartrecord') }}",  // Replace with your backend route
            method: 'GET',
            data: {
                _token: '{{ csrf_token() }}',  // CSRF token for security
                user_id: user_id,  // Pass the user ID to identify the user
                status: status,  // Pass the current status when the action starts
            },
            success: function(response) {
            console.log(response);

             const table = document.getElementById('todays_work');
             var dataTable = $('#todays_work').DataTable();

            if (Object.keys(response).length == 0) {
                // If response is empty, show all Start buttons and hide all End buttons
                document.querySelectorAll('.start-btns').forEach(function(button) {
                    button.style.display = 'inline-block';
                });

                document.querySelectorAll('.stop-btns').forEach(function(button) {
                    button.style.display = 'none';
                });
            } else {
                document.querySelectorAll('.start-btns').forEach(function(button) {
                    button.style.display = 'none';
                });

                dataTable.rows().every(function () {
                    var rowNode = this.node(); // Get <tr> element
                    var endButton = $(rowNode).find('#stop-' + response.todaywork_id); // Find the button inside row
                    var startButton = $(rowNode).find('#start-' + response.todaywork_id);

                    if (endButton) { 
                        endButton.css({ 'display': 'inline-block', 'background-color': 'red' });
                        startButton.css({ 'display': 'none' });

                        var row = endButton.closest('tr');
                        if (row.length) {
                            $('#todays_work tbody').prepend(row);
                        }
                    }
                });

                $(table).on('draw.dt', function() {
                    table.querySelectorAll('.start-btns').forEach(function(button) {
                        button.style.display = 'none';
                    });

                    const paginatedEndButton = table.querySelector('#stop-' + response.todaywork_id);
                    if (paginatedEndButton) {
                        paginatedEndButton.style.display = 'none';
                        
                    }
                });
            }
            },
            error: function(err) {
                // Handle any errors
                console.log('Error while starting the record', err);
            }
        });
         }

         fetchStartRecord();

        $('.first').on('click', function () {
            fetchStartRecord();
        });

        $('.previous').on('click', function () {
            var firstStopButton = $('#todays_work tbody .stop-btns').first(); // Select the first stop button
            if (firstStopButton.length) {
                console.log('First Stop Button ID:', firstStopButton.attr('id')); // Print the first Stop Button ID

                if(firstStopButton.attr('id') == "stop-1"){
                fetchStartRecord();
                }
            }
        });

        
    });
    
</script>

<script>
  $('.stop-btns').on('click', function() {
    
    var type = $(this).data('work');
    var subject = $(this).data('type');
    var esttime = $(this).data('esttime');
    //alert(esttime);
    var recordid = $(this).data('recordid');

    let separator = esttime.includes(':') ? ':' : '.';
    let [hours, minutes] = esttime.split(separator).map(Number);
    let formattedTime = `${hours} Hours ${minutes} Minutes`;
    //alert(formattedTime);
    $('.menutaskname').text(type);
    $('.subtaskname').text(subject);
    $('#total-estimate-time').val(formattedTime);
    //alert(formattedTime);
    $('#RecordId').val(recordid);
  });
</script>
<script>
    function stopAction(recordId) {
        var user_id = {{ Auth::user()->id }}; 
        $.ajax({
            url: "{{ route('getstoprecord') }}",  // Replace with the correct backend route
            method: 'GET',
            data: {
                _token: '{{ csrf_token() }}',  // CSRF token for security
                record_id: recordId,  // Pass the record ID from the button clicked
                user_id: user_id,  // Pass the user ID (e.g., Laravel context)
            },
            success: function(response) {
                console.log('Server Response:', response);
                
                let startTime = response[0].start_time;
                let [datePart, timePart] = startTime.split(', ');
                let [month, day, year] = datePart.split('/');
                let formattedDatePart = `${day}/${month}/${year}`;
                let formattedDateTime = `${formattedDatePart} / ${timePart}`;
                $('#start-datetime').val(formattedDateTime);

                let StartTime = response[response.length - 1].start_time; // Get start time from the response

                    function calculateTotalTime(startTime) {
                        // Format startTime into a valid ISO string (YYYY-MM-DDTHH:MM:SS)
                        let [date, time] = startTime.split(','); // Splitting date and time
                        let [day, month, year] = date.split('/'); // Splitting the date into day, month, year
                        let formattedStartTime = `${year}-${month}-${day}T${time.trim()}`; // Reformat into valid string

                        // Create Date objects for start_time and current time
                        let startDateTime = new Date(formattedStartTime); // converting to Date object
                        let currentDateTime = new Date();  // current date & time

                        let timeDifference = currentDateTime - startDateTime;

                        // Convert the difference into seconds
                        let totalSeconds = Math.floor(timeDifference / 1000);  // converting milliseconds to seconds

                        // Calculate total minutes and remaining seconds
                        let totalMinutes = Math.floor(totalSeconds / 60); // converting to minutes
                        let remainingSeconds = totalSeconds % 60;  // remaining seconds after minutes

                        // Format the result as i:s (minutes:seconds)
                        let formattedTotalTime = `${totalMinutes}:${remainingSeconds < 10 ? '0' + remainingSeconds : remainingSeconds}`;
                        
                        return formattedTotalTime;
                    }

                    let totalTime = calculateTotalTime(StartTime);

                    let [minutes, seconds] = totalTime.split(':').map(Number);
                    let hours = Math.floor(minutes / 60);
                    let remainingMinutes = minutes % 60;

                    let formattedTime = `${hours} Hours ${remainingMinutes} Minutes`;
                    $('#todays-work-time').val(formattedTime);

                    let totalTimes = [];

                    // Loop through all records in the response
                    response.forEach(function(record) {
                        // Check if totaltime exists for the current record (non-null)
                        if (record.totaltime) {
                            totalTimes.push(record.totaltime);
                        }
                    });

                      console.log('All Totaltime Values:', totalTimes);

                      let totalSeconds = totalTimes.reduce((sum, time) => {
                      let [minutes, seconds] = time.split(':').map(Number);
                        return sum + minutes * 60 + seconds;
                    }, 0);

                    // Convert totalSeconds back to `minutes:seconds` format
                    let totalMinutes = Math.floor(totalSeconds / 60);
                    let remainingSeconds = totalSeconds % 60;

                    let finalTotalTime = `${totalMinutes}:${remainingSeconds.toString().padStart(2, '0')}`;
                    console.log('Actual Total Time:', finalTotalTime);
                    
                    let [ftMinutes, ftSeconds] = finalTotalTime.split(':').map(Number);
                    let [tMinutes, tSeconds] = totalTime.split(':').map(Number);

                    // Add the seconds and calculate the carry-over to minutes
                    let totalsSeconds = ftSeconds + tSeconds;
                    let extraMinutes = Math.floor(totalsSeconds / 60);
                    let remainingsSeconds = totalsSeconds % 60;

                    // Add the minutes, including the carry-over
                    let totalsMinutes = ftMinutes + tMinutes + extraMinutes;

                    // Format the final time as `minutes:seconds i:s`
                    let actualsTotalTime = `${totalsMinutes}:${remainingsSeconds.toString().padStart(2, '0')}`;

                    console.log('Actual Total Time:', actualsTotalTime);

                    let [totalMinutess, secondss] = actualsTotalTime.split(':').map(Number);
                    let hourss = Math.floor(totalMinutess / 60);
                    let minutess = totalMinutess % 60;
                    let formattedTimes = `${hourss} Hours ${minutess} Minutes`;

                    $('#actual-total-time').val(formattedTimes);
            },
            error: function(err) {
                console.log('AJAX Request Failed:', err);  // Log any failure
            }
        });
    }
</script>

<script>
$('#status').on('change', function() {
    var totalet = $('#total-estimate-time').val();
    var formattedTimes = $('#actual-total-time').val();

    var estimatedMinutes = convertToMinutes(totalet) + 15;
    var actualMinutes = convertToMinutes(formattedTimes); 

    console.log("Estimated Minutes:", estimatedMinutes);
    console.log("Actual Minutes:", actualMinutes);

    if (actualMinutes > estimatedMinutes) {
        $('#reason').show();
    } else {
        $('#reason').hide();
    }

        function convertToMinutes(timeString) {
        var hourss = 0, minutesss = 0;
        var matchs = timeString.match(/(\d+)\s*Hours?\s*(\d+)?\s*Minutes?/);

        if (matchs) {
            hourss = parseInt(matchs[1]) || 0;
            minutesss = parseInt(matchs[2]) || 0;
        }

        return (hourss * 60) + minutesss;
    }
});

$('#status').on('change', function() {
    var status = $('#status').val();

    if(status == "Ready for Cheked"){
        $('#note').show();
        $('#endingbal').show();
        $('#donetimedate').show();
        $('#discussionwith').hide();
        $('#clientwithwhom').hide();
        $('#memberwithwhom').hide();
        $('#superwithwhom').hide();
        $('#empwithwhom').hide();
        $('#description').hide();
        $('#reason').hide();
        $('#workholdnote').hide();
    } else if(status == "Discussion") {
        $('#note').hide();
        $('#endingbal').hide();
        $('#donetimedate').hide();
        $('#discussionwith').show();
        $('#clientwithwhom').hide();
        $('#memberwithwhom').hide();
        $('#superwithwhom').hide();
        $('#empwithwhom').hide();
        $('#description').hide();
        $('#workholdnote').hide();
        $('#reason').hide();
    } else if(status == "Work Hold") {
        $('#note').hide();
        $('#endingbal').hide();
        $('#donetimedate').hide();
        $('#workholdnote').show();
        $('#discussionwith').hide();
        $('#clientwithwhom').hide();
        $('#memberwithwhom').hide();
        $('#superwithwhom').hide();
        $('#empwithwhom').hide();
        $('#description').hide();
        $('#reason').hide();
    } else if(status == "Work Under Process") {
        $('#note').hide();
        $('#endingbal').hide();
        $('#donetimedate').hide();
        $('#workholdnote').hide();
        $('#discussionwith').hide();
        $('#clientwithwhom').hide();
        $('#memberwithwhom').hide();
        $('#superwithwhom').hide();
        $('#empwithwhom').hide();
        $('#description').hide();
        $('#reason').hide();
    }
    else {
        $('#note').hide();
        $('#endingbal').hide();
        $('#donetimedate').hide();
        $('#discussionwith').hide();
        $('#clientwithwhom').hide();
        $('#memberwithwhom').hide();
        $('#superwithwhom').hide();
        $('#empwithwhom').hide();
        $('#description').hide();
        $('#workholdnote').hide();
        $('#reason').hide();
    }
    
});
$('#discussionwiths').on('change', function() {
    var withwhom = $('#discussionwiths').val();

    if(withwhom == "Insurance Company"){
        $('#clientwithwhom').show();
        $('#memberwithwhom').hide();
        $('#superwithwhom').hide(); 
        $('#empwithwhom').hide();
        $('#agentwithwhom').hide();
        $('#description').show();
        $('#note').hide();
        $('#endingbal').hide();
        $('#donetimedate').hide();
        $('#workholdnote').hide();

    } 
    else if(withwhom == "Agent/Agency") {
        $('#clientwithwhom').hide();
        $('#memberwithwhom').hide();
        $('#empwithwhom').hide();
        $('#agentwithwhom').show();
        $('#description').show();
        $('#note').hide();
        $('#endingbal').hide();
        $('#donetimedate').hide();
        $('#workholdnote').hide();

    }
    else if(withwhom == "Member") {
        $('#clientwithwhom').hide();
        $('#memberwithwhom').show();
        $('#empwithwhom').hide();
        $('#agentwithwhom').hide();
        $('#description').show();
        $('#note').hide();
        $('#endingbal').hide();
        $('#donetimedate').hide();
        $('#workholdnote').hide();

    }else if(withwhom == "Supervisor") {
        $('#clientwithwhom').hide();
        $('#empwithwhom').hide();
        $('#memberwithwhom').hide();
        $('#superwithwhom').show();
        $('#description').show();
        $('#note').hide();
        $('#agentwithwhom').hide();
        $('#endingbal').hide();
        $('#donetimedate').hide();
        $('#workholdnote').hide();

    } else if(withwhom == "Employee") {
        $('#clientwithwhom').hide();
        $('#superwithwhom').hide();
        $('#description').show();
        $('#memberwithwhom').hide();
        $('#empwithwhom').show();
        $('#note').hide();
        $('#agentwithwhom').hide();
        $('#endingbal').hide();
        $('#donetimedate').hide();
        $('#workholdnote').hide();
    
    }  else {
        $('#clientwithwhom').hide();
        $('#superwithwhom').hide();
        $('#memberwithwhom').hide();
        $('#empwithwhom').hide();
        $('#description').hide();
        $('#note').hide();
        $('#agentwithwhom').hide();
        $('#endingbal').hide();
        $('#donetimedate').hide();
        $('#workholdnote').hide();
    }
    
});
</script>
<script>
    function endAction() {
    var currentDate = new Date();
    var formattedDate = currentDate.toLocaleString('en-GB');
    var selectedStatus = $('#status').val();
    var recordId = $('#RecordId').val();
    var addreason = $('#addreason').val();
    var descriptions = $('#descriptionss').val();
    var discussionwith = $('#discussionwiths').val();
    var ClientId = $('#ClientId').val();
    //alert(ClientId);
    var superwithwhom = $('#superwithwhoms').val();
    var date = $('#Date').val();
    var time = $('#Time').val();
    var type = $('#Type').val();
    var subject = $('#Subject').val();
    var empwithwhoms = $('#empwithwhoms').val() || []; 
    var clientwithwhoms = $('#clientwithwhoms').val() || []; 
    var agentwithwhoms = $('#agentwithwhoms').val() || [];
    var endingbal = $('#endingbalance').val();
    var note = $('#notess').val();
    var no = $('#No').val();
    var donedate = $('#donedate').val();
    var donetime = $('#donetime').val();
    var workholdnote = $('#workholdnotes').val();

    $.ajax({
        url: "{{ route('insertendrecord') }}",
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            recordId: recordId,
            endTime: formattedDate,
            workstatus: selectedStatus,
            addreason: addreason,
            descriptions: descriptions,
            discussionwith: discussionwith,
            ClientId: ClientId,
            superwithwhom: superwithwhom,
            date: date,
            time: time,
            type: type,
            subject: subject,
            empwithwhoms: empwithwhoms,
            clientwithwhoms: clientwithwhoms,
            agentwithwhoms: agentwithwhoms,
            endingbal: endingbal,
            note: note,
            no: no,
            donedate: donedate,
            donetime: donetime,
            workholdnote: workholdnote,
        },
        success: function(response) {
        
            console.log('Record ended successfully', response);

            // Hide all end buttons
            document.querySelectorAll('.stop-btns').forEach(function(button) {
                button.style.display = 'none';
            });

            // Show all start buttons
            document.querySelectorAll('.start-btns').forEach(function(button) {
                button.style.display = 'inline-block';
            });
            $('#myModaltaskdetails').modal('hide');
            location.reload();

        },
        error: function(err) {
            console.log('Error while ending the record', err);
        }
    });
}

$(document).ready(function () {

    $("input[data-type='currency']").on({

        keyup: function () {

            formatCurrency($(this));

        },

        blur: function () {

            formatCurrency($(this), "blur");

        }

    });

    function formatNumber(n) {

        // format number 1000000 to 1,234,567

        return n.replace(/\D/g, "").replace(/\B(?=(\d{3})+(?!\d))/g, ",")

    }

    function formatCurrency(input, blur) {

        // appends $ to value, validates decimal side

        // and puts cursor back in right position.



        // get input value

        var input_val = input.val();



        // don't validate empty input

        if (input_val === "") { return; }



        // original length

        var original_len = input_val.length;



        // initial caret position 

        var caret_pos = input.prop("selectionStart");



        // check for decimal

        if (input_val.indexOf(".") >= 0) {



            // get position of first decimal

            // this prevents multiple decimals from

            // being entered

            var decimal_pos = input_val.indexOf(".");



            // split number by decimal point

            var left_side = input_val.substring(0, decimal_pos);

            var right_side = input_val.substring(decimal_pos);



            // add commas to left side of number

            left_side = formatNumber(left_side);



            // validate right side

            right_side = formatNumber(right_side);



            // On blur make sure 2 numbers after decimal

            if (blur === "blur") {

                right_side += "00";

            }



            // Limit decimal to only 2 digits

            right_side = right_side.substring(0, 2);



            // join number by .

            input_val = left_side + "." + right_side;



        } else {

            // no decimal entered

            // add commas to number

            // remove all non-digits

            input_val = formatNumber(input_val);

            input_val = input_val;



            // final formatting

            if (blur === "blur") {

                input_val += ".00";

            }

        }



        // send updated string to input

        input.val(input_val);



        // put caret back in the right position

        var updated_len = input_val.length;

        caret_pos = updated_len - original_len + caret_pos;

        input[0].setSelectionRange(caret_pos, caret_pos);

    }
});

$('.stop-btns').on('click', function() {
    var clientid = $(this).attr('data-clientid'); 
    $('#ClientId').val(clientid);
    var date = $(this).attr('data-date'); 
    $('#Date').val(date);
    var type = $(this).attr('data-types'); 
    $('#Type').val(type);
    var subject = $(this).attr('data-subject'); 
    $('#Subject').val(subject);
    var esttime = $(this).attr('data-esttime'); 
    $('#Time').val(esttime);
    var no = $(this).attr('data-no'); 
    $('#No').val(no);
});
$('.select2').select2();

$('#discussionwiths').on('change', function() {
    var clientid = $('#ClientId').val(); 
    var type = $('#discussionwiths').val();
    var token = "{{ csrf_token() }}"; 

    if(type == "Insurance Company"){

     $.ajax({
        url: "{{ route('empgetclientcontact') }}",
        type: "POST",
        data: {
           clientid: clientid,
           _token: token
        },
        success: function(response) {
                console.log("Response:", response); // Debugging

                $('#clientwithwhoms').empty(); // Clear previous options
                $('#clientwithwhoms').append('<option value="">Select</option>');

                if (response.insurancecompany.length > 0) {
                 $.each(response.insurancecompany, function(index, contact) {
                var ins_name = contact.ins_name ? contact.ins_name : "Unknown";

                $('#clientwithwhoms').append(
                    '<option value="' + ins_name.trim() + '">' + ins_name.trim() + '</option>'
                );
            });

            // Show dropdown after populating data
            $('#clientwithwhom').show();
        }  else {
                    // Hide dropdown if no data is returned
                    $('#clientwithwhom').hide();
                }
            },
        error: function(xhr) {
            console.log(xhr.responseText); // Debugging error
        }
    });
    
    }

    if(type == "Member"){

$.ajax({
   url: "{{ route('empgetmembercontact') }}",
   type: "POST",
   data: {
      clientid: clientid,
      _token: token
   },
   success: function(response) {
           console.log("Response:", response); // Debugging

           $('#memberwithwhoms').empty(); // Clear previous options
           $('#memberwithwhoms').append('<option value="">Select</option>');

           if (response.member.length > 0) {
                $.each(response.member, function(index, contacts) {
                var nametype = contacts.nametype ? contacts.nametype : "Unknown";
                var first_name = contacts.first_name ? contacts.first_name : "Unknown";
                var last_name = contacts.last_name ? contacts.last_name : "Unknown";

                var fullName = nametype + " " + first_name + " " + last_name; 


                $('#memberwithwhoms').append(
                        '<option value="' + fullName + '">' + fullName + '</option>'
                );
            });

               // Show dropdown after populating data
               $('#memberwithwhom').show();
           } else {
               // Hide dropdown if no data is returned
               $('#memberwithwhom').hide();
           }
       },
   error: function(xhr) {
       console.log(xhr.responseText); // Debugging error
   }
});

}

    if(type == "Supervisor"){

     $.ajax({
        type: "POST",
        data: {
           clientid: clientid,
           _token: token
        },
        success: function(response) {
            $('#superwithwhoms').empty(); // Clear previous options
            $('#superwithwhoms').append('<option value="">Select</option>');

            if (response.emp && response.team) {
                $('#superwithwhoms').append(
                    '<option value="' + response.emp + ' (' + response.team + ')">' + response.emp + ' (' + response.team + ')</option>'
                );
            }
        },
        error: function(xhr) {
            console.log(xhr.responseText); // Debugging error
        }
     });
    
    }
});
</script>
<script>
    $('#discussionwiths').on('change', function() {
    var clientid = $('#ClientId').val(); 
    var type = $('#discussionwiths').val();
    var token = "{{ csrf_token() }}";

    if(type == "Agent/Agency"){

     $.ajax({
        url: "{{ route('empgetcagentcontact') }}",
        type: "POST",
        data: {
           clientid: clientid,
           _token: token
        },
        success: function(response) {
                console.log("Response:", response); // Debugging

                $('#agentwithwhoms').empty(); // Clear previous options
                $('#agentwithwhoms').append('<option value="">Select</option>');

                    if (response.agents.length > 0) {
                        $.each(response.agents, function(index, contacts) {
                        var nametype = contacts.nametype ? contacts.nametype : "Unknown";
                        var fname = contacts.fname ? contacts.fname : "Unknown";
                        var lname = contacts.lname ? contacts.lname : "Unknown";

                        var fullName = nametype + " " + fname + " " + lname; 


                        $('#agentwithwhoms').append(
                             '<option value="' + fullName + '">' + fullName + '</option>'
                        );
                    });

                    // Show dropdown after populating data
                    $('#agentwithwhom').show();
                } else {
                    // Hide dropdown if no data is returned
                    $('#agentwithwhom').hide();
                }
            },
        error: function(xhr) {
            console.log(xhr.responseText); // Debugging error
        }
    });
    
    }

});
</script>
<script>
    function getParameterByName(name) {
        let url = new URL(window.location.href);
        return url.searchParams.get(name);
    }

    let alertMessage = getParameterByName('alert');
    
    if (alertMessage) {
        alert("Please start work in To-Day's Worklist");
    }

    $(".opendate").datepicker({

    todayBtn:  1,

    autoclose: true,

    format: "mm/dd/yyyy",


});

   $(document).ready(function () {
        $('.opentime').timepicker({
            timeFormat: 'hh:mm A', // 12-hour format with AM/PM
            interval: 15,
            dropdown: true,
            scrollbar: true
        });

        // Fix for Bootstrap modal issue
        $('.opentime').on('click', function () {
            $('.ui-timepicker-container').css('z-index', 9999);
        });
    });
</script>

<script>

     $(document).on('click', '.deleterelated', function()

        {

            var id = $(this).attr('id');//alert();

            if(confirm("Are you sure you want to Delete this data?"))

            {

                $.ajax({

                    url:"{{route('removerelated.removerelated1')}}",

                    mehtod:"get",

                    data:{id:id},

                    success:function(data)

                    {

                        location.reload(true);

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

            if(confirm("Are you sure you want to Delete this data?"))

            {

                $.ajax({

                    url:"{{route('removenote.removenotes1')}}",

                    mehtod:"get",

                    data:{id:id},

                    success:function(data)

                    {

                        location.reload(true);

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

             //otherid,clientid,employeeuserid,vendorid

             //Client,EE-User,Vendor,Other

             var thisss=$('#notetype_user').val();

             if(thisss =='Client')

             {

                 $('#noteclientid').show();

                 $('#noteemployeeuserid').hide();

                 $('#notevendorid').hide();

                 $('#noteotherid').hide();

             }

             else if(thisss =='EE-User')

             {

                 $('#noteclientid').hide();

                 $('#noteemployeeuserid').show();

                 $('#notevendorid').hide();

                 $('#noteotherid').hide();

             }

             else if(thisss =='Vendor')

             {

                 $('#noteclientid').hide();

                 $('#noteemployeeuserid').hide();

                 $('#notevendorid').show();

                 $('#noteotherid').hide();

             }

             else if(thisss =='Other')

             {

                 $('#noteclientid').hide();

                 $('#noteemployeeuserid').hide();

                 $('#notevendorid').hide();

                 $('#noteotherid').show();

             }

        });

        

        $('#type_user').on('change', function()

        {   

             //otherid,clientid,employeeuserid,vendorid

             //Client,EE-User,Vendor,Other

             var thisss=$('#type_user').val();

             if(thisss =='Client')

             {

                 $('#clientid').show();

                 $('#employeeuserid').hide();

                 $('#vendorid').hide();

                 $('#otherid').hide();

             }

             else if(thisss =='EE-User')

             {

                 $('#clientid').hide();

                 $('#employeeuserid').show();

                 $('#vendorid').hide();

                 $('#otherid').hide();

             }

             else if(thisss =='Vendor')

             {

                 $('#clientid').hide();

                 $('#employeeuserid').hide();

                 $('#vendorid').show();

                 $('#otherid').hide();

             }

             else if(thisss =='Other')

             {

                 $('#clientid').hide();

                 $('#employeeuserid').hide();

                 $('#vendorid').hide();

                 $('#otherid').show();

             }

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

           

                $('#notesrelated').click(function () { //alert();

             var newopt2 = $('#newnotesrelated').val();

             

             if (newopt2 == '') {

                 alert('Please enter somethings!');

                 return;

             }

   

            //check if the option value is already in the select box

             $('#vendor_product option').each(function (index) {

                 if ($(this).val() == newopt2) {

                     alert('Duplicate option, Please enter new!');

                 }

             })

             $.ajax({

               type: "post",

               url: "{!!route('notesrelated.notesrelateds')!!}",

               dataType: "json",

               data: $('#ajax2').serialize(),

               success: function(data){

                  alert('Successfully Added');

                  

                  $('#vendor_product').append('<option value=' + newopt2 + '>' + newopt2 + '</option>');

                  $("#div").load(" #div > *");

                  $("#newnotesrelated").val('');

                  location.reload();

               },

               error: function(data){

                  alert("Error")

               }

               });

            

              $('#basicExampleModalposition').modal('hide');

         });    

         

            

        });



       

        $(function () {

         $('#addrelatedname').click(function () { //alert();

             var newopt = $('#newrelatednames').val();

             

             if (newopt == '') {

                 alert('Please enter somethings!');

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

               url: "{!!route('relatednamesemp')!!}",

               dataType: "json",

               data: $('#ajax1').serialize(),

               success: function(data){

                  alert('Successfully Added');

                  $('#vendor_product').append('<option value=' + newopt + '>' + newopt + '</option>');

                  $("#div").load(" #div > *");

                  $("#newrelatednames").val('');

               },

               error: function(data){

                  alert("Error")

               }

               });

            

              $('#basicExampleModalposition').modal('hide');

         });

     });

</script>

	<script>

		$(document).ready(function(){

			$(".collapse").on('show.bs.collapse', function(e){

				$(".collapse").collapse("hide");

			});

		});

	</script>


    
       <style type="text/css">
      .modal-header {

        border-bottom-color: #caa335;

        background: #ffe97d;

        color: #000;

        border-bottom: 2px solid #062492!important;

    }

    .modal-header .modal-title {

        text-align: center!important;

    }

    .content-header  a {

        border: 2px solid #2fa6f2!important;

    }

    .skin-blue .content-header {

        background: #dae8f9;

        border-top: 2px solid #fff;

        text-align: center;

        color: #222;

        padding-top: 10px;

        padding-bottom: 5px;

    }

    .countbox {

        background: none!important;

        border: 2px solid #ffffff!important;

        float: left!important;

        font-weight: bold;

        font-size: 18px;

        padding: 3px 11px;

    }

    #exampleModal .panel.panel-default .panel-heading h4 {

        font-size: 16px!important;

        padding: 0;

        border: 2px solid #00c0ef !important;

        background: #ffffff;

        color: #005ed2;

    }

    #exampleModal .count_acc {

        background: #00c0ef !important;

        color: #ffffff;

        border: 1px solid #ffffff;

    }

    .panel-title > a {

        padding: 3px; 

        font-size: 15px;

    }

    .more-less {

        font-size: 15px;

    }

    #exampleModal1 .panel.panel-default .panel-heading h4 {

        font-size: 16px!important;

        border: 2px solid #f39c12!important;

        background: none!important;

        color: #96cbea;

    }

    #exampleModal1 .count_acc {

        background: #f39c12;

        color: #ffffff;

        border: 1px solid #ffffff;

    }

    

    #exampleModal2 .panel.panel-default .panel-heading h4 {

        font-size: 16px!important;

        border: 2px solid #dd4b39!important;

        background: none!important;

        color: #96cbea;

    }

    #exampleModal2 .count_acc {

        background: #dd4b39;

        color: #ffffff;

        border: 1px solid #ffffff;

    }



    .count_acc {

        float: left;

        padding: 8px;

        background: #fff;

        color: #269ef3;

        border-radius: 5px;

        width: 90px;

        text-align: center;

        font-size: 16px;

    }

    .ac_name_first {

        width: 100% !important;

        padding: 8px 10px;

        color: #000000;

        font-weight: bold;

        text-align: left;

    }

    #exampleModal i.more-less {

        float: right;

        padding: 8px;

        color: #00c0ef !important;

    }

    

    #exampleModal1 i.more-less {

        float: right;

        padding: 8px;

        color: #f39c12;

    }

    

    #exampleModal2 i.more-less {

        float: right;

        padding: 8px;

        color: #dd4b39;

    }

    .panel-title a.collapsed .glyphicon-plus {

        display: block;

    }

    .panel-title a.collapsed .glyphicon-minus {

        display: none;

    }

    .panel-title a .glyphicon-plus {

        display: none;

    }

    .panel-title a .glyphicon-minus {

        display: block;

    }

    .table-bordered table, tr, td, th {

        border: 1px solid #616161 !important;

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

        display: block !important;

    }
    #accordion .accordion-body {
    padding: 25px 0;
}

    .color1{

        background:#fff;

    }

    .md-card-header{

        margin:-45px 0px 0;

        padding: 5px;

        border-radius: 5px;

    }

    

    .panel-body{

        margin-top:0px;

    }

    .box-title{

        color: #fff;

    font-weight: bold;

    font-size: 16px;

    padding: 0;

    text-align: center;

    }

    .metric li a{

        margin:0px !important;

        background:none !important;

        border: 1px solid #e5e5e5;

    }

    .metric li a span.title{

        color:#000;

    }

    .ol, ul{

        margin-bottom:0px;

    }

    .metric .icon{

        margin:0px;

        padding:10px;

    }

    .bg_card_g{

        background: #fff;

        clear:both;

    }

    .md-g{

        background: #13ad3a;

        BORDER: 1px solid #d5d5d5;

    }

    .md-b{

        background: #35659b;

        BORDER: 1px solid #d5d5d5;

    }

    .bg_card_b{

        background: #fff;

        clear:both;

    }

    .md-r{

        background: #006368;

        BORDER: 1px solid #d5d5d5;

    }

    .bg_card_r{

        background: #fff;

        clear:both;

    }

    .md-y{

        background: #ffca24de;

        BORDER: 1px solid #d5d5d5;

    }

    .bg_card_y{

        background: #fff;

        clear:both;

    }

    .btn{

        border-radius:5px;

    }

    .btn-info{

        border-color:transparent;

    }

    .btn-info:hover{

        border-color:transparent;

    }

    .title{

        color:#999 !important;

    }

    .metric li a span.number{

        width:40px;

    }

    .icon{

        background:#e7e7e7;

    }

    .metric li:hover{

        background:#f9f9f9;

    }

    .box2 .information-btn3:hover{

        box-shadow:0 14px 26px -12px #00c0ef6b, 0 4px 23px 0 rgb(0 0 0 / 12%), 0 8px 10px -5px #00c0ef3b;

    }

    .box3 .information-btn3:hover{

        box-shadow:0 14px 26px -12px #f39c12b5, 0 4px 23px 0 rgb(0 0 0 / 12%), 0 8px 10px -5px #f39c1252;

    }

    .box .information-btn:hover{

        box-shadow:0 14px 26px -12px #dd4b39cf, 0 4px 23px 0 rgb(0 0 0 / 12%), 0 8px 10px -5px #dd4b3970;

    }

    .panel{

        border:0px !Important;

    }

    .panel .panel-heading .panel-title{

        font-size:22px !important;

        padding:15px;

    }



    .mt-60px{

        margin-top:35px;

    }

    .mt-30px{

        margin-top:0px;

    }

    .todo-list>li{

        background:transparent !important;

        border-left:none !important;

    }

    .todo-list>li:hover{

        background:#f9f9f9 !important;

    }

    .todo-list > li p{

        padding:0px 0 0px 35px !important;

    }

    .color1 .number{

        background:#16ad68 !important;

    }

    .color2 .number{

        background:rgb(33 110 197) !important;

    }

    .color3 .number{

        background:rgb(24 135 141) !important;

    }

    .color4 .number{

        background:rgb(219 177 48) !important;

    }

    .dataTables_wrapper .dataTables_filter {
    float: left;
    text-align: right;
    }
    
    </style>

		

@endsection()		