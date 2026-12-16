@extends('employee.employeelayouts.app')
@section('main-content')
@php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Auth;
@endphp
<!-- MAIN -->
<style type="text/css">
        * {
            margin: 0;
            padding: 0;
            text-indent: 0;
        }

        .s1 {
            color: black;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: bold;
            text-decoration: none;
            font-size: 16.5pt;
        }

        .s2 {
            color: black;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: bold;
            text-decoration: none;
            font-size: 6pt;
        }

        .s3 {
            color: black;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: bold;
            text-decoration: none;
            font-size: 8pt;
        }

        p {
            color: black;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: bold;
            text-decoration: none;
            font-size: 8.5pt;
            margin: 0pt;
        }

        .s4 {
            color: black;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 7pt;
        }

        .s5 {
            color: black;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: bold;
            text-decoration: none;
            font-size: 5.5pt;
        }

        .s6 {
            color: black;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 6pt;
        }

        .s7 {
            color: black;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: bold;
            text-decoration: none;
            font-size: 6pt;
            vertical-align: -2pt;
        }

        .s8 {
            color: black;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 5.5pt;
        }

        table,
        tbody {
            vertical-align: top;
            overflow: visible;
        }
        .numberList ul, .numberList ul li {
            display: flex;
            padding: 0;
            margin: 0;
            list-style: none;
            justify-content: space-between;
        }
        .form-box {
            max-width: 800px;
            padding: 25px;
            margin: 0 auto;
        }
        .footer-box {
            display: flex;
        }
        .footer-box > div {
            flex: 0 0 50%;
            max-width: 50%;
        }
        .signBox {
            height: calc(100% - 18px);
            border: 1px solid;
            border-right: none;
        }
        .numberList ul li.w33 {
            flex: 0 0 33.33%;
            max-width: 33.33%;
            justify-content: start;
        }
        .pFlex{
            display: flex;
            align-items: center;
        }
        .pFlex-justify{
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
    </style>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f9f9f9;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            background-color: #ffffff;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
            font-size: 14px;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        input[type="text"],
        input[type="email"],
        input[type="date"],
        input[type="time"],
        select {
            width: 100%;
            padding: 5px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }
        .checkbox-container {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        h1, h2 {
            text-align: center;
        }
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f9f9f9;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            background-color: #ffffff;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
            font-size: 14px;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-align: center;
        }
        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 5px;
            border: 1px solid #ccc;
            box-sizing: border-box;
            background-color: #eef3fa;
        }
        .checkbox-container {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        input[type="checkbox"] {
            transform: scale(1.3);
            cursor: pointer;
        }
        h2 {
            margin-bottom: 10px;
        }
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f8f8f8;
        }
        .container {
            width: 100%;
            max-width: 1200px;
            margin: auto;
            background-color: #ffffff;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border: 1px solid #ccc;
        }
        h2 {
            background-color: #000;
            color: #fff;
            padding: 10px;
            margin-top: 0;
            font-size: 18px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 14px;
        }
        table, th, td {
            border: 1px solid #ccc;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        input[type="checkbox"] {
            width: 16px;
            height: 16px;
            cursor: pointer;
        }
        input[type="text"], input[type="number"], input[type="date"] {
            width: 100%;
            padding: 6px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
    </style>
<style type="text/css">
a i.fa.fa-eye, button i.fa.fa-eye {
    color: #48b11b !important;
    border: 1px solid #48b11b !important;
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
.send_btn {
    color: #fff;
    padding: 0px !important;
    width: 78px !important;
    height: 26px !important;
    border-radius: 7px !important;
    display: inline-block;
    text-align: center;
    font-weight: bold;
    background: #c98e0d !important;
}
p {
    font-size: var(--font16) !important;
}
.btn-action {
    display: inline-block;
    font-size: var(--font16);
}
label.upload-box:has(> input[type="file"]) > input[type="file"] {
    position: absolute;
    top: 0;
    left: 0;
    opacity: 0;
}
.btn-delete {
    background: #ffffff;
}

    div#empexample_filter, div#example2_filter {
    top: -10px;
}
div#minus-converation-model-body div#empexample_wrapper, div#minus-notes-model-body div#example2_wrapper {
    margin-top: 50px;
}
div#empexample_length, div#example2_length {
    width: 50% !important;
}
div#empexample_info, div#example2_info {
    width: 50% !important;
}
div#empexample_paginate {
    margin-top: 0 !important;
    margin-bottom: 10px !important;
}
    div#ConversationDataTableagent_wrapper > .dt-buttons {
    padding-right: 5px;
}
    div#div > .col-md-12.col-sm-12.col-xs-12 > .table-responsive {
        margin: 0 !important;
    }
    div#div > .col-md-12.col-sm-12.col-xs-12 > .table-responsive > .table {
        margin: 0 !important;
    }
    div#myModalnotes .col-md-9.pl-0 {
        padding-left: 15px;
    }
    div#ConversationDataTable2_wrapper .dt-buttons {
        float: none;
        margin-bottom: 0;
        position: absolute;
        top: 0px;
        right: 0;
        padding-right: 10px;
    }
    div#ConversationDataTable2_filter{
        width: 200px !important;
        float: none;
        display: inline-block;
        position: absolute;
        top: 0px;
        left: 0;
        padding-left: 15px;
    }
    
.select2-container--default.select2-container--focus .select2-selection--multiple {
    border: 1px solid #29abe2 !important;
    outline: 0;
    border-color: #29abe2 !important;
    border-radius: 0 !important;
    background-color:rgb(255, 250, 205) !important;
}
.select2-container--default .select2-selection--multiple {
    background-color: white;
    border: 2px solid #29abe2 !important;
    border-radius: 0px;
    cursor: text;
}
.select2-container--default .select2-selection--multiple .select2-selection__choice {
    /* background-color: #3c8dbc; */
    border-color: #367fa9;
    padding: 1px 10px;
    color: black;
}
.select2-container--default .select2-selection--single {
    background-color: #fff;
    border: 1px solid #aaa;
    border-radius: 0;
}
    @media (min-width: 768px) {
    .form-horizontal .control-label {
        padding-top: 4px;
        margin-bottom: 0;
        text-align: right;
    }
}
.form-control-insu:not(select):active, .form-control-insu:not(select):focus, .form-control-insu:not(select):focus:active {
    background-color: rgb(255,250,205) !important;
}
div#myModalnoteslic .form-tab label {
    padding: 3px 0 !important;
}
    .btn-success, .btn-primary {
    color: #444 !important;
    font-weight: 600 !important;
    background: linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;
    padding: 3px 10px !important;
    font-size: 13px !important;
}
div#NotesDataTableline_wrapper .dt-buttons {
    padding-right: 190px;
}
.add-button {
    padding: 5px 10px !important;
}
.btn {
    font-size: var(--font16) !important;
}
.btn {
    margin-right: 0;
}
.btn-success {
    background-color: #41B314;
    border-color: #3ca512;
}
    .new_company_name p {
    display: block;
    font-size: 15px;
    color: black;
    font-weight: normal;
    margin: 0;
    font-style: normal !important;
}
    .nav-tabs > li > a:hover {
        border-color: #075387;
        color: #075387;
        background-color: #0cd1f1 !important;
    }
    input[type="checkbox"], input[type="radio"] {
        width: 20px;
        height: 20px;
        position: absolute;
    }
    .nav-justified > li > a, .nav-tabs > li > a, .nav-tabs.nav-justified > li > a {
        font-size: 16px;
        padding: 5px 0;
        padding-top: 3px;
        line-height: 25px;
    }
    .form-control:active,
    .form-control:focus,
    .form-control:focus:active {
        background-color: rgb(255, 250, 205) !important;
    }

    #addpolicyTable .dt-buttons {
    display: none;
}

    span.select2.select2-container {
    width: 100% !important;
}

    .has-error .form-control {
        border-color: #fb3b37;
    }

    .has-error .help-block {
        color: #fb3b37;
    }

    .form-control::placeholder {
        color: #777;
    }

    .share_tabs_main {
        margin-bottom: 0;
    }

    .toggle-password {
        position: absolute;
        right: 23px;
        top: 10px;
    }

    .toggle-ans3 {
        position: absolute;
        right: 23px;
        top: 10px;
    }

    .input-symbol-percent input {
        padding-right: 19px;
    }

    .input-symbol-percent:after {
        position: relative;
        top: -27px;
        content: "%";
        right: -120px !important;
    }

    .error-keyup-7 {
        font-weight: 700;
    }

    .buttons-copy {
        display: none;
    }

    .input_fields_wrap_1 .remove {
        display: none;
    }

    .active-width {
        width: 100px;
        float: right;
        margin-bottom: 0;
        margin-right: 10px !important;
        margin-top: -39px;
    }

    .btn-primary {
        background-color: #52b6ef !important;
        border-color: #52b6ef !important;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__clear {
        cursor: pointer;
        float: right;
        font-weight: bold;
        margin-top: 5px;
        margin-right: 10px;
        display: none;
    }
    .btn_new_update_email {
        display: block;
        border-radius: 0px !important;
        width: 100%;
        font-size: 16px;
        font-weight: bold;
        color: #fff;
        padding: 6px 0;
        background: green !important;
        margin-bottom: 20px;
        text-align: center;
        border-top: 1px solid #03876b !important;
        border-left: 1px solid #03876b !important;
        border-right: 1px solid #03876b !important;
        border-bottom: 2px solid #03876b !important;
    }

    .Red {
        background-color: red;
    }

    .Green {
        background-color: #00ff2a !important;
        color: black;
    }

    .new_company_name {
        background: #fff;
    }

    .Req_S {
        color: red;
        display: none;
    }

    #myTab li {
        padding: 2px;
    }

    /* ====== */
    @media (min-width: 992px) {
        .col-md-offset-3 {
            margin-left: 27% !important;
        }
    }

    .table>thead>tr>th {
        padding-right: 25px !important;
        white-space: nowrap;
    }

    .table>tbody>tr>td {
        line-height: 1.2 !important;
        white-space: nowrap;
    }


    table.dataTable thead .sorting::after,
    table.dataTable thead .sorting_asc::after,
    table.dataTable thead .sorting_desc::after,
    table.dataTable thead .sorting_asc_disabled::after,
    table.dataTable thead .sorting_desc_disabled::after {
        bottom: 5px;
    }


    .form-tab.role-box,
    .form-tab.role-box .col-md-7 .row {
        display: flex;
        align-items: center;
    }

    /* .form-tab.role-box .col-md-7 .row .col-md-6 {
        width: auto;
        margin-left: 10px;
    } */

    .pm-btn {
        display: flex;
        justify-content: end;
    }

    .pm-btn a:not(:first-child) {
        margin-left: 15px;
    }

    .dt-buttons img {
        width: 25px !important;
    }

    .tab-pane {
        position: relative;
    }

    .add-btns {
        position: absolute;
        right: 40px;
        top: 13px;
        z-index: 999;
    }

    .add-btns>a {
        margin: 0 !important;
    }

    .dataTables_filter {
        width: 200px !important;
        float: none;
        display: inline-block;
        position: absolute;
        top: 13px;
        left: 0;
        padding-left: 15px;
    }

    .dataTables_filter label {
        width: 100%;
        float: none;
        display: flex;
        align-items: center;

    }

    div.dataTables_wrapper div.dataTables_filter input {
        width: 100% !important;
    }

    .dt-buttons {
        float: none;
        margin-bottom: 0;
        position: absolute;
        top: 8px;
        right: 0;
        padding-right: 154px;
    }

    div#NotesDataTableline_wrapper > .dt-buttons {
    float: none;
    margin-bottom: 0;
    position: absolute;
    top: 13px !important;
    right: 52px;
    padding-right: 220px;
}

    .table-responsive {
        margin-top: 40px;
        border: none !important;
    }

    #agreement .add-btns {
        right: 0;
        top: 10px;
    }

    #agreement {
        padding-top: 40px;
    }

    .file-upload.btn.btn-primary {
        position: relative;
        width: 160px;
        text-align: left !important;

    }

    .file-upload.btn.btn-primary input {
        position: absolute;
        top: 0;
        left: 0;
        visibility: hidden;
        height: 100%;
        width: 100%;
    }

    .btn-boxs {
        display: flex;
        justify-content: center;
    }

    .btn-box a,
    .btn-boxs a {
        margin: 0 !important;
        margin-left: 15px !important;
    }

    .btn-box input,
    .btn-boxs input,
    .btn-box button,
    .btn-boxs button {
        margin: 0;
    }

    .modal-body .form-tab .col-md-7 .row>div:not(:first-child):not(:last-child) {
        padding-right: 0;
    }

    .modal-body .form-tab .col-md-7 .row>div:nth-child(1) {
        padding-right: 0;
    }

    /* .row.name-box>div:not(:first-child) {
        padding-left: 0;
    } */

    .federal_tabs>div {
        width: 100% !important;
    }

    @media only screen and (min-width: 421px) and (max-width: 768px) {
        .panel-body {
            margin-top: 0 !important;
        }
    }

    @media (max-width: 1199px) {
        .nav-tabs>li {
            width: 25%;
        }

        section.content-header .col-md-4 {
            display: inline-block;
            width: 33%;
            padding: 0px 5px;
        }
    }

    @media (max-width:992px) {
        .form-tab .col-md-7 {
            padding: 0;
        }
        section.content-header .col-md-4 {
            display: inline-block;
            width: 100%;
            padding: 0px 5px;
        }

        .form-tab .col-md-9 .row>div:not(:last-child),
        .form-tab .col-md-8 .row>div:not(:last-child),
        .form-tab .col-md-7 .row>div:not(:last-child) {
            margin-bottom: 10px;
        }

        .nav-tabs>li {
            width: 50%;
        }

        .modal-body .form-tab .col-md-7 .row>div:not(:first-child):not(:last-child),
        .modal-body .form-tab .col-md-7 .row>div:nth-child(1),
        .modal-body .form-tab .col-md-7,
        .modal-body label {
            padding: 0 15px !important;
        }

        .form-tab .col-md-6 {
            padding: 0;
        }

        .form-tab.subscription label {
            padding: 0 15px !important;
        }

        #myModalcustomershseetAdd .form-horizontal .form-group,
        #myModalcustomershseetAdd .form-horizontal .form-group .row,
        #myModalcustomershseetedit .form-horizontal .form-group,
        #myModalcustomershseetedit .form-horizontal .form-group .row,
        #myModalnotes .form-horizontal .form-group,
        #myModalnotes .form-horizontal .form-group .row,
        #myModalnotesedit .form-horizontal .form-group,
        #myModalnotesedit .form-horizontal .form-group .row {
            margin: 0 !important;
        }

        #myModalcustomershseetAdd .form-horizontal .form-group,
        #myModalnotes .form-horizontal .form-group,
        #myModalnotesedit .form-horizontal .form-group,
        #myModalcustomershseetedit .form-horizontal .form-group {
            margin-bottom: 10px !important;
        }

        .pm-btn {
            padding-left: 15px !important;
            margin-top: 10px;
        }

        /* .row.name-box>div:not(:first-child) {
            padding-left: 15px;
        } */

        .federal_tabs>div .col-md-6 {
            text-align: left !important;
        }

        .nav-tabs.nav-justified {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
        }

        .nav-tabs.nav-justified>li {

            width: 50%;
        }
    }

    @media (max-width: 576px) {
        .form-tab-title {
            width: 100% !important;
            margin: 0 auto !important;
            margin-bottom: 15px !important;
        }

        #notelice .dataTables_filter,
        #conversation .dataTables_filter {
            position: unset;
        }

        .nav-tabs.nav-justified li {
            width: 100%;
            margin-bottom: 5px;
        }
    }

    @media (max-width: 500px) {
        .dataTables_filter {
            position: unset;
        }
    }

    @media (max-width: 480px) {
        .nav-tabs>li {
            width: 100%;
        }

        .active-width {
            width: 100px;
            float: none;
            margin: 5px 0 0 auto !important;
        }

        .table-responsive {
            margin-top: 53px;
        }
    }

    table.dataTable {
    clear: both;
    margin-top: 15px !important;
    margin-bottom: 8px !important;
    max-width: none !important;
    border-collapse: separate !important;
}

    #NotesDataTableline1_wrapper > .dt-buttons {
  float: none;
  margin-bottom: 0;
  position: absolute;
  top: 2px;
  right: 0px;
  padding-right: 160px;
}

@media (max-width: 1306px) {
    #exTab2 > ul#myTab > li > a {
        font-size: 14px !important;
    }
}

.table-responsive {
    margin-top: 24px;
    border: none !important;
}

div.dataTables_wrapper div.dataTables_info {
    margin-bottom: 20px !important;
}

div.dataTables_wrapper div.dataTables_paginate {
    margin-top: 10px !important;
}

.add-btns {
    right: 10px !important;
   
}

.dt-buttons {
    top: 10px !important;
    padding-right: 140px !important;
}

.form-control, .form-control-insu
 {
    border: 2px solid #29abe2 !important;
 }

 #myModalnotes .form-control, .form-control-insu, #myModalnotesedit .form-control, .form-control-insu
 {
    border: 2px solid #29abe2 !important;
    border-radius:0 !important;
    background-color: white !important;
 }
@media (max-width: 1200px) {

#exTab2 > ul#myTab > li {
    width: calc(22.66666% - -9px) !important;
    margin: 3px 3px !important;
    padding: 0 !important;
}


}

</style>
<?php
  $segments = request()->segments();
   $employeeID = Auth::user()->id;
  $userrights=DB::table('employees')->where('id',$employeeID)->first();
?>
<div class="main">
    <div class="">
        <section class="content-header" style="">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-4">

                        <div class="new_company_name" style="background:linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;border-radius: 10px!important;">
                            <a href="{{url('/employee/empagent')}}" style="color: black;">
                                <lable> {{ $agent['usertype'] }} ID :</lable> {{$agent->agent_id}}
                            </a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="new_company_name" style="background:linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;border-radius: 10px!important;">
                            <p>
                                <lable> Name :</lable> @if($agent['usertype'] == 'Agent') {{$agent->fname}} {{$agent->lname}} @else {{ $agent->company_name }} @endif
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="new_company_name" style="background:linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;border-radius: 10px!important;">
                            <p>
                                <lable> Type :</lable> {{$agent['usertype']}}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </section>
        <div class="container-fluid">
            <div class="panel">
                <div class="panel-body">
                    @if (session()->has('success'))
                    <div class="alert alert-success alert-dismissable">{{ session()->get('success') }}</div>
                    @endif
                    @if (session()->has('error'))
                    <div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>
                    @endif
                  @php
                        $activeTab = (int) request('tab', 1);

                        // Allow only tabs 1 to 18
                        if ($activeTab < 1 || $activeTab > 18) {
                            $activeTab = 1;
                        }

                        for ($i = 1; $i <= 18; $i++) {
                            ${'active' . $i} = ($activeTab == $i) ? 'active' : '';
                        }
                    @endphp
                    <div id="exTab2" class="tab-form">
                        <ul class="nav nav-tabs" id="myTab" style="display:flex;flex-wrap:wrap">
                            <li class="{{$active1}}"><a href="#1" data-toggle="tab">Basic Info</a></li>
                            <li class="{{$active2}}"><a href="#2" data-toggle="tab">Contact</a></li>
                            <li class="{{$active12}}"><a href="#12" data-toggle="tab">Formation</a></li>
                            <li class="{{$active3}}"><a href="#3" data-toggle="tab">Security</a></li>
                            <li class="{{$active10}}"><a href="#10" data-toggle="tab">User Rights</a></li>
                            <li class="{{$active4}}"><a href="#4" data-toggle="tab">Dues</a></li>
                            <li class="{{$active6}}"><a href="#6" data-toggle="tab">Agreement / License</a></li>
                            <li class="{{$active5}}"><a href="#5" data-toggle="tab">Product</a></li>
                            <li class="{{$active11}}"><a href="#11" data-toggle="tab">Represent</a></li>
                            @if($agent->usertype == 'Agency')
                            <li class="{{$active9}}"><a href="#9" data-toggle="tab">Agent - EE - User</a></li>
                            @endif
                            <li class="{{$active13}}"><a href="#13" data-toggle="tab">Member</a></li>
                            <li class="{{$active18}}"><a href="#18" data-toggle="tab">E & O Ins.</a></li>
                            <li class="{{$active15}}"><a href="#15" data-toggle="tab">Business</a></li>
                            <li class="{{$active7}}"><a href="#7" data-toggle="tab">History</a></li>
                            <li class="{{$active14}}"><a href="#14" data-toggle="tab">Account</a></li>
                            <li class="{{$active16}}"><a href="#16" data-toggle="tab">2</a></li>
                            <li class="{{$active17}}"><a href="#17" data-toggle="tab">3</a></li>
                            <li class="{{$active8}}"><a href="#8" data-toggle="tab">Other</a></li>
                        </ul>
                        <div class="tab-content">

                            <input type="hidden" id="adminformId" value="{{$agent->id}}">
                            <div class="tab-pane {{$active1}}" id="1">
                                <form method="post" class="" id="editAgentForm" action="{{route('empupdate',$agent->id)}}" enctype="multipart/form-data">
                                    {{csrf_field()}} {{method_field('PATCH')}}
                                    <input type="hidden" name="tabtoredirect" value="1">
                                    <div class="form-tab-title">
                                        <h4>Basic Information</h4>
                                    </div>
                                    <div class="form-tab role-box">
                                        <label class="col-md-3 ">Role :</label>
                                        <div class="col-md-7">
                                            <div class="row">
                                                <div class="col-md-4" style="">
                                                    <select class="form-control" disabled="">
                                                        <option>Agent</option>
                                                        <option selected="">Agency</option>
                                                        </select>
                                                    <input class="form-control" name="type" id="type" type="hidden" value="Agency">
                                                </div>
                                                <div class="col-md-8">
                                                    <label class="col-md-4" style="padding-top:5px;">Agent ID : </label>
                                                    <div class="col-lg-6 col-md-8 pr-0">
                                                        <div class="">
                                                            <div class="">
                                                                <input class="form-control" name="agent_id" id="agent_id" type="text" value="{{$agent->agent_id}}" readonly="">
                                                                @if ($errors->has('agent_id'))
                                                                <span class="help-block">
                                                                    <strong>{{ $errors->first('agent_id') }}</strong>
                                                                </span>
                                                                @endif
                                                                <div class="agentIDError" role="alert" style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                    </div>
                                    

                                    @if($agent->usertype == 'Agent')
                                    <div class="form-tab">
                                        <label class="col-md-3">Name :</label>
                                        <div class="col-md-7">
                                            <div class="row">
                                                <div class="col-md-2">
                                                    <select name="typename" id="typename" class="form-control">
                                                        <option value="mr" @if($agent->type == 'mr') selected @endif>Mr.</option>
                                                        <option value="mrs" @if($agent->type == 'mrs') selected @endif>Mrs.</option>
                                                        <option value="miss" @if($agent->type == 'miss') selected @endif>Miss.</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4 {{ $errors->has('fname') ? ' has-error' : '' }}">
                                                    <input type="text" name="fname" id="fname" value="{{$agent->fname}}" class="form-control" placeholder="First Name">
                                                    @if ($errors->has('fname'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('fname') }}</strong>
                                                    </span>
                                                    @endif
                                                </div>
                                                <div class="col-md-2 ">
                                                    <input type="text" name="mname" id="mname" value="{{$agent->mname}}" class="form-control" placeholder="M" maxlength="1">

                                                </div>
                                                <div class="col-md-4 {{ $errors->has('lname') ? ' has-error' : '' }}">
                                                    <input type="text" name="lname" id="lname" value="{{$agent->lname}}" class="form-control" placeholder="Last Name">
                                                    @if ($errors->has('lname'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('lname') }}</strong>
                                                    </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                                    </div>
                                    @endif

                                    <div class="form-tab {{ $errors->has('company_name') ? ' has-error' : '' }}" @if($agent->usertype == 'Agent') style="display:none" @endif>
                                        <label class="col-md-3">Company Name : <small>(Legal Name)</small></label>
                                        <div class="col-md-7">
                                            <input type="text" value="{{$agent->company_name}}" class="form-control" name="company_name" placeholder="Company Name">
                                            @if ($errors->has('company_name'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('company_name') }}</strong>
                                            </span>
                                            @endif
                                        </div>
                                        <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                                    </div>

                                    <div class="form-tab {{ $errors->has('agency_name') ? ' has-error' : '' }}" @if($agent->usertype == 'Agent') style="display:none" @endif>
                                        <label class="col-md-3">Business Name :<small>(DBA)</small></label>
                                        <div class="col-md-7">
                                            <input type="text" value="{{$agent->agency_name}}" class="form-control" name="agency_name" placeholder="Business Name">
                                            @if ($errors->has('agency_name'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('agency_name') }}</strong>
                                            </span>
                                            @endif
                                        </div>
                                        <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                                    </div>

                                    <div class="form-tab {{ $errors->has('basic_address1') ? ' has-error' : '' }}">
                                        <label class="col-md-3">Address 1 :</label>
                                        <div class="col-md-7">
                                            <input type="text" class="form-control" name="basic_address1" value="{{$agent->basic_address1}}" id="basic_address1">
                                            <!--<textarea class="form-control" onchange="FillPhical1(this.form)" name="basic_address1" rows="1" placeholder="Address 1">{{$agent->basic_address1}}</textarea>-->
                                            @if ($errors->has('basic_address1'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('basic_address1') }}</strong>
                                            </span>
                                            @endif
                                        </div>
                                        <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                                    </div>

                                    <div class="form-tab">
                                        <label class="col-md-3"> Address 2 :</label>
                                        <div class="col-md-7">
                                            <input type="text" class="form-control" name="basic_address2" value="{{$agent->basic_address2}}" id="basic_address2">
                                            <!-- <textarea class="form-control" onchange="FillPhical1(this.form)" name="basic_address2" id="basic_address2" rows="1" placeholder="Address 2">{{$agent->basic_address2}}</textarea> -->
                                        </div>
                                    </div>

                                    <div class="form-tab {{ $errors->has('country') ? ' has-error' : '' }}">
                                        <label class="col-md-3">Country :</label>
                                        <div class="col-md-7">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <select name="basic_country" id="basic_country" data-country="{{$agent->basic_country}}" class="form-control bfh-countries countryId" placeholder="State">

                                                    </select>
                                                    @if ($errors->has('basic_country'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('basic_country') }}</strong>
                                                    </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-tab">
                                        <label class="col-md-3">City / State / Zip :</label>
                                        <div class="col-md-7">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <input type="text" onchange="FillPhical1(this.form)" value="{{$agent->basic_city}}" name="basic_city" id="basic_city" class="form-control" placeholder="City">
                                                    @if ($errors->has('basic_city'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('basic_city') }}</strong>
                                                    </span>
                                                    @endif
                                                </div>
                                                <div class="col-md-4">


                                                    <?php
                                                    $allstate = DB::table('statemaster')->where('countrycode', $agent->basic_country)->get();

                                                    ?>
                                                    <select id="basic_state" name="basic_state" class="form-control  bfh-states1" data-country="countries_states1" data-state="{{ $agent->basic_state }}">
                                                        @foreach($allstate as $allstlist)
                                                        <option value="{{$allstlist->code}}" <?php if ($allstlist->code == $agent->basic_state) : ?> selected="selected" <?php endif; ?>>{{$allstlist->code}}</option>
                                                        @endforeach
                                                    </select>

                                                    <select id="state" name="basic_state" class="form-control  bfh-states1" data-country="countries_states1" data-state="{{ $agent->basic_state }}" style="display: none;">

                                                    </select>


                                                    @if ($errors->has('basic_state'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('basic_state') }}</strong>
                                                    </span>
                                                    @endif
                                                </div>
                                                <div class="col-md-4">
                                                    <input type="text" value="{{$agent->basic_zip}}" onchange="FillPhical1(this.form)" name="basic_zip" id="basic_zip" class="form-control" placeholder="Zip">
                                                    @if ($errors->has('basic_zip'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('basic_zip') }}</strong>
                                                    </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                                    </div>

                                    <div class="form-tab">
                                        <label class="col-md-3">Telephone 1 :</label>
                                        <div class="col-md-7">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <input type="tel" onchange="FillPhical1(this.form)" value="{{$agent->basic_telephone1}}" id="basic_telephone1" name="basic_telephone1" class="form-control" data-country="countries_states1" placeholder="(000)000-0000">
                                                    @if ($errors->has('basic_telephone1'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('basic_telephone1') }}</strong>
                                                    </span>
                                                    @endif
                                                </div>
                                                <div class="col-md-4">
                                                    <select name="basic_telephone_type1" onchange="FillPhical1(this.form)" id="basic_telephone_type1" class="form-control" placeholder="">
                                                        <option value="Mobile" @if($agent->basic_telephone_type1=='Mobile') selected @endif>Mobile</option>
                                                        <option value="Office" @if($agent->basic_telephone_type1=='Office') selected @endif>Office</option>
                                                        <option value="Res" @if($agent->basic_telephone_type1=='Res') selected @endif>Res</option>
                                                    </select>
                                                    @if ($errors->has('basic_telephone_type1'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('basic_telephone_type1') }}</strong>
                                                    </span>
                                                    @endif
                                                </div>
                                                <div class="col-md-4">
                                                    <input class="form-control fsc-input" onchange="FillPhical1(this.form)" @if($agent->basic_telephone_type1=='Office') @else readonly="" @endif id="basic_ext1" onkeypress="return isNumberKey(event)" name="basic_ext1" value="{{ $agent->basic_ext1}}" placeholder="Ext" type="text">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                                    </div>

                                    <div class="form-tab">
                                        <label class="col-md-3">Telephone 2 :</label>
                                        <div class="col-md-7">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <input type="tel" onchange="FillPhical1(this.form)" value="{{$agent->basic_telephone2}}" id="basic_telephone2" name="basic_telephone2" class="form-control" data-country="countries_states1" placeholder="(000)000-0000">
                                                    @if ($errors->has('basic_telephone2'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('basic_telephone2') }}</strong>
                                                    </span>
                                                    @endif
                                                </div>
                                                <div class="col-md-4">
                                                    <select name="basic_telephone_type2" onchange="FillPhical1(this.form)" id="basic_telephone_type2" class="form-control" placeholder="">
                                                        <option value="Mobile" @if($agent->basic_telephone_type2=='Mobile') selected @endif>Mobile</option>
                                                        <option value="Office" @if($agent->basic_telephone_type2=='Office') selected @endif>Office</option>
                                                        <option value="Res" @if($agent->basic_telephone_type2=='Res') selected @endif>Res</option>
                                                    </select>
                                                    @if ($errors->has('basic_telephone_type2'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('basic_telephone_type2') }}</strong>
                                                    </span>
                                                    @endif
                                                </div>
                                                <div class="col-md-4">
                                                    <input class="form-control fsc-input" onchange="FillPhical1(this.form)" @if($agent->basic_telephone_type2=='Office') @else readonly="" @endif id="basic_ext2" onkeypress="return isNumberKey(event)" name="basic_ext2" value="{{$agent->basic_ext2}}" placeholder="Ext" type="text">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-tab">
                                        <label class="col-md-3">Email :</label>
                                        <div class="col-md-7">
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <input type="text" value="{{$agent->basic_email}}" id="basic_email" name="basic_email" class="form-control" placeholder="Email">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-tab">
                                        <label class="col-md-3">Fax :</label>
                                        <div class="col-md-7">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <input type="tel" value="{{$agent->basic_fax}}" id="basic_fax" name="basic_fax" class="form-control" data-country="countries_states1" placeholder="(000) 000-0000">
                                                    @if ($errors->has('basic_fax'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('basic_fax') }}</strong>
                                                    </span>
                                                    @endif
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                   
                                    <div class="form-tab">
                                        <label class="col-md-3">Status : </label>
                                        <div class="col-md-7">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <select name="adminstatus" id="adminstatus" class="form-control fsc-input @if ($agent->status == '1') Green @elseif ($agent->status == '2') Hold @else Red @endif">
                                                        <option value="0" class="Red" @if($agent->status=='0') selected @endif>Inactive</option>
                                                        <option value="1" class="Green" @if($agent->status=='1') selected @endif>Active</option>
                                                        <option value="2" class="Hold" @if($agent->status=='2') selected @endif>Hold</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>



                                    <div class="form-tab-title">
                                        <h4>Physical Location Address</h4>
                                    </div>

                                    <div class="form-tab">
                                        <div class="col-md-3"></div>
                                        <div class="col-md-7">
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <input type="checkbox" @if($agent->same_physical) checked @endif class="" id="billingphical" name="billingphical" onclick="FillPhical(this.form)" value="1"> <label style="margin-left:35px;padding-top: 2px !important;">Same As Company Address</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-tab">
                                        <label class="col-md-3">Physical Address 1 :</label>
                                        <div class="col-md-7">
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control" id="physical_1" name="physical_1" value="{{ $agent->physical_1}}" @if($agent->same_physical) readonly @endif>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-tab">
                                        <label class="col-md-3">Physical Address 2 :</label>
                                        <div class="col-md-7">
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control" id="physical_2" name="physical_2" value="{{ $agent->physical_2}}" @if($agent->same_physical) readonly @endif>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-tab">
                                        <label class="col-md-3">City / State / Zip :</label>
                                        <div class="col-md-7">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <input name="physical_city" value="{{ $agent->physical_city}}" type="text" id="physical_city" class="form-control" @if($agent->same_physical) readonly @endif>
                                                </div>

                                                <div class="col-md-4">
                                                    @if($agent->same_physical)
                                                    <input name="physical_state" value="{{ $agent->physical_state}}" type="text" id="physical_state" class="form-control" @if($agent->physical_state) readonly @endif>
                                                    @else
                                                    <select name="physical_state" id="physical_state" class="form-control   bfh-states" data-country="countries_states1" data-state="{{$agent->physical_state}}" @if($agent->same_physical) readonly style="pointer-events:none;appearance:none;" @endif >

                                                    </select>
                                                    @endif
                                                </div>
                                                <div class="col-md-4">
                                                    <input name="physical_zip" onkeypress="return isNumberKey(event)" value="{{ $agent->physical_zip}}" type="text" id="physical_zip" @if($agent->basic_country == 'USA') maxlength="5" minlength="5" @else maxlength="6" minlength="6" @endif class="form-control" @if($agent->same_physical) readonly @endif>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-tab">
                                        <label class="control-label col-md-3">County :</label>

                                        <div class="col-md-7">
                                            <div class="row" id="selectphicaladdress">
                                                <div class="col-md-4">
                                                    <select name="physical_county" id="physical_county" class="form-control">
                                                        <option value="">Select</option>
                                                        @foreach($taxstate as $v)
                                                        <option value="{{$v->county}}" @if($v->county==$agent->physical_county) selected @endif>{{$v->county}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                   <input name="physical_countyno" value="{{ $agent->physical_county_no}}" type="text" id="physical_county_no" class="form-control" readonly="">
                                                </div>
                                            </div>
                                            

                                        </div>

                                    </div>


                                    <div class="form-tab">
                                        <div class="modal-footer" style="border: none;">
                                            <div class="btn-box" style="display:flex; margin-top:10px;">
                                                <ul>
                                                    <li><button type="submit" class="btn_new_save">Save</button></li>
                                                    <li><a href="{{url('/employee/empagent')}}" class="btn btn_new_cancel"> Cancel </a></li>
                                                </ul>
                                                <!-- <button type="button" class="btn btn-primary1 btn_new_update_email" style="width:30%;" id="update_email">Update Email</button> -->
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <div class="tab-pane {{$active2}}" id="2">
                                <div class="continfo_tabs_main">

                                    <div class="add-btns">
                                        <a class="btn btn-primary note contact-table pull-right" data-toggle="modal" data-target="#addContact">Add Contact</a>
                                        <span class="recordContact" style="display: none; padding: 15px; margin-bottom: 20px; border: 1px solid transparent; font-size: 18px; color: #00a65a !important; border-radius: 3px; font-weight: 600;"></span>
                                    </div>
                                    <div id="addContactTable">
                                        <div class="table-responsive">
                                            <table class="table table-hover table-bordered dataTable no-footer text-left" id="ContactDataTable">
                                                <thead class="table-thead">
                                                    <tr>
                                                        <th style="text-align: center;width: 20px;">No</th>
                                                        <th style="text-align: center;width: 70px;">Agent ID</th>
                                                        <th style="text-align: center;width: 250px;">Name</th>
                                                        <th style="text-align: center;width: 20px;">Country</th>
                                                        <th style="text-align: center;width: 120px;">Telephone</th>
                                                        <th style="text-align: center;width: 120px;">Fax</th>
                                                        <th style="text-align: center;width: 190px;">Email</th>
                                                        <th style="text-align: center;width: 50px;" class="noExport">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                @foreach ($agentContactData as $agt)
                                                    <tr>
                                                        <td style="text-align: center">{{ $loop->index + 1 }}</td>
                                                        <td style="text-align: center">{{ $agt->agent_dmi_id }}
                                                        </td>
                                                        <td style="white-space: nowrap;">{{ ucfirst($agt->nametype) }} {{ ucfirst($agt->fname) }} @if($agt->mname !== '') {{ ucfirst($agt->mname) }} @endif {{ ucfirst($agt->lname) }}</td>
                                                        <td style="">{{ $agt->country }}
                                                        </td>
                                                        <td style="text-align: center">{{ $agt->telephone1 }}</td>
                                                        <td style="text-align: center">{{ $agt->fax }}
                                                        </td>
                                                        <td>{{ $agt->email }}
                                                        </td>
                                                        <td style="text-align:center;">
                                                            <a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" data-toggle="modal" data-target="#editContact" onclick="getContact({{ $agt->id }})" data-id="{{ $agt->id }}"><i class="fa fa-edit" ></i></a>

                                                            <a class="btn-action btn-delete" style="background:transparent" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                            {event.preventDefault(); document.getElementById('delete_id_{{$agt->id}}').submit(); } else{event.preventDefault(); }" href="#"><i class="fa fa-trash" style="color: #ef1010"></i></a>


                                                            <form action="{{ route('empdeleteAgentContactInfo', $agt->id) }}" method="post" style="display:none" id="delete_id_{{ $agt->id }}"> {{ csrf_field() }} {{ method_field('POST') }}
                                                                <input type="hidden" name="agent_id" id="agent_id" value="{{ $agt->id }}">
                                                            </form>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div id="addContact" class="modal fade" role="dialog">
                                <div class="modal-dialog" style="width: 800px;">

                                    <!-- Modal content-->
                                    <div class="modal-content note">
                                        <div class="modal-header">
                                            <span class="pull-left col-md-4" style="font-weight:700;">{{$agent->agent_id}}</span>
                                            <h4 class="modal-title col-md-4" style="font-weight:700;">Add Contact</h4>
                                            <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$agent->fname}} @if($agent->mname) {{$agent->mname}} @endif {{$agent->lname}}</span>
                                            <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                        </div>
                                        <form action="" method="post">
                                            {{ csrf_field() }}
                                            <input type="hidden" id="dmiagent_id" value="{{$agent->agent_id}}">
                                            <div class="modal-body" style="width: 100%;">
                                                <div class="row">
                                                    <div class="form-tab">
                                                        <label class="col-md-3">Name : <span class="star-required"></span></label>
                                                        <div class="col-md-8">
                                                            <div class="row name-box">
                                                                <div class="col-md-2 pr-0">
                                                                    <select name="typename" id="typename1" onchange="checkasterisk('typename1');" class="form-control">
                                                                        <option value="mr">Mr.</option>
                                                                        <option value="mrs">Mrs.</option>
                                                                        <option value="miss">Miss.</option>
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-4 pr-0 {{ $errors->has('fname') ? ' has-error' : '' }}">
                                                                    <input type="text" name="fname" id="fname1" onkeyup="checkasterisk('fname1');" class="form-control" placeholder="First Name">
                                                                    @if ($errors->has('fname'))
                                                                    <span class="help-block">
                                                                        <strong>{{ $errors->first('fname') }}</strong>
                                                                    </span>
                                                                    @endif
                                                                </div>
                                                                <div class="col-md-2 {{ $errors->has('mname') ? ' has-error' : '' }}">
                                                                    <input type="text" name="mname" id="mname1" class="form-control" placeholder="M">
                                                                    @if ($errors->has('mname'))
                                                                    <span class="help-block">
                                                                        <strong>{{ $errors->first('mname') }}</strong>
                                                                    </span>
                                                                    @endif
                                                                </div>
                                                                <div class="col-md-4 pl-0 {{ $errors->has('lname') ? ' has-error' : '' }}">
                                                                    <input type="text" name="lname" id="lname1" onkeyup="checkasterisk('lname1');" class="form-control" placeholder="Last Name">
                                                                    @if ($errors->has('lname'))
                                                                    <span class="help-block">
                                                                        <strong>{{ $errors->first('lname') }}</strong>
                                                                    </span>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-1 businesasterisk" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                                    </div>
                                                    <div class="form-tab">
                                                        <div class="col-md-3"></div>
                                                        <div class="col-md-8">
                                                            <input type="checkbox" class="" id="billingcontact" name="billingcontact" onclick="Fillcontactadd(this.form)"> <label style="padding-top: 3px !important;margin-left: 35px;">Same As Company Address1</label>
                                                        </div>
                                                    </div>

                                                    <div class="form-tab {{ $errors->has('address1') ? ' has-error' : '' }}">
                                                        <label class="col-md-3">Address 1 : <span class="star-required"></span></label>
                                                        <div class="col-md-8 {{ $errors->has('address1') ? ' has-error' : '' }}">
                                                            <input type="text" name="address1" id="address1" class="form-control" value="" placeholder="Address 1">
                                                            @if ($errors->has('address1'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('address1') }}</strong>
                                                            </span>
                                                            @endif
                                                        </div>
                                                        <div class="col-lg-1 purchase_estimate_date-asteriskaddress1 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                                    </div>

                                                    <div class="form-tab">
                                                        <label class="col-md-3">Address 2 :</label>
                                                        <div class="col-md-8 {{ $errors->has('address2') ? ' has-error' : '' }}">
                                                            <input type="text" name="address2" id="address2" class="form-control" placeholder="Address 2">
                                                            @if ($errors->has('address2'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('address2') }}</strong>
                                                            </span>
                                                            @endif
                                                        </div>
                                                        <!-- <div class="col-lg-1 purchase_estimate_date-asteriskaddress2 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->
                                                    </div>


                                                    <div class="form-tab {{ $errors->has('country') ? ' has-error' : '' }}">
                                                        <label class="col-md-3">Country : <span class="star-required"></span></label>
                                                        <div class="col-md-8">

                                                            <select name="country" id="countries_states1" data-country="USA" class="form-control countryId1 bfh-countries" placeholder="State">

                                                            </select>
                                                            @if ($errors->has('country'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('country') }}</strong>
                                                            </span>
                                                            @endif

                                                        </div>
                                                        <div class="col-lg-1 purchase_estimate_date-asteriskcountries_states1 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                                    </div>

                                                    <div class="form-tab">
                                                        <div class="col-md-3"></div>
                                                        <div class="col-md-8">
                                                            <input type="checkbox" class="" id="billingcity" name="billingcity" onclick="Fillcity(this.form)"> <label style="padding-top: 3px !important;margin-left: 35px;">Same As Company City </label>
                                                        </div>
                                                    </div>

                                                    <div class="form-tab {{ $errors->has('city') ? ' has-error' : '' }}{{ $errors->has('state') ? ' has-error' : '' }}{{ $errors->has('zip') ? ' has-error' : '' }}">
                                                        <label class="col-md-3">City / State / Zip : <span class="star-required"></span></label>
                                                        <div class="col-md-8">
                                                            <div class="row">
                                                                <div class="col-md-4 {{ $errors->has('city') ? ' has-error' : '' }}">
                                                                    <input type="text" name="city" id="city" onkeyup="checkasterisk('city');" class="form-control" placeholder="City">
                                                                    @if ($errors->has('city'))
                                                                    <span class="help-block">
                                                                        <strong>{{ $errors->first('city') }}</strong>
                                                                    </span>
                                                                    @endif
                                                                </div>

                                                                <div class="col-md-4">
                                                                    <select id="statess" name="statess" class="form-control bfh-states states1" data-country="countries_states1" data-state="{{$agent->state}}">

                                                                    </select>
                                                                    @if ($errors->has('state'))
                                                                    <span class="help-block">
                                                                        <strong>{{ $errors->first('state') }}</strong>
                                                                    </span>
                                                                    @endif
                                                                </div>

                                                                <div class="col-md-4 {{ $errors->has('zip') ? ' has-error' : '' }}">
                                                                    <input type="text" id="zip" name='zip' class="form-control" placeholder="Zip">
                                                                    @if ($errors->has('zip'))
                                                                    <span class="help-block">
                                                                        <strong>{{ $errors->first('zip') }}</strong>
                                                                    </span>
                                                                    @endif
                                                                </div>

                                                            </div>
                                                            
                                                        </div>
                                                        <div class="col-lg-1 purchase_estimate_date-asteriskstates1 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                                    </div>

                                                    <div class="form-tab">
                                                        <div class="col-md-3"></div>
                                                        <div class="col-md-8">
                                                            <input type="checkbox" class="" id="billingtelephone" name="billingtelephone" onclick="Filltelephone(this.form)"> <label style="padding-top: 3px !important;margin-left: 35px;">Same As Company Telephone</label>
                                                        </div>
                                                    </div>

                                                    <div class="form-tab {{ $errors->has('telephone1') ? ' has-error' : '' }} {{ $errors->has('telephone_type1') ? ' has-error' : '' }}">
                                                        <label class="col-md-3">Telephone 1 : <span class="star-required"></span></label>
                                                        <div class="col-md-8">
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <input type="text" class="form-control" data-country="countries_states1" name="telephone1" id="telephone1" onkeyup="checkasterisk('telephone1');" placeholder="Telephone No">
                                                                    @if ($errors->has('telephone1'))
                                                                    <span class="help-block">
                                                                        <strong>{{ $errors->first('telephone1') }}</strong>
                                                                    </span>
                                                                    @endif
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <select name="telephone_type1" id="telephone_type1" onchange="checkasterisk('telephone_type1');" class="form-control" placeholder="">
                                                                        <option value="">Select</option>
                                                                        <option value='Mobile'>Mobile</option>
                                                                        <option value='Home'>Home</option>
                                                                        <option value='Work'>Work</option>
                                                                        <option value='Office'>Office</option>
                                                                        <option value='Other'>Other </option>
                                                                    </select>
                                                                    @if ($errors->has('telephone_type1'))
                                                                    <span class="help-block">
                                                                        <strong>{{ $errors->first('telephone_type1') }}</strong>
                                                                    </span>
                                                                    @endif
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <input type="text" class="form-control" id="ext1" onkeypress="return isNumberKey(event)" readOnly name='ext1' placeholder="Extension">
                                                                </div>
                                                            </div>
                                                            
                                                        </div>
                                                        <div class="col-lg-1 business_asterisk" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                                    </div>


                                                    <div class="form-tab {{ $errors->has('telephone2') ? ' has-error' : '' }} {{ $errors->has('telephone_type2') ? ' has-error' : '' }}">
                                                        <label class="col-md-3">Telephone 2 :</label>
                                                        <div class="col-md-8">
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <input type="text" class="form-control" data-country="countries_states1" name="telephone2" id="telephone2" onkeyup="checkasterisk('telephone2');" placeholder="Telephone No">
                                                                    @if ($errors->has('telephone2'))
                                                                    <span class="help-block">
                                                                        <strong>{{ $errors->first('telephone2') }}</strong>
                                                                    </span>
                                                                    @endif
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <select name="telephone_type2" id="telephone_type2" onkeyup="checkasterisk('telephone_type2');" class="form-control" placeholder="">
                                                                        <option value="">Select</option>
                                                                        <option value='Mobile'>Mobile </option>
                                                                        <option value='Home'>Home </option>
                                                                        <option value='Work'>Work </option>
                                                                        <option value='Office'>Office </option>
                                                                        <option value='Other'>Other </option>
                                                                    </select>
                                                                    @if ($errors->has('telephone_type2'))
                                                                    <span class="help-block">
                                                                        <strong>{{ $errors->first('telephone_type2') }}</strong>
                                                                    </span>
                                                                    @endif
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <input type="text" class="form-control" id="ext2" onkeypress="return isNumberKey(event)" readOnly name='ext2' placeholder="Extension">
                                                                </div>
                                                            </div>
                                                            
                                                        </div>
                                                        <!-- <div class="col-lg-1 insuranceasterisk" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->
                                                    </div>


                                                    <div class="form-tab {{ $errors->has('fax') ? ' has-error' : '' }}">
                                                        <label class="col-md-3">Fax :</label>
                                                        <div class="col-md-8">
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <input type="text" class="form-control " data-country="countries_states1" id="fax" name="fax" placeholder="Fax">
                                                                    @if ($errors->has('fax'))
                                                                    <span class="help-block">
                                                                        <strong>{{ $errors->first('fax') }}</strong>
                                                                    </span>
                                                                    @endif

                                                                </div>
                                                                <div class="col-lg-1 purchase_estimate_date-asteriskfax error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                                            </div>
                                                        </div>
                                                        </div>

                                                    <div class="form-tab">
                                                        <div class="col-md-3"></div>
                                                        <div class="col-md-8">
                                                            <input type="checkbox" class="" id="billingemail" name="billingemail" onclick="Fillemail(this.form)"> <label style="padding-top: 3px !important;margin-left: 35px;">Same As Company Email</label>
                                                        </div>
                                                    </div>

                                                    <div class="form-tab {{ $errors->has('email') ? ' has-error' : '' }}">
                                                        <label class="col-md-3">Email : <span class="star-required"></span></label>
                                                        <div class="col-md-8">
                                                            <input type="text" class="form-control" id="email" name="email" placeholder="Email">
                                                            @if ($errors->has('email'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('email') }}</strong>
                                                            </span>
                                                            @endif
                                                            <div class="emailError" role="alert" style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;"></div>
                                                        </div>
                                                        <div class="col-lg-1 purchase_estimate_date-asteriskemail error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                                    </div>

                                                    <div class="form-tab-button">
                                                        <div class="btn-boxs">
                                                            <input type="button" class="btn_new_save" id="addContactInfo" name="submit" value="Save">

                                                            <a data-dismiss="modal" class="btn btn_new_cancel"> Cancel</a>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <div id="editContact" class="modal fade" role="dialog">
                                <div class="modal-dialog" style="width: 800px;">

                                    <!-- Modal content-->
                                    <div class="modal-content note">
                                        <div class="modal-header">
                                            <span class="pull-left col-md-4 modal-heading" style=" ">{{$agent->agent_id}}</span>
                                            <h4 class="modal-title col-md-4 modal-heading" style=" ">Edit Contact</h4>
                                            <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{$agent->fname}} @if($agent->mname) {{$agent->mname}} @endif {{$agent->lname}}</span>
                                            <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                        </div>
                                        <form action="" method="post">
                                            {{ csrf_field() }}
                                            <div class="modal-body" style="width: 100%;">
                                                <input name="editcontactid" value="" type="hidden" placeholder="" id="editcontactid" class="form-control">
                                                <div class="col-md-12">
                                                    <div class="form-tab name-box">
                                                        <label class="col-md-3">Name : </label>
                                                        <div class="col-md-9">
                                                            <div class="row">
                                                                <div class="col-md-2 pr-0">

                                                                    <select name="edit_typename" id="edit_typename" class="form-control">
                                                                        <option value="mr">Mr.</option>
                                                                        <option value="mrs">Mrs.</option>
                                                                        <option value="miss">Miss.</option>
                                                                    </select>

                                                                </div>
                                                                <div class="col-md-4 pr-0  {{ $errors->has('edit_fname') ? ' has-error' : '' }}">
                                                                    <input type="text" name="edit_fname" id="edit_fname" class="form-control" placeholder="First Name">
                                                                    @if ($errors->has('edit_fname'))
                                                                    <span class="help-block">
                                                                        <strong>{{ $errors->first('edit_fname') }}</strong>
                                                                    </span>
                                                                    @endif
                                                                </div>
                                                                <div class="col-md-2  {{ $errors->has('edit_mname') ? ' has-error' : '' }}">
                                                                    <input type="text" name="edit_mname" id="edit_mname" class="form-control" placeholder="Middle">
                                                                    @if ($errors->has('edit_mname'))
                                                                    <span class="help-block">
                                                                        <strong>{{ $errors->first('edit_mname') }}</strong>
                                                                    </span>
                                                                    @endif
                                                                </div>
                                                                <div class="col-md-4 pl-0{{ $errors->has('edit_lname') ? ' has-error' : '' }}">
                                                                    <input type="text" name="edit_lname" id="edit_lname" class="form-control" placeholder="Last Name">
                                                                    @if ($errors->has('edit_lname'))
                                                                    <span class="help-block">
                                                                        <strong>{{ $errors->first('edit_lname') }}</strong>
                                                                    </span>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-tab">
                                                        <div class="col-md-3"></div>
                                                        <div class="col-md-6">
                                                            <div class="row">
                                                                <div class="col-md-11" style="display: flex;">
                                                                    <input type="checkbox" id="billingcontactedit" name="billingcontact" 
                                                                        onclick="Fillcontactedit(this)">
                                                                    <label for="billingcontactedit" style="padding-top: 3px !important;;margin-left: 35px;">Same As Basic Address</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    </div>
                                                
                                                <div class="col-md-12">
                                                    <div class="form-tab {{ $errors->has('edit_address1') ? ' has-error' : '' }}">
                                                        <label class="col-md-3">Address 1 : </label>
                                                        <div class="col-md-9">
                                                            <input type="text" class="form-control" id="edit_address1" name="edit_address1" placeholder="Address 1" value="">
                                                            <!--<textarea class="form-control" rows="1" id="edit_address1" name="edit_address1" placeholder="Address 1"></textarea>-->
                                                            @if ($errors->has('edit_address1'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('edit_address1') }}</strong>
                                                            </span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-tab">
                                                        <label class="col-md-3">Address 2 :</label>
                                                        <div class="col-md-9">
                                                            <input type="text" class="form-control" id="edit_address2" name="edit_address2" placeholder="Address 2" value="">
                                                            <!--<textarea class="form-control" rows="1" id="edit_address2" name="edit_address2" placeholder="Address 2"></textarea>-->
                                                            @if ($errors->has('address2'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('address2') }}</strong>
                                                            </span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-tab {{ $errors->has('edit_country') ? ' has-error' : '' }}">
                                                        <label class="col-md-3">Country : </label>
                                                        <div class="col-md-9">
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <select name="edit_country" id="edit_countries_states1" data-country="USA" class="form-control bfh-countries" placeholder="State">

                                                                    </select>
                                                                    @if ($errors->has('edit_country'))
                                                                    <span class="help-block">
                                                                        <strong>{{ $errors->first('edit_country') }}</strong>
                                                                    </span>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                <div class="form-tab">
                                                    <div class="col-md-3"></div>
                                                    <div class="col-md-6">
                                                        <div class="row">
                                                            <div class="col-md-8">
                                                            
                                                                <!-- Checkbox to trigger the function -->
                                                                <input type="checkbox" id="billingcityedit" name="billingcity" onclick="Fillcityedit(this)">
                                                                <label for="billingcityedit" style="padding-top: 3px !important;;margin-left: 35px;">Same As Basic City</label>
                                                           
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div></div>
                                                <div class="col-md-12">
                                                    <div class="form-tab {{ $errors->has('edit_city') ? ' has-error' : '' }}{{ $errors->has('edit_state') ? ' has-error' : '' }}{{ $errors->has('edit_zip') ? ' has-error' : '' }}">
                                                        <label class="col-md-3">City / State / Zip : </label>
                                                        <div class="col-md-9">
                                                            <div class="row">
                                                                <div class="col-xs-4 {{ $errors->has('city') ? ' has-error' : '' }}">
                                                                    <input type="text" name="edit_city" id="edit_city" class="form-control" placeholder="City">
                                                                    @if ($errors->has('edit_city'))
                                                                    <span class="help-block">
                                                                        <strong>{{ $errors->first('edit_city') }}</strong>
                                                                    </span>
                                                                    @endif
                                                                </div>

                                                                <div class="col-xs-4">
                                                                    <?php
                                                                    $statenamelist = DB::table('statemaster')->where('countrycode', $agent->basic_country)->get()
                                                                    ?>
                                                                    <select id="edit_state" name="edit_state" class="form-control bfh-states" data-country="edit_countries_states1">
                                                                        <option value="">Select</option>
                                                                        @foreach($statenamelist as $statename)
                                                                        <option value="{{$statename->code}}">{{$statename->code}}</option>
                                                                        @endforeach
                                                                    </select>
                                                                    @if ($errors->has('edit_state'))
                                                                    <span class="help-block">
                                                                        <strong>{{ $errors->first('edit_state') }}</strong>
                                                                    </span>
                                                                    @endif
                                                                </div>

                                                                <div class="col-xs-4 {{ $errors->has('edit_zip') ? ' has-error' : '' }}">
                                                                    <input type="text" id="edit_zip" name='edit_zip' class="form-control" placeholder="Zip">
                                                                    @if ($errors->has('edit_zip'))
                                                                    <span class="help-block">
                                                                        <strong>{{ $errors->first('edit_zip') }}</strong>
                                                                    </span>
                                                                    @endif
                                                                </div>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                <div class="form-tab">
                                                    <div class="col-md-3"></div>
                                                    <div class="col-md-6">
                                                        <div class="row">
                                                            <div class="col-md-11">
                                                         
                                                            <!-- Checkbox for triggering the function -->
                                                            <input type="checkbox" id="billingtelephoneedit" name="billingtelephone" onclick="Filltelephoneedit(this)">
                                                            <label for="billingtelephoneedit" style="padding-top: 3px !important;;margin-left: 35px;">Same As Basic Telephone</label>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div></div>
                                                <div class="col-md-12">
                                                    <div class="form-tab {{ $errors->has('edit_telephone1') ? ' has-error' : '' }} {{ $errors->has('edit_telephone_type1') ? ' has-error' : '' }}">
                                                        <label class="col-md-3">Telephone 1 : </label>
                                                        <div class="col-md-9">
                                                            <div class="row">
                                                                <div class="col-xs-4">
                                                                    <input type="text" class="form-control " data-country="edit_countries_states1" name="edit_telephone1" id="edit_telephone1" placeholder="Telephone No">
                                                                    @if ($errors->has('edit_telephone1'))
                                                                    <span class="help-block">
                                                                        <strong>{{ $errors->first('edit_telephone1') }}</strong>
                                                                    </span>
                                                                    @endif
                                                                </div>
                                                                <div class="col-xs-4">
                                                                    <select name="edit_telephone_type1" id="edit_telephone_type1" class="form-control" placeholder="">
                                                                        <option value='Mobile'>Mobile</option>
                                                                        <option value='Home'>Home</option>
                                                                        <option value='Work'>Work</option>
                                                                        <option value='Office'>Office</option>
                                                                        <option value='Other'>Other </option>
                                                                    </select>
                                                                    @if ($errors->has('edit_telephone_type1'))
                                                                    <span class="help-block">
                                                                        <strong>{{ $errors->first('edit_telephone_type1') }}</strong>
                                                                    </span>
                                                                    @endif
                                                                </div>
                                                                <div class="col-xs-4">
                                                                    <input type="text" class="form-control" id="edit_ext1" onkeypress="return isNumberKey(event)" readOnly name='edit_ext1' placeholder="Extension">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-tab {{ $errors->has('edit_telephone2') ? ' has-error' : '' }} {{ $errors->has('edit_telephone_type2') ? ' has-error' : '' }}">
                                                        <label class="col-md-3">Telephone 2 :</label>
                                                        <div class="col-md-9">
                                                            <div class="row">
                                                                <div class="col-xs-4">
                                                                    <input type="text" class="form-control" data-country="edit_countries_states1" name="edit_telephone2" id="edit_telephone2" placeholder="Telephone No">
                                                                    @if ($errors->has('edit_telephone2'))
                                                                    <span class="help-block">
                                                                        <strong>{{ $errors->first('edit_telephone2') }}</strong>
                                                                    </span>
                                                                    @endif
                                                                </div>
                                                                <div class="col-xs-4">
                                                                    <select name="edit_telephone_type2" id="edit_telephone_type2" class="form-control" placeholder="">
                                                                        <option value='Mobile'>Mobile </option>
                                                                        <option value='Home'>Home </option>
                                                                        <option value='Work'>Work </option>
                                                                        <option value='Office'>Office </option>
                                                                        <option value='Other'>Other </option>
                                                                    </select>
                                                                    @if ($errors->has('edit_telephone_type2'))
                                                                    <span class="help-block">
                                                                        <strong>{{ $errors->first('edit_telephone_type2') }}</strong>
                                                                    </span>
                                                                    @endif
                                                                </div>
                                                                <div class="col-xs-4">
                                                                    <input type="text" class="form-control" onkeypress="return isNumberKey(event)" id="edit_ext2" readOnly name='edit_ext2' placeholder="Extension">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-tab {{ $errors->has('edit_fax') ? ' has-error' : '' }}">
                                                        <label class="col-md-3">Fax :</label>
                                                        <div class="col-md-9">
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <input type="text" class="form-control" data-country="countries_states1" id="edit_fax" name="edit_fax" placeholder="Fax">
                                                                    @if ($errors->has('edit_fax'))
                                                                    <span class="help-block">
                                                                        <strong>{{ $errors->first('edit_fax') }}</strong>
                                                                    </span>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                <div class="form-tab">
                                                    <div class="col-md-3"></div>
                                                    <div class="col-md-6">
                                                        <div class="row">
                                                            <div class="col-xs-11">
                                                            <input type="checkbox" id="billingemailedit" name="billingemail" onclick="Fillemailedit(this)">
                                                            <label for="billingemailedit" style="padding-top: 3px !important;;margin-left: 35px;">Same As Basic Email</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div></div>
                                                <div class="col-md-12">
                                                    <div class="form-tab {{ $errors->has('edit_email') ? ' has-error' : '' }}">
                                                        <label class="col-md-3">Email : </label>
                                                        <div class="col-md-9">
                                                            <div class="row">
                                                                <div class="col-md-8">
                                                                    <input type="text" class="form-control" id="edit_email" name="edit_email" placeholder="Email">
                                                                    @if ($errors->has('edit_email'))
                                                                    <span class="help-block">
                                                                        <strong>{{ $errors->first('edit_email') }}</strong>
                                                                    </span>
                                                                    @endif
                                                                    <div class="emailError" role="alert" style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;"></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                    <div class="btn-box">
                                                        <ul>
                                                            <li><input type="button" class="btn_new_save" id="editContactInfo" name="submit" value="Save"></li>
                                                            <li><a data-dismiss="modal" class="btn_new_cancel"> Cancel </a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            
                            
                            
                            <div class="tab-pane {{$active9}}" id="9">

                                <?php
                                $affiliatename = DB::table('Agencyagent')->where('agency_id', $agent->id)->get();
                                ?>
                                <div class="table-responsive">
                                    <table class="table table-hover table-bordered dataTable no-footer text-left" id="ConversationDataTableagent">
                                        <div class="add-btns">
                                            <a class="btn btn-primary" href="javascript:void(0)" style="margin-right: -100px;margin-top: -24px; min-width:30px !important;float: right;" data-toggle="modal" data-target="#myModalagentadd">Add Agent / Employee / User</a>
                                        </div>
                                        <div class="col-md-12 pull-left-add responsive_checkbox" style="white-space: nowrap;margin-top: 7px;margin-left: -300px;position: absolute;">

                                            <input type="checkbox" name="" readonly class="color1" style="background:#b9f0b2">&nbsp;&nbsp;Agent&nbsp;&nbsp;<input type="checkbox" class="color2" name="" readonly style="background: #C4DEFC;">&nbsp;&nbsp;&nbsp;&nbsp;Employee &nbsp;&nbsp; <input type="checkbox" class="color2" name="" readonly style="background: #F6CCD1;">&nbsp;&nbsp;&nbsp;&nbsp;User
                                        </div>
                                        <thead class="table-thead">
                                            <tr>
                                                <th width="4%">No.</th>
                                                <th width="4%">Type</th>
                                                <th>Agent / Employee / User ID</th>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th style="min-width:80px;">Telephone#</th>
                                                <!-- <th>License #</th> -->
                                                <th>State</th>
                                                <th>Expire Date</th>
                                                <th>View</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($affiliatename as $key=>$affiliate)
                                            @if($affiliate->usertype=='Agent')
                                            <tr style="background-color:#b9f0b2">
                                                <td style="text-align:center">{{++$key}}</td>
                                                <td style="white-space: nowrap;">{{$affiliate->usertype}}</td> 
                                                <td>{{$affiliate->agent_id}}</td>
                                                <td style="text-align:center">{{$affiliate->fname}} {{$affiliate->mname}} {{$affiliate->lname}}</td>

                                                <td>{{$affiliate->email}}</td>
                                                <td>{{$affiliate->telephone1}}</td>
                                                <td style="text-align:center;white-space: nowrap;">
                                                    <!-- <?php $agentlic = DB::table('AgencyInsurancelicense')->where('agent_id',$affiliate->id)->whereNotNull('license')->get(); 
                                                    $licenseList = $agentlic->pluck('license')->implode(', '); ?>
                                                    @if($licenseList)
                                                    <a class="btn-action agentlicense" data-toggle="popover"  data-lic="{{$licenseList}}" >
                                                        <i class="fa fa-eye"></i>
                                                    </a>
                                                    @endif -->
                                                    <?php $agentstate = DB::table('AgencyInsurancelicense')->where('agent_id',$affiliate->id)->whereNotNull('state')->get(); 
                                                    $licensestateList = $agentstate->pluck('state')->implode(', '); ?>
                                                    @if($licensestateList)
                                                    <!-- <a class="btn-action agentstatelicense" data-toggle="popover"  data-state="{{$licensestateList}}" >
                                                        <i class="fa fa-eye"></i>
                                                    </a> -->
                                                    <a class="btn-action" data-toggle="popover" title="State" data-placement="top"  
                                                        data-content="{{$licensestateList}}">
                                                        <i class="fa fa-eye"></i>
                                                    </a>
                                                    @endif
                                                    </td>
                                                    <td style="text-align:center;white-space: nowrap;">
                                                    <?php $agentlicdate = DB::table('AgencyInsurancelicense')->where('agent_id',$affiliate->id) ->whereNotNull('duedate')->get(); 
                                                    $licduedate = $agentlicdate->pluck('duedate')->implode(', '); 
                                                    $agentlic = DB::table('AgencyInsurancelicense')->where('agent_id',$affiliate->id)->whereNotNull('license')->get(); 
                                                    $licenseList = $agentlic->pluck('license')->implode(', ');
                                                    $agentstate = DB::table('AgencyInsurancelicense')->where('agent_id',$affiliate->id)->whereNotNull('state')->get(); 
                                                    $licensestateList = $agentstate->pluck('state')->implode(', '); ?>
                                                    @if($licduedate)
                                                    <a class="btn-action agentlicduedate" data-toggle="popover"  data-date="{{$licduedate}}" data-lic="{{$licenseList}}" data-state="{{$licensestateList}}">
                                                        <i class="fa fa-eye"></i>
                                                    </a>
                                                    @endif</td>
                                                    <td style="text-align:center;white-space: nowrap;">
                                                    <?php $agentlicfile = DB::table('AgencyInsurancelicense')->where('agent_id',$affiliate->id)->whereNotNull('agentfile')->get(); 
                                                    $licagentfile = $agentlicfile->pluck('agentfile')->implode(', '); 
                                                    $agentlic = DB::table('AgencyInsurancelicense')->where('agent_id',$affiliate->id)->whereNotNull('license')->get(); 
                                                    $licenseList = $agentlic->pluck('license')->implode(', '); 
                                                    $agentstate = DB::table('AgencyInsurancelicense')->where('agent_id',$affiliate->id)->whereNotNull('state')->get(); 
                                                    $licensestateList = $agentstate->pluck('state')->implode(', '); 
                                                    $agentlicdate = DB::table('AgencyInsurancelicense')->where('agent_id',$affiliate->id)->whereNotNull('duedate')->get(); 
                                                    $licduedate = $agentlicdate->pluck('duedate')->implode(', ');
                                                    $agentliceffdate = DB::table('AgencyInsurancelicense')->where('agent_id',$affiliate->id)->whereNotNull('effectivedate')->get(); 
                                                    $liceffdate = $agentliceffdate->pluck('effectivedate')->implode(', ');
                                                    $agentlicprofession = DB::table('AgencyInsurancelicense')->where('agent_id',$affiliate->id)->whereNotNull('profession')->get(); 
                                                    $licprofession = $agentlicprofession->pluck('profession')->implode(', '); ?>
                                                    @if($licagentfile)
                                                    <a class="btn-action agentlicfile" data-toggle="popover"  data-file="{{$licagentfile}}"  data-date="{{$licduedate}}"  data-effdate="{{$liceffdate}}" data-lic="{{$licenseList}}" data-state="{{$licensestateList}}" data-profession="{{$licprofession}}">
                                                        <i class="fa fa-eye"></i>
                                                    </a>
                                                    @endif</td>
                                                    <td>
                                                     @php
                                                $agent_id = $affiliate->id;

                                                $used1 = DB::table('commercial_bond')->where('agentbond', $agent_id)->exists();
                                                $used2 = DB::table('commercial_health')->where('agenthealth', $agent_id)->exists();
                                                $used3 = DB::table('commercial_industry')->where('agentcomm', $agent_id)->exists();
                                                $used4 = DB::table('commercial_life')->where('agentlife', $agent_id)->exists();

                                                $used = $used1 || $used2 || $used3 || $used4;
                                            @endphp
                                                    <a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="editAgent({{ $affiliate->id }})" data-id="{{ $affiliate->id }}"><i class="fa fa-edit"></i></a>
                                                   
                                                 @if(!$used)
                                                   <a class="btn-action btn-delete" style="background:transparent" 
                                                    onclick="confirmDeletesa({{ $affiliate->id }})" href="#">
                                                        <i class="fa fa-trash"></i>
                                                    </a>
                                                    @else
                                                     
                                                    <a class="btn-action btn-delete" style="background:transparent" 
                                                   href="#" data-toggle="modal" data-target="#UserrightsModaldelete">
                                                        <i class="fa fa-trash"></i>
                                                    </a>
                                                    @endif
                                                    <form action="{{ route('eagenteeuserdelete', $affiliate->id) }}" method="POST" 
                                                        style="display:none" id="update_agenteea_id_{{ $affiliate->id }}">
                                                        @csrf
                                                        <input type="hidden" name="agenteeid" value="{{ $affiliate->id }}">
                                                        <input type="hidden" name="agent_id" value="{{ $agent->id }}">
 
                                                    </form>
                                                    <script>
                                                        function confirmDeletesa(id) {
                                                            if (confirm('Are you sure you want to delete this record?')) {
                                                                document.getElementById('update_agenteea_id_' + id).submit();
                                                            }
                                                        }
                                                    </script>
                                                </td>
                                            </tr>
                                            @endif
                                            @if($affiliate->usertype=='Employee')
                                            <tr style="background-color:#C4DEFC">
                                                <td style="text-align:center">{{++$key}}</td>
                                                <td style="white-space: nowrap;">E</td> 
                                                <td>{{$affiliate->agent_id}}</td>
                                                <td style="text-align:center">{{$affiliate->fname}} {{$affiliate->mname}} {{$affiliate->lname}}</td>

                                                <td>{{$affiliate->email}}</td>
                                                <td>{{$affiliate->telephone1}}</td>
                                                <td style="text-align:center;white-space: nowrap;">
                                                    <!-- <?php $agentlic = DB::table('AgencyInsurancelicense')->where('agent_id',$affiliate->id)->whereNotNull('license')->get(); 
                                                    $licenseList = $agentlic->pluck('license')->implode(', '); ?>
                                                    @if($licenseList)
                                                    <a class="btn-action agentlicense" data-toggle="popover"  data-lic="{{$licenseList}}" >
                                                        <i class="fa fa-eye"></i>
                                                    </a>
                                                    @endif -->
                                                    <?php $agentstate = DB::table('AgencyInsurancelicense')->where('agent_id',$affiliate->id)->whereNotNull('state')->get(); 
                                                    $licensestateList = $agentstate->pluck('state')->implode(', '); ?>
                                                    @if($licensestateList)
                                                    <!-- <a class="btn-action agentstatelicense" data-toggle="popover"  data-state="{{$licensestateList}}" >
                                                        <i class="fa fa-eye"></i>
                                                    </a> -->
                                                    <a class="btn-action" data-toggle="popover" title="State" data-placement="top"  
                                                        data-content="{{$licensestateList}}">
                                                        <i class="fa fa-eye"></i>
                                                    </a>
                                                    @endif
                                                    </td>
                                                    <td style="text-align:center;white-space: nowrap;">
                                                    <?php $agentlicdate = DB::table('AgencyInsurancelicense')->where('agent_id',$affiliate->id) ->whereNotNull('duedate')->get(); 
                                                    $licduedate = $agentlicdate->pluck('duedate')->implode(', '); 
                                                    $agentlic = DB::table('AgencyInsurancelicense')->where('agent_id',$affiliate->id)->whereNotNull('license')->get(); 
                                                    $licenseList = $agentlic->pluck('license')->implode(', ');
                                                    $agentstate = DB::table('AgencyInsurancelicense')->where('agent_id',$affiliate->id)->whereNotNull('state')->get(); 
                                                    $licensestateList = $agentstate->pluck('state')->implode(', '); ?>
                                                    @if($licduedate)
                                                    <a class="btn-action agentlicduedate" data-toggle="popover"  data-date="{{$licduedate}}" data-lic="{{$licenseList}}" data-state="{{$licensestateList}}">
                                                        <i class="fa fa-eye"></i>
                                                    </a>
                                                    @endif</td>
                                                    <td style="text-align:center;white-space: nowrap;">
                                                    <?php $agentlicfile = DB::table('AgencyInsurancelicense')->where('agent_id',$affiliate->id)->whereNotNull('agentfile')->get(); 
                                                    $licagentfile = $agentlicfile->pluck('agentfile')->implode(', '); 
                                                    $agentlic = DB::table('AgencyInsurancelicense')->where('agent_id',$affiliate->id)->whereNotNull('license')->get(); 
                                                    $licenseList = $agentlic->pluck('license')->implode(', '); 
                                                    $agentstate = DB::table('AgencyInsurancelicense')->where('agent_id',$affiliate->id)->whereNotNull('state')->get(); 
                                                    $licensestateList = $agentstate->pluck('state')->implode(', '); 
                                                    $agentlicdate = DB::table('AgencyInsurancelicense')->where('agent_id',$affiliate->id)->whereNotNull('duedate')->get(); 
                                                    $licduedate = $agentlicdate->pluck('duedate')->implode(', ');
                                                    $agentliceffdate = DB::table('AgencyInsurancelicense')->where('agent_id',$affiliate->id)->whereNotNull('effectivedate')->get(); 
                                                    $liceffdate = $agentliceffdate->pluck('effectivedate')->implode(', ');
                                                    $agentlicprofession = DB::table('AgencyInsurancelicense')->where('agent_id',$affiliate->id)->whereNotNull('profession')->get(); 
                                                    $licprofession = $agentlicprofession->pluck('profession')->implode(', '); ?>
                                                    @if($licagentfile)
                                                    <a class="btn-action agentlicfile" data-toggle="popover"  data-file="{{$licagentfile}}"  data-date="{{$licduedate}}"  data-effdate="{{$liceffdate}}" data-lic="{{$licenseList}}" data-state="{{$licensestateList}}" data-profession="{{$licprofession}}">
                                                        <i class="fa fa-eye"></i>
                                                    </a>
                                                    @endif</td>
                                                    <td>
                                                      @php
                                                $agent_id = $affiliate->id;

                                                $used1 = DB::table('commercial_bond')->where('agentbond', $agent_id)->exists();
                                                $used2 = DB::table('commercial_health')->where('agenthealth', $agent_id)->exists();
                                                $used3 = DB::table('commercial_industry')->where('agentcomm', $agent_id)->exists();
                                                $used4 = DB::table('commercial_life')->where('agentlife', $agent_id)->exists();

                                                $used = $used1 || $used2 || $used3 || $used4;
                                            @endphp
                                                    <a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="editAgent({{ $affiliate->id }})" data-id="{{ $affiliate->id }}"><i class="fa fa-edit"></i></a>
                                                   
                                                     @if(!$used)
                                                     <a class="btn-action btn-delete" style="background:transparent" 
                                                    onclick="confirmDeletese({{ $affiliate->id }})" href="#">
                                                        <i class="fa fa-trash"></i>
                                                    </a>
                                                   
                                                    @else
                                                     
                                                    <a class="btn-action btn-delete" style="background:transparent" 
                                                   href="#" data-toggle="modal" data-target="#UserrightsModaldelete">
                                                        <i class="fa fa-trash"></i>
                                                    </a>
                                                    @endif
                                                    <form action="{{ route('eagenteeuserdelete', $affiliate->id) }}" method="POST" 
                                                        style="display:none" id="update_agenteee_id_{{ $affiliate->id }}">
                                                        @csrf
                                                        <input type="hidden" name="agenteeid" value="{{ $affiliate->id }}">
                                                         <input type="hidden" name="agent_id" value="{{ $agent->id }}">
                                                    </form>
                                                    <script>
                                                        function confirmDeletese(id) {
                                                            if (confirm('Are you sure you want to delete this record?')) {
                                                                document.getElementById('update_agenteee_id_' + id).submit();
                                                            }
                                                        }
                                                    </script>
                                                </td>
                                            </tr>
                                            @endif
                                            @if($affiliate->usertype=='User')
                                            <tr style="background-color:#F6CCD1">
                                                <td style="text-align:center">{{++$key}}</td>
                                                <td style="white-space: nowrap;">U</td> 
                                                <td>{{$affiliate->agent_id}}</td>
                                                <td style="text-align:center">{{$affiliate->fname}} {{$affiliate->mname}} {{$affiliate->lname}}</td>

                                                <td>{{$affiliate->email}}</td>
                                                <td>{{$affiliate->telephone1}}</td>
                                                <td style="text-align:center;white-space: nowrap;">
                                                    <!-- <?php $agentlic = DB::table('AgencyInsurancelicense')->where('agent_id',$affiliate->id)->whereNotNull('license')->get(); 
                                                    $licenseList = $agentlic->pluck('license')->implode(', '); ?>
                                                    @if($licenseList)
                                                    <a class="btn-action agentlicense" data-toggle="popover"  data-lic="{{$licenseList}}" >
                                                        <i class="fa fa-eye"></i>
                                                    </a>
                                                    @endif -->
                                                    <?php $agentstate = DB::table('AgencyInsurancelicense')->where('agent_id',$affiliate->id)->whereNotNull('state')->get(); 
                                                    $licensestateList = $agentstate->pluck('state')->implode(', '); ?>
                                                    @if($licensestateList)
                                                    <!-- <a class="btn-action agentstatelicense" data-toggle="popover"  data-state="{{$licensestateList}}" >
                                                        <i class="fa fa-eye"></i>
                                                    </a> -->
                                                    <a class="btn-action" data-toggle="popover" title="State" data-placement="top"  
                                                        data-content="{{$licensestateList}}">
                                                        <i class="fa fa-eye"></i>
                                                    </a>
                                                    @endif
                                                    </td>
                                                    <td style="text-align:center;white-space: nowrap;">
                                                    <?php $agentlicdate = DB::table('AgencyInsurancelicense')->where('agent_id',$affiliate->id)->whereNotNull('duedate')->get(); 
                                                    $licduedate = $agentlicdate->pluck('duedate')->implode(', '); 
                                                    $agentlic = DB::table('AgencyInsurancelicense')->where('agent_id',$affiliate->id)->whereNotNull('license')->get(); 
                                                    $licenseList = $agentlic->pluck('license')->implode(', ');
                                                    $agentstate = DB::table('AgencyInsurancelicense')->where('agent_id',$affiliate->id)->whereNotNull('state')->get(); 
                                                    $licensestateList = $agentstate->pluck('state')->implode(', '); ?>
                                                    @if($licduedate)
                                                    <a class="btn-action agentlicduedate" data-toggle="popover"  data-date="{{$licduedate}}" data-lic="{{$licenseList}}" data-state="{{$licensestateList}}">
                                                        <i class="fa fa-eye"></i>
                                                    </a>
                                                    @endif</td>
                                                    <td style="text-align:center;white-space: nowrap;">
                                                    <?php $agentlicfile = DB::table('AgencyInsurancelicense')->where('agent_id',$affiliate->id)->whereNotNull('agentfile')->get(); 
                                                    $licagentfile = $agentlicfile->pluck('agentfile')->implode(', '); 
                                                    $agentlic = DB::table('AgencyInsurancelicense')->where('agent_id',$affiliate->id)->whereNotNull('license')->get(); 
                                                    $licenseList = $agentlic->pluck('license')->implode(', '); 
                                                    $agentstate = DB::table('AgencyInsurancelicense')->where('agent_id',$affiliate->id)->whereNotNull('state')->get(); 
                                                    $licensestateList = $agentstate->pluck('state')->implode(', '); 
                                                    $agentlicdate = DB::table('AgencyInsurancelicense')->where('agent_id',$affiliate->id)->whereNotNull('duedate')->get(); 
                                                    $licduedate = $agentlicdate->pluck('duedate')->implode(', ');
                                                    $agentliceffdate = DB::table('AgencyInsurancelicense')->where('agent_id',$affiliate->id)->whereNotNull('effectivedate')->get(); 
                                                    $liceffdate = $agentliceffdate->pluck('effectivedate')->implode(', ');
                                                    $agentlicprofession = DB::table('AgencyInsurancelicense')->where('agent_id',$affiliate->id)->whereNotNull('profession')->get(); 
                                                    $licprofession = $agentlicprofession->pluck('profession')->implode(', '); ?>
                                                    @if($licagentfile)
                                                    <a class="btn-action agentlicfile" data-toggle="popover"  data-file="{{$licagentfile}}"  data-date="{{$licduedate}}"  data-effdate="{{$liceffdate}}" data-lic="{{$licenseList}}" data-state="{{$licensestateList}}" data-profession="{{$licprofession}}">
                                                        <i class="fa fa-eye"></i>
                                                    </a>
                                                    @endif</td>
                                                    <td>
                                                    @php
                                                $agent_id = $affiliate->id;

                                                $used1 = DB::table('commercial_bond')->where('agentbond', $agent_id)->exists();
                                                $used2 = DB::table('commercial_health')->where('agenthealth', $agent_id)->exists();
                                                $used3 = DB::table('commercial_industry')->where('agentcomm', $agent_id)->exists();
                                                $used4 = DB::table('commercial_life')->where('agentlife', $agent_id)->exists();

                                                $used = $used1 || $used2 || $used3 || $used4;
                                            @endphp
                                                    <a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="editAgent({{ $affiliate->id }})" data-id="{{ $affiliate->id }}"><i class="fa fa-edit"></i></a>
                                                    
                                                     @if(!$used)
                                                   <a class="btn-action btn-delete" style="background:transparent" 
                                                    onclick="confirmDeletesu({{ $affiliate->id }})" href="#">
                                                        <i class="fa fa-trash"></i>
                                                    </a>
                                                   
                                                    @else
                                                     
                                                    <a class="btn-action btn-delete" style="background:transparent" 
                                                   href="#" data-toggle="modal" data-target="#UserrightsModaldelete">
                                                        <i class="fa fa-trash"></i>
                                                    </a>
                                                    @endif
                                                    <form action="{{ route('eagenteeuserdelete', $affiliate->id) }}" method="POST" 
                                                        style="display:none" id="update_agenteeu_id_{{ $affiliate->id }}">
                                                        @csrf
                                                        <input type="hidden" name="agenteeid" value="{{ $affiliate->id }}">
                                                         <input type="hidden" name="agent_id" value="{{ $agent->id }}">
                                                    </form>
                                                    <script>
                                                        function confirmDeletesu(id) {
                                                            if (confirm('Are you sure you want to delete this record?')) {
                                                                document.getElementById('update_agenteeu_id_' + id).submit();
                                                            }
                                                        }
                                                    </script>
                                                </td>
                                            </tr>
                                            @endif
                                            @endforeach
                                    </table>
                                </div>
                            </div>
                             <div class="tab-pane {{$active18}}" id="18">

                                <?php
                                $eandoins = DB::table('e_and_o_ins')->where('agent_id', $agent->id)->get();
                                ?>
                                <div class="col-md-12 col-sm-12 col-xs-12">
                                    <div class="add-btns">
                                        <a class="btn btn-primary " href="javascript:void(0)" style="min-width:30px !important;float: right;" data-toggle="modal"  data-target="#MymodalEandOins">Add E & O Ins</a>
                                    </div>

                                    <div class="table-responsive" style="margin-top: 34px;">
                                        <table class="table table-hover table-bordered dataTable no-footer text-left" id="NotesDataTableline1">
                                            <thead class="table-thead">
                                                <tr>
                                                    <th width="4%">No.</th>
                                                    <th width="42%">Company Name</th>
                                                    <th>Coverage Amount</th>
                                                    <th>Policy Start Date</th>
                                                    <th>Policy End Date</th>
                                                    <th>Action</th>
                                                   
                                                </tr>
                                            </thead>
                                            <tbody>
                                                  @foreach($eandoins as $key=>$eandoinsdeatils)

                                                <tr>
                                                    <td style="text-align:center">{{++$key}}</td>  
                                                  

                                                    <td>{{$eandoinsdeatils->company_name}} </td>
                                                    <td style="text-align:right" > {{$eandoinsdeatils->coverage_amount}} </td>
                                                    <td style="text-align:center"> {{$eandoinsdeatils->policy_start_date}} </td>
                                                    <td style="text-align:center" > {{$eandoinsdeatils->policy_end_date}} </td>
                                                     <td style="text-align:center"> 
                                                      <a class="btn-action btn-view-edit Eandoinsedit" style="background:transparent" href="javascript:void(0)" data-toggle="modal"  data-target="#myModalEandoinsedit"   data-id="{{ $eandoinsdeatils->id }}"><i class="fa fa-edit"></i></a>
                                                    <a class="btn-action btn-delete" style="background:transparent" 
                                                    onclick="confirmDeletes({{ $eandoinsdeatils->id }})" href="#">
                                                        <i class="fa fa-trash"></i>
                                                    </a>

                                                    <form action="{{ route('empeandoinsdelete', $eandoinsdeatils->id) }}" method="POST" 
                                                        style="display:none" id="update_eando_id_{{ $eandoinsdeatils->id }}">
                                                        @csrf
                                                        <input type="hidden" name="agenteeid" value="{{ $eandoinsdeatils->id }}">
                                                          <input type="hidden" name="agent_id" value="{{ $agent->id }}">
                                                        
                                                    </form>
                                                    <script>
                                                        function confirmDeletes(id) {
                                                            if (confirm('Are you sure you want to delete this record?')) {
                                                                document.getElementById('update_eando_id_' + id).submit();
                                                            }
                                                        }
                                                    </script>
                                                      </td>

                                                </tr>
                                                @endforeach
                                        </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane {{$active10}}" id="10">
                                <?php
                                $affiliatename = DB::table('Agencyagent')->where('agency_id', $agent->id)->get();
                                ?>
                                <div class="table-responsive">
                                    <table class="table table-hover table-bordered dataTable no-footer text-left" id="ConversationDataTableagentright">
                                        <div class="col-md-3 pull-right-add fixed-element">
                                        </div>

                                        <thead class="table-thead">
                                            <tr>
                                                <th width="4%">No.</th>
                                                <th width="4%">Name.</th>
                                                <th width="20%">Views</th>
                                                <th width="20%">Edit</th>
                                                <th width="17%">Update</th>
                                                <th width="17%">Delete</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($affiliatename as $key=>$affiliate)

                                            <tr>
                                                <td style="text-align:center">{{++$key}}</td>
                                                <td style="text-align:center">{{$affiliate->fname}} {{$affiliate->mname}} {{$affiliate->lname}}</td>

                                                <td> <input type="checkbox" id="myCheckbox" name="addaccess" value="1" class="check disabled-checkbox" @if(isset($affiliate->addaccess)) checked @endif style="pointer-events:none;margin-top: -10px;" ></td>
                                                <td> <input type="checkbox" id="addaccess6" name="addaccess" value="1" class="check custom-checkbox" @if(isset($affiliate->editaccess)) checked @endif style="pointer-events:none;margin-top: -10px;" ></td>
                                                <td> <input type="checkbox" id="addaccess6" name="addaccess" value="1" class="check" @if(isset($affiliate->updateaccess)) checked @endif style="pointer-events:none;margin-top: -10px;" ></td>
                                                <td> <input type="checkbox" id="addaccess6" name="addaccess" value="1" class="check" @if(isset($affiliate->deleteaccess)) checked @endif style="pointer-events:none;margin-top: -10px;" ></td>


                                            </tr>
                                            @endforeach
                                    </table>
                                </div>
                            </div>
                            <div class="tab-pane {{$active3}}" id="3">
                                <form method="post" class="" id="editAgentForm" action="{{route('empagent.update',$agent->id)}}" enctype="multipart/form-data">
                                    {{csrf_field()}} {{method_field('PATCH')}}
                                    <input type="hidden" name="tabtoredirect" value="3">
                                    <div class="form-tab-title">
                                        <h4 style="padding:9px;">Login Information</h4>
                                        <div class="active-width">
                                            <select name="locked" id="locked" class="form-control">
                                                <option value="">Select</option>
                                                <option value="1" @if($agent->locked == 1) selected @endif>
                                                    Lock
                                                </option>
                                                <option value="0" @if($agent->locked == 0) selected @endif>
                                                    Unlock
                                                </option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-tab">
                                        <label class="col-md-3">User Name :</label>
                                        <div class="col-md-6">
                                            <input type="text" name="username" readonly value="{{$agent->email}}" class="form-control" placeholder="User Name">
                                        </div>
                                    </div>

                                    <div class="form-tab {{ $errors->has('password') ? ' has-error' : '' }}">
                                        <label class="col-md-3">Password :</label>
                                        <div class="col-md-6">
                                            <input type="password" id="password" name="password" data-bv-field="password" value="{{$agent->newpassword}}" class="form-control" readonly="">
                                            <span toggle="#password" class="fa fa-fw fa-eye field-icon toggle-password" onclick="myFunction()"></span>
                                            @if ($errors->has('password'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('password') }}</strong>
                                            </span>
                                            @endif
                                        </div>
                                    </div>
                                    <script>
                                        function myFunction() {
                                            var x = document.getElementById("password");
                                            if (x.type === "password") {
                                                x.type = "text";
                                            } else {
                                                x.type = "password";
                                            }
                                        }
                                    </script>
                                    <div class="form-tab reset-box">
                                        <label class="col-md-3">Reset Days : </label>
                                        <div class="col-md-6">
                                            <div class="col-md-4" style="padding: 0;">
                                                <!-- <select name="reset" id="resetdays" class="form-control" readonly="" disabled style="appearance:none;" onchange="addday(this)">
                                                    <option value=""></option>
                                                    <option value="30" @if($agent->reset=='30') selected @endif>30</option>
                                                    <option value="45" @if($agent->reset=='45') selected @endif>45</option>
                                                    <option value="60" @if($agent->reset=='60') selected @endif>60</option>
                                                    <option value="120" @if($agent->reset=='120') selected @endif>120</option>
                                                </select> -->
                                                <select name="reset" id="resetdays" class="form-control" readonly="" disabled onchange="addday(this)">
                                                <option value=""></option>
                                                <option value="30" @if($agent->resetdays=='30') selected @endif>30</option>
                                                <option value="45" @if($agent->resetdays=='45') selected @endif>45</option>
                                                <option value="60" @if($agent->resetdays=='60') selected @endif>60</option>
                                                <option value="90" @if($agent->resetdays=='90') selected @endif>90</option>
                                            </select>
                                            </div>
                                            <label class="col-md-4" style="padding-right: 10px !important;">Reset Date : </label>
                                            <div class="col-md-4" style="padding: 0;">
                                                <input type="text" name="reset_date" id="reset_date" value="@if($agent->resetdate) {{date('M/d/Y',strtotime($agent->resetdate))}} @endif" class="form-control reset_date" readonly="">
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-tab-title">
                                        <h4>Security Information</h4>
                                    </div>

                                    <div class="form-tab">
                                        <label class="col-md-3">Security Q-1 :</label>
                                        <div class="col-md-6">
                                            <select name="que1" id="question1" class="form-control" style="appearance:none;" disabled>
                                                <option value="What was your favorite place to visit as a child?" @if($agent->que1=='What was your favorite place to visit as a child?') selected @endif> What was your favorite place to visit as a child? </option>
                                                <option value="Who is your favorite actor, musician, or artist?" @if($agent->que1=='Who is your favorite actor, musician, or artist?') selected @endif> Who is your favorite actor, musician, or artist?</option>
                                                <option value="What is the name of your favorite pet?" @if($agent->que1=='What is the name of your favorite pet?') selected @endif> What is the name of your favorite pet? </option>
                                                <option value="In what city were you born?" @if($agent->que1=='In what city were you born?') selected @endif> In what city were you born? </option>
                                                <option value="What is the name of your first school?" @if($agent->que1=='What is the name of your first school?') selected @endif> What is the name of your first school?</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-tab">
                                        <label class="col-md-3">Answer Q-1 :</label>
                                        <div class="col-md-6">
                                            <input type="password" id="ans1" name="ans1" readonly value="{{$agent->ans1}}" class="form-control" placeholder="">
                                            <span id="toggleAns1" class="fa fa-fw fa-eye field-icon toggle-password" onclick="myFunctionsss()"></span>
                                        </div>
                                    </div>

                                    <div class="form-tab">
                                        <label class="col-md-3">Security Q-2 :</label>
                                        <div class="col-md-6">
                                            <select name="que2" id="question2" class="form-control" style="appearance:none;" disabled>
                                                <option value="What is your favorite movie?" @if($agent->que2=='What is your favorite movie?') selected @endif> What is your favorite movie?</option>
                                                <option value="What was the make of your first car?" @if($agent->que2=='What was the make of your first car?') selected @endif>What was the make of your first car?</option>
                                                <option value="What is your favorite color?" @if($agent->que2=='What is your favorite color?') selected @endif>What is your favorite color?</option>
                                                <option value="What is your father middle name?" @if($agent->que2=='What is your fathers middle name?') selected @endif> What is your father's middle name?</option>
                                                <option value="What is the name of your first grade teacher?" @if($agent->que2=='What is the name of your first grade teacher?') selected @endif> What is the name of your first grade teacher?</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-tab">
                                        <label class="col-md-3">Answer Q-2 :</label>
                                        <div class="col-md-6">
                                            <input type="password" name="ans2" id="ans2" readonly value="{{$agent->ans2}}" class="form-control" placeholder="">
                                            <span id="toggleAns2" class="fa fa-fw fa-eye field-icon toggle-password" onclick="myFunctionss()"></span>
                                        </div>
                                    </div>

                                    <div class="form-tab">
                                        <label class="col-md-3">Security Q-3 :</label>
                                        <div class="col-md-6">
                                            <select name="que3" id="question3" class="form-control" style="appearance:none;" disabled>
                                                <option value="What was your high school mascot?" @if($agent->que3=='What was your high school mascot?') selected @endif>What was your high school mascot?</option>
                                                <option value="Which is your favorite web browser?" @if($agent->que3=='Which is your favorite web browser?') selected @endif> Which is your favorite web browser?</option>
                                                <option value="In what year was your father born?" @if($agent->que3=='In what year was your father born?') selected @endif> In what year was your father born?</option>
                                                <option value="What is the name of your favorite childhood friend?" @if($agent->que3=='What is the name of your favorite childhood friend?') selected @endif> What is the name of your favorite childhood friend?</option>
                                                <option value="What was your favorite food as a child?" @if($agent->que3=='What was your favorite food as a child?') selected @endif> What was your favorite food as a child?</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-tab">
                                        <label class="col-md-3">Answer Q-3 :</label>
                                        <div class="col-md-6">
                                            <input type="password" id="ans3" name="ans3" readonly value="{{$agent->ans3}}" class="form-control" placeholder="">
                                            <span id="toggleAns3" class="fa fa-fw fa-eye field-icon toggle-ans3" onclick="myFunctions()"></span>
                                        </div>
                                    </div>
                                    <div class="form-tab">
                                        <div class="btn-boxs" style="margin-top:10px;">

                                            <button type="submit" class="btn primary1 btn-primary1 btn_new_save">Save</button>

                                            <a href='{{url('/employee/empagent')}}' class="btn btn_new_cancel"> Cancel </a>
                                            <!-- <button type="button" class="btn btn-primary1 btn_new_update_email" style="width:30%;" id="update_email">Update Email</button> -->
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <div class="tab-pane {{$active4}}" id="4">
                                <form method="post" class="" id="editAgentForm" action="{{route('empagent.update',$agent->id)}}" enctype="multipart/form-data">
                                    {{csrf_field()}} {{method_field('PATCH')}}
                                    <input type="hidden" name="tabtoredirect" value="4">
                                    <div class="form-tab subscription">
                                        <label class="col-md-6">Subscription Access : &nbsp;&nbsp;</label>
                                        <div class="col-lg-6 col-md-6">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <?php
                                                        $getcountdetails = DB::table('Insurancelicense')->where('agent_id', $agent->id)->get()->count();
                                                    ?>
                                                    <select name="adminstatuss" id="adminstatuss" class="form-control fsc-input @if ($agent->status == '1') Green @elseif ($agent->status == '2') Hold @else Red @endif">
                                                        <option value="" class="Orange">Select</option>
                                                        <option value="0" class="Red" @if($agent->status=='0') selected @endif>Inactive</option>
                                                        <option value="1" class="Green" @if($agent->status=='1') selected @endif>Active</option>
                                                        <option value="2" class="Hold" @if($agent->status=='2') selected @endif>Hold</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-tab" style="margin-top: 10px;">
                                        <div class="btn-boxs" style="">
                                            <button type="submit" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important">Save</button>
                                            <a href="{{url('/employee/empagent')}}" class="btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important; margin-left: 15px;"> Cancel </a>
                                            <!-- <button type="button" class="btn btn-primary1 btn_new_update_email" style="width:30%;" id="update_email">Update Email</button> -->
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <div class="tab-pane {{$active12}} formation-box" id="12">
                                <div class="form-tab-title top-form-tab-title">
                                        <h4 style="padding:9px;">Formation Information</h4>
                                        <div class="active-width">
                                            <?php
                                           /*dd($agent);
                                            exit()*/
                                            ?>
                                    </div>
                                </div>
                                <?php
                                ?>
                                 
                                    <form method="post" class="form-horizontal" id="formation_info_form" enctype="multipart/form-data" action="{{ route('employee.empupdateadminformationsinfo',$agent->id) }}">
                                                             {{csrf_field()}} {{method_field('PATCH')}}
                                
                                    <div class="form-tab">
                                    

                                    <label class="col-lg-4 col-md-4">Type of Entity :</label>

                                    <div class="col-lg-6 col-md-8">

                                        <select type="text" class="form-control" name="typeofcorp" id="typeofcorp" placeholder="Enter Your Company Name" data-bv-field="typeofcorp" @if(!empty($agent->sos_certi_one)) readonly style="pointer-events:none" @endif  @if(!empty($agent->sos_certi_two)) readonly style="pointer-events:none" @endif required>

                                            <option value="">---Select---</option>

                                            <option value="C Corporation" @if($agent->typeofcorp=='C Corporation') selected @endif>C Corporation</option>

                                            <option value="S Corporation" @if($agent->typeofcorp=='S Corporation') selected @endif>S Corporation</option>

                                            <option value="Double Member LLC" @if($agent->typeofcorp=='Double Member LLC') selected @endif>LLC Double Member</option>

                                            <option value="Single Member LLC" @if($agent->typeofcorp=='Single Member LLC') selected @endif>LLC Single Member</option>

                                        </select>           

                                    </div>

                                </div>
                                <div class="form-tab {{ $errors->has('state_of_formation') ? ' has-error' : '' }}">

                                    <label class="col-lg-4 col-md-4">State of Formation :</label>
                                    <div class="col-lg-6 col-md-8">
                                        <div class="row">

                                            <div class="col-md-4">
        
                                                <select name="state_of_formation" id="state_of_formation" class="form-control" required readonly>
        
                                                    <?php
        
                                                       $usa_states = \App\Models\State::where('countrycode','USA')->get();
        
                                                    ?>
        
                                                    <option value="">Select State</option>
        
                                                    @foreach($usa_states AS $state)
        
                                                        <option value="{{$state->code}}" @if($agent->basic_state == $state->code) selected @endif>{{$state->code}}</option>
        
                                                    @endforeach
        
                                                </select>
        
                                                <!-- <input name="state_of_formation" value="{{Auth::user()->state_of_formation}}" type="text" placeholder="" id="state_of_formation" class="form-control" readonly="" > -->
        
        
        
        
        
                                                @if ($errors->has('state_of_formation'))
        
                                                <span class="help-block">
        
                                                    <strong>{{ $errors->first('state_of_formation') }}</strong>
        
                                                </span>
        
                                                @endif
        
                                            </div>
        
                                            <label class="col-md-4">Date of Formation :</label>
        
                                            <div class="col-md-4">
        
                                                <input name="date_of_formation" value="{{date('m/d/Y',strtotime(Auth::user()->date_of_formation))}}" type="text" placeholder="" id="date_of_formation" class="form-control" required readonly>
        
                                            </div>
                                        </div>
                                    </div>


                                </div>
                                <div class="form-tab">

                                    <label class="col-lg-4 col-md-4">Legal Name :</label>

                                    <div class="col-lg-6 col-md-8">
                                   <?php
                                  /*  dd($agent->fname);
                                    exit();*/?>
                                        <input type="text" name="formation_legalname" id="formation_legalname" 
                                            value="{{ $agent->usertype == 'Agent' ? $agent->fname . ' ' . $agent->mname . ' ' . $agent->lname : $agent->company_name }}" 
                                            class="form-control" placeholder="Legal Name" required readonly>


                                                 

                                       <!-- <input type="text" name="formation_legalname" id="formation_legalname" value="{{Auth::user()->formation_legalname}}" class="form-control" placeholder="Legal Name" required readonly>-->

                                        <!--<input type="text" name="formation_legalname" value="{{Auth::user()->company_name}}" value="{{Auth::user()->formation_legalname}}" class="form-control" placeholder="Legal Name" >-->

                                    </div>

                                </div>



                                <div class="form-tab {{ $errors->has('contact_number') ? ' has-error' : '' }}">

                                    <label class="col-lg-4 col-md-4">Control Number :</label>
                                    <div class="col-lg-6 col-md-8">
                                        <div class="row">
                                            <div class="col-md-4">
        
                                                <input type="text" class="form-control" id="contact_number1" name="contact_number" maxlength="8" value="{{ $agent->contact_number}}" style="text-transform: capitalize;" placeholder="Control Number" required>
        
                                                @if ($errors->has('contact_number'))
        
                                                <span class="help-block">
        
                                                    <strong>{{ $errors->first('contact_number') }}</strong>
        
                                                </span>
        
                                                @endif
        
                                            </div>
        
                                            <?php  $user = DB::table('users')->first(); ?>
                                            <div class="col-lg-4 col-md-4 custom-disabled cut-sect" style="margin-top: 7px;">
        
                                                <input type="radio" id="corporation" name="corporation" @if($user->corporation=='Corporation') checked @endif maxlength="8" value="Corporation" style="text-transform: capitalize;margin: 0;" placeholder="Control Number">
        
                                                <span class="cust01" style="margin-left: 30px;">Corporation</span>
        
                                            </div>
        
                                            <div class="col-md-4 custom-disabled cut-sect" style="margin-top: 7px;">
        
                                                <input type="radio"  id="corporation1" @if($user->corporation=='LLC') checked @endif name="corporation" maxlength="8" value="LLC" style="text-transform: capitalize;margin: 0;" placeholder="Control Number">
        
                                               <span class="cust01" style="margin-left: 30px;"> LLC</span>
        
                                            </div>

                                        </div>
                                    </div>


                                </div>
                                <div class="form-tab">

                                    <label class="col-lg-4 col-md-4 corporation-certi">Certificate Of Corporation :</label>

                                    <!-- <label class="col-lg-4 col-md-4 llc-certi">Certificate Of Organization :</label> -->

                                    <div class="col-lg-6 col-md-8">

                                        <div class="row">                                            

                                            <?php //if(Auth::user()->sos_certi_one != null) { ?>

                                            <div class="col-lg-6 col-md-6 sos-certi-one-view" style="position: relative;">

                                                <input type="hidden" id="uploaded_sos_certi_one" value="{{$agent->sos_certi_one}}">

                                                <!-- <a href="{{URL::asset('public/adminupload/'.Auth::user()->sos_certi_one.'')}}" target="_blank"> -->

                                                <a href="javascript:void(0)">

                                                <label num="sos_certi_one" class="corporation-certi openCertiModel btn btn-primary btn-block Certificate" style="text-align: center; background: rgb(16, 59, 104) !important; color: white !important; border: 3px solid rgb(16, 59, 104) !important; border-radius: 5px !important; margin-top: 0px !important; display: none;">Certificate Of Corporation</label>
                                                    

                                                    <label num="sos_certi_one" class="llc-certi openCertiModel btn btn-primary btn-block" style="text-align:center;background: #103b68 !important;color: white !important;border-color: #103b68 !important;border: 3px solid #103b68 !important;border-radius: 5px !important;margin-top:0px !important;">Certificat of Organization</label>
                                                     <span style="text-align: center !important;"> @if(isset($agent->sos_certi_one)){{$agent->sos_certi_one}}@endif</span>

                                                </a>                                                

                                            </div>

                                            <?php //} ?>

                                            <div class="col-lg-6 col-md-6 ">

                                                <label for="sos_certi_one" class="uplod-btn" style="background-color: #0f5387; padding: 7px 10px !important; color: #fff; border-radius: 4px; cursor:pointer;position: relative;">

                                                    Browse for File ...

                                                    <input type="file" class="form-control" id="sos_certi_one" name="sos_certi_one" placeholder="" accept="application/pdf" style="visibility:hidden;position: absolute; top:0px;left:0;">
                                                </label>                                                


                                                <?php /* if($agent->sos_certi_one != null) { ?>

                                                    
                                                    @csrf
                                                    <input type="hidden" name="certificate" value="sos_certi_one">
                                                    <button type="submit" onclick="return confirm('Are you sure?')"  href="{{ route('employee.empdeleteProfileCertis', ['agent' => $agent->id]) }}" style="border: 1px solid #e70000; border-radius: 3px; display: inline-flex; align-items: center; justify-content: center; margin-left: 10px;">
                                                        <i class="fa fa-trash" aria-hidden="true" style="margin: 0; padding: 5px !important;"></i>
                                                    </button>
                                               

                                                <?php } */ ?>

                                                    @if($agent->sos_certi_one != null)
                                                    <a class="btn-action btn-delete" href="javascript:void(0);"
                                                    onclick="deleteCertificate({{ $agent->id }}, 'sos_certi_one')"
                                                    style="border-radius: 3px; display: inline-flex; align-items: center; justify-content: center; margin-left: 10px;">
                                                        <i class="fa fa-trash" aria-hidden="true" style="margin: 0; padding: 5px !important;"></i>
                                                    </a>
                                                    @endif


                                                <p class="file_name"></p>

                                                <p style="color: red;">Only PDF file allow to upload.</p>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                                <div class="form-tab ">

                                    <label class="col-lg-4 col-md-4 corporation-certi">Articles Of Incorporation :</label>

                                    <!-- <label class="col-lg-4 col-md-4 llc-certi">Articles Of Organization :</label> -->

                                    <div class="col-lg-6 col-md-8">

                                        <div class="row">                                       

                                        <?php //if(Auth::user()->sos_certi_two != null) { ?>

                                            <div class="col-lg-6 col-md-6  sos-certi-two-view" style="position: relative;">

                                                <input type="hidden" id="uploaded_sos_certi_two" value="{{$agent->sos_certi_two}}">

                                                <a href="javascript:void(0)">

                                                    <label num="sos_certi_two" class="corporation-certi openCertiModel btn btn-primary btn-block" style="text-align: center; background: rgb(16, 59, 104) !important; color: white !important; border: 3px solid rgb(16, 59, 104) !important; border-radius: 5px !important; margin-top: 0px !important; display: none;">Articles Of Incorporation</label>
                                                    <label num="sos_certi_two" class="llc-certi openCertiModel btn btn-primary btn-block" style="text-align:center;background: #103b68 !important;color: white !important;border-color: #103b68 !important;border: 3px solid #103b68 !important;border-radius: 5px !important;margin-top:0px !important;">Article of Organiztion</label>
                                                    <span style="text-align: center !important;">@if(isset($agent->sos_certi_two)){{$agent->sos_certi_two}}@endif</span> 

                                                </a>

                                            </div>

                                        <?php //} ?>

                                            <div class="col-lg-6 col-md-6 ">

                                                <label for="sos_certi_two" style="background-color: #0f5387; padding: 7px 10px !important; color: #fff; border-radius: 4px; cursor:pointer;position: relative;">

                                                    Browse for File ...

                                                    <input type="file" class="form-control" accept="application/pdf" id="sos_certi_two" name="sos_certi_two" placeholder="" style="visibility:hidden;position: absolute; top:0px;left:0;">
                                                </label>


                                              <!--  if($agent->sos_certi_two != null) { ?>

                                                   
                                                  
                                                    <input type="hidden" name="certificate" value="sos_certi_two">
                                                    <button type="submit" onclick="return confirm('Are you sure?')"  href="{{ route('employee.empdeleteProfileCertis', ['agent' => $agent->id]) }}" style="border: 1px solid #e70000; border-radius: 3px; display: inline-flex; align-items: center; justify-content: center; margin-left: 10px;">
                                                        <i class="fa fa-trash" aria-hidden="true" style="margin: 0; padding: 5px !important;"></i>
                                                    </button> -->

                                                    @if($agent->sos_certi_two != null)
                                                        <a class="btn-action btn-delete" href="javascript:void(0);"
                                                        onclick="deleteCertificate({{ $agent->id }}, 'sos_certi_two')"
                                                        style="border-radius: 3px; display: inline-flex; align-items: center; justify-content: center; margin-left: 10px;">
                                                            <i class="fa fa-trash" aria-hidden="true" style="margin: 0; padding: 5px !important;"></i>
                                                        </a>
                                                    @endif
                                               
                                            
                                                <p class="file_name"></p>

                                                <p style="color: red;">Only PDF file allow to upload.</p>

                                            </div>

                                        </div>

                                    </div>

                                </div>
                                @if(Auth::user()->corporation=='LLC') <style>#hide1{

                                    display:none

                                    }

                                    #hide2{

                                    display:none

                                    }</style>  @endif
                                <div class="form-tab" style="display:none;">

                                <label class="col-lg-4 col-md-4" style="padding: 10px 0 !important;">Secretary of State :</label>

                                <div class="col-lg-6 col-md-8">

                                    <div class="row">

                                        <div class="col-md-6">

                                            <a data-toggle="modal" num="SOS Certificate" id="hide1" class="btn btn-primary btn-block btn-certi btn3d Certificate-btn btn3d btn-info Certificate-btn openBtn Pro-btn">Certificate of Corporation</a>

                                            <a data-toggle="modal" num="CERTIFICATE OF ORGANIZATION" id="show1" @if(Auth::user()->corporation=='LLC') style="display:block"  @else style="display:none"  @endif class="btn btn-primary btn-block btn-certi btn3d Certificate-btn btn3d btn-info Certificate-btn openBtn Pro-btn">Certificate of Organization</a>

                                            <!--<a href="#" class="btn btn-primary btn-block btn-certi">Certificate of Formation</a>-->

                                        </div>

                                        <div class="col-md-6">

                                            <a data-toggle="modal" num="SOS-AOI" id="hide2" class="btn btn-primary btn-block btn-certi btn3d Certificate-btn btn3d btn-info Certificate-btn openBtn Pro-btn">Articles of Incorporation</a>

                                            <a data-toggle="modal" num="ARTICLES OF ORGANIZATION" id="show2" @if(Auth::user()->corporation=='LLC') style="display:block"  @else style="display:none"  @endif class="btn btn-primary btn-block btn-certi btn3d Certificate-btn btn3d btn-info Certificate-btn openBtn Pro-btn">Articles of Organization</a>



                                            <!--<a href="#" class="btn btn-primary btn-block btn-certi">Articles of Incorporation</a>-->

                                        </div>

                                    </div>

                                </div>

                                </div>

                                <div class="form-tab agent-box">

                                    <label class="col-lg-4 col-md-4">Agent Name :</label>

                                    <div class="col-lg-6 col-md-8">

                                        <div class="row">

                                            <div class="col-md-5 col-xs-5">

                                                <input type="text" name="agent_fname" id="agent_fname" value="{{$agent->fname}}" class="form-control" placeholder=""  required>

                                            </div>

                                            <div class="col-md-2 col-xs-2 p-0 p-15">
                                                <input type="text" name="agent_mname" id="agent_mname" value="{{$agent->mname}}" maxlength="1" class="form-control" placeholder="" >
                                            </div>

                                            <div class="col-md-5 col-xs-5">

                                                <input type="text" name="agent_lname" id="agent_lname" value="{{$agent->lname}}" class="form-control" placeholder="" required>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                                

                                    <div class="form-tab renewal-box">

                                      <label class="col-lg-4 control-label col-md-4">Renewal Date :</label>
                                      <div class="col-lg-6 col-md-8">
                                        <div class="row">
                                            <div class="col-md-5">
                                               <input type="text" name="agent_fnames" id="agent_fnames" value="Apr/01/2024" class="form-control" placeholder="" readonly>
                                            </div>   
                                            <div class="col-md-7 p-0">
                                                <div class="col-md-6 pl-0">
                                                    <a style="display:block;" href="{{url('/Ganesh-Admin/workstatus')}}" target="_blank" class="btn_new btn-renew">Renew Record</a>
                                                </div>
                                                <div class="col-md-6 pl-0">
                                                    <a style="display:block;" href="#" target="_blank" class="btn_new btn-renew">Renew</a>
                                                </div>
                                            </div>
                                        </div>
                                      </div>


                                            

                                    </div>

                                <div class="form-tab-title" style="margin-bottom: 0px !important;">

                                    <h4>Shareholder Information</h4>

                                </div>

                                <div class="col-md-12 col-xl-12 col-sm-12 mb-1 text-right" style="margin-bottom: -19px; float:right; z-index:1;">

                                    <a href="javascript:void(0);" class="btn btn-success cloneRow add-button" data-toggle="modal" id="addShareholder" data-target="#addShareholdermodel" style="margin: 0;">

                                        <span class="btn-label"><i class="mdi mdi-plus"></i></span>ADD

                                    </a>

                                </div>

                                <div class="col-md-12 col-xl-12 col-sm-12 ">
                                                
                                    <div class="table-responsive">  
                                    <?php
                                    $admin_shareholder= App\Models\admin_shareholder::where('agent_id', $agent->id)->get();    
                                    // $total =  App\admin\agent_shareholder::where('agent_id', $agent->id)->sum('agent_per');    
                                    ?> 
                                    <table class="table table-hover table-bordered" id="shareholder">

                                        <thead>

                                            <tr>

                                            <th>No</th>

                                            <th>First Name </th>

                                            <th>Middle Name</th>

                                            <th>Last Name</th>

                                            <th>Position</th>

                                            <th style="width: 120px;">Percentage</th>

                                            <th>Orignal Issue</th>

                                            <th>Effective Date</th>

                                            <th>Status </th>

                                            <th style="min-width:100px;" class="noExport">Action </th>

                                        </tr>

                                    </thead>

                                    <tbody>
                                    
                                    @foreach($admin_shareholder as $ak)

                                            <tr>

                                                <td style="text-align:center;">{{ $loop->index + 1 }}</td>

                                                <td >{{$ak->agent_fname1}}</td>

                                                <td>{{$ak->agent_mname1}}</td>    

                                                <td >{{$ak->agent_lname1}}</td>

                                                <td>{{$ak->agent_position}}</td>  

                                                <td style="text-align:right;">{{ sprintf("%.2f", $ak->agent_per) }}</td>

                                                <td style="text-align:center;" >@if($ak->agent_orignalissue === 'Yes')
                                                    <span style="text-align:center;color:green;font-size: 24px;" class="right-symbol">&#10003;</span> 
                                                    @endif</td>  

                                                <td style="text-align:center;">{{ date('m/d/Y', strtotime($ak->effective_date)) }}</td> 

                                                <td >{{$ak->agentstatus}}</td>

                                                <td style="text-align:center;">

                                                
                                                <a href="" style="background:transparent" class="edit_button_agentdetail btn-action btn-view-edit" data-toggle="modal" id="editShareholder"  data-id="{{$ak->id}}" data-target="#editShareholdermodel" style="margin:0;"><i class="fa fa-edit" style= margin:0;"></i></a>
                                                

                                                <a href="#" class="btn-action btn-delete" data-id="{{$ak->id}}-{{$agent->id}}"><i class="fa fa-trash" style=" margin:0;"></i></a>

                                                </td>

                                            </tr> 

                                            

                                            @endforeach


                                        </tbody>

                                        <tfoot>
                                            <tr>
                                                <td colspan="4"></td>
                                                <td>
                                                    <div class="share_tab share_position" style="width: 100%;"><label class="share_total">Total :</label></div>
                                                </td>
                                                <td>
                                                    <div class="share_tab" style="width:100%">
                                                        <input name="total" value="{{ number_format($total,2)}}%" data-totalvalue="{{ number_format($total,2)}}%" type="text" placeholder="" id="total" style="text-align:right;" class="txtOnly form-control total" readonly/>
                                                        <p style="display:none;color:red;float: left;" id="t1">This should be not more then 100.00%</p>
                                                        <p style="display:none;color:red;float: left;" id="t2">It should be need to complete 100%</p>
                                                    </div> 
                                                </td>
                                            </tr>
                                        </tfoot>
                                    

                                    </table>

                                </div>
                                <div class="col-md-12">

                                    <div class="btn-box" style="margin-top: 10px;justify-content: center;">
                                        <button type="submit" class="btn_new_save" style="margin-bottom: 0;padding:0px !important; width:78px !important; height:26px !important">Save</button>
                                        <a href="{{url('/employee/empagent')}}" class="btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important; margin-left: 15px;"> Cancel </a>
                                        <!-- <button type="button" class="btn btn-primary1 btn_new_update_email" style="width:30%;" id="update_email">Update Email</button> -->
                                    </div>
                                </div>
                                </div>
                            
                                </form>  

                            </div>

                            <div class="tab-pane {{$active5}}" id="5">
                                <div class="responsibility-5">
                                    <div id="responsibility">
                                        <div class="col-md-12 col-sm-12 col-xs-12">
                                            <div class="add-btns" style="top: 3px;right: 15px;">
                                              <?php
                                                $Insuranceagreement = DB::table('Insurancelicense')->where('agent_id', $agent->id)->get();
                                                if (count($Insuranceagreement) > 0) {
                                                ?>
                                                    <a class="btn btn-primary note contact-table pull-right" data-toggle="modal" data-target="#admincontactdetailproduct">
                                                        Add Product
                                                    </a>
                                                <?php
                                                }
                                                ?>
                                            </div>

                                            <div id="addcontactdetailTableproduct">
                                                <div class="table-responsive">
                                                    <table class="table table-hover table-bordered dataTable no-footer text-left" id="ContactDataTablebondproduct">

                                                        <thead class="table-thead">
                                                            <tr>
                                                                <th style="width: 10%;">No</th>
                                                                <th style="width: 40%;">Type of Insurance</th>
                                                                <th style="width: 30%;">State</th>
                                                                <th style="width: 30%;">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        
                                                            <?php
                                                            $cdetailpro = DB::table('agent_licence_pro')->where('agent_id', $agent->id)->get();
                                                            ?>
                                                            @foreach ($cdetailpro as $index => $commiss)
                                                            
                                                            <tr id="row">
                                                                <td style="text-align:center">{{ $index + 1 }}</td>
                                                                <td>
                                                                    <?php if($commiss->typeofinsurance == "Health"){ ?>
                                                                    Accident and Sickness
                                                                    <?php } else { ?>
                                                                    {{$commiss->typeofinsurance}}
                                                                    <?php } ?></td>
                                                                <td style="text-align:center">{{ $commiss->state }}</td>
                                                                <td style="text-align:center;">
                                                                <?php
                                                                $hust = DB::table('Insurancelicense')
                                                                    ->where('profession', $commiss->typeofinsurance)
                                                                    ->where('agent_id', $commiss->agent_id)
                                                                    ->value('id');

                                                                $used = DB::table('agent_commission_info')
                                                                    ->where('agreement_license', $hust)
                                                                    ->orWhere('agreement_license', $commiss->typeofinsurance)
                                                                    ->exists(); 
                                                                ?>

                                                                @if(!$used)
                                                                    <a class="btn-action btn-delete deleteproduct" 
                                                                    data-id="{{ $commiss->id }}" 
                                                                    style="background:transparent" 
                                                                    onclick="return confirm('Are you sure you want to delete this item?');" 
                                                                    href="{{ route('agent.empagentdeleteproduct', $commiss->id) }}">
                                                                        <i class="fa fa-trash"></i>
                                                                    </a>
                                                                    @else
                                                                    <a class="btn-action btn-delete " href="#" data-toggle="modal" data-target="#UserrightsModaldelete">
                                                                        <i class="fa fa-trash"></i>
                                                                    </a> 
                                                                @endif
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

                            </div>
                            <div class="tab-pane {{$active7}}" id="7">
                                <div class="responsibility-7">
                                    <div id="responsibility">
                                    </div>
                                </div>
                              <?php $comm = DB::table('commercial_industry')->where('agent',$agent->id)->get();
                                      $bond = DB::table('commercial_bond')->where('agent',$agent->id)->get();
                                      $health = DB::table('commercial_health')->where('agent',$agent->id)->get(); 
                                      $life = DB::table('commercial_life')->where('agent',$agent->id)->get(); ?>
                                @php
                                    $years = [];

                                    // Add years from static range
                                    $currentYear = date("Y");
                                    for ($year = 2020; $year <= $currentYear; $year++) {
                                        $years[] = $year;
                                    }

                                    // Add years from all datasets
                                    foreach ([$comm, $bond, $health, $life] as $dataset) {
                                        foreach ($dataset as $item) {
                                            if (isset($item->transactiondate)) {
                                                $years[] = date('Y', strtotime($item->transactiondate));
                                            }
                                        }
                                    }

                                    // Remove duplicates and sort
                                    $years = array_unique($years);
                                    sort($years);
                                @endphp
                           <!-- Wholesaler View -->
                           <div class="add-btns" style="margin-bottom: -35px !important;margin-top: 0px; top: 10px !important;">
                                    <div style="">
                                        <!-- Year Filter -->
                                        <div style="margin-bottom: 5px;">
                                            <!-- Year Filter (Dynamic) -->
                                            <span style=" display: inline-block;">Filters :</span>
                                            <select id="yearFilters" class="form-control" style="width: 200px; display: inline-block;">
                                                <option value="">Select Year</option>
                                               @foreach($years as $year)
                                                    <option value="{{ $year }}">{{ $year }}</option>
                                                 @endforeach
                                            </select>

                                            <!-- Type of Policy Filter -->
                                            <input type="text" id="policyTypeFilters" class="form-control" placeholder="Type of Policy" style="width: 200px; display: inline-block; margin-left: 10px;">

                                            <input type="text" id="insuranceCompanyFilters" class="form-control" placeholder="Insurance Company" style="width: 200px; display: inline-block; margin-left: 10px;">
                                        </div>
                                    </div>
                                </div>
                        
                                <div id="addpolicyTable">
                                    <div class="table-responsive">
                                        <table class="table table-hover table-bordered dataTable no-footer text-left" id="historyDataTable">
                                            <thead class="table-thead">
                                                <tr>
                                                    <th style="text-align: center;width: 20px;">No</th>
                                                    <th style="text-align: center;width: 40px;">Period<br>Expire Date</th>
                                                    <th style="text-align: center;width: 110px;">
                                                        Policy Number<br>
                                                        <div style="width: 100%; height: 1px; background-color: black; margin: 2px 0;"></div>
                                                        Type of Policy
                                                    </th>
                                                    <th style="text-align: center;width: 180px;">
                                                        Member ID<br>
                                                        <div style="width: 100%; height: 1px; background-color: black; margin: 2px 0;"></div>
                                                        Member Name
                                                    </th>
                                                    <th style="text-align: center;width: 130px;" class="noExport">Insurance Company</th>
                                                    <th style="text-align: center;width: 180px;" class="noExport">Wholseller</th>
                                                    <th style="text-align: center;width: 100px;">Total Premium</th>
                                                    <th style="text-align: center;width: 130px;">State</th>
                                                    <th style="text-align: center;width: 120px;" class="noExport">Premium </th> 
                                                    <th style="text-align: center;width: 120px;" class="noExport">Rate </th> 
                                                    <th style="text-align: center;width: 120px;" class="noExport">Amount </th> 
                                                    <th style="text-align: center;width: 120px;" class="noExport">Status </th> 
                                                    <th style="text-align: center;width: 120px;" class="noExport">Transaction Date </th>                                           
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $datains = DB::table('commercial_industry')
                                                    ->where('agent', $agent->id)
                                                    ->get();
                                                $datainsb = DB::table('commercial_bond')
                                                    ->where('agent', $agent->id)
                                                    ->get();
                                                $datainsh = DB::table('commercial_health')
                                                    ->where('agent', $agent->id)
                                                    ->get();
                                                ?>
                                                @if ($datains->isEmpty() && $datainsb->isEmpty() && $datainsh->isEmpty())
                                                    <tr>
                                                        <td colspan="9" style="text-align: center;">No data available</td>
                                                    </tr>
                                                @else
                                                    @foreach ($datains as $ins)
                                                        <tr>
                                                            <td style="text-align: center;">{{ $loop->index + 1 }}</td>
                                                            <td style="text-align: center;">
                                                                {{date('m/d/Y',strtotime($ins->effective_date))}}<br>
                                                                {{date('m/d/Y',strtotime($ins->expiry_date))}}
                                                            </td>
                                                            
                                                            <td style="text-align: center;">
                                                            <a href="{{ url('employee/emplcustomeredit/'.$ins->member_id.'/edit') }}?tab=6&active=1&modal={{ $ins->id }}" style="text-decoration: underline;">
                                                                {{ $ins->policy_number ?? '' }}
                                                                <br>
                                                            <?php
                                                                $polidata = DB::table('cust_commricial_ind')->where('id', $ins->comm_id)->value('ind_name');
                                                                echo $polidata ?? '';
                                                                ?>
                                                                </a>
                                                            </td>
                                                            <td>
                                                                <?php
                                                                    $cdata = DB::table('customers')
                                                                        ->where('id', $ins->member_id)
                                                                        ->select('company_name', 'filename')
                                                                        ->first();

                                                                    if (!empty($cdata)) {
                                                                        // Filename with underline
                                                                        echo '<a href="' . url('employee/employeecustomer') . '" style="text-decoration: underline;">' 
                                                                            . htmlspecialchars($cdata->filename) . 
                                                                            '</a>';
                                                                        
                                                                        // Line break and company name below
                                                                        echo '<br><a href="' . url('employee/employeecustomer') . '">'
                                                                            . htmlspecialchars($cdata->company_name) . 
                                                                            '</a>';
                                                                    } else {
                                                                        echo '';
                                                                    }
                                                                ?>
                                                            </td>
                                                            <td><a href="{{ url('/employee/insurancecompany') }}">{{ $ins->ins_company ?? '' }}</a></td>
                                                            <td><a href="{{ url('/employee/insurancecompany') }}">{{ $ins->wholseller ?? '' }}</td>
                                                            <td style="text-align: right;">{{ $ins->total_prime ?? '' }}</a></td>
                                                            
                                                                <?php 
                                                                $agentData = DB::table('agents')->where('id', $ins->agent)->select('basic_state')->first();
                                                                ?>
                                                                <td style="text-align: center;">
                                                                    @if(!empty($agentData->basic_state))
                                                                        <a class="btn-action myModalCommRate" style="cursor:pointer;" data-toggle="popover" title="State" data-placement="top"  
                                                                            data-content="{{ $agentData->basic_state }}">
                                                                            <i class="fa fa-eye"></i>
                                                                        </a>
                                                                    @endif
                                                                </td>
                                                                <?php
                                                                $premium = DB::table('total_premium')->where('member_id', $ins->member_id)->where('policy_id', $ins->id)->select('premium_count')->first();
                                                                $list = DB::table('commercialrate_product')->where('state', $agentData->basic_state)->select('rate')->first();
                                                                
                                                                $premium_count = isset($premium->premium_count) ? $premium->premium_count : 0;
                                                                $rate = isset($list->rate) ? $list->rate : 0;
                                                                
                                                                $premium_count = str_replace(",", "", $premium_count);
                                                                $premium_count = (float) $premium_count; 
                                                                $rate = (float) $rate;
                                                                $total_amount = ($premium_count * $rate) / 100;
                                                   
                                                                ?>
                                                                <td style="text-align: right;">{{ number_format((float) $premium_count, 2) }}</td>
                                                                <td style="text-align: right;">{{ $rate }}%</td>
                                                                <td style="text-align: right;">{{ number_format((float) $total_amount, 2) }}</td>
                                                                <td>
                                                                <?php   $commer = DB::table('commercial_industry')->where('comm_id',$ins->comm_id)->where('member_id',$ins->member_id)->orderby('id','desc')->first();   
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

                                                                        if(isset($commer->policystatus) && $commer->policystatus == 'Cancel') 
                                                                        {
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
                                                                ?>{{$status ?? ''}}
                                                                </td>
                                                                <td style="text-align:center">{{ $ins->transactiondate ?? '' }}
                                                                </td>

                                                        </tr>
                                                    @endforeach

                                                    @foreach ($datainsb as $ins)
                                                        <tr>
                                                            <td style="text-align: center;">{{ $loop->index + 1 }}</td>
                                                            <td style="text-align: center;">
                                                                {{date('m/d/Y',strtotime($ins->effective_date))}}<br>
                                                                {{date('m/d/Y',strtotime($ins->expiry_date))}}
                                                            </td>
                                                            
                                                            <td style="text-align: center;">
                                                            <a href="{{ url('employee/emplcustomeredit/'.$ins->member_id.'/edit') }}?tab=6&active=1&modal={{ $ins->id }}" style="text-decoration: underline;">
                                                                {{ $ins->policy_number ?? '' }}
                                                            <br>
                                                            <?php
                                                            $polidata = DB::table('cust_commricial_bond')->where('id', $ins->comm_id)->value('ind_name');
                                                            echo $polidata ?? '';
                                                            ?>
                                                            </a>
                                                            </td>
                                                            <td>
                                                                <?php
                                                                    $cdata = DB::table('customers')
                                                                        ->where('id', $ins->member_id)
                                                                        ->select('company_name', 'filename')
                                                                        ->first();

                                                                    if (!empty($cdata)) {    
                                                                        // Filename with underline
                                                                        echo '<a href="' . url('employee/employeecustomer') . '" style="text-decoration: underline;">' 
                                                                            . htmlspecialchars($cdata->filename) . 
                                                                            '</a>';
                                                                        
                                                                        // Line break and company name below
                                                                        echo '<br><a href="' . url('employee/employeecustomer') . '">'
                                                                            . htmlspecialchars($cdata->company_name) . 
                                                                            '</a>';
                                                                    } else {
                                                                        echo '';
                                                                    }
                                                                ?>
                                                            </td>
                                                            <td><a href="{{ url('/employee/insurancecompany') }}">{{ $ins->ins_company ?? '' }}</a></td>
                                                            <td><a href="{{ url('/employee/insurancecompany') }}">{{ $ins->wholseller ?? '' }}</td>
                                                            <td style="text-align: right;">{{ $ins->total_prime ?? '' }}</a></td>
                                                            
                                                            <?php 
                                                                $agentData = DB::table('agents')->where('id', $ins->agent)->select('basic_state')->first();
                                                                ?>
                                                                <td style="text-align: center;">
                                                                    @if(!empty($agentData->basic_state))
                                                                        <a class="btn-action myModalCommRate" style="cursor:pointer;" data-toggle="popover" title="State" data-placement="top"  
                                                                            data-content="{{ $agentData->basic_state }}">
                                                                            <i class="fa fa-eye"></i>
                                                                        </a>
                                                                    @endif
                                                                </td>
                                                                <?php
                                                                $premium = DB::table('total_premium')->where('member_id', $ins->member_id)->where('policy_id', $ins->id)->select('premium_count')->first();
                                                                if(isset($ins->wholseller)){
                                                                $inscompany = DB::table('insurancecompany')->where('company_name',$ins->wholseller)->first();
                                                                $polidata = DB::table('cust_commricial_bond')->where('id', $ins->comm_id)->value('ind_name');
                                                                $list = DB::table('insurance_bond')->where('insurance_id',$inscompany->id)->where('obilgee_name',$polidata)->first();
                                                                }
                                                            
                                                                $premium_count = isset($premium->premium_count) ? $premium->premium_count : 0;
                                                                $rate = isset($list->commission_rate) ? $list->commission_rate : 0;
                                                                
                                                                $premium_count = str_replace(",", "", $premium_count);
                                                                $premium_count = (float) $premium_count; 
                                                                $rate = (float) $rate;
                                                                $total_amount = ($premium_count * $rate) / 100;
                                                   
                                                                ?>
                                                                <td style="text-align: right;">{{ number_format((float) $premium_count, 2) }}</td>
                                                                <td style="text-align: right;">{{ $rate }}%</td>
                                                                <td style="text-align: right;">{{ number_format((float) $total_amount, 2) }}</td>
                                                                <td>
                                                                <?php   $commer = DB::table('commercial_bond')->where('comm_id',$ins->comm_id)->where('member_id',$ins->member_id)->orderby('id','desc')->first();   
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

                                                                        if(isset($commer->policystatus) && $commer->policystatus == 'Cancel') 
                                                                        {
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
                                                                ?>{{$status ?? ''}}
                                                                </td>
                                                                <td style="text-align:center">{{ $ins->transactiondate ?? '' }}
                                                                </td>

                                                        </tr>
                                                    @endforeach

                                                    @foreach ($datainsh as $ins)
                                                        <tr>
                                                            <td style="text-align: center;">{{ $loop->index + 1 }}</td>
                                                            <td style="text-align: center;">

                                                                {{date('m/d/Y',strtotime($ins->effective_date))}}<br>
                                                                {{date('m/d/Y',strtotime($ins->expiry_date))}}


                                                            </td>
                                                            
                                                            <td style="text-align: center;">
                                                            <a href="{{ url('employee/emplcustomeredit/'.$ins->member_id.'/edit') }}?tab=6&active=1&modal={{ $ins->id }}" style="text-decoration: underline;">
                                                                {{ $ins->policy_number ?? '' }}

                                                                <br>
                                                            
                                                            <?php
                                                                $polidata = DB::table('cust_commricial_health')->where('id', $ins->comm_id)->value('ind_name');
                                                                echo $polidata ?? '';
                                                                ?>
                                                                </a>
                                                            </td>
                                                            <td>
                                                                <?php
                                                                    $cdata = DB::table('customers')
                                                                        ->where('id', $ins->member_id)
                                                                        ->select('company_name', 'filename')
                                                                        ->first();

                                                                    if (!empty($cdata)) { 
                                                                        // Filename with underline
                                                                        echo '<a href="' . url('employee/employeecustomer') . '" style="text-decoration: underline;">' 
                                                                            . htmlspecialchars($cdata->filename) . 
                                                                            '</a>';
                                                                        
                                                                        // Line break and company name below
                                                                        echo '<br><a href="' . url('employee/employeecustomer') . '">'
                                                                            . htmlspecialchars($cdata->company_name) . 
                                                                            '</a>';
                                                                    } else {
                                                                        echo '';
                                                                    }
                                                                ?>
                                                            </td>
                                                            <td><a href="{{ url('/employee/insurancecompany') }}">{{ $ins->ins_company ?? '' }}</a></td>
                                                            <td><a href="{{ url('/employee/insurancecompany') }}">{{ $ins->wholseller ?? '' }}</td>
                                                            <td style="text-align: right;">{{ $ins->total_prime ?? '' }}</a></td>
                                                            
                                                            <?php 
                                                                $agentData = DB::table('agents')->where('id', $ins->agent)->select('basic_state')->first();
                                                                ?>
                                                                <td style="text-align: center;">
                                                                    @if(!empty($agentData->basic_state))
                                                                        <a class="btn-action myModalCommRate" style="cursor:pointer;" data-toggle="popover" title="State" data-placement="top"  
                                                                            data-content="{{ $agentData->basic_state }}">
                                                                            <i class="fa fa-eye"></i>
                                                                        </a>
                                                                    @endif
                                                                </td>
                                                                <?php
                                                             $premium = DB::table('total_premium')->where('member_id', $ins->member_id)->where('policy_id', $ins->id)->select('premium_count')->first();
                                                             $list = DB::table('commercialrate_product')->where('state', $agentData->basic_state)->select('rate')->first();
                                                            
                                                             $premium_count = isset($premium->premium_count) ? $premium->premium_count : 0;
                                                             $rate = isset($list->rate) ? $list->rate : 0;
                                                            
                                                             $premium_count = str_replace(",", "", $premium_count);
                                                             $premium_count = (float) $premium_count; 
                                                             $rate = (float) $rate;
                                                             $total_amount = ($premium_count * $rate) / 100;
                                                   
                                                                ?>
                                                                <td style="text-align: right;">{{ number_format((float) $premium_count, 2) }}</td>
                                                                <td style="text-align: right;">{{ $rate }}%</td>
                                                                <td style="text-align: right;">{{ number_format((float) $total_amount, 2) }}</td>
                                                                <td>
                                                                <?php   $commer = DB::table('commercial_health')->where('comm_id',$ins->comm_id)->where('member_id',$ins->member_id)->orderby('id','desc')->first();   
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

                                                                        if(isset($commer->policystatus) && $commer->policystatus == 'Cancel') 
                                                                        {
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
                                                                ?>{{$status ?? ''}}
                                                                </td>
                                                                <td style="text-align:center">{{ $ins->transactiondate ?? '' }}
                                                                </td>

                                                        </tr>
                                                    @endforeach
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div style="margin-top: 10px;">
                                            <label for="">Total Amount:</label>
                                            <input type="text" id="totalAmount" class="" style="width: 10%;" placeholder="">
                                            </div>
                            </div>
                                                  
                             <script>
                                                                
                                $(document).ready(function () {
                                    function applyFiltersAndUpdateTotal() {
                                        var yearValue = $('#yearFilters').val().toLowerCase();
                                        var policyTypeValue = $('#policyTypeFilters').val().toLowerCase();
                                        var insuranceCompanyValue = $('#insuranceCompanyFilters').val().toLowerCase();

                                        var totalAmount = 0;

                                        $('#historyDataTable tbody tr').each(function () {
                                            var year = $(this).find('td').eq(1).text().toLowerCase();
                                            var policyType = $(this).find('td').eq(2).text().toLowerCase();
                                            var insuranceCompany = $(this).find('td').eq(4).text().toLowerCase();
                                            var amountText = $(this).find('td').eq(10).text().replace(/[^0-9.]/g, ''); // Clean non-numeric
                                            var amount = parseFloat(amountText) || 0;

                                            var isVisible =
                                                (year.includes(yearValue) || !yearValue) &&
                                                (policyType.includes(policyTypeValue) || !policyTypeValue) &&
                                                (insuranceCompany.includes(insuranceCompanyValue) || !insuranceCompanyValue);

                                            $(this).toggle(isVisible);

                                            if (isVisible) {
                                                totalAmount += amount;
                                            }
                                        });

                                        $('#totalAmount').val(totalAmount.toFixed(2)); // Display total
                                    
                                    }

                                    // Attach filter event
                                    $("#yearFilters, #policyTypeFilters, #insuranceCompanyFilters").on('change keyup', applyFiltersAndUpdateTotal);

                                    // Initial calculation
                                    applyFiltersAndUpdateTotal();
                                });

                            </script>

                            <div class="tab-pane {{$active14}}" id="14">
                                <form method="post" class="" id="editAgentForms" action="{{route('agent.eeupdateclient',$agent->id)}}" enctype="multipart/form-data">
                                    {{csrf_field()}}
                                    <div class="form-tab">
                                        <label class="col-lg-4 control-label col-md-4">Are You Client With Financial Service Center? :</label>
                                        <div class="col-lg-5 col-md-8">
                                            <input type="checkbox" id="isfsc" onclick="myFscfunction()" name="isfsc" {{ $agent->isfsc ? 'checked' : '' }}>
                                        </div>
                                    </div>

                                    <div class="form-tab" id="myFscfunction" style="display: none;">
                                        <label class="col-lg-4 control-label col-md-4">Client ID :</label>
                                        <div class="col-lg-5 col-md-8">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <input type="text" class="form-control" name="clientid" id="clientid" value="{{$agent->clientid ?? ''}}">
                                                </div>
                                                <div class="col-md-4" id="accoutingLinks" style="display: none;">
                                                    <a href="#" id="accoutingLink" target="_blank" style="position: absolute; right: 38px; top: 10px;">Accouting Portal</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <div class="col-xs-12">
                                            <div class="btn-box">
                                                <ul>
                                                    <li><input type="submit" class="btn_new_save" id="addCommissionInfo11" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;"></li>
                                                    <li><a data-dismiss="modal" class="btn btn-danger btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;"> Cancel</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <div class="tab-pane {{$active11}}" id="11">
                                <div class="responsibility-11">
                                    <div id="responsibility">
                                        <input type="hidden" name="tabtoredirect" value="11">
                                        <div id="addCommissionTable" style="margin-top:7px;">
                                            <div class="add-btns">
                                                <?php
                                                $Insuranceagreement = DB::table('Insurancelicense')->where('agent_id', $agent->id)->get();
                                                if (count($Insuranceagreement) > 0) {
                                                ?>
                                                    <a class="btn btn-primary note contact-table  add-button" data-toggle="modal" data-target="#addCommission">Add Represent</a>
                                                <?php
                                                }
                                                ?>
                                              
                                                <span class="recordContact" style="display: none; padding: 15px; margin-bottom: 20px; border: 1px solid transparent; font-size: 18px; color: #00a65a !important; border-radius: 3px; font-weight: 600;"></span>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-hover table-bordered dataTable no-footer text-left" id="CommissionDataTable">
                                                    <thead class="table-thead">
                                                        <tr>
                                                            <th style="text-align: center;">No</th>
                                                            <th style="text-align: center;">DMI No</th>
                                                            <th style="text-align: center;">Insurance Company</th>
                                                            <th style="text-align: center;">State</th>
                                                             <th style="text-align: center;">Product Name</th>
                                                            <th style="text-align: center;" class="noExport">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php
                                                
                                                    $index = 1;
                                                    ?>
                                                    
                                                    @foreach ($insCommissionData as $commiss)
                                                
                                                                <?php 
                                                            $companyinforee= DB::table('insurancecompany')->where('id', $commiss->commission_insurance_company)->first();
                                                                ?>
                                                        <tr>
                                                            <td style="text-align: center">{{$index}}</td>
                                                            
                                                            <td style="text-align: center">
                                                                <a href="javascript:void(0)" onclick="editCommission({{ $commiss->id }})" data-id="{{ $commiss->id }}">@if(isset($companyinforee->insuranceid)){{$companyinforee->insuranceid}} @endif
                                                                </a>
                                                            </td>
                                                            
                                                            <td style="">
                                                                <a href="javascript:void(0)" onclick="editCommission({{ $commiss->id }})" data-id="{{ $commiss->id }}">@if(isset($companyinforee->company_name)){{$companyinforee->company_name}} ( @switch($companyinforee->type)
                                                                                                                                                                                                                                                                    @case('Insurance Company')
                                                                                                                                                                                                                                                                        IC
                                                                                                                                                                                                                                                                        @break
                                                                                                                                                                                                                                                                    @case('Insurance Company Wholesaler')
                                                                                                                                                                                                                                                                        ICW
                                                                                                                                                                                                                                                                        @break
                                                                                                                                                                                                                                                                    @case('Insurance Company Broker')
                                                                                                                                                                                                                                                                        ICB
                                                                                                                                                                                                                                                                        @break
                                                                                                                                                                                                                                                                    @default
                                                                                                                                                                                                                                                                        {{ $companyinforee->type }}
                                                                                                                                                                                                                                                                @endswitch ) @endif
                                                                </a>
                                                            </td>
                                                        
                                                            <td style="text-align: center;">@if(isset($commiss->statename))
                                                                <?php
                                                                    $allste = explode(',', $commiss->statename);
                                                                    if(count($allste) > 1)
                                                                    {   
                                                                ?>
                                                                <a 
                                                                    class="btn-action" 
                                                                    data-toggle="popover" 
                                                                    title="State" 
                                                                    data-placement="top" 
                                                                    data-content="{{ count($allste) > 1 ? $commiss->statename : $allste[0] }}">
                                                                    <i class="fa fa-eye"></i>
                                                                </a>
                                                                <?php }else{
                                                                    echo $commiss->statename;
                                                                } ?>
                                                                @endif
                                                            </td>
                                                            <td style="text-align: center;">
                                                                @if(isset($companyinforee->id))
                                                            <a href="{{ url('employee/insurancecompany/'.$companyinforee->id.'/edit') }}?tab=3" title="Insurance edit page" target="_blank">
                                                            <img src="{{ s3_private_url('insuranceCompanylogo/Conv.png') }}" 
                                                                style="height: 20px; width: 20px; vertical-align: middle;margin-right: 6px;" 
                                                                class="go-to-img">
                                                               </a>
                                                               @endif
                                                            </td>
                                                            <!-- <td style="text-align: center"><a class="btn-action btn-view-eye" style="background:transparent" href="javascript:void(0)" onclick="getCommissions({{ $commiss->id }})" data-id="{{ $commiss->id }}"><i class="fa fa-eye"></i></a> </td> -->
                                                            <td style="text-align:center;">
                                                                 @if(isset($companyinforee->id))
                                                                <a href="{{ url('employee/insurancecompany/'.$companyinforee->id.'/edit') }}" title="Insurance edit page" target="_blank">
                                                                    <img src="{{ s3_private_url('insuranceCompanylogo/Conv.png') }}" 
                                                                        style="height: 20px; width: 20px; vertical-align: middle; margin-right: 6px;" 
                                                                        class="go-to-img">
                                                                </a>
                                                                @endif
                                                                <a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="editCommission({{ $commiss->id }})" data-id="{{ $commiss->id }}"><i class="fa fa-edit"></i></a>
                                                                <a class="btn-action btn-delete" style="background:transparent" 
                                                                    onclick="confirmDelete({{ $commiss->id }})" href="#">
                                                                        <i class="fa fa-trash"></i>
                                                                    </a>

                                                                    <form action="{{ route('ageempupdateInsCommission', $commiss->id) }}" method="POST" 
                                                                        style="display:none" id="update_commission_id_{{ $commiss->id }}">
                                                                        @csrf
                                                                        <input type="hidden" name="insuranceid" value="{{ $commiss->id }}">
                                                                        <input type="hidden" name="agentid" value="{{ $agent->id }}">
                                                                    </form>
                                                                    <script>
                                                                        function confirmDelete(id) {
                                                                            if (confirm('Are you sure you want to delete this record?')) {
                                                                                document.getElementById('update_commission_id_' + id).submit();
                                                                            }
                                                                        }
                                                                    </script>
                                                            </td>
                                                        </tr>
                                                        <?php $index++; ?>
                                                
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                        <div class="clearfix"></div>
                                        <div id="addCommission" class="modal fade" role="dialog">
                                        <div class="modal-dialog" style="max-width: 800px;width: 800px;">

                                            <!-- Modal content-->
                                            <div class="modal-content note" style="max-width: 800px;width: 800px !important;!i;!;">
                                                <div class="modal-header icon-header">
                                                    <span class="pull-left col-md-4" style="font-weight:700;"></span>
                                                    <h4 class="modal-title col-md-4" style="font-weight:700;">Add Represent</h4>
                                                    <span class="pull-right col-md-4" style="font-weight:700;text-align:right;"></span>
                                                    <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                                </div>
                                                <form action="" method="post" id="addCommissionForm">
                                                    {{ csrf_field() }}
                                                    <div class="modal-body " style="width: 100%;">

                                                     <?php
                                                        $Insurancelicenses = DB::table('Insurancelicense')->where('agent_id', $agent->id)->orderBy('profession', 'ASC')->get(); ?>

                                                        <div class="form-group" style="margin-top:5px;">
                                                            <div class="col-md-4 col-xs-12" style="text-align:right;margin-top: 5px;">
                                                                <label for="agreement_license" style="margin-top: 7px;">Agreement License : </label>
                                                            </div>
                                                            <div class="col-md-6 col-xs-9" style="margin-top:5px;">
                                                                <select class="form-control select2" name="agreement_license" id="agreement_license">
                                                                    <option value="">--Select--</option>
                                                                    @foreach($Insurancelicenses as $ins_cmp)
                                                                        <option value="{{ $ins_cmp->id }}">{{ $ins_cmp->profession }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="form-group" style="margin-top:5px;">
                                                            <div class="col-md-4 col-xs-12" style="text-align:right;margin-top: 5px;">
                                                                <label for="agreement_state" style="margin-top: 7px;">Agreement State : </label>
                                                            </div>
                                                            <div class="col-md-6 col-xs-9" style="margin-top:5px;">
                                                                <select class="form-control select2" name="agreement_state" id="agreement_state">
                                                                    <option value="">--Select--</option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="form-group" style="margin-top:5px;">
                                                            <div class="col-md-4 col-xs-12" style="text-align:right;margin-top: 5px;">
                                                                <label for="commission_insurance_company" style="margin-top: 7px;">Insurance Company : </label>
                                                            </div>                                                           
                                                            
                                                            <div class="col-md-6 col-xs-9" style="margin-top:5px;">
                                                                <select class="form-control valid select2" aria-required="true" aria-invalid="false" name="commission_insurance_company" id="commission_insurance_company">
                                                                    <option value="">--Select--</option>
                                                                
                                                                </select>
                                                            </div>

                                                            <div class="col-md-1 col-xs-2 ">
                                                                <a class="" href="{{ url('/employee/insurancecompany/create') }}" title="Work Status - Share Ledger">
                                                                    <img src="{{s3_private_url('insuranceCompanylogo/Conv.png')}}" class="shareIcon" style="width: 25px; height: 25px; object-fit:contain;"><span class="redirectText"></span>
                                                                </a>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="form-group" style="margin-top:5px;">
                                                            <div class="col-md-4 col-xs-12" style="text-align:right;margin-top: 5px;">
                                                                <label for="commission_note" style="margin-top: 7px;">Note : </label>
                                                            </div>
                                                            <div class="col-md-6 col-xs-12" style="margin-top:5px;">
                                                                <textarea name="commission_note" id="commission_note" class="form-control"></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="form-group" style="margin-top:5px;">
                                                            <div class="col-md-4 col-xs-12" style="text-align:right;margin-top: 5px;"><label for="commission_note" style="margin-top: 7px;">State :</label></div>
                                                            <div class="col-md-6 col-xs-12" style="margin-top:5px;">
                                                                <?php
                                                                $allstate = DB::table('statemaster')->where('countrycode', 'USA')->get();

                                                                ?>
                                                                <select name="stateoldRepresent[]" multiple id="stateoldRepresent" class="form-control fsc-input select2">
                                                                @foreach($allstate as $allstlist)
                                                                    <option value="{{$allstlist->code}}">{{$allstlist->code}}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>

                                                    </div>
                                                    <div class="modal-footer">
                                                        <div class="col-xs-12">
                                                            <div class="btn-box">
                                                                <ul>
                                                                    <li><input type="button" class="btn_new_save" id="addCommissionInfo" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;"></li>
                                                                    <li><a data-dismiss="modal" class="btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;"> Cancel</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    
                                    </div>
                                </div>

                            </div>

                            <div id="admincontactdetailproduct" class="modal" role="dialog">
                                <div class="modal-dialog" style="max-width:600px;">
                                    <!-- Modal content -->
                                    <div class="modal-content note">
                                        <div class="modal-header">
                                            <span class="pull-left col-md-4 NoteTitleLeft">{{$agent->agent_id}}</span>
                                            <h4 class="modal-title col-md-5" style="font-weight:700;"> Add Product Detail</h4>
                                            <span class="pull-right col-md-3 NoteTitleRight" style="font-weight:700;text-align:right;">{{$agent->fname}} {{$agent->lname}}</span>
                                            <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>
                                        </div>

                                        <form id="primaryAddcontactproduct11111" action="" method="post">
                                            {{csrf_field()}}
                                            <div class="modal-body" style="width:100%;">
                                                <div class="form-tab">
                                                    <?php
                                                    $allstate = DB::table('statemaster')->where('countrycode', 'USA')->get();
                                                    ?>
                                                    <label class="control-label col-md-4">State:</label>
                                                    <div class="col-md-8">
                                                        <div class="row">
                                                            <div class="col-md-10"> 
                                                                <select name="agg_state" id="agg_state" class="form-control-insu agg_state1" placeholder="State">
                                                                    @foreach($allstate as $allstlist)
                                                                    <option value="{{$allstlist->code}}" <?php if ($allstlist->code == $agent->basic_state) : ?> selected="selected" <?php endif; ?>>{{$allstlist->code}}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-tab">
                                                    <label class="control-label col-md-4">Type of Product :</label>
                                                    <div class="col-md-8">
                                                        <div class="row">
                                                            <div class="col-md-10">
                                                                <?php
                                                                $insuranceProfessionsag = DB::table('Insurancelicense')
                                                                    ->where('agent_id', $agent->id)
                                                                    ->select('profession', 'state')
                                                                    ->get();
                                                                
                                                                    $existingInsurances = DB::table('agent_licence_pro')
                                                                ->where('agent_id', $agent->id)
                                                                ->pluck('typeofinsurance')->toArray();

                                                                ?>

                                                                <select type="text" class="form-control txtOnly select2" id="typeofinsurance" name="typeofinsurance" required>
                                                                    
                                                                </select>
                                                            </div>
                                                            <div class="col-lg-1 purchase_estimate_date-asterisktypeofinsurance error" style="color:red;padding: 0px;">
                                                                <i class="fa fa-asterisk "></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Hidden Field for State -->
                                            <input type="hidden" id="insuranceState" name="insuranceState" value="">
                                            <input type="hidden" id="agent_id" name="agent_id" value="{{$agent->id}}">

                                            <div class="modal-footer">
                                                <div class="col-xs-12">
                                                    <div class="btn-box">
                                                        <ul>
                                                            <li>
                                                                <input type="submit" class="btn_new_save" id="" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">
                                                            </li>
                                                            <li>
                                                                <a data-dismiss="modal" class="btn btn_new_cancel" style="width: 78px !important; padding:0px !important; height:26px !important; border-radius: 7px !important;">Cancel</a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <div id="editCommission1231" class="modal fade" role="dialog">
                                        <div class="modal-dialog" style="max-width: 800px;width: 800px;">

                                            <!-- Modal content-->
                                            <div class="modal-content note" style="max-width: 800px;width: 800px !important;!i;!;">
                                                <div class="modal-header icon-header">
                                                    <span class="pull-left col-md-4" style="font-weight:700;">{{$agent->agent_id}}</span>
                                                    <h4 class="modal-title col-md-4" style="font-weight:700;">Edit Represent</h4>
                                                    @if($agent->usertype=='Agency')
                                                    <span class="pull-right col-md-4 modal-heading" style="font-weight:700;text-align:right;">{{$agent->company_name}}</span>
                                                    @else
                                                    <span class="pull-right col-md-4 modal-heading" style="font-weight:700;text-align:right;">{{$agent->fname}} @if($agent->mname) {{$agent->mname}} @endif {{$agent->lname}}</span>
                                                    @endif
                                                    <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                                </div>
                                                <form method="post" id="addCommissionForm1234" action="{{ route('edit.editempCommissionInfoagen') }}">
                                                <input type="hidden" id="bisineidget" name="businessidupdate">
                                                    {{ csrf_field() }}
                                                    <input type="hidden" name="agentid" value="{{$agent->id}}">
                                                    <input type="hidden" id="compnydata">
                                                    <div class="modal-body " style="width: 100%;">
                                                        <div class="form-group" style="margin-top:5px;">
                                                            
                                                            <?php
                                                        $Insurancelicenses = DB::table('Insurancelicense')->where('agent_id', $agent->id)->orderBy('profession', 'ASC')->get(); ?>

                                                        <div class="form-group" style="margin-top:5px;">
                                                            <div class="col-md-4 col-xs-12" style="text-align:right;margin-top: 5px;">
                                                                <label for="agreement_license" style="margin-top: 7px;">Agreement License : </label>
                                                            </div>
                                                            <div class="col-md-6 col-xs-9" style="margin-top:5px;">
                                                                <select class="form-control select2" name="agreement_license" id="editagreement_license">
                                                                    <option value="">--Select--</option>
                                                                    @foreach($Insurancelicenses as $ins_cmp)
                                                                        <option value="{{ $ins_cmp->id }}">{{ $ins_cmp->profession }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="form-group" style="margin-top:5px;">
                                                            <div class="col-md-4 col-xs-12" style="text-align:right;margin-top: 5px;">
                                                                <label for="agreement_state" style="margin-top: 7px;">Agreement State : </label>
                                                            </div>
                                                            <div class="col-md-6 col-xs-9" style="margin-top:5px;">
                                                                <select name="agreement_state"  id="editagreement_state" class="form-control fsc-input select2">
                                                                    <option value="">--Select--</option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="form-group" style="margin-top:5px;">
                                                            <div class="col-md-4 col-xs-12" style="text-align:right;margin-top: 5px;">
                                                                <label for="commission_insurance_company" style="margin-top: 7px;">Insurance Company : </label>
                                                            </div>                                                           
                                                            
                                                            <div class="col-md-6 col-xs-9" style="margin-top:5px;">
                                                                <select class="form-control valid select2" aria-required="true" aria-invalid="false" name="commission_insurance_company" id="edit_commission_insurance_company123">
                                                                    <option value="">--Select--</option>
                                                                
                                                                </select>
                                                            </div>

                                                            <div class="col-md-1 col-xs-2 ">
                                                                <a class="" href="{{ url('/employee/insurancecompany/create') }}" title="Work Status - Share Ledger">
                                                                    <img src="{{ asset('public/images/Jump_Icon.png') }}" class="shareIcon" style="width: 25px; height: 25px; object-fit:contain;"><span class="redirectText"></span>
                                                                </a>
                                                            </div>
                                                        </div>

                                                        </div>
                                                        
                                                        <div class="form-group" style="margin-top:5px;">
                                                            <div class="col-md-4 col-xs-12" style="text-align:right;margin-top: 5px;">
                                                                <label for="commission_note" style="margin-top: 7px;">Note : </label>
                                                            </div>
                                                            <div class="col-md-6 col-xs-12" style="margin-top:5px;">
                                                                <textarea name="commission_note" id="editcommission_note" class="form-control"></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="form-group" style="margin-top:5px;">
                                                            <div class="col-md-4 col-xs-12" style="text-align:right;margin-top: 5px;"><label for="commission_note" style="margin-top: 7px;">State :</label></div>
                                                            <div class="col-md-6 col-xs-12" style="margin-top:5px;">
                                                               <?php
                                                                $allstate = DB::table('statemaster')->where('countrycode', 'USA')->get();
                                                                ?>
                                                               <select name="statename[]" multiple id="editcommission_state" class="form-control fsc-input select2">
                                                                @foreach($allstate as $allstlist)
                                                                    <option value="{{ $allstlist->code }}"
                                                                        @if(isset($selectedStates) && in_array($allstlist->code, $selectedStates)) selected @endif>
                                                                        {{ $allstlist->code }}
                                                                    </option>
                                                                @endforeach
                                                            </select>

                                                            </div>
                                                        </div>
                                                        

                                                    </div>
                                                    <div class="modal-footer">
                                                        <div class="col-xs-12">
                                                            <div class="btn-box">
                                                                <ul>
                                                                    <li><input type="submit" class="btn_new_save" id="addCommissionInfo123" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;"></li>
                                                                    <li><a data-dismiss="modal" class="btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;"> Cancel</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                            <div class="tab-pane {{$active8}}" id="8">
                                <div class="responsibility-8">
                                    <div id="responsibility">
                                        <div class="tabbable-custom nav-justified">
                                            <!-- Start Tab -->
                                           @php
                                                $conversation_tab = 'active';
                                                $appointment = '';
                                                $training = '';
                                                $notes_tab = '';

                                                if (request('active') == 2) {
                                                    $conversation_tab = '';
                                                    $notes_tab = 'active';
                                                }
                                            @endphp
                                            <ul class="nav nav-tabs nav-tabs1 nav-justified ">
                                                <li class="{{$conversation_tab}}"> <a href="#conversation" data-toggle="tab" class="tab_click" aria-expanded="true"> Conversation </a> </li>
                                                <li class="{{$notes_tab}}"> <a href="#note" data-toggle="tab" class="tab_click" aria-expanded="true"> Note </a> </li>
                                                <li class="{{$appointment}}"> <a href="#appointment" data-toggle="tab" class="tab_click" aria-expanded="true"> Appointment </a> </li>
                                                <li class="{{$training}}"> <a href="#training" data-toggle="tab" class="tab_click" aria-expanded="true"> Training </a> </li>
                                            </ul>
                                            <!-- End Tab -->
                                            <div class="tab-content">
                                                <!-- Start Company Info Tab -->
                                                <div class="tab-pane {{$conversation_tab}}" id="conversation">


                                                    <div class="table-responsive">
                                                        <table class="table table-hover table-bordered dataTable no-footer text-left" id="ConversationDataTable">
                                                       @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                        <div class="add-btns" >
                                                            <a class="btn btn-primary add-button" href="javascript:void(0)" style="min-width:30px !important;float: right;" data-toggle="modal" data-target="#myModalcustomershseet">Add Conversation</a>
                                                        </div>
                                                        @else
                                                        @if($userrights->add_con_sheet=='1')
                                                               <div class="add-btns" >
                                                            <a class="btn btn-primary add-button" href="javascript:void(0)" style="min-width:30px !important;float: right;" data-toggle="modal" data-target="#myModalcustomershseet">Add Conversation</a>
                                                        </div>
                                                        @else
                                                          <div class="add-btns" >
                                                            <a class="btn btn-primary " href="#" data-toggle="modal" data-target="#UserrightsModal" style="min-width:30px !important;float: right;" >Add Conversation</a>
                                                        </div>
                                                        @endif
                                                        @endif

                                                            <thead class="table-thead">
                                                                <tr>
                                                                    <th style="width: 30px;">No.</th>
                                                                    <th style="width: 120px;">Date - Day - Time</th>
                                                                    <th style="width: 340px;">Subject</th>
                                                                    <th style="width: 350px;">Details</th>
                                                                    <th style="width: 60px;" class="noExport">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach($conversations->where('agentbrokerid',$agent->id) as $key=>$conv)
                                                                <tr>
                                                                    <td style="text-align:center">{{++$key}}</td>
                                                                    <td style="text-align:center">{{date('m/d/Y',strtotime($conv->creattiondate))}} - {{$conv->day}} - {{$conv->time}}</td>
                                                                    <td>{{$conv->conrelatedname}}</td>
                                                                    <td>{{$conv->connotes}}</td>
                                                                    <td class="action" style="text-align:center;vertical-align:middle;">
                                                                         @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                                        <a class="btn-action btn-view-edit" style="background:transparent" class="getempuserConv" href="javascript:void(0)" onclick="getConvrsationsheet({{$conv->id}})" data-id="{{$conv->id}}"><i class="fa fa-edit" ></i></a>
                                                                        @else
                                                                        @if($userrights->edit_con_sheet=='1')
                                                                       <a class="btn-action btn-view-edit" style="background:transparent" class="getempuserConv" href="javascript:void(0)" onclick="getConvrsationsheet({{$conv->id}})" data-id="{{$conv->id}}"><i class="fa fa-edit" ></i></a>
                                                                        @else
                                                                        <a class="btn-action btn-view-edit" style="background:transparent"  href="#" href="#" data-toggle="modal" data-target="#UserrightsModal" ><i class="fa fa-edit" ></i></a>
                                                                        @endif
                                                                        @endif
                                                                        @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                                        <a class="btn-action btn-delete" style="background:transparent" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                    {event.preventDefault(); document.getElementById('delete-id-{{$conv->id}}').submit(); } else{event.preventDefault(); }" href="{{route('employee.deletecoversationsheet',$conv->id)}}"><i class="fa fa-trash" ></i></a>
                                                                        <form action="{{ route('employee.deletecoversationsheet',$conv->id) }}" method="post" style="display:none" id="delete-id-{{$conv->id}}">
                                                                            {{csrf_field()}} {{method_field('POST')}}
                                                                        </form>
                                                                        @else
                                                                         @if($userrights->delete_con_sheet=='1')
                                                                         <a class="btn-action btn-delete" style="background:transparent" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                    {event.preventDefault(); document.getElementById('delete-id-{{$conv->id}}').submit(); } else{event.preventDefault(); }" href="{{route('employee.deletecoversationsheet',$conv->id)}}"><i class="fa fa-trash" ></i></a>
                                                                        <form action="{{ route('employee.deletecoversationsheet',$conv->id) }}" method="post" style="display:none" id="delete-id-{{$conv->id}}">
                                                                            {{csrf_field()}} {{method_field('POST')}}
                                                                        </form>
                                                                         @else
                                                                            <a class="btn-action btn-delete" style="background:transparent"  href="#" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash" ></i></a>
                                                                         @endif
                                                                         @endif
                                                                    </td>
                                                                </tr>
                                                                @endforeach
                                                        </table>
                                                    </div>
                                                </div>

                                                <div class="tab-pane {{$notes_tab}}" id="note">

                                                    @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                    <div class="add-btns">
                                                        <a class="btn btn-primary" href="#" style="min-width:30px !important;float: right;padding:5px 10px!important;" id="AgentNote" data-toggle="modal" data-target="#myModalnotes">Add Note</a>
                                                    </div>
                                                    @else
                                                    @if($userrights->add_notes=='1')
                                                    <div class="add-btns">
                                                        <a class="btn btn-primary" href="#" style="min-width:30px !important;float: right;padding:5px 10px!important;" id="AgentNote" data-toggle="modal" data-target="#myModalnotes">Add Note</a>
                                                    </div>
                                                    @else
                                                    <div class="add-btns">
                                                        <a class="btn btn-primary" href="#" style="min-width:30px !important;float: right;padding:5px 10px!important;"   data-toggle="modal" data-target="#UserrightsModal" >Add Note</a>
                                                    </div>
                                                    @endif
                                                    @endif
                                                    <div class="clearfix"></div>
                                                    <div class="table-responsive">
                                                        <table class="table table-hover table-bordered dataTable no-footer text-left" id="NotesDataTable">
                                                            <thead class="table-thead">
                                                                <tr>
                                                                    <th style="width: 30px;">No.</th>
                                                                    <th style="width: 150px;">Date - Day - Time</th>
                                                                    <th style="width: 500px;">Types of Notes</th>
                                                                    <th style="width: 450px;">Notes</th>
                                                                    <th style="width: 80px;" class="noExport">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach($notes->where('noteagentbrokerid',$agent->id) as $key=>$note)
                                                                <tr>
                                                                    <td style="text-align:center">
                                                                        {{++$key}}
                                                                    </td>
                                                                    <td style="text-align:center">
                                                                        {{date('m/d/Y',strtotime($note->creattiondate))}} - {{$note->noteday}} - {{$note->notetime}}
                                                                    </td>
                                                                    <td>
                                                                        {{$note->notesrelatedcat}}
                                                                    </td>
                                                                    <td>
                                                                        {{$note->notes}}
                                                                    </td>
                                                                    <td class="action" style="text-align:center;vertical-align:middle;">
                                                                        <span>
                                                                        @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                                            <a class="btn-action btn-view-edit" style="background:transparent" class="getempuserConv" href="javascript:void(0)" onclick="getNotesheet({{$note->id}})" data-id="{{$note->id}}"><i class="fa fa-edit"></i></a>
                                                                        @else
                                                                        @if($userrights->edit_notes=='1')
                                                                        <a class="btn-action btn-view-edit" style="background:transparent" class="getempuserConv" href="javascript:void(0)" onclick="getNotesheet({{$note->id}})" data-id="{{$note->id}}"><i class="fa fa-edit"></i></a>
                                                                         @else
                                                                         <a class="btn-action btn-view-edit" style="background:transparent" href="#" data-toggle="modal" data-target="#UserrightsModal" ><i class="fa fa-edit"></i></a>
                                                                        @endif
                                                                        @endif
                                                                        @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                                            <a class="btn-action btn-delete" style="background:transparent" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                    {event.preventDefault(); document.getElementById('delete-id-{{$note->id}}').submit(); } else{event.preventDefault(); }" href="{{route('employee.deletenotesheett',$note->id)}}"><i class="fa fa-trash" ></i></a>
                                                                            <form action="{{ route('employee.deletenotesheett',$note->id) }}" method="post" style="display:none" id="delete-id-{{$note->id}}">
                                                                                {{csrf_field()}} {{method_field('POST')}}
                                                                            </form>
                                                                        @else
                                                                        @if ($userrights->delete_notes=='1')
                                                                        <a class="btn-action btn-delete" style="background:transparent" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                    {event.preventDefault(); document.getElementById('delete-id-{{$note->id}}').submit(); } else{event.preventDefault(); }" href="{{route('employee.deletenotesheett',$note->id)}}"><i class="fa fa-trash" ></i></a>
                                                                            <form action="{{ route('employee.deletenotesheett',$note->id) }}" method="post" style="display:none" id="delete-id-{{$note->id}}">
                                                                                {{csrf_field()}} {{method_field('POST')}}
                                                                            </form>
                                                                        @else
                                                                             <a class="btn-action btn-delete" style="background:transparent" href="#" data-toggle="modal" data-target="#UserrightsModal" ><i class="fa fa-trash" ></i></a>
                                                                            
                                                                        @endif
                                                                            
                                                                        @endif
                                                                        </span>
                                                                    </td>
                                                                </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>

                                                <div class="tab-pane {{$appointment}}" id="appointment">
                                                    <div class="clearfix"></div>
                                                    <div class="col-md-12 col-sm-12 col-xs-12">
                                                        <div class="clear"></div>
                                                        
                                                        <div class="table-responsive" style="margin-top: 0px;">
                                                            <table class="table table-hover table-bordered dataTable no-footer text-left" id="appointmenttable"  style="margin-top: 0px;">
                                                                <thead class="table-thead">
                                                                    <tr>
                                                                    <th>No</th>
                                                                    <th>Priority</th>
                                                                    <th>Appt. Date</th>
                                                                    <th>Appt. Time</th>
                                                                    <th>Type</th>
                                                                    <th>Client ID</th>
                                                                    <th>Regards</th>
                                                                    <th>Appt. With</th>
                                                                    <th>Appointment By</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                
                                                                <?php if (count($appoinment) > 0) { ?>
                                                                    <?php
                                                                    $j = 1;


                                                                    foreach ($appoinment as $row) {

                                                                    ?>
                                                                        <tr>
                                                                            <td style="text-align:center;"><?= $j ?></td>
                                                                            <td class="text-center">{{ $row->priority }}</td>
                                                                            <td style="text-align:center;">{{ date('m/d/Y',strtotime($row->startdate ))}} -

                                                                                <br /> {{ date('m/d/Y',strtotime($row->enddate ))}}
                                                                            </td>
                                                                            <td style="text-align:center;">{{ $row->starttime }} / <br>

                                                                                {{ $row->endtime }}
                                                                            </td>
                                                                            <td class="text-center"><span data-toggle="tooltip" data-placement="top" title="{{ $row->work_type }}">{{ $row->work_type }}</span>

                                                                            </td>
                                                                            <td class="">
                                                                                <?php if ($row->client_id == "new_client") { ?>

                                                                                    <b>New Client :</b>
                                                                                    {{ $row->first_name }} {{ $row->last_name }}
                                                                                <? } else { ?>
                                                                                    <b> Client :</b>


                                                                                <? } ?>
                                                                            </td>
                                                                            <td class="">
                                                                                <?php

                                                                                // Replace 'your_database_table' with your actual database table name
                                                                                $servicename = DB::table('services')
                                                                                    ->where('id', '=', $row->regarding)
                                                                                    ->first();

                                                                                // Check if $servicename is not null before accessing its property
                                                                                if ($servicename) {
                                                                                    echo $servicename->service_name;
                                                                                } else {
                                                                                    echo "Service name not found";
                                                                                }

                                                                                ?>
                                                                            </td>
                                                                            <td class="text-center">
                                                                                <?php
                                                                                $emp_details = DB::table('employees')

                                                                                    ->select('employee_id', 'firstName_1', 'middleName_1', 'lastName_1')

                                                                                    ->where('id', '=', $row->appo_with)

                                                                                    ->first();

                                                                                if ($emp_details) {
                                                                                    echo $emp_details->firstName_1 . ' ' . $emp_details->middleName_1 . ' ' . $emp_details->lastName_1;
                                                                                } else {
                                                                                    echo "Employee detail not found";
                                                                                }





                                                                                ?>

                                                                            </td>
                                                                            <td><?php
                                                                                if ($row->client_type == '') {

                                                                                    echo 'New Client';
                                                                                } else {

                                                                                    echo $row->client_type;
                                                                                }
                                                                                ?></td>

                                                                        </tr>
                                                                    <?
                                                                        $j++;
                                                                    } ?>

                                                                <? } else { ?>
                                                                    <tr>
                                                                        <td colspan="9">
                                                                            <p>No Data </p>
                                                                        </td>
                                                                    </tr>
                                                                <? } ?>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="tab-pane {{$training}}" id="training">
                                                    <div class="clearfix"></div>
                                                    <div class="col-md-12 col-sm-12 col-xs-12"  style="padding: 0px;">
                                                        <div class="clear"></div>
                                                        
                                                        <div class="table-responsive"  style="margin-top: 0px;">
                                                        <table class="table table-hover table-bordered dataTable no-footer text-left" id="trainingtable"  style="margin-top: 0px;">
                                                            <thead class="table-thead">
                                                                <tr>
                                                                    <th style="width: 30px;">No.</th>
                                                                    <th style="width: 400px;">Title</th>
                                                                    <th style="width: 490px;">Description</th>
                                                                    <th style="width: 71px;">Status</th>

                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                
                                                                @foreach($trainings as $key => $note)
                                                                    <tr>
                                                                        <td style="text-align:center">
                                                                            {{++$key}}
                                                                        </td>
                                                                        <td >
                                                                        {{ $note->name }}</td>
                                                                        <td style="text-align:left;">



                                                                        <p><? if (strlen($note->description) > 200) {
                                                                                echo substr(ucfirst($note->description), 0, 200) . '.....';
                                                                            } else {
                                                                                echo ucfirst($note->description);
                                                                            } ?>

                                                                        </p>



                                                                    </td>



                                                                    <td style="text-align:center; width: 12%">



                                                                        @if ($note->accepted_status == 1)

                                                                        <i class="fa fa-check" style="color: #00ff2a;!;"></i> Accepted

                                                                        @else

                                                                        <i class="fa fa-times" style="color: red;"></i> Not

                                                                        Accepted

                                                                        @endif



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

                                    </div>
                                </div>
                                <!-- </form> -->
                            </div>

                            <div class="tab-pane {{$active13}} " id="13" style="margin-top: 10px;">
                                <div class="responsibility-8">
                                    <div id="responsibility">
                                        <div class="col-md-12 col-sm-12 col-xs-12">
                                            <?php
                                            $activeMembersCount = DB::table('commercial_industry')
                                                ->where('agent', $agent->company_name)
                                                ->count();
                                            ?>

                                            <!-- Display Active Member Count -->
                                            <div style="width: auto;margin-bottom: -48px !important;margin-left: 270px;margin-top: 6px;float: right !important;/* position: absolute; */">
                                                <p> Active Member:<b> {{ $activeMembersCount }}</b></p>
                                            </div>

                                            <div class="table-responsive" style="margin-top: 20px;">
                                                <table class="table table-hover table-bordered dataTable no-footer text-left" id="ConversationDataTable2">
                                                    <thead class="table-thead">
                                                        <tr>
                                                            <th>No</th>
                                                            <th>Member ID</th>
                                                            <th>Member Name</th>
                                                            <th>1</th>
                                                            <th>2</th>
                                                            <th>3</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $members = DB::table('commercial_industry')
                                                            ->where('agent',  $agent->id)
                                                            ->get();
                                                        
                                                        ?>

                                                        @foreach($members->unique('member_id') as $mlist)
                                                            <?php
                                                            $customer = DB::table('customers')->where('id', $mlist->member_id)->first();
                                                            ?>
                                                            <tr>
                                                                <td style="text-align:center">{{$loop->index + 1}}</td>
                                                                <td>{{$customer->filename ?? ''}}</td>
                                                                <td>{{$customer->company_name ?? ''}}</td>
                                                                <td style="text-align:right"></td>
                                                                <td style="text-align:center"></td>
                                                                <td style="text-align:center"></td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>


                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
 
                            <div class="tab-pane {{$active15}} responsivetable12" id="15">
                                                            

                                                            
                                                                <!-- Wholesaler View -->
                                                                <div class="add-btns" style="margin-bottom: -35px !important;">
                                                                    <div style="margin-bottom: 10px;">
                                                                        <!-- Year Filter -->
                                                                        <div style="margin-bottom: 10px;">
                                                                            <!-- Year Filter (Dynamic) -->
                                                                            <span style=" display: inline-block;">Filters :</span>
                                                                            <select id="yearFilter" class="form-control" style="width: 200px; display: inline-block;">
                                                                                <option value="">Select Year</option>
                                                                                <?php
                                                                                $currentYear = date("Y");
                                                                                for ($year = 2020; $year <= $currentYear; $year++) {
                                                                                    echo "<option value=\"$year\">$year</option>";
                                                                                }
                                                                                ?>
                                                                            </select>
                        
                                                                            <!-- Type of Policy Filter -->
                                                                            <input type="text" id="policyTypeFilter" class="form-control" placeholder="Type of Policy" style="width: 200px; display: inline-block; margin-left: 10px;">
                        
                                                                            <input type="text" id="insuranceCompanyFilter" class="form-control" placeholder="Insurance Company" style="width: 200px; display: inline-block; margin-left: 10px;">
                                                                        </div>
                                                                    </div>
                                                                </div>
                        
                                                                <div id="addpolicyTable">
                                                                    <div class="table-responsive">
                                                                        <table class="table table-hover table-bordered dataTable no-footer text-left" id="policyDataTable">
                                                                            <thead class="table-thead">
                                                                                <tr>
                                                                                    <th style="text-align: center;width: 4% !important;">No</th>
                                                                                    <th style="text-align: center">Period<br>Expire Date</th>
                                                                                   <th style="text-align: center;width: 110px;">
                                                                                        Policy Number<br>
                                                                                        <div style="width: 100%; height: 1px; background-color: black; margin: 2px 0;"></div>
                                                                                        Type of Policy
                                                                                    </th>
                                                                                    <th style="text-align: center;width: 180px;">
                                                                                        Member ID<br>
                                                                                        <div style="width: 100%; height: 1px; background-color: black; margin: 2px 0;"></div>
                                                                                        Member Name
                                                                                    </th>
                                                                                    <th style="text-align: center;width: 130px;" class="noExport">Insurance Company</th>
                                                                                    <th style="text-align: center;width: 180px;" class="noExport">Wholseller</th>
                                                                                    <th style="text-align: center;width: 100px;">Total Premium</th>
                                                                                    <th style="text-align: center;width: 130px;">State</th>
                                                                                    <th style="text-align: center;width: 130px;">Status</th>
                                                                                    <th style="text-align: center;width: 120px;" class="noExport">Commission Rate</th>                                           
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                               <?php
                                                                                $datains = DB::table('commercial_industry')
                                                                                    ->where('agent', $agent->id)
                                                                                    ->get();
                                                                                $datainsb = DB::table('commercial_bond')
                                                                                    ->where('agent', $agent->id)
                                                                                    ->get();
                                                                                $datainsh = DB::table('commercial_health')
                                                                                    ->where('agent', $agent->id)
                                                                                    ->get();
                                                                                ?>
                                                                                <?php $num = 1; ?>
                                                                                @if ($datains->isEmpty() && $datainsb->isEmpty() && $datainsh->isEmpty())
                                                                                    <tr>
                                                                                        <td colspan="9" style="text-align: center;">No data available</td>
                                                                                    </tr>
                                                                                @else
                                                                                
                                                                                    @foreach ($datains as $ins)
                                                                                       <tr>
                                                                                            <td style="text-align: center;">{{ $num++ }}</td>
                                                                                            <td style="text-align: center;">
                                                                                            {{date('m/d/Y',strtotime($ins->effective_date))}}<br>
                                                                                            {{date('m/d/Y',strtotime($ins->expiry_date))}}
                                                                                            </td>
                                                                                            <td style="text-align: center;"> 
                                                                                                <a href="{{ url('employee/emplcustomeredit/'.$ins->member_id.'/edit') }}?tab=6&active=1&modal={{ $ins->id }}" style="text-decoration: underline;">
                                                                                                {{ $ins->policy_number ?? '' }}

                                                                                                <br>
                                                                                            
                                                                                              <?php
                                                                                                $polidata = DB::table('cust_commricial_ind')->where('id', $ins->comm_id)->value('ind_name');
                                                                                                echo $polidata ?? '';
                                                                                                ?>
                                                                                                </a>
                                                                                            </td>
                                                                                            <td>
                                                                                                 <?php
                                                                                                    $cdata = DB::table('customers')
                                                                                                        ->where('id', $ins->member_id)
                                                                                                        ->select('company_name', 'filename')
                                                                                                        ->first();

                                                                                                    if (!empty($cdata)) {  
                                                                                                        // Filename with underline
                                                                                                        echo '<a href="' . url('employee/employeecustomer') . '" style="text-decoration: underline;">' 
                                                                                                            . htmlspecialchars($cdata->filename) . 
                                                                                                            '</a>';
                                                                                                        
                                                                                                        // Line break and company name below
                                                                                                        echo '<br><a href="' . url('employee/employeecustomer') . '">'
                                                                                                            . htmlspecialchars($cdata->company_name) . 
                                                                                                            '</a>';
                                                                                                    } else {
                                                                                                        echo '';
                                                                                                    }
                                                                                                    ?>
                                                                                            </td>
 
                                                                                            <td><a href="{{ url('/employee/insurancecompany') }}">{{ $ins->ins_company ?? '' }}</a></td>
                                                                                            <td><a href="{{ url('/employee/insurancecompany') }}">{{ $ins->wholseller ?? '' }}</a></td>
                                                                                            <td style="text-align: right;">{{ $ins->total_prime ?? '' }}</td>
                                                                                           
                                                                                            <?php 
                                                                                           $agentData = DB::table('agents')->where('id', $ins->agent)->select('basic_state')->first();
                                                                                           ?>
                                                                                           
                                                                                           <td style="text-align: center;">
                                                                                               @if(!empty($agentData->basic_state))
                                                                                                   <a class="btn-action myModalCommRate" style="cursor: pointer;" data-toggle="popover" title="State" data-placement="top"  
                                                                                                      data-content="{{ $agentData->basic_state }}">
                                                                                                       <i class="fa fa-eye"></i>
                                                                                                   </a>
                                                                                               @endif
                                                                                           </td>
                                                                                        
                                                                                            <td>
                                                                                            <?php
                                                                                                    $commer = DB::table('commercial_industry')->where('comm_id',$ins->comm_id)->where('member_id',$ins->member_id)->orderby('id','desc')->first();   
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

                                                                                                    if(isset($commer->policystatus) && $commer->policystatus == 'Cancel') 
                                                                                                    {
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
                                                                                            ?>{{$status ?? ''}}
                                                                                            </td>
                                                                                           
                                                                                            <?php
                                                                                            $list = DB::table('commercialrate_product')->where('state', $agentData->basic_state)->select('rate')->first(); 
                                                                                            ?>
                                                                                            <td style="text-align: center;">
                                                                                                {{ $list->rate ?? '0.00'}}% 
                                                                                            </td>
                                                                                            
                                                                                        </tr>
                                                                                       
                                                                                    @endforeach
                                                                                     @foreach ($datainsb as $ins)
                                                                                        <tr>
                                                                                            <td style="text-align: center;">{{ $num++ }}</td>
                                                                                            <td style="text-align: center;">
                                                                                            {{date('m/d/Y',strtotime($ins->effective_date))}}<br>
                                                                                            {{date('m/d/Y',strtotime($ins->expiry_date))}}
                                                                                            </td>
                                                                                            <td style="text-align: center;">
                                                                                                <a href="{{ url('employee/emplcustomeredit/'.$ins->member_id.'/edit') }}?tab=12&active=1&modalb={{ $ins->id }}" style="text-decoration: underline;">
                                                                                                {{ $ins->policy_number ?? '' }}
                                                                                                <br>
                                                                                                <?php
                                                                                                $polidata = DB::table('cust_commricial_bond')->where('id', $ins->comm_id)->value('ind_name');
                                                                                                echo $polidata ?? '';
                                                                                                ?>
                                                                                                </a>
                                                                                            </td>
                                                                                            <td>
                                                                                                 <?php
                                                                                                    $cdata = DB::table('customers')
                                                                                                        ->where('id', $ins->member_id)
                                                                                                        ->select('company_name', 'filename')
                                                                                                        ->first();

                                                                                                    if (!empty($cdata)) { 
                                                                                                        // Filename with underline   
                                                                                                        echo '<a href="' . url('employee/employeecustomer') . '" style="text-decoration: underline;">' 
                                                                                                            . htmlspecialchars($cdata->filename) . 
                                                                                                            '</a>';
                                                                                                        
                                                                                                        // Line break and company name below
                                                                                                        echo '<br><a href="' . url('employee/employeecustomer') . '">'
                                                                                                            . htmlspecialchars($cdata->company_name) . 
                                                                                                            '</a>';
                                                                                                    } else {
                                                                                                        echo '';
                                                                                                    }
                                                                                                    ?>
                                                                                            </td> 
                                                                                            <td><a href="{{ url('/employee/insurancecompany') }}">{{ $ins->ins_company ?? '' }}</a></td>
                                                                                            <td><a href="{{ url('/employee/insurancecompany') }}">{{ $ins->wholseller ?? '' }}</a></td>
                                                                                            <td style="text-align: right;">{{ $ins->total_prime ?? '' }}</td>
                                                                                           
                                                                                            <?php 
                                                                                           $agentData = DB::table('agents')->where('id', $ins->agent)->select('basic_state')->first();

                                                                                           ?>
                                                                                           
                                                                                           <td style="text-align: center;">
                                                                                               @if(!empty($agentData->basic_state))
                                                                                                   <a class="btn-action myModalCommRate" style="cursor: pointer;" data-toggle="popover" title="State" data-placement="top"  
                                                                                                      data-content="{{ $agentData->basic_state }}">
                                                                                                       <i class="fa fa-eye"></i>
                                                                                                   </a>
                                                                                               @endif
                                                                                           </td>

                                                                                        
                                                                                           <td>
                                                                                            <?php   
                                                                                                    $commer = DB::table('commercial_bond')->where('comm_id',$ins->comm_id)->where('member_id',$ins->member_id)->orderby('id','desc')->first();
                                                                                                    $today = new \DateTime(date('m/d/Y'));
                                                                                                    $expiryDateTime = null;
                                                                                                    $diffDays = null;
                                                                                                    
                                                                                                    if (isset($ins) && is_object($ins) && !empty($commer->expiry_date)) {
                                                                                                        $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $commer->expiry_date);
                                                                                                    }
                                                                                                    
                                                                                                    // Ensure $expiryDateTime is valid before calculations
                                                                                                    if ($expiryDateTime instanceof \DateTime) {
                                                                                                        $diffDays = $today->diff($expiryDateTime)->days;
                                                                                                        $isPast = $expiryDateTime < $today;
                                                                                                    } else {
                                                                                                        $isPast = false; // Default value to prevent errors
                                                                                                    }

                                                                                                    if(isset($commer->policystatus) && $commer->policystatus == 'Cancel')
                                                                                                    {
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
                                                                                            ?>{{$status ?? ''}}
                                                                                            </td>
                                                                                           
                                                                                            <?php
                                                                                            if(isset($ins->wholseller)){
                                                                                            $inscompany = DB::table('insurancecompany')->where('company_name',$ins->wholseller)->first();

                                                                                            $list = DB::table('insurance_bond')->where('insurance_id',$inscompany->id)->where('obilgee_name',$polidata)->first(); 
                                                                                             }
                                                                                            ?>
                                                                                            <td style="text-align: center;">
                                                                                            {{$list->commission_rate ?? '0.00'}}%
                                                                                            </td>
                                                                                            
                                                                                        </tr>
                                                                                        @endforeach 
                                                                                      
                                                                                        @foreach ($datainsh as $ins)
                                                                                        <tr>
                                                                                            <td style="text-align: center;">{{ $num++ }}</td>
                                                                                            <td style="text-align: center;">
                                                                                            {{date('m/d/Y',strtotime($ins->effective_date))}}<br>
                                                                                            {{date('m/d/Y',strtotime($ins->expiry_date))}}
                                                                                            </td>
                                                                                            <td style="text-align: center;">
                                                                                                <a href="{{ url('employee/emplcustomeredit/'.$ins->member_id.'/edit') }}?tab=10&active=1&modalh={{ $ins->id }}" style="text-decoration: underline;">
                                                                                                {{ $ins->policy_number ?? '' }}

                                                                                                <br>
                                                                                               <?php
                                                                                                $polidata = DB::table('cust_commricial_health')->where('id', $ins->comm_id)->value('ind_name');
                                                                                                echo $polidata ?? '';
                                                                                                ?>
                                                                                                </a>
                                                                                            </td>
                                                                                            <td>
                                                                                                <?php
                                                                                                    $cdata = DB::table('customers')
                                                                                                        ->where('id', $ins->member_id)
                                                                                                        ->select('company_name', 'filename')
                                                                                                        ->first();

                                                                                                    if (!empty($cdata)) {
                                                                                                        // Filename with underline
                                                                                                        echo '<a href="' . url('employee/employeecustomer') . '" style="text-decoration: underline;">' 
                                                                                                            . htmlspecialchars($cdata->filename) . 
                                                                                                            '</a>';
                                                                                                        
                                                                                                        // Line break and company name below
                                                                                                        echo '<br><a href="' . url('employee/employeecustomer') . '">'
                                                                                                            . htmlspecialchars($cdata->company_name) . 
                                                                                                            '</a>';
                                                                                                    } else {
                                                                                                        echo '';
                                                                                                    }
                                                                                                    ?>
                                                                                            </td> 
                                                                                            <td><a href="{{ url('/employee/insurancecompany') }}">{{ $ins->ins_company ?? '' }}</a></td>
                                                                                            <td><a href="{{ url('/employee/insurancecompany') }}">{{ $ins->wholseller ?? '' }}</a></td>
                                                                                            <td style="text-align: right;">{{ $ins->total_prime ?? '' }}</td>
                                                                                            <?php 
                                                                                           $agentData = DB::table('agents')->where('id', $ins->agent)->select('basic_state')->first();
                                                                                           ?>
                                                                                           
                                                                                           
                                                                                           <td style="text-align: center;">
                                                                                               @if(!empty($agentData->basic_state))
                                                                                                   <a class="btn-action myModalCommRate" style="cursor: pointer;" data-toggle="popover" title="State" data-placement="top"  
                                                                                                      data-content="{{ $agentData->basic_state }}">
                                                                                                       <i class="fa fa-eye"></i>
                                                                                                   </a>
                                                                                               @endif
                                                                                           </td>

                                                                                        
                                                                                           <td>
                                                                                            <?php   $commer = DB::table('commercial_health')->where('comm_id',$ins->comm_id)->where('member_id',$ins->member_id)->orderby('id','desc')->first();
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

                                                                                                    if(isset($commer->policystatus) && $commer->policystatus == 'Cancel')
                                                                                                    {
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
                                                                                            ?>{{$status ?? ''}}
                                                                                            </td>
                                                                                           
                                                                                            <?php
                                                                                            $list = DB::table('commercialrate_product')->where('state', $agentData->basic_state)->select('rate')->first(); 
                                                                                            ?>
                                                                                            <td style="text-align: center;">
                                                                                                {{ $list->rate ?? '0.00'}}% 
                                                                                            </td>
                                                                                        </tr>
                                                                                        
                                                                                        @endforeach
                                                                                @endif
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                             </div>                                       

                                                             <script>
                                                                $(document).ready(function() {
                                                                // Filter the table based on Year, Type of Policy, and Agent
                                                                $("#yearFilter, #policyTypeFilter, #insuranceCompanyFilter").on('change keyup', function() {
                                                                    var yearValue = ($('#yearFilter').val() || '').toLowerCase();
                                                                    var policyTypeValue = ($('#policyTypeFilter').val() || '').toLowerCase();
                                                                    var agentValue = ($('#insuranceCompanyFilter').val() || '').toLowerCase();

                                                                    $('#policyDataTable tbody tr').each(function() {
                                                                        var year = ($(this).find('td').eq(1).text() || '').toLowerCase(); // Year column
                                                                        var policyType = ($(this).find('td').eq(2).text() || '').toLowerCase(); // Type of Policy column
                                                                        var agent = ($(this).find('td').eq(4).text() || '').toLowerCase(); // Agent column

                                                                        // Hide rows that don't match all filter criteria
                                                                        $(this).toggle(
                                                                            (year.includes(yearValue) || !yearValue) &&
                                                                            (policyType.includes(policyTypeValue) || !policyTypeValue) &&
                                                                            (agent.includes(agentValue) || !agentValue)
                                                                        );
                                                                    });
                                                                });
                                                            });

                                                        </script>



                            <div class="tab-pane {{$active6}}" id="6">
                                <div class="tabbable-custom nav-justified">
                                    <!-- Start Tab -->
                                   @php
                                        // Default active classes
                                        $conversation_tablice = 'active';
                                        $notes_tablice = '';
                                        $Agreement_tablice = '';

                                        // Set active class based on query parameter
                                        switch ((int) request('active', 1)) {
                                            case 2:
                                                $conversation_tablice = '';
                                                $notes_tablice = 'active';
                                                break;

                                            case 3:
                                                $conversation_tablice = '';
                                                $Agreement_tablice = 'active';
                                                break;
                                        }
                                    @endphp
                                    <ul class="nav nav-tabs nav-tabs1 nav-justified ">
                                        <li class="{{$conversation_tablice}}"> <a href="#conversationlice" data-toggle="tab" class="tab_click" aria-expanded="true"> Business License </a> </li>
                                        <li class="{{$notes_tablice}}"> <a href="#notelice" data-toggle="tab" class="tab_click" aria-expanded="true"> Insurance License </a> </li>
                                        <li class="{{$Agreement_tablice}}"> <a href="#Agreement" data-toggle="tab" class="tab_click"> Agreement </a> </li>
                                        <!--<li> <a href="#per_note" data-toggle="tab" class="tab_click"> Permenant Note </a> </li>-->
                                        <!--<li> <a href="#holiday" data-toggle="tab" class="tab_click" aria-expanded="true"> Benefits</a> </li>-->
                                    </ul>
                                    <!-- End Tab -->
                                    <div class="tab-content">
                                        <!-- Start Company Info Tab -->
                                        <div class="tab-pane {{$conversation_tablice}}" id="conversationlice">

                                            <div class="col-md-12 col-sm-12 col-xs-12 text-right">
                                                <form method="post" class="" id="editAgentForm" action="{{route('empagent.update',$agent->id)}}" enctype="multipart/form-data">
                                                    {{csrf_field()}} {{method_field('PATCH')}}
                                                    <input type="hidden" name="tabtoredirect" value="6">
                                                    <div class="form-tab-title">
                                                        <h4>Business License</h4>
                                                    </div>
                                                    <?php

                                                    if (!empty($agent->physical_city) || !empty($agent->physical_state)) {
                                                    ?>
                                                    <div class="federal_tabs_main">
                                                        <div class="federal_tabs {{ $errors->has('business_license_jurisdiction') ? ' has-error' : '' }}">
                                                            <div class="federal_tab federal_bl_juris">
                                                                <div class="row">
                                                                    <div class="col-md-4">
                                                                        <label class="control-label" style="font-size:15px;">Business License Jurisdiction :</label>
                                                                    </div>
                                                                    <div class="col-md-3">

                                                                        <select type="text" class="form-control" id="type_form3" name="business_license_jurisdictions">
                                                                            <option value="">Select</option>
                                                                            <!-- <option value="City" @if($agent->business_license_jurisdiction=='City') selected @endif>City</option> -->
                                                                            <option value="County" @if($agent->business_license_jurisdiction=='County') selected @endif>County</option>
                                                                        </select>
                                                                        @if ($errors->has('business_license_jurisdiction'))
                                                                        <span class="help-block">
                                                                            <strong>{{ $errors->first('business_license_jurisdiction') }}</strong>
                                                                        </span>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="federal_tab federal_bl_city">
                                                                <div class="row">
                                                                    <div class="col-md-4">
                                                                        <!-- <label id="city-change" class="control-label" style="display:none;">City :</label> -->
                                                                        <label id="county-change" class="control-label">County :</label>
                                                                    </div>
                                                                    <div class="col-md-3">
                                                                    <select name="business_licenses" id="business_license" class="form-control">
                                                                    <option value="">Select</option>
                                                                        @foreach($taxstate as $v)
                                                                        <option value="{{ $v->county }}" @if($v->county == $agent->business_license) selected @endif>
                                                                            
                                                                            {{ $v->county }}
                                                                        </option>
                                                                        @endforeach
                                                                    </select>
                                                                        @if ($errors->has('business_license'))
                                                                        <span class="help-block">
                                                                            <strong>{{ $errors->first('business_license') }}</strong>
                                                                        </span>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="federal_tab federal_bl_city">
                                                                <div class="row">
                                                                    <div class="col-md-4">
                                                                        <label id="city-change1" class="control-label" style="display:none;">City # :</label>
                                                                        <label id="county-change1" class="control-label">Countycode # :</label>
                                                                    </div>
                                                                    <div class="col-md-3">

                                                                        <input name="business_license1" placeholder="" value="{{ $agent->business_license1}}" type="text" id="business_license1" class="form-control" />
                                                                        @if ($errors->has('business_license1'))
                                                                        <span class="help-block">
                                                                            <strong>{{ $errors->first('business_license1') }}</strong>
                                                                        </span>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="federal_tab federal_bl_lic">
                                                                <div class="row">
                                                                    <div class="col-md-4">
                                                                        <label id="county-change1" class="control-label">License # :</label>
                                                                    </div>
                                                                    <div class="col-md-3">
                                                                        <input name="business_license3" placeholder="" value="{{ $agent->business_license3}}" type="text" id="business_license3" class="form-control" />
                                                                        @if ($errors->has('business_license3'))
                                                                        <span class="help-block">
                                                                            <strong>{{ $errors->first('business_license3') }}</strong>
                                                                        </span>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="federal_tab federal_bl_expire">
                                                                <div class="row">
                                                                    <div class="col-md-4">
                                                                        <label class="control-label">Expire Date :</label>
                                                                    </div>
                                                                    <div class="col-md-3">
                                                                        <input type="text" class="form-control opendate" id="due_date7" name="due_date2" value="{{$agent->due_date2}}">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="federal_tab federal_bl_expire">
                                                                <div class="row  up-btn">
                                                                    <div class="col-md-4">
                                                                        <label class="control-label">Upload license :</label>
                                                                    </div>
                                                                    <div class="col-md-3" style="text-align: left;">
                                                                        <!-- <label class="file-upload btn btn-primary upload-btn">Browse for file ...
                                                                            <input type="file" name="uploadlicense" value="upload license">
                                                                        </label> -->
                                                                        <label class="upload-box" style="background-color: #0f5387; padding: 7px !important; color: #fff; border-radius: 4px; cursor:pointer;">
                                                                            Browse for File... 
                                                                            <!-- <input type="file" class="form-control image" id="type_of_agreement" name="type_of_agreement" value="" aria-required="true"> -->
                                                                            <!-- <div class="form-group">
                                                                                    <input type="file" class="form-control image" id="type_of_agreement" name="type_of_agreement" aria-required="true" accept="image/*">
                                                                                </div> -->
                                                                            
                                                                                <!-- <div class="preview">
                                                                                    <img src="{{ asset('/public/uploadlicense/' .$agent->type_of_agreement) }}"  id="preview-image" style="max-width: 150px; margin-top: 10px;">
                                                                                </div> -->
                                                                        </label>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="federal_tabs">
                                                                <div class="federal_tab federal_bl_juris"></div>
                                                                <div class="federal_tab federal_bl_city"></div>
                                                                <div class="federal_tab federal_bl_city"></div>
                                                                @if(isset($agent->bu_licdnsefile))
                                                                <div class="federal_tab federal_bl_lic" style="float: right;">
                                                                    <a style="display:block;" href="{{$agent->bu_licdnsefile}}" target="_blank" class="btn btn-view-license openBtn Pro-btn btn-yellow">View License</a>
                                                                    <!--<a href="javascript:void(0);" class="btn btn-success Pro-btn">Renew Now</a>-->
                                                                </div>
                                                                @endif
                                                                <!-- <div class="federal_tab federal_bl_expire">

                                                                                    <input type="file" name="uploadlicense" value="upload license">
                                                                                    <a style="display:block;" href="javascript:void(0);" class="btn btn-renew Pro-btn">upload license</a>
                                                                                
                                                                                </div>-->
                                                            </div>


                                                            <div class="form-tab">
                                                                <div class="btn-boxs"style="">
                                                                    <button type="submit" class="btn primary1 btn-primary1 btn_new_save">Save</button>
                                                                    <a href="{{url('/employee/empagent')}}" class="btn btn_new_cancel"> Cancel </a>
                                                                    <!-- <button type="button" class="btn btn-primary1 btn_new_update_email" style="width:30%;" id="update_email">Update Email</button> -->
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <?php } else { ?>
                                                        <h2 style="text-align: center;font-size: 20px;">Please Filled out first physical location address
                                                        <a href="{{ url('employee/emplAgentedit/' . $agent->id . '?tab=1') }}" title="" class="new-box">
                                                    <img src="{{ s3_public_url('storage/insuranceCompanylogo/Conv.png') }}" class="go-img" style="width: 30px; height: 30px; margin-left:40px">
                                                    </a> </h2>
                                                            
                                                        <?php } ?>
                                                </form>
                                            </div>
                                        </div>
                                        <div class="tab-pane {{$notes_tablice}}" id="notelice">
                                            <div class="add-btns">
                                                <a class="btn btn-primary" href="#" style="min-width:30px !important;float: right;padding:5px 10px!important;" id="AgentNotelic" data-toggle="modal" data-target="#myModalnoteslic">Add Insurance License</a>
                                            </div>
                                            <div class="clearfix"></div>
                                            <div class="clear"></div>
                                            <div class="table-responsive">
                                                <table class="table table-hover table-bordered dataTable no-footer text-left" id="NotesDataTableline">
                                                    <thead class="table-thead">
                                                        <tr>
                                                            <th style="width: 30px;">No.</th>
                                                            <th style="width: 50px;">State</th>
                                                            <th style="width: 240px;">Profession</th>
                                                            <th style="width: 120px;">Type of License</th>
                                                            <th style="width: 100px;">License #</th>
                                                            <th style="width: 120px;">Issue Date</th>
                                                            <th style="width: 120px;">Expire Date</th>
                                                            <th style="width: 130px;">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $Insurancelicense = DB::table('Insurancelicense')->where('agent_id', $agent->id)->get();
                                                        $i = 1;
                                                        foreach ($Insurancelicense as $key => $value) {

                                                        ?>
                                                            <tr>
                                                                <td style="text-align:center">{{$i}}
                                                                </td>
                                                                <td >{{$value->state}}
                                                                </td>
                                                                <td>
                                                                @php
                                                                    $professions = explode(',', $value->profession);
                                                                    $displayProfessions = [];

                                                                    foreach ($professions as $profession) {
                                                                        if (trim($profession) === 'Life') {
                                                                            $displayProfessions[] = 'Life';
                                                                        } elseif (trim($profession) === 'Health') {
                                                                            $displayProfessions[] = 'Accident and Sickness';
                                                                        } elseif (trim($profession) === 'Property-Casualty') {
                                                                            $displayProfessions[] = 'Property-Casualty';
                                                                        } else {
                                                                            $displayProfessions[] = trim($profession);
                                                                        }
                                                                    }
                                                                @endphp
                                                                {{ implode(', ', $displayProfessions) }}
                                                                </td>
                                                                <td >{{$value->typeoflicense}}
                                                                </td>
                                                                <td style="text-align:center">{{$value->license}}
                                                                </td>
                                                                
                                                                <td style="text-align:center">{{$value->effectivedate}}
                                                                </td>
                                                                <td style="text-align:center">{{$value->duedate}}
                                                                </td>
                                                                <td style="display: flex; justify-content: center; margin-bottom: 10px;">

                                                                <?php $commer = DB::table('Insurancelicense')->where('agent_id',$agent->id)->orderby('id','desc')->first();$today = new \DateTime(date('m/d/Y'));
                                                                    $expiryDateTime = null;
                                                                    $diffDays = null;
                                                                    
                                                                    if (isset($commer) && is_object($commer) && !empty($commer->duedate)) {
                                                                        $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $commer->duedate);
                                                                    }
                                                                    
                                                                    // Ensure $expiryDateTime is valid before calculations
                                                                    if ($expiryDateTime instanceof \DateTime) {
                                                                        $diffDays = $today->diff($expiryDateTime)->days;
                                                                        $isPast = $expiryDateTime < $today;
                                                                    } else {
                                                                        $isPast = false; // Default value to prevent errors
                                                                    }
                                                                    
                                                                    // Show the warning buttons only if expiryDateTime exists
                                                                    if ($expiryDateTime instanceof \DateTime) {
                                                                        if ($isPast || $diffDays <= 2) { ?>
                                                                            <div class="renewal-notice" style="display: flex; align-items: center; gap: 10px;">
                                                                                <div class="gifs">
                                                                                    <img src="{{ s3_public_url('dashboard/images/newimage.gif') }}" alt="" class="img-responsive">
                                                                                </div>
                                                                                <a title="Warning for the Renew" 
                                                                                    style="color: white; background-color: #dd4b39 !important; border: none; display: inline-block; width: 43px;height: 27px;line-height: 26px;font-size: 13px;text-align: center;text-decoration: none;border-radius: 9px;margin-top: 13px;margin-right: 6px;">W</a>
                                                                            </div>
                                                                        <?php }  else if ($diffDays > 2 && $diffDays <= 10) {
                                                                            ?>
                                                                            <div class="renewal-notice" style="display: flex; align-items: center; gap: 10px;">
                                                                        <div class="gifs">

                                                                            <img src="{{ s3_public_url('dashboard/images/newimage.gif') }}" alt="" class="img-responsive">

                                                                        </div>
                                                                                <a title="Notification for the Renew" style="color: white;background-color: #f39c12 !important;border: none; display: inline-block; width: 43px;height: 27px;line-height: 26px;font-size: 13px;text-align: center;text-decoration: none;border-radius: 9px;margin-top: 13px;margin-right: 6px;">N</a>
                                                                                </div>
                                                                            <?php } else if ($diffDays > 10 && $diffDays <= 30) { ?>
                                                                                <div class="renewal-notice" style="display: flex; align-items: center; gap: 10px;">
                                                                        <div class="gifs">
                                                                            <img src="{{ s3_public_url('dashboard/images/newimage.gif') }}" alt="" class="img-responsive">   
                                                                        </div>
                                                                        <a title="Reminder for the Renew" style="color: white;background-color: #00c0ef !important;border: none; display: inline-block; width: 43px;height: 27px;line-height: 26px;font-size: 13px;text-align: center;text-decoration: none;border-radius: 9px;margin-top: 13px;margin-right: 6px;">R</a>
                                                                            </div>
                                                                    <?php }?>
                                                                    <?php } ?>

                                                                    <?php
                                                                    if (!empty($value->licensename)) {

                                                                    ?>
                                                                        <a href="{{url('/storage/Licensepdf/')}}/{{$value->licensename}}" target="_blank"><i class="fa fa-eye" style="font-size:24px;"></i></a>
                                                                    <?php } ?>
                                                                    <a class="btn-action btn-view-edit" style="background:transparent" class="getempuserConv" href="javascript:void(0)" onclick="getConvrsationsheetinli({{$value->id}})" data-id="{{$value->id}}"><i class="fa fa-edit" ></i></a>

                                                                     <?php
                                                                            $profession = $value->profession;
                                                                            $insuranceTypes = [];

                                                                            if ($profession == "Property-Casualty") {
                                                                                $insuranceTypes = ['Commercial Line', 'Personal Line'];
                                                                            } elseif ($profession == "Health") {
                                                                                $insuranceTypes = ['Health', 'Annuity'];
                                                                            } elseif ($profession == "Life") {
                                                                                $insuranceTypes = ['Life', 'Annuity'];
                                                                            }

                                                                            $record = DB::table('agent_licence_pro')->where('agent_id',$agent->id)->whereIn('typeofinsurance', $insuranceTypes)->get();

                                                                            if (count($record) == 0) { 
                                                                            ?>
                                                                    <a class="btn-action btn-delete" style="background:transparent" onclick="if(confirm('Are you sure, You want to delete this record')) {event.preventDefault();document.getElementById('delete-id-{{$value->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancelidestroy',$value->id)}}"><i class="fa fa-trash" style="color: #ef1010"></i></a>
                                                                    <form action="{{ route('insurancelidestroy1',$value->id) }}" method="post" style="display:none" id="delete-id-{{$value->id}}">
                                                                        {{csrf_field()}} {{method_field('POST')}}
                                                                    </form>
                                                                     <?php }else{ ?>

                                                                       <a class="btn-action btn-delete" style="background:transparent" href="#" data-toggle="modal" data-target="#UserrightsModaldelete" ><i class="fa fa-trash" style="color: #ef1010"></i></a>
                                                                     <?php

                                                                     } ?>
                                                                </td>
                                                            </tr>
                                                        <?php
                                                            $i++;
                                                        }
                                                        ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="tab-pane {{$Agreement_tablice}}" id="Agreement">

                                            <div class="clearfix"></div>
                                            <div class="col-md-12 col-sm-12 col-xs-12" style="padding: 0;">
                                                <div class="clear"></div>
                                                <div class="add-btns" style="top: 3px;right: 28px;">
                                                    <a class="btn btn-primary add-button" href="#" style="min-width:30px !important;float: right;padding:5px 10px!important;" id="AgentNotelic" data-toggle="modal" data-target="#myModalnoteslicagree">Add Agreement</a>
                                                </div>
                                                <div class="table-responsive">
                                                    <table class="table table-hover table-bordered dataTable no-footer text-left" id="NotesDataTableline1">
                                                        <thead class="table-thead">
                                                            <tr>
                                                                <th width="4%">No.</th>
                                                                <th>Name</th>
                                                                <th>Document</th>
                                                                <th style="min-width:80px;" class="noExport">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $Insuranceagreement = DB::table('Agent_agreement')->where('agent_id', $agent->id)->get();
                                                            $i = 1;
                                                            foreach ($Insuranceagreement as $key => $value) {

                                                            ?>
                                                                <tr>
                                                                    <td style="text-align:center">{{$i}}
                                                                    </td>
                                                                    <td style="text-align:center"><?php $form = DB::table('forms')->where('id',$value->agreement_name)->first(); ?>{{$form->formno ?? '' }}
                                                                    </td>
                                                                    <td style="text-align:center">@if($value->agreement_documents)<span style="float:unset;text-align:center !important;display:flex;justify-content:center;"> <a href="{{url('/storage/agreement_documents/')}}/{{$value->agreement_documents}}" target="_blank"><i class="fa fa-eye" style="font-size:16px;"></i></a></span>@endif</td>
                                                                    
                                                                    <td style="text-align: center;">
                                                                        <div style="display: flex; justify-content: center; align-items: center; gap: 10px;">
                                                                            <a class="btn-action btn-view-edit getempuserConv"
                                                                            style="background: transparent;"
                                                                            href="javascript:void(0)"
                                                                            onclick="getAgent_agreementtinli({{ $value->id }})"
                                                                            data-id="{{ $value->id }}">
                                                                                <i class="fa fa-edit" style="color: #0f4cc5; margin: 0;"></i>
                                                                            </a>

                                                                            <a class="btn-action"
                                                                            href="{{ route('Agreementdestroy', $value->id) }}"
                                                                            onclick="event.preventDefault(); if(confirm('Are you sure, You want to delete this record?')) { document.getElementById('delete-id-{{ $value->id }}').submit(); }">
                                                                                <i class="fa fa-trash" style="color: red; margin: 0;"></i>
                                                                            </a>

                                                                            <form id="delete-id-{{ $value->id }}"
                                                                                action="{{ route('empAgreementdestroy', $value->id) }}"
                                                                                method="POST"
                                                                                style="display: none;">
                                                                                @csrf
                                                                                @method('POST')
                                                                            </form>
                                                                        </div>
                                                                    </td>


                                                                </tr>
                                                            <?php
                                                                $i++;
                                                            }
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                </div>
                                
                            </div>
                            <input type="hidden" class="form-control" id="text1" name="text1" value="">
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="myModalnoteslicagree" class="modal fade" role="dialog">
    <div class="modal-dialog" style="max-width: 690px;">
        <form method="post" id="addAgreement" action="{{route('empaddAgreement')}}" class="form-horizontal" enctype="multipart/form-data">
            {{csrf_field()}}
            <input type="hidden" id="moduletoredirect_note" name="agent_id" value="{{$agent->id}}">

            <!-- Modal content-->
            <div class="modal-content" style=" padding: 0 !important;">
                <div class="modal-header icon-header">
                    <span class="pull-left col-md-4 NoteTitleLeft modal-heading" style=" "></span>
                    <h4 class="modal-title col-md-4 modal-heading" style=" ">Add Agreement</h4>
                    <span class="pull-right col-md-4 NoteTitleRight modal-heading" style=" text-align:right;"></span>
                    <button type="button" class="close close-btn" data-dismiss="modal" id="CloseNoteModal" style="position: absolute;float: right;right: 0;">×</button>
                </div>
                <div class="modal-body" style="width:100%;padding-bottom: 0;">
                    <div style="max-width:700px; margin:0px auto;">
                        <div class="form-tab">
                            <div class="col-md-12" style="width: 106%;">
                                <label class="col-md-3 col-xs-12 control-label">Type of Agreement :</label>
                                <div class="col-md-8">
                                    <select type="text" id="typeagreement" class="form-control-insu" name="typeagreement" placeholder="Agreement name" required>
                                        <option value="">Select</option>
                                        <option value="Form">Form</option>
                                        <option value="Agreementt">Agreement</option>
                                    </select>
                                </div>
                                <div class="col-lg-1 purchase_estimate_date-asterisktypeagreement error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                            </div>
                        </div>
                        <div class="form-tab">
                            <div class="col-md-12"  style="width: 106%;">
                                <label class="col-md-3 col-xs-12 control-label">Agreement Name :</label>
                                <div class="col-md-8">
                                    <select type="text" id="agreement_name" class="form-control-insu" name="agreement_name" placeholder="Agreement name" required>
                                    </select>
                                </div>
                                <div class="col-lg-1 purchase_estimate_date-asteriskagreement_name error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                              
                            </div>
                        </div>
                        <div class="form-tab">
                          
                            <div class="col-md-12  upload-btn" style="width: 106%;">
                                <label class="col-md-3 col-xs-12 control-label">Upload :</label>
                                <div class="col-md-8" style="margin-top:5px;">
                                    <label class="upload-box" style="background-color: #0f5387; padding: 7px !important; color: #fff; border-radius: 4px; cursor: pointer;">
                                        Browse for File...
                                        <input type="file" class="form-control image form-control-insu" id="image" accept="image/*" name="agreement_documents" value="">
                                    </label>
                                    <!-- Image Preview Area -->
                                    <div id="preview-container" style="margin-top: 10px;">
                                        <img id="imagePreview" src="#" alt="Image Preview" style="height: 140px; width: 150px; display: none; border: 1px solid #ddd; border-radius: 4px;"/>
                                    </div>
                                </div>

                               
                            </div> 
                        </div>
                       
                    </div>
                </div>
                 <div class="modalDescription" style="display: none;"></div>
                <div class="modal-footer">
                    <div class="col-xs-12">
                        <div class="btn-box">
                            <ul>
                                <li><a class="previewbtn" style="background:#5e9927;display:inline-block;color:#fff;border-radius:7px !important;text-align:center;font-weight:bold;padding:0px !important; width:78px !important; height:26px !important">Preview</a></li>
                                <li><button class="send_btn" style="padding:0px !important; width:78px !important; height:26px !important">Send</button></li>
                                <li><input class="btn_new_save" id="recInsert2" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important"></li>
                                <li><a class="btn_new_cancel" data-dismiss="modal" style="padding:0px !important; width:78px !important; height:26px !important">Cancel</a></li>
                            </ul>
                        </div>
                    </div>
                    <!-- <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>-->
                </div>
            </div>

        </form>
    </div>
</div>

<div id="myModalagentadd" class="modal fade" role="dialog">
    <div class="modal-dialog" style="width:100%;">
        <form method="post" id="saveConversation1" onsubmit="checkValidation();" action="{{ route('eaddagentliceadd') }}" class="form-horizontal" enctype="multipart/form-data">
            {{ csrf_field() }}

            <!-- Modal content-->
            <div class="modal-content" style="max-width:2150px !important;width:95% !important;padding: 0 !important;">
                <div class="modal-header icon-header">
                    <span class="pull-left col-md-4 modal-heading" style=" ">{{$agent->agent_id}}</span>
                    <h4 class="modal-title col-md-4 modal-heading" style=" ">Add Agent</h4>
                    @if($agent->usertype=='Agency')
                    <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{$agent->company_name}}</span>
                    @else
                    <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{$agent->fname}} @if($agent->mname) {{$agent->mname}} @endif {{$agent->lname}}</span>
                    @endif
                    <button type="button" class="close" data-dismiss="modal" style="position: absolute;float: right;right: 5px;">×</button>
                </div>
                <input type="hidden" name="agencyisredirect" value="{{$agent->id}}">
                <input type="hidden" name="agencycompayname" value="{{$agent->company_name}}">
                <div class="modal-body" style="width:102% !important;">
                    <div style="max-width:1390px; margin:0px auto;">
                    <div class="row">
                            <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-12">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" style="width:22.333333% !important;"><strong>Type :</strong></label>
                                    <div class="col-md-4">
                                        <select type="text" name="types" id="types" class="form-control" >
                                        <option value="">Select</option>
                                        <option value="Agent">Agent</option>
                                        <option value="Employee">Employee</option>
                                        <option value="User">User</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-12">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" style="width:22.333333% !important;"><strong>Agent Name:</strong></label>
                                    <div class="col-md-3">
                                        <input type="text" name="fname" id="" class="form-control" value="" placeholder="First Name">
                                    </div>
                                    <div class="col-md-2">
                                        <input type="text" name="mname" id="mname" class="form-control" placeholder="Middle Name" value="">
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" name="lname" id="lname" class="form-control" value="" placeholder="Last Name">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-12">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" style="width:22.333333% !important;"><strong>Address 1 :</strong></label>
                                    <div class="col-md-8">
                                        <input type="text" name="address1" id="" class="form-control" value="" placeholder="Address 1">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-12">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" style="width:22.333333% !important;"><strong>Address 2 :</strong></label>
                                    <div class="col-md-8">
                                        <input type="text" name="basic_address2" id="" class="form-control" value="" placeholder="Address 2">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-12">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" style="width:22.333333% !important;"><strong>Country :</strong></label>
                                    <div class="col-md-4">
                                        <select type="text" name="basic_country" id="" class="form-control" >
                                        <option value="">Select</option>
                                        <option value="USA">USA</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-12">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" style="width:22.333333% !important;"><strong>City / State / Zip :</strong></label>
                                    <div class="col-md-3">
                                        <input type="text" name="basic_city" id="" class="form-control" placeholder="City">
                                    </div>
                                    <div class="col-md-2">
                                        <select type="text" name="state" id="" class="form-control" >
                                        <option value="">Select</option>
                                            <option value="AK">AK</option>
                                            <option value="AL">AL</option>
                                            <option value="AZ">AZ</option>
                                            <option value="AR">AR</option>
                                            <option value="CA">CA</option>
                                            <option value="CO">CO</option>
                                            <option value="CT">CT</option>
                                            <option value="DE">DE</option>
                                            <option value="DC">DC</option>
                                            <option value="FL">FL</option>
                                            <option value="GA">GA</option>
                                            <option value="HI">HI</option>
                                            <option value="IL">IL</option>
                                            <option value="IN">IN</option>
                                            <option value="IA">IA</option>
                                            <option value="KS">KS</option>
                                            <option value="KY">KY</option>
                                            <option value="LA">LA</option>
                                            <option value="ME">ME</option>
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
                                            <option value="OH">OH</option>
                                            <option value="OK">OK</option>
                                            <option value="OR">OR</option>
                                            <option value="PA">PA</option>
                                            <option value="RI">RI</option>
                                            <option value="SC">SC</option>
                                            <option value="SD">SD</option>
                                            <option value="TN">TN</option>
                                            <option value="TX">TX</option>
                                            <option value="UT">UT</option>
                                            <option value="VT">VT</option>
                                            <option value="VA">VA</option>
                                            <option value="WA">WA</option>
                                            <option value="WV">WV</option>
                                            <option value="WI">WI</option>
                                            <option value="WY">WY</option>
                                            <option value="mm">mm</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" name="zip" id="zips" class="form-control" placeholder="Zip">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-12">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" style="width:22.333333% !important;"><strong>Telephone 1 :</strong></label>
                                    <div class="col-md-3">
                                        <input type="text" name="telephone1" id="telephone11" class="form-control" maxlength="14" value="" placeholder="Telephone No">
                                    </div>
                                    <div class="col-md-2">
                                        <select type="text" name="telephone_type1" id="telone" class="form-control" value="">
                                            <option value="">Select</option>
                                            <option value="Mobile">Mobile</option>
                                            <option value="Home">Home</option>
                                            <option value="Work">Work</option>
                                            <option value="Office">Office</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" name="ext1" id="exttel1" class="form-control ext" value="" placeholder="Extension">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-12">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" style="width:22.333333% !important;"><strong>Telephone 2 :</strong></label>
                                    <div class="col-md-3">
                                        <input type="text" name="telephone2" id="edittelephone2" maxlength="14" class="form-control" value="" placeholder="Telephone No">
                                    </div>
                                    <div class="col-md-2">
                                        <select type="text" name="telephone_type2" id="teltwo" class="form-control" value="">
                                            <option value="">Select</option>
                                            <option value="Mobile">Mobile</option>
                                            <option value="Home">Home</option>
                                            <option value="Work">Work</option>
                                            <option value="Office">Office</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" name="ext2" id="exttel2" class="form-control ext" value="" placeholder="Extension">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-12">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" style="width:22.333333% !important;"><strong>Fax :</strong></label>
                                    <div class="col-md-5">
                                        <input type="text" name="fax" id="faxs" class="form-control" value="" placeholder="Fax">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-12">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" style="width:22.333333% !important;"><strong>Email :</strong></label>
                                    <div class="col-md-5">
                                        <input type="text" name="email" id="" class="form-control" value="" placeholder="Email">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row licdiv">
                            <div class="form-group {{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-12 col-xs-12">
                                <div class="row">
                                    <label class="control-label col-md-3 col-xs-3 text-right"
                                        style="width:22.333333% !important;"><strong>Type of License:</strong></label>
                                        <div class="col-md-9 col-xs-9" style="padding: 0;">
                                            <div class="col-md-1" style="width: 226px;     margin-bottom: 5px;">
                                                    <select type="text" class="form-control-insu" id="" name="agent[1][position]">
                                                        <option value="">Select</option>
                                                        <option value="Health">Health</option>
                                                        <option value="Life">Life</option>
                                                    
                                                        <!-- <option value="Life &amp; Health">Life &amp; Health</option> -->
                                                        <option value="Property &amp; Casualty">Property &amp; Casualty</option>
                                                        <option value="All Three">All Three</option>
                                                    </select>
                                                
                                            </div>
                                            <div class="col-md-1" style="width: 127px;    margin-bottom: 5px;">
                                                    <select class="form-control" name="agent[1][agentstate]" id="conrelatednames">
                                                        <option value="">Select</option>
                                                        @foreach (DB::table('statemaster')->get() as $related)
                                                            <option value="{{ $related->code }}">
                                                                {{ $related->code }}</option>
                                                        @endforeach
                                                    </select>
                                            </div>
                                            <div class="col-md-1 " style="width: 124px;    margin-bottom: 5px;">
                                                    <input type="text" class="form-control" name="agent[1][licensenumber]" placeholder="License #">
                                            </div>
                                            <div class="col-md-1" style="width: 164px;    margin-bottom: 5px;">
                                                    <input type="text" class="form-control showexplinceid opendate" name="agent[1][efflicensedate]" id="effective_dates" placeholder="EFF license date" >
                                            </div>
                                            <div class="col-md-1" style="width: 167px;    margin-bottom: 5px;">
                                                    <input type="text" class="form-control showexplinceid opendate" name="agent[1][explicensedate]" id="expire_date" placeholder="Exp license date" >
                                            </div>
                                            <div class="col-md-2" style="width: 143px;    margin-bottom: 5px;">
                                                    <input type="file" class="form-control" name="agent[1][agentfile]" id="agentfile" >
                                                    <a id="agentfileLink" href="#" target="_blank" style="display:none;">View Existing File</a>
                                            </div>


                                            <div class="col-md-1" style="padding: 0;">
                                                    <button class="btn btn-success addbtn" type="button" onclick="education_fields();"style="color: white;width: 34px;"> <i class="fa fa-plus"></i> </button>
                                            </div>  

                                        </div>  
                                        <div id="education_fields"> </div>   
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-tab-button" style="margin-left:35%">
                            <div class="row">
                                <div class="col-md-1">
                                    <input class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important" id="recInserts" type="submit" name="submit" value="Save">
                                </div>
                                <div class="col-md-2">
                                    <a class="btn_new_cancel" style="padding:0px !important;width:78px !important;height:26px !important;margin-left: 30px;" data-dismiss="modal">Cancel</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </form>
    </div>
</div>
<script>
$("#telephone11").mask("(999) 999-9999");
$("#edittelephone2").mask("(999) 999-9999");
$("#faxs").mask("(999) 999-9999");

</script>
<div id="MymodalEandOins" class="modal fade" role="dialog">
    <div class="modal-dialog" style="width:30% !important;">
       <form method="post" id="saveConversation1" onsubmit="checkValidation();" action="{{ route('empaddeandoins') }}" class="form-horizontal" enctype="multipart/form-data">
            {{ csrf_field() }}

            <!-- Modal content-->
            <div class="modal-content" style="max-width:1396px !important;width:156% !important; padding: 0 !important;">
                <div class="modal-header icon-header">
                    <span class="pull-left col-md-4 modal-heading" style=" ">{{$agent->agent_id}}</span>
                  <h4 class="modal-title col-md-4 modal-heading" style=" ">Add E & O Ins</h4>
                    @if($agent->usertype=='Agency')
                    <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{$agent->company_name}}</span>
                    @else
                    <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{$agent->fname}} @if($agent->mname) {{$agent->mname}} @endif {{$agent->lname}}</span>
                    @endif
                    <button type="button" class="close" data-dismiss="modal" style="position: absolute;float: right;right: 4px;">×</button>
                </div>
                <input type="hidden" name="agent_id" value="{{$agent->id}}">
                <input type="hidden" name="agencycompayname" value="{{$agent->company_name}}">
                  <?php
                    $company = DB::table('insurancecompany')
                        ->where('insurancecompany.type', 'Insurance Company')
                        ->leftJoin('insurance_product as ip', 'insurancecompany.id', '=', 'ip.insurance_id')
                        ->leftJoin('industries_master', 'industries_master.id', '=', 'ip.industry_id')
                        ->where('ip.product_id', '152')
                        ->where('industries_master.name', 'Insurance Agent')
                        ->select('insurancecompany.*')
                        ->get();
                        
                      $existingCompanies = DB::table('e_and_o_ins')
                        ->where('agent_id', $agent->id)
                        ->pluck('company_name') 
                        ->toArray();

                        $filteredCompanies = $company->filter(function($com) use ($existingCompanies) {
                        return !in_array($com->company_name, $existingCompanies);
                    });
                    ?>
                <div class="modal-body" style="width:102% !important;">
                    <div style="max-width:1390px; margin:0px auto;">
                         <div class="row">
                            <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-12">
                                <div class="row">
                                    <label class="control-label col-md-4 text-right" style=""><strong>Company Name:</strong></label>
                                    <div class="col-md-8">
                                        <select name="company_name" class="form-control" placeholder="Company Name" required>
                                            <option value="">Select</option>
                                            @foreach($filteredCompanies as $com)
                                                <option value="{{ $com->company_name }}">{{ $com->company_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-12">
                                <div class="row">
                                    <label class="control-label col-md-4 text-right" style=""><strong>Coverage Amount :</strong></label>
                                    <div class="col-md-8">
                                        <input type="text" name="coverage_amount" id=""  data-type="currencyss" class="form-control" value="" placeholder="Coverage Amount">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-12">
                                <div class="row">
                                    <label class="control-label col-md-4 text-right" style=""><strong>Policy Start Date :</strong></label>
                                    <div class="col-md-8">
                                        <input type="text" name="policy_start_date" id="policy_start_date" class="form-control opendate" value="" placeholder="">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-12">
                                <div class="row">
                                    <label class="control-label col-md-4 text-right" style=""><strong>Policy End Date :</strong></label>
                                    <div class="col-md-8">
                                        <input type="text" name="policy_end_date" id="policy_end_date" class="form-control opendate" value="" placeholder="">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-tab-button" style="margin-left:35%">
                            <div class="row">
                                <div class="col-md-1">
                                    <input class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important" id="recInserts" type="submit" name="submit" value="Save">
                                </div>
                                <div class="col-md-2">
                                    <a class="btn_new_cancel" style="padding:0px !important;width:78px !important;height:26px !important;margin-left: 45px;" data-dismiss="modal">Cancel</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

    </form>
    <script>
  $(function() {
    $(".opendate").datepicker({
      dateFormat: "mm/dd/yy" // Set the date format to mm/dd/yyyy
    });
  });
</script>
<script>
   document.getElementById('policy_start_date').addEventListener('input', function (e) {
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
       
         document.getElementById('policy_end_date').addEventListener('input', function (e) {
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
    </div>
</div>
<div id="myModalEandoinsedit" class="modal fade" role="dialog">
    <div class="modal-dialog" style="width:30% !important;">
        <form method="post" id="saveConversation1" action="{{ route('empupdateeandoins') }}" class="form-horizontal" enctype="multipart/form-data">
            {{ csrf_field() }}

            <div class="modal-content" style="max-width:1396px !important;width:156% !important; padding: 0 !important;">
                <div class="modal-header icon-header">
                    <span class="pull-left col-md-4 modal-heading" style=" ">{{$agent->agent_id}}</span>
                  <h4 class="modal-title col-md-4 modal-heading" style=" ">edit E & O Ins</h4>
                    @if($agent->usertype=='Agency')
                    <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{$agent->company_name}}</span>
                    @else
                    <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{$agent->fname}} @if($agent->mname) {{$agent->mname}} @endif {{$agent->lname}}</span>
                    @endif
                    <button type="button" class="close" data-dismiss="modal" style="position: absolute;float: right;right: 4px;">×</button>
                </div>
                  <input type="hidden" name="agent_id" value="{{$agent->id}}">
                <input type="hidden" name="id" id="editids" >
                <?php
                    $company = DB::table('insurancecompany')
                        ->where('insurancecompany.type', 'Insurance Company')
                        ->leftJoin('insurance_product as ip', 'insurancecompany.id', '=', 'ip.insurance_id')
                        ->leftJoin('industries_master', 'industries_master.id', '=', 'ip.industry_id')
                        ->where('ip.product_id', '152')
                        ->where('industries_master.name', 'Insurance Agent')
                        ->select('insurancecompany.*')
                        ->get();
                        
                    ?>
                <div class="modal-body" style="width:102% !important;">
                    <div style="max-width:1390px; margin:0px auto;">
                         <div class="row">
                            <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-12">
                                <div class="row">
                                    <label class="control-label col-md-4 text-right" style=""><strong>Company Name:</strong></label>
                                    <div class="col-md-8">
                                       <select type="text" name="company_name" id="edit_company_name" class="form-control" value="" placeholder="Company Name" disabled>
                                        <option value="">Select</option>
                                        @foreach($company as $com)
                                        <option value="{{$com->company_name}}">{{$com->company_name}}</option>
                                        @endforeach
                                        </select>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-12">
                                <div class="row">
                                    <label class="control-label col-md-4 text-right" style=""><strong>Coverage Amount :</strong></label>
                                    <div class="col-md-8">
                                        <input type="text" name="coverage_amount" id="edit_coverage_amount"  data-type="currencyss" class="form-control" placeholder="Coverage Amount">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-12">
                                <div class="row">
                                    <label class="control-label col-md-4 text-right" style=""><strong>Policy Start Date :</strong></label>
                                    <div class="col-md-8">
                                        <input type="text" name="policy_start_date" id="edit_policy_start_date" class="form-control opendate" value="" placeholder="">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-12">
                                <div class="row">
                                    <label class="control-label col-md-4 text-right" style=""><strong>Policy End Date :</strong></label>
                                    <div class="col-md-8">
                                        <input type="text" name="policy_end_date" id="edit_policy_end_date" class="form-control opendate" value="" placeholder="">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-tab-button" style="margin-left:35%">
                            <div class="row">
                                <div class="col-md-1">
                                    <input class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important" id="recInserts" type="submit" name="submit" value="Save">
                                </div>
                                <div class="col-md-2">
                                    <a class="btn_new_cancel" style="padding:0px !important;width:78px !important;height:26px !important;margin-left: 45px;" data-dismiss="modal">Cancel</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </form>
        <script> 
         document.getElementById('edit_policy_start_date').addEventListener('input', function (e) {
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
        
         document.getElementById('edit_policy_end_date').addEventListener('input', function (e) {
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
    </div>
</div>
<div id="myModalagentedit" class="modal fade" role="dialog">
    <div class="modal-dialog" style="width:100%;">
        <form method="post" id="saveConversation1" action="{{ route('eeditagentliceedit') }}" class="form-horizontal" enctype="multipart/form-data">
            {{ csrf_field() }}

            <!-- Modal content-->
            <div class="modal-content" style="max-width:2150px !important;width:95% !important; padding: 0 !important;">
                <div class="modal-header icon-header">
                    <span class="pull-left col-md-4 modal-heading" style=" ">{{$agent->agent_id}}</span>
                    <h4 class="modal-title col-md-4 modal-heading" style=" ">Edit Agent</h4>
                    @if($agent->usertype=='Agency')
                    <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{$agent->company_name}}</span>
                    @else
                    <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{$agent->fname}} @if($agent->mname) {{$agent->mname}} @endif {{$agent->lname}}</span>
                    @endif
                    <button type="button" class="close" data-dismiss="modal" style="position: absolute;float: right;right: 5px;">×</button>
                </div>
                <input type="hidden" name="agencyisredirect" value="{{$agent->id}}">
                <input type="hidden" name="agencycompayname" value="{{$agent->company_name}}">
                <div class="modal-body" style="width:102% !important;">
                    <div style="max-width:1458px; margin:0px auto;">
                        <div class="row">
                            <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-12">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" style="width:22.333333% !important;"><strong>Type :</strong></label>
                                    <div class="col-md-4">
                                        <select type="text" name="types" id="edittypes" class="form-control" >
                                        <option value="">Select</option>
                                        <option value="Agent">Agent</option>
                                        <option value="Employee">Employee</option>
                                        <option value="User">User</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-12">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" style="width:22.333333% !important;"><strong>Agent Name:</strong></label>
                                    <div class="col-md-3">
                                        <input type="text" name="fname" id="editfname" class="form-control" value="" placeholder="fname">
                                        <input type="hidden" name="editid" id="editid" class="form-control">
                                    </div>
                                    <div class="col-md-2">
                                        <input type="text" name="mname" id="editmname" class="form-control" placeholder="mname" value="">
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" name="lname" id="editlname" class="form-control" value="" placeholder="lname">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-12">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" style="width:22.333333% !important;"><strong>Address 1 :</strong></label>
                                    <div class="col-md-8">
                                        <input type="text" name="address1" id="editaddress1" class="form-control" value="" placeholder="Address 1">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-12">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" style="width:22.333333% !important;"><strong>Address 2 :</strong></label>
                                    <div class="col-md-8">
                                        <input type="text" name="basic_address2" id="editbasic_address2" class="form-control" value="" placeholder="Address 2">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-12">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" style="width:22.333333% !important;"><strong>Country :</strong></label>
                                    <div class="col-md-4">
                                        <select type="text" name="basic_country" id="editbasic_country" class="form-control" >
                                        <option value="">Select</option>
                                        <option value="USA">USA</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-12">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" style="width:22.333333% !important;"><strong>City / State / Zip :</strong></label>
                                    <div class="col-md-3">
                                        <input type="text" name="basic_city" id="editbasic_city" class="form-control" placeholder="City">
                                    </div>
                                    <div class="col-md-2">
                                        <select type="text" name="state" id="editstates" class="form-control" >
                                        <option value="">Select</option>
                                            <option value="AK">AK</option>
                                            <option value="AL">AL</option>
                                            <option value="AZ">AZ</option>
                                            <option value="AR">AR</option>
                                            <option value="CA">CA</option>
                                            <option value="CO">CO</option>
                                            <option value="CT">CT</option>
                                            <option value="DE">DE</option>
                                            <option value="DC">DC</option>
                                            <option value="FL">FL</option>
                                            <option value="GA">GA</option>
                                            <option value="HI">HI</option>
                                            <option value="IL">IL</option>
                                            <option value="IN">IN</option>
                                            <option value="IA">IA</option>
                                            <option value="KS">KS</option>
                                            <option value="KY">KY</option>
                                            <option value="LA">LA</option>
                                            <option value="ME">ME</option>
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
                                            <option value="OH">OH</option>
                                            <option value="OK">OK</option>
                                            <option value="OR">OR</option>
                                            <option value="PA">PA</option>
                                            <option value="RI">RI</option>
                                            <option value="SC">SC</option>
                                            <option value="SD">SD</option>
                                            <option value="TN">TN</option>
                                            <option value="TX">TX</option>
                                            <option value="UT">UT</option>
                                            <option value="VT">VT</option>
                                            <option value="VA">VA</option>
                                            <option value="WA">WA</option>
                                            <option value="WV">WV</option>
                                            <option value="WI">WI</option>
                                            <option value="WY">WY</option>
                                            <option value="mm">mm</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" name="zip" id="editzip" class="form-control" placeholder="Zip">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-12">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" style="width:22.333333% !important;"><strong>Telephone 1 :</strong></label>
                                    <div class="col-md-3">
                                        <input type="text" name="telephone1" id="edittelephone" maxlength="14" class="form-control" value="" placeholder="Telephone No">
                                    </div>
                                    <div class="col-md-2">
                                        <select type="text" name="telephone_type1" id="edittelephone_type1" class="form-control" value="">
                                            <option value="">Select</option>
                                            <option value="Mobile">Mobile</option>
                                            <option value="Home">Home</option>
                                            <option value="Work">Work</option>
                                            <option value="Office">Office</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" name="ext1" id="editext1" class="form-control" value="" placeholder="Extension">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-12">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" style="width:22.333333% !important;"><strong>Telephone 2 :</strong></label>
                                    <div class="col-md-3">
                                        <input type="text" name="telephone2" id="telephone22" maxlength="14"class="form-control" value="" placeholder="Telephone No">
                                    </div>
                                    <div class="col-md-2">
                                        <select type="text" name="telephone_type2" id="edittelephone_type2" class="form-control" value="">
                                            <option value="">Select</option>
                                            <option value="Mobile">Mobile</option>
                                            <option value="Home">Home</option>
                                            <option value="Work">Work</option>
                                            <option value="Office">Office</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" name="ext2" id="editext2" class="form-control" value="" placeholder="Extension">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-12">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" style="width:22.333333% !important;"><strong>Fax :</strong></label>
                                    <div class="col-md-5">
                                        <input type="text" name="fax" id="editfax" class="form-control" value="" placeholder="fax">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-12">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" style="width:22.333333% !important;"><strong>Email :</strong></label>
                                    <div class="col-md-5">
                                        <input type="text" name="email" id="editemail" class="form-control" value="" placeholder="Email">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="editeducation_fields"> </div>
                        
                        
                        
                        <div class="form-tab-button" style="margin-left:35%">
                            <div class="row">
                                <div class="col-md-1">
                                    <input class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important" id="recInserts" type="submit" name="submit" value="Save">
                                </div>
                                <div class="col-md-2">
                                    <a class="btn_new_cancel" style="padding:0px !important;width:78px !important;height:26px !important;margin-left: 30px;" data-dismiss="modal">Cancel</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </form>
    </div>
</div>
<script>
$("#edittelephone").mask("(999) 999-9999");
$("#telephone22").mask("(999) 999-9999");
$("#editfax").mask("(999) 999-9999");
</script>
<!-- Modal Convesation Start-->
<div id="myModalcustomershseetAdd" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <form method="post" id="saveConversation1" onsubmit="checkValidation();" action="{{ route('employee.addcoversationsheet_ico') }}" class="form-horizontal" enctype="multipart/form-data">
            {{ csrf_field() }}

            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header icon-header">
                    <span class="pull-left col-md-4" style="font-weight:700;">{{$agent->agent_id}}</span>
                    <h4 class="modal-title col-md-4" style="font-weight:700;">Add Conversation Sheet</h4>
                    <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$agent->fname}} {{$agent->mname}} {{$agent->lname}}</span>
                    <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                </div>
                <div class="modal-body" style="width:100%;">
                    <div class="row mt-3">
                        <div class="form-group">
                            <div class="row">
                                <label class="control-label col-md-4 text-right"><strong>Date:</strong></label>
                                <div class="col-md-6">
                                    <!--<input type="text" class="form-control effective_date2"/>-->
                                    <input type="text" name="date" id="date" class="form-control" value="{{ date('m/d/Y') }}" placeholder="Date" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="row">
                                <label class="control-label col-md-4 text-right"><strong>Day:</strong></label>
                                <div class="col-md-6">
                                    <input type="text" name="day" id="day" class="form-control" placeholder="Day" value="{{ date('l') }}" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="row">
                                <label class="control-label col-md-4"><strong>Time:</strong></label>
                                <div class="col-md-6">
                                    <input type="text" name="time" id="time" class="form-control" value="{{ date('g:i a') }}" placeholder="Time" readonly>
                                </div>
                            </div>
                        </div>


                        <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }} ">
                            <div class="row">
                                <label class="control-label col-md-4 text-right"><strong>Select:</strong></label>
                                <div class="col-md-6">
                                    <div class="">
                                        <select class="form-control fsc-input" name="type_user_add" id="type_user_add" readonly style="pointer-events:none;appearance:none;">
                                            <option>Select</option>
                                            <option>EE-User</option>
                                            <option>Insurance Company</option>
                                            <option>Customer</option>
                                            <option selected>Agent/Agency</option>
                                        </select>
                                    </div>
                                    @if ($errors->has('type_user'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('type_user') }}</strong>
                                    </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <!-- <div class="form-group">
                            <div class="row">
                                <label class="control-label col-md-4"><strong>Related to:</strong> <span class="star-required"></span></label>
                               
                                
                            </div>
                        </div>

                        <div class="form-group{{ $errors->has('conrelatedname') ? ' has-error' : '' }}">

                        </div> -->


                        <div class="form-group" id="employeeuserid_add" style="display:none;">
                            <div class="row">
                                <label class="control-label col-md-4 text-right"><strong>EE-User:</strong></label>
                                <div class="col-md-6">
                                    <select class="form-control" name="employeeuserid">
                                        <option value="">Select</option>
                                        @foreach ($listemployeeuser as $employee)
                                        <option value="{{ $employee->id }}">{{ $employee->fname }}
                                            {{ $employee->mname }} {{ $employee->lname }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>
                        </div>
                        <div class="form-group" id="insurancecompanyid_add" style="display:none">
                            <div class="row">
                                <label class="control-label col-md-4 text-right"><strong>Insurance Company :</strong></label>
                                <div class="col-md-6">
                                    <select class="form-control" name="insurancecompanyid" readonly style="pointer-events:none;appearance:none;">
                                        <option value="">Select</option>
                                        @foreach ($insuranceCompany as $Company)
                                        <option value="{{ $Company->id }}">{{ $Company->company_name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>
                        </div>

                        <div class="form-group" id="customerid_add" style="display:none;">
                            <div class="row">
                                <label class="control-label col-md-4 text-right"><strong>Customer:</strong></label>
                                <div class="col-md-6">
                                    <select class="form-control" name="customerid">
                                        <option value="">Select</option>
                                        @foreach ($customers as $customer)
                                        <option value="{{ $customer->id }}">{{ $customer->fname }}
                                            {{ $customer->mname }} {{ $customer->lname }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>
                        </div>

                        <div class="form-group" id="agentbrokerid_add">
                            <div class="row">
                                <label class="control-label col-md-4 text-right"><strong>Agent
                                        / Agency:</strong></label>
                                <div class="col-md-6">
                                    <select class="form-control" name="agentbrokerid" style="pointer-events:none;appearance:none;" readonly>
                                        <option value="">Select</option>
                                        @foreach ($agentBroker as $agt)
                                        <option value="{{ $agt->id }}" @if($agt->id == $agent->id) selected @endif>{{ $agt->fname }}
                                            {{ $agt->mname }} {{ $agt->lname }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>
                        </div>

                        <div class="form-group">
                            <div class="row">
                                <label class="control-label col-md-4"><strong>Subject:</strong> <span class="star-required"></span></label>
                                <div class="col-md-4">
                                    <div class="">
                                        <select class="form-control" name="conrelatedname" id="conrelatednames">
                                            <option value="">Select</option>
                                            @foreach (DB::table('relatednames')->get() as $related)
                                            <option value="{{ $related->relatednames }}">
                                                {{ $related->relatednames }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    
                                    @if ($errors->has('conrelatedname'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('conrelatedname') }}</strong>
                                    </span>
                                    @endif
                                </div>
                                <div class="col-lg-1 purchase_estimate_date-asteriskconrelatednames error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                <div class="col-md-2 pm-btn" style="padding-left:6px;display: flex;">
                                    <a class="btn btn-primary" style="margin: 0;" data-toggle="modal" data-target="#basicExampleModal" class="redius"><i class="fa fa-plus"></i></a> &nbsp;&nbsp;&nbsp;
                                    <a class="btn btn-primary modalConveration" data-toggle="modal" data-target="#basicExampleModal3" class="redius"><i class="fa fa-minus"></i></a> 
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="row">
                                <label class="control-label col-md-4"><strong>Details:</strong></label>
                                <div class="col-md-6">
                                    <textarea rows="3" cols="12" class="form-control" name="connotes"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="form-tab-button">
                            <div class="btn-boxs">
                                <input class="btn_new_save btn-primary1" id="recInserts" type="submit" name="submit" value="Save">
                                <a class="btn_new_cancel" data-dismiss="modal">Cancel</a>
                            </div>
                        </div>


                    </div>
                </div>
            </div>

        </form>
    </div>
</div>
<div id="myModalcustomershseetedit" class="modal fade" role="dialog" style="z-index: 1050;">
    <div class="modal-dialog" style="width: 800px;">
        <form method="post" id="UpdateConversation" action="{{route('employee.updatecoversationsheet_ico')}}" class="form-horizontal" enctype="multipart/form-data">
            {{csrf_field()}}
            <input type="hidden" name="cs_id" id="connotes_id" value="">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <span class="pull-left col-md-4" style="font-weight:700;">{{$agent->agent_id}}</span>
                    <h4 class="modal-title col-md-4" style="font-weight:700;">Edit Conversation Sheet</h4>
                    <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$agent->fname}} {{$agent->mname}} {{$agent->lname}}</span>
                    <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                </div>
                <div class="modal-body" style="width:100%;margin-left: -25px;">
                    <div style=" margin:0px auto;">
                        <div class=" mt-3">
                            <div class="form-group">
                                <label class="control-label col-md-3 col-xs-12 text-right ws-n"><strong>Date:</strong></label>
                                <div class="col-md-3 col-xs-4">
                                    <!--<input type="text" class="form-control effective_date2"/>-->
                                    <input type="text" name="date" id="con_date" class="form-control" value="{{date('m/d/Y')}}" placeholder="Date" readonly>
                                </div>
                        
                                <label class="control-label col-md-1 col-xs-12 text-right px-0 ws-n"><strong>Day:</strong></label>
                                <div class="col-md-2 col-xs-4">
                                    <input type="text" name="day" id="con_day" class="form-control" placeholder="Day" value="{{date('l')}}" readonly>
                                </div>
                        
                                <label class="control-label col-md-1 col-xs-12 text-right px-0 ws-n"><strong>Time:</strong></label>
                                <div class="col-md-2 col-xs-4">
                                    <input type="text" name="time" id="con_time" class="form-control" value="{{date("g:i a")}}" placeholder="Time" readonly>
                                </div>
                            </div>
                          
                            <div class="form-group {{ $errors->has('type_user') ? ' has-error' : '' }}">
                                    <label class="control-label col-md-3 text-right"><strong>Select:</strong></label>
                                    <div class="col-md-6" style="pointer-events:none">
                                    <select class="form-control fsc-input type_users" name="type_user" id="type_user_edit_conversation" readonly style="pointer-events:none;appearance:none;" required="">
                                            <option>Select</option>
                                            <option value="Agent/Agency" selected>Agent / Agency</option>
                                            <option value="EE-User">Employee / User</option>
                                            <option value="Insurance Company">Insurance Company</option>
                                            <option value="Customer">Customer</option>
                                            
                                        </select>
                                        <input type="hidden" id="edittype_user_edit_conversation" name="edittype_user_edit_conversation" value>
                                    </div>
                                    @if($errors->has('type_user'))
                                        <span class="help-block">

                                            <strong>{{ $errors->first('type_user') }}</strong>
                                        </span>
                                        @endif
                                        
                                    </div>
                            
                                    <input type="hidden" id="editagentbrokerid" name="editagentbrokerid" value>
                                    <div class="form-group">
                                    <label class="control-label col-md-3 text-right"><strong>Subject:</strong></label>
                                            <div class="col-md-6">
                                                <div class="d-flex">
                                                <select class="form-control" name="conrelatedname" id="conrelatedname_edit_conversation" required>
                                                    <option value="">Select</option>
                                                    @foreach($relatedNames as $related)
                                                    <option value="{{$related->relatednames}}">{{$related->relatednames}}</option>
                                                    @endforeach
                                                </select>
                                                </div>
                                                @if($errors->has('conrelatedname'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('conrelatedname') }}</strong>
                                                </span>
                                                @endif
                                            </div>
                                            <div class="col-md-3 pm-btn" style="display: flex; margin-left: -80px;">
                                                <a class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModal" class="redius" style="margin-right:0px;"><i class="fa fa-plus"></i></a> &nbsp;&nbsp;&nbsp;
                                                <a class="btn btn-primary modalConveration" data-toggle="modal" data-target="#basicExampleModal3" class="redius"><i class="fa fa-minus"></i></a>
                                            </div>
                                    </div>
                                    
                            <input type="hidden" id="editemployeeuserid" name="editemployeeuserid" value>
                            <input type="hidden" id="editinsurancecompanyid" name="editinsurancecompanyid" value>
                            <input type="hidden" id="editcustomerid" name="editcustomerid" value>
                            <div class="form-group" id="agentbrokerid">
                                    <label class="control-label col-md-3 text-right"><strong>Agent / Agency:</strong></label>
                                    <div class="col-md-8" style="">
                                        <select class="form-control" name="editagentbrokerid" id="editagentbrokerid" readonly style="pointer-events:none;appearance:none;">
                                            <option value="">Select</option>
                                            @foreach($agentBroker as $agt)
                                            <option value="{{$agt->id}}" @if($agt->id == $agent->id) selected @endif>{{$agt->company_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                <div class="col-md-1" style="padding: 0;" bis_skin_checked="1">
                                    <a href="{{ url('/employee/empagent') }}" title="Agent / Agency" target="_blank" style="display: inline-block;">
                                    <img src="{{ s3_public_url('insuranceCompanylogo/Conv.png') }}" style="height: 20px;"></a>   
                                </div>
                            </div>

                            <div class="form-group" id="employeeuserid_ins" style="display:none;">
                                    <label class="control-label col-md-3 text-right"><strong>EE-User:</strong></label>
                                    <div class="col-md-9">
                                        <select class="form-control" name="employeeuserid">
                                            <option value="">Select</option>
                                            @foreach($listemployeeuser as $employee)
                                            <option value="{{$employee->id}}">{{$employee->fname}} {{$employee->mname}} {{$employee->lname}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                            </div>
                            <input type="hidden" id="editemployeeuserid" name="editemployeeuserid" value>
                            <div class="form-group" id="insurancecompanyid_ins" style="display:none;">
                                    <label class="control-label col-md-3 text-right"><strong>Insurance Co. &nbsp;:</strong></label>
                                    <div class="col-md-9">
                                        <select class="form-control" name="insurancecompanyid" id="editinsurancecompanyid">
                                            <option value="">Select</option>
                                        </select>
                                        <input type="hidden" id="editinsurancecompanyid" name="editinsurancecompanyid" value>
                                    </div>
                            </div>
                            <div class="form-group" id="customerid_ins" style="display:none;">
                                    <label class="control-label col-md-3 text-right"><strong>Customer:</strong></label>
                                    <div class="col-md-9">
                                        <select class="form-control" name="customerid">
                                            <option value="">Select</option>
                                            @foreach($customers as $customer)
                                            <option value="{{$customer->id}}">{{$customer->fname}} {{$customer->mname}} {{$customer->lname}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                            </div>

                            <div class="form-group" bis_skin_checked="1">
                            <label class="control-label col-md-3 text-right"><strong>With Whom:</strong></label>
                                    <div class="col-md-8 " bis_skin_checked="1">
                                    
                                        <select type="text" class="form-control valid" name="withwhom" id="addwithwhoms_edit1" style="width: 100%;" aria-invalid="false">
                                            <option value="">Select</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>
                                    <span id="mylinkjumpsmem"></span>

                     
                                </div>

                                <div class="form-group" id="othername_edit1" style="display: none;" bis_skin_checked="1">

                                <label class="control-label col-md-3 text-right"><strong>Other Name:</strong></label>

                        <div class="col-md-9" bis_skin_checked="1">

                           <input type="text" class="form-control" id="edit_othername" name="othername">

                        </div>

                     </div>

                            <div class="form-group">
                                    <label class="control-label col-md-3 text-right"><strong>Details:</strong></label>
                                    <div class="col-md-9">
                                        <textarea rows="3" cols="12" class="form-control" id="connotes_edit" name="connotes"> </textarea>

                                    </div>
                               
                            </div>

                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="col-xs-12">
                        <div class="btn-box">
                            <ul>
                                <li><input class="btn_new_save btn-primary1" id="recInserts" type="submit" name="submit" value="Save"></li>
                                <li><a class="btn_new_cancel" data-dismiss="modal">Cancel</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

        </form>
    </div>
</div>

<!--add Share holder model Start-->
                <div class="modal fade" id="addShareholdermodel" tabindex="-1" role="dialog" aria-labelledby="addShareholdermodel" aria-hidden="true">
                    <div class="modal-dialog" role="document" style="max-width: 600px;">  
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title modal-heading" id="exampleModalLabel"><b>Add Shareholder / Officer Information</b></h4>
                                <button type="button" class="close close-btn" data-dismiss="modal" id="addShareholdermodel" style="position: absolute;float: right;right: 0;">×</button>
                            </div>

                            <form method="post" class="form-horizontal" id="agen_info_form" enctype="multipart/form-data" action="{{ route('employee.empshareinformations',$agent->id) }}">

                                {{csrf_field()}}
                                <div class="modal-body" style="width: 100%;">

                                    <div class="row">

                                        <input type="hidden" name="agent_id" id="agent_id" value="{{$agent->id}}">
                                        <div class="col-xs-12">
                                            <div class="form-group" >

                                                <label class="col-md-3 control-label">First Name :<span class="star-required"></span></label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control agent1" name="agent_fname1" value="" required>
                                                </div>
                                                <div class="col-xs-1 purchase_estimate_date-asteriskagent1 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                                                
                                            </div> 
                                        </div>

                                        <div class="col-xs-12">
                                            <div class="form-group" >

                                                <label class="col-md-3 control-label">Middle Name :</label>
                                                <div class="col-md-8">
                                                <input type="text" class="form-control agent2" name="agent_mname1"  value="">
                                                </div>

                                            </div>
                                        </div>

                                        <div class="col-xs-12">
                                            <div class="form-group" >

                                                <label class="col-md-3 control-label">Last Name : <span class="star-required"></span></label>
                                                <div class="col-md-8">
                                                <input type="text" class="form-control agent3" name="agent_lname1"  value="" required>
                                                </div>
                                                <div class="col-xs-1 purchase_estimate_date-asteriskagent3 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                                            </div>
                                        </div>

                                        <div class="col-xs-12">
                                            <div class="form-group" >
                                                <label class="col-md-3 control-label">Position  :<span class="star-required"></span></label>
                                                <?php
                                                $existing_positions = DB::table("admin_shareholder")->where('agent_id',$agent->id)->pluck("agent_position")->toArray();

                                                $all_positions = [
                                                    "CEO" => "CEO/(President)",
                                                    "CFO" => "CFO",
                                                    "Secretary" => "Secretary",
                                                ];

                                                $available_positions = array_diff_key($all_positions, array_flip($existing_positions));
                                                ?>

                                                <div class="col-md-8">
                                                    <select class="form-control" name="agent_position" id="agent_position" required>
                                                        <option value="">Select Position</option>
                                                        <?php foreach ($available_positions as $value => $label): ?>
                                                            <option value="<?= htmlspecialchars($value); ?>"><?= htmlspecialchars($label); ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <div class="col-xs-1 purchase_estimate_date-asteriskagent4 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-xs-12">
                                            <div class="form-group" >
                                                <label class="col-md-3 control-label ">Original Issue  :<span class="star-required"></span></label>
                                                <div class="col-md-8">
                                                <input type="checkbox" class="check add-c" style="opacity:60;" name="agent_orignalissue" value="Yes" onchange="updateCheckboxValue(this)" >
                                                </div>
                                            </div>
                                        </div>
                                        <script>
                                            function updateCheckboxValue(checkbox) {
                                                if (checkbox.checked) {
                                                        checkbox.value = "Yes"; // Set value to "1" when checkbox is checked
                                                } else {
                                                        checkbox.value = "No"; // Set value to empty string when checkbox is unchecked
                                                }
                                            }
                                        </script>

                                        <div class="col-xs-12">
                                            <div class="form-group" >

                                                <label class="col-md-3 control-label">Percentage  :<span class="star-required"></span></label>
                                                <div class="col-md-8">
                                                <input type="text" class="form-control agent5" name="agent_per"  id="agent_per22" value="" required>
                                                </div>
                                                <div class="col-xs-1 purchase_estimate_date-asteriskagent5 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                                            </div>
                                        </div>

                                        <div class="col-xs-12">
                                            <div class="form-group" >

                                                <label class="col-md-3 control-label">Effective Date  :<span class="star-required"></span></label>
                                                <div class="col-md-8">
                                                <input type="text" class="form-control opendate agent6 opendate" placeholder="MM/DD/YYYY" name="effective_date" id="effective1" value="" required>
                                                </div>
                                                <div class="col-xs-1 purchase_estimate_date-asteriskagent6 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                                            </div>
                                        </div>

                                        <div class="col-xs-12">
                                            <div class="form-group" >
                                                <label class="col-md-3 control-label">Status  :<span class="star-required"></span></label>
                                                <div class="col-md-8">
                                                <select class="form-control agent7" name="agentstatus">
                                                    <option value="Active">Active</option>
                                                    <option value="Inactive">In-Active</option>
                                                </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>                                    
                                </div>       
                                <div class="modal-footer">
                                    <div class="col-xs-12">
                                        <div class="btn-box">
                                            <ul>
                                                <li><input type="submit" value="Save" class="btn_new_save btn-primary1 " style="margin: 0px; padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li>
                                                <li><button type="button" class="btn_new_cancel" data-dismiss="modal" style="border-radius: 7px !important;margin: 0px; width:78px !important; height:26px !important; padding:0px !important">Cancel</button></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>     
                            </form>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="editShareholdermodel" tabindex="-1" role="dialog" aria-labelledby="editShareholdermodel" aria-hidden="true">
    
    

    <div class="modal-dialog" role="document" style="max-width: 600px;">

    <div class="modal-content">

        <div class="modal-header">

            <h4 class="modal-title modal-heading" id="exampleModalLabel"><b>Edit Shareholder / Officer Information</b></h4>
            <button type="button" class="close close-btn" data-dismiss="modal">×</button>

        </div>

        <form method="post" class="form-horizontal" id="agen_info_form" enctype="multipart/form-data" action="{{ route('employee.updateempshareinformations', $agent->id) }}">
                                            <input type="hidden" id="agentid" name="shareholder_id">
            {{csrf_field()}}
            <div class="modal-body">
                <div class="row">
                    
                    <div class="col-xs-12">
                        <div class="form-group">
                            <label class="col-md-3 control-label">First Name  :</label>
                            <div class="col-md-8">
                                <input type="text" class="form-control" name="agent_fname1" id="agent_fname1" value="" required>
                            </div>
                        </div>
                    </div>
                    <div class="col-xs-12">
                        <div class="form-group">
                            <label class="col-md-3 control-label">Middle Name   :</label>
                            <div class="col-md-8">
                                <input type="text" class="form-control" name="agent_mname1" id="agent_mname1" value="">
                            </div>
                        </div>
                    </div>

                    <div class="col-xs-12">
                        <div class="form-group">
                            <label class="col-md-3 control-label">Last Name   :</label>
                            <div class="col-md-8">
                                <input type="text" class="form-control" name="agent_lname1" id="agent_lname1" value="" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-xs-12">
                        <div class="form-group">
                            <label class="col-md-3 control-label">Position   :</label>
                            <div class="col-md-8">
                                <select class="form-control" name="agent_position" id="agent_position" required>
                                    <option value="">Select Position</option>
                                    <option value="CEO">CEO/(President)</option>
                                    <option value="CFO">CFO</option>
                                    <option value="Secretary">Secretary</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-xs-12">
                        <div class="form-group">
                            <label class="col-md-3 control-label">Orignal Issue  : </label>
                            <div class="col-md-8">
                                <input type="checkbox" class="check add-c" style="opacity:60;" name="agent_orignalissue" id="agent_orignalissue" value="Yes" onchange="updateCheckboxValue1(this)">
                            </div>                                     
                        </div>                                     
                    </div>                                     
                    
                    <div class="col-xs-12">
                        <div class="form-group">
                            <label class="col-md-3 control-label">Percentage  :</label>
                            <div class="col-md-8">
                                <input type="text" class="form-control" name="agent_per" id="agent_per">
                            </div>
                        </div>
                    </div>

                    <div class="col-xs-12">
                        <div class="form-group">
                            <label class="col-md-3 control-label">Effective Date  :</label>
                            <div class="col-md-8">
                                <input type="text" class="form-control opendate"  name="effective_date" id="effective_date" value="" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-xs-12">
                        <div class="form-group">
                            <label class="col-md-3 control-label">Status  :</label>
                            <div class="col-md-8">
                                <select class="form-control" name="agentstatus" id="agentstatus" required>
                                    <option value="Active">Active</option>
                                    <option value="Inactive">In-Active</option>
                                </select>
                            </div>
                        </div>
                    </div>                                  
                </div>
            </div>

            <div class="modal-footer">
                <div class="col-xs-12">
                    <div class="btn-box">
                        <ul>
                            <li><input type="submit" value="Save" class="btn_new_save btn-primary1 " style="margin: 0px; padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"> </li>
                            <li><button type="button" class="btn_new_cancel" data-dismiss="modal" style="margin: 0px;border-radius: 7px !important; width:78px !important; height:26px !important; padding:0px !important">Cancel</button></li>
                        </ul>
                    </div>
                </div>

            </div>
        </form>

    </div>

    </div>

    </div>

<!--Modal Notes Start-->
<div id="myModalnotesedit" class="modal fade" role="dialog" style="z-index: 1050;">
    <div class="modal-dialog" style="width: 800px;">
        <form method="post" id="saveNotes" action="{{route('employee.updatenotesheet')}}" class="form-horizontal" enctype="multipart/form-data">
            {{csrf_field()}}

            <input type="hidden" name="edit_notes_id" id="edit_notes_id" value="">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <span class="pull-left col-md-4" style="font-weight:700;">{{$agent->agent_id}}</span>
                    <h4 class="modal-title col-md-4" style="font-weight:700;">Edit Note</h4>
                    <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$agent->fname}} @if($agent->mname) {{$agent->mname}} @endif {{$agent->lname}}</span>
                    <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                </div>
                <div class="modal-body" style="width:100%;">
                    <div style=" margin-left:-7%;">
                        <div class=" mt-3">
                            <div class="form-group">
                                    <label class="control-label col-md-3 col-xs-12 text-right ws-n"><strong>Date:</strong></label>
                                    <div class="col-md-3 col-xs-4">
                                        <!--<input type="text" class="form-control effective_date2"/>-->
                                        <input type="text" name="notedate" id="note_date" class="form-control" value="{{date('m/d/Y')}}" placeholder="Date" readonly>
                                    </div>
                                    <label class="control-label col-md-1 col-xs-12 text-right px-0 ws-n"><strong>Day:</strong></label>
                                    <div class="col-md-2 col-xs-4">
                                        <input type="text" name="noteday" id="note_day" class="form-control" placeholder="Day" value="{{date('l')}}" readonly>
                                    </div>
                                    <label class="control-label col-md-1 col-xs-12 text-right px-0 ws-n"><strong>Time:</strong></label>
                                    <div class="col-md-2 col-xs-4">
                                        <input type="text" name="notetime" id="note_time" class="form-control" value="{{date('g:i a')}}" placeholder="Time" readonly>
                                    </div>
                            </div>
                            <div class="form-group">
                                    <label class="control-label col-md-3 text-right"><strong>Select:</strong></label>
                                    <div class="col-md-3">
                                        <div class="">
                                            <select class="form-control fsc-input" name="notetype_user" id="note_type_user_edit">
                                                <option>Select</option>
                                                <option value="Agent/Agency" selected>Agent / Agency</option>
                                                <option value="EE-User">Employee / User</option>
                                                <option value="Insurance Company">Insurance Company</option>
                                                <option value="Customer">Customer</option>
                                                
                                            </select>
                                            <input type="hidden" id="editnote_type_user_edit" name="editnote_type_user_edit" value>
                                        </div>
                                    </div>
                                <!-- </div> -->
                                <!-- <div class="form-group{{ $errors->has('notesrelated') ? ' has-error' : '' }}"> -->
                                    <label class="control-label col-md-1 text-right ws-n px-0"><strong>Related to :</strong></label>
                                    <div class="col-md-3">
                                        <div class="">
                                            <select class="form-control" name="noterelated" id="note_relatedname_edit" required>
                                                <option>Select</option>
                                                @foreach($notesRelated as $notesRelated)
                                                <option value="{{$notesRelated->notesrelated}}">{{$notesRelated->notesrelated}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @if($errors->has('notesrelated'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('notesrelated') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                    <div class="col-md-2 pm-btn" style="display: flex;">
                                        <a href="#" class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModalNotes" class="redius" style="margin-right: 0;"><i class="fa fa-plus"></i></a>&nbsp;&nbsp;&nbsp;
                                        <a href="#" class="btn btn-primary modalsubjects" data-toggle="modal" data-target="#basicExampleModal4" class="redius"><i class="fa fa-minus"></i></a>
                                    </div>
                            </div>

                            <input type="hidden" id="editnoteemployeeuserid" name="editnoteemployeeuserid" value>
                            <input type="hidden" id="editnoteinsurancecompanyid" name="editnoteinsurancecompanyid" value>
                            <input type="hidden" id="editnotecustomerid" name="editnotecustomerid" value>

                            <div class="form-group" id="noteagentbrokerid">
                                <label class="control-label col-md-3 text-right"><strong>Agent / Agency:</strong></label>
                                <div class="col-md-8" style="pointer-events:none">
                                    <select class="form-control" name="editnoteagentbrokerid" id="editnoteagentbrokerid" readonly style="pointer-events:none;appearance:none;">
                                        <option value="">Select</option>
                                        @foreach($agentBroker as $agt)
                                        <option value="{{$agt->id}}" @if($agent->id == $agt->id) selected @endif>{{$agt->company_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-1" style="padding: 0;" bis_skin_checked="1">
                                    <a href="{{ url('/employee/empagent') }}" title="Agent / Agency" target="_blank" style="display: inline-block;">
                                    <img src="{{ s3_public_url('insuranceCompanylogo/Conv.png') }}" style="height: 20px;"></a>   
                                </div>
                            </div>

                            <div class="form-group">
                                    <label class="control-label col-md-3 text-right"><strong>Types of Note: <span class="star-required"></span></strong></label>
                                    <div class="col-md-9">
                                        <select class="form-control" name="notesrelatedcat" id="editnotesrelatedcat" required>
                                            <option value="">Select</option>
                                            <option>Permenant Note</option>
                                            <option>Temporary Note</option>
                                        </select>
                                    </div>
                            </div>

                            <div class="form-group" bis_skin_checked="1">
                            <label class="control-label col-md-3 text-right"><strong>With Whom:</strong></label>
                                    <div class="col-md-8" bis_skin_checked="1">
                                    
                                    <select type="text" class="form-control valid" name="withwhomnote" id="noteaddwithwhoms_edit1" aria-invalid="false">
                                            <option value="">Select</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>
                                    <span id="mylinkjumpsnotemem"></span>  

                     
                                </div>

                                <div class="form-group" id="noteothername_edit1" style="display: none;" bis_skin_checked="1">
                                <label class="control-label col-md-3"><strong>Other Name:</strong></label>
                                    <div class="col-md-8" bis_skin_checked="1">
                                    <input type="text" class="form-control" id="noteeditothername" name="noteothername">
                                    </div>
                                </div>
                    
                            <div class="form-group">
                                    <label class="control-label col-md-3 text-right"><strong>Note:</strong></label>
                                    <div class="col-md-9">
                                        <textarea rows="3" cols="12" class="form-control" id="types_of_notes_edit" name="notes"></textarea>
                                    </div>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="col-xs-12">
                        <div class="btn-box">
                            <ul>
                                <li><input class="btn_new_save btn-primary1" id="recInsert2" type="submit" name="submit" value="Save"></li>
                                <li><a class="btn_new_cancel" data-dismiss="modal">Cancel</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="myModalagentlic" role="dialog">

<div class="modal-dialog" style="width:20% !important;">

    <!-- Modal content-->

    <div class="modal-content">

        <div class="modal-header">

        

            <h4 class="modal-title" style="margin-left: 110px;">
            
                License #
                </h4>
            <button type="button" class="close" data-dismiss="modal" style="margin-left: 111px;">&times;</button>
        

        </div>

        <div class="modal-body">

            <div class="row">

            <div class="col-md-12 showagentlic" style="text-align:center;">

            </div>



            </div>



        </div>

        <div class="modal-footer">
            <div class="button-box">
            <ul>
                <button type="button" class="btn btn-default btn_new_cancel" style=" margin-bottom:0;background:#c10b29 !important;" data-dismiss="modal">Cancel</button>
            </ul>
            </div>
        </div>

    </div>

</div>

</div>

<div class="modal fade" id="myModalagentstatelicense" role="dialog">

<div class="modal-dialog" style="width:20% !important;">

    <!-- Modal content-->

    <div class="modal-content">

        <div class="modal-header">

        

            <h4 class="modal-title" style="margin-left: 110px;">
            
                State
                </h4>
            <button type="button" class="close" data-dismiss="modal" style="margin-left: 111px;">&times;</button>
        

        </div>

        <div class="modal-body">

            <div class="row">

            <div class="col-md-12 showagentstatelicense" style="text-align:center;">

            </div>



            </div>



        </div>

        <div class="modal-footer">
            <div class="button-box">
            <ul>
                <button type="button" class="btn btn-default btn_new_cancel" style=" margin-bottom:0;background:#c10b29 !important;" data-dismiss="modal">Cancel</button>
            </ul>
            </div>
        </div>

    </div>

</div>

</div>



<div class="modal fade" id="myModalagentlicduedate" role="dialog">

<div class="modal-dialog" >

    <!-- Modal content-->

    <div class="modal-content">

        <div class="modal-header">

        

            <h4 class="modal-title" style="margin-left: 92px;">
            
                Expire Date
                </h4>
            <button type="button" class="close" data-dismiss="modal" style="margin-left: 100px;">&times;</button>
        

        </div>

        <div class="modal-body" style="width: 100%;">

            <div class="row">

            <div class="col-md-12 text-center showagentlicduedate">

            </div>



            </div>



        </div>

        <div class="modal-footer">
            <div class="button-box">
            <ul>
                <button type="button" class="btn btn-default btn_new_cancel" style="margin-bottom:0;background:#c10b29 !important;margin: auto !important;" data-dismiss="modal">Cancel</button>
            </ul>
            </div>
        </div>

    </div>

</div>

</div>

<div class="modal fade" id="myModalagentlicfile" role="dialog">

<div class="modal-dialog" style="width:42% !important;">

    <!-- Modal content-->

    <div class="modal-content">

        <div class="modal-header">

        

            <h4 class="modal-title" style="margin-left: 180px;">
            
                Upload File
                </h4>
            <button type="button" class="close" data-dismiss="modal" style="margin-left: 100px;">&times;</button>
        

        </div>

        <div class="modal-body">

            <div class="row">

            <div class="col-md-12 text-center showagentlicfile">

            </div>



            </div>



        </div>

        <div class="modal-footer">
            <div class="button-box">
            <ul>
                <button type="button" class="btn btn-default btn_new_cancel" style=" margin-left:280px;margin-bottom:0;background:#c10b29 !important;" data-dismiss="modal">Cancel</button>
            </ul>
            </div>
        </div>

    </div>

</div>

</div>


<div id="myModalnotesliceditagrement" class="modal fade" role="dialog">
    <div class="modal-dialog" style="max-width: 750px;">
        <form method="post" id="addNotes" action="{{route('empupdateagreement')}}" class="form-horizontal" enctype="multipart/form-data">
            {{csrf_field()}}
            <input type="hidden" id="agrement_id" name="agrement_id" value="">
            <input type="hidden" id="moduletoredirect_note" name="agent_id" value="{{$agent->id}}">
            <!-- Modal content-->
            <div class="modal-content" style=" padding: 0 !important;">
                <div class="modal-header icon-header">
                    <span class="pull-left col-md-4 modal-heading" style="font-weight:700;">{{$agent->agent_id}}</span>
                    <h4 class="modal-title col-md-4 modal-heading" style="font-weight:700;">Edit Agreement</h4>
                    @if($agent->usertype=='Agency')
                    <span class="pull-right col-md-4 modal-heading" style="font-weight:700;text-align:right;">{{$agent->company_name}}</span>
                    @else
                    <span class="pull-right col-md-4 modal-heading" style="font-weight:700;text-align:right;">{{$agent->fname}} @if($agent->mname) {{$agent->mname}} @endif {{$agent->lname}}</span>
                    @endif
                    <button type="button" class="close close-btn" data-dismiss="modal" id="CloseNoteModal" style="position: absolute;float: right;right: 0;">×</button>
                </div>
                <div class="modal-body" style="width:100%;">
                    <div style="max-width:700px; margin:0px auto;">
                        <div class="form-tab">
                            <div class="col-md-12" style="width: 100%;">
                                <label class="col-md-3 col-xs-12 control-labcontrol-label ws-n">Type of Agreement :</label>
                                <div class="col-md-8">
                                    <select type="text" id="edittypeagreement" class="form-control-insu" name="typeagreement" placeholder="Agreement name">
                                        <option value="">Select</option>
                                        <option value="Form">Form</option>
                                        <option value="Agreementt">Agreement</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-tab">
                            <div class="col-md-12">                               
                                <label class="col-md-3 col-xs-12 control-label ws-n">Agreement Name :</label>
                                <div class="col-md-8">
                                    <select type="text" id="editagreement_name" class="form-control-insu" name="agreement_name" placeholder="agreement name">
                                    </select>
                                </div>                        
                            </div>
                        </div>
                    </div>
                    <div class="form-tab">                    
                        <div class="col-md-12  upload-btn">
                            <label class="col-md-3 col-xs-12 control-label ws-n">Upload Document :</label>
                            <div class="col-md-8 " style="text-align: left;">
                                <label class="upload-box" style="background-color: #0f5387; padding: 7px !important; color: #fff; border-radius: 4px; cursor:pointer;">
                                    Browse for file ...
                                    <input name="agreement_documents" accept="image/*" type="file" id="agreement_document" class="form-control-insu">
                                </label>
                                <img src="" id="preview-imags" style="height:150px; width:120px;">
                            </div>
                        </div>                      
                    </div>
                </div>
                <div class="editmodalDescription" style="display: none;"></div>
                <div class="modal-footer">
                    <div class="col-xs-12">
                        <div class="btn-box">
                            <ul>
                                <li><input class="btn_new_save" id="recInsert2" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important"></li>
                                <li><a class="btn_new_cancel" data-dismiss="modal" style="padding:0px !important; width:78px !important; height:26px !important;">Cancel</a></li>
                            </ul>
                        </div>
                    </div>
                    <!-- <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>-->
                </div>
            </div>
    </div>

    </form>
</div>
</div>
<!--Modal Notes End-->
<div id="alertss11" class="modal fade" role="dialog">
    <div class="modal-dialog">
        Email Update
        <div class="modal-content" style="background-color: #ededed;">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Email Update</h4>
            </div>
            <div class="modal-body">
                <p>There is no change in Email to update.</p>
            </div>
            <div class="modal-footer">
                <button data-dismiss="modal" class="btn btn-default" style="background-color: #bfbfbf;">Close</button>
            </div>
        </div>

    </div>
</div>
<div id="alertss12" class="modal fade" role="dialog">
    <div class="modal-dialog">
        Email Update
        <div class="modal-content" style="background-color: #ededed;">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Email Update</h4>
            </div>
            <div class="modal-body">
                <p>Email is updated!</p>
            </div>
            <div class="modal-footer">
                <button data-dismiss="modal" class="btn btn-default" style="background-color: #bfbfbf;">Close</button>
            </div>
        </div>

    </div>
</div>

<script>

$(document).on('click', '#addContactInfo', function() {
            var dmi_agent_id = $('#dmiagent_id').val();
            var agent_id = $('#adminformId').val();
            var typename = $('#typename1').val();
            var fname = $('#fname1').val();
            var mname = $('#mname1').val();
            var lname = $('#lname1').val();
            var name = typename + ' ' + fname + ' ' + mname + ' ' + lname;
            var address1 = $('#address1').val();
            var address2 = $('#address2').val();
            var country = $('#countries_states1').val();
            var city = $('#city').val();
            var statess = $('#statess').val();
            var zip = $('#zip').val();
            var telephone1 = $('#telephone1').val();
            var telephone_type1 = $('#telephone_type1').val();
            var ext1 = $('#ext1').val();
            var telephone2 = $('#telephone2').val();
            var telephone_type2 = $('#telephone_type2').val();
            var ext2 = $('#ext2').val();
            var fax = $('#fax').val();
            var email = $('#email').val();
            if (typename == "" || fname == "" || lname == "" || address1 == "" || country == "" || city == "" || statess == "" || zip == "" || telephone1 == "" || telephone_type1 == "" || email == "") {
                alert("Please Fill All Required Field");
                return false;
            } else {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    url: "{{ route('agent.addempagentContactInfo') }}",
                    type: "post",
                    data: {
                        dmi_agent_id: dmi_agent_id,
                        typename: typename,
                        fname: fname,
                        mname: mname,
                        lname: lname,
                        address1: address1,
                        address2: address2,
                        country: country,
                        city: city,
                        state: statess,
                        zip: zip,
                        telephone1: telephone1,
                        telephone_type1: telephone_type1,
                        ext1: ext1,
                        telephone2: telephone2,
                        telephone_type2: telephone_type2,
                        ext2: ext2,
                        fax: fax,
                        email: email,
                        id: agent_id,
                    },
                    // dataType: "json",
                    success: function(response) {
                        $('#addContact').modal('hide');
                        if (response['data'] === true) {
                            $.ajax({
                                url: "{{ route('ajax-action') }}",
                                method: "POST",
                                data: {
                                    message: "Contact added successfully!"
                                },
                                success: function(response) {
                                    // Reload the page after the Ajax request is successful
                                    window.location.href = '{{url("employee/empagent//")."/".$agent->id}}/edit?tab=2';
                                },
                                error: function(xhr, status, error) {
                                    // Handle error if needed
                                    console.error(xhr.responseText);
                                }
                            });
                        }

                    }
                });
            }
        });
        $(document).on('click', '#editContactInfo', function() {
            var editcontactid = $('#editcontactid').val();
            var agent_id = $('#adminformId').val();
            var typename = $('#edit_typename').val();
            var fname = $('#edit_fname').val();
            var mname = $('#edit_mname').val();
            var lname = $('#edit_lname').val();
            var name = typename + ' ' + fname + ' ' + mname + ' ' + lname;
            var address1 = $('#edit_address1').val();
            var address2 = $('#edit_address2').val();
            var country = $('#edit_countries_states1').val();
            var city = $('#edit_city').val();
            var state = $('#edit_state').val();
            var zip = $('#edit_zip').val();
            var telephone1 = $('#edit_telephone1').val();
            var telephone_type1 = $('#edit_telephone_type1').val();
            var ext1 = $('#edit_ext1').val();
            var telephone2 = $('#edit_telephone2').val();
            var telephone_type2 = $('#edit_telephone_type2').val();
            var ext2 = $('#edit_ext2').val();
            var fax = $('#edit_fax').val();
            var email = $('#edit_email').val();

            var billingcity = $('#billingcityedit').prop('checked') ? 1 : 0;
            var billingtelephone = $('#billingtelephoneedit').prop('checked') ? 1 : 0;
            var billingemail = $('#billingemailedit').prop('checked') ? 1 : 0;
            var billingcontact = $('#billingcontactedit').prop('checked') ? 1 : 0;
            

            if (typename == "" || fname == "" || lname == "") {
                alert("Please Fill All Required Field");
                return false;
            } else {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    url: "{{ route('empagent.updateagentContactInfo') }}",
                    type: "post",
                    data: {
                        billingcity: billingcity,
                        billingtelephone: billingtelephone,
                        billingemail: billingemail,
                        billingcontact: billingcontact,
                        typename: typename,
                        fname: fname,
                        mname: mname,
                        lname: lname,
                        address1: address1,
                        address2: address2,
                        country: country,
                        city: city,
                        state: state,
                        zip: zip,
                        telephone1: telephone1,
                        telephone_type1: telephone_type1,
                        ext1: ext1,
                        telephone2: telephone2,
                        telephone_type2: telephone_type2,
                        ext2: ext2,
                        fax: fax,
                        email: email,
                        agent_id: agent_id,
                        id: editcontactid,
                    },
                    // dataType: "json",
                    success: function(response) {
                        $('#editContact').modal('hide');
                        $.ajax({
                            url: "{{ route('ajax-action') }}",
                            method: "POST",
                            data: {
                                message: "Contact updated successfully!"
                            },
                            success: function(response) {
                                // Reload the page after the Ajax request is successful
                                window.location.href = '{{url("employee/empagent/")."/".$agent->id}}/edit?tab=2';
                            },
                            error: function(xhr, status, error) {
                                // Handle error if needed
                                console.error(xhr.responseText);
                            }
                        });

                    }
                });
            }
        });
        </script>

        <script>
    $('#agreement_license').on('change', function () {
         $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

        let licenseId = $(this).val();
        let agentId = {{ $agent->id }};
        if (licenseId) {
            $.ajax({
                url: "{{ route('empget.agreement.states') }}", 
                type: 'POST',
                data: {
                    licenseId: licenseId,
                    agentId: agentId,
                   
                },
                success: function (response) {
                   
                    $('#agreement_state').empty().append('<option value="">--Select--</option>');
                    $.each(response.states, function (key, value) {
                        $('#agreement_state').append('<option value="' + key + '">' + value + '</option>');
                    });

                   
                    $('#commission_insurance_company').empty().append('<option value="">--Select--</option>');
                    $.each(response.companies, function (index, company) {
                        $('#commission_insurance_company').append('<option value="' + company.id + '">' + company.company_name + '</option>');
                    });
                },
                error: function () {
                    alert('Unable to fetch states and companies. Please try again.');
                }
            });
        } else {
            $('#agreement_state').empty().append('<option value="">--Select--</option>');
            $('#commission_insurance_company').empty().append('<option value="">--Select--</option>');
        }
    });
</script>



<script>
    $('#editagreement_license').on('change', function () {
         $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

        let licenseId = $(this).val();
        let agentId = {{ $agent->id }};
        if (licenseId) {
            $.ajax({
                url: "{{ route('empget.agreement.states') }}", 
                type: 'POST',
                data: {
                    licenseId: licenseId,
                    agentId: agentId,
                    
                },
                success: function (response) {
                   
                    $('#editagreement_state').empty().append('<option value="">--Select--</option>');
                    $.each(response.states, function (key, value) {
                        $('#editagreement_state').append('<option value="' + key + '">' + value + '</option>');
                    });
                   
                     $('#editagreement_state').val(data[0]['agreement_state']).trigger('change.select2');

                    $('#edit_commission_insurance_company123').empty().append('<option value="">--Select--</option>');
                    $.each(response.companies, function (index, company) {
                        $('#edit_commission_insurance_company123').append('<option value="' + company.id + '">' + company.company_name + '</option>');
                    });
                    
                    $('#edit_commission_insurance_company123').val(data[0]['commission_insurance_company']).trigger('change.select2');
                    
                },
                error: function () {
                    alert('Unable to fetch states and companies. Please try again.');
                }
            });
        } else {
            $('#editagreement_state').empty().append('<option value="">--Select--</option>');
            $('#edit_commission_insurance_company123').empty().append('<option value="">--Select--</option>');
        }
    });
</script>
<script>
$(document).ready(function() {
    $('#profession').select2();

    function handleProfessions(data) {

        data = data.flatMap(d => d.split(','));
        // Enable all options first
        $('#profession option').prop('disabled', false).show();

        // Disable already added professions
        $('#profession option').each(function () {
            const val = $(this).val();
            if (data.includes(val)) {
                $(this).prop('disabled', true);
            }
        });

        // Hide "All Three" if any of the three individual professions are already added
        const allThreeProfessions = ['Life', 'Health', 'Property-Casualty'];
        const anyAlreadyAdded = allThreeProfessions.some(p => data.includes(p));

        if (anyAlreadyAdded) {
            $('#profession option[value="All Three"]').prop('disabled', true).hide();
        } else {
            $('#profession option[value="All Three"]').prop('disabled', false).show();
        }

        // Refresh Select2
        $('#profession').select2();

        // Listen for changes
        $('#profession').off('change').on('change', function () {
            const selected = $(this).val() || [];

            if (selected.includes('All Three')) {
                const toSelect = ['All Three'];

                allThreeProfessions.forEach(function (prof) {
                    if (!data.includes(prof)) {
                        toSelect.push(prof);
                    }
                });

                $('#profession').val(toSelect).trigger('change.select2');
            }

            // Disable already added options again (for Select2 dynamic behavior)
            $('#profession option').each(function () {
                const val = $(this).val();
                if (data.includes(val)) {
                    $(this).prop('disabled', true);
                } else {
                    $(this).prop('disabled', false);
                }
            });

            // Re-hide All Three if needed
            const anyStillDisabled = allThreeProfessions.some(p => data.includes(p));
            if (anyStillDisabled) {
                $('#profession option[value="All Three"]').prop('disabled', true).hide();
            } else {
                $('#profession option[value="All Three"]').prop('disabled', false).show();
            }

            $('#profession').select2();
        });

        // Reset selection if currently selected option is disabled
        if ($('#profession').find(':selected').prop('disabled')) {
            $('#profession').val(null).trigger('change.select2');
        }
    }


    // Example AJAX call triggered by #AgentNotelic click
    $('#AgentNotelic').on('click', function () {
        let licenseId = 'GA';
        let agentid = {{ $agent->id }};
        
        if (licenseId) {
            $.ajax({
                url: "{{ route('get.eagreement.states') }}",
                type: 'POST',
                data: {
                    licenseId: licenseId,
                    agentid: agentid,
                    _token: '{{ csrf_token() }}'
                },
                success: function (data) {
                    console.log('Existing professions:', data);
                    handleProfessions(data);
                },
                error: function () {
                    alert('Unable to fetch states. Please try again.');
                }
            });
        } else {
            // Show all options if nothing is selected
            $('#profession option').prop('disabled', false);
            $('#profession').val(null).trigger('change.select2');
        }
    });

    // Another example with #profession_state1 change event
    $('#profession_state').on('change', function () {
        let licenseId = $('#profession_state').val();
        let agentid = {{ $agent->id }};
        
        if (licenseId) {
            $.ajax({
                url: "{{ route('get.eagreement.states') }}",
                type: 'POST',
                data: {
                    licenseId: licenseId,
                    agentid: agentid,
                    _token: '{{ csrf_token() }}'
                },
                success: function (data) {
                    console.log('Existing professions:', data);
                    handleProfessions(data);
                },
                error: function () {
                    alert('Unable to fetch states. Please try again.');
                }
            });
        } else {
            $('#profession option').prop('disabled', false);
            $('#profession').val(null).trigger('change.select2');
        }
    });
});


$('#typeagreement').on('change', function () {
        let type = $('#typeagreement').val();
        
            $.ajax({
                url: "{{ route('get.eagreement.name') }}",
                type: 'POST',
                data: {
                    type: type,
                    _token: '{{ csrf_token() }}'
                },
                success: function (data) {
                    let dropdown = $('#agreement_name');
                    dropdown.empty(); // clear existing options
                    dropdown.append('<option value="">Select</option>');

                    data.name.forEach(function(item) {
                        dropdown.append(`<option value="${item.id}">${item.formno}</option>`);
                    });
                },
                error: function () {
                    alert('Unable to fetch states. Please try again.');
                }
            });
    });

    $('.contact-table').on('click', function () {
        let licenseId = $('#agg_state').val();
        let agentid = {{ $agent->id }};

        if (licenseId) {
            $.ajax({
                url: "{{ route('get.eagreement.typeproduct') }}",
                type: 'POST',
                data: {
                    licenseId: licenseId,
                    agentid: agentid,
                    _token: '{{ csrf_token() }}'
                },
                success: function (response) {
                    // Populate dropdown
                    $('#typeofinsurance').html(response.options);

                    // Disable already existing options
                    $('#typeofinsurance option').each(function () {
                        const val = $(this).val().trim();
                        if (response.existing.includes(val)) {
                            $(this).prop('disabled', true);
                        } else {
                            $(this).prop('disabled', false);
                        }
                    });

                    // Refresh Select2
                    $('#typeofinsurance').select2();

                    // Reset selection if it was disabled
                    if ($('#typeofinsurance').find(':selected').prop('disabled')) {
                        $('#typeofinsurance').val(null).trigger('change');
                    }
                },
                error: function () {
                    alert('Unable to fetch data. Please try again.');
                }
            });
        } else {
            // Reset if no state selected
            $('#typeofinsurance').html('').select2();
        }
    });

    $('#agg_state').on('change', function () {
    let licenseId = $('#agg_state').val();
    let agentid = {{ $agent->id }};

    if (licenseId) {
        $.ajax({
            url: "{{ route('get.eagreement.typeproduct') }}",
            type: 'POST',
            data: {
                licenseId: licenseId,
                agentid: agentid,
                _token: '{{ csrf_token() }}'
            },
            success: function (response) {
                // Populate dropdown
                $('#typeofinsurance').html(response.options);

                // Disable already existing options
                $('#typeofinsurance option').each(function () {
                    const val = $(this).val().trim();
                    if (response.existing.includes(val)) {
                        $(this).prop('disabled', true);
                    } else {
                        $(this).prop('disabled', false);
                    }
                });

                // Refresh Select2
                $('#typeofinsurance').select2();

                // Reset selection if it was disabled
                if ($('#typeofinsurance').find(':selected').prop('disabled')) {
                    $('#typeofinsurance').val(null).trigger('change');
                }
            },
            error: function () {
                alert('Unable to fetch data. Please try again.');
            }
        });
    } else {
        // Reset if no state selected
        $('#typeofinsurance').html('').select2();
    }
});

$(".agentlicense").click(function () {

var lic = $(this).attr('data-lic');

$('.showagentlic').html(lic);

$('#myModalagentlic').modal('show');

});
$(".agentstatelicense").click(function () {

var state = $(this).attr('data-state');

$('.showagentstatelicense').html(state);

$('#myModalagentstatelicense').modal('show');

});
    

$(".agentlicduedate").click(function () {
    var licData = $(this).attr('data-lic');
    var dateData = $(this).attr('data-date');
    var datesState = $(this).attr('data-state');

    var State = datesState.split(',').map(s => s.trim());
    var licenses = licData.split(',').map(s => s.trim());
    var dates = dateData.split(',').map(s => s.trim());

    var html = `
        <table class="table table-hover table-bordered dataTable no-footer text-left">
            <thead class="table-thead">
                <tr>
                    <th style="text-align: center; width: 20px; border:1px solid #000080;">State</th>
                    <th style="text-align: center; width: 20px; border:1px solid #000080;">License #</th>
                    <th style="text-align: center; width: 80px; border:1px solid #000080;">Expire Date</th>
                </tr>
            </thead>
            <tbody>
    `;

    for (let i = 0; i < State.length; i++) {
        html += `
            <tr>
                <td style="text-align: center; border:1px solid #000080;">${State[i]}</td>
                <td style="text-align: center; border:1px solid #000080;">${licenses[i] || ''}</td>
                <td style="text-align: center; border:1px solid #000080;">${dates[i] || ''}</td>
            </tr>
        `;
    }

    html += `
            </tbody>
        </table>
    `;

    $('.showagentlicduedate').html(html);
    $('#myModalagentlicduedate').modal('show');
});



$(".agentlicfile").click(function () {
    var fileData = $(this).attr('data-file');
    var licData = $(this).attr('data-lic');
    var dateData = $(this).attr('data-date');
    var datesState = $(this).attr('data-state');
    var datEffData = $(this).attr('data-effdate');
    var profession = $(this).attr('data-profession');

    var State = datesState.split(',').map(s => s.trim());
    var dates = dateData.split(',').map(s => s.trim());
    var eff = datEffData.split(',').map(s => s.trim());
    var files = fileData.split(',').map(f => f.trim());
    var licenses = licData.split(',').map(l => l.trim());
    var Pro = profession.split(',').map(l => l.trim());
    var baseUrl = '{{ URL::asset('public/agentfile') }}';

    var html = `
        <table class="table table-hover table-bordered dataTable no-footer text-left">
            <thead class="table-thead">
                <tr>
                    <th style="text-align: center; width: 20px; border:1px solid #000080;">State</th>
                    <th style="text-align: center; width: 80px; border:1px solid #000080;">Type of License</th>
                    <th style="text-align: center; width: 20px; border:1px solid #000080;">License #</th>
                    <th style="text-align: center; width: 20px; border:1px solid #000080;">Effective Date</th>
                    <th style="text-align: center; width: 20px; border:1px solid #000080;">Expire Date</th>
                    <th style="text-align: center; width: 80px; border:1px solid #000080;">File</th>
                </tr>
            </thead>
            <tbody>
    `;

    for (let i = 0; i < State.length; i++) {
        let fileLink = files[i] ? `<a class="btn-action agentlicfile" href="${baseUrl}/${files[i]}" target="_blank">
                                        <i class="fa fa-eye"></i>
                                </a>` : '';
        html += `
            <tr>
                <td style="text-align: center; border:1px solid #000080;">${State[i]}</td>
                <td style="text-align: center; border:1px solid #000080;">${Pro[i] || ''}</td>
                <td style="text-align: center; border:1px solid #000080;">${licenses[i] || ''}</td>
                <td style="text-align: center; border:1px solid #000080;">${dates[i] || ''}</td>
                <td style="text-align: center; border:1px solid #000080;">${eff[i] || ''}</td>
                <td style="text-align: center; border:1px solid #000080;">${fileLink}</td>
            </tr>
        `;
    }

    html += `
            </tbody>
        </table>
    `;

    $('.showagentlicfile').html(html);
    $('#myModalagentlicfile').modal('show');
});

$(document).ready(function () {      
    $('#agreement_name').on('change', function () {

    var formname = $('#agreement_name').val();

    $.ajax({
         url: '{!! URL::to("egetaggdata") !!}', // Laravel route
         type: 'POST',
         data: {
         formname: formname
         },
         headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // Laravel CSRF protection
         },
         success: function (data) {
               
               if (data.doctype == 'content') {

                  $('.modalDescription').html(data.file);
                  
               }

               else {

               }

               $('.previewbtn').on('click', function(e) {
                    e.preventDefault(); // Prevent the default behavior of the link
                    $('.modalDescription').show(); 
                });
               $('#full_page_loader').hide();
         },
         error: function (xhr, status, error) {
            console.error("Error:", error);
         }
      });
   });

   $('#editagreement_name').on('change', function () {

    var formname = $('#editagreement_name').val();

    $.ajax({
         url: '{!! URL::to("egetaggdata") !!}', // Laravel route
         type: 'POST',
         data: {
         formname: formname
         },
         headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // Laravel CSRF protection
         },
         success: function (data) {
               
               if (data.doctype == 'content') {

                  $('.editmodalDescription').html(data.file);
                  $('.editmodalDescription').show(); 
                  
               }

               else {

               }

               $('#full_page_loader').hide();
         },
         error: function (xhr, status, error) {
            console.error("Error:", error);
         }
      });
   });
});

// Assuming jQuery for simplicity in AJAX handling
$('.send_btn').click(function(e) {
    e.preventDefault(); // Prevent default form submission

    // Gather form data
    var formData = new FormData($('#addAgreement')[0]);

    // Send AJAX request
    $.ajax({
        url: '{{ route("esendEmail") }}', // Replace with your email sending route
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        success: function(response) {
            // Handle success, e.g., show confirmation message
            alert('Email sent successfully!');
        },
        error: function(xhr, status, error) {
            // Handle error, e.g., show error message
            console.error('Error:', error);
            alert('Failed to send email. Please try again.');
        }
    });
});    
</script>

<div class="modal fade" id="licenseModal" tabindex="-1" role="dialog" aria-labelledby="licenseModalLabel" aria-hidden="true">
<div class="modal-dialog" role="document">
    <div class="modal-content">
    <div class="modal-header">
        <h5 class="modal-title" id="licenseModalLabel">Agreement / License</h5>
    </div>
    <div class="modal-body">
        Can you please update Agreement / License<br><strong>{{ $agent->agent_id }}</strong>
    </div>
    <div class="modal-footer">
        <button type="button" id="redirectBtn" class="btn btn-primary">OK</button>
    </div>
    </div>
</div>
</div>

<?php if(count($Insurancelicense) == 0): ?>
<script>
$(document).ready(function() {

    if (!sessionStorage.getItem('licenseAlertShownsn123')) {
        $('#licenseModal').modal('show');
        $('#redirectBtn').on('click', function() {
            sessionStorage.setItem('licenseAlertShownsn123', 'true');
            $('#licenseModal').modal('hide');

            window.location.href = "{{ url('employee/emplAgentedit/' . $agent->id . 'edit?tab=6&active=2') }}";
        });
    }
});
</script>
<?php endif; ?>
<div class="modal fade" id="productModal" tabindex="-1" role="dialog" aria-labelledby="productModalLabel" aria-hidden="true">
<div class="modal-dialog" role="document">
    <div class="modal-content">
    <div class="modal-header">
        <h5 class="modal-title" id="productModalLabel">Product</h5>
    </div>
    <div class="modal-body">
        Can you please add product</strong>
    </div>
    <div class="modal-footer">
        <button type="button" id="redirecproBtn" class="btn btn-primary">OK</button>
    </div>
    </div>
</div>
</div>
<?php if(count($Insurancelicense) == 1 && count($cdetailpro) == 0): ?>
<script>
$(document).ready(function() {

    if (!sessionStorage.getItem('productAlertShownsn13')) {
        $('#productModal').modal('show');

        $('#redirecproBtn').on('click', function() {
            // Set flag so alert won't show again
            sessionStorage.setItem('productAlertShownsn13', 'true');

            $('#productModal').modal('hide');

            // Redirect after hiding modal
            window.location.href = "{{ url('employee/emplAgentedit/' . $agent->id . 'edit?tab=11') }}";
        });
    }
});
</script>
<?php endif; ?>

<script>
    document.getElementById('type_of_agreement').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const previewImage = document.getElementById('preview-image');
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImage.src = e.target.result;
                previewImage.style.display = 'block'; // Show the image
            };
            reader.readAsDataURL(file);
        } else {
            previewImage.style.display = 'none'; // Hide the image if no file selected
        }
    });
</script>
<script>
    function myFunctions() {
    var x = document.getElementById("ans3");
    var icon = document.getElementById("toggleAns3");

    if (x.type === "password") {
        x.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    } else {
        x.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
}

function myFunctionss() {
    var x = document.getElementById("ans2");
    var icon = document.getElementById("toggleAns2");

    if (x.type === "password") {
        x.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    } else {
        x.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
}

function myFunctionsss() {
    var x = document.getElementById("ans1");
    var icon = document.getElementById("toggleAns1");

    if (x.type === "password") {
        x.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    } else {
        x.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
}

</script>

<script>
      function getAgent_agreementtinli(id) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type: "post",
            url: "{{ route('empeditAgreement') }}",
            data: {
                id: id
            },
            success: function(data) {
                $('#agrement_id').val(data['returnValue']['id']);
                $('#edittypeagreement').val(data['returnValue']['type']);
                /* $('#editagreement_documents').html(data['returnValue']['agreement_documents']); */
                if (data['returnValue']['agreement_documents']) {
                const licensePath = "{{ asset('storage/agreement_documents') }}/" + data['returnValue']['agreement_documents'];
                $('#preview-imags').attr('src', licensePath).show();
            } else {
                $('#preview-imags').hide();
            }

            let type = data['returnValue']['type'];
            let name = data['returnValue']['agreement_name'];

                $.ajax({
                    url: "{{ route('get.eagreement.name') }}",
                    type: 'POST',
                    data: {
                        type: type,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function (data) {
                        let dropdown = $('#editagreement_name');
                        dropdown.empty(); // clear existing options
                        dropdown.append('<option value="">Select</option>');

                        data.name.forEach(function(item) {
                            let selected = (name == item.id) ? 'selected' : '';
                            dropdown.append(`<option value="${item.id}"  ${selected}>${item.formno}</option>`);
                        });
                    },
                    error: function () {
                        alert('Unable to fetch states. Please try again.');
                    }
                });

            var formname = data['returnValue']['agreement_name'];

            $.ajax({
                url: '{!! URL::to("egetaggdata") !!}', // Laravel route
                type: 'POST',
                data: {
                formname: formname
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // Laravel CSRF protection
                },
                success: function (data) {
                    
                    if (data.doctype == 'content') {

                        $('.editmodalDescription').html(data.file);
                        $('.editmodalDescription').show(); 
                        
                    }

                    else {
                    
                    }

                    $('#full_page_loader').hide();
                },
                error: function (xhr, status, error) {
                    console.error("Error:", error);
                }
            });
            $('#myModalnotesliceditagrement').modal('show');
            }
        });
    }
    function previewImage(event) {
        const input = event.target;
        const preview = document.getElementById('preview-images');
        
        // Ensure a file is selected
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function (e) {
                // Set the image source to the preview element
                preview.src = e.target.result;
            };
            
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
<script>
$(document).ready(function() {
    $('[data-toggle="popover"]').popover({
        trigger: 'click',
        html: true,
        placement: 'top'
    });

    // Close popovers when clicking outside
    $(document).on('click', function (e) {
        $('[data-toggle="popover"]').each(function () {
            if (!$(this).is(e.target) && $(this).has(e.target).length === 0 && $('.popover').has(e.target).length === 0) {
                $(this).popover('hide');
            }
        });
    });
});
</script>
<script>
    function deletesosCerti(certiname, type) {
        var certiname = certiname;
        var type = type;
        var agent_id = "{{$agent->id}}";
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type: "post",
            url: "{{ route('agent.deletesoscerti') }}",
            dataType: "json",
            data: {
                certiname: certiname,
                agent_id: agent_id,
                type: type
            },
            success: function(data) {
                alert('File Deleted Successfully!');
                window.location.href = '{{url("employee/empagent")."/".$agent->id}}/edit?tab=4';
            }
        });
    }
    window.pressedfed_file = function() {
        var b = document.getElementById('sos_certi_one');
        if (b.value == "") {
            tax_fed_file12.innerHTML = "Choose file";
            $("#photo_file1").html('Choose file');
        } else {
            var theSplit = b.value.split('\\');
            $("#photo_file1").html(theSplit[theSplit.length - 1]);
        }
    };
    window.pressedfed_file1 = function() {
        var b = document.getElementById('sos_certi_two');
        if (b.value == "") {
            tax_fed_file12.innerHTML = "Choose file";
            $("#photo_file2").html('Choose file');
        } else {
            var theSplit = b.value.split('\\');
            $("#photo_file2").html(theSplit[theSplit.length - 1]);
        }
    };
    $(document).ready(function() {
        var s5 = $("#stateoldRepresent").select2({
            placeholder: "Slect state",
            tags: true
        });



    });


    $("#stateoldRepresentedit").select2();
    $(document).ready(function() {
        $('#insuranceCompanyNote').on('click', function() {
            $('.NoteTitleLeft').html('{{$agent->agent_id}}');
            $('.NoteTitleRight').html('{{$agent->company_name}}');
            $('#notetype_user').val('Agent / Agency');
            $('#notetype_user').attr('style', 'pointer-events:none');
            $('#notetype_user').attr('readonly', 'readonly');
            $('#noteagentbrokerid').show();
            $('#noteagentagency').val("{{$agent->id}}");
            $('#noteagentagency').attr('style', 'pointer-events:none');
            $('#noteagentagency').attr('readonly', 'readonly');
            $('#moduletoredirect_note').val('agent');
        });
        var table = $('#ContactDataTable').DataTable({
            dom: 'Bfrtip',
            "oLanguage": {
                "sSearch": "Search"
            },
            "columnDefs": [{
                    "searchable": true,
                    "orderable": true,
                    "targets": [1, 2, 3, 4, 5],
                },
                {
                    "searchable": false,
                    "orderable": false,
                    "targets": [0, 6]
                }
            ],
            "order": [
                [1, 'asc']
            ],
            buttons: [

                    {
                        extend: 'excelHtml5',
                        title: 'List of Ratings',
                        text: '<img src="{{ s3_public_url('admincss/img/icon_xlsx.png') }}">',
                        titleAttr: 'Excel',
                        exportOptions: {
                            columns: "thead th:not(.noExport)"
                        }
                    },

                    {
                        extend: 'csvHtml5',
                        title: 'List of Ratings',
                        text: '<img src="{{ s3_public_url('admincss/img/icon_csv.png') }}">',
                        titleAttr: 'CSV',
                        exportOptions: {
                            columns: "thead th:not(.noExport)"
                        }
                    },

                    {
                        extend: 'pdfHtml5',
                        title: 'List of Ratings',
                        text: '<img src="{{ s3_public_url('admincss/img/icon_pdf.png') }}">',
                        titleAttr: 'PDF',
                        exportOptions: {
                            columns: "thead th:not(.noExport)"
                        }
                    },

                    {
                        extend: 'print',
                        text: '<img src="{{ s3_public_url('admincss/img/icon_print.png') }}">',
                        titleAttr: 'Print',
                        exportOptions: {
                            columns: "thead th:not(.noExport)"
                        }
                    }

                ]


        });

        var table = $('#policyDataTable').DataTable({
            dom: 'frtip',
            "oLanguage": {
                "sSearch": "Search"
            },
            "columnDefs": [{
                    "searchable": true,
                    "orderable": true,
                    "targets": [1, 2, 3, 4, 5],
                },
                {
                    "searchable": false,
                    "orderable": false,
                    "targets": [0, 6]
                }
            ],
            "order": [
                [1, 'asc']
            ],
            buttons: [{
                    extend: 'copyHtml5',
                    text: '<img src="{{ asset('/public/admincss/img/icon_copy.png') }}">',
                    titleAttr: 'Copy',
                    exportOptions: {
                        columns: "thead th:not(.noExport)"
                    }
                },
                {
                    extend: 'excelHtml5',
                    text: '<img src="{{ asset('/public/admincss/img/icon_xlsx.png') }}">',
                    titleAttr: 'Excel',
                    exportOptions: {
                        columns: "thead th:not(.noExport)"
                    }
                },
                {
                    extend: 'csvHtml5',
                    text: '<img src="{{ asset('/public/admincss/img/icon_csv.png') }}">',
                    titleAttr: 'CSV',
                    exportOptions: {
                        columns: "thead th:not(.noExport)"
                    }
                },
                {
                    extend: 'pdfHtml5',
                    text: '<img src="{{ asset('/public/admincss/img/icon_pdf.png') }}">',
                    titleAttr: 'PDF',
                    exportOptions: {
                        columns: "thead th:not(.noExport)"
                    }
                },
                {
                    extend: 'print',
                    text: '<img src="{{ asset('/public/admincss/img/icon_print.png') }}">',
                    titleAttr: 'Print',
                    exportOptions: {
                        columns: "thead th:not(.noExport)"
                    }
                }
            ]

        });

        var table = $('#historyDataTable').DataTable({
            dom: 'frtip',
            "oLanguage": {
                "sSearch": "Search"
            },
            "columnDefs": [{
                    "searchable": true,
                    "orderable": true,
                    "targets": [1, 2, 3, 4, 5],
                },
                {
                    "searchable": false,
                    "orderable": false,
                    "targets": [0, 6]
                }
            ],
            "order": [
                [1, 'asc']
            ],
            buttons: [{
                    extend: 'copyHtml5',
                    text: '<img src="{{ asset('/public/admincss/img/icon_copy.png') }}">',
                    titleAttr: 'Copy',
                    exportOptions: {
                        columns: "thead th:not(.noExport)"
                    }
                },
                {
                    extend: 'excelHtml5',
                    text: '<img src="{{ asset('/public/admincss/img/icon_xlsx.png') }}">',
                    titleAttr: 'Excel',
                    exportOptions: {
                        columns: "thead th:not(.noExport)"
                    }
                },
                {
                    extend: 'csvHtml5',
                    text: '<img src="{{ asset('/public/admincss/img/icon_csv.png') }}">',
                    titleAttr: 'CSV',
                    exportOptions: {
                        columns: "thead th:not(.noExport)"
                    }
                },
                {
                    extend: 'pdfHtml5',
                    text: '<img src="{{ asset('/public/admincss/img/icon_pdf.png') }}">',
                    titleAttr: 'PDF',
                    exportOptions: {
                        columns: "thead th:not(.noExport)"
                    }
                },
                {
                    extend: 'print',
                    text: '<img src="{{ asset('/public/admincss/img/icon_print.png') }}">',
                    titleAttr: 'Print',
                    exportOptions: {
                        columns: "thead th:not(.noExport)"
                    }
                }
            ]

        });

       
        
        var table7 = $('#ConversationDataTable').DataTable({
            dom: 'frtip',
            "oLanguage": {
                "sSearch": "Search"
            },
            "columnDefs": [{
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
           
             buttons: [{
                    extend: 'copyHtml5',
                    text: '<img src="{{ asset('/public/admincss/img/icon_copy.png') }}">',
                    titleAttr: 'Copy',
                    exportOptions: {
                        columns: "thead th:not(.noExport)"
                    }
                },
                {
                    extend: 'excelHtml5',
                    text: '<img src="{{ asset('/public/admincss/img/icon_xlsx.png') }}">',
                    titleAttr: 'Excel',
                    exportOptions: {
                        columns: "thead th:not(.noExport)"
                    }
                },
                {
                    extend: 'csvHtml5',
                    text: '<img src="{{ asset('/public/admincss/img/icon_csv.png') }}">',
                    titleAttr: 'CSV',
                    exportOptions: {
                        columns: "thead th:not(.noExport)"
                    }
                },
                {
                    extend: 'pdfHtml5',
                    text: '<img src="{{ asset('/public/admincss/img/icon_pdf.png') }}">',
                    titleAttr: 'PDF',
                    exportOptions: {
                        columns: "thead th:not(.noExport)"
                    }
                },
                {
                    extend: 'print',
                    text: '<img src="{{ asset('/public/admincss/img/icon_print.png') }}">',
                    titleAttr: 'Print',
                    exportOptions: {
                        columns: "thead th:not(.noExport)"
                    }
                }
            ]
        });


        $('input.global_filter').on('keyup click', function() {
            filterGlobal();
        });

        $('input.column_filter').on('keyup click', function() {
            filterColumn($(this).parents('tr').attr('data-column'));
        });

        table.on('order.dt search.dt', function() {
            table.column(0, {
                search: 'applied',
                order: 'applied'
            }).nodes().each(function(cell, i) {
                cell.innerHTML = i + 1;
            });
        }).draw();

        table7.on('order.dt search.dt', function() {
            table7.column(0, {
                search: 'applied',
                order: 'applied'
            }).nodes().each(function(cell, i) {
                cell.innerHTML = i + 1;
            });
        }).draw();

        table8.on('order.dt search.dt', function() {
            table8.column(0, {
                search: 'applied',
                order: 'applied'
            }).nodes().each(function(cell, i) {
                cell.innerHTML = i + 1;
            });
        }).draw();
        table9.on('order.dt search.dt', function() {
            table9.column(0, {
                search: 'applied',
                order: 'applied'
            }).nodes().each(function(cell, i) {
                cell.innerHTML = i + 1;
            });
        }).draw();
        table10.on('order.dt search.dt', function() {
            table10.column(0, {
                search: 'applied',
                order: 'applied'
            }).nodes().each(function(cell, i) {
                cell.innerHTML = i + 1;
            });
        }).draw();




        $('#permenant_note_add').on('click', function() {
            $('#notesrelatedcat').find('option[text="Permenant Note"]').val();
            $('#myModalnotes').modal('show');
        });
        $(document).on('click', '#update_email', function() {
            var email = $('#email').val();
            var old_email = "{{$agent->email}}";
            if (old_email == email) {
                $('#alertss11').modal('show');
            } else {
                $.ajax({
                    type: "post",
                    url: "{{ route('agent.updateemail', $agent->id) }}",
                    dataType: "json",
                    data: {
                        email: email,
                    },
                    success: function(data) {
                        $('#alertss12').modal('show');
                        location.reload();
                    }
                });
            }

        });
        $('#update_email').show();
        if ($('#telephone_type1').val() == 'Office') {
            document.getElementById('ext1').removeAttribute('readonly');
        } else {
            document.getElementById('ext1').readOnly = true;
            $('#ext1').val('');
        }
        if ($('#telephone_type2').val() == 'Office') {
            document.getElementById('ext2').removeAttribute('readonly');
        } else {
            document.getElementById('ext2').readOnly = true;
            $('#ext2').val('');
        }
        $("#myTab").on("click", function(e) {
            //debugger
            //var ref_this = $("ul.tabs li a.active");
            $('#edit_telephone_type1').on('change', function() {
                if ($('#edit_telephone_type1').val() == 'Office') {
                    document.getElementById('edit_ext1').removeAttribute('readonly');
                } else {
                    document.getElementById('edit_ext1').readOnly = true;
                    $('#edit_ext1').val('');
                }
            });
            $('#edit_telephone_type2').on('change', function() {
                if ($('#edit_telephone_type2').val() == 'Office') {
                    document.getElementById('edit_ext2').removeAttribute('readonly');
                } else {
                    document.getElementById('edit_ext2').readOnly = true;
                    $('#edit_ext2').val('');
                }
            });
            var target = $(e.target).attr("href");
            if (target == '#1')
                $('#update_email').show();
            else
                $('#update_email').hide();

        });
        $(document).on('change', '#typeofservice', function() {
            //console.log('htm');
            var id = $(this).val();
            $.get('{!!URL::to(' / faderal ')!!}?id=' + id, function(data) {


                //$('#typeofcorp').empty();
                $('#typeofcorp1').empty();
                $('#due_date').empty();
                $('#type_form').empty();
                $('#due_date1').empty();
                $('#type_form1').empty();
                $('#fedral_state').empty();
                $('#typeofcorp_effect_2').empty();
                $('#frequency_due_date').empty();
                $('#extension_due_date').empty();
                $('#extension_due_date1').empty();
                $('#shortname').empty();
                $.each(data, function(index, subcatobj) {
                    var date = <?php echo -date('Y'); ?>;
                    var dd = subcatobj.due_date + date;
                    var exdate = subcatobj.extension_due_date + date;
                    var dd1 = subcatobj.due_date1 + date;
                    var dd2 = subcatobj.ext_due_date1 + date;
                    //alert(subcatobj.shortname);
                    //$('#typeofcorp').val(subcatobj.authority_name); 
                    $('#typeofcorp1').append('<option value="' + subcatobj.type + '">' + subcatobj.type + '</option>');
                    $('#type_form').append('<option value="' + subcatobj.telephone + '">' + subcatobj.telephone + '</option>');
                    $('#due_date').val(subcatobj.address);
                    $('#due_date1').val(subcatobj.address);
                    $('#frequency_due_date').val(subcatobj.address);
                    $('#form_authority').val(subcatobj.zip);
                    $('#typeofcorp_effect_2').val(dd);
                    $('#fedral_state').val(subcatobj.state1);
                    $('#type_form1').val(subcatobj.form1);
                    $('#due_date').val(dd1);
                    $('#extension_due_date').val(exdate);
                    $('#shortname').val(subcatobj.shortname);
                    $('#extension_due_date1').val(dd2);
                })
            });
        });
    });
</script>
<script type="text/javascript">
    function filterGlobal() {
        $('#example').DataTable().search(
            $('#global_filter').val(),
            $('#global_regex').prop('checked'),
            $('#global_smart').prop('checked')
        ).draw();
    }

    function filterColumn(i) {
        $('#example').DataTable().column(i).search(
            $('#col' + i + '_filter').val(),
            $('#col' + i + '_regex').prop('checked'),
            $('#col' + i + '_smart').prop('checked')
        ).draw();
    }

    function isNumberKey(evt) {
        var charCode = (evt.which) ? evt.which : evt.keyCode
        if (charCode > 31 && (charCode < 48 || charCode > 57))
            return false;
        return true;
    }

    function getContact(id) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type: "post",
            url: "{{ route('empeditAgentContactInfo') }}",
            data: {
                id: id
            },
            success: function(data) {
                // Set checkbox states based on data values
            $('#billingcityedit').prop('checked', data['billingcity'] == 1);
            $('#billingtelephoneedit').prop('checked', data['billingtelephone'] == 1);
            $('#billingemailedit').prop('checked', data['billingemail'] == 1);
            $('#billingcontactedit').prop('checked', data['billingcontact'] == 1);

           


                $('#edit_typename').val(data['nametype']);
                $('#edit_fname').val(data['fname']);
                $('#edit_mname').val(data['mname']);
                $('#edit_lname').val(data['lname']);
                $('#edit_address1').val(data['address1']);
                $('#edit_address2').val(data['address2']);
                $('#edit_countries_states1').val(data['country']);
                if (data['country'] == 'USA') {
                    $("#edit_telephone1").mask("(999) 999-9999");
                    $("#edit_telephone2").mask("(999) 999-9999");
                    $("#edit_fax").mask("(999) 999-9999");
                    $("#edit_zip").mask("99999");
                } else {
                    $("#edit_telephone1").mask("99999 99999");
                    $("#edit_telephone2").mask("99999 99999");
                    $("#edit_fax").mask("99999 99999");
                    $("#edit_zip").mask("999999");
                }
                $('#edit_city').val(data['city']);
                $('#edit_state').val(data['state']);
                $('#edit_zip').val(data['zip']);
                $('#edit_telephone1').val(data['telephone1']);
                $('#edit_telephone_type1').val(data['telephone1_type']);
                $('#edit_ext1').val(data['ext1']);
                if (data['telephone1_type'] == 'Office') {
                    $('#edit_ext1').removeAttr('readonly');
                } else {
                    $('#edit_ext1').attr('readonly', 'readonly');
                    $('#edit_ext1').val('');
                }
                if (data['telephone2_type'] == 'Office') {
                    $('#edit_ext2').removeAttr('readonly');
                } else {
                    $('#edit_ext2').attr('readonly', 'readonly');
                    $('#edit_ext2').val('');
                }
                $('#edit_telephone2').val(data['telephone2']);
                $('#edit_telephone_type2').val(data['telephone2_type']);
                $('#edit_ext2').val(data['ext2']);
                $('#edit_fax').val(data['fax']);
                $('#edit_email').val(data['email']);
                $('#editcontactid').val(data['id']);
                $('#editContact').modal('show');

                 // Trigger the corresponding functions based on the checkbox state
            if (data['billingcity'] == 1) Fillcityedit(document.getElementById('billingcityedit'));
            if (data['billingtelephone'] == 1) Filltelephoneedit(document.getElementById('billingtelephoneedit'));
            if (data['billingemail'] == 1) Fillemailedit(document.getElementById('billingemailedit'));
            if (data['billingcontact'] == 1) Fillcontactedit(document.getElementById('billingcontactedit'));
            }
        });
    }

    function checkemail1() {
        var email = document.getElementById("email").value;
        //alert(client_id);
        if (email) {
            $.ajax({
                type: 'get',
                url: '{!!URL::to(' / getemail ')!!}',
                data: {
                    email: email,
                },
                success: function(response) {
                    $('#email_status1').html(response);
                    if (response == "OK") {
                        return true;
                    } else {
                        return false;
                    }
                }
            });
        } else {
            $('#email_status1').html("");
            return false;
        }
    }

    function checkall1() {
        var emailhtml = document.getElementById("email_status1").innerHTML;
        if ((emailhtml) == "OK") {
            return true;
        } else {
            return false;
        }
    }
</script>


<script>
    var basic_country = "{{$agent->basic_country}}";
    if (basic_country == 'USA') {
        $("#basic_telephone1").mask("(999) 999-9999");
        $("#basic_telephone2").mask("(999) 999-9999");
        $("#basic_fax").mask("(999) 999-9999");
        $("#basic_zip").mask("99999");
    } else {
        $("#basic_telephone1").mask("99999 99999");
        $("#basic_telephone2").mask("99999 99999");
        $("#basic_fax").mask("99999 99999");
        $("#basic_zip").mask("999999");
    }

    $("#fax").mask("(999) 999-9999");
    $("#telephone1").mask("(999) 999-9999");
    $("#telephone2").mask("(999) 999-9999");
    $(".ext").mask("99999");
    $("#zip").mask("99999");
    $("#mobile_no").mask("(999) 999-9999");
    $("#federal_id").mask("99-9999999");
</script>

<script>
    var dat2 = $('#basic_ext1').val();
    $('#basic_telephone_type1').on('change', function() {
        if (this.value == 'Office') {
            document.getElementById('basic_ext1').removeAttribute('readonly');
            $('#basic_ext1').val();
        } else {
            document.getElementById('basic_ext1').readOnly = true;
            $('#basic_ext1').val('');
        }
    })
</script>
<script>
    var dat2 = $('#basic_ext2').val();
    $('#basic_telephone_type2').on('change', function() {
        if (this.value == 'Office') {
            document.getElementById('basic_ext2').removeAttribute('readonly');
            $('#basic_ext2').val();
        } else {
            document.getElementById('basic_ext2').readOnly = true;
            $('#basic_ext2').val('');
        }
    })
</script>

<script>
    var dat2 = $('#ext1').val();
    $('#telephone_type1').on('change', function() {
        if (this.value == 'Office') {
            document.getElementById('ext1').removeAttribute('readonly');
            // $('#ext1').val();
        } else {
            document.getElementById('ext1').readOnly = true;
            $('#ext1').val('');
        }
    });
    $('#edit_telephone_type1').on('change', function() {
        if (this.value == 'Office') {
            document.getElementById('edit_ext1').removeAttribute('readonly');
        } else {
            document.getElementById('edit_ext1').readOnly = true;
            $('#edit_ext1').val('');
        }
    });
</script>
<script>
    var dat2 = $('#ext2').val();
    $('#telephone_type2').on('change', function() {
        if (this.value == 'Office') {
            document.getElementById('ext2').removeAttribute('readonly');
            $('#ext2').val();
        } else {
            document.getElementById('ext2').readOnly = true;
            $('#ext2').val('');
        }
    });
    $('#edit_telephone_type2').on('change', function() {
        if (this.value == 'Office') {
            document.getElementById('edit_ext2').removeAttribute('readonly');
        } else {
            document.getElementById('edit_ext2').readOnly = true;
            $('#edit_ext2').val('');
        }
    });
</script>


<script>
    function show1() {
        document.getElementById('div1').style.display = 'none';
        document.getElementById('div2').style.display = 'block';
    }

    function show2() {
        document.getElementById('div1').style.display = 'block';
        document.getElementById('div2').style.display = 'none';
    }
</script>

<script>
    $(document).on("change", "#basic_state", function() {
        $var = $(this).val();
        $('#state_of_formation').val($var);
        $('#fedral_state').val($var);
    });
</script>


<script>
    $(function() {
        $(".effective_date").datepicker();
    });
</script>

<script>
    $(document).ready(function() {
        var id = $(".countryId").val();
        if (id == 'USA') {
            $("#basic_telephone1").mask("(999)-999-9999");
            $("#basic_telephone2").mask("(999)-999-9999");
            $("#basic_fax").mask("(999)-999-9999");
            $("#basic_zip").mask("99999");
        } else if (id == 'IND') {
            $("#basic_telephone1").mask("99999 99999");
            $("#basic_telephone2").mask("99999 99999");
            $("#basic_fax").mask("99999 99999");
            $("#basic_zip").mask("999999");
        }
        $(document).on('change', '.countryId', function() {
            var id = $(this).val();
            if (id == 'USA') {
                $("#basic_telephone1").mask("(999)-999-9999");
                $("#basic_telephone2").mask("(999)-999-9999");
                $("#basic_fax").mask("(999)-999-9999");
                $("#basic_zip").mask("99999");
            } else if (id == 'IND') {
                $("#basic_telephone1").mask("99999 99999");
                $("#basic_telephone2").mask("99999 99999");
                $("#basic_fax").mask("999 999 9999");
                $("#basic_zip").mask("999999");
            }
        });
        $(document).on('change', '.countryId1', function() {
            var id = $(this).val();
            if (id == 'USA') {
                $("#telephone1").mask("(999)-999-9999");
                $("#telephone2").mask("(999)-999-9999");
                $("#fax").mask("(999)-999-9999");
                $("#zip").mask("99999");
            } else if (id == 'IND') {
                $("#telephone1").mask("99999 99999");
                $("#telephone2").mask("99999 99999");
                $("#fax").mask("999 999 9999");
                $("#zip").mask("999999");
            }
        });
        $(document).on('change', '#edit_countries_states1', function() {
            var id = $(this).val();
            if (id == 'USA') {
                $("#edit_telephone1").mask("(999)-999-9999");
                $("#edit_telephone2").mask("(999)-999-9999");
                $("#edit_fax").mask("(999)-999-9999");
                $("#edit_zip").mask("99999");
            } else if (id == 'IND') {
                $("#edit_telephone1").mask("99999 99999");
                $("#edit_telephone2").mask("99999 99999");
                $("#edit_fax").mask("999 999 9999");
                $("#edit_zip").mask("999999");
            }
        });
        $(document).on('change', '#basic_country', function() {
            var id = $(this).val();
            if (id == 'USA') {
                $("#basic_telephone1").mask("(999)-999-9999");
                $("#basic_telephone2").mask("(999)-999-9999");
                $("#basic_fax").mask("(999)-999-9999");
                $("#basic_zip").mask("99999");
            } else if (id == 'IND') {
                $("#basic_telephone1").mask("99999 99999");
                $("#basic_telephone2").mask("99999 99999");
                $("#basic_fax").mask("999 999 9999");
                $("#basic_zip").mask("999999");
            }
        });
        
        $('.openBtn').on('click', function() {

            //console.log('htm');
            var num = $(this).attr("num"); //alert(num);
            //alert(num);
            $.get('{!!URL::to(' / getimage ')!!}?id=' + num, function(data) { // alert();
                if (data == "") {


                    if (num === 'SOS Certificate') {
                        $('.col2').html('Certificate of Corporation');
                    } else if (num === 'SOS-AOI') {
                        $('.col2').html('Articles of Incorporation');
                    } else {
                        $('.col2').html('License');
                    }
                    $('#myModal2').modal({
                        show: true
                    }); // alert('File Not Uploaded');  
                } else {

                    $.each(data, function(index, subcatobj) { //alert();
                        if (num === subcatobj.upload_name) {
                            if (subcatobj.upload_name === 'SOS Certificate') {
                                $('.col1').html('Certificate of Corporation');
                            } else if (subcatobj.upload_name === 'SOS-AOI') {
                                $('.col1').html('Articles of Incorporation');
                            } else {
                                $('.col1').html('License');
                            }
                            $('#myModal').modal({
                                show: true
                            });
                            $('#viewmodel').html('<embed src="{{ asset('public/adminupload') }}/' + subcatobj.upload + '" width="100%" height="300px">');
                        } else {
                            //alert();
                        }
                    });
                }
            });
        });
    });
</script>

<script>
    function FillPhical(f) {
        if (f.billingphical.checked == true) {
            // $('#selectphicaladdress').hide();
            //$('#selectphicaladdressshow').show();

            f.physical_1.value = f.basic_address1.value;
            f.physical_2.value = f.basic_address2.value;
            f.physical_city.value = f.basic_city.value;
            f.physical_zip.value = f.basic_zip.value;
            f.physical_state.value = f.basic_state.value;
            f.physical_county.value = f.basic_country.value;


            $('#physical_1').attr('readonly', true);
            $('#physical_2').attr('readonly', true);
            $('#physical_city').attr('readonly', true);
            $('#physical_zip').attr('readonly', true);
            $('#physical_state').attr('readonly', true);
            $('#physical_county').attr('readonly', true);
            $('#physical_state').attr('style', 'pointer-events:none;appearance:none;');
        } else {
            f.physical_1.value = '';
            f.physical_2.value = '';
            f.physical_city.value = '';
            f.physical_zip.value = '';
            f.physical_state.value = '';
            f.physical_county.value = '';
            $('#physical_1').removeAttr('readonly');
            $('#physical_2').removeAttr('readonly');
            $('#physical_city').removeAttr('readonly');
            $('#physical_zip').removeAttr('readonly');
            $('#physical_state').removeAttr('readonly');
            $('#physical_county').removeAttr('readonly');
            $('#physical_state').removeAttr('style');
        }

    }

    function FillPhical1(f) {
        if (f.billingphical.checked == true) {
            f.physical_1.value = f.basic_address1.value;
            f.physical_2.value = f.basic_address2.value;
            f.physical_city.value = f.basic_city.value;
            f.physical_zip.value = f.basic_zip.value;
            f.physical_state.value = f.basic_state.value;
            f.physical_county.value = f.physical_county.value;

        }
    }
</script>
<script>
    function Fillcontactadd(f) {


        if (f.billingcontact.checked == true) {
            var address1 = $('#basic_address1').val();
            var address2 = $('#basic_address2').val();
            // alert(address1);
            //f.address1.value = p.basic_address1.value;
            // f.address2.value = p.basic_address2.value;
            $('#address1').val(address1);
            $('#address2').val(address2);
            $('#address1').attr('readonly', true);
            $('#address2').attr('readonly', true);

        } else {
            f.address1.value = '';
            f.address2.value = '';

            $('#address1').removeAttr('readonly');
            $('#address2').removeAttr('readonly');

        }

    }

    function FillPhical1(f) {
        if (f.billingcontact.checked == true) {
            f.address1.value = f.basic_address1.value;
            f.address2.value = f.basic_address2.value;


        }
    }
</script>
<script>
    function Filltelephone(f) {

        if (f.billingtelephone.checked == true) {

            var telephone1 = $('#basic_telephone1').val();
            var telephone2 = $('#basic_telephone2').val();
            var telephone_type1 = $('#basic_telephone_type1').val();
            var telephone_type2 = $('#basic_telephone_type2').val();
            var ext1 = $('#basic_ext1').val();
            var ext2 = $('#basic_ext2').val();
            // $('#selectphicaladdress').hide();
            //$('#selectphicaladdressshow').show();
            $('#telephone1').val(telephone1);
            $('#telephone2').val(telephone2);
            $('#telephone_type1').val(telephone_type1);
            $('#telephone_type2').val(telephone_type2);
            $('#ext1').val(ext1);
            $('#ext2').val(ext2);




            $('#telephone1').attr('readonly', true);
            $('#telephone2').attr('readonly', true);
            $('#telephone_type1').attr('readonly', true);
            $('#telephone_type2').attr('readonly', true);
            $('#ext1').attr('readonly', true);
            $('#ext2').attr('readonly', true);

        } else {
            f.telephone1.value = '';
            f.telephone2.value = '';
            f.telephone_type1.value = '';
            f.telephone_type2.value = '';
            f.ext1.value = '';
            f.ext2.value = '';

            $('#telephone1').removeAttr('readonly');
            $('#telephone2').removeAttr('readonly');
            $('#telephone_type1').removeAttr('readonly');
            $('#telephone_type2').removeAttr('readonly');
            $('#ext1').removeAttr('readonly');
            $('#ext2').removeAttr('readonly');

        }

    }

    function FillPhical1(f) {
        if (f.billingphical.checked == true) {
            f.physical_1.value = f.basic_address1.value;
            f.physical_2.value = f.basic_address2.value;


        }
    }
</script>
<script>
    function Fillcity(f) {

        if (f.billingcity.checked == true) {

            var city = $('#basic_city').val();
            var state = $('#basic_state').val();
            var zip = $('#basic_zip').val();

            // $('#selectphicaladdress').hide();
            //$('#selectphicaladdressshow').show();
            $('#city').val(city);
            $('#state').val(state);
            $('#zip').val(zip);





            $('#city').attr('readonly', true);
            $('#state').attr('readonly', true);
            $('#zip').attr('readonly', true);


        } else {
            f.city.value = '';
            f.state.value = '';
            f.zip.value = '';


            $('#city').removeAttr('readonly');
            $('#state').removeAttr('readonly');
            $('#zip').removeAttr('readonly');


        }

    }

    function FillPhical1(f) {
        if (f.billingphical.checked == true) {
            f.physical_1.value = f.basic_address1.value;
            f.physical_2.value = f.basic_address2.value;


        }
    }
</script>
<script>
    function Fillemail(f) {

        if (f.billingemail.checked == true) {

            var email = $('#basic_email').val();
            $('#email').val(email);

            $('#email').attr('readonly', true);



        } else {
            f.email.value = '';
            $('#email').removeAttr('readonly');



        }

    }

    function FillPhical1(f) {
        if (f.billingphical.checked == true) {
            f.physical_1.value = f.basic_address1.value;
            f.physical_2.value = f.basic_address2.value;


        }
    }
</script>

<script>
    function FillFax(f) {
        if (f.billingfax.checked == true) {
            f.fax.value = f.basic_fax.value;
        } else {
            f.fax.value = '';
        }
    }
</script>

<script>
    $(document).on('change', '#physical_county', function() {
            var selectedCounty = $(this).val();
            if (selectedCounty) {
            $.ajax({
                url: "{{ route('empget.county.codes') }}",
                type: "POST",
                data: {
                    county: selectedCounty,
                    _token: "{{ csrf_token() }}"
                },
                success: function (response) {
                    $('#physical_county_no').val(response.countycode); // Update the county code input
                },
                error: function () {
                    alert('Failed to fetch county code');
                }
            });
        } else {
            $('#physical_county_no').val(''); // Clear the input if no county is selected
        }
    });

    $(document).on('change', '#business_license', function() {
            var selectedCounty = $(this).val();
            if (selectedCounty) {
            $.ajax({
                url: "{{ route('empget.county.code') }}",
                type: "POST",
                data: {
                    county: selectedCounty,
                    _token: "{{ csrf_token() }}"
                },
                success: function (response) {
                    $('#business_license1').val(response.countycode); // Update the county code input
                },
                error: function () {
                    alert('Failed to fetch county code');
                }
            });
        } else {
            $('#business_license1').val(''); // Clear the input if no county is selected
        }
    });
    </script>

<script>
function deleteCertificate(agentId, certType) {
    if (confirm('Are you sure you want to delete this certificate?')) {
        
        fetch(`{{ route('employee.empdeleteProfileCertis', ['agent' => ':agent']) }}`.replace(':agent', agentId), 
        
        {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ certificate: certType })
        })
        .then(response => {
            if (response.ok) {
                alert('Certificate deleted successfully');
                location.reload();
            } else {
                alert('Failed to delete certificate');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Something went wrong.');
        });
    }
}
</script>

<!-- <script>
    $(document).ready(function() {
        var selectedCountry = $("#fedral_state option:selected").val(); //alert(selectedCountry);
        var id = $('#physical_county').val(); // alert(id);
        $.get('{!!URL::to('
            employee / employeegetcountycod ')!!}?id=' + id,
            function(data) {
                $('#physical_county_no').empty();
                $.each(data, function(index, subcatobj) {
                    $('#physical_county_no').val(subcatobj.countycode);
                })

            });
        $(document).on('click', '.toggle-password', function() {
            $(this).toggleClass("fa-eye fa-eye-slash");
            var input = $($(this).attr('toggle'));
            input.attr('type') === 'password' ? input.attr('type', 'text') : input.attr('type',
                'password')
        });
        $(document).on('change', '#physical_county', function() {

            var selectedCountry = $("#fedral_state option:selected").val(); //alert(selectedCountry);
            var id = $(this).val(); // alert(id);
            $.get('{!!URL::to('
                employee / employeegetcountycod ')!!}?id=' + id,
                function(data) {
                    $('#physical_county_no').empty();
                    $.each(data, function(index, subcatobj) {

                        $('#physical_county_no').val(subcatobj.countycode);
                    })

                });
        });
    });
</script> -->
<script>
    $(document).ready(function() {

        $("select#status").change(function() {

            var selectedCountry = $(this).children("option:selected").val();

            var color = $("option:selected", this).attr("class");
            // alert(color);
            $("#status").attr("class", "form-control " + color);

        });

    });
</script>

<script>
    function FillBilling(f) {
        var vv = $("#agent_fname1").val();
        var vv1 = $("#agent_mname1").val();
        var vv2 = $("#agent_lname1").val();
        var vv3 = $("#agent_position11").val();
        var vv4 = $("#agent_per11").val();
        var vv5 = $("#effective_date").val(); //alert(vv4)
        var k = $("#agent1").val();
        var k1 = $("#agent2").val();
        var k2 = $("#agent3").val();
        var k3 = $("#agent4").val();
        var k4 = $("#agent5").val();
        var k5 = $("#agent6").val();
        //alert(vv);
        if (f.billingtoo.checked == true) {
            f.agent_fname2.value = f.agent_fname.value;
            f.agent_mname2.value = f.agent_mname.value;
            f.agent_lname2.value = f.agent_lname.value;
            if (vv3 == 'Agent' || k3 == 'Agent') {
                $("#agent_fname1").val(k);
                $("#agent_mname1").val(k1);
                $("#agent_lname1").val(k2);
                $("#agent_position11").val(k3);
                $("#agent_per11").val(k4);
                $("#effective_date").val(k5);
                $("#agent_position11").append("<option selected value='Agent'>Agent</option>");
                $('#input_fields_wrap_2').css('background', '#438bd6').css('padding', '10px 0 1px 0').css('height', '75px');
            } else {
                $("#agent_position").empty();
                $("#agent_position").append("<option value=''>Position</option><option  @if(empty($agent->agent_position)) Selected @else disabled  @endif value='Agent'>Agent</option><option value='CEO' @if(empty($ceo->agent_position)) @else  disabled @endif  @if(empty($sec->agent_position)) @else  disabled @endif>CEO</option><option value='CFO' @if(empty($cfo->agent_position)) @else   disabled @endif  @if(empty($sec->agent_position)) @else  disabled @endif>CFO</option><option value='Secretary' @if(empty($sece->agent_position)) @else  disabled @endif  @if(empty($sec->agent_position)) @else  disabled @endif>Secretary</option><option value='Sec' @if(empty($sec->agent_position)) @else  disabled @endif @if((empty($sece->agent_position) && empty($cfo->agent_position) && empty($ceo->agent_position))) @else disabled @endif>CEO / CFO / Sec.</option>");
                $('.input_fields_wrap_1').css('background', '#438bd6').css('padding', '10px 0 1px 0').css('height', '75px');
            }
        } else { //alert(f.agent_fname1.value);
            f.agent_fname2.value = '';
            f.agent_mname2.value = '';
            f.agent_lname2.value = '';
            if (vv3 == 'Agent' || k3 == 'Agent') {
                $("#agent1").val(vv);
                $("#agent2").val(vv1);
                $("#agent3").val(vv2);
                $("#agent4").val(vv3);
                $("#agent5").val(vv4);
                $("#agent6").val(vv5);
                $("#agent_position11").empty();
                $("#agent_fname1").val('');
                $("#agent_per11").val('');
                $("#agent_mname1").val('');
                $("#agent_lname1").val('');
                $("#effective_date").val('');
                $('#input_fields_wrap_2').css('background', 'transparent').css('padding', '0');
            }
            $("#agent_position").empty();
            $("#agent_position").append("<option value=''>Position</option><option value='Agent'  @if(empty($agent->agent_position))  @else disabled   @endif>Agent</option><option value='CEO' @if(empty($sec->agent_position))  @else disabled @endif @if(empty($ceo->agent_position))  @else disabled   @endif >CEO</option><option value='CFO' @if(empty($sec->agent_position))  @else disabled @endif @if(empty($cfo->agent_position))  @else disabled   @endif>CFO</option><option value='Secretary' @if(empty($secetary->agent_position))  @else disabled   @endif @if(empty($sec->agent_position))  @else disabled @endif>Secretary</option><option @if(empty($sec->agent_position))  @else disabled @endif value='Sec'   @if((empty($sece->agent_position) && empty($cfo->agent_position) && empty($ceo->agent_position))) @else disabled @endif>CEO / CFO / Sec.</option>");
            $('.input_fields_wrap_1').css('background', 'transparent').css('padding', '0');
        }
    }
</script>

<script type="text/javascript">
    $(function() {
        $("#type_form3").change(function() {

        });
    });
</script>

<script>
    $(document).ready(function() {
        $('#AgentNote').on('click', function() {
            $('.NoteTitleLeft').html('{{$agent->agent_id}}');
            $('.NoteTitleRight').html('{{$agent->fname}} {{$agent->mname}} {{$agent->lname}}');
            $('#notetype_user').val('Agent/Agency');
            $('#notetype_user').attr('style', 'pointer-events:none;appearance:none;');
            $('#notetype_user').attr('readonly', 'readonly');
            $('#noteagentbrokerid').show();
            $('#noteagentagency').val("{{$agent->id}}");
            $('#noteagentagency').attr('style', 'pointer-events:none;appearance:none;');
            $('#noteagentagency').attr('readonly', 'readonly');
            $('#moduletoredirect_note').val('agent');
        });

        $('#AgentNotelic').on('click', function() {
            $('.NoteTitleLeft').html('{{$agent->agent_id}}');
            $('.NoteTitleRight').html('{{$agent->fname}} {{$agent->mname}} {{$agent->lname}}');
            $('#notetype_user').val('Agent/Agency');
            $('#notetype_user').attr('style', 'pointer-events:none;appearance:none;');
            $('#notetype_user').attr('readonly', 'readonly');
            $('#noteagentbrokerid').show();
            $('#noteagentagency').val("{{$agent->id}}");
            $('#noteagentagency').attr('style', 'pointer-events:none;appearance:none;');
            $('#noteagentagency').attr('readonly', 'readonly');
            $('#moduletoredirect_note').val('agent');
        });


        $(document).on('change', '#type_form3', function() {
            var selectedCountry = $('#company_state').val();
            var physical_county = $('#physical_county').val();
            var physical_city = $('#physical_city').val(); //alert(physical_city);
            // alert(selectedCountry);
            var id = $(this).val();
            var selectedText = $('#fedral_state_1').val() //$(this).find("#fedral_state_1").text();
            if (id == 'County') {
                var val = $('#physical_county_no').val();
                var val1 = $('#physical_county').val();
                $('#business_license1').val(val);
                $('#business_license').val(val1);
                $("#county-change").show();
                $("#county-change1").show();
                $("#city-change").hide();
                $("#city-change1").hide();
            } else if (id == 'City') {
                var val2 = $('#physical_city').val();
                $('#business_license1').val('');
                $('#business_license').val(val2);
                $("#county-change").hide();
                $("#county-change1").hide();
                $("#city-change").show();
                $("#city-change1").show();
            } else {
                $("#county-change").show();
            }
            $.get('{!!URL::to('getcount')!!}?id=' + id + '&state=' + selectedCountry,
                function(data) {
                    $('#business_license2').empty();
                    $('#business_license2').append('<option value="">Select</option>');
                    if (physical_city) {
                        $('#business_license3').val(physical_city);
                        $('#business_license2').hide();
                        $('#business_license3').show();
                    }

                    $.each(data, function(index, subcatobj) {

                        if (subcatobj.county == physical_county) {

                            $('#business_license3').hide();
                            $('#business_license2').show();
                            $('#business_license2').append('<option value="' + physical_county + '" selected>' + physical_county + '</option>');
                        } else {
                            $('#business_license2').append('<option value="' + subcatobj.county + '">' + subcatobj.county + '</option>');
                        }


                    })

                });
        });
    });
</script>
<script>
    $(document).on("change", ".numeric1", function() {

        var sum = 0;
        $(".numeric1").each(function() {
            sum += +$(this).val().replace("%", "");
            var num = parseFloat($(this).val());
            $(this).val(num.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ","));
            if ($(this).val() == 'NaN%') {
                $(this).val('0.00');
            }
        });
        if (sum > 100) {
            $(".total").val(sum.toFixed(2));
            $('.btn-primary1').addClass("disabled");
        } else if (sum < 100) {
            $(".total").val(sum.toFixed(2));
            $('.btn-primary1').addClass("disabled");
        } else if (sum = 100) {
            $(".total").val(sum.toFixed(2));
            $('.btn-primary1').removeClass("disabled");
        } else {
            $(".total").val(sum.toFixed(2));
            $('.btn-primary1').removeClass("disabled");
        }
    });
</script>

<script>
    function FillBilling(f) {
        var vv = $("#agent_fname1").val();
        var vv1 = $("#agent_mname1").val();
        var vv2 = $("#agent_lname1").val();
        var vv3 = $("#agent_position11").val();
        var vv4 = $("#agent_per11").val();
        var vv5 = $("#effective_date").val(); //alert(vv4)
        var k = $("#agent1").val();
        var k1 = $("#agent2").val();
        var k2 = $("#agent3").val();
        var k3 = $("#agent4").val();
        var k4 = $("#agent5").val();
        var k5 = $("#agent6").val();
        //alert(vv);
        if (f.billingtoo.checked == true) {
            f.agent_fname2.value = f.agent_fname.value;
            f.agent_mname2.value = f.agent_mname.value;
            f.agent_lname2.value = f.agent_lname.value;
            if (vv3 == 'Agent' || k3 == 'Agent') {
                $("#agent_fname1").val(k);
                $("#agent_mname1").val(k1);
                $("#agent_lname1").val(k2);
                $("#agent_position11").val(k3);
                $("#agent_per11").val(k4);
                $("#effective_date").val(k5);
                $("#agent_position11").append("<option selected value='Agent'>Agent</option>");
                $('#input_fields_wrap_2').css('background', 'transparent').css('padding', '10px 0 1px 0').css('height', '75px');
            } else {
                $("#agent_position").empty();
                $("#agent_position").append("<option value=''>Position</option><option  @if(empty($agent->agent_position)) Selected @else disabled  @endif value='Agent'>Agent</option><option value='CEO' @if(empty($ceo->agent_position)) @else  disabled @endif  @if(empty($sec->agent_position)) @else  disabled @endif>CEO</option><option value='CFO' @if(empty($cfo->agent_position)) @else   disabled @endif  @if(empty($sec->agent_position)) @else  disabled @endif>CFO</option><option value='Secretary' @if(empty($sece->agent_position)) @else  disabled @endif  @if(empty($sec->agent_position)) @else  disabled @endif>Secretary</option><option value='Sec' @if(empty($sec->agent_position)) @else  disabled @endif @if((empty($sece->agent_position) && empty($cfo->agent_position) && empty($ceo->agent_position))) @else disabled @endif>CEO / CFO / Sec.</option>");
                $('.input_fields_wrap_1').css('background', 'transparent').css('padding', '10px 0 1px 0').css('height', '75px');
            }
        } else { //alert(f.agent_fname1.value);
            f.agent_fname2.value = '';
            f.agent_mname2.value = '';
            f.agent_lname2.value = '';
            if (vv3 == 'Agent' || k3 == 'Agent') {
                $("#agent1").val(vv);
                $("#agent2").val(vv1);
                $("#agent3").val(vv2);
                $("#agent4").val(vv3);
                $("#agent5").val(vv4);
                $("#agent6").val(vv5);
                $("#agent_position11").empty();
                $("#agent_fname1").val('');
                $("#agent_per11").val('');
                $("#agent_mname1").val('');
                $("#agent_lname1").val('');
                $("#effective_date").val('');
                $('#input_fields_wrap_2').css('background', 'transparent').css('padding', '0');
            }
            $("#agent_position").empty();
            $("#agent_position").append("<option value=''>Position</option><option value='Agent'  @if(empty($agent->agent_position))  @else disabled   @endif>Agent</option><option value='CEO' @if(empty($sec->agent_position))  @else disabled @endif @if(empty($ceo->agent_position))  @else disabled   @endif >CEO</option><option value='CFO' @if(empty($sec->agent_position))  @else disabled @endif @if(empty($cfo->agent_position))  @else disabled   @endif>CFO</option><option value='Secretary' @if(empty($secetary->agent_position))  @else disabled   @endif @if(empty($sec->agent_position))  @else disabled @endif>Secretary</option><option @if(empty($sec->agent_position))  @else disabled @endif value='Sec'   @if((empty($sece->agent_position) && empty($cfo->agent_position) && empty($ceo->agent_position))) @else disabled @endif>CEO / CFO / Sec.</option>");
            $('.input_fields_wrap_1').css('background', 'transparent').css('padding', '0');
        }
    }
</script>
<script>
    $(document).ready(function() {

        //group add limit
        var maxGroup = 120;
        count = 1;
        $(".addbtn").click(function() {
            count += 1; // alert( count);
            var aa = $('body').find('.input_fields_wrap').length;
            if (count > aa) { //alert();
                //$('.input_fields_wrap').css('display', 'block');
                if ($('body').find('.input_fields_wrap').length < maxGroup) {
                    var fieldHTML = '<div class="input_fields_wrap" style="display:block">' + $(".input_fields_wrap_1").html() + '</div>';
                    $('body').find('.input_fields_wrap:last').after(fieldHTML);
                } else {
                    alert('Maximum ' + maxGroup + ' Persons are allowed.');
                }
            } else {
                $('.input_fields_wrap').css('display', 'block');
            }
        });
        //remove fields group
        $("body").on("click", ".remove", function() {
            $(this).parents(".input_fields_wrap").remove();
        });
    });
</script>
<div id="alertss" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content" style="background-color: #ededed;">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Save</h4>
            </div>
            <div class="modal-body">
                <p>Admin Profile Successfully Saved.</p>
            </div>
            <div class="modal-footer">
                <button data-dismiss="modal" class="btn btn-default" style="background-color: #bfbfbf;">Close</button>

            </div>
        </div>

    </div>
</div>
<!--<div id="alertss1" class="modal fade" role="dialog" >
    <div class="modal-dialog">
       
        <div class="modal-content" style="background-color: #ededed;">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Save</h4>
            </div>
            <div class="modal-body">
                <p style="text-align: center !important; margin-left: 150px;">Agent Details not Successfully Saved.</p>
            </div>
            <div class="modal-footer">
                <button data-dismiss="modal" class="btn btn-default btn_new_cancel" style="/* background-color: #bfbfbf; *//* text-align: center; */margin-left: 240px;">Close</button>
            </div>
        </div> 

    </div>
</div>-->

<!--<div id="alerts" class="modal fade" role="dialog" >
    <div class="modal-dialog">
       
        <div class="modal-content model-width" style="background-color: #f3f3f3;">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Save changes</h4>
            </div>
            <div class="modal-body">
                <center><p style="text-align: center !important; margin-left: 150px;">Do you want to save the changes ?</p></center>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-default primary1 primary" style="">Yes</button>
                <button type="button" id="button" class="btn btn-default primary">No</button>
                <a class="btn btn-default primary no-button">Cancel</a>
            </div>
        </div> 

    </div>
</div>-->


<div id="myModalnoteslic" class="modal fade" role="dialog">
    <div class="modal-dialog" style="width: 550px;">
        <form method="post" id="addNotes" action="{{route('addnotesrelatedinlice1')}}" class="form-horizontal" enctype="multipart/form-data">
            {{csrf_field()}}

            <input type="hidden" id="moduletoredirect_notehello" name="agent_id" value="{{$agent['id']}}">
            <div class="modal-content">
                <div class="modal-header icon-header">
                    <span class="pull-left col-md-2 NoteTitleLeft" style="font-weight:700;"></span>
                    <h4 class="modal-title col-md-6" style="font-weight:700;">Add Insurance License</h4>
                    <span class="pull-right col-md-2 NoteTitleRight" style="font-weight:700;text-align:right;"></span>
                    <button type="button" class="close close-btn" data-dismiss="modal" id="CloseNoteModal" style="position: absolute;float: right;right: 0;">×</button>
                </div>
                <div class="modal-body" style="width:100%;padding-bottom: 0;">
                    <div class="form-tab">
                        <div class="row">
                            <label class="col-md-4 control-label">Country:</label>
                            <div class="col-md-6">
                                <select name="agentlince_country" id="agentlince_country" data-country="" class="form-control" placeholder="State">
                                    <option value="">Select</option>
                                    <option value="USA">USA</option>
                                    <option value="IND">IND</option>
                                </select>
                            </div>
                            <div class="col-lg-1 purchase_estimate_date-asteriskagentlince_country error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                        </div>
                    </div>
                    <div class="form-tab">
                        <div class="row">
                            <?php
                            $allstate = DB::table('statemaster')->where('countrycode', 'USA')->get();
                            ?>

                            <label class="col-md-4 control-label">State:</label>
                            <div class="col-md-6"> <select name="state" id="profession_state" class="form-control-insu profession_state1" placeholder="State">
                                    @foreach($allstate as $allstlist)
                                    <option value="{{$allstlist->code}}" <?php if ($allstlist->code == $agent->basic_state) : ?> selected="selected" <?php endif; ?>>{{$allstlist->code}}</option>
                                    @endforeach
                                </select>

                                <select id="profession_state1" name="state" class="form-control  bfh-states1 profession_state1" data-country="countries_states1" data-state="" style="display: none;">
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-tab">
                        <div class="row">
                            <label class="col-md-4 control-label"> Profession :</label>
                            <div class="col-md-6">
                            <?php
                            $allProfessions = [
                                                'Health' => 'Accident and Sickness',
                                                'Life' => 'Life',
                                                'Property-Casualty' => 'Property-Casualty',
                                                'All Three' => 'All Three',
                                            ];
                            ?>
                            <select 
                                class="form-control-insu professionss" 
                                id="profession" 
                                name="profession[]" 
                                multiple="multiple" 
                                required>
                                <?php foreach ($allProfessions as $value => $label): ?>
                                    <option value="<?= $value ?>"><?= $label ?></option>
                                <?php endforeach; ?>
                            </select>
                            </div>
                            <div class="col-lg-1 purchase_estimate_date-asteriskprofession error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                            @if($agent->usertype == 'Agent')
                            <input type="hidden" name="typeoflicense" value="Agent">
                            @else
                            <input type="hidden" name="typeoflicense" value="Agency">
                            @endif
                        </div>
                    </div>

                    <div class="form-tab">
                        <div class="row">
                            <label class="col-md-4 control-label">License # :</label>
                            <div class="col-md-6">
                                <input type="text" id="profession_license" class="form-control-insu" name="license" placeholder="License" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-tab">
                        <div class="row">
                            <label class="col-md-4 control-label">Expire Date :</label>
                            <div class="col-md-6">
                                <input name="duedate" placeholder="Expire Date" value="" type="text" id="profession_due_dates" class="form-control-insu effective_date1 opendate" required>
                            </div>
                            <div class="col-lg-1 purchase_estimate_date-asteriskprofession_due_dates error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                        </div>
                    </div>

                    <div class="form-tab">
                        <div class="row">
                            <label class="col-md-4 control-label">Effective Date :</label>
                            <div class="col-md-6">
                                <input name="effectivedate" placeholder="effectivedate" value="" type="text" id="profession_eff_date" class="form-control-insu effective_date1 opendate" required>
                            </div>
                            <div class="col-lg-1 purchase_estimate_date-asteriskprofession_eff_date error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                        </div>
                    </div>

                    <div class="form-tab">
                        <div class="row ">
                            <label class="col-md-4 control-label">Upload License :</label>
                            <div class="col-md-6">
                                <label class="file-upload btn btn-primary upload-btn" style="padding: 5px !important;">
                                    Browse for file ...
                                    <input name="Licensename" accept="image/*" value="" type="file" id="Licensename"  onchange="previewImage(event)" class="form-control-insu">
                                </label>
                                <div class="preview">
                                    <img id="preview-images" style="max-width: 150px; margin-top: 10px;">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <div class="">
                        <div class="row">
                            <div class="btn-boxs">
                                <input class="btn_new_save" id="recInsert2" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">

                                <a class="btn_new_cancel" data-dismiss="modal" style="width: 78px !important; padding:0px !important; height:26px !important; border-radius: 7px !important;">Cancel</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<div id="myModalnoteslicedit" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <form method="post" id="addNotes" action="{{route('updatecoversationsheetedit1')}}" class="form-horizontal" enctype="multipart/form-data">
            {{csrf_field()}}
            <input type="hidden" id="liceince_id" name="liceince_id" value="">
            <input type="hidden" id="moduletoredirect_note" name="agent_id" value="{{$agent->id}}">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header icon-header">

                    <span class="pull-left col-md-4" style="font-weight:700;">{{$agent->agent_id}}</span>
                    <h4 class="modal-title col-md-4" style="font-weight:700;">Edit Insurance License</h4>
                    @if($agent->usertype=='Agency')
                    <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$agent->company_name}}</span>
                    @else
                    <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$agent->fname}} @if($agent->mname) {{$agent->mname}} @endif {{$agent->lname}}</span>
                    @endif
                    <button type="button" class="close close-btn" data-dismiss="modal" id="CloseNoteModal" style="position: absolute;float: right;right: 0;">×</button>
                </div>
                <div class="modal-body" style="width:100%;padding-bottom: 0;">

                    <div class="form-tab">
                        <div class="row">
                            <label class="col-md-4 ">State:</label>
                            <div class="col-md-6">
                                <select name="state" id="lice_state" class="form-control-insu" placeholder="State">
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-tab">
                        <div class="row">
                            <label class="col-md-4 control-label"> Profession :</label>
                            <div class="col-md-6">
                                    <select name="profession[]" id="lice_profess" class="form-control-insu select2" multiple disabled>
                                            <option  value="">Select</option>
                                            <option value="Life">Life</option>
                                            <option value="Health">Health</option>
                                            <option value="Property-Casualty">Property & Casualty</option>
                                        </select>

                            </div>
                        </div>
                    </div>

                    <div class="form-tab">
                        <div class="row">
                            <label class="col-md-4 control-label">License # :</label>
                            <div class="col-md-6">
                                <input type="text" id="Insurance_lic" class="form-control-insu" name="license" placeholder="License">
                            </div>
                        </div>
                    </div>
                    <div class="form-tab">
                        <div class="row">
                            <label class="col-md-4 control-label">Expire Date :</label>
                            <div class="col-md-6">
                                <input name="duedate" placeholder="Expire Date" value="" type="text" id="licen_due_date" class="form-control-insu effective_date1 opendate">
                            </div>
                        </div>
                    </div>

                    <div class="form-tab">
                        <div class="row">

                            <label class="col-md-4 control-label">Effective Date :</label>
                            <div class="col-md-6">
                                <input name="effectivedate" placeholder="effectivedate" value="" type="text" id="lices_eff_date" class="form-control-insu effective_date1 opendate">
                            </div>
                        </div>
                    </div>
                    <div class="form-tab">
                        <div class="row up-btn">
                            <label class="col-md-4 control-label">Upload License :</label>
                            <div class="col-md-6">
                                <label class="file-upload btn btn-primary upload-btn">Browse for file ...
                                    <input name="Licensename" placeholder="" value="" accept="image/*" type="file" id="Licensenames" class="form-control-insu effective_date1">
                                </label>
                                <img src="" id="preview-imag" style="height:130px; width:120px;">
                            </div>

                        </div>
                    </div>


                    
                </div>
                <div class="modal-footer">
                <div class="">
                    <div class="btn-boxs">
                        <input class="btn_new_save" id="recInsert2" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important">
                        <a class="btn_new_cancel" data-dismiss="modal" style="padding:0px !important; width:78px !important; height:26px !important;">Cancel</a>
                    </div>
                </div>
            </div>
            </div>
            
    </div>

    </form>
</div>
</div>
<script>
    $(document).ready(function () {
        // Initialize Select2
        $('#lice_profess').select2({
            placeholder: "Select",
        });
    });
</script>
<script>
    function getConvrsationsheetinli(id) {

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type: "post",
            url: "{{ route('editcoversationsheetinli') }}",
            data: {
                id: id
            },
            success: function(data) {
                console.log(data);
                $('#lice_state').html(data['dropdown']);
                $('#liceince_id').val(data['returnValue']['id']);
                $('#Insurance_lic').val(data['returnValue']['license']);
                $('#licen_due_date').val(data['returnValue']['duedate']);
                $('#lices_eff_date').val(data['returnValue']['effectivedate']);
                $("#lice_state option[value='" + data['returnValue']['state'] + "']").prop("selected", true);
                $("#lice_profess option[value='" + data['returnValue']['profession'] + "']").prop("selected", true);
                const professionData = data['returnValue']['profession']; // "Life,Health,Property & Casualty"
                    if (professionData) {
                        const selectedProfessions = professionData.split(',');

                        selectedProfessions.forEach(function (profession) {
                            $("#lice_profess option[value='" + profession.trim() + "']").prop("selected", true);
                        });

                        $('#lice_profess').trigger('change');
                    }
                if (data['returnValue']['licensename']) {
                const licensePath = "{{ asset('storage/Licensepdf') }}/" + data['returnValue']['licensename'];
                $('#preview-imag').attr('src', licensePath).show();
            } else {
                $('#preview-imag').hide();
            }
                $('#myModalnoteslicedit').modal('show');
            }
        });
    }
    $('#Licensenames').on('change', function () {
    const file = this.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function (e) {
            $('#preview-imag').attr('src', e.target.result).show();
        };
        reader.readAsDataURL(file);
    } else {
        $('#preview-imag').hide();
    }
});

    $('#basic_address1').on('change', function() {

        if ($('#billingphical').prop('checked') == true)

        {

            $('#physical_1').val($(this).val());

        }

    });

    $('#basic_address2').on('change', function() {

        if ($('#billingphical').prop('checked') == true)

        {

            $('#physical_2').val($(this).val());

        }

    });

    $('#basic_city').on('change', function() {

        if ($('#billingphical').prop('checked') == true)

        {

            $('#physical_city').val($(this).val());

        }

    });

    $('#basic_state').on('change', function() {

        if ($('#billingphical').prop('checked') == true)

        {

            $('#physical_state').val($(this).val());

        }

    });

    $('#state').on('change', function() {

        if ($('#billingphical').prop('checked') == true)

        {

            $('#physical_state').val($(this).val());

        }

    });


    $('#basic_zip').on('change', function() {

        if ($('#billingphical').prop('checked') == true)

        {

            $('#physical_zip').val($(this).val());

        }

    });
    $("#profession_due_date").datepicker({
        format: 'mm/dd/yyyy',
        todayHighlight: true,
        autoclose: true,
        //startDate: new Date() // <-- THIS WORKS
    });
    $(".showexplinceid").datepicker({
        format: 'mm/dd/yyyy',
        todayHighlight: true,
        autoclose: true,
        //startDate: new Date() // <-- THIS WORKS
    });
    $("#due_date7").datepicker({
        format: 'mm/dd/yyyy',
        todayHighlight: true,
        autoclose: true,
        //startDate: new Date() // <-- THIS WORKS
    });


    $("#effective1").datepicker({
        format: 'mm/dd/yyyy',
        todayHighlight: true,
        autoclose: true,
        //startDate: new Date() // <-- THIS WORKS
    });
    $("#profession_eff_date").datepicker({
        format: 'mm/dd/yyyy',
        todayHighlight: true,
        autoclose: true,
        //startDate: new Date() // <-- THIS WORKS
    });
    $('select').on('change', function() {
        $('#text1').val(this.value);
    });
    jQuery(function($) {
        var input = $('input,textarea,select');
        input.on('keydown', function() {
            var key = event.keyCode || event.charCode || event.which;
            if (key == 8 || key == 46) {
                $('#text1').val(key);
            } else {
                $('#text1').val(key);
            }
        });
    });
    $(document).ready(function() {
        $('a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
            var currentTab = $(e.target).text(); // get current tab
            var vf = $('#text1').val(); //alert(vf);
            var current_tab = e.target;
            var previousTab = $(e.relatedTarget).text();
            var target = $(e.relatedTarget).attr("href");
            $('.no-button').eq(0).attr('href', target);
            var href = $('.no-button').attr('href');
            if (target == href) {
                if (vf) { // alert('2');
                    $("#alerts").modal({
                        show: true,
                    });
                } else {

                }
            } else {}

        });
    });
    $(function() {
        $('#login-form-link').click(function(e) {
            $("#login-form").delay(100).fadeIn(100);
            $("#register-form").fadeOut(100);
            $('#register-form-link').removeClass('active');
            $(this).addClass('active');
            e.preventDefault();
        });
        $('#register-form-link').click(function(e) {
            $("#register-form").delay(100).fadeIn(100);
            $("#login-form").fadeOut(100);
            $('#login-form-link').removeClass('active');
            $(this).addClass('active');
            e.preventDefault();
        });
    });
    $(document).on('click', '.no-button', function() {
        var href = $(this).attr('href');
        var $link = $('li.active a[data-toggle="tab"]');
        $link.parent().removeClass('active');
        var tabLink = $link.attr('href'); //alert(tabLink);
        $('#alerts').modal('hide');
        $('#myTab a[href="' + href + '"]').tab('show');
    });
</script>

<script>
         $(document).ready(function() {
    $('#profession').select2({
        placeholder: "Select "
                        // Allows clearing selections
    });
});
    $(function() {
        $('.primary1').click(function() { //alert(newopt);
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                type: "post",
                url: "{{route('agent.update',$agent->id)}}",
                dataType: "json",
                data: $('#adminform').serialize(),
                success: function(data) {
                    $('#alertss').modal('show');
                    var vf = $('#text1').val('');
                    // $("#adminform").load(" #adminform > *");
                },
                error: function(data) {
                    $('#alerts').modal('hide');
                    $('#alertss1').modal('show');
                }
            });
            $('#alerts').modal('hide');

        });
    });
</script>



<script type="text/javascript">
    $(document).ready(function() {
        $("#button").click(function() {
            location.reload(true);
        });
    });
</script>
<script type="text/javascript">
    $(document).ready(function() {
        $("#button").click(function() {
            location.reload(true);
        });
    });
    $(document).ready(function() {
        $('#corporation').click(function() {
            if ($(this).is(':checked')) {
                // alert("Allot Thai Gayo Bhai");
                $('#hide1').attr('style', 'display:block;text-align:center;margin-bottom:9px;');
                $('#show1').attr('style', 'display:none');
                $('#hide2').attr('style', 'display:block;text-align:center;margin-bottom:9px;');
                $('#show2').attr('style', 'display:none');
            }
        });
        $('#corporation1').click(function() {
            if ($(this).is(':checked')) {
                //alert("Transfer Thai Gayo");
                $('#hide2').attr('style', 'display:none');
                $('#show2').attr('style', 'display:block;text-align:center;margin-bottom:9px;');
                $('#hide1').attr('style', 'display:none');
                $('#show1').attr('style', 'display:block;text-align:center;margin-bottom:9px;');
            }
        });
    });
</script>


<script>
    function getConvrsationsheet(id) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type: "post",
            url: "{{ route('employee.editcoversationsheet_ico') }}",
            data: {
                id: id
            },
            success: function(data) {
                var date_arr = data['creattiondate'].split("-");
                var creationdate = date_arr[1] + '/' + date_arr[2] + '/' + date_arr[0];

                $('#con_date').val(creationdate);
                $('#con_day').val(data['day']);
                $('#con_time').val(data['time']);
                $("#type_user_edit_conversation option[value='" + data['type_user'] + "']").prop("selected", true);
                $("#conrelatedname_edit_conversation option[value='" + data['conrelatedname'] + "']").prop("selected", true);
                $('#condescription_edit').val(data['condescription']);
                $('#connotes_edit').val(data['connotes']);
                $('#connotes_id').val(data['id']);
                $('#editemployeeuserid').val(data['employeeuserid']);
                $('#editinsurancecompanyid').val(data['insurancecompanyid']);
                $('#editcustomerid').val(data['customerid']);
                $('#editagentbrokerid').val(data['agentbrokerid']);
                $('#employeeuserid').val(data['employeeuserid']);
                $('#edittype_user_edit_conversation').val(data['type_user']);

                $('#edit_othername').val(data['othername']);

                var cid = data['agentbrokerid'];
                        var wname = data['withwhom'];
                        var type = "Agent / Agency";

                        $.ajax({
                            type: "POST",
                            data: {
                                _token: '{{ csrf_token() }}', 
                                id: cid,
                                wname: wname,
                                type: type,
                            },
                            url: "{{route('employgetwithwhomagent')}}",
                            dataType: "json",
                            success: function (data) {
                                $('#addwithwhoms_edit1').find("option:not([value=''],[value='Other'])").remove();

                                if ($('#addwithwhoms_edit1').val() === 'Other') {
                                    $('#othername_edit1').show(); 
                                } else {
                                    $('#othername_edit1').hide(); 
                                }

                                data.withwhoms.forEach(function (item) {
                                    var fullName = [item.nametype, item.fname, item.mname, item.lname]
                                        .filter(Boolean) 
                                        .join(" ");  
                                        iconUrl =  `{{ url('employee/emplAgentedit') }}/${item.agent_id}?tab=2`;

                                    if (fullName) {
                                        var isSelected = (fullName == wname) ? 'selected' : '';
                                        $('#addwithwhoms_edit1').append(
                                            `<option value="${fullName}" ${isSelected}>${fullName}</option>`
                                        );
                                        $('#mylinkjumpsmem').empty();

                                        $('#mylinkjumpsmem').append(`
                                            <div class="col-md-1" style="top: 0; right: 15px;">
                                                <a href="${iconUrl}" target="_blank">
                                                    <img src="{{ s3_public_url('insuranceCompanylogo/Conv.png') }}" style="height: 20px;">
                                                </a>
                                            </div>
                                        `);
                                        
                                    }
                                });

                                if (!$('#addwithwhoms_edit1').val()) {
                                    $('#addwithwhoms_edit1').val(wname);
                                }

                                // Re-check dropdown value and toggle visibility
                                if ($('#addwithwhoms_edit1').val() === 'Other') {
                                    $('#othername_edit1').show();
                                } else {
                                    $('#othername_edit1').hide();
                                }
                            },
                            error: function (xhr, status, error) {
                                console.error("Error fetching data:", error);
                            }
                        });

                $("#type_user_edit_conversation").trigger('change');
                setTimeout(function() {

                    $("#employeeuserid option[value='" + data['employeeuserid'] + "']").prop("selected", true);
                }, 1000);
                $('#myModalcustomershseetedit').modal('show');
            }
        });
    }



    $('.close-btn').click(function(e) {

        $('.close-modal').hide();
        e.preventDefault();
    });

    function getNotesheet(id) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type: "post",
            url: "{{ route('editnotesheet') }}",
            data: {
                id: id
            },
            success: function(data)

                    {

                        //                console.log(data);return;

                        $('#note_date').val(data['creattiondate']);

                        $('#note_day').val(data['noteday']);

                        $('#note_time').val(data['notetime']);

                        $("#note_type_user_edit option[value='" + data['notetype_user'] + "']").prop("selected", true);

                        $("#note_relatedname_edit option[value='" + data['noterelated'] + "']").prop("selected", true);

                        $('#types_of_notes_edit').val(data['notes']);

                        $('#editnotesrelatedcat').val(data['notesrelatedcat']);

                        $('#edit_notes_id').val(data['id']);

                        $('#editnoteemployeeuserid').val(data['noteemployeeuserid']);

                        $('#editnoteinsurancecompanyid').val(data['noteinsurancecompanyid']);

                        $('#editnotecustomerid').val(data['notecustomerid']);

                        $('#editnoteagentbrokerid').val(data['noteagentbrokerid']);

                        $('#editnote_type_user_edit').val(data['notetype_user']);

                        $("#note_type_user_edit").trigger('change');

                        $('#noteeditothername').val(data['noteothername']);


                        var cid = data['noteagentbrokerid'];
                        var wname = data['withwhomnote'];
                        var type = "Agent / Agency";

                        $.ajax({
                            type: "POST",
                            data: {
                                _token: '{{ csrf_token() }}', 
                                id: cid,
                                wname: wname,
                                type: type,
                            },
                            url: "{{route('getwithwhomagentnote')}}",
                            dataType: "json",
                            success: function (data) {
                                $('#noteaddwithwhoms_edit1').find("option:not([value=''],[value='Other'])").remove();

                               // Toggle the other name field based on dropdown value
                            if ($('#noteaddwithwhoms_edit1').val() === 'Other') {
                                $('#noteothername_edit').show(); 
                            } else {
                                $('#noteothername_edit1').hide(); 
                            }

                            data.withwhoms.forEach(function (item) {
                            var fullName = (item.nametype || "") + " " + (item.fname || "") + " " + (item.mname || "") + " " + (item.lname || "");
                            fullName = fullName.trim();
                            
                             iconUrl = `{{ url('employee/emplAgentedit') }}/${item.agent_id}?tab=2`;

                                    if (fullName) {
                                        var isSelected = (fullName == wname) ? 'selected' : '';
                                        $('#noteaddwithwhoms_edit1').append(
                                            `<option value="${fullName}" ${isSelected}>${fullName}</option>`
                                        );
                                         $('#mylinkjumpsnotemem').empty();

                                    $('#mylinkjumpsnotemem').append(`
                                        <div class="col-md-1" style="top: 0; right: 15px;">
                                            <a href="${iconUrl}" target="_blank">
                                                <img src="{{ s3_public_url('insuranceCompanylogo/Conv.png') }}" style="height: 20px;">
                                            </a>
                                        </div>
                                    `);

                                    }
                                });

                                if (!$('#noteaddwithwhoms_edit1').val()) {
                                    $('#noteaddwithwhoms_edit1').val(wname);
                                }
                                // Re-check dropdown value and toggle visibility
                            if ($('#noteaddwithwhoms_edit1').val() === 'Other') {
                                $('#noteothername_edit1').show();
                            } else {
                                $('#noteothername_edit1').hide();
                            }
                            },
                            error: function (xhr, status, error) {
                                console.error("Error fetching data:", error);
                            }
                        });

                        //                    setTimeout( function(){ 

                        //                        

                        //                        $("#clientidseditsubjectnote option[value='"+data['clientids']+"']").prop("selected", true);

                        //                    }  , 1000 );

                        $('#myModalnotesedit').modal('show');

                    }
        });
    }
    $('.close-btn').click(function(e) {

        $('.close-modal').hide();
        e.preventDefault();
    });
</script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.2/dist/additional-methods.js"></script>
<script>
       $(document).ready(function() {
         var cid = $("#editagentbrokerid").val();
       
            $.ajax({
               type: "POST",
               data: {
                  _token: '{{ csrf_token() }}', // Ensure CSRF token is included
                  id: cid
               },
               url: "{{route('employgetwithwhomagent')}}",
               dataType: "json",
                success: function (data) {

                  $('#addwithwhoms_edit1').find("option:not([value=''],[value='Other'])").remove();

                  data.withwhoms.forEach(function (item) {
                  var fullName = (item.nametype || "") + " " + (item.fname || "") + " " + (item.mname || "") + " " + (item.lname || "");
                  fullName = fullName.trim();
                    
                  

                  if (fullName) {
                     $('#addwithwhoms_edit1').append(
                           `<option value="${fullName}">${fullName}</option>`
                     );

                       
                     
                  }
               });
               }
            });
      });
     
    $('#addwithwhoms_edit1').on('change', function () {
    if ($(this).val() === 'Other') {
        $('#othername_edit1').show();
    } else {
        $('#othername_edit1').hide();
    }
    });
</script>
<script>
$(document).ready(function () {
            var cid = $("#editnoteagentbrokerid").val();
       
            $.ajax({
               type: "POST",
               data: {
                  _token: '{{ csrf_token() }}', // Ensure CSRF token is included
                  id: cid
               },
               url: "{{route('getwithwhomagentnote')}}",
               dataType: "json",
                success: function (data) {

                  $('#noteaddwithwhoms_edit1').find("option:not([value=''],[value='Other'])").remove();

                  data.withwhoms.forEach(function (item) {
                    var fullName = (item.nametype || "") + " " + (item.fname || "") + " " + (item.mname || "") + " " + (item.lname || "");
                    fullName = fullName.trim();
                  
                  if (fullName) {
                     $('#noteaddwithwhoms_edit1').append(
                           `<option value="${fullName}">${fullName}</option>`
                     );
                  }
               });
               }
            });
      });

    $('#noteaddwithwhoms_edit1').on('change', function () {
        if ($(this).val() === 'Other') {
            $('#noteothername_edit1').show(); 
        } else {
            $('#noteothername_edit1').hide(); 
        }
    });

</script>


<script type="text/javascript">
    function checkValidation(e) {
        e.preventDefault();
        var valid = $('#saveConversation1').valid();
        if (valid) {
            return true;
        } else {
            return false;
        }
    }

    $(document).ready(function() {

        $('#email').keyup(function() {
            $('span.error-keyup-7').remove();
            var inputVal = $(this).val();
            var emailReg = /^([\w-\.]+@([\w-]+\.)+[\w-]{2,4})?$/;
            if (!emailReg.test(inputVal)) {
                $(this).after('<span class="error error-keyup-7">Invalid Email Format.</span>');
            }
        });


        $('#saveConversation1').validate({
            rules: {
                conrelatedname: {
                    required: true
                },
                
            },
            messages: {
                conrelatedname: {
                    required: "This field is required."
                },
                
            },
            errorPlacement: function(error, element) {
                if (element.hasClass('select2') && element.next('.select2-container').length) {
                    error.insertAfter(element.next('.select2-container'));
                } else if (element.parent('.input-group').length) {
                    error.insertAfter(element.parent());
                } else if (element.prop('type') === 'radio' && element.parent('.radio-inline').length) {
                    error.insertAfter(element.parent().parent());
                } else if (element.prop('type') === 'checkbox' || element.prop('type') === 'radio') {
                    error.appendTo(element.parent().parent());
                } else {
                    error.insertAfter(element);
                }
            }
        });

        $('#saveAgent').validate({ // initialize the plugin
            rules: {
                agent_id: {
                    required: true,

                },
                fname: {
                    required: true,
                },
                mname: {
                    required: true,
                },
                lname: {
                    required: true,
                },
                address1: {
                    required: true,
                },
                city: {
                    required: true,
                },
                state: {
                    required: true,
                },
                zip: {
                    required: true,
                },
                telephone1: {
                    required: true,
                    //                            pattern: /^[+]*[(]{0,9}[0-9]{0,9}[)]{0,9}[-\s\./0-9]*$/,
                },
                telephone2: {
                    //                    pattern: /^[+]*[(]{0,9}[0-9]{0,9}[)]{0,9}[-\s\./0-9]*$/,
                },
                fax: {
                    //                    pattern: /^[+]*[(]{0,9}[0-9]{0,9}[)]{0,9}[-\s\./0-9]*$/,
                },
                email: {
                    required: true,
                    email: true,
                    remote: function() {
                        var email = $('#email').val();
                        var id = $('#adminformId').val();
                        if (email != '') {
                            $.ajaxSetup({
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                }
                            });
                            $.ajax({
                                type: "POST",
                                url: "{{route('agent.emailValidation')}}",
                                data: {
                                    email: email,
                                    id: id,
                                },
                                dataType: "json",
                                success: function(result, status, xhr) {
                                    if (result['email'] == email) {
                                        $('.emailError').text('The email has already been taken.').show();
                                        $(':button[type="submit"]').prop('disabled', true);
                                    } else {
                                        $('.emailError').text('').hide();
                                        $(':button[type="submit"]').prop('disabled', false);
                                    }

                                },
                            });
                        }
                    },
                },
            },
            messages: {
                agent_id: {
                    required: "This field is required.",
                },
                fname: {
                    required: "This field is required.",
                },
                mname: {
                    required: "This field is required.",
                },
                lname: {
                    required: "This field is required.",
                },
                address1: {
                    required: "This field is required.",
                },
                city: {
                    required: "This field is required.",
                },
                state: {
                    required: "This field is required.",
                },
                zip: {
                    required: "This field is required.",
                },
                telephone1: {
                    required: "This field is required.",
                    pattern: "Please enter numbers only",
                },
                telephone2: {
                    pattern: "Please enter numbers only",
                },
                fax: {
                    pattern: "Please enter numbers only",
                },
                email: {
                    required: "This field is required.",
                },
            },
            errorPlacement: function(error, element) {
                if (element.hasClass('select2') && element.next('.select2-container').length) {
                    error.insertAfter(element.next('.select2-container'));
                } else if (element.parent('.input-group').length) {
                    error.insertAfter(element.parent());
                } else if (element.prop('type') === 'radio' && element.parent('.radio-inline').length) {
                    error.insertAfter(element.parent().parent());
                } else if (element.prop('type') === 'checkbox' || element.prop('type') === 'radio') {
                    error.appendTo(element.parent().parent());
                } else {
                    error.insertAfter(element);
                }
                $(element).parent().parent().find('.Req_S').show();
            }
        });
    });
    $('input').on('keyup', function() {
        var input = $(this).val();
        var name = $(this).attr('name');
        // alert(name);
        if (input) {
            if (name == 'basic_city' || name == 'basic_state' || name == 'basic_zip') {
                var city = $('#basic_city').val();
                var state = $('#basic_state').val();
                var zip = $('#basic_zip').val();
                // alert(zip);
                if (city !== '' && state !== '' && zip !== '_____') {
                    $(this).parent().parent().parent().parent().find('.Req_S').hide();
                } else {
                    $(this).parent().parent().parent().parent().find('.Req_S').show();
                }
            } else if (name == 'fname' || name == 'lname') {
                var fname = $('#fname').val();
                var lname = $('#lname').val();
                if (fname !== '' && lname !== '') {
                    $(this).parent().parent().parent().parent().find('.Req_S').hide();
                } else {
                    $(this).parent().parent().parent().parent().find('.Req_S').show();
                }
            } else if (name == 'basic_telephone1') {
                var telephone1 = $('#basic_telephone1').val();
                var telephone_type1 = $('#basic_telephone_type1').val();
                //alert(telephone1);
                if (telephone1 !== '' && telephone_type1 !== '') {
                    $(this).parent().parent().parent().parent().find('.Req_S').hide();
                } else {
                    $(this).parent().parent().parent().parent().find('.Req_S').show();
                }
            } else if (name == 'email') {
                var email = $('#email').val();
                if (email !== '') {
                    $(this).parent().parent().parent().parent().find('.Req_S').hide();
                } else {
                    $(this).parent().parent().parent().parent().find('.Req_S').show();
                }
            } else {
                $(this).parent().parent().find('.Req_S').hide();
            }
        } else {
            if (name == 'basic_city' || name == 'basic_state' || name == 'basic_zip' || name == 'basic_telephone1' || name == 'basic_telephone_type1' || name == 'fname' || name == 'lname') {
                $(this).parent().parent().parent().parent().find('.Req_S').show();
            } else {
                $(this).parent().parent().find('.Req_S').show();
            }
        }
    });
    $('textarea').on('keyup', function() {
        var input = $(this).val();
        if (input) {
            $(this).parent().parent().find('.Req_S').hide();
        } else {
            $(this).parent().parent().find('.Req_S').show();
        }
    });
    $('#basic_telephone1').on('change', function() {
        var telephone1 = $('#basic_telephone1').val();
        var telephone_type1 = $('#basic_telephone_type1').val();
        if (telephone1 !== '' && telephone_type1 !== '') {
            $(this).parent().parent().parent().parent().find('.Req_S').hide();
        } else {
            $(this).parent().parent().parent().parent().find('.Req_S').show();
        }
    });
    $('select').on('change', function() {
        var input = $(this).val();
        var name = $(this).attr('name');
        if (input) {
            if (name == 'basic_state') {
                var city = $('#basic_city').val();
                var state = $('#basic_state').val();
                var zip = $('#basic_zip').val();
                if (city !== '' && state !== '' && zip !== '') {
                    $(this).parent().parent().parent().parent().find('.Req_S').hide();
                } else {
                    $(this).parent().parent().parent().parent().find('.Req_S').show();
                }
            } else if (name == 'telephone_type1') {
                var telephone1 = $('#telephone1').val();
                var telephone_type1 = $('#telephone_type1').val();
                var ext1 = $('#ext1').val();
                // alert(telephone_type1);
                if (telephone_type1 == 'Office') {
                    if (telephone1 !== '' && telephone_type1 !== '') {
                        $(this).parent().parent().parent().parent().find('.Req_S').hide();
                    } else {
                        $(this).parent().parent().parent().parent().find('.Req_S').show();
                    }
                } else {
                    if (telephone1 !== '' && telephone_type1 !== '') {
                        $(this).parent().parent().parent().parent().find('.Req_S').hide();
                    } else {
                        $(this).parent().parent().parent().parent().find('.Req_S').show();
                    }
                }
            } else {
                $(this).parent().parent().find('.Req_S').hide();
            }
        } else {
            if (name == 'state' || name == 'telephone_type1') {
                $(this).parent().parent().parent().parent().find('.Req_S').show();
            } else {
                $(this).parent().parent().find('.Req_S').show();
            }
        }
    });
    $("input[name='telephone1']").keyup(function() {
        $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));
    });
    $("input[name='telephone2']").keyup(function() {
        $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));
    });
    $("input[name='fax']").keyup(function() {
        $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));
    });

    $(document).ready(function() {
        $('#type_user_edit_conversation').on('change', function() {
            //otherid,insurancecompanyid,employeeuserid,vendorid
            //Client,EE-User,Vendor,Other
            var thisss = $('#type_user_edit_conversation').val();
            //  alert(thisss);
            if (thisss == 'Insurance Company') {
                $('#insurancecompanyid_ins').show();
                $('#employeeuserid_ins').hide();
                $('#agentbrokerid_ins').hide();
                $('#customerid_ins').hide();
            } else if (thisss == 'EE-User') {
                //  alert(thisss);
                $('#insurancecompanyid_ins').hide();
                $('#employeeuserid_ins').show();
                $('#agentbrokerid_ins').hide();
                $('#customerid_ins').hide();
            } else if (thisss == 'Agent/Agency') {
                $('#insurancecompanyid_ins').hide();
                $('#employeeuserid_ins').hide();
                $('#agentbrokerid_ins').show();
                $('#customerid_ins').hide();
            } else if (thisss == 'Customer') {
                $('#insurancecompanyid_ins').hide();
                $('#employeeuserid_ins').hide();
                $('#agentbrokerid_ins').hide();
                $('#customerid_ins').show();
            }
        });
    });

    var table10category = $('#NotesDataTableline').DataTable({
        dom: 'Bfrtip',
        "oLanguage": {
            "sSearch": "Search"
        },
        "autoWidth": false,
        "columnDefs": [{
                "searchable": true,
            },
            {
                "searchable": false,
            }
        ],
         buttons: [

                    {
                        extend: 'excelHtml5',
                        title: 'List of Ratings',
                        text: '<img src="{{ s3_public_url('admincss/img/icon_xlsx.png') }}">',
                        titleAttr: 'Excel',
                        exportOptions: {
                            columns: "thead th:not(.noExport)"
                        }
                    },

                    {
                        extend: 'csvHtml5',
                        title: 'List of Ratings',
                        text: '<img src="{{ s3_public_url('admincss/img/icon_csv.png') }}">',
                        titleAttr: 'CSV',
                        exportOptions: {
                            columns: "thead th:not(.noExport)"
                        }
                    },

                    {
                        extend: 'pdfHtml5',
                        title: 'List of Ratings',
                        text: '<img src="{{ s3_public_url('admincss/img/icon_pdf.png') }}">',
                        titleAttr: 'PDF',
                        exportOptions: {
                            columns: "thead th:not(.noExport)"
                        }
                    },

                    {
                        extend: 'print',
                        text: '<img src="{{ s3_public_url('admincss/img/icon_print.png') }}">',
                        titleAttr: 'Print',
                        exportOptions: {
                            columns: "thead th:not(.noExport)"
                        }
                    }

                ],
    });

    var table10category = $('#NotesDataTableline1').DataTable({
    dom: 'Bfrtip',
    "oLanguage": {
        "sSearch": "Search"
    },
    "autoWidth": false,
    "columnDefs": [{
            "searchable": true,
        },
        {
            "searchable": false,
        }
    ],
      buttons: [

                    {
                        extend: 'excelHtml5',
                        title: 'List of Ratings',
                        text: '<img src="{{ s3_public_url('admincss/img/icon_xlsx.png') }}">',
                        titleAttr: 'Excel',
                        exportOptions: {
                            columns: "thead th:not(.noExport)"
                        }
                    },

                    {
                        extend: 'csvHtml5',
                        title: 'List of Ratings',
                        text: '<img src="{{ s3_public_url('admincss/img/icon_csv.png') }}">',
                        titleAttr: 'CSV',
                        exportOptions: {
                            columns: "thead th:not(.noExport)"
                        }
                    },

                    {
                        extend: 'pdfHtml5',
                        title: 'List of Ratings',
                        text: '<img src="{{ s3_public_url('admincss/img/icon_pdf.png') }}">',
                        titleAttr: 'PDF',
                        exportOptions: {
                            columns: "thead th:not(.noExport)"
                        }
                    },

                    {
                        extend: 'print',
                        text: '<img src="{{ s3_public_url('admincss/img/icon_print.png') }}">',
                        titleAttr: 'Print',
                        exportOptions: {
                            columns: "thead th:not(.noExport)"
                        }
                    }

                ],
}); 

var table10category = $('#ConversationDataTableagentright').DataTable({
    dom: 'frtip',
    "oLanguage": {
        "sSearch": "Search"
    },
    "autoWidth": false,
    "columnDefs": [{
            "searchable": true,
        },
        {
            "searchable": false,
        }
    ],
     buttons: [

                    {
                        extend: 'excelHtml5',
                        title: 'List of Ratings',
                        text: '<img src="{{ s3_public_url('admincss/img/icon_xlsx.png') }}">',
                        titleAttr: 'Excel',
                        exportOptions: {
                            columns: "thead th:not(.noExport)"
                        }
                    },

                    {
                        extend: 'csvHtml5',
                        title: 'List of Ratings',
                        text: '<img src="{{ s3_public_url('admincss/img/icon_csv.png') }}">',
                        titleAttr: 'CSV',
                        exportOptions: {
                            columns: "thead th:not(.noExport)"
                        }
                    },

                    {
                        extend: 'pdfHtml5',
                        title: 'List of Ratings',
                        text: '<img src="{{ s3_public_url('admincss/img/icon_pdf.png') }}">',
                        titleAttr: 'PDF',
                        exportOptions: {
                            columns: "thead th:not(.noExport)"
                        }
                    },

                    {
                        extend: 'print',
                        text: '<img src="{{ s3_public_url('admincss/img/icon_print.png') }}">',
                        titleAttr: 'Print',
                        exportOptions: {
                            columns: "thead th:not(.noExport)"
                        }
                    }

                ],
});

var table10category = $('#ConversationDataTableagent').DataTable({
    dom: 'frtip',
    "oLanguage": {
        "sSearch": "Search"
    },
    "autoWidth": false,
    "columnDefs": [{
            "searchable": true,
        },
        {
            "searchable": false,
        }
    ],
     buttons: [

                    {
                        extend: 'excelHtml5',
                        title: 'List of Ratings',
                        text: '<img src="{{ s3_public_url('admincss/img/icon_xlsx.png') }}">',
                        titleAttr: 'Excel',
                        exportOptions: {
                            columns: "thead th:not(.noExport)"
                        }
                    },

                    {
                        extend: 'csvHtml5',
                        title: 'List of Ratings',
                        text: '<img src="{{ s3_public_url('admincss/img/icon_csv.png') }}">',
                        titleAttr: 'CSV',
                        exportOptions: {
                            columns: "thead th:not(.noExport)"
                        }
                    },

                    {
                        extend: 'pdfHtml5',
                        title: 'List of Ratings',
                        text: '<img src="{{ s3_public_url('admincss/img/icon_pdf.png') }}">',
                        titleAttr: 'PDF',
                        exportOptions: {
                            columns: "thead th:not(.noExport)"
                        }
                    },

                    {
                        extend: 'print',
                        text: '<img src="{{ s3_public_url('admincss/img/icon_print.png') }}">',
                        titleAttr: 'Print',
                        exportOptions: {
                            columns: "thead th:not(.noExport)"
                        }
                    }

                ],
});

var table10category = $('#ContactDataTablebondproduct').DataTable({
    dom: 'frtip',
    "oLanguage": {
        "sSearch": "Search"
    },
    "autoWidth": false,
    "columnDefs": [{
            "searchable": true,
        },
        {
            "searchable": false,
        }
    ],
      buttons: [

                    {
                        extend: 'excelHtml5',
                        title: 'List of Ratings',
                        text: '<img src="{{ s3_public_url('admincss/img/icon_xlsx.png') }}">',
                        titleAttr: 'Excel',
                        exportOptions: {
                            columns: "thead th:not(.noExport)"
                        }
                    },

                    {
                        extend: 'csvHtml5',
                        title: 'List of Ratings',
                        text: '<img src="{{ s3_public_url('admincss/img/icon_csv.png') }}">',
                        titleAttr: 'CSV',
                        exportOptions: {
                            columns: "thead th:not(.noExport)"
                        }
                    },

                    {
                        extend: 'pdfHtml5',
                        title: 'List of Ratings',
                        text: '<img src="{{ s3_public_url('admincss/img/icon_pdf.png') }}">',
                        titleAttr: 'PDF',
                        exportOptions: {
                            columns: "thead th:not(.noExport)"
                        }
                    },

                    {
                        extend: 'print',
                        text: '<img src="{{ s3_public_url('admincss/img/icon_print.png') }}">',
                        titleAttr: 'Print',
                        exportOptions: {
                            columns: "thead th:not(.noExport)"
                        }
                    }

                ],
});

var table10category = $('#CommissionDataTable').DataTable({
    dom: 'frtip',
    "oLanguage": {
        "sSearch": "Search"
    },
    "autoWidth": false,
    "columnDefs": [{
            "searchable": true,
        },
        {
            "searchable": false,
        }
    ],
     buttons: [

                    {
                        extend: 'excelHtml5',
                        title: 'List of Ratings',
                        text: '<img src="{{ s3_public_url('admincss/img/icon_xlsx.png') }}">',
                        titleAttr: 'Excel',
                        exportOptions: {
                            columns: "thead th:not(.noExport)"
                        }
                    },

                    {
                        extend: 'csvHtml5',
                        title: 'List of Ratings',
                        text: '<img src="{{ s3_public_url('admincss/img/icon_csv.png') }}">',
                        titleAttr: 'CSV',
                        exportOptions: {
                            columns: "thead th:not(.noExport)"
                        }
                    },

                    {
                        extend: 'pdfHtml5',
                        title: 'List of Ratings',
                        text: '<img src="{{ s3_public_url('admincss/img/icon_pdf.png') }}">',
                        titleAttr: 'PDF',
                        exportOptions: {
                            columns: "thead th:not(.noExport)"
                        }
                    },

                    {
                        extend: 'print',
                        text: '<img src="{{ s3_public_url('admincss/img/icon_print.png') }}">',
                        titleAttr: 'Print',
                        exportOptions: {
                            columns: "thead th:not(.noExport)"
                        }
                    }

                ],
});

var table10category = $('#NotesDataTable').DataTable({
    dom: 'frtip',
    "oLanguage": {
        "sSearch": "Search"
    },
    "autoWidth": false,
    "columnDefs": [{
            "searchable": true,
        },
        {
            "searchable": false,
        }
    ],
     buttons: [

                    {
                        extend: 'excelHtml5',
                        title: 'List of Ratings',
                        text: '<img src="{{ s3_public_url('admincss/img/icon_xlsx.png') }}">',
                        titleAttr: 'Excel',
                        exportOptions: {
                            columns: "thead th:not(.noExport)"
                        }
                    },

                    {
                        extend: 'csvHtml5',
                        title: 'List of Ratings',
                        text: '<img src="{{ s3_public_url('admincss/img/icon_csv.png') }}">',
                        titleAttr: 'CSV',
                        exportOptions: {
                            columns: "thead th:not(.noExport)"
                        }
                    },

                    {
                        extend: 'pdfHtml5',
                        title: 'List of Ratings',
                        text: '<img src="{{ s3_public_url('admincss/img/icon_pdf.png') }}">',
                        titleAttr: 'PDF',
                        exportOptions: {
                            columns: "thead th:not(.noExport)"
                        }
                    },

                    {
                        extend: 'print',
                        text: '<img src="{{ s3_public_url('admincss/img/icon_print.png') }}">',
                        titleAttr: 'Print',
                        exportOptions: {
                            columns: "thead th:not(.noExport)"
                        }
                    }

                ],
});

    $(document).ready(function() {  
        $('#basic_country').on('change', function() {
            var countcode = $('#basic_country').find(":selected").text();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                type: "post",
                url: "{{ route('statulist') }}",
                data: {
                    countcode: countcode
                },
                success: function(response) {
                    $('#basic_state').hide();
                    $('#state').show();
                    $('#state').html(response.result);
                }
            });
        });
    });
    $(document).ready(function() {
        $('#agentlince_country').on('change', function() {
            var countcode = $('#agentlince_country').find(":selected").text();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                type: "post",
                url: "{{ route('statulist') }}",
                data: {
                    countcode: countcode
                },
                success: function(response) {
                    $('#profession_state').hide();
                    $('#profession_state1').show();
                    $('#profession_state1').html(response.result);
                }
            });
        });
    });

    let room = 2; // Ensure `room` is defined globally

    function education_fields() {
        room++;
        const objTo = document.getElementById('education_fields');
        const divtest = document.createElement("div");
        const rdiv = 'removeclass' + room;

        divtest.setAttribute('class', 'form-group ' + rdiv);
        divtest.innerHTML = `
            <div class='share_tabs'>
                <label class='control-label col-md-3 col-xs-3 text-right' style='width: 23%!important;padding-top: 21px !important;'><strong>Type of License:</strong></label>
                <div class="col-md-9 col-xs-9" style="padding: 0;">
                    <div class='col-md-1' style='margin-top: 5px;width: 226px;   '>
                        <select name='agent[${room}][position]' class='form-control-insu agent_position_select' required>
                            <option value=''>Select</option>
                            <option value='Life'>Life</option>
                            <option value='Health'>Health</option>
                            <option value='Property & Casualty'>Property & Casualty</option>
                            <option value='All Three'>All Three</option>
                        </select>
                    </div>
                    <div class='col-md-1 pr-0' style='margin-top: 5px;width:111px;'>
                        <select name='agent[${room}][agentstate]' class='form-control-insu agent_position_select' required>
                            <option value=''>Select</option>
                            ${phpStatesOptions()}
                        </select>
                    </div>
                    <div class='col-md-1' style='margin-top: 5px;margin-left: 17px;width:124px;  '>
                        <input type='text' class='form-control' name='agent[${room}][licensenumber]' placeholder='License #'>
                    </div>
                    <div class='col-md-1' style='margin-top: 5px;width:164px;    '>
                        <input type='text' class='form-control showexplinceid1' name='agent[${room}][efflicensedate]' id="add[${room}]eff" placeholder='EFF license date'>
                    </div>
                    <div class='col-md-1' style='margin-top: 5px;width: 167px;  '>
                        <input type='text' class='form-control showexplinceid1' name='agent[${room}][explicensedate]' id="add[${room}]exp" placeholder='Exp license date'>
                    </div>
                    <div class='col-md-2' style='margin-top: 5px;width: 143px; '>
                        <input type='file' class='form-control' name='agent[${room}][agentfile]'>
                    </div>
                    <div class='col-md-1' style=' float: left;'>
                        <button class='btn btn-danger' type='button' onclick="remove_education_fields('${rdiv}')" style='color: white;width: 34px; padding: 4px;'>
                            <i class='fa fa-minus' style="margin-left: 0px;    margin: 5px 0 !important;"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
        objTo.appendChild(divtest);

        // Apply datepicker
        $(".showexplinceid1").datepicker({
            format: 'mm/dd/yyyy',
            todayHighlight: true,
            autoclose: true
        });

        document.getElementById('add[3]eff').addEventListener('input', function (e) {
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
        document.getElementById('add[3]exp').addEventListener('input', function (e) {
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
        document.getElementById('add[4]eff').addEventListener('input', function (e) {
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
        document.getElementById('add[4]exp').addEventListener('input', function (e) {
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
        document.getElementById('add[5]eff').addEventListener('input', function (e) {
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
        document.getElementById('add[5]exp').addEventListener('input', function (e) {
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
    }

    // Function to remove row
    function remove_education_fields(rid) {
        document.querySelector('.' + rid).remove();
    }

    // PHP options injection placeholder
    function phpStatesOptions() {
        return `<?php foreach(DB::table('statemaster')->get() as $related) {
            echo "<option value='{$related->code}'>{$related->code}</option>";
        } ?>`;
    }

    $(".effective_date1").datepicker({
        format: 'mm/dd/yyyy',
        todayHighlight: true,
        autoclose: true,
        //startDate: new Date() // <-- THIS WORKS
    });

    $(".showexplinceid1").datepicker({
        format: 'mm/dd/yyyy',
        todayHighlight: true,
        autoclose: true,
        //startDate: new Date() // <-- THIS WORKS
    });
</script>
<style type="text/css">
    .new_company_name {
        float: left;
        width: 100%;
        background: #92d8f9;
        padding: 2px 0 !important;
        border: 1px solid #286db5;
        text-align: center;
    }
</style>
<style type="text/css">
    .color1 {
        appearance: none;
        width: 15px;
        height: 15px;
        /* border: 2px solid #000; */
        /: ;
        Add a border to create the checkbox box /: ;
        outline: none;
        cursor: pointer;
        border-radius: 3px;
    }

    .color1:checked {
        background-color: #b9f0b2;
    }

    .color2 {
        appearance: none;
        width: 15px;
        height: 15px;
        outline: none;
        cursor: pointer;
        border-radius: 3px;
    }

    .color2:checked {
        background-color: #fff;
    }

    .disabled-checkbox {
        background-color: #f0f0f0;
        /* Set your desired background color */
    }

    div.dataTables_wrapper div.dataTables_paginate {

        margin-top: 18px !important;
        white-space: nowrap;
        text-align: right;
    }

    .Hold {
        background-color: rgb(124, 124, 255) !important;
    }

    #exTab2 > ul#myTab > li {width: calc(16.66666% - 6px); margin: 3px 3px; padding: 0;}
    div.dataTables_wrapper div.dataTables_paginate {
    margin-top: 10px !important;
}

input[type="checkbox"] {
    width: 16px;
    height: 16px;
    left: 18px;
    top: 3px;
}

#ConversationDataTableagentright input[type="checkbox"] {
    width: 16px;
    height: 16px;
    left: unset;
    margin-top: -7px !important;
    top: unset;
}
#myModalnoteslicagree input[type="checkbox"], #myModalnotesliceditagrement input[type="checkbox"] {
    width: 16px;
    height: 16px;
    left: unset;
    top: unset;
}

#myModalnoteslicagree table, #myModalnotesliceditagrement table {
    display: block;
    overflow: auto;
}


.modal-header {
    align-items: center;
}

div#ContactDataTablebondproduct_filter {
    top: 2px;
}

.select2-container--default .select2-selection--single{
    background-color: white !important;
    border: 2px solid #29abe2 !important;
    border-radius: 0px !important;
    cursor: text;
}

.responsivetable12 .add-btns{
    top: 10px !important;
}

</style>

<script>

        var uploaded_certi_one = $("#uploaded_sos_certi_one").val();

        var uploaded_certi_two = $("#uploaded_sos_certi_two").val();

        //condition to check both sos certificate uploaded

        console.log(uploaded_certi_one);

        if(uploaded_certi_one == ""){

            $(".sos-certi-one-view").hide();

        }

        if(uploaded_certi_two == ""){

            $(".sos-certi-two-view").hide();

        }

        if((uploaded_certi_one != "" || uploaded_certi_two != "")){            

            $("#contact_number1").attr('disabled','true');

            $("#state_of_formation").attr('disabled','true');

            $("#formation_legalname").attr('disabled','true');

            $("#date_of_formation").attr('disabled','true');

            $('input[name=corporation]').attr("disabled",true);

        }else{

            $("#contact_number1").attr('disabled',false);

            $("#state_of_formation").attr('disabled',false);

            $("#formation_legalname").attr('disabled',false);

            $("#date_of_formation").attr('disabled',false);

            $('input[name=corporation]').attr("disabled",false);

        }

        

        // disable selected values in agent's position

        $(".agent_position_select").trigger('change');

    $(document).on('change', '.agent_position_select', function (e) {

        console.log($(this).data());

        if($(this).data('index') == 'Sec'){
           
            $(".agent_position_select option[value='" + $(this).data('index') + "']").prop('disabled', false); //reset others on change everytime

            $(this).data('index', this.value);



            $(".agent_position_select option[value='" + this.value + "']:not([value=''])").prop('disabled', true);

            $(".agent_position_select option[value='Agent']:not([value=''])").prop('disabled', true);

            $(".agent_position_select option[value='CEO']:not([value=''])").prop('disabled', true);

            $(".agent_position_select option[value='CFO']:not([value=''])").prop('disabled', true);

            $(".agent_position_select option[value='Secretary']:not([value=''])").prop('disabled', true);

            $(".agent_position_select option[value='Member']:not([value=''])").prop('disabled', true);

            $(".agent_position_select option[value='Shareholder']:not([value=''])").prop('disabled', true);

            $(this).find("option[value='" + this.value + "']:not([value=''])").prop('disabled', false); // Do not apply the logic to the current one

            $(this).find("option[value='Agent']:not([value=''])").prop('disabled', false); // Do not apply the logic to the current one

            $(this).find("option[value='CEO']:not([value=''])").prop('disabled', false); // Do not apply the logic to the current one

            $(this).find("option[value='CFO']:not([value=''])").prop('disabled', false); // Do not apply the logic to the current one

            $(this).find("option[value='Secretary']:not([value=''])").prop('disabled', false); // Do not apply the logic to the current one

             $(this).find("option[value='Member']:not([value=''])").prop('disabled', false); // Do not apply the logic to the current one

              $(this).find("option[value='Shareholder']:not([value=''])").prop('disabled', false); // Do not apply the logic to the current one

        }else if($(this).data('index') == 'CEO' || $(this).data('index') == 'CFO' || $(this).data('index') == 'Secretary' || $(this).data('index') == 'Member' || $(this).data('index') == 'Shareholder'){

         //alert($(this).data('index'));

            $(".agent_position_select option[value='" + $(this).data('index') + "']").prop('disabled', false); //reset others on change everytime

            $(this).data('index', this.value);



            $(".agent_position_select option[value='" + this.value + "']:not([value=''])").prop('disabled', true);

            $(".agent_position_select option[value='Sec']:not([value=''])").prop('disabled', true);

            $(this).find("option[value='" + this.value + "']:not([value=''])").prop('disabled', false); // Do not apply the logic to the current one

            $(this).find("option[value='Sec']:not([value=''])").prop('disabled', false); // Do not apply the logic to the current one

        }else{
           
            $(".agent_position_select option[value='" + $(this).data('index') + "']").prop('disabled', false); //reset others on change everytime

            $(this).data('index', this.value);



            $(".agent_position_select option[value='" + this.value + "']:not([value=''])").prop('disabled', true);

            $(this).find("option[value='" + this.value + "']:not([value=''])").prop('disabled', false); // Do not apply the logic to the current one

        }

    });



        $(document).on("change", ".numeric1", function () {



        var sum = 0;

        $(".numeric1").each(function () {

            console.log($.isNumeric($(this).val()));

            

            if ($(this).val() == 'NaN')

                {

                    // alert();

                    // $(this).val(parseFloat($(this).val('0')).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",")+"%");

                    $(this).val('0');

                }



            if($(this).val() != 'NaN' && $.isNumeric($(this).val())){

                console.log($(this).val());

            

                sum += + $(this).val();

                var num = parseFloat($(this).val()).toFixed(2);

                // $(this).val(num.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "%");

                $(this).val(num);

                //$(".numeric2").val(num.toFixed(2)); 

                if ($(this).val() == 'NaN')

                {

                    // alert();

                    // $(this).val(parseFloat($(this).val('0')).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",")+"%");

                    $(this).val('0');

                }

            }

        });

        console.log(sum);

        $(".total").val(parseFloat(sum).toFixed(2));

        /*if (sum > 100)

        {

            $(".total").val(sum.toFixed(2) + "%");

            $('.btn-primary1').addClass("disabled");

        } else if (sum < 100)

        {

            $(".total").val(sum.toFixed(2) + "%");

            $('.btn-primary1').addClass("disabled");

        } else if (sum = 100)

        {

            $(".total").val(sum.toFixed(2) + "%");

            $('.btn-primary1').removeClass("disabled");

        } else

        {

        $(".total").val(sum.toFixed(2) + "%");

            $('.btn-primary1').removeClass("disabled");

        }*/

        });

    </script>

<script>
                  

                    $('.edit_button_agentdetail').click(function(e){
                        e.preventDefault();
                        var shareholdereditId = $(this).data('id');
                        $('#agentid').val(shareholdereditId);

                        // Fetch shareholder details using AJAX
                        $.ajax({
                        
                            url: "{{ route('employee.getempshareinformation', ['id' => ':id']) }}".replace(':id', shareholdereditId),
                            type: "GET",
                            success: function(response){
                                // Populate form fields with fetched data
                                $('#agent_fname1').val(response.agent_fname1);
                                $('#agent_mname1').val(response.agent_mname1);
                                $('#agent_lname1').val(response.agent_lname1);
                                // Set the selected option for agent_position dropdown
                                $('#agent_position').val(response.agent_position);

                                // Ensure that the correct position is selected
                                if (response.agent_position) {
                                    $('#agent_position option[value="' + response.agent_position + '"]').prop('selected', true);
                                }
                                $('#agent_per').val(parseFloat(response.agent_per).toFixed(2));
                                $('#agent_orignalissue').val(response.agent_orignalissue);
                                    var dateParts = response.effective_date.split('-'); // Assuming the date is in 'YYYY-MM-DD' format
                                    var formattedDate = dateParts[1] + '/' + dateParts[2] + '/' + dateParts[0];

                                    // Set the formatted date as the value of the input field
                                $('#effective_date').val(response.effective_date);
                                $('#agentstatus').val(response.agentstatus);
                                // Populate other fields similarly
                                if (response.agent_orignalissue === "Yes") {
                                $('#agent_orignalissue').prop('checked', true);
                            } else {
                                $('#agent_orignalissue').prop('checked', false);
                            }
                            },
                            error: function(xhr, status, error) {
                                console.error(xhr.responseText);
                            }
                        });

                    });
               

                </script>

<script>
    $(document).ready(function(){
        $('.remove_button_bankdetail').click(function(e){
            e.preventDefault();
            var shareholderId = $(this).data('id');
            var token = "{{ csrf_token() }}";

            if(confirm("Are you sure you want to delete this record?")){
                $.ajax({
                    url: "{{ route('employee.deleteempshareinformations', ['agent' => $agent->id]) }}",  // Ensure correct route
                type: "POST",
                    data: {
                        shareholder_id: shareholderId,
                        _token: token
                    },
                    success: function(response){
                        if (response.success) {
                        window.location.href = response.redirect_url;
                        }
                        if(response.status == 'success'){
                            // Refresh the page or remove the deleted row from the table
                            location.reload();
                        } else {
                            alert('Admin Share Holder deleted successfully.');
                        }
                    }
                });
            }
        });
    });
</script>



<script>

function checkasterisk(value) {
            if (value == "typename1" || value == "fname1" || value == "lname1") {
                var typename1 = $('#typename1').val();
                var fname1 = $('#fname1').val();
                var lname1 = $('#lname1').val();
                if (typename1.length > 0 && fname1.length > 0 && lname1.length > 0) {
                    $('.businesasterisk').hide();
                } else {
                    $('.businesasterisk').show();
                }
            }else if (value == "city" || value == "state") {
                var city = $('#city').val();
                var state = $('#state').val();
                if (city.length > 0 && state.length > 0) {
                    $('.businessasterisk').hide();
                } else {
                    $('.businessasterisk').show();
                }
            }
            else if (value == "telephone1" || value == "telephone_type1") {
                var telephone1 = $('#telephone1').val();
                var telephone_type1 = $('#telephone_type1').val();
                if (telephone1.length > 0 && telephone_type1.length > 0) {
                    $('.business_asterisk').hide();
                } else {
                    $('.business_asterisk').show();
                }
            }
            else if (value == "telephone2" || value == "telephone_type2") {
                var telephone2 = $('#telephone2').val();
                var telephone_type2 = $('#telephone_type2').val();
                if (telephone2.length > 0 && telephone_type2.length > 0) {
                    $('.insuranceasterisk').hide();
                } else {
                    $('.insuranceasterisk').show();
                }
            }
            
        }

        $(document).ready(function() {
            $('#typename1').on('change', function() {
                checkasterisk('typename1');
            });

            $('#fname1').on('input', function() {
                checkasterisk('fname1');
            });
             $('#lname1').on('input', function() {
                checkasterisk('lname1');
            });
            
             $('#city').on('input', function() {
                checkasterisk('city');
            });

            $('#state').on('change', function() {
                checkasterisk('state');
            });
             
             $('#telephone1').on('input', function() {
                checkasterisk('telephone1');
            });

            $('#telephone_type1').on('change', function() {
                checkasterisk('telephone_type1');
            });
             
            $('#telephone2').on('input', function() {
                checkasterisk('telephone2');
            });
            $('#telephone_type2').on('change', function() {
                checkasterisk('telephone_type2');
            });
             
        });

        

    $('#typeofinsurance').change(function(e) {
        $('.purchase_estimate_date-asterisktypeofinsurance').hide();
    });

    $('#lname1').keyup(function(e) {
        $('.purchase_estimate_date-asterisklname1').hide();
    });
    $('#agreement_name').change(function(e) {
        $('.purchase_estimate_date-asteriskagreement_name').hide();
    });
    $('#typeagreement').change(function(e) { 
        $('.purchase_estimate_date-asterisktypeagreement').hide();
    });
    $('#address1').keyup(function(e) {
        $('.purchase_estimate_date-asteriskaddress1').hide();
    });
    $('#address2').keyup(function(e) {
        $('.purchase_estimate_date-asteriskaddress2').hide();
    });
    $('#countries_states1').change(function(e) {
        $('.purchase_estimate_date-asteriskcountries_states1').hide();
    });
    $('#state').change(function(e) {
        $('.purchase_estimate_date-asteriskstate').hide();
    });
    $('#telephone_type1').change(function(e) {
        $('.purchase_estimate_date-asterisktelephone_type1').hide();
    });
    $('#telephone_type2').change(function(e) {
        $('.purchase_estimate_date-asterisktelephone_type2').hide();
    });
    $('#fax').keyup(function(e) {
        $('.purchase_estimate_date-asteriskfax').hide();
    });
    $('#email').keyup(function(e) {
        $('.purchase_estimate_date-asteriskemail').hide();
    });
    $('#profession').change(function(e) {
        $('.purchase_estimate_date-asteriskprofession').hide();
    });
    $('#profession_license').keyup(function(e) {
        $('.purchase_estimate_date-asteriskprofession_license').hide();
    });
    $('#agentlince_country').change(function(e) {
        $('.purchase_estimate_date-asteriskagentlince_country').hide();
    });
    $('#profession_due_dates').change(function(e) {
        $('.purchase_estimate_date-asteriskprofession_due_dates').hide();
    });
    $('#profession_eff_date').change(function(e) {
        $('.purchase_estimate_date-asteriskprofession_eff_date').hide();
    });
    $('#conrelatednames').change(function(e) {
        $('.purchase_estimate_date-asteriskconrelatednames').hide();
    });
    $('.states1').change(function(e) {
        $('.purchase_estimate_date-asteriskstates1').hide();
    });
    $('#agreement_name').keyup(function(e) {
        $('.purchase_estimate_date-asteriskagreement_name').hide();
    });
    $('#image').change(function(e) {
        $('.purchase_estimate_date-asteriskimage').hide();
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

//Add 
    document.getElementById('due_date7').addEventListener('input', function (e) {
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
         document.getElementById('effective_dates').addEventListener('input', function (e) {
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
        document.getElementById('expire_date').addEventListener('input', function (e) {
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

        document.getElementById('effective1').addEventListener('input', function (e) {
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
         document.getElementById('policy_start_date').addEventListener('input', function (e) {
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
         document.getElementById('edit_policy_start_date').addEventListener('input', function (e) {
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
         document.getElementById('edit_policy_start_date').addEventListener('input', function (e) {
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

//Add 
    document.getElementById('profession_eff_date').addEventListener('input', function (e) {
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

    $("#licen_due_date").datepicker({
        format: 'mm/dd/yyyy',
        todayHighlight: true,
        autoclose: true,
        //startDate: new Date() // <-- THIS WORKS
    });

    $("#lices_eff_date").datepicker({
        format: 'mm/dd/yyyy',
        todayHighlight: true,
        autoclose: true,
        //startDate: new Date() // <-- THIS WORKS
    });

    $("#profession_due_dates").datepicker({
        format: 'mm/dd/yyyy',
        todayHighlight: true,
        autoclose: true,
        //startDate: new Date() // <-- THIS WORKS
    });

    document.getElementById('profession_due_dates').addEventListener('input', function (e) {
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
     $('#commission_insurance_company').change(function(e) {
        $('.purchase_estimate_date-asteriskcommission_insurance_company').hide();


    });

    $('#commission_insurance_company').change(function(e) {
           var company_id=$('#commission_insurance_company').val();
            $.ajax({
                type: "post",
                url: "{{ route('empgetcompanyselectsate') }}",
                dataType: "json",
                data: {
                    company_id: company_id,
                },
                success: function(data) {
                    //$('#alertss12').modal('show');
                    //location.reload();
                    $('#stateoldRepresent').html(data);
                    
                }
            });
    });
    $('#addCommissionInfo').click(function() {
        var valid = $('#addCommissionForm').valid();
        if (valid) {
            var ins_id = $('#adminformId').val();
            var agreement_license = $('#agreement_license').val();
            var agreement_state = $('#agreement_state').val();
            var commission_insurance_company = $('#commission_insurance_company').val();
            var commission_type_of_billing = $('#commission_type_of_billing').val();
            var ins_commission_rate = $('#ins_commission_rate').val();
            var commission_note = $('#commission_note').val();
            var commission_state = $('#stateoldRepresent').val();
            
            if (commission_insurance_company == null || commission_insurance_company == '') {
                alert("Please Fill All Required Field");
                return false;
            } else {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    url: "{{ route('agent.addempagentInsCommissionInfo') }}",
                    type: "post",
                    data: {
                        commission_insurance_company: commission_insurance_company,
                        commission_type_of_billing: commission_type_of_billing,
                        ins_commission_rate: ins_commission_rate,
                        commission_note: commission_note,
                        commission_state: commission_state,
                        agreement_license: agreement_license,
                        agreement_state: agreement_state,
                        id: ins_id
                    },
                    // dataType: "json",
                    success: function(response) {
                        $.ajax({
                            url: "{{ route('ajax-action') }}",
                            method: "POST",
                            data: {
                                message: "Commission added successfully"
                            },
                            success: function(response) {
                                // Reload the page after the Ajax request is successful
                                window.location.href = '{{url("employee/emplAgentedit/")."/".$agent->id}}?tab=11';
                            },
                            error: function(xhr, status, error) {
                                // Handle error if needed
                                console.error(xhr.responseText);
                            }
                        });

                    }
                });
            }
        }
    });

    $(document).ready(function () {
    $('[data-toggle="popover"]').popover({
        html: true 
    });
});


function editCommission(id) {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $.ajax({
        type: 'POST',
        url: '{{ route("empeditAgeCommissionInfo") }}',
        data: { id: id },
        success: function (data) {
             let licenseId = data[0]['agreement_license'];
            let agentId = {{ $agent->id }};
            // Populate fields
            $('#editcommission_note').val(data[0]['commission_note']);
            $('#editagreement_license').val(data[0]['agreement_license']).trigger('change.select2');
            $('#editagreement_state').val(data[0]['agreement_state']).trigger('change.select2');
            $('#editcommission_state').val(data[0]['statename'].split(',')).trigger('change');
            $('#edit_commission_insurance_company123').val(data[0]['commission_insurance_company']).trigger('change.select2'); 
            $('#bisineidget').val(data[0]['id']);
            $('#compnydata').val(data[0]['commission_insurance_company']);

            $.ajax({
                url: "{{ route('empget.agreement.states') }}",
                type: 'POST',
                data: {
                    licenseId: licenseId,
                    agentId: agentId,
                   
                },
                success: function (response) {
                    // Populate agreement_state dropdown
                    $('#editagreement_state').empty().append('<option value="">--Select--</option>');
                    $.each(response.states, function (key, value) {
                        $('#editagreement_state').append('<option value="' + key + '">' + value + '</option>');
                    });
                    $('#editagreement_state').val(data[0]['agreement_state']).trigger('change.select2');

                    // Populate company dropdown
                    $('#edit_commission_insurance_company123').empty().append('<option value="">--Select--</option>');
                    $.each(response.companies, function (index, company) {
                        $('#edit_commission_insurance_company123').append('<option value="' + company.id + '">' + company.company_name + '</option>');
                    });
                    $('#edit_commission_insurance_company123').val(data[0]['commission_insurance_company']).trigger('change.select2');
                },
                error: function () {
                    alert('Unable to fetch states and companies. Please try again.');
                }
            });

             $.ajax({
            type: "POST",
            url: "{{ route('empgetcompanyselectsate') }}",
            dataType: "json",
            data: {
                company_id: data[0]['commission_insurance_company'],
                _token: "{{ csrf_token() }}"
            },
            success: function (stateData) {
                console.log(stateData); // Log state options
                $('#stateoldRepresentedit').html(stateData);

                // Set selected states
                if (data[0]['statename']) {
                   let states = data[0]['statename'].split(',').map(item => item.trim());
                   $('#stateoldRepresentedit').val(states).trigger('change');

                } else {
                    $('#stateoldRepresentedit').val([]).trigger('change');
                }
            },
            error: function () {
                console.error("Error fetching states.");
            }
        });
            $('#editCommission1231').modal('show');
        },
        error: function (xhr, status, error) {
            console.error('Error fetching commission info:', error);
        }
    });
}


var table7 = $('#ConversationDataTable2').DataTable({
            dom: 'frtlip',
            "oLanguage": {
                "sSearch": "Search"
            },
            "columnDefs": [{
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
           
             buttons: [{
                    extend: 'copyHtml5',
                    text: '<img src="{{ asset('/public/admincss/img/icon_copy.png') }}">',
                    titleAttr: 'Copy',
                    exportOptions: {
                        columns: "thead th:not(.noExport)"
                    }
                },
                {
                    extend: 'excelHtml5',
                    text: '<img src="{{ asset('/public/admincss/img/icon_xlsx.png') }}">',
                    titleAttr: 'Excel',
                    exportOptions: {
                        columns: "thead th:not(.noExport)"
                    }
                },
                {
                    extend: 'csvHtml5',
                    text: '<img src="{{ asset('/public/admincss/img/icon_csv.png') }}">',
                    titleAttr: 'CSV',
                    exportOptions: {
                        columns: "thead th:not(.noExport)"
                    }
                },
                {
                    extend: 'pdfHtml5',
                    text: '<img src="{{ asset('/public/admincss/img/icon_pdf.png') }}">',
                    titleAttr: 'PDF',
                    exportOptions: {
                        columns: "thead th:not(.noExport)"
                    }
                },
                {
                    extend: 'print',
                    text: '<img src="{{ asset('/public/admincss/img/icon_print.png') }}">',
                    titleAttr: 'Print',
                    exportOptions: {
                        columns: "thead th:not(.noExport)"
                    }
                }
            ]
        });
</script>

<script>
    // Set the hidden state field when the profession option is selected
    $('#typeofinsurance').change(function() {
        var selectedOption = $(this).find(':selected');
        var selectedState = selectedOption.data('state');
        $('#insuranceState').val(selectedState);
    });

    // Submit the form via AJAX
    $('#primaryAddcontactproduct11111').submit(function(event) {
        event.preventDefault();

        var valid = $(this).valid(); // Assuming you are using jQuery validation
        if (valid) {
            var formData = $(this).serialize(); // Serialize all form data

            $.ajax({
                url: "{{ route('agent.empaddagentproductlice') }}",
                type: "POST",
                data: formData, // Send the serialized form data
                success: function(response) {
                    if(response.data) {
                        alert(response.message);
                        window.location.href = '{{url("employee/empagent/")."/".$agent->id}}/edit?tab=5';
                    }
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                    alert("There was an error saving the data. Please try again.");
                }
            });
        }
    });
</script>

<script>
  

    function Fillcontactedit(checkbox) {
        if (checkbox.checked) {
            // Get values from basic address fields
            var address1 = $('#basic_address1').val();
            var address2 = $('#basic_address2').val();
            var country = $('#basic_country').val();

            // Set values to edit address fields and make them readonly
            $('#edit_address1').val(address1).attr('readonly', true);
            $('#edit_countries_states1').val(country).attr('readonly', true);
            $('#edit_address2').val(address2).attr('readonly', true);
        } else {
            // Clear values and make fields editable
            $('#edit_address1').val('').removeAttr('readonly');
            $('#edit_address2').val('').removeAttr('readonly');
            $('#edit_countries_states1').val('').removeAttr('readonly');
        }
    }

</script>

<script>
   function Fillcityedit(checkbox) {
    if (checkbox.checked) {
        // Fetch basic values
        var city = $('#basic_city').val();
        var state = $('#basic_state').val() || $('#stateold').val(); // Default to `stateold` if `basic_state` is undefined
        var zip = $('#basic_zip').val();

        // Set values and make fields readonly
        $('#edit_city').val(city).attr('readonly', true);
        $('#edit_state').val(state).attr('readonly', true);
        $('#edit_zip').val(zip).attr('readonly', true);
    } else {
        // Clear values and make fields editable
        $('#edit_city').val('').removeAttr('readonly');
        $('#edit_state').val('').removeAttr('readonly');
        $('#edit_zip').val('').removeAttr('readonly');
    }
}



</script>

<script>
   function Filltelephoneedit(checkbox) {
    const fields = [
        { basic: '#basic_telephone1', edit: '#edit_telephone1' },
        { basic: '#basic_telephone2', edit: '#edit_telephone2' },
        { basic: '#basic_telephone_type1', edit: '#edit_telephone_type1' },
        { basic: '#basic_telephone_type2', edit: '#edit_telephone_type2' },
        { basic: '#basic_ext1', edit: '#edit_ext1' },
        { basic: '#basic_ext2', edit: '#edit_ext2' },
        { basic: '#basic_fax', edit: '#edit_fax' },
    ];

    if (checkbox.checked) {
        // Copy values and set readonly
        fields.forEach(field => {
            const value = $(field.basic).val();
            $(field.edit).val(value).attr('readonly', true);
        });
    } else {
        // Clear values and remove readonly
        fields.forEach(field => {
            $(field.edit).val('').removeAttr('readonly');
        });
    }
}


function Fillemailedit(checkbox) {
    const basicEmailField = '#basic_email';
    const editEmailField = '#edit_email';

    if (checkbox.checked) {
        // Copy the email from basic to edit and set it to readonly
        const email = $(basicEmailField).val();
        $(editEmailField).val(email).attr('readonly', true);
    } else {
        // Clear the edit email field and make it editable
        $(editEmailField).val('').removeAttr('readonly');
    }
}

</script> 

<script type="text/javascript">
        $(document).ready(function() {
            var table = $('#ContactDataTablebondproduct').DataTable({
                dom: 'frtlip', // Removed 'B' from 'Bfrtlip'
                "columnDefs": [{
                    "searchable": true,
                    "orderable": true,
                    "targets": 0
                }],
            });

            var table = $('#CommissionDataTable').DataTable({
                dom: 'frtlip', // Removed 'B' from 'Bfrtlip'
                "columnDefs": [{
                    "searchable": true,
                    "orderable": true,
                    "targets": 0
                }],
            });
        });
</script>
<!-- 
<script type="text/javascript">
        $(document).ready(function() {
            var table = $('#historyDataTable').DataTable({
                dom: 'frtlip',
                "columnDefs": [{
                    "searchable": true,
                    "orderable": true,
                    "targets": 0
                }],
            });
        });
</script> -->
<script>

    function myFunctioncheckbox() {

  // Get the checkbox

  var checkBox = document.getElementById("myCheck");

  // Get the output text

  var text = document.getElementById("questionbox");

  // If the checkbox is checked, display the output text

  if (checkBox.checked == true){

    text.style.display = "block";

} else {

    text.style.display = "none";

}

}

function myFscfunction() {

  // Get the checkbox

  var checkBox = document.getElementById("isfsc");

  // Get the output text

  var text = document.getElementById("myFscfunction");

  // If the checkbox is checked, display the output text

  if (checkBox.checked == true){

    text.style.display = "block";

} else {

    text.style.display = "none";

}

}
document.addEventListener("DOMContentLoaded", function() {
    myFscfunction();
});

function editAgent(id) {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $.ajax({
        type: 'POST',
        url: '{{ route("eeditAgenteeInfo") }}',
        data: { id: id },
        success: function (data) {
            console.log(data);
            
            $('#editfname').val(data.returnValue.fname);
            $('#editid').val(data.returnValue.id);
            $('#editmname').val(data.returnValue.mname);
            $('#editlname').val(data.returnValue.lname);
            $('#editaddress1').val(data.returnValue.address1);
            $('#editbasic_address2').val(data.returnValue.address2);
            $('#editbasic_country').val(data.returnValue.country);
            $('#editbasic_city').val(data.returnValue.city);
            $('#editstates').val(data.returnValue.state);
            $('#editzip').val(data.returnValue.zip);
            $('#edittelephone').val(data.returnValue.telephone1);
            $('#edittelephone_type1').val(data.returnValue.telephone_type1);
            $('#editext1').val(data.returnValue.ext1);
            $('#edittelephone2').val(data.returnValue.telephone2);
            $('#edittelephone_type2').val(data.returnValue.telephone_type2);
            $('#editext2').val(data.returnValue.ext2);
            $('#editfax').val(data.returnValue.fax);
            $('#editemail').val(data.returnValue.email);
            $('#edittypes').val(data.returnValue.usertype);


            $('#editeducation_fields').html(''); // Clear existing fields

            if(data.returnValue.telephone_type1 == 'Mobile'){
                document.getElementById('editext1').setAttribute('readonly', true);
            } else {
                document.getElementById('editext1').removeAttribute('readonly');
            }

            if(data.returnValue.telephone_type2 == 'Mobile'){
                document.getElementById('editext2').setAttribute('readonly', true);
            } else {
                document.getElementById('editext2').removeAttribute('readonly');
            }

            if (data.returnValue2 && data.returnValue2.length > 0) {
            const licenseCount = data.returnValue2.length;
            data.returnValue2.forEach(function (licenseData, index) {
                appendEditEducationField(licenseData, licenseCount, index + 1); 
            });
        }

            $('#myModalagentedit').modal('show');
        },
        error: function (xhr, status, error) {
            console.error('Error fetching commission info:', error);
        }
    });
}

var editRoom = 0;

function appendEditEducationField(licenseData, licenseCount, currentIndex) {
    editRoom++;

    var div = document.createElement('div');
    div.setAttribute('class', 'form-group removeclass' + editRoom);

    var fileLink = '';
    if (licenseData.agentfile) {
        fileLink = `<a href="{{ asset('agentfile') }}/${licenseData.agentfile}" target="_blank" style="margin-left:10px; display:inline-block;">View</a>`;
    }

    var options = `
        <option value=''>Select</option>
         <option value='Health' ${licenseData.profession === 'Health' ? 'selected' : ''}>Health</option>
        <option value='Life' ${licenseData.profession === 'Life' ? 'selected' : ''}>Life</option>
       
        <option value='Property & Casualty' ${licenseData.profession === 'Property & Casualty' ? 'selected' : ''}>Property & Casualty</option>
        <option value='All Three' ${licenseData.profession === 'All Three' ? 'selected' : ''}>All Three</option>
    `;

    var stateOptions = `<option value=''>Select</option>`;
    @foreach(DB::table('statemaster')->get() as $related)
        stateOptions += `<option value='{{ $related->code }}' ${licenseData.state === '{{ $related->code }}' ? 'selected' : ''}>{{ $related->code }}</option>`;
    @endforeach

    div.innerHTML = `
        <div class='share_tabs'>
                <label class='control-label col-md-3 col-xs-3 text-right' style='width: 21%!important;padding-top: 21px !important;'><strong>Type of License:</strong></label>
             <div class="col-md-9 col-xs-9"  style="padding: 0;">
                <div class='col-md-1' style='margin-top:5px;width: 226px; '>
                    <select name='agent[${editRoom}][position]' class='form-control-insu agent_position_select' required>${options}</select>
                </div>
                <div class='col-md-1 pr-0' style='margin-top: 5px;width: 127px;'>
                    <select name='agent[${editRoom}][agentstate]' class='form-control-insu agent_position_select' required>${stateOptions}</select>
                </div>
                <div class='col-md-1' style='margin-top: 5px;width: 124px;  '>
                    <input type='text' class='form-control' name='agent[${editRoom}][licensenumber]' value='${licenseData.license || ''}' placeholder='License #'>
                </div>
                <div class='col-md-1' style='margin-top: 5px;width: 164px;  '>
                    <input type='text' class='form-control showexplinceid1' name='agent[${editRoom}][efflicensedate]' id='agent[${editRoom}][efflicensedate]' value='${licenseData.effectivedate || ''}' placeholder='EFF license date'>
                </div>
                <div class='col-md-1' style='margin-top: 5px;width: 167px; '>
                    <input type='text' class='form-control showexplinceid1' name='agent[${editRoom}][explicensedate]' id='agent[${editRoom}][explicensedate]' value='${licenseData.duedate || ''}' placeholder='Exp license date'>
                </div>
                <div class='col-md-2' style='margin-top: 5px;width: 143px; '>
                <input type='file' class='form-control' name='agent[${editRoom}][agentfile]' value='${licenseData.agentfile || ''}'>
                </div>
                ${fileLink}
                ${currentIndex === licenseCount ? `
                    <div class='col-md-1' style='float: lrft; '>
                        <button class="btn btn-success addbtn" type="button" onclick="editeducation_fields(this);" style="color: white;margin-top: 16px;width: 34px;    margin: 5px 0 !important;"> <i class="fa fa-plus"></i> </button>
                    </div>` : ''}
            </div>
        </div>
    `;

    document.getElementById('editeducation_fields').appendChild(div);

    $(".showexplinceid1").datepicker({
        format: 'mm/dd/yyyy',
        todayHighlight: true,
        autoclose: true
    });

    document.getElementById(`agent[${editRoom}][efflicensedate]`).addEventListener('input', formatDate);
    document.getElementById(`agent[${editRoom}][explicensedate]`).addEventListener('input', formatDate);

    function formatDate(e) {
        var input = e.target.value.replace(/\D/g, '');
        var formattedDate = '';

        if (input.length > 8) input = input.slice(0, 8);
        if (input.length <= 2) {
            formattedDate = input;
        } else if (input.length <= 4) {
            formattedDate = input.slice(0, 2) + '/' + input.slice(2);
        } else {
            formattedDate = input.slice(0, 2) + '/' + input.slice(2, 4) + '/' + input.slice(4);
        }

        e.target.value = formattedDate;
    }
}
function editeducation_fields(button) {
    const parentRow = button.closest('.form-group'); // get the current row
    const licenseData = {}; // empty/default data for new row
    editRoom++;

    var div = document.createElement('div');
    div.setAttribute('class', 'form-group removeclass' + editRoom);

    const rdiv = 'removeclass' + editRoom;

    var fileLink = '';

    var options = `
        <option value=''>Select</option>
        <option value='Life'>Life</option>
        <option value='Health'>Health</option>
        <option value='Property & Casualty'>Property & Casualty</option>
        <option value='All Three'>All Three</option>
    `;

    var stateOptions = `<option value=''>Select</option>`;
    @foreach(DB::table('statemaster')->get() as $related)
        stateOptions += `<option value='{{ $related->code }}'>{{ $related->code }}</option>`;
    @endforeach

    div.innerHTML = `
        <div class='share_tabs removeclass${editRoom}''>
            <div class=''>
                <label class='control-label col-md-3 col-xs-3 text-right' style='width: 21%!important;padding-top: 21px !important;'><strong>Type of License:</strong></label>
            </div>
            <div class="col-md-9 col-xs-9"  style="padding: 0;">
                <div class='col-md-1' style='margin-top: 5px;width: 226px;'>
                    <select name='agent[${editRoom}][position]' class='form-control-insu agent_position_select' required>${options}</select>
                </div>
                <div class='col-md-1 pr-0' style='margin-top: 5px;width: 127px;'>
                    <select name='agent[${editRoom}][agentstate]' class='form-control-insu agent_position_select' required>${stateOptions}</select>
                </div>
                <div class='col-md-1' style="margin-top: 5px;width: 124px; ">
                    <input type='text' class='form-control' name='agent[${editRoom}][licensenumber]' placeholder='License #'>
                </div>
                <div class='col-md-1' style='margin-top: 5px;width: 164px; '>
                    <input type='text' class='form-control showexplinceid1' name='agent[${editRoom}][efflicensedate]' id="edit${editRoom}eff" placeholder='EFF license date'>
                </div>
                <div class='col-md-1' style='margin-top: 5px;width: 167px; '>
                    <input type='text' class='form-control showexplinceid1' name='agent[${editRoom}][explicensedate]' id="edit${editRoom}exp" placeholder='Exp license date'>
                </div>
                <div class='col-md-2' style='margin-top: 5px;width: 143px;'>
                    <input type='file' class='form-control' name='agent[${editRoom}][agentfile]'>
                </div>
                <div class='col-md-1' style='float: left;'>
                    <button class='btn btn-danger' type='button' onclick="remove_education_fields('${rdiv}')" style='color: white;width: 34px;padding: 4px;    margin: 5px 0 !important;'>
                        <i class='fa fa-minus' style="margin-left: 0px;"></i>
                    </button>
                </div>
            </div>
        </div>
    `;
    

    parentRow.insertAdjacentElement('afterend', div);

    function remove_education_fields(rid) {
        document.querySelector('.' + rid).remove();
    }

    $(".showexplinceid1").datepicker({
        format: 'mm/dd/yyyy',
        todayHighlight: true,
        autoclose: true
    });

    document.getElementById(`edit${editRoom}eff`).addEventListener('input', formatDate);
    document.getElementById(`edit${editRoom}exp`).addEventListener('input', formatDate);

    function formatDate(e) {
        var input = e.target.value.replace(/\D/g, '');
        var formattedDate = '';

        if (input.length > 8) input = input.slice(0, 8);
        if (input.length <= 2) {
            formattedDate = input;
        } else if (input.length <= 4) {
            formattedDate = input.slice(0, 2) + '/' + input.slice(2);
        } else {
            formattedDate = input.slice(0, 2) + '/' + input.slice(2, 4) + '/' + input.slice(4);
        }

        e.target.value = formattedDate;
    }
}

$('#telone').on('change', function () {
    var tel1 = $('#telone').val();
    if(tel1 == 'Mobile'){
        document.getElementById('exttel1').setAttribute('readonly', true);
    } else {
        document.getElementById('exttel1').removeAttribute('readonly');
    }
});
$('#teltwo').on('change', function () {
    var tel2 = $('#teltwo').val();
    if(tel2 == 'Mobile'){
        document.getElementById('exttel2').setAttribute('readonly', true);
    } else {
        document.getElementById('exttel2').removeAttribute('readonly');
    }
});

$('#edittelephone_type1').on('change', function () {
    var tel1 = $('#edittelephone_type1').val();
    if(tel1 == 'Mobile'){
        document.getElementById('editext1').setAttribute('readonly', true);
    } else {
        document.getElementById('editext1').removeAttribute('readonly');
    }
});
$('#edittelephone_type2').on('change', function () {
    var tel2 = $('#edittelephone_type2').val();
    if(tel2 == 'Mobile'){
        document.getElementById('editext2').setAttribute('readonly', true);
    } else {
        document.getElementById('editext2').removeAttribute('readonly');
    }
});
$('#types').on('change', function () {
    var types = $('#types').val();
    if(types == 'Agent'){
        $('.licdiv').show();
    } else {
        $('.licdiv').hide();
    }
});
$('#edittypes').on('change', function () {
var types = $('#edittypes').val();
        if(types == 'Agent'){
            $('#editeducation_fields').show();
        } else {
            $('#editeducation_fields').hide();
        }
});
$(document).on('click', '.Eandoinsedit', function () {
    var id = $(this).data('id');

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $.ajax({
        type: "POST",
        url: "{{ route('editeandoinsget') }}", // Laravel route
        dataType: "json",
        data: {
            id: id
        },
        success: function (data) {
            console.log("Success:", data);
            $('#editids').val(data.id);
            $('#edit_company_name').val(data.company_name);
            $('#edit_coverage_amount').val(data.coverage_amount);
            $('#edit_policy_start_date').val(data.policy_start_date);
            $('#edit_policy_end_date').val(data.policy_end_date);
        },
        error: function (xhr, status, error) {
            console.error("Error:", error);
            alert("Failed to update email.");
        }
    });
});

$(document).on('input', '#clientid', function () {
    
    var id = $('#clientid').val();

    $.ajax({
        type: 'get',
        url: '{!!URL::to('empgetclient')!!}',
        data: {
            id: id,
        },
        success: function(response) {
            console.log(response.clientid); 
            if (response.clientid) {
            $('#accoutingLinks').show();
                var thru = '{{ urlencode("Financial Service Center") }}';

                var newLink = 'https://v21accounting.com/admin/login?file=' 
                              + response.clientid 
                              + '&thru=' + thru;

                // Update the href attribute
                $('#accoutingLink').attr('href', newLink).show();
            } else {
                $('#accoutingLinks').hide();
                $('#accoutingLink').attr('href', '#').hide();
            }
        }
    });
});

var id = $('#clientid').val();

$.ajax({
    type: 'get',
    url: '{!!URL::to('empgetclient')!!}',
    data: {
        id: id,
    },
    success: function(response) {
        console.log(response.clientid); 
        if (response.clientid != "") {
        
        $('#accoutingLinks').show();
        
            var thru = '{{ urlencode("Financial Service Center") }}';

            var newLink = 'https://v21accounting.com/admin/login?file=' 
                            + response.clientid 
                            + '&thru=' + thru;

            // Update the href attribute
            $('#accoutingLink').attr('href', newLink).show();
        } else {
            $('#accoutingLinks').hide();
            $('#accoutingLink').attr('href', '#').hide();
        }
    }
});
</script>
<script>
$("input[data-type='currencyss']").on({
        keyup: function() {
            formatCurrencyss($(this));
        },
        blur: function() {
            formatCurrencyss($(this), "blur");
        }
    });
 
    function formatNumberss(n) {
        // format number 1000000 to 1,234,567
        return n.replace(/\D/g, "").replace(/\B(?=(\d{3})+(?!\d))/g, ",")
    }
 
    function formatCurrencyss(input, blur) {
        // appends $ to value, validates decimal side
        // and puts cursor back in right position.
        // get input value
        var input_val = input.val();
        // don't validate empty input
        if (input_val === "") {
            return;
        }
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
            left_side = formatNumberss(left_side);
            // validate right side
            right_side = formatNumberss(right_side);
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
            input_val = formatNumberss(input_val);
            input_val = input_val;
            // final formatting
            if (blur === "blur") {
                input_val += "";
            }
        }
        // send updated string to input
        input.val(input_val);
        // put caret back in the right position
        var updated_len = input_val.length;
        caret_pos = updated_len - original_len + caret_pos;
        input[0].setSelectionRange(caret_pos, caret_pos);
    }
</script>

<style>.dataTables_filter label input {
    margin-left: 10px;
    border: 2px solid #222;
    padding: 2px 23px;
}
</style>


@endsection()