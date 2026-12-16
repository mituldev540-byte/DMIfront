@extends('employee.employeelayouts.app')

@php

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\URL;

@endphp

@section('main-content')



@if(session('success'))

    <div class="alert alert-success">

        {{ session('success') }}

    </div>

@endif





<style type="text/css">

    input#Mon, input#Tue, input#Wed, input#Thu, input#Fri, input#Sat, input#Sun {

    position: relative !important;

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

div#empexample_info {

    display: none;

}

a:hover, a:active, a:focus {

    outline: none;

    text-decoration: none;

    color: #72afd2;

}

a i.fa.fa-edit:hover, button i.fa.fa-edit:hover {

    background: #3db0e1 !important;

    color: #fff !important;

}

    label.control-label.col-lg-4.col-md-3 {

    margin-top: 3px;

}

    .form-control:not(select):active, .form-control:not(select):focus, .form-control:not(select):focus:active {

    background-color: rgb(255,250,205) !important;

}

/* .form-control {

    color: #000000;

    font-size: 14px;

    height: 34px;

    padding-left: 0px !important;

} */

    .nav-tabs > li > a:hover {

    border-color: #075387;

    color: #075387;

    background-color: #0cd1f1 !important;

}

    .btn-primary1 {

        border: 0.6px solid #0F2A70 !important;

        background: #1885f2 !important;

        display: block;

        border-radius: 11px !important;

        width: 100%;

        font-size: 16px;

        font-weight: bold;

        color: #fff;

        padding: 6px 0;

        margin-bottom: 20px;

        text-align: center;

    }



    .btn-danger {

        border: none;

        background: #c10b29 !important;

        display: block;

        border-radius: 0 !important;

        width: 100%;

        font-size: 16px;

        font-weight: bold;

        color: #fff !important;

        padding:0;

        margin-bottom: 0px;

        text-align: center;

    }



    .form-tab {



        margin-top: 8px !important;



    }







    .btn-warning {



        background-color: #52b6ef !important;



        border-color: #52b6ef !important;



    }







    .btn-warning:hover {



        background-color: #52b6ef !important;



        border-color: #52b6ef !important;



    }



    .list_div {



        display: flex;



        flex-direction: row;



        justify-content: flex-start;



        align-items: center;



    }



    .holiday_check {



        top: -12px;



    }



    .content .form-horizontal .control-label {



        padding-top: 2px !important;







    }



    .list_div1 .control-label {



        margin-bottom: 10px;



        width: 185px;



        text-align: left;



        padding-top: 0px;



    }



    .content input[type=checkbox]+label {



        height: 15px;



    }



    .box_area1 h3 {



        font-size: 20px;



        font-weight: 500;



        padding-bottom: 6px;



        border-bottom: #d6d6d6 solid 1px;



        margin-bottom: 14px;



    }



    .list_div1 {



        display: block;



        flex-direction: row;



        justify-content: flex-start;



        align-items: flex-start;



        margin-bottom: 8px;



    }



    .box_area1 {



        background: #eae7e7;



        border: #ddd solid 1px;



        padding: 10px;



        margin-bottom: 15px;



    }



    .list_div1 label span {



        display: block;



        font-size: 13px;



        color: #484747;



        font-weight: 600 !important;



    }



    .comman_div {



        padding-right: 0px;



    }



    .div_flex {



        display: flex;



        flex-direction: row;



        justify-content: flex-start;



        align-items: center;



    }



    .form-control {



        height: 34px !important;



    }







    .form-tab label {



        padding: 0px 0;



    }







    .Div_User_Right .tabnew {



        padding: 0px 10px 0px 10px !important;



        background: #e6e6e6 !important;



        border: 1px solid #3598dc !important;



        border-bottom: 0px solid #e6e6e6 !important;



    }







    .Div_User_Right .usergihtsbox .nav-tabs>li {



        margin-left: 0px !important;



        border-radius: 5px 5px 0px 0px !important;



        overflow: hidden !important;



        margin-right: 5px !important;



        background: #e6e6e6;



        width: auto !important;



    }



    textarea.form-control {

    height: 34px !important;

}



    .Div_User_Right .usergihtsbox .nav-tabs>li a {



        border: 1px solid #a9a9a9;



        border-radius: 5px 5px 0 0;



        border-bottom: 0px;



        cursor: default;



    }







    .table>thead:first-child>tr:first-child>th {



        padding: 3px;



    }







    .Div_User_Right .usergihtsbox .nav-tabs>li {



        margin-left: 0px !important;



        border-radius: 5px 5px 0px 0px !important;



        overflow: hidden !important;



        margin-right: 5px !important;



        background: #e6e6e6;



        width: auto !important;



    }







    .Div_User_Right .nav-tabs>li>a {



        background: #e6e6e6 !important;



    }







    .Div_User_Right .tabnew>li.active>a {



        background: #fff !important;



        border-radius: 5px 5px 0px 0px !important;



        border-bottom: 0px !important;



    }







    .Div_User_Right .nav>li>a {



        position: relative;



        display: block;



        padding: 5px 10px !important;



    }







    .userpermissionbox .row {



        border-bottom: 1px solid #ccc;



        margin-bottom: 10px;



        padding-bottom: 10px;



    }







    .userpermissionbox .row label.perttl {



        padding-top: 5px;



        border-right: 1px solid #ccc;



        padding-right: 20px;



        margin-bottom: 0px;



        height: 29px;



    }







    .chkboxtab {



        margin: 0px;



        padding: 0px;



        list-style-type: none;



        display: flex;



        flex-direction: row;



        justify-content: flex-start;



    }







    .chkboxtab li {



        list-style-type: none !important;



        border-radius: 3px;



        padding: 3px 10px 0px 5px;



        margin: 0px 5px;



    }







    .select2-input {



        width: 100% !important;



    }



































    .control-label {



        text-align: right;



    }







    .toggle-password {



        position: absolute;



        right: 23px;



        top: 10px;



    }







    .card-header {



        border: 2px solid #727ebe;



        background: linear-gradient(90deg, #717bbb, #85c1ff);



        border-radius: 0px;



        font-size: 16px;



        padding: 8px 10px;



        margin-bottom: 2px;



        font-weight: 600;

        display: flex;

        width: 100%;



    }







    .file-upload input[type=file] {



        display: none;



    }







    .btn-primary {



        background-color: #3c8dbc !important;



    }







    .card-title {



        color: #fff;



    }







    .tab_border_bottom {



        border-bottom-left-radius: 15px !important;



        border-bottom-right-radius: 15px !important;



    }







    .active-width {



        width: 100px;



        float: right;



        margin-bottom: 0;



        margin-right: 10px !important;



        margin-top: -33px;



    }







    .has-error .form-control {



        border-color: #fb3b37;



    }







    .has-error .help-block {



        color: #fb3b37;



    }







    #additional_attach,



    #additional_attach_1,



    #additional_attach_2 {



        width: 100%;



    }







    .btn.btn-danger.pull-right {



        margin-right: 0;



    }







    .share_tabs_main {



        margin-bottom: 10px;



    }







    .addMore {



        margin-right: 0;



    }







    .input_fields_wrap_1 .remove {



        display: none;



    }







    .input_fields_wrap .ad {



        display: none;



    }







    .input_fields_wrap_1 .ad {



        display: block;



    }







    .btn {



        margin-right: 4px;



    }







    .new_company_name {



        background: #fff;



        padding: 1px 0 !important;



    }







    li {



        list-style: none;



    }







    .error {



        color: #fb3b37 !important;



        font-weight: 700 !important;



        text-align: left !important;



    }







    .error.form-control {



        border-color: #fb3b37;



    }







    .nav-tabs>li {



        width: 20% !important;

        margin-bottom: 5px;



    }







    .employee-tab>li {



        width: 20%;



    }










    .nav-tabs1>li.active>a,



    .nav-tabs1>li.active>a:focus,



    .nav-tabs1>li.active>a:hover {



        background: #075387 !important;



        color: #ffffff !important;



        border: 1px solid #29abe2 !important;



    }







    .nav-tabs1>li>a:hover {



        background: #e0f1fd !important;



        color: #29abe2 !important;



    }







    .nav-tabs1.nav-justified>li>a {



        border: 1px solid #29abe2 !important;



        color: #29abe2;



    }







    ul.nav.nav-tabs.nav-tabs1.nav-justified li {



        margin-bottom: 0px !important;



        width: 35% !important;



    }







    .mt-50px {



        margin-top: 50px;



    }







    .border-left-grey {



        border-left: 1px solid #cdc9c9;



    }







    .border-bottom-grey {



        border-bottom: 1px solid #cdc9c9;



        padding: 5px 10px;



    }







    input[type=checkbox],



    input[type=radio] {



        margin: 5px 5px 0;



    }







    .table-bordered>thead>tr>th,



    .table-bordered>tbody>tr>th,



    .table-bordered>tfoot>tr>th,



    .table-bordered>thead>tr>td,



    .table-bordered>tbody>tr>td,



    .table-bordered>tfoot>tr>td {



        border: 1px solid #000000;



    }







    .table-bordered {



        border: 1px solid #000;



    }







    .form-tab {



        margin-top: 8px;



        margin-bottom: 0px !important;



    }







    .employee-tab {



        display: flex;



        justify-content: space-between;



        flex-wrap: wrap;



    }







    .Red {



        background-color: red;



        color: #fff !important;



    }







    .Green {



        background-color: green !important;



        color: #fff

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

</style>



<style>

    .help-block strong {



        color: #bd2626;



    }







    .help-block {



        color: #bd2626;



    }







    .nav-tabs.nav-justified>li {



        display: inline-block;



        width: 20%;



    }



    .nav-justified {



        display: flex;



        justify-content: space-between;



        flex-wrap: wrap;



    }



    .form-tab label {



        padding: 0px 0px !important;



    }



    .input-symbol-percent {



        position: relative;



    }



    .input-symbol-percent input {



        padding-left: 15px !important;



    }



    /* .input-symbol-percent:after {



        position: absolute;



        top: 3px;



        content: "$";



        left: 5px;



        font-size: 19px;



    } */

</style>

<style>

    #Daybox2.chkboxtab li .chklabel {

        text-align: center;

        margin-top: -26px;

        padding-left: 6px;

        float: left;

    }



    #Daybox1 {

        margin-left: 0 !important;

        margin-top: 0 !important;

    }



    /* #Dayboxm,

    #Dayboxt,

    #Dayboxw,

    #Dayboxth,

    #Dayboxf,

    #Dayboxs {

        margin-left: 25% !important;

    } */



    #Daybox1 .row.appendclass .col-md-3,

    #Dayboxm .row.appendclass .col-md-3,

    #Dayboxt .row.appendclass .col-md-3,

    #Dayboxw .row.appendclass .col-md-3,

    #Dayboxth .row.appendclass .col-md-3,

    #Dayboxf .row.appendclass .col-md-3,

    #Dayboxs .row.appendclass .col-md-3 {

        width: 90px !important;

        padding-right: 0;

    }



    #Daybox1 .row.appendclass .col-md-3:nth-child(3),

    #Dayboxm .row.appendclass .col-md-3:nth-child(3),

    #Dayboxt .row.appendclass .col-md-3:nth-child(3),

    #Dayboxw .row.appendclass .col-md-3:nth-child(3),

    #Dayboxth .row.appendclass .col-md-3:nth-child(3),

    #Dayboxf .row.appendclass .col-md-3:nth-child(3),

    #Dayboxs .row.appendclass .col-md-3:nth-child(3) {

        padding-left: 0;

    }



    #Daybox1 .row.appendclass .col-md-1:nth-child(2),

    #Dayboxm .row.appendclass .col-md-1:nth-child(2),

    #Dayboxt .row.appendclass .col-md-1:nth-child(2),

    #Dayboxw .row.appendclass .col-md-1:nth-child(2),

    #Dayboxth .row.appendclass .col-md-1:nth-child(2),

    #Dayboxf .row.appendclass .col-md-1:nth-child(2),

    #Dayboxs .row.appendclass .col-md-1:nth-child(2) {

        text-align: center;

        padding: 5px !important;

        width: 40px !important;

    }



    #Daybox1 li,

    #Dayboxm li,

    #Dayboxt li,

    #Dayboxw li,

    #Dayboxth li,

    #Dayboxf li,

    #Dayboxs li {

        margin: 0;

        padding: 0 !important;

    }



    #day4,

    #day5,

    #day6,

    #day7 {

        margin-left: 420px !important;

        margin-top: -28px !important;

    }



    #appointment_work li {

        display: flex;

        align-items: center;

        white-space: nowrap;

    }



    /* div.dataTables_wrapper div.dataTables_length label {

        padding-top: 8px;

    } */



    div.dataTables_wrapper div.dataTables_filter input {

        width: auto !important;

    }



    #Daybox1 li,

    #Dayboxm li,

    #Dayboxt li,

    #Dayboxw li,

    #Dayboxth li,

    #Dayboxf li,

    #Dayboxs li {

        width: 28px !important;

    }



    #Dayboxm label,

    #Dayboxt label,

    #Dayboxw label,

    #Dayboxth label,

    #Dayboxf label,

    #Dayboxs label {

        margin: 0 !important;

    }



    @media (max-width:1300px) {



        #Daybox1 .appendclass>.col-md-4,

        #Dayboxm .appendclass>.col-md-4,

        #Dayboxt .appendclass>.col-md-4,

        #Dayboxw .appendclass>.col-md-4,

        #Dayboxth .appendclass>.col-md-4,

        #Dayboxf .appendclass>.col-md-4,

        #Dayboxs .appendclass>.col-md-4 {

            width: 230px;

        }

    }



    @media (max-width: 991px) {



        #Daybox1 .row.appendclass,

        #Dayboxm .row.appendclass,

        #Dayboxt .row.appendclass,

        #Dayboxw .row.appendclass,

        #Dayboxth .row.appendclass,

        #Dayboxf .row.appendclass,

        #Dayboxs .row.appendclass {

            display: flex;

        }



        /* #Dayboxth,

        #Dayboxf,

        #Dayboxs {

            margin-top: 35px !important;

        } */



        #Daybox1,

        #Dayboxm,

        #Dayboxt,

        #Dayboxw,

        #Dayboxth,

        #Dayboxf,

        #Dayboxs {

            display: flex;

        }





        #day1, #day21, #day3, #day4, #day5, #day6, #day7 {margin-left: 0 !important;margin-top: 0 !important;}

    }



    @media (max-width: 767px) {



        /* #day4,

        #day5,

        #day6,

        #day7 {

            margin-left: 410px !important;

        } */

    }



    @media (max-width: 480px) {



        #Daybox1 .row.appendclass,

        #Dayboxm .row.appendclass,

        #Dayboxt .row.appendclass,

        #Dayboxw .row.appendclass,

        #Dayboxth .row.appendclass,

        #Dayboxf .row.appendclass,

        #Dayboxs .row.appendclass {

            display: flex;

            flex-wrap: wrap;

        }



        #Daybox2.chkboxtab li .chklabel {

            margin-top: 0px;

        }



        /* #day4,

        #day5,

        #day6,

        #day7 {

            margin-left: 240px !important;

            margin-top: -20px !important;

        } */



        #Daybox1 .row.appendclass .col-md-3,

        #Dayboxm .row.appendclass .col-md-3,

        #Dayboxt .row.appendclass .col-md-3,

        #Dayboxw .row.appendclass .col-md-3,

        #Dayboxth .row.appendclass .col-md-3,

        #Dayboxf .row.appendclass .col-md-3,

        #Dayboxs .row.appendclass .col-md-3 {

            width: 120px !important;

            padding-right: 0;

        }

    }

</style>

<style>

    /* == */

    .table>thead>tr>th {

        white-space: nowrap;

    }



    .btn-box {

        display: flex;

        margin-top: 10px;

    }



    .btn-box button {

        margin: 0 !important;

    }



    .btn-box a {

        margin: 0 !important;

        margin-left: 15px !important;

    }



    .d-sign {

        position: relative;

        display: inline-block;

    }



    /* .d-sign::after {

        position: absolute;

        top: 3px;

        content: "$";

        left: 5px;

        font-size: 19px;

        top: 50%;

        transform: translateY(-50%);

    } */



    .d-sign input {

        margin: 0;

    }



    .card-header.accordion__question .card-title {

        color: #fff !important;

    }



    .rules-box {

        display: flex;

        justify-content: center;

        flex-wrap: wrap;

        width: 100%;

    }



    .other-box .table>tbody>tr>td {

        line-height: 1.2 !important;

    }



    .table-responsive {

        width: 100%;

        border: none !important;

    }



    #note1 .tabbable-custom .nav li {

        width: 30% !important;

    }

    input[type="checkbox"], input[type="radio"] {

    width: 20px;

    height: 20px;

    position: absolute;

    margin-right: 35px;

}

    #note1 .tabbable-custom .nav {

        display: flex;

        flex-wrap: wrap;

        row-gap: 5px;

        justify-content: center;

    }

    .nav-justified > li > a, .nav-tabs > li > a, .nav-tabs.nav-justified > li > a {

    font-size: 16px;

    padding: 5px 0;

    padding-top: 3px;

    line-height: 25px;

}

    .file-upload.btn.btn-primary {

        position: relative;

        width: 160px;

        text-align: left;

        color: #444 !important;

        font-weight: 600 !important;

        background: linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;

        border: 1px solid #e2a616 !important;

        padding: 5px 10px !important;

        font-size: 16px !important;

    }



    .file-upload.btn.btn-primary input {

        position: absolute;

        top: 0;

        left: 0;

        visibility: hidden;

        height: 100%;

        width: 100%;

    }



    .pdf-btn {

        display: flex;

        align-items: center;

        flex-wrap: wrap;

    }



    .pdf-btn>p {

        margin: 0;

        display: inline-block;

        margin-left: 10px;

    }



    .form-horizontal .form-group {

        margin-left: 0 !important;

        margin-right: 0 !important;

    }



    .form-group.rule-table {

        width: 100%;

        margin-top: 5px;

    }



    #conversation .table tbody td {

        white-space: nowrap;

    }



    .pr-0{padding-right: 0;}

    .pl-0{padding-left: 0;}

    .px-0{padding-left: 0; padding-right: 0;}

    .btn-box > ul > li > a {margin: 0 !important;}

    .blank-div {min-height: 30px;	display: none;}

    #appointment_work li > input[type="checkbox"] {margin: 0;margin-right: 5px;}

    #appointment_work li > label { margin-bottom: 0;}

    #note1 .tabbable-custom .nav li {width: 50% !important;margin-bottom: 0;}

    .other-tab .table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}

    .other-tab table.dataTable thead .sorting::after, 

    .other-tab table.dataTable thead .sorting_asc::after, 

    .other-tab table.dataTable thead .sorting_desc::after, 

    .other-tab table.dataTable thead .sorting_asc_disabled::after, 

    .other-tab table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}

    div.dataTables_wrapper div.dataTables_length {display: inline-block;vertical-align: middle;padding-top: 0px;width: 25%;float: left; text-align: left;}

    div.dataTables_wrapper div.dataTables_info {display: inline-block;vertical-align: middle;padding-top: 0px;width: 25%;text-align: right;}

    div.dataTables_wrapper div.dataTables_paginate {margin: 0;white-space: nowrap;text-align: right;}    

    div.dataTables_wrapper div.dataTables_paginate{margin-top: 10px;    margin-bottom: 10px;}  

    div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}

    div.dataTables_wrapper div.dataTables_filter label {display: flex;align-items: center;}

    .table-responsive {overflow: hidden;overflow-x: auto;}

    



    

    @media (max-width:1240px) {

        .other-tab #appointment .table-responsive {overflow: hidden;}

        .other-tab #appointment .table-responsive table{display: block; overflow-x: auto;}

    }



    @media (max-width: 1199px) {

        .pdf-btn {margin: 5px 0;}

        .blank-div {display: block; margin-bottom: 5px; pointer-events: none;}

    }



    @media (max-width:991px) {

        .form-tab {margin-bottom: 10px !important;}

        .form-tab .col-md-7,.form-tab .col-md-6 {padding: 0;}

        .form-tab .col-md-7 .row>div:not(:last-child) {margin-bottom: 5px;}

        .col-md-4.status-btn {padding-left: 15px !important;}

        .nav-tabs.nav-justified>li {display: inline-block;width: 33% !important;}

        

        #super {margin-top: 10px;margin-left: -15px;}

        .form-tab .col-md-6 .row {margin: 0;}

        .form-tab .col-md-6 .row>div:not(:last-child) {margin-bottom: 5px;}

        .appointment-box {display: flex;}

        .appointment-box .chkboxtab {flex-wrap: wrap;}

        .work-box {display: flex;margin-bottom: 10px;}

        .work-box label {padding: 0;}

        .form-horizontal .form-group .row {margin: 0;}

        #employeeprofile .form-tab .col-md-6 .row {margin: 0 -15px;}

        .tab-pane.general-box label {padding-left: 15px !important;}

        .blank-div {display: none;}

        .form-tab:has(> .blank-div) > label{margin-top: 7px;text-align: left;}

        .form-tab:has(> .blank-div) > div {padding-left: 0;padding-right: 0;}

        .tab-pane.security-tab .form-tab > label {padding-left: 15px !important;}

        #myModalcustomershseetedit .text-right, #myModalnotesedit .text-right {	text-align: left !important;padding-left: 15px;}

        #myModalcustomershseetedit .modal-dialog, #myModalnotesedit .modal-dialog {max-width: 600px !important;width: 95% !important;margin-left: auto;margin-right: auto;}

        #myModalcustomershseetedit .pm-btn, #myModalnotesedit .pm-btn {justify-content: start !important;margin-top: 10px;}

        .list_div {flex-wrap: wrap;row-gap: 5px;margin-bottom: 10px;}

    }

    @media (max-width:920px) {

        .other-tab .table-responsive {overflow: hidden;}

        .other-tab .table-responsive table{display: block; overflow-x: auto;}

    }



    @media (max-width: 576px) {

        .other-box .nav-tabs {display: flex;flex-wrap: wrap;row-gap: 5px;}

        .other-box .nav-tabs li {width: 50% !important;min-width: 50%;        }

        .tab-content .form-tab-title {width: 100% !important;margin: auto !important;margin-bottom: 10px !important;}

        .form-group.rule-table .col-md-12 {padding: 0;}

        #appointment_work {flex-wrap: wrap;}

        .show_benefit > div {display: block !important;}

    }



    @media (max-width: 550px) {

        .pr-0{padding-right: 15px;}

        .pl-0{padding-left:  15px;}

        .px-0{padding-left:  15px; padding-right:  15px;}

        .tab-pane.general-box .col-lg-6.col-md-8 > .row > div:not(:last-child) {margin-bottom: 7px;}

    }



    @media (max-width: 530px) {

        #Daybox1 .row.appendclass, #Dayboxm .row.appendclass, #Dayboxt .row.appendclass, #Dayboxw .row.appendclass, #Dayboxth .row.appendclass, #Dayboxf .row.appendclass, #Dayboxs .row.appendclass {display: flex;flex-wrap: wrap;row-gap: 4px;margin-bottom: 10px;min-width: 100% !important;}

        #Daybox2.chkboxtab li .chklabel {margin-top: 0;}

    }



    @media (max-width: 480px) {

        .nav-tabs.nav-justified>li {

            width: 50% !important;

        }



        .Company-btn {

            position: unset !important;

            display: flex;

            flex-wrap: wrap;

        }



        .pdf-btn {

            display: flex;

            flex-wrap: wrap;

        }



        .appointment-box {

            flex-wrap: wrap;

        }



        #conversation .form-tab-title .btn {

            float: none !important;

            margin: 5px 0 !important;

        }



        #note1 .tabbable-custom .nav li {

            width: 100% !important;

        }

        .dataTables_filter {width: 100%;}

        .form-tab-title > .none_div {top: 40px !important;left: 15px !important;}

        .form-tab-title:has( > .none_div) { margin-bottom: 40px !important;}

    }





/* ==================== */



@-moz-document url-prefix() {



}



div#sampleTable3_wrapper_paginate {

    width: 24% !important;

}



.responsibility-box .row.appendclass {

    margin-bottom: 4px;

}





div#sampleTable2_wrapper_wrapper {

    margin-top: 15px;

}



div#sampleTable2_wrapper_paginate {

    width: 34% !important;

}



div#sampleTable2_wrapper_info {

    width: 34% !important;

    text-align: right !important;

}



#note2 td.action {

    white-space: nowrap;



}



input#confirmTraining {

    margin: 9px 0px 0px !important;

}

</style>



<!-- MAIN -->

 <?php

  $segments = request()->segments();

   $employeeID = Auth::user()->id;

  $userrights=DB::table('employees')->where('id',$employeeID)->first();

?>



<div class="main">

    <!-- MAIN CONTNT -->



    <section class="content-header">

        <h3>{{$employeeDetail->fname}} {{$employeeDetail->lname}} ({{$employeeDetail->employee_id}})</h3>

    </section>



    <div class="main-content">

        <div class="container-fluid">

            <div class="panel">

                <!-- <div class="panel-heading">

                    <h3 class="panel-title text-center">Profile</h3>

                </div> -->

                <div class="panel-body">

                    @php

                        $activeTab = (int) request('tab', 1);



                        // Allow only tabs 1 to 12

                        if ($activeTab < 1 || $activeTab > 12) {

                            $activeTab = 1;

                        }



                        for ($i = 1; $i <= 12; $i++) {

                            ${'active' . $i} = ($activeTab == $i) ? 'active' : '';

                        }

                    @endphp

                    <div id="exTab2" class="tab-form">

                        <ul class="nav nav-tabs" style="display: flex;flex-wrap: wrap;align-items: center;">

                            <li class="{{$active1}}"><a href="#1" data-toggle="tab">General</a></li>

                            {{-- <li class="{{$active6}}"><a href="#6" data-toggle="tab">Hiring</a></li> --}}

                            {{-- <li class="{{$active7}}"><a href="#7" data-toggle="tab">Pay</a></li> --}}

                            <li class="{{$active2}}"><a href="#2" data-toggle="tab">Personal </a></li>

                            <li class="{{$active3}}"><a href="#3" data-toggle="tab">Security</a></li>

                            <li class="{{$active8}}"><a href="#8" data-toggle="tab">User Rights</a></li>

                            {{-- <li class="{{$active9}}"><a href="#9" data-toggle="tab">History</a></li> --}}

                            <li class="{{$active10}}"><a href="#10" data-toggle="tab">Rules</a></li>

                            <li class="{{$active11}}"><a href="#11" data-toggle="tab">Responsibility</a></li>

                            <li class="{{$active12}}"><a href="#12" data-toggle="tab">Misc</a></li>

                            <!--<li><a href="#4" data-toggle="tab">Formation Info</a></li>

             <li><a href="#5" data-toggle="tab">Tax & License Info</a></li>-->

                        </ul>

                        <div class="tab-content">

                            <div class="tab-pane {{$active1}} general-box" id="1">

                                <form method="post" id="employeeprofile" action="{{ route('employeeprofile.update', Auth::user()->id) }}" enctype="multipart/form-data">

                                    {{ csrf_field() }}

                                    {{ method_field('PATCH') }}

                                    <input type="hidden" name="tabtoredirect" value="1">

                                    <div class="form-tab-title">

                                        <h4>General Information</h4>

                                    </div>

                                    <input type="hidden" name="employee_id" class="form-control" value="{{ Auth::user()->id }}">

                                            <div class="form-tab {{ $errors->has('company_address1') ? ' has-error' : '' }}">

                                            <label class="control-label col-lg-4 col-md-3">Type :</label>

                                            <div class="col-lg-6 col-md-8">

                                                <div class="row">

                                                    <div class="col-md-4 col-xs-4 pr-0">

                                                        <select name="type" id="type" class="form-control" @if($emp->status=='1') readonly style="pointer-events:none" @endif>

                                                            <option value="Select">Select</option>

                                                            <option value="Employee" @if ($emp->type == 'Employee') selected @endif >Employee</option>

                                                            <option value="User" @if ($emp->type == 'User') selected @endif >User</option>

                                                        </select>

                                                    </div>

                                                    <div class="col-md-2 col-xs-2">

                                                       

                                                    </div>

                                                    <div class="col-md-2 col-xs-2 px-0">

                                                          <label class="fsc-form-label control-label pull-right left_991">Status :</label>

                                                    </div>

                                                    <div class="col-md-4 col-xs-4">

                                                        <select name="status" id="status" class="form-control @if ($emp->status == '0') Red @else Green @endif">

                                                        <option value="0" class="Red" @if ($emp->status == '0') selected @endif>Inactive

                                                        </option>

                                                        <option value="1" class="Green" @if ($emp->status == '1') selected @endif>Active

                                                        </option>

                                                    </select>

                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                            

                                        <div class="form-tab">

                                            <label class="control-label col-lg-4 col-md-3">{{Auth::user()->type}} ID :</label>

                                            <div class="col-lg-6 col-md-8">

                                                <div class="row">

                                                    <div class="col-md-4 col-xs-4 pr-0">

                                                        <input class="form-control" name="employee_id" rows="1" value="{{$employeeDetail->employee_id}}" readonly></input>

                                                    </div>

                                                     <div class="col-md-2 col-xs-2">

                                                       

                                                    </div>

                                                    <div class="col-md-2 col-xs-2 px-0">

                                                          <label class="fsc-form-label control-label pull-right left_991">Nickname :</label>

                                                    </div>

                                                    <div class="col-md-4 col-xs-4 ">

                                                         <select name="team" class="form-control fsc-input">

                                                            <option value="">Select</option>





                                                            @foreach ($team as $teams)



                                                            <option value="{{ $teams->id }}" @if ($emp->team == $teams->id) selected @endif>



                                                                {{ $teams->team }}

                                                            </option>



                                                            @endforeach

                                                        </select>

                                                    </div>



                                                </div>

                                            </div>

                                        </div>

                                        <div class="form-tab {{ $errors->has('status') ? ' has-error' : '' }}">

                                            <label class="control-label col-lg-4 col-md-3">Status : </label>

                                            <div class="col-lg-6 col-md-8">

                                                <div class="row">

                                                    <div class="col-md-4 col-xs-4 pr-0">

                                                        <input class="form-control" name="status" rows="1" value="{{$employeeDetail->status_text}}" readonly @if($employeeDetail->status == 1)

                                                            style="background-color: #00ef00 !important;"

                                                            @else

                                                            style="background-color: #f50022 !important;"

                                                            @endif>

                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                        <!-- <div class="form-group">

                                            <label class="control-label col-md-3 ">Status : </label>

                                            <div class="col-md-6">

                                                <div class="row">

                                                    <div class="col-lg-4 col-md-6 fsc-element-margin">

                                                    <input class="form-control" name="status" rows="1" value="{{$employeeDetail->status_text}}" readonly @if($employeeDetail->status == 1)

                                                style="background-color: #00ef00 !important;"

                                                @else

                                                style="background-color: #f50022 !important;">

                                                @endif

                                                    </div>

                                                </div>

                                            </div>

                                        </div> -->

                                           

                                    <div class="form-tab {{ $errors->has('company_address1') ? ' has-error' : '' }}">

                                        <label class="control-label col-lg-4 col-md-3">Name :</label>

                                        <div class="col-lg-6 col-md-8">

                                            <div class="row">

                                                <div class="col-md-2 col-xs-2 pr-0">

                                                    <select class="form-control fsc-input" id="nametype" name="typename">

                                                        <option value="mr" @if ($employeeDetail->nametype == 'mr') selected @endif>Mr.</option>

                                                        <option value="mrs" @if ($employeeDetail->nametype == 'mrs') selected @endif>Mrs.</option>

                                                        <option value="miss" @if ($employeeDetail->nametype == 'miss') selected @endif>Miss.</option>

                                                    </select>

                                                </div>

                                                <div class="col-md-4 col-xs-4">

                                                    <input type="text" class="form-control" name="fname" value="{{$employeeDetail->fname}}" placeholder="First" />

                                                </div>

                                                <div class="col-md-2 col-xs-2 px-0">

                                                    <input class="form-control" name="mname" value="{{$employeeDetail->mname}}" maxlength="1" placeholder="M"></input>

                                                </div>

                                                <div class="col-md-4 col-xs-4">

                                                    <input class="form-control" name="lname" value="{{$employeeDetail->lname}}" placeholder="Last"></input>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                    <div class="form-tab {{ $errors->has('company_address1') ? ' has-error' : '' }}">

                                        <label class="control-label col-lg-4 col-md-3">Address 1 :</label>

                                        <div class="col-lg-6 col-md-8">

                                            <input class="form-control" name="address1" rows="1" placeholder="Address 1" value="{{ $employeeDetail->address1 }}">

                                        </div>

                                    </div>

                                    <div class="form-tab">



                                        <label class="control-label col-lg-4 col-md-3">Address 2 :</label>



                                        <div class="col-lg-6 col-md-8">



                                            <input class="form-control" name="address2" rows="1" placeholder="Address 2" value="{{ $employeeDetail->address2 }}">



                                            @if ($errors->has('company_address2'))



                                            <span class="help-block">



                                                <strong>{{ $errors->first('company_address2') }}</strong>



                                            </span>



                                            @endif



                                        </div>



                                    </div>



                                    <div class="form-tab">



                                        <label class="control-label col-lg-4 col-md-3">Country :</label>



                                        <div class="col-lg-6 col-md-8">



                                            <div class="row">



                                                <div class="col-md-4  pr-0">



                                                    <select name="country" id="countries_states1" class="form-control fsc-input bfh-countriesdsds countryId" data-country="USA" style="height:auto">



                                                        <option value="IND" <?php if ($employeeDetail->country == 'IND') : ?> selected="selected" <?php endif; ?>>IND</option>



                                                        <option value="USA" <?php if ($employeeDetail->country == 'USA') : ?> selected="selected" <?php endif; ?>>USA</option>



                                                    </select>



                                                </div>



                                            </div>



                                        </div>



                                    </div>



                                    <div class="form-tab">



                                        <label class="control-label col-lg-4 col-md-3">City / State / Zip :</label>



                                        <div class="col-lg-6 col-md-8">



                                            <div class="row">



                                                <div class="col-md-4 col-xs-4 pr-0">



                                                    <input type="text" value="{{ $employeeDetail->city }}" name="city" class="form-control" placeholder="City">



                                                    @if ($errors->has('company_city'))



                                                    <span class="help-block">



                                                        <strong>{{ $errors->first('company_city') }}</strong>



                                                    </span>



                                                    @endif



                                                </div>



                                                <div class="col-md-4 col-xs-4  pr-0">

                                                    <?php

                                                    $allstate = DB::table('statemaster')->where('countrycode', $employeeDetail->country)->get();

                                                    ?>

                                                    <select name="state" id="stateold" data-state="{{ $employeeDetail->state }}" class="form-control fsc-input bfh-statesdemo">

                                                        @foreach($allstate as $allstlist)

                                                        <option value="{{$allstlist->code}}" <?php if ($allstlist->code == $employeeDetail->state) : ?> selected="selected" <?php endif; ?>>{{$allstlist->code}}</option>

                                                        @endforeach

                                                    </select>

                                                    <select id="statenew" name="state" class="form-control  bfh-states1demo" data-state="{{ $employeeDetail->state }}" style="display: none;">

                                                    </select>



                                                    <!--<select id="state" name="state" class="form-control"



                                                            placeholder="State">



                                                            <option value="">State</option>



                                                            <option value="GA"



                                                                @if ($employeeDetail->state == 'GA') selected @endif>GA



                                                            </option>



                                                            <option value="AK"



                                                                @if ($employeeDetail->state == 'AK') selected @endif>AK



                                                            </option>



                                                            <option value="AS"



                                                                @if ($employeeDetail->state == 'AS') selected @endif>AS



                                                            </option>



                                                            <option value="AZ"



                                                                @if ($employeeDetail->state == 'AZ') selected @endif>AZ



                                                            </option>



                                                            <option value="AR"



                                                                @if ($employeeDetail->state == 'AR') selected @endif>AR



                                                            </option>



                                                            <option value="CA"



                                                                @if ($employeeDetail->state == 'CA') selected @endif>CA



                                                            </option>



                                                            <option value="CO"



                                                                @if ($employeeDetail->state == 'CO') selected @endif>CO



                                                            </option>



                                                            <option value="CT"



                                                                @if ($employeeDetail->state == 'CT') selected @endif>CT



                                                            </option>



                                                            <option value="DE"



                                                                @if ($employeeDetail->state == 'DE') selected @endif>DE



                                                            </option>



                                                            <option value="DC"



                                                                @if ($employeeDetail->state == 'DC') selected @endif>DC



                                                            </option>



                                                            <option value="FM"



                                                                @if ($employeeDetail->state == 'FM') selected @endif>FM



                                                            </option>



                                                            <option value="FL"



                                                                @if ($employeeDetail->state == 'FL') selected @endif>FL



                                                            </option>



                                                            <option value="GA"



                                                                @if ($employeeDetail->state == 'GA') selected @endif>GA



                                                            </option>



                                                            <option value="GU"



                                                                @if ($employeeDetail->state == 'GU') selected @endif>GU



                                                            </option>



                                                            <option value="HI"



                                                                @if ($employeeDetail->state == 'HI') selected @endif>HI



                                                            </option>



                                                            <option value="ID"



                                                                @if ($employeeDetail->state == 'ID') selected @endif>ID



                                                            </option>



                                                            <option value="IL"



                                                                @if ($employeeDetail->state == 'IL') selected @endif>IL



                                                            </option>



                                                            <option value="IN"



                                                                @if ($employeeDetail->state == 'IN') selected @endif>IN



                                                            </option>



                                                            <option value="IA"



                                                                @if ($employeeDetail->state == 'IA') selected @endif>IA



                                                            </option>



                                                            <option value="KS"



                                                                @if ($employeeDetail->state == 'KS') selected @endif>KS



                                                            </option>



                                                            <option value="KY"



                                                                @if ($employeeDetail->state == 'KY') selected @endif>KY



                                                            </option>



                                                            <option value="LA"



                                                                @if ($employeeDetail->state == 'LA') selected @endif>LA



                                                            </option>



                                                            <option value="ME"



                                                                @if ($employeeDetail->state == 'ME') selected @endif>ME



                                                            </option>



                                                            <option value="MH"



                                                                @if ($employeeDetail->state == 'MH') selected @endif>MH



                                                            </option>



                                                            <option value="MD"



                                                                @if ($employeeDetail->state == 'MD') selected @endif>MD



                                                            </option>



                                                            <option value="MA"



                                                                @if ($employeeDetail->state == 'MA') selected @endif>MA



                                                            </option>



                                                            <option value="MI"



                                                                @if ($employeeDetail->state == 'MI') selected @endif>MI



                                                            </option>



                                                            <option value="MN"



                                                                @if ($employeeDetail->state == 'MN') selected @endif>MN



                                                            </option>



                                                            <option value="MS"



                                                                @if ($employeeDetail->state == 'MS') selected @endif>MS



                                                            </option>



                                                            <option value="MO"



                                                                @if ($employeeDetail->state == 'MO') selected @endif>MO



                                                            </option>



                                                            <option value="MT"



                                                                @if ($employeeDetail->state == 'MT') selected @endif>MT



                                                            </option>



                                                            <option value="NE"



                                                                @if ($employeeDetail->state == 'NE') selected @endif>NE



                                                            </option>



                                                            <option value="NV"



                                                                @if ($employeeDetail->state == 'NV') selected @endif>NV



                                                            </option>



                                                            <option value="NH"



                                                                @if ($employeeDetail->state == 'NH') selected @endif>NH



                                                            </option>



                                                            <option value="NJ"



                                                                @if ($employeeDetail->state == 'NJ') selected @endif>NJ



                                                            </option>



                                                            <option value="NM"



                                                                @if ($employeeDetail->state == 'NM') selected @endif>NM



                                                            </option>



                                                            <option value="NY"



                                                                @if ($employeeDetail->state == 'NY') selected @endif>NY



                                                            </option>



                                                            <option value="NC"



                                                                @if ($employeeDetail->state == 'NC') selected @endif>NC



                                                            </option>



                                                            <option value="ND"



                                                                @if ($employeeDetail->state == 'ND') selected @endif>ND



                                                            </option>



                                                            <option value="MP"



                                                                @if ($employeeDetail->state == 'MP') selected @endif>MP



                                                            </option>



                                                            <option value="OH"



                                                                @if ($employeeDetail->state == 'OH') selected @endif>OH



                                                            </option>



                                                            <option value="OK"



                                                                @if ($employeeDetail->state == 'OK') selected @endif>OK



                                                            </option>



                                                            <option value="OR"



                                                                @if ($employeeDetail->state == 'OR') selected @endif>OR



                                                            </option>



                                                            <option value="PW"



                                                                @if ($employeeDetail->state == 'PW') selected @endif>PW



                                                            </option>



                                                            <option value="PA"



                                                                @if ($employeeDetail->state == 'PA') selected @endif>PA



                                                            </option>



                                                            <option value="PR"



                                                                @if ($employeeDetail->state == 'PR') selected @endif>PR



                                                            </option>



                                                            <option value="RI"



                                                                @if ($employeeDetail->state == 'RI') selected @endif>RI



                                                            </option>



                                                            <option value="SC"



                                                                @if ($employeeDetail->state == 'SC') selected @endif>SC



                                                            </option>



                                                            <option value="SD"



                                                                @if ($employeeDetail->state == 'SD') selected @endif>SD



                                                            </option>



                                                            <option value="TN"



                                                                @if ($employeeDetail->state == 'TN') selected @endif>TN



                                                            </option>



                                                            <option value="TX"



                                                                @if ($employeeDetail->state == 'TX') selected @endif>TX



                                                            </option>



                                                            <option value="UT"



                                                                @if ($employeeDetail->state == 'UT') selected @endif>UT



                                                            </option>



                                                            <option value="VT"



                                                                @if ($employeeDetail->state == 'VT') selected @endif>VT



                                                            </option>



                                                            <option value="VI"



                                                                @if ($employeeDetail->state == 'VI') selected @endif>VI



                                                            </option>



                                                            <option value="VA"



                                                                @if ($employeeDetail->state == 'VA') selected @endif>VA



                                                            </option>



                                                            <option value="WA"



                                                                @if ($employeeDetail->state == 'WA') selected @endif>WA



                                                            </option>



                                                            <option value="WV"



                                                                @if ($employeeDetail->state == 'WV') selected @endif>WV



                                                            </option>



                                                            <option value="WI"



                                                                @if ($employeeDetail->state == 'WI') selected @endif>WI



                                                            </option>



                                                            <option value="WY"



                                                                @if ($employeeDetail->state == 'WY') selected @endif>WY



                                                            </option>



                                                        </select>-->



                                                    @if ($errors->has('company_state'))



                                                    <span class="help-block">



                                                        <strong>{{ $errors->first('company_state') }}</strong>



                                                    </span>



                                                    @endif



                                                </div>



                                                <div class="col-md-4 col-xs-4">



                                                    <input type="text" value="{{ $employeeDetail->zip }}" name="zip" id="company_zip" class="form-control" placeholder="Zip">



                                                    @if ($errors->has('company_zip'))



                                                    <span class="help-block">



                                                        <strong>{{ $errors->first('company_zip') }}</strong>



                                                    </span>



                                                    @endif



                                                </div>



                                            </div>



                                        </div>



                                    </div>



                                    <div class="form-tab">



                                        <label class="control-label col-lg-4 col-md-3">Telephone 1 :</label>



                                        <div class="col-lg-6 col-md-8">



                                            <div class="row">



                                                <div class="col-md-4 col-xs-4  pr-0">



                                                    <input type="tel" value="{{ $employeeDetail->telephone1 }}" id="telephone1" name="telephone1" class="form-control" placeholder="(000) 000-0000">



                                                    @if ($errors->has('telephone1'))



                                                    <span class="help-block">



                                                        <strong>{{ $errors->first('telephone1') }}</strong>



                                                    </span>



                                                    @endif



                                                </div>



                                                <div class="col-md-4 col-xs-4  pr-0">



                                                    <select name="telephone_type1" id="company_tel_type1" class="form-control" placeholder="">



                                                        <option value='Mobile' @if ($employeeDetail->telephone_type1 == 'Mobile') selected @endif>Mobile



                                                        </option>



                                                        <option value='Home' @if ($employeeDetail->telephone_type1 == 'Home') selected @endif>Home</option>



                                                        <option value='Work' @if ($employeeDetail->telephone_type1 == 'Work') selected @endif>Work</option>



                                                        <option value='Office' @if ($employeeDetail->telephone_type1 == 'Office') selected @endif>Office



                                                        </option>



                                                        <option value='Other' @if ($employeeDetail->telephone_type1 == 'Other') selected @endif>Other



                                                        </option>



                                                    </select>



                                                    @if ($errors->has('company_tel_type'))



                                                    <span class="help-block">



                                                        <strong>{{ $errors->first('company_tel_type') }}</strong>



                                                    </span>



                                                    @endif



                                                </div>



                                                <div class="col-md-4 col-xs-4">



                                                    <input class="form-control fsc-input" id="company_tel_ext1" maxlength="5" name="ext1" value="{{ $employeeDetail->ext1 }}" placeholder="Ext" type="text" readonly>



                                                </div>



                                            </div>



                                        </div>



                                    </div>



                                    <div class="form-tab">



                                        <label class="control-label col-lg-4 col-md-3">Telephone 2 :</label>



                                        <div class="col-lg-6 col-md-8">



                                            <div class="row">



                                                <div class="col-md-4 col-xs-4  pr-0">



                                                    <input type="tel" value="{{ $employeeDetail->telephone2 }}" id="telephone2" name="telephone2" class="form-control" placeholder="(000) 000-0000">



                                                </div>



                                                <div class="col-md-4 col-xs-4  pr-0">



                                                    <select name="telephone_type2" id="company_tel_type2" class="form-control" placeholder="">



                                                        <option value='Mobile' @if ($employeeDetail->telephone_type2 == 'Mobile') selected @endif>Mobile



                                                        </option>



                                                        <option value='Home' @if ($employeeDetail->telephone_type2 == 'Home') selected @endif>Home</option>



                                                        <option value='Work' @if ($employeeDetail->telephone_type2 == 'Work') selected @endif>Work</option>



                                                        <option value='Office' @if ($employeeDetail->telephone_type2 == 'Office') selected @endif>Office



                                                        </option>



                                                        <option value='Other' @if ($employeeDetail->telephone_type2 == 'Other') selected @endif>Other



                                                        </option>



                                                    </select>



                                                    @if ($errors->has('company_tel_type'))



                                                    <span class="help-block">



                                                        <strong>{{ $errors->first('company_tel_type') }}</strong>



                                                    </span>



                                                    @endif



                                                </div>



                                                <div class="col-md-4 col-xs-4">



                                                    <input class="form-control fsc-input" id="company_tel_ext2" maxlength="5" name="ext2" value="{{ $employeeDetail->ext2 }}" placeholder="Ext" type="text" readonly>



                                                </div>



                                            </div>



                                        </div>



                                    </div>



                                    <div class="form-tab">



                                        <label class="control-label col-lg-4 col-md-3">Fax :</label>



                                        <div class="col-lg-6 col-md-8">



                                            <div class="row">



                                                <div class="col-md-4 col-xs-4  pr-0">



                                                    <input type="text" id="company_fax" value="{{ $employeeDetail->fax }}" name="fax" class="form-control" placeholder="(000) 000-0000">



                                                </div>



                                            </div>



                                        </div>



                                    </div>







                                    <div class="form-tab">



                                        <label class="control-label col-lg-4 col-md-3">Personal Email :</label>



                                        <div class="col-lg-6 col-md-8">







                                            <input type="text" class="form-control" id="personalemail" value="{{ $employeeDetail->personalemail }}" name="personalemail" placeholder="Personal email">



                                            @if ($errors->has('personalemail'))



                                            <span class="help-block">



                                                <strong>{{ $errors->first('personalemail') }}</strong>



                                            </span>



                                            @endif





                                        </div>



                                    </div>

                                     <?php 

                                        $email_empdetails = DB::Table('email_emp')->where('for_whom', $employeeDetail->id)->first();

                                    ?> 

                                     <div class="form-tab">



                                        <label class="control-label col-lg-4 col-md-3">DMI Email :</label>



                                        <div class="col-lg-6 col-md-8">



                                                <input type="hidden" class="form-control" id="email" value="{{ $emp->email }}" name="email" placeholder="DMI Email">

                                                 <input type="text" class="form-control domy-input" id="domyemail"  value="@if(isset($email_empdetails->email)){{ $email_empdetails->email }}@endif" placeholder="DMI Email" readonly>

                                                @if ($errors->has('email'))

                                                <span class="help-block">

                                                    <strong>{{ $errors->first('email') }}</strong>

                                                </span>

                                                @endif

                                                <div class="emailError" role="alert" style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;">

                                                </div>



                                        </div>



                                    </div>

                                     <div class="form-tab">

                                        <label class="control-label col-lg-4 col-md-3">DMI Tel.-Ext :</label>

                                        <div class="col-lg-6 col-md-8">

                                            <div class="row">

                                                <div class="col-md-4">

                                                    <input type="text" class="form-control domy-input" id="fscemail"  value="@if(isset($email_empdetails->telephone)){{ $email_empdetails->telephone }}@endif" placeholder="(999) 999-9999" readonly>

                                                </div>

                                                <div class="col-md-4">

                                                    <input type="text" class="form-control domy-input" id="fscemail"  value="@if(isset($email_empdetails->ext)){{ $email_empdetails->ext }}@endif" placeholder="(999) 999-9999" readonly>

                                                </div>

                                            </div>

                                        </div>

                                    </div>



                                    <div class="form-tab">



                                        <label class="control-label col-lg-4 col-md-3">Change Photo :</label>



                                        <div class="col-lg-6 col-md-8">



                                            <div class="row">



                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 fsc-element-margin">

                                                    <label class="file-upload btn btn-primary upload-btn">

                                                        Browse for file ...

                                                        <input type="file" name="photo" id="photo" style="margin-top:15px;display: block">

                                                    </label>

                                                </div>



                                            </div>



                                        </div>



                                    </div>

                                        @if($employeeDetail->photo)



                                        @php



                                        $array_photo = explode('/',$employeeDetail->photo);



                                        $count = count($array_photo) - 1;



                                        @endphp



                                    <div class="form-tab {{ $errors->has('photo') ? ' has-error' : '' }}">



                                        <label class="control-label col-lg-4 col-md-3"><!-- Uploaded Photo : --></label>



                                        <div class="col-lg-6 col-md-8">



                                            <div class="row">



                                                <div class="col-md-8">



                                                    <a href="{{ $employeeDetail->photo }}" target="_blank">



                                                        <img style="width: 80px;height: 50px;" src="{{ $employeeDetail->photo }}" style="width:69px;display:none" id="blah">



                                                        {{$array_photo[$count]}}



                                                        <input name="photo1" placeholder="Upload Service Image" value="{{ $employeeDetail->photo }}" class="form-control" type="hidden">



                                                    </a>



                                                </div>



                                            </div>



                                        </div>



                                    </div>



                                    @endif



                                    





                                    <div class="form-tab">

                                        <div class="col-xs-12">

                                            <div class="btn-box">

                                                <ul>

                                                <li><button type="submit" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important">Save</button></li>

                                                    <li><a href="{{ url('/employee/employeedashboard') }}" class="btn_new_cancel" style="padding:0px !important; width: 78px !important; height:26px !important">Cancel</a></li>

                                                </ul>                                               

                                            </div>

                                        </div>

                                    </div>



                                </form>



                            </div>

                            <div class="tab-pane {{$active2}}" id="2">



                                <form method="post" id="employeeprofile" action="{{ route('employeeprofile.update', Auth::user()->id) }}" enctype="multipart/form-data">



                                    {{ csrf_field() }}



                                    {{ method_field('PATCH') }}



                                    <input type="hidden" name="tabtoredirect" value="2">



                                    <div class="form-tab-title">



                                        <h4>Personal Information</h4>



                                    </div>



                                    <div class="form-tab">



                                        <label class="col-md-3">Gender :</label>



                                        <div class="col-md-7">



                                            <div class="row">



                                                <div class="col-md-4 col-xs-4">



                                                    <select name="personal_info[gender]" id="gender" class="form-control fsc-input">



                                                        <option value="">Select</option>



                                                        <option value="Male" @if($personal_info['gender']=="Male" ) selected @endif>Male</option>



                                                        <option value="Female" @if($personal_info['gender']=="Female" ) selected @endif>Female</option>



                                                    </select>



                                                </div>



                                                <div class="col-md-4">



                                                </div>



                                                <div class="col-md-4">



                                                </div>



                                            </div>



                                        </div>



                                    </div>



                                    <div class="form-tab">



                                        <label class="col-md-3">Marital Status :</label>



                                        <div class="col-md-7">



                                            <div class="row">



                                                <div class="col-md-4 col-xs-4">



                                                    <select name="personal_info[marital_status]" id="marital" class="form-control fsc-input">



                                                        <option value="">Select</option>



                                                        <option value="Married" @if($personal_info['marital_status']=="Married" ) selected @endif>Married



                                                        </option>



                                                        <option value="Single" @if($personal_info['marital_status']=="Single" ) selected @endif>Single</option>



                                                    </select>



                                                </div>



                                                <div class="col-md-4">



                                                </div>



                                                <div class="col-md-4">



                                                </div>



                                            </div>



                                        </div>



                                    </div>



                                    <div class="form-tab">



                                        <label class="col-md-3">Date of Birth :</label>



                                        <div class="col-md-7">



                                            <div class="row">



                                                <div class="col-md-4 col-xs-4">



                                                    <input type="text" class="form-control date1 fsc-input opendate" name="personal_info[dob]" id="month" value="{{($personal_info['dob'] != '') ? date('m/d/Y',strtotime($personal_info['dob'])) : ''}}" style="">



                                                </div>



                                                <div class="col-md-4">



                                                </div>



                                                <div class="col-md-4">



                                                </div>



                                            </div>



                                        </div>



                                    </div>



                                    <div class="form-tab">



                                        <label class="col-md-3">Languages Known :</label>



                                        <div class="col-md-7">



                                            <div class="row">







                                                <div class="col-sm-4 col-xs-6"><input type="checkbox" @if(in_array('Bengali',$personal_info['languages'])) checked @endif id="lanbengali_Bengali" name="personal_info[languages][]" value="Bengali"> <label class="fsc-form-label" for="lanbengali_Bengali" style="margin-left: 35px;margin-top: 3px;"> Bengali</label></div>



                                                <div class="col-sm-4 col-xs-6"><input type="checkbox" @if(in_array('English',$personal_info['languages'])) checked @endif id="lanbengali_English" name="personal_info[languages][]" value="English"> <label class="fsc-form-label" for="lanbengali_English" style="margin-left: 35px;margin-top: 3px;"> English</label></div>



                                                <div class="col-sm-4 col-xs-6"><input type="checkbox" @if(in_array('Gujarati',$personal_info['languages'])) checked @endif id="lanbengali_Gujarati" name="personal_info[languages][]" value="Gujarati"> <label class="fsc-form-label" for="lanbengali_Gujarati" style="margin-left: 35px;margin-top: 3px;"> Gujarati</label></div>



                                                <div class="col-sm-4 col-xs-6"><input type="checkbox" @if(in_array('Hindi',$personal_info['languages'])) checked @endif id="lanbengali_Hindi" name="personal_info[languages][]" value="Hindi">



                                                    <label class="fsc-form-label" for="lanbengali_Hindi" style="margin-left: 35px;margin-top: 3px;">



                                                        Hindi</label>

                                                </div>



                                                <div class="col-sm-4 col-xs-6"><input type="checkbox" @if(in_array('Spanish',$personal_info['languages'])) checked @endif id="lanbengali_Spanish" name="personal_info[languages][]" value="Spanish"> <label class="fsc-form-label" for="lanbengali_Spanish" style="margin-left: 35px;margin-top: 3px;"> Spanish</label></div>



                                                <div class="col-sm-4 col-xs-6"><input type="checkbox" @if(in_array('Urdu',$personal_info['languages'])) checked @endif id="lanbengali_Urdu" name="personal_info[languages][]" value="Urdu">



                                                    <label class="fsc-form-label" for="lanbengali_Urdu" style="margin-left: 35px;margin-top: 3px;">



                                                        Urdu</label>

                                                </div>



                                            </div>



                                        </div>



                                    </div>



                                    <div class="form-tab">



                                        <label class="col-md-3">ID Proof 1 :</label>



                                        <div class="col-md-7">



                                            <div class="row">



                                                <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">



                                                    <div class="dropdown">



                                                        <select name="personal_info[proof_1]" class="form-control fsc-input" id="pf1">



                                                            <option value="">Select</option>



                                                            <option value="State ID" @if($personal_info['proof_1']=="State ID" ) selected @endif>State ID</option>



                                                            <option value="Voter Id" @if($personal_info['proof_1']=="Voter Id" ) selected @endif>Voter ID</option>



                                                            <option value="Driving Licence" @if($personal_info['proof_1']=="Driving Licence" ) selected @endif>Driving Licence



                                                            </option>



                                                            <option value="Pan Card" @if($personal_info['proof_1']=="Pan Card" ) selected @endif>Pan Card</option>



                                                            <option value="Passport" @if($personal_info['proof_1']=="Passport" ) selected @endif>Passport</option>



                                                        </select>



                                                    </div>



                                                </div>



                                                <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 ">



                                                    <div class="dropdown pdf-btn">

                                                        <div style="border-radius:50%; border: 1px solid whitesmoke ;text-align: center;position: relative;float:left;" id="image">

                                                            <label class="file-upload btn btn-primary upload-btn"> Browse for file ...

                                                                <input name="personal_info[proof_1_doc]" style="opecity:0;" placeholder="Upload  Image" id="" type="file">

                                                                <input name="personal_info[proof_1_doc_old]" placeholder="Upload Image" value="{{$personal_info['proof_1_doc']}}" class="form-control fsc-input" id="" type="hidden">

                                                            </label>

                                                        </div>

                                                        <!-- <p style="color:red">pdf file only</p> -->

                                                    </div>





                                                </div>



                                                <div class="col-md-2">

                                                    @if($personal_info['proof_1_doc'] != '')

                                                        <a data-toggle="modal"

                                                        num="{{ s3_private_url('employeeimage/' . $personal_info['proof_1_doc']) }}"

                                                        class="btn btn-info btn3d Certificate-btn openCertiModel"

                                                        style="width: 64px;">

                                                            View

                                                        </a>

                                                    @endif

                                                </div>



                                            </div>



                                        </div>



                                    </div>



                                    <div class="form-tab">



                                        <label class="col-md-3">ID Proof 2 :</label>



                                        <div class="col-md-7">



                                            <div class="row">



                                                <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">



                                                    <div class="dropdown">



                                                        <select name="personal_info[proof_2]" class="form-control fsc-input" id="pf2">



                                                            <option value="">Select</option>



                                                            <option value="State ID" @if($personal_info['proof_2']=="State ID" ) selected @endif>State ID</option>



                                                            <option value="Voter Id" @if($personal_info['proof_2']=="Voter Id" ) selected @endif>Voter ID</option>



                                                            <option value="Driving Licence" @if($personal_info['proof_2']=="Driving Licence" ) selected @endif>Driving Licence



                                                            </option>



                                                            <option value="Pan Card" @if($personal_info['proof_2']=="Pan Card" ) selected @endif>Pan Card</option>



                                                            <option value="Passport" @if($personal_info['proof_2']=="Passport" ) selected @endif>Passport</option>



                                                        </select>



                                                    </div>



                                                </div>



                                                <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 ">



                                                    <div class="dropdown pdf-btn">

                                                        <div style="border-radius:50%; border: 1px solid whitesmoke ;text-align: center;position: relative;float:left;" id="image">

                                                            <label class="file-upload btn btn-primary upload-btn"> Browse for file ...

                                                                <input name="personal_info[proof_2_doc]" style="opecity:0;" placeholder="Upload  Image" id="" type="file">

                                                                <input name="personal_info[proof_2_doc_old]" placeholder="Upload Image" value="{{$personal_info['proof_2_doc']}}" class="form-control fsc-input" id="" type="hidden">

                                                            </label>

                                                        </div>

                                                        <!-- <p style="color:red">pdf file only</p> -->

                                                    </div>



                                                </div>



                                                <div class="col-md-2">

                                                    @if($personal_info['proof_2_doc'] != '')

                                                        <a data-toggle="modal"

                                                        num="{{ s3_private_url('employeeimage/' . $personal_info['proof_2_doc']) }}"

                                                        class="btn btn-info btn3d Certificate-btn openCertiModel"

                                                        style="width: 64px;">

                                                            View

                                                        </a>

                                                    @endif

                                                </div>



                                            </div>



                                        </div>



                                    </div>



                                    <div class="form-tab">



                                        <label class="col-md-3">Resume :</label>



                                        <div class="col-md-7">



                                            <div class="row">



                                                <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 ">



                                                    <div class="dropdown pdf-btn">

                                                        <label class="file-upload btn btn-primary upload-btn"> Browse for file ...



                                                            <input name="personal_info[resume_doc]" style="opecity:0;" placeholder="Upload Service Image" id="resume" type="file" style="">



                                                            <input name="personal_info[resume_doc_old]" placeholder="Upload Service Image" value="{{$personal_info['resume_doc']}}" class="form-control fsc-input" id="resume_1" type="hidden">



                                                        </label>

                                                        <!-- <p style="color:red">pdf file only</p> -->

                                                    </div>



                                                </div>



                                                <div class="col-md-2">

                                                    @if($personal_info['resume_doc'] != '')

                                                        <a data-toggle="modal"

                                                        num="{{ s3_private_url('employeeimage/' . $personal_info['resume_doc']) }}"

                                                        class="btn btn-info btn3d Certificate-btn openCertiModel"

                                                        style="width: 64px;">

                                                            View

                                                        </a>

                                                    @endif

                                                </div>



                                            </div>



                                        </div>



                                    </div>



                                    <div class="form-tab">



                                        <label class="col-md-3">Type of Agreement :</label>



                                        <div class="col-md-7">



                                            <div class="row">



                                                <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">



                                                    <div class="dropdown">



                                                        <select name="personal_info[type_of_agreement]" class="form-control fsc-input" id="type_agreement">



                                                            <option value="">Select</option>



                                                            <option value="Hiring Letter" @if($personal_info['type_of_agreement']=="Hiring Letter" ) selected @endif>Hiring Letter</option>



                                                            <option value="Employment Agreement" @if($personal_info['type_of_agreement']=="Employment Agreement" ) selected @endif>Employment



                                                                Agreement</option>



                                                        </select>



                                                    </div>



                                                </div>



                                                <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 ">



                                                    <div class="dropdown pdf-btn">

                                                        <label class="file-upload btn btn-primary upload-btn">

                                                            Browse for file ...



                                                            <input name="personal_info[agreement_doc]" placeholder="Upload Service Image" class="form-control fsc-input" id="agreement" type="file">



                                                            <input name="personal_info[agreement_doc_old]" value="{{$personal_info['agreement_doc']}}" placeholder="Upload Service Image" class="form-control fsc-input" id="agreement_1" type="hidden">

                                                        </label>

                                                        <!-- <p style="color:red">pdf file only</p> -->

                                                    </div>





                                                </div>



                                                <div class="col-md-2">

                                                    @if($personal_info['agreement_doc'] != '')

                                                        <a data-toggle="modal"

                                                        num="{{ s3_private_url('employeeimage/' . $personal_info['agreement_doc']) }}"

                                                        class="btn btn-info btn3d Certificate-btn openCertiModel"

                                                        style="width: 64px;">

                                                            View

                                                        </a>

                                                    @endif

                                                </div>



                                            </div>



                                        </div>



                                    </div>

                                    <div class="form-tab-title">



                                        <h4>Emergency Contact Info</h4>



                                    </div>



                                    <div class="form-tab">



                                        <label class="col-md-3">Contact Person Name :</label>



                                        <div class="col-md-7">



                                            <div class="row">







                                                <div class="col-md-4 col-xs-4">



                                                    <input type="text" class="form-control fsc-input textonly" id="firstName_1" name="contact_info[first_name]" placeholder="First" value="{{$contact_info['first_name']}}">



                                                    @if ($errors->has('fname'))



                                                    <span class="help-block">



                                                        <strong>{{ $errors->first('fname') }}</strong>



                                                    </span>



                                                    @endif



                                                </div>



                                                <div class="col-md-4 col-xs-4">



                                                    <input type="text" maxlength="1" class="form-control fsc-input textonly" id="middleName_1" name="contact_info[middle_name]" placeholder="M" value="{{$contact_info['middle_name']}}">



                                                    @if ($errors->has('mname'))



                                                    <span class="help-block">



                                                        <strong>{{ $errors->first('mname') }}</strong>



                                                    </span>



                                                    @endif



                                                </div>



                                                <div class="col-md-4 col-xs-4">



                                                    <input type="text" class="form-control fsc-input textonly" id="lastName_1" name="contact_info[last_name]" value="{{$contact_info['last_name']}}" placeholder="Last">



                                                    @if ($errors->has('lname'))



                                                    <span class="help-block">



                                                        <strong>{{ $errors->first('lname') }}</strong>



                                                    </span>



                                                    @endif



                                                </div>



                                            </div>



                                        </div>



                                    </div>







                                    <div class="form-tab">



                                        <label class="col-md-3">Address 1 :</label>



                                        <div class="col-md-7">



                                            <input type="text" placeholder="Address 1" class="form-control fsc-input" name="contact_info[address1]" id="address11" value="{{$contact_info['address1']}}">



                                        </div>



                                    </div>







                                    <div class="form-tab">



                                        <label class="col-md-3">Address 2 :</label>



                                        <div class="col-md-7">



                                            <input type="text" class="form-control fsc-input" name="contact_info[address2]" id="eaddress1" value="{{$contact_info['address2']}}">



                                        </div>



                                    </div>



                                    <div class="form-tab">



                                        <label class="col-md-3">City / State / Zip :</label>



                                        <div class="col-md-7">



                                            <div class="row">



                                                <div class="col-md-4 col-xs-4">



                                                    <input type="text" class="form-control textonly fsc-input" id="ecity" name="contact_info[city]" placeholder="City" value="{{$contact_info['city']}}">



                                                </div>



                                                <div class="col-md-4 col-xs-4">



                                                    <select name="contact_info[state]" id="states" class="form-control fsc-input bfh-statest" data-country="countries_states1">

                                                    

                                                        <option value="AL" @if($contact_info['state']=="AL" ) selected @endif>AL</option>



                                                        <option value="AK" @if($contact_info['state']=="AK" ) selected @endif>AK</option>



                                                        <option value="AS" @if($contact_info['state']=="AS" ) selected @endif>AS</option>



                                                        <option value="AZ" @if($contact_info['state']=="AZ" ) selected @endif>AZ</option>



                                                        <option value="AR" @if($contact_info['state']=="AR" ) selected @endif>AR</option>



                                                        <option value="AF" @if($contact_info['state']=="AF" ) selected @endif>AF</option>



                                                        <option value="AA" @if($contact_info['state']=="AA" ) selected @endif>AA</option>



                                                        <option value="AC" @if($contact_info['state']=="AC" ) selected @endif>AC</option>



                                                        <option value="AE" @if($contact_info['state']=="AE" ) selected @endif>AE</option>



                                                        <option value="AM" @if($contact_info['state']=="AM" ) selected @endif>AM</option>



                                                        <option value="AP" @if($contact_info['state']=="AP" ) selected @endif>AP</option>



                                                        <option value="CA" @if($contact_info['state']=="CA" ) selected @endif>CA</option>



                                                        <option value="CO" @if($contact_info['state']=="CO" ) selected @endif>CO</option>



                                                        <option value="CT" @if($contact_info['state']=="CT" ) selected @endif>CT</option>



                                                        <option value="DE" @if($contact_info['state']=="DE" ) selected @endif>DE</option>



                                                        <option value="DC" @if($contact_info['state']=="DC" ) selected @endif>DC</option>



                                                        <option value="FM" @if($contact_info['state']=="FM" ) selected @endif>FM</option>



                                                        <option value="FL" @if($contact_info['state']=="FL" ) selected @endif>FL</option>



                                                        <option value="GA" @if($contact_info['state']=="GA" ) selected @endif>GA</option>



                                                        <!-- <option value="GU" @if($contact_info['state']=="GU" ) selected @endif>GU</option> -->



                                                        <option value="HI" @if($contact_info['state']=="HI" ) selected @endif>HI</option>



                                                        <option value="ID" @if($contact_info['state']=="ID" ) selected @endif>ID</option>



                                                        <option value="IL" @if($contact_info['state']=="IL" ) selected @endif>IL</option>



                                                        <option value="IN" @if($contact_info['state']=="IN" ) selected @endif>IN</option>



                                                        <option value="IA" @if($contact_info['state']=="IA" ) selected @endif>IA</option>



                                                        <option value="KS" @if($contact_info['state']=="KS" ) selected @endif>KS</option>



                                                        <option value="KY" @if($contact_info['state']=="KY" ) selected @endif>KY</option>



                                                        <option value="LA" @if($contact_info['state']=="LA" ) selected @endif>LA</option>



                                                        <option value="ME" @if($contact_info['state']=="ME" ) selected @endif>ME</option>



                                                        <option value="MH" @if($contact_info['state']=="MH" ) selected @endif>MH</option>



                                                        <option value="MD" @if($contact_info['state']=="MD" ) selected @endif>MD</option>



                                                        <option value="MA" @if($contact_info['state']=="MA" ) selected @endif>MA</option>



                                                        <option value="MI" @if($contact_info['state']=="MI" ) selected @endif>MI</option>



                                                        <option value="MN" @if($contact_info['state']=="MN" ) selected @endif>MN</option>



                                                        <option value="MS" @if($contact_info['state']=="MS" ) selected @endif>MS</option>



                                                        <option value="MO" @if($contact_info['state']=="MO" ) selected @endif>MO</option>



                                                        <option value="MT" @if($contact_info['state']=="MT" ) selected @endif>MT</option>



                                                        <option value="NE" @if($contact_info['state']=="NE" ) selected @endif>NE</option>



                                                        <option value="NV" @if($contact_info['state']=="NV" ) selected @endif>NV</option>



                                                        <option value="NH" @if($contact_info['state']=="NH" ) selected @endif>NH</option>



                                                        <option value="NJ" @if($contact_info['state']=="NJ" ) selected @endif>NJ</option>



                                                        <option value="NM" @if($contact_info['state']=="NM" ) selected @endif>NM</option>



                                                        <option value="NY" @if($contact_info['state']=="NY" ) selected @endif>NY</option>



                                                        <option value="NC" @if($contact_info['state']=="NC" ) selected @endif>NC</option>



                                                        <option value="ND" @if($contact_info['state']=="ND" ) selected @endif>ND</option>



                                                        <option value="MP" @if($contact_info['state']=="MP" ) selected @endif>MP</option>



                                                        <option value="OH" @if($contact_info['state']=="OH" ) selected @endif>OH</option>



                                                        <option value="OK" @if($contact_info['state']=="OK" ) selected @endif>OK</option>



                                                        <option value="OR" @if($contact_info['state']=="OR" ) selected @endif>OR</option>



                                                        <option value="PW" @if($contact_info['state']=="PW" ) selected @endif>PW</option>



                                                        <option value="PA" @if($contact_info['state']=="PA" ) selected @endif>PA</option>



                                                        <option value="PR" @if($contact_info['state']=="PR" ) selected @endif>PR</option>



                                                        <option value="RI" @if($contact_info['state']=="RI" ) selected @endif>RI</option>



                                                        <option value="SC" @if($contact_info['state']=="SC" ) selected @endif>SC</option>



                                                        <option value="SD" @if($contact_info['state']=="SD" ) selected @endif>SD</option>



                                                        <option value="TN" @if($contact_info['state']=="TN" ) selected @endif>TN</option>



                                                        <option value="TX" @if($contact_info['state']=="TX" ) selected @endif>TX</option>



                                                        <option value="UT" @if($contact_info['state']=="UT" ) selected @endif>UT</option>



                                                        <option value="VT" @if($contact_info['state']=="VT" ) selected @endif>VT</option>



                                                        <option value="VI" @if($contact_info['state']=="VI" ) selected @endif>VI</option>



                                                        <option value="VA" @if($contact_info['state']=="VA" ) selected @endif>VA</option>



                                                        <option value="WA" @if($contact_info['state']=="WA" ) selected @endif>WA</option>



                                                        <option value="WV" @if($contact_info['state']=="WV" ) selected @endif>WV</option>



                                                        <option value="WI" @if($contact_info['state']=="WI" ) selected @endif>WI</option>



                                                        <option value="WY" @if($contact_info['state']=="WY" ) selected @endif>WY</option>



                                                    </select>



                                                </div>



                                                <div class="col-md-4 col-xs-4">



                                                    <input type="text" class="form-control" id="cont_zip" maxlength="5" name="contact_info[zipcode]" value="{{$contact_info['zipcode']}}" placeholder="Zip">



                                                </div>



                                            </div>



                                        </div>



                                    </div>







                                    <div class="form-tab">



                                        <label class="col-md-3">Telephone 1 :</label>



                                        <div class="col-md-7">



                                            <div class="row">



                                                <div class="col-md-4 col-xs-4">



                                                    <input type="tel" name="contact_info[telephone1]" value="{{$contact_info['telephone1']}}" id="cont_telephone_number1" class="form-control" placeholder="">



                                                </div>



                                                <div class="col-md-4 col-xs-4">



                                                    <select id="telephone_type1" name="contact_info[teletype1]" class="form-control" placeholder="">



                                                        <option value="">Select</option>



                                                        <option value="Mobile" @if($contact_info['teletype1']=="Mobile" ) selected @endif>Mobile</option>



                                                        <option value="Resident" @if($contact_info['teletype1']=="Resident" ) selected @endif>Resident</option>



                                                        <option value="Office" @if($contact_info['teletype1']=="Office" ) selected @endif>Work</option>



                                                        <option value="Other" @if($contact_info['teletype1']=="Other" ) selected @endif>Other</option>



                                                    </select>



                                                </div>



                                                <div class="col-md-4 col-xs-4">



                                                    <input class="form-control fsc-input" id="cont_telephone_ext1" maxlength="5" name="contact_info[ext1]" value="{{$contact_info['ext1']}}" placeholder="Ext" type="text">



                                                </div>



                                            </div>



                                        </div>



                                    </div>











                                    <div class="form-tab">



                                        <label class="col-md-3">Telephone 2 :</label>



                                        <div class="col-md-7">



                                            <div class="row">



                                                <div class="col-md-4 col-xs-4">



                                                    {{-- <input type="tel" name="contact_info[telephone2]" value="{{$contact_info['telephone2']}}" id="cont_telephone_number2" class="form-control" placeholder=""> --}}

                                                    <input type="tel" name="contact_info[telephone2]" value="{{ $contact_info['telephone2'] ?? '' }}" id="cont_telephone_number2" class="form-control" placeholder="Enter telephone number">



                                                    @if ($errors->has('telephone2'))



                                                    <span class="help-block">



                                                        <strong>{{ $errors->first('telephone2') }}</strong>



                                                    </span>



                                                    @endif



                                                </div>



                                                <div class="col-md-4 col-xs-4">



                                                    <select id="cont_telephone_type2" name="contact_info[teletype2]" class="form-control" placeholder="">



                                                        <option value="">Select</option>



                                                        <option value="Mobile" @if($contact_info['teletype2']=="Mobile" ) selected @endif>Mobile</option>



                                                        <option value="Resident" @if($contact_info['teletype2']=="Resident" ) selected @endif>Resident</option>



                                                        <option value="Office" @if($contact_info['teletype2']=="Office" ) selected @endif>Work</option>



                                                        <option value="Other" @if($contact_info['teletype2']=="Other" ) selected @endif>Other</option>



                                                    </select>



                                                </div>



                                                <div class="col-md-4 col-xs-4">



                                                    <input class="form-control" id="cont_telephone_ext2" maxlength="5" name="contact_info[ext2]" value="{{$contact_info['ext2']}}" placeholder="Ext" type="text">



                                                </div>



                                            </div>



                                        </div>



                                    </div>







                                    <div class="form-tab">



                                        <label class="col-md-3">Fax :</label>



                                        <div class="col-md-7">



                                            <div class="row">



                                                <div class="col-md-4">



                                                    <input type="text" name="contact_info[fax]" id="cont_fax" value="{{$contact_info['fax']}}" class="form-control" placeholder="Fax Number">



                                                </div>



                                            </div>



                                        </div>



                                    </div>







                                    <div class="form-tab">



                                        <label class="col-md-3">Email :</label>



                                        <div class="col-md-7">



                                            <div class="row">



                                                <div class="col-md-8">



                                                    <input type="email" value="{{$contact_info['email']}}" name="contact_info[email]" class="form-control" placeholder="Email">



                                                </div>



                                            </div>



                                        </div>



                                    </div>



                                    <div class="form-tab">



                                        <label class="col-md-3">Relationship :</label>



                                        <div class="col-md-7">



                                            <div class="row">



                                                <div class="col-md-8">



                                                    <input type="text" value="{{$contact_info['relationship']}}" name="contact_info[relationship]" class="form-control" placeholder="Relationship">







                                                </div>



                                            </div>



                                        </div>



                                    </div>



                                    <div class="form-tab">



                                        <label class="col-md-3">Note For Emergency :</label>



                                        <div class="col-md-7">



                                            <div class="row">



                                                <div class="col-md-8">



                                                    <textarea name="contact_info[notes]" id="comments1" rows="1" class="form-control fsc-input">{{$contact_info['notes']}}</textarea>



                                                    @if ($errors->has('email'))



                                                    <span class="help-block">



                                                        <strong>{{ $errors->first('email') }}</strong>



                                                    </span>



                                                    @endif



                                                </div>



                                            </div>



                                        </div>



                                    </div>



                                    <div class="form-tab">

                                        <div class="col-xs-12">

                                            <div class="btn-box">

                                                <ul>

                                                     <li><button type="submit" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important">Save</button></li> 

                                                    <li><a href="{{ url('/employee/employeedashboard') }}" class="btn_new_cancel" style="padding:0px !important; width: 78px !important; height:26px !important">Cancel</a></li>

                                                </ul>                                               

                                            </div>

                                        </div>

                                    </div>

                                </form>    

                            </div>

                            <div class="tab-pane {{$active3}} security-tab" id="3">

                                <form method="post" id="employeeprofile" action="{{ route('employeeprofile.update', Auth::user()->id) }}" enctype="multipart/form-data">

                                    {{ csrf_field() }}

                                    {{ method_field('PATCH') }}

                                    <input type="hidden" name="tabtoredirect" value="3">

                                    <div class="form-tab-title">

                                        <h4>Security Information</h4>

                                    </div>

                                    

                                    <div class="form-tab">

                                        <label class="control-label col-lg-4 col-md-3">User Name :</label>

                                        <div class="col-lg-6 col-md-8">

                                            <input type="text" name="username" value="{{ $employeeDetail->email }}" class="form-control" placeholder="User Name" readonly>

                                        </div>

                                    </div>

                                    <div class="form-tab {{ $errors->has('password') ? ' has-error' : '' }}">

                                        <label class="control-label col-lg-4 col-md-3">Password :</label>

                                        <div class="col-lg-6 col-md-8">

                                            <input type="password" name="password" data-bv-field="password" value="{{ $employeeDetail->npassword }}" id="password1" class="form-control" readonly>

                                            <span toggle="#password1" class="fa fa-fw field-icon toggle-password1 fa-eye" style="position: absolute;top: 9px;right: 19px;"></span>

                                            @if ($errors->has('password'))

                                            <span class="help-block">

                                                <strong>{{ $errors->first('password') }}</strong>

                                            </span>

                                            @endif

                                        </div>

                                    </div>

                                    <script>

                                        $(document).on('click', '.toggle-password1', function() {

                                            $(this).toggleClass("fa-eye fa-eye-slash");

                                            var input = $($(this).attr('toggle'));

                                            input.attr('type') === 'password' ? input.attr('type', 'text') : input.attr('type',

                                                'password')

                                        });

                                    </script>

                                    <div class="form-tab" style="display: none;">

                                        <label class="control-label col-lg-4 col-md-3">New Password :</label>

                                        <div class="col-lg-6 col-md-8">

                                            <input type="password" name="newpassword" id="newpassword" value="{{ $employeeDetail->newpassword }}" class="form-control" style="display: none;">

                                            <div id="messages"></div>

                                            <div class="pwstrength_viewport_progress"></div>

                                        </div>

                                    </div>



                                    <div class="form-tab" style="display: none;">

                                        <label class="control-label col-lg-4 col-md-3">Confirm Password :</label>

                                        <div class="col-lg-6 col-md-8">

                                            <input type="password" name="cpassword" id="cpassword" value="{{ $employeeDetail->newpassword }}" class="form-control" style="display: none;">

                                        </div>

                                    </div>

                                    <div class="form-tab">

                                        <label class="control-label col-md-4 col-xs-12"style="margin-top: 3px;">Reset Days :</label>

                                        <div class="col-md-2 col-xs-4">

                                            <select name="reset_days"  id="reset_days" class="form-control">

                                                @if(empty(Auth::user()->reset_days)) 

                                                @endif                                                                  

                                                <option value="">-- Select --</option>

                                                <option value="30" @if(Auth::user()->reset=='30') selected @endif>30</option>

                                                <option value="90" @if(Auth::user()->reset=='90') selected @endif>90</option>

                                                <option value="120" @if(Auth::user()->reset=='120') selected @endif>120</option>

                                                <option value="365" @if(Auth::user()->reset=='365') selected @endif>365</option>

                                            </select>

                                            @if ($errors->has('reset_days'))

                                            <span class="help-block">

                                                <strong>{{ $errors->first('reset_days') }}</strong>

                                            </span>

                                            @endif

                                        </div>

                                        <label class="control-label col-md-2 col-xs-12" style="margin-top: 3px;">Reset Date :</label>

                                        <div class="col-md-2 col-xs-4">  

                                            <input type="text" name="resetdate" value="{{ date('M/d/Y',strtotime(Auth::user()->resetdate)) }}" id="resetdate" class="form-control" readonly style="">

                                        </div>

                                    </div>

                                    <!-- <div class="form-tab">



                                        <label class="control-label col-lg-4 col-md-3">Reset Days :</label>

                                        <div class="col-lg-6 col-md-8">

                                            <div class="row">

                                                <div class="col-md-4 col-xs-4">

                                                    

                                                </div>

                                                <div class="col-md-4 col-xs-4">

                                                    

                                                </div>

                                            </div>

                                        </div>

                                    </div> -->



                                    <div class="form-tab-title" style="margin-top:15px !important;">



                                        <h4>Login Information</h4>



                                    </div>

                                    <div class="form-group  ">



                                    <div class="control-label col-lg-4 col-md-3  col-xs-12">&nbsp;</div>



                                    <div class="col-lg-6 col-md-8  col-xs-12">



                                        <span style="margin-top: 2px;"><input type="checkbox" id="myCheck" onclick="myFunction12()" name="myCheck"></span>

                                        <label class="fsc-form-label" for="myCheck" style="margin-left: 40px;margin-top: 5px;"> Shows Security Question </label>



                                    </div>



                                        </div>

                                 <div class="questionbox" id="questionbox" style="display:none;">



                                    <div class="form-tab">



                                        <label class="control-label col-lg-4 col-md-3">Question 1 :</label>



                                        <div class="col-lg-6 col-md-8">



                                            <select name="que1" id="question1" class="form-control">



                                                <option value="">Select</option>



                                                <option value="What was your favorite place to visit as a child?" @if ($employeeDetail->question1 == 'What was your favorite place to visit as a child?') selected @endif>What was



                                                    your favorite place to visit as a child?</option>



                                                <option value="Who is your favorite actor, musician, or artist?" @if ($employeeDetail->question1 == 'Who is your favorite actor, musician, or artist?') selected @endif>Who is your



                                                    favorite actor, musician, or artist?</option>



                                                <option value="What is the name of your favorite pet?" @if ($employeeDetail->question1 == 'What is the name of your favorite pet?') selected @endif>What is the



                                                    name of your favorite pet?</option>



                                                <option value="In what city were you born?" @if ($employeeDetail->question1 == 'In what city were you born?') selected @endif>In what city



                                                    were you born?</option>



                                                <option value="What is the name of your first school?" @if ($employeeDetail->question1 == 'What is the name of your first school?') selected @endif>What is the



                                                    name of your first school?</option>



                                            </select>



                                        </div>



                                    </div>



                                    <div class="form-tab">



                                        <label class="control-label col-lg-4 col-md-3">Answer 1 :</label>



                                        <div class="col-lg-6 col-md-8">



                                            <input type="password" name="ans1" id="ans1" value="{{ $employeeDetail->answer1 }}" class="form-control" placeholder=""> <span toggle="#ans1" class="fa fa-fw fa-eye field-icon toggle-password1" style="position: absolute;top: 9px;right: 19px;"></span>



                                        </div>



                                    </div>







                                    <div class="form-tab">



                                        <label class="control-label col-lg-4 col-md-3">Question 2 :</label>



                                        <div class="col-lg-6 col-md-8">



                                            <select name="que2" id="question2" class="form-control">



                                                <option value="">Select</option>



                                                <option value="What is your favorite movie?" @if ($employeeDetail->question2 == 'What is your favorite movie?') selected @endif>What is your



                                                    favorite movie?</option>



                                                <option value="What was the make of your first car?" @if ($employeeDetail->question2 == 'What was the make of your first car?') selected @endif>What was the



                                                    make of your first car?</option>



                                                <option value="What is your favorite color?" @if ($employeeDetail->question2 == 'What is your favorite color?') selected @endif>What is your



                                                    favorite color?</option>



                                                <option value="What is your father's middle name?" @if ($employeeDetail->question2 == "What is your father's middle name?") selected @endif>What is your



                                                    fathers middle name?</option>



                                                <option value="What is the name of your first grade teacher?" @if ($employeeDetail->question2 == 'What is the name of your first grade teacher?') selected @endif>What is the



                                                    name of your first grade teacher?</option>



                                            </select>



                                        </div>



                                    </div>







                                    <div class="form-tab">



                                        <label class="control-label col-lg-4 col-md-3">Answer 2 :</label>



                                        <div class="col-lg-6 col-md-8">



                                            <input type="password" name="ans2" value="{{ $employeeDetail->answer2 }}" class="form-control" id="ans2" placeholder="">



                                            <span toggle="#ans2" class="fa fa-fw fa-eye field-icon toggle-password1" style="position: absolute;top: 9px;right: 19px;"></span>



                                        </div>



                                    </div>







                                    <div class="form-tab">



                                        <label class="control-label col-lg-4 col-md-3">Question 3 :</label>



                                        <div class="col-lg-6 col-md-8">







                                            <select name="que3" id="question3" class="form-control">



                                                <option value="">Select</option>



                                                <option value="What was your high school mascot?" @if ($employeeDetail->question3 == 'What was your high school mascot?') selected @endif>What was



                                                    your high school mascot?</option>



                                                <option value="Which is your favorite web browser?" @if ($employeeDetail->question3 == 'Which is your favorite web browser?') selected @endif>Which is



                                                    your favorite web browser?</option>



                                                <option value="In what year was your father born?" @if ($employeeDetail->question3 == 'In what year was your father born?') selected @endif>In what year



                                                    was your father born?</option>



                                                <option value="What is the name of your favorite childhood friend?" @if ($employeeDetail->question3 == 'What is the name of your favorite childhood friend?') selected @endif>What is the



                                                    name of your favorite childhood friend?</option>



                                                <option value="What was your favorite food as a child?" @if ($employeeDetail->question3 == 'What was your favorite food as a child?') selected @endif>What was



                                                    your favorite food as a child?</option>



                                            </select>



                                        </div>



                                    </div>







                                    <div class="form-tab">



                                        <label class="control-label col-lg-4 col-md-3">Answer 3 :</label>



                                        <div class="col-lg-6 col-md-8">



                                            <input type="password" name="ans3" value="{{ $employeeDetail->answer3 }}" class="form-control" id="ans3" placeholder="">



                                            <span toggle="#ans3" class="fa fa-fw fa-eye field-icon toggle-password1" style="position: absolute;top: 9px;right: 19px;"></span>



                                        </div>



                                    </div>

                                 </div>    



                                    <div class="form-tab">

                                        <div class="col-xs-12">

                                            <div class="btn-box">

                                                <ul>

                                                    <li><button type="submit" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important">Save</button></li>

                                                    <li><a href="{{ url('/employee/employeedashboard') }}" class="btn_new_cancel" style="padding:0px !important; width: 78px !important; height:26px !important">Cancel</a></li>

                                                </ul>                                                

                                            </div>

                                        </div>

                                    </div>

                                </form>

                            </div>

                            <div class="tab-pane {{$active4}}" id="4">



                                <form method="post" id="employeeprofile" action="{{ route('employeeprofile.update', Auth::user()->id) }}" enctype="multipart/form-data">

                                    {{ csrf_field() }}

                                    {{ method_field('PATCH') }}

                                    <input type="hidden" name="tabtoredirect" value="4">

                                    <!--<div class="form-tab">



                                              <label class="col-md-3">Type of Entity :</label>



                                              <div class="col-md-6">



                                                 <select type="text" class="form-control" name="typeofservice" id="typeofservice" placeholder="Enter Your Company Name" data-bv-field="typeofservice">



                                                    <option value="">---Select---</option>



                                                        <option value="C Corporation" @if (Auth::user()->typeofservice == 'C Corporation') selected @endif>C Corporation</option>



                                                        <option value="S Corporation" @if (Auth::user()->typeofservice == 'S Corporation') selected @endif>S Corporation</option>



                                                        <option value="LLC" @if (Auth::user()->typeofservice == 'LLC') selected @endif>LLC</option>



                                                        <option value="LLP" @if (Auth::user()->typeofservice == 'LLP') selected @endif>LLP </option>



                                                        <option value="Double Member LLC" @if (Auth::user()->typeofservice == 'Double Member LLC') selected @endif>Double Member LLC</option>



                                                        <option value="Single Member LLC" @if (Auth::user()->typeofservice == 'Single Member LLC') selected @endif>Single Member LLC</option>



                                                </select>



                                                        </div>



                                                        </div>-->







                                    <div class="form-tab-title">



                                        <h4>Formation Information</h4>



                                    </div>







                                    <div class="form-tab {{ $errors->has('state_of_formation') ? ' has-error' : '' }}">



                                        <label class="col-md-3">State of Formation :</label>



                                        <div class="col-md-2">



                                            <select name="state_of_formation" id="state_of_formation" class="form-control fsc-input state_of_formation">



                                                @if (empty(Auth::user()->state_of_formation))



                                                <option value=""> State </option>



                                                @else



                                                <option value="{{ Auth::user()->state_of_formation }}">



                                                    {{ Auth::user()->state_of_formation }}

                                                </option>



                                                @endif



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



                                            @if ($errors->has('state_of_formation'))



                                            <span class="help-block">



                                                <strong>{{ $errors->first('state_of_formation') }}</strong>



                                            </span>



                                            @endif



                                        </div>



                                    </div>







                                    <div class="form-tab">



                                        <label class="col-md-3">Legal Name :</label>



                                        <div class="col-md-6">



                                            <input type="text" name="formation_legalname" value="{{ Auth::user()->formation_legalname }}" class="form-control" placeholder="Legal Name">



                                        </div>



                                    </div>







                                    <div class="form-tab {{ $errors->has('contact_number') ? ' has-error' : '' }}">



                                        <label class="col-md-3">Control Number :</label>



                                        <div class="col-md-6">



                                            <input type="text" class="form-control" id="contact_number1" name="contact_number" maxlength="7" value="{{ Auth::user()->contact_number }}" style="text-transform: capitalize;" placeholder="Control Number">



                                            @if ($errors->has('contact_number'))



                                            <span class="help-block">



                                                <strong>{{ $errors->first('contact_number') }}</strong>



                                            </span>



                                            @endif



                                        </div>



                                    </div>







                                    <div class="form-tab">



                                        <label class="col-md-3">Secretary of State :</label>



                                        <div class="col-md-6">



                                            <div class="row">



                                                <div class="col-md-6">



                                                    <a href="#" class="btn btn-primary btn-block">Certificate of



                                                        Formation</a>



                                                </div>



                                                <div class="col-md-6">



                                                    <a href="#" class="btn btn-primary btn-block">Articles of



                                                        Incorporation</a>



                                                </div>



                                            </div>



                                        </div>



                                    </div>







                                    <div class="form-tab">



                                        <label class="col-md-3">Agent Name :</label>



                                        <div class="col-md-6">



                                            <div class="row">



                                                <div class="col-md-4">



                                                    <input type="text" name="agent_fname" value="{{ Auth::user()->agent_fname }}" class="form-control" placeholder="">



                                                </div>



                                                <div class="col-md-4">



                                                    <input type="text" name="agent_mname" value="{{ Auth::user()->agent_mname }}" class="form-control" placeholder="">



                                                </div>



                                                <div class="col-md-4">



                                                    <input type="text" name="agent_lname" value="{{ Auth::user()->agent_lname }}" class="form-control" placeholder="">



                                                </div>



                                            </div>



                                        </div>



                                    </div>











                                    <div class="form-tab-title">



                                        <h4>Shareholder Information</h4>



                                    </div>







                                    <div class="form-tab">



                                        <div class="col-md-12">



                                            <input type="checkbox" placeholder="" name="billingtoo" onclick="FillBilling(this.form)">



                                            <label>Same As Agent</label>



                                        </div>



                                        <div class="share_tabs_main">



                                            <div class="share_tabs">



                                                <div class="share_tab share_firstn">



                                                    <input type="text" id="agent_fname2" name="agent_fname1[]" class="form-control-insu" placeholder="First Name">



                                                </div>



                                                <div class="share_tab share_m">



                                                    <input type="text" id="agent_mname2" name="agent_mname1[]" class="form-control-insu" placeholder="M">



                                                </div>



                                                <div class="share_tab share_lastn">



                                                    <input type="text" id="agent_lname2" name="agent_lname1[]" class="form-control-insu" placeholder="Last Name">



                                                </div>



                                                <div class="share_tab share_position">



                                                    <select name="agent_position[]" id="agent_position" class="form-control-insu">



                                                        <option value="">Position</option>



                                                        <option value="CEO">CEO</option>



                                                        <option value="CFO">CFO</option>



                                                        <option value="Secretary">Secretary</option>



                                                        <option value="Sec">CEO / CFO / Sec.</option>



                                                    </select>



                                                    @if ($errors->has('agent_position'))



                                                    <span class="help-block">



                                                        <strong>{{ $errors->first('agent_position') }}</strong>



                                                    </span>



                                                    @endif



                                                </div>



                                                <div class="share_tab share_persentage">



                                                    <input class="form-control-insu txtOnly form-control numeric1 " name="agent_per[]" value="" type="text" placeholder="" id="agent_per">



                                                    @if ($errors->has('agent_per'))



                                                    <span class="help-block">



                                                        <strong>{{ $errors->first('agent_per') }}</strong>



                                                    </span>



                                                    @endif



                                                </div>



                                                <div class="share_tab share_date">



                                                    <input name="effective_date[]" value="" type="text" placeholder="Effective Date" id="effective_date" class="txtOnly form-control effective_date form-control-insu">



                                                    @if ($errors->has('effective_date'))



                                                    <span class="help-block">



                                                        <strong>{{ $errors->first('effective_date') }}</strong>



                                                    </span>



                                                    @endif



                                                </div>



                                                <input name="conid[]" value="" type="hidden" placeholder="" id="conid" class="textonly form-control" />







                                                <div class="share_add">



                                                    <!--<button type="button" id="add_row1" class="addbtn btn-success">ADD</button>-->



                                                    <button class="btn_new btn-renew btnaddrecord" type="button" onclick="education_fields();"> Add </button>







                                                </div>







                                                <div id="education_fields"> </div>



                                            </div>











                                            @foreach ($admin2 as $ak)



                                            @if ($ak->agent_fname1 == null)



                                            @else



                                            <div class="share_tabs">



                                                <div class="share_tab share_firstn">



                                                    <input name="agent_fname1[]" value="{{ $ak->agent_fname1 }}" type="text" id="agent_fname1" placeholder="First name" class="textonly form-control" />



                                                    @if ($errors->has('agent_fname1'))



                                                    <span class="help-block">



                                                        <strong>{{ $errors->first('agent_fname1') }}</strong>



                                                    </span>



                                                    @endif



                                                </div>



                                                <div class="share_tab share_m {{ $errors->has('agent_mname1') ? ' has-error' : '' }}">







                                                    <input name="agent_mname1[]" value="{{ $ak->agent_mname1 }}" type="text" placeholder="M" id="agent_mname1" class="textonly form-control" />



                                                    @if ($errors->has('agent_mname1'))



                                                    <span class="help-block">



                                                        <strong>{{ $errors->first('agent_mname1') }}</strong>



                                                    </span>



                                                    @endif



                                                </div>



                                                <div class="share_tab share_lastn {{ $errors->has('agent_lname1') ? ' has-error' : '' }}">



                                                    <input name="agent_lname1[]" value="{{ $ak->agent_lname1 }}" type="text" placeholder="Last Name" id="agent_lname1" class="textonly form-control" />



                                                    @if ($errors->has('agent_lname1'))



                                                    <span class="help-block">



                                                        <strong>{{ $errors->first('agent_lname1') }}</strong>



                                                    </span>



                                                    @endif



                                                </div>



                                                <div class="share_tab share_position">



                                                    <select name="agent_position[]" id="agent_position_{{ $ak->id }}" class="form-control fsc-input agent_position">



                                                        <option value="">Position</option>



                                                        <option value="CEO" @if ($ak->agent_position == 'CEO') selected @endif>



                                                            CEO</option>



                                                        <option value="CFO" @if ($ak->agent_position == 'CFO') selected @endif>



                                                            CFO</option>



                                                        <option value="Secretary" @if ($ak->agent_position == 'Secretary') selected @endif>



                                                            Secretary</option>



                                                        <option value="Sec" @if ($ak->agent_position == 'Sec') selected @endif>



                                                            CEO / CFO / Sec.</option>



                                                    </select>



                                                    @if ($errors->has('agent_position'))



                                                    <span class="help-block">



                                                        <strong>{{ $errors->first('agent_position') }}</strong>



                                                    </span>



                                                    @endif



                                                </div>







                                                <div class="share_tab share_persentage {{ $errors->has('agent_per') ? ' has-error' : '' }}">



                                                    <input name="agent_per[]" value="{{ $ak->agent_per }}" type="text" placeholder="" id="agent_per" class="txtOnly  num form-control numeric1" />



                                                    <div class="cc"></div>



                                                    @if ($errors->has('agent_per'))



                                                    <span class="help-block">



                                                        <strong>{{ $errors->first('agent_per') }}</strong>



                                                    </span>



                                                    @endif



                                                </div>



                                                <div class="share_tab share_date">



                                                    <input name="effective_date[]" value="{{ $ak->effective_date }}" type="text" placeholder="Effective Date" id="" class="effective_date txtOnly form-control form-control-insu">



                                                    @if ($errors->has('effective_date'))



                                                    <span class="help-block">



                                                        <strong>{{ $errors->first('effective_date') }}</strong>



                                                    </span>



                                                    @endif



                                                </div>



                                                <div class="share_add">



                                                    <a href="{{ route('employeed.employeedelete', $ak->id) }}" class="remove_field btn btn-primary">Remove</a>



                                                </div>



                                            </div>







                                            <input name="conid[]" value="{{ $ak->id }}" type="hidden" placeholder="" id="conid" class="textonly form-control" />



                                            @endif



                                            @endforeach















                                            <div class="share_tabs_other">



                                                <div class="share_tab share_firstn">&nbsp;</div>



                                                <div class="share_tab share_m">&nbsp;</div>



                                                <div class="share_tab share_lastn">&nbsp;</div>



                                                <div class="share_tab share_position">



                                                    <label class="share_total">Total :</label>



                                                </div>



                                                <div class="share_tab share_persentage">



                                                    <input type="text" name="total" id="total" class="form-control-insu total" value="{{ number_format($total, 2) }}%" placeholder="" readonly>



                                                </div>



                                            </div>



                                        </div>



                                    </div>







                                    <!--<div class="form-tab-title">



                                                                                <h4>For Income-Tax Purpose, Select Type of Corporation</h4>



                                                                                </div>



                                                                                <div class="form-tab">



                                                                        <label class="col-md-3" for="">Type of Corp :</label>



                                                                        <div class="col-md-6">



                                                                        <select type="text" class="form-control" name="typeofcorp" id="typeofcorp" placeholder="Enter Your Company Name" onchange="showDiv(this)">



                                                                        <option value="">---Select Type Of Corp---</option>



                                                                                                            <option value="S Corporation ( Form-1120S)" @if (Auth::user()->typeofcorp == 'S Corporation') selected @endif>S Corporation ( Form-1120S) </option>



                                                                                                            <option value="C Corporation ( Form-1120)" @if (Auth::user()->typeofcorp == 'C Corporation') selected @endif>C Corporation ( Form-1120) </option>



                                                                                                            <option value="I Don't Know- Select Later On">I Don't Know- Select Later On</option>



                                                                                                        </select>











                                                    <select type="text" class="form-control" name="typeofcorp" id="typeofcorp"



                                                    placeholder="" data-bv-field="typeofservice" onchange="showDiv(this)">



                                                    <option value="">---Select Type Of Corp---</option>



                                                    <option value="S Corporation (Form-1120S)" @if (Auth::user()->typeofcorp == 'S Corporation') selected @endif>S Corporation ( Form-1120S) </option>



                                                    <option value="C Corporation (Form-1120)" @if (Auth::user()->typeofcorp == 'C Corporation') selected @endif>C Corporation ( Form-1120) </option>



                                                    <option value="I Don't Know- Select Later On" @if (Auth::user()->typeofcorp == 'I Dont Know- Select Later On') selected @endif>I Don't Know- Select Later On</option>



                                                    </select>



                                    </div>



                                                                            </div>-->







                                    <div class="form-tab-button">



                                        <div class="col-md-7 col-md-offset-3" style="margin-left: 39%;">



                                            <button type="submit" class="btn primary1 btn-primary1 btn_new_save" style="width:13%;width:78px !important; padding:0px !important; height:26px !important ">Save</button>



                                            <a href="{{ url('/employee/employeedashboard') }}" class="btn btn-danger" style="width:13%;width:78px !important; padding:0px !important; height:26px !important ">



                                                Cancel </a>



                                        </div>



                                    </div>



                                </form>



                            </div>

                            <div class="tab-pane {{$active5}}" id="5">



                                <form method="post" id="employeeprofile" action="{{ route('employeeprofile.update', Auth::user()->id) }}" enctype="multipart/form-data">







                                    {{ csrf_field() }}



                                    {{ method_field('PATCH') }}



                                    <input type="hidden" name="tabtoredirect" value="5">



                                    <div class="form-tab-title">



                                        <h4>Federal</h4>



                                    </div>







                                    <div class="form-tab">



                                        <label class="col-md-3">Federal ID :</label>



                                        <div class="col-md-6">



                                            <input type="text" name="federal_id" id="federal_id" value="{{ Auth::user()->federal_id }}" class="form-control" placeholder="99-9999999">



                                        </div>



                                    </div>







                                    <div class="form-tab">



                                        <label class="col-md-3">Type of Form To File :</label>



                                        <div class="col-md-6">



                                            <div class="row">



                                                <div class="col-md-6">



                                                    <select type="text" name="type_form" class="form-control">



                                                        <option value="">Select</option>



                                                        <option value="Form-1120" @if (Auth::user()->type_form == '1120') selected @endif> 1120



                                                        </option>



                                                        <option value="Form-1120S" @if (Auth::user()->type_form == '1120S') selected @endif> 1120S



                                                        </option>



                                                        <option value="Form-1020" @if (Auth::user()->type_form == 'Form-1020') selected @endif>



                                                            Form-1020</option>



                                                        <option value="Form-1040-C/E" @if (Auth::user()->type_form == 'Form-1040-C/E') selected @endif>



                                                            Form-1040-C/E</option>



                                                        <option value="Form-1065" @if (Auth::user()->type_form == 'Form-1065') selected @endif>



                                                            Form-1065</option>



                                                        <option value="Form-1020S" @if (Auth::user()->type_form == 'Form-1020S') selected @endif>



                                                            Form-1020S</option>



                                                    </select>



                                                    @if ($errors->has('type_form'))



                                                    <span class="help-block">



                                                        <strong>{{ $errors->first('type_form') }}</strong>



                                                    </span>



                                                    @endif



                                                </div>



                                                <div class="col-md-6">



                                                    <input type="text" class="form-control" id="due_date" name="due_date" value="{{ Auth::user()->due_date }}" placeholder="Due Date">



                                                </div>



                                            </div>



                                        </div>



                                    </div>







                                    <!--<div class="form-tab-title">



                                                                                    <h4>State</h4>



                                                                                    </div>







                                                                                    <div class="form-tab">



                                                                                    <div class="col-md-2">



                                                                                    <label class="">State :</label>



                                                                                        <select name="fedral_state" id="fedral_state" class="form-control">



                                                                                                                            @if (empty(Auth::user()->fedral_state))



                                                                            <option value="">---Select---</option>



                                                                        @else



                                                                            <option value="{{ Auth::user()->fedral_state }}">{{ Auth::user()->fedral_state }}</option>



                                                                            @endif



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



                                                                                                                            @if ($errors->has('fedral_state'))



                                                                            <span class="help-block">



                                                                                                                            <strong>{{ $errors->first('fedral_state') }}</strong>



                                                                                                                            </span>



                                                                            @endif



                                                                                                                        </div>







                                                                                                                        <div class="col-md-3">



                                                                                        <label class="">State Taxpayer ID :</label>



                                                                                                                            <input name="authority" value="{{ Auth::user()->authority }}" type="text" placeholder="State Taxpayer ID" id="authority" class="form-control col-md-12" />



                                                                                                                            @if ($errors->has('authority'))



                                                                            <span class="help-block">



                                                                                                                            <strong>{{ $errors->first('authority') }}</strong>



                                                                                                                            </span>



                                                                            @endif



                                                                                                                        </div>







                                                                                                                        <div class="col-md-3">



                                                                                        <label class="">Type of Form To File:</label>



                                                                                                                        <select type="text" class="form-control col-md-12" id="type_form1" name="type_form1">



                                                                                        <option value="">Select</option>



                                                                                        <option value="Form-1120" @if (Auth::user()->type_form1 == 'Form-1120') selected @endif>Form-1120</option>



                                                                                        <option value="Form-1120S" @if (Auth::user()->type_form1 == 'Form-1120S') selected @endif>Form-1120S</option>



                                                                                        <option value="Form-1020" @if (Auth::user()->type_form1 == 'Form-1020') selected @endif>Form-1020</option>



                                                                                        <option value="Form-1040-C/E" @if (Auth::user()->type_form1 == 'Form-1040-C/E') selected @endif>Form-1040-C/E</option>



                                                                                        <option value="Form-1065" @if (Auth::user()->type_form1 == 'Form-1065') selected @endif>Form-1065</option>



                                                                                        <option value="Form-1020S" @if (Auth::user()->type_form1 == 'Form-1020S') selected @endif>Form-1020S</option>



                                                                                        </select>



                                                                                                                        @if ($errors->has('type_form1'))



                                                                            <span class="help-block">



                                                                                                                        <strong>{{ $errors->first('type_form1') }}</strong>



                                                                                                                        </span>



                                                                            @endif



                                                                                                                        </div>







                                                                                                                        <div class="col-md-3">



                                                                                                                    <label class="">Expire Date :</label>



                                                                                                                        <input type="text" class="form-control col-md-12" id="due_date1" name="due_date1" value="{{ Auth::user()->due_date1 }}" readonly>



                                                                            @if ($errors->has('ex_date'))



                                                                            <span class="help-block">



                                                                            <strong>{{ $errors->first('ex_date') }}</strong>



                                                                            </span>



                                                                            @endif



                                                                                                                    </div>



                                                                                                                    </div>







                                                                                                                    <div class="form-tab-title">



                                                                                    <h4>Business License</h4>



                                                                                    </div>







                                                                                    <div class="form-tab {{ $errors->has('business_license_jurisdiction') ? ' has-error' : '' }}">



                                                                                                                <div class="col-md-3">



                                                                                    <label class="control-label" style="font-size:15px;">Business License Jurisdiction :</label>



                                                                                                                        <select type="text" class="form-control" id="type_form3" name="business_license_jurisdiction">



                                                                                    <option value="">Select</option>



                                                                                    <option value="City" @if (Auth::user()->business_license_jurisdiction == 'City') selected @endif>City</option>



                                                                                    <option value="County" @if (Auth::user()->business_license_jurisdiction == 'County') selected @endif>County</option>



                                                                                    </select>



                                                                                                                        @if ($errors->has('business_license_jurisdiction'))



                                                                            <span class="help-block">



                                                                                                                        <strong>{{ $errors->first('business_license_jurisdiction') }}</strong>



                                                                                                                        </span>



                                                                            @endif



                                                                                                                </div>







                                                                                                            <div class="col-md-2">



                                                                                    <label id="city-change" class="control-label" style="display:none;">City :</label>



                                                                                    <label id="county-change" class="control-label">County :</label>



                                                                                    <select type="text" class="form-control" id="business_license" name="business_license">



                                                                                    <option value="{{ Auth::user()->business_license }}">{{ Auth::user()->business_license }}</option>



                                                                                    </select>



                                                                                    <input name="business_license2" placeholder="" style="display:none" value="" type="text" id="business_license2" class="form-control" />



                                                                            @if ($errors->has('business_license'))



                                                                            <span class="help-block">



                                                                            <strong>{{ $errors->first('business_license') }}</strong>



                                                                            </span>



                                                                            @endif



                                                                                                                </div>







                                                                                    <div class="col-md-2">



                                                                                    <label id="city-change1" class="control-label" style="display:none;">City # :</label>



                                                                                    <label id="county-change1" class="control-label">County # :</label>



                                                                                                                        <input name="business_license1" placeholder="" value="{{ Auth::user()->business_license1 }}" type="text" id="business_license1" class="form-control" />



                                                                                                                        @if ($errors->has('business_license1'))



                                                                            <span class="help-block">



                                                                                                                        <strong>{{ $errors->first('business_license1') }}</strong>



                                                                                                                        </span>



                                                                            @endif



                                                                                                                </div>



                                                                                    



                                                                                    <div class="col-md-2">



                                                                                    <label id="county-change1" class="control-label">License # :</label>



                                                                                                                        <input name="business_license3" placeholder="" value="{{ Auth::user()->business_license3 }}" type="text" id="business_license1" class="form-control" />



                                                                                                                        @if ($errors->has('business_license3'))



                                                                            <span class="help-block">



                                                                                                                        <strong>{{ $errors->first('business_license3') }}</strong>



                                                                                                                        </span>



                                                                            @endif



                                                                                                                </div>







                                                                                    <div class="col-md-2">



                                                                                                                    <label class="control-label">Expire Date :</label>



                                                                                                                        <input type="text" class="form-control" id="due_date2" name="due_date2" value="{{ Auth::user()->due_date2 }}">



                                                                                                                    



                                                                                                                </div>



                                                                                                            </div>







                                                                                    <div class="form-tab">



                                                                                                <div class="col-md-12 col-sm-12 col-xs-12">



                                                                                    <div class="col-md-2"></div>



                                                                                                                    <div class="col-md-2"></div>



                                                                                                                    <div class="col-md-2"></div>



                                                                                                                    



                                                                                                                    <div class="col-md-2">



                                                                                    <a href="javascript:void(0);" class="btn btn-success Pro-btn">Renew Now</a>



                                                                                                                    </div>



                                                                                                                    <div class="col-md-2">



                                                                                    <a href="javascript:void(0);" class="btn btn-success Pro-btn">View License</a>



                                                                                                                    </div>



                                                                                    <div class="col-md-2"></div>



                                                                                    </div>



                                                                                    </div>-->







                                    <div class="form-tab-title">



                                        <h4>Insurance License Information</h4>



                                    </div>







                                    <div class="insu_tabs_main">



                                        <div class="insu_tabs">



                                            <div class="insu_tab insu_state">



                                                <label>State :</label>



                                                <select name="" id="" class="form-control-insu" placeholder="State">



                                                    <option value="GA">GA</option>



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



                                            <div class="insu_tab insu_type_l">



                                                <label>Type of License :</label>



                                                <select type="text" class="form-control-insu">



                                                    <option value="">Select</option>



                                                    <option value="">Life</option>



                                                    <option value="">Health</option>



                                                    <option value="">Life & Health</option>



                                                    <option value="">Property & Casualty</option>



                                                </select>



                                            </div>



                                            <div class="insu_tab insu_licen_id">



                                                <label>License # :</label>



                                                <input type="text" class="form-control-insu" placeholder="">



                                            </div>



                                            <div class="insu_tab insu_license">



                                                <label>License ?? :</label>



                                                <select type="text" class="form-control-insu">



                                                    <option value="">Select</option>



                                                    <option value="">Agent</option>



                                                    <option value="">Broker</option>



                                                    <option value="">Company Name</option>



                                                </select>



                                            </div>



                                            <div class="insu_tab insu_expire">



                                                <label>Expire Date :</label>



                                                <input type="text" class="form-control-insu" placeholder="">



                                            </div>



                                            <div class="insu_tab insu_notes">



                                                <label>Notes :</label>



                                                <input type="text" class="form-control-insu" placeholder="">



                                            </div>



                                            <div class="insu_add" style="width: 7% !important;">



                                                <button id="add_row" type="button" class="btn_new btn-renew btnaddrecord">ADD</button>



                                            </div>



                                        </div>



                                    </div>

                                   

                                    <div class="form-tab-button">



                                        <div class="col-md-7 col-md-offset-5" style="margin-left: 39%; text-align: center;">



                                            <button type="submit" class="btn primary1 btn-primary1 btn_new_save" style="width:13%;width:78px !important; padding:0px !important; height:26px !important ">Save</button>



                                            <a href="{{ url('/employee/employeedashboard') }}" class="btn btn-danger" style="width:13%;width:78px !important; padding:0px !important; height:26px !important ">



                                                Cancel </a>



                                        </div>



                                    </div>



                                </form>



                            </div>

                            <div class="tab-pane {{$active6}}" id="6">



                                <form method="post" id="employeeprofile" action="{{ route('employeeprofile.update', Auth::user()->id) }}" enctype="multipart/form-data">







                                    {{ csrf_field() }}



                                    {{ method_field('PATCH') }}



                                    <input type="hidden" name="tabtoredirect" value="6">



                                    <div class="form-tab-title">



                                        <h4>Hiring Information</h4>



                                    </div>







                                    <div class="form-tab">

                                        <label class="col-md-3  col-xs-12">Hire Date : </label>                                    

                                        <div class="col-lg-2  col-md-3 col-xs-4">

                                            <div class="dropdown">

                                                <input name="hiremonth" type="text" value="{{ $employeeDetail->hiremonth }}" id="hiremonth" class="form-control datepicker opendate" style="">

                                            </div>

                                        </div>

                                        <div class="blank-div col-md-6"></div>

                                        <label class="col-lg-2 col-md-3 col-xs-12 ws-n">Termination Date : </label>                                                

                                        <div class="col-lg-2 col-md-3 col-xs-4">

                                            <input name="termimonth" type="text" value="{{ $employeeDetail->termimonth }}" id="termimonth" class="form-control datepicker opendate"style="">

                                        </div>                                      

                                    </div>



                                    <div class="form-tab">



                                        <label class="col-md-3">Note :</label>



                                        <div class="col-md-6 note-box">

                                            <textarea name="tnote" id="tnote" class="form-control" rows="2">{{ $employeeDetail->tnote }}</textarea>

                                        </div>



                                    </div>



                                    <div id="rehire_section">



                                        @if($employeeDetail->rehiremonth != '')



                                        <div class="form-tab">



                                            <label class="col-md-3">Re-Hire Date :</label>



                                            <div class="col-md-6">



                                                <div class="row">



                                                    <div class="col-md-4">



                                                        <div class="dropdown">



                                                            <input name="rehiremonth" type="text" value="{{ $employeeDetail->rehiremonth }}" id="rehiremonth" class="form-control datepicker opendate">



                                                        </div>



                                                    </div>



                                                    <div class="col-md-4">



                                                        <label class="col-md-12"> Termination Date :</label>



                                                    </div>



                                                    <div class="col-md-4">



                                                        <input name="rehireyear" type="text" value="{{ $employeeDetail->rehireyear }}" id="rehireyear" class="form-control datepicker opendate">



                                                    </div>



                                                </div>



                                            </div>



                                        </div>







                                        <div class="form-tab">



                                            <label class="col-md-3">Note :</label>



                                            <div class="col-md-8">



                                                <div class="row">



                                                    <div class="col-md-9">



                                                        <textarea name="rh_note" id="tnote" class="form-control" rows="2">{{ $employeeDetail->rh_note }}</textarea>



                                                    </div>



                                                </div>



                                            </div>



                                        </div>



                                        @endif



                                    </div>







                                    <div class="form-tab-title">



                                        <h4>Branch / Department Information</h4>



                                    </div>







                                    <div class="form-tab">



                                        <label class="col-md-3">Branch City :</label>



                                        <div class="col-md-6">



                                            <div class="row">



                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 fsc-form-col">



                                                    <select name="branch_city" id="branch_city" class="form-control tttt  fsc-input category">



                                                        <option value="">---Select---</option>



                                                        @foreach ($branch as $pos)



                                                        <option value="{{ $pos->city }}" @if ($employeeDetail->branch_city == $pos->city) selected @endif>



                                                            {{ $pos->city }}

                                                        </option>



                                                        @endforeach







                                                    </select>



                                                </div>



                                            </div>



                                        </div>



                                    </div>







                                    <div class="form-tab">



                                        <label class="col-md-3">Branch Name :</label>



                                        <div class="col-md-6">

                                            <input type="text" class="form-control tttt fsc-input" id="branch_name" name="branch_name" placeholder="" value="{{ $employeeDetail->branch_name }}">

                                        </div>



                                    </div>







                                    <div class="form-tab">



                                        <label class="col-md-3">Position :</label>



                                        <div class="col-md-6">



                                            <div class="row">



                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 fsc-form-col">



                                                    <select name="position" id="position" class="form-control tttt fsc-input">



                                                        <option value="">---Select--Position---</option>



                                                        @foreach ($position as $pos)



                                                        <option value="{{ $pos->id }}" @if ($employeeDetail->position == $pos->id) selected @endif>



                                                            {{ $pos->position }}

                                                        </option>



                                                        @endforeach



                                                    </select>



                                                </div>



                                            </div>



                                        </div>



                                        <div class="col-md-3">



                                                <input type="checkbox" class="tttt1" id="super" name="super" value="1" @if ($employeeDetail->super == '1') checked @endif><label for="super" style="margin-left: 45px;margin-top: 5px;">Supervisor</label>



                                        </div>



                                    </div>







                                    <div class="form-tab">



                                        <label class="col-md-3">Note :</label>



                                        <div class="col-md-6">



                                            <div class="row">



                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 fsc-form-col">



                                                    <textarea name="note" id="note" class="form-control fsc-input tttt">{{ $employeeDetail->note }}</textarea>



                                                </div>



                                            </div>



                                        </div>



                                    </div>





                                    <div class="form-tab">

                                        

                                        <div class="col-xs-12">

                                            <div class="btn-box">

                                                <ul>

                                                    <li><button type="submit" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important">Save</button></li>

                                                    <li><a href="{{ url('/employee/employeedashboard') }}" class="btn_new_cancel" style="padding:0px !important; width: 78px !important; height:26px !important;margin:0 !important;">Cancel</a></li>

                                                </ul>

                                                

                                                

                                            </div>

                                        </div>

                                    </div>



                                </form>



                            </div>

                            <div class="tab-pane {{$active7}}" id="7">



                                <form method="post" id="employeeprofile" action="{{ route('employeeprofile.update', Auth::user()->id) }}" enctype="multipart/form-data">



                                    {{ csrf_field() }}



                                    {{ method_field('PATCH') }}



                                    <input type="hidden" name="tabtoredirect" value="7">



                                    <div class="form-tab-title">



                                        <h4>Pay Information</h4>



                                    </div>



                                    <div class="form-tab">



                                        <div class="">



                                            <div class="table-responsive">



                                                <table class="table table-bordered">



                                                    <thead>



                                                        <tr>



                                                            <th style="width:10%;padding:5px;text-align: center;">Pay Method</th>

                                                            <th style="width:12%;padding:5px;text-align: center;">Pay Duration</th>

                                                            <th style="width:11%;padding:5px;text-align: center;">Pay Rate</th>

                                                            <th style="width:12%;padding:5px;text-align: center;min-width: 130px;">Effective Date</th>

                                                            <th style="width:40%;padding:5px;text-align: center;">Note</th>



                                                            <!-- <th style="width:5%;" class="noExport">Action</th> -->



                                                        </tr>



                                                    </thead>



                                                    <tbody class="addpayinfo">



                                                        <tr>



                                                            <td style="padding: 5px;">



                                                            <select name="pay_info[pay_method]" id="pay_method" class="form-control" <?php if ($employeeDetail->type == 'User') { ?> readonly="" style="pointer-events: none;" <?php } ?>>

                                                                    <option value=""> Select </option>

                                                                    <option value="Salary" @if ($pay_info['pay_method']=='Salary' ) selected @endif>Salary

                                                                    </option>

                                                                    <option value="Hourly" @if ($pay_info['pay_method']=='Hourly' ) selected @endif>Hourly

                                                                    </option>

                                                                </select>



                                                            </td>



                                                            <td>

                                                            <select name="pay_info[frequency]" id="pay_frequency" class="form-control" <?php if ($employeeDetail->type == 'User') { ?> readonly="" style="pointer-events: none;" <?php } ?>>

                                                                    <option value=""> Select </option>

                                                                    <option value="Weekly" @if ($pay_info['pay_duration']=='Weekly' ) selected @endif>Weekly

                                                                    </option>

                                                                    <option value="Bi-Weekly" @if ($pay_info['pay_duration']=='Bi-Weekly' ) selected @endif>Bi-Weekly

                                                                    </option>

                                                                    <option value="Semi-Monthly" @if ($pay_info['pay_duration']=='Semi-Monthly' ) selected @endif>Semi-Monthly

                                                                    </option>

                                                                    <option value="Monthly" @if ($pay_info['pay_duration']=='Monthly' ) selected @endif>Monthly

                                                                    </option>

                                                                </select>

                                                            </td>



                                                            <td style="text-align:right;">



                                                                <span class="input-symbol-percent d-sign">



                                                                    <input type="text" name="pay_info[pay_scale]" id="pay_scale" value="{{$pay_info['pay_scale']}}" class="form-control pay_scale_2"style="text-align:right;">



                                                                    <span>



                                                            </td>



                                                            <td><input type="text" name="pay_info[effective_date]" value="{{$pay_info['effective_date']}}" class="form-control paydate_2" style="text-align:center;"></td>



                                                            <td style="padding: 5px;">



                                                            <textarea id="fields" name="pay_info[note]" class="form-control">{{$pay_info['note']}}</textarea>



                                                            </td>



                                                            <!--  <td style="text-align:center;">



                                                                    <a href="#myModalpay_633" id="add_row_pay" role="button" class="btn btn-danger remove_pay" title="Remove field" data-toggle="modal"><span class="glyphicon glyphicon-minus" aria-hidden="true"></span></a>



                                                                </td> -->



                                                        </tr>





                                                        <script>

                                                            $(function() {







                                                                $('.pay_scale_2').blur(function() {







                                                                    $(this).val('$' + $(this).getNum());



                                                                });



                                                            });







                                                            $(".paydate_2").datepicker({



                                                                autoclose: true,



                                                                format: "mm/dd/yyyy",



                                                            });

                                                        </script>







                                                    </tbody>



                                                </table>



                                            </div>



                                        </div>



                                    </div>







                                    <div class="form-tab-title review-title" style="@if($employeeDetail->type == 'User') pointer-events:none; @endif">

                                            <h4>Review Information</h4>



                                            <div class="review" style="text-align:right;position: absolute;right: 80px;">

                                                <button type="button" class="btn btn-warning btn-primary" onclick="addReviewBody()" style="margin-top: -34px;padding: 2px;padding: 5px 10px !important;float:right;">

                                                    Add Review</button>

                                            </div>

                                        </div>

                                        <div class="clearfix"></div>

                                        <div class="review " style="text-align:right;">

                                            <div class="table-responsive">

                                                <table class="table table-bordered">

                                                    <thead>

                                                        <tr>

                                                            <th style="width: 10%;padding: 3px;">Review No.</th>

                                                            <th style="width:12%;min-width: 130px;">Review Date</th>

                                                            <th style="width:10%;">Next Review</th>

                                                            <th style="width:14%;min-width: 130px;">Next Review Date</th>

                                                            <th style="width:12%;">Next Pay Rate</th>

                                                            <th style="width:11%;min-width: 130px;">Effective Date</th>

                                                            <th style="width:35%;">Comments</th>

                                                            <th style="width:5%;" class="noExport">Action</th>

                                                        </tr>

                                                    </thead>

                                                    <tbody class="addreviewinfo" id="reviewinfoBody">

                                                        @if(empty($employee_review))

                                                        <tr>

                                                            <input type="hidden" name="review_info[0][id]" value="" />

                                                            <td style="text-align:center;"> Initial </td>

                                                            <td><input type="text" id="reviewdate_1" name="review_info[0][date]" class="form-control review_date_1 datepicker opendate" required="" style="text-align:center;"></td>

                                                            <td><input type="text" name="review_info[0][day]" class="form-control review_day_1  text-center" required="" onblur="return setNextReviewDate(this)" ></td>

                                                            <td><input type="text" name="review_info[0][next_review_date]" class="form-control next_review_date_1 datepicker opendate" style="text-align:center;"></td>

                                                            <td><span class="input-symbol-percent"><input style="text-align:right;" type="text" name="review_info[0][rate]" class="form-control pay_review_scale_1 number_format" ></span></td>

                                                            <td><input type="text" name="review_info[0][effective_date]" id="effective" class="form-control review_effective_date text-center datepicker opendate"></td>

                                                            <td>

                                                                <textarea cols="40" name="review_info[0][comments]" rows="1" class="form-control review_comments_1"></textarea>

                                                            </td>

                                                            <td style="text-align:center;">

                                                            </td>

                                                        </tr>

                                                        @endif

                                                        @foreach($employee_review AS $review_key => $review)

                                                        <?php $review_key++; ?>

                                                        <tr>

                                                            <input type="hidden" name="review_info[{{$review_key}}][id]" value="{{$review['id']}}" disabled />

                                                            <td style="text-align:center;"> @if($review_key == 1) Initial @else {{$review_key-1}} @endif </td>

                                                            <td><input style="text-align:center;" type="text" id="reviewdate_{{$review_key}}" name="review_info[{{$review_key}}][date]" value="{{date('m/d/Y',strtotime($review['review_date']))}}" class="form-control review_date_1 datepicker rev_date" disabled required=""></td>

                                                            <td><input type="text" name="review_info[{{$review_key}}][day]" class="form-control review_day_1  text-center" value="{{$review['day']}}" required="" onblur="return setNextReviewDate(this)" disabled></td>

                                                            <td><input type="text" readonly="" value="{{date('m/d/Y',strtotime($review['next_rev_date']))}}" name="review_info[{{$review_key}}][next_review_date]" class="form-control next_review_date_1" disabled style="text-align:center;"></td>

                                                            <td>

                                                                <span class="input-symbol-percent">

                                                                    <input type="text" name="review_info[{{$review_key}}][rate]" value="{{$review['next_pay_rate']}}" class="form-control pay_review_scale_1 number_format text-center" disabled style="text-align:right;">

                                                            </td>

                                                            </span>

                                                            <td><input type="text" name="review_info[{{$review_key}}][effective_date]" value="@if($review['effective_date'] != '1970-01-01') {{date('m/d/Y',strtotime($review['effective_date']))}} @endif" class="form-control review_effective_date text-center datepicker" disabled style="text-align:center;"></td>

                                                            <td>

                                                                <textarea cols="40" name="review_info[{{$review_key}}][comments]" rows="1" class="form-control review_comments_1" disabled>{{$review['hiring_comments1']}}</textarea>

                                                            </td>

                                                            <td style="text-align:center;">

                                                                <a href="{{route('deleteEmployeeRevieew',['id'=>$review['id'],'employee_id'=>$employeeDetail->id])}}" role="button" class="btn btn-danger" title="Remove" onclick="return confirm('Are you sure you want to delete?')">

                                                                    <span class="glyphicon glyphicon-minus" aria-hidden="true"></span>

                                                                </a>

                                                            </td>

                                                        </tr>



                                                        @endforeach

                                                    </tbody>

                                                </table>

                                            </div>

                                        </div>

                                        <!-- <div class="form-tab-title">



                                        <h4>Tax Withholding Information</h4>



                                    </div>



                                    <div class="form-tab">



                                        <div class="table-responsive">



                                            <table id="tax-table" class="table table-bordered">



                                                <thead>



                                                    <tr>



                                                        <th style="padding:5px;text-align: center;min-width: 150px;" >



                                                            Year</th>



                                                        <th style="padding:5px;text-align: center;min-width: 150px;" >



                                                            Filling Status</th>



                                                        <th style="padding:5px;text-align: center;min-width: 150px;" >



                                                            Fed. Claim</th>



                                                        <th style="padding:5px;text-align: center;min-width: 150px;" >



                                                            Fed. Add. Wh.</th>



                                                        <th style="padding:5px;text-align: center;min-width: 150px;">



                                                            St. Claim</th>



                                                        <th style="padding:5px;text-align: center;min-width: 150px;">



                                                            St. Add. Wh.</th>



                                                        <th style="padding:5px;text-align: center;min-width: 150px;">



                                                            Local Claim</th>



                                                        <th style="padding:5px;text-align: center;min-width: 150px;">



                                                            Local Add. Wh.</th>



                                                        <th style="padding:5px;text-align: center;min-width: 150px;">



                                                            File</th>



                                                    </tr>



                                                </thead>



                                                <tbody class="addtaxinfo">











                                                    <tr>



                                                        <td style="padding:5px;text-align: center;"><select class="form-control" disabled="">



                                                                <option value="">Select</option>



                                                                <option value="2021">2021</option>



                                                                @if($taxWhInfoDataLast)



                                                                <option value="{{$taxWhInfoDataLast->year_wh}}" selected>{{$taxWhInfoDataLast->year_wh}}</option>



                                                                @endif







                                                            </select>



                                                        </td>



                                                        <td> <select disabled="" id="fillingstatus" class="form-control tttt">



                                                                <option>Select</option>



                                                                <option value="Single" @if($taxWhInfoDataLast) @if($taxWhInfoDataLast->fillingstatus == 'Single') selected @endif @endif>Single



                                                                </option>



                                                                <option value="Married File Jointly" @if($taxWhInfoDataLast) @if($taxWhInfoDataLast->fillingstatus == 'Married File Jointly') selected @endif @endif>Married File



                                                                    Jointly</option>



                                                                <option value="Married File Separately" @if($taxWhInfoDataLast) @if($taxWhInfoDataLast->fillingstatus == 'Married File Separately') selected @endif @endif>Married File



                                                                    Separately</option>



                                                                <option value="Head of Household" @if($taxWhInfoDataLast) @if($taxWhInfoDataLast->fillingstatus == 'Head of Household') selected @endif @endif>Head of Household



                                                                </option>



                                                            </select>



                                                        </td>



                                                        <td><input class="form-control text-center" disabled="" @if($taxWhInfoDataLast) value="{{$taxWhInfoDataLast->fed_claim}}" @endif></td>



                                                        <td><input class="form-control text-center fedwh_2" disabled="" @if($taxWhInfoDataLast) value="{{$taxWhInfoDataLast->fed_wh}}" @endif></td>



                                                        <td><input class="form-control text-center" disabled="" @if($taxWhInfoDataLast) value="{{$taxWhInfoDataLast->st_claim}}" @endif></td>



                                                        <td><input class="form-control text-center stwh_2" disabled="" @if($taxWhInfoDataLast) value="{{$taxWhInfoDataLast->st_wh}}" @endif></td>



                                                        <td><input class="form-control text-center" disabled="" @if($taxWhInfoDataLast) value="{{$taxWhInfoDataLast->local_claims}}" @endif></td>



                                                        <td><input class="form-control text-center localwh_2" disabled="" @if($taxWhInfoDataLast) value="{{$taxWhInfoDataLast->local_wh}}" @endif></td>



                                                        <td style="text-align:center;">



                                                            @if($taxWhInfoDataLast)



                                                            @if($taxWhInfoDataLast->tax_file)



                                                            <a href="{{ url('employee_taxwithhold').'/'.$taxWhInfoDataLast->tax_file }}" target="_blank">{{$taxWhInfoDataLast->tax_file}}</a>



                                                            @endif



                                                            @endif



                                                            <a href="#myModalwh_292" id="add_row_wh" role="button" class="btn btn-danger remove_wh" title="Remove field" data-toggle="modal"><span class="glyphicon glyphicon-minus" aria-hidden="true"></span></a>











                                                        </td>







                                                    </tr>



                                                    <script>

                                                        $(function() {







                                                            $('.fedwh_2').blur(function() {



                                                                $(this).val('$' + $(this).getNum());



                                                            });











                                                            $('.stwh_2').blur(function() {







                                                                $(this).val('$' + $(this).getNum());



                                                            });











                                                            $('.localwh_2').blur(function() {







                                                                $(this).val('$' + $(this).getNum());



                                                            });



                                                        });

                                                    </script>







                                                </tbody>



                                            </table>



                                        </div>



                                    </div> -->





                                    <div class="col-md-12" style="margin-bottom: 25px; display:flex">



                                        <div class="card-header accordion__question">



                                            <a class="card-title">



                                                Uploaded Tax Withholding Information



                                            </a>



                                        </div>



                                        <div class="collapse accordion__answer">



                                            <div class="panel-group" id="accordion">



                                                <div class="panel panel-default">



                                                    <table class="table table-bordered">



                                                        <thead>



                                                            <tr>



                                                                <th width="8%" style="text-align:center">Year</th>



                                                                <th width="17%;" style="text-align:center">Filling Status</th>



                                                                <th width="8%" style="text-align:center">Federal Claim</th>



                                                                <th width="9%" style="text-align:center">Fed. Add. Wh. Amt.</th>



                                                                <th width="8%" style="text-align:center">State Claim</th>



                                                                <th width="9%" style="text-align:center">St. Add. Wh. Amt.</th>



                                                                <th width="8%" style="text-align:center">Local Claim</th>



                                                                <th width="9%" style="text-align:center">Local Add. Wh. Amt.</th>



                                                                <th width="12%" style="text-align:center">File</th>



                                                            </tr>



                                                        </thead>



                                                        <tbody class="addtaxinfo">







                                                            <?php if (count($taxWhInfoData) > 0) { ?>







                                                                @foreach ($taxWhInfoData as $whinfo)



                                                                <tr>







                                                                    <td style="padding-left:0;"><input value="{{ $whinfo->year_wh }}" class="form-control" type="text" readonly="">



                                                                    </td>







                                                                    <td><input value="{{ $whinfo->fillingstatus }}" class="form-control" type="text" readonly="">



                                                                    </td>







                                                                    <td><input type="number" class="form-control text-center" value="{{ $whinfo->fed_claim }}" readonly></td>







                                                                    <td><input class="form-control text-center" type="text" value="{{ $whinfo->fed_wh }}" readonly></td>







                                                                    <td><input type="number" class="form-control text-center" value="{{ $whinfo->st_claim }}" readonly></td>







                                                                    <td><input type="text" class="form-control text-center" value="{{ $whinfo->st_wh }}" readonly></td>







                                                                    <td><input type="number" class="form-control text-center" value="{{ $whinfo->local_claims }}" readonly></td>







                                                                    <td><input class="form-control text-center" type="text" value="{{ $whinfo->local_wh }}" readonly>







                                                                    <td>







                                                                        <?php







                                                                        if ($whinfo->tax_file != '') {







                                                                        ?>







                                                                            <a target="_blank" href="{{ asset('employee_taxwithhold') }}/{{ $whinfo->tax_file }}">{{ $whinfo->tax_file }}</a>







                                                                        <?php







                                                                        }







                                                                        ?>







                                                                    </td>







                                                                </tr>



                                                                @endforeach







                                                            <? } else { ?>







                                                                <tr>







                                                                    <td colspan="10">No Data</td>







                                                                </tr>







                                                            <? } ?>



                                                        </tbody>



                                                    </table>



                                                    <script type="text/javascript">

                                                        $('#sampleTable').DataTable();

                                                    </script>



                                                </div>



                                            </div>



                                        </div>



                                    </div>



                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 " style="padding:0px; @if($employeeDetail->type == 'User') pointer-events:none; @endif">

                                    <div class="form-tab-title" style="margin-bottom: 5px ;width: 100% !important; margin-left: 0 !important;">

                                        <h4>Company Benefits</h4>

                                        <div style="text-align:right;position: absolute;left: 30px;top:14px;" class="none_div">



                                            <span style="float:left;font-weight:bold;margin-right:8px;margin-top: 3px;pointer-events:none;">None :

                                            </span>



                                            @if ($employeeDetail->type != 'user' && isset($employee_benefits) && $employee_benefits->company_benefit > 0)



                                            <input type="checkbox" onclick="ShowHideDiv3(this)" class="none_benefit" id="none" name="none_benefit[]" value="" style="pointer-events:none;">

                                            @else

                                            <input type="checkbox" onclick="ShowHideDiv3(this)" class="none_benefit" id="none" name="none_benefit[]" value="" checked="" style="pointer-events:none;">



                                            @endif



                                            <label for="none" class="pull-left"> </label>



                                        </div>

                                    </div>



                                    <div class="show_benefit" >

                                        <div class="" style="display: flex;flex-direction: column;">



                                        <?php if ($employeeDetail->type != 'user') { ?>



                                            <div class="form-group" style="margin-top: 20px;">



                                                <label class="control-label col-lg-2" style="padding-left: 20px;padding-top:0px;">

                                                    Leave Type: </label>



                                                    <div class="col-lg-10">



                                                        <div class="col-md-12 checkboxbox">



                                                            <div class="row marginbtm15">



                                                                <input type="checkbox" id="regular_leave" style="float: left;" value="regular_leave" @if (isset($employee_benefits) && $employee_benefits->reg_leave_count != null) checked @endif>



                                                                <label class="fsc-form-label" for="regular_leave">Regular Leave</label>



                                                                <div id="regular_leave_section" class="list_div" style="display: none;">



                                                                    <div class="comman_div div_flex  col-lg-4 col-md-12">



                                                                        <input class="form-control" name="total_reg_leave" id="total_reg_leave" value="@if (isset($employee_benefits)) {{ $employee_benefits->reg_leave_count }} @endif" placeholder="Count">



                                                                        <select class="form-control required" name="reg_leave_type" id="reg_leave_type" style="padding:2px !important; margin-left:10px;">

    

                                                                            <option value="">Select regular

                                                                            </option>

    

                                                                            <option value="1" @if (isset($employee_benefits) && $employee_benefits->reg_leave_type == '1') Selected @endif>

                                                                                Day</option>

    

                                                                            <option value="2" @if (isset($employee_benefits) && $employee_benefits->reg_leave_type == '2') Selected @endif>

                                                                                Week</option>

    

                                                                        </select>

                                                                    </div>



                                                                    <!-- <div class="comman_div col-md-2">





                                                                    </div> -->



                                                                    <div class="comman_div div_flex col-lg-4 col-md-6">



                                                                        <label class="fsc-form-label ws-n" style="margin-right: 10px;">Period</label>



                                                                        <select class="form-control" name="regular_leave_type_2" id="regular_leave_type_2" style="padding:2px !important;">



                                                                            <option value="">Select Period

                                                                            </option>



                                                                            <option value="1" @if (isset($employee_benefits) && $employee_benefits->reg_leave_period == '1') Selected @endif>

                                                                                Monthly</option>



                                                                            <option value="2" @if (isset($employee_benefits) && $employee_benefits->reg_leave_period == '2') Selected @endif>

                                                                                Annual</option>



                                                                        </select>



                                                                    </div>



                                                                    <div class="comman_div col-lg-4 col-md-6 div_flex">



                                                                        <label class="fsc-form-label ws-n" style="margin-right: 10px;">Start Date:</label>



                                                                        <div><input value="@if (isset($employee_benefits)) {{ $employee_benefits->reg_leave_start_date }} @endif" style="" class="form-control datepicker" name="regular_leave_startdate" id="regular_leave_startdate"></div>



                                                                    </div>



                                                                </div>



                                                            </div>



                                                            <div class="row marginbtm15">



                                                                <input type="checkbox" id="sick_leave" style="float: left;" value="sick_leave" @if (isset($employee_benefits) && $employee_benefits->sick_leave_count != null) checked @endif>



                                                                <label class="fsc-form-label ws-n" for="sick_leave">Sick Leave</label>



                                                                <div id="sick_leave_section" class="list_div" style="display: none;">



                                                                    <div class="comman_div div_flex  col-lg-4 col-md-12">



                                                                        <input class="form-control" name="total_sick_leave" id="total_sick_leave" value="@if (isset($employee_benefits)) {{ $employee_benefits->sick_leave_count }} @endif" placeholder="Count">

                                                                        <select class="form-control required" name="sick_leave_type" id="sick_leave_type" style="padding:2px !important; margin-left:10px;">

    

                                                                            <option value="">Select</option>

    

                                                                            <option value="1" @if (isset($employee_benefits) && $employee_benefits->sick_leave_type == '1') selected @endif>

                                                                                Day</option>

    

                                                                            <option value="2" @if (isset($employee_benefits) && $employee_benefits->sick_leave_type == '2') selected @endif>

                                                                                Week</option>

    

                                                                        </select>



                                                                    </div>                                                                    



                                                                    <div class="comman_div div_flex col-lg-4 col-md-6">



                                                                        <label class="fsc-form-label ws-n" style="margin-right: 10px;">Period</label>



                                                                        <select class="form-control" name="sick_leave_type_2" id="sick_leave_type_2" style="padding:2px !important;">



                                                                            <option value="">Select Period

                                                                            </option>



                                                                            <option value="1" @if (isset($employee_benefits) && $employee_benefits->sick_leave_period == '1') selected @endif>

                                                                                Monthly</option>



                                                                            <option value="2" @if (isset($employee_benefits) && $employee_benefits->sick_leave_period == '2') selected @endif>

                                                                                Annual</option>



                                                                        </select>



                                                                    </div>



                                                                    <div class="comman_div col-lg-4 col-md-6 div_flex">



                                                                        <label class="fsc-form-label ws-n" style="margin-right: 10px;">Start

                                                                            Date:</label>



                                                                        <div><input value="@if (isset($employee_benefits)) {{ $employee_benefits->sick_leave_start_date }} @endif" style="" class="form-control datepicker" name="sick_leave_startdate" id="sick_leave_startdate"></div>



                                                                    </div>



                                                                </div>



                                                            </div>



                                                            <div class="row marginbtm15">



                                                                <input type="checkbox" id="vacation" style="float: left;" value="vacation" @if (isset($employee_benefits) && $employee_benefits->vacation_count != null) checked @endif>



                                                                <label class="fsc-form-label ws-n" for="vacation">Vacation</label>



                                                                <div id="vacation_section" class="list_div" style="display: none;">



                                                                    <div class="comman_div div_flex  col-lg-4 col-md-12">



                                                                        <input class="form-control" name="total_vacation_leave" id="total_vacation_leave" value="@if (isset($employee_benefits)) {{ $employee_benefits->vacation_count }} @endif" placeholder="Count">



                                                                        <select class="form-control required" name="vacation_type" id="vacation_leave_type" style="padding:2px !important;margin-left: 10px;    ">

    

                                                                            <option value="">Select</option>

    

                                                                            <option value="1" @if (isset($employee_benefits) && $employee_benefits->vacation_type == '1') selected @endif>

                                                                                Day</option>

    

                                                                            <option value="2" @if (isset($employee_benefits) && $employee_benefits->vacation_type == '2') selected @endif>

                                                                                Week</option>

    

                                                                        </select>

                                                                    </div>



                                                         



                                                                    <div class="comman_div div_flex col-lg-4 col-md-6">



                                                                        <label class="fsc-form-label ws-n" style="margin-right: 10px;">Period</label>



                                                                        <select class="form-control" name="vacation_type_2" id="vacation_type_2" style="padding:2px !important;">



                                                                            <option value="">Select Period

                                                                            </option>



                                                                            <option value="1" @if (isset($employee_benefits) && $employee_benefits->vacation_period == '1') selected @endif>

                                                                                Monthly</option>



                                                                            <option value="2" @if (isset($employee_benefits) && $employee_benefits->vacation_period == '2') selected @endif>

                                                                                Annual</option>



                                                                        </select>



                                                                    </div>



                                                                    <div class="comman_div col-lg-4 col-md-6 div_flex">



                                                                        <label class="fsc-form-label ws-n" style="margin-right: 10px;">Start Date:</label>



                                                                        <div><input value="@if (isset($employee_benefits)) {{ $employee_benefits->vacation_start_date }} @endif" style="" class="form-control datepicker" name="vacation_startdate" id="vacation_startdate"></div>



                                                                    </div>



                                                                </div>



                                                            </div>



                                                        </div>



                                                        </div>



                                            </div>



                                            <div class="form-group break-box" style="margin-top: 20px;">



                                                <label class="control-label col-md-2" style="padding-top:0px;"> How many Break Allow? : </label>



                                                <div class="col-md-10  checkboxbox">                                                  



                                                        <select class="form-control allowbreakcount" name="allowbreakcount" style="width: 16.66666667%;">



                                                            <option value="">Select</option>



                                                            <option value="1" @if (isset($employee_benefits) && $employee_benefits->allowbreakcount == '1') selected @endif>

                                                                1</option>



                                                            <option value="2" @if (isset($employee_benefits) && $employee_benefits->allowbreakcount == '2') selected @endif>

                                                                2</option>



                                                        </select>

                                              

                                                </div>

                                            </div>



                                            <div class="form-group break-box checkboxbox" id="break1_div" >

                                                <label class="control-label col-md-2" style="padding-top:0px;">Break :<span id="two_break_allow" @if (isset($employee_benefits) && $employee_benefits->allowbreakcount == '1') style="display: none;" @endif>1</span>Minutes: </label>

                                                <div class="col-md-10">

                                                    <select class="form-control " name="break1_minutes" id="break1_minutes" style="width: 16.66666667%;">



                                                        <option value="">Select</option>



                                                        <option value="5" @if (isset($employee_benefits) && $employee_benefits->break1_minutes == '5') selected @endif>

                                                            5</option>



                                                        <option value="10" @if (isset($employee_benefits) && $employee_benefits->break1_minutes == '10') selected @endif>

                                                            10</option>



                                                        <option value="15" @if (isset($employee_benefits) && $employee_benefits->break1_minutes == '15') selected @endif>

                                                            15</option>



                                                        <option value="20" @if (isset($employee_benefits) && $employee_benefits->break1_minutes == '20') selected @endif>

                                                            20</option>



                                                        <option value="25" @if (isset($employee_benefits) && $employee_benefits->break1_minutes == '25') selected @endif>

                                                            25</option>



                                                        <option value="30" @if (isset($employee_benefits) && $employee_benefits->break1_minutes == '30') selected @endif>

                                                            30</option>



                                                        <option value="35" @if (isset($employee_benefits) && $employee_benefits->break1_minutes == '35') selected @endif>

                                                            35</option>



                                                        <option value="40" @if (isset($employee_benefits) && $employee_benefits->break1_minutes == '40') selected @endif>

                                                            40</option>



                                                        <option value="45" @if (isset($employee_benefits) && $employee_benefits->break1_minutes == '45') selected @endif>

                                                            45</option>



                                                        <option value="50" @if (isset($employee_benefits) && $employee_benefits->break1_minutes == '50') selected @endif>

                                                            50</option>



                                                        <option value="55" @if (isset($employee_benefits) && $employee_benefits->break1_minutes == '55') selected @endif>

                                                            55</option>



                                                        <option value="60" @if (isset($employee_benefits) && $employee_benefits->break1_minutes == '60') selected @endif>

                                                            60</option>



                                                    </select>

                                                </div>

                                            </div>



                                            <div class="form-group break-box checkboxbox" id="break2_div" >



                                                <label class="control-label col-md-2" style="padding-top:0px;"> Break 2 Minutes : </label>

                                                <div class="col-md-10">

                                                    <select class="form-control " name="break2_minutes" id="break2_minutes" style="width: 16.66666667%;">



                                                        <option value="">Select</option>



                                                        <option value="5" @if (isset($employee_benefits) && $employee_benefits->break2_minutes == '5') selected @endif>

                                                            5</option>



                                                        <option value="10" @if (isset($employee_benefits) && $employee_benefits->break2_minutes == '10') selected @endif>

                                                            10</option>



                                                        <option value="15" @if (isset($employee_benefits) && $employee_benefits->break2_minutes == '15') selected @endif>

                                                            15</option>



                                                        <option value="20" @if (isset($employee_benefits) && $employee_benefits->break2_minutes == '20') selected @endif>

                                                            20</option>



                                                        <option value="25" @if (isset($employee_benefits) && $employee_benefits->break2_minutes == '25') selected @endif>

                                                            25</option>



                                                        <option value="30" @if (isset($employee_benefits) && $employee_benefits->break2_minutes == '30') selected @endif>

                                                            30</option>



                                                        <option value="35" @if (isset($employee_benefits) && $employee_benefits->break2_minutes == '35') selected @endif>

                                                            35</option>



                                                        <option value="40" @if (isset($employee_benefits) && $employee_benefits->break2_minutes == '40') selected @endif>

                                                            40</option>



                                                        <option value="45" @if (isset($employee_benefits) && $employee_benefits->break2_minutes == '45') selected @endif>

                                                            45</option>



                                                        <option value="50" @if (isset($employee_benefits) && $employee_benefits->break2_minutes == '50') selected @endif>

                                                            50</option>



                                                        <option value="55" @if (isset($employee_benefits) && $employee_benefits->break2_minutes == '55') selected @endif>

                                                            55</option>



                                                        <option value="60" @if (isset($employee_benefits) && $employee_benefits->break2_minutes == '60') selected @endif>

                                                            60</option>



                                                    </select>

                                                </div>



                                            </div>



                                            <div class="form-group break-box checkboxbox" >



                                                <label class="control-label col-md-2" style="padding-top:0px;white-space:nowrap;">Total Break Minutes : </label>

                                                <div class="col-md-10">

                                                    <input type="text" readonly class="form-control fsc-input" name="totlabreak_minutes" id="totlabreak_minutes" @if (isset($employee_benefits)) value="{{ $employee_benefits->break1_minutes }}" style="width: 16.66666667%;" @endif>

                                                </div>

                                            </div>



                                                



                                            



                                            <div class="form-group holiday-box">



                                                <label class="control-label col-lg-2" style="padding-top:0px;padding-left:20px;">Holiday :</label>



                                                <div class="col-lg-10">

                                                    <div class="row">



                                                        <div class="col-md-4">



                                                            <div class="box_area1">



                                                                <h3>World</h3>



                                                                <?php



                                                                if (isset($employee_benefits)) {



                                                                    $holidays_arr = explode(',', $employee_benefits->holiday);

                                                                } else {



                                                                    $holidays_arr = [];

                                                                }



                                                                foreach ($world_holidays as $lan1) {



                                                                ?>



                                                                    <div class="list_div1">



                                                                        <input id="holiday{{ $lan1->id }}" style="height:20px;width:20px;" class="checkBoxClass holiday_check" type="checkbox" name="holiday[]" multiple="" value="{{ $lan1->id }}" @if (in_array($lan1->id, $holidays_arr)) checked @endif>



                                                                        <label style="" for="holiday{{ $lan1->id }}" class="control-label">{{ $lan1->holiday_name }}



                                                                            <span>



                                                                                {{ date('m/d/Y',strtotime($lan1->holiday_date)) }} </span> </label>



                                                                    </div>



                                                                <?php



                                                                }



                                                                ?>



                                                            </div>



                                                        </div>



                                                        <div class="col-md-4">



                                                            <div class="box_area1">



                                                                <h3>USA</h3>



                                                                <?php



                                                                foreach ($usa_holidays as $lan1) {



                                                                ?>



                                                                    <div class="list_div1">



                                                                        <input id="holiday{{ $lan1->id }}" style="height:20px;width:20px;" class="checkBoxClass holiday_check" type="checkbox" name="holiday[]" multiple="" value="{{ $lan1->id }}" @if (in_array($lan1->id, $holidays_arr)) checked @endif>



                                                                        <label style="" for="holiday{{ $lan1->id }}" class="control-label">{{ $lan1->holiday_name }}



                                                                            <span>



                                                                                {{ date('m/d/Y',strtotime($lan1->holiday_date)) }} </span> </label>



                                                                    </div>



                                                                <?php



                                                                }



                                                                ?>



                                                            </div>



                                                        </div>



                                                        <div class="col-md-4">



                                                            <div class="box_area1">



                                                                <h3>India</h3>



                                                                <?php



                                                                foreach ($india_holidays as $lan1) {



                                                                ?>



                                                                    <div class="list_div1">



                                                                        <input id="holiday{{ $lan1->id }}" style="height:20px;width:20px;" class="checkBoxClass holiday_check" type="checkbox" name="holiday[]" multiple="" value="{{ $lan1->id }}" @if (in_array($lan1->id, $holidays_arr)) checked @endif>



                                                                        <label style="" for="holiday{{ $lan1->id }}" class="control-label">{{ $lan1->holiday_name }}



                                                                            <span>



                                                                                {{ date('m/d/Y',strtotime($lan1->holiday_date)) }} </span> </label>



                                                                    </div>



                                                                <?php



                                                                }



                                                                ?>



                                                            </div>



                                                        </div>

                                                    </div>



                                                </div>



                                            </div>



                                        <?php



                                        }



                                        ?>

                                        </div>

                                    </div>

                                 </div>



                                            <div class="form-tab">                                        

                                                <div class="col-xs-12">

                                                    <div class="btn-box">

                                                        <ul>

                                                            <li><button type="submit" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important">Save</button></li>

                                                            <li><a href="{{ url('/employee/employeedashboard') }}" class="btn_new_cancel" style="padding:0px !important; width: 78px !important; height:26px !important">Cancel</a></li>

                                                        </ul>                                               

                                                    </div>

                                                </div>

                                            </div>



                                        </form>



                                    </div>

                                    <div class="tab-pane  {{$active8}}" id="8">

                                    

                                        <form method="post" id="employeeprofile" action="{{ route('employeeprofile.update', Auth::user()->id) }}" enctype="multipart/form-data">

                                            {{ csrf_field() }} {{ method_field('PATCH') }}

                                            <input type="hidden" name="tabtoredirect" value="6">

                                            <div class="form-tab-title" style="margin-top: 0;">

                                                <h4>User Rights</h4>

                                            </div>

                                            <div class="usergihtsbox tabnew1">

                                                <ul>

                                                    <!--<li>

                                                            <input type="checkbox" id="sameasadminallrights"

                                                                name="sameasadminallrights"

                                                                value="1" @if($emp->sameasadminallrights == '1') checked @endif class="check">

                                                            <label for="sameasadminallrights"

                                                                class="chklabel">Same as admin all rights</label>

                                                        </li>-->

                                                   



                                                </ul>

                                                <div class="tabnew">

                                                    <ul class="nav nav-tabs tabnew sub-navbar" style=" @if($emp->sameasadminallrights == '1') display: none; @endif">

                                                        <li class="active"><a data-toggle="tab" href="#utab1" style="" aria-expanded="true">Insurance Company Mgmt</a></li>

                                                        <li class=""><a data-toggle="tab" href="#utab2" style="" aria-expanded="false">Agent / Broker

                                                                Mgmt</a></li>

                                                        <li class=""><a data-toggle="tab" href="#utab3" style="" aria-expanded="false">Member

                                                                Mgmt</a></li>

                                                        <li class=""><a data-toggle="tab" href="#utab4" style="" aria-expanded="false">Report</a></li>

                                                        <li class=""><a data-toggle="tab" href="#utab5" style="" aria-expanded="false">Tech Support</a></li>

                                                        <li class=""><a data-toggle="tab" href="#utab6" style="" aria-expanded="false">Email

                                                                Access</a></li>

                                                                <li class=""><a data-toggle="tab" href="#utab9" style="" aria-expanded="false">Accounting</a></li>

                                                        <li class=""><a data-toggle="tab" href="#utab8" style="" aria-expanded="false">SetUp</a></li>

                                                        <li class=""><a data-toggle="tab" href="#utab7" style="" aria-expanded="false">Other</a></li>

                                                        <li class=""><a data-toggle="tab" href="#utab10" style="" aria-expanded="false">Profile</a></li>

                                                    </ul>

                                                </div>

                                                <div class="tab-content displayallcheckbox" style="border-top:none !important; @if($emp->sameasadminallrights == '1') display: none; @endif">

                                                    <div id="utab1" class="tab-pane fade active in">

                                                        <div class="userpermissionbox">

                                                            <div class="row">

                                                                <div class="col-md-4"><label class="perttl pull-right left_991">Insurance Company</label></div>

                                                                <div class="col-md-7">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox"   id="insurance_cmp_all_access" name="insurance_cmp_all_access" value="1" @if($emp->insurance_cmp_all_access == '1') checked @endif  disabled class="check" >All

                                                                            



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox"  id="insurance_cmp_add_access" name="insurance_cmp_add_access" value="1" class="check" @if($emp->insurance_cmp_add_access == '1') checked @endif disabled  >Add



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox"    id="insurance_cmp_edit_access" name="insurance_cmp_edit_access" value="1" class="check" @if($emp->insurance_cmp_edit_access == '1') checked @endif disabled  > Edit



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox"    id="insurance_cmp_delete_access" name="insurance_cmp_delete_access" value="1" class="check" @if($emp->insurance_cmp_delete_access == '1') checked @endif disabled   >Delete



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox"   id="insurance_cmp_view_access" name="insurance_cmp_view_access" value="1" class="check" @if($emp->insurance_cmp_view_access == '1') checked @endif disabled  >View



                                                                        </li>

                                                                        

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                            <div class="row">

                                                                <div class="col-md-4"><label class="perttl pull-right left_991">Basic Info</label></div>

                                                                <div class="col-md-5">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" readonly id="insurance_basicinfo_all" name="insurance_basicinfo_all" value="1" @if($emp->insurance_basicinfo_all == '1') checked @endif  disabled class="check">All

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox"  readonly id="insurance_basicinfo_addtab" name="insurance_basicinfo_addtab" value="1" class="check" @if($emp->insurance_basicinfo_addtab == '1') checked @endif disabled>Add



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" readonly id="insurance_basicinfo_edittab" name="insurance_basicinfo_edittab" value="1" class="check" @if($emp->insurance_basicinfo_edittab == '1') checked @endif disabled>Edit



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" readonly id="insurance_basicinfo_tab" name="insurance_basicinfo_tab" value="1" class="check" @if($emp->insurance_basicinfo_tab == '1') checked @endif disabled>View



                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                            <div class="row">

                                                                <div class="col-md-4"><label class="perttl pull-right left_991">Contacts</label></div>

                                                                <div class="col-md-5">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_Contact_all" name="insurance_Contact_all" value="1" @if($emp->insurance_Contact_all == '1') checked @endif class="check" disabled >All

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_Contact_addtab" name="insurance_Contact_addtab" value="1" class="check" @if($emp->insurance_Contact_addtab == '1') checked @endif disabled>Add



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_Contact_edittab" name="insurance_Contact_edittab" value="1" class="check" @if($emp->insurance_Contact_edittab == '1') checked @endif disabled>Edit



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_Contact_tab" name="insurance_Contact_tab" value="1" class="check" @if($emp->insurance_Contact_tab == '1') checked @endif disabled>View



                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                            <div class="row">

                                                                <div class="col-md-4"><label class="perttl pull-right left_991">Application</label></div>

                                                                <div class="col-md-5">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_application_all" name="insurance_application_all" value="1" @if($emp->insurance_application_all == '1') checked @endif class="check" disabled>All

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_application_addtab" name="insurance_application_addtab" value="1" class="check" @if($emp->insurance_application_addtab == '1') checked @endif disabled>Add



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_application_edittab" name="insurance_application_edittab" value="1" class="check" @if($emp->insurance_application_edittab == '1') checked @endif disabled>Edit



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_application_tab" name="insurance_application_tab" value="1" class="check" @if($emp->insurance_application_tab == '1') checked @endif disabled>View



                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                            <div class="row">

                                                                <div class="col-md-4"><label class="perttl pull-right left_991">Agreement / License</label></div>

                                                                <div class="col-md-5">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_Agreement_all" name="insurance_Agreement_all" value="1" @if($emp->insurance_Agreement_all == '1') checked @endif class="check" disabled >All

                                                                        </li>

                                                                        

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_Agreement_addtab" name="insurance_Agreement_addtab" value="1" class="check" @if($emp->insurance_Agreement_addtab == '1') checked @endif disabled>Add



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_Agreement_edittab" name="insurance_Agreement_edittab" value="1" class="check" @if($emp->insurance_Agreement_edittab == '1') checked @endif disabled>Edit



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_Agreement_tab" name="insurance_Agreement_tab" value="1" class="check" @if($emp->insurance_Agreement_tab == '1') checked @endif disabled>View



                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                            <div class="row">

                                                                <div class="col-md-4"><label class="perttl pull-right left_991">Rating</label></div>

                                                                <div class="col-md-5">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_Rating_all" name="insurance_Rating_all" value="1" @if($emp->insurance_Rating_all == '1') checked @endif class="check" disabled >All

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_Rating_addtab" name="insurance_Rating_addtab" value="1" class="check" @if($emp->insurance_Rating_addtab == '1') checked @endif disabled>Add



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_Rating_edittab" name="insurance_Rating_edittab" value="1" class="check" @if($emp->insurance_Rating_edittab == '1') checked @endif disabled>Edit



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_Rating_tab" name="insurance_Rating_tab" value="1" class="check" @if($emp->insurance_Rating_tab == '1') checked @endif disabled>View



                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                            <div class="row">

                                                                <div class="col-md-4"><label class="perttl pull-right left_991">Product</label></div>

                                                                <div class="col-md-8">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_Product_all" name="insurance_Product_all" value="1" @if($emp->insurance_Product_all == '1') checked @endif class="check" disabled>All

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_Product_addtab" name="insurance_Product_addtab" value="1" class="check" @if($emp->insurance_Product_addtab == '1') checked @endif disabled>Add



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_Product_edittab" name="insurance_Product_edittab" value="1" class="check" @if($emp->insurance_Product_edittab == '1') checked @endif disabled>Edit



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_Product_deletetab" name="insurance_Product_deletetab" value="1" class="check" @if($emp->insurance_Product_deletetab == '1') checked @endif disabled>Delete



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_Product_viewtab" name="insurance_Product_viewtab" value="1" class="check" @if($emp->insurance_Product_viewtab == '1') checked @endif disabled>Display Commission Red



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_Product_tab" name="insurance_Product_tab" value="1" class="check" @if($emp->insurance_Product_tab == '1') checked @endif disabled>View



                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                            <div class="row">

                                                                <div class="col-md-4"><label class="perttl pull-right left_991">Commission</label></div>

                                                                <div class="col-md-5">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_Commission_all" name="insurance_Commission_all" value="1" @if($emp->insurance_Commission_all == '1') checked @endif class="check" disabled >All

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_Commission_addtab" name="insurance_Commission_addtab" value="1" class="check" @if($emp->insurance_Commission_addtab == '1') checked @endif disabled>Add



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_Commission_edittab" name="insurance_Commission_edittab" value="1" class="check" @if($emp->insurance_Commission_edittab == '1') checked @endif disabled>Edit



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_Commission_tab" name="insurance_Commission_tab" value="1" class="check" @if($emp->insurance_Commission_tab == '1') checked @endif disabled>View



                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>



                                                            <div class="row">

                                                                <div class="col-md-4"><label class="perttl pull-right left_991">Commission Rate</label></div>

                                                                <div class="col-md-5">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_Commissionrate_all" name="insurance_Commissionrate_all" value="1" @if($emp->insurance_Commissionrate_all == '1') checked @endif class="check" disabled>All

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_Commissionrate_addtab" name="insurance_Commissionrate_addtab" value="1" class="check" @if($emp->insurance_Commissionrate_addtab == '1') checked @endif disabled>Add



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_Commissionrate_edittab" name="insurance_Commissionrate_edittab" value="1" class="check" @if($emp->insurance_Commissionrate_edittab == '1') checked @endif disabled>Edit



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_Commissionrate_tab" name="insurance_Commissionrate_tab" value="1" class="check" @if($emp->insurance_Commissionrate_tab == '1') checked @endif disabled>View



                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>



                                                            <div class="row">

                                                                <div class="col-md-4"><label class="perttl pull-right left_991">Other Info</label></div>

                                                                <div class="col-md-5">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_OtherInfo_all" name="insurance_OtherInfo_all" value="1" @if($emp->insurance_OtherInfo_all == '1') checked @endif class="check" disabled>All

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_OtherInfo_addtab" name="insurance_OtherInfo_addtab" value="1" class="check" @if($emp->insurance_OtherInfo_addtab == '1') checked @endif disabled>Add



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_OtherInfo_edittab" name="insurance_OtherInfo_edittab" value="1" class="check" @if($emp->insurance_OtherInfo_edittab == '1') checked @endif disabled>Edit



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_OtherInfo_tab" name="insurance_OtherInfo_tab" value="1" class="check" @if($emp->insurance_OtherInfo_tab == '1') checked @endif disabled>View



                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                            <div class="row" style="display:none;">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991">Client Edit /

                                                                        View</label></div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="editaccess" name="client_mgmt_edit_access" value="client_mgmt_edit_access" class="check" checked="">Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="updateaccess" name="client_mgmt_view_access" value="client_mgmt_view_access" class="check" checked="">View

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                        </div>

                                                        <div class="clear"></div>

                                                    </div>

                                                    <div id="utab2" class="tab-pane fade">

                                                        <div class="userpermissionbox">

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991">Work New</label></div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_Agentwork_all_access" name="insurance_Agentwork_all_access" value="1" class="check" @if($emp->insurance_Agentwork_all_access == '1') checked @endif class="check" disabled >All



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="addaccess1" name="editaccess" value="Edit" class="check" disabled>Add

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="editaccess1" name="editaccess" value="Edit" class="check" disabled>Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="updateaccess1" name="updateaccess" value="Edit" class="check" disabled>View

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="deleteaccess1" name="deleteaccess" value="Edit" class="check" onclick="return false" disabled>Delete

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991">Work To Do</label>

                                                                </div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_Agentwork_all_access1" name="insurance_Agentwork_all_access1" value="1" class="check" @if($emp->insurance_Agentwork_all_access1 == '1') checked @endif class="check" disabled >All



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="addaccess2" name="editaccess" value="Edit" class="check" disabled>Add

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="editaccess2" name="editaccess" value="Edit" class="check" disabled>Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="updateaccess2" name="updateaccess" value="Edit" class="check" disabled >View

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="deleteaccess2" name="deleteaccess" value="Edit" class="check" onclick="return false" disabled>Delete

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991">Work Record</label>

                                                                </div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_Agentwork_all_access2" name="insurance_Agentwork_all_access2" value="1" class="check" @if($emp->insurance_Agentwork_all_access2 == '1') checked @endif class="check" disabled >All



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="addaccess3" name="editaccess" value="Edit" class="check" disabled>Add

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="editaccess3" name="editaccess" value="Edit" class="check" disabled >Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="updateaccess3" name="updateaccess" value="Edit" class="check" disabled>View

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="deleteaccess3" name="deleteaccess" value="Edit" class="check" onclick="return false" disabled>Delete

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991">Work Status</label>

                                                                </div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_Agentwork_all_access3" name="insurance_Agentwork_all_access3" value="1" class="check" @if($emp->insurance_Agentwork_all_access3 == '1') checked @endif class="check" disabled >All



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="addaccess4" name="editaccess" value="Edit" class="check" disabled>Add

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="editaccess4" name="editaccess" value="Edit" class="check" disabled >Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="updateaccess4" name="updateaccess" value="Edit" class="check" disabled>View

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="deleteaccess4" name="deleteaccess" value="Edit" class="check" onclick="return false" disabled>Delete

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991">Work Submission</label>

                                                                </div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_Agentwork_all_access4" name="insurance_Agentwork_all_access4" value="1" class="check" @if($emp->insurance_Agentwork_all_access4 == '1') checked @endif class="check" disabled >All



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="addaccess5" name="editaccess" value="Edit" class="check" disabled>Add

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="editaccess5" name="editaccess" value="Edit" class="check" disabled>Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="updateaccess5" name="updateaccess" value="Edit" class="check" disabled>View

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="deleteaccess5" name="deleteaccess" value="Edit" class="check" onclick="return false" disabled>Delete

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991">Upload</label></div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_Agentwork_all_access5" name="insurance_Agentwork_all_access5" value="1" class="check" @if($emp->insurance_Agentwork_all_access5 == '1') checked @endif class="check" disabled >All



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="addaccess6" name="editaccess" value="Edit" class="check" disabled>Add

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="editaccess6" name="editaccess" value="Edit" class="check" disabled >Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="updateaccess6" name="updateaccess" value="Edit" class="check" disabled>View

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="deleteaccess6" name="deleteaccess" value="Edit" class="check" onclick="return false" disabled>Delete

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991">Agent Lead Prospect</label></div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_Agentwork_all_access6" name="insurance_Agentwork_all_access6" value="1" class="check" @if($emp->insurance_Agentwork_all_access6 == '1') checked @endif class="check" disabled >All



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="addaccess7" name="taskadd" value="1" class="check" @if($emp->taskadd == '1') checked @endif disabled>Add

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="editaccess7" name="taskedit" value="1" class="check" @if($emp->taskedit == '1') checked @endif disabled>Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="updateaccess7" name="taskviews" value="1" class="check" @if($emp->taskviews == '1') checked @endif disabled>View

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="deleteaccess7" name="taksdelete" value="1" class="check" @if($emp->taksdelete == '1') checked @endif disabled>Delete

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991">Agent Agency</label></div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_Agentwork_all_access7" name="insurance_Agentwork_all_access7" value="1" class="check" @if($emp->insurance_Agentwork_all_access7 == '1') checked @endif class="check" disabled  >All



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="addaccess8" name="messageadd" value="1" class="check" @if($emp->messageadd == '1') checked @endif disabled>Add

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="editaccess8" name="messageedit" value="1" class="check" @if($emp->messageedit == '1') checked @endif disabled>Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="updateaccess8" name="messageviews" value="1" class="check" @if($emp->messageviews == '1') checked @endif disabled>View

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="deleteaccess8" name="messagedelete" value="1" class="check" @if($emp->messagedelete == '1') checked @endif disabled>Delete

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991">Agent / Agency -- Inquiry</label></div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_all_accessInquiry" name="insurance_all_accessInquiry" value="1" class="check" @if($emp->insurance_all_accessInquiry == '1') checked @endif class="check" disabled >All



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="addaccess8Inquiry" name="addInquiry" value="1" class="check" @if($emp->addInquiry == '1') checked @endif disabled>Add

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="editInquiry" name="editInquiry" value="1" class="check" @if($emp->editInquiry == '1') checked @endif disabled>Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="Inquiryviews" name="Inquiryviews" value="1" class="check" @if($emp->Inquiryviews == '1') checked @endif disabled>View

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="Inquirydelete" name="Inquirydelete" value="1" class="check" @if($emp->Inquirydelete == '1') checked @endif disabled>Delete

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991">Agent / Agency Registration</label></div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_all_accessRegistration" name="insurance_all_accessRegistration" value="1" class="check" @if($emp->insurance_all_accessRegistration == '1') checked @endif class="check" disabled>All



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="addaccess8Registration" name="addRegistration" value="1" class="check" @if($emp->addRegistration == '1') checked @endif disabled>Add

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="editRegistration" name="editRegistration" value="1" class="check" @if($emp->editRegistration == '1') checked @endif disabled>Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="Registrationviews" name="Registrationviews" value="1" class="check" @if($emp->Registrationviews == '1') checked @endif disabled>View

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="Registrationdelete" name="Registrationdelete" value="1" class="check" @if($emp->Registrationdelete == '1') checked @endif disabled>Delete

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991">Appointment</label></div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_Agentwork_all_access8" name="insurance_Agentwork_all_access8" value="1" class="check" @if($emp->insurance_Agentwork_all_access8 == '1') checked @endif class="check" disabled>All

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="appointmentadd" name="appointmentadd" value="1" class="check" @if($emp->appointmentadd == '1') checked @endif disabled>Add

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="addaccess9" name="appointmentviews" value="1" class="check" @if($emp->appointmentviews == '1') checked @endif disabled>Views

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="appointmentedit" name="appointmentedit" value="1" class="check" @if($emp->appointmentedit == '1') checked @endif disabled>Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="appointmentdelete" name="appointmentdelete" value="1" class="check" @if($emp->appointmentdelete == '1') checked @endif disabled>Delete

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991">Leave Application</label></div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_Agentwork_all_access9" name="insurance_Agentwork_all_access9" value="1" class="check" @if($emp->insurance_Agentwork_all_access9 == '1') checked @endif class="check" disabled>All



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="addaccess10" name="leaveadd" value="1" class="check" @if($emp->leaveadd == '1') checked @endif disabled>Add

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="editaccess10" name="leaveedit" value="1" class="check" @if($emp->leaveedit == '1') checked @endif disabled >Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="updateaccess10" name="leaveviews" value="1" class="check" @if($emp->leaveviews == '1') checked @endif disabled>Views

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="deleteaccess10" name="leavedelete" value="1" class="check" @if($emp->leavedelete == '1') checked @endif disabled>Delete

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991">Calendar</label></div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_Agentwork_all_access10" name="insurance_Agentwork_all_access10" value="1" class="check" @if($emp->insurance_Agentwork_all_access10 == '1') checked @endif class="check" disabled>All



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="addaccess11" name="editaccess" value="Edit" class="check" disabled>Add

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="editaccess11" name="editaccess" value="Edit" class="check" disabled>Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="updateaccess11" name="updateaccess" value="Edit" class="check" disabled>View

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="deleteaccess11" name="deleteaccess" value="Edit" class="check" disabled >Delete

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                        </div>

                                                        <div class="clear"></div>

                                                    </div>

                                                    <div id="utab3" class="tab-pane fade">

                                                        <div class="userpermissionbox">

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991">Lead / Prospect

                                                                    </label></div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_Member_all_access" name="insurance_Member_all_access" value="1" class="check" @if($emp->insurance_Member_all_access == '1') checked @endif class="check" disabled >All



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="addaccess010" name="lead_add" value="1" class="check" @if($emp->lead_add == '1') checked @endif disabled>Add

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="editaccess020" name="lead_edit" value="1" class="check" @if($emp->lead_edit == '1') checked @endif disabled>Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="updateaccess030" name="lead_views" value="1" class="check" @if($emp->lead_views == '1') checked @endif disabled>View

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="deleteaccess040" name="lead_delete" value="1" class="check" @if($emp->lead_delete == '1') checked @endif disabled>Delete

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                           

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991">Member</label>

                                                                </div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_Member_all_access3" name="insurance_Member_all_access3" value="1" class="check" @if($emp->insurance_Member_all_access3 == '1') checked @endif class="check" disabled >All



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="addaccess0123" name="client_emp_rights_add" value="1" class="check" @if($emp->client_emp_rights_add == '1') checked @endif disabled>Add



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="editaccess023" name="client_emp_rights_edit" value="1" class="check" @if($emp->client_emp_rights_edit == '1') checked @endif disabled>Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="updateaccess033" name="client_emp_rights_view" value="1" class="check" @if($emp->client_emp_rights_view == '1') checked @endif disabled>View

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="deleteaccess04412" name="client_emp_rights_delete" value="1" class="check" @if($emp->client_emp_rights_delete == '1') checked @endif disabled >Delete

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991">Mem -- Inquiry</label>

                                                                </div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_Memberaccessmeminquiry" name="insurance_Memberaccessmeminquiry" value="1" class="check" @if($emp->insurance_Memberaccessmeminquiry == '1') checked @endif class="check" disabled>All



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="meminquiry_emp_rights_add" name="meminquiry_emp_rights_add" value="1" class="check" @if($emp->meminquiry_emp_rights_add == '1') checked @endif disabled>Add



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="meminquiry_emp_rights_edit" name="meminquiry_emp_rights_edit" value="1" class="check" @if($emp->meminquiry_emp_rights_edit == '1') checked @endif disabled>Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="meminquiry_emp_rights_view" name="meminquiry_emp_rights_view" value="1" class="check" @if($emp->meminquiry_emp_rights_view == '1') checked @endif disabled>View

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="meminquiry_emp_rights_delete" name="meminquiry_emp_rights_delete" value="1" class="check" @if($emp->meminquiry_emp_rights_delete == '1') checked @endif disabled >Delete

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991">Mem -- Registration</label>

                                                                </div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_MemberaccessmemRegistration" name="insurance_MemberaccessmemRegistration" value="1" class="check" @if($emp->insurance_MemberaccessmemRegistration == '1') checked @endif class="check" disabled >All



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="memRegistration_emp_rights_add" name="memRegistration_emp_rights_add" value="1" class="check" @if($emp->memRegistration_emp_rights_add == '1') checked @endif disabled>Add



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="memRegistration_emp_rights_edit" name="memRegistration_emp_rights_edit" value="1" class="check" @if($emp->memRegistration_emp_rights_edit == '1') checked @endif disabled>Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="memRegistration_emp_rights_view" name="memRegistration_emp_rights_view" value="1" class="check" @if($emp->memRegistration_emp_rights_view == '1') checked @endif disabled > View

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="memRegistration_emp_rights_delete" name="memRegistration_emp_rights_delete" value="1" class="check" @if($emp->memRegistration_emp_rights_delete == '1') checked @endif disabled>Delete

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                            

                                                        </div>

                                                        <div class="clear"></div>

                                                    </div>

                                                    <div id="utab8" class="tab-pane fade">

                                                        <div class="userpermissionbox">

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991">EE Bank</label>

                                                                </div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_setup_all_access1" name="insurance_setup_all_access1" value="1" class="check" @if($emp->insurance_setup_all_access1 == '1') checked @endif class="check" disabled >All



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="addaccess_bank" name="emp_add_bank_rights" value="1" class="check" @if($emp->emp_add_bank_rights == '1') checked @endif class="check" disabled>Add

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="editaccess_bank" name="emp_edit_bank_rights" value="1" class="check" @if($emp->emp_edit_bank_rights == '1') checked @endif class="check" disabled>Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="updateaccess_bank" name="emp_view_bank_rights" value="1" class="check" @if($emp->emp_view_bank_rights == '1') checked @endif class="check" disabled >View

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="deleteaccess_bank" name="emp_delete_bank_rights" value="1" class="check" @if($emp->emp_delete_bank_rights == '1') checked @endif class="check" disabled>Delete

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991">EE Vendor</label>

                                                                </div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_setup_all_access2" name="insurance_setup_all_access2" value="1" class="check" @if($emp->insurance_setup_all_access2 == '1') checked @endif class="check" disabled >All



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="client_addaccess_bank" name="emp_add_vendor_rights" value="1" class="check" @if($emp->emp_add_vendor_rights == '1') checked @endif class="check" disabled >Add

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="emp_edit_vendor_rights" name="emp_edit_vendor_rights" value="1" class="check" @if($emp->emp_edit_vendor_rights == '1') checked @endif class="check" disabled>Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="emp_view_vendor_rights" name="emp_view_vendor_rights" value="1" class="check" @if($emp->emp_view_vendor_rights == '1') checked @endif class="check" disabled>View

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="emp_delete_vendor_rights" name="emp_delete_vendor_rights" value="1" class="check" @if($emp->emp_delete_vendor_rights == '1') checked @endif class="check" disabled>Delete

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991">How To Do</label>

                                                                </div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_setup_all_access3" name="insurance_setup_all_access3" value="1" class="check" @if($emp->insurance_setup_all_access3 == '1') checked @endif class="check" disabled >All



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="emp_add_access_howtodo" name="emp_add_access_howtodo" value="1" class="check" @if($emp->emp_add_access_howtodo == '1') checked @endif disabled>Add

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="emp_edit_access_howtodo" name="emp_edit_access_howtodo" value="1" class="check" @if($emp->emp_edit_access_howtodo == '1') checked @endif disabled>Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="emp_view_access_howtodo" name="emp_view_access_howtodo" value="1" class="check" @if($emp->emp_view_access_howtodo == '1') checked @endif disabled>View

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="emp_delete_access_howtodo" name="emp_delete_access_howtodo" value="1" class="check" @if($emp->emp_delete_access_howtodo == '1') checked @endif disabled>Delete

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991">Email Access</label>

                                                                </div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="email_access" name="email_access" value="1" class="check" @if($emp->email_access == '1') checked @endif disabled>Views

                                                                        </li>



                                                                    </ul>

                                                                </div>

                                                            </div>

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991">Form</label>

                                                                </div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="form_setup_all_access1" name="form_setup_all_access1" value="1" class="check" @if($emp->form_setup_all_access1 == '1') checked @endif class="check" disabled >All



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="addaccess_form" name="emp_add_form_rights" value="1" class="check" @if($emp->emp_add_form_rights == '1') checked @endif class="check" disabled >Add

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="editaccess_form" name="emp_edit_form_rights" value="1" class="check" @if($emp->emp_edit_form_rights == '1') checked @endif class="check" disabled >Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="updateaccess_form" name="emp_view_form_rights" value="1" class="check" @if($emp->emp_view_form_rights == '1') checked @endif class="check" disabled>View

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="deleteaccess_form" name="emp_delete_form_rights" value="1" class="check" @if($emp->emp_delete_form_rights == '1') checked @endif class="check" disabled >Delete

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                            <div class="row">

                                                            <div class="col-md-3"><label class="perttl pull-right left_991">Task</label>

                                                                </div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="taskall_access1" name="taskall_access1" value="1" class="check" @if($emp->taskall_access1 == '1') checked @endif class="check" disabled>All



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="emp_add_task_rights" name="emp_add_task_rights" value="1" class="check" @if($emp->emp_add_task_rights == '1') checked @endif class="check" disabled>Add

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="emp_edit_task_rights" name="emp_edit_task_rights" value="1" class="check" @if($emp->emp_edit_task_rights == '1') checked @endif class="check" disabled>Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="emp_view_task_rights" name="emp_view_task_rights" value="1" class="check" @if($emp->emp_view_task_rights == '1') checked @endif class="check" disabled>View

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="emp_delete_task_rights" name="emp_delete_task_rights" value="1" class="check" @if($emp->emp_delete_task_rights == '1') checked @endif class="check" disabled >Delete

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>



                                                            <div class="row">

                                                            <div class="col-md-3"><label class="perttl pull-right left_991">Schedule</label>

                                                                </div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="scheduleall_access1" name="scheduleall_access1" value="1" class="check" @if($emp->scheduleall_access1 == '1') checked @endif class="check" disabled>All



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="emp_add_schedule_rights" name="emp_add_schedule_rights" value="1" class="check" @if($emp->emp_add_schedule_rights == '1') checked @endif class="check" disabled >Add

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="emp_edit_schedule_rights" name="emp_edit_schedule_rights" value="1" class="check" @if($emp->emp_edit_schedule_rights == '1') checked @endif class="check" disabled >Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="emp_view_schedule_rights" name="emp_view_schedule_rights" value="1" class="check" @if($emp->emp_view_schedule_rights == '1') checked @endif class="check" disabled>View

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="emp_delete_schedule_rights" name="emp_delete_schedule_rights" value="1" class="check" @if($emp->emp_delete_schedule_rights == '1') checked @endif class="check" disabled>Delete

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>



                                                            <div class="row">

                                                            <div class="col-md-3"><label class="perttl pull-right left_991">Product</label>

                                                                </div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="product_access1" name="product_access1" value="1" class="check" @if($emp->product_access1 == '1') checked @endif class="check" disabled>All



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="emp_add_product_rights" name="emp_add_product_rights" value="1" class="check" @if($emp->emp_add_product_rights == '1') checked @endif class="check" disabled >Add

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="emp_edit_product_rights" name="emp_edit_product_rights" value="1" class="check" @if($emp->emp_edit_product_rights == '1') checked @endif class="check" disabled>Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="emp_view_product_rights" name="emp_view_product_rights" value="1" class="check" @if($emp->emp_view_product_rights == '1') checked @endif class="check" disabled >View

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>



                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991">Message</label>

                                                                </div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="messageall_access1" name="messageall_access1" value="1" class="check" @if($emp->messageall_access1 == '1') checked @endif class="check" disabled >All



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="emp_add_message_rights" name="emp_add_message_rights" value="1" class="check" @if($emp->emp_add_message_rights == '1') checked @endif class="check" disabled >Add

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="emp_edit_message_rights" name="emp_edit_message_rights" value="1" class="check" @if($emp->emp_edit_message_rights == '1') checked @endif class="check" disabled >Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="emp_view_message_rights" name="emp_view_message_rights" value="1" class="check" @if($emp->emp_view_message_rights == '1') checked @endif class="check" disabled>View

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="emp_delete_message_rights" name="emp_delete_message_rights" value="1" class="check" @if($emp->emp_delete_message_rights == '1') checked @endif class="check" disabled >Delete

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991"> Rules / Responsibility </label>

                                                                </div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="rules_all_access1" name="rules_all_access1" value="1" class="check" @if($emp->rules_all_access1 == '1') checked @endif class="check" disabled>All



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="emp_add_rules_rights" name="emp_add_rules_rights" value="1" class="check" @if($emp->emp_add_rules_rights == '1') checked @endif class="check" disabled>Add

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="emp_edit_rules_rights" name="emp_edit_rules_rights" value="1" class="check" @if($emp->emp_edit_rules_rights == '1') checked @endif class="check" disabled >Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="emp_view_rules_rights" name="emp_view_rules_rights" value="1" class="check" @if($emp->emp_view_rules_rights == '1') checked @endif class="check" disabled >View

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="emp_delete_rules_rights" name="emp_delete_rules_rights" value="1" class="check" @if($emp->emp_delete_rules_rights == '1') checked @endif class="check" disabled >Delete

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>



                                                            <div id="flip" class="flip-box row"style="border: none;">

                                                                <a href="#">

                                                                    <h4>Type Of Authority</h4>

                                                                    <span class="pull-right-container">

                                                                        <!-- <i class="fa fa-angle-left pull-right"></i> -->

                                                                        <i class="fa fa-plus "></i>

                                                                        <i class="fa fa-minus d-none" ></i>

                                                                    </span>

                                                                </a>

                                                                <div id="panel" style="display:none;">                                                                    

                                                                <div class="row">

                                                                    <div class="col-md-3"><label class="perttl pull-right left_991">Federal

                                                                            </label></div>

                                                                    <div class="col-md-9">

                                                                        <ul class="chkboxtab">

                                                                            <li>

                                                                                <input type="checkbox" id="federal_setup_all_access" name="federal_setup_all_access" value="1" class="check" @if($emp->federal_setup_all_access == '1') checked @endif class="check" >All



                                                                            </li>

                                                                            <li>

                                                                                <input type="checkbox" id="emp_add_federal_rights" name="emp_add_federal_rights" value="1" class="check" @if($emp->emp_add_federal_rights == '1') checked @endif class="check" >Add

                                                                            </li>

                                                                            <li>

                                                                                <input type="checkbox" id="emp_edit_federal_rights" name="emp_edit_federal_rights" value="1" class="check" @if($emp->emp_edit_federal_rights == '1') checked @endif class="check" >Edit

                                                                            </li>

                                                                            <li>

                                                                                <input type="checkbox" id="emp_view_federal_rights" name="emp_view_federal_rights" value="1" class="check" @if($emp->emp_view_federal_rights == '1') checked @endif class="check" >View

                                                                            </li>

                                                                            <li>

                                                                                <input type="checkbox" id="emp_delete_federal_rights" name="emp_delete_federal_rights" value="1" class="check" @if($emp->emp_delete_federal_rights == '1') checked @endif class="check">Delete

                                                                            </li>

                                                                        </ul>

                                                                    </div>

                                                                </div>

                                                                <div class="row">

                                                                    <div class="col-md-3"><label class="perttl pull-right left_991">State

                                                                            </label></div>

                                                                    <div class="col-md-9">

                                                                        <ul class="chkboxtab">

                                                                            <li>

                                                                                <input type="checkbox" id="state_setup_all_access" name="state_setup_all_access" value="1" class="check" @if($emp->state_setup_all_access == '1') checked @endif class="check" >All



                                                                            </li>

                                                                            <li>

                                                                                <input type="checkbox" id="emp_add_state_rights" name="emp_add_state_rights" value="1" class="check" @if($emp->emp_add_state_rights == '1') checked @endif class="check" >Add

                                                                            </li>

                                                                            <li>

                                                                                <input type="checkbox" id="emp_edit_state_rights" name="emp_edit_state_rights" value="1" class="check" @if($emp->emp_edit_state_rights == '1') checked @endif class="check" >Edit

                                                                            </li>

                                                                            <li>

                                                                                <input type="checkbox" id="emp_view_state_rights" name="emp_view_state_rights" value="1" class="check" @if($emp->emp_view_state_rights == '1') checked @endif class="check" >View

                                                                            </li>

                                                                            <li>

                                                                                <input type="checkbox" id="emp_delete_state_rights" name="emp_delete_state_rights" value="1" class="check" @if($emp->emp_delete_state_rights == '1') checked @endif class="check">Delete

                                                                            </li>

                                                                        </ul>

                                                                    </div>

                                                                </div>                                                                   

                                                                

                                                                <div class="row">

                                                                    <div class="col-md-3"><label class="perttl pull-right left_991"> EE County

                                                                            Access</label></div>

                                                                    <div class="col-md-9">

                                                                        <ul class="chkboxtab">

                                                                            <li>

                                                                                <input type="checkbox" id="insurance_setup_all_access" name="insurance_setup_all_access" value="1" class="check" @if($emp->insurance_setup_all_access == '1') checked @endif class="check" >All



                                                                            </li>

                                                                            <li>

                                                                                <input type="checkbox" id="addaccess03" name="emp_add_county_rights" value="1" class="check" @if($emp->emp_add_county_rights == '1') checked @endif class="check" >Add

                                                                            </li>

                                                                            <li>

                                                                                <input type="checkbox" id="editaccess03" name="emp_edit_county_rights" value="1" class="check" @if($emp->emp_edit_county_rights == '1') checked @endif class="check" >Edit

                                                                            </li>

                                                                            <li>

                                                                                <input type="checkbox" id="updateaccess03" name="emp_view_county_rights" value="1" class="check" @if($emp->emp_view_county_rights == '1') checked @endif class="check" >View

                                                                            </li>

                                                                            <li>

                                                                                <input type="checkbox" id="deleteaccess03" name="emp_delete_county_rights" value="1" class="check" @if($emp->emp_delete_county_rights == '1') checked @endif class="check">Delete

                                                                            </li>

                                                                        </ul>

                                                                    </div>

                                                                </div>                                                                  

                                                                </div>

                                                            </div>

                                                        </div>



                                                     



                                                        <div class="clear"></div>

                                                    </div>

                                                    <div id="utab4" class="tab-pane fade">

                                                        <div class="userpermissionbox">

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991">Client Report </label>

                                                                </div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="client_report_view_rights" name="client_report_view_rights" @if($emp->client_report_view_rights == '1') checked @endif value="1"

                                                                            class="check" disabled> View

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991">Work Report</label>

                                                                </div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="work_report_view_rights" name="work_report_view_rights" @if($emp->work_report_view_rights == '1') checked @endif value="1"

                                                                            class="check" disabled>View

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991">Employee Report</label>

                                                                </div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="employee_report_view_rights" name="employee_report_view_rights" @if($emp->employee_report_view_rights == '1') checked @endif

                                                                            value="1" class="check" disabled>View

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                        </div>

                                                        <div class="clear"></div>

                                                    </div>

                                                    <div id="utab5" class="tab-pane fade">

                                                        <div class="userpermissionbox">

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991">Client Support </label>

                                                                </div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_tech_all_access" name="insurance_tech_all_access" value="1" class="check" @if($emp->insurance_tech_all_access == '1') checked @endif class="check" disabled>All



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="addaccess001" name="editaccess" value="Edit" class="check" disabled>Add

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="editaccess002" name="editaccess" value="Edit" class="check" disabled>Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="updateaccess003" name="updateaccess" value="Edit" class="check" disabled>View

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="deleteaccess004" name="deleteaccess" value="Edit" class="check" onclick="return false" disabled>Delete

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991">Employee

                                                                        Support</label></div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_tech_all_access1" name="insurance_tech_all_access1" value="1" class="check" @if($emp->insurance_tech_all_access1 == '1') checked @endif class="check" disabled>All



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="addaccess0001" name="editaccess" value="Edit" class="check" disabled>Add

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="editaccess0002" name="editaccess" value="Edit" class="check" disabled >Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="updateaccess0003" name="updateaccess" value="Edit" class="check" disabled>View

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="deleteaccess0004" name="deleteaccess" value="Edit" class="check" onclick="return false" disabled>Delete

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991">Other Support</label>

                                                                </div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_tech_all_access2" name="insurance_tech_all_access2" value="1" class="check" @if($emp->insurance_tech_all_access2 == '1') checked @endif class="check" disabled>All



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="addaccess00001" name="editaccess" value="Edit" class="check" disabled>Add

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="editaccess00002" name="editaccess" value="Edit" class="check" disabled>Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="updateaccess00003" name="updateaccess" value="Edit" class="check" disabled>View

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="deleteaccess00004" name="deleteaccess" value="Edit" class="check" onclick="return false" disabled>Delete

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991">Technical

                                                                        Support</label></div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_tech_all_access3" name="insurance_tech_all_access3" value="1" class="check" @if($emp->insurance_tech_all_access3 == '1') checked @endif class="check" disabled>All



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="addtech00001" name="editaccess" value="Edit" class="check" disabled>Add

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="edittech00002" name="editaccess" value="Edit" class="check" disabled>Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="updatetech00003" name="updateaccess" value="Edit" class="check" disabled>View

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="deletetech00004" name="deleteaccess" value="Edit" class="check" onclick="return false" disabled>Delete

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991">Timing Support</label>

                                                                </div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_tech_all_access5" name="insurance_tech_all_access5" value="1" class="check" @if($emp->insurance_tech_all_access5 == '1') checked @endif class="check" disabled >All



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="addtiming00001" name="editaccess" value="Edit" class="check" disabled>Add

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="edittiming00002" name="editaccess" value="Edit" class="check" disabled>Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="updatetiming00003" name="updateaccess" value="Edit" class="check" disabled >View

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="deletetiming00004" name="deleteaccess" value="Edit" class="check" onclick="return false" disabled>Delete

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991">System Support</label>

                                                                </div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_tech_all_access6" name="insurance_tech_all_access6" value="1" class="check" @if($emp->insurance_tech_all_access6 == '1') checked @endif class="check" disabled >All



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="addsystem00001" name="editaccess" value="Edit" class="check" disabled>Add

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="editsystem00002" name="editaccess" value="Edit" class="check" disabled>Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="updatesystem00003" name="updateaccess" value="Edit" class="check" disabled>View

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="deletesystem00004" name="deleteaccess" value="Edit" class="check" onclick="return false" disabled>Delete

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991">Time Sheet</label>

                                                                </div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_tech_all_access7" name="insurance_tech_all_access7" value="1" class="check" @if($emp->insurance_tech_all_access7 == '1') checked @endif class="check" disabled >All



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="addsheet00001" name="editaccess" value="Edit" class="check" disabled>Add

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="editsheet00002" name="editaccess" value="Edit" class="check" disabled> Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="updatesheet00003" name="updateaccess" value="Edit" class="check" disabled>View

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="deletesheet00004" name="deleteaccess" value="Edit" class="check" onclick="return false" disabled>Delete

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                        </div>

                                                        <div class="clear"></div>

                                                    </div>

                                                    <div id="utab6" class="tab-pane fade">

                                                        <div class="userpermissionbox">

                                                            <div class="row">

                                                                <div class="table-responsive">

                                                                    <table class="table table-bordered">

                                                                        <thead>

                                                                            <tr>

                                                                                <th>Email</th>

                                                                                <th>Access</th>

                                                                                <th width="10%" class="noExport">Action</th>

                                                                            </tr>

                                                                        </thead>

                                                                        <tbody id="add_access">

                                                                            <tr>

                                                                                <td style="vertical-align: middle;">

                                                                                    <input type="text" class="form-control" value="team@financialservicecenter.net" readonly="">

                                                                                </td>

                                                                                <td class="text-center" style="vertical-align: middle;">

                                                                                    <input type="checkbox" id="email_access" name="access" value="1">

                                                                                    <label class="fsc-form-label" for="email_access" style="float:initial;vertical-align: middle;">

                                                                                    </label>

                                                                                    <input type="hidden" id="email_access_id" name="emailaccess_id" value="69">

                                                                                </td>

                                                                                <td class="text-center" style="vertical-align: middle;"><a class="btn btn-primary" id="mail_access" style="margin:auto;"><i class="fa fa-plus"></i></a></td>

                                                                            </tr>

                                                                        </tbody>

                                                                    </table>

                                                                </div>

                                                            </div>

                                                        </div>

                                                        <div class="clear"></div>

                                                    </div>

                                                    <div id="utab7" class="tab-pane fade">

                                                        <div class="userpermissionbox">

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991">View

                                                                        Addressbook</label></div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="insurance_other_all_access" name="insurance_other_all_access" value="1" class="check" @if($emp->insurance_other_all_access == '1') checked @endif class="check" disabled>All



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="addaccess01" name="editaccess" value="Edit" class="check" disabled >Add

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="editaccess01" name="editaccess" value="Edit" class="check" disabled>Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="updateaccess01" name="updateaccess" value="Edit" class="check" disabled>View

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                        </div>

                                                        <div class="userpermissionbox">

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991">Reference</label></div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="referenceall_access1" name="referenceall_access1" value="1" class="check" @if($emp->referenceall_access1 == '1') checked @endif class="check" disabled >All



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="emp_add_reference_rights" name="emp_add_reference_rights" value="1" class="check" @if($emp->emp_add_reference_rights == '1') checked @endif class="check" disabled>Add

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="emp_edit_reference_rights" name="emp_edit_reference_rights" value="1" class="check" @if($emp->emp_edit_reference_rights == '1') checked @endif class="check" disabled>Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="emp_view_reference_rights" name="emp_view_reference_rights" value="1" class="check" @if($emp->emp_view_reference_rights == '1') checked @endif class="check" disabled >View

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="emp_delete_reference_rights" name="emp_delete_reference_rights" value="1" class="check" @if($emp->emp_delete_reference_rights == '1') checked @endif class="check" disabled>Delete

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                        </div>

                                                        <div class="userpermissionbox">

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991">R & D</label></div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="rndall_access1" name="rndall_access1" value="1" class="check" @if($emp->rndall_access1 == '1') checked @endif class="check" disabled >All



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="emp_add_rnd_rights" name="emp_add_rnd_rights" value="1" class="check" @if($emp->emp_add_rnd_rights == '1') checked @endif class="check" disabled>Add

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="emp_edit_rnd_rights" name="emp_edit_rnd_rights" value="1" class="check" @if($emp->emp_edit_rnd_rights == '1') checked @endif class="check" disabled >Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="emp_view_rnd_rights" name="emp_view_rnd_rights" value="1" class="check" @if($emp->emp_view_rnd_rights == '1') checked @endif class="check" disabled >View

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="emp_delete_rnd_rights" name="emp_delete_rnd_rights" value="1" class="check" @if($emp->emp_delete_rnd_rights == '1') checked @endif class="check" disabled>Delete

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                        </div>



                                                        <div class="userpermissionbox">

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991">Cronjob</label></div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="cronjoball_access1" name="cronjoball_access1" value="1" class="check" @if($emp->cronjoball_access1 == '1') checked @endif class="check" disabled>All



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="emp_add_cronjob_rights" name="emp_add_cronjob_rights" value="1" class="check" @if($emp->emp_add_cronjob_rights == '1') checked @endif class="check"  disabled>Add

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="emp_edit_cronjob_rights" name="emp_edit_cronjob_rights" value="1" class="check" @if($emp->emp_edit_cronjob_rights == '1') checked @endif class="check" disabled >Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="emp_view_cronjob_rights" name="emp_view_cronjob_rights" value="1" class="check" @if($emp->emp_view_cronjob_rights == '1') checked @endif class="check" disabled >View

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="emp_delete_cronjob_rights" name="emp_delete_cronjob_rights" value="1" class="check" @if($emp->emp_delete_cronjob_rights == '1') checked @endif class="check" disabled >Delete

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                        </div>



                                                        <div class="userpermissionbox">

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991">Backup</label></div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="backupall_access1" name="backupall_access1" value="1" class="check" @if($emp->backupall_access1 == '1') checked @endif class="check" disabled >All



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="emp_add_backup_rights" name="emp_add_backup_rights" value="1" class="check" @if($emp->emp_add_backup_rights == '1') checked @endif class="check" disabled >Add

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="emp_edit_backup_rights" name="emp_edit_backup_rights" value="1" class="check" @if($emp->emp_edit_backup_rights == '1') checked @endif class="check" disabled >Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="emp_view_backup_rights" name="emp_view_backup_rights" value="1" class="check" @if($emp->emp_view_backup_rights == '1') checked @endif class="check" disabled >View

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="emp_delete_backup_rightss" name="emp_delete_backup_rights" value="1" class="check" @if($emp->emp_delete_backup_rights == '1') checked @endif class="check" disabled>Delete

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                        </div>



                                                        <div class="clear"></div>

                                                    </div>

                                                    <div id="utab10" class="tab-pane fade">

                                                    

                                                        <div class="userpermissionbox">

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991">Hiring</label></div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="hiring_access" name="hiring_access" value="1" class="check" @if($emp->hiring_access == '1') checked @endif class="check" disabled >All



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="hiring_add_rights" name="hiring_add_rights" value="1" class="check" @if($emp->hiring_add_rights == '1') checked @endif class="check" disabled >Add

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="hiring_edit_rights" name="hiring_edit_rights" value="1" class="check" @if($emp->hiring_edit_rights == '1') checked @endif class="check" disabled>Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="hiring_view_rights" name="hiring_view_rights" value="1" class="check" @if($emp->hiring_view_rights == '1') checked @endif class="check" disabled>View

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="hiring_delete_rights" name="hiring_delete_rights" value="1" class="check" @if($emp->hiring_delete_rights == '1') checked @endif class="check" disabled >Delete

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                        </div>

                                                        <div class="userpermissionbox">

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991"> Application Rec'd</label></div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="application_Rec_access" name="application_Rec_access" value="1" class="check" @if($emp->application_Rec_access == '1') checked @endif class="check" disabled >All



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="application_Rec_add_rights" name="application_Rec_add_rights" value="1" class="check" @if($emp->application_Rec_add_rights == '1') checked @endif class="check" disabled >Add

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="application_Rec_edit_rights" name="application_Rec_edit_rights" value="1" class="check" @if($emp->application_Rec_edit_rights == '1') checked @endif class="check" disabled>Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="application_Rec_view_rights" name="application_Rec_view_rights" value="1" class="check" @if($emp->application_Rec_view_rights == '1') checked @endif class="check" disabled>View

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="application_Rec_delete_rights" name="application_Rec_delete_rights" value="1" class="check" @if($emp->application_Rec_delete_rights == '1') checked @endif class="check" disabled>Delete

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                        </div>



                                                        <div class="userpermissionbox">

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991">Candidate Data</label></div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="Candidate_data_access" name="Candidate_data_access" value="1" class="check" @if($emp->Candidate_data_access == '1') checked @endif class="check" disabled >All



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="Candidate_data_add_rights" name="Candidate_data_add_rights" value="1" class="check" @if($emp->Candidate_data_add_rights == '1') checked @endif class="check" disabled >Add

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="Candidate_data_edit_rights" name="Candidate_data_edit_rights" value="1" class="check" @if($emp->Candidate_data_edit_rights == '1') checked @endif class="check" disabled >Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="Candidate_data_view_rights" name="Candidate_data_view_rights" value="1" class="check" @if($emp->Candidate_data_view_rights == '1') checked @endif class="check" disabled >View

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="Candidate_data_delete_rights" name="Candidate_data_delete_rights" value="1" class="check" @if($emp->Candidate_data_delete_rights == '1') checked @endif class="check" disabled >Delete

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                        </div>



                                                        <div class="userpermissionbox">

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991"> Leave Application</label></div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="leave_application_access" name="leave_application_access" value="1" class="check" @if($emp->leave_application_access == '1') checked @endif class="check" disabled>All



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="leave_application_add_rights" name="leave_application_add_rights" value="1" class="check" @if($emp->leave_application_add_rights == '1') checked @endif class="check" disabled >Add

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="leave_application_edit_rights" name="leave_application_edit_rights" value="1" class="check" @if($emp->leave_application_edit_rights == '1') checked @endif class="check" disabled >Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="leave_application_view_rights" name="leave_application_view_rights" value="1" class="check" @if($emp->leave_application_view_rights == '1') checked @endif class="check" disabled >View

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="leave_application_delete_rights" name="leave_application_delete_rights" value="1" class="check" @if($emp->leave_application_delete_rights == '1') checked @endif class="check" disabled >Delete

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                        </div>



                                                        <div class="clear"></div>

                                                    </div>



                                                    <div id="utab9" class="tab-pane fade">

                                                        <div class="userpermissionbox">

                                                            <div class="row">

                                                                <div class="col-md-3"><label class="perttl pull-right left_991">

                                                                        Account code</label></div>

                                                                <div class="col-md-9">

                                                                    <ul class="chkboxtab">

                                                                        <li>

                                                                            <input type="checkbox" id="accountcode_all_access" name="accountcode_all_access" value="1" class="check" @if($emp->accountcode_all_access == '1') checked @endif class="check" disabled >All



                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="accountcode_add_access" name="accountcode_add_access" value="1" class="check" @if($emp->accountcode_add_access == '1') checked @endif class="check" disabled >Add 

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="accountcode_edit_access" name="accountcode_edit_access" value="1" class="check" @if($emp->accountcode_edit_access == '1') checked @endif class="check" disabled >Edit

                                                                        </li>

                                                                        <li>

                                                                            <input type="checkbox" id="accountcode_view_access" name="accountcode_view_access" value="1" class="check" @if($emp->accountcode_view_access == '1') checked @endif class="check" disabled >View

                                                                        </li>

                                                                        <li>

                                                                        <input type="checkbox" id="accountcode_delete_access" name="accountcode_delete_access" value="1" class="check" @if($emp->accountcode_delete_access == '1') checked @endif class="check" disabled >Delete

                                                                        </li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                        </div>

                                                        <div class="clear"></div>

                                                    </div>

                                                </div>

                                            </div>



                                            



                                                {{-- <div class="btn-box">

                                                <ul>

                                                    <li>

                                                        <button type="submit" class="btn_new_save" id="primary1" >Save</button>

                                                    </li>

                                                    <li>

                                                        <a href='{{ url('/Ganesh-Admin/employee') }}' class="btn_new_cancel"> Cancel </a>

                                                    </li>

                                                </ul>

                                            </div> --}}

                                           

                                        </form>

                                    </div>

                                    

                                    <div class="tab-pane {{$active9}}" id="9">

                                        <div class="form-tab-title">

                                            <h4>Coming Soon...</h4>

                                        </div>

                                        <div class="form-tab">

                                                <div class="col-xs-12">

                                                    <div class="btn-box">

                                                        <ul>

                                                            <li><button type="button" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important">Save</button></li>

                                                            <li><a href="{{ url('/employee/employeedashboard') }}" class="btn_new_cancel" style="padding:0px !important; width: 78px !important; height:26px !important">Cancel</a></li>

                                                        </ul>                                               

                                                    </div>

                                                </div>

                                        </div> 

                                    </div>



                                    <div class="tab-pane {{$active10}}" id="10">

                                        <div class="form-tab-title">

                                            <h4>Employee Rules</h4>

                                        </div>

                                <form method="post" id="employeeprofile" action="{{ route('employeeprofile.update', Auth::user()->id) }}" enctype="multipart/form-data">

                                    {{ csrf_field() }}



                                    {{ method_field('PATCH') }}

                                      <input type="hidden" name="tabtoredirect" value="10">

                                        <div class="responsibility-8">

                                        <div id="responsibility" style="text-align: center;">

                                        

                                        @php

                                            $rules11 = App\Models\Rules::where('employee_id', $emp->id)

                                                    ->where('type', 'Rules')

                                                    ->orderBy('id', 'asc')

                                                    ->first();

                                                    $rules2 = App\Models\Rules::where('employee_id', $emp->id)

                                                        ->where('type', 'Rules')

                                                        ->orderBy('id', 'asc')

                                                        ->skip(1)  

                                                        ->take(1)  

                                                        ->first();

                                            @endphp



                                            @if(isset($rules11))

                                                @if ($rules11->type == 'Rules')

                                                    1.<b>{{ $rules11->title }} : </b>{!! $rules11->rules !!}

                                            @endif



                                            <div class="rules-box">

                                                <input style="position: relative; margin-right:0px;" @if ($emp->read == '2') checked readonly disabled @endif type="checkbox" id="terms" checked name="terms" value="2" >

                                                <label for="terms" style="padding: 5px 15px;">

                                                    I read and acknowledge the rules of Do My Insurance and I will follow as per the company's rules.

                                                </label>

                                                

                                                <div class="col-md-2" style="width:190px;">

                                                    @if ($emp->rulesdate)

                                                        <input name="rulesdate" value="{{ date('F/d/Y', strtotime($emp->rulesdate)) }}" placeholder="" class="form-control fsc-input" id="rulesdate" readonly type="text" style="margin-bottom: 10px;">

                                                    @else

                                                        <input name="rulesdate" value="{{ date('F/d/Y', strtotime($emp->rulesdate)) }}" placeholder="" class="form-control fsc-input" id="rulesdate" readonly type="text" style="margin-bottom: 0px;">

                                                    @endif

                                                    

                                                    <input name="signature" value="" placeholder="" class="form-control fsc-input" id="signature" type="hidden">

                                                </div>

                                            </div>



                                                    @if ($rules11->update_count == '3' || $rules11->update_count == '4')

                                                        <div class="rules-box">

                                                            <input @if ($emp->read5 == '5') checked disabled @else @endif

                                                                type="checkbox" id="terms5" name="terms5"

                                                                value="5">

                                                            <label for="terms5" style="float:left;padding-top: 0px;margin-top: 5px; ">

                                                                I read an acknowledge the rules of Financial Service

                                                                Center and I will follow as per company's rule. 

                                                            </label>

                                                        </div>

                                                        <div class="">

                                                            <div class="col-md-2" style="width:190px;">

                                                                @if ($emp->rulesdate)

                                                                    <input name="rulesdate5" value="{{ $emp->rulesdate5 }}" placeholder="" class="form-control fsc-input" id="rulesdate5" readonly="" type="text">

                                                                @else

                                                                    <input name="rulesdate5" value="" placeholder="" class="form-control fsc-input" id="rulesdate5" readonly="" type="text">

                                                                @endif

                                                                <input name="signature" value="" placeholder="" class="form-control fsc-input" id="signature" type="hidden"> 

                                                            </div>

                                                     </div>

                                                    @endif



                                                    @if ($rules11->update_count == '4')

                                                    <div class="" style="display: flex;align-items: center;flex-wrap: wrap;">

                                                        <div class="check-box">

                                                            <input @if ($emp->read6 == '6') checked disabled @else @endif

                                                                type="checkbox" id="terms6" name="terms6"

                                                                value="6">

                                                            <label for="terms6" style="float:left;padding-top: 0px;margin-top: 5px; ">

                                                                I read an acknowledge the rules of Financial Service

                                                                Center and I will follow as per company's rule. 

                                                            </label>

                                                        </div>

                                                        <div class="">

                                                            <div class="col-md-2" style="width:190px;">

                                                                @if ($emp->rulesdate)

                                                                    <input name="rulesdate6" value="{{ $emp->rulesdate6 }}" placeholder="" class="form-control fsc-input" id="rulesdate6" readonly="" type="text">

                                                                @else

                                                                    <input name="rulesdate6" value="" placeholder="" class="form-control fsc-input" id="rulesdate6" readonly="" type="text">

                                                                @endif

                                                                <input name="signature" value="" placeholder="" class="form-control fsc-input" id="signature" type="hidden"> 

                                                            </div>

                                                            

                                                        </div>

                                                    </div>

                                                    @endif

                                                @endif



                                                @if(isset($rules2))

                                                    @if ($rules2->type == 'Rules')

                                                        2. <b>{{ $rules2->title }} : </b>{!! $rules2->rules !!}

                                                    @endif



                                                        <div class="rules-box">

                                                            <input @if ($emp->read22 == '22') checked readonly disabled @else @endif

                                                                type="checkbox" id="terms22" name="terms22"

                                                                value="22">

                                                            <label for="terms22" style="padding: 0 15px;">

                                                                I read an acknowledge the rules of Financial Service

                                                                Center and I will follow as per company's rule. 

                                                            </label>

                                                            <div class="col-md-2" style="width:190px;">

                                                                @if ($emp->rulesdate22)

                                                                    <input name="rulesdate22" value="{{ $emp->rulesdate22 }}" placeholder="" class="form-control fsc-input" id="rulesdate22" readonly="" type="text">

                                                                @else

                                                                    <input name="rulesdate22" value="" placeholder="" class="form-control fsc-input" id="rulesdate22" readonly="" type="text">

                                                                @endif

                                                                <input name="signature" value="" placeholder="" class="form-control fsc-input" id="signature" type="hidden"> 

                                                            </div>

                                                            

                                                        </div>

                                                    @if ($rules2->update_count == '1' || $rules2->update_count == '2' || $rules2->update_count == '3' || $rules2->update_count == '4')

                                                    <div class="" style="display: flex;align-items: center;flex-wrap: wrap;">

                                                        <div class="check-box">

                                                            <input @if ($emp->read33 == '33') checked disabled @else @endif

                                                                type="checkbox" id="terms33" name="terms33"

                                                                value="33">

                                                            <label for="terms33" style="float:left;padding-top: 0px;margin-top: 5px; ">

                                                                I read an acknowledge the rules of Financial Service

                                                                Center and I will follow as per company's rule. 

                                                            </label>

                                                        </div>

                                                        <div class="">

                                                            <div class="col-md-2" style="width:130px;margin: 0 0 0 15px;padding: 0;">

                                                                @if ($emp->rulesdate33)

                                                                    <input name="rulesdate33" value="{{ $emp->rulesdate33 }}" placeholder="" class="form-control fsc-input" id="rulesdate33" readonly="" type="text">

                                                                @else

                                                                    <input name="rulesdate33" value="" placeholder="" class="form-control fsc-input" id="rulesdate33" readonly="" type="text">

                                                                @endif

                                                                <input name="signature" value="" placeholder="" class="form-control fsc-input" id="signature" type="hidden"> 

                                                            </div>

                                                            

                                                        </div>

                                                    </div>

                                                @endif

                                                    @if ($rules2->update_count == '2' || $rules2->update_count == '3' || $rules2->update_count == '4')

                                                    <div class="" style="display: flex;align-items: center;flex-wrap: wrap;">

                                                        <div class="check-box">

                                                            <input @if ($emp->read44 == '44') checked disabled @else @endif

                                                                type="checkbox" id="terms44" name="terms44"

                                                                value="44">

                                                            <label for="terms44" style="float:left;padding-top: 0px;margin-top: 5px; ">

                                                                I read an acknowledge the rules of Financial Service

                                                                Center and I will follow as per company's rule. 

                                                            </label>

                                                        </div>

                                                        <div class="">

                                                            <div class="col-md-2" style="width:130px;margin: 0 0 0 15px;padding: 0;">

                                                                @if ($emp->rulesdate44)

                                                                    <input name="rulesdate44" value="{{ $emp->rulesdate44 }}" placeholder="" class="form-control fsc-input" id="rulesdate44" readonly="" type="text">

                                                                @else

                                                                    <input name="rulesdate44" value="" placeholder="" class="form-control fsc-input" id="rulesdate44" readonly="" type="text">

                                                                @endif

                                                                <input name="signature" value="" placeholder="" class="form-control fsc-input" id="signature" type="hidden"> 

                                                            </div>

                                                            

                                                        </div>

                                                    </div>

                                                    @endif

                                                    @if ($rules2->update_count == '3' || $rules2->update_count == '4')

                                                    <div class="" style="display: flex;align-items: center;flex-wrap: wrap;">

                                                        <div class="check-box">

                                                            <input @if ($emp->read55 == '55') checked disabled @else @endif

                                                                type="checkbox" id="terms55" name="terms55"

                                                                value="55">

                                                            <label for="terms55" style="float:left;padding-top: 0px;margin-top: 5px; ">

                                                                I read an acknowledge the rules of Financial Service

                                                                Center and I will follow as per company's rule. 

                                                            </label>

                                                        </div>

                                                        <div class="">

                                                            <div class="col-md-2" style="width:130px;margin: 0 0 0 15px;padding: 0;">

                                                                @if ($emp->rulesdate55)

                                                                    <input name="rulesdate55" value="{{ $emp->rulesdate55 }}" placeholder="" class="form-control fsc-input" id="rulesdate55" readonly="" type="text">

                                                                @else

                                                                    <input name="rulesdate55" value="" placeholder="" class="form-control fsc-input" id="rulesdate55" readonly="" type="text">

                                                                @endif

                                                                <input name="signature" value="" placeholder="" class="form-control fsc-input" id="signature" type="hidden"> 

                                                            </div>

                                                            

                                                        </div>

                                                    </div>

                                                    @endif

                                                    @if ($rules2->update_count == '4')

                                                    <div class="" style="display: flex;align-items: center;flex-wrap: wrap;">

                                                        <div class="check-box">

                                                            <input @if ($emp->read66 == '66') checked disabled @else @endif

                                                                type="checkbox" id="terms66" name="terms66"

                                                                value="66">

                                                            <label for="terms66" style="float:left;padding-top: 0px;margin-top: 5px; ">

                                                                I read an acknowledge the rules of Financial Service

                                                                Center and I will follow as per company's rule. 

                                                            </label>

                                                        </div>

                                                        <div class="">

                                                            <div class="col-md-2" style="width:130px;margin: 0 0 0 15px;padding: 0;">

                                                                @if ($emp->rulesdate66)

                                                                    <input name="rulesdate66" value="{{ $emp->rulesdate66 }}" placeholder="" class="form-control fsc-input" id="rulesdate66" readonly="" type="text">

                                                                @else

                                                                    <input name="rulesdate66" value="" placeholder="" class="form-control fsc-input" id="rulesdate66" readonly="" type="text">

                                                                @endif

                                                                <input name="signature" value="" placeholder="" class="form-control fsc-input" id="signature" type="hidden"> 

                                                            </div>

                                                            

                                                        </div>

                                                    </div>

                                                    @endif

                                                @endif

                                            

                                                    <div class="clear clearfix"></div>

                                                    <div class="form-tab-title">



                                                        <h4>Do My Insurance Employee / User Rules</h4>



                                                    </div>

                                                    <div class="form-group rule-table">



                                                        <div class="col-md-12">

                                                            <div class="table-responsive">

                                                                <table id="sampleTable3_wrapper" class="table table-striped table-bordered customers" style="width:100%">



                                                                    <thead>



                                                                        <tr style="text-align:center">



                                                                            <th style="text-align: center;width: 15px;">No.</th>



                                                                            <th style="text-align: center;width: 60px;">Creation



                                                                                Date</th>



                                                                            <th style="text-align: center;width: 200px;">Types of



                                                                                Rules</th>



                                                                            <th style="text-align: center;width: 100px;">



                                                                                Responsibility From</th>



                                                                            <th style="text-align: center;width: 70px;">Check /



                                                                                Uncheck</th>



                                                                            <th style="text-align: center;width: 70px;">Check Date



                                                                            </th>



                                                                            {{-- <th style="text-align: center;width: 30px;" class="noExport">Action</th> --}}



                                                                        </tr>



                                                                    </thead>



                                                                    <tbody>

                                                                        <?php $i = 1; ?>

                                                                       

                                                                        @foreach ($rules as $rules1)

                                                                            @if(($rules1->type=='Rules' && isset($emp) && isset($emp->id) && $rules1->employee_id == $emp->id) || $rules1->employee_id == '')   

                                                                                    <?php $adminname = DB::table('users')

                                                                                    ->select('mr','first_name','last_name')

                                                                                    ->where('id', $rules1->created_by)

                                                                                    ->first();

                                                                                $rulesstatus = $rules1->status;

                                                                                $rulesdate = $rules1->rulesdate;

                                                                                if ($rules1->usertype == 'All') {

                                                                                    $allstatus = DB::table('rules_employee_details')

                                                                                        ->where('rules_id', '=', $rules1->id)

                                                                                        ->where('emp_usr_id', '=', $emp->id)

                                                                                        ->first();

                                                                                    if (!empty($allstatus)) {

                                                                                        $rulesstatus = $allstatus->checkstatus;

                                                                                        $rulesdate = $allstatus->checkdate;

                                                                                    }

                                                                                }

                                                                                ?>

                                                                                <tr>

                                                                                    <td style="text-align:center;">

                                                                                        {{ $i }}</td>

                                                                                    <td style="text-align:center;">

                                                                                        {!! $rules1->date !!}</td>

                                                                                    <td style="text-align:left;">{!! $rules1->title !!}</td>

                                                                                    <td style="text-align:left;"><?php if (!empty($adminname)) {

                                                                                        echo ucfirst($adminname->mr . ' ' . $adminname->first_name . ' ' . $adminname->last_name);

                                                                                    } ?></td>



                                                                                   <td style="text-align:center;">

                                                                                        <center>

                                                                                            @if ($rulesstatus == '2')

                                                                                                <img src="{{ s3_public_url('public/img/green.jpg') }}"

                                                                                                    alt=""

                                                                                                    width="25">

                                                                                            @else

                                                                                                <img src="{{ s3_public_url('public/img/red.jpg') }}"

                                                                                                    alt=""

                                                                                                    width="25">

                                                                                            @endif

                                                                                        </center>

                                                                                    </td>

                                                                                    <td style="text-align:center;">

                                                                                        {{ $rulesdate }}

                                                                                    </td>



                                                                                    {{-- <td style="text-align:center;">

                                                                                        <a href="{{ route('emprules.edit', $rules1->id) }}" class="btn-action btn-view-"style="display: flex;justify-content: center;margin: 0;" >

                                                                                            <i class="fa fa-edit" style="margin: 0;!i;!;"></i>

                                                                                        </a>

                                                                                    </td> --}}



                                                                                </tr>

                                                                                <?php $i++; ?>

                                                                                @endif 

                                                                                @endforeach

                                                                    </tbody>

                                                                </table>

                                                            </div>

                                                        </div>

                                                    </div>

                                                    <div class="form-tab">

                                                        

                                                        <div class="col-xs-12">

                                                            <div class="btn-box">

                                                                <ul>

                                                                    <li><button type="submit" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important">Save</button></li>

                                                                    <li><a href="{{ url('/employee/employeedashboard') }}" class="btn_new_cancel" style="padding:0px !important; width: 78px !important; height:26px !important">Cancel</a></li>

                                                                </ul>                                                               

                                                            </div>

                                                        </div>

                                                    </div>

                                            

                                            </div>

                                    </div>

                                </form>        

                                </div>

                               



                                <div class="tab-pane  responsibility-box {{$active11}}" id="11">

                                <div class="Branch">

                                    <h1>Work Responsibility</h1>

                                </div>

                                <form method="post" id="employeeprofile" action="{{ route('employeeprofile.update', Auth::user()->id) }}" enctype="multipart/form-data">

                                    {{ csrf_field() }}



                                    {{ method_field('PATCH') }}

                                <input type="hidden" name="tabtoredirect" value="11">

                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 main-col">

                                    <div class="row" style="margin-bottom: 10px;">

                                        <label class="perttl control-label col-lg-4 col-md-3 ws-n">Appointment Work Type :</label>

                                        <?php $emp_type = explode(',', $emp->work_type); ?>

                                        <div class="col-md-8">

                                            <ul class="chkboxtab" id="appointment_work">

                                            @php $i=0; @endphp

                                            @foreach ($work_type as $type)

                                                @php $i++; @endphp

                                                <li class="col-xs-12 col-md-6 col-lg-6"

                                                    style="list-style-type: none !important;padding-left: 0 !important;!i;!;">

                                                    <input type="checkbox"

                                                        name="work_type[]"

                                                        id="work_type<?php echo $i; ?>"

                                                        value="{{ $type->id }}"

                                                        class="check"

                                                        @if (in_array($type->id, $emp_type)) checked="checked" @endif>

                                                    <label

                                                        for="work_type{{ $i }}"

                                                        class="chklabel" style="float: left;margin-left: 30px;margin-top: 2px;">{{ $type->worktype }}</label>

                                                </li>

                                            @endforeach



                                            </ul>

                                        </div>

                                    </div>

                                    @if ($employeeDetail->type == 'Employee')

                                    <div class="row"style="margin-bottom: 10px;">

                                        <label class="control-label col-lg-4 col-md-3  ws-n" >Work Without Casual :</label>



                                        <div class="col-md-8 ac">

                                            <div class="row">

                                                <div class="col-md-5">

                                                    @if ($employeeDetail->types == '1')



                                                    <input type="checkbox" id="vehicle3" name="emptypes" value="1" checked>

                                                    @else

                                                    <input type="checkbox" id="vehicle3" name="emptypes" value="1">

                                                    @endif

                                                    <label for="vehicle3"> </label>

                                                </div>

                                                <div class="col-md-1">

                                                </div>

                                                <div class="col-md-3">

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                    @if ($employeeDetail->types == '1')

                                    

                                    <label class=" control-label col-lg-4 col-md-3  ws-n" style="margin-top:0px;">Time Period(USA time) :</label>



                                    <div class="col-lg-6 col-md-8 ac" style="margin-left:410px;margin-top:-20px;" id="Daybox1">



                                        <div class="row appendclass">

                                            <div class="col-md-3">

                                                <!-- <input type="text" class="form-control txtOnly fsc-input timepicker" id="schedule_in_timem" value="{{ $employeeDetail->time_period_startm }}" name='time_period_startm' placeholder="Time In"> -->

                                                <select name="time_period_startm" id="schedule_in_timem" class=" form-control fsc-input" style="padding: 0 !important;!i;!;">



                                                    <option value="01:00" <?php if ($employeeDetail->time_period_startm == "01:00") { ?>Selected <? } ?>>01:00</option>



                                                    <option value="01:30" <?php if ($employeeDetail->time_period_startm == "01:30") { ?>Selected <? } ?>>01:30</option>



                                                    <option value="02:00" <?php if ($employeeDetail->time_period_startm == "02:00") { ?>Selected <? } ?>>02:00</option>



                                                    <option value="02:30" <?php if ($employeeDetail->time_period_startm == "02:30") { ?>Selected <? } ?>>02:30</option>



                                                    <option value="03:00" <?php if ($employeeDetail->time_period_startm == "03:00") { ?>Selected <? } ?>>03:00</option>



                                                    <option value="03:30" <?php if ($employeeDetail->time_period_startm == "03:30") { ?>Selected <? } ?>>03:30</option>



                                                    <option value="04:00" <?php if ($employeeDetail->time_period_startm == "04:00") { ?>Selected <? } ?>>04:00</option>



                                                    <option value="04:30" <?php if ($employeeDetail->time_period_startm == "04:30") { ?>Selected <? } ?>>04:30</option>



                                                    <option value="05:00" <?php if ($employeeDetail->time_period_startm == "05:00") { ?>Selected <? } ?>>05:00</option>



                                                    <option value="05:30" <?php if ($employeeDetail->time_period_startm == "05:30") { ?>Selected <? } ?>>05:30</option>



                                                    <option value="06:00" <?php if ($employeeDetail->time_period_startm == "06:00") { ?>Selected <? } ?>>06:00</option>



                                                    <option value="06:30" <?php if ($employeeDetail->time_period_startm == "06:30") { ?>Selected <? } ?>>06:30</option>



                                                    <option value="07:00" <?php if ($employeeDetail->time_period_startm == "07:00") { ?>Selected <? } ?>>07:00</option>



                                                    <option value="07:30" <?php if ($employeeDetail->time_period_startm == "07:30") { ?>Selected <? } ?>>07:30</option>





                                                    <option value="08:00" <?php if ($employeeDetail->time_period_startm == "08:00") { ?>Selected <? } ?>>08:00</option>

                                                    <option value="08:30" <?php if ($employeeDetail->time_period_startm == "08:30") { ?>Selected <? } ?>>08:30</option>

                                                    <option value="09:00" <?php if ($employeeDetail->time_period_startm == "09:00") { ?>Selected <? } ?>>09:00</option>

                                                    <option value="09:30" <?php if ($employeeDetail->time_period_startm == "09:30") { ?>Selected <? } ?>>09:30</option>

                                                    <option value="10:00" <?php if ($employeeDetail->time_period_startm == "10:00") { ?>Selected <? } ?>>10:00</option>

                                                    <option value="10:30" <?php if ($employeeDetail->time_period_startm == "10:30") { ?>Selected <? } ?>>10:30</option>

                                                    <option value="11:00" <?php if ($employeeDetail->time_period_startm == "11:00") { ?>Selected <? } ?>>11:00</option>

                                                    <option value="11:30" <?php if ($employeeDetail->time_period_startm == "11:30") { ?>Selected <? } ?>>11:30</option>

                                                    <option value="12:00" <?php if ($employeeDetail->time_period_startm == "12:00") { ?>Selected <? } ?>>12:00</option>

                                                    <option value="12:30" <?php if ($employeeDetail->time_period_startm == "12:30") { ?>Selected <? } ?>>12:30</option>



                                                </select>



                                            </div>

                                            <div class="col-md-1">To</div>

                                            <div class="col-md-3">

                                                <!-- <input type="text" class="form-control txtOnly fsc-input timepicker" id="schedule_out_timem" value="{{ $employeeDetail->time_period_endm }}" name='time_period_endm' placeholder="Time Out"> -->

                                                <select name="time_period_endm" id="schedule_out_timem" class=" form-control fsc-input">



                                                    <option value="01:00" <?php if ($employeeDetail->time_period_endm == "01:00") { ?>Selected <? } ?>>01:00</option>



                                                    <option value="01:30" <?php if ($employeeDetail->time_period_endm == "01:30") { ?>Selected <? } ?>>01:30</option>



                                                    <option value="02:00" <?php if ($employeeDetail->time_period_endm == "02:00") { ?>Selected <? } ?>>02:00</option>



                                                    <option value="02:30" <?php if ($employeeDetail->time_period_endm == "02:30") { ?>Selected <? } ?>>02:30</option>



                                                    <option value="03:00" <?php if ($employeeDetail->time_period_endm == "03:00") { ?>Selected <? } ?>>03:00</option>



                                                    <option value="03:30" <?php if ($employeeDetail->time_period_endm == "03:30") { ?>Selected <? } ?>>03:30</option>



                                                    <option value="04:00" <?php if ($employeeDetail->time_period_endm == "04:00") { ?>Selected <? } ?>>04:00</option>



                                                    <option value="04:30" <?php if ($employeeDetail->time_period_endm == "04:30") { ?>Selected <? } ?>>04:30</option>



                                                    <option value="05:00" <?php if ($employeeDetail->time_period_endm == "05:00") { ?>Selected <? } ?>>05:00</option>



                                                    <option value="05:30" <?php if ($employeeDetail->time_period_endm == "05:30") { ?>Selected <? } ?>>05:30</option>



                                                    <option value="06:00" <?php if ($employeeDetail->time_period_endm == "06:00") { ?>Selected <? } ?>>06:00</option>



                                                    <option value="06:30" <?php if ($employeeDetail->time_period_endm == "06:30") { ?>Selected <? } ?>>06:30</option>



                                                    <option value="07:00" <?php if ($employeeDetail->time_time_period_endmperiod_start == "07:00") { ?>Selected <? } ?>>07:00</option>



                                                    <option value="07:30" <?php if ($employeeDetail->time_period_endm == "07:30") { ?>Selected <? } ?>>07:30</option>



                                                    <option value="08:00" <?php if ($employeeDetail->time_period_endm == "08:00") { ?>Selected <? } ?>>08:00</option>



                                                    <option value="08:30" <?php if ($employeeDetail->time_period_endm == "08:30") { ?>Selected <? } ?>>08:30</option>

                                                    <option value="09:00" <?php if ($employeeDetail->time_period_endm == "09:00") { ?>Selected <? } ?>>09:00</option>

                                                    <option value="09:30" <?php if ($employeeDetail->time_period_endm == "09:30") { ?>Selected <? } ?>>09:30</option>

                                                    <option value="10:00" <?php if ($employeeDetail->time_period_endm == "10:00") { ?>Selected <? } ?>>10:00</option>

                                                    <option value="10:30" <?php if ($employeeDetail->time_period_endm == "10:30") { ?>Selected <? } ?>>10:30</option>

                                                    <option value="11:00" <?php if ($employeeDetail->time_period_endm == "11:00") { ?>Selected <? } ?>>11:00</option>

                                                    <option value="11:30" <?php if ($employeeDetail->time_period_endm == "11:30") { ?>Selected <? } ?>>11:30</option>

                                                    <option value="12:00" <?php if ($employeeDetail->time_period_endm == "12:00") { ?>Selected <? } ?>>12:00</option>

                                                    <option value="12:30" <?php if ($employeeDetail->time_period_endm == "12:30") { ?>Selected <? } ?>>12:30</option>



                                                </select>



                                            </div>

                                            <div class="col-md-5">

                                                <!-- <h1>M</h1> -->

                                                <ul class="chkboxtab" style="display: flex;flex-direction: row;list-style: none;" id="Daybox2">

                                                    <li style="padding-right: 10px;">

                                                        <label class="chklabel dayAdd">M</label>

                                                        <input type="checkbox" name="Mon" id="Mon" value="1" {{$employeeDetail->Mon === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Mon" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                    <label class="chklabel dayAdd">T</label>

                                                        <input type="checkbox" name="Tue" id="Tue" value="1" {{$employeeDetail->Tue === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Tue" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                    <label class="chklabel dayAdd">W</label>

                                                        <input type="checkbox" name="Wed" id="Wed" value="1" {{$employeeDetail->Wed === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Wed" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                    <label class="chklabel dayAdd">T</label>

                                                        <input type="checkbox" name="Thu" id="Thu" value="1" {{$employeeDetail->Thu === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Thu" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                    <label class="chklabel dayAdd">F</label>

                                                        <input type="checkbox" name="Fri" id="Fri" value="1" {{$employeeDetail->Fri === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Fri" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                    <label class="chklabel dayAdd">S</label>

                                                        <input type="checkbox" name="Sat" id="Sat" value="1" {{$employeeDetail->Sat === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Sat" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                    <label class="chklabel dayAdd">S</label>

                                                        <input type="checkbox" name="Sun" id="Sun" value="1" {{$employeeDetail->Sun === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Sun" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                </ul>

                                            </div>

                                        </div>

                                        <div class="col-md-1" id="day1" style="margin-top:-26px;margin-left:425px;"><i class="fa fa-plus icon"></i></div>



                                    </div>



                                    <script>

                                        $(document).ready(function() {

                                            $(document).on("click", "#day1 .icon", function() {

                                                $("#Dayboxm").show();

                                                $("#day1 .icon").hide();

                                            });

                                        });

                                    </script>

                                    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-timepicker/1.13.18/jquery.timepicker.min.css">

                                    <script src="https://cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.js"></script>



                                    

                                    <div class="col-lg-8 col-lg-offset-4 col-md-offset-3 col-md-8 ac" style="display:none;margin-top:10px;" id="Dayboxm">



                                        <div class="row appendclass">

                                            <div class="col-md-3">

                                                <!-- <input type="text" class="form-control txtOnly fsc-input" id="schedule_in_timet" value="{{ $employeeDetail->time_period_startt }}" name='time_period_startt' placeholder="Time In"> -->

                                                <select name="time_period_startt" id="schedule_in_timet" class=" form-control fsc-input">



                                                    <option value="01:00" <?php if ($employeeDetail->time_period_startt == "01:00") { ?>Selected <? } ?>>01:00</option>



                                                    <option value="01:30" <?php if ($employeeDetail->time_period_startt == "01:30") { ?>Selected <? } ?>>01:30</option>



                                                    <option value="02:00" <?php if ($employeeDetail->time_period_startt == "02:00") { ?>Selected <? } ?>>02:00</option>



                                                    <option value="02:30" <?php if ($employeeDetail->time_period_startt == "02:30") { ?>Selected <? } ?>>02:30</option>



                                                    <option value="03:00" <?php if ($employeeDetail->time_period_startt == "03:00") { ?>Selected <? } ?>>03:00</option>



                                                    <option value="03:30" <?php if ($employeeDetail->time_period_startt == "03:30") { ?>Selected <? } ?>>03:30</option>



                                                    <option value="04:00" <?php if ($employeeDetail->time_period_startt == "04:00") { ?>Selected <? } ?>>04:00</option>



                                                    <option value="04:30" <?php if ($employeeDetail->time_period_startt == "04:30") { ?>Selected <? } ?>>04:30</option>



                                                    <option value="05:00" <?php if ($employeeDetail->time_period_startt == "05:00") { ?>Selected <? } ?>>05:00</option>



                                                    <option value="05:30" <?php if ($employeeDetail->time_period_startt == "05:30") { ?>Selected <? } ?>>05:30</option>



                                                    <option value="06:00" <?php if ($employeeDetail->time_period_startt == "06:00") { ?>Selected <? } ?>>06:00</option>



                                                    <option value="06:30" <?php if ($employeeDetail->time_period_startt == "06:30") { ?>Selected <? } ?>>06:30</option>



                                                    <option value="07:00" <?php if ($employeeDetail->time_period_startt == "07:00") { ?>Selected <? } ?>>07:00</option>



                                                    <option value="07:30" <?php if ($employeeDetail->time_period_startt == "07:30") { ?>Selected <? } ?>>07:30</option>





                                                    <option value="08:00" <?php if ($employeeDetail->time_period_startt == "08:00") { ?>Selected <? } ?>>08:00</option>

                                                    <option value="08:30" <?php if ($employeeDetail->time_period_startt == "08:30") { ?>Selected <? } ?>>08:30</option>

                                                    <option value="09:00" <?php if ($employeeDetail->time_period_startt == "09:00") { ?>Selected <? } ?>>09:00</option>

                                                    <option value="09:30" <?php if ($employeeDetail->time_period_startt == "09:30") { ?>Selected <? } ?>>09:30</option>

                                                    <option value="10:00" <?php if ($employeeDetail->time_period_startt == "10:00") { ?>Selected <? } ?>>10:00</option>

                                                    <option value="10:30" <?php if ($employeeDetail->time_period_startt == "10:30") { ?>Selected <? } ?>>10:30</option>

                                                    <option value="11:00" <?php if ($employeeDetail->time_period_startt == "11:00") { ?>Selected <? } ?>>11:00</option>

                                                    <option value="11:30" <?php if ($employeeDetail->time_period_startt == "11:30") { ?>Selected <? } ?>>11:30</option>

                                                    <option value="12:00" <?php if ($employeeDetail->time_period_startt == "12:00") { ?>Selected <? } ?>>12:00</option>

                                                    <option value="12:30" <?php if ($employeeDetail->time_period_startt == "12:30") { ?>Selected <? } ?>>12:30</option>



                                                </select>

                                            </div>

                                            <div class="col-md-1">To</div>

                                            <div class="col-md-3">

                                                <!-- <input type="text" class="form-control txtOnly fsc-input" id="schedule_out_timet" value="{{ $employeeDetail->time_period_endt }}" name='time_period_endt' placeholder="Time Out"> -->

                                                <select name="time_period_endt" id="schedule_out_timet" class=" form-control fsc-input">



                                                    <option value="01:00" <?php if ($employeeDetail->time_period_endt == "01:00") { ?>Selected <? } ?>>01:00</option>



                                                    <option value="01:30" <?php if ($employeeDetail->time_period_endt == "01:30") { ?>Selected <? } ?>>01:30</option>



                                                    <option value="02:00" <?php if ($employeeDetail->time_period_endt == "02:00") { ?>Selected <? } ?>>02:00</option>



                                                    <option value="02:30" <?php if ($employeeDetail->time_period_endt == "02:30") { ?>Selected <? } ?>>02:30</option>



                                                    <option value="03:00" <?php if ($employeeDetail->time_period_endt == "03:00") { ?>Selected <? } ?>>03:00</option>



                                                    <option value="03:30" <?php if ($employeeDetail->time_period_endt == "03:30") { ?>Selected <? } ?>>03:30</option>



                                                    <option value="04:00" <?php if ($employeeDetail->time_period_endt == "04:00") { ?>Selected <? } ?>>04:00</option>



                                                    <option value="04:30" <?php if ($employeeDetail->time_period_endt == "04:30") { ?>Selected <? } ?>>04:30</option>



                                                    <option value="05:00" <?php if ($employeeDetail->time_period_endt == "05:00") { ?>Selected <? } ?>>05:00</option>



                                                    <option value="05:30" <?php if ($employeeDetail->time_period_endt == "05:30") { ?>Selected <? } ?>>05:30</option>



                                                    <option value="06:00" <?php if ($employeeDetail->time_period_endt == "06:00") { ?>Selected <? } ?>>06:00</option>



                                                    <option value="06:30" <?php if ($employeeDetail->time_period_endt == "06:30") { ?>Selected <? } ?>>06:30</option>



                                                    <option value="07:00" <?php if ($employeeDetail->time_period_endt == "07:00") { ?>Selected <? } ?>>07:00</option>



                                                    <option value="07:30" <?php if ($employeeDetail->time_period_endt == "07:30") { ?>Selected <? } ?>>07:30</option>



                                                    <option value="08:00" <?php if ($employeeDetail->time_period_endt == "08:00") { ?>Selected <? } ?>>08:00</option>



                                                    <option value="08:30" <?php if ($employeeDetail->time_period_endt == "08:30") { ?>Selected <? } ?>>08:30</option>

                                                    <option value="09:00" <?php if ($employeeDetail->time_period_endt == "09:00") { ?>Selected <? } ?>>09:00</option>

                                                    <option value="09:30" <?php if ($employeeDetail->time_period_endt == "09:30") { ?>Selected <? } ?>>09:30</option>

                                                    <option value="10:00" <?php if ($employeeDetail->time_period_endt == "10:00") { ?>Selected <? } ?>>10:00</option>

                                                    <option value="10:30" <?php if ($employeeDetail->time_period_endt == "10:30") { ?>Selected <? } ?>>10:30</option>

                                                    <option value="11:00" <?php if ($employeeDetail->time_period_endt == "11:00") { ?>Selected <? } ?>>11:00</option>

                                                    <option value="11:30" <?php if ($employeeDetail->time_period_endt == "11:30") { ?>Selected <? } ?>>11:30</option>

                                                    <option value="12:00" <?php if ($employeeDetail->time_period_endt == "12:00") { ?>Selected <? } ?>>12:00</option>

                                                    <option value="12:30" <?php if ($employeeDetail->time_period_endt == "12:30") { ?>Selected <? } ?>>12:30</option>



                                                </select>

                                            </div>

                                            <div class="col-md-5">

                                                <ul class="chkboxtab" style="display: flex;flex-direction: row;list-style: none;" id="Daybox2">

                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Mon2" id="Mon2" value="1" {{$employeeDetail->Mon2 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Mon2" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Tue2" id="Tue2" value="1" {{$employeeDetail->Tue2 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Tue2" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Wed2" id="Wed2" value="1" {{$employeeDetail->Wed2 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Wed2" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Thu2" id="Thu2" value="1" {{$employeeDetail->Thu2 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Thu2" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Fri2" id="Fri2" value="1" {{$employeeDetail->Fri2 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Fri2" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Sat2" id="Sat2" value="1" {{$employeeDetail->Sat2 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Sat2" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Sun2" id="Sun2" value="1" {{$employeeDetail->Sun2 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Sun2" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                </ul>

                                            </div>

                                        </div>

                                        <div class="col-md-1" id="day21" style="margin-top:-26px;margin-left:425px;">

                                            <i class="fa fa-plus icon"></i>

                                        </div>



                                    </div>



                                    <script>

                                        $(document).ready(function() {

                                            $(document).on("click", "#day21 .icon", function() {

                                                $("#Dayboxt").show();

                                                $("#day21 .icon").hide();

                                            });

                                        });

                                    </script>

                                    

                                    <div class="col-lg-8 col-lg-offset-4 col-md-offset-3 col-md-8 ac" style="display:none;margin-top:10px;" id="Dayboxt">



                                        <div class="row appendclass">

                                            <div class="col-md-3">

                                                <!-- <input type="text" class="form-control txtOnly fsc-input" id="schedule_in_timew" value="{{ $employeeDetail->time_period_startw }}" name='time_period_startw' placeholder="Time In"> -->

                                                <select name="time_period_startw" id="schedule_in_timew" class=" form-control fsc-input">



                                                    <option value="01:00" <?php if ($employeeDetail->time_period_startw == "01:00") { ?>Selected <? } ?>>01:00</option>



                                                    <option value="01:30" <?php if ($employeeDetail->time_period_startw == "01:30") { ?>Selected <? } ?>>01:30</option>



                                                    <option value="02:00" <?php if ($employeeDetail->time_period_startw == "02:00") { ?>Selected <? } ?>>02:00</option>



                                                    <option value="02:30" <?php if ($employeeDetail->time_period_startw == "02:30") { ?>Selected <? } ?>>02:30</option>



                                                    <option value="03:00" <?php if ($employeeDetail->time_period_startw == "03:00") { ?>Selected <? } ?>>03:00</option>



                                                    <option value="03:30" <?php if ($employeeDetail->time_period_startw == "03:30") { ?>Selected <? } ?>>03:30</option>



                                                    <option value="04:00" <?php if ($employeeDetail->time_period_startw == "04:00") { ?>Selected <? } ?>>04:00</option>



                                                    <option value="04:30" <?php if ($employeeDetail->time_period_startw == "04:30") { ?>Selected <? } ?>>04:30</option>



                                                    <option value="05:00" <?php if ($employeeDetail->time_period_startw == "05:00") { ?>Selected <? } ?>>05:00</option>



                                                    <option value="05:30" <?php if ($employeeDetail->time_period_startw == "05:30") { ?>Selected <? } ?>>05:30</option>



                                                    <option value="06:00" <?php if ($employeeDetail->time_period_startw == "06:00") { ?>Selected <? } ?>>06:00</option>



                                                    <option value="06:30" <?php if ($employeeDetail->time_period_startw == "06:30") { ?>Selected <? } ?>>06:30</option>



                                                    <option value="07:00" <?php if ($employeeDetail->time_period_startw == "07:00") { ?>Selected <? } ?>>07:00</option>



                                                    <option value="07:30" <?php if ($employeeDetail->time_period_startw == "07:30") { ?>Selected <? } ?>>07:30</option>





                                                    <option value="08:00" <?php if ($employeeDetail->time_period_startw == "08:00") { ?>Selected <? } ?>>08:00</option>

                                                    <option value="08:30" <?php if ($employeeDetail->time_period_startw == "08:30") { ?>Selected <? } ?>>08:30</option>

                                                    <option value="09:00" <?php if ($employeeDetail->time_period_startw == "09:00") { ?>Selected <? } ?>>09:00</option>

                                                    <option value="09:30" <?php if ($employeeDetail->time_period_startw == "09:30") { ?>Selected <? } ?>>09:30</option>

                                                    <option value="10:00" <?php if ($employeeDetail->time_period_startw == "10:00") { ?>Selected <? } ?>>10:00</option>

                                                    <option value="10:30" <?php if ($employeeDetail->time_period_startw == "10:30") { ?>Selected <? } ?>>10:30</option>

                                                    <option value="11:00" <?php if ($employeeDetail->time_period_startw == "11:00") { ?>Selected <? } ?>>11:00</option>

                                                    <option value="11:30" <?php if ($employeeDetail->time_period_startw == "11:30") { ?>Selected <? } ?>>11:30</option>

                                                    <option value="12:00" <?php if ($employeeDetail->time_period_startw == "12:00") { ?>Selected <? } ?>>12:00</option>

                                                    <option value="12:30" <?php if ($employeeDetail->time_period_startw == "12:30") { ?>Selected <? } ?>>12:30</option>



                                                </select>

                                            </div>

                                            <div class="col-md-1">To</div>

                                            <div class="col-md-3">

                                                <!-- <input type="text" class="form-control txtOnly fsc-input" id="schedule_out_timew" value="{{ $employeeDetail->time_period_endw }}" name='time_period_endw' placeholder="Time Out"> -->

                                                <select name="time_period_endw" id="schedule_out_timew" class=" form-control fsc-input">



                                                    <option value="01:00" <?php if ($employeeDetail->time_period_endw == "01:00") { ?>Selected <? } ?>>01:00</option>



                                                    <option value="01:30" <?php if ($employeeDetail->time_period_endw == "01:30") { ?>Selected <? } ?>>01:30</option>



                                                    <option value="02:00" <?php if ($employeeDetail->time_period_endw == "02:00") { ?>Selected <? } ?>>02:00</option>



                                                    <option value="02:30" <?php if ($employeeDetail->time_period_endw == "02:30") { ?>Selected <? } ?>>02:30</option>



                                                    <option value="03:00" <?php if ($employeeDetail->time_period_endw == "03:00") { ?>Selected <? } ?>>03:00</option>



                                                    <option value="03:30" <?php if ($employeeDetail->time_period_endw == "03:30") { ?>Selected <? } ?>>03:30</option>



                                                    <option value="04:00" <?php if ($employeeDetail->time_period_endw == "04:00") { ?>Selected <? } ?>>04:00</option>



                                                    <option value="04:30" <?php if ($employeeDetail->time_period_endw == "04:30") { ?>Selected <? } ?>>04:30</option>



                                                    <option value="05:00" <?php if ($employeeDetail->time_period_endw == "05:00") { ?>Selected <? } ?>>05:00</option>



                                                    <option value="05:30" <?php if ($employeeDetail->time_period_endw == "05:30") { ?>Selected <? } ?>>05:30</option>



                                                    <option value="06:00" <?php if ($employeeDetail->time_period_endw == "06:00") { ?>Selected <? } ?>>06:00</option>



                                                    <option value="06:30" <?php if ($employeeDetail->time_period_endw == "06:30") { ?>Selected <? } ?>>06:30</option>



                                                    <option value="07:00" <?php if ($employeeDetail->time_period_endw == "07:00") { ?>Selected <? } ?>>07:00</option>



                                                    <option value="07:30" <?php if ($employeeDetail->time_period_endw == "07:30") { ?>Selected <? } ?>>07:30</option>



                                                    <option value="08:00" <?php if ($employeeDetail->time_period_endw == "08:00") { ?>Selected <? } ?>>08:00</option>



                                                    <option value="08:30" <?php if ($employeeDetail->time_period_endw == "08:30") { ?>Selected <? } ?>>08:30</option>

                                                    <option value="09:00" <?php if ($employeeDetail->time_period_endw == "09:00") { ?>Selected <? } ?>>09:00</option>

                                                    <option value="09:30" <?php if ($employeeDetail->time_period_endw == "09:30") { ?>Selected <? } ?>>09:30</option>

                                                    <option value="10:00" <?php if ($employeeDetail->time_period_endw == "10:00") { ?>Selected <? } ?>>10:00</option>

                                                    <option value="10:30" <?php if ($employeeDetail->time_period_endw == "10:30") { ?>Selected <? } ?>>10:30</option>

                                                    <option value="11:00" <?php if ($employeeDetail->time_period_endw == "11:00") { ?>Selected <? } ?>>11:00</option>

                                                    <option value="11:30" <?php if ($employeeDetail->time_period_endw == "11:30") { ?>Selected <? } ?>>11:30</option>

                                                    <option value="12:00" <?php if ($employeeDetail->time_period_endw == "12:00") { ?>Selected <? } ?>>12:00</option>

                                                    <option value="12:30" <?php if ($employeeDetail->time_period_endw == "12:30") { ?>Selected <? } ?>>12:30</option>



                                                </select>

                                            </div>

                                            <div class="col-md-5">

                                                <ul class="chkboxtab" style="display: flex;flex-direction: row;list-style: none;" id="Daybox2">

                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Mon3" id="Mon3" value="1" {{$employeeDetail->Mon3 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Mon3" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Tue3" id="Tue3" value="1" {{$employeeDetail->Tue3 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Tue3" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Wed3" id="Wed3" value="1" {{$employeeDetail->Wed3 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Wed3" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Thu3" id="Thu3" value="1" {{$employeeDetail->Thu3 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Thu3" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Fri3" id="Fri3" value="1" {{$employeeDetail->Fri3 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Fri3" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Sat3" id="Sat3" value="1" {{$employeeDetail->Sat3 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Sat3" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Sun3" id="Sun3" value="1" {{$employeeDetail->Sun3 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Sun3" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                </ul>

                                            </div>

                                        </div>

                                        <div class="col-md-1" id="day3" style="margin-top:-26px;margin-left:425px;">

                                            <i class="fa fa-plus icon"></i>

                                        </div>



                                    </div>

                                    <script>

                                        $(document).ready(function() {

                                            $(document).on("click", "#day3 .icon", function() {

                                                $("#Dayboxw").show();

                                                $("#day3 .icon").hide();

                                            });

                                        });

                                    </script>

                                    

                                    <div class="col-lg-8 col-lg-offset-4 col-md-offset-3 col-md-8 ac" style="display:none;margin-top:10px;" id="Dayboxw">



                                        <div class="row appendclass">

                                            <div class="col-md-3">

                                                <!-- <input type="text" class="form-control txtOnly fsc-input" id="schedule_in_timeth" value="{{ $employeeDetail->time_period_startth }}" name='time_period_startth' placeholder="Time In"> -->

                                                <select name="time_period_startth" id="schedule_in_timeth" class=" form-control fsc-input">



                                                    <option value="01:00" <?php if ($employeeDetail->time_period_startth == "01:00") { ?>Selected <? } ?>>01:00</option>



                                                    <option value="01:30" <?php if ($employeeDetail->time_period_startth == "01:30") { ?>Selected <? } ?>>01:30</option>



                                                    <option value="02:00" <?php if ($employeeDetail->time_period_startth == "02:00") { ?>Selected <? } ?>>02:00</option>



                                                    <option value="02:30" <?php if ($employeeDetail->time_period_startth == "02:30") { ?>Selected <? } ?>>02:30</option>



                                                    <option value="03:00" <?php if ($employeeDetail->time_period_startth == "03:00") { ?>Selected <? } ?>>03:00</option>



                                                    <option value="03:30" <?php if ($employeeDetail->time_period_startth == "03:30") { ?>Selected <? } ?>>03:30</option>



                                                    <option value="04:00" <?php if ($employeeDetail->time_period_startth == "04:00") { ?>Selected <? } ?>>04:00</option>



                                                    <option value="04:30" <?php if ($employeeDetail->time_period_startth == "04:30") { ?>Selected <? } ?>>04:30</option>



                                                    <option value="05:00" <?php if ($employeeDetail->time_period_startth == "05:00") { ?>Selected <? } ?>>05:00</option>



                                                    <option value="05:30" <?php if ($employeeDetail->time_period_startth == "05:30") { ?>Selected <? } ?>>05:30</option>



                                                    <option value="06:00" <?php if ($employeeDetail->time_period_startth == "06:00") { ?>Selected <? } ?>>06:00</option>



                                                    <option value="06:30" <?php if ($employeeDetail->time_period_startth == "06:30") { ?>Selected <? } ?>>06:30</option>



                                                    <option value="07:00" <?php if ($employeeDetail->time_period_startth == "07:00") { ?>Selected <? } ?>>07:00</option>



                                                    <option value="07:30" <?php if ($employeeDetail->time_period_startth == "07:30") { ?>Selected <? } ?>>07:30</option>





                                                    <option value="08:00" <?php if ($employeeDetail->time_period_startth == "08:00") { ?>Selected <? } ?>>08:00</option>

                                                    <option value="08:30" <?php if ($employeeDetail->time_period_startth == "08:30") { ?>Selected <? } ?>>08:30</option>

                                                    <option value="09:00" <?php if ($employeeDetail->time_period_startth == "09:00") { ?>Selected <? } ?>>09:00</option>

                                                    <option value="09:30" <?php if ($employeeDetail->time_period_startth == "09:30") { ?>Selected <? } ?>>09:30</option>

                                                    <option value="10:00" <?php if ($employeeDetail->time_period_startth == "10:00") { ?>Selected <? } ?>>10:00</option>

                                                    <option value="10:30" <?php if ($employeeDetail->time_period_startth == "10:30") { ?>Selected <? } ?>>10:30</option>

                                                    <option value="11:00" <?php if ($employeeDetail->time_period_startth == "11:00") { ?>Selected <? } ?>>11:00</option>

                                                    <option value="11:30" <?php if ($employeeDetail->time_period_startth == "11:30") { ?>Selected <? } ?>>11:30</option>

                                                    <option value="12:00" <?php if ($employeeDetail->time_period_startth == "12:00") { ?>Selected <? } ?>>12:00</option>

                                                    <option value="12:30" <?php if ($employeeDetail->time_period_startth == "12:30") { ?>Selected <? } ?>>12:30</option>



                                                </select>

                                            </div>

                                            <div class="col-md-1">To</div>

                                            <div class="col-md-3">

                                                <!-- <input type="text" class="form-control txtOnly fsc-input" id="schedule_out_timeth" value="{{ $employeeDetail->time_period_endth }}" name='time_period_endth' placeholder="Time Out"> -->

                                                <select name="time_period_endth" id="schedule_out_timeth" class=" form-control fsc-input">



                                                    <option value="01:00" <?php if ($employeeDetail->time_period_endth == "01:00") { ?>Selected <? } ?>>01:00</option>



                                                    <option value="01:30" <?php if ($employeeDetail->time_period_endth == "01:30") { ?>Selected <? } ?>>01:30</option>



                                                    <option value="02:00" <?php if ($employeeDetail->time_period_endth == "02:00") { ?>Selected <? } ?>>02:00</option>



                                                    <option value="02:30" <?php if ($employeeDetail->time_period_endth == "02:30") { ?>Selected <? } ?>>02:30</option>



                                                    <option value="03:00" <?php if ($employeeDetail->time_period_endth == "03:00") { ?>Selected <? } ?>>03:00</option>



                                                    <option value="03:30" <?php if ($employeeDetail->time_period_endth == "03:30") { ?>Selected <? } ?>>03:30</option>



                                                    <option value="04:00" <?php if ($employeeDetail->time_period_endth == "04:00") { ?>Selected <? } ?>>04:00</option>



                                                    <option value="04:30" <?php if ($employeeDetail->time_period_endth == "04:30") { ?>Selected <? } ?>>04:30</option>



                                                    <option value="05:00" <?php if ($employeeDetail->time_period_endth == "05:00") { ?>Selected <? } ?>>05:00</option>



                                                    <option value="05:30" <?php if ($employeeDetail->time_period_endth == "05:30") { ?>Selected <? } ?>>05:30</option>



                                                    <option value="06:00" <?php if ($employeeDetail->time_period_endth == "06:00") { ?>Selected <? } ?>>06:00</option>



                                                    <option value="06:30" <?php if ($employeeDetail->time_period_endth == "06:30") { ?>Selected <? } ?>>06:30</option>



                                                    <option value="07:00" <?php if ($employeeDetail->time_period_endth == "07:00") { ?>Selected <? } ?>>07:00</option>



                                                    <option value="07:30" <?php if ($employeeDetail->time_period_endth == "07:30") { ?>Selected <? } ?>>07:30</option>



                                                    <option value="08:00" <?php if ($employeeDetail->time_period_endth == "08:00") { ?>Selected <? } ?>>08:00</option>



                                                    <option value="08:30" <?php if ($employeeDetail->time_period_endth == "08:30") { ?>Selected <? } ?>>08:30</option>

                                                    <option value="09:00" <?php if ($employeeDetail->time_period_endth == "09:00") { ?>Selected <? } ?>>09:00</option>

                                                    <option value="09:30" <?php if ($employeeDetail->time_period_endth == "09:30") { ?>Selected <? } ?>>09:30</option>

                                                    <option value="10:00" <?php if ($employeeDetail->time_period_endth == "10:00") { ?>Selected <? } ?>>10:00</option>

                                                    <option value="10:30" <?php if ($employeeDetail->time_period_endth == "10:30") { ?>Selected <? } ?>>10:30</option>

                                                    <option value="11:00" <?php if ($employeeDetail->time_period_endth == "11:00") { ?>Selected <? } ?>>11:00</option>

                                                    <option value="11:30" <?php if ($employeeDetail->time_period_endth == "11:30") { ?>Selected <? } ?>>11:30</option>

                                                    <option value="12:00" <?php if ($employeeDetail->time_period_endth == "12:00") { ?>Selected <? } ?>>12:00</option>

                                                    <option value="12:30" <?php if ($employeeDetail->time_period_endth == "12:30") { ?>Selected <? } ?>>12:30</option>



                                                </select>

                                            </div>

                                            <div class="col-md-5">

                                                <ul class="chkboxtab" style="display: flex;flex-direction: row;list-style: none;" id="Daybox2">

                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Mon4" id="Mon4" value="1" {{$employeeDetail->Mon4 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Mon4" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Tue4" id="Tue4" value="1" {{$employeeDetail->Tue4 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Tue4" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Wed4" id="Wed4" value="1" {{$employeeDetail->Wed4 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Wed4" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Thu4" id="Thu4" value="1" {{$employeeDetail->Thu4 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Thu4" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Fri4" id="Fri4" value="1" {{$employeeDetail->Fri4 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Fri4" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Sat4" id="Sat4" value="1" {{$employeeDetail->Sat4 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Sat4" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Sun4" id="Sun4" value="1" {{$employeeDetail->Sun4 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Sun4" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                </ul>

                                            </div>

                                        </div>

                                        <div class="col-md-1" id="day4" style="margin-top:-26px;margin-left:700px;">

                                            <i class="fa fa-plus icon"></i>

                                        </div>



                                    </div>

                                    <script>

                                        $(document).ready(function() {

                                            $(document).on("click", "#day4 .icon", function() {

                                                $("#Dayboxth").show();

                                                $("#day4 .icon").hide();

                                            });

                                        });

                                    </script>

                                    

                                    <div class="col-lg-8 col-lg-offset-4 col-md-offset-3 col-md-8 ac" style="display:none;margin-top:10px;" id="Dayboxth">



                                        <div class="row appendclass">

                                            <div class="col-md-3">

                                                <!-- <input type="text" class="form-control txtOnly fsc-input " id="schedule_in_timef" value="{{ $employeeDetail->time_period_startf }}" name='time_period_startf' placeholder="Time In"> -->

                                                <select name="time_period_startf" id="schedule_in_timef" class=" form-control fsc-input">



                                                    <option value="01:00" <?php if ($employeeDetail->time_period_startf == "01:00") { ?>Selected <? } ?>>01:00</option>



                                                    <option value="01:30" <?php if ($employeeDetail->time_period_startf == "01:30") { ?>Selected <? } ?>>01:30</option>



                                                    <option value="02:00" <?php if ($employeeDetail->time_period_startf == "02:00") { ?>Selected <? } ?>>02:00</option>



                                                    <option value="02:30" <?php if ($employeeDetail->time_period_startf == "02:30") { ?>Selected <? } ?>>02:30</option>



                                                    <option value="03:00" <?php if ($employeeDetail->time_period_startf == "03:00") { ?>Selected <? } ?>>03:00</option>



                                                    <option value="03:30" <?php if ($employeeDetail->time_period_startf == "03:30") { ?>Selected <? } ?>>03:30</option>



                                                    <option value="04:00" <?php if ($employeeDetail->time_period_startf == "04:00") { ?>Selected <? } ?>>04:00</option>



                                                    <option value="04:30" <?php if ($employeeDetail->time_period_startf == "04:30") { ?>Selected <? } ?>>04:30</option>



                                                    <option value="05:00" <?php if ($employeeDetail->time_period_startf == "05:00") { ?>Selected <? } ?>>05:00</option>



                                                    <option value="05:30" <?php if ($employeeDetail->time_period_startf == "05:30") { ?>Selected <? } ?>>05:30</option>



                                                    <option value="06:00" <?php if ($employeeDetail->time_period_startf == "06:00") { ?>Selected <? } ?>>06:00</option>



                                                    <option value="06:30" <?php if ($employeeDetail->time_period_startf == "06:30") { ?>Selected <? } ?>>06:30</option>



                                                    <option value="07:00" <?php if ($employeeDetail->time_period_startf == "07:00") { ?>Selected <? } ?>>07:00</option>



                                                    <option value="07:30" <?php if ($employeeDetail->time_period_startf == "07:30") { ?>Selected <? } ?>>07:30</option>





                                                    <option value="08:00" <?php if ($employeeDetail->time_period_startf == "08:00") { ?>Selected <? } ?>>08:00</option>

                                                    <option value="08:30" <?php if ($employeeDetail->time_period_startf == "08:30") { ?>Selected <? } ?>>08:30</option>

                                                    <option value="09:00" <?php if ($employeeDetail->time_period_startf == "09:00") { ?>Selected <? } ?>>09:00</option>

                                                    <option value="09:30" <?php if ($employeeDetail->time_period_startf == "09:30") { ?>Selected <? } ?>>09:30</option>

                                                    <option value="10:00" <?php if ($employeeDetail->time_period_startf == "10:00") { ?>Selected <? } ?>>10:00</option>

                                                    <option value="10:30" <?php if ($employeeDetail->time_period_startf == "10:30") { ?>Selected <? } ?>>10:30</option>

                                                    <option value="11:00" <?php if ($employeeDetail->time_period_startf == "11:00") { ?>Selected <? } ?>>11:00</option>

                                                    <option value="11:30" <?php if ($employeeDetail->time_period_startf == "11:30") { ?>Selected <? } ?>>11:30</option>

                                                    <option value="12:00" <?php if ($employeeDetail->time_period_startf == "12:00") { ?>Selected <? } ?>>12:00</option>

                                                    <option value="12:30" <?php if ($employeeDetail->time_period_startf == "12:30") { ?>Selected <? } ?>>12:30</option>



                                                </select>

                                            </div>

                                            <div class="col-md-1">To</div>

                                            <div class="col-md-3">

                                                <!-- <input type="text" class="form-control txtOnly fsc-input " id="schedule_out_timef" value="{{ $employeeDetail->time_period_endf }}" name='time_period_endf' placeholder="Time Out"> -->

                                                <select name="time_period_endf" id="schedule_out_timef" class=" form-control fsc-input">



                                                    <option value="01:00" <?php if ($employeeDetail->time_period_endf == "01:00") { ?>Selected <? } ?>>01:00</option>



                                                    <option value="01:30" <?php if ($employeeDetail->time_period_endf == "01:30") { ?>Selected <? } ?>>01:30</option>



                                                    <option value="02:00" <?php if ($employeeDetail->time_period_endf == "02:00") { ?>Selected <? } ?>>02:00</option>



                                                    <option value="02:30" <?php if ($employeeDetail->time_period_endf == "02:30") { ?>Selected <? } ?>>02:30</option>



                                                    <option value="03:00" <?php if ($employeeDetail->time_period_endf == "03:00") { ?>Selected <? } ?>>03:00</option>



                                                    <option value="03:30" <?php if ($employeeDetail->time_period_endf == "03:30") { ?>Selected <? } ?>>03:30</option>



                                                    <option value="04:00" <?php if ($employeeDetail->time_period_endf == "04:00") { ?>Selected <? } ?>>04:00</option>



                                                    <option value="04:30" <?php if ($employeeDetail->time_period_endf == "04:30") { ?>Selected <? } ?>>04:30</option>



                                                    <option value="05:00" <?php if ($employeeDetail->time_period_endf == "05:00") { ?>Selected <? } ?>>05:00</option>



                                                    <option value="05:30" <?php if ($employeeDetail->time_period_endf == "05:30") { ?>Selected <? } ?>>05:30</option>



                                                    <option value="06:00" <?php if ($employeeDetail->time_period_endf == "06:00") { ?>Selected <? } ?>>06:00</option>



                                                    <option value="06:30" <?php if ($employeeDetail->time_period_endf == "06:30") { ?>Selected <? } ?>>06:30</option>



                                                    <option value="07:00" <?php if ($employeeDetail->time_period_endf == "07:00") { ?>Selected <? } ?>>07:00</option>



                                                    <option value="07:30" <?php if ($employeeDetail->time_period_endf == "07:30") { ?>Selected <? } ?>>07:30</option>



                                                    <option value="08:00" <?php if ($employeeDetail->time_period_endf == "08:00") { ?>Selected <? } ?>>08:00</option>



                                                    <option value="08:30" <?php if ($employeeDetail->time_period_endf == "08:30") { ?>Selected <? } ?>>08:30</option>

                                                    <option value="09:00" <?php if ($employeeDetail->time_period_endf == "09:00") { ?>Selected <? } ?>>09:00</option>

                                                    <option value="09:30" <?php if ($employeeDetail->time_period_endf == "09:30") { ?>Selected <? } ?>>09:30</option>

                                                    <option value="10:00" <?php if ($employeeDetail->time_period_endf == "10:00") { ?>Selected <? } ?>>10:00</option>

                                                    <option value="10:30" <?php if ($employeeDetail->time_period_endf == "10:30") { ?>Selected <? } ?>>10:30</option>

                                                    <option value="11:00" <?php if ($employeeDetail->time_period_endf == "11:00") { ?>Selected <? } ?>>11:00</option>

                                                    <option value="11:30" <?php if ($employeeDetail->time_period_endf == "11:30") { ?>Selected <? } ?>>11:30</option>

                                                    <option value="12:00" <?php if ($employeeDetail->time_period_endf == "12:00") { ?>Selected <? } ?>>12:00</option>

                                                    <option value="12:30" <?php if ($employeeDetail->time_period_endf == "12:30") { ?>Selected <? } ?>>12:30</option>



                                                </select>

                                            </div>

                                            <div class="col-md-5">

                                                <ul class="chkboxtab" style="display: flex;flex-direction: row;list-style: none;" id="Daybox5">

                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Mon5" id="Mon5" value="1" {{$employeeDetail->Mon5 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Mon5" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Tue5" id="Tue5" value="1" {{$employeeDetail->Tue5 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Tue5" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Wed5" id="Wed5" value="1" {{$employeeDetail->Wed5 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Wed5" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Thu5" id="Thu5" value="1" {{$employeeDetail->Thu5 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Thu5" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Fri5" id="Fri5" value="1" {{$employeeDetail->Fri5 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Fri5" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Sat5" id="Sat5" value="1" {{$employeeDetail->Sat5 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Sat5" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Sun5" id="Sun5" value="1" {{$employeeDetail->Sun5 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Sun5" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                </ul>

                                            </div>

                                        </div>

                                        <div class="col-md-1" id="day5" style="margin-top:-26px;margin-left:1000px;">

                                            <i class="fa fa-plus icon"></i>

                                        </div>



                                    </div>

                                    <script>

                                        $(document).ready(function() {

                                            $(document).on("click", "#day5 .icon", function() {

                                                $("#Dayboxf").show();

                                                $("#day5 .icon").hide();

                                            });

                                        });

                                    </script>

                                    

                                    <div class="col-lg-8 col-lg-offset-4 col-md-offset-3 col-md-8 ac" style="display:none;margin-top:10px;" id="Dayboxf">



                                        <div class="row appendclass">

                                            <div class="col-md-3">

                                                <!-- <input type="text" class="form-control txtOnly fsc-input " id="schedule_in_times" value="{{ $employeeDetail->time_period_starts }}" name='time_period_starts' placeholder="Time In"> -->

                                                <select name="time_period_starts" id="schedule_in_times" class=" form-control fsc-input">



                                                    <option value="01:00" <?php if ($employeeDetail->time_period_starts == "01:00") { ?>Selected <? } ?>>01:00</option>



                                                    <option value="01:30" <?php if ($employeeDetail->time_period_starts == "01:30") { ?>Selected <? } ?>>01:30</option>



                                                    <option value="02:00" <?php if ($employeeDetail->time_period_starts == "02:00") { ?>Selected <? } ?>>02:00</option>



                                                    <option value="02:30" <?php if ($employeeDetail->time_period_starts == "02:30") { ?>Selected <? } ?>>02:30</option>



                                                    <option value="03:00" <?php if ($employeeDetail->time_period_starts == "03:00") { ?>Selected <? } ?>>03:00</option>



                                                    <option value="03:30" <?php if ($employeeDetail->time_period_starts == "03:30") { ?>Selected <? } ?>>03:30</option>



                                                    <option value="04:00" <?php if ($employeeDetail->time_period_starts == "04:00") { ?>Selected <? } ?>>04:00</option>



                                                    <option value="04:30" <?php if ($employeeDetail->time_period_starts == "04:30") { ?>Selected <? } ?>>04:30</option>



                                                    <option value="05:00" <?php if ($employeeDetail->time_period_starts == "05:00") { ?>Selected <? } ?>>05:00</option>



                                                    <option value="05:30" <?php if ($employeeDetail->time_period_starts == "05:30") { ?>Selected <? } ?>>05:30</option>



                                                    <option value="06:00" <?php if ($employeeDetail->time_period_starts == "06:00") { ?>Selected <? } ?>>06:00</option>



                                                    <option value="06:30" <?php if ($employeeDetail->time_period_starts == "06:30") { ?>Selected <? } ?>>06:30</option>



                                                    <option value="07:00" <?php if ($employeeDetail->time_period_starts == "07:00") { ?>Selected <? } ?>>07:00</option>



                                                    <option value="07:30" <?php if ($employeeDetail->time_period_starts == "07:30") { ?>Selected <? } ?>>07:30</option>





                                                    <option value="08:00" <?php if ($employeeDetail->time_period_starts == "08:00") { ?>Selected <? } ?>>08:00</option>

                                                    <option value="08:30" <?php if ($employeeDetail->time_period_starts == "08:30") { ?>Selected <? } ?>>08:30</option>

                                                    <option value="09:00" <?php if ($employeeDetail->time_period_starts == "09:00") { ?>Selected <? } ?>>09:00</option>

                                                    <option value="09:30" <?php if ($employeeDetail->time_period_starts == "09:30") { ?>Selected <? } ?>>09:30</option>

                                                    <option value="10:00" <?php if ($employeeDetail->time_period_starts == "10:00") { ?>Selected <? } ?>>10:00</option>

                                                    <option value="10:30" <?php if ($employeeDetail->time_period_starts == "10:30") { ?>Selected <? } ?>>10:30</option>

                                                    <option value="11:00" <?php if ($employeeDetail->time_period_starts == "11:00") { ?>Selected <? } ?>>11:00</option>

                                                    <option value="11:30" <?php if ($employeeDetail->time_period_starts == "11:30") { ?>Selected <? } ?>>11:30</option>

                                                    <option value="12:00" <?php if ($employeeDetail->time_period_starts == "12:00") { ?>Selected <? } ?>>12:00</option>

                                                    <option value="12:30" <?php if ($employeeDetail->time_period_starts == "12:30") { ?>Selected <? } ?>>12:30</option>



                                                </select>

                                            </div>

                                            <div class="col-md-1">To</div>

                                            <div class="col-md-3">

                                                <!-- <input type="text" class="form-control txtOnly fsc-input " id="schedule_out_times" value="{{ $employeeDetail->time_period_ends }}" name='time_period_ends' placeholder="Time Out"> -->

                                                <select name="time_period_ends" id="schedule_out_times" class=" form-control fsc-input">



                                                    <option value="01:00" <?php if ($employeeDetail->time_period_ends == "01:00") { ?>Selected <? } ?>>01:00</option>



                                                    <option value="01:30" <?php if ($employeeDetail->time_period_ends == "01:30") { ?>Selected <? } ?>>01:30</option>



                                                    <option value="02:00" <?php if ($employeeDetail->time_period_ends == "02:00") { ?>Selected <? } ?>>02:00</option>



                                                    <option value="02:30" <?php if ($employeeDetail->time_period_ends == "02:30") { ?>Selected <? } ?>>02:30</option>



                                                    <option value="03:00" <?php if ($employeeDetail->time_period_ends == "03:00") { ?>Selected <? } ?>>03:00</option>



                                                    <option value="03:30" <?php if ($employeeDetail->time_period_ends == "03:30") { ?>Selected <? } ?>>03:30</option>



                                                    <option value="04:00" <?php if ($employeeDetail->time_period_ends == "04:00") { ?>Selected <? } ?>>04:00</option>



                                                    <option value="04:30" <?php if ($employeeDetail->time_period_ends == "04:30") { ?>Selected <? } ?>>04:30</option>



                                                    <option value="05:00" <?php if ($employeeDetail->time_period_ends == "05:00") { ?>Selected <? } ?>>05:00</option>



                                                    <option value="05:30" <?php if ($employeeDetail->time_period_ends == "05:30") { ?>Selected <? } ?>>05:30</option>



                                                    <option value="06:00" <?php if ($employeeDetail->time_period_ends == "06:00") { ?>Selected <? } ?>>06:00</option>



                                                    <option value="06:30" <?php if ($employeeDetail->time_period_ends == "06:30") { ?>Selected <? } ?>>06:30</option>



                                                    <option value="07:00" <?php if ($employeeDetail->time_period_ends == "07:00") { ?>Selected <? } ?>>07:00</option>



                                                    <option value="07:30" <?php if ($employeeDetail->time_period_ends == "07:30") { ?>Selected <? } ?>>07:30</option>



                                                    <option value="08:00" <?php if ($employeeDetail->time_period_ends == "08:00") { ?>Selected <? } ?>>08:00</option>



                                                    <option value="08:30" <?php if ($employeeDetail->time_period_ends == "08:30") { ?>Selected <? } ?>>08:30</option>

                                                    <option value="09:00" <?php if ($employeeDetail->time_period_ends == "09:00") { ?>Selected <? } ?>>09:00</option>

                                                    <option value="09:30" <?php if ($employeeDetail->time_period_ends == "09:30") { ?>Selected <? } ?>>09:30</option>

                                                    <option value="10:00" <?php if ($employeeDetail->time_period_ends == "10:00") { ?>Selected <? } ?>>10:00</option>

                                                    <option value="10:30" <?php if ($employeeDetail->time_period_ends == "10:30") { ?>Selected <? } ?>>10:30</option>

                                                    <option value="11:00" <?php if ($employeeDetail->time_period_ends == "11:00") { ?>Selected <? } ?>>11:00</option>

                                                    <option value="11:30" <?php if ($employeeDetail->time_period_ends == "11:30") { ?>Selected <? } ?>>11:30</option>

                                                    <option value="12:00" <?php if ($employeeDetail->time_period_ends == "12:00") { ?>Selected <? } ?>>12:00</option>

                                                    <option value="12:30" <?php if ($employeeDetail->time_period_ends == "12:30") { ?>Selected <? } ?>>12:30</option>



                                                </select>

                                            </div>

                                            <div class="col-md-5">

                                                <ul class="chkboxtab" style="display: flex;flex-direction: row;list-style: none;" id="Daybox2">

                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Mon6" id="Mon6" value="1" {{$employeeDetail->Mon6 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Mon6" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Tue6" id="Tue6" value="1" {{$employeeDetail->Tue6 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Tue6" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Wed6" id="Wed6" value="1" {{$employeeDetail->Wed6 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Wed6" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Thu6" id="Thu6" value="1" {{$employeeDetail->Thu6 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Thu6" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Fri6" id="Fri6" value="1" {{$employeeDetail->Fri6 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Fri6" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Sat6" id="Sat6" value="1" {{$employeeDetail->Sat6 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Sat6" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Sun6" id="Sun6" value="1" {{$employeeDetail->Sun6 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Sun6" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                </ul>

                                            </div>

                                        </div>

                                        <div class="col-md-1" id="day6" style="margin-top:-26px;margin-left:1000px;">

                                            <i class="fa fa-plus icon"></i>

                                        </div>



                                    </div>

                                    <script>

                                        $(document).ready(function() {

                                            $(document).on("click", "#day6 .icon", function() {

                                                $("#Dayboxs").show();

                                                $("#day6 .icon").hide();

                                            });

                                        });

                                    </script>

                                    

                                    <div class="col-lg-8 col-lg-offset-4 col-md-offset-3 col-md-8 ac" style="display:none;margin-top:10px;" id="Dayboxs">



                                        <div class="row appendclass">

                                            <div class="col-md-3">

                                                <!-- <input type="text" class="form-control txtOnly fsc-input" id="schedule_in_timesu" value="{{ $employeeDetail->time_period_startsu }}" name='time_period_startsu' placeholder="Time In"> -->

                                                <select name="time_period_startsu" id="schedule_in_timesu" class=" form-control fsc-input">



                                                    <option value="01:00" <?php if ($employeeDetail->time_period_startsu == "01:00") { ?>Selected <? } ?>>01:00</option>



                                                    <option value="01:30" <?php if ($employeeDetail->time_period_startsu == "01:30") { ?>Selected <? } ?>>01:30</option>



                                                    <option value="02:00" <?php if ($employeeDetail->time_period_startsu == "02:00") { ?>Selected <? } ?>>02:00</option>



                                                    <option value="02:30" <?php if ($employeeDetail->time_period_startsu == "02:30") { ?>Selected <? } ?>>02:30</option>



                                                    <option value="03:00" <?php if ($employeeDetail->time_period_startsu == "03:00") { ?>Selected <? } ?>>03:00</option>



                                                    <option value="03:30" <?php if ($employeeDetail->time_period_startsu == "03:30") { ?>Selected <? } ?>>03:30</option>



                                                    <option value="04:00" <?php if ($employeeDetail->time_period_startsu == "04:00") { ?>Selected <? } ?>>04:00</option>



                                                    <option value="04:30" <?php if ($employeeDetail->time_period_startsu == "04:30") { ?>Selected <? } ?>>04:30</option>



                                                    <option value="05:00" <?php if ($employeeDetail->time_period_startsu == "05:00") { ?>Selected <? } ?>>05:00</option>



                                                    <option value="05:30" <?php if ($employeeDetail->time_period_startsu == "05:30") { ?>Selected <? } ?>>05:30</option>



                                                    <option value="06:00" <?php if ($employeeDetail->time_period_startsu == "06:00") { ?>Selected <? } ?>>06:00</option>



                                                    <option value="06:30" <?php if ($employeeDetail->time_period_startsu == "06:30") { ?>Selected <? } ?>>06:30</option>



                                                    <option value="07:00" <?php if ($employeeDetail->time_period_startsu == "07:00") { ?>Selected <? } ?>>07:00</option>



                                                    <option value="07:30" <?php if ($employeeDetail->time_period_startsu == "07:30") { ?>Selected <? } ?>>07:30</option>





                                                    <option value="08:00" <?php if ($employeeDetail->time_period_startsu == "08:00") { ?>Selected <? } ?>>08:00</option>

                                                    <option value="08:30" <?php if ($employeeDetail->time_period_startsu == "08:30") { ?>Selected <? } ?>>08:30</option>

                                                    <option value="09:00" <?php if ($employeeDetail->time_period_startsu == "09:00") { ?>Selected <? } ?>>09:00</option>

                                                    <option value="09:30" <?php if ($employeeDetail->time_period_startsu == "09:30") { ?>Selected <? } ?>>09:30</option>

                                                    <option value="10:00" <?php if ($employeeDetail->time_period_startsu == "10:00") { ?>Selected <? } ?>>10:00</option>

                                                    <option value="10:30" <?php if ($employeeDetail->time_period_startsu == "10:30") { ?>Selected <? } ?>>10:30</option>

                                                    <option value="11:00" <?php if ($employeeDetail->time_period_startsu == "11:00") { ?>Selected <? } ?>>11:00</option>

                                                    <option value="11:30" <?php if ($employeeDetail->time_period_startsu == "11:30") { ?>Selected <? } ?>>11:30</option>

                                                    <option value="12:00" <?php if ($employeeDetail->time_period_startsu == "12:00") { ?>Selected <? } ?>>12:00</option>

                                                    <option value="12:30" <?php if ($employeeDetail->time_period_startsu == "12:30") { ?>Selected <? } ?>>12:30</option>



                                                </select>

                                            </div>

                                            <div class="col-md-1">To</div>

                                            <div class="col-md-3">

                                                <!-- <input type="text" class="form-control txtOnly fsc-input" id="schedule_out_times" value="{{ $employeeDetail->time_period_endsu }}" name='time_period_endsu' placeholder="Time Out"> -->

                                                <select name="time_period_endsu" id="schedule_out_times" class=" form-control fsc-input">



                                                    <option value="01:00" <?php if ($employeeDetail->time_period_endsu == "01:00") { ?>Selected <? } ?>>01:00</option>



                                                    <option value="01:30" <?php if ($employeeDetail->time_period_endsu == "01:30") { ?>Selected <? } ?>>01:30</option>



                                                    <option value="02:00" <?php if ($employeeDetail->time_period_endsu == "02:00") { ?>Selected <? } ?>>02:00</option>



                                                    <option value="02:30" <?php if ($employeeDetail->time_period_endsu == "02:30") { ?>Selected <? } ?>>02:30</option>



                                                    <option value="03:00" <?php if ($employeeDetail->time_period_endsu == "03:00") { ?>Selected <? } ?>>03:00</option>



                                                    <option value="03:30" <?php if ($employeeDetail->time_period_endsu == "03:30") { ?>Selected <? } ?>>03:30</option>



                                                    <option value="04:00" <?php if ($employeeDetail->time_period_endsu == "04:00") { ?>Selected <? } ?>>04:00</option>



                                                    <option value="04:30" <?php if ($employeeDetail->time_period_endsu == "04:30") { ?>Selected <? } ?>>04:30</option>



                                                    <option value="05:00" <?php if ($employeeDetail->time_period_endsu == "05:00") { ?>Selected <? } ?>>05:00</option>



                                                    <option value="05:30" <?php if ($employeeDetail->time_period_endsu == "05:30") { ?>Selected <? } ?>>05:30</option>



                                                    <option value="06:00" <?php if ($employeeDetail->time_period_endsu == "06:00") { ?>Selected <? } ?>>06:00</option>



                                                    <option value="06:30" <?php if ($employeeDetail->time_period_endsu == "06:30") { ?>Selected <? } ?>>06:30</option>



                                                    <option value="07:00" <?php if ($employeeDetail->time_period_endsu == "07:00") { ?>Selected <? } ?>>07:00</option>



                                                    <option value="07:30" <?php if ($employeeDetail->time_period_endsu == "07:30") { ?>Selected <? } ?>>07:30</option>



                                                    <option value="08:00" <?php if ($employeeDetail->time_period_endsu == "08:00") { ?>Selected <? } ?>>08:00</option>



                                                    <option value="08:30" <?php if ($employeeDetail->time_period_endsu == "08:30") { ?>Selected <? } ?>>08:30</option>

                                                    <option value="09:00" <?php if ($employeeDetail->time_period_endsu == "09:00") { ?>Selected <? } ?>>09:00</option>

                                                    <option value="09:30" <?php if ($employeeDetail->time_period_endsu == "09:30") { ?>Selected <? } ?>>09:30</option>

                                                    <option value="10:00" <?php if ($employeeDetail->time_period_endsu == "10:00") { ?>Selected <? } ?>>10:00</option>

                                                    <option value="10:30" <?php if ($employeeDetail->time_period_endsu == "10:30") { ?>Selected <? } ?>>10:30</option>

                                                    <option value="11:00" <?php if ($employeeDetail->time_period_endsu == "11:00") { ?>Selected <? } ?>>11:00</option>

                                                    <option value="11:30" <?php if ($employeeDetail->time_period_endsu == "11:30") { ?>Selected <? } ?>>11:30</option>

                                                    <option value="12:00" <?php if ($employeeDetail->time_period_endsu == "12:00") { ?>Selected <? } ?>>12:00</option>

                                                    <option value="12:30" <?php if ($employeeDetail->time_period_endsu == "12:30") { ?>Selected <? } ?>>12:30</option>



                                                </select>

                                            </div>

                                            <div class="col-md-5">

                                                <ul class="chkboxtab" style="display: flex;flex-direction: row;list-style: none;" id="Daybox2">

                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Mon7" id="Mon7" value="1" {{$employeeDetail->Mon7 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Mon7" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Tue7" id="Tue7" value="1" {{$employeeDetail->Tue7 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Tue7" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Wed7" id="Wed7" value="1" {{$employeeDetail->Wed7 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Wed7" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Thu7" id="Thu7" value="1" {{$employeeDetail->Thu7 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Thu7" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Fri7" id="Fri7" value="1" {{$employeeDetail->Fri7 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Fri7" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Sat7" id="Sat7" value="1" {{$employeeDetail->Sat7 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Sat7" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Sun7" id="Sun7" value="1" {{$employeeDetail->Sun7 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Sun7" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                </ul>

                                            </div>

                                        </div>

                                        <div id="day7" class="col-md-1" style="margin-top:-26px;margin-left:1000px;">

                                            <i class="fa fa-plus icon"></i>

                                        </div>



                                    </div>

                                    <script>

                                        // Handle Monday checkboxes

                                        const checkboxesMon = document.querySelectorAll('input[name^="Mon"]');



                                        checkboxesMon.forEach(checkbox => {

                                            checkbox.addEventListener('change', function() {

                                                if (this.checked) {

                                                    // Uncheck other Monday checkboxes

                                                    checkboxesMon.forEach(cb => {

                                                        if (cb !== this) {

                                                            cb.checked = false;

                                                        }

                                                    });

                                                }

                                            });



                                            checkbox.addEventListener('click', function() {

                                                if (!this.checked) {

                                                    // Allow unchecking

                                                    return;

                                                }

                                                const checkedCountMon = Array.from(checkboxesMon).filter(cb => cb.checked).length;

                                                if (checkedCountMon > 1) {

                                                    alert('Only one day can be selected at a time.');

                                                    this.checked = false;

                                                }

                                            });

                                        });



                                        // Handle Tuesday checkboxes

                                        const checkboxesTue = document.querySelectorAll('input[name^="Tue"]');



                                        checkboxesTue.forEach(checkbox => {

                                            checkbox.addEventListener('change', function() {

                                                if (this.checked) {

                                                    // Uncheck other Tuesday checkboxes

                                                    checkboxesTue.forEach(cb => {

                                                        if (cb !== this) {

                                                            cb.checked = false;

                                                        }

                                                    });

                                                }

                                            });



                                            checkbox.addEventListener('click', function() {

                                                if (!this.checked) {

                                                    // Allow unchecking

                                                    return;

                                                }

                                                const checkedCountTue = Array.from(checkboxesTue).filter(cb => cb.checked).length;

                                                if (checkedCountTue > 1) {

                                                    alert('Only one day can be selected at a time.');

                                                    this.checked = false;

                                                }

                                            });

                                        });



                                        // Handle Wednesday checkboxes

                                        const checkboxesWed = document.querySelectorAll('input[name^="Wed"]');



                                        checkboxesWed.forEach(checkbox => {

                                            checkbox.addEventListener('change', function() {

                                                if (this.checked) {

                                                    // Uncheck other Wednesday checkboxes

                                                    checkboxesWed.forEach(cb => {

                                                        if (cb !== this) {

                                                            cb.checked = false;

                                                        }

                                                    });

                                                }

                                            });



                                            checkbox.addEventListener('click', function() {

                                                if (!this.checked) {

                                                    // Allow unchecking

                                                    return;

                                                }

                                                const checkedCountWed = Array.from(checkboxesWed).filter(cb => cb.checked).length;

                                                if (checkedCountWed > 1) {

                                                    alert('Only one day can be selected at a time.');

                                                    this.checked = false;

                                                }

                                            });

                                        });

                                        // Handle Thursday checkboxes

                                        const checkboxesThur = document.querySelectorAll('input[name^="Thu"]');



                                        checkboxesThur.forEach(checkbox => {

                                            checkbox.addEventListener('change', function() {

                                                if (this.checked) {

                                                    // Uncheck other Wednesday checkboxes

                                                    checkboxesThur.forEach(cb => {

                                                        if (cb !== this) {

                                                            cb.checked = false;

                                                        }

                                                    });

                                                }

                                            });



                                            checkbox.addEventListener('click', function() {

                                                if (!this.checked) {

                                                    // Allow unchecking

                                                    return;

                                                }

                                                const checkedCountThur = Array.from(checkboxesThur).filter(cb => cb.checked).length;

                                                if (checkedCountThur > 1) {

                                                    alert('Only one day can be selected at a time.');

                                                    this.checked = false;

                                                }

                                            });

                                        });

                                        // Handle Friday checkboxes

                                        const checkboxesFri = document.querySelectorAll('input[name^="Fri"]');



                                        checkboxesFri.forEach(checkbox => {

                                            checkbox.addEventListener('change', function() {

                                                if (this.checked) {

                                                    // Uncheck other Wednesday checkboxes

                                                    checkboxesFri.forEach(cb => {

                                                        if (cb !== this) {

                                                            cb.checked = false;

                                                        }

                                                    });

                                                }

                                            });



                                            checkbox.addEventListener('click', function() {

                                                if (!this.checked) {

                                                    // Allow unchecking

                                                    return;

                                                }

                                                const checkedCountFri = Array.from(checkboxesFri).filter(cb => cb.checked).length;

                                                if (checkedCountFri > 1) {

                                                    alert('Only one day can be selected at a time.');

                                                    this.checked = false;

                                                }

                                            });

                                        });

                                        // Handle Saturday checkboxes

                                        const checkboxesSat = document.querySelectorAll('input[name^="Sat"]');



                                        checkboxesSat.forEach(checkbox => {

                                            checkbox.addEventListener('change', function() {

                                                if (this.checked) {

                                                    // Uncheck other Wednesday checkboxes

                                                    checkboxesSat.forEach(cb => {

                                                        if (cb !== this) {

                                                            cb.checked = false;

                                                        }

                                                    });

                                                }

                                            });



                                            checkbox.addEventListener('click', function() {

                                                if (!this.checked) {

                                                    // Allow unchecking

                                                    return;

                                                }

                                                const checkedCountSat = Array.from(checkboxesSat).filter(cb => cb.checked).length;

                                                if (checkedCountSat > 1) {

                                                    alert('Only one day can be selected at a time.');

                                                    this.checked = false;

                                                }

                                            });

                                        });



                                        // Handle Saturday checkboxes

                                        const checkboxesSun = document.querySelectorAll('input[name^="Sun"]');



                                        checkboxesSun.forEach(checkbox => {

                                            checkbox.addEventListener('change', function() {

                                                if (this.checked) {

                                                    // Uncheck other Wednesday checkboxes

                                                    checkboxesSun.forEach(cb => {

                                                        if (cb !== this) {

                                                            cb.checked = false;

                                                        }

                                                    });

                                                }

                                            });



                                            checkbox.addEventListener('click', function() {

                                                if (!this.checked) {

                                                    // Allow unchecking

                                                    return;

                                                }

                                                const checkedCountSun = Array.from(checkboxesSun).filter(cb => cb.checked).length;

                                                if (checkedCountSun > 1) {

                                                    alert('Only one day can be selected at a time.');

                                                    this.checked = false;

                                                }

                                            });

                                        });

                                    </script>

                                    <script>

                                        // Function to check if any of the checkboxes from Monday to Sunday are checked for Dayboxs

                                        function checkIfAnyCheckedForDayboxs() {

                                            var checkboxes = document.querySelectorAll('[name^="Mon7"], [name^="Tue7"], [name^="Wed7"], [name^="Thu7"], [name^="Fri7"], [name^="Sat7"], [name^="Sun7"]');

                                            for (var i = 0; i < checkboxes.length; i++) {

                                                if (checkboxes[i].checked) {

                                                    // If any checkbox is checked, display the Dayboxs element

                                                    document.getElementById("Dayboxs").style.display = "block";

                                                    document.getElementById("day6").style.display = "none";

                                                    return; // Exit the function if any checkbox is checked

                                                }

                                            }

                                            // If no checkbox is checked, hide the Dayboxs element

                                            document.getElementById("Dayboxs").style.display = "none";

                                            document.getElementById("day6").style.display = "block";

                                        }



                                        // Call the function initially to check the state of the checkboxes for Dayboxs

                                        checkIfAnyCheckedForDayboxs();



                                        // Add event listeners to all relevant checkboxes to call the function when they change for Dayboxs

                                        var checkboxesDayboxs = document.querySelectorAll('[name^="Mon7"], [name^="Tue7"], [name^="Wed7"], [name^="Thu7"], [name^="Fri7"], [name^="Sat7"], [name^="Sun7"]');

                                        checkboxesDayboxs.forEach(function(checkbox) {

                                            checkbox.addEventListener('change', checkIfAnyCheckedForDayboxs);

                                        });



                                        // Function to check if any of the checkboxes from Monday to Sunday are checked for Dayboxm

                                        function checkIfAnyCheckedForDayboxm() {

                                            var checkboxes = document.querySelectorAll('[name^="Mon2"], [name^="Tue2"], [name^="Wed2"], [name^="Thu2"], [name^="Fri2"], [name^="Sat2"], [name^="Sun2"]');

                                            for (var i = 0; i < checkboxes.length; i++) {

                                                if (checkboxes[i].checked) {

                                                    // If any checkbox is checked, display the Dayboxm element

                                                    document.getElementById("Dayboxm").style.display = "block";

                                                    document.getElementById("day1").style.display = "none";



                                                    return; // Exit the function if any checkbox is checked

                                                }

                                            }

                                            // If no checkbox is checked, hide the Dayboxm element

                                            document.getElementById("Dayboxm").style.display = "none";

                                            document.getElementById("day1").style.display = "block";

                                        }



                                        // Call the function initially to check the state of the checkboxes for Dayboxm

                                        checkIfAnyCheckedForDayboxm();



                                        // Add event listeners to all relevant checkboxes to call the function when they change for Dayboxm

                                        var checkboxesDayboxm = document.querySelectorAll('[name^="Mon2"], [name^="Tue2"], [name^="Wed2"], [name^="Thu2"], [name^="Fri2"], [name^="Sat2"], [name^="Sun2"]');

                                        checkboxesDayboxm.forEach(function(checkbox) {

                                            checkbox.addEventListener('change', checkIfAnyCheckedForDayboxm);

                                        });



                                        // Function to check if any of the checkboxes from Monday to Sunday are checked for Dayboxt

                                        function checkIfAnyCheckedForDayboxt() {

                                            var checkboxes = document.querySelectorAll('[name^="Mon3"], [name^="Tue3"], [name^="Wed3"], [name^="Thu3"], [name^="Fri3"], [name^="Sat3"], [name^="Sun3"]');

                                            for (var i = 0; i < checkboxes.length; i++) {

                                                if (checkboxes[i].checked) {

                                                    // If any checkbox is checked, display the Dayboxm element

                                                    document.getElementById("Dayboxt").style.display = "block";

                                                    document.getElementById("day21").style.display = "none";

                                                    return; // Exit the function if any checkbox is checked

                                                }

                                            }

                                            // If no checkbox is checked, hide the Dayboxm element

                                            document.getElementById("Dayboxt").style.display = "none";

                                            document.getElementById("day21").style.display = "block";

                                        }



                                        // Call the function initially to check the state of the checkboxes for Dayboxm

                                        checkIfAnyCheckedForDayboxt();



                                        // Add event listeners to all relevant checkboxes to call the function when they change for Dayboxm

                                        var checkboxesDayboxt = document.querySelectorAll('[name^="Mon3"], [name^="Tue3"], [name^="Wed3"], [name^="Thu3"], [name^="Fri3"], [name^="Sat3"], [name^="Sun3"]');

                                        checkboxesDayboxt.forEach(function(checkbox) {

                                            checkbox.addEventListener('change', checkIfAnyCheckedForDayboxt);

                                        });





                                        // Function to check if any of the checkboxes from Monday to Sunday are checked for Dayboxw

                                        function checkIfAnyCheckedForDayboxw() {

                                            var checkboxes = document.querySelectorAll('[name^="Mon4"], [name^="Tue4"], [name^="Wed4"], [name^="Thu4"], [name^="Fri4"], [name^="Sat4"], [name^="Sun4"]');

                                            for (var i = 0; i < checkboxes.length; i++) {

                                                if (checkboxes[i].checked) {

                                                    // If any checkbox is checked, display the Dayboxm element

                                                    document.getElementById("Dayboxw").style.display = "block";

                                                    document.getElementById("day3").style.display = "none";

                                                    return; // Exit the function if any checkbox is checked

                                                }

                                            }

                                            // If no checkbox is checked, hide the Dayboxm element

                                            document.getElementById("Dayboxw").style.display = "none";

                                            document.getElementById("day3").style.display = "block";

                                        }



                                        // Call the function initially to check the state of the checkboxes for Dayboxm

                                        checkIfAnyCheckedForDayboxw();



                                        // Add event listeners to all relevant checkboxes to call the function when they change for Dayboxm

                                        var checkboxesDayboxw = document.querySelectorAll('[name^="Mon4"], [name^="Tue4"], [name^="Wed4"], [name^="Thu4"], [name^="Fri4"], [name^="Sat4"], [name^="Sun4"]');

                                        checkboxesDayboxw.forEach(function(checkbox) {

                                            checkbox.addEventListener('change', checkIfAnyCheckedForDayboxw);

                                        });



                                        // Function to check if any of the checkboxes from Monday to Sunday are checked for Dayboxth

                                        function checkIfAnyCheckedForDayboxth() {

                                            var checkboxes = document.querySelectorAll('[name^="Mon5"], [name^="Tue5"], [name^="Wed5"], [name^="Thu5"], [name^="Fri5"], [name^="Sat5"], [name^="Sun5"]');

                                            for (var i = 0; i < checkboxes.length; i++) {

                                                if (checkboxes[i].checked) {

                                                    // If any checkbox is checked, display the Dayboxm element

                                                    document.getElementById("Dayboxth").style.display = "block";

                                                    document.getElementById("day4").style.display = "none";

                                                    return; // Exit the function if any checkbox is checked

                                                }

                                            }

                                            // If no checkbox is checked, hide the Dayboxm element

                                            document.getElementById("Dayboxth").style.display = "none";

                                            document.getElementById("day4").style.display = "block";

                                        }



                                        // Call the function initially to check the state of the checkboxes for Dayboxm

                                        checkIfAnyCheckedForDayboxth();



                                        // Add event listeners to all relevant checkboxes to call the function when they change for Dayboxm

                                        var checkboxesDayboxth = document.querySelectorAll('[name^="Mon5"], [name^="Tue5"], [name^="Wed5"], [name^="Thu5"], [name^="Fri5"], [name^="Sat5"], [name^="Sun5"]');

                                        checkboxesDayboxth.forEach(function(checkbox) {

                                            checkbox.addEventListener('change', checkIfAnyCheckedForDayboxth);

                                        });





                                        // Function to check if any of the checkboxes from Monday to Sunday are checked for Dayboxf

                                        function checkIfAnyCheckedForDayboxf() {

                                            var checkboxes = document.querySelectorAll('[name^="Mon6"], [name^="Tue6"], [name^="Wed6"], [name^="Thu6"], [name^="Fri6"], [name^="Sat6"], [name^="Sun6"]');

                                            for (var i = 0; i < checkboxes.length; i++) {

                                                if (checkboxes[i].checked) {

                                                    // If any checkbox is checked, display the Dayboxm element

                                                    document.getElementById("Dayboxf").style.display = "block";

                                                    document.getElementById("day5").style.display = "none";

                                                    return; // Exit the function if any checkbox is checked

                                                }

                                            }

                                            // If no checkbox is checked, hide the Dayboxm element

                                            document.getElementById("Dayboxf").style.display = "none";

                                            document.getElementById("day5").style.display = "block";

                                        }



                                        // Call the function initially to check the state of the checkboxes for Dayboxm

                                        checkIfAnyCheckedForDayboxf();



                                        // Add event listeners to all relevant checkboxes to call the function when they change for Dayboxm

                                        var checkboxesDayboxf = document.querySelectorAll('[name^="Mon6"], [name^="Tue6"], [name^="Wed6"], [name^="Thu6"], [name^="Fri6"], [name^="Sat6"], [name^="Sun6"]');

                                        checkboxesDayboxf.forEach(function(checkbox) {

                                            checkbox.addEventListener('change', checkIfAnyCheckedForDayboxf);

                                        });

                                    </script>

                                    </br>

                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 autoUpdate">

                                        

                                    </div>

                                    @else

                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 autoUpdate" style="display: none;">

                                        <div class="row" style="margin-top: 10px;">

                                            <div class="col-md-3"><label class="perttl pull-right left_991">Time Period(USA time):</label>

                                            </div>

                                            <div class="col-md-3">

                                                <select name="time_period_start" id="time_period_start" class=" form-control fsc-input">



                                                    <option value="01:00" <?php if ($employeeDetail->time_period_start == "01:00") { ?>Selected <? } ?>>01:00</option>



                                                    <option value="01:30" <?php if ($employeeDetail->time_period_start == "01:30") { ?>Selected <? } ?>>01:30</option>



                                                    <option value="02:00" <?php if ($employeeDetail->time_period_start == "02:00") { ?>Selected <? } ?>>02:00</option>



                                                    <option value="02:30" <?php if ($employeeDetail->time_period_start == "02:30") { ?>Selected <? } ?>>02:30</option>



                                                    <option value="03:00" <?php if ($employeeDetail->time_period_start == "03:00") { ?>Selected <? } ?>>03:00</option>



                                                    <option value="03:30" <?php if ($employeeDetail->time_period_start == "03:30") { ?>Selected <? } ?>>03:30</option>



                                                    <option value="04:00" <?php if ($employeeDetail->time_period_start == "04:00") { ?>Selected <? } ?>>04:00</option>



                                                    <option value="04:30" <?php if ($employeeDetail->time_period_start == "04:30") { ?>Selected <? } ?>>04:30</option>



                                                    <option value="05:00" <?php if ($employeeDetail->time_period_start == "05:00") { ?>Selected <? } ?>>05:00</option>



                                                    <option value="05:30" <?php if ($employeeDetail->time_period_start == "05:30") { ?>Selected <? } ?>>05:30</option>



                                                    <option value="06:00" <?php if ($employeeDetail->time_period_start == "06:00") { ?>Selected <? } ?>>06:00</option>



                                                    <option value="06:30" <?php if ($employeeDetail->time_period_start == "06:30") { ?>Selected <? } ?>>06:30</option>



                                                    <option value="07:00" <?php if ($employeeDetail->time_period_start == "07:00") { ?>Selected <? } ?>>07:00</option>



                                                    <option value="07:30" <?php if ($employeeDetail->time_period_start == "07:30") { ?>Selected <? } ?>>07:30</option>



                                                    <option value="08:00" <?php if ($employeeDetail->time_period_start == "08:00") { ?>Selected <? } ?>>08:00</option>

                                                    <option value="08:30" <?php if ($employeeDetail->time_period_start == "08:30") { ?>Selected <? } ?>>08:30</option>

                                                    <option value="09:00" <?php if ($employeeDetail->time_period_start == "09:00") { ?>Selected <? } ?>>09:00</option>

                                                    <option value="09:30" <?php if ($employeeDetail->time_period_start == "09:30") { ?>Selected <? } ?>>09:30</option>

                                                    <option value="10:00" <?php if ($employeeDetail->time_period_start == "10:00") { ?>Selected <? } ?>>10:00</option>

                                                    <option value="10:30" <?php if ($employeeDetail->time_period_start == "10:30") { ?>Selected <? } ?>>10:30</option>

                                                    <option value="11:00" <?php if ($employeeDetail->time_period_start == "11:00") { ?>Selected <? } ?>>11:00</option>

                                                    <option value="11:30" <?php if ($employeeDetail->time_period_start == "11:30") { ?>Selected <? } ?>>11:30</option>

                                                    <option value="12:00" <?php if ($employeeDetail->time_period_start == "12:00") { ?>Selected <? } ?>>12:00</option>

                                                    <option value="12:30" <?php if ($employeeDetail->time_period_start == "12:30") { ?>Selected <? } ?>>12:30</option>



                                                </select>

                                            </div>

                                            <div class="col-md-1">To</div>

                                            <div class="col-md-3">

                                                <select name="time_period_end" id="time_period_end" class=" form-control fsc-input">



                                                    <option value="01:00" <?php if ($employeeDetail->time_period_end == "01:00") { ?>Selected <? } ?>>01:00</option>



                                                    <option value="01:30" <?php if ($employeeDetail->time_period_end == "01:30") { ?>Selected <? } ?>>01:30</option>



                                                    <option value="02:00" <?php if ($employeeDetail->time_period_end == "02:00") { ?>Selected <? } ?>>02:00</option>



                                                    <option value="02:30" <?php if ($employeeDetail->time_period_end == "02:30") { ?>Selected <? } ?>>02:30</option>



                                                    <option value="03:00" <?php if ($employeeDetail->time_period_end == "03:00") { ?>Selected <? } ?>>03:00</option>



                                                    <option value="03:30" <?php if ($employeeDetail->time_period_end == "03:30") { ?>Selected <? } ?>>03:30</option>



                                                    <option value="04:00" <?php if ($employeeDetail->time_period_end == "04:00") { ?>Selected <? } ?>>04:00</option>



                                                    <option value="04:30" <?php if ($employeeDetail->time_period_end == "04:30") { ?>Selected <? } ?>>04:30</option>



                                                    <option value="05:00" <?php if ($employeeDetail->time_period_end == "05:00") { ?>Selected <? } ?>>05:00</option>



                                                    <option value="05:30" <?php if ($employeeDetail->time_period_end == "05:30") { ?>Selected <? } ?>>05:30</option>



                                                    <option value="06:00" <?php if ($employeeDetail->time_period_end == "06:00") { ?>Selected <? } ?>>06:00</option>



                                                    <option value="06:30" <?php if ($employeeDetail->time_period_end == "06:30") { ?>Selected <? } ?>>06:30</option>



                                                    <option value="07:00" <?php if ($employeeDetail->time_time_period_endperiod_start == "07:00") { ?>Selected <? } ?>>07:00</option>



                                                    <option value="07:30" <?php if ($employeeDetail->time_period_end == "07:30") { ?>Selected <? } ?>>07:30</option>



                                                    <option value="08:00" <?php if ($employeeDetail->time_period_end == "08:00") { ?>Selected <? } ?>>08:00</option>

                                                    <option value="08:30" <?php if ($employeeDetail->time_period_end == "08:30") { ?>Selected <? } ?>>08:30</option>

                                                    <option value="09:00" <?php if ($employeeDetail->time_period_end == "09:00") { ?>Selected <? } ?>>09:00</option>

                                                    <option value="09:30" <?php if ($employeeDetail->time_period_end == "09:30") { ?>Selected <? } ?>>09:30</option>

                                                    <option value="10:00" <?php if ($employeeDetail->time_period_end == "10:00") { ?>Selected <? } ?>>10:00</option>

                                                    <option value="10:30" <?php if ($employeeDetail->time_period_end == "10:30") { ?>Selected <? } ?>>10:30</option>

                                                    <option value="11:00" <?php if ($employeeDetail->time_period_end == "11:00") { ?>Selected <? } ?>>11:00</option>

                                                    <option value="11:30" <?php if ($employeeDetail->time_period_end == "11:30") { ?>Selected <? } ?>>11:30</option>

                                                    <option value="12:00" <?php if ($employeeDetail->time_period_end == "12:00") { ?>Selected <? } ?>>12:00</option>

                                                    <option value="12:30" <?php if ($employeeDetail->time_period_end == "12:30") { ?>Selected <? } ?>>12:30</option>



                                                </select>

                                            </div>

                                        </div>

                                    </div>

                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 autoUpdate" style="display: none;">

                                        <div class="row" style="margin-top: 10px;">



                                            <div class="col-md-3"><label class="perttl pull-right left_991">Work day :</label>

                                            </div>



                                            <div class="col-md-9">







                                                <ul class="chkboxtab" style="display: flex;flex-direction: row;list-style: none;">



                                                    <li style="padding-right: 10px;">



                                                        <input type="checkbox" name="Monday" id="Monday" value="1" {{$employeeDetail->Monday === 1 ? 'checked' : ''}} class="check">



                                                        <label for="Monday" class="chklabel">Monday</label>







                                                    </li>

                                                    <li style="padding-right: 10px;">







                                                        <input type="checkbox" name="Tuesday" id="Tuesday" {{$employeeDetail->tuesday === 1 ? 'checked' : ''}} value="1" class="check">



                                                        <label for="Tuesday" class="chklabel">Tuesday</label>







                                                    </li>

                                                    <li style="padding-right: 10px;">







                                                        <input type="checkbox" name="Wednesday" id="Wednesday" {{$employeeDetail->wednesday === 1 ? 'checked' : ''}} value="1" class="check">



                                                        <label for="Wednesday" class="chklabel">Wednesday</label>







                                                    </li>

                                                    <li style="padding-right: 10px;">







                                                        <input type="checkbox" name="Thursday" id="Thursday" value="1" {{$employeeDetail->thursday === 1 ? 'checked' : ''}} class="check">



                                                        <label for="Thursday" class="chklabel">Thursday</label>







                                                    </li>

                                                    <li style="padding-right: 10px;">







                                                        <input type="checkbox" name="Friday" id="Friday" {{$employeeDetail->friday === 1 ? 'checked' : ''}} value="1" class="check">



                                                        <label for="Friday" class="chklabel">Friday</label>







                                                    </li>

                                                    <li style="padding-right: 10px;">







                                                        <input type="checkbox" name="Saturday" id="Saturday" {{$employeeDetail->saturday === 1 ? 'checked' : ''}} value="1" class="check">



                                                        <label for="Saturday" class="chklabel">Saturday</label>







                                                    </li>

                                                    <li style="padding-right: 10px;">







                                                        <input type="checkbox" name="Sunday" id="Sunday" {{$employeeDetail->sunday === 1 ? 'checked' : ''}} value="1" class="check">



                                                        <label for="Sunday" class="chklabel">Sunday</label>







                                                    </li>







                                                </ul>







                                            </div>







                                        </div>

                                    </div>

                                    @endif



                                    @else

                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                                        <div class="row Real-Work" style="margin-top: 4px; margin-bottom: 10px;">

                                            <div class="col-md-3"><label class="perttl pull-right left_991">Real Work Time</label>

                                            </div>

                                            <div class="col-md-1">







                                                <select name="real_work_time" id="real_work_time" class=" form-control fsc-input" style="padding: 0 !important;width: 76px;">



                                                    <option value="01:00" <?php if ($employeeDetail->real_work_time == "01:00") { ?>Selected <? } ?>>01:00</option>



                                                    <option value="01:30" <?php if ($employeeDetail->real_work_time == "01:30") { ?>Selected <? } ?>>01:30</option>



                                                    <option value="02:00" <?php if ($employeeDetail->real_work_time == "02:00") { ?>Selected <? } ?>>02:00</option>



                                                    <option value="02:30" <?php if ($employeeDetail->real_work_time == "02:30") { ?>Selected <? } ?>>02:30</option>



                                                    <option value="03:00" <?php if ($employeeDetail->real_work_time == "03:00") { ?>Selected <? } ?>>03:00</option>



                                                    <option value="03:30" <?php if ($employeeDetail->real_work_time == "03:30") { ?>Selected <? } ?>>03:30</option>



                                                    <option value="04:00" <?php if ($employeeDetail->real_work_time == "04:00") { ?>Selected <? } ?>>04:00</option>



                                                    <option value="04:30" <?php if ($employeeDetail->real_work_time == "04:30") { ?>Selected <? } ?>>04:30</option>



                                                    <option value="05:00" <?php if ($employeeDetail->real_work_time == "05:00") { ?>Selected <? } ?>>05:00</option>



                                                    <option value="05:30" <?php if ($employeeDetail->real_work_time == "05:30") { ?>Selected <? } ?>>05:30</option>



                                                    <option value="06:00" <?php if ($employeeDetail->real_work_time == "06:00") { ?>Selected <? } ?>>06:00</option>



                                                    <option value="06:30" <?php if ($employeeDetail->real_work_time == "06:30") { ?>Selected <? } ?>>06:30</option>



                                                    <option value="07:00" <?php if ($employeeDetail->real_work_time == "07:00") { ?>Selected <? } ?>>07:00</option>



                                                    <option value="07:30" <?php if ($employeeDetail->real_work_time == "07:30") { ?>Selected <? } ?>>07:30</option>



                                                    <option value="08:00" <?php if ($employeeDetail->real_work_time == "08:00") { ?>Selected <? } ?>>08:00</option>



                                                </select>







                                            </div>



                                        </div>



                                    </div>

                                    <div class="form-group" id="">

                                        <label class="control-label col-md-3 " style="margin-top: 0px;margin-left: 1px;">Work Without Schedule :</label>



                                        <div class="col-lg-6 col-md-8 ac">

                                            <div class="row">

                                                <div class="col-md-5">

                                                    @if ($employeeDetail->types == '1')



                                                    <input type="checkbox" id="vehicle3" name="emptypes" value="1" checked>

                                                    @else

                                                    <input type="checkbox" id="vehicle3" name="emptypes" value="1">

                                                    @endif

                                                    <label for="vehicle3"> </label>

                                                </div>

                                                <div class="col-md-1">



                                                </div>

                                                <div class="col-md-3">





                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top: 10px;">

                                    </div>





                                    <label class="control-label col-md-3 time-lable " style="margin-top:0px;">Time Period(USA time):</label>

                                    <div class="col-lg-8 col-md-8 ac" style="margin-left:410px;margin-top:-20px;" id="Daybox1">



                                        <div class="row appendclass">

                                            <div class="col-md-3">

                                                <!-- <input type="text" class="form-control txtOnly fsc-input timepicker" id="schedule_in_timem" value="{{ $employeeDetail->time_period_startm }}" name='time_period_startm' placeholder="Time In"> -->

                                                <select name="time_period_startm" id="schedule_in_timem" class=" form-control fsc-input" >



                                                    <option value="01:00" <?php if ($employeeDetail->time_period_startm == "01:00") { ?>Selected <? } ?>>01:00</option>



                                                    <option value="01:30" <?php if ($employeeDetail->time_period_startm == "01:30") { ?>Selected <? } ?>>01:30</option>



                                                    <option value="02:00" <?php if ($employeeDetail->time_period_startm == "02:00") { ?>Selected <? } ?>>02:00</option>



                                                    <option value="02:30" <?php if ($employeeDetail->time_period_startm == "02:30") { ?>Selected <? } ?>>02:30</option>



                                                    <option value="03:00" <?php if ($employeeDetail->time_period_startm == "03:00") { ?>Selected <? } ?>>03:00</option>



                                                    <option value="03:30" <?php if ($employeeDetail->time_period_startm == "03:30") { ?>Selected <? } ?>>03:30</option>



                                                    <option value="04:00" <?php if ($employeeDetail->time_period_startm == "04:00") { ?>Selected <? } ?>>04:00</option>



                                                    <option value="04:30" <?php if ($employeeDetail->time_period_startm == "04:30") { ?>Selected <? } ?>>04:30</option>



                                                    <option value="05:00" <?php if ($employeeDetail->time_period_startm == "05:00") { ?>Selected <? } ?>>05:00</option>



                                                    <option value="05:30" <?php if ($employeeDetail->time_period_startm == "05:30") { ?>Selected <? } ?>>05:30</option>



                                                    <option value="06:00" <?php if ($employeeDetail->time_period_startm == "06:00") { ?>Selected <? } ?>>06:00</option>



                                                    <option value="06:30" <?php if ($employeeDetail->time_period_startm == "06:30") { ?>Selected <? } ?>>06:30</option>



                                                    <option value="07:00" <?php if ($employeeDetail->time_period_startm == "07:00") { ?>Selected <? } ?>>07:00</option>



                                                    <option value="07:30" <?php if ($employeeDetail->time_period_startm == "07:30") { ?>Selected <? } ?>>07:30</option>





                                                    <option value="08:00" <?php if ($employeeDetail->time_period_startm == "08:00") { ?>Selected <? } ?>>08:00</option>

                                                    <option value="08:30" <?php if ($employeeDetail->time_period_startm == "08:30") { ?>Selected <? } ?>>08:30</option>

                                                    <option value="09:00" <?php if ($employeeDetail->time_period_startm == "09:00") { ?>Selected <? } ?>>09:00</option>

                                                    <option value="09:30" <?php if ($employeeDetail->time_period_startm == "09:30") { ?>Selected <? } ?>>09:30</option>

                                                    <option value="10:00" <?php if ($employeeDetail->time_period_startm == "10:00") { ?>Selected <? } ?>>10:00</option>

                                                    <option value="10:30" <?php if ($employeeDetail->time_period_startm == "10:30") { ?>Selected <? } ?>>10:30</option>

                                                    <option value="11:00" <?php if ($employeeDetail->time_period_startm == "11:00") { ?>Selected <? } ?>>11:00</option>

                                                    <option value="11:30" <?php if ($employeeDetail->time_period_startm == "11:30") { ?>Selected <? } ?>>11:30</option>

                                                    <option value="12:00" <?php if ($employeeDetail->time_period_startm == "12:00") { ?>Selected <? } ?>>12:00</option>

                                                    <option value="12:30" <?php if ($employeeDetail->time_period_startm == "12:30") { ?>Selected <? } ?>>12:30</option>



                                                </select>



                                            </div>

                                            <div class="col-md-1">To</div>

                                            <div class="col-md-3">

                                                <!-- <input type="text" class="form-control txtOnly fsc-input timepicker" id="schedule_out_timem" value="{{ $employeeDetail->time_period_endm }}" name='time_period_endm' placeholder="Time Out"> -->

                                                <select name="time_period_endm" id="schedule_out_timem" class=" form-control fsc-input">



                                                    <option value="01:00" <?php if ($employeeDetail->time_period_endm == "01:00") { ?>Selected <? } ?>>01:00</option>



                                                    <option value="01:30" <?php if ($employeeDetail->time_period_endm == "01:30") { ?>Selected <? } ?>>01:30</option>



                                                    <option value="02:00" <?php if ($employeeDetail->time_period_endm == "02:00") { ?>Selected <? } ?>>02:00</option>



                                                    <option value="02:30" <?php if ($employeeDetail->time_period_endm == "02:30") { ?>Selected <? } ?>>02:30</option>



                                                    <option value="03:00" <?php if ($employeeDetail->time_period_endm == "03:00") { ?>Selected <? } ?>>03:00</option>



                                                    <option value="03:30" <?php if ($employeeDetail->time_period_endm == "03:30") { ?>Selected <? } ?>>03:30</option>



                                                    <option value="04:00" <?php if ($employeeDetail->time_period_endm == "04:00") { ?>Selected <? } ?>>04:00</option>



                                                    <option value="04:30" <?php if ($employeeDetail->time_period_endm == "04:30") { ?>Selected <? } ?>>04:30</option>



                                                    <option value="05:00" <?php if ($employeeDetail->time_period_endm == "05:00") { ?>Selected <? } ?>>05:00</option>



                                                    <option value="05:30" <?php if ($employeeDetail->time_period_endm == "05:30") { ?>Selected <? } ?>>05:30</option>



                                                    <option value="06:00" <?php if ($employeeDetail->time_period_endm == "06:00") { ?>Selected <? } ?>>06:00</option>



                                                    <option value="06:30" <?php if ($employeeDetail->time_period_endm == "06:30") { ?>Selected <? } ?>>06:30</option>



                                                    <option value="07:00" <?php if ($employeeDetail->time_time_period_endmperiod_start == "07:00") { ?>Selected <? } ?>>07:00</option>



                                                    <option value="07:30" <?php if ($employeeDetail->time_period_endm == "07:30") { ?>Selected <? } ?>>07:30</option>



                                                    <option value="08:00" <?php if ($employeeDetail->time_period_endm == "08:00") { ?>Selected <? } ?>>08:00</option>



                                                    <option value="08:30" <?php if ($employeeDetail->time_period_endm == "08:30") { ?>Selected <? } ?>>08:30</option>

                                                    <option value="09:00" <?php if ($employeeDetail->time_period_endm == "09:00") { ?>Selected <? } ?>>09:00</option>

                                                    <option value="09:30" <?php if ($employeeDetail->time_period_endm == "09:30") { ?>Selected <? } ?>>09:30</option>

                                                    <option value="10:00" <?php if ($employeeDetail->time_period_endm == "10:00") { ?>Selected <? } ?>>10:00</option>

                                                    <option value="10:30" <?php if ($employeeDetail->time_period_endm == "10:30") { ?>Selected <? } ?>>10:30</option>

                                                    <option value="11:00" <?php if ($employeeDetail->time_period_endm == "11:00") { ?>Selected <? } ?>>11:00</option>

                                                    <option value="11:30" <?php if ($employeeDetail->time_period_endm == "11:30") { ?>Selected <? } ?>>11:30</option>

                                                    <option value="12:00" <?php if ($employeeDetail->time_period_endm == "12:00") { ?>Selected <? } ?>>12:00</option>

                                                    <option value="12:30" <?php if ($employeeDetail->time_period_endm == "12:30") { ?>Selected <? } ?>>12:30</option>



                                                </select>



                                            </div>

                                            <div class="col-md-5">

                                                <ul class="chkboxtab" style="display: flex;flex-direction: row;list-style: none;" id="Daybox2">

                                                    <li style="padding-right: 10px;">

                                                        <label class="chklabel">M</label>

                                                        <input type="checkbox" name="Mon" id="Mon" value="1" {{$employeeDetail->Mon === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Mon" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <label class="chklabel">T</label>

                                                        <input type="checkbox" name="Tue" id="Tue" value="1" {{$employeeDetail->Tue === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Tue" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <label class="chklabel">W</label>

                                                        <input type="checkbox" name="Wed" id="Wed" value="1" {{$employeeDetail->Wed === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Wed" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <label class="chklabel">T</label>

                                                        <input type="checkbox" name="Thu" id="Thu" value="1" {{$employeeDetail->Thu === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Thu" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <label class="chklabel">F</label>

                                                        <input type="checkbox" name="Fri" id="Fri" value="1" {{$employeeDetail->Fri === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Fri" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <label class="chklabel">S</label>

                                                        <input type="checkbox" name="Sat" id="Sat" value="1" {{$employeeDetail->Sat === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Sat" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <label class="chklabel">S</label>

                                                        <input type="checkbox" name="Sun" id="Sun" value="1" {{$employeeDetail->Sun === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Sun" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                </ul>

                                            </div>

                                        </div>

                                        <div class="col-md-1" id="day1" style="margin-top:-26px;margin-left:425px;">

                                            <i class="fa fa-plus icon"></i>

                                        </div>



                                    </div>



                                    <script>

                                        $(document).ready(function() {

                                            $(document).on("click", "#day1 .icon", function() {

                                                $("#Dayboxm").show();

                                                $("#day1 .icon").hide();

                                            });







                                        });

                                    </script>

                                    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-timepicker/1.13.18/jquery.timepicker.min.css">

                                    <script src="https://cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.js"></script>

                                      <label class="control-label col-md-3 time-lable " style="margin-top:0px;"></label>                           

                                    <div class="col-lg-8 col-md-8 ac"  style="" id="Dayboxm">



                                        <div class="row appendclass">

                                            <div class="col-md-3">

                                                <!-- <input type="text" class="form-control txtOnly fsc-input" id="schedule_in_timet" value="{{ $employeeDetail->time_period_startt }}" name='time_period_startt' placeholder="Time In"> -->

                                                <select name="time_period_startt" id="schedule_in_timet" class=" form-control fsc-input">



                                                    <option value="01:00" <?php if ($employeeDetail->time_period_startt == "01:00") { ?>Selected <? } ?>>01:00</option>



                                                    <option value="01:30" <?php if ($employeeDetail->time_period_startt == "01:30") { ?>Selected <? } ?>>01:30</option>



                                                    <option value="02:00" <?php if ($employeeDetail->time_period_startt == "02:00") { ?>Selected <? } ?>>02:00</option>



                                                    <option value="02:30" <?php if ($employeeDetail->time_period_startt == "02:30") { ?>Selected <? } ?>>02:30</option>



                                                    <option value="03:00" <?php if ($employeeDetail->time_period_startt == "03:00") { ?>Selected <? } ?>>03:00</option>



                                                    <option value="03:30" <?php if ($employeeDetail->time_period_startt == "03:30") { ?>Selected <? } ?>>03:30</option>



                                                    <option value="04:00" <?php if ($employeeDetail->time_period_startt == "04:00") { ?>Selected <? } ?>>04:00</option>



                                                    <option value="04:30" <?php if ($employeeDetail->time_period_startt == "04:30") { ?>Selected <? } ?>>04:30</option>



                                                    <option value="05:00" <?php if ($employeeDetail->time_period_startt == "05:00") { ?>Selected <? } ?>>05:00</option>



                                                    <option value="05:30" <?php if ($employeeDetail->time_period_startt == "05:30") { ?>Selected <? } ?>>05:30</option>



                                                    <option value="06:00" <?php if ($employeeDetail->time_period_startt == "06:00") { ?>Selected <? } ?>>06:00</option>



                                                    <option value="06:30" <?php if ($employeeDetail->time_period_startt == "06:30") { ?>Selected <? } ?>>06:30</option>



                                                    <option value="07:00" <?php if ($employeeDetail->time_period_startt == "07:00") { ?>Selected <? } ?>>07:00</option>



                                                    <option value="07:30" <?php if ($employeeDetail->time_period_startt == "07:30") { ?>Selected <? } ?>>07:30</option>





                                                    <option value="08:00" <?php if ($employeeDetail->time_period_startt == "08:00") { ?>Selected <? } ?>>08:00</option>

                                                    <option value="08:30" <?php if ($employeeDetail->time_period_startt == "08:30") { ?>Selected <? } ?>>08:30</option>

                                                    <option value="09:00" <?php if ($employeeDetail->time_period_startt == "09:00") { ?>Selected <? } ?>>09:00</option>

                                                    <option value="09:30" <?php if ($employeeDetail->time_period_startt == "09:30") { ?>Selected <? } ?>>09:30</option>

                                                    <option value="10:00" <?php if ($employeeDetail->time_period_startt == "10:00") { ?>Selected <? } ?>>10:00</option>

                                                    <option value="10:30" <?php if ($employeeDetail->time_period_startt == "10:30") { ?>Selected <? } ?>>10:30</option>

                                                    <option value="11:00" <?php if ($employeeDetail->time_period_startt == "11:00") { ?>Selected <? } ?>>11:00</option>

                                                    <option value="11:30" <?php if ($employeeDetail->time_period_startt == "11:30") { ?>Selected <? } ?>>11:30</option>

                                                    <option value="12:00" <?php if ($employeeDetail->time_period_startt == "12:00") { ?>Selected <? } ?>>12:00</option>

                                                    <option value="12:30" <?php if ($employeeDetail->time_period_startt == "12:30") { ?>Selected <? } ?>>12:30</option>



                                                </select>

                                            </div>

                                            <div class="col-md-1">To</div>

                                            <div class="col-md-3">

                                                <!-- <input type="text" class="form-control txtOnly fsc-input" id="schedule_out_timet" value="{{ $employeeDetail->time_period_endt }}" name='time_period_endt' placeholder="Time Out"> -->

                                                <select name="time_period_endt" id="schedule_out_timet" class=" form-control fsc-input">



                                                    <option value="01:00" <?php if ($employeeDetail->time_period_endt == "01:00") { ?>Selected <? } ?>>01:00</option>



                                                    <option value="01:30" <?php if ($employeeDetail->time_period_endt == "01:30") { ?>Selected <? } ?>>01:30</option>



                                                    <option value="02:00" <?php if ($employeeDetail->time_period_endt == "02:00") { ?>Selected <? } ?>>02:00</option>



                                                    <option value="02:30" <?php if ($employeeDetail->time_period_endt == "02:30") { ?>Selected <? } ?>>02:30</option>



                                                    <option value="03:00" <?php if ($employeeDetail->time_period_endt == "03:00") { ?>Selected <? } ?>>03:00</option>



                                                    <option value="03:30" <?php if ($employeeDetail->time_period_endt == "03:30") { ?>Selected <? } ?>>03:30</option>



                                                    <option value="04:00" <?php if ($employeeDetail->time_period_endt == "04:00") { ?>Selected <? } ?>>04:00</option>



                                                    <option value="04:30" <?php if ($employeeDetail->time_period_endt == "04:30") { ?>Selected <? } ?>>04:30</option>



                                                    <option value="05:00" <?php if ($employeeDetail->time_period_endt == "05:00") { ?>Selected <? } ?>>05:00</option>



                                                    <option value="05:30" <?php if ($employeeDetail->time_period_endt == "05:30") { ?>Selected <? } ?>>05:30</option>



                                                    <option value="06:00" <?php if ($employeeDetail->time_period_endt == "06:00") { ?>Selected <? } ?>>06:00</option>



                                                    <option value="06:30" <?php if ($employeeDetail->time_period_endt == "06:30") { ?>Selected <? } ?>>06:30</option>



                                                    <option value="07:00" <?php if ($employeeDetail->time_period_endt == "07:00") { ?>Selected <? } ?>>07:00</option>



                                                    <option value="07:30" <?php if ($employeeDetail->time_period_endt == "07:30") { ?>Selected <? } ?>>07:30</option>



                                                    <option value="08:00" <?php if ($employeeDetail->time_period_endt == "08:00") { ?>Selected <? } ?>>08:00</option>



                                                    <option value="08:30" <?php if ($employeeDetail->time_period_endt == "08:30") { ?>Selected <? } ?>>08:30</option>

                                                    <option value="09:00" <?php if ($employeeDetail->time_period_endt == "09:00") { ?>Selected <? } ?>>09:00</option>

                                                    <option value="09:30" <?php if ($employeeDetail->time_period_endt == "09:30") { ?>Selected <? } ?>>09:30</option>

                                                    <option value="10:00" <?php if ($employeeDetail->time_period_endt == "10:00") { ?>Selected <? } ?>>10:00</option>

                                                    <option value="10:30" <?php if ($employeeDetail->time_period_endt == "10:30") { ?>Selected <? } ?>>10:30</option>

                                                    <option value="11:00" <?php if ($employeeDetail->time_period_endt == "11:00") { ?>Selected <? } ?>>11:00</option>

                                                    <option value="11:30" <?php if ($employeeDetail->time_period_endt == "11:30") { ?>Selected <? } ?>>11:30</option>

                                                    <option value="12:00" <?php if ($employeeDetail->time_period_endt == "12:00") { ?>Selected <? } ?>>12:00</option>

                                                    <option value="12:30" <?php if ($employeeDetail->time_period_endt == "12:30") { ?>Selected <? } ?>>12:30</option>



                                                </select>

                                            </div>

                                            <div class="col-md-5">

                                                <ul class="chkboxtab" style="display: flex;flex-direction: row;list-style: none;" id="Daybox2">

                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Mon2" id="Mon2" value="1" {{$employeeDetail->Mon2 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Mon2" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Tue2" id="Tue2" value="1" {{$employeeDetail->Tue2 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Tue2" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Wed2" id="Wed2" value="1" {{$employeeDetail->Wed2 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Wed2" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Thu2" id="Thu2" value="1" {{$employeeDetail->Thu2 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Thu2" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Fri2" id="Fri2" value="1" {{$employeeDetail->Fri2 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Fri2" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Sat2" id="Sat2" value="1" {{$employeeDetail->Sat2 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Sat2" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Sun2" id="Sun2" value="1" {{$employeeDetail->Sun2 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Sun2" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                </ul>

                                            </div>

                                        </div>

                                        <div class="col-md-1" id="day21" style="margin-top:-26px;margin-left:425px;">

                                            <i class="fa fa-plus icon"></i>

                                        </div>



                                    </div>



                                    <script>

                                        $(document).ready(function() {

                                            $(document).on("click", "#day21 .icon", function() {

                                                $("#Dayboxt").show();

                                                $("#day21 .icon").hide();

                                            });

                                        });

                                    </script>

                                    <label class="control-label col-md-3 time-lable " style="margin-top:0px;"></label>   

                                    <div class="col-lg-8 col-md-8 ac" style="" id="Dayboxt">



                                        <div class="row appendclass">

                                            <div class="col-md-3">

                                                <!-- <input type="text" class="form-control txtOnly fsc-input" id="schedule_in_timew" value="{{ $employeeDetail->time_period_startw }}" name='time_period_startw' placeholder="Time In"> -->

                                                <select name="time_period_startw" id="schedule_in_timew" class=" form-control fsc-input">



                                                    <option value="01:00" <?php if ($employeeDetail->time_period_startw == "01:00") { ?>Selected <? } ?>>01:00</option>



                                                    <option value="01:30" <?php if ($employeeDetail->time_period_startw == "01:30") { ?>Selected <? } ?>>01:30</option>



                                                    <option value="02:00" <?php if ($employeeDetail->time_period_startw == "02:00") { ?>Selected <? } ?>>02:00</option>



                                                    <option value="02:30" <?php if ($employeeDetail->time_period_startw == "02:30") { ?>Selected <? } ?>>02:30</option>



                                                    <option value="03:00" <?php if ($employeeDetail->time_period_startw == "03:00") { ?>Selected <? } ?>>03:00</option>



                                                    <option value="03:30" <?php if ($employeeDetail->time_period_startw == "03:30") { ?>Selected <? } ?>>03:30</option>



                                                    <option value="04:00" <?php if ($employeeDetail->time_period_startw == "04:00") { ?>Selected <? } ?>>04:00</option>



                                                    <option value="04:30" <?php if ($employeeDetail->time_period_startw == "04:30") { ?>Selected <? } ?>>04:30</option>



                                                    <option value="05:00" <?php if ($employeeDetail->time_period_startw == "05:00") { ?>Selected <? } ?>>05:00</option>



                                                    <option value="05:30" <?php if ($employeeDetail->time_period_startw == "05:30") { ?>Selected <? } ?>>05:30</option>



                                                    <option value="06:00" <?php if ($employeeDetail->time_period_startw == "06:00") { ?>Selected <? } ?>>06:00</option>



                                                    <option value="06:30" <?php if ($employeeDetail->time_period_startw == "06:30") { ?>Selected <? } ?>>06:30</option>



                                                    <option value="07:00" <?php if ($employeeDetail->time_period_startw == "07:00") { ?>Selected <? } ?>>07:00</option>



                                                    <option value="07:30" <?php if ($employeeDetail->time_period_startw == "07:30") { ?>Selected <? } ?>>07:30</option>





                                                    <option value="08:00" <?php if ($employeeDetail->time_period_startw == "08:00") { ?>Selected <? } ?>>08:00</option>

                                                    <option value="08:30" <?php if ($employeeDetail->time_period_startw == "08:30") { ?>Selected <? } ?>>08:30</option>

                                                    <option value="09:00" <?php if ($employeeDetail->time_period_startw == "09:00") { ?>Selected <? } ?>>09:00</option>

                                                    <option value="09:30" <?php if ($employeeDetail->time_period_startw == "09:30") { ?>Selected <? } ?>>09:30</option>

                                                    <option value="10:00" <?php if ($employeeDetail->time_period_startw == "10:00") { ?>Selected <? } ?>>10:00</option>

                                                    <option value="10:30" <?php if ($employeeDetail->time_period_startw == "10:30") { ?>Selected <? } ?>>10:30</option>

                                                    <option value="11:00" <?php if ($employeeDetail->time_period_startw == "11:00") { ?>Selected <? } ?>>11:00</option>

                                                    <option value="11:30" <?php if ($employeeDetail->time_period_startw == "11:30") { ?>Selected <? } ?>>11:30</option>

                                                    <option value="12:00" <?php if ($employeeDetail->time_period_startw == "12:00") { ?>Selected <? } ?>>12:00</option>

                                                    <option value="12:30" <?php if ($employeeDetail->time_period_startw == "12:30") { ?>Selected <? } ?>>12:30</option>



                                                </select>

                                            </div>

                                            <div class="col-md-1">To</div>

                                            <div class="col-md-3">

                                                <!-- <input type="text" class="form-control txtOnly fsc-input" id="schedule_out_timew" value="{{ $employeeDetail->time_period_endw }}" name='time_period_endw' placeholder="Time Out"> -->

                                                <select name="time_period_endw" id="schedule_out_timew" class=" form-control fsc-input">



                                                    <option value="01:00" <?php if ($employeeDetail->time_period_endw == "01:00") { ?>Selected <? } ?>>01:00</option>



                                                    <option value="01:30" <?php if ($employeeDetail->time_period_endw == "01:30") { ?>Selected <? } ?>>01:30</option>



                                                    <option value="02:00" <?php if ($employeeDetail->time_period_endw == "02:00") { ?>Selected <? } ?>>02:00</option>



                                                    <option value="02:30" <?php if ($employeeDetail->time_period_endw == "02:30") { ?>Selected <? } ?>>02:30</option>



                                                    <option value="03:00" <?php if ($employeeDetail->time_period_endw == "03:00") { ?>Selected <? } ?>>03:00</option>



                                                    <option value="03:30" <?php if ($employeeDetail->time_period_endw == "03:30") { ?>Selected <? } ?>>03:30</option>



                                                    <option value="04:00" <?php if ($employeeDetail->time_period_endw == "04:00") { ?>Selected <? } ?>>04:00</option>



                                                    <option value="04:30" <?php if ($employeeDetail->time_period_endw == "04:30") { ?>Selected <? } ?>>04:30</option>



                                                    <option value="05:00" <?php if ($employeeDetail->time_period_endw == "05:00") { ?>Selected <? } ?>>05:00</option>



                                                    <option value="05:30" <?php if ($employeeDetail->time_period_endw == "05:30") { ?>Selected <? } ?>>05:30</option>



                                                    <option value="06:00" <?php if ($employeeDetail->time_period_endw == "06:00") { ?>Selected <? } ?>>06:00</option>



                                                    <option value="06:30" <?php if ($employeeDetail->time_period_endw == "06:30") { ?>Selected <? } ?>>06:30</option>



                                                    <option value="07:00" <?php if ($employeeDetail->time_period_endw == "07:00") { ?>Selected <? } ?>>07:00</option>



                                                    <option value="07:30" <?php if ($employeeDetail->time_period_endw == "07:30") { ?>Selected <? } ?>>07:30</option>



                                                    <option value="08:00" <?php if ($employeeDetail->time_period_endw == "08:00") { ?>Selected <? } ?>>08:00</option>



                                                    <option value="08:30" <?php if ($employeeDetail->time_period_endw == "08:30") { ?>Selected <? } ?>>08:30</option>

                                                    <option value="09:00" <?php if ($employeeDetail->time_period_endw == "09:00") { ?>Selected <? } ?>>09:00</option>

                                                    <option value="09:30" <?php if ($employeeDetail->time_period_endw == "09:30") { ?>Selected <? } ?>>09:30</option>

                                                    <option value="10:00" <?php if ($employeeDetail->time_period_endw == "10:00") { ?>Selected <? } ?>>10:00</option>

                                                    <option value="10:30" <?php if ($employeeDetail->time_period_endw == "10:30") { ?>Selected <? } ?>>10:30</option>

                                                    <option value="11:00" <?php if ($employeeDetail->time_period_endw == "11:00") { ?>Selected <? } ?>>11:00</option>

                                                    <option value="11:30" <?php if ($employeeDetail->time_period_endw == "11:30") { ?>Selected <? } ?>>11:30</option>

                                                    <option value="12:00" <?php if ($employeeDetail->time_period_endw == "12:00") { ?>Selected <? } ?>>12:00</option>

                                                    <option value="12:30" <?php if ($employeeDetail->time_period_endw == "12:30") { ?>Selected <? } ?>>12:30</option>



                                                </select>

                                            </div>

                                            <div class="col-md-5">

                                                <ul class="chkboxtab" style="display: flex;flex-direction: row;list-style: none;" id="Daybox2">

                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Mon3" id="Mon3" value="1" {{$employeeDetail->Mon3 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Mon3" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Tue3" id="Tue3" value="1" {{$employeeDetail->Tue3 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Tue3" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Wed3" id="Wed3" value="1" {{$employeeDetail->Wed3 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Wed3" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Thu3" id="Thu3" value="1" {{$employeeDetail->Thu3 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Thu3" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Fri3" id="Fri3" value="1" {{$employeeDetail->Fri3 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Fri3" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Sat3" id="Sat3" value="1" {{$employeeDetail->Sat3 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Sat3" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Sun3" id="Sun3" value="1" {{$employeeDetail->Sun3 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Sun3" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                </ul>

                                            </div>

                                        </div>

                                        <div class="col-md-1" id="day3" style="margin-top:-26px;margin-left:425px;">

                                            <i class="fa fa-plus icon"></i>

                                        </div>



                                    </div>

                                    <script>

                                        $(document).ready(function() {

                                            $(document).on("click", "#day3 .icon", function() {

                                                $("#Dayboxw").show();

                                                $("#day3 .icon").hide();

                                            });

                                        });

                                    </script>

                                                    <label class="control-label col-md-3 time-lable " style="margin-top:0px;"></label> 

                                    <div class="col-lg-8 col-md-8 ac" style="" id="Dayboxw">



                                        <div class="row appendclass">

                                            <div class="col-md-3">

                                                <!-- <input type="text" class="form-control txtOnly fsc-input" id="schedule_in_timeth" value="{{ $employeeDetail->time_period_startth }}" name='time_period_startth' placeholder="Time In"> -->

                                                <select name="time_period_startth" id="schedule_in_timeth" class=" form-control fsc-input">



                                                    <option value="01:00" <?php if ($employeeDetail->time_period_startth == "01:00") { ?>Selected <? } ?>>01:00</option>



                                                    <option value="01:30" <?php if ($employeeDetail->time_period_startth == "01:30") { ?>Selected <? } ?>>01:30</option>



                                                    <option value="02:00" <?php if ($employeeDetail->time_period_startth == "02:00") { ?>Selected <? } ?>>02:00</option>



                                                    <option value="02:30" <?php if ($employeeDetail->time_period_startth == "02:30") { ?>Selected <? } ?>>02:30</option>



                                                    <option value="03:00" <?php if ($employeeDetail->time_period_startth == "03:00") { ?>Selected <? } ?>>03:00</option>



                                                    <option value="03:30" <?php if ($employeeDetail->time_period_startth == "03:30") { ?>Selected <? } ?>>03:30</option>



                                                    <option value="04:00" <?php if ($employeeDetail->time_period_startth == "04:00") { ?>Selected <? } ?>>04:00</option>



                                                    <option value="04:30" <?php if ($employeeDetail->time_period_startth == "04:30") { ?>Selected <? } ?>>04:30</option>



                                                    <option value="05:00" <?php if ($employeeDetail->time_period_startth == "05:00") { ?>Selected <? } ?>>05:00</option>



                                                    <option value="05:30" <?php if ($employeeDetail->time_period_startth == "05:30") { ?>Selected <? } ?>>05:30</option>



                                                    <option value="06:00" <?php if ($employeeDetail->time_period_startth == "06:00") { ?>Selected <? } ?>>06:00</option>



                                                    <option value="06:30" <?php if ($employeeDetail->time_period_startth == "06:30") { ?>Selected <? } ?>>06:30</option>



                                                    <option value="07:00" <?php if ($employeeDetail->time_period_startth == "07:00") { ?>Selected <? } ?>>07:00</option>



                                                    <option value="07:30" <?php if ($employeeDetail->time_period_startth == "07:30") { ?>Selected <? } ?>>07:30</option>





                                                    <option value="08:00" <?php if ($employeeDetail->time_period_startth == "08:00") { ?>Selected <? } ?>>08:00</option>

                                                    <option value="08:30" <?php if ($employeeDetail->time_period_startth == "08:30") { ?>Selected <? } ?>>08:30</option>

                                                    <option value="09:00" <?php if ($employeeDetail->time_period_startth == "09:00") { ?>Selected <? } ?>>09:00</option>

                                                    <option value="09:30" <?php if ($employeeDetail->time_period_startth == "09:30") { ?>Selected <? } ?>>09:30</option>

                                                    <option value="10:00" <?php if ($employeeDetail->time_period_startth == "10:00") { ?>Selected <? } ?>>10:00</option>

                                                    <option value="10:30" <?php if ($employeeDetail->time_period_startth == "10:30") { ?>Selected <? } ?>>10:30</option>

                                                    <option value="11:00" <?php if ($employeeDetail->time_period_startth == "11:00") { ?>Selected <? } ?>>11:00</option>

                                                    <option value="11:30" <?php if ($employeeDetail->time_period_startth == "11:30") { ?>Selected <? } ?>>11:30</option>

                                                    <option value="12:00" <?php if ($employeeDetail->time_period_startth == "12:00") { ?>Selected <? } ?>>12:00</option>

                                                    <option value="12:30" <?php if ($employeeDetail->time_period_startth == "12:30") { ?>Selected <? } ?>>12:30</option>



                                                </select>

                                            </div>

                                            <div class="col-md-1">To</div>

                                            <div class="col-md-3">

                                                <!-- <input type="text" class="form-control txtOnly fsc-input" id="schedule_out_timeth" value="{{ $employeeDetail->time_period_endth }}" name='time_period_endth' placeholder="Time Out"> -->

                                                <select name="time_period_endth" id="schedule_out_timeth" class=" form-control fsc-input">



                                                    <option value="01:00" <?php if ($employeeDetail->time_period_endth == "01:00") { ?>Selected <? } ?>>01:00</option>



                                                    <option value="01:30" <?php if ($employeeDetail->time_period_endth == "01:30") { ?>Selected <? } ?>>01:30</option>



                                                    <option value="02:00" <?php if ($employeeDetail->time_period_endth == "02:00") { ?>Selected <? } ?>>02:00</option>



                                                    <option value="02:30" <?php if ($employeeDetail->time_period_endth == "02:30") { ?>Selected <? } ?>>02:30</option>



                                                    <option value="03:00" <?php if ($employeeDetail->time_period_endth == "03:00") { ?>Selected <? } ?>>03:00</option>



                                                    <option value="03:30" <?php if ($employeeDetail->time_period_endth == "03:30") { ?>Selected <? } ?>>03:30</option>



                                                    <option value="04:00" <?php if ($employeeDetail->time_period_endth == "04:00") { ?>Selected <? } ?>>04:00</option>



                                                    <option value="04:30" <?php if ($employeeDetail->time_period_endth == "04:30") { ?>Selected <? } ?>>04:30</option>



                                                    <option value="05:00" <?php if ($employeeDetail->time_period_endth == "05:00") { ?>Selected <? } ?>>05:00</option>



                                                    <option value="05:30" <?php if ($employeeDetail->time_period_endth == "05:30") { ?>Selected <? } ?>>05:30</option>



                                                    <option value="06:00" <?php if ($employeeDetail->time_period_endth == "06:00") { ?>Selected <? } ?>>06:00</option>



                                                    <option value="06:30" <?php if ($employeeDetail->time_period_endth == "06:30") { ?>Selected <? } ?>>06:30</option>



                                                    <option value="07:00" <?php if ($employeeDetail->time_period_endth == "07:00") { ?>Selected <? } ?>>07:00</option>



                                                    <option value="07:30" <?php if ($employeeDetail->time_period_endth == "07:30") { ?>Selected <? } ?>>07:30</option>



                                                    <option value="08:00" <?php if ($employeeDetail->time_period_endth == "08:00") { ?>Selected <? } ?>>08:00</option>



                                                    <option value="08:30" <?php if ($employeeDetail->time_period_endth == "08:30") { ?>Selected <? } ?>>08:30</option>

                                                    <option value="09:00" <?php if ($employeeDetail->time_period_endth == "09:00") { ?>Selected <? } ?>>09:00</option>

                                                    <option value="09:30" <?php if ($employeeDetail->time_period_endth == "09:30") { ?>Selected <? } ?>>09:30</option>

                                                    <option value="10:00" <?php if ($employeeDetail->time_period_endth == "10:00") { ?>Selected <? } ?>>10:00</option>

                                                    <option value="10:30" <?php if ($employeeDetail->time_period_endth == "10:30") { ?>Selected <? } ?>>10:30</option>

                                                    <option value="11:00" <?php if ($employeeDetail->time_period_endth == "11:00") { ?>Selected <? } ?>>11:00</option>

                                                    <option value="11:30" <?php if ($employeeDetail->time_period_endth == "11:30") { ?>Selected <? } ?>>11:30</option>

                                                    <option value="12:00" <?php if ($employeeDetail->time_period_endth == "12:00") { ?>Selected <? } ?>>12:00</option>

                                                    <option value="12:30" <?php if ($employeeDetail->time_period_endth == "12:30") { ?>Selected <? } ?>>12:30</option>



                                                </select>

                                            </div>

                                            <div class="col-md-5">

                                                <ul class="chkboxtab" style="display: flex;flex-direction: row;list-style: none;" id="Daybox2">

                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Mon4" id="Mon4" value="1" {{$employeeDetail->Mon4 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Mon4" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Tue4" id="Tue4" value="1" {{$employeeDetail->Tue4 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Tue4" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Wed4" id="Wed4" value="1" {{$employeeDetail->Wed4 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Wed4" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Thu4" id="Thu4" value="1" {{$employeeDetail->Thu4 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Thu4" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Fri4" id="Fri4" value="1" {{$employeeDetail->Fri4 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Fri4" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Sat4" id="Sat4" value="1" {{$employeeDetail->Sat4 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Sat4" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Sun4" id="Sun4" value="1" {{$employeeDetail->Sun4 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Sun4" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                </ul>

                                            </div>

                                        </div>

                                        <div class="col-md-1" id="day4" style="margin-top:-26px;margin-left:700px;">

                                            <i class="fa fa-plus icon"></i>

                                        </div>



                                    </div>

                                    <script>

                                        $(document).ready(function() {

                                            $(document).on("click", "#day4 .icon", function() {

                                                $("#Dayboxth").show();

                                                $("#day4 .icon").hide();

                                            });

                                        });

                                    </script>

                                    <label class="control-label col-md-3 time-lable " style="margin-top:0px;"></label> 

                                    <div class="col-lg-8 col-md-8 ac" style="" id="Dayboxth">



                                        <div class="row appendclass">

                                            <div class="col-md-3">

                                                <!-- <input type="text" class="form-control txtOnly fsc-input " id="schedule_in_timef" value="{{ $employeeDetail->time_period_startf }}" name='time_period_startf' placeholder="Time In"> -->

                                                <select name="time_period_startf" id="schedule_in_timef" class=" form-control fsc-input">



                                                    <option value="01:00" <?php if ($employeeDetail->time_period_startf == "01:00") { ?>Selected <? } ?>>01:00</option>



                                                    <option value="01:30" <?php if ($employeeDetail->time_period_startf == "01:30") { ?>Selected <? } ?>>01:30</option>



                                                    <option value="02:00" <?php if ($employeeDetail->time_period_startf == "02:00") { ?>Selected <? } ?>>02:00</option>



                                                    <option value="02:30" <?php if ($employeeDetail->time_period_startf == "02:30") { ?>Selected <? } ?>>02:30</option>



                                                    <option value="03:00" <?php if ($employeeDetail->time_period_startf == "03:00") { ?>Selected <? } ?>>03:00</option>



                                                    <option value="03:30" <?php if ($employeeDetail->time_period_startf == "03:30") { ?>Selected <? } ?>>03:30</option>



                                                    <option value="04:00" <?php if ($employeeDetail->time_period_startf == "04:00") { ?>Selected <? } ?>>04:00</option>



                                                    <option value="04:30" <?php if ($employeeDetail->time_period_startf == "04:30") { ?>Selected <? } ?>>04:30</option>



                                                    <option value="05:00" <?php if ($employeeDetail->time_period_startf == "05:00") { ?>Selected <? } ?>>05:00</option>



                                                    <option value="05:30" <?php if ($employeeDetail->time_period_startf == "05:30") { ?>Selected <? } ?>>05:30</option>



                                                    <option value="06:00" <?php if ($employeeDetail->time_period_startf == "06:00") { ?>Selected <? } ?>>06:00</option>



                                                    <option value="06:30" <?php if ($employeeDetail->time_period_startf == "06:30") { ?>Selected <? } ?>>06:30</option>



                                                    <option value="07:00" <?php if ($employeeDetail->time_period_startf == "07:00") { ?>Selected <? } ?>>07:00</option>



                                                    <option value="07:30" <?php if ($employeeDetail->time_period_startf == "07:30") { ?>Selected <? } ?>>07:30</option>





                                                    <option value="08:00" <?php if ($employeeDetail->time_period_startf == "08:00") { ?>Selected <? } ?>>08:00</option>

                                                    <option value="08:30" <?php if ($employeeDetail->time_period_startf == "08:30") { ?>Selected <? } ?>>08:30</option>

                                                    <option value="09:00" <?php if ($employeeDetail->time_period_startf == "09:00") { ?>Selected <? } ?>>09:00</option>

                                                    <option value="09:30" <?php if ($employeeDetail->time_period_startf == "09:30") { ?>Selected <? } ?>>09:30</option>

                                                    <option value="10:00" <?php if ($employeeDetail->time_period_startf == "10:00") { ?>Selected <? } ?>>10:00</option>

                                                    <option value="10:30" <?php if ($employeeDetail->time_period_startf == "10:30") { ?>Selected <? } ?>>10:30</option>

                                                    <option value="11:00" <?php if ($employeeDetail->time_period_startf == "11:00") { ?>Selected <? } ?>>11:00</option>

                                                    <option value="11:30" <?php if ($employeeDetail->time_period_startf == "11:30") { ?>Selected <? } ?>>11:30</option>

                                                    <option value="12:00" <?php if ($employeeDetail->time_period_startf == "12:00") { ?>Selected <? } ?>>12:00</option>

                                                    <option value="12:30" <?php if ($employeeDetail->time_period_startf == "12:30") { ?>Selected <? } ?>>12:30</option>



                                                </select>

                                            </div>

                                            <div class="col-md-1">To</div>

                                            <div class="col-md-3">

                                                <!-- <input type="text" class="form-control txtOnly fsc-input " id="schedule_out_timef" value="{{ $employeeDetail->time_period_endf }}" name='time_period_endf' placeholder="Time Out"> -->

                                                <select name="time_period_endf" id="schedule_out_timef" class=" form-control fsc-input">



                                                    <option value="01:00" <?php if ($employeeDetail->time_period_endf == "01:00") { ?>Selected <? } ?>>01:00</option>



                                                    <option value="01:30" <?php if ($employeeDetail->time_period_endf == "01:30") { ?>Selected <? } ?>>01:30</option>



                                                    <option value="02:00" <?php if ($employeeDetail->time_period_endf == "02:00") { ?>Selected <? } ?>>02:00</option>



                                                    <option value="02:30" <?php if ($employeeDetail->time_period_endf == "02:30") { ?>Selected <? } ?>>02:30</option>



                                                    <option value="03:00" <?php if ($employeeDetail->time_period_endf == "03:00") { ?>Selected <? } ?>>03:00</option>



                                                    <option value="03:30" <?php if ($employeeDetail->time_period_endf == "03:30") { ?>Selected <? } ?>>03:30</option>



                                                    <option value="04:00" <?php if ($employeeDetail->time_period_endf == "04:00") { ?>Selected <? } ?>>04:00</option>



                                                    <option value="04:30" <?php if ($employeeDetail->time_period_endf == "04:30") { ?>Selected <? } ?>>04:30</option>



                                                    <option value="05:00" <?php if ($employeeDetail->time_period_endf == "05:00") { ?>Selected <? } ?>>05:00</option>



                                                    <option value="05:30" <?php if ($employeeDetail->time_period_endf == "05:30") { ?>Selected <? } ?>>05:30</option>



                                                    <option value="06:00" <?php if ($employeeDetail->time_period_endf == "06:00") { ?>Selected <? } ?>>06:00</option>



                                                    <option value="06:30" <?php if ($employeeDetail->time_period_endf == "06:30") { ?>Selected <? } ?>>06:30</option>



                                                    <option value="07:00" <?php if ($employeeDetail->time_period_endf == "07:00") { ?>Selected <? } ?>>07:00</option>



                                                    <option value="07:30" <?php if ($employeeDetail->time_period_endf == "07:30") { ?>Selected <? } ?>>07:30</option>



                                                    <option value="08:00" <?php if ($employeeDetail->time_period_endf == "08:00") { ?>Selected <? } ?>>08:00</option>



                                                    <option value="08:30" <?php if ($employeeDetail->time_period_endf == "08:30") { ?>Selected <? } ?>>08:30</option>

                                                    <option value="09:00" <?php if ($employeeDetail->time_period_endf == "09:00") { ?>Selected <? } ?>>09:00</option>

                                                    <option value="09:30" <?php if ($employeeDetail->time_period_endf == "09:30") { ?>Selected <? } ?>>09:30</option>

                                                    <option value="10:00" <?php if ($employeeDetail->time_period_endf == "10:00") { ?>Selected <? } ?>>10:00</option>

                                                    <option value="10:30" <?php if ($employeeDetail->time_period_endf == "10:30") { ?>Selected <? } ?>>10:30</option>

                                                    <option value="11:00" <?php if ($employeeDetail->time_period_endf == "11:00") { ?>Selected <? } ?>>11:00</option>

                                                    <option value="11:30" <?php if ($employeeDetail->time_period_endf == "11:30") { ?>Selected <? } ?>>11:30</option>

                                                    <option value="12:00" <?php if ($employeeDetail->time_period_endf == "12:00") { ?>Selected <? } ?>>12:00</option>

                                                    <option value="12:30" <?php if ($employeeDetail->time_period_endf == "12:30") { ?>Selected <? } ?>>12:30</option>



                                                </select>

                                            </div>

                                            <div class="col-md-5">

                                                <ul class="chkboxtab" style="display: flex;flex-direction: row;list-style: none;" id="Daybox5">

                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Mon5" id="Mon5" value="1" {{$employeeDetail->Mon5 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Mon5" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Tue5" id="Tue5" value="1" {{$employeeDetail->Tue5 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Tue5" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Wed5" id="Wed5" value="1" {{$employeeDetail->Wed5 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Wed5" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Thu5" id="Thu5" value="1" {{$employeeDetail->Thu5 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Thu5" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Fri5" id="Fri5" value="1" {{$employeeDetail->Fri5 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Fri5" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Sat5" id="Sat5" value="1" {{$employeeDetail->Sat5 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Sat5" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Sun5" id="Sun5" value="1" {{$employeeDetail->Sun5 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Sun5" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                </ul>

                                            </div>

                                        </div>

                                        <div class="col-md-1" id="day5" style="margin-top:-26px;margin-left:1000px;">

                                            <i class="fa fa-plus icon"></i>

                                        </div>



                                    </div>

                                    <script>

                                        $(document).ready(function() {

                                            $(document).on("click", "#day5 .icon", function() {

                                                $("#Dayboxf").show();

                                                $("#day5 .icon").hide();

                                            });

                                        });

                                    </script>

                                    <label class="control-label col-md-3 time-lable " style="margin-top:0px;"></label> 

                                    <div class="col-lg-8 col-md-8 ac" style="" id="Dayboxf">



                                        <div class="row appendclass">

                                            <div class="col-md-3">

                                                <!-- <input type="text" class="form-control txtOnly fsc-input " id="schedule_in_times" value="{{ $employeeDetail->time_period_starts }}" name='time_period_starts' placeholder="Time In"> -->

                                                <select name="time_period_starts" id="schedule_in_times" class=" form-control fsc-input">



                                                    <option value="01:00" <?php if ($employeeDetail->time_period_starts == "01:00") { ?>Selected <? } ?>>01:00</option>



                                                    <option value="01:30" <?php if ($employeeDetail->time_period_starts == "01:30") { ?>Selected <? } ?>>01:30</option>



                                                    <option value="02:00" <?php if ($employeeDetail->time_period_starts == "02:00") { ?>Selected <? } ?>>02:00</option>



                                                    <option value="02:30" <?php if ($employeeDetail->time_period_starts == "02:30") { ?>Selected <? } ?>>02:30</option>



                                                    <option value="03:00" <?php if ($employeeDetail->time_period_starts == "03:00") { ?>Selected <? } ?>>03:00</option>



                                                    <option value="03:30" <?php if ($employeeDetail->time_period_starts == "03:30") { ?>Selected <? } ?>>03:30</option>



                                                    <option value="04:00" <?php if ($employeeDetail->time_period_starts == "04:00") { ?>Selected <? } ?>>04:00</option>



                                                    <option value="04:30" <?php if ($employeeDetail->time_period_starts == "04:30") { ?>Selected <? } ?>>04:30</option>



                                                    <option value="05:00" <?php if ($employeeDetail->time_period_starts == "05:00") { ?>Selected <? } ?>>05:00</option>



                                                    <option value="05:30" <?php if ($employeeDetail->time_period_starts == "05:30") { ?>Selected <? } ?>>05:30</option>



                                                    <option value="06:00" <?php if ($employeeDetail->time_period_starts == "06:00") { ?>Selected <? } ?>>06:00</option>



                                                    <option value="06:30" <?php if ($employeeDetail->time_period_starts == "06:30") { ?>Selected <? } ?>>06:30</option>



                                                    <option value="07:00" <?php if ($employeeDetail->time_period_starts == "07:00") { ?>Selected <? } ?>>07:00</option>



                                                    <option value="07:30" <?php if ($employeeDetail->time_period_starts == "07:30") { ?>Selected <? } ?>>07:30</option>





                                                    <option value="08:00" <?php if ($employeeDetail->time_period_starts == "08:00") { ?>Selected <? } ?>>08:00</option>

                                                    <option value="08:30" <?php if ($employeeDetail->time_period_starts == "08:30") { ?>Selected <? } ?>>08:30</option>

                                                    <option value="09:00" <?php if ($employeeDetail->time_period_starts == "09:00") { ?>Selected <? } ?>>09:00</option>

                                                    <option value="09:30" <?php if ($employeeDetail->time_period_starts == "09:30") { ?>Selected <? } ?>>09:30</option>

                                                    <option value="10:00" <?php if ($employeeDetail->time_period_starts == "10:00") { ?>Selected <? } ?>>10:00</option>

                                                    <option value="10:30" <?php if ($employeeDetail->time_period_starts == "10:30") { ?>Selected <? } ?>>10:30</option>

                                                    <option value="11:00" <?php if ($employeeDetail->time_period_starts == "11:00") { ?>Selected <? } ?>>11:00</option>

                                                    <option value="11:30" <?php if ($employeeDetail->time_period_starts == "11:30") { ?>Selected <? } ?>>11:30</option>

                                                    <option value="12:00" <?php if ($employeeDetail->time_period_starts == "12:00") { ?>Selected <? } ?>>12:00</option>

                                                    <option value="12:30" <?php if ($employeeDetail->time_period_starts == "12:30") { ?>Selected <? } ?>>12:30</option>



                                                </select>

                                            </div>

                                            <div class="col-md-1">To</div>

                                            <div class="col-md-3">

                                                <!-- <input type="text" class="form-control txtOnly fsc-input " id="schedule_out_times" value="{{ $employeeDetail->time_period_ends }}" name='time_period_ends' placeholder="Time Out"> -->

                                                <select name="time_period_ends" id="schedule_out_times" class=" form-control fsc-input">



                                                    <option value="01:00" <?php if ($employeeDetail->time_period_ends == "01:00") { ?>Selected <? } ?>>01:00</option>



                                                    <option value="01:30" <?php if ($employeeDetail->time_period_ends == "01:30") { ?>Selected <? } ?>>01:30</option>



                                                    <option value="02:00" <?php if ($employeeDetail->time_period_ends == "02:00") { ?>Selected <? } ?>>02:00</option>



                                                    <option value="02:30" <?php if ($employeeDetail->time_period_ends == "02:30") { ?>Selected <? } ?>>02:30</option>



                                                    <option value="03:00" <?php if ($employeeDetail->time_period_ends == "03:00") { ?>Selected <? } ?>>03:00</option>



                                                    <option value="03:30" <?php if ($employeeDetail->time_period_ends == "03:30") { ?>Selected <? } ?>>03:30</option>



                                                    <option value="04:00" <?php if ($employeeDetail->time_period_ends == "04:00") { ?>Selected <? } ?>>04:00</option>



                                                    <option value="04:30" <?php if ($employeeDetail->time_period_ends == "04:30") { ?>Selected <? } ?>>04:30</option>



                                                    <option value="05:00" <?php if ($employeeDetail->time_period_ends == "05:00") { ?>Selected <? } ?>>05:00</option>



                                                    <option value="05:30" <?php if ($employeeDetail->time_period_ends == "05:30") { ?>Selected <? } ?>>05:30</option>



                                                    <option value="06:00" <?php if ($employeeDetail->time_period_ends == "06:00") { ?>Selected <? } ?>>06:00</option>



                                                    <option value="06:30" <?php if ($employeeDetail->time_period_ends == "06:30") { ?>Selected <? } ?>>06:30</option>



                                                    <option value="07:00" <?php if ($employeeDetail->time_period_ends == "07:00") { ?>Selected <? } ?>>07:00</option>



                                                    <option value="07:30" <?php if ($employeeDetail->time_period_ends == "07:30") { ?>Selected <? } ?>>07:30</option>



                                                    <option value="08:00" <?php if ($employeeDetail->time_period_ends == "08:00") { ?>Selected <? } ?>>08:00</option>



                                                    <option value="08:30" <?php if ($employeeDetail->time_period_ends == "08:30") { ?>Selected <? } ?>>08:30</option>

                                                    <option value="09:00" <?php if ($employeeDetail->time_period_ends == "09:00") { ?>Selected <? } ?>>09:00</option>

                                                    <option value="09:30" <?php if ($employeeDetail->time_period_ends == "09:30") { ?>Selected <? } ?>>09:30</option>

                                                    <option value="10:00" <?php if ($employeeDetail->time_period_ends == "10:00") { ?>Selected <? } ?>>10:00</option>

                                                    <option value="10:30" <?php if ($employeeDetail->time_period_ends == "10:30") { ?>Selected <? } ?>>10:30</option>

                                                    <option value="11:00" <?php if ($employeeDetail->time_period_ends == "11:00") { ?>Selected <? } ?>>11:00</option>

                                                    <option value="11:30" <?php if ($employeeDetail->time_period_ends == "11:30") { ?>Selected <? } ?>>11:30</option>

                                                    <option value="12:00" <?php if ($employeeDetail->time_period_ends == "12:00") { ?>Selected <? } ?>>12:00</option>

                                                    <option value="12:30" <?php if ($employeeDetail->time_period_ends == "12:30") { ?>Selected <? } ?>>12:30</option>



                                                </select>

                                            </div>

                                            <div class="col-md-5">

                                                <ul class="chkboxtab" style="display: flex;flex-direction: row;list-style: none;" id="Daybox2">

                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Mon6" id="Mon6" value="1" {{$employeeDetail->Mon6 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Mon6" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Tue6" id="Tue6" value="1" {{$employeeDetail->Tue6 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Tue6" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Wed6" id="Wed6" value="1" {{$employeeDetail->Wed6 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Wed6" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Thu6" id="Thu6" value="1" {{$employeeDetail->Thu6 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Thu6" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Fri6" id="Fri6" value="1" {{$employeeDetail->Fri6 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Fri6" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Sat6" id="Sat6" value="1" {{$employeeDetail->Sat6 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Sat6" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Sun6" id="Sun6" value="1" {{$employeeDetail->Sun6 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Sun6" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                </ul>

                                            </div>

                                        </div>

                                        <div class="col-md-1" id="day6" style="margin-top:-26px;margin-left:1000px;">

                                            <i class="fa fa-plus icon"></i>

                                        </div>



                                    </div>

                                    <script>

                                        $(document).ready(function() {

                                            $(document).on("click", "#day6 .icon", function() {

                                                $("#Dayboxs").show();

                                                $("#day6 .icon").hide();

                                            });

                                        });

                                    </script>

                                    <label class="control-label col-md-3 time-lable " style="margin-top:0px;"></label> 

                                    <div class="col-lg-8 col-md-8 ac" style="" id="Dayboxs">



                                        <div class="row appendclass">

                                            <div class="col-md-3">

                                                <!-- <input type="text" class="form-control txtOnly fsc-input" id="schedule_in_timesu" value="{{ $employeeDetail->time_period_startsu }}" name='time_period_startsu' placeholder="Time In"> -->

                                                <select name="time_period_startsu" id="schedule_in_timesu" class=" form-control fsc-input">



                                                    <option value="01:00" <?php if ($employeeDetail->time_period_startsu == "01:00") { ?>Selected <? } ?>>01:00</option>



                                                    <option value="01:30" <?php if ($employeeDetail->time_period_startsu == "01:30") { ?>Selected <? } ?>>01:30</option>



                                                    <option value="02:00" <?php if ($employeeDetail->time_period_startsu == "02:00") { ?>Selected <? } ?>>02:00</option>



                                                    <option value="02:30" <?php if ($employeeDetail->time_period_startsu == "02:30") { ?>Selected <? } ?>>02:30</option>



                                                    <option value="03:00" <?php if ($employeeDetail->time_period_startsu == "03:00") { ?>Selected <? } ?>>03:00</option>



                                                    <option value="03:30" <?php if ($employeeDetail->time_period_startsu == "03:30") { ?>Selected <? } ?>>03:30</option>



                                                    <option value="04:00" <?php if ($employeeDetail->time_period_startsu == "04:00") { ?>Selected <? } ?>>04:00</option>



                                                    <option value="04:30" <?php if ($employeeDetail->time_period_startsu == "04:30") { ?>Selected <? } ?>>04:30</option>



                                                    <option value="05:00" <?php if ($employeeDetail->time_period_startsu == "05:00") { ?>Selected <? } ?>>05:00</option>



                                                    <option value="05:30" <?php if ($employeeDetail->time_period_startsu == "05:30") { ?>Selected <? } ?>>05:30</option>



                                                    <option value="06:00" <?php if ($employeeDetail->time_period_startsu == "06:00") { ?>Selected <? } ?>>06:00</option>



                                                    <option value="06:30" <?php if ($employeeDetail->time_period_startsu == "06:30") { ?>Selected <? } ?>>06:30</option>



                                                    <option value="07:00" <?php if ($employeeDetail->time_period_startsu == "07:00") { ?>Selected <? } ?>>07:00</option>



                                                    <option value="07:30" <?php if ($employeeDetail->time_period_startsu == "07:30") { ?>Selected <? } ?>>07:30</option>





                                                    <option value="08:00" <?php if ($employeeDetail->time_period_startsu == "08:00") { ?>Selected <? } ?>>08:00</option>

                                                    <option value="08:30" <?php if ($employeeDetail->time_period_startsu == "08:30") { ?>Selected <? } ?>>08:30</option>

                                                    <option value="09:00" <?php if ($employeeDetail->time_period_startsu == "09:00") { ?>Selected <? } ?>>09:00</option>

                                                    <option value="09:30" <?php if ($employeeDetail->time_period_startsu == "09:30") { ?>Selected <? } ?>>09:30</option>

                                                    <option value="10:00" <?php if ($employeeDetail->time_period_startsu == "10:00") { ?>Selected <? } ?>>10:00</option>

                                                    <option value="10:30" <?php if ($employeeDetail->time_period_startsu == "10:30") { ?>Selected <? } ?>>10:30</option>

                                                    <option value="11:00" <?php if ($employeeDetail->time_period_startsu == "11:00") { ?>Selected <? } ?>>11:00</option>

                                                    <option value="11:30" <?php if ($employeeDetail->time_period_startsu == "11:30") { ?>Selected <? } ?>>11:30</option>

                                                    <option value="12:00" <?php if ($employeeDetail->time_period_startsu == "12:00") { ?>Selected <? } ?>>12:00</option>

                                                    <option value="12:30" <?php if ($employeeDetail->time_period_startsu == "12:30") { ?>Selected <? } ?>>12:30</option>



                                                </select>

                                            </div>

                                            <div class="col-md-1">To</div>

                                            <div class="col-md-3">

                                                <!-- <input type="text" class="form-control txtOnly fsc-input" id="schedule_out_times" value="{{ $employeeDetail->time_period_endsu }}" name='time_period_endsu' placeholder="Time Out"> -->

                                                <select name="time_period_endsu" id="schedule_out_times" class=" form-control fsc-input">



                                                    <option value="01:00" <?php if ($employeeDetail->time_period_endsu == "01:00") { ?>Selected <? } ?>>01:00</option>



                                                    <option value="01:30" <?php if ($employeeDetail->time_period_endsu == "01:30") { ?>Selected <? } ?>>01:30</option>



                                                    <option value="02:00" <?php if ($employeeDetail->time_period_endsu == "02:00") { ?>Selected <? } ?>>02:00</option>



                                                    <option value="02:30" <?php if ($employeeDetail->time_period_endsu == "02:30") { ?>Selected <? } ?>>02:30</option>



                                                    <option value="03:00" <?php if ($employeeDetail->time_period_endsu == "03:00") { ?>Selected <? } ?>>03:00</option>



                                                    <option value="03:30" <?php if ($employeeDetail->time_period_endsu == "03:30") { ?>Selected <? } ?>>03:30</option>



                                                    <option value="04:00" <?php if ($employeeDetail->time_period_endsu == "04:00") { ?>Selected <? } ?>>04:00</option>



                                                    <option value="04:30" <?php if ($employeeDetail->time_period_endsu == "04:30") { ?>Selected <? } ?>>04:30</option>



                                                    <option value="05:00" <?php if ($employeeDetail->time_period_endsu == "05:00") { ?>Selected <? } ?>>05:00</option>



                                                    <option value="05:30" <?php if ($employeeDetail->time_period_endsu == "05:30") { ?>Selected <? } ?>>05:30</option>



                                                    <option value="06:00" <?php if ($employeeDetail->time_period_endsu == "06:00") { ?>Selected <? } ?>>06:00</option>



                                                    <option value="06:30" <?php if ($employeeDetail->time_period_endsu == "06:30") { ?>Selected <? } ?>>06:30</option>



                                                    <option value="07:00" <?php if ($employeeDetail->time_period_endsu == "07:00") { ?>Selected <? } ?>>07:00</option>



                                                    <option value="07:30" <?php if ($employeeDetail->time_period_endsu == "07:30") { ?>Selected <? } ?>>07:30</option>



                                                    <option value="08:00" <?php if ($employeeDetail->time_period_endsu == "08:00") { ?>Selected <? } ?>>08:00</option>



                                                    <option value="08:30" <?php if ($employeeDetail->time_period_endsu == "08:30") { ?>Selected <? } ?>>08:30</option>

                                                    <option value="09:00" <?php if ($employeeDetail->time_period_endsu == "09:00") { ?>Selected <? } ?>>09:00</option>

                                                    <option value="09:30" <?php if ($employeeDetail->time_period_endsu == "09:30") { ?>Selected <? } ?>>09:30</option>

                                                    <option value="10:00" <?php if ($employeeDetail->time_period_endsu == "10:00") { ?>Selected <? } ?>>10:00</option>

                                                    <option value="10:30" <?php if ($employeeDetail->time_period_endsu == "10:30") { ?>Selected <? } ?>>10:30</option>

                                                    <option value="11:00" <?php if ($employeeDetail->time_period_endsu == "11:00") { ?>Selected <? } ?>>11:00</option>

                                                    <option value="11:30" <?php if ($employeeDetail->time_period_endsu == "11:30") { ?>Selected <? } ?>>11:30</option>

                                                    <option value="12:00" <?php if ($employeeDetail->time_period_endsu == "12:00") { ?>Selected <? } ?>>12:00</option>

                                                    <option value="12:30" <?php if ($employeeDetail->time_period_endsu == "12:30") { ?>Selected <? } ?>>12:30</option>



                                                </select>

                                            </div>

                                            <div class="col-md-5">

                                                <ul class="chkboxtab" style="display: flex;flex-direction: row;list-style: none;" id="Daybox2">

                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Mon7" id="Mon7" value="1" {{$employeeDetail->Mon7 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Mon7" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Tue7" id="Tue7" value="1" {{$employeeDetail->Tue7 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Tue7" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Wed7" id="Wed7" value="1" {{$employeeDetail->Wed7 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Wed7" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Thu7" id="Thu7" value="1" {{$employeeDetail->Thu7 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Thu7" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Fri7" id="Fri7" value="1" {{$employeeDetail->Fri7 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Fri7" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Sat7" id="Sat7" value="1" {{$employeeDetail->Sat7 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Sat7" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                    <li style="padding-right: 10px;">

                                                        <input type="checkbox" name="Sun7" id="Sun7" value="1" {{$employeeDetail->Sun7 === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Sun7" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>

                                                    </li>



                                                </ul>

                                            </div>

                                        </div>

                                        <div class="col-md-1" id="day7" style="margin-top:-26px;margin-left:1000px;">

                                            <i class="fa fa-plus icon"></i>

                                        </div>



                                    </div>

                                    <script>

                                        // Handle Monday checkboxes

                                        const checkboxesMon = document.querySelectorAll('input[name^="Mon"]');



                                        checkboxesMon.forEach(checkbox => {

                                            checkbox.addEventListener('change', function() {

                                                if (this.checked) {

                                                    // Uncheck other Monday checkboxes

                                                    checkboxesMon.forEach(cb => {

                                                        if (cb !== this) {

                                                            cb.checked = false;

                                                        }

                                                    });

                                                }

                                            });



                                            checkbox.addEventListener('click', function() {

                                                if (!this.checked) {

                                                    // Allow unchecking

                                                    return;

                                                }

                                                const checkedCountMon = Array.from(checkboxesMon).filter(cb => cb.checked).length;

                                                if (checkedCountMon > 1) {

                                                    alert('Only one day can be selected at a time.');

                                                    this.checked = false;

                                                }

                                            });

                                        });



                                        // Handle Tuesday checkboxes

                                        const checkboxesTue = document.querySelectorAll('input[name^="Tue"]');



                                        checkboxesTue.forEach(checkbox => {

                                            checkbox.addEventListener('change', function() {

                                                if (this.checked) {

                                                    // Uncheck other Tuesday checkboxes

                                                    checkboxesTue.forEach(cb => {

                                                        if (cb !== this) {

                                                            cb.checked = false;

                                                        }

                                                    });

                                                }

                                            });



                                            checkbox.addEventListener('click', function() {

                                                if (!this.checked) {

                                                    // Allow unchecking

                                                    return;

                                                }

                                                const checkedCountTue = Array.from(checkboxesTue).filter(cb => cb.checked).length;

                                                if (checkedCountTue > 1) {

                                                    alert('Only one day can be selected at a time.');

                                                    this.checked = false;

                                                }

                                            });

                                        });



                                        // Handle Wednesday checkboxes

                                        const checkboxesWed = document.querySelectorAll('input[name^="Wed"]');



                                        checkboxesWed.forEach(checkbox => {

                                            checkbox.addEventListener('change', function() {

                                                if (this.checked) {

                                                    // Uncheck other Wednesday checkboxes

                                                    checkboxesWed.forEach(cb => {

                                                        if (cb !== this) {

                                                            cb.checked = false;

                                                        }

                                                    });

                                                }

                                            });



                                            checkbox.addEventListener('click', function() {

                                                if (!this.checked) {

                                                    // Allow unchecking

                                                    return;

                                                }

                                                const checkedCountWed = Array.from(checkboxesWed).filter(cb => cb.checked).length;

                                                if (checkedCountWed > 1) {

                                                    alert('Only one day can be selected at a time.');

                                                    this.checked = false;

                                                }

                                            });

                                        });

                                        // Handle Thursday checkboxes

                                        const checkboxesThur = document.querySelectorAll('input[name^="Thu"]');



                                        checkboxesThur.forEach(checkbox => {

                                            checkbox.addEventListener('change', function() {

                                                if (this.checked) {

                                                    // Uncheck other Wednesday checkboxes

                                                    checkboxesThur.forEach(cb => {

                                                        if (cb !== this) {

                                                            cb.checked = false;

                                                        }

                                                    });

                                                }

                                            });



                                            checkbox.addEventListener('click', function() {

                                                if (!this.checked) {

                                                    // Allow unchecking

                                                    return;

                                                }

                                                const checkedCountThur = Array.from(checkboxesThur).filter(cb => cb.checked).length;

                                                if (checkedCountThur > 1) {

                                                    alert('Only one day can be selected at a time.');

                                                    this.checked = false;

                                                }

                                            });

                                        });

                                        // Handle Friday checkboxes

                                        const checkboxesFri = document.querySelectorAll('input[name^="Fri"]');



                                        checkboxesFri.forEach(checkbox => {

                                            checkbox.addEventListener('change', function() {

                                                if (this.checked) {

                                                    // Uncheck other Wednesday checkboxes

                                                    checkboxesFri.forEach(cb => {

                                                        if (cb !== this) {

                                                            cb.checked = false;

                                                        }

                                                    });

                                                }

                                            });



                                            checkbox.addEventListener('click', function() {

                                                if (!this.checked) {

                                                    // Allow unchecking

                                                    return;

                                                }

                                                const checkedCountFri = Array.from(checkboxesFri).filter(cb => cb.checked).length;

                                                if (checkedCountFri > 1) {

                                                    alert('Only one day can be selected at a time.');

                                                    this.checked = false;

                                                }

                                            });

                                        });

                                        // Handle Saturday checkboxes

                                        const checkboxesSat = document.querySelectorAll('input[name^="Sat"]');



                                        checkboxesSat.forEach(checkbox => {

                                            checkbox.addEventListener('change', function() {

                                                if (this.checked) {

                                                    // Uncheck other Wednesday checkboxes

                                                    checkboxesSat.forEach(cb => {

                                                        if (cb !== this) {

                                                            cb.checked = false;

                                                        }

                                                    });

                                                }

                                            });



                                            checkbox.addEventListener('click', function() {

                                                if (!this.checked) {

                                                    // Allow unchecking

                                                    return;

                                                }

                                                const checkedCountSat = Array.from(checkboxesSat).filter(cb => cb.checked).length;

                                                if (checkedCountSat > 1) {

                                                    alert('Only one day can be selected at a time.');

                                                    this.checked = false;

                                                }

                                            });

                                        });



                                        // Handle Saturday checkboxes

                                        const checkboxesSun = document.querySelectorAll('input[name^="Sun"]');



                                        checkboxesSun.forEach(checkbox => {

                                            checkbox.addEventListener('change', function() {

                                                if (this.checked) {

                                                    // Uncheck other Wednesday checkboxes

                                                    checkboxesSun.forEach(cb => {

                                                        if (cb !== this) {

                                                            cb.checked = false;

                                                        }

                                                    });

                                                }

                                            });



                                            checkbox.addEventListener('click', function() {

                                                if (!this.checked) {

                                                    // Allow unchecking

                                                    return;

                                                }

                                                const checkedCountSun = Array.from(checkboxesSun).filter(cb => cb.checked).length;

                                                if (checkedCountSun > 1) {

                                                    alert('Only one day can be selected at a time.');

                                                    this.checked = false;

                                                }

                                            });

                                        });

                                    </script>

                                    <script>

                                        // Function to check if any of the checkboxes from Monday to Sunday are checked for Dayboxs

                                        function checkIfAnyCheckedForDayboxs() {

                                            var checkboxes = document.querySelectorAll('[name^="Mon7"], [name^="Tue7"], [name^="Wed7"], [name^="Thu7"], [name^="Fri7"], [name^="Sat7"], [name^="Sun7"]');

                                            for (var i = 0; i < checkboxes.length; i++) {

                                                if (checkboxes[i].checked) {

                                                    // If any checkbox is checked, display the Dayboxs element

                                                    document.getElementById("Dayboxs").style.display = "block";

                                                    document.getElementById("day6").style.display = "none";

                                                    return; // Exit the function if any checkbox is checked

                                                }

                                            }

                                            // If no checkbox is checked, hide the Dayboxs element

                                            document.getElementById("Dayboxs").style.display = "none";

                                            document.getElementById("day6").style.display = "block";

                                        }



                                        // Call the function initially to check the state of the checkboxes for Dayboxs

                                        checkIfAnyCheckedForDayboxs();



                                        // Add event listeners to all relevant checkboxes to call the function when they change for Dayboxs

                                        var checkboxesDayboxs = document.querySelectorAll('[name^="Mon7"], [name^="Tue7"], [name^="Wed7"], [name^="Thu7"], [name^="Fri7"], [name^="Sat7"], [name^="Sun7"]');

                                        checkboxesDayboxs.forEach(function(checkbox) {

                                            checkbox.addEventListener('change', checkIfAnyCheckedForDayboxs);

                                        });



                                        // Function to check if any of the checkboxes from Monday to Sunday are checked for Dayboxm

                                        function checkIfAnyCheckedForDayboxm() {

                                            var checkboxes = document.querySelectorAll('[name^="Mon2"], [name^="Tue2"], [name^="Wed2"], [name^="Thu2"], [name^="Fri2"], [name^="Sat2"], [name^="Sun2"]');

                                            for (var i = 0; i < checkboxes.length; i++) {

                                                if (checkboxes[i].checked) {

                                                    // If any checkbox is checked, display the Dayboxm element

                                                    document.getElementById("Dayboxm").style.display = "block";

                                                    document.getElementById("day1").style.display = "none";



                                                    return; // Exit the function if any checkbox is checked

                                                }

                                            }

                                            // If no checkbox is checked, hide the Dayboxm element

                                            document.getElementById("Dayboxm").style.display = "none";

                                            document.getElementById("day1").style.display = "block";

                                        }



                                        // Call the function initially to check the state of the checkboxes for Dayboxm

                                        checkIfAnyCheckedForDayboxm();



                                        // Add event listeners to all relevant checkboxes to call the function when they change for Dayboxm

                                        var checkboxesDayboxm = document.querySelectorAll('[name^="Mon2"], [name^="Tue2"], [name^="Wed2"], [name^="Thu2"], [name^="Fri2"], [name^="Sat2"], [name^="Sun2"]');

                                        checkboxesDayboxm.forEach(function(checkbox) {

                                            checkbox.addEventListener('change', checkIfAnyCheckedForDayboxm);

                                        });



                                        // Function to check if any of the checkboxes from Monday to Sunday are checked for Dayboxt

                                        function checkIfAnyCheckedForDayboxt() {

                                            var checkboxes = document.querySelectorAll('[name^="Mon3"], [name^="Tue3"], [name^="Wed3"], [name^="Thu3"], [name^="Fri3"], [name^="Sat3"], [name^="Sun3"]');

                                            for (var i = 0; i < checkboxes.length; i++) {

                                                if (checkboxes[i].checked) {

                                                    // If any checkbox is checked, display the Dayboxm element

                                                    document.getElementById("Dayboxt").style.display = "block";

                                                    document.getElementById("day21").style.display = "none";

                                                    return; // Exit the function if any checkbox is checked

                                                }

                                            }

                                            // If no checkbox is checked, hide the Dayboxm element

                                            document.getElementById("Dayboxt").style.display = "none";

                                            document.getElementById("day21").style.display = "block";

                                        }



                                        // Call the function initially to check the state of the checkboxes for Dayboxm

                                        checkIfAnyCheckedForDayboxt();



                                        // Add event listeners to all relevant checkboxes to call the function when they change for Dayboxm

                                        var checkboxesDayboxt = document.querySelectorAll('[name^="Mon3"], [name^="Tue3"], [name^="Wed3"], [name^="Thu3"], [name^="Fri3"], [name^="Sat3"], [name^="Sun3"]');

                                        checkboxesDayboxt.forEach(function(checkbox) {

                                            checkbox.addEventListener('change', checkIfAnyCheckedForDayboxt);

                                        });





                                        // Function to check if any of the checkboxes from Monday to Sunday are checked for Dayboxw

                                        function checkIfAnyCheckedForDayboxw() {

                                            var checkboxes = document.querySelectorAll('[name^="Mon4"], [name^="Tue4"], [name^="Wed4"], [name^="Thu4"], [name^="Fri4"], [name^="Sat4"], [name^="Sun4"]');

                                            for (var i = 0; i < checkboxes.length; i++) {

                                                if (checkboxes[i].checked) {

                                                    // If any checkbox is checked, display the Dayboxm element

                                                    document.getElementById("Dayboxw").style.display = "block";

                                                    document.getElementById("day3").style.display = "none";

                                                    return; // Exit the function if any checkbox is checked

                                                }

                                            }

                                            // If no checkbox is checked, hide the Dayboxm element

                                            document.getElementById("Dayboxw").style.display = "none";

                                            document.getElementById("day3").style.display = "block";

                                        }



                                        // Call the function initially to check the state of the checkboxes for Dayboxm

                                        checkIfAnyCheckedForDayboxw();



                                        // Add event listeners to all relevant checkboxes to call the function when they change for Dayboxm

                                        var checkboxesDayboxw = document.querySelectorAll('[name^="Mon4"], [name^="Tue4"], [name^="Wed4"], [name^="Thu4"], [name^="Fri4"], [name^="Sat4"], [name^="Sun4"]');

                                        checkboxesDayboxw.forEach(function(checkbox) {

                                            checkbox.addEventListener('change', checkIfAnyCheckedForDayboxw);

                                        });



                                        // Function to check if any of the checkboxes from Monday to Sunday are checked for Dayboxth

                                        function checkIfAnyCheckedForDayboxth() {

                                            var checkboxes = document.querySelectorAll('[name^="Mon5"], [name^="Tue5"], [name^="Wed5"], [name^="Thu5"], [name^="Fri5"], [name^="Sat5"], [name^="Sun5"]');

                                            for (var i = 0; i < checkboxes.length; i++) {

                                                if (checkboxes[i].checked) {

                                                    // If any checkbox is checked, display the Dayboxm element

                                                    document.getElementById("Dayboxth").style.display = "block";

                                                    document.getElementById("day4").style.display = "none";

                                                    return; // Exit the function if any checkbox is checked

                                                }

                                            }

                                            // If no checkbox is checked, hide the Dayboxm element

                                            document.getElementById("Dayboxth").style.display = "none";

                                            document.getElementById("day4").style.display = "block";

                                        }



                                        // Call the function initially to check the state of the checkboxes for Dayboxm

                                        checkIfAnyCheckedForDayboxth();



                                        // Add event listeners to all relevant checkboxes to call the function when they change for Dayboxm

                                        var checkboxesDayboxth = document.querySelectorAll('[name^="Mon5"], [name^="Tue5"], [name^="Wed5"], [name^="Thu5"], [name^="Fri5"], [name^="Sat5"], [name^="Sun5"]');

                                        checkboxesDayboxth.forEach(function(checkbox) {

                                            checkbox.addEventListener('change', checkIfAnyCheckedForDayboxth);

                                        });





                                        // Function to check if any of the checkboxes from Monday to Sunday are checked for Dayboxf

                                        function checkIfAnyCheckedForDayboxf() {

                                            var checkboxes = document.querySelectorAll('[name^="Mon6"], [name^="Tue6"], [name^="Wed6"], [name^="Thu6"], [name^="Fri6"], [name^="Sat6"], [name^="Sun6"]');

                                            for (var i = 0; i < checkboxes.length; i++) {

                                                if (checkboxes[i].checked) {

                                                    // If any checkbox is checked, display the Dayboxm element

                                                    document.getElementById("Dayboxf").style.display = "block";

                                                    document.getElementById("day5").style.display = "none";

                                                    return; // Exit the function if any checkbox is checked

                                                }

                                            }

                                            // If no checkbox is checked, hide the Dayboxm element

                                            document.getElementById("Dayboxf").style.display = "none";

                                            document.getElementById("day5").style.display = "block";

                                        }



                                        // Call the function initially to check the state of the checkboxes for Dayboxm

                                        checkIfAnyCheckedForDayboxf();



                                        // Add event listeners to all relevant checkboxes to call the function when they change for Dayboxm

                                        var checkboxesDayboxf = document.querySelectorAll('[name^="Mon6"], [name^="Tue6"], [name^="Wed6"], [name^="Thu6"], [name^="Fri6"], [name^="Sat6"], [name^="Sun6"]');

                                        checkboxesDayboxf.forEach(function(checkbox) {

                                            checkbox.addEventListener('change', checkIfAnyCheckedForDayboxf);

                                        });

                                    </script>



                                    </br>



                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 week">

                                        

                                    </div>

                                    @endif



                                    <div class="responsibility">

                                        <div class="form-group">

                                            <div class="col-md-12">

                                                <div class="table-responsive">

                                                    <table id="sampleTable2_wrapper"

                                                        class="table table-striped table-bordered customers"

                                                        style="width:100%">

                                                        <thead>

                                                            <tr style="text-align:center">

                                                                <th

                                                                    style="text-align:center;width:25px !important">

                                                                    No.</th>

                                                                <th

                                                                    style="text-align: center;width: 45px;">

                                                                    Creation Date</th>

                                                                <th

                                                                    style="text-align:center;width:75px !important">

                                                                    Frequency</th>

                                                                <th

                                                                    style="text-align:center;width:270px !important">

                                                                    Subject</th>

                                                                <th

                                                                    style="text-align:center;width:250px !important">

                                                                    Responsibility From</th>

                                                                <th

                                                                    style="text-align:center;width:60px !important">

                                                                    Check / Uncheck</th>

                                                                <th

                                                                    style="text-align:center;width:75px !important">

                                                                    Check Date</th>

                                                                <th

                                                                    style="text-align:center;width:60px !important">

                                                                    Action</th>

                                                            </tr>

                                                        </thead>

                                                        <tbody>

                                                            <?php $i = 1; ?>

                                                            <?php $resposibilty = DB::table('rules')->orderby('id','desc')->get(); ?>

                                                            @foreach ($resposibilty as $resposibilty1)

                                                                @if ($resposibilty1->type == 'Resposibilty' && $resposibilty1->employee_id == $emp->id)

                                                                    <?php $adminname = DB::table('users')

                                                                        ->select('mr', 'first_name', 'last_name')

                                                                        ->where('id', $rules1->created_by)

                                                                        ->first(); ?>

                                                                    <tr @if($resposibilty1->respon_type=='Regular') style="background:#b9f0b2 !important;border:1px solid !important;" @endif

                                                                        @if($resposibilty1->respon_type=='Monthly') style="background:#b2ddf0 !important;border:1px solid !important;" @endif >

                                                                        <td style="text-align:center;">

                                                                            {{ $i }}</td>

                                                                        <td style="text-align:center;">

                                                                            {!! $resposibilty1->date !!}</td>

                                                                        <td>{!! $resposibilty1->respon_type !!}</td>

                                                                        <td>{!! $resposibilty1->title !!}</td>



                                                                        <td><?php if (!empty($adminname)) {

                                                                             echo ucfirst($adminname->mr . ' ' . $adminname->first_name . ' ' . $adminname->last_name);

                                                                        } ?></td>

                                                                        <td style="text-align:center;">

                                                                            <center>

                                                                                @if ($resposibilty1->status == '2')

                                                                                    <img src="{{ URL::asset('public/img/green.jpg') }}"

                                                                                        alt=""

                                                                                        width="25">

                                                                                @else

                                                                                    <img src="{{ URL::asset('public/img/red.jpg') }}"

                                                                                        alt=""

                                                                                        width="25">

                                                                                @endif

                                                                            </center>

                                                                        </td>

                                                                        <?php $todaywork = DB::table('todays_work')->where('type','Resposibilty')->where('subject',$resposibilty1->title)->orderby('id','desc')->first(); ?> 

                                                                        <td style="text-align:center;">

                                                                            <?php if(isset($todaywork)){

                                                                                echo date('m/d/Y', strtotime($todaywork->updated_at));

                                                                            } else { ?>

                                                                            @if ($resposibilty1->rulesdate)

                                                                                {{ date('m/d/Y', strtotime($resposibilty1->rulesdate)) }}

                                                                            @endif

                                                                            <?php } ?>

                                                                        </td>

                                                                       <!--  <td style="text-align:center;">

                                                                            @if ($resposibilty1->rulesdate)

                                                                                {{ date('m/d/Y', strtotime($resposibilty1->rulesdate)) }}

                                                                            @endif

                                                                        </td> -->

                                                                        <td style="text-align:center;">

                                                                            <a href="{{ route('resposibilty.edit', $resposibilty1->id) }}" class="btn-action btn-view-edit " style="float: left;display: flex;justify-content: center;margin: 0;width: 100%;pointer-events:none;"><i class="fa fa-edit"></i></a>

                                                                            @if($resposibilty1->status!="2")

                                                                            <!-- <img src="{{asset('public/dashboard/images/newimage.gif')}}" alt="" width="50px"> -->

                                                                            @endif

                                                                        </td>

                                                                    </tr>

                                                                    <?php $i++; ?>

                                                                @endif

                                                            @endforeach

                                                        </tbody>

                                                    </table>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                    

                                </div>

                                

                                <div class="form-tab">

                                        

                                    <div class="col-xs-12">

                                        <div class="btn-box" style="margin-top: 20px;margin-bottom: 20px;">

                                            <ul>

                                                <li><button type="submit" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important">Save</button></li>

                                                <li><a href="{{ url('/employee/employeedashboard') }}" class="btn_new_cancel" style="padding:0px !important; width: 78px !important; height:26px !important">Cancel</a></li>

                                            </ul>                                           

                                        </div>

                                    </div>

                                </div>

                            </form>

                        </div>

                            <div class="tab-pane {{$active12}} other-tab" id="12" style="padding: 0;">

                                <div class="form-tab-title">



                                    <h4>Misc</h4>



                                </div>



                                <div class="responsibility-8">



                                    <div id="responsibility" class="other-box">



                                        <div class="tabbable-custom nav-justified">



                                       @php

                                                $conversation_tab = 'active';

                                                $notes_tab = '';

                                                $appointment_tab = '';

                                                $training_tab = '';



                                                if (request('active') == 2) {

                                                    $conversation_tab = '';

                                                    $notes_tab = 'active';

                                                }

                                            @endphp



                                            <!-- Start Tab -->



                                            <ul class="nav nav-tabs nav-tabs1 nav-justified " >



                                                <li class="{{$conversation_tab}}"> <a href="#conversation" data-toggle="tab"



                                                        class="tab_click tab_border_bottom" aria-expanded="true">



                                                        Conversation </a> </li>

                                                        <li class=""> <a href="#appointment" data-toggle="tab"



                                                        class="tab_click tab_border_bottom" aria-expanded="true">



                                                        Appointment  </a> </li>



                                                <li class="{{$notes_tab}}"> <a href="#note1" data-toggle="tab"



                                                        class="tab_click tab_border_bottom" aria-expanded="true">



                                                        Note </a> </li>

                                                        <li> <a href="#training" data-toggle="tab"



                                                            class="tab_click tab_border_bottom" aria-expanded="true">



                                                            Training  </a> </li>



                                                <!--<li> <a href="#per_note" data-toggle="tab" class="tab_click"> Permenant Note </a> </li>-->



                                                <!--<li> <a href="#holiday" data-toggle="tab" class="tab_click" aria-expanded="true"> Benefits</a> </li>-->



                                            </ul>







                                            <!-- End Tab -->



                                            <div class="tab-content">



                                                <!-- Start Company Info Tab -->



                                                <div class="tab-pane {{$conversation_tab}}" id="conversation">



                                                    <div class="form-tab-title"



                                                        style="margin-bottom: 5px !important;">



                                                        <h4>Conversation History</h4>



                                                    </div>







                                                    <div class="col-md-12 col-sm-12 col-xs-12 text-right">



                                                        <div class="clear"></div>

                                                        <div class="table-responsive">



                                                        <table class="table table-hover table-bordered dataTable no-footer text-left" id="coversationtable">



                                                            <thead class="table-thead">



                                                                <tr>



                                                                    <th style="width: 30px;">No.</th>

                                                                    <th style="width: 80px;">Date - Day - Time</th>

                                                                    <th style="width: 70px;">Related to</th>

                                                                    <th style="width: 200px;">Notes</th>

                                                                    <th style="width: 50px;" class="noExport">Action</th>



                                                                </tr>



                                                            </thead>



                                                            <tbody>



                                                                @foreach ($conversations as $key => $conv)



                                                                    <tr>



                                                                        <td style="text-align:center;">



                                                                            {{ ++$key }}



                                                                        </td>



                                                                        <td style="text-align:center;">



                                                                            {{ date('m/d/Y',strtotime($conv->creattiondate ))}} -



                                                                            {{ $conv->day }} - {{ $conv->time }}



                                                                        <td>



                                                                            {{ $conv->conrelatedname }}



                                                                        </td>



                                                                        <td>



                                                                            {{ $conv->connotes }}



                                                                        </td>



                                                                        <td class="action"



                                                                            style="text-align:center;vertical-align:middle;">



                                                                            <span>



                                                                                @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1') 

                                                                                   <a class="btn-action btn-view-edit"



                                                                                    class="getempuserConv"



                                                                                    href="javascript:void(0)"



                                                                                    onclick="getConvrsationsheet({{ $conv->id }});"



                                                                                    data-id="{{ $conv->id }}"><i



                                                                                        class="fa fa-edit"></i></a>

                                                                                @else



                                                                                @if($userrights->edit_con_sheet == '1')

                                                                                <a class="btn-action btn-view-edit"



                                                                                    class="getempuserConv"



                                                                                    href="javascript:void(0)"



                                                                                    onclick="getConvrsationsheet({{ $conv->id }});"



                                                                                    data-id="{{ $conv->id }}"><i



                                                                                        class="fa fa-edit"></i></a>

                                                                                @else

                                                                                       <a class="btn-action btn-view-edit"



                                                                                    class="getempuserConv"



                                                                                    href="#" data-toggle="modal" data-target="#UserrightsModal"><i



                                                                                        class="fa fa-edit"></i></a>

                                                                                @endif

                                                                                @endif

                                                                                  @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1') 

                                                                                <a class="btn-action btn-delete"



                                                                                    href="javascript:void(0)"



                                                                                    onclick="getConvrsationsheetData({{ $conv->id }});"





                                                                                    data-id="{{ $conv->id }}"><i



                                                                                        class="fa fa-trash"></i></a>

                                                                                    @else

                                                                                    @if($userrights->delete_con_sheet == '1')

                                                                                    <a class="btn-action btn-delete"



                                                                                    href="javascript:void(0)"



                                                                                    onclick="getConvrsationsheetData({{ $conv->id }});"





                                                                                    data-id="{{ $conv->id }}"><i



                                                                                        class="fa fa-trash"></i></a>

                                                                                    @else

                                                                                         <a class="btn-action btn-delete"



                                                                                    href="#"  data-toggle="modal" data-target="#UserrightsModal"><i



                                                                                        class="fa fa-trash"></i></a>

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



                                                </div>

                                                <div class="tab-pane" id="appointment">

                                                    <div class="form-tab-title"

                                                        style="margin-bottom: 5px !important;position: relative;">

                                                        <h4>Appointment</h4>

                                                        

                                                    </div>



                                                    <div class="col-md-12 col-sm-12 col-xs-12 text-right">

                                                        <div class="clear"></div>

                                                        <div class="table-responsive">

                                                            <table class="table table-bordered" id="appointment1">

                                                                <thead>

                                                                    <tr>

                                                                        <th>No</th>

                                                                        <th>Priority</th>

                                                                        <th>Appt. Date</th>

                                                                        <th>Appt. Time</th>

                                                                        <th>Type</th>

                                                                        <th>Client Name</th>

                                                                        <th>Regards</th>

                                                                        <th>Appt. With</th>

                                                                        <th>Appointment By</th>

                                                                    </tr>

                                                                </thead>

                                                                <tbody>

                                                                    <?php

                                                                    $appoinment = DB::table('appointment')->where('appointment_by','employee')->get();



                                                                    ?>

                                                                    <?php if (count($appoinment) > 0) { ?>

                                                                    <?php

                                                                        $j = 1;





                                                                        foreach ($appoinment as $row) {



                                                                    ?>

                                                                    <tr>

                                                                        <td class="text-center" style="text-align:center;"><?= $j ?></td>

                                                                        <td class="text-center" >{{ $row->priority }}</td>

                                                                        <td class="text-center" style="text-align:center;">{{ date('m/d/Y',strtotime($row->startdate ))}} -



                                                                            <br /> {{ date('m/d/Y',strtotime($row->enddate ))}}</td>

                                                                        <td class="text-center" style="text-align:center;">{{ $row->starttime }} / <br>



                                                                            {{ $row->endtime }}</td>

                                                                        <td class="text-center"><span



                                                                                data-toggle="tooltip" data-placement="top"



                                                                                title="{{ $row->work_type }}">{{ $row->work_type }}</span>



                                                                        </td>

                                                                        <td class="">

                                                                         



                                                                            <b>New Client :</b>

                                                                            {{ $row->first_name }} {{ $row->last_name }}

                                                                            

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



                                                                                ->select('employee_id', 'fname', 'mname', 'lname') 



                                                                                ->where('id', '=', $row->appo_with)



                                                                                ->first();



                                                                            if ($emp_details) {

                                                                                echo $emp_details->fname . ' ' . $emp_details->mname . ' ' . $emp_details->lname;

                                                                            } else {

                                                                                echo "Employee detail not found";

                                                                            }



                                                                            ?>



                                                                        </td>

                                                                        <td><?php

                                                                            if ($row->appointment_by == '') {



                                                                                echo 'New Client';

                                                                            } else {



                                                                                echo $row->appointment_by;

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

                                                                </tbody>

                                                            </table>

                                                        </div>

                                                    </div>

                                                </div>

                                                

                                                <div class="tab-pane" id="training">

                                                    <div class="form-tab-title"

                                                        style="margin-bottom: 5px !important;position: relative;">

                                                        <h4>Traning</h4>

                                                    </div>



                                                    <div class="col-md-12 col-sm-12 col-xs-12 text-right">

                                                        <div class="clear"></div>

                                                        <div class="table-responsive">

                                                        <table class="table table-hover table-bordered dataTable no-footer text-left" id="trainingtable">

                                                            <thead class="table-thead">

                                                                <tr>

                                                                    <th style="width: 20px;">No.</th>

                                                                    <th style="width: 150px;">Title</th>

                                                                    <th style="width: 360px;">Description</th>

                                                                    <th style="width: 70px;">Status</th>

                                                                    <th style="width: 30px;">Action</th>

                                                                    

                                                                </tr>

                                                            </thead>

                                                            <tbody>



                                                            <?php

                                                            $training = DB::table('training')->get();



                                                            ?>

                                                                <?php $clw = 0; ?>

                                                                @foreach ($training as $sli)

                                                                    <tr>

                                                                        <td style="text-align:center;">

                                                                            {{ $loop->index + 1 }}</td>

                                                                        <td style="text-align:left;">

                                                                            {!! $sli->name !!}</td>

                                                                        <td style="text-align:left;">

                                                                            <p><? if (strlen($sli->description) > 200) {

                                                                                    echo substr(ucfirst($sli->description), 0, 200) . '.....';

                                                                                } else {

                                                                                    echo ucfirst($sli->description);

                                                                                } ?>

                                                                            </p>

                                                                        </td>

                                                                        <td style="text-align:left; ">

                                                                            @if ($sli->accepted_status == 1)

                                                                                <i class="fa fa-check"

                                                                                    style="color: #00ff2a !important;"></i> Accepted

                                                                            @else

                                                                                <i class="fa fa-times"

                                                                                    style="color: red;"></i> Not

                                                                                Accepted

                                                                            @endif

                                                                        </td>

                                                                        <td style="text-align:center; ">

                                                                        <a class="btn-action btn-view-edit ApproveTraining" href="#" data-id="{{ $sli->id }}"><i class="fa fa-edit"></i></a>

                                                                    </td>

                                                                    </tr>

                                                                    <?php $clw++; ?>

                                                                @endforeach

                                                            </tbody>

                                                        </table>

                                                        </div>

                                                    </div>

                                                </div>

                                                      

                                                <div class="tab-pane {{$notes_tab}}" id="note1">



                                                    <div class="tabbable-custom nav-justified">

                                        

                                                        <!-- Start Tab -->



                                                        <ul class="nav nav-tabs " role="tablist" style="width: 100%;">



                                                            <li class="active"> <a href="#temp_note"



                                                                    data-toggle="tab" class="tab_click"



                                                                    aria-expanded="true"> Temporary Note </a> </li>



                                                            <li> <a href="#per_note" data-toggle="tab"



                                                                    class="tab_click" aria-expanded="true">



                                                                    Permenant Note </a> </li>



                                                        </ul>



                                                        <!-- End Tab -->



                                                        <div class="tab-content">



                                                            <!-- Start Company Info Tab -->



                                                            <div class="tab-pane active" id="temp_note">



                                                                <div class="col-md-12 col-sm-12 col-xs-12">



                                                                    <div class="Branch"



                                                                        style="text-align:left; padding-left:15px;">



                                                                        <h1 class="text-center">Temporary Note</h1>



                                                                    </div>



                                                                </div>



                                                                <div class="col-md-12 col-sm-12 col-xs-12 text-right">



                                                                    <div class="clear"></div>

                                                                    <div class="table-responsive">

                                                                        <table class="table table-hover table-bordered dataTable no-footer text-left" id="notetable">



                                                                            <thead class="table-thead">



                                                                                <tr>



                                                                                    <th style="width: 20px;">No.</th>



                                                                                    <th style="width: 80px;">Date - Day - Time



                                                                                    </th>



                                                                                    <th style="width: 60px;">Types of Notes</th>



                                                                                    <th style="width: 300px;">Notes</th>



                                                                                    <th style="width: 50px;" class="noExport">



                                                                                        Action</th>



                                                                                </tr>



                                                                            </thead>



                                                                            <tbody>

                                                                            <?php

                                                                                        $index = 1;

                                                                                        ?>

                                                                                @foreach ($notes->where('notesrelatedcat', 'Temporary Note') as $key => $note)

                                                                            <tr>



                                                                                <td style="text-align:center;">



                                                                                {{$index}}



                                                                                </td>



                                                                                <td  style="text-align:center;">



                                                            {{ date('m/d/Y',strtotime($note->creattiondate ))}} -



                                                            {{ $note->noteday }} -



                                                            {{ $note->notetime }}



                                                        <td>



                                                            {{ $note->notesrelatedcat }}



                                                        </td>



                                                        <td>



                                                            {{ $note->notes }}



                                                        </td>



                                                        <td class="action" style="text-align:center;vertical-align:middle;">



                                                            <span>

                                                                @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')

                                                                <a class="btn-action btn-view-edit" class="getempuserConv" href="javascript:void(0)" onclick="getNotesheet({{ $note->id }})" data-id="{{ $note->id }}"><i class="fa fa-edit"></i></a>

                                                                @else

                                                                @if($userrights->edit_notes=='1')

                                                                <a class="btn-action btn-view-edit" class="getempuserConv" href="javascript:void(0)" onclick="getNotesheet({{ $note->id }})" data-id="{{ $note->id }}"><i class="fa fa-edit"></i></a>

                                                                @else

                                                                <a class="btn-action btn-view-edit" class="" href="#" data-toggle="modal" data-target="#UserrightsModal" ><i class="fa fa-edit"></i></a>

                                                                @endif

                                                                @endif

                                                                @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')

                                                                <a class="btn-action btn-delete" href="javascript:void(0)" onclick="getDeleteNoteData({{ $note->id }});" data-id="{{ $note->id }}"><i class="fa fa-trash"></i></a>

                                                                @else

                                                                @if($userrights->delete_notes=='1')

                                                                <a class="btn-action btn-delete" href="javascript:void(0)" onclick="getDeleteNoteData({{ $note->id }});" data-id="{{ $note->id }}"><i class="fa fa-trash"></i></a>

                                                                @else

                                                                 <a class="btn-action btn-delete" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash"></i></a>

                                                                @endif

                                                                @endif 



                                                            </span>



                                                        </td>



                                                    </tr>

                                                    <?php $index++; ?>



                                                    @endforeach



                                                    </tbody>



                                                    </table>



                                            </div>

                                        </div>



                                    </div>



                                    <div class="tab-pane" id="per_note">



                                        <div class="col-md-12 col-sm-12 col-xs-12">



                                            <div class="Branch" style="text-align:left; padding-left:15px;">



                                                <h1 class="text-center">Permenant Note</h1>



                                            </div>



                                        </div>



                                        <div class="col-md-12 col-sm-12 col-xs-12 text-right">



                                            <div class="clear"></div>

                                            <div class="table-responsive">

                                                <table class="table table-hover table-bordered dataTable no-footer text-left" id="note2">



                                                    <thead class="table-thead">



                                                        <tr>

                                                        <th style="width: 20px;">No.</th>



                                                        <th style="width: 170px;">Date - Day - Time



                                                        </th>



                                                        <th style="width: 60px;">Types of Notes</th>



                                                        <th style="width: 400px;">Notes</th>



                                                        <th style="width: 50px;" class="noExport">



                                                            Action</th>

                                                            



                                                        </tr>



                                                    </thead>



                                                    <tbody>

                                                        <? $index = 1 ?>



                                                        @foreach ($notes->where('notesrelatedcat', 'Permenant Note') as $key => $note)



                                                        <tr>



                                                            <td  style="text-align:center;">



                                                                {{ $index }}



                                                            </td>



                                                            <td  style="text-align:center;">



                                                                {{ date('m/d/Y',strtotime($note->creattiondate ))}} -



                                                                {{ $note->noteday }} -



                                                                {{ $note->notetime }}



                                                            <td>



                                                                {{ $note->notesrelatedcat }}



                                                            </td>



                                                            <td>



                                                                {{ $note->notes }}



                                                            </td>

                                                           

                                                                <!-- <td class="action" style="text-align:center; display: flex; margin-bottom: 10px;">

                                                                    <span> 

                                                                    <a class="btn-action btn-view-edit" class="getempuserConv" href="javascript:void(0)" onclick="getNotesheet({{ $note->id }});"

                                                                      data-id="{{ $note->id }}"><i class="fa fa-edit"></i>

                                                                    </a> 



                                                                    <a class="btn-action btn-delete" href="javascript:void(0)" onclick="getDeleteNoteData({{ $note->id }});"

                                                                        data-id="{{ $note->id }}"><i class="fa fa-trash"></i></a>

                                                                        </span>

                                                                </td> -->

                                                                <td class="action"



                                                                            style="text-align:center;vertical-align:middle;">



                                                                            <span>

                                                                            @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')

                                                                                <a class="btn-action btn-view-edit"



                                                                                    class="getempuserConv"



                                                                                    href="javascript:void(0)"



                                                                                    onclick="getNotesheet({{ $note->id }});"



                                                                                    data-id="{{ $note->id }}"><i



                                                                                        class="fa fa-edit"></i></a>

                                                                            @else

                                                                            @if ($userrights->edit_notes=='1')

                                                                               <a class="btn-action btn-view-edit"



                                                                                    class="getempuserConv"



                                                                                    href="javascript:void(0)"



                                                                                    onclick="getNotesheet({{ $note->id }});"



                                                                                    data-id="{{ $note->id }}"><i



                                                                                        class="fa fa-edit"></i></a>

                                                                            @else

                                                                               <a class="btn-action btn-view-edit"                             



                                                                                    href="#"  data-toggle="modal" data-target="#UserrightsModal" ><i



                                                                                        class="fa fa-edit"></i></a>

                                                                            @endif 

                                                                            @endif    

                                                                             @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')

                                                                                <a class="btn-action btn-delete"



                                                                                    href="javascript:void(0)"



                                                                                    onclick="getDeleteNoteData({{ $note->id }});"





                                                                                    data-id="{{ $note->id }}"><i class="fa fa-trash"></i></a>

                                                                            @else

                                                                            @if($userrights->delete_notes=='1')

                                                                             <a class="btn-action btn-delete"



                                                                                    href="javascript:void(0)"



                                                                                    onclick="getDeleteNoteData({{ $note->id }});"





                                                                                    data-id="{{ $note->id }}"><i



                                                                                        class="fa fa-trash"></i></a>

                                                                            @else



                                                                             <a class="btn-action btn-delete"



                                                                                    href="" data-toggle="modal" data-target="#UserrightsModal" ><i



                                                                                        class="fa fa-trash"></i></a>

                                                                            @endif

                                                                            @endif 





                                                                            </span>



                                                                        </td>

                                                        </tr>

                                                        <? $index++ ?>



                                                        @endforeach



                                                    </tbody>

                                                </table>

                                            </div>

                                        </div>

                                    </div>

                            </div>

                        </div>

                    </div>

                    <div class="tab-pane"></div>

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







</div>



</div>



</div>



<!-- END MAIN -->



<!-- Open modal for view PDF document -->



<div id="certificateModal" class="modal fade" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">



    <div class="modal-dialog" role="document" style="margin-left:0px;">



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





<!-- Modal Convesation Start-->



<div id="myModalcustomershseetAdd" class="modal fade" role="dialog" style="padding-right: 0;">



    <div class="modal-dialog">



        <form method="post" id="saveConversation" action="{{ route('employee.empaddcoversationsheet') }}" class="form-horizontal" enctype="multipart/form-data">



            {{ csrf_field() }}







            <!-- Modal content-->



            <div class="modal-content">



                <div class="modal-header icon-header">

                    <h4 class="modal-title">Add Conversation Sheet</h4>

                    <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>

                </div>



                <div class="modal-body" style="width:100%;">

                    <div class="row mt-3">

                        <div class="form-group">

                            <div class="row">

                                <label class="control-label col-md-4 text-right"><strong>Date:</strong></label>

                                <div class="col-md-7">

                                    <!--<input type="text" class="form-control effective_date2"/>-->

                                    <input type="text" name="date" id="date" class="form-control" value="{{ date('m/d/Y') }}" placeholder="Date" readonly>

                                </div>

                            </div>

                        </div>



                        <div class="form-group">

                            <div class="row">

                                <label class="control-label col-md-4 text-right"><strong>Day:</strong></label>

                                <div class="col-md-7">

                                    <input type="text" name="day" id="day" class="form-control" placeholder="Day" value="{{ date('l') }}" readonly>

                                </div>

                            </div>

                        </div>



                        <div class="form-group">

                            <div class="row">

                                <label class="control-label col-md-4"><strong>Time:</strong></label>

                                <div class="col-md-7">

                                    <input type="text" name="time" id="time" class="form-control" value="{{ date('g:i a') }}" placeholder="Time" readonly>

                                </div>

                            </div>

                        </div>





                        <div class="form-group">

                            <div class="row">

                                <label class="control-label col-md-4 text-right"><strong>Select:</strong></label>

                                <div class="col-md-7">



                                    <select class="form-control fsc-input" name="type_user_add" id="type_user_add" required>

                                        <option>Select</option>

                                        <option>EE-User</option>

                                        <option>Insurance Company</option>

                                        <option>Customer</option>

                                        <option>Agent/Broker</option>

                                    </select>

                                    

                                </div>

                            </div>

                        </div>

                        <div class="form-group">

                            <div class="row">

                                <label class="control-label col-md-4"><strong>Related to:</strong></label>

                                <div class="col-md-4">



                                    <select class="form-control conrelatednam" name="conrelatedname" id="conrelatedname" required>

                                        <option value="">Select</option>

                                        @foreach (DB::table('relatednames')->get() as $relatedNames)

                                        <option value="{{ $relatedNames->relatednames }}">

                                            {{ $relatedNames->relatednames }}

                                        </option>

                                        @endforeach

                                    </select>



                                    @if ($errors->has('conrelatedname'))

                                    <span class="help-block">

                                        <strong>{{ $errors->first('conrelatedname') }}</strong>

                                    </span>

                                    @endif

                                </div>

                                <div class="col-lg-1 purchase_estimate_date-asteriskconrelatednam error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                                <div class="col-md-2" style="display: flex;">

                                    <a class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModal" class="redius"><i class="fa fa-plus"></i></a> &nbsp;&nbsp;&nbsp;

                                    <a class="btn btn-primary modalConveration" data-toggle="modal" data-target="#basicExampleModal3" class="redius"><i class="fa fa-minus"></i></a>

                                </div>

                            </div>

                        </div>

                        <div class="form-group{{ $errors->has('conrelatedname') ? ' has-error' : '' }}">

                            <div class="">

                            </div>

                        </div>



                        <div class="form-group" id="employeeuserid_add" style="display:none;">

                            <div class="row">

                                <label class="control-label col-md-4 text-right"><strong>EE-User:</strong></label>

                                <div class="col-md-7">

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

                        <div class="form-group" id="insurancecompanyid_add" style="display:none;">

                            <div class="row">

                                <label class="control-label col-md-4 text-right"><strong>Insurance Company :</strong></label>

                                <div class="col-md-7">

                                    <select class="form-control" name="insurancecompanyid">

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

                                <div class="col-md-7">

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

                        <div class="form-group" id="agentbrokerid_add" style="display:none;">



                            <div class="row">



                                <label class="control-label col-md-4 text-right"><strong>Agent



                                        / Broker:</strong></label>



                                <div class="col-md-7">



                                    <select class="form-control" name="agentbrokerid">



                                        <option value="">Select</option>



                                        @foreach ($agentBroker as $agent)



                                        <option value="{{ $agent->id }}">{{ $agent->fname }}



                                            {{ $agent->mname }} {{ $agent->lname }}

                                        </option>



                                        @endforeach



                                    </select>



                                </div>







                            </div>



                        </div>

                        <div class="form-group">



                            <div class="row">



                                <label class="control-label col-md-4"><strong>Conversation:</strong></label>



                                <div class="col-md-7">



                                    <textarea rows="3" cols="12" class="form-control" name="condescription"> </textarea>



                                </div>



                            </div>



                        </div>

                        <div class="form-group">



                            <div class="row">



                                <label class="control-label col-md-4"><strong>Note:</strong></label>



                                <div class="col-md-7">



                                    <textarea rows="3" cols="12" class="form-control" name="connotes"> </textarea>



                                </div>



                            </div>



                        </div>

                        <div class="form-tab">

                            <div class="col-md-7 col-md-offset-3">

                                <div class="btn-box" style="justify-content: center;">

                                    <button type="submit" class="btn_new_save" id="recInserts" style="margin-left: -104px;padding:0px !important; width:78px !important; height:26px !important">Save</button>

                                    <a class="btn_new_cancel" data-dismiss="modal" style="margin-left: -67px;padding:0px !important; width: 78px !important; height:26px !important">Cancel</a>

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





<!-- conversation sheet edit -->

<div id="myModalcustomershseetedit" class="modal fade" role="dialog" style="z-index: 1050;">

    <div class="modal-dialog" style="width:100%; max-width:800px;">

        <form method="post" id="saveConversation" action="{{ route('employee.updatecoversationsheet1') }}" class="form-horizontal" enctype="multipart/form-data">

            {{ csrf_field() }}

            <input type="hidden" name="cs_id" id="connotes_id" value="">

            <!-- Modal content-->

            <div class="modal-content">

                <div class="modal-header">

                    <h4 class="modal-title">Edit Conversation Sheet</h4>

                    <button type="button" class=" close close-btn" data-dismiss="modal">&times;</button>

                </div>

                <div class="modal-body" style="width:100%;">



                        <div class="form-group  ">                     

                            <label class="control-label col-md-2 col-xs-12 text-right ws-n"><strong>Date:</strong></label>

                            <div class="col-md-3 col-xs-4">

                                <!--<input type="text" class="form-control effective_date2"/>-->

                                <input type="text" name="date" id="con_date" class="form-control" value="{{ date('m/d/Y') }}" placeholder="Date" readonly>

                            </div>  

                    

                            <label class="control-label col-md-1 col-xs-12 text-right px-0 ws-n"><strong>Day:</strong></label>

                            <div class="col-md-2 col-xs-4">

                                <input type="text" name="day" id="con_day" class="form-control" placeholder="Day" value="{{ date('l') }}" readonly style="padding-right: 0;">

                            </div>                  

                                                      

                            <label class="control-label col-md-1 col-xs-12 text-right px-0 ws-n"><strong>Time:</strong></label>

                            <div class="col-md-2 col-xs-4">

                                <input type="text" name="time" id="con_time" class="form-control" value="{{ date('g:i a') }}" placeholder="Time" readonly>

                            </div>                        

                            

                        </div>

                        <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  ">                            

                            <label class="control-label col-md-2 text-right"><strong>Select:</strong></label>

                            <div class="col-md-3">

                                

                                    <select class="form-control fsc-input type_users" name="type_user" id="type_user_edit_conversation" disabled>

                                        <option>Select</option>

                                        <option value="EE-User">Employee / User</option>

                                        <option value="Insurance Company">Insurance Company</option>

                                        <option value="Customer">Customer</option>

                                        <option value="Agent/Broker">Agent / Broker</option>

                                    </select>

                                    <input type="hidden" id="edittype_user_edit_conversation" name="edittype_user_edit_conversation" value>

                                

                                @if ($errors->has('type_user'))

                                <span class="help-block">

                                    <strong>{{ $errors->first('type_user') }}</strong>

                                </span>

                                @endif

                            </div>

                           

                            <div class="col-md-2 col-xs-12 pm-btn" style="display: flex;justify-content: end;">

                                <a class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModal" class="redius"><i class="fa fa-plus"></i></a> &nbsp;&nbsp;&nbsp;

                                <a class="btn btn-primary modalConveration" data-toggle="modal" data-target="#basicExampleModal3" class="redius"><i class="fa fa-minus"></i></a>

                            </div>

                        </div>

                       

                        <div class="form-group" id="employeeuserid_ins">                            

                            <label class="control-label col-md-2 text-right "><strong>EE-User:</strong></label>

                            <div class="col-md-9">

                                <select class="form-control" name="employeeuserids" id="employeeuserid" disabled>

                                    <option value="">Select</option>

                                    @foreach ($listemployeeuser as $employee)

                                        <option value="{{ $employee->id }}">{{ $employee->fname }}

                                            {{ $employee->mname }} {{ $employee->lname }}

                                        </option>

                                    @endforeach

                                </select>

                                <!-- <input type="hidden" id="employeeuserid" name="employeeuserid" value> -->

                            </div>                           

                        </div>

                        <input type="hidden" id="editemployeeuserid" name="editemployeeuserid" value>

                        

                        

                        <input type="hidden" id="editagentbrokerid" name="editagentbrokerid" value>

                        <input type="hidden" id="editinsurancecompanyid" name="editinsurancecompanyid" value>

                        <input type="hidden" id="editcustomerid" name="editcustomerid" value>

                        <!--<input type="hidden" id="editagentbrokerid" name="editagentbrokerid" value>-->

                        <div class="form-group">                         

                            <label class="control-label col-md-2 text-right "><strong>Conversation:</strong></label>

                            <div class="col-md-9">

                            <select class="form-control" name="conrelatedname" id="conrelatedname_edit_conversation" required>

                                <option value="">Select</option>

                                @foreach (DB::table('relatednames')->get() as $relatedNames)

                                <option value="{{ $relatedNames->relatednames }}">

                                    {{ $relatedNames->relatednames }}

                                </option>

                                @endforeach

                            </select>

                            </div>                           

                        </div>



                        <div class="form-group">

                            <label class="control-label col-md-2 text-right">

                                <strong>With Whom:</strong>

                            </label>

                            <div class="col-md-9">

                            <select type="text" class="form-control valid" name="withwhom" id="addwithwhoms_edit1" style="width: 100%;" aria-invalid="false">

                                <option value="">Select</option>

                                <option value="Other">Other</option>

                            </select>

                            </div>

                        </div>



                        <div class="form-group" id="othername_edit1" style="display: none;">

                            <label class="control-label col-md-2 text-right"><strong>Other Name:</strong></label>

                            <div class="col-md-9">

                                <input type="text" class="form-control" id="other_name" name="othername">

                            </div>

                        </div>



                        <div class="form-group">                        

                            <label class="control-label col-md-2 text-right "><strong>Note:</strong></label>

                            <div class="col-md-9">

                                <textarea rows="3" cols="12" class="form-control" id="connotes_edit" name="connotes"> </textarea>

                            </div>                           

                        </div>

                    

                </div>



                <div class="modal-footer">

                    <div class="col-xs-12">

                        <div class="btn-box" style="justify-content: center;">

                            <ul>

                                <li><input class="btn_new_save btn-primary1" id="recInserts" type="submit" name="submit" value="Save" style="margin: 0 !important;"></li>

                                <li><a class="btn_new_cancel" data-dismiss="modal">Cancel</a></li>

                            </ul>        

                        </div>

                    </div>

                    



                </div>



            </div>

        </form>

    </div>

</div>



<!--Modal Notes Start-->



<div id="myModalnotesedit" class="modal fade" role="dialog" style="z-index: 1050; padding-right:0;">

    <div class="modal-dialog" style="width:100%; max-width:800px;">

        <form method="post" id="saveNotes" action="{{ route('employee.updatenotesheet1') }}" class="form-horizontal" enctype="multipart/form-data">

            {{ csrf_field() }}

            <input type="hidden" name="edit_notes_id" id="edit_notes_id" value="">

            <!-- Modal content-->

            <div class="modal-content">

                <div class="modal-header">

                    <h4 class="modal-title"> Note</h4>

                    <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>

                </div>

                <div class="modal-body" style="width:100%;">

                   

                        <div class="form-group">                            

                            <label class="control-label col-md-2 col-xs-12 text-right ws-n"><strong>Date:</strong></label>

                            <div class="col-md-3 col-xs-4">

                                <!--<input type="text" class="form-control effective_date2"/>-->

                                <input type="text" name="notedate" id="note_date" class="form-control" value="{{ date('m/d/Y') }}" placeholder="Date" readonly>

                            </div>               

            

                            <label class="control-label col-md-1 col-xs-12 text-right px-0 ws-n"><strong>Day:</strong></label>

                            <div class="col-md-2 col-xs-4">

                                <input type="text" name="noteday" id="note_day" class="form-control" placeholder="Day" value="{{ date('l') }}" readonly>

                            </div>

                    

                            <label class="control-label col-md-1 col-xs-12 text-right px-0 ws-n"><strong>Time:</strong></label>

                            <div class="col-md-2 col-xs-4">

                                <input type="text" name="notetime" id="note_time" class="form-control" value="{{ date('g:i a') }}" placeholder="Time" readonly>

                            </div>

                        

                        </div>



                        <div class="form-group{{ $errors->has('notesrelated') ? ' has-error' : '' }}">

                        

                            <label class="control-label col-md-2 text-right"><strong>Select:</strong></label>

                            <div class="col-md-3">



                                <select class="form-control fsc-input" name="notetype_user" id="note_type_user_edit" disabled>

                                    <option>Select</option>

                                    <option value="EE-User">Employee / User</option>

                                    <option value="Insurance Company">Insurance Company</option>

                                    <option value="Customer">Customer</option>

                                    <option value="Agent/Broker">Agent / Broker</option>

                                </select>

                                <input type="hidden" id="editnote_type_user_edit" name="editnote_type_user_edit" value>



                            </div>



                            <label class="control-label col-md-1 col-xs-12 text-right ws-n px-0"><strong>Related to :</strong></label>

                            <div class="col-md-3">



                                <select class="form-control" name="noterelated" id="note_relatedname_edit" required>

                                    <option>Select</option>

                                    @foreach ($notesRelated as $notesRelated)

                                    <option value="{{ $notesRelated->notesrelated }}">

                                        {{ $notesRelated->notesrelated }}

                                    </option>

                                    @endforeach

                                </select>



                                @if ($errors->has('notesrelated'))

                                <span class="help-block">

                                    <strong>{{ $errors->first('notesrelated') }}</strong>

                                </span>

                                @endif

                            </div>



                            <div class="col-md-2 col-xs-12 pm-btn" style="display: flex;justify-content: end;">

                            <a href="#" class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModalNotes" class="redius"><i class="fa fa-plus"></i></a>&nbsp;&nbsp;&nbsp;

                            <a href="#" class="btn btn-primary modalsubjects" data-toggle="modal" data-target="#basicExampleModal4" class="redius"><i class="fa fa-minus"></i></a>&nbsp;&nbsp;&nbsp;

                            </div>

                           

                        </div>



                        <div class="form-group" id="noteemployeeuserid">

                            <label class="control-label col-md-2 text-right "><strong>EE-User:</strong></label>

                            <div class="col-md-9">

                                <select class="form-control" name="notesemployeeuserid" id="editnotesemployeeuserid" style="pointer-events: none; appearance: none;">

                                    <option>Select</option>

                                    @foreach ($listemployeeuser as $employee)

                                    <option value="{{ $employee->id }}" <?php if($employee->id == Auth::user()->id) {  echo 'selected';  } ?>>{{ $employee->fname }}

                                        {{ $employee->mname }} {{ $employee->lname }}

                                    </option>

                                    @endforeach

                                </select>

                                <input type="hidden" id="editnoteemployeeuserid" name="editnoteemployeeuserid" value>

                            </div>

                        </div>



                        <input type="hidden" id="editnoteinsurancecompanyid" name="editnoteinsurancecompanyid" value>

                        <input type="hidden" id="editnotecustomerid" name="editnotecustomerid" value>

                        <input type="hidden" id="editnoteagentbrokerid" name="editnoteagentbrokerid" value>



                        <div class="form-group">

                            <label class="control-label col-md-2 text-right "><strong>Types

                                    of Note:</strong></label>

                            <div class="col-md-9">

                                <select class="form-control" name="notesrelatedcat" id="editnotesrelatedcat" required>

                                    <option>Permenant Note</option>

                                    <option>Temporary Note</option>

                                </select>

                            </div>

                           

                        </div>



                        <div class="form-group">

                            <label class="control-label col-md-2 text-right">

                                <strong>With Whom:</strong>

                            </label>

                            <div class="col-md-9">

                            <select type="text" class="form-control valid" name="withwhomnote" id="noteaddwithwhoms_edit1" aria-invalid="false">

                                <option value="">Select</option>

                                <option value="Other">Other</option>

                            </select>

                            </div>

                        </div>



                        <div class="form-group" id="noteothername_edit1" style="display: none;">

                            <label class="control-label col-md-2 text-right"><strong>Other Name:</strong></label>

                            <div class="col-md-9">

                                <input type="text" class="form-control" id="noteeditothername" name="noteothername">

                            </div>

                        </div>



                        <div class="form-group">

                            <label class="control-label col-md-2 text-right "><strong>Note:</strong></label>

                            <div class="col-md-9">

                                <textarea rows="3" cols="12" class="form-control" id="types_of_notes_edit" name="notes"> </textarea>

                            </div>

                        

                        </div>

                        <div class="form-group">

                            

                        </div>

                    

                </div>

                <div class="modal-footer">

                    <div class="col-xs-12">

                        <div class="btn-box" style="justify-content: center;">

                            <ul>

                                <li><input class="btn_new_save btn-primary1" id="recInsert2" type="submit" name="submit" value="Save" style="margin: 0 !important;"></li>

                                <li><a class="btn_new_cancel" data-dismiss="modal"  style="margin: 0 !important;">Cancel</a></li>

                            </ul>                            

                        </div>

                    </div>

                </div>

            </div>

        </form>

    </div>



</div>





<div id="alertss1" class="modal fade" role="dialog" >



        <div class="modal-dialog">



            <!-- Modal content-->



            <div class="modal-content" style="background-color: #ededed;">



                <div class="modal-header">



                    <button type="button" class="close close-success" data-dismiss="modal">&times;</button>



                    <h4 class="modal-title">Save</h4>



                </div>



                <div class="modal-body" style="text-align: center;">



                    <p>The password cannot be one of your last three passwords</p>



                </div>



                <div class="modal-footer" style="text-align: center;">



                    <button data-dismiss="modal" class="btn btn-default close-success" style="background-color: rgb(35 170 210 / 92%);">Close</button>







                </div>



            </div> 







        </div>



    </div>

<!-- Training -->

    <form method="post" class="form-horizontal" enctype="multipart/form-data" action="{{ route('employee.eupdatetraining') }}">

    {{ csrf_field() }}

    <div id="TrainingModal" class="modal fade" role="dialog">

        <div class="modal-dialog" style="width:700px;">

            <div class="modal-content">

                <div class="modal-header">

                    <h4 class="modal-title"><b>Training</b></h4>

                    <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>

                </div>

                <div class="modal-body">

                    <div style="max-width:700px; margin:0px auto;">

                        <div class="row">

                            <div class="col-md-12">

                                <div class="form-group">

                                    <div class="row">

                                        <label class="control-label col-md-3 text-right"><strong>Title

                                                :</strong></label>

                                        <div class="col-md-8">

                                            <input type="hidden" name="TrainingID" id="TrainingID" class="form-control">

                                            <input name="name" type="text" id="Trainingname" class="form-control" required="" readonly="">

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <div class="col-md-12">

                                <div class="form-group">

                                    <div class="row">

                                        <label class="control-label col-md-3 text-right"><strong>Description

                                                :</strong></label>

                                        <div class="col-md-8">

                                            <textarea name="description" id="Trainingdescription" class="form-control" readonly=""></textarea>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <div class="col-md-12">

                                <div class="form-group">

                                    <div class="row">

                                        <label class="control-label col-md-3 text-right"><strong>Accepted

                                                :</strong></label>

                                        <div class="col-md-8" style="margin-top: 8px;">

                                            <span class="AcceptedORNot"></span>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <div class="col-md-12">

                                <div class="form-group">

                                    <div class="row">

                                        <label class="control-label col-md-3"><strong>Confirm :</strong></label>

                                        <div class="col-md-8" style="margin-left: 0;">

                                            <input type="checkbox" class="none_benefit" id="confirmTraining" name="confirm" value="1" ;>

                                            <label for="confirmTraining" class="pull-left"> </label>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="modal-footer"style="padding: 10px;">

                            <div class="btn-box">

                                <ul>

                                    <li><input class="btn_new_save btn-primary1" id="recInsert" type="submit" name="submit" value="Save" style="padding: 0px !important;height: 26px !important;width: 78px !important;border-radius: 7px !important;margin: 0;"></li>

                                    <li><a class="btn_new_cancel" href="#" data-dismiss="modal">Close</a></li>

                                </ul>

                                <!-- <label class="control-label col-md-3" style="width:100px; text-align:right; padding-left:0px!important;"><strong>&nbsp;</strong></label>

                                <div class="col-md-2">

                                    

                                </div>

                                <div class="col-md-2">

                                    

                                </div> -->

                            </div>

                        </div>

                    </div>







                </div>





            </div>





        </div>







    </div>







</form>



<script>

$('.ApproveTraining').click(function() {

var id = $(this).attr('data-id');

$('#TrainingModal').modal('show');

$.get('{!! URL::to('geteTrainingdataemp') !!}?id=' + id,

    function(data)

    {

        if (data == "")

        {

        } else

        {

            $('#TrainingID').val(data.id);

            $('#Trainingname').val(data.name);

            $('#Trainingdescription').val(data.description);

            $('.AcceptedORNot').html('Not Accepted')

            if (data.accepted_status == 1)

            {

                $('.AcceptedORNot').html('Accepted')

            }

        }

    });

});

</script>

<script>



           

    $(document).ready(function() {

        var id = $(".countryId").val();

        if (id == 'USA') {

            $(".phone").mask("(999) 999-9999");



            $("#telephone1").mask("(999) 999-9999");

            $("#telephone2").mask("(999) 999-9999");



            $("#fax").mask("(999) 999-9999");

            $("#zip").mask("99999");

            

        } else if (id == 'IND') {

            $("#telephone1").mask("99999 99999");

            $("#telephone2").mask("99999 99999");



            $("#fax").mask("99999 99999");

            $("#zip").mask("999999");

           

        }



        var id3 = $('#telephone_type2').val();

        if (id3 == 'Office') {

            document.getElementById('ext2').removeAttribute('readonly');

            $('#ext2').val();

        } else {

            document.getElementById('ext2').readOnly = true;

            $('#ext2').val('');

        }







        var id2 = $('#telephone_type1').val();

        if (id2 == 'Office') {

            document.getElementById('ext1').removeAttribute('readonly');

            $('#ext1').val();

        } else {

            document.getElementById('ext1').readOnly = true;

            $('#ext1').val('');

        }



        $(document).on('change', '.countryId', function() {

            var id = $(this).val();

            if (id == 'USA') {

                $(".phone").mask("(999) 999-9999");



                $("#telephone1").mask("(999) 999-9999");

                $("#telephone2").mask("(999) 999-9999");

                $("#fax").mask("(999) 999-9999");

                $("#zip").mask("99999");

               

            } else if (id == 'IND') {

                $("#telephone1").mask("99999 99999");

                $("#telephone2").mask("99999 99999");

                $("#fax").mask("999 999 9999");

                $("#zip").mask("999999");

                

            }

        });

    });



    $(document).ready(function() {



        var dateInput = $('input[name="hiremonth"]'); // Our date input has the name "date"



        var container = $('.bootstrap-iso form').length > 0 ? $('.bootstrap-iso form').parent() : 'body';



        $('#hiremonth').datepicker({



            format: 'M-dd-yyyy',



            container: container,



            todayHighlight: true,



            autoclose: true,



            //startDate: new Date() // <-- THIS WORKS



        }).on('changeDate', function(selected) {



            console.log(selected);



            console.log($('#hiremonth').datepicker('getDate'));



            // var minDate = new Date(selected.date.valueOf());



            var minDate = $('#hiremonth').datepicker('getDate');



            var todayDate = new Date();



            $('#termimonth').datepicker('setStartDate', minDate);



        });







        $('#termimonth').datepicker({



            format: 'M-dd-yyyy',



            container: container,



            todayHighlight: true,



            autoclose: true,



            //startDate: new Date() // <-- THIS WORKS



        }).on('changeDate', function(selected) {



            if ($('#hiremonth').val() == "") {



                alert("Please enter Hire Date first.");



                $('#termimonth').val('');



                return false;



            } else {



                var minDate = $('#termimonth').datepicker('getDate');



                var todayDate = new Date();



                $('#rehiremonth').datepicker('setStartDate', minDate);



            }



        });







        $('#rehiremonth').datepicker({



            format: 'M-dd-yyyy',



            container: container,



            todayHighlight: true,



            autoclose: true,



            //startDate: new Date() // <-- THIS WORKS



        }).on('changeDate', function(selected) {



            if ($('#termimonth').val() == "") {



                alert("Please enter Termination Date first.");



                $('#rehiremonth').val('');



                return false;



            } else {



                var minDate = $('#rehiremonth').datepicker('getDate');



                var todayDate = new Date();



                $('#rehireyear').datepicker('setStartDate', minDate);



            }



        });







        $('#rehireyear').datepicker({



            format: 'M-dd-yyyy',



            container: container,



            todayHighlight: true,



            autoclose: true,



            //startDate: new Date() // <-- THIS WORKS



        }).on('changeDate', function(selected) {



            if ($('#rehiremonth').val() == "") {



                alert("Please enter Re-Hire Date first.");



                $('#rehireyear').val('');



                return false;



            }



        });



        // <-- SO DOES THIS



        if ($('#hiremonth').val() != '') {



            $('#hiremonth').datepicker().trigger('changeDate');



        }



        if ($('#termimonth').val() != '') {



            $('#termimonth').datepicker().trigger('changeDate');



        }



        if ($('#rehiremonth').val() != '') {



            $('#rehiremonth').datepicker().trigger('changeDate');



        }



        if ($('#rehireyear').val() != '') {



            $('#rehireyear').datepicker().trigger('changeDate');



        }







        $('#pay_scale').change(function() {



            $(this).val(parseFloat($(this).val()).toFixed(2));



        });



        $('#pay_scale').change();







    });



    // $(document).ready(function() {



    //     $(".openCertiModel").on('click', function() {



    //         var num = $(this).attr("num");



    //         var certi_file_name = num;



    //         $('.record_doc_title').html('Document');



    //         $('#certificateModal').modal({

    //             show: true

    //         });



    //         var certi_url = '{{URL::asset('

    //         public / employeeimage / ')}}/' + certi_file_name;







    //         $("#certificateModal > .modal-dialog > .modal-content > .modal-body").css({

    //             "width": '100%',

    //             "height": '500px'

    //         });



    //         $("#certificateModal > .modal-dialog").css({

    //             "width": '100%',

    //             "height": '500px'

    //         });



    //         $('#viewmodel').html('<embed src="' + certi_url + '" width="100%" height="900px">');



    //     });



     $(".openCertiModel").on('click', function() {



        var certi_url = $(this).attr("num");



        $('.record_doc_title').html('Document');



        $('#certificateModal').modal({

            show: true

        });



        console.log(certi_url);



        $("#certificateModal > .modal-dialog > .modal-content > .modal-body").css({

            "width": "100%",

            "height": "500px"

        });



        $("#certificateModal > .modal-dialog").css({

            "width": "100%",

            "height": "500px",

            "margin-left": "500px"

        });



        $('#viewmodel').html(

            '<embed src="' + certi_url + '" width="100%" height="900px">'

        );

    });



</script>



<script>



        $("#telephone1").mask("(999) 999-9999");

        

        $("#telephone2").mask("(999) 999-9999");



        $("#company_zip").mask("99999");



       // $("#company_tel_ext").mask("99999");



        $("#company_fax").mask("(999) 999-9999");



        $("#zip").mask("99999");



        $("#telephone").mask("(999) 999-9999");



        //$("#telephone_ext").mask("99999");



        $("#telephone2").mask("(999) 999-9999");



        //$("#telephone2_ext").mask("99999");



        $("#fax").mask("(999) 999-9999");



        $("#contact_number").mask("(999) 999-9999");



        $("#federal_id").mask("99-9999999");



        //$("#authority").mask("xx-xxx9999");



        $("#physical_zip").mask("99999");











   







    $("#contact_number").mask("(999) 999-9999");



    $("#federal_id").mask("99-9999999");



    

     

</script>



<script>

$(document).ready(function() {

    

    $("#cont_telephone_number1").mask("(999) 999-9999");

    $("#cont_telephone_number2").mask("(999) 999-9999");

    $("#cont_telephone_ext1").mask("99999");

    $("#cont_telephone_ext2").mask("99999");

    $("#cont_fax").mask("(999) 999-9999");

});

</script>



<script>

    //var date = $('#company_tel_ext').val();



    $('#company_tel_type1').on('change', function() {







        if (this.value == 'Mobile') {



            //alert('gg');

            document.getElementById('company_tel_ext1').readOnly = true;

          



            $('#company_tel_ext1').val();



        } else {



              document.getElementById('company_tel_ext1').removeAttribute('readonly');



            $('#company_tel_ext1').val('');



        }



    });



    $('#company_tel_type2').on('change', function() {







        if (this.value == 'Mobile') {



            //alert('gg');

            document.getElementById('company_tel_ext2').readOnly = true;

            



            $('#company_tel_ext2').val();



        } else {



           document.getElementById('company_tel_ext2').removeAttribute('readonly');



            $('#company_tel_ext2').val('');



        }



    });

</script>







<script>

    var dat2 = $('#s').val();



    $('#telephone_type1').on('change', function() {



        if (this.value == 'Mobile') {



            

            document.getElementById('cont_telephone_ext1').readOnly = true;

            $('#cont_telephone_ext1').val();



        } else {



            

            document.getElementById('cont_telephone_ext1').removeAttribute('readonly');

            $('#cont_telephone_ext1').val('');



        }



    })

</script>



<script>

    var dat2 = $('#cont_telephone_ext2').val();



    $('#cont_telephone_type2').on('change', function() {



        if (this.value == 'Mobile') {



            

            document.getElementById('cont_telephone_ext2').readOnly = true;

            $('#cont_telephone_ext2').val('');



           



        } else {

            

             document.getElementById('cont_telephone_ext2').removeAttribute('readonly');

            $('#cont_telephone_ext2').val();

            



        }



    })

</script>







<script type="text/javascript" src="{{ URL::asset('admincss/js/passwordst.js') }}"></script>



<script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-validator/0.4.5/js/bootstrapvalidator.min.js"></script>







<script>

    function getConvrsationsheet(id) {

        $.ajaxSetup({

            headers: {

                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

            }

        });

        $.ajax({

            type: "post",

            url: "{{ route('editcoversationsheetemp') }}",

            data: {

                id: id

            },

            success: function(data) {

                let rawDate = data['creattiondate']; // Assuming rawDate is in a format like 'Y-m-d' or similar

                let formattedDate = new Date(rawDate).toLocaleDateString('en-US'); // Converts to m/d/Y format

                $('#con_date').val(formattedDate);



               

                $('#con_day').val(data['day']);

                $('#con_time').val(data['time']);

                $("#type_user_edit_conversation option[value='" + data['type_user'] + "']").prop("selected",

                    true);

                $("#conrelatedname_edit_conversation option[value='" + data['conrelatedname'] + "']").prop(

                    "selected", true);

                $('#condescription_edit').val(data['condescription']);

                $('#connotes_edit').val(data['connotes']);

                $('#connotes_id').val(data['id']);

                $('#editemployeeuserid').val(data['employeeuserid']);

                $('#editinsurancecompanyid').val(data['insurancecompanyid']);

                $('#editcustomerid').val(data['customerid']);

                $('#editagentbrokerid').val(data['agentbrokerid']);

                $('#employeeuserid').val(data['employeeuserid']);

                $('#edittype_user_edit_conversation').val(data['type_user']);

                $("#type_user_edit_conversation").trigger('change');

                $('#addwithwhoms_edit1').val(data['withwhom']);

                $('#other_name').val(data['othername']);



                        var cid = data['customerid'];

                        var wname = data['withwhom'];

                        var type = "EE-User";



                        $.ajax({

                            type: "POST",

                            data: {

                                _token: '{{ csrf_token() }}', 

                                id: cid,

                                wname: wname,

                                type: type,

                            },

                            url: "{{route('empgetwithwhom')}}",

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



                                    if (fullName) {

                                        var isSelected = (fullName == wname) ? 'selected' : '';

                                        $('#addwithwhoms_edit1').append(

                                            `<option value="${fullName}" ${isSelected}>${fullName}</option>`

                                        );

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



                setTimeout(function() {

                    $("#employeeuserid option[value='" + data['employeeuserid'] + "']").prop(

                        "selected", true);

                }, 1000);



                $('#myModalcustomershseetedit').modal('show');







            }



        });



    }



    function getConvrsationsheetData(id) {



        if (confirm('Are you sure, You want to delete this record')) {



            event.preventDefault();



            $.ajaxSetup({



                headers: {



                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')



                }



            });



            let url = "{{ route('employee.deletecoversationsheetemp', ['id' => ':id']) }}";



            url = url.replace(":id", id);



            $.ajax({



                type: "post",



                url: url,



                data: {



                    id: id



                },



                success: function(response) {

                if (response.success) {

                    // Redirect to the specified URL

                    window.location.href = response.redirect_url;

                }

            }



            });



        } else {



            event.preventDefault();



        }



    }



    function getDeleteNoteData(id) {



        if (confirm('Are you sure, You want to delete this record')) {



            event.preventDefault();



            $.ajaxSetup({



                headers: {



                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')



                }



            });



            let url = "{{ route('employee.deletenotesheetemp', ['id' => ':id']) }}";



            url = url.replace(":id", id);



            $.ajax({



                type: "post",



                url: url,



                data: {



                    id: id



                },



                success: function(response) {

                if (response.success) {

                    // Redirect to the specified URL

                    window.location.href = response.redirect_url;

                }

            }



            });



        } else {



            event.preventDefault();



        }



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



            url: "{{ route('employee.editnotesheet') }}",



            data: {



                id: id



            },



            success: function(data) {



                //                console.log(data);



                let rawDate = data['creattiondate']; // Assuming rawDate is in a format like 'Y-m-d' or similar

                let formattedDate = new Date(rawDate).toLocaleDateString('en-US'); // Converts to m/d/Y format

                $('#note_date').val(formattedDate);

        

                $('#note_day').val(data['noteday']);



                $('#note_time').val(data['notetime']);



                $("#note_type_user_edit option[value='" + data['notetype_user'] + "']").prop("selected",



                    true);



                $("#note_relatedname_edit option[value='" + data['noterelated'] + "']").prop("selected",



                    true);



                $('#types_of_notes_edit').val(data['notes']);



                $('#editnotesrelatedcat').val(data['notesrelatedcat']);



                $('#edit_notes_id').val(data['id']);



                // $('#editnotesemployeeuserid').val(data['noteemployeeuserid']);



                $('#editnoteinsurancecompanyid').val(data['noteinsurancecompanyid']);



                $('#editnotecustomerid').val(data['notecustomerid']);



                $('#editnoteagentbrokerid').val(data['noteagentbrokerid']);



                $('#editnote_type_user_edit').val(data['notetype_user']);



                $("#note_type_user_edit").trigger('change');



                $('#noteeditothername').val(data['noteothername']);



                $('#noteaddwithwhoms_edit1').val(data['withwhomnote']);



                if (data['withwhomnote'] == 'Other') {

                    $('#noteothername_edit1').show();

                } else {

                    $('#noteothername_edit1').hide();

                }

               

                        var cid = data['noteemployeeuserid'];

                        var wname = data['withwhomnote'];

                        var type = "EE-User";



                        $.ajax({

                            type: "POST",

                            data: {

                                _token: '{{ csrf_token() }}', 

                                id: cid,

                                wname: wname,

                                type: type,

                            },

                            url: "{{route('empgetwithwhomnote')}}",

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

                            var fullName = (item.nametype || "") + " " + (item.first_name || "") + " " + (item.middle_name || "") + " " + (item.last_name || "");

                            fullName = fullName.trim();



                                    if (fullName) {

                                        var isSelected = (fullName == wname) ? 'selected' : '';

                                        $('#noteaddwithwhoms_edit1').append(

                                            `<option value="${fullName}" ${isSelected}>${fullName}</option>`

                                        );

                                    }

                                });



                                if (!$('#noteaddwithwhoms_edit1').val()) {

                                    $('#noteaddwithwhoms_edit1').val(wname);

                                }

                                // Re-check dropdown value and toggle visibility

                            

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



    $('#month').datepicker('setStartDate');



    $.ajaxSetup({



        headers: {



            'X-CSRF-Token': $('input[name="_token"]').val()



        }



    });



    $(document).ready(function() {







        $('#employeeprofile').bootstrapValidator({



            feedbackIcons: {



                valid: 'glyphicon glyphicon-ok',



                invalid: 'glyphicon glyphicon-remove',



                validating: 'glyphicon glyphicon-refresh'



            },



            fields: {



                newpassword: {



                    validators: {



                        notEmpty: {



                            message: 'The password is required and cannot be empty'



                        },



                        regexp: {







                            regexp: /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[$@$!%*?&])[A-Za-z\d$@$!%*?&]{8}/,







                            message: 'The password should contain Minimum 8 and Maximum 12 characters at least 1 Uppercase Alphabet, 1 Lowercase Alphabet, 1 Number and 1 Special Character:'



                        },







                        different: {



                            field: 'password',



                            message: 'The password cannot be the same as Current Password'



                        }



                    }



                },











                password: {



                    validators: {



                        notEmpty: {



                            message: 'Please Enter Your Current Password'



                        },



                        /*remote: {



                            message: 'The Password is not available',



                            //url: '{{ URL::to('/VARR-Admin/profile/checkpassword') }}',



                            data: {



                                type: 'password'



                            },



                            type: 'post'



                        }*/



                    }



                },



                newpassword: {



                    validators: {



                        notEmpty: {



                            message: 'The confirm password is required and can\'t be empty'



                        },



                        identical: {



                            field: 'newpassword',



                            message: 'The password and its confirm are not the same'



                        },



                        different: {



                            field: 'password',



                            message: 'The password can\'t be the same as Old Password'



                        }



                    }



                },



            }



        }).on('success.form.bv', function(e) {



            $('#employeeprofile').slideDown({



                opacity: "show"



            }, "slow") // Do something ...



            $('#employeeprofile').data('bootstrapValidator').resetForm();



            // Prevent form submission



            e.preventDefault();



            // Get the form instance



            var $form = $(e.target);







            // Get the BootstrapValidator instance



            var bv = $form.data('bootstrapValidator');







            // Use Ajax to submit form data



            $.post($form.attr('action'), $form.serialize(), function(result) {



                // console.log(result);



            }, 'json');



        });



    });

</script>





<script>

         $(document).ready(function () {

            var cid = $("#editcustomerid").val();

       

            $.ajax({

               type: "POST",

               data: {

                  _token: '{{ csrf_token() }}', // Ensure CSRF token is included

                  id: cid

               },

               url: "{{route('empgetwithwhom')}}",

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

    /* get not whom */

    $('#editnotecustomerid').on('change', function () {

         var cid = $("#editnotecustomerid").val();

       

            $.ajax({

               type: "POST",

               data: {

                  _token: '{{ csrf_token() }}',

                  id: cid

               },

               url: "{{route('empgetwithwhomnote')}}",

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



      

      $(document).ready(function () {

    $('#noteaddwithwhoms_edit1').on('change', function () {

        if ($(this).val() === 'Other') {

            $('#noteothername_edit1').show(); 

        } else {

            $('#noteothername_edit1').hide(); 

        }

    });



    if ($('#noteaddwithwhoms_edit1').val() == 'Other') {

        $('#noteothername_edit1').show(); 

    } else {

        $('#noteothername_edit1').hide(); 

    }

});

</script>





<script>

    var i = 1;







    $('select[name*="agent_position[]"]').change(function() {



        var selectedOptions = $('select option:selected');



        $('select option').removeAttr('disabled');



        selectedOptions.each(function() {



            var value = this.value;



            if (value !== '') {



                var id = $(this).parent('select[name*="agent_position[]"]').prop('id');



                var options = $('select[name*="agent_position[]"]:not(#' + id + ') option[value=' +



                    value + ']');



                options.prop('disabled', 'true');



                if (value == 'CEO') {



                    $(".agent_position option[value='Sec']").remove();



                } else if (value == 'CFO') {



                    $(".agent_position option[value='Sec']").remove();



                } else if (value != 'CFO') {



                    $(".agent_position").append('<option value="Sec">CEO / CFO / Sec.</option>');



                } else if (value != 'CEO') {



                    $(".agent_position").append('<option value="Sec">CEO / CFO / Sec.</option>');



                } else {



                    //



                }



            } else {







            }



        });



    });

</script>







<script>

    $(document).on("change", ".numeric1", function() {







        var sum = 0;



        $(".numeric1").each(function() {



            sum += +$(this).val().replace("%", "");



            var num = parseFloat($(this).val());



            $(this).val(num.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "%");



            //$(".numeric2").val(num.toFixed(2)); 



        });



        if (sum > 100) {



            $(".total").val(sum.toFixed(2) + "%");



            $('.btn-primary1').addClass("disabled");



        } else if (sum < 100) {



            $(".total").val(sum.toFixed(2) + "%");



            $('.btn-primary1').addClass("disabled");



        } else if (sum = 100) {



            $(".total").val(sum.toFixed(2) + "%");



            $('.btn-primary1').removeClass("disabled");



        } else {



            $(".total").val(sum.toFixed(2) + "%");



            $('.btn-primary1').removeClass("disabled");



        }



    });

</script>







<script>

    function FillBilling(f) {



        if (f.billingtoo.checked == true) {



            f.agent_fname2.value = f.agent_fname.value;



            f.agent_mname2.value = f.agent_mname.value;



            f.agent_lname2.value = f.agent_lname.value;



        }



    }

</script>







<script>

    $(".effective_date").datepicker();



    var room = 1;







    function education_fields() {







        room++;



        var objTo = document.getElementById('education_fields')



        var divtest = document.createElement("div");



        divtest.setAttribute('class', 'form-group removeclass' + room);



        divtest.innerHTML =



            "<div class='share_tabs'><div class='share_tab share_firstn'><input type='text' class='form-control-insu' name='agent_fname1[]' placeholder='First Name'></div><div class='share_tab share_m'><input type='text' class='form-control-insu' name='agent_mname1[]' placeholder='M'></div><div class='share_tab share_lastn'><input type='text' class='form-control-insu' name='agent_lname1[]' placeholder='Last Name'></div><div class='share_tab share_position'><select name='agent_position[]' id='' class='form-control-insu'><option value=''>Position</option><option value='CEO'>CEO</option><option value='CFO'>CFO</option><option value='Secretary'>Secretary</option><option value='Sec'>CEO / CFO / Sec.</option></select></div><div class='share_tab share_persentage'><input class='form-control-insu numeric1' name='agent_per[]' placeholder='' type='text'></div><div class='share_tab share_date'><input type='text' class='effective_date form-control-insu' name='effective_date[]' placeholder='Effective Date'></div><div class='share_remove'><input name='conid[] value='' type='hidden' placeholder='' id='conid' class='textonly form-control' /><button class='btn btn-danger' type='button' onclick='remove_education_fields(" +



            room + ");'>Remove </button></div></div>";



        var rdiv = 'removeclass' + room;



        //var rdiv1 = 'Schoolname'+room;







        objTo.appendChild(divtest)



        $(".effective_date").datepicker();



    }







    function remove_education_fields(rid) {



        $('.removeclass' + rid).remove();



    }

</script>











<script>

    /* function showDiv(elem){ 



          if(elem.value == 'S Corporation ( Form-1120S)'){ 







    $('#due_date').val('March 15th <?php echo date('Y'); ?>');



       }



    else if(elem.value == 'C Corporation ( Form-1120)'){ //alert();



            $('#due_date').val('March 15th <?php echo date('Y'); ?>');



       }







       else



       {



       document.getElementById('hidden_div').style.display = "block";



       }



       }*/

</script>



<script>

    /* $(document).ready(function() {

        $('#reset_days').on('change', function() {

            var reset = parseInt($('#reset_days').val());

            var date = new Date();

            var t = new Date();

            t.setDate(t.getDate() + reset);

            var month = "0" + (t.getMonth() + 1);

            var date = "0" + t.getDate();

            const monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "June", "July", "Aug", "Sept", "Oct",

                "Nov", "Dec"

            ];

            const d = new Date();

            month = month.slice(-2);

            date = date.slice(-2);

            //var date = date +"/"+month+"/"+t.getFullYear();

            var date = month + "/" + date + "/" + t.getFullYear();

            $('#resetdate').val(date);

        });

    }); */

    $(document).ready(function() {

        $('#reset_days').on('change', function() {

            var reset = parseInt($('#reset_days').val());

            if (isNaN(reset)) {

                $('#resetdate').val('');

                return;

            }

            

            var today = new Date();

            today.setDate(today.getDate() + reset);

            

            const monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];

            var formattedDate = monthNames[today.getMonth()] + "-" + 

                                ("0" + today.getDate()).slice(-2) + "-" + 

                                today.getFullYear();



            $('#resetdate').val(formattedDate);

        });

    });

</script>







<script>

    /*$(document).ready(function(){



       	$(document).on('change','#typeofservice', function()



       	{



       		//console.log('htm');



       		var id = $(this).val();



       		$.get('{!! URL::to('/faderal') !!}?id='+id, function(data)



       		{  $('#typeofcorp').empty();$('#due_date').empty();$('#type_form').empty();$('#due_date1').empty();$('#type_form1').empty();$('#fedral_state').empty();



    //$('#type_form').append('<option value="">Select</option>');



    //$('#type_form1').append('<option value="">Select</option>');



    //$('#fedral_state').append('<option value="">Select</option>');



                  $.each(data, function(index, subcatobj)



       		   {



    $('#typeofcorp').append('<option value="'+subcatobj.authority_name+'">'+subcatobj.authority_name+' ('+subcatobj.telephone+')</option>');



    $('#type_form').append('<option value="'+subcatobj.telephone+'">'+subcatobj.telephone+'</option>');



       		  // $('#type_form').val(subcatobj.telephone);



      $('#due_date').val(subcatobj.address);



      $('#due_date1').val(subcatobj.address);



     $('#fedral_state').append('<option value="'+subcatobj.city+'">'+subcatobj.city+'</option>');



     $('#type_form1').append('<option value="'+subcatobj.city+' '+subcatobj.zip+'">'+subcatobj.city+' '+subcatobj.zip+'</option>');



    })



       



       		});



       			



       	});



       });*/

</script>











<script type="text/javascript">

    $(document).ready(function() {











        var maxField = 5;



        //Input fields increment limitation



        var addButton = $('#add_row');



        //Add button selector



        var wrapper = $('.insu_tabs');



        //Input field wrapper



        var fieldHTML =



            "<div class='insu_tabs'><div class='insu_tab insu_state'><label>State :</label><select name='' id='' class='form-control-insu' placeholder='State'><option value='GA'>GA</option><option value='AK'>AK</option><option value='AS'>AS</option><option value='AZ'>AZ</option><option value='AR'>AR</option><option value='CA'>CA</option><option value='CO'>CO</option><option value='CT'>CT</option><option value='DE'>DE</option><option value='DC'>DC</option><option value='FM'>FM</option><option value='FL'>FL</option><option value='GA'>GA</option><option value='GU'>GU</option><option value='HI'>HI</option><option value='ID'>ID</option><option value='IL'>IL</option><option value='IN'>IN</option><option value='IA'>IA</option><option value='KS'>KS</option><option value='KY'>KY</option><option value='LA'>LA</option><option value='ME'>ME</option><option value='MH'>MH</option><option value='MD'>MD</option><option value='MA'>MA</option><option value='MI'>MI</option><option value='MN'>MN</option><option value='MS'>MS</option><option value='MO'>MO</option><option value='MT'>MT</option><option value='NE'>NE</option><option value='NV'>NV</option><option value='NH'>NH</option><option value='NJ'>NJ</option><option value='NM'>NM</option><option value='NY'>NY</option><option value='NC'>NC</option><option value='ND'>ND</option><option value='MP'>MP</option><option value='OH'>OH</option><option value='OK'>OK</option><option value='OR'>OR</option><option value='PW'>PW</option><option value='PA'>PA</option><option value='PR'>PR</option><option value='RI'>RI</option><option value='SC'>SC</option><option value='SD'>SD</option><option value='TN'>TN</option><option value='TX'>TX</option><option value='UT'>UT</option><option value='VT'>VT</option><option value='VI'>VI</option><option value='VA'>VA</option><option value='WA'>WA</option><option value='WV'>WV</option><option value='WI'>WI</option><option value='WY'>WY</option></select></div><div class='insu_tab insu_type_l'><label>Type of License :</label><select type='text' class='form-control-insu'><option value=''>Select</option><option value=''>Life</option><option value=''>Health</option><option value=''>Life & Health</option><option value=''>Property & Casualty</option></select></div><div class='insu_tab insu_licen_id'><label>License # :</label><input type='text' class='form-control-insu' placeholder='' ></div><div class='insu_tab insu_license'><label>License ?? :</label><select type='text' class='form-control-insu'><option value=''>Select</option><option value=''>Agent</option><option value=''>Broker</option><option value=''>Company Name</option></select></div><div class='insu_tab insu_expire'><label>Expire Date :</label><input type='text' class='form-control-insu' placeholder='' ></div><div class='insu_tab insu_notes'><label>Notes :</label><input type='text' class='form-control-insu' placeholder='' ></div><div class='insu_tab insu_remove'><button id='delete_row' type='button' class='removebtn btn-danger'>Remove</button></div>";



        //New input field html 



        var x = 1;



        //Initial field counter is 1



        $(addButton).click(function() {



            //Once add button is clicked



            if (x < maxField) {



                //Check maximum number of input fields



                x++;



                //Increment field counter



                $(wrapper).append(fieldHTML);



                // Add field html



            }



        });



        $(wrapper).on('click', '#delete_row', function(e) {



            //Once remove button is clicked



            e.preventDefault();



            $(this).parent().parent('div').remove();



            //Remove field html



            // $(this).parent().parent('div').remove();



            x--;



            //Decrement field counter



        });



        $('#countries_states1').on('change', function() {

            var countcode = $('#countries_states1').find(":selected").text();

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

                    $('#stateold').hide();

                    $('#statenew').show();

                    $('#statenew').html(response.result);

                }

            });

        });

    });

</script>

<style>

    ul.nav.nav-tabs.nav-tabs1.nav-justified li {

        margin-bottom: 0px !important;

        width: 25% !important;

    }

</style>

<script>

    $(document).ready(function() {

        $('#vehicle3').change(function() {

            if (this.checked)

                $('.autoUpdate').fadeIn('show');

            else

                $('.autoUpdate').fadeOut('hide');



        });

    });

$('.conrelatednam').change(function(e) {

        $('.purchase_estimate_date-asteriskconrelatednam').hide();

    });

</script> 

<script>

        $(document).ready(function() {

            var table = $('#coversationtable').DataTable({

                dom: 'frtlip', 

                "columnDefs": [{

                    "searchable": true,

                    "orderable": true,

                    "targets": 0

                }],

                "order": [[0, 'asc']],

            });





    var table = $('#notetable').DataTable({

                dom: 'frtlip', 

                "columnDefs": [{

                    "searchable": true,

                    "orderable": true,

                    "targets": 0

                }],

                "order": [[0, 'asc']],

            });

   

    var table = $('#note2').DataTable({

                dom: 'frtlip', 

                "columnDefs": [{

                    "searchable": true,

                    "orderable": true,

                    "targets": 0

                }],

                "order": [[0, 'asc']],

            });

    var table = $('#appointment1').DataTable({

                dom: 'frtlip', 

                "columnDefs": [{

                    "searchable": true,

                    "orderable": true,

                    "targets": 0

                }],

                "order": [[0, 'asc']],

            });

    var table = $('#trainingtable').DataTable({

                dom: 'frtlip', 

                "columnDefs": [{

                    "searchable": true,

                    "orderable": true,

                    "targets": 0

                }],

                "order": [[0, 'asc']],

            });

   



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

document.getElementById('month').addEventListener('input', function (e) {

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

</script>

<script>

            function caltime(time1, time2)



            {



                var time1 = $('#break1_minutes').val();



                var time2 = $('#break2_minutes').val();



                if (time1 == '')



                {



                    var time1 = 0;



                }



                if (time2 == '')



                {



                    var time2 = 0;



                }



                var totaltime = parseInt(time1) + parseInt(time2);



                $('#totlabreak_minutes').val(totaltime);



            }

    </script>     

     <script>

            function myFunction12() {



                // Get the checkbox



                var checkBox = document.getElementById("myCheck");



                // Get the output text



                var text = document.getElementById("questionbox");



                // If the checkbox is checked, display the output text



                if (checkBox.checked == true) {



                    text.style.display = "block";



                } else {



                    text.style.display = "none";



                }



            }

        </script>

        <script src="https://cdn.rawgit.com/Eonasdan/bootstrap-datetimepicker/d004434a5ff76e7b97c8b07c01f34ca69e635d97/src/js/bootstrap-datetimepicker.js">

        </script>



        <script>

            $(document).ready(function() {

                $('#temporary_note_add').on('click', function() {

                    $('#notesrelatedcat').find('option[text="Temporary  Note"]').val();

                    $('#myModalnotes').modal('show');

                });

                $('#permenant_note_add').on('click', function() {

                    $('#notesrelatedcat').find('option[text="Permenant Note"]').val();

                    $('#myModalnotes').modal('show');

                });

                if ($('#none').is(":checked")) {

                    $(".show_benefit").hide();

                } else {

                    $(".show_benefit").show();

                }

                // $(".show_benefit").hide();

                $(".holiday_leave_area").hide();

            });

            $(".none_benefit").click(function() {

                if ($('#none').is(":checked")) {

                    $(".show_benefit").hide();

                } else {

                    $(".show_benefit").show();

                }

            });

            if ($(".none_benefit").is(":checked")) {



                $(".show_benefit").hide();



            } else {



                $(".show_benefit").show();



            }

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





            $(document).on('click', '.no-button', function() {

                var href = $(this).attr('href');

                var $link = $('li.active a[data-toggle="tab"]');

                $link.parent().removeClass('active');

                var tabLink = $link.attr('href'); 

                $('#alerts').modal('hide');

                $('#myTab a[href="' + href + '"]').tab('show');



            });



     <?php



if ($employeeDetail->type !== 'user' && isset($employee_benefits) && $employee_benefits->reg_leave_count != null) {



    ?>



        $('#regular_leave_section').show();



    <?php



    }



    ?>



    <?php



    if ($employeeDetail->type !== 'user' && isset($employee_benefits) && $employee_benefits->sick_leave_count != null) {



    ?>



        $('#sick_leave_section').show();



    <?php



    }



    ?>



    <?php



    if ($employeeDetail->type !== 'user' && isset($employee_benefits) && $employee_benefits->vacation_count != null) {



    ?>



        $('#vacation_section').show();



    <?php



    }



    ?>



    $('#regular_leave').change(function() {



        if ($('#regular_leave:checked').length > 0)



        {



            $('#regular_leave_section').show();



            $('#total_reg_leave').attr('required', true);



            $('#reg_leave_type').attr('required', true);



            $('#regular_leave_type_2').attr('required', true);



            $('#regular_leave_startdate').attr('required', true);



        } else



        {



            $('#regular_leave_section').hide();



            $('#total_reg_leave').attr('required', false);



            $('#reg_leave_type').attr('required', false);



            $('#regular_leave_type_2').attr('required', false);



            $('#regular_leave_startdate').attr('required', false);



        }



    });



    $('#sick_leave').change(function() {



        if ($('#sick_leave:checked').length > 0)



        {



            $('#sick_leave_section').show();



            $('#total_sick_leave').attr('required', true);



            $('#sick_leave_type').attr('required', true);



            $('#sick_leave_type_2').attr('required', true);



            $('#sick_leave_startdate').attr('required', true);



        } else



        {



            $('#sick_leave_section').hide();



            $('#total_sick_leave').attr('required', false);



            $('#sick_leave_type').attr('required', false);



            $('#sick_leave_type_2').attr('required', false);



            $('#sick_leave_startdate').attr('required', false);



        }



    });



    $('#vacation').change(function() {



        if ($('#vacation:checked').length > 0)



        {



            $('#vacation_section').show();



            $('#total_vacation_leave').attr('required', true);



            $('#vacation_leave_type').attr('required', true);



            $('#vacation_leave_type_2').attr('required', true);



            $('#vacation_leave_startdate').attr('required', true);



        } else



        {



            $('#vacation_section').hide();



            $('#total_vacation_leave').attr('required', false);



            $('#vacation_leave_type').attr('required', false);



            $('#vacation_leave_type_2').attr('required', false);



            $('#vacation_leave_startdate').attr('required', false);



        }



    });



    $(document).on('change', '#break1_minutes', function() {



        caltime();



    });



    $(document).on('change', '#break2_minutes', function() {



        caltime();



    });



</script> 



<script type="text/javascript">

    $(document).ready(function() {

        var table = $('#sampleTable3_wrapper').DataTable({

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

        var table = $('#sampleTable2_wrapper').DataTable({

            dom: 'frtlip', 

            "columnDefs": [{

                "searchable": true,

                "orderable": true,

                "targets": 0

            }],

           /*  "order": [['created_at', 'desc']], */

        });

    });

</script>

<script>

    document.getElementById('terms3').addEventListener('change', function() {

        // Check if the checkbox is checked

        if (this.checked) {

            // Get the current date

            var today = new Date();

            var options = { year: 'numeric', month: 'long', day: 'numeric' };

            var formattedDate = today.toLocaleDateString('en-US', options);

            

            // Replace the comma in the formatted date

            formattedDate = formattedDate.replace(',', '-');



            // Set the current date in the 'rulesdate3' input

            document.getElementById('rulesdate3').value = formattedDate;

        }

    });

</script>

<script>

    document.getElementById('terms4').addEventListener('change', function() {

        // Check if the checkbox is checked

        if (this.checked) {

            // Get the current date

            var today = new Date();

            var options = { year: 'numeric', month: 'long', day: 'numeric' };

            var formattedDate = today.toLocaleDateString('en-US', options);

            

            // Replace the comma in the formatted date

            formattedDate = formattedDate.replace(',', '-');



            // Set the current date in the 'rulesdate3' input

            document.getElementById('rulesdate4').value = formattedDate;

        }

    });

</script>

<script>

    document.getElementById('terms5').addEventListener('change', function() {

        // Check if the checkbox is checked

        if (this.checked) {

            // Get the current date

            var today = new Date();

            var options = { year: 'numeric', month: 'long', day: 'numeric' };

            var formattedDate = today.toLocaleDateString('en-US', options);

            

            // Replace the comma in the formatted date

            formattedDate = formattedDate.replace(',', '-');



            // Set the current date in the 'rulesdate3' input

            document.getElementById('rulesdate5').value = formattedDate;

        }

    });

</script>

<script>

    document.getElementById('terms6').addEventListener('change', function() {

        // Check if the checkbox is checked

        if (this.checked) {

            // Get the current date

            var today = new Date();

            var options = { year: 'numeric', month: 'long', day: 'numeric' };

            var formattedDate = today.toLocaleDateString('en-US', options);

            

            // Replace the comma in the formatted date

            formattedDate = formattedDate.replace(',', '-');



            // Set the current date in the 'rulesdate3' input

            document.getElementById('rulesdate6').value = formattedDate;

        }

    });

</script>

<script>

    document.getElementById('terms22').addEventListener('change', function() {

        // Check if the checkbox is checked

        if (this.checked) {

            // Get the current date

            var today = new Date();

            var options = { year: 'numeric', month: 'long', day: 'numeric' };

            var formattedDate = today.toLocaleDateString('en-US', options);

            

            // Replace the comma in the formatted date

            formattedDate = formattedDate.replace(',', '-');



            // Set the current date in the 'rulesdate3' input

            document.getElementById('rulesdate22').value = formattedDate;

        }

    });

</script>

<script>

    document.getElementById('terms33').addEventListener('change', function() {

        // Check if the checkbox is checked

        if (this.checked) {

            // Get the current date

            var today = new Date();

            var options = { year: 'numeric', month: 'long', day: 'numeric' };

            var formattedDate = today.toLocaleDateString('en-US', options);

            

            // Replace the comma in the formatted date

            formattedDate = formattedDate.replace(',', '-');



            // Set the current date in the 'rulesdate3' input

            document.getElementById('rulesdate33').value = formattedDate;

        }

    });

</script>

<script>

    document.getElementById('terms44').addEventListener('change', function() {

        // Check if the checkbox is checked

        if (this.checked) {

            // Get the current date

            var today = new Date();

            var options = { year: 'numeric', month: 'long', day: 'numeric' };

            var formattedDate = today.toLocaleDateString('en-US', options);

            

            // Replace the comma in the formatted date

            formattedDate = formattedDate.replace(',', '-');



            // Set the current date in the 'rulesdate3' input

            document.getElementById('rulesdate44').value = formattedDate;

        }

    });

</script>

<script>

    document.getElementById('terms55').addEventListener('change', function() {

        // Check if the checkbox is checked

        if (this.checked) {

            // Get the current date

            var today = new Date();

            var options = { year: 'numeric', month: 'long', day: 'numeric' };

            var formattedDate = today.toLocaleDateString('en-US', options);

            

            // Replace the comma in the formatted date

            formattedDate = formattedDate.replace(',', '-');



            // Set the current date in the 'rulesdate3' input

            document.getElementById('rulesdate55').value = formattedDate;

        }

    });

</script>

<script>

    document.getElementById('terms66').addEventListener('change', function() {

        // Check if the checkbox is checked

        if (this.checked) {

            // Get the current date

            var today = new Date();

            var options = { year: 'numeric', month: 'long', day: 'numeric' };

            var formattedDate = today.toLocaleDateString('en-US', options);

            

            // Replace the comma in the formatted date

            formattedDate = formattedDate.replace(',', '-');



            // Set the current date in the 'rulesdate3' input

            document.getElementById('rulesdate66').value = formattedDate;

        }

    });

</script>



@endsection()