@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')

 @php

use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\URL;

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

            margin: 0px !important;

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



#agreementtable_wrapper > .dt-buttons {

        margin-bottom: 10px;

        margin-right: 144px;

    }

   



    .pl-0 {

    padding-left: 0;

}

.select2-container--default .select2-selection--multiple .select2-selection__choice {

    color: black;

}

div#policyDataTable_filter {

    margin-bottom: 5px;

}

.select2-container--default .select2-selection--single:focus,.select2-container--default.select2-container--open.select2-container--below .select2-selection--single {background: rgb(255, 250, 205) !important;}

div#basicExampleModal3 {

    z-index: 9999;

}

div#myModalcustomershseet .col-md-9.pl-0, div#myModalnotes .col-md-9.pl-0 {

    padding-left: 15px;

}

select:focus {

    background: rgb(255, 250, 205) !important;

}

    label.col-md-3 {

        padding-top: 5px !important;

    }

    #admintable_info, #admintable_length, #notestable_length, #notestable_info {

	width: 30% !important;

}

    .form-control-insu:not(select):active, .form-control-insu:not(select):focus, .form-control-insu:not(select):focus:active {

	background-color: rgb(255,250,205) !important;

}

.form-control-insu:not(select):active {

	background-color: rgb(255,250,205) !important;

}



#addpolicyTable .dt-buttons {

    display: none;

}

.select2-container--default .select2-selection--single {

	/* background-color: #fff; */

	border: 2px solid #29abe2 !important;

	border-radius: 0;

}

.select2-container .select2-selection--single {

	height: 34px;

}

.select2-container--default .select2-selection--single {

	background-color: #fff;

	border: 2px solid #29abe2 !important;

	border-radius: 0;

}

.select2-container .select2-selection--single {

	box-sizing: border-box;

	cursor: pointer;

	display: block;

	height: 34px !important;

	user-select: none;

	-webkit-user-select: none;

}

.select2-container--default.select2-container--focus .select2-selection--multiple {

	border: 2px solid #29abe2 !important;

	outline: 0;

	border-color: #29abe2 !important;

	border-radius: 0 !important;

}

.select2-container--default.select2-container--focus .select2-selection--multiple {

	border: 2px solid #29abe2;

	outline: 0;

}

.select2-container--default .select2-selection--multiple {

	background-color: white;

	border: 2px solid #29abe2 !important;

	border-radius: 0px;

	cursor: text;

}

    .form-tab label {

        font-size: 13.5px;

        color: #000;

        text-align: right;

        font-weight: normal;

        padding: 0px 0;

        margin: 0;

        font-weight: bold !important;

    }

    #ConversationDataTable_filter {

        margin-top: 0px;

    }

    #ConversationDataTable_wrapper > .dt-buttons {

        margin-right: 0px;

        margin-top: 10px;

    }

    input[type="checkbox"], input[type="radio"] {

        margin: 0px 0 0;

        margin-top: 1px\9;

        line-height: normal;

    }

    input[type="radio"] {

        width: 20px;

        height: 20px;

    }

    input[type="checkbox"] {

        width: 16px;

        height: 16px;

        left: 3px;

        top: 2px;

        position: relative;

    }

    label.upload-box:has(> input[type="file"]) > input[type="file"] {

        position: absolute;

        top: 0;

        left: 0;

        opacity: 0;

    }

    /* #ConversationDataTable_wrapper > .dt-buttons {

        margin-right: 160px;

    } */

    #NotesDataTable_wrapper > .dt-buttons {

        margin-right: 100px;

    }

    .modal-body {

        width: 100% !important;

    }

    span.select2-selection.select2-selection--multiple {

        padding: 0px 12px;

    }

    .federal_tabs_main .federal_tab input[type="file"] {

        width: 100%;

    }

    label:has(> input[type="file"]) {

        color: #fff !important;

    }

    .dataTables_length, .dataTables_info {

        width: 26% !important;

        display: inline-block;

    }

    

    .Certificate {

        width: 100%;

        float: left;

        margin-bottom: 8px;

    }

    

    .form-control:active,

    .form-control:focus,

    .form-control:focus:active {}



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

    margin-right: 4px !important;

    margin-top: -30px;

    }



    .btn-primary {

        background-color: #52b6ef !important;

        border-color: #52b6ef !important;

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



    /* .Red {

        background-color: red;

        color:black !important;

    }

    .Hold {

        background-color: rgb(124, 124, 255) !important;

        color: black;

    }

    

    .Green {

        background-color: #00ff2a !important;

        color: black;

    } */



    

    .Red {

        background-color: red !important;

        color:black !important;

    }



    .Hold {

        background-color: rgb(124, 124, 255) !important;

        color: black;

    }



    .Green {

        background-color: #00ff2a !important;

        color:black !important;

    }



    .new_company_name {

        background: #fff;

    }



    .Req_S {

        color: red;

        

    }



    #myTab li {

        padding: 2px;

    }



    /* === */

    .table>thead:first-child>tr:first-child>th {

       

        white-space: nowrap;

    }



    table.dataTable thead .sorting::after,

    table.dataTable thead .sorting_asc::after,

    table.dataTable thead .sorting_desc::after,

    table.dataTable thead .sorting_asc_disabled::after,

    table.dataTable thead .sorting_desc_disabled::after {

        right: 5px;



    }



    .form-tab.role-box,

    .form-tab.role-box .col-md-7 .row {

        display: flex;

        flex-wrap: wrap;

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

        border: 1px solid #000 !important;

        width: 25px;

        height: 25px;

        display: flex;

        justify-content: center;

        align-items: center;

        border-radius: 5px;

        cursor: pointer;

        margin-top: 0 !important;

    }



 



    .modal-body .col-md-6 .row label {

        width: auto;

    }



    .btn-box {

        display: flex;

        justify-content: center;

        align-items: center;

    }



    .btn-box input {

        width: 70px;

        margin: 0;

    }



    .btn-box a {

        width: 80px;

        margin: 0 !important;

        margin-left: 10px !important;

    }



    .form-tab.name-box .col-md-9 .col-md-2:nth-child(1) {

        padding-right: 0;

    }



    .form-tab.name-box .col-md-9 .col-md-2:nth-child(3) {

        padding-right: 0;

        padding-left: 0;

    }



    .dt-buttons img {

        width: 25px !important;

    }



    .pull-right-add {

        position: unset;

        display: block;

        padding-top: 0;

    }

    .dt-buttons {margin-bottom: 10px; margin-right: 130px;}

    .add-btns {

        float: right;

        width: auto;

        margin-bottom: -35px !important;

        /* margin-right: 150px; */

    }

    #ContactDataTable_wrapper > .dt-buttons {

        margin-right: 120px;

    }

    #NotesDataTableline_wrapper > .dt-buttons {

        margin-right: 190px;

    }

    #NotesDataTableline1_wrapper > .dt-buttons {

        margin-right: 140px;

    }

    .add-btns a {

        margin-right: 0;

    }



    span.select2.select2-container.select2-container--default {

    width: 100% !important;

    }



    .pull-right-add a {

        display: flex;

        float: none;

        width: fit-content;

        justify-content: end;

        margin: 10px -926px 10px auto !important;

    }



    .continfo_tabs_main {

        margin-top: 10px;

    }



    .continfo_tabs_main {

        position: relative;

    }



    table.dataTable {

        margin-top: 40px !important;

    }



    .federal_tabs_main .federal_tab {

        width: 100% !important;

        /* float: none;

        display: flex;

        justify-content: center; */

    }



    .federal_tabs_main .federal_tab input[type="file"] {

        width: 100%;

    }



    div.dataTables_wrapper div.dataTables_filter input {

        width: auto !important;

    }



    #ConversationDataTableagent_wrapper #ConversationDataTableagent_filter,

    #ConversationDataTableagentright_wrapper #ConversationDataTableagentright_filter {

        float: none;

    }





    .table-responsive {

        width: 100%;

    }



    #ConversationDataTableagent_wrapper .dt-buttons,

    #ConversationDataTableagentright_wrapper .dt-buttons {

        margin-right: 140;

    }

    

    .agent-checkbox {

        padding-right: 180px;

        display: flex;

        align-items: center;

        justify-content: end;

    }



    .modal-body .form-group .row label {

        width: 33.33333333%;

    }



    .modal-body .form-group .row {

        margin-bottom: 5px !important;

    }



    .nav.nav-tabs.sec-nav {

        display: flex;

        justify-content: space-between;

        margin-bottom: 10px;

    }



    .nav.nav-tabs.sec-nav li {

        width: 100% !important;

    }



    .file-upload-btn {

        position: relative;

        width: 160px !important;

        text-align: left;

    }



    .file-upload-btn input {

        position: absolute;

        top: 0;

        left: 0;

        visibility: hidden;

        height: 100%;

        width: 100%;

    }



    .form-tab.role-box .col-md-7 .row .col-md-4 {

        width: auto;

    }

    #addContact .form-tab > div > .row {display: flex;}

    .error {float: left;}

    .main-header .form-control {margin-bottom: 0;}



    #exTab2 > ul#myTab {display: flex;align-items: center;flex-wrap: wrap;row-gap: 5px;}

    #exTab2 > ul#myTab > li {width: calc(16.66666% - 6px); margin: 0 3px; padding: 0;}

    #exTab2 > ul#myTab > li > a {margin: 0 !important;}

    .close-btn {border: none !important;}

    .modal .btn-box > ul {margin-bottom: 0;}

    .dataTables_length, .dataTables_info {width: 25% !important;display: inline-block;}

    div.dataTables_wrapper div.dataTables_filter label {margin-bottom: 5px;}

    .table > tbody > tr > td > p {line-height: 1.2 !important;margin-bottom: 0;}

    .table > tbody > tr > td, .table > tfoot > tr > td{height: 27px !important;line-height: 1.2 !important;}

    .formation-box label:has(> input[type="file"]) {color: #fff !important;}



    @media (max-width:1250px) {

        #exTab2 > ul#myTab > li {width: calc(20% - 6px);}

        .continfo_tabs_main .table-responsive {overflow-x: hidden;}

        .continfo_tabs_main .table-responsive .table {display: block; overflow-x: auto;}

    }



    @media (max-width: 1199px) {

        .nav-tabs>li {width: 190px;float: none;}

        .agent-checkbox {padding-right: 0;position: unset !important;margin-bottom: 10px;}

        /* .table-responsive {overflow-x: hidden;} */

        .table-responsive .table {overflow-x: auto;}

        .dataTables_length, .dataTables_info {width: 29% !important;display: inline-block;margin: 0 !important;}

        /* div.dataTables_wrapper div.dataTables_paginate {width: 100%;} */

        div.dataTables_wrapper div.dataTables_paginate ul.pagination {width: auto;}



        div#example_length, div#example_info {

    width: 48% !important;

}

#customPagination {

        bottom: -8px;

    }



    }



    @media (max-width: 1130px) {

        #exTab2 > ul#myTab > li {width: calc(25% - 6px);}

        

    }



    @media (max-width:991px) {



        .form-tab .col-md-6 .col-md-4,

        .form-tab>.col-md-6 {

            padding-left: 0;

        }



        .form-tab .col-md-6 .row {

            margin-left: 0;

        }



        .form-tab.f-box .col-md-7,

        .form-tab.f-box .col-md-8 {

            padding-left: 0;

        }



        .form-tab .row>div:not(:last-child) {

            margin-bottom: 5px;

        }



        .form-tab.btn-box .col-md-3 {

            justify-content: center;

        }



        .form-tab.btn-box .col-md-3 a {

            margin: 0 !important;

            margin-left: 10px !important;

        }



        .form-tab.btn-box .col-md-3 button {

            margin-bottom: 0;

        }



        .skin-blue .content-header .row>div>div {

            float: none;

        }



        .skin-blue .content-header .row>div:not(:last-child) {

            margin-bottom: 5px;

        }



        .nav-tabs>li>a {

            font-size: 15px;

        }



        .modal-body label {

            text-align: left !important;

        }



        .form-tab.name-box .col-md-9 .col-md-2 {

            padding-right: 15px !important;

            padding-left: 15px !important;

        }



        .modal-body .form-tab .col-md-9 {

            padding: 0;

        }



        div.dataTables_wrapper div.dataTables_filter input {

            width: auto !important;

            max-width: 180px !important;

        }



        .table-responsive {

            width: 100%;

        }







        #addContactTable .dt-buttons {

            margin-right: 0;

        }



        .form-tab-title {

            width: 100% !important;

            margin: 0 !important;

        }



        #editAgentForm#editAgentForm .form-tab>.col-md-6 {

            padding-right: 0;

        }



        .federal_tabs_main .federal_tab .col-md-6 {

            width: 50%;

        }



        #NotesDataTableline_wrapper .dt-buttons {

            margin-right: 0;

        }



        #addNotes .form-tab .col-md-8 {

            padding: 0;

        }

        .form-tab label {padding-left: 15px !important;}

        .modal .form-tab label {padding-left: 0px !important;}

        #addContact .form-tab label,#editContact .form-tab label {padding-left: 0px !important;}

        #addContact .error {padding-left: 0px !important;margin-top: 0px;}

        #addShareholdermodel .error {padding-left: 0px !important;}

        #addContact .form-control{ margin-bottom: 0;}

        .formation-box .form-tab > .col-md-6{padding-left: 15px;}

        .formation-box .col-sm-12{float: left; width: 100%;}

        div:has(> #addShareholder) {margin-top: 15px;margin-right: -10px;}

        #conversationlice .federal_tabs_main .federal_tab {display: flex; flex-wrap: wrap;}

        #conversationlice #editAgentForm#editAgentForm .form-tab > .col-md-6 {padding-left: 15px !important;padding-right: 15px;}

        #addShareholdermodel .error,.error {padding-left: 15px !important; margin-top: 5px;}



    }

    @media (max-width: 950px) {

        #exTab2 > ul#myTab > li {width: calc(33.33333% - 6px);}

        

    }

    @media (max-width: 850px) {

        .add-btns {margin-bottom: 10px !important;margin-right: 0;padding-right: 0;}

    }



    @media (max-width: 767px) {

        .table-responsive {border: none;}

        div.dataTables_wrapper div.dataTables_filter input {max-width: 140px !important;}

        #notelice>div {padding: 0;}

        .modal-header {justify-content: center;}

        #addContact .form-tab > div > .row {flex-wrap: wrap;}

        #addContact .error {padding-left: 15px !important;margin-top: 5px;}

        .col-xs-4 {width: 33.33333333%;}

        .dataTables_filter {width: 40% !important;}

        div.dataTables_wrapper div.dataTables_paginate{text-align: right;}

        .dataTables_length{text-align: left !important;}

        .dataTables_info {text-align: right !important;}



    }



    @media (max-width: 600px) {

        .nav.nav-tabs.sec-nav {

            flex-wrap: wrap;

            row-gap: 5px;

            margin-left: 0;

        }

        ul#myTab > li,.nav-tabs1 > li {width: calc(100% - 0px) !important;margin-bottom:0 ;}

    }



    @media (max-width:580px) {

        div.dataTables_wrapper div.dataTables_filter {width: 100%;margin-bottom: 5px;}

        .dataTables_length, .dataTables_info {width: 100% !important;}

    }

    @media (max-width: 575px) {

        .federal_tabs_main .federal_tab {

            display: block;

        }



        .federal_tabs_main .federal_tab .col-md-6 {

            width: 100%;

            text-align: left;

        }



        #conversationlice>div {

            padding: 0;

        }



        .modal-body .form-group .row label {

            width: 100%;

        }



        .upload-btn {

            display: flex !important;

            align-items: center;

            justify-content: start !important;

            flex-wrap: wrap;

            margin-top: 10px;

        }



        .upload-btn>label {

            width: auto !important;

            margin-right: 10px;

            padding-right: 0;

        }



        .upload-btn>div {

            width: auto !important;

            padding-left: 0;

        }



    }



    @media (max-width: 550px) {

      .col-xs-2,.col-xs-3,.col-xs-4,.col-xs-5{width: 100%;}

    }





    @media (max-width:480px) {

        .form-tab label {

            padding-left: 0;

        }



        .form-tab {

            margin-bottom: 0;

        }



        .form-tab .col-md-6 .col-md-4,

        .form-tab>.col-md-6,

        .form-tab.f-box .col-md-7,

        .form-tab.f-box .col-md-8 {

            padding-right: 0;

        }



        .form-tab .col-md-6 .row {

            margin-left: 0;

            margin-right: 0;

        }



        .pull-left {

            float: none !important;

        }





        .dataTables_filter {

            width: 100%;

            margin-top: 15px;

        }



        div.dataTables_wrapper div.dataTables_filter label {

            width: 100%;

            

        }



        div.dataTables_wrapper div.dataTables_filter input {

            max-width: calc(100% - 60px) !important;

            width: 100% !important;

        }



        .active-width {

            width: 30%;

            float: none;

            margin: 10px 0 -57px auto !important;

        }



        .top-form-tab-title {

            margin-bottom: 45px !important;

        }



        .upload-btn>div {

            padding-left: 15px;

        }

        .dataTables_filter {width: 100% !important;}

    }



    @media (min-width:992px) {

        /* #myModalnotesedit .col-md-3:has(> div > #note_relatedname_edit) {width: calc(25% + 56px);} */

        #myModalnotesedit .col-md-2.pm-btn:has(> .btn > .fa-plus) {width: calc(16.66666667% - 60px);}

    }



     @media (max-width:1306px) { 

        #exTab2 > ul#myTab > li > a {

            font-size: 14px !important;

        }

     }

    @media (max-width:1479px) { 

        .active-width {

        margin-right: 4px !important;

        margin-top: -30px;

        }

    }



    #myModalnoteslicagree table{

        display:block;

        overflow:auto;

    }



     .new12 .dt-buttons {

        margin-right: 150px;

    }



    .modal-header.icon-header {

    align-items: center;

}



#basicExampleModal3 input[type="text"], #basicExampleModal4 input[type="text"]{

    width: 30%;

}



#myModalcustomershseet .modal-body, #myModalnotes .modal-body{

padding-right: 40px !important;

}



.form-control, .form-control-insu {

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



#myModalcustomershseet .select2-container--default .select2-selection--single .select2-selection__rendered

 {

    line-height: 32px !important;

    padding-left: 4px !important;

}



@media (min-width:992px) and (max-width:1200px){

    .paddingresponsive{

        padding-left: 34%;

    }

}





div#policyDataTable_wrapper div#policyDataTable_filter label input.form-control.input-sm {

    width: 170px !important;

}



div#historyDataTable_wrapper div#historyDataTable_filter label input.form-control.input-sm {

    width: 170px !important;

}





</style>



<section class="content-header">

    <div class="col-md-12">

        <div class="row">



            <div class="col-md-4">

                <div class="new_company_name" style="background: linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;border-radius: 10px!important;">

                    <p>

                        <a href="{{url('/Ganesh-Admin/agent')}}" style="color: black;">

                            <lable>{{ $agent->usertype }} ID :</lable> {{$agent->agent_id}}

                        </a>



                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="new_company_name" style="background: linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;border-radius: 10px!important;">

                    <p style="color: black;">

                        <lable> Name :</lable> @if($agent->usertype == 'Agent') {{$agent->fname}} {{$agent->lname}} @else {{ $agent->company_name }} @endif

                    </p>

                </div>

            </div>



            <div class="col-md-4">

                <div class="new_company_name" style="background: linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;border-radius: 10px!important;">

                    <p style="color: black;">

                        <lable> Type :</lable> {{$agent->usertype}}

                    </p>

                </div>

            </div>

        </div>

    </div>



</section>





<div class="main">

    <div class="main-content">

        <div class="container-fluid">

            <div class="panel">

                <div class="panel-body">

                    @if (session()->has('success'))

                    <div class="alert alert-success alert-dismissable">{{ session()->get('success') }}</div>

                    @endif

                    @if (session()->has('error'))

                    <div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>

                    @endif

                    <?php

                   $activeTab = (int) request('tab', 1);



                        if ($activeTab < 1 || $activeTab > 18) {

                            $activeTab = 1;

                        }



                        // Create $active1 through $active18

                        for ($i = 1; $i <= 18; $i++) {

                            ${'active' . $i} = ($i == $activeTab) ? 'active' : '';

                        }

                   



                    ?>

                    <div id="exTab2" class="tab-form">

                        <ul class="nav nav-tabs" id="myTab" style="display:flex;flex-wrap:wrap">

                            <li class="{{$active1}}"><a href="#1" data-toggle="tab">Basic Info</a></li>

                            <li class="{{$active2}}"><a href="#2" data-toggle="tab">Contact</a></li>

                            <li class="{{$active5}}"><a href="#5" data-toggle="tab">Formation</a></li>

                            <li class="{{$active3}}"><a href="#3" data-toggle="tab">Security</a></li>

                            <li class="{{$active10}}"><a href="#10" data-toggle="tab">User Rights</a></li>

                           

                             <li class="{{$active4}}"><a href="#4" data-toggle="tab">Dues</a></li>

                            <!--<li class="{{$active11}}"><a href="#11" data-toggle="tab">Formation</a></li>-->

                           

                            <li class="{{$active6}}"><a href="#6" data-toggle="tab">Agreement / License</a></li>

                             <li class="{{$active11}}"><a href="#11" data-toggle="tab">Product</a></li>

                                 <li class="{{$active12}}"><a href="#12" data-toggle="tab">Represent</a></li>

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

                                <form method="post" class="" id="editAgentForm" action="{{route('agent.update',$agent->id)}}" enctype="multipart/form-data">

                                    {{csrf_field()}} {{method_field('PATCH')}}

                                    <input type="hidden" name="tabtoredirect" value="1">

                                    <div class="form-tab-title">

                                        <h4>Basic Information</h4>

                                    </div>

                                    <div class="form-tab role-box">

                                        <label class="col-md-3 col-lg-3  " >Role :</label>

                                        <div class="col-lg-2 col-md-3">

                                            <div class="">

                                                <div class="" style="display: flex;align-items: center;flex-wrap: wrap;row-gap: 5px;">

                                                    

                                                    <select class="form-control" disabled>

                                                        <option @if($agent->usertype == 'Agent') selected @endif>Agent</option>

                                                        <option  @if($agent->usertype == 'Agency') selected @endif>Agency</option>

                                                        </select>

                                                    <input class="form-control" name="type" id="type" type="hidden" value="{{$agent->usertype}}">

                                                </div>

                                            </div>

                                        </div>

                                        <div class="col-md-5 col-lg-5  {{ $errors->has('agent_id') ? ' has-error' : '' }}">

                                            <label class="col-md-4 col-lg-7" style="padding-top:5px;">Agent ID : </label>

                                            <div class="col-lg-5 col-md-8 pr-0">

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

                                    <!--<input type="hidden" name="admin_id" class="form-control" value="{{Auth::user()->id}}">-->

                                    

                                    @if($agent->usertype == 'Agent')

                                    <div class="form-tab">

                                        <label class="col-md-3">Name :</label>

                                        <div class="col-lg-7 col-md-8">

                                            <div class="row">

                                                <div class="col-md-2">

                                                    <select name="typename" id="typename" class="form-control">

                                                        <option value="mr" @if($agent->type == 'mr') selected @endif>Mr.</option>

                                                        <option value="mrs" @if($agent->type == 'mrs') selected @endif>Mrs.</option>

                                                        <option value="miss" @if($agent->type == 'miss') selected @endif>Miss.</option>

                                                    </select>

                                                </div>

                                                <div class="col-md-3 {{ $errors->has('fname') ? ' has-error' : '' }}">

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

                                                <div class="col-md-3 {{ $errors->has('lname') ? ' has-error' : '' }}">

                                                    <input type="text" name="lname" id="lname" value="{{$agent->lname}}" class="form-control" placeholder="Last Name">

                                                    @if ($errors->has('lname'))

                                                    <span class="help-block">

                                                        <strong>{{ $errors->first('lname') }}</strong>

                                                    </span>

                                                    @endif

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                    @endif



                                    <div class="form-tab {{ $errors->has('company_name') ? ' has-error' : '' }}" @if($agent->usertype == 'Agent') style="display:none" @endif>

                                        <label class="col-md-3">Company Name : <small>(Legal Name)</small></label>

                                        <div class="col-lg-7 col-md-8">

                                            <input type="text" value="{{$agent->company_name}}" class="form-control" name="company_name" placeholder="Company Name">

                                            @if ($errors->has('company_name'))

                                            <span class="help-block">

                                                <strong>{{ $errors->first('company_name') }}</strong>

                                            </span>

                                            @endif

                                        </div>

                                    </div>



                                    <div class="form-tab {{ $errors->has('agency_name') ? ' has-error' : '' }}" @if($agent->usertype == 'Agent') style="display:none" @endif>

                                        <label class="col-md-3">Business Name : <small>(DBA)</small></label>

                                        <div class="col-lg-7 col-md-8">

                                            <input type="text" value="{{$agent->agency_name}}" class="form-control" name="agency_name" placeholder="Business Name">

                                            @if ($errors->has('agency_name'))

                                            <span class="help-block">

                                                <strong>{{ $errors->first('agency_name') }}</strong>

                                            </span>

                                            @endif

                                        </div>

                                    </div>



                                    <div class="form-tab {{ $errors->has('basic_address1') ? ' has-error' : '' }}">

                                        <label class="col-md-3">Address 1 :</label>

                                        <div class="col-lg-7 col-md-8">

                                            <input type="text" class="form-control" name="basic_address1" value="{{$agent->basic_address1}}" id="basic_address1">

                                            <!--<textarea class="form-control" onchange="FillPhical1(this.form)" name="basic_address1" rows="1" placeholder="Address 1">{{$agent->basic_address1}}</textarea>-->

                                            @if ($errors->has('basic_address1'))

                                            <span class="help-block">

                                                <strong>{{ $errors->first('basic_address1') }}</strong>

                                            </span>

                                            @endif

                                        </div>

                                    </div>



                                    <div class="form-tab">

                                        <label class="col-md-3"> Address 2 :</label>

                                        <div class="col-lg-7 col-md-8">

                                            <input type="text" class="form-control" name="basic_address2" value="{{$agent->basic_address2}}" id="basic_address2">

                                            <!-- <textarea class="form-control" onchange="FillPhical1(this.form)" name="basic_address2" id="basic_address2" rows="1" placeholder="Address 2">{{$agent->basic_address2}}</textarea> -->

                                        </div>

                                    </div>



                                    <div class="form-tab {{ $errors->has('country') ? ' has-error' : '' }} ">

                                        <label class="col-md-3">Country :</label>

                                        <div class="col-lg-7 col-md-8">

                                            <div class="row">

                                                <div class="col-md-4">

                                                    <!--<select name="basic_country" id="basic_country" data-country="{{$agent->basic_country}}"  class="form-control bfh-countries countryId" placeholder="State">

                                                </select>-->

                                                    <select name="basic_country" id="basic_country" data-country="USA" class="form-control bfh-countries123" placeholder="Country">



                                                        <option value="">Select</option>



                                                        <option value="USA" @if($agent->basic_country=='USA') selected @endif>USA</option>



                                                        <!--<option value="India">India</option>-->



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

                                        <div class="col-lg-7 col-md-8">

                                            <div class="row">

                                                <div class="col-md-4 col-xs-4">

                                                    <input type="text" onchange="FillPhical1(this.form)" value="{{$agent->basic_city}}" name="basic_city" id="basic_city" class="form-control" placeholder="City">

                                                    @if ($errors->has('basic_city'))

                                                    <span class="help-block">

                                                        <strong>{{ $errors->first('basic_city') }}</strong>

                                                    </span>

                                                    @endif

                                                </div>

                                                <div class="col-md-4 col-xs-4">

                                                    <?php

                                                    $allstate = DB::table('statemaster')->where('countrycode', $agent->basic_country)->get();



                                                    ?>

                                                    <select id="stateold" name="basic_state" class="form-control  bfh-states1ff" data-country="countries_states1" data-state="{{ $agent->basic_state }}">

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

                                                <div class="col-md-4 col-xs-4">

                                                    <input type="text" value="{{$agent->basic_zip}}" onchange="FillPhical1(this.form)" name="basic_zip" id="basic_zip" class="form-control" placeholder="Zip">

                                                    @if ($errors->has('basic_zip'))

                                                    <span class="help-block">

                                                        <strong>{{ $errors->first('basic_zip') }}</strong>

                                                    </span>

                                                    @endif

                                                </div>

                                            </div>

                                        </div>

                                    </div>



                                    <div class="form-tab">

                                        <label class="col-md-3">Telephone 1 :</label>

                                        <div class="col-lg-7 col-md-8">

                                            <div class="row">

                                                <div class="col-md-4 col-xs-4">

                                                    <input type="tel" onchange="FillPhical1(this.form)" value="{{$agent->basic_telephone1}}" id="basic_telephone1" name="basic_telephone1" class="form-control" data-country="countries_states1" placeholder="(000)000-0000">

                                                    @if ($errors->has('basic_telephone1'))

                                                    <span class="help-block">

                                                        <strong>{{ $errors->first('basic_telephone1') }}</strong>

                                                    </span>

                                                    @endif

                                                </div>

                                                <div class="col-md-4 col-xs-4">

                                                    <select name="basic_telephone_type1" onchange="FillPhical1(this.form)" id="basic_telephone_type1" class="form-control" placeholder="">

                                                        <option value="">Select</option>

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

                                                <div class="col-md-4 col-xs-4">

                                                    <input class="form-control fsc-input" onchange="FillPhical1(this.form)" @if($agent->basic_telephone_type1=='Office') @else readonly="" @endif id="basic_ext1" onkeypress="return isNumberKey(event)" name="basic_ext1" value="{{ $agent->basic_ext1}}" placeholder="Ext" type="text">

                                                </div>

                                            </div>

                                        </div>

                                    </div>



                                    <div class="form-tab">

                                        <label class="col-md-3">Telephone 2 :</label>

                                        <div class="col-lg-7 col-md-8">

                                            <div class="row">

                                                <div class="col-md-4 col-xs-4">

                                                    <input type="tel" onchange="FillPhical1(this.form)" value="{{$agent->basic_telephone2}}" id="basic_telephone2" name="basic_telephone2" class="form-control" data-country="countries_states1" placeholder="(000)000-0000">

                                                    @if ($errors->has('basic_telephone2'))

                                                    <span class="help-block">

                                                        <strong>{{ $errors->first('basic_telephone2') }}</strong>

                                                    </span>

                                                    @endif

                                                </div>

                                                <div class="col-md-4 col-xs-4">

                                                    <select name="basic_telephone_type2" onchange="FillPhical1(this.form)" id="basic_telephone_type2" class="form-control" placeholder="">

                                                        <option value="">Select</option>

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

                                                <div class="col-md-4 col-xs-4">

                                                    <input class="form-control fsc-input" onchange="FillPhical1(this.form)" @if($agent->basic_telephone_type2=='Office') @else readonly="" @endif id="basic_ext2" onkeypress="return isNumberKey(event)" name="basic_ext2" value="{{$agent->basic_ext2}}" placeholder="Ext" type="text">

                                                </div>

                                            </div>

                                        </div>

                                    </div>



                                    <div class="form-tab ">

                                        <label class="col-md-3">Email :</label>

                                        <div class="col-lg-7 col-md-8">

                                         

                                                    <input type="text" value="{{$agent->basic_email}}" id="basic_email" name="basic_email" class="form-control" placeholder="Email">

                                             

                                        </div>

                                    </div>



                                    <div class="form-tab">

                                        <label class="col-md-3">Fax :</label>

                                        <div class="col-lg-7 col-md-8">

                                            <div class="row">

                                                <div class="col-md-4">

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

                                        <div class="col-lg-7 col-md-8">

                                            <div class="row">

                                                <div class="col-md-4">

                                                <select name="adminstatus" id="adminstatuss" class="form-control fsc-input @if ($agent->status == '1') Green @elseif ($agent->status == '2') Hold @else Red @endif">

                                                <option value="0" class="Red" @if($agent->status=='0') selected @endif>Inactive</option>

                                                <option value="2" class="Hold" @if($agent->status=='2') selected @endif>Hold</option>

                                                <option value="1" class="Green" @if($agent->status=='1') selected @endif>Active</option>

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

                                        <div class="col-lg-7 col-md-8">                                            

                                            <input style="position: relative;top: 2px;left: 3px;" type="checkbox" @if($agent->same_physical) checked @endif class="" id="billingphical" name="billingphical" onclick="FillPhical(this.form)" value="1"> <label style="padding-left: 8px;">Same As Company Address</label>

                                               

                                        </div>

                                    </div>



                                    <div class="form-tab ">

                                        <label class="col-md-3">Physical Address 1 :</label>

                                        <div class="col-lg-7 col-md-8">

                                           

                                            <input type="text" class="form-control" id="physical_1" name="physical_1" value="{{ $agent->physical_1}}" @if($agent->same_physical) readonly @endif>

                                               

                                        </div>

                                    </div>

                                    <div class="form-tab">

                                        <label class="col-md-3">Physical Address 2 :</label>

                                        <div class="col-lg-7 col-md-8">

                                         

                                            <input type="text" class="form-control" id="physical_2" name="physical_2" value="{{ $agent->physical_2}}" @if($agent->same_physical) readonly @endif>

                                               

                                        </div>

                                    </div>



                                    <div class="form-tab">

                                        <label class="col-md-3">City / State / Zip :</label>

                                        <div class="col-lg-7 col-md-8">

                                            <div class="row">

                                                <div class="col-md-4 col-xs-4">

                                                    <input name="physical_city" value="{{ $agent->physical_city}}" type="text" id="physical_city" class="form-control" @if($agent->same_physical) readonly @endif>

                                                </div>



                                                <div class="col-md-4 col-xs-4">

                                                    <input name="physical_state" value="{{ $agent->physical_state}}" type="text" id="physical_state" class="form-control" @if($agent->same_physical) readonly @endif>

                                                    <!--<select name="physical_state" id="physical_state" class="form-control   bfh-states" data-country="countries_states1" data-state="{{$agent->physical_state}}" @if($agent->same_physical) readonly style="pointer-events:none;appearance:none;" @endif >

                                                    </select>-->

                                                </div>

                                                <div class="col-md-4 col-xs-4">

                                                    <input name="physical_zip" onkeypress="return isNumberKey(event)" value="{{ $agent->physical_zip}}" type="text" id="physical_zip" @if($agent->basic_country == 'USA') maxlength="5" minlength="5" @else maxlength="6" minlength="6" @endif class="form-control" @if($agent->same_physical) readonly @endif>



                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                    <div class="form-tab">

                                        <label class="control-label col-md-3">County :</label>



                                        <div class="col-lg-7 col-md-8">

                                            <div class="row" id="selectphicaladdress">

                                                <div class="col-md-4 col-xs-4">

                                                    <select name="physical_county" id="physical_county" class="form-control">

                                                        <option value="">Select</option>

                                                        @foreach($taxstate as $v)



                                                        <option value="{{$v->county}}" @if($v->county==$agent->physical_county) selected @endif>{{$v->county}}</option>

                                                        @endforeach

                                                    </select>

                                                </div>

                                                <div class="col-md-4 col-xs-4">

                                                    <input name="physical_countyno" value="{{ $agent->physical_county_no}}" type="text" id="physical_county_no" class="form-control" readonly="">

                                                </div>

                                            </div>

                                            <div class="row" id="selectphicaladdressshow" style="display:none;">

                                                <div class="col-md-4 col-xs-4">

                                                    <!-- <input name="physical_county_no" value="" type="text" id="physical_county" class="form-control" readonly=""> -->

                                                </div>

                                            </div>



                                        </div>



                                    </div>



                                    <div class="form-tab" style="margin-top: 20px;">

                                        <div class="col-xs-12">

                                            <div class="btn-box">

                                                <ul>

                                                    <li><button type="submit" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important">Save</button></li>

                                                    <li><a href='{{url('/Ganesh-Admin/agent')}}' class="btn_new_cancel" style="padding:0px !important;width:78px !important;height:26px !important;margin-left: 30px;"> Cancel </a></li>

                                                </ul>

                                            </div>

                                        </div>

                                    </div>

                                </form>

                            </div>



                            <div class="tab-pane {{$active2}}" id="2">

                                <div class="continfo_tabs_main">



                                    <div class="add-btns">



                                        <a class="btn btn-primary note contact-table pull-right add-button" data-toggle="modal" data-target="#addContact">Add Contact</a>

                                        <span class="recordContact" style="display: none; padding: 15px; margin-bottom: 20px; border: 1px solid transparent; font-size: 18px; color: #00a65a !important; border-radius: 3px; font-weight: 600;"></span>

                                    </div>

                                    <div id="addContactTable">

                                        <div class="table-responsive">

                                            <table class="table table-hover table-bordered dataTable no-footer text-left" id="ContactDataTable">

                                                <thead class="table-thead">

                                                    <tr>

                                                        <th style="text-align: center;width: 20px;">No</th>

                                                        <th style="text-align: center;width: 80px;">Agent ID</th>

                                                        <th style="text-align: center;width: 190px;">Name</th>

                                                        <th style="text-align: center;width: 50px;">Country</th>

                                                        <th style="text-align: center;min-width: 70px;">Telephone</th>

                                                        <th style="text-align: center;min-width: 70px;">Fax</th>

                                                        <th style="text-align: center;width: 190px;">Email</th>

                                                        <th style="text-align: center;" class="noExport">Action</th>

                                                    </tr>

                                                </thead>

                                                <tbody>

                                                    @foreach ($agentContactData as $agt)

                                                    <tr>

                                                        <td style="text-align: center">{{ $loop->index + 1 }}</td>

                                                        <td style="text-align: center">{{ $agt->agent_dmi_id }}

                                                        </td>

                                                        <td style="white-space: nowrap;">{{ ucfirst($agt->nametype) }} {{ ucfirst($agt->fname) }} @if($agt->mname !== '') {{ ucfirst($agt->mname) }} @endif {{ ucfirst($agt->lname) }}</td>

                                                        <td style="text-align: center">{{ $agt->country }}

                                                        </td>

                                                        <td style="text-align: center">{{ $agt->telephone1 }}</td>

                                                        <td style="text-align: center">{{ $agt->fax }}

                                                        </td>

                                                        <td>{{ $agt->email }}

                                                        </td>

                                                        <td style="text-align:center; display: flex; justify-content: center; margin-bottom: 10px;" >

                                                            <a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="getContact({{ $agt->id }})" data-id="{{ $agt->id }}"><i class="fa fa-edit" ></i></a>

                                                            <a class="btn-action btn-delete" style="background:transparent" onclick="if(confirm('Are you sure, You want to delete this record'))

                                                            {event.preventDefault(); document.getElementById('delete_id_{{$agt->id}}').submit(); } else{event.preventDefault(); }" href="#"><i class="fa fa-trash" style="margin: 0;"></i></a>

                                                            <form action="{{ route('deleteAgentContactInfo', $agt->id) }}" method="post" style="display:none" id="delete_id_{{ $agt->id }}"> {{ csrf_field() }} {{ method_field('POST') }} </form>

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

                                <div class="modal-dialog">



                                    <!-- Modal content-->

                                    <div class="modal-content note">

                                        <div class="modal-header">

                                            <span class="pull-left col-md-4 modal-heading" style=" ">{{$agent->agent_id}}</span>

                                            <h4 class="modal-title col-md-4 modal-heading" style=" ">Add Contact</h4>

                                            @if($agent->usertype=='Agency')

                                            <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{$agent->company_name}}</span>

                                            @else

                                            <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{$agent->fname}} @if($agent->mname) {{$agent->mname}} @endif {{$agent->lname}}</span>

                                            @endif



                                            <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>

                                        </div>

                                        <form action="" method="post">

                                            {{ csrf_field() }}

                                            <input type="hidden" id="dmiagent_id" value="{{$agent->agent_id}}">

                                            <div class="modal-body" style="width: 100%;">

                                               

                                                <div class="form-tab name-box">

                                                    <label class="col-md-3">Name : <span class="star-required"></span></label>

                                                    <div class="col-md-9">

                                                        <div class="row">

                                                            <div class="col-md-2 col-xs-2">



                                                                <select name="typename" id="typename1" onchange="checkasterisk('typename1')" class="form-control">

                                                                   <option value="">Sel.</option>

                                                                    <option value="Mr">Mr.</option>

                                                                    <option value="Mrs">Mrs.</option>

                                                                    <option value="Miss">Miss.</option>

                                                                </select>



                                                            </div>

                                                            <div class="col-md-4 col-xs-4 {{ $errors->has('fname') ? ' has-error' : '' }}">

                                                                <input type="text" name="fname" id="fname1" onkeyup="checkasterisk('fname1')" class="form-control" placeholder="First Name">

                                                                @if ($errors->has('fname'))

                                                                <span class="help-block">

                                                                    <strong>{{ $errors->first('fname') }}</strong>

                                                                </span>

                                                                @endif

                                                            </div>

                                                            <div class="col-md-2 col-xs-2 {{ $errors->has('mname') ? ' has-error' : '' }}">

                                                                <input type="text" name="mname" id="mname1" class="form-control" placeholder="Middle">

                                                                @if ($errors->has('mname'))

                                                                <span class="help-block">

                                                                    <strong>{{ $errors->first('mname') }}</strong>

                                                                </span>

                                                                @endif

                                                            </div>

                                                            <div class="col-md-4 col-xs-4 {{ $errors->has('lname') ? ' has-error' : '' }}">

                                                                <input type="text" name="lname" id="lname1" onkeyup="checkasterisk('lname1')" class="form-control" placeholder="Last Name">

                                                                @if ($errors->has('lname'))

                                                                <span class="help-block">

                                                                    <strong>{{ $errors->first('lname') }}</strong>

                                                                </span>

                                                                @endif

                                                            </div>

                                                            

                                                            <div class="col-xs-1 business_no-asterisk error" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                                                        </div>

                                                    </div>

                                                </div>

                                             

                                                <div class="form-tab">

                                                    <div class="col-md-3"></div>

                                                    <div class="col-md-6">

                                                        <div class="row">

                                                            <div class="col-md-11" style="display: flex;">

                                                                <input type="checkbox" class="" id="billingcontact" name="billingcontact" onclick="Fillcontactadd(this.form)">

                                                                <label style="margin-left: 15px;">Same As basic Address</label>

                                                            </div>

                                                        </div>

                                                    </div>

                                                </div>

                                               

                                                <div class="form-tab {{ $errors->has('address1') ? ' has-error' : '' }}">

                                                    <label class="col-md-3">Address 1 : </label>

                                                    <div class="col-md-9 {{ $errors->has('address1') ? ' has-error' : '' }}">

                                                        <div class="row">

                                                            <div class="col-xs-11">

                                                                <input type="text" name="address1" id="address1" class="form-control" value="" placeholder="Address 1">

                                                                @if ($errors->has('address1'))

                                                                <span class="help-block">

                                                                    <strong>{{ $errors->first('address1') }}</strong>

                                                                </span>

                                                                @endif

                                                            </div>

                                                            

                                                        </div>

                                                        

                                                    </div>

                                                    

                                                </div>

                                               

                                                

                                                <div class="form-tab">

                                                    <label class="col-md-3">Address 2 :</label>

                                                    <div class="col-md-9 {{ $errors->has('address2') ? ' has-error' : '' }}">

                                                        <div class="row">

                                                            <div class="col-xs-11">

                                                                <input type="text" name="address2" id="address2" class="form-control" placeholder="Address 2">

                                                                @if ($errors->has('address2'))

                                                                <span class="help-block">

                                                                    <strong>{{ $errors->first('address2') }}</strong>

                                                                </span>

                                                                @endif

                                                            </div>

                                                        </div>

                                                    </div>

                                                </div>

                                               

                                             

                                                <div class="form-tab {{ $errors->has('country') ? ' has-error' : '' }}">

                                                    <label class="col-md-3">Country : </label>

                                                    <div class="col-md-8 pr-0">

                                                        <div class="row">

                                                            <div class="col-xs-4">

                                                                <select name="country" id="countries_states1" data-country="USA" class="form-control countryId1 bfh-countries" placeholder="State">



                                                                </select>

                                                                @if ($errors->has('country'))

                                                                <span class="help-block">

                                                                    <strong>{{ $errors->first('country') }}</strong>

                                                                </span>

                                                                @endif

                                                            </div>

                                                            

                                                        </div>

                                                    </div>

                                                </div>

                                             

                                                <div class="form-tab">

                                                    <div class="col-md-3"></div>

                                                    <div class="col-md-6">

                                                        <div class="row">

                                                            <div class="col-md-8">

                                                                <input type="checkbox" class="" id="billingcity" name="billingcity" onclick="Fillcity(this.form)"> <label style="margin-left: 15px;">Same As Basic City </label>

                                                            </div>

                                                        </div>

                                                    </div>

                                                </div>

                                                

                                                <div class="form-tab {{ $errors->has('city') ? ' has-error' : '' }}{{ $errors->has('state') ? ' has-error' : '' }}{{ $errors->has('zip') ? ' has-error' : '' }}">

                                                    <label class="col-md-3">City / State / Zip : </label>

                                                    <div class="col-md-8 pr-0">

                                                        <div class="row">

                                                            <div class="col-xs-4  {{ $errors->has('city') ? ' has-error' : '' }}">

                                                                <input type="text" name="city" id="city"  class="form-control" placeholder="City">

                                                                @if ($errors->has('city'))

                                                                <span class="help-block">

                                                                    <strong>{{ $errors->first('city') }}</strong>

                                                                </span>

                                                                @endif

                                                            </div>



                                                            <div class="col-xs-4">

                                                                <?php

                                                                $statenamelist = DB::table('statemaster')->where('countrycode', $agent->basic_country)->get()

                                                                ?>



                                                                <select id="statenew" name="state" class="form-control">

                                                                    <option value="">Select</option>

                                                                    @foreach($statenamelist as $statename)

                                                                    <option value="{{$statename->code}}">{{$statename->code}}</option>

                                                                    @endforeach

                                                                </select>



                                                                @if ($errors->has('state'))

                                                                <span class="help-block">

                                                                    <strong>{{ $errors->first('state') }}</strong>

                                                                </span>

                                                                @endif

                                                            </div>



                                                            <div class="col-xs-4 {{ $errors->has('zip') ? ' has-error' : '' }}">

                                                                <input type="text" id="zip" name='zip'  class="form-control" placeholder="Zip">

                                                                @if ($errors->has('zip'))

                                                                <span class="help-block">

                                                                    <strong>{{ $errors->first('zip') }}</strong>

                                                                </span>

                                                                @endif

                                                            </div>

                                                           



                                                        </div>

                                                    </div>

                                                </div>

                                            

                                                <div class="form-tab">

                                                    <div class="col-md-3"></div>

                                                    <div class="col-md-6">

                                                        <div class="row">

                                                            <div class="col-md-11">

                                                                <input type="checkbox" class="" id="billingtelephone" name="billingtelephone" onclick="Filltelephone(this.form)"> <label style="margin-left: 15px;">Same As Basic Telephone</label>



                                                            </div>

                                                        </div>

                                                    </div>

                                                </div>

                                              

                                                <div class="form-tab {{ $errors->has('telephone1') ? ' has-error' : '' }} {{ $errors->has('telephone_type1') ? ' has-error' : '' }}">

                                                    <label class="col-md-3">Telephone 1 : </label>

                                                    <div class="col-md-8 pr-0">

                                                        <div class="row">

                                                            <div class="col-md-4 col-xs-4">

                                                                <input type="text" class="form-control" data-country="countries_states1" name="telephone1" id="telephone1"  placeholder="Telephone No">

                                                                @if ($errors->has('telephone1'))

                                                                <span class="help-block">

                                                                    <strong>{{ $errors->first('telephone1') }}</strong>

                                                                </span>

                                                                @endif

                                                            </div>

                                                            <div class="col-md-4 col-xs-4">

                                                                <select name="telephone_type1" id="telephone_type1" class="form-control" placeholder="">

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

                                                            <div class="col-md-4 col-xs-4">

                                                                <input type="text" class="form-control" id="ext1" onkeypress="return isNumberKey(event)" readOnly name='ext1' placeholder="Extension">

                                                            </div>

                                                        

                                                        </div>

                                                    </div>

                                                </div>

                                            

                                            

                                                <div class="form-tab {{ $errors->has('telephone2') ? ' has-error' : '' }} {{ $errors->has('telephone_type2') ? ' has-error' : '' }}">

                                                    <label class="col-md-3">Telephone 2 :</label>

                                                    <div class="col-md-8 pr-0">

                                                        <div class="row">

                                                            <div class="col-md-4 col-xs-4">

                                                                <input type="text" class="form-control" data-country="countries_states1" name="telephone2" id="telephone2"  placeholder="Telephone No">

                                                                @if ($errors->has('telephone2'))

                                                                <span class="help-block">

                                                                    <strong>{{ $errors->first('telephone2') }}</strong>

                                                                </span>

                                                                @endif

                                                            </div>

                                                            <div class="col-md-4 col-xs-4">

                                                                <select name="telephone_type2" id="telephone_type2"  class="form-control" placeholder="">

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

                                                            <div class="col-md-4 col-xs-4">

                                                                <input type="text" class="form-control" id="ext2" onkeypress="return isNumberKey(event)" readOnly name='ext2' placeholder="Extension">

                                                            </div>

                                                            

                                                        </div>

                                                    </div>

                                                </div>

                                                

                                                

                                                <div class="form-tab {{ $errors->has('fax') ? ' has-error' : '' }}">

                                                    <label class="col-md-3">Fax :</label>

                                                    <div class="col-md-9">

                                                        <div class="row">

                                                            <div class="col-xs-11">

                                                                <input type="text" class="form-control " data-country="countries_states1" id="fax" name="fax" placeholder="Fax">

                                                                @if ($errors->has('fax'))

                                                                <span class="help-block">

                                                                    <strong>{{ $errors->first('fax') }}</strong>

                                                                </span>

                                                                @endif

                                                            </div>

                                                            

                                                        </div>

                                                    </div>

                                                </div>

                                         

                                                <div class="form-tab">

                                                    <div class="col-md-3"></div>

                                                    <div class="col-md-6">

                                                        <div class="row">

                                                            <div class="col-xs-11">

                                                                <input type="checkbox" class="" id="billingemail" name="billingemail" onclick="Fillemail(this.form)"> <label style="margin-left: 15px;">Same As Basic Email</label>

                                                            </div>

                                                        </div>

                                                    </div>

                                                </div>

                                                

                                                <div class="form-tab {{ $errors->has('email') ? ' has-error' : '' }}">

                                                    <label class="col-md-3">Email : </label>

                                                    <div class="col-md-9">

                                                        <div class="row">

                                                            <div class="col-xs-11">

                                                                <input type="text" class="form-control" id="email" name="email" placeholder="Email">

                                                                @if ($errors->has('email'))

                                                                <span class="help-block">

                                                                    <strong>{{ $errors->first('email') }}</strong>

                                                                </span>

                                                                @endif

                                                                <div class="emailError" role="alert" style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;"></div>

                                                            </div>

                                                        

                                                        </div>

                                                    </div>

                                                </div>

                                                

                                            </div>

                                            <div class="modal-footer">

                                                <div class="col-xs-12">

                                                    <div class="btn-box">

                                                        <ul>

                                                            <li><input type="button" class="btn_new_save" id="addContactInfo" name="submit" value="Save"></li>

                                                            <li><a data-dismiss="modal" class="btn_new_cancel"> Cancel</a></li>

                                                        </ul>                                                        

                                                    </div>

                                                </div>

                                            </div>

                                        </form>

                                    </div>

                                </div>

                            </div>



                            <div id="editContact" class="modal fade" role="dialog">

                                <div class="modal-dialog">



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

                                                                <div class="col-md-2 col-xs-2">



                                                                    <select name="edit_typename" id="edit_typename" class="form-control">

                                                                         <option value="">Sel.</option>

                                                                        <option value="mr">Mr.</option>

                                                                        <option value="mrs">Mrs.</option>

                                                                        <option value="miss">Miss.</option>

                                                                    </select>



                                                                </div>

                                                                <div class="col-md-4 col-xs-4  {{ $errors->has('edit_fname') ? ' has-error' : '' }}">

                                                                    <input type="text" name="edit_fname" id="edit_fname" class="form-control" placeholder="First Name">

                                                                    @if ($errors->has('edit_fname'))

                                                                    <span class="help-block">

                                                                        <strong>{{ $errors->first('edit_fname') }}</strong>

                                                                    </span>

                                                                    @endif

                                                                </div>

                                                                <div class="col-md-2 col-xs-2  {{ $errors->has('edit_mname') ? ' has-error' : '' }}">

                                                                    <input type="text" name="edit_mname" id="edit_mname" class="form-control" placeholder="Middle">

                                                                    @if ($errors->has('edit_mname'))

                                                                    <span class="help-block">

                                                                        <strong>{{ $errors->first('edit_mname') }}</strong>

                                                                    </span>

                                                                    @endif

                                                                </div>

                                                                <div class="col-md-4 col-xs-4  {{ $errors->has('edit_lname') ? ' has-error' : '' }}">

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

                                                <div class="form-tab">

                                                    <div class="col-md-3"></div>

                                                    <div class="col-md-6">

                                                        <div class="row">

                                                            <div class="col-md-11" style="display: flex;margin-left: 8px;">

                                                                <input type="checkbox" id="billingcontactedit" name="billingcontact" 

                                                                    onclick="Fillcontactedit(this)">

                                                                <label for="billingcontactedit" style="margin-left: 15px;">Same As Basic Address</label>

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



                                                <div class="form-tab">

                                                    <div class="col-md-3"></div>

                                                    <div class="col-md-6">

                                                        <div class="row">

                                                            <div class="col-md-8" style="display: flex;margin-left: 8px;">

                                                            

                                                                <!-- Checkbox to trigger the function -->

                                                                <input type="checkbox" id="billingcityedit" name="billingcity" onclick="Fillcityedit(this)">

                                                                <label for="billingcityedit" style="margin-left: 15px;">Same As Basic City</label>

                                                           

                                                            </div>

                                                        </div>

                                                    </div>

                                                </div>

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



                                                <div class="form-tab">

                                                    <div class="col-md-3"></div>

                                                    <div class="col-md-6">

                                                        <div class="row">

                                                            <div class="col-md-11" style="display: flex;margin-left: 8px;">

                                                         

                                                            <!-- Checkbox for triggering the function -->

                                                            <input type="checkbox" id="billingtelephoneedit" name="billingtelephone" onclick="Filltelephoneedit(this)">

                                                            <label for="billingtelephoneedit" style="margin-left: 15px;">Same As Basic Telephone</label>



                                                            </div>

                                                        </div>

                                                    </div>

                                                </div>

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

                                                                    <option value="Mobile" @if($agent->telephone1_type == 'Mobile') selected @endif>Mobile</option>

                                                                    <option value="Home" @if($agent->telephone1_type == 'Home') selected @endif>Home</option>

                                                                    <option value="Work" @if($agent->telephone1_type == 'Work') selected @endif>Work</option>

                                                                    <option value="Office" @if($agent->telephone1_type == 'Office') selected @endif>Office</option>

                                                                    <option value="Other" @if($agent->telephone1_type == 'Other') selected @endif>Other</option>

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

                                                                <div class="col-md-8">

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



                                                <div class="form-tab">

                                                    <div class="col-md-3"></div>

                                                    <div class="col-md-6">

                                                        <div class="row">

                                                            <div class="col-xs-11" style="display: flex;margin-left: 8px;">

                                                            <input type="checkbox" id="billingemailedit" name="billingemail" onclick="Fillemailedit(this)">

                                                            <label for="billingemailedit" style="margin-left: 15px;">Same As Basic Email</label>

                                                            </div>

                                                        </div>

                                                    </div>

                                                </div>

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

                                                <div class="col-xs-12">

                                                    <div class="btn-box">

                                                        <input type="button" class="btn_new_save" id="editContactInfo" name="submit" value="Save">

                                                        <a data-dismiss="modal" class="btn btn-danger btn_new_cancel"> Cancel </a>

                                                    </div>

                                                </div>

                                            </div>

                                        </form>

                                    </div>

                                </div>

                            </div>

                            <div class="tab-pane {{$active9}}" id="9">



                                <?php

                                $affiliatename = DB::table('Agencyagent')->where('agency_id', $agent->id)->get();

                                ?>

                               

                                                        <div class="col-md-12 col-sm-12 col-xs-12">

                                    <div class="add-btns">

                                        <a class="btn btn-primary" href="javascript:void(0)" style="min-width:30px !important;float: right;" data-toggle="modal" data-target="#myModalagentadd">Add Agent / Employee / User</a>

                                    </div>



                                    <div class="table-responsive" style="overflow-x: auto !important;">

                                        <table class="table table-hover table-bordered dataTable no-footer text-left" id="NotesDataTableline1" style="margin-top: 0px !important;">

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

                                                <?php //$license = DB::table('AgencyInsurancelicense')->where('agent_id', $agent->id)->first();

                                                //dd($license);?>

                                            @foreach($affiliatename as $key=>$affiliate)

                                                @if($affiliate->usertype=='Agent')



                                                <tr>

                                                    <td style="text-align:center">{{++$key}}</td>

                                                    <td style="white-space: nowrap;">{{$affiliate->usertype}}</td> 

                                                    <td style="white-space: nowrap;">{{$affiliate->agent_id}}</td>

                                                    <td style="text-align:left;white-space: nowrap;">{{$affiliate->fname}} {{$affiliate->mname}} {{$affiliate->lname}}</td>

                                                    <td style="white-space: nowrap;">{{$affiliate->email}}</td>

                                                    <td  style="white-space: nowrap;">{{$affiliate->telephone1}}</td>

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

                                                   @php

                                                $agent_id = $affiliate->id;



                                                $used1 = DB::table('commercial_bond')->where('agentbond', $agent_id)->exists();

                                                $used2 = DB::table('commercial_health')->where('agenthealth', $agent_id)->exists();

                                                $used3 = DB::table('commercial_industry')->where('agentcomm', $agent_id)->exists();

                                                $used4 = DB::table('commercial_life')->where('agentlife', $agent_id)->exists();



                                                $used = $used1 || $used2 || $used3 || $used4;

                                            @endphp

                                                    <td style="white-space: nowrap;">

                                                    <a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="editAgent({{ $affiliate->id }})" data-id="{{ $affiliate->id }}"><i class="fa fa-edit"></i></a>

                                                    @if(!$used)

                                                    <a class="btn-action btn-delete" style="background:transparent" 

                                                    onclick="confirmDeletesa({{ $affiliate->id }})" href="#">

                                                        <i style="margin-left: 0 !important;" class="fa fa-trash"></i>

                                                    </a>

                                                   

                                                    @else

                                                     

                                                    <a class="btn-action btn-delete" style="background:transparent" 

                                                   href="#" data-toggle="modal" data-target="#UserrightsModaldelete">

                                                        <i class="fa fa-trash"></i>

                                                    </a>

                                                    @endif

                                                    <form action="{{ route('agenteeuserdelete', $affiliate->id) }}" method="POST" 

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

                                                <tr>

                                                    <td style="text-align:center">{{++$key}}</td>

                                                    <td style="white-space: nowrap;">E</td> 

                                                    <td style="white-space: nowrap;">{{$affiliate->agent_id}}</td>

                                                    <td style="text-align:left;white-space: nowrap;">{{$affiliate->fname}} {{$affiliate->mname}} {{$affiliate->lname}}</td>

                                                    <td style="white-space: nowrap;">{{$affiliate->email}}</td>

                                                    <td  style="white-space: nowrap;">{{$affiliate->telephone1}}</td>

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

                                                    <a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="editAgent({{ $affiliate->id }})" data-id="{{ $affiliate->id }}"><i class="fa fa-edit"></i></a>

                                                      @php

                                                $agent_id = $affiliate->id;



                                                $used1 = DB::table('commercial_bond')->where('agentbond', $agent_id)->exists();

                                                $used2 = DB::table('commercial_health')->where('agenthealth', $agent_id)->exists();

                                                $used3 = DB::table('commercial_industry')->where('agentcomm', $agent_id)->exists();

                                                $used4 = DB::table('commercial_life')->where('agentlife', $agent_id)->exists();



                                                $used = $used1 || $used2 || $used3 || $used4;

                                            @endphp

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

                                                    



                                                    <form action="{{ route('agenteeuserdelete', $affiliate->id) }}" method="POST" 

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

                                                <tr>

                                                    <td style="text-align:center">{{++$key}}</td>

                                                    <td style="white-space: nowrap;">U</td> 

                                                    <td style="white-space: nowrap;">{{$affiliate->agent_id}}</td>

                                                    <td style="text-align:left;white-space: nowrap;">{{$affiliate->fname}} {{$affiliate->mname}} {{$affiliate->lname}}</td>

                                                    <td style="white-space: nowrap;">{{$affiliate->email}}</td>

                                                    <td  style="white-space: nowrap;">{{$affiliate->telephone1}}</td>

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

                                                    <a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="editAgent({{ $affiliate->id }})" data-id="{{ $affiliate->id }}"><i class="fa fa-edit"></i></a>

                                                     @php

                                                $agent_id = $affiliate->id;



                                                $used1 = DB::table('commercial_bond')->where('agentbond', $agent_id)->exists();

                                                $used2 = DB::table('commercial_health')->where('agenthealth', $agent_id)->exists();

                                                $used3 = DB::table('commercial_industry')->where('agentcomm', $agent_id)->exists();

                                                $used4 = DB::table('commercial_life')->where('agentlife', $agent_id)->exists();



                                                $used = $used1 || $used2 || $used3 || $used4;

                                            @endphp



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

                                                  



                                                    <form action="{{ route('agenteeuserdelete', $affiliate->id) }}" method="POST" 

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

                                        </tbody>

                                        </table>

                                    </div>

                                </div>

                            </div>

                            <div class="tab-pane {{$active18}}" id="18" style="padding: 0px;">



                                <?php

                                $eandoins = DB::table('e_and_o_ins')->where('agent_id', $agent->id)->get();

                                ?>

                                <div class="col-md-12 col-sm-12 col-xs-12">

                                    <div class="add-btns">

                                        <a class="btn btn-primary " href="javascript:void(0)" style="min-width:30px !important;float: right;" data-toggle="modal"  data-target="#MymodalEandOins">Add E & O Ins</a>

                                    </div>



                                    <div class="table-responsive">

                                        <table class="table table-hover table-bordered dataTable no-footer text-left" id="EendODataTableline1">

                                            <thead class="table-thead">

                                                <tr>

                                                    <th width="4%">No.</th>

                                                    <th width="42%">Company Name</th>

                                                    <th>Coverage Amount</th>

                                                    <th >Policy Start Date</th>

                                                    <th>Policy End Date</th>

                                                    <th>Action</th>

                                                   

                                                </tr>

                                            </thead>

                                            <tbody>

                                                  @foreach($eandoins as $key=>$eandoinsdeatils)



                                                <tr>

                                                    <td style="text-align:center">{{++$key}}</td>  

                                                  



                                                    <td>{{$eandoinsdeatils->company_name}} </td>

                                                    <td style="text-align:right"> {{$eandoinsdeatils->coverage_amount}} </td>

                                                    <td style="text-align:center"> {{$eandoinsdeatils->policy_start_date}} </td>

                                                    <td style="text-align:center"> {{$eandoinsdeatils->policy_end_date}} </td>

                                                     <td style="text-align:center; display: flex;"> 

                                                      <a class="btn-action btn-view-edit Eandoinsedit" style="background:transparent" href="javascript:void(0)" data-toggle="modal"  data-target="#myModalEandoinsedit"   data-id="{{ $eandoinsdeatils->id }}"><i class="fa fa-edit"></i></a>

                                                    <a class="btn-action btn-delete" style="background:transparent" 

                                                    onclick="confirmDeletes({{ $eandoinsdeatils->id }})" href="#">

                                                        <i class="fa fa-trash"></i>

                                                    </a>



                                                    <form action="{{ route('eandoinsdelete', $eandoinsdeatils->id) }}" method="POST" 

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

                                <div class="col-md-12 col-sm-12 col-xs-12" style="padding: 0;">

                                    <div class="table-responsive">

                                        <table class="table table-hover table-bordered dataTable no-footer text-left" id="ConversationDataTableagentright">

                                            <div class="col-md-3 pull-right-add fixed-element">

                                            </div>



                                            <thead class="table-thead">

                                                <tr>

                                                    <th width="4%">No.</th>

                                                    <th width="4%"  style="white-space: nowrap;">Name.</th>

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

                                                    <td style="text-align:center;white-space: nowrap;">{{$affiliate->fname}} {{$affiliate->mname}} {{$affiliate->lname}}</td>



                                                    <td> <input type="checkbox" id="myCheckbox" name="addaccess" value="1" class="check disabled-checkbox" @if(isset($affiliate->addaccess)) checked @endif style="pointer-events:none" ></td>

                                                    <td> <input type="checkbox" id="addaccess6" name="addaccess" value="1" class="check custom-checkbox" @if(isset($affiliate->editaccess)) checked @endif style="pointer-events:none" ></td>

                                                    <td> <input type="checkbox" id="addaccess6" name="addaccess" value="1" class="check" @if(isset($affiliate->updateaccess)) checked @endif style="pointer-events:none" ></td>

                                                    <td> <input type="checkbox" id="addaccess6" name="addaccess" value="1" class="check" @if(isset($affiliate->deleteaccess)) checked @endif style="pointer-events:none" ></td>





                                                </tr>

                                                @endforeach

                                        </table>

                                    </div>

                                </div>

                            </div>

                            <div class="tab-pane {{$active3}}" id="3">

                                <form method="post" class="form-horizontal" id="editAgentForm" action="{{route('agent.update',$agent->id)}}" enctype="multipart/form-data">

                                    {{csrf_field()}} {{method_field('PATCH')}}

                                    <input type="hidden" name="tabtoredirect" value="3">

                                    <div class="form-tab-title top-form-tab-title">

                                        <h4 style="">Login Information</h4>

                                        <div class="active-width">

                                            <select name="locked" id="locked" class="form-control" style="height: 27px !important;">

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

                                        <label class="col-md-4 control-label">User Name :</label>

                                        <div class="col-lg-6 col-md-8">

                                            <input type="text" name="username" readonly value="{{$agent->email}}" class="form-control" placeholder="User Name">

                                        </div>

                                    </div>



                                    <div class="form-tab {{ $errors->has('password') ? ' has-error' : '' }}">

                                        <label class="col-md-4 control-label">Password :</label>

                                        <div class="col-lg-6 col-md-8">

                                            <input type="password" id="newpasspassword" name="password" data-bv-field="password" value="{{$agent->newpassword}}" class="form-control" readonly="">

                                            <span toggle="#password" class="fa fa-fw fa-eye field-icon toggle-password" onclick="myFunction()"></span>

                                            @if ($errors->has('password'))

                                            <span class="help-block">

                                                <strong>{{ $errors->first('password') }}</strong>

                                            </span>

                                            @endif

                                        </div>

                                    </div>

                                    <div class="form-tab">

                                        <label class="col-md-4 control-label">Reset Days : </label>

                                        <div class="col-lg-2 col-md-3  reset-day">

                                            <select name="reset" id="resetdays" class="form-control" readonly="" disabled onchange="addday(this)">

                                                <!--<option value="120">120</option>-->

                                                <option value=""></option>

                                                <option value="30" @if($agent->resetdays=='30') selected @endif>30</option>

                                                <option value="45" @if($agent->resetdays=='45') selected @endif>45</option>

                                                <option value="60" @if($agent->resetdays=='60') selected @endif>60</option>

                                                <option value="90" @if($agent->resetdays=='90') selected @endif>90</option>

                                                <option value="120" @if($agent->resetdays=='120') selected @endif>120</option>

                                            </select>

                                        </div>

                                        <label class="col-md-2 col-md-3 ">Reset Date : </label>

                                        <div class="col-md-3 col-lg-2 reset-day">

                                            <input type="text" name="reset_date" id="reset_date" value="@if($agent->resetdate) {{date('M/d/Y',strtotime($agent->resetdate))}} @endif" class="form-control reset_date" readonly="">



                                        </div>

                                    </div>

                                    <div class="form-tab-title">

                                        <h4>Security Information</h4>

                                    </div>

                                    <div class="form-tab paddingresponsive">

                                        <div class="col-lg-4 col-md-8" style="padding-left: 0px;">

                                        </div>

                                        <div class="col-lg-6 col-md-8" style="">



                                            <input type="checkbox" id="myCheck" onclick="myFunctioncheckbox()" name="myCheck"> <label class="fsc-form-label" for="myCheck" style="margin: 0;margin-left: 8px;"> Show Security Question </label>



                                        </div>

                                    </div>       

                                    <div class="questionbox" id="questionbox" style="display:none;" >                 

                                        <div class="form-tab">

                                            <label class="col-md-4 control-label">Security Q-1 :</label>

                                            <div class="col-lg-6 col-md-8">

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

                                            <label class="col-md-4 control-label">Answer Q-1 :</label>

                                            <div class="col-lg-6 col-md-8">

                                                <input type="password" id="ans1" name="ans1" readonly value="{{$agent->ans1}}" class="form-control" placeholder="">

                                                <span toggle="#ans1" class="fa fa-fw fa-eye field-icon toggle-password"></span>

                                            </div>

                                        </div>



                                        <div class="form-tab">

                                            <label class="col-md-4 control-label">Security Q-2 :</label>

                                            <div class="col-lg-6 col-md-8">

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

                                            <label class="col-md-4 control-label">Answer Q-2 :</label>

                                            <div class="col-lg-6 col-md-8">

                                                <input type="password" name="ans2" id="ans2" readonly value="{{$agent->ans2}}" class="form-control" placeholder="">

                                                <span toggle="#ans2" class="fa fa-fw fa-eye field-icon toggle-password"></span>

                                            </div>

                                        </div>



                                        <div class="form-tab">

                                            <label class="col-md-4 control-label">Security Q-3 :</label>

                                            <div class="col-lg-6 col-md-8">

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

                                            <label class="col-md-4 control-label">Answer Q-3 :</label>

                                            <div class="col-lg-6 col-md-8">

                                                <input type="password" id="ans3" name="ans3" readonly value="{{$agent->ans3}}" class="form-control" placeholder="">

                                                <span toggle="#ans3" class="fa fa-fw fa-eye field-icon toggle-password"></span>

                                            </div>

                                        </div>

                                   </div>



                                   <div class="modal-footer col-md-12" style="border: none;padding-bottom: 0;">



                                        <div class="btn-box" style="margin-top: 10px;">

                                            <ul>

                                                <li><button type="submit" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important; margin-bottom:0; ">Save</button></li>

                                                <li><a href='{{url('/Ganesh-Admin/agent')}}' class="btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important; margin-left: 15px;"> Cancel </a></li>

                                            </ul>

                                        </div>

                                    </div>

                                    <!-- <div class="form-tab">

                                        <div class="btn-box">



                                            <button type="submit" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important; margin-bottom:0; ">Save</button>

                                            <a href='{{url('/Ganesh-Admin/agent')}}' class="btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important; margin-left: 15px;"> Cancel </a>

                                        </div>

                                    </div> -->

                                </form>

                            </div>

                            

                            <div class="tab-pane {{$active4}}" id="4">

                                <form method="post" class="form-horizontal" id="editAgentForm" action="{{route('agent.update',$agent->id)}}" enctype="multipart/form-data">

                                    {{csrf_field()}} {{method_field('PATCH')}}

                                    <input type="hidden" name="tabtoredirect" value="4">

                                    <div class="form-tab" style="margin-top: 10px;">

                                        <label class="col-md-6 control-label">Subscription Access : </label>

                                        <div class="col-lg-6 col-md-6">

                                            <div class="row">

                                                <?php

                                                $getcountdetails = DB::table('Insurancelicense')->where('agent_id', $agent->id)->get()->count();

                                                ?>



                                                <div class="col-md-6">

                                              

                                                    <select name="adminstatus" id="adminstatus" class="form-control fsc-input @if ($agent->status == '1') Green @elseif ($agent->status == '2') Hold @else Red @endif">

                                                        <option value="" class="Orange">Select</option>

                                                        <option value="0" class="Red" @if($agent->status=='0') selected @endif>Inactive</option>

                                                        <option value="2" class="Hold" @if($agent->status=='2') selected @endif>Hold</option>

                                                        <option value="1" class="Green" @if($agent->status=='1') selected @endif>Active</option>

                                                    </select>

                                                </div>





                                            </div>

                                        </div>

                                    </div>

                                    <div class="form-tab">

                                        <div class="">



                                            <div class="btn-box" style="margin-top: 10px;">

                                                <button type="submit" class="btn_new_save" style="margin-bottom: 0;padding:0px !important; width:78px !important; height:26px !important">Save</button>

                                                <a href='{{url('/Ganesh-Admin/agent')}}' class="btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important; margin-left: 15px;"> Cancel </a>

                                                <!-- <button type="button" class="btn btn-primary1 btn_new_update_email" style="width:30%;" id="update_email">Update Email</button> -->

                                            </div>

                                        </div>

                                    </div>

                                </form>

                            </div>



                            <div class="tab-pane {{$active5}} formation-box" id="5">

                                <div class="form-tab-title top-form-tab-title">

                                        <h4>Formation Information</h4>

                                        <div class="active-width">

                                            <?php

                                           /*dd($agent);

                                            exit()*/

                                            ?>

                                    </div>

                                </div>

                                <?php

                                ?>

                                 

                                    <form method="post" class="form-horizontal" id="formation_info_form" enctype="multipart/form-data" action="{{ route('admin.updateadminformationsinfo',$agent->id) }}">

                                                             {{csrf_field()}} {{method_field('PATCH')}}

                                

                                    <div class="form-tab">

                                    



                                    <label class="col-lg-4 control-label col-md-4">Type of Entity :</label>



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



                                    <label class="col-lg-4 control-label col-md-4">State of Formation :</label>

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

                

                                                @if ($errors->has('state_of_formation'))

        

                                                <span class="help-block">

        

                                                    <strong>{{ $errors->first('state_of_formation') }}</strong>

        

                                                </span>

        

                                                @endif

        

                                            </div>

        

                                            <label class="col-md-4 control-label">Date of Formation :</label>

        

                                            <div class="col-md-4">

        

                                                <input name="date_of_formation" value="{{date('m/d/Y',strtotime(Auth::user()->date_of_formation))}}" type="text" placeholder="" id="date_of_formation" class="form-control" required readonly>

        

                                            </div>

                                        </div>

                                    </div>





                                </div>

                                <div class="form-tab">



                                    <label class="col-lg-4 col-md-4 control-label">Legal Name :</label>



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



                                    <label class="col-lg-4 col-md-4 control-label">Control Number :</label>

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

        

                                            <div class="col-lg-4 col-md-4 custom-disabled cut-sect">

        

                                                <input type="radio" id="corporation" name="corporation" @if(Auth::user()->corporation=='Corporation') checked @endif maxlength="8" value="Corporation" style="text-transform: capitalize;" placeholder="Control Number">

        

                                                <span class="cust01">Corporation</span>

        

                                            </div>

        

                                            <div class="col-md-4 custom-disabled cut-sect">

        

                                                <input type="radio"  id="corporation1" @if(Auth::user()->corporation=='LLC') checked @endif name="corporation" maxlength="8" value="LLC" style="text-transform: capitalize;" placeholder="Control Number">

        

                                               <span class="cust01"> LLC</span>

        

                                            </div>



                                        </div>

                                    </div>





                                </div>

                                <div class="form-tab">



                                    <label class="col-lg-4 col-md-4 control-label corporation-certi">Certificate Of Corporation :</label>



                                    <label class="col-lg-4 col-md-4 control-label  llc-certi">Certificate Of Organization :</label>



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



                                            <div class="col-lg-6 col-md-6 " style="padding-right:0;">



                                                <label for="sos_certi_one" class="uplod-btn" style="background-color: #0f5387; padding: 7px 10px !important; color: #fff; border-radius: 4px; cursor:pointer;position: relative;">



                                                    Browse for File ...



                                                    <input type="file" class="form-control" id="sos_certi_one" name="sos_certi_one" placeholder="" accept="application/pdf" style="visibility:hidden;position: absolute; top:0px;left:0;">

                                                </label>                                                





                                                @if($agent->sos_certi_one != null)

                                                <a class="btn-action btn-delete" href="javascript:void(0);"

                                                onclick="deleteCertificate({{ $agent->id }}, 'sos_certi_one')"

                                                style="border: 1px solid #e70000; border-radius: 3px; display: inline-flex; align-items: center; justify-content: center; margin-left: 10px;">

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



                                    <label class="col-lg-4 control-label col-md-4 corporation-certi">Articles Of Incorporation :</label>



                                    <label class="col-lg-4 control-label col-md-4 llc-certi">Articles Of Organization :</label>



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



                                            <div class="col-lg-6 col-md-6 " style="padding-right:0;">



                                                <label for="sos_certi_two" style="background-color: #0f5387; padding: 7px 10px !important; color: #fff; border-radius: 4px; cursor:pointer;position: relative;">



                                                    Browse for File ...



                                                    <input type="file" class="form-control" accept="application/pdf" id="sos_certi_two" name="sos_certi_two" placeholder="" style="visibility:hidden;position: absolute; top:0px;left:0;">

                                                </label>



                                                @if($agent->sos_certi_two != null)

                                                <a class="btn-action btn-delete" href="javascript:void(0);"

                                                onclick="deleteCertificate({{ $agent->id }}, 'sos_certi_two')"

                                                style="border: 1px solid #e70000; border-radius: 3px; display: inline-flex; align-items: center; justify-content: center; margin-left: 10px;">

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



                                <label class="col-lg-4 col-md-4 control-label" style="padding: 10px 0 !important;">Secretary of State :</label>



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



                                    <label class="col-lg-4 col-md-4 control-label">Agent Name :</label>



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



                                                <div class="col-md-5 col-xs-5">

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



                                <div class="form-tab-title">



                                    <h4>Shareholder Information</h4>



                                </div>



                                <div class="col-md-12 col-xl-12 col-sm-12 mb-1 text-right" style="margin-bottom: 3px; float:right;">



                                    <a href="javascript:void(0);" class="btn btn-success cloneRow add-button" data-toggle="modal" id="addShareholder" data-target="#addShareholdermodel">



                                        <span class="btn-label"><i class="mdi mdi-plus"></i></span>ADD



                                    </a>



                                </div>



                                <div class="col-md-12 col-xl-12 col-sm-12 ">

                                                

                                    <div class="table-responsive" style="overflow-x: auto !important;">  

                                    <?php

                                    $admin_shareholder= App\Models\admin_shareholder::where('agent_id', $agent->id)->get();    

                                    // $total =  App\admin\agent_shareholder::where('agent_id', $agent->id)->sum('agent_per');    

                                    ?> 

                                    <table class="table table-hover table-bordered" id="sharetable">



                                        <thead>



                                            <tr>



                                            <th style="width: 40px;">No</th>



                                            <th style="width: 200px;">First Name </th>



                                            <th style="width: 200px;">Middle Name</th>



                                            <th style="width: 200px;">Last Name</th>



                                            <th style="width: 100px;">Position</th>



                                            <th style="width: 120px;">Percentage</th>



                                            <th style="width: 120px;">Orignal Issue</th>



                                            <th style="width: 140px;" >Effective Date</th>



                                            <th style="width: 100px;">Status </th>



                                            <th style="width: 100px;" class="noExport">Action </th>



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

                                                    <span style="text-align:center;color:green;font-size: 24px;width:100%;" class="right-symbol">&#10003;</span> 

                                                    @endif</td>  



                                                <td style="text-align:center;">{{ date('m/d/Y', strtotime($ak->effective_date)) }}</td> 



                                                <td>{{$ak->agentstatus}}</td>



                                                <td style="text-align:center; white-space: nowrap;">



                                                

                                                <a href="" style="background:transparent" class="edit_button_agentdetail btn-action btn-view-edit" data-toggle="modal" id="editShareholder"  data-id="{{$ak->id}}" data-target="#editShareholdermodel" style="margin:0;"><i class="fa fa-edit" style=" !important; margin:0;"></i></a>

                                                



                                                <a href="#" class="remove_button_bankdetail btn-action" data-id="{{$ak->id}}-{{$agent->id}}"><i class="fa fa-trash" style=" margin:0;"></i></a>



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



                                    <div class="btn-box" style="margin-top: 10px;">

                                        <button type="submit" class="btn_new_save" style="margin-bottom: 0;padding:0px !important; width:78px !important; height:26px !important">Save</button>

                                        <a href='{{url('/Ganesh-Admin/agent')}}' class="btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important; margin-left: 15px;"> Cancel </a>

                                        <!-- <button type="button" class="btn btn-primary1 btn_new_update_email" style="width:30%;" id="update_email">Update Email</button> -->

                                    </div>

                                </div>

                                </div>

                            

                                </form>  



                            </div>



                                               

                



                <div class="modal fade" id="addShareholdermodel" tabindex="-1" role="dialog" aria-labelledby="addShareholdermodel" aria-hidden="true">

                    <div class="modal-dialog" role="document" style="max-width: 600px;">  

                        <div class="modal-content">

                            <div class="modal-header">

                                <h3 class="modal-title modal-heading" id="exampleModalLabel"><b>Add Shareholder / Officer Information</b></h3>

                                <button type="button" class="close close-btn" data-dismiss="modal" id="addShareholdermodel" style="position: absolute;float: right;right: 0;">×</button>

                            </div>



                            <form method="post" class="form-horizontal" id="agen_info_form" enctype="multipart/form-data" action="{{ route('admin.adminshareinformations',$agent->id) }}">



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

                                                <div class="col-md-8">

                                                <select class="form-control agent4 select_position" name="agent_position" required>

                                                    <option value="">Select Position</option>

                                                    <option value="CEO">CEO/(President)</option>

                                                    <option value="CFO">CFO</option>

                                                    <option value="Secretary">Secretary</option>

                                                </select>

                                                </div>

                                                <div class="col-xs-1 purchase_estimate_date-asteriskagent4 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                                            </div>

                                        </div>

                                        

                                        <div class="col-xs-12">

                                            <div class="form-group" >

                                                <label class="col-md-3 control-label ">Original Issue  :<span class="star-required"></span></label>

                                                <div class="col-md-8" style="margin-top:5px;">

                                                <input type="checkbox" class="check add-c" style="" name="agent_orignalissue" value="Yes" onchange="updateCheckboxValue(this)" >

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



                                <h3 class="modal-title modal-heading" id="exampleModalLabel"><b>Edit Shareholder / Officer Information</b></h3>

                                <button type="button" class="close close-btn" data-dismiss="modal">×</button>



                            </div>



                            <form method="post" class="form-horizontal" id="agen_info_form" enctype="multipart/form-data" action="{{ route('admin.updateadminshareinformations', $agent->id) }}">



                                {{csrf_field()}}

                                <input type="hidden" name="agentid" id="agentid" value="">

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

                                                    <input type="checkbox" class="check add-c" style="opacity:60;width:15px;height:15px; top:8px;" name="agent_orignalissue" id="agent_orignalissue" value="Yes" onchange="updateCheckboxValue1(this)">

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



                            <div class="tab-pane {{$active7}}" id="7">

                                <div class="responsibility-8">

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

                                <div class="add-btns" style="margin-bottom: -35px !important;margin-top: 10px;">

                                    <div style="">

                                        <!-- Year Filter -->

                                        <div style="margin-bottom: 0px;">

                                            <!-- Year Filter (Dynamic) -->

                                            <span style=" display: inline-block;">Filters :</span>

                                            <select id="yearFilters" class="form-control" style="width: 170px; display: inline-block;">

                                                <option value="">Select Year</option>

                                                 @foreach($years as $year)

                                                    <option value="{{ $year }}">{{ $year }}</option>

                                                 @endforeach

                                            </select>



                                            <!-- Type of Policy Filter -->

                                            <input type="text" id="policyTypeFilters" class="form-control" placeholder="Type of Policy" style="width: 170px; display: inline-block; margin-left: 10px;">



                                            <input type="text" id="insuranceCompanyFilters" class="form-control" placeholder="Insurance Company" style="width: 170px; display: inline-block; margin-left: 10px;">

                                        </div>

                                    </div>

                                </div>

                                

                                <div id="addpolicyTable">

                                    <div class="table-responsive" style="overflow-x: auto !important;">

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

                                                $datainsl = DB::table('commercial_life')

                                                    ->where('agent', $agent->id)

                                                    ->get();

                                                ?>

                                                @if ($datains->isEmpty() && $datainsb->isEmpty() && $datainsh->isEmpty() && $datainsl->isEmpty())

                                                    <tr>

                                                        <td colspan="9" style="text-align: center;">No data available</td>

                                                    </tr>

                                                @else

                                                    @foreach ($datains as $ins)

                                                        <tr>

                                                            <td style="text-align: center;"></td>

                                                            <td style="text-align: center;">



                                                                {{date('m/d/Y',strtotime($ins->effective_date))}}<br>

                                                                {{date('m/d/Y',strtotime($ins->expiry_date))}}





                                                            </td>

                                                            

                                                            <td style="text-align: center;">

                                                            <a href="{{ url('Ganesh-Admin/customer/'.$ins->member_id.'/edit') }}?tab=6&active=1&modal={{ $ins->id }}" style="text-decoration: underline;">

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

                                                                        echo '<a href="' . url('Ganesh-Admin/customer') . '" style="text-decoration: underline;">' 

                                                                            . htmlspecialchars($cdata->filename) . 

                                                                            '</a>';

                                                                        

                                                                        // Line break and company name below

                                                                        echo '<br><a href="' . url('Ganesh-Admin/customer') . '">'

                                                                            . htmlspecialchars($cdata->company_name) . 

                                                                            '</a>';

                                                                    } else {

                                                                        echo '';

                                                                    }

                                                                    ?>

                                                            </td>

                                                            <td><a href="{{ url('/Ganesh-Admin/insurance') }}">{{ $ins->ins_company ?? '' }}</a></td>

                                                            <td><a href="{{ url('/Ganesh-Admin/insurance') }}">{{ $ins->wholseller ?? '' }}</td>

                                                            <td style="text-align: right;">{{ $ins->total_prime ?? '' }}</a></td>

                                                            <?php 

                                                                $agentData = DB::table('agents')->where('id', $ins->agent)->select('basic_state')->first();

                                                                ?>

                                                                <td style="text-align: center;">

                                                                    @if(!empty($agentData->basic_state))

                                                                        <a class="btn-action myModalCommRate" data-toggle="popover" title="State" data-placement="top"  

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

                                                            <td style="text-align: center;"></td>

                                                            <td style="text-align: center;">



                                                                {{date('m/d/Y',strtotime($ins->effective_date))}}<br>

                                                                {{date('m/d/Y',strtotime($ins->expiry_date))}}





                                                            </td>

                                                            

                                                            <td style="text-align: center;">

                                                            <a href="{{ url('Ganesh-Admin/customer/'.$ins->member_id.'/edit') }}?tab=13&active=1&modalb={{ $ins->id }}" style="text-decoration: underline;">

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

                                                                        echo '<a href="' . url('Ganesh-Admin/customer') . '" style="text-decoration: underline;">' 

                                                                            . htmlspecialchars($cdata->filename) . 

                                                                            '</a>';

                                                                        

                                                                        // Line break and company name below

                                                                        echo '<br><a href="' . url('Ganesh-Admin/customer') . '">'

                                                                            . htmlspecialchars($cdata->company_name) . 

                                                                            '</a>';

                                                                    } else {

                                                                        echo '';

                                                                    }

                                                                    ?>

                                                            </td>

                                                            <td><a href="{{ url('/Ganesh-Admin/insurance') }}">{{ $ins->ins_company ?? '' }}</a></td>

                                                            <td><a href="{{ url('/Ganesh-Admin/insurance') }}">{{ $ins->wholseller ?? '' }}</td>

                                                            <td style="text-align: right;">{{ $ins->total_prime ?? '' }}</a></td>

                                                            <?php 

                                                                $agentData = DB::table('agents')->where('id', $ins->agent)->select('basic_state')->first();

                                                                ?>

                                                                <td style="text-align: center;">

                                                                    @if(!empty($agentData->basic_state))

                                                                        <a class="btn-action myModalCommRate" data-toggle="popover" title="State" data-placement="top"  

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

                                                            <td style="text-align: center;"></td>

                                                            <td style="text-align: center;">



                                                                {{date('m/d/Y',strtotime($ins->effective_date))}}<br>

                                                                {{date('m/d/Y',strtotime($ins->expiry_date))}}





                                                            </td>

                                                            

                                                            <td style="text-align: center;">

                                                            <a href="{{ url('Ganesh-Admin/customer/'.$ins->member_id.'/edit') }}?tab=10&active=1&modalh={{ $ins->id }}" style="text-decoration: underline;">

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

                                                                        echo '<a href="' . url('Ganesh-Admin/customer') . ' " style="text-decoration: underline;">' 

                                                                            . htmlspecialchars($cdata->filename) . 

                                                                            '</a>';

                                                                        

                                                                        // Line break and company name below

                                                                        echo '<br><a href="' . url('Ganesh-Admin/customer') . ' ">'

                                                                            . htmlspecialchars($cdata->company_name) . 

                                                                            '</a>';

                                                                    } else {

                                                                        echo '';

                                                                    }

                                                                    ?>

                                                            </td>

                                                            <td><a href="{{ url('/Ganesh-Admin/insurance') }}">{{ $ins->ins_company ?? '' }}</a></td>

                                                            <td><a href="{{ url('/Ganesh-Admin/insurance') }}">{{ $ins->wholseller ?? '' }}</td>

                                                            <td style="text-align: right;">{{ $ins->total_prime ?? '' }}</a></td>

                                                            <?php 

                                                                $agentData = DB::table('agents')->where('id', $ins->agent)->select('basic_state')->first();

                                                                ?>

                                                                <td style="text-align: center;">

                                                                    @if(!empty($agentData->basic_state))

                                                                        <a class="btn-action myModalCommRate" data-toggle="popover" title="State" data-placement="top"  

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

                                                    @foreach ($datainsl as $ins)

                                                        <tr>

                                                            <td style="text-align: center;"></td>

                                                            <td style="text-align: center;">



                                                                {{date('m/d/Y',strtotime($ins->effective_date))}}<br>

                                                                {{date('m/d/Y',strtotime($ins->expiry_date))}}





                                                            </td>

                                                            

                                                            <td style="text-align: center;">

                                                            <a href="{{ url('Ganesh-Admin/customer/'.$ins->member_id.'/edit') }}?tab=7&active=1&modall={{ $ins->id }}" style="text-decoration: underline;">

                                                                {{ $ins->policy_number ?? '' }}



                                                                <br>

                                                            

                                                            <?php

                                                                $polidata = DB::table('cust_commricial_life')->where('id', $ins->comm_id)->value('ind_name');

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

                                                                        echo '<a href="' . url('Ganesh-Admin/customer') . '" style="text-decoration: underline;">' 

                                                                            . htmlspecialchars($cdata->filename) . 

                                                                            '</a>';

                                                                        

                                                                        // Line break and company name below

                                                                        echo '<br><a href="' . url('Ganesh-Admin/customer') . '">'

                                                                            . htmlspecialchars($cdata->company_name) . 

                                                                            '</a>';

                                                                    } else {

                                                                        echo '';

                                                                    }

                                                                    ?>

                                                            </td>

                                                            <td><a href=" {{ url('/Ganesh-Admin/insurance') }}">{{ $ins->ins_company ?? '' }}</a></td>

                                                            <td><a href=" {{ url('/Ganesh-Admin/insurance') }}">{{ $ins->wholseller ?? '' }}</td>

                                                            <td style="text-align: right;">{{ $ins->total_prime ?? '' }}</a></td>

                                                            <?php 

                                                                $agentData = DB::table('agents')->where('id', $ins->agent)->select('basic_state')->first();

                                                                ?>

                                                                <td style="text-align: center;">

                                                                    @if(!empty($agentData->basic_state))

                                                                        <a class="btn-action myModalCommRate" data-toggle="popover" title="State" data-placement="top"  

                                                                            data-content="{{ $agentData->basic_state }}">

                                                                            <i class="fa fa-eye"></i>

                                                                        </a>

                                                                    @endif

                                                                </td>

                                                                <?php

                                                             $premium = DB::table('total_premium')->where('member_id', $ins->member_id)->where('policy_id', $ins->id)->select('premium_count')->first();

                                                             if(isset($ins->wholseller)){

                                                            $inscompany = DB::table('insurancecompany')->where('company_name',$ins->wholseller)->first();

                                                            $polidata = DB::table('cust_commricial_life')->where('id', $ins->comm_id)->value('ind_name');

                                                            $list = DB::table('insurance_life')->where('insurance_id',$inscompany->id)->where('obilgee_name',$polidata)->first();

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

                                                                <?php   $commer = DB::table('commercial_life')->where('comm_id',$ins->comm_id)->where('member_id',$ins->member_id)->orderby('id','desc')->first();   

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

                                            <div style="margin-top: 5px;">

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

                            <?php



                            ?>



                            <div class="tab-pane {{$active14}}" id="14">

                                <form method="post" class="" id="editAgentForms" action="{{route('agent.updateclient',$agent->id)}}" enctype="multipart/form-data">

                                    {{csrf_field()}}

                                    <div class="form-tab">

                                        <label class="col-lg-6 control-label col-md-6">Are You Client With Financial Service Center? :</label>

                                        <div class="col-lg-5 col-md-6">

                                            <input type="checkbox" id="isfsc" onclick="myFscfunction()" name="isfsc" {{ $agent->isfsc ? 'checked' : '' }}>

                                        </div>

                                    </div>



                                    <div class="form-tab" id="myFscfunction" style="display: none;">

                                        <label class="col-lg-6 control-label col-md-6">Client ID :</label>

                                        <div class="col-lg-5 col-md-6">

                                            <div class="row">

                                                <div class="col-md-4">

                                                    <input type="text" class="form-control" name="clientid" id="clientid" value="{{$agent->clientid ?? ''}}">

                                                </div>

                                                <div class="col-md-6 accoutingLink" style="display: none;">

                                                    <a href="#" id="accoutingLink" target="_blank" style="position: absolute;  top: 5px;">Accouting Portal</a>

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

                                <div class="responsibility-8">

                                    <div id="responsibility">

                                    <div class="col-md-12 col-sm-12 col-xs-12">

                                                <div class="add-btns">

                                                <?php $Insurancelicense = DB::table('Insurancelicense')->where('agent_id', $agent->id)->get();

                                                        if(count($Insurancelicense) > 0): ?>

                                                    <a class="btn btn-primary note contact-table pull-right" data-toggle="modal" data-target="#admincontactdetailproduct">Add Product</a>

                                                <?php endif; ?>

                                                    <span class="recordcontactUpdate" style="display: none; padding: 15px; margin-bottom: 20px; border: 1px solid transparent; font-size: 18px; color: #00a65a !important; border-radius: 3px; font-weight: 600;"></span>



                                                </div>



                                                <div id="addcontactdetailTableproduct">

                                                    <div class="table-responsive">

                                                        <table class="table table-hover table-bordered dataTable no-footer text-left" id="ContactDataTablebondproduct">



                                                            <thead class="table-thead">

                                                                <tr>

                                                                    <th style="width: 5%;">No</th>

                                                                    <th style="width: 80%;">Type of Insurance</th>

                                                                    <th style="width: 8%;">State</th>

                                                                    <th style="width: 10%;">Action</th>

                                                                </tr>

                                                            </thead>

                                                            <tbody>

                                                            

                                                            <?php

                                                            $cdetailpro = DB::table('agent_licence_pro')->where('agent_id', $agent->id)->get();

                                                            ?>



                                                            @foreach ($cdetailpro as $index => $commiss)

                                                            

                                                            <tr id="row">

                                                                <td style="text-align:center">{{ $index + 1 }}</td>

                                                                <td><?php if($commiss->typeofinsurance == "Health"){ ?>

                                                                    Accident and Sickness

                                                                    <?php } else { ?>

                                                                    {{$commiss->typeofinsurance}}

                                                                    <?php } ?>

                                                                    </td>

                                                                <td style="text-align:center;">{{ $commiss->state }}</td>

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

                                                                    href="{{ route('agent.agentdeleteproduct', $commiss->id) }}">

                                                                        <i class="fa fa-trash"></i>

                                                                    </a>

                                                                    @else

                                                                    <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModaldelete"><i class="fa fa-trash" style="margin: 0;"></i></a>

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



                            <div class="tab-pane {{$active12}} new12" id="12">

                                <div class="responsibility-12">

                                    <div id="responsibility">

                                    <input type="hidden" name="tabtoredirect" value="12">

                                    <div id="addCommissionTable" style="margin-top:7px;">

                                        <div class="add-btns" style="margin-right: 0 ;">

                                        <?php $Insurancelicense = DB::table('Insurancelicense')->where('agent_id', $agent->id)->get();

                                            if(count($Insurancelicense) > 0): ?>

                                            <a class="btn btn-primary note contact-table  add-button" data-toggle="modal" data-target="#addCommission">Add Represent</a>

                                        <?php endif; ?>

                                            <span class="recordContact" style="display: none; padding: 15px; margin-bottom: 20px; border: 1px solid transparent; font-size: 18px; color: #00a65a !important; border-radius: 3px; font-weight: 600;"></span>

                                        </div>

                                        <div class="table-responsive">

                                            <table class="table table-hover table-bordered dataTable no-footer text-left" id="CommissionDataTable">

                                                <thead class="table-thead">

                                                    <tr>

                                                        <th style="text-align: center;">No</th>

                                                        <th style="text-align: center;">DMI ID</th>

                                                        <th style="">Insurance Company</th>

                                                        <th style="">State</th>

                                                         <th style="">Product Name</th>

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

                                                        

                                                        <td style="text-align: center"><a href="javascript:void(0)" onclick="editCommission({{ $commiss->id }})">@if(isset($companyinforee->insuranceid)){{$companyinforee->insuranceid}}@endif</a></td>

                                                        

                                                        <td style="">

                                                            <a href="javascript:void(0)" onclick="editCommission({{ $commiss->id }})">@if(isset($companyinforee->company_name)){{$companyinforee->company_name}} ( @switch($companyinforee->type)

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

                                                                                                                                                                                                                    @endswitch )@endif

                                                            </a>

                                                        </td>

                                                       

                                                        <td style="text-align: center">@if(isset($commiss->statename))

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

                                                        <?php $insurance = DB::table('insurancecompany')->first(); ?>

                                                        <td style="text-align: center">

                                                         <a href="{{ url('/Ganesh-Admin/insurance/'.$companyinforee->id.'/edit') }}?tab=3" title="Insurance edit page" target="_blank">

                                                            <img src="{{s3_private_url('insuranceCompanylogo/Conv.png')}}" 

                                                                style="height: 20px; width: 20px; vertical-align: middle;" 

                                                                class="go-to-img">

                                                        </a>

                                                        </td>

                                                        <td style="text-align:center; display: flex; justify-content: center; align-items: center; margin-bottom: 10px;">

                                                         

                                                        <a href="{{ url('/Ganesh-Admin/insurance/'.$companyinforee->id.'/edit') }}" title="Insurance edit page" target="_blank">

                                                            <img src="{{s3_private_url('insuranceCompanylogo/Conv.png')}}" 

                                                                style="height: 20px; width: 20px; vertical-align: middle;" 

                                                                class="go-to-img">

                                                        </a>

                                                            <a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="editCommission({{ $commiss->id }})" data-id="{{ $commiss->id }}"><i class="fa fa-edit"></i></a>

                                                            <a class="btn-action btn-delete" style="background:transparent" 

                                                                onclick="confirmDelete({{ $commiss->id }})" href="#">

                                                                    <i class="fa fa-trash"></i>

                                                                </a>



                                                                <form action="{{ route('ageupdateInsCommission', $commiss->id) }}" method="POST" 

                                                                    style="display:none" id="update_commission_id_{{ $commiss->id }}">

                                                                    @csrf

                                                                    <input type="hidden" name="insuranceid" value="{{ $commiss->id }}">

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

                                        <div class="modal-dialog" style="max-width: 700px;">



                                            <!-- Modal content-->

                                            <div class="modal-content note" style="max-width:700px;">

                                                <div class="modal-header icon-header">

                                                    <span class="pull-left col-md-4" style=" "></span>

                                                    <h4 class="modal-title col-md-4" style=" ">Add Represent</h4>

                                                    <span class="pull-right col-md-4" style=" text-align:right;"></span>

                                                    <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>

                                                </div>

                                                <form action="" method="post" id="addCommissionForm">

                                                    {{ csrf_field() }}

                                                    <div class="modal-body " style="width: 100%;">



                                                    <?php

                                                        $Insurancelicenses = DB::table('Insurancelicense')->where('agent_id', $agent->id)->orderBy('profession', 'ASC')->get(); ?>



                                                        <div class="form-group" style="margin-top:5px;">

                                                            <div class="col-md-4 col-xs-12" style="text-align:right;margin-top: 5px;">

                                                                <label for="commission_insurance_company">Agreement License : </label>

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

                                                                <label for="commission_insurance_company">Agreement State : </label>

                                                            </div>                                                           

                                                            

                                                            <div class="col-md-6 col-xs-9" style="margin-top:5px;">

                                                                <select class="form-control select2" name="agreement_state" id="agreement_state">

                                                                    <option value="">--Select--</option>

                                                                </select>

                                                            </div>

                                                        </div>



                                                       <div class="form-group" style="margin-top:5px;">

                                                            <div class="col-md-4 col-xs-12" style="text-align:right;margin-top: 5px;">

                                                                <label for="commission_insurance_company">Insurance Company : </label>

                                                            </div>                                                           

                                                            

                                                            <div class="col-md-6 col-xs-9" style="margin-top:5px;">

                                                                <select class="form-control valid select2" aria-required="true" aria-invalid="false" name="commission_insurance_company" id="commission_insurance_company">

                                                                    <option value="">--Select--</option>

                                                                

                                                                </select>

                                                            </div>



                                                            <div class="col-md-1 col-xs-2 ">

 

                                                                <a class="" href="{{url('/Ganesh-Admin/insurance/create')}}" title="Work Status - Share Ledger">

                                                                    <img src="{{s3_private_url('insuranceCompanylogo/Conv.png')}}" class="shareIcon" style="width: 25px; height: 25px; object-fit:contain;"><span class="redirectText"></span>

                                                                </a>

                                                            </div>

                                                        </div>



                                                        <!-- <div class="form-group" style="margin-top:5px;">

                                                            <div class="col-md-4 col-xs-12" style="text-align:right;margin-top: 5px;">

                                                                <label for="commission_insurance_company">Insurance Company : </label>

                                                            </div>                                                           

                                                            

                                                            <div class="col-md-6 col-xs-9" style="margin-top:5px;">

                                                                <select class="form-control select2 commission_insurance" aria-required="true" aria-invalid="false" name="commission_insurance_company" id="commission_insurance_company">

                                                                    <option value="">--Select--</option>

                                                                    

                                                                    @foreach($InsuranceCompanies as $ins_cmp)

                                                                        

                                                                            <option value="{{ $ins_cmp->id }}">{{ $ins_cmp->company_name }}</option>

                                                                        

                                                                    @endforeach

                                                                   

                                                                </select>

                                                            </div>



                                                            <div class="col-md-1 col-xs-2 ">

                                                                <a class="" href="/live/Ganesh-Admin/insurance/create" title="Work Status - Share Ledger">

                                                                    <img src="/live/public/images/Jump_Icon.png" class="shareIcon" style="width: 25px; height: 25px; object-fit:contain;"><span class="redirectText"></span>

                                                                </a>

                                                            </div>

                                                            <div class="col-xs-1 purchase_estimate_date-asteriskcommission_insurance_company error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>



                                                        </div> -->

                                                        

                                                        <div class="form-group" style="margin-top:5px;">

                                                            <div class="col-md-4 col-xs-12" style="text-align:right;margin-top: 5px;">

                                                                <label for="commission_note">Note : </label>

                                                            </div>

                                                            <div class="col-md-6 col-xs-12" style="margin-top:5px;">

                                                                <textarea name="commission_note" id="commission_note" class="form-control"></textarea>

                                                            </div>

                                                        </div>

                                                        <div class="form-group" style="margin-top:5px;">

                                                            <div class="col-md-4 col-xs-12" style="text-align:right;margin-top: 5px;"><label for="commission_note">State :</label></div>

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

                                                                    <li><a data-dismiss="modal" class="btn btn-danger btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;"> Cancel</a></li>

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



                                    <div id="editCommission1231" class="modal fade" role="dialog">

                                        <div class="modal-dialog" style="max-width: 750px;">



                                            <!-- Modal content-->

                                            <div class="modal-content note" >

                                                <div class="modal-header icon-header">

                                                    <span class="pull-left col-md-4" style=" ">{{$agent->agent_id}}</span>

                                                    <h4 class="modal-title col-md-4" style=" ">Edit Represent</h4>

                                                    @if($agent->usertype=='Agency')

                                                    <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{$agent->company_name}}</span>

                                                    @else

                                                    <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{$agent->fname}} @if($agent->mname) {{$agent->mname}} @endif {{$agent->lname}}</span>

                                                    @endif

                                                    <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>

                                                </div>

                                                <form method="post" id="addCommissionForm1234" action="{{ route('edit.editCommissionInfoagen') }}">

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

                                                                <label for="commission_note">Aggreement License : </label>

                                                            </div>

                                                            <div class="col-md-6 col-xs-12" style="margin-top:5px;">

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

                                                                <label for="commission_note">Agreement State : </label>

                                                            </div>

                                                            <div class="col-md-6 col-xs-12" style="margin-top:5px;">

                                                                <select name="agreement_state"  id="editagreement_state" class="form-control fsc-input select2">

                                                                    <option value="">--Select--</option>

                                                                </select>

                                                            </div>

                                                        </div>



                                                        <div class="form-group" style="margin-top:5px;">

                                                            <div class="col-md-4 col-xs-12" style="text-align:right;margin-top: 5px;">

                                                                <label for="commission_note">Insurance Company : </label>

                                                            </div>

                                                            <div class="col-md-6 col-xs-12" style="margin-top:5px;">

                                                                <select class="form-control valid select2" aria-required="true" aria-invalid="false" name="commission_insurance_company" id="edit_commission_insurance_company123">

                                                                    <option value="">--Select--</option>

                                                                

                                                                </select>

                                                            </div>



                                                            <div class="col-md-1 col-xs-2 "> 

                                                                <a class="" href="{{ url('/Ganesh-Admin/insurance/create') }}" title="Work Status - Share Ledger">

                                                                    <img src="{{s3_private_url('insuranceCompanylogo/Conv.png')}}" class="shareIcon" style="width: 25px; height: 25px; object-fit:contain;"><span class="redirectText"></span>

                                                                </a>

                                                            </div>

                                                        </div>



                                                            <!-- <div class="col-md-4 col-xs-12" style="text-align:right;margin-top: 5px;">

                                                                <label for="commission_insurance_company">Insurance Company : </label>

                                                            </div>                                                           

                                                            

                                                            <div class="col-md-6 col-xs-9" style="margin-top:5px;">

                                                            <select class="form-control valid select2" name="commission_insurance_company123" id="edit_commission_insurance_company123">

                                                                <option value="">--Select Insurance--</option>

                                                                @foreach($InsuranceCompanies as $ins_cmp)

                                                                    <option value="{{ $ins_cmp->id }}">{{ $ins_cmp->company_name }}</option>

                                                                @endforeach

                                                            </select>

                                                            </div>



                                                            <div class="col-md-1 col-xs-2 ">

                                                                <a class="" href="/live/Ganesh-Admin/insurance/create" title="Work Status - Share Ledger">

                                                                    <img src="/live/public/images/Jump_Icon.png" class="shareIcon" style="width: 25px; height: 25px; object-fit:contain;"><span class="redirectText"></span>

                                                                </a>

                                                            </div> -->



                                                        </div>

                                                        

                                                        <div class="form-group" style="margin-top:5px;">

                                                            <div class="col-md-4 col-xs-12" style="text-align:right;margin-top: 5px;">

                                                                <label for="commission_note">Note : </label>

                                                            </div>

                                                            <div class="col-md-6 col-xs-12" style="margin-top:5px;">

                                                                <textarea name="commission_note" id="editcommission_note" class="form-control"></textarea>

                                                            </div>

                                                        </div>

                                                        <div class="form-group" style="margin-top:5px;">

                                                            <div class="col-md-4 col-xs-12" style="text-align:right;margin-top: 5px;"><label for="commission_note">State :</label></div>

                                                            <div class="col-md-6 col-xs-12" style="margin-top:5px;">

                                                                <!-- 

                                                                //$allstate = DB::table('statemaster')->where('countrycode', 'USA')->get();

                                                                <select name="stateoldRepresent[]" multiple id="stateoldRepresentedit" class="form-control fsc-input select2">

                                                                </select> -->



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

                                                                    <li><a data-dismiss="modal" class="btn btn-danger btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;"> Cancel</a></li>

                                                                </ul>

                                                            </div>

                                                        </div>

                                                    </div>

                                                </form>

                                            </div>

                                        </div>

                                    </div>

                                    <div class="tab-pane {{$active13}}" id="13" style="padding: 0px;">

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



    <div class="table-responsive">

        <table class="table table-hover table-bordered dataTable no-footer text-left" id="Conversationtable">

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





                                                            <div class="tab-pane {{$active15}}" id="15">

                                                            



                                                            

                                                                <!-- Wholesaler View -->

                                                                <div class="add-btns" style="margin-bottom: -35px !important;margin-top: 10px;">

                                                                    <div style="">

                                                                        <!-- Year Filter -->

                                                                        <div style="margin-bottom: 0px;">

                                                                            <!-- Year Filter (Dynamic) -->

                                                                            <span style=" display: inline-block;">Filters :</span>

                                                                            <select id="yearFilter" class="form-control" style="width: 170px; display: inline-block;">

                                                                                <option value="">Select Year</option>

                                                                                <?php

                                                                                $currentYear = date("Y");

                                                                                for ($year = 2020; $year <= $currentYear; $year++) {

                                                                                    echo "<option value=\"$year\">$year</option>";

                                                                                }

                                                                                ?>

                                                                            </select>

                        

                                                                            <!-- Type of Policy Filter -->

                                                                            <input type="text" id="policyTypeFilter" class="form-control" placeholder="Type of Policy" style="width: 170px; display: inline-block; margin-left: 10px;">

                        

                                                                            <input type="text" id="insuranceCompanyFilter" class="form-control" placeholder="Insurance Company" style="width: 170px; display: inline-block; margin-left: 10px;">

                                                                        </div>

                                                                    </div>

                                                                </div>

                        

                                                                <div id="addpolicyTable">

                                                                    <div class="table-responsive" style="overflow-x: auto !important;">

                                                                        <table class="table table-hover table-bordered dataTable no-footer text-left" id="policyDataTable">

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

                                                                                    <th style="text-align: center;width: 130px;">Status</th>

                                                                                    <th style="text-align: center;width: 120px;" class="noExport">Commission Rate </th>                                           

                                                                                    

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

                                                                                $datainsl = DB::table('commercial_life')

                                                                                    ->where('agent', $agent->id)

                                                                                    ->get();

                                                                                ?>

                                                                                @if ($datains->isEmpty() && $datainsb->isEmpty() && $datainsh->isEmpty() && $datainsl->isEmpty())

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

                                                                                            <a href="{{ url('Ganesh-Admin/customer/'.$ins->member_id.'/edit') }}?tab=6&active=1&modal={{ $ins->id }}" style="text-decoration: underline;">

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

                                                                                                        echo '<a href="' . url('Ganesh-Admin/customer') . '" style="text-decoration: underline;">' 

                                                                                                            . htmlspecialchars($cdata->filename) . 

                                                                                                            '</a>';

                                                                                                        

                                                                                                        // Line break and company name below

                                                                                                        echo '<br><a href="' . url('Ganesh-Admin/customer') . '">'

                                                                                                            . htmlspecialchars($cdata->company_name) . 

                                                                                                            '</a>';

                                                                                                    } else {

                                                                                                        echo '';

                                                                                                    }

                                                                                                    ?>

                                                                                            </td> 

                                                                                            <td><a href="{{ url('/Ganesh-Admin/insurance') }}">{{ $ins->ins_company ?? '' }}</a></td>

                                                                                            <td><a href="{{ url('/Ganesh-Admin/insurance') }}">{{ $ins->wholseller ?? '' }}</td>

                                                                                            <td style="text-align: right;">{{ $ins->total_prime ?? '' }}</a></td>

                                                                                            

                                                                                                                                                                                       

                                                                                           <?php 

                                                                                           $agentData = DB::table('agents')->where('id', $ins->agent)->select('basic_state')->first();



                                                                                           ?>

                                                                                           

                                                                                           <td style="text-align: center;">

                                                                                               @if(!empty($agentData->basic_state))

                                                                                                   <a class="btn-action myModalCommRate" data-toggle="popover" title="State" data-placement="top"  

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

                                                                                            <td style="text-align: center;">{{ $loop->index + 1 }}</td>

                                                                                            <td style="text-align: center;">



                                                                                                {{date('m/d/Y',strtotime($ins->effective_date))}}<br>

                                                                                                {{date('m/d/Y',strtotime($ins->expiry_date))}}



                                                                                            </td>

                                                                                           

                                                                                            <td style="text-align: center;">

                                                                                            <a href="{{ url('Ganesh-Admin/customer/'.$ins->member_id.'/edit') }}?tab=13&active=1&modalb={{ $ins->id }}" style="text-decoration: underline;">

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

                                                                                                        echo '<a href="' . url('Ganesh-Admin/customer') . '" style="text-decoration: underline;">' 

                                                                                                            . htmlspecialchars($cdata->filename) . 

                                                                                                            '</a>';

                                                                                                        

                                                                                                        // Line break and company name below

                                                                                                        echo '<br><a href="' . url('Ganesh-Admin/customer') . '">'

                                                                                                            . htmlspecialchars($cdata->company_name) . 

                                                                                                            '</a>';

                                                                                                    } else {

                                                                                                        echo '';

                                                                                                    }

                                                                                                    ?>

                                                                                            </td> 

                                                                                            <td><a href="{{ url('/Ganesh-Admin/insurance') }}">{{ $ins->ins_company ?? '' }}</a></td>

                                                                                            <td><a href="{{ url('/Ganesh-Admin/insurance') }}">{{ $ins->wholseller ?? '' }}</td>

                                                                                            <td style="text-align: right;">{{ $ins->total_prime ?? '' }}</a></td>

                                                                                           <?php 

                                                                                           $agentData = DB::table('agents')->where('id', $ins->agent)->select('basic_state')->first();



                                                                                           ?>

                                                                                           

                                                                                           <td style="text-align: center;">

                                                                                               @if(!empty($agentData->basic_state))

                                                                                                   <a class="btn-action myModalCommRate" data-toggle="popover" title="State" data-placement="top"  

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

                                                                                            <td style="text-align: center;">{{ $loop->index + 1 }}</td>

                                                                                            <td style="text-align: center;">



                                                                                                {{date('m/d/Y',strtotime($ins->effective_date))}}<br>

                                                                                                {{date('m/d/Y',strtotime($ins->expiry_date))}}



                                                                                            </td>

                                                                                           

                                                                                            <td style="text-align: center;">

                                                                                            <a href="{{ url('Ganesh-Admin/customer/'.$ins->member_id.'/edit') }}?tab=10&active=1&modalh={{ $ins->id }}" style="text-decoration: underline;">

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

                                                                                                        echo '<a href="' . url('Ganesh-Admin/customer') . '" style="text-decoration: underline;">' 

                                                                                                            . htmlspecialchars($cdata->filename) . 

                                                                                                            '</a>';

                                                                                                        

                                                                                                        // Line break and company name below

                                                                                                        echo '<br><a href="' . url('Ganesh-Admin/customer') . '">'

                                                                                                            . htmlspecialchars($cdata->company_name) . 

                                                                                                            '</a>';

                                                                                                    } else {

                                                                                                        echo '';

                                                                                                    }

                                                                                                    ?>

                                                                                            </td>

                                                                                            <td><a href=" {{ url('/Ganesh-Admin/insurance') }}">{{ $ins->ins_company ?? '' }}</a></td>

                                                                                            <td><a href=" {{ url('/Ganesh-Admin/insurance') }}">{{ $ins->wholseller ?? '' }}</td>

                                                                                            <td style="text-align: right;">{{ $ins->total_prime ?? '' }}</a></td>

                                                                                           

                                                                                           <?php 

                                                                                           $agentData = DB::table('agents')->where('id', $ins->agent)->select('basic_state')->first();



                                                                                           ?>

                                                                                           

                                                                                           <td style="text-align: center;">

                                                                                               @if(!empty($agentData->basic_state))

                                                                                                   <a class="btn-action myModalCommRate" data-toggle="popover" title="State" data-placement="top"  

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

                                                                                    @foreach ($datainsl as $ins)

                                                                                        <tr>

                                                                                            <td style="text-align: center;">{{ $loop->index + 1 }}</td>

                                                                                            <td style="text-align: center;">



                                                                                                {{date('m/d/Y',strtotime($ins->effective_date))}}<br>

                                                                                                {{date('m/d/Y',strtotime($ins->expiry_date))}}



                                                                                            </td>

                                                                                           

                                                                                            <td style="text-align: center;">

                                                                                            <a href="{{ url('Ganesh-Admin/customer/'.$ins->member_id.'/edit') }}?tab=7&active=1&modall={{ $ins->id }}" style="text-decoration: underline;">

                                                                                                {{ $ins->policy_number ?? '' }}



                                                                                                <br>

                                                                                            

                                                                                            <?php

                                                                                                $polidata = DB::table('cust_commricial_life')->where('id', $ins->comm_id)->value('ind_name');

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

                                                                                                        echo '<a href="' . url('Ganesh-Admin/customer') . '" style="text-decoration: underline;">' 

                                                                                                            . htmlspecialchars($cdata->filename) . 

                                                                                                            '</a>';

                                                                                                        

                                                                                                        // Line break and company name below

                                                                                                        echo '<br><a href="' . url('Ganesh-Admin/customer') . '">'

                                                                                                            . htmlspecialchars($cdata->company_name) . 

                                                                                                            '</a>';

                                                                                                    } else {

                                                                                                        echo '';

                                                                                                    }

                                                                                                    ?>

                                                                                            </td> 

                                                                                            <td><a href="{{ url('/Ganesh-Admin/insurance') }}">{{ $ins->ins_company ?? '' }}</a></td>

                                                                                            <td><a href="{{ url('/Ganesh-Admin/insurance') }}">{{ $ins->wholseller ?? '' }}</td>

                                                                                            <td style="text-align: right;">{{ $ins->total_prime ?? '' }}</a></td>

                                                                                           <?php 

                                                                                           $agentData = DB::table('agents')->where('id', $ins->agent)->select('basic_state')->first();



                                                                                           ?>

                                                                                           

                                                                                           <td style="text-align: center;">

                                                                                               @if(!empty($agentData->basic_state))

                                                                                                   <a class="btn-action myModalCommRate" data-toggle="popover" title="State" data-placement="top"  

                                                                                                      data-content="{{ $agentData->basic_state }}">

                                                                                                       <i class="fa fa-eye"></i>

                                                                                                   </a>

                                                                                               @endif

                                                                                           </td>

                                                                                           <td>

                                                                                            <?php   $commer = DB::table('commercial_life')->where('comm_id',$ins->comm_id)->where('member_id',$ins->member_id)->orderby('id','desc')->first();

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

                                                                                             if(isset($ins->wholseller)){

                                                                                             $inscompany = DB::table('insurancecompany')->where('company_name',$ins->wholseller)->first();



                                                                                            $list = DB::table('insurance_life')->where('insurance_id',$inscompany->id)->where('obilgee_name',$polidata)->first(); 

                                                                                             }

                                                                                            ?>

                                                                                            <td style="text-align: center;">

                                                                                            {{$list->commission_rate ?? '0.00'}}%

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

                                                                    // Filter the table based on Year, Type of Policy, and Insurance Company

                                                                    $("#yearFilter, #policyTypeFilter, #insuranceCompanyFilter").on('change keyup', function() {

                                                                        var yearValue = $('#yearFilter').val().toLowerCase();

                                                                        var policyTypeValue = $('#policyTypeFilter').val().toLowerCase();

                                                                        var insuranceCompanyValue = $('#insuranceCompanyFilter').val().toLowerCase();



                                                                        $('#policyDataTable tbody tr').filter(function() {

                                                                            var year = $(this).find('td').eq(1).text().toLowerCase(); // Year column

                                                                            var policyType = $(this).find('td').eq(2).text().toLowerCase(); // Type of Policy column

                                                                            var insuranceCompany = $(this).find('td').eq(4).text().toLowerCase(); // Insurance Company column



                                                                            // Hide rows that don't match all filter criteria

                                                                            $(this).toggle(

                                                                                (year.includes(yearValue) || !yearValue) &&

                                                                                (policyType.includes(policyTypeValue) || !policyTypeValue) &&

                                                                                (insuranceCompany.includes(insuranceCompanyValue) || !insuranceCompanyValue)

                                                                            );

                                                                        });

                                                                    });

                                                                });

                                                            </script>



                                                             





                            <div class="tab-pane {{$active8}}" id="8" style="padding: 0px;">

                                <div class="responsibility-8">

                                    <div id="responsibility">

                                        <div class="tabbable-custom nav-justified">

                                            <!-- Start Tab -->

                                            <?php

                                              

                                                    $conversation_tab = 'active';

                                                        $appointment = '';

                                                        $training = '';

                                                        $notes_tab = '';



                                                        if (request('active') == 2) {

                                                            $conversation_tab = '';

                                                            $notes_tab = 'active';

                                                        }

                                            ?>

                                            <ul class="nav nav-tabs nav-tabs1 nav-justified sec-nav">

                                                <li class="{{$conversation_tab}}"> <a href="#conversation" data-toggle="tab" class="tab_click" aria-expanded="true"> Conversation </a> </li>

                                                <li class="{{$notes_tab}}"> <a href="#note" data-toggle="tab" class="tab_click" aria-expanded="true"> Note </a> </li>

                                                <li class="{{$appointment}}"> <a href="#appointment" data-toggle="tab" class="tab_click" aria-expanded="true"> Appointment </a> </li>

                                                <li class="{{$training}}"> <a href="#training" data-toggle="tab" class="tab_click" aria-expanded="true"> Training </a> </li>

                                                <!--<li> <a href="#per_note" data-toggle="tab" class="tab_click"> Permenant Note </a> </li>-->

                                                <!--<li> <a href="#holiday" data-toggle="tab" class="tab_click" aria-expanded="true"> Benefits</a> </li>-->

                                            </ul>

                                            <!-- End Tab -->

                                            <div class="tab-content">

                                                <!-- Start Company Info Tab -->

                                                <div class="tab-pane {{$conversation_tab}}" id="conversation" style="padding: 0px;">





                                                    <div class="col-md-12 col-sm-12 col-xs-12">

                                                        <div class="add-btns">

                                                            <a class="btn btn-primary add-button" href="javascript:void(0)" style="min-width:30px !important;float: right;" data-toggle="modal" data-target="#myModalcustomershseet">Add Conversation</a>

                                                        </div>

                                                        <div class="table-responsive">

                                                            <table class="table table-hover table-bordered dataTable no-footer text-left" id="ConversationDataTable">

                                                                <thead class="table-thead">

                                                                    <tr>

                                                                        <th style="width: 40px;">No.</th>

                                                                        <th style="width: 300px;">Date - Day - Time</th>

                                                                        <th style="width: 300px;">Subject</th>

                                                                        <th style="width: 480px;">Details</th>

                                                                        <th style="width: 100px;" class="noExport">Action</th>

                                                                    </tr>

                                                                </thead>

                                                                <tbody>

                                                                    @foreach($conversations as $key=>$conv)

                                                                    <tr>

                                                                        <td style="text-align:center">{{++$key}}</td>

                                                                        <td style="text-align:center">{{date('m/d/Y',strtotime($conv->creattiondate))}} - {{$conv->day}} - {{$conv->time}}</td>

                                                                        <td>{{$conv->conrelatedname}}</td>

                                                                        <td>{{$conv->connotes}}</td>

                                                                        <td class="action" style="text-align:center;vertical-align:middle; white-space: nowrap;">

                                                                            <a class="btn-action btn-view-edit" style="background:transparent" class="getempuserConv" href="javascript:void(0)" onclick="getConvrsationsheet({{$conv->id}})" data-id="{{$conv->id}}"><i class="fa fa-edit" style="color:#0f4cc5;margin: 0;"></i></a>

                                                                            

                                                                            <a class="btn-action btn-delete" style="background:transparent" onclick="if(confirm('Are you sure, You want to delete this record'))

                                                                            {event.preventDefault(); document.getElementById('delete_id_{{$conv->id}}').submit(); } else{event.preventDefault(); }" href="#"><i class="fa fa-trash"></i></a>

                                                                            <form action="{{ route('deletecoversationsheet_ico', $conv->id) }}" method="post" style="display:none" id="delete_id_{{ $conv->id }}"> {{ csrf_field() }} {{ method_field('POST') }} <input type="hidden" value="{{$agent->id}}" name="agentbrokerid"> </form>

                                                                        </td>

                                                                    </tr>

                                                                    @endforeach

                                                            </table>

                                                        </div>

                                                    </div>

                                                </div>



                                                <div class="tab-pane {{$notes_tab}}" id="note" style="padding: 0px;">

                                                    <div class="clearfix"></div>

                                                    <div class="col-md-12 col-sm-12 col-xs-12">

                                                        <div class="clear"></div>

                                                        <div class="add-btns">

                                                            <a class="btn btn-primary add-button" href="#" style="min-width:30px !important;float: right;padding:5px 10px!important;" id="AgentNote" data-toggle="modal" data-target="#myModalnotes">Add Note</a>

                                                        </div>

                                                        <div class="table-responsive">

                                                            <table class="table table-hover table-bordered dataTable no-footer text-left" id="NotesDataTable">

                                                                <thead class="table-thead">

                                                                    <tr>

                                                                        <th style="width: 30px;">No.</th>

                                                                        <th style="width: 170px;">Date - Day - Time</th>

                                                                        <th style="width: 100px;">Types of Notes</th>

                                                                        <th style="width: 330px;">Notes</th>

                                                                        <th style="width: 50px;" class="noExport">Action</th>

                                                                    </tr>

                                                                </thead>

                                                                <tbody>

                                                                @foreach($notes as $key=>$note)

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

                                                                        <td class="action" style="text-align:center;vertical-align:middle;white-space: nowrap;">

                                                                            <span style="float: unset;">

                                                                                <a class="btn-action btn-view-edit" style="background:transparent" class="getempuserConv" href="javascript:void(0)" onclick="getNotesheet({{$note->id}})" data-id="{{$note->id}}"><i class="fa fa-edit" style="color:#0f4cc5;margin: 0;"></i></a>

                                                                                <a class="btn-action btn-delete" style="background:transparent" onclick="if(confirm('Are you sure, You want to delete this record'))

                                                                                    {event.preventDefault(); document.getElementById('delete-id-{{$note->id}}').submit(); } else{event.preventDefault(); }" href="{{route('deletenotesheet',$note->id)}}"><i class="fa fa-trash" style="margin: 0;"></i></a>

                                                                                <form action="{{ route('deletenotesheet',$note->id) }}" method="post" style="display:none" id="delete-id-{{$note->id}}">

                                                                                    {{csrf_field()}} {{method_field('POST')}}

                                                                                    <input type="hidden" name="noteagentbrokerid" value="{{$agent->id}}"/>

                                                                                </form>

                                                                                

                                                                            </span>

                                                                        </td>

                                                                    </tr>

                                                                    @endforeach

                                                                </tbody>

                                                            </table>

                                                        </div>

                                                    </div>

                                                </div>



                                                <div class="tab-pane {{$appointment}}" id="appointment" style="padding: 0px;">

                                                    <div class="clearfix"></div>

                                                    <div class="col-md-12 col-sm-12 col-xs-12">

                                                        <div class="clear"></div>

                                                        

                                                        <div class="table-responsive">

                                                            <table class="table table-hover table-bordered dataTable no-footer text-left" id="appointmenttable">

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



                                                <div class="tab-pane {{$training}}" id="training" style="padding: 0px;">

                                                    <div class="clearfix"></div>

                                                    <div class="col-md-12 col-sm-12 col-xs-12">

                                                        <div class="clear"></div>

                                                        

                                                        <div class="table-responsive">

                                                        <table class="table table-hover table-bordered dataTable no-footer text-left" id="trainingtable">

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

                                </form>

                            </div>





                            <div class="tab-pane {{$active6}}" id="6" style="padding:0px;">

                                <div class="tabbable-custom nav-justified">

                                    <!-- Start Tab -->



                                    <?php

                                        $conversation_tablice = 'active';

                                            $notes_tablice = '';

                                            $Agreement_tablice = '';



                                            switch (request('active')) {

                                                case 2:

                                                    $conversation_tablice = '';

                                                    $notes_tablice = 'active';

                                                    break;

                                                case 3:

                                                    $conversation_tablice = '';

                                                    $Agreement_tablice = 'active';

                                                    break;

                                            }

                                        ?>

                                    

                                    <ul class="nav nav-tabs nav-tabs1 nav-justified sec-nav">

                                        <li class="{{$conversation_tablice}}"> <a href="#conversationlice" data-toggle="tab" class="tab_click" aria-expanded="true"> Business License </a> </li>

                                        <li class="{{$notes_tablice}}"> <a href="#notelice" data-toggle="tab" class="tab_click" aria-expanded="true"> Insurance License </a> </li>

                                        <li class="{{$Agreement_tablice}}"> <a href="#Agreement" data-toggle="tab" class="tab_click" aria-expanded="true"> Agreement </a> </li>

                                        <!--<li> <a href="#holiday" data-toggle="tab" class="tab_click" aria-expanded="true"> Benefits</a> </li>-->

                                    </ul>

                                    <!-- End Tab -->

                                    <div class="tab-content">

                                        <!-- Start Company Info Tab -->

                                        <div class="tab-pane {{$conversation_tablice}}" id="conversationlice" style="padding: 0px;">



                                            <div class="col-md-12 col-sm-12 col-xs-12">

                                                <form method="post" class="form-horizontal" id="editAgentForm" action="{{route('agent.update',$agent->id)}}" enctype="multipart/form-data">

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

                                                                <div class="federal_tab federal_bl_juris form-tab ">

                                                                    <label class="control-label col-lg-4 col-md-6 " style="font-size:15px;">Business License Jurisdiction :</label>

                                                                    <div class="col-lg-3 col-md-6">

                                                                        <select type="text" class="form-control " id="type_form3" name="business_license_jurisdiction">

                                                                            <option value="">Select</option>

                                                                            <!-- <option value="City" @if($agent->business_license_jurisdiction=='City') selected @endif>City</option> -->

                                                                            <option value="County" @if($agent->business_license_jurisdiction=='County') selected @endif>County</option>

                                                                            <option value="City" @if($agent->business_license_jurisdiction=='City') selected @endif>City</option>

                                                                        </select>

                                                                        @if ($errors->has('business_license_jurisdiction'))

                                                                        <span class="help-block">

                                                                            <strong>{{ $errors->first('business_license_jurisdiction') }}</strong>

                                                                        </span>

                                                                        @endif

                                                                    </div>

                                                                </div>



                                                                <div class="federal_tab federal_bl_city form-tab business_licenses" style="display: none;">

                                                                    <!-- <label id="city-change" class="control-label col-lg-4 col-md-6" style="display:none;float:left;">City :</label> -->

                                                                    <label id="county-change" class="control-label col-lg-4 col-md-6">County :</label>

                                                                    <div class="col-lg-3 col-md-6">

                                                                    <select name="business_license" id="business_license" class="form-control">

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



                                                                <div class="federal_tab federal_bl_city form-tab business_licenses2" style="display: none;">

                                                                    <!-- <label id="city-change1" class="control-label col-lg-4 col-md-6" style="display:none;float:left;">City # :</label> -->

                                                                    <label id="county-change1" class="control-label col-lg-4 col-md-6">Countycode # :</label>

                                                                    <div class="col-lg-3 col-md-6">

                                                                        <input name="business_license1" placeholder="" value="{{ $agent->business_license1}}" type="text" id="business_license1" class="form-control" readonly/>

                                                                        @if ($errors->has('business_license1'))

                                                                        <span class="help-block">

                                                                            <strong>{{ $errors->first('business_license1') }}</strong>

                                                                        </span>

                                                                        @endif

                                                                    </div>

                                                                </div>



                                                                <div class="federal_tab federal_bl_city form-tab business_licenses3" style="display: none;">

                                                                    <label id="county-change1" class="control-label col-lg-4 col-md-6">City Name :</label>

                                                                    <div class="col-lg-3 col-md-6">

                                                                        <input name="city_name" placeholder="" value="{{ old('city_name', $agent->city_name ?? 'NORCROSS') }}" type="text" id="city_name" class="form-control" />

                                                                        @if ($errors->has('city_name'))

                                                                            <span class="help-block">

                                                                                <strong>{{ $errors->first('city_name') }}</strong>

                                                                            </span>

                                                                        @endif

                                                                    </div>

                                                                </div>





                                                                <div class="federal_tab federal_bl_lic form-tab ">

                                                                    <label id="county-change1" class="control-label col-lg-4 col-md-6">License # :</label>

                                                                    <div class="col-lg-3 col-md-6">

                                                                        <input name="business_license3" placeholder="" value="{{ $agent->business_license3}}" type="text" id="business_license3" class="form-control" />

                                                                        @if ($errors->has('business_license3'))

                                                                        <span class="help-block">

                                                                            <strong>{{ $errors->first('business_license3') }}</strong>

                                                                        </span>

                                                                        @endif

                                                                    </div>

                                                                </div>



                                                                <div class="federal_tab federal_bl_expire form-tab ">

                                                                    <label class="control-label col-lg-4 col-md-6">Expire Date :</label>

                                                                    <div class="col-lg-3 col-md-6">

                                                                        <input type="text" class="form-control opendate" id="due_date7" name="due_date2" value="{{$agent->due_date2}}">

                                                                    </div>

                                                                </div>

                                                                <div class="federal_tab federal_bl_expire form-tab upload-btn">

                                                                    <label class="control-label col-lg-4 col-md-6">Upload license :</label>

                                                                    <div class="col-lg-3 col-md-6">

                                                                        <label class="upload-box" style="background-color: #0f5387; padding: 7px !important; color: #fff; border-radius: 4px; cursor:pointer;">

                                                                            Browse for File... 

                                                                            <input type="file" class="form-control image" id="type_of_agreement" name="type_of_agreement" value="" aria-required="true">

                                                                        <!-- <div class="form-group">

                                                                            <input type="file" class="form-control image" id="type_of_agreement" name="type_of_agreement" aria-required="true" accept="image/*">

                                                                        </div> -->

                                                                    </div>

                                                                                   

                                                                                    <!-- <div class="preview">

                                                                                        <img src="{{ asset('/public/uploadlicense/' .$agent->type_of_agreement) }}"  id="preview-image" style="max-width: 150px; margin-top: 10px;">

                                                                                    </div> -->

                                                                        <!-- </label> -->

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

                                                                <div class="btn-box">

                                                                    <ul>

                                                                        <li><button type="submit" class="btn_new_save" style="margin-bottom: 0;padding:0px !important; width:78px !important; height:26px !important">Save</button></li>

                                                                        <li><a href='{{url('/Ganesh-Admin/agent')}}' class="btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important;margin-left: 15px;"> Cancel </a></li>

                                                                    </ul>

                                                                    <!-- <button type="submit" class="btn_new_save" style="margin-bottom: 0;padding:0px !important; width:78px !important; height:26px !important">Save</button>

                                                                    <a href='{{url('/Ganesh-Admin/agent')}}' class="btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important;margin-left: 15px;"> Cancel </a> -->

                                                                    <!-- <button type="button" class="btn btn-primary1 btn_new_update_email" style="width:30%;" id="update_email">Update Email</button> -->

                                                                </div>

                                                            </div>

                                                        </div>

                                                    <?php } else { ?>



                                                        <h2 style="text-align: center;">

                                                Please Fill Out First Physical Location Address

                                                <a href="{{ url('Ganesh-Admin/agent/' . $agent->id . '/edit?tab=1') }}" title="" class="new-box">

                                                    <img src="{{s3_private_url('insuranceCompanylogo/Conv.png')}}" class="go-img" style="width: 30px; height: 30px; margin-left:40px">

                                                </a>

                                            </h2>

                                                       

                                                    <?php } ?>

                                                </form>

                                            </div>

                                        </div>



                                        <div class="tab-pane {{$notes_tablice}}" id="notelice" style="padding: 0px;">

                                            <div class="col-md-12 col-sm-12 col-xs-12">

                                                <div class="clear"></div>

                                                <div class=" add-btns">

                                                    <a class="btn btn-primary" href="#" style="margin-right: 0;min-width:30px !important;float: right;padding:5px 4px!important;" id="AgentNotelic" data-toggle="modal" data-target="#myModalnoteslic">Add Insurance License</a>

                                                </div>

                                                <div class="table-responsive">

                                                    <table class="table table-hover table-bordered dataTable no-footer text-left" id="NotesDataTableline">

                                                        <thead class="table-thead">

                                                            <tr>

                                                                <th width="4%">No.</th>

                                                                <th>State</th>

                                                                <th>Profession</th>

                                                                <th>Type of License</th>

                                                                <th>License #</th>

                                                                <th>Issue Date</th>

                                                                <th>Expire  Date</th>

                                                               

                                                                <th style="min-width: 80px;" class="noExport">Action</th>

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



                                                                    </td>

                                                                    <td >{{$value->typeoflicense}}

                                                                    </td>

                                                                    <td style="text-align:center">{{$value->license}}

                                                                    </td>

                                                                    <td style="text-align:center">{{$value->effectivedate}}

                                                                    </td>

                                                                    <td style="text-align:center">{{$value->duedate}}

                                                                    </td>

                                                                    

                                                                    <td style="display: flex; justify-content: center; margin-bottom: 7px;">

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

                                                                                            <img src="{{ s3_public_url('dashboard/images/newimage.gif')}}" alt="" class="img-responsive">

                                                                                        </div>

                                                                                        <a title="Warning for the Renew" 

                                                                                            style="color: white; background-color: #dd4b39 !important; border: none; display: inline-block; width: 43px; height: 32px; line-height: 30px; font-size: 20px; text-align: center; text-decoration: none; border-radius: 9px; margin-top: 3px;">W</a>

                                                                                    </div>

                                                                                <?php }  else if ($diffDays > 2 && $diffDays <= 10) {

                                                                                    ?>

                                                                                    <div class="renewal-notice" style="display: flex; align-items: center; gap: 10px;">

                                                                                <div class="gifs">



                                                                                    <img src="{{ s3_public_url('dashboard/images/newimage.gif')}}" alt="" class="img-responsive">



                                                                                </div>

                                                                                        <a title="Notification for the Renew" style="color: white;background-color: #f39c12 !important;border: none; display: inline-block; width: 43px; height: 32px; line-height: 30px; font-size: 20px; text-align: center; text-decoration: none; border-radius: 9px; margin-top: 3px;">N</a>

                                                                                        </div>

                                                                                    <?php } else if ($diffDays > 10 && $diffDays <= 30) { ?>

                                                                                        <div class="renewal-notice" style="display: flex; align-items: center; gap: 10px;">

                                                                                <div class="gifs">

                                                                                    <img src="{{ s3_public_url('dashboard/images/newimage.gif')}}" alt="" class="img-responsive">   

                                                                                </div>

                                                                                <a title="Reminder for the Renew" style="color: white;background-color: #00c0ef !important;border: none; display: inline-block; width: 43px; height: 32px; line-height: 30px; font-size: 20px; text-align: center; text-decoration: none; border-radius: 9px; margin-top: 3px;">R</a>

                                                                                    </div>

                                                                            <?php }?>

                                                                                <?php } ?>



                                                                        <?php if (!empty($value->licensename)) {



                                                                        ?>

                                                                            <a href="{{ s3_public_url('storage/Licensepdf/' . $value->licensename) }}" target="_blank"><i class="fa fa-eye" style="font-size:24px; margin: 0;"></i></a>

                                                                        <?php } ?>

                                                                        <a class="btn-action btn-view-edit" style="background:transparent" class="getempuserConv" href="javascript:void(0)" onclick="getConvrsationsheetinli({{$value->id}})" data-id="{{$value->id}}"><i class="fa fa-edit" style="color:#0f4cc5;"></i></a>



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

                                                                        <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record')) {event.preventDefault();document.getElementById('delete-id-{{$value->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancelidestroy',$value->id)}}"><i class="fa fa-trash" style="margin: 0;"></i></a>

                                                                        <form action="{{ route('insurancelidestroy',$value->id) }}" method="post" style="display:none" id="delete-id-{{$value->id}}">

                                                                            {{csrf_field()}} {{method_field('POST')}}

                                                                        </form>



                                                                        <?php } else{ ?>



                                                                             <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModaldelete"><i class="fa fa-trash" style="margin: 0;"></i></a>

                                                                       <?php }

                                                                        

                                                                        ?>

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

                                        



                                        <div class="tab-pane {{$Agreement_tablice}}" id="Agreement" style="padding: 0px;">



                                            <div class="clearfix"></div>

                                            <div class="col-md-12 col-sm-12 col-xs-12" style="padding: 0;">

                                                <div class="clear"></div>

                                                <div class="add-btns">

                                                    <a class="btn btn-primary add-button" href="#" style="min-width:30px !important;float: right;padding:5px 10px!important;" id="AgentNotelic" data-toggle="modal" data-target="#myModalnoteslicagree">Add Agreement</a>

                                                </div>

                                                <div class="table-responsive">

                                                    <table class="table table-hover table-bordered dataTable no-footer text-left" id="agreementtable">

                                                        <thead class="table-thead">

                                                            <tr>

                                                                <th width="8%">No.</th>

                                                                <th style="min-width:70px;">Name</th>

                                                                <th>Document</th>

                                                                <th style="min-width:64px;" class="noExport">Action</th>

                                                            </tr>

                                                        </thead>

                                                        <tbody>

                                                            <?php

                                                            $Insuranceagreement = DB::table('Agent_agreement')->where('agent_id', $agent->id)->get();

                                                            $i = 1;

                                                            foreach ($Insuranceagreement as $key => $value) {



                                                            ?>

                                                                <tr>

                                                                    <td style="text-align:center;">{{$i}}

                                                                    </td>

                                                                    <td style="text-align:left;"><?php $form = DB::table('forms')->where('id',$value->agreement_name)->first(); ?>{{$form->formno ?? '' }}

                                                                    </td>

                                                                    <td style="text-align:center;">@if($value->agreement_documents)<span style="float:unset;text-align:center !important;display:flex;justify-content:center;"> <a href="{{ s3_public_url('storage/agreement_documents/' . $value->agreement_documents) }}" target="_blank"><i class="fa fa-eye" style="font-size:16px;"></i></a></span>@endif</td>

                                                                    <td style="text-align:center;">

                                                                        

                                                                        <a class="btn-action btn-view-edit" style="background:transparent" class="getempuserConv" href="javascript:void(0)" onclick="getAgent_agreementtinli({{$value->id}})" data-id="{{$value->id}}"><i class="fa fa-edit" style="color:#0f4cc5;margin: 0;"></i></a>



                                                                        <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record')) {event.preventDefault();document.getElementById('delete-id-{{$value->id}}').submit();} else{event.preventDefault();}" href="{{route('Agreementdestroy',$value->id)}}"><i class="fa fa-trash" style="margin: 0;"></i></a>

                                                                        <form action="{{ route('Agreementdestroy',$value->id) }}" method="post" style="display:none" id="delete-id-{{$value->id}}">

                                                                            {{csrf_field()}} {{method_field('POST')}}

                                                                        </form>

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

</div>

<!-- Modal Convesation Start-->



<div id="myModalagentadd" class="modal fade" role="dialog">

    <div class="modal-dialog" style="width:100% !important;">

        <form method="post" id="saveConversation1" onsubmit="checkValidation();" action="{{ route('addagentliceadd') }}" class="form-horizontal" enctype="multipart/form-data">

            {{ csrf_field() }}



            <!-- Modal content-->

            <div class="modal-content" style="width: 100% !important;padding: 0 !important;">

                <div class="modal-header icon-header">

                    <span class="pull-left col-md-4 modal-heading" style=" ">{{$agent->agent_id}}</span>

                    <h4 class="modal-title col-md-4 modal-heading" style=" ">Add Agent</h4>

                    @if($agent->usertype=='Agency')

                    <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{$agent->company_name}}</span>

                    @else

                    <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{$agent->fname}} @if($agent->mname) {{$agent->mname}} @endif {{$agent->lname}}</span>

                    @endif

                    <button type="button" class="close" data-dismiss="modal" style="position: absolute;float: right;right: 9px;">×</button>

                </div>

                <input type="hidden" name="agencyisredirect" value="{{$agent->id}}">

                <input type="hidden" name="agencycompayname" value="{{$agent->company_name}}">

                <div class="modal-body" style="">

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

                                    <label class="control-label col-md-3 text-right" style="width:22.333333% !important;"><strong>Agent Name :</strong></label>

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

                                        <input type="text" name="telephone1" id="telephone11"  class="form-control" value="" placeholder="Telephone No">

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

                                        <input type="text" name="telephone2" id="edittelephone2"  class="form-control" value="" placeholder="Telephone No">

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

                            <div class="form-group {{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-12">

                                <div class="row">

                                    <label class="control-label col-md-3 text-right"

                                        style="width:22.333333% !important;"><strong>Type of License :</strong></label>

                                    <div class="col-md-1" style="width: 206px;padding-right: 0;">

                                            <select type="text" class="form-control-insu" id="" name="agent[1][position]">

                                                <option value="">Select</option>

                                                <option value="Health">Health</option>

                                                <option value="Life">Life</option>

                                                

                                                <!-- <option value="Life &amp; Health">Life &amp; Health</option> -->

                                                <option value="Property &amp; Casualty">Property &amp; Casualty</option>

                                                <option value="All Three">All Three</option>

                                            </select>

                                        

                                    </div>

                                    <div class="col-md-1" style="width: 73px;padding-right: 0;">

                                            <select class="form-control" name="agent[1][agentstate]" id="conrelatednames">

                                                <option value="">Select</option>

                                                @foreach (DB::table('statemaster')->get() as $related)

                                                    <option value="{{ $related->code }}">

                                                        {{ $related->code }}</option>

                                                @endforeach

                                            </select>

                                    </div>

                                    <div class="col-md-1 " style="width: 107px;padding-right: 0;">

                                            <input type="text" class="form-control" name="agent[1][licensenumber]" placeholder="License #">

                                    </div>

                                    <div class="col-md-1" style="width: 116px;padding-right: 0;">

                                            <input type="text" class="form-control showexplinceid" name="agent[1][efflicensedate]" id="effective_dates" placeholder="EFF license date" >

                                    </div>

                                    <div class="col-md-1" style="width: 112px;padding-right: 0;">

                                            <input type="text" class="form-control showexplinceid" name="agent[1][explicensedate]" id="expire_date" placeholder="Exp license date" >

                                    </div>

                                    <div class="col-md-2" style="width: 259px;margin-top: 8px;     margin-left: 178px;">

                                            <input type="file" class="form-control" name="agent[1][agentfile]" id="agentfile" style="padding: 4px !important;" >

                                            <a id="agentfileLink" href="#" target="_blank" style="display:none;">View Existing File</a>

                                    </div>





                                    <div class="col-md-1" style="padding: 0;margin-left: 53px;margin-top: 10px;">

                                            <button class="btn btn-success addbtn" type="button" onclick="education_fields();"style="color: white;width: 34px;"> <i class="fa fa-plus"></i> </button>

                                    </div>  

                                        <div id="education_fields"> </div>   

                                </div>

                            </div>

                        </div>

                        

                        <div class="form-tab-button" style="margin-left:35%">

                            <div class="row">

                                <div class="col-md-2">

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

    <div class="modal-dialog" style="width:65% !important;">

        <form method="post" id="saveConversation1" onsubmit="checkValidation();" action="{{ route('addeandoinsadd') }}" class="form-horizontal" enctype="multipart/form-data">

            {{ csrf_field() }}



            <!-- Modal content-->

            <div class="modal-content" style="padding: 0 !important;">

                <div class="modal-header icon-header">

                    <span class="pull-left col-md-4 modal-heading" style=" ">{{$agent->agent_id}}</span>

                    <h4 class="modal-title col-md-4 modal-heading" style=" ">Add E & O Ins</h4>

                    @if($agent->usertype=='Agency')

                    <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{$agent->company_name}}</span>

                    @else

                    <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{$agent->fname}} @if($agent->mname) {{$agent->mname}} @endif {{$agent->lname}}</span>

                    @endif

                    <button type="button" class="close" data-dismiss="modal" style="position: absolute;float: right;right: 10px;">×</button>

                </div>

                <input type="hidden" name="agent_id" value="{{$agent->id}}">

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

                <div class="modal-body" style="102% !important;">

                    <div style="max-width:1390px; margin:0px auto;">

                        <div class="row">

                            <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-12">

                                <div class="row">

                                    <label class="control-label col-md-3 text-right" ><strong>Company Name :</strong></label>

                                    <div class="col-md-6">

                                        <select name="company_name" class="form-control" placeholder="Company Name">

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

                                    <label class="control-label col-md-3 text-right" ><strong>Coverage Amount :</strong></label>

                                    <div class="col-md-6">

                                        <input type="text" name="coverage_amount" id="" data-type="currencyss" class="form-control" value="" placeholder="Coverage Amount">

                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="row">

                            <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-12">

                                <div class="row">

                                    <label class="control-label col-md-3 text-right" ><strong>Policy Start Date :</strong></label>

                                    <div class="col-md-6">

                                        <input type="text" name="policy_start_date" id="policy_start_date" class="form-control opendate" value="" placeholder="">

                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="row">

                            <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-12">

                                <div class="row">

                                    <label class="control-label col-md-3 text-right" ><strong>Policy End Date :</strong></label>

                                    <div class="col-md-6">

                                        <input type="text" name="policy_end_date" id="policy_end_date" class="form-control opendate" value="" placeholder="">

                                    </div>

                                </div>

                            </div>

                        </div>

                        

                       

                        

                        

                        <div class="form-tab-button" style="margin-left:35%">

                            <div class="row">

                                <div class="col-md-2">

                                    <input class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important" id="recInserts" type="submit" name="submit" value="Save">

                                </div>

                                <div class="col-md-2">

                                    <a class="btn_new_cancel" style="padding:0px !important;width:78px !important;height:26px !important;margin-left: 0px !important;" data-dismiss="modal">Cancel</a>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>



        </form>

    </div>

</div>

<div id="myModalEandoinsedit" class="modal fade" role="dialog">

    <div class="modal-dialog" style="width:65% !important;">

        <form method="post" id="saveConversation1" action="{{ route('updateeandoins') }}" class="form-horizontal" enctype="multipart/form-data">

            {{ csrf_field() }}



            <!-- Modal content-->

            <div class="modal-content" style="padding: 0 !important;">

                <div class="modal-header icon-header">

                    <span class="pull-left col-md-4 modal-heading" style=" ">{{$agent->agent_id}}</span>

                    <h4 class="modal-title col-md-4 modal-heading" style=" ">Edit E & O Ins</h4>

                    @if($agent->usertype=='Agency')

                    <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{$agent->company_name}}</span>

                    @else

                    <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{$agent->fname}} @if($agent->mname) {{$agent->mname}} @endif {{$agent->lname}}</span>

                    @endif

                    

                    <button type="button" class="close" data-dismiss="modal" style="position: absolute;float: right;right: 10px;">×</button>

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

                <div class="modal-body" style="102% !important;">

                    <div style="max-width:1390px; margin:0px auto;">

                        <div class="row">

                            <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-12">

                                <div class="row">

                                    <label class="control-label col-md-3 text-right" ><strong>Company Name :</strong></label>

                                    <div class="col-md-6">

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

                                    <label class="control-label col-md-3 text-right" ><strong>Coverage Amount :</strong></label>

                                    <div class="col-md-6">

                                        <input type="text" name="coverage_amount" id="edit_coverage_amount" data-type="currencyss" class="form-control" value="" placeholder="Coverage Amount">

                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="row">

                            <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-12">

                                <div class="row">

                                    <label class="control-label col-md-3 text-right" ><strong>Policy Start Date :</strong></label>

                                    <div class="col-md-6">

                                        <input type="text" name="policy_start_date" id="edit_policy_start_date" class="form-control opendate" value="" placeholder="">

                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="row">

                            <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-12">

                                <div class="row">

                                    <label class="control-label col-md-3 text-right"><strong>Policy End Date :</strong></label>

                                    <div class="col-md-6">

                                        <input type="text" name="policy_end_date" id="edit_policy_end_date" class="form-control opendate" value="" placeholder="">

                                    </div>

                                </div>

                            </div>

                        </div>

                        

                       

                        

                        

                        <div class="form-tab-button" style="margin-left:35%">

                            <div class="row">

                                <div class="col-md-2">

                                    <input class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important" id="recInserts" type="submit" name="submit" value="Save">

                                </div>

                                <div class="col-md-1">

                                    <a class="btn_new_cancel" style="padding:0px !important;width:78px !important;height:26px !important;margin-left: 10px !important;" data-dismiss="modal">Cancel</a>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>



        </form>

    </div>

</div>

<div id="myModalagentedit" class="modal fade" role="dialog">

    <div class="modal-dialog" style="width:92% !important;">

        <form method="post" id="saveConversation1" action="{{ route('editagentliceedit') }}" class="form-horizontal" enctype="multipart/form-data">

            {{ csrf_field() }}



            <!-- Modal content-->

            <div class="modal-content" style="width:100% !important;padding: 0 !important;">

                <div class="modal-header icon-header">

                    <span class="pull-left col-md-4 modal-heading" style=" ">{{$agent->agent_id}}</span>

                    <h4 class="modal-title col-md-4 modal-heading" style=" ">Edit Agent</h4>

                    @if($agent->usertype=='Agency')

                    <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{$agent->company_name}}</span>

                    @else

                    <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{$agent->fname}} @if($agent->mname) {{$agent->mname}} @endif {{$agent->lname}}</span>

                    @endif

                    <button type="button" class="close" data-dismiss="modal" style="position: absolute;float: right;right: 8px;">×</button>

                </div>

                <input type="hidden" name="agencyisredirect" value="{{$agent->id}}">

                <input type="hidden" name="agencycompayname" value="{{$agent->company_name}}">

                <div class="modal-body" style="100% !important;">

                    <div style="max-width: 1458px;margin:0px auto;">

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

                                    <label class="control-label col-md-3 text-right" style="width:22.333333% !important;"><strong>Agent Name :</strong></label>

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

                                        <input type="text" name="telephone1" id="edittelephone" class="form-control" maxlength="11" value="" placeholder="Telephone No">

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

                                        <input type="text" name="telephone2" id="telephone22" class="form-control" maxlength="11" value="" placeholder="Telephone No">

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

                                        <input type="text" name="fax" id="editfax" class="form-control" value="" placeholder="Fax">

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

                                <div class="col-md-2">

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

<div id="myModalcustomershseetAdd" class="modal fade" role="dialog">

    <div class="modal-dialog">

        <form method="post" id="saveConversation1" onsubmit="checkValidation();" action="{{ route('addcoversationsheet_ico') }}" class="form-horizontal" enctype="multipart/form-data">

            {{ csrf_field() }}



            <!-- Modal content-->

            <div class="modal-content" style="width:770px; padding: 0 !important;">

                <div class="modal-header icon-header">

                    <span class="pull-left col-md-4 modal-heading" style=" ">{{$agent->agent_id}}</span>

                    <h4 class="modal-title col-md-4 modal-heading" style=" ">Add Conversation Sheet</h4>

                    @if($agent->usertype=='Agency')

                    <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{$agent->company_name}}</span>

                    @else

                    <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{$agent->fname}} @if($agent->mname) {{$agent->mname}} @endif {{$agent->lname}}</span>

                    @endif

                    <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>

                </div>

                <div class="modal-body" style="width:100%;">

                    <div style=" margin:0px auto;">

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

                            <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}">

                                <div class="row">

                                    <label class="control-label col-md-4 text-right"><strong>Select:</strong></label>

                                    <div class="col-md-7">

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

                            <div class="form-group">

                                <div class="row">

                                    <label class="control-label col-md-4"><strong>Related to:</strong> <span class="star-required"></span></label>

                                    <div class="col-md-4">

                                        <div class="">

                                            <select class="form-control related" name="conrelatedname" id="conrelatednames" required>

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

                                    <div class="col-lg-1 purchase_estimate_date-asteriskrelated error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                                    <div class="col-md-3" style="display: flex;">

                                        <a class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModal" class="redius"><i class="fa fa-plus"></i></a> &nbsp;&nbsp;&nbsp;

                                        <a class="btn btn-primary modalConveration" data-toggle="modal" data-target="#basicExampleModal3" class="redius"><i class="fa fa-minus"></i></a>

                                    </div>

                                </div>

                            </div>



                            <!-- <div class="form-group{{ $errors->has('conrelatedname') ? ' has-error' : '' }} col-md-7">

                                <div class="">



                                </div>

                            </div> -->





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

                            <div class="form-group" id="insurancecompanyid_add" style="display:none">

                                <div class="row">

                                    <label class="control-label col-md-4 text-right"><strong>Insurance Company :</strong></label>

                                    <div class="col-md-7">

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



                            <div class="form-group" id="agentbrokerid_add">

                                <div class="row">

                                    <label class="control-label col-md-4 text-right"><strong>Agent

                                            / Agency:</strong></label>

                                    <div class="col-md-7">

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

                                    <div class="col-md-7">

                                        <textarea rows="3" cols="12" class="form-control" name="condescription"></textarea>

                                    </div>

                                </div>

                            </div>



                            <div class="form-group">

                                <div class="row">

                                    <label class="control-label col-md-4"><strong>Details:</strong></label>

                                    <div class="col-md-7">

                                        <textarea rows="3" cols="12" class="form-control" name="connotes"></textarea>

                                    </div>

                                </div>

                            </div>



                            <div class="form-tab-button">

                                <div class="btn-box">

                                    <input class="btn_new_save btn-primary1" id="recInserts" type="submit" name="submit" value="Save">

                                    <a class="btn_new_cancel" data-dismiss="modal">Cancel</a>

                                </div>

                            </div>

                        </div>



                    </div>

                </div>

            </div>

            



        </form>

    </div>

</div>

<div id="myModalcustomershseetedit" class="modal fade" role="dialog" style="z-index: 1050;">

    <div class="modal-dialog" style="max-width:800px !important; width:100%">

        <form method="post" id="UpdateConversation" action="{{route('updatecoversationsheet')}}" class="form-horizontal" enctype="multipart/form-data">

            {{csrf_field()}}

            <input type="hidden" name="cs_id" id="connotes_id" value="">

            <!-- Modal content-->

            <div class="modal-content">

                <div class="modal-header">

                    <span class="pull-left col-md-4 modal-heading" style=" ">{{$agent->agent_id}}</span>

                    <h4 class="modal-title col-md-4 modal-heading" style=" ">Edit Conversation Sheet</h4>

                    @if($agent->usertype=='Agency')

                    <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{$agent->company_name}}</span>

                    @else

                    <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{$agent->fname}} @if($agent->mname) {{$agent->mname}} @endif {{$agent->lname}}</span>

                    @endif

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

                                            <option value="EE-User">Employee / User</option>

                                            <option value="Insurance Company">Insurance Company</option>

                                            <option value="Customer">Customer</option>

                                            <option value="Agent/Agency" selected>Agent / Agency</option>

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

                                            <div class="col-md-3 pm-btn" style="display: flex;">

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

                                        <a href="{{url('/Ganesh-Admin/agent')}}" title="Agent / Agency" target="_blank" style="display: inline-block;">

                                        <img src="{{s3_private_url('insuranceCompanylogo/Conv.png')}}" style="height: 20px;"></a>   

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

                                    <div class="col-md-8" bis_skin_checked="1">

                                    

                                        <select type="text" class="form-control valid" name="withwhom" id="addwithwhoms_edit1" style="width: 100%;" aria-invalid="false">

                                            <option value="">Select</option>

                                            <option value="Other">Other</option>

                                        </select>

                                    </div>



                     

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



<!--Modal Notes Start-->

<div id="myModalnotesedit" class="modal fade" role="dialog" style="z-index: 1050;">

    <div class="modal-dialog" style="max-width:800px !important; width:100%">

        <form method="post" id="saveNotes" action="{{route('updatenotesheet')}}" class="form-horizontal" enctype="multipart/form-data">

            {{csrf_field()}}



            <input type="hidden" name="edit_notes_id" id="edit_notes_id" value="">

            <!-- Modal content-->

            <div class="modal-content">

                <div class="modal-header">

                    <span class="pull-left col-md-4 modal-heading" style=" ">{{$agent->agent_id}}</span>

                    <h4 class="modal-title col-md-4 modal-heading" style=" ">Edit Note</h4>

                    <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{$agent->fname}} @if($agent->mname) {{$agent->mname}} @endif {{$agent->lname}}</span>

                    <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>

                </div>

                <div class="modal-body" style="width:100%;">

                    <div style=" margin:0px auto;">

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

                                        <input type="text" name="notetime" id="note_time" class="form-control" value="{{date("g:i a")}}" placeholder="Time" readonly>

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

                            </div>



                            <div class="form-group" id="noteagentbrokerid">

                                <label class="control-label col-md-3 text-right"><strong>Subject:</strong></label>

                                <div class="col-md-7" style="pointer-events:none">

                                    <select class="form-control" name="noterelated" id="note_relatedname_edit" required>

                                        <option>Select</option>

                                        @foreach($notesRelated as $notesRelated)

                                        <option value="{{$notesRelated->notesrelated}}">{{$notesRelated->notesrelated}}</option>

                                        @endforeach

                                    </select>

                                </div>

                                <div class="col-md-2 pm-btn p-0" style="display: flex;">

                                    <a href="#" class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModalNotes" class="redius" style="margin-right: 0;"><i class="fa fa-plus"></i></a>&nbsp;&nbsp;&nbsp;

                                    <a href="#" class="btn btn-primary modalsubjects" data-toggle="modal" data-target="#basicExampleModal4" class="redius"><i class="fa fa-minus"></i></a>

                                </div>

                            </div>



                            <input type="hidden" id="editnoteemployeeuserid" name="editnoteemployeeuserid" value>

                            <input type="hidden" id="editnoteinsurancecompanyid" name="editnoteinsurancecompanyid" value>

                            <input type="hidden" id="editnotecustomerid" name="editnotecustomerid" value>



                            <div class="form-group" id="noteagentbrokerid">

                                    <label class="control-label col-md-3 text-right"><strong>Agent / Agency:</strong></label>

                                    <div class="col-md-8" >

                                        <select class="form-control" name="editnoteagentbrokerid" id="editnoteagentbrokerid" readonly style="pointer-events:none;appearance:none;">

                                            <option value="">Select</option>

                                            @foreach($agentBroker as $agt)

                                            <option value="{{$agt->id}}" @if($agent->id == $agt->id) selected @endif>{{$agt->company_name}}</option>

                                            @endforeach

                                        </select>

                                    </div>

                                    <div class="col-md-1" style="padding: 0;" bis_skin_checked="1">

                                        <a href="{{url('/Ganesh-Admin/agent')}}" title="Agent / Agency" target="_blank" style="display: inline-block;">

                                        <img src="{{s3_private_url('insuranceCompanylogo/Conv.png')}}" style="height: 20px;"></a>   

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

                                    <div class="col-md-9 " bis_skin_checked="1">

                                    

                                    <select type="text" class="form-control valid" name="withwhomnote" id="noteaddwithwhoms_edit1" aria-invalid="false">

                                            <option value="">Select</option>

                                            <option value="Other">Other</option>

                                        </select>

                                    </div>



                     

                                </div>



                                <div class="form-group" id="noteothername_edit1" style="display: none;" >

                                <label class="control-label col-md-3"><strong>Other Name:</strong></label>

                                    <div class="col-md-8">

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

<!--Modal Notes End-->



<div id="admincontactdetailproduct" class="modal" role="dialog">

    <div class="modal-dialog" style="max-width:690px;">

        <!-- Modal content -->

        <div class="modal-content note">

            <div class="modal-header">

                <span class="pull-left col-md-4 NoteTitleLeft">{{$agent->agent_id}}</span>

                <h4 class="modal-title col-md-4" style=" "> Add Product Detail</h4>

                <span class="pull-right col-md-4 NoteTitleRight" style=" text-align:right;">{{$agent->fname}} {{$agent->lname}}</span>

                <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>

            </div>



            <form id="primaryAddcontactproduct11111" action="" method="post">

                {{csrf_field()}}

                <div class="modal-body" style="width:100%;">

                    <div class="form-tab">

                        <?php

                        $allstate = DB::table('statemaster')->where('countrycode', 'USA')->get();

                        ?>

                        <label class="control-label col-md-4">State :</label>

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



<div id="alertss11" class="modal fade" role="dialog">

    <div class="modal-dialog">

        Email Update

        <div class="modal-content" style="background-color: #ededed;">

            <div class="modal-header">

                <button type="button" class="close" data-dismiss="modal">&times;</button>

                <h4 class="modal-title modal-heading">Email Update</h4>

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

                <h4 class="modal-title modal-heading">Email Update</h4>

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



<div id="UserrightsModaldelete" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="UserrightsModaldelete" aria-hidden="true">

	<div class="modal-dialog" role="document" style="width: 500px;">

		<div class="modal-content">

			<div class="modal-header" style="text-align: center;position: relative;display: block;">

				<h5 class="modal-title" id="sessionExpiryModalLabel"></h5>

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

 $(document).ready(function() {

        var s5 = $("#editstateoldRepresent").select2({

            placeholder: "Select State",

            tags: true

        });

    });



    $(document).ready(function() {

        var s5 = $("#commission_insurance_company").select2({

            placeholder: "Select Insurance Company",

            tags: true

        });

    });



    

    $(document).ready(function() {

        var s5 = $(".select2").select2({

            placeholder: "Select Insurance Company",

            tags: true

        });

    });





    





    $(document).ready(function() {

        var s6 = $("#stateoldRepresent").select2({

            placeholder: "Select State",

            tags: true

        });

    });



    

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





<script type="text/javascript">

        $(document).ready(function() {

            var table = $('#trainingtable').DataTable({

                dom: 'frtlip', // Removed 'B' from 'Bfrtlip'

                "columnDefs": [{

                    "searchable": true,

                    "orderable": true,

                    "targets": 0

                }],

                "order": [[0, 'asc']],

            });

            var table = $('#appointmenttable').DataTable({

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

    $(document).ready(function(){

        $('.remove_button_bankdetail').click(function(e){

            e.preventDefault();

            var shareholderId = $(this).data('id');

            var token = "{{ csrf_token() }}";



            if(confirm("Are you sure you want to delete this record?")){

                $.ajax({

                    url: "{{ route('admin.deleteadminshareinformations', ['agent' => $agent->id]) }}",  // Ensure correct route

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

                    $(document).ready(function(){



                    $('.edit_button_agentdetail').click(function(e){

                        e.preventDefault();

                        var shareholdereditId = $(this).data('id');

                        $('#agentid').val(shareholdereditId);



                        // Fetch shareholder details using AJAX

                        $.ajax({

                         

                            url: "{{ route('admin.getadminshareinformation', ':id') }}".replace(':id', shareholdereditId),

                            type: "GET",

                            success: function(response){

                                // Populate form fields with fetched data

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



<!-- get With Whom -->

<script>

                $('#editagentbrokerid').on('change', function () {

         var cid = $("#editagentbrokerid").val();

       

            $.ajax({

               type: "POST",

               data: {

                  _token: '{{ csrf_token() }}', // Ensure CSRF token is included

                  id: cid

               },

               url: "{{route('getwithwhomagent')}}",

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



/* get not whom */

         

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



                  $('#noteaddwithwhoms_edit2').find("option:not([value=''],[value='Other'])").remove();



                  data.withwhoms.forEach(function (item) {

                    var fullName = (item.nametype || "") + " " + (item.fname || "") + " " + (item.mname || "") + " " + (item.lname || "");

                    fullName = fullName.trim();

                  

                  if (fullName) {

                     $('#noteaddwithwhoms_edit2').append(

                           `<option value="${fullName}">${fullName}</option>`

                     );

                  }

               });

               }

            });

      });



    $('#noteaddwithwhoms_edit2').on('change', function () {

        if ($(this).val() === 'Other') {

            $('#noteothername_edit2').show(); 

        } else {

            $('#noteothername_edit2').hide(); 

        }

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

                window.location.href = '{{url("Ganesh-Admin/agent/")."/".$agent->id}}/edit?tab=4';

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

            dom: 'Bfrtlip',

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

                    text: '<img src="{{ s3_public_url('admincss/img/icon_copy.png')}}">',

                    titleAttr: 'Copy',

                    exportOptions: {

                        columns: "thead th:not(.noExport)"

                    }

                },

                {

                    extend: 'excelHtml5',

                    text: '<img src="{{ s3_public_url('admincss/img/icon_xlsx.png')}}">',

                    titleAttr: 'Excel',

                    exportOptions: {

                        columns: "thead th:not(.noExport)"

                    }

                },

                {

                    extend: 'csvHtml5',

                    text: '<img src="{{s3_public_url('admincss/img/icon_csv.png')}}">',

                    titleAttr: 'CSV',

                    exportOptions: {

                        columns: "thead th:not(.noExport)"

                    }

                },

                {

                    extend: 'pdfHtml5',

                    text: '<img src="{{s3_public_url('admincss/img/icon_pdf.png')}}">',

                    titleAttr: 'PDF',

                    exportOptions: {

                        columns: "thead th:not(.noExport)"

                    }

                },

                {

                    extend: 'print',

                    text: '<img src="{{s3_public_url('admincss/img/icon_print.png')}}">',

                    titleAttr: 'Print',

                    exportOptions: {

                        columns: "thead th:not(.noExport)"

                    }

                }

            ]



    });



        /* var table = $('#sharetable').DataTable({

            dom: 'Bfrtlip',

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

                    text: '<img src="{{ s3_public_url('admincss/img/icon_copy.png')}}">',

                    titleAttr: 'Copy',

                    exportOptions: {

                        columns: "thead th:not(.noExport)"

                    }

                },

                {

                    extend: 'excelHtml5',

                    text: '<img src="{{ s3_public_url('admincss/img/icon_xlsx.png')}}">',

                    titleAttr: 'Excel',

                    exportOptions: {

                        columns: "thead th:not(.noExport)"

                    }

                },

                {

                    extend: 'csvHtml5',

                    text: '<img src="{{ s3_public_url('admincss/img/icon_csv.png')}}">',

                    titleAttr: 'CSV',

                    exportOptions: {

                        columns: "thead th:not(.noExport)"

                    }

                },

                {

                    extend: 'pdfHtml5',

                    text: '<img src="{{s3_public_url('admincss/img/icon_pdf.png')}}">',

                    titleAttr: 'PDF',

                    exportOptions: {

                        columns: "thead th:not(.noExport)"

                    }

                },

                {

                    extend: 'print',

                    text: '<img src="{{ s3_public_url('admincss/img/icon_print.png')}}">',

                    titleAttr: 'Print',

                    exportOptions: {

                        columns: "thead th:not(.noExport)"

                    }

                }

            ]



        }); */



        var table10 = $('#ConversationDataTable').DataTable({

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

                    text: '<img src="{{ s3_public_url('admincss/img/icon_copy.png')}}">',

                    titleAttr: 'Copy',

                    exportOptions: {

                        columns: "thead th:not(.noExport)"

                    }

                },

                {

                    extend: 'excelHtml5',

                    text: '<img src="{{ s3_public_url('admincss/img/icon_xlsx.png')}}">',

                    titleAttr: 'Excel',

                    exportOptions: {

                        columns: "thead th:not(.noExport)"

                    }

                },

                {

                    extend: 'csvHtml5',

                    text: '<img src="{{ s3_public_url('admincss/img/icon_csv.png')}}">',

                    titleAttr: 'CSV',

                    exportOptions: {

                        columns: "thead th:not(.noExport)"

                    }

                },

                {

                    extend: 'pdfHtml5',

                    text: '<img src="{{ s3_public_url('admincss/img/icon_pdf.png')}}">',

                    titleAttr: 'PDF',

                    exportOptions: {

                        columns: "thead th:not(.noExport)"

                    }

                },

                {

                    extend: 'print',

                    text: '<img src="{{ s3_public_url('admincss/img/icon_print.png')}}">',

                    titleAttr: 'Print',

                    exportOptions: {

                        columns: "thead th:not(.noExport)"

                    }

                }

            ]

        });



        var table7 = $('#ContactDataTablebondproduct').DataTable({

            dom: 'Bfrtlip',

            "oLanguage": {

                "sSearch": "Search"

            },

            "columnDefs": [{

                    "searchable": true,

                    "orderable": true,

                    "targets": [1]

                },

                {

                    "searchable": false,

                    "orderable": false,

                    "targets": [0, 2]

                }

            ],

           

            buttons: [{

                    extend: 'copyHtml5',

                    text: '<img src="{{ s3_public_url('admincss/img/icon_copy.png')}}">',

                    titleAttr: 'Copy',

                    exportOptions: {

                        columns: "thead th:not(.noExport)"

                    }

                },

                {

                    extend: 'excelHtml5',

                    text: '<img src="{{ s3_public_url('admincss/img/icon_xlsx.png')}}">',

                    titleAttr: 'Excel',

                    exportOptions: {

                        columns: "thead th:not(.noExport)"

                    }

                },

                {

                    extend: 'csvHtml5',

                    text: '<img src="{{ s3_public_url('admincss/img/icon_csv.png')}}">',

                    titleAttr: 'CSV',

                    exportOptions: {

                        columns: "thead th:not(.noExport)"

                    }

                },

                {

                    extend: 'pdfHtml5',

                    text: '<img src="{{s3_public_url('admincss/img/icon_pdf.png')}}">',

                    titleAttr: 'PDF',

                    exportOptions: {

                        columns: "thead th:not(.noExport)"

                    }

                },

                {

                    extend: 'print',

                    text: '<img src="{{ s3_public_url('admincss/img/icon_print.png')}}">',

                    titleAttr: 'Print',

                    exportOptions: {

                        columns: "thead th:not(.noExport)"

                    }

                }

            ]

        });



    

        var table7 = $('#ConversationDataTableagent').DataTable({

            dom: 'Bfrtlip',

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

            "order": [

                [1, 'asc']

            ],

            buttons: [{

                    extend: 'copyHtml5',

                    text: '<img src="{{ s3_public_url('admincss/img/icon_copy.png')}}">',

                    titleAttr: 'Copy',

                    exportOptions: {

                        columns: "thead th:not(.noExport)"

                    }

                },

                {

                    extend: 'excelHtml5',

                    text: '<img src="{{ s3_public_url('admincss/img/icon_xlsx.png')}}">',

                    titleAttr: 'Excel',

                    exportOptions: {

                        columns: "thead th:not(.noExport)"

                    }

                },

                {

                    extend: 'csvHtml5',

                    text: '<img src="{{ s3_public_url('admincss/img/icon_csv.png')}}">',

                    titleAttr: 'CSV',

                    exportOptions: {

                        columns: "thead th:not(.noExport)"

                    }

                },

                {

                    extend: 'pdfHtml5',

                    text: '<img src="{{s3_public_url('admincss/img/icon_pdf.png')}}">',

                    titleAttr: 'PDF',

                    exportOptions: {

                        columns: "thead th:not(.noExport)"

                    }

                },

                {

                    extend: 'print',

                    text: '<img src="{{ s3_public_url('admincss/img/icon_print.png')}}">',

                    titleAttr: 'Print',

                    exportOptions: {

                        columns: "thead th:not(.noExport)"

                    }

                }

            ]

        });

        var table7 = $('#ConversationDataTableagentright').DataTable({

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

            "order": [

                [1, 'asc']

            ],

            buttons: [{

                    extend: 'copyHtml5',

                    text: '<img src="{{ s3_public_url('admincss/img/icon_copy.png')}}">',

                    titleAttr: 'Copy',

                    exportOptions: {

                        columns: "thead th:not(.noExport)"

                    }

                },

                {

                    extend: 'excelHtml5',

                    text: '<img src="{{ s3_public_url('admincss/img/icon_xlsx.png')}}">',

                    titleAttr: 'Excel',

                    exportOptions: {

                        columns: "thead th:not(.noExport)"

                    }

                },

                {

                    extend: 'csvHtml5',

                    text: '<img src="{{ s3_public_url('admincss/img/icon_csv.png')}}">',

                    titleAttr: 'CSV',

                    exportOptions: {

                        columns: "thead th:not(.noExport)"

                    }

                },

                {

                    extend: 'pdfHtml5',

                    text: '<img src="{{s3_public_url('admincss/img/icon_pdf.png')}}">',

                    titleAttr: 'PDF',

                    exportOptions: {

                        columns: "thead th:not(.noExport)"

                    }

                },

                {

                    extend: 'print',

                    text: '<img src="{{ s3_public_url('admincss/img/icon_print.png')}}">',

                    titleAttr: 'Print',

                    exportOptions: {

                        columns: "thead th:not(.noExport)"

                    }

                }

            ]

        });



        var table8 = $('#NotesDataTable').DataTable({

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



       

    $('#commission_insurance_company').change(function(e) {

           var company_id=$('#commission_insurance_company').val();

            $.ajax({

                type: "post",

                url: "{{ route('agent.getcompanyselectsate') }}",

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



    

  

    



    // Initialize Select2 on dropdown

    /* $("#stateoldRepresentedit").select2(); */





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

            url: "{{ route('editAgentContactInfo') }}",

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

                

               /*  $('#edit_telephone_type1').val(data['telephone1_type']);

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

                } */

                $('#edit_telephone_type1').val(data['telephone1_type']);

                   /*  $('#edit_ext1').val(data['ext1']);



                    if (data['telephone1_type'] === 'Office') {

                        $('#edit_ext1').removeAttr('readonly');

                    } else {

                        $('#edit_ext1').attr('readonly', 'readonly').val('');

                    } */



                   /*  if (data['telephone2_type'] === 'Office') {

                        $('#edit_ext2').removeAttr('readonly');

                    } else {

                        $('#edit_ext2').attr('readonly', 'readonly').val('');

                    } */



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

        $(document).on('click', '#addContactInfo', function() {

            // var billingcontact = $('#billingcontact').val();

            // var billingcity = $('#billingcity').val();

            // var billingtelephone = $('#billingtelephone').val();

            // var billingemail = $('#billingemail').val();



            // Check if the checkbox is checked, if yes, set the value to 1, else set it to 0

            var billingcontactChecked = $('#billingcontact').is(':checked') ? 1 : 0;

            var billingcityChecked = $('#billingcity').is(':checked') ? 1 : 0;

            var billingtelephoneChecked = $('#billingtelephone').is(':checked') ? 1 : 0;

            var billingemailChecked = $('#billingemail').is(':checked') ? 1 : 0;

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

            var state = $('#statenew').val();

            var zip = $('#zip').val();

            var telephone1 = $('#telephone1').val();

            var telephone_type1 = $('#telephone_type1').val();

            var ext1 = $('#ext1').val();

            var telephone2 = $('#telephone2').val();

            var telephone_type2 = $('#telephone_type2').val();

            var ext2 = $('#ext2').val();

            var fax = $('#fax').val();

            var email = $('#email').val();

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

                    url: "{{ route('agent.addagentContactInfo') }}",

                    type: "post",

                    data: {

                        billingcontact: billingcontactChecked, // Sending 1 or 0 based on checkbox

                        billingcity: billingcityChecked, // Sending 1 or 0 based on checkbox

                        billingtelephone: billingtelephoneChecked, // Sending 1 or 0 based on checkbox

                        billingemail: billingemailChecked,

                        dmi_agent_id: dmi_agent_id,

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

                                    window.location.href = '{{url("Ganesh-Admin/agent/")."/".$agent->id}}/edit?tab=2';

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

                    url: "{{ route('agent.updateagentContactInfo') }}",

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

                                window.location.href = '{{url("Ganesh-Admin/agent/")."/".$agent->id}}/edit?tab=2';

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

                            $('#viewmodel').html('<embed src="' + (subcatobj.upload_url || '{{ s3_private_url("adminupload/") }}' + subcatobj.upload) + '" width="100%" height="300px">');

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



    $('#stateold').on('change', function() {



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







    $('#basic_ext1').on('change', function() {



        if ($('#billingphical').prop('checked') == true)



        {



            $('#physical_state').val($(this).val());



        }



    });







    function FillPhical(f) {

        if (f.billingphical.checked == true) {

            // $('#selectphicaladdress').hide();

            //$('#selectphicaladdressshow').show();

            //alert(f.stateold.value);

            f.physical_1.value = f.basic_address1.value;

            f.physical_2.value = f.basic_address2.value;

            f.physical_city.value = f.basic_city.value;

            f.physical_zip.value = f.basic_zip.value;

            f.physical_state.value = f.stateold.value;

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

            var country = $('#basic_country').val();

            // alert(address1);

            //f.address1.value = p.basic_address1.value;

            // f.address2.value = p.basic_address2.value;

            $('#address1').val(address1);

            $('#address2').val(address2);

            $('#countries_states1').val(country);

            $('#address1').attr('readonly', true);

            $('#countries_states1').attr('readonly', true);

            $('#address2').attr('readonly', true);



        } else {

            f.address1.value = '';

            f.address2.value = '';

            f.country.value = '';



            $('#address1').removeAttr('readonly');

            $('#address2').removeAttr('readonly');

            $('#countries_states1').removeAttr('readonly');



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

            var fax = $('#basic_fax').val();

            // $('#selectphicaladdress').hide();

            //$('#selectphicaladdressshow').show();

            $('#telephone1').val(telephone1);

            $('#telephone2').val(telephone2);

            $('#telephone_type1').val(telephone_type1);

            $('#telephone_type2').val(telephone_type2);

            $('#ext1').val(ext1);

            $('#ext2').val(ext2);

            $('#fax').val(fax);

            









            $('#telephone1').attr('readonly', true);

            $('#telephone2').attr('readonly', true);

            $('#telephone_type1').attr('readonly', true);

            $('#telephone_type2').attr('readonly', true);

            $('#ext1').attr('readonly', true);

            $('#ext2').attr('readonly', true);

            $('#fax').attr('readonly', true);



        } else {

            f.telephone1.value = '';

            f.telephone2.value = '';

            f.telephone_type1.value = '';

            f.telephone_type2.value = '';

            f.ext1.value = '';

            f.ext2.value = '';

            f.fax.value = '';



            $('#telephone1').removeAttr('readonly');

            $('#telephone2').removeAttr('readonly');

            $('#telephone_type1').removeAttr('readonly');

            $('#telephone_type2').removeAttr('readonly');

            $('#ext1').removeAttr('readonly');

            $('#ext2').removeAttr('readonly');

            $('#fax').removeAttr('readonly');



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

            if (state == undefined) {

                var state = $('#stateold').val();



            }

            var zip = $('#basic_zip').val();



            // $('#selectphicaladdress').hide();

            //$('#selectphicaladdressshow').show();

            $('#city').val(city);

            $('#statenew').val(state);

            $('#zip').val(zip);



            $('#city').attr('readonly', true);

            $('#statenew').attr('readonly', true);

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







<script>

    function myFunction() {



        var x = document.getElementById("newpasspassword");

        if (x.type === "password") {

            x.type = "text";

        } else {

            x.type = "password";

        }

    }



    $(document).on('click', '.toggle-password', function() {



        $(this).toggleClass("fa-eye fa-eye-slash");

        var input = $($(this).attr('toggle'));

        var x = document.getElementById("password");

        if (x.type === "password") {

            //alert();

            x.type = "text";

        } else {

            x.type = "password";

        }



        if (input.attr('type') == 'password') {

            input.attr('type', 'text')

        } else {

            input.attr('type', 'password')

        }

    });

    </script>

<script>

   /*  $(document).ready(function() {

        var selectedCountry = $("#fedral_state option:selected").val(); //alert(selectedCountry);

        var id = $('#physical_county').val(); // alert(id);

        $.get('{!!URL::to('

            getcountycod ')!!}?id=' + id,

            function(data) {

                $('#physical_county_no').empty();

                $.each(data, function(index, subcatobj) {

                    $('#physical_county_no').val(subcatobj.countycode);

                })



            }); */



        $(document).on('change', '#business_license', function() {

            var selectedCounty = $(this).val();

            if (selectedCounty) {

            $.ajax({

                url: "{{ route('get.county.codes') }}",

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

            <?php

            if ($agent->usertype == "Agency") { ?>

                $('.NoteTitleRight').html('{{$agent->company_name}}');

            <?php } else { ?>

                $('.NoteTitleRight').html('{{$agent->fname}} {{$agent->mname}} {{$agent->lname}}');

            <?php } ?>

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



            <?php

            if ($agent->usertype == "Agency") { ?>

                $('.NoteTitleRight').html('{{$agent->company_name}}');

            <?php } else { ?>

                $('.NoteTitleRight').html('{{$agent->fname}} {{$agent->mname}} {{$agent->lname}}');

            <?php } ?>

            $('.NoteTitleLeft').html('{{$agent->agent_id}}');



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

      dateFormat: "mm/dd/yy" // Set the date format to mm/dd/yyyy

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

                <h4 class="modal-title modal-heading">Save</h4>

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

                <p>Admin Profile not Successfully Saved.</p>

            </div>

            <div class="modal-footer">

                <button data-dismiss="modal" class="btn btn-default" style="background-color: #bfbfbf;">Close</button>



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

                <center><p>Do you want to save the changes ?</p></center>

            </div>

            <div class="modal-footer">

                <button type="submit" class="btn btn-default primary1 primary" style="">Yes</button>

                <button type="button" id="button" class="btn btn-default primary">No</button>

                <a class="btn btn-default primary no-button">Cancel</a>

            </div>

        </div> 



    </div>

</div>-->





<div id="myModalnoteslicagree" class="modal fade" role="dialog">

    <div class="modal-dialog" style="max-width: 780px;">

        <form method="post" id="addAgreement" action="{{route('addAgreement')}}" class="form-horizontal" enctype="multipart/form-data">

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

<div id="myModalnoteslic" class="modal fade" role="dialog" style="padding-right: 0 !important;">

    <div class="modal-dialog" style="max-width:800px;">

        <form method="post" id="addNotes" action="{{route('addnotesrelatedinlice')}}" class="form-horizontal" enctype="multipart/form-data">

            {{csrf_field()}}

            <input type="hidden" id="moduletoredirect_note" name="agent_id" value="{{$agent->id}}">



            <!-- Modal content-->

            <div class="modal-content">

                <div class="modal-header icon-header">

                    <span class="pull-left col-md-4 NoteTitleLeft modal-heading" style=" "></span>

                    <h4 class="modal-title col-md-4 modal-heading" style=" white-space: nowrap;">Add Insurance License</h4>

                    <span class="pull-right col-md-4 NoteTitleRight modal-heading" style=" text-align:right;"></span>

                    <button type="button" class="close close-btn" data-dismiss="modal" id="CloseNoteModal" style="position: absolute;float: right;right: 0;">×</button>

                </div>

                <div class="modal-body" style="width:100%;padding-bottom: 0;">

                    <div style=" margin:0px auto;">



                        <div class="form-tab">



                            <div class="col-md-12">



                                <div class="row">



                                    <div class="col-md-12">

                                        <label class="col-md-3 col-sm-3 col-xs-12 control-label">Country :</label>

                                        <div class="col-md-8">

                                            <select name="agentlince_country" id="agentlince_country" data-country="" class="form-control agentlince" placeholder="State" required>

                                                <option value="">Select</option>

                                                <option value="USA">USA</option>

                                                <option value="IND">IND</option>

                                                <!--<option value="IND">IND</option>-->

                                            </select>

                                        </div>

                                        <div class="col-lg-1 purchase_estimate_date-asteriskagentlince_country error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>



                                    </div>



                                   





                                </div>

                            </div>

                        </div>

                        <div class="form-tab">



                            <div class="col-md-12">



                                <div class="row">

                                    <?php

                                    $allstate = DB::table('statemaster')->where('countrycode', 'USA')->get();

                                    ?>

                                    <div class="col-md-12">

                                        <label class="col-md-3 col-sm-3 col-xs-12 control-label">State :</label>

                                        <div class="col-md-8"> 

                                        <select name="state" id="profession_state" class="form-control-insu profession_state1" placeholder="State">

                                            @foreach($allstate as $allstlist)

                                            <option value="{{$allstlist->code}}" <?php if ($allstlist->code == $agent->basic_state) : ?> selected="selected" <?php endif; ?>>{{$allstlist->code}}</option>

                                            @endforeach

                                        </select>



                                <select id="profession_state1" name="state" class="form-control  bfh-states1 profession_state1" data-country="countries_states1" data-state="" style="display: none;">

                                </select>

                            </div>

                                         

                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="form-tab">

                            <div class="col-md-12">

                                <div class="row">

                                    <div class="col-md-12">

                                        <label class="col-md-3 col-sm-3 col-xs-12 control-label"> Profession :</label>

                                        <div class="col-md-8"> 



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

                                        <div class="col-lg-1 purchase_estimate_date-asteriskprofessionss error" style="color:red;padding: 0px;">

                                            <i class="fa fa-asterisk"></i>

                                        </div>

                                    </div>

                                    @if($agent->usertype == 'Agent')

                                    <input type="hidden" name="typeoflicense" value="Agent">

                                    @else

                                    <input type="hidden" name="typeoflicense" value="Agency">

                                    @endif

                                </div>

                            </div>

                        </div>



                        <div class="form-tab">

                            <div class="col-md-12">

                                <div class="row">

                                    <div class="col-md-12">

                                        <label class="col-md-3 col-sm-3 col-xs-12 control-label">License # :</label>

                                        <div class="col-md-8">

                                            <input type="text" id="profession_license" class="form-control-insu" name="license" placeholder="License">

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                      

                        <div class="form-tab">



                            <div class="col-md-12">



                                <div class="row">

                                    <div class="col-md-12">

                                        <label class="col-md-3 col-sm-3 col-xs-12 control-label">Issue Date :</label>

                                        <div class="col-md-8">

                                            <input name="effectivedate" placeholder="effectivedate" value="" type="text" id="profession_eff_date" class="form-control-insu effective_date1 opendate" required>

                                        </div>

                                        <div class="col-lg-1 purchase_estimate_date-asteriskprofession_eff_date error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="form-tab">



                        <div class="col-md-12">



                            <div class="row">

                                <div class="col-md-12">

                                    <label class="col-md-3 col-sm-3 col-xs-12 control-label">Expire Date :</label>

                                    <div class="col-md-8">

                                        <input name="duedate" placeholder="Expire Date" value="" type="text" id="profession_due_date1" class="form-control-insu effective_date1 opendate profession_due_dates" required>

                                    </div>

                                    <div class="col-lg-1 purchase_estimate_date-asteriskprofession_due_dates error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                                </div>

                            </div>

                        </div>

                        </div>

                        <div class="form-tab">

                            <div class="col-md-12">

                                <div class="row">

                                    <div class="col-md-12 upload-btn">

                                        <label class="col-md-3 col-sm-3 col-xs-12 control-label">Upload License :</label>

                                        <div class="col-md-8 " style="text-align: left;">

                                            <label class="upload-box" style="background-color: #0f5387; padding: 7px !important; color: #fff; border-radius: 4px; cursor:pointer;">

                                                Browse for file ...

                                                <input name="Licensename" value="" type="file" accept="image/*" id="Licensename" class="form-control-insu">

                                                <img id="preview-images" style="max-width: 150px; margin-top: 10px;">

                                            </label>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                        

                    </div>

                </div>

                <div class="modal-footer">

                    <div class="col-xs-12">

                        <div class="btn-box">

                            <ul>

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

                <li>

                    <button type="button" class="btn btn-default btn_new_cancel" style=" margin-bottom:0;" data-dismiss="modal">Cancel</button>

                </li>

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

                <li>

                    <button type="button" class="btn btn-default btn_new_cancel" style=" margin-bottom:0;" data-dismiss="modal">Cancel</button>

                </li>

            </ul>

            </div>

        </div>



    </div>



</div>



</div>







<div class="modal fade" id="myModalagentlicduedate" role="dialog">



<div class="modal-dialog" style="width:50% !important;">



    <!-- Modal content-->



    <div class="modal-content">



        <div class="modal-header">



        



            <h4 class="modal-title" style="margin-left: 12px;">

            

                Expire Date

                </h4>

            <button type="button" class="close" data-dismiss="modal" style="margin-left: 100px;">&times;</button>

        



        </div>



        <div class="modal-body">



            <div class="row">



            <div class="col-md-12 text-center showagentlicduedate">



            </div>







            </div>







        </div>



        <div class="modal-footer">

            <div class="button-box">

            <ul>

                <li>

                    <button type="button" class="btn btn-default btn_new_cancel" style=" margin-bottom:0;" data-dismiss="modal">Cancel</button>

                </li>

            </ul>

            </div>

        </div>



    </div>



</div>



</div>



<div class="modal fade" id="myModalagentlicfile" role="dialog">



<div class="modal-dialog" style="width:36% !important;">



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

                <li>

                    <button type="button" class="btn btn-default btn_new_cancel" style=" margin-bottom:0;" data-dismiss="modal">Cancel</button>

                </li>

            </ul>

            </div>

        </div>



    </div>



</div>



</div>



<div id="myModalnotesliceditagrement" class="modal fade" role="dialog">

    <div class="modal-dialog" style="max-width: 750px;">

        <form method="post" id="addNotes" action="{{route('updateagreement')}}" class="form-horizontal" enctype="multipart/form-data">

            {{csrf_field()}}

            <input type="hidden" id="agrement_id" name="agrement_id" value="">

            <input type="hidden" id="moduletoredirect_note" name="agent_id" value="{{$agent->id}}">

            <!-- Modal content-->

            <div class="modal-content" style=" padding: 0 !important;">

                <div class="modal-header icon-header">

                    <span class="pull-left col-md-4 modal-heading" style=" ">{{$agent->agent_id}}</span>

                    <h4 class="modal-title col-md-4 modal-heading" style=" ">Edit Agreement</h4>

                    @if($agent->usertype=='Agency')

                    <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{$agent->company_name}}</span>

                    @else

                    <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{$agent->fname}} @if($agent->mname) {{$agent->mname}} @endif {{$agent->lname}}</span>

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

                        <div class="col-md-12  upload-btn"  style="padding-left: 22px;">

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

                <div class="editmodalDescription" style="display: none;padding: 20px;"></div>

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



<div id="myModalnoteslicedit" class="modal fade" role="dialog" style="padding-right: 0 !important;">

    <div class="modal-dialog" style="max-width: 750px;">

        <form method="post" id="addNotes" action="{{route('updatecoversationsheetedit')}}" class="form-horizontal" enctype="multipart/form-data">

            {{csrf_field()}}

            <input type="hidden" id="liceince_id" name="liceince_id" value="">

            <input type="hidden" id="moduletoredirect_note" name="agent_id" value="{{$agent->id}}">

            <!-- Modal content-->

            <div class="modal-content" style="padding: 0 !important;">

                <div class="modal-header icon-header">



                    <span class="pull-left col-md-4 modal-heading" style=" ">{{$agent->agent_id}}</span>

                    <h4 class="modal-title col-md-4 modal-heading" style=" ">Edit Insurance License</h4>

                    @if($agent->usertype=='Agency')

                    <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{$agent->company_name}}</span>

                    @else

                    <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{$agent->fname}} @if($agent->mname) {{$agent->mname}} @endif {{$agent->lname}}</span>

                    @endif

                    <button type="button" class="close close-btn" data-dismiss="modal" id="CloseNoteModal" style="position: absolute;float: right;right: 0;">×</button>

                </div>

                <div class="modal-body" style="width:100%;padding-bottom: 0;">

                    <div style=" margin:0px auto;">

                        <div class="form-tab">

                            <div class="col-md-12">

                                <div class="row">

                                    <div class="col-md-12">

                                        <label class="col-md-3 col-sm-3 col-xs-12 control-label">State :</label>

                                        <div class="col-md-8">

                                            <select name="state" id="lice_state" class="form-control-insu" placeholder="State" style="pointer-events:none; appearance:none;" disabled>

                                            </select>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="form-tab">

                            <div class="col-md-12">

                                <div class="row">

                                    <div class="col-md-12">

                                        <label class="col-md-3 col-sm-3 col-xs-12 control-label">Profession :</label>

                                        <div class="col-md-8">

                                        <select name="profession[]" id="lice_profess" class="form-control-insu select2" multiple disabled>

                                            <option  value="">Select</option>

                                            <option value="Life">Life</option>

                                            <option value="Health">Accident and Sickness</option>

                                            <option value="Property-Casualty">Property & Casualty</option>

                                            <option value="All Three">All Three</option>

                                        </select>



                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                        <!-- Include Select2 JS and CSS -->

                        <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />

                        <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>



                        <script>

                            $(document).ready(function () {

                                // Initialize Select2

                                $('#lice_profess').select2({

                                    placeholder: "Select",

                                });

                            });

                        </script>



                        <div class="form-tab">



                            <div class="col-md-12">



                                <div class="row">



                                    <div class="col-md-12">

                                        <label class="col-md-3 col-sm-3 col-xs-12 control-label">License # :</label>

                                        <div class="col-md-8">

                                            <input type="text" id="Insurance_lic" class="form-control-insu" name="license" placeholder="License" disabled>

                                        </div>

                                    </div>



                                </div>

                            </div>

                        </div>

                      

                        <div class="form-tab">



                            <div class="col-md-12">



                                <div class="row">

                                    <div class="col-md-12">

                                        <label class="col-md-3 col-sm-3 col-xs-12 control-label">Issue Date :</label>

                                        <div class="col-md-8">

                                            <input name="effectivedate" placeholder="effectivedate" value="" type="text" id="lices_eff_date" class="form-control-insu opendate" disabled>

                                        </div>

                                    </div>



                                </div>

                            </div>

                        </div>

                        <div class="form-tab">

                            <div class="col-md-12">

                                <div class="row">

                                    <div class="col-md-12">

                                        <label class="col-md-3 col-sm-3 col-xs-12 control-label">Expire Date :</label>

                                        <div class="col-md-8">

                                            <input name="duedate" placeholder="Expire Date" value="" type="text" id="licen_due_date" class="form-control-insu effective_date1 opendate">

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="form-tab">



                            <div class="col-md-12">

                                

                                <div class="row">

                                    <div class="col-md-12  upload-btn">

                                        <label class="col-md-3 col-sm-3 col-xs-12 control-label">Upload License :</label>

                                        <div class="col-md-8" style="text-align: left;">

                                        <label class="upload-box" style="background-color: #0f5387; padding: 7px !important; color: #fff; border-radius: 4px; cursor: pointer;">

                                            Browse for file ...

                                            <input name="Licensename" type="file" id="Licensenames" accept="image/*" class="form-control-insu">

                                        </label>

                                        <img src="" id="preview-imag" style="height:130px; width:120px;">

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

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



        </form>

    </div>

</div>



<div id="myModalnoteslicedit1" class="modal fade" role="dialog">

    <div class="modal-dialog" style="width:800px;">

        <form method="post" id="addNotes" action="{{route('updatecoversationsheeteditagent')}}" class="form-horizontal" enctype="multipart/form-data">

            {{csrf_field()}}

            <input type="hidden" id="liceince_id1" name="liceince_id" value="">

            <input type="hidden" id="moduletoredirect_note1" name="agent_id" value="{{$agent->id}}">

            <!-- Modal content-->

            <div class="modal-content" style="width:800px; padding: 0 !important;">

                <div class="modal-header icon-header">



                    <span class="pull-left col-md-4 modal-heading" style=" ">{{$agent->agent_id}}</span>

                    <h4 class="modal-title col-md-4 modal-heading" style=" ">Edit Insurance License</h4>

                    @if($agent->usertype=='Agency')

                    <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{$agent->company_name}}</span>

                    @else

                    <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{$agent->fname}} @if($agent->mname) {{$agent->mname}} @endif {{$agent->lname}}</span>

                    @endif

                    <button type="button" class="close" data-dismiss="modal" id="CloseNoteModal" style="position: absolute;float: right;right: 0;">×</button>

                </div>

                <div class="modal-body" style="width:800px;">

                    <div style="max-width:700px; margin:0px auto;">



                        <div class="form-tab">



                            <div class="col-md-12">



                                <div class="row">



                                    <div class="col-md-12">

                                        <label class="col-md-3 col-sm-3 col-xs-12 control-label">State:</label>

                                        <div class="col-md-8">

                                            <select name="state" id="lice_state1" class="form-control-insu" placeholder="State">



                                            </select>

                                        </div>



                                    </div>



                                </div>

                            </div>

                        </div>

                        <div class="form-tab">

                            <div class="col-md-12">

                                <div class="row">

                                    <div class="col-md-12">

                                        <label class="col-md-3 col-sm-3 col-xs-12 control-label"> Profession :</label>

                                        <div class="col-md-8"> <select type="text" class="form-control-insu" id="lice_profess1" name="profession">

                                                <option value="">Select</option>

                                                <option value="Life">Life</option>

                                                <option value="Health">Accident and Sickness</option>

                                                <option value="Life & Health">Life & Accident and Sickness</option>

                                                <option value="All Three">All Three</option>

                                                <option value="Property & Casualty">Property & Casualty</option>

                                            </select>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>



                        <div class="form-tab">



                            <div class="col-md-12">



                                <div class="row">



                                    <div class="col-md-12">

                                        <label class="col-md-3 col-sm-3 col-xs-12 control-label">License # :</label>

                                        <div class="col-md-8">

                                            <input type="text" id="Insurance_lic1" class="form-control-insu" name="license" placeholder="License">

                                        </div>

                                    </div>



                                </div>

                            </div>

                        </div>

                        <div class="form-tab">

                            <div class="col-md-12">

                                <div class="row">

                                    <div class="col-md-12">

                                        <label class="col-md-3 col-sm-3 col-xs-12 control-label">Due Date :</label>

                                        <div class="col-md-8">

                                            <input name="duedate" placeholder="Due Date" value="" type="text" id="licen_due_date1" class="form-control-insu effective_date1">

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>





                        <div class="form-tab-button" style="margin-left:13%">

                            <div class="row">

                                <div class="col-md-3" style="margin-left: 18% !important;">

                                    <input class="btn_new_save" id="recInsert2" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important">

                                </div>

                                <div class="col-md-5" style=" margin-left: -9% !important;">

                                    <a class="btn_new_cancel" data-dismiss="modal" style="padding:0px !important; width:78px !important; height:26px !important;">Cancel</a>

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

                url: "{{ route('agent.addagentproductlice') }}",

                type: "POST",

                data: formData, // Send the serialized form data

                success: function(response) {

                    if(response.data) {

                        alert(response.message);

                        window.location.href = '{{url("Ganesh-Admin/agent/")."/".$agent->id}}/edit?tab=11';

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

   

        /*$('.primary1').click(function () {  //alert(newopt);

        $.ajax({

        type: "post",

                url: "{{route('agent.update',$agent->id)}}",

                dataType: "json",

                data: $('#adminform').serialize(),

                success: function(data){

                $('#alertss').modal('show');

                var vf = $('#text1').val('');

                // $("#adminform").load(" #adminform > *");

                },

                error: function(data){

                $('#alerts').modal('hide');

                $('#alertss1').modal('show');

                }

        });    $('#alerts').modal('hide');

            

        });*/





        $(document).ready(function() {

    $('#profession').select2({

    });

});





$(document).ready(function () {

    $('[data-toggle="popover"]').popover({

        html: true // Allows for HTML content in the popover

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

            url: "{{ route('editcoversationsheet') }}",

            data: {

                id: id

            },

            success: function(data) {

                

                var conversationData = data[0];

                $('#con_day').val(conversationData['day']);

                $('#con_time').val(conversationData['time']);

                $("#type_user_edit_conversation option[value='" + conversationData['type_user'] + "']").prop("selected", true);

                $("#conrelatedname_edit_conversation option[value='" + conversationData['conrelatedname'] + "']").prop("selected", true);

                $('#condescription_edit').val(conversationData['condescription']);

                $('#connotes_edit').val(conversationData['connotes']);

                $('#connotes_id').val(conversationData['id']);

                $('#editemployeeuserid').val(conversationData['employeeuserid']);

                $('#editinsurancecompanyid').val(conversationData['insurancecompanyid']);

                $('#editcustomerid').val(conversationData['customerid']);

                $('#editagentbrokerid').val(conversationData['agentbrokerid']);

                $('#employeeuserid').val(conversationData['employeeuserid']);

                $('#edittype_user_edit_conversation').val(conversationData['type_user']);

                $("#type_user_edit_conversation").trigger('change');

                $('#edit_othername').val(conversationData['othername']);



                var cid = conversationData['agentbrokerid'];

                        var wname = conversationData['withwhom'];

                        var type = "Agent / Agency";



                        $.ajax({

                            type: "POST",

                            data: {

                                _token: '{{ csrf_token() }}', 

                                id: cid,

                                wname: wname,

                                type: type,

                            },

                            url: "{{route('getwithwhomagent')}}",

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



                    $("#employeeuserid option[value='" + conversationData['employeeuserid'] + "']").prop("selected", true);

                }, 1000);



                $('#myModalcustomershseetedit').modal('show');

                

            }

        });

    }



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



                $('#lice_state').html(data['dropdown']);

                $('#liceince_id').val(data['returnValue']['id']);

                $('#Insurance_lic').val(data['returnValue']['license']);

                $('#licen_due_date').val(data['returnValue']['duedate']);

                $('#lices_eff_date').val(data['returnValue']['effectivedate']);

                $("#lice_state option[value='" + data['returnValue']['state'] + "']").prop("selected", true);

                const professionData = data['returnValue']['profession']; // "Life,Health,Property & Casualty"

                    if (professionData) {

                        const selectedProfessions = professionData.split(',');



                        selectedProfessions.forEach(function (profession) {

                            $("#lice_profess option[value='" + profession.trim() + "']").prop("selected", true);

                        });



                        $('#lice_profess').trigger('change');

                    }

                if (data['returnValue']['licensename']) {

                const licensePath = '{{ s3_public_url("storage/Licensepdf") }}/' + data['returnValue']['licensename'];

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



    function getAgent_agreementtinli(id) {

        $.ajaxSetup({

            headers: {

                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

            }

        });

        $.ajax({

            type: "post",

            url: "{{ route('editcoversationsheetinliagreement') }}",

            data: {

                id: id

            },

            success: function(data) {

                $('#agrement_id').val(data['returnValue']['id']);

                $('#edittypeagreement').val(data['returnValue']['type']);

                /* $('#editagreement_documents').html(data['returnValue']['agreement_documents']); */



                

                if (data['returnValue']['agreement_documents']) {

                    const licensePath = '{{ s3_public_url("storage/agreement_documents") }}/' + data['returnValue']['agreement_documents'];

                    $('#preview-imags').attr('src', licensePath).show();

                } else {

                    $('#preview-imags').hide();

                }



                let type = data['returnValue']['type'];

                let name = data['returnValue']['agreement_name'];



                    $.ajax({

                        url: "{{ route('get.agreement.name') }}",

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

                    url: '{!! URL::to("getaggdata") !!}', // Laravel route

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



    $('#agreement_document').on('change', function () {

    const file = this.files[0];

    if (file) {

        const reader = new FileReader();

        reader.onload = function (e) {

            $('#preview-imags').attr('src', e.target.result).show();

        };

        reader.readAsDataURL(file);

    } else {

        $('#preview-imags').hide();

    }

});



    function getConvrsationsheetinliagent(id) {

        $.ajaxSetup({

            headers: {

                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

            }

        });

        $.ajax({

            type: "post",

            url: "{{ route('editcoversationsheetinliagent') }}",

            data: {

                id: id

            },

            success: function(data) {



                $('#lice_state1').html(data['dropdown']);

                $('#liceince_id1').val(data['returnValue']['id']);

                $('#Insurance_lic1').val(data['returnValue']['license']);

                $('#licen_due_date1').val(data['returnValue']['duedate']);

                $('#lices_eff_date1').val(data['returnValue']['effectivedate']);

                $("#lice_state1 option[value='" + data['returnValue']['state'] + "']").prop("selected", true);

                $("#lice_profess1 option[value='" + data['returnValue']['profession'] + "']").prop("selected", true);

                $('#myModalnoteslicedit1').modal('show');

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

            success: function(data) {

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

               

                    /* var cid = data['noteagentbrokerid'];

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

                                $('#noteaddwithwhoms_edit2').find("option:not([value=''],[value='Other'])").remove();



                               // Toggle the other name field based on dropdown value

                                if ($('#noteaddwithwhoms_edit2').val() === 'Other') {

                                    $('#noteothername_edit2').show(); 

                                } else {

                                    $('#noteothername_edit2').hide(); 

                                }



                                data.withwhoms.forEach(function (item) {

                                    var fullName = [item.nametype, item.fname, item.mname, item.lname]

                                        .filter(Boolean) 

                                        .join(" "); 



                                    if (fullName) {

                                        var isSelected = (fullName == wname) ? 'selected' : '';

                                        $('#noteaddwithwhoms_edi2t').append(

                                            `<option value="${fullName}" ${isSelected}>${fullName}</option>`

                                        );

                                    }

                                });



                                if (!$('#noteaddwithwhoms_edit2').val()) {

                                    $('#noteaddwithwhoms_edit2').val(wname);

                                }

                                // Re-check dropdown value and toggle visibility

                                if ($('#noteaddwithwhoms_edit2').val() === 'Other') {

                                    $('#noteothername_edit2').show();

                                } else {

                                    $('#noteothername_edit2').hide();

                                }

                            },

                            error: function (xhr, status, error) {

                                console.error("Error fetching data:", error);

                            }

                        }); */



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

                condescription: {

                    required: true

                }

            },

            messages: {

                conrelatedname: {

                    required: "This field is required."

                },

                condescription: {

                    required: "This field is required."

                }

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

    $('#noteaddwithwhoms_edit1').on('change', function () {

        if ($(this).val() === 'Other') {

            $('#noteothername_edit1').show();

        } else {

            $('#noteothername_edit1').hide();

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

        dom: 'Bfrtlip',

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

        buttons: [{

                extend: 'copyHtml5',

                text: '<img src="{{ s3_public_url('admincss/img/icon_copy.png')}}">',

                titleAttr: 'Copy',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend: 'excelHtml5',

                text: '<img src="{{s3_public_url('admincss/img/icon_xlsx.png')}}">',

                titleAttr: 'Excel',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend: 'csvHtml5',

                text: '<img src="{{s3_public_url('admincss/img/icon_csv.png')}}">',

                titleAttr: 'CSV',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend: 'pdfHtml5',

                text: '<img src="{{ s3_public_url('admincss/img/icon_pdf.png')}}">',

                titleAttr: 'PDF',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend: 'print',

                text: '<img src="{{s3_public_url('admincss/img/icon_print.png')}}">',

                titleAttr: 'Print',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            }

        ],









    });



       var Conversationtable = $('#Conversationtable').DataTable({

           

          dom: 'frtlip',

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

        buttons: [{

                extend: 'copyHtml5',

                text: '<img src="{{ s3_public_url('admincss/img/icon_copy.png')}}">',

                titleAttr: 'Copy',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend: 'excelHtml5',

                text: '<img src="{{ s3_public_url('admincss/img/icon_xlsx.png')}}">',

                titleAttr: 'Excel',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend: 'csvHtml5',

                text: '<img src="{{ s3_public_url('admincss/img/icon_csv.png')}}">',

                titleAttr: 'CSV',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend: 'pdfHtml5',

                text: '<img src="{{s3_public_url('admincss/img/icon_pdf.png')}}">',

                titleAttr: 'PDF',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend: 'print',

                text: '<img src="{{ s3_public_url('admincss/img/icon_print.png')}}">',

                titleAttr: 'Print',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            }

        ],

   });

    var table18category = $('#EendODataTableline1').DataTable({

        dom: 'frtlip',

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

        buttons: [{

                extend: 'copyHtml5',

                text: '<img src="{{ s3_public_url('admincss/img/icon_copy.png')}}">',

                titleAttr: 'Copy',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend: 'excelHtml5',

                text: '<img src="{{ s3_public_url('admincss/img/icon_xlsx.png')}}">',

                titleAttr: 'Excel',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend: 'csvHtml5',

                text: '<img src="{{ s3_public_url('admincss/img/icon_csv.png')}}">',

                titleAttr: 'CSV',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend: 'pdfHtml5',

                text: '<img src="{{s3_public_url('admincss/img/icon_pdf.png')}}">',

                titleAttr: 'PDF',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend: 'print',

                text: '<img src="{{ s3_public_url('admincss/img/icon_print.png')}}">',

                titleAttr: 'Print',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            }

        ],



    }); 

    var table10category = $('#NotesDataTableline1').DataTable({

        dom: 'frtlip',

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

        buttons: [{

                extend: 'copyHtml5',

                text: '<img src="{{ s3_public_url('admincss/img/icon_copy.png')}}">',

                titleAttr: 'Copy',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend: 'excelHtml5',

                text: '<img src="{{ s3_public_url('admincss/img/icon_xlsx.png')}}">',

                titleAttr: 'Excel',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend: 'csvHtml5',

                text: '<img src="{{s3_public_url('admincss/img/icon_csv.png')}}">',

                titleAttr: 'CSV',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend: 'pdfHtml5',

                text: '<img src="{{s3_public_url('admincss/img/icon_pdf.png')}}">',

                titleAttr: 'PDF',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend: 'print',

                text: '<img src="{{s3_public_url('admincss/img/icon_print.png')}}">',

                titleAttr: 'Print',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            }

        ],



    }); 



    var table10category = $('#agreementtable').DataTable({

        dom: 'Bfrtlip',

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

        buttons: [{

                extend: 'copyHtml5',

                text: '<img src="{{ s3_public_url('admincss/img/icon_copy.png')}}">',

                titleAttr: 'Copy',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend: 'excelHtml5',

                text: '<img src="{{ s3_public_url('admincss/img/icon_xlsx.png')}}">',

                titleAttr: 'Excel',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend: 'csvHtml5',

                text: '<img src="{{ s3_public_url('admincss/img/icon_csv.png')}}">',

                titleAttr: 'CSV',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend: 'pdfHtml5',

                text: '<img src="{{ s3_public_url('admincss/img/icon_pdf.png')}}">',

                titleAttr: 'PDF',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend: 'print',

                text: '<img src="{{ s3_public_url('admincss/img/icon_print.png')}}">',

                titleAttr: 'Print',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            }

        ],



    }); 



    var table2 = $('#historyDataTable').DataTable({  

        dom: 'frtlip', // Removed 'B' from 'Bfrtlip'

        "columnDefs": [

            {

                "searchable": false,

                "orderable": false,

                "targets": 0 // First column will be used for row index

            }

        ],

        "order": [[1, 'asc']] // Make sure you're not sorting by the index column

    });



    // Auto-numbering for index column

    table2.on('order.dt search.dt', function () {

        table2.column(0, { search: 'applied', order: 'applied' }).nodes().each(function (cell, i) {

            cell.innerHTML = i + 1;

        });

    }).draw();



     Conversationtable.on('order.dt search.dt', function () {

        Conversationtable.column(0, { search: 'applied', order: 'applied' }).nodes().each(function (cell, i) {

            cell.innerHTML = i + 1;

        });

    }).draw();



    



   var table = $('#policyDataTable').DataTable({

           

           dom: 'frtlip', // Removed 'B' from 'Bfrtlip'

           "columnDefs": [{

               "searchable": true,

               "orderable": true,

               "targets": 0

           }],

           "order": [[1, 'asc']] 

   });



   // Auto-numbering for index column

    table.on('order.dt search.dt', function () {

        table.column(0, { search: 'applied', order: 'applied' }).nodes().each(function (cell, i) {

            cell.innerHTML = i + 1;

        });

    }).draw();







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


    var room = 2; // Ensure `room` is defined globally

    function education_fields() {

        room++;

        const objTo = document.getElementById('education_fields');

        const divtest = document.createElement("div");

        const rdiv = 'removeclass' + room;



        divtest.setAttribute('class', 'form-group ' + rdiv);

        divtest.innerHTML = `

            <div class='share_tabs' style='margin-top: 6px;'>

                <label class='control-label col-md-3 text-right' style='width: 23%!important;padding-top: 0px !important;'><strong>Type of License:</strong></label>

                <div class='col-md-1' style='margin-top: 0px;width: 206px;padding-right: 0;'>

                    <select name='agent[${room}][position]' class='form-control-insu agent_position_select' required>

                        <option value=''>Select</option>

                        <option value='Life'>Life</option>

                        <option value='Health'>Health</option>

                        <option value='Property & Casualty'>Property & Casualty</option>

                        <option value='All Three'>All Three</option>

                    </select>

                </div>

                <div class='col-md-1 pr-0' style='margin-top: 0px;width: 73px;padding-right: 0;'>

                    <select name='agent[${room}][agentstate]' class='form-control agent_position_select' required>

                        <option value=''>Select</option>

                        ${phpStatesOptions()}

                    </select>

                </div>

                <div class='col-md-1' style='margin-top: 0px;width: 107px;padding-right: 0;'>

                    <input type='text' class='form-control' name='agent[${room}][licensenumber]' placeholder='License #'>

                </div>

                <div class='col-md-1' style='margin-top: 0px;width: 116px;padding-right: 0;'>

                    <input type='text' class='form-control showexplinceid1' name='agent[${room}][efflicensedate]' id="add[${room}]eff" placeholder='EFF license date'>

                </div>

                <div class='col-md-1' style='margin-top: 0px;width: 112px;padding-right: 0;'>

                    <input type='text' class='form-control showexplinceid1' name='agent[${room}][explicensedate]' id="add[${room}]exp" placeholder='Exp license date'>

                </div>

                <div class='col-md-2' style='margin-top: 8px;width: 259px;margin-left: 191px; '>

                    <input type='file' class='form-control' style="padding: 4px !important;" name='agent[${room}][agentfile]'>

                </div>

                <div class='col-md-1' style='margin-top:8px;margin-left: 16px;'>

                    <button class='btn btn-danger' type='button' onclick="remove_education_fields('${rdiv}')" style='color: white;width: 34px; height: 34px;'>

                        <i class='fa fa-minus' style="margin-left: -5px;"></i>

                    </button>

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

        autoclose: true

        //startDate: new Date() // <-- THIS WORKS

    });



    $(".showexplinceid1").datepicker({

        format: 'mm/dd/yyyy',

        todayHighlight: true,

        autoclose: true

        //startDate: new Date() // <-- THIS WORKS

    });

</script>

<script type="text/javascript">



    function checkasterisk(value) {

                if (value == "typename1" || value == "fname1" || value == "lname1") {

                var typename1 = $('#typename1').val();

                var fname1 = $('#fname1').val();

                var lname1 = $('#lname1').val();

                if (typename1.length > 0 && fname1.length > 0 && lname1.length > 0) {

                    $('.business_no-asterisk').hide();

                } else {

                    $('.business_no-asterisk').show();

                }

            }else if (value == "city" || value == "statenew" || value == "zip") {

                var city = $('#city').val();

                var statenew = $('#statenew').val();

                var zip = $('#zip').val();

                if (city.length > 0 && statenew.length > 0 && zip.length > 0) {

                    $('.businesasterisk').hide();

                } else {

                    $('.businesasterisk').show();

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

                    $('.businessasterisk').hide();

                } else {

                    $('.businessasterisk').show();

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

             $('#statenew').on('change', function() {

                checkasterisk('statenew');

            });  

             $('#zip').on('input', function() {

                checkasterisk('zip');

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



    $('.related').change(function(e) { 

        $('.purchase_estimate_date-asteriskrelated').hide();

    });

    $('#agreement_name').change(function(e) {

        $('.purchase_estimate_date-asteriskagreement_name').hide();

    });

    $('#typeagreement').change(function(e) { 

        $('.purchase_estimate_date-asterisktypeagreement').hide();

    });

    $('#image').change(function(e) {

        $('.purchase_estimate_date-asteriskimage').hide();

    });

    $('#profession_state1').change(function(e) {

        $('.purchase_estimate_date-asteriskprofession_state1').hide(); 

    });

    $('.professionss').on('change', function() {

        $('.purchase_estimate_date-asteriskprofession').hide();

    });

    $('#agentlince_country').change(function(e) {

        $('.purchase_estimate_date-asteriskagentlince_country').hide();

    });

    $('.profession_due_dates').change(function(e) {

        $('.purchase_estimate_date-asteriskprofession_due_dates').hide();

    });

    $('#profession_eff_date').change(function(e) {

        $('.purchase_estimate_date-asteriskprofession_eff_date').hide();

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

    $('#fax').keyup(function(e) {

        $('.purchase_estimate_date-asteriskfax').hide();

    });

    $('#email').keyup(function(e) {

        $('.purchase_estimate_date-asteriskemail').hide();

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



    $('#typeofinsurance').change(function(e) {

        $('.purchase_estimate_date-asterisktypeofinsurance').hide();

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



    $('.commission_insurance').change(function(e) {

        $('.purchase_estimate_date-asteriskcommission_insurance_company').hide();

    });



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

                    url: "{{ route('agent.addagentInsCommissionInfo') }}",

                    type: "post",

                    data: {

                        commission_insurance_company: commission_insurance_company,

                        commission_type_of_billing: commission_type_of_billing,

                        ins_commission_rate: ins_commission_rate,

                        commission_note: commission_note,

                        commission_state: commission_state,

                        agreement_license: agreement_license,

                        agreement_state: agreement_state,

                        id: ins_id,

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

                                window.location.href = '{{url("Ganesh-Admin/agent/")."/".$agent->id}}/edit?tab=12';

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

</script>





    <script>



        function FillBilling(f)



        {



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

        

         document.getElementById('effective_date').addEventListener('input', function (e) {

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



        function editCommission(id) {

    $.ajaxSetup({

        headers: {

            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

        }

    });



    $.ajax({

        type: 'POST',

        url: '{{ route("editAgeCommissionInfo") }}',

        data: { id: id },

        success: function (data) {

             let licenseId = data[0]['agreement_license'];

            let agentId = {{ $agent->id }};

            

            // Populate fields

            $('#editcommission_note').val(data[0]['commission_note']);

            $('#editcommission_state').val(data[0]['statename'].split(',')).trigger('change');

            $('#editagreement_license').val(data[0]['agreement_license']).trigger('change.select2');

            $('#editagreement_state').val(data[0]['agreement_state']).trigger('change.select2');

            $('#edit_commission_insurance_company123').val(data[0]['commission_insurance_company']).trigger('change');

            $('#bisineidget').val(data[0]['id']);

            $('#compnydata').val(data[0]['commission_insurance_company']);

           



            $.ajax({

                url: "{{ route('get.agreementstates') }}",

                type: 'POST',

                data: {

                    licenseId: licenseId,

                    agentId: agentId,

                    _token: '{{ csrf_token() }}'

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

            url: "{{ route('agent.getcompanyselectsate') }}",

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

                    var states = data[0]['statename'].split(',').map(item => item.trim());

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



    

        document.getElementById('image').addEventListener('change', function (event) {

    const fileInput = event.target;

    const previewImage = document.getElementById('imagePreview');



    // Ensure a file is selected

    if (fileInput.files && fileInput.files[0]) {

        const file = fileInput.files[0];



        // Check if the file is an image

        if (file.type.startsWith('image/')) {

            const reader = new FileReader();



            // When the file is loaded, set it as the src of the preview image

            reader.onload = function (e) {

                previewImage.src = e.target.result;

                previewImage.style.display = 'block'; // Make the preview visible

            };



            reader.readAsDataURL(file); // Read the file as a data URL

        } else {

            alert('Please select a valid image file.');

            fileInput.value = ''; // Reset the input

            previewImage.style.display = 'none';

        }

    } else {

        previewImage.style.display = 'none';

    }

});



    </script>

    <script>

        document.getElementById('profession_eff_date').addEventListener('input', function (e) {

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

            document.getElementById('policy_start_date').addEventListener('input', function (e) {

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

            document.getElementById('policy_end_date').addEventListener('input', function (e) {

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

             document.getElementById('edit_policy_start_date').addEventListener('input', function (e) {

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

              document.getElementById('edit_policy_end_date').addEventListener('input', function (e) {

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



            document.getElementById('profession_due_date1').addEventListener('input', function (e) {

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



        document.getElementById('lices_eff_date').addEventListener('input', function (e) {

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



        document.getElementById('licen_due_date').addEventListener('input', function (e) {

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

    $('#physical_county').on('change', function () {

        var selectedCounty = $(this).val();



        if (selectedCounty) {

            $.ajax({

                url: "{{ route('get.county.code') }}",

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



    

</script>



<script>

     $(document).ready(function () {

            $('select#adminstatus').change(function () {

                var selectedCountry = $(this).children("option:selected").val();



                var color = $("option:selected", this).attr("class");

                // alert(color);

                $("#adminstatus").attr("class", "form-control " + color);

            });

        });

</script>



<script>

    $(document).ready(function () {

        $('#adminstatuss').on('change', function () {

            var selectedOption = $(this).find(':selected'); // Find selected option

            var color = selectedOption.attr("class"); // Get the selected option's class

            

            // Reset the class with form-control and add the new color class

            $(this).attr("class", "form-control fsc-input " + color);

        });

    });

</script>



<script>

    document.getElementById('Licensename').addEventListener('change', function(event) {

        const file = event.target.files[0];

        const previewImage = document.getElementById('preview-images');

        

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

    function deleteCertificate(agentId, certType) {

        if (confirm('Are you sure you want to delete this certificate?')) {

      

        fetch("{{ route('admin.deleteProfileCertis', ':agent') }}".replace(':agent', agentId)), 

{

            method: 'POST',

            headers: {

                'X-CSRF-TOKEN': '{{ csrf_token() }}',

                'Content-Type': 'application/json'

            },

            body: JSON.stringify({ certificate: certType })

        })

        .then(response => response.json())

            .then(data => {

                if (data.success) {

                    alert('Certificate deleted successfully');

                    window.location.href = data.redirect_url; 

                } else {

                    alert('Failed to delete certificate');

                }

            })

            .catch(error => {

                console.error('Error:', error);

                alert('An error occurred while deleting the certificate.');

            });

    }

    }



    

</script>

<!-- <script>

    $(document).ready(function () {

    // Initialize Popover for both state and rate

    $('[data-toggle="popover"]').popover({

        trigger: 'hover', // Popover will show on hover

        html: true,

        placement: 'top'

    });



    // Prevent the popover from closing immediately on mouseout

    $('[data-toggle="popover"]').on('mouseenter', function () {

        $(this).popover('show');

    }).on('mouseleave', function () {

        var _this = this;

        setTimeout(function () {

            if (!$('.popover:hover').length) {

                $(_this).popover('hide');

            }

        }, 300);

    });

});



</script> -->

<script type="text/javascript">

        $(document).ready(function() {

            var table = $('#CommissionDataTable').DataTable({

                dom: 'Bfrtlip',

                "columnDefs": [{

                    "searchable": true,

                    "orderable": true,

                    "targets": 0

                }],

                buttons: [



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

        });

</script>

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

<style type="text/css">

    .new_company_name p {

        display: block;

        font-size: 15px;

        color: #075387;

        font-weight: normal;

        margin: 0;

        font-style: normal !important;

    }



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

</style>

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

                url: "{{ route('get.agreement.states') }}",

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

    $('#profession_state1').on('change', function () {

        let licenseId = $('#profession_state1').val();

        let agentid = {{ $agent->id }};

        

        if (licenseId) {

            $.ajax({

                url: "{{ route('get.agreement.states') }}",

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

                url: "{{ route('get.agreement.name') }}",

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

                url: "{{ route('get.agreement.typeproduct') }}",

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

            url: "{{ route('get.agreement.typeproduct') }}",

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



    if (!sessionStorage.getItem('licenseAlertShownnn')) {

        $('#licenseModal').modal('show');



        $('#redirectBtn').on('click', function() {

            // Set flag so alert won't show again

            sessionStorage.setItem('licenseAlertShownnn', 'true');



            $('#licenseModal').modal('hide');



            // Redirect after hiding modal

            window.location.href = "/live/Ganesh-Admin/agent/{{$agent->id}}/edit?tab=6&active=2";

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



    if (!sessionStorage.getItem('productAlertShownnn')) {

        $('#productModal').modal('show');



        $('#redirecproBtn').on('click', function() {

            // Set flag so alert won't show again

            sessionStorage.setItem('productAlertShownnn', 'true');



            $('#productModal').modal('hide');



            // Redirect after hiding modal

            window.location.href = "/live/Ganesh-Admin/agent/{{$agent->id}}/edit?tab=11";

        });

    }

});

</script>

<?php endif; ?>



<script>

    $('#agreement_license').on('change', function () {

        let licenseId = $(this).val();

        let agentId = {{ $agent->id }};

        if (licenseId) {

            $.ajax({

                url: "{{ route('get.agreementstates') }}", 

                type: 'POST',

                data: {

                    licenseId: licenseId,

                    agentId: agentId,

                    _token: '{{ csrf_token() }}'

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

        let licenseId = $(this).val();

        let agentId = {{ $agent->id }};

        if (licenseId) {

            $.ajax({

                url: "{{ route('get.agreementstates') }}", 

                type: 'POST',

                data: {

                    licenseId: licenseId,

                    agentId: agentId,

                    _token: '{{ csrf_token() }}'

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

        function toggleBusinessLicenseSections() {

            var selected = $('#type_form3').val();

            if (selected === 'City') {

                $('.business_licenses3').show();

                $('.business_licenses').hide();

                $('.business_licenses2').hide();

            } else if (selected === 'County') {

                $('.business_licenses').show();

                $('.business_licenses2').show();

                $('.business_licenses3').hide();

            } else {

                // default state for "Select"

                $('.business_licenses').hide();

                $('.business_licenses2').hide();

                $('.business_licenses3').hide();

            }

        }



        // Run on page load

        toggleBusinessLicenseSections();



        // Run on change

        $('#type_form3').on('change', function() {

            toggleBusinessLicenseSections();

        });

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

        var baseUrl = '{{ s3_public_url('agentfile') }}';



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



</script>

<script>

$(document).ready(function () {      

    $('#agreement_name').on('change', function () {



    var formname = $('#agreement_name').val();



    $.ajax({

         url: '{!! URL::to("getaggdata") !!}', // Laravel route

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

         url: '{!! URL::to("getaggdata") !!}', // Laravel route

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

        url: '{{ route("sendEmail") }}', // Replace with your email sending route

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





function editAgent(id) {

    $.ajaxSetup({

        headers: {

            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

        }

    });



    $.ajax({

        type: 'POST',

        url: '{{ route("editAgenteeInfo") }}',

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



                var types = data.returnValue.usertype;

                if(types == 'Agent'){

                    $('#editeducation_fields').show();

                } else {

                    $('#editeducation_fields').hide();

                }





            $('#editeducation_fields').html(''); // Clear existing fields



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

        fileLink = `<a href="{{ s3_public_url('agentfile') }}/${licenseData.agentfile}" target="_blank" style="margin-left:10px; display:inline-block;">View</a>`;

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

        <div class='share_tabs' style='margin-top: 6px;'>

                <label class='control-label col-md-3 text-right' style='width: 21%!important;padding-top: 0px !important;'><strong>Type of License:</strong></label>

            <div class='col-md-1' style='margin-top: 0px;width: 206px;padding-right: 0;'>

                <select name='agent[${editRoom}][position]' class='form-control-insu agent_position_select' required>${options}</select>

            </div>

            <div class='col-md-1 pr-0' style='margin-top: 0px;width: 73px;padding-right: 0;'>

                <select name='agent[${editRoom}][agentstate]' class='form-control agent_position_select' required>${stateOptions}</select>

            </div>

            <div class='col-md-1' style='margin-top: 0px;width: 107px;padding-right: 0;'>

                <input type='text' class='form-control' name='agent[${editRoom}][licensenumber]' value='${licenseData.license || ''}' placeholder='License #'>

            </div>

            <div class='col-md-1' style='margin-top: 0px;width: 116px;padding-right: 0;'>

                <input type='text' class='form-control showexplinceid1' name='agent[${editRoom}][efflicensedate]' id='agent[${editRoom}][efflicensedate]' value='${licenseData.effectivedate || ''}' placeholder='EFF license date'>

            </div>

            <div class='col-md-1' style='margin-top: 0px;width: 112px;padding-right: 0;'>

                <input type='text' class='form-control showexplinceid1' name='agent[${editRoom}][explicensedate]' id='agent[${editRoom}][explicensedate]' value='${licenseData.duedate || ''}' placeholder='Exp license date'>

            </div>

            <div class='col-md-2' style='margin-top: 8px;width: 259px;     margin-left: 169px;' >

            <input type='file' class='form-control' name='agent[${editRoom}][agentfile]' value='${licenseData.agentfile || ''}'>

            </div>

            ${fileLink}

             ${currentIndex === licenseCount ? `

                <div class='col-md-1' style='margin-top:8px;padding: 0;margin-left:33px;'>

                    <button class="btn btn-success addbtn" type="button" onclick="editeducation_fields(this);" style="color: white;margin-top: 2px;width: 34px; height: 34px;"> <i class="fa fa-plus"></i> </button>

                </div>` : ''}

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

        <div class='share_tabs removeclass${editRoom}'style='margin-top: 6px;'>

            <div class=''>

                <label class='control-label col-md-3 text-right' style='width: 21%!important;padding-top: 0px !important;'><strong>Type of License:</strong></label>

            </div>

            <div class='col-md-1' style='margin-top: 0px;width: 206px;padding-right: 0;'>

                <select name='agent[${editRoom}][position]' class='form-control-insu agent_position_select' required>${options}</select>

            </div>

            <div class='col-md-1 pr-0' style='margin-top: 0px;width: 73px;padding-right: 0;'>

                <select name='agent[${editRoom}][agentstate]' class='form-control agent_position_select' required>${stateOptions}</select>

            </div>

            <div class='col-md-1' style="margin-top: 0px;width: 107px;padding-right: 0;">

                <input type='text' class='form-control' name='agent[${editRoom}][licensenumber]' placeholder='License #'>

            </div>

            <div class='col-md-1' style='margin-top: 0px;width: 116px;padding-right: 0;'>

                <input type='text' class='form-control showexplinceid1' name='agent[${editRoom}][efflicensedate]' id="edit${editRoom}eff" placeholder='EFF license date'>

            </div>

            <div class='col-md-1' style='margin-top: 0px;width: 112px;padding-right: 0;'>

                <input type='text' class='form-control showexplinceid1' name='agent[${editRoom}][explicensedate]' id="edit${editRoom}exp" placeholder='Exp license date'>

            </div>

            <div class='col-md-2' style='margin-top: 8px;width: 259px;margin-left: 191px;'>

                <input type='file' class='form-control' name='agent[${editRoom}][agentfile]'>

            </div>

             <div class='col-md-1' style='margin-top:8px;padding: 0;margin-left:33px;'>

                <button class='btn btn-danger' type='button' onclick="remove_education_fields('${rdiv}')" style='color: white;width: 34px; height: 34px;'>

                    <i class='fa fa-minus' style="margin-left: -5px;"></i>

                </button>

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

        url: "{{ route('editeandoinsedit') }}", // Laravel route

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

        url: '{!!URL::to('getclient')!!}',

        data: {

            id: id,

        },

        success: function(response) {

            console.log(response.clientid); 

            if (response.clientid) {

            $('.accoutingLink').show();

                var thru = '{{ urlencode("Financial Service Center") }}';



                var newLink = 'https://v21accounting.com/admin/login?file=' 

                              + response.clientid 

                              + '&thru=' + thru;



                // Update the href attribute

                $('#accoutingLink').attr('href', newLink).show();

            } else {

                $('.accoutingLink').hide();

                // Hide or disable the link if no match found

                $('#accoutingLink').attr('href', '#').hide();

            }

        }

    });

});



$(document).ready(function() {    

    var id = $('#clientid').val();

    $.ajax({

        type: 'get',

        url: '{!!URL::to('getclient')!!}',

        data: {

            id: id,

        },

        success: function(response) {

            console.log(response.clientid); 

            if (response.clientid) {

            $('.accoutingLink').show();

                var thru = '{{ urlencode("Financial Service Center") }}';



                var newLink = 'https://v21accounting.com/admin/login?file=' 

                              + response.clientid 

                              + '&thru=' + thru;



                // Update the href attribute

                $('#accoutingLink').attr('href', newLink).show();

            } else {

                $('.accoutingLink').hide();

                $('#accoutingLink').attr('href', '#').hide();

            }

        }

    });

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

@endsection()