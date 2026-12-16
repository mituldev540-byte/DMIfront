@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
    <!-- MAIN -->
    <style type="text/css">
        .table>tbody>tr>th,
        .table>tfoot>tr>th,
        .table>thead>tr>th {
            line-height: 1 !important;
            padding: 5px !important;
        }

        input[type="checkbox"] {
    accent-color: #1122d4;
}

    .table>tbody>tr>td,
    .table>tbody>tr>th,
    .table>tfoot>tr>td,
    .table>tfoot>tr>th,
    .table>thead>tr>td,
    .table>thead>tr>th {
        padding: 6px 8px 8px 8px !important;
    }

        ul.curency li {
    border: 1px solid;
    padding: 5px 10px;
    margin-bottom: 7px;
    list-style: none;
}
span.col1 {
    margin-left: 340px;
}
.headerCrti .rightCrti #submitBtn {  padding: 0 19px;  border-radius: 8px;  font-size: 14px;}
#submitBtn {
   font-size: 10px; /* Adjust the font size */
   padding: 3px 5px; /* Adjust the padding */
}
.dashbrd {
    margin: 10px 0;
    border-bottom: 2px dashed #4588c4;
}
.secretarcancel {
	position: absolute;
	left: 50%;
	top: 50%;
	transform: translate(-50%, -50%) rotate(315deg);
	font-size: 113px;
	color: red;
	margin: 0px;
    z-index: 1;
}
.mycerti .nav.nav-tabs.tabs1 {margin: 0 -15px;}
.mycerti .nav.nav-tabs.tabs1 li {width: 24.5% !important;}
.mycerti .nav.nav-tabs.tabs1 li a {display: flex;justify-content: center;align-items: center;}
.mycerti .imgBox {position: relative;}
.mycerti .date {position: absolute;	width: 100%;	margin-top: 7.8%;	font-size: 12px;	text-align: center;	font-weight: 600;}
.mycerti .state {position: absolute;	margin-top: 9.8%;	font-size: 12px;	width: 100%;	padding-left: 76.2%;	font-weight: 600;}
.mycerti .numberText {position: absolute;	width: 100%;	margin-top: 16%;	font-size: 14px;	padding-left: 19%;}
.mycerti .shareNumberText {position: absolute;	width: 100%;	margin-top: 16%;	font-size: 14px;	text-align: right;	padding-right: 19%;}
.mycerti .comNameText {position: absolute;	width: 100%;	margin-top: 24.5%;	font-size: 26px;	text-transform: uppercase;	font-weight: 600;}
.mycerti .shareNumber {position: absolute;	width: 100%;	margin-top: 28.6%;	font-size: 11px;	margin-left: -5.3%;	font-weight: 600;}
.mycerti .shareValue {position: absolute;	width: 90%;	margin-top: 28.5%;	font-size: 11px;	margin-left: 15%;	font-weight: 600;}
.mycerti .shareText {position: absolute;	width: 100%;	margin-top: 37.5%;	font-size: 12px;}
.mycerti .nameText {position: absolute;	width: 100%;	margin-top: 34%;	font-size: 23px;}
.mycerti .yearText {position: absolute;	width: 100%;	margin-top: 50%;	font-size: 12px;	text-align: right;	padding-right: 16%;}
.mycerti .monthText {position: absolute;	width: 100%;	margin-top: 50%;	font-size: 12px;	text-align: right;	padding-right: 27%;}
.mycerti .secretaryText {position: absolute;	width: 100%;	margin-top: 52.7%;	font-size: 12px;	text-align: right;	padding-right: 18%;}
.mycerti .presidentText {position: absolute;	width: 37%;	margin-top: 52.7%;	font-size: 14px;	text-align: right;}
.mycerti .dayText {position: absolute;	width: 100%;	margin-top: 49.5%;	font-size: 14px;	text-align: left;	padding-left: 19%;}
#myCheck {position: unset !important;}


#mycertiLLC.mycerti .date {margin-top: 7%;}
#mycertiLLC.mycerti .state {margin-top: 9%;padding-left: 78%;}
#mycertiLLC.mycerti .numberText {margin-top: 15.5%;padding-left: 18%;}
#mycertiLLC.mycerti .nameText {margin-top: 33%;}
#mycertiLLC.mycerti .shareText {margin-top: 36.5%;}
#mycertiLLC.mycerti .yearText {margin-top: 49%;}
#mycertiLLC.mycerti .dayText {	margin-top: 49%;}
#mycertiLLC.mycerti .monthText {	margin-top: 49%;}
#mycertiLLC.mycerti .secretaryText {	margin-top: 52.5%;padding-right: 15%;}
#mycertiLLC.mycerti .presidentText {	margin-top: 52.5%;}
#mycertiLLC.mycerti .shareNumberText {	margin-top: 15%;padding-right: 18%;}
.headerCrti {display: flex;  justify-content: space-between;  margin-bottom: 15px;}
.headerCrti .leftCerti ul {  display: flex;  justify-content: safe;  align-items: center;  list-style: none;  padding: 0;  margin: 0;  column-gap: 18px;}
.headerCrti h4 {  font-size: 16px;  display: inline-block;  margin: 0;}
.headerCrti input {  display: inline-block;}
.headerCrti .rightCrti {  display: flex;  column-gap: 15px;}
.headerCrti .rightCrti #submitBtn {  padding: 0 19px;  border-radius: 8px;  font-size: 14px;background-color:green;color:white;}
.headerCrti .rightCrti #resetBtn {  padding: 0 19px;  border-radius: 8px;  font-size: 14px; background-color:red;}
.search-btn {position: absolute;    top: 46px;    right: 16px;    background: transparent;    border: transparent;}
#addTransfer .t-align {text-align: right;}
    @media print {
   @page {
         margin: 0;
   }
   body {
         margin: 0;
   }
}
@media print {


      body * {
         visibility: hidden;
      }
      .imgBox, .imgBox * {
         visibility: visible;
      }
      .imgBox {
         position: absolute;
         left: 0;
         top: 0;
      }
   }
   @media print and (orientation: landscape) {
        @page {    
            margin: 2cm; /* Adjust margin as needed */
        }
    }

        /* .form_inputs .form-tab{
            width: auto;
            float: none;
            display: flex;
        } */

        .table>tbody>tr>td,
        .table>tfoot>tr>td,
        .table>thead>tr>td {
            line-height: 0.7 !important;
            /* padding: 3px 5px !important; */
            height: 15px !important;
        }

        .btn-success {
            color: #444;
            background: linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%);
            border: 1px solid #e2a616;
            padding: 5px 5px !important;
            font-size: 14px !important;
        }

        .alert-success {
            color: #0f0f0f;
            background-color: #79c879;
            border-color: #3c763d;
        }

        .main-content {
            padding: 0 !important;
        }

        .nav-tabs {
            padding: 4px 12px 4px 12px;
        }

        a.disabled {
        pointer-events: none;
        cursor: default;
        opacity: 0.5;
    }
       input[type="checkbox"] {
            accent-color: red; 
        }
        /* Style for the disabled checkbox */
        input[type="checkbox"]:disabled {
            background-color: red; /* Background color for the checkbox */
            border: 2px solid darkred; /* Border color for the checkbox */
            cursor: not-allowed; /* Shows that the checkbox is disabled */
        }


        .nav-tabs>li>a:first-child {
            margin: 0px 2px 1px 0px;
        }

        .nav-justified>li>a {
            font-size: 15px;
            padding: 5px 0;
        }

        .nav-tabs.nav-justified {
            border-bottom: 1px solid #3598dc;
        }

        .table>thead:first-child>tr:first-child>th {
            font-size: 14px;
        }

        .table>tbody>tr>td,
        .table>tfoot>tr>td,
        .table>thead>tr>td {

            font-size: 14px;
        }

        .Branch {
            margin-top: 0px !important;
            width: 90% !important;
        }

        .btn-renew {
            clear: both;
        }

        .btnaddrecord {
            margin-top: 6px;
        }

        #headingtwo .glyphicon-minus {
            display: none;
        }

        #accordion .glyphicon-minus {
            display: none;
        }
        .input-symbol-percent {
            position: relative;
        }
        .input-symbol-percent input {
            padding-left:15px !important;
        }
        .input-symbol-percent:after {
            position: absolute;
            top: 7px;
            content:"$";
            left: 5px;
        }
        .Req_S{
        color:red;
        }

/* ======= */
        .row.add-btn-box {position: relative !important;}
        .add-btn-box > .col-md-2 {width: auto;position: absolute;right: 250px;top: 50%;transform: translateY(-50%);}
        .add-btn-box > .col-md-10 { width: auto;    float: right;   margin-right: -10px;}
        .add-btn-box > .col-md-2 a {display: flex;align-items: center;}
        .add-btn-box > .col-md-2 a > img{width: 20px; height: 20px !important;}
        .input-symbol-percent::after {top: 20px;}
        div.dataTables_wrapper div.dataTables_filter label { display: flex;align-items: center;}
        .table > thead > tr > th {white-space: nowrap; padding-right: 25px !important;}
        #myTab2.nav {position: relative;}
        .arrow-btn, .add-license-record {display: inline-block;position: absolute;right: 20px;top: 50%;transform: translateY(-50%);}
        .arrow-btn > img {width: 25px;height: 25px !important;object-fit: contain;}
        .add-license-record {right: 50px;}
        div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
        .dt-buttons img {width: 25px;}
        .table-responsive{width: 100%;}
        .jump-btn {position: absolute;top: 50%;right: 10px;transform: translateY(-50%);}
        .jump-btn > img{width: 20px; height: 20px !important; object-fit: contain;}

        /* === */

        .table > tbody > tr > td, .table > tbody > tr > th, .table > tfoot > tr > td, .table > tfoot > tr > th, .table > thead > tr > td, .table > thead > tr > th {line-height: 1.42857143 !important;height: 15px !important;vertical-align: middle;}
        table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
        table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}
        .text-center {text-align: center !important;}
        td .btn-view-edit,td .view-btn,td .btn-delete, td .btn-view-print{background: none !important;display: inline-block;cursor: pointer;}
        td .btn-view-edit > i{border: 1px solid #367fa9;color: #3db0e1;height: 27px;width: 27px;line-height: 1.4;transition: all 0.2s;  border-radius: 3px;text-align: center;margin: 0;background:none;display: flex;justify-content: center;align-items: center;}
        td .view-btn > i{border: 1px solid #2869e0;color: #2869e0;height: 27px;width: 27px;line-height: 1.4;transition: all 0.2s;  border-radius: 3px;text-align: center;margin: 0; background:none;display: flex;justify-content: center;align-items: center;}
        td .btn-delete > i{border: 1px solid #da0206;color: #da0206;height: 27px;width: 27px;line-height: 1.4;transition: all 0.2s;  border-radius: 3px;text-align: center;margin: 0; background:none;display: flex;justify-content: center;align-items: center;}
        td .btn-view-print > i{border: 1px solid #367fa9;color: #367fa9;height: 27px;width: 27px;line-height: 1.4;transition: all 0.2s;  border-radius: 3px;text-align: center;margin: 0; background:none; display: flex;justify-content: center;align-items: center;}

        div.dataTables_length, div.dataTables_info, div.dataTables_paginate.paging_input{display: inline-block;vertical-align: middle; padding-top: 0px;}
        div.dataTables_length, div.dataTables_info {width: 25% !important;}
        div.dataTables_info { text-align: right !important; margin-bottom: 0 !important;}
        div.dataTables_paginate {width: 50% !important;}
        div.dataTables_paginate > .pagination {display: flex;justify-content: end;align-items: center;}       


        .add-btns {position: absolute;right: 170px;top: 0;}
        .corporation-subtab > ul.nav {border: none !important; background: transparent;text-align: right; margin: 0 !important;}
        .corporation-subtab > ul > li {width: auto !important;margin: 0 2px !important;display: inline-block;}
        .corporation-subtab > ul > li > a{cursor: pointer;padding: 3px 5px !important;font-size: 15px !important; display: block;width: 100%; color: #333;text-transform: capitalize;background: linear-gradient(180deg, #fdff9a 30%, #e3e449 70%);border: 1px solid #979800 !important;border-radius: 8px;}
        .corporation-subtab > ul > li:hover > a,.corporation-subtab > ul > li.active > a{color: #fff !important;background: #075387 !important;border: 1px solid #075387 !important;}
        .headerCrti {display: flex;justify-content: space-between;margin-bottom: 15px;}
        .headerCrti .rightCrti {display: flex;column-gap: 15px;}
        .headerCrti .leftCerti ul {display: flex;align-items: center;list-style: none;padding: 0;margin: 0;column-gap: 18px;}
        .headerCrti h4 {font-size: 16px;display: inline-block;margin: 0;}
        .headerCrti .rightCrti #submitBtn {padding: 0 19px;border-radius: 8px;font-size: 14px;}
        button#submitBtn {background-color: #04AA6D;color: #ffffff;border: none;padding: 10px 20px;font-size: 17px;cursor: pointer;}
        button#submitBtn:hover {opacity: 0.8;}
        .headerCrti .leftCerti ul > li {display: flex;align-items: center;}
        .headerCrti .rightCrti .startCrti {display: flex;align-items: center;}
        .add-btn {display: flex;justify-content: end;}
        .modal-title {width: 100%;}
        .corporation-subtab > ul {display: flex;align-items: center;flex-wrap: wrap;row-gap: 10px;}
        .upload-box:has(> input) {position: relative;width: 150px;margin-bottom: 0;margin-right: 10px;height: 32px;text-align: left !important;display: flex;align-items: center;}
        .upload-box > input[type="file"] {position: absolute;top: 0;left: 0;height: 100%;width: 100%;opacity: 0 !important;cursor: pointer;}
        div.dataTables_wrapper div.dataTables_length {display: inline-block;vertical-align: middle;padding-top: 0px;width: 25%;float: left;}
        div.dataTables_wrapper div.dataTables_info {display: inline-block;vertical-align: middle;padding-top: 0px;width: 50%; text-align: center;}
        .input-symbol-percent::after {top: 50%;transform: translateY(-50%);}
        #accordion .panel-title > a {position: relative;}
        #accordion .panel-title > a .glyphicon {position: absolute;top: 50%;right: 0;transform: translateY(-50%);}
        .add-btn-box > .add-btns {right: 15px;}
        .px-0{padding-left: 0; padding-right: 0;}
        .mt-10 {margin-top: 10px;}
        .ws-n{white-space: nowrap;}
        #table3_wrapper .add-btn {margin-right: 140px;margin-bottom: -30px;}

        .corporation-subtab > .right-license {display: flex;justify-content: end;}
        .modal-footer .btn-box > ul {margin-bottom: 0;}


        @media (max-width: 1300px) {
            .headerCrti > .leftCerti {width: 100%;}
            .headerCrti > .rightCrti {width: 100%;}
            .headerCrti {flex-wrap: wrap;row-gap: 10px;}
            .headerCrti .leftCerti ul {flex-wrap: wrap;row-gap: 8px;}
        }

        @media (max-width: 1199px) {
            .federal_tabs_main > .row > .col-lg-5 {margin-bottom: 10px;}
            #tab_1_1_2 .table-responsive {overflow-x: hidden;}
            #tab_1_1_2 .table-responsive table{display: block; overflow-x: auto;}
            div.dataTables_length, div.dataTables_info {width: 50% !important;}
            div.dataTables_paginate  {width: 100% !important;}
            
        }

        @media (max-width:1180px) {
            .table-responsive:has(#sampleTableCountrybank) {overflow: hidden;}
            .table-responsive:has(#sampleTableCountrybank) #sampleTableCountrybank{display: block; overflow-x: auto;}
        }

        @media (max-width:1135px) {
            #corporation_renewal .table-responsive{overflow-x: hidden;}
            #corporation_renewal .table-responsive table {display: block; overflow-x: auto;}

        }

        @media (max-width: 991px) {
            /* #add_corporation_renewal .col-md-3 {width: 25%;}
            #add_corporation_renewal .col-md-7 {width: 58.33333333%;}
            #add_corporation_renewal .col-md-1 {    width: 8.33333333% !important;  } */
            .federal_tabs_main > .row > .col-lg-5 .col-md-5 {margin-bottom: 10px;}
            .federal_tabs_main > .row > .col-lg-5 label {text-align: right !important;width: 33.33333333%;}
            .modal-body label {	text-align: left !important;padding-left: 15px !important;}
            #uploaded_taxfile {padding-left: 0 !important;}
            #myModal_Addfederalincomerecord .modal-dialog {max-width: 600px !important;}
            .corporation-subtab > .right-license{margin-bottom: 10px;}

        }
        
        @media (max-width: 920px) {
            #subtab5primary #myTab2.nav-tabs > li {width: calc(50% - 2px) !important;display: inline-block;}
        }

        @media (max-width: 815px) {
            #tab_1_1_3 > .taxation-box > ul {display: flex;flex-wrap: wrap;row-gap: 7px;}
            #tab_1_1_3 > .taxation-box > ul > li {width: calc(100%);}
        }

        @media (max-width:767px) {
            #myTab.nav {display: flex;align-items: center;flex-wrap: wrap; row-gap: 5px;}
            .col-xs-4 {width: 33.33333333%;}
            .col-xs-1 {width: 8.33333333% !important; }
            div.dataTables_wrapper div.dataTables_length, div.dataTables_wrapper div.dataTables_filter, div.dataTables_wrapper div.dataTables_info, div.dataTables_wrapper div.dataTables_paginate {
                text-align: center;
                width: 40%;
            }
        }
        
        @media (max-width: 700px) {
            .arrow-btn, .add-license-record {position: unset;transform: translateY(0%);margin-top: 10px;float: right;}
            .arrow-btn {margin-right: 10px;}
        }

        @media (max-width: 600px) {
            div.dataTables_wrapper div.dataTables_length {width: 100%;}
            div.dataTables_wrapper div.dataTables_info {width: 100%; }
            .nav-tabs > li {width: 100% !important;margin: 0px;}
        }

        @media (max-width: 500px) {
            #add_corporation_renewal .col-md-3 {width: 100%; text-align: left !important;}
            /* #add_corporation_renewal .col-md-7 {width: 100%; padding: 0;} */
            /* #add_corporation_renewal .col-md-1 {padding-left: 15px !important; margin-top: 5px;} */
            #add_corporation_renewal .form_inputs .form-tab{flex-wrap: wrap; row-gap: 5px;}

        }

        @media (max-width:430px) {
            div.dataTables_length, div.dataTables_info {width: 100% !important;}
        }

        @media (max-width:400px) {
            .col-md-3.col-xs-4.text-right {text-align: left;}
            .col-xs-1, .col-xs-10, .col-xs-11, .col-xs-12, .col-xs-2, .col-xs-3, .col-xs-4, .col-xs-5, .col-xs-6, .col-xs-7, .col-xs-8, .col-xs-9{width: 100% !important;}
            .px-0{padding-left: 15px;padding-right: 15px;}
            .pl-0{padding-left: 15px;}
            .pr-0{padding-right: 15px;}
            .add-btns {position: unset;text-align: right;padding-right: 15px;margin-bottom: 5px;}
        }


        @media (max-width:920px) and (min-width:768px) {
            .arrow-btn, .add-license-record {position: unset;transform: translateY(0%);margin-top: 10px;float: right;}
            .arrow-btn {margin-right: 10px;}
            #myTab2.nav-tabs > li {width: 50% !important;}
        }
        </style>


    <div class="main">

        <section class="content-header">
            <h1 class="panel-title">Admin Work Status</h1>
        </section>
        <div class="main-content">
            <div class="container-fluid">
                <div class="portlet-body">
                    <!-- BEGIN FORM-->
                    @if (session()->has('success'))
                        <div class="alert alert-success alert-dismissable">{{ session()->get('success') }}</div>
                    @endif
                    @if (session()->has('error'))
                        <div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>
                    @endif
                 
                    <?php
                       $activeTabs = array_fill(1, 5, '');
                            $tab = request('tab');

                            for ($i = 1; $i <= 5; $i++) {
                                if ($tab !== null && $tab == $i) {
                                    $activeTabs[$i] = 'active';
                                }
                            }

                            // Default fallback if tab is not set
                            if ($tab === null) {
                                $activeTabs[1] = 'active';
                            }
                                
                            if(isset($_REQUEST['tab']) && $_REQUEST['tab']=='1')
                            {
                                $active1='active';
                            }
                            if(isset($_REQUEST['tab']) && $_REQUEST['tab']=='2')
                            {
                                $active2='active';
                            }
                            if(isset($_REQUEST['tab']) && $_REQUEST['tab']=='3')
                            {
                                $active3='active';
                            }
                            if(isset($_REQUEST['tab']) && $_REQUEST['tab']=='4')
                            {
                                $active4='active';
                            }
                    ?>
                        <div class="tabbable-custom nav-justified">
                            <!-- Start Tab -->
                            <ul class="nav nav-tabs nav-justified" id="myTab" style="margin:0px !important;">
                                <li <?php if(empty($_REQUEST['action']) && empty($_REQUEST['action2'])) { ?>class="active"<?php } ?>> 
                                <a href="#tab_1_1_1" data-toggle="tab" aria-expanded="false">
                                        Corporation </a> </li>
                                <li <?php if(isset($_REQUEST['action2']) && $_REQUEST['action2']=='Liicense' ) { ?> class="active"
                                    <?php }else{?>class=""
                                    <?}?>> <a href="#tab_1_1_2" data-toggle="tab" aria-expanded="true"> License</a>
                                </li>
                                <li <?php if(isset($_REQUEST['action2']) && $_REQUEST['action2']=='Taaxation' ) { ?>class="active"
                                    <?php }else{?>class=""
                                    <?}?>> <a href="#tab_1_1_3" data-toggle="tab" aria-expanded="false">
                                        Taxation</a> </li>
                                <li <?php if(isset($_REQUEST['action2']) && $_REQUEST['action2']=='Banking' ) { ?>class="active"
                                    <?php }else{?>class=""
                                    <?}?>> <a href="#tab_1_1_4" data-toggle="tab" aria-expanded="false">
                                        Banking</a> </li>
                                <li <?php if(isset($_REQUEST['action2']) && $_REQUEST['action2']=='Note' ) { ?>class="active"
                                    <?php }else{?>class=""
                                    <?}?>> <a href="#tab_1_1_5" data-toggle="tab" aria-expanded="false"> Note</a>
                                </li>
                            </ul>
                            <!-- End Tab -->
                            <div class="tab-content">
                                <!-- Start Company Info Tab -->

                                <div class="tab-pane fade <?php if(empty($_REQUEST['action']) && empty($_REQUEST['action2'])) { ?>in active<?php } ?> newcheckbox" id="tab_1_1_1">

                                    <div class="federal_tabs_main">
                                        <div class="row">

                                            <div class="col-lg-5 col-md-8 col-xs-12">
                                                <div class="row">
                                                    <div class="col-md-5">
                                                        <div class="row">
                                                            <label class="col-xs-4 ws-n pr-0"  for="" style="margin-top: 5px;">State :</label>
                                                            <div class="col-xs-8">
                                                                <input type="text" value="{{$common->state}}" class="form-control fsc-input" readonly="">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-7">
                                                        <div class="row">
                                                            <label class="col-xs-4 ws-n pr-0"  for=""  style="margin-top: 5px;">Control #:</label>
                                                            <div class="col-xs-8">
                                                                <input type="text" value="{{$common->contact_number}}" class="form-control fsc-input" readonly="">
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-7 col-xs-12 px-0"> 
                                                <div id="corporation_subtab" class="corporation-subtab">
                                                    <ul  class="nav nav-tabs nav-justified">
                                                        <li <?php if(empty($_REQUEST['action']) && empty($_REQUEST['action2'])) { ?> class="active" <?php } ?>>
                                                            <a href="#corporation_renewal" data-toggle="tab" aria-expanded="true">Corporation Renewal </a>
                                                        </li>
                                                        
                                                        <li <?php if(isset($_REQUEST['action2']) && $_REQUEST['action2']=='ShareCerti' ) { ?> class="active"
                                                        <?php }else{?>class=""
                                                        <?}?> ><a href="#Share_Certificate" class=""
                                                            data-toggle="tab">Share Certificate</a></li>

                                                        <li <?php if(isset($_REQUEST['action2']) && $_REQUEST['action2']=='ShareLedger' ) { ?>class="active"
                                                        <?php }else{?>class=""
                                                        <?}?>><a href="#Share_Ledger" data-toggle="tab" aria-expanded="false">Share Ledger</a></li>

                                                        <li <?php if(isset($_REQUEST['action2']) && $_REQUEST['action2']=='ShareTrf' ) { ?>class="active"
                                                        <?php }else{?>class=""
                                                        <?}?>><a href="#Share_Transfer" data-toggle="tab" aria-expanded="false">Share Transfer</a></li>

                                                        <li <?php if(isset($_REQUEST['action2']) && $_REQUEST['action2']=='Amendment' ) { ?>class="active"
                                                        <?php }else{?>class=""
                                                        <?}?>><a href="#amendment" data-toggle="tab" aria-expanded="false">Amendment</a></li>

                                                        <li <?php if(isset($_REQUEST['action2']) && $_REQUEST['action2']=='Minutes' ) { ?>class="active"
                                                        <?php }else{?>class=""
                                                        <?}?>><a href="#minutes" data-toggle="tab" aria-expanded="false">Minutes</a></li>

                                                        <li <?php if(isset($_REQUEST['action2']) && $_REQUEST['action2']=='docs' ) { ?>class="active"
                                                        <?php }else{?>class=""
                                                        <?}?>><a href="#docs" data-toggle="tab" aria-expanded="false">Docs</a></li>

                                                        <li>
                                                            <a href="https://domyinsurance.com/live/Ganesh-Admin/profile?tab=4" title="Admin Profile - Formation" onclick="return checkTotal();" class="new-box" style="background: transparent !important;border: none !important;">
                                                                <img src="https://domyinsurance.com/live/storage/insuranceCompanylogo/Conv.png" class="go-img" style="height:20px; width:20px; object-fit:contain;">
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                            
                                        </div>
                                    </div>                                    

                                    <div class="tab-content">
                                        <div class="tab-pane <?php if(empty($_REQUEST['action']) && empty($_REQUEST['action2'])) { ?>in active<?php } ?> newcheckbox" id="corporation_renewal">
                                            <fieldset>
                                                <div class="row add-btn-box">
                                                    
                                                    <div class="add-btns">                                                        
                                                        <!-- <a href="https://domyinsurance.com/live/Ganesh-Admin/profile#4" title="Admin Profile - Formation" style="display: inline-block; margin-right:10px;"><img src="https://domyinsurance.com/live/storage/insuranceCompanylogo/Conv.png" style="height: 25px;"></a> -->
                                                        <a data-toggle="modal" data-target="#add_corporation_renewal"class="btn btn-primary addnote1" style="color: rgb(255, 255, 255);margin: 0;">
                                                            Add 
                                                        </a>
                                                    </div>
                                                </div>
                                                <!--<span style="position:absolute;margin-left: 70%;z-index:9999;margin-top: 0.5%;"><a data-toggle="modal" data-target="#fadd" class="btn btn-success" style="color:#FFF;background:#e67300  !important;" href="index.php/Login/addformation">Add Data</a></span>-->
                                                <div class="table-responsive">
                                                    <div id="table1_wrapper"
                                                        class="dataTables_wrapper form-inline dt-bootstrap no-footer">
                                                        <div class="top"></div>
                                                        <table class="table table-bordered dataTable no-footer" id="sampleTable"
                                                            role="grid" aria-describedby="table1_info">
                                                            <thead>
                                                                <tr role="row">
                                                                    <th class="sorting_disabled" rowspan="1" colspan="1">Renew For </th>
                                                                    <th class="sorting_disabled" rowspan="1" colspan="1">Renew Year </th>
                                                                    <th class="sorting_disabled" rowspan="1" colspan="1">Paid Amount </th>
                                                                    <th class="sorting_disabled" rowspan="1" colspan="1">Paid Date </th>
                                                                    <th class="sorting_disabled" rowspan="1" colspan="1">Status </th>
                                                                    <th class="sorting_disabled" rowspan="1" colspan="1">Method of Payment </th>
                                                                    <th width="10%" class="sorting_disabled" rowspan="1"colspan="1">Receipt</th>
                                                                    <th width="10%" class="sorting_disabled" rowspan="1"colspan="1">Officer </th>                                                                    <th class="sorting_disabled" rowspan="1" colspan="1"class="noExport" style="min-width: 75px;">Action</th>
                                                                </tr>
                                                            </thead>

                                                            <tbody>

                                                                @foreach($renew_records AS $key=>$corporation_record)

                                                                <tr role="row" class="odd">
                                                                    <td class="text-center">
                                                                        {{$corporation_record['renew_for_year']}} Year </td>
                                                                    <td class="text-center">
                                                                    {{$corporation_record['renew_year']}} </td>
                                                                    <td class="text-center">
                                                                        
                                                                            ${{ number_format($corporation_record['paid_amount'], 2, '.', ',') }}
                                                                    </td>
                                                                    <td class="text-center"> 
                                                                        {{date('d/m/Y',strtotime($corporation_record['paid_date']))}}
                                                                    </td>
                                                                    <td class="text-center">
                                                                        {{$corporation_record['status_text']}} 
                                                                    </td>
                                                                    <td class="text-center">
                                                                        {{$corporation_record['payment_method']}}
                                                                    </td>
                                                                
                                                                    <td class="text-center">
                                                                        <span>
                                                                            @if(isset($corporation_record['annually_receipt']) && $corporation_record['annually_receipt'] != '')
                                                                                <a class="btn-action view-btn openBtnadminformation" data-toggle="modal" num="{{ $corporation_record['id'] }}" target="_blank">
                                                                                    <i class="fa fa-eye" aria-hidden="true" style="color: #0c80e3;" title="Corporation Renewal receipt"></i>
                                                                                </a>
                                                                            @elseif(isset($corporation_record['pdffile']) && $corporation_record['pdffile'] != '')
                                                                                <a class="btn-action view-btn" data-toggle="modal" num="{{ $corporation_record['pdffile'] }}" href="{{ URL::asset('public/adminupload/') }}/{{ $corporation_record['pdffile'] }}" target="_blank">
                                                                                    <i class="fa fa-eye" aria-hidden="true" style="color: #0c80e3;" title="Corporation Renewal receipt"></i>
                                                                                </a>
                                                                            @else
                                                                                --
                                                                            @endif
                                                                        </span>
                                                                    </td>
                                                            
                                                                    <td class="text-center">
                                                                   
                                                                    <span>
                                                                            @if(isset($corporation_record['officer']) && $corporation_record['officer'] != '')
                                                                                <a class="btn-action view-btn openBtnadminformation2" data-toggle="modal" num="{{ $corporation_record['id'] }}" target="_blank">
                                                                                    <i class="fa fa-eye" aria-hidden="true" style="color: #0c80e3;" title="Officer"></i>
                                                                                </a>
                                                                                @elseif(isset($corporation_record['pdffile1']) && $corporation_record['pdffile1'] != '')
                                                                                <a class="btn-action view-btn" data-toggle="modal" num="{{ $corporation_record['pdffile1'] }}" href="{{ URL::asset('public/adminupload/') }}/{{ $corporation_record['pdffile1'] }}" target="_blank">
                                                                                <i class="fa fa-eye" aria-hidden="true" style="color: #0c80e3;" title="Officer"></i>
                                                                            </a>
                                                                            @else
                                                                             --
                                                                            @endif
                                                                        </span>
                                                                    </td>
                                                                    <?php 
                                                                        $formation_latest = DB::table('corporation_renew_records')
                                                                                ->where('renew_for_year', '=', 3)
                                                                                ->latest('id')
                                                                                ->first(); 
                                                                        ?>
                                                                    <td class=" action text-center">
                                                                        <?php $styleid = $loop->index+1 == 1 ? '' : 'pointer-events: none;'; ?>
                                                                        <button type="button" class="btn-action btn-view-edit passingFormation"  data-id="{{$corporation_record['id']}}" style="<?= $styleid ?>"><i class="fa fa-edit"></i></button>
                                                                        <?php if($loop->index+1 == 1){ ?>
                                                                        <a onclick="return confirm('Are you sure to remove this record?')" href="{{route('deleteRenewalRecord',$corporation_record['id'])}}" class="btn-action btn-delete"><i class="fa fa-trash"></i></a>
                                                                        <?php } ?>
                                                                    </td>

                                                                </tr>
                                                                @endforeach
                                                                @if(empty($renew_records))
                                                                <tr>
                                                                    <td colspan="9" style="text-align:center;"> <span>No Record Found</span></td>
                                                                </tr>  
                                                                @endif
                                                            </tbody>
                                                        </table>
                                                    </div>


                                                </div>


                                                <div class="text-right">

                                                </div>
                                            </fieldset>
                                            <p></p>

                                        </div>
                                            @php
                                                $no1 = DB::table('sharecerti_pno')->whereNotNull('issueno')->first();
                                                $no2 = DB::table('sharecerti_pno')->whereNotNull('stockno')->first(); 
                                                $no3 = DB::table('sharecerti_pno')->whereNotNull('starting_certi')->first(); 
                                            @endphp
                                    <div class="tab-pane fade <?php if(isset($_REQUEST['action2']) && $_REQUEST['action2'] == 'ShareCerti') { ?>in active<?php } ?> newcheckbox" id="Share_Certificate">
                                        <form action="{{route('insert.certificate.pdata')}}" method="post"class="form-horizontal" enctype="multipart/form-data">
                                            @csrf

                                            <div class="headerCrti">
                                                <div class="leftCerti">
                                                    <ul>
                                                        <li>
                                                            <h4 style="padding-top:4px;">Authorized to issue:</h4>                                                
                                                            <input type="text" name="issueno" value="{{ isset($no1->issueno) ? $no1->issueno : '' }}" id="issueno" class="form-control" style="text-align:center;width:90px;height:35px;margin-left:10px;margin-right:0;" maxlength="7" {{ isset($no1->issueno) ? 'readonly' : '' }}>
                                                        </li>
                                                        <li>
                                                            <h4 style="padding-top:4px;">Shares common stock: $</h4>                                                
                                                            <input type="text" name="stockno" value="{{ isset($no2->stockno) ? number_format($no2->stockno,2) : '' }}" id="stockno" class="form-control" style="width:90px;height:35px;margin-left:10px;margin-right:0;" {{ isset($no2->stockno) ? 'readonly' : '' }}>
                                                        </li>
                                                        <h4 style="padding-top:4px;">Par value</h4>
                                                    </ul>
                                                </div>
                                                <div class="rightCrti">
                                                    <div class="startCrti">
                                                        <h4 style="padding-top:4px;">Starting Certificate # :</h4>
                                                        <input type="text" name="starting_certi" value="{{ isset($no3->starting_certi) ? $no3->starting_certi : '' }}" id="starting_certi" class="form-control" style="text-align:center;width:90px;height:35px;margin-left:10px;margin-right:0;" maxlength="4" {{ isset($no3->starting_certi) ? 'readonly' : '' }}>
                                                    </div>

                                                    @php
                                                    $shareholders = DB::table('admin_shareholder')->whereNotNull('agent_per')->first();
                                                    $name = isset($shareholders) ? $shareholders->agent_fname1 . ' ' . $shareholders->agent_mname1 . ' ' . $shareholders->agent_lname1 : '';

                                                    $shareTrans = DB::table('fsc_sharetrf')->where('admintrans_from', $name)->count();
                                                    @endphp

                                                    @if($shareTrans > 0)
                                                    @else
                                                    <a class="btn btn-danger" onclick="return confirm('Are you sure you want to reset?')" href="{{ route('pcerti.reset') }}">Reset</a>
                                                    @endif

                                                    
                                                    <input class="btn_new_save btn-primary1 primary1 btn_new_save" type="submit" value="Save" onclick="return checkTotal();" style="padding:0px !important; width: 78px !important; height: 26px !important; border-radius:7px !important"></li>
                                                </div>
                                            </div>
                                        </form>

                                       <script>
                                       $(document).ready(function() {
                                          $('input[name="starting_certi"]').on('input', function() {
                                             // Remove non-numeric characters and limit to 4 digits
                                             $(this).val($(this).val().replace(/\D/g, '').substring(0, 4));
                                          });
                                           $('input[name="stockno"]').on('input', function() {
                                                var numericValue = $(this).val().replace(/\D/g, '');
    
                                                // Add $ sign
                                                var formattedValue = numericValue;

                                                // Update the input field value
                                                $(this).val(formattedValue);
                                           });
                                            $('#starting_certi').on('input', function() {
                                            var no = $(this).val();
                                            });
                                            $('#issueno').on('input', function() {
                                                // Remove non-numeric characters and limit to 8 digits
                                                var formattedValue = $(this).val().replace(/\D/g, '').substring(0, 7);
                                                
                                                // Add commas for every thousand separator
                                                formattedValue = Number(formattedValue).toLocaleString('en');

                                                // Update the input field value
                                                $(this).val(formattedValue);
                                            });
                                        });
                                        </script>

                                            

                                                <?php
                                                $shareholders = DB::table('admin_shareholder')->whereNotNull('agent_per')->orderBy('id','ASC')->get();
                                                $no = DB::table('sharecerti_pno')->value('starting_certi'); 
                                                $total = DB::table('admin_shareholder')->sum('agent_per');
                                               
                                                ?>

                                                    <div class="clear"></div>

                                                    <div class="table-responsive">

                                                            <table class="table table-hover table-bordered dataTable no-footer">
                                                                <thead>

                                                                    <tr>

                                                                        <th width="10%" style="border: none !important; border-right: 1px solid #000 !important">
                                                                            Certificate #</th>

                                                                        <th style="border: none !important;  border-right: 1px solid #000 !important">
                                                                            Certificate Holder Name</th>

                                                                        <th width="16%"style="border: none !important; border-right: 1px solid #000 !Important">% of Share</th>

                                                                        <th width="16%" style="border: none !important; border-right: 1px solid #000 !Important">
                                                                            No. of Share</th>

                                                                        <th width="13%" style="border: none !important; border-right: 1px solid #000 !important">
                                                                            Effective Date</th>

                                                                        <th width="10%" style="border: none !important; border-right: 1px solid #000 !important;min-width: 90px;">
                                                                            Amount</th>

                                                                        <th width="5%" style="border: none !important; border-right: 1px solid #000 !important">
                                                                            Void</th>

                                                                        <th width="5%" style="border: none !important; border-right: 1px solid #000 !important">View</th>

                                                                        <th width="10%" style="border: none !important">Action</th>

                                                                    </tr>

                                                                </thead>
                                                                <tbody class="addsharecerti">
                                                                    @foreach($shareholders as $index => $ak)
                                                                    <?php 
                                                                    $allvaluezoro=sprintf("%.2f", $ak->agent_per);
                                                                    ?>
                                                                    @if($allvaluezoro!='0.00')
                                                                    <tr @if(isset($ak) && property_exists($ak, 'void') && $ak->void != '1')style="background:#b9f0b2 !important;border:1px solid !important;"@endif>

                                                                    <td><input type="text" style="text-align:center;" value="@if($ak->certificate_number != '') {{$ak->certificate_number}} @else{{ $no + $index }}@endif" class="form-control" readonly></td>

                                                                    <td><input type="text" value="{{ $ak->agent_fname1 . ' ' . $ak->agent_mname1 . ' ' . $ak->agent_lname1 }}" class="form-control" readonly></td>
<!--                                                                     <input name="total" style="text-align: right;" value="{{ number_format($total,2)}}%" data-totalvalue="{{ number_format($total,2)}}%" type="text" placeholder="" id="total" style="text-align:right;" class="txtOnly form-control total" readonly/>
 -->                                                                    <td><input type="text" id="total" data-totalvalue="{{ $total }}" style="text-align:right;" value="{{ sprintf("%.2f", $ak->agent_per) }}" class="form-control" readonly></td>
                                                                    <td style="text-align:right;">
                                                                        <?php 
                                                                    if(isset($no1->issueno))
                                                                    {
                                                                        if (isset($no1->issueno) && isset($ak->agent_per)) {
                                                                    
                                                                        $persantnew=sprintf("%.2f", $ak->agent_per);
                                                                        $persant = $persantnew;
                                                                        $issuenonew = $no1->issueno;  
                                                                        $issueno = str_replace(',', '', $issuenonew);  
                                                                        $sharedata = ((float) $issueno * (float) $persant) / 100;
                                                                        $alldata=number_format($sharedata, 2);

                                                                        }
                                                                    }
                                                                    
                                                                    ?><input type="text" style="text-align:right;" value="@if(isset($alldata)){{$alldata}}@endif" class="form-control" readonly></td>
                                                                

                                                                    <td>
                                                                    <input type="text" style="text-align:center;" value="{{date('m/d/Y', strtotime($ak->effective_date))}}"  class="form-control" readonly></td>

                                                                    <td><input type="text" style="text-align:right;" class="form-control" value="@if(isset($ak->amount)) {{$ak->amount}}@endif"></td>

                                                                    <td class="text-center">
                                                                    
                                                                    <input class="fsc-form-label" type="checkbox" id="myCheck" name="myCheck" style="pointer-events: none;opacity: 0.6;" @if($ak->void=='1') checked @endif>
                                                                    
                                                                        </td>
                                                                    <td class="text-center">
                                                                    <?php /* if($common->formation == 'Corporation'){ */ ?>
                                                                    <a class="btn-view-edit1" data-toggle="modal" data-id="{{$ak->id}}" data-target="#mycertiImg">                                                   
                                                                        <i class="fa fa-eye" aria-hidden="true"></i>
                                                                    </a>
                                                                    <?php /* } elseif ($common->formation == 'LLC') { */ ?>
                                                                    <!-- <a class="btn-view-edit1" data-toggle="modal" data-id="{{$ak->id}}" data-target="#mycertiLLC">                                                   
                                                                        <i class="fa fa-eye" aria-hidden="true"></i> -->
                                                                    </a>
                                                                    <?php /* } */ ?>
                                                                    </td>
                                                                    <td class="text-center">

                                                                    <a class=" btn-view-edit" data-toggle="modal" data-target="#mycertipdf"><i
                                                                            class="fa fa-print"></i></a>

                                                                    </td>

                                                                </tr>
                                                                @endif
                                                                    @endforeach
                                                                    <!-- Add more rows as needed -->
                                                                </tbody>
                                                            </table>
                                                            
                                                    </div>

                                                </div>
                                                <script>
                                            function checkTotal() {
                                                var totalPercentage = parseFloat($("#total").attr('data-totalvalue').replace('%', ''));
                                                if (totalPercentage !== 100) {
                                                    alert("You need to complete 100% before jumping to work status.");
                                                    return false; 
                                                }
                                                return true; 
                                            }
                                            </script>


                                                <script>
                                                    $(document).ready(function() {
                                                        $("#Certificate").click(function() {
                                                            var formData = $("#certificateForm").serializeArray();

                                                            $(".addsharecerti tr").each(function() {
                                                                var rowData = {};
                                                                $(this).find(":input").each(function() {
                                                                    rowData[this.name] = $(this).val();
                                                                });
                                                                formData.push(rowData);
                                                            });
                                                            $.ajax({
                                                                type: "POST",
                                                                url: "{{ route('CertificateAdd') }}",
                                                                data: formData,
                                                                success: function(response) {
                                                                    console.log(response);
                                                                },
                                                                error: function(error) {
                                                                    console.log(error.responseJSON);
                                                                    alert('Error adding certificates');
                                                                }
                                                            });
                                                        });

                                                        $(document).on('click', '.btn-delete', function() {
                                                            var certiId = $(this).data('certi-id');
                                                            var deleteBtn = $(this); 

                                                            $.ajax({
                                                                type: "GET",
                                                                url: "/certificates/" + certiId,
                                                                success: function(response) {
                                                                    console.log(response);
                                                                    // Remove the corresponding row from the table
                                                                    deleteBtn.closest('tr').remove();
                                                                },
                                                                error: function(error) {
                                                                    console.log(error.responseJSON);
                                                                }
                                                            });
                                                        });
                                                    });
                                                </script>



                                            <div class="tab-pane <?php if(isset($_REQUEST['action2']) && $_REQUEST['action2'] == 'ShareLedger') { ?>in active<?php } ?> newcheckbox" id="Share_Ledger">
                                                @php
                                                $no = DB::table('sharecerti_pno')->value('starting_certi'); 
                                                $shareholders = DB::table('admin_shareholder')->whereNotNull('agent_per')->get();
                                                @endphp
                                                    <div class="clear"></div>
                                                    <div class="table-responsive mt10">
                                                        <table class="table table-bordered table-striped">
                                                            <thead>
                                                                <tr>
                                                                    <th>Share No</th>
                                                                    <th>Name Of Certificate Holder</th>
                                                                    <th style="white-space: nowrap;">
                                                                        <span style="display: block;">Certificates Issued </span>
                                                                        <span style="display: block;">No. Share* </span>
                                                                    </th>
                                                                    <th style="white-space: nowrap;">
                                                                        <span style="display: block;">From Whom Transefered </span>
                                                                        <span style="display: block;">(If Original Issue Enter As Such)</span>
                                                                    </th>
                                                                    <th>Amount Paid Thereon</th>
                                                                    <th>Date Of Shares*</th>
                                                                    <th>Shares Certificates No. (Surrendered)</th>
                                                                    <th style="white-space: nowrap;">
                                                                        <span style="display: block;">No Of Shares </span>
                                                                        <span style="display: block;">Surrendered</span></th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                            @foreach($shareholders as $index => $ak)
                                                            <?php 
                                                            $allvaluezoro=sprintf("%.2f", $ak->agent_per);
                                                            ?>
                                                            @if($allvaluezoro!='0.00')
                                                            <tr @if(isset($ak) && property_exists($ak, 'void') && $ak->void != '1')style="background:#b9f0b2 !important;border:1px solid !important;"@endif>
                                                                <td>@if($ak->certificate_number != '') {{$ak->certificate_number}}  @else{{ $no + $index }}@endif</td>

                                                                <td style="text-align:left !important;">{{ $ak->agent_fname1 . ' ' . $ak->agent_mname1 . ' ' . $ak->agent_lname1 }}</td>

                                                                <td style="text-align:center;">{{ sprintf("%.2f", $ak->agent_per) }}</td>

                                                                <td style="text-align:center;">@if($ak->agent_orignalissue === 'Yes')
                                                                <?php echo 'Original Issue'; ?>
                                                                @else
                                                                @if(isset($ak->agent_orignalissue ))
                                                                            {{$ak->agent_orignalissue }}
                                                                         @endif
                                                                <!--<span style="text-align:center;font-size: 24px;" class="right-symbol">&#10003;</span>-->
                                                                @endif</td>

                                                                <td style="text-align:right">@if(isset($ak->amount ))
                                                                    {{$ak->amount }}
                                                                    @endif</td>

                                                                <td style="text-align:center;" >{{ date('m/d/Y', strtotime($ak->effective_date)) }}</td>

                                                                <td style="text-align:center;">@if(isset($ak->ShareCertificateNoSurrendered ))
                                                                    {{$ak->ShareCertificateNoSurrendered }}
                                                                    @endif</td>

                                                                <td style="text-align:center;">@if(isset($ak->sellshare)){{ sprintf("%.2f", $ak->sellshare) }}@endif</td>

                                                            </tr>
                                                            @endif
                                                            @endforeach
                                                            </tbody>
                                                        </table>
                                                </div>
                                            </div>

                                        <div class="tab-pane <?php if(isset($_REQUEST['action2']) && $_REQUEST['action2'] == 'ShareTrf') { ?>in active<?php } ?> newcheckbox" id="Share_Transfer">
                                        <div class="add-btn">
                                                 <?php 
                                                        $addsharenumber=DB::table('sharecerti_pno')->get()->count();
                                                        if($addsharenumber>0)
                                                        {
                                                        ?>
                                                <a class="btn_new btn-renew btn-primary" data-toggle="modal" data-target="#addTrans" style="margin-bottom:10px; width: 50px !important; border-radius: 3px !important;">Add</a>
                                            <?php 
                                                        }else{ ?>
                                                    
                                                             <a href="https://domyinsurance.com/live/Ganesh-Admin/workstatus?action2=ShareCerti"  class="btn_new btn-renew btnaddrecord" style="width:300px;margin-bottom:10px; background: #286090 !important; border-color: #286090 !important; font-weight: 400 !important; font-size: 14px !important; color: #fff !important; border-radius: 3px !important">First You Need The Add Certificate No</a>
                                     
                                                    <?php }?>

                                            </div>
                                            @php
                                                $shareTrans =DB::table('fsc_sharetrf')->get();
                                            @endphp
                                            <div class="table-responsive">
                                                <table class="table table-hover table-bordered dataTable no-footer">
                                                    <thead>
                                                        <tr>
                                                            <th>Transfer No.</th>
                                                            <th>Transfer Effective Date</th>
                                                            <th>Transfer From</th>
                                                            <th>Transfer To</th>
                                                            <th>How Many Shares</th>
                                                            <th>Purchase price</th>
                                                            <th>Position</th>
                                                            <!--ShareTransfer-->
                                                            <th>Agreement</th>
                                                            <th style="min-width: 75px;">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($shareTrans as $shareTransfer)
                                                        <tr>

                                                            <td style="text-align:center;">
                                                                {{$shareTransfer->admintrans_no}}
                                                            </td>

                                                            <td style="text-align:center;">
                                                                {{ date('m/d/Y', strtotime($shareTransfer->admintrans_date)) }}
                                                            </td>

                                                            <td style="text-align:center;">
                                                                {{$shareTransfer->admintrans_from}}
                                                            </td>

                                                            <td style="text-align:center;">
                                                                {{$shareTransfer->admintrans_to}}
                                                            </td>

                                                            <td style="text-align:center;">
                                                            {{ sprintf("%.2f", $shareTransfer->admintrans_shares) }}
                                                            </td>

                                                            <td style="text-align:center;">
                                                                {{$shareTransfer->adminpurchase_price}}
                                                            </td>

                                                            <td style="text-align:center;">
                                                                {{($shareTransfer->admin_position)}}
                                                            </td>

                                                            <td style="text-align:center;">
                                                            <a class="btn-view-edit1 agreementsviews" data-toggle="modal" data-id="{{$shareTransfer->id}}" data-target="#mycertiagreement" >                                                   
                                                                <i class="fa fa-eye" aria-hidden="true"></i>
                                                                </a>
                                                            </td>
                                                            

                                                            <td class="text-center" style="text-align:center;">

                                                                <button type="button" class="btn-action btn-view-edit transtypeAdd" data-id="{{ $shareTransfer->id }}" style="border: none;"><i class="fa fa-edit"></i></button>

                                                                <a onclick="return confirm('Are you sure to remove this record?')" href="{{route('deletetranstype',$shareTransfer->id)}}" class="btn-action btn-delete"><i class="fa fa-trash"></i></a>


                                                            </td>

                                                        </tr>
                                                    @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                        <div class="tab-pane <?php if(isset($_REQUEST['action2']) && $_REQUEST['action2'] == 'Amendment') { ?>in active<?php } ?> newcheckbox" id="amendment">
                                            <h2>Amendment </h2>
                                        </div>

                                        <div class="tab-pane <?php if(isset($_REQUEST['action2']) && $_REQUEST['action2'] == 'Minutes') { ?>in active<?php } ?> newcheckbox" id="minutes">
                                            <div class="add-btn">
                                                <a class="btn_new btn-renew btn-primary" data-toggle="modal" data-target="#addNewminutes" style="margin-bottom:10px; width: 50px !important; border-radius: 3px !important;">Add</a>
                                            </div>
                                            <div class="table-responsive">

                                                <table class="table table-hover table-bordered dataTable no-footer">

                                                    <thead>
                                                        <tr>
                                                            <th style="width:5%; border: none !important; border-right: 1px solid #000 !important">No.</th>
                                                            <th class="" style="width:110px; border: none !important; border-right: 1px solid #000 !important">Type</th>
                                                            <th style="width:70px; border: none !important; border-right: 1px solid #000 !Important">Name</th>
                                                            <th style="width:60px; border: none !important; border-right: 1px solid #000 !Important">Status</th>
                                                            <th style="width:10px; border: none !important;min-width: 110px;">Action</th>
                                                        </tr>

                                                    </thead>

                                                    <tbody>
                                                        
                                                        @foreach($adminminutes as $min1)
                                                            <tr>
                                                             <?php 

                                                                if($min1->mail_status==0){$mailstatus="Pending send email!!";} if($min1->mail_status==1){$mailstatus="Sent email.";} 

                                                                if($min1->mail_status==2){$mailstatus="Client view email.";} 

                                                                if($min1->mail_status==3){$mailstatus="Rec'd.";} 

                                                                ?>

                                                                <td class="text-center">{{$loop->index+1}}</td>

                                                                <td class="text-left">{{$min1->minutestype}}</td>

                                                                <td class="text-left">{{$min1->name}}</td>

                                                                <td class="text-left">{{$mailstatus}}</td>



                                                                <td class="text-center">

                                                                <?php if($min1->documenttype=='content'){ ?>

                                                                <button type="button" class="btn-action  btn-primary workdocscontent"
                                                                    data-id="{{$min1->document}}"
                                                                    style="background-color: transparent;"><i class="fa fa-eye"
                                                                        style="color: #2869e0;height: 26px;width: 27px;line-height: 1.4;border: 1px solid #2869e0;border-radius: 3px;background: transparent;background-color: transparent;"></i></button>

                                                                <?php }else{ ?>

                                                                <a href="{{url('public/clientdoc')}}/{{$min1->document}}" target="_blank"
                                                                    class="" class="btn-action btn-view-edit btn-primary "><i
                                                                        class="fa fa-eye"></i></a>

                                                                <?php } ?>



                                                                <a href="#"
                                                                    data-toggle="tooltip" title="{{$mailstatus}}"
                                                                    class="btn-action btn-view-edit btn-primary "
                                                                    style="<?php if($min1->mail_status>1){echo " pointer-events:
                                                                    none;";} ?>"><i
                                                                        class="fa fa-envelope<?php if($min1->mail_status>1){echo "
                                                                        -open-o";} ?>"></i></a>

                                                                    <a onclick="return confirm('Are you sure to remove this record?')" 
                                                                    href="{{route('deleteminutes',$min1->id)}}" 
                                                                    class="btn-action btn-delete"
                                                                    style="<?php if($min1->mail_status==3){echo " pointer-events:
                                                                    none;";} ?>"><i class="fa fa-trash"></i></a>

                                                                </td>

                                                            </tr>
                                                            @endforeach                                                      
                                                    </tbody>
                                                </table>                  
                                            </div>
                                        </div>

                                        <div class="tab-pane <?php if(isset($_REQUEST['action2']) && $_REQUEST['action2'] == 'docs') { ?>in active<?php } ?> newcheckbox" id="docs">
                                            <div class="add-btn">
                                                <a class="btn_new btn-renew btn-primary" data-toggle="modal" data-target="#addNewdocs" style="margin-bottom:10px; width: 50px !important; border-radius: 3px !important;">Add</a>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-hover table-bordered dataTable no-footer">

                                                    <thead>

                                                        <tr>

                                                            <th style="width:5%; border: none !important; border-right: 1px solid #000 !important">
                                                                No.</th>

                                                            <th class="" style="width:80px; border: none !important; border-right: 1px solid #000 !important">
                                                                Type of the Document</th>

                                                            <th style="width:80px; border: none !important; border-right: 1px solid #000 !Important">
                                                                Name of the Document</th>

                                                            <th style="width:80px; border: none !important; border-right: 1px solid #000 !Important">
                                                                Status</th>

                                                                <th style="width:80px; border: none !important; border-right: 1px solid #000 !Important">
                                                                Note</th>

                                                            <th style="width:10px; border: none !important;min-width: 110px;">Action</th>

                                                        </tr>

                                                    </thead>

                                                    <tbody>
                                                        <tr>                                                         
                                                            @foreach($admindoc as $doc1)
                                                                <?php 
                                   // print_r($doc1);
                                                                if($doc1->mail_status==0){$mailstatus="Pending send email!!";} if($doc1->mail_status==1){$mailstatus="Sent email for the client signature.";} 

                                                                if($doc1->mail_status==2){$mailstatus="Client view email.";} 

                                                                if($doc1->mail_status==3){$mailstatus="Received for the email client signature.";} 

                                                                ?>

                                                                <td class="text-align:left !important;">{{$loop->index+1}}</td>

                                                                <td class="text-align:left !important;">{{$doc1->doctype}}</td>

                                                                <td class="text-align:left !important;">@if(isset($doc1->name)){{$doc1->name}}@else {{$doc1->doctype}} @endif</td>

                                                                <td class="text-align:left !important;">@if($doc1->doctype=='Certificate Of Corporation' || $doc1->doctype=='Articles Of Incorporation') @else {{$mailstatus}} @endif</td>

                                                                <td class="text-center !important;">
                                                                @if(isset($doc1->docnote))
                                                                <button type="button"  class="btn-action  btn-primary workdocscontentnote"
                                                                    data-id="{{$doc1->docnote}}" 
                                                                    style="background-color: transparent;"><i class="fa fa-eye"
                                                                        style="color: #2869e0;height: 26px;width: 27px;line-height: 1.4;border: 1px solid #2869e0;border-radius: 3px;background: transparent;background-color: transparent;"></i></button>
                                                                @endif
                                                                </td>

                                                                <td class="text-center">

                                                                <?php if($doc1->documenttype=='content'){ ?>
                                                                
                                                                <button type="button"  class="btn-action  btn-primary @if($doc1->mail_status==3)
                                                                            workdocscontentsig
                                                                        @else
                                                                            workdocscontent
                                                                        @endif"
                                                                    data-id="{{$doc1->document}}" 
                                                                    style="background-color: transparent;"><i class="fa fa-eye"
                                                                        style="color: #2869e0;height: 26px;width: 27px;line-height: 1.4;border: 1px solid #2869e0;border-radius: 3px;background: transparent;background-color: transparent;"></i></button>

                                                                <?php }else{ ?>

                                                                <a href="{{url('public/clientdoc')}}/{{$doc1->document}}" target="_blank"
                                                                    class="" class="btn-action btn-view-edit btn-primary "><i
                                                                        class="fa fa-eye"></i></a>

                                                                <?php } ?>

                                                                <a href="#" title="{{$mailstatus}}"
                                                                    data-toggle="tooltip" 
                                                                    class="btn-action btn-view-edit btn-primary "
                                                                    style="<?php if($doc1->mail_status>1){echo "";} ?>"><i
                                                                        class="fa fa-envelope<?php if($doc1->mail_status>1){echo "
                                                                        -open-o";} ?>"></i></a>

                                                                  <a onclick="return confirm('Are you sure to remove this record?')" 
                                                                href="{{route('adminworkstatus.destroydocument',$doc1->id)}}" 
                                                                class="btn-action btn-delete"><i class="fa fa-trash"
                                                                style="<?php if($doc1->mail_status==3){echo " ";} ?>"></i></a>

                                                                </td>

                                                            </tr>
                                                            @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- ========== -->

                                <div class="tab-pane fade <?php if(isset($_REQUEST['action2']) && $_REQUEST['action2'] == 'Liicense') { ?>in active<?php } ?> newcheckbox" id="tab_1_1_2">
                                     <div class="tab-pane fade in active" id="tab2primary">
                                                <div class="form-group row  card" style="background: #e0f1fd !important;border: 1px solid #3598dc !important;margin: auto;margin-bottom: 2px;">
                                                    <div class="corporation-subtab" style="position: relative;">
                                                        <ul class="nav nav-tabs nav-justified">
                                                            <li class="active" id="avtiveremove1"><a href="#" id="subtab8primary" class="" data-toggle="tab">Business License</a></li> 
                                                            <li id="avtiveremove2"><a href="#" class="" id="subtab9primary" data-toggle="tab">Professional License</a></li>
                                                        </ul>
                                                        <div class="right-license">
                                                            <span class="add-license-record">
                                                                <a data-toggle="modal" data-target="#ladd" class="btn btn-primary addnote1" style=""href="#" id="AddLicenseRecord">Add License Record</a>
                                                            </span>
                                                            <a href="https://domyinsurance.com/live/Ganesh-Admin/profile#6" title="Admin Profile - License" class="arrow-btn">
                                                                <img src="https://domyinsurance.com/live/storage/insuranceCompanylogo/Conv.png" style="height: 20px; width:20px; object-fit:contain;">
                                                            </a>
                                                        </div>
                                                    </div>
                                                  <!-- <div class="col-xs-12" style="padding:0px;"> 
                                                    <div class="panel-heading">
                                                        <ul class="nav nav-tabs" id="myTab2"  style="padding:5px !important;background:#aadcff !important;">                                                        
                                                                                                                        
                                                                                                                   
                                                                
                                                        </ul>
                                                      
                                                  </div>
                                              </div> -->
                                          </div>
                                         
                                        </div>
                                 
                                       
                                        <div id="subtab8primary1">
                                                                   
                                                <div id="table2_wrapper"
                                                    class="dataTables_wrapper form-inline dt-bootstrap no-footer">
                                                  <div class="table-responsive">
                                                    <table class="table table-bordered dataTable no-footer" id="sampleTableCountry2"
                                                        role="grid" aria-describedby="table2_info">
                                                        <thead>
                                                            <tr role="row">
                                                                <th class="sorting_disabled" rowspan="1"
                                                                    colspan="1">Year </th>
                                                                <th width="12%" class="sorting_disabled"
                                                                    rowspan="1" colspan="1">Gross Amount </th>
                                                                <th width="11%" class="sorting_disabled"
                                                                    rowspan="1" colspan="1">License Fee </th>
                                                                <th width="11%" class="sorting_disabled"
                                                                    rowspan="1" colspan="1">Paid Date</th>
                                                                <th width="16%" class="sorting_disabled"
                                                                    rowspan="1" colspan="1">License # </th>
                                                                <th width="15%" class="sorting_disabled"
                                                                    rowspan="1" colspan="1">License Issue Date </th>
                                                                <th class="sorting_disabled" rowspan="1"
                                                                    colspan="1">License Copy </th>
                                                                <th class="sorting_disabled" rowspan="1"
                                                                    colspan="1">Status </th>
                                                                <th class="sorting_disabled" rowspan="1"
                                                                    colspan="1" class="noExport" style="min-width: 75px;">Action</th>
                                                            </tr>
                                                        </thead>

                                                        <tbody>


                                                            @foreach($buslicenselicense as $buslicenselic)

                                                            <tr role="row" class="odd">
                                                                <td align="center">
                                                                    {{$buslicenselic->license_year}} </td>
                                                                <td align="center">
                                                                     {{ number_format($buslicenselic->license_gross,2,'.',',')}} </td>
                                                                <td align="center">
                                                                    {{$buslicenselic->license_fee}}</td>
                                                                <td align="center">
                                                                    {{ date('m-d-Y',strtotime($buslicenselic->dateof_payment))}}</td>
                                                                <td align="center">
                                                                     {{$buslicenselic->license_no}} </td>
                                                                <td align="center">
                                                                   {{$buslicenselic->license_renew_date}}</td>
                                                               
                                                                <td class="text-center"><span>
                                                                    @if(isset($buslicenselic))
                                                                    <a href="https://domyinsurance.com/live/public/adminupload/{{$buslicenselic->license_copy}}" target="_blank" class="btn btn-primary btn-sm"><i
                                                                                class="fa fa-eye"
                                                                                aria-hidden="true"></i></a>
                                                                                @endif
                                                                            </span></td>
                                                                <td align="center">
                                                                     {{$buslicenselic->license_status}} </td>


                                                                <td class="action" style="text-align:center;">
                                                                    
                                                                        @if(isset($buslicenselic->id))
                                                                            <a class="btn-action btn-view-edit  passingIDS" data-id="{{$buslicenselic->id}}"><i class="fa fa-edit"></i></a>
                                                                            <a onclick="return confirm('Are you sure to remove this record?')" href="{{route('adminworkstatus.destroylicense',$buslicenselic->id)}}" class="btn-delete"><i class="fa fa-trash"></i></a>
                                                                        @endif
                                                                </td>


                                                            </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                    </div>
                                                    <div class="clear"></div>
                                                </div>


                                          

                                        </div>
                                        <div id="subtab9primary1" style="display: none;">
                                                                                    
                                                <div id="table2_wrapper" class="dataTables_wrapper form-inline dt-bootstrap no-footer">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered dataTable no-footer" id="sampleTableCountry1"
                                                            role="grid" aria-describedby="table2_info">
                                                            <thead>
                                                                <tr role="row">
                                                                    <th class="sorting_disabled" rowspan="1"
                                                                        colspan="1">Year </th>
                                                                    <th width="12%" class="sorting_disabled"
                                                                        rowspan="1" colspan="1">Gross Amount </th>
                                                                    <th width="11%" class="sorting_disabled"
                                                                        rowspan="1" colspan="1">License Fee </th>
                                                                    <th width="11%" class="sorting_disabled"
                                                                        rowspan="1" colspan="1">Paid Date</th>
                                                                    <th width="16%" class="sorting_disabled"
                                                                        rowspan="1" colspan="1">License # </th>
                                                                    <th width="15%" class="sorting_disabled"
                                                                        rowspan="1" colspan="1">License Issue Date </th>
                                                                    <th class="sorting_disabled" rowspan="1"
                                                                        colspan="1">License Copy </th>
                                                                    <th class="sorting_disabled" rowspan="1"
                                                                        colspan="1">Status </th>
                                                                    <th class="sorting_disabled" rowspan="1"
                                                                        colspan="1" class="noExport" style="min-width: 75px;">Action</th>
                                                                </tr>
                                                            </thead>

                                                            <tbody>


                                                                @foreach($professionallicense as $buslicenselic1)
                                                            
                                                                <tr role="row" class="odd">
                                                                    <td align="center">{{$buslicenselic1->license_year}}</td>
                                                                    <td align="center">{{ number_format($buslicenselic1->license_gross, 2, '.', ',') }}</td>
                                                                    <td align="center">
                                                                        {{$buslicenselic1->license_fee}}</td>
                                                                    <td align="center">
                                                                        {{ date('m-d-Y', strtotime($buslicenselic1->dateof_payment))}}</td>
                                                                    <td align="center">
                                                                        {{$buslicenselic1->license_no}} </td>
                                                                    <td align="center">
                                                                        {{ date('m-d-Y', strtotime($buslicenselic1->license_renew_date)) }}
                                                                    </td>
                                                                
                                                                    <td class="text-center"><span>
                                                                        @if(isset($buslicenselic1))
                                                                        <a href="https://domyinsurance.com/live/public/adminupload/{{$buslicenselic1->license_copy}}" target="_blank" class="btn btn-primary btn-sm"><i
                                                                                    class="fa fa-eye"
                                                                                    aria-hidden="true"></i></a></span>
                                                                                    @endif
                                                                                </td>
                                                                    <td align="center">
                                                                        {{$buslicenselic1->license_status}} </td>


                                                                    <td class="action" style="text-align:center;">
                                                                        @if(isset($buslicenselic1->id))
                                                                        <a class="btn-action btn-view-edit  passingIDS" data-id="{{$buslicenselic1->id}}"><i class="fa fa-edit"></i></a>
                                                                            <a onclick="return confirm('Are you sure to remove this record?')" href="{{route('adminworkstatus.destroylicense',$buslicenselic1->id)}}" class="btn-delete"><i class="fa fa-trash"></i></a>@endif
                                                                    </td>


                                                                </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>                                                   
                                                    <div class="clear"></div>
                                                </div>


                                          

                                        </div>

                                       

                                </div>

                                <!-- End Note Tab -->



                                <div class="tab-pane fade <?php if(isset($_REQUEST['action2']) && $_REQUEST['action2'] == 'Taaxation') { ?>in active<?php } ?> newcheckbox" id="tab_1_1_3">
                                    <div class="tabbable-custom taxation-box" style="background: #e0f1fd !important;border: 1px solid #3598dc !important;margin: auto;margin-bottom: 2px;">
                                        <!-- Start Tab -->
                                         <div class="corporation-subtab">
                                            <ul class="nav nav-tabs nav-tabs1 nav-justified ">
                                                <li class="active"><a href="#subtab5primary" data-toggle="tab" class="tab_click" aria-expanded="false"> Income Tax </a> </li>
                                                <li class=""> <a href="#subtab6primary" data-toggle="tab" class="tab_click" aria-expanded="false"> Payroll Tax </a> </li>
                                                <li class=""> <a href="#subtab7primary" data-toggle="tab" class="tab_click" aria-expanded="false"> Personal Property Tax </a> </li>
                                        
                                            </ul>
                                        </div>
                                        <!-- End Tab -->

                                        <div class="tab-content">
                                            <!-- Start Company Info Tab -->
                                            <div class="tab-pane active" id="subtab5primary">
                                                <div class="form-group card" style="background: #e0f1fd !important;border: 1px solid #3598dc !important;margin: auto;margin-bottom: 2px;">
                                                    <div class="corporation-subtab">
                                                        <ul class="nav nav-tabs nav-justified"  style="padding:5px !important;margin-bottom:0px;">
                                                            <li class="active"><a href="#subtab5primaryi1"class="" data-toggle="tab" aria-expanded="false">Federal</a></li>
                                                            <li><a href="#subtab5primaryi2" class="" data-toggle="tab" aria-expanded="false">State</a></li>
                                                        </ul>
                                                    </div>                                                    
                                                </div>
                                                <div class="tab-content">
                                                    <div class="tab-pane fade in active newcheckbox"
                                                        id="subtab5primaryi1">
                                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding:0px;">
                                                            <div class="row">
                                                                <div class="col-xs-12">
                                                                    <div class="col-lg-8 col-xs-12">
                                                                        <div class="Branch"
                                                                            style="    margin-left: 8% !important;">

                                                                            <h1>Federal Income Tax Record</h1>

                                                                        </div>
                                                                    </div>
                                                                    <div class="col-lg-3 col-lg-offset-0 col-md-5 col-md-offset-6">
                                                                        <a class="btn_new btn-renew btnaddrecord"
                                                                            data-toggle="modal"
                                                                            data-target="#myModal_Addfederalincomerecord">Add Federal
                                                                            Income Tax Record</a>
                                                                    </div>
                                                                    <div class="col-md-1">
                                                                        <a href="https://domyinsurance.com/live/Ganesh-Admin/profile#5" title="Admin Profile - Taxation"><img src="https://domyinsurance.com/live/storage/insuranceCompanylogo/Conv.png" style="height: 20px; width:20px; object-fit:contain;"></a>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                            <div class="clear"></div>
                                                            <?php
                                                              foreach($Incometaxfederal as $Income)
                                                              {
                                                               ?>  
                                                            <div class="panel-group" id="accordion" role="tablist">
                                                                <div class="panel panel-default">
                                                                    <div class="panel-heading" role="tab"
                                                                        id="headingtwo">
                                                                        <h4 class="panel-title" style="margin-bottom:0px;">
                                                                            <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#collapse<?php echo $Income->id;?>">
                                                                                <span class="ac_name_first" style=" width: 97% !important;">@if($Income->filling_year!=''){{$Income->filling_year}} @endif</span>
                                                                                <i class="more-less glyphicon glyphicon-plus" style="padding: 5px !Important;"></i>
                                                                                <i class="more-less glyphicon glyphicon-minus" style="padding: 5px !Important;"></i>
                                                                            </a>
                                                                        </h4>
                                                                    </div>
                                                                    <div style="clear:both;"></div>
                                                                    <div id="collapse<?php echo $Income->id;?>" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo">
                                                                        <div class="panel-body accordion-body" style="padding-top:15px;">
                                                                            <div class="table-responsive">
                                                                                <table class="table table-bordered tablestriped" id="federal1">
                                                                                    <thead>
                                                                                        <tr>
                                                                                            <th>Year</th>
                                                                                            <th>Tax Return</th>
                                                                                            <th>Form No.</th>
                                                                                            <th>Filing Date</th>
                                                                                            <th>Filing Method</th>
                                                                                            <th>Status</th>
                                                                                            <th style="min-width: 75px;">Action</th>
                                                                                        </tr>
                                                                                    </thead>
                                                                                    <tbody>
                                                                                        <?php 
                                                                                       $getfederal=DB::table('admin_federal_income_tax')->where('admin_id',Auth::user()->id)->where('filling_year',$Income->filling_year)->get();
                                                                                        ?>
                                                                                        @foreach($getfederal as $getfede)
                                                                                        <tr>
                                                                                            <td class="text-center">{{$getfede->filling_year}}
                                                                                            </td>
                                                                                            <td class="text-center">
                                                                                                {{$getfede->filling_type}}</td>
                                                                                            <td class="text-center">
                                                                                              {{$getfede->taxationform_no}}</td>
                                                                                            <td class="text-center">
                                                                                               {{ date('m-d-Y',strtotime($getfede->fillingdate))}}</td>
                                                                                            <td class="text-center">{{$getfede->federal_filling_method}}
                                                                                            </td>
                                                                                            <td class="text-center">{{$getfede->filing_status}}</td>
                                                                                            <td class="text-center">
                                                                                                <span>
                                                                                                    <a class="btn-action btn-view-edit passingTaxation" data-id="{{$getfede->id}}"><i class="fa fa-edit"></i></a>
                                                                                                    <a onclick="return confirm('Are you sure to remove this record?')" href="{{route('adminworkstatus.destroyfedtax',$getfede->id)}}" class="btn-delete"><i class="fa fa-trash"></i></a>
                                                                                                </span>

                                                                                                            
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
                                                        <?php } ?>
                                                        </div>
                                                    </div>

                                                    <div class="tab-pane fade newcheckbox" id="subtab5primaryi2">

                                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="col-md-8">

                                                                        <div class="Branch"
                                                                            style="    margin-left: 8% !important;">

                                                                            <h1>State Income Tax Record</h1>

                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4"><a
                                                                            class="btn_new btn-renew btnaddrecord"
                                                                            data-toggle="modal"
                                                                            data-target="#myModal_Addfederalincomerecord">Add State
                                                                            Income Tax Record</a></div>



                                                                </div>
                                                            </div>
                                                            <div class="clear"></div>

                                                            <!-- Start foreach -->

                                                               <?php
                                                                foreach($Incometaxstates as $Income)
                                                                {
                                                                 ?>  
                                                                 <div class="panel-group" id="accordion" role="tablist"  >
                                                                  <div class="panel panel-default">
                                                                    <div class="panel-heading" role="tab" id="headingtwo">
                                                                      <h4 class="panel-title" style="margin-bottom:0px;">
                                                                        <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#collapse_tax_state<?php echo $Income->id;?>">
                                                                          <span class="ac_name_first">@if(isset($Income->stateyear) && $Income->stateyear!=''){{$Income->stateyear}} @endif</span>
                                                                          <i class="more-less glyphicon glyphicon-plus"></i>
                                                                          <i class="more-less glyphicon glyphicon-minus"></i>
                                                                        </a>
                                                                      </h4>
                                                                    </div>
                                                                    <div style="clear:both;"></div>
                                                                    <div id="collapse_tax_state<?php echo $Income->id;?>" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo">
                                                                      <div class="panel-body accordion-body" style="padding-top:15px;">
                                                                       
                                                                        <div class="table-responsive">
                                                                        <table class="table table-bordered tablestriped" >
                                                                            <thead>
                                                                            <tr>
                                                                                <th width="5%">Year</th>
                                                                                <th width="8%">State</th>
                                                                                <th width="8%">Tax Return</th>
                                                                                <th width="9%">Form No.</th>
                                                                                <th width="9%">Filing Date</th>
                                                                                <th width="10%">Filing Method</th>
                                                                                <th width="15%">Federal Status</th>
                                                                                <th width="7%">PDF</th>
                                                                                <th width="7%">Done By</th>
                                                                                <th width="10%">Done Date</th>
                                                                                <!-- <th width="7%">Action</th> -->
                                                                            </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                            <?php
                                                                            //echo "<pre>";print_r($Incometax2);
                                                                            $itstax=0;
                                                                            foreach($Incometax2 as $Income2)
                                                                            {
                                                                                if(isset($Income2->stateyear) && isset($Income->stateyear) && $Income2->stateyear==$Income->stateyear)
                                                                                {
                                                                                $itstax++;
                                                                                ?>
                                                                                <tr>
                                                                                <td class="text-center">{{$Income2->stateyear}} </td>
                                                                                <td class="text-center">{{$Income2->statetax}} </td>
                                                                                <td class="text-center">{{$Income2->state_stax}} </td>
                                                                                <td class="text-center">{{$Income2->stateformno}} </td>
                                                                                <td class="text-center">{{date('m/d/Y',strtotime($Income2->statedate))}} </td>
                                                                                <td class="text-center">{{$Income2->statemethod}} </td>
                                                                                <td class="text-center">
                                                                                    <?php if($Income2->statestatus =='Accepted') { ?><a class="btn btn-success">{{$Income2->statestatus}} </a>
                                                                                <?php }
                                                                                else if($Income2->statestatus =='EF Processing'){ ?> <a class="btn btn-warning">{{$Income2->statestatus}} </a> <?php } 
                                                                                    else if($Income2->statestatus =='Rejected'){ ?><a class="btn btn-warning">{{$Income2->statestatus}} </a><?php }
                                                                                    else if($Income2->statestatus =='Pending'){ ?><a class="btn btn-danger">{{$Income2->statestatus}} </a><?php } ?>
                                                                                    </td>
                                                                                <td class="text-center"><?php if($Income2->statefile !='') {?>
                                                                                <a href="{{url('public/adminupload')}}/{{$Income2->statefile}}" target="_blank" class="">
                                                                                    <i class="fa fa-eye" aria-hidden="true"></i></a><?php } else { echo '--';} ?></td>
                                                                                    <td class="text-center">{{$Income2->done_by}}</td>
                                                                                    <td class="text-center">{{date('m-d-Y h:i:s a',strtotime($Income2->done_date))}}</td>
                                                                                    <!-- <td class="text-center" <?php if($itstax!=1){ ?>style="pointer-events: none;"<?php } ?>>
                                                                                    <a href="{{route('workstatustaxation.edit',$Income2->id)}}" class="btn-action btn-view-edit"><i class="fa fa-edit"></i></a>
                                                                                    <a onclick="return confirm('Are you sure to remove this record?')" href="{{route('workrecord.destroyfederal',$Income2->id)}}" class="btn-action btn-delete"><i class="fa fa-trash"></i></a>
                                                                                    </td> -->
                                                                                </tr>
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
                                                                <?php 
                                                              }
  ?>
                                                           
                                                            <!-- End Foreach -->
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane" id="subtab6primary">

                                                <div class="payrollhide" style="display:none;">
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="Branch">
                                                                    <div class="col-md-3" style="text-align:left;">
                                                                        <h1>Federal / State</h1>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <h1>Payroll Tax Record</h1>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <a class="btn_new btn-renew btnaddrecord" data-toggle="modal"
                                                            data-target="#myModalAddrecord">Add Payroll Tax Record</a>
                                                        <div class="clear"></div>
                                                        <div class="panel-group" id="accordion" role="tablist">
                                                            <div class="panel panel-default">
                                                                <div class="panel-heading" role="tab"
                                                                    id="headingtwo">
                                                                    <h4 class="panel-title" style="margin-bottom:0px;">
                                                                        <a role="button" data-toggle="collapse"
                                                                            data-parent="#accordion" class="collapsed"
                                                                            href="#collapsetwopt">
                                                                            <span class="ac_name_first"
                                                                                style=" width: 97% !important;"></span>
                                                                            <i class="more-less glyphicon glyphicon-plus"
                                                                                style="padding: 5px !Important;"></i>
                                                                            <i class="more-less glyphicon glyphicon-minus"
                                                                                style="padding: 5px !Important;"></i>
                                                                        </a>
                                                                    </h4>
                                                                </div>
                                                                <div style="clear:both;"></div>
                                                                <div id="collapsetwopt" class="panel-collapse collapse"
                                                                    role="tabpanel" aria-labelledby="headingtwo">
                                                                    <div class="panel-body accordion-body"
                                                                        style="padding-top:15px;">
                                                                        <div class="table-responsive">

                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>


                                                    </div>
                                                </div>
                                                <div class="payrollshow">
                                                    <h3 style="text-align:center">Payroll Not Require</h3>
                                                </div>
                                            </div>

                                            <div class="tab-pane" id="subtab7primary">
                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="col-md-7">
                                                                <div class="Branch">

                                                                    <div class="col-md-12">
                                                                        <h1>Personal Property Tax Record</h1>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-1"></div>
                                                            <div class="col-md-4"><a
                                                                    class="btn_new btn-renew btnaddrecord"
                                                                    data-toggle="modal"
                                                                    data-target="#myModalAddpersonal">Add Personal Property
                                                                    Tax Record</a></div>
                                                        </div>
                                                    </div>

                                                    <div class="clear"></div>
                                                    <div class="panel-group" id="accordion" role="tablist" >
                                                        <div class="panel panel-default">
                                                            <div class="panel-heading" role="tab" id="headingtwo">
                                                                <h4 class="panel-title" style="margin-bottom:0px;">
                                                                    <a role="button" data-toggle="collapse"
                                                                        data-parent="#accordion" class="collapsed"
                                                                        href="#collapsetwoppt">
                                                                        <span class="ac_name_first"
                                                                            style=" width: 97% !important;"></span>
                                                                        <i class="more-less glyphicon glyphicon-plus"
                                                                            style="padding: 5px !Important;"></i>
                                                                        <i class="more-less glyphicon glyphicon-minus"
                                                                            style="padding: 5px !Important;"></i>
                                                                    </a>
                                                                </h4>
                                                            </div>
                                                            <div style="clear:both;"></div>
                                                            <div id="collapsetwoppt" class="panel-collapse collapse"
                                                                role="tabpanel" aria-labelledby="headingtwo">
                                                                <div class="panel-body accordion-body"
                                                                    style="padding-top:15px;">
                                                                    <div class="table-responsive">

                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <div class="tab-pane fade <?php if(isset($_REQUEST['action2']) && $_REQUEST['action2'] == 'Banking') { ?>in active<?php } ?> newcheckbox" id="tab_1_1_4">
                                    <p>
                                    </p>
                                    <fieldset>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-tab-title" style="position: relative;" >

                                                    <h4>Banking Record </h4>
                                                    <a href="https://domyinsurance.com/live/Ganesh-Admin/profile#7" title="Admin Profile - Banking" class="jump-btn" style="display: inline-block;">
                                                        <img src="https://domyinsurance.com/live/storage/insuranceCompanylogo/Conv.png" style="height: 25px;">
                                                    </a>
                                                </div>
                                            </div>
                                  
                                        </div>

                         
                                        <!--<div style="display:inline-flex;" class="status_banking">
                                            <select class="form-control" style="width:120px;">
                                                <option>Select Year</option>
                                                <option>2020</option>
                                            </select>
                                            <select class="form-control" style="margin-left:10px;width:120px;">
                                                <option>Select By</option>
                                                <option>Bank</option>
                                                <option>Credit Card</option>
                                            </select>
                                            <select class="form-control" style="margin-left:10px;width:220px;">
                                                <option>Select Bank</option>
                                                <option>Bank name 1</option>
                                                <option>Bank name 2</option>
                                            </select>
                                            <select class="form-control" style="margin-left:10px;width:220px;">
                                                <option>Select Acc No.</option>
                                                <option>All</option>
                                            </select>
                                        </div>-->
                                        
                                        <div id="table3_wrapper" class="dataTables_wrapper form-inline dt-bootstrap no-footer">
                                            <div class="top"></div>
                                            <div class="add-btn">
                                                <a class="btn btn-primary addnote1" data-toggle="modal" data-target="#add_corporation_renewalbank">Add Banking Record </a>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-bordered dataTable no-footer" id="sampleTableCountrybank" role="grid" aria-describedby="table3_info">
                                                    <thead>
                                                        <tr role="row">
                                                            <th class="sorting_disabled" rowspan="1" colspan="1">ID
                                                            </th>
                                                            <th class="sorting_disabled" rowspan="1" colspan="1">
                                                                Bank Name </th>
                                                            <th class="sorting_disabled" rowspan="1" colspan="1">
                                                                Digits </th>
                                                            <th class="sorting_disabled" rowspan="1" colspan="1">
                                                                Start Date </th>
                                                            <th class="sorting_disabled" rowspan="1" colspan="1">
                                                                End Date</th>
                                                            <th class="sorting_disabled" rowspan="1" colspan="1">
                                                                Beginning Balance </th>
                                                            <th class="sorting_disabled" rowspan="1" colspan="1">
                                                                End Balance </th>
                                                            <th class="sorting_disabled" rowspan="1" colspan="1">
                                                                Account By</th>
                                                            <th class="sorting_disabled" rowspan="1" colspan="1"
                                                                class="noExport" style="min-width: 75px;">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php 
                                                        $getbankdetails=DB::table('new_banking')->where('admin_id',Auth::user()->id)->get();
                                                        ?>
                                                        @foreach($getbankdetails as $getbankdetail)
                                                        <tr role="row" class="odd">
                                                            <td align="center">{{ $loop->index + 1 }}
                                                                 </td>
                                                            <td align="center">
                                                               {{$getbankdetail->banknick_name}} </td>
                                                            <td align="center">
                                                                {{$getbankdetail->bankfourdigit}}
                                                            </td>
                                                            
                                                            <td align="center">
                                                               {{ date('m-d-Y',strtotime($getbankdetail->bankstartdate))}}
                                                            </td>
                                                            <td align="center">
                                                               {{ date('m-d-Y',strtotime($getbankdetail->bankenddate))}} </td>
                                                            <td align="center">
                                                               {{$getbankdetail->bank_beginnigbalance}}</td>

                                                            <td align="center">
                                                                {{$getbankdetail->bank_endingbalance}} </td>
                                                            <td align="center">
                                                               {{$getbankdetail->bank_accountdoneby}}</td>

                                                            <td class="action" style="text-align:center;">
                                                                <span>
                                                                   <a class="btn-action btn-view-edit newbankingID" data-id="{{$getbankdetail->id}}" ><i class="fa fa-edit"></i></a>
                                                                    <a onclick="return confirm('Are you sure to remove this record?')" href="{{route('adminworkstatus.newbankingdelete',$getbankdetail->id)}}" class="btn-action btn-delete" ><i class="fa fa-trash"></i></a></span>
                                                            </td>

                                                        </tr>
                                                        @endforeach
                                                        
                                                    </tbody>
                                                </table>
                                            </div>
                                                
                                                <div class="clear"></div>
                                            </div>
                                        <div class="text-right">

                                        </div>
                                    </fieldset>
                                    <p></p>
                                </div>
                                <div class="tab-pane fade <?php if(isset($_REQUEST['action2']) && $_REQUEST['action2'] == 'Note') { ?>in active<?php } ?> newcheckbox" id="tab_1_1_5">
                                    <p>
                                    </p>
                                    <fieldset>
                                        <div class="col-md-12 col-sm-12 col-xs-12">
                                            <div class="input_fields_wrap_notes">
                                                <div class="notefield1">
                                                    <div class="form-group col-md-12">
                                                        <div class="col-md-3 col-xs-3 text-right">
                                                            <label class="control-label">Note :</label>
                                                        </div>
                                                        <div class="col-md-6 col-xs-6">
                                                            <input name="adminnotes" type="text" placeholder="Create Note" value="" id="adminnotes" class="textonly form-control" >
                                                        </div>
                                                        <div class="col-xs-1 purchase_estimate_date-asteriskadminnotes error" style="color:red;padding: 0px;width:auto;"> <i class="fa fa-asterisk "></i> </div>
                                                        <div class="col-md-2 col-xs-2">
                                                            <a class="btn btn-primary addnote1" id="addnote1">Add </a>
                                                            <!--<a class="btn btn-danger removenote1" href="" onclick="return confirm('Are you sure you want to delete?');">Remove </a>-->
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="input_fields_wrap_notes"></div>
                                        </div>
                                    </fieldset>
                                    <div class="col-md-12 col-sm-12 col-xs-12">
                                                        <?php
                                                        $l = 1;
                                                        $notecon = count($Notes);
                                                        ?>
                                                       
                                                        <span class="recordNoteUpdate" style="display: none; padding: 15px; margin-bottom: 20px; border: 1px solid transparent; font-size: 18px; color: #00a65a !important; border-radius: 3px; font-weight: 600;"></span>

                                                    </div>
                                    <div id="addNoteTable" style="margin-top: 10px;">
                                        <div class="table-responsive">
                                            <table class="table table-bordered dataTable no-footer" id="sampleTableCountrynote">
                                                <thead>
                                                    <tr role="row">
                                                        <th class="sorting_disabled" rowspan="1" colspan="1">No</th>
                                                        <th class="sorting_disabled" rowspan="1" colspan="1">Note</th>
                                                        <th class="sorting_disabled" rowspan="1" colspan="1">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @if(count($Notes))
                                                    <?php
                                                    $i = 1;
                                                    ?>
                                                    @foreach($Notes as $note)
                                                    <tr>
                                                        <td style="width:5%;text-align:center">{{$i}}</td>
                                                        <td>{{$note->note}}</td>
                                                        <td style="width:5%;text-align:center"><a class="btn-action btn-delete" onclick="return confirm('Are you sure you want to delete?')"
                                                        href="{{route('deleteWorkstatusNote',['id'=>$note->id])}}"><i class="fa fa-trash"></i></a></td>
                                                    </tr>
                                                    <?php
                                                    $i++;
                                                    ?>
                                                    @endforeach
                                                    @else
                                                    <tr><td colspan=3>No data!</td></tr>
                                                    @endif
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>



                            </div>
                        </div>



                </div>
            </div>
        </div>
    </div>

        <div class="modal" id="myModalbusinesspopup">
                <div class="modal-dialog " style="max-width: 600px;">
                <div class="modal-content">
                    <div class="modal-header" style="background:#ffff99 !important;text-align:center;">
                        <h4 class="modal-title"><span class="pull-left">{{ Auth::user()->company_name}}</span><span>License Add Record</span> </h4>
                        <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body"style="width: 100%;">
                        <form method="post"  action="{{route('adminworkstatuslicen.store')}}" class="form-horizontal" enctype="multipart/form-data">
                            {{csrf_field()}}
                            <input type="hidden" name="admin_id" value="{{Auth::user()->id}}">
                            <div class="form-group row">
                                <label class="col-md-4 control-label text-right">Type :  <span class="star-required"></span></label>
                                <div class="col-md-7">
                                    <select class="form-control license1" name="license_type" required>
                                        <option value="" >Select</option>
                                            <option value="Business License">Business License</option>
                                            <option value="Professional License">Professional License</option>
                                    </select>
                                </div>
                                <div class="col-xs-1 purchase_estimate_date-asterisklicense1 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-4 control-label text-right">Year :  <span class="star-required"></span></label>
                                <div class="col-md-7">
                                    <select class="form-control license2" name="license_year" required>
                                        <option value="" >Select</option>
                                        <?php
                                        $starting_year = 2020;
                                        $current_year = date('Y')*1;
                                        $years_array = array();
                                        foreach($buslicense as $busl)
                                        {
                                            array_push($years_array,$busl->license_year);
                                        }
                                        for($i = $starting_year;$i <= $current_year; $i++)
                                        {
                                            ?>
                                            <option @if(in_array($i,$years_array)) disabled="disabled" @endif value="{{ $i }}">{{ $i }}</option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-xs-1 purchase_estimate_date-asterisklicense2 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-4 control-label text-right">Gross Revenue : <span class="star-required"></span></label>
                                <div class="col-md-7">
                                    <input type="text" data-type='currency' class="form-control license_gross license3"  name="license_gross" id="license_gross" required/>
                                </div>
                                <div class="col-xs-1 purchase_estimate_date-asterisklicense3 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-4 control-label text-right">Licence No # :  <span class="star-required"></span></label>
                                <div class="col-md-7">
                                    <input type="text" class="form-control license_no license4" name="license_no" id="license_no" required/>
                                </div>
                                <div class="col-xs-1 purchase_estimate_date-asterisklicense4 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-4 control-label text-right">License Fee :  <span class="star-required"></span></label>
                                <div class="col-md-7">
                                    <input type="text" class="form-control license_fee license5" data-type='currency' name="license_fee" id="license_fee" required/>
                                </div>
                                <div class="col-xs-1 purchase_estimate_date-asterisklicense5 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-4 control-label text-right">License Status :  <span class="star-required"></span></label>
                                <div class="col-md-7">
                                    <select class="form-control" name="license_status" required>
                                        <option value="Active">Active</option>
                                        <option>Inactive</option>
                                        <option>Hold</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-4 control-label text-right">License Copy: <span class="star-required"></span></label>
                                <div class="col-md-3">
                                    <label class="file-upload btn btn-primary licensecopy2">
                                        <input type="file" onchange="pressed2()" accept=".pdf" class="form-control" id="licensecopy2" name="license_copy" style="display:none;"/>
                                        Browse for file...
                                    </label>
                                    <span id="fileLabel3"></span>
                                </div>
                                <script type="text/javascript">
                                    window.pressed2 = function() {
                                        var a2 = document.getElementById('licensecopy2');
                                        if (a2.value == "") {
                                            fileLabel3.innerHTML = "Choose file";
                                        } else {
                                            var theSplit = a2.value.split('\\');
                                            fileLabel3.innerHTML = theSplit[theSplit.length - 1];
                                        }
                                    };
                                </script>
                                <style>
                                    @media (min-width: 992px) {
                                        .col-md-3 {
                                            width: 25%;
                                            
                                        }
                                    }
                                    </style>
                                <div class="col-md-3">
                                    <div class="lic22 checkLeft">
                                        <input type="checkbox" id="lic" name="lic">
                                        <label for="lic">Record On File</label>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-4 control-label text-right">Certificate No : </label>
                                <div class="col-md-7">
                                    <input type="text" class="form-control" name="certificate_no"/>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-4 control-label text-right">Website : </label>
                                <div class="col-md-7"><input type="text" class="form-control license6" name="website" required/>http:// or https:// required
                                </div>
                                <div class="col-xs-1 purchase_estimate_date-asterisklicense6 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-4 control-label text-right">Note</label>
                                <div class="col-md-7">
                                    <input type="text" class="form-control" name="license_note"/>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-4 control-label text-right">License Issue Date :  <span class="star-required"></span></label>
                                <div class="col-md-7">
                                    <input type="text" class="form-control datepicker license7 opendate" name="license_renew_date" id="license_renew_date" required/>
                                </div>
                                <div class="col-xs-1 purchase_estimate_date-asterisklicense7 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-4 control-label text-right">License Expire Date :  <span class="star-required"></span></label>
                                <div class="col-md-7">
                                    <input type="text" class="form-control datepicker license8 opendate" name="license_epr_date" id="license_epr_date" required/>
                                </div>
                                <div class="col-xs-1 purchase_estimate_date-asterisklicense8 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                            </div>
                            <div class="form-group row">
                                <div class="btn-box" style="margin-top: 15px;">
                                    <ul>
                                        <li><input class="btn_new_save btn-primary1 primary1 btn_new_save" type="submit" value="Save" style="padding:0px !important; width: 78px !important; height: 26px !important; border-radius:7px !important"></li>
                                        <li><a data-dismiss="modal" class="btn btn-danger btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important;margin:0 !important;"> Cancel </a></li>

                                    </ul>
                                </div>
                                
                            </div>
                        </form>
                    </div>
                    <!-- <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    </div> -->
                </div>
            </div>
        </div>

    <!-- MODAL POP UP CODE START -->

    <!-- add corporation modal -->

    


    <div id="add_corporation_renewal" class="modal fade" role="dialog">
        <div class="modal-dialog" style="max-width:600px;">

            <!-- Modal content-->
            <div class="modal-content note" >
                <div class="modal-header">
                    <h4 class="modal-title">Corporation Renew Record</h4>
                    <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>
                </div>
                <form action="{{route('saveRenewalRecord')}}" id="corporation_renew_records" method="post" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <div class="modal-body" style="width:100%;">
                        <div class="form_inputs" >
                            <div class="form-tab">
                                <label class="col-md-4">Renew For :</label>
                                <div class="col-md-7">
                                    <select class="form-control name1" id="renew_for_year" name="renew_for_year" required>
                                        <option value="">Select</option>
                                        <option value="1">1 Year</option>
                                        <option value="2">2 Year</option>
                                        <option value="3">3 Year</option>
                                    </select>
                                </div> 
                                    <div class="col-lg-1 purchase_estimate_date-asteriskname1 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                            </div>
                            <div class="form-tab">
                                <label class="col-md-4">Renew Year :</label>
                                <div class="col-md-7">
                                    <input type="text" class="form-control" name="renew_year" id="renew_year"  value=""  readonly>
                                </div> 
                            </div>
                            
                             <div class="form-tab">
                                <label class="col-md-4">Renew Amount :</label>
                                <div class="col-md-7">
                                    <span class="input-symbol-percent">
                                        <input type="text" class="form-control" name="renew_amount" id="renew_amount"  value="0.00"  readonly>
                                    </span>
                                </div> 
                            </div> 
       
                            <div class="form-tab">
                                <label class="col-md-4">Paid Amount :</label>
                                <div class="col-md-7">
                                    <span class="input-symbol-percent">
                                        <input type="number" class="form-control name2" name="paid_amount" id="paid_amount"  value="" required>
                                    </span>
                                </div> 
                                <div class="col-xs-1 purchase_estimate_date-asteriskname2 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                            </div>

                            <div class="form-tab">
                                <label class="col-md-4">Paid Date :</label>
                                <div class="col-md-7">
                                    <input type="text" class="form-control datepicker" name="paid_date" id="paid_date"  value="" required>
                                </div> 
                                <div class="col-xs-1 purchase_estimate_date-asteriskname2 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                            </div>

                            <div class="form-tab">
                                <label class="col-md-4">Method of Payment :</label>
                                <div class="col-md-7">
                                    <input type="text" class="form-control name3" name="payment_method" id="payment_method"  value="" required>
                                </div> 
                                <div class="col-xs-1 purchase_estimate_date-asteriskname3 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                            </div>
                            <div class="form-tab">
                                <label class="col-md-4">Status :</label>
                                <div class="col-md-7">
                                    <select class="form-control name4" id="status" name="status" required>
                                        <option value="">Select</option>
                                        <option value="active-owes-curr-yr-ar">Active Owes Curr. Yr. AR</option>
                                        <option value="active-compliance">Active Compliance</option>
                                        <option value="active-noncompliance">Active Noncompliance</option>
                                        <option value="admin-dissolved">Admin. Dissolved</option>
                                        <option value="dis-cancel-termin">Dis-Cancel-Termin</option>
                                    </select>
                                </div> 
                                <div class="col-xs-1 purchase_estimate_date-asteriskname4 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                            </div>
                            <div class="form-tab">
                                <label class="col-md-4">Annually Receipt :</label>
                                <div class="col-md-5 annually_receipt1 ">
                                    <input type="file" class="form-control receipt" id="annually_receipt1" name="annually_receipt" placeholder=""/>
                                </div> 
                                <div class="form-group receipt22 col-md-3">
                                    <input type="checkbox" id="receipt" name="receipt">
                                    <label for="receipt">
                                        Record On File
                                    </label>
                                </div>
                        <script type="text/javascript">
                            window.pressed3 = function() {
                                var a3 = document.getElementById('annually_receipt1');
                                if (a3.value == "") {
                                    fileLabel4.innerHTML = "Choose file";
                                } else {
                                    var theSplit = a3.value.split('\\');
                                    fileLabel4.innerHTML = theSplit[theSplit.length - 1];
                                }
                            };
                        </script>
                            </div>
                            
                            <div class="form-tab">
                                <label class="col-md-4">Officer :</label>
                                <div class="col-md-5 officer1">
                                    <input type="file" class="form-control name6" id="officer1" name="officer" placeholder=""/>
                                </div> 
                                <div class="form-group officer22  col-md-3">
                            <input type="checkbox" id="officer2" name="officer2">
                            <label for="officer2">
                            Record On File
                            </label>
                        </div>
                        
                        <script type="text/javascript">
                            window.pressed4 = function() {
                                var a4 = document.getElementById('officer1');
                                if (a4.value == "") {
                                    fileLabel5.innerHTML = "Choose file";
                                } else {
                                    var theSplit = a4.value.split('\\');
                                    fileLabel5.innerHTML = theSplit[theSplit.length - 1];
                                }
                            };
                        </script>
                            </div>

                            <div class="form-tab-button">
                                <div class="btn-box">
                                    <ul>
                                        <li><input type="submit" class="btn_new_save" id="primaryAdd" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; margin:0 !important;"></li>
                                        <li><a data-dismiss="modal" class="btn btn-danger btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important; margin:0 !important;"> Cancel </a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        
                        <a style="width: 120px;float: right; clear: none;margin-right: 40px; margin-bottom:0;" href="https://ecorp.sos.ga.gov/Account" target="_blank" class="btn_new btn-renew">Renew Here</a>
                    </div>
                </form>
            </div>
        </div>      
    </div>

    <div id="add_corporation_renewaledit" class="modal fade" role="dialog">
<div class="modal-dialog" style="max-width: 600px;">

            <!-- Modal content-->
            <div class="modal-content note" >
                <div class="modal-header">
                    <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Edit Corporation Renew Record</h4>
                </div>
                <form action="{{route('adminworkstatus.update')}}" id="corporation_renew_records" method="post" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <div class="modal-body" style="width:100%;">
                        <div class="form_inputs">
                             <input type="hidden" name="admin_id" value="{{Auth::user()->id}}">
                             <input type="hidden" name="updateid" id="renewal_year_display_update" value="">
                             <input type="hidden" name="renewal_yearcorporation" id="renewal_yearcorporation_update" value="">
                            <div class="form-tab">
                                <label class="col-md-4">Renew For :</label>
                                <div class="col-md-8">
                                    <select class="form-control" id="renew_for_yearedit" name="renew_for_year" >
                                        <option value="">Select</option>
                                        <option value="1">1 Year</option>
                                        <option value="2">2 Year</option>
                                        <option value="3">3 Year</option>
                                    </select>
                                </div> 
                               
                            </div>
                            <div class="form-tab">
                                <label class="col-md-4">Renew Year :</label>
                                <div class="col-md-8">
                                    <input type="text" class="form-control" name="renew_year" id="renew_yearedit"  value=""  readonly>
                                </div> 
                            </div>
                            <div class="form-tab">
                                <label class="col-md-4">Renew Amount :</label>
                                <div class="col-md-8">
                                    <span class="input-symbol-percent">
                                        <input type="text" class="form-control" name="renew_amount" id="renew_amountedit"  value="0.00"  readonly>
                                    </span>
                                </div> 
                            </div>
                            <div class="form-tab">
                                <label class="col-md-4">Paid Amount :</label>
                                <div class="col-md-8">
                                    <span class="input-symbol-percent">
                                        <input type="number" class="form-control" name="paid_amount" id="paid_amountedit"  value="" >
                                    </span>
                                </div> 

                            </div>
                            <div class="form-tab">
                            <label class="col-md-4">Paid Date :</label>
                            <div class="col-md-8">
                                <input type="text" class="form-control datepicker" name="paid_date" id="paid_dateedit"  value="" required>
                            </div> 
                                
                            </div>
                            <div class="form-tab">
                                <label class="col-md-4">Method of Payment :</label>
                                <div class="col-md-8">
                                    <input type="text" class="form-control" name="payment_method" id="payment_methodedit"  value="" >
                                </div> 
                               
                            </div>
                            <div class="form-tab">
                                <label class="col-md-4">Status :</label>
                                <div class="col-md-8">
                                    <select class="form-control" id="statusedit" name="status" required>
                                        <option value="">Select</option>
                                        <option value="active-owes-curr-yr-ar">Active Owes Curr. Yr. AR</option>
                                        <option value="active-compliance">Active Compliance</option>
                                        <option value="active-noncompliance">Active Noncompliance</option>
                                        <option value="admin-dissolved">Admin. Dissolved</option>
                                        <option value="dis-cancel-termin">Dis-Cancel-Termin</option>
                                    </select>
                                </div> 
                               
                            </div>
                    
                    <div class="form-tab">
                        <label class="control-label col-md-4 text-right">Annual Receipt : </label>                    
                        
                        <div class="col-md-4 receipt_annual">
                            <label class="file-upload btn btn-primary">
                                <input type="file" class="" id="annually_receiptedit" name="annually_receipt" placeholder="" style="width: 100%;" />
                            </label>
                            <span id="fileLabel"></span>
                            <input type="hidden" name="annualreceipt" id="annualreceipt" />
                        </div>
                        <div class="col-md-4">
                            <a data-toggle="modal" num="Annual Receipt" class="btn btn-info btn3d Certificate-btn btn3d btn-info
                                    Certificate-btn openBtnadminformation Pro-btn" id="annualreceipt_1">Annual Receipt</a>
                        </div>
                        <div class="col-md-3">
                            <div class="editreceipt checkLeft" >
                                <div class="">
                                    <input type="checkbox" id="editreceipt" name="editreceipt">
                                    <label for="editreceipt">Record On File</label>
                                </div>
                                <span id="fileLabelreceipt"></span>
                            </div>
                        </div>
                        <script type="text/javascript">
                            window.pressed = function() {
                                var b = document.getElementById('receipt_annual');
                                if (b.value == "") {
                                    fileLabel.innerHTML = "Choose file";
                                } else {
                                    var theSplit = b.value.split('\\');
                                    fileLabel.innerHTML = theSplit[theSplit.length - 1];
                                }
                            };
                        </script>
                    </div>
                           
                    
                    <div class="form-tab">
                   
                        <label class="control-label col-md-4 text-right">Annual Officer : </label>                        
                        
                        <div class="col-md-4 officer_annual">
                            <label class="file-upload btn btn-primary">
                                <input type="file" class="" id="officeredit" name="officer" placeholder="" style="width: 100%;" />
                            </label>
                            <span id="fileLabel1"></span>
                            <input type="hidden" class="form-control" name="officers" id="officer">
                            <script>
                                function pressedd() {
                                    var fileInput = document.getElementById('officer_annual');
                                    var formationWorkOfficerInput = document.getElementById('officer');

                                    if (fileInput.files.length > 0) {
                                        // Set the value of the hidden input to the name of the uploaded file
                                        formationWorkOfficerInput.value = fileInput.files[0].name;
                                    } else {
                                        // Clear the value if no file is selected
                                        formationWorkOfficerInput.value = '';
                                    }
                                }
                            </script>
                            
                            <script type="text/javascript">
                                window.pressedd = function() {
                                    var ab = document.getElementById('officer_annual');
                                    if (ab.value == "") {
                                        fileLabel1.innerHTML = "Choose file";
                                    } else {
                                        var theSplit = ab.value.split('\\');
                                        fileLabel1.innerHTML = theSplit[theSplit.length - 1];
                                    }
                                };
                            </script>
                        </div>
                        <div class="col-md-4">

                            <a data-toggle="modal" num="Officer" class="btn btn-info btn3d Certificate-btn btn3d btn-info
                         Certificate-btn openBtnadminformation2 Pro-btn" id="officers">Annual Officer</a>
                            
                        </div>
                        <div class="col-md-3">
                            <div class="editofficers checkLeft">
                                <div class="">
                                    <input type="checkbox" id="editofficers" name="editofficers">
                                    <label for="editofficers">Record On File </label>
                                </div>
                                <span id="fileLabelofficer"></span>
                            </div>
                        </div>
                    </div>
                            <div class="form-tab-button">
                                <div class="col-xs-12">
                                    <div class="btn-box">
                                        <ul>
                                            <li><input type="submit" class="btn_new_save" id="primaryAdd" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; margin:0 !important;"></li>
                                            <li><a data-dismiss="modal" class="btn btn-danger btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important; margin:0 !important;"> Cancel </a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>      
    </div>


    <div class="modal fade" id="myModals" role="dialog" data-keyboard="false" data-backdrop="static">
        <div class="modal-dialog" style="max-width: 600px;">
            <div class="modal-content">
                <div class="modal-header">
                <a class="close close-btn" href="{{ url('/Ganesh-Admin/workstatus') }}">&times;</a>
                <h4 class="modal-title"><span class="pull-left">{{ Auth::user()->company_name}}</span>License Renew Record</h4>
                </div>
                <div class="modal-body" style="width: 100%;">
                    <form method="post" class="form-horizontal" enctype="multipart/form-data" action="{{route('adminworkstatus.updatingeprolicense')}}">
                        {{csrf_field()}}
                        <input type="hidden" class="form-control" name="idlic" id="idlic">
                        <input type="hidden" class="form-control" name="admin_id" id="admin_id12">
                        <input type="hidden" class="form-control" name="formaction" value="updatebuslicence">
                        <input type="hidden" class="form-control" name="licence_id" id="licence_id">
                        </br>
                        <div class="form-group row">
                            <label class="col-md-4 control-label text-right">Year : <span class="star-required"></span></label>
                            <div class="col-md-7">
                                <select class="form-control" name="license_year" id="license_year" required>
                                    <option value="">Select</option>
                                    <?php 
                                    $starting_year = 2020;
                                    $current_year = date('Y')*1;
                                    $years_array = array();
                                    foreach($buslicense as $busl)
                                    {
                                        array_push($years_array,$busl->license_year);
                                    }
                                    for($i = $starting_year;$i <= $current_year; $i++)
                                    {
                                        ?>
                                        <option @if(in_array($i,$years_array)) disabled="disabled" @endif value="{{ $i }}" id="year_{{ $i }}">{{ $i }}</option>
                                        <?php
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4 control-label text-right">Gross Revenue : <span class="star-required"></span></label>
                            <div class="col-md-7">
                                <input type="text" data-type='currency' class="form-control license_gross" name="license_gross"  id="license_gross1"  required/>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4 control-label text-right">Licence No # : <span class="star-required"></span></label>
                            <div class="col-md-7">
                                <input type="text" class="form-control license_no" name="license_no" id="license_number" required/>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4 control-label text-right">License Fee : <span class="star-required"></span></label>
                            <div class="col-md-7">
                                <input type="text" data-type='currency' class="form-control license_fee" name="license_fee" id="license_fee1" required/>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4 control-label text-right">License Status : <span class="star-required"></span></label>
                            <div class="col-md-7">
                                <select class="form-control" name="license_status" id="license_status" required>
                                    <option>Active</option>
                                    <option>Inactive</option>
                                    <option>Hold</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4 control-label text-right">License Copy</label>
                            <div class="col-md-4">
                                <a data-toggle="modal" num="Annual Receipt" class="btn btn-info btn3d Certificate-btn btn3d btn-info
                                Certificate-btn openBtnadminlic Pro-btn" id="license_copy2">Licence Copy</a>
                            </div>
                            <div class="col-md-4">
                                <div class="row">
                                    <div class="col-md-8" style="margin-top: 2px ;">
                                        <label class="file-upload btn btn-primary upload-box">
                                            <input type="file" onchange="pressed1()" accept=".pdf" class="form-control" type="file" id="licensecopy" name="license_copy"/>
                                             Browse for file ... </label>
                                        <span id="fileLabel2" style="display: block;"></span>
                                        <input type="hidden"  name="license_copy_2" id="license_copy"/>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <script type="text/javascript">
                            window.pressed1 = function() {
                                var a1 = document.getElementById('licensecopy');
                                if (a1.value == "") {
                                    fileLabel2.innerHTML = "Choose file";
                                } else {
                                    var theSplit = a1.value.split('\\');
                                    fileLabel2.innerHTML = theSplit[theSplit.length - 1];
                                }
                            };
                        </script>

                    
                        <div class="form-group row">
                            <label class="col-md-4 control-label text-right">Certificate No : </label>
                            <div class="col-md-7"><input type="text" class="form-control" name="certificate_no" id="certificate_no"/></div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4 control-label text-right">Website</label>
                            <div class="col-md-7"><input type="text" class="form-control" name="website_link" id="website_link" required/></div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4 control-label text-right">Note : </label>
                            <div class="col-md-7"><input type="text" class="form-control" name="license_note" id="license_note" /></div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4 control-label text-right">License Issue Date : <span class="star-required"></span></label>
                            <div class="col-md-7"><input type="text" class="form-control datepicker opendate" name="license_renew_date" id="license_renew_date1" required/></div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4 control-label text-right">License Expire Date : <span class="star-required"></span></label>
                            <div class="col-md-7"><input type="text" class="form-control datepicker opendate" name="license_epr_date" id="license_epr_date1" required/></div>
                        </div>
                        </br>
                        <div class="form-group row">
                            <div class="col-xs-12">
                                <div class="btn-box">
                                    <ul>
                                        <li><input class="btn_new_save btn-primary1 primary1" type="submit" id="primary1" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important"></li>
                                        <li><a class="btn_new_cancel" href="{{ url('/Ganesh-Admin/workstatus') }}" style="padding:0px !important; width:78px !important; height:26px !important;margin: 0 !important;">Cancel</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div  id="myModallic" class="modal fade" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document" style="max-width: 600px;">
            <div class="modal-content" >
                <div class="modal-header">
                    <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="myModalLabel" style="text-align:center;"><span class="pull-left">{{ Auth::user()->company_name}}</span>  <span class="pull-right"></span></h4>
                </div>
                <div class="modal-body" style="width:100%;">
                    <div id="viewmodellic"></div>
                </div>
                <div class="modal-footer">       
                </div>
            </div>
        </div>
    </div> 

    <div id="add_corporation_renewalbank" class="modal fade" role="dialog">
        <div class="modal-dialog" style="max-width:700px;width: 100%;">

            <!-- Modal content-->
            <div class="modal-content note" >
                <div class="modal-header">
                    <h4 class="modal-title"><span class="pull-left">{{ Auth::user()->company_name}}</span>Add Banking Record</h4>
                    <button type="button" class="close close-btn"  data-dismiss="modal">&times;</button>
                </div>
                <form method="post" class="form-horizontal" enctype="multipart/form-data" action="{{route('adminworkstatus.addnewbanking')}}">
                    {{csrf_field()}}
                    <div class="modal-body" style="width: 100%;">
                        <div class="form-group row">
                            <label class="col-md-4 control-label text-right padleftzero">Bank Name : <span class="star-required"></span></label>
                            <div class="col-md-7">
                                <input type="hidden" name="admin_id" value="{{Auth::user()->id}}">
                                <select class="form-control" name="bankname_banking" id="bankname_banking" required>
                                    <option value="">Select</option>
                                    @if(isset($bankdata))
                                    @foreach($bankdata as $bank)
                                    <option value="{{$bank->id}}" data-id="{{$bank->id}}">{{$bank->bank_name}}</option>
                                    @endforeach
                                    @endif
                                </select>
                                <input type="hidden" name="bank_id" id="bank_id">
                            </div>
                            <div class="col-xs-1 purchase_estimate_date-asteriskbankname_banking error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4 control-label text-right">Last Four Digit A/C # : <span class="star-required"></span></label>
                            <div class="col-md-7">
                                <input type="text" class="form-control" name="bankfourdigit" id="bankfourdigit" required readonly/>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4 control-label text-right">Bank Nick name : <span class="star-required"></span></label>
                            <div class="col-md-7">
                                <input type="text" class="form-control" name="banknick_name" id="banknick_name" required readonly/>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4 control-label text-right">Statement Start Date: <span class="star-required"></span></label>
                            <div class="col-md-7">
                                <input type="text" autocomplete="off" class="form-control opendate" name="bankstartdate" id="StartDate" required />
                            </div>
                            <div class="col-xs-1 purchase_estimate_date-asteriskStartDate error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i></div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4 control-label text-right">Statement Beginning Balance : <span class="star-required"></span></label>
                            <div class="col-md-7">
                                <input type="text" class="form-control txtinput_1" name="bank_beginnigbalance" id="bank_beginnigbalance" required/>
                            </div>
                            <div class="col-xs-1 purchase_estimate_date-asteriskbank_beginnigbalance error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4 control-label text-right">Statement End Date: <span class="star-required"></span></label>
                            <div class="col-md-7">
                                <input type="text" autocomplete="off" class="form-control opendate" name="bankenddate" id="EndDate" required />
                            </div>
                            <div class="col-xs-1 purchase_estimate_date-asteriskEndDate error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4 control-label text-right">Statement Ending Balance: <span class="star-required"></span></label>
                            <div class="col-md-7">
                                <input type="text" class="form-control txtinput_1" name="bank_endingbalance" id="bank_endingbalance" required/>
                            </div>
                            <div class="col-xs-1 purchase_estimate_date-asteriskbank_endingbalance error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4 control-label text-right">Note:</label>
                            <div class="col-md-7">
                                <textarea class="form-control" name="bank_notes"></textarea>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4 control-label text-right">Account Done By:</label>
                            <div class="col-md-7">
                                <input type="text" class="form-control" name="bank_accountdoneby"/>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4 control-label text-right">Accounts Done Date: <span class="star-required"></span></label>
                            <div class="col-md-7">
                                <input type="text" class="form-control opendate" name="bank_accountdonedate" required readonly/>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="col-xs-12">
                            <div class="btn-box">
                                <ul>
                                    <li><input class="btn_new_save btn btn_new_save" type="submit" value="Save" style="width:78px !important; padding:0px !important; height:26px !important; margin: 0 !important;"></li>
                                    <li><a class="btn_new_cancel" data-dismiss="modal" style="width:78px !important; padding:0px !important; height:26px !important; margin: 0 !important;">Cancel</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                </form>

            </div>
        </div>      
    </div>

    <div class="modal" id="newbankingModal">
        <div class="modal-dialog" style="max-width:700px;width: 100%;">
            <div class="modal-content">
                <div class="modal-header" style="background:#ffff99 !important;text-align:center;">
                    <h4 class="modal-title"><span class="pull-left">{{ Auth::user()->company_name}}</span> Renew Record</h4>
                    <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>
                </div>
                <form method="post" class="form-horizontal" enctype="multipart/form-data" action="{{route('adminworkstatus.updatenewbanking')}}">
                        {{csrf_field()}}
                        <div class="modal-body" style="width: 100%;">
                            <div class="form-group row">
                                <label class="col-md-4 control-label text-right padleftzero">Bank Name : <span class="star-required"></span></label>
                                <div class="col-md-7">
                                    <input type="hidden" name="adminnewnk_id" value="{{Auth::user()->id}}">
                                    <input type="hidden" name="newbank_id" id="newbank_id">
                                    <select class="form-control" name="bankname_banking" id="bankname_banking_2" required readonly>
                                        <option value="">Select</option>
                                        @if($bankdata)
                                        @foreach($bankdata as $bank)
                                        <option value="{{$bank->id}}" data-id="{{$bank->id}}">{{$bank->bank_name}}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-4 control-label text-right">Last Four Digit A/C # : <span class="star-required"></span></label>
                                <div class="col-md-7">
                                    <input type="text" class="form-control" name="bankfourdigit" id="bankfourdigit_2" required readonly/>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-4 control-label text-right">Bank Nick name : <span class="star-required"></span></label>
                                <div class="col-md-7">
                                    <input type="text" class="form-control" name="banknick_name" id="banknick_name_2" required readonly/>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-4 control-label text-right">Statement Start Date : <span class="star-required"></span> </label>
                                <div class="col-md-7">
                                    <input type="text" class="form-control " name="bankstartdate" id="StartDate_2" required readonly/>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-4 control-label text-right">Statement Beginning Balance : <span class="star-required"></span> </label>
                                <div class="col-md-7"><input type="text" class="form-control txtinput_1" name="bank_beginnigbalance" id="updatebank_beginnigbalance" required readonly/></div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-4 control-label text-right">Statement End Date : <span class="star-required"></span></label>
                                <div class="col-md-7">
                                    <input type="text" class="form-control opendate" name="bankenddate" id="EndDate_2" required />
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-4 control-label text-right">Statement Ending Balance : <span class="star-required"></span></label>
                                <div class="col-md-7">
                                    <input type="text" class="form-control txtinput_1" name="bank_endingbalance" id="bank_endingbalance" required/>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-4 control-label text-right">Note:</label>
                                <div class="col-md-7">
                                    <textarea class="form-control" name="bank_notes" id="bank_notes"></textarea>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-4 control-label text-right">Account Done By :</label>
                                <div class="col-md-7">
                                    <input type="text" class="form-control" name="bank_accountdoneby" id="bank_accountdoneby" required/>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-4 control-label text-right">Accounts Done Date : <span class="star-required"></span></label>
                                <div class="col-md-7">
                                    <input type="text" class="form-control opendate" name="bank_accountdonedate" id="bank_accountdonedate" required readonly/>
                                </div>
                            </div>
                            
                        </div>
                        <div class="modal-footer">
                            <div class="col-xs-12">
                                <div class="btn-box">
                                    <ul>
                                        <li><input class="btn_new_save btn-primary1 primary1" type="submit" value="Save" style="width:78px !important; padding:0px !important; height:26px !important; margin: 0 !important;"></li>
                                        <li><a class="btn_new_cancel" data-dismiss="modal" style="width:78px !important; padding:0px !important; height:26px !important; margin: 0 !important;">Cancel</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                </form>
            </div>
        </div>
    </div>

    <div id="myModal_Addfederalincomerecord" class="modal fade" role="dialog"  data-keyboard="false" data-backdrop="static">
        <div class="modal-dialog" style="max-width: 970px; width: 100%">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center"><span class="pull-left">{{ Auth::user()->company_name}}</span>Federal / State Tax <span class="pull-right pr-10"> Add </span></h4>
                    <button type="button" class="close close-btn" onclick="close_federaltax_modal()" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body" style="width: 100%;">
                    <form class="form-horizontal" method="post" action="{{route('adminworkstatus.storefederal')}}" name="federal_tax_form" id="federal_tax_form" enctype="multipart/form-data">
                            {{csrf_field()}} 
                        <div class="recordform">
                            <div class="row">
                                <input type="hidden" name="extension_both_tax" id="extension_both_tax" value="">
                            <div class="col-md-12" style="margin-bottom: 15px;">
                            <div class="col-md-6 text-center">
                                    <input type="radio" value="federal"  name="tax_type" id="federal">
                                    <label for="federal" class=" control-label" style="text-align:center; padding-top:0px;">Federal</label>
                            </div>
                            <div class="col-md-6 text-center">
                                <input type="radio" value="state" id="states" name="tax_type">
                                <label id="states_check" for="states" class="control-label" style="text-align:center; padding-top:0px;">State ({{ Auth::user()->state_of_formation}})</label>
                                </div>
                            </div>
                            </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div id="federal_taxform" style="display: none;">
                                <div class="row form-group">
                                    <label class="col-md-4 control-label">Tax Return : <span class="star-required"></span></label>
                                    <div class="col-md-7">
                                        <select class="form-control" name="filling_type" id="filling_type">
                                            <option value="">Select</option>
                                        <?php
                                            if (count($federal_tax_last) == 0) {
                                                    ?>
                                                    <option value="Original">Original</option>
                                                    <option value="Extension">Extension </option>
                                                    <?php
                                                }
                                                else{
                                                    $taxfilling_type = $federal_tax_last[0]->filling_type;
                                                    if ($federal_tax_last[0]->filling_year == date('Y')-1) {
                                                    if ($taxfilling_type == 'Extension') {
                                                    ?>
                                                    <option value="Original">Original</option>
                                                    <?php
                                                    }
                                                    else{
                                                    ?>
                                                    <option value="Amendment">Amendment</option>
                                                        <?php  
                                                    }
                                                    }
                                                    else{
                                                    ?>
                                                        <option value="Original">Original</option>
                                                    <option value="Extension">Extension </option>
                                                        <?php  
                                                    }
                                                }
                                                ?>
                                        </select>
                                    </div>
                                    <div class="col-lg-1 purchase_estimate_date-asteriskfilling_type error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                </div>
                                <div class="row form-group" >
                                    <label class="col-md-4 control-label">Filling Year: <span class="star-required"></span></label>
                                    <div class="col-md-7">
                                        <?php
                                        $starting_year = 2020;
                                        $current_year = (date('Y')*1)-1;
                                        ?>
                                        <select class="form-control" style="height:36px !important;display: none;" name="filling_year" id="filling_year">
                                            <option value="">Select</option>
                                            <?php
                                            do {
                                            ?>
                                            <option value="<?php echo $starting_year ?>"> <?php echo $starting_year ?> </option>
                                            <?php
                                            $starting_year++;
                                        }
                                        while ($current_year >= $starting_year);
                                        ?>
                                        </select>
                                        <select class="form-control" style="height:36px !important;display: none;" name="filling_year_amendment" id="filling_year_amendment" >
                                        <?php
                                        $startingyear = (date('Y')*1)-4;
                                        $currentyear = (date('Y')*1)-2;;
                                        do {
                                            ?>
                                            <option value="<?php echo $startingyear ?>"> <?php echo $startingyear ?> </option>
                                            <?php
                                            $startingyear++;
                                        }
                                        while ($currentyear >= $startingyear);
                                        ?>    
                                        </select>
                                    </div>
                                    <div class="col-lg-1 purchase_estimate_date-asteriskfilling_year error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                </div>
                            <div class="row form-group">
                                    <label class="col-md-4 control-label">Form No. : <span class="star-required"></span></label>
                                    <div class="col-md-7 federals">
                                        <input type="text" name="taxationform_no" value=""  id="taxationform_no" readonly class="form-control formno readonly_class" />
                                    </div>
                                </div>
                            <div class="row form-group">
                                    <label class="col-md-4 control-label">Due Date: <span class="star-required"></span></label>
                                    <div class="col-md-7 federals">
                                        <input type="text" name="federal_tax_duedate" id="federal_tax_duedate"  class="form-control readonly_class opendate" placeholder="Due Date"/>
                                    </div>
                                </div>
                            <div class="row form-group">
                                    <label class="col-md-4 control-label labels">Filing Method : <span class="star-required"></span> </label>
                                    <div class="col-md-7 federals">
                                        <select class="form-control" name="federal_filling_method" id="federal_filling_method">
                                            <option value="">Select</option>
                                            <option value="E-File">E-File</option>
                                            <option value="Paperfile">Paperfile</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-1 purchase_estimate_date-asteriskfederal_filling_method error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                </div>
                            <div class="row form-group">
                                    <label class="col-md-4 control-label">Filing Date : <span class="star-required"></span></label>
                                    <div class="col-md-7 federals">
                                        <input type="text" class="form-control fillingdate opendate" id="fillingdate" name="fillingdate" />
                                    </div>
                                    <div class="col-lg-1 purchase_estimate_date-asteriskfillingdate error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                </div>
                            <div class="row form-group" style="display: none;" id="efile_status">
                                    <label class="col-md-4 control-label labels">Status of E-File : <span class="star-required"></span></label>
                                    <div class="col-md-7 federals">
                                        <select class="form-control" id="filing_status_efile" name="filing_status_efile">
                                            <option value="Accepted">Accepted </option>
                                            <option value="Rejected">Rejected</option>
                                            <option value="Pending">Pending</option>
                                            <option value="In-Progress">In-Progress</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row form-group" style="display: none;" id="paperfile_status">
                                    <label class="col-md-4 control-label labels" style="width: 36% !important">Status of Paperfile : <span class="star-required"></span></label>
                                    <div class="col-md-7 federals" style="width: 64% !important" id="federal_paperfile_status" >
                                        <select class="form-control" id="filing_status" name="filing_status">
                                            <option value="Submmited">Submmited </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="col-md-4 control-label" >Payment Amount : </label>
                                    <div class="col-md-7 federals" >
                                        <input type="text" class="form-control" data-type='currency' id="federalpayment_amount" name="federalpayment_amount" />
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="col-md-4 control-label">Add File: </label>
                                    <div class="col-md-7 paddingbtm20">
                                    <div class="custom-file-uploader">
                                        <div class="btn btn-primary  custom-file-uploader upload-box">
                                            <input type="file" name="federal_taxfile" id="federal_taxfile" onchange="this.form.filename_fed_taxfile.value = this.files.length ? this.files[0].name : ''" />
                                            Browse for file ... 
                                        </div>
                                    <input type="text" name="filename_fed_taxfile" readonly style="border:0px;outline: none;">
                                    </div>
                                </div>
                                </div>
                                <div class="row form-group " >
                                    <label class="col-md-4 control-label">Note </label>
                                    <div class="col-md-7">
                                    <textarea class="form-control" name="federal_tax_note" id="federal_tax_note"></textarea>
                                </div>
                                </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div id="state_taxationform" style="display: none;">
                                    <div class="row form-group">
                                    <label class="col-md-4 control-label">Tax Return : <span class="star-required"></span></label>
                                    <div class="col-md-7">
                                        <select class="form-control" name="state_filling_type" id="state_filling_type" >
                                            <option value="">Select</option>
                                            <?php
                                            if (count($state_tax_last) == 0) {
                                                if (count($federaloriginaltax_year) == 0) {
                                                    ?>
                                                <option value="Extension">Extension </option>
                                                    <?php
                                                    }
                                                    else{
                                                    ?>
                                                    <option value="Original">Original</option>
                                                    <option value="Extension">Extension </option>
                                                    <?php
                                                    }
                                                }
                                                else{
                                                    $statetaxfilling_type = $state_tax_last[0]->state_filling_type;
                                                    if ($state_tax_last[0]->state_filling_year == date('Y')-1) {
                                                    if ($statetaxfilling_type == 'Extension') {
                                                    ?>
                                                    <option value="Original">Original</option>
                                                    <?php
                                                    }
                                                    else{
                                                    ?>
                                                    <option value="Amendment">Amendment</option>
                                                        <?php  
                                                    }
                                                    }
                                                    else{
                                                    ?>
                                                        <option value="Original">Original</option>
                                                    <option value="Extension">Extension </option>
                                                        <?php  
                                                    }
                                                }
                                                ?>
                                    </select>
                                    </div>
                                </div>
                                <div class="row form-group" >
                                    <label class="col-md-4 control-label">Filling Year: <span class="star-required"></span></label>
                                    <div class="col-md-7">
                                        <?php
                                        $starting_year = 2020;
                                        $current_year = (date('Y')*1)-1;
                                        ?>
                                        <select class="form-control" style="height:36px !important;display: none;" name="state_filling_year" id="state_filling_year">
                                            <option value="">Select</option>
                                            <?php
                                            do {
                                            ?>
                                            <option value="<?php echo $starting_year ?>"> <?php echo $starting_year ?> </option>
                                            <?php
                                            $starting_year++;
                                        }
                                        while ($current_year >= $starting_year);
                                        ?>
                                        </select>
                                        <select class="form-control"  style="height:36px !important;display: none;" name="state_filling_year_amendment" id="state_filling_year_amendment">
                                        <?php
                                        $startingyear = (date('Y')*1)-4;
                                        $currentyear = (date('Y')*1)-2;;
                                        do {
                                            ?>
                                            <option value="<?php echo $startingyear ?>"> <?php echo $startingyear ?> </option>
                                            <?php
                                            $startingyear++;
                                        }
                                        while ($currentyear >= $startingyear);
                                        ?>    
                                        </select>
                                    </div>
                                    <div class="col-lg-1 purchase_estimate_date-asteriskstate_filling_year error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                </div>
                                <div class="row form-group">
                                    <label class="col-md-4 control-label">Form No. : <span class="star-required"></span></label>
                                    <div class="col-md-7 ">
                                        <input type="text" name="state_taxationform_no" value=""  id="state_taxationform_no" readonly class="form-control formno readonly_class" required />
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <?php
                                    if ((isset(Auth::user()->due_date_2) &&  Auth::user()->due_date_2!='')) {
                                        $due_date2 = date('m/d/Y',strtotime(Auth::user()->due_date_2));
                                    }
                                    else{
                                    $due_date2 = '';
                                    }
                                    ?>
                                    <label class="col-md-4 control-label">Due Date: <span class="star-required"></span></label>
                                    <div class="col-md-7">
                                        <input type="text" name="state_tax_duedate" id="state_tax_duedate" class="form-control readonly_class opendate" value="<?php echo $due_date2 ?>" placeholder="Due Date"/>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="col-md-4 control-label">Filing Method : <span class="star-required"></span> </label>
                                    <div class="col-md-7">
                                        <select class="form-control" name="state_filling_method" id="state_filling_method" >
                                            <option value="">Select</option>
                                            <option value="E-File">E-File</option>
                                            <option value="Paperfile">Paperfile</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="col-md-4 control-label" >Filing Date : <span class="star-required"></span></label>
                                    <div class="col-md-7">
                                        <input type="text" class="form-control state_fillingdate opendate" id="state_fillingdate" name="state_fillingdate" />
                                    </div>
                                    <div class="col-lg-1 purchase_estimate_date-asteriskstate_fillingdate error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                </div>
                                <div class="row form-group statusof"  id="efile_state_status" style="display: none;">
                                    <label class="col-md-4 control-label ">Status of E-File : <span class="star-required"></span></label>
                                    <div class="col-md-7 ">
                                        <select class="form-control" id="state_filing_status_efile" name="state_filing_status_efile">
                                            <option value="Accepted">Accepted </option>
                                            <option value="Rejected">Rejected</option>
                                            <option value="Pending">Pending</option>
                                            <option value="In-Progress">In-Progress</option>
                                        </select>
                                    </div>
                                </div>
                            <div class="row form-group statusof" id="state_paperfile_status" style="display: none;">
                                    <label class="col-md-4 control-label" style="width: 36% !important">Status of Paperfile : <span class="star-required"></span></label>
                                    <div class="col-md-7" id="state_paperfile_status" style="width: 64% !important">
                                        <select class="form-control" id="state_filing_status" name="state_filing_status">
                                            <option value="Submmited">Submmited </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="col-md-4 control-label">Payment Amount :</label>
                                    <div class="col-md-7 federals" >
                                        <input type="text" class="form-control" data-type='currency'  id="statepayment_amount" name="statepayment_amount" />
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="col-md-4 control-label">Add File: </label>
                                    <div class="col-md-7 paddingbtm20">
                                    <div class="custom-file-uploader">
                                        <div class="btn btn-primary  custom-file-uploader upload-box">
                                        <input type="file" name="state_taxfile"id="state_taxfile" onchange="this.form.filename_state_taxfile.value = this.files.length ? this.files[0].name : ''" />
                                        Browse for file ... 
                                        </div>
                                    <input type="text" name="filename_state_taxfile" readonly style="border:0px;outline: none;">
                                    </div>
                                </div>
                                </div>
                                <div class="row form-group " >
                                    <label class="col-md-4 control-label">Note </label>
                                    <div class="col-md-7">
                                    <textarea class="form-control" name="state_tax_note" id="state_tax_note"></textarea>
                                </div>
                                </div>
                                </div>
                            </div>
                        </div>
                            <div class="row form-group saves" style="display:none;">
                                <div class="btn-box" style="margin-top: 15px;">
                                    <ul>
                                        <li>
                                            <input type="submit" class="btn_new_save btn btn_new_save" style="width:78px !important; padding:0px !important; height:26px !important; margin: 0 !important;" value="Save">
                                        </li>
                                        <li>
                                            <button class="btn_new_cancel" style="width:78px !important; padding:0px !important; height:26px !important; margin: 0 !important;" data-dismiss="modal" type="button" onclick="close_federaltax_modal()"> Cancel</button>
                                        </li>
                                    </ul>
                                </div>
                                
                            </div>
                        </div>
                    </form>
                </div>
                <!-- <div class="modal-footer"></div> -->
            </div>
        </div>
    </div>
    <!-- Modal for show document of renewal record -->

<!-- Personal Property Tax -->
 
<div id="myModalAddpersonal" class="modal fade" role="dialog" data-keyboard="false" data-backdrop="static">
    <div class="modal-dialog" style="max-width: 600px; width: 100%;">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title text-center">
                    <span class="pull-left">{{ Auth::user()->company_name }}</span> 
                    Personal Property Tax 
                    <span class="pull-right pr-10"> Add </span>
                </h4>
                <button type="button" class="close close-btn" onclick="close_federaltax_modal()" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body" style="width: 100%;">
                <form class="form-horizontal" action="#" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="form-group">
             
                        <label class="col-md-3 text-right"><strong>1:</strong></label>                       
                        <div class="col-md-8" >
                            <input type="text" name="notedate" id="date1" class="form-control" value="" placeholder="1">
                        </div>
                    </div>
                    <div class="form-group">
                       
                        <label class="col-md-3 text-right"><strong>2:</strong></label>                       
                        <div class="col-md-8" >
                            <input type="text" name="noteday" id="day2" class="form-control" placeholder="2" value="">
                        </div>
                    </div>
                    <div class="form-group">
                        
                        <label class="col-md-3 text-right"><strong>3:</strong></label>                 
                        <div class="col-md-8" >
                            <input type="text" name="notetime1" id="time1" class="form-control" value="" placeholder="3">
                        </div>
                    </div>
                    <div class="form-group">
                       
                        <label class="col-md-3 text-right"><strong>4:</strong></label>                       
                        <div class="col-md-8" >
                            <input type="text" name="notetime2" id="time2" class="form-control" value="" placeholder="4">
                        </div>
                    </div>
                    <div class="form-group">
                        
                        <label class="col-md-3 text-right"><strong>5:</strong></label>                    
                        <div class="col-md-8">
                            <input type="text" name="notetime3" id="time3" class="form-control" value="" placeholder="5">
                        </div>
                    </div>
                    <div class="button-box">
                        <ul>
                            <li>
                                <input class="btn_new_save" type="submit" value="Save" style="padding: 0px !important; width: 78px !important; height: 26px !important; border-radius: 7px !important; margin: 0 !important;">
                            </li>
                            <li>
                                <a class="btn_new_cancel" data-dismiss="modal" style="width: 78px !important; padding: 0px !important; height: 26px !important; border-radius: 7px !important; margin: 0 !important;">Cancel</a>
                            </li>
                        </ul>
                    </div>
                </form>
            </div>
            <!-- <div class="modal-footer"></div> -->
        </div>
    </div>
</div>

    <!-- Modal for show document of renewal record -->
    <div  id="myModalviews" class="modal fade" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="myModalLabel">
                        <span class="col1 record_doc_title"></span>
                    </h4>
                </div>
                <div class="modal-body">
                    <div id="viewmodel"></div>
                </div>
                <div class="modal-footer">       
                </div>
            </div>
        </div>
    </div>
    <div id="myModal_editfederalincomerecord" class="modal fade" role="dialog"  data-keyboard="false" data-backdrop="static">
        <div class="modal-dialog">
            <div class="modal-content" style="max-width: 600px;">
                <div class="modal-header">
                    <button type="button" class="close close-btn" onclick="close_federaltax_modal()" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title text-center">Federal Tax <span class="pull-right pr-10"> Edit </span></h4>
                </div>
                <div class="modal-body" style="width: 100%;">
                    <form class="form-horizontal" method="post" action="{{route('adminworkstatus.updatetaxation')}}" name="edit_federal_tax" id="edit_federal_tax" enctype="multipart/form-data">
                        {{csrf_field()}}
                        <div class="recordform">
                            <div class="row form-group">
                                <label class="col-md-4 control-label labels">Tax Return : <span class="star-required"></span></label>
                                <div class="col-md-7 ">
                                    <select class="form-control taxation readonly_class" style="pointer-events: none;" name="filling_type" readonly id="filling_type11" required>
                                        <option value="">Select</option>
                                    <option value="Original">Original</option>
                                                <option value="Extension">Extension </option>
                                                <option value="Amendment">Amendment</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row form-group" >
                                <label class="col-md-4 control-label labels">Filling Year: <span class="star-required"></span></label>
                                <div class="col-md-7">
                                    <input type="text" readonly name="filling_year" id="filling_year11" class="form-control">
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="col-md-4 control-label labels" >Form No. : <span class="star-required"></span></label>
                                <div class="col-md-7">
                                    <input type="text" name="taxationform_no" value=""  id="taxationform_no11" readonly class="form-control formno readonly_class" required />
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="col-md-4 control-label labels">Due Date: <span class="star-required"></span></label>
                                <div class="col-md-7">
                                    <input type="text" name="federal_tax_duedate" id="federal_tax_duedate11" required class="form-control readonly_class opendate" value="" placeholder="Due Date"/>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="col-md-4 control-label" >Filing Method : <span class="star-required"></span> </label>
                                <div class="col-md-7">
                                    <select class="form-control" name="federal_filling_method" id="federal_filling_method11" required>
                                        <option value="">Select</option>
                                        <option value="E-File">E-File</option>
                                        <option value="Paperfile">Paperfile</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="col-md-4 control-label" >Filing Date : <span class="star-required"></span></label>
                                <div class="col-md-7">
                                    <input type="text" class="form-control opendate" id="fillingdate11" name="fillingdate" required />
                                </div>
                            </div>
                            <div class="row form-group statusof" style="display: none;" id="efile_status11">
                                <label class="col-md-4 control-label labels">Status of E-File : <span class="star-required"></span></label>
                                <div class="col-md-7">
                                    <select class="form-control" id="filing_status_efile11" name="filing_status_efile">
                                        <option value="Accepted">Accepted </option>
                                        <option value="Rejected">Rejected</option>
                                        <option value="Pending">Pending</option>
                                        <option value="In-Progress">In-Progress</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row form-group statusof" id="paperfile_status11" style="display: none;">
                                <label class="col-md-4 control-label">Status of Paperfile : <span class="star-required">*</span></label>
                                <div class="col-md-7" id="federal_paperfile_status11" >
                                    <select class="form-control" id="filing_status11" name="filing_status">
                                        <option value="Submmited">Submmited </option>
                                    </select>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="col-md-4 control-label" >Payment Amount :</label>
                                <div class="col-md-7" >
                                    <input type="text" class="form-control" data-type='currency' id="federalpayment_amount11" name="federalpayment_amount" />
                                </div>
                            </div>
                            <div class="row  form-group">
                                <label class="col-md-4 control-label ">Add File: </label>
                                <div class="col-md-7">
                                    <div class="row">
                                        <div class="col-md-6"> 
                                            <label class="" id="uploaded_taxfile"></label>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="custom-file-uploader">
                                                <div class="btn btn-primary upload-box" style="display: flex;align-items: center;margin-top: 4px !important;">
                                                    <input type="file" name="federal_taxfile2" id="federal_taxfile2" onchange="this.form.filename8.value = this.files.length ? this.files[0].name : ''" />
                                                    Browse for file ... 
                                                </div>                   
                                                <input type="text" name="filename8"  readonly style="border:0px;outline:none;width: 100%;">
                                                <input type="hidden" name="fed_taxfile_2" id="fed_taxfile_2" value="">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row form-group " >
                                <label class="col-md-4 control-label">Note </label>
                                <div class="col-md-7 federals" >
                                    <textarea class="form-control" name="federal_tax_note" id="federal_tax_note11"></textarea>
                                </div>
                            </div>
                            <div class="row form-group" >
                                <input type="hidden" name="federal_tax_id" id="idfedtax" value="">
                                <input type="hidden" name="tax_type" value="federal">
                                <div class="col-xs-12">
                                    <div class="btn-box" style="margin-top: 15px;">
                                        <ul style="margin-bottom: 0px;">
                                            <li><input type="submit" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important;margin:0 !important;" value="Save"></li>
                                            <li><button class="btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important;margin:0 !important;" data-dismiss="modal" type="button" onclick="close_federaltax_modal()"> Cancel</button></li>
                                        </ul>
                                    </div>
                                </div>                              
                            </div>
                        </div>
                    </form>
                </div>
                <!-- <div class="modal-footer">

                </div> -->
            </div>
        </div>
    </div>


    <!-- modal start -->

    <div id="mycertiImg" class="modal fade mycerti">

            <div class="modal-dialog modal-lg">

               <div class="modal-content">

                  <div class="modal-header">

                     <h4 class="modal-title">Share Certificate </h4>
                     <button type="button" class="close close-btn" data-dismiss="modal" aria-hidden="true">×</button>


                  </div>
 
                  <div class="modal-body">

                        <ul class="nav nav-tabs tabs1" role="tablist">
                           <li role="presentation" <?php if (isset($_REQUEST['subaction'])) { ?>class="" <? } else { ?>class="active" <? } ?> >
                              <a href="#sample1" aria-controls="settings" role="tab" data-toggle="tab" aria-expanded="true">
                                 <span class="imgicon"><img
                                       src="https://www.financialservicecenter.net/public/images/th1.jpg" alt="img"
                                       style="width:50px !important;float:left;margin-right:10px;"></span>
                                 <h4>Sample 1</h4>
                              </a>
                              
                           </li>
                         
                        </ul>
                        <?php
                        if(!empty($common))
                        {
             
                        ?>
                        @php
                           $no = DB::table('sharecerti_pno')->first(); 
                        @endphp
                        <?php 
                        }
                        ?>
                        <div class="tab-content">
                           <div role="tabpanel" <?php if (isset($_REQUEST['subaction'])) { ?> class="tab-pane " <? } else { ?> class="tab-pane active" <? } ?> id="sample1">
                              <div class="imgBox" id="printContent">
                                 <h5 class="date">@if (isset($common) && isset($common->due_date))
                                                      {{ date('F j, Y', strtotime($common->due_date)) }}
                                                  @else
                                                      
                                                  @endif</h5>
                                 <h5 class="state" >{{ isset($common->state_of_formation) ? $common->state_of_formation : '' }}</h5>
                                 <h5 class="numberText" >{{ isset($no3->starting_certi) ? $no3->starting_certi : '' }}</h5>
                                 <h5 class="shareNumberText"></h5>
                                 
                                 <h1 class="text-center comNameText">{{ Auth::user()->company_name}}</h1>
                                 <?php
                                 // Remove commas from the string
                                 $issueno = isset($no1->issueno) ? str_replace(',', '', $no1->issueno) : '';
                                 ?>
                                 <h2 class="text-center shareNumber">{{ is_numeric($issueno) ? number_format($issueno, 2) : '' }}</h2>
                                 <h2 class="text-center shareValue">$ @if(isset($no2->stockno)){{$no2->stockno}}.00 @endif</h2>
                                 <h2 class="text-center nameText">(NAME HERE)</h2>
                                 <h2 class="secretarcancel" style="display:none;">Void</h2>
                                 <h2 class="text-center shareText"></h2>
                                 <h4 class="dayText">1st</h4>
                                 <h4 class="monthText">January</h4>
                                 <h4 class="yearText">2013</h4>
                                 <h4 class="presidentText"></h4>
                                 <h4 class="secretaryText"></h4>
         
                                 <img src="https://financialservicecenter.net/public/images/certMulti.jpg" class="img-responsive">
                              </div>
                           </div>
                           <div role="tabpanel" class="tab-pane"  id="sample2">
                              <div class="imgBox">                      
         
                                 <img src="https://financialservicecenter.net/public/images/certMulti.jpg"
                                    class="img-responsive">
                              </div>
                           </div>
                           <div role="tabpanel" class="tab-pane"  id="sample3">
                              <div class="imgBox">                      
         
                                 <img src="https://financialservicecenter.net/public/images/certMulti.jpg"
                                    class="img-responsive">
                              </div>
                           </div>
                           <div role="tabpanel" class="tab-pane"  id="sample4">
                              <div class="imgBox">                      
         
                                 <img src="https://financialservicecenter.net/public/images/certMulti.jpg"
                                    class="img-responsive">
                              </div>
                           </div>
                        </div>
                     </div>


                  <div class="modal-footer">

                     <a class="btn btn-primary" id="printCertificateBtn" style="border: 1px solid #000;padding: 7px 15px !important;">Print Certificate</a>

                     <a class="btn btn-warning" id="printButton" style="border: 1px solid #000;">Print Data Only</a>

                     <button type="button" class="btn btn-default" data-dismiss="modal" style="border: 1px solid #000;">Close</button>

                  </div>

               </div>

            </div>

         </div>

         <script>
            // JavaScript function to print the certificate
            function printCertificate() {
               // Open print dialog for the certificate content
               window.print();
            }

            // Attach click event listener to the "Print Certificate" button
            document.getElementById("printCertificateBtn").addEventListener("click", printCertificate);

         </script>
         <script>
         function printCertificate2() {
            // Hide the images before printing
            var elementsToHide = document.querySelectorAll('.imgBox img, .date, .state, .comNameText');
            elementsToHide.forEach(function (element) {
                  element.style.display = 'none';
            });

            // Print the document
            window.print();

            // Restore the visibility of the images after printing
            elementsToHide.forEach(function (element) {
                  element.style.display = 'block';
            });
         }

         // Attach the printCertificate2 function to the click event of the print button
         document.getElementById("printButton").addEventListener("click", printCertificate2);
        </script>
         <script>
            // JavaScript function to print the certificate
            function printCertificate() {
               // Open print dialog for the certificate content
               window.print();
            }

            // Attach click event listener to the "Print Certificate" button
            document.getElementById("printCertificateBtnLLC").addEventListener("click", printCertificate);

         </script>
      <script>
         function printCertificate2() {
            // Hide the images before printing
            var elementsToHide = document.querySelectorAll('.imgBox img, .date, .state, .comNameText');
            elementsToHide.forEach(function (element) {
                  element.style.display = 'none';
            });

            // Print the document
            window.print();

            // Restore the visibility of the images after printing
            elementsToHide.forEach(function (element) {
                  element.style.display = 'block';
            });
         }

         // Attach the printCertificate2 function to the click event of the print button
         document.getElementById("printButtonLLC").addEventListener("click", printCertificate2);
      </script>

    <div id="mycertiagreement" class="modal fade mycerti" >
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
            <div class="modal-header">
                        <h4 class="modal-title">
                           <span class="pull-left">
                              <?php if(isset($getdataclient->filename)) { echo $getdataclient->filename; }?>
                           </span>

                         <span class="crop-center">Agreement</span>
                           <span class="pull-right" style="margin-right: 15px;">
                              Add
                           </span>
                        </h4>
                        <button type="button" class="close close-btn" data-dismiss="modal" aria-hidden="true">&times;</button>
                     </div>

                <div class="modal-body" style="width: 100%;">
                    <div class="add-btn">
                        <a class="btn_new btn-renew btnaddrecord" data-toggle="modal" data-target="#addagreement" style="margin-bottom:10px; border-color: #286090 !important; background: #286090 !important; color: #fff !important; width: 50px !important; font-weight: 400 !important; font-size: 14px !important; border-radius: 3px !important">Add</a>
                    </div>
                        <table class="table table-bordered tablestriped">

                           <thead>
                           
                              <tr>
                                 <th>No.</th>
                                 <th>Agreement</th>
                                 <th>View</th>
                              </tr>
                           
                           </thead>

                           <tbody class="agreementlist">
                             
                           </tbody>

                        </table>
                  </div>
            </div>
        </div>
    </div>

    <div id="addagreement" class="modal fade mycerti" >

<div class="modal-dialog modal-lg" style="max-width: 600px;">

   <div class="modal-content">

       <div class="modal-header">
            <h4 class="modal-title">
               <span class="pull-left">
                  <?php if(isset($getdataclient->filename)) { echo $getdataclient->filename; } ?>
               </span>

             <span class="crop-center">Agreement</span>
               <span class="pull-right" style="margin-right: 15px;">
                  Add
               </span>
            </h4>
            <button type="button" class="close close-btn" data-dismiss="modal" aria-hidden="true">&times;</button>
         </div>

      <div class="modal-body" style="width: 100%;">
           
                <form method="post" action="{{ route('getpagreementsviewsnewadd')}}">
                {{csrf_field()}}
                <div class="form-group row">
                    <label class="col-md-4 control-label text-right">Agreement Name : <span class="star-required">*</span></label>

                    <div class="col-md-8">
                        <?php 
                            $addeds=DB::table('agreementshare')->whereNull('clientid')->get();
                                $alladded=[];
                                foreach($addeds as $added)
                                {
                                $alladded[]=$added->agreementname;
                                }
                                $transharetransnew = DB::table('forms')->where('aggtypes','Share Transfer')->get();
                            
                        ?>
                        
                        <select class="form-control fsc-input addnewagreementdrop" name="addnewagreement">
                                <option value="">Select</option>       
                                @if(isset($transharetransnew))
                                    @foreach($transharetransnew as $transharetrans)
                                    <?php
                                        if (in_array($transharetrans->name, $alladded))
                                        {
                                        }else{ ?>
                                        <option value="{{$transharetrans->name}}">{{$transharetrans->name}}</option>
                                        <?php
                                        } 
                                        ?>
                                    @endforeach
                                @endif
                        </select>
                    </div>
                </div>
               <input type="hidden" value="" name="newagreeshare" id="newagreeshare">
               <div class="form-group row">
                    <div class="col-xs-12">
                        <div class="btn-box">
                            <ul>
                                <li><input type="submit" value="Save" class="btn_new_save btn-primary1 addnewagreementnew" style="margin-right: 20px; padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;margin: 0px !important;"></li>
                                <li> <button type="button" class="btn_new_cancel" data-dismiss="modal" style="border-radius: 7px !important; width:78px !important; height:26px !important; padding:0px !important;margin: 0px !important;">Cancel</button> </li>
                            </ul>
                        </div>
                    </div>
               </div>

            </form>

            
      </div>
   </div>
</div>   
</div> 

    <div class="modal fade" id="addTrans">
        <div class="modal-dialog modal-w" role="document" style="max-width:700px;">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="addTrans">
                        <span class="pull-left"></span>
                        <span class="crop-center">Add Share Transfer Transaction</span>
                        <span class="pull-right" ></span>
                    </h4>
                    <button type="button" class="close close-btn" data-dismiss="modal">×</button>
                </div>

                <form method="post" class="form-horizontal" enctype="multipart/form-data" id="myform" action="{{ route('storetranstype') }}">
                    <div class="modal-body" style="width:100%;">
                        {{csrf_field()}} 
                        <input type="hidden" name="trans_id">
                        
                        <div class="form-group row"> 
                            <label class="control-label col-md-4 text-right">Transfer No:</label>
                            <div class="col-md-7">
                                <input type="text" class="form-control trans_no" name="trans_no" value="" required>
                            </div>
                            <div class="col-xs-1 purchase_estimate_date-asterisktrans_no error" style="padding: 0px;color:red;"> <i class="fa fa-asterisk "></i> </div>
                        </div>

                        <div class="form-group row">
                            <label class="control-label col-md-4 text-right">Transfer Effective Date :</label>
                            <div class="col-md-7">
                                <input type="text" placeholder="MM/DD/YYYY" class="form-control opendate" name="trans_date" id="trans_date11" value="" required>
                            </div>
                            <div class="col-xs-1 purchase_estimate_date-asterisktrans_date11 error" style="padding: 0px;color:red;"> <i class="fa fa-asterisk "></i> </div>
                        </div>

                        <div class="form-group row">
                            <label class="control-label col-md-4 text-right">Transfer From (Seller):</label> 
                        
                            <?php $shareholders = DB::table('admin_shareholder')->whereNotNull('agent_per')->get(); ?>

                            <div class="col-md-7">
                                <select class="form-control trans_from" name="trans_from" required onchange="updateTransSharesName(this)">
                                    <option value="">Select</option>
                                    @foreach($shareholders as $shareholder)
                                    @if($shareholder->void != '1')
                                        <option value="{{ $shareholder->agent_fname1 . ' ' . $shareholder->agent_mname1 . ' ' . $shareholder->agent_lname1 }}" data-agentper="{{ $shareholder->agent_per }}">
                                            {{ $shareholder->agent_fname1 . ' ' . $shareholder->agent_mname1 . ' ' . $shareholder->agent_lname1 }}
                                        </option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-xs-1 purchase_estimate_date-asterisktrans_from error" style="padding: 0px;color:red;"> <i class="fa fa-asterisk "></i> </div>

                        </div>
            
                        <div class="form-group row">
                            <label class="control-label col-md-4 text-right">How Many Shares ? :</label>
                            <div class="col-md-7">
                                <div class="row">
                                    <div class="col-md-6 col-xs-6">
                                        <input type="text" class="form-control trans_shares_name" name="trans_shares_name"  id="trans_shares_name" value="">
                                    </div>
                                    <div class="col-md-6 col-xs-6">
                                        <input type="text" class="form-control trans_shares" name="trans_shares" id="trans_shares" value="">
                                        <span id="t1" style="color:red;display:none;">You shouldn't add more than <span id="max_shares"></span></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xs-1 purchase_estimate_date-asterisktrans_shares error" style="padding: 0px;color:red;"> <i class="fa fa-asterisk "></i> </div>
                        </div>

                        <script>
                        
                            $(document).ready(function() {
                                $('input[name="trans_shares"]').on('blur', function() {
                                    var value = parseFloat($(this).val());
                                    if (!isNaN(value)) {
                                        $(this).val(value.toFixed(2));
                                    }
                                });
                            });
                        </script>

                        <?php $fromTo = DB::table('trans_pfromto')->get(); ?>

                        <div class="form-group row">
                            <label class="control-label col-md-4 text-right" style="">Transfer To (Buyer): </label>
                            <div class="col-md-7">
                                <div class="row">
                                    <div class="col-md-10 col-xs-10">
                                        <select name="trans_to" id="trans_toname" class="form-control trans_to">
                                            <option value=''>Select</option>                                        
                                            @foreach ($fromTo as $fromToName)
                                                <option value="{{ $fromToName->mins }} {{ $fromToName->first_name }} {{ $fromToName->middle_name }} {{ $fromToName->last_name }}" id="perto_{{$fromToName->id}}" >{{ $fromToName->mins }} {{ $fromToName->first_name }} {{ $fromToName->middle_name }}  {{ $fromToName->last_name }}</option>
                                            @endforeach                                        
                                        </select>                              
                                    </div>
                                    <div class="col-md-2 col-xs-2 pm-btn p-0">                                        
                                        <ul style="display: flex;align-items: center;justify-content: space-evenly;list-style: none;padding: 0;margin: 0;">
                                            <li><a href="#" data-toggle="modal" data-target="#addContact" class="redius"><i class="fa fa-plus"></i></a></li>
                                            <li><a href="#" data-toggle="modal" data-target="#basicTeamListModal" class="redius"><i class="fa fa-minus"></i></a></li>
                                        </ul>                                        
                                    </div>

                                </div> 
                            </div>
                            <div class="col-xs-1 purchase_estimate_date-asterisktrans_toname error" style="padding: 0px;color:red;"> <i class="fa fa-asterisk "></i> </div>
                        </div>

                        <div class="form-group row">                         
                            <label class="control-label col-md-4 text-right">Purchase Price :</label>                            
                            <div class="col-md-7">
                                <input type="text" style="text-align:right;" class="form-control purchase_price" name="purchase_price" value=""> 
                            </div>
                        </div>

                        <script>
                            $(document).ready(function() {
                                $('input[name="purchase_price"]').on('blur', function() {
                                    var value = parseFloat($(this).val());
                                    if (!isNaN(value)) {
                                        $(this).val(value.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
                                    }
                                });
                            });
                        </script>
                            

                        <div class="form-group row">  
                            <label class="control-label col-md-4 text-right">Total Price :</label> 
                            <div class="col-md-7">
                                <input type="text" style="text-align:right;" class="form-control total_price" name="total_price" value=""> 
                            </div>
                        </div>

                        <script>
                            $(document).ready(function() {
                                $('input[name="total_price"]').on('blur', function() {
                                    var value = parseFloat($(this).val());
                                    if (!isNaN(value)) {
                                        $(this).val(value.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
                                    }
                                });
                            });
                        </script>

                        <div class="form-group row">
                            <?php 
                                    $allpogisan=DB::table('admin_shareholder')->select('agent_position')->get();
                                    $arraypogisation=[];
                                    foreach($allpogisan as $allpogi)
                                    {
                                    $arraypogisation[]=$allpogi->agent_position;
                                    }
                                
                            ?>
                            
                            <label class="control-label col-md-4 text-right">Position :</label>
                            
                            <div class="col-md-7">
                                <select class="form-control select_position" name="position" id="select_position">
                                    <option value="">Select Position</option>
                                    
                                    <?php 
                                        $check_values2 = ['CFO'];
                                    if(array_intersect($check_values2,$arraypogisation))
                                    {}else{
                                    ?>
                                    <option value="CFO">CFO</option>
                                    <?php } ?>
                                    <?php 
                                        $check_values3 = ['CEO'];
                                    if(array_intersect($check_values3,$arraypogisation))
                                    {}else{
                                    ?>
                                    <option value="CEO">CEO</option>
                                    <?php } ?>
                                    <?php 
                                    if(in_array('Secretary',$arraypogisation))
                                    {}else{
                                    ?>
                                    <option value="Secretary">Secretary</option>
                                    <?php } ?>
                                    <?php 
                                    if(in_array('Shareholder',$arraypogisation))
                                    {}else{
                                    ?>
                                    <option value="Shareholder">Shareholder</option>
                                    <?php } ?>
                                    
                                </select>
                            </div>
                                
                        </div>

                        <?php
                            $shareholders = DB::table('admin_shareholder')->whereNotNull('agent_per')->get();
                            if($common->corporation == 'Corporation'){
                            $transharetrans = DB::table('forms')->where('aggtypes','Share Transfer')->orderBy('id','desc')->get();
                            } else if($common->corporation == 'LLC'){
                            $transharetrans = DB::table('forms')->where('aggtypes','Member Transfer Document')->orderBy('id','desc')->get();
                            }
                        ?>

                        <div class="form-group row">
                            <label class="control-label col-md-4 text-right showpreviewcss2222">ShareTransfer Aggrement : </label>

                            <div class="col-md-7 per-w">
                                <select name="trans_sharetrans" class="form-control getdoctransfer" id="trans_sharetrans">
                                    <option value=''>Select</option>
                                    @if(isset($transharetrans))
                                    @foreach($transharetrans as $transharetran)
                                    <option value="{{ $transharetran->name }}">{{ $transharetran->name }}</option>
                                    @endforeach
                                    @endif
                                </select>
                                <div class="showclientpreview2222" style="margin-top:10px;">
                                    <a class="btn btn-primary givetoclientpreview2222 btn-c" data-toggle="modal" data-target="#previewDoc" style="margin-top:-4px;" href="" target="_blank">
                                    <i class="fa fa-eye"></i>
                                    </a>(Agreement preview here)
                                </div>
                            </div>
                            <div class="col-lg-1 purchase_estimate_date-asterisktrans_sharetrans error" style="padding: 0px;color:red;"> <i class="fa fa-asterisk "></i></div>
                                
                        </div>

                    </div>
                    <div class="modal-footer">
                        <div class="col-xs-12">
                            <div class="btn-box">
                                <ul>
                                    <li><input type="submit" value="Save" class="btn_new_save btn-primary1 " style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;margin: 0px !important;"></li>
                                    <li><button type="button" class="btn_new_cancel" data-dismiss="modal" style="border-radius: 7px !important; width:78px !important; height:26px !important; padding:0px !important;margin: 0px !important;">Cancel</button> </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- <div class="modal fade" id="editTrans">
        <div class="modal-dialog modal-w" role="document" style="">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title" id="addTrans">
                        <span class="pull-left"></span>
                        <span class="crop-center">Edit Transaction</span>
                        <span class="pull-right" ></span>
                    </h3>
                    <button type="button" class="close close-btn" data-dismiss="modal">×</button>

                </div>

                <div class="modal-body">
                    <h2>Edit Transaction</h2>
                </div>
            </div>
        </div>
    </div> -->
    
    <div class="modal fade" id="addNewminutes">
        <div class="modal-dialog modal-w" role="document" style="max-width: 600px;">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="addTrans">
                        <span class="pull-left"></span>
                        <span class="crop-center">Minutes Info</span>
                        <span class="pull-right" ></span>
                    </h4>
                    <button type="button" class="close close-btn" data-dismiss="modal">×</button>
                </div>
                <form method="post" class="form-horizontal" enctype="multipart/form-data" id="myform" action="{{ route('storeminutes') }}">
                    {{csrf_field()}}
                    <div class="modal-body" style="width: 100%;">

                        <div class="form-group text-center">
                            <label class="col-md-3 control-label text-right mx-auto">Type :</label>
                            
                            <div class="col-md-8 mx-auto">
                                <select class="form-control fsc-input getminutes" name="minutestype" required>
                                    <option value="">Select</option>
                                    <option value="Minutes">Minutes</option>
                                </select>
                            </div>

                            <div class="col-xs-1 mx-auto purchase_estimate_date-asterisktypem error" style="padding: 0px;color:red; text-align:left;">
                                <i class="fa fa-asterisk"></i>
                            </div>
                        </div>


                        <div class="form-group">
                            <label class="col-md-3 control-label text-right"><span class='getname'></span> Name :</label>
                            <div class="col-md-8 showpreviewcss22" style="display: flex;align-items: center;">
                                <select class="form-control fsc-input getdocminutes" name="docminutes" required>
                                    <option value="">Select</option>
                                </select>
                                <div class="col-xs-2 showclientpreview22" style="width:155px; display: none;"><a
                                        class="btn btn-primary givetoclientpreview22" href="" target="_blank">Preview</a>
                                </div>

                            </div>
                            <div class="col-xs-1 purchase_estimate_date-asterisknamem error" style="padding: 0px;color:red; text-align:left;"> <i class="fa fa-asterisk "></i> </div>

                            </div>

                            <div class="binddocs22"></div>

                 
                        </div>
                        <div class="modal-footer" style="padding-top: 0;">
                            <div class="col-xs-12">
                                <div class="btn-box">
                                    <ul style=" margin:0;">
                                        <li><input class="btn_new_save btn-primary1 primary1" type="submit" id="primary1" name="submit" value="Save" style="width:78px !important; height:26px !important; padding:0px !important; border-radius: 7px !important; margin:0 !important;"></li>
                                        <li><a class="btn_new_cancel" data-dismiss="modal" style="width:78px !important; height:26px !important; padding:0px !important; border-radius: 7px !important; margin:0 !important;">Cancel</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </form>
            </div>
        </div>
    </div>
    
    <div class="modal fade" id="addNewdocs">
        <div class="modal-dialog modal-w" role="document" style="">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="addTrans">
                        <span class="pull-left"></span>
                        <span class="crop-center">Docs Info </span>
                        <span class="pull-right" >Add</span>
                    </h4>
                    <button type="button" class="close close-btn" data-dismiss="modal">×</button>

                </div>

                <form method="post" class="form-horizontal" enctype="multipart/form-data" id="myform" action="{{ route('adminworkstatus.updatedocument')}}">
                    {{csrf_field()}}
                    <div class="modal-body" style="width: 100%;">

                        <div class="form-group row">
                            <label class="col-md-4 col-xs-12 control-label text-right doc-w">Type : </label>
                            <div class="col-md-6 col-xs-10">
                                <select class="form-control fsc-input getdoctype" name="doctype" required>
                                    <option value="">Select</option>
                                    @php
                                    $agreements = DB::table('aggreement_master')
                                        ->whereIn('usertype', ['Client', 'All'])
                                        ->whereIn('subtype', ['Corporation', 'LLC', 'Other'])
                                        ->distinct()
                                        ->get(['aggtypes']);
                                    @endphp

                                    @foreach($agreements as $agg)
                                        @if($agg->aggtypes != 'Share Transfer')
                                            <option value="{{ $agg->aggtypes }}">{{ $agg->aggtypes }}</option>
                                        @endif
                                    @endforeach
                                </select>

                            </div>
                            <div class="col-xs-1 purchase_estimate_date-asterisktype error" style="padding: 0px;color:red;"> <i class="fa fa-asterisk "></i> </div>
                            <div class="col-xs-1 col-j redirectR jump-btns">
                                <a href="{{ url('Ganesh-Admin/forms') }}" title="Agreement / Form / Ltr"  target="_blank"  class="jump-n">
                                    <!-- <img src="{{url('public/img/Jump_Icon.png')}}" class="col-j0" style="height:25px !important;width:25px !important;"> -->
                                    <img src="https://domyinsurance.com/live/storage/insuranceCompanylogo/Conv.png" style="height: 25px;">
                                </a>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4 col-xs-12 control-label text-right doc-w"><span class='getaggname'></span> Name :</label>

                            <div class="col-md-6 col-xs-10 showpreviewcss" style="display: flex;align-items: center;">
                                <select class="form-control fsc-input getdocdocument" name="docdocument" required>
                                    <option value="">Select</option>
                                </select>                          
                            </div>
                            <div class="col-xs-1 purchase_estimate_date-asteriskname error" style="padding: 0px; color:red;"> <i class="fa fa-asterisk "></i> </div>

                            <div class="col-xs-1 showclientpreview" style="width:155px; display: none;">
                                <a class="btn btn-primary givetoclientpreview" href="" target="_blank">Preview</a>
                            </div>
                    
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4 col-xs-12 control-label text-right doc-w"><span></span> Note :</label>
                            <div class="col-md-6 col-xs-10">
                                <textarea class="form-control" name="docnote" id="docnote" ></textarea>
                            </div>
                        </div>
                            

                        <div class="form-group row docamounts" style="display:none;">

                        <label class="col-md-4 col-xs-12 control-label text-right doc-w">Amount :</label>
                        <div class="col-md-6 col-xs-10" >
                            <input class="form-control fsc-input docamount" name="docamount" >

                        </div>
                        </div>

                        <div class="form-group row meetingdate22" style="display:none;">

                        <label class="col-md-4 col-xs-12 control-label text-right doc-w">Date :</label>
                        <div class="col-md-6 col-xs-10" >
                            <input class="form-control fsc-input meetingdate opendate" id="meetingdate" name="meetingdate" >

                        </div>
                        </div>

                        <div class="form-group row meetingtime22" style="display:none;">

                        <label class="col-md-4 col-xs-12 control-label text-right doc-w">Time :</label>
                        <div class="col-md-4 col-xs-10" >
                                <input class="form-control fsc-input meetingtime" id="meetingtime" name="meetingtime" >

                            </div>
                        </div>
                        
                        
                            <script>
                            $(document).ready(function() {
                                $('input[name="docamount"]').on('blur', function() {
                                    var value = parseFloat($(this).val());
                                    if (!isNaN(value)) {
                                        // Add dollar sign before the value and percentage sign after
                                        $(this).val('$' + value.toFixed(2));
                                    }
                                });
                            });
                            </script>
                        
                        <hr class="dashbrd" style="display:none;">
                        <div class="binddocs"> </div>
                    </div>
                    <div class="modal-footer">
                        <div class="col-xs-12">
                            <div class="btn-box">
                                <ul>
                                    <li><input class="btn_new_save btn-primary1 primary1" type="submit" id="primary1" name="submit" value="Save"style="width:78px !important; height:26px !important; padding:0px !important; border-radius: 7px !important; margin:0  !important;"></li>
                                    <li><a class="btn_new_cancel" data-dismiss="modal" style="width:78px !important; height:26px !important; padding:0px !important; border-radius: 7px !important; margin:0  !important;">Cancel</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="myworkdocscontentModals">
        <div class="modal-dialog modal-w" role="document" style="">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title" id="addTrans">
                        <span class="pull-left"></span>
                        <span class="crop-center">Docs Preview </span>
                        <span class="pull-right" >View</span>
                    </h3>
                    <button type="button" class="close close-btn" data-dismiss="modal">×</button>

                </div>

                <div class="modal-body">
                    <h2>Docs Preview </h2>
                </div>
            </div>
        </div>
    </div>

        

<div class="modal fade" id="previewDoc" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document" style="max-width: 700px;">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalLabel">Share Transfer Agreement</h4>
                <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="binddocs2222"></div>
            </div>
        </div>
    </div>
</div>




<?php 
$shareholder = DB::table('admin_shareholder')->whereNotNull('agent_per')->get();
$transharetran = DB::table('aggreement_master')->where('aggtypes','Share Transfer')->get();
$transharetran = DB::table('aggreement_master')->where('aggtypes','Member Transfer Document')->get();
$Fromto = DB::table('trans_pfromto')->get();
?>

    <div class="modal fade" id="myModalTranstype" role="dialog">
        <div class="modal-dialog" style="max-width:700px;">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Edit Share Transfer Transaction</h4>
                    <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>
                </div>
                <form method="post" class="form-horizontal" id="transtypeForm" enctype="multipart/form-data" action="">
                    <div class="modal-body" style="width:100%;">
                        {{csrf_field()}}
                        
                            <input type="hidden" name="trans_id" id="trans_id">

                            <div class="form-group row">
                            
                                <label class="control-label col-md-4 text-right">Transfer No. </label>
                                <div class="col-md-7">
                                    <input type="text" class="form-control" name="trans_no" id="trans_no" value="" required>
                                </div>
                            </div>

                            <div class="form-group row">
                                
                                <label class="control-label col-md-4 text-right">Transfer Effective Date </label>
                                
                                <div class="col-md-7">
                                    <input type="text" class="form-control opendate" name="trans_date" id="trans_date" value="" required>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="control-label col-md-4 text-right">Transfer From (Seller) </label>
                        
                                <div class="col-md-7">
                                    <select class="form-control" name="trans_from" id="trans_from" >
                                        <option value="">Select</option>
                                        @if(isset($shareholder))
                                        @foreach($shareholder as $shareholders)
                                            @if($shareholders->void != '1')
                                                <option value="{{$shareholders->agent_fname1.' '.$shareholders->agent_mname1.' '.$shareholders->agent_lname1}}">
                                                        {{$shareholders->agent_fname1.' '.$shareholders->agent_mname1.' '.$shareholders->agent_lname1}}
                                                </option>
                                            @endif
                                        @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                    
                            <div class="form-group row">
                                <label class="control-label col-md-4 text-right">How Many Shares ?</label>
                            
                                <div class="col-md-7">
                                    <div class="row">
                                        <div class="col-md-6 col-xs-6">
                                            <input type="text" class="form-control" name="trans_shares_name"  id="trans_shares_name22" value="">
                                        </div>
                                        <div class="col-md-6 col-xs-6">
                                            <input type="text" class="form-control" name="trans_shares" id="trans_shares22" value="" required>
                                            <span id="t1" style="color:red;display:none;">You shouldn't add more than <span id="max_shares22"></span></span>
                                        </div>
                                    </div> 
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="control-label col-md-4 text-right" style="">Transfer To (Buyer)</label>
                                

                                <div class="col-md-7">
                                    <div class="row">

                                        <div class="col-md-10 col-xs-10">
                                            <select class="form-control" name="trans_to" id="trans_to" >
                                            <option value=''>Select</option>
                                            @foreach ($Fromto as $fromToName)
                                                <option value="{{ $fromToName->mins . ' ' . $fromToName->first_name . ' ' . $fromToName->middle_name . ' ' . $fromToName->last_name }}" id="pertransto_{{$fromToName->id}}">
                                                    {{ $fromToName->mins }} {{ $fromToName->first_name }} {{ $fromToName->middle_name }} {{ $fromToName->last_name }}
                                                </option>
                                            @endforeach
                                            </select> 
                                            
                                        </div>

                                        <div class="col-md-2 col-xs-2 pm-btn p-0">
                                            <ul style="display: flex;align-items: center;justify-content: space-evenly;list-style: none;padding: 0;margin: 0;">
                                                <li><a href="#" data-toggle="modal" data-target="#addContact" class="redius"><i class="fa fa-plus"></i></a></li>
                                                <li><a href="#" data-toggle="modal" data-target="#basicTeamListModal" class="redius"><i class="fa fa-minus"></i></a>      </li>
                                            </ul>                                  
                                            
                                        </div>

                                    </div>
                                </div>
                            </div>


                            <div class="form-group row">
                                <label class="control-label col-md-4 text-right">Purchase Price </label>
                                <div class="col-md-7">
                                    <input type="text" style="text-align:right;" id="purchase_price" class="form-control" name="purchase_price" value="" >
                                </div>

                            </div>

                        <div class="form-group row">
                            <label class="control-label col-md-4 text-right">Total Price </label>
                            <div class="col-md-7">
                                <input type="text" style="text-align:right;" id="total_price" class="form-control" name="total_price" value="" >
                            </div>

                        </div>

                        <div class="form-group row">
                            <label class="control-label col-md-4 text-right">Position :</label>
                            <div class="col-md-7">
                                <select class="form-control" name="position" id="total_position" required>
                                    <option value="">Select Position</option>
                                    <option value="CEO">CEO</option>
                                    <option value="CFO">CFO</option>
                                        <option value="Shareholder">Shareholder</option>
                                    <option value="Secretary">Secretary</option>
                                </select>
                            </div>                                    
                        </div>

                            <!--<div class="form-group row showpreviewcss2211" style="">
                                <div class="col-md-4 t-align">
                                <label class="control-label">ShareTransfer Aggrement
                                </label></div>
                                <div class="col-md-6 per-w">
                                    <select name="trans_sharetrans" id="trans_sharetrans" class="form-control getdocteditransfer">
                                        <option value=''>Select</option>
                                        @if(isset($transharetran))
                                        @foreach($transharetran as $transharetrans)
                                        <option value="{{$transharetrans->name}}">{{$transharetrans->name}}</option>
                                        @endforeach
                                        @endif
                                </select>
                                    <div class="showclientpreview2211" style="">
                                    <a class="btn btn-primary givetoclientpreview2211 btn-c" style="margin-top:-4px;" href="" target="_blank">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    </div>
                                </div>
                            
                                </div>

                            <div class="binddocs2211update" style=""></div>-->
        
                            
                    </div>
                    <div class="modal-footer">
                        <div class="col-xs-12">
                            <div class="btn-box">
                                <ul>
                                    <li><input type="submit" value="Save" class="btn_new_save btn-primary1 " style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;margin: 0px !important;"></li>
                                    <li><button type="button" class="btn_new_cancel" data-dismiss="modal" style="border-radius: 7px !important; width:78px !important; height:26px !important; padding:0px !important;margin: 0px !important;">Cancel</button></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
<!-- </div> -->

<div class="modal fade" id="basicTeamListModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document" style="max-width:700px;">
        <div class="modal-content">
            <div class="modal-header" style="background:#038ee0;">
                <h4 class="modal-title" id="exampleModalLabel" style="text-align:center;">FromTo Trans. Name  </h4>
                <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            @if (isset($common->id))
                @php
                $Fromto = DB::table('trans_pfromto')->get();
                @endphp
            @endif
            <div class="modal-body" style="width:100%">
                @if(isset($Fromto))
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Mins</th>
                                    <th>First Name</th>
                                    <th>Last Name</th>
                                    <th>Address</th>
                                    <th>State ID</th>
                                    <th>From Zip</th>
                                    <th>From City</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($Fromto as $FromtoTrans)
                                    <tr id="per_{{$FromtoTrans->id}}">
                                        <td>{{ $FromtoTrans->mins }}</td>
                                        <td>{{ $FromtoTrans->first_name }}</td>
                                        <td>{{ $FromtoTrans->last_name }}</td>
                                        <td>{{ $FromtoTrans->address }}</td>
                                        <td>{{ $FromtoTrans->stateId }}</td>
                                        <td>{{ $FromtoTrans->fromzip }}</td>
                                        <td>{{ $FromtoTrans->fromcity }}</td>
                                        <td>
                                            <a href="#" data-toggle="modal" data-target="#basicExampleModal2_fromtoupdate" class="basicExampleModal2_fromtoupdate" data-id='{{$FromtoTrans->id}}' data-updatemins='{{$FromtoTrans->mins}}' data-periodfname='{{$FromtoTrans->first_name}}' data-updatestateId='{{$FromtoTrans->stateId}}' data-updatefromzip='{{$FromtoTrans->fromzip}}' data-updatefromcity='{{$FromtoTrans->fromcity}}' data-periodlname='{{$FromtoTrans->last_name}}' data-periodaddress='{{$FromtoTrans->address}}'>
                                                <i class="fa fa-edit button_white_color" style="font-size: 15px; color: blue;"></i>
                                            </a>
                                            <a href="#" class="delete2fromto" data-id="{{$FromtoTrans->id}}">
                                                <i class="fa fa-trash button_white_color" style="font-size: 15px; color: red;"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="basicExampleModal2_fromtoupdate" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog" role="document" style="max-width:600px;">
      <div class="modal-content">
         <div class="modal-header">
            <h4 class="modal-title" id="exampleModalLabel" style="display: inline">Update From to Name</h4>
            <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <form action="" method="post" id="update_fromtoname">
            {{csrf_field()}}
            <div class="modal-body">
               <input type="hidden" id="update_fromnameid" name="update_method_payid"  class="form-control" value="" />


                <div class="row">
                   <label for="" class="control-label col-md-3 text-right ws-n">Name :</label>
                    <div class="col-md-9">     
                        <div class="row">
                            <div class="col-lg-3 col-md-3 col-xs-3 fsc-form-col fsc-element-margin">
                                <select class="form-control fsc-input" id="updatemins" name="mins">
                                    <option value="">Select</option>
                                    <option value="Mr.">Mr.</option>
                                    <option value="Mrs.">Mrs.</option>
                                    <option value="Miss.">Miss.</option>
                                </select>
                            </div>
                
                            <div class="col-md-4 col-xs-4">
                                <input type="text" id="updatefirst_name" name="updatefirst_name" class="form-control"
                                    style="margin-left: 2px;" value="" />
                            </div>
                
                            <div class="col-lg-1 col-md-1 col-xs-1 px-0">
                                <input type="text" id="updatemiddle_name" name="updatemiddle_name" class="form-control"
                                    placeholder="M"  style="margin-left: 2px;" value="" />
                            </div>
                            <div class="col-md-4  col-xs-4">
                                <input type="text" id="updatelast_name" name="updatelast_name" class="form-control" placeholder="Last Name"  style="margin-left: 2px;" value="" />
                            </div>
                        </div>
                    </div>
                </div>


               <div class="row mt-10">
                  <label for="" class="control-label col-md-3 text-right ws-n">Address :</label>
                  <div class="col-md-9">
                      <input type="text" id="updatefromtoaddress" name="updateaddress" class="form-control" placeholder="Address" value="" />
                  </div>
               </div>

               <div class="row mt-10">
                     <label for="" class="control-label col-md-3 text-right ws-n">City / State / Zip :</label>
                    <div class="col-md-9">                              
                     <!-- <input type="text" id="fromtoaddress" name="address" class="form-control"
                     placeholder="Address"  style="margin-left: 2px;"> -->
                     <div class="row">
                        <div class="col-md-4 col-xs-4">
                           <input type="text" class="form-control fsc-input" id="updatefromcity" name="updatefromcity" placeholder="City" >
                        </div>
                        <div class="col-md-4 col-xs-4">
                           <div class="dropdown" style="margin-top: 1%;">
                              <select name="updatestateId" id="updatestateId" class="form-control fsc-input" >
                               <option value="">---Select---</option>
                                 <option value="AK">AK</option>

                                 <option value="AS">AS</option>

                                 <option value="AZ">AZ</option>

                                 <option value="AR">AR</option>

                                 <option value="CA">CA</option>

                                 <option value="CO">CO</option>

                                 <option value="CT">CT</option>

                                 <option value="DE">DE</option>

                                 <option value="DC">DC</option>

                                 <option value="FM">FM</option>

                                 <option value="FL">FL</option>

                                 <option value="GA">GA</option>

                                 <option value="GU">GU</option>

                                 <option value="HI">HI</option>

                                 <option value="ID">ID</option>

                                 <option value="IL">IL</option>

                                 <option value="IN">IN</option>

                                 <option value="IA">IA</option>

                                 <option value="KS">KS</option>

                                 <option value="KY">KY</option>

                                 <option value="LA">LA</option>

                                 <option value="ME">ME</option>

                                 <option value="MH">MH</option>

                                 <option value="MD">MD</option>

                                 <option value="MA">MA</option>

                                 <option value="MI">MI</option>

                                 <option value="MN">MN</option>

                                 <option value="MS">MS</option>

                                 <option value="MO">MO</option>

                                 <option value="MT">MT</option>

                                 <option value="NE">NE</option>

                                 <option value="NV">NV</option>

                                 <option value="NH">NH</option>

                                 <option value="NJ">NJ</option>

                                 <option value="NM">NM</option>

                                 <option value="NY">NY</option>

                                 <option value="NC">NC</option>

                                 <option value="ND">ND</option>

                                 <option value="MP">MP</option>

                                 <option value="OH">OH</option>

                                 <option value="OK">OK</option>

                                 <option value="OR">OR</option>

                                 <option value="PW">PW</option>

                                 <option value="PA">PA</option>

                                 <option value="PR">PR</option>

                                 <option value="RI">RI</option>

                                 <option value="SC">SC</option>

                                 <option value="SD">SD</option>

                                 <option value="TN">TN</option>

                                 <option value="TX">TX</option>

                                 <option value="UT">UT</option>

                                 <option value="VT">VT</option>

                                 <option value="VI">VI</option>

                                 <option value="VA">VA</option>

                                 <option value="WA">WA</option>

                                 <option value="WV">WV</option>

                                 <option value="WI">WI</option>

                                 <option value="WY">WY</option>
                            </select>
                           </div>
                        </div>
                        <div class="col-md-4 col-xs-4">
                           <input type="text" class="form-control fsc-input zip" id="updatefromzip" name="updatefromzip" maxlength="6" placeholder="Zip">
                        </div>
                     </div>
                  </div>
               </div>
                           
            </div>
            <div class="modal-footer">
                <div class="col-xs-12">
                    <div class="btn-box">
                        <ul>
                            <li><button type="button" id="" class="btn_new_save addopt2_fromtoupdate" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;margin: 0 !important;">Save</button></li>
                            <li><button type="button" class="btn_new_cancel" data-dismiss="modal"  style="border-radius: 7px !important; width:78px !important; height:26px !important; padding:0px !important; margin: 0 !important;">Cancel</button></li>
                        </ul>
                    </div>
                </div>
               
               
            </div>
         </form>
      </div>
   </div>
</div>
<div class="modal fade" id="addContact" tabindex="-1" role="dialog"

            aria-labelledby="exampleModalLabel" aria-hidden="true">

            <div class="modal-dialog" role="document" style=" max-width:600px;">

                <div class="modal-content">

                    <div class="modal-header">

                        <h4 class="modal-title" id="exampleModalLabel">Transfer To </h4>

                        <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">

                            <span aria-hidden="true">&times;</span>

                        </button>
                    </div>

                    <form action="" method="post" id="fromto_ajax" >

                        {{ csrf_field() }}
                        <div class="modal-body">
                            <div class="row">
                                <label for="" class="control-label col-md-3 text-right ws-n">Name :</label>                              
                                <div class="col-md-9">
                                    <div class="row">
                                        <div class="col-lg-3 col-md-3 col-xs-6 fsc-form-col fsc-element-margin">
                                        <select class="form-control fsc-input" id="mins" name="mins">
                                            <option value="">Select</option>
                                            <option value="Mr.">Mr.</option>
                                            <option value="Mrs.">Mrs.</option>
                                            <option value="Miss.">Miss.</option>
                                        </select>
                                        </div>
                                        <div class="col-md-4">
                                        <input type="text" id="first_name" name="first_name" class="form-control"
                                            placeholder="First Name"  style="margin-left: 2px;">
                                        </div>
                                        <div class="col-lg-1 col-md-1 col-xs-12 fsc-element-margin px-0">
                                        <input type="text" class="form-control fsc-input" id="middle_name" maxlength="1" name="middle_name" placeholder="M"> 
                                        </div>
                                        <div class="col-md-4">
                                        <input type="text" id="last_name" name="last_name" class="form-control"
                                            placeholder="Last Name"  style="margin-left: 2px;">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-10">
                                 <label for="" class="control-label col-md-3 text-right ws-n">Address :</label>
                                <div class="col-md-9">                              
                                    <input type="text" id="fromtoaddress" name="address" class="form-control" placeholder="Address"  style="margin-left: 2px;">
                                </div>
                            </div>
                            <div class="row mt-10">
                                <label for="" class="control-label col-md-3 text-right ws-n">City / State / Zip :</label>
                                <div class="col-md-9">                              
                                    <!-- <input type="text" id="fromtoaddress" name="address" class="form-control"
                                    placeholder="Address"  style="margin-left: 2px;"> -->
                                    <div class="row">
                                        <div class="col-md-4 col-xs-6">
                                            <input type="text" class="form-control fsc-input" id="fromcity" name="fromcity" placeholder="City">
                                        </div>
                                        <div class="col-md-4 col-xs-6">
                                            <div class="dropdown" style="margin-top: 1%;">
                                                <select name="stateId" id="stateId" class="form-control fsc-input" >
                                                    <option value="">---Select---</option>

                                                    <option value="AK">AK</option>

                                                    <option value="AS">AS</option>

                                                    <option value="AZ">AZ</option>

                                                    <option value="AR">AR</option>

                                                    <option value="CA">CA</option>

                                                    <option value="CO">CO</option>

                                                    <option value="CT">CT</option>

                                                    <option value="DE">DE</option>

                                                    <option value="DC">DC</option>

                                                    <option value="FM">FM</option>

                                                    <option value="FL">FL</option>

                                                    <option value="GA">GA</option>

                                                    <option value="GU">GU</option>

                                                    <option value="HI">HI</option>

                                                    <option value="ID">ID</option>

                                                    <option value="IL">IL</option>

                                                    <option value="IN">IN</option>

                                                    <option value="IA">IA</option>

                                                    <option value="KS">KS</option>

                                                    <option value="KY">KY</option>

                                                    <option value="LA">LA</option>

                                                    <option value="ME">ME</option>

                                                    <option value="MH">MH</option>

                                                    <option value="MD">MD</option>

                                                    <option value="MA">MA</option>

                                                    <option value="MI">MI</option>

                                                    <option value="MN">MN</option>

                                                    <option value="MS">MS</option>

                                                    <option value="MO">MO</option>

                                                    <option value="MT">MT</option>

                                                    <option value="NE">NE</option>

                                                    <option value="NV">NV</option>

                                                    <option value="NH">NH</option>

                                                    <option value="NJ">NJ</option>

                                                    <option value="NM">NM</option>

                                                    <option value="NY">NY</option>

                                                    <option value="NC">NC</option>

                                                    <option value="ND">ND</option>

                                                    <option value="MP">MP</option>

                                                    <option value="OH">OH</option>

                                                    <option value="OK">OK</option>

                                                    <option value="OR">OR</option>

                                                    <option value="PW">PW</option>

                                                    <option value="PA">PA</option>

                                                    <option value="PR">PR</option>

                                                    <option value="RI">RI</option>

                                                    <option value="SC">SC</option>

                                                    <option value="SD">SD</option>

                                                    <option value="TN">TN</option>

                                                    <option value="TX">TX</option>

                                                    <option value="UT">UT</option>

                                                    <option value="VT">VT</option>

                                                    <option value="VI">VI</option>

                                                    <option value="VA">VA</option>

                                                    <option value="WA">WA</option>

                                                    <option value="WV">WV</option>

                                                    <option value="WI">WI</option>

                                                    <option value="WY">WY</option>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-xs-6">
                                            <input type="text" class="form-control fsc-input zip" id="fromzip" name="fromzip" maxlength="6" placeholder="Zip">
                                        </div>
                                    </div>
                                </div>
                            </div>
              
                        </div>
                        <div class="modal-footer">
                            <div class="col-xs-12">
                                <div class="btn-box">
                                    <ul>
                                        <li><input type="submit" value="Save" class="btn_new_save btn-primary1 " style="margin-right: 20px; padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;margin: 0 !important;"></li>
                                        <li><button type="button" class="btn_new_cancel" data-dismiss="modal" style="border-radius: 7px !important; width:78px !important; height:26px !important; padding:0px !important;margin: 0 !important;">Cancel</button> </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

<div id="mycertipdf" class="modal fade">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <div class="modal-header">

                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>

                <h4 class="modal-title">Share Certificate </h4>

            </div>

            <div class="modal-body">

                <div>

                    <div class="row" style="margin-bottom:10px">

                        <div class="col-md-3">

                            <span class="imgicon"><img src="https://www.financialservicecenter.net/public/images/th1.jpg" alt="img" style="width:50px !important;float:left;margin-right:10px;"></span>

                            <h4>Sample 1</h4>

                        </div>

                        <div class="col-md-3">

                            <span class="imgicon"><img src="https://www.financialservicecenter.net/public/images/th1.jpg" alt="img" style="width:50px !important;float:left;margin-right:10px;"></span>

                            <h4>Sample 2</h4>

                        </div>

                        <div class="col-md-3">

                            <span class="imgicon"><img src="https://www.financialservicecenter.net/public/images/th1.jpg" alt="img" style="width:50px !important;float:left;margin-right:10px;"></span>

                            <h4>Sample 3</h4>

                        </div>

                        <div class="col-md-3">

                            <span class="imgicon"><img src="https://www.financialservicecenter.net/public/images/th1.jpg" alt="img" style="width:50px !important;float:left;margin-right:10px;"></span>

                            <h4>Sample 4</h4>

                        </div>

                    </div>

                    <h1 class="text-center" style="position: absolute;width: 100%;margin-top: 28%;font-size: 30px;">
                        certificate Holder Name</h1>

                    <img src="https://financialservicecenter.net/public/images/share_certi.jpg" class="img-responsive">

                </div>

            </div>

            <div class="modal-footer">

                <a class="btn btn-primary">Print Certificate</a>

                <a class="btn btn-warning">Print Data Only</a>

                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

            </div>

        </div>

    </div>

</div>

<!-----------Work docs contect model start--------------->

<div class="modal fade" id="myworkdocscontentModal" role="dialog">
<div class="modal-dialog" style="width:60%;">
   <!-- Modal content-->
   <div class="modal-content">
      <div class="modal-header">
         <h4 class="modal-title">
         <span class="pull-left">
               </span>
               Docs Preview
                <span class="pull-right" style="margin-right: 15px;">
                  View
               </span></h4>
         <button type="button" class="close" data-dismiss="modal">&times;</button>
    
      </div>
      <div class="modal-body">
         <div class="row">
            <div class="col-md-12 showworkdocscontent">
            </div>

         </div>
      </div>

      <div class="modal-footer m-right">
         <button type="button" class="btn btn-default btn_new_cancel" style=" margin-bottom:0;" data-dismiss="modal">Close</button>
      </div>
   </div>
</div>
</div>

<!-----------Work docs note model start--------------->

<div class="modal fade" id="myworkdocsnoteModal" role="dialog">

<div class="modal-dialog" style="width:60%;">

    <!-- Modal content-->

    <div class="modal-content">

        <div class="modal-header">

        

            <h4 class="modal-title">
            <span class="pull-left">
                </span>
                Docs Note
                <span class="pull-right" style="margin-right: 15px;">
                    View
                </span></h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
            <div class="row">
            <div class="col-md-12 showworkdocsnote">
            </div>
            </div>
        </div>

        <div class="modal-footer">
        <div class="button-box">
            <ul>
                <li>
                    <button type="button" class="btn btn-default btn_new_cancel" style=" margin-bottom:0;padding:0;" data-dismiss="modal">Cancel</button>
                </li>
            </ul>
        </div>
        </div>

    </div>

</div>

</div>

<script>
$(".workdocscontentnote").click(function () {

var ids = $(this).attr('data-id');

$('.showworkdocsnote').html(ids);

$('#myworkdocsnoteModal').modal('show');

});
</script>    
<script>
$('#annually_receiptedit, #editreceipt').on('input change', function() {
        var annualreceipt = $('#annually_receiptedit').val(); // Get the value of the text input
        var editreceipt = $('#editreceipt').is(':checked'); // Get the checked state of the checkbox

        if(editreceipt != ''){
          $('.receipt_annual').hide();
        } else {
          $('.receipt_annual').show();
        }
        if(annualreceipt != ''){
          $('.editreceipt').hide();
        } else {
          $('.editreceipt').show();
        }
    });
    $('#officeredit, #editofficers').on('input change', function() {
        var officer = $('#officeredit').val(); 
        var editofficers = $('#editofficers').is(':checked'); 

        if(editofficers != ''){
          $('.officer_annual').hide();
        } else{
          $('.officer_annual').show();
        }
        if(officer != ''){
          $('.editofficers').hide();
        } else {
          $('.editofficers').show(); 
        }
    });

    $('#licensecopy2, #lic').on('input change', function() {
        var licensecopy2 = $('#licensecopy2').val();
        var lic = $('#lic').is(':checked'); 

        if(lic != ''){
          $('.licensecopy2').hide();
        } else{
          $('.licensecopy2').show();
        }
        if(licensecopy2 != ''){
          $('.lic22').hide();
        } else {
          $('.lic22').show(); 
        }
    });
   </script> 

<script>
$(".workdocscontent").click(function () {
var ids = $(this).attr('data-id');
$('.showworkdocscontent').html('<embed src="{{ URL::asset('public/adminupload/') }}/' + ids + '" width="100%" height="450px">');
/* alert(ids); */
$('#myworkdocscontentModal').modal('show');
});
    $(".workdocscontentsig").click(function () {
$('#myworkdocscontentModalsig').modal('show');
});

$('.getdoctype').on('change', function () {
    $('#full_page_loader').show();
    var getdoctype = $(this).val();

    $('.getaggname').html(getdoctype);
    $.get('{!! URL::to('getaggrementtypedoc') !!}?doctype=' + getdoctype, function (data) {
        $('.getdocdocument').empty();
        $('.getdocdocument').append('<option value="">---Select---</option>');
        
        $.each(data, function (index, subcatobj) {
            $('.getdocdocument').append('<option value="' + subcatobj.id + '">' + subcatobj.name + '</option>');
        });
          alert(subcatobj.name);
        $('#full_page_loader').hide();
    });
});
</script>  
<script>
<?php
$no = DB::table('sharecerti_pno')->value('starting_certi'); 
$shareholders = DB::table('admin_shareholder')
            ->where(function($query) {
                $query->where('agent_position', 'Secretary')
                    ->orWhere('agent_position', 'CEO/CFO/Secretary');
            })
            ->whereNotNull('agent_per')
            ->first();
$shareholderAgr = DB::table('admin_shareholder')
                ->whereNotNull('agent_per')
                ->get();

$sumFormationValues = DB::table('admin_formation')
            ->sum('formation_amount');

?>

var shareholders = <?php echo json_encode($shareholders); ?>;

var shareholderAgr = <?php echo json_encode($shareholderAgr); ?>;

var sumFormationValues = <?php echo json_encode($sumFormationValues); ?>;

$('.getdocdocument, .meetingdate, .docamount, .meetingtime').on('change input', function () {

    $('#full_page_loader').show();
    $('.dashbrd').show();

    var aggrementid = $(".getdocdocument").val();

    if(aggrementid == 2){
    $('.docamounts').show();
    } else {
    $('.docamounts').hide();
    }

    var docamount = $(".docamount").val();

        if(aggrementid == 3){    
        if(shareholders){
        var secretary  = shareholders.agent_fname1 + ' ' + shareholders.agent_lname1;
        } else {
        alert('First you have to add secretary name');
        }
        $('.meetingtime22').show();
        
    } else {
        $('.meetingtime22').hide();
    }

    if(aggrementid == 2 || aggrementid == 3){
    $('.meetingdate22').show();
    } else {
    $('.meetingdate22').hide();
    }


    var meetingdate = $(".meetingdate").val();
    
    var meetingtime = $(".meetingtime").val();

    var formattedMeetingTime = formatTime(meetingtime);

    if (aggrementid == 2) {
    var names = [];
    var pers = [];

    // Iterate through each shareholderAgr record
    shareholderAgr.forEach(function (shareholder) {
            var name = shareholder.agent_fname1 + ' ' + shareholder.agent_lname1;
            var per = shareholder.agent_per;

            names.push(name);
            pers.push(per);
    });

    var allNames = names.join(', ');
    var allPers = pers.join(', ');
    console.log("All Names: " + allNames);
    console.log("All Per: " + allPers);

} else {
   
}

    if (aggrementid != '') {

        $.get('{!!URL::to('getpaggrementdocdata')!!}?aggrementid=' + aggrementid + '&docamount=' + docamount + '&meetingtime=' + formattedMeetingTime + '&meetingdate=' + meetingdate  + '&allPers=' + encodeURIComponent(allPers) + '&allNames=' + allNames + '&sumFormationValues=' + sumFormationValues  + '&secretary=' + secretary, function (data) {

            if (data.doctype == 'content') {

            $('.binddocs').html(data.file);

            $('.binddocs').show();

            $('.showclientpreview').hide();

            }

            else {

            var http = "{{url('public/clientdoc')}}/" + data.file;

            $(".givetoclientpreview").attr("href", http);

            $('.showclientpreview').show();

            $('.showpreviewcss').css('width', '55.333333%');

            $('.binddocs').hide();

            }

            //$('.binddocs').html(data);

            $('#full_page_loader').hide();

        });



    }

    else {

        //$('.binddocs').html('');

    }
}); 

document.getElementById('trans_date11').addEventListener('input', function (e) {
    var input = e.target.value.replace(/\D/g, ''); // Remove non-numeric characters
    var formattedDate = '';
    
    if (input.length > 8) {
        input = input.slice(0, 8); // Ensure only DDMMYYYY format is considered
    }
    
    if (input.length <= 2) {
        formattedDate = input;
    } else if (input.length <= 4) {
        formattedDate = input.slice(0, 2) + '/' + input.slice(2);
    } else if (input.length <= 8) {
        formattedDate = input.slice(0, 2) + '/' + input.slice(2, 4) + '/' + input.slice(4);
    }

    e.target.value = formattedDate;
});
document.getElementById('trans_date').addEventListener('input', function (e) {
    var input = e.target.value.replace(/\D/g, ''); // Remove non-numeric characters
    var formattedDate = '';
    
    if (input.length > 8) {
        input = input.slice(0, 8); // Ensure only DDMMYYYY format is considered
    }
    
    if (input.length <= 2) {
        formattedDate = input;
    } else if (input.length <= 4) {
        formattedDate = input.slice(0, 2) + '/' + input.slice(2);
    } else if (input.length <= 8) {
        formattedDate = input.slice(0, 2) + '/' + input.slice(2, 4) + '/' + input.slice(4);
    }

    e.target.value = formattedDate;
});

document.getElementById('addpaid_date').addEventListener('input', function (e) {
    var input = e.target.value.replace(/\D/g, ''); // Remove non-numeric characters
    var formattedDate = '';

    if (input.length > 8) {
        input = input.slice(0, 8); // Ensure only MMDDYYYY format is considered
    }

    if (input.length <= 2) {
        formattedDate = input;
    } else if (input.length <= 4) {
        formattedDate = input.slice(0, 2) + '/' + input.slice(2);
    } else if (input.length <= 8) {
        formattedDate = input.slice(0, 2) + '/' + input.slice(2, 4) + '/' + input.slice(4);
    }

    e.target.value = formattedDate;

    // Check if the input date is after today's date
    if (input.length === 8) { // Ensure the input is in MMDDYYYY format
        var month = parseInt(input.slice(0, 2), 10) - 1; // Months are zero-indexed
        var day = parseInt(input.slice(2, 4), 10);
        var year = parseInt(input.slice(4, 8), 10);

        var inputDate = new Date(year, month, day);
        var today = new Date();
        today.setHours(0, 0, 0, 0); // Reset today's time

        // If the input date is after today, reset the input
        if (inputDate > today) {
            e.target.value = '';
            alert("PaidDate cannot be in the future.");
        }
    }
});

document.getElementById('paid_date').addEventListener('input', function (e) {
    var input = e.target.value.replace(/\D/g, ''); // Remove non-numeric characters
    var formattedDate = '';

    if (input.length > 8) {
        input = input.slice(0, 8); // Ensure only MMDDYYYY format is considered
    }

    if (input.length <= 2) {
        formattedDate = input;
    } else if (input.length <= 4) {
        formattedDate = input.slice(0, 2) + '/' + input.slice(2);
    } else if (input.length <= 8) {
        formattedDate = input.slice(0, 2) + '/' + input.slice(2, 4) + '/' + input.slice(4);
    }

    e.target.value = formattedDate;

    // Check if the input date is after today's date
    if (input.length === 8) { // Ensure the input is in MMDDYYYY format
        var month = parseInt(input.slice(0, 2), 10) - 1; // Months are zero-indexed
        var day = parseInt(input.slice(2, 4), 10);
        var year = parseInt(input.slice(4, 8), 10);

        var inputDate = new Date(year, month, day);
        var today = new Date();
        today.setHours(0, 0, 0, 0); // Reset today's time

        // If the input date is after today, reset the input
        if (inputDate > today) {
            e.target.value = '';
            alert("PaidDate cannot be in the future.");
        }
    }
});


document.getElementById('meetingdate').addEventListener('input', function (e) {
            var input = e.target.value.replace(/\D/g, ''); // Remove non-numeric characters
            var formattedDate = '';
            
            if (input.length > 8) {
                input = input.slice(0, 8); // Ensure only DDMMYYYY format is considered
            }
            
            if (input.length <= 2) {
                formattedDate = input;
            } else if (input.length <= 4) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2);
            } else if (input.length <= 8) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2, 4) + '/' + input.slice(4);
            }

            e.target.value = formattedDate;
        });

   function formatTime(inputTime) {
    var input = inputTime.replace(/\D/g, ''); // Remove non-numeric characters
    var formattedTime = '';

    if (input.length > 4) {
        input = input.slice(0, 4); // Ensure only HHMM format is considered
    }

    if (input.length <= 2) {
        formattedTime = input;
    } else if (input.length <= 4) {
        formattedTime = input.slice(0, 2) + ':' + input.slice(2);
    }

    // Add AM/PM indication
    if (formattedTime.length >= 5) {
        var hours = parseInt(formattedTime.slice(0, 2));
        var ampm = hours >= 12 ? 'pm' : 'am';
        hours = hours % 12 || 12; // Handle midnight (0 hours)
        formattedTime = hours + formattedTime.slice(2) + ' ' + ampm;
    }

    return formattedTime;
}

// Event listener for input time
document.getElementById('meetingtime').addEventListener('input', function (e) {
    e.target.value = formatTime(e.target.value);
});
</script>
<script>
$('.addnewagreementnew').click(function () {
    
});
    
$('.agreementsviews').click(function () {
    var shareid = $(this).data('id');
$.ajax({
    type: 'POST',
    url: "{{ route('getpagreementsviews') }}",
    data: {_token: '{{ csrf_token() }}', 'shareid': shareid },
    success: function (data) {
        
    // $('#mycertiagreement').show();
    $('#newagreeshare').val(shareid);
    $('.agreementlist').html(data['alldetails']);
    }

});

});
   </script> 
<script>



    $(".minutesAdd").click(function() {
        var ids = $(this).attr('data-id');
        $("#idkl").val(ids);
        $('#myModalMinutes').modal('show');
        //console.log(ids);           
        $.get('{!!URL::to('getMinutesdata ')!!}?minutesid=' + ids,
            function(data) {
                console.log(data);
                if (data == "") {} else {
                    $('#id').val(data.id);
                    $('#admin_id').val(data.admin_id);
                    $('#minutesname').val(data.minutesname);
                    $('#minutestype').val(data.minutestype);
                    $('#admindocument22').html(data.admindocument);
                }
            });
    });
    $('.getminutes').on('change', function () {

$('#full_page_loader').show();

var getminutes = $('.getminutes').val();

$('.getname').html(getminutes);

$.get('{!!URL::to('getaggrementminutes')!!}?minutestype=' + getminutes, function (data) {

    $('.getdocminutes').empty();

    $('.getdocminutes').append('<option value="">---Select---</option>');

    $.each(data, function (index, subcatobj) {

        $('.getdocminutes').append('<option value="' + subcatobj.id + '">' + subcatobj.name + '</option>');

    })

    $('#full_page_loader').hide();

});



});

<?php
$no = DB::table('sharecerti_pno')->value('starting_certi'); 
?>
         $('.getdoctransfer, .trans_from, .trans_to, .opendate, .trans_shares_name, .trans_shares, .purchase_price, .total_price').on('change input', function () {

               // $('#full_page_loader').show();
               var transfer_id = $(".getdoctransfer").val();

               var trans_from = $(".trans_from").val();

               var trans_to = $(".trans_to").val();

               var opendate = $(".opendate").val();
               function formatDate(dateString) {
               var months = ['January', 'February', 'March', 'April', 'May', 'June', 
                              'July', 'August', 'September', 'October', 'November', 'December'];

               var parts = dateString.split('/');
               var month = parseInt(parts[0], 10);
               var day = parseInt(parts[1], 10);
               var year = parseInt(parts[2], 10);

               // Create Date object
               var date = new Date(year, month - 1, day); // Month is 0-based in JavaScript Date object

               // Format the date
               var formattedDate = months[date.getMonth()] + ' ' + day + ', ' + year;

               return formattedDate;
            }

            // Example usage
            var formattedDate = formatDate(opendate);

               var trans_shares = $(".trans_shares").val();

               var trans_no = <?php echo json_encode($no ?? ''); ?>; 
            
               var purchase_price = $(".purchase_price").val();

               var trans_shares_name = $(".trans_shares_name").val();

               var total_price = $(".total_price").val();

               function numberToWords(number) {
        var words = ['', 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine'];
        var teens = ['eleven', 'twelve', 'thirteen', 'fourteen', 'fifteen', 'sixteen', 'seventeen', 'eighteen', 'nineteen'];
        var tens = ['', '', 'twenty', 'thirty', 'forty', 'fifty', 'sixty', 'seventy', 'eighty', 'ninety'];

        if (number === 0) {
            return 'zero';
        }

        var wordsArray = [];

        if (number >= 100) {
            wordsArray.push(words[Math.floor(number / 100)] + ' hundred');
            number %= 100;
        }

        if (number >= 20) {
            wordsArray.push(tens[Math.floor(number / 10)]);
            number %= 10;
        }

        if (number > 0 && number < 10) {
            wordsArray.push(words[number]);
        } else if (number >= 11 && number <= 19) {
            wordsArray.push(teens[number - 11]);
        }

        return wordsArray.join(' ');
    }

    // Example usage
    var trans_shares_in_words = numberToWords(parseFloat(trans_shares));

               if (transfer_id != '') {

                  $.get('{!!URL::to('pgettransferdata')!!}?transfer_id=' + transfer_id + '&trans_from=' + trans_from + '&trans_no=' + trans_no + '&trans_to=' + trans_to + '&opendate=' + formattedDate + '&trans_shares=' + trans_shares + '&purchase_price=' + purchase_price + '&total_price=' + total_price + '&trans_shares_in_words=' + trans_shares_in_words+ '&trans_shares_name=' + encodeURIComponent(trans_shares_name), function (data) {

                     if (data.doctype == 'content') {

                        $('.binddocs2222').html(data.file);

                      //  $('.binddocs2222').hide();

                        $('.showclientpreview2222').show();

                     // $('.showpreviewcss2222').css('width', '41.66666667%');

                     }

                     else {

                        var http = "{{url('public/clientdoc')}}/" + data.file;

                        $(".givetoclientpreview2222").attr("href", http);

                        $('.showclientpreview2222').show();

                        // $('.showpreviewcss2222').css('width', '55.333333%');

                        // $('.binddocs2222').hide();

                     }

                     //$('.binddocs').html(data);

                     $('#full_page_loader').hide();

                  });



               }

               else {

                  //$('.binddocs').html('');

               }

               


            });

            $('.givetoclientpreview2222').on('click', function(e) {
               e.preventDefault(); // Prevent the default behavior of the link
               $('.binddocs2222').show(); 
            });
$('.getdocminutes').on('change', function () {

$('#full_page_loader').show();

var aggrement_id = $(".getdocminutes").val();

if (aggrement_id != '') {

    $.get('{!!URL::to('getpaggrementmindata')!!}?aggrement_id=' + aggrement_id, function (data) {

        if (data.doctype == 'content') {

        $('.binddocs22').html(data.file);

        $('.binddocs22').show();

        $('.showclientpreview22').hide();

        }

        else {

        var http = "{{url('public/clientdoc')}}/" + data.file;
        
        $(".givetoclientpreview22").attr("href", http);

        $('.showclientpreview22').show();

        $('.binddocs22').hide();

        }

        //$('.binddocs').html(data);

        $('#full_page_loader').hide();

    });



}

else {

    //$('.binddocs').html('');

}


});  
</script>
<script>
    $(document).ready(function()

        {
            var num = '<?php echo Auth::user()->id; ?>';
            $.get('{!!URL::to('getAdmincertificate')!!}?id=' + num,
                function(data) {
                    $.each(data, function(index, subcatobj) {
                        $('#certi_label').html('<a target="_blank" href="https://financialservicecenter.net/public/adminupload/' + subcatobj.soscertificate + '">' + subcatobj.soscertificate + '</a>');
                    });
                });
            $.get('{!!URL::to('getAdminaoi')!!}?id=' + num,
                function(data) {
                    $.each(data, function(index, subcatobj) {
                        $('#Adminaoi_label').html('<a target="_blank" href="https://financialservicecenter.net/public/adminupload/' + subcatobj.sosaoi + '">' + subcatobj.sosaoi + '</a>');
                    });
                });
        });
</script>

<script>
    $(document).on('click', '#add_certi', function() {
        // Append a new row to the table body
        $(".addsharecerti").append('<tr>' +
            '<td><input type="text" name="certi_no[]" class="form-control"></td>' +
            '<td><input type="text" name="holder_name[]" class="form-control"></td>' +
            '<td><input type="text" name="no_of_share[]" class="form-control"></td>' +
            '<td><input type="text" name="effective_date[]" class="form-control opendate"></td>' +
            '<td><input type="text" name="amount[]" class="form-control"></td>' +
            '<td>' +
            '<input type="checkbox" name="void[]" class="form-check-input" id="myCheck1"> ' +
            '<label class="fsc-form-label" for="myCheck1" style="margin:0px;vertical-align:middle;"></label>' +
            '</td>' +
            '<td style="text-align:center;">' +
            '<a class="btn-action btn-view-edit" data-toggle="modal" data-target="#mycertipdf"><i class="fa fa-print"></i></a>' +
            '<a class="btn-action btn-delete"><i class="fa fa-trash remCerti"></i></a>' +
            '</td>' +
            '</tr>');

    $(".opendate").datepicker({

        todayBtn:  1,

        autoclose: true,

        format: "mm/dd/yyyy",

    }).on('changeDate', function (selected) {

        var minDate = new Date(selected.date.valueOf());

        $('.closedate').datepicker('setStartDate', minDate);

    });
    });

    $(".addsharecerti").on('click', '.remCerti', function() {

        $(this).parent().parent().parent().remove();

    });

    
</script>

<script>
		$('.trans_no').keyup(function(e) {
		$('.purchase_estimate_date-asterisktrans_no').hide();
	});
		$('#trans_date11').change(function(e) {
		$('.purchase_estimate_date-asterisktrans_date11').hide();
	});
	$('.trans_from').change(function(e) {
		$('.purchase_estimate_date-asterisktrans_from').hide();
	});
		$('#trans_sharetrans').change(function(e) {
		$('.purchase_estimate_date-asterisktrans_sharetrans').hide();   
	});

   $('#trans_toname').change(function(e) {
		$('.purchase_estimate_date-asterisktrans_toname').hide();
	});

    $('#trans_shares').keyup(function(e) {
		$('.purchase_estimate_date-asterisktrans_shares').hide();
	});
</script>
<script>
    $('.transtypeAdd').click(function() {
        var id = $(this).data('id');
        var transno = $(this).closest('tr').find('.admintrans_no').text();
        var trans_date = $(this).closest('tr').find('.admintrans_date').text();
        var trans_from = $(this).closest('tr').find('.admintrans_from').text();
        var trans_to = $(this).closest('tr').find('.admintrans_to').text();
        var trans_shares = $(this).closest('tr').find('.admintrans_shares').text();
        var purchase_price = $(this).closest('tr').find('.adminpurchase_price').text();


        // Update form action
        var actionUrl = "{{ route('updatetranstype', ':id') }}".replace(':id', id);
        $('#transtypeForm').attr('action', actionUrl);

        $('#myModalTranstype').modal('show');
    });
    </script>

    <script>
    $(".transtypeAdd").click(function() {
        var ids = $(this).attr('data-id');
        $("#idkl").val(ids);
        $('#myModalTranstype').modal('show');
        //console.log(ids);           
        $.get('{!!URL::to('gettranstypedata')!!}?transtypeid=' + ids,
            function(data) {
                console.log(data);
                if (data == "") {} else {
                    $('#trans_id').val(data.id);
                    $('#trans_no').val(data.admintrans_no);
                    $('#transtype').val(data.admintranstype);
                    $('#trans_date').val(data.admintrans_date);
                    $('#trans_from').val(data.admintrans_from);
                    $('#trans_shares_name22').val(data.admintrans_shares_name);
                    $('#trans_shares22').val(data.admintrans_shares);
                    $('#trans_to').val(data.admintrans_to);
                    $('#purchase_price').val(data.adminpurchase_price); 
                    $('#total_price').val(data.admintotal_price);
                    $('#total_position').val(data.admin_position);

                }
            });
    });
    </script>

    <script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.2/dist/additional-methods.js"></script>

    <script>
             $( document ).ready(function() {
    $('#bankname_banking').on('change', function () {
  
      var id = $('#bankname_banking option:selected').attr('data-id');
      $('#bank_id').val(id);
            
            $.get('{!!URL::to('getbankcodenew')!!}?id='+id, function(data)
            {  
                $.each(data, function(index, subcatobj)
                {
                  $('#bankfourdigit').val(subcatobj.fourdigit);
                  var st_enddate = subcatobj.bankenddate;
                    // var myCurrentDate=new Date(st_enddate);
                    var myFutureDate=new Date(st_enddate);
                    myFutureDate.setDate(myFutureDate.getDate()+ 1);//myFutureDate is now 1
                    var stenddate  = myFutureDate,
                    yr      = stenddate.getFullYear(),
                    month   = stenddate.getMonth()+1,
                    day     = stenddate.getDate(),
                    new_stenddate = month + '/' + day + '/' + yr;
                    if(subcatobj.bankenddate)
                    {
                        $('#StartDate').addClass('readonly');
                        $('#StartDate').val(new_stenddate);
                        var aa = subcatobj.bankenddate;
                        var arr = aa.split("/");
                        var date = new Date(arr[0]+"-"+arr[1]+"-"+arr[2]);
                        var yy = date.setMonth(date.getMonth()+1);
                        var d = date.getDate();
                        var m = date.getMonth() + 1;
                        var y = date.getFullYear();
                        var id4='/';
                        var makedate=m+id4+d+id4+y;
                        $("#EndDate").val(makedate);
                        $('#EndDate').addClass('readonly');
                    }
                    else
                    {
                        $("#StartDate").val('');
                        $("#EndDate").val('');
                        $('#StartDate').attr('readonly',false);
                        $('#EndDate').attr('readonly',false);
                }
                $('#bank_beginnigbalance').val(subcatobj.bank_endingbalance);
                if(subcatobj.bank_beginnigbalance)
                {
                    $('#bank_beginnigbalance').attr('readonly',true);
                }
                else
                {
                    $('#bank_beginnigbalance').attr('readonly',false);
                }
                $('#banknick_name').val(subcatobj.nick_name);
            })
            });
        });
});
        $(".opendate").datepicker({
       autoclose: true,
       format: "mm/dd/yyyy",
   });  

    $(".datepicker").datepicker({
       autoclose: true,
       format: "mm/dd/yyyy",
   });  
  $(".fillingdate").datepicker({
       autoclose: true,
       format: "mm/dd/yyyy",
   });  
    $("#state_tax_duedate").datepicker({
       autoclose: true,
       format: "mm/dd/yyyy",
   });
      $(".state_fillingdate").datepicker({
       autoclose: true,
       format: "mm/dd/yyyy",
   }); 
    
  
 $(".passingTaxation").click(function () 
    {
        var taxationid = $(this).attr('data-id');
        $("#idfedtax").val(taxationid);
        $('#myModal_editfederalincomerecord').modal('show');
        var urlopen='https://domyinsurance.com/live/public/adminupload/';
        $.get('{!!URL::to('getAdmintaxtiondata')!!}?taxationid='+taxationid, function(data)
        {  
             ;
                if(data == "")
                {
                }
                else
                {
                     $('.federal_tax_option').html('Edit');
                    var federal_tax_duedate = data.federal_tax_duedate;
                    var date    = new Date(federal_tax_duedate),
                    yr      = date.getFullYear(),
                    month   = date.getMonth()+1,
                    day     = date.getDate(),
                    newdateof_federal_tax_duedate = month + '/' + day + '/' + yr;
                    var fillingdate = data.fillingdate;
                    var filling_date    = new Date(fillingdate),
                    yr      = filling_date.getFullYear(),
                    month   = filling_date.getMonth()+1,
                    day     = filling_date.getDate(),
                    newfilling_date = month + '/' + day + '/' + yr;
                    $("#filling_type11").val(data.filling_type); 
                    $("#filling_year11").val(data.filling_year); 
                    $('#taxationform_no11').val(data.taxationform_no);
                    $("#federal_tax_duedate11").val(newdateof_federal_tax_duedate); 
                    $("#federal_filling_method11").val(data.federal_filling_method); 
                    $("#fillingdate11").val(newfilling_date); 
                    $('#federalpayment_amount11').val(data.federalpayment_amount);
                    var value = data.federal_filling_method;
                      if (value == 'E-File') {
                        $('#efile_status11').show();
                        $('#paperfile_status11').hide();
                        $('#filing_status_efile11').val(data.filing_status);
                      }
                      if (value == 'Paperfile') {
                        $('#efile_status11').hide();
                        $('#paperfile_status11').show();
                        $('#filing_status11').val(data.filing_status);
                      }
                      $('#edit_taxfilediv').show();
                      $('#upload_new_file').hide();
                      $('#fed_taxfile_2').val(data.federal_taxfile);
                     $('#federal_tax_note11').val(data.federal_tax_note);
                    if (data.federal_taxfile != '') {
                         $('#uploaded_taxfile').html('<a target=”_blank” data-toggle="modal" num="'+data.federal_taxfile+'" class="btn btn-info btn3d Certificate-btn btn3d btn-info Certificate-btn Pro-btn" href="'+urlopen+data.federal_taxfile+'" style="margin-top: 3px;text-overflow: ellipsis;overflow: hidden;">'+data.federal_taxfile+'</a>');
                    }
                    else{
                        $('#uploaded_taxfile').html('<a class="btn btn-info btn3d Certificate-btn btn3d btn-info Certificate-btn Pro-btn" style="margin-top: 3px;text-overflow: ellipsis;overflow: hidden;">No file uploaded</a>');
                    }
                }
            });
    });          

$(document).ready(function(){
          $("input[name='tax_type']").on("click", function() {
           
                var value=$(this).val();
              
                if(value=='both'){
                    $('#state_taxationform').show();
                    $('#federal_taxform').show();
                    $('.saves').show();
                }
                if(value=="federal"){
                    $('#state_taxationform').hide();
                    $('#federal_taxform').show();
                    $('.saves').show();
                    $('#filling_type').attr('required',true);
                    $('.fillingdate').attr('required',true);
                    $('.state_fillingdate').attr('required',false);
                    $('#state_filling_type').attr('required',false);
                    $('#federal_filling_method').attr('required',true);
                }
                if(value=="state"){
                    var original_federal_tax = '<?php echo count($federaloriginaltax_year) ?>';
                    if(original_federal_tax==0){
                        alert('Please Fill Up Original Federal tax');
                         $('#states').prop('checked', false);
                    }
                    else{
                    $('#federal_taxform').hide();
                    $('#state_taxationform').show();
                    $('.saves').show();
                    $('#state_filling_type').attr('required',true);
                    $('#filling_type').attr('required',false);
                    $('.fillingdate').attr('required',false);
                    $('.state_fillingdate').attr('required',true);
                    $('#federal_filling_method').attr('required',false);
                    $('#filing_status_efile').attr('required',false);
                    $('#filing_status').attr('required',false);
                    }
                }
            });
    });

    $('#filling_type').on('change', function () {

    var value = this.value;
    var tax_type = $('#tax_type').val();
      $('#state_filling_type').val(value);
    if (value=='Amendment') {
         <?php 
         if ((isset(Auth::user()->due_date) &&  Auth::user()->due_date!='')) {
            $due_date = date('m/d/Y',strtotime(Auth::user()->due_date));
        }
       else{
        $due_date = '';
    }
     if ((isset(Auth::user()->due_date_2) &&  Auth::user()->due_date_2!='')) {
            $due_date2 = date('m/d/Y',strtotime(Auth::user()->due_date_2));
        }
       else{
       $due_date2 = '';
    }
    ?>
        $('#taxationform_no').val('{{Auth::user()->type_form}}');
        $('#state_taxationform_no').val('{{Auth::user()->type_form_file2}}');
        $('#federal_tax_duedate').val('<?php echo $due_date ?>');
        $('#state_tax_duedate').val('<?php echo $due_date2 ?>');
        $('#filling_year_amendment').show();
        $('#filling_year').hide();
        $('#filling_year').attr('required',false);
        $('#filling_year_amendment').attr('required',true);
        $('#state_filling_year_amendment').show();
        $('#state_filling_year').hide();
        $('.state_fillingdate').attr('required',false);
        $('#extension_both_tax').val('');
    }
    if (value=='Extension') {
         <?php 
         if ((isset(Auth::user()->extension_due_date) &&  Auth::user()->extension_due_date!=''  &&  Auth::user()->extension_due_date!='1969-12-31'  &&  Auth::user()->extension_due_date!='0000-00-00')) {
             $extension_due_date = date('m/d/Y',strtotime(Auth::user()->extension_due_date));
         }
       else{
       $extension_due_date = '';
         }
        if ((isset(Auth::user()->extension_due_date2) &&  Auth::user()->extension_due_date2!=''  &&  Auth::user()->extension_due_date2!='1969-12-31'  &&  Auth::user()->extension_due_date2!='0000-00-00')) {
        $extension_due_date2 = date('m/d/Y',strtotime(Auth::user()->extension_due_date2));
         }
           else{
               $extension_due_date2 = '';
           }
    ?>
        $('#filling_year_amendment').hide();
         $('#filling_year').attr('required',true);
        $('#filling_year_amendment').attr('required',false);
        $('#filling_year').show();
        $('#state_filling_year_amendment').hide();
        $('#state_filling_year').show();
        $('#state_filling_year_amendment').attr('required',false);
        $('#state_filling_year').attr('required',true);
        $('.state_fillingdate').attr('required',true);
        $('#federal_tax_duedate').val('<?php echo $extension_due_date ?>');
        $('#taxationform_no').val('Form-7004');
        $('#state_taxationform_no').val('Form-7004');
        $('#state_tax_duedate').val('<?php echo $extension_due_date2?>');
        $('#state_taxationform').show();
        $('#extension_both_tax').val('both_extension');
    }
    if (value=='Original'){
       $('#filling_year_amendment').hide();
        $('#filling_year').show();
        $('#state_filling_year_amendment').hide();
        $('#state_filling_year').show();
        $('#filling_year').attr('required',true);
        $('#filling_year_amendment').attr('required',false);
        $('#state_filling_year_amendment').attr('required',false);
        $('#state_filling_year').attr('required',false);
         <?php 
         if ((isset(Auth::user()->due_date) &&  Auth::user()->due_date!='')) {
            $due_date = date('m/d/Y',strtotime(Auth::user()->due_date));
        }
       else{
        $due_date = '';
    }
     if ((isset(Auth::user()->due_date_2) &&  Auth::user()->due_date_2!='')) {
            $due_date2 = date('m/d/Y',strtotime(Auth::user()->due_date_2));
        }
       else{
       $due_date2 = '';
    }
    $typeofcorp1 = Auth::user()->typeofcorp1;
    ?>
        $('#federal_tax_duedate').val('<?php echo $due_date ?>');
        $('#state_tax_duedate').val('<?php echo $due_date2 ?>');
        $('#taxationform_no').val('{{Auth::user()->type_form}}');
        $('#state_taxationform_no').val('{{Auth::user()->type_form_file2}}');
        $('#state_taxationform').hide();
        $('#extension_both_tax').val('');
        $('.state_fillingdate').attr('required',false);
    }
});  
        $(document).ready(function() {
            $('#addnote1').click(function(){
                var adminnotes = $('#adminnotes').val();
                var token = "{{ csrf_token() }}";
                if (adminnotes==null || adminnotes=='')
                {
                    alert("Please Fill All Required Field");
                    return false;
                }else{
                     $.ajax({
                        url:  "{{ route('addWorkstatusNotes') }}",
                                type: 'post',
                                data: {
                                    _token:token,
                                        notes: adminnotes,
                                },
                                dataType: "json",
                                success: function(response){
                                $('#adminNote').modal('hide');
                             //                    console.log(response);return;
                                if (response['data'] === true){
                                    $('.recordNoteUpdate').text(response['message']).show().fadeOut(5000);
                                    $("#addNoteTable").load(" #addNoteTable");
                                }

                                }
                        });
                    }
               
                });
        });
        $("#renew_for_year").on('change',function(){
            console.log($(this).val());
            var selected_year = $(this).val();
            var pending_year = "{{$last_renew_year}}";
            console.log(pending_year);
            if(selected_year == 1){
                $("#renew_year").val(pending_year);
                $("#renew_amount").val('50');
            }else if(selected_year == 2){
                var pending_two_year = pending_year+',';
                for(var i=0; i<1; i++){
                    pending_two_year += parseInt(pending_year)+1+','; 
                    pending_year = parseInt(pending_year)+1;                 
                }
                pending_two_year = pending_two_year.substring(0,pending_two_year.length-1) //remove last character (,)
                console.log(pending_two_year)
                $("#renew_year").val(pending_two_year);
                $("#renew_amount").val('100');
            }else if(selected_year == 3){
                var pending_three_year = pending_year+',';
                for(var i=0; i<2; i++){
                    pending_three_year += parseInt(pending_year)+1+',';   
                    pending_year = parseInt(pending_year)+1;
                }
                pending_three_year = pending_three_year.substring(0,pending_three_year.length-1) //remove last character (,)
                console.log(pending_three_year)
                $("#renew_year").val(pending_three_year);
                $("#renew_amount").val('150');
            }
            $("#renew_amount").val(parseFloat($("#renew_amount").val()).toFixed(2));
        });
        $('#paid_amount').change(function(){
            $(this).val(parseFloat($(this).val()).toFixed(2));
        });
        $(document).ready(function() {
            /* $('#corporation_renew_records').validate({ // initialize the plugin
                 rules: {
                    annually_receipt: {
                        extension: "pdf",
                        maxsize: 2000000,
                    },
                    officer: {
                        extension: "pdf",
                        maxsize: 2000000,
                    },
                }, 
                messages: {
                    annually_receipt: {
                        extension: "File Format must be PDF.",
                        maxsize:" Please choose Image less than 2MB",
                    },
                    officer: {
                        extension: "File Format must be PDF.",
                        maxsize:" Please choose Image less than 2MB",
                    },
                   
                },
            }); */

            $(".openCertiModel").on('click',function(){
                var num = $(this).attr("num"); 
                var certi_file_name = num;
                $('.col1').html('Document');
                $('#myModalviews').modal({show:true});
                var certi_url = '{{URL::asset('public/adminupload/')}}/'+certi_file_name;
                console.log(certi_url);
                $("#myModalviews > .modal-dialog > .modal-content > .modal-body").css({"width":'100%',"height":'500px'});
                $("#myModalviews > .modal-dialog").css({"width":'100%',"height":'500px'});
                $('#viewmodel').html('<embed src="'+certi_url+'" width="100%" height="900px">');
            });
        });

        $("#headingtwo .glyphicon-plus").on('click', function(event) {
            $("#headingtwo .glyphicon-plus").hide();
            $("#headingtwo .glyphicon-minus").show();
        });

        $("#headingtwo .glyphicon-minus").on('click', function(event) {
            $("#headingtwo .glyphicon-minus").hide();
            $("#headingtwo .glyphicon-plus").show();
        });

        $("#headingthree .glyphicon-plus").on('click', function(event) {
            $("#headingthree .glyphicon-plus").hide();
            $("#headingthree .glyphicon-minus").show();
            $("#collapse1").css("display:block !important;");
        });

        $("#headingthree .glyphicon-minus").on('click', function(event) {
            $("#headingthree .glyphicon-minus").hide();
            $("#headingthree .glyphicon-plus").show();
            $("#collapse1").css("display:none !important;");
        });
        $("#subtab8primary").on('click', function(event) {
          
            $('#subtab8primary1').show();
            $('#subtab9primary1').hide();
            $('#avtiveremove1').addClass('active');
            $('#avtiveremove2').removeClass('active');

        });
        $("#subtab9primary").on('click', function(event) {
          
            $('#subtab8primary1').hide();
            $('#subtab9primary1').show();
            $('#avtiveremove2').addClass('active');
            $('#avtiveremove1').removeClass('active');
        });
        $("#AddLicenseRecord").on('click', function(event) {
            $('#myModalbusinesspopup').modal('show');
        });
   
$('#sampleTableCountrybank').DataTable( {
    dom: 'Bfrtlip',
                "columnDefs": [{
                    "searchable": true,
                    "orderable": true,
                    "targets": 0
                }],
                "order": [[0, 'asc']],
                
                buttons: [{
                extend: 'excelHtml5',
                text: '<img src="https://domyinsurance.com/live/public/admincss/img/icon_xlsx.png">',
                titleAttr: 'Excel',
                exportOptions: {
                    columns: "thead th:not(.noExport)"
                }
            },
            {
                extend: 'csvHtml5',
                text: '<img src="https://domyinsurance.com/live/public/admincss/img/icon_csv.png">',
                titleAttr: 'CSV',
                exportOptions: {
                    columns: "thead th:not(.noExport)"
                }
            },
            {
                extend: 'pdfHtml5',
                text: '<img src="https://domyinsurance.com/live/public/admincss/img/icon_pdf.png">',
                titleAttr: 'PDF',
                exportOptions: {
                    columns: "thead th:not(.noExport)"
                }
            },
            {
                extend: 'print',
                text: '<img src="https://domyinsurance.com/live/public/admincss/img/icon_print.png">',
                titleAttr: 'Print',
                exportOptions: {
                    columns: "thead th:not(.noExport)"
                }
            }
        ],
    } );

    $('#sampleTableCountry2').DataTable( {
    dom: 'frtlip',
                "columnDefs": [{
                    "searchable": true,
                    "orderable": true,
                    "targets": 0
                }],
                "order": [[0, 'asc']],
                
                buttons: [{
                extend: 'excelHtml5',
                text: '<img src="https://domyinsurance.com/live/public/admincss/img/icon_xlsx.png">',
                titleAttr: 'Excel',
                exportOptions: {
                    columns: "thead th:not(.noExport)"
                }
            },
            {
                extend: 'csvHtml5',
                text: '<img src="https://domyinsurance.com/live/public/admincss/img/icon_csv.png">',
                titleAttr: 'CSV',
                exportOptions: {
                    columns: "thead th:not(.noExport)"
                }
            },
            {
                extend: 'pdfHtml5',
                text: '<img src="https://domyinsurance.com/live/public/admincss/img/icon_pdf.png">',
                titleAttr: 'PDF',
                exportOptions: {
                    columns: "thead th:not(.noExport)"
                }
            },
            {
                extend: 'print',
                text: '<img src="https://domyinsurance.com/live/public/admincss/img/icon_print.png">',
                titleAttr: 'Print',
                exportOptions: {
                    columns: "thead th:not(.noExport)"
                }
            }
        ],
    } );

    $('#sampleTableCountry1').DataTable( {
    dom: 'Bfrtlip',
                "columnDefs": [{
                    "searchable": true,
                    "orderable": true,
                    "targets": 0
                }],
                "order": [[0, 'asc']],
                
                buttons: [{
                extend: 'excelHtml5',
                text: '<img src="https://domyinsurance.com/live/public/admincss/img/icon_xlsx.png">',
                titleAttr: 'Excel',
                exportOptions: {
                    columns: "thead th:not(.noExport)"
                }
            },
            {
                extend: 'csvHtml5',
                text: '<img src="https://domyinsurance.com/live/public/admincss/img/icon_csv.png">',
                titleAttr: 'CSV',
                exportOptions: {
                    columns: "thead th:not(.noExport)"
                }
            },
            {
                extend: 'pdfHtml5',
                text: '<img src="https://domyinsurance.com/live/public/admincss/img/icon_pdf.png">',
                titleAttr: 'PDF',
                exportOptions: {
                    columns: "thead th:not(.noExport)"
                }
            },
            {
                extend: 'print',
                text: '<img src="https://domyinsurance.com/live/public/admincss/img/icon_print.png">',
                titleAttr: 'Print',
                exportOptions: {
                    columns: "thead th:not(.noExport)"
                }
            }
        ],
    } );

    $('#sampleTableCountrynote').DataTable( {
    dom: 'Bfrtlip',
                "columnDefs": [{
                    "searchable": true,
                    "orderable": true,
                    "targets": 0
                }],
                "order": [[0, 'asc']],
                
                buttons: [{
                extend: 'excelHtml5',
                text: '<img src="https://domyinsurance.com/live/public/admincss/img/icon_xlsx.png">',
                titleAttr: 'Excel',
                exportOptions: {
                    columns: "thead th:not(.noExport)"
                }
            },
            {
                extend: 'csvHtml5',
                text: '<img src="https://domyinsurance.com/live/public/admincss/img/icon_csv.png">',
                titleAttr: 'CSV',
                exportOptions: {
                    columns: "thead th:not(.noExport)"
                }
            },
            {
                extend: 'pdfHtml5',
                text: '<img src="https://domyinsurance.com/live/public/admincss/img/icon_pdf.png">',
                titleAttr: 'PDF',
                exportOptions: {
                    columns: "thead th:not(.noExport)"
                }
            },
            {
                extend: 'print',
                text: '<img src="https://domyinsurance.com/live/public/admincss/img/icon_print.png">',
                titleAttr: 'Print',
                exportOptions: {
                    columns: "thead th:not(.noExport)"
                }
            }
        ],
    } );
    
/* $('#sampleTableCountrynote').DataTable( {
        dom: 'lBfrtip',
        "sDom": '<"top"fB>rt<"bottom"lip><"clear">',
        "oLanguage": { "sSearch": "Search" },
          "bDestroy": true,
        lengthChange: true
        
    } ); */

   $(".bankingaddclick").click(function () {
            $('#add_corporation_renewalbank').modal('show');
        });
 $(".passingIDS").click(function () {
        var ids = $(this).attr('data-id');
            $("#idlic").val(ids);
            $('#myModals').modal('show');
            $.get('{!!URL::to('getAdminlicensedata')!!}?licenseid='+ids, function(data)
            {  
               
                if(data == "")
                {
                }
                else
                {
                    $('#id').val(data.id);
                    $('#licence_id').val(data.id);
                    $('#admin_id12').val(data.admin_id);
                    $('#license_year').val(data.license_year);
                    $('#license_gross1').val(data.license_gross);
                    $('#license_fee1').val(data.license_fee);
                    $('#license_status').val(data.license_status);
                    $('#license_copy').val(data.license_copy);
                    if(data.license_copy)
                    {
                        $('#license_copy2').show();
                    }
                    else
                    {
                        $('#license_copy2').hide();
                    }
                    $('#license_copy2').attr('num',data.id);
                    $('#license_number').val(data.license_no);
                    //$('#certificate_no').val(data.certificate_no);
                    $('#website_link').val(data.website);
                    $('#license_renew_date1').datepicker("setDate", new Date(data.license_renew_date) );
                    $('#license_epr_date1').datepicker("setDate", new Date(data.bus_license_exp_date) );
                    $('#license_note').val(data.license_note);
                    var starting_yr = 2020;
                    var current_year = (new Date).getFullYear();
                    $( "#license_year option" ).each(function() {
                      if($(this).val() == data.license_year)
                      {
                        $(this).attr('disabled',false);
                    }
                });
                }
            });
        });


 $(".passingFormation").click(function () {
        var formationid = $(this).attr('data-id');
            $("#formationid").val(formationid);
            $('#add_corporation_renewaledit').modal('show');
            $.get('{!!URL::to('getAdminformationdata')!!}?formationid='+formationid, function(data)
            {  
                if(data == "")
                {
                }
                else
                {
                    $('#id').val(data.id);
                    $('#admin_id_formation').val(data.admin_id);
                    $('#renew_for_yearedit').val(data.renew_for_year);
                    $('#renew_yearedit').val(data.renew_year);
                    $('#renew_amountedit').val(data.renew_amount);
                    $('#paid_amountedit').val(data.paid_amount);  
                    $('#paid_dateedit').val(data.paid_date);
                    $('#payment_methodedit').val(data.payment_method);
                    $('#statusedit').val(data.status);
                    if(data.receipt == "on"){
                    $('#editreceipt').prop('checked', true);
                    $('.receipt_annual').hide();
                    } else {
                    $('.receipt_annual').show();
                    $('.editreceipt').hide();
                    $('#editreceipt').prop('checked', false);
                    }
                    if(data.officer2 == "on"){
                    $('#editofficers').prop('checked', true);
                    $('.officer_annual').hide();
                    } else {
                    $('#officer_annual').show();
                    $('.editofficers').hide();
                    $('.editofficers').prop('checked', false);
                    }
                    if(data.annually_receipt)
                    {
                        $('#annualreceipt_1').show();
                    }
                    else
                    {
                        $('#annualreceipt_1').hide();
                    }
                    $('#fileLabelreceipt').text(data.pdffile);
                    $('#annually_receipt').val(data.annually_receipt);
                    $('#annualreceipt_1').attr('num',data.id);
                    
                    $('#officer').val(data.officer);
                    $('#officers').attr('num',data.id);
                    if(data.officer)
                    {
                        $('#officers').show();
                    }
                    else
                    {
                        $('#officers').hide();
                    }
                    $('#fileLabelofficer').text(data.pdffile1);
                    $('#renewal_year_display_update').val(data.id);
                }
            });
        }); 

        $(".passingIDS").click(function() {
        var ids = $(this).attr('data-id');
        $("#idlic").val(ids);
        $('#myModals').modal('show');
        $.get('{!!URL::to('getAdminlicensedata')!!}?licenseid=' + ids,
            function(data) {
                console.log(data);
                if (data == "") {} else {
                    $('#id').val(data.id);
                    $('#licence_id').val(data.id);
                    $('#admin_id12').val(data.admin_id);
                    $('#license_year').val(data.license_year);
                    $('#license_gross1').val(data.license_gross);
                    $('#license_fee1').val(data.license_fee);
                    $('#license_status').val(data.license_status);
                    $('#license_method').val(data.license_method);
                    $('#license_copy').val(data.license_copy);
                    if (data.license_copy) {
                        $('#license_copy2').show();
                    } else {
                        $('#license_copy2').hide();
                    }
                    $('#license_copy2').attr('num', data.id);
                    $('#license_number').val(data.license_no);
                    $('#certificate_no').val(data.certificate_no);
                    $('#website_link').val(data.website);
                    $('#license_renew_date1').datepicker("setDate", new Date(data.license_renew_date));
                    $('#license_epr_date1').datepicker("setDate", new Date(data.bus_license_exp_date));
                    $('#license_note').val(data.license_note);
                    var starting_yr = 2020;
                    var current_year = (new Date).getFullYear();
                    $("#license_year option").each(function() {
                        if ($(this).val() == data.license_year) {
                            $(this).attr('disabled', false);
                        }
                    });
                }
            });
    });

                    $('#license_renew_date').datepicker();
                     $('#license_epr_date').datepicker();

                    $('.openBtnadminlic').on('click', function()
    {
        var num = $(this).attr("num"); 
        $.get('{!!URL::to('/getadminlic')!!}?id='+num, function(data)
        {
            if(data == "")
            {
                $('#myModal2').modal({show:true}); 
            }
            else
            { 
                $.each(data, function(index, subcatobj)
                {
                    $('#myModallic').modal({show:true});
                    $('#viewmodellic').html('<embed src="{{ url("public/adminupload/") }}/'+subcatobj.license_copy+'" width="100%" height="450px">');   
                    $('.col1').html('License');
                });
            }
        });
    });    

   


    $(".newbankingID").click(function ()
    {
        var nbnkid = $(this).attr('data-id');
        $("#newbank_id").val(nbnkid);
        $('#newbankingModal').modal('show');
        $.get('{!!URL::to('getAdminnewbank')!!}?newbankid='+nbnkid, function(data)
        {  
                console.log(data);
                if(data == "")
                {
                }
                else
                {
                    $('#bankname_banking_2').val(data.fedaral_bank_id);
                    $('#bankfourdigit_2').val(data.bankfourdigit);
                    $('#banknick_name_2').val(data.banknick_name);
                    $('#StartDate_2').val(data.bankstartdate);
                    $('#updatebank_beginnigbalance').val(data.bank_beginnigbalance);
                    $('#EndDate_2').val(data.bankenddate);
                    $('#bank_endingbalance').val(data.bank_endingbalance);
                    $('#bank_notes').val(data.bank_notes);
                    $('#bank_accountdoneby').val(data.bank_accountdoneby);
                    $('#bank_accountdonedate').val(data.bank_accountdonedate);
                }
            });
    });

  
$('#filling_year_amendment').change(function(){
    var value = this.value;
    var tax_type = $('#tax_type').val();
    if (tax_type == 'both') {
        $('#filling_year').hide();
        $('#state_filling_year_amendment').val(value);
           <?php 
         if ((isset(Auth::user()->due_date) &&  Auth::user()->due_date!='')) {
            $due_date = date('m/d/Y',strtotime(Auth::user()->due_date));
        }
       else{
        $due_date = '';
    }
     if ((isset(Auth::user()->due_date_2) &&  Auth::user()->due_date_2!='')) {
            $due_date2 = date('m/d/Y',strtotime(Auth::user()->due_date_2));
        }
       else{
       $due_date2 = '';
    }
    ?>
    $('#state_tax_duedate').val('<?php echo $due_date2 ?>');
    $('#state_taxationform_no').val('{{Auth::user()->type_form_file2}}');
    }
}); 
$(".fillingdate").datepicker({
                onClose: function (selectedDate, instance) {
                    if (selectedDate != '') { //added this to fix the issue
                        $(".state_fillingdate").val(selectedDate);
                    }
                }
            });
$('#federal_filling_method').change(function(){
   var value = this.value;
   var filling_type = $('#filling_type').val();
   if (filling_type == 'Extension') {
     $('#state_filling_method').addClass('required');
        $('#state_filling_method').val(value);
        if (value == 'E-File') {
        $('#efile_status').show();
        $('#filing_status_efile').val('In-Progress');
        $('#filing_status_efile').attr('required',true);
        $('#state_filing_status_efile').attr('required',true);
        $('#filing_status').attr('required',false);
        $('#state_filing_status').attr('required',false);
        $('#efile_state_status').show();
        $('#state_filing_status_efile').val('In-Progress');
        $('#paperfile_status').hide();
        $('#state_paperfile_status').hide();
    }
      if (value == 'Paperfile') {
        $('#filing_status_efile').attr('required',false);
        $('#state_filing_status_efile').attr('required',false);
        $('#efile_status').hide();
        $('#filing_status').attr('required',true);
        $('#state_filing_status').attr('required',true);
        $('#paperfile_status').show();
        $('#efile_state_status').hide();
        $('#state_paperfile_status').show();
    }
   }
   if (filling_type =='Original' || filling_type =='Amendment') {}{
    $('#state_filling_method').removeClass('required');
   }
  if (value == 'E-File') {
     $('#filing_status_efile').attr('required',true);
        $('#state_filing_status_efile').attr('required',false);
        $('#filing_status').attr('required',false);
        $('#state_filing_status').attr('required',false);
    $('#efile_status').show();
    $('#filing_status_efile').val('In-Progress');
    $('#paperfile_status').hide();
  }
  if (value == 'Paperfile') {
    $('#filing_status_efile').attr('required',false);
    $('#filing_status').attr('required',true);
    $('#state_filing_status').attr('required',false);
    $('#state_filing_status_efile').attr('required',false);
    $('#efile_status').hide();
    $('#paperfile_status').show();
  }
});
$('#state_filling_type').change(function(){
    var value = this.value;
    var state_filling_form = '{{Auth::user()->type_form_file2}}';
    if (value=='Amendment') {
        $('#state_taxationform_no').val(state_filling_form);
        $('#state_filling_year_amendment').show();
        $('#state_filling_year').hide();
    }
    else if (value=='Extension') {
         <?php 
       if ((isset(Auth::user()->extension_due_date2) &&  Auth::user()->extension_due_date2!=''  &&  Auth::user()->extension_due_date2!='1969-12-31'  &&  Auth::user()->extension_due_date2!='0000-00-00')) {
               $extension_due_date2 = date('m/d/Y',strtotime(Auth::user()->extension_due_date2));
           }
           else{
               $extension_due_date2 = '';
           }
        ?>
        $('#state_filling_year_amendment').hide();
        $('#state_filling_year').show();
        $('#state_tax_duedate').val('<?php echo $extension_due_date2?>');
        $('#state_taxationform_no').val('Form-7004');
    }
    else if (value=='Original'){
        $('#state_filling_year').show();
         $('#state_taxationform_no').val(state_filling_form);
        <?php 
        if ((isset(Auth::user()->due_date_2) &&  Auth::user()->due_date_2!='')) {
           $due_date2 = date('m/d/Y',strtotime(Auth::user()->due_date_2));
        }
        else{
         $due_date2 = '';
           }
    ?>
        $('#state_filling_year_amendment').hide();
        $('#state_tax_duedate').val('<?php echo $due_date2 ?>');
    }
});

$('.name1').change(function(e) {
        $('.purchase_estimate_date-asteriskname1').hide(); 
    });
$('#paid_date').keyup(function(e) {
        $('.purchase_estimate_date-asteriskpaid_date').hide();
    });
    $('.name2').keyup(function(e) {
        $('.purchase_estimate_date-asteriskname2').hide();
    });
$('.name3').keyup(function(e) {
        $('.purchase_estimate_date-asteriskname3').hide();
    });
$('.name4').change(function(e) {
        $('.purchase_estimate_date-asteriskname4').hide();
    });

$('.name6').change(function(e) {
        $('.purchase_estimate_date-asteriskname6').hide();
    });
$('.license1').change(function(e) {
        $('.purchase_estimate_date-asterisklicense1').hide();
    });
$('.license2').change(function(e) {
        $('.purchase_estimate_date-asterisklicense2').hide();
    });
$('.license3').keyup(function(e) {
        $('.purchase_estimate_date-asterisklicense3').hide();
    });
$('.license4').keyup(function(e) {
        $('.purchase_estimate_date-asterisklicense4').hide();
    });
$('.license5').keyup(function(e) {
        $('.purchase_estimate_date-asterisklicense5').hide();
    });
    $('#licensecopy2').change(function(e) {
        $('.purchase_estimate_date-asterisklicensecopy2').hide();
    });
$('.license6').keyup(function(e) {  
        $('.purchase_estimate_date-asterisklicense6').hide();
    });
    $('.getminutes').change(function(e) {
        $('.purchase_estimate_date-asterisktypem').hide();
    });
$('.license7').change(function(e) {
        $('.purchase_estimate_date-asterisklicense7').hide();
    });
$('.license8').change(function(e) {
        $('.purchase_estimate_date-asterisklicense8').hide();
    });
$('#filling_type').change(function(e) {
        $('.purchase_estimate_date-asteriskfilling_type').hide();
    });
$('#filling_year').change(function(e) {
        $('.purchase_estimate_date-asteriskfilling_year').hide();
    });
$('#state_filling_year').change(function(e) {
        $('.purchase_estimate_date-asteriskstate_filling_year').hide();
    });
$('#federal_filling_method').change(function(e) {
        $('.purchase_estimate_date-asteriskfederal_filling_method').hide();
    });
$('#bankname_banking').change(function(e) {
        $('.purchase_estimate_date-asteriskbankname_banking').hide();
    });
$('#StartDate').change(function(e) {
        $('.purchase_estimate_date-asteriskStartDate').hide();
    });
$('#bank_beginnigbalance').keyup(function(e) {
        $('.purchase_estimate_date-asteriskbank_beginnigbalance').hide();
    });
$('#EndDate').change(function(e) {
        $('.purchase_estimate_date-asteriskEndDate').hide();
    });
$('#bank_endingbalance').keyup(function(e) {
        $('.purchase_estimate_date-asteriskbank_endingbalance').hide();
    });
$('#adminnotes').keyup(function(e) {
        $('.purchase_estimate_date-asteriskadminnotes').hide();
    });
    $('#fillingdate').change(function(e) {
        $('.purchase_estimate_date-asteriskfillingdate').hide();
    });
    $('#state_fillingdate').change(function(e) {
      $('.purchase_estimate_date-asteriskstate_fillingdate').hide();
    });
    $('.getdoctype').change(function(e) {
        $('.purchase_estimate_date-asterisktype').hide();
    });
    $('.getdocdocument').change(function(e) {
        $('.purchase_estimate_date-asteriskname').hide();
    });
    $(document).ready(function() {
    // Get the formation date from PHP
    var formationDate = "{{date('m/d/Y',strtotime(Auth::user()->date_of_formation))}}";
    
    // Listen for changes in the input field (assuming the calendar updates the input)
    $(".opendate").on('change', function() {
        // Get the selected date
        var selectedDate = $(this).val();
       
        
      // Convert selectedDate and formationDate to Date objects
      var selectedDateObject = new Date(selectedDate);
      var formationDateObject = new Date(formationDate);

      // Compare the selected date with the formation date
      if (selectedDateObject.getTime() < formationDateObject.getTime()) {
         // Clear the input value
         $(this).val('');
         
         // Display an alert message
         alert("Cannot add before this date: {{date('m/d/Y',strtotime(Auth::user()->date_of_formation))}}");
      }
    });
});

    document.getElementById('license_renew_date1').addEventListener('input', function (e) {
            var input = e.target.value.replace(/\D/g, ''); 
            var formattedDate = '';
            
            if (input.length > 8) {
                input = input.slice(0, 8); 
            }
            
            if (input.length <= 2) {
                formattedDate = input;
            } else if (input.length <= 4) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2);
            } else if (input.length <= 8) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2, 4) + '/' + input.slice(4);
            }

            e.target.value = formattedDate;
        });

       document.getElementById('license_renew_date').addEventListener('input', function (e) {
            var input = e.target.value.replace(/\D/g, ''); 
            var formattedDate = '';
            
            if (input.length > 8) {
                input = input.slice(0, 8); 
            }
            
            if (input.length <= 2) {
                formattedDate = input;
            } else if (input.length <= 4) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2);
            } else if (input.length <= 8) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2, 4) + '/' + input.slice(4);
            }

            e.target.value = formattedDate;
        }); 

        document.getElementById('license_epr_date').addEventListener('input', function (e) {
            var input = e.target.value.replace(/\D/g, ''); 
            var formattedDate = '';
            
            if (input.length > 8) {
                input = input.slice(0, 8); 
            }
            
            if (input.length <= 2) {
                formattedDate = input;
            } else if (input.length <= 4) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2);
            } else if (input.length <= 8) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2, 4) + '/' + input.slice(4);
            }

            e.target.value = formattedDate;
        });

       document.getElementById('license_epr_date1').addEventListener('input', function (e) {
            var input = e.target.value.replace(/\D/g, ''); 
            var formattedDate = '';
            
            if (input.length > 8) {
                input = input.slice(0, 8); 
            }
            
            if (input.length <= 2) {
                formattedDate = input;
            } else if (input.length <= 4) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2);
            } else if (input.length <= 8) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2, 4) + '/' + input.slice(4);
            }

            e.target.value = formattedDate;
        });     

        document.getElementById('fillingdate').addEventListener('input', function (e) {
            var input = e.target.value.replace(/\D/g, ''); 
            var formattedDate = '';
            
            if (input.length > 8) {
                input = input.slice(0, 8); 
            }
            
            if (input.length <= 2) {
                formattedDate = input;
            } else if (input.length <= 4) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2);
            } else if (input.length <= 8) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2, 4) + '/' + input.slice(4);
            }

            e.target.value = formattedDate;
        });

       document.getElementById('fillingdate11').addEventListener('input', function (e) {
            var input = e.target.value.replace(/\D/g, ''); 
            var formattedDate = '';
            
            if (input.length > 8) {
                input = input.slice(0, 8); 
            }
            
            if (input.length <= 2) {
                formattedDate = input;
            } else if (input.length <= 4) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2);
            } else if (input.length <= 8) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2, 4) + '/' + input.slice(4);
            }

            e.target.value = formattedDate;
        });  

        document.getElementById('federal_tax_duedate').addEventListener('input', function (e) {
            var input = e.target.value.replace(/\D/g, ''); 
            var formattedDate = '';
            
            if (input.length > 8) {
                input = input.slice(0, 8); 
            }
            
            if (input.length <= 2) {
                formattedDate = input;
            } else if (input.length <= 4) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2);
            } else if (input.length <= 8) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2, 4) + '/' + input.slice(4);
            }

            e.target.value = formattedDate;
        });

       document.getElementById('federal_tax_duedate11').addEventListener('input', function (e) {
            var input = e.target.value.replace(/\D/g, ''); 
            var formattedDate = '';
            
            if (input.length > 8) {
                input = input.slice(0, 8); 
            }
            
            if (input.length <= 2) {
                formattedDate = input;
            } else if (input.length <= 4) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2);
            } else if (input.length <= 8) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2, 4) + '/' + input.slice(4);
            }

            e.target.value = formattedDate;
        }); 
    
        document.getElementById('state_tax_duedate').addEventListener('input', function (e) {
            var input = e.target.value.replace(/\D/g, ''); 
            var formattedDate = '';
            
            if (input.length > 8) {
                input = input.slice(0, 8); 
            }
            
            if (input.length <= 2) {
                formattedDate = input;
            } else if (input.length <= 4) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2);
            } else if (input.length <= 8) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2, 4) + '/' + input.slice(4);
            }

            e.target.value = formattedDate;
        });

       document.getElementById('state_fillingdate').addEventListener('input', function (e) {
            var input = e.target.value.replace(/\D/g, ''); 
            var formattedDate = '';
            
            if (input.length > 8) {
                input = input.slice(0, 8); 
            }
            
            if (input.length <= 2) {
                formattedDate = input;
            } else if (input.length <= 4) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2);
            } else if (input.length <= 8) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2, 4) + '/' + input.slice(4);
            }
            e.target.value = formattedDate;
        });    

        document.getElementById('StartDate').addEventListener('input', function (e) {
            var input = e.target.value.replace(/\D/g, ''); 
            var formattedDate = '';
            
            if (input.length > 8) {
                input = input.slice(0, 8); 
            }
            
            if (input.length <= 2) {
                formattedDate = input;
            } else if (input.length <= 4) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2);
            } else if (input.length <= 8) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2, 4) + '/' + input.slice(4);
            }

            e.target.value = formattedDate;
        });

       document.getElementById('StartDate_2').addEventListener('input', function (e) {
            var input = e.target.value.replace(/\D/g, ''); 
            var formattedDate = '';
            
            if (input.length > 8) {
                input = input.slice(0, 8); 
            }
            
            if (input.length <= 2) {
                formattedDate = input;
            } else if (input.length <= 4) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2);
            } else if (input.length <= 8) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2, 4) + '/' + input.slice(4);
            }

            e.target.value = formattedDate;
        }); 
        document.getElementById('EndDate').addEventListener('input', function (e) {
            var input = e.target.value.replace(/\D/g, ''); 
            var formattedDate = '';
            
            if (input.length > 8) {
                input = input.slice(0, 8); 
            }
            
            if (input.length <= 2) {
                formattedDate = input;
            } else if (input.length <= 4) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2);
            } else if (input.length <= 8) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2, 4) + '/' + input.slice(4);
            }

            e.target.value = formattedDate;
        });

       document.getElementById('EndDate_2').addEventListener('input', function (e) {
            var input = e.target.value.replace(/\D/g, ''); 
            var formattedDate = '';
            
            if (input.length > 8) {
                input = input.slice(0, 8); 
            }
            
            if (input.length <= 2) {
                formattedDate = input;
            } else if (input.length <= 4) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2);
            } else if (input.length <= 8) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2, 4) + '/' + input.slice(4);
            }

            e.target.value = formattedDate;
        });    
    </script> 

<script>
    $(document).ready(function() {
        var table = $('#sampleTable').DataTable({
            dom: 'frtlip',
            "columnDefs": [{
                "searchable": true,
                "orderable": true,
                "targets": 0
            }],
            "order": [['renew_year', 'desc']],
            
            buttons: [{
            extend: 'excelHtml5',
            text: '<img src="https://domyinsurance.com/live/public/admincss/img/icon_xlsx.png">',
            titleAttr: 'Excel',
            exportOptions: {
                columns: "thead th:not(.noExport)"
            }
        },
        {
            extend: 'csvHtml5',
            text: '<img src="https://domyinsurance.com/live/public/admincss/img/icon_csv.png">',
            titleAttr: 'CSV',
            exportOptions: {
                columns: "thead th:not(.noExport)"
            }
        },
        {
            extend: 'pdfHtml5',
            text: '<img src="https://domyinsurance.com/live/public/admincss/img/icon_pdf.png">',
            titleAttr: 'PDF',
            exportOptions: {
                columns: "thead th:not(.noExport)"
            }
        },
        {
            extend: 'print',
            text: '<img src="https://domyinsurance.com/live/public/admincss/img/icon_print.png">',
            titleAttr: 'Print',
            exportOptions: {
                columns: "thead th:not(.noExport)"
            }
        }
       ],
        });
    });
</script>  

<script>
$(document).ready(function() {
            var table = $('#federal1').DataTable({
                dom: 'frtlip',
                "columnDefs": [{
                    "searchable": true,
                    "orderable": true,
                    "targets": 0
                }],
                "order": [[0, 'asc']],
                
                buttons: [{
                extend: 'excelHtml5',
                text: '<img src="https://domyinsurance.com/live/public/admincss/img/icon_xlsx.png">',
                titleAttr: 'Excel',
                exportOptions: {
                    columns: "thead th:not(.noExport)"
                }
            },
            {
                extend: 'csvHtml5',
                text: '<img src="https://domyinsurance.com/live/public/admincss/img/icon_csv.png">',
                titleAttr: 'CSV',
                exportOptions: {
                    columns: "thead th:not(.noExport)"
                }
            },
            {
                extend: 'pdfHtml5',
                text: '<img src="https://domyinsurance.com/live/public/admincss/img/icon_pdf.png">',
                titleAttr: 'PDF',
                exportOptions: {
                    columns: "thead th:not(.noExport)"
                }
            },
            {
                extend: 'print',
                text: '<img src="https://domyinsurance.com/live/public/admincss/img/icon_print.png">',
                titleAttr: 'Print',
                exportOptions: {
                    columns: "thead th:not(.noExport)"
                }
            }
        ],
            });
        });
</script>  

<script>
$('#annually_receipt1, #receipt').on('input change', function() {
        var annually_receipt1 = $('#annually_receipt1').val(); 
        var receipt = $('#receipt').is(':checked'); 

        if(receipt != ''){
          $('.annually_receipt1').hide();
        } else {
          $('.annually_receipt1').show();
        }
        if(annually_receipt1 != ''){
          $('.receipt22').hide();
        } else {
          $('.receipt22').show();
        }
    });
    annually_receipt1
    $('#officer1, #officer2').on('input change', function() {
        var officer1 = $('#officer1').val(); 
        var officer = $('#officer2').is(':checked'); 

        if(officer != ''){
          $('.officer1').hide();
        } else{
          $('.officer1').show();
        }
        if(officer1 != ''){
          $('.officer22').hide();
        } else {
          $('.officer22').show(); 
        }
    });
  </script> 
  
  <script>
    $(document).ready(function()
        {
            var num = '<?php echo Auth::user()->id; ?>';
            
            $.get('{!!URL::to('getAdmincertificate')!!}?id=' + num,
                function(data) {
                    $.each(data, function(index, subcatobj) {  
                        $('#certi_label').html('<a target="_blank" href="https://domyinsurance.com/live/public/adminupload/' + subcatobj.annually_receipt + '">' + subcatobj.annually_receipt + '</a>');
                    });
                });
            });
            $(document).ready(function()
        {
            var num = '<?php echo Auth::user()->id; ?>';
            $.get('{!!URL::to('getAdminaoi')!!}?id=' + num,
                function(data) {
                    $.each(data, function(index, subcatobj) {
                        $('#Adminaoi_label').html('<a target="_blank" href="https://domyinsurance.com/live/public/adminupload/' + subcatobj.officer + '">' + subcatobj.officer + '</a>');
                    });
                });
        
            });
        $('.openBtnadminformation').on('click', function() {
            
            var num = $(this).attr("num");
          
        $.get('{!!URL::to('/getadminformation')!!}?id=' + num, function(data) {
            if (data == "") {
                $('#myModal2').modal({
                    show: true
                });
            } else {
                $.each(data, function(index, subcatobj) {
                    $('#myModallic').modal({
                        show: true
                    });
                    $('#viewmodellic').html('<embed src="{{ url("public/adminupload/") }}/' + subcatobj.annually_receipt + '" width="100%" height="450px">');
                    $('.col1').html('Annual Receipt');
                });
            }
        });
    });


    $('.openBtnadminformation2').on('click', function() {
        var num = $(this).attr("num");
        $.get('{!!URL::to('/getadminformation2')!!}?id=' + num, function(data) {
            if (data == "") {
                $('#myModal2').modal({
                    show: true
                });
            } else {
                $.each(data, function(index, subcatobj) {
                    $('#myModallic').modal({
                        show: true
                    });
                    $('#viewmodellic').html('<embed src="{{ url("public/adminupload/") }}/' + subcatobj.officer + '" width="100%" height="450px">');
                    $('.col1').html('Annual Officer');
                });
            }
        });
    });
    $('.openBtnadminlic').on('click', function() {
        var num = $(this).attr("num");
        $.get('{!!URL::to('/getadminlic')!!}?id=' + num, function(data) {
            if (data == "") {
                $('#myModal2').modal({
                    show: true
                });
            } else {
                $.each(data, function(index, subcatobj) {
                    $('#myModallic').modal({
                        show: true
                    });
                    $('#viewmodellic').html('<embed src="{{ url("public/adminupload/") }}/' + subcatobj.license_copy + '" width="100%" height="450px">');
                    $('.col1').html('License');
                });
            }
        });
    });
</script>
<script>
var insertCertificateDataRoute = '{{ route("insert.certificate.pdata") }}';

$(document).ready(function() {
    $('#submitBtn').click(function(event) {
        event.preventDefault();

        // Serialize the form data and include the CSRF token
        var formData = $('#certiForm').serialize();
        var csrfToken = $('meta[name="csrf-token"]').attr('content');

        // Append the CSRF token to the form data
        formData += '&_token=' + encodeURIComponent(csrfToken);

        // Check if any of the form fields are empty
        if (isFormDataEmpty(formData)) {
            alert('Please fill in all required fields.');
        } else {
            // Perform AJAX request
            $.ajax({
                type: 'POST',
                url: insertCertificateDataRoute,
                data: formData,
                success: function(response) {
                    console.log(response);
                    alert('Data saved successfully!');
                    location.reload(); // Reload the page on success
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText); // Log any errors
                }
            });
        }
    });

    // Function to check if form data is empty
    function isFormDataEmpty(formData) {
        var formArray = formData.split('&');
        for (var i = 0; i < formArray.length; i++) {
            var keyValue = formArray[i].split('=');
            if (keyValue[1] === "") {
                return true;
            }
        }
        return false;
    }
});

</script>
<script>
$(document).ready(function () {
        $('#addContact').on('hidden.bs.modal', function (e) {
            console.log('Modal hidden event triggered');
        });
        
        $('#fromto_ajax').submit(function (e) {
            e.preventDefault(); // Prevent the form from submitting normally
            
            var mins = $('#mins').val();
            var firstName = $('#first_name').val();
            var lastName = $('#last_name').val();
            var middleName = $('#middle_name').val();
            var address = $('#fromtoaddress').val();
            var clientid = $('#clientid').val();
            var fromcity = $('#fromcity').val();
            var stateId = $('#stateId').val();
            var fromzip = $('#fromzip').val();

            $.ajax({
                type: 'POST',
                url: '{{ route('fromto.add') }}',
                data: $(this).serialize(),
                success: function (data) {
                    if (data.status === 'success') {
                        alert('Successfully added!');
                        
                        // Append the new option to the select box
                        $('#trans_toname').append('<option value="' + mins + firstName + middleName + lastName + '">'+ mins + ' ' + firstName + ' ' + middleName + ' ' + lastName + '</option>');
                        $('#trans_to').append('<option value="' + mins + firstName + middleName + lastName + '">'+ mins + ' ' + firstName + ' ' + middleName + ' ' + lastName + '</option>');
                        
                        // Optionally, you can clear the input field
                        $('#fromcity').val('');
                        $('#stateId').val('');
                        $('#fromzip').val('');
                        $('#first_name').val('');
                        $('#middle_name').val('');
                        $('#last_name').val('');
                        $('#fromtoaddress').val('');
                        $('#mins').val('');
                        

                        $('#addContact').modal('hide');
                        $("#servfrom1111").load(" #servfrom1111 > *");
                        location.reload();
                    } else {
                        console.error('Error adding business type');
                    }
                },
                error: function (data) {
                    console.error('AJAX request failed');
                }
            });
        });
    });

     $(document).ready(function () {
        $('.addopt2_fromtoupdate').click(function () {
       
            var updateId = $('#update_fromnameid').val();
            var updatefirst_name = $('#updatefirst_name').val();
            var updatelast_name = $('#updatelast_name').val();
            var updatemiddle_name = $('#updatemiddle_name').val();
            var updateclientid = $('#updateclientid').val();
            var updatefromtoaddress = $('#updatefromtoaddress').val();
            var updatemins = $('#updatemins').val();
            var updatefromcity = $('#updatefromcity').val();
            var updatestateId = $('#updatestateId').val();
            var updatefromzip = $('#updatefromzip').val();

            $.ajax({
                type: 'POST',
                url: '{{ route('fromto-trans') }}',
                data: {
                    '_token': $('input[name=_token]').val(),
                    'updatemins' : updatemins,
                    'update_fromnameid': updateId,
                    'updatefirst_name': updatefirst_name,
                    'updatemiddle_name' : updatemiddle_name,
                    'updateclientid' : updateclientid,
                    'updatelast_name': updatelast_name,
                    'updatefromcity': updatefromcity,
                    'updatestateId': updatestateId,
                    'updatefromzip': updatefromzip,
                    'updatefromtoaddress': updatefromtoaddress
                },
                success: function (data) {
                    if (data.status === 'success') {
                        alert('from to name updated successfully!');
                         $("#servfrom1111").load(" #servfrom1111 > *");
                         $('#basicExampleModal2_fromtoupdate').modal('hide');
                          $('#perto_' + updateId).text(updatemins + ' ' + updateFirstName + ' ' + updatemiddle_name + ' ' + updateLastName);
                          $('#pertransto_' + updateId).text(updatemins + ' ' + updateFirstName + ' ' + updatemiddle_name + ' ' + updateLastName);
                          location.reload();

                    } else {
                        console.error('Error updating name of fromto');
                    }
                },
                error: function () {
                    console.error('AJAX request failed');
                }
            });
        });
         
    });

    
    $(document).on('click','.basicExampleModal2_fromtoupdate' , function() {
     var id = $(this).attr('data-id');
     var periodfname = $(this).attr('data-periodfname');
     var periodlname = $(this).attr('data-periodlname');
     var periodaddress = $(this).attr('data-periodaddress');
     var updatemins = $(this).attr('data-updatemins');
     var updatestateId = $(this).attr('data-updatestateId');
     var updatefromzip = $(this).attr('data-updatefromzip');
     var updatefromcity = $(this).attr('data-updatefromcity');
     var updatemiddlename = $(this).attr('data-updatemiddle_name');
     
     $('#update_fromnameid').val(id);
     $('#updatemins').val(updatemins);
     $('#updatefirst_name').val(periodfname);
     $('#updatelast_name').val(periodlname);
     $('#updatemiddle_name').val(updatemiddlename);
     $('#updatefromtoaddress').val(periodaddress);
     $('#updatestateId').val(updatestateId);
     $('#updatefromzip').val(updatefromzip);
     $('#updatefromcity').val(updatefromcity);
        
  });

  $(document).ready(function () {
        $(document).on('click', '.delete2fromto', function (e) {
            e.preventDefault();
            var updateId = $(this).data('id');
            
            if(confirm("Are you sure you want to delete this record?")) {
                $.ajax({
                    type: 'POST',
                    url: '{{ route('fromto.delete') }}',
                    data: {
                        '_token': $('meta[name="csrf-token"]').attr('content'),
                        'updateId': updateId
                    },
                    success: function (data) {
                        if (data.status === 'success') {
                            alert('Record deleted successfully!');
                            $('#perto_' + updateId).remove(); // Remove the list item from the DOM
                            $('#pertransto_' + updateId).remove();
                            $("#servfrom1111").load(" #servfrom1111 > *");
                            location.reload();
                        } else {
                            console.error('Error deleting record');
                        }
                    },
                    error: function () {
                        console.error('AJAX request failed');
                    }
                });
            }
        });
    });
</script>

<script>
    // This script handles the click event of the button
    $(document).ready(function() {
        $('.btn-view-edit1').click(function() {
            // Retrieve the value of data-id attribute
            var id = $(this).data('id');
            $.ajax({
                url:'{{ route('shareholder.admindata') }}',// Endpoint to retrieve data
                method: 'GET',
                data: { id: id }, // Pass the id to the server
                success: function(response) {
                    // Handle successful response
                    console.log('Data retrieved successfully:', response);
                    // Example: Update modal content with the received data
                    if(response.void=='1')
                        {
                           $('.secretarcancel').show();
                           $('.printCertificateBtn').hide();
                           $('.printButton').hide();
                        }else{
                           $('.secretarcancel').hide();
                           $('.printCertificateBtn').show();
                           $('.printButton').show();
                        }
                    $('.numberText').text(response.certificate_number);
                    $('.nameText').text(response.agent_fname1 + ' ' + response.agent_lname1);

                        var value = parseFloat('{{ isset($no1->issueno) ? str_replace(',', '', $no1->issueno) : 0 }}');
                     
                        var prString = response.agent_per; // Assuming response.agent_per contains the percentage as a string like '10.00%'
                        var pr = parseFloat(prString.replace('%', '')); // Convert percentage string to decimal
                        var divv=100;
                        var shareText = value * pr/divv;
                       /* $('.shareNumberText').text(pr);
                       $('.shareText').text(''); */
                       $('.shareNumberText').text(shareText);
                       $('.shareText').text('');
                        <?php if(isset($common->corporation) && $common->corporation == 'Corporation'){ ?>
                        if (shareText < 100000) {
                           var words = numberToWords(shareText);
                            $('.shareText').append(' ' + words + ' only');
                        }
                         <?php }
                         ?>
                           <?php if(isset($common->corporation) && $common->corporation == 'LLC'){ ?>
                        if (pr < 100000) {
                           var words = numberToWords(pr);
                            $('.shareText').append(' ' + words + ' only');
                        }
                         <?php }
                         ?>
                        
                        function numberToWords(num) {
                           var units = ['', 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine'];
                           var tens = ['', 'ten', 'twenty', 'thirty', 'forty', 'fifty', 'sixty', 'seventy', 'eighty', 'ninety'];
                           var teens = ['ten', 'eleven', 'twelve', 'thirteen', 'fourteen', 'fifteen', 'sixteen', 'seventeen', 'eighteen', 'nineteen'];

                           // Handle numbers with decimals
                           if (num % 1 !== 0) {
                              // Split the number into integer and decimal parts
                              var parts = num.toString().split('.');
                              var integerPart = parseInt(parts[0]);
                              var decimalPart = parts[1];

                              // Convert the integer part
                              var integerWords = numberToWords(integerPart);

                              // Convert the decimal part (character by character)
                              var decimalWords = decimalPart.split('').map(function(digit) {
                                    return units[parseInt(digit)];
                              }).join(' ');

                              return integerWords + ' point ' + decimalWords;
                           }

                           if (num < 10) return units[num];
                           if (num < 20) return teens[num - 10];
                           if (num < 100) return tens[Math.floor(num / 10)] + (num % 10 !== 0 ? ' ' + units[num % 10] : '');
                           if (num < 1000) return units[Math.floor(num / 100)] + ' hundred' + (num % 100 !== 0 ? ' and ' + numberToWords(num % 100) : '');
                           if (num < 10000) return units[Math.floor(num / 1000)] + ' thousand' + (num % 1000 !== 0 ? ' ' + numberToWords(num % 1000) : '');
                           if (num < 100000) return units[Math.floor(num / 10000)] + ' ten thousand' + (num % 10000 !== 0 ? ' ' + numberToWords(num % 10000) : '');
                        }


                        

                   var effectiveDate = new Date(response.effective_date);
                   var monthNames = ["January", "February", "March", "April", "May", "June",
                        "July", "August", "September", "October", "November", "December"
                     ];
                   var month = monthNames[effectiveDate.getMonth()];
                   var date = effectiveDate.getDate();
                   var year = effectiveDate.getFullYear();

                     // Set the text content of .nameText
                     $('.dayText').text(addOrdinalSuffix(date));
                     $('.monthText').text(month);
                     $('.yearText').text(year);
                  if(response.agent_position == "CEO" || response.agent_position == "CEO (President)")  {
                     $('.presidentText').text(response.agent_fname1 + ' ' + response.agent_lname1);
                  }
                  if(response.agent_position == "Secretary")  {
                     $('.secretaryText').text(response.agent_fname1 + ' ' + response.agent_lname1);
                  }
                  if(response.agent_position == "CEO/CFO/Secretary")  {
                     $('.presidentText').text(response.agent_fname1 + ' ' + response.agent_lname1);
                     $('.secretaryText').text(response.agent_fname1 + ' ' + response.agent_lname1);
                  }
                },
                error: function(xhr, status, error) {
                    // Handle errors
                    console.error('Error:', xhr.responseText);
                }
            });
            
            });
    });
    function addOrdinalSuffix(n) {
         var suffix = ["th", "st", "nd", "rd"];
         var v = n % 100;
         return n + (suffix[(v - 20) % 10] || suffix[v] || suffix[0]);
      }
</script>

<script>
function updateTransSharesName(selectElement) {
    var selectedOption = selectElement.options[selectElement.selectedIndex];
    var agentPer = selectedOption.dataset.agentper; // Corrected dataset property name
    document.getElementById('trans_shares_name').value = agentPer;
    
    // Set max shares in error message
    document.getElementById('max_shares').textContent = agentPer;
    
    var transSharesInput = document.getElementsByName('trans_shares')[0];
    transSharesInput.addEventListener('input', function() {
        var enteredShares = parseFloat(transSharesInput.value);
        if (enteredShares > parseFloat(agentPer)) {
            document.getElementById('t1').style.display = 'block'; // Show warning message
            transSharesInput.value = ''; // Clear the input field
        } else {
            document.getElementById('t1').style.display = 'none'; // Hide warning message
        }
    });
}
</script>

<script>	
$(document).ready(function() {
    // Get the formation date from PHP
    var formationDate = "<?php echo date('m/d/Y', strtotime(Auth::user()->due_date4)) ?>";
    
    // Listen for changes in the input field (assuming the calendar updates the input)
    $(".opendate").on('change', function() {
        // Get the selected date
        var selectedDate = $(this).val();
       
        
      // Convert selectedDate and formationDate to Date objects
      var selectedDateObject = new Date(selectedDate);
      var formationDateObject = new Date(formationDate);

      // Compare the selected date with the formation date
      if (selectedDateObject.getTime() < formationDateObject.getTime()) {
         // Clear the input value
         $(this).val('');
         
         // Display an alert message
         alert("Cannot add before this date: <?php echo date('m/d/Y', strtotime(Auth::user()->due_date4)) ?>");
      }
    });
});
document.getElementById('trans_date11').addEventListener('input', function (e) {
var input = e.target.value.replace(/\D/g, ''); // Remove non-numeric characters
var formattedDate = '';

if (input.length > 8) {
	input = input.slice(0, 8); // Ensure only DDMMYYYY format is considered
}

if (input.length <= 2) {
	formattedDate = input;
} else if (input.length <= 4) {
	formattedDate = input.slice(0, 2) + '/' + input.slice(2);
} else if (input.length <= 8) {
	formattedDate = input.slice(0, 2) + '/' + input.slice(2, 4) + '/' + input.slice(4);
}

e.target.value = formattedDate;
});

document.getElementById('trans_date').addEventListener('input', function (e) {
var input = e.target.value.replace(/\D/g, ''); // Remove non-numeric characters
var formattedDate = '';

if (input.length > 8) {
	input = input.slice(0, 8); // Ensure only DDMMYYYY format is considered
}

if (input.length <= 2) {
	formattedDate = input;
} else if (input.length <= 4) {
	formattedDate = input.slice(0, 2) + '/' + input.slice(2);
} else if (input.length <= 8) {
	formattedDate = input.slice(0, 2) + '/' + input.slice(2, 4) + '/' + input.slice(4);
}

e.target.value = formattedDate;
});

var trans_shares_in_words = numberToWords(parseFloat(trans_shares));

               if (transfer_id != '') {

                  $.get('{!!URL::to('pgettransferdata')!!}?transfer_id=' + transfer_id + '&trans_from=' + trans_from + '&position=' + position +  '&trans_no=' + trans_no + '&trans_to=' + trans_to + '&opendate=' + formattedDate + '&trans_shares=' + trans_shares + '&purchase_price=' + purchase_price + '&total_price=' + total_price + '&trans_shares_in_words=' + trans_shares_in_words+ '&trans_shares_name=' + encodeURIComponent(trans_shares_name), function (data) {

                     if (data.doctype == 'content') {

                        $('.binddocs2222').html(data.file);  

                        $('.showclientpreview2222').show();

                     }

                     else {

                        var http = "{{url('public/clientdoc')}}/" + data.file;

                        $(".givetoclientpreview2222").attr("href", http);

                        $('.showclientpreview2222').show();

                     }

                     $('#full_page_loader').hide();

                  });

               }

               else {

               }

            $('.givetoclientpreview2222').on('click', function(e) {
               e.preventDefault(); // Prevent the default behavior of the link
               $('.binddocs2222').show(); 
            });


</script>

@endsection()
