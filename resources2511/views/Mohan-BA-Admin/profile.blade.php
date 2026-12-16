@extends('Mohan-BA-Admin.layouts.app')



@section('main-content')

<?php

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\DB;

?>



<style>



    .Branch h1 {

    font-size: 18px!important;

    color: #103b68;

    padding: 7px 0;

    margin: 0;

    text-align: center;

}

    .w-10{width:10%;}

    input[type=checkbox], input[type=radio] {

        margin: 0px 0 0;

        margin-top: 1px\9;

        line-height: normal;

    }

    input[type="checkbox"], input[type="radio"] {

        width: 20px;

        height: 20px;

        position: absolute;

        margin-right:35px;

        top: 2px;

    }



    

element.style {

    margin-top: -45px;

    float: right;

}



    .pl-0 {

        padding-left: 0;

    }

    .pl-21 {

        padding-left: 21px;

    }

    label.upload-box {

	background-color: #0f5387;

	padding: 7px !important;

	color: #fff !important;

	border-radius: 4px;

	cursor: pointer;

	position: relative;

}

label:has(> input[type="file"]) {

	color: #fff !important;

}

.upload-box:has(> input) {

	position: relative;

	width: 150px;

	margin-bottom: 0;

	margin-right: 10px;

	height: 32px;

	text-align: left !important;

	display: flex;

	align-items: center;

}

    .city_county_no {

        width: 15.5%;

    }

    .federal_tabs_main.new_text.new_set.showlicesdetails {

        margin-top: 10px;

    }

    .new_set.new_text {

	padding: 0px !important;

	width: 88% !important;

	margin-left: 0% !important;

	margin-right: 0% !important;

}

    input[type="checkbox"], input[type="radio"] {

	width: 20px;

	height: 20px;

}

    #ans1, #question2, #anstwo, #question3, #ansthree {

	margin-right: 5px;

}

    #ProfessionNameAddModal {

	z-index: 9999;

}

    .new_set.new_text {

        width: 100% !important;

    }

    #basicExampleModal2_update {

	z-index: 99999;

}

    #ContactDataTablee_wrapper > .dt-buttons, #CreditCard_Table_wrapper > .dt-buttons {

	margin-right: 205px;

}

#loan_table_wrapper > .dt-buttons {

	margin-right: 155px;

}

#note_table_wrapper > .dt-buttons {

	margin-right: 100px;

}

    .dt-buttons {

	float: right;

	margin-bottom: 0px;

	margin-right: 190px;

}



#example_wrapper > .dt-buttons {

	margin-right: 80px;

}

    #addNoteTable > .add-bank {

        width: auto;

        float: right;

        padding: 0;

        /* margin-right: 140px; */

        margin-bottom: -31px !important;

    }

#licence_info_forms .modal-body label {

	text-align: right !important;

	padding: 0 15px !important;

}

    .col-xs-6.col-md-3 > .row > .control-label, .col-xs-6.col-md-2 > .control-label, .col-xs-6.col-md-3 > .control-label {

        text-align: left !important;

        width: 100%;

    }

    .lic22.checkLeft {

        display: flex;

        margin-top: 10px;

    }

    #addContactTable > .add-btns {

        /* margin-right: -10px; */

        margin-bottom: -30px;

    }

    .cl-17{

        width: 16.66666667%;

    }

.form-tab-title .box1 {

	position: absolute;

	margin-top: -30px;

	right: 580px;

	font-size: ;

	float: right;

}

.togglebox {

	/* float: right;

	margin-right: 285px; */

	/* margin-top: -35px; */

    text-align:center;

}

.show_business_lic1 { display: none; }



.readonly {



    pointer-events: none;



}

    .form-group.d-flex {

        display: flex;

        flex-wrap: wrap;

    }

    #adminNote .form-group {

        margin-bottom: 15px;

        display: flex;

    }

    #editAdminNote .form-group {

        margin-bottom: 15px;

        display: flex;

    }

    /* .row-n {

        width: 200px;

        display: flex;

        justify-content: center;

        text-align: center;

        margin: 10px auto;

    } */

    .modal-dialog {

        position: relative;

        width: auto;

        margin: 10px auto;

    }

    #addShareholdermodel .modal-dialog, #Shareholdermodel .modal-dialog {

        width: 50%;

    }

    .modal-header h3 {

	font-size: 20px !important;

}

    @media screen and (max-width: 767px) {

        .table-responsive > .table-bordered > tbody > tr > td:first-child, .table-responsive > .table-bordered > tbody > tr > th:first-child, .table-responsive > .table-bordered > tfoot > tr > td:first-child, .table-responsive > .table-bordered > tfoot > tr > th:first-child, .table-responsive > .table-bordered > thead > tr > td:first-child, .table-responsive > .table-bordered > thead > tr > th:first-child {

            border-left: 1px solid #000;

        }

        .table > caption + thead > tr:first-child > td, .table > caption + thead > tr:first-child > th, .table > colgroup + thead > tr:first-child > td, .table > colgroup + thead > tr:first-child > th, .table > thead:first-child > tr:first-child > td, .table > thead:first-child > tr:first-child > th {

            border-top: 1px solid #000;

        }

        .table-responsive > .table-bordered > tbody > tr:last-child > td, .table-responsive > .table-bordered > tbody > tr:last-child > th, .table-responsive > .table-bordered > tfoot > tr:last-child > td, .table-responsive > .table-bordered > tfoot > tr:last-child > th {

            border-bottom: 1px solid #000;

        }

        .table-responsive > .table-bordered > tbody > tr > td:last-child, .table-responsive > .table-bordered > tbody > tr > th:last-child, .table-responsive > .table-bordered > tfoot > tr > td:last-child, .table-responsive > .table-bordered > tfoot > tr > th:last-child, .table-responsive > .table-bordered > thead > tr > td:last-child, .table-responsive > .table-bordered > thead > tr > th:last-child {

            border-right: 1px solid #000;

        }

    }





</style>





@if(Auth::user()->flag >='3')



<style>



.commonbtn{padding:0px !important; width:78px !important; height:26px !important}



/* .table>tbody>tr>td, .table>tfoot>tr>td{



    line-height:15px !important;



    height:15px !important;



} */







.Branch{



    height: 35px !important;



        /*width: 75% !important;



    margin-left: 12% !important;*/



}



.buttons-copy{



    display:none;



}



.btn-action{



    background: transparent !important;



}



    .nav-tabs > li {



        width: 12.5%;



    }



    input[type=checkbox]{



        opacity:0;



        position: absolute;



    }



    input[type=checkbox] + label {



        position:relative;



    }



    input[type=checkbox] + label{



        background: url('{{ asset("public/adminlte/icon_checkbox.png") }}') no-repeat left top;



        padding-left:30px;



        height:25px;



    }



    input[type=checkbox]:checked + label {



        background: url('{{ asset("public/adminlte/icon_checkbox.png") }}') no-repeat left -24px;



        font-style: normal;



    }







    .card{



        pointer-events: none;



    }



    .questionbox {



        display: none;



    }



    .nav-tabs > li {



    width: 12.5% !important;



}





</style>



@endif



<script type="text/javascript" src="{{ asset('public/js/passwordst.js') }}"></script>



<style>

/* 

.table>tbody>tr>td, .table>tfoot>tr>td {



    line-height: 15px !important;



    height: 15px !important;



    padding: 0 5px !important;



    vertical-align: baseline;



} */



.Branch{



    height: 35px !important;



       /* width: 75% !important;



    margin-left: 12% !important;*/



}



.dataTables_info {

    width: 25% !important;

    display: inline-block;

}





   .fa-edit{



    color: #0f4cc5 !important;



    padding:5px;



}



.fa-trash{



    color: #ef1010 !important;



    padding:5px !important;



    margin: 0px !important;



}



.buttons-copy{



    display:none;



}



.btn-action{



    background: transparent !important;



}



 .btn-primary {



    background-color: #52b6ef !important;



    border-color: #52b6ef !important;



}



.form-tab label{



    padding: 5px 0 !important;



}



/*.form-tab-title{



        width: 75% !important;



            margin-left: 12% !important;



}*/



.nav-tabs > li {



    width: 12.5% !important;



}



    /* .padzero{



        padding:0px!important;



    } */



    .federal_effective {



        width: 16%;



    }



    .federal_due {



        width: 17%;



    }



    .help-block strong {



        color: #bd2626;



    }



    .share_persentage {



        width: 11%;



    }



    .help-block {



        color: #bd2626;



    }



    .alert-success {



        color: #0f0f0f;



        background-color: #79c879;



        border-color: #3c763d;



    }



    .insu_add {



        float: right;



        width: 11%;



        margin: 33px 1% 0 1%;



    }



    .professional_btn {



        float: right;



    }



    .form-control::placeholder {



        color: #777;



    }



    .share_date {



        width: 13%;



    }



    .share_position {



        width: 20%;



    }



    .federal_entity {



        width: 13%;



    }







    #renewRecord .form-control{



        margin-bottom:15px;



    }



    #renewRecord  label.text-right{



        text-align:right!important;



        width:100%;



    }



    .newcmpname{



        display: flex;



        flex-direction: column;



        justify-content: center;



        align-items: center;



        height: 77px;



    }



    .Branch .titleleft{



        width: 45%;



        float: left;



        text-align: left;



        padding-left: 15px;



        padding-top: 5px;



    }



    .togglebox label{



        padding-right:10px;



    }



    .customfieldsbox{



        border:1px solid #ccc;



        padding:15px;



        margin-bottom:15px;



    }



    .customfieldsbox .col-md-3, .customfieldsbox .col-md-2, .customfieldsbox .col-md-1{



        padding:0px 10px!important;



    }



    .mt30{



        margin-top:30px;



    }



    .btn-toggle a{



        margin:0px 5px;



        border-radius:4px!important;



    }



    /*.nav-tabs > li{width:19.6%!important;}*/



    .btnyes.active{



        background-color: #00a65a!important;



        border-color: #008d4c!important;



        color:#fff!important;



    }

    .col-md-4.col-xs-12.control-label {

	padding-left: 0px !important;

}

    .btnno.active{



        background-color: #ac2925!important;



        border-color: #ac2925!important;



        color:#fff!important;



    }

    .modal-body label {

        text-align: right !important;

        /* width: 100% !important; */

    }

    #addShareholdermodel label.p-0, #editShareholdermodel label.p-0 {

        padding-left: 0px !important;

        margin-bottom: 3px !important;

    }



    /*.form-group{display:inline-block!important; width:100%!important; margin:5px 0px!important;}*/



    .progress{



        margin-top:5px;



        height:auto;



        margin-bottom:0;

    }



    .customfieldsbox label{



        font-size:14px!important;



    }



    .modal-content.note{



        /* display: inline-block !important; */



        /*padding: 10px !important;*/



    }



    /* a.btn.btn-primary.note {

	float: right;

	margin-bottom: -30px !important;

	margin-right: 150px;

} */



    .addbankj{

        float: unset !important;

    }



    .share_tabs > .tab-head {



        text-align: center;



        font-weight: bold;



    }



    .input-symbol-percent {



        position: relative;



    }



    .input-symbol-percent input {



        padding-right:19px;



    }



    .input-symbol-percent:after {



        position: absolute;



        top: 7px;



        content:"%";



        right: 5px;



    }



    .Req_S{



        color:red;



        display:none;



    }

    .checkbox:checked:before{

background-color:green;

}



/* .larger-checkbox {

    zoom: 1.3; Adjust the zoom factor as needed

  } */



  .new_pull {

    left: 90%;

    top: 50px;

}



.new_pull1 {

    left: 100%;

    top: 50px;

}



.p-0{

    padding:0px !important;

}

.modal-content > .modal-body {

	padding: 12px 32px;

}

/* @media (max-width:1470px) {

    .table-responsive:has(#ContactDataTablee) {

        overflow-x: hidden !important;

    }



    .table-responsive:has(#ContactDataTablee) table {

        display: block !important;

        overflow-x: auto !important;

    }

} */

@media (max-width:1060px) {

    .dataTables_length, .dataTables_info {

        width: 50% !important;

        display: inline-block;

    }

    .dataTables_info {

        width: 50% !important;

        display: inline-block;

    }

    #ContactDataTablee_info {

        text-align: right;

    }

}

@media (max-width:600px) {

    .city_county_no {

        width: 100% !important;

    }

    .cl-17 {

        width: 31% !important;

    }

}

@media screen and (max-width: 600px){

    

.panel{ display:inline-block; margin-top:10px;}

.panel-body.padzero {margin-top: 15px !important;}

.tab-form {width: 100%;padding: 0 2%;}

.nav-tabs > li {width: 100% !important;margin-bottom: 10px;}

.form-tab label {padding: 5px 0 5px 15px!important;}

.mt-r{ margin:0;}

.new_pull1 {

    left: 12% !important;

    top: 6px !important;margin-left: 0 !important;

}



}

.dataTables_filter {

	width: 40%;

	float: left;

	margin-top: 0px;

	margin-bottom: 5px;

}

/* ======== */



.pass-icon {position: relative;}

.pass-icon > i {position: absolute;top: 50%;right: 25px;transform: translateY(-50%);cursor: pointer;}

.table > thead > tr > th{white-space: nowrap;}

.title-box .go-img {width: 20px; display: inline-block;}

.title-box {position: relative;}

.title-box > a {position: absolute;top: 50%;transform: translateY(-50%);right: -40px;}

.sub-nav > a {display: flex; align-items: center;}

.sub-nav > a > img {width: 20px;}

.federal_tabs ,.federal_tabss {display: flex;align-items: end;}

.federal_tabss > div.view-btn:first-child{margin-right: 10px;}

.federal_tabss > div.view-btn {min-width: 140px;}

.sub-nav > li { width: 50% !important;}

#addContactTable {position: relative;}

#addContactTable .add-btn {width: auto;left: auto;right: 140px;}

.dt-buttons img {width: 25px;}

div.dataTables_wrapper div.dataTables_filter label {display: flex;   align-items: center;}

#addContactTable .table-responsive {overflow: hidden; border: none;}

#addContactTable .table-responsive table{ overflow: hidden; overflow-x: auto;}

div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}



.type-box {     display: flex;padding: 0;align-items: center;}

.purpose-box {position: relative;}

.purpose-box > a {position: absolute;right: -40px;top: 50%; transform: translateY(-50%); margin: 0;}

.purpose-box > a > img {margin: 0 !important;width: 20px; height: 20px !important;}

.bank-branch > a {position: absolute;top: 50%;transform: translateY(-50%);right: 10px;margin: 0 !important;}

.bank-branch > a > img{margin: 0 !important;width: 20px; height: 20px !important;}

.add-bank {width: auto;float: right;padding: 0;}

.table-responsive {     width: 100%;    overflow: hidden;}

.table-responsive table{ overflow: hidden;  overflow-x: auto; display: table;}

.other-nav {display: flex;align-items: center;}

.other-nav > li{width: 50% !important;}

.other-nav {margin: 0;}

#addContactInsurance .modal-body label {white-space: nowrap;}

.tab-pane .form-control {       margin-bottom: 0px;}

.searchboxmain .form-control {margin-bottom: 0;}

.modal .form-group input[type="file"]::file-selector-button {padding: .2em .4em;border-radius: .2em;color: #000;font-weight: 600;background-color: #f7b84b;border-color: #f7b84b;border: 1px solid transparent;padding: .45rem .9rem;font-size: 14px;line-height: 1.5;border-radius: .15rem;transition: 1s;cursor: pointer;}

td .btn-view-edit,td .view-btn,td .btn-delete, td .btn-view-print{background: none !important;display: inline-block;cursor: pointer;}

/* td .btn-view-edit > i{border: 1px solid #367fa9;color: #3db0e1;height: 27px;width: 27px;line-height: 1.4;transition: all 0.2s;  border-radius: 3px;text-align: center;margin: 0;background:none;display: flex;justify-content: center;align-items: center;}

td .view-btn > i{border: 1px solid #2869e0;color: #2869e0;height: 27px;width: 27px;line-height: 1.4;transition: all 0.2s;  border-radius: 3px;text-align: center;margin: 0; background:none;display: flex;justify-content: center;align-items: center;}

td .btn-delete > i{border: 1px solid #da0206;color: #da0206;height: 27px;width: 27px;line-height: 1.4;transition: all 0.2s;  border-radius: 3px;text-align: center;margin: 0; background:none;display: flex;justify-content: center;align-items: center;} */

td .btn-view-print > i{border: 1px solid #367fa9;color: #367fa9;height: 27px;width: 27px;line-height: 1.4;transition: all 0.2s;  border-radius: 3px;text-align: center;margin: 0; background:none; display: flex;justify-content: center;align-items: center;}

.banking-tab .add-btns {display: flex;justify-content: end;}

#adminLoan .text-left {text-align: left !important;}

.modal .btn-box > ul {margin-bottom: 0;}

#adminBanking .modal-body > .form-group, #editAdminBanking .modal-body > .form-group ,

#adminCreditCard .modal-body > .form-group, #editAdminCreditCard .modal-body > .form-group ,

#adminLoan .modal-body > .form-group, #editAdminloan .modal-body > .form-group  {display: flex;align-items: center;	flex-wrap: wrap;}

#banking_information .add-btns,#credit_card_information .add-btns,#loan_information .add-btns,#Professional_License_information .add-btns {display: flex;justify-content: end;}

.add-btns > a {margin: 0;}

.banking-tab .form-tab-title {float: none;}

.banking-tab  .modal .btn-box .btn_new_cancel {margin: 0 !important;}

.banking-tab .form-tab-title a {margin: 0 !important;}

.banking-tab .form-tab-title a > img{height: 20px !important; width: 20px;object-fit: contain;}

.pr-0 {padding-right: 0;}

.modal .form-tab-button {margin-bottom: 0;margin-top: 25px;}

/* #addShareholdermodel label.p-0,#editShareholdermodel label.p-0 {padding-left: 15px !important;margin-bottom: 3px !important;} */

/* #addNoteTable .col-md-3.add-bank > a {margin-bottom: -55px !important;margin-left: 100px !important;} */



#ProfessionNameRemoveModal {

	z-index: 99999;

}

@media (max-width:1610px) {

    .federal_tab.feb-t {

        width: 35.8%;

        margin-top: 17px;

    }

    .federal_bl_expire {

        width: 0%;

    }

}

@media (max-width: 1610px) {

    .federal_tabss {flex-wrap: wrap;row-gap: 5px;}

}

@media (max-width:1600px) {

    .federal_tabs {

        float: left;

        width: 100%;

    }

    .federal_tabs, .federal_tabss {

        display: flex;

        align-items: end;

        flex-wrap: wrap;

    }

    .new_set.new_text {

        width: 80% !important;

    }

    .new_set.new_text {

        padding: 0px !important;

        width: 88% !important;

        margin-left: 6% !important;

        margin-right: 0% !important;

    }

    .bl-jusect {

        width: 27% !important;

    }

    .city_county_no {

        width: 25.5%;

    }

    .bl_lice2 {

        width: 22% !important;

    }

    .cl-17 {

        width: 20.667%;

    }

    .federal_tab.feb-t {

        width: 50%;

        margin-top: 17px;

    }

}

@media (max-width:1500px) {

    .togglebox {

        /* float: right; */

        margin-right: 0px;

        margin-top: 0px;

    }

    .form-tab-title .box1 {

        position: relative;

        margin-top: 0px;

        right: 580px;

        font-size: ;

        float: left;

    }

}

@media (max-width: 1360px) {

    .type-box {flex-direction: column;align-items: start;}

    .type-box > .col-md-6 {width: 100%;}

    .type-box label {text-align: left !important;}

    .form-tab.new_set > .type-box > div {padding-left: 0;}

}



@media (max-width: 1299px) {

    .city_county_no {

        width: 25.5%;

    }

    

    ul#ChangeTab {display: flex; align-items: center; flex-wrap: wrap; row-gap: 5px;}   

    ul#ChangeTab > li {width: 25% !important;}

    .federal_tab.feb-t {width: 100%; margin-top: 0;}

    .federal_tabs {flex-wrap: wrap;row-gap: 5px;}

    .cl-17 {

        width: 22.9%;

    }

    .bl-jusect {min-width: 200px;}

    .bl_city2 { min-width: 120px;}

    .federal_bl_city {min-width: 130px;}

    .bl_lice2 { min-width: 150px;}

    .bl_ex2 {min-width: 120px;}

}



@media (max-width: 1140px) {

    .purpose-box > a {right: -40px}



}







@media (max-width:991px) {

    #editAdminNote .form-group {margin-bottom: 15px;display: unset;}

    #adminNote .form-group {margin-bottom: 15px;display: unset;}

    /* a.btn.btn-primary.note {float: left;margin-bottom: 10px !important;} */

    .modal-body label {text-align: left !important;}

    .form-tab label {padding: 5px 0 5px 15px !important;}

    .sub_label {position: relative;     top: 0; display: inline-block;}

    .renewal-box .col-xs-6 {margin-top: 10px;}

    .agent-box .col-xs-6 > .row {margin: 0;}

    .agent-box .col-xs-6 {      margin-top: 5px;}

    .renewal-box .col-xs-6 > a {margin-bottom: 0;}

    #addContactInsurance .col-md-3 {text-align: left !important;}

    .form-tab.new_set.cu_ad.row1 {width: 100% !important;       margin: 0 !important;flex-wrap: wrap;row-gap: 10px;margin-bottom: 10px !important;}

    .form-tab.row2 {flex-wrap: wrap;}

    .federal_tabs label{ padding-left: 0 !important;}

    .type-box label,.federal_tabs .col-xs-6 {text-align: left !important;}

    .table-responsive table{ display: block;}

    .modal-body .form-group .col-md-4 {text-align: left !important;}

    /* .col-md-2 {width: auto;} */

    .p-15{padding-left: 15px; padding-right:15px; margin-top:5px; margin-bottom:5px;}

    #addShareholdermodel label.p-0 {padding-left: 15px !important;margin-bottom: 2px;}

    .pr-0{padding-right: 15px;}

    #addContactTable > .add-btns {

        /* margin-right: -10px; */

        margin-bottom: -30px;

        z-index: 999;

        position: relative;

    }

    .form-tab.new_set > .type-box > div {

        padding-left: 15px;

    }

    #licence_info_forms .modal-body label{
            text-align: left !important;
    }

}



.modal-body {

    width: 86%;

}



@media (max-width:960px) {

    #addContactTable .add-btn {position: unset;}

    .table-responsive { width: 100%;}

}



@media (max-width: 900px) {

    .bankinking-nav {display: flex; align-items: center;flex-wrap: wrap; row-gap: 5px;}

    .bankinking-nav > li {width: 100% !important; }

}



@media (max-width: 768px) {

    /* .table-responsive{border: none;} */

    /* .table-responsive > .table-bordered {border: 1px solid #000 !important;} */

    .table-responsive > .table-bordered > tbody > tr:last-child > td{   border-bottom: 1px solid !important;}



}



@media (max-width: 806px) {

    .togglebox {

        float: initial;

        margin-right: 10px;

        margin-top: 10px;

    }

}

@media (max-width: 767px) {

  .modal .modal-dialog {

    width: 95% !important;

    margin-left: auto;

    margin-right: auto;

  }

  .col-xs-4{width: 33.33333333%;}

}

@media (max-width:600px) {

    ul#ChangeTab > li{ width: 100% !important; margin-bottom: 0px;}

    .purpose-box {margin-bottom: 30px;}

    .purpose-box > a {right: 0;top: auto;bottom: -40px;}

    .other-nav {flex-wrap: wrap; }

    .other-nav > li{width: 100% !important; margin-bottom: 5px;}

}



@media (max-width: 550px) {

    .col-xs-2,.col-xs-3,.col-xs-4,.col-xs-5, .col-xs-6, .col-xs-8{ width: 100%;}

    .form-tab .col-lg-7.col-md-8 > .row > div:not(:last-child) {margin-bottom: 5px;}

    .tab-pane.c-info .col-lg-6.col-md-7 > .row > div:not(:last-child),.tab-pane.con-tab .col-lg-6.col-md-8 >  .row > div:not(:last-child) {margin-bottom: 7px;}

    .form-tab.agent-box .col-md-2.col-xs-2.p-0 {padding-left: 15px !important;padding-right: 15px !important;margin: 7px 0;}

}



@media (max-width: 500px) {

    .dt-buttons {float: none;width: 100%;text-align: right;}

    #ContactDataTable_filter {width: 100%;}

}





@media (max-width:400px) {

    

    .sub-nav {flex-wrap: wrap !important;justify-content: end !important;}

    .sub-nav > li {width: 100% !important;}

    .sub-nav > a {padding-right: 10px;padding-bottom: 5px;}

    .mt-10{margin-top:10px;

    }

}



@media (min-width: 992px) {

    .col-md-12 {

        width: 100%;

        /* margin-top: 8px; */

    }

}



@media (max-width: 1460px) {

.newres{

 padding-right:0 !important;

}

.newres2{

padding-left:15px !important;

}

}



.resbtn1{

    padding-right:0 !important;

}



table#example td {

    white-space: nowrap;

}





.table-responsive {

   

    overflow: auto !important;

}



a.basicExampleModal2_update {

    margin-right: 5px;

}

span#fileLabel2 {

    position: relative;

    top: 5px;

}



.w-10 input[type="checkbox"] {

    top: 21px !important;

}







@media (max-width: 1360px) {

    .newtype{

        padding-left:0 !important;

    }



    .newgo_image{

        margin-right:10px;

            margin-top: 39px !important;

    }

}



.pagination {

    margin: 0px 0;

}




</style>



<section class="content-header">



    <h1>Admin Profile</h1>



</section>



<div class="main-content">



    <!-- MAIN CONTENT -->



    <div class="container-fluid">







        <div class="panel">



            <div class="panel-body padzero">



                @if (session()->has('success'))



                    <div class="alert alert-success alert-dismissable">{{ session()->get('success') }}</div>



                @endif



                @if (session()->has('error'))



                    <div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>



                @endif



                <?php



                  $activeTab = (int) request('tab', 1);



                    if ($activeTab < 1 || $activeTab > 8) {

                        $activeTab = 1;

                    }



                    for ($i = 1; $i <= 8; $i++) {

                        ${'active' . $i} = ($i == $activeTab) ? 'active' : '';

                    }

                    ?>



                <div id="exTab2" class="tab-form">      



                    <ul class="nav nav-tabs" id="ChangeTab">



                        <li class="{{$active1}}"><a href="#1" data-toggle="tab">Company info</a></li>



                        <li class="{{$active2}}"><a href="#2" data-toggle="tab">Contact</a></li>



                        <li class="{{$active3}}"><a href="#3" data-toggle="tab">Security</a></li>



                        <li class="{{$active4}}"><a href="#4" data-toggle="tab">Formation</a></li>



                        <li class="{{$active6}}"><a href="#6" data-toggle="tab">License</a></li>

                        <li class="{{$active5}}"><a href="#5" data-toggle="tab">Taxation</a></li>



                        <li class="{{$active7}}"><a href="#7" data-toggle="tab">Banking</a></li>



                        <li class="{{$active8}}"><a href="#8" data-toggle="tab">Other</a></li>



                    </ul>



                    

                        <form method="post" class="" autocomplete="off" id="adminform" action="{{route('adminprofile.updateCompanyInfo',Auth::user()->id)}}" enctype="multipart/form-data" >

                            

                            {{csrf_field()}}{{method_field('POST')}}



                            <div class="tab-content">

                        

                            

                       <input type="hidden" name="redirect_tab" id="redirect_tab" value="{{ request('tab', 1) }}">

                        

                            <div class="tab-pane {{$active1}} c-info" id="1">



                                <div class="form-tab-title">



                                    <h4>Company Information</h4>



                                </div>



                        

                            <input type="hidden" class="form-control" id="text1" name="text1" value="">



                                <input type="hidden" id="tabtoredirect1" name="tabtoredirect" value="1">



                                <input type="hidden" name="admin_id" id="admin_id" class="form-control" value="{{Auth::user()->id}}">



                                <div class="form-tab {{ $errors->has('company_name') ? ' has-error' : '' }}">



                                    <label class="control-label col-lg-4 col-md-4">Company Name <small>(Legal Name)</small> : </label>



                                    <div class="col-lg-6 col-md-7">



                                        <input type="text" value="{{Auth::user()->company_name}}" class="form-control" name="company_name" placeholder="Company Name" >



                                        @if ($errors->has('company_name'))



                                        <span class="help-block">



                                            <strong>{{ $errors->first('company_name') }}</strong>



                                        </span>



                                        @endif



                                    </div>

                                    <div class="col-xs-1"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                                </div>



                                <div class="form-tab {{ $errors->has('business_name') ? ' has-error' : '' }}">

                                    <label class="control-label col-lg-4 col-md-4">Business Name <small>(DBA)</small> : </label>

                                    <div class="col-lg-6 col-md-7">



                                        <input type="text"  value="{{Auth::user()->business_name}}" class="form-control" name="business_name" placeholder="Business Name" >



                                        @if ($errors->has('business_name'))



                                        <span class="help-block">



                                            <strong>{{ $errors->first('business_name') }}</strong>



                                        </span>



                                        @endif



                                    </div>

                                    <div class="col-xs-1"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                                </div>



                                <div class="form-tab {{ $errors->has('company_address1') ? ' has-error' : '' }}">

                                    <label class="control-label col-lg-4 col-md-4">Register. Address 1 :</label>

                                    <div class="col-lg-6 col-md-7">



                                       

                                        <input type="text" value="{{Auth::user()->company_address1}}" class="form-control valid" name="company_address1" placeholder="Address 1" id="company_address1" aria-invalid="false">

                                        @if ($errors->has('company_address1'))



                                        <span class="help-block">



                                            <strong>{{ $errors->first('company_address1') }}</strong>



                                        </span>



                                        @endif



                                    </div>

                                    <div class="col-xs-1"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                                </div>



                                <div class="form-tab">

                                    <label class="control-label col-lg-4 col-md-4">Register. Address 2 :</label>

                                    <div class="col-lg-6 col-md-7">



                                       

                                        <input type="text" value="{{Auth::user()->company_address2}}" class="form-control valid" name="company_address2" id="company_address2" placeholder="Address 2" aria-invalid="false">

                                    </div>

                                </div>



                                <div class="form-tab">

                                    <label class="control-label col-lg-4 col-md-4">City / State / Zip :</label>

                                    <div class="col-lg-6 col-md-7">



                                        <div class="row">



                                            <div class="col-md-5 col-xs-5">



                                                <input type="text" value="{{Auth::user()->company_city}}" name="company_city" id="company_city" class="form-control" placeholder="City" >



                                                @if ($errors->has('company_city'))



                                                <span class="help-block">



                                                    <strong>{{ $errors->first('company_city') }}</strong>



                                                </span>







                                                @endif



                                            </div>



                                            <div class="col-md-3 col-xs-3 mt-10">



                                                <div class="row mt-r">



                                                    <select id="company_state" name="company_state" class="form-control" placeholder="State">



                                                        <option value="">State</option>



                                                        



                                                        <option value="AK" @if(Auth::user()->company_state=='AK') selected @endif>AK</option>



                                                        <option value="AS" @if(Auth::user()->company_state=='AS') selected @endif>AS</option>



                                                        <option value="AZ"  @if(Auth::user()->company_state=='AZ') selected @endif>AZ</option>



                                                        <option value="AR"  @if(Auth::user()->company_state=='AR') selected @endif>AR</option>



                                                        <option value="CA"  @if(Auth::user()->company_state=='CA') selected @endif>CA</option>



                                                        <option value="CO"  @if(Auth::user()->company_state=='CO') selected @endif>CO</option>



                                                        <option value="CT"  @if(Auth::user()->company_state=='CT') selected @endif>CT</option>



                                                        <option value="DE"  @if(Auth::user()->company_state=='DE') selected @endif>DE</option>



                                                        <option value="DC"  @if(Auth::user()->company_state=='DC') selected @endif>DC</option>



                                                        <option value="FM"  @if(Auth::user()->company_state=='FM') selected @endif>FM</option>



                                                        <option value="FL"  @if(Auth::user()->company_state=='FL') selected @endif>FL</option>



                                                        <option value="GA"  @if(Auth::user()->company_state=='GA') selected @endif>GA</option>



                                                        <option value="GU"  @if(Auth::user()->company_state=='GU') selected @endif>GU</option>



                                                        <option value="HI"  @if(Auth::user()->company_state=='HI') selected @endif>HI</option>



                                                        <option value="ID"  @if(Auth::user()->company_state=='ID') selected @endif>ID</option>



                                                        <option value="IL"  @if(Auth::user()->company_state=='IL') selected @endif>IL</option>



                                                        <option value="IN"  @if(Auth::user()->company_state=='IN') selected @endif>IN</option>



                                                        <option value="IA"  @if(Auth::user()->company_state=='IA') selected @endif>IA</option>



                                                        <option value="KS"  @if(Auth::user()->company_state=='KS') selected @endif>KS</option>



                                                        <option value="KY"  @if(Auth::user()->company_state=='KY') selected @endif>KY</option>



                                                        <option value="LA"  @if(Auth::user()->company_state=='LA') selected @endif>LA</option>



                                                        <option value="ME"  @if(Auth::user()->company_state=='ME') selected @endif>ME</option>



                                                        <option value="MH"  @if(Auth::user()->company_state=='MH') selected @endif>MH</option>



                                                        <option value="MD"  @if(Auth::user()->company_state=='MD') selected @endif>MD</option>



                                                        <option value="MA"  @if(Auth::user()->company_state=='MA') selected @endif>MA</option>



                                                        <option value="MI"  @if(Auth::user()->company_state=='MI') selected @endif>MI</option>



                                                        <option value="MN"  @if(Auth::user()->company_state=='MN') selected @endif>MN</option>



                                                        <option value="MS"  @if(Auth::user()->company_state=='MS') selected @endif>MS</option>



                                                        <option value="MO"  @if(Auth::user()->company_state=='MO') selected @endif>MO</option>



                                                        <option value="MT"  @if(Auth::user()->company_state=='MT') selected @endif>MT</option>



                                                        <option value="NE"  @if(Auth::user()->company_state=='NE') selected @endif>NE</option>



                                                        <option value="NV"  @if(Auth::user()->company_state=='NV') selected @endif>NV</option>



                                                        <option value="NH"  @if(Auth::user()->company_state=='NH') selected @endif>NH</option>



                                                        <option value="NJ"  @if(Auth::user()->company_state=='NJ') selected @endif>NJ</option>



                                                        <option value="NM"  @if(Auth::user()->company_state=='NM') selected @endif>NM</option>



                                                        <option value="NY"  @if(Auth::user()->company_state=='NY') selected @endif>NY</option>



                                                        <option value="NC"  @if(Auth::user()->company_state=='NC') selected @endif>NC</option>



                                                        <option value="ND"  @if(Auth::user()->company_state=='ND') selected @endif>ND</option>



                                                        <option value="MP"  @if(Auth::user()->company_state=='MP') selected @endif>MP</option>



                                                        <option value="OH"  @if(Auth::user()->company_state=='OH') selected @endif>OH</option>



                                                        <option value="OK"  @if(Auth::user()->company_state=='OK') selected @endif>OK</option>



                                                        <option value="OR"  @if(Auth::user()->company_state=='OR') selected @endif>OR</option>



                                                        <option value="PW"  @if(Auth::user()->company_state=='PW') selected @endif>PW</option>



                                                        <option value="PA"  @if(Auth::user()->company_state=='PA') selected @endif>PA</option>



                                                        <option value="PR"  @if(Auth::user()->company_state=='PR') selected @endif>PR</option>



                                                        <option value="RI"  @if(Auth::user()->company_state=='RI') selected @endif>RI</option>



                                                        <option value="SC"  @if(Auth::user()->company_state=='SC') selected @endif>SC</option>



                                                        <option value="SD"  @if(Auth::user()->company_state=='SD') selected @endif>SD</option>



                                                        <option value="TN"  @if(Auth::user()->company_state=='TN') selected @endif>TN</option>



                                                        <option value="TX"  @if(Auth::user()->company_state=='TX') selected @endif>TX</option>



                                                        <option value="UT"  @if(Auth::user()->company_state=='UT') selected @endif>UT</option>



                                                        <option value="VT"  @if(Auth::user()->company_state=='VT') selected @endif>VT</option>



                                                        <option value="VI"  @if(Auth::user()->company_state=='VI') selected @endif>VI</option>



                                                        <option value="VA"  @if(Auth::user()->company_state=='VA') selected @endif>VA</option>



                                                        <option value="WA"  @if(Auth::user()->company_state=='WA') selected @endif>WA</option>



                                                        <option value="WV"  @if(Auth::user()->company_state=='WV') selected @endif>WV</option>



                                                        <option value="WI"  @if(Auth::user()->company_state=='WI') selected @endif>WI</option>



                                                        <option value="WY"  @if(Auth::user()->company_state=='WY') selected @endif>WY</option>



                                                    </select>



                                                    @if ($errors->has('company_state'))



                                                    <span class="help-block">



                                                        <strong>{{ $errors->first('company_state') }}</strong>



                                                    </span>



                                                    @endif



                                                </div>



                                            </div>



                                            <div class="col-md-4 col-xs-4 mt-10">



                                                <input type="text" value="{{Auth::user()->company_zip}}" name="company_zip" id="company_zip" class="form-control" placeholder="Zip" >



                                                @if ($errors->has('company_zip'))



                                                <span class="help-block">



                                                    <strong>{{ $errors->first('company_zip') }}</strong>



                                                </span>



                                                @endif



                                            </div>



                                        </div>



                                    </div>

                                    <div class="col-xs-1"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                                </div>

                                <div class="form-tab">

                                    <label class="control-label col-lg-4 col-md-4">Telephone No1. :</label>

                                    <div class="col-lg-6 col-md-7">



                                        <div class="row">



                                            <div class="col-md-5 col-xs-5">



                                                <input type="tel" value="{{Auth::user()->company_telphone}}" id="company_telphone" name="company_telphone" class="form-control" placeholder="(000)000-0000" >



                                                @if ($errors->has('company_telphone'))



                                                <span class="help-block">



                                                    <strong>{{ $errors->first('company_telphone') }}</strong>



                                                </span>



                                                @endif



                                            </div>



                                            <div class="col-md-3 col-xs-3 mt-10">



                                                <div class="row mt-r">



                                                    <select name="company_tel_type" id="company_tel_type" class="form-control" placeholder="">



                                                        <option value="Office" @if(Auth::user()->company_tel_type=='Office') selected @endif>Office</option>



                                                        <option value="Mobile" @if(Auth::user()->company_tel_type=='Mobile') selected @endif>Mobile</option>



                                                    </select>



                                                    @if ($errors->has('company_tel_type'))



                                                    <span class="help-block">



                                                        <strong>{{ $errors->first('company_tel_type') }}</strong>



                                                    </span>



                                                    @endif



                                                </div>



                                            </div>



                                            <div class="col-md-4 col-xs-4 mt-10">



                                                <input class="form-control fsc-input" @if(Auth::user()->company_tel_type=='Office') @else readonly="" @endif id="company_tel_ext" name="company_tel_ext" value="{{ Auth::user()->company_tel_ext}}" placeholder="Ext" type="text">



                                            </div>



                                        </div>



                                    </div>

                                    <div class="col-xs-1"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                                </div>

                                <div class="form-tab">

                                    <label class="control-label col-lg-4 col-md-4">Telephone No2. :</label>

                                    <div class="col-lg-6 col-md-7">



                                        <div class="row">



                                            <div class="col-md-5 col-xs-5">



                                                <input type="tel" value="{{Auth::user()->company_telphone2}}" id="company_telphone2" name="company_telphone2" class="form-control" placeholder="(000)000-0000" >



                                                @if ($errors->has('company_telphone2'))



                                                <span class="help-block">



                                                    <strong>{{ $errors->first('company_telphone2') }}</strong>



                                                </span>



                                                @endif



                                            </div>



                                            <div class="col-md-3 col-xs-3 mt-10">



                                                <div class="row mt-r">



                                                    <select name="company_tel_type2" id="company_tel_type2" class="form-control" placeholder="">



                                                        <option value="Office" @if(Auth::user()->company_tel_type2=='Office') selected @endif>Office</option>



                                                        <option value="Mobile" @if(Auth::user()->company_tel_type2=='Mobile') selected @endif>Mobile</option>



                                                    </select>



                                                    @if ($errors->has('company_tel_type2'))



                                                    <span class="help-block">



                                                        <strong>{{ $errors->first('company_tel_type2') }}</strong>



                                                    </span>



                                                    @endif



                                                </div>



                                            </div>



                                            <div class="col-md-4 col-xs-4 mt-10">



                                                <input class="form-control fsc-input" @if(Auth::user()->company_tel_type=='Office') @else readonly="" @endif id="company_tel_ext2" name="company_tel_ext2" value="{{ Auth::user()->company_tel_ext2}}" placeholder="Ext" type="text">



                                            </div>



                                        </div>



                                    </div>

                                    <div class="col-xs-1"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                                </div>      

                                <div class="form-tab">

                                    <label class="control-label col-lg-4 col-md-4">Fax No. :</label>

                                    <div class="col-lg-6 col-md-7">



                                        <div class="row">



                                            <div class="col-md-5">



                                                <input type="text" id="company_fax" value="{{Auth::user()->company_fax}}" name="company_fax" class="form-control" placeholder="(999) 999-9999" >



                                            </div>



                                        </div>



                                    </div>

                                </div>

                                <div class="form-tab">

                                    <label class="control-label col-lg-4 col-md-4">Website :</label>

                                    <div class="col-lg-6 col-md-7">

                                        <div class="row">

                                            <div class="col-md-8 pr-0">

                                                <input type="text" value="{{Auth::user()->company_website}}" name="company_website" class="form-control" placeholder="Website" >

                                            </div>

                                        </div>

                                    </div>

                                </div>

                                <div class="form-tab">

                                    <label class="control-label col-lg-4 col-md-4">Email :</label>

                                    <div class="col-lg-6 col-md-7">

                                        <div class="row">

                                            <div class="col-md-8 pr-0">

                                                <input type="text" value="{{Auth::user()->company_email}}" name="company_email" id="company_email" class="form-control" placeholder="Email" >

                                            </div>

                                        </div>



                                    </div>

                                </div>



                                <div class="form-tab-title">

                                    <h4>Physical Address</h4>

                                </div>



                                <div class="form-tab">

                                    <div class="control-label col-lg-4 col-md-4"></div>

                                    <div class="col-lg-6 col-md-7">



                                        <div class="row">



                                            <div class="col-md-8">

                                            <span style=""> <input style="top: 2px;" type="checkbox" @if(Auth::user()->sameaddress) checked @endif class="larger-checkbox" value='1' name="billingphical" onclick="FillPhical(this.form)"></span>

                                                 <label  style="margin-left: 35px;padding: 0 !important;">Same As Above Company Address</label>



                                            </div>



                                        </div>



                                    </div>

                                </div>



                                <div class="form-tab">

                                    <label class="control-label col-lg-4 col-md-4">Physical Address 1 :</label>

                                    <div class="col-lg-6 col-md-7">



                                        <div class="row">



                                            <div class="col-md-12">



                                                <input type="text" class="form-control" id="physical_1" name="physical_1" value="{{ Auth::user()->physical_1}}" @if(Auth::user()->sameaddress) readonly @endif>



                                            </div>



                                        </div>



                                    </div>

                                </div>



                                <div class="form-tab">

                                    <label class="control-label col-lg-4 col-md-4">Physical Address 2 :</label>

                                    <div class="col-lg-6 col-md-7">



                                        <div class="row">



                                            <div class="col-md-12">



                                                <input type="text" class="form-control" id="physical_2" name="physical_2" value="{{ Auth::user()->physical_2}}" @if(Auth::user()->sameaddress) readonly @endif>



                                            </div>



                                        </div>



                                    </div>

                                </div>



                                <div class="form-tab">

                                    <label class="control-label col-lg-4 col-md-4">City / State / Zip :</label>

                                    <div class="col-lg-6 col-md-7">



                                        <div class="row">



                                            <div class="col-md-5 col-xs-5">



                                                <input name="physical_city" value="{{ Auth::user()->physical_city}}" type="text" id="physical_city" class="form-control" @if(Auth::user()->sameaddress) readonly @endif>



                                            </div>



                                            <div class="col-md-3 col-xs-3 mt-10">



                                                <div class="row mt-r">

                                                  

                                                    <select name="physical_state" id="physical_state" class="form-control fsc-input" @if(Auth::user()->sameaddress) readonly style="appearance:none" @endif>



                                                        @if(empty(Auth::user()->physical_state))



                                                        <option value="">State</option>



                                                        @else



                                                        <option value="{{ Auth::user()->physical_state}}">{{ Auth::user()->physical_state}}</option>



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

                                                   



                                                </div>



                                            </div>



                                            <div class="col-md-4 col-xs-4 mt-10">



                                                <input name="physical_zip" value="{{ Auth::user()->physical_zip}}" type="text" id="physical_zip" class="form-control" @if(Auth::user()->sameaddress) readonly @endif>







                                            </div>



                                        </div>



                                    </div>

                                </div>



                                <div class="form-tab">

                                    <label class="control-label col-lg-4 col-md-4">County / Code :</label>

                                    <div class="col-lg-6 col-md-7">



                                        <div class="row">



                                            <div class="col-md-5 col-xs-5">



                                                <select name="physical_county" id="physical_county" required class="form-control fsc-input">



                                                    @foreach($taxstate as $v)



                                                    <option value="{{$v->county}}" @if($v->county==Auth::user()->physical_county) selected @endif>{{$v->county}}</option>



                                                    @endforeach



                                                </select>



                                            </div>                                                                              



                                            <div class="col-md-3 col-xs-3 mt-10">       



                                                <div class="row mt-r">



                                                    <input name="physical_county_no" value="{{ Auth::user()->physical_county_no}}" type="text" id="physical_county_no" class="form-control" readonly="">



                                                </div>



                                            </div>



                                        </div>



                                    </div>

                                </div> 



                               



                                <div class="form-tab-button">

                                    <div class="col-xs-12">                                       

                                        <div class="btn-box" style="margin-top: 10px;">

                                            <ul style="margin-bottom: 0;">

                                                <li><input type="submit" class="btn_new_save " id="primary1" name="submit" value="Save" ></li>

                                                <li><a href="{{url('/Ganesh-Admin/profile')}}" class="btn_new_cancel"> Cancel </a>   </li>

                                            </ul>                                           

                                        </div>

                                    </div>



                                </div>

                        </form> 

                            </div>



                            <div class="tab-pane  {{$active2}} con-tab" id="2">



                                <div class="form-tab-title">



                                    <h4>Contact Information     </h4>



                                </div>



                                <form method="post" class="" autocomplete="off" id="adminform" action="{{route('adminprofile.updateContactInfo',Auth::user()->id)}}" enctype="multipart/form-data" >

                                        

                                    {{csrf_field()}}{{method_field('POST')}}



                                    <input type="hidden" id="tabtoredirect2" name="tabtoredirect" value="2">



                                    <div class="form-tab name-box">



                                        <label class="control-label col-lg-4 col-md-4">Name :</label>



                                        <div class="col-lg-6 col-md-8">



                                            <div class="row">



                                                <div class="col-md-2 col-xs-2 newres">



                                                    <select name="mr" id="mr" class="form-control" placeholder="Mr." style="width: 100%;">



                                                        <option value="mr" @if(Auth::user()->mr=='mr') selected @endif>Mr.</option>



                                                        <option value="mrs" @if(Auth::user()->mr=='mrs') selected @endif>Mrs.</option>



                                                        <option value="miss" @if(Auth::user()->mr=='miss') selected @endif>Miss.</option>



                                                        <option value="ms" @if(Auth::user()->mr=='ms') selected @endif>Ms.</option>



                                                        <option value="dr" @if(Auth::user()->mr=='dr') selected @endif>Dr.</option>



                                                        <option value="er" @if(Auth::user()->mr=='er') selected @endif>Er.</option>



                                                    </select>



                                                </div>



                                                <div class="col-md-4 col-xs-4 mt-10 p-0 newres2">



                                                    <input type="text" value="{{Auth::user()->first_name}}" name="first_name" class="form-control" placeholder="First Name" >



                                                </div>



                                                <div class="col-md-2 col-xs-2 mt-10 pr-0">



                                                        <input type="text" value="{{Auth::user()->mid_name}}" name="mid_name" class="form-control" maxlength="1" placeholder="M" >

                                                </div>



                                                <div class="col-md-4 col-xs-4 mt-10">



                                                    <input type="text" value="{{Auth::user()->last_name}}" name="last_name" class="form-control" placeholder="Last Name" >



                                                </div>



                                            </div>



                                        </div>



                                    </div>

                                    <div class="form-tab">



                                        <div class="control-label col-lg-4 col-md-4"></div>



                                        <div class="col-lg-6 col-md-8">



                                            <div class="row">



                                                <div class="col-md-8">

                                                <span ><input type="checkbox" @if(!empty(Auth::user()->samecontactaddress)) checked @endif class="larger-checkbox" value="1" name="samecontactaddress" onclick="FillFax(this.form)"></span>

                                                    <label style="margin-left: 35px;padding: 0 !important;">Same As Company Address</label>

                                                    

                                                </div>



                                            </div>



                                        </div>



                                    </div>



                                    <div class="form-tab">



                                        <label class="control-label col-lg-4 col-md-4">Address 1 :</label>



                                        <div class="col-lg-6 col-md-8">



                                            <div class="row">



                                                <div class="col-md-12">



                                                    <input type="text" value="{{Auth::user()->address}}" name="address" id="address" class="form-control valid" placeholder="Address 1" aria-invalid="false" @if(!empty(Auth::user()->samecontactaddress)) readonly @endif>

                                                

                                                </div>



                                            </div>



                                        </div>



                                    </div>





                                    <div class="form-tab">



                                        <label class="control-label col-lg-4 col-md-4">Address 2 :</label>



                                        <div class="col-lg-6 col-md-8">



                                            <div class="row">



                                                <div class="col-md-12">

                                                    <input type="text" value="{{Auth::user()->address2}}" name="address2" id="address22" class="form-control valid" placeholder="Address 2" aria-invalid="false" @if(!empty(Auth::user()->samecontactaddress)) readonly @endif>

                                                </div>



                                            </div>



                                        </div>



                                    </div>

                                    <!--<div class="form-tab">



                                        <div class="col-md-4"></div>



                                        <div class="col-md-6">



                                            <div class="row">



                                                <div class="col-md-8">



                                                    <input type="checkbox" @if(Auth::user()->sameaddress) checked @endif class="" value='1' name="billingcity" onclick="Fillcity(this.form)">  <label>Same As  Company </label>



                                                </div>



                                            </div>



                                        </div>



                                    </div>-->





                                    <div class="form-tab">



                                        <label class="control-label col-lg-4 col-md-4">City / State / Zip :</label>



                                        <div class="col-lg-8 col-md-8">



                                            <div class="row">



                                                <div class="col-md-3 col-xs-4">



                                                    <input type="text" value="{{Auth::user()->city}}" name="city"  id="city" class="form-control"  placeholder="City" @if(!empty(Auth::user()->samecontactaddress)) readonly @endif>



                                                </div>



                                                <div class="col-md-3 col-xs-4">



                                                    <div class="row mt-r">



                                                        <select name="state" id="state" class="form-control" placeholder="State" @if(!empty(Auth::user()->samecontactaddress)) readonly style="appearance:none" @endif>

                                                            

                                                            <option value="AK" @if(Auth::user()->state=='AK') selected @endif>AK</option>



                                                            <option value="AS" @if(Auth::user()->state=='AS') selected @endif>AS</option>



                                                            <option value="AZ"  @if(Auth::user()->state=='AZ') selected @endif>AZ</option>



                                                            <option value="AR"  @if(Auth::user()->state=='AR') selected @endif>AR</option>



                                                            <option value="CA"  @if(Auth::user()->state=='CA') selected @endif>CA</option>



                                                            <option value="CO"  @if(Auth::user()->state=='CO') selected @endif>CO</option>



                                                            <option value="CT"  @if(Auth::user()->state=='CT') selected @endif>CT</option>



                                                            <option value="DE"  @if(Auth::user()->state=='DE') selected @endif>DE</option>



                                                            <option value="DC"  @if(Auth::user()->state=='DC') selected @endif>DC</option>



                                                            <option value="FM"  @if(Auth::user()->state=='FM') selected @endif>FM</option>



                                                            <option value="FL"  @if(Auth::user()->state=='FL') selected @endif>FL</option>



                                                            <option value="GA"  @if(Auth::user()->state=='GA') selected @endif>GA</option>



                                                            <option value="GU"  @if(Auth::user()->state=='GU') selected @endif>GU</option>



                                                            <option value="HI"  @if(Auth::user()->state=='HI') selected @endif>HI</option>



                                                            <option value="ID"  @if(Auth::user()->state=='ID') selected @endif>ID</option>



                                                            <option value="IL"  @if(Auth::user()->state=='IL') selected @endif>IL</option>



                                                            <option value="IN"  @if(Auth::user()->state=='IN') selected @endif>IN</option>



                                                            <option value="IA"  @if(Auth::user()->state=='IA') selected @endif>IA</option>



                                                            <option value="KS"  @if(Auth::user()->state=='KS') selected @endif>KS</option>



                                                            <option value="KY"  @if(Auth::user()->state=='KY') selected @endif>KY</option>



                                                            <option value="LA"  @if(Auth::user()->state=='LA') selected @endif>LA</option>



                                                            <option value="ME"  @if(Auth::user()->state=='ME') selected @endif>ME</option>



                                                            <option value="MH"  @if(Auth::user()->state=='MH') selected @endif>MH</option>



                                                            <option value="MD"  @if(Auth::user()->state=='MD') selected @endif>MD</option>



                                                            <option value="MA"  @if(Auth::user()->state=='MA') selected @endif>MA</option>



                                                            <option value="MI"  @if(Auth::user()->state=='MI') selected @endif>MI</option>



                                                            <option value="MN"  @if(Auth::user()->state=='MN') selected @endif>MN</option>



                                                            <option value="MS"  @if(Auth::user()->state=='MS') selected @endif>MS</option>



                                                            <option value="MO"  @if(Auth::user()->state=='MO') selected @endif>MO</option>



                                                            <option value="MT"  @if(Auth::user()->state=='MT') selected @endif>MT</option>



                                                            <option value="NE"  @if(Auth::user()->state=='NE') selected @endif>NE</option>



                                                            <option value="NV"  @if(Auth::user()->state=='NV') selected @endif>NV</option>



                                                            <option value="NH"  @if(Auth::user()->state=='NH') selected @endif>NH</option>



                                                            <option value="NJ"  @if(Auth::user()->state=='NJ') selected @endif>NJ</option>



                                                            <option value="NM"  @if(Auth::user()->state=='NM') selected @endif>NM</option>



                                                            <option value="NY"  @if(Auth::user()->state=='NY') selected @endif>NY</option>



                                                            <option value="NC"  @if(Auth::user()->state=='NC') selected @endif>NC</option>



                                                            <option value="ND"  @if(Auth::user()->state=='ND') selected @endif>ND</option>



                                                            <option value="MP"  @if(Auth::user()->state=='MP') selected @endif>MP</option>



                                                            <option value="OH"  @if(Auth::user()->state=='OH') selected @endif>OH</option>



                                                            <option value="OK"  @if(Auth::user()->state=='OK') selected @endif>OK</option>



                                                            <option value="OR"  @if(Auth::user()->state=='OR') selected @endif>OR</option>



                                                            <option value="PW"  @if(Auth::user()->state=='PW') selected @endif>PW</option>



                                                            <option value="PA"  @if(Auth::user()->state=='PA') selected @endif>PA</option>



                                                            <option value="PR"  @if(Auth::user()->state=='PR') selected @endif>PR</option>



                                                            <option value="RI"  @if(Auth::user()->state=='RI') selected @endif>RI</option>



                                                            <option value="SC"  @if(Auth::user()->state=='SC') selected @endif>SC</option>



                                                            <option value="SD"  @if(Auth::user()->state=='SD') selected @endif>SD</option>



                                                            <option value="TN"  @if(Auth::user()->state=='TN') selected @endif>TN</option>



                                                            <option value="TX"  @if(Auth::user()->state=='TX') selected @endif>TX</option>



                                                            <option value="UT"  @if(Auth::user()->state=='UT') selected @endif>UT</option>



                                                            <option value="VT"  @if(Auth::user()->state=='VT') selected @endif>VT</option>



                                                            <option value="VI"  @if(Auth::user()->state=='VI') selected @endif>VI</option>



                                                            <option value="VA"  @if(Auth::user()->state=='VA') selected @endif>VA</option>



                                                            <option value="WA"  @if(Auth::user()->state=='WA') selected @endif>WA</option>



                                                            <option value="WV"  @if(Auth::user()->state=='WV') selected @endif>WV</option>



                                                            <option value="WI"  @if(Auth::user()->state=='WI') selected @endif>WI</option>



                                                            <option value="WY"  @if(Auth::user()->state=='WY') selected @endif>WY</option>



                                                        </select>



                                                    </div>



                                                </div>



                                                <div class="col-md-3 col-xs-4">



                                                    <input type="text" name="zip" id="zip" value="{{Auth::user()->zip}}" class="form-control"  placeholder="Zip" @if(!empty(Auth::user()->samecontactaddress)) readonly @endif>



                                                </div>



                                            </div>



                                        </div>



                                    </div>

                                    <div class="form-tab">



                                        <div class="control-label col-lg-4 col-md-4"></div>



                                        <div class="col-lg-6 col-md-8">



                                            <div class="row">



                                                <div class="col-md-8">

                                                <span> <input type="checkbox" @if(!empty(Auth::user()->sametelephone)) checked @endif class="larger-checkbox" value='1' name="sametelephone" onclick="Filltelephone(this.form)"></span>

                                                    <label style="margin-left: 35px;padding: 0 !important;">Same As  Company Telephone</label>

                                                

                                                </div>



                                            </div>



                                        </div>



                                    </div>



                                    <div class="form-tab">



                                        <label class="control-label col-lg-4 col-md-4">Telephone No. 1 :</label>



                                        <div class="col-lg-8 col-md-8">



                                            <div class="row">



                                                <div class="col-md-4 col-lg-3 col-xs-4">



                                                    <input type="text" name="telephone" 



                                                        value="{{Auth::user()->telephone}}" id="telephone" class="form-control" placeholder="Telephone No" @if(!empty(Auth::user()->sametelephone)) readonly @endif>



                                                </div>



                                                <div class="col-md-3 col-xs-4">



                                                    <div class="row mt-r">



                                                        <select id="telephone_type" name="telephone_type" class="form-control" placeholder="" @if(!empty(Auth::user()->sametelephone)) readonly style="appearance:none" @endif>



                                                            <option value="Office" @if(Auth::user()->telephone_type=='Office') selected @endif>Office</option>



                                                            <option value="Mobile" @if(Auth::user()->telephone_type=='Mobile') selected @endif>Mobile</option>



                                                            <option value="Resident" @if(Auth::user()->telephone_type=='Resident') selected @endif>Resident</option>



                                                            <option value="Other" @if(Auth::user()->telephone_type=='Other') selected @endif>Other</option>



                                                        </select>



                                                        @if ($errors->has('telephone_type'))



                                                        <span class="help-block">



                                                            <strong>{{ $errors->first('telephone_type') }}</strong>



                                                        </span>



                                                        @endif



                                                    </div>



                                                </div>



                                                <div class="col-md-3 col-xs-4">



                                                    <input class="form-control fsc-input" @if(Auth::user()->telephone_type=='Office') @else readonly="" @endif id="telephone_ext" maxlength="5" name="telephone_ext" value="{{ Auth::user()->telephone_ext}}" placeholder="Ext" type="text" @if(!empty(Auth::user()->sametelephone)) readonly @endif>



                                                </div>



                                            </div>



                                        </div>



                                    </div>



                                    <div class="form-tab">



                                        <label class="control-label col-lg-4 col-md-4">Telephone No. 2 :</label>



                                        <div class="col-lg-8 col-md-8">



                                            <div class="row">



                                                <div class="col-md-4 col-lg-3 col-xs-4">







                                                    <input type="text" name="telephone2" 



                                                        value="{{Auth::user()->telephone2}}" id="telephone2" class="form-control" placeholder="Telephone No" @if(!empty(Auth::user()->sametelephone)) readonly @endif >



                                                </div>







                                                <div class="col-md-3 col-xs-4" >



                                                    <div class="row mt-r">



                                                        <select id="telephone2_type" name="telephone2_type" class="form-control" placeholder="" @if(!empty(Auth::user()->sametelephone)) readonly style="appearance:none" @endif>



                                                            <option value="Office" @if(Auth::user()->telephone2_type=='Office') selected @endif>Office</option>



                                                            <option value="Mobile" @if(Auth::user()->telephone2_type=='Mobile') selected @endif>Mobile</option>



                                                            <option value="Resident" @if(Auth::user()->telephone2_type=='Resident') selected @endif>Resident</option>



                                                            <option value="Other" @if(Auth::user()->telephone2_type=='Other') selected @endif>Other</option>



                                                        </select>



                                                        @if ($errors->has('telephone2_type'))



                                                        <span class="help-block">



                                                            <strong>{{ $errors->first('telephone2_type') }}</strong>



                                                        </span>



                                                        @endif



                                                    </div>



                                                </div>



                                                <div class="col-md-3 col-xs-4">



                                                    <input class="form-control" @if(Auth::user()->telephone2_type=='Office') @else readonly="" @endif id="telephone2_ext" maxlength="5" name="telephone2_ext" value="{{ Auth::user()->telephone2_ext}}" placeholder="Ext" type="text" @if(!empty(Auth::user()->sametelephone)) readonly @endif>



                                                </div>



                                            </div>



                                        </div>



                                    </div>





                                    <div class="form-tab">



                                        <div class="control-label col-lg-4 col-md-4"></div>



                                        <div class="col-lg-6 col-md-8">



                                            <div class="row">



                                                <div class="col-md-8">

                                                <span><input type="checkbox" @if(Auth::user()->samefax) checked @endif class="larger-checkbox" value='1' name="samefax" onclick="FillFax123(this.form)"></span>

                                                    <label style="margin-left: 35px;padding: 0 !important;">Same As Fax No</label> 



                                                </div>



                                            </div>



                                        </div>



                                    </div>

                                

                                    <div class="form-tab">



                                        <label class="control-label col-lg-4 col-md-4">Fax No. :</label>



                                        <div class="col-lg-8 col-md-8">



                                            <div class="row">



                                                <div class="col-md-4 col-lg-3">



                                                    <input type="text" name="fax" id="fax" value="{{Auth::user()->fax}}" class="form-control"  placeholder="Fax Number" @if(!empty(Auth::user()->samefax)) readonly @endif>



                                                </div>



                                            </div>



                                        </div>



                                    </div>

                                    <div class="form-tab">



                                        <div class="control-label col-lg-4 col-md-4"></div>



                                        <div class="col-lg-6 col-md-8">



                                            <div class="row">



                                                <div class="col-md-8">

                                                <span><input type="checkbox" @if(Auth::user()->samecontactemail) checked @endif class="larger-checkbox" value='1' name="samecontactemail" onclick="Fillemail(this.form)" ></span>

                                                    <label style="margin-left: 35px;padding: 0 !important;">Same As  Company Email</label>



                                                </div>



                                            </div>



                                        </div>



                                    </div>





                                    <div class="form-tab">



                                        <label class="control-label col-lg-4 col-md-4">Email :</label>



                                        <div class="col-lg-6 col-md-8">



                                            <div class="row">



                                                <div class="col-md-12">



                                                    <input type="email" value="{{Auth::user()->email}}" name="contactemail" id="email" class="form-control" placeholder="Email" @if(!empty(Auth::user()->samecontactemail)) readonly @endif>



                                                </div>



                                            </div>



                                        </div>



                                    </div>



                                    <div class="form-tab-button">

                                        <div class="col-xs-12" style="margin-top: 10px;">

                                            <div class="btn-box">

                                                <ul style="margin-bottom: 0;">

                                                    <li><input type="submit" class="btn_new_save" id="primary1" name="submit" value="Save" ></li>

                                                    <li><a href="{{url('/Ganesh-Admin/profile')}}" class="btn_new_cancel"> Cancel </a></li>

                                                </ul>

                                            </div>                                                   

                                        </div>

                                    </div>



                                </form>



                            </div>







                            <div class="tab-pane log-info {{$active3}}" id="3">







                                <div class="form-tab-title">



                                    <h4>Login Information</h4>



                                </div>



                        <form method="post" class="" autocomplete="off" id="adminform" action="{{route('adminprofile.updateSecurityInfo',Auth::user()->id)}}" enctype="multipart/form-data" >

                            

                            {{csrf_field()}}{{method_field('POST')}}



                                <input type="hidden" id="tabtoredirect3" name="tabtoredirect" value="3">



                                <div class="form-tab">



                                    <label class="control-label col-lg-4 col-md-4">User Name :</label>



                                      <div class="col-lg-5 col-md-6">



                                        <input type="text" name="username" value="{{Auth::user()->email}}" class="form-control" placeholder="User Name" >



                                    </div>



                                </div>



                                <div class="form-tab {{ $errors->has('password') ? ' has-error' : '' }}">



                                    <label class="control-label col-lg-4 col-md-4">Old Password :</label>



                                    <div class="col-lg-5 col-md-6 pass-icon">



                                        <input type="password" name="password" value="{{Auth::user()->newpassword}}" readonly class="form-control" id="passwordField">

                                            <i class="fa fa-fw field-icon toggle-password fa-eye-slash" id="togglePassword"></i>



                                        <input type="hidden" class="form-control" id="flag" value="@if(empty(Auth::user()->flag)) 1 @else {{Auth::user()->flag+1}} @endif" name="flag"> 



                                        @if ($errors->has('password'))



                                        <span class="help-block">



                                            <strong>{{ $errors->first('password') }}</strong>



                                        </span>



                                        @endif



                                    </div>



                                </div>







                                <div class="form-tab">



                                    <label class="control-label col-lg-4 col-md-4">New Password :</label>



                                      <div class="col-lg-5 col-md-6">



                                        <input type="password" name="newpassword" id="newpassword" value="" class="form-control" autocomplete="new-password">



                                        <div id="messages"></div>



                                        <div class="pwstrength_viewport_progress"></div>



                                    </div>



                                </div>







                                <div class="form-tab">



                                    <label class="control-label col-lg-4 col-md-4">Confirm  Password :</label>



                                      <div class="col-lg-5 col-md-6">



                                        <input type="password" name="cpassword" id="cpassword" class="form-control">



                                    </div>



                                </div>







                                <div class="form-tab">



                                    <label class="control-label col-lg-4 col-md-4">Reset Days :</label>



                                      <div class="col-lg-5 col-md-6">



                                        <div class="row">



                                            <div class="col-md-4">



                                                <select name="resetdays" onchange="addday(this)" id="resetdays" class="form-control" placeholder="State">



                                                    <option value="">Reset Days</option>



                                                    <option value="30" @if(Auth::user()->resetdays=='30') selected @endif>30</option>



                                                    <option value="90" @if(Auth::user()->resetdays=='90') selected @endif>90</option>



                                                    <option value="120" @if(Auth::user()->resetdays=='120') selected @endif>120</option>



                                                </select>



                                            </div>



                                            <label class="col-md-3">Reset Date :</label>



                                            <div class="col-md-5">



                                                <input type="text" name="reset_date" id="reset_date" value="{{date('M/d/Y', strtotime(Auth::user()->reset_date))}}" class="form-control reset_date" readonly="">

                                                                                                     



                                            </div>



                                        </div>



                                    </div>



                                </div>







                                <div class="form-tab-title">



                                    <h4>Security Information</h4>



                                </div>



                                <div class="form-group  ">



                                    <div class="control-label col-lg-4 col-md-4">&nbsp;</div>



                                    <div class="col-lg-5 col-md-6">



                                        <span style=""><input type="checkbox" id="myCheck" onclick="myFunctionquestion()" name="myCheck"></span><label class="fsc-form-label" for="myCheck" style="margin-left: 35px;padding-top: 0 !important;"> Show Security Question </label>



                                    </div>



                                </div>



                                <div class="questionbox" id="questionbox" style="display:none;">



                                    <div class="form-tab">



                                        <label class="control-label col-lg-4 col-md-4">Security Q-1 :</label>



                                          <div class="col-lg-5 col-md-6">



                                            <select name="que1" id="question1" class="form-control">



                                                <option value="What was your favorite place to visit as a child?" @if(Auth::user()->que1=='What was your favorite place to visit as a child?') selected @endif>What was your favorite place to visit as a child?</option>



                                                <option value="Who is your favorite actor, musician, or artist?" @if(Auth::user()->que1=='Who is your favorite actor, musician, or artist?') selected @endif> Who is your favorite actor, musician, or artist?</option>



                                                <option value="What is the name of your favorite pet?" @if(Auth::user()->que1=='What is the name of your favorite pet?') selected @endif> What is the name of your favorite pet?</option>



                                                <option value="In what city were you born?" @if(Auth::user()->que1=='In what city were you born?') selected @endif> In what city were you born?</option>



                                                <option value="What is the name of your first school?" @if(Auth::user()->que1=='What is the name of your first school?') selected @endif> What is the name of your first school?</option>



                                            </select>



                                        </div>



                                    </div>







                                    <div class="form-tab">



                                        <label class="control-label col-lg-4 col-md-4">Answer Q-1 :</label>



                                          <div class="col-lg-5 col-md-6">



                                            <input type="password" id="answer1" name="ans1" value="{{Auth::user()->ans1}}" class="form-control" placeholder="" >



                                        </div>



                                        <div class="col-md-2">



                                            <input type="checkbox" id="ans1" onclick="myFunctionone1()"> <label class="fsc-form-label" for="ans1" style="margin-left: 35px;padding-top: 0 !important; white-space: nowrap;">Show answer </label>



                                        </div>



                                    </div>







                                    <div class="form-tab">



                                        <label class="control-label col-lg-4 col-md-4">Security Q-2 :</label>



                                          <div class="col-lg-5 col-md-6">



                                            <select name="que2" id="question2" class="form-control">



                                                <option value="What is your favorite movie?" @if(Auth::user()->que2=='What is your favorite movie?') selected @endif> What is your favorite movie?</option>



                                                <option value="What was the make of your first car?" @if(Auth::user()->que2=='What was the make of your first car?') selected @endif>What was the make of your first car?</option>



                                                <option value="What is your favorite color?" @if(Auth::user()->que2=='What is your favorite color?') selected @endif>What is your favorite color?</option>



                                                <option value="What is your father middle name?" @if(Auth::user()->que2=='What is your fathers middle name?') selected @endif> What is your father's middle name?</option>



                                                <option value="What is the name of your first grade teacher?" @if(Auth::user()->que2=='What is the name of your first grade teacher?') selected @endif> What is the name of your first grade teacher?</option>



                                            </select>



                                        </div>



                                    </div>







                                    <div class="form-tab">



                                        <label class="control-label col-lg-4 col-md-4">Answer Q-2 :</label>



                                        <div class="col-lg-5 col-md-6">



                                            <input  type="password" id="answer2" name="ans2" value="{{Auth::user()->ans2}}" class="form-control" placeholder="" >



                                        </div>



                                        <div class="col-md-2">



                                            <input type="checkbox" id="anstwo" onclick="myFunctionone2()"> <label class="fsc-form-label" for="anstwo" style="margin-left: 35px;padding-top: 0 !important; white-space: nowrap;">Show answer </label>



                                        </div>



                                    </div>







                                    <div class="form-tab">



                                        <label class="control-label col-lg-4 col-md-4">Security Q-3 :</label>



                                        <div class="col-lg-5 col-md-6">







                                            <select name="que3" id="question3" class="form-control">



                                                <option value="What was your high school mascot?" @if(Auth::user()->que3=='What was your high school mascot?') selected @endif>What was your high school mascot?</option>



                                                <option value="Which is your favorite web browser?" @if(Auth::user()->que3=='Which is your favorite web browser?') selected @endif> Which is your favorite web browser?</option>



                                                <option value="In what year was your father born?" @if(Auth::user()->que3=='In what year was your father born?') selected @endif> In what year was your father born?</option>



                                                <option value="What is the name of your favorite childhood friend?" @if(Auth::user()->que3=='What is the name of your favorite childhood friend?') selected @endif> What is the name of your favorite childhood friend?</option>



                                                <option value="What was your favorite food as a child?" @if(Auth::user()->que3=='What was your favorite food as a child?') selected @endif> What was your favorite food as a child?</option>



                                            </select>



                                        </div>



                                    </div>







                                    <div class="form-tab">



                                        <label class="control-label col-lg-4 col-md-4">Answer Q-3 :</label>



                                        <div class="col-lg-5 col-md-6">



                                            <input  type="password" id="answer3" name="ans3" value="{{Auth::user()->ans3}}" class="form-control" placeholder="" >



                                        </div>



                                        <div class="col-md-2">



                                            <input type="checkbox" id="ansthree" onclick="myFunctionone3()"> <label class="fsc-form-label" for="ansthree" style="margin-left: 35px;padding-top: 0 !important; white-space: nowrap;">Show answer </label>



                                        </div>



                                    </div>



                                </div>



                                <div class="form-tab-button">

                                    <div class="col-xs-12" style="margin-top: 10px;">

                                        <div class="btn-box">

                                            <ul>

                                                <li><input type="submit" class="btn_new_save" id="primary1" name="submit" value="Save" ></li>

                                                <li><a href="{{url('/Ganesh-Admin/profile')}}" class="btn_new_cancel"> Cancel </a></li>

                                            </ul>                                               

                                        </div>

                                    </div>

                                </div>

                            </form>  



                            </div>







                             <div class="tab-pane {{$active4}}" id="4">



                                <div class="form-tab-title">



                                <div class="title-box">

                                    <h4>Formation Information</h4>

                                                

                                    <a href="{{ url('/Ganesh-Admin/workstatus') }}?tab=1" title="Admin Work Status - Corporation" class="new-box">

                                        <img src="{{ s3_private_url('insuranceCompanylogo/Conv.png') }}" class="go-img" style="">

                                    </a>

                                    </div>

                                    

                                </div>



                        <form method="post" class="" autocomplete="off" id="adminform" action="{{route('adminprofile.updateFormationInfo',Auth::user()->id)}}" enctype="multipart/form-data" >

                            

                            {{csrf_field()}}{{method_field('POST')}}

                                    

                            <input type="hidden" id="tabtoredirect4" name="tabtoredirect" value="4">





                                <div class="form-tab">



                                    <label class="col-md-3">Type of Entity :</label>



                                    <div class="col-lg-6 col-md-6">



                                        <select type="text" class="form-control" name="typeofcorp" id="typeofcorp" placeholder="Enter Your Company Name" data-bv-field="typeofcorp" @if(!empty(Auth::user()->sos_certi_one)) readonly style="appearance:none" @endif  @if(!empty(Auth::user()->sos_certi_two)) readonly style="appearance:none" disabled @endif required>



                                            <option value="">---Select---</option>



                                            <option value="C Corporation" @if(Auth::user()->typeofcorp=='C Corporation') selected @endif>C Corporation</option>



                                            <option value="S Corporation" @if(Auth::user()->typeofcorp=='S Corporation') selected @endif>S Corporation</option>



                                            <option value="Double Member LLC" @if(Auth::user()->typeofcorp=='Double Member LLC') selected @endif>LLC Double Member</option>



                                            <option value="Single Member LLC" @if(Auth::user()->typeofcorp=='Single Member LLC') selected @endif>LLC Single Member</option>



                                        </select>                               



                                    </div>

                                    

                                </div>

                        

                                <div class="form-tab {{ $errors->has('state_of_formation') ? ' has-error' : '' }}">



                                    <label class="col-md-3">State of Formation :</label>



                                    <div class="col-md-2">



                                        <select name="state_of_formation" id="state_of_formation" class="form-control" style="appearance:none;" required>



                                            <?php



                                               $usa_states = \App\Models\State::where('countrycode','USA')->get();



                                            ?>



                                            <option value="">Select State</option>



                                            @foreach($usa_states AS $state)



                                                <option value="{{$state->code}}" @if(Auth::user()->state_of_formation == $state->code) selected @endif>{{$state->code}}</option>



                                            @endforeach



                                        </select>



                                        <!-- <input name="state_of_formation" value="{{Auth::user()->state_of_formation}}" type="text" placeholder="" id="state_of_formation" class="form-control" readonly="" > -->











                                        @if ($errors->has('state_of_formation'))



                                        <span class="help-block">



                                            <strong>{{ $errors->first('state_of_formation') }}</strong>



                                        </span>



                                        @endif



                                    </div>



                                    <label class="col-md-2">Date of Formation :</label>



                                    <div class="col-md-2">



                                        <input name="date_of_formation" value="{{date('m/d/Y',strtotime(Auth::user()->date_of_formation))}}" type="text" placeholder="" id="date_of_formation" class="form-control" required>



                                    </div>



                                </div>







                                <div class="form-tab">



                                    <label class="col-md-3">Legal Name :</label>



                                    <div class="col-lg-6 col-md-6">



                                        <input type="text" name="formation_legalname" id="formation_legalname" value="{{Auth::user()->formation_legalname}}" class="form-control" placeholder="Legal Name" required>



                                        <!--<input type="text" name="formation_legalname" value="{{Auth::user()->company_name}}" value="{{Auth::user()->formation_legalname}}" class="form-control" placeholder="Legal Name" >-->



                                    </div>



                                </div>







                                <div class="form-tab {{ $errors->has('contact_number') ? ' has-error' : '' }}">



                                    <label class="col-md-3">Control Number :</label>



                                    <div class="col-md-2">



                                        <input type="text" class="form-control" id="contact_number1" name="contact_number" maxlength="8" value="{{ Auth::user()->contact_number}}" style="text-transform: capitalize;" placeholder="Control Number" required>



                                        @if ($errors->has('contact_number'))



                                        <span class="help-block">



                                            <strong>{{ $errors->first('contact_number') }}</strong>



                                        </span>



                                        @endif



                                    </div>



                                    <div class="col-lg-2 col-md-3 custom-disabled cut-sect">

                                      



                                        <input type="radio" id="corporation" name="corporation" @if(Auth::user()->corporation=='Corporation') checked @endif maxlength="8" value="Corporation" style="text-transform: capitalize;" placeholder="Control Number">



                                        <span class="cust01" style="margin-left: 35px;padding-top: 0 !important; margin-top: 3px;">Corporation</span>



                                    </div>



                                    <div class="col-md-2 custom-disabled cut-sect">



                                        <input type="radio"  id="corporation1" @if(Auth::user()->corporation=='LLC') checked @endif name="corporation" maxlength="8" value="LLC" style="text-transform: capitalize;" placeholder="Control Number">



                                       <span class="cust01" style="margin-left: 35px;padding-top: 0 !important; margin-top: 3px;"> LLC</span>



                                    </div>



                                </div>







                                <div class="form-tab">



                                    <label class="col-md-3 corporation-certi">Certificate Of Corporation :</label>



                                    <label class="col-md-3 llc-certi">Certificate Of Organization :</label>



                                    <div class="col-md-8">



                                        <div class="row">                                            



                                            <div class="col-lg-6 col-md-6 sos-certi-one-view" style="position: relative;">



                                                <input type="hidden" id="uploaded_sos_certi_one" value="{{Auth::user()->sos_certi_one}}">



                                                <a href="javascript:void(0)">



                                                    <label num="sos_certi_one" class="corporation-certi openCertiModel btn btn-primary btn-block" style="text-align:center;background: #103b68 !important;color: white !important;border-color: #103b68 !important;border: 3px solid #103b68 !important;border-radius: 5px !important;margin-top:0px !important;">Certificate Of Corporation</label>

                                                    



                                                </a>                                                



                                                    <div class="" style="position: relative; margin-top: 15px;">

                                                        @if(!empty(Auth::user()->sos_certi_one))

                                                            <a href="{{ s3_private_url('internal/adminupload/' . Auth::user()->sos_certi_one, 10) }}" target="_blank" style="text-decoration: none;">

                                                        @else

                                                            <a href="javascript:void(0)" style="text-decoration: none;">

                                                        @endif

                                                                <label num="sos_certi_one" class="llc-certi openCertiModel btn btn-primary btn-block" style="text-align:center;background: #103b68 !important;color: white !important;border-color: #103b68 !important;border: 3px solid #103b68 !important;border-radius: 5px !important;margin-top:0px !important; cursor: pointer;">

                                                                    Certificate Of Organization

                                                                </label>

                                                                <span style="text-align: center !important; display: block; margin-top: 5px; word-wrap: break-word;"> 

                                                                    @if(!empty(Auth::user()->sos_certi_one)) {{ Auth::user()->sos_certi_one }} @endif

                                                                </span>

                                                            </a>

                                                    </div>



                                                    <?php //} ?>

                                            </div>



                                            <?php //} ?>



                                            <div class="col-lg-4 col-md-6 resbtn1">



                                                <label for="sos_certi_one" style="background-color: #0f5387; padding: 7px 17px !important; color: #fff !important; border-radius: 4px; cursor:pointer;">



                                                    Browse for File ...



                                                </label>                                                



                                                <input type="file" class="form-control" id="sos_certi_one" name="sos_certi_one" placeholder="" accept="application/pdf" style="visibility:hidden;position: absolute; top:0px;" <?php if(Auth::user()->sos_certi_one == null) { ?> required <?php } ?>>



                                                <?php if(Auth::user()->sos_certi_one != null) { ?>



                                                    <a href="{{route('deleteProfileCerti',['certificate'=>'sos_certi_one'])}}" onclick="return confirm('Are you sure?')" style="border: 1px solid #e70000; border-radius: 3px; display: inline-flex; align-items: center; justify-content: center;">



                                                        <i class="fa fa-trash" aria-hidden="true"></i>



                                                    </a>



                                                <?php } ?>



                                                <p class="file_name"></p>



                                                <p style="color: red;"></p>



                                            </div>



                                        </div>



                                        <!-- <div class="col-md-8">



                                        <div class="row">                                            



                                            



                                        </div>

                                    </div> -->



                                    </div>



                                </div>



                                <!-- <div class="form-tab">





                                    <label class="col-md-3 llc-certi">Certificate Of Organization :</label>



                                    

                                </div> -->

                                <div class="form-tab ">



                                    <label class="col-md-3 corporation-certi">Articles Of Incorporation :</label>



                                    <label class="col-md-3 llc-certi">Articles Of Organization :</label>



                                    <div class="col-md-8">



                                        <div class="row">                                       



                                            <?php //if(Auth::user()->sos_certi_two != null) { ?>



                                            <div class="col-lg-6 col-md-6  sos-certi-two-view" style="position: relative;">



                                                <input type="hidden" id="uploaded_sos_certi_two" value="{{Auth::user()->sos_certi_two}}">



                                                <a href="javascript:void(0)">



                                                    <label num="sos_certi_two" class="corporation-certi openCertiModel btn btn-primary btn-block" style="text-align:center;background: #103b68 !important;color: white !important;border-color: #103b68 !important;border: 3px solid #103b68 !important;border-radius: 5px !important;margin-top:0px !important;">Articles Of Incorporation</label>



                                                    <!-- <label num="sos_certi_two" class="llc-certi openCertiModel btn btn-primary btn-block" style="text-align:center;background: #103b68 !important;color: white !important;border-color: #103b68 !important;border: 3px solid #103b68 !important;border-radius: 5px !important;margin-top:0px !important;">Articles Of Organization</label>

                                                    <span style="text-align: center !important;">@if(isset(Auth::user()->sos_certi_two)){{Auth::user()->sos_certi_two}}@endif</span>  -->



                                                </a>

                                                <div class="" style="position: relative; margin-top: 15px;">

                                                    <input type="hidden" id="uploaded_sos_certi_two" value="{{ Auth::user()->uploaded_sos_certi_two }}">

                                                    

                                                    @if(!empty(Auth::user()->sos_certi_two))

                                                        <a href="{{ s3_private_url('internal/adminupload/' . Auth::user()->sos_certi_two, 10) }}" target="_blank" style="text-decoration: none;">

                                                    @else

                                                        <a href="javascript:void(0)" style="text-decoration: none;">

                                                    @endif

                                                            <label num="sos_certi_two" class="llc-certi openCertiModel btn btn-primary btn-block" style="text-align:center;background: #103b68 !important;color: white !important;border-color: #103b68 !important;border: 3px solid #103b68 !important;border-radius: 5px !important;margin-top:0px !important; cursor: pointer;">

                                                                Articles Of Organization

                                                            </label>

                                                            <span style="text-align: center !important; display: block; margin-top: 5px; word-wrap: break-word;">

                                                                @if(!empty(Auth::user()->sos_certi_two)) {{ Auth::user()->sos_certi_two }} @endif

                                                            </span> 

                                                        </a>                                                

                                                </div>

                                            </div>



                                            <?php //} ?>



                                            <div class="col-lg-4 col-md-6 resbtn1">



                                                <label for="sos_certi_two" style="background-color: #0f5387; padding: 7px 17px !important; color: #fff !important; border-radius: 4px; cursor:pointer;">



                                                    Browse for File ...



                                                </label>



                                                <input type="file" class="form-control" accept="application/pdf" id="sos_certi_two" name="sos_certi_two" placeholder="" style="visibility:hidden;position: absolute; top:0px;" <?php if(Auth::user()->sos_certi_two == null) { ?> required <?php } ?>>



                                                <?php if(Auth::user()->sos_certi_two != null) { ?>



                                                    <a href="{{route('deleteProfileCerti',['certificate'=>'sos_certi_two'])}}" onclick="return confirm('Are you sure?')" style="border: 1px solid #e70000; border-radius: 3px; display: inline-flex; align-items: center; justify-content: center;">



                                                        <i class="fa fa-trash" aria-hidden="true"></i>



                                                    </a>



                                                <?php } ?>



                                                <p class="file_name"></p>



                                                <p style="color: red;"></p>



                                            </div>



                                        </div>



                                        <!-- <div class="col-md-8">



                                        <div class="row">                                            



                                            



                                        </div>

                                    </div> -->



                                    </div>



                                </div>



                                <!-- <div class="form-tab">



                                    <label class="col-md-3 corporation-certi">Articles Of Organization :</label>





                                    

                                </div> -->



                                @if(Auth::user()->corporation=='LLC') <style>#hide1{



                                        display:none



                                    }



                                    #hide2{



                                        display:none



                                    }</style>  @endif



                                <div class="form-tab" style="display:none;">



                                    <label class="col-md-3" style="padding: 10px 0 !important;">Secretary of State :</label>



                                    <div class="col-md-6">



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



                                    <label class="col-md-3">Agent Name :</label>



                                    <div class="col-md-6">



                                        <div class="row">



                                            <div class="col-md-5 col-xs-5">



                                                <input type="text" name="agent_fname" id="agent_fname" value="{{Auth::user()->agent_fname}}" class="form-control" placeholder=""  required>



                                            </div>



                                            <div class="col-md-2 col-xs-2 p-0 ">

                                                <input type="text" name="agent_mname" id="agent_mname" value="{{Auth::user()->agent_mname}}" maxlength="1" class="form-control" placeholder="" >

                                            </div>



                                            <div class="col-md-5 col-xs-5">



                                                <input type="text" name="agent_lname" id="agent_lname" value="{{Auth::user()->agent_lname}}" class="form-control" placeholder="" required>



                                            </div>



                                        </div>



                                    </div>



                                </div>



                                <div class="form-tab renewal-box">



                                    <label class="control-label col-md-3">Renewal Date :</label>

                                    <div class="col-md-8">



                                        <div class="row">



                                            <div class="col-md-4 col-xs-4">



                                                <input name="agent_expiredate" value="Apr/01/{{$last_renew_year}}" readonly type="text" id="agent_expiredate" placeholder="Renewal Date" class="textonly form-control">







                                            </div>



                                            <div class="col-md-7 p-0">



                                                <div class="col-md-6 col-xs-4 pl-0">



                                                    <a style="display:block;" href="{{url('/Ganesh-Admin/workstatus?selectedtab=License_tab&subtablic=bus_license')}}" target="_blank" class="btn_new btn-renew">Renew Record</a>



                                                </div>



                                                <div class="col-md-6 col-xs-3 pl-0">







                                                    <!-- <a style="display:block;" href="{{$upload1->website_link}}" target="_blank" data-toggle="modal" data-target="#renewnow" class="btn_new btn-renew">Renew</a> -->



                                                    <a style="display:block;" href="{{$upload1->website_link}}" target="_blank" class="btn_new btn-renew">Renew</a>



                                                </div>                                        



                                            </div>



                                        </div>



                                    </div> 

                                </div>





                                <div class="form-tab-title">



                                <div class="title-box">

                                    <h4>Shareholder Information</h4>

                                        

                                    <a href="{{ url('/Ganesh-Admin/workstatus') }}??action2=ShareLedger" title="Admin Work Status - Corporation" onclick="return checkTotal();" class="new-box">

                                        <img src="{{ s3_private_url('insuranceCompanylogo/Conv.png') }}" class="go-img" style="">

                                    </a>

                                    </div>

                                    

                                </div>

                                    

                                



                                <div class="col-md-12 col-xl-12 col-sm-12 mb-1 text-right">



                            <a href="javascript:void(0);" class="btn btn-success cloneRow" data-toggle="modal" id="addShareholder" style="margin-bottom: -56px;z-index: 1;position: relative;" data-target="#addShareholdermodel">



                                <span class="btn-label"><i class="mdi mdi-plus"></i></span>ADD



                            </a>



                            </div>

                            <div class="col-md-12 col-xl-12 col-sm-12 " style="display:flex;width: 100%;">



                                    <div class="table-responsive">



                                    <table class="table table-hover table-bordered" id="example">



                                        <thead>



                                            <tr>



                                            <th style="width: 40px;">No</th>



                                            <th style="width: 200px;">First Name </th>



                                            <th style="width: 200px;"> Middle Name</th>



                                            <th style="width: 200px;">Last Name</th>



                                            <th style="width: 100px;">Position</th>



                                            <th style="width: 120px;">Percentage</th>



                                            <th style="width: 120px;">Orignal Issue</th>



                                            <th style="width: 140px;">Effective Date</th>



                                            <th style="width: 100px;">Status </th>



                                            <th style="width: 100px;" class="noExport">Action </th>



                                        </tr>



                                    </thead>

                                    <?php

                                        $total1 = DB::table('admin_shareholder')

                                        ->whereNull('agent_id')->where('void','0')

                                        ->sum('agent_per');



                                        $admin_shareholder1 = DB::table('admin_shareholder')->whereNull('agent_id')->get();

                                    ?>

                                        @foreach($admin_shareholder1 as $ak)

                                        @if($ak->void!='1')



                                            <tr>



                                                <td style="text-align: center;">{{ $loop->index + 1 }}</td>



                                                <td >{{$ak->agent_fname1}}</td>



                                                <td>{{$ak->agent_mname1}}</td>    



                                                <td >{{$ak->agent_lname1}}</td>



                                                <td>{{$ak->agent_position}}</td>  



                                                <td style="text-align: right;">{{ sprintf("%.2f", $ak->agent_per) }}%</td>



                                                <td style="text-align:center !important;" >@if($ak->agent_orignalissue === 'Yes')

                                                    <span style="float:unset;text-align:center !important;color:green;font-size: 24px;" class="right-symbol">&#10003;</span> 

                                                    @endif</td>  



                                                <td style="text-align:center;">{{ date('m/d/Y', strtotime($ak->effective_date)) }}</td> 



                                                <td style="text-align:center;">{{$ak->agentstatus}}</td>



                                                <td style="text-align:center;">



                                                

                                                <a href="" class="edit_button_agentdetail btn-view-edit" data-toggle="modal" id="editShareholder"  data-id="{{$ak->id}}" data-target="#editShareholdermodel" style="margin-right: 8px;"><i class="fa fa-edit" style="margin: 0;"></i></a>

                                                

                                                 



                                                <a href="#" class="remove_button_bankdetail btn-delete" data-id="{{$ak->id}}"><i class="fa fa-trash"></i></a>

                                                 

                                                </td>



                                            </tr>



                                            @endif

                                       

                                        @endforeach





                                        </tbody>

                                        <tfoot>

                                            <tr>

                                                <td colspan="4"></td>

                                                <td>

                                                    <div class="share_tab share_position" style="width: 100%;"><label class="share_total">Total :</label></div>

                                                </td>

                                                <td>

                                                    <div class="share_tab" style=" width: 100%;">

                                                        <input name="total" style="text-align: right;padding-right: 5px;" value="{{ number_format($total1,2)}}%" data-totalvalue="{{ number_format($total1,2)}}%" type="text" placeholder="" id="total" style="text-align:right;" class="txtOnly form-control total" readonly/>

                                                        <p style="display:none;color:red;float: left;" id="t1">This should be not more then 100.00%</p>

                                                        <p style="display:none;color:red;float: left;" id="t2">It should be need to complete 100%</p>

                                                    </div> 

                                                </td>

                                                <td colspan="4"></td>

                                            </tr>

                                        </tfoot>



                                    </table>



                                </div>



                            </div>

          

                            <script>

function checkTotal() {

    var totalPercentage = parseFloat($("#total").attr('data-totalvalue').replace('%', ''));

    if (totalPercentage !== 100) {

        alert("You need to complete 100% before jumping to work status.");

        return false; // Prevent the link from being followed

    }

    return true; // Allow the link to be followed if the total is 100

}



$(document).ready(function() {

    $('#licensecopy, #editlic').on('input change', function() {

        var license_copy = $('#licensecopy').val(); // Get the value of the file input

        var editlic = $('#editlic').is(':checked'); // Get the checked state of the checkbox



        // Hide or show the license copy div based on the checkbox state

        if (editlic) {

            $('.license_copy').hide();

        } else {

            $('.license_copy').show();

        }



        // Hide or show the editlic div based on the file input value

        if (license_copy) {

            $('.editlic').hide();

        } else {

            $('.editlic').show();

        }

    });

});



 $('.openBtnadminlic2').on('click', function() {

        var num = $(this).attr("num");

  

            $.get('{{ url('/getadminlic') }}?id=' + num, function (data) {

            if (data == "") {

                $('#myModal2').modal({

                    show: true

                });

            } else {

                $.each(data, function(index, subcatobj) {

                    $('#myModallic').modal({

                        show: true

                    });

                    $('#viewmodellic').html('<embed src="{{ url("public/adminupload/") }}/' + subcatobj.licensecopy + '" width="100%" height="450px">');

                    $('.col1').html('License');

                });

            }

        });

    });



</script>                 

<script>                           

    $(document).ready(function(){

$('#loan_info_form').validate({



            rules: {



            },



            messages: {



                loan_statement: "This field is Required",



                loan_nick_name: "This field is Required",



                types_of_loan: "This field is Required",



                loan_status: "This field is Required",



            },

            submitHandler: function (form) {

                form.submit();

            }



        });   

    });                          

</script>

   <script>

    $(document).ready(function(){

$('#adminform2').validate({



rules: {



},



messages: {



    business_license_jurisdiction: "This field is Required",



    business_license2: "This field is Required",



    business_license1: "This field is Required",



    business_license3: "This field is Required",



    bus_license_exp_date: "This field is Required",



    professional: "This field is Required",



    profession_state: "This field is Required",



    professiontype: "This field is Required",



    profession_priority: "This field is Required",

    profession_license: "This field is Required",



    profession_epr_date: "This field is Required",



    profession_effective_date: "This field is Required"

},

submitHandler: function (form) {

    form.submit();

}



});

        $('.remove_button_bankdetail').click(function(e){

            e.preventDefault();

            var shareholderId = $(this).data('id');

            var token = "{{ csrf_token() }}";



            if(confirm("Are you sure you want to delete this record?")){

                $.ajax({

                    url: "{{ route('admin.deleteadminshareinformation') }}",

                    type: "POST",

                    data: {

                        shareholder_id: shareholderId,

                        _token: token

                    },

                    success: function(response){

                        if(response.status == 'success'){

                            // Refresh the page or remove the deleted row from the table

                            location.reload();

                            window.location.href="{{ url('Ganesh-Admin/profile?selectedtab=tab3primary#4') }}";

                        } else {

                            alert('Failed to delete the record.');

                        }

                    }

                });

            }

        });

    });

</script>

<script>

    $(document).ready(function(){



    $('.edit_button_agentdetail').click(function(e){

        e.preventDefault();

        var shareholdereditId = $(this).data('id');

        $('#editagent_id').val(shareholdereditId);



        // Fetch shareholder details using AJAX

        $.ajax({



          url: "{{ route('admin.getadminshareinformation', ':id') }}".replace(':id', shareholdereditId),

            type: "GET",

            success: function(response){

                // Populate form fields with fetched data

                $('#agent_nametype').val(response.nametype);

                  $('#agent_fname1').val(response.agent_fname1);

                  $('#agent_mname1').val(response.agent_mname1);

                  $('#agent_lname1').val(response.agent_lname1);

                  $('#agent_position').val(response.agent_position);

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

});



</script>





                                <div class="share_tabs_other">



                                </div>











                                <div class="form-tab-button">

                                    <div class="col-xs-12">

                                        <div class="btn-box">

                                            <ul>

                                                <li><input type="submit" class="btn_new_save" id="primary1" name="submit" value="Save" ></li>

                                                <li><a href="{{url('/Ganesh-Admin/profile')}}" class="btn_new_cancel"> Cancel </a></li>

                                            </ul>

                                        </div>

                                    </div>



                                </div>



                              </form>       



                            </div>







                            <div class="tab-pane {{$active5}} taxation-tab" id="5">

                                <div class="form-tab-title purpose-box">

                                    <h4>For Income-Tax Purpose &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; --- &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Select Type of Corporation :</h4>

                                    <a href="{{ url('/Ganesh-Admin/workstatus') }}??selectedtab=Taxation_tab&subtab=Taxation_tab" title="Admin Work Status - Taxation" Target="_Blank">

                                        <img src="{{ s3_private_url('insuranceCompanylogo/Conv.png') }}" class="screen_icon" style="margin-left: -120px;margin-top: 14px;height: 30px;">

                                    </a>

                                    

                                </div>



                    <form method="post" class="" autocomplete="off" id="adminform" action="{{route('adminprofile.updateTaxationInfo',Auth::user()->id)}}" enctype="multipart/form-data" >

                            

                            {{csrf_field()}}{{method_field('POST')}}



                            <input type="hidden" id="tabtoredirect5" name="tabtoredirect" value="5">



                                <div class="form-tab cu_ad row1">



                                <div class="type-box col-md-4 col-xs-6">

                                    <label class="col-md-6  col-xs-12" >Type of Entity: <!-- (IT Purpose) --> </label>



                                    <div class="col-md-6 col-xs-12" >



                                        <div class="row">



                                            <div class="col-md-12 col-xs-12 newtype" >



                                                <select type="text" class="form-control" name="typeofservice" id="typeofservice" placeholder="Enter Your Company Name" data-bv-field="typeofservice" style="">

                                                    

                                                    <option value=""> ---Select--- </option>



                                                        @foreach($taxfederals as $entity1)  



                                                        <option value="{{$entity1->authority_name}}" @if(Auth::user()->typeofservice==$entity1->authority_name) selected @endif>{{$entity1->authority_name}}</option>



                                                        @endforeach



                                                </select>



                                            </div>



                                        </div>



                                    </div>

                                

                                </div>



                                <div>

                                <a href="{{url('/Ganesh-Admin/taxfederals')}}" title="Federal Tax Authories" Target="_Blank" class="new-box">

                                    <img src="{{ s3_private_url('insuranceCompanylogo/Conv.png') }}" class="go-img newgo_image" style="height:20px; width:20px; margin-top: 0px;">

                                    </a>

                                </div>



                                <div class="type-box col-md-4 col-xs-6" >

                                    <label class="col-md-6  col-xs-12" style="padding-left: 14px !important;">Type of Form :</label>



                                    <div class="col-md-6  col-xs-12" >



                                        <div class="row">



                                            <div class="col-md-12 col-xs-12">

                                

                                                <input type="text" name="type_form" class="form-control" id="typeofcorps" placeholder="Enter Form Name" value="{{Auth::user()->type_form}}" readonly required="required">



                                            </div>



                                        </div>



                                    </div>

                                </div>



                                <div class="type-box col-md-4 col-xs-6">



                                    <label class="col-md-6  col-xs-12" style="padding-left: 14px !important;">Effective Date :</label>



                                    <div class="col-md-6  col-xs-12" >



                                        <div class="row">



                                            <div class="col-md-12 col-xs-12">



                                                <input name="typeofcorp_effect" value="{{Auth::user()->typeofcorp_effect}}" maxlength="10" type="text" placeholder="" id="typeofcorp_effect" class="form-control effective_date opendate" style=""  />



                                            </div>



                                        </div>



                                    </div>

                                </div>



                                </div>



                                <div class="federal_tabs_main">



                                    <div class="federal_tabs" >



                                        <div class="form-tab row2" style="text-align: center;">



                                            <div class="col-xs-6 col-md-2">



                                                <label class="control-label">Federal :</label>



                                                <!-- <input type="text" name="authority_level" id="authority_level" value="{{ isset($taxfederal) ? $taxfederal->authority_level : '' }}" class="form-control" placeholder="IRS" style="text-align: center;" > --> 

                                                <input type="text" class="form-control-insu" id="authority_level" name="authority_level" value="IRS" readonly>                     



                                            </div>







                                            <div class="col-xs-6 col-md-3">



                                                <div class="row mt-r" >



                                                    <label class="control-label">Federal ID :</label>



                                                    <input type="text" class="form-control txtOnly federal_id" id="federal_id" name="federal_id" value="{{ Auth::user()->federal_id}}" required="required">            



                                                </div>

                                            </div>







                                            



                                            <div class="col-xs-6 col-md-3">

                                                <label class="control-label">Due Date :</label>

                                                <!-- <input name="typeofcorp_effect_2"  class="form-control" value="{{ isset($taxfederal) && isset($taxfederal->due_date) ? \Carbon\Carbon::parse($taxfederal->due_date)->format('M-d-Y') : '' }}" readonly /> -->

                                                <input type="text" class="form-control" id="due_date_1" name="due_date" value="{{Auth::user()->due_date}}" readonly required="required">

                                            </div>

                                        

                                            <div class="col-xs-6 col-md-3 "> 



                                                <div class="row mt-r">



                                                    <label class="control-label">Extension Due Date :</label>



                                                     <!-- <input name="extension_due_date" value="{{ isset($taxfederal) && isset($taxfederal->extension_due_date) ? \Carbon\Carbon::parse($taxfederal->extension_due_date)->format('M-d-Y') : '' }}" readonly type="text" placeholder="" id="extension_due_date" class="form-control" style="text-align: center;"  /> -->

                                                     <input type="text" class="form-control"  id="extension_due_date_1" name="extension_due_date" value="{{Auth::user()->extension_due_date ?? ''}}" readonly required="required">



                                                </div>



                                            </div>



                                        </div>



                                    </div></div>







                                <div class="form-tab-title">



                                    <h4>State</h4>



                                </div>



                                <div class="federal_tabs_main showbusinesslice">



                                    <div class="federal_tabs" >



                                        <div class="form-tab row2" style="text-align: center;">



                                            <div class="col-xs-6 col-md-2">



                                                <label class="control-label">State :</label>



                                                <!-- <input name="fedral_state" value="{{ isset($taxfederal1->state1) ? $taxfederal1->state1 : '' }}"

                                                type="text" placeholder="" id="fedral_state" class="form-control" readonly="" style="text-align: center;" > -->



                                                <input type="text" readonly class="form-control" class="form-control-insu" 

                                                id="state_id_2" name="country_id" value="{{ Auth::user()->state_of_formation}}" required="required">



                                            </div>



                                            <div class="col-xs-6 col-md-3">



                                                <div class="row mt-r">



                                                    <label class="control-label">State Taxpayer ID :</label>



                                                    <!-- <input name="authority" value="{{ Auth::user()->authority}}" type="text" placeholder="State Taxpayer ID" id="authority" class="form-control col-md-12" style="text-align: center;" /> -->



                                                    <input type="text" class="form-control" class="form-control-insu" id="state_id" name="state_id" value="{{Auth::user()->state_id}}" required="required">



                                                    @if ($errors->has('authority'))



                                                    <span class="help-block">



                                                        <strong>{{ $errors->first('authority') }}</strong>



                                                    </span>



                                                    @endif



                                                </div>



                                            </div>

                                           

                                            <div class="col-xs-6 col-md-3">



                                                <label class="control-label">Due Date :</label>



                                                <!-- <input type="text" class="form-control col-md-12" id="due_date" name="due_date"  value="{{ isset($taxfederal->due_date) ? \Carbon\Carbon::parse($taxfederal->due_date)->format('M-d-Y') : '' }}" readonly style="text-align: center;"

                                                readonly style="text-align: center;"> -->



                                                <input type="text" class="form-control" id="due_date_2" name="due_date_2" value="{{Auth::user()->due_date_2}}" readonly required="required">





                                            </div>



                                            <div class="col-xs-6 col-md-3">



                                                <div class="row mt-r">



                                                    <label class="control-label">Extension Due Date :</label>



                                                    <!-- <input type="text" class="form-control col-md-12" id="extension_due_date1" name="extension_due_date"   value="{{ optional($taxfederal)->extension_due_date ? \Carbon\Carbon::parse(optional($taxfederal)->extension_due_date)->format('M-d-Y'): '' }}" readonly style="text-align: center;"> -->



                                                    <input type="text" class="form-control"  id="extension_due_date_2" name="extension_due_date2" value="{{ optional(auth()->user())->extension_due_date2 }}" readonly required="required">



                                                </div>



                                            </div></div>



                                    </div>







                                </div>



                                <div class="form-tab-button">

                                    <div class="col-xs-12"style="padding-top: 10px;">

                                        <div class="btn-box">

                                            <ul>

                                                <li><input type="submit" class=" btn_new_save " id="primary1" name="submit" value="Save" ></li>

                                                <li><a href="{{url('/Ganesh-Admin/profile')}}" class="btn_new_cancel" > Cancel </a></li>

                                            </ul>

                                        </div>

                                    </div>



                                </div>

                        </form>    



                            </div>





                              <div class="tab-pane {{$active6}}" id="6">



                                <?php

                                    $BusinessLicense_information = 'active';

                                    $Professional_License_information = '';



                                    if (request('active') == 2) {

                                        $BusinessLicense_information = '';

                                        $Professional_License_information = 'active';

                                    }

                                ?>



                                 <ul class="nav nav-tabs nav-tabs1 nav-justified sub-nav" style="display: flex;flex-wrap: nowrap;justify-content: space-evenly;">



                                    <li class="{{$BusinessLicense_information}}" style="width: 45% ;"> <a href="#BusinessLicense_information" data-toggle="tab" class="tab_click new_color1" aria-expanded="true"> Business License </a> </li>

                                     

                                    <li class="{{$Professional_License_information}}" style="width: 45% ;"> <a href="#Professional_License_information" data-toggle="tab" class="tab_click new_color1" aria-expanded="true">Professional License</a> </li>



                                </ul>



                                <form method="post" class="" autocomplete="off" id="adminform2" action="{{route('adminprofile.updateLicenceInfo',Auth::user()->id)}}" enctype="multipart/form-data" >

                                {{csrf_field()}}{{method_field('POST')}}

                                <div class="tab-content">



                                    <!-- Start Business License Tab -->

                                    

                                        <div class="tab-pane {{$BusinessLicense_information}} conversation-box" id="BusinessLicense_information" >

                                        <div class="form-tab-title">

                                                <div class="title-box">

                                                    <h4>Business License</h4>

                                                    <?php $countnbus = count($buslicense1); ?>

                                            <?php if ($countnbus > 0)

                                            {

                                                    if (Auth::user()->lic_required == 1){



                                                $c_bl_style="pointer-events:none;appearance:none;";

                                                }

                                                else

                                            {  

                                                $c_bl_style="";

                                            } 

                                            }

                                            else

                                            {  

                                                $c_bl_style="";

                                            } 

                                            ?>             

                                                    <a href="{{ url('/Ganesh-Admin/workstatus') }}??selectedtab=License_tab&subtablic=bus_license" title="Admin Work Status - Business License" target="_blank" style="margin-left: 56px;">

                                                        <img src="{{ s3_private_url('insuranceCompanylogo/Conv.png') }}" style="height: 20px; width: 20px; object-fit: contain; margin-left: 10px;" 

                                                        class="go-to-img"></a>

                                                </div>

                                            </div>

                                                    

                                            <input type="hidden" id="tabtoredirect6" name="tabtoredirect" value="6">

                                            <div class="togglebox">

                                                <label class="control-label" style=" padding-top: 5px !important; font-size: 12px;

                                                font-weight: 100;">Do You Require License ? : <span class="star-required">*</span></label>

                                                <div class="btn-group btn-toggle" style="">  

                                                <select class="form-control lic_que" name="lic_required" id="lic_required"  style="width: 100px; vertical-align: middle; margin: 1px 0px 2px 0px; height: 20px; font-size: 14px !important; font-weight: 500; text-align-last:center; <?=$c_bl_style?>" 

                                                    disabled>

                                                <option <?php if (Auth::user()->lic_required == 2) echo "selected"; ?> value="2">Select</option>

                                                <option class="bg-green first" <?php if (Auth::user()->lic_required == 1) echo "selected"; ?> value="1">Yes</option>

                                                <option class="bg-red second" <?php if (Auth::user()->lic_required == 0) echo "selected"; ?> value="0">No</option>

                                                </select>

                                                </div>

                                            </div>

                                

                                <div class="federal_tabs_main new_text new_set showlicesdetails" @if(Auth::user()->lic_required==1) style="display:block;" @else style="display:none;" @endif>



                                    <div class="federal_tabs {{ $errors->has('business_license_jurisdiction') ? ' has-error' : '' }}">



                                        <div class="federal_tab federal_bl_juris bl-jusect" style="">



                                            <label class="control-label" style="font-size:15px;">Jurisdiction :</label>



                                            <select type="text" class="form-control" id="type_form3" name="business_license_jurisdiction" @if(Auth::user()->lic_required==1 && $buslicense!='')  required @endif @if(isset($buslicense)) @if($buslicense->license_no && Auth::user()->business_license_jurisdiction != '') readonly='readonly'style="appearance: none;" @endif @endif>



                                                <option value="">Select</option>



                                                <option value="City" @if(Auth::user()->business_license_jurisdiction=='City') selected @endif>City</option>



                                                <option value="County" @if(Auth::user()->business_license_jurisdiction=='County') selected @endif>County</option>



                                            </select>



                                            @if ($errors->has('business_license_jurisdiction'))



                                            <span class="help-block">



                                                <strong>{{ $errors->first('business_license_jurisdiction') }}</strong>



                                            </span>



                                            @endif



                                        </div>




                                <div class="federal_tab city_county_no" @if(Auth::user()->business_license_jurisdiction=='City') style="display:none;" @endif>



                                <label id="county-change1" class="control-label">County # : <span class="star-required"></span></label>

                                

                                <input name="business_license1" type="text" id="business_license1" class="form-control" value="{{ Auth::user()->business_license1 }}" readonly />

                                

                                @if ($errors->has('business_license1'))



                                    <span class="help-block">



                                    <strong>{{ $errors->first('business_license1') }}</strong>



                                    </span>



                                @endif

                                



                                </div>



                                        <div class="federal_tab federal_bl_lic bl_lice2" style="">



                                            <label id="county-change1" class="control-label">License # :</label>



                                        
                                    <?php if (isset($buslicense) && $buslicense) { ?>



                                        <input name="business_license3" readonly value="{{ $buslicense->license_no}}" type="text" id="business_license1" class="form-control"  />



                                        <?php



                                    }



                                    else



                                    {



                                        ?>



                                        <input name="" readonly value="" type="text" class="form-control"  />



                                        <?php



                                    }



                                    ?>



                                            @if ($errors->has('business_license3'))



                                            <span class="help-block">



                                                <strong>{{ $errors->first('business_license3') }}</strong>



                                            </span>



                                            @endif



                                        </div>







                                        <div class="cl-17 federal_tab">



                                      <label class="control-label">Expire Date : <span class="star-required"></span></label>



                                    <?php



                                    if (isset($buslicense->id) != '')



                                    {

                                        ?>

                                        <input type="hidden" name="business_id" value="{{$buslicense->id}}">

                                        <?php

                                    }

                                    ?>

                                    <?php

                                    if (isset($buslicense->bus_license_exp_date) != '')

                                    {

                                        ?>

                                        <input type="text" class="form-control" name="bus_license_exp_date"  class="datepicker" value="{{date('M/d/Y', strtotime($buslicense->bus_license_exp_date))}}" readonly>

                                    <?php



                                    }



                                    else



                                    {



                                        ?>



                                        <input type="text" class="form-control effective_date1 datepicker" id="due_date2" name="bus_license_exp_date" value="{{ Auth::user()->due_date2}}" readonly >        



                                        <?php



                                    }



                                    ?>

                                </div>



                                        <?php $id1 = Auth::user()->business_license_jurisdiction; ?>



                                        <div class=" federal_tab feb-t">



                                        <div class="federal_tabss">



                                        

                                        <div class="view-btn">

                                    

                                          <?php if (isset($buslicense) && $buslicense) { ?>



                                        <a style="display:block;" data-toggle="modal" class="btn btn-view-license openBtn007 Pro-btn btn-yellow">View License</a>

                                          

                                        <?php



                                    }



                                    else



                                    {



                                        ?>



                                        <?php



                                    }



                                    ?>



                                        </div>



                                        <div class="view-btn" style="margin-right: 7px;">



                                        <style>.nn{ display:none !important}</style>



                                      <?php if (isset($buslicense) && $buslicense) { ?>
                                        

                                            <a  style="display:block;" href="{{ $buslicense->website }}" target="_blank" class="btn hide2 btn-renew Pro-btn">Renew / History</a>

                                            

                                            <?php

                                    }



                                    else



                                    {



                                        ?>



                                        <?php



                                    }



                                    ?>



                                      <a href="https://ecorp.sos.ga.gov/Account" target="_blank" class="btn hide2 btn-renew Pro-btn nn">Renew / History</a>



                                        </div>



                                        <div class="federal_tab federal_bl_expire" style="display:none;">



                                            @foreach($upload as $up)



                                            @if($up->upload_name==Auth::user()->id)



                                            <style>.hide2{



                                                    display:none



                                                }</style>



                                              <?php if (isset($buslicense) && $buslicense) { ?>



                                              <a href="https://ecorp.sos.ga.gov/Account" class="btn_new btn-renew nn">Renew Here</a>



                                              <?php



                                                }



                                                else



                                                {



                                                    ?>



                                                    <?php



                                                }



                                                ?>



                                            @endif



                                            @endforeach



                                        </div>



                                        <div class="view-btn">



                                      <?php if (isset($buslicense) && $buslicense) { ?>


                                            <a style="display:block;" href="{{url('/Ganesh-Admin/workstatus?selectedtab=License_tab&subtablic=bus_license')}}" class="btn btn-renew Pro-btn">Renew Record</a>



                                            <?php



                                                }



                                                else



                                                {



                                                    ?>



                                                    <?php



                                                }



                                                ?>



                                        </div>



                                    </div>



                                    </div>



                                    </div>



                                </div>

                                  

                                    <style>.show_business_lic1 { display: block; }</style>



                                       <div class="col-md-12 col-sm-12 col-xs-12 show_business_lic1 federal_tabs_main" @if(Auth::user()->lic_required==0) style="display:block;" @else style="display:none;" @endif><h3 style="text-align:center;">No License Require</h3></div>

                                       </div>

                        



                                    <!-- Start Professional Info Tab -->

                                    

                                    <div class="tab-pane {{$Professional_License_information}} conversation-box" id="Professional_License_information">

                                             <!-- <div class="form-tab-title" style="padding: 0px !important; width: 88% !important; margin-left: 6% !important;margin-right: 20% !important;">



                                    <h4>Professional License</h4> -->

                                    <div class="form-tab-title">

                                        <div class="title-box">

                                        <?php

                                        $pro=count($admin_professional);

                                        $professional = DB::table('admin_professionals')->count();



                                        ?>

                                            <h4>Professional License Total: {{$professional}}</h4>

                                           

 

                                            <a href="{{ url('/Ganesh-Admin/workstatus') }}?selectedtab=License_tab&subtablic=Pro_license" title="Admin Work Status - Professional License" Target="_Blank">

                                                <img src="{{ s3_private_url('insuranceCompanylogo/Conv.png') }}" style="height: 20px; width:20px;" class="go-to-img"></a>

                                            </div>

                                            </div>

                                            <div class="togglebox">

                                                <label class="control-label" style=" padding-top: 5px !important; font-size: 12px;

                                                font-weight: 100;">Do You Require License ? : <span class="star-required">*</span></label>

                                                <div class="btn-group btn-toggle" style="margin-bottom: 0px;">  

                                                <?php 

                                                if($pro>0)

                                                {

                                                    $c_pl_style="pointer-events:none;appearance:none;";

                                                }

                                                else

                                                {

                                                    $c_pl_style="";

                                                }

                                                ?>

                                                <select class="form-control lic_que_pro" name="pro_license_required" id="pro_license_required" style="width: 100px; vertical-align: middle; margin: 1px 0px 2px 0px; height: 20px; font-size: 14px !important; font-weight: 500; text-align-last:center; <?=$c_bl_style?>" 

                                                            disabled>

                                                    <option class="bg-green first" <?php if (Auth::user()->pro_license_required == 1)

                                                        {

                                                            echo "selected";

                                                        } ?> value="1">Yes

                                                    </option>

                                                    <option class="bg-red second" <?php if (Auth::user()->pro_license_required == 0)

                                                        {

                                                            echo "selected";

                                                        } ?> value="0" >No

                                                        </option> 

                                                    </select>

                                                </div>

                                            </div>

                                           

                                                <!-- <label class="control-label" style="



                                            padding-top: 5px !important;



                                            font-size: 12px;



                                            font-weight: 100; margin-left: 423px;">Do You Require License ? : <span class="star-required">*</span></label>



                                        

                                                <div class="btn-group btn-toggle" style="">  



                                                <?php 

                                                if($pro>0)

                                                {

                                                    $c_pl_style="pointer-events:none;appearance:none;";

                                                }

                                                else

                                                {

                                                    $c_pl_style="";

                                                }

                                                ?>

                                                <select class="form-control lic_que_pro" name="pro_license_required" id="pro_license_required" style="width: 100px; vertical-align: middle; margin: 1px 0px 2px 0px; height: 19px;font-size: 14px !important;font-weight: 500; <?=$c_pl_style?>" required="required">

                                                    <option class="bg-green first" <?php if (Auth::user()->pro_license_required == 1)

                                                        {

                                                            echo "selected";

                                                        } ?> value="1">Yes

                                                    </option>

                                                    <option class="bg-red second" <?php if (Auth::user()->pro_license_required == 0)

                                                        {

                                                            echo "selected";

                                                        } ?> value="0" >No

                                                        </option>



                                                    </select>



                                                </div> -->



                                     @if(Auth::user()->pro_license_required=='1')

                                     <div id="addContactTable" class="ProfessionalLicenseshow" style="">   

                                         <div class="add-btns">                                    

                                              <a class="btn btn-primary note contact-table " data-toggle="modal" data-target="#addContactInsurance" style="margin-right:0px;margin-bottom: 0 !important;">Add Professional License</a>

                                         </div>   

                                         <div class="table-responsive">

                                                <table class="table table-hover table-bordered dataTable no-footer text-left" id="ContactDataTablee">

                                                    <thead class="table-thead">

                                                        <tr>

                                                            <th style="text-align: center;width: 30px;">No</th>

                                                            <th style="text-align: center;width: 70px;">Profession</th>

                                                            <th style="text-align: center;width: 70px;">State</th>

                                                            <th style="text-align: center;width: 60px;">Type</th>

                                                            <th style="text-align: center;width: 80px;">License Period</th>

                                                            <th style="text-align: center;width: 70px;">License #</th>

                                                            <th style="text-align: center;width: 70px;">Effective Date</th>

                                                            <th style="text-align: center;width: 70px;">Expire Date</th>

                                                            <th style="text-align: center;width: 180px;">Note</th>

                                                            <th style="text-align: center;min-width: 100px;width: 100px;" class="noExport">Action</th>

                                                        </tr>

                                                    </thead>

                                                    <tbody>

                                                        

                                                         @foreach($admin_professional as $per)

                                                            <tr>

                                                                <?php

                                                                $usa_countname=DB::table('statemaster')->where('code',$per['profession_state'])->first();

                                                                

                                                                ?>

                                                                <td style="text-align: center">{{ $loop->index + 1 }}</td>

                                                                <td style="">{{$per['professional']}}</td>

                                                                <td style=""> {{ isset($per['profession_state']) ? $per['profession_state'] : 'N/A' }} ({{ isset($usa_countname->countrycode) ? $usa_countname->countrycode : 'N/A' }})</td>

                                                                <!-- <td style="text-align: center;">{{$per['profession_license_type']}}</td> -->

                                                                <td style="">{{$per['professiontype']}}</td>

                                                                <td style=""> @if($per['profession_priority'] == 1)

                                                                Annually @elseif($per['profession_priority'] == 2) Bi Annual @else Other @endif</td>

                                                                <td style="text-align: center;">{{$per['profession_license']}}</td>

                                                                <td style="text-align: center;">{{$per['profession_epr_date']}}</td>

                                                                <td style="text-align: center;">{{$per['profession_Expiration_date']}}</td>

                                                                <td style="">{{$per['profession_note']}}</td>

                                                                <td style="text-align: center; white-space: nowrap;">

                                                                    <div style="display: flex; justify-content: center; align-items: center; gap: 10px;">

                                                                        <a class="btn-action btn-view-edit" 

                                                                        style="background: transparent;" 

                                                                        href="javascript:void(0)"  

                                                                        onclick="getCommission({{ $per->id }})" 

                                                                        data-id="{{ $per->id }}">

                                                                            <i class="fa fa-edit"></i>

                                                                        </a>



                                                                        @if(!empty($per['licensecopy']))

                                                                            <?php $licecopy = s3_private_url('adminupload/' . $per['licensecopy'], 10); ?>

                                                                            <a class="btn-action view-btn" 

                                                                            href="{{ $licecopy }}" 

                                                                            target="_blank" 

                                                                            style="background: transparent;">

                                                                                <i class="fa fa-eye" aria-hidden="true"></i>

                                                                            </a>

                                                                        @else

                                                                            <span style="width: 18px; display: inline-block;"></span>

                                                                        @endif



                                                                        <a href="#myModalm99_{{ $per->id }}" 

                                                                        role="button" 

                                                                        title="Delete" 

                                                                        data-toggle="modal" 

                                                                        style="border-radius: 3px; display: inline-flex; align-items: center; justify-content: center;">

                                                                            <i class="fa fa-trash" aria-hidden="true"></i>

                                                                        </a>



                                                                        <a href="{{ url('/Ganesh-Admin/workstatus?selectedtab=License_tab&subtablic=Pro_license') }}" 

                                                                        title="Admin workstatus - Professional License" 

                                                                        target="_blank" 

                                                                        style="background: none !important; display: inline-flex; align-items: center; justify-content: center; border: 1px solid #367fa9; color: #3287B2; height: 27px; width: 27px; border-radius: 3px;">

                                                                            <i class="fa fa-external-link" aria-hidden="true"></i>

                                                                        </a>

                                                                    </div>

                                                                </td>

                                                            </tr>

                                                            @endforeach

                                                    </tbody>

                                                </table>

                                                </div>

                                            </div>

                                            <div id="addContact" class="modal fade" role="dialog" style="z-index: 1221112;">

                                                <div class="modal-dialog" style="max-width:600px;">



                                                <!-- Modal content-->

                                                <div class="modal-content note" >

                                                <div class="modal-header icon-header">

                                                    <h4 class="modal-title col-md-12" style="">Add Agent / Agency</h4>                

                                                    <button type="button" class=" close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>

                                                </div>

                                                

                                                    <div class="modal-body" style="width:100%">

                                                        <div class="form-group" style="margin-top:5px;">

                                                            <label  class="col-md-3 text-right">Type : </label>

                                                            <div class="col-md-8" >

                                                                <select name="ins_profile_typename" id="ins_profile_typename" class="form-control">

                                                                    <option value="Agent">Agent</option>

                                                                    <option value="Agency">Agency</option>

                                                                </select>                                                                

                                                            </div>

                                                        </div>



                                                        <div class="form-group Agentshowfiled" style="margin-top:5px;">

                                                            <label  class="col-md-3 text-right">Name :</label>

                                                            <div class="col-md-8" style="margin-top:5px;">

                                                                <div class="row">

                                                                     <div class="col-md-6">

                                                                       <input type="text" name="firstname" class="form-control" id="firstname"  placeholder="First Name"  >

                                                                       <div class="error" id="firstnameError"></div>

                                                                    </div>

                                                                    <div class="col-md-6">

                                                                     <input type="text" name="lastname" class="form-control" id="lastname" placeholder="Last Name"  >

                                                                     <div class="error" id="lastnameError"></div>

                                                                    </div>

                                                                </div>

                                                                

                                                            </div>

                                                            <div class="col-xs-1 purchase_estimate_date-asteriskfirstname error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                                                        </div>



                                                        <div class="form-group Agencyshowfiled" style="margin-top:5px;display:none;">

                                                            <label class="col-md-3 text-right">Legal Name : </label>

                                                            <div class="col-md-8" style="margin-top:5px;">                                            

                                                                <input type="text" name="legalname" class="form-control" id="legalname" placeholder="Legal Name" >

                                                                <div class="error" id="legalnameError"></div>                                           

                                                            </div>

                                                            <div class="col-xs-1 purchase_estimate_date-asterisklegalname error input-group" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                                                        </div>

                                                       

                                                        

                                                        <div class="form-tab-button">

                                                            <div class="col-xs-12">

                                                                <div class="btn-box">

                                                                    <ul style="margin-bottom: 0;">

                                                                        <li><input type="button" class="btn_new_save submitBtn" id="addContactInfo" name="submit"value="Save"></li>

                                                                        <li><a data-dismiss="modal" class="btn_new_cancel"> Cancel</a></li>

                                                                    </ul>

                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div>

                                               

                                                </div>

                                            </div>

                                        </div>

                                    <div class="modal fade" id="basicTeamListModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="z-index:52423356">

                                        <div class="modal-dialog" role="document" style="max-width: 650px;">

                                            <div class="modal-content">

                                                <div class="modal-header" >

                                                    <h3 class="modal-title" id="exampleModalLabel" style="text-align:center;"> Agent / Agency </h3>

                                                    <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>

                                                </div>

                                                <div class="modal-body" style="width:100%">

                                                    <div class="curency curency_ref" id="div">

                                                        <div class="col-xs-12">

                                                            <div class="table-responsive">

                                                                <table class="table table-bordered" id="sampleTable3categroyagentlist" style="margin-bottom: 0;">

                                                                    <thead>

                                                                        <tr>

                                                                        <th>License Type</th>

                                                                        <th>Agent / Agency</th>

                                                                        <th>Action</th>   

                                                                        </tr>



                                                                    </thead>

                                                                    <tbody>

                                                                        @foreach ($allowed_agentagancy as $bankdataaaa)

                                                                        

                                                                        <tr id="cur_{{$bankdataaaa->id}}">

                                                                        <td>

                                                                        {{ $bankdataaaa->type }}

                                                                            </td>

                                                                            <td>

                                                                                    @if($bankdataaaa->type == 'Agency')

                                                                                    {{ $bankdataaaa->legalname }}

                                                                                    @else

                                                                                    {{ $bankdataaaa->firstname }}

                                                                                    @endif 

                                                                                    <form action="" method="post" name="typeofcommercialbond_ajax"  >

                                                                                        {{ csrf_field() }}

                                                                                        <div class="input-container" id="editInput_{{$bankdataaaa->id}}" style="display: none;" >

                                                                                            <div class=""  style="display: flex;align-items: center;margin: 6px 0;">

                                                                                                <input type="hidden" id="positionid" name="id" value="{{ $bankdataaaa->id }}" placeholder="Edit something...">

                                                                                                <input type="text" class="form-control" id="firstname{{$bankdataaaa->id}}" name="firstname" value="{{ $bankdataaaa->firstname }}" placeholder="Edit something...">

                                                                                            

                                                                                                <input type="submit"  name="submit" class="updateaprofileagent btn_new_save " data-id="{{ $bankdataaaa->id }}" value="Save" >

                                                                                            </div>

                                                                                        </div>

                                                                                    </form>

                                                                            

                                                                            </td>

                                                                            <td>

                                                                        

                                                                                

                                                                                <span class="">

                                                                                <!-- <i class="fa fa-pencil btn btn-primary" onclick="openForm()" style="padding:6px!important;"></i> -->

                                                                                    <a class="btn-view-edit">

                                                                                        <i class="fa fa-pencil btn btn-primary removeButton" data-id="{{$bankdataaaa->id}}"  style="padding: 3px!important;cursor: pointer;font-size: 11px !important;"></i>

                                                                                    </a>

                                                                                </span>

                                                                                <a class="Deleteagentagency" data-id="{{$bankdataaaa->id}}" style="color:#000;" id="Deleteagentagency" data-name="Airport Customs Bond">

                                                                            <i class="fa fa-trash"></i></a>



                                                                                        

                                                                            </td>

                                                                        </tr>

                                                                        @endforeach

                                                                    </tbody>

                                                                </table>

                                                            </div>

                                                        </div>

                                                        <div class="form-tab-button" style="margin-bottom: 0;">

                                                            <div class="col-xs-12">

                                                                <div class="btn-box">

                                                                    <ul>

                                                                        <li><a data-dismiss="modal" class="btn btn-danger btn_new_cancel" onclick="reset_typeofcommercialbond_ajax()" style="padding:0px !important; width:78px !important; height: 26px !important;border-radius: 7px !important;"> Cancel</a></li>

                                                                    </ul>

                                                                </div>

                                                            </div>                                              

                                                        </div>

                                                        <!-- <div class="modal-footer" style="text-align:center;">

                                                            <button type="button" style="margin-top:10px;border:1px solid;" class="btn btn-secondary"

                                                            data-dismiss="modal">Close</button>

                                                        </div> -->

                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                    </div>



                                <div class="profess_tabs_main">




                                    <?php



                                    $aa = count($admin_professional);



                                    ?>



                                    @foreach($admin_professional as $ak1)



                                    @if($ak1->professional==NULL)



                                    @else 







                                  





                                    @endif



                                    @endforeach



                                </div>



                                <div class="clearfix"></div>



                                <div class="form-tab-title" style="">



                                    <h4>License to do business in following states</h4>



                                </div>



                                <div class="clearfix"></div>



                                <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true" style="">



                                    



                                    <div class="panel panel-default"style="padding: 0 !important; margin-bottom:10px;">



                                        <div class="panel-heading" role="tab" id="heading-usalicence">



                                            <h4 class="panel-title">



                                                <a class="collapsed" role="button" data-toggle="collapse"



                                                    data-parent="#accordion" href="#collapse-licence-usalicence"



                                                    aria-expanded="true" aria-controls="collapse-usalicence">



                                                    USA</a>



                                            </h4>



                                        </div>



                                        <div id="collapse-licence-usalicence" class="panel-collapse collapse"



                                            role="tabpanel" aria-labelledby="heading-usalicence">



                                            <div class="panel-body">



                                                <!--<ul id="ul" style="list-style-type: none;">-->



                                                <div class="col-md-12" style="padding:0px;" id="addLicenseTable_USA">



                                                    <div class="form-group d-flex" style="padding:20px 45px">



                                                            @php $i = 1; @endphp



                                                            @foreach($usa_states as $s_list)



                                                            @php $checked = ''; @endphp



                                                            @foreach($allowed_states as $allowed)



                                                            @if($allowed->profession_state == $s_list->code && $s_list->countrycode == 'USA')



                                                            @php $checked = 'checked'; @endphp



                                                            @endif



                                                            @endforeach

                                                            <div class="w-10">

                                                                <input type="checkbox" {{$checked}} value="{{$s_list->code}}" name="usa_state[]" onclick="return false">



                                                                <label style="margin-left: 30px;margin-right: 30px;">{{$s_list->code}}</label>

                                                            </div>

                                                            



                                                            @if($i%15 === 0)



                                                            <div class="clearfix"></div>



                                                            @endif



                                                            @php $i++; @endphp



                                                            @endforeach



                                                    </div>



                                                </div>



                                            </div>



                                        </div>



                                    </div><!-- panel-group -->                                                                        



                                    <div class="panel panel-default"style="padding: 0 !important; margin-bottom:10px;">



                                        <div class="panel-heading" role="tab" id="heading-indlicence">



                                            <h4 class="panel-title">



                                                <a class="collapsed" role="button" data-toggle="collapse"



                                                    data-parent="#accordion" href="#collapse-licence-indlicence"



                                                    aria-expanded="true" aria-controls="collapse-indlicence">



                                                    IND</a>



                                            </h4>



                                        </div>



                                        <div id="collapse-licence-indlicence" class="panel-collapse collapse"



                                            role="tabpanel" aria-labelledby="heading-indlicence">



                                            <div class="panel-body">







                                                <!--<ul id="ul" style="list-style-type: none;">-->



                                                <div class="col-md-12" style="padding:0px;"  id="addLicenseTable_IND">



                                                    <div class="form-group d-flex" style="padding:20px 45px">



                                                            @php $i = 1; @endphp



                                                            @foreach($ind_states as $s_list)



                                                            @php $checked = ''; @endphp



                                                            @foreach($allowed_states as $allowed)



                                                            @if($allowed->profession_state == $s_list->code && $s_list->countrycode == 'IND')



                                                            @php $checked = 'checked'; @endphp



                                                            @endif



                                                            @endforeach

                                                            <div class="w-10">

                                                                <input type="checkbox" {{$checked}} value="{{$s_list->code}}" name="ind_state[]" onclick="return false">

                                                                <label style="margin-left: 30px;margin-right: 30px;">{{$s_list->code}}</label>

                                                            </div>

                                                            @if($i%15 === 0)



                                                            <div class="clearfix"></div>



                                                            @endif



                                                            @php $i++; @endphp



                                                            @endforeach



                                                    </div>



                                                    



                                                </div>



                                            </div>



                                        </div>



                                    </div><!-- panel-group -->                                                                        



                                </div>



                               @endif

                                            

                                    </div>

                                   

                                      <div class="form-tab-button">

                                        <div class="col-xs-12">

                                            <div class="btn-box">

                                                <ul>

                                                    <li><input type="submit" class=" btn_new_save " id="primary1" name="submit" value="Save" ></li>

                                                    <li><a href="{{url('/Ganesh-Admin/profile')}}" class="btn_new_cancel" > Cancel </a></li>

                                                </ul>

                                            </div>

                                        </div>



                                </div>



                                </div>

                                </form>

                     

                             </div>



                                            <div class="tab-pane {{$active7}} banking-tab" id="7">

                                                <ul class="nav nav-tabs nav-tabs1 nav-justified bankinking-nav">

                                                    <li class="active"> <a href="#banking_information" data-toggle="tab" class="tab_click new_color1" aria-expanded="true"> Banking Information </a> </li>

                                                    <li> <a href="#credit_card_information" data-toggle="tab" class="tab_click new_color1" aria-expanded="true"> Credit Card Information </a> </li>

                                                    <li> <a href="#loan_information" data-toggle="tab" class="tab_click new_color1" aria-expanded="true"> Loan Information </a> </li>

                                                </ul>

                                    <form method="post" class="" autocomplete="off" id="adminform" action="{{route('adminprofile.updateBankingInfo',Auth::user()->id)}}" enctype="multipart/form-data" >

                                                  {{csrf_field()}}{{method_field('POST')}} 

                                               <div class="tab-content">

                                                <!-- Start Company Info Tab -->

                                                <div class="tab-pane active" id="banking_information">

                                                <div class="form-tab-title">

                                                    <div class="title-box">

                                                        <h4>Banking Information</h4>

                                                        <a href="{{ url('/Ganesh-Admin/workstatus') }}?selectedtab=Banking_tab&subtab=Banking_tab" title="Admin Work Status - Banking" style="margin-left: 56px;"><img src="{{ s3_private_url('insuranceCompanylogo/Conv.png') }}" style="height: 23px;"></a>

                                                        <input type="hidden" name="tabtoredirect" value="4">

                                                    </div>

                                                    </div>

                                                    <!-- <a href="https://domyinsurance.com/live/Ganesh-Admin/workstatus?tab=4" style="margin-left: 56px;"><img src="{{ s3_private_url('insuranceCompanylogo/Conv.png') }}" style="height: 23px; margin: 0 0 10px 0;"></a> -->

                                                    <div class="col-md-12 col-sm-12 col-xs-12">

                                                        

                                                        <span class="recordBankingUpdate" style="display: none; padding: 15px; margin-bottom: 20px; border: 1px solid transparent; font-size: 18px; color: #00a65a !important; border-radius: 3px; font-weight: 600;"></span>



                                                    </div>

                                                    



                                                    <div id="addBankingTable" style="position:relative;">

                                                        <div class="add-btns" style="margin-bottom: -32px;">

                                                            <a class="btn btn-primary note addbankj" style="" data-toggle="modal" data-target="#adminBanking">Add Bank A/C</a>

                                                            

                                                        </div>

                                                        <div class="">

                                                            <div class="table-responsive">

                                                                <table class="table table-hover table-bordered dataTable no-footer text-left" id="addbankinfo_table">

                                                                    <thead class="table-thead">

                                                                        <tr>

                                                                            <th style="min-width: 25px;width: 25px;">#</th>



                                                                            <th style="min-width:150px;width: 150px !important;">Bank Name</th>



                                                                            <th style="min-width:100px;width: 100px !important;">Account Nick Name</th>



                                                                            <th style="min-width:50px;width: 50px !important;">Last 4 Digit of  A/c #</th>



                                                                            <th style="min-width:50px;width: 50px !important;">Open Date</th>



                                                                            <th style="min-width:180px;width: 180px !important;">Check Stubs</th>



                                                                            <th style="min-width:120px;width: 120px !important;">Statement</th>



                                                                            <th style="min-width:50px;width: 50px !important;">Status</th>



                                                                            <th style="min-width:50px;width: 50px !important;">Close Date</th>



                                                                            <th style="min-width:75px;width: 75px !important;" class="noExport">Action</th>



                                                                        </tr>



                                                                    </thead>



                                                                    <tbody>



                                                                        @foreach($bankdata as $bankdetail)

                                                                        <tr>

                                                                            <td style="text-align: center;">{{$loop->index+1}}</td>

                                                                            <td >{{$bankdetail->bank_name}}</td>

                                                                            <td >{{$bankdetail->nick_name}}</td>

                                                                            <td style="text-align: center;">{{$bankdetail->fourdigit}}</td>

                                                                            <td style="text-align: center;">{{ date('m/d/Y', strtotime($bankdetail->opendate))}}</td>

                                                                            <td style="text-align: center;">{{$bankdetail->stubs}}</td>

                                                                            <td style="">{{$bankdetail->statement}}</td>

                                                                            <td>{{$bankdetail->bankstatus}}</td>

                                                                            <td style="text-align: center;">{{ date('m/d/Y', strtotime($bankdetail->closedate ))}}</td>

                                                                            <td style="text-align: center; white-space: nowrap;">

                                                                                <a class="btn-action btn-view-edit" href="javascript:void(0)" onclick="getAdminBanking({{$bankdetail->id}})" data-id="{{$bankdetail->id}}"><i class="fa fa-edit"></i></a>

                                                                                <a onclick="return confirm('Are you sure to remove this record?')" href="{{route('deleteAdminBanking',$bankdetail->id)}}" class="btn-action btn-delete" ><i class="fa fa-trash"></i></a></span>

                                                                            </td>

                                                                        </tr>

                                                                        @endforeach



                                                                    </tbody>



                                                                </table>

                                                            </div>



                                                        </div>

                                                    </div>



                                                </div>







                                                <div class="tab-pane" id="credit_card_information">



                                                    <div class="form-tab-title">

                                                        <div class="title-box">

                                                            <h4>Credit Card Information</h4>

                                                            <a href="{{ url('/Ganesh-Admin/workstatus') }}?selectedtab=Banking_tab&subtab=Banking_tab" title="Admin Work Status - Banking" style="margin-left: 56px;"><img src="{{ s3_private_url('insuranceCompanylogo/Conv.png') }}" style="height: 23px;"></a>

                                                            <input type="hidden" name="tabtoredirect" value="4">

                                                        </div>

                                                    </div>

                                                    <!-- <a href="https://domyinsurance.com/live/Ganesh-Admin/workstatus?tab=4" style="margin-left: 56px;"><img src="{{ s3_private_url('insuranceCompanylogo/Conv.png') }}" style="height: 23px; margin: 0 0 10px 0;"></a> -->

                                                    <div class="col-md-12 col-sm-12 col-xs-12">

                                                        

                                                        <span class="recordCardUpdate" style="display: none; padding: 15px; margin-bottom: 20px; border: 1px solid transparent; font-size: 18px; color: #00a65a !important; border-radius: 3px; font-weight: 600;"></span>



                                                    </div>



                                                    <div id="addCreditCardTable" style="position:relative;" >

                                                        <div class="add-btns" style="margin-bottom: -30px;">

                                                            <a class="btn btn-primary note addbankj" style="" data-toggle="modal" data-target="#adminCreditCard">Add Credit Card</a>

                                                        </div>

                                                        <div class="table-responsive">

                                                            <table class="table table-hover table-bordered dataTable no-footer text-left" id="CreditCard_Table">



                                                                <thead class="table-thead">



                                                                    <tr>

                                                                    <th style="min-width: 20px;width: 20px;">#</th>

                                                                    <th style="min-width: 120px;width:120px;">Type of CC</th>

                                                                    <th style="min-width:120px;width: 120px !important;">CC Issuer Name</th>

                                                                    <th style="width: 60px;min-width: 60px !important;">Last 4 Digit of  A/c #</th>

                                                                    <th style="width: 120px;min-width: 120px !important;">Statement</th>

                                                                    <th style="width: 80px;min-width: 80px !important;">Note</th>

                                                                    <th style="width: 80px;min-width: 80px !important;">Open date</th>

                                                                    <th style="width: 70px;min-width: 70px !important;">Status</th>

                                                                    <th style="width: 70px;min-width: 70px !important;">Close Date</th>

                                                                    <th style="width: 70px;min-width: 70px !important;" class="noExport">Action</th>

                                                                    </tr>



                                                                </thead>



                                                                <tbody>



                                                                    @foreach($carddata as $cardetail)



                                                                    <tr>



                                                                        <td style="text-align:center;">{{$loop->index+1}}</td>



                                                                        <td>{{$cardetail->card_bank_name}}</td>



                                                                        <td>{{$cardetail->card_nick_name}}</td>



                                                                        <td style="text-align:center;">{{$cardetail->card_fourdigit}}</td>



                                                                        <td style="text-align:center;">{{$cardetail->card_statement}}</td>

                                                                        <td style="text-align:center;">{{$cardetail->card_notes}}</td>

                                                                        <td style="text-align:center;">{{date('m/d/Y', strtotime($cardetail->card_opendate))}}</td>                                                                        



                                                                        <td >{{$cardetail->card_bankstatus}}</td>



                                                                        <td style="text-align:center;">{{date('m/d/Y', strtotime($cardetail->card_closedate))}}</td>

                                                                        

                                                                        <td style="text-align: center; white-space:nowrap;">



                                                                            <a class="btn-action btn-view-edit" href="javascript:void(0)" onclick="getAdminCreditCard({{$cardetail->id}})" data-id="{{$cardetail->id}}"><i class="fa fa-edit"></i></a>



                                                                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))



                                                                                {event.preventDefault(); document.getElementById('delete-id-{{$cardetail->id}}').submit(); } else{event.preventDefault(); }" href="{{route('deleteAdminCreditCard',$cardetail->id)}}"><i class="fa fa-trash"></i></a>



                                                                            <form action="{{ route('deleteAdminCreditCard',$cardetail->id) }}" method="post" style="display:none" id="delete-id-{{$cardetail->id}}">



                                                                                {{csrf_field()}} {{method_field('POST')}}



                                                                            </form>



                                                                        </td>



                                                                    </tr>



                                                                    @endforeach



                                                                </tbody>



                                                            </table>

                                                        </div>

                                                    </div>



                                                </div>



                                                



                                                <div class="tab-pane" id="loan_information">

 

                                                    <!--<div class="col-md-12 col-sm-12 col-xs-12">



                                                        <div class="Branch bank-branch" style="text-align:left; padding-left:15px; position: relative;">



                                                            <h1 class="text-center">Loan Information</h1>



                                                            <a href="{{url('Ganesh-Admin/workstatus?selectedtab=Banking_tab')}}" title="Admin Work Status - Corporation"    style="margin-left: 30px;"><img src="{{ s3_public_url('images/Jump_Icon.png') }}" style="height: 23px; margin: 0 0 10px 0;"></a>

                                                        </div>



                                                    </div>



                                                    <div class="col-md-12 col-sm-12 col-xs-12"> -->



                                                    <div class="form-tab-title">

                                                    <div class="title-box">

                                                        <h4>Loan Information</h4>

                                                        <a href="{{ url('/Ganesh-Admin/workstatus') }}?selectedtab=Banking_tab&subtab=Banking_tab" title="Admin Work Status - Banking" style="margin-left: 56px;"><img src="{{ s3_private_url('insuranceCompanylogo/Conv.png') }}" style="height: 23px; "></a>

                                                        <input type="hidden" name="tabtoredirect" value="4">

                                                    </div>

                                                    </div>

                                                    <!-- <a href="https://domyinsurance.com/live/Ganesh-Admin/workstatus?tab=4" style="margin-left: 56px;"><img src="{{ s3_private_url('insuranceCompanylogo/Conv.png') }}" style="height: 23px; margin: 0 0 10px 0;"></a> -->



                                                    <div class="col-md-12 col-sm-12 col-xs-12">

                                                        

                                                        <span class="recordLoanUpdate" style="display: none; padding: 15px; margin-bottom: 20px; border: 1px solid transparent; font-size: 18px; color: #00a65a !important; border-radius: 3px; font-weight: 600;"></span>



                                                    </div>



                                                    <div id="addLoanTable" style="position:relative;">

                                                        <div class="add-btns" style="margin-bottom: -30px;">

                                                            <a class="btn btn-primary note addbankj" style="" data-toggle="modal" data-target="#adminLoan">Add Loan</a>                                                           

                                                        </div>

                                                        <div class="table-responsive">

                                                            <table class="table table-hover table-bordered dataTable no-footer text-left" id="loan_table">



                                                                <thead class="table-thead">



                                                                    <tr>

                                                                        <th style="min-width: 20px;width: 20px;">#</th>



                                                                        <th style="min-width: 160px;width:160px;">Type of Loan/Note</th>



                                                                        <th style="min-width:100px;width: 100px !important;">Issuer By</th>



                                                                        <th style="width: 50px;min-width: 50px !important;">Last 4 Digit of  A/c #</th>



                                                                        <th style="width: 120px;min-width: 120px !important;">Statement</th>

                                                                        <th style="width: 60px;min-width: 60px !important;">Note</th>

                                                                        <th style="width: 60px;min-width: 60px !important;">Open Date</th>

                                                                        <th style="width: 60px;min-width: 60px !important;">Status</th>

                                                                        <th style="width: 60px;min-width: 60px !important;">Close Date</th>



                                                                        <th style="width: 70px;min-width: 70px !important;" class="noExport">Action</th>



                                                                    </tr>



                                                                </thead>



                                                                <tbody>



                                                                    @foreach($loandata as $loandetail)



                                                                    <tr>



                                                                        <td style="text-align:center;">{{$loop->index+1}}</td>



                                                                        <td >{{$loandetail->types_of_loan}}</td>



                                                                        <td >{{$loandetail->loan_nick_name}}</td>



                                                                        <td style="text-align:center;">{{$loandetail->loan_fourdigit}}</td>



                                                                        <td >{{$loandetail->loan_statement}}</td>

                                                                        <td >{{$loandetail->loan_notes}}</td>

                                                                        <td >{{ date('m/d/Y', strtotime($loandetail->loan_opendate)) }}</td>

                                                                        <td >{{$loandetail->loan_status}}</td>

                                                                        <td >{{ date('m/d/Y', strtotime($loandetail->loan_closedate)) }}</td>



                                                                        <td style="text-align: center; white-space: nowrap;">



                                                                        <a class="btn-action btn-view-edit" href="javascript:void(0)" onclick="getAdminLoan({{$loandetail->id}})" data-id="{{$loandetail->id}}">

                                                                            <i class="fa fa-edit"></i>

                                                                        </a>



                                                                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))



                                                                                {event.preventDefault(); document.getElementById('delete-id-{{$loandetail->id}}').submit(); } else{event.preventDefault(); }" href="{{route('deleteAdminLoan',$loandetail->id)}}"><i class="fa fa-trash"></i></a>



                                                                            <form action="{{ route('deleteAdminLoan',$loandetail->id) }}" method="post" style="display:none" id="delete-id-{{$loandetail->id}}">



                                                                                {{csrf_field()}} {{method_field('POST')}}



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

                            </div>









                                <div class="tab-pane {{$active8}}" id="8">



                                    <div class="responsibility-8">                    



                                        <div id="responsibility">



                                            <div class="tabbable-custom nav-justified">



                                                <!-- Start Tab -->



                                                <ul class="nav nav-tabs nav-tabs1 nav-justified other-nav">



                                                    <li class="{{$active8}} active"> <a href="#note" data-toggle="tab" class="tab_click new_color1" aria-expanded="true"> Note </a> </li>



                                                    <li class="" > <a href="#tech_company_information" data-toggle="tab" class="tab_click new_color1" aria-expanded="true"> Tech Company Information </a> </li>



                                                    <!--<li> <a href="#per_note" data-toggle="tab" class="tab_click"> Permenant Note </a> </li>-->



                                                    <!--<li> <a href="#holiday" data-toggle="tab" class="tab_click" aria-expanded="true"> Benefits</a> </li>--> 



                                                </ul>



                                                <!-- End Tab -->



                                                <div class="tab-content">



                                                    <!-- Start Company Info Tab -->



                                                    <div class="tab-pane active" id="note" style="margin-top: 10px;">



                                                        <div class="col-md-12 col-sm-12 col-xs-12">



                                                            <div class="Branch" style="text-align:left; padding-left:15px; position: relative;">



                                                                <h1 class="text-center">Note </h1>

                                                            </div>



                                                        </div>



                                                        <div class="col-md-12 col-sm-12 col-xs-12">



                                                            <?php



                                                            $l = 1;



                                                            $notecon = count($admin_notes);



                                                            ?>



                                                        



                                                            <span class="recordNoteUpdate" style="display: none; padding: 15px; margin-bottom: 20px; border: 1px solid transparent; font-size: 18px; color: #00a65a !important; border-radius: 3px; font-weight: 600;"></span>







                                                        </div>



                                                        <div id="addNoteTable" style="position:relative;">

                                                            <div class="col-md-3 add-bank">

                                                                <a class="btn btn-primary note addbankj" style="" data-toggle="modal" data-target="#adminNote">Add Note</a>

                                                            </div>    



                                                            <div class="table-responsive">

                                                                <table class="table table-hover table-bordered dataTable no-footer text-left" id="note_table">



                                                                    <thead class="table-thead">



                                                                        <tr>



                                                                            <th style="min-width: 10px;width: 10px;">No</th>



                                                                            <th style="min-width: 20px;width: 20px;">Date</th>



                                                                            <th style="min-width: 30px;width: 30px;">Type of Notes</th>



                                                                            <th style="min-width: 170px;width: 170px;">Subject</th>



                                                                            <th style="min-width: 210px;width: 210px;">Detail</th>



                                                                            <th style="width: 50px;min-width: 50px;" class="noExport">Action</th>



                                                                        </tr>



                                                                    </thead>



                                                                    <tbody>

                                                                        <?php

                                                                        $index = 1; ?>



                                                                        @foreach($admin_notes as $notes)



                                                                        <tr>



                                                                            <td style="padding:5px !important;text-align:center;">{{$index}}</td>



                                                                            <td style="text-align:center;">{{date('m/d/Y',strtotime($notes->created_at))}}</td>



                                                                            <td style="">{{$notes->type_of_notes}}</td>



                                                                            <td style="">{{$notes->subject}}</td>



                                                                            <td style="">{{$notes->notes}}</td>



                                                                            <td style="display: flex; justify-content: center; margin-bottom: 10px;">



                                                                                <a class="btn-action btn-view-edit" href="javascript:void(0)" onclick="getAdminNotesheet({{$notes->id}})" data-id="{{$notes->id}}"><i class="fa fa-edit"></i></a>



                                                                                <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))



                                                                                    {event.preventDefault(); document.getElementById('delete-id-{{$notes->id}}').submit(); } else{event.preventDefault(); }" href="{{route('deleteAdminNotesheet',$notes->id)}}"><i class="fa fa-trash"></i></a>



                                                                                <form action="{{ route('deleteAdminNotesheet',$notes->id) }}" method="post" style="display:none" id="delete-id-{{$notes->id}}">



                                                                                    {{csrf_field()}} {{method_field('POST')}}



                                                                                </form>



                                                                            </td>



                                                                        </tr>

                                                                        <?php $index++;?>



                                                                        @endforeach



                                                                    </tbody>



                                                                </table>

                                                            </div>

                                                        </div>



                                                    </div>





                                                    </form>  





                                                    <div class="tab-pane" id="tech_company_information" style="padding: 0;">



                                                        <form method="post" class="" autocomplete="off" id="adminform" action="{{route('adminprofile.updateOtherInfo',Auth::user()->id)}}" enctype="multipart/form-data" >

                            

                                                        {{csrf_field()}}{{method_field('POST')}}



                                                        



                                                        <div class="col-md-12 col-sm-12 col-xs-12">



                                                            <div class="Branch" style="text-align:left; padding-left:15px;">



                                                                <h1 class="text-center">Tech Company Information</h1>



                                                            </div>



                                                        </div>



                                                        <input type="hidden" id="tabtoredirect8" name="tabtoredirect" value="8">



                                                        <div class="col-md-12 col-sm-12 col-xs-12">



                                                            <div class="form-tab">



                                                                <label class="col-md-4">Company Name (Legal Name) :</label>



                                                                <div class="col-lg-6 col-md-8">



                                                                    <input class="form-control" name="tech_company_name" placeholder="Company Name" value="{{ Auth::user()->tec_company_name}}">



                                                                </div>



                                                            </div>



                                                            <div class="form-tab">



                                                                <label class="col-md-4">Business Name  (DBA) : </label>



                                                                <div class="col-lg-6 col-md-8">



                                                                    <input type="text" class="form-control" name="tech_business_name" value="{{ Auth::user()->tec_business_name}}" placeholder="Business Name">



                                                                </div>



                                                            </div>



                                                            <div class="form-tab">



                                                                <label class="col-md-4">Reg.Address 1 : </label>



                                                                <div class="col-lg-6 col-md-8">



                                                                <input type="text" class="form-control" rows="1" id="address1" name="tech_address1" placeholder="Address 1" value="{{ Auth::user()->tec_company_address1}}">                                                            </div>



                                                            </div>



                                                            <div class="form-tab">



                                                                <label class="col-md-4">Reg.Address 2 : </label>



                                                                <div class="col-lg-6 col-md-8">

                                                                    <input type="text" class="form-control" rows="1" id="address2" name="tech_address2" placeholder="Address 2" value="{{ Auth::user()->tec_company_address2}}">



                                                                </div> 



                                                            </div>



                                                            <div class="form-tab">



                                                                <label class="col-md-4">City / State / Zip : </label>



                                                                <div class="col-lg-6 col-md-8">



                                                                    <div class="row"> 



                                                                        <div class="col-md-4 col-xs-4 {{ $errors->has('city') ? ' has-error' : '' }}">



                                                                            <input type="text" name="tech_city" id="city" class="form-control" value="{{ Auth::user()->tec_company_city}}" placeholder="City">



                                                                        </div>



                                                                        <div class="col-md-4 col-xs-4 mt-10">



                                                                            <input type="hidden" id="state" name="tech_state"  value="{{ Auth::user()->tec_state}}" class="form-control">



                                                                            <select  class="form-control">

                                                                            @if(empty(Auth::user()->tec_state))



                                                                            <option value="">State</option>



                                                                            @else



                                                                            <option value="{{ Auth::user()->tec_state}}">{{ Auth::user()->tec_state}}</option>



                                                                            @endif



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







                                                                        <div class="col-md-4  mt-10 col-xs-4 {{ $errors->has('zip') ? ' has-error' : '' }}">



                                                                            <input type="text" id="zip" name='tech_zip' class="form-control" placeholder="Zip" value="{{ Auth::user()->tec_company_zip}}">



                                                                        </div>



                                                                    </div>



                                                                </div> 



                                                            </div>



                                                            <div class="form-tab">



                                                                <label class="col-md-4">Telephone 1 : </label>



                                                                <div class="col-lg-6 col-md-8">



                                                                    <div class="row">



                                                                        <div class="col-md-4 col-xs-4 ">







                                                                            <input type="tel" class="form-control fsc-input"  id="telephone1"  name="telephone1" value="{{ Auth::user()->tec_company_telphone}}">



                                                                        </div>



                                                                        <div class="col-md-4 col-xs-4  mt-10">



                                                                            <select name="tech_telephone_type1" id="telephone_type1" class="form-control" placeholder="">



                                                                                <option value='Mobile' @if(Auth::user()->tec_company_tel_type=='Mobile') selected @endif>Mobile</option>



                                                                                <option value='Home' @if(Auth::user()->tec_company_tel_type=='Home') selected @endif>Home</option>



                                                                                <option value='Work' @if(Auth::user()->tec_company_tel_type=='Work') selected @endif>Work</option>



                                                                                <option value='Office' @if(Auth::user()->tec_company_tel_type=='Office') selected @endif>Office</option>



                                                                                <option value='Other' @if(Auth::user()->tec_company_tel_type=='Other') selected @endif>Other</option>



                                                                            </select>



                                                                        </div>



                                                                        <div class="col-md-4 col-xs-4  mt-10">



                                                                            <input type="text" class="form-control" id="ext1" value="{{ Auth::user()->tec_company_tel_ext}}"  name='tech_ext1' placeholder="Extension">



                                                                        </div>



                                                                    </div>



                                                                </div> 



                                                            </div>



                                                            <div class="form-tab">



                                                                <label class="col-md-4">Fax :</label>



                                                                <div class="col-lg-6 col-md-8">



                                                                    <div class="row">



                                                                        <div class="col-md-4">







                                                                            <input type="tel" class="form-control fsc-input"  id="tech_fax"  name="tech_fax" value="{{ Auth::user()->tec_company_fax}}">



                                                                        </div>







                                                                    </div>



                                                                </div>



                                                            </div>



                                                            <div class="form-tab">



                                                                <label class="col-md-4">Website :</label>



                                                                <div class="col-lg-6 col-md-8">



                                                                    <div class="row">



                                                                        <div class="col-md-8">



                                                                            <input type="text" class="form-control" id="website" name="tech_website"  placeholder="Website"  value="{{ Auth::user()->tec_company_website}}">



                                                                        </div>



                                                                    </div>



                                                                </div>



                                                            </div>



                                                            <div class="form-tab">



                                                                <label class="col-md-4">Email :</label>



                                                                <div class="col-lg-6 col-md-8">



                                                                    <div class="row">



                                                                        <div class="col-md-8">



                                                                            <input type="text" class="form-control" id="tech_email" value="{{ Auth::user()->tec_company_email}}" name="tech_email" placeholder="Email">



                                                                            <div class="emailError" role="alert" style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;"></div>



                                                                        </div>



                                                                    </div>



                                                                </div>



                                                            </div>

                                                            <div class="form-tab-button">



                                                                <div class="col-md-12">



                                                                    <div class="row-n">



                                                                        <div class="col-box">



                                                                            <!-- <input type="submit" class=" btn_new_save " id="primary1" name="submit" value="Save" style="padding:0px !important; width: 78px !important; height: 26px !important; border-radius:7px !important">

                                                                            <a href="{{url('/Ganesh-Admin/profile')}}" class="btn_new_cancel" style="padding:0px !important; width: 78px !important; height: 26px !important; border-radius:7px !important"> Cancel </a> -->

                                                                        </div>



                                                                        <!--<div class="col-md-5" style="margin-left: -10% !important;">-->



                                                                            



                                                                        <!--</div>-->



                                                                    </div>



                                                                </div>



                                                            </div>



                                                        </div>



                                                        <div class="col-xs-12">

                                                        <div class="btn-box">

                                                            <ul>

                                                                <li>

                                                                    <input class="btn_new_save btn-primary1" id="recInsert" type="submit" name="submit" value="Save">

                                                                    <input class="btn_new_save btn-primary1" id="recExist"  type="submit" name="submit" disabled value="Save2" style="display:none;" >

                                                                </li>

                                                                <li>

                                                                    <a class="btn_new_cancel" href="{{url('fac-Bhavesh-0554/')}}">Cancel</a> 

                                                                </li>

                                                            </ul>

                                                        </div>



                                                    </form>



                                                    </div>



                                                </div>



                                            </div>





                                        </div>



                                    </div>





                                </div>

                

                       <!--  </form>   -->                



                    </div>



                </div>



            </div>



        </div>



    </div>



    <!-- END MAIN -->







</div>



    





    <!-- Note Modal Start-->



    <div id="adminNote" class="modal fade" role="dialog">



        <div class="modal-dialog" style="max-width: 600px;">







            <!-- Modal content-->



            <div class="modal-content note" >



                <div class="modal-header">



                    

                    <h4 class="modal-title"> Notes</h4>

                    <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>



                </div>



                <form action="" method="post">



                    {{csrf_field()}}



                    <div class="modal-body">



                        <input name="noteid[]" value="0" type="hidden" placeholder="" id="noteid" class="form-control">



                        <div class="form-group">

                            <label class="control-label col-md-3 col-xs-12 pr-0">Type of Notes :<span class="star-required"></span></label>

                            <div class="col-md-8 col-sm-11">

                                <div class="row">

                                    <div class="col-md-12 ">

                                        <select name="type_of_notes" id="type_of_notes" class="form-control note1">

                                            <option value="Permanent Notes">Permanent Notes</option>

                                            <option value="Temporary Notes">Temporary Notes</option>

                                        </select>

                                    </div>

                                </div>

                            </div> 

                            <div class="col-lg-1 col-sm-1 purchase_estimate_date-asterisknote1 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                        </div>

                        <div class="form-group">

                            <label class="control-label col-md-3 col-xs-12 pr-0">Subject :<span class="star-required"></span></label>

                            <div class="col-md-8 col-sm-11">

                                <div class="row">

                                    <div class="col-md-12 ">

                                        <input name="subject" value=""  type="text" placeholder="Subject" id="subject" class="form-control note2">

                                    </div>

                                </div>

                            </div>

                            <div class="col-lg-1 col-sm-1 purchase_estimate_date-asterisknote2 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                        </div>

                        <div class="form-group">

                            <label class="control-label col-md-3 col-xs-12 pr-0">Detail :<span class="star-required"></span></label>

                            <div class="col-md-8 col-sm-11">

                                <div class="row">

                                    <div class="col-md-12 ">

                                        <textarea name="adminnotes" value="" placeholder="Create Note" id="adminnotes" class="form-control note3"></textarea>

                                    </div>

                                </div>

                            </div>

                            <div class="col-lg-1 col-sm-1 purchase_estimate_date-asterisknote3 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                        </div>

                        <div class="form-tab-button" style="margin-top: 10px;margin-left:0px;    float: left !important;">



                            <div class="btn-box">

                                <ul>

                                    <li><input type="button" class="btn_new_save" id="primaryAdd" name="submit" value="Save"></li>

                                    <li><a data-dismiss="modal" class="btn_new_cancel"> Cancel </a></li>

                                </ul>

                            </div>



                        </div>



                    </div>



                </form>



            </div>



        </div>          



    </div>



    



    <div id="editAdminNote" class="modal fade" role="dialog">



        <div class="modal-dialog" style="max-width: 600px;">







            <!-- Modal content-->



            <div class="modal-content note">



                <div class="modal-header">



                    <h4 class="modal-title"> Notes</h4>

                    

                    <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>



                </div>



                <form action="" method="post">



                    {{csrf_field()}}



                    <div class="modal-body" >



                        <input name="editnoteid" value="" type="hidden" placeholder="" id="editnoteid" class="form-control">



                        <div class="form-group">

                            <label class="control-label col-md-3 col-xs-12 pr-0">Type of Notes :</label>

                            <div class="col-md-9">

                                <div class="row">

                                    <div class="col-md-12">

                                        <select name="type_of_notes" id="edit_type_of_notes" class="form-control">

                                            <option value="Permanent Notes">Permanent Notes</option>

                                            <option value="Temporary Notes">Temporary Notes</option>

                                        </select>

                                    </div>

                                </div>

                            </div>

                        </div>



                        <div class="form-group">

                            <label class="control-label col-md-3 col-xs-12 pr-0">Subject :</label>

                            <div class="col-md-9">

                                <div class="row">

                                    <div class="col-md-12">

                                        <input name="editsubject" id="editsubject" value=""  type="text" placeholder="Subject" class="form-control">

                                    </div>

                                </div>

                            </div>

                        </div>



                        <div class="form-group">

                            <label class="control-label col-md-3 col-xs-12 pr-0">Note :</label>

                            <div class="col-md-9">

                                <div class="row">

                                    <div class="col-md-12">

                                        <input name="editadminnotes" id="editadminnotes" value=""  type="text" placeholder="Create Note" class="form-control">

                                    </div>

                                </div>

                            </div>

                        </div>



                        <div class="form-tab-button" style="margin-top: 10px;margin-left: 0px;">

                            <div class="btn-box">

                                <ul>

                                    <li><input type="button" class="btn_new_save" id="primaryEdit" name="submit" value="Save" ></li>

                                    <li><a data-dismiss="modal" class="btn_new_cancel"> Cancel </a></li>

                                </ul>

                            </div>



                        </div>

                        

                    </div>



                </form>



            </div>



            <!-- Task Modal End-->







        </div>          



    </div>



    



    <!-- end Note Modal Start-->



    



    <!-- Banking Information -->



    <div id="adminBanking" class="modal fade" role="dialog">



        <div class="modal-dialog" style="max-width: 600px;">







            <!-- Modal content-->



            <div class="modal-content note" >



                <div class="modal-header">



                    <h4 class="modal-title"> Add Banking Information</h4>

                    

                    <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>



                </div>



                <form action="{{ route('addBanking') }}" method="post" id="bankdetail_form">



                    {{csrf_field()}}



                    <div class="modal-body" >

                        <div class="form-group">

                            <input name="bankingid[]" value="0" type="hidden" placeholder="" id="bankingid" class="form-control">

                            <label class="control-label col-md-4 col-xs-12">Bank Name :</label>

                            <div class="col-md-7 col-xs-11 d-flex align-items-center">

                                <select class="form-control bank1" id="bank_name" name="bank_name" required>

                                    <option value="">Select</option>

                                    @foreach($bankmaster as $bkmaster)

                                        <option value="{{ $bkmaster->bankname }}">{{ $bkmaster->bankname }}</option>

                                    @endforeach

                                </select>

                            </div>

                             <div class="col-xs-1 purchase_estimate_date-asteriskbank_name error" 

                                style="color:red;padding:0; display:flex; align-items:center; gap:4px;">

                                <i class="fa fa-asterisk"></i>

                                <a href="{{url('/Ganesh-Admin/bank/create')}}" 

                                title="Add Bank" target="_Blank">

                                <img src="{{ s3_private_url('insuranceCompanylogo/Conv.png') }}" style="height: 20px;">

                                </a>

                            </div>

                        </div>

                        



                        <div class="form-group">

                            <label class="control-label col-md-4 col-xs-12">Account Nick Name :</label>

                            <div class="col-md-7 col-xs-11 d-flex align-items-center">

                              <input name="nick_name" value=""  type="text" id="nick_name" class="form-control bank2" required>

                            </div>

                            <div class="col-xs-1 purchase_estimate_date-asterisknick_name error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                        </div>

                        



                        <div class="form-group">

                            <label class="control-label col-md-4 col-xs-12">Last 4 digit of A/C # :</label>

                            <div class="col-md-7 col-xs-11 d-flex align-items-center">

                                <input type="text" class="form-control fourdigit bank3" id="fourdigit" maxlength="4" name="fourdigit" value="" onkeypress="return isNumberKey(event)" required>

                            </div>

                            <div class="col-xs-1 purchase_estimate_date-asteriskfourdigit error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                        </div>



                        <div class="form-group" >

                            <label class="control-label col-md-4 col-xs-12">Open Date :</label>

                            <div class="col-md-7 col-xs-11 d-flex align-items-center">

                                <input type="text" class="form-control opendate datepicker" name="opendate" id="opendate" required>

                            </div>

                            <div class="col-xs-1 purchase_estimate_date-asteriskopendate error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                        </div>



                    <div class="form-group">

                        <label class="control-label col-md-4 col-xs-12">Check Stubs  :<span class="star-required"></span></label>

                        <div class="col-md-7 col-xs-11 d-flex align-items-center">

                            <select class="form-control" name="stubs" id="stubs" required>

                                <option value="">Select</option>

                                <option value="St. With Check Image">St. With Check Image</option>

                                 <option value="St. Without Check Image">St. Without Check Image</option>

                                <option value="Counter Check">Counter Check</option>

                            </select>                            

                        </div>

                        <div class="col-xs-1 purchase_estimate_date-asteriskstubs error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                    </div>



                    <div class="form-group">



                        <label class="control-label col-md-4 col-xs-12">Statement  :<span class="star-required"></span></label>

                        <div class="col-md-7 col-xs-11 d-flex align-items-center">

                            <select class="form-control bank4" id="statement" name="statement" required>



                                <option value="">Select</option>



                                <option value="E-Statement">E-Statement</option>



                                <option value="Paper-Statement">Paper-Statement</option>



                                <option value="FSC get Online">FSC get Online</option>



                            </select>                      

                        </div>

                        <div class="col-xs-1 purchase_estimate_date-asteriskstatement error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                    </div>



                    <div class="form-group" >



                        <label class="control-label col-md-4 col-xs-12">Status  :<span class="star-required"></span></label>

                        <div class="col-md-7 col-xs-11 d-flex align-items-center">

                            <select class="form-control statuss" name="bankstatus" id="bankstatus" required>

                                <option value="">Select</option>

                                <option value="Active">Active</option>

                                <option value="Close">Close</option>

                            </select>                            

                        </div>

                        <div class="col-xs-1 purchase_estimate_date-asteriskbankstatus error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                    </div>

                    

                    

                    <div class="form-group closes" id="closeDate" style="display: none;">



                        <label class="control-label col-md-4 col-xs-12">Close Date : </label>

                        <div class="col-md-7 col-xs-11 d-flex align-items-center">

                            <input type="text" class="form-control closedate datepicker" id="closedate" name="closedate" value="">

                        </div> 

                        <!-- <div class="col-xs-1 purchase_estimate_date-asteriskclosedate error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->

                        

                    </div>

                    <div class="form-group">



                        <label class="control-label col-md-4 col-xs-12">Note :</label>

                        <div class=" col-md-7 col-xs-11 d-flex align-items-center">

                            <input type="text" class="form-control notes1" name="banking_notes" id="banking_note" value="">

                        </div>

                        <!-- <div class="col-xs-1 purchase_estimate_date-asterisknotes1 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->                     

                    </div>

                        <div class="form-tab-button"style="margin-top: 12px;margin-left: 10px;">





                            <div class="col-xs-12 ">

                                <div class="btn-box">

                                    <ul>

                                        <li><input type="submit" class="btn_new_save " id="primaryAddBanking" name="submit" value="Save" ></li>

                                        <li><a data-dismiss="modal" class="btn_new_cancel" > Cancel </a></li>

                                    </ul>

                                </div>



                            </div>



                        </div>



                    </div>



                </form>



            </div>



        </div>          



    </div>



 <div id="addContactInsurance" class="modal fade" role="dialog">

    <div class="modal-dialog" style="max-width:650px;">



        <!-- Modal content-->

        <div class="modal-content note" style="max-width:650px;">

        <div class="modal-header icon-header">

            <h4 class="modal-title col-md-12" style="">Add Professional License Information </h4>                

            <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>

        </div>

        <form action="{{ route('profile.addContactInsurance') }}" id="licence_info_form" method="post" enctype="multipart/form-data">

                    {{csrf_field()}}



                    <?php 

                    $admin_professionlist = DB::table('admin_profession')->get(); ?>

                <div class="modal-body" style="width:100%">

                <div class="form-group Agencyshowfiled" >



                

                <div class="professional_tab professional_profession">

                <div class="" >

                            <label class="col-md-3" style="margin-bottom: 5px;">State :<span class="star-required"></span> </label>

                        </div>

                        <div class="col-md-9" style="margin-bottom:5px;">

                            <div class="row">

                                <div class="col-md-11" style="">

                                    <select name="profession_state" id="profession_state" class="form-control-insu profession1" placeholder="State">



                                        <option value="">Select</option>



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

                            

                        </div>

                    </div>

                        <div class="form-group pt-2">

                            <div class="" >

                                <label class="col-md-3" style="margin-top: 5px;">Type :<span class="star-required"></span> </label>

                            </div>

                            <div class="col-md-8 col-xs-11 pr-0">

                                <select type="text" class="form-control-insu professiontype" id="professiontype" name="professiontype" required="required">

                                    <option value="">Select</option>

                                    <option value="Firm" >Firm</option>

                                    <option value="Individual" >Individual</option>

                                </select>   

                            </div>

                            <div class="col-lg-1 col-xs-1 purchase_estimate_date-asteriskprofessiontype error" style="color:red;"> <i class="fa fa-asterisk "></i> </div>

                        </div>

                    </div> 



                        <div class="" >

                            <label class="col-md-3" style="margin-top: 5px;">Profession :<span class="star-required"></span> </label>

                        </div>

                    <div class="col-md-8" style="margin-top:5px;">

                        <div class="row">

                            <div class="col-md-9 col-xs-10" style="">

                                <select type="text" class="form-control-insu profession profession_option" name="professional" id="profession">



                                <option value="">Select</option>



                                <?php



                                foreach ($admin_professionlist as $cur)



                                {



                                    ?>



                                    <option value="{{ $cur->name }}">{{ $cur->name }}</option>



                                    <?php



                                }



                                ?>



                                    </select>



                                



                            </div>

                            <div class="col-md-3 col-xs-2 pm-btn pl-21" style="display: flex;">

                                    <a href="#" data-toggle="modal" data-target="#ProfessionNameAddModal" class="redius btn btn-primary" style="margin-right: 10px;"><i class="fa fa-plus"></i></a>

                                    <a href="#" data-toggle="modal" data-target="#ProfessionNameRemoveModal" class="redius btn btn-primary"><i class="fa fa-minus"></i></a>

                                </div>

                        </div>

                    </div>

                    

                    <div class="professional_tab profession_priority">

                        <div class="form-group">

                            <div class="" >

                                <label class="col-md-3" style="margin-top: 5px;">License Period :<span class="star-required"></span> </label>

                            </div>

                            <div class="col-md-9"style="margin-top: 5px;">

                                <div class="row">

                                    <div class="col-md-11">

                                        <select type="text" class="form-control-insu profession_priority" id="profession_priority" name="profession_priority">



                                            <option value="">Select</option>



                                            <option value="1" >Annually</option>



                                            <option value="2" >Bi Annual</option>



                                        </select>

                                        </div>

                                </div>

                            </div>

                        </div>



                    </div>





                     <!-- <div class="form-group" style="margin-top:5px;">

                        <div class="" ><label>Type of License :<span class="star-required"></span></label></div>

                        <div class="col-md-9" style="margin-top:5px;">

                            <div class="row">

                                 <div class="col-md-9" style="">

                                      <select type="text" name="profession_license_type" id="profession_license_typenew" class="form-control-insu profession2" required>



                                            <option value="">Select</option>



                                            <option value="Agent">Agent</option>



                                            <option value="Agency">Agency</option>



                                        </select>

                                </div>

                                <div class="col-lg-1 purchase_estimate_date-asteriskprofession2 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                                <div class="col-md-2" style="">

                                <a href="" data-toggle="modal" data-target="#addContact" class="redius"><i class="fa fa-plus"></i></a>

                                &nbsp;&nbsp;&nbsp; <a href="#" data-toggle="modal" data-target="#basicTeamListModal" class="redius">

                                <i class="fa fa-minus"></i></a>

                               </div>

                            </div>

                            

                        </div>

                    </div> -->



                     <!-- <?php

                        $Agentname=DB::table('admin_profile_agentandagency')->where('type','Agent')->get();

                       

                        $Agencyname=DB::table('admin_profile_agentandagency')->where('type','Agency')->get();

                        ?>



                     <div class="form-group profess_type_license1"  style="display: none;" >

                        <div class="" ><label>Agent Name:<span class="star-required"></span></label></div>

                        <div class="col-md-9" style="margin-top:5px;">

                            <div class="row">

                                 <div class="col-md-2" style="">

                                 <select type="text" name="profession_license_typeagentname" id="checkdropdowndata" class="form-control-insu profession_license_typeagentname" required>



                                        <?php 

                                        foreach ($Agentname as $key => $valuenamedet)

                                        {

                                        ?>

                                        <option value="{{$valuenamedet->firstname}} {{$valuenamedet->lastname}}">{{$valuenamedet->firstname}} {{$valuenamedet->lastname}}</option>

                                    <?php } ?>

                                



                                    </select>



                                </div>

                            </div>

                            

                        </div>

                    </div>

                     <div class="form-group profess_type_license2" style="display: none;">

                        <div class="" ><label>Agency Name :<span class="star-required"></span></label></div>

                        <div class="col-md-9" style="margin-top:5px;">

                            <div class="row">

                                 <div class="col-md-12" >

                                   <select type="text" name="profession_license_typeagentname1" id="checkdropdowndata1" class="form-control-insu profession_license_typeagentname1">

                                         <?php 

                                        foreach ($Agencyname as $key => $valuenamedetagent)

                                        {

                                        ?>

                                        <option value="{{$valuenamedetagent->legalname}}">{{$valuenamedetagent->legalname}}</option>

                                         <?php } ?>

                                        



                                    </select>

                                </div>

                            </div>

                            

                        </div>

                    </div> -->

                    

                         <div class="form-group" style="margin-top:5px;">

                        <div class="" ><label class="col-md-3" style="margin-top: 5px;">License # :<span class="star-required"></span></label></div>

                        <div class="col-md-9" style="margin-top:5px;">

                            <div class="row">

                                 <div class="col-md-11" >

                                      <input type="text" id="profession_license" class="form-control-insu profession3" name="profession_license" placeholder="License">

                                </div>

                            </div>

                        </div>

                    </div>





                         <div class="form-group" style="margin-top:5px;">

                        <div class="" ><label class="col-md-3" style="margin-top: 5px;">Effective Date :<span class="star-required"></span></label></div>

                        <div class="col-md-9" style="margin-top:5px;">

                            <div class="row">

                                 <div class="col-md-11" >

                                       <input name="profession_epr_date" placeholder="Effective Date" value="" type="text" id="profession_epr_date" class="form-control-insu effective_date1 profession4 opendate">

                                </div>

                            </div>

                        </div>

                    </div>

                         <div class="form-group" style="margin-top:5px;">

                        <div class="" style="margin-top:5px;"><label class="col-md-3" style="white-space: nowrap; margin-top:5px;">Expire Date :<span class="star-required"></span></label></div>

                        <div class="col-md-9" style="margin-top:5px;">

                            <div class="row">

                                 <div class="col-md-11">

                                      <input name="profession_Expiration_date" placeholder="Expire Date" value="" type="text" id="profession_Expiration_date" class="form-control-insu effective_date1 profession5 opendate">

                                </div>

                            </div>

                            

                        </div>

                    </div>

                    <div class="form-group" style="margin-top:5px;">

                        <div class="" ><label class="col-md-3" style="margin-top: 5px;">Note :</label></div>

                        <div class="col-md-9" style="margin-top:5px;">

                            <div class="row">

                                 <div class="col-md-11" >

                                      <input name="profession_note" placeholder="Note" value="" type="text" id="profession_note" class="form-control-insu">

                                </div>

                            </div>

                            

                        </div>

                    </div>

                    <!-- <div class="form-group" style="margin-top:5px;">

                        <div class="" ><label>License Copy :</label></div>

                        <div class="col-md-8" style="margin-top:5px;">

                            <div class="row">

                                 <div class="col-md-12" >

                                    <input name="licensecopy"  value="" type="file" class="form-control-insu">

                                </div>

                            </div>

                        </div>

                    </div> -->

                    <div class="form-group" style="margin-top:5px;">

                        <div class=""><label class="col-md-3" style="margin-top: 5px;">License Copy : </label></div>

                        <div class="col-md-4" style="margin-top:5px;margin-bottom: 20px;">

                            <div class="row">

                                <div class="col-md-12" >

                            <label class="upload-box licensecopy2">

                            <input name="licensecopy" id="licensecopy2" value="" type="file" class="" style="display:none;">

                                Browse for file...

                            </label>

                            <span id="fileLabel3"></span>

                        </div>

                        </div>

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

                        <div class="col-md-5">

                            <div class="lic22 checkLeft">

                                <input type="checkbox" style="top: 12px;" id="lic" name="lic">

                                <label for="lic"style="margin-bottom: 0;margin-left: 35px;margin-top: 0;">Record On File</label>

                            </div>

                        </div>

                    </div>

                    <div class="form-group">

                        <div class="col-xs-12">

                            <div class="btn-box">

                                <ul  style="margin-bottom:0;">

                                    <li><input type="submit" class="btn_new_save valid" id="btn_professional_addsavedata1" name="submit" value="Save"  ></li>

                                    <li><a data-dismiss="modal" class="btn_new_cancel"  > Cancel</a></li>

                                </ul>

                            </div>

                        </div>

                    </div>

                    

                </div>

            </form>

        </div>

    </div>

</div>



<!--Formation Renew Modal Start-->



<div class="modal fade basicExampleModel_check" id="ProfessionNameAddModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"



aria-hidden="true">



<div class="modal-dialog" role="document" style="width: 650px !important;">



    <div class="modal-content">



        <div class="modal-header">



            

            <h4 class="modal-title" id="exampleModalLabel">Profession </h4>

            <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">



                <span aria-hidden="true">&times;</span>



            </button>



        </div>



        <form action="" method="post" id="profession_form">



            {{csrf_field()}}



            <div class="modal-body">



                <div class="form-group row">



                    <div class="col-md-12 col-xs-12">



                        <select name="profession_type" id="profession_type" class="form-control">



                            <option value="">-- Select Type --</option>



                            <option value="Firm">Firm</option>



                            <option value="Individually">Individually</option>



                        </select>



                    </div>



                </div>



                <div class="form-group row">



                    <div class="col-md-12 col-xs-12">



                        <input type="text" id="profession_name" name="profession_name" class="form-control" placeholder="Profession Name"/>



                    </div>



                </div>



                <div class="form-group row">



                    <div class="col-md-12 col-xs-12">



                        <select name="profession_period" id="profession_period" class="form-control">



                            <option value="">-- Select Period --</option>



                            <option value="1">Annually</option>



                            <option value="2">Bi Annual</option>



                        </select>



                    </div>



                </div>



            </div>



            <div class="modal-footer pt-0">

                <div class="col-md-12">

                    <div class="button-box">

                        <ul>

                            <li>

                                <button type="button" id="profession_save" class="btn_new_save">Save</button>

                            </li>

                            <li>

                                <button type="button" class="btn_new_cancel" data-dismiss="modal">Cancel</button>

                            </li>

                        </ul>

                    </div>

                </div>



            </div>



        </form>



    </div>



</div>



</div>



<div class="modal fade basicExampleModel_check" id="ProfessionNameRemoveModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"



aria-hidden="true">



<div class="modal-dialog" role="document" style="width: 650px !important;">



    <div class="modal-content">



        <div class="modal-header" >



            <h4 class="modal-title" id="exampleModalLabel" >Profession



                <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">



                    <span aria-hidden="true">&times;</span>



                </button>



            </h4>



        </div>



        <div class="modal-body" style="">



        <div class="curency curency_ref" id="professionForDelete">



        <ul class="curency"  id="serv1111" style="padding: 0;">

        @foreach($admin_professionlist as $cur)



        <div id="cur_{{$cur->id}}" class="col-md-12" style="border:1px solid;margin-bottom: 5px;">



            <div class="col-md-12" style="margin-top: 5px;margin-bottom:5px !important;display: flex;justify-content: space-between; align-items: center;">



                {{$cur->name}}

                    <div style="display: flex;justify-content: space-between;">

                    <a href="#" data-toggle="modal" data-target="#basicExampleModal2_update" class="basicExampleModal2_update" data-id='{{$cur->id}}' data-name='{{$cur->name}}' data-types='{{$cur->profession_type}}' data-period='{{$cur->profession_period}}'><span><i class="fa fa-edit button_white_color" style="

                        

                        font-size: 15px !important;

                        text-align: center;

                        padding-top: 2px;"></i></span></a>

                    <a class="deleteprofession" style="color:#000;" id="{{$cur->id}}">

                        @php 

                        $prolicense = DB::table('admin_professionals')->where('professional',$cur->name)->get();

                        @endphp



                        <?php if($prolicense->count() > 0){ ?>

                        

                        <?php  } else { ?>

                        <span class=""><i class="fa fa-trash" style="padding: 1px 6px!important;"></i></span>

                        

                        <?php } ?>

                    </a>



                        

                    </div>

            </div>



        </div>



        @endforeach

        </ul>



        </div>



        </div>



        <div class="modal-footer" style="text-align:center;">

            <div class="col-md-12">

               

            </div>

        </div>



    </div>



</div>



</div>



<div class="modal fade" id="basicExampleModal2_update" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

   <div class="modal-dialog" role="document" style="width: 650px !important;">

      <div class="modal-content">

         <div class="modal-header">

            <h4 class="modal-title" id="exampleModalLabel" style="display: inline">Update Profession</h4>

            <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">

               <span aria-hidden="true">&times;</span>

            </button>

         </div>

         <form action="" method="post" id="update_method_payment">

            {{csrf_field()}}

            <div class="modal-body" style="padding-bottom: 0;">

               <input type="hidden" id="professionid" name="professionid"  class="form-control" value="" />

               <div class="form-group row">



                    <div class="col-md-12 col-xs-12">



                        <select name="profession_types" id="profession_types" class="form-control">



                            <option value="">-- Select Type --</option>



                            <option value="Firm">Firm</option>



                            <option value="Individual">Individual</option>



                        </select>



                    </div>



                </div>



                <div class="form-group row">



                    <div class="col-md-12 col-xs-12">



                        <input type="text" id="professionname" name="professionname" class="form-control" placeholder="Profession Name"/>



                    </div>



                </div>



                <div class="form-group row">



                    <div class="col-md-12 col-xs-12">



                        <select name="professionperiod" id="professionperiod" class="form-control">



                            <option value="">-- Select Period --</option>



                            <option value="1">Annually</option>



                            <option value="2">Bi Annual</option>



                        </select>



                    </div>



                </div>



            </div>

            <div class="modal-footer" >

               <div class="button-box">

                  <ul>

                     <li>

                        <button type="button" id="" class="addopt2_update btn_new_save" >Save</button>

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

<!-- <div id="renewRecord" class="modal fade" role="dialog">



    <div class="modal-dialog">



        <div class="modal-content">



          <div class="modal-header">



            <button type="button" class="close" data-dismiss="modal">&times;</button>



            <h4 class="modal-title">Renew Record</h4>



        </div>



        <form method="post" class="form-horizontal" enctype="multipart/form-data" action="{{url('fac-Bhavesh-0554/adminprofile/updateformation')}}">



         {{csrf_field()}}



         <div class="modal-body">



           <div class="row">



               <div class="col-md-4">



                   <label class="control-label text-right">Renew For : </label>



               </div>



               <div class="col-md-5">



                <select class="form-control formation_yearbox" id="formation_yearbox" name="formation_yearbox" onChange="getvalYear();">



                    <option value="">Select </option>



                    <option value="1">1 Year</option>



                    <option value="2">2 Year</option>



                    <option value="3">3 Year</option>



                </select>



                <select class="form-control formation_yearbox2" id="formation_yearbox2" name="formation_yearbox2" onChange="getvalYear();"  style="display:none">



                    <option value="">Select </option>



                    <option value="1">1 Year</option>



                    <option value="2">2 Year</option>



                    <option value="3">3 Year</option>



                </select>



                <select class="form-control formation_yearbox3" id="formation_yearbox3" name="formation_yearbox3" onChange="getvalYear();" style="display:none">



                    <option value="">Select </option>



                    <option value="1">1 Year</option>



                    <option value="2">2 Year</option>



                    <option value="3">3 Year</option>



                </select>



            </div>



        </div>



        <div class="row">



           <div class="col-md-4">



               <label class="control-label text-right">Renew Year : </label>



           </div>



           <div class="col-md-5">



            <input type="text" class="form-control" name="formation_yearvalue" id="formation_yearvalue" required readonly/>



        </div>



    </div>



    <div class="row">



       <div class="col-md-4">



           <label class="control-label text-right">Renew Amount : </label>



       </div>



       <div class="col-md-5">



           <input class="form-control" type="textbox" readonly name="formation_amount" id="formation_amount" required>



       </div>



   </div>



   <div class="row">



       <div class="col-md-4">



           <label class="control-label text-right">Paid Amount : </label>



       </div>



       <div class="col-md-5">



           <input class="form-control" type="textbox" name="formation_paid" id="formation_paid" required>



       </div>



   </div>



   <div class="row">



       <div class="col-md-4">



           <label class="control-label text-right">Method of Payment : </label>



       </div>



       <div class="col-md-5">



           <input type="text" class="form-control" name="formation_payment" id="formation_payment" required/>



       </div>



   </div>



   <div class="row">



       <div class="col-md-4"><label class="control-label text-right">Status : </label>



       </div>



       <div class="col-md-5">



           <select class="form-control" name="record_status" required>



            <option value="0">Select</option>



            <option value="Active Owes Curr. Yr. AR">Active Owes Curr. Yr. AR</option>



            <option value="Active Compliance">Active Compliance</option>



            <option value="Active Noncompliance">Active Noncompliance</option>



            <option value="Admin. Dissolved">Admin. Dissolved</option>



            <option value="Dis-Cancel-Termin">Dis-Cancel-Termin</option>



        </select>



    </div>



</div>



<div class="row" style="margin-bottom:10px;">



   <div class="col-md-4"><label class="control-label text-right">Annually Receipt : </label>



   </div>



   <div class="col-md-8">



    <label class="file-upload btn btn-primary">



        <input type="file" class="form-control" name="annualreceipt" id="annualreceipt" required/>



    Browse for file ... </label>



</div>



</div>



<div class="row" style="margin-bottom:10px;">



   <div class="col-md-4"><label class="control-label text-right">Officer : </label>



   </div>



   <div class="col-md-8">



    <label class="file-upload btn btn-primary">



     <input type="file" class="form-control" name="formation_work_officer"  id="formation_work_officer" required/>



 Browse for file ... </label>



</div>



</div>



<div class="row">



   <div class="col-md-4">



       <label class="control-label text-right">Website : </label>



   </div>



   <div class="col-md-5">



       <input class="form-control" type="text" name="formation_website" id="formation_website" required>



   </div>



</div>



<div class="row">



   <div class="col-md-4">



   </div>



   <div class="col-md-2" style=" padding-right:3px;">



       <input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save">



   </div>



   <div class="col-md-2" style="padding-left:3px;">



       <a class="btn_new_cancel" data-dismiss="modal">Cancel</a>



   </div>



</div>



</div>



</form>



<div class="modal-footer">



    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>



</div>



</div>



</div>



</div> -->



<!--Formation Renew Modal End-->



<div id="editCommission" class="modal fade" role="dialog">

                            <div class="modal-dialog" style="max-width: 650px;"">



                                <!-- Modal content-->

                                <div class="modal-content note" style="">

                                <div class="modal-header icon-header">

                                <h4 class="modal-title col-md-12" style="">Edit Professional License Information </h4>                

                                <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>

                            </div>

                            

                        <form action="{{ route('profile.editContactInsurance') }}" method="post" enctype="multipart/form-data">

                                        {{csrf_field()}}

                                   <div class="modal-body" style="width:100%">



                                   <div class="professional_tab professional_profession">

                                   <div class="form-group" >

                                            <div class="" ><label class="col-md-3">State : </label></div>

                                                     <input name="editadmin_id" value="" type="hidden"

                                            placeholder="" id="editadmin_id" class="form-control">

                                             <input name="editlinceinsurcace" value="" type="hidden"

                                            placeholder="" id="editlinceinsurcace" class="form-control">

                                                     <div class="col-md-9"style="margin-bottom:5px;">

                                                        <select name="profession_state" id="editprofession_state" class="form-control-insu" placeholder="State">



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

                                                    <!-- <div class="col-md-4"><a class="btn btn-primary note contact-table" data-toggle="modal" data-target="#addContact" style="margin-right:0px;">Add Agent / Agency</a></div> -->

                                        </div>

                                        <div class="form-group">

                                        <div  ><label class="col-md-3">Type :</label></div>



                                            <?php



                                                $cur_type   = '';



                                                $cur_period = '';



                                                foreach ($admin_professionlist as $cur)



                                                {



                                                    if (isset($cur->name) && isset($per->professional) && $cur->name == $per->professional) {

                                                        $cur_type   = isset($per->professiontype) ? $per->professiontype : '';  

                                                        $cur_period = isset($per->profession_priority) ? $per->profession_priority : '';  

                                                    }



                                                }



                                            ?>

                                            <div class="col-md-9">

                                                <select type="text" class="form-control-insu professiontypefunction" id="editprofessiontype" name="professiontype" required="required">



                                                <option value="">Select</option>



                                                <option value="Firm" @if($cur_type=='Firm') selected @endif>Firm</option>



                                                <option value="Individual" @if($cur_type=='Individual') selected @endif>Individual</option>



                                                </select>

                                            </div>

                                        </div>

                                    </div>



                                   <div class="professional_tab">

                                        <div class="form-group">

                                        <div class="" ><label class="col-md-3">Profession :</label></div>

                                            <div class="col-md-9" style="margin-top:5px;">

                                                <div class="row">

                                                    <div class="col-md-9 col-xs-10" style="">

                                                        <select type="text" class="form-control-insu profession profession_option" name="professional "id="editprofession" required="required">



                                                            <option value="">Select</option>



                                                                <?php



                                                                foreach ($admin_professionlist as $cur)

                                                                {

                                                                    ?>

                                                                    <option value="{{ isset($cur->name) ? $cur->name : '' }}" 

                                                                            @if(isset($per->professional) && isset($cur->name) && $per->professional == $cur->name) selected @endif>

                                                                        {{ isset($cur->name) ? $cur->name : '' }}

                                                                    </option>



                                                                    <?php



                                                                    }



                                                                ?>

                                                            

                                                        </select>



                                                        



                                                    </div>

                                                    <div class="col-md-3 col-xs-2 pm-btn pl-21" style="display:flex;">

                                                        <a href="#" data-toggle="modal" data-target="#ProfessionNameAddModal" class="redius btn btn-primary" style="margin-right: 10px;"><i class="fa fa-plus"></i></a>

                                                        <a href="#" data-toggle="modal" data-target="#ProfessionNameRemoveModal" class="redius btn btn-primary"><i class="fa fa-minus"></i></a>

                                                    </div>

                                                </div>

                                            </div>

                                            <!-- <div class="col-md-9">

                                                <span class="d_flex">

                                                    <select type="text" class="form-control-insu profession profession_option" name="professional "id="editprofession" required="required">



                                                        <option value="">Select</option>



                                                        <?php



                                                        foreach ($admin_professionlist as $cur)

                                                        {

                                                            ?>

                                                            <option value="{{ isset($cur->name) ? $cur->name : '' }}" 

                                                                    @if(isset($per->professional) && isset($cur->name) && $per->professional == $cur->name) selected @endif>

                                                                {{ isset($cur->name) ? $cur->name : '' }}

                                                            </option>



                                                            <?php



                                                            }



                                                            ?>



                                                    </select>



                                                    <a href="#" class="btn btn-primary" style="margin-left:5px;" data-toggle="modal" data-target="#ProfessionNameAddModal"><i class="fa fa-plus v_middle"></i></a>



                                                    &nbsp;<a href="#" class="btn btn-primary" data-toggle="modal" data-target="#ProfessionNameRemoveModal"><i class="fa fa-minus v_middle"></i></a>



                                                </span>

                                            </div>                                                         -->

                                        </div>

                                    </div>



                                        <div class="professional_tab profession_priority">

                                            <div class="form-group">

                                                <div class=""><label class="col-md-3">License Period: </label></div>

                                                <div class="col-md-9" style="margin-top:5px;">

                                                    <select type="text" class="form-control-insu profession_priority" id="editprofession_priority" name="profession_priority" required="required">



                                                        <option value="">Select</option>



                                                        <option value="1" @if($cur_period=='1') selected @endif>Annually</option>



                                                        <option value="2" @if($cur_period=='2') selected @endif>Bi Annual</option>



                                                    </select>



                                                </div>

                                            </div>

                                        </div>



                                         

                                         <!-- <div class="form-group" style="margin-top:5px;">

                                            <div class="col-md-3" ><label>Type of License :</label></div>

                                            <div class="col-md-9" style="margin-top:5px;">

                                                <div class="row">

                                                     <div class="col-md-12" >

                                                          <select type="text" name="profession_license_type" id="editprofession_license_typenew" class="form-control-insu">



                                                                <option value="">Select</option>



                                                                <option value="Agent">Agent</option>



                                                                <option value="Agency">Agency</option>



                                                            </select>

                                                    </div>

                                                </div>

                                                

                                            </div>

                                        </div>



                                         <?php



                                            $Agentname=DB::table('admin_profile_agentandagency')->where('type','Agent')->get();

                                            $Agencyname=DB::table('admin_profile_agentandagency')->where('type','Agency')->get();



                                            ?>



                                         <div class="form-group profess_type_license1"  style="display: none;" >

                                            <div class="col-md-3" ><label>Agent Name:</label></div>

                                            <div class="col-md-9" style="margin-top:5px;">

                                                <div class="row">

                                                     <div class="col-md-12" >

                                                     <select type="text" name="profession_license_typeagentname" id="editcheckdropdowndata" class="form-control-insu profession_license_typeagentname">

                          

                                                            <?php 

                                                            if(!empty($Agentname))

                                                            {

                                                                

                                                            foreach ($Agentname as $key => $valuenamedet)

                                                            {

                                                            ?>

                                                            <option value="{{$valuenamedet->firstname}} {{$valuenamedet->lastname}}">{{$valuenamedet->firstname}} {{$valuenamedet->lastname}}</option>



                                                        <?php } 

                                                            }?>

                                                    

                                                        </select>



                                                    </div>

                                                </div>

                                                

                                            </div>

                                        </div>

                                         <div class="form-group profess_type_license2" style="display: none;">

                                            <div class="col-md-3" ><label>Agency Name :</label></div>

                                            <div class="col-md-9" style="margin-top:5px;">

                                                <div class="row">

                                                     <div class="col-md-12">

                                                        <select type="text" name="profession_license_typeagentnamenew" id="editcheckdropdowndata1" class="form-control-insu profession_license_typeagentname1">

                                                             <?php 

                                                             if(!empty($Agencyname))

                                                             {

                                                            foreach ($Agencyname as $key => $valuenamedetagent)

                                                            {

                                                            ?>

                                                            <option value="{{$valuenamedetagent->legalname}}">{{$valuenamedetagent->legalname}}</option>

                                                             <?php }

                                                             } ?>

                                                        </select>

                                                    </div>

                                                </div>

                                                

                                            </div>

                                        </div> -->

                                         

                                        <div class="form-group" style="margin-top:5px;">

                                            <div class="" ><label class="col-md-3">License # :</label></div>

                                            <div class="col-md-9" style="margin-top:5px;">

                                                <div class="row">

                                                     <div class="col-md-12">

                                                          <input type="text" id="editprofession_license" class="form-control-insu" name="profession_license" placeholder="License" >

                                                    </div>

                                                </div>

                                                

                                            </div>

                                        </div>





                                        <div class="form-group" style="margin-top:5px;">

                                            <div class="" ><label class="col-md-3">Effective Date :</label></div>

                                            <div class="col-md-9" style="margin-top:5px;">

                                                <div class="row">

                                                     <div class="col-md-12">

                                                           <input name="profession_epr_date" placeholder="Effective Date" value="" type="text" id="editprofession_epr_date" class="form-control-insu effective_date1 opendate">

                                                    </div>

                                                </div>

                                                

                                            </div>

                                        </div>

                                        <div class="form-group" style="margin-top:5px;">

                                            <div class="" ><label class="col-md-3">Expire Date :</label></div>

                                            <div class="col-md-9" style="margin-top:5px;">

                                                <div class="row">

                                                     <div class="col-md-12">

                                                          <input name="profession_Expiration_date" placeholder="Expire Date" value="" type="text" id="editprofession_Expiration_date" class="form-control-insu effective_date1 opendate">

                                                    </div>

                                                </div>

                                                

                                            </div>

                                        </div>

                                        <div class="form-group" style="margin-top:5px;">

                                            <div class="" ><label class="col-md-3">Note :</label></div>

                                            <div class="col-md-9" style="margin-top:5px;">

                                                <div class="row">

                                                     <div class="col-md-12">

                                                          <input name="profession_note" placeholder="Note" value="" type="text" id="editprofession_note" class="form-control-insu">

                                                    </div>

                                                </div>

                                                

                                            </div>

                                        </div>

                                        <!-- <div class="form-group" style="margin-top:5px;">

                                            <div class="col-md-3" ><label>License Copy :</label></div>

                                            <div class="col-md-9" style="margin-top:5px;">

                                                <div class="row">

                                                     <div class="col-md-12">

                                                          <input name="licensecopy" placeholder="license copy" value="" type="file"  class="form-control-insu">

                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                        </div> -->



                                        <div class="form-group" style="margin-top:5px;">

                                            <div class=""><label class="col-md-3">License Copy : </label></div>

                                            <div class="col-md-4" style="display:none">

                                                <a data-toggle="modal" num="Annual Receipt" class="btn btn-info btn3d Certificate-btn btn3d btn-info

                                                    Certificate-btn openBtnadminlic2 Pro-btn" id="license_copy2">Licence Copy : </a>

                                            </div>

                                            <div class="col-md-8 license_copy" style="width: 30% !important;margin-top: 5px;">

                                                <label class="upload-box licensecopy2">

                                                    <!-- <input name="licensecopy" id="licensecopy" placeholder="license copy" value="" type="file" style="display:none;" class="form-control-insu"> -->

                                                    Browse for file ... </label>

                                                <input type="hidden" name="license_copy" id="license_copy" />

                                            </div>

                                                <span id="fileLabel2"></span>

                                            <span id="fileLabellic"></span>

                                            <div class="col-md-5" style="margin-top: 5px;">

                                                <div class="editlic checkLeft">

                                                    <input type="checkbox" id="editlic" name="lic">

                                                    <label for="editlic" style="margin-bottom: 0;margin-left: 35px;margin-top: 0;">

                                                        Record On File

                                                    </label>

                                                    <span id="fileLabelreceipt"></span>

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

                                        </div>



                                        

                                            <div class="col-xs-12" style="margin-top:10px;">

                                                <div class="btn-box">

                                                    <ul>

                                                        <li><input type="submit" class="btn_new_save" id="editbtn_professional_addsavedata1" name="submit" value="Save"></li>

                                                        <li><a data-dismiss="modal" class="btn_new_cancel" > Cancel</a></li>

                                                    </ul>

                                                </div>

                                            </div>

                                        

                                   </div>

                        </form>

                        </div>

                    </div>

                </div>





    <div id="editAdminBanking" class="modal fade" role="dialog">



        <div class="modal-dialog" style="max-width: 600px;" >







            <!-- Modal content-->



            <div class="modal-content note">



                <div class="modal-header">                  

                    <h4 class="modal-title"> Edit Banking Information</h4>

                    <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>

                </div>



                <form action="" method="post">



                    {{csrf_field()}}



                    <div class="modal-body">



                        <input name="editbankingid" value="" type="hidden" placeholder="" id="editbankingid" class="form-control">



                        <input name="edit_admin_id" value="" type="hidden" placeholder="" id="edit_admin_id" class="form-control">



                        <div class="form-group">

                            <input type="hidden" id="bank_id" name="bank_id">



                            <label class="control-label col-md-4 col-xs-12">Bank Name :</label>

                            <div class="col-md-7 col-xs-11">

                                <select class="form-control" id="edit_bank_name" name="edit_bank_name">



                                    <option value="">Select</option>



                                    @foreach($bankmaster as $bkmaster)



                                        <option value="{{$bkmaster->bankname}}">{{$bkmaster->bankname}}</option>



                                    @endforeach



                                </select>

                                

                            </div>

                            <a href="{{url ('/live/Ganesh-Admin/bank/create') }}" title="Add Bank" target="_blank">

                                    <img src="{{ s3_private_url('insuranceCompanylogo/Conv.png') }}" style="height:20px;">

                                </a>

                        </div>



                        <div class="form-group">

                            <label class="control-label col-md-4 col-xs-12">Account Nick Name :</label>

                            <div class="col-md-7 col-xs-11">

                                <input name="edit_nick_name" value=""  type="text" id="edit_nick_name" class="form-control">

                            </div>

                        </div>



                        <div class="form-group">

                            <label class="control-label col-md-4 col-xs-12">Last 4 digit of A/C # :</label>

                            <div class="col-md-7 col-xs-11">

                                <input type="text" class="form-control fourdigit" id="edit_fourdigit" maxlength="4" name="edit_fourdigit" value="" onkeypress="return isNumberKey(event)">

                            </div>

                        </div>



                        <div class="form-group" >

                            <label class="control-label col-md-4 col-xs-12">Open Date :</label>

                            <div class="col-md-7 col-xs-11">

                                <input type="text" class="form-control opendate date_Picker" id="edit_opendate" name="edit_opendate" value="">

                            </div>

                        </div>



                        <div class="form-group">

                            <label class="control-label col-md-4 col-xs-12">Check Stubs : <span class="star-required"></span></label>

                            <div class="col-md-7 col-xs-11">

                                <select class="form-control" id="edit_stubs" name="edit_stubs">



                                    <option value="">Select</option>



                                    <option value="St. With Check Image">St. With Check Image</option>



                                    <option value="Counter Check">Counter Check</option>



                                </select>                            

                            </div>

                        </div>



                        <div class="form-group">

                            <label class="control-label col-md-4 col-xs-12">Statement  :<span class="star-required"></span></label>

                            <div class="col-md-7 col-xs-11">

                                <select class="form-control" id="edit_statement" name="edit_statement">



                                    <option value="">Select</option>



                                    <option value="E-Statement">E-Statement</option>



                                    <option value="Paper-Statement">Paper-Statement</option>



                                    <option value="FSC get Online">FSC get Online</option>



                                </select>

                            </div>

                        </div>

                        

                        <div class="form-group" >



                            <label class="control-label col-md-4 col-xs-12">Status : <span class="star-required"></span></label>

                            <div class="col-md-7 col-xs-11">

                                <select class="form-control" id="edit_bankstatus" name="edit_bankstatus">

                                    <option value="">Select</option>

                                    <option value="Active">Active</option>

                                    <option value="Close">Close</option>

                                </select>

                            </div>

                        </div>



                                                            



                        <div class="form-group closes" id="edit_closeDate" style=" display: none" >

                            <label class="control-label col-md-4 col-xs-12">Close Date : </label>

                            <div class="col-md-7 col-xs-11">

                                <input type="text" class="form-control closedate date_Picker" id="edit_closedate" name="edit_closedate" value="">

                            </div>

                        </div>



                        <div class="form-group">

                            <label class="control-label col-md-4 col-xs-12">Note :</label>

                            <div class="col-md-7 col-xs-11">

                                <input name="edit_banking_notes" value=""  type="text" id="edit_banking_notes1" class="form-control">

                            </div>

                        </div>



                        <!-- <div class="col-md-12" id="edit_closeNote" style="display: none;">



                            <div class="form-group">



                                 <div class="col-md-4" ><label>Note : </label></div>



                                <div class="col-md-6" >



                                    <input name="edit_banking_notes1" value=""  type="text" id="edit_banking_notes1" class="form-control">



                                </div> 



                            </div>



                        </div> -->

                        <div class="form-tab-button" style="margin-top: 12px;margin-left: 10px;">

                            <div class="col-xs-12">

                                <div class="btn-box">

                                    <ul>

                                        <li><input type="button" class="btn_new_save" id="primaryEditBanking" name="submit" value="Save" ></li>

                                        <li><a data-dismiss="modal" class="btn_new_cancel" > Cancel </a></li>

                                    </ul>                                                                  

                                </div>

                            </div>                      

                        </div>

                    </div>

                </form>

            </div>

        </div>        

    </div>



    <!-- end banking information -->



    



    <!-- credit-card Information -->



    <div id="adminCreditCard" class="modal fade" role="dialog">



        <div class="modal-dialog" style="max-width: 600px;">







            <!-- Modal content-->



            <div class="modal-content note" >



                <div class="modal-header">



                    <h4 class="modal-title"> Add Credit Card Information</h4>

                    

                    <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>



                </div>



                <form action="{{ route('addCreditCard') }}" method="post" id="licence_info_forms">



                    {{csrf_field()}}



                    <div class="modal-body">



                            <input name="admin_id[]" value="0" type="hidden" placeholder="" id="bankingid" class="form-control">



                            <!-- <div class="form-group">

                                <label class="control-label col-md-4 col-xs-12">Type of C/C : <span class="star-required"></span></label>

                                <div class="col-md-7 col-xs-11">

                                    <select class="form-control card1" id="card_bank_name" name="card_bank_name" onchange="setIssuerName(this);" required="required">

                                        <option value="">Select</option>

                                        <option value="American Express">American Express</option>

                                        <option value="Discover">Discover</option>

                                        <option value="Master Card">Master Card</option>

                                        <option value="Other">Other</option>

                                        <option value="Visa">Visa</option>

                                    </select>

                                </div>

                                <div class="col-xs-1 purchase_estimate_date-asteriskcard_bank_name error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>



                            </div>



                            <div class="form-group">



                                <label class="control-label col-md-4 col-xs-12">C/C Issuer name : <span class="star-required"></span></label>

                                 <div class="col-md-7 col-xs-11" id="issuer_container">

                                    /* <input name="card_nick_name" type="text" id="card_nick_name" class="form-control card2" required> */

                                     <input type="text" class="form-control card_nick_name_input issuer" id="card_nick_name" name="card_nick_name" value="">

                                        <select class="form-control card_nick_name_select asteriskcard_nick_name issuer1" name="card_nick_name1" id="card_nick_name">

                                            <option value="">Select</option>

                                            @foreach($bankmaster as $bkmaster)

                                            <option value="{{$bkmaster->bankname}}">{{$bkmaster->bankname}}</option>

                                            @endforeach

                                        </select>

                                </div>

                                    <div class="col-xs-1 purchase_estimate_date-asteriskcard_nick_name error" 

                                    style="color:red;padding:0; display:flex; align-items:center; gap:4px;">

                                    <i class="fa fa-asterisk"></i>

                                    <a href="https://domyinsurance.com/live/Ganesh-Admin/bank/create" 

                                    title="Add Bank">

                                    <img src="{{ s3_private_url('insuranceCompanylogo/Conv.png') }}" style="height: 20px;">

                                    </a>

                                </div>

                            </div> -->



                            <div class="form-group">

                                <label class="control-label col-md-4 col-xs-12">

                                    Type of C/C : <span class="star-required"></span>

                                </label>

                                <div class="col-md-7 col-xs-11">

                                    <select class="form-control card1" id="card_bank_name" 

                                            name="card_bank_name" onchange="setIssuerNames(this);" required="required">

                                        <option value="">Select</option>

                                        <option value="American Express">American Express</option>

                                        <option value="Discover">Discover</option>

                                        <option value="Master Card">Master Card</option>

                                        <option value="Other">Other</option>

                                        <option value="Visa">Visa</option>

                                    </select>

                                </div>

                                <div class="col-xs-1 purchase_estimate_date-asteriskcard_bank_name error" 

                                    style="color:red;padding: 0px;">

                                    <i class="fa fa-asterisk"></i>

                                </div>

                            </div>



                            <div class="form-group">

                                <label class="control-label col-md-4 col-xs-12">

                                    C/C Issuer name : <span class="star-required"></span>

                                </label>

                                <div class="col-md-7 col-xs-11" id="issuer_container">

                                    <input type="text" class="form-control card_nick_name_input issuer" 

                                        id="card_nick_name_input" name="card_nick_name" value="">

                                    <select class="form-control card_nick_name_select nick_name issuer1" 

                                            name="card_nick_name" id="card_nick_name_select" style="display:none;">

                                        <option value="">Select</option>

                                        @foreach($bankmaster as $bkmaster)

                                            <option value="{{$bkmaster->bankname}}">{{$bkmaster->bankname}}</option>

                                        @endforeach

                                    </select>

                                </div>

                                <div class="col-xs-1 purchase_estimate_date-asteriskcard_nick_name error" 

                                    style="color:red;padding:0; display:flex; align-items:center; gap:4px;">

                                    <i class="fa fa-asterisk"></i>

                                    <a href="{{url('/Ganesh-Admin/bank/create')}}" 

                                    title="Add Bank" targrt="_blank">

                                    <img src="{{ s3_private_url('insuranceCompanylogo/Conv.png') }}" 

                                            style="height: 20px;">

                                    </a>

                                </div>

                            </div>



                            <div class="form-group" >



                                <label class="control-label col-md-4 col-xs-12">Last 4 digit of A/C # : <span class="star-required"></span></label>

                                <div class="col-md-7 col-xs-11">

                                    <input type="text" class="form-control card_fourdigit card3" id="card_fourdigit" maxlength="4" name="card_fourdigit" value="" onkeypress="return isNumberKey(event)" required="required">

                                </div>



                                <div class="col-xs-1 purchase_estimate_date-asteriskcard_fourdigit error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                            </div>



                            <div class="form-group" >



                                <label class="control-label col-md-4 col-xs-12">Statement : <span class="star-required"></span></label>

                                <div class="col-md-7 col-xs-11">

                                    <select class="form-control card4" id="card_statement" name="card_statement" required="required">



                                        <option value="">Select</option>



                                        <option value="E-Statement">E-Statement</option>



                                        <option value="Paper-Statement">Paper-Statement</option>



                                        <option value="FSC get Online">FSC get Online</option>



                                    </select>

                                </div>

                                <div class="col-xs-1 purchase_estimate_date-asteriskcard_statement error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                            </div>



                            <div class="form-group" id="cardOpenNote">



                                <label class="control-label col-md-4 col-xs-12">Note :</label>



                                <div class="col-md-7 col-xs-11">

                                    <input name="card_notes" value=""  type="text" id="card_notes" class="form-control">



                                </div>

                            </div>



                            <div class="form-group">

                                <label class="control-label col-md-4 col-xs-12">Open Date : </label>

                                <div class="col-md-7 col-xs-11">

                                    <input type="text" class="form-control card_opendate date_Picker opendate" id="card_opendate" name="card_opendate" value="">

                                    <!-- <div class="col-lg-1 purchase_estimate_date-asteriskopendate1 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->

                                </div>

                            </div>

                            <div class="form-group" >

                                <label class="control-label col-md-4 col-xs-12">Status :<span class="star-required"></span></label>

                                <div class="col-md-7 col-xs-11">

                                    <select class="form-control card5" id="card_bankstatus" name="card_bankstatus" required>

                                        <option value="">Select</option>

                                        <option value="Active">Active</option>

                                        <option value="Close">Close</option>

                                    </select>

                                </div>

                                <div class="col-xs-1 purchase_estimate_date-asteriskcard_bankstatus error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                            </div>



                            <div class="form-group">

                                <label class="control-label col-md-4 col-xs-12">Close Date :</label>

                                <div class="col-md-7 col-xs-11">

                                    <input type="text" class="form-control card_closedate date_Picker" id="card_closedate" name="card_closedate" value="">

                                </div>

                            </div>                       



                            <div class="form-tab-button" style="margin-top: 12px;margin-left: 10px;">

                                <div class="col-xs-12 ">

                                    <div class="btn-box">

                                        <ul>

                                            <li><input type="submit" class="btn_new_save" id="primaryAddCreditCards" name="submit" value="Save" ></li>

                                            <li><a data-dismiss="modal" class="btn_new_cancel" > Cancel </a></li>

                                        </ul>

                                    </div>

                                </div>

                            </div>



                    </div>



                </form>



            </div>



        </div>          



    </div>







    <div id="editAdminCreditCard" class="modal fade" role="dialog">



        <div class="modal-dialog" style="max-width: 600px;">



            <!-- Modal content-->



            <div class="modal-content note" >



                <div class="modal-header">                   

                    <h4 class="modal-title"> Edit Credit Card Information</h4>

                    <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>                   

                </div>



                <form method="post">



                    {{csrf_field()}}



                    <div class="modal-body" >



                        <input name="editcreditcardid" value="" type="hidden" placeholder="" id="editcreditcardid" class="form-control">



                        <input name="edit_card_admin_id" value="" type="hidden" placeholder="" id="edit_card_admin_id" class="form-control">



                        <!-- <div class="form-group">

                            <label class="control-label col-md-4 col-xs-12">Type of CC : <span class="star-required"></span></label>

                            <div class="col-md-7 col-xs-11">

                                <select class="form-control" id="edit_card_bank_name" name="edit_card_bank_name" onchange="setIssuerNames(this);">

                                    <option>Select</option>

                                    <option value="American Express">American Express</option>

                                    <option value="Discover">Discover</option>

                                    <option value="Master Card">Master Card</option>

                                    <option value="Other">Other</option>

                                    <option value="Visa">Visa</option>

                                </select>                            

                            </div>

                        </div>



                        <div class="form-group">

                            <label class="control-label col-md-4 col-xs-12">CC Issuer name : <span class="star-required"></span></label>

                            <div class="col-md-7 col-xs-11">

                                <input name="edit_card_nick_name" value=""  type="text" id="edit_card_nick_name" class="form-control">

                            </div>

                        </div> -->



                        <div class="form-group">

                            <label class="control-label col-md-4 col-xs-12">

                                Type of C/C : <span class="star-required"></span>

                            </label>

                            <div class="col-md-7 col-xs-11">

                                <select class="form-control" id="edit_card_bank_name" 

                                        name="edit_card_bank_name" 

                                        onchange="setIssuerNamess(this);" required>

                                    <option value="">Select</option>

                                    <option value="American Express">American Express</option>

                                    <option value="Discover">Discover</option>

                                    <option value="Master Card">Master Card</option>

                                    <option value="Other">Other</option>

                                    <option value="Visa">Visa</option>

                                </select>

                            </div>

                        </div>



                        <!-- Issuer name -->

                        <div class="form-group">

                            <label class="control-label col-md-4 col-xs-12">

                                C/C Issuer name : <span class="star-required"></span>

                            </label>

                            <div class="col-md-7 col-xs-11" id="edit_issuer_container">

                                <!-- text input (default) -->

                                <input name="edit_card_nick_name" value=""  

                                    type="text" 

                                    id="edit_card_nick_name" 

                                    class="form-control edit_card_nick_name_input">



                                <!-- dropdown (hidden initially) -->

                                <select class="form-control edit_card_nick_name_select" 

                                        name="edit_card_nick_name1" 

                                        id="edit_card_nick_name1" style="display:none;">

                                    <option value="">Select</option>

                                    @foreach($bankmaster as $bkmaster)

                                        <option value="{{$bkmaster->bankname}}">{{$bkmaster->bankname}}</option>

                                    @endforeach

                                </select>

                            </div>

                            <a href="{{ url('/Ganesh-Admin/bank/create')}}"

                                    title="Add Bank"  id="addBankIcon" target="_blank">

                                    <img src="{{ s3_private_url('insuranceCompanylogo/Conv.png') }}" style="height: 20px;">

                                </a>

                        </div>

                        

                        <div class="form-group" >

                            <label class="control-label col-md-4 col-xs-12">Last 4 digit of A/C # : <span class="star-required"></span></label>                            

                            <div class="col-md-7 col-xs-11">

                                <input type="text" class="form-control card_fourdigit" id="edit_card_fourdigit" maxlength="4" name="edit_card_fourdigit" value="" onkeypress="return isNumberKey(event)">

                            </div>                            

                        </div>



                        <div class="form-group" >



                            <label class="control-label col-md-4 col-xs-12">Statement : <span class="star-required"></span></label>

                            <div class="col-md-7 col-xs-11">

                                <select class="form-control" id="edit_card_statement" name="edit_card_statement">

    

                                    <option value="">Select</option>

    

                                    <option value="E-Statement">E-Statement</option>

    

                                    <option value="Paper-Statement">Paper-Statement</option>

    

                                    <option value="FSC get Online">FSC get Online</option>

    

                                </select>

                            </div>

                        </div>



                        <div class="form-group">

                            <label class="control-label col-md-4 col-xs-12">Note :</label>

                            <div class="col-md-7 col-xs-11">

                                <input name="edit_card_notes" value=""  type="text" id="edit_card_notes" class="form-control">

                            </div>

                        </div>



                        <div class="form-group">



                            <label class="control-label col-md-4 col-xs-12">Open Date : </label>

                            <div class="col-md-7 col-xs-11">

                                <input type="text" class="form-control card_opendate date_Picker opendate" id="edit_card_opendate" name="edit_card_opendate" value="">

                            </div>

                        </div>



                        <div class="form-group" >

                            <label class="control-label col-md-4 col-xs-12">Status : <span class="star-required"></span></label>

                            <div class="col-md-7 col-xs-11">

                                <select class="form-control" id="edit_card_bankstatus" name="edit_card_bankstatus">

    

                                    <option value="">Select</option>

    

                                    <option value="Active">Active</option>

    

                                    <option value="Close">Close</option>

    

                                </select>

                            </div>                               

                        </div>



                        <div class="form-group"  id="card_closedate">

                            <label class="control-label col-md-4 col-xs-12">Close Date : </label>

                            <div class="col-md-7 col-xs-11">

                                <input type="text" class="form-control card_closedate date_Picker" id="edit_card_closedate" name="edit_card_closedate" value="">

                            </div>                          

                        </div>

                        <div class="form-tab-button" style="margin-top: 12px;margin-left: 10px;">

                            <div class="col-xs-12">                          

                                <div class="btn-box">

                                    <ul>

                                        <li><input type="button" class="btn_new_save" id="primaryEditCreditCard" name="submit" value="Save" ></li>

                                        <li><a data-dismiss="modal" class="btn_new_cancel"> Cancel </a></li>

                                    </ul>                                   

                                </div>                          

                            </div>                          

                        </div>

                        <!-- <div class="form-tab-button">



                            <div class="col-md-7 col-md-offset-3">



                                <div class="row" style="margin-left:67px;">



                                    <div class="col-md-3">



                                        



                                    </div>



                                    <div class="col-md-3">



                                        



                                    </div>



                                </div>



                            </div>



                        </div> -->



                    </div>



                </form>



            </div>



        </div>          



    </div>



    <!-- end credit-card information -->



        <div id="editAdminloan" class="modal fade" role="dialog">



            <div class="modal-dialog" style="max-width:600px;">

                <!-- Modal loan content-->



                <div class="modal-content note">



                    <div class="modal-header">

                        <h4 class="modal-title"> Edit Loan Information</h4>

                        <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>

                    </div>



                    <form method="post">



                        {{csrf_field()}}



                        <div class="modal-body">



                            <input name="editloanid" value="" type="hidden" placeholder="" id="editloanid" class="form-control">



                            <input name="edit_loan_admin_id" value="" type="hidden" placeholder="" id="edit_loan_admin_id" class="form-control">



                            <div class="form-group">

                                <label class="control-label col-md-4 col-xs-12">Type of Loan / Note : <span class="star-required"></span></label>

                                <div class="col-md-7 col-xs-11">

                                    <select class="form-control" id="edit_types_of_loan" name="edit_types_of_loan" onchange="setIssuerNameloanEdit(this)">



                                        <option value="">Select</option>



                                        <option value="Business Loan">Business Loan</option>



                                        <option value="Property Loan">Property Loan</option>



                                        <option value="Personal Loan">Personal Loan</option>



                                        <option value="Seller Note">Seller Note</option>



                                    </select>

                                </div>

                            </div>



                            <div class="form-group">

                                <label class="control-label col-md-4 col-xs-12">Issuer By :</label>

                                <div class="col-md-7 col-xs-11" id="edit_issuer_containers">

                                    <!-- Text input for other loan types -->

                                    <input name="edit_loan_nick_name" value="" type="text" id="edit_loan_nick_name" class="form-control edit_loan_nick_name_input">



                                    <!-- Dropdown for Business/Property Loans -->

                                    <select class="form-control edit_loan_nick_name_select" id="edit_loan_nick_name_select" name="edit_loan_nick_name_select" style="display:none;">

                                        <option value="">Select</option>

                                        @foreach($bankmaster as $bkmaster)

                                            <option value="{{ $bkmaster->bankname }}">{{ $bkmaster->bankname }}</option>

                                        @endforeach

                                    </select>

                                </div>

                            </div>



                            <div class="form-group" >

                                <label class="control-label col-md-4 col-xs-12">Last 4 digit of A/C # : <span class="star-required loan_issuer_required"></span></label>

                                <div class="col-md-7 col-xs-11">

                                    <input type="text" class="form-control card_fourdigit" id="edit_loan_fourdigit" maxlength="4" name="edit_loan_fourdigit" value="" onkeypress="return isNumberKey(event)">

                                </div>

                            </div>



                            <div class="form-group" >



                                <label class="control-label col-md-4 col-xs-12">Statement : </label>

                                <div class="col-md-7 col-xs-11">

                                    <select class="form-control" id="edit_loan_statement" name="edit_loan_statement">



                                        <option value="">Select</option>



                                        <option value="E-Statement">E-Statement</option>



                                        <option value="Paper-Statement">Paper-Statement</option>



                                        <option value="FSC get Online">FSC get Online</option>



                                        <option value="N/A">N/A</option>



                                    </select>

                                </div>



                            </div>



                            <div class="form-group">

                                <label class="control-label col-md-4 col-xs-12">Open Date : </label>

                                <div class="col-md-7 col-xs-11">

                                    <input type="text" class="form-control card_opendate date_Picker opendate" id="edit_loan_opendate" name="edit_loan_opendate" value="">

                                </div>

                            </div>



                            <div class="form-group" id="card_closedate">

                                <label class="control-label col-md-4 col-xs-12">Close Date : </label>

                                <div class="col-md-7 col-xs-11">

                                    <input type="text" class="form-control card_closedate date_Picker" id="edit_loan_closedate" name="edit_loan_closedate" value="">

                                </div>

                            </div>



                            <div class="form-group">

                                <label class="control-label col-md-4 col-xs-12">Note :</label>

                                <div class="col-md-7 col-xs-11">

                                    <input name="edit_loan_notes" value=""  type="text" id="edit_loan_notes" class="form-control">

                                </div>

                            </div>



                            <div class="form-group" >

                                <label class="control-label col-md-4 col-xs-12">Status : <span class="star-required"></span></label>

                                <div class="col-md-7 col-xs-11">

                                    <select class="form-control" id="edit_loan_status" name="edit_loan_status">



                                        <option value="">Select</option>



                                        <option value="Active">Active</option>



                                        <option value="Close">Close</option>



                                    </select>

                                </div>

                            </div>



                                <div class="form-tab-button" style="margin-top: 12px;margin-left: 10px;">

                                    <div class="col-md-12">

                                        <div class="btn-box">

                                            <ul>

                                                <li><input type="button" class="btn_new_save" id="primaryEditLoan" name="submit" value="Save"></li>

                                                <li><a data-dismiss="modal" class="btn_new_cancel"> Cancel </a></li>

                                            </ul>                                         

                                        </div>

                                    </div>

                                </div>



                            <!-- <div class="form-tab-button">



                                <div class="col-md-7 col-md-offset-3">



                                    <div class="row" style="margin-left:67px;">



                                        <div class="col-md-3">



                                            



                                        </div>



                                        <div class="col-md-3">



                                            



                                        </div>



                                    </div>



                                </div>



                            </div> -->



                        </div>



                    </form>



                </div>



            </div>          



        </div>



<!-- end loan information -->



    



    <!-- loan Information -->



    <div id="adminLoan" class="modal fade" role="dialog">



        <div class="modal-dialog" style="max-width: 600px;">

            <!-- Modal content-->

            <div class="modal-content note" >

                <div class="modal-header">                    

                    <h4 class="modal-title"> Add Loan Information</h4>

                    <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>

                </div>



                <form action="{{ route('addLoan') }}" method="post" id="loan_info_form">

                    {{csrf_field()}}

                    <div class="modal-body">

                        <input name="loanid[]" value="0" type="hidden" placeholder="" id="loanid" class="form-control">

                      

                            <div class="form-group">

                                <label class="control-label col-md-4 col-xs-12">Type of Loan / Note : <span class="star-required"></span></label>

                                <div class="col-md-7 col-xs-11  ">

                                    <select class="form-control loan1" id="types_of_loan" name="types_of_loan" onchange="setIssuerNameloan(this)" required>

    

                                        <option value="">Select</option>

    

                                        <option value="Business Loan">Business Loan</option>

    

                                        <option value="Property Loan">Property Loan</option>

    

                                        <option value="Personal Loan">Personal Loan</option>

    

                                        <option value="Seller Note">Seller Note</option>

    

                                    </select>

                                </div>

                                <div class="col-xs-1 purchase_estimate_date-asterisktypes_of_loan error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                            </div>

                     

                            <div class="form-group" id="issuer_containers">

                                <label class="control-label col-md-4 col-xs-12">Issuer By : <span class="star-required loan_issuer_required"></span></label>

                                <div class="col-md-7 col-xs-11 ">

                                    <input name="loan_nick_name" value="" type="text" id="loan_nick_name" class="form-control loan2 loan_nick_name_input" required>



                                    <select class="form-control loan_nick_name_selects" id="loan_nick_name_select" name="loan_nick_name_select" style="display:none;">

                                        <option value="">Select</option>

                                        @foreach($bankmaster as $bkmaster)

                                            <option value="{{ $bkmaster->bankname }}">{{ $bkmaster->bankname }}</option>

                                        @endforeach

                                    </select>

                                </div>

                                <div class="col-xs-1 purchase_estimate_date-asteriskloan_nick_name_select error" 

                                    style="color:red;padding:0; display:flex; align-items:center; gap:4px;">

                                    <i class="fa fa-asterisk"></i>

                                    <a href="{{url('/Ganesh-Admin/bank/create')}}" 

                                    title="Add Bank" targrt="_blank">

                                    <img src="{{ s3_private_url('insuranceCompanylogo/Conv.png') }}" 

                                        style="height: 20px;">

                                    </a>

                                </div>

                            </div> 

                            

                            <div class="form-group">

                                <label class="control-label col-md-4 col-xs-12">Last 4 digit of A/C # : <span class="star-required loan_issuer_required"></span></label>

                                <div class="col-md-7 col-xs-11 ">

                                    <input type="text" class="form-control loan_fourdigit loan3" id="loan_fourdigit" maxlength="4" name="loan_fourdigit" value="" onkeypress="return isNumberKey(event)">

                                </div>

                            </div>

                            <div class="form-group">



                                <label class="control-label col-md-4 col-xs-12">Statement : </label>

                                <div class="col-md-7 col-xs-11 ">

                                    <select class="form-control loan4" id="loan_statement" name="loan_statement" required>

        

                                        <option value="">Select</option>

        

                                        <option value="E-Statement">E-Statement</option>

        

                                        <option value="Paper-Statement">Paper-Statement</option>

        

                                        <option value="FSC get Online">FSC get Online</option>

        

                                        <option value="N/A">N/A</option>

        

                                    </select>

                                </div>

                                <div class="col-xs-1 purchase_estimate_date-asteriskloan_statement error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                            </div>

                       

                            <div class="form-group">

                                <label class="control-label col-md-4 col-xs-12">Open Date : </label>

                                <div class="col-md-7 col-xs-11 ">

                                    <input type="text" class="form-control opendate" id="loan_opendate" name="loan_opendate" value="">

                                </div>        

                            </div>                   



                            <div class="form-group" id="loanCloseDate">                       

                                <label class="control-label col-md-4 col-xs-12">Close Date : </label>

                                <div class="col-md-7 col-xs-11 ">

                                    <input type="text" class="form-control loan_closedate date_Picker" id="loan_closedate" name="loan_closedate" value="">

                                </div>   

                            </div>

                            <div class="form-group" id="loanOpenNote">                            

                                <label class="control-label col-md-4 col-xs-12">Note :</label>

                                <div class="col-md-7 col-xs-11  ">

                                    <input name="loan_notes" value=""  type="text" id="loan_notes" class="form-control">

                                </div>                                

                            </div>                       

                            <div class="form-group">

                                <label class="control-label col-md-4 col-xs-12">Status : <span class="star-required"></span></label>

                                <div class="col-md-7 col-xs-11 ">

                                    <select class="form-control loan5" id="loan_status" name="loan_status" required>

        

                                        <option value="">Select</option>

        

                                        <option value="Active">Active</option>

        

                                        <option value="Close">Close</option>

        

                                    </select>

                                </div>

                                <div class="col-xs-1 purchase_estimate_date-asteriskloan_status error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                            </div>



                            <div class="form-tab-button" style="margin-top: 12px;margin-left: 10px;">

                                <div class="col-xs-12">

                                    <div class="btn-box">

                                        <ul style="margin-bottom: 0;">

                                            <li> <input type="submit" class="btn_new_save" id="primaryAddLoan" name="submit" value="Save" ></li>

                                            <li><a data-dismiss="modal" class="btn_new_cancel">cancel</a></li>

                                        </ul>

                                    </div>



                                </div>



                            </div>



                    </div>



                </form>



            </div>



        </div>          



    </div>



    <!-- end loan information -->







<script>

$(document).ready(function(){

$('#licence_info_forms').validate({



rules: {



},



messages: {



    card_bank_name: "This field is Required",



    card_nick_name: "This field is Required",



    card_fourdigit: "This field is Required",



    card_bankstatus: "This field is Required",



    card_statement: "This field is Required",



    

},

submitHandler: function (form) {

    form.submit();

}



});

});



    </script> 

    

<script>

$(document).ready(function(){

$('#bankdetail_form').validate({



            rules: {



            },



            messages: {



                bank_name: "This field is Required",



                nick_name: "This field is Required",



                fourdigit: "This field is Required",



                opendate: "This field is Required",



                stubs: "This field is Required",



                statement: "This field is Required",



                bankstatus: "This field is Required",

                

            },

            submitHandler: function (form) {

                form.submit();

            }



        });



    });    

   </script>    

<script>



    $('#ChangeTab li a').on('click',function() {



        var redirect_tab = $(this).attr('href');



        var avoid = '#';



        redirect_tab = redirect_tab.replace(avoid,'');



        $('#redirect_tab').val(redirect_tab);



    });



var url = document.location.toString();



if (url.match('#')) {



   $('.nav-tabs a[href="#' + url.split('#')[1] + '"]').tab('show');



}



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



$( document ).ready(function() {



    $('input').on('keyup',function() {



      var input = $(this).val();



      var name = $(this).attr('name');



      



      if(input)



      {



         $(this).parent().parent().find('.Req_S').hide();



      }



      else



      {



         $(this).parent().parent().find('.Req_S').show();



      }



   });



   $('input').on('change',function() {



      var input = $(this).val();



      var name = $(this).attr('name');



      



      if(input)



      {



         $(this).parent().parent().find('.Req_S').hide();



      }



      else



      {



         $(this).parent().parent().find('.Req_S').show();



      }



   });



   $('textarea').on('keyup',function() {



      var input = $(this).val();



      if(input)



      {



         $(this).parent().parent().find('.Req_S').hide();



      }



      else



      {



         $(this).parent().parent().find('.Req_S').show();



      }



   });



   $('select').on('change',function() {



      var input = $(this).val();



      var name = $(this).attr('name');



      if(input)



      {



         $(this).parent().parent().find('.Req_S').hide();



      }



      else



      {



         $(this).parent().parent().find('.Req_S').show();



      }



   });



   $('#sos_certi_one').change(function() {



    var file = $('#sos_certi_one')[0].files[0].name;



    $(this).parent().find('.file_name').text(file);



    });



    $('#sos_certi_two').change(function() {



    var file = $('#sos_certi_two')[0].files[0].name;



    $(this).parent().find('.file_name').text(file);



    });



$(".agent_position_select").trigger('change');



});

</script>



<script>

$(document).ready(function(){

$('.addce_'+x+'').change(function () 



        {



          var prof=$('#professional'+x+'').val();



          var thiss = $('.addce_'+x+'').val();



          if(thiss == 'Individual')



          {



              $('.hidece_'+x+'').show();



          }



          else if(thiss == 'Firm')



          {



              $('.hidece_'+x+'').hide();



          }



          if(thiss == 'Individual' && prof == 'CPA')



          {



              $('#profession_priority2'+x+'').show();



              $('#profession_priority'+x+'').hide();



          }



          else



          {



              $('#profession_priority2'+x+'').hide();



              $('#profession_priority'+x+'').show();



          }



      });

    });

    </script>



</script> 

   



    <script>



        $("#company_telphone").mask("(999) 999-9999");

        

        $("#company_telphone2").mask("(999) 999-9999");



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



    </script>







    <script>



        function addday(n) {







        if (n.value == '30') {



        var tt = 30;



        } else if (n.value == '90') {



        var tt = 90;



        } else if (n.value == '120') {



        var tt = 120;



        }







        var t = new Date();



        //var n = $("#resetdays").val(); 



        //alert(offset);



        t.setDate(t.getDate() + tt);



        var month = "0" + (t.getMonth() + 1);



        var date = "0" + t.getDate();



        const monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];



        const d = new Date();



        month = month.slice( - 2);



        date = date.slice( - 2);



        //var date = date +"/"+month+"/"+t.getFullYear();



        var date = monthNames[t.getMonth()] + "/" + date + "/" + t.getFullYear();



        //alert(date);



        //show value to input box



        $("#reset_date").val(date);



        }



        ;



    </script>







    <script>



        $(function () {



        $("#due_date2").datepicker();



        });



    </script>



    <script>



        //var date = $('#company_tel_ext').val();



        $('#company_tel_type').on('change', function () {







        if (this.value == 'Office')



        {



        //alert('gg');



        document.getElementById('company_tel_ext').removeAttribute('readonly');



        $('#company_tel_ext').val();



        }else

        {



        document.getElementById('company_tel_ext').readOnly = true;



        $('#company_tel_ext').val('');



        }



        })



        $('#company_tel_type2').on('change', function () {

        if (this.value == 'Office')

        {



        //alert('gg');



        document.getElementById('company_tel_ext2').removeAttribute('readonly');



        $('#company_tel_ext2').val();



        }else

        {



        document.getElementById('company_tel_ext2').readOnly = true;



        $('#company_tel_ext2').val('');



        }



        })



    </script>







    <script>



                $('#telephone_type').on('change', function () {



        if (this.value == 'Office')



        {



        //alert('gg');



        document.getElementById('telephone_ext').removeAttribute('readonly');



        $('#telephone_ext').val();



        } else



        {



        document.getElementById('telephone_ext').readOnly = true;



        $('#telephone_ext').val('');



        }



        })



    </script>



    <script>



                $('#telephone2_type').on('change', function () {



        if (this.value == 'Office')



        {



        //alert('gg');



        document.getElementById('telephone2_ext').removeAttribute('readonly');



        $('#telephone2_ext').val();



        } else



        {



        document.getElementById('telephone2_ext').readOnly = true;



        $('#telephone2_ext').val('');



        }



        })



    </script>





          

    <script type="text/javascript" src="{{ asset('admincss/js/passwordst.js') }}"></script>



    <script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-validator/0.4.5/js/bootstrapvalidator.min.js"></script>







   



































    <script>



        /*$('#state_of_formation').on('change', function() {



         //  alert( this.value ); // or $(this).val()



         if(this.value == "") {



         $('#legal_name1').show();



         $('#legal_name').hide();



         } else {



         $('#legal_name1').hide();



         $('#legal_name').show();



         }



         });*/



    </script>



    <script>



        /* $(document).ready(function(){



         $(document).on('change','.state_of_formation', function()



         {



         var id = $(this).val();



        

             $.get('{{ url('/getcontrol') }}?id=' + num, function (data) {



         $('#contact_number1').empty();



         $.each(data, function(index, subcatobj)



         {



         $('#contact_number1').val(subcatobj.controlname);



         })



         



         });



         



         });



         });*/











    </script>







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



        function FillBilling(f)



        {



        var vv1 = $("#agent_nametype").val();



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



        f.nametype2.value = f.nametype.value;   



        f.agent_fname2.value = f.agent_fname.value;



        f.agent_mname2.value = f.agent_mname.value;



        f.agent_lname2.value = f.agent_lname.value;



        f.agent_fname1.value = f.agent_fname.value;



        f.agent_mname1.value = f.agent_mname.value;



        f.agent_lname1.value = f.agent_lname.value;



          $('#agent_fname1').attr('readonly',true);

            $('#agent_mname1').attr('readonly',true);

              $('#agent_lname1').attr('readonly',true);



        if (vv3 == 'Agent' || k3 == 'Agent')



        {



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



        $("#agent_position").append("<option value=''>Position</option><option  @if(empty($agent->agent_position)) Selected @else disabled  @endif @if(empty($sec->agent_position)) @else  disabled @endif value='Agent'>Agent</option><option value='CEO' @if(empty($ceo->agent_position)) @else  disabled @endif  @if(empty($sec->agent_position)) @else  disabled @endif>CEO</option><option value='CFO' @if(empty($cfo->agent_position)) @else   disabled @endif  @if(empty($sec->agent_position)) @else  disabled @endif>CFO</option><option value='Secretary' @if(empty($sece->agent_position)) @else  disabled @endif  @if(empty($sec->agent_position)) @else  disabled @endif>Secretary</option><option value='Sec' @if(empty($sec->agent_position)) @else  disabled @endif @if((empty($sece->agent_position) && empty($cfo->agent_position) && empty($ceo->agent_position))) @else disabled @endif>CEO / CFO / Sec / Agent.</option><option value='Member' @if(empty($sece->agent_position)) @else  disabled @endif  @if(empty($sec->agent_position)) @else  disabled @endif>Member</option><option value='Shareholder' @if(empty($sece->agent_position)) @else  disabled @endif  @if(empty($sec->agent_position)) @else  disabled @endif>Shareholder</option>");



        //$('.input_fields_wrap_1').css('background', '#438bd6').css('padding', '10px 0 1px 0').css('height', '75px');



        }



        } else



        { //alert(f.agent_fname1.value);



        f.nametype2.value = '';



        f.agent_fname2.value = '';



        f.agent_mname2.value = '';



        f.agent_lname2.value = '';





        f.agent_fname1.value = '';



        f.agent_mname1.value = '';



        f.agent_lname1.value = '';



        $('#agent_fname1').removeAttr('readonly');

        $('#agent_mname1').removeAttr('readonly');

        $('#agent_lname1').removeAttr('readonly');



        if (vv3 == 'Agent' || k3 == 'Agent')



        {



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



        $("#agent_position").append("<option value=''>Position</option><option value='Agent'  @if(empty($agent->agent_position))  @else disabled   @endif @if(empty($sec->agent_position)) @else  disabled @endif>Agent</option><option value='CEO' @if(empty($sec->agent_position))  @else disabled @endif @if(empty($ceo->agent_position))  @else disabled   @endif >CEO</option><option value='CFO' @if(empty($sec->agent_position))  @else disabled @endif @if(empty($cfo->agent_position))  @else disabled   @endif>CFO</option><option value='Secretary' @if(empty($secetary->agent_position))  @else disabled   @endif @if(empty($sec->agent_position))  @else disabled @endif>Secretary</option><option @if(empty($sec->agent_position))  @else disabled @endif value='Sec'   @if((empty($sece->agent_position) && empty($cfo->agent_position) && empty($ceo->agent_position))) @else disabled @endif>CEO / CFO / Sec / Agent.</option><option value='Member' @if(empty($secetary->agent_position))  @else disabled   @endif @if(empty($sec->agent_position))  @else disabled @endif>Member</option><option value='Shareholder' @if(empty($secetary->agent_position))  @else disabled   @endif @if(empty($sec->agent_position))  @else disabled @endif>Shareholder</option>");



        $('.input_fields_wrap_1').css('background', 'transparent').css('padding', '0');



        }



        }



    </script>



<script>



        function FillFax(f)



        {

           

        if (f.samecontactaddress.checked == true) {



            var company_address1 = $('#company_address1').val();

            var company_address2 = $('#company_address2').val();

            var company_city = $('#company_city').val();

            var company_zip = $('#company_zip').val();

            var company_state = $('#company_state').val();



            $('#address').val(company_address1);

            $('#address22').val(company_address2);

            $('#city').val(company_city);

            $('#zip').val(company_zip);

            $('#state').val(company_state);



            



            $('#address').attr('readonly',true);



            $('#address22').attr('readonly',true);



            $('#city').attr('readonly',true);



        $('#zip').attr('readonly',true);



        $('#state').attr('readonly',true);



        $('#state').css('appearance', null);



            // f.email.value = f.company_email.value;



        } else



        {



            f.address.value = '';

            f.address22.value = '';



            f.city.value = '';



             f.zip.value = '';



             f.state.value = '';



            $('#address').removeAttr('readonly');



            $('#address22').removeAttr('readonly');



            $('#city').removeAttr('readonly',true);



             $('#zip').removeAttr('readonly',true);



             $('#state').removeAttr('readonly',true);

             $('#state').removeAttr('style');



             $('#state').css('appearance', '');



           



            // f.email.value = '';



        }



        }



    </script>



    <script>



        function FillPhical(f)



        {



        if (f.billingphical.checked == true) {



        f.physical_1.value = f.company_address1.value;



        f.physical_2.value = f.company_address2.value;



        f.physical_city.value = f.company_city.value;



        f.physical_zip.value = f.company_zip.value;



        f.physical_state.value = f.company_state.value;



        $('#physical_1').attr('readonly',true);



        $('#physical_2').attr('readonly',true);



        $('#physical_city').attr('readonly',true);



        $('#physical_zip').attr('readonly',true);



        $('#physical_state').attr('readonly',true);



        $('#physical_state').css('appearance', 'none');





        } else



        {



        f.physical_1.value = '';



        f.physical_2.value = '';



        f.physical_city.value = '';



        f.physical_zip.value = '';



        f.physical_state.value = '';



        $('#physical_1').removeAttr('readonly');



        $('#physical_2').removeAttr('readonly');



        $('#physical_city').removeAttr('readonly');



        $('#physical_zip').removeAttr('readonly');



        $('#physical_state').removeAttr('readonly');



        $('#physical_state').css('appearance', '');



        $('#physical_state').removeAttr('style');







        }



        }



    </script>

 <script>



function Fillcity(f)



{



if (f.billingcity.checked == true) {





f.city.value = f.company_city.value;



f.zip.value = f.company_zip.value;



f.state.value = f.company_state.value;



$('#city').attr('readonly',true);



$('#zip').attr('readonly',true);



$('#state').attr('readonly',true);



} else



{







f.city.value = '';



f.zip.value = '';



f.state.value = '';



$('#city').removeAttr('readonly');



$('#zip').removeAttr('readonly');



$('#state').removeAttr('readonly');



$('#physical_state').removeAttr('style');







}



}



</script>

<script>



function Filltelephone(f)

{



if (f.sametelephone.checked == true) {



var company_telphone = $('#company_telphone').val();

var company_tel_type = $('#company_tel_type').val();

var company_tel_ext = $('#company_tel_ext').val();

var company_telphone2 = $('#company_telphone2').val();

var company_tel_type2 = $('#company_tel_type2').val();

var company_tel_ext2 = $('#company_tel_ext2').val();



$('#telephone').val(company_telphone);

$('#telephone_type').val(company_tel_type);

$('#telephone_ext').val(company_tel_ext);

$('#telephone2').val(company_telphone2);



$('#telephone2_type').val(company_tel_type2);

$('#telephone2_ext').val(company_tel_ext2);





//f.fax.value = f.company_fax.value;





$('#telephone').attr('readonly',true);



$('#telephone_type').attr('readonly',true);



$('#telephone_type').css('appearance', 'none');



$('#telephone_ext').attr('readonly',true);



$('#telephone2').attr('readonly',true);



$('#telephone2_type').attr('readonly',true);



$('#telephone2_type').css('appearance', 'none');



$('#telephone2_ext').attr('readonly',true);



}else{





f.telephone.value = '';



f.telephone_type.value = '';



f.telephone_ext.value = '';



f.telephone2.value = '';



f.telephone2_type.value = '';



f.telephone2_ext.value = '';



$('#telephone').removeAttr('readonly');



$('#telephone_type').removeAttr('readonly');



$('#telephone_type').removeAttr('style');



$('#telephone_type').css('appearance', '');



$('#telephone_ext').removeAttr('readonly');



$('#telephone2').removeAttr('readonly');



$('#telephone2_type').removeAttr('readonly');



$('#telephone2_type').css('appearance', '');



$('#telephone2_type').removeAttr('style');



$('#telephone2_ext').removeAttr('readonly');



}



}



function FillFax123(f)



{



if (f.samefax.checked == true) {



var company_fax = $('#company_fax').val();

$('#fax').val(company_fax);



$('#fax').attr('readonly',true);



} else



{

f.fax.value = '';

$('#fax').removeAttr('readonly');

$('#fax').removeAttr('style');



}



}



</script>



<script>



function Fillemail(f)



{



if (f.samecontactemail.checked == true) {





var company_email = $('#company_email').val();



$('#email').attr('readonly',true);

$('#email').val(company_email);







} else



{







f.email.value = '';



;



$('#email').removeAttr('readonly');







$('#physical_state').removeAttr('style');







}



}



</script>

    











    <script>



        $(function () {



            $("#date_of_formation").datepicker({



                autoclose: true,



                endDate: new Date(),



                format: 'mm/dd/yyyy',



            }).on('changeDate', function (selected) {



                console.log(selected);



                console.log($('#date_of_formation').datepicker('getDate'));



                // var minDate = new Date(selected.date.valueOf());



                var minDate = $('#date_of_formation').datepicker('getDate');



                var todayDate = new Date();



                // $('.effective_date').datepicker('setStartDate', minDate);



                $('.effective_date').datepicker('setStartDate', minDate);



                $('.effective_date').datepicker('setEndDate', todayDate);



            });



            $('#date_of_formation').datepicker().trigger('changeDate');



            $(".effective_date").datepicker({



                autoclose: true,



                endDate: new Date(),



                format: 'mm/dd/yyyy',



            });



        });



    </script>







    <script>



        $(document).ready(function () {







        //remove fields group



        $("body").on("click", ".remove", function () {



        $(this).parents(".input_fields_wrap").remove();



        });



        });



    </script>







<script>



        



         //$(".effective_date").datepicker();



        var room = {{count($admin_shareholder)}};



function education_fields() {



 



    room++;



    var objTo = document.getElementById('education_fields')



    //console.log(objTo);



    var llcfiled='<?php echo Auth::user()->corporation; ?>';





    var divtest = document.createElement("div");



        divtest.setAttribute('class', 'form-group removeclass'+room);

if(llcfiled=='LLC')

{

     divtest.innerHTML = "<div class='share_tabs'>"+



                "<div class='share_tab share_firstn'>"+



                    "<input type='text' class='form-control-insu' name='agent["+room+"][fname1]' placeholder='First Name' required>"+



                "</div>"+



                "<div class='share_tab share_m'>"+



                    "<input type='text' class='form-control-insu' name='agent["+room+"][mname1]' placeholder='M'>"+



                "</div>"+



                "<div class='share_tab share_lastn'>"+



                    "<input type='text' class='form-control-insu' name='agent["+room+"][lname1]' placeholder='Last Name' required>"+



                "</div>"+



                "<div class='share_tab share_position'>"+



                    "<select name='agent["+room+"][position]' id='' class='form-control-insu agent_position_select' required>"+



                        "<option value=''>Select Position</option>"+



                        "<option value='Agent'>Agent</option>"+



                        "<option value='CEO'>CEO</option>"+



                        "<option value='CFO'>CFO</option>"+



                        "<option value='Secretary'>Secretary</option>"+



                        "<option value='Sec'>CEO / CFO / Sec / Agent .</option>"+



                        "<option value='Member'>Member</option>"+



                    "</select>"+



                "</div>"+



                "<div class='share_tab share_persentage'>"+



                    "<span class='input-symbol-percent'>"+



                        "<input class='form-control-insu numeric1' name='agent["+room+"][per]' placeholder='' max='100' type='number' style='text-align: right;font-size: 16px !important;' required>"+



                    "</span>"+



                "</div>"+



                "<div class='share_tab share_date'>"+



                    "<input type='text' class='effective_date form-control' name='agent["+room+"][effective_date]' placeholder='Effective Date'>"+



                "</div>"+



                "<div class='share_remove'>"+



                    "<input name='agent["+room+"][conid] value='0' type='hidden' placeholder='' id='conid' class='textonly form-control' />"+



                    "<button class='btn btn-danger' type='button' onclick='remove_education_fields("+ room +");'>Remove </button>"+



                "</div>"+



                "</div>";

}else{

     divtest.innerHTML = "<div class='share_tabs'>"+



                "<div class='share_tab share_firstn'>"+



                    "<input type='text' class='form-control-insu' name='agent["+room+"][fname1]' placeholder='First Name' required>"+



                "</div>"+



                "<div class='share_tab share_m'>"+



                    "<input type='text' class='form-control-insu' name='agent["+room+"][mname1]' placeholder='M'>"+



                "</div>"+



                "<div class='share_tab share_lastn'>"+



                    "<input type='text' class='form-control-insu' name='agent["+room+"][lname1]' placeholder='Last Name' required>"+



                "</div>"+



                "<div class='share_tab share_position'>"+



                    "<select name='agent["+room+"][position]' id='' class='form-control-insu agent_position_select' required>"+



                        "<option value=''>Select Position</option>"+



                        "<option value='Agent'>Agent</option>"+



                        "<option value='CEO'>CEO</option>"+



                        "<option value='CFO'>CFO</option>"+



                        "<option value='Secretary'>Secretary</option>"+



                        "<option value='Sec'>CEO / CFO / Sec / Agent .</option>"+



                        "<option value='Shareholder'>Shareholder</option>"+



                    "</select>"+



                "</div>"+



                "<div class='share_tab share_persentage'>"+



                    "<span class='input-symbol-percent'>"+



                        "<input class='form-control-insu numeric1' name='agent["+room+"][per]' placeholder='' max='100' type='number' style='text-align: right;font-size: 16px !important;' required>"+



                    "</span>"+



                "</div>"+



                "<div class='share_tab share_date'>"+



                    "<input type='text' class='effective_date form-control' name='agent["+room+"][effective_date]' placeholder='Effective Date'>"+



                "</div>"+



                "<div class='share_remove'>"+



                    "<input name='agent["+room+"][conid] value='0' type='hidden' placeholder='' id='conid' class='textonly form-control' />"+



                    "<button class='btn btn-danger' type='button' onclick='remove_education_fields("+ room +");'>Remove </button>"+



                "</div>"+



                "</div>";

}

   



        var rdiv = 'removeclass'+room;



        //var rdiv1 = 'Schoolname'+room;



    



    objTo.appendChild(divtest)



    $('#date_of_formation').datepicker().trigger('changeDate');



        $(".effective_date").datepicker({



                autoclose: true,



                endDate: new Date(),



                format: 'mm/dd/yyyy',



            });



        $(".agent_position_select").trigger('change');



}



   function remove_education_fields(rid) {



           $('.removeclass'+rid).remove();



           $(".agent_position_select").trigger('change');



   }



  



   



 </script>











     <script>



        function showDiv(elem) {



        if (elem.value == 'S Corporation ( Form-1120S)') {







        $('#due_date').val('March 15th <?php echo date('Y'); ?>');



        } else if (elem.value == 'C Corporation ( Form-1120)') { //alert();



        $('#due_date').val('March 15th <?php echo date('Y'); ?>');



        } else



        {



        document.getElementById('hidden_div').style.display = "block";



        }



        }



    </script> 




    <script>



        $(document).on("change", "#company_state", function () {



        $var = $(this).val();



        $('#state_of_formation').val($var);



        $('#fedral_state').val($var);



        //$('#contact_number1').val($var); 







        });



    </script>



{{-- 
<div style="position: relative; width: 220px; display: flex; flex-direction: column; align-items: center;">

    @if(!empty(Auth::user()->sos_certi_one))
        <a href="{{ s3_private_url('internal/adminupload/' . Auth::user()->sos_certi_one, 10) }}"
           target="_blank"
           style="text-decoration: none; display: block; width: 100%;">

            <label num="sos_certi_one"
                   class="llc-certi btn btn-primary btn-block"
                   style="display: block; width: 100%; text-align: center; background: #103b68 !important; color: white !important; border: 3px solid #103b68 !important; border-radius: 5px !important; margin: 0 !important; cursor: pointer;">
                Certificate Of Organization
            </label>

            <span style="display: block; text-align: center; margin-top: 5px; overflow-wrap: anywhere;">
                {{ Auth::user()->sos_certi_one }}
            </span>
        </a>
    @else
        <label num="sos_certi_one"
               class="llc-certi btn btn-primary btn-block"
               style="display: block; width: 100%; text-align: center; background: #103b68 !important; color: white !important; border: 3px solid #103b68 !important; border-radius: 5px !important; margin: 0 !important; cursor: pointer;">
            Certificate Of Organization
        </label>
    @endif

</div> --}}



    <div  id="myModalpdfview" class="modal fade" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">



        <div class="modal-dialog" role="document">



            <div class="modal-content" style="width:100% !important">



                <div class="modal-header">



                    <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>



                    <h4 class="modal-title" id="myModalLabel"><span class="col1"></span></h4>



                </div>



                <div class="modal-body">



                    <div id="viewmodel"></div>



                </div>



                <div class="modal-footer">       



                </div>



            </div>



        </div>



    </div>  











    <div  id="myModal2" class="modal fade" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">



        <div class="modal-dialog" role="document">



            <div class="modal-content">



                <div class="modal-header">



                    <h4 class="modal-title" id="myModalLabel"><span class="col2"></span></h4>

                    

                    <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>



                </div>



                <div class="modal-body">



                    <h2>No File Uploaded</h2>







                </div>



                <div class="modal-footer">











                </div>



            </div>



        </div>



    </div>







   <script>

    $(document).ready(function () {



        // 1. Fixed: Auth User Certificates (Directly using Blade to generate S3 URL)

        $(".openCertiModel").on('click', function () {

            var num = $(this).attr("num"); 

            var certi_url = '';



            // Injecting S3 Signed URLs directly into JS

            if(num == 'sos_certi_one') {

                certi_url = "{!! !empty(Auth::user()->sos_certi_one) ? s3_private_url('internal/adminupload/' . Auth::user()->sos_certi_one, 10) : '' !!}";

            }

            if(num == 'sos_certi_two') {

                certi_url = "{!! !empty(Auth::user()->sos_certi_two) ? s3_private_url('internal/adminupload/' . Auth::user()->sos_certi_two, 10) : '' !!}";

            }



            $('.col1').html('SOS Certificate');

            $('#myModalpdfview').modal({show:true});

            

            console.log("S3 URL:", certi_url);



            $("#myModal > .modal-dialog > .modal-content > .modal-body").css({"width":'100%',"height":'500px'});

            $("#myModal > .modal-dialog").css({"width":'100%',"height":'500px'});



            // Embed S3 URL in the modal

            $('#viewmodel').html('<embed src="' + certi_url + '" width="100%" height="900px">');

        });





        // 2. Fixed: Dynamic AJAX Button (openBtn)

        $('.openBtn').on('click', function() {

            var num = $(this).attr("num"); 

            

            $.get('{{ url('/getimage') }}?id=' + num, function(data) {

                if (data == "") {

                    if (num === 'SOS Certificate') {

                        $('.col2').html('Certificate of Corporation');

                    } else if (num === 'SOS-AOI') {

                        $('.col2').html('Articles of Incorporation');

                    } else if (num === 'ARTICLES OF ORGANIZATION') {

                        $('.col2').html('Articles of Organization');

                    } else if (num === 'CERTIFICATE OF ORGANIZATION') {

                        $('.col2').html('Certificate of Organization');

                    } else {

                        if(num == '3') {

                            $('.col2').html('Business License');

                        } else {

                            $('.col2').html('SOS Certificate');

                        }

                    }

                    $('#myModal2').modal({show:true});

                } else {

                    $.each(data, function(index, subcatobj) {

                        if (num === subcatobj.upload_name) {

                            if (subcatobj.upload_name === 'SOS Certificate') {

                                $('.col1').html('Certificate of Corporation');

                            } else if (subcatobj.upload_name === 'SOS-AOI') {

                                $('.col1').html('Articles of Incorporation');

                            } else if (subcatobj.upload_name === 'CERTIFICATE OF ORGANIZATION') {

                                $('.col1').html('Certificate of Organization');

                            } else if (subcatobj.upload_name === 'ARTICLES OF ORGANIZATION') {

                                $('.col1').html('Articles of Organization');

                            } else {

                                $('.col1').html('License');

                            }

                            $('#myModal').modal({show:true});



                            // Constructing S3 URL for dynamic data

                            var s3_base_url = "https://{{ config('filesystems.disks.s3.bucket') }}.s3.amazonaws.com/internal/adminupload/";

                            var dynamic_s3_url = s3_base_url + subcatobj.upload;

                            

                            $('#viewmodel').html('<embed src="' + dynamic_s3_url + '" width="100%" height="300px">');

                        }

                    });

                }

            });

        });



    });

</script>







    <script type="text/javascript">



        $(function () {



        $("#type_form3").change(function () {



        var selectedText = $('#fedral_state_1').val() //$(this).find("#fedral_state_1").text();



                //alert(selectedText);



                var selectedValue = $(this).val();



    if(selectedValue =='County')

   {

     $('#business_license2county').val('');

    var val= $('#physical_county_no').val();



    var val1= $('#physical_county').val();



    $('#business_license1').show();

      $('#business_license1').val('');

    $('#business_license1').val(val);

    



    $('#business_license2county').val(val1); 



    $('.city_county_no').show();



    $('#business_license2').hide();



    $('#business_license3').hide();



    $('#business_license5').empty();



    $('#business_license5').show();



    $('#business_license4').hide();



    



    







    $('#business_license5').append('<input type="text" name="business_license2" id="business_license2" value="{{ Auth::user()->physical_county }}" class="form-control" readonly>'); 



    $("#county-change").show();



    $("#county-change1").show();



    $("#city-change").hide();



    $("#city-change1").hide();



}



else if(selectedValue =='City')



{



 $('#business_license4').empty();



 var val1 = $('#physical_zip').val();



 var val2 = $('#physical_city').val();



 $('#business_license2').val(val2); 



 $('#business_license2').hide();



 $('#business_license5').hide();

 $('#business_license2county').hide();

    $('#business_license3show').hide();



 $('#business_license4').show();



 $('.city_county_no').hide();



 $('#business_license4').append('<input type="text" name="business_license2" value="{{ Auth::user()->physical_city }}" class="form-control" readonly>'); 



 $("#county-change").hide();



 $("#county-change1").hide();



 $("#city-change").show();



}



else



{



var val3= $('#physical_county_no').val();



var val4= $('#physical_county').val();



$('#business_license1').show();



$('#business_license1').val(val3);



$('#business_license2').val(val4); 



$('.city_county_no').show();



$('#business_license2').hide();



$('#business_license3').hide();



$('#business_license5').empty();



$('#business_license5').show();



$('#business_license4').hide();



$('#business_license5').append('<input type="text" name="business_license2" id="business_license2" value="{{ Auth::user()->physical_county }}" class="form-control" readonly>'); 



$("#county-change").show();



$("#county-change1").show();



$("#city-change").hide();



$("#city-change1").hide();



}   



});



});



    </script>



    <script>



        $(document).ready(function () {



        $(document).on('change', '#type_form3', function ()



        {



        var selectedCountry = $('#company_state').val();



        var physical_county = $('#physical_county').val();



        var physical_city = $('#physical_city').val(); //alert(physical_city);



        // alert(selectedCountry);



        var id = $(this).val();



        

        $.get('{{ url('/getcount') }}?id=' + id + '&state=' + selectedCountry, function(data)

 

        {



        $('#business_license2').empty();



        $('#business_license2').append('<option value="">Select</option>');



        if (physical_city)



        {



        $('#business_license3').val(physical_city);



        $('#business_license2').hide();



        $('#business_license3').show();



        }







        $.each(data, function (index, subcatobj)



        {







        if (subcatobj.county == physical_county)



        {



        $('#business_license3').hide();



        $('#business_license2').show();



        $('#business_license2').append('<option value="' + physical_county + '" selected>' + physical_county + '</option>');



        } else



        {



        $('#business_license2').append('<option value="' + subcatobj.county + '">' + subcatobj.county + '</option>');



        }











        })







        }



        );



        });



        });



    </script>







    <script>



        $(document).ready(function () {



        $(document).on('change', '#physical_county', function ()



        {



        var selectedCountry = $("#fedral_state option:selected").val(); //alert(selectedCountry);



        var id = $(this).val(); // alert(id);



        

           $.get('{{ url('/getcountycod') }}?id=' + id, function(data)

 

        {



        $('#physical_county_no').empty();



        $.each(data, function (index, subcatobj)



        {



        $('#physical_county_no').val(subcatobj.countycode);



        })







        }



        );



        });



        });



    </script>



<div id="myModal007" class="modal fade" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" nnnnnnnnnn>



    <div class="modal-dialog" role="document">



        <div class="modal-content">



            <div class="modal-header">



                

                <h4 class="modal-title" id="myModalLabel"><span class="pull-left">{{ Auth::user()->company_name}}</span><span style="margin-left:20px;" class="pull-left">View License</span></h4>

                

                <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>

            </div>



            <div class="modal-body">



                <div id="viewmodel007"></div>



            </div>



            <div class="modal-footer"></div>



        </div>



    </div>



</div>



    <script>



        $(document).ready(function () {



        $(document).on('change', '#business_license', function ()



        {



        //console.log('htm');



        var id = $(this).val();



       

      $.get('{{ url('/getcountycod') }}?id=' + id, function(data)

 

        {



        $('#business_license1').empty();



        $.each(data, function (index, subcatobj)



        {



        $('#business_license1').val(subcatobj.countycode);



        })







        }



        );



        });



        });



    </script>







    <script type="text/javascript">







        $(document).ready(function () {



        $(".effective_date1").datepicker({



        autoclose: true,



                orientation: "top"



        });



        var maxField = 10; //Input fields increment limitation



        var addButton = $('.add_button'); //Add button selector



        var wrapper = $('.profess_tabs_main'); //Input field wrapper



        var fieldHTML = '<div class="profess_tabs"><div class="profess_tab profess_state"><label>State :</label> <?php



$arrs = array();



foreach ($admin_professional as $per) {



    $arrs[] = $per->professional;



}



?> <select name="profession_state[]" id="profession_state" class="form-control-insu" placeholder="State"><option value="GA">GA</option><option value="AK">AK</option><option value="AS">AS</option><option value="AZ">AZ</option><option value="AR">AR</option><option value="CA">CA</option><option value="CO">CO</option><option value="CT">CT</option><option value="DE">DE</option><option value="DC">DC</option><option value="FM">FM</option><option value="FL">FL</option><option value="GA">GA</option><option value="GU">GU</option><option value="HI">HI</option><option value="ID">ID</option><option value="IL">IL</option><option value="IN">IN</option><option value="IA">IA</option><option value="KS">KS</option><option value="KY">KY</option><option value="LA">LA</option><option value="ME">ME</option><option value="MH">MH</option><option value="MD">MD</option><option value="MA">MA</option><option value="MI">MI</option><option value="MN">MN</option><option value="MS">MS</option><option value="MO">MO</option><option value="MT">MT</option><option value="NE">NE</option><option value="NV">NV</option><option value="NH">NH</option><option value="NJ">NJ</option><option value="NM">NM</option><option value="NY">NY</option><option value="NC">NC</option><option value="ND">ND</option><option value="MP">MP</option><option value="OH">OH</option><option value="OK">OK</option><option value="OR">OR</option><option value="PW">PW</option><option value="PA">PA</option><option value="PR">PR</option><option value="RI">RI</option><option value="SC">SC</option><option value="SD">SD</option><option value="TN">TN</option><option value="TX">TX</option><option value="UT">UT</option><option value="VT">VT</option><option value="VI">VI</option><option value="VA">VA</option><option value="WA">WA</option><option value="WV">WV</option><option value="WI">WI</option><option value="WY">WY</option></select></div><label>Type : <span class="star-required">*</span></label><select class="form-control-insu addce_'+x+' professiontype'+x+'" id="professiontype" name="professiontype[]" required="required"><option value="">Select</option><option value="Firm">Firm</option><option value="Individual">Individual</option></select></div><div class="profess_tab profess_profession"><label> Profession :</label><select type="text" class="form-control-insu" id="profession" name="professional"><option value="">Select</option><option value="Life" <?php if (in_array('Life', $arrs)) { ?>disabled="disabled" <?php } ?>>Life</option><option value="Health" <?php if (in_array('Health', $arrs)) { ?>disabled="disabled" <?php } ?>>Health</option><option value="Life & Health" <?php if (in_array('Life & Health', $arrs)) { ?>disabled="disabled" <?php } ?>>Life & Health</option><option value="Property & Casualty" <?php if (in_array('Property & Casualty', $arrs)) { ?>disabled="disabled" <?php } ?>>Property & Casualty</option></select></div><div class="profess_tab profess_type_license"><label>Type of License :</label><select type="text" name="profession_license_type[]" id="" class="form-control-insu"><option value="">Select</option><option value="Agent">Agent</option><option value="Agency">Agency</option></select></div><div class="profess_tab profess_license"><label>License # :</label><input type="text" id="profession_license" class="form-control-insu" name="profession_license[]" placeholder="License" ></div><div class="profess_tab profess_due_date"><label>Effective Date :</label><input name="profession_epr_date[]" placeholder="Effective Date" value="" type="text" id="profession_epr_date" class="form-control-insu effective_date1"></div><div class="profess_tab profess_due_date"><label>Expiration Date :</label><input name="profession_Expiration_date[]" placeholder="Expiration Date" value="" type="text" id="profession_Expiration_date" class="form-control-insu effective_date1"></div><div class="profess_remove"><a href="javascript:void(0);" id="remove_button_pro" class="btn_new btn-remove btn_professional btn_professional_remove"><i class="fa fa-minus" aria-hidden="true"></i></a></div><div class="profess_tab profess_notes"><label>Notes :</label><input name="profession_note[]" placeholder="Note" value="" type="text" id="profession_note" class="form-control-insu"><input name="profession_id[]" placeholder="Expire Date" value="" type="hidden" id="" class="form-control-insu"></div><div class="profess_tab profess_type_license"></div><div class="profess_view_license"><a style="display:block; width:100%;" num="{{ Auth::user()->pro_id}}" class="btn_new btn-view-license">View License</a></div><div class="profess_renew"><a style="display:block; width:100%;" href="javascript:void(0);" class="btn_new btn-renew">Renew Now</a></div></div>'; //New input field html 



        var x = 1; //Initial field counter is 1



        $(addButton).click(function () { //Once add button is clicked



        if (x < maxField) { //Check maximum number of input fields



        x++; //Increment field counter



        $(wrapper).append(fieldHTML); // Add field html



        }



        });



        $(wrapper).on('click', '#add_button_pro', function (e) { //Once remove button is clicked



        e.preventDefault();



        $(wrapper).append(fieldHTML); //Remove field html



        x++;



        $(".effective_date1").datepicker({



        autoclose: true,



                orientation: "top"



        });



        });



        $(wrapper).on('click', '#remove_button_pro', function (e) { //Once remove button is clicked



        e.preventDefault();



        $(this).parent().parent('.profess_tabs').remove(); //Remove field html



        x--; //Decrement field counter



        });



        });



    </script>



        

<?php

if ($admin_professional != '') {

    ?>

        @foreach($admin_professional as $ak1)

        @if($ak1->professional==NULL)

        @else 

        <div id="myModalm99_{{$ak1->id}}" class="modal fade">

            <div class="modal-dialog">

                <div class="modal-content">

                    <div class="modal-header">

                        <!-- Close button to dismiss the modal -->

                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>

                        <h4 class="modal-title">Confirmation</h4>

                    </div>

                    <div class="modal-body" style="text-align: center;">

                        <p>Do you want to delete this record?</p>

                    </div>

                    <div class="modal-footer" style="text-align: center;">

                        <!-- Link to delete the record -->

                        <a href="{{ route('admind1.admindelete1', $ak1->id) }}" class="btn_new_cancel" style="padding:0px !important;width:78px !important;height:26px !important;border-radius:7px !important;margin-left: 250px;">Delete</a>

                        <!-- Button to close the modal -->

                        <button type="button" class="btn_new_cancel" style="padding:0px !important;width:78px !important;height:26px !important;border-radius:7px !important;margin-left: 250px;" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">Close</span></button>

                    </div>

                </div>

            </div>

        </div>

        @endif

        @endforeach

    <?php

}

?>





    <?php



    if ($admin_shareholder != '') {



        ?>



        @foreach($admin_shareholder as $ak)



        @if($ak->agent_fname1==NULL)



        @else 



        <div id="myModalk_{{$ak->id}}" class="modal fade">







            <div class="modal-dialog">







                <div class="modal-content">







                    <div class="modal-header">







                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>







                        <h4 class="modal-title">Confirmation</h4>







                    </div>







                    <div class="modal-body">







                        <p>Do you want to delete this record ?</p>















                    </div>







                    <div class="modal-footer" style="text-align: center;">



                        <a href="{{ route('admind.admindelete',$ak->id) }}" class="btn btn-danger">Delete</a>



                        <button type="button" class="btn btn-default" data-dismiss="modal" style="background-color:rgb(35 170 210 / 92%)">Close</button>















                    </div>







                </div>







            </div>







        </div>







        @endif



        @endforeach



        <?php



    }

    



    ?>

    

    <?php



    if ($allowed_agentagancy != '') {



        ?>



        @foreach($allowed_agentagancy as $bankdataaaa)



        @if($bankdataaaa->id==NULL)



        @else 



        <div id="myModalkagent_{{$bankdataaaa->id}}" class="modal fade">







            <div class="modal-dialog">







                <div class="modal-content">







                    <div class="modal-header">







                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>







                        <h4 class="modal-title">Confirmation</h4>







                    </div>







                    <div class="modal-body">







                        <p>Do you want to delete this record ?</p>















                    </div>







                    <div class="modal-footer" style="text-align: center;">



                        <a href="{{ route('admind.adminagentdelete',$bankdataaaa->id) }}" class="btn btn-danger">Delete</a>



                        <button type="button" class="btn btn-default" data-dismiss="modal" style="background-color:rgb(35 170 210 / 92%)">Close</button>















                    </div>







                </div>







            </div>







        </div>







        @endif



        @endforeach



        <?php



    }

    



    ?>

    

    <script type="text/javascript">



        $(document).ready(function () {



        var maxField = 5;



        //Input fields increment limitation



        var addButton = $('#add_row');



        //Add button selector



        var wrapper = $('.insu_tabs');



        //Input field wrapper



        var fieldHTML = "<div class='insu_tabs'><div class='insu_tab insu_state'><label>State :</label><select name='' id='' class='form-control-insu' placeholder='State'><option value='GA'>GA</option><option value='AK'>AK</option><option value='AS'>AS</option><option value='AZ'>AZ</option><option value='AR'>AR</option><option value='CA'>CA</option><option value='CO'>CO</option><option value='CT'>CT</option><option value='DE'>DE</option><option value='DC'>DC</option><option value='FM'>FM</option><option value='FL'>FL</option><option value='GA'>GA</option><option value='GU'>GU</option><option value='HI'>HI</option><option value='ID'>ID</option><option value='IL'>IL</option><option value='IN'>IN</option><option value='IA'>IA</option><option value='KS'>KS</option><option value='KY'>KY</option><option value='LA'>LA</option><option value='ME'>ME</option><option value='MH'>MH</option><option value='MD'>MD</option><option value='MA'>MA</option><option value='MI'>MI</option><option value='MN'>MN</option><option value='MS'>MS</option><option value='MO'>MO</option><option value='MT'>MT</option><option value='NE'>NE</option><option value='NV'>NV</option><option value='NH'>NH</option><option value='NJ'>NJ</option><option value='NM'>NM</option><option value='NY'>NY</option><option value='NC'>NC</option><option value='ND'>ND</option><option value='MP'>MP</option><option value='OH'>OH</option><option value='OK'>OK</option><option value='OR'>OR</option><option value='PW'>PW</option><option value='PA'>PA</option><option value='PR'>PR</option><option value='RI'>RI</option><option value='SC'>SC</option><option value='SD'>SD</option><option value='TN'>TN</option><option value='TX'>TX</option><option value='UT'>UT</option><option value='VT'>VT</option><option value='VI'>VI</option><option value='VA'>VA</option><option value='WA'>WA</option><option value='WV'>WV</option><option value='WI'>WI</option><option value='WY'>WY</option></select></div><div class='insu_tab insu_type_l'><label>Type of License :</label><select type='text' class='form-control-insu'><option value=''>Select</option><option value=''>Life</option><option value=''>Health</option><option value=''>Life & Health</option><option value=''>Property & Casualty</option></select></div><div class='insu_tab insu_licen_id'><label>License # :</label><input type='text' class='form-control-insu' placeholder='' ></div><div class='insu_tab insu_license'><label>License ?? :</label><select type='text' class='form-control-insu'><option value=''>Select</option><option value=''>Agent</option><option value=''>Broker</option></select></div><div class='insu_tab insu_expire'><label>Expire Date :</label><input type='text' class='form-control-insu' placeholder='' ></div><div class='insu_tab insu_notes'><label>Notes :</label><input type='text' class='form-control-insu' placeholder='' ></div><div class='insu_tab insu_remove'><button id='delete_row' type='button' class='removebtn btn-danger'>Remove</button></div>";



        //New input field html 



        var x = 1;



        //Initial field counter is 1



        $(addButton).click(function () {



        //Once add button is clicked



        if (x < maxField) {



        //Check maximum number of input fields



        x++;



        //Increment field counter



        $(wrapper).append(fieldHTML);



        // Add field html



        }



        }



        );



        $(wrapper).on('click', '#delete_row', function (e) {



        //Once remove button is clicked



        e.preventDefault();



        $(this).parent().parent('div').remove();



        //Remove field html



        // $(this).parent().parent('div').remove();



        x--;



        //Decrement field counter



        }



        );



        });



       $(document).on('click', '.Deleteagentagency', function (e) {

            var id=$(this).data('id');

            $.ajax({

            url:  "{{ route('admind.adminagentdelete') }}",

                    type: 'get',

                    data: {

                    id: id,

                    },

                    dataType: "json",



                    success: function(response){



                    $('#basicTeamListModal').modal('hide');

                        $('#cur_' + id).remove();

                       location.reload();

                    }



            });

        });





    </script>











    <div id="alertss" class="modal fade" role="dialog" >



        <div class="modal-dialog">



            <!-- Modal content-->



            <div class="modal-content" style="background-color: #ededed;">



                <div class="modal-header">



                    <button type="button" class="close close-success" data-dismiss="modal">&times;</button>



                    <h4 class="modal-title">Save</h4>



                </div>



                <div class="modal-body text-center" style="text-align:center !important;">



                    <p>Admin Profile Successfully Saved.</p>



                </div>



                <div class="modal-footer" style="text-align: center;">



                    <button data-dismiss="modal" class="btn btn-default close-success" style="background-color:rgb(35 170 210 / 92%);text-align:center !important;">Close</button>







                </div>



            </div> 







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







    <div id="alerts" class="modal fade" role="dialog" >



        <div class="modal-dialog">



            <!-- Modal content-->



            <div class="modal-content model-width" style="background-color: #f3f3f3;">



                <div class="modal-header">



                    <h4 class="modal-title">Save changes</h4>

                    

                    <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>



                </div>



                <div class="modal-body">



                    <center><p>Do you want to save the changes ?</p></center>



                </div>



                <div class="modal-footer" style="padding-top: 0 !important;">



                    <button type="submit" class="btn btn-default primary1 primary" style="/* border-color:DEEPSKYBLUE; */background-color: #ADD8E6 !important;/* color: white; */">Yes</button>



                    <button type="button" id="button" style="/* border-color:DEEPSKYBLUE; */background-color: #ADD8E6 !important;/* color: white; */" class="btn btn-default primary">No</button>



                    <a class="btn btn-default primary no-button" style="/* border-color:DEEPSKYBLUE; */background-color: #c10b29 !important;color: white;">Cancel</a>



                </div>



            </div> 







        </div>



    </div>





<div class="modal fade" id="editShareholdermodel" tabindex="-1" role="dialog" aria-labelledby="editShareholdermodel" aria-hidden="true">

<div class="modal-dialog" role="document" style="max-width: 840px;width: 100%;">



<div class="modal-content" style="max-width: 100%;"> 



    <div class="modal-header">



        <h3 class="modal-title" id="exampleModalLabel"><b>Shareholder / Officer Information</b></h3>

        <button type="button" class="close close-btn" data-dismiss="modal">×</button>



    </div>



    <div class="modal-body">



        <div class="row">



            <form method="post" class="form-horizontal" id="agen_info_form" enctype="multipart/form-data" action="{{ route('admin.updateadminshareinformation') }}">



                {{csrf_field()}}



                <input type="hidden" name="agent_id" id="editagent_id">



                <div class="form-group">

                    <label class="control-label col-md-4 col-xs-12 p-0">Name :</label>    

                    <div class="col-md-8">

                        <div class="row">

                            <div class="col-md-2 col-xs-2 pr-0">

                                <select class="form-control fsc-input" name="nametype" id="agent_nametype" required>

                                    <option value="">Select</option>

                                    <option value="Mr.">Mr.</option>

                                    <option value="Mrs.">Mrs.</option>

                                    <option value="Miss.">Miss.</option>

                                </select>

                            </div> 

                            <div class="col-md-3 col-xs-4 pr-0">

                                <input type="text" class="form-control" name="agent_fname1" id="agent_fname1" value="" required>

                            </div>

                            <div class="col-md-2 col-xs-2">

                            <input type="text" class="form-control" name="agent_mname1" id="agent_mname1" value=""> 

                            </div>

                            <div class="col-md-4 col-xs-4 pl-0">

                                <input type="text" class="form-control" name="agent_lname1" id="agent_lname1" value="" required>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="form-group position-box">

                    <label class="col-md-4 col-xs-12 p-0 t-right control-label">Position :</label>

                    <div class="col-md-8">

                        <div class="row">

                            <div class="col-md-7 col-xs-5">

                            <select class="form-control" name="agent_position" id="agent_position" required>

                     <option value="">Select Position</option>

                     <option value="CEO">CEO/(President)</option>

                     <option value="CFO">CFO</option>

                     <option value="Secretary">Secretary</option>

                  </select>

                            </div>

                            

                            <div class="col-md-5 col-xs-5 pl-0" style="margin-top:6px;">

                            <input type="checkbox" class="check add-c" style="" name="agent_orignalissue" id="agent_orignalissue" value="Yes" onchange="updateCheckboxValue1(this)">

                            <label class="control-label add-l5" style="margin-left: 35px;margin-top: 0 !important;">Original Issue</label>

                        </div>

                        </div>

                    </div>

                </div>



    <script>

    function updateCheckboxValue1(checkbox) {

        const dateOfFormation = document.getElementById('date_of_formation').value;

        const effectiveDateField = document.getElementById('effective_date');

        if (checkbox.checked) {

            checkbox.value = "Yes"; 

            effectiveDateField.value = dateOfFormation;

        } else {

            checkbox.value = "No"; 

            effectiveDateField.value = '';

        }

    }

    </script>

                <div class="form-group">

                    <label class="col-md-4 col-xs-12 p-0 control-label">Effective Date / Percentage :</label>

                    <div class="col-md-8">

                        <div class="row">

                            <div class="col-md-4 col-xs-5">

                                <input type="text" class="form-control" name="effective_date" id="effective_date" value="" readonly required>

                            </div>

                            <div class="col-md-3 col-xs-2 pl-0">

                                <!-- <input type="text" class="form-control agent5" name="agent_per" id="agent_per22" onkeyup="checkasterisk('agent_per22')" value="" required> -->

                                <input type="text" class="form-control" name="agent_per" id="agent_per" value="" required>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="form-group">

                    <label class="col-md-4 col-xs-12 p-0 control-label">Status  :</label>

                    <div class="col-md-8">

                        <div class="row">

                            <div class="col-md-4 col-xs-5">

                                <select class="form-control" name="agentstatus" id="agentstatus" required>

                                    <option value="Active">Active</option>

                                    <option value="Inactive">In-Active</option>

                                </select>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="form-tab-button">

                    <div class="col-xs-12"style="">                            

                        <div class="btn-box">

                            <ul>

                                <li><input type="submit" value="Save" class="btn_new_save valid" ></li>

                                <li><button type="button" class="btn_new_cancel" data-dismiss="modal">Cancel</button></li>

                            </ul>                              

                            

                        </div>                            

                    </div>

                </div>



                </div>



            </form>



        </div>



    </div>



</div>



</div>



</div>



<!-- <div class="modal fade" id="editShareholdermodel" tabindex="-1" role="dialog" aria-labelledby="editShareholdermodel" aria-hidden="true">



  <div class="modal-dialog" role="document">



    <div class="modal-content">



      <div class="modal-header">



        <h3 class="modal-title" id="exampleModalLabel"><b>Shareholder / Officer Information</b></h3>



    </div>



    <div class="modal-body">



        <div class="row">



         <form method="post" class="form-horizontal" id="agen_info_form" enctype="multipart/form-data" action="{{ route('admin.adminshareinformation') }}">



                {{csrf_field()}}



                <input type="hidden" name="agent_id" id="agent_id">



                  <div class="col-md-5" style="margin-left: 36px;">



                     <label class="control-label">First Name <span class="star-required">*</span></label>



                     <input type="text" class="form-control" name="agent_fname1" id="agent_fname1" value="" required>



                  </div>

               <div class="col-md-5" style="margin-left: 36px;">



                   <label class="control-label">Middle Name <span class="star-required">*</span></label>



                   <input type="text" class="form-control" name="agent_mname1" id="agent_mname1" value="" required>



               </div>



               <div class="col-md-5" style="margin-left: 36px;">



                   <label class="control-label">Last Name <span class="star-required">*</span></label>



                   <input type="text" class="form-control" name="agent_lname1" id="agent_lname1" value="" required>



               </div>



               <div class="col-md-5" style="margin-left: 36px;">

                  <label class="control-label">Position <span class="star-required">*</span></label>

                  <select class="form-control" name="agent_position" id="agent_position" required>

                     <option value="">Select Position</option>

                     <option value="CEO">CEO</option>

                     <option value="CFO">CFO</option>

                     <option value="Secretary">Secretary</option>

                  </select>

               </div>



               <div class="col-md-5" style="margin-left: 36px;">



                   <label class="control-label add-l5">Orignal Issue <span class="star-required">*</span></label></br>



                   <input type="checkbox" class="check add-c" style="opacity:60;width:15px;height:15px;" name="agent_orignalissue" id="agent_orignalissue" value="Yes" onchange="updateCheckboxValue1(this)">



               </div>

               

               

            <script>

               function updateCheckboxValue1(checkbox) {

                  if (checkbox.checked) {

                        checkbox.value = "Yes"; // Set value to "1" when checkbox is checked

                  } else {

                        checkbox.value = "No"; // Set value to empty string when checkbox is unchecked

                  }

               }

            </script>



               

               <div class="col-md-5" style="margin-left: 36px;">



                   <label class="control-label">Percentage <span class="star-required">*</span></label>



                   <input type="text" class="form-control" name="agent_per" id="agent_per" value="" required>



               </div>



               <div class="col-md-5" style="margin-left: 36px;">



                   <label class="control-label">Effective Date <span class="star-required">*</span></label>



                   <input type="text" class="form-control opendate"  name="effective_date" id="effective_dates" value="" required>



               </div>



               <div class="col-md-5" style="margin-left: 36px;">

                  <label class="control-label">Status <span class="star-required">*</span></label>

                  <select class="form-control" name="agentstatus" id="agentstatus" required>

                     <option value="Active">Active</option>

                     <option value="Inactive">In-Active</option>

                  </select>

               </div>





               <div class="col-md-12" > <br></div>



               <div class="col-md-12 text-center">



                 <div class="row"> 



                  <div class="col-md-3 col-sm-4 col-xs-5"></div> 



                  <div class="col-md-3 col-sm-4 col-xs-5" style="margin-left: 11% !important;"> <input type="submit" value="Save" class="btn_new_save btn-primary1 " style="margin-right: 10px; padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"> </div> 



                  <div class="col-md-3 col-sm-4 col-xs-5" style="margin-left: -10% !important;"> <button type="button" class="btn_new_cancel" data-dismiss="modal" style="border-radius: 7px !important; width:78px !important; height:26px !important; padding:0px !important">Close</button> </div> 



               </div>



             </div>



            </form>



     </div>



 </div>



 <div class="modal-footer">



 </div>



</div>



</div>



</div>

<script>

$(document).ready(function() {

    $('input[name="agent_per"]').on('blur', function() {

        var value = parseFloat($(this).val());

        if (!isNaN(value)) {

            $(this).val(value.toFixed(2));

        }

    });

});

</script>

<script>

  $(function() {

    $(".opendate").datepicker({

      dateFormat: "mm/dd/yy" // Set the date format to mm/dd/yyyy

    });

  });

</script> -->



<div class="modal fade" id="addShareholdermodel" tabindex="-1" role="dialog" aria-labelledby="addShareholdermodel" aria-hidden="true">



    <div class="modal-dialog" role="document" style="max-width: 800px;width: 900px !important;">



        <div class="modal-content" style="max-width: 100%;">



            <div class="modal-header">



                <h4 class="modal-title" id="exampleModalLabel"><b>Shareholder / Officer Information</b></h4>

                <button type="button" class="close close-btn" data-dismiss="modal">×</button>



            </div>



            <div class="modal-body">



                <div class="row">



                    <form method="post" class="form-horizontal" id="agen_info_form" enctype="multipart/form-data" action="{{ route('admin.adminshareinformation') }}">



                        {{csrf_field()}}



                        <input type="hidden" name="agen_id" id="agen_id">



                        <div class="form-group">

                            <label class="control-label col-md-4 col-xs-12 p-0">Name :</label>    

                            <div class="col-md-8">

                                <div class="row">

                                <div class="col-md-2 col-xs-2 pr-0">

                                    <select class="form-control fsc-input" name="nametype" required>

                                        <option value="">Select</option>

                                        <option value="Mr.">Mr.</option>

                                        <option value="Mrs.">Mrs.</option>

                                        <option value="Miss.">Miss.</option>

                                    </select>

                                </div>  

                                    <div class="col-md-3 col-xs-4 pr-0">

                                        <input type="text" class="form-control agent1" name="agent_fname1" id="agent_fnam" onkeyup="checkasterisk('agent_fnam')" value="" required>  

                                    </div>

                                    <div class="col-md-2 col-xs-2">

                                        <input type="text" class="form-control agent2" name="agent_mname1"  value="">   

                                    </div>

                                    <div class="col-md-4 col-xs-4 pl-0">

                                        <input type="text" class="form-control agent3" id="agent_lnam" onkeyup="checkasterisk('agent_lnam')" name="agent_lname1"  value="" required>

                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="form-group position-box">

                            <label class="col-md-4 col-xs-12 p-0 t-right control-label">Position :</label>

                            <div class="col-md-8">

                                <div class="row">

                                    <!-- <div class="col-md-5 col-xs-5">

                                        <select class="form-control agent4 select_position" name="agent_position" required>

                                            <option value="">Select Position</option>

                                            <option value="CEO">CEO/(President)</option>

                                            <option value="CFO">CFO</option>

                                            <option value="Secretary">Secretary</option>

                                        </select>

                                    </div> -->

                                    <!-- <div class="col-md-5 col-xs-5">

                                        <input type="checkbox" class="check add-c" style="width:15px;height:15px; margin-right:15px;z-index: 1;cursor: pointer;" name="agent_orignalissue" value="Yes" onchange="updateCheckboxValue(this)" >

                                        <label class="control-label add-l5" >Original Issue</label>

                                    </div> -->



                                 <?php

                                $existing_positions = DB::table("admin_shareholder")

                                    ->whereNull('agent_id')

                                    ->whereNotNull('agent_position')

                                    ->pluck('agent_position')

                                    ->map(function ($position) {

                                        return (string) $position;

                                    })

                                    ->toArray();



                                $all_positions = [

                                    "CEO" => "CEO/(President)",

                                    "CFO" => "CFO",

                                    "Secretary" => "Secretary",

                                ];



                                $available_positions = array_diff_key(

                                    $all_positions,

                                    array_flip($existing_positions)

                                );

                                ?>



                            <div class="col-md-7 col-xs-5">

                                <select class="form-control" name="agent_position" id="agent_position" required>

                                    <option value="">Select Position</option>

                                    <?php foreach ($available_positions as $value => $label): ?>

                                        <option value="<?= htmlspecialchars($value); ?>"><?= htmlspecialchars($label); ?></option>

                                    <?php endforeach; ?>

                                </select>

                            </div>

                                    <div class="col-md-5 col-xs-5 pl-0" style="margin-top:6px;">

                                        <input type="checkbox" class="check add-c" style="margin-right:15px;z-index: 1;cursor: pointer;" name="agent_orignalissue" value="Yes" onchange="updateCheckboxAndToggleDate(this)">

                                        <label class="control-label add-l5"  style="margin-left: 35px;margin-top: 0 !important;">Original Issue</label>

                                    </div>

                                </div>

                            </div>

                        </div>



                        <script>

                        function updateCheckboxAndToggleDate(checkbox) {

                            const dateOfFormation = document.getElementById('date_of_formation').value; // Get the date_of_formation value

                            const effectiveDateField = document.getElementById('effective_date_1');

                            

                            if (checkbox.checked) {

                                checkbox.value = "Yes";

                                document.getElementById('effective_date_container')/* .style.display = 'block' */;

                                effectiveDateField.value = dateOfFormation; 

                            } else {

                                checkbox.value = "No";

                                document.getElementById('effective_date_container')/* .style.display = 'none' */;

                                effectiveDateField.value = ''; 

                            }

                        }



                        </script>



                        

                        <div class="form-group">

                            <label class="col-md-4 col-xs-12  control-label">Effective Date / Percentage :</label>

                            <div class="col-md-8">

                                <div class="row">

                                <div class="col-md-4 col-xs-5" id="effective_date_container"> 

                                    <input type="text" class="form-control agent6 datepicker" placeholder="MM/DD/YYYY" name="effective_date" id="effective_date_1" value=""  required>

                                </div>

                                    <div class="col-md-3 col-xs-2 pl-0">

                                        <input type="text" class="form-control agent5" name="agent_per" id="agent_per22" onkeyup="checkasterisk('agent_per22')" value="" required>

                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="form-group">

                            <label class="col-md-4 col-xs-12 control-label">Status  :</label>

                            <div class="col-md-8">

                                <div class="row">

                                    <div class="col-md-4 col-xs-5">

                                        <select class="form-control agent7" name="agentstatus">

                                            <option value="Active">Active</option>

                                            <option value="Inactive">In-Active</option>

                                        </select>

                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="form-tab-button" style="margin-top: 20px;">

                            <div class="col-xs-12">                                    

                                <div class="btn-box">

                                    <ul>

                                        <li><input type="submit" value="Save" class="btn_new_save valid" ></li>

                                        <li><button type="button" class="btn_new_cancel" data-dismiss="modal">Cancel</button></li>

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









    <script>



$(document).ready(function() {

        // Get all the positions displayed in the table

        var positionsInTable = [];

        $('td:nth-child(5)').each(function() {

            var position = $(this).text().trim();

            positionsInTable.push(position);

        });



        // Remove each position from the dropdown except the default option

        positionsInTable.forEach(function(position) {

            $('.select_position option[value="' + position + '"]').not(':first-child').remove();

        });

    });



        $('select').on('change', function () {



        $('#text1').val(this.value);



        });



        jQuery(function ($) {



        var input = $('input,textarea,select');



        input.on('keydown', function () {



        var key = event.keyCode || event.charCode || event.which;



        if (key == 8 || key == 46) {



        $('#text1').val(key);



        } else {



        $('#text1').val(key);



        }



        });



        });



        $(document).ready(function () {



        $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {



        var currentTab = $(e.target).text(); // get current tab



        var vf = $('#text1').val(); //alert(vf);



        var current_tab = e.target;



        var previousTab = $(e.relatedTarget).text();



        var target = $(e.relatedTarget).attr("href");



        $('.no-button').eq(0).attr('href', target);



        var href = $('.no-button').attr('href');



        if (target == href) {



        if (vf)



        {// alert('2');



        $("#alerts").modal({



        show: true,



        });



        } else



        {







        }



        } else



        {



        }







        });



        });



        $(function () {



        $('#login-form-link').click(function (e) {



        $("#login-form").delay(100).fadeIn(100);



        $("#register-form").fadeOut(100);



        $('#register-form-link').removeClass('active');



        $(this).addClass('active');



        e.preventDefault();



        });



        $('#register-form-link').click(function (e) {



        $("#register-form").delay(100).fadeIn(100);



        $("#login-form").fadeOut(100);



        $('#login-form-link').removeClass('active');



        $(this).addClass('active');



        e.preventDefault();



        });



        });



        $(document).on('click', '.no-button', function () {



        var href = $(this).attr('href');



        var $link = $('li.active a[data-toggle="tab"]');



        $link.parent().removeClass('active');



        var tabLink = $link.attr('href'); //alert(tabLink);



        $('#alerts').modal('hide');



        $('#exTab2 a[href="' + href + '"]').tab('show');



        });



    </script>







    <script>



        $(function () {



        $('.primary1').click(function () {  



            console.log('ewaf');



            $("#adminform").submit();



        });



        });



    </script>



    <script type="text/javascript">



        $(document).ready(function () {



            $("#button").click(function () {



                location.reload(true);



            });



        });



        $(document).ready(function () {



            var agency_type = $('input[name="corporation"]:checked').val();



            if(agency_type == 'LLC'){



                $(".corporation-certi").hide();



                $(".llc-certi").show();



            }



            if(agency_type == 'Corporation'){



                $(".corporation-certi").show();



                $(".llc-certi").hide();



            }



            $('#corporation').click(function () {



                if ($(this).is(':checked')) {



                    // alert("Allot Thai Gayo Bhai");



                    $('#hide1').show();



                    $('#show1').hide();



                    $('#hide2').show();



                    $('#show2').hide();







                    $(".corporation-certi").show();



                    $(".llc-certi").hide();



                }



            });



            $('#corporation1').click(function () {



                if ($(this).is(':checked')) {



                    //alert("Transfer Thai Gayo");



                    $('#hide2').hide();



                    $('#show2').show();



                    $('#hide1').hide();



                    $('#show1').show();







                    $(".corporation-certi").hide();



                    $(".llc-certi").show();



                }



            });



        });



    </script>











    <div id="renewnow" class="modal fade" role="dialog">



        <div class="modal-dialog">







            <!-- Modal content-->



            <div class="modal-content">



                <div class="modal-header">



                    <button type="button" class="close" data-dismiss="modal">&times;</button>



                    <h4 class="modal-title">Renew</h4>



                </div>



                <div class="modal-body">



                    <form>



                        <div class="form-group">



                            <label for="dateofrenew">Date of Renew</label>



                            <input type="text" class="form-control" id="dateofrenew" placeholder="Date of Renew">



                        </div>



                        <div class="form-group">



                            <label for="amountpaid">Amount Paid</label>



                            <input type="text" class="form-control" id="amountpaid" placeholder="Amount Paid">



                        </div>



                        <div class="form-group">



                            <label for="paymentmode">Payment Mode</label>



                            <select type="text" class="form-control" id="paymentmode" placeholder="Payment Mode">



                                <option value="">---Select---</option>



                                <option value="Credit Card">Credit Card</option>



                                <option value="M.O."> M.O.</option>



                                <option value="ACH">ACH </option>



                                <option value="Check">Check </option>



                                <option value="Cash">Cash </option>



                            </select>



                        </div>



                        <div class="form-group">



                            <label for="doneby">Done By</label>



                            <input type="text" class="form-control" id="doneby" placeholder="Done By">



                        </div>



                        <div class="form-group">



                            <label for="download">Download</label>



                            <input type="text" class="form-control" id="download" placeholder="Download">



                        </div>



                        <button type="submit" class="btn btn-primary commonbtn">Save</button>



                    </form>



                </div>



                <div class="modal-footer">



                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>



                </div>



            </div>







        </div>



    </div>











    <div id="renewnow1" class="modal fade" role="dialog">



        <div class="modal-dialog">







            <!-- Modal content-->



            <div class="modal-content">



                <div class="modal-header">



                    <button type="button" class="close" data-dismiss="modal">&times;</button>



                    <h4 class="modal-title">History</h4>



                </div>



                <div class="modal-body">



                    <table class="table table-bordered">



                        <thead class="table-thead">



                            <tr>



                                <th scope="col">Period / Year</th>



                                <th scope="col">Paid Date</th>



                                <th scope="col">Paid Amount</th>



                                <th scope="col">Link</th>



                            </tr>



                        </thead>



                        <tbody>



                            <tr>



                                <th scope="row">1</th>



                                <td>Mark</td>



                                <td>Otto</td>



                                <td>@mdo</td>



                            </tr>



                            <tr>



                                <th scope="row">2</th>



                                <td>Jacob</td>



                                <td>Thornton</td>



                                <td>@fat</td>



                            </tr>



                            <tr>



                                <th scope="row">3</th>



                                <td>Larry</td>



                                <td>the Bird</td>



                                <td>@twitter</td>



                            </tr>



                        </tbody>



                    </table>



                </div>



                <div class="modal-footer">



                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>



                </div>



            </div>







        </div>



    </div>



    <script>



        function myFunctionquestion() {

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



    <script>



        function myFunctionone1() {



        var x = document.getElementById("answer1");



        if (x.type === "password") {



        x.type = "text";



        } else {



        x.type = "password";



        }



        }







        function myFunctionone2() {



        var x = document.getElementById("answer2");



        if (x.type === "password") {



        x.type = "text";



        } else {



        x.type = "password";



        }



        }







        function myFunctionone3() {



        var x = document.getElementById("answer3");



        if (x.type === "password") {



        x.type = "text";



        } else {



        x.type = "password";



        }



        }







    </script>



























    <script>







        $(document).ready(function ()



        {



        $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {



        var currentTab = $(e.target).text(); // get current tab



        var vf = $('#text1').val(); //alert(vf);



        var current_tab = e.target;



        var previousTab = $(e.relatedTarget).text();



        var target = $(e.relatedTarget).attr("href");



        $('.no-button').eq(0).attr('href', target);



        var href = $('.no-button').attr('href');



        if (target == href) {



        if (vf)



        {// alert('2');



        $("#alerts").modal({



        show: true,



        });



        } else



        {







        }



        } else



        {



        }







        });



        });



        $(function ()



        {







        $('#login-form-link').click(function (e)



        {



        $("#login-form").delay(100).fadeIn(100);



        $("#register-form").fadeOut(100);



        $('#register-form-link').removeClass('active');



        $(this).addClass('active');



        e.preventDefault();



        });



        $('#register-form-link').click(function (e)



        {



        $("#register-form").delay(100).fadeIn(100);



        $("#login-form").fadeOut(100);



        $('#login-form-link').removeClass('active');



        $(this).addClass('active');



        e.preventDefault();



        });



        });



        $(document).on('click', '.no-button', function ()



        {



        var href = $(this).attr('href');



        var $link = $('li.active a[data-toggle="tab"]');



        $link.parent().removeClass('active');



        var tabLink = $link.attr('href'); //alert(tabLink);



        $('#alerts').modal('hide');



        $('#myTab a[href="' + href + '"]').tab('show');



        });



    </script>











    <script>







        $('#primaryAdd').click(function(){



        var admin_id = $('#admin_id').val();



        var type_of_notes = $('#type_of_notes').val();



        var subject = $('#subject').val();



        var adminnotes = $('#adminnotes').val();

        if (admin_id==null || type_of_notes=="",subject==null || adminnotes=="")



            {



                alert("Please Fill All Required Field");



                return false;



            }else{

             var token = $('meta[name="csrf-token"]').attr('content');



        $.ajax({



        url:  "{{ route('addNotes') }}",



                type: 'post',



                data: {

                 _token: token,



                subject: subject,



                        notes: adminnotes,



                        type_of_notes: type_of_notes,



                        id: admin_id,



                        type: 'admin',



                },



                dataType: "json",



                success: function(response){







                $('#adminNote').modal('hide');

                if (response.success) {

                // Redirect to the specified URL

                window.location.href = response.redirect_url;

                }

                if (response['data'] === true){



                    $('.recordNoteUpdate').text(response['message']).show().fadeOut(5000);



                    $("#addNoteTable").load(" #addNoteTable");



                    location.reload();



                }







                }



        });

    }



        });



        $('#primaryEdit').click(function(){

            //alert("dd");

            

        var editnoteid = $('#editnoteid').val();



        var editsubject = $('#editsubject').val();



        var edit_type_of_notes = $('#edit_type_of_notes').val();



        var editadminnotes = $('#editadminnotes').val();

        

        $.ajax({



        url:  "{{ route('updateAdminNotesheet') }}",



                type: 'post',



                data: {



                        editsubject: editsubject,



                        edit_type_of_notes: edit_type_of_notes,



                        editadminnotes: editadminnotes,



                        editnoteid: editnoteid,



                },



                dataType: "json",



                success: function(response){



                    if (response.success) {

                    // Redirect to the specified URL

                    window.location.href = response.redirect_url;

                    }



                $('#editAdminNote').modal('hide');



                /* location.reload(); */

//                    console.log(response);return;



                if (response['data'] == '1'){



                    $('.recordNoteUpdate').text(response['message']).show().fadeOut(5000);



                    $("#addNoteTable").load(" #addNoteTable");



                    location.reload();



                }







                }



        });



        });



        



         /* $('#primaryAddBanking').click(function(){



        var admin_id = $('#admin_id').val();



        var bank_name = $('#bank_name').val();



        var nick_name = $('#nick_name').val();



        var fourdigit = $('#fourdigit').val();



        var statement = $('#statement').val();



        var stubs = $('#stubs').val();



        var opendate = $('#opendate').val();



        var bankstatus = $('#bankstatus').val();



        var closedate = $('#closedate').val();



        var banking_note = $('#banking_note').val();



        var banking_note1 = $('#banking_note1').val();



            if (bank_name==null || bank_name=="",nick_name==null || nick_name=="",fourdigit==null || fourdigit=="",statement==null || statement=="",



                stubs==null || stubs=="",opendate==null || opendate=="",bankstatus==null || bankstatus=="")



            {



                alert("Please Fill All Required Field");



                return false;



            }



            else{ 



                $.ajax({



                    url:  "{{ route('addBanking') }}",



                    type: "post",



                    data: {



                            bank_name: bank_name,



                            nick_name: nick_name,



                            fourdigit: fourdigit,



                            statement: statement,



                            stubs: stubs,



                            opendate: opendate,



                            bankstatus: bankstatus,



                            closedate: closedate,



                            banking_note: banking_note,



                            banking_note1: banking_note1,



                            id: admin_id,



                    },



                    dataType: "json",



                    success: function(response){



                        $('#adminBanking').modal('hide');



        //                    console.log(response);return;



                        if (response['data'] === true){



                        $('.recordBankingUpdate').text(response['message']).show().fadeOut(5000);



                        $("#addBankingTable").load(" #addBankingTable");



                        }







                    }



                });



            }



        }); */



        



        $('#primaryEditBanking').click(function(){



        var editbankingid = $('#editbankingid').val();



        var edit_admin_id = $('#edit_admin_id').val();



        var edit_bank_name = $('#edit_bank_name').val();



        var edit_nick_name = $('#edit_nick_name').val();



        var edit_fourdigit = $('#edit_fourdigit').val();



        var edit_statement = $('#edit_statement').val();



        var edit_stubs = $('#edit_stubs').val();



        var edit_opendate = $('#edit_opendate').val();



        var edit_bankstatus = $('#edit_bankstatus').val();



        var edit_closedate = $('#edit_closedate').val();



        var edit_banking_notes = $('#edit_banking_notes').val();



        var edit_banking_notes1 = $('#edit_banking_notes1').val();



            if (edit_bank_name==null || edit_bank_name=="",edit_nick_name==null || edit_nick_name=="",edit_fourdigit==null || edit_fourdigit=="",edit_statement==null || edit_statement=="",



                edit_stubs==null || edit_stubs=="",edit_opendate==null || edit_opendate=="",edit_bankstatus==null || edit_bankstatus=="")



            {



                alert("Please Fill All Required Field");



                return false;



            }



            else{



                $.ajax({



                    url:  "{{ route('updateAdminBanking') }}",



                    type: "post",



                    data: {



                            edit_bank_name: edit_bank_name,



                            edit_nick_name: edit_nick_name,



                            edit_fourdigit: edit_fourdigit,



                            edit_statement: edit_statement,



                            edit_stubs: edit_stubs,



                            edit_opendate: edit_opendate,



                            edit_bankstatus: edit_bankstatus,



                            edit_closedate: edit_closedate,



                            edit_banking_notes: edit_banking_notes,



                            edit_banking_notes1: edit_banking_notes1,



                            edit_admin_id: edit_admin_id,



                            editbankingid: editbankingid,



                    },



                    dataType: "json",



                    success: function(response){



                        if (response.success) {

                        // Redirect to the specified URL

                        window.location.href = response.redirect_url;

                        }



                        $('#editAdminBanking').modal('hide');

                        

                        if (response['data'] == '1'){



                            $('.recordBankingUpdate').text(response['message']).show().fadeOut(5000);



                            $("#addBankingTable").load(" #addBankingTable");



                            location.reload();



                        }







                    }



                });



            }



        });



        



       /*  $('#primaryAddCreditCard').click(function() {

    var admin_id = $('#admin_id').val();

    var card_bank_name = $('#card_bank_name').val();

    var card_nick_name = $('#card_nick_name').val();

    var card_fourdigit = $('#card_fourdigit').val();

    var card_statement = $('#card_statement').val();

    var card_opendate = $('#card_opendate').val();

    var card_bankstatus = $('#card_bankstatus').val();

    var card_closedate = $('#card_closedate').val();

    var card_notes = $('#card_notes').val();



    $.ajax({

        url: "{{ route('addCreditCard') }}",

        type: "post",

        data: {

            card_bank_name: card_bank_name,

            card_nick_name: card_nick_name,

            card_fourdigit: card_fourdigit,

            card_statement: card_statement,

            card_opendate: card_opendate,

            card_bankstatus: card_bankstatus,

            card_closedate: card_closedate,

            card_notes: card_notes,

            id: admin_id,

        },

        dataType: "json",

        success: function(response) {

            $('#adminCreditCard').modal('hide');



            if (response['data'] === true) {

                $('.recordCardUpdate').text(response['message']).show().fadeOut(5000);

                $("#addCreditCardTable").load(" #addCreditCardTable");

            }

        }

    });

}); */





        



        $('#primaryEditCreditCard').click(function(){



        var editcreditcardid = $('#editcreditcardid').val();



        var edit_card_admin_id = $('#edit_card_admin_id').val();



        var edit_card_bank_name = $('#edit_card_bank_name').val();



        var edit_card_nick_name = $('#edit_card_nick_name').val();

        

        var edit_card_nick_name1 = $('#edit_card_nick_name1').val();



        var edit_card_fourdigit = $('#edit_card_fourdigit').val();



        var edit_card_statement = $('#edit_card_statement').val();



        var edit_card_opendate = $('#edit_card_opendate').val();



        var edit_card_bankstatus = $('#edit_card_bankstatus').val();



        var edit_card_closedate = $('#edit_card_closedate').val();



        var edit_card_notes = $('#edit_card_notes').val();



            if (edit_card_bank_name==null || edit_card_bank_name=="",edit_card_nick_name==null || edit_card_nick_name=="",edit_card_fourdigit==null || edit_card_fourdigit=="",edit_card_statement==null || edit_card_statement=="",



                edit_card_opendate==null || edit_card_opendate=="",edit_card_bankstatus==null || edit_card_bankstatus=="")



            {



                alert("Please Fill All Required Field");



                return false;



            }



            else{



                $.ajax({



                    url:  "{{ route('updateAdminCreditCard') }}",



                    type: "post",



                    data: {



                            edit_card_bank_name: edit_card_bank_name,



                            edit_card_nick_name: edit_card_nick_name,



                            edit_card_nick_name1: edit_card_nick_name1,



                            edit_card_fourdigit: edit_card_fourdigit,



                            edit_card_statement: edit_card_statement,



                            edit_card_opendate: edit_card_opendate,



                            edit_card_bankstatus: edit_card_bankstatus,



                            edit_card_closedate: edit_card_closedate,



                            edit_card_notes: edit_card_notes,



                            edit_card_admin_id: edit_card_admin_id,



                            editcreditcardid: editcreditcardid,



                    },



                    dataType: "json",



                    success: function(response){



                        if (response.success) {

                            // Redirect to the specified URL

                            window.location.href = response.redirect_url;

                            }



                        $('#editAdminCreditCard').modal('hide');



//                            console.log(response);return;



                        if (response['data'] == '1'){



                           



                            $('.recordCardUpdate').text(response['message']).show().fadeOut(5000);



                            $("#addCreditCardTable").load(" #addCreditCardTable");



                            location.reload();



                        }







                    }



                });



            }



        });



        



        /* $('#primaryAddLoan').click(function(){



        var admin_id = $('#admin_id').val();



        var types_of_loan = $('#types_of_loan').val();



        var loan_nick_name = $('#loan_nick_name').val();



        var loan_fourdigit = $('#loan_fourdigit').val();



        var loan_statement = $('#loan_statement').val();



        var loan_opendate = $('#loan_opendate').val();



        var loan_status = $('#loan_status').val();



        var loan_closedate = $('#loan_closedate').val();



        var loan_notes = $('#loan_notes').val();



            if (types_of_loan==null || types_of_loan=="",loan_nick_name==null || loan_nick_name=="",loan_fourdigit==null || loan_fourdigit=="",loan_statement==null || loan_statement=="",



                loan_opendate==null || loan_opendate=="",loan_status==null || loan_status=="")



            {



                alert("Please Fill All Required Field");



                return false;



            }



            else{



                $.ajax({



                    url:  "{{ route('addLoan') }}",



                    type: "post",



                    data: {



                            types_of_loan: types_of_loan,



                            loan_nick_name: loan_nick_name,



                            loan_fourdigit: loan_fourdigit,



                            loan_statement: loan_statement,



                            loan_opendate: loan_opendate,



                            loan_status: loan_status,



                            loan_closedate: loan_closedate,



                            loan_notes: loan_notes,



                            id: admin_id,



                    },



                    dataType: "json",



                    success: function(response){



                        $('#adminLoan').modal('hide');



        //                    console.log(response);return;



                        if (response['data'] === true){



                        $('.recordLoanUpdate').text(response['message']).show().fadeOut(5000);



                        $("#addLoanTable").load(" #addLoanTable");



                        }



                        



                    }



                });



            }



        }); */



        



        $('#primaryEditLoan').click(function(){



        var editloanid = $('#editloanid').val();



        var edit_loan_admin_id = $('#edit_loan_admin_id').val();



        var edit_types_of_loan = $('#edit_types_of_loan').val(); 

 

        var edit_loan_nick_name = $('#edit_loan_nick_name').val();



        var edit_loan_nick_name_select = $('#edit_loan_nick_name_select').val();



        var edit_loan_fourdigit = $('#edit_loan_fourdigit').val();



        var edit_loan_statement = $('#edit_loan_statement').val();



        var edit_loan_opendate = $('#edit_loan_opendate').val();



        var edit_loan_status = $('#edit_loan_status').val();



        var edit_loan_closedate = $('#edit_loan_closedate').val();



        var edit_loan_notes = $('#edit_loan_notes').val();



            if (edit_types_of_loan==null || edit_types_of_loan=="",edit_loan_nick_name==null || edit_loan_nick_name=="",edit_loan_fourdigit==null || edit_loan_fourdigit=="",edit_loan_statement==null || edit_loan_statement=="",



                edit_loan_opendate==null || edit_loan_opendate=="",edit_loan_status==null || edit_loan_status=="")



            {



                alert("Please Fill All Required Field");



                return false;



            }



            else{



                $.ajax({



                    url:  "{{ route('updateAdminLoan') }}",



                    type: "post",



                    data: {



                            edit_types_of_loan: edit_types_of_loan,



                            edit_loan_nick_name: edit_loan_nick_name,



                            edit_loan_nick_name_select: edit_loan_nick_name_select,



                            edit_loan_fourdigit: edit_loan_fourdigit,



                            edit_loan_statement: edit_loan_statement,



                            edit_loan_opendate: edit_loan_opendate,



                            edit_loan_status: edit_loan_status,



                            edit_loan_closedate: edit_loan_closedate,



                            edit_loan_notes: edit_loan_notes,



                            edit_loan_admin_id: edit_loan_admin_id,



                            editloanid: editloanid,



                    },



                    dataType: "json",



                    success: function(response){

                        if (response.success) {

                            // Redirect to the specified URL

                            window.location.href = response.redirect_url;

                            }



                        $('#editAdminLoan').modal('hide');



                        if (response['data'] == '1'){



                            $('.recordLoanUpdate').text(response['message']).show().fadeOut(5000);



                            $("#addLoanTable").load(" #addLoanTable");



                            location.reload();



                        }



                         



                    }



                });



            }



        });



        



    function isNumberKey(evt){



        var charCode = (evt.which) ? evt.which : evt.keyCode



        if (charCode > 31 && (charCode < 48 || charCode > 57))



            return false;



        return true;



    }



    </script>



    <script>



        



        function getAdminBanking(id){



        $.ajaxSetup({



        headers: {



        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')



        }



        });



        $.ajax({



        type: "post",



                url: "{{ route('editAdminBanking') }}",



                data: {id:id},



                success: function(data)



                {



                    $('#edit_admin_id').val(data['admin_id']);



                    $("#edit_bank_name option[value='"+data['bank_name']+"']").prop("selected", true);



                    $('#edit_nick_name').val(data['nick_name']);



                    $('#edit_fourdigit').val(data['fourdigit']);



                    $("#edit_statement option[value='"+data['statement']+"']").prop("selected", true);



                    $("#edit_stubs option[value='"+data['stubs']+"']").prop("selected", true);



                    $('#edit_opendate').val(data['opendate']);



                    $("#edit_bankstatus option[value='"+data['bankstatus']+"']").prop("selected", true);



                    if(data['bankstatus'] =='Close')



                    {



                        $('#edit_closeDate').show();



                        $('#edit_closeNote').show();



                        $('#edit_openNote').hide();



                        $('#edit_banking_notes1').val(data['banking_notes']);



                    }else{



                        $('#edit_closeDate').hide();



                        $('#edit_closeNote').hide();



                        $('#edit_openNote').show();



                        $('#edit_banking_notes').val(data['banking_notes']);



                    }



                    $('#edit_closedate').val(data['closedate']);



                    $('#editbankingid').val(data['id']);



                    $('#editAdminBanking').modal('show');



                }



        });



        }



        



        function getAdminCreditCard(id){



        $.ajaxSetup({



        headers: {



        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')



        }



        });



        $.ajax({



        type: "post",



                url: "{{ route('editAdminCreditCard') }}",



                data: {id:id},



                success: function(data)



                {



                    $('#edit_card_admin_id').val(data['admin_id']);



                    $("#edit_card_bank_name option[value='"+data['card_bank_name']+"']").prop("selected", true);



                    $('#edit_card_nick_name').val(data['card_nick_name']);



                    $('#edit_card_nick_name1').val(data['card_nick_name']);



                    $('#edit_card_fourdigit').val(data['card_fourdigit']);



                    $("#edit_card_statement option[value='"+data['card_statement']+"']").prop("selected", true);



                    $('#edit_card_opendate').val(data['card_opendate']);



                    $("#edit_card_bankstatus option[value='"+data['card_bankstatus']+"']").prop("selected", true);



                    if(data['card_bankstatus'] =='Close')



                    {



                        $('#editCardCloseDate').show();



                        $('#edit_card_closedate').val(data['card_closedate']);



                    }



                    $('#edit_card_notes').val(data['card_notes']);



                    $('#editcreditcardid').val(data['id']);



                    $('#editAdminCreditCard').modal('show');



                }



        });



        }





        function getAdminLoan(id) {

            //alert("fffg");

    $.ajaxSetup({

        headers: {

            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

        }

    });



    $.ajax({

        type: "POST",

        url: "{{ route('editAdminloan') }}",

        data: { id: id },

        success: function(data) {

            $('#edit_loan_admin_id').val(data['admin_id']);

            $("#edit_types_of_loan option[value='"+data['types_of_loan']+"']").prop("selected", true); 

            $('#edit_loan_nick_name').val(data['loan_nick_name']);

            $('#edit_loan_nick_name_select').val(data['loan_nick_name']);

            $('#edit_loan_fourdigit').val(data['loan_fourdigit']);

            $("#edit_loan_statement option[value='"+data['loan_statement']+"']").prop("selected", true);

            $('#edit_loan_opendate').val(data['loan_opendate']);

            $("#edit_loan_status option[value='"+data['loan_status']+"']").prop("selected", true);



            if(data['loan_status'] == 'Close') {

                $('#editLoanCloseDate').show();

                $('#edit_loan_closedate').val(data['loan_closedate']);

            } else {

                $('#editLoanCloseDate').hide();

            }



            $('#edit_loan_notes').val(data['loan_notes']);

            $('#editloanid').val(data['id']);

            $('#editAdminloan').modal('show');

        }

    });

}



        



        function getAdminNotesheet(id){



        $.ajaxSetup({



        headers: {



        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')



        }



        });



        $.ajax({



        type: "post",



                url: "{{ route('editAdminNotesheet') }}",



                data: {id:id},



                success: function(data)



                {



                $('#editsubject').val(data['subject']);



                $('#edit_type_of_notes').val(data['type_of_notes']);



                $('#editadminnotes').val(data['notes']);



                $('#editnoteid').val(data['id']);



                $('#editAdminNote').modal('show');



                }



        });



        }



        $('.close-btn').click(function(e) {







        $('.close-modal').hide();



        e.preventDefault();



        });



    </script>



    



<script type="text/javascript">



$(function() {



    $(document).on("click",".date_Picker",function(){        



         $(this).datepicker({                        



            changeMonth: true,



            changeYear: true,



            format: 'mm/dd/yyyy'                       



          }).datepicker("show");



    });



    });



    



    $('#bankstatus').on('change', function()



        {   



             //otherid,insurancecompanyid,employeeuserid,vendorid



             //Client,EE-User,Vendor,Other



             var thisss=$('#bankstatus').val();



             if(thisss =='Close')



             {



                 $('#closeDate').show();



                 $('#closeNote').show();



                 $('#openNote').hide();



             }else{



                 $('#closeDate').hide();



                 $('#closeNote').hide();



                 $('#openNote').show();



             }



         });



    $('#edit_bankstatus').on('change', function()



        {   



             //otherid,insurancecompanyid,employeeuserid,vendorid



             //Client,EE-User,Vendor,Other



             var thisss=$('#edit_bankstatus').val();



             if(thisss =='Close')



             {



                 $('#edit_closeDate').show();



                 $('#edit_closeNote').show();



                 $('#edit_openNote').hide();



             }else{



                 $('#edit_closeDate').hide();



                 $('#edit_closeNote').hide();



                 $('#edit_openNote').show();



             }



         });



         



    $('#card_bankstatus').on('change', function()



        {   



             //otherid,insurancecompanyid,employeeuserid,vendorid



             //Client,EE-User,Vendor,Other



             var thisss=$('#card_bankstatus').val();



             if(thisss =='Close')



             {



                 $('#cardCloseDate').show();



             }else{



                 $('#cardCloseDate').hide();



             }



         });



    



    $('#edit_card_bankstatus').on('change', function()



        {   



             //otherid,insurancecompanyid,employeeuserid,vendorid



             //Client,EE-User,Vendor,Other



             var thisss=$('#edit_card_bankstatus').val();



             if(thisss =='Close')



             {



                 $('#editCardCloseDate').show();



             }else{



                 $('#editCardCloseDate').hide();



             }



         });



    $('#loan_status').on('change', function()



        {   



             //otherid,insurancecompanyid,employeeuserid,vendorid



             //Client,EE-User,Vendor,Other



             var thisss=$('#loan_status').val();



             if(thisss =='Close')



             {



                 $('#loanCloseDate').show();



             }else{



                 $('#loanCloseDate').hide();



             }



         });



</script>







<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.js"></script>



<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.2/dist/additional-methods.js"></script>







<script type="text/javascript">



    $( document ).ready(function() {



        $(".agent_position_select").trigger('change');



    });



        $(document).ready(function() {



            $('#adminform').validate({ // initialize the plugin



                rules: {



                    sos_certi_one: {



                        extension: "pdf",



                        maxsize: 2000000,



                    },



                    sos_certi_two: {



                        extension: "pdf",



                        maxsize: 2000000,



                    },



                    'agent_fname1[]':{



                        required: true



                    },



                    'agent_lname1[]':{



                        required: true



                    },



                    'agent_position[]':{



                        required: true



                    },



                    'agent_per[]':{



                        required: true,



                        number: true,



                        max:100.00,



                    },



                    'total':{



                        max:100.00,



                        min:100.00,



                    }



                },



                messages: {



                    sos_certi_one: {



                        extension: "File Format must be PDF.",



                        maxsize:" Please choose Image less than 2MB",



                    },



                    sos_certi_two: {



                        extension: "File Format must be PDF.",



                        maxsize:" Please choose Image less than 2MB",



                    },



                    'agent_fname1[]':{



                        required: "Please enter First Name"



                    },



                    'agent_lname1[]':{



                        required: "Please enter Last Name"



                    },



                    'agent_position[]':{



                        required: "Please select Position"



                    },



                    'agent_per[]':{



                        required: "Please enter Percentage"



                    },



                    'total':{                        



                        max: 'Please enter maximum 100 percentage',



                        min: 'Please enter minimum 100 percentage',



                    }



                   



                },



                submitHandler: function(form){

                    

            if($('#tabtoredirect1').val() == '1'){



                

                var insertCertificateDataRoute = '{{ route('adminprofile.updateCompanyInfo',Auth::user()->id)}}';





                    $.ajax({



                            type: "post",



                            url: insertCertificateDataRoute,



                            dataType: "json",                            



                            data: new FormData(form),



                            cache:false,



                            contentType: false,



                            processData: false,



                            success: function (data) {



                             



                            $('#alerts').modal('hide');

                            $('#alertss1').modal('hide');



                            $('#alertss').modal('show');

                              setTimeout(function(){ 

                                    var redirect_tab = $('#redirect_tab').val();

                                     window.location.href = '{{url("Ganesh-Admin/profile?tab=")}}'+redirect_tab;

                                }, 5000);

                            var vf = $('#text1').val('');





                            },



                            error: function (data) {



                            $('#alerts').modal('hide');

                            $('#alertss').modal('hide');

                            $('#alertss1').modal('hide');



                            location.reload();



                            }



                    });

                }



            elseif ($('#tabtoredirect2').val() == '2'){



                var insertCertificateDataRoute = '{{ route('adminprofile.updateContactInfo',Auth::user()->id)}}';





                    $.ajax({



                            type: "post",



                            url: insertCertificateDataRoute,



                            dataType: "json",                            



                            data: new FormData(form),



                            cache:false,



                            contentType: false,



                            processData: false,



                            success: function (data) {



                             



                            $('#alerts').modal('hide');

                            $('#alertss1').modal('hide');



                            $('#alertss').modal('show');

                              setTimeout(function(){ 

                                    var redirect_tab = $('#redirect_tab').val();

                                     window.location.href = '{{url("Ganesh-Admin/profile?tab=")}}'+redirect_tab;

                                }, 5000);

                            var vf = $('#text1').val('');





                            },



                            error: function (data) {



                            $('#alerts').modal('hide');

                            $('#alertss').modal('hide');

                            $('#alertss1').modal('hide');



                            location.reload();



                            }



                    });



            }elseif ($('#tabtoredirect3').val() == '3'){



            var insertCertificateDataRoute = '{{ route('adminprofile.updateSecurityInfo',Auth::user()->id)}}';

         $.ajax({



            type: "post",



            url: insertCertificateDataRoute,



            dataType: "json",                            



            data: new FormData(form),



            cache:false,



            contentType: false,



            processData: false,



            success: function (data) {



        



            $('#alerts').modal('hide');

            $('#alertss1').modal('hide');



            $('#alertss').modal('show');

              setTimeout(function(){ 

                    var redirect_tab = $('#redirect_tab').val();

                     window.location.href = '{{url("Ganesh-Admin/profile?tab=")}}'+redirect_tab;

                }, 5000);

            var vf = $('#text1').val('');



            },

            error: function (data) {



            $('#alerts').modal('hide');

            $('#alertss').modal('hide');

            $('#alertss1').modal('hide');

            location.reload();

            }

    });

    } elseif ($('#tabtoredirect5').val() == '5'){



            var insertCertificateDataRoute = '{{ route('adminprofile.updateTaxationInfo',Auth::user()->id)}}';

            $.ajax({



            type: "post",



            url: insertCertificateDataRoute,



            dataType: "json",                            



            data: new FormData(form),



            cache:false,



            contentType: false,



            processData: false,



            success: function (data) {



            



            $('#alerts').modal('hide');

            $('#alertss1').modal('hide');



            $('#alertss').modal('show');

            setTimeout(function(){ 

                    var redirect_tab = $('#redirect_tab').val();

                    window.location.href = '{{url("Ganesh-Admin/profile?tab=")}}'+redirect_tab;

                }, 5000);

            var vf = $('#text1').val('');



            },

            

            error: function (data) {

            $('#alerts').modal('hide');

            $('#alertss').modal('hide');

            $('#alertss1').modal('hide');



            location.reload();



            }



            });



            }elseif ($('#tabtoredirect6').val() == '6'){

            



        var insertCertificateDataRoute = '{{ route('adminprofile.updateLicenceInfo',Auth::user()->id)}}';

        $.ajax({



        type: "post",



        url: insertCertificateDataRoute,



        dataType: "json",                            



        data: new FormData(form),



        cache:false,



        contentType: false,



        processData: false,



        success: function (data) {







        $('#alerts').modal('hide');

        $('#alertss1').modal('hide');



        $('#alertss').modal('show');

        setTimeout(function(){ 

                var redirect_tab = $('#redirect_tab').val();

                window.location.href = '{{url("Ganesh-Admin/profile?tab=")}}'+redirect_tab;

            }, 5000);

        var vf = $('#text1').val('');





        },



        error: function (data) {



        $('#alerts').modal('hide');

        $('#alertss').modal('hide');

        $('#alertss1').modal('hide');



        location.reload();



        }



        });



        } else if ($('#tabtoredirect8').val() == '8'){

            



        var insertCertificateDataRoute = '{{ route('adminprofile.updateOtherInfo',Auth::user()->id)}}';

        $.ajax({



        type: "post",



        url: insertCertificateDataRoute,



        dataType: "json",                            



        data: new FormData(form),



        cache:false,



        contentType: false,



        processData: false,



        success: function (data) {







        $('#alerts').modal('hide');

        $('#alertss1').modal('hide');



        $('#alertss').modal('show');

        setTimeout(function(){ 

                var redirect_tab = $('#redirect_tab').val();

                window.location.href = '{{url("Ganesh-Admin/profile?tab=")}}'+redirect_tab;

            }, 5000);

        var vf = $('#text1').val('');





        },



        error: function (data) {



        $('#alerts').modal('hide');

        $('#alertss').modal('hide');

        $('#alertss1').modal('hide');



        location.reload();



        }



        });



        } else if ($('#tabtoredirect4').val() == '4'){



        var insertCertificateDataRoute = '{{ route('adminprofile.updateFormationInfo',Auth::user()->id)}}';

        $.ajax({



        type: "post",



        url: insertCertificateDataRoute,



        dataType: "json",                            



        data: new FormData(form),



        cache:false,



        contentType: false,



        processData: false,



        success: function (data) {







        $('#alerts').modal('hide');

        $('#alertss1').modal('hide');



        $('#alertss').modal('show');

        setTimeout(function(){ 

                var redirect_tab = $('#redirect_tab').val();

                window.location.href = '{{url("Ganesh-Admin/profile?tab=")}}'+redirect_tab;

            }, 5000);

        var vf = $('#text1').val('');





        },



        error: function (data) {



        $('#alerts').modal('hide');

        $('#alertss').modal('hide');

        $('#alertss1').modal('hide');



        location.reload();



        }



        });



        }





        }



            });



        });



</script>

<script>

$("#ins_profile_typename").change(function () {

        var end = this.value;

        if(end=='Agency')

        {

             $('.Agentshowfiled').hide();

             $('.Agencyshowfiled').show();

        }else{

            $('.Agentshowfiled').show();

            $('.Agencyshowfiled').hide();

        }   

    });



$("#profession_license_typenew").change(function () {

        var end1 = this.value;

        if(end1=='Agency')

        {

             $('.profess_type_license1').hide();

             $('.profess_type_license2').show();

        }else{

            $('.profess_type_license1').show();

            $('.profess_type_license2').hide();

        }   

    });

$("#editprofession_license_typenew").change(function () {

        var end2 = this.value;

        if(end2=='Agency')

        {

             $('.profess_type_license1').hide();

             $('.profess_type_license2').show();

        }else{

            $('.profess_type_license1').show();

            $('.profess_type_license2').hide();

        }   

    });



$("#profession_license_typedemo").change(function () {

        var end4 = this.value;

        if(end4=='Agency')

        {

             $('.profess_type_license1line').hide();

             $('.profess_type_license2line').show();

        }else{

            $('.profess_type_license1line').show();

            $('.profess_type_license2line').hide();

        }   

    });

    </script>

<script>

    $('#addContactInfo').click(function() { 

        // Get form field values

        var type = $('#ins_profile_typename').val();

        var fname = $('#firstname').val();

        var lname = $('#lastname').val();

        var legalname = $('#legalname').val();



        // Validate inputs based on type

        if (type == 'Agent') {

            if (fname == '') {

                alert('Please enter firstname!');

                return;

            }

        } else if (type == 'Agency') {

            if (legalname == '') {

                alert('Please enter Legalname!');

                return;

            }

        } else {

            alert('Invalid profile type selected!');

            return;

        }



        // Setup CSRF token for Laravel

        $.ajaxSetup({

            headers: {

                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

            }

        });



        // AJAX request to submit data

        $.ajax({

            url: "{{ route('profile.addagentanyde') }}",

            type: "POST",

            data: {

                fname: fname,

                lname: lname,

                legalname: legalname,

                type: type

            },

            success: function(response) {

                // Hide modal and reload page on success

                $('#addContact').modal('hide');

                location.reload();

            },

            error: function(xhr, status, error) {

                // Handle potential errors

                alert('An error occurred: ' + error);

            }

        });

    });

</script>



<script>



$('#btn_professional_addsavedata').click(function() {

            var profession_state = $('#profession_state').val();

            var profession_license_typenew = $('#profession_license_typenew').val();

            if(profession_license_typenew=="Agent")

            {

                var profession_license_typeagentname = $('.profession_license_typeagentname').val();

            }else{

                var profession_license_typeagentname = $('.profession_license_typeagentname1').val();

            }

            

            var professional = $('#professional').val();

            var profession_license = $('#profession_license').val();

            var profession_epr_date = $('#profession_epr_date').val();

            var profession_Expiration_date = $('#profession_Expiration_date').val();

            var profession_note = $('#profession_note').val();

            var admin_id=$('#admin_id').val();

            

            if (profession_state == null || profession_license_typenew == null || profession_license_typenew == null || professional == null || profession_license == null || profession_epr_date == "" || profession_Expiration_date == "") {

                alert("Please Fill All Required Field");

                return false;

            } else {

                

                $.ajaxSetup({

                    headers: {

                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                    }

                });

                $.ajax({

                    url: "{{ route('profile.addContactInsurance') }}",

                    type: "post",

                    data: {

                        profession_state: profession_state,

                        profession_license_typenew: profession_license_typenew,

                        profession_license_typeagentname :profession_license_typeagentname,

                        professional:professional,

                        profession_license:profession_license,

                        profession_epr_date:profession_epr_date,

                        profession_Expiration_date:profession_Expiration_date,

                        profession_note:profession_note,

                        admin_id:admin_id,

                    },

                    // dataType: "json",

                    success: function(response) {

                        $('#addContactInsurance').modal('hide');

                        location.reload();                  



                    }

                });

            }    

            

        });



        $('#editbtn_professional_addsavedata').click(function() { 

            var profession_state = $('#editprofession_state').val(); 

            var professiontype = $('#editprofessiontype').val();

            var professional = $('#editprofession').val();

            var profession_priority = $('#editprofession_priority').val();

            var profession_license_typenew = $('#editprofession_license_typenew').val();

            if(profession_license_typenew=="Agent")

            {

                var profession_license_typeagentname = $('.profession_license_typeagentname').val();

            }else{

                var profession_license_typeagentname = $('.profession_license_typeagentname1').val();

            }

            var profession_license = $('#editprofession_license').val();

            var profession_epr_date = $('#editprofession_epr_date').val();

            var profession_Expiration_date = $('#editprofession_Expiration_date').val();

            var profession_note = $('#editprofession_note').val();

            var admin_id=$('#editadmin_id').val();

             var id=$('#editlinceinsurcace').val();

           

                $.ajaxSetup({

                    headers: {

                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                    }

                });

                $.ajax({

                    url: "{{ route('profile.editContactInsurance') }}",

                    type: "post",

                    data: {

                        profession_state: profession_state,

                        profession_license_typenew: profession_license_typenew,

                        profession_license_typeagentname :profession_license_typeagentname,

                        professional:professional,

                        profession_license:profession_license,

                        profession_epr_date:profession_epr_date,

                        profession_Expiration_date:profession_Expiration_date,

                        profession_note:profession_note,

                        admin_id:admin_id,

                        id:id,

                    },

                    // dataType: "json",

                    success: function(response) {

                        $('#editCommission').modal('hide');

                        location.reload();                  

                    }

                });

        });



$('#checkdropdowndata').change(function() {



    var profession_state = $('#profession_state').val();

    var profession_license_typenew = $('#profession_license_typenew').val();

    var profession_license_agentname = $('#checkdropdowndata').val();



    $.ajaxSetup({

    headers: {

    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

    }

    });

    $.ajax({

    url: "{{ route('profile.addContactInscheckpofes') }}",

    type: "post",

    data: {

    profession_state: profession_state,

    profession_license_typenew: profession_license_typenew,

    profession_license_agentname :profession_license_agentname,



    },

    success: function(response) {

    $('#profession').html(response.result);

    }

    });



});



$('#checkdropdowndata1').change(function() {



    var profession_state = $('#profession_state').val();

    var profession_license_typenew = $('#profession_license_typenew').val();

    var profession_license_agentname = $('#checkdropdowndata1').val();



    $.ajaxSetup({

    headers: {

    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

    }

    });

    $.ajax({

    url: "{{ route('profile.addContactInscheckpofes1') }}",

    type: "post",

    data: {

    profession_state: profession_state,

    profession_license_typenew: profession_license_typenew,

    profession_license_agentname :profession_license_agentname,



    },

    success: function(response) {

    $('#profession').html(response.result);

    }

    });



});



$('#editcheckdropdowndata').change(function() {



    var profession_state = $('#editprofession_state').val();  

    var profession_priority = $('#editprofession_priority').val(); 

    var professiontype = $('#editprofessiontype').val();

    var professional = $('#editprofession').val();

    var profession_license_typenew = $('#editprofession_license_typenew').val();

    var profession_license_agentname = $('#editcheckdropdowndata').val();



    $.ajaxSetup({

    headers: {

    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

    }

    });

    $.ajax({

    url: "{{ route('profile.addContactInscheckpofes') }}",

    type: "post",

    data: {

    profession_state: profession_state,

    profession_license_typenew: profession_license_typenew,

    profession_license_agentname :profession_license_agentname,



    },

    success: function(response) {

    $('#editprofessiondetails1').hide();

    $('#editprofessiondetails1').show();



    $('#editprofessiondetails1').html(response.result);

    }

    });



});



$('#editcheckdropdowndata1').change(function() {



    var profession_state = $('#editprofession_state').val();   

    var professiontype = $('#editprofessiontype').val();

    var profession_priority = $('#editprofession_priority').val();

    var professional = $('#editprofession').val();

    var profession_license_typenew = $('#editprofession_license_typenew').val();

    var profession_license_agentname = $('#editcheckdropdowndata1').val();



    $.ajaxSetup({

    headers: {

    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

    }

    });

    $.ajax({

    url: "{{ route('profile.addContactInscheckpofes1') }}",

    type: "post",

    data: {

    profession_state: profession_state,

    profession_license_typenew: profession_license_typenew,

    profession_license_agentname :profession_license_agentname,



    },

    success: function(response) {

    $('#editprofessiondetails1').html(response.result);

    }

    });



});

</script>

<script>

$(document).ready(function() {

    window.getCommission = function(id) {

            $.ajaxSetup({

                headers: {

                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                }

            });

            $.ajax({

                type: "post",

                url: "{{ route('editInsuranceLicense') }}",

                data: {

                    id: id

                },

                success: function(data) {

                    console.log(data);

                    $('#editprofession_state').val(data['profession_state']);     

                    $('#editprofessiontype').val(data['professiontype']);

                    $('#editprofession_priority').val(data['profession_priority']);

                    $('#editprofession').val(data['professional']);

                    $('#editprofession_license_typenew').val(data['profession_license_type']);

                    if(data['profession_license_type']=='Agent')

                    {

                        $('.profess_type_license1').show();

                         $('#editcheckdropdowndata').val(data['profession_license_typeagentname']);

                    }

                    if(data['profession_license_type']=='Agency')

                    {

                        $('.profess_type_license2').show();

                         $('#editcheckdropdowndata1').val(data['profession_license_typeagentname']);

                    }

                    if(data.licensecopy)

                    {

                        $('#license_copy2').show();

                    }

                    else

                    {

                        $('#license_copy2').hide();

                    }

                    if(data.editlic == "on"){

                    $('#editlic').prop('checked', true);

                    $('.license_copy').hide();

                    $('.editlic').show();

                    } else {

                    if(data.editlic == "" || data.licensecopy == ""){

                    $('.editlic').show();

                    $('.license_copy').show();

                    } else {

                    $('.license_copy').show();

                    $('.editlic').hide();

                    $('#editlic').prop('checked', false);

                    }

                    }

                    $('#fileLabel2').html(data.licensecopy);

                    $('#license_copy2').attr('num',data.id);

                    $('#editprofession_license').val(data['profession_license']);

                    $('#editprofession_epr_date').val(data['profession_epr_date']);

                    $('#editprofession_Expiration_date').val(data['profession_Expiration_date']);

                    $('#editprofession_note').val(data['profession_note']);

                    



                    $('#editadmin_id').val(data['admin_id']);

                    $('#editlinceinsurcace').val(data['id']);

                    $('#editCommission').modal('show');

                }

            });

        }

    });

</script>

<script>    

        var table10category = $('#sampleTable3categroy').DataTable( {

                    dom: 'Bfrtip',

                    "oLanguage": { "sSearch": "Search" },

                    "autoWidth": false,

                    "columnDefs": [ {

                        "searchable": true,

                                           },

                    {

                        "searchable": false,

                   }

                    ],

                    "columns": [

                      { "width": '1%' },

                    

                  ],

               

                   



                } );

        var table10category = $('#sampleTable3categroyagentlist').DataTable( {

                      dom: 'frtip',

                    "oLanguage": { "sSearch": "Search" },

                     "autoWidth": false,

                    "columnDefs": [ {

                        "searchable": true,

                        "orderable": true,

                        "targets": [1]

                    },

                    {

                        "searchable": false,

                        "orderable": false,

                        "targets": [0]

                    }

                ],

                "order": [[ 1, 'asc' ]],

                    buttons: [

                        {

                            extend:    'copyHtml5',

                            text:      '<img src="{{s3_public_url('admincss/img/icon_copy.png') }}" alt="Copy">',

                            titleAttr: 'Copy',

                            exportOptions: {

                                columns: "thead th:not(.noExport)"

                            }

                        },

                        {

                            extend:    'excelHtml5',

                            text:      '<img src="{{s3_public_url('admincss/img/icon_xlsx.png')}}">',

                            titleAttr: 'Excel',

                            exportOptions: {

                                columns: "thead th:not(.noExport)"

                            }

                        },

                        {

                            extend:    'csvHtml5',

                            text:      '<img src="{{s3_public_url('admincss/img/icon_csv.png')}}">',

                            titleAttr: 'CSV',

                            exportOptions: {

                                columns: "thead th:not(.noExport)"

                            }

                        },

                        {

                            extend:    'pdfHtml5',

                            text:      '<img src="{{s3_public_url('admincss/img/icon_pdf.png')}}">',

                            titleAttr: 'PDF',

                            exportOptions: {

                                columns: "thead th:not(.noExport)"

                            }

                        },

                        {

                            extend:    'print',

                            text:      '<img src="{{s3_public_url('admincss/img/icon_print.png')}}">',

                            titleAttr: 'Print',

                            exportOptions: {

                                columns: "thead th:not(.noExport)"

                            }

                        }

                    ]

               

               

                   



                } );

                 

        </script>

        <style type="text/css">

            .select2-container--default .select2-selection--single .select2-selection__rendered {



            font-size: 16px !important;



            padding-left: 0px;



            margin-top: -1px;



        }







        .select2-container--default.select2-container--focus .select2-selection--multiple,



        .select2-container--default .select2-search--dropdown .select2-search__field {



            border-color: #3c8dbc !important;



            border: 2px solid #2fa6f2;



            border-radius: 4px;



        }







        .select2-container--default .select2-selection--single {







            background-color: #fff;



            border-radius: 4px;



            mborder: 2px solid #2fa6f2;



        }







        .select2-container--default .select2-selection--multiple {



            border: 2px solid #2fa6f2;



        }



        .select2-container {







            width: 100% !important;







        }



        </style>

        <script>

     function myFunction() {

          var x = document.getElementById("newpasspassword");

          if (x.type === "password") {

            x.type = "text";

          } else {

            x.type = "password";

          }

        }

</script>

<script>

    $(document).on('click', '.updateaprofileagent', function() {

    var id = $(this).data('id'); // Assuming you have data-id attribute in your HTML

    var firstname = $('#firstname').val();

    var lastname = $('#lastname').val();

    var legalname = $('#legalname').val();



    $.ajax({

        url: "{{ route('updateaprofileagent') }}",

        method: "POST",

        data: {

            id: id,

            firstname: firstname,

            lastname: lastname,

            legalname: legalname,

            _token: '{{ csrf_token() }}' // Include CSRF token for security

        },

        success: function(data) {

            if (data.message === 'Your Record Update Successfully') {

                alert('Record Updated Successfully');

                location.reload();

            } else {

                alert('Failed to Update Record');

            }

        },

        

    });

});



    var loadFile = function(event) {

    var output = document.getElementById('output');

    output.src = URL.createObjectURL(event.target.files[0]);

    output.onload = function() {

      URL.revokeObjectURL(output.src) // free memory

    }

  };

  $(document).ready(function() {

    $(document).on('click','.removeButton',function(e) {

        var inputContainer = document.querySelector(".input-container");

        var target = e.target;

        var data=$(target).attr('data-id');



        var editInput = document.getElementById("editInput_"+ data);



        $('#editInput_'+data).show();

    });

});



$('#profession_save').click(function(){



var profession = $('#profession_name').val();



$.ajax({



    type: "post",



    url: "{!!route('profile.profession')!!}",



    dataType: "json",



    data: $('#profession_form').serialize(),



    success: function (data) {



        console.log(data['status']);



        if(data['status']=="Message"){



            alert(data['Msg']);



            $('#ProfessionNameAddModal').modal('hide');



            $("#profession_name").val('');



        }else{



            $('.profession_option').append('<option value=' + profession + '>' + profession + '</option>');



            $('#professionForDelete').append('<div id="cur_' + data["id"] + '" class="col-md-12" style="border:1px solid;background:#def9ff;">' +



                '<div class="col-md-12" style="margin-top: 7px;margin-bottom:5px;">' +



                '<a class="deleteprofession" style="color:#000;" id="' + data["id"] + '">' + data["name"] +



                '<span class="pull-right"><i class="fa fa-trash" style="padding: 1px 6px!important;"></i></span>' +



                '</a></div></div>');



            $('#ProfessionNameAddModal').modal('hide');



            $("#profession_name").val('');



        }



    },



    error: function (data) {



        alert("Error")



    }



});



});



$(document).on('click', '.deleteprofession', function () {



var id = $(this).attr('id');//alert();



if (confirm("Are you sure you want to Delete this data?")) {



$.ajax({



    url: "{{route('profile.professionDelete')}}",



    mehtod: "get",



    data: {id: id},



    success: function (data) {



        var json = JSON.parse(data);



        //console.log(json);



        $('.profession_option').empty();



        $('#professionForDelete').empty();



        $('.profession_option').append('<option value="">Select</option>');



        for (var i = 0; i < json.length; i++) {



            console.log("name : " + json[i]['newopt']);



            $('.profession_option').append('<option value=' + json[i]['name'] + '>' + json[i]['name'] + '</option>');



            $('#professionForDelete').append('<div id="cur_' + json[i]['id'] + '" class="col-md-12" style="border:1px solid;background:#def9ff;">' +



                '<div class="col-md-12" style="margin-top: 7px;margin-bottom:5px;">' +



                '<a class="deleteprofession" style="color:#000;" id="' + json[i]['id'] + '">' + json[i]['name'] +



                '<span class="pull-right"><i class="fa fa-trash" style="padding: 1px 6px!important;"></i></span>' +



                '</a></div></div>');



        }



        $('#ProfessionNameRemoveModal').modal('hide');



    }



})



} else {



return false;



}



});



$(document).on('click','.basicExampleModal2_update' , function() {

     var id = $(this).attr('data-id');

     var name = $(this).attr('data-name');

     var types = $(this).attr('data-types');

     var period = $(this).attr('data-period');



     $('#professionid').val(id);

     $('#professionname').val(name);

     $('#profession_types').val(types);

     $('#professionperiod').val(period);

     

  });





$(document).ready(function () {

        $('.addopt2_update').click(function () {

       

            var professionid = $('#professionid').val();

            var professionname = $('#professionname').val();

            var profession_types = $('#profession_types').val();

            var professionperiod = $('#professionperiod').val();



            $.ajax({

                type: 'POST',

                url: '{{ route('profession-update') }}',

                data: {

                    '_token': $('input[name=_token]').val(),

                    'professionid': professionid,

                    'professionname': professionname,

                    'profession_types': profession_types,

                    'professionperiod': professionperiod,

                },

                success: function (data) {

                    if (data.status === 'success') {

                        alert('Professions updated successfully!');

                         $("#serv1111").load(" #serv1111 > *");

                          $('#per_' + professionid).text(professionname);



                         $('#basicExampleModal2_update').modal('hide');

                    } else {

                        console.error('Error updating method of payment');

                    }

                },

                error: function () {

                    console.error('AJAX request failed');

                }

            });

        });

         

    });



$('#lic_required').on('change', function() {

    



    if ( this.value == '1')



    {



      $(".show_business_lic1").hide();



      $(".showlicesdetails").show();



  }



  else if(this.value == '2')



  {



      $(".showlicesdetails").hide();



      $(".show_business_lic1").hide();



  } else {

       $(".show_business_lic1").show();



      $(".showlicesdetails").hide();



  }



});



    $("#pro_license_required").change(function () {

        var end1= this.value;

        

        if(end1=='1')

        {

            $('.ProfessionalLicenseshow').show();

        }

        else if(end1=='0')

        {

             $('.ProfessionalLicenseshow').hide();

        }

    });



</script>



<style type="text/css">

input[type="radio"] {

  

  -webkit-appearance: none;

  -moz-appearance: none;

  appearance: none;

  display: inline-block;

  width: 25px;

  height: 25px;

  padding: 6px;



  background-clip: content-box;

  border: 2px solid #bbbbbb;

  background-color: #e7e6e7;

  border-radius: 50%;

}



input[type="radio"]:checked {

  background-color: #008000;

}

.modal-body{

    width: 100%;

}





#addLicenseTable_IND input[type='checkbox'] {

    accent-color: green;

}

/* #addLicenseTable_USA input[type='checkbox'] {

    accent-color: green;

} */

.error {

    color: red !important;

}



a.tab_click.new_color1 {

    border-color: #075387;

    color: #075387;

    background-color: #0cd1f1 !important;

}



.nav-tabs > li.active > a{

    background-color: #075387 !important;

}



.form-tab.row1 {

    display: flex;

    justify-content: center;

}



.new_set {

    float: left;

    width: 68% !important;

    margin-left: 16% !important;

    margin-right: 20% !important;

}



.form-tab.row2 {

    display: flex;

    justify-content: space-evenly;

}



.custom_set{

    padding: 0px !important;

    width: 57% !important;

    margin-left: 16% !important;

    margin-right: 20% !important;

}



.cu_ad{

    justify-content: space-between !important;

}

@media(max-width:1180px){

    .cus_butt{

        display: flex;

    justify-content: center;

    }

}



@media (max-width:1200px){

    .new_set {

    float: left;

    width: 95% !important;

    margin-left: 3% !important;

    margin-right: 20% !important;

}

}

@media (max-width:832px){

.screen_icon{

    margin-left: -50px !important;

}

}

@media (max-width:650px){

    .new_set {

    float: left;

    width: 100% !important;

    margin-left: 0% !important;

    margin-right: 20% !important;

    }

    .form-tab.row2 {

    display: flex;

    justify-content: space-evenly;

    align-content: center;

    flex-wrap: wrap;

}

.cust_width {

    width: 30% !important;

}



.cust_width2 {

    width: 70% !important;

}



.form-tab.row1 {

    display: flex;

    flex-wrap: wrap;

    align-items: center;

    align-content: center;

}



.col-md-2.cust_width2 {

    margin: 0 !important;

}



label.col-md-2.cust_width {

    padding-bottom: 18px !important;

}

}







</style>

<script>



    $(document).ready(function() {



        $(document).on('change', '#typeofservice', function() {



            var id = $(this).val(); 



            var statename = $('#state_id_2').val(); 

            

           $.get('{{ url('/getfaderalsss') }}?id='+id+'&statename='+statename, function(data) { 

            

                if (data == '') {



                   $('#type_form_file2').val('');                   



                   $('#extension_due_date_2').val('');                   



                   $('#due_date_2').val('');   



                   $("#due_datem").empty(); 



                   $("#form_authority_1").empty(); 



                   $.each(data, function(index, subcatobj) {



                    $('#form_authority_1').val(subcatobj.formname_state);



                    $('#due_datem').val(subcatobj.due_date_state);



                    $('#country_id').append('<option value="' + subcatobj.state +'</option>');



                })



               }



               else{



                $("#due_datem").empty(); 



                $("#form_authority_1").empty(); 



                $.each(data, function(index, subcatobj) {



                   $('#type_form_file2').val(subcatobj.formname);                   



                   $('#extension_due_date_2').val(subcatobj.extension_due_date);                   



                   $('#due_date_2').val(subcatobj.due_date);                   



                   $('#form_authority_1').val(subcatobj.formname_state);



                   $('#due_datem').val(subcatobj.due_date_state);



                   $('#country_id').append('<option value="' + subcatobj.state +'</option>');



               })   



            }



        });



        });



    });



    $('#typeofservice').on('change', function() 



        {



            var state=$("#state_id_2").val();



            var typeofcorp=$("#typeofservice").val();



            $.ajax({



                type: "post",



                url: "{{route('adminprofile.getfederaldata')}}",



                dataType: "json",



                data: {'state': state,'typeofcorp': typeofcorp},



                success: function(data){



                },



                error: function(xhr, status, error){



                }



            });



            $("#typeofcorp").val(typeofcorp);    



        });





$('#typeofcorp').on('change', function () {

    var value = $(this).val(); // Get the selected value



    // Debugging

    console.log("Selected Value: ", value);



    // Check the appropriate radio button based on the selected value

    if (value == "C Corporation" || value == "S Corporation") {

        $('#corporation').prop('checked', true);

        $('.corporation-certi').show();

        $('.llc-certi').hide();

    } else if (value == "Double Member LLC" || value == "Single Member LLC") {

        $('#corporation1').prop('checked', true);

        $('.corporation-certi').hide();

        $('.llc-certi').show();

    } else {

        // Optional: Reset the radio buttons if no matching value

        $('input[name="corporation"]').prop('checked', false);

        $('.corporation-certi').show();

        $('.llc-certi').hide();

    }

});

</script>

<script>

    $(document).ready(function() {

        



        var totalPercentage = parseFloat($("#total").attr('data-totalvalue').replace('%', ''));

       

        $("#agent_per22").on('input', function() {

            var agentPer = parseFloat($(this).val());



            if (isNaN(agentPer)) {

                agentPer = 0;

            }



            var newTotalPercentage = totalPercentage + agentPer;

           

            



             var remainingPercentage = 100 - totalPercentage;

            if (newTotalPercentage > 100) {

                alert("Remaining percentage is "  +  remainingPercentage.toFixed(2) + "%");

                $(this).val('');

            } else {

                $('#total').val(newTotalPercentage.toFixed(2) + "%");

                if (newTotalPercentage === 100) {

                    $('#t1').hide();

                    $('#t2').hide();

                } else {

                    $('#t1').hide();

                    $('#t2').show();

                }

            }

        });

    });

</script>

<script>

$(document).ready(function() {

    $('input[name="agent_per"]').on('blur', function() {

        var value = parseFloat($(this).val());

        if (!isNaN(value)) {

            $(this).val(value.toFixed(2));

        }

    });

});

</script>

<script>

  $(function() {

    $(".opendate").datepicker({

      dateFormat: "mm/dd/yy" 

    });



  });

</script>

<script>

   document.getElementById("togglePassword").addEventListener("click", function() {

    var passwordField = document.getElementById("passwordField");

    if (passwordField.type === "password") {

        passwordField.type = "text";

    } else {

        passwordField.type = "password";

    }

});

</script>

<script>



        function checkasterisk(value) {

            if (value == "agent_fnam" || value == "agent_lnam") {

                var agent_fnam = $('#agent_fnam').val();

                var agent_lnam = $('#agent_lnam').val();

                if (agent_fnam.length > 0 && agent_lnam.length > 0) {

                    $('.purchase_estimate').hide();

                } else {

                    $('.purchase_estimate').show();

                }

            }

            else if (value == "effective_date_1" || value == "agent_per22") {

                var effective_date_1 = $('#effective_date_1').val();

                var agent_per22 = $('#agent_per22').val();

                if (effective_date_1.length > 0 && agent_per22.length > 0) {

                    $('.date-asteriskagent6').hide();

                } else {

                    $('.date-asteriskagent6').show();

                }

            }

        }

        $(document).ready(function() {

            $('#agent_fnam').on('input', function() {

                checkasterisk('agent_fnam');

            });

            $('#agent_lnam').on('input', function() {

                checkasterisk('agent_lnam');

            });

             $('#effective_date_1').on('change', function() {

                checkasterisk('effective_date_1');

            }); 

            $('#agent_per22').on('input', function() {

                checkasterisk('agent_per22');

            }); 

        });   



        $('.agent1').keyup(function(e) {

        $('.purchase_estimate_date-asteriskagent1').hide();

    });

        $('.agent2').keyup(function(e) {

        $('.purchase_estimate_date-asteriskagent2').hide();

    });

        $('.agent3').keyup(function(e) {

        $('.purchase_estimate_date-asteriskagent3').hide();

    });

        $('.agent4').change(function(e) {

        $('.purchase_estimate_date-asteriskagent4').hide();

    });

         $('.agent5').keyup(function(e) {

        $('.purchase_estimate_date-asteriskagent5').hide();

    });

          $('.agent6').change(function(e) {

        $('.purchase_estimate_date-asteriskagent6').hide();

    });

           $('.agent7').change(function(e) {

        $('.purchase_estimate_date-asteriskagent7').hide();

    });

     $('.profession1').change(function(e) {

        $('.purchase_estimate_date-asteriskprofession1').hide();

    });

     $('.profession2').change(function(e) {

        $('.purchase_estimate_date-asteriskprofession2').hide();

    });

     $('.profession3').keyup(function(e) {

        $('.purchase_estimate_date-asteriskprofession3').hide();

    });

     $('.profession4').change(function(e) {

        $('.purchase_estimate_date-asteriskprofession4').hide();

    });

     $('#professiontype').change(function(e) {

        $('.purchase_estimate_date-asteriskprofessiontype').hide();

    });

     $('#bank_name').change(function(e) {

        $('.purchase_estimate_date-asteriskbank_name').hide();

    });

     $('#nick_name').keyup(function(e) {

        $('.purchase_estimate_date-asterisknick_name').hide();

    });

     $('#fourdigit').keyup(function(e) {

        $('.purchase_estimate_date-asteriskfourdigit').hide();

    });

     $('#statement').change(function(e) {

        $('.purchase_estimate_date-asteriskstatement').hide();

    });

     $('#bankstatus').change(function(e) {

        $('.purchase_estimate_date-asteriskbankstatus').hide();

    });

     $('#opendate').change(function(e) {

        $('.purchase_estimate_date-asteriskopendate').hide();

    });

    $('.notes1').keyup(function(e) {

        $('.purchase_estimate_date-asterisknotes1').hide(); 

    });

     $('#closedate').change(function(e) {

        $('.purchase_estimate_date-asteriskclosedate').hide();

    });

    $('#stubs').change(function(e) {

        $('.purchase_estimate_date-asteriskstubs').hide();

    });

     $('.card1').change(function(e) {

        $('.purchase_estimate_date-asteriskcard1').hide();

    });

      $('.card2').keyup(function(e) {

        $('.purchase_estimate_date-asteriskcard2').hide();

    });

       $('.card3').keyup(function(e) {

        $('.purchase_estimate_date-asteriskcard3').hide();

    });

        $('.card4').change(function(e) {

        $('.purchase_estimate_date-asteriskcard4').hide();

    });

         $('.card5').change(function(e) {

        $('.purchase_estimate_date-asteriskcard5').hide();

    });

    $('.loan1').change(function(e) {

        $('.purchase_estimate_date-asteriskloan1').hide();

    });

     $('.loan2').keyup(function(e) {

        $('.purchase_estimate_date-asteriskloan2').hide();

    });

      $('.loan3').keyup(function(e) {

        $('.purchase_estimate_date-asteriskloan3').hide();

    });

       $('.loan4').change(function(e) {

        $('.purchase_estimate_date-asteriskloan4').hide();

    });

        $('.loan5').change(function(e) {

        $('.purchase_estimate_date-asteriskloan5').hide();

    });

     $('.note1').change(function(e) {

        $('.purchase_estimate_date-asterisknote1').hide();

    });

     $('.note2').keyup(function(e) {

        $('.purchase_estimate_date-asterisknote2').hide();

    });

     $('.note3').keyup(function(e) {

        $('.purchase_estimate_date-asterisknote3').hide();

    });

    $('#legalname').keyup(function(e) {

        $('.purchase_estimate_date-asterisklegalname').hide();

    });

     $('#firstname').keyup(function(e) {

        $('.purchase_estimate_date-asteriskfirstname').hide();

    });

    $('#card_bank_name').change(function(e) {

        $('.purchase_estimate_date-asteriskcard_bank_name').hide();

    });

     $('.nick_name').change(function(e) {

    $('.purchase_estimate_date-asteriskcard_nick_name').find('i.fa-asterisk').hide();

});

     $('#card_fourdigit').keyup(function(e) {

        $('.purchase_estimate_date-asteriskcard_fourdigit').hide();

    });

    $('#card_bankstatus').change(function(e) {

        $('.purchase_estimate_date-asteriskcard_bankstatus').hide();

    });

     $('#card_statement').change(function(e) {

        $('.purchase_estimate_date-asteriskcard_statement').hide();

    }); 

    $('#loan_status').change(function(e) {

        $('.purchase_estimate_date-asteriskloan_status').hide();

    });

     $('#types_of_loan').change(function(e) {

        $('.purchase_estimate_date-asterisktypes_of_loan').hide();

    });

    $('#loan_nick_name_select').change(function(e) {

        $('.purchase_estimate_date-asteriskloan_nick_name_select').hide();

    });

     $('#loan_statement').change(function(e) {

        $('.purchase_estimate_date-asteriskloan_statement').hide();

    }); 



    $(document).ready(function() {

    var formationDate = "{{date('m/d/Y',strtotime(Auth::user()->date_of_formation))}}";

    

    $(".opendate").on('change', function() {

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

    document.getElementById('date_of_formation').addEventListener('input', function (e) {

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



        /* document.getElementById('due_date2').addEventListener('input', function (e) {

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

        }); */



document.getElementById('profession_epr_date').addEventListener('input', function (e) {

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



        document.getElementById('profession_Expiration_date').addEventListener('input', function (e) {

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



        document.getElementById('editprofession_epr_date').addEventListener('input', function (e) {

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

        

        document.getElementById('editprofession_Expiration_date').addEventListener('input', function (e) {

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



        document.getElementById('typeofcorp_effect').addEventListener('input', function (e) {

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

var table = $('#ContactDataTablee').DataTable({



dom: 'Bfrtlip',



"columnDefs": [{



    "searchable": true,



    "orderable": true,



    "targets": [1,2]



},



{



    "searchable": false,



    "orderable": false,



    "targets": [0,3]



},



],

buttons: [



{



extend:    'copyHtml5',



text:      '<img src="{{s3_public_url('admincss/img/icon_copy.png')}}">',



titleAttr: 'Copy',



exportOptions: {



    columns: "thead th:not(.noExport)"



}



},



{



extend:    'excelHtml5',



title: 'List of Ratings',



text:      '<img src="{{s3_public_url('admincss/img/icon_xlsx.png')}}">',



titleAttr: 'Excel',



exportOptions: {



    columns: "thead th:not(.noExport)"



}



},



{



extend:    'csvHtml5',



title: 'List of Ratings',



text:      '<img src="{{s3_public_url('admincss/img/icon_csv.png')}}">',



titleAttr: 'CSV',



exportOptions: {



    columns: "thead th:not(.noExport)"



}



},



{



extend:    'pdfHtml5',



title: 'List of Ratings',



text:      '<img src="{{s3_public_url('admincss/img/icon_pdf.png')}}">',



titleAttr: 'PDF',



exportOptions: {



    columns: "thead th:not(.noExport)"



}



},



{



extend:    'print',



text:      '<img src="{{s3_public_url('admincss/img/icon_print.png')}}">',



titleAttr: 'Print',

exportOptions: {

    columns: "thead th:not(.noExport)"

}

}

]

});

</script>  



<script>

var table = $('#example').DataTable({



dom: 'Bfrtlip',



"columnDefs": [{



    "searchable": true,



    "orderable": true,



    "targets": [1,2]



},



{



    "searchable": false,



    "orderable": false,



    "targets": [0,3]



},



],

buttons: [



{



extend:    'copyHtml5',



text:      '<img src="{{s3_public_url('admincss/img/icon_copy.png')}}">',



titleAttr: 'Copy',



exportOptions: {



    columns: "thead th:not(.noExport)"



}



},



{



extend:    'excelHtml5',



title: 'List of Ratings',



text:      '<img src="{{s3_public_url('admincss/img/icon_xlsx.png')}}">',



titleAttr: 'Excel',



exportOptions: {



    columns: "thead th:not(.noExport)"



}



},



{



extend:    'csvHtml5',



title: 'List of Ratings',



text:      '<img src="{{s3_public_url('admincss/img/icon_csv.png')}}">',



titleAttr: 'CSV',



exportOptions: {



    columns: "thead th:not(.noExport)"



}



},



{



extend:    'pdfHtml5',



title: 'List of Ratings',



text:      '<img src="{{s3_public_url('admincss/img/icon_pdf.png')}}">',



titleAttr: 'PDF',



exportOptions: {



    columns: "thead th:not(.noExport)"



}



},



{



extend:    'print',



text:      '<img src="{{s3_public_url('admincss/img/icon_print.png')}}">',



titleAttr: 'Print',

exportOptions: {

    columns: "thead th:not(.noExport)"

}

}

]

});

</script> 



<script>

var table = $('#addbankinfo_table').DataTable({



dom: 'Bfrtlip',



"columnDefs": [{



    "searchable": true,



    "orderable": true,



    "targets": [1,2]



},



{



    "searchable": false,



    "orderable": false,



    "targets": [0,3]



},



],

buttons: [



{



extend:    'copyHtml5',



text:      '<img src="{{s3_public_url('admincss/img/icon_copy.png')}}">',



titleAttr: 'Copy',



exportOptions: {



    columns: "thead th:not(.noExport)"



}



},



{



extend:    'excelHtml5',



title: 'List of Ratings',



text:      '<img src="{{s3_public_url('admincss/img/icon_xlsx.png')}}">',



titleAttr: 'Excel',



exportOptions: {



    columns: "thead th:not(.noExport)"



}



},



{



extend:    'csvHtml5',



title: 'List of Ratings',



text:      '<img src="{{s3_public_url('admincss/img/icon_csv.png')}}">',



titleAttr: 'CSV',



exportOptions: {



    columns: "thead th:not(.noExport)"



}



},



{



extend:    'pdfHtml5',



title: 'List of Ratings',



text:      '<img src="{{s3_public_url('admincss/img/icon_pdf.png')}}">',



titleAttr: 'PDF',



exportOptions: {



    columns: "thead th:not(.noExport)"



}



},



{



extend:    'print',



text:      '<img src="{{s3_public_url('admincss/img/icon_print.png')}}">',



titleAttr: 'Print',

exportOptions: {

    columns: "thead th:not(.noExport)"

}

}

]

});

</script>

<script>

    var table = $('#CreditCard_Table').DataTable({



dom: 'Bfrtlip',



"columnDefs": [{



    "searchable": true,



    "orderable": true,



    "targets": [1,2]



},



{



    "searchable": false,



    "orderable": false,



    "targets": [0,3]



},



],

buttons: [



{



extend:    'copyHtml5',



text:      '<img src="{{s3_public_url('admincss/img/icon_copy.png')}}">',



titleAttr: 'Copy',



exportOptions: {



    columns: "thead th:not(.noExport)"



}



},



{



extend:    'excelHtml5',



title: 'List of Ratings',



text:      '<img src="{{s3_public_url('admincss/img/icon_xlsx.png')}}">',



titleAttr: 'Excel',



exportOptions: {



    columns: "thead th:not(.noExport)"



}



},



{



extend:    'csvHtml5',



title: 'List of Ratings',



text:      '<img src="{{s3_public_url('admincss/img/icon_csv.png')}}">',



titleAttr: 'CSV',



exportOptions: {



    columns: "thead th:not(.noExport)"



}



},



{



extend:    'pdfHtml5',



title: 'List of Ratings',



text:      '<img src="{{s3_public_url('admincss/img/icon_pdf.png')}}">',



titleAttr: 'PDF',



exportOptions: {



    columns: "thead th:not(.noExport)"



}



},



{



extend:    'print',



text:      '<img src="{{s3_public_url('admincss/img/icon_print.png')}}">',



titleAttr: 'Print',



exportOptions: {



    columns: "thead th:not(.noExport)"



}



}



]



});

</script> 

 

<script>

  

    var table = $('#loan_table').DataTable({



dom: 'Bfrtlip',



"columnDefs": [{



    "searchable": true,



    "orderable": true,



    "targets": [1,2]



},



{



    "searchable": false,



    "orderable": false,



    "targets": [0,3]



},



],

buttons: [



{



extend:    'copyHtml5',



text:      '<img src="{{s3_public_url('admincss/img/icon_copy.png')}}">',



titleAttr: 'Copy',



exportOptions: {



    columns: "thead th:not(.noExport)"



}



},



{



extend:    'excelHtml5',



title: 'List of Ratings',



text:      '<img src="{{s3_public_url('admincss/img/icon_xlsx.png')}}">',



titleAttr: 'Excel',



exportOptions: {



    columns: "thead th:not(.noExport)"



}



},



{



extend:    'csvHtml5',



title: 'List of Ratings',



text:      '<img src="{{s3_public_url('admincss/img/icon_csv.png')}}">',



titleAttr: 'CSV',



exportOptions: {



    columns: "thead th:not(.noExport)"



}



},



{



extend:    'pdfHtml5',



title: 'List of Ratings',



text:      '<img src="{{s3_public_url('admincss/img/icon_pdf.png')}}">',



titleAttr: 'PDF',



exportOptions: {



    columns: "thead th:not(.noExport)"



}



},



{



extend:    'print',



text:      '<img src="{{s3_public_url('admincss/img/icon_print.png')}}">',



titleAttr: 'Print',



exportOptions: {



    columns: "thead th:not(.noExport)"



}



}



]



});

</script> 

<script>

  

    var table = $('#note_table').DataTable({



dom: 'Bfrtlip',



"columnDefs": [{



    "searchable": true,



    "orderable": true,



    "targets": [1,2]



},



{



    "searchable": false,



    "orderable": false,



    "targets": [0,3]



},



],

buttons: [



{



extend:    'copyHtml5',



text:      '<img src="{{s3_public_url('admincss/img/icon_copy.png')}}">',



titleAttr: 'Copy',



exportOptions: {



    columns: "thead th:not(.noExport)"



}



},



{



extend:    'excelHtml5',



title: 'List of Ratings',



text:      '<img src="{{s3_public_url('admincss/img/icon_xlsx.png')}}">',



titleAttr: 'Excel',



exportOptions: {



    columns: "thead th:not(.noExport)"



}



},



{



extend:    'csvHtml5',



title: 'List of Ratings',



text:      '<img src="{{s3_public_url('admincss/img/icon_csv.png')}}">',



titleAttr: 'CSV',



exportOptions: {



    columns: "thead th:not(.noExport)"



}



},



{



extend:    'pdfHtml5',



title: 'List of Ratings',



text:      '<img src="{{s3_public_url('admincss/img/icon_pdf.png')}}">',



titleAttr: 'PDF',



exportOptions: {



    columns: "thead th:not(.noExport)"



}



},



{



extend:    'print',



text:      '<img src="{{s3_public_url('admincss/img/icon_print.png')}}">',



titleAttr: 'Print',



exportOptions: {



    columns: "thead th:not(.noExport)"



}



}



]



});

</script> 



<script>

$(document).ready(function() {

    // Initial load for professions

    loadProfessions(); // Call function to load initial professions



    $('#professiontype').on('change', function() {

        var professiontype = $(this).val(); // Get the selected value

        var profession = $('#profession').val();



        // AJAX request to get both added professions and all professions

        $.ajax({

            url: "{{ route('type.professional') }}", // Change this to your combined route if necessary

            method: "GET",

            data: {

                professiontype: professiontype,

                profession: profession

            },

            success: function(data) {

                // Assuming the response contains the list of added professions

                var addedProfessions = data.addedProfessions; // From the first method

                var allProfessions = data.Professions; // From the second method



                // Loop through all options in the profession dropdown

                $('#profession option').each(function() {

                    var optionValue = $(this).val(); // Get the option value



                    // Hide the option if it's already added

                    if (addedProfessions.includes(optionValue)) {

                        $(this).hide();

                    } else {

                        $(this).show(); // Show if it's not in the added list

                    }

                });



                // Optional: If you want to do something with all professions

                console.log(allProfessions); // You can process this as needed

            },

            error: function(xhr, status, error) {

                console.error(xhr.responseText); // Log the error response if any

            }

        });

    });



    function loadProfessions() {

        $.ajax({

            url: "{{ route('type.professional') }}", // Ensure this route is correct

            method: "GET",

            success: function(data) {

                var addedProfessions = data.Professions; // Array of profession names (strings)



                // Loop through all options in the profession dropdown

                $('#profession option').each(function() {

                    var optionValue = $(this).val(); // Get the option value



                    // Hide or show the option based on whether it's in the addedProfessions array

                    if (addedProfessions.includes(optionValue)) {

                        $(this).hide(); // Hide the option if it's already added

                    } else {

                        $(this).show(); // Show the option if it's not in the added list

                    }

                });

            },

            error: function(xhr, status, error) {

                console.error(xhr.responseText); // Log the error response if any

            }

        });

    }

});



$(document).ready(function() {

    

    loadProfessions(); 



    $('#editprofessiontype').on('change', function() {

        var professiontype = $(this).val(); 

        var profession = $('#editprofession').val();



        

        $.ajax({

            url: "{{ route('type.professional') }}", 

            method: "GET",

            data: {

                professiontype: professiontype,

                profession: profession

            },

            success: function(data) {

                

                var addedProfessions = data.addedProfessions; 

                var allProfessions = data.Professions; 



                $('#editprofession option').each(function() {

                    var optionValue = $(this).val(); 



                    // Hide the option if it's already added

                    if (addedProfessions.includes(optionValue)) {

                        $(this).hide();

                    } else {

                        $(this).show(); // Show if it's not in the added list

                    }

                });



                // Optional: If you want to do something with all professions

                console.log(allProfessions); // You can process this as needed

            },

            error: function(xhr, status, error) {

                console.error(xhr.responseText); // Log the error response if any

            }

        });

    });



    function loadProfessions() {

        $.ajax({

            url: "{{ route('type.professional') }}", // Ensure this route is correct

            method: "GET",

            success: function(data) {

                var addedProfessions = data.Professions; // Array of profession names (strings)



                // Loop through all options in the profession dropdown

                $('#editprofession option').each(function() {

                    var optionValue = $(this).val(); // Get the option value



                    // Hide or show the option based on whether it's in the addedProfessions array

                    if (addedProfessions.includes(optionValue)) {

                        $(this).hide(); // Hide the option if it's already added

                    } else {

                        $(this).show(); // Show the option if it's not in the added list

                    }

                });

            },

            error: function(xhr, status, error) {

                console.error(xhr.responseText); // Log the error response if any

            }

        });

    }

});

</script>



<script>



    $(document).ready(function() {



        $(document).on('change', '#typeofservice', function() {



            var id = $(this).val();  



                    $.get('{{ url('/faderal') }}?id=' + id, function(data) { //alert();

       



                $("#typeofcorp").empty(); 



                $("#due_date").empty(); 



                $("#due_date1").empty(); 



                $("#form_authority").empty(); 



           $("#typeofcorp_effect_2").empty(); 



           $("#form_1").empty(); 

        

           $("#fedral_state").empty(); 



           $("#fedral_state_1").empty(); 



           $("#fedral_state_2").empty(); 



           $.each(data, function(index, subcatobj) 



           {                   



            $('#typeofcorp').val(subcatobj.authority_name);



            $('#type_form_file').val(subcatobj.formname); 



            $('#typeofcorps').val(subcatobj.formname);



            $('#authority_level').val(subcatobj.authority_level);



            $('#due_date_1').val(subcatobj.due_date);



            $('#extension_due_date_1').val(subcatobj.extension_due_date);



            $('#due_date1').val(subcatobj.due_date);



            $('#form_authority').val(subcatobj.zip);



            $('#typeofcorp_effect_2').val(subcatobj.due_date);



            $('#fedral_state_1').val(subcatobj.payroll_department_name);



            $('#fedral_state_2').val(subcatobj.payroll_department_name);



            $('#federal_form_1').val(subcatobj.typeofform);



            $('#form_1').val(subcatobj.typeofform);

            

            $('.extension_due_date').val(subcatobj.extension_due_date);



            $('#form_authority_1').val(subcatobj.formname);



        })



       });



        });



    });



</script>





<script>

    $(".datepicker").datepicker({

        format: 'mm/dd/yyyy',

        todayHighlight: true,

        autoclose: true,

    });

        </script>



<script>

    document.getElementById('effective_date_1').addEventListener('input', function (e) { 

    const input = e.target;

    let value = input.value.replace(/\D/g, ''); // Remove non-digit characters

    

    // Format value based on length

    if (value.length >= 3 && value.length <= 4) {

        value = value.slice(0, 2) + '/' + value.slice(2); // Format as MM/DD

    } else if (value.length > 4) {

        value = value.slice(0, 2) + '/' + value.slice(2, 4) + '/' + value.slice(4); // Format as MM/DD/YYYY

    }



    // Handle 2-digit year to 4-digit year conversion

    if (value.length === 8) { // MM/DD/YY format

        const twoDigitYear = parseInt(value.slice(-2)); // Extract the last 2 digits (YY)

        

        // Always append 20 to years after 2000

        const fullYear = 2000 + twoDigitYear;



        value = value.slice(0, 6) + fullYear; // Update to MM/DD/YYYY

    }



    input.value = value.substring(0, 10); // Limit to 10 characters

});



document.getElementById('opendate').addEventListener('input', function (e) { 

    const input = e.target;

    let value = input.value.replace(/\D/g, ''); // Remove non-digit characters

    

    // Format value based on length

    if (value.length >= 3 && value.length <= 4) {

        value = value.slice(0, 2) + '/' + value.slice(2); // Format as MM/DD

    } else if (value.length > 4) {

        value = value.slice(0, 2) + '/' + value.slice(2, 4) + '/' + value.slice(4); // Format as MM/DD/YYYY

    }



    // Handle 2-digit year to 4-digit year conversion

    if (value.length === 8) { // MM/DD/YY format

        const twoDigitYear = parseInt(value.slice(-2)); // Extract the last 2 digits (YY)

        

        // Always append 20 to years after 2000

        const fullYear = 2000 + twoDigitYear;



        value = value.slice(0, 6) + fullYear; // Update to MM/DD/YYYY

    }



    input.value = value.substring(0, 10); // Limit to 10 characters

});



document.getElementById('closedate').addEventListener('input', function (e) { 

    const input = e.target;

    let value = input.value.replace(/\D/g, ''); // Remove non-digit characters

    

    // Format value based on length

    if (value.length >= 3 && value.length <= 4) {

        value = value.slice(0, 2) + '/' + value.slice(2); // Format as MM/DD

    } else if (value.length > 4) {

        value = value.slice(0, 2) + '/' + value.slice(2, 4) + '/' + value.slice(4); // Format as MM/DD/YYYY

    }



    // Handle 2-digit year to 4-digit year conversion

    if (value.length === 8) { // MM/DD/YY format

        const twoDigitYear = parseInt(value.slice(-2)); // Extract the last 2 digits (YY)

        

        // Always append 20 to years after 2000

        const fullYear = 2000 + twoDigitYear;



        value = value.slice(0, 6) + fullYear; // Update to MM/DD/YYYY

    }



    input.value = value.substring(0, 10); // Limit to 10 characters

});



document.getElementById('edit_opendate').addEventListener('input', function (e) { 

    const input = e.target;

    let value = input.value.replace(/\D/g, ''); // Remove non-digit characters

    

    // Format value based on length

    if (value.length >= 3 && value.length <= 4) {

        value = value.slice(0, 2) + '/' + value.slice(2); // Format as MM/DD

    } else if (value.length > 4) {

        value = value.slice(0, 2) + '/' + value.slice(2, 4) + '/' + value.slice(4); // Format as MM/DD/YYYY

    }



    // Handle 2-digit year to 4-digit year conversion

    if (value.length === 8) { // MM/DD/YY format

        const twoDigitYear = parseInt(value.slice(-2)); // Extract the last 2 digits (YY)

        

        // Always append 20 to years after 2000

        const fullYear = 2000 + twoDigitYear;



        value = value.slice(0, 6) + fullYear; // Update to MM/DD/YYYY

    }



    input.value = value.substring(0, 10); // Limit to 10 characters

});



document.getElementById('edit_closedate').addEventListener('input', function (e) { 

    const input = e.target;

    let value = input.value.replace(/\D/g, ''); // Remove non-digit characters

    

    // Format value based on length

    if (value.length >= 3 && value.length <= 4) {

        value = value.slice(0, 2) + '/' + value.slice(2); // Format as MM/DD

    } else if (value.length > 4) {

        value = value.slice(0, 2) + '/' + value.slice(2, 4) + '/' + value.slice(4); // Format as MM/DD/YYYY

    }



    // Handle 2-digit year to 4-digit year conversion

    if (value.length === 8) { // MM/DD/YY format

        const twoDigitYear = parseInt(value.slice(-2)); // Extract the last 2 digits (YY)

        

        // Always append 20 to years after 2000

        const fullYear = 2000 + twoDigitYear;



        value = value.slice(0, 6) + fullYear; // Update to MM/DD/YYYY

    }



    input.value = value.substring(0, 10); // Limit to 10 characters

});



document.getElementById('card_opendate').addEventListener('input', function (e) { 

    const input = e.target;

    let value = input.value.replace(/\D/g, ''); // Remove non-digit characters

    

    // Format value based on length

    if (value.length >= 3 && value.length <= 4) {

        value = value.slice(0, 2) + '/' + value.slice(2); // Format as MM/DD

    } else if (value.length > 4) {

        value = value.slice(0, 2) + '/' + value.slice(2, 4) + '/' + value.slice(4); // Format as MM/DD/YYYY

    }



    // Handle 2-digit year to 4-digit year conversion

    if (value.length === 8) { // MM/DD/YY format

        const twoDigitYear = parseInt(value.slice(-2)); // Extract the last 2 digits (YY)

        

        // Always append 20 to years after 2000

        const fullYear = 2000 + twoDigitYear;



        value = value.slice(0, 6) + fullYear; // Update to MM/DD/YYYY

    }



    input.value = value.substring(0, 10); // Limit to 10 characters

});



document.getElementById('card_closedate').addEventListener('input', function (e) { 

    const input = e.target;

    let value = input.value.replace(/\D/g, ''); // Remove non-digit characters

    

    // Format value based on length

    if (value.length >= 3 && value.length <= 4) {

        value = value.slice(0, 2) + '/' + value.slice(2); // Format as MM/DD

    } else if (value.length > 4) {

        value = value.slice(0, 2) + '/' + value.slice(2, 4) + '/' + value.slice(4); // Format as MM/DD/YYYY

    }



    // Handle 2-digit year to 4-digit year conversion

    if (value.length === 8) { // MM/DD/YY format

        const twoDigitYear = parseInt(value.slice(-2)); // Extract the last 2 digits (YY)

        

        // Always append 20 to years after 2000

        const fullYear = 2000 + twoDigitYear;



        value = value.slice(0, 6) + fullYear; // Update to MM/DD/YYYY

    }



    input.value = value.substring(0, 10); // Limit to 10 characters

});



document.getElementById('loan_opendate').addEventListener('input', function (e) { 

    const input = e.target;

    let value = input.value.replace(/\D/g, ''); // Remove non-digit characters

    

    // Format value based on length

    if (value.length >= 3 && value.length <= 4) {

        value = value.slice(0, 2) + '/' + value.slice(2); // Format as MM/DD

    } else if (value.length > 4) {

        value = value.slice(0, 2) + '/' + value.slice(2, 4) + '/' + value.slice(4); // Format as MM/DD/YYYY

    }



    // Handle 2-digit year to 4-digit year conversion

    if (value.length === 8) { // MM/DD/YY format

        const twoDigitYear = parseInt(value.slice(-2)); // Extract the last 2 digits (YY)

        

        // Always append 20 to years after 2000

        const fullYear = 2000 + twoDigitYear;



        value = value.slice(0, 6) + fullYear; // Update to MM/DD/YYYY

    }



    input.value = value.substring(0, 10); // Limit to 10 characters

});



document.getElementById('loan_closedate').addEventListener('input', function (e) { 

    const input = e.target;

    let value = input.value.replace(/\D/g, ''); // Remove non-digit characters

    

    // Format value based on length

    if (value.length >= 3 && value.length <= 4) {

        value = value.slice(0, 2) + '/' + value.slice(2); // Format as MM/DD

    } else if (value.length > 4) {

        value = value.slice(0, 2) + '/' + value.slice(2, 4) + '/' + value.slice(4); // Format as MM/DD/YYYY

    }



    // Handle 2-digit year to 4-digit year conversion

    if (value.length === 8) { // MM/DD/YY format

        const twoDigitYear = parseInt(value.slice(-2)); // Extract the last 2 digits (YY)

        

        // Always append 20 to years after 2000

        const fullYear = 2000 + twoDigitYear;



        value = value.slice(0, 6) + fullYear; // Update to MM/DD/YYYY

    }



    input.value = value.substring(0, 10); // Limit to 10 characters

});



document.getElementById('edit_card_opendate').addEventListener('input', function (e) { 

    const input = e.target;

    let value = input.value.replace(/\D/g, ''); // Remove non-digit characters

    

    // Format value based on length

    if (value.length >= 3 && value.length <= 4) {

        value = value.slice(0, 2) + '/' + value.slice(2); // Format as MM/DD

    } else if (value.length > 4) {

        value = value.slice(0, 2) + '/' + value.slice(2, 4) + '/' + value.slice(4); // Format as MM/DD/YYYY

    }



    // Handle 2-digit year to 4-digit year conversion

    if (value.length === 8) { // MM/DD/YY format

        const twoDigitYear = parseInt(value.slice(-2)); // Extract the last 2 digits (YY)

        

        // Always append 20 to years after 2000

        const fullYear = 2000 + twoDigitYear;



        value = value.slice(0, 6) + fullYear; // Update to MM/DD/YYYY

    }



    input.value = value.substring(0, 10); // Limit to 10 characters

});



document.getElementById('edit_card_closedate').addEventListener('input', function (e) { 

    const input = e.target;

    let value = input.value.replace(/\D/g, ''); // Remove non-digit characters

    

    // Format value based on length

    if (value.length >= 3 && value.length <= 4) {

        value = value.slice(0, 2) + '/' + value.slice(2); // Format as MM/DD

    } else if (value.length > 4) {

        value = value.slice(0, 2) + '/' + value.slice(2, 4) + '/' + value.slice(4); // Format as MM/DD/YYYY

    }



    // Handle 2-digit year to 4-digit year conversion

    if (value.length === 8) { // MM/DD/YY format

        const twoDigitYear = parseInt(value.slice(-2)); // Extract the last 2 digits (YY)

        

        // Always append 20 to years after 2000

        const fullYear = 2000 + twoDigitYear;



        value = value.slice(0, 6) + fullYear; // Update to MM/DD/YYYY

    }



    input.value = value.substring(0, 10); // Limit to 10 characters

});



document.getElementById('edit_loan_opendate').addEventListener('input', function (e) { 

    const input = e.target;

    let value = input.value.replace(/\D/g, ''); // Remove non-digit characters

    

    // Format value based on length

    if (value.length >= 3 && value.length <= 4) {

        value = value.slice(0, 2) + '/' + value.slice(2); // Format as MM/DD

    } else if (value.length > 4) {

        value = value.slice(0, 2) + '/' + value.slice(2, 4) + '/' + value.slice(4); // Format as MM/DD/YYYY

    }



    // Handle 2-digit year to 4-digit year conversion

    if (value.length === 8) { // MM/DD/YY format

        const twoDigitYear = parseInt(value.slice(-2)); // Extract the last 2 digits (YY)

        

        // Always append 20 to years after 2000

        const fullYear = 2000 + twoDigitYear;



        value = value.slice(0, 6) + fullYear; // Update to MM/DD/YYYY

    }



    input.value = value.substring(0, 10); // Limit to 10 characters

});



document.getElementById('edit_loan_closedate').addEventListener('input', function (e) { 

    const input = e.target;

    let value = input.value.replace(/\D/g, ''); // Remove non-digit characters

    

    // Format value based on length

    if (value.length >= 3 && value.length <= 4) {

        value = value.slice(0, 2) + '/' + value.slice(2); // Format as MM/DD

    } else if (value.length > 4) {

        value = value.slice(0, 2) + '/' + value.slice(2, 4) + '/' + value.slice(4); // Format as MM/DD/YYYY

    }



    // Handle 2-digit year to 4-digit year conversion

    if (value.length === 8) { // MM/DD/YY format

        const twoDigitYear = parseInt(value.slice(-2)); // Extract the last 2 digits (YY)

        

        // Always append 20 to years after 2000

        const fullYear = 2000 + twoDigitYear;



        value = value.slice(0, 6) + fullYear; // Update to MM/DD/YYYY

    }



    input.value = value.substring(0, 10); // Limit to 10 characters

});

</script>



<script>







    var cnt=1;



$(".addCFnew").click(function()



{



 cnt++;



 var rowCount = $("#customFieldsbo .customfieldsbox").length;



 var countrow=rowCount+1;



 $('#bank_accounts_count').val(countrow);



 $(".show_bank1").append('<div class="col-md-12 "><div id="customFieldsbo"><div class="customfieldsbox"><div class="row form-group"> <div class="col-md-3"><label class="control-label">Bank Name</label> <select class="form-control" name="bank_name[]"><option value="">Select</option>@foreach($bankmaster as $bkmaster)<option value="{{$bkmaster->bankname}}">{{$bkmaster->bankname}}</option>@endforeach</select></div> <div class="col-md-3"><label class="control-label">Account Nick Name</label> <input type="text" class="form-control" name="nick_name[]"/> </div> <div class="col-md-3 full_991" style="width:23%"><label class="control-label">Last 4 Digit of A/C #</label> <input type="text" class="form-control fourdigit" name="fourdigit[]"/> </div> <div class="col-md-3 full_991" style="width:16%"> <label class="control-label">Open Date</label><input type="text" class="form-control opendate" name="opendate[]"/> </div>   <div class="col-md-1"></div>  </div> <div class="row form-group"> <div class="col-md-3"> <label class="control-label">Check Stubs</label><select class="form-control" name="stubs[]"><option value="">Select</option><option value="St. With Check Image">St. With Check Image</option><option value="Counter Check">Counter Check</option></select> </div> <div class="col-md-3"> <label class="control-label">Statement</label><select class="form-control" name="statement[]"><option value="">Select</option><option value="E-Statement">E-Statement</option><option value="Paper-Statement">Paper-Statement</option><option value="FSC get Online">FSC get Online</option></select></div> <div class="col-md-3 full_991" style="width:23%;"><label class="control-label">Status</label> <select class="form-control showns'+cnt+'" name="bankstatus[]"><option value="">Select</option><option value="Active">Active</option><option value="Close">Close</option></select> </div> <div class="col-md-3 show'+cnt+'" style="width:16%;display:none;"> <label class="control-label">Close Date</label> <input type="text" class="form-control closedate" name="closedate[]" readonly/> </div> <div class="col-md-1"><a class="btn btn-danger mt30 remCFnew">Remove</a> </div></div></div></div> ');



 $('.showns'+cnt).on('change', function() 



 {



     var thisss=$(this).val();



     if(thisss =='Close')



     {



         $('.show'+cnt).show();



     }



     else



     {



         $('.show'+cnt).hide();



     }



 });



 $(".fourdigit").mask("9999");



});



$(".show_bank1").on('click','.remCFnew',function(){



  var rowCount = $("#customFieldsbo .customfieldsbox").length;



  var countrow=rowCount-1;



  $('#bank_accounts_count').val(countrow);



  $(this).parent().parent().parent().parent().parent().remove();



});







$(".addCFnewccd").click(function()



    {   cnt2++;



     var rowCount = $("#customFieldsboccard .customfieldsbox").length;



     var countrow=rowCount+1;



     var clone_div = '<div class="col-md-12 col-xs-12">';



     clone_div += '<div id="customFieldsboccard">';



     clone_div += '<div class="customfieldsbox">';



     clone_div += '<div class="row form-group" style="margin-bottom:0px;">';



     clone_div += '<div class="col-md-3">';



     clone_div += '<label class="control-label">Type of CC</label>';



     clone_div += '<select class="form-control card_bank_name" id="'+countrow+'" name="card_bank_name[]" onchange="setIssuerName(this)">';



     clone_div += '<option>Select</option>';



     clone_div += '<option value="Visa">Visa</option>';



     clone_div += '<option value="Master Card">Master Card</option>';



     clone_div += '<option value="Discover">Discover</option>';



     clone_div += '<option value="American Express">American Express</option>';



     clone_div += '<option value="Other">Other</option>';



     clone_div += '</select>';



     clone_div += '</div>';



     clone_div += '<div class="col-md-3">';



     clone_div += '<label class="control-label">CC Issuer name</label>';



     clone_div += '<input type="text" class="form-control" name="card_nick_name[]" id="card_issuer_name'+countrow+'" value="">';



     clone_div += '</div>';



     clone_div += '<div class="col-md-3 full_991" style="width:23%">';



     clone_div += '<label class="control-label">Last 4 Digit of A/C #</label>';



     clone_div += '<input type="text" class="form-control cardfourdigit" name="card_fourdigit[]" value="">';



     clone_div += '</div>';



     clone_div += '<div class="col-md-2 full_991" style="width:20%">';



     clone_div += '<label class="control-label">Statement</label>';



     clone_div += '<select class="form-control" name="card_statement[]">';



     clone_div += '<option value="">Select</option>';



     clone_div += '<option value="E-Statement">E-Statement</option>';



     clone_div += ' <option value="Paper-Statement">Paper-Statement</option>';



     clone_div += ' <option value="FSC get Online">FSC get Online</option>';



     clone_div += '</select>';



     clone_div += '</div>';



     clone_div += '<div class="col-md-1">';



     clone_div += '</div>';



     clone_div += '</div>';



     clone_div += '<div class="row form-group">';



     clone_div += '<div class="col-md-3">';



     clone_div += '<label class="control-label">Note</label>';



     clone_div += '<input type="text" class="form-control" name="card_notes[]" value="">';



     clone_div += '</div>';



     clone_div += '<div class="col-md-3">';



     clone_div += '<label class="control-label">Open Date</label>';



     clone_div += '<input type="text" class="form-control cardopendate" name="card_opendate[]" value="" readonly>';



     clone_div += '</div>';



     clone_div += '<div class="col-md-3 full_991" style="width:23%">';



     clone_div += '<label class="control-label">Status</label>';



     clone_div += '<select class="form-control" name="card_bankstatus[]" id="card_bankstatus">';



     clone_div += '<option value="">Select</option>';



     clone_div += '<option value="Active">Active</option>';



     clone_div += '<option value="Close">Close</option>';



     clone_div += '</select>';



     clone_div += '</div>';



     clone_div += '<div class="col-md-3" style="width:15.5%;display:none;" id="card_closedate">';



     clone_div += '<label class="control-label">Close Date</label>';



     clone_div += '<input type="text" class="form-control cardclosedate" name="card_closedate[]" value="" readonly>';



     clone_div += '</div>';



     clone_div += '<div class="col-md-1">';



     clone_div += '<a class="btn btn-danger mt30 remCFccdnew">Remove</a>';



     clone_div += '</div>';



     clone_div += '</div>';



     clone_div += '</div>';



     clone_div += '</div>';



     clone_div += '</div>'; 



     $('.ccd_count').val(countrow);



     $(".show_card1").append(clone_div);



     $('.showns'+cnt2).on('change', function() 



     {



         var thisss=$(this).val();



         if(thisss =='Close')



         {



             $('.show'+cnt2).show();



         }



         else



         {



             $('.show'+cnt2).hide();



         }



     });



     $(".cardfourdigit").mask("9999");



 });



$(".show_card1").on('click','.remCFccdnew',function(){



  var rowCount = $("#customFieldsboccard .customfieldsbox").length;



  var countrow=rowCount-1;



  $('.ccd_count').val(countrow);



  $(this).parent().parent().parent().parent().parent().remove();



});



$(".addCF").click(function(){



 flag++;



 $("#customFields").append('<tr valign="top"><td>'+flag+'</td><td><input type="hidden" class="form-control" name="flag[]" placeholder="Enter Bank Name"/><input type="text" class="form-control" name="bankname[]" placeholder="Enter Bank Name"/></td><td><input type="text" class="form-control" name="accountname[]" placeholder="Enter Account Nick Name"/></td><td><input type="text" name="lastfourname[]" class="form-control fourdigit" placeholder="Enter Last 4 Digit of A/C #"/></td><td><Select class="form-control" name="statement[]"><option value="">Select</option><option value="E-Staement">E-Staement</option><option value="Paper-Statement">Paper-Statement</option><option value="FSC get Online">FSC get Online</option></Select></td> <td><Select class="form-control" name="counter[]"><option>Select</option><option>St. With Check image</option> <option>Counter Check</option> </Select></td><td> <a href="javascript:void(0);" class="remCF btn btn-danger">Remove</a></td></tr>');



 $(".fourdigit").mask("9999");



});



$(".addCF2").click(function(){



 flag2++;



 $("#customFields2").append('<tr valign="top"><td>'+flag2+'</td><td><input type="hidden" class="form-control" name="flag2[]" placeholder="Enter Bank Name"/><input type="text" class="form-control" placeholder="Enter Credit Card Name" name="business_credit_card_number[]"/></td><td><input type="text" name="business_credit_card_digit_number[]" class="form-control" placeholder="Enter Last 4 digit Number"/></td><td><input type="text" name="business_credit_enddate[]" class="form-control effective_date1" placeholder="Enter Statement End Date"/></td><td> <a href="javascript:void(0);" class="remCF2 btn btn-danger">Remove</a></td></tr>');





});



$("#customFields").on('click','.remCF',function(){



    flag--;



    $(this).parent().parent().remove();



});



$("#customFields2").on('click','.remCF2',function(){



    flag2--;



    $(this).parent().parent().remove();



});





function setIssuerName(e){



 var id = e.id;



 value = e.value;



 if(value =='Visa' || value == 'Master Card'){



    var issuer_bank_options = $("#bank_name").html();



    console.log(issuer_bank_options);



    $('.card_nick_name_select').show();



    $('.card_nick_name_select').attr('required','required');



    $('.card_nick_name_input').attr('required',false);



    $('.card_nick_name_input').hide();



}else{



    $('.card_nick_name_select').hide();



    $('.card_nick_name_select').attr('required',false);



    $('.card_nick_name_input').attr('required','required');



    $('.card_nick_name_input').show();



    $('.card_nick_name_input').val(value);



    $('.card_nick_name_input').attr('readonly',true);



}



}



function setloanIssuerName(e){



 var id = e.id;



 value = e.value;



 if(value =='Business Loan' || value == 'Property Loan'){



    var issuer_bank_options = $("#bank_name").html();



    console.log(issuer_bank_options);



    $('.loan_issuer_select').show();



    $('.loan_issuer_select').attr('required','required');



    $('#loan_fourdigit').attr('required','required');



    $('.loan_issuer_required').show();



    $('.loan_issuer_input').hide();



}else{



    $('.loan_issuer_select').hide();



    $('.loan_issuer_select').attr('required',false);



    $('.loan_issuer_required').hide();



    $('.loan_issuer_input').show();



    $('#loan_fourdigit').attr('required',false);



}



}

</script>



<script>

    function setIssuerNames(e){

        let value = e.value;

        let container = $(e).closest(".form-group").next().find("#issuer_container");



        let inputField = container.find(".card_nick_name_input");

        let selectField = container.find(".card_nick_name_select");



        if(value === 'Visa' || value === 'Master Card'){

            selectField.show().attr("required", true);

            inputField.hide().attr("required", false).val("").prop("readonly", false);

        } else {

            selectField.hide().attr("required", false).val("");

            inputField.show().attr("required", true).val(value).prop("readonly", true);

        }

    }



    $(document).ready(function(){

        $(".card_nick_name_select").hide(); 

    });

</script>





<script>

    function setIssuerNamess(e){

        let value = e.value;

        let container = $(e).closest(".form-group").next().find("#edit_issuer_container");



        let inputField = container.find(".edit_card_nick_name_input");

        let selectField = container.find(".edit_card_nick_name_select");



        if(value === 'Visa' || value === 'Master Card'){

            // Visa/Master => dropdown

            selectField.show().attr("required", true);

            inputField.hide().attr("required", false).val("").prop("readonly", false);

        } 

        else if(value === 'Discover' || value === 'American Express'){

            // Discover / Amex => readonly fixed name

            selectField.hide().attr("required", false).val("");

            inputField.show().attr("required", true).val(value).prop("readonly", true);

        }

        else if(value === 'Other'){

            // Other => readonly input with text "Other"

            selectField.hide().attr("required", false).val("");

            inputField.show().attr("required", true).val("Other").prop("readonly", true);

        }

        else {

            // Default => editable input

            selectField.hide().attr("required", false).val("");

            inputField.show().attr("required", true).val("").prop("readonly", false);

        }

    }



    $(document).ready(function(){

        $(".edit_card_nick_name_select").hide(); // hide select by default



        // 🟢 When modal is opened, check and show the right field

        $('#editAdminCreditCard').on('shown.bs.modal', function () {

            let cardType = $("#edit_card_bank_name").val();   // saved type

            let issuerValue = $("#edit_card_nick_name").val(); // saved issuer name from DB



            // Call correct function

            setIssuerNamess(document.getElementById("edit_card_bank_name"));



            if(cardType === "Visa" || cardType === "Master Card"){

                // dropdown visible → set from DB

                $("#edit_card_nick_name1").val(issuerValue);

            } 

            else if(cardType === "Discover" || cardType === "American Express"){

                // readonly fixed value

                $("#edit_card_nick_name").val(cardType).prop("readonly", true);

            } 

            else if(cardType === "Other"){

                // Other → readonly with text "Other"

                $("#edit_card_nick_name").val("Other").prop("readonly", true);

            }

            else {

                // Default → editable input with saved value

                $("#edit_card_nick_name").val(issuerValue).prop("readonly", false);

            }

        });

    });

</script>



<script>

function setIssuerNameloan(e){

    let value = e.value;

    let container = $("#issuer_containers");



    let inputField = container.find(".loan_nick_name_input");

    let selectField = container.find(".loan_nick_name_selects");



    if(value === 'Business Loan' || value === 'Property Loan'){

        // Show dropdown, hide input

        selectField.show().attr("required", true);

        inputField.hide().attr("required", false).val("");

    } else {

        // Show input, hide dropdown

        selectField.hide().attr("required", false).val("");

        inputField.show().attr("required", true).val("");

    }

}



$(document).ready(function(){

    $(".loan_nick_name_selects").hide(); 

});

</script>



<script>

function setIssuerNameloanEdit(e){

    let value = e.value;

    //alert(value);

    let container = $(e).closest(".form-group").next().find("#edit_issuer_containers");

    let inputField = container.find(".edit_loan_nick_name_input");

    //alert(inputField);

    let selectField = container.find(".edit_loan_nick_name_select");



    if(value === 'Business Loan' || value === 'Property Loan'){

        // Show dropdown for Business/Property loans

        selectField.show().attr("required", true);

        inputField.hide().attr("required", false).val("").prop("readonly", false);

    } else {

        // Show text input for other loan types

        selectField.hide().attr("required", false).val("");

        inputField.show().attr("required", true);

    }

}



$(document).ready(function(){

    $(".edit_loan_nick_name_select").hide(); // hide select by default



    // When modal is opened, check and show the right field

    $('#editAdminloan').on('shown.bs.modal', function () {

        let loanType = $("#edit_types_of_loan").val();   // saved type from DB

        let issuerValue = $("#edit_loan_nick_name").val(); // saved issuer name from DB



        // Set visibility based on loan type

        setIssuerNameloanEdit(document.getElementById("edit_types_of_loan"));



        if(loanType === 'Business Loan' || loanType === 'Property Loan'){

            // For dropdown, set the selected value from DB

            $("#edit_loan_nick_name_select").val(issuerValue);

        } else {

            // For text input, set the saved value

            $("#edit_loan_nick_name").val(issuerValue);

        }

    });

});

</script>



<script>
$(document).ready(function () {

    $('.openBtn007').on('click', function () {

        <?php if (isset($buslicense) && $buslicense) { ?>

        $('#myModal007').modal({ show: true });

        $('#viewmodel007').html(
            '<embed src="{{ asset("public/adminupload/" . $buslicense->license_copy) }}" width="100%" height="300px">'
        );

        <?php } ?>

    });

});
</script>


<script>
var room1 = 0;
var coun = <?php echo (int) $notecon; ?>;
var z = room1 + coun;

function education_field_note() {
    room1++;
    z++;

    var objTo = document.getElementById('input_fields_wrap_notes');

    if (!objTo) {
        return;
    }

    var divtest = document.createElement('div');
    divtest.className = 'form-group removeclass' + z;

    divtest.innerHTML =
        '<label class="control-label col-md-3 mt-10">Note ' + z + ' :</label>' +
        '<div class="col-md-6 mt-10">' +
            '<input name="noteid[]" value="" type="hidden">' +
            '<input name="adminnotes[]" value="" type="text" ' +
            'placeholder="Create Note" class="textonly form-control">' +
        '</div>' +
        '<div class="col-md-1">' +
            '<button class="btn btn-danger" type="button" ' +
            'onclick="remove_education_fields(' + z + ');">' +
                '<span class="glyphicon glyphicon-minus" aria-hidden="true"></span>' +
            '</button>' +
        '</div>';

    objTo.appendChild(divtest);
}

function remove_education_fields(rid) {
    $('.removeclass' + rid).remove();
    room1--;
}

$(document).ready(function () {

    // Select change handler: register only once
    $(document).on('change', 'select', function () {
        $('#text1').val(this.value);
    });

    // Keyboard handler
    $(document).on('keydown', 'input, textarea, select', function (event) {
        var key = event.keyCode || event.charCode || event.which;
        $('#text1').val(key);
    });

    // Tab navigation
    $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
        var vf = $('#text1').val();
        var target = $(e.relatedTarget).attr('href');

        $('.no-button').eq(0).attr('href', target);

        var href = $('.no-button').attr('href');

        if (target == href && vf) {
            $('#alerts').modal({ show: true });
        }
    });

    // Login / Register toggle
    $('#login-form-link').on('click', function (e) {
        $('#login-form').delay(100).fadeIn(100);
        $('#register-form').fadeOut(100);
        $('#register-form-link').removeClass('active');
        $(this).addClass('active');
        e.preventDefault();
    });

    $('#register-form-link').on('click', function (e) {
        $('#register-form').delay(100).fadeIn(100);
        $('#login-form').fadeOut(100);
        $('#login-form-link').removeClass('active');
        $(this).addClass('active');
        e.preventDefault();
    });

    // No-button tab navigation
    $(document).on('click', '.no-button', function (e) {
        e.preventDefault();

        var href = $(this).attr('href');

        $('#alerts').modal('hide');
        $('#myTab a[href="' + href + '"]').tab('show');
    });

});
</script>

@endsection()   