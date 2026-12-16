@extends('broker-agent.brokerlayouts.app')
@section('main-content')
<!-- MAIN -->
<style type="text/css">
    .modal-footer {
        border-top: none;
    }
    
    .Div_User_Right .tabnew>li.active>a {
        border: none !important;
    }

    .tabnew1 .nav-tabs>li a {
        border-radius: 10px 10px 0px 0px !important;
    }

    .otherTab li {
        width: 5% !important;
    }

    .form-tab {
        margin-top: 5px !important;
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
        flex-wrap: wrap;
        row-gap: 5px;
    }

    .holiday_check {
        top: -12px;
    }

    .fa-edit {
        color: #0f4cc5 !important;
    }

    .content .form-horizontal .control-label {
        padding-top: 2px !important;

    }

    .list_div1 .control-label {
        margin-bottom: 0px;
        width: 100%;
        text-align: left;
        padding-top: 0px;
    }
    /* .content input[type=checkbox]+label {
        height: 20px;
    } */

    .box_area1 h3 {
        font-size: 20px;
        font-weight: 500;
        padding-bottom: 6px;
        border-bottom: #d6d6d6 solid 1px;
        margin-bottom: 14px;
    }

    .list_div1 {
        display: flex;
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
        height: 30px !important;
    }

    .form-tab label {
        padding: 0px 0 !important;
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

    .Div_User_Right .usergihtsbox .nav-tabs>li a {
        border: 1px solid #a9a9a9;
        border-radius: 5px 5px 0 0;
        border-bottom: 0px;
        cursor: default;
        margin-top: 5px !important;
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
        flex-wrap: wrap;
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

    /* ul.nav.nav-tabs.nav-tabs1.nav-justified {
        background: transparent !important;
        border: none !important;
        padding-bottom: 0px !important;
    } */

    .form-control:active,
    .form-control:focus,
    .form-control:focus:active {}

    .nav-tabs1>li.active>a,
    .nav-tabs1>li.active>a:focus,
    .nav-tabs1>li.active>a:hover {
        background: #075387 !important;
        color: #ffffff !important;
        border: 1px solid #29abe2 !important;
    }

    /* .nav-tabs1>li>a:hover {
        background: #e0f1fd !important;
        color: #29abe2 !important;
    } */

    .nav-tabs1.nav-justified>li>a {
        /* border: 1px solid #29abe2 !important; */
        color: #29abe2;
    }

    ul.nav.nav-tabs.nav-tabs1.nav-justified li {
        margin-bottom: 0px !important;
        width: 35% !important;
    }
    .nav-tabs.nav-justified > li > a {
        border-top: 2px solid #29abe2;
        border-bottom: 2px solid #29abe2;
        border-left: 1px solid #29abe2;
        border-right: 1px solid #29abe2;
    }
    .nav-tabs > li > a:hover {
        border-color: #075387;
        color: #075387;
        background-color: #0cd1f1;
    }
    .otherTab.nav.nav-tabs.nav-tabs1.nav-justified li {
        margin-bottom: 0px !important;
        width: 5% !important;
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

    .input-symbol-percent {
        align-items: center;
        position: relative;
        width: 100%;
        display: flex;
    }

    .input-symbol-percent input {
        padding-left: 15px !important;
    }

    .input-symbol-percent:before {
        position: absolute;
        top: 7px;
        content: "$";
        left: 5px;
        font-size: 17px;
    }

    .Red {
        background-color: red !important;
        color: #fff !important;
    }

    .Green {
        background-color: green !important;
        color: #fff !important;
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
        /* margin-bottom: 20px; */
        text-align: center;
        border-top: 1px solid #03876b !important;
        border-left: 1px solid #03876b !important;
        border-right: 1px solid #03876b !important;
        border-bottom: 2px solid #03876b !important;
    }

    .Req_S {
        color: red;
    }

    #Daybox2.chkboxtab li .chklabel {
        text-align: center;
        margin-top: -26px;
        padding-left: 6px;
    }

    #Daybox1 {
        margin-left: 0 !important;
        margin-top: 30px !important;
    }

    #Dayboxm,
    #Dayboxt,
    #Dayboxw,
    #Dayboxth,
    #Dayboxf,
    #Dayboxs {
        margin-left: 25% !important;
    }

    .table-responsive {
        width: 100%;
    }

    .table-responsive table thead th {
        padding: 3px;
        padding-right: 20px !important;
    }

    .end-table {
        display: flex;
        justify-content: end;
        align-items: center;
    }

    .end-table #example_info {
        margin-right: 20px !important;
        width: auto !important;
    }

    #real_work_time {
        width: 80px !important;
    }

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
        padding: 0 !important;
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

    div.dataTables_wrapper div.dataTables_length label {
        padding-top: 8px;
    }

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
    #sampleTable3categroy_length, #sampleTable3categroy_info {
        width: 50%;
    }
    .btn-box > ul { display: flex;justify-content: center;padding: 0;list-style: none;width: 100%; column-gap:10px;}
    .table > thead > tr > th {white-space: nowrap;}
    .col-md-12.checkboxbox > .marginbtm15 {margin-bottom: 5px; margin-left: 0;}
    .col-md-12.checkboxbox > .marginbtm15 > label {width: 110px;}
    .pdf-only {display: inline-block;}
    .pass-box {position: relative;}
    .pass-box .toggle-password {position: absolute;right: 20px;top: 50%;transform: translateY(-50%); cursor: pointer;}
    #questionbox.questionbox {margin-top: 15px;margin-bottom: 15px; float: left;width: 100%;}
    .some-class {clear: none;display: flex;width: 100%;flex-wrap: wrap;row-gap: 5px;}
    .responsibility-box .chkboxtab {flex-wrap: nowrap;}
    .conversation-box{position: relative;}
    .conversation-box > a {position: absolute;top: 10px;right: 0;}
    .dataTables_wrapper .dataTables_filter {
		float: left !important;
		text-align: right !important;
		margin-bottom: 5px;
	}
    @media (max-width: 400px) {
            #exampleModal .table-responsive  {overflow-x: hidden;}
            #exampleModal .table-responsive table{ display: block; overflow-x: auto !important;}
        }
    .table > tbody > tr > td{
        padding: 6px 8px 6px 8px !important;
        vertical-align: middle;
    }
    .dataTables_length, .dataTables_info,.dataTables_paginate {display: inline-block;vertical-align: middle;padding-top: 0px;}
    .dataTables_length, .dataTables_info {width: 25%;}
    div.dataTables_wrapper div.dataTables_info {text-align: right !important; padding-top: 0; float: unset;}
    .dataTables_paginate{width: 50%;}
    @media (max-width:1199px) {
        .dataTables_length,.dataTables_info {width: 50% !important;}
        .dataTables_paginate.paging_input {width: 100% !important;margin-top: 10px !important;text-align: right !important;}
        .dataTables_paginate{width: 100%;}
    }
    @media (max-width:991px) {
        .box-tools > form {
            display: block;
            justify-content: center;
            flex-wrap: wrap;
        }
    }
    .table-responsive:has(#sampleTable4) {
        overflow-y: hidden;
    }
    @media (max-width:1105px) {
        .table-responsive:has(#sampleTable4) {
            overflow-x: hidden !important;
        }

        .table-responsive:has(#sampleTable4) table {
            display: block !important;
            overflow-x: auto !important;
        }
    }
    @media (max-width: 450px) {
        .dataTables_length, .dataTables_info {width: 100% !important;}
        .m-10 {
            margin-top: 30px;
        }
    }
    @media (max-width: 400px) {
        .dataTables_paginate.paging_input{white-space: wrap !important;}
        .dataTables_paginate.paging_input > span {margin-bottom: 10px;display: inline-block;}
    }
    @media screen and (max-width: 767px) {
        .dataTables_paginate{width: 100%; text-align:right;}
        div.dataTables_wrapper div.dataTables_paginate{width: 100%; text-align:right;}
        div.dataTables_wrapper div.dataTables_length{text-align:left;}
    }
    @media screen and (max-width: 767px) {
        .table-responsive {
        width: 100%;
        margin-bottom: 15px;
        overflow-y: hidden;
        -ms-overflow-style: -ms-autohiding-scrollbar;
        border: none;
        }
    }
    @media (max-width:450px) {
        div.dataTables_wrapper div.dataTables_length {
        text-align: right;
        }}
    @media (max-width:1600px) {
        .break-box > .col-md-10 {display: flex;align-items: center;flex-wrap: wrap;row-gap: 10px;}
        .break-box > .col-md-10 > div:nth-child(1) {min-width: 150px;}
        .break-box > .col-md-10 > div:nth-child(2) {min-width: 285px;}
        .break-box > .col-md-10 > div:nth-child(3) {min-width: 285px;}
        .break-box > .col-md-10 > div:nth-child(4) {min-width: 285px;}
    }

    @media (max-width:1400px) {
        #Daybox1 {margin-left: 25% !important;}
        .week {float: none;}
    }

    @media (max-width:1300px) {
        .table-responsive table thead th::after {font-size: 12px;right: 5px !important;}
    }

    @media (max-width: 1080px) {}

    @media (max-width: 992px) {
        .content-header .col-md-12>.row {row-gap: 5px;display: flex;flex-direction: column;}
        .nav-tabs>li {width: 50% !important;}
        .responsibility .form-group>.col-md-12 {
            width: 100%;
            overflow-x: auto;
        }

        #appointment_work {
            display: block !important;
        }

        .time-lable {
            width: 100%;
            text-align: left;
            margin-bottom: 10px !important;
        }

        .row.Real-Work {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }

        .row.Real-Work .col-md-1 {
            width: auto !important;
        }

        /* #Daybox2.chkboxtab li .chklabel {
            margin-top: 0;
        } */
        #Daybox1 .row.appendclass,
        #Dayboxm .row.appendclass,
        #Dayboxt .row.appendclass,
        #Dayboxw .row.appendclass,
        #Dayboxth .row.appendclass,
        #Dayboxf .row.appendclass,
        #Dayboxs .row.appendclass {
            display: flex;
            /* flex-wrap: wrap; */
            /* row-gap: 10px; */
        }

        #Daybox1 li,
        #Dayboxm li,
        #Dayboxt li,
        #Dayboxw li,
        #Dayboxth li,
        #Dayboxf li,
        #Dayboxs li {
            width: 30px;
        }

        #Dayboxth,
        #Dayboxf,
        #Dayboxs {
            margin-top: 35px !important;
        }

        #Daybox1,
        #Dayboxm,
        #Dayboxt,
        #Dayboxw,
        #Dayboxth,
        #Dayboxf,
        #Dayboxs {
            margin-left: 0 !important;
        }
    }

    @media (max-width:991px) {
        .form-tab > label.col-md-3 {width: 100%;text-align: left !important;padding-left: 15px;}
        .form-tab {margin-top: 10px !important;}
        .form-tab.name-box .col-md-8 {padding: 0;}
        .show_benefit label {	width: 100%;}
        .holiday-box > label {display: block;}
        .holiday-box > .col-md-10 {display: unset;float: left;width: 100%;}
        .show_benefit {float: left;width: 100%;}
        .personal .control-label {width: 100%;text-align: left;}
        .pass-box {position: relative;float: left;width: 100%;}
        .userpermissionbox .row {display: flex;	flex-wrap: wrap;}
        .userpermissionbox .row > .col-md-4{width: 50%;display: flex;text-align: right !important;justify-content: end;}
        .userpermissionbox .row > .col-md-5 {width: 50%;display: flex;}
        #Daybox1 > .row.appendclass {margin-top: 15px !important;display: inline-flex;width: -moz-available;}
    }

    @media (max-width: 900px) {
        .end-table {flex-direction: column;text-align: end;align-items: end;}
        .end-table #example_info {margin-right: 0 !important;margin-bottom: 5px;padding-top: 0;}
        #example_wrapper .dt-buttons {float: none;margin-bottom: 10px;text-align: end;}
        /* .form-tab-title > .review {position: unset !important;} */
        #tab3primary .form-tab-title {margin-bottom: 35px !important;}
        #tab3primary .form-tab-title .review {top: 47px; right: 0 !important;}
        #tab3primary .review-title > .review {top: 40px;}
        #tab3primary .form-tab-title .review > button {margin-top: 0 !important;}


    }

    @media (max-width: 576px) {

        #Daybox1 .row.appendclass,
        #Dayboxm .row.appendclass,
        #Dayboxt .row.appendclass,
        #Dayboxw .row.appendclass,
        #Dayboxth .row.appendclass,
        #Dayboxf .row.appendclass,
        #Dayboxs .row.appendclass {
            display: flex;
            flex-wrap: wrap;
            row-gap: 10px;
        }

        #Daybox2.chkboxtab li .chklabel {
            margin-top: 0px;
        }
    }

    @media (max-width: 569px) {

        #day4,
        #day5,
        #day6,
        #day7 {
            margin-left: 220px !important;
        }
    }

    @media (max-width:500px) {
        .col-xs-4,.col-xs-2 {width: 100%;margin-bottom: 5px;}   
        .col-xs-2,.col-xs-3,.col-xs-4,.col-xs-5,.col-xs-6,.col-xs-7,.col-xs-8{width: 100%;}
        label{text-align: left !important;}
        .modal-body label{text-align:  left !important;}
    }

    @media (max-width: 480px) {
        .nav-tabs>li {width: 100% !important;}
        .end-table {display: block;}
        .col-lg-12.col-md-12.col-sm-12.col-xs-12.main-col {padding: 0 !important;}
        .userpermissionbox .row > .col-md-4 {width: 100%;justify-content: start;}
        .userpermissionbox .row > .col-md-5 {width: 100%;}
    }

    @media (max-width: 1199px) {
        .name-box .row>div:nth-child(2) {display: none;}
        .name-box > .col-md-2 {margin-left: 0 !important;}
    }


    @media (max-width: 480px) {

        #Daybox1 .row.appendclass .col-md-3,
        #Dayboxm .row.appendclass .col-md-3,
        #Dayboxt .row.appendclass .col-md-3,
        #Dayboxw .row.appendclass .col-md-3,
        #Dayboxth .row.appendclass .col-md-3,
        #Dayboxf .row.appendclass .col-md-3,
        #Dayboxs .row.appendclass .col-md-3 {width: 110px !important;padding-right: 0;}
        .login-title {position: relative;margin-bottom: 30px !important;}
        .login-title .active-width {position: absolute;right: 0;top: 70px; z-index: 1;}
    }

    @media (min-width:991px) {
        .form-group.break-box {display: flex;width: 100%;align-items: center;}
    }

        /* @media (max-width:1270px) {
    .main-header .navbar.navbar-static-top .col-md-5.col-sm-4.div_custom_menu {
        width: 100% !important;
    }
    } */
</style>
<style>
  .btn-renew {
    display: block;
    width: 100%;
    color: #444;
    background: linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%);
    border: 1px solid #e2a616;
    padding: 8px 0px !important;
    font-size: 14px !important;
    margin-bottom: 0;
  }
  .btn-renew:hover {
    color: #444;
    background: linear-gradient(180deg, #ffe4a3 50%, #f5c34d 50%);
    border: 1px solid #1px solid #e2a616 !important;
    padding: 8px 0px !important;
    font-size: 14px !important;
    }
    .business_juris {
        width: 26%;
    }
    .add-btn {
        float: right;
        /* padding-right: 15px; */
        margin-bottom: -32px;
        position: relative;
        z-index: 1;
    }
    div.dataTables_wrapper div.dataTables_paginate {
        margin-top: 10px;
        white-space: nowrap;
        text-align: right;
    }
    td .btn-view-edit > i {
        border: 1px solid #367fa9;
        color: #3db0e1;
        height: 27px;
        width: 27px;
        line-height: 1.4;
        transition: all 0.2s;
        border-radius: 3px;
        text-align: center;
        margin: 0;
        background: none;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .fa-edit {
        color: #0f4cc5 !important;
        padding: 5px;
    }
    .fa-edit {
        color: #0f4cc5 !important;
        padding: 5px;
    }
    td .btn-view-edit, td .view-btn, td .btn-delete, td .btn-view-print {
        background: none !important;
        display: inline-block;
        cursor: pointer;
    }
    a:hover, a:focus {
        color: #3b98c8;
        text-decoration: none;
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
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .fa-trash {
        color: #ef1010 !important;
        padding: 5px !important;
        margin: 0px !important;
    }
    .table > tbody > tr > td, .table > tfoot > tr > td, .table > thead > tr > td {
        vertical-align: middle;
    }
    .dt-buttons {
        float: right;
        margin-bottom: 10px;
        margin-right:210px;
    }
    .w-10 {
        width: 32%;
    }
    .new_set {
        float: left;
        width: 68% !important;
        margin-left: 16% !important;
        margin-right: 20% !important;
    }
    .col-xs-6.col-md-3 > .row > .control-label, .col-xs-6.col-md-2 > .control-label, .col-xs-6.col-md-3 > .control-label, .business_tab.business_juris > .control-label, .business_tab.business_city > .control-label, .business_tab.business_county > .control-label, .business_tab.business_license > .control-label, .business_tab.business_expire > .control-label, .insu_tab.insu_state > label, .insu_tab.insu_type_l > label, .insu_tab.insu_licen_id > label, .insu_tab.insu_expire > label, .insu_tab.insu_notes > label, .insu_tab .insu_license > label {
        text-align: left !important;
        width: 100%;
    }
    .business_tab label {
        font-size: 16px;
        font-weight: normal;
    }
    .new_set {
        float: left;
        width: 68% !important;
        margin-left: 16% !important;
        margin-right: 20% !important;
    }
    .content-header {
        background: #fafbfc !important;
        color: #6c757d !important;
        padding-top: 8px !important;
        padding-bottom: 9px !important;
        text-align: center !important;
    }
    section.content-header {
        display: inline-block;
        background: #fafbfc !important;
        color: #6c757d !important;
        border: 2px solid #222 !important;
        text-align: center;
        width: 100%;
    }
    .dashbaordheader {
        padding: 5px 11px 5px !important;
        background: #d2ebf5 !important;
    }
    .dashbaordheader h1 {
        width: 100% !important;
    }
    .content-header > h1 {
        margin: 0;
        font-size: 24px;
    }
    .dashbaordheader h1 {
        margin: 0px !important;
        text-align: center;
        width: 72%;
    }
    .help-block strong { color:#bd2626; }
    .help-block { color:#bd2626; }
    .modal-dialog .modal-content {
        width: 100% !important;
        max-width: 800px;
        margin: auto;
    }
    #table3_length, #table7_length {
        width: 50%;
        text-align: left !important;
        float: left;
    }
    #table3_info, #table7_info {
        width: 50%;
        /* text-align: right !important; */
    }
    .close-btn {
	    position: absolute;
        /* top: 50%; */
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
        margin-top: -15px !important;
    }
    button.close {
        -webkit-appearance: none;
        padding: 0;
        cursor: pointer;
        background: 0 0;
        border: 0;
    }
    .panel .panel-heading .panel-title {
        background: #4cabe2c2;
        margin: 0;
        color: #fff !important;
        font-weight: 500;
        padding: 5px;
        font-size: 27px;
        text-align: center;
    }
    .panel {
        background-color: white !important;
        margin-top: 10px;
    }
    .container-fluid {
        padding-right: 15px !important;
        padding-left: 15px !important;
        margin-right: auto ;
        margin-left: auto;
    }
    .panel-group .panel {
        margin-top: 0;
        padding: 10px 10px;
        margin: 10px 0;
    }
    .panel-group .panel {
        margin-top: 5px !important;
    }
    .panel-group .panel {
        margin-top: 5px !important;
    }
    #accordion .panel .panel-heading .panel-title {
        border-top: 3px solid #4cabe2c2 !important;
        box-shadow: 0 0 1px rgb(0 0 0 / 13%), 0 1px 3px rgb(0 0 0 / 20%);
        background-color: #fff;
        background-clip: border-box;
        border: 0 solid rgba(0, 0, 0, .125);
        border-radius: 0.25rem;
    }
    .panel .panel-heading .panel-title {
        padding: 0px;
    }
    .panel-title > a {
        display: block;
        font-size: 15px;
        color: #075387;
        padding: 15px;
        text-decoration: none;
    }
    .panel-title > a {
        text-align: left;
    }
    .panel-title > a.collapsed::before {
        float: right !important;
        content: "\f067";
    }
    .panel-title > a::before {
        padding-right: 30px;
    }
    .panel-title > a::before {
        float: right !important;
        font-family: FontAwesome;
        content: "\f068";
        padding-right: 5px;
    }
    .panel-title > a {
        font-size: 15px;
        color: #075387;
    }
	.panel .panel-body {
		padding: 15px !important;
	}
	.btn-box > ul {
		display: flex;
		justify-content: center;
		padding: 0;
		list-style: none;
		width: 100%;
		column-gap: var(--col-gap) !important;
	}
	.btn_new_save, .btn_new_cancel {
		padding: 0px !important;
		width: 78px !important;
		height: 26px !important;
		border-radius: 7px !important;
	}
	ol, ul {
		margin-top: 0;
		margin-bottom: 10px;
		list-style: none;
	}
	.btn_new_cancel {
		cursor: pointer;
		margin: 0 !important;
		margin-left: 15px !important;
	}
	
    @media (max-width: 450px) {
        .dataTables_length, .dataTables_info {width: 100% !important;}
        .m-10 {
            margin-top: 30px;
        }
    }
    
        @media only screen and (min-width: 421px) and (max-width: 768px) {
    .panel-body {
        margin-top: 0px !important;
    }
    }
    @media (max-width: 1299px) {
        .nav-tabs > li {
            width: 25% !important;
            float: left !important;
            margin-bottom: 5px;
        }
    }
    @media (max-width:991px) {
        .form-tab label {
            padding: 5px 15px !important;
        }
    }
    @media (max-width: 600px) {
        .nav-tabs > li {
            width: 100% !important;
            margin-bottom: 5px;
            float: left !important;
        }
    }
    @media only screen and (min-width: 421px) and (max-width: 768px) {
        .panel-body {
            margin-top: 0px !important;
        }
    }
    @media only screen and (max-width: 420px) {
        .panel-body {
            margin-top: 0px !important;
        }
    }
    @media (max-width: 480px) {
        .col-xs-2, .col-xs-3, .col-xs-4, .col-xs-5, .col-xs-6, .col-xs-8 {
            width: 100%;
        }
    }
    .table > tbody > tr > td, .table > tfoot > tr > td {
        line-height: 20px !important;
        /* height: 15px !important; */
        padding: 10px 5px !important;
        vertical-align: inherit;
    }
</style>


<div class="main" style="">
    <section class="content-header">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <?php
            // echo"<pre>";print_r($emp);die;
            ?>
            <div class="row">
                <div class="col-md-4">
                    <div class="new_company_name" style="background: linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;border-radius: 10px!important;">
                        <p>
                            <!--<a href="https://domyinsurance.com/live/Ganesh-Admin/employee" style="color: black;">
                                <lable> @if($emp->type == 'Employee') EE @else User @endif ID :</lable> {{ $emp->employee_id }}
                            </a>-->

                            <a href="https://domyinsurance.com/live/Ganesh-Admin/employee" style="color: black;">
                                <lable>
                                    @if(isset($emp) && is_object($emp) && $emp->type == 'Employee')
                                        EE
                                    @else
                                        User
                                    @endif
                                    ID :
                                </lable>
                                {{ isset($emp) && is_object($emp) ? $emp->employee_id : '' }}
                            </a>

                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="new_company_name" style="background: linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;border-radius: 10px!important;">
                        <p style="color: black;">
                            <lable> Name :</lable> {{ $emp->fname }} {{ $emp->lname }}
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="new_company_name" style="background: linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;border-radius: 10px!important;">
                        <p style="color: black;">
                            <lable> Type :</lable> {{ $emp->type }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </section>
    <!-- MAIN CONTENT -->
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

                        // Default to tab 1 if tab is invalid
                        if ($activeTab < 1 || $activeTab > 10) {
                            $activeTab = 1;
                        }

                        for ($i = 1; $i <= 10; $i++) {
                            ${'active' . $i} = ($i == $activeTab) ? 'active' : '';
                        }

                ?>
                <div class="tab-form">
                    <ul class="nav nav-tabs employee-tab" id="myTab">
                        <li class="{{$active1}}"><a href="#1" data-toggle="tab">General</a></li>
                        <li class="{{$active2}}"><a href="#2" data-toggle="tab">Hiring</a></li>
                        <li class="{{$active3}}"><a href="#3" data-toggle="tab">Pay</a></li>
                        <li class="{{$active4}}"><a href="#4" data-toggle="tab">Personal</a></li>
                        <li class="{{$active5}}"><a href="#5" data-toggle="tab">Security</a></li>
                        <li class="{{$active6}}"><a href="#6" data-toggle="tab">User Rights</a></li>
                        <li class="{{$active7}}"><a href="#7" data-toggle="tab">Responsibility</a></li>
                        <li class="{{$active8}}"><a href="#8" data-toggle="tab">Rule</a></li>
                        <li class="{{$active9}}"><a href="#9" data-toggle="tab">History</a></li>
                        <li class="{{$active10}}"><a href="#10" data-toggle="tab">Other</a></li>
                    </ul>



                    <div class="tab-content">

                        <input type="hidden" id="adminformId" value="{{ $emp->id }}">
                        <input type="hidden" id="fname" name="fname" value="{{ $emp->fname }}">
                        <input type="hidden" id="mname" name="mname" data-inputmask-regex="[A-Za-z]{2}-[\w]{2}-\d{2}" maxlength="1" value="{{ $emp->mname }}">
                        <input type="hidden" id="lname" name="lname" value="{{ $emp->lname }}">
                        <div class="tab-pane {{$active1}}" id="1">
                            <form method="post" class="" id="adminform" action="{{ route('agentemployee.update', $emp->id) }}" enctype="multipart/form-data">
                                {{ csrf_field() }} {{ method_field('PATCH') }}
                                <input type="hidden" name="tabtoredirect" value="1">
                                <div class="form-tab-title">
                                    <h4>General Information</h4>
                                </div>
                                <div class="form-tab">
                                    <label class="col-md-3">Type : <span class="star-required">&nbsp;&nbsp;</span></label>
                                    <div class="col-lg-7 col-md-9">
                                        <div class="row">
                                            <div class="col-md-3  col-xs-6">

                                                <select name="type" id="type" class="form-control" @if($emp->status=='1') readonly style="pointer-events:none; appearance:none;" @endif>
                                                    <option value="Select">Select</option>
                                                    <option value="Employee" @if ($emp->type == 'Employee') selected @endif >Employee</option>
                                                    <option value="User" @if ($emp->type == 'User') selected @endif >User</option>
                                                </select>

                                            </div>
                                            <input class="form-control" name="type" id="type" type="hidden" value="{{ $emp->type }}">
                                            <div class="col-md-4 d-none">



                                            </div>
                                            <div class="col-md-4  col-xs-6">
                                                <label class="col-md-4 col-xs-4">Status :</label>
                                                <div class="col-md-8 col-xs-8" style="padding-right: 0px;">


                                                    <select name="status" id="status" class="form-control @if ($emp->status == '0') Red @else Green @endif">
                                                        <option value="0" class="Red" @if ($emp->status == '0') selected @endif>Inactive
                                                        </option>
                                                        <option value="1" class="Green" @if ($emp->status == '1') selected @endif>Active
                                                        </option>
                                                    </select>

                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-tab  name-box {{ $errors->has('employee_id') ? ' has-error' : '' }}">
                                    <label class="col-md-3">
                                        @if ($emp->type == 'Employee')
                                        <span id="div1">Employee ID :</span>
                                        @else
                                        <span id="div2"> User ID :</span>
                                        @endif
                                    </label>
                                    <div class="col-lg-7 col-md-6">
                                        <div class="row">
                                            <div class="col-lg-3 col-md-6 col-xs-6">
                                                <input class="form-control" name="employee_id" id="employee_id" type="text" value="{{ $emp->employee_id }}" readonly="">
                                                @if ($errors->has('employee_id'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('employee_id') }}</strong>
                                                </span>
                                                @endif
                                                <div class="employeeError" role="alert" style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;">
                                                </div>
                                            </div>
                                            <div class="col-lg-4"></div>
                                            <div class="col-lg-4 col-md-6 col-xs-6">

                                                <label class="col-md-4">Nickname:</label>
                                                <div class="col-md-8" style="padding-right: 1px;">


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
                                        <div class="col-md-1">
                                        </div>
                                        @if ($emp->status == '0')
                                        <input name="password1" value="<?php echo mt_rand(); ?>" class="form-control" id="password1" readonly="" type="hidden">
                                        @endif
                                    </div>

                                    <div class="col-md-2" style="padding-top:5px;margin-left: -53px;">
                                        <a href="#" data-toggle="modal" data-target="#basicTeamModal" class="redius"><i class="fa fa-plus"></i></a>



                                        &nbsp;&nbsp;&nbsp; <a href="#" data-toggle="modal" data-target="#basicTeamListModal" class="redius">



                                            <i class="fa fa-minus"></i></a>



                                    </div>
                                </div>

                                <div class="form-tab ">
                                    <label class="col-md-3">Name :</label>
                                    <div class="col-lg-7 col-md-9">
                                        <div class="row">
                                            <div class="col-lg-2 col-xs-2">

                                                <select name="typename" id="typename" class="form-control">
                                                    <option value="mr" @if ($emp->nametype == 'mr') selected @endif>Mr.</option>
                                                    <option value="mrs" @if ($emp->nametype == 'mrs') selected @endif>Mrs.</option>
                                                    <option value="miss" @if ($emp->nametype == 'miss') selected @endif>Miss.</option>
                                                </select>

                                            </div>
                                            <div class="col-lg-3 col-xs-4 {{ $errors->has('fname') ? ' has-error' : '' }}">
                                                <input type="text" name="fname" class="form-control" placeholder="First Name" value="{{ $emp->fname }}">
                                                @if ($errors->has('fname'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('fname') }}</strong>
                                                </span>
                                                @endif
                                            </div>
                                            <div class="col-lg-2 col-xs-2 ">
                                                <input type="text" name="mname" data-inputmask-regex="[A-Za-z]{2}-[\w]{2}-\d{2}" maxlength="1" class="form-control" placeholder="M" value="{{ $emp->mname }}">

                                            </div>
                                            <div class="col-lg-4 col-xs-4 {{ $errors->has('lname') ? ' has-error' : '' }}">
                                                <input type="text" name="lname" class="form-control" placeholder="Last Name" value="{{ $emp->lname }}">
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


                                <div class="form-tab {{ $errors->has('address1') ? ' has-error' : '' }}">
                                    <label class="col-md-3">Address 1 :</label>
                                    <div class="col-lg-7 col-md-9">
                                        <div class="row">
                                            <div class="col-lg-11 col-md-12">

                                                <input class="form-control" rows="1" id="address1" name="address1" placeholder="Address 1" value="{{ $emp->address1 }}">
                                                @if ($errors->has('address1'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('address1') }}</strong>
                                                </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                                </div>

                                <div class="form-tab">
                                    <label class="col-md-3">Address 2 :</label>
                                    <div class="col-lg-7 col-md-9">
                                        <div class="row">
                                            <div class="col-lg-11 col-md-12">

                                                <input class="form-control" rows="1" id="address2" name="address2" placeholder="Address 2" value="{{ $emp->address2 }}">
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
                                    <label class="col-md-3">Country :</label>
                                    <div class="col-lg-7 col-md-9">
                                        <div class="row">
                                            <div class="col-lg-4 col-xs-4">
                                                <select name="country" id="countries_states1" data-country="{{ $emp->country }}" class="form-control bfh-countries countryId">

                                                </select>
                                                @if ($errors->has('country'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('country') }}</strong>
                                                </span>
                                                @endif
                                            </div>
                                            <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                                        </div>
                                    </div>

                                </div>
                                <div class="form-tab {{ $errors->has('city') ? ' has-error' : '' }}{{ $errors->has('state') ? ' has-error' : '' }}{{ $errors->has('zip') ? ' has-error' : '' }}">
                                    <label class="col-md-3">City / State / Zip :</label>
                                    <div class="col-lg-7 col-md-9">
                                        <div class="row">
                                            <div class="col-lg-4 col-xs-4 {{ $errors->has('city') ? ' has-error' : '' }}">
                                                <input type="text" name="city" id="city" class="form-control" value="{{ $emp->city }}" placeholder="City">
                                                @if ($errors->has('city'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('city') }}</strong>
                                                </span>
                                                @endif
                                            </div>
                                            <div class="col-lg-3 col-xs-4">
                                                <?php
                                                $allstate = DB::table('statemaster')->where('countrycode', $emp->country)->get();

                                                ?>
                                                <select id="stateold" name="state" class="form-control  bfh-states1" data-country="countries_states1" data-state="{{ $emp->state }}">
                                                    @foreach($allstate as $allstlist)
                                                    <option value="{{$allstlist->code}}" <?php if ($allstlist->code == $emp->state) : ?> selected="selected" <?php endif; ?>>{{$allstlist->code}}</option>
                                                    @endforeach
                                                </select>

                                                <select id="state" name="state" class="form-control  bfh-states1" data-country="countries_states1" data-state="{{ $emp->state }}" style="display: none;">

                                                </select>


                                                @if ($errors->has('state'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('state') }}</strong>
                                                </span>
                                                @endif
                                            </div>

                                            <div class="col-lg-4 col-xs-4">
                                            <input type="text" name="zip" id="Zip" class="form-control" value="{{ $emp->zip }}" placeholder="Zip">
                                                <!-- @if ($errors->has('zip'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('zip') }}</strong>
                                                </span>
                                                @endif -->
                                            </div>
                                        </div>
                                    </div>
                                    <!-- <div class="col-md-1" style="padding:0px;;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div> -->
                                </div>

                                <div class="form-tab {{ $errors->has('telephone1') ? ' has-error' : '' }} {{ $errors->has('telephone_type1') ? ' has-error' : '' }}">
                                    <label class="col-md-3">Telephone 1 :</label>
                                    <div class="col-lg-7 col-md-9">
                                        <div class="row">
                                            <div class="col-lg-4 col-xs-4">

                                                <input type="tel" class="form-control fsc-input" id="telephone1" name="telephone1" value="{{ $emp->telephone1 }}">
                                                @if ($errors->has('telephone1'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('telephone1') }}</strong>
                                                </span>
                                                @endif
                                            </div>
                                            <div class="col-lg-3 col-xs-4">
                                                <select name="telephone_type1" id="telephone_type1" class="form-control" placeholder="">
                                                    <option value="" selected=""> Select</option>
                                                    <option value='Mobile' @if ($emp->telephone_type1 == 'Mobile') selected @endif>Mobile
                                                    </option>
                                                    <option value='Home' @if ($emp->telephone_type1 == 'Home') selected @endif>Home</option>
                                                    <option value='Work' @if ($emp->telephone_type1 == 'Work') selected @endif>Work</option>
                                                    <option value='Office' @if ($emp->telephone_type1 == 'Office') selected @endif>Office
                                                    </option>
                                                    <option value='Other' @if ($emp->telephone_type1 == 'Other') selected @endif>Other
                                                    </option>
                                                    <option value='Direct' @if ($emp->telephone_type1 == 'Direct') selected @endif>Direct
                                                    </option>
                                                </select>
                                                @if ($errors->has('telephone_type1'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('telephone_type1') }}</strong>
                                                </span>
                                                @endif
                                            </div>
                                            <div class="col-lg-4 col-xs-4">
                                                <input type="text" class="form-control" id="ext1" readOnly value="{{ $emp->ext1 }}" name='ext1' placeholder="Extension">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-1" style="padding:0px;margin-left: -139px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                                </div>

                                <div class="form-tab {{ $errors->has('telephone2') ? ' has-error' : '' }} {{ $errors->has('telephone_type2') ? ' has-error' : '' }}">
                                    <label class="col-md-3">Telephone 2 :</label>
                                    <div class="col-lg-7 col-md-9">
                                        <div class="row">
                                            <div class="col-lg-4 col-xs-4">
                                                <input type="tel" class="form-control fsc-input" id="telephone2" name="telephone2" value="{{ $emp->telephone2 }}">

                                                @if ($errors->has('telephone2'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('telephone2') }}</strong>
                                                </span>
                                                @endif
                                            </div>

                                            <div class="col-lg-3 col-xs-4">
                                                <select name="telephone_type2" id="telephone_type2" class="form-control" placeholder="">
                                                    <option value="" selected=""> Select</option>
                                                    <option value='Mobile' @if ($emp->telephone_type2 == 'Mobile') selected @endif>Mobile
                                                    </option>
                                                    <option value='Home' @if ($emp->telephone_type2 == 'Home') selected @endif>Home
                                                    </option>
                                                    <option value='Work' @if ($emp->telephone_type2 == 'Work') selected @endif>Work
                                                    </option>
                                                    <option value='Office' @if ($emp->telephone_type2 == 'Office') selected @endif>Office
                                                    </option>
                                                    <option value='Other' @if ($emp->telephone_type2 == 'Other') selected @endif>Other
                                                    </option>
                                                    <option value='Direct' @if ($emp->telephone_type1 == 'Direct') selected @endif>Direct
                                                    </option>
                                                </select>
                                                @if ($errors->has('telephone_type2'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('telephone_type2') }}</strong>
                                                </span>
                                                @endif
                                            </div>
                                            <div class="col-lg-4 col-xs-4">
                                                <input type="text" class="form-control" id="ext2" readOnly value="{{ $emp->ext2 }}" name="ext2" placeholder="Extension">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-tab {{ $errors->has('email') ? ' has-error' : '' }}">
                                    <label class="col-md-3">Email :</label>
                                    <div class="col-lg-7 col-md-9">
                                        <div class="row">
                                            <div class="col-lg-6 col-md-8">
                                                <input type="text" class="form-control" id="email" value="{{ $emp->email }}" name="email" placeholder="Email">
                                                @if ($errors->has('email'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('email') }}</strong>
                                                </span>
                                                @endif
                                                <div class="emailError" role="alert" style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;">
                                                </div>
                                            </div>
                                            <div class="col-md-1" style="padding:0px;margin-left: -286px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                                        </div>
                                    </div>

                                </div>
                                <div class="form-tab {{ $errors->has('fax') ? ' has-error' : '' }}">
                                    <label class="col-md-3">Fax :</label>
                                    <div class="col-lg-7 col-md-9">
                                        <div class="row">
                                            <div class="col-lg-6 col-md-8">

                                                <input type="tel" class="form-control fsc-input" id="fax" name="fax" value="{{ $emp->fax }}">
                                                @if ($errors->has('fax'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('fax') }}</strong>
                                                </span>
                                                @endif
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <!-- <div class="form-tab">
                                        <label class="col-md-3">Status : </label>
                                        <div class="col-md-7">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <select name="status" id="status" class="form-control @if ($emp->status == '0') Red @else Green @endif">
                                                        <option value="0" class="Red"
                                                            @if ($emp->status == '0') selected @endif>Inactive
                                                        </option>
                                                        <option value="1" class="Green"
                                                            @if ($emp->status == '1') selected @endif>Active
                                                        </option>
                                                    </select>
                                                   
                                                </div>
                                            </div>
                                        </div>
                                    </div> -->
                                @if($emp->photo)
                                @php
                                $array_photo = explode('/',$emp->photo);
                                @endphp
                                <div class="form-tab {{ $errors->has('photo') ? ' has-error' : '' }}">
                                    <label class="col-md-3">Uploaded Photo :</label>
                                    <div class="col-lg-7 col-md-9">
                                        <div class="row">
                                            <div class="col-lg-6 col-md-8">
                                                <br>

                                                <a href="{{ $emp->photo }}" target="_blank">
                                                    <img style="width: 80px;height: 50px;" src="{{ $emp->photo }}" alt="" style="width:69px;display:none" id="blah">
                                                    {{$array_photo[5]}}
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif
                                <div class="form-tab {{ $errors->has('photo') ? ' has-error' : '' }}">
                                    <label class="col-md-3">Change Photo :</label>
                                    <div class="col-lg-7 col-md-9">
                                        <div class="row">
                                            <div class="col-lg-6 col-md-8">
                                                <input type="file" class="form-control" id="photo" name="photo" placeholder="Upload Service Image">
                                                <input name="photo1" placeholder="Upload Service Image" value="{{ $emp->photo }}" class="form-control" type="hidden">
                                                <br>

                                                @if ($errors->has('photo'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('photo') }}</strong>
                                                </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- <div class="form-tab">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <div class="col-md-7 col-md-offset-3">

                                            <div class="btn-box">
                                                <ul>
                                                    <li><button type="submit" class="btn primary1 btn-primary1 btn_new_save" id="primary1" style="width:78px !important; padding:0px !important; height:26px !important ">Save</button></li>
                                                    <li><a href="{{ url('/broker-agent/agentemployee') }}" class="btn btn-danger btn_new_cancel" style="width:78px !important; height:26px !important; padding:0px !important; margin-left:0 !important;"> Cancel </a></li>
                                                    <li><button type="button" class="btn primary1 btn-primary1 btn_new_update_email" style="width:113px; height:26px !important; padding:0px !important" id="update_email">Update Email</button></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                   
                                </div> -->
                            </form>
                            <div class="modal-footer">
                            <div class="btn-box">
                                <ul>
                                    <li><input class="btn_new_save " id="primary1" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li>
                                    <li><a class="btn_new_cancel" href="{{ url('/broker-agent/agentemployee') }}" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Cancel</a></li>
                                    <li><button type="button" class="btn primary1 btn-primary1 btn_new_update_email" style="color:white; width:113px; height:26px !important; padding:0px !important; margin-left: 15px;" id="update_email">Update Email</button></li>
                                </ul>
                            </div>
                        </div>
                        </div>
                        

                        <div class="tab-pane {{$active2}}" id="2">
                            <form method="post" class="" id="adminform" action="{{ route('agentemployee.update', $emp->id) }}" enctype="multipart/form-data">
                                {{ csrf_field() }} {{ method_field('PATCH') }}
                                <input type="hidden" name="tabtoredirect" value="2">
                                <div class="form-tab-title">
                                    <h4>Hiring Information</h4>
                                </div>

                                <div class="form-tab">

                                    <label class="col-md-3 ">Executive Date : </label>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="dropdown" style="margin-top: 1%;">
                                                    <input name="hiremonth" type="text" value="{{ $emp->hiremonth }}" id="hiremonth" class="form-control opendate datepicker" <?php if ($emp->type == 'User') { ?> readonly="" style="pointer-events: none;" <?php } ?>>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <label class="col-md-12">Termination Date : </label>
                                            </div>

                                            <div class="col-md-4">
                                                <input name="termimonth" type="text" value="{{ $emp->termimonth }}" id="termimonth" class="form-control datepicker opendate" <?php if ($emp->type == 'User') { ?> readonly="" style="pointer-events: none;" <?php } ?>>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <div class="form-tab">
                                    <label class="col-md-3">Note :</label>
                                    <div class="col-md-8">
                                        <div class="row">
                                            <div class="col-md-9">
                                                <textarea name="tnote" id="tnote" class="form-control" rows="2" <?php if ($emp->type == 'User') { ?> readonly="" style="pointer-events: none;" <?php } ?>>{{ $emp->tnote }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div id="rehire_section">
                                    <div class="form-tab">
                                        <label class="col-md-3">Re-Hire Date :</label>
                                        <div class="col-md-6">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="dropdown" style="margin-top: 1%;">
                                                        <input name="rehiremonth" type="text" value="{{ $emp->rehiremonth }}" id="rehiremonth" class="form-control datepicker opendate" <?php if ($emp->type == 'User') { ?> readonly="" style="pointer-events: none;" <?php } ?>>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <label class="col-md-12"> Termination Date :</label>
                                                </div>

                                                <div class="col-md-4">
                                                    <input name="rehireyear" type="text" value="{{ $emp->rehireyear }}" id="rehireyear" class="form-control datepicker opendate" <?php if ($emp->type == 'User') { ?> readonly="" style="pointer-events: none;" <?php } ?>>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-tab">
                                        <label class="col-md-3">Note :</label>
                                        <div class="col-md-8">
                                            <div class="row">
                                                <div class="col-md-9">
                                                    <textarea name="rh_note" id="rh_note" class="form-control" rows="2" <?php if ($emp->type == 'User') { ?> readonly="" style="pointer-events: none;" <?php } ?>>{{ $emp->rh_note }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-tab-title">
                                    <h4>Branch / Department Information</h4>
                                </div>

                                <div class="form-tab">
                                    <label class="col-md-3">Branch City :</label>
                                    <div class="col-md-8">
                                        <div class="row">
                                            <div class="col-md-9">
                                                <select name="branch_city" id="branch_city" class="form-control tttt  fsc-input category">
                                                    <option value="">---Select---
                                                    </option>

                                                    @foreach ($branch as $pos)
                                                    <option value="{{ $pos->city }}" @if ($emp->branch_city == $pos->city) selected @endif>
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
                                    <div class="col-md-8">
                                        <div class="row">
                                            <div class="col-md-9">
                                                <input type="text" readonly class="form-control tttt fsc-input" id="branch_name" name="branch_name" placeholder="" value="{{ $emp->branch_name }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-tab">
                                    <label class="col-md-3">Position :</label>
                                    <div class="col-md-8">
                                        <div class="row">
                                            <div class="col-md-9">
                                                <select name="position" id="position" class="form-control tttt fsc-input">

                                                    <option value="">---Select
                                                        Position---</option>

                                                    @foreach ($position as $pos)
                                                    <option value="{{ $pos->id }}" @if ($emp->position == $pos->id) selected @endif>
                                                        {{ $pos->position }}
                                                    </option>
                                                    @endforeach

                                                </select>
                                            </div>
                                            <div class="col-md-3">

                                                <input type="checkbox" class="tttt1" id="super" name="super" value="1" @if ($emp->super == '1') checked @endif><label for="super" >
                                                    Supervisor</label>

                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-tab">
                                    <label class="col-md-3">Note :</label>
                                    <div class="col-md-8">
                                        <div class="row">
                                            <div class="col-md-9">
                                                <textarea name="note" id="note" class="form-control tttt fsc-input">{{ $emp->note }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- <div class="form-tab">
                                    <div class="col-md-7 col-md-offset-3">

                                        <div class="btn-box">
                                            <ul>
                                                <li><button type="submit" class="btn primary1 btn-primary1 btn_new_save" id="primary1" style="width:78px !important; height:26px !important; padding:0px !important">Save</button></li>
                                                <li><a href="{{ url('/broker-agent/agentemployee') }}" class="btn btn-danger btn_new_cancel" style="width:78px !important; padding:0px !important; height:26px !important"> Cancel </a></li>
                                            </ul>
                                        </div>

                                    </div>
                                </div> -->
                                
                            </form>
                            <div class="modal-footer">

                            <div class="btn-box"style="margin-top: 20px;">
                                <ul>
                                    <li><input class="btn_new_save " id="primary1" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li>
                                    <li><a class="btn_new_cancel" href="{{ url('/broker-agent/agentemployee') }}" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Cancel</a></li>
                                </ul>
                            </div>

                        </div>
                        </div>
                        
                        <div class="tab-pane {{$active4}} personal" id="4">
                            <form method="post" class="" id="adminform" action="{{ route('agentemployee.update', $emp->id) }}" enctype="multipart/form-data">
                                {{ csrf_field() }} {{ method_field('PATCH') }}
                                <input type="hidden" name="tabtoredirect" value="4">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="row">

                                        <div class="form-tab-title" style="margin-bottom: 5px !important;">
                                            <h4>Personal Information</h4>
                                        </div>
                                        <div class="form-group row">
                                            <label class="control-label col-md-3">Gender :</label>
                                            <div class="col-lg-6 col-md-8">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <div class="dropdown" style="margin-top: 1%;">
                                                            <select name="personal_info[gender]" id="gender" class="form-control fsc-input">
                                                                <option value="">Select</option>
                                                                <option value="Male" @if($personal_info['gender']=="Male" ) selected @endif>Male</option>
                                                                <option value="Female" @if($personal_info['gender']=="Female" ) selected @endif>Female</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="control-label col-md-3">Marital Status :</label>
                                            <div class="col-lg-6 col-md-8">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <div class="dropdown" style="margin-top: 1%;">
                                                            <select name="personal_info[marital_status]" id="marital" class="form-control fsc-input">
                                                                <option value="">Select</option>
                                                                <option value="Married" @if($personal_info['marital_status']=="Married" ) selected @endif>Married
                                                                </option>
                                                                <option value="Single" @if($personal_info['marital_status']=="Single" ) selected @endif>Single</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="control-label col-md-3">Date of Birth :</label>
                                            <div class="col-lg-6 col-md-8">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <div class="dropdown" style="margin-top: 1%;">
                                                            <input type="text" class="form-control date1 fsc-input datepicker opendate" name="personal_info[dob]" id="month" value="{{($personal_info['dob'] != '') ? date('m/d/Y',strtotime($personal_info['dob'])) : ''}}">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="control-label col-md-3">Languages Known:</label>
                                            <div class="col-lg-6 col-md-8 langcheckbox">
                                                <div class="row">
                                                    <div class="col-sm-4 col-xs-6"><input type="checkbox" @if(in_array('Bengali',$personal_info['languages'])) checked @endif id="lanbengali_Bengali" name="personal_info[languages][]" value="Bengali"> <label class="fsc-form-label" for="lanbengali_Bengali"> Bengali</label></div>
                                                    <div class="col-sm-4 col-xs-6"><input type="checkbox" @if(in_array('English',$personal_info['languages'])) checked @endif id="lanbengali_English" name="personal_info[languages][]" value="English"> <label class="fsc-form-label" for="lanbengali_English"> English</label></div>
                                                    <div class="col-sm-4 col-xs-6"><input type="checkbox" @if(in_array('Gujarati',$personal_info['languages'])) checked @endif id="lanbengali_Gujarati" name="personal_info[languages][]" value="Gujarati"> <label class="fsc-form-label" for="lanbengali_Gujarati"> Gujarati</label></div>
                                                    <div class="col-sm-4 col-xs-6"><input type="checkbox" @if(in_array('Hindi',$personal_info['languages'])) checked @endif id="lanbengali_Hindi" name="personal_info[languages][]" value="Hindi">
                                                        <label class="fsc-form-label" for="lanbengali_Hindi">
                                                            Hindi</label>
                                                    </div>
                                                    <div class="col-sm-4 col-xs-6"><input type="checkbox" @if(in_array('Spanish',$personal_info['languages'])) checked @endif id="lanbengali_Spanish" name="personal_info[languages][]" value="Spanish"> <label class="fsc-form-label" for="lanbengali_Spanish"> Spanish</label></div>
                                                    <div class="col-sm-4 col-xs-6"><input type="checkbox" @if(in_array('Urdu',$personal_info['languages'])) checked @endif id="lanbengali_Urdu" name="personal_info[languages][]" value="Urdu">
                                                        <label class="fsc-form-label" for="lanbengali_Urdu">
                                                            Urdu</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="control-label col-md-3">ID Proof 1 :</label>
                                            <div class="col-lg-6 col-md-8">
                                                <div class="row">
                                                    <div class="col-lg-5 col-md-6 col-xs-7">
                                                        <div class="dropdown" style="margin-top: 1%;">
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
                                                    <div class="col-md-6 col-xs-5">
                                                        <div class="">
                                                            <div class=" ">
                                                                <div class="dropdown" style="margin-top: 5px;">
                                                                    <label class="file-upload btn btn-primary">Browse
                                                                        for file ...
                                                                        <input name="personal_info[proof_1_doc]" style="opecity:0" placeholder="Upload  Image" id="" type="file">
                                                                    </label>
                                                                    <input name="personal_info[proof_1_doc_old]" placeholder="Upload Image" value="{{$personal_info['proof_1_doc']}}" class="form-control fsc-input" id="" type="hidden">
                                                                    <span>
                                                                        <strong></strong>
                                                                    </span>
                                                                </div>
                                                                <p class="pdf-only" style="color:red">pdf file only</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-1">
                                                        @if($personal_info['proof_1_doc'] != '')
                                                        <a data-toggle="modal" num="{{$personal_info['proof_1_doc']}}" class="btn btn-info btn3d Certificate-btn btn3d btn-info
                                                      Certificate-btn openBtnadminlic Pro-btn openCertiModel" id="license_copy2" style="width: 64px;">View</a>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="control-label col-md-3">ID Proof 2 :</label>
                                            <div class="col-lg-6 col-md-8">
                                                <div class="row">
                                                    <div class="col-lg-5 col-md-6 col-xs-7">
                                                        <div class="dropdown" style="margin-top: 1%;">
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
                                                    <div class="col-md-6 col-xs-5">
                                                        <div class="">
                                                            <div class="">
                                                                <div class="dropdown" style="margin-top: 5px;">
                                                                    <label class="file-upload btn btn-primary">Browse
                                                                        for file ...
                                                                        <input name="personal_info[proof_2_doc]" style="opecity:0" placeholder="Upload  Image" id="" type="file">
                                                                    </label>
                                                                    <input name="personal_info[proof_2_doc_old]" placeholder="Upload Image" value="{{$personal_info['proof_2_doc']}}" class="form-control fsc-input" id="" type="hidden"><span>
                                                                        <strong></strong>
                                                                    </span>
                                                                </div>
                                                                <p  class="pdf-only" style="color:red">pdf file only</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-1">
                                                        @if($personal_info['proof_2_doc'] != '')
                                                        <a data-toggle="modal" num="{{$personal_info['proof_2_doc']}}" class="btn btn-info btn3d Certificate-btn btn3d btn-info
                                                      Certificate-btn openBtnproof2 Pro-btn openCertiModel" id="license_copy2" style="width: 64px;">View</a>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="control-label col-md-3 col-xs-4">Resume :</label>
                                            <div class="col-lg-6 col-md-8 col-xs-8">
                                                <div class="row">
                                                    <div class="col-lg-11 col-md-12 col-sm-12 col-xs-12 ">
                                                        <div class="dropdown" style="margin-top: 1%;">
                                                            <label class="file-upload btn btn-primary">Browse for file
                                                                ...
                                                                <input name="personal_info[resume_doc]" style="opecity:0" placeholder="Upload Service Image" id="resume" type="file">
                                                            </label>
                                                            <input name="personal_info[resume_doc_old]" placeholder="Upload Service Image" value="{{$personal_info['resume_doc']}}" class="form-control fsc-input" id="resume_1" type="hidden">
                                                        </div>
                                                        <p class="pdf-only" style="color:red">pdf file only</p>
                                                    </div>
                                                    <div class="col-md-1">
                                                        @if($personal_info['resume_doc'] != '')
                                                        <a data-toggle="modal" num="{{$personal_info['resume_doc']}}" class="btn btn-info btn3d Certificate-btn btn3d btn-info
                                                      Certificate-btn openBtnproof2 Pro-btn openCertiModel" id="license_copy2" style="width: 64px;">View</a>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="control-label col-md-3">Type of Agreement :</label>
                                            <div class="col-lg-6 col-md-8">
                                                <div class="row">
                                                    <div class="col-lg-5 col-md-6 col-xs-7">
                                                        <div class="dropdown" style="margin-top: 1%;">
                                                            <select name="personal_info[type_of_agreement]" class="form-control fsc-input" id="type_agreement">
                                                                <option value="">Select</option>
                                                                <option value="Hiring Letter" @if($personal_info['type_of_agreement']=="Hiring Letter" ) selected @endif>Hiring Letter</option>
                                                                <option value="Employment Agreement" @if($personal_info['type_of_agreement']=="Employment Agreement" ) selected @endif>Employment
                                                                    Agreement</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 col-xs-5">
                                                        <div class="dropdown" style="margin-top: 5px;">
                                                            <label class="file-upload btn btn-primary">Browse for file
                                                                ...
                                                                <input name="personal_info[agreement_doc]" placeholder="Upload Service Image" class="form-control fsc-input" id="agreement" type="file">
                                                            </label>
                                                            <input name="personal_info[agreement_doc_old]" value="{{$personal_info['agreement_doc']}}" placeholder="Upload Service Image" class="form-control fsc-input" id="agreement_1" type="hidden">
                                                            <!-- <img src="https://www.financialservicecenter.net/public/agreement/" alt="" id="blah-3" style="margin-top:10px;width:69px;"> -->
                                                        </div>
                                                        <p class="pdf-only" style="color:red;margin-top: -20px;">pdf file only</p>
                                                    </div>
                                                    <div class="col-md-1">
                                                        @if($personal_info['agreement_doc'] != '')
                                                        <a data-toggle="modal" num="{{$personal_info['agreement_doc']}}" class="btn btn-info btn3d Certificate-btn btn3d btn-info
                                                      Certificate-btn openBtnproof2 Pro-btn openCertiModel" id="license_copy2" style="width: 64px;">View</a>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-tab-title" style="margin-bottom: 5px !important;">
                                            <h4>Emergency Contact Info</h4>
                                        </div>
                                        <div class="form-group row con-person">
                                            <label class="control-label col-md-3 ">Contact Person Name :</label>
                                            <div class="col-lg-6 col-md-8">
                                                <div class="row">
                                                    <div class="col-lg-4 col-md-5 col-xs-5 fsc-element-margin">
                                                        <input type="text" class="form-control fsc-input textonly" id="firstName_1" name="contact_info[first_name]" placeholder="First" value="{{$contact_info['first_name']}}">
                                                    </div>
                                                    <div class="col-lg-4 col-md-2 col-xs-2  fsc-element-margin">
                                                        <input type="text" maxlength="1" class="form-control fsc-input textonly" id="middleName_1" name="contact_info[middle_name]" placeholder="M" value="{{$contact_info['middle_name']}}">
                                                    </div>
                                                    <div class="col-lg-4 col-md-5 col-xs-5 fsc-element-margin">
                                                        <input type="text" class="form-control fsc-input textonly" id="lastName_1" name="contact_info[last_name]" value="{{$contact_info['last_name']}}" placeholder="Last">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="control-label col-md-3">Address 1 :</label>
                                            <div class="col-lg-6 col-md-8">
                                                <input type="text" placeholder="Address 1" class="form-control fsc-input" name="contact_info[address1]" id="address11" value="{{$contact_info['address1']}}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="control-label col-md-3">Address 2:</label>
                                            <div class="col-lg-6 col-md-8">
                                                <input type="text" class="form-control fsc-input" name="contact_info[address2]" id="eaddress1" value="{{$contact_info['address2']}}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="control-label col-md-3">City/State/Zip :</label>
                                            <div class="col-lg-6 col-md-8">
                                                <div class="row">
                                                    <div class="col-lg-5 col-md-4  col-xs-4 fsc-element-margin">
                                                        <input type="text" class="form-control textonly fsc-input" id="ecity" name="contact_info[city]" placeholder="City" value="{{$contact_info['city']}}">
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-xs-4">
                                                        <div class="dropdown" style="margin-top: 1%;">
                                                            <select name="contact_info[state]" id="state" class="form-control fsc-input bfh-statest" data-country="countries_states1">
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
                                                                <option value="GU" @if($contact_info['state']=="GU" ) selected @endif>GU</option>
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
                                                    </div>
                                                    <div class="col-lg-3 col-md-4 col-xs-4 fsc-element-margin">
                                                        <input type="text" class="form-control fsc-input zip" id="ezipcode" maxlength="5" name="contact_info[zipcode]" value="{{$contact_info['zipcode']}}" placeholder="Zip">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="control-label col-md-3">Telephone 1 :</label>
                                            <div class="col-lg-6 col-md-8">
                                                <div class="row">
                                                    <div class="col-lg-5 col-md-4 col-xs-4 fsc-element-margin">
                                                        <input type="text" class="form-control fsc-input phone" id="etelephone1" name="contact_info[telephone1]" placeholder="(000) 000-0000" value="{{$contact_info['telephone1']}}">
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-xs-4">
                                                        <div class="dropdown" style="margin-top: 1%;">
                                                            <select name="contact_info[teletype1]" id="eteletype1" class="form-control fsc-input">
                                                                <option value="">Select</option>
                                                                <option value="Mobile" @if($contact_info['teletype1']=="Mobile" ) selected @endif>Mobile</option>
                                                                <option value="Resident" @if($contact_info['teletype1']=="Resident" ) selected @endif>Resident</option>
                                                                <option value="Work" @if($contact_info['teletype1']=="Work" ) selected @endif>Work</option>
                                                                <option value="Office" @if($contact_info['teletype1']=="Office" ) selected @endif>Office</option>
                                                                <option value="Other" @if($contact_info['teletype1']=="Other" ) selected @endif>Other</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3 col-md-4 col-xs-4 fsc-element-margin">
                                                        <input type="text" class="form-control fsc-input zip" maxlength="5" value="{{$contact_info['ext1']}}" readonly="" id="eext1" name="contact_info[ext1]" placeholder="Ext">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="control-label col-md-3">Telephone 2 :</label>
                                            <div class="col-lg-6 col-md-8">
                                                <div class="row">
                                                    <div class="col-lg-5 col-md-4 col-xs-4 fsc-element-margin">
                                                        <input type="text" class="form-control fsc-input phone" id="etelephone2" name="contact_info[telephone2]" placeholder="(000) 000 0000" value="{{$contact_info['telephone2']}}">
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-xs-4">
                                                        <div class="dropdown" style="margin-top: 1%;">
                                                            <select name="contact_info[teletype2]" id="eteletype2" class="form-control fsc-input">
                                                                <option value="">Select</option>
                                                                <option value="Mobile" @if($contact_info['teletype2']=="Mobile" ) selected @endif>Mobile</option>
                                                                <option value="Resident" @if($contact_info['teletype2']=="Resident" ) selected @endif>Resident</option>
                                                                <option value="Work" @if($contact_info['teletype1']=="Work" ) selected @endif>Work</option>
                                                                <option value="Office" @if($contact_info['teletype2']=="Office" ) selected @endif>Office</option>
                                                                <option value="Other" @if($contact_info['teletype2']=="Other" ) selected @endif>Other</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3 col-md-4 col-xs-4 fsc-element-margin">
                                                        <input type="text" class="form-control fsc-input zip" maxlength="5" value="{{$contact_info['ext2']}}" readonly="" id="eext2" name="contact_info[ext2]" placeholder="Ext">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="control-label col-md-3">Fax :</label>
                                            <div class="col-lg-6 col-md-8">
                                                <div class="row">
                                                    <div class="col-md-5">
                                                        <input type="text" class="form-control fsc-input phone" placeholder="(000) 000 0000" name="contact_info[fax]" id="efax" value="{{$contact_info['fax']}}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="control-label col-md-3">E-mail :</label>
                                            <div class="col-lg-6 col-md-8">
                                                <input type="text" class="form-control fsc-input" name="contact_info[email]" id="eemail" value="{{$contact_info['email']}}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="control-label col-md-3">Relationship :</label>
                                            <div class="col-lg-6 col-md-8">
                                                <input type="text" class="form-control fsc-input" name="contact_info[relationship]" id="relation" value="{{$contact_info['relationship']}}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="control-label col-md-3">Note For Emergency :</label>
                                            <div class="col-lg-6 col-md-8">
                                                <textarea name="contact_info[notes]" id="comments1" rows="1" class="form-control fsc-input">{{$contact_info['notes']}}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <div class="btn-box"style="margin-top: 10px;">
                                        <ul>
                                            <li><input class="btn_new_save " id="primary1" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li>
                                            <li><a class="btn_new_cancel"  href="{{ url('/broker-agent/agentemployee') }}" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Cancel</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <!-- <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="col-md-7 col-md-offset-4">
                                        <div class="btn-box">
                                            <ul>
                                                <li><button type="submit" class="btn primary1 btn-primary1 btn_new_save" id="primary1" style="width:78px !important; padding:0px !important; height:26px !important">Save</button></li>
                                                <li><a href="{{ url('/broker-agent/agentemployee') }}" class="btn btn-danger btn_new_cancel" style="width:78px !important; height:26px !important; padding:0px !important"> Cancel </a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div> -->
                            </form>
                        </div>
                        <div class="tab-pane {{$active5}}" id="5">
                            <form method="post" class="" id="adminform" action="{{ route('agentemployee.update', $emp->id) }}" enctype="multipart/form-data">
                                {{ csrf_field() }} {{ method_field('PATCH') }}
                                <input type="hidden" name="tabtoredirect" value="5">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="row">

                                        <div class="form-tab-title login-title" style="margin-bottom: 5px ;">
                                            <h4>Login Information</h4>
                                            <div class="active-width">
                                                <select name="locked" id="locked" class="form-control" style="height: 25px !important;margin-top: 3px;">
                                                    <option value="">Select</option>
                                                    <option value="1" @if($emp->locked == 1) selected @endif>
                                                        Lock
                                                    </option>
                                                    <option value="0" @if($emp->locked == 0) selected @endif>
                                                        Unlock
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="control-label col-md-3">User Name :</label>
                                            <div class="col-lg-6 col-md-8">
                                                <div class="row">
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                        <input id="uname" class="form-control fsc-input" placeholder="User Name" value="{{ $emp->email }}" readonly="" name="uname" type="text">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="control-label col-md-3">Password :</label>
                                            <div class="col-lg-6 col-md-8">
                                                <div class="row">
                                                    <div class="col-md-12 col-xs-12 pass-box">
                                                        <input placeholder="Password" class="form-control fsc-input" id="newpasspassword" name="password" value="{{ $emp->npassword }}" readonly="" type="password">
                                                        <span toggle="#password" class="fa fa-fw fa-eye field-icon toggle-password" onclick="myFunction()"></span>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="control-label col-md-3">Reset Days :</label>
                                            <div class="col-lg-6 col-md-8">
                                                <div class="row">
                                                    <div class="col-md-3 col-xs-4">
                                                        <input type="text" value="{{$emp->reset}}" class="form-control fsc-input" readonly>
                                                        <select name="reset" id="reset" class="form-control fsc-input disabledd" readonly="" style="pointer-events:none;display:none;">
                                                            <option value=""></option>
                                                            <option value="30" @if ($emp->reset == '30') selected @endif>30
                                                            </option>
                                                            <option value="60" @if ($emp->reset == '60') selected @endif>60
                                                            </option>
                                                            <option value="90" @if ($emp->reset == '90') selected @endif>90
                                                            </option>
                                                            <option value="120" @if ($emp->reset == '120') selected @endif>120
                                                            </option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-4 col-xs-5">
                                                        <input name="reset_date" id="reset_date" @if($emp->resetdate) value="{{ date('m/d/Y',strtotime($emp->resetdate)) }}" @endif
                                                        class="form-control fsc-input" readonly="">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-tab-title">
                                            <h4>Security Information</h4>
                                        </div>
                                        <div class="form-group  ">

                                            <div class="control-label col-md-3">&nbsp;</div>

                                            <div class="col-md-7">

                                                <label class="fsc-form-label" for="myCheck"> Shows Security Question </label><span style="position: absolute;margin-top: 2px;margin-left:10px;"><input type="checkbox" id="myCheck" onclick="myFunction12()" name="myCheck"></span>

                                            </div>

                                        </div>
                                        <div class="questionbox" id="questionbox" style="display:none;">
                                            <div class="form-group row">
                                                <label class="control-label col-md-3">Question 1 :</label>
                                                <div class="col-lg-6 col-md-8">
                                                    <input type="text" class="form-control fsc-input" value="{{$emp->question1}}" readonly>
                                                    <select name="question1" id="question1" class="form-control fsc-input disabledd" readonly="" style="pointer-events:none;display:none;">
                                                        <option value="">Select</option>
                                                        <option value="What was your favorite place to visit as a child?" @if ($emp->question1 == 'What was your favorite place to visit as a child?') selected @endif>What was
                                                            your favorite place to visit as a child?</option>
                                                        <option value="Who is your favorite actor, musician, or artist?" @if ($emp->question1 == 'Who is your favorite actor, musician, or artist?') selected @endif>Who is your
                                                            favorite actor, musician, or artist?</option>
                                                        <option value="What is the name of your favorite pet?" @if ($emp->question1 == 'What is the name of your favorite pet?') selected @endif>What is the
                                                            name of your favorite pet?</option>
                                                        <option value="In what city were you born?" @if ($emp->question1 == 'In what city were you born?') selected @endif>In what city
                                                            were you born?</option>
                                                        <option value="What is the name of your first school?" @if ($emp->question1 == 'What is the name of your first school?') selected @endif>What is the
                                                            name of your first school?</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group row" class="questionbox" id="questionbox">
                                                <label class="control-label col-md-3">Answer 1 :</label>
                                                <div class="col-lg-6 col-md-8 pass-box">
                                                    <input type="password" placeholder="answer1" class="form-control fsc-input" id="answer1" name="answer1" value="{{ $emp->answer1 }}" readonly=""> <span toggle="#answer1" class="fa fa-fw fa-eye field-icon toggle-password"></span>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label class="control-label col-md-3">Question 2 :</label>
                                                <div class="col-lg-6 col-md-8">
                                                    <input type="text" class="form-control fsc-input" value="{{$emp->question2}}" readonly>
                                                    <select name="question2" id="question2" class="form-control fsc-input disabledd" readonly="" style="pointer-events:none;display:none;">
                                                        <option value="">Select</option>
                                                        <option value="What is your favorite movie?" @if ($emp->question2 == 'What is your favorite movie?') selected @endif>What is your
                                                            favorite movie?</option>
                                                        <option value="What was the make of your first car?" @if ($emp->question2 == 'What was the make of your first car?') selected @endif>What was the
                                                            make of your first car?</option>
                                                        <option value="What is your favorite color?" @if ($emp->question2 == 'What is your favorite color?') selected @endif>What is your
                                                            favorite color?</option>
                                                        <option value="What is your father's middle name?" @if ($emp->question2 == "What is your father's middle name?") selected @endif>What is your
                                                            fathers middle name?</option>
                                                        <option value="What is the name of your first grade teacher?" @if ($emp->question2 == 'What is the name of your first grade teacher?') selected @endif>What is the
                                                            name of your first grade teacher?</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label class="control-label col-md-3">Answer 2 :</label>
                                                <div class="col-lg-6 col-md-8 pass-box">
                                                    <input type="password" placeholder="answer2" class="form-control fsc-input" id="answer2" name="answer2" value="{{ $emp->answer2 }}" readonly=""> <span toggle="#answer2" class="fa fa-fw fa-eye field-icon toggle-password"></span>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label class="control-label col-md-3">Question 3 :</label>
                                                <div class="col-lg-6 col-md-8">
                                                    <input type="text" class="form-control fsc-input" value="{{$emp->question3}}" readonly>
                                                    <select name="question3" id="question3" class="form-control fsc-input disabledd" readonly="" style="pointer-events:none;display:none;">
                                                        <option value="">Select</option>
                                                        <option value="What was your high school mascot?" @if ($emp->question3 == 'What was your high school mascot?') selected @endif>What was
                                                            your high school mascot?</option>
                                                        <option value="Which is your favorite web browser?" @if ($emp->question3 == 'Which is your favorite web browser?') selected @endif>Which is
                                                            your favorite web browser?</option>
                                                        <option value="In what year was your father born?" @if ($emp->question3 == 'In what year was your father born?') selected @endif>In what year
                                                            was your father born?</option>
                                                        <option value="What is the name of your favorite childhood friend?" @if ($emp->question3 == 'What is the name of your favorite childhood friend?') selected @endif>What is the
                                                            name of your favorite childhood friend?</option>
                                                        <option value="What was your favorite food as a child?" @if ($emp->question3 == 'What was your favorite food as a child?') selected @endif>What was
                                                            your favorite food as a child?</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label class="control-label col-md-3">Answer 3 :</label>
                                                <div class="col-lg-6 col-md-8 pass-box">
                                                    <input type="password" placeholder="answer3" class="form-control fsc-input" id="answer3" name="answer3" value="{{ $emp->answer3 }}" readonly=""> <span toggle="#answer3" class="fa fa-fw fa-eye field-icon toggle-password"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <div class="btn-box">
                                        <ul>
                                            <li><input class="btn_new_save " id="primary1" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li>
                                            <li><a class="btn_new_cancel" href="{{ url('/broker-agent/agentemployee') }}" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Cancel</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <!-- <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="col-md-7 col-md-offset-3" >
                                        <div class="btn-box">
                                            <ul>
                                                <li><button type="submit" class="btn primary1 btn-primary1 btn_new_save" id="primary1" style="width:78px !important; height:26px !important; padding:0px !important">Save</button></li>
                                                <li><a href="{{ url('/broker-agent/agentemployee') }}" class="btn btn-danger btn_new_cancel" style="width:78px !important; height:26px !important; padding:0px !important"> Cancel </a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div> -->
                            </form>
                        </div>
                        <div class="tab-pane Div_User_Right {{$active6}}" id="6">
                            <form method="post" class="" id="adminform" action="{{ route('agentemployee.update', $emp->id) }}" enctype="multipart/form-data">
                                {{ csrf_field() }} {{ method_field('PATCH') }}
                                <input type="hidden" name="tabtoredirect" value="6">
                                <div class="form-tab-title">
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
                                        <div class="some-class">
                                            <div class="">

                                                <input type="radio" class="radio" name="sameasadminallrights" value="1" id="sameasadminallrights" @if($emp->sameasadminallrights == '1') checked @endif />
                                                <label for="sameasadminallrights" style="padding:0px 1em 0px 8px;margin-top: -4px;">Same as admin all rights</label>
                                            </div>
                                            <div class="">

                                                <input type="radio" class="radio" name="sameasadminallrights" value="0" id="sameasnotadminallrights" @if($emp->sameasadminallrights == '0') checked @else checked @endif />
                                                <label for="sameasnotadminallrights" style="padding:0px 1em 0px 8px;margin-top: -4px;">Same as not admin all rights</label>
                                            </div>
                                        </div>

                                    </ul>
                                    <ul class="nav nav-tabs tabnew" style="padding:0px 10px 0px 10px !important;background: #e6e6e6 !important;border: 1px solid #3598dc !important;border-bottom:0px solid #e6e6e6 !important;clear: both;border-radius: 0 !important; @if($emp->sameasadminallrights == '1') display: none; @endif">
                                        <li class="active"><a data-toggle="tab" href="#utab1" style="color:#000 !Important;" aria-expanded="true">Insurance Company Mgmt</a></li>
                                        <li class=""><a data-toggle="tab" href="#utab2" style="color:#000 !Important;" aria-expanded="false">Agent / Broker
                                                Mgmt</a></li>
                                        <li class=""><a data-toggle="tab" href="#utab3" style="color:#000 !Important;" aria-expanded="false">Member
                                                Mgmt</a></li>
                                        <li class=""><a data-toggle="tab" href="#utab4" style="color:#000 !Important;" aria-expanded="false">Report</a></li>
                                        <li class=""><a data-toggle="tab" href="#utab5" style="color:#000 !Important;" aria-expanded="false">Tech Support</a></li>
                                        <li class=""><a data-toggle="tab" href="#utab6" style="color:#000 !Important;" aria-expanded="false">Email
                                                Access</a></li>
                                        <li class=""><a data-toggle="tab" href="#utab8" style="color:#000 !Important;" aria-expanded="false">SetUp</a></li>
                                        <li class=""><a data-toggle="tab" href="#utab7" style="color:#000 !Important;" aria-expanded="false">Other</a></li>
                                    </ul>
                                    <div class="tab-content displayallcheckbox" style="border-top:none !important; @if($emp->sameasadminallrights == '1') display: none; @endif">
                                        <div id="utab1" class="tab-pane fade active in">
                                            <div class="userpermissionbox">
                                                <div class="row">
                                                    <div class="col-md-4"><label class="perttl pull-right left_991">Insurance Company</label></div>
                                                    <div class="col-md-5">
                                                        <ul class="chkboxtab">
                                                            <li>
                                                                <input type="checkbox" id="insurance_cmp_all_access" name="insurance_cmp_all_access" value="1" @if($emp->insurance_cmp_all_access == '1') checked @endif class="check">All


                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="insurance_cmp_add_access" name="insurance_cmp_add_access" value="1" class="check" @if($emp->insurance_cmp_add_access == '1') checked @endif>Add

                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="insurance_cmp_edit_access" name="insurance_cmp_edit_access" value="1" class="check" @if($emp->insurance_cmp_edit_access == '1') checked @endif>Edit

                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="insurance_cmp_view_access" name="insurance_cmp_view_access" value="1" class="check" @if($emp->insurance_cmp_view_access == '1') checked @endif>View

                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="insurance_cmp_delete_access" name="insurance_cmp_delete_access" onclick="return false" value="1" class="check" @if($emp->insurance_cmp_delete_access == '1') checked @endif>Delete

                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-4"><label class="perttl pull-right left_991">Basic Info</label></div>
                                                    <div class="col-md-5">
                                                        <ul class="chkboxtab">
                                                            <li>
                                                                <input type="checkbox" id="insurance_basicinfo_tab" name="insurance_basicinfo_tab" value="1" class="check" @if($emp->insurance_basicinfo_tab == '1') checked @endif>View

                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-4"><label class="perttl pull-right left_991">Contacts</label></div>
                                                    <div class="col-md-5">
                                                        <ul class="chkboxtab">
                                                            <li>
                                                                <input type="checkbox" id="insurance_Contact_tab" name="insurance_Contact_tab" value="1" class="check" @if($emp->insurance_Contact_tab == '1') checked @endif>View

                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-4"><label class="perttl pull-right left_991">Application</label></div>
                                                    <div class="col-md-5">
                                                        <ul class="chkboxtab">
                                                            <li>
                                                                <input type="checkbox" id="insurance_application_tab" name="insurance_application_tab" value="1" class="check" @if($emp->insurance_application_tab == '1') checked @endif>View

                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-4"><label class="perttl pull-right left_991">Agreement / License</label></div>
                                                    <div class="col-md-5">
                                                        <ul class="chkboxtab">
                                                            <li>
                                                                <input type="checkbox" id="insurance_Agreement_tab" name="insurance_Agreement_tab" value="1" class="check" @if($emp->insurance_Agreement_tab == '1') checked @endif>View

                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-4"><label class="perttl pull-right left_991">Rating</label></div>
                                                    <div class="col-md-5">
                                                        <ul class="chkboxtab">
                                                            <li>
                                                                <input type="checkbox" id="insurance_Rating_tab" name="insurance_Rating_tab" value="1" class="check" @if($emp->insurance_Rating_tab == '1') checked @endif>View

                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-4"><label class="perttl pull-right left_991">Product</label></div>
                                                    <div class="col-md-5">
                                                        <ul class="chkboxtab">
                                                            <li>
                                                                <input type="checkbox" id="insurance_Product_tab" name="insurance_Product_tab" value="1" class="check" @if($emp->insurance_Product_tab == '1') checked @endif>View

                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-4"><label class="perttl pull-right left_991">Commission</label></div>
                                                    <div class="col-md-5">
                                                        <ul class="chkboxtab">
                                                            <li>
                                                                <input type="checkbox" id="insurance_Commission_tab" name="insurance_Commission_tab" value="1" class="check" @if($emp->insurance_Commission_tab == '1') checked @endif>View

                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-4"><label class="perttl pull-right left_991">Other Info</label></div>
                                                    <div class="col-md-5">
                                                        <ul class="chkboxtab">
                                                            <li>
                                                                <input type="checkbox" id="insurance_OtherInfo_tab" name="insurance_OtherInfo_tab" value="1" class="check" @if($emp->insurance_OtherInfo_tab == '1') checked @endif>View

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
                                                                <input type="checkbox" id="insurance_Agentwork_all_access" name="insurance_Agentwork_all_access" value="1" class="check" @if($emp->insurance_Agentwork_all_access == '1') checked @endif class="check" >All

                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="addaccess1" name="editaccess" value="Edit" class="check">Add
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="editaccess1" name="editaccess" value="Edit" class="check">Edit
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="updateaccess1" name="updateaccess" value="Edit" class="check">View
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="deleteaccess1" name="deleteaccess" value="Edit" class="check" onclick="return false">Delete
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
                                                                <input type="checkbox" id="insurance_Agentwork_all_access1" name="insurance_Agentwork_all_access1" value="1" class="check" @if($emp->insurance_Agentwork_all_access1 == '1') checked @endif class="check" >All

                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="addaccess2" name="editaccess" value="Edit" class="check">Add
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="editaccess2" name="editaccess" value="Edit" class="check">Edit
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="updateaccess2" name="updateaccess" value="Edit" class="check">View
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="deleteaccess2" name="deleteaccess" value="Edit" class="check" onclick="return false">Delete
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
                                                                <input type="checkbox" id="insurance_Agentwork_all_access2" name="insurance_Agentwork_all_access2" value="1" class="check" @if($emp->insurance_Agentwork_all_access2 == '1') checked @endif class="check" >All

                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="addaccess3" name="editaccess" value="Edit" class="check">Add
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="editaccess3" name="editaccess" value="Edit" class="check">Edit
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="updateaccess3" name="updateaccess" value="Edit" class="check">View
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="deleteaccess3" name="deleteaccess" value="Edit" class="check" onclick="return false">Delete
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
                                                                <input type="checkbox" id="insurance_Agentwork_all_access3" name="insurance_Agentwork_all_access3" value="1" class="check" @if($emp->insurance_Agentwork_all_access3 == '1') checked @endif class="check" >All

                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="addaccess4" name="editaccess" value="Edit" class="check">Add
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="editaccess4" name="editaccess" value="Edit" class="check">Edit
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="updateaccess4" name="updateaccess" value="Edit" class="check">View
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="deleteaccess4" name="deleteaccess" value="Edit" class="check" onclick="return false">Delete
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
                                                                <input type="checkbox" id="insurance_Agentwork_all_access4" name="insurance_Agentwork_all_access4" value="1" class="check" @if($emp->insurance_Agentwork_all_access4 == '1') checked @endif class="check" >All

                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="addaccess5" name="editaccess" value="Edit" class="check">Add
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="editaccess5" name="editaccess" value="Edit" class="check">Edit
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="updateaccess5" name="updateaccess" value="Edit" class="check">View
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="deleteaccess5" name="deleteaccess" value="Edit" class="check" onclick="return false">Delete
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-3"><label class="perttl pull-right left_991">Upload</label></div>
                                                    <div class="col-md-9">
                                                        <ul class="chkboxtab">
                                                            <li>
                                                                <input type="checkbox" id="insurance_Agentwork_all_access5" name="insurance_Agentwork_all_access5" value="1" class="check" @if($emp->insurance_Agentwork_all_access5 == '1') checked @endif class="check" >All

                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="addaccess6" name="editaccess" value="Edit" class="check">Add
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="editaccess6" name="editaccess" value="Edit" class="check">Edit
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="updateaccess6" name="updateaccess" value="Edit" class="check">View
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="deleteaccess6" name="deleteaccess" value="Edit" class="check" onclick="return false">Delete
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-3"><label class="perttl pull-right left_991">Agent Lead Prospect</label></div>
                                                    <div class="col-md-9">
                                                        <ul class="chkboxtab">
                                                            <li>
                                                                <input type="checkbox" id="insurance_Agentwork_all_access6" name="insurance_Agentwork_all_access6" value="1" class="check" @if($emp->insurance_Agentwork_all_access6 == '1') checked @endif class="check" >All

                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="addaccess7" name="taskadd" value="1" class="check" @if($emp->taskadd == '1') checked @endif>Add
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="editaccess7" name="taskedit" value="1" class="check" @if($emp->taskedit == '1') checked @endif>Edit
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="updateaccess7" name="taskviews" value="1" class="check" @if($emp->taskviews == '1') checked @endif>View
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="deleteaccess7" name="taksdelete" value="1" onclick="return false" class="check" @if($emp->taksdelete == '1') checked @endif>Delete
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-3"><label class="perttl pull-right left_991">Agent Agency</label></div>
                                                    <div class="col-md-9">
                                                        <ul class="chkboxtab">
                                                            <li>
                                                                <input type="checkbox" id="insurance_Agentwork_all_access7" name="insurance_Agentwork_all_access7" value="1" class="check" @if($emp->insurance_Agentwork_all_access7 == '1') checked @endif class="check" >All

                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="addaccess8" name="messageadd" value="1" class="check" @if($emp->messageadd == '1') checked @endif>Add
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="editaccess8" name="messageedit" value="1" class="check" @if($emp->messageedit == '1') checked @endif>Edit
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="updateaccess8" name="messageviews" value="1" class="check" @if($emp->messageviews == '1') checked @endif>View
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="deleteaccess8" name="messagedelete" value="1" onclick="return false" class="check" @if($emp->messagedelete == '1') checked @endif>Delete
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-3"><label class="perttl pull-right left_991">Agent / Agency -- Inquiry</label></div>
                                                    <div class="col-md-9">
                                                        <ul class="chkboxtab">
                                                            <li>
                                                                <input type="checkbox" id="insurance_all_accessInquiry" name="insurance_all_accessInquiry" value="1" class="check" @if($emp->insurance_all_accessInquiry == '1') checked @endif class="check" >All

                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="addaccess8Inquiry" name="addInquiry" value="1" class="check" @if($emp->addInquiry == '1') checked @endif>Add
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="editInquiry" name="editInquiry" value="1" class="check" @if($emp->editInquiry == '1') checked @endif>Edit
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="Inquiryviews" name="Inquiryviews" value="1" class="check" @if($emp->Inquiryviews == '1') checked @endif>View
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="Inquirydelete" name="Inquirydelete" value="1" onclick="return false" class="check" @if($emp->Inquirydelete == '1') checked @endif>Delete
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-3"><label class="perttl pull-right left_991">Agent / Agency Registration</label></div>
                                                    <div class="col-md-9">
                                                        <ul class="chkboxtab">
                                                            <li>
                                                                <input type="checkbox" id="insurance_all_accessRegistration" name="insurance_all_accessRegistration" value="1" class="check" @if($emp->insurance_all_accessRegistration == '1') checked @endif class="check" >All

                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="addaccess8Registration" name="addRegistration" value="1" class="check" @if($emp->addRegistration == '1') checked @endif>Add
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="editRegistration" name="editRegistration" value="1" class="check" @if($emp->editRegistration == '1') checked @endif>Edit
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="Registrationviews" name="Registrationviews" value="1" class="check" @if($emp->Registrationviews == '1') checked @endif>View
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="Registrationdelete" name="Registrationdelete" value="1" onclick="return false" class="check" @if($emp->Registrationdelete == '1') checked @endif>Delete
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-3"><label class="perttl pull-right left_991">Appointment</label></div>
                                                    <div class="col-md-9">
                                                        <ul class="chkboxtab">
                                                            <li>
                                                                <input type="checkbox" id="insurance_Agentwork_all_access8" name="insurance_Agentwork_all_access8" value="1" class="check" @if($emp->insurance_Agentwork_all_access8 == '1') checked @endif class="check" >All

                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="addaccess9" name="appointmentviews" value="1" class="check" @if($emp->appointmentviews == '1') checked @endif>Appointment Views
                                                            </li>

                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-3"><label class="perttl pull-right left_991">Leave Application</label></div>
                                                    <div class="col-md-9">
                                                        <ul class="chkboxtab">
                                                            <li>
                                                                <input type="checkbox" id="insurance_Agentwork_all_access9" name="insurance_Agentwork_all_access9" value="1" class="check" @if($emp->insurance_Agentwork_all_access9 == '1') checked @endif class="check" >All

                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="addaccess10" name="leaveadd" value="1" class="check" @if($emp->leaveadd == '1') checked @endif>Add
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="editaccess10" name="leaveedit" value="1" class="check" @if($emp->leaveedit == '1') checked @endif>Edit
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="updateaccess10" name="leaveviews" value="1" class="check" @if($emp->leaveviews == '1') checked @endif>Views
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="deleteaccess10" name="leavedelete" value="1" onclick="return false" class="check" @if($emp->leavedelete == '1') checked @endif>Delete
                                                            </li>

                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-3"><label class="perttl pull-right left_991">Calendar</label></div>
                                                    <div class="col-md-9">
                                                        <ul class="chkboxtab">
                                                            <li>
                                                                <input type="checkbox" id="insurance_Agentwork_all_access10" name="insurance_Agentwork_all_access10" value="1" class="check" @if($emp->insurance_Agentwork_all_access10 == '1') checked @endif class="check" >All

                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="addaccess11" name="editaccess" value="Edit" class="check">Add
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="editaccess11" name="editaccess" value="Edit" class="check">Edit
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="updateaccess11" name="updateaccess" value="Edit" class="check">View
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="deleteaccess11" name="deleteaccess" value="Edit" class="check" onclick="return false">Delete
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
                                                                <input type="checkbox" id="insurance_Member_all_access" name="insurance_Member_all_access" value="1" class="check" @if($emp->insurance_Member_all_access == '1') checked @endif class="check" >All

                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="addaccess010" name="lead_views" value="1" class="check" @if($emp->lead_views == '1') checked @endif>Add
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="editaccess020" name="lead_add" value="1" class="check" @if($emp->lead_add == '1') checked @endif>Edit
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="updateaccess030" name="lead_edit" value="1" class="check" @if($emp->lead_edit == '1') checked @endif>View
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="deleteaccess040" name="lead_delete" onclick="return false" value="1" class="check" @if($emp->lead_delete == '1') checked @endif>Delete
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <!--<div class="row">
                                                        <div class="col-md-3"><label
                                                                class="perttl pull-right left_991">FSC EE Schedule
                                                            </label></div>
                                                        <div class="col-md-9">
                                                            <ul class="chkboxtab">
                                                                 <li>
                                                                   <input type="checkbox" id="insurance_Member_all_access1"
                                                                    name="insurance_Member_all_access1"
                                                                    value="1" class="check" @if($emp->insurance_Member_all_access1 == '1') checked @endif class="check" >
                                                                    <label for="insurance_cmp_all_access"
                                                                    class="chklabel">All</label>
                                                                </li>
                                                                <li>
                                                                    <input type="checkbox" id="addaccess011"
                                                                        name="editaccess" value="Edit"
                                                                        class="check"> <label for="addaccess010"
                                                                        class="chklabel">Add</label>
                                                                </li>
                                                                <li>
                                                                    <input type="checkbox" id="editaccess021"
                                                                        name="editaccess" value="Edit"
                                                                        class="check"> <label for="editaccess020"
                                                                        class="chklabel">Edit</label>
                                                                </li>
                                                                <li>
                                                                    <input type="checkbox" id="updateaccess031"
                                                                        name="updateaccess" value="Edit"
                                                                        class="check"> <label for="updateaccess030"
                                                                        class="chklabel">View</label>
                                                                </li>
                                                                <li>
                                                                    <input type="checkbox" id="deleteaccess041"
                                                                        name="deleteaccess" value="Edit"
                                                                        class="check"> <label for="deleteaccess040"
                                                                        class="chklabel">Delete</label>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-3"><label
                                                                class="perttl pull-right left_991">FSC EE Leave
                                                                Application</label></div>
                                                        <div class="col-md-9">
                                                            <ul class="chkboxtab">
                                                                 <li>
                                                                   <input type="checkbox" id="insurance_Member_all_access2"
                                                                    name="insurance_Member_all_access2"
                                                                    value="1" class="check" @if($emp->insurance_Member_all_access2 == '1') checked @endif class="check" >
                                                                    <label for="insurance_cmp_all_access"
                                                                    class="chklabel">All</label>
                                                                </li>
                                                                <li>
                                                                    <input type="checkbox" id="addaccess012"
                                                                        name="editaccess" value="Edit"
                                                                        class="check"> <label for="addaccess012"
                                                                        class="chklabel">Add</label>
                                                                </li>
                                                                <li>
                                                                    <input type="checkbox" id="editaccess022"
                                                                        name="editaccess" value="Edit"
                                                                        class="check"> <label for="editaccess01"
                                                                        class="chklabel">Edit</label>
                                                                </li>
                                                                <li>
                                                                    <input type="checkbox" id="updateaccess032"
                                                                        name="updateaccess" value="Edit"
                                                                        class="check"> <label for="updateaccess01"
                                                                        class="chklabel">View</label>
                                                                </li>
                                                                <li>
                                                                    <input type="checkbox" id="deleteaccess042"
                                                                        name="deleteaccess" value="Edit"
                                                                        class="check"> <label for="deleteaccess01"
                                                                        class="chklabel">Delete</label>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>-->
                                                <div class="row">
                                                    <div class="col-md-3"><label class="perttl pull-right left_991">Member</label>
                                                    </div>
                                                    <div class="col-md-9">
                                                        <ul class="chkboxtab">
                                                            <li>
                                                                <input type="checkbox" id="insurance_Member_all_access3" name="insurance_Member_all_access3" value="1" class="check" @if($emp->insurance_Member_all_access3 == '1') checked @endif class="check" >All

                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="addaccess0123" name="client_emp_rights_add" value="1" class="check" @if($emp->client_emp_rights_add == '1') checked @endif>Add

                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="editaccess023" name="client_emp_rights_edit" value="1" class="check" @if($emp->client_emp_rights_edit == '1') checked @endif>Edit
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="updateaccess033" name="client_emp_rights_view" value="1" class="check" @if($emp->client_emp_rights_view == '1') checked @endif>View
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="deleteaccess04412" name="client_emp_rights_delete" onclick="return false" value="1" class="check" @if($emp->client_emp_rights_delete == '1') checked @endif >Delete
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
                                                                <input type="checkbox" id="insurance_Memberaccessmeminquiry" name="insurance_Memberaccessmeminquiry" value="1" class="check" @if($emp->insurance_Memberaccessmeminquiry == '1') checked @endif class="check" >All

                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="meminquiry_emp_rights_add" name="meminquiry_emp_rights_add" value="1" class="check" @if($emp->meminquiry_emp_rights_add == '1') checked @endif>Add

                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="meminquiry_emp_rights_edit" name="meminquiry_emp_rights_edit" value="1" class="check" @if($emp->meminquiry_emp_rights_edit == '1') checked @endif>Edit
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="meminquiry_emp_rights_view" name="meminquiry_emp_rights_view" value="1" class="check" @if($emp->meminquiry_emp_rights_view == '1') checked @endif>View
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="meminquiry_emp_rights_delete" name="meminquiry_emp_rights_delete" onclick="return false" value="1" class="check" @if($emp->meminquiry_emp_rights_delete == '1') checked @endif >Delete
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
                                                                <input type="checkbox" id="insurance_MemberaccessmemRegistration" name="insurance_MemberaccessmemRegistration" value="1" class="check" @if($emp->insurance_MemberaccessmemRegistration == '1') checked @endif class="check" >All

                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="memRegistration_emp_rights_add" name="memRegistration_emp_rights_add" value="1" class="check" @if($emp->memRegistration_emp_rights_add == '1') checked @endif>Add

                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="memRegistration_emp_rights_edit" name="memRegistration_emp_rights_edit" value="1" class="check" @if($emp->memRegistration_emp_rights_edit == '1') checked @endif>Edit
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="memRegistration_emp_rights_view" name="memRegistration_emp_rights_view" value="1" class="check" @if($emp->memRegistration_emp_rights_view == '1') checked @endif> View
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="memRegistration_emp_rights_delete" name="memRegistration_emp_rights_delete" onclick="return false" value="1" class="check" @if($emp->memRegistration_emp_rights_delete == '1') checked @endif >Delete
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <!--<div class="row">
                                                        <div class="col-md-3"><label
                                                                class="perttl pull-right left_991">FSC Client
                                                                Service</label></div>
                                                        <div class="col-md-9">
                                                            <ul class="chkboxtab">
                                                                <li>
                                                                    <input type="checkbox" id="editaccess024"
                                                                        name="clientservice_rights" value="1"
                                                                        class="check"> <label for="clientservicerights"
                                                                        class="chklabel">Client Service</label>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>-->
                                            </div>
                                            <div class="clear"></div>
                                        </div>
                                        <div id="utab8" class="tab-pane fade">
                                            <div class="userpermissionbox">
                                                <div class="row">
                                                    <div class="col-md-3"><label class="perttl pull-right left_991">FSC EE County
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
                                                                <input type="checkbox" id="deleteaccess03" name="emp_delete_county_rights" value="1" class="check" onclick="return false" @if($emp->emp_delete_county_rights == '1') checked @endif class="check">Delete
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-3"><label class="perttl pull-right left_991">FSC EE Bank</label>
                                                    </div>
                                                    <div class="col-md-9">
                                                        <ul class="chkboxtab">
                                                            <li>
                                                                <input type="checkbox" id="insurance_setup_all_access1" name="insurance_setup_all_access1" value="1" class="check" @if($emp->insurance_setup_all_access1 == '1') checked @endif class="check" >All

                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="addaccess_bank" name="emp_add_bank_rights" value="1" class="check" @if($emp->emp_add_bank_rights == '1') checked @endif class="check">Add
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="editaccess_bank" name="emp_edit_bank_rights" value="1" class="check" @if($emp->emp_edit_bank_rights == '1') checked @endif class="check">Edit
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="updateaccess_bank" name="emp_view_bank_rights" value="1" class="check" @if($emp->emp_view_bank_rights == '1') checked @endif class="check" >View
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="deleteaccess_bank" name="emp_delete_bank_rights" value="1" class="check" onclick="return false" @if($emp->emp_delete_bank_rights == '1') checked @endif class="check">Delete
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-3"><label class="perttl pull-right left_991">FSC EE Vendor</label>
                                                    </div>
                                                    <div class="col-md-9">
                                                        <ul class="chkboxtab">
                                                            <li>
                                                                <input type="checkbox" id="insurance_setup_all_access2" name="insurance_setup_all_access2" value="1" class="check" @if($emp->insurance_setup_all_access2 == '1') checked @endif class="check" >All

                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="client_addaccess_bank" name="emp_add_vendor_rights" value="1" class="check" @if($emp->emp_add_vendor_rights == '1') checked @endif class="check" >Add
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="emp_edit_vendor_rights" name="emp_edit_vendor_rights" value="1" class="check" @if($emp->emp_edit_vendor_rights == '1') checked @endif class="check">Edit
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="emp_view_vendor_rights" name="emp_view_vendor_rights" value="1" class="check" @if($emp->emp_view_vendor_rights == '1') checked @endif class="check">View
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="emp_delete_vendor_rights" name="emp_delete_vendor_rights" value="1" class="check" onclick="return false" @if($emp->emp_delete_vendor_rights == '1') checked @endif class="check">Delete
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
                                                                <input type="checkbox" id="insurance_setup_all_access3" name="insurance_setup_all_access3" value="1" class="check" @if($emp->insurance_setup_all_access3 == '1') checked @endif class="check" >All

                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="emp_add_access_howtodo" name="emp_add_access_howtodo" value="1" class="check" @if($emp->emp_add_access_howtodo == '1') checked @endif>Add
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="emp_edit_access_howtodo" name="emp_edit_access_howtodo" value="1" class="check" @if($emp->emp_edit_access_howtodo == '1') checked @endif>Edit
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="emp_view_access_howtodo" name="emp_view_access_howtodo" value="1" class="check" @if($emp->emp_view_access_howtodo == '1') checked @endif>View
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="emp_delete_access_howtodo" name="emp_delete_access_howtodo" value="1" onclick="return false" class="check" @if($emp->emp_delete_access_howtodo == '1') checked @endif>Delete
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
                                                                <input type="checkbox" id="email_access" name="email_access" value="1" class="check" @if($emp->email_access == '1') checked @endif>Views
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
                                                                <input type="checkbox" id="form_setup_all_access1" name="form_setup_all_access1" value="1" class="check" @if($emp->form_setup_all_access1 == '1') checked @endif class="check" >All

                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="addaccess_form" name="emp_add_form_rights" value="1" class="check" @if($emp->emp_add_form_rights == '1') checked @endif class="check" >Add
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="editaccess_form" name="emp_edit_form_rights" value="1" class="check" @if($emp->emp_edit_form_rights == '1') checked @endif class="check" >Edit
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="updateaccess_form" name="emp_view_form_rights" value="1" class="check" @if($emp->emp_view_form_rights == '1') checked @endif class="check">View
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="deleteaccess_form" name="emp_delete_form_rights" value="1" class="check" onclick="return false" @if($emp->emp_delete_form_rights == '1') checked @endif class="check" >Delete
                                                            </li>
                                                        </ul>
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
                                                                class="check"> View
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
                                                                class="check">View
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
                                                                value="1" class="check">View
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
                                                                <input type="checkbox" id="insurance_tech_all_access" name="insurance_tech_all_access" value="1" class="check" @if($emp->insurance_tech_all_access == '1') checked @endif class="check" >All

                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="addaccess001" name="editaccess" value="Edit" class="check">Add
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="editaccess002" name="editaccess" value="Edit" class="check">Edit
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="updateaccess003" name="updateaccess" value="Edit" class="check">View
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="deleteaccess004" name="deleteaccess" value="Edit" class="check" onclick="return false">Delete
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
                                                                <input type="checkbox" id="insurance_tech_all_access1" name="insurance_tech_all_access1" value="1" class="check" @if($emp->insurance_tech_all_access1 == '1') checked @endif class="check" >All

                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="addaccess0001" name="editaccess" value="Edit" class="check">Add
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="editaccess0002" name="editaccess" value="Edit" class="check">Edit
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="updateaccess0003" name="updateaccess" value="Edit" class="check">View
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="deleteaccess0004" name="deleteaccess" value="Edit" class="check" onclick="return false">Delete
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
                                                                <input type="checkbox" id="insurance_tech_all_access2" name="insurance_tech_all_access2" value="1" class="check" @if($emp->insurance_tech_all_access2 == '1') checked @endif class="check">All

                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="addaccess00001" name="editaccess" value="Edit" class="check">Add
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="editaccess00002" name="editaccess" value="Edit" class="check">Edit
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="updateaccess00003" name="updateaccess" value="Edit" class="check">View
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="deleteaccess00004" name="deleteaccess" value="Edit" class="check" onclick="return false">Delete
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
                                                                <input type="checkbox" id="insurance_tech_all_access3" name="insurance_tech_all_access3" value="1" class="check" @if($emp->insurance_tech_all_access3 == '1') checked @endif class="check" >All

                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="addtech00001" name="editaccess" value="Edit" class="check">Add
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="edittech00002" name="editaccess" value="Edit" class="check">Edit
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="updatetech00003" name="updateaccess" value="Edit" class="check">View
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="deletetech00004" name="deleteaccess" value="Edit" class="check" onclick="return false">Delete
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
                                                                <input type="checkbox" id="insurance_tech_all_access5" name="insurance_tech_all_access5" value="1" class="check" @if($emp->insurance_tech_all_access5 == '1') checked @endif class="check" >All

                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="addtiming00001" name="editaccess" value="Edit" class="check">Add
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="edittiming00002" name="editaccess" value="Edit" class="check">Edit
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="updatetiming00003" name="updateaccess" value="Edit" class="check">View
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="deletetiming00004" name="deleteaccess" value="Edit" class="check" onclick="return false">Delete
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
                                                                <input type="checkbox" id="insurance_tech_all_access6" name="insurance_tech_all_access6" value="1" class="check" @if($emp->insurance_tech_all_access6 == '1') checked @endif class="check" >All

                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="addsystem00001" name="editaccess" value="Edit" class="check">Add
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="editsystem00002" name="editaccess" value="Edit" class="check">Edit
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="updatesystem00003" name="updateaccess" value="Edit" class="check">View
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="deletesystem00004" name="deleteaccess" value="Edit" class="check" onclick="return false">Delete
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
                                                                <input type="checkbox" id="insurance_tech_all_access7" name="insurance_tech_all_access7" value="1" class="check" @if($emp->insurance_tech_all_access7 == '1') checked @endif class="check" >All

                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="addsheet00001" name="editaccess" value="Edit" class="check">Add
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="editsheet00002" name="editaccess" value="Edit" class="check"> Edit
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="updatesheet00003" name="updateaccess" value="Edit" class="check">View
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="deletesheet00004" name="deleteaccess" value="Edit" class="check" onclick="return false">Delete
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
                                                                <input type="checkbox" id="insurance_other_all_access" name="insurance_other_all_access" value="1" class="check" @if($emp->insurance_other_all_access == '1') checked @endif class="check" >All

                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="addaccess01" name="editaccess" value="Edit" class="check">Add
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="editaccess01" name="editaccess" value="Edit" class="check">Edit
                                                            </li>
                                                            <li>
                                                                <input type="checkbox" id="updateaccess01" name="updateaccess" value="Edit" class="check">View
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="clear"></div>
                                        </div>
                                    </div>
                                </div>














                                <!-- <div class="form-tab-title">
                                        <h4>User Rights</h4>
                                    </div>
                                    <div class="form-group mt-50px">
                                        <label class="control-label col-md-3"
                                            style="border-bottom: 1px solid #cdc9c9;padding: 7px 10px;background: #ebebeb;">Support
                                            Type :</label>
                                        <div class="col-md-6 border-left-grey" style="padding:0px;">
                                            <div class="col-md-12 border-bottom-grey"> <label
                                                    style="text-align:center;float:left"><input type="checkbox"
                                                        id="technical_support" name="technical_support"
                                                        value="Technical Support"
                                                        @if ($emp->technical_support == 'Technical Support') checked @endif> Technical
                                                    Support</label></div>
                                            <div class="col-md-12 border-bottom-grey"> <label
                                                    style="text-align:center;float:left"><input type="checkbox"
                                                        id="timing_support" name="timing_support"
                                                        value="Timing Support"
                                                        @if ($emp->timing_support == 'Timing Support') checked @endif> Timing
                                                    Support</label></div>
                                            <div class="col-md-12 border-bottom-grey"> <label
                                                    style="text-align:center;float:left"><input type="checkbox"
                                                        id="system_support" name="system_support"
                                                        value="System Support"
                                                        @if ($emp->system_support == 'System Support') checked @endif> System
                                                    Support</label></div>
                                            <div class="col-md-12 border-bottom-grey"> <label
                                                    style="text-align:center;float:left"><input type="checkbox"
                                                        id="other_support" name="other_support" value="Other Support"
                                                        @if ($emp->other_support == 'Other Support') checked @endif> Other
                                                    Support</label></div>
                                        </div>
                                    </div> -->
                                <!-- <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="col-md-7 col-md-offset-4" style="margin-left: 36.5%;display:flex;">
                                        <button type="submit" class="btn primary1 btn-primary1 btn_new_save" id="primary1" style="width:13%;width:78px !important; padding:0px !important; height:26px !important ">Save</button>
                                        <a href="{{ url('/broker-agent/agentemployee') }}" class="btn btn-danger btn_new_cancel" style="width:13%;width:78px !important; padding:0px !important; height:26px !important "> Cancel </a>
                                    </div>
                                </div> -->
                                <div class="modal-footer">
                                    <div class="btn-box">
                                        <ul>
                                            <li><input class="btn_new_save " id="primary1" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li>
                                            <li><a class="btn_new_cancel" href="{{ url('/broker-agent/agentemployee') }}" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Cancel</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="tab-pane responsibility-box {{$active7}}" id="7">
                            <form method="post" class="" id="adminform" action="{{ route('agentemployee.update', $emp->id) }}" enctype="multipart/form-data">
                                {{ csrf_field() }} {{ method_field('PATCH') }}
                                <input type="hidden" name="tabtoredirect" value="7">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 main-col">
                                    <div class="row" style="display:flex">
                                        <div class="col-md-3"><label class="perttl pull-right left_991">Appointment Work Type</label>
                                        </div>
                                        <?php $emp_type = explode(',', $emp->work_responsibility); ?>
                                    <div class="col-md-9">
                                        <ul class="chkboxtab" id="appointment_work">
                                            @php $i = 0; @endphp
                                            @foreach($worktype as $work)
                                                @php $i++; @endphp
                                                <input type="checkbox" 
                                                    id="work_type{{ $i }}" 
                                                    name="work_responsibility[]" 
                                                    value="{{ $work->id }}" 
                                                    class="check"
                                                    @if(in_array($work->id, $emp_type))
                                                        checked
                                                    @endif
                                                >
                                                <label for="work_type{{ $i }}">{{ $work->worktype }}</label>
                                            @endforeach
                                        </ul>
                                                </div>
                                    </div>
                                    @if ($emp->type == 'Employee')
                                    <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12" id="">
                                        <label class="control-label col-md-3 " style="margin-top: 0px;margin-left: 10px;">Work Without Casual</label>

                                        <div class="col-lg-6 col-md-8 ac">
                                            <div class="row">
                                                <div class="col-md-5">
                                                    @if ($emp->types == '1')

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
                                    @if ($emp->types == '1')
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 autoUpdate">
                                        <!-- <div class="row" style="margin-top: 10px;">
                                                    <div class="col-md-3"><label
                                                         class="perttl pull-right left_991">Time Period(USA time)1:</label>
                                                    </div>
                                                    <div class="col-md-3">
                                                    <select name="time_period_start" id="time_period_start" class=" form-control fsc-input">

                                                        <option value="01:00" <?php if ($emp->time_period_start == "01:00") { ?>Selected <? } ?>>01:00</option>

                                                        <option value="01:30" <?php if ($emp->time_period_start == "01:30") { ?>Selected <? } ?>>01:30</option>

                                                        <option value="02:00" <?php if ($emp->time_period_start == "02:00") { ?>Selected <? } ?>>02:00</option>

                                                        <option value="02:30" <?php if ($emp->time_period_start == "02:30") { ?>Selected <? } ?>>02:30</option>

                                                        <option value="03:00" <?php if ($emp->time_period_start == "03:00") { ?>Selected <? } ?>>03:00</option>

                                                        <option value="03:30" <?php if ($emp->time_period_start == "03:30") { ?>Selected <? } ?>>03:30</option>

                                                        <option value="04:00" <?php if ($emp->time_period_start == "04:00") { ?>Selected <? } ?>>04:00</option>

                                                        <option value="04:30" <?php if ($emp->time_period_start == "04:30") { ?>Selected <? } ?>>04:30</option>

                                                        <option value="05:00" <?php if ($emp->time_period_start == "05:00") { ?>Selected <? } ?>>05:00</option>

                                                        <option value="05:30" <?php if ($emp->time_period_start == "05:30") { ?>Selected <? } ?>>05:30</option>

                                                        <option value="06:00" <?php if ($emp->time_period_start == "06:00") { ?>Selected <? } ?>>06:00</option>

                                                        <option value="06:30" <?php if ($emp->time_period_start == "06:30") { ?>Selected <? } ?>>06:30</option>

                                                        <option value="07:00" <?php if ($emp->time_period_start == "07:00") { ?>Selected <? } ?>>07:00</option>

                                                        <option value="07:30" <?php if ($emp->time_period_start == "07:30") { ?>Selected <? } ?>>07:30</option>

                                                        <option value="08:00" <?php if ($emp->time_period_start == "08:00") { ?>Selected <? } ?>>08:00</option>
                                                        <option value="08:30" <?php if ($emp->time_period_start == "08:30") { ?>Selected <? } ?>>08:30</option>
                                                        <option value="09:00" <?php if ($emp->time_period_start == "09:00") { ?>Selected <? } ?>>09:00</option>
                                                        <option value="09:30" <?php if ($emp->time_period_start == "09:30") { ?>Selected <? } ?>>09:30</option>
                                                        <option value="10:00" <?php if ($emp->time_period_start == "10:00") { ?>Selected <? } ?>>10:00</option>
                                                        <option value="10:30" <?php if ($emp->time_period_start == "10:30") { ?>Selected <? } ?>>10:30</option>
                                                        <option value="11:00" <?php if ($emp->time_period_start == "11:00") { ?>Selected <? } ?>>11:00</option>
                                                        <option value="11:30" <?php if ($emp->time_period_start == "11:30") { ?>Selected <? } ?>>11:30</option>
                                                        <option value="12:00" <?php if ($emp->time_period_start == "12:00") { ?>Selected <? } ?>>12:00</option>
                                                        <option value="12:00" <?php if ($emp->time_period_start == "12:30") { ?>Selected <? } ?>>12:30</option>
                                                        
                                                        </select>
                                                    </div>
                                                    <div class="col-md-1">To</div>
                                                    <div class="col-md-3">
                                                     
                                                     <select name="time_period_end" id="time_period_end" class=" form-control fsc-input">

                                                            <option value="01:00" <?php if ($emp->time_period_end == "01:00") { ?>Selected <? } ?>>01:00</option>

                                                            <option value="01:30" <?php if ($emp->time_period_end == "01:30") { ?>Selected <? } ?>>01:30</option>

                                                            <option value="02:00" <?php if ($emp->time_period_end == "02:00") { ?>Selected <? } ?>>02:00</option>

                                                            <option value="02:30" <?php if ($emp->time_period_end == "02:30") { ?>Selected <? } ?>>02:30</option>

                                                            <option value="03:00" <?php if ($emp->time_period_end == "03:00") { ?>Selected <? } ?>>03:00</option>

                                                            <option value="03:30" <?php if ($emp->time_period_end == "03:30") { ?>Selected <? } ?>>03:30</option>

                                                            <option value="04:00" <?php if ($emp->time_period_end == "04:00") { ?>Selected <? } ?>>04:00</option>

                                                            <option value="04:30" <?php if ($emp->time_period_end == "04:30") { ?>Selected <? } ?>>04:30</option>

                                                            <option value="05:00" <?php if ($emp->time_period_end == "05:00") { ?>Selected <? } ?>>05:00</option>

                                                            <option value="05:30" <?php if ($emp->time_period_end == "05:30") { ?>Selected <? } ?>>05:30</option>

                                                            <option value="06:00" <?php if ($emp->time_period_end == "06:00") { ?>Selected <? } ?>>06:00</option>

                                                            <option value="06:30" <?php if ($emp->time_period_end == "06:30") { ?>Selected <? } ?>>06:30</option>

                                                            <option value="07:00" <?php if ($emp->time_time_period_endperiod_start == "07:00") { ?>Selected <? } ?>>07:00</option>

                                                            <option value="07:30" <?php if ($emp->time_period_end == "07:30") { ?>Selected <? } ?>>07:30</option>

                                                            <option value="08:00" <?php if ($emp->time_period_end == "08:00") { ?>Selected <? } ?>>08:00</option>
                                                            <option value="08:30" <?php if ($emp->time_period_end == "08:30") { ?>Selected <? } ?>>08:30</option>
                                                            <option value="09:00" <?php if ($emp->time_period_end == "09:00") { ?>Selected <? } ?>>09:00</option>
                                                            <option value="09:30" <?php if ($emp->time_period_end == "09:30") { ?>Selected <? } ?>>09:30</option>
                                                            <option value="10:00" <?php if ($emp->time_period_end == "10:00") { ?>Selected <? } ?>>10:00</option>
                                                            <option value="10:30" <?php if ($emp->time_period_end == "10:30") { ?>Selected <? } ?>>10:30</option>
                                                            <option value="11:00" <?php if ($emp->time_period_end == "11:00") { ?>Selected <? } ?>>11:00</option>
                                                            <option value="11:30" <?php if ($emp->time_period_end == "11:30") { ?>Selected <? } ?>>11:30</option>
                                                            <option value="12:00" <?php if ($emp->time_period_end == "12:00") { ?>Selected <? } ?>>12:00</option>
                                                            <option value="12:00" <?php if ($emp->time_period_end == "12:30") { ?>Selected <? } ?>>12:30</option>

                                                            </select>
                                                    </div>
                                        </div> -->
                                    </div>
                                    <label class="control-label col-md-3 " style="margin-top:0px;">Time Period(USA time):</label>
                                    <!-- <label class="chklabel" style="margin-top:-18px;margin-left:666px;">M</label>
                                    <label class="chklabel" style="margin-top:-27px;margin-left:721px;">T</label>
                                    <label class="chklabel" style="margin-top:-29px;margin-left:772px;">W</label>
                                    <label class="chklabel" style="margin-top:-29px;margin-left:830px;">T</label>
                                    <label class="chklabel" style="margin-top:-29px;margin-left:885px;">F</label>
                                    <label class="chklabel" style="margin-top:-29px;margin-left:939px;">S</label>
                                    <label class="chklabel" style="margin-top:-29px;margin-left:994px;">S</label> -->
                                    <div class="col-lg-8 col-md-8 ac" style="margin-left:410px;margin-top:-20px;" id="Daybox1">

                                        <div class="row appendclass">
                                            <div class="col-md-3">
                                                <!-- <input type="text" class="form-control txtOnly fsc-input timepicker" id="schedule_in_timem" value="{{ $emp->time_period_startm }}" name='time_period_startm' placeholder="Time In"> -->
                                                <select name="time_period_startm" id="schedule_in_timem" class=" form-control fsc-input">

                                                    <option value="01:00" <?php if ($emp->time_period_startm == "01:00") { ?>Selected <? } ?>>01:00</option>

                                                    <option value="01:30" <?php if ($emp->time_period_startm == "01:30") { ?>Selected <? } ?>>01:30</option>

                                                    <option value="02:00" <?php if ($emp->time_period_startm == "02:00") { ?>Selected <? } ?>>02:00</option>

                                                    <option value="02:30" <?php if ($emp->time_period_startm == "02:30") { ?>Selected <? } ?>>02:30</option>

                                                    <option value="03:00" <?php if ($emp->time_period_startm == "03:00") { ?>Selected <? } ?>>03:00</option>

                                                    <option value="03:30" <?php if ($emp->time_period_startm == "03:30") { ?>Selected <? } ?>>03:30</option>

                                                    <option value="04:00" <?php if ($emp->time_period_startm == "04:00") { ?>Selected <? } ?>>04:00</option>

                                                    <option value="04:30" <?php if ($emp->time_period_startm == "04:30") { ?>Selected <? } ?>>04:30</option>

                                                    <option value="05:00" <?php if ($emp->time_period_startm == "05:00") { ?>Selected <? } ?>>05:00</option>

                                                    <option value="05:30" <?php if ($emp->time_period_startm == "05:30") { ?>Selected <? } ?>>05:30</option>

                                                    <option value="06:00" <?php if ($emp->time_period_startm == "06:00") { ?>Selected <? } ?>>06:00</option>

                                                    <option value="06:30" <?php if ($emp->time_period_startm == "06:30") { ?>Selected <? } ?>>06:30</option>

                                                    <option value="07:00" <?php if ($emp->time_period_startm == "07:00") { ?>Selected <? } ?>>07:00</option>

                                                    <option value="07:30" <?php if ($emp->time_period_startm == "07:30") { ?>Selected <? } ?>>07:30</option>


                                                    <option value="08:00" <?php if ($emp->time_period_startm == "08:00") { ?>Selected <? } ?>>08:00</option>
                                                    <option value="08:30" <?php if ($emp->time_period_startm == "08:30") { ?>Selected <? } ?>>08:30</option>
                                                    <option value="09:00" <?php if ($emp->time_period_startm == "09:00") { ?>Selected <? } ?>>09:00</option>
                                                    <option value="09:30" <?php if ($emp->time_period_startm == "09:30") { ?>Selected <? } ?>>09:30</option>
                                                    <option value="10:00" <?php if ($emp->time_period_startm == "10:00") { ?>Selected <? } ?>>10:00</option>
                                                    <option value="10:30" <?php if ($emp->time_period_startm == "10:30") { ?>Selected <? } ?>>10:30</option>
                                                    <option value="11:00" <?php if ($emp->time_period_startm == "11:00") { ?>Selected <? } ?>>11:00</option>
                                                    <option value="11:30" <?php if ($emp->time_period_startm == "11:30") { ?>Selected <? } ?>>11:30</option>
                                                    <option value="12:00" <?php if ($emp->time_period_startm == "12:00") { ?>Selected <? } ?>>12:00</option>
                                                    <option value="12:30" <?php if ($emp->time_period_startm == "12:30") { ?>Selected <? } ?>>12:30</option>

                                                </select>

                                            </div>
                                            <div class="col-md-1">To</div>
                                            <div class="col-md-3">
                                                <!-- <input type="text" class="form-control txtOnly fsc-input timepicker" id="schedule_out_timem" value="{{ $emp->time_period_endm }}" name='time_period_endm' placeholder="Time Out"> -->
                                                <select name="time_period_endm" id="schedule_out_timem" class=" form-control fsc-input">

                                                    <option value="01:00" <?php if ($emp->time_period_endm == "01:00") { ?>Selected <? } ?>>01:00</option>

                                                    <option value="01:30" <?php if ($emp->time_period_endm == "01:30") { ?>Selected <? } ?>>01:30</option>

                                                    <option value="02:00" <?php if ($emp->time_period_endm == "02:00") { ?>Selected <? } ?>>02:00</option>

                                                    <option value="02:30" <?php if ($emp->time_period_endm == "02:30") { ?>Selected <? } ?>>02:30</option>

                                                    <option value="03:00" <?php if ($emp->time_period_endm == "03:00") { ?>Selected <? } ?>>03:00</option>

                                                    <option value="03:30" <?php if ($emp->time_period_endm == "03:30") { ?>Selected <? } ?>>03:30</option>

                                                    <option value="04:00" <?php if ($emp->time_period_endm == "04:00") { ?>Selected <? } ?>>04:00</option>

                                                    <option value="04:30" <?php if ($emp->time_period_endm == "04:30") { ?>Selected <? } ?>>04:30</option>

                                                    <option value="05:00" <?php if ($emp->time_period_endm == "05:00") { ?>Selected <? } ?>>05:00</option>

                                                    <option value="05:30" <?php if ($emp->time_period_endm == "05:30") { ?>Selected <? } ?>>05:30</option>

                                                    <option value="06:00" <?php if ($emp->time_period_endm == "06:00") { ?>Selected <? } ?>>06:00</option>

                                                    <option value="06:30" <?php if ($emp->time_period_endm == "06:30") { ?>Selected <? } ?>>06:30</option>

                                                    <option value="07:00" <?php if ($emp->time_time_period_endmperiod_start == "07:00") { ?>Selected <? } ?>>07:00</option>

                                                    <option value="07:30" <?php if ($emp->time_period_endm == "07:30") { ?>Selected <? } ?>>07:30</option>

                                                    <option value="08:00" <?php if ($emp->time_period_endm == "08:00") { ?>Selected <? } ?>>08:00</option>

                                                    <option value="08:30" <?php if ($emp->time_period_endm == "08:30") { ?>Selected <? } ?>>08:30</option>
                                                    <option value="09:00" <?php if ($emp->time_period_endm == "09:00") { ?>Selected <? } ?>>09:00</option>
                                                    <option value="09:30" <?php if ($emp->time_period_endm == "09:30") { ?>Selected <? } ?>>09:30</option>
                                                    <option value="10:00" <?php if ($emp->time_period_endm == "10:00") { ?>Selected <? } ?>>10:00</option>
                                                    <option value="10:30" <?php if ($emp->time_period_endm == "10:30") { ?>Selected <? } ?>>10:30</option>
                                                    <option value="11:00" <?php if ($emp->time_period_endm == "11:00") { ?>Selected <? } ?>>11:00</option>
                                                    <option value="11:30" <?php if ($emp->time_period_endm == "11:30") { ?>Selected <? } ?>>11:30</option>
                                                    <option value="12:00" <?php if ($emp->time_period_endm == "12:00") { ?>Selected <? } ?>>12:00</option>
                                                    <option value="12:30" <?php if ($emp->time_period_endm == "12:30") { ?>Selected <? } ?>>12:30</option>

                                                </select>

                                            </div>
                                            <div class="col-md-5">
                                                <!-- <h1>M</h1> -->
                                                <ul class="chkboxtab" style="display: flex;flex-direction: row;list-style: none;" id="Daybox2">
                                                    <li style="padding-right: 10px;">
                                                        <label class="chklabel dayAdd">M</label>
                                                        <input type="checkbox" name="Mon" id="Mon" value="1" {{$emp->Mon === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Mon" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                    <label class="chklabel dayAdd">T</label>
                                                        <input type="checkbox" name="Tue" id="Tue" value="1" {{$emp->Tue === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Tue" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                    <label class="chklabel dayAdd">W</label>
                                                        <input type="checkbox" name="Wed" id="Wed" value="1" {{$emp->Wed === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Wed" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                    <label class="chklabel dayAdd">T</label>
                                                        <input type="checkbox" name="Thu" id="Thu" value="1" {{$emp->Thu === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Thu" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                    <label class="chklabel dayAdd">F</label>
                                                        <input type="checkbox" name="Fri" id="Fri" value="1" {{$emp->Fri === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Fri" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                    <label class="chklabel dayAdd">S</label>
                                                        <input type="checkbox" name="Sat" id="Sat" value="1" {{$emp->Sat === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Sat" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                    <label class="chklabel dayAdd">S</label>
                                                        <input type="checkbox" name="Sun" id="Sun" value="1" {{$emp->Sun === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Sun" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                </ul>
                                            </div>
                                        </div>
                                        <div class="col-md-1" id="day1" style="margin-top:-26px;margin-left:1000px;">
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

                                    <div class="col-lg-8 col-md-8 ac" style="display:none;margin-left:410px;margin-top:10px;" id="Dayboxm">

                                        <div class="row appendclass">
                                            <div class="col-md-3">
                                                <!-- <input type="text" class="form-control txtOnly fsc-input" id="schedule_in_timet" value="{{ $emp->time_period_startt }}" name='time_period_startt' placeholder="Time In"> -->
                                                <select name="time_period_startt" id="schedule_in_timet" class=" form-control fsc-input">

                                                    <option value="01:00" <?php if ($emp->time_period_startt == "01:00") { ?>Selected <? } ?>>01:00</option>

                                                    <option value="01:30" <?php if ($emp->time_period_startt == "01:30") { ?>Selected <? } ?>>01:30</option>

                                                    <option value="02:00" <?php if ($emp->time_period_startt == "02:00") { ?>Selected <? } ?>>02:00</option>

                                                    <option value="02:30" <?php if ($emp->time_period_startt == "02:30") { ?>Selected <? } ?>>02:30</option>

                                                    <option value="03:00" <?php if ($emp->time_period_startt == "03:00") { ?>Selected <? } ?>>03:00</option>

                                                    <option value="03:30" <?php if ($emp->time_period_startt == "03:30") { ?>Selected <? } ?>>03:30</option>

                                                    <option value="04:00" <?php if ($emp->time_period_startt == "04:00") { ?>Selected <? } ?>>04:00</option>

                                                    <option value="04:30" <?php if ($emp->time_period_startt == "04:30") { ?>Selected <? } ?>>04:30</option>

                                                    <option value="05:00" <?php if ($emp->time_period_startt == "05:00") { ?>Selected <? } ?>>05:00</option>

                                                    <option value="05:30" <?php if ($emp->time_period_startt == "05:30") { ?>Selected <? } ?>>05:30</option>

                                                    <option value="06:00" <?php if ($emp->time_period_startt == "06:00") { ?>Selected <? } ?>>06:00</option>

                                                    <option value="06:30" <?php if ($emp->time_period_startt == "06:30") { ?>Selected <? } ?>>06:30</option>

                                                    <option value="07:00" <?php if ($emp->time_period_startt == "07:00") { ?>Selected <? } ?>>07:00</option>

                                                    <option value="07:30" <?php if ($emp->time_period_startt == "07:30") { ?>Selected <? } ?>>07:30</option>


                                                    <option value="08:00" <?php if ($emp->time_period_startt == "08:00") { ?>Selected <? } ?>>08:00</option>
                                                    <option value="08:30" <?php if ($emp->time_period_startt == "08:30") { ?>Selected <? } ?>>08:30</option>
                                                    <option value="09:00" <?php if ($emp->time_period_startt == "09:00") { ?>Selected <? } ?>>09:00</option>
                                                    <option value="09:30" <?php if ($emp->time_period_startt == "09:30") { ?>Selected <? } ?>>09:30</option>
                                                    <option value="10:00" <?php if ($emp->time_period_startt == "10:00") { ?>Selected <? } ?>>10:00</option>
                                                    <option value="10:30" <?php if ($emp->time_period_startt == "10:30") { ?>Selected <? } ?>>10:30</option>
                                                    <option value="11:00" <?php if ($emp->time_period_startt == "11:00") { ?>Selected <? } ?>>11:00</option>
                                                    <option value="11:30" <?php if ($emp->time_period_startt == "11:30") { ?>Selected <? } ?>>11:30</option>
                                                    <option value="12:00" <?php if ($emp->time_period_startt == "12:00") { ?>Selected <? } ?>>12:00</option>
                                                    <option value="12:30" <?php if ($emp->time_period_startt == "12:30") { ?>Selected <? } ?>>12:30</option>

                                                </select>
                                            </div>
                                            <div class="col-md-1">To</div>
                                            <div class="col-md-3">
                                                <!-- <input type="text" class="form-control txtOnly fsc-input" id="schedule_out_timet" value="{{ $emp->time_period_endt }}" name='time_period_endt' placeholder="Time Out"> -->
                                                <select name="time_period_endt" id="schedule_out_timet" class=" form-control fsc-input">

                                                    <option value="01:00" <?php if ($emp->time_period_endt == "01:00") { ?>Selected <? } ?>>01:00</option>

                                                    <option value="01:30" <?php if ($emp->time_period_endt == "01:30") { ?>Selected <? } ?>>01:30</option>

                                                    <option value="02:00" <?php if ($emp->time_period_endt == "02:00") { ?>Selected <? } ?>>02:00</option>

                                                    <option value="02:30" <?php if ($emp->time_period_endt == "02:30") { ?>Selected <? } ?>>02:30</option>

                                                    <option value="03:00" <?php if ($emp->time_period_endt == "03:00") { ?>Selected <? } ?>>03:00</option>

                                                    <option value="03:30" <?php if ($emp->time_period_endt == "03:30") { ?>Selected <? } ?>>03:30</option>

                                                    <option value="04:00" <?php if ($emp->time_period_endt == "04:00") { ?>Selected <? } ?>>04:00</option>

                                                    <option value="04:30" <?php if ($emp->time_period_endt == "04:30") { ?>Selected <? } ?>>04:30</option>

                                                    <option value="05:00" <?php if ($emp->time_period_endt == "05:00") { ?>Selected <? } ?>>05:00</option>

                                                    <option value="05:30" <?php if ($emp->time_period_endt == "05:30") { ?>Selected <? } ?>>05:30</option>

                                                    <option value="06:00" <?php if ($emp->time_period_endt == "06:00") { ?>Selected <? } ?>>06:00</option>

                                                    <option value="06:30" <?php if ($emp->time_period_endt == "06:30") { ?>Selected <? } ?>>06:30</option>

                                                    <option value="07:00" <?php if ($emp->time_period_endt == "07:00") { ?>Selected <? } ?>>07:00</option>

                                                    <option value="07:30" <?php if ($emp->time_period_endt == "07:30") { ?>Selected <? } ?>>07:30</option>

                                                    <option value="08:00" <?php if ($emp->time_period_endt == "08:00") { ?>Selected <? } ?>>08:00</option>

                                                    <option value="08:30" <?php if ($emp->time_period_endt == "08:30") { ?>Selected <? } ?>>08:30</option>
                                                    <option value="09:00" <?php if ($emp->time_period_endt == "09:00") { ?>Selected <? } ?>>09:00</option>
                                                    <option value="09:30" <?php if ($emp->time_period_endt == "09:30") { ?>Selected <? } ?>>09:30</option>
                                                    <option value="10:00" <?php if ($emp->time_period_endt == "10:00") { ?>Selected <? } ?>>10:00</option>
                                                    <option value="10:30" <?php if ($emp->time_period_endt == "10:30") { ?>Selected <? } ?>>10:30</option>
                                                    <option value="11:00" <?php if ($emp->time_period_endt == "11:00") { ?>Selected <? } ?>>11:00</option>
                                                    <option value="11:30" <?php if ($emp->time_period_endt == "11:30") { ?>Selected <? } ?>>11:30</option>
                                                    <option value="12:00" <?php if ($emp->time_period_endt == "12:00") { ?>Selected <? } ?>>12:00</option>
                                                    <option value="12:30" <?php if ($emp->time_period_endt == "12:30") { ?>Selected <? } ?>>12:30</option>

                                                </select>
                                            </div>
                                            <div class="col-md-5">
                                                <ul class="chkboxtab" style="display: flex;flex-direction: row;list-style: none;" id="Daybox2">
                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Mon2" id="Mon2" value="1" {{$emp->Mon2 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Mon2" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Tue2" id="Tue2" value="1" {{$emp->Tue2 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Tue2" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Wed2" id="Wed2" value="1" {{$emp->Wed2 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Wed2" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Thu2" id="Thu2" value="1" {{$emp->Thu2 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Thu2" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Fri2" id="Fri2" value="1" {{$emp->Fri2 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Fri2" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Sat2" id="Sat2" value="1" {{$emp->Sat2 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Sat2" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Sun2" id="Sun2" value="1" {{$emp->Sun2 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Sun2" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                </ul>
                                            </div>
                                        </div>
                                        <div class="col-md-1" id="day21" style="margin-top:-26px;margin-left:1000px;">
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
                                    <div class="col-lg-8 col-md-8 ac" style="display:none;margin-left:410px;margin-top:10px;" id="Dayboxt">

                                        <div class="row appendclass">
                                            <div class="col-md-3">
                                                <!-- <input type="text" class="form-control txtOnly fsc-input" id="schedule_in_timew" value="{{ $emp->time_period_startw }}" name='time_period_startw' placeholder="Time In"> -->
                                                <select name="time_period_startw" id="schedule_in_timew" class=" form-control fsc-input">

                                                    <option value="01:00" <?php if ($emp->time_period_startw == "01:00") { ?>Selected <? } ?>>01:00</option>

                                                    <option value="01:30" <?php if ($emp->time_period_startw == "01:30") { ?>Selected <? } ?>>01:30</option>

                                                    <option value="02:00" <?php if ($emp->time_period_startw == "02:00") { ?>Selected <? } ?>>02:00</option>

                                                    <option value="02:30" <?php if ($emp->time_period_startw == "02:30") { ?>Selected <? } ?>>02:30</option>

                                                    <option value="03:00" <?php if ($emp->time_period_startw == "03:00") { ?>Selected <? } ?>>03:00</option>

                                                    <option value="03:30" <?php if ($emp->time_period_startw == "03:30") { ?>Selected <? } ?>>03:30</option>

                                                    <option value="04:00" <?php if ($emp->time_period_startw == "04:00") { ?>Selected <? } ?>>04:00</option>

                                                    <option value="04:30" <?php if ($emp->time_period_startw == "04:30") { ?>Selected <? } ?>>04:30</option>

                                                    <option value="05:00" <?php if ($emp->time_period_startw == "05:00") { ?>Selected <? } ?>>05:00</option>

                                                    <option value="05:30" <?php if ($emp->time_period_startw == "05:30") { ?>Selected <? } ?>>05:30</option>

                                                    <option value="06:00" <?php if ($emp->time_period_startw == "06:00") { ?>Selected <? } ?>>06:00</option>

                                                    <option value="06:30" <?php if ($emp->time_period_startw == "06:30") { ?>Selected <? } ?>>06:30</option>

                                                    <option value="07:00" <?php if ($emp->time_period_startw == "07:00") { ?>Selected <? } ?>>07:00</option>

                                                    <option value="07:30" <?php if ($emp->time_period_startw == "07:30") { ?>Selected <? } ?>>07:30</option>


                                                    <option value="08:00" <?php if ($emp->time_period_startw == "08:00") { ?>Selected <? } ?>>08:00</option>
                                                    <option value="08:30" <?php if ($emp->time_period_startw == "08:30") { ?>Selected <? } ?>>08:30</option>
                                                    <option value="09:00" <?php if ($emp->time_period_startw == "09:00") { ?>Selected <? } ?>>09:00</option>
                                                    <option value="09:30" <?php if ($emp->time_period_startw == "09:30") { ?>Selected <? } ?>>09:30</option>
                                                    <option value="10:00" <?php if ($emp->time_period_startw == "10:00") { ?>Selected <? } ?>>10:00</option>
                                                    <option value="10:30" <?php if ($emp->time_period_startw == "10:30") { ?>Selected <? } ?>>10:30</option>
                                                    <option value="11:00" <?php if ($emp->time_period_startw == "11:00") { ?>Selected <? } ?>>11:00</option>
                                                    <option value="11:30" <?php if ($emp->time_period_startw == "11:30") { ?>Selected <? } ?>>11:30</option>
                                                    <option value="12:00" <?php if ($emp->time_period_startw == "12:00") { ?>Selected <? } ?>>12:00</option>
                                                    <option value="12:30" <?php if ($emp->time_period_startw == "12:30") { ?>Selected <? } ?>>12:30</option>

                                                </select>
                                            </div>
                                            <div class="col-md-1">To</div>
                                            <div class="col-md-3">
                                                <!-- <input type="text" class="form-control txtOnly fsc-input" id="schedule_out_timew" value="{{ $emp->time_period_endw }}" name='time_period_endw' placeholder="Time Out"> -->
                                                <select name="time_period_endw" id="schedule_out_timew" class=" form-control fsc-input">

                                                    <option value="01:00" <?php if ($emp->time_period_endw == "01:00") { ?>Selected <? } ?>>01:00</option>

                                                    <option value="01:30" <?php if ($emp->time_period_endw == "01:30") { ?>Selected <? } ?>>01:30</option>

                                                    <option value="02:00" <?php if ($emp->time_period_endw == "02:00") { ?>Selected <? } ?>>02:00</option>

                                                    <option value="02:30" <?php if ($emp->time_period_endw == "02:30") { ?>Selected <? } ?>>02:30</option>

                                                    <option value="03:00" <?php if ($emp->time_period_endw == "03:00") { ?>Selected <? } ?>>03:00</option>

                                                    <option value="03:30" <?php if ($emp->time_period_endw == "03:30") { ?>Selected <? } ?>>03:30</option>

                                                    <option value="04:00" <?php if ($emp->time_period_endw == "04:00") { ?>Selected <? } ?>>04:00</option>

                                                    <option value="04:30" <?php if ($emp->time_period_endw == "04:30") { ?>Selected <? } ?>>04:30</option>

                                                    <option value="05:00" <?php if ($emp->time_period_endw == "05:00") { ?>Selected <? } ?>>05:00</option>

                                                    <option value="05:30" <?php if ($emp->time_period_endw == "05:30") { ?>Selected <? } ?>>05:30</option>

                                                    <option value="06:00" <?php if ($emp->time_period_endw == "06:00") { ?>Selected <? } ?>>06:00</option>

                                                    <option value="06:30" <?php if ($emp->time_period_endw == "06:30") { ?>Selected <? } ?>>06:30</option>

                                                    <option value="07:00" <?php if ($emp->time_period_endw == "07:00") { ?>Selected <? } ?>>07:00</option>

                                                    <option value="07:30" <?php if ($emp->time_period_endw == "07:30") { ?>Selected <? } ?>>07:30</option>

                                                    <option value="08:00" <?php if ($emp->time_period_endw == "08:00") { ?>Selected <? } ?>>08:00</option>

                                                    <option value="08:30" <?php if ($emp->time_period_endw == "08:30") { ?>Selected <? } ?>>08:30</option>
                                                    <option value="09:00" <?php if ($emp->time_period_endw == "09:00") { ?>Selected <? } ?>>09:00</option>
                                                    <option value="09:30" <?php if ($emp->time_period_endw == "09:30") { ?>Selected <? } ?>>09:30</option>
                                                    <option value="10:00" <?php if ($emp->time_period_endw == "10:00") { ?>Selected <? } ?>>10:00</option>
                                                    <option value="10:30" <?php if ($emp->time_period_endw == "10:30") { ?>Selected <? } ?>>10:30</option>
                                                    <option value="11:00" <?php if ($emp->time_period_endw == "11:00") { ?>Selected <? } ?>>11:00</option>
                                                    <option value="11:30" <?php if ($emp->time_period_endw == "11:30") { ?>Selected <? } ?>>11:30</option>
                                                    <option value="12:00" <?php if ($emp->time_period_endw == "12:00") { ?>Selected <? } ?>>12:00</option>
                                                    <option value="12:30" <?php if ($emp->time_period_endw == "12:30") { ?>Selected <? } ?>>12:30</option>

                                                </select>
                                            </div>
                                            <div class="col-md-5">
                                                <ul class="chkboxtab" style="display: flex;flex-direction: row;list-style: none;" id="Daybox2">
                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Mon3" id="Mon3" value="1" {{$emp->Mon3 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Mon3" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Tue3" id="Tue3" value="1" {{$emp->Tue3 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Tue3" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Wed3" id="Wed3" value="1" {{$emp->Wed3 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Wed3" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Thu3" id="Thu3" value="1" {{$emp->Thu3 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Thu3" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Fri3" id="Fri3" value="1" {{$emp->Fri3 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Fri3" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Sat3" id="Sat3" value="1" {{$emp->Sat3 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Sat3" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Sun3" id="Sun3" value="1" {{$emp->Sun3 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Sun3" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                </ul>
                                            </div>
                                        </div>
                                        <div class="col-md-1" id="day3" style="margin-top:-26px;margin-left:1000px;">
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

                                    <div class="col-lg-8 col-md-8 ac" style="display:none;margin-left:410px;margin-top:10px;" id="Dayboxw">

                                        <div class="row appendclass">
                                            <div class="col-md-3">
                                                <!-- <input type="text" class="form-control txtOnly fsc-input" id="schedule_in_timeth" value="{{ $emp->time_period_startth }}" name='time_period_startth' placeholder="Time In"> -->
                                                <select name="time_period_startth" id="schedule_in_timeth" class=" form-control fsc-input">

                                                    <option value="01:00" <?php if ($emp->time_period_startth == "01:00") { ?>Selected <? } ?>>01:00</option>

                                                    <option value="01:30" <?php if ($emp->time_period_startth == "01:30") { ?>Selected <? } ?>>01:30</option>

                                                    <option value="02:00" <?php if ($emp->time_period_startth == "02:00") { ?>Selected <? } ?>>02:00</option>

                                                    <option value="02:30" <?php if ($emp->time_period_startth == "02:30") { ?>Selected <? } ?>>02:30</option>

                                                    <option value="03:00" <?php if ($emp->time_period_startth == "03:00") { ?>Selected <? } ?>>03:00</option>

                                                    <option value="03:30" <?php if ($emp->time_period_startth == "03:30") { ?>Selected <? } ?>>03:30</option>

                                                    <option value="04:00" <?php if ($emp->time_period_startth == "04:00") { ?>Selected <? } ?>>04:00</option>

                                                    <option value="04:30" <?php if ($emp->time_period_startth == "04:30") { ?>Selected <? } ?>>04:30</option>

                                                    <option value="05:00" <?php if ($emp->time_period_startth == "05:00") { ?>Selected <? } ?>>05:00</option>

                                                    <option value="05:30" <?php if ($emp->time_period_startth == "05:30") { ?>Selected <? } ?>>05:30</option>

                                                    <option value="06:00" <?php if ($emp->time_period_startth == "06:00") { ?>Selected <? } ?>>06:00</option>

                                                    <option value="06:30" <?php if ($emp->time_period_startth == "06:30") { ?>Selected <? } ?>>06:30</option>

                                                    <option value="07:00" <?php if ($emp->time_period_startth == "07:00") { ?>Selected <? } ?>>07:00</option>

                                                    <option value="07:30" <?php if ($emp->time_period_startth == "07:30") { ?>Selected <? } ?>>07:30</option>


                                                    <option value="08:00" <?php if ($emp->time_period_startth == "08:00") { ?>Selected <? } ?>>08:00</option>
                                                    <option value="08:30" <?php if ($emp->time_period_startth == "08:30") { ?>Selected <? } ?>>08:30</option>
                                                    <option value="09:00" <?php if ($emp->time_period_startth == "09:00") { ?>Selected <? } ?>>09:00</option>
                                                    <option value="09:30" <?php if ($emp->time_period_startth == "09:30") { ?>Selected <? } ?>>09:30</option>
                                                    <option value="10:00" <?php if ($emp->time_period_startth == "10:00") { ?>Selected <? } ?>>10:00</option>
                                                    <option value="10:30" <?php if ($emp->time_period_startth == "10:30") { ?>Selected <? } ?>>10:30</option>
                                                    <option value="11:00" <?php if ($emp->time_period_startth == "11:00") { ?>Selected <? } ?>>11:00</option>
                                                    <option value="11:30" <?php if ($emp->time_period_startth == "11:30") { ?>Selected <? } ?>>11:30</option>
                                                    <option value="12:00" <?php if ($emp->time_period_startth == "12:00") { ?>Selected <? } ?>>12:00</option>
                                                    <option value="12:30" <?php if ($emp->time_period_startth == "12:30") { ?>Selected <? } ?>>12:30</option>

                                                </select>
                                            </div>
                                            <div class="col-md-1">To</div>
                                            <div class="col-md-3">
                                                <!-- <input type="text" class="form-control txtOnly fsc-input" id="schedule_out_timeth" value="{{ $emp->time_period_endth }}" name='time_period_endth' placeholder="Time Out"> -->
                                                <select name="time_period_endth" id="schedule_out_timeth" class=" form-control fsc-input">

                                                    <option value="01:00" <?php if ($emp->time_period_endth == "01:00") { ?>Selected <? } ?>>01:00</option>

                                                    <option value="01:30" <?php if ($emp->time_period_endth == "01:30") { ?>Selected <? } ?>>01:30</option>

                                                    <option value="02:00" <?php if ($emp->time_period_endth == "02:00") { ?>Selected <? } ?>>02:00</option>

                                                    <option value="02:30" <?php if ($emp->time_period_endth == "02:30") { ?>Selected <? } ?>>02:30</option>

                                                    <option value="03:00" <?php if ($emp->time_period_endth == "03:00") { ?>Selected <? } ?>>03:00</option>

                                                    <option value="03:30" <?php if ($emp->time_period_endth == "03:30") { ?>Selected <? } ?>>03:30</option>

                                                    <option value="04:00" <?php if ($emp->time_period_endth == "04:00") { ?>Selected <? } ?>>04:00</option>

                                                    <option value="04:30" <?php if ($emp->time_period_endth == "04:30") { ?>Selected <? } ?>>04:30</option>

                                                    <option value="05:00" <?php if ($emp->time_period_endth == "05:00") { ?>Selected <? } ?>>05:00</option>

                                                    <option value="05:30" <?php if ($emp->time_period_endth == "05:30") { ?>Selected <? } ?>>05:30</option>

                                                    <option value="06:00" <?php if ($emp->time_period_endth == "06:00") { ?>Selected <? } ?>>06:00</option>

                                                    <option value="06:30" <?php if ($emp->time_period_endth == "06:30") { ?>Selected <? } ?>>06:30</option>

                                                    <option value="07:00" <?php if ($emp->time_period_endth == "07:00") { ?>Selected <? } ?>>07:00</option>

                                                    <option value="07:30" <?php if ($emp->time_period_endth == "07:30") { ?>Selected <? } ?>>07:30</option>

                                                    <option value="08:00" <?php if ($emp->time_period_endth == "08:00") { ?>Selected <? } ?>>08:00</option>

                                                    <option value="08:30" <?php if ($emp->time_period_endth == "08:30") { ?>Selected <? } ?>>08:30</option>
                                                    <option value="09:00" <?php if ($emp->time_period_endth == "09:00") { ?>Selected <? } ?>>09:00</option>
                                                    <option value="09:30" <?php if ($emp->time_period_endth == "09:30") { ?>Selected <? } ?>>09:30</option>
                                                    <option value="10:00" <?php if ($emp->time_period_endth == "10:00") { ?>Selected <? } ?>>10:00</option>
                                                    <option value="10:30" <?php if ($emp->time_period_endth == "10:30") { ?>Selected <? } ?>>10:30</option>
                                                    <option value="11:00" <?php if ($emp->time_period_endth == "11:00") { ?>Selected <? } ?>>11:00</option>
                                                    <option value="11:30" <?php if ($emp->time_period_endth == "11:30") { ?>Selected <? } ?>>11:30</option>
                                                    <option value="12:00" <?php if ($emp->time_period_endth == "12:00") { ?>Selected <? } ?>>12:00</option>
                                                    <option value="12:30" <?php if ($emp->time_period_endth == "12:30") { ?>Selected <? } ?>>12:30</option>

                                                </select>
                                            </div>
                                            <div class="col-md-5">
                                                <ul class="chkboxtab" style="display: flex;flex-direction: row;list-style: none;" id="Daybox2">
                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Mon4" id="Mon4" value="1" {{$emp->Mon4 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Mon4" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Tue4" id="Tue4" value="1" {{$emp->Tue4 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Tue4" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Wed4" id="Wed4" value="1" {{$emp->Wed4 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Wed4" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Thu4" id="Thu4" value="1" {{$emp->Thu4 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Thu4" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Fri4" id="Fri4" value="1" {{$emp->Fri4 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Fri4" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Sat4" id="Sat4" value="1" {{$emp->Sat4 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Sat4" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Sun4" id="Sun4" value="1" {{$emp->Sun4 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Sun4" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                </ul>
                                            </div>
                                        </div>
                                        <div class="col-md-1" id="day4" style="margin-top:-26px;margin-left:1000px;">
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
                                    <div class="col-lg-8 col-md-8 ac" style="display:none;margin-left:410px;margin-top:10px;" id="Dayboxth">

                                        <div class="row appendclass">
                                            <div class="col-md-3">
                                                <!-- <input type="text" class="form-control txtOnly fsc-input " id="schedule_in_timef" value="{{ $emp->time_period_startf }}" name='time_period_startf' placeholder="Time In"> -->
                                                <select name="time_period_startf" id="schedule_in_timef" class=" form-control fsc-input">

                                                    <option value="01:00" <?php if ($emp->time_period_startf == "01:00") { ?>Selected <? } ?>>01:00</option>

                                                    <option value="01:30" <?php if ($emp->time_period_startf == "01:30") { ?>Selected <? } ?>>01:30</option>

                                                    <option value="02:00" <?php if ($emp->time_period_startf == "02:00") { ?>Selected <? } ?>>02:00</option>

                                                    <option value="02:30" <?php if ($emp->time_period_startf == "02:30") { ?>Selected <? } ?>>02:30</option>

                                                    <option value="03:00" <?php if ($emp->time_period_startf == "03:00") { ?>Selected <? } ?>>03:00</option>

                                                    <option value="03:30" <?php if ($emp->time_period_startf == "03:30") { ?>Selected <? } ?>>03:30</option>

                                                    <option value="04:00" <?php if ($emp->time_period_startf == "04:00") { ?>Selected <? } ?>>04:00</option>

                                                    <option value="04:30" <?php if ($emp->time_period_startf == "04:30") { ?>Selected <? } ?>>04:30</option>

                                                    <option value="05:00" <?php if ($emp->time_period_startf == "05:00") { ?>Selected <? } ?>>05:00</option>

                                                    <option value="05:30" <?php if ($emp->time_period_startf == "05:30") { ?>Selected <? } ?>>05:30</option>

                                                    <option value="06:00" <?php if ($emp->time_period_startf == "06:00") { ?>Selected <? } ?>>06:00</option>

                                                    <option value="06:30" <?php if ($emp->time_period_startf == "06:30") { ?>Selected <? } ?>>06:30</option>

                                                    <option value="07:00" <?php if ($emp->time_period_startf == "07:00") { ?>Selected <? } ?>>07:00</option>

                                                    <option value="07:30" <?php if ($emp->time_period_startf == "07:30") { ?>Selected <? } ?>>07:30</option>


                                                    <option value="08:00" <?php if ($emp->time_period_startf == "08:00") { ?>Selected <? } ?>>08:00</option>
                                                    <option value="08:30" <?php if ($emp->time_period_startf == "08:30") { ?>Selected <? } ?>>08:30</option>
                                                    <option value="09:00" <?php if ($emp->time_period_startf == "09:00") { ?>Selected <? } ?>>09:00</option>
                                                    <option value="09:30" <?php if ($emp->time_period_startf == "09:30") { ?>Selected <? } ?>>09:30</option>
                                                    <option value="10:00" <?php if ($emp->time_period_startf == "10:00") { ?>Selected <? } ?>>10:00</option>
                                                    <option value="10:30" <?php if ($emp->time_period_startf == "10:30") { ?>Selected <? } ?>>10:30</option>
                                                    <option value="11:00" <?php if ($emp->time_period_startf == "11:00") { ?>Selected <? } ?>>11:00</option>
                                                    <option value="11:30" <?php if ($emp->time_period_startf == "11:30") { ?>Selected <? } ?>>11:30</option>
                                                    <option value="12:00" <?php if ($emp->time_period_startf == "12:00") { ?>Selected <? } ?>>12:00</option>
                                                    <option value="12:30" <?php if ($emp->time_period_startf == "12:30") { ?>Selected <? } ?>>12:30</option>

                                                </select>
                                            </div>
                                            <div class="col-md-1">To</div>
                                            <div class="col-md-3">
                                                <!-- <input type="text" class="form-control txtOnly fsc-input " id="schedule_out_timef" value="{{ $emp->time_period_endf }}" name='time_period_endf' placeholder="Time Out"> -->
                                                <select name="time_period_endf" id="schedule_out_timef" class=" form-control fsc-input">

                                                    <option value="01:00" <?php if ($emp->time_period_endf == "01:00") { ?>Selected <? } ?>>01:00</option>

                                                    <option value="01:30" <?php if ($emp->time_period_endf == "01:30") { ?>Selected <? } ?>>01:30</option>

                                                    <option value="02:00" <?php if ($emp->time_period_endf == "02:00") { ?>Selected <? } ?>>02:00</option>

                                                    <option value="02:30" <?php if ($emp->time_period_endf == "02:30") { ?>Selected <? } ?>>02:30</option>

                                                    <option value="03:00" <?php if ($emp->time_period_endf == "03:00") { ?>Selected <? } ?>>03:00</option>

                                                    <option value="03:30" <?php if ($emp->time_period_endf == "03:30") { ?>Selected <? } ?>>03:30</option>

                                                    <option value="04:00" <?php if ($emp->time_period_endf == "04:00") { ?>Selected <? } ?>>04:00</option>

                                                    <option value="04:30" <?php if ($emp->time_period_endf == "04:30") { ?>Selected <? } ?>>04:30</option>

                                                    <option value="05:00" <?php if ($emp->time_period_endf == "05:00") { ?>Selected <? } ?>>05:00</option>

                                                    <option value="05:30" <?php if ($emp->time_period_endf == "05:30") { ?>Selected <? } ?>>05:30</option>

                                                    <option value="06:00" <?php if ($emp->time_period_endf == "06:00") { ?>Selected <? } ?>>06:00</option>

                                                    <option value="06:30" <?php if ($emp->time_period_endf == "06:30") { ?>Selected <? } ?>>06:30</option>

                                                    <option value="07:00" <?php if ($emp->time_period_endf == "07:00") { ?>Selected <? } ?>>07:00</option>

                                                    <option value="07:30" <?php if ($emp->time_period_endf == "07:30") { ?>Selected <? } ?>>07:30</option>

                                                    <option value="08:00" <?php if ($emp->time_period_endf == "08:00") { ?>Selected <? } ?>>08:00</option>

                                                    <option value="08:30" <?php if ($emp->time_period_endf == "08:30") { ?>Selected <? } ?>>08:30</option>
                                                    <option value="09:00" <?php if ($emp->time_period_endf == "09:00") { ?>Selected <? } ?>>09:00</option>
                                                    <option value="09:30" <?php if ($emp->time_period_endf == "09:30") { ?>Selected <? } ?>>09:30</option>
                                                    <option value="10:00" <?php if ($emp->time_period_endf == "10:00") { ?>Selected <? } ?>>10:00</option>
                                                    <option value="10:30" <?php if ($emp->time_period_endf == "10:30") { ?>Selected <? } ?>>10:30</option>
                                                    <option value="11:00" <?php if ($emp->time_period_endf == "11:00") { ?>Selected <? } ?>>11:00</option>
                                                    <option value="11:30" <?php if ($emp->time_period_endf == "11:30") { ?>Selected <? } ?>>11:30</option>
                                                    <option value="12:00" <?php if ($emp->time_period_endf == "12:00") { ?>Selected <? } ?>>12:00</option>
                                                    <option value="12:30" <?php if ($emp->time_period_endf == "12:30") { ?>Selected <? } ?>>12:30</option>

                                                </select>
                                            </div>
                                            <div class="col-md-5">
                                                <ul class="chkboxtab" style="display: flex;flex-direction: row;list-style: none;" id="Daybox5">
                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Mon5" id="Mon5" value="1" {{$emp->Mon5 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Mon5" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Tue5" id="Tue5" value="1" {{$emp->Tue5 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Tue5" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Wed5" id="Wed5" value="1" {{$emp->Wed5 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Wed5" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Thu5" id="Thu5" value="1" {{$emp->Thu5 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Thu5" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Fri5" id="Fri5" value="1" {{$emp->Fri5 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Fri5" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Sat5" id="Sat5" value="1" {{$emp->Sat5 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Sat5" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Sun5" id="Sun5" value="1" {{$emp->Sun5 === 1 ? 'checked' : ''}} class="check">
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
                                    <div class="col-lg-8 col-md-8 ac" style="display:none;margin-left:410px;margin-top:10px;" id="Dayboxf">

                                        <div class="row appendclass">
                                            <div class="col-md-3">
                                                <!-- <input type="text" class="form-control txtOnly fsc-input " id="schedule_in_times" value="{{ $emp->time_period_starts }}" name='time_period_starts' placeholder="Time In"> -->
                                                <select name="time_period_starts" id="schedule_in_times" class=" form-control fsc-input">

                                                    <option value="01:00" <?php if ($emp->time_period_starts == "01:00") { ?>Selected <? } ?>>01:00</option>

                                                    <option value="01:30" <?php if ($emp->time_period_starts == "01:30") { ?>Selected <? } ?>>01:30</option>

                                                    <option value="02:00" <?php if ($emp->time_period_starts == "02:00") { ?>Selected <? } ?>>02:00</option>

                                                    <option value="02:30" <?php if ($emp->time_period_starts == "02:30") { ?>Selected <? } ?>>02:30</option>

                                                    <option value="03:00" <?php if ($emp->time_period_starts == "03:00") { ?>Selected <? } ?>>03:00</option>

                                                    <option value="03:30" <?php if ($emp->time_period_starts == "03:30") { ?>Selected <? } ?>>03:30</option>

                                                    <option value="04:00" <?php if ($emp->time_period_starts == "04:00") { ?>Selected <? } ?>>04:00</option>

                                                    <option value="04:30" <?php if ($emp->time_period_starts == "04:30") { ?>Selected <? } ?>>04:30</option>

                                                    <option value="05:00" <?php if ($emp->time_period_starts == "05:00") { ?>Selected <? } ?>>05:00</option>

                                                    <option value="05:30" <?php if ($emp->time_period_starts == "05:30") { ?>Selected <? } ?>>05:30</option>

                                                    <option value="06:00" <?php if ($emp->time_period_starts == "06:00") { ?>Selected <? } ?>>06:00</option>

                                                    <option value="06:30" <?php if ($emp->time_period_starts == "06:30") { ?>Selected <? } ?>>06:30</option>

                                                    <option value="07:00" <?php if ($emp->time_period_starts == "07:00") { ?>Selected <? } ?>>07:00</option>

                                                    <option value="07:30" <?php if ($emp->time_period_starts == "07:30") { ?>Selected <? } ?>>07:30</option>


                                                    <option value="08:00" <?php if ($emp->time_period_starts == "08:00") { ?>Selected <? } ?>>08:00</option>
                                                    <option value="08:30" <?php if ($emp->time_period_starts == "08:30") { ?>Selected <? } ?>>08:30</option>
                                                    <option value="09:00" <?php if ($emp->time_period_starts == "09:00") { ?>Selected <? } ?>>09:00</option>
                                                    <option value="09:30" <?php if ($emp->time_period_starts == "09:30") { ?>Selected <? } ?>>09:30</option>
                                                    <option value="10:00" <?php if ($emp->time_period_starts == "10:00") { ?>Selected <? } ?>>10:00</option>
                                                    <option value="10:30" <?php if ($emp->time_period_starts == "10:30") { ?>Selected <? } ?>>10:30</option>
                                                    <option value="11:00" <?php if ($emp->time_period_starts == "11:00") { ?>Selected <? } ?>>11:00</option>
                                                    <option value="11:30" <?php if ($emp->time_period_starts == "11:30") { ?>Selected <? } ?>>11:30</option>
                                                    <option value="12:00" <?php if ($emp->time_period_starts == "12:00") { ?>Selected <? } ?>>12:00</option>
                                                    <option value="12:30" <?php if ($emp->time_period_starts == "12:30") { ?>Selected <? } ?>>12:30</option>

                                                </select>
                                            </div>
                                            <div class="col-md-1">To</div>
                                            <div class="col-md-3">
                                                <!-- <input type="text" class="form-control txtOnly fsc-input " id="schedule_out_times" value="{{ $emp->time_period_ends }}" name='time_period_ends' placeholder="Time Out"> -->
                                                <select name="time_period_ends" id="schedule_out_times" class=" form-control fsc-input">

                                                    <option value="01:00" <?php if ($emp->time_period_ends == "01:00") { ?>Selected <? } ?>>01:00</option>

                                                    <option value="01:30" <?php if ($emp->time_period_ends == "01:30") { ?>Selected <? } ?>>01:30</option>

                                                    <option value="02:00" <?php if ($emp->time_period_ends == "02:00") { ?>Selected <? } ?>>02:00</option>

                                                    <option value="02:30" <?php if ($emp->time_period_ends == "02:30") { ?>Selected <? } ?>>02:30</option>

                                                    <option value="03:00" <?php if ($emp->time_period_ends == "03:00") { ?>Selected <? } ?>>03:00</option>

                                                    <option value="03:30" <?php if ($emp->time_period_ends == "03:30") { ?>Selected <? } ?>>03:30</option>

                                                    <option value="04:00" <?php if ($emp->time_period_ends == "04:00") { ?>Selected <? } ?>>04:00</option>

                                                    <option value="04:30" <?php if ($emp->time_period_ends == "04:30") { ?>Selected <? } ?>>04:30</option>

                                                    <option value="05:00" <?php if ($emp->time_period_ends == "05:00") { ?>Selected <? } ?>>05:00</option>

                                                    <option value="05:30" <?php if ($emp->time_period_ends == "05:30") { ?>Selected <? } ?>>05:30</option>

                                                    <option value="06:00" <?php if ($emp->time_period_ends == "06:00") { ?>Selected <? } ?>>06:00</option>

                                                    <option value="06:30" <?php if ($emp->time_period_ends == "06:30") { ?>Selected <? } ?>>06:30</option>

                                                    <option value="07:00" <?php if ($emp->time_period_ends == "07:00") { ?>Selected <? } ?>>07:00</option>

                                                    <option value="07:30" <?php if ($emp->time_period_ends == "07:30") { ?>Selected <? } ?>>07:30</option>

                                                    <option value="08:00" <?php if ($emp->time_period_ends == "08:00") { ?>Selected <? } ?>>08:00</option>

                                                    <option value="08:30" <?php if ($emp->time_period_ends == "08:30") { ?>Selected <? } ?>>08:30</option>
                                                    <option value="09:00" <?php if ($emp->time_period_ends == "09:00") { ?>Selected <? } ?>>09:00</option>
                                                    <option value="09:30" <?php if ($emp->time_period_ends == "09:30") { ?>Selected <? } ?>>09:30</option>
                                                    <option value="10:00" <?php if ($emp->time_period_ends == "10:00") { ?>Selected <? } ?>>10:00</option>
                                                    <option value="10:30" <?php if ($emp->time_period_ends == "10:30") { ?>Selected <? } ?>>10:30</option>
                                                    <option value="11:00" <?php if ($emp->time_period_ends == "11:00") { ?>Selected <? } ?>>11:00</option>
                                                    <option value="11:30" <?php if ($emp->time_period_ends == "11:30") { ?>Selected <? } ?>>11:30</option>
                                                    <option value="12:00" <?php if ($emp->time_period_ends == "12:00") { ?>Selected <? } ?>>12:00</option>
                                                    <option value="12:30" <?php if ($emp->time_period_ends == "12:30") { ?>Selected <? } ?>>12:30</option>

                                                </select>
                                            </div>
                                            <div class="col-md-5">
                                                <ul class="chkboxtab" style="display: flex;flex-direction: row;list-style: none;" id="Daybox2">
                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Mon6" id="Mon6" value="1" {{$emp->Mon6 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Mon6" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Tue6" id="Tue6" value="1" {{$emp->Tue6 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Tue6" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Wed6" id="Wed6" value="1" {{$emp->Wed6 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Wed6" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Thu6" id="Thu6" value="1" {{$emp->Thu6 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Thu6" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Fri6" id="Fri6" value="1" {{$emp->Fri6 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Fri6" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Sat6" id="Sat6" value="1" {{$emp->Sat6 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Sat6" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Sun6" id="Sun6" value="1" {{$emp->Sun6 === 1 ? 'checked' : ''}} class="check">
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
                                    <div class="col-lg-8 col-md-8 ac" style="display:none;margin-left:410px;margin-top:10px;" id="Dayboxs">

                                        <div class="row appendclass">
                                            <div class="col-md-3">
                                                <!-- <input type="text" class="form-control txtOnly fsc-input" id="schedule_in_timesu" value="{{ $emp->time_period_startsu }}" name='time_period_startsu' placeholder="Time In"> -->
                                                <select name="time_period_startsu" id="schedule_in_timesu" class=" form-control fsc-input">

                                                    <option value="01:00" <?php if ($emp->time_period_startsu == "01:00") { ?>Selected <? } ?>>01:00</option>

                                                    <option value="01:30" <?php if ($emp->time_period_startsu == "01:30") { ?>Selected <? } ?>>01:30</option>

                                                    <option value="02:00" <?php if ($emp->time_period_startsu == "02:00") { ?>Selected <? } ?>>02:00</option>

                                                    <option value="02:30" <?php if ($emp->time_period_startsu == "02:30") { ?>Selected <? } ?>>02:30</option>

                                                    <option value="03:00" <?php if ($emp->time_period_startsu == "03:00") { ?>Selected <? } ?>>03:00</option>

                                                    <option value="03:30" <?php if ($emp->time_period_startsu == "03:30") { ?>Selected <? } ?>>03:30</option>

                                                    <option value="04:00" <?php if ($emp->time_period_startsu == "04:00") { ?>Selected <? } ?>>04:00</option>

                                                    <option value="04:30" <?php if ($emp->time_period_startsu == "04:30") { ?>Selected <? } ?>>04:30</option>

                                                    <option value="05:00" <?php if ($emp->time_period_startsu == "05:00") { ?>Selected <? } ?>>05:00</option>

                                                    <option value="05:30" <?php if ($emp->time_period_startsu == "05:30") { ?>Selected <? } ?>>05:30</option>

                                                    <option value="06:00" <?php if ($emp->time_period_startsu == "06:00") { ?>Selected <? } ?>>06:00</option>

                                                    <option value="06:30" <?php if ($emp->time_period_startsu == "06:30") { ?>Selected <? } ?>>06:30</option>

                                                    <option value="07:00" <?php if ($emp->time_period_startsu == "07:00") { ?>Selected <? } ?>>07:00</option>

                                                    <option value="07:30" <?php if ($emp->time_period_startsu == "07:30") { ?>Selected <? } ?>>07:30</option>


                                                    <option value="08:00" <?php if ($emp->time_period_startsu == "08:00") { ?>Selected <? } ?>>08:00</option>
                                                    <option value="08:30" <?php if ($emp->time_period_startsu == "08:30") { ?>Selected <? } ?>>08:30</option>
                                                    <option value="09:00" <?php if ($emp->time_period_startsu == "09:00") { ?>Selected <? } ?>>09:00</option>
                                                    <option value="09:30" <?php if ($emp->time_period_startsu == "09:30") { ?>Selected <? } ?>>09:30</option>
                                                    <option value="10:00" <?php if ($emp->time_period_startsu == "10:00") { ?>Selected <? } ?>>10:00</option>
                                                    <option value="10:30" <?php if ($emp->time_period_startsu == "10:30") { ?>Selected <? } ?>>10:30</option>
                                                    <option value="11:00" <?php if ($emp->time_period_startsu == "11:00") { ?>Selected <? } ?>>11:00</option>
                                                    <option value="11:30" <?php if ($emp->time_period_startsu == "11:30") { ?>Selected <? } ?>>11:30</option>
                                                    <option value="12:00" <?php if ($emp->time_period_startsu == "12:00") { ?>Selected <? } ?>>12:00</option>
                                                    <option value="12:30" <?php if ($emp->time_period_startsu == "12:30") { ?>Selected <? } ?>>12:30</option>

                                                </select>
                                            </div>
                                            <div class="col-md-1">To</div>
                                            <div class="col-md-3">
                                                <!-- <input type="text" class="form-control txtOnly fsc-input" id="schedule_out_times" value="{{ $emp->time_period_endsu }}" name='time_period_endsu' placeholder="Time Out"> -->
                                                <select name="time_period_endsu" id="schedule_out_times" class=" form-control fsc-input">

                                                    <option value="01:00" <?php if ($emp->time_period_endsu == "01:00") { ?>Selected <? } ?>>01:00</option>

                                                    <option value="01:30" <?php if ($emp->time_period_endsu == "01:30") { ?>Selected <? } ?>>01:30</option>

                                                    <option value="02:00" <?php if ($emp->time_period_endsu == "02:00") { ?>Selected <? } ?>>02:00</option>

                                                    <option value="02:30" <?php if ($emp->time_period_endsu == "02:30") { ?>Selected <? } ?>>02:30</option>

                                                    <option value="03:00" <?php if ($emp->time_period_endsu == "03:00") { ?>Selected <? } ?>>03:00</option>

                                                    <option value="03:30" <?php if ($emp->time_period_endsu == "03:30") { ?>Selected <? } ?>>03:30</option>

                                                    <option value="04:00" <?php if ($emp->time_period_endsu == "04:00") { ?>Selected <? } ?>>04:00</option>

                                                    <option value="04:30" <?php if ($emp->time_period_endsu == "04:30") { ?>Selected <? } ?>>04:30</option>

                                                    <option value="05:00" <?php if ($emp->time_period_endsu == "05:00") { ?>Selected <? } ?>>05:00</option>

                                                    <option value="05:30" <?php if ($emp->time_period_endsu == "05:30") { ?>Selected <? } ?>>05:30</option>

                                                    <option value="06:00" <?php if ($emp->time_period_endsu == "06:00") { ?>Selected <? } ?>>06:00</option>

                                                    <option value="06:30" <?php if ($emp->time_period_endsu == "06:30") { ?>Selected <? } ?>>06:30</option>

                                                    <option value="07:00" <?php if ($emp->time_period_endsu == "07:00") { ?>Selected <? } ?>>07:00</option>

                                                    <option value="07:30" <?php if ($emp->time_period_endsu == "07:30") { ?>Selected <? } ?>>07:30</option>

                                                    <option value="08:00" <?php if ($emp->time_period_endsu == "08:00") { ?>Selected <? } ?>>08:00</option>

                                                    <option value="08:30" <?php if ($emp->time_period_endsu == "08:30") { ?>Selected <? } ?>>08:30</option>
                                                    <option value="09:00" <?php if ($emp->time_period_endsu == "09:00") { ?>Selected <? } ?>>09:00</option>
                                                    <option value="09:30" <?php if ($emp->time_period_endsu == "09:30") { ?>Selected <? } ?>>09:30</option>
                                                    <option value="10:00" <?php if ($emp->time_period_endsu == "10:00") { ?>Selected <? } ?>>10:00</option>
                                                    <option value="10:30" <?php if ($emp->time_period_endsu == "10:30") { ?>Selected <? } ?>>10:30</option>
                                                    <option value="11:00" <?php if ($emp->time_period_endsu == "11:00") { ?>Selected <? } ?>>11:00</option>
                                                    <option value="11:30" <?php if ($emp->time_period_endsu == "11:30") { ?>Selected <? } ?>>11:30</option>
                                                    <option value="12:00" <?php if ($emp->time_period_endsu == "12:00") { ?>Selected <? } ?>>12:00</option>
                                                    <option value="12:30" <?php if ($emp->time_period_endsu == "12:30") { ?>Selected <? } ?>>12:30</option>

                                                </select>
                                            </div>
                                            <div class="col-md-5">
                                                <ul class="chkboxtab" style="display: flex;flex-direction: row;list-style: none;" id="Daybox2">
                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Mon7" id="Mon7" value="1" {{$emp->Mon7 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Mon7" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Tue7" id="Tue7" value="1" {{$emp->Tue7 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Tue7" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Wed7" id="Wed7" value="1" {{$emp->Wed7 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Wed7" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Thu7" id="Thu7" value="1" {{$emp->Thu7 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Thu7" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Fri7" id="Fri7" value="1" {{$emp->Fri7 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Fri7" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Sat7" id="Sat7" value="1" {{$emp->Sat7 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Sat7" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Sun7" id="Sun7" value="1" {{$emp->Sun7 === 1 ? 'checked' : ''}} class="check">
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
                                        <!-- <div class="row" style="margin-top: 10px;">

                                            <div class="col-md-3"><label
                                                        class="perttl pull-right left_991">Work day :</label>
                                                </div>

                                                            <div class="col-md-9">



                                                                <ul class="chkboxtab" style="display: flex;flex-direction: row;list-style: none;">

                                                                    <li style="padding-right: 10px;">

                                                                        <input type="checkbox" name="Monday" id="Monday" value="1" {{$emp->Monday === 1 ? 'checked' : ''}} class="check">

                                                                        <label for="Monday" class="chklabel">Monday</label>



                                                                    </li>
                                                                    <li style="padding-right: 10px;">



                                                                        <input type="checkbox" name="Tuesday" id="Tuesday" {{$emp->tuesday === 1 ? 'checked' : ''}} value="1" class="check">

                                                                        <label for="Tuesday" class="chklabel">Tuesday</label>



                                                                    </li>
                                                                    <li style="padding-right: 10px;">



                                                                        <input type="checkbox" name="Wednesday" id="Wednesday" {{$emp->wednesday === 1 ? 'checked' : ''}} value="1" class="check">

                                                                        <label for="Wednesday" class="chklabel">Wednesday</label>



                                                                    </li>
                                                                    <li style="padding-right: 10px;">



                                                                        <input type="checkbox" name="Thursday" id="Thursday" value="1" {{$emp->thursday === 1 ? 'checked' : ''}} class="check">

                                                                        <label for="Thursday" class="chklabel">Thursday</label>



                                                                    </li>
                                                                    <li style="padding-right: 10px;">



                                                                        <input type="checkbox" name="Friday" id="Friday" {{$emp->friday === 1 ? 'checked' : ''}} value="1" class="check">

                                                                        <label for="Friday" class="chklabel">Friday</label>



                                                                    </li>
                                                                    <li style="padding-right: 10px;">



                                                                        <input type="checkbox" name="Saturday" id="Saturday" {{$emp->saturday === 1 ? 'checked' : ''}} value="1" class="check">

                                                                        <label for="Saturday" class="chklabel">Saturday</label>



                                                                    </li>
                                                                    <li style="padding-right: 10px;">



                                                                        <input type="checkbox" name="Sunday" id="Sunday" {{$emp->sunday === 1 ? 'checked' : ''}} value="1" class="check">

                                                                        <label for="Sunday" class="chklabel">Sunday</label>



                                                                    </li>



                                                                </ul>



                                                            </div>

                                        </div> -->
                                    </div>
                                    @else
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 autoUpdate" style="display: none;">
                                        <div class="row" style="margin-top: 10px;">
                                            <div class="col-md-3"><label class="perttl pull-right left_991">Time Period(USA time):</label>
                                            </div>
                                            <div class="col-md-3">
                                                <select name="time_period_start" id="time_period_start" class=" form-control fsc-input">

                                                    <option value="01:00" <?php if ($emp->time_period_start == "01:00") { ?>Selected <? } ?>>01:00</option>

                                                    <option value="01:30" <?php if ($emp->time_period_start == "01:30") { ?>Selected <? } ?>>01:30</option>

                                                    <option value="02:00" <?php if ($emp->time_period_start == "02:00") { ?>Selected <? } ?>>02:00</option>

                                                    <option value="02:30" <?php if ($emp->time_period_start == "02:30") { ?>Selected <? } ?>>02:30</option>

                                                    <option value="03:00" <?php if ($emp->time_period_start == "03:00") { ?>Selected <? } ?>>03:00</option>

                                                    <option value="03:30" <?php if ($emp->time_period_start == "03:30") { ?>Selected <? } ?>>03:30</option>

                                                    <option value="04:00" <?php if ($emp->time_period_start == "04:00") { ?>Selected <? } ?>>04:00</option>

                                                    <option value="04:30" <?php if ($emp->time_period_start == "04:30") { ?>Selected <? } ?>>04:30</option>

                                                    <option value="05:00" <?php if ($emp->time_period_start == "05:00") { ?>Selected <? } ?>>05:00</option>

                                                    <option value="05:30" <?php if ($emp->time_period_start == "05:30") { ?>Selected <? } ?>>05:30</option>

                                                    <option value="06:00" <?php if ($emp->time_period_start == "06:00") { ?>Selected <? } ?>>06:00</option>

                                                    <option value="06:30" <?php if ($emp->time_period_start == "06:30") { ?>Selected <? } ?>>06:30</option>

                                                    <option value="07:00" <?php if ($emp->time_period_start == "07:00") { ?>Selected <? } ?>>07:00</option>

                                                    <option value="07:30" <?php if ($emp->time_period_start == "07:30") { ?>Selected <? } ?>>07:30</option>

                                                    <option value="08:00" <?php if ($emp->time_period_start == "08:00") { ?>Selected <? } ?>>08:00</option>
                                                    <option value="08:30" <?php if ($emp->time_period_start == "08:30") { ?>Selected <? } ?>>08:30</option>
                                                    <option value="09:00" <?php if ($emp->time_period_start == "09:00") { ?>Selected <? } ?>>09:00</option>
                                                    <option value="09:30" <?php if ($emp->time_period_start == "09:30") { ?>Selected <? } ?>>09:30</option>
                                                    <option value="10:00" <?php if ($emp->time_period_start == "10:00") { ?>Selected <? } ?>>10:00</option>
                                                    <option value="10:30" <?php if ($emp->time_period_start == "10:30") { ?>Selected <? } ?>>10:30</option>
                                                    <option value="11:00" <?php if ($emp->time_period_start == "11:00") { ?>Selected <? } ?>>11:00</option>
                                                    <option value="11:30" <?php if ($emp->time_period_start == "11:30") { ?>Selected <? } ?>>11:30</option>
                                                    <option value="12:00" <?php if ($emp->time_period_start == "12:00") { ?>Selected <? } ?>>12:00</option>
                                                    <option value="12:30" <?php if ($emp->time_period_start == "12:30") { ?>Selected <? } ?>>12:30</option>

                                                </select>
                                            </div>
                                            <div class="col-md-1">To</div>
                                            <div class="col-md-3">
                                                <select name="time_period_end" id="time_period_end" class=" form-control fsc-input">

                                                    <option value="01:00" <?php if ($emp->time_period_end == "01:00") { ?>Selected <? } ?>>01:00</option>

                                                    <option value="01:30" <?php if ($emp->time_period_end == "01:30") { ?>Selected <? } ?>>01:30</option>

                                                    <option value="02:00" <?php if ($emp->time_period_end == "02:00") { ?>Selected <? } ?>>02:00</option>

                                                    <option value="02:30" <?php if ($emp->time_period_end == "02:30") { ?>Selected <? } ?>>02:30</option>

                                                    <option value="03:00" <?php if ($emp->time_period_end == "03:00") { ?>Selected <? } ?>>03:00</option>

                                                    <option value="03:30" <?php if ($emp->time_period_end == "03:30") { ?>Selected <? } ?>>03:30</option>

                                                    <option value="04:00" <?php if ($emp->time_period_end == "04:00") { ?>Selected <? } ?>>04:00</option>

                                                    <option value="04:30" <?php if ($emp->time_period_end == "04:30") { ?>Selected <? } ?>>04:30</option>

                                                    <option value="05:00" <?php if ($emp->time_period_end == "05:00") { ?>Selected <? } ?>>05:00</option>

                                                    <option value="05:30" <?php if ($emp->time_period_end == "05:30") { ?>Selected <? } ?>>05:30</option>

                                                    <option value="06:00" <?php if ($emp->time_period_end == "06:00") { ?>Selected <? } ?>>06:00</option>

                                                    <option value="06:30" <?php if ($emp->time_period_end == "06:30") { ?>Selected <? } ?>>06:30</option>

                                                    <option value="07:00" <?php if ($emp->time_time_period_endperiod_start == "07:00") { ?>Selected <? } ?>>07:00</option>

                                                    <option value="07:30" <?php if ($emp->time_period_end == "07:30") { ?>Selected <? } ?>>07:30</option>

                                                    <option value="08:00" <?php if ($emp->time_period_end == "08:00") { ?>Selected <? } ?>>08:00</option>
                                                    <option value="08:30" <?php if ($emp->time_period_end == "08:30") { ?>Selected <? } ?>>08:30</option>
                                                    <option value="09:00" <?php if ($emp->time_period_end == "09:00") { ?>Selected <? } ?>>09:00</option>
                                                    <option value="09:30" <?php if ($emp->time_period_end == "09:30") { ?>Selected <? } ?>>09:30</option>
                                                    <option value="10:00" <?php if ($emp->time_period_end == "10:00") { ?>Selected <? } ?>>10:00</option>
                                                    <option value="10:30" <?php if ($emp->time_period_end == "10:30") { ?>Selected <? } ?>>10:30</option>
                                                    <option value="11:00" <?php if ($emp->time_period_end == "11:00") { ?>Selected <? } ?>>11:00</option>
                                                    <option value="11:30" <?php if ($emp->time_period_end == "11:30") { ?>Selected <? } ?>>11:30</option>
                                                    <option value="12:00" <?php if ($emp->time_period_end == "12:00") { ?>Selected <? } ?>>12:00</option>
                                                    <option value="12:30" <?php if ($emp->time_period_end == "12:30") { ?>Selected <? } ?>>12:30</option>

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

                                                        <input type="checkbox" name="Monday" id="Monday" value="1" {{$emp->Monday === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Monday" class="chklabel">Monday</label>



                                                    </li>
                                                    <li style="padding-right: 10px;">



                                                        <input type="checkbox" name="Tuesday" id="Tuesday" {{$emp->tuesday === 1 ? 'checked' : ''}} value="1" class="check">

                                                        <label for="Tuesday" class="chklabel">Tuesday</label>



                                                    </li>
                                                    <li style="padding-right: 10px;">



                                                        <input type="checkbox" name="Wednesday" id="Wednesday" {{$emp->wednesday === 1 ? 'checked' : ''}} value="1" class="check">

                                                        <label for="Wednesday" class="chklabel">Wednesday</label>



                                                    </li>
                                                    <li style="padding-right: 10px;">



                                                        <input type="checkbox" name="Thursday" id="Thursday" value="1" {{$emp->thursday === 1 ? 'checked' : ''}} class="check">

                                                        <label for="Thursday" class="chklabel">Thursday</label>



                                                    </li>
                                                    <li style="padding-right: 10px;">



                                                        <input type="checkbox" name="Friday" id="Friday" {{$emp->friday === 1 ? 'checked' : ''}} value="1" class="check">

                                                        <label for="Friday" class="chklabel">Friday</label>



                                                    </li>
                                                    <li style="padding-right: 10px;">



                                                        <input type="checkbox" name="Saturday" id="Saturday" {{$emp->saturday === 1 ? 'checked' : ''}} value="1" class="check">

                                                        <label for="Saturday" class="chklabel">Saturday</label>



                                                    </li>
                                                    <li style="padding-right: 10px;">



                                                        <input type="checkbox" name="Sunday" id="Sunday" {{$emp->sunday === 1 ? 'checked' : ''}} value="1" class="check">

                                                        <label for="Sunday" class="chklabel">Sunday</label>



                                                    </li>



                                                </ul>



                                            </div>



                                        </div>
                                    </div>
                                    @endif

                                    @else
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <div class="row Real-Work" style="margin-top: 10px;">
                                            <div class="col-md-3"><label class="perttl pull-right left_991">Real Work Time</label>
                                            </div>
                                            <div class="col-md-1">



                                                <select name="real_work_time" id="real_work_time" class=" form-control fsc-input">

                                                    <option value="01:00" <?php if ($emp->real_work_time == "01:00") { ?>Selected <? } ?>>01:00</option>

                                                    <option value="01:30" <?php if ($emp->real_work_time == "01:30") { ?>Selected <? } ?>>01:30</option>

                                                    <option value="02:00" <?php if ($emp->real_work_time == "02:00") { ?>Selected <? } ?>>02:00</option>

                                                    <option value="02:30" <?php if ($emp->real_work_time == "02:30") { ?>Selected <? } ?>>02:30</option>

                                                    <option value="03:00" <?php if ($emp->real_work_time == "03:00") { ?>Selected <? } ?>>03:00</option>

                                                    <option value="03:30" <?php if ($emp->real_work_time == "03:30") { ?>Selected <? } ?>>03:30</option>

                                                    <option value="04:00" <?php if ($emp->real_work_time == "04:00") { ?>Selected <? } ?>>04:00</option>

                                                    <option value="04:30" <?php if ($emp->real_work_time == "04:30") { ?>Selected <? } ?>>04:30</option>

                                                    <option value="05:00" <?php if ($emp->real_work_time == "05:00") { ?>Selected <? } ?>>05:00</option>

                                                    <option value="05:30" <?php if ($emp->real_work_time == "05:30") { ?>Selected <? } ?>>05:30</option>

                                                    <option value="06:00" <?php if ($emp->real_work_time == "06:00") { ?>Selected <? } ?>>06:00</option>

                                                    <option value="06:30" <?php if ($emp->real_work_time == "06:30") { ?>Selected <? } ?>>06:30</option>

                                                    <option value="07:00" <?php if ($emp->real_work_time == "07:00") { ?>Selected <? } ?>>07:00</option>

                                                    <option value="07:30" <?php if ($emp->real_work_time == "07:30") { ?>Selected <? } ?>>07:30</option>

                                                    <option value="08:00" <?php if ($emp->real_work_time == "08:00") { ?>Selected <? } ?>>08:00</option>

                                                </select>



                                            </div>

                                        </div>

                                    </div>
                                    <div class="form-group" id="">
                                        <label class="control-label col-md-3 " style="margin-top: 0px;margin-left: 1px;">Work Without Schedule :</label>

                                        <div class="col-lg-6 col-md-8 ac">
                                            <div class="row">
                                                <div class="col-md-5">
                                                    @if ($emp->types == '1')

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
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <!-- <div class="row" style="margin-top: 10px;">
                                                    <div class="col-md-3"><label
                                                         class="perttl pull-right left_991">Time Period(USA time)2:</label>
                                                    </div>
                                                    <div class="col-md-3">
                                                        
                                                        <select name="time_period_start" id="time_period_start" class=" form-control fsc-input">

                                                            <option value="01:00" <?php if ($emp->time_period_start == "01:00") { ?>Selected <? } ?>>01:00</option>

                                                            <option value="01:30" <?php if ($emp->time_period_start == "01:30") { ?>Selected <? } ?>>01:30</option>

                                                            <option value="02:00" <?php if ($emp->time_period_start == "02:00") { ?>Selected <? } ?>>02:00</option>

                                                            <option value="02:30" <?php if ($emp->time_period_start == "02:30") { ?>Selected <? } ?>>02:30</option>

                                                            <option value="03:00" <?php if ($emp->time_period_start == "03:00") { ?>Selected <? } ?>>03:00</option>

                                                            <option value="03:30" <?php if ($emp->time_period_start == "03:30") { ?>Selected <? } ?>>03:30</option>

                                                            <option value="04:00" <?php if ($emp->time_period_start == "04:00") { ?>Selected <? } ?>>04:00</option>

                                                            <option value="04:30" <?php if ($emp->time_period_start == "04:30") { ?>Selected <? } ?>>04:30</option>

                                                            <option value="05:00" <?php if ($emp->time_period_start == "05:00") { ?>Selected <? } ?>>05:00</option>

                                                            <option value="05:30" <?php if ($emp->time_period_start == "05:30") { ?>Selected <? } ?>>05:30</option>

                                                            <option value="06:00" <?php if ($emp->time_period_start == "06:00") { ?>Selected <? } ?>>06:00</option>

                                                            <option value="06:30" <?php if ($emp->time_period_start == "06:30") { ?>Selected <? } ?>>06:30</option>

                                                            <option value="07:00" <?php if ($emp->time_period_start == "07:00") { ?>Selected <? } ?>>07:00</option>

                                                            <option value="07:30" <?php if ($emp->time_period_start == "07:30") { ?>Selected <? } ?>>07:30</option>

                                                            
                                                            <option value="08:00" <?php if ($emp->time_period_start == "08:00") { ?>Selected <? } ?>>08:00</option>
                                                            <option value="08:30" <?php if ($emp->time_period_start == "08:30") { ?>Selected <? } ?>>08:30</option>
                                                            <option value="09:00" <?php if ($emp->time_period_start == "09:00") { ?>Selected <? } ?>>09:00</option>
                                                            <option value="09:30" <?php if ($emp->time_period_start == "09:30") { ?>Selected <? } ?>>09:30</option>
                                                            <option value="10:00" <?php if ($emp->time_period_start == "10:00") { ?>Selected <? } ?>>10:00</option>
                                                            <option value="10:30" <?php if ($emp->time_period_start == "10:30") { ?>Selected <? } ?>>10:30</option>
                                                            <option value="11:00" <?php if ($emp->time_period_start == "11:00") { ?>Selected <? } ?>>11:00</option>
                                                            <option value="11:30" <?php if ($emp->time_period_start == "11:30") { ?>Selected <? } ?>>11:30</option>
                                                            <option value="12:00" <?php if ($emp->time_period_start == "12:00") { ?>Selected <? } ?>>12:00</option>
                                                            <option value="12:00" <?php if ($emp->time_period_start == "12:30") { ?>Selected <? } ?>>12:30</option>

                                                            </select>
                                                    </div>
                                                    <div class="col-md-1">To</div>
                                                    <div class="col-md-3">
                                                    <select name="time_period_end" id="time_period_end" class=" form-control fsc-input">

                                                            <option value="01:00" <?php if ($emp->time_period_end == "01:00") { ?>Selected <? } ?>>01:00</option>

                                                            <option value="01:30" <?php if ($emp->time_period_end == "01:30") { ?>Selected <? } ?>>01:30</option>

                                                            <option value="02:00" <?php if ($emp->time_period_end == "02:00") { ?>Selected <? } ?>>02:00</option>

                                                            <option value="02:30" <?php if ($emp->time_period_end == "02:30") { ?>Selected <? } ?>>02:30</option>

                                                            <option value="03:00" <?php if ($emp->time_period_end == "03:00") { ?>Selected <? } ?>>03:00</option>

                                                            <option value="03:30" <?php if ($emp->time_period_end == "03:30") { ?>Selected <? } ?>>03:30</option>

                                                            <option value="04:00" <?php if ($emp->time_period_end == "04:00") { ?>Selected <? } ?>>04:00</option>

                                                            <option value="04:30" <?php if ($emp->time_period_end == "04:30") { ?>Selected <? } ?>>04:30</option>

                                                            <option value="05:00" <?php if ($emp->time_period_end == "05:00") { ?>Selected <? } ?>>05:00</option>

                                                            <option value="05:30" <?php if ($emp->time_period_end == "05:30") { ?>Selected <? } ?>>05:30</option>

                                                            <option value="06:00" <?php if ($emp->time_period_end == "06:00") { ?>Selected <? } ?>>06:00</option>

                                                            <option value="06:30" <?php if ($emp->time_period_end == "06:30") { ?>Selected <? } ?>>06:30</option>

                                                            <option value="07:00" <?php if ($emp->time_time_period_endperiod_start == "07:00") { ?>Selected <? } ?>>07:00</option>

                                                            <option value="07:30" <?php if ($emp->time_period_end == "07:30") { ?>Selected <? } ?>>07:30</option>

                                                            <option value="08:00" <?php if ($emp->time_period_end == "08:00") { ?>Selected <? } ?>>08:00</option>
                                                           
                                                            <option value="08:30" <?php if ($emp->time_period_end == "08:30") { ?>Selected <? } ?>>08:30</option>
                                                            <option value="09:00" <?php if ($emp->time_period_end == "09:00") { ?>Selected <? } ?>>09:00</option>
                                                            <option value="09:30" <?php if ($emp->time_period_end == "09:30") { ?>Selected <? } ?>>09:30</option>
                                                            <option value="10:00" <?php if ($emp->time_period_end == "10:00") { ?>Selected <? } ?>>10:00</option>
                                                            <option value="10:30" <?php if ($emp->time_period_end == "10:30") { ?>Selected <? } ?>>10:30</option>
                                                            <option value="11:00" <?php if ($emp->time_period_end == "11:00") { ?>Selected <? } ?>>11:00</option>
                                                            <option value="11:30" <?php if ($emp->time_period_end == "11:30") { ?>Selected <? } ?>>11:30</option>
                                                            <option value="12:00" <?php if ($emp->time_period_end == "12:00") { ?>Selected <? } ?>>12:00</option>
                                                            <option value="12:00" <?php if ($emp->time_period_end == "12:30") { ?>Selected <? } ?>>12:30</option>

                                                            </select>
                                                    </div>
                                        </div> -->
                                    </div>


                                    <label class="control-label col-md-3 time-lable " style="margin-top:0px;">Time Period(USA time):</label>
                                    <!-- <label class="chklabel" style="margin-top:-18px;margin-left:666px;">M</label>
                    <label class="chklabel" style="margin-top:-27px;margin-left:721px;">T</label>
                    <label class="chklabel" style="margin-top:-29px;margin-left:772px;">W</label>
                    <label class="chklabel" style="margin-top:-29px;margin-left:830px;">T</label>
                    <label class="chklabel" style="margin-top:-29px;margin-left:885px;">F</label>
                    <label class="chklabel" style="margin-top:-29px;margin-left:939px;">S</label>
                    <label class="chklabel" style="margin-top:-29px;margin-left:994px;">S</label> -->
                                    <div class="col-lg-8 col-md-8 ac" style="margin-left:410px;margin-top:-20px;" id="Daybox1">

                                        <div class="row appendclass">
                                            <div class="col-md-3">
                                                <!-- <input type="text" class="form-control txtOnly fsc-input timepicker" id="schedule_in_timem" value="{{ $emp->time_period_startm }}" name='time_period_startm' placeholder="Time In"> -->
                                                <select name="time_period_startm" id="schedule_in_timem" class=" form-control fsc-input">

                                                    <option value="01:00" <?php if ($emp->time_period_startm == "01:00") { ?>Selected <? } ?>>01:00</option>

                                                    <option value="01:30" <?php if ($emp->time_period_startm == "01:30") { ?>Selected <? } ?>>01:30</option>

                                                    <option value="02:00" <?php if ($emp->time_period_startm == "02:00") { ?>Selected <? } ?>>02:00</option>

                                                    <option value="02:30" <?php if ($emp->time_period_startm == "02:30") { ?>Selected <? } ?>>02:30</option>

                                                    <option value="03:00" <?php if ($emp->time_period_startm == "03:00") { ?>Selected <? } ?>>03:00</option>

                                                    <option value="03:30" <?php if ($emp->time_period_startm == "03:30") { ?>Selected <? } ?>>03:30</option>

                                                    <option value="04:00" <?php if ($emp->time_period_startm == "04:00") { ?>Selected <? } ?>>04:00</option>

                                                    <option value="04:30" <?php if ($emp->time_period_startm == "04:30") { ?>Selected <? } ?>>04:30</option>

                                                    <option value="05:00" <?php if ($emp->time_period_startm == "05:00") { ?>Selected <? } ?>>05:00</option>

                                                    <option value="05:30" <?php if ($emp->time_period_startm == "05:30") { ?>Selected <? } ?>>05:30</option>

                                                    <option value="06:00" <?php if ($emp->time_period_startm == "06:00") { ?>Selected <? } ?>>06:00</option>

                                                    <option value="06:30" <?php if ($emp->time_period_startm == "06:30") { ?>Selected <? } ?>>06:30</option>

                                                    <option value="07:00" <?php if ($emp->time_period_startm == "07:00") { ?>Selected <? } ?>>07:00</option>

                                                    <option value="07:30" <?php if ($emp->time_period_startm == "07:30") { ?>Selected <? } ?>>07:30</option>


                                                    <option value="08:00" <?php if ($emp->time_period_startm == "08:00") { ?>Selected <? } ?>>08:00</option>
                                                    <option value="08:30" <?php if ($emp->time_period_startm == "08:30") { ?>Selected <? } ?>>08:30</option>
                                                    <option value="09:00" <?php if ($emp->time_period_startm == "09:00") { ?>Selected <? } ?>>09:00</option>
                                                    <option value="09:30" <?php if ($emp->time_period_startm == "09:30") { ?>Selected <? } ?>>09:30</option>
                                                    <option value="10:00" <?php if ($emp->time_period_startm == "10:00") { ?>Selected <? } ?>>10:00</option>
                                                    <option value="10:30" <?php if ($emp->time_period_startm == "10:30") { ?>Selected <? } ?>>10:30</option>
                                                    <option value="11:00" <?php if ($emp->time_period_startm == "11:00") { ?>Selected <? } ?>>11:00</option>
                                                    <option value="11:30" <?php if ($emp->time_period_startm == "11:30") { ?>Selected <? } ?>>11:30</option>
                                                    <option value="12:00" <?php if ($emp->time_period_startm == "12:00") { ?>Selected <? } ?>>12:00</option>
                                                    <option value="12:30" <?php if ($emp->time_period_startm == "12:30") { ?>Selected <? } ?>>12:30</option>

                                                </select>

                                            </div>
                                            <div class="col-md-1">To</div>
                                            <div class="col-md-3">
                                                <!-- <input type="text" class="form-control txtOnly fsc-input timepicker" id="schedule_out_timem" value="{{ $emp->time_period_endm }}" name='time_period_endm' placeholder="Time Out"> -->
                                                <select name="time_period_endm" id="schedule_out_timem" class=" form-control fsc-input">

                                                    <option value="01:00" <?php if ($emp->time_period_endm == "01:00") { ?>Selected <? } ?>>01:00</option>

                                                    <option value="01:30" <?php if ($emp->time_period_endm == "01:30") { ?>Selected <? } ?>>01:30</option>

                                                    <option value="02:00" <?php if ($emp->time_period_endm == "02:00") { ?>Selected <? } ?>>02:00</option>

                                                    <option value="02:30" <?php if ($emp->time_period_endm == "02:30") { ?>Selected <? } ?>>02:30</option>

                                                    <option value="03:00" <?php if ($emp->time_period_endm == "03:00") { ?>Selected <? } ?>>03:00</option>

                                                    <option value="03:30" <?php if ($emp->time_period_endm == "03:30") { ?>Selected <? } ?>>03:30</option>

                                                    <option value="04:00" <?php if ($emp->time_period_endm == "04:00") { ?>Selected <? } ?>>04:00</option>

                                                    <option value="04:30" <?php if ($emp->time_period_endm == "04:30") { ?>Selected <? } ?>>04:30</option>

                                                    <option value="05:00" <?php if ($emp->time_period_endm == "05:00") { ?>Selected <? } ?>>05:00</option>

                                                    <option value="05:30" <?php if ($emp->time_period_endm == "05:30") { ?>Selected <? } ?>>05:30</option>

                                                    <option value="06:00" <?php if ($emp->time_period_endm == "06:00") { ?>Selected <? } ?>>06:00</option>

                                                    <option value="06:30" <?php if ($emp->time_period_endm == "06:30") { ?>Selected <? } ?>>06:30</option>

                                                    <option value="07:00" <?php if ($emp->time_time_period_endmperiod_start == "07:00") { ?>Selected <? } ?>>07:00</option>

                                                    <option value="07:30" <?php if ($emp->time_period_endm == "07:30") { ?>Selected <? } ?>>07:30</option>

                                                    <option value="08:00" <?php if ($emp->time_period_endm == "08:00") { ?>Selected <? } ?>>08:00</option>

                                                    <option value="08:30" <?php if ($emp->time_period_endm == "08:30") { ?>Selected <? } ?>>08:30</option>
                                                    <option value="09:00" <?php if ($emp->time_period_endm == "09:00") { ?>Selected <? } ?>>09:00</option>
                                                    <option value="09:30" <?php if ($emp->time_period_endm == "09:30") { ?>Selected <? } ?>>09:30</option>
                                                    <option value="10:00" <?php if ($emp->time_period_endm == "10:00") { ?>Selected <? } ?>>10:00</option>
                                                    <option value="10:30" <?php if ($emp->time_period_endm == "10:30") { ?>Selected <? } ?>>10:30</option>
                                                    <option value="11:00" <?php if ($emp->time_period_endm == "11:00") { ?>Selected <? } ?>>11:00</option>
                                                    <option value="11:30" <?php if ($emp->time_period_endm == "11:30") { ?>Selected <? } ?>>11:30</option>
                                                    <option value="12:00" <?php if ($emp->time_period_endm == "12:00") { ?>Selected <? } ?>>12:00</option>
                                                    <option value="12:30" <?php if ($emp->time_period_endm == "12:30") { ?>Selected <? } ?>>12:30</option>

                                                </select>

                                            </div>
                                            <div class="col-md-5">
                                                <ul class="chkboxtab" style="display: flex;flex-direction: row;list-style: none;" id="Daybox2">
                                                    <li style="padding-right: 10px;">
                                                        <label class="chklabel">M</label>
                                                        <input type="checkbox" name="Mon" id="Mon" value="1" {{$emp->Mon === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Mon" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <label class="chklabel">T</label>
                                                        <input type="checkbox" name="Tue" id="Tue" value="1" {{$emp->Tue === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Tue" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <label class="chklabel">W</label>
                                                        <input type="checkbox" name="Wed" id="Wed" value="1" {{$emp->Wed === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Wed" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <label class="chklabel">T</label>
                                                        <input type="checkbox" name="Thu" id="Thu" value="1" {{$emp->Thu === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Thu" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <label class="chklabel">F</label>
                                                        <input type="checkbox" name="Fri" id="Fri" value="1" {{$emp->Fri === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Fri" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <label class="chklabel">S</label>
                                                        <input type="checkbox" name="Sat" id="Sat" value="1" {{$emp->Sat === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Sat" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <label class="chklabel">S</label>
                                                        <input type="checkbox" name="Sun" id="Sun" value="1" {{$emp->Sun === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Sun" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                </ul>
                                            </div>
                                        </div>
                                        <div class="col-md-1" id="day1" style="margin-top:-26px;margin-left:1000px;">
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

                                    <div class="col-lg-8 col-md-8 ac" style="display:none;margin-left:410px;margin-top:10px;" id="Dayboxm">

                                        <div class="row appendclass">
                                            <div class="col-md-3">
                                                <!-- <input type="text" class="form-control txtOnly fsc-input" id="schedule_in_timet" value="{{ $emp->time_period_startt }}" name='time_period_startt' placeholder="Time In"> -->
                                                <select name="time_period_startt" id="schedule_in_timet" class=" form-control fsc-input">

                                                    <option value="01:00" <?php if ($emp->time_period_startt == "01:00") { ?>Selected <? } ?>>01:00</option>

                                                    <option value="01:30" <?php if ($emp->time_period_startt == "01:30") { ?>Selected <? } ?>>01:30</option>

                                                    <option value="02:00" <?php if ($emp->time_period_startt == "02:00") { ?>Selected <? } ?>>02:00</option>

                                                    <option value="02:30" <?php if ($emp->time_period_startt == "02:30") { ?>Selected <? } ?>>02:30</option>

                                                    <option value="03:00" <?php if ($emp->time_period_startt == "03:00") { ?>Selected <? } ?>>03:00</option>

                                                    <option value="03:30" <?php if ($emp->time_period_startt == "03:30") { ?>Selected <? } ?>>03:30</option>

                                                    <option value="04:00" <?php if ($emp->time_period_startt == "04:00") { ?>Selected <? } ?>>04:00</option>

                                                    <option value="04:30" <?php if ($emp->time_period_startt == "04:30") { ?>Selected <? } ?>>04:30</option>

                                                    <option value="05:00" <?php if ($emp->time_period_startt == "05:00") { ?>Selected <? } ?>>05:00</option>

                                                    <option value="05:30" <?php if ($emp->time_period_startt == "05:30") { ?>Selected <? } ?>>05:30</option>

                                                    <option value="06:00" <?php if ($emp->time_period_startt == "06:00") { ?>Selected <? } ?>>06:00</option>

                                                    <option value="06:30" <?php if ($emp->time_period_startt == "06:30") { ?>Selected <? } ?>>06:30</option>

                                                    <option value="07:00" <?php if ($emp->time_period_startt == "07:00") { ?>Selected <? } ?>>07:00</option>

                                                    <option value="07:30" <?php if ($emp->time_period_startt == "07:30") { ?>Selected <? } ?>>07:30</option>


                                                    <option value="08:00" <?php if ($emp->time_period_startt == "08:00") { ?>Selected <? } ?>>08:00</option>
                                                    <option value="08:30" <?php if ($emp->time_period_startt == "08:30") { ?>Selected <? } ?>>08:30</option>
                                                    <option value="09:00" <?php if ($emp->time_period_startt == "09:00") { ?>Selected <? } ?>>09:00</option>
                                                    <option value="09:30" <?php if ($emp->time_period_startt == "09:30") { ?>Selected <? } ?>>09:30</option>
                                                    <option value="10:00" <?php if ($emp->time_period_startt == "10:00") { ?>Selected <? } ?>>10:00</option>
                                                    <option value="10:30" <?php if ($emp->time_period_startt == "10:30") { ?>Selected <? } ?>>10:30</option>
                                                    <option value="11:00" <?php if ($emp->time_period_startt == "11:00") { ?>Selected <? } ?>>11:00</option>
                                                    <option value="11:30" <?php if ($emp->time_period_startt == "11:30") { ?>Selected <? } ?>>11:30</option>
                                                    <option value="12:00" <?php if ($emp->time_period_startt == "12:00") { ?>Selected <? } ?>>12:00</option>
                                                    <option value="12:30" <?php if ($emp->time_period_startt == "12:30") { ?>Selected <? } ?>>12:30</option>

                                                </select>
                                            </div>
                                            <div class="col-md-1">To</div>
                                            <div class="col-md-3">
                                                <!-- <input type="text" class="form-control txtOnly fsc-input" id="schedule_out_timet" value="{{ $emp->time_period_endt }}" name='time_period_endt' placeholder="Time Out"> -->
                                                <select name="time_period_endt" id="schedule_out_timet" class=" form-control fsc-input">

                                                    <option value="01:00" <?php if ($emp->time_period_endt == "01:00") { ?>Selected <? } ?>>01:00</option>

                                                    <option value="01:30" <?php if ($emp->time_period_endt == "01:30") { ?>Selected <? } ?>>01:30</option>

                                                    <option value="02:00" <?php if ($emp->time_period_endt == "02:00") { ?>Selected <? } ?>>02:00</option>

                                                    <option value="02:30" <?php if ($emp->time_period_endt == "02:30") { ?>Selected <? } ?>>02:30</option>

                                                    <option value="03:00" <?php if ($emp->time_period_endt == "03:00") { ?>Selected <? } ?>>03:00</option>

                                                    <option value="03:30" <?php if ($emp->time_period_endt == "03:30") { ?>Selected <? } ?>>03:30</option>

                                                    <option value="04:00" <?php if ($emp->time_period_endt == "04:00") { ?>Selected <? } ?>>04:00</option>

                                                    <option value="04:30" <?php if ($emp->time_period_endt == "04:30") { ?>Selected <? } ?>>04:30</option>

                                                    <option value="05:00" <?php if ($emp->time_period_endt == "05:00") { ?>Selected <? } ?>>05:00</option>

                                                    <option value="05:30" <?php if ($emp->time_period_endt == "05:30") { ?>Selected <? } ?>>05:30</option>

                                                    <option value="06:00" <?php if ($emp->time_period_endt == "06:00") { ?>Selected <? } ?>>06:00</option>

                                                    <option value="06:30" <?php if ($emp->time_period_endt == "06:30") { ?>Selected <? } ?>>06:30</option>

                                                    <option value="07:00" <?php if ($emp->time_period_endt == "07:00") { ?>Selected <? } ?>>07:00</option>

                                                    <option value="07:30" <?php if ($emp->time_period_endt == "07:30") { ?>Selected <? } ?>>07:30</option>

                                                    <option value="08:00" <?php if ($emp->time_period_endt == "08:00") { ?>Selected <? } ?>>08:00</option>

                                                    <option value="08:30" <?php if ($emp->time_period_endt == "08:30") { ?>Selected <? } ?>>08:30</option>
                                                    <option value="09:00" <?php if ($emp->time_period_endt == "09:00") { ?>Selected <? } ?>>09:00</option>
                                                    <option value="09:30" <?php if ($emp->time_period_endt == "09:30") { ?>Selected <? } ?>>09:30</option>
                                                    <option value="10:00" <?php if ($emp->time_period_endt == "10:00") { ?>Selected <? } ?>>10:00</option>
                                                    <option value="10:30" <?php if ($emp->time_period_endt == "10:30") { ?>Selected <? } ?>>10:30</option>
                                                    <option value="11:00" <?php if ($emp->time_period_endt == "11:00") { ?>Selected <? } ?>>11:00</option>
                                                    <option value="11:30" <?php if ($emp->time_period_endt == "11:30") { ?>Selected <? } ?>>11:30</option>
                                                    <option value="12:00" <?php if ($emp->time_period_endt == "12:00") { ?>Selected <? } ?>>12:00</option>
                                                    <option value="12:30" <?php if ($emp->time_period_endt == "12:30") { ?>Selected <? } ?>>12:30</option>

                                                </select>
                                            </div>
                                            <div class="col-md-5">
                                                <ul class="chkboxtab" style="display: flex;flex-direction: row;list-style: none;" id="Daybox2">
                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Mon2" id="Mon2" value="1" {{$emp->Mon2 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Mon2" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Tue2" id="Tue2" value="1" {{$emp->Tue2 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Tue2" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Wed2" id="Wed2" value="1" {{$emp->Wed2 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Wed2" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Thu2" id="Thu2" value="1" {{$emp->Thu2 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Thu2" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Fri2" id="Fri2" value="1" {{$emp->Fri2 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Fri2" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Sat2" id="Sat2" value="1" {{$emp->Sat2 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Sat2" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Sun2" id="Sun2" value="1" {{$emp->Sun2 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Sun2" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                </ul>
                                            </div>
                                        </div>
                                        <div class="col-md-1" id="day21" style="margin-top:-26px;margin-left:1000px;">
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
                                    <div class="col-lg-8 col-md-8 ac" style="display:none;margin-left:410px;margin-top:10px;" id="Dayboxt">

                                        <div class="row appendclass">
                                            <div class="col-md-3">
                                                <!-- <input type="text" class="form-control txtOnly fsc-input" id="schedule_in_timew" value="{{ $emp->time_period_startw }}" name='time_period_startw' placeholder="Time In"> -->
                                                <select name="time_period_startw" id="schedule_in_timew" class=" form-control fsc-input">

                                                    <option value="01:00" <?php if ($emp->time_period_startw == "01:00") { ?>Selected <? } ?>>01:00</option>

                                                    <option value="01:30" <?php if ($emp->time_period_startw == "01:30") { ?>Selected <? } ?>>01:30</option>

                                                    <option value="02:00" <?php if ($emp->time_period_startw == "02:00") { ?>Selected <? } ?>>02:00</option>

                                                    <option value="02:30" <?php if ($emp->time_period_startw == "02:30") { ?>Selected <? } ?>>02:30</option>

                                                    <option value="03:00" <?php if ($emp->time_period_startw == "03:00") { ?>Selected <? } ?>>03:00</option>

                                                    <option value="03:30" <?php if ($emp->time_period_startw == "03:30") { ?>Selected <? } ?>>03:30</option>

                                                    <option value="04:00" <?php if ($emp->time_period_startw == "04:00") { ?>Selected <? } ?>>04:00</option>

                                                    <option value="04:30" <?php if ($emp->time_period_startw == "04:30") { ?>Selected <? } ?>>04:30</option>

                                                    <option value="05:00" <?php if ($emp->time_period_startw == "05:00") { ?>Selected <? } ?>>05:00</option>

                                                    <option value="05:30" <?php if ($emp->time_period_startw == "05:30") { ?>Selected <? } ?>>05:30</option>

                                                    <option value="06:00" <?php if ($emp->time_period_startw == "06:00") { ?>Selected <? } ?>>06:00</option>

                                                    <option value="06:30" <?php if ($emp->time_period_startw == "06:30") { ?>Selected <? } ?>>06:30</option>

                                                    <option value="07:00" <?php if ($emp->time_period_startw == "07:00") { ?>Selected <? } ?>>07:00</option>

                                                    <option value="07:30" <?php if ($emp->time_period_startw == "07:30") { ?>Selected <? } ?>>07:30</option>


                                                    <option value="08:00" <?php if ($emp->time_period_startw == "08:00") { ?>Selected <? } ?>>08:00</option>
                                                    <option value="08:30" <?php if ($emp->time_period_startw == "08:30") { ?>Selected <? } ?>>08:30</option>
                                                    <option value="09:00" <?php if ($emp->time_period_startw == "09:00") { ?>Selected <? } ?>>09:00</option>
                                                    <option value="09:30" <?php if ($emp->time_period_startw == "09:30") { ?>Selected <? } ?>>09:30</option>
                                                    <option value="10:00" <?php if ($emp->time_period_startw == "10:00") { ?>Selected <? } ?>>10:00</option>
                                                    <option value="10:30" <?php if ($emp->time_period_startw == "10:30") { ?>Selected <? } ?>>10:30</option>
                                                    <option value="11:00" <?php if ($emp->time_period_startw == "11:00") { ?>Selected <? } ?>>11:00</option>
                                                    <option value="11:30" <?php if ($emp->time_period_startw == "11:30") { ?>Selected <? } ?>>11:30</option>
                                                    <option value="12:00" <?php if ($emp->time_period_startw == "12:00") { ?>Selected <? } ?>>12:00</option>
                                                    <option value="12:30" <?php if ($emp->time_period_startw == "12:30") { ?>Selected <? } ?>>12:30</option>

                                                </select>
                                            </div>
                                            <div class="col-md-1">To</div>
                                            <div class="col-md-3">
                                                <!-- <input type="text" class="form-control txtOnly fsc-input" id="schedule_out_timew" value="{{ $emp->time_period_endw }}" name='time_period_endw' placeholder="Time Out"> -->
                                                <select name="time_period_endw" id="schedule_out_timew" class=" form-control fsc-input">

                                                    <option value="01:00" <?php if ($emp->time_period_endw == "01:00") { ?>Selected <? } ?>>01:00</option>

                                                    <option value="01:30" <?php if ($emp->time_period_endw == "01:30") { ?>Selected <? } ?>>01:30</option>

                                                    <option value="02:00" <?php if ($emp->time_period_endw == "02:00") { ?>Selected <? } ?>>02:00</option>

                                                    <option value="02:30" <?php if ($emp->time_period_endw == "02:30") { ?>Selected <? } ?>>02:30</option>

                                                    <option value="03:00" <?php if ($emp->time_period_endw == "03:00") { ?>Selected <? } ?>>03:00</option>

                                                    <option value="03:30" <?php if ($emp->time_period_endw == "03:30") { ?>Selected <? } ?>>03:30</option>

                                                    <option value="04:00" <?php if ($emp->time_period_endw == "04:00") { ?>Selected <? } ?>>04:00</option>

                                                    <option value="04:30" <?php if ($emp->time_period_endw == "04:30") { ?>Selected <? } ?>>04:30</option>

                                                    <option value="05:00" <?php if ($emp->time_period_endw == "05:00") { ?>Selected <? } ?>>05:00</option>

                                                    <option value="05:30" <?php if ($emp->time_period_endw == "05:30") { ?>Selected <? } ?>>05:30</option>

                                                    <option value="06:00" <?php if ($emp->time_period_endw == "06:00") { ?>Selected <? } ?>>06:00</option>

                                                    <option value="06:30" <?php if ($emp->time_period_endw == "06:30") { ?>Selected <? } ?>>06:30</option>

                                                    <option value="07:00" <?php if ($emp->time_period_endw == "07:00") { ?>Selected <? } ?>>07:00</option>

                                                    <option value="07:30" <?php if ($emp->time_period_endw == "07:30") { ?>Selected <? } ?>>07:30</option>

                                                    <option value="08:00" <?php if ($emp->time_period_endw == "08:00") { ?>Selected <? } ?>>08:00</option>

                                                    <option value="08:30" <?php if ($emp->time_period_endw == "08:30") { ?>Selected <? } ?>>08:30</option>
                                                    <option value="09:00" <?php if ($emp->time_period_endw == "09:00") { ?>Selected <? } ?>>09:00</option>
                                                    <option value="09:30" <?php if ($emp->time_period_endw == "09:30") { ?>Selected <? } ?>>09:30</option>
                                                    <option value="10:00" <?php if ($emp->time_period_endw == "10:00") { ?>Selected <? } ?>>10:00</option>
                                                    <option value="10:30" <?php if ($emp->time_period_endw == "10:30") { ?>Selected <? } ?>>10:30</option>
                                                    <option value="11:00" <?php if ($emp->time_period_endw == "11:00") { ?>Selected <? } ?>>11:00</option>
                                                    <option value="11:30" <?php if ($emp->time_period_endw == "11:30") { ?>Selected <? } ?>>11:30</option>
                                                    <option value="12:00" <?php if ($emp->time_period_endw == "12:00") { ?>Selected <? } ?>>12:00</option>
                                                    <option value="12:30" <?php if ($emp->time_period_endw == "12:30") { ?>Selected <? } ?>>12:30</option>

                                                </select>
                                            </div>
                                            <div class="col-md-5">
                                                <ul class="chkboxtab" style="display: flex;flex-direction: row;list-style: none;" id="Daybox2">
                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Mon3" id="Mon3" value="1" {{$emp->Mon3 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Mon3" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Tue3" id="Tue3" value="1" {{$emp->Tue3 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Tue3" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Wed3" id="Wed3" value="1" {{$emp->Wed3 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Wed3" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Thu3" id="Thu3" value="1" {{$emp->Thu3 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Thu3" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Fri3" id="Fri3" value="1" {{$emp->Fri3 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Fri3" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Sat3" id="Sat3" value="1" {{$emp->Sat3 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Sat3" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Sun3" id="Sun3" value="1" {{$emp->Sun3 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Sun3" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                </ul>
                                            </div>
                                        </div>
                                        <div class="col-md-1" id="day3" style="margin-top:-26px;margin-left:1000px;">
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

                                    <div class="col-lg-8 col-md-8 ac" style="display:none;margin-left:410px;margin-top:10px;" id="Dayboxw">

                                        <div class="row appendclass">
                                            <div class="col-md-3">
                                                <!-- <input type="text" class="form-control txtOnly fsc-input" id="schedule_in_timeth" value="{{ $emp->time_period_startth }}" name='time_period_startth' placeholder="Time In"> -->
                                                <select name="time_period_startth" id="schedule_in_timeth" class=" form-control fsc-input">

                                                    <option value="01:00" <?php if ($emp->time_period_startth == "01:00") { ?>Selected <? } ?>>01:00</option>

                                                    <option value="01:30" <?php if ($emp->time_period_startth == "01:30") { ?>Selected <? } ?>>01:30</option>

                                                    <option value="02:00" <?php if ($emp->time_period_startth == "02:00") { ?>Selected <? } ?>>02:00</option>

                                                    <option value="02:30" <?php if ($emp->time_period_startth == "02:30") { ?>Selected <? } ?>>02:30</option>

                                                    <option value="03:00" <?php if ($emp->time_period_startth == "03:00") { ?>Selected <? } ?>>03:00</option>

                                                    <option value="03:30" <?php if ($emp->time_period_startth == "03:30") { ?>Selected <? } ?>>03:30</option>

                                                    <option value="04:00" <?php if ($emp->time_period_startth == "04:00") { ?>Selected <? } ?>>04:00</option>

                                                    <option value="04:30" <?php if ($emp->time_period_startth == "04:30") { ?>Selected <? } ?>>04:30</option>

                                                    <option value="05:00" <?php if ($emp->time_period_startth == "05:00") { ?>Selected <? } ?>>05:00</option>

                                                    <option value="05:30" <?php if ($emp->time_period_startth == "05:30") { ?>Selected <? } ?>>05:30</option>

                                                    <option value="06:00" <?php if ($emp->time_period_startth == "06:00") { ?>Selected <? } ?>>06:00</option>

                                                    <option value="06:30" <?php if ($emp->time_period_startth == "06:30") { ?>Selected <? } ?>>06:30</option>

                                                    <option value="07:00" <?php if ($emp->time_period_startth == "07:00") { ?>Selected <? } ?>>07:00</option>

                                                    <option value="07:30" <?php if ($emp->time_period_startth == "07:30") { ?>Selected <? } ?>>07:30</option>


                                                    <option value="08:00" <?php if ($emp->time_period_startth == "08:00") { ?>Selected <? } ?>>08:00</option>
                                                    <option value="08:30" <?php if ($emp->time_period_startth == "08:30") { ?>Selected <? } ?>>08:30</option>
                                                    <option value="09:00" <?php if ($emp->time_period_startth == "09:00") { ?>Selected <? } ?>>09:00</option>
                                                    <option value="09:30" <?php if ($emp->time_period_startth == "09:30") { ?>Selected <? } ?>>09:30</option>
                                                    <option value="10:00" <?php if ($emp->time_period_startth == "10:00") { ?>Selected <? } ?>>10:00</option>
                                                    <option value="10:30" <?php if ($emp->time_period_startth == "10:30") { ?>Selected <? } ?>>10:30</option>
                                                    <option value="11:00" <?php if ($emp->time_period_startth == "11:00") { ?>Selected <? } ?>>11:00</option>
                                                    <option value="11:30" <?php if ($emp->time_period_startth == "11:30") { ?>Selected <? } ?>>11:30</option>
                                                    <option value="12:00" <?php if ($emp->time_period_startth == "12:00") { ?>Selected <? } ?>>12:00</option>
                                                    <option value="12:30" <?php if ($emp->time_period_startth == "12:30") { ?>Selected <? } ?>>12:30</option>

                                                </select>
                                            </div>
                                            <div class="col-md-1">To</div>
                                            <div class="col-md-3">
                                                <!-- <input type="text" class="form-control txtOnly fsc-input" id="schedule_out_timeth" value="{{ $emp->time_period_endth }}" name='time_period_endth' placeholder="Time Out"> -->
                                                <select name="time_period_endth" id="schedule_out_timeth" class=" form-control fsc-input">

                                                    <option value="01:00" <?php if ($emp->time_period_endth == "01:00") { ?>Selected <? } ?>>01:00</option>

                                                    <option value="01:30" <?php if ($emp->time_period_endth == "01:30") { ?>Selected <? } ?>>01:30</option>

                                                    <option value="02:00" <?php if ($emp->time_period_endth == "02:00") { ?>Selected <? } ?>>02:00</option>

                                                    <option value="02:30" <?php if ($emp->time_period_endth == "02:30") { ?>Selected <? } ?>>02:30</option>

                                                    <option value="03:00" <?php if ($emp->time_period_endth == "03:00") { ?>Selected <? } ?>>03:00</option>

                                                    <option value="03:30" <?php if ($emp->time_period_endth == "03:30") { ?>Selected <? } ?>>03:30</option>

                                                    <option value="04:00" <?php if ($emp->time_period_endth == "04:00") { ?>Selected <? } ?>>04:00</option>

                                                    <option value="04:30" <?php if ($emp->time_period_endth == "04:30") { ?>Selected <? } ?>>04:30</option>

                                                    <option value="05:00" <?php if ($emp->time_period_endth == "05:00") { ?>Selected <? } ?>>05:00</option>

                                                    <option value="05:30" <?php if ($emp->time_period_endth == "05:30") { ?>Selected <? } ?>>05:30</option>

                                                    <option value="06:00" <?php if ($emp->time_period_endth == "06:00") { ?>Selected <? } ?>>06:00</option>

                                                    <option value="06:30" <?php if ($emp->time_period_endth == "06:30") { ?>Selected <? } ?>>06:30</option>

                                                    <option value="07:00" <?php if ($emp->time_period_endth == "07:00") { ?>Selected <? } ?>>07:00</option>

                                                    <option value="07:30" <?php if ($emp->time_period_endth == "07:30") { ?>Selected <? } ?>>07:30</option>

                                                    <option value="08:00" <?php if ($emp->time_period_endth == "08:00") { ?>Selected <? } ?>>08:00</option>

                                                    <option value="08:30" <?php if ($emp->time_period_endth == "08:30") { ?>Selected <? } ?>>08:30</option>
                                                    <option value="09:00" <?php if ($emp->time_period_endth == "09:00") { ?>Selected <? } ?>>09:00</option>
                                                    <option value="09:30" <?php if ($emp->time_period_endth == "09:30") { ?>Selected <? } ?>>09:30</option>
                                                    <option value="10:00" <?php if ($emp->time_period_endth == "10:00") { ?>Selected <? } ?>>10:00</option>
                                                    <option value="10:30" <?php if ($emp->time_period_endth == "10:30") { ?>Selected <? } ?>>10:30</option>
                                                    <option value="11:00" <?php if ($emp->time_period_endth == "11:00") { ?>Selected <? } ?>>11:00</option>
                                                    <option value="11:30" <?php if ($emp->time_period_endth == "11:30") { ?>Selected <? } ?>>11:30</option>
                                                    <option value="12:00" <?php if ($emp->time_period_endth == "12:00") { ?>Selected <? } ?>>12:00</option>
                                                    <option value="12:30" <?php if ($emp->time_period_endth == "12:30") { ?>Selected <? } ?>>12:30</option>

                                                </select>
                                            </div>
                                            <div class="col-md-5">
                                                <ul class="chkboxtab" style="display: flex;flex-direction: row;list-style: none;" id="Daybox2">
                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Mon4" id="Mon4" value="1" {{$emp->Mon4 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Mon4" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Tue4" id="Tue4" value="1" {{$emp->Tue4 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Tue4" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Wed4" id="Wed4" value="1" {{$emp->Wed4 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Wed4" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Thu4" id="Thu4" value="1" {{$emp->Thu4 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Thu4" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Fri4" id="Fri4" value="1" {{$emp->Fri4 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Fri4" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Sat4" id="Sat4" value="1" {{$emp->Sat4 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Sat4" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Sun4" id="Sun4" value="1" {{$emp->Sun4 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Sun4" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                </ul>
                                            </div>
                                        </div>
                                        <div class="col-md-1" id="day4" style="margin-top:-26px;margin-left:1000px;">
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
                                    <div class="col-lg-8 col-md-8 ac" style="display:none;margin-left:410px;margin-top:10px;" id="Dayboxth">

                                        <div class="row appendclass">
                                            <div class="col-md-3">
                                                <!-- <input type="text" class="form-control txtOnly fsc-input " id="schedule_in_timef" value="{{ $emp->time_period_startf }}" name='time_period_startf' placeholder="Time In"> -->
                                                <select name="time_period_startf" id="schedule_in_timef" class=" form-control fsc-input">

                                                    <option value="01:00" <?php if ($emp->time_period_startf == "01:00") { ?>Selected <? } ?>>01:00</option>

                                                    <option value="01:30" <?php if ($emp->time_period_startf == "01:30") { ?>Selected <? } ?>>01:30</option>

                                                    <option value="02:00" <?php if ($emp->time_period_startf == "02:00") { ?>Selected <? } ?>>02:00</option>

                                                    <option value="02:30" <?php if ($emp->time_period_startf == "02:30") { ?>Selected <? } ?>>02:30</option>

                                                    <option value="03:00" <?php if ($emp->time_period_startf == "03:00") { ?>Selected <? } ?>>03:00</option>

                                                    <option value="03:30" <?php if ($emp->time_period_startf == "03:30") { ?>Selected <? } ?>>03:30</option>

                                                    <option value="04:00" <?php if ($emp->time_period_startf == "04:00") { ?>Selected <? } ?>>04:00</option>

                                                    <option value="04:30" <?php if ($emp->time_period_startf == "04:30") { ?>Selected <? } ?>>04:30</option>

                                                    <option value="05:00" <?php if ($emp->time_period_startf == "05:00") { ?>Selected <? } ?>>05:00</option>

                                                    <option value="05:30" <?php if ($emp->time_period_startf == "05:30") { ?>Selected <? } ?>>05:30</option>

                                                    <option value="06:00" <?php if ($emp->time_period_startf == "06:00") { ?>Selected <? } ?>>06:00</option>

                                                    <option value="06:30" <?php if ($emp->time_period_startf == "06:30") { ?>Selected <? } ?>>06:30</option>

                                                    <option value="07:00" <?php if ($emp->time_period_startf == "07:00") { ?>Selected <? } ?>>07:00</option>

                                                    <option value="07:30" <?php if ($emp->time_period_startf == "07:30") { ?>Selected <? } ?>>07:30</option>


                                                    <option value="08:00" <?php if ($emp->time_period_startf == "08:00") { ?>Selected <? } ?>>08:00</option>
                                                    <option value="08:30" <?php if ($emp->time_period_startf == "08:30") { ?>Selected <? } ?>>08:30</option>
                                                    <option value="09:00" <?php if ($emp->time_period_startf == "09:00") { ?>Selected <? } ?>>09:00</option>
                                                    <option value="09:30" <?php if ($emp->time_period_startf == "09:30") { ?>Selected <? } ?>>09:30</option>
                                                    <option value="10:00" <?php if ($emp->time_period_startf == "10:00") { ?>Selected <? } ?>>10:00</option>
                                                    <option value="10:30" <?php if ($emp->time_period_startf == "10:30") { ?>Selected <? } ?>>10:30</option>
                                                    <option value="11:00" <?php if ($emp->time_period_startf == "11:00") { ?>Selected <? } ?>>11:00</option>
                                                    <option value="11:30" <?php if ($emp->time_period_startf == "11:30") { ?>Selected <? } ?>>11:30</option>
                                                    <option value="12:00" <?php if ($emp->time_period_startf == "12:00") { ?>Selected <? } ?>>12:00</option>
                                                    <option value="12:30" <?php if ($emp->time_period_startf == "12:30") { ?>Selected <? } ?>>12:30</option>

                                                </select>
                                            </div>
                                            <div class="col-md-1">To</div>
                                            <div class="col-md-3">
                                                <!-- <input type="text" class="form-control txtOnly fsc-input " id="schedule_out_timef" value="{{ $emp->time_period_endf }}" name='time_period_endf' placeholder="Time Out"> -->
                                                <select name="time_period_endf" id="schedule_out_timef" class=" form-control fsc-input">

                                                    <option value="01:00" <?php if ($emp->time_period_endf == "01:00") { ?>Selected <? } ?>>01:00</option>

                                                    <option value="01:30" <?php if ($emp->time_period_endf == "01:30") { ?>Selected <? } ?>>01:30</option>

                                                    <option value="02:00" <?php if ($emp->time_period_endf == "02:00") { ?>Selected <? } ?>>02:00</option>

                                                    <option value="02:30" <?php if ($emp->time_period_endf == "02:30") { ?>Selected <? } ?>>02:30</option>

                                                    <option value="03:00" <?php if ($emp->time_period_endf == "03:00") { ?>Selected <? } ?>>03:00</option>

                                                    <option value="03:30" <?php if ($emp->time_period_endf == "03:30") { ?>Selected <? } ?>>03:30</option>

                                                    <option value="04:00" <?php if ($emp->time_period_endf == "04:00") { ?>Selected <? } ?>>04:00</option>

                                                    <option value="04:30" <?php if ($emp->time_period_endf == "04:30") { ?>Selected <? } ?>>04:30</option>

                                                    <option value="05:00" <?php if ($emp->time_period_endf == "05:00") { ?>Selected <? } ?>>05:00</option>

                                                    <option value="05:30" <?php if ($emp->time_period_endf == "05:30") { ?>Selected <? } ?>>05:30</option>

                                                    <option value="06:00" <?php if ($emp->time_period_endf == "06:00") { ?>Selected <? } ?>>06:00</option>

                                                    <option value="06:30" <?php if ($emp->time_period_endf == "06:30") { ?>Selected <? } ?>>06:30</option>

                                                    <option value="07:00" <?php if ($emp->time_period_endf == "07:00") { ?>Selected <? } ?>>07:00</option>

                                                    <option value="07:30" <?php if ($emp->time_period_endf == "07:30") { ?>Selected <? } ?>>07:30</option>

                                                    <option value="08:00" <?php if ($emp->time_period_endf == "08:00") { ?>Selected <? } ?>>08:00</option>

                                                    <option value="08:30" <?php if ($emp->time_period_endf == "08:30") { ?>Selected <? } ?>>08:30</option>
                                                    <option value="09:00" <?php if ($emp->time_period_endf == "09:00") { ?>Selected <? } ?>>09:00</option>
                                                    <option value="09:30" <?php if ($emp->time_period_endf == "09:30") { ?>Selected <? } ?>>09:30</option>
                                                    <option value="10:00" <?php if ($emp->time_period_endf == "10:00") { ?>Selected <? } ?>>10:00</option>
                                                    <option value="10:30" <?php if ($emp->time_period_endf == "10:30") { ?>Selected <? } ?>>10:30</option>
                                                    <option value="11:00" <?php if ($emp->time_period_endf == "11:00") { ?>Selected <? } ?>>11:00</option>
                                                    <option value="11:30" <?php if ($emp->time_period_endf == "11:30") { ?>Selected <? } ?>>11:30</option>
                                                    <option value="12:00" <?php if ($emp->time_period_endf == "12:00") { ?>Selected <? } ?>>12:00</option>
                                                    <option value="12:30" <?php if ($emp->time_period_endf == "12:30") { ?>Selected <? } ?>>12:30</option>

                                                </select>
                                            </div>
                                            <div class="col-md-5">
                                                <ul class="chkboxtab" style="display: flex;flex-direction: row;list-style: none;" id="Daybox5">
                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Mon5" id="Mon5" value="1" {{$emp->Mon5 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Mon5" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Tue5" id="Tue5" value="1" {{$emp->Tue5 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Tue5" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Wed5" id="Wed5" value="1" {{$emp->Wed5 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Wed5" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Thu5" id="Thu5" value="1" {{$emp->Thu5 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Thu5" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Fri5" id="Fri5" value="1" {{$emp->Fri5 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Fri5" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Sat5" id="Sat5" value="1" {{$emp->Sat5 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Sat5" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Sun5" id="Sun5" value="1" {{$emp->Sun5 === 1 ? 'checked' : ''}} class="check">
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
                                    <div class="col-lg-8 col-md-8 ac" style="display:none;margin-left:410px;margin-top:10px;" id="Dayboxf">

                                        <div class="row appendclass">
                                            <div class="col-md-3">
                                                <!-- <input type="text" class="form-control txtOnly fsc-input " id="schedule_in_times" value="{{ $emp->time_period_starts }}" name='time_period_starts' placeholder="Time In"> -->
                                                <select name="time_period_starts" id="schedule_in_times" class=" form-control fsc-input">

                                                    <option value="01:00" <?php if ($emp->time_period_starts == "01:00") { ?>Selected <? } ?>>01:00</option>

                                                    <option value="01:30" <?php if ($emp->time_period_starts == "01:30") { ?>Selected <? } ?>>01:30</option>

                                                    <option value="02:00" <?php if ($emp->time_period_starts == "02:00") { ?>Selected <? } ?>>02:00</option>

                                                    <option value="02:30" <?php if ($emp->time_period_starts == "02:30") { ?>Selected <? } ?>>02:30</option>

                                                    <option value="03:00" <?php if ($emp->time_period_starts == "03:00") { ?>Selected <? } ?>>03:00</option>

                                                    <option value="03:30" <?php if ($emp->time_period_starts == "03:30") { ?>Selected <? } ?>>03:30</option>

                                                    <option value="04:00" <?php if ($emp->time_period_starts == "04:00") { ?>Selected <? } ?>>04:00</option>

                                                    <option value="04:30" <?php if ($emp->time_period_starts == "04:30") { ?>Selected <? } ?>>04:30</option>

                                                    <option value="05:00" <?php if ($emp->time_period_starts == "05:00") { ?>Selected <? } ?>>05:00</option>

                                                    <option value="05:30" <?php if ($emp->time_period_starts == "05:30") { ?>Selected <? } ?>>05:30</option>

                                                    <option value="06:00" <?php if ($emp->time_period_starts == "06:00") { ?>Selected <? } ?>>06:00</option>

                                                    <option value="06:30" <?php if ($emp->time_period_starts == "06:30") { ?>Selected <? } ?>>06:30</option>

                                                    <option value="07:00" <?php if ($emp->time_period_starts == "07:00") { ?>Selected <? } ?>>07:00</option>

                                                    <option value="07:30" <?php if ($emp->time_period_starts == "07:30") { ?>Selected <? } ?>>07:30</option>


                                                    <option value="08:00" <?php if ($emp->time_period_starts == "08:00") { ?>Selected <? } ?>>08:00</option>
                                                    <option value="08:30" <?php if ($emp->time_period_starts == "08:30") { ?>Selected <? } ?>>08:30</option>
                                                    <option value="09:00" <?php if ($emp->time_period_starts == "09:00") { ?>Selected <? } ?>>09:00</option>
                                                    <option value="09:30" <?php if ($emp->time_period_starts == "09:30") { ?>Selected <? } ?>>09:30</option>
                                                    <option value="10:00" <?php if ($emp->time_period_starts == "10:00") { ?>Selected <? } ?>>10:00</option>
                                                    <option value="10:30" <?php if ($emp->time_period_starts == "10:30") { ?>Selected <? } ?>>10:30</option>
                                                    <option value="11:00" <?php if ($emp->time_period_starts == "11:00") { ?>Selected <? } ?>>11:00</option>
                                                    <option value="11:30" <?php if ($emp->time_period_starts == "11:30") { ?>Selected <? } ?>>11:30</option>
                                                    <option value="12:00" <?php if ($emp->time_period_starts == "12:00") { ?>Selected <? } ?>>12:00</option>
                                                    <option value="12:30" <?php if ($emp->time_period_starts == "12:30") { ?>Selected <? } ?>>12:30</option>

                                                </select>
                                            </div>
                                            <div class="col-md-1">To</div>
                                            <div class="col-md-3">
                                                <!-- <input type="text" class="form-control txtOnly fsc-input " id="schedule_out_times" value="{{ $emp->time_period_ends }}" name='time_period_ends' placeholder="Time Out"> -->
                                                <select name="time_period_ends" id="schedule_out_times" class=" form-control fsc-input">

                                                    <option value="01:00" <?php if ($emp->time_period_ends == "01:00") { ?>Selected <? } ?>>01:00</option>

                                                    <option value="01:30" <?php if ($emp->time_period_ends == "01:30") { ?>Selected <? } ?>>01:30</option>

                                                    <option value="02:00" <?php if ($emp->time_period_ends == "02:00") { ?>Selected <? } ?>>02:00</option>

                                                    <option value="02:30" <?php if ($emp->time_period_ends == "02:30") { ?>Selected <? } ?>>02:30</option>

                                                    <option value="03:00" <?php if ($emp->time_period_ends == "03:00") { ?>Selected <? } ?>>03:00</option>

                                                    <option value="03:30" <?php if ($emp->time_period_ends == "03:30") { ?>Selected <? } ?>>03:30</option>

                                                    <option value="04:00" <?php if ($emp->time_period_ends == "04:00") { ?>Selected <? } ?>>04:00</option>

                                                    <option value="04:30" <?php if ($emp->time_period_ends == "04:30") { ?>Selected <? } ?>>04:30</option>

                                                    <option value="05:00" <?php if ($emp->time_period_ends == "05:00") { ?>Selected <? } ?>>05:00</option>

                                                    <option value="05:30" <?php if ($emp->time_period_ends == "05:30") { ?>Selected <? } ?>>05:30</option>

                                                    <option value="06:00" <?php if ($emp->time_period_ends == "06:00") { ?>Selected <? } ?>>06:00</option>

                                                    <option value="06:30" <?php if ($emp->time_period_ends == "06:30") { ?>Selected <? } ?>>06:30</option>

                                                    <option value="07:00" <?php if ($emp->time_period_ends == "07:00") { ?>Selected <? } ?>>07:00</option>

                                                    <option value="07:30" <?php if ($emp->time_period_ends == "07:30") { ?>Selected <? } ?>>07:30</option>

                                                    <option value="08:00" <?php if ($emp->time_period_ends == "08:00") { ?>Selected <? } ?>>08:00</option>

                                                    <option value="08:30" <?php if ($emp->time_period_ends == "08:30") { ?>Selected <? } ?>>08:30</option>
                                                    <option value="09:00" <?php if ($emp->time_period_ends == "09:00") { ?>Selected <? } ?>>09:00</option>
                                                    <option value="09:30" <?php if ($emp->time_period_ends == "09:30") { ?>Selected <? } ?>>09:30</option>
                                                    <option value="10:00" <?php if ($emp->time_period_ends == "10:00") { ?>Selected <? } ?>>10:00</option>
                                                    <option value="10:30" <?php if ($emp->time_period_ends == "10:30") { ?>Selected <? } ?>>10:30</option>
                                                    <option value="11:00" <?php if ($emp->time_period_ends == "11:00") { ?>Selected <? } ?>>11:00</option>
                                                    <option value="11:30" <?php if ($emp->time_period_ends == "11:30") { ?>Selected <? } ?>>11:30</option>
                                                    <option value="12:00" <?php if ($emp->time_period_ends == "12:00") { ?>Selected <? } ?>>12:00</option>
                                                    <option value="12:30" <?php if ($emp->time_period_ends == "12:30") { ?>Selected <? } ?>>12:30</option>

                                                </select>
                                            </div>
                                            <div class="col-md-5">
                                                <ul class="chkboxtab" style="display: flex;flex-direction: row;list-style: none;" id="Daybox2">
                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Mon6" id="Mon6" value="1" {{$emp->Mon6 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Mon6" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Tue6" id="Tue6" value="1" {{$emp->Tue6 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Tue6" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Wed6" id="Wed6" value="1" {{$emp->Wed6 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Wed6" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Thu6" id="Thu6" value="1" {{$emp->Thu6 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Thu6" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Fri6" id="Fri6" value="1" {{$emp->Fri6 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Fri6" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Sat6" id="Sat6" value="1" {{$emp->Sat6 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Sat6" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Sun6" id="Sun6" value="1" {{$emp->Sun6 === 1 ? 'checked' : ''}} class="check">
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
                                    <div class="col-lg-8 col-md-8 ac" style="display:none;margin-left:410px;margin-top:10px;" id="Dayboxs">

                                        <div class="row appendclass">
                                            <div class="col-md-3">
                                                <!-- <input type="text" class="form-control txtOnly fsc-input" id="schedule_in_timesu" value="{{ $emp->time_period_startsu }}" name='time_period_startsu' placeholder="Time In"> -->
                                                <select name="time_period_startsu" id="schedule_in_timesu" class=" form-control fsc-input">

                                                    <option value="01:00" <?php if ($emp->time_period_startsu == "01:00") { ?>Selected <? } ?>>01:00</option>

                                                    <option value="01:30" <?php if ($emp->time_period_startsu == "01:30") { ?>Selected <? } ?>>01:30</option>

                                                    <option value="02:00" <?php if ($emp->time_period_startsu == "02:00") { ?>Selected <? } ?>>02:00</option>

                                                    <option value="02:30" <?php if ($emp->time_period_startsu == "02:30") { ?>Selected <? } ?>>02:30</option>

                                                    <option value="03:00" <?php if ($emp->time_period_startsu == "03:00") { ?>Selected <? } ?>>03:00</option>

                                                    <option value="03:30" <?php if ($emp->time_period_startsu == "03:30") { ?>Selected <? } ?>>03:30</option>

                                                    <option value="04:00" <?php if ($emp->time_period_startsu == "04:00") { ?>Selected <? } ?>>04:00</option>

                                                    <option value="04:30" <?php if ($emp->time_period_startsu == "04:30") { ?>Selected <? } ?>>04:30</option>

                                                    <option value="05:00" <?php if ($emp->time_period_startsu == "05:00") { ?>Selected <? } ?>>05:00</option>

                                                    <option value="05:30" <?php if ($emp->time_period_startsu == "05:30") { ?>Selected <? } ?>>05:30</option>

                                                    <option value="06:00" <?php if ($emp->time_period_startsu == "06:00") { ?>Selected <? } ?>>06:00</option>

                                                    <option value="06:30" <?php if ($emp->time_period_startsu == "06:30") { ?>Selected <? } ?>>06:30</option>

                                                    <option value="07:00" <?php if ($emp->time_period_startsu == "07:00") { ?>Selected <? } ?>>07:00</option>

                                                    <option value="07:30" <?php if ($emp->time_period_startsu == "07:30") { ?>Selected <? } ?>>07:30</option>


                                                    <option value="08:00" <?php if ($emp->time_period_startsu == "08:00") { ?>Selected <? } ?>>08:00</option>
                                                    <option value="08:30" <?php if ($emp->time_period_startsu == "08:30") { ?>Selected <? } ?>>08:30</option>
                                                    <option value="09:00" <?php if ($emp->time_period_startsu == "09:00") { ?>Selected <? } ?>>09:00</option>
                                                    <option value="09:30" <?php if ($emp->time_period_startsu == "09:30") { ?>Selected <? } ?>>09:30</option>
                                                    <option value="10:00" <?php if ($emp->time_period_startsu == "10:00") { ?>Selected <? } ?>>10:00</option>
                                                    <option value="10:30" <?php if ($emp->time_period_startsu == "10:30") { ?>Selected <? } ?>>10:30</option>
                                                    <option value="11:00" <?php if ($emp->time_period_startsu == "11:00") { ?>Selected <? } ?>>11:00</option>
                                                    <option value="11:30" <?php if ($emp->time_period_startsu == "11:30") { ?>Selected <? } ?>>11:30</option>
                                                    <option value="12:00" <?php if ($emp->time_period_startsu == "12:00") { ?>Selected <? } ?>>12:00</option>
                                                    <option value="12:30" <?php if ($emp->time_period_startsu == "12:30") { ?>Selected <? } ?>>12:30</option>

                                                </select>
                                            </div>
                                            <div class="col-md-1">To</div>
                                            <div class="col-md-3">
                                                <!-- <input type="text" class="form-control txtOnly fsc-input" id="schedule_out_times" value="{{ $emp->time_period_endsu }}" name='time_period_endsu' placeholder="Time Out"> -->
                                                <select name="time_period_endsu" id="schedule_out_times" class=" form-control fsc-input">

                                                    <option value="01:00" <?php if ($emp->time_period_endsu == "01:00") { ?>Selected <? } ?>>01:00</option>

                                                    <option value="01:30" <?php if ($emp->time_period_endsu == "01:30") { ?>Selected <? } ?>>01:30</option>

                                                    <option value="02:00" <?php if ($emp->time_period_endsu == "02:00") { ?>Selected <? } ?>>02:00</option>

                                                    <option value="02:30" <?php if ($emp->time_period_endsu == "02:30") { ?>Selected <? } ?>>02:30</option>

                                                    <option value="03:00" <?php if ($emp->time_period_endsu == "03:00") { ?>Selected <? } ?>>03:00</option>

                                                    <option value="03:30" <?php if ($emp->time_period_endsu == "03:30") { ?>Selected <? } ?>>03:30</option>

                                                    <option value="04:00" <?php if ($emp->time_period_endsu == "04:00") { ?>Selected <? } ?>>04:00</option>

                                                    <option value="04:30" <?php if ($emp->time_period_endsu == "04:30") { ?>Selected <? } ?>>04:30</option>

                                                    <option value="05:00" <?php if ($emp->time_period_endsu == "05:00") { ?>Selected <? } ?>>05:00</option>

                                                    <option value="05:30" <?php if ($emp->time_period_endsu == "05:30") { ?>Selected <? } ?>>05:30</option>

                                                    <option value="06:00" <?php if ($emp->time_period_endsu == "06:00") { ?>Selected <? } ?>>06:00</option>

                                                    <option value="06:30" <?php if ($emp->time_period_endsu == "06:30") { ?>Selected <? } ?>>06:30</option>

                                                    <option value="07:00" <?php if ($emp->time_period_endsu == "07:00") { ?>Selected <? } ?>>07:00</option>

                                                    <option value="07:30" <?php if ($emp->time_period_endsu == "07:30") { ?>Selected <? } ?>>07:30</option>

                                                    <option value="08:00" <?php if ($emp->time_period_endsu == "08:00") { ?>Selected <? } ?>>08:00</option>

                                                    <option value="08:30" <?php if ($emp->time_period_endsu == "08:30") { ?>Selected <? } ?>>08:30</option>
                                                    <option value="09:00" <?php if ($emp->time_period_endsu == "09:00") { ?>Selected <? } ?>>09:00</option>
                                                    <option value="09:30" <?php if ($emp->time_period_endsu == "09:30") { ?>Selected <? } ?>>09:30</option>
                                                    <option value="10:00" <?php if ($emp->time_period_endsu == "10:00") { ?>Selected <? } ?>>10:00</option>
                                                    <option value="10:30" <?php if ($emp->time_period_endsu == "10:30") { ?>Selected <? } ?>>10:30</option>
                                                    <option value="11:00" <?php if ($emp->time_period_endsu == "11:00") { ?>Selected <? } ?>>11:00</option>
                                                    <option value="11:30" <?php if ($emp->time_period_endsu == "11:30") { ?>Selected <? } ?>>11:30</option>
                                                    <option value="12:00" <?php if ($emp->time_period_endsu == "12:00") { ?>Selected <? } ?>>12:00</option>
                                                    <option value="12:30" <?php if ($emp->time_period_endsu == "12:30") { ?>Selected <? } ?>>12:30</option>

                                                </select>
                                            </div>
                                            <div class="col-md-5">
                                                <ul class="chkboxtab" style="display: flex;flex-direction: row;list-style: none;" id="Daybox2">
                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Mon7" id="Mon7" value="1" {{$emp->Mon7 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Mon7" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Tue7" id="Tue7" value="1" {{$emp->Tue7 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Tue7" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Wed7" id="Wed7" value="1" {{$emp->Wed7 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Wed7" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Thu7" id="Thu7" value="1" {{$emp->Thu7 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Thu7" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Fri7" id="Fri7" value="1" {{$emp->Fri7 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Fri7" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Sat7" id="Sat7" value="1" {{$emp->Sat7 === 1 ? 'checked' : ''}} class="check">
                                                        <label for="Sat7" class="chklabel" style="margin-top:-23px;margin-left:29px;" name="checklbl"></label>
                                                    </li>

                                                    <li style="padding-right: 10px;">
                                                        <input type="checkbox" name="Sun7" id="Sun7" value="1" {{$emp->Sun7 === 1 ? 'checked' : ''}} class="check">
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
                                        <!-- <div class="row" style="margin-top: 10px;">

                                                <div class="col-md-3"><label
                                                         class="perttl pull-right left_991">Work day :</label>
                                                    </div>

                                                                <div class="col-md-9">



                                                                    <ul class="chkboxtab" style="display: flex;flex-direction: row;list-style: none;">

                                                                        <li style="padding-right: 10px;">

                                                                            <input type="checkbox" name="Monday" id="Monday" value="1" {{$emp->Monday === 1 ? 'checked' : ''}} class="check">

                                                                            <label for="Monday" class="chklabel">Monday</label>



                                                                        </li>
                                                                        <li style="padding-right: 10px;">



                                                                            <input type="checkbox" name="Tuesday" id="Tuesday" {{$emp->tuesday === 1 ? 'checked' : ''}} value="1" class="check">

                                                                            <label for="Tuesday" class="chklabel">Tuesday</label>



                                                                        </li>
                                                                        <li style="padding-right: 10px;">



                                                                            <input type="checkbox" name="Wednesday" id="Wednesday" {{$emp->wednesday === 1 ? 'checked' : ''}} value="1" class="check">

                                                                            <label for="Wednesday" class="chklabel">Wednesday</label>



                                                                        </li>
                                                                        <li style="padding-right: 10px;">



                                                                            <input type="checkbox" name="Thursday" id="Thursday" value="1" {{$emp->thursday === 1 ? 'checked' : ''}} class="check">

                                                                            <label for="Thursday" class="chklabel">Thursday</label>



                                                                        </li>
                                                                        <li style="padding-right: 10px;">



                                                                            <input type="checkbox" name="Friday" id="Friday" {{$emp->friday === 1 ? 'checked' : ''}} value="1" class="check">

                                                                            <label for="Friday" class="chklabel">Friday</label>



                                                                        </li>
                                                                        <li style="padding-right: 10px;">



                                                                            <input type="checkbox" name="Saturday" id="Saturday" {{$emp->saturday === 1 ? 'checked' : ''}} value="1" class="check">

                                                                            <label for="Saturday" class="chklabel">Saturday</label>



                                                                        </li>
                                                                        <li style="padding-right: 10px;">



                                                                            <input type="checkbox" name="Sunday" id="Sunday" {{$emp->sunday === 1 ? 'checked' : ''}} value="1" class="check">

                                                                            <label for="Sunday" class="chklabel">Sunday</label>



                                                                        </li>



                                                                    </ul>



                                                                </div>



                                                </div> -->
                                    </div>
                                    @endif
                                    <div class="row">
                                        <div class="form-tab-title">
                                            <h4>EE Responsibility</h4>
                                        </div>

                                        <div class="form-group row" id="" style="margin-top: 10px;">
                                            <label class="control-label col-md-3" style="margin-top: 10px;">Service : </label>
                                            <div class="col-lg-6 col-md-8 ac" style="margin-top: 10px;">
                                                <div class="row">
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                                                        <?php $str1 = $emp->emp_service1;

                                                        $splittedstring1 = explode(',', $str1); ?>
                                                        <select name="emp_service1[]" id="emp_service1" multiple="multiple" class=" form-control fsc-input empservice1">



                                                            <option value=''>---Select Service---

                                                            </option>



                                                            @foreach ($service1 as $cate)

                                                            <option value='{{ $cate->id }}' @foreach ($splittedstring1 as $key=> $value) @if ($value == $cate->id) selected @endif @endforeach>

                                                                {{ $cate->typeofservice }}
                                                            </option>

                                                            @endforeach



                                                        </select>



                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row" id="">

                                            <label class="control-label col-md-3">Taxation Service : </label>
                                            <div class="col-lg-6 col-md-8 ac">
                                                <div class="row">
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                                                        <?php $str1s = $emp->emp_service2;

                                                        $splittedstring1s = explode(',', $str1s); ?>



                                                        <select name="emp_service2[]" id="emp_service_2" multiple="multiple" class=" form-control fsc-input empservice1">



                                                            <option value=''>---Select Service---

                                                            </option>



                                                            @foreach ($service2 as $cate)

                                                            <option value='{{ $cate->id }}' @foreach ($splittedstring1s as $key=> $value) @if ($value == $cate->id) selected @endif @endforeach>

                                                                {{ $cate->title }}
                                                            </option>

                                                            @endforeach



                                                        </select>



                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-tab-title">
                                            <h4>Checking (Supervisor)</h4>
                                        </div>
                                        <div class="form-group row" id="business_catagory_name_2">
                                            <label class="control-label col-md-3" style="margin-top: 10px;">Service : </label>
                                            <div class="col-lg-6 col-md-8 ac" style="margin-top: 10px;">
                                                <div class="row">
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">



                                                        <?php $accstr1 = $emp->acc_service_1;

                                                        $accsplittedstring1 = explode(',', $accstr1); ?>



                                                        <select name="acc_service_1[]" id="acc_service_1" multiple="multiple" class="  form-control fsc-input empservice1">



                                                            <option value=''>---Select Service---

                                                            </option>



                                                            @foreach ($accservice1 as $cate)

                                                            <option value='{{ $cate->id }}' @foreach ($accsplittedstring1 as $key=> $value) @if ($value == $cate->id) selected @endif @endforeach>

                                                                {{ $cate->typeofservice }}
                                                            </option>

                                                            @endforeach



                                                        </select>



                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row" id="business_catagory_name_2">
                                            <label class="control-label col-md-3">Taxation Service : </label>
                                            <div class="col-lg-6 col-md-8 ac">
                                                <div class="row">
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">



                                                        <?php $accserstr1 = $emp->acc_service_2;

                                                        $accsersplittedstring1 = explode(',', $accserstr1); ?>



                                                        <select name="acc_service_2[]" id="acc_service_2" multiple="multiple" class="  form-control fsc-input empservice1">



                                                            <option value=''>---Select Service---

                                                            </option>



                                                            @foreach ($accservice2 as $cate)

                                                            <option value='{{ $cate->id }}' @foreach ($accsersplittedstring1 as $key=> $value) @if ($value == $cate->id) selected @endif @endforeach>

                                                                {{ $cate->title }}
                                                            </option>

                                                            @endforeach



                                                        </select>



                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <script type="text/javascript">
                                            $(document).ready(function() {
                                                $('#emp_service1').select2({
                                                    placeholder: 'Select'
                                                });
                                                //  $('#emp_service1').on("removed", function(e) {
                                                //      accountremoveid=e.val;
                                                //      empid=$('#changeassignid').val();
                                                //      employee_id=$('#changeassignempid').val();
                                                //      $.get('https://www.financialservicecenter.net/getaccountassignservices?empid='+empid+'&employee_id='+employee_id+'&accountserviceid='+accountremoveid, function(data)
                                                //      { 
                                                //          if(data==0)
                                                //          {
                                                //          }
                                                //          else
                                                //          {
                                                //              serviceid=$('#emp_service1').val();
                                                // //alert(serviceid);
                                                // empid=$('#changeassignid').val();
                                                // employee_id=$('#changeassignempid').val();
                                                // $('.accemp_id').val(empid);
                                                // $('.accemployee_id').val(employee_id);
                                                // $('.bindoptionaccservicewise').append(data.optionvalue);
                                                // $('.bindaccservicename').html(data.accountservice);
                                                // $('.bindaccountserviceid').val(data.accountid);
                                                // $('.changeaccountid').val(serviceid);
                                                // $('#changeassignaccountserviceModal').modal('show');  
                                                // }
                                                // });
                                                //  });
                                                $('#emp_service_2').select2({
                                                    placeholder: 'Select'
                                                });
                                                //  $('#emp_service_2').on("removed", function(e) {
                                                // // alert(e.val);
                                                // taxationremoveid=e.val;
                                                // empid=$('#changeassignid').val();
                                                // employee_id=$('#changeassignempid').val();
                                                // $.get('https://www.financialservicecenter.net/gettaxationassignservices?empid='+empid+'&employee_id='+employee_id+'&taxationserviceid='+taxationremoveid, function(data)
                                                // { 
                                                // if(data==0)
                                                // {
                                                // }
                                                // else
                                                // {
                                                // serviceid=$('#emp_service_2').val();
                                                // //alert(serviceid);
                                                // empid=$('#changeassignid').val();
                                                // employee_id=$('#changeassignempid').val();
                                                // $('.taxemp_id').val(empid);
                                                // $('.taxemployee_id').val(employee_id);
                                                // $('.bindoptionservicewise').append(data.optionvalue);
                                                // $('.bindtaxservicename').html(data.taxationservice);
                                                // $('.bindtaxationserviceid').val(data.taxationid);
                                                // $('.changetaxationid').val(serviceid);
                                                // $('#changeassigntaxationserviceModal').modal('show');  
                                                // }
                                                // });
                                                // });
                                                $('#acc_service_1').select2({
                                                    placeholder: 'Select'
                                                });
                                                // $('#acc_service_1').on("removed", function(e) {
                                                //  // alert(e.val);
                                                // });
                                                $('#acc_service_2').select2({
                                                    placeholder: 'Select'
                                                });
                                                // $('#acc_service_2').on("removed", function(e) {
                                                //  // alert(e.val);
                                                // });
                                            });
                                        </script>

                                        <div class="form-tab-title">
                                            <h4>Work Responsibility</h4>
                                        </div>
                                        <div class="responsibility">
                                            <div class="form-group row">
                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                    <div id="example_wrapper" class="dataTables_wrapper form-inline dt-bootstrap no-footer">
                                                        <!-- <div class="dt-buttons"> <button class="dt-button buttons-copy buttons-html5" tabindex="0" aria-controls="example"><span>Copy</span></button>
                                                            <button class="dt-button buttons-excel buttons-html5" tabindex="0" aria-controls="example"><span>Excel</span></button>
                                                            <button class="dt-button buttons-csv buttons-html5" tabindex="0" aria-controls="example"><span>CSV</span></button>
                                                            <button class="dt-button buttons-pdf buttons-html5" tabindex="0" aria-controls="example"><span>PDF</span></button>
                                                            <button class="dt-button buttons-print" tabindex="0" aria-controls="example"><span>Print</span></button>
                                                        </div> -->
                                                        <div id="example_filter" class="dataTables_filter"><label style="
    margin-top: 5px;
">Search:<input type="search" class="form-control input-sm" placeholder="" aria-controls="example"></label>
                                                        </div>
                                                        <div class="table-responsive ">
                                                            <table id="example" class="table table-striped table-bordered customers dataTable no-footer" style="width: 100%;" role="grid" aria-describedby="example_info">
                                                                <thead>
                                                                    <tr role="row">
                                                                        <th style="text-align: center; width: 27px;" class="sorting_asc" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-sort="ascending" aria-label="No: activate to sort column descending">
                                                                            No</th>
                                                                        <th style="text-align: center; width: 95px;" class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label="Creation Date: activate to sort column ascending">
                                                                            Creation Date</th>
                                                                        <th style="text-align: center; width: 84px;" class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label="Type: activate to sort column ascending">
                                                                            Type</th>
                                                                        <th style="text-align: center; width: 74px;" class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label="Whom: activate to sort column ascending">
                                                                            Whom</th>
                                                                        <th style="text-align: center; width: 261px;" class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label="Subject / Title: activate to sort column ascending">
                                                                            Subject / Title</th>
                                                                        <th style="text-align: center; width: 136px;" class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label="Responsibility  Employee / User: activate to sort column ascending">
                                                                            Responsibility <br> Employee / User</th>
                                                                        <th style="text-align: center; width: 64px;" class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label="Period: activate to sort column ascending">
                                                                            Period</th>
                                                                        <th style="text-align: center; width: 64px;" class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label="Check / Uncheck: activate to sort column ascending">
                                                                            Check / Uncheck</th>
                                                                        <th style="text-align: center; width: 95px;" class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label="Check Date: activate to sort column ascending">
                                                                            Check Date</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr class="odd">
                                                                        <td valign="top" colspan="9" class="dataTables_empty">No data available in
                                                                            table</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>

                                                        <!-- <div class="dataTables_length" id="example_length">
                                                            <label>Show <select name="example_length" aria-controls="example" class="form-control input-sm">
                                                                    <option value="10">10</option>
                                                                    <option value="25">25</option>
                                                                    <option value="50">50</option>
                                                                    <option value="100">100</option>
                                                                </select> entries</label>
                                                        </div>
                                                        <div class="end-table">
                                                            <div class="dataTables_info" id="example_info" role="status" aria-live="polite">Showing 0 to 0 of 0
                                                                entries</div>
                                                            <div class="dataTables_paginate paging_simple_numbers" id="example_paginate">
                                                                <ul class="pagination">
                                                                    <li class="paginate_button previous disabled" id="example_previous"><a href="#" aria-controls="example" data-dt-idx="0" tabindex="0">Previous</a></li>
                                                                    <li class="paginate_button next disabled" id="example_next"><a href="#" aria-controls="example" data-dt-idx="1" tabindex="0">Next</a></li>
                                                                </ul>
                                                            </div>
                                                        </div> -->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>




















                                <div class="form-tab-title">
                                    <h4>Work Responsibility</h4>
                                </div>
                                <div class="responsibility">
                                    <div class="form-group">
                                        <div class="col-md-12" style="padding: 0;">
                                            <table id="example" class="table table-striped table-bordered customers" style="width:100%;margin-top: 15px;">
                                                <thead class="table-thead">
                                                    <tr>
                                                        <th>No.</th>
                                                        <th style="width:80%;">Responsibility</th>
                                                        <th style="width:20%;">Checked</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($rules as $rule)
                                                    @if ($rule->type == 'Resposibilty')
                                                    <tr>
                                                        <td>{{ $loop->index + 1 }}</td>
                                                        <td>{!! $rule->rules !!}</td>
                                                        <td>
                                                            @if ($rule->status == '2')
                                                            checked
                                                            @else
                                                            Uncheck
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    @endif
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">

                                    <div class="btn-box">
                                        <ul>
                                            <li><input class="btn_new_save " id="primary1" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li>
                                            <li><a class="btn_new_cancel" href="{{ url('/broker-agent/agentemployee') }}" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Cancel</a></li>
                                        </ul>
                                    </div>

                                </div>

                                <!-- <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="col-12" style="display:flex; justify-content: center;">
                                        <button type="submit" class="btn primary1 btn-primary1 btn_new_save" id="primary1" style="width:78px !important; padding:0px !important; height:26px !important">Save</button>
                                        <a href="{{ url('/broker-agent/agentemployee') }}" class="btn btn-danger btn_new_cancel" style=" margin:0 !important; margin-left: 20px !important; width:78px !important; padding:0px !important; height:26px !important"> Cancel </a>
                                    </div>
                                </div> -->
                            </form>
                        </div>
                        <div class="tab-pane {{$active8}}" id="8">
                            <form method="post" class="" id="adminform" action="{{ route('agentemployee.update', $emp->id) }}" enctype="multipart/form-data">
                                {{ csrf_field() }} {{ method_field('PATCH') }}
                                <input type="hidden" name="tabtoredirect" value="8">
                                <div class="form-tab-title">
                                    <h4>Employee Rules</h4>
                                </div>
                                <div class="responsibility-8">
                                    <div id="responsibility">
                                        <ul>
                                            @foreach ($rules as $rule)
                                            @if ($rule->type == 'Rules')
                                            <li><b>{{ $rule->title }} : </b><br>{!! $rule->rules !!}</li>
                                            @endif
                                            @endforeach
                                            <li>
                                                <label for="terms" style="float:left"> <input @if ($rule->status == '2') checked @else @endif
                                                    type="checkbox" id="terms" name="terms"
                                                    value="terms" disabled>
                                                    I read an acknowledge the rules of Businesssolutionteam and I will
                                                    follow as per company's rule.</label>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="clear clearfix"></div>



                                <div class="responsibility-8">



                                    <div class="responsibility">



                                        <div class="form-group">



                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">



                                                <table id="example1" class="table table-striped table-bordered customers" style="width:100%">



                                                    <thead>



                                                        <tr>



                                                            <th style="text-align:center;width:25px !important">

                                                                No</th>



                                                            <th style="text-align:center;width:90px !important">

                                                                Creation Date</th>



                                                            <th style="text-align:center;width:250px !important">

                                                                Types of Rules</th>



                                                            <th style="text-align:center;width:60px">

                                                                Check / Uncheck</th>



                                                            <th style="text-align:center;width:90px !important">

                                                                Check Date</th>



                                                        </tr>



                                                    </thead>



                                                    <tbody>



                                                        @foreach ($rules as $sli)

                                                        <?php if ($sli->employee_id == '' || $sli->employee_id == $emp->id) {



                                                            $rulesstatus = $sli->status;



                                                            $rulesdate = $sli->rulesdate;



                                                            if ($sli->usertype == 'All') {



                                                                $allstatus = DB::table('rules_employee_details')->where('rules_id', '=', $sli->id)->where('emp_usr_id', '=', $emp->id)->first();



                                                                if (!empty($allstatus)) {



                                                                    $rulesstatus = $allstatus->checkstatus;



                                                                    $rulesdate = $allstatus->checkdate;
                                                                }
                                                            }



                                                        ?>



                                                            <tr>



                                                                <td style="text-align:center;">

                                                                    {{ $loop->index + 1 }}
                                                                </td>



                                                                <td style="text-align:center;">

                                                                    {!! $sli->date !!}</td>



                                                                <td>{!! $sli->title !!}</td>



                                                                <td style="text-align:center;">



                                                                    <center>

                                                                        @if ($rulesstatus == '2')

                                                                        <img src="{{ s3_public_url('img/green.jpg') }}" alt="" width="25">

                                                                        @else

                                                                        <img src="{{ s3_public_url('img/red.jpg') }}" alt="" width="25">

                                                                        @endif

                                                                    </center>



                                                                </td>



                                                                <td style="text-align:center;">

                                                                    {{ $rulesdate }}
                                                                </td>



                                                            </tr>



                                                        <?php } ?>

                                                        @endforeach



                                                    </tbody>



                                                </table>



                                            </div>



                                        </div>



                                    </div>



                                </div>
                                <div class="modal-footer">

                                    <div class="btn-box">
                                        <ul>
                                            <li><input class="btn_new_save " id="primary1" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li>
                                            <li><a class="btn_new_cancel" href='{{ url('/broker-agent/agentemployee') }}' style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Cancel</a></li>
                                        </ul>
                                    </div>

                                </div>
                                <!-- <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="col-md-7 col-md-offset-4" style="margin-left: 36.5%;display:flex;">
                                        <button type="submit" class="btn primary1 btn-primary1 btn_new_save" id="primary1" style="width:78px !important; padding:0px !important; height:26px !important">Save</button>
                                        <a href='{{ url('/broker-agent/agentemployee') }}' class="btn btn-danger btn_new_cancel" style="width:78px !important; height:26px !important; padding:0px !important"> Cancel </a>
                                    </div>
                                </div> -->
                            </form>
                        </div>

                        <div class="tab-pane {{$active9}}" id="9">
                            <div class="form-tab-title">
                                <h4>History</h4>
                            </div>
                            <div class="responsibility-8">
                                <div id="responsibility">
                                    <h1>History</h1>
                                </div>
                            </div>

                        </div>

                        <div class="tab-pane {{$active10}}" id="10">

                            <div class="responsibility-8">
                                <div id="responsibility">
                                    <div class="tabbable-custom nav-justified">
                                        <!-- Start Tab -->
                                        <?php
                                        $conversation_tab = 'active';
                                            $notes_tab = '';
                                            $appointment_tab = '';
                                            $training_tab = '';

                                            $active = request('active');

                                            if ($active == 2) {
                                                $conversation_tab = '';
                                                $notes_tab = 'active';
                                            } elseif ($active == 3) {
                                                $conversation_tab = '';
                                                $appointment_tab = 'active';
                                            } elseif ($active == 4) {
                                                $conversation_tab = '';
                                                $training_tab = 'active';
                                            }
                                        ?>
                                        <ul class="nav nav-tabs nav-tabs1 nav-justified otherTab" style="padding-bottom: 5px !important;">
                                            <li class="{{$conversation_tab}}"> <a href="#conversation" data-toggle="tab" class="tab_click tab_border_bottom" aria-expanded="true">
                                                    Conversation </a> </li>
                                            
                                            <li class="{{$notes_tab}}"> <a href="#note1" data-toggle="tab" class="tab_click tab_border_bottom" aria-expanded="true">
                                                    Note </a> </li>

                                            <li class="{{$appointment_tab}}"> <a href="#appointment" data-toggle="tab" class="tab_click tab_border_bottom" aria-expanded="true">
                                                    Appointment </a> </li>

                                            <li class="{{$training_tab}}"> <a href="#training" data-toggle="tab" class="tab_click tab_border_bottom" aria-expanded="true">
                                                    Training </a> </li>
                                            <!--<li> <a href="#per_note" data-toggle="tab" class="tab_click"> Permenant Note </a> </li>-->
                                            <!--<li> <a href="#holiday" data-toggle="tab" class="tab_click" aria-expanded="true"> Benefits</a> </li>-->
                                        </ul>

                                        <!-- End Tab -->
                                        <div class="tab-content">
                                            <!-- Start Company Info Tab -->
                                            <div class="tab-pane {{$conversation_tab}}  conversation-box" id="conversation" >
                                                <!-- <div class="form-tab-title" style="margin-bottom: 5px !important;position: relative;">
                                                    <h4>Conversations</h4>
                                                </div> -->

                                                <div class="add-btn" style="padding-right: 15px;">
                                                    <a class="btn btn-primary add-button" href="javascript:void(0)" style="" data-toggle="modal" data-target="#myModalcustomershseetAdd">Add Conversation</a>
                                                </div>
                                                <!-- <a class="btn btn-primary" href="javascript:void(0)" data-toggle="modal" data-target="#myModalcustomershseetAdd">Add Converasation</a> -->

                                                <div class="col-md-12 col-sm-12 col-xs-12 text-right">
                                                    <div class="clear"></div>
                                                    <div class="table-responsive">
                                                        <table class="table table-hover table-bordered dataTable no-footer text-left" id="coversationsheettable">
                                                            <thead class="table-thead">
                                                                <tr>
                                                                    <th width="4%">No.</th>
                                                                    <th width="25%">Date - Day - Time</th>
                                                                    <th width="36%">Subject</th>
                                                                    <th width="17%">Detail</th>
                                                                    <th width="10%" class="noExport">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($conversations->where('employeeuserid',$emp->id) as $key => $conv)
                                                                <tr>
                                                                    <td style="text-align:center;">
                                                                        {{ ++$key }}
                                                                    </td>
                                                                    <td>
                                                                        {{ date('m/d/Y',strtotime($conv->creattiondate)) }} -
                                                                        {{ $conv->day }} - {{ $conv->time }}
                                                                    <td>
                                                                        {{ $conv->condescription }}
                                                                    </td>
                                                                    <td>
                                                                        {{ $conv->connotes }}
                                                                    </td>
                                                                    <td class="action" style="text-align:center;vertical-align:middle;">
                                                                        <span>
                                                                            <a class="btn-action btn-view-" class="getempuserConv" href="javascript:void(0)" onclick="getConvrsationsheet({{ $conv->id }});" data-id="{{ $conv->id }}"><i class="fa fa-edit"></i></a>
                                                                            <a class="btn-action btn-" href="javascript:void(0)" onclick="getConvrsationsheetData({{ $conv->id }});" data-id="{{ $conv->id }}"><i class="fa fa-trash"></i></a>
                                                                        </span>
                                                                    </td>

                                                                </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane {{$appointment_tab}}" id="appointment">
                                                <!-- <div class="form-tab-title" style="margin-bottom: 5px !important;position: relative;">
                                                    <h4>Appointment</h4>

                                                </div> -->

                                                <div class="col-md-12 col-sm-12 col-xs-12 text-right">
                                                    <div class="clear"></div>
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered" id="appointmenttable">
                                                            <thead>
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
                                                                <?php
                                                                $appoinment = DB::table('appointment')->where('appointment_by','employee')->get();

                                                                ?>
                                                                <?php if (count($appoinment) > 0) { ?>
                                                                    <?php
                                                                    $j = 1;


                                                                    foreach ($appoinment as $row) {

                                                                    ?>
                                                                        <tr>
                                                                            <td class="text-center"><?= $j ?></td>
                                                                            <td class="text-center">{{ $row->priority }}</td>
                                                                            <td class="text-center">{{ date('m/d/Y',strtotime($row->startdate ))}} -

                                                                                <br /> {{ date('m/d/Y',strtotime($row->enddate ))}}
                                                                            </td>
                                                                            <td class="text-center">{{ $row->starttime }} /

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

                                            <div class="tab-pane {{$notes_tab}}" id="note1">
                                                <div class="col-md-12 col-sm-12 col-xs-12">
                                                    <!-- <div class="Branch" style="text-align:left; padding-left:15px; position: relative;">
                                                        <h1 class="text-center">Notes </h1>
                                                        <a class="btn btn-primary" href="#" style="min-width:30px !important;float: right;padding: 5px 10px !important; position: absolute; top:0px !important; right:-31% !important" id="permenant_note_add">Add Note</a>
                                                    </div> -->
                                                    <div class="add-btn">
                                                        <a class="btn btn-primary" href="#" style="" id="permenant_note_add">Add Note</a>
                                                    </div>
                                                </div>
                                                <div class="col-md-12 col-sm-12 col-xs-12 text-right">
                                                    <div class="clear"></div>
                                                    <div class="table-responsive">
                                                        <table class="table table-hover table-bordered dataTable no-footer text-left" id="notetable">
                                                            <thead class="table-thead">
                                                                <tr>
                                                                    <th width="4%">No</th>
                                                                    <th width="13%">Type of Note
                                                                    </th>
                                                                    <th width="10%">Related To</th>
                                                                    <th width="17%">Details</th>
                                                                    <th width="10%">Date - Day - Time</th>
                                                                    <th width="17%">Created By</th>
                                                                    <th width="5%" class="noExport">
                                                                        Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($notes->where('noteemployeeuserid',$emp->id) as $keyNote => $note)
                                                                <tr>
                                                                    <td style="text-align:center;">
                                                                        {{ ++$keyNote }}
                                                                    </td>
                                                                    <td style="text-align:center;">
                                                                        {{ date('m/d/Y',strtotime($note->creattiondate)) }} -
                                                                        {{ $note->noteday }} -
                                                                        {{ $note->notetime }}
                                                                    </td>
                                                                    <td>
                                                                        {{ $note->notesrelatedcat }}
                                                                    </td>
                                                                    <td>
                                                                        {{ $note->notes }}
                                                                    </td>
                                                                    <td>
                                                                        {{ $note->notesrelatedcat }}
                                                                    </td>
                                                                    <td>
                                                                        {{ date('m/d/Y',strtotime($note->created_at ))}}
                                                                    </td>
                                                                    <td class="action" style="text-align:center;vertical-align:middle;">
                                                                        <span>
                                                                            <a class="btn-action btn-view-edit" class="getempuserConv" href="javascript:void(0)" style="background:white;" onclick="getNotesheet({{ $note->id }})" data-id="{{ $note->id }}"><i class="fa fa-edit"></i></a>
                                                                            <a class="btn-action btn-delete" href="javascript:void(0)" style="background:white;" onclick="getDeleteNoteData({{ $note->id }});" data-id="{{ $note->id }}"><i class="fa fa-trash"></i></a>
                                                                        </span>
                                                                    </td>
                                                                </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <!-- <div class="tabbable-custom nav-justified"> -->
                                                <!-- Start Tab -->
                                                <!-- <ul class="nav nav-tabs " role="tablist">
                                                                <li class="active"> <a href="#temp_note"
                                                                        data-toggle="tab" class="tab_click"
                                                                        aria-expanded="true"> Temporary Note </a> </li>
                                                                <li> <a href="#per_note" data-toggle="tab"
                                                                        class="tab_click" aria-expanded="true">
                                                                        Permenant Note </a> </li>
                                                            </ul> -->
                                                <!-- End Tab -->
                                                <!-- <div class="tab-content"> -->
                                                <!-- Start Company Info Tab -->
                                                <!-- <div class="tab-pane active" id="temp_note">
                                                                    <div class="col-md-12 col-sm-12 col-xs-12">
                                                                        <div class="Branch"
                                                                            style="text-align:left; padding-left:15px;">
                                                                            <h1 class="text-center">Temporary Note <a class="btn btn-primary"
                                                                    href="#"
                                                                    style="min-width:30px !important;float: right;padding: 0px 10px !important;"
                                                                     id="temporary_note_add">Add
                                                                    Temporary Note</a></h4></h1>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12 col-sm-12 col-xs-12 text-right">
                                                                        <div class="clear"></div>
                                                                        <table
                                                                            class="table table-hover table-bordered dataTable no-footer text-left">
                                                                            <thead class="table-thead">
                                                                                <tr>
                                                                                    <th width="4%">No</th>
                                                                                    <th width="10%">Types of Notes</th>
                                                                                    <th width="17%">Notes</th>
                                                                                    <th width="13%">Date - Day - Time
                                                                                    </th>
                                                                                    <th width="5%" class="noExport">
                                                                                        Action</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <?php
                                                                                $i = 1;
                                                                                ?>
                                                                                @foreach ($notes->where('notesrelatedcat', 'Temporary Note') as $key => $note)
                                                                                    <tr>
                                                                                        <td style="text-align:center;">
                                                                                            {{ $i }}
                                                                                        </td>
                                                                                        <td style="text-align:center;">
                                                                                            {{ $note->notesrelatedcat }}
                                                                                        </td>
                                                                                        <td>
                                                                                            {{ $note->notes }}
                                                                                        </td>
                                                                                        <td style="text-align:center;">
                                                                                            {{ date('m/d/Y',strtotime($note->creattiondate)) }} -
                                                                                            {{ $note->noteday }} -
                                                                                            {{ $note->notetime }}
                                                                                        </td>
                                                                                        <td class="action"
                                                                                            style="text-align:center;vertical-align:middle;">
                                                                                            <span>
                                                                                                <a class="btn-action btn-view-edit"
                                                                                                    class="getempuserConv"
                                                                                                    href="javascript:void(0)" style="background:white;"
                                                                                                    onclick="getNotesheet({{ $note->id }})"
                                                                                                    data-id="{{ $note->id }}"><i
                                                                                                        class="fa fa-edit"></i></a>
                                                                                                <a class="btn-action btn-delete"
                                                                                                    href="javascript:void(0)" style="background:white;"
                                                                                                    onclick="getDeleteNoteData({{ $note->id }});"
                                                                                                    data-id="{{ $note->id }}"><i
                                                                                                        class="fa fa-trash"></i></a>
                                                                                            </span>
                                                                                        </td>
                                                                                    </tr>
                                                                                    <?php
                                                                                    $i++;
                                                                                    ?>
                                                                                @endforeach
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                                <div class="tab-pane" id="per_note">
                                                                    
                                                                </div>
                                                            </div> -->
                                                <!-- </div> -->
                                            </div>
                                            <div class="tab-pane {{$training_tab}}" id="training">
                                                <!-- <div class="form-tab-title" style="margin-bottom: 5px !important;position: relative;">
                                                    <h4>Traning</h4>

                                                </div> -->

                                                <div class="col-md-12 col-sm-12 col-xs-12 text-right">
                                                    <div class="clear"></div>
                                                    <div class="table-responsive">
                                                        <table class="table table-hover table-bordered dataTable no-footer text-left" id="trainingtable">
                                                            <thead class="table-thead">
                                                                <tr>
                                                                    <th width="4%">No.</th>
                                                                    <th width="25%">Title</th>
                                                                    <th width="36%">Description</th>
                                                                    <th width="17%">Status</th>

                                                                </tr>
                                                            </thead>
                                                            <tbody>



                                                                <?php $clw = 0; ?>



                                                                @foreach ($training as $sli)

                                                                <tr>



                                                                    <td style="text-align:center;width: 10%">

                                                                        {{ $loop->index + 1 }}
                                                                    </td>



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



                                                                    <td style="text-align:center; width: 12%">



                                                                        @if ($sli->accepted_status == 1)

                                                                        <i class="fa fa-check" style="color: #fff;"></i> Accepted

                                                                        @else

                                                                        <i class="fa fa-times" style="color: red;"></i> Not

                                                                        Accepted

                                                                        @endif



                                                                    </td>







                                                                </tr>



                                                                <?php $clw++; ?>

                                                                @endforeach



                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane">

                                            </div>
                                            <!--                                                    <div class="tab-pane" id="holiday">
                                                            <div class="col-md-12 col-sm-12 col-xs-12">
                                                                <div class="Branch" style="text-align:left; padding-left:15px;">
                                                                    <h1 style="text-align:center;">Benefits</h1>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 col-sm-12 col-xs-12 checkboxbox">
                                                                <div class="row">
                                                                    <div class="col-md-4"><input type="checkbox" id="holiday_Christmas Day (World)" checked="" name="holidays[]" value="Christmas Day (World)">
                                                                        <label class="fsc-form-label" for="holiday_Christmas Day (World)"> Christmas Day (World)</label>
                                                                    </div>
                                                                    <div class="col-md-4"><input type="checkbox" id="holiday_Independence Day (USA)" checked="" name="holidays[]" value="Independence Day (USA)">
                                                                        <label class="fsc-form-label" for="holiday_Independence Day (USA)"> Independence Day (USA)</label>
                                                                    </div>
                                                                    <div class="col-md-4"><input type="checkbox" id="holiday_Labor Day (USA)" checked="" name="holidays[]" value="Labor Day (USA)">
                                                                        <label class="fsc-form-label" for="holiday_Labor Day (USA)"> Labor Day (USA)</label>
                                                                    </div>
                                                                    <div class="col-md-4"><input type="checkbox" id="holiday_Memorial Day (USA)" checked="" name="holidays[]" value="Memorial Day (USA)">
                                                                        <label class="fsc-form-label" for="holiday_Memorial Day (USA)"> Memorial Day (USA)</label>
                                                                    </div>
                                                                    <div class="col-md-4"><input type="checkbox" id="holiday_New Year (World)" checked="" name="holidays[]" value="New Year (World)">
                                                                        <label class="fsc-form-label" for="holiday_New Year (World)"> New Year (World)</label>
                                                                    </div>
                                                                    <div class="col-md-4"><input type="checkbox" id="holiday_Thanksgiving Day(USA)" checked="" name="holidays[]" value="Thanksgiving Day(USA)">
                                                                        <label class="fsc-form-label" for="holiday_Thanksgiving Day(USA)"> Thanksgiving Day(USA)</label>
                                                                    </div>
                                            </div>
                                            </div>
                                                        </div>-->
                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>





                        <div class="tab-pane {{$active3}}" id="3">
                            <form method="post" class="" id="adminform" action="{{ route('agentemployee.update', $emp->id) }}" enctype="multipart/form-data">
                                {{ csrf_field() }} {{ method_field('PATCH') }}
                                <input type="hidden" name="tabtoredirect" value="3">
                                <div class="tab-content">
                                    <div class="tab-pane fade active in" id="tab3primary" @if($emp->type == 'User') style="pointer-events:none;" @endif>


                                        @if ($emp->type == 'Employee')
                                        <div class="form-tab-title" style="margin-bottom: 5px ;width: 100% !important; margin-left: 0 !important;@if($emp->type == 'User') pointer-events:none; @endif">
                                            <h4>Pay Information</h4>
                                        </div>

                                        <div class="clearfix"></div>
                                        <div class="payinfo" id="div1" style="text-align:right;">
                                            <div class="table-responsive">
                                                <table class="table table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th style="width: 8%;padding: 3px;">Pay Method</th>
                                                            <th style="width:8%;">Pay Duration</th>
                                                            <th style="width:8%;">Pay Rate</th>
                                                            <th style="width:8%;">Effective Date</th>
                                                            <th style="width:16%;">Note</th>
                                                            <th style="width:5%;" class="noExport">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="addreviewinfo">
                                                        <tr>
                                                            <td style="text-align:left;">
                                                                <select name="pay_info[pay_method]" id="pay_method" class="form-control" <?php if ($emp->type == 'User') { ?> readonly="" style="pointer-events: none;" <?php } ?>>
                                                                    <option value=""> Select </option>
                                                                    <option value="Salary" @if ($pay_info['pay_method']=='Salary' ) selected @endif>Salary
                                                                    </option>
                                                                    <option value="Hourly" @if ($pay_info['pay_method']=='Hourly' ) selected @endif>Hourly
                                                                    </option>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select name="pay_info[frequency]" id="pay_frequency" class="form-control" <?php if ($emp->type == 'User') { ?> readonly="" style="pointer-events: none;" <?php } ?>>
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
                                                            <td>
                                                                <span class="input-symbol-percent">
                                                                    <input name="pay_info[pay_scale]" value="{{$pay_info['pay_scale']}}" type="text" id="pay_scale" class="form-control number_format text-center" onkeypress="return isNumberKey(event)" <?php if ($emp->type == 'User') { ?> readonly="" style="pointer-events: none;" <?php } ?> />
                                                                </span>
                                                            </td>
                                                            <td>
                                                                <input name="pay_info[effective_date]" value="{{$pay_info['effective_date']}}" type="text" id="effective_date" class="form-control date_Picker opendate" <?php if ($emp->type == 'User') { ?> readonly="" style="pointer-events: none;" <?php } ?> />
                                                            </td>
                                                            <td>
                                                                <textarea id="fields" name="pay_info[note]" class="form-control" <?php if ($emp->type == 'User') { ?> readonly="" style="pointer-events: none;" <?php } ?>>{{$pay_info['note']}}</textarea>
                                                            </td>
                                                            <td style="text-align:center;">
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        @else

                                        @endif


                                        <div class="form-tab-title review-title" style="position:relative; margin-bottom: 5px ;width: 100% !important; margin-left: 0 !important;@if($emp->type == 'User') pointer-events:none; @endif">
                                            <h4>Review Information</h4>

                                            <div class="review" style="text-align:right;position: absolute;right: 10px;">
                                                <button type="button" class="btn btn-warning btn-primary" onclick="addReviewBody()" style="margin-top: -29px;padding: 2px;padding: 0px 10px !important; float:right;">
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
                                                            <th style="width:12%;">Review Date</th>
                                                            <th style="width:10%;">Next Review</th>
                                                            <th style="width:14%;">Next Review Date</th>
                                                            <th style="width:12%;">Next Pay Rate</th>
                                                            <th style="width:11%;">Effective Date</th>
                                                            <th style="width:35%;">Comments</th>
                                                            <th style="width:5%;" class="noExport">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="addreviewinfo" id="reviewinfoBody">
                                                        @if(empty($employee_review))
                                                        <tr>
                                                            <input type="hidden" name="review_info[0][id]" value="" />
                                                            <td style="text-align:center;"> Initial </td>
                                                            <td><input type="text" id="reviewdate_1" name="review_info[0][date]" class="form-control review_date_1 datepicker opendate" required=""></td>
                                                            <td><input type="text" name="review_info[0][day]" class="form-control review_day_1  text-center" required="" onblur="return setNextReviewDate(this)"></td>
                                                            <td><input type="text" readonly="" name="review_info[0][next_review_date]" class="form-control next_review_date_1"></td>
                                                            <td><span class="input-symbol-percent"><input type="text" name="review_info[0][rate]" class="form-control pay_review_scale_1 number_format text-center"></span></td>
                                                            <td><input type="text" name="review_info[0][effective_date]" id="effective_date2" class="form-control review_effective_date text-center datepicker opendate"></td>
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
                                                            <td><input type="text" id="reviewdate_{{$review_key}}" name="review_info[{{$review_key}}][date]" value="{{date('m/d/Y',strtotime($review['review_date']))}}" class="form-control review_date_1 datepicker rev_date" disabled required=""></td>
                                                            <td><input type="text" name="review_info[{{$review_key}}][day]" class="form-control review_day_1  text-center" value="{{$review['day']}}" required="" onblur="return setNextReviewDate(this)" disabled></td>
                                                            <td><input type="text" readonly="" value="{{date('m/d/Y',strtotime($review['next_rev_date']))}}" name="review_info[{{$review_key}}][next_review_date]" class="form-control next_review_date_1" disabled></td>
                                                            <td>
                                                                <span class="input-symbol-percent">
                                                                    <input type="text" name="review_info[{{$review_key}}][rate]" value="{{$review['next_pay_rate']}}" class="form-control pay_review_scale_1 number_format text-center" disabled>
                                                            </td>
                                                            </span>
                                                            <td><input type="text" name="review_info[{{$review_key}}][effective_date]" value="@if($review['effective_date'] != '1970-01-01') {{date('m/d/Y',strtotime($review['effective_date']))}} @endif" class="form-control review_effective_date text-center datepicker" disabled></td>
                                                            <td>
                                                                <textarea cols="40" name="review_info[{{$review_key}}][comments]" rows="1" class="form-control review_comments_1" disabled>{{$review['hiring_comments1']}}</textarea>
                                                            </td>
                                                            <td style="text-align:center;">
                                                                <a href="{{route('deleteEmployeeReview',['id'=>$review['id'],'employee_id'=>$emp->id])}}" role="button" class="btn btn-danger" title="Remove" onclick="return confirm('Are you sure you want to delete?')">
                                                                    <span class="glyphicon glyphicon-minus" aria-hidden="true"></span>
                                                                </a>
                                                            </td>
                                                        </tr>

                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 " style="padding:0px;">
                                            <div class="form-tab-title" style="margin-bottom: 5px ;width: 100% !important; margin-left: 0 !important;">
                                                <h4>Tax Withholding Information</h4>
                                                <div class="review" style="text-align:right;position: absolute;right: 10px;">

                                                    <button type="button" class="btn btn-warning btn-primary" data-toggle="modal" data-target="#TaxWithholdingModal" style="margin-top: -65px;padding: 2px;padding: 0px 10px !important;">
                                                        Add Tax Withhold</button>
                                                </div>
                                            </div>
                                            <div class="clearfix"></div>
                                            <div class="table-responsive">
                                                <table class="table table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th width="8%">Year</th>
                                                            <th width="17%;">Filling Status</th>
                                                            <th width="8%">Federal Claim</th>
                                                            <th width="9%">Fed. Add. Wh. Amt.</th>
                                                            <th width="8%">State Claim</th>
                                                            <th width="9%">St. Add. Wh. Amt.</th>
                                                            <th width="8%">Local Claim</th>
                                                            <th width="9%">Local Add. Wh. Amt.</th>
                                                            <th width="10%">File</th>
                                                            <th width="5%" class="noExport">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="addtaxinfo">
                                                        <tr>
                                                            <td style="padding:10px;">
                                                                <input name="fed_id" value="294" type="hidden">
                                                                <select class="form-control year_wh" id="year_wh" name="year_wh" @if($taxWhInfoDataLast) @if($taxWhInfoDataLast->locked) style="pointer-events:none;" @endif @endif>
                                                                </select>
                                                            </td>
                                                            @php
                                                            $married_file_joint = '';
                                                            $married_file_seperate = '';
                                                            $head_of_household = '';
                                                            $default = '';
                                                            @endphp
                                                            @if($taxWhInfoDataLast)
                                                            @if($taxWhInfoDataLast->fillingstatus == 'Married File Jointly')
                                                            @php
                                                            $married_file_joint = 'selected';
                                                            @endphp
                                                            @elseif($taxWhInfoDataLast->fillingstatus == 'Married File Separately')
                                                            @php
                                                            $married_file_seperate = 'selected';
                                                            @endphp
                                                            @elseif($taxWhInfoDataLast->fillingstatus == 'Head of Household')
                                                            @php
                                                            $head_of_household = 'selected';
                                                            @endphp
                                                            @else
                                                            @php
                                                            $default = 'selected';
                                                            @endphp
                                                            @endif
                                                            @endif
                                                            <td> <select name="fillingstatus" id="fillingstatus" class="form-control tttt fillingstatus" @if($taxWhInfoDataLast) @if($taxWhInfoDataLast->locked) style="pointer-events:none;" @endif @endif>
                                                                    <option value="Single" {{$default}}>Single
                                                                    </option>
                                                                    <option value="Married File Jointly" {{$married_file_joint}}>Married File
                                                                        Jointly</option>
                                                                    <option value="Married File Separately" {{$married_file_seperate}}>Married
                                                                        File Separately</option>
                                                                    <option value="Head of Household" {{$head_of_household}}>Head of
                                                                        Household</option>
                                                                </select>
                                                            </td>
                                                            <td><input type="number" class="form-control text-center fed_claim_2 number" name="fed_claim" @if($taxWhInfoDataLast) @if($taxWhInfoDataLast->locked) readonly @endif value="{{$taxWhInfoDataLast->fed_claim}}" @endif></td>
                                                            <td>
                                                                <span class="input-symbol-percent">
                                                                    <input class="form-control text-center number_format fedwh_2 number" name="fed_wh" onkeypress="return isNumberKey(event)" type="text" @if($taxWhInfoDataLast) @if($taxWhInfoDataLast->locked) readonly @endif value="<?= trim($taxWhInfoDataLast->fed_wh) ?>" @endif>
                                                                </span>
                                                            </td>
                                                            <td><input type="number" class="form-control text-center st_claim_2 number" name="st_claim" @if($taxWhInfoDataLast) @if($taxWhInfoDataLast->locked) readonly @endif value="{{$taxWhInfoDataLast->st_claim}}" @endif></td>
                                                            <td>
                                                                <span class="input-symbol-percent">
                                                                    <input type="text" class="form-control text-center number_format stwh_2 number" name="st_wh" onkeypress="return isNumberKey(event)" @if($taxWhInfoDataLast) @if($taxWhInfoDataLast->locked) readonly @endif value="{{$taxWhInfoDataLast->st_wh}}" @endif></span>
                                                            </td>
                                                            <td><input type="number" class="form-control text-center local_claims_2 number" name="local_claims" @if($taxWhInfoDataLast) @if($taxWhInfoDataLast->locked) readonly @endif value="{{$taxWhInfoDataLast->local_claims}}" @endif></td>
                                                            <td><span class="input-symbol-percent"><input class="form-control text-center number_format localwh_2 number" name="local_wh" onkeypress="return isNumberKey(event)" type="text" @if($taxWhInfoDataLast) @if($taxWhInfoDataLast->locked) readonly @endif value="{{$taxWhInfoDataLast->local_wh}}" @endif>
                                                                </span>
                                                            </td>
                                                            <td>
                                                                <label class="">

                                                                    <label class="">
                                                                        @if($taxWhInfoDataLast)
                                                                        @if($taxWhInfoDataLast->tax_file)
                                                                        <a href="{{ s3_public_url('employee_taxwithhold/' . $taxWhInfoDataLast->tax_file) }}" target="_blank">{{$taxWhInfoDataLast->tax_file}}</a>
                                                                        @endif
                                                                        @if($taxWhInfoDataLast->locked == '0')
                                                                        <input type="file" name="tax_file" id="tax_file" class="tax_file set_tax_validate" style="width:100%;" accept="application/pdf">
                                                                        @endif
                                                                        @else
                                                                        <input type="file" name="tax_file" id="tax_file" class="tax_file set_tax_validate" style="width:100%;" accept="application/pdf">
                                                                        @endif

                                                                    </label>
                                                                </label>
                                                            </td>
                                                            <td style="text-align:center;">
                                                                @if($taxWhInfoDataLast)
                                                                @if($taxWhInfoDataLast->locked == '0')

                                                                <a href="#myModalwh_{{ $taxWhInfoDataLast->id }}" id="add_row_wh" role="button" class="btn btn-danger" title="Lock field" data-toggle="modal"><span class="glyphicon glyphicon-lock" aria-hidden="true"></span></a>

                                                                @else

                                                                <a href="#Unlockwh_{{ $taxWhInfoDataLast->id }}" id="add_row_wh" role="button" class="btn btn-danger" title="Unlock field" data-toggle="modal"><span class="fa fa-unlock" aria-hidden="true"></span></a>

                                                                @endif
                                                                @endif
                                                                <!-- <a href="#myModalwh_294" id="add_row_wh"
                                                                        role="button" class="btn btn-danger"
                                                                        title="Lock field" data-toggle="modal"><span
                                                                            class="glyphicon glyphicon-lock"
                                                                            aria-hidden="true"></span></a> -->
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 " style="margin-bottom: 25px;">
                                            <div class="card-header accordion__question">
                                                <a class="card-title">
                                                    Uploaded Tax Withholding Information
                                                </a>
                                            </div>
                                            <div class="collapse accordion__answer">
                                                <div class="panel-group" id="accordion">
                                                    <div class="panel panel-default">
                                                        <div class="table-responsive">
                                                            <table class="table table-bordered">
                                                                <thead>
                                                                    <tr>
                                                                        <th width="8%">Year</th>
                                                                        <th width="17%;">Filling Status</th>
                                                                        <th width="8%">Federal Claim</th>
                                                                        <th width="9%">Fed. Add. Wh. Amt.</th>
                                                                        <th width="8%">State Claim</th>
                                                                        <th width="9%">St. Add. Wh. Amt.</th>
                                                                        <th width="8%">Local Claim</th>
                                                                        <th width="9%">Local Add. Wh. Amt.</th>
                                                                        <th width="12%">File</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody class="addtaxinfo">

                                                                    <?php if (count($taxWhInfoData) > 0) { ?>

                                                                        @foreach ($taxWhInfoData as $whinfo)
                                                                        <tr>

                                                                            <td><input value="{{ $whinfo->year_wh }}" class="form-control" type="text" readonly="">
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

                                                                                    <a target="_blank" href="{{ s3_public_url('employee_taxwithhold/' . $whinfo->tax_file) }}">{{ $whinfo->tax_file }}</a>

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
                                                        </div>
                                                        <script type="text/javascript">
                                                            $('#sampleTable').DataTable();
                                                        </script>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="clear clearfix"></div>
                                    </div>
                                </div>
                                <br>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 " style="padding:0px; @if($emp->type == 'User') @endif">
                                    <div class="form-tab-title" style="margin-bottom: 5px !important;width: 100% !important; margin-left: 0 !important;">
                                        <h4>Company Benefits</h4>
                                        <div style="text-align:right;position: absolute;left: 30px;top:14px;" class="none_div">

                                            <span style="float:left;font-weight:bold;margin-right:8px;">None :
                                            </span>

                                            @if ($emp->type != 'user' && isset($employee_benefits) && $employee_benefits->company_benefit > 0)

                                            <input type="checkbox" onclick="ShowHideDiv3(this)" class="none_benefit" id="none" name="none_benefit[]" value="">
                                            @else
                                            <input type="checkbox" onclick="ShowHideDiv3(this)" class="none_benefit" id="none" name="none_benefit[]" value="" checked="">

                                            @endif

                                            <label for="none" class="pull-left"> </label>

                                        </div>
                                    </div>

                                    <div class="show_benefit">

                                            <?php if ($emp->type != 'user') { ?>

                                            <div class="form-group break-box" style="margin-top: 20px;">

                                                <label class="control-label col-md-2" style="text-align: left;padding-top:0px;"> How many Break Allow?: </label>

                                                <div class="col-md-10">

                                                    <div class="col-md-2 checkboxbox">

                                                        <select class="form-control allowbreakcount" name="allowbreakcount" style="width: 100%;">

                                                            <option value="">Select</option>

                                                            <option value="1" @if (isset($employee_benefits) && $employee_benefits->allowbreakcount == '1') selected @endif>
                                                                1</option>

                                                            <option value="2" @if (isset($employee_benefits) && $employee_benefits->allowbreakcount == '2') selected @endif>
                                                                2</option>

                                                        </select>

                                                    </div>

                                                    <div class="col-md-3 checkboxbox" id="break1_div" style="display: flex;align-items: center;">

                                                        <label class="control-label col-md-2" style="text-align: left;padding-top:0px;width: 100%;">Break
                                                            <span id="two_break_allow" @if (isset($employee_benefits) && $employee_benefits->allowbreakcount == '1') style="display: none;" @endif>1</span>
                                                            Minutes: </label>

                                                        <select class="form-control " name="break1_minutes" id="break1_minutes" style="width: 145px;">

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

                                                    <div class="col-md-3 checkboxbox" id="break2_div" style="display: flex;align-items: center;">

                                                        <label class="control-label col-md-2" style="text-align: left;padding-top:0px;width: 100%;">
                                                            Break 2 Minutes: </label>

                                                        <select class="form-control " name="break2_minutes" id="break2_minutes" style="width: 145px;">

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

                                                    <div class="col-md-3 checkboxbox" style="display: flex;align-items: center;">

                                                        <label class="control-label col-md-2" style="text-align: left;padding-top:0px;width: 100%;white-space:nowrap;">
                                                            Total Break Minutes: </label>

                                                        <input type="text" readonly class="form-control fsc-input" name="totlabreak_minutes" id="totlabreak_minutes" @if (isset($employee_benefits)) value="{{ $employee_benefits->break1_minutes }}" style="width: 50px;" @endif>

                                                    </div>

                                                </div>

                                            </div>

                                            <div class="form-group" style="margin-top: 20px;">

                                                <label class="control-label col-md-2" style="text-align: left;padding-left: 20px;padding-top:0px;">
                                                    Leave Type: </label>

                                                <div class="col-md-10">

                                                    <div class="col-md-12 checkboxbox">

                                                        <div class="row marginbtm15">

                                                            <input type="checkbox" id="regular_leave" style="float: left;" value="regular_leave" @if (isset($employee_benefits) && $employee_benefits->reg_leave_count != null) checked @endif>

                                                            <label class="fsc-form-label" for="regular_leave">Regular Leave</label>

                                                        </div>
                                                        <div id="regular_leave_section" class="list_div" style="display: none;">

                                                            <div class="comman_div col-md-2">

                                                                <input class="form-control" name="total_reg_leave" id="total_reg_leave" value="@if (isset($employee_benefits)) {{ $employee_benefits->reg_leave_count }} @endif" placeholder="Count">

                                                            </div>

                                                            <div class="comman_div col-md-2">

                                                                <select class="form-control required" name="reg_leave_type" id="reg_leave_type" style="padding:2px !important;">

                                                                    <option value="">Select regular
                                                                    </option>

                                                                    <option value="1" @if (isset($employee_benefits) && $employee_benefits->reg_leave_type == '1') Selected @endif>
                                                                        Day</option>

                                                                    <option value="2" @if (isset($employee_benefits) && $employee_benefits->reg_leave_type == '2') Selected @endif>
                                                                        Week</option>

                                                                </select>

                                                            </div>

                                                            <div class="comman_div div_flex col-md-4">

                                                                <label class="fsc-form-label" style="margin-right: 10px;">Period</label>

                                                                <select class="form-control" name="regular_leave_type_2" id="regular_leave_type_2" style="padding:2px !important;">

                                                                    <option value="">Select Period
                                                                    </option>

                                                                    <option value="1" @if (isset($employee_benefits) && $employee_benefits->reg_leave_period == '1') Selected @endif>
                                                                        Monthly</option>

                                                                    <option value="2" @if (isset($employee_benefits) && $employee_benefits->reg_leave_period == '2') Selected @endif>
                                                                        Annual</option>

                                                                </select>

                                                            </div>

                                                            <div class="comman_div col-md-4 div_flex">

                                                                <label class="fsc-form-label" style="margin-right: 10px;">Start
                                                                    Date:</label>

                                                                <div><input value="@if (isset($employee_benefits)) {{ $employee_benefits->reg_leave_start_date }} @endif" style="" class="form-control datepicker" name="regular_leave_startdate" id="regular_leave_startdate"></div>

                                                            </div>

                                                        </div>

                                                        <div class="row marginbtm15">

                                                            <input type="checkbox" id="sick_leave" style="float: left;" value="sick_leave" @if (isset($employee_benefits) && $employee_benefits->sick_leave_count != null) checked @endif>

                                                            <label class="fsc-form-label" for="sick_leave">Sick
                                                                Leave</label>

                                                        </div>
                                                        <div id="sick_leave_section" class="list_div" style="display: none;">

                                                            <div class="comman_div col-md-2">

                                                                <input class="form-control" name="total_sick_leave" id="total_sick_leave" value="@if (isset($employee_benefits)) {{ $employee_benefits->sick_leave_count }} @endif" placeholder="Count">

                                                            </div>

                                                            <div class="comman_div col-md-2">

                                                                <select class="form-control required" name="sick_leave_type" id="sick_leave_type" style="padding:2px !important;">

                                                                    <option value="">Select</option>

                                                                    <option value="1" @if (isset($employee_benefits) && $employee_benefits->sick_leave_type == '1') selected @endif>
                                                                        Day</option>

                                                                    <option value="2" @if (isset($employee_benefits) && $employee_benefits->sick_leave_type == '2') selected @endif>
                                                                        Week</option>

                                                                </select>

                                                            </div>

                                                            <div class="comman_div div_flex col-md-4">

                                                                <label class="fsc-form-label" style="margin-right: 10px;">Period</label>

                                                                <select class="form-control" name="sick_leave_type_2" id="sick_leave_type_2" style="padding:2px !important;">

                                                                    <option value="">Select Period
                                                                    </option>

                                                                    <option value="1" @if (isset($employee_benefits) && $employee_benefits->sick_leave_period == '1') selected @endif>
                                                                        Monthly</option>

                                                                    <option value="2" @if (isset($employee_benefits) && $employee_benefits->sick_leave_period == '2') selected @endif>
                                                                        Annual</option>

                                                                </select>

                                                            </div>

                                                            <div class="comman_div col-md-4 div_flex">

                                                                <label class="fsc-form-label" style="margin-right: 10px;">Start
                                                                    Date:</label>

                                                                <div><input value="@if (isset($employee_benefits)) {{ $employee_benefits->sick_leave_start_date }} @endif" style="" class="form-control datepicker" name="sick_leave_startdate" id="sick_leave_startdate"></div>

                                                            </div>

                                                        </div>

                                                        <div class="row marginbtm15">

                                                            <input type="checkbox" id="vacation" style="float: left;" value="vacation" @if (isset($employee_benefits) && $employee_benefits->vacation_count != null) checked @endif>

                                                            <label class="fsc-form-label" for="vacation">Vacation</label>

                                                        </div>

                                                        <div id="vacation_section" class="list_div" style="display: none;margin-bottom: 20px;">

                                                            <div class="comman_div col-md-2">

                                                                <input class="form-control" name="total_vacation_leave" id="total_vacation_leave" value="@if (isset($employee_benefits)) {{ $employee_benefits->vacation_count }} @endif" placeholder="Count">

                                                            </div>

                                                            <div class="comman_div col-md-2">

                                                                <select class="form-control required" name="vacation_type" id="vacation_leave_type" style="padding:2px !important;">

                                                                    <option value="">Select</option>

                                                                    <option value="1" @if (isset($employee_benefits) && $employee_benefits->vacation_type == '1') selected @endif>
                                                                        Day</option>

                                                                    <option value="2" @if (isset($employee_benefits) && $employee_benefits->vacation_type == '2') selected @endif>
                                                                        Week</option>

                                                                </select>

                                                            </div>

                                                            <div class="comman_div div_flex col-md-4">

                                                                <label class="fsc-form-label" style="margin-right: 10px;">Period</label>

                                                                <select class="form-control" name="vacation_type_2" id="vacation_type_2" style="padding:2px !important;">

                                                                    <option value="">Select Period
                                                                    </option>

                                                                    <option value="1" @if (isset($employee_benefits) && $employee_benefits->vacation_period == '1') selected @endif>
                                                                        Monthly</option>

                                                                    <option value="2" @if (isset($employee_benefits) && $employee_benefits->vacation_period == '2') selected @endif>
                                                                        Annual</option>

                                                                </select>

                                                            </div>

                                                            <div class="comman_div col-md-4 div_flex">

                                                                <label class="fsc-form-label" style="margin-right: 10px;">Start
                                                                    Date:</label>

                                                                <div><input value="@if (isset($employee_benefits)) {{ $employee_benefits->vacation_start_date }} @endif" style="" class="form-control datepicker" name="vacation_startdate" id="vacation_startdate"></div>

                                                            </div>

                                                        </div>

                                                    </div>

                                                </div>

                                            </div>

                                            <div class="form-group holiday-box">

                                                <label class="control-label col-md-2" style="padding-top:0px;text-align: left;padding-left:20px;">Holiday
                                                    :</label>

                                                <div class="col-md-10">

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

                                        <?php

                                        }

                                        ?>
                                    </div>
                                </div>
                                <div class="modal-footer">

                                    <div class="btn-box">
                                        <ul>
                                            <li><input class="btn_new_save " id="primary1" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li>
                                            <li><a href="{{ url('/broker-agent/agentemployee') }}" class="btn_new_cancel" data-dismiss="modal" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Cancel</a></li>
                                        </ul>
                                    </div>
                                
                                </div>
                                <!-- <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12  ">
                                    <div class="btn-box">
                                        <ul>
                                            <li><button type="submit" class="btn primary1 btn-primary1 btn_new_save" id="primary1" style="width:78px !important; height:26px !important; padding:0px !important">Save</button></li>
                                            <li><a href="{{ url('/broker-agent/agentemployee') }}" class="btn btn-danger btn_new_cancel" style="width:78px !important; height:26px !important; padding:0px !important"> Cancel </a></li>
                                        </ul>
                                    </div>
                                </div> -->
                            </form>
                        </div>
                        <!-- <div class="col-md-12 col-sm-12 col-xs-12">
                                        <div class="col-md-2">
                                            <label class="fsc-form-label">None</label>
                                        </div>
                                        <div class="col-md-10 none_div"><input type="checkbox" id="Test"
                                                onclick="ShowHideDiv3(this)" name="" value="" checked>
                                            <label class="fsc-form-label" for=""></label>
                                        </div>
                                    </div> -->

                    </div>
                    <input class="form-control" name="text1" id="text1" type="hidden" value="" readonly="">
                </div>
            </div>
        </div>

    </div></div>
</div>
</div>


<div class="modal fade" id="TaxWithholdingModal" tabindex="-1" role="dialog" aria-labelledby="TaxWithholdingModalLabel" aria-hidden="true">

    <div class="modal-dialog" role="document">

        <div class="modal-content">

            <div class="modal-header" style="text-align: center;">

                <h4 class="modal-title" id="TaxWithholdingModalLabel" style="display: inline;">Tax Withholding
                    Information</h4>

                <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">

                    <span aria-hidden="true">&times;</span>

                </button>

            </div>

            <div class="modal-body" style="width:100%">

                <form method="post" class="form-horizontal" enctype="multipart/form-data" action="{{ route('employee.addtax_witholding',$emp->id) }}" id="TaxWithholdingForm">

                    {{ csrf_field() }}

                    {{ method_field('POST') }}

                    <div class="modal-body" style="width:100%">

                        <input type="hidden" name="emp_id" value="{{ $emp->id }}">

                        <div class="form-group">

                            <label class="col-md-4  col-xs-5 control-label ">Year :

                            </label>

                            <div class="col-md-4 col-xs-6">

                                <select style="" class="form-control set_tax_validate required" name="fed_id" id="year" aria-required="true">

                                    <option value="">Year</option>

                                    <?php

                                    for ($year = date('Y') + 1; $year >= 2017; $year--) {

                                    ?>

                                        <option value="<?php echo $year; ?>"><?php echo $year; ?></option>

                                    <?php

                                    }

                                    ?>

                                </select>

                            </div>

                        </div>

                        <div class="form-group">

                            <label class="col-md-4  col-xs-5 control-label ">Filling Status :

                            </label>

                            <div class="col-md-4 col-xs-6">

                                <select style="" name="fillingstatus" id="file_status" class="form-control tttt set_tax_validate required" aria-required="true">

                                    <option value="">Select</option>

                                    <option value="Single">Single</option>

                                    <option value="Married File Jointly">Married File Jointly</option>

                                    <option value="Married File Separately">Married File Separately</option>

                                    <option value="Head of Household">Head of Household</option>

                                </select>

                            </div>

                        </div>

                        <div class="form-group">

                            <label class="col-md-4 col-xs-5 control-label">Fed. Claim :

                            </label>

                            <div class="col-md-4 col-xs-6 ">

                                <input type="number" style="" class="form-control text-center salarypay centerclass set_tax_validate number  required fed_claim_1" maxlength="200" name="fed_claim" id="fed_claim" aria-required="true" value="">

                            </div>

                        </div>

                        <div class="form-group">

                            <label class="col-md-4 col-xs-5 control-label">Fed. Add. Wht. Amt :

                            </label>

                            <div class="col-md-4 col-xs-6 ">
                                <span class="input-symbol-percent">
                                    <input type="text" style="" class="form-control text-center salarypay tax_rate_1 nextcurrsymbol set_tax_validate number_format number  add_tax_fd_wh" name="fed_wh" id="fed_wh">
                                </span>
                            </div>

                        </div>

                        <div class="form-group">

                            <label class="col-md-4 col-xs-5 control-label">St. Claim :

                            </label>

                            <div class="col-md-4 col-xs-6 ">

                                <input type="number" style="" class="form-control text-center salarypay centerclass  set_tax_validate number required add_tax_st" maxlength="200" name="st_claim" id="state_claim" aria-required="true">

                            </div>

                        </div>

                        <div class="form-group">

                            <label class="col-md-4 col-xs-5 control-label">St. Add. Wht. Amt:

                            </label>

                            <div class="col-md-4 col-xs-6 ">
                                <span class="input-symbol-percent">
                                    <input type="text" style="" class="form-control text-center number_format number salarypay tax_rate_2 nextcurrsymbol  set_tax_validate required add_tax_st_wh" name="st_wh" id="st_wh" aria-required="true">
                                </span>
                            </div>

                        </div>

                        <div class="form-group">

                            <label class="col-md-4 col-xs-5 control-label">Local Claim :

                            </label>

                            <div class="col-md-4 col-xs-6 ">

                                <input type="number" style="" class="form-control text-center salarypay centerclass  set_tax_validate number required add_tax_local_claim" maxlength="200" name="local_claim" id="local_claim" aria-required="true">

                            </div>

                        </div>

                        <div class="form-group">

                            <label class="col-md-4 col-xs-5 control-label">Local Add. Wht. Amt :

                            </label>

                            <div class="col-md-4 col-xs-6 ">
                                <span class="input-symbol-percent">
                                    <input type="text" style="" class="form-control text-center salarypay tax_rate_3 number number_format nextcurrsymbol  required set_tax_validate add_tax_local_claim_wh" name="local_claims" id="local_claim_add" aria-required="true">
                                </span>
                            </div>

                        </div>

                        <div class="form-group">

                            <label class="col-md-4 col-xs-5 control-label">File :

                            </label>

                            <div class="col-md-4 col-xs-6 ">

                                <label class="file-upload btn btn-primary">

                                    Browse for file ... <input type="file" name="tax_file" id="tax_file" class="tax_file set_tax_validate file-uploadname" accept="application/pdf" onchange="getfilename();">

                                    <span class="tax_wh_filename"><b></b></span>

                                </label>



                            </div>

                            <script type="text/javascript">
                                function getfilename() {



                                    var file = $('.file-uploadname')[0].files[0].name;



                                    $('.tax_wh_filename').text(file);

                                }
                            </script>

                        </div>

                    </div>

            </div>

            <div class="modal-footer">
                <div class="btn-box">
                    <ul>
                        <li>
                            <input class="btn_new_save" name="save" id="add_taxwhinfo" type="submit" value="Save" style="width: 78px ;padding: 0px !important;height: 26px !important;">
                        </li>
                        <li>
                            <button type="button" class="btn_new_cancel" data-dismiss="modal" style="width: 78px !important;height: 26px !important;padding: 0px !important;">Close</button>
                        </li>
                    </ul>
                </div>



            </div>

            </form>

        </div>

    </div>

</div>



<!-- Open modal for view PDF document -->
<div id="myModalviews" class="modal fade" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="margin-left: 330px;">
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
<script>
    $(document).ready(function() {
        $('#update_email').show();
        $("#myTab").on("click", function(e) {
            //debugger
            //var ref_this = $("ul.tabs li a.active");

            var target = $(e.target).attr("href");
            if (target == '#1')
                $('#update_email').show();
            else
                $('#update_email').hide();

            if (target == '#3' || target == '#5')
                $('#primary1').hide();
            else
                $('#primary1').show();
        });
        $(".openCertiModel").on('click', function() {
            var num = $(this).attr("num");
            var certi_file_name = num;
            $('.record_doc_title').html('Document');
            $('#myModalviews').modal({
                show: true
            });
            var certi_url = '{{ s3_private_url("employeeimage") }}/' + certi_file_name;
            console.log(certi_url);
            $("#myModalviews > .modal-dialog > .modal-content > .modal-body").css({
                "width": '100%',
                "height": '500px'
            });
            $("#myModalviews > .modal-dialog").css({
                "width": '100%',
                "height": '500px',
                "margin-left": '500'
            });
            $('#viewmodel').html('<embed src="' + certi_url + '" width="100%" height="900px">');
        });
    });
</script>
<!-- Pay Method fields -->
<div class="form-group fieldGroupCopy" style="display: none;">

    <div class="clearfix"></div>
</div>
</div>

<!-- Work Responsibility fields group -->
<div class="form-group fieldGroupCopy-2" style="display: none;">
    <div class="">
        <input type="hidden" class="form-control" name="work[]" id="work" value="">
        <div class="form-tab"><label class="col-md-3">Work Responsibility : </label>
            <div class="col-md-5"><input type="text" class="form-control" name="work_responsibility[]" id="work_responsibility" value=""></div>
            <div class="col-md-5 pull-right"> <a href="javascript:void(0)" class="btn btn-danger remove"><i class="fa fa-trash-o" aria-hidden="true"></i></a></div>
        </div>
        <div class="clearfix"></div>
    </div>
</div>

<!-- Employee Rules fields group -->
<div class="form-group fieldGroupCopy-8" style="display: none;">
    <div class="">
        <input type="hidden" class="form-control" name="employee_rules_id[]" id="employee_rules_id" value="">
        <div class="form-tab"><label class="col-md-3">Employee Rules : </label>
            <div class="col-md-5"><input type="text" class="form-control" name="employee_rules[]" id="employee_rules" value=""></div>
            <div class="pull-right col-md-5">
                <a href="javascript:void(0)" class="btn btn-danger remove"><i class="fa fa-trash-o" aria-hidden="true"></i></a>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
</div>

<!-- History fields group -->
<div class="form-group fieldGroupCopy-9" style="display: none;">
    <div class="">
        <input type="hidden" class="form-control" name="employee_id[]" id="employee_rules_id" value="">
        <div class="form-tab"><label class="col-md-3">History : </label>
            <div class="col-md-5"><input type="text" class="form-control" name="employee_rules[]" id="employee_rules" value=""></div>
            <div class="pull-right col-md-5">
                <a href="javascript:void(0)" class="btn btn-danger remove"><i class="fa fa-trash-o" aria-hidden="true"></i></a>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
</div>

<!-- Other fields group -->
<div class="form-group fieldGroupCopy-10" style="display: none;">
    <div class="">
        <input type="hidden" class="form-control" name="employee_id[]" id="employee_rules_id" value="">
        <div class="form-tab"><label class="col-md-3">Other : </label>
            <div class="col-md-5"><input type="text" class="form-control" name="employee_rules[]" id="employee_rules" value=""></div>
            <div class="pull-right col-md-5">
                <a href="javascript:void(0)" class="btn btn-danger remove"><i class="fa fa-trash-o" aria-hidden="true"></i></a>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
</div>

<!-- Modal Convesation Start-->
<div id="myModalcustomershseetAdd" class="modal fade" role="dialog">
    <div class="modal-dialog" style="width:700px;">
        <form method="post" id="saveConversation" action="{{ route('addagentcoversationsheet') }}" class="form-horizontal" enctype="multipart/form-data">
            {{ csrf_field() }}

            <!-- Modal content-->
            <div class="modal-content" style="">
                <div class="modal-header icon-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Add Conversation Sheet</h4>
                </div>
                <div class="modal-body" style="">
                    <div style="">
                        <div class="row mt-3" style="">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="">
                                        <label class="control-label col-md-6 text-right" style="/*! padding-right:28px!important; */"><strong>Date:</strong></label>
                                        <div style="/*! padding-left:2px!important; */ /*! padding-right:0px!important */" class="col-md-6 p-0">
                                            <!--<input type="text" class="form-control effective_date2"/>-->
                                            <input type="text" name="date" id="date" class="form-control" value="{{date('m/d/Y')}}" placeholder="Date" readonly="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="">
                                        <label style="/*! padding-left: 0px; */ /*! padding-right: 25px!important; */" class="control-label col-md-3 text-right p-0"><strong>Day:</strong></label>
                                        <div style="" class="col-md-9 pr-0">
                                            <input type="text" name="day" id="day" class="form-control" placeholder="Day" value="{{ date('l') }}" readonly="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="">
                                        <label class="control-label col-md-3 p-0"><strong>Time:</strong></label>
                                        <div class="col-md-9">
                                            <input type="text" name="time" id="time" class="form-control" value="{{ date('g:i a') }}" placeholder="Time" readonly="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row {{ $errors->has('type_user') ? ' has-error' : '' }}">
                            <label class="control-label col-md-2 text-right" style=""><strong>Select:</strong></label>
                            <div class="col-md-3 px-0" style="">
                                <div class="">
                                    <!-- <input type="text" class="form-control fsc-input" name="type_user_add" value="EE-User" readonly> -->
                                    <select class="form-control fsc-input" name="type_user" id="type_user">
                                        <option value="">Select</option>
                                        <option value="EE-User">EE-User</option>
                                        <option value="Insurance Company">Insurance Company</option>
                                        <option value="Member">Member</option>
                                        <option value="Agent/Agency">Agent/Agency</option>
                                    </select>
                                </div>
                                @if ($errors->has('type_user'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('type_user') }}</strong>
                                </span>
                                @endif
                            </div>
                            <div class="col-lg-1 purchase_estimate_date-asterisktype_user error" style="color:red;padding: 0px;width: auto;"> <i class="fa fa-asterisk "></i></div>
                            <div class="form-group col-md-7">
                                <div class="row">
                                    <label class="control-label col-md-4" style=" text-align:right; width:122px;"><strong>Related to:</strong></label>
                                    <div class="col-md-4 p-0">
                                        <div class="">
                                            <select class="form-control related" name="conrelatedname" id="conrelatedname" required>
                                                <option value="">Select</option>
                                                @foreach (DB::table('relatednames')->get() as $relatedNames)
                                                <option value="{{ $relatedNames->relatednames }}">
                                                    {{ $relatedNames->relatednames }}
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
                                    <div class="col-lg-1 purchase_estimate_date-asteriskconrelatedname error" style="color:red;"> <i class="fa fa-asterisk "></i> </div>
                                    <div class="col-md-3 pr-0" style="display:flex;">
                                        <a href="#" class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModal"><i class="fa fa-plus"></i></a>
                                        <a href="#" class="btn btn-primary modalConveration" data-toggle="modal" data-target="#basicExampleModal3"><i class="fa fa-minus"></i></a> 
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- <div class="row">
                            <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-12">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" style="width:100px;"><strong>Select:</strong></label>
                                    <div class="col-md-4">
                                        <div class="">
                                            <input type="text" class="form-control fsc-input" name="type_user_add" value="EE-User" readonly> -->
                                            <!-- <select class="form-control fsc-input" name="type_user_add"
                                                    id="type_user_add" required>
                                                    <option>Select</option>
                                                    <option selected>EE-User</option>
                                                    <option>Insurance Company</option>
                                                    <option>Customer</option>
                                                    <option>Agent/Broker</option>
                                                </select> -->
                                        <!-- </div>
                                        @if ($errors->has('type_user'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('type_user') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                    <label class="control-label col-md-4" style=" text-align:right; width:140px;"><strong>Related to:</strong></label>
                                    <div class="col-md-2">
                                        <div class="">
                                            <select class="form-control related" name="conrelatedname" id="conrelatedname" required>
                                                <option value="">Select</option>
                                                @foreach (DB::table('relatednames')->get() as $relatedNames)
                                                <option value="{{ $relatedNames->relatednames }}">
                                                    {{ $relatedNames->relatednames }}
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
                                        <div class="col-lg-1 purchase_estimate_date-asteriskrelated error " style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                    <div class="col-md-2" style="padding-left:6px;display: flex;">
                                        <a class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModal" class="redius"><i class="fa fa-plus"></i></a> &nbsp;&nbsp;&nbsp;
                                        <a class="btn btn-primary modalConveration" data-toggle="modal" data-target="#basicExampleModal3" class="redius"><i class="fa fa-minus"></i></a>
                                    </div>
                                </div>
                            </div> -->

                            <!-- <div class="form-group{{ $errors->has('conrelatedname') ? ' has-error' : '' }} col-md-7">
                                <div class="">

                                </div>
                            </div> -->
                        </div>

                        <div class="form-group" id="employeeuserid_add">
                            <div class="">
                                <label class="control-label col-md-2 text-right" style=""><strong>EE-User:</strong></label>
                                <div class="col-md-5 px-0">
                                    <select class="form-control" name="employeeuserid" style="pointer-events:none;">
                                        <option value="">Select</option>
                                        @foreach ($listemployeeuser as $employee)
                                        <option value="{{ $employee->id }}" @if($employee->id == $emp->id) selected @endif>{{ $employee->fname }}
                                            {{ $employee->mname }} {{ $employee->lname }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>
                        </div>
                        <div class="form-group" id="insurancecompanyid_add" style="display:none;">
                            <div class="">
                                <label class="control-label col-md-2 text-right" style=""><strong>Insurance Company :</strong></label>
                                <div class="col-md-5 px-0">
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
                            <div class="">
                                <label class="control-label col-md-2 text-right" style=""><strong>Customer:</strong></label>
                                <div class="col-md-5 px-0">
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
                                <label class="control-label col-md-2 text-right" style=""><strong>Agent
                                        / Broker:</strong></label>
                                <div class="col-md-5 px-0">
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
                            <div class="">
                                <label class="control-label col-md-2" style=""><strong>Subject:</strong></label>
                                <div class="col-md-10 px-0">
                                    <textarea rows="3" cols="12" class="form-control" name="condescription" required></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="">
                                <label class="control-label col-md-2" style=""><strong>Detail:</strong></label>
                                <div class="col-md-10 px-0">
                                    <textarea rows="3" cols="12" class="form-control" name="connotes"></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- <div class="form-group">
                            <div class="">
                                <label class="control-label col-md-3" style="margin-left: 17% !important;"><strong>&nbsp;</strong></label>
                                <div class="col-md-2" style="">
                                    <input class="btn_new_save btn-primary1" id="recInserts" type="submit" name="submit" value="Save" style="padding:0px !important; width: 78px !important; height:26px !important">
                                </div>
                                <div class="col-md-2" style="margin-left: -5% !important;">
                                    <a class="btn_new_cancel" data-dismiss="modal" style="padding:0px !important; width:78px !important; height:26px !important">Cancel</a>
                                </div>
                            </div>
                        </div> -->


                    </div>
                    <div class="modal-footer"style="padding-top: 0;">
                        <div class="btn-box">
                            <ul>
                                <li><input class="btn_new_save " id="recInserts" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li>
                                <li><a class="btn_new_cancel" data-dismiss="modal" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Cancel</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                
            </div>

        </form>
    </div>
</div>
<!-- Modal Convesation End-->

<div id="myModalcustomershseetedit" class="modal fade" role="dialog" style="z-index: 1050;">
    <div class="modal-dialog" style="width:900px;">
        <form method="post" id="saveConversation" action="{{ route('agentupdatecoversationsheetedit') }}" class="form-horizontal" enctype="multipart/form-data">
            {{ csrf_field() }}
            <input type="hidden" name="cs_id" id="connotes_id" value="">
            <!-- Modal content-->
            <div class="modal-content" style="width:900px;">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Edit Conversation Sheet</h4>
                </div>
                <div class="modal-body" style="width:900px;">
                    <div style="max-width:700px; margin:0px auto;">
                        <div class="row mt-3" style="margin-top:20px;">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="row">
                                        <label class="control-label col-md-5 text-right" style="padding-right:28px!important;"><strong>Date:</strong></label>
                                        <div class="col-md-5" style="padding-left:2px!important; padding-right:0px!important">
                                            <!--<input type="text" class="form-control effective_date2"/>-->
                                            <input type="text" name="date" id="con_date" class="form-control" value="{{ date('m/d/Y') }}" placeholder="Date" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <div class="row">
                                        <label class="control-label col-md-3 text-right" style="padding-left: 0px; padding-right: 25px!important;"><strong>Day:</strong></label>
                                        <div class="col-md-7" style="padding-right: 0px!important; padding-left: 0px;">
                                            <input type="text" name="day" id="con_day" class="form-control" placeholder="Day" value="{{ date('l') }}" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="row">
                                        <label class="control-label col-md-3"><strong>Time:</strong></label>
                                        <div class="col-md-8" style="width: 174px;">
                                            <input type="text" name="time" id="con_time" class="form-control" value="{{ date('g:i a') }}" placeholder="Time" readonly>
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
                                            <select class="form-control fsc-input type_users" name="type_user" id="type_user_edit_conversation" disabled>
                                                <option>Select</option>
                                                <option value="EE-User">Employee / User</option>
                                                <option value="Insurance Company">Insurance Company</option>
                                                <option value="Customer">Customer</option>
                                                <option value="Agent/Broker">Agent / Broker</option>
                                            </select>
                                            <input type="hidden" id="edittype_user_edit_conversation" name="edittype_user_edit_conversation" value>
                                        </div>
                                        @if ($errors->has('type_user'))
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
                                    <div class="col-md-6">
                                        <div class="">
                                            <select class="form-control" name="conrelatedname" id="conrelatedname_edit_conversation" required>
                                                <option value="">Select</option>
                                                @foreach (DB::table('relatednames')->get() as $relatedNames)
                                                <option value="{{ $relatedNames->relatednames }}">
                                                    {{ $relatedNames->relatednames }}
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
                                    <div class="col-md-1" style="padding-left:6px; margin-top:3px; display: flex;">
                                        <a class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModal" class="redius"><i class="fa fa-plus"></i></a> &nbsp;&nbsp;&nbsp;
                                        <a class="btn btn-primary modalConveration" data-toggle="modal" data-target="#basicExampleModal3" class="redius"><i class="fa fa-minus"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group" id="employeeuserid_ins" style="display:none;">
                            <div class="row">
                                <label class="control-label col-md-3 text-right" style="width:100px;"><strong>EE-User:</strong></label>
                                <div class="col-md-5">
                                    <select class="form-control" name="employeeuserid" id="employeeuserid" disabled>
                                        <option value="">Select</option>

                                        <option value="{{ $emp->id }}" selected>{{ $emp->fname }}
                                            {{ $emp->lname }}
                                        </option>

                                    </select>
                                    <input type="hidden" id="employeeuserid" name="employeeuserid" value>
                                </div>

                            </div>
                        </div>
                        <input type="hidden" id="editemployeeuserid" name="editemployeeuserid" value>
                        <div class="form-group" id="insurancecompanyid_ins" style="display:none;">
                            <div class="row">
                                <label class="control-label col-md-3 text-right" style="width:100px;"><strong>Insurance Co. &nbsp;:</strong></label>
                                <div class="col-md-5">
                                    <select class="form-control" name="insurancecompanyid" id="editinsurancecompanyid">
                                        <option value="">Select</option>

                                    </select>
                                    <input type="hidden" id="editinsurancecompanyid" name="editinsurancecompanyid" value>
                                </div>

                            </div>
                        </div>
                        <div class="form-group" id="customerid_ins" style="display:none;">
                            <div class="row">
                                <label class="control-label col-md-3 text-right" style="width:100px;"><strong>Customer:</strong></label>
                                <div class="col-md-5">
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
                        <input type="hidden" id="editcustomerid" name="editcustomerid" value>
                        <div class="form-group" id="agentbrokerid_ins" style="display:none;">
                            <div class="row">
                                <label class="control-label col-md-3 text-right" style="width:100px;"><strong>Agent
                                        / Broker:</strong></label>
                                <div class="col-md-5">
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
                        <input type="hidden" id="editagentbrokerid" name="editagentbrokerid" value>
                        <!--<input type="hidden" id="editinsurancecompanyid" name="editinsurancecompanyid" value>-->
                        <!--<input type="hidden" id="editcustomerid" name="editcustomerid" value>-->
                        <!--<input type="hidden" id="editagentbrokerid" name="editagentbrokerid" value>-->

                        <div class="form-group">
                            <div class="row">
                                <label class="control-label col-md-3" style="width:100px; text-align:right; padding-left:0px!important;"><strong>Subject:</strong></label>
                                <div class="col-md-9">
                                    <textarea rows="3" cols="12" class="form-control" id="condescription_edit" name="condescription" required></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="row">
                                <label class="control-label col-md-3" style="width:100px; text-align:right; padding-left:0px!important;"><strong>Detail:</strong></label>
                                <div class="col-md-9">
                                    <textarea rows="3" cols="12" class="form-control" id="connotes_edit" name="connotes"> </textarea>

                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="row">
                                <label class="control-label col-md-3" style="width:100px; text-align:right; padding-left:0px!important;"><strong>&nbsp;</strong></label>
                                <div class="col-md-2">
                                    <input class="btn_new_save btn-primary1" id="recInserts" type="submit" name="submit" value="Save">
                                </div>
                                <div class="col-md-2">
                                    <a class="btn_new_cancel" data-dismiss="modal">Cancel</a>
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

<!--Modal Notes Start-->
<div id="myModalnotesedit" class="modal fade" role="dialog" style="z-index: 1050;">
    <div class="modal-dialog" style="width:900px;">
        <form method="post" id="saveNotes" action="{{ route('agentupdatenotesheet') }}" class="form-horizontal" enctype="multipart/form-data">
            {{ csrf_field() }}

            <input type="hidden" name="edit_notes_id" id="edit_notes_id" value="">
            <!-- Modal content-->
            <div class="modal-content" style="width:900px;">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title"> Note</h4>
                </div>
                <div class="modal-body" style="width:900px;">
                    <div style="max-width:700px; margin:0px auto;">
                        <div class="row mt-3" style="margin-top:20px;">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="row">
                                        <label class="control-label col-md-5 text-right" style="padding-right:28px!important;"><strong>Date:</strong></label>
                                        <div class="col-md-6" style="padding-left:12px!important; padding-right:0px!important;">
                                            <!--<input type="text" class="form-control effective_date2"/>-->
                                            <input type="text" name="notedate" id="note_date" class="form-control" value="{{ date('m/d/Y') }}" placeholder="Date" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="row">
                                        <label class="control-label col-md-4 text-right" style="padding-right:15px;"><strong>Day:</strong></label>
                                        <div class="col-md-6" style=" padding-right:0px!important; padding-left:0px!important;">
                                            <input type="text" name="noteday" id="note_day" class="form-control" placeholder="Day" value="{{ date('l') }}" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="row">
                                        <label class="control-label col-md-3"><strong>Time:</strong></label>
                                        <div class="col-md-5" style="padding-right:0px!important;">
                                            <input type="text" name="notetime" id="note_time" class="form-control" value="{{ date('g:i a') }}" placeholder="Time" readonly>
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
                                            <select class="form-control fsc-input" name="notetype_user" id="note_type_user_edit" disabled>
                                                <option>Select</option>
                                                <option value="EE-User">Employee / User</option>
                                                <option value="Insurance Company">Insurance Company</option>
                                                <option value="Customer">Customer</option>
                                                <option value="Agent/Agency">Agent / Agency</option>
                                            </select>
                                            <input type="hidden" id="editnote_type_user_edit" name="editnote_type_user_edit" value>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="form-group{{ $errors->has('notesrelated') ? ' has-error' : '' }}  col-md-7">
                                <div class="row">
                                    <label class="control-label col-md-4 text-right"><strong>Related to
                                            :</strong></label>
                                    <div class="col-md-6">
                                        <div class="">
                                            <select class="form-control" name="noterelated" id="note_relatedname_edit" required>
                                                <option>Select</option>
                                                @foreach ($notesRelated as $notesRelated)
                                                <option value="{{ $notesRelated->notesrelated }}">
                                                    {{ $notesRelated->notesrelated }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @if ($errors->has('notesrelated'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('notesrelated') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                    <div class="col-md-1" style="padding-left:6px; margin-top:3px; padding-right:0px; text-align:right; display: flex;">
                                        <a href="#" class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModalNotes" class="redius"><i class="fa fa-plus"></i></a>&nbsp;&nbsp;&nbsp;
                                        <a href="#" class="btn btn-primary modalsubjects" data-toggle="modal" data-target="#basicExampleModal4" class="redius"><i class="fa fa-minus"></i></a>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="form-group" id="noteemployeeuserid">
                            <div class="row">
                                <label class="control-label col-md-3 text-right" style="width:109px;"><strong>EE-User:</strong></label>
                                <div class="col-md-5">
                                    <select class="form-control" name="noteemployeeuserid" id="editnoteemployeeuseriddrop" disabled>
                                        <option>Select</option>
                                        @foreach ($listemployeeuser as $employee)
                                        <option value="{{ $employee->id }}">{{ $employee->fname }}
                                            {{ $employee->mname }} {{ $employee->lname }}
                                        </option>
                                        @endforeach
                                    </select>
                                    <input type="hidden" id="editnoteemployeeuserid" name="editnoteemployeeuserid" value>
                                </div>

                            </div>
                        </div>
                        <input type="hidden" id="editnoteinsurancecompanyid" name="editnoteinsurancecompanyid" value>
                        <input type="hidden" id="editnotecustomerid" name="editnotecustomerid" value>
                        <input type="hidden" id="editnoteagentbrokerid" name="editnoteagentbrokerid" value>


                        <div class="form-group">
                            <div class="row">
                                <label class="control-label col-md-3" style="width:110px; text-align:right; padding-left:0px!important;"><strong>Types
                                        of Note:</strong></label>
                                <div class="col-md-5">
                                    <select class="form-control" name="notesrelatedcat" id="editnotesrelatedcat" required>
                                        <option>Permenant Note</option>
                                        <option>Temporary Note</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="row">
                                <label class="control-label col-md-3" style="width:110px; text-align:right; padding-left:0px!important;"><strong>Note:</strong></label>
                                <div class="col-md-9" style="padding-right:10px;">
                                    <textarea rows="3" cols="12" class="form-control" id="types_of_notes_edit" name="notes"> </textarea>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="row">
                                <label class="control-label col-md-3" style="width:110px; text-align:right; padding-left:0px!important;"><strong>&nbsp;</strong></label>
                                <div class="col-md-2">
                                    <input class="btn_new_save btn-primary1" id="recInsert2" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important">
                                </div>
                                <div class="col-md-2">
                                    <a class="btn_new_cancel" data-dismiss="modal" style="padding:0px !important; width:78px !important; height:26px !important">Cancel</a>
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
<div class="modal fade" id="basicTeamModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">



    <div class="modal-dialog" role="document">



        <div class="modal-content">



            <div class="modal-header">



                <h4 class="modal-title" id="exampleModalLabel">Nickname </h4>



                <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">



                    <span aria-hidden="true">&times;</span>



                </button>



            </div>



            <form action="" method="post" id="ajax">



                {{ csrf_field() }}



                <div class="modal-body" style="width: 100%;">
                    <div class="form-group">
                        <div class="col-md-11">
                            <input type="text" id="newopt" name="newopt" class="form-control" placeholder="Nickname"  style="">
                        </div>
                        <div class="col-lg-1 purchase_estimate_date-asterisknewopt error input-group" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i></div>
                    </div>
                </div>

                
                <div class="modal-footer">

                    <div class="btn-box">
                        <ul>
                            <li><input class="btn_new_save " id="addopt" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li>
                            <li><a class="btn_new_cancel" data-dismiss="modal" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Cancel</a></li>
                        </ul>
                    </div>

                </div>


                <!-- <div class="modal-footer" style="text-align: center;" style="margin-left: 36.5%;display:flex;">



                    <button type="button" id="addopt" class="btn_new_save" style="margin-left: 199px;width:78px !important; padding:0px !important; height:26px !important">Save</button>



                    <button type="button" class="btn_new_cancel" data-dismiss="modal" style="margin-left: 291px;margin-top: -47px;width:78px !important; height:26px !important; padding:0px !important">Close</button>



                </div> -->



            </form>



        </div>



    </div>



</div>
<div class="modal fade" id="basicTeamListModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">



    <div class="modal-dialog" role="document">



        <div class="modal-content">



            <div class="modal-header" style="background:#038ee0;">



                <h4 class="modal-title" id="exampleModalLabel" style="text-align:center;">Nickname 
                    <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">



                        <span aria-hidden="true">&times;</span>



                    </button>



                </h4>



            </div>



            <div class="modal-body" style="width:100%">



                <div class="curency curency_ref" id="div">


                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                        <div class="table-responsive">

                            <table class="table table-bordered" id="sampleTable3categroy">

                                <thead>

                                    <tr>
                                        <th>Nickname</th>
                                    </tr>

                                </thead>

                                <tbody>
                                    @foreach ($team as $teams)
                                    <tr>
                                        <td>
                                            <div id="cur_" class="col-md-12" style="border:1px solid;background:#e1fffc;">



                                                <div class="col-md-12" style="margin-top: 7px;margin-bottom:5px;">



                                                    <?php $team_count = DB::table('teams')

                                                        ->where('team', '=', $teams->id)

                                                        ->get();



                                                    if (count($team_count) > 0) {

                                                        $style = ' display: none;';
                                                    } else {

                                                        $style = '';
                                                    }



                                                    ?>



                                                    <a class="" style="color:#000; " id="{{ $teams->id }}">{{ $teams->team }}</a>



                                                    <a class="delete btn-action btn-delete pull-right" style="color:#000; <?= $style ?>" id="{{ $teams->id }}"><i class="fa fa-trash"></i></a>



                                                </div>



                                            </div>
                                        </td>
                                    </tr>

                                    @endforeach
                                </tbody>
                            </table>

                        </div>

                    </div>

                </div>

            </div>

            <div class="modal-footer" style="text-align:center;">

                <button type="button" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;" class="btn btn-secondary btn_new_cancel" data-dismiss="modal">Close</button>
                
            </div>

        </div>
        <!--Modal Notes End-->
        <script>
            $(document).ready(function() {
                //group add limit
                var maxGroup = 120;
                count = 0;
                var x = 1; //Initial field counter is 1

                var maxGroup = 120;
                //add more fields group
                $(".ad").click(function() {


                    var a = $("#ad").val();
                    if (a === '') {
                        a = {
                            {
                                count($review1) + 2
                            }
                        };
                    } else {
                        a = parseInt(a) + 1;
                    }
                    if (x < maxGroup) {
                        $('body').find('.input_fields_wrap:last').after('<div class="input_fields_wrap">' +
                            '<div class="form-tab">' +
                            '<input name="review[' + a +
                            '][review_id]" placeholder="Expire Date" value="0" type="hidden" id="" class="form-control">' +
                            '<label class="col-md-3">First Review Days :</label>' +
                            '<div class="col-md-6">' +
                            '<div class="row">' +
                            '<div class="col-md-4">' +
                            '<div class="dropdown">' +
                            '<input type="text" class="form-control first_rev_day" name="review[' + a +
                            '][first_rev_day1]" data-id="' + a + '" id="first_rev_day' + a +
                            '" value="" onkeypress="return isNumberKey(event)" maxlength="3" >' +
                            '</div>' +
                            '</div>' +
                            '<div class="col-md-4">' +
                            '<label class="col-md-12">First Review Date :</label>' +
                            '</div>' +
                            '<div class="col-md-4">' +
                            '<div class="dropdown">' +
                            '<input name="review[' + a +
                            '][reviewmonth1]" type="text" value="" id="reviewmonth' + a +
                            '" class="form-control reviewmonth" readonly="readonly">' +
                            '</div>' +
                            '</div>' +
                            '</div>' +
                            '</div>' +
                            '<div class="col-md-1">' +
                            '<a href="javascript:void(0)" class="btn btn-danger remove pull-right"><i class="fa fa-trash-o" aria-hidden="true"></i> </a>' +
                            '</div>' +
                            '</div>' +

                            '<div class="form-tab">' +
                            '<label class="col-md-3">Comments :</label>' +
                            '<div class="col-md-6">' +
                            '<div class="row">' +
                            '<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">' +
                            '<textarea name="review[' + a +
                            '][hiring_comments1]" id="hiring_comments" rows="1" class="form-control"></textarea>' +
                            '</div>' +
                            '</div>' +
                            '</div>' +

                            '</div>' +
                            '</div>'); //Add field html

                        $('#ad').val(a);

                        //            x++; //Increment field counter
                    }


                    //           count += 1;// alert( count);
                    //         var aa = $('body').find('.input_fields_wrap').length; 
                    //         if(count > aa)
                    //         { //alert();
                    //          //$('.input_fields_wrap').css('display', 'block');
                    //           if($('body').find('.input_fields_wrap').length < maxGroup){
                    //               var fieldHTML = '<div class="input_fields_wrap" style="display:block">'+$(".input_fields_wrap_1").html()+'</div>';
                    //               console.log(fieldHTML);
                    //               $('body').find('.input_fields_wrap:last').after(fieldHTML);
                    //           }else{
                    //               alert('Maximum '+maxGroup+' Persons are allowed.');
                    //           }
                    //         }
                    //         else
                    //         {
                    //             $('.input_fields_wrap').css('display', 'block');
                    //         }
                });
                //remove fields group
                $("body").on("click", ".remove", function() {
                    $(this).parents(".input_fields_wrap").remove();
                });
                $(document).on('click', '#update_email', function() {
                    var email = $('#email').val();
                    var old_email = "{{$emp->email}}";
                    if (old_email == email) {
                        $('#alertss11').modal('show');
                    } else {
                        $.ajax({
                            type: "post",
                            url: "{{ route('employee.updateemail', $emp->id) }}",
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
            });
        </script>

        <script type="text/javascript">
            function checkemail1() {
                var email = document.getElementById("email").value;
                //alert(client_id);
                if (email) {
                    $.ajax({
                        type: 'get',
                        url: '{!! URL::to(' / getemail ') !!}',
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
            $("#mobile_no").mask("(999) 999-9999");
            $(".usapfax").mask("(999) 999-9999");
            //$("#ext1").mask("99999");
            $("#ezipcode").mask("99999");
            $("#etelephone1").mask("(999) 999-9999");
            $("#etelephone2").mask("(999) 999-9999");
            // $("#efax").mask("(999) 999-9999");
        </script>

        <script>
            $(document).ready(function() {
                var id = $(".countryId").val();
                if (id == 'USA') {
                    $(".phone").mask("(999) 999-9999");

                    $("#telephone1").mask("(999) 999-9999");
                    $("#telephone2").mask("(999) 999-9999");

                    $("#fax").mask("(999) 999-9999");
                    $("#Zip").mask("99999");
                    // $("#ext1").mask("99999");
                    // $("#ext2").mask("99999");
                } else if (id == 'IND') {
                    $("#telephone1").mask("99999 99999");
                    $("#telephone2").mask("99999 99999");

                    $("#fax").mask("99999 99999");
                    $("#Zip").mask("999999");
                    // $("#ext1").mask("999999");
                    // $("#ext2").mask("999999");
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
                        $("#Zip").mask("99999");
                       

                    } else if (id == 'IND') {
                        $("#telephone1").mask("99999 99999");
                        $("#telephone2").mask("99999 99999");
                        $("#fax").mask("999 999 9999");
                        $("#Zip").mask("999999");
                        // $("#ext1").mask("999999");
                        // $("#ext2").mask("999999");

                    }
                });
            });



            var dat2 = $('#ext1').val();
            $('#telephone_type1').on('change', function() {
                if (this.value == 'Office') {
                    document.getElementById('ext1').removeAttribute('readonly');
                    $('#ext1').val();
                } else {
                    document.getElementById('ext1').readOnly = true;
                    $('#ext1').val('');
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
        </script>
        <script>
            var dat2 = $('#eext1').val({
                {
                    $emp - > eext1
                }
            });
            $('#eteletype1').on('change', function() {
                if (this.value == 'Office') {
                    document.getElementById('eext1').removeAttribute('readonly');
                    $('#eext1').val({
                        {
                            $emp - > eext1
                        }
                    });
                } else {
                    document.getElementById('eext1').readOnly = true;
                    $('#eext1').val('');
                }
            })
        </script>
        <script>
            var dat2 = $('#eext2').val({
                {
                    $emp - > eext2
                }
            });
            $('#eteletype2').on('change', function() {
                if (this.value == 'Office') {
                    document.getElementById('eext2').removeAttribute('readonly');
                    $('#eext2').val({
                        {
                            $emp - > eext2
                        }
                    });
                } else {
                    document.getElementById('eext2').readOnly = true;
                    $('#eext2').val('');
                }
            })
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
            $(document).ready(function() {
                var dateInput = $('input[name="hiremonth"]'); // Our date input has the name "date"
                var container = $('.bootstrap-iso form').length > 0 ? $('.bootstrap-iso form').parent() : 'body';
                $("#rehire_section").hide();
                $('#hiremonth').datepicker({
                    format: 'mm/dd/yyyy',
                    container: container,
                    todayHighlight: true,
                    autoclose: true,
                    //startDate: new Date() // <-- THIS WORKS
                }).on('changeDate', function(selected) {
                    console.log(selected);
                    $("#effective_date").val($('#hiremonth').val());
                    $("#reviewdate_1").val($('#hiremonth').val());
                    console.log($('#hiremonth').datepicker('getDate'));
                    // var minDate = new Date(selected.date.valueOf());
                    var minDate = $('#hiremonth').datepicker('getDate');
                    var todayDate = new Date();
                    $('#termimonth').datepicker('setStartDate', minDate);
                    $('#effective_date').datepicker('setStartDate', minDate);
                    $('#reviewdate_1').datepicker('setStartDate', minDate);
                });

                $('#termimonth').datepicker({
                    format: 'mm/dd/yyyy',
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
                        $("#rehire_section").show();
                    }
                });

                $('#rehiremonth').datepicker({
                    format: 'mm/dd/yyyy',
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
                    format: 'mm/dd/yyyy',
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
                $('#termimonth').blur(function() {
                    if ($('#termimonth').val() == "") {
                        $("#rehire_section").hide();
                        $("#rehiremonth").val('');
                        $("#rehireyear").val('');
                        $("#rh_note").val('');
                    }
                });
                var from_year = 2021;
                const today_date = new Date();
                var to_year = today_date.getFullYear() + 1;
                var tax_withhold_year = "@if($taxWhInfoDataLast) {{$taxWhInfoDataLast->year_wh}} @endif";
                $("#year_wh").html('');
                var $option = $('<option value="">Select</option>');
                $("#year_wh").append($option);
                for (var x = from_year; x <= to_year; x++) {
                    console.log(x);
                    var selected = '';
                    if (tax_withhold_year == x) {
                        selected = 'selected';
                    }
                    $option = $('<option value="' + x + '" ' + selected + '>' + x + '</option>');
                    $("#year_wh").append($option);
                }

                // $('#pay_scale').change(function(){
                //     $(this).val(parseFloat($(this).val()).toFixed(2));
                // });
                // $('#pay_scale').change();
                $(".review_effective_date").datepicker({
                    format: 'mm/dd/yyyy',
                    todayHighlight: true,
                    autoclose: true,
                    //startDate: new Date() // <-- THIS WORKS
                });
                $(".rev_date").datepicker({
                    format: 'mm/dd/yyyy',
                    todayHighlight: true,
                    autoclose: true,
                    //startDate: new Date() // <-- THIS WORKS
                });
            });

            Date.prototype.addDays = function(days) {
                var date = new Date(this.valueOf());
                date.setDate(date.getDate() + days);
                return date;
            }

            function setNextReviewDate(event) {
                console.log($(event).val());
                var next_review_days = parseInt($(event).val());
                if (next_review_days > 0) {
                    console.log($(event).parent().prev().datepicker('getDate'));
                    let review_date_value = $(event).parent().prev().datepicker('getDate');
                    var review_date = new Date(review_date_value);
                    console.log(review_date);
                    var next_review_date = review_date.addDays(next_review_days);
                    console.log(next_review_date);
                    var next_date = next_review_date.getDate();
                    var next_month = next_review_date.getMonth() + 1;
                    var next_year = next_review_date.getFullYear();

                    console.log(next_month)

                    if (next_date.toString().length == 1) {
                        next_date = '0' + next_date
                    }

                    if (next_month.toString().length == 1) {
                        next_month = '0' + next_month
                    }
                    var next_review_date_set = next_month + '/' + next_date + '/' + next_year;
                    $(event).parent().next().find('input').val(next_review_date_set);
                } else {
                    alert("Please enter Next Review Days");
                    $(event).parent().next().find('input').val('');
                }
            }

            var counter = {
                {
                    count($employee_review) + 1
                }
            };
            var counter_display = {
                {
                    (count($employee_review) > 0) ? count($employee_review): 1
                }
            };

            function addReviewBody() {

                var review_html = "<tr>";
                // review_html += '<td style="text-align:center;"></td>';
                review_html += '<input type="hidden" name="review_info[' + counter + '][id]" value=""/>';
                review_html += '<td style="text-align:center;">' + counter_display + '</td>';
                review_html += '<td><input type="text" name="review_info[' + counter + '][date]" class="form-control review_date_1 datepicker rev_date" required=""></td>';

                review_html += '<td><input type="text" name="review_info[' + counter + '][day]" class="form-control review_day_1 text-center" required="" onblur="return setNextReviewDate(this)"></td>';
                review_html += '<td><input type="text" readonly="" name="review_info[' + counter + '][next_review_date]" class="form-control next_review_date_1"></td>';
                review_html += '<td><span class="input-symbol-percent"><input type="text" name="review_info[' + counter + '][rate]" class="form-control pay_review_scale_1 number_format text-center"></span></td>';
                review_html += '<td><input type="text" name="review_info[' + counter + '][effective_date]" class="form-control review_effective_date text-center datepicker"></td>';
                review_html += '<td><textarea cols="40" name="review_info[' + counter + '][comments]" rows="1" class="form-control review_comments_1"></textarea></td>';
                review_html += '<td><a onclick="removeReviewBody(this)" href="javascript:void(0)" role="button" class="btn btn-danger" title="Remove"><span class="glyphicon glyphicon-minus" aria-hidden="true"></span></a></td>';
                review_html += '</tr>';
                $("#reviewinfoBody").append(review_html);

                $(".rev_date").datepicker({
                    format: 'mm/dd/yyyy',
                    todayHighlight: true,
                    autoclose: true,
                    //startDate: new Date() // <-- THIS WORKS
                });
                $(".review_effective_date").datepicker({
                    format: 'mm/dd/yyyy',
                    todayHighlight: true,
                    autoclose: true,
                    //startDate: new Date() // <-- THIS WORKS
                });
                counter++; //increment counter variable
                counter_display++;
            }

            function removeReviewBody(event) {
                console.log($(event).parent().parent().remove());
                counter--;
                counter_display--;
            }
            $(document).ready(function() {
                var dateInput = $('input[name="month"]'); // Our date input has the name "date"
                var container = $('.bootstrap-iso form').length > 0 ? $('.bootstrap-iso form').parent() : 'body';
                dateInput.datepicker({
                    format: 'M/dd/yyyy',
                    container: container,
                    todayHighlight: true,
                    autoclose: true
                    //startDate: truncateDate(new Date()) // <-- THIS WORKS
                });
                $('#month').datepicker('setStartDate');
                // <-- SO DOES THIS
            });
        </script>
        <script>
            $(document).ready(function() {
                $(document).on('change', '.category', function() {
                    //console.log('htm');
                    var id = $(this).val();
                    //alert(id);
                    $.get('{!! URL::to('
                        getBranch1 ') !!}?id=' + id,
                        function(data) {
                            $('#branch_name').empty();
                            $.each(data, function(index, subcatobj) {
                                $('#branch_name').val(subcatobj.branchname);
                            })
                        });
                });
            });
        </script>
        <script>
            jQuery.fn.getNum = function() {
                var val = $.trim($(this).val());
                if (val.indexOf(',') > -1) {
                    val = val.replace(',', '.');
                }
                var num = parseFloat(val);
                var num = num.toFixed(2);
                if (isNaN(num)) {
                    num = '';
                }
                return num;
            }

            $(function() {
                $('#additional_withholding,#additional_withholding_1,#additional_withholding_2').blur(function() {
                    $(this).val($(this).getNum());
                });
            });
        </script>
        <script>
            $(document).ready(function() {
                //group add limit
                var x = 1; //Initial field counter is 1

                var maxGroup = 120;
                //add more fields group
                $(".addMore").click(function() {

                    var a = $("#addMore").val();
                    if (a === '') {
                        a = {
                            {
                                count($info) + 1
                            }
                        };
                    } else {
                        a = parseInt(a) + 1;
                    }
                    if (x < maxGroup) {
                        $('body').find('.fieldGroup:last').after('<div class="fieldGroup">' +
                            '<div class="">' +
                            '<input type="hidden" class="col-md-3" name="salary[' + a +
                            '][employee_pay]" id="employee_pay" value="0">' +
                            '<div class="form-tab">' +
                            '<label class="col-md-3">Pay Rate  : </label>' +
                            '<div class="col-md-6">' +
                            '<div class="row">' +
                            '<div class="col-md-4">' +
                            '<div class="dropdown" style="margin-top: 1%;">' +
                            '<input name="salary[' + a +
                            '][pay_scale]" value="" type="text" id="pay_scale" class="form-control" onkeypress="return isNumberKey(event)" maxlength="3" />' +
                            '</div>' +
                            '</div>' +
                            '<label class="col-md-4">Effective Date : </label>' +
                            '<div class="col-md-4">' +
                            '<input name="salary[' + a +
                            '][effective_date]" value="" readonly  type="text" id="effective_date" class="form-control date_Picker" />' +
                            '</div>' +
                            '</div>' +
                            '</div>' +
                            '<div class="col-md-3">' +
                            '<div class="row">' +
                            '<div class="col-md-7">' +
                            '<a href="javascript:void(0)" class="btn btn-danger remove pull-right"><i class="fa fa-trash-o" aria-hidden="true"></i></a>' +
                            '</div>' +
                            '</div>' +
                            '</div>' +
                            '</div>' +
                            '<div class="form-tab">' +
                            '<label class="col-md-3">Note :</label>' +
                            '<div class="col-md-6">' +
                            '<div class="row">' +
                            '<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">' +
                            '<textarea id="fields" name="salary[' + a +
                            '][fields]" class="form-control"></textarea>' +
                            '</div>' +
                            '</div>' +
                            '</div>' +
                            '</div>' +
                            '</div>' +
                            '</div>'); //Add field html
                        $('#addMore').val(a);
                        //            x++; //Increment field counter
                    }
                    //           if($('body').find('.fieldGroup').length < maxGroup){
                    //               var fieldHTML = '<div class="fieldGroup">'+$(".fieldGroupCopy").html()+'</div>';
                    //               $('body').find('.fieldGroup:last').after(fieldHTML);
                    //               maxGroup++;
                    //           }else{
                    //               alert('Maximum '+maxGroup+' Persons are allowed.');
                    //           }
                });

                //remove fields group
                $("body").on("click", ".remove", function() {
                    $(this).parents(".fieldGroup").remove();
                });
            });
        </script>

        <script type="text/javascript">
            function isNumberKey(evt) {
                var charCode = (evt.which) ? evt.which : event.keyCode
                console.log(charCode);
                if (charCode == 46) {
                    return true;
                }
                if (charCode > 31 && (charCode < 48 || charCode > 57))
                    return false;
                return true;
            }
        </script>
        <script type="text/javascript">
            $(function() {
                $('#effective_date').datepicker({
                    // changeMonth: true,
                    // changeYear: true,
                    format: 'mm/dd/yyyy'
                })
                $('#reviewdate_1').datepicker({
                    // changeMonth: true,
                    // changeYear: true,
                    format: 'mm/dd/yyyy'
                })
                /*$(document).on("click", ".date_Picker", function() {
                    $(this).datepicker({
                        changeMonth: true,
                        changeYear: true,
                        format: 'mm/dd/yyyy'
                    }).datepicker("show");
                });*/
            });
        </script>

        <!--<script>
        $(document).ready(function() {
            //group add limit
            var maxGroup = 120;

            //add more fields group
            $(".ad").click(function() {
                if ($('body').find('.review').length < maxGroup) {
                    var fieldHTML = '<div class="review">' + $(".fieldGroupCopy-3").html() + '</div>';
                    $('body').find('.review:last').after(fieldHTML);
                } else {
                    alert('Maximum ' + maxGroup + ' Persons are allowed.');
                }
            });

            //remove fields group
            $("body").on("click", ".remove", function() {
                $(this).parents(".review").remove();
            });
        });
    </script>-->

        <script>
            $(document).ready(function() {

                //group add limit
                var maxGroup = 120;

                //add more fields group
                $(".add").click(function() {
                    if ($('body').find('.responsibility').length < maxGroup) {
                        var fieldHTML = '<div class="responsibility">' + $(".fieldGroupCopy-2").html() +
                            '</div>';
                        $('body').find('.responsibility:last').after(fieldHTML);
                    } else {
                        alert('Maximum ' + maxGroup + ' Persons are allowed.');
                    }
                });

                //remove fields group
                $("body").on("click", ".remove", function() {
                    $(this).parents(".responsibility").remove();
                });
            });
        </script>
        <script>
            $(document).ready(function() {
                //group add limit
                var maxGroup = 120;
                //add more fields group
                $(".add1").click(function() {
                    if ($('body').find('.responsibility-8').length < maxGroup) {
                        var fieldHTML = '<div class="responsibility-8">' + $(".fieldGroupCopy-8").html() +
                            '</div>';
                        $('body').find('.responsibility-8:last').after(fieldHTML);
                    } else {
                        alert('Maximum ' + maxGroup + ' Persons are allowed.');
                    }
                });
                //remove fields group
                $("body").on("click", ".remove", function() {
                    $(this).parents(".responsibility-8").remove();
                });
            });
        </script>
        <script>
            //    $(document).ready(function(){
            //        $(".first_rev_day").change(function(){
            //          alert('fd');return;  
            //        });
            //$('#first_rev_day').on('keyup',function(){
            //        var hiremonth = $('#hiremonth').val();
            //        var reset1 = parseInt($('#first_rev_day').val()); //alert(reset);
            //        var t = new Date(hiremonth); 
            //      t.setDate(t.getDate() + reset1);
            //      var month = "0"+(t.getMonth()+1);
            //      var date = "0"+t.getDate();
            //      const monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "June","July", "Aug", "Sept", "Oct", "Nov", "Dec"];
            //      const d = new Date();
            //    month = month.slice(-2);
            //    date = date.slice(-2);
            //    var date = monthNames[t.getMonth()]+"-"+date+"-"+t.getFullYear();
            //    if(reset1=='')
            //    {
            //        $('#reviewmonth').empty();
            //    }
            //    else
            //    {
            //        $('#reviewmonth').val(date);
            //    }
            //        });
            var count = 0;
            $(document).on('change', '.first_rev_day', function() {
                if ($(this).attr('id') == 'first_rev_days0') {
                    var hiremonth = $('#hiremonth').val();
                    var resetReview = parseInt($(this).val());
                    var t = new Date(hiremonth);
                    t.setDate(t.getDate() + resetReview);
                    var month = "0" + (t.getMonth() + 1);
                    var date = "0" + t.getDate();
                    const monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "June", "July", "Aug", "Sept", "Oct", "Nov",
                        "Dec"
                    ];
                    const d = new Date();
                    month = month.slice(-2);
                    date = date.slice(-2);
                    var date = monthNames[t.getMonth()] + "-" + date + "-" + t.getFullYear();
                    if (resetReview == '') {
                        document.getElementById("reviewmonths0").empty();
                    } else {
                        document.getElementById("reviewmonths0").value = date;
                    }
                } else {
                    //                console.log();
                    var hiremonth = $('#hiremonth').val();
                    var reset1 = parseInt($(this).val());
                    var t = new Date(hiremonth);
                    t.setDate(t.getDate() + reset1);
                    var month = "0" + (t.getMonth() + 1);
                    var date = "0" + t.getDate();
                    const monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "June", "July", "Aug", "Sept", "Oct", "Nov",
                        "Dec"
                    ];
                    const d = new Date();
                    month = month.slice(-2);
                    date = date.slice(-2);
                    var date = monthNames[t.getMonth()] + "-" + date + "-" + t.getFullYear();
                    if (reset1 == '') {
                        document.getElementById("reviewmonth" + count).empty();
                    } else {
                        //                    if (document.getElementById("reviewmonth"+count) != null) {
                        //                    alert(document.getElementById("reviewmonth"+count).value);
                        $('#reviewmonth' + $(this).attr('data-id')).val(date);
                        //                    document.getElementById("reviewmonth"+count).value = date;
                        //                    alert(document.getElementById("reviewmonth"+count).value);//return;
                        //                    }
                    }
                }

                count++;
            });
            //    });
        </script>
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
                    </div>
                    <div class="modal-body text-center" style="width:100%">
                        <p>Email is updated successfully!</p>
                    </div>
                </div>

            </div>
        </div>
        <!--<div id="alertss" class="modal fade" role="dialog" >
      <div class="modal-dialog">
         Modal content
        <div class="modal-content" style="background-color: #ededed;">
          <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title">Save</h4>
          </div>
          <div class="modal-body">
            <p>Employee record Successfully Updated.</p>
          </div>
          <div class="modal-footer">
            <button data-dismiss="modal" class="btn btn-default" style="background-color: #bfbfbf;">Close</button>
          </div>
        </div>
      </div>
    </div>
    <div id="alertss1" class="modal fade" role="dialog" >
      <div class="modal-dialog">
         Modal content
        <div class="modal-content" style="background-color: #ededed;">
          <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title">Save</h4>
          </div>
          <div class="modal-body">
            <p>Employee record Not Successfully Updated.</p>
          </div>
          <div class="modal-footer">
            <button data-dismiss="modal" class="btn btn-default" style="background-color: #bfbfbf;">Close</button>
          </div>
        </div>

      </div>
    </div>
    <div id="alerts" class="modal fade" role="dialog" >
      <div class="modal-dialog">
         Modal content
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

        @foreach ($taxWhInfoALLData as $whinfo1)
        @if ($whinfo1->fillingstatus == null)
        @else
        <div id="myModalwh_{{ $whinfo1->id }}" class="modal fade">

            <div class="modal-dialog">

                <div class="modal-content">

                    <div class="modal-header">

                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>

                        <h4 class="modal-title">Confirmation</h4>

                    </div>

                    <div class="modal-body">

                        <p>Do you want to lock this record ?</p>

                    </div>

                    <div class="modal-footer"> <a href="{{ route('empwh.empwhlock', $whinfo1->id) }}" class="btn btn-danger">Lock</a>

                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

                    </div>

                </div>

            </div>

        </div>

        <div id="Unlockwh_{{ $whinfo1->id }}" class="modal fade">

            <div class="modal-dialog">

                <div class="modal-content">

                    <div class="modal-header">

                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>

                        <h4 class="modal-title">Confirmation</h4>

                    </div>

                    <div class="modal-body">

                        <p>Are you sure you want to unlock this record ?</p>

                    </div>

                    <div class="modal-footer"> <a href="{{ route('empwh.empwhunlock', $whinfo1->id) }}" class="btn btn-danger">Unlock</a>

                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

                    </div>

                </div>

            </div>

        </div>
        @endif
        @endforeach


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
                var tabLink = $link.attr('href'); //alert(tabLink);
                $('#alerts').modal('hide');
                $('#myTab a[href="' + href + '"]').tab('show');

            });
        </script>

        <script>
            $(function() {
                $('.primary11').click(function() { //alert(newopt);
                    $.ajax({
                        type: "post",
                        url: "{{ route('employee.update', $emp->id) }}",
                        dataType: "json",
                        data: $('#adminform').serialize(),
                        success: function(data) {
                            $('#alerts').modal('hide');
                            $('#alertss').modal('show');
                            var vf = $('#text1').val('');
                            // $("#adminform").load(" #adminform > *");
                        },
                        error: function(data) {
                            $('#alerts').modal('hide');
                            $('#alertss1').modal('show');
                        }
                    });

                    //$('#myModal2').modal('hide');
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

        <script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.js"></script>
        <script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/additional-methods.min.js"></script>
        <script type="text/javascript">
            $(document).ready(function() {
                $('.Req_S').hide();
                let searchParams = new URLSearchParams(window.location.search);
                let tab = searchParams.get('tab');
                if (tab) {
                    if (tab == 'payinfo') {
                        $('#myTab a[href="#3"]').tab('show');
                        $('#update_email').hide();
                    }
                }


                $('.datepicker').datepicker();
                $('.accordion__question').on('click', function() {
                    var content = $(this).next();
                    $('.accordion__answer').not(content).slideUp(400);
                    $('.accordion__question').not(this).removeClass('expanded');
                    $(this).toggleClass('expanded');
                    content.slideToggle(400);
                });
                $('#adminform').validate({ // initialize the plugin
                    rules: {
                        employee_id: {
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
                       /*  zip: {
                            required: true,
                        }, */
                        telephone1: {
                            required: true,
                            //                pattern: /^[+]*[(]{0,9}[0-9]{0,9}[)]{0,9}[-\s\./0-9]*$/,
                        },
                        ext1: {
                            number: true
                        },
                        ext2: {
                            number: true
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
                                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                                'content')
                                        }
                                    });
                                    $.ajax({
                                        type: "POST",
                                        url: "{{ route('employee.emailValidation') }}",
                                        data: {
                                            email: email,
                                            id: id,
                                        },
                                        dataType: "json",
                                        success: function(result, status, xhr) {
                                            if (result['email'] == email) {
                                                $('.emailError').text(
                                                        'The email has already been taken.')
                                                    .show();
                                                $(':button[type="submit"]').prop('disabled',
                                                    true);
                                            } else {
                                                $('.emailError').text('').hide();
                                                $(':button[type="submit"]').prop('disabled',
                                                    false);
                                            }

                                        },
                                    });
                                }
                            },
                        },
                        telephone2: {
                            //                pattern: /^[+]*[(]{0,9}[0-9]{0,9}[)]{0,9}[-\s\./0-9]*$/,
                        },
                        fax: {
                            //                pattern: /^[+]*[(]{0,9}[0-9]{0,9}[)]{0,9}[-\s\./0-9]*$/,
                        },
                        photo: {
                            extension: "jpeg,png,jpg,gif,svg",
                            //              livefilesize: 2097152,
                        },
                    },
                    messages: {
                        address1: {
                            required: "The address1 field is required.",
                        },
                        city: {
                            required: "The city field is required.",
                        },
                        state: {
                            required: "The state field is required.",
                        },
                        /* zip: {
                            required: "The zip field is required.",
                        }, */
                        telephone1: {
                            required: "The telephone1 field is required.",
                            pattern: "Please enter numbers only",
                        },
                        ext1: {
                            number: "Please enter numbers only"
                        },
                        ext2: {
                            number: "Please enter numbers only"
                        },
                        email: {
                            required: "The email field is required.",
                        },
                        photo: {
                            extension: "Only jpeg,png,jpg,gif,svg file is allowed!",
                            //                livefilesize : "file size must be less than 2MB",
                        },
                        telephone2: {
                            pattern: "Please enter numbers only",
                        },
                        fax: {
                            pattern: "Please enter numbers only",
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
                $('input').on('change', function() {
                    var input = $(this).val();
                    var name = $(this).attr('name');

                    if (input) {
                        if (name == 'city' || name == 'state' || name == 'zip') {
                            var city = $('#city').val();
                            var state = $('#state').val();
                            var zip = $('#zip').val();
                            if (city !== '' && state !== '' && zip !== '') {
                                $(this).parent().parent().parent().parent().find('.Req_S').hide();
                            } else {
                                $(this).parent().parent().parent().parent().find('.Req_S').show();
                            }
                        } else if (name == 'telephone1' || name == 'telephone_type1') {
                            var telephone1 = $('#telephone1').val();
                            var telephone_type1 = $('#telephone_type1').val();
                            var ext1 = $('#ext1').val();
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
                        if (name == 'city' || name == 'state' || name == 'zip' || name == 'telephone1' || name == 'telephone_type1') {
                            $(this).parent().parent().parent().parent().find('.Req_S').show();
                        } else {
                            $(this).parent().parent().find('.Req_S').show();
                        }
                    }
                });
                $('textarea').on('change', function() {
                    var input = $(this).val();
                    if (input) {
                        $(this).parent().parent().find('.Req_S').hide();
                    } else {
                        $(this).parent().parent().find('.Req_S').show();
                    }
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
                            $('#state').show();
                            $('#state').html(response.result);
                        }
                    });
                });
                $('select').on('change', function() {
                    var input = $(this).val();
                    var name = $(this).attr('name');
                    if (input) {
                        if (name == 'state') {
                            var city = $('#city').val();
                            var state = $('#state').val();
                            var zip = $('#zip').val();
                            if (city !== '' && state !== '' && zip !== '') {
                                $(this).parent().parent().parent().parent().find('.Req_S').hide();
                            } else {
                                $(this).parent().parent().parent().parent().find('.Req_S').show();
                            }
                        } else if (name == 'telephone_type1') {
                            var telephone1 = $('#telephone1').val();
                            var telephone_type1 = $('#telephone_type1').val();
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
                $(document).on('click', '.toggle-password', function() {
                    $(this).toggleClass("fa-eye fa-eye-slash");
                    var input = $($(this).attr('toggle'));
                    input.attr('type') === 'password' ? input.attr('type', 'text') : input.attr('type',
                        'password')
                });
                <?php

                if ($emp->type !== 'user' && isset($employee_benefits) && $employee_benefits->reg_leave_count != null) {

                ?>

                    $('#regular_leave_section').show();

                <?php

                }

                ?>

                <?php

                if ($emp->type !== 'user' && isset($employee_benefits) && $employee_benefits->sick_leave_count != null) {

                ?>

                    $('#sick_leave_section').show();

                <?php

                }

                ?>

                <?php

                if ($emp->type !== 'user' && isset($employee_benefits) && $employee_benefits->vacation_count != null) {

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
                        $('#con_date').val(data[0]['creattiondate']);
                        $('#con_day').val(data[0]['day']);
                        $('#con_time').val(data[0]['time']);
                        $("#type_user_edit_conversation option[value='" + data[0]['type_user'] + "']").prop("selected",
                            true);
                        $("#conrelatedname_edit_conversation option[value='" + data[0]['conrelatedname'] + "']").prop(
                            "selected", true);
                        $('#condescription_edit').val(data[0]['condescription']);
                        $('#connotes_edit').val(data[0]['connotes']);
                        $('#connotes_id').val(data[0]['id']);
                        $('#editemployeeuserid').val(data[0]['employeeuserid']);
                        $('#editinsurancecompanyid').val(data[0]['insurancecompanyid']);
                        $('#editcustomerid').val(data[0]['customerid']);
                        $('#editagentbrokerid').val(data[0]['agentbrokerid']);
                        $('#employeeuserid').val(data[0]['employeeuserid']);
                        $('#edittype_user_edit_conversation').val(data[0]['type_user']);
                        $("#type_user_edit_conversation").trigger('change');
                        setTimeout(function() {

                            $("#employeeuserid option[value='" + data[0]['employeeuserid'] + "']").prop(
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
                    let url = "{{ route('deletecoversationsheet', ['id' => ':id']) }}";
                    url = url.replace(":id", id);
                    $.ajax({
                        type: "post",
                        url: url,
                        data: {
                            id: id
                        },
                        success: function(data) {
                            location.reload();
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
                    let url = "{{ route('agentdeletenotesheet', ['id' => ':id']) }}";
                    url = url.replace(":id", id);
                    $.ajax({
                        type: "post",
                        url: url,
                        data: {
                            id: id
                        },
                        success: function(data) {
                            location.reload();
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
                    url: "{{ route('editnotesheet') }}",
                    data: {
                        id: id
                    },
                    success: function(data) {
                        //                console.log(data);
                        $('#note_date').val(data['creattiondate']);
                        $('#note_day').val(data['noteday']);
                        $('#note_time').val(data['notetime']);
                        $("#note_type_user_edit option[value='" + data['notetype_user'] + "']").prop("selected",
                            true);
                        $("#note_relatedname_edit option[value='" + data['noterelated'] + "']").prop("selected",
                            true);
                        $('#types_of_notes_edit').val(data['notes']);
                        $('#editnotesrelatedcat').val(data['notesrelatedcat']);
                        $('#edit_notes_id').val(data['id']);
                        $('#editnoteemployeeuserid').val(data['noteemployeeuserid']);
                        $('#editnoteemployeeuseriddrop').val(data['noteemployeeuserid']);
                        $('#editnoteinsurancecompanyid').val(data['noteinsurancecompanyid']);
                        $('#editnotecustomerid').val(data['notecustomerid']);
                        $('#editnoteagentbrokerid').val(data['noteagentbrokerid']);
                        $('#editnote_type_user_edit').val(data['notetype_user']);
                        $("#note_type_user_edit").trigger('change');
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
            $("input[name='telephone1']").keyup(function() {
                $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));
            });
            $("input[name='telephone2']").keyup(function() {
                $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));
            });
            $("input[name='fax']").keyup(function() {
                $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));
            });
        </script>

        <script>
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
                    } else if (thisss == 'Agent/Broker') {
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


                $('#type_user_add').on('change', function() {
                    //otherid,insurancecompanyid,employeeuserid,vendorid
                    //Client,EE-User,Vendor,Other
                    var thisss = $('#type_user_add').val();
                    //  alert(thisss);
                    if (thisss == 'Insurance Company') {
                        $('#insurancecompanyid_add').show();
                        $('#employeeuserid_add').hide();
                        $('#agentbrokerid_add').hide();
                        $('#customerid_add').hide();
                    } else if (thisss == 'EE-User') {
                        //  alert(thisss);
                        $('#insurancecompanyid_add').hide();
                        $('#employeeuserid_add').show();
                        $('#agentbrokerid_add').hide();
                        $('#customerid_add').hide();
                    } else if (thisss == 'Agent/Broker') {
                        $('#insurancecompanyid_add').hide();
                        $('#employeeuserid_add').hide();
                        $('#agentbrokerid_add').show();
                        $('#customerid_add').hide();
                    } else if (thisss == 'Customer') {
                        $('#insurancecompanyid_add').hide();
                        $('#employeeuserid_add').hide();
                        $('#agentbrokerid_add').hide();
                        $('#customerid_add').show();
                    }
                });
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
        <script type="text/javascript">
            $(function() {

                $("#TaxWithholdingForm").validate({

                    rules: {

                        fed_id: "required",

                        fillingstatus: "required",

                        fed_claim: "required",

                        fed_wh: "required",

                        st_claim: "required",

                        st_wh: "required",

                        local_claim: "required",

                        local_claims: "required"

                    },

                    messages: {

                        fed_id: "Please select year",

                        fillingstatus: "Please add Filling status",

                        fed_claim: "Please add Fed. Claim",

                        fed_wh: "Please add Fed. Add. Wh.",

                        st_claim: "Please add St. Claim",

                        st_wh: "Please add St. Add. Wh.",

                        local_claim: "Please add Local Claim",

                        local_claims: "Please add Local Add. Wh."

                    },

                    submitHandler: function(form) {
                        form.submit();

                    }

                });



            });
        </script>
        <script>
            $('#insurance_cmp_all_access').click(function() {
                $('#insurance_cmp_add_access').filter(':checkbox').prop('checked', this.checked);
                $('#insurance_cmp_edit_access').filter(':checkbox').prop('checked', this.checked);
                $('#insurance_cmp_view_access').filter(':checkbox').prop('checked', this.checked);
                $('#insurance_cmp_delete_access').filter(':checkbox').prop('checked', this.checked);
                $('#insurance_basicinfo_tab').filter(':checkbox').prop('checked', this.checked);
                $('#insurance_Contact_tab').filter(':checkbox').prop('checked', this.checked);
                $('#insurance_application_tab').filter(':checkbox').prop('checked', this.checked);
                $('#insurance_Agreement_tab').filter(':checkbox').prop('checked', this.checked);
                $('#insurance_Rating_tab').filter(':checkbox').prop('checked', this.checked);
                $('#insurance_Product_tab').filter(':checkbox').prop('checked', this.checked);
                $('#insurance_Commission_tab').filter(':checkbox').prop('checked', this.checked);
                $('#insurance_OtherInfo_tab').filter(':checkbox').prop('checked', this.checked);
            });


            $('#insurance_cmp_edit_access').click(function() {
                $('#insurance_cmp_edit_access').filter(':checkbox').prop('checked', this.checked);
                $('#insurance_cmp_view_access').filter(':checkbox').prop('checked', this.checked);
            });
            $('#insurance_cmp_add_access').click(function() {
                $('#insurance_cmp_add_access').filter(':checkbox').prop('checked', this.checked);
                $('#insurance_cmp_view_access').filter(':checkbox').prop('checked', this.checked);
            });
            $('#insurance_Agentwork_all_access').click(function() {
                $('#addaccess1').filter(':checkbox').prop('checked', this.checked);
                $('#editaccess1').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess1').filter(':checkbox').prop('checked', this.checked);
                $('#deleteaccess1').filter(':checkbox').prop('checked', this.checked);
            });
            $('#addaccess1').click(function() {
                $('#addaccess1').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess1').filter(':checkbox').prop('checked', this.checked);
            });
            $('#editaccess1').click(function() {
                $('#editaccess1').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess1').filter(':checkbox').prop('checked', this.checked);
            });
            $('#insurance_Agentwork_all_access1').click(function() {
                $('#addaccess2').filter(':checkbox').prop('checked', this.checked);
                $('#editaccess2').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess2').filter(':checkbox').prop('checked', this.checked);
                $('#deleteaccess2').filter(':checkbox').prop('checked', this.checked);
            });
            $('#addaccess2').click(function() {
                $('#addaccess2').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess2').filter(':checkbox').prop('checked', this.checked);
            });
            $('#editaccess2').click(function() {
                $('#editaccess2').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess2').filter(':checkbox').prop('checked', this.checked);
            });
            $('#insurance_Agentwork_all_access2').click(function() {
                $('#addaccess3').filter(':checkbox').prop('checked', this.checked);
                $('#editaccess3').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess3').filter(':checkbox').prop('checked', this.checked);
                $('#deleteaccess3').filter(':checkbox').prop('checked', this.checked);
            });
            $('#addaccess3').click(function() {
                $('#addaccess3').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess3').filter(':checkbox').prop('checked', this.checked);
            });
            $('#editaccess3').click(function() {
                $('#editaccess3').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess3').filter(':checkbox').prop('checked', this.checked);
            });
            $('#insurance_Agentwork_all_access3').click(function() {
                $('#addaccess4').filter(':checkbox').prop('checked', this.checked);
                $('#editaccess4').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess4').filter(':checkbox').prop('checked', this.checked);
                $('#deleteaccess4').filter(':checkbox').prop('checked', this.checked);
            });
            $('#addaccess4').click(function() {
                $('#addaccess4').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess4').filter(':checkbox').prop('checked', this.checked);
            });
            $('#editaccess4').click(function() {
                $('#editaccess4').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess4').filter(':checkbox').prop('checked', this.checked);
            });
            $('#insurance_Agentwork_all_access4').click(function() {
                $('#addaccess5').filter(':checkbox').prop('checked', this.checked);
                $('#editaccess5').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess5').filter(':checkbox').prop('checked', this.checked);
                $('#deleteaccess5').filter(':checkbox').prop('checked', this.checked);
            });
            $('#addaccess5').click(function() {
                $('#addaccess5').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess5').filter(':checkbox').prop('checked', this.checked);
            });
            $('#editaccess5').click(function() {

                $('#editaccess5').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess5').filter(':checkbox').prop('checked', this.checked);
            });
            $('#insurance_Agentwork_all_access5').click(function() {
                $('#addaccess6').filter(':checkbox').prop('checked', this.checked);
                $('#editaccess6').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess6').filter(':checkbox').prop('checked', this.checked);
                $('#deleteaccess6').filter(':checkbox').prop('checked', this.checked);
            });
            $('#addaccess6').click(function() {
                $('#addaccess6').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess6').filter(':checkbox').prop('checked', this.checked);
            });
            $('#editaccess6').click(function() {

                $('#editaccess6').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess6').filter(':checkbox').prop('checked', this.checked);
            });
            $('#insurance_Agentwork_all_access6').click(function() {
                $('#addaccess7').filter(':checkbox').prop('checked', this.checked);
                $('#editaccess7').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess7').filter(':checkbox').prop('checked', this.checked);
                $('#deleteaccess7').filter(':checkbox').prop('checked', this.checked);
            });
            $('#addaccess7').click(function() {
                $('#addaccess7').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess7').filter(':checkbox').prop('checked', this.checked);
            });
            $('#editaccess7').click(function() {
                $('#editaccess7').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess7').filter(':checkbox').prop('checked', this.checked);
            });
            $('#insurance_Agentwork_all_access7').click(function() {
                $('#addaccess8').filter(':checkbox').prop('checked', this.checked);
                $('#editaccess8').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess8').filter(':checkbox').prop('checked', this.checked);
                $('#deleteaccess8').filter(':checkbox').prop('checked', this.checked);

            });
            $('#addaccess8').click(function() {
                $('#addaccess8').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess8').filter(':checkbox').prop('checked', this.checked);
            });
            $('#editaccess8').click(function() {

                $('#editaccess8').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess8').filter(':checkbox').prop('checked', this.checked);
            });
            $('#insurance_Agentwork_all_access8').click(function() {
                $('#addaccess9').filter(':checkbox').prop('checked', this.checked);
            });
            $('#insurance_Agentwork_all_access9').click(function() {
                $('#addaccess10').filter(':checkbox').prop('checked', this.checked);
                $('#editaccess10').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess10').filter(':checkbox').prop('checked', this.checked);
                $('#deleteaccess10').filter(':checkbox').prop('checked', this.checked);
            });
            $('#addaccess10').click(function() {
                $('#addaccess10').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess10').filter(':checkbox').prop('checked', this.checked);
            });
            $('#editaccess10').click(function() {
                $('#editaccess10').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess10').filter(':checkbox').prop('checked', this.checked);
            });
            $('#insurance_Agentwork_all_access10').click(function() {
                $('#addaccess11').filter(':checkbox').prop('checked', this.checked);
                $('#editaccess11').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess11').filter(':checkbox').prop('checked', this.checked);
                $('#deleteaccess11').filter(':checkbox').prop('checked', this.checked);
            });
            $('#addaccess11').click(function() {
                $('#addaccess11').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess11').filter(':checkbox').prop('checked', this.checked);
            });
            $('#editaccess11').click(function() {

                $('#editaccess11').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess11').filter(':checkbox').prop('checked', this.checked);
            });
            $('#insurance_Member_all_access').click(function() {
                $('#addaccess010').filter(':checkbox').prop('checked', this.checked);
                $('#editaccess020').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess030').filter(':checkbox').prop('checked', this.checked);
                $('#deleteaccess040').filter(':checkbox').prop('checked', this.checked);
            });

            $('#addaccess010').click(function() {
                $('#addaccess010').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess030').filter(':checkbox').prop('checked', this.checked);
            });
            $('#editaccess020').click(function() {
                $('#editaccess020').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess030').filter(':checkbox').prop('checked', this.checked);
            });
            $('#insurance_Member_all_access1').click(function() {
                $('#addaccess011').filter(':checkbox').prop('checked', this.checked);
                $('#editaccess021').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess031').filter(':checkbox').prop('checked', this.checked);
                $('#deleteaccess041').filter(':checkbox').prop('checked', this.checked);
            });
            $('#addaccess011').click(function() {
                $('#addaccess011').filter(':checkbox').prop('checked', this.checked);

                $('#updateaccess031').filter(':checkbox').prop('checked', this.checked);
            });
            $('#editaccess021').click(function() {

                $('#editaccess021').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess031').filter(':checkbox').prop('checked', this.checked);
            });
            $('#insurance_Member_all_access2').click(function() {
                $('#addaccess012').filter(':checkbox').prop('checked', this.checked);
                $('#editaccess022').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess032').filter(':checkbox').prop('checked', this.checked);
                $('#deleteaccess042').filter(':checkbox').prop('checked', this.checked);
            });
            $('#addaccess012').click(function() {
                $('#addaccess012').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess032').filter(':checkbox').prop('checked', this.checked);
            });
            $('#editaccess022').click(function() {

                $('#editaccess022').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess032').filter(':checkbox').prop('checked', this.checked);
            });
            $('#insurance_Member_all_access3').click(function() {
                $('#addaccess0123').filter(':checkbox').prop('checked', this.checked);
                $('#editaccess023').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess033').filter(':checkbox').prop('checked', this.checked);
                $('#deleteaccess04412').filter(':checkbox').prop('checked', this.checked);
            });
            $('#addaccess0123').click(function() {
                $('#addaccess0123').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess033').filter(':checkbox').prop('checked', this.checked);
            });
            $('#editaccess023').click(function() {
                $('#editaccess023').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess033').filter(':checkbox').prop('checked', this.checked);
            });
            $('#insurance_tech_all_access').click(function() {
                $('#addaccess001').filter(':checkbox').prop('checked', this.checked);
                $('#editaccess002').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess003').filter(':checkbox').prop('checked', this.checked);
                $('#deleteaccess004').filter(':checkbox').prop('checked', this.checked);
            });
            $('#addaccess001').click(function() {
                $('#addaccess001').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess003').filter(':checkbox').prop('checked', this.checked);
            });
            $('#editaccess002').click(function() {

                $('#editaccess002').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess003').filter(':checkbox').prop('checked', this.checked);
            });
            $('#insurance_tech_all_access1').click(function() {
                $('#addaccess0001').filter(':checkbox').prop('checked', this.checked);
                $('#editaccess0002').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess0003').filter(':checkbox').prop('checked', this.checked);
                $('#deleteaccess0004').filter(':checkbox').prop('checked', this.checked);
            });
            $('#addaccess0001').click(function() {
                $('#addaccess0001').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess0003').filter(':checkbox').prop('checked', this.checked);
            });
            $('#editaccess0002').click(function() {

                $('#editaccess0002').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess0003').filter(':checkbox').prop('checked', this.checked);
            });
            $('#insurance_tech_all_access2').click(function() {
                $('#addaccess00001').filter(':checkbox').prop('checked', this.checked);
                $('#editaccess00002').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess00003').filter(':checkbox').prop('checked', this.checked);
                $('#deleteaccess00004').filter(':checkbox').prop('checked', this.checked);
            });
            $('#addaccess00001').click(function() {
                $('#addaccess00001').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess00003').filter(':checkbox').prop('checked', this.checked);
            });
            $('#editaccess00002').click(function() {

                $('#editaccess00002').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess00003').filter(':checkbox').prop('checked', this.checked);
            });
            $('#insurance_tech_all_access3').click(function() {
                $('#addtech00001').filter(':checkbox').prop('checked', this.checked);
                $('#edittech00002').filter(':checkbox').prop('checked', this.checked);
                $('#updatetech00003').filter(':checkbox').prop('checked', this.checked);
                $('#deletetech00004').filter(':checkbox').prop('checked', this.checked);
            });
            $('#addtech00001').click(function() {
                $('#addtech00001').filter(':checkbox').prop('checked', this.checked);

                $('#updatetech00003').filter(':checkbox').prop('checked', this.checked);
            });
            $('#edittech00002').click(function() {

                $('#edittech00002').filter(':checkbox').prop('checked', this.checked);
                $('#updatetech00003').filter(':checkbox').prop('checked', this.checked);
            });
            $('#insurance_tech_all_access5').click(function() {
                $('#addtiming00001').filter(':checkbox').prop('checked', this.checked);
                $('#edittiming00002').filter(':checkbox').prop('checked', this.checked);
                $('#updatetiming00003').filter(':checkbox').prop('checked', this.checked);
                $('#deletetiming00004').filter(':checkbox').prop('checked', this.checked);
            });
            $('#addtiming00001').click(function() {
                $('#addtiming00001').filter(':checkbox').prop('checked', this.checked);
                $('#updatetiming00003').filter(':checkbox').prop('checked', this.checked);
            });
            $('#edittiming00002').click(function() {

                $('#edittiming00002').filter(':checkbox').prop('checked', this.checked);
                $('#updatetiming00003').filter(':checkbox').prop('checked', this.checked);
            });
            $('#insurance_tech_all_access6').click(function() {
                $('#addsystem00001').filter(':checkbox').prop('checked', this.checked);
                $('#editsystem00002').filter(':checkbox').prop('checked', this.checked);
                $('#updatesystem00003').filter(':checkbox').prop('checked', this.checked);
                $('#deletesystem00004').filter(':checkbox').prop('checked', this.checked);
            });
            $('#addsystem00001').click(function() {
                $('#addsystem00001').filter(':checkbox').prop('checked', this.checked);

                $('#updatesystem00003').filter(':checkbox').prop('checked', this.checked);
            });
            $('#editsystem00002').click(function() {

                $('#editsystem00002').filter(':checkbox').prop('checked', this.checked);
                $('#updatesystem00003').filter(':checkbox').prop('checked', this.checked);
            });
            $('#insurance_tech_all_access7').click(function() {
                $('#addsheet00001').filter(':checkbox').prop('checked', this.checked);
                $('#editsheet00002').filter(':checkbox').prop('checked', this.checked);
                $('#updatesheet00003').filter(':checkbox').prop('checked', this.checked);
                $('#deletesheet00004').filter(':checkbox').prop('checked', this.checked);
            });
            $('#addsheet00001').click(function() {
                $('#addsheet00001').filter(':checkbox').prop('checked', this.checked);
                $('#updatesheet00003').filter(':checkbox').prop('checked', this.checked);
            });
            $('#editsheet00002').click(function() {

                $('#editsheet00002').filter(':checkbox').prop('checked', this.checked);
                $('#updatesheet00003').filter(':checkbox').prop('checked', this.checked);
            });
            $('#insurance_setup_all_access').click(function() {
                $('#addaccess03').filter(':checkbox').prop('checked', this.checked);
                $('#editaccess03').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess03').filter(':checkbox').prop('checked', this.checked);
                $('#deleteaccess03').filter(':checkbox').prop('checked', this.checked);
            });
            $('#addaccess03').click(function() {
                $('#addaccess03').filter(':checkbox').prop('checked', this.checked);

                $('#updateaccess03').filter(':checkbox').prop('checked', this.checked);
            });
            $('#editaccess03').click(function() {

                $('#editaccess03').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess03').filter(':checkbox').prop('checked', this.checked);
            });
            $('#insurance_setup_all_access1').click(function() {
                $('#addaccess_bank').filter(':checkbox').prop('checked', this.checked);
                $('#editaccess_bank').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess_bank').filter(':checkbox').prop('checked', this.checked);
                $('#deleteaccess_bank').filter(':checkbox').prop('checked', this.checked);
            });

            $('#addaccess_bank').click(function() {
                $('#addaccess_bank').filter(':checkbox').prop('checked', this.checked);

                $('#updateaccess_bank').filter(':checkbox').prop('checked', this.checked);
            });
            $('#editaccess_bank').click(function() {

                $('#editaccess_bank').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess_bank').filter(':checkbox').prop('checked', this.checked);
            });
            $('#form_setup_all_access1').click(function() {
                $('#addaccess_form').filter(':checkbox').prop('checked', this.checked);
                $('#editaccess_form').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess_form').filter(':checkbox').prop('checked', this.checked);
                $('#deleteaccess_form').filter(':checkbox').prop('checked', this.checked);
            });
            $('#addaccess_form').click(function() {
                $('#addaccess_form').filter(':checkbox').prop('checked', this.checked);

                $('#updateaccess_form').filter(':checkbox').prop('checked', this.checked);
            });
            $('#editaccess_form').click(function() {

                $('#editaccess_form').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess_form').filter(':checkbox').prop('checked', this.checked);
            });
            $('#insurance_setup_all_access2').click(function() {
                $('#client_addaccess_bank').filter(':checkbox').prop('checked', this.checked);
                $('#emp_edit_vendor_rights').filter(':checkbox').prop('checked', this.checked);
                $('#emp_view_vendor_rights').filter(':checkbox').prop('checked', this.checked);
                $('#emp_delete_vendor_rights').filter(':checkbox').prop('checked', this.checked);
            });
            $('#client_addaccess_bank').click(function() {
                $('#client_addaccess_bank').filter(':checkbox').prop('checked', this.checked);
                $('#emp_view_vendor_rights').filter(':checkbox').prop('checked', this.checked);
            });
            $('#emp_edit_vendor_rights').click(function() {

                $('#emp_edit_vendor_rights').filter(':checkbox').prop('checked', this.checked);
                $('#emp_view_vendor_rights').filter(':checkbox').prop('checked', this.checked);
            });
            $('#insurance_setup_all_access3').click(function() {
                $('#emp_add_access_howtodo').filter(':checkbox').prop('checked', this.checked);
                $('#emp_edit_access_howtodo').filter(':checkbox').prop('checked', this.checked);
                $('#emp_view_access_howtodo').filter(':checkbox').prop('checked', this.checked);
                $('#emp_delete_access_howtodo').filter(':checkbox').prop('checked', this.checked);
            });
            $('#emp_add_access_howtodo').click(function() {
                $('#emp_add_access_howtodo').filter(':checkbox').prop('checked', this.checked);

                $('#emp_view_access_howtodo').filter(':checkbox').prop('checked', this.checked);
            });
            $('#emp_edit_access_howtodo').click(function() {

                $('#emp_edit_access_howtodo').filter(':checkbox').prop('checked', this.checked);
                $('#emp_view_access_howtodo').filter(':checkbox').prop('checked', this.checked);
            });

            $('#insurance_other_all_access').click(function() {
                $('#addaccess01').filter(':checkbox').prop('checked', this.checked);
                $('#editaccess01').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess01').filter(':checkbox').prop('checked', this.checked);
            });
            $('#addaccess01').click(function() {
                $('#addaccess01').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess01').filter(':checkbox').prop('checked', this.checked);
            });
            $('#editaccess01').click(function() {

                $('#editaccess01').filter(':checkbox').prop('checked', this.checked);
                $('#updateaccess01').filter(':checkbox').prop('checked', this.checked);
            });
            $('#insurance_all_accessInquiry').click(function() {
                $('#addaccess8Inquiry').filter(':checkbox').prop('checked', this.checked);
                $('#editInquiry').filter(':checkbox').prop('checked', this.checked);
                $('#Inquiryviews').filter(':checkbox').prop('checked', this.checked);
                $('#Inquirydelete').filter(':checkbox').prop('checked', this.checked);
            });
            $('#addaccess8Inquiry').click(function() {
                $('#addaccess8Inquiry').filter(':checkbox').prop('checked', this.checked);

                $('#Inquiryviews').filter(':checkbox').prop('checked', this.checked);
            });
            $('#editInquiry').click(function() {

                $('#editInquiry').filter(':checkbox').prop('checked', this.checked);
                $('#Inquiryviews').filter(':checkbox').prop('checked', this.checked);
            });
            $('#insurance_all_accessRegistration').click(function() {
                $('#addaccess8Registration').filter(':checkbox').prop('checked', this.checked);
                $('#editRegistration').filter(':checkbox').prop('checked', this.checked);
                $('#Registrationviews').filter(':checkbox').prop('checked', this.checked);
                $('#Registrationdelete').filter(':checkbox').prop('checked', this.checked);
            });
            $('#addaccess8Registration').click(function() {
                $('#addaccess8Registration').filter(':checkbox').prop('checked', this.checked);

                $('#Registrationviews').filter(':checkbox').prop('checked', this.checked);
            });
            $('#editRegistration').click(function() {

                $('#editRegistration').filter(':checkbox').prop('checked', this.checked);
                $('#Registrationviews').filter(':checkbox').prop('checked', this.checked);
            });
            $('#insurance_Memberaccessmeminquiry').click(function() {
                $('#meminquiry_emp_rights_add').filter(':checkbox').prop('checked', this.checked);
                $('#meminquiry_emp_rights_edit').filter(':checkbox').prop('checked', this.checked);
                $('#meminquiry_emp_rights_view').filter(':checkbox').prop('checked', this.checked);
                $('#meminquiry_emp_rights_delete').filter(':checkbox').prop('checked', this.checked);
            });
            $('#meminquiry_emp_rights_add').click(function() {
                $('#meminquiry_emp_rights_add').filter(':checkbox').prop('checked', this.checked);
                $('#meminquiry_emp_rights_view').filter(':checkbox').prop('checked', this.checked);
            });
            $('#meminquiry_emp_rights_edit').click(function() {

                $('#meminquiry_emp_rights_edit').filter(':checkbox').prop('checked', this.checked);
                $('#meminquiry_emp_rights_view').filter(':checkbox').prop('checked', this.checked);
            });
            $('#insurance_MemberaccessmemRegistration').click(function() {
                $('#memRegistration_emp_rights_add').filter(':checkbox').prop('checked', this.checked);
                $('#memRegistration_emp_rights_edit').filter(':checkbox').prop('checked', this.checked);
                $('#memRegistration_emp_rights_view').filter(':checkbox').prop('checked', this.checked);
                $('#memRegistration_emp_rights_delete').filter(':checkbox').prop('checked', this.checked);
            });
            $('#memRegistration_emp_rights_add').click(function() {
                $('#memRegistration_emp_rights_add').filter(':checkbox').prop('checked', this.checked);
                $('#memRegistration_emp_rights_view').filter(':checkbox').prop('checked', this.checked);
            });
            $('#memRegistration_emp_rights_edit').click(function() {

                $('#memRegistration_emp_rights_edit').filter(':checkbox').prop('checked', this.checked);
                $('#memRegistration_emp_rights_view').filter(':checkbox').prop('checked', this.checked);
            });
            $('#sameasadminallrights').click(function() {
                $('.tabnew').hide();
                $('.displayallcheckbox').hide();

            });
            $('#sameasnotadminallrights').click(function() {
                $('.tabnew').show();
                $('.displayallcheckbox').show();

            });
        </script>
        <style>
            fieldset {
                overflow: hidden
            }

            .some-class {
                float: left;
                clear: none;
            }

            label {
                float: left;
                clear: none;
                display: block;

            }

            input[type=radio],
            input.radio {
                float: left;
                clear: none;
                margin: 2px 0 0 2px;
            }
        </style>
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
        <script>
            function myFunctionone4() {

                var x = document.getElementById("password");

                if (x.type === "password") {

                    x.type = "text";

                } else {

                    x.type = "password";

                }

            }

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
            $("#addopt ").on('click', function(event) {

                var newopt = $('#newopt').val();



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



                    url: "{!! route('teams') !!}",



                    dataType: "json",



                    data: $('#ajax').serialize(),

                    success: function(data) {



                        alert('Successfully Added');



                        location.reload();



                        $('#vendor_product').append('<option value=' + newopt + '>' + newopt +

                            '</option>');



                        $("#div").load(" #div > *");



                        $("#newopt").val('');



                    },



                    error: function(data) {



                        alert("Error")



                    }



                });



                $('#basicExampleModal').modal('hide');



            });
            $(document).ready(function() {



                $(document).on('click', '.delete', function() {



                    var id = $(this).attr('id');



                    if (confirm("Are you sure you want to Delete this data?"))



                    {



                        $.ajax({



                            url: "{!! route('removeteams') !!}",



                            mehtod: "get",



                            data: {

                                id: id

                            },



                            success: function(data)



                            {







                                location.reload();



                                $('#cur_' + id).remove();



                                $("#vendor_product").load(" #vendor_product > *");



                            }



                        })



                    } else



                    {



                        return false;



                    }



                });



            });
            var table10category = $('#sampleTable3categroy').DataTable({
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
                "columns": [{
                        "width": '1%'
                    },

                ],
            
            });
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
            $(document).ready(function() {
                $('#vehicle3').change(function() {
                    if (this.checked)
                        $('.autoUpdate').fadeIn('show');
                    else
                        $('.autoUpdate').fadeOut('hide');

                });
            });
        </script>
        <script>
            $("#schedule_in_time").timepicker();
            $("#schedule_out_time").timepicker();

            $("#schedule_in_timem").timepicker();
            $("#schedule_out_timem").timepicker();
            $("#schedule_in_timet").timepicker();
            $("#schedule_out_timet").timepicker();
            $("#schedule_in_timew").timepicker();
            $("#schedule_out_timew").timepicker();
            $("#schedule_in_timeth").timepicker();
            $("#schedule_out_timeth").timepicker();
            $("#schedule_in_timef").timepicker();
            $("#schedule_out_timef").timepicker();
            $("#schedule_in_times").timepicker();
            $("#schedule_out_times").timepicker();
            $("#schedule_in_timesu").timepicker();
            $("#schedule_out_timesu").timepicker();
        </script>
<script>
    $('.related').change(function(e) {
        $('.purchase_estimate_date-asteriskrelated').hide();
    });
</script>
<script>
    $(document).ready(function() {
    var table = $('#appointmenttable').DataTable({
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
            var table = $('#coversationsheettable').DataTable({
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
            var table = $('#notetable').DataTable({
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
    </script>

    <script>
        $('#newopt').keyup(function(e) {
		$('.purchase_estimate_date-asterisknewopt').hide();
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
    document.getElementById('hiremonth').addEventListener('input', function (e) {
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

        document.getElementById('termimonth').addEventListener('input', function (e) {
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

          document.getElementById('rehiremonth').addEventListener('input', function (e) {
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

          document.getElementById('rehireyear').addEventListener('input', function (e) {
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

        document.getElementById('reviewdate_1').addEventListener('input', function (e) {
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

        document.getElementById('effective_date2').addEventListener('input', function (e) {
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
        
        document.getElementById('month').addEventListener('input', function (e) {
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

        @endsection()