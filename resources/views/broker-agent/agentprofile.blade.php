@extends('broker-agent.brokerlayouts.app')

@section('main-content')



<style type="text/css">



/* div#ConversationDataTableagentright_wrapper div#ConversationDataTableagentright_filter label {

    font-weight: normal;

    white-space: nowrap;

    text-align: left;

    margin-left: -290px;

} */



#ContactDataTable_wrapper > .dt-buttons {

    margin-right: 113px;

}



.dt-buttons {

    margin-bottom: -26px;

}



#NotesDataTable_wrapper div.dataTables_info {

    padding-top: 0px;

    margin-right: 300px;

    white-space: nowrap;

}



#exampleletter_info {

    padding-top: 0px;

    margin-left: 439px;

    margin-bottom: 0 !important;

}



div.dataTables_wrapper div.dataTables_paginate {

    margin: 0px;

    white-space: nowrap;

    text-align: right;

    margin-top: 10px;

}



div.dataTables_wrapper div.dataTables_filter label{display: flex; align-items: center;}





i.fa.fa-eye {

    color: #1b34b1 !important;

    border: 1px solid #1b34b1 !important;

    height: 27px;

    width: 27px;

    display: inline-flex;         /* make the icon behave like a flex container */

    justify-content: center;     /* horizontal centering */

    align-items: center;         /* vertical centering */

    border-radius: 3px;

    cursor: pointer;

    font-size: 14px;             /* adjust as needed */

    line-height: 1;

    padding: 0;

    box-sizing: border-box;

    transition: all 0.2s;

}

.btn-action > i {

    border: 1px solid;

    padding: 3px 5px;

    border-radius: 5px;

    height: 27px;

    width: 27px;

    display: flex

;

    align-items: center;

    justify-content: center;

}

.btn-action i {

    font-size: 16px;

    color: #337ab7;

}

.fa {

    display: inline-block;

    font: normal normal normal 14px / 1 FontAwesome;

    font-size: inherit;

    text-rendering: auto;

    -webkit-font-smoothing: antialiased;

    -moz-osx-font-smoothing: grayscale;

}

a.eye-btn i,

button.eye-btn i {

    font-size: 14px; /* Adjust as needed */

    line-height: 1;

}

a i.fa.fa-eye:hover, button i.fa.fa-eye:hover {

    background: #1b34b1 !important;

    color: #fff !important;

}

a i.fa.fa-edit, button i.fa.fa-edit {

    color: #3db0e1 !important;

    border: 2px solid #3db0e1 !important;

    height: 27px;

    width: 27px;

    line-height: 1.4;

    transition: all 0.2s;

    border-radius: 3px;

    display: flex

;

    justify-content: center;

    align-items: center;

    cursor: pointer;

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



a i.fa.fa-trash, button i.fa.fa-trash {

    color: #d00b0b !important;

    border: 1px solid #d00b0b !important;

    height: 27px;

    width: 27px;

    line-height: 1.4;

    transition: all 0.2s;

    border-radius: 3px;

    display: flex

;

    justify-content: center;

    align-items: center;

    cursor: pointer;

}

td .btn-delete > i {

    border: 1px solid #da0206;

    color: #da0206;

    height: 27px;

    width: 27px;

    line-height: 1.4;

    transition: all 0.2s;

    border-radius: 3px;

    text-align: center;

    margin: 0;

    background: none;

}



.btn-delete {

    background: #fffefe;

}





td .btn-view-edit, td .view-btn, td .btn-delete {

    /* background: none !important; */

    display: inline-block;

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
/* 
    #ConversationDataTable_filter {

        margin-top: 10px;

    } */

    #ConversationDataTable_wrapper > .dt-buttons {

        margin-right: 0px;

        margin-top: 10px;

    }

    input[type="checkbox"], input[type="radio"] {

        margin: 0px 0 0;

        margin-top: 1px\9;

        line-height: normal;

    }

    input[type="checkbox"], input[type="radio"] {

        width: 20px;

        height: 20px;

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
    width: 98px;
    float: right;
    margin-bottom: 0;
    margin-right: 4px !important;
    margin-top: -33px;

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

    .dt-buttons {margin-bottom: 10px;}

    .add-btns {

        float: right;

        width: auto;

        margin-bottom: -35px !important;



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

        margin: 10px 0px 10px auto !important;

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

/* 

    #ConversationDataTableagent_wrapper #ConversationDataTableagent_filter,

    #ConversationDataTableagentright_wrapper #ConversationDataTableagentright_filter {

        float: none;

    } */





    .table-responsive {

        width: 100%;

    }



    #ConversationDataTableagent_wrapper .dt-buttons,

    #ConversationDataTableagentright_wrapper .dt-buttons {

        margin-right: 0;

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

        margin-bottom: 0px;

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


    .formation-box label:has(> input[type="file"]) {color: #fff !important;}



    @media (max-width:1250px) {

        #exTab2 > ul#myTab > li {width: calc(20% - 6px);}

        .continfo_tabs_main .table-responsive {overflow-x: hidden;}

        .continfo_tabs_main .table-responsive .table {display: block; overflow-x: auto;}

    }



    @media (max-width: 1199px) {

        .nav-tabs>li {width: 190px;float: none;}

        .agent-checkbox {padding-right: 0;position: unset !important;margin-bottom: 10px;}

        .table-responsive {overflow-x: hidden;}

        .table-responsive .table {overflow-x: auto;}

        .dataTables_length, .dataTables_info {width: 50% !important;display: inline-block;margin: 0 !important;}

        div.dataTables_wrapper div.dataTables_paginate {width: 100%;}

        div.dataTables_wrapper div.dataTables_paginate ul.pagination {width: auto;}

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





        .dt-buttons {

            margin-right: 0;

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

        /* .dataTables_length{text-align: left !important;} */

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

</style>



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



    .btn-delete {

    background: #ffffff;

}



.dataTables_wrapper .dataTables_filter {

    float: left;

    margin-left: 0px;

    text-align: right;

}



.dataTables_filter {

    width: 100%;

}



div.dataTables_wrapper div.dataTables_info {

    padding-top: 0px;

    margin-left: 79px;

    white-space: nowrap;

}



.add-btn {

        float: right;
        margin-bottom: -32px;

        position: relative;

        z-index: 1;

    }

    table#policyDataTable, table#appointmenttable, table#trainingtable {
    margin-top: 0px !important;
}
.table-responsive {
    min-width: unset;
    overflow-x: auto !important;
    overflow-y: hidden;
}
.close-btn {
    top: 17px !important;
}

    

</style>



		<div class="main">

            <section class="content-header  dashbaordheader">

                <h1>Admin Profile</h1>

            </section>

			<!-- MAIN CONTENT -->

			<div class="main-content">

				<div class="container-fluid">

					<div class="panel">

                        @if(session('success'))

						<div class="alert alert-success">

							{{ session('success') }}

						</div>

					    @endif

						                    

                                    <?php



                                        $activeTabs = array_fill(1, 18, '');

                                        $tab = request('tab');



                                        // Default tab = 1

                                        if ($tab === null || !is_numeric($tab) || $tab < 1 || $tab > 18) {

                                            $tab = 1;

                                        }



                                        $activeTabs[$tab] = 'active';



                                        // Individual variables create karo

                                        $active1  = $activeTabs[1];

                                        $active2  = $activeTabs[2];

                                        $active3  = $activeTabs[3];

                                        $active4  = $activeTabs[4];

                                        $active5  = $activeTabs[5];

                                        $active6  = $activeTabs[6];

                                        $active7  = $activeTabs[7];

                                        $active8  = $activeTabs[8];

                                        $active9  = $activeTabs[9];

                                        $active10 = $activeTabs[10];

                                        $active11 = $activeTabs[11];

                                        $active12 = $activeTabs[12];

                                        $active13 = $activeTabs[13];

                                        $active14 = $activeTabs[14];

                                        $active15 = $activeTabs[15];

                                        $active16 = $activeTabs[16];

                                        $active17 = $activeTabs[17];

                                        $active18 = $activeTabs[18];



                                    ?>

							   <!--  <div id="exTab2" class="tab-form">	

                                    <ul class="nav nav-tabs nav-justified"> -->

                                    <div id="exTab2" class="tab-form">

                                     <ul class="nav nav-tabs" id="myTab" style="display:flex;flex-wrap:wrap">

                                        <li class="{{ $active1 }}"><a href="#1" data-toggle="tab">Basic Info</a></li>

                                        <li class="{{ $active2 }}"><a href="#2" data-toggle="tab">Contact</a></li>

                                        <li class="{{ $active4 }}"><a href="#4" data-toggle="tab">Formation</a></li>

                                        <li class="{{ $active3 }}"><a href="#3" data-toggle="tab">Security</a></li>

                                        <li class="{{ $active10 }}"><a href="#10" data-toggle="tab">User Rights</a></li>

                                        <li class="{{ $active5 }}"><a href="#5" data-toggle="tab">Dues</a></li>

                                        <li class="{{ $active6 }}"><a href="#6" data-toggle="tab">Agreement / License</a></li>



                                        



                                        <li class="{{ $active11 }}"><a href="#11" data-toggle="tab">Product</a></li>

                                        <li class="{{ $active12 }}"><a href="#12" data-toggle="tab">Represent</a></li>

                                        @if(Auth::user()->usertype == 'Agency')

                                            <li class="{{ $active9 }}"><a href="#9" data-toggle="tab">Agent - EE - User</a></li>

                                        @endif

                                        <li class="{{ $active13 }}"><a href="#13" data-toggle="tab">Member</a></li>

                                         <li class="{{ $active16 }}"><a href="#16" data-toggle="tab">E & O Ins</a></li>

                                         <li class="{{ $active15 }}"><a href="#15" data-toggle="tab">Business</a></li>

                                        <li class="{{ $active7 }}"><a href="#7" data-toggle="tab">History</a></li>

                                        

                                        <li class="{{ $active8 }}"><a href="#8" data-toggle="tab">Other</a></li>

                                        

                                    </ul>



								<div class="tab-content">

								<form method="post"  action="{{ route('agent.updateagent', Auth::user()->id) }}" class="form-horizontal" enctype="multipart/form-data">

                                {{csrf_field()}} {{method_field('POST')}}

									<div class="tab-pane {{$active1}}" id="1">

										@if(Auth::user()->usertype!='Agent')

										<div class="form-tab-title">

											<h4>Basic  Information</h4>

										</div>

                                        <div class="form-tab role-box">

                                        <label class="col-md-3 " >Role :</label>

                                        <div class="col-lg-2 col-md-8">

                                            <div class="">

                                                <div class="" style="display: flex;align-items: center;flex-wrap: wrap;row-gap: 5px;">

                                                    <select class="form-control" disabled style="pointer-events: none;appearance: none;">

                                                        <option @if(Auth::user()->usertype == 'Agent') selected @endif>Agent</option>

                                                        <option  @if(Auth::user()->usertype == 'Agency') selected @endif>Agency</option>

                                                        </select>

                                                    <input class="form-control" name="type" id="type" type="hidden" value="{{Auth::user()->usertype}}">

                                                </div>

                                            </div>

                                        </div>

                                        <div class="col-md-5 {{ $errors->has('agent_id') ? ' has-error' : '' }}">

                                            <label class="col-md-7" style="padding-top:5px;">Agent ID : </label>

                                            <div class="col-lg-5 col-md-8 pr-0">

                                                <div class="">

                                                    <div class="">

                                                        <input class="form-control" name="agent_id" id="agent_id" type="text" value="{{Auth::user()->agent_id}}" readonly="">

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

										<input type="hidden" name="admin_id" class="form-control" value="{{Auth::user()->id}}">

										<div class="form-tab {{ $errors->has('company_name') ? ' has-error' : '' }}">

											<label class="col-md-3">Company Name : <small>(Legal Name)</small></label>

											<div class="col-md-7">

												<input type="text" value="{{Auth::user()->company_name}}" class="form-control" name="company_name" placeholder="Company Name" readonly="" >

												 @if ($errors->has('company_name'))

												 <span class="help-block">

												 <strong>{{ $errors->first('company_name') }}</strong>

												 </span>

												 @endif

											</div>

										</div>

										

										<div class="form-tab {{ $errors->has('agency_name') ? ' has-error' : '' }}">

											<label class="col-md-3">Business Name :<small>(DBA)</small></label>

											<div class="col-md-7">

												<input type="text"  value="{{Auth::user()->agency_name}}" class="form-control" name="agency_name" placeholder="Business Name"  readonly="">

												@if ($errors->has('agency_name'))

												 <span class="help-block">

												 <strong>{{ $errors->first('agency_name') }}</strong>

												 </span>

												 @endif

											</div>

										</div>

										@else

										<div class="form-tab-title">

											<h4>Company Information</h4>

										</div>

										<input type="hidden" name="admin_id" class="form-control" value="{{Auth::user()->id}}">

										<div class="form-tab">

                                        <label class="col-md-3">Name :</label>

                                        <div class="col-md-8">

                                            <div class="row">

                                                <div class="col-md-2">

                                                    <select name="typename" id="typename" class="form-control" readonly="">

                                                        <option value="mr" @if(Auth::user()->type == 'mr') selected @endif>Mr.</option>

                                                        <option value="mrs" @if(Auth::user()->type == 'mrs') selected @endif>Mrs.</option>

                                                        <option value="miss" @if(Auth::user()->type == 'miss') selected @endif>Miss.</option>

                                                    </select>

                                                </div>

                                            <div class="col-md-4 {{ $errors->has('fname') ? ' has-error' : '' }}">

                                                <input type="text" name="fname" id="fname" value="{{Auth::user()->fname}}" class="form-control" placeholder="First Name" readonly="">

                                                @if ($errors->has('fname'))

                                                <span class="help-block">

                                                <strong>{{ $errors->first('fname') }}</strong>

                                                </span>

                                                @endif

                                            </div>

                                            <div class="col-md-2 ">

                                                <input type="text" name="mname" id="mname" value="{{Auth::user()->mname}}" class="form-control" placeholder="M" maxlength="1" readonly="">

                                                

                                            </div>

                                            <div class="col-md-4 {{ $errors->has('lname') ? ' has-error' : '' }}">

                                                <input type="text" name="lname" id="lname" value="{{Auth::user()->lname}}" class="form-control" placeholder="Last Name" readonly=""> 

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

										<div class="form-tab {{ $errors->has('basic_address1') ? ' has-error' : '' }}">

											<label class="col-md-3">Address 1 :</label>

											<div class="col-md-8">

												<textarea class="form-control" name="basic_address1" id="basic_address1" rows="1" placeholder="Address 1" readonly=""> {{Auth::user()->basic_address1}} </textarea>

												@if ($errors->has('basic_address1'))

												 <span class="help-block">

												 <strong>{{ $errors->first('basic_address1') }}</strong>

												 </span>

												 @endif

											</div>

										</div>

										

										<div class="form-tab">

											<label class="col-md-3">Address 2 :</label>

											<div class="col-md-8">

												<textarea class="form-control" name="basic_address2"  d="basic_address2" rows="1" placeholder="Address 2" readonly=""> {{Auth::user()->basic_address2}} </textarea>

											</div>

										</div>



                                        <div class="form-tab {{ $errors->has('country') ? ' has-error' : '' }} ">

                                            <label class="col-md-3">Country :</label>

                                            <div class="col-lg-8 col-md-8">

                                                <div class="row">

                                                    <div class="col-md-4">

                                                        <select name="basic_country" id="basic_country" data-country="USA" class="form-control bfh-countries123" placeholder="Country" readonly="" style="pointer-events: none;appearance: none;">

                                                            <option value="">Select</option>

                                                            <option value="USA" @if(Auth::user()->basic_country=='USA') selected @endif>USA</option>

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

											<div class="col-md-8">

												<div class="row">

													<div class="col-md-5 col-xs-5">

														<input type="text" value="{{Auth::user()->basic_city}}"  id="basic_city" name="basic_city" class="form-control" placeholder="City" readonly="" >

												@if ($errors->has('basic_city'))

												 <span class="help-block">

												 <strong>{{ $errors->first('basic_city') }}</strong>

												 </span>



												 @endif

													</div>

													<div class="col-md-3 col-xs-3 mt-10">

														 <?php

                                                        $allstate=DB::table('statemaster')->where('countrycode',Auth::user()->basic_country)->get();



                                                    ?>

	                                                     <select id="stateold" name="basic_state" readonly=""

	                                                        class="form-control  bfh-states1ff" data-country="countries_states1"

	                                                        data-state="{{ Auth::user()->basic_state }}" style="pointer-events: none;appearance: none;" >

	                                                        @foreach($allstate as $allstlist)

	                                                            <option value="{{$allstlist->code}}" <?php if($allstlist->code ==Auth::user()->basic_state): ?> selected="selected"<?php endif; ?>>{{$allstlist->code}}</option>

	                                                        @endforeach

	                                                    </select>

														@if ($errors->has('basic_state'))

														 <span class="help-block">

														 <strong>{{ $errors->first('basic_state') }}</strong>

														 </span>

														 @endif

													</div>

													<div class="col-md-4 col-xs-4 mt-10">

														<input type="text" value="{{Auth::user()->basic_zip}}" name="basic_zip" id="basic_zip" class="form-control" placeholder="Zip" readonly="" >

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

											<label class="col-md-3">Telephone 1. :</label>

											<div class="col-md-8">

												<div class="row">

													<div class="col-md-5 col-xs-5">

														<input type="tel" value="{{Auth::user()->basic_telephone1}}" id="basic_telephone1" name="basic_telephone1" class="form-control" placeholder="(000)000-0000" readonly="" >

														@if ($errors->has('basic_telephone1'))

													 <span class="help-block">

													 <strong>{{ $errors->first('basic_telephone1') }}</strong>

													 </span>

													 @endif

													</div>

													<div class="col-md-3 col-xs-3 mt-10">

														<select name="basic_telephone_type1" id="basic_telephone_type1" class="form-control" placeholder="" readonly="" style="pointer-events: none;appearance: none;">

															<option value="Office" @if(Auth::user()->basic_telephone_type1=='Office') selected @endif>Office</option>

															<option value="Mobile" @if(Auth::user()->basic_telephone_type1=='Mobile') selected @endif>Mobile</option>

														</select>

														@if ($errors->has('basic_telephone_type1'))

													 <span class="help-block">

													 <strong>{{ $errors->first('basic_telephone_type1') }}</strong>

													 </span>

													 @endif

													</div>

													<div class="col-md-4 col-xs-4 mt-10">

														<input class="form-control fsc-input" @if(Auth::user()->basic_ext1=='Office') @else readonly="" @endif id="basic_ext1" name="basic_ext1" value="{{ Auth::user()->basic_ext1}}" placeholder="Ext" type="text" readonly="">

													</div>

												</div>

											</div>

										</div>

                                         <div class="form-tab">

                                        <label class="col-md-3">Telephone 2 :</label>

                                        <div class="col-lg-8 col-md-8">

                                            <div class="row">

                                                <div class="col-md-4 col-xs-4">

                                                    <input type="tel" onchange="FillPhical1(this.form)" value="{{Auth::user()->basic_telephone2}}" id="basic_telephone2" name="basic_telephone2" class="form-control" data-country="countries_states1" placeholder="(000)000-0000" readonly="">

                                                    @if ($errors->has('basic_telephone2'))

                                                    <span class="help-block">

                                                        <strong>{{ $errors->first('basic_telephone2') }}</strong>

                                                    </span>

                                                    @endif

                                                </div>

                                                <div class="col-md-4 col-xs-4">

                                                    <select name="basic_telephone_type2" onchange="FillPhical1(this.form)" id="basic_telephone_type2" class="form-control" placeholder="" readonly="" style="pointer-events: none;appearance: none;">

                                                        <option value="">Select</option>

                                                        <option value="Office" @if(Auth::user()->basic_telephone_type2=='Office') selected @endif>Office</option>

															<option value="Mobile" @if(Auth::user()->basic_telephone_type2=='Mobile') selected @endif>Mobile</option>

                                                                <option value="Res"  @if(Auth::user()->basic_telephone_type2=='Res')selected @endif>Res</option>

                                                    </select>

                                                    @if ($errors->has('basic_telephone_type2'))

                                                    <span class="help-block">

                                                        <strong>{{ $errors->first('basic_telephone_type2') }}</strong>

                                                    </span>

                                                    @endif

                                                </div>

                                                <div class="col-md-4 col-xs-4">

                                                   

                                                    <input class="form-control fsc-input" @if(Auth::user()->basic_ext2=='Office') @else readonly="" @endif id="basic_ext2" name="basic_ext2" value="{{ Auth::user()->basic_ext2}}" placeholder="Ext" type="text" readonly="">

                                                </div>

                                            </div>

                                        </div>

                                    </div>

										

										<div class="form-tab">

											<label class="col-md-3">Fax No. :</label>

											<div class="col-md-8">

												<div class="row">

													<div class="col-md-4">

														<input type="text" id="basic_fax" value="{{Auth::user()->basic_fax}}" name="basic_fax" maxlength="8" class="form-control" placeholder="(999) 999-9999"  readonly="">

													</div>

												</div>

											</div>

										</div>

										

										{{-- <div class="form-tab">

											<label class="col-md-3">Website :</label>

											<div class="col-md-7">

												<div class="row">

													<div class="col-md-8">

														<input type="text" value="{{Auth::user()->company_website}}" name="company_website" class="form-control" placeholder="Website" >

													</div>

												</div>

											</div>

										</div> --}}

										

										<div class="form-tab">

											<label class="col-md-3">Email :</label>

											<div class="col-md-8">

												<div class="row">

													<div class="col-md-8">

														<input type="text" value="{{Auth::user()->email}}" name="email"  id="basic_email" class="form-control" placeholder="Email" readonly="">

													</div>

												</div>

											</div>

										</div>



                                        <div class="form-tab">

                                        <label class="col-md-3">Status : </label>

                                        <div class="col-lg-8 col-md-8">

                                            <div class="row">

                                                <div class="col-md-4">

                                            <select name="status" id="adminstatuss" class="form-control fsc-input @if (Auth::user()->status == '1') Green @elseif (Auth::user()->status == '2') Hold @else Red @endif" readonly="" style="pointer-events: none;appearance: none;">

                                                <option value="0" class="Red" @if(Auth::user()->status=='0') selected @endif>Inactive</option>

                                                <option value="2" class="Hold" @if(Auth::user()->status=='2') selected @endif>Hold</option>

                                                <option value="1" class="Green" @if(Auth::user()->status=='1') selected @endif>Active</option>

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

                                            <input type="checkbox" @if(Auth::user()->same_physical) checked @endif class="" id="billingphical" name="billingphical" onclick="FillPhical(this.form)" value="1" readonly=""> <label>Same As Company Address</label>

                                               

                                        </div>

                                    </div>



                                    <div class="form-tab ">

                                        <label class="col-md-3">Physical Address 1 :</label>

                                        <div class="col-lg-7 col-md-8">

                                           

                                            <input type="text" class="form-control" id="physical_1" name="physical_1" value="{{ Auth::user()->physical_1}}" @if(Auth::user()->same_physical) readonly @endif >

                                               

                                        </div>

                                    </div>

                                    <div class="form-tab">

                                        <label class="col-md-3">Physical Address 2 :</label>

                                        <div class="col-lg-7 col-md-8">

                                         

                                            <input type="text" class="form-control" id="physical_2" name="physical_2" value="{{ Auth::user()->physical_2}}" @if(Auth::user()->same_physical) readonly @endif>

                                               

                                        </div>

                                    </div>



                                    <div class="form-tab">

                                        <label class="col-md-3">City / State / Zip :</label>

                                        <div class="col-lg-7 col-md-8">

                                            <div class="row">

                                                <div class="col-md-4 col-xs-4">

                                                    <input name="physical_city" value="{{ Auth::user()->physical_city}}" type="text" id="physical_city" class="form-control" @if(Auth::user()->same_physical) readonly @endif>

                                                </div>



                                                <div class="col-md-4 col-xs-4">

                                                    <input name="physical_state" value="{{ Auth::user()->physical_state}}" type="text" id="physical_state" class="form-control" @if(Auth::user()->same_physical) readonly @endif>

                                                    <!--<select name="physical_state" id="physical_state" class="form-control   bfh-states" data-country="countries_states1" data-state="{{Auth::user()->physical_state}}" @if(Auth::user()->same_physical) readonly style="pointer-events:none;appearance:none;" @endif >

                                                    </select>-->

                                                </div>

                                                <div class="col-md-4 col-xs-4">

                                                    <input name="physical_zip" onkeypress="return isNumberKey(event)" value="{{ Auth::user()->physical_zip}}" type="text" id="physical_zip" @if(Auth::user()->basic_country == 'USA') maxlength="5" minlength="5" @else maxlength="6" minlength="6" @endif class="form-control" @if(Auth::user()->same_physical) readonly @endif>



                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                    <div class="form-tab">

                                        <label class="control-label col-md-3">County :</label>



                                        <div class="col-lg-7 col-md-8">

                                            <div class="row" id="selectphicaladdress">

                                                <div class="col-md-4 col-xs-4">

                                                    <select name="physical_county" id="physical_county" class="form-control" readonly=""  style="pointer-events: none;appearance: none;">

                                                        <option value="">Select</option>

                                                        @foreach($taxstate as $v)



                                                        <option value="{{$v->county}}" @if($v->county==Auth::user()->physical_county) selected @endif>{{$v->county}}</option>

                                                        @endforeach

                                                    </select>

                                                </div>

                                                <div class="col-md-4 col-xs-4">

                                                    <input name="physical_countyno" value="{{ Auth::user()->physical_county_no}}" type="text" id="physical_county_no" class="form-control" readonly="">

                                                </div>

                                            </div>

                                            <div class="row" id="selectphicaladdressshow" style="display:none;">

                                                <div class="col-md-4 col-xs-4">

                                                    <!-- <input name="physical_county_no" value="" type="text" id="physical_county" class="form-control" readonly=""> -->

                                                </div>

                                            </div>



                                        </div>



                                        <div class="col-md-12">

                                            <div class="btn-box" style="margin-top: 10px;">

                                                <button type="submit" class="btn_new_save" style="margin-bottom: 0;padding:0px !important; width:78px !important; height:26px !important">Save</button>

                                                <a href="{{url('/broker-agent/agentprofile')}}" class="btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important; margin-left: 15px;"> Cancel </a>

                                            </div>

                                        </div>

									</div>

                                    </div>

									<div class="tab-pane {{$active2}}" id="2">

										<div id="addContactTable">

                                            <table class="table table-hover table-bordered dataTable no-footer text-left" id="ContactDataTable">

                                            <div class="add-btn">

                                                <a class="btn btn-primary note contact-table pull-right add-button" data-toggle="modal" data-target="#addContact">Add Contact</a>

                                            </div>

                                                <thead class="table-thead">

                                                    <tr>

                                                        <th style="text-align: center;width:5%;" width="2%">No</th>

                                                        <th style="text-align: center;width: 80px;">Agent ID</th>

                                                        <th style="text-align: center;width:17%;" width="17%">Name</th>

                                                        <th style="text-align: center;width:5%;" width="5%">Country</th>

                                                        <th style="text-align: center;width:13%;" width="13%">Telephone</th>

                                                        <th style="text-align: center;width:13%;" width="13%">Fax</th>

                                                        <th style="text-align: center;width:20%;" width="20%">Email</th>

                                                        <th style="text-align: center;min-width: 60px;" class="noExport">Action</th>

                                                    </tr>

                                                </thead>

                                                <tbody>

                                                	<?php 

                                                	$agentContactData = DB::table('agent_contact_info')->where('agent_id',Auth::user()->id)->orderBy('created_at','desc')->get(); 



                                                	?>

                                                    @foreach ($agentContactData as $agt)

                                                        <tr>

                                                            <td style="text-align: center">{{ $loop->index + 1 }}</td>

                                                            <td style="text-align: center">{{ $agt->agent_dmi_id }}

                                                            <td >{{ ucfirst($agt->nametype) }} {{ ucfirst($agt->fname) }} @if($agt->mname !== '') {{ ucfirst($agt->mname) }} @endif {{ ucfirst($agt->lname) }}</td>

                                                            <td style="text-align: center">{{ $agt->country }}

                                                            </td>

                                                            <td style="text-align: center">{{ $agt->telephone1 }}</td>

                                                            <td style="text-align: center">{{ $agt->fax }}

                                                            </td>

                                                            <td>{{ $agt->email }}

                                                            </td>

                                                            <td style="display: flex; justify-content: center;">

                                                            <a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="getContact({{ $agt->id }})" data-id="{{ $agt->id }}"><i class="fa fa-edit" ></i></a>

                                                            <!-- Delete Button -->

                                                                <a class="btn-action btn-delete" style="background:transparent"

                                                                href="#"

                                                                onclick="event.preventDefault(); 

                                                                            if (confirm('Are you sure you want to delete this record?')) {

                                                                                document.getElementById('delete_id_{{ $agt->id }}').submit();

                                                                            }">

                                                                    <i class="fa fa-trash" style="margin: 0;"></i>

                                                                </a>



                                                                <!-- Hidden Delete Form -->

                                                                <form id="delete_id_{{ $agt->id }}"

                                                                    action="{{ route('deletememberContactInfo', $agt->id) }}"

                                                                    method="POST"

                                                                    style="display: none;">

                                                                    @csrf

                                                                    @method('POST')

                                                                </form>

                                                        </td>

                                                        </tr>

                                                    @endforeach

                                                </tbody>

                                            </table>

                                        </div>

										

										

									</div>

										<div class="tab-pane {{$active8}}" id="8" style="padding: 6px 0px;">

											<div id="responsibility">

                                            <div class="tabbable-custom nav-justified">

                                                <!-- Start Tab -->

                                                <?php

                                                   $conversation_tab = 'active';

                                                    $notes_tab = '';

                                                    $appointment = '';

                                                    $training = '';



                                                    $active = request('active');



                                                    if ($active == 2) {

                                                        $conversation_tab = '';

                                                        $notes_tab = 'active';

                                                    } elseif ($active == 3) {

                                                        $conversation_tab = '';

                                                        $appointment = 'active';

                                                    } elseif ($active == 4) {

                                                        $conversation_tab = '';

                                                        $training = 'active';

                                                    }

                                                ?>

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

                                                       

                                                        

                                                        <div class="col-md-12 col-sm-12 col-xs-12 text-right">

                                                            <table class="table table-hover table-bordered dataTable no-footer text-left" id="ConversationDataTable">

                                                                 <div class="col-md-3 pull-right-add fixed-element" >

                                                                <!--<a class="btn btn-primary" href="javascript:void(0)" style="min-width:30px !important;float: right;" data-toggle="modal" data-target="#myModalcustomershseetAdd">Add Conversation</a>-->

                                                        </div>

                                                                <thead class="table-thead">

                                                                    <tr>

                                                                        <th width="4%">No.</th>

                                                                        <th width="20%">Date - Day - Time</th>

                                                                        <th width="20%">Subject</th>

                                                                        <th width="17%">Details</th>

                                                                        <th width="8%" class="noExport">Action</th>

                                                                    </tr>

                                                                </thead>

                                                                <tbody>

                                                                

                                                                    @foreach($conversations as $keycov => $conv)

                                                                    <tr>

                                                                        <td style="text-align:center">{{ $keycov + 1 }}</td>

                                                                        <td style="text-align:center">{{date('m/d/Y',strtotime($conv->creattiondate))}} - {{$conv->day}} - {{$conv->time}}</td>

                                                                        <td>{{$conv->conrelatedname}}</td>

                                                                        <td>{{$conv->connotes}}</td>

                                                                        <td class="action" style="text-align:center;vertical-align:middle;">

                                                                                <a class="btn-action btn-view-edit" style="background:transparent"  class="getempuserConv" href="javascript:void(0)" onclick="getConvrsationsheet({{$conv->id}})" data-id="{{$conv->id}}"><i class="fa fa-eye" style="color:#0f4cc5"></i></a>

                                                                                {{-- <a class="btn-action btn-delete"



                                                                                    href="javascript:void(0)"



                                                                                    onclick="getConvrsationsheetData({{ $conv->id }});"





                                                                                    data-id="{{ $conv->id }}"><i



                                                                                        class="fa fa-trash"></i></a> --}}

                                                                                <!-- <a class="btn-action btn-delete" style="background:transparent" onclick="if(confirm('Are you sure, You want to delete this record'))

                                                                                    {event.preventDefault(); document.getElementById('delete-id-{{$conv->id}}').submit(); } else{event.preventDefault(); }" href="{{route('deletecoversationsheets',$conv->id)}}"><i class="fa fa-trash"></i></a>

                                                                                <form action="{{ route('deletecoversationsheets',$conv->id) }}" method="post" style="display:none" id="delete-id-{{$conv->id}}">

                                                                                    {{csrf_field()}} {{method_field('POST')}}

                                                                                </form> -->

                                                                        </td>

                                                                    </tr>

                                                                    @endforeach 

                                                            </table>

                                                        </div>

                                                    </div>



                                                    <div class="tab-pane {{$notes_tab}}" id="note">

                                                        <div class="col-md-12 col-sm-12 col-xs-12 text-right">

                                                        </div>

                                                        <div class="clearfix"></div>

                                                        <div class="col-md-12 col-sm-12 col-xs-12 text-right">

                                                            <div class="clear"></div>

                                                            <table class="table table-hover table-bordered dataTable no-footer text-left" id="otherno">

                                                                <thead class="table-thead">

                                                                    <tr>

                                                                        <th width="4%">No.</th>

                                                                        <th width="20%">Date - Day - Time</th>

                                                                        <th width="36%">Types of Notes</th>

                                                                        <th width="17%">Notes</th>

                                                                        <th width="8%" class="noExport">Action</th>

                                                                    </tr>

                                                                </thead>

                                                                <tbody>

                                                                    @foreach($notes as $key=>$note)

                                                                    <tr>

                                                                        <td style="text-align:center">

                                                                            {{++$key}}    

                                                                        </td>

                                                                        <td style="text-align:center">

                                                                            {{date('m/d/Y',strtotime($note->creattiondate))}} - {{$note->noteday}} - {{$note->notetime}} </td>

                                                                        <td>

                                                                            {{$note->notesrelatedcat}}

                                                                        </td>

                                                                        <td>

                                                                            {{$note->notes}}

                                                                        </td>

                                                                        <td class="action" style="text-align:center;vertical-align:middle;">

                                                                            <span>

                                                                                <a class="btn-action btn-view-edit" style="background:transparent" class="getempuserConv" href="javascript:void(0)" onclick="getNotesheet({{$note->id}})" data-id="{{$note->id}}"><i class="fa fa-eye" style="color:#0f4cc5"></i></a>

                                                                                {{-- <a class="btn-action btn-delete" style="background:transparent" onclick="if(confirm('Are you sure, You want to delete this record'))

                                                                                    {event.preventDefault(); document.getElementById('delete-id-{{$note->id}}').submit(); } else{event.preventDefault(); }" href="{{route('agentdeletenotesheet',$note->id)}}"><i class="fa fa-trash"></i></a> --}}

                                                                                <form action="{{ route('agentdeletenotesheet',$note->id) }}" method="post" style="display:none" id="delete-id-{{$note->id}}">

                                                                                    {{csrf_field()}} {{method_field('POST')}}

                                                                                </form> 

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



                                                <div class="tab-pane {{$training}}" id="training">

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



                                <div class="tab-pane {{$active4}}" id="4">

                                <div class="form-tab-title top-form-tab-title">

                                        <h4>Formation Information</h4>

                                        <div class="active-width">

                                            <?php

                                           /*dd(Auth::user());

                                            exit()*/

                                            ?>

                                    </div>

                                </div>

                                <?php

                                ?>

                                 

                                    <form method="post" class="form-horizontal" id="formation_info_form" enctype="multipart/form-data" action="{{ route('admin.updatebrokerformationsinfo',Auth::user()->id) }}">

                                        {{csrf_field()}} {{method_field('PATCH')}}

                                

                                    <div class="form-tab">

                                    



                                    <label class="col-lg-4 col-md-4">Type of Entity :</label>



                                    <div class="col-lg-6 col-md-8">



                                        <select type="text" class="form-control" name="typeofcorp" id="typeofcorp" placeholder="Enter Your Company Name" data-bv-field="typeofcorp" @if(!empty(Auth::user()->sos_certi_one)) readonly style="pointer-events:none" @endif  @if(!empty(Auth::user()->sos_certi_two)) readonly style="pointer-events:none" @endif required>



                                            <option value="">---Select---</option>



                                            <option value="C Corporation" @if(Auth::user()->typeofcorp=='C Corporation') selected @endif>C Corporation</option>



                                            <option value="S Corporation" @if(Auth::user()->typeofcorp=='S Corporation') selected @endif>S Corporation</option>



                                            <option value="Double Member LLC" @if(Auth::user()->typeofcorp=='Double Member LLC') selected @endif>LLC Double Member</option>



                                            <option value="Single Member LLC" @if(Auth::user()->typeofcorp=='Single Member LLC') selected @endif>LLC Single Member</option>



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

        

                                                        <option value="{{$state->code}}" @if(Auth::user()->basic_state == $state->code) selected @endif>{{$state->code}}</option>

        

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

                                  /*  dd(Auth::user()->fname);

                                    exit();*/?>

                                        <input type="text" name="formation_legalname" id="formation_legalname" 

                                            value="{{ Auth::user()->usertype == 'Agent' ? Auth::user()->fname . ' ' . Auth::user()->mname . ' ' . Auth::user()->lname : Auth::user()->company_name }}" 

                                            class="form-control" placeholder="Legal Name" required readonly>

                                    </div>



                                </div>



                                <?php  $user = DB::table('users')->first();

                                ?>



                                <div class="form-tab {{ $errors->has('contact_number') ? ' has-error' : '' }}">

                                    <label class="col-lg-4 col-md-4">Control Number :</label>

                                    <div class="col-lg-6 col-md-8">

                                        <div class="row">

                                            <div class="col-md-4">

                                                <input type="text" class="form-control" id="contact_number1" name="contact_number" maxlength="8" value="{{ Auth::user()->contact_number}}" style="text-transform: capitalize;" placeholder="Control Number">

                                                @if ($errors->has('contact_number'))

                                                <span class="help-block">

                                                    <strong>{{ $errors->first('contact_number') }}</strong>

                                                </span>

                                                @endif

                                            </div>

    

                                            <div class="col-lg-4 col-md-4 custom-disabled cut-sect" style="display: flex;align-items: center;gap: 5px;">

                                                <input type="radio" id="corporation" name="corporation" @if($user->corporation=='Corporation') checked @endif maxlength="8" value="Corporation" style="text-transform: capitalize;" placeholder="Control Number">

                                                <span class="cust01">Corporation</span>

                                            </div>

        

                                            <div class="col-md-4 custom-disabled cut-sect" style="display: flex;align-items: center;gap: 5px;">

                                                <input type="radio"  id="corporation1" @if($user->corporation=='LLC') checked @endif name="corporation" maxlength="8" value="LLC" style="text-transform: capitalize;" placeholder="Control Number">

                                               <span class="cust01"> LLC</span>

                                            </div>

                                        </div>

                                    </div>



                                </div>

                                <div class="form-tab">



                                    <label class="col-lg-4 col-md-4 corporation-certi">Certificate Of Corporation :</label>



                                    <label class="col-lg-4 col-md-4 llc-certi">Certificate Of Organization :</label>



                                    <div class="col-lg-6 col-md-8">



                                        <div class="row">                                            



                                            <?php //if(Auth::user()->sos_certi_one != null) { ?>



                                            <div class="col-lg-6 col-md-6 sos-certi-one-view" style="position: relative;">



                                                <input type="hidden" id="uploaded_sos_certi_one" value="{{Auth::user()->sos_certi_one}}">



                                                <!-- <a href="{{URL::asset('public/adminupload/'.Auth::user()->sos_certi_one.'')}}" target="_blank"> -->



                                                <a href="javascript:void(0)">



                                                <label num="sos_certi_one" class="corporation-certi openCertiModel btn btn-primary btn-block Certificate" style="text-align: center; background: rgb(16, 59, 104) !important; color: white !important; border: 3px solid rgb(16, 59, 104) !important; border-radius: 5px !important; margin-top: 0px !important; display: none;">Certificate Of Corporation</label>

                                                    



                                                    <label num="sos_certi_one" class="llc-certi openCertiModel btn btn-primary btn-block" style="text-align:center;background: #103b68 !important;color: white !important;border-color: #103b68 !important;border: 3px solid #103b68 !important;border-radius: 5px !important;margin-top:0px !important;">Certificat of Organization</label>

                                                     <span style="text-align: center !important;"> @if(isset(Auth::user()->sos_certi_one)){{Auth::user()->sos_certi_one}}@endif</span>



                                                </a>                                                



                                            </div>



                                            <?php //} ?>



                                            <div class="col-lg-6 col-md-6 ">



                                                <label for="sos_certi_one" class="uplod-btn" style="background-color: #0f5387; padding: 7px 10px !important; color: #fff; border-radius: 4px; cursor:pointer;position: relative;">



                                                    Browse for File ...



                                                    <input type="file" class="form-control" id="sos_certi_one" name="sos_certi_one" placeholder="" accept="application/pdf" style="visibility:hidden;position: absolute; top:0px;left:0;" <?php if($user->sos_certi_one == null) { ?> required <?php } ?>>

                                                </label>                                                





                                                @if(Auth::user()->sos_certi_one != null)

                                                    <a class="btn-action btn-delete" href="javascript:void(0);"

                                                    onclick="deleteCertificate({{ Auth::user()->id }}, 'sos_certi_one')"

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



                                    <label class="col-lg-4 col-md-4 corporation-certi">Articles Of Incorporation :</label>



                                    <label class="col-lg-4 col-md-4 llc-certi">Articles Of Organization :</label>



                                    <div class="col-lg-6 col-md-8">



                                        <div class="row">                                       



                                        <?php //if(Auth::user()->sos_certi_two != null) { ?>



                                            <div class="col-lg-6 col-md-6  sos-certi-two-view" style="position: relative;">



                                                <input type="hidden" id="uploaded_sos_certi_two" value="{{Auth::user()->sos_certi_two}}">



                                                <input type="hidden" name="certificate" value="sos_certi_one">



                                                <a href="javascript:void(0)">



                                                <label num="sos_certi_two" class="corporation-certi openCertiModel btn btn-primary btn-block" style="text-align: center; background: rgb(16, 59, 104) !important; color: white !important; border: 3px solid rgb(16, 59, 104) !important; border-radius: 5px !important; margin-top: 0px !important; display: none;">Articles Of Incorporation</label>

                                                    <label num="sos_certi_two" class="llc-certi openCertiModel btn btn-primary btn-block" style="text-align:center;background: #103b68 !important;color: white !important;border-color: #103b68 !important;border: 3px solid #103b68 !important;border-radius: 5px !important;margin-top:0px !important;">Article of Organiztion</label>

                                                    <span style="text-align: center !important;">@if(isset(Auth::user()->sos_certi_two)){{Auth::user()->sos_certi_two}}@endif</span> 



                                                </a>



                                            </div>



                                        <?php //} ?>



                                            <div class="col-lg-6 col-md-6 ">



                                                <label for="sos_certi_two" style="background-color: #0f5387; padding: 7px 10px !important; color: #fff; border-radius: 4px; cursor:pointer;position: relative;">



                                                    Browse for File ...



                                                    <input type="file" class="form-control" accept="application/pdf" id="sos_certi_two" name="sos_certi_two" placeholder="" style="visibility:hidden;position: absolute; top:0px;left:0;" <?php if(Auth::user()->sos_certi_two == null) { ?> <?php } ?>>

                                                </label>





                                                @if(Auth::user()->sos_certi_two != null)

                                                    <a class="btn-action btn-delete" href="javascript:void(0);"

                                                    onclick="deleteCertificate({{ Auth::user()->id }}, 'sos_certi_two')"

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

                                @if($user->corporation=='LLC') <style>#hide1{

                                    display:none

                                    }

                                    #hide2{

                                    display:none

                                    }</style> 

                                @endif

                                <div class="form-tab" style="display:none;">



                                <label class="col-lg-4 col-md-4" style="padding: 10px 0 !important;">Secretary of State :</label>

                                <div class="col-lg-6 col-md-8">

                                <div class="row">

                                    <div class="col-md-6">

                                        <a data-toggle="modal" num="SOS Certificate" id="hide1" class="btn btn-primary btn-block btn-certi btn3d Certificate-btn btn3d btn-info Certificate-btn openBtn Pro-btn">Certificate of Corporation</a>

                                        <a data-toggle="modal" num="CERTIFICATE OF ORGANIZATION" id="show1" @if($user->corporation=='LLC') style="display:block"  @else style="display:none"  @endif class="btn btn-primary btn-block btn-certi btn3d Certificate-btn btn3d btn-info Certificate-btn openBtn Pro-btn">Certificate of Organization</a>

                                    </div>



                                    <div class="col-md-6">

                                        <a data-toggle="modal" num="SOS-AOI" id="hide2" class="btn btn-primary btn-block btn-certi btn3d Certificate-btn btn3d btn-info Certificate-btn openBtn Pro-btn">Articles of Incorporation</a>

                                        <a data-toggle="modal" num="ARTICLES OF ORGANIZATION" id="show2" @if($user->corporation=='LLC') style="display:block"  @else style="display:none"  @endif class="btn btn-primary btn-block btn-certi btn3d Certificate-btn btn3d btn-info Certificate-btn openBtn Pro-btn">Articles of Organization</a>

                                    </div>

                                </div>

                                </div>

                                </div>



                                <div class="form-tab agent-box">



                                    <label class="col-lg-4 col-md-4">Agent Name :</label>



                                    <div class="col-lg-6 col-md-8">



                                        <div class="row">



                                            <div class="col-md-5 col-xs-5">



                                                <input type="text" name="agent_fname" id="agent_fname" value="{{Auth::user()->fname}}" class="form-control" placeholder="">



                                            </div>



                                            <div class="col-md-2 col-xs-2 p-0 p-15">

                                                <input type="text" name="agent_mname" id="agent_mname" value="{{Auth::user()->mname}}" maxlength="1" class="form-control" placeholder="" >

                                            </div>



                                            <div class="col-md-5 col-xs-5">



                                                <input type="text" name="agent_lname" id="agent_lname" value="{{Auth::user()->lname}}" class="form-control" placeholder="">



                                            </div>



                                        </div>



                                    </div>



                                </div>



                                    <div class="form-tab renewal-box">



                                        <label class="col-lg-4 control-label col-md-4">Renewal Date :</label>

                                        <div class="col-lg-6 col-md-8">

                                            <div class="row">



                                                <div class="col-md-5 col-xs-5">

                                                    <input type="text" name="agent_fname" id="agent_fname" value="Apr/01/2024" class="form-control" placeholder="" readonly>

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



                                <div class="col-md-12 col-xl-12 col-sm-12 mb-1 text-right" >



                                    <a href="javascript:void(0);" class="btn btn-primary cloneRow add-button" data-toggle="modal" id="addShareholder" data-target="#addShareholdermodel" style="margin-bottom: 5px !important;margin-right: 0;">



                                        <span class="btn-label"><i class="mdi mdi-plus"></i></span>ADD



                                    </a>



                                </div>



                                <div class="col-md-12 col-xl-12 col-sm-12 ">

                                                

                                    <div class="table-responsive">  

                                    <?php

                                    $admin_shareholder= App\Models\admin_shareholder::where('agent_id', Auth::user()->id)->get();    

                                    ?> 

                                    <table class="table table-hover table-bordered" id="formationtable">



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



                                                <td >{{$ak->agentstatus}}</td>



                                                <td style="text-align: center; margin-bottom: 12px;">

                                                    <a class=" edit_button_agentdetail btn-action btn-view-edit" style="background:transparent" data-toggle="modal" id="editShareholder"  data-id="{{$ak->id}}" data-target="#editShareholdermodel"><i class="fa fa-edit" ></i></a>

                                                    <!-- Delete Button -->

                                                        <a class="btn-action btn-delete remove_button_bankdetail" style="background:transparent"

                                                        data-id="{{$ak->id}}-{{Auth::user()->id}}">

                                                            <i class="fa fa-trash" style="margin: 0;"></i>

                                                        </a>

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

                                        <a href="{{url('/broker-agent/agentprofile')}}" class="btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important; margin-left: 15px;"> Cancel </a>

                                        <!-- <button type="button" class="btn btn-primary1 btn_new_update_email" style="width:30%;" id="update_email">Update Email</button> -->

                                    </div>

                                </div>

                                </div>

                            

                                </form>  

									</div>

                                    <!-- formation end -->

                                     <!-- login information start -->



                                    <div class="tab-pane {{$active3}}" id="3">

										

                                    <form method="post" id="editAgentForm" action="{{ route('agent.updateagentsecurity', Auth::user()->id) }}" enctype="multipart/form-data">

                                        @csrf

                                        @method('POST')

                                        <input type="hidden" name="tabtoredirect" value="3">

                                    <div class="form-tab-title top-form-tab-title">

                                        <h4 style="">Login Information</h4>

                                        <div class="active-width">

                                            <select name="locked" id="locked" class="form-control" style="padding: 5px !important;height: 30px !important;padding: 2px !important;">

                                                <option value="">Select</option>

                                                <option value="1" @if(Auth::user()->locked == 1) selected @endif>

                                                    Lock

                                                </option>

                                                <option value="0" @if(Auth::user()->locked == 0) selected @endif>

                                                    Unlock

                                                </option>

                                            </select>

                                        </div>
                                        

                                    </div>







                                    <div class="form-tab">

                                        <label class="col-md-4">User Name :</label>

                                        <div class="col-lg-6 col-md-8">

                                            <input type="text" name="username" readonly value="{{Auth::user()->email}}" class="form-control" placeholder="User Name">

                                        </div>

                                    </div>



                                    <div class="form-tab {{ $errors->has('password') ? ' has-error' : '' }}">

                                        <label class="col-md-4">Password :</label>

                                        <div class="col-lg-6 col-md-8">

                                            <input type="password" id="newpasspassword" name="password" data-bv-field="password" value="{{Auth::user()->newpassword}}" class="form-control" readonly="">

                                            <span toggle="#password" class="fa fa-fw fa-eye field-icon toggle-password" onclick="myFunction()"></span>

                                            @if ($errors->has('password'))

                                            <span class="help-block">

                                                <strong>{{ $errors->first('password') }}</strong>

                                            </span>

                                            @endif

                                        </div>

                                    </div>

                                    <div class="form-tab">

                                        <label class="col-md-4">Reset Days : </label>

                                        <div class="col-lg-2 col-md-3  reset-day">

                                            <select name="reset" id="resetdays" class="form-control" readonly="" disabled onchange="addday(this)">

                                                <!--<option value="120">120</option>-->

                                                <option value=""></option>

                                                <option value="30" @if(Auth::user()->resetdays=='30') selected @endif>30</option>

                                                <option value="45" @if(Auth::user()->resetdays=='45') selected @endif>45</option>

                                                <option value="60" @if(Auth::user()->resetdays=='60') selected @endif>60</option>

                                                <option value="90" @if(Auth::user()->resetdays=='90') selected @endif>90</option>

                                                <option value="120" @if(Auth::user()->resetdays=='120') selected @endif>120</option>

                                            </select>

                                        </div>

                                        <label class="col-md-2 col-md-3 ">Reset Date : </label>

                                        <div class="col-md-2 reset-day">

                                            <input type="text" name="reset_date" id="reset_date" value="@if(Auth::user()->resetdate) {{date('M/d/Y',strtotime(Auth::user()->resetdate))}} @endif" class="form-control reset_date" readonly="">



                                        </div>

                                    </div>

                                    <div class="form-tab-title">

                                        <h4>Security Information</h4>

                                    </div>

                                    <div class="form-tab">

                                        <div class="col-lg-4 col-md-4" style="padding-left: 0px;">

                                        </div>

                                        <div class="col-lg-6 col-md-8" style="">



                                            <input type="checkbox" id="myCheck" onclick="myFunctioncheckbox()" name="myCheck"> <label class="fsc-form-label" for="myCheck" style="margin: 0;margin-left: 20px;"> Show Security Question </label>



                                        </div>

                                    </div>       

                                    <div class="questionbox" id="questionbox" style="display:none;" >                 

                                        <div class="form-tab">

                                            <label class="col-md-4">Security Q-1 :</label>

                                            <div class="col-lg-6 col-md-8">

                                                <select name="que1" id="question1" class="form-control" style="appearance:none;" disabled>

                                                    <option value="What was your favorite place to visit as a child?" @if(Auth::user()->que1=='What was your favorite place to visit as a child?') selected @endif> What was your favorite place to visit as a child? </option>

                                                    <option value="Who is your favorite actor, musician, or artist?" @if(Auth::user()->que1=='Who is your favorite actor, musician, or artist?') selected @endif> Who is your favorite actor, musician, or artist?</option>

                                                    <option value="What is the name of your favorite pet?" @if(Auth::user()->que1=='What is the name of your favorite pet?') selected @endif> What is the name of your favorite pet? </option>

                                                    <option value="In what city were you born?" @if(Auth::user()->que1=='In what city were you born?') selected @endif> In what city were you born? </option>

                                                    <option value="What is the name of your first school?" @if(Auth::user()->que1=='What is the name of your first school?') selected @endif> What is the name of your first school?</option>

                                                </select>

                                            </div>

                                        </div>



                                        <div class="form-tab">

                                            <label class="col-md-4">Answer Q-1 :</label>

                                            <div class="col-lg-6 col-md-8">

                                                <input type="password" id="ans1" name="ans1" readonly value="{{Auth::user()->ans1}}" class="form-control" placeholder="">

                                                <span toggle="#ans1" class="fa fa-fw fa-eye field-icon toggle-password"></span>

                                            </div>

                                        </div>



                                        <div class="form-tab">

                                            <label class="col-md-4">Security Q-2 :</label>

                                            <div class="col-lg-6 col-md-8">

                                                <select name="que2" id="question2" class="form-control" style="appearance:none;" disabled>

                                                    <option value="What is your favorite movie?" @if(Auth::user()->que2=='What is your favorite movie?') selected @endif> What is your favorite movie?</option>

                                                    <option value="What was the make of your first car?" @if(Auth::user()->que2=='What was the make of your first car?') selected @endif>What was the make of your first car?</option>

                                                    <option value="What is your favorite color?" @if(Auth::user()->que2=='What is your favorite color?') selected @endif>What is your favorite color?</option>

                                                    <option value="What is your father middle name?" @if(Auth::user()->que2=='What is your fathers middle name?') selected @endif> What is your father's middle name?</option>

                                                    <option value="What is the name of your first grade teacher?" @if(Auth::user()->que2=='What is the name of your first grade teacher?') selected @endif> What is the name of your first grade teacher?</option>

                                                </select>

                                            </div>

                                        </div>



                                        <div class="form-tab">

                                            <label class="col-md-4">Answer Q-2 :</label>

                                            <div class="col-lg-6 col-md-8">

                                                <input type="password" name="ans2" id="ans2" readonly value="{{Auth::user()->ans2}}" class="form-control" placeholder="">

                                                <span toggle="#ans2" class="fa fa-fw fa-eye field-icon toggle-password"></span>

                                            </div>

                                        </div>



                                        <div class="form-tab">

                                            <label class="col-md-4">Security Q-3 :</label>

                                            <div class="col-lg-6 col-md-8">

                                                <select name="que3" id="question3" class="form-control" style="appearance:none;" disabled>

                                                    <option value="What was your high school mascot?" @if(Auth::user()->que3=='What was your high school mascot?') selected @endif>What was your high school mascot?</option>

                                                    <option value="Which is your favorite web browser?" @if(Auth::user()->que3=='Which is your favorite web browser?') selected @endif> Which is your favorite web browser?</option>

                                                    <option value="In what year was your father born?" @if(Auth::user()->que3=='In what year was your father born?') selected @endif> In what year was your father born?</option>

                                                    <option value="What is the name of your favorite childhood friend?" @if(Auth::user()->que3=='What is the name of your favorite childhood friend?') selected @endif> What is the name of your favorite childhood friend?</option>

                                                    <option value="What was your favorite food as a child?" @if(Auth::user()->que3=='What was your favorite food as a child?') selected @endif> What was your favorite food as a child?</option>

                                                </select>

                                            </div>

                                        </div>



                                        <div class="form-tab">

                                            <label class="col-md-4">Answer Q-3 :</label>

                                            <div class="col-lg-6 col-md-8">

                                                <input type="password" id="ans3" name="ans3" readonly value="{{Auth::user()->ans3}}" class="form-control" placeholder="">

                                                <span toggle="#ans3" class="fa fa-fw fa-eye field-icon toggle-password"></span>

                                            </div>

                                        </div>

                                   </div>



                                   <div class="modal-footer col-md-12" style="border: none;padding-bottom: 0;">



                                        <div class="btn-box" style="margin-top: 10px;">

                                            <ul>

                                                <li><button type="submit" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important; margin-bottom:0; ">Save</button></li>

                                                <li><a href="{{url('/broker-agent/agentprofile')}}" class="btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important; margin-left: 15px;"> Cancel </a></li>

                                            </ul>

                                        </div>

                                    </div>

                                </form>

									</div>

									<!-- user rights start -->



                                    <div class="tab-pane {{$active10}}" id="10">

                                <?php

                                $affiliatename = DB::table('Agencyagent')->where('agency_id', Auth::user()->id)->get();

                                ?>

                                <div class="col-md-12 col-sm-12 col-xs-12">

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

                            <!-- agreement license start -->



                            <!-- agent tab -->

                            <div class="tab-pane {{$active9}}" id="9">



                                <?php

                                $affiliatename = DB::table('Agencyagent')->where('agency_id', Auth::user()->id)->get();

                                ?>

                                <div class="col-md-12 col-sm-12 col-xs-12">

                                    <div class="col-md-3 pull-right-add fixed-element">

                                        <!-- <a class="btn btn-primary" href="javascript:void(0)" style="min-width:30px !important;float: right;" data-toggle="modal" data-target="#myModalagentadd">Add Agent</a>-->

                                    </div>

                                    

                                    <div class="table-responsive">

                                        <table class="table table-hover table-bordered dataTable no-footer text-left" id="ConversationDataTableagent">

                                            <thead class="table-thead">

                                                <tr>

                                                    <th width="4%">No.</th>

                                                    <th width="4%">Type</th>

                                                    <th width="20%">Agent / Employee / User ID</th>

                                                    <th width="20%">Name</th>

                                                    <th width="17%">Email</th>

                                                    <th width="17%">Tel. Number</th>

                                                     <th>State</th>

                                                    <th>Expire Date</th>

                                                    <th>View</th>

                                                </tr>

                                            </thead>

                                            <tbody>

                                                @foreach($affiliatename as $key=>$affiliate)

                                                @if($affiliate->usertype=='Agent')

                                                <tr style="background-color:#b9f0b2">

                                                    <td style="text-align:center">{{++$key}}</td>

                                                    <td>{{$affiliate->usertype }}</td>

                                                    <td style="white-space: nowrap;">{{$affiliate->agent_id}}</td>

                                                    <td style="text-align:center;white-space: nowrap;">{{$affiliate->fname}} {{$affiliate->mname}} {{$affiliate->lname}}</td>



                                                    <td style="white-space: nowrap;">{{$affiliate->email}}</td>

                                                    <td  style="white-space: nowrap;">{{$affiliate->telephone1}}</td>

                                                    <td><?php $agentstate = DB::table('AgencyInsurancelicense')->where('agent_id',$affiliate->id)->whereNotNull('state')->get(); 

                                                    $licensestateList = $agentstate->pluck('state')->implode(', '); ?>

                                                    @if($licensestateList)

                                                    <!-- <a class="btn-action agentstatelicense" data-toggle="popover"  data-state="{{$licensestateList}}" >

                                                        <i class="fa fa-eye"></i>

                                                    </a> -->

                                                    <a class="btn-action" data-toggle="popover" title="State" data-placement="top"  

                                                        data-content="{{$licensestateList}}">

                                                        <i class="fa fa-eye"></i>

                                                    </a>

                                                    @endif</td>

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

                                                   

                                                </tr>

                                                @endif

                                                @if($affiliate->usertype=='Employee')

                                                <tr style="background-color:#C4DEFC">

                                                    <td style="text-align:center">{{++$key}}</td>

                                                     <td>{{$affiliate->usertype }}</td>

                                                    <td>{{$affiliate->agent_id}}</td>

                                                    <td style="text-align:center">{{$affiliate->fname}} {{$affiliate->mname}} {{$affiliate->lname}}</td>



                                                    <td>{{$affiliate->email}}</td>

                                                    <td>{{$affiliate->telephone1}}</td>



                                                </tr>

                                                @endif

                                                @if($affiliate->usertype=='User')

                                                <tr style="background-color:#F6CCD1">

                                                    <td style="text-align:center">{{++$key}}</td>

                                                     <td>{{$affiliate->usertype }}</td>

                                                    <td>{{$affiliate->agent_id}}</td>

                                                    <td style="text-align:center">{{$affiliate->fname}} {{$affiliate->mname}} {{$affiliate->lname}}</td>



                                                    <td>{{$affiliate->email}}</td>

                                                    <td>{{$affiliate->telephone1}}</td>



                                                </tr>

                                                @endif

                                                @endforeach

                                        </table>

                                    </div>

                                </div>

                                </div>

								

                            <!-- product tab -->

                            <div class="tab-pane {{$active11}}" id="11">

                                <div class="responsibility-8">

                                    <div id="responsibility">

                                    <div class="col-md-12 col-sm-12 col-xs-12">

                                                <div id="addcontactdetailTableproduct">

                                                    <div class="table-responsive">

                                                        <table class="table table-hover table-bordered dataTable no-footer text-left" id="ContactDataTablebondproduct">

                                                        <div class="add-btns">

                                                         {{-- <a class="btn btn-primary note contact-table pull-right add-button" data-toggle="modal" data-target="#admincontactdetailproduct">Add Product</a> --}}

                                                        

                                                        </div>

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

                                                            // Fetch all the agent_licence_pro records

                                                            $cdetailpro = DB::table('agent_licence_pro')->where('agent_id', Auth::user()->id)->get();

                                                           

                                                         

                                                         

                                                        ?>



                                                            @foreach ($cdetailpro as $index => $commiss)

                                                            

                                                            <tr id="row">

                                                                <td style="text-align:center">{{ $index + 1 }}</td>

                                                                <td>{{ $commiss->typeofinsurance }}</td>

                                                                <td style="text-align:center;">{{ $commiss->state }}</td>

                                                                <td style="text-align:center;">

                                                                @php 

                                                                $product = DB::table('producttypeInsurance')->where('name',$commiss->typeofinsurance)->get();

                                                                @endphp

                                                                <?php  ?>

                           

                                                                <?php  ?>

                                                                    {{-- <a class="btn-action btn-delete deleteproduct" 

                                                                    data-id="{{ $commiss->id }}" 

                                                                    style="background:transparent" 

                                                                    onclick="return confirm('Are you sure you want to delete this item?');" 

                                                                    href="{{ route('agent.brokeragentdeleteproduct', $commiss->id) }}">

                                                                        <i class="fa fa-trash"></i>

                                                                    </a> --}}

                                                                <?php   ?>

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



                            <div class="tab-pane {{$active12}}" id="12">

                                <div class="responsibility-12">

                                    <div id="responsibility">

                                    <input type="hidden" name="tabtoredirect" value="12">

                                    <div id="addCommissionTable" style="margin-top:7px;">

                                        <div class="table-responsive">

                                            <table class="table table-hover table-bordered dataTable no-footer text-left" id="CommissionDataTable">

                                            <div class="add-btns" style="margin-right: 0 ;">

                                            {{-- <a class="btn btn-primary note contact-table pull-right add-button" data-toggle="modal" data-target="#addCommission">Add Represent</a> --}}

                                        </div>

                                                <thead class="table-thead">

                                                    <tr>

                                                        <th style="text-align: center;width:5%">No</th>

                                                        <th style="text-align: center;width:15%">DMI ID</th>

                                                        <th style="width: 55%;">Insurance Company</th>

                                                        <th style="width: 10%;">State</th>

                                                        <th style="text-align: center;width:10%;" class="noExport">Action</th>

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

                                                        <td style=""><a href="javascript:void(0)" onclick="editCommission({{ $commiss->id }})">@if(isset($companyinforee->company_name)){{$companyinforee->company_name}}@endif</a></td>

                                                        <td style="text-align: center">@if(isset($commiss->statename))

                                                            <?php

                                                                $allste = explode(',', $commiss->statename);

                                                                if(count($allste) > 1)

                                                                {   

                                                            ?>



                                                            <!-- <a href="https://domyinsurance.com/live/Ganesh-Admin/insurance" title="Insurance edit page" target="_blank" style="margin-left: 56px;">

                                                                <img src="https://domyinsurance.com/live/storage/insuranceCompanylogo/Conv.png" style="height: 20px; width: 20px; object-fit: contain; margin-left: 10px;" 

                                                                class="go-to-img"></a>-->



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

                                                        

                                                        <td style="text-align:center;">

                                                            <a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="editCommission({{ $commiss->id }})" data-id="{{ $commiss->id }}"><i class="fa fa-eye"></i></a>

                                                            {{-- <a class="btn-action btn-delete" style="background:transparent" 

                                                                onclick="confirmDelete({{ $commiss->id }})" href="#">

                                                                    <i class="fa fa-trash"></i>

                                                                </a> --}}



                                                                <form action="{{ route('brokerageupdateInsCommission', $commiss->id) }}" method="POST" 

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

                                                        <div class="form-group" style="margin-top:5px;">

                                                            <div class="col-md-4 col-xs-12" style="text-align:right;margin-top: 5px;">

                                                                <label for="commission_insurance_company">Insurance Company : </label>

                                                            </div>                                                           

                                                            

                                                            <div class="col-md-6 col-xs-9" style="margin-top:5px;">

                                                                <select class="form-control select2" aria-required="true" aria-invalid="false" name="commission_insurance_company" id="commission_insurance_company">

                                                                    <option value="">--Select--</option>

                                                                    

                                                                    @foreach($InsuranceCompanies as $ins_cmp)

                                                                        

                                                                            <option value="{{ $ins_cmp->id }}">{{ $ins_cmp->company_name }}</option>

                                                                        

                                                                    @endforeach

                                                                   

                                                                </select>

                                                            </div>



                                                            <div class="col-xs-1 purchase_estimate_date-asteriskcommission_insurance_company error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>



                                                        </div>

                                                        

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

                            <!-- member tab -->

                            <div class="tab-pane {{$active13}}" id="13">

                                <div class="responsibility-8">

                                    <div id="responsibility">

                                    <div class="col-md-12 col-sm-12 col-xs-12">

                                        <?php

                                        $activeMembersCount = DB::table('commercial_industry')

                                            ->where('agent',Auth::user()->company_name)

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

                                                        ->where('agent',  Auth::user()->id)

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

                    <div class="tab-pane {{$active16}}" id="16">

                               <?php

                                $eandoins = DB::table('e_and_o_ins')->where('agent_id', Auth::user()->id)->get();

                                ?>

                                <div class="col-md-12 col-sm-12 col-xs-12">

                                    <div class="add-btns">

                                        {{-- <a class="btn btn-primary " href="javascript:void(0)" style="min-width:30px !important;float: right;" data-toggle="modal"  data-target="#MymodalEandOins">Add E & O Ins</a> --}}

                                    </div>



                                    <div class="table-responsive">

                                        <table class="table table-hover table-bordered dataTable no-footer text-left" id="NotesDataTableline12">

                                            <thead class="table-thead">

                                                <tr>

                                                    <th width="4%">No.</th>

                                                    <th width="42%">Company Name</th>

                                                    <th>Coverage Amount</th>

                                                    <th>Policy Start Date</th>

                                                    <th>Policy End Date</th>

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

                                                     

                                                </tr>

                                                @endforeach

                                        </tbody>

                                        </table>

                                    </div>

                                </div>

                    </div>

                            <div class="tab-pane {{$active15}}" id="15">

                                                            

                                <!-- Wholesaler View -->

                                 <div class="add-btns" style="margin-bottom: 6px !important;margin-top: -3px;">

                                    <div>

                                        <!-- Year Filter -->

                                        <div style="margin-bottom: 0px; 

                                                    display: flex; 

                                                    align-items: center; 

                                                    gap: 10px; 

                                                    flex-wrap: wrap; 

                                                    overflow: visible;">  

                                            <span>Filters :</span>

                                            <select id="yearFilter" class="form-control" 

                                                    style="width: 200px; cursor: pointer; position: relative; z-index: 9999;">

                                                <option value="">Select Year</option>

                                                <?php

                                                $currentYear = date("Y");

                                                for ($year = 2020; $year <= $currentYear; $year++) {

                                                    echo "<option value=\"$year\">$year</option>";

                                                }

                                                ?>

                                            </select>



                                            <!-- Type of Policy Filter -->

                                            <input type="text" id="policyTypeFilter" class="form-control" placeholder="Type of Policy" style="width: 200px; position: relative; z-index: 9999;">



                                            <input type="text" id="insuranceCompanyFilter" class="form-control" placeholder="Insurance Company" style="width: 200px; margin-right: 25px; position: relative; z-index: 9999;">

                                        </div>

                                    </div>

                                </div>



                                <!-- <div class="add-btns" style="margin-bottom: -35px !important;margin-top: 10px;">

                                    <div style="">

                                        <div style="margin-bottom: 5px;">

                                            <span style=" display: inline-block;">Filters :</span>

                                            <select id="yearFilter" class="form-control" style="width: 200px; display: inline-block;">

                                                <option value="">Select Year</option>

                                                <?php

                                               /*  $currentYear = date("Y");

                                                for ($year = 2020; $year <= $currentYear; $year++) {

                                                    echo "<option value=\"$year\">$year</option>";

                                                } */

                                                ?>

                                            </select>



                                            <input type="text" id="policyTypeFilter" class="form-control" placeholder="Type of Policy" style="width: 200px;  margin-left: 10px;">



                                            <input type="text" id="insuranceCompanyFilter" class="form-control" placeholder="Insurance Company" style="width: 200px; margin-left: 10px;">

                                        </div>

                                    </div>

                                </div> -->

                                @php $rowNo = 1; @endphp

                                <div id="addpolicyTable">

                                    <div class="table-responsive">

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

                                                    <th style="text-align: center;width: 120px;" class="noExport">Com Rate </th>                                           

                                                    

                                                </tr>

                                            </thead>

                                            <tbody>

                                                <?php

                                                $datains = DB::table('commercial_industry')

                                                    ->where('agent', Auth::user()->id)

                                                    ->get();

                                                $datainsb = DB::table('commercial_bond')

                                                    ->where('agent', Auth::user()->id)

                                                    ->get();

                                                $datainsh = DB::table('commercial_health')

                                                    ->where('agent',Auth::user()->id)

                                                    ->get();

                                                $datainsl = DB::table('commercial_life')

                                                    ->where('agent', Auth::user()->id)

                                                    ->get();

                                                ?>

                                                @if ($datains->isEmpty() && $datainsb->isEmpty() && $datainsh->isEmpty() && $datainsl->isEmpty())

                                                    <tr>

                                                        <td colspan="9" style="text-align: center;">No data available</td>

                                                    </tr>

                                                @else

                                                    @foreach ($datains as $ins)

                                                        <tr>

                                                            <td style="text-align: center;">{{ $rowNo++ }}</td>

                                                            <td style="text-align: center;">



                                                                {{date('m/d/Y',strtotime($ins->effective_date))}}<br>

                                                                {{date('m/d/Y',strtotime($ins->expiry_date))}}



                                                            </td>

                                                            

                                                            <td style="text-align: center;">

                                                            

                                                                {{ $ins->policy_number ?? '' }}



                                                                <br>

                                                            

                                                            <?php

                                                                $polidata = DB::table('cust_commricial_ind')->where('id', $ins->comm_id)->value('ind_name');

                                                                echo $polidata ?? '';

                                                                ?>

                                                               

                                                            </td>

                                                            <td>

                                                                <?php

                                                                    $cdata = DB::table('customers')

                                                                        ->where('id', $ins->member_id)

                                                                        ->select('company_name', 'filename')

                                                                        ->first();



                                                                    if (!empty($cdata)) {

                                                                        // Filename with underline

                                                                        echo '' 

                                                                            . htmlspecialchars($cdata->filename) . 

                                                                            '';

                                                                        

                                                                        // Line break and company name below

                                                                        echo '<br>'

                                                                            . htmlspecialchars($cdata->company_name) . 

                                                                            '';

                                                                    } else {

                                                                        echo '';

                                                                    }

                                                                    ?>

                                                            </td>

                                                            <td>{{ $ins->ins_company ?? '' }}</td>

                                                            <td>{{ $ins->wholseller ?? '' }}</td>

                                                            <td style="text-align: right;">{{ $ins->total_prime ?? '' }}</td>

                                                            

                                                                                                                                                        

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

                                                            $list = DB::table('commercialrate_product')->where('state', $agentData->basic_state)->select('rate')->first(); 

                                                            ?>

                                                            <td style="text-align: center;">

                                                                {{ $list->rate ?? '0.00'}}% 

                                                            </td>

                                                        </tr>

                                                    @endforeach

                                                    @foreach ($datainsb as $ins)

                                                        <tr>

                                                            <td style="text-align: center;">{{ $rowNo++ }}</td>

                                                            <td style="text-align: center;">



                                                                {{date('m/d/Y',strtotime($ins->effective_date))}}<br>

                                                                {{date('m/d/Y',strtotime($ins->expiry_date))}}



                                                            </td>

                                                            

                                                            <td style="text-align: center;">

                                                           

                                                                {{ $ins->policy_number ?? '' }}



                                                                <br>

                                                            

                                                            <?php

                                                                $polidata = DB::table('cust_commricial_bond')->where('id', $ins->comm_id)->value('ind_name');

                                                                echo $polidata ?? '';

                                                                ?>

                                                               

                                                            </td>

                                                            <td>

                                                                <?php

                                                                    $cdata = DB::table('customers')

                                                                        ->where('id', $ins->member_id)

                                                                        ->select('company_name', 'filename')

                                                                        ->first();



                                                                    if (!empty($cdata)) {

                                                                        // Filename with underline

                                                                        echo '' 

                                                                            . htmlspecialchars($cdata->filename) . 

                                                                            '';

                                                                        

                                                                        // Line break and company name below

                                                                        echo ''

                                                                            . htmlspecialchars($cdata->company_name) . 

                                                                            '';

                                                                    } else {

                                                                        echo '';

                                                                    }

                                                                    ?>

                                                            </td>

                                                            <td>{{ $ins->ins_company ?? '' }}</td>

                                                            <td>{{ $ins->wholseller ?? '' }}</td>

                                                            <td style="text-align: right;">{{ $ins->total_prime ?? '' }}</td>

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

                                                            <td style="text-align: center;">{{ $rowNo++ }}</td>

                                                            <td style="text-align: center;">



                                                                {{date('m/d/Y',strtotime($ins->effective_date))}}<br>

                                                                {{date('m/d/Y',strtotime($ins->expiry_date))}}



                                                            </td>

                                                            

                                                            <td style="text-align: center;">

                                                           

                                                                {{ $ins->policy_number ?? '' }}



                                                                <br>

                                                            

                                                            <?php

                                                                $polidata = DB::table('cust_commricial_health')->where('id', $ins->comm_id)->value('ind_name');

                                                                echo $polidata ?? '';

                                                                ?>

                                                               

                                                            </td>

                                                            <td>

                                                                <?php

                                                                    $cdata = DB::table('customers')

                                                                        ->where('id', $ins->member_id)

                                                                        ->select('company_name', 'filename')

                                                                        ->first();



                                                                    if (!empty($cdata)) {

                                                                        // Filename with underline

                                                                        echo '' 

                                                                            . htmlspecialchars($cdata->filename) . 

                                                                            '';

                                                                        

                                                                        // Line break and company name below

                                                                        echo '<br>'

                                                                            . htmlspecialchars($cdata->company_name) . 

                                                                            '';

                                                                    } else {

                                                                        echo '';

                                                                    }

                                                                    ?>

                                                            </td>

                                                            <td>{{ $ins->ins_company ?? '' }}</td>

                                                            <td>{{ $ins->wholseller ?? '' }}</td>

                                                            <td style="text-align: right;">{{ $ins->total_prime ?? '' }}</td>

                                                            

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

                                                            $list = DB::table('commercialrate_product')->where('state', $agentData->basic_state)->select('rate')->first(); 

                                                            ?>

                                                            <td style="text-align: center;">

                                                                {{ $list->rate ?? '0.00'}}% 

                                                            </td>

                                                        </tr>

                                                    @endforeach

                                                    @foreach ($datainsl as $ins)

                                                        <tr>

                                                            <td style="text-align: center;">{{ $rowNo++ }}</td>

                                                            <td style="text-align: center;">



                                                                {{date('m/d/Y',strtotime($ins->effective_date))}}<br>

                                                                {{date('m/d/Y',strtotime($ins->expiry_date))}}



                                                            </td>

                                                            

                                                            <td style="text-align: center;">

                                                           

                                                                {{ $ins->policy_number ?? '' }}



                                                                <br>

                                                            

                                                            <?php

                                                                $polidata = DB::table('cust_commricial_life')->where('id', $ins->comm_id)->value('ind_name');

                                                                echo $polidata ?? '';

                                                                ?>

                                                                

                                                            </td>

                                                            <td>

                                                                <?php

                                                                    $cdata = DB::table('customers')

                                                                        ->where('id', $ins->member_id)

                                                                        ->select('company_name', 'filename')

                                                                        ->first();



                                                                    if (!empty($cdata)) {

                                                                        // Filename with underline

                                                                        echo '' 

                                                                            . htmlspecialchars($cdata->filename) . 

                                                                            '';

                                                                        

                                                                        // Line break and company name below

                                                                        echo '<br>'

                                                                            . htmlspecialchars($cdata->company_name) . 

                                                                            '';

                                                                    } else {

                                                                        echo '';

                                                                    }

                                                                    ?>

                                                            </td>

                                                            <td>{{ $ins->ins_company ?? '' }}</td>

                                                            <td>{{ $ins->wholseller ?? '' }}</td>

                                                            <td style="text-align: right;">{{ $ins->total_prime ?? '' }}</td>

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

                                            var insuranceCompany = $(this).find('td').eq(5).text().toLowerCase(); // Insurance Company column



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



                           <!-- Dues tab -->

                            <div class="tab-pane {{$active5}}" id="5">

                            <form method="POST" action="{{ route('agent.updateStatus', Auth::user()->id) }}">

                                @csrf

                                @method('POST')

                                    <input type="hidden" name="tabtoredirect" value="4">

                                    <div class="form-tab" style="margin-top: 10px;">

                                        <label class="col-md-6">Subscription Access : </label>

                                        <div class="col-lg-6 col-md-6">

                                            <div class="row">

                                                <?php

                                                $getcountdetails = DB::table('Insurancelicense')->where('agent_id', Auth::user()->id)->get()->count();

                                                ?>



                                                <div class="col-md-4 ">

                                              

                                                    <select name="adminstatus" id="adminstatus" class="form-control fsc-input @if (Auth::user()->status == '1') Green @elseif (Auth::user()->status == '2') Hold @else Red @endif">

                                                        <option value="" class="Orange">Select</option>

                                                        <option value="0" class="Red" @if(Auth::user()->status=='0') selected @endif>Inactive</option>

                                                        <option value="2" class="Hold" @if(Auth::user()->status=='2') selected @endif>Hold</option>

                                                        <option value="1" class="Green" @if(Auth::user()->status=='1') selected @endif>Active</option>

                                                    </select>

                                                </div>





                                            </div>

                                        </div>

                                    </div>

                                    <div class="form-tab">

                                        <div class="col-md-offset-2">



                                            <div class="btn-box" style="margin-top: 10px;">

                                                <button type="submit" class="btn_new_save" style="margin-bottom: 0;padding:0px !important; width:78px !important; height:26px !important">Save</button>

                                                <a href="{{url('/broker-agent/agentprofile')}}" class="btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important; margin-left: 15px;"> Cancel </a>

                                                <!-- <button type="button" class="btn btn-primary1 btn_new_update_email" style="width:30%;" id="update_email">Update Email</button> -->

                                            </div>

                                        </div>

                                    </div>

                                </form>

                            </div>

                            <!-- history tab -->

                           <div class="tab-pane {{$active7}}" id="7">

                                <div class="responsibility-8">

                                    <div id="responsibility">

                                    </div>

                                </div>

                                <?php $comm = DB::table('commercial_industry')->where('agent',Auth::user()->id)->get();

                                      $bond = DB::table('commercial_bond')->where('agent',Auth::user()->id)->get();

                                      $health = DB::table('commercial_health')->where('agent',Auth::user()->id)->get(); 

                                      $life = DB::table('commercial_life')->where('agent',Auth::user()->id)->get(); ?>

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

                                 <div class="add-btns" style="margin-bottom: -35px !important;margin-top: 0px;">

                                    <div>

                                        <div style="margin-bottom: 0px; 

                                                    display: flex; 

                                                    align-items: center; 

                                                    gap: 10px; 

                                                    flex-wrap: wrap; 

                                                    overflow: visible;">  

                                            <span>Filters :</span>

                                            <select id="yearFilters" class="form-control" style="width: 200px; cursor: pointer; position: relative; z-index: 9999;">

                                                <option value="">Select Year</option>

                                                 @foreach($years as $year)

                                                    <option value="{{ $year }}">{{ $year }}</option>

                                                 @endforeach

                                            </select>

                                            <input type="text" id="policyTypeFilters" class="form-control" placeholder="Type of Policy" style="width: 200px; position: relative; z-index: 9999;">

                                            <input type="text" id="insuranceCompanyFilters" class="form-control" placeholder="Insurance Company" style="width: 200px; margin-right: 25px; position: relative; z-index: 9999;">

                                        </div>

                                    </div>

                                </div>

                                <!-- <div class="add-btns" style="margin-bottom: -35px !important;margin-top: 10px;">

                                    <div style="">

                                        <div style="margin-bottom: 5px;">

                                             <span style=" display: inline-block;">Filters :</span>

                                            <select id="yearFilters" class="form-control" style="width: 200px; display: inline-block;">

                                                <option value="">Select Year</option>

                                                 @foreach($years as $year)

                                                    <option value="{{ $year }}">{{ $year }}</option>

                                                 @endforeach

                                            </select>

                                            <input type="text" id="policyTypeFilters" class="form-control" placeholder="Type of Policy" style="width: 200px; display: inline-block; margin-left: 0px;">

                                            <input type="text" id="insuranceCompanyFilters" class="form-control" placeholder="Insurance Company" style="width: 200px; display: inline-block; margin-right: 25px;">

                                        </div>

                                    </div>

                                </div> -->

                        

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

                                                    <th style="text-align: center;width: 120px;" class="noExport">Transaction Date </th>                                           

                                                    

                                                </tr>

                                            </thead>

                                            <tbody>

                                                <?php

                                                $datains = DB::table('commercial_industry')

                                                    ->where('agent', Auth::user()->id)

                                                    ->get();

                                                $datainsb = DB::table('commercial_bond')

                                                    ->where('agent', Auth::user()->id)

                                                    ->get();

                                                $datainsh = DB::table('commercial_health')

                                                    ->where('agent', Auth::user()->id)

                                                    ->get();

                                                $datainsl = DB::table('commercial_life')

                                                    ->where('agent', Auth::user()->id)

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

                                                            

                                                                {{ $ins->policy_number ?? '' }}



                                                                <br>

                                                            

                                                            <?php

                                                                $polidata = DB::table('cust_commricial_ind')->where('id', $ins->comm_id)->value('ind_name');

                                                                echo $polidata ?? '';

                                                                ?>

                                                                

                                                            </td>

                                                            <td>

                                                                <?php

                                                                    $cdata = DB::table('customers')

                                                                        ->where('id', $ins->member_id)

                                                                        ->select('company_name', 'filename')

                                                                        ->first();



                                                                    if (!empty($cdata)) {

                                                                        // Filename with underline

                                                                        echo '' 

                                                                            . htmlspecialchars($cdata->filename) . 

                                                                            '';

                                                                        

                                                                        // Line break and company name below

                                                                        echo '<br>'

                                                                            . htmlspecialchars($cdata->company_name) . 

                                                                            '';

                                                                    } else {

                                                                        echo '';

                                                                    }

                                                                    ?>

                                                            </td>

                                                            <td>{{ $ins->ins_company ?? '' }}</td>

                                                            <td>{{ $ins->wholseller ?? '' }}</td>

                                                            <td style="text-align: right;">{{ $ins->total_prime ?? '' }}</td>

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

                                                           

                                                                {{ $ins->policy_number ?? '' }}



                                                                <br>

                                                            

                                                            <?php

                                                                $polidata = DB::table('cust_commricial_bond')->where('id', $ins->comm_id)->value('ind_name');

                                                                echo $polidata ?? '';

                                                                ?>

                                                                

                                                            </td>

                                                            <td>

                                                                <?php

                                                                    $cdata = DB::table('customers')

                                                                        ->where('id', $ins->member_id)

                                                                        ->select('company_name', 'filename')

                                                                        ->first();



                                                                    if (!empty($cdata)) {

                                                                        // Filename with underline

                                                                        echo '' 

                                                                            . htmlspecialchars($cdata->filename) . 

                                                                            '';

                                                                        

                                                                        // Line break and company name below

                                                                        echo '<br>'

                                                                            . htmlspecialchars($cdata->company_name) . 

                                                                            '';

                                                                    } else {

                                                                        echo '';

                                                                    }

                                                                    ?>

                                                            </td>

                                                            <td>{{ $ins->ins_company ?? '' }}</td>

                                                            <td>{{ $ins->wholseller ?? '' }}</td>

                                                            <td style="text-align: right;">{{ $ins->total_prime ?? '' }}</td>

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

                                                           

                                                            {{ $ins->policy_number ?? '' }}



                                                            <br>

                                                        

                                                        <?php

                                                            $polidata = DB::table('cust_commricial_health')->where('id', $ins->comm_id)->value('ind_name');

                                                            echo $polidata ?? '';

                                                            ?>

                                                          

                                                            </td>

                                                            <td>

                                                                <?php

                                                                    $cdata = DB::table('customers')

                                                                        ->where('id', $ins->member_id)

                                                                        ->select('company_name', 'filename')

                                                                        ->first();



                                                                    if (!empty($cdata)) {

                                                                        // Filename with underline

                                                                        echo '' 

                                                                            . htmlspecialchars($cdata->filename) . 

                                                                            '';

                                                                        

                                                                        // Line break and company name below

                                                                        echo '<br>'

                                                                            . htmlspecialchars($cdata->company_name) . 

                                                                            '';

                                                                    } else {

                                                                        echo '';

                                                                    }

                                                                    ?>

                                                            </td>

                                                            <td>{{ $ins->ins_company ?? '' }}</td>

                                                            <td>{{ $ins->wholseller ?? '' }}</td>

                                                            <td style="text-align: right;">{{ $ins->total_prime ?? '' }}</td>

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

                                                            

                                                                {{ $ins->policy_number ?? '' }}



                                                                <br>

                                                            

                                                            <?php

                                                                $polidata = DB::table('cust_commricial_life')->where('id', $ins->comm_id)->value('ind_name');

                                                                echo $polidata ?? '';

                                                                ?>

                                                                

                                                            </td>

                                                            <td>

                                                                <?php

                                                                    $cdata = DB::table('customers')

                                                                        ->where('id', $ins->member_id)

                                                                        ->select('company_name', 'filename')

                                                                        ->first();



                                                                    if (!empty($cdata)) {

                                                                        // Filename with underline

                                                                        echo '' 

                                                                            . htmlspecialchars($cdata->filename) . 

                                                                            '';

                                                                        

                                                                        // Line break and company name below

                                                                        echo '<br>'

                                                                            . htmlspecialchars($cdata->company_name) . 

                                                                            '';

                                                                    } else {

                                                                        echo '';

                                                                    }

                                                                    ?>

                                                            </td>

                                                            <td>{{ $ins->ins_company ?? '' }}</td>

                                                            <td>{{ $ins->wholseller ?? '' }}</td>

                                                            <td style="text-align: right;">{{ $ins->total_prime ?? '' }}</td>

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

                                                                <td style="text-align:center">{{ $ins->transactiondate ?? '' }}

                                                                </td>



                                                        </tr>

                                                    @endforeach

                                                @endif

                                            </tbody>

                                        </table>

                                    </div>

                                </div>

                                  <div style="margin-bottom: 15px;">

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

                            <!-- agreement/license -->

                            <div class="tab-pane {{$active6}}" id="6" style="padding: 5px 0px !important;">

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

                                        <div class="tab-pane {{$conversation_tablice}}" id="conversationlice">



                                            <div class="col-md-12 col-sm-12 col-xs-12">

                                            <form method="POST" id="editAgentForm" action="{{ route('agent.updatebusiness', Auth::user()->id) }}" enctype="multipart/form-data">

                                                @csrf

                                                @method('POST')

                                                <input type="hidden" name="tabtoredirect" value="6">

                                                    <div class="form-tab-title">

                                                        <h4>Business License</h4>

                                                    </div>

                                                    <?php



                                                    if (!empty(Auth::user()->physical_city) || !empty(Auth::user()->physical_state)) {

                                                    ?>

                                                        <div class="federal_tabs_main">

                                                            <div class="federal_tabs {{ $errors->has('business_license_jurisdiction') ? ' has-error' : '' }}">

                                                                <div class="federal_tab federal_bl_juris form-tab ">

                                                                    <label class="control-label col-lg-4 col-md-6" style="font-size:15px;">Business License Jurisdiction :</label>

                                                                    <div class="col-lg-3 col-md-6">

                                                                        <select type="text" class="form-control " id="type_form3" name="business_license_jurisdiction">

                                                                            <option value="">Select</option>

                                                                            <!-- <option value="City" @if(Auth::user()->business_license_jurisdiction=='City') selected @endif>City</option> -->

                                                                            <option value="County" @if(Auth::user()->business_license_jurisdiction=='County') selected @endif>County</option>

                                                                        </select>

                                                                        @if ($errors->has('business_license_jurisdiction'))

                                                                        <span class="help-block">

                                                                            <strong>{{ $errors->first('business_license_jurisdiction') }}</strong>

                                                                        </span>

                                                                        @endif

                                                                    </div>

                                                                </div>



                                                                <div class="federal_tab federal_bl_city form-tab ">

                                                                    <!-- <label id="city-change" class="control-label col-lg-4 col-md-6" style="display:none;float:left;">City :</label> -->

                                                                    <label id="county-change" class="control-label col-lg-4 col-md-6">County :</label>

                                                                    <div class="col-lg-3 col-md-6">

                                                                    <select name="business_license" id="business_license" class="form-control">

                                                                        <option value="">Select</option>

                                                                        @foreach($taxstate as $v)

                                                                            <option value="{{ $v->county }}" @if($v->county == Auth::user()->business_license) selected @endif>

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



                                                                <div class="federal_tab federal_bl_city form-tab ">

                                                                    <!-- <label id="city-change1" class="control-label col-lg-4 col-md-6" style="display:none;float:left;">City # :</label> -->

                                                                    <label id="county-change1" class="control-label col-lg-4 col-md-6">Countycode # :</label>

                                                                    <div class="col-lg-3 col-md-6">

                                                                        <input name="business_license1" placeholder="" value="{{ Auth::user()->business_license1}}" type="text" id="business_license1" class="form-control" readonly/>

                                                                        @if ($errors->has('business_license1'))

                                                                        <span class="help-block">

                                                                            <strong>{{ $errors->first('business_license1') }}</strong>

                                                                        </span>

                                                                        @endif

                                                                    </div>

                                                                </div>



                                                                <div class="federal_tab federal_bl_lic form-tab ">

                                                                    <label id="county-change1" class="control-label col-lg-4 col-md-6">License # :</label>

                                                                    <div class="col-lg-3 col-md-6">

                                                                        <input name="business_license3" placeholder="" value="{{ Auth::user()->business_license3}}" type="text" id="business_license3" class="form-control" />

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

                                                                        <input type="text" class="form-control opendate" id="due_date7" name="due_date2" value="{{Auth::user()->due_date2}}">

                                                                        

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

                                                                                        <img src="{{ asset('/public/uploadlicense/' .Auth::user()->type_of_agreement) }}"  id="preview-image" style="max-width: 150px; margin-top: 10px;">

                                                                                    </div> -->

                                                                        <!-- </label> -->

                                                                    </div>

                                                                </div>



                                                            <div class="federal_tabs">

                                                                <div class="federal_tab federal_bl_juris"></div>

                                                                <div class="federal_tab federal_bl_city"></div>

                                                                <div class="federal_tab federal_bl_city"></div>

                                                                @if(isset(Auth::user()->bu_licdnsefile))

                                                                <div class="federal_tab federal_bl_lic" style="float: right;">

                                                                    <a style="display:block;" href="{{Auth::user()->bu_licdnsefile}}" target="_blank" class="btn btn-view-license openBtn Pro-btn btn-yellow">View License</a>

                                                                    <!--<a href="javascript:void(0);" class="btn btn-success Pro-btn">Renew Now</a>-->

                                                                </div>

                                                                @endif

                                                                

                                                            </div>



                                                            <div class="form-tab">

                                                                <div class="btn-box">

                                                                    <ul>

                                                                        <li><button type="submit" class="btn_new_save" style="margin-bottom: 0;padding:0px !important; width:78px !important; height:26px !important">Save</button></li>

                                                                        <li><a href="{{url('/broker-agent/agentprofile')}}" class="btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important;margin-left: 15px;"> Cancel </a></li>

                                                                    </ul>

                                                                    

                                                                </div>

                                                            </div>

                                                        </div>

                                                    <?php } else { ?>



                                                        <h2 style="text-align: center;">

                                                Please Fill Out First Physical Location Address

                                                <a href="{{ url('Ganesh-Admin/agent/' . Auth::user()->id . '/edit?tab=1') }}" title="" class="new-box">

                                                    <img src="{{ s3_public_url('storage/insuranceCompanylogo/Conv.png') }}" class="go-img" style="width: 30px; height: 30px; margin-left:40px">

                                                </a>

                                            </h2>

                                                       

                                                    <?php } ?>

                                                </form>



                                                <script>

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

                                                </script>



                                            </div>

                                        </div>



                                        <div class="tab-pane {{$notes_tablice}}" id="notelice">

                                            <div class="col-md-12 col-sm-12 col-xs-12">

                                                <div class="clear"></div>

                                                

                                                <div class="table-responsive">

                                                    <table class="table table-hover table-bordered dataTable no-footer text-left" id="NotesDataTableline2">

                                                    <div class="add-btn">

                                                        <a class="btn btn-primary note contact-table pull-right add-button" id="AgentNotelic" data-toggle="modal" data-target="#myModalnoteslic">Add Insurance License</a>

                                                    </div>

                                                        <thead class="table-thead">

                                                            <tr>

                                                                <th>No.</th>

                                                                <th>State</th>

                                                                <th>Profession</th>

                                                                <th>Type of License</th>

                                                                <th>License #</th>

                                                                <th>Effective Date</th>

                                                                <th>Expire  Date</th>

                                                               

                                                                <th style="min-width: 80px;" class="noExport">Action</th>

                                                            </tr>

                                                        </thead>

                                                        <tbody>

                                                            <?php

                                                            $Insurancelicense = DB::table('Insurancelicense')->where('agent_id', Auth::user()->id)->get();

                                                            $i = 1;

                                                            foreach ($Insurancelicense as $key => $value) {

                                                            ?>

                                                                <tr>

                                                                    <td style="text-align:center">{{$i}}

                                                                    </td>

                                                                    <td >{{$value->state}}

                                                                    </td>

                                                                    <td >{{$value->profession}}

                                                                    </td>

                                                                    <td >{{$value->typeoflicense}}

                                                                    </td>

                                                                    <td style="text-align:center">{{$value->license}}

                                                                    </td>

                                                                    <td style="text-align:center">{{$value->effectivedate}}

                                                                    </td>

                                                                    <td style="text-align:center">{{$value->duedate}}

                                                                    </td>

                                                                    

                                                                    <td style="display: flex; justify-content: center;">

                                                                        <?php

                                                                        if (!empty($value->licensename)) {



                                                                        ?>

                                                                            <a href="{{ s3_public_url('storage/Licensepdf/' . $value->licensename) }}" target="_blank"><i class="fa fa-eye" style="font-size:24px; margin: 0;"></i></a>

                                                                        <?php } ?>

                                                                        <a class="btn-action btn-view-edit getempuserConv" style="background:transparent" href="javascript:void(0)" onclick="getConvrsationsheetinli({{$value->id}})" data-id="{{$value->id}}"><i class="fa fa-edit"></i></a>

                                                                        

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



                                                                            $record = DB::table('agent_licence_pro')->where('agent_id',Auth::user()->id)->whereIn('typeofinsurance', $insuranceTypes)->get();



                                                                            if (count($record) == 0) { 

                                                                            ?>

                                                                        <a class="btn-action btn-delete" style="background:transparent" onclick="if(confirm('Are you sure, You want to delete this record')) {event.preventDefault();document.getElementById('delete-id-{{$value->id}}').submit();} else{event.preventDefault();}" href="{{route('brokerinsurancelidestroy',$value->id)}}"><i class="fa fa-trash"></i></a>

                                                                        <form action="{{ route('brokerinsurancelidestroy',$value->id) }}" method="post" style="display:none" id="delete-id-{{$value->id}}">

                                                                            {{csrf_field()}} {{method_field('POST')}}

                                                                        </form>

                                                                         <?php }else{ ?>

                                                                         <a class="btn-action btn-delete" style="background:transparent"href="#" data-toggle="modal" data-target="#UserrightsModaldelete"><i class="fa fa-trash"></i></a>

                                                                      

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

                                        </div>

                                        <div class="tab-pane {{$Agreement_tablice}}" id="Agreement">



                                            <div class="clearfix"></div>

                                            <div class="col-md-12 col-sm-12 col-xs-12" style="padding: 0;">

                                                <div class="clear"></div>

                                                

                                                <div class="table-responsive">

                                                    <table class="table table-hover table-bordered dataTable no-footer text-left" id="NotesDataTableline1">

                                                    <div class="add-btns" style="position: relative;z-index: 99;">

                                                        <a class="btn btn-primary note contact-table pull-right add-button" id="AgentNotelic" data-toggle="modal" data-target="#myModalnoteslicagree">Add Agreement</a>

                                                    </div>

                                                        <thead class="table-thead">

                                                            <tr>

                                                                <th>No.</th>

                                                                <th>Name</th>

                                                                <th>Document</th>

                                                                <th style="min-width:80px;" class="noExport">Action</th>

                                                            </tr>

                                                        </thead>

                                                        <tbody>

                                                            <?php

                                                            $Insuranceagreement = DB::table('Agent_agreement')->where('agent_id', Auth::user()->id)->get();

                                                            $i = 1;

                                                            foreach ($Insuranceagreement as $key => $value) {

                                                            ?>

                                                                <tr>

                                                                    <td style="text-align:center">{{$i}}

                                                                    </td>

                                                                    <td style="text-align:center">{{$value->agreement_name}}

                                                                    </td>

                                                                    <td style="text-align:center"> <a href="{{ s3_public_url('storage/agreement_documents/' . $value->agreement_documents) }}" target="_blank"><i class="fa fa-eye" style="font-size:24px;"></i></a></td>

                                                                    <td style="display: flex; justify-content: center;">

                                                                        <a class="btn-action btn-view-edit getempuserConv" style="background:transparent" href="javascript:void(0)" onclick="getAgent_agreementtinli({{$value->id}})" data-id="{{$value->id}}"><i class="fa fa-edit"></i></a>

                                                                        <a class="btn-action btn-delete" style="background:transparent" onclick="if(confirm('Are you sure, You want to delete this record')) {event.preventDefault();document.getElementById('delete-id-{{$value->id}}').submit();} else{event.preventDefault();}" href="{{route('brokerAgreementdestroy',$value->id)}}"><i class="fa fa-trash" style="margin: 0;"></i></a>

                                                                        <form action="{{ route('brokerAgreementdestroy',$value->id) }}" method="post" style="display:none" id="delete-id-{{$value->id}}">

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









                            <!-- main -->

						</div>

                        

					</div>

					

				</div>

			</div>

		</div>





        <div class="modal fade" id="addShareholdermodel" tabindex="-1" role="dialog" aria-labelledby="addShareholdermodel" aria-hidden="true">

                    <div class="modal-dialog" role="document" style="max-width: 600px;">  

                        <div class="modal-content">

                            <div class="modal-header">

                                <h3 class="modal-title modal-heading" id="exampleModalLabel"><b>Add Shareholder / Officer Information</b></h3>

                                <button type="button" class="close close-btn" data-dismiss="modal" id="addShareholdermodel" style="position: absolute;float: right;top: 22px !important;">×</button>

                            </div>



                            <form method="post" class="form-horizontal" id="agen_info_form" enctype="multipart/form-data" action="{{ route('admin.brokershareinformations',Auth::user()->id) }}">



                                {{csrf_field()}}

                                <div class="modal-body" style="width: 100%;">



                                    <div class="row">



                                        <input type="hidden" name="agent_id" id="agent_id" value="{{Auth::user()->id}}">

                                        <div class="col-xs-12">

                                            <div class="form-group" >



                                                <label class="col-md-3 control-label">First Name <span class="star-required"></span></label>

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

                                                <input type="text" class="form-control opendate agent6 opendate datepicker" placeholder="MM/DD/YYYY" name="effective_date" id="effective1" value="" required>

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



                            <form method="post" class="form-horizontal" id="agen_info_form" enctype="multipart/form-data" action="{{ route('admin.updatebrokershareinformations', Auth::user()->id) }}">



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

                                                    <input type="checkbox" class="check add-c" style="opacity:60;width:15px;height:15px;" name="agent_orignalissue" id="agent_orignalissue" value="Yes" onchange="updateCheckboxValue1(this)">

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

                                                    <input type="text" class="form-control opendate datepicker"  name="effective_date" id="effective_date" value="" placeholder="MM/DD/YYYY" required>

                                                    <input type="text" class="form-control opendate agent6 opendate datepicker"  name="effective_date" id="effective1" value="" required>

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



<div id="myModalcustomershseetedit" class="modal fade" role="dialog" style="z-index: 1050;">

    <div class="modal-dialog" style="max-width:800px !important; width:100%">

        <form method="post" id="UpdateConversation" action="{{route('agentupdatecoversationsheetedit')}}" class="form-horizontal" enctype="multipart/form-data">

            {{csrf_field()}}

            <input type="hidden" name="cs_id" id="connotes_id" value="">

            <!-- Modal content-->

            <div class="modal-content">

                <div class="modal-header">

                    <span class="pull-left col-md-4 modal-heading" style=" ">{{Auth::user()->agent_id}}</span>

                    <h4 class="modal-title col-md-4 modal-heading" style=" ">Edit Conversation Sheet</h4>

                    @if(Auth::user()->usertype=='Agency')

                    <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{Auth::user()->company_name}}</span>

                    @else

                    <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{Auth::user()->fname}} @if(Auth::user()->mname) {{Auth::user()->mname}} @endif {{Auth::user()->lname}}</span>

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

                            

                                    <!-- <input type="hidden" id="editagentbrokerid" name="editagentbrokerid" value> -->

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

                                <div class="col-md-9" style="">

                                    <select class="form-control" name="editagentbrokerid" id="editagentbrokerid" readonly style="pointer-events:none;appearance:none;">

                                        <option value="">Select</option>

                                        @foreach($agentBroker as $agt)

                                        <option value="{{$agt->id}}" @if($agt->id == Auth::user()->id) selected @endif>{{$agt->company_name}} </option>

                                        @endforeach

                                    </select>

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

                                    <div class="col-md-9 " bis_skin_checked="1">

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



<div id="myModalnoteslicagree" class="modal fade" role="dialog">

    <div class="modal-dialog" style="max-width: 600px;">

        <form method="post" id="addNotes" action="{{route('brokeraddAgreement')}}" class="form-horizontal" enctype="multipart/form-data">

            {{csrf_field()}}

            <input type="hidden" id="moduletoredirect_note" name="agent_id" value="{{Auth::user()->id}}">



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

                            <div class="col-md-12">

                                <label class="col-md-3 col-xs-12 control-label">Agreement Name :</label>

                                <div class="col-md-8">

                                    <input type="text" id="agreement_name" class="form-control-insu" name="agreement_name" placeholder="Agreement name" required>

                                </div>

                                <div class="col-lg-1 purchase_estimate_date-asteriskagreement_name error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                              

                            </div>

                        </div>

                        <div class="form-tab">

                          

                            <div class="col-md-12  upload-btn">

                                <label class="col-md-3 col-xs-12 control-label">Docuemtns :</label>

                                <div class="col-md-8" style="margin-top:5px;">

                                    <label class="upload-box" style="background-color: #0f5387; padding: 7px !important; color: #fff; border-radius: 4px; cursor: pointer;">

                                        Browse for File...

                                        <input type="file" class="form-control image form-control-insu" id="image" accept="image/*" name="agreement_documents" value="" required aria-required="true">

                                    </label>

                                    <!-- Image Preview Area -->

                                    <div id="preview-container" style="margin-top: 10px;">

                                        <img id="imagePreview" src="#" alt="Image Preview" style="height: 140px; width: 150px; display: none; border: 1px solid #ddd; border-radius: 4px;"/>

                                    </div>

                                </div>



                               

                                <div class="col-lg-1 purchase_estimate_date-asteriskimage error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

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



<div id="myModalnoteslic" class="modal fade" role="dialog" style="padding-right: 0 !important;">

    <div class="modal-dialog" style="max-width: 600px;">

        <form method="post" id="addNotes" action="{{route('brokeraddnotesrelatedinlice')}}" class="form-horizontal" enctype="multipart/form-data">

            {{csrf_field()}}

            <input type="hidden" id="moduletoredirect_note" name="agent_id" value="{{Auth::user()->id}}">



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

                                        <label class="col-md-3 col-sm-3 col-xs-12 control-label">Country:</label>

                                        <div class="col-md-8">

                                            <select name="agentlince_country" id="agentlince_country" data-country="" class="form-control" placeholder="State" required>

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

                                        <label class="col-md-3 col-sm-3 col-xs-12 control-label">State:</label>

                                        <div class="col-md-8"> 

                                        <select name="state" id="profession_state" class="form-control-insu profession_state1" placeholder="State">

                                            @foreach($allstate as $allstlist)

                                            <option value="{{$allstlist->code}}" <?php if ($allstlist->code == Auth::user()->basic_state) : ?> selected="selected" <?php endif; ?>>{{$allstlist->code}}</option>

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

                                            // Define all possible professions

                                            $allProfessions = ['Life', 'Health', 'Property-Casualty'];



                                            // Fetch professions associated with the agent

                                            $agentProfessions = DB::table('Insurancelicense')

                                                ->where('agent_id', Auth::user()->id)

                                                ->pluck('profession')

                                                ->toArray();



                                            // Remove agent-associated professions from the dropdown options

                                            $filteredProfessions = array_diff($allProfessions, $agentProfessions);

                                            ?>



                                            <select 

                                                class="form-control-insu" 

                                                id="profession" 

                                                name="profession[]" 

                                                multiple="multiple" 

                                                required>

                                                <?php foreach ($filteredProfessions as $profession): ?>

                                                    <option value="<?= $profession ?>"><?= $profession ?></option>

                                                <?php endforeach; ?>

                                            </select>

                                        </div>

                                        <div class="col-lg-1 purchase_estimate_date-asteriskprofession error" style="color:red;padding: 0px;">

                                            <i class="fa fa-asterisk"></i>

                                        </div>

                                    </div>

                                    @if(Auth::user()->usertype == 'Agent')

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

                                        <label class="col-md-3 col-sm-3 col-xs-12 control-label">Effective Date :</label>

                                        <div class="col-md-8">

                                            <input name="effectivedate" placeholder="effectivedate" value="" type="text" id="profession_eff_date" class="form-control-insu effective_date1 opendate datepicker" required>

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

                                        <input name="duedate" placeholder="Expire Date" value="" type="text" id="profession_due_date1" class="form-control-insu effective_date1 opendate profession_due_dates datepicker" required>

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



<div id="myModalnotesliceditagrement" class="modal fade" role="dialog">

    <div class="modal-dialog" style="max-width: 750px;">

        <form method="post" id="addNotes" action="{{route('brokerupdateagreement')}}" class="form-horizontal" enctype="multipart/form-data">

            {{csrf_field()}}

            <input type="hidden" id="agrement_id" name="agrement_id" value="">

            <input type="hidden" id="moduletoredirect_note" name="agent_id" value="{{Auth::user()->id}}">

            <!-- Modal content-->

            <div class="modal-content" style=" padding: 0 !important;">

                <div class="modal-header icon-header">

                    <span class="pull-left col-md-4 modal-heading" style=" ">{{Auth::user()->agent_id}}</span>

                    <h4 class="modal-title col-md-4 modal-heading" style=" ">Edit Agreement</h4>

                    @if(Auth::user()->usertype=='Agency')

                    <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{Auth::user()->company_name}}</span>

                    @else

                    <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{Auth::user()->fname}} @if(Auth::user()->mname) {{Auth::user()->mname}} @endif {{Auth::user()->lname}}</span>

                    @endif

                    <button type="button" class="close close-btn" data-dismiss="modal" id="CloseNoteModal" style="position: absolute;float: right;right: 0;">×</button>

                </div>

                <div class="modal-body" style="width:100%;">

                    <div style="max-width:700px; margin:0px auto;">

                        <div class="form-tab">

                            <div class="col-md-12">                               

                                <label class="col-md-3 col-xs-12 control-label ws-n">Agreement Name :</label>

                                <div class="col-md-8">

                                    <input type="text" id="editagreement_name" class="form-control-insu" name="agreement_name" placeholder="agreement name">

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

        <form method="post" id="addNotes" action="{{route('brokerupdatecoversationsheetedit')}}" class="form-horizontal" enctype="multipart/form-data">

            {{csrf_field()}}

            <input type="hidden" id="liceince_id" name="liceince_id" value="">

            <input type="hidden" id="moduletoredirect_note" name="agent_id" value="{{Auth::user()->id}}">

            <!-- Modal content-->

            <div class="modal-content" style="padding: 0 !important;">

                <div class="modal-header icon-header">



                    <span class="pull-left col-md-4 modal-heading" style=" ">{{Auth::user()->agent_id}}</span>

                    <h4 class="modal-title col-md-4 modal-heading" style=" ">Edit Insurance License</h4>

                    @if(Auth::user()->usertype=='Agency')

                    <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{Auth::user()->company_name}}</span>

                    @else

                    <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{Auth::user()->fname}} @if(Auth::user()->mname) {{Auth::user()->mname}} @endif {{Auth::user()->lname}}</span>

                    @endif

                    <button type="button" class="close close-btn" data-dismiss="modal" id="CloseNoteModal" style="position: absolute;float: right;right: 0;">×</button>

                </div>

                <div class="modal-body" style="width:100%;padding-bottom: 0;">

                    <div style=" margin:0px auto;">

                        <div class="form-tab">

                            <div class="col-md-12">

                                <div class="row">

                                    <div class="col-md-12">

                                        <label class="col-md-3 col-sm-3 col-xs-12 control-label">State:</label>

                                        <div class="col-md-8">

                                            <select name="state" id="lice_state" class="form-control-insu" placeholder="State">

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

                                        <label class="col-md-3 col-sm-3 col-xs-12 control-label">Profession:</label>

                                        <div class="col-md-8">

                                        <select name="profession[]" id="lice_profess" class="form-control-insu select2" multiple>

                                            <option  value="">Select</option>

                                            <option value="Life">Life</option>

                                            <option value="Health">Health</option>

                                            <option value="Property-Casualty">Property & Casualty</option>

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

                                            <input type="text" id="Insurance_lic" class="form-control-insu" name="license" placeholder="License">

                                        </div>

                                    </div>



                                </div>

                            </div>

                        </div>

                      

                        <div class="form-tab">



                            <div class="col-md-12">



                                <div class="row">

                                    <div class="col-md-12">

                                        <label class="col-md-3 col-sm-3 col-xs-12 control-label">Effective Date :</label>

                                        <div class="col-md-8">

                                            <input name="effectivedate" placeholder="effectivedate" value="" type="text" id="lices_eff_date" class="form-control-insu effective_date1 opendate">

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

        <script>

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

    </div>

</div>



<div id="addContact" class="modal fade" role="dialog">

    <div class="modal-dialog">



    <!-- Modal content-->

    <div class="modal-content note">

        <div class="modal-header">

            <span class="pull-left col-md-4 modal-heading" style=" ">{{Auth::user()->agent_id}}</span>

            <h4 class="modal-title col-md-4 modal-heading" style=" ">Add Contact</h4>

            @if(Auth::user()->usertype=='Agency')

            <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{Auth::user()->company_name}}</span>

            @else

            <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{Auth::user()->fname}} @if(Auth::user()->mname) {{Auth::user()->mname}} @endif {{Auth::user()->lname}}</span>

            @endif



            <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>

        </div>

        <form action="" method="post">

            {{ csrf_field() }} 

            <input type="hidden" id="dmiagent_id" value="{{Auth::user()->agent_id}}">

            <input type="hidden" id="agents_id" value="{{Auth::user()->id}}">

            <div class="modal-body" style="width: 100%;">

                

                <div class="form-tab name-box">

                    <label class="col-md-3">Name : <span class="star-required"></span></label>

                    <div class="col-md-9">

                        <div class="row">

                            <div class="col-md-2 col-xs-2">



                                <select name="typename" id="typename1" onchange="checkasterisk('typename1')" class="form-control">

                                     <option value="">Sel.</option>

                                    <option value="mr">Mr.</option>

                                    <option value="mrs">Mrs.</option>

                                    <option value="miss">Miss.</option>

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

                                <input type="text" name="mname" id="mname1" class="form-control" maxlength="1" placeholder="Middle">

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

                            

                            <div class="col-xs-1 business_no-asterisk error" style="padding:0px; color: red;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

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

                                $statenamelist = DB::table('statemaster')->where('countrycode', Auth::user()->basic_country)->get()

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

            <span class="pull-left col-md-4 modal-heading" style=" ">{{Auth::user()->agent_id}}</span>

            <h4 class="modal-title col-md-4 modal-heading" style=" ">Edit Contact</h4>

            <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{Auth::user()->fname}} @if(Auth::user()->mname) {{Auth::user()->mname}} @endif {{Auth::user()->lname}}</span>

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

                                    $statenamelist = DB::table('statemaster')->where('countrycode', Auth::user()->basic_country)->get()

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



    <div id="admincontactdetailproduct" class="modal" role="dialog">

    <div class="modal-dialog" style="max-width:600px;">

        <!-- Modal content -->

        <div class="modal-content note">

            <div class="modal-header">

                <span class="pull-left col-md-4 NoteTitleLeft">{{Auth::user()->agent_id}}</span>

                <h4 class="modal-title col-md-5" style=" "> Add Product Detail</h4>

                <span class="pull-right col-md-3 NoteTitleRight" style=" text-align:right;">{{Auth::user()->fname}} {{Auth::user()->lname}}</span>

                <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>

            </div>



            <form id="primaryAddcontactproduct11111" action="" method="post">

                {{csrf_field()}}

                <div class="modal-body" style="width:100%;">

                    <div class="form-tab">

                        <label class="control-label col-md-4">Type of Product <span class="star-required"></span>:</label>

                        <div class="col-md-8">

                            <div class="row">

                                <div class="col-md-10">

                                    <?php

                                    $insuranceProfessionsag = DB::table('Insurancelicense')

                                        ->where('agent_id', Auth::user()->id)

                                        ->select('profession', 'state')

                                        ->get();

                                       

                                        $existingInsurances = DB::table('agent_licence_pro')

                                    ->where('agent_id', Auth::user()->id)

                                    ->pluck('typeofinsurance')->toArray();



                                    ?>



                                    <select type="text" class="form-control txtOnly select2" id="typeofinsurance" name="typeofinsurance" required>

                                        <option value="">Select</option>

                                        <?php

                                         foreach ($insuranceProfessionsag as $insurance) {

                                            $profession = $insurance->profession;

                                            $state = $insurance->state;

                                           

                                            // Check if the profession already exists in the existing 'typeofinsurance' values

                                            if ($profession === 'Property-Casualty') {

                                                if (!in_array('Personal Line', $existingInsurances)) {

                                                    echo '<option value="Personal Line" data-state="' . $state . '">Personal Line</option>';

                                                }

                                                if (!in_array('Commercial Line', $existingInsurances)) {

                                                    echo '<option value="Commercial Line" data-state="' . $state . '">Commercial Line</option>';

                                                }

                                                if (!in_array('Bond', $existingInsurances)) {

                                                    echo '<option value="Bond" data-state="' . $state . '">Bond</option>';

                                                }

                                            }

                                            if ($profession === 'Health') {

                                                if (!in_array('Health', $existingInsurances)) {

                                                    echo '<option value="Health" data-state="' . $state . '">Health</option>';

                                                }

                                            }

                                            if ($profession === 'Life') {

                                                if (!in_array('Life', $existingInsurances)) {

                                                    echo '<option value="Life" data-state="' . $state . '">Life</option>';

                                                }

                                                if (!in_array('Annuity', $existingInsurances)) {

                                                    echo '<option value="Annuity" data-state="' . $state . '">Annuity</option>';

                                                }

                                            }

                                        }

                                        ?>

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

                <input type="hidden" id="agent_id" name="agent_id" value="{{Auth::user()->id}}">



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



<!--Modal Notes Start-->

<div id="myModalnotesedit" class="modal fade" role="dialog" style="z-index: 1050;">

    <div class="modal-dialog" style="max-width:800px !important; width:100%">

        <form method="post" id="saveNotes" action="{{route('agentupdatenotesheet')}}" class="form-horizontal" enctype="multipart/form-data">

            {{csrf_field()}}



            <input type="hidden" name="edit_notes_id" id="edit_notes_id" value="">

            <!-- Modal content-->

            <div class="modal-content">

                <div class="modal-header">

                    <span class="pull-left col-md-4 modal-heading" style=" ">{{Auth::user()->agent_id}}</span>

                    <h4 class="modal-title col-md-4 modal-heading" style=" ">Edit Note</h4>

                    <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{Auth::user()->fname}} @if(Auth::user()->mname) {{Auth::user()->mname}} @endif {{Auth::user()->lname}}</span>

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

                                                <option value="EE-User">Employee / User</option>

                                                <option value="Insurance Company">Insurance Company</option>

                                                <option value="Customer">Customer</option>

                                                <option value="Agent/Agency" selected>Agent/Agency</option>

                                            </select>

                                            <input type="hidden" id="editnote_type_user_edit" name="editnote_type_user_edit" value>

                                        </div>

                                    </div>

                                <!-- </div> -->

                            </div>



                            <input type="hidden" id="editnoteemployeeuserid" name="editnoteemployeeuserid" value>

                            <input type="hidden" id="editnoteinsurancecompanyid" name="editnoteinsurancecompanyid" value>

                            <input type="hidden" id="editnotecustomerid" name="editnotecustomerid" value>



                            <div class="form-group" id="noteagentbrokerid">

                                    <label class="control-label col-md-3 text-right"><strong>Agent / Agency:</strong></label>

                                    <div class="col-md-9" style="pointer-events:none">

                                        <select class="form-control" name="editnoteagentbrokerid" id="editnoteagentbrokerid" readonly style="pointer-events:none;appearance:none;">

                                            <option value="">Select</option>

                                           

                                            @foreach($agentBroker as $agt)

                                        <option value="{{$agt->id}}" @if($agt->id == Auth::user()->id) selected @endif>{{$agt->company_name}} </option>

                                        @endforeach

                                        </select>

                                    </div>

                            </div>



                            <div class="form-group">

                                <label class="control-label col-md-3 text-right"><strong>Subject: <span class="star-required"></span></strong></label>

                                <div class="col-md-7">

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

		<!-- model notes end -->



    <div id="editCommission1231" class="modal fade" role="dialog">

        <div class="modal-dialog" style="max-width: 700px;">



            <!-- Modal content-->

            <div class="modal-content note" style="max-width:700px;">

                <div class="modal-header icon-header">

                    <span class="pull-left col-md-4" style=" ">{{Auth::user()->agent_id}}</span>

                    <h4 class="modal-title col-md-4" style=" ">Edit Represent</h4>

                    @if(Auth::user()->usertype=='Agency')

                    <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{Auth::user()->company_name}}</span>

                    @else

                    <span class="pull-right col-md-4 modal-heading" style=" text-align:right;">{{Auth::user()->fname}} @if(Auth::user()->mname) {{Auth::user()->mname}} @endif {{Auth::user()->lname}}</span>

                    @endif

                    <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>

                </div>

                <form method="post" id="addCommissionForm1234" action="{{ route('edit.brokereditCommissionInfoagem') }}">

                 <input type="hidden" id="bisineidget" name="businessidupdate">

                    {{ csrf_field() }}

                    <input type="hidden" name="agentid" value="{{Auth::user()->agent_id}}">

                    <input type="hidden" id="compnydata">

                    <div class="modal-body " style="width: 100%;">

                        <div class="form-group" style="margin-top:5px;">



                       <?php

                    $Insurancelicenses = DB::table('Insurancelicense')

                        ->where('agent_id', Auth::user()->agent_id)

                        ->get();

                    ?>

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



                        <<div class="form-group" style="margin-top:5px;">

                            <div class="col-md-4 col-xs-12" style="text-align:right;margin-top: 5px;">

                                <label for="commission_note">Insurance Company : </label>

                            </div>

                            <div class="col-md-6 col-xs-12" style="margin-top:5px;">

                                <select class="form-control valid select2" aria-required="true" aria-invalid="false" name="commission_insurance_company" id="edit_commission_insurance_company123">

                                    <option value="">--Select--</option>

                                

                                </select>

                            </div>



                            <div class="col-md-1 col-xs-2 ">

                                <a class="" href="{{ url('employee/insurancecompany/create')}}" title="Work Status - Share Ledger">

                                    <img src="{{ s3_public_url('images/Jump_Icon.png')}}" class="shareIcon" style="width: 25px; height: 25px; object-fit:contain;"><span class="redirectText"></span>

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

                                <a class="" href="https://domyinsurance.com/live/Ganesh-Admin/insurance/create" title="Work Status - Share Ledger">

                                    <img src="{{ asset('/public/images/Jump_Icon.png')}}" class="shareIcon" style="width: 25px; height: 25px; object-fit:contain;"><span class="redirectText"></span>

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



                                <select name="statename[]" multiple id="stateoldRepresentedit" class="form-control fsc-input select2">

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

<div class="modal fade" id="myModalagentlicduedate" role="dialog">



<div class="modal-dialog" style="width:20% !important;">



    <!-- Modal content-->



    <div class="modal-content">



        <div class="modal-header">



        



            <h4 class="modal-title" style="margin-left: 92px;">

            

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

<script>

	$("#company_telphone").mask("(999) 999-9999");

	$("#company_zip").mask("99999");

	$("#company_tel_ext").mask("99999");

	$("#company_fax").mask("(999) 999-9999");

	$("#zip").mask("99999");

	$("#telephone").mask("(999) 999-9999");

	$("#telephone_ext").mask("99999");

	$("#telephone2").mask("(999) 999-9999");

	$("#telephone2_ext").mask("99999");

	$("#fax").mask("(999) 999-9999");

	$("#contact_number").mask("(999) 999-9999");

	$("#federal_id").mask("99-9999999");

</script>



<!-- get With Whom -->

<script>

                $('#editagentbrokerid').on('change', function () {

         var cid = $("#editagentbrokerid").val();

       

            $.ajax({

               type: "POST",

               data: {

                  _token: '{{ csrf_token() }}', 

                  id: cid

               },

               url: "{{route('brokergetwithwhomagent')}}",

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

               url: "{{route('brokergetwithwhomagentnote')}}",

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

        var agent_id = "{{Auth::user()->id}}";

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

                window.location.href = '{{url ("broker-agent/agentprofile?tab=4") }}/edit?tab=4';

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

    </script>



<script>

//var date = $('#company_tel_ext').val();

$('#company_tel_type').on('change', function() {



if(this.value=='Office')

{

	//alert('gg');

document.getElementById('company_tel_ext').removeAttribute('readonly');

$('#company_tel_ext').val();

}

else

{

document.getElementById('company_tel_ext').readOnly =true;

$('#company_tel_ext').val('');

}

})

</script>



<script>

$('#telephone_type').on('change', function() {

if(this.value=='Office')

{

	//alert('gg');

document.getElementById('telephone_ext').removeAttribute('readonly');

$('#telephone_ext').val();

}

else

{

document.getElementById('telephone_ext').readOnly =true;

$('#telephone_ext').val('');

}

})

</script>

<script>

$('#telephone2_type').on('change', function() {

if(this.value=='Office')

{

	//alert('gg');

document.getElementById('telephone2_ext').removeAttribute('readonly');

$('#telephone2_ext').val();

}

else

{

document.getElementById('telephone2_ext').readOnly =true;

$('#telephone2_ext').val('');

}

})

</script>



<script>

        $(document).ready(function() {

            $('#savebtn').bootstrapValidator({

                // Your bootstrapValidator options go here

            }).on('success.form.bv', function(e) {

                e.preventDefault();

                location.reload();

            });



            $('#savebtn').click(function(event) {

                event.preventDefault();

                $('#savebtn').data('bootstrapValidator').validate();

                if ($('#savebtn').data('bootstrapValidator').isValid()) {

                    location.reload();

                }

            });

        });

    </script>	



<script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-validator/0.4.5/js/bootstrapvalidator.min.js"></script>



<script>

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

var i = 1;



$('select[name*="agent_position[]"]').change(function() {

    var selectedOptions = $('select option:selected'); 

    $('select option').removeAttr('disabled');

    selectedOptions.each(function() {        

        var value = this.value; 

        if (value !== ''){           

        var id = $(this).parent('select[name*="agent_position[]"]').prop('id');		

        var options = $('select[name*="agent_position[]"]:not(#' + id + ') option[value=' + value + ']');

        options.prop('disabled', 'true');

 if (value == 'CEO'){

$(".agent_position option[value='Sec']").remove();

}

else if(value == 'CFO')

{

$(".agent_position option[value='Sec']").remove();

}

else if(value != 'CFO')

{

$(".agent_position").append('<option value="Sec">CEO / CFO / Sec.</option>');

}

else if(value != 'CEO')

{

$(".agent_position").append('<option value="Sec">CEO / CFO / Sec.</option>');

}

else

{

//

}

        }

else

{



}

    });

});



</script>



<script>

$('#state_of_formation').on('change', function() {

  //  alert( this.value ); // or $(this).val()

  if(this.value == "") {

    $('#legal_name1').show();

    $('#legal_name').hide();

  } else {

    $('#legal_name1').hide();

    $('#legal_name').show();

  }

});

</script>

<script>

   $(document).ready(function(){

$(document).on('change','.state_of_formation', function()

   	{

   		var id = $(this).val();

   		$.get('{!!URL::to('getcontrol')!!}?id='+id, function(data)

   		{ 

              $('#contact_number1').empty();

              $.each(data, function(index, subcatobj)

   		   {

   			   $('#contact_number1').val(subcatobj.controlname);

   		   })

   

   		});

   			

   	});

   });





</script>



<script>

$(document).on("change", ".numeric1", function() {



    var sum = 0; 

    $(".numeric1").each(function(){

	sum += +$(this).val().replace("%", "");

	var num = parseFloat($(this).val());

        $(this).val(num.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",")+"%");

        //$(".numeric2").val(num.toFixed(2)); 

    });

if(sum > 100)

{

$(".total").val(sum.toFixed(2)+"%");

$('.btn-primary1').addClass("disabled");

}

else if(sum < 100)

{

$(".total").val(sum.toFixed(2)+"%");

$('.btn-primary1').addClass("disabled");

}

else if(sum = 100)

{

$(".total").val(sum.toFixed(2)+"%");

$('.btn-primary1').removeClass("disabled");

}

else

{

$(".total").val(sum.toFixed(2)+"%");

$('.btn-primary1').removeClass("disabled");

}

});

</script>



<script> 

	function FillBilling(f) { 

		if(f.billingtoo.checked == true) { f.agent_fname2.value = f.agent_fname.value; f.agent_mname2.value = f.agent_mname.value; f.agent_lname2.value = f.agent_lname.value; } } 

</script>



<script>

	

	 $(".effective_date").datepicker();



	 $("#due_date1").datepicker();



	 $("#due_date2").datepicker();



	 $(".Expiredate").datepicker();

	 

	 $("#due_date").datepicker();

	 



	var room = 1;

function education_fields() {

 

    room++;

    var objTo = document.getElementById('education_fields')

    var divtest = document.createElement("div");

	divtest.setAttribute('class', 'form-group removeclass'+room);

    divtest.innerHTML = "<div class='share_tabs'><div class='share_tab share_firstn'><input type='text' class='form-control-insu' name='agent_fname1[]' placeholder='First Name'></div><div class='share_tab share_m'><input type='text' class='form-control-insu' name='agent_mname1[]' placeholder='M'></div><div class='share_tab share_lastn'><input type='text' class='form-control-insu' name='agent_lname1[]' placeholder='Last Name'></div><div class='share_tab share_position'><select name='agent_position[]' id='' class='form-control-insu'><option value=''>Position</option><option value='CEO'>CEO</option><option value='CFO'>CFO</option><option value='Secretary'>Secretary</option><option value='Sec'>CEO / CFO / Sec.</option></select></div><div class='share_tab share_persentage'><input class='form-control-insu numeric1' name='agent_per[]' placeholder='' type='text'></div><div class='share_tab share_date'><input type='text' class='effective_date Expiredate form-control-insu' name='effective_date[]' placeholder='Effective Date'></div><div class='share_remove'><input name='conid[] value='' type='hidden' placeholder='' id='conid' class='textonly form-control' /><button class='btn btn-danger'style='color:white' type='button' onclick='remove_education_fields("+ room +");'>Remove </button></div></div>";

	var rdiv = 'removeclass'+room;

	//var rdiv1 = 'Schoolname'+room;

    

    objTo.appendChild(divtest)

	$(".effective_date").datepicker();

}

   function remove_education_fields(rid) {

	   $('.removeclass'+rid).remove();

   }

  

   

 </script>





<script>

   function showDiv(elem){ 

      if(elem.value == 'S Corporation ( Form-1120S)'){ 



$('#due_date').val('March 15th <?php echo date('Y');?>');

   }

else if(elem.value == 'C Corporation ( Form-1120)'){ //alert();

        $('#due_date').val('March 15th <?php echo date('Y');?>');

   }



   else

   {

   document.getElementById('hidden_div').style.display = "block";

   }

   }

</script>



<script>

   $(document).ready(function(){

   	$(document).on('change','#typeofservice', function()

   	{

   		//console.log('htm');

   		var id = $(this).val();

   		$.get('{!!URL::to('/faderal')!!}?id='+id, function(data)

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

   });

</script>



	

	<script type="text/javascript">

		$(document).ready(function(){

			var maxField = 5;

			//Input fields increment limitation

			var addButton = $('#add_row');

			//Add button selector

			var wrapper = $('.insu_tabs');

			//Input field wrapper

			var fieldHTML = "<div class='insu_tabs'><div class='insu_tab insu_state'><label>State :</label><select name='' id='' class='form-control-insu' placeholder='State'><option value='GA'>GA</option><option value='AK'>AK</option><option value='AS'>AS</option><option value='AZ'>AZ</option><option value='AR'>AR</option><option value='CA'>CA</option><option value='CO'>CO</option><option value='CT'>CT</option><option value='DE'>DE</option><option value='DC'>DC</option><option value='FM'>FM</option><option value='FL'>FL</option><option value='GA'>GA</option><option value='GU'>GU</option><option value='HI'>HI</option><option value='ID'>ID</option><option value='IL'>IL</option><option value='IN'>IN</option><option value='IA'>IA</option><option value='KS'>KS</option><option value='KY'>KY</option><option value='LA'>LA</option><option value='ME'>ME</option><option value='MH'>MH</option><option value='MD'>MD</option><option value='MA'>MA</option><option value='MI'>MI</option><option value='MN'>MN</option><option value='MS'>MS</option><option value='MO'>MO</option><option value='MT'>MT</option><option value='NE'>NE</option><option value='NV'>NV</option><option value='NH'>NH</option><option value='NJ'>NJ</option><option value='NM'>NM</option><option value='NY'>NY</option><option value='NC'>NC</option><option value='ND'>ND</option><option value='MP'>MP</option><option value='OH'>OH</option><option value='OK'>OK</option><option value='OR'>OR</option><option value='PW'>PW</option><option value='PA'>PA</option><option value='PR'>PR</option><option value='RI'>RI</option><option value='SC'>SC</option><option value='SD'>SD</option><option value='TN'>TN</option><option value='TX'>TX</option><option value='UT'>UT</option><option value='VT'>VT</option><option value='VI'>VI</option><option value='VA'>VA</option><option value='WA'>WA</option><option value='WV'>WV</option><option value='WI'>WI</option><option value='WY'>WY</option></select></div><div class='insu_tab insu_type_l'><label>Type of License :</label><select type='text' class='form-control-insu'><option value=''>Select</option><option value=''>Life</option><option value=''>Health</option><option value=''>Life & Health</option><option value=''>Property & Casualty</option></select></div><div class='insu_tab insu_licen_id'><label>License # :</label><input type='text' class='form-control-insu' placeholder='' ></div><div class='insu_tab insu_license'><label>License ?? :</label><select type='text' class='form-control-insu'><option value=''>Select</option><option value=''>Agent</option><option value=''>Broker</option><option value=''>Company Name</option></select></div><div class='insu_tab insu_expire'><label>Expire Date :</label><input type='text' class='form-control-insu Expiredate' placeholder='' ></div><div class='insu_tab insu_notes'><label>Notes :</label><input type='text' class='form-control-insu' placeholder='' ></div><div class='insu_tab insu_remove'><button id='delete_row' type='button' class='removebtn btn-danger'>Remove</button></div>";

			//New input field html 

			var x = 1;

			//Initial field counter is 1

			$(addButton).click(function(){

				//Once add button is clicked

				if(x < maxField){

				//Check maximum number of input fields

				x++;

				//Increment field counter

				$(wrapper).append(fieldHTML);

				// Add field html

				}

			}

			);

			$(wrapper).on('click', '#delete_row', function(e){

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



		var table = $('#ConversationDataTable').DataTable({  

                    dom: 'frtlip', 

                    columnDefs: [{

                        searchable: true,

                        orderable: true,

                        targets: 0

                    }],

                    order: [[0, 'asc']],

            });



            



            var table = $('#ContactDataTable').DataTable({  

            dom: 'frtlip',

            columnDefs: [{

                searchable: true,

                orderable: true,

                targets: 0

            }],

            order: [[0, 'asc']],

            buttons: [

                        {

                            extend: 'copyHtml5',

                            text: '<img src="{{ s3_public_url('admincss/img/icon_copy.png') }}">',

                            titleAttr: 'Copy',

                            exportOptions: {

                                columns: "thead th:not(.noExport)"

                            }

                        },

                        {

                            extend: 'excelHtml5',

                            text: '<img src="{{ s3_public_url('admincss/img/icon_xlsx.png') }}">',

                            titleAttr: 'Excel',

                            exportOptions: {

                                columns: "thead th:not(.noExport)"

                            }

                        },

                        {

                            extend: 'csvHtml5',

                            text: '<img src="{{ s3_public_url('admincss/img/icon_csv.png') }}">',

                            titleAttr: 'CSV',

                            exportOptions: {

                                columns: "thead th:not(.noExport)"

                            }

                        },

                        {

                            extend: 'pdfHtml5',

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



        var table = $('#ConversationDataTableagentright').DataTable({  

            dom: 'frtlip',

            columnDefs: [{

                searchable: true,

                orderable: true,

                targets: 0

            }],

            order: [[0, 'asc']],

            buttons: [

                        {

                            extend: 'copyHtml5',

                            text: '<img src="{{ s3_public_url('admincss/img/icon_copy.png') }}">',

                            titleAttr: 'Copy',

                            exportOptions: {

                                columns: "thead th:not(.noExport)"

                            }

                        },

                        {

                            extend: 'excelHtml5',

                            text: '<img src="{{ s3_public_url('admincss/img/icon_xlsx.png') }}">',

                            titleAttr: 'Excel',

                            exportOptions: {

                                columns: "thead th:not(.noExport)"

                            }

                        },

                        {

                            extend: 'csvHtml5',

                            text: '<img src="{{ s3_public_url('admincss/img/icon_csv.png') }}">',

                            titleAttr: 'CSV',

                            exportOptions: {

                                columns: "thead th:not(.noExport)"

                            }

                        },

                        {

                            extend: 'pdfHtml5',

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



        /* var table = $('#formationtable').DataTable({  

                    dom: 'frtlip', 

                    columnDefs: [{

                        searchable: true,

                        orderable: true,

                        targets: 0

                    }],

                    order: [[0, 'asc']],

            }); */



</script>

<!-- <link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/jquery.dataTables.min.css">

<script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script> -->

<script type="text/javascript">

        $(document).ready(function() {  

            var table = $('#NotesDataTableline2').DataTable({     

                dom: 'frtlip', 

                "columnDefs": [{

                    "searchable": true,

                    "orderable": true,

                    "targets": 0

                }],

                "order": [[0, 'asc']],  

            });



            var table = $('#NotesDataTableline1').DataTable({     

                dom: 'frtlip', 

                "columnDefs": [{

                    "searchable": true,

                    "orderable": true,

                    "targets": 0

                }],

                "order": [[0, 'asc']],  

            });



            var table = $('#ContactDataTablebondproduct').DataTable({     

                dom: 'frtlip',   

                "columnDefs": [{

                    "searchable": true,

                    "orderable": true,

                    "targets": 0

                }],

                "order": [[0, 'asc']],  

            });



            var table = $('#otherno').DataTable({

                dom: 'frtlip',  

                "columnDefs": [{

                    "searchable": true,

                    "orderable": true,

                    "targets": 0

                }],

                "order": [[0, 'asc']], 

            });



            var table = $('#CommissionDataTable').DataTable({    

                dom: 'frtlip', 

                "columnDefs": [{

                    "searchable": true,

                    "orderable": true,

                    "targets": 0

                }],

                "order": [[0, 'asc']],  

            });



            var table = $('#ConversationDataTableagent').DataTable({   

                dom: 'frtlip', 

                "columnDefs": [{

                    "searchable": true,

                    "orderable": true,

                    "targets": 0

                }],

                "order": [[0, 'asc']],  

            });

            

            var table = $('#Conversationtable').DataTable({     

                dom: 'frtlip', 

                "columnDefs": [{

                    "searchable": true,

                    "orderable": true,

                    "targets": 0

                }],

                "order": [[0, 'asc']],  

            });



            var table = $('#NotesDataTableline12').DataTable({   

                dom: 'frtlip', 

                "columnDefs": [{

                    "searchable": true,

                    "orderable": true,

                    "targets": 0

                }],

                "order": [[0, 'asc']],  

            });



            var table = $('#appointmenttable').DataTable({   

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



            var table = $('#policyDataTable').DataTable({

           

           dom: 'frtlip', 

           "columnDefs": [{

               "searchable": true,

               "orderable": true,

               "targets": 0

           }],

           "order": [[0, 'asc']] 

         });



            var table2 = $('#historyDataTable').DataTable({     

                dom: 'frtlip', 

                "columnDefs": [{

                    "searchable": true,

                    "orderable": true,

                    "targets": 0

                }],

                "order": [[1, 'asc']],  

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



            var table = $('#memberDataTable').DataTable({   

                dom: 'frtlip', 

                "columnDefs": [{

                    "searchable": true,

                    "orderable": true,

                    "targets": 0

                }],

                "order": [[0, 'asc']],  

            });



            /* var table = $('#NotesDataTableline1').DataTable({   

                dom: 'frtlip', 

                "columnDefs": [{

                    "searchable": true,

                    "orderable": true,

                    "targets": 0

                }],

                "order": [[0, 'asc']],  

            }); */



            



            

        });

</script>

<script>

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

        type: "POST",

        url: "{{ route('editcoversationsheet') }}",

        data: { id: id },

        success: function (data) {

            //console.log(data);

             var conversationData = data[0];

            let rawDate = data[0]['creattiondate']; // Assuming rawDate is in a format like 'Y-m-d' or similar

            let formattedDate = new Date(rawDate).toLocaleDateString('en-US'); // Converts to m/d/Y format

            

            $('#con_date').val(formattedDate);

            //$('#con_date').val(data[0]['creattiondate']);

                $('#con_day').val(conversationData['day']);

                $('#con_time').val(conversationData['time']);

                $("#type_user_edit_conversation option[value='" + data[0]['type_user'] + "']").prop("selected",

                    true);

                $("#conrelatedname_edit_conversation option[value='" + data[0]['conrelatedname'] + "']").prop(

                    "selected", true);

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



            // Show modal

            $('#myModalcustomershseetedit').modal('show');

        },

        error: function (xhr) {

            console.error("An error occurred: ", xhr.responseText);

            alert("Failed to fetch conversation details. Please try again.");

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



    let url = "{{ route('deletecoversationsheets', ['id' => ':id']) }}";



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





     function getNotesheet(id){

    $.ajaxSetup({

    headers: {

    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

    }

    });

    $.ajax({

    type: "post",

            url: "{{ route('editnotesheet') }}",

            data: {id:id},

            success: function(data)

            {

//                console.log(data);return;

                let rawDate = data['creattiondate']; // Assuming rawDate is in a format like 'Y-m-d' or similar

                        let formattedDate = new Date(rawDate).toLocaleDateString('en-US'); // Converts to m/d/Y format

            

            $('#note_date').val(formattedDate);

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

                            url: "{{route('brokergetwithwhomagentnote')}}",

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

    document.getElementById('due_date').addEventListener('input', function (e) {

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



        document.getElementById('due_date1').addEventListener('input', function (e) {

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



        document.getElementById('due_date2').addEventListener('input', function (e) {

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



        document.getElementById('due_date3').addEventListener('input', function (e) {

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

      

</script> 

<script>

    $(document).on('click', '#addContactInfo', function () {

    var dmi_agent_id = $('#dmiagent_id').val();

    var agent_id = $('#agents_id').val();

    var typename = $('#typename1').val();

    var fname = $('#fname1').val();

    var mname = $('#mname1').val();

    var lname = $('#lname1').val();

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

   



    var billingcity = $('#billingcityedit').prop('checked') ? 1 : 0;

    var billingtelephone = $('#billingtelephoneedit').prop('checked') ? 1 : 0;

    var billingemail = $('#billingemailedit').prop('checked') ? 1 : 0;

    var billingcontact = $('#billingcontactedit').prop('checked') ? 1 : 0;



    if (typename == "" || fname == "" || lname == "") {

        alert("Please Fill All Required Fields");

        return false;

    }



    $.ajaxSetup({

        headers: {

            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

        }

    });



    $.ajax({

        url: "{{ route('broker.addbrokerContactInfo') }}",

        type: "POST",

        data: {

            dmi_agent_id: dmi_agent_id,

            agent_id: agent_id,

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

            billingcontact: billingcontact,

            billingcity: billingcity,

            billingtelephone: billingtelephone,

            billingemail: billingemail,

        },

        success: function (response) {

                if (response.success) {

                // Redirect to the specified URL

                window.location.href = response.redirect_url;

                }

                $('#editContact').modal('hide');

                alert(response.message);

                location.reload(); // Reload the page

             else {

                alert('Something went wrong!');

            }

        },

        error: function (xhr, status, error) {

            console.error(xhr.responseText);

        }

    });

});







        $(document).on('click', '#editContactInfo', function() {

            var editcontactid = $('#editcontactid').val();

            var agent_id = $('#agents_id').val();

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

                    url: "{{ route('agent.updatebrokerContactInfo') }}",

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

                                window.location.href = "{{ url('broker-agent/agentprofile?tab=2') }}";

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

 

    

</script>

<script>

    $(document).ready(function(){

        $('.remove_button_bankdetail').click(function(e){

            e.preventDefault();

            var shareholderId = $(this).data('id');

            var token = "{{ csrf_token() }}";



            if(confirm("Are you sure you want to delete this record?")){

                $.ajax({

                    url: "{{ route('admin.brokershareinformationdeletes', ['agent' => Auth::user()->id]) }}",  // Ensure correct route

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

                   



                    $('.edit_button_agentdetail').click(function(e){

                        e.preventDefault();

                        var shareholdereditId = $(this).data('id');

                        $('#agentid').val(shareholdereditId);



                        // Fetch shareholder details using AJAX

                        $.ajax({

                            url: "{{ route('admin.getbrokershareinformation', ['id' => ':id']) }}".replace(':id', shareholdereditId),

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

                

</script>



<script type="text/javascript">

    function getContact(id) {

        $.ajaxSetup({

            headers: {

                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

            }

        });

        $.ajax({

            type: "post",

            url: "{{ route('editbrokerContactInfo') }}",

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



    $(document).on('click', '.toggle-password', function () {

    $(this).toggleClass("fa-eye fa-eye-slash");

    

    var input = $($(this).attr("toggle"));

    

    if (input.length) {

        var type = input.attr("type") === "password" ? "text" : "password";

        input.attr("type", type);

    } else {

        console.error("Input not found for toggle:", $(this).attr("toggle"));

    }

});

    </script>

<script>

    $('#physical_county').on('change', function () {

        var selectedCounty = $(this).val();



        if (selectedCounty) {

            $.ajax({

                url: "{{ route('brokerget.county.code') }}",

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

        $(document).on('change', '#business_license', function() {

            var selectedCounty = $(this).val();

            if (selectedCounty) {

            $.ajax({

                url: "{{ route('brokerget.county.codes') }}",

                type: "POST",

                data: {

                    county: selectedCounty,

                    _token: "{{ csrf_token() }}"

                },

                success: function (response) {

                    $('#business_license1').val(response.countycode); 

                },

                error: function () {

                    alert('Failed to fetch county code');

                }

            });

        } else {

            $('#business_license1').val(''); 

        }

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

    $('#agreement_name').keyup(function(e) {

        $('.purchase_estimate_date-asteriskagreement_name').hide();

    });

    $('#image').change(function(e) {

        $('.purchase_estimate_date-asteriskimage').hide();

    });

    $('#profession_state1').change(function(e) {

        $('.purchase_estimate_date-asteriskprofession_state1').hide(); 

    });

    $('#profession').change(function(e) {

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

</script>



<script>

function deleteCertificate(agentId, certType) {

    if (confirm('Are you sure you want to delete this certificate?')) {

        fetch("{{ route('admin.deleteCertificatebroker', ':agent') }}".replace(':agent', agentId), {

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

            url: "{{ route('brokereditcoversationsheetinli') }}",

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

                const licensePath = `{{ s3_public_url('storage/Licensepdf') }}/${data['returnValue']['licensename']}`;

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

                $('#editagreement_name').val(data['returnValue']['agreement_name']);

                /* $('#editagreement_documents').html(data['returnValue']['agreement_documents']); */

                if (data['returnValue']['agreement_documents']) {

                const licensePath = `{{ s3_public_url('storage/agreement_documents') }}/${data['returnValue']['agreement_documents']}`;

                $('#preview-imags').attr('src', licensePath).show();

            } else {

                $('#preview-imags').hide();

            }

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

    </script>

<script>

    $(document).ready(function() {

        $('#AgentNote').on('click', function() {

            $('.NoteTitleLeft').html('{{Auth::user()->agent_id}}');

            <?php

            if (Auth::user()->usertype == "Agency") { ?>

                $('.NoteTitleRight').html('{{Auth::user()->company_name}}');

            <?php } else { ?>

                $('.NoteTitleRight').html('{{Auth::user()->fname}} {{Auth::user()->mname}} {{Auth::user()->lname}}');

            <?php } ?>

            $('#notetype_user').val('Agent/Agency');

            $('#notetype_user').attr('style', 'pointer-events:none;appearance:none;');

            $('#notetype_user').attr('readonly', 'readonly');

            $('#noteagentbrokerid').show();

            $('#noteagentagency').val("{{Auth::user()->id}}");

            $('#noteagentagency').attr('style', 'pointer-events:none;appearance:none;');

            $('#noteagentagency').attr('readonly', 'readonly');

            $('#moduletoredirect_note').val('agent');

        });



        $('#AgentNotelic').on('click', function() {



            <?php

            if (Auth::user()->usertype == "Agency") { ?>

                $('.NoteTitleRight').html('{{Auth::user()->company_name}}');

            <?php } else { ?>

                $('.NoteTitleRight').html('{{Auth::user()->fname}} {{Auth::user()->mname}} {{Auth::user()->lname}}');

            <?php } ?>

            $('.NoteTitleLeft').html('{{Auth::user()->agent_id}}');



            $('#notetype_user').val('Agent/Agency');

            $('#notetype_user').attr('style', 'pointer-events:none;appearance:none;');

            $('#notetype_user').attr('readonly', 'readonly');

            $('#noteagentbrokerid').show();

            $('#noteagentagency').val("{{Auth::user()->id}}");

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

            $.get('{!!URL::to('

                getcount ')!!}?id=' + id + '&state=' + selectedCountry,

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

                url: "{{ route('agent.brokeraddagentproductlice') }}",

                type: "POST",

                data: formData, // Send the serialized form data

                success: function(response) {

                    if(response.data) {

                        alert(response.message);

                        window.location.href = '{{ url("broker-agent/agentprofile?tab=11") }}';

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

    </script>

<script>

    $('#addCommissionInfo').click(function () {

    var valid = $('#addCommissionForm').valid();

    if (valid) {

        var ins_id = $('#adminformId').val();

        var commission_insurance_company = $('#commission_insurance_company').val();

        var commission_type_of_billing = $('#commission_type_of_billing').val();

        var ins_commission_rate = $('#ins_commission_rate').val();

        var commission_note = $('#commission_note').val();

        var commission_state = $('#stateoldRepresent').val(); // assumes it's a multi-select



        if (!commission_insurance_company || commission_insurance_company === '') {

            alert("Please Fill All Required Field");

            return false;

        }



        $.ajaxSetup({

            headers: {

                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

            }

        });



        $.ajax({

            url: "{{ route('agent.brokeraddagentInsCommissionInfo') }}",

            type: "POST",

            data: {

                id: ins_id,

                commission_insurance_company: commission_insurance_company,

                commission_type_of_billing: commission_type_of_billing,

                ins_commission_rate: ins_commission_rate,

                commission_note: commission_note,

                commission_state: commission_state,

            },

            success: function (response) {

                // Optional success alert

                alert(response.message);



                // Redirect to tab 12

                window.location.href = '{{ url("broker-agent/agentprofile?tab=12") }}';

            },

            error: function (xhr) {

                console.error(xhr.responseText);

            }

        });

    }

});



</script>

<script>

function editCommission(id) {

    $.ajaxSetup({

        headers: {

            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

        }

    });



    $.ajax({

        type: 'POST',

        url: '{{ route("brokereditAgeCommissionInfo") }}',

        data: { id: id },

        success: function (data) {

            // Populate fields

            $('#editcommission_note').val(data[0]['commission_note']);

            $('#edit_commission_insurance_company123').val(data[0]['commission_insurance_company']).trigger('change');



            $('#bisineidget').val(data[0]['id']);

            $('#compnydata').val(data[0]['commission_insurance_company']);

           



            $.ajax({

            type: "POST",

            url: "{{ route('agent.brokergetcompanyselectsate') }}",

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



$('#commission_insurance_company').change(function(e) {

           var company_id=$('#commission_insurance_company').val();

            $.ajax({

                type: "post",

                url: "{{ route('agent.brokergetcompanyselectsate') }}",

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

    </script>

    <script>





    $('[data-toggle="popover"]').popover({

        html: true // Allows for HTML content in the popover

    });







</script>

<script>

$(document).ready(function() {

        

        /* var table = $('#ConversationDataTableagent').DataTable({

            dom: 'frtlip',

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

                    text: '<img src="https://domyinsurance.com/live/public/admincss/img/icon_copy.png">',

                    titleAttr: 'Copy',

                    exportOptions: {

                        columns: "thead th:not(.noExport)"

                    }

                },

                {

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

            ]



        }); */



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

@endsection()